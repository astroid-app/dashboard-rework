/*
 * Astroid Orbit Hub dashboard
 *
 * API notes (https://docs.astroid.cc/api):
 *  - GET    /{endpointId}?token=          -> { config, meta }
 *  - POST   /{endpointId}/config?token=   -> partial config; list values are APPENDED, scalars replaced
 *  - DELETE /{endpointId}/config?token=   -> partial config; listed list values are REMOVED
 *  - GET    /healthcheck/{endpointId}, POST /healthcheck/{endpointId}/repair
 *  - GET    /channel/name/{platform}?id=  (public, no token)
 *  - GET    /{endpointId}/statistics?token= -> message totals + per-platform counts
 *  - POST   /{endpointId}/test?token=   { channel_id } -> posts a test message in every channel of
 *           the bridge holding that channel; 200 all sent, 207 some sent, 502 none sent
 *
 * Bridges are paired BY POSITION: channels.discord[i] <-> channels.nerimity[i] <-> ...
 * Because POST appends, every change to a list is applied as "DELETE all old values,
 * then POST the complete new list" so that positions (and therefore pairings) survive.
 */
(() => {
  "use strict";

  const API = "https://api.astroid.cc";
  const token = localStorage.getItem("token");
  const endpointId = localStorage.getItem("endpoint_id");

  const PLATFORMS = [
    { key: "discord", label: "Discord", icon: "fab fa-discord", lookup: true, idPattern: /^\d{15,21}$/, idHint: "a numeric Discord ID" },
    { key: "guilded", label: "Guilded", icon: "fab fa-guilded", lookup: false, idPattern: /^[0-9a-f-]{8,36}$/i, idHint: "a Guilded channel UUID" },
    { key: "revolt", label: "Stoat (Revolt)", img: "/stoat.svg", lookup: true, idPattern: /^[0-9A-HJKMNP-TV-Z]{26}$/i, idHint: "a 26-character Stoat/Revolt ID" },
    { key: "nerimity", label: "Nerimity", img: "/nerimity.svg", lookup: true, idPattern: /^\d{5,21}$/, idHint: "a numeric Nerimity ID" },
  ];
  const PLATFORM_KEYS = PLATFORMS.map((p) => p.key);
  const PLATFORM_BY_KEY = Object.fromEntries(PLATFORMS.map((p) => [p.key, p]));
  // Platforms the API's bridge test can post to (it skips Guilded). Order matches the API's lookup order.
  const TEST_PLATFORMS = ["discord", "nerimity", "revolt"];

  // Config schema, used for the type check before anything is sent.
  const SCHEMA = {
    "allowed-ids": "string[]",
    blacklist: "string[]",
    channels: "platform-lists",
    emoji_filtering: "boolean",
    emojis: "emoji[]",
    isbeta: "boolean",
    logs: "platform-strings",
    "self-user": "boolean",
    webhooks: "platform-lists",
  };
  const TOP_LIST_KEYS = ["allowed-ids", "blacklist"];
  const NESTED_LIST_KEYS = ["channels", "webhooks"];
  const SCALAR_KEYS = ["emoji_filtering", "isbeta", "self-user"];

  const state = {
    config: null, meta: null, stats: null, busy: false, typeDrift: [],
    firstRender: true, // stagger cards in only on the first render
    highlight: null, // bridge index to flash after the next render
    newChips: new Set(), // chip values to zoom in after the next render
    tests: new Map(), // bridge index -> { at, results } from the last bridge test
    testing: new Set(), // bridge indexes with a test in flight
    configVersion: 0, // bumped on every save; test results from an older version are dropped
  };
  const nameCache = new Map();

  // ---------------------------------------------------------------- helpers
  const $ = (id) => document.getElementById(id);
  const clone = (v) => JSON.parse(JSON.stringify(v));
  const isPlainObject = (v) => v !== null && typeof v === "object" && !Array.isArray(v);
  const sameJson = (a, b) => JSON.stringify(a) === JSON.stringify(b);
  const shorten = (s, max) => (s.length > max ? s.slice(0, max - 1) + "…" : s);

  function el(tag, attrs = {}, ...children) {
    const node = document.createElement(tag);
    for (const [k, v] of Object.entries(attrs)) {
      if (v === undefined || v === null || v === false) continue;
      if (k === "class") node.className = v;
      else if (k === "text") node.textContent = v;
      else if (k.startsWith("on")) node.addEventListener(k.slice(2), v);
      else node.setAttribute(k, v === true ? "" : v);
    }
    for (const c of children.flat()) {
      if (c === null || c === undefined || c === false) continue;
      node.append(c instanceof Node ? c : document.createTextNode(String(c)));
    }
    return node;
  }

  function platformIcon(p, extra = "") {
    return p.img
      ? // Monochrome logo used as a mask so it inherits the text color (like the FA icons).
        el("span", {
          "aria-hidden": "true",
          class: `inline-block h-4 w-4 align-[-2px] ${extra}`,
          style: `background-color:currentColor;-webkit-mask:url(${p.img}) center/contain no-repeat;mask:url(${p.img}) center/contain no-repeat`,
        })
      : el("i", { class: `${p.icon} w-4 text-center ${extra}` });
  }

  function toast(message, kind = "info", timeout = 5000) {
    const colors = {
      info: "bg-gray-800 border-blue-400",
      success: "bg-gray-800 border-green-500",
      warning: "bg-gray-800 border-yellow-500",
      error: "bg-gray-800 border-red-500",
    };
    const icons = { info: "fa-info-circle text-blue-300", success: "fa-check-circle text-green-400", warning: "fa-exclamation-triangle text-yellow-400", error: "fa-times-circle text-red-400" };
    const dismiss = () => {
      if (t.classList.contains("toast-out")) return;
      t.classList.add("toast-out");
      setTimeout(() => t.remove(), 230);
    };
    const t = el("div", { class: `toast-in pointer-events-auto flex items-start gap-3 rounded-md border-l-4 ${colors[kind]} px-4 py-3 shadow-lg text-sm` },
      el("i", { class: `fas ${icons[kind]} mt-0.5` }),
      el("span", { class: "flex-1 whitespace-pre-line", text: message }),
      el("button", { class: "text-gray-400 hover:text-white", "aria-label": "Dismiss", onclick: dismiss }, el("i", { class: "fas fa-times" })));
    $("toasts").append(t);
    if (timeout) setTimeout(dismiss, timeout);
  }

  /** Replays a one-shot animation class on an element. */
  function replay(node, cls) {
    if (!node) return;
    node.classList.remove(cls);
    void node.offsetWidth; // force reflow so the animation restarts
    node.classList.add(cls);
  }

  // -------------------------------------------------------------------- api
  class ApiError extends Error {
    constructor(message, status, details, data) {
      super(message);
      this.status = status;
      this.details = details;
      this.data = data; // full response body, e.g. per-platform results of a failed bridge test
    }
  }

  async function api(path, { method = "GET", body, auth = true, query = {} } = {}) {
    const url = new URL(API + path);
    if (auth) url.searchParams.set("token", token);
    for (const [k, v] of Object.entries(query)) url.searchParams.set(k, v);
    const res = await fetch(url, {
      method,
      headers: body !== undefined ? { "Content-Type": "application/json" } : undefined,
      body: body !== undefined ? JSON.stringify(body) : undefined,
    });
    let data = null;
    const text = await res.text();
    try { data = text ? JSON.parse(text) : null; } catch { data = text; }
    if (!res.ok) {
      const msg = (data && data.message) || `Request failed (${res.status})`;
      throw new ApiError(msg, res.status, data && data.details, data);
    }
    return data;
  }

  function describeApiError(err) {
    if (err instanceof TypeError) {
      // The API's 429 responses lack CORS headers, so the browser reports them as network errors.
      return "Network error. The API may be rate limiting you (max 10 requests per second). Wait a moment and try again.";
    }
    let msg = err.message || String(err);
    if (Array.isArray(err.details) && err.details.length) {
      msg += "\n" + err.details.map((d) => "• " + (typeof d === "string" ? d : JSON.stringify(d))).join("\n");
    }
    return msg;
  }

  const sleep = (ms) => new Promise((r) => setTimeout(r, ms));

  /*
   * Channel-name lookups.
   *
   * The API allows 10 requests/second per IP. Its 429 responses carry no
   * Access-Control-Allow-Origin header, so in the browser a 429 surfaces as a CORS
   * "network error" (TypeError, no status) rather than status 429. Both are therefore
   * treated as "rate limited, try again".
   *
   * - Lookups go through a pacer (max ~8/s) so the limit is rarely hit at all.
   * - Retries start at 1 s and back off to 10 s, and continue until the name loads.
   * - Reload bumps `nameGeneration`, which cancels retries from the previous load.
   */
  const NAME_MIN_GAP_MS = 125; // ≈ 8 lookups/second, under the API's 10/s
  const NAME_RETRY_DELAYS_MS = [1000, 1000, 1000, 2000, 3000, 5000, 10000]; // last value repeats
  let nameGeneration = 0;
  let nextNameSlot = 0;

  /** Waits for this lookup's turn so lookups start at most every NAME_MIN_GAP_MS. */
  async function nameSlot() {
    const now = Date.now();
    const at = Math.max(now, nextNameSlot);
    nextNameSlot = at + NAME_MIN_GAP_MS;
    if (at > now) await sleep(at - now);
  }

  const isRetryable = (e) => e.status === 429 || e.status === undefined || e.status >= 500;

  /** Resolves to the name, null if the channel doesn't exist, or undefined if cancelled by a reload. */
  async function fetchChannelName(platform, id, generation) {
    for (let attempt = 0; ; attempt++) {
      if (generation !== nameGeneration) return undefined;
      await nameSlot();
      if (generation !== nameGeneration) return undefined;
      try {
        const d = await api(`/channel/name/${platform}`, { auth: false, query: { id } });
        return typeof d === "string" && d ? d : null;
      } catch (e) {
        if (!isRetryable(e)) return null; // definitive answer, e.g. 404 channel not found
        await sleep(NAME_RETRY_DELAYS_MS[Math.min(attempt, NAME_RETRY_DELAYS_MS.length - 1)]);
      }
    }
  }

  function getChannelName(platform, id) {
    if (!id || !PLATFORM_BY_KEY[platform]?.lookup) return Promise.resolve(null);
    const key = `${platform}:${id}`;
    if (!nameCache.has(key)) {
      const generation = nameGeneration;
      const pending = fetchChannelName(platform, id, generation).then((name) => {
        // Cancelled by a reload: drop only our own entry, never a newer one.
        if (name === undefined && nameCache.get(key) === pending) nameCache.delete(key);
        return name;
      });
      nameCache.set(key, pending);
    }
    return nameCache.get(key);
  }

  /** Drops cached names and cancels in-flight retries (used by Reload). */
  function resetChannelNames() {
    nameGeneration++;
    nameCache.clear();
  }

  // ---------------------------------------------------------- normalization
  /**
   * Fill in missing platform keys so the UI and diffing always see the same shape.
   * The API has been seen storing booleans as the strings "true"/"false" even when a real
   * JSON boolean was sent. Those are read back as booleans; their keys are pushed to `drift`
   * so the next save re-sends them as proper booleans.
   */
  function normalizeConfig(raw, drift = null) {
    const c = clone(raw || {});
    for (const k of TOP_LIST_KEYS) if (!Array.isArray(c[k])) c[k] = [];
    if (!Array.isArray(c.emojis)) c.emojis = [];
    for (const k of SCALAR_KEYS) {
      const v = c[k];
      if (typeof v === "string" && /^(true|false)$/i.test(v.trim())) {
        c[k] = v.trim().toLowerCase() === "true";
        if (drift) drift.push(k);
      } else if (typeof v !== "boolean") {
        c[k] = false;
      }
    }
    for (const k of NESTED_LIST_KEYS) {
      if (!isPlainObject(c[k])) c[k] = {};
      for (const p of PLATFORM_KEYS) if (!Array.isArray(c[k][p])) c[k][p] = [];
    }
    if (!isPlainObject(c.logs)) c.logs = {};
    for (const p of PLATFORM_KEYS) if (c.logs[p] === undefined) c.logs[p] = null;
    return c;
  }

  function trimTrailingEmpty(list) {
    while (list.length && (list[list.length - 1] === "" || list[list.length - 1] == null)) list.pop();
    return list;
  }

  function setAt(list, index, value) {
    while (list.length < index) list.push("");
    list[index] = value;
    return trimTrailingEmpty(list);
  }

  // ------------------------------------------------------------ type check
  /**
   * Validates a full config object. Returns { errors: [], warnings: [] }.
   * Errors block sending; warnings must be acknowledged.
   */
  function validateConfig(cfg) {
    const errors = [];
    const warnings = [];
    const err = (path, msg) => errors.push({ path, msg });
    const warn = (path, msg) => warnings.push({ path, msg });
    const typeName = (v) => (v === null ? "null" : Array.isArray(v) ? "array" : typeof v);

    if (!isPlainObject(cfg)) {
      err("$", `The config must be a JSON object, got ${typeName(cfg)}.`);
      return { errors, warnings };
    }

    for (const key of Object.keys(cfg)) {
      if (!(key in SCHEMA)) err(key, `Unknown key "${key}". Allowed keys: ${Object.keys(SCHEMA).join(", ")}.`);
    }
    for (const key of Object.keys(SCHEMA)) {
      if (!(key in cfg)) err(key, `Missing key "${key}". Keep every key; set lists to [] to empty them.`);
    }

    const checkStringArray = (path, v, { allowEmpty = false } = {}) => {
      if (!Array.isArray(v)) { err(path, `Expected an array of strings, got ${typeName(v)}.`); return false; }
      v.forEach((item, i) => {
        if (typeof item !== "string") err(`${path}[${i}]`, `Expected a string, got ${typeName(item)}${typeof item === "number" ? " (IDs must be quoted, numbers lose precision)" : ""}.`);
        else if (!allowEmpty && item.trim() === "") err(`${path}[${i}]`, "Empty strings are not allowed here.");
        else if (item !== item.trim()) warn(`${path}[${i}]`, "Value has leading/trailing whitespace.");
      });
      return true;
    };
    const checkDuplicates = (path, list, asError) => {
      const seen = new Set();
      list.forEach((item, i) => {
        if (typeof item !== "string" || item === "") return;
        if (seen.has(item)) (asError ? err : warn)(`${path}[${i}]`, `Duplicate value "${item}".`);
        seen.add(item);
      });
    };

    for (const key of TOP_LIST_KEYS) {
      if (key in cfg && checkStringArray(key, cfg[key])) checkDuplicates(key, cfg[key], false);
    }

    for (const key of SCALAR_KEYS) {
      if (key in cfg && typeof cfg[key] !== "boolean") err(key, `Expected true or false, got ${typeName(cfg[key])}${typeof cfg[key] === "string" ? " (remove the quotes)" : ""}.`);
    }
    if (cfg["self-user"] === true && state.config && state.config["self-user"] !== true) {
      warn("self-user", "Turning on self-user means the Astroid API stops bridging messages for this endpoint. You'll have to handle bridging yourself.");
    }
    if (cfg.isbeta === false) warn("isbeta", "Orbit Hub currently only accepts beta endpoints. Setting isbeta to false will lock you out of this dashboard.");

    for (const key of NESTED_LIST_KEYS) {
      const obj = cfg[key];
      if (!(key in cfg)) continue;
      if (!isPlainObject(obj)) { err(key, `Expected an object with one list per platform, got ${typeName(obj)}.`); continue; }
      for (const p of Object.keys(obj)) {
        if (!PLATFORM_BY_KEY[p]) err(`${key}.${p}`, `Unknown platform "${p}". Allowed: ${PLATFORM_KEYS.join(", ")}.`);
      }
      for (const p of PLATFORM_KEYS) {
        if (!(p in obj)) { err(`${key}.${p}`, `Missing platform "${p}". Use [] if it is not used.`); continue; }
        if (!checkStringArray(`${key}.${p}`, obj[p], { allowEmpty: true })) continue;
        checkDuplicates(`${key}.${p}`, obj[p], key === "channels");
        if (obj[p].length && obj[p][obj[p].length - 1] === "") warn(`${key}.${p}`, "Trailing empty entries will be removed before sending.");
      }
    }

    // Cross-checks between channels and webhooks
    if (isPlainObject(cfg.channels) && isPlainObject(cfg.webhooks)) {
      for (const p of PLATFORM_KEYS) {
        const ch = Array.isArray(cfg.channels[p]) ? cfg.channels[p] : [];
        const wh = Array.isArray(cfg.webhooks[p]) ? cfg.webhooks[p] : [];
        const meta = PLATFORM_BY_KEY[p];
        ch.forEach((id, i) => {
          if (typeof id === "string" && id && !meta.idPattern.test(id)) warn(`channels.${p}[${i}]`, `"${id}" doesn't look like ${meta.idHint}.`);
        });
        wh.forEach((url, i) => {
          if (typeof url !== "string" || url === "") return;
          if (!/^https:\/\/\S+$/.test(url)) err(`webhooks.${p}[${i}]`, "Webhook must be an https:// URL.");
          if (!ch[i]) warn(`webhooks.${p}[${i}]`, `There's a webhook at position ${i} but no ${meta.label} channel at that position.`);
        });
      }
    }

    if ("logs" in cfg) {
      if (!isPlainObject(cfg.logs)) err("logs", `Expected an object, got ${typeName(cfg.logs)}.`);
      else {
        for (const [p, v] of Object.entries(cfg.logs)) {
          if (!PLATFORM_BY_KEY[p]) err(`logs.${p}`, `Unknown platform "${p}".`);
          else if (v !== null && typeof v !== "string") err(`logs.${p}`, `Expected a channel ID string or null, got ${typeName(v)}.`);
        }
      }
    }

    if ("emojis" in cfg) {
      if (!Array.isArray(cfg.emojis)) err("emojis", `Expected an array of emoji mappings, got ${typeName(cfg.emojis)}.`);
      else cfg.emojis.forEach((m, i) => {
        if (!isPlainObject(m)) { err(`emojis[${i}]`, `Expected an object like {"discord": "<:name:id>"}, got ${typeName(m)}.`); return; }
        for (const [p, v] of Object.entries(m)) {
          if (!PLATFORM_BY_KEY[p]) err(`emojis[${i}].${p}`, `Unknown platform "${p}".`);
          else if (typeof v !== "string") err(`emojis[${i}].${p}`, `Expected a string, got ${typeName(v)}.`);
        }
      });
    }

    return { errors, warnings };
  }

  // ------------------------------------------------------ diff / apply plan
  /** Turns (old config, new config) into the DELETE + POST bodies that produce `next` on the server. */
  function planChanges(prev, next, forceScalars = []) {
    const del = {};
    const post = {};
    const changes = [];

    for (const key of SCALAR_KEYS) {
      if (prev[key] !== next[key]) {
        post[key] = next[key];
        changes.push(`${key}: ${prev[key]} → ${next[key]}`);
      } else if (forceScalars.includes(key)) {
        // Value is right but the server holds it as text; re-send as a real boolean.
        post[key] = next[key];
        changes.push(`${key}: "${next[key]}" (text) → ${next[key]} (boolean)`);
      }
    }
    for (const p of PLATFORM_KEYS) {
      // "" and null both mean "no log channel" (the API's default is "").
      const a = prev.logs[p] ?? null;
      const b = next.logs[p] ?? null;
      if ((a || null) !== (b || null)) {
        (post.logs ||= {})[p] = b;
        changes.push(`logs.${p}: ${JSON.stringify(a)} → ${JSON.stringify(b)}`);
      }
    }

    const show = (v) => (v === "" || v === undefined ? "(empty)" : typeof v === "string" ? v : JSON.stringify(v));
    const diffList = (label, a, b, put) => {
      if (sameJson(a, b)) return;
      put(a, b);
      const parts = [];
      const aJson = a.map((v) => JSON.stringify(v));
      const bJson = b.map((v) => JSON.stringify(v));
      const added = b.filter((v, i) => !aJson.includes(bJson[i]));
      const removed = a.filter((v, i) => !bJson.includes(aJson[i]));
      if (a.length === b.length && !added.length && !removed.length) parts.push("reordered (bridge pairings change!)");
      else if (a.length === b.length && label.includes(".")) {
        // Same length positional list: show per-position edits.
        a.forEach((v, i) => { if (aJson[i] !== bJson[i]) parts.push(`#${i + 1}: ${show(v)} → ${show(b[i])}`); });
      } else {
        if (added.length) parts.push("+ " + added.map(show).join(", "));
        if (removed.length) parts.push("− " + removed.map(show).join(", "));
        if (a.length !== b.length && label.includes(".")) parts.push(`${a.length} → ${b.length} entries`);
      }
      changes.push(`${label}: ${parts.join("; ")}`);
    };

    for (const key of [...TOP_LIST_KEYS, "emojis"]) {
      diffList(key, prev[key], next[key], (a, b) => {
        if (a.length) del[key] = a;
        if (b.length) post[key] = b;
      });
    }
    for (const key of NESTED_LIST_KEYS) {
      for (const p of PLATFORM_KEYS) {
        diffList(`${key}.${p}`, prev[key][p], next[key][p], (a, b) => {
          if (a.length) (del[key] ||= {})[p] = a;
          if (b.length) (post[key] ||= {})[p] = b;
        });
      }
    }
    return { del, post, changes };
  }

  /** Prepares a user-supplied config: trims whitespace and trailing empty slots. */
  function cleanConfig(cfg) {
    const c = normalizeConfig(cfg);
    for (const k of TOP_LIST_KEYS) c[k] = c[k].map((s) => s.trim());
    for (const k of NESTED_LIST_KEYS) for (const p of PLATFORM_KEYS) c[k][p] = trimTrailingEmpty(c[k][p].map((s) => (typeof s === "string" ? s.trim() : s)));
    for (const p of PLATFORM_KEYS) if (typeof c.logs[p] === "string") c.logs[p] = c.logs[p].trim();
    return c;
  }

  /**
   * Validates and applies a full new config. Returns true on success.
   * Every save in the dashboard goes through here.
   */
  async function applyConfig(nextRaw, { successMessage = "Config saved." } = {}) {
    if (state.busy) { toast("Another save is still running.", "warning"); return false; }
    const next = cleanConfig(nextRaw);
    const { errors } = validateConfig(next);
    if (errors.length) {
      toast("Not saved, the config failed the type check:\n" + errors.slice(0, 6).map((e) => `• ${e.path}: ${e.msg}`).join("\n"), "error", 10000);
      return false;
    }
    const prev = state.config;
    const plan = planChanges(prev, next, state.typeDrift);
    if (!plan.changes.length) { toast("Nothing changed.", "info", 2500); return true; }

    // Saving can move bridges to other positions, so old test results no longer apply.
    state.configVersion++;
    state.tests.clear();
    setBusy(true);
    let deleted = false;
    try {
      if (Object.keys(plan.del).length) {
        await api(`/${endpointId}/config`, { method: "DELETE", body: plan.del });
        deleted = true;
      }
      if (Object.keys(plan.post).length) {
        await api(`/${endpointId}/config`, { method: "POST", body: plan.post });
      }
    } catch (e) {
      let msg = "Saving failed: " + describeApiError(e);
      if (deleted) {
        // Lists were already cleared; put the previous values back so nothing is lost.
        try {
          await api(`/${endpointId}/config`, { method: "POST", body: plan.del });
          msg += "\nThe previous values were restored.";
        } catch (e2) {
          msg += "\n⚠ Restoring the previous values ALSO failed (" + describeApiError(e2) + "). Check the config in the JSON editor.";
        }
      }
      state.highlight = null; // don't flash a card for a save that failed
      state.newChips.clear();
      await reload({ quiet: true });
      setBusy(false);
      toast(msg, "error", 0);
      return false;
    }

    await reload({ quiet: true });
    setBusy(false);

    // Verify the server stored exactly what we intended (positions matter for bridges).
    const stored = state.config;
    const mismatch = planChanges(stored, next).changes;
    const sentBooleans = SCALAR_KEYS.filter((k) => typeof plan.post[k] === "boolean");
    const stillText = sentBooleans.filter((k) => state.typeDrift.includes(k));
    if (stillText.length) {
      toast(`Saved, but the API stored ${stillText.join(", ")} as text ("true"/"false") although a real JSON boolean was sent. That's a bug on the API side. The dashboard keeps reading it correctly.`, "warning", 0);
    } else if (mismatch.length) {
      toast("Saved, but the server's config differs from what was sent:\n" + mismatch.map((c) => "• " + c).join("\n") + "\nOpen the JSON editor to review.", "warning", 0);
    } else {
      toast(successMessage, "success");
    }
    return true;
  }

  function setBusy(busy) {
    state.busy = busy;
    document.querySelectorAll("[data-save]").forEach((b) => { b.disabled = busy; b.classList.toggle("opacity-50", busy); });
    $("busy_indicator").classList.toggle("hidden", !busy);
    if (!busy) $("json_send").disabled = !$("json_send_ack").checked;
  }

  // --------------------------------------------------------------- loading
  async function reload({ quiet = false } = {}) {
    try {
      const data = await api(`/${endpointId}`);
      const drift = [];
      state.config = normalizeConfig(data && data.config, drift);
      state.typeDrift = drift;
      state.meta = data && data.meta;
      localStorage.setItem("config", JSON.stringify(state.config));
      render();
      return true;
    } catch (e) {
      if (!quiet) throw e;
      toast("Couldn't reload the config: " + describeApiError(e), "error");
      return false;
    }
  }

  async function healthCheck() {
    const msg = $("health_message");
    const ping = $("endpoint_status_ping");
    const pulse = $("endpoint_status_pulse");
    const setColor = (c) => {
      for (const node of [ping, pulse]) {
        node.classList.remove("bg-red-500", "bg-orange-500", "bg-green-500", "bg-gray-500");
        node.classList.add(c);
      }
    };
    setColor("bg-gray-500");
    msg.textContent = "Checking…";
    try {
      const d = await api(`/healthcheck/${endpointId}`);
      msg.textContent = (d && d.message) || "Endpoint is healthy";
      setColor("bg-green-500");
      $("repair_btn").classList.add("hidden");
    } catch (e) {
      msg.textContent = e.message || "Endpoint is not healthy";
      setColor("bg-red-500");
      $("repair_btn").classList.remove("hidden");
    }
  }

  async function repairEndpoint() {
    if (!(await askConfirm({
      title: "Run the endpoint repair?",
      message: "This adds any missing config keys with default values. Existing values are kept.",
      confirmLabel: "Run repair",
      confirmIcon: "fa-wrench",
    }))) return;
    try {
      const d = await api(`/healthcheck/${endpointId}/repair`, { method: "POST" });
      toast((d && d.message) || "Repair initiated.", "success");
      await reload({ quiet: true });
      healthCheck();
    } catch (e) {
      toast("Repair failed: " + describeApiError(e), "error");
    }
  }

  // ---------------------------------------------------------------- render
  function bridgeCount(cfg) {
    return Math.max(0, ...PLATFORM_KEYS.map((p) => cfg.channels[p].length));
  }

  function render() {
    const cfg = state.config;
    $("endpoint_label").textContent = endpointId;
    renderBridges(cfg);
    renderChips("blacklisted-words", cfg.blacklist, "blacklist", "No blacklisted words yet.");
    renderChips("allowed-ids-list", cfg["allowed-ids"], "allowed-ids", "No allowed IDs. Messages from bots and webhooks are not bridged.");
    state.newChips.clear();
    $("opt_emoji_filtering").checked = cfg.emoji_filtering;
    $("opt_self_user").checked = cfg["self-user"];
    $("self_user_banner").classList.toggle("hidden", !cfg["self-user"]);
    $("emoji_count").textContent = String(cfg.emojis.length);
    $("type_drift").classList.toggle("hidden", !state.typeDrift.length);
    $("type_drift_text").textContent = state.typeDrift.length
      ? `The API returned ${state.typeDrift.join(", ")} as text instead of true/false.`
      : "";
    renderLogs(cfg);
  }

  function renderBridges(cfg) {
    const wrap = $("bridges");
    wrap.replaceChildren();
    const n = bridgeCount(cfg);
    $("bridge_count").textContent = n === 1 ? "1 bridge" : `${n} bridges`;

    if (n === 0) {
      state.firstRender = false;
      wrap.append(el("div", { class: "card-in col-span-full rounded-lg border border-dashed border-gray-600 p-8 text-center text-gray-400" },
        el("p", { class: "mb-3", text: "No bridges yet. A bridge links one channel on each platform." }),
        el("button", { class: "rounded-md bg-blue-900 px-4 py-2 text-sm font-semibold text-blue-300 hover:bg-blue-800", onclick: () => openBridgeModal(null) },
          el("i", { class: "fas fa-plus pr-2" }), "Add your first bridge")));
      return;
    }

    for (let i = 0; i < n; i++) {
      const test = state.tests.get(i);
      const rows = PLATFORMS.map((p) => {
        const id = cfg.channels[p.key][i] || "";
        const hook = cfg.webhooks[p.key][i] || "";
        const result = test && id ? test.results.find((r) => r.platform === p.key) : null;
        let nameEl;
        if (!id) {
          nameEl = el("span", { class: "italic text-gray-500", text: "Not linked" });
        } else if (!p.lookup) {
          nameEl = el("span", { class: "font-medium truncate", text: "Channel" });
        } else {
          // Skeleton bar until the name arrives; varied widths look less mechanical.
          const widths = ["w-24", "w-32", "w-20", "w-28"];
          nameEl = el("span", {
            class: `my-0.5 inline-block h-4 ${widths[(i + PLATFORM_KEYS.indexOf(p.key)) % widths.length]} rounded bg-gray-700 animate-pulse`,
            role: "status",
            "aria-label": `Loading ${p.label} channel name`,
          });
          // If retries take a while, say so instead of pulsing forever. Retries keep going.
          const stall = setTimeout(() => {
            if (!nameEl.isConnected || nameEl.getAttribute("role") !== "status") return;
            nameEl.className = "inline-flex items-center gap-1.5 text-sm text-gray-400 animate-pulse";
            nameEl.replaceChildren(el("i", { class: "fas fa-circle-notch fa-spin text-xs" }), "Still loading…");
          }, 8000);
          getChannelName(p.key, id).then((name) => {
            clearTimeout(stall);
            if (name === undefined) return; // cancelled by a reload; this card is being replaced
            nameEl.removeAttribute("role");
            nameEl.removeAttribute("aria-label");
            nameEl.textContent = name ? `#${name}` : "Unknown channel";
            nameEl.className = `font-medium truncate animate-fade animate-duration-300 ${name ? "" : "text-gray-400"}`;
          });
        }
        return el("div", { class: `flex items-start gap-2 py-1.5 ${id ? "" : "opacity-60"}` },
          el("span", { class: "mt-0.5 text-gray-300", title: p.label }, platformIcon(p)),
          el("div", { class: "min-w-0 flex-1" },
            el("div", { class: "flex items-center gap-2 text-sm" }, nameEl,
              hook ? el("i", { class: "fas fa-link text-xs text-green-400", title: "Webhook configured" }) : null,
              test && id ? testIcon(p, result) : null),
            id ? el("div", { class: "truncate font-mono text-xs text-gray-400", title: id, text: id }) : null,
            result && !result.ok ? el("div", { class: "mt-0.5 break-words text-xs text-red-300", title: result.error || "", text: shorten(result.error || "Sending failed", 140) }) : null));
      });
      const linked = PLATFORM_KEYS.filter((p) => cfg.channels[p][i]).length;
      const animClass = state.firstRender ? "card-in" : state.highlight === i ? "flash" : "";
      const card = el("div", {
        "data-bridge": i,
        class: `${animClass} flex flex-col rounded-lg border border-gray-700 bg-gray-800 p-4 shadow-lg transition duration-200 hover:-translate-y-1 hover:border-blue-500/60 hover:shadow-xl hover:shadow-blue-900/30`,
        style: state.firstRender ? `animation-delay: ${100 + i * 70}ms;` : undefined,
      },
        el("div", { class: "mb-2 flex items-center justify-between" },
          el("h3", { class: "font-semibold", text: `Bridge #${i + 1}` }),
          linked < 2 ? el("span", { class: "rounded-full bg-yellow-500/10 px-2 py-0.5 text-xs text-yellow-300 ring-1 ring-inset ring-yellow-500/30", title: "A bridge needs at least two platforms to relay messages", text: "Only 1 platform" }) : null),
        el("div", { class: "flex-1 divide-y divide-gray-700" }, rows),
        test ? testSummary(test) : null,
        el("div", { class: "mt-3 flex gap-2" },
          el("button", { class: "flex-1 rounded-md bg-blue-900 px-3 py-1.5 text-sm font-semibold text-blue-300 hover:bg-blue-800", onclick: () => openBridgeModal(i) },
            el("i", { class: "fas fa-pen pr-2" }), "Edit"),
          testButton(cfg, i),
          el("button", { "data-save": true, class: "rounded-md bg-gray-700 px-3 py-1.5 text-sm text-red-300 hover:bg-red-800 hover:text-white", title: "Delete bridge", "aria-label": `Delete bridge ${i + 1}`, onclick: () => deleteBridge(i) },
            el("i", { class: "fas fa-trash" }))));
      wrap.append(card);
    }
    state.firstRender = false;
    state.highlight = null;
  }

  function renderChips(containerId, list, key, emptyText) {
    const c = $(containerId);
    c.replaceChildren();
    if (!list.length) { c.append(el("p", { class: "text-sm italic text-gray-400", text: emptyText })); return; }
    for (const value of list) {
      c.append(el("button", {
        "data-save": true,
        class: `${state.newChips.has(value) ? "chip-in " : ""}group inline-flex items-center gap-2 rounded-md bg-blue-900 px-3 py-1 text-sm font-semibold text-blue-300 hover:bg-red-800 hover:text-white`,
        title: "Click to remove",
        onclick: (e) => {
          const chip = e.currentTarget;
          chip.classList.add("chip-out");
          const next = clone(state.config);
          next[key] = next[key].filter((v) => v !== value);
          applyConfig(next, { successMessage: `Removed "${value}".` }).then((ok) => { if (!ok) chip.classList.remove("chip-out"); });
        },
      }, value, el("i", { class: "fas fa-times text-xs opacity-60 group-hover:opacity-100" })));
    }
  }

  /**
   * Shows the channel name for the ID typed into `input` inside `hint`: a skeleton while
   * loading, "#name" when found, a notice when the channel doesn't exist. Updates as you type.
   */
  function bindChannelName(input, p, hint) {
    if (!p.lookup) return;
    const run = async () => {
      const v = input.value.trim();
      hint.classList.remove("text-red-300");
      if (!v) { hint.replaceChildren(); return; }
      hint.replaceChildren(el("span", { class: "inline-block h-3 w-20 rounded bg-gray-700 align-middle animate-pulse", role: "status", "aria-label": `Loading ${p.label} channel name` }));
      const name = await getChannelName(p.key, v);
      if (input.value.trim() !== v || name === undefined) return; // input changed, or cancelled by reload
      hint.textContent = name ? `#${name}` : "Channel not found";
      hint.title = name ? `#${name}` : "Channel not found, or the Astroid bot can't see it";
      hint.classList.toggle("text-red-300", !name);
    };
    input.addEventListener("input", debounce(run, 400));
    run();
  }

  function renderLogs(cfg) {
    const wrap = $("logs_fields");
    wrap.replaceChildren();
    for (const p of PLATFORMS) {
      const input = el("input", { type: "text", id: `log_${p.key}`, value: cfg.logs[p.key] || "", placeholder: "No log channel", autocomplete: "off", spellcheck: "false",
        class: "block w-full rounded-md border border-gray-600 bg-gray-700 p-2 font-mono text-sm text-white focus:border-blue-500 focus:outline-none" });
      const hint = el("span", { class: "ml-auto min-w-0 truncate text-xs text-gray-400", "aria-live": "polite" });
      wrap.append(el("div", { class: "min-w-0" },
        el("div", { class: "mb-1 flex items-center gap-2 text-sm text-gray-300" },
          platformIcon(p), el("label", { for: `log_${p.key}`, text: p.label }), hint),
        input));
      bindChannelName(input, p, hint);
    }
  }

  // ------------------------------------------------------------ statistics
  /*
   * GET /{endpointId}/statistics ->
   *   { endpoint, messages: { total, month, periodStart }, platforms: { counts: {…}, percent: {…} } }
   * `month` resets on the 1st (UTC); `periodStart` is the unix time (seconds) of that 1st.
   * `platforms.counts` are messages sent FROM each platform.
   */
  const numberFmt = new Intl.NumberFormat("en-US");
  const fmt = (n) => numberFmt.format(n);
  const fmtPct = (p) => `${p >= 10 || p === 0 ? Math.round(p) : p.toFixed(1)}%`;
  const DAY_MS = 86400000;

  function normalizeStats(d) {
    const num = (v) => (Number.isFinite(Number(v)) && Number(v) > 0 ? Number(v) : 0);
    const now = new Date();
    const currentStart = Date.UTC(now.getUTCFullYear(), now.getUTCMonth(), 1);
    const rawStart = d?.messages?.periodStart;
    let start = typeof rawStart === "number" ? (rawStart < 1e12 ? rawStart * 1000 : rawStart) : Date.parse(rawStart);
    if (!Number.isFinite(start)) start = currentStart;
    const counts = Object.fromEntries(PLATFORM_KEYS.map((p) => [p, num(d?.platforms?.counts?.[p])]));
    return { total: num(d?.messages?.total), month: num(d?.messages?.month), periodStart: start, counts };
  }

  /** Where we are in the stats month: elapsed share, day number, length in days. */
  function monthProgress(startMs) {
    const s = new Date(startMs);
    const end = Date.UTC(s.getUTCFullYear(), s.getUTCMonth() + 1, 1);
    const days = Math.round((end - startMs) / DAY_MS);
    const elapsedMs = Math.min(Math.max(Date.now() - startMs, 0), end - startMs);
    return {
      name: s.toLocaleString("en-US", { month: "long", timeZone: "UTC" }),
      days,
      elapsedDays: elapsedMs / DAY_MS,
      day: Math.min(days, Math.floor(elapsedMs / DAY_MS) + 1),
      share: elapsedMs / (end - startMs),
    };
  }

  function statTile(label, value, sub, extra = null, delay = 0) {
    return el("div", { class: "card-in flex flex-col rounded-lg border border-gray-700 bg-gray-800 p-4 shadow-lg", style: `animation-delay: ${delay}ms;` },
      el("p", { class: "text-sm text-gray-400", text: label }),
      el("p", { class: "mt-1 truncate text-3xl font-semibold tabular-nums tracking-tight" }, value),
      sub ? el("p", { class: "mt-1 text-xs text-gray-400" }, sub) : null,
      extra);
  }

  // One tooltip shared by every chart mark; follows the pointer, or sits under a focused mark.
  function bindTip(node, lines) {
    const tip = $("stats_tip");
    const show = (x, y) => {
      tip.replaceChildren(...lines.map((l, i) => el("div", { class: i ? "text-gray-300" : "font-semibold", text: l })));
      tip.classList.remove("hidden");
      const w = tip.offsetWidth, h = tip.offsetHeight;
      tip.style.left = `${Math.max(8, Math.min(x + 14, window.innerWidth - w - 8))}px`;
      tip.style.top = `${y + 18 + h > window.innerHeight ? y - h - 12 : y + 18}px`;
    };
    const hide = () => tip.classList.add("hidden");
    node.addEventListener("mousemove", (e) => show(e.clientX, e.clientY));
    node.addEventListener("mouseleave", hide);
    node.addEventListener("focus", () => { const r = node.getBoundingClientRect(); show(r.left + 24, r.bottom - 12); });
    node.addEventListener("blur", hide);
  }

  /** Space-themed loader covering the whole statistics section: a moon orbiting a planet. */
  function renderStatsLoader() {
    // [left %, top %, delay ms] for the twinkling stars around the planet
    const STARS = [[8, 18, 0], [86, 12, 400], [18, 82, 800], [92, 70, 200], [50, 4, 600], [4, 52, 1000], [74, 92, 300]];
    $("stats_period").textContent = "";
    $("stats_body").replaceChildren(
      el("div", { class: "stats-loader card-in flex flex-col items-center justify-center rounded-lg border border-gray-700 bg-gray-800 py-12 shadow-lg", role: "status" },
        el("div", { class: "sl-scene", "aria-hidden": "true" },
          STARS.map(([x, y, d]) => el("span", { class: "sl-star", style: `left: ${x}%; top: ${y}%; animation-delay: ${d}ms;` })),
          el("div", { class: "sl-orbit" }, el("span", { class: "sl-moon" })),
          el("div", { class: "sl-planet" })),
        el("p", { class: "mt-6 text-sm text-gray-400", text: "Fetching statistics…" })));
  }

  function renderStatsError(err) {
    $("stats_period").textContent = "";
    $("stats_body").replaceChildren(
      el("div", { class: "card-in flex flex-wrap items-center gap-3 rounded-lg border border-red-500 bg-red-500/10 p-4 text-sm" },
        el("i", { class: "fas fa-times-circle text-red-400" }),
        el("span", { class: "flex-1 text-red-200", text: "Couldn't load the statistics: " + describeApiError(err) }),
        el("button", { class: "rounded-md border border-red-400 px-3 py-1.5 text-red-200 hover:bg-red-500/20", onclick: () => loadStats() },
          el("i", { class: "fas fa-redo pr-2" }), "Retry")));
  }

  function renderStats(s) {
    const m = monthProgress(s.periodStart);
    $("stats_period").textContent = `Month resets on the 1st (UTC) · ${m.name}, day ${m.day} of ${m.days}`;

    // ---- tiles
    const enoughData = m.elapsedDays >= 1; // a projection from a few hours is noise
    const projected = enoughData ? Math.round(s.month / m.share) : null;
    const perDay = enoughData ? s.month / m.elapsedDays : null;
    const monthPct = Math.round(m.share * 100);
    const meter = el("div", { class: "mt-3" },
      el("div", {
        class: "viz-track h-1.5 w-full overflow-hidden rounded-full", role: "meter",
        "aria-valuemin": 0, "aria-valuemax": m.days, "aria-valuenow": m.day,
        "aria-label": `${m.name}: day ${m.day} of ${m.days}`,
      }, el("div", { class: "viz-bar h-full rounded-full", style: `width: ${monthPct}%;` })),
      el("p", { class: "mt-1 text-xs text-gray-400", text: `${monthPct}% of ${m.name} elapsed` }));

    const tracked = PLATFORM_KEYS.reduce((a, p) => a + s.counts[p], 0);
    const ranked = PLATFORMS.map((p) => ({ p, count: s.counts[p.key], pct: tracked ? (s.counts[p.key] / tracked) * 100 : 0 }))
      .sort((a, b) => b.count - a.count); // stable: ties keep platform order
    const top = tracked ? ranked[0] : null;

    const tiles = el("div", { class: "mb-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4" },
      statTile("Messages bridged", fmt(s.total), "All time", null, 160),
      statTile(`This month`, fmt(s.month),
        s.total ? `${fmtPct((s.month / s.total) * 100)} of all-time messages` : `Since ${m.name} 1`, null, 200),
      statTile(`Projected for ${m.name}`, projected === null ? "—" : fmt(projected),
        perDay === null ? "Available from day 2 of the month" : `At the current pace of ~${fmt(Math.round(perDay))} a day`, meter, 240),
      statTile("Busiest platform",
        top ? el("span", { class: "inline-flex items-center gap-2" }, platformIcon(top.p, "!h-7 !w-7 text-2xl"), top.p.label) : "—",
        top ? `${fmtPct(top.pct)} of messages are sent from ${top.p.label}` : "No messages yet", null, 280));

    // ---- messages by platform: ranked bars, one hue, values printed on every row
    const card = el("div", { class: "card-in rounded-lg border border-gray-700 bg-gray-800 p-4 shadow-lg", style: "animation-delay: 320ms;" },
      el("div", { class: "mb-4 flex flex-wrap items-baseline justify-between gap-2" },
        el("h3", { class: "font-semibold", text: "Messages by platform" }),
        el("span", { class: "text-xs text-gray-400", text: "Where bridged messages were sent from, all time" })));

    if (!tracked) {
      card.append(el("p", { class: "rounded-md border border-dashed border-gray-600 p-6 text-center text-sm text-gray-400",
        text: s.total
          ? "No platform has been recorded for this endpoint's messages yet."
          : "No messages have been bridged yet. Statistics appear once messages flow through your bridges." }));
    } else {
      const max = ranked[0].count;
      const bars = [];
      const list = el("ul", { class: "space-y-3" }, ranked.map(({ p, count, pct }, i) => {
        const width = count ? Math.max((count / max) * 100, 0.75) : 0;
        const bar = el("div", { class: "viz-bar h-full rounded-r", style: "width: 0%;" });
        bars.push([bar, width]);
        const row = el("li", {
          tabindex: 0,
          class: `-mx-2 rounded-md px-2 py-1 outline-none hover:bg-gray-700/40 focus-visible:ring-2 focus-visible:ring-blue-400 ${count ? "" : "opacity-60"}`,
          "aria-label": `${p.label}: ${fmt(count)} messages, ${fmtPct(pct)}`,
        },
          el("div", { class: "mb-1 flex items-center gap-2 text-sm" },
            el("span", { class: "text-gray-300" }, platformIcon(p)),
            el("span", { class: "font-medium", text: p.label }),
            el("span", { class: "ml-auto tabular-nums", text: fmt(count) }),
            el("span", { class: "w-12 text-right text-xs tabular-nums text-gray-400", text: fmtPct(pct) })),
          // Bar sits on a hairline baseline; the rounded end is the data end.
          el("div", { class: "h-2.5 border-l border-gray-500" }, bar));
        bindTip(row, [p.label, `${fmt(count)} messages`, `${fmtPct(pct)} of messages with a platform`, `Rank ${i + 1} of ${ranked.length}`]);
        return row;
      }));
      card.append(list);
      // Grow the bars in on the next frame so the width transition plays.
      requestAnimationFrame(() => requestAnimationFrame(() => bars.forEach(([b, w]) => { b.style.width = `${w}%`; })));

      if (tracked < s.total) {
        card.append(el("p", { class: "mt-4 text-xs text-gray-400",
          text: `${fmt(s.total - tracked)} of ${fmt(s.total)} messages have no platform recorded, so they aren't included above.` }));
      }

      // Table view of the same numbers.
      card.append(el("details", { class: "mt-4 text-sm" },
        el("summary", { class: "cursor-pointer select-none text-gray-400 hover:text-white", text: "Show as table" }),
        el("table", { class: "mt-2 w-full text-left tabular-nums" },
          el("thead", { class: "text-xs text-gray-400" }, el("tr", {},
            el("th", { class: "py-1 font-medium", text: "Platform" }),
            el("th", { class: "py-1 text-right font-medium", text: "Messages" }),
            el("th", { class: "py-1 text-right font-medium", text: "Share" }))),
          el("tbody", { class: "divide-y divide-gray-700" },
            ranked.map(({ p, count, pct }) => el("tr", {},
              el("td", { class: "py-1.5", text: p.label }),
              el("td", { class: "py-1.5 text-right", text: fmt(count) }),
              el("td", { class: "py-1.5 text-right", text: fmtPct(pct) }))),
            el("tr", { class: "font-semibold" },
              el("td", { class: "py-1.5", text: "Total" }),
              el("td", { class: "py-1.5 text-right", text: fmt(tracked) }),
              el("td", { class: "py-1.5 text-right", text: "100%" }))))));
    }

    $("stats_body").replaceChildren(tiles, card);
  }

  let statsRequest = 0;
  async function loadStats() {
    const id = ++statsRequest;
    renderStatsLoader();
    try {
      const data = await api(`/${endpointId}/statistics`);
      if (id !== statsRequest) return; // a newer load is running
      state.stats = normalizeStats(data);
      renderStats(state.stats);
    } catch (e) {
      if (id !== statsRequest) return;
      if (state.stats) {
        // Keep showing the last numbers we had.
        renderStats(state.stats);
        toast("Couldn't refresh the statistics: " + describeApiError(e), "error");
      } else renderStatsError(e);
    }
  }

  // ----------------------------------------------------------- bridge test
  /** The channel ID sent to the test endpoint: the first channel of this bridge the test can reach. */
  function testChannel(cfg, index) {
    for (const p of TEST_PLATFORMS) if (cfg.channels[p][index]) return cfg.channels[p][index];
    return null;
  }

  function testButton(cfg, i) {
    const running = state.testing.has(i);
    const canTest = testChannel(cfg, i) !== null;
    return el("button", {
      "data-save": true,
      class: "rounded-md bg-gray-700 px-3 py-1.5 text-sm text-blue-300 hover:bg-gray-600 disabled:cursor-not-allowed disabled:opacity-50",
      title: canTest ? "Send a test message to every channel of this bridge" : "Link a Discord, Nerimity or Stoat channel to test this bridge",
      "aria-label": `Test bridge ${i + 1}`,
      disabled: running || !canTest || state.busy,
      onclick: () => testBridge(i),
    }, el("i", { class: running ? "fas fa-circle-notch fa-spin" : "fas fa-vial" }));
  }

  function testIcon(p, result) {
    if (!result) {
      return el("i", { class: "fas fa-minus-circle text-xs text-gray-500", title: `${p.label} isn't covered by the bridge test` });
    }
    return result.ok
      ? el("i", { class: "fas fa-check-circle text-xs text-green-400", title: "Test message delivered" })
      : el("i", { class: "fas fa-times-circle text-xs text-red-400", title: `Test message failed: ${result.error || "unknown error"}` });
  }

  function testSummary(test) {
    const sent = test.results.filter((r) => r.ok).length;
    const total = test.results.length;
    const color = sent === total ? "text-green-300" : sent ? "text-yellow-300" : "text-red-300";
    const time = new Date(test.at).toLocaleTimeString([], { hour: "2-digit", minute: "2-digit" });
    return el("p", { class: `mt-2 text-xs ${color}`, role: "status" },
      el("i", { class: "fas fa-vial pr-2" }), `Tested at ${time}: ${sent} of ${total} delivered`);
  }

  async function testBridge(index) {
    if (state.testing.has(index) || state.busy) return;
    const cfg = state.config;
    const channelId = testChannel(cfg, index);
    if (!channelId) return;
    const targets = TEST_PLATFORMS.filter((p) => cfg.channels[p][index]).map((p) => PLATFORM_BY_KEY[p].label);
    const confirmed = await askConfirm({
      title: `Send a test message to bridge #${index + 1}?`,
      message: `Astroid posts a visible test message in ${targets.length > 1 ? "each linked channel" : "the linked channel"}:`,
      details: cfg.channels.guilded[index] ? [...targets, "Guilded (not tested, the API can't post there)"] : targets,
      confirmLabel: "Send test",
      confirmIcon: "fa-vial",
    });
    // The config or a save may have changed while the dialog was open.
    if (!confirmed || state.testing.has(index) || state.busy || testChannel(state.config, index) !== channelId) return;

    const version = state.configVersion;
    state.testing.add(index);
    renderBridges(state.config);
    let data = null;
    let failure = null;
    try {
      data = await api(`/${endpointId}/test`, { method: "POST", body: { channel_id: channelId } });
    } catch (e) {
      // 502 = nothing was delivered; the body still lists why per platform.
      if (e instanceof ApiError && e.data && Array.isArray(e.data.results)) data = e.data;
      else failure = e;
    }
    state.testing.delete(index);

    if (failure) {
      const hint = failure.status === 404 ? "\nReload the config, the bridge may have changed elsewhere." : "";
      toast(`Couldn't test bridge #${index + 1}: ${describeApiError(failure)}${hint}`, "error", 8000);
      renderBridges(state.config);
      return;
    }

    const results = data.results.filter((r) => r && typeof r.platform === "string");
    const tested = Number.isInteger(data.bridge?.index) ? data.bridge.index : index;
    if (version === state.configVersion) state.tests.set(tested, { at: Date.now(), results });
    renderBridges(state.config);

    const label = (r) => PLATFORM_BY_KEY[r.platform]?.label || r.platform;
    const ok = results.filter((r) => r.ok);
    const failed = results.filter((r) => !r.ok);
    const moved = tested !== index ? `\nNote: the API tested bridge #${tested + 1}, not #${index + 1}. Reload the config.` : "";
    if (!failed.length) {
      toast(`Bridge #${tested + 1}: test message delivered to ${ok.map(label).join(", ")}.${moved}`, moved ? "warning" : "success");
    } else {
      const lines = failed.map((r) => `• ${label(r)}: ${r.error || "sending failed"}`).join("\n");
      toast(`Bridge #${tested + 1}: ${ok.length ? `delivered to ${ok.map(label).join(", ")}, but failed for` : "test message failed for"}:\n${lines}${moved}`, ok.length ? "warning" : "error", 0);
    }
  }

  // ---------------------------------------------------------- bridge modal
  let editingIndex = null;

  function openModal(id, focusTarget = null) {
    const m = $(id);
    m.classList.remove("is-closing", "hidden");
    const first = focusTarget || m.querySelector("input:not(.sr-only), textarea, button");
    if (first) setTimeout(() => first.focus(), 50);
  }
  function closeModal(id) {
    const m = $(id);
    if (m.classList.contains("hidden") || m.classList.contains("is-closing")) return;
    // Closing the confirmation dialog any other way (Escape, Cancel) counts as "no".
    if (id === "confirm-modal" && confirmResolve) { settleConfirm(false); return; }
    m.classList.add("is-closing");
    setTimeout(() => {
      if (!m.classList.contains("is-closing")) return; // re-opened meanwhile
      m.classList.add("hidden");
      m.classList.remove("is-closing");
    }, 170);
  }

  // ---------------------------------------------------- confirmation dialog
  /*
   * In-page replacement for window.confirm(). Resolves true when confirmed, false when
   * cancelled (Cancel button or Escape).
   *   tone: "info" | "warning" | "danger"   details: extra lines shown as a bullet list
   */
  const CONFIRM_TONES = {
    info: { border: "border-gray-700", title: "text-white", icon: "fa-question-circle text-blue-300", button: "bg-blue-900 text-blue-300 hover:bg-blue-800" },
    warning: { border: "border-yellow-500", title: "text-yellow-300", icon: "fa-exclamation-triangle", button: "bg-yellow-600 text-white hover:bg-yellow-500" },
    danger: { border: "border-red-500", title: "text-red-300", icon: "fa-exclamation-triangle", button: "bg-red-600 text-white hover:bg-red-500" },
  };
  let confirmResolve = null;
  let confirmReturnFocus = null;

  function askConfirm({ title, message = "", details = [], confirmLabel = "Confirm", confirmIcon = "fa-check", tone = "info" }) {
    if (confirmResolve) settleConfirm(false); // only one question at a time
    const t = CONFIRM_TONES[tone] || CONFIRM_TONES.info;
    $("confirm_panel").className = `w-full max-w-md rounded-lg border ${t.border} bg-gray-800 p-6 text-white shadow-lg`;
    const titleEl = $("confirm_title");
    titleEl.className = `mb-3 text-lg font-bold ${t.title}`;
    titleEl.replaceChildren(el("i", { class: `fas ${t.icon} pr-2` }), title);
    $("confirm_body").replaceChildren(
      ...String(message).split("\n").filter(Boolean).map((line) => el("p", { text: line })),
      details.length ? el("ul", { class: "list-disc space-y-1 pl-5" }, details.map((d) => el("li", { text: d }))) : null);
    const ok = $("confirm_ok");
    ok.className = `rounded-md px-4 py-2 font-semibold ${t.button}`;
    ok.replaceChildren(el("i", { class: `fas ${confirmIcon} pr-2` }), confirmLabel);
    confirmReturnFocus = document.activeElement;
    // Destructive actions default to Cancel so a stray Enter doesn't confirm them.
    openModal("confirm-modal", tone === "danger" ? $("confirm_cancel") : ok);
    return new Promise((resolve) => { confirmResolve = resolve; });
  }

  function settleConfirm(value) {
    const resolve = confirmResolve;
    confirmResolve = null;
    closeModal("confirm-modal");
    const back = confirmReturnFocus;
    confirmReturnFocus = null;
    if (back && back.isConnected && typeof back.focus === "function") back.focus();
    if (resolve) resolve(value);
  }

  function openBridgeModal(index) {
    editingIndex = index;
    const cfg = state.config;
    $("bridge_modal_title").textContent = index === null ? "Add bridge" : `Edit bridge #${index + 1}`;
    $("bridge_errors").replaceChildren();
    $("bridge_errors").classList.add("hidden");
    const wrap = $("bridge_fields");
    wrap.replaceChildren();
    for (const p of PLATFORMS) {
      const id = index === null ? "" : cfg.channels[p.key][index] || "";
      const hook = index === null ? "" : cfg.webhooks[p.key][index] || "";
      const nameHint = el("span", { class: "ml-auto min-w-0 truncate text-xs text-gray-400", "aria-live": "polite" });
      const channelInput = el("input", { type: "text", id: `bf_ch_${p.key}`, value: id, placeholder: "Channel ID", autocomplete: "off", spellcheck: "false",
        class: "block w-full rounded-md border border-gray-600 bg-gray-700 p-2 font-mono text-sm text-white focus:border-blue-500 focus:outline-none" });
      bindChannelName(channelInput, p, nameHint);
      wrap.append(el("fieldset", { class: "rounded-md border border-gray-700 p-3" },
        el("legend", { class: "flex items-center gap-2 px-1 text-sm font-semibold" }, platformIcon(p), p.label),
        el("div", { class: "mb-1 flex items-center gap-2" }, el("label", { for: `bf_ch_${p.key}`, class: "text-xs text-gray-300", text: "Channel ID" }), nameHint),
        channelInput,
        el("label", { for: `bf_wh_${p.key}`, class: "mb-1 mt-2 block text-xs text-gray-300", text: `Webhook URL${p.key === "discord" ? "" : " (optional)"}` }),
        el("input", { type: "url", id: `bf_wh_${p.key}`, value: hook, placeholder: "https://…", autocomplete: "off", spellcheck: "false",
          class: "block w-full rounded-md border border-gray-600 bg-gray-700 p-2 font-mono text-sm text-white focus:border-blue-500 focus:outline-none" })));
    }
    $("bridge_delete").classList.toggle("hidden", index === null);
    openModal("bridge-modal");
  }

  function debounce(fn, ms) {
    let t;
    return (...a) => { clearTimeout(t); t = setTimeout(() => fn(...a), ms); };
  }

  async function saveBridge() {
    const cfg = state.config;
    const index = editingIndex === null ? bridgeCount(cfg) : editingIndex;
    const next = clone(cfg);
    const problems = [];
    let linked = 0;

    for (const p of PLATFORMS) {
      const id = $(`bf_ch_${p.key}`).value.trim();
      const hook = $(`bf_wh_${p.key}`).value.trim();
      if (id) linked++;
      if (hook && !id) problems.push(`${p.label}: a webhook needs a channel ID.`);
      if (hook && !/^https:\/\/\S+$/.test(hook)) problems.push(`${p.label}: the webhook must be an https:// URL.`);
      const usedAt = cfg.channels[p.key].indexOf(id);
      if (id && usedAt !== -1 && usedAt !== index) problems.push(`${p.label}: channel ${id} is already used in bridge #${usedAt + 1}.`);
      setAt(next.channels[p.key], index, id);
      setAt(next.webhooks[p.key], index, hook);
    }
    if (linked === 0) problems.push("Enter at least one channel ID.");

    const box = $("bridge_errors");
    box.replaceChildren(...problems.map((m) => el("li", { text: m })));
    box.classList.toggle("hidden", !problems.length);
    if (problems.length) { replay(box, "shake-x"); return; }

    const formatWarnings = validateConfig(next).warnings.filter((w) => /^channels\./.test(w.path) && w.path.endsWith(`[${index}]`));
    if (linked === 1 && !(await askConfirm({
      title: "Save with only one platform?",
      message: "Only one platform is linked, so this bridge won't relay messages until you link another one.",
      confirmLabel: "Save anyway",
      confirmIcon: "fa-save",
      tone: "warning",
    }))) return;
    if (formatWarnings.length && !(await askConfirm({
      title: "Some channel IDs look wrong",
      message: "Check these before saving:",
      details: formatWarnings.map((w) => w.msg),
      confirmLabel: "Save anyway",
      confirmIcon: "fa-save",
      tone: "warning",
    }))) return;

    state.highlight = index;
    const ok = await applyConfig(next, { successMessage: editingIndex === null ? "Bridge added." : `Bridge #${index + 1} saved.` });
    state.highlight = null;
    if (ok) closeModal("bridge-modal");
  }

  async function deleteBridge(index) {
    if (!(await askConfirm({
      title: `Delete bridge #${index + 1}?`,
      message: "Its channels and webhooks are removed on every platform. Bridges after it move up one position.",
      confirmLabel: "Delete bridge",
      confirmIcon: "fa-trash",
      tone: "danger",
    }))) return;
    const card = document.querySelector(`[data-bridge="${index}"]`);
    if (card) card.classList.add("is-pending");
    const next = clone(state.config);
    for (const key of NESTED_LIST_KEYS) {
      for (const p of PLATFORM_KEYS) {
        if (index < next[key][p].length) next[key][p].splice(index, 1);
        trimTrailingEmpty(next[key][p]);
      }
    }
    const ok = await applyConfig(next, { successMessage: `Bridge #${index + 1} deleted.` });
    if (ok) closeModal("bridge-modal");
    else if (card) card.classList.remove("is-pending");
  }

  // ------------------------------------------------------- settings forms
  function addChip(inputId, key, label) {
    const input = $(inputId);
    const values = input.value.split(",").map((s) => s.trim()).filter(Boolean);
    if (!values.length) return;
    const fresh = values.filter((v) => !state.config[key].includes(v));
    if (!fresh.length) { toast(`Already in the ${label}.`, "info", 2500); return; }
    const next = clone(state.config);
    next[key].push(...fresh);
    fresh.forEach((v) => state.newChips.add(v));
    applyConfig(next, { successMessage: `Added ${fresh.map((v) => `"${v}"`).join(", ")} to the ${label}.` }).then((ok) => { if (ok) input.value = ""; });
  }

  function saveToggle(key, checkbox) {
    const next = clone(state.config);
    next[key] = checkbox.checked;
    return applyConfig(next, { successMessage: `${key} turned ${checkbox.checked ? "on" : "off"}.` }).then((ok) => {
      if (!ok) checkbox.checked = state.config[key];
      return ok;
    });
  }

  function saveLogs() {
    const next = clone(state.config);
    for (const p of PLATFORM_KEYS) next.logs[p] = $(`log_${p}`).value.trim() || null;
    applyConfig(next, { successMessage: "Log channels saved." });
  }

  // ---------------------------------------------------------- JSON editor
  function openJsonWarning() {
    $("json_ack").checked = false;
    $("json_continue").disabled = true;
    openModal("json-warning-modal");
  }

  function openJsonEditor() {
    closeModal("json-warning-modal");
    $("json_text").value = JSON.stringify(state.config, null, 2);
    $("json_send_ack").checked = false;
    resetJsonReview();
    runJsonCheck();
    openModal("json-modal");
    $("json_text").focus();
  }

  function parseJsonWithPosition(text) {
    try {
      return { value: JSON.parse(text) };
    } catch (e) {
      let line, col;
      const lc = /line (\d+) column (\d+)/i.exec(e.message);
      const pos = /position (\d+)/i.exec(e.message);
      if (lc) { line = +lc[1]; col = +lc[2]; }
      else if (pos) {
        const before = text.slice(0, +pos[1]);
        line = before.split("\n").length;
        col = before.length - before.lastIndexOf("\n");
      }
      return { error: e.message.replace(/^JSON\.parse: /, ""), line, col, index: pos ? +pos[1] : undefined };
    }
  }

  /** Runs JSON + type check and updates the status panel. Returns the result. */
  function runJsonCheck() {
    const text = $("json_text").value;
    const out = $("json_status");
    out.replaceChildren();
    const parsed = parseJsonWithPosition(text);
    if (parsed.error) {
      out.append(statusLine("error", `Invalid JSON${parsed.line ? ` (line ${parsed.line}, column ${parsed.col})` : ""}: ${parsed.error}`));
      setJsonState("invalid");
      return { ok: false };
    }
    const { errors, warnings } = validateConfig(parsed.value);
    if (!errors.length && !warnings.length) out.append(statusLine("success", "Valid JSON. Type check passed."));
    errors.forEach((e) => out.append(statusLine("error", `${e.path}: ${e.msg}`)));
    warnings.forEach((w) => out.append(statusLine("warning", `${w.path}: ${w.msg}`)));
    if (errors.length) out.prepend(statusLine("error", `Type check failed with ${errors.length} error${errors.length > 1 ? "s" : ""}. Fix these before saving.`, true));
    setJsonState(errors.length ? "invalid" : warnings.length ? "warn" : "valid");
    return { ok: !errors.length, value: parsed.value, errors, warnings };
  }

  function statusLine(kind, text, bold = false) {
    const icon = { error: "fa-times-circle text-red-400", warning: "fa-exclamation-triangle text-yellow-400", success: "fa-check-circle text-green-400" }[kind];
    return el("li", { class: `flex gap-2 ${bold ? "font-semibold" : ""}` }, el("i", { class: `fas ${icon} mt-0.5` }), el("span", { class: "break-words", text }));
  }

  function setJsonState(s) {
    const badge = $("json_badge");
    const map = {
      valid: ["Valid", "bg-green-500/10 text-green-300 ring-green-500/30"],
      warn: ["Valid, with warnings", "bg-yellow-500/10 text-yellow-300 ring-yellow-500/30"],
      invalid: ["Invalid", "bg-red-500/10 text-red-300 ring-red-500/30"],
    }[s];
    badge.textContent = map[0];
    badge.className = `rounded-full px-2 py-0.5 text-xs ring-1 ring-inset ${map[1]}`;
  }

  function resetJsonReview() {
    $("json_review").classList.add("hidden");
    $("json_review_list").replaceChildren();
    $("json_send").classList.add("hidden");
    $("json_review_btn").classList.remove("hidden");
    $("json_send_ack").checked = false;
    $("json_send").disabled = true;
  }

  /** Step 1 of saving: JSON + type check, then show exactly what will be sent. */
  function reviewJson() {
    const res = runJsonCheck();
    if (!res.ok) {
      replay($("json_status"), "shake-x");
      toast("Fix the errors listed under the editor first. Nothing was sent.", "error");
      return;
    }
    const next = cleanConfig(res.value);
    const plan = planChanges(state.config, next);
    const list = $("json_review_list");
    list.replaceChildren();
    if (!plan.changes.length) {
      toast("No changes compared to the current config.", "info", 3000);
      return;
    }
    plan.changes.forEach((c) => list.append(el("li", { class: "font-mono text-xs", text: c })));
    if (res.warnings.length) list.append(el("li", { class: "text-yellow-300 text-xs mt-2", text: `${res.warnings.length} warning(s) above. Review them before sending.` }));
    $("json_review").classList.remove("hidden");
    $("json_review_btn").classList.add("hidden");
    $("json_send").classList.remove("hidden");
    $("json_send").disabled = !$("json_send_ack").checked;
  }

  /** Step 2: re-check (the text could have changed) and send. */
  async function sendJson() {
    const res = runJsonCheck();
    if (!res.ok) { resetJsonReview(); return; }
    const ok = await applyConfig(res.value, { successMessage: "Config from the JSON editor saved." });
    if (ok) closeModal("json-modal");
  }

  // ------------------------------------------------------------------ init
  function wire() {
    $("add").addEventListener("click", () => state.config && openBridgeModal(null));
    $("add_bridge_btn").addEventListener("click", () => openBridgeModal(null));
    $("refresh_btn").addEventListener("click", async () => { resetChannelNames(); if (await reload({ quiet: true })) toast("Config reloaded.", "success", 2000); healthCheck(); loadStats(); });
    $("repair_btn").addEventListener("click", repairEndpoint);

    $("bridge_save").addEventListener("click", saveBridge);
    $("bridge_delete").addEventListener("click", () => deleteBridge(editingIndex));
    $("bridge_form").addEventListener("submit", (e) => { e.preventDefault(); saveBridge(); });

    $("save").addEventListener("click", () => addChip("blacklist-input", "blacklist", "blacklist"));
    $("blacklist-input").addEventListener("keydown", (e) => { if (e.key === "Enter") addChip("blacklist-input", "blacklist", "blacklist"); });
    $("allowed_add").addEventListener("click", () => addChip("allowed-input", "allowed-ids", "allowed IDs"));
    $("allowed-input").addEventListener("keydown", (e) => { if (e.key === "Enter") addChip("allowed-input", "allowed-ids", "allowed IDs"); });
    $("opt_emoji_filtering").addEventListener("change", (e) => saveToggle("emoji_filtering", e.target));
    // Self-user stops Astroid from bridging, so turning it ON needs confirmation.
    $("opt_self_user").addEventListener("change", (e) => {
      if (e.target.checked && !state.config["self-user"]) {
        e.target.checked = false;
        openModal("self-user-modal");
        return;
      }
      saveToggle("self-user", e.target);
    });
    $("self_user_confirm").addEventListener("click", async () => {
      const cb = $("opt_self_user");
      cb.checked = true;
      if (await saveToggle("self-user", cb)) closeModal("self-user-modal");
    });
    $("self_user_banner_off").addEventListener("click", () => {
      const cb = $("opt_self_user");
      cb.checked = false;
      saveToggle("self-user", cb);
    });
    $("logs_save").addEventListener("click", saveLogs);
    $("type_drift_fix").addEventListener("click", () => applyConfig(clone(state.config), { successMessage: "Settings re-sent as true/false." }));

    $("json_open").addEventListener("click", openJsonWarning);
    $("json_ack").addEventListener("change", (e) => { $("json_continue").disabled = !e.target.checked; });
    $("json_continue").addEventListener("click", openJsonEditor);
    $("json_text").addEventListener("input", debounce(() => { resetJsonReview(); runJsonCheck(); }, 250));
    $("json_text").addEventListener("keydown", (e) => {
      if (e.key === "Tab") { // indent instead of leaving the textarea
        e.preventDefault();
        const t = e.target;
        const s = t.selectionStart;
        t.setRangeText("  ", s, t.selectionEnd, "end");
        t.dispatchEvent(new Event("input"));
      }
    });
    $("json_format").addEventListener("click", () => {
      const p = parseJsonWithPosition($("json_text").value);
      if (p.error) { runJsonCheck(); return; }
      $("json_text").value = JSON.stringify(p.value, null, 2);
      resetJsonReview();
      runJsonCheck();
    });
    $("json_reset").addEventListener("click", async () => {
      if (!(await askConfirm({
        title: "Discard your edits?",
        message: "The editor goes back to the current config. Your unsaved edits are lost.",
        confirmLabel: "Discard edits",
        confirmIcon: "fa-undo",
        tone: "warning",
      }))) return;
      $("json_text").value = JSON.stringify(state.config, null, 2);
      resetJsonReview();
      runJsonCheck();
    });
    $("json_review_btn").addEventListener("click", reviewJson);
    $("json_send_ack").addEventListener("change", (e) => { $("json_send").disabled = !e.target.checked || state.busy; });
    $("json_send").addEventListener("click", sendJson);

    document.querySelectorAll("[data-close]").forEach((b) => b.addEventListener("click", () => closeModal(b.dataset.close)));
    $("confirm_ok").addEventListener("click", () => settleConfirm(true));
    $("confirm_cancel").addEventListener("click", () => settleConfirm(false));
    document.addEventListener("keydown", async (e) => {
      if (e.key !== "Escape") return;
      // Topmost open modal; the confirmation dialog is last in the page, so it wins when open.
      const open = [...document.querySelectorAll("[data-modal]:not(.hidden):not(.is-closing)")].pop();
      if (!open) return;
      const jsonEdited = open.id === "json-modal" && $("json_text").value !== JSON.stringify(state.config, null, 2);
      if (jsonEdited && !(await askConfirm({
        title: "Close the JSON editor?",
        message: "Your unsaved edits are lost.",
        confirmLabel: "Close editor",
        confirmIcon: "fa-times",
        tone: "warning",
      }))) return;
      closeModal(open.id);
    });

    const avatar = localStorage.getItem("avatar");
    if (avatar && /^https:\/\//.test(avatar)) {
      $("profileimage").src = avatar;
      $("profileimage").classList.remove("hidden");
    }
  }

  async function init() {
    wire();
    const loading = $("loading-state");
    loading.textContent = "Fetching config…";
    try {
      await reload();
    } catch (e) {
      loading.textContent = "";
      const box = $("load_error");
      box.classList.remove("hidden");
      $("load_error_text").textContent = e.status === 401
          ? (token && token.startsWith("dash_")
            ? "Your dashboard session has expired. Run /dashboard again to get a new access code."
            : "Your token is invalid or was revoked.")
        : e.status === 403 ? "This endpoint is suspended."
        : e.status === 404 ? "This endpoint doesn't exist."
        : `Couldn't load the endpoint: ${e.message}`;
      return;
    }
    $("loader").classList.add("hidden");
    $("main").classList.remove("hidden");
    healthCheck();
    loadStats();
  }

  init();
})();
