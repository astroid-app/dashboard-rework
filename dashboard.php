<?php require_once __DIR__ . '/inc/asset.php'; ?>
<?php include 'inc/decoration.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>💖 Astroid Orbit Hub | Dashboard</title>

  <link href="<?= asset('/src/styles/output.css') ?>" rel="stylesheet">
  <link rel="stylesheet" href="https://rsms.me/inter/inter.css">
  <link rel="stylesheet" href="<?= asset('/src/assets/overrides.css') ?>">
  <link rel="icon" href="favicon.png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

  <meta name="description" content="Astroid enables seamless integration of Discord, Nerimity and Revolt servers. Messaging across platforms, fostering streamlined communication on community growth. Expand your reach and engage with a broader audience, accelerating online community development.">
  <meta name="author" content="💖 Astroid Orbit Hub">
  <meta content="#3D66EEFF" data-react-helmet="true" name="theme-color">
  <meta property="og:image" content="favicon.png">

  <?php include 'inc/check.php'; ?>
</head>


<body class="oh bg-gray-900 text-white" data-scroll-container>
  <header class="bg-gray-800 border-b border-gray-700 sticky top-0 animate-fade-down animate-duration-[500ms]" style="z-index: 100 !important;">
    <nav class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-2 p-2 lg:px-8" aria-label="Global">
      <div class="flex lg:flex-1">
        <a href="/" class="-m-1.5 p-1.5 text-blue-300">
          <span class="sr-only">Astroid</span>
          <img class="h-10 w-auto" src="https://astroid.cc/src/assets/img/astroid_banner_crop.png" alt="">
          Orbit Hub
        </a>
      </div>
      <div class="flex flex-wrap items-center justify-end gap-y-2 lg:flex-1">
        <a id="add" role="button" tabindex="0" style="cursor: pointer;" class="mr-4 text-white bg-blue-900 hover:bg-blue-700 focus:outline-none border border-blue-400 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded-md px-4 py-2">
          <i class="fas fa-plus pr-2"></i> Add bridge
        </a>
        <a id="logout" role="button" tabindex="0" style="cursor: pointer;" class="text-white bg-blue-900 hover:bg-blue-700 focus:outline-none border border-blue-400 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded-md px-4 py-2">
          <i class="fas fa-sign-out-alt pr-2"></i> Logout
        </a>
        <img id="profileimage" alt="User Profile" width="40" height="40" class="hidden rounded-full border border-gray-700 w-10 h-10 ml-5" onerror="this.classList.add('hidden');">
        <div class="relative flex items-center ml-5">
          <span id="endpoint_status_pulse" class="inline-block w-3 h-3 bg-gray-500 rounded-full animate-pulse animate-infinite animate-duration-[2000ms] absolute" style="z-index: 2;" title="Endpoint status"></span>
          <span id="endpoint_status_ping" class="inline-block w-3 h-3 bg-gray-500 rounded-full animate-ping animate-infinite animate-duration-[2000ms] absolute" style="z-index: 1;" title="Endpoint status"></span>
          <span class="ml-5 text-white" id="health_message">-</span>
          <button id="repair_btn" class="hidden ml-3 rounded-md border border-yellow-500 px-2 py-1 text-xs text-yellow-300 hover:bg-yellow-500/10" title="Add any missing config keys with default values">
            <i class="fas fa-wrench pr-1"></i> Repair
          </button>
        </div>
      </div>
    </nav>
  </header>

  <div id="loader" class="flex flex-col items-center justify-center min-h-screen" style="z-index: 300;">
    <div class="animate-wiggle">
      <svg viewBox="0 0 24 24" class="animate-shake animate-infinite animate-duration-300 animate-ease-linear" fill="none" transform="rotate(45)" xmlns="http://www.w3.org/2000/svg" stroke="#ffffff" width="100" height="100">
        <path d="M17 12C15.8757 13.1243 11.5 16.5 11.5 16.5M17 12C20 9 20 7 20 4C17 4 15 4 12 7M17 12L17.4752 14.376C17.8031 16.0153 17.29 17.71 16.1078 18.8922L14.9374 20.0626C14.4676 20.5324 13.6788 20.4219 13.3562 19.8411L11.5 16.5M12 7L7.5 12.5M12 7L9.62395 6.52479C7.98465 6.19693 6.28996 6.71004 5.10784 7.89216L3.93743 9.06257C3.46765 9.53235 3.57813 10.3212 4.1589 10.6438L7.5 12.5M7.5 12.5L11.5 16.5M15.5 8.50049L14.5 9.50049M3 21L6.39223 20.3216C7.32708 20.1346 8 19.3138 8 18.3604L8 18C8 16.8954 7.10457 16 6 16L5.63961 16C4.68625 16 3.86542 16.6729 3.67845 17.6078L3 21Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
      </svg>
    </div>
    <div id="loading-state" class="mt-4 text-lg font-medium">Loading...</div>
    <div id="load_error" class="hidden mt-4 max-w-md rounded-lg border border-red-500 bg-gray-800 p-4 text-center">
      <p id="load_error_text" class="mb-3 text-red-300"></p>
      <a href="/login.php" onclick="localStorage.removeItem('token'); localStorage.removeItem('session_expires_at');" class="inline-block rounded-md bg-blue-900 px-4 py-2 text-sm font-semibold text-blue-300 hover:bg-blue-800">Back to login</a>
    </div>
  </div>

  <main id="main" class="hidden mx-auto max-w-7xl px-4 py-6">
    <!-- Overview bar -->
    <div class="card-in mb-6 flex flex-wrap items-center justify-between gap-3">
      <div>
        <h1 class="text-2xl font-bold">Endpoint <span id="endpoint_label" class="font-mono text-blue-300"></span></h1>
        <p class="text-sm text-gray-400"><span id="bridge_count"></span> · bridges pair channels by position across platforms</p>
      </div>
      <div class="flex flex-wrap items-center gap-2">
        <span id="busy_indicator" class="hidden text-sm text-gray-400"><i class="fas fa-circle-notch fa-spin pr-1"></i> Saving…</span>
        <button id="refresh_btn" class="rounded-md border border-gray-600 px-3 py-2 text-sm hover:bg-gray-800"><i class="fas fa-sync-alt pr-2"></i>Reload</button>
        <button id="json_open" class="rounded-md border border-yellow-500 px-3 py-2 text-sm text-yellow-300 hover:bg-yellow-500/10"><i class="fas fa-code pr-2"></i>Edit raw JSON</button>
      </div>
    </div>

    <!-- Self-user warning (shown while self-user is on) -->
    <div id="self_user_banner" role="alert" class="hidden mb-6 flex flex-wrap items-start gap-3 rounded-lg border border-red-500 bg-red-500/10 p-4 animate-fade-down animate-duration-300">
      <i class="fas fa-exclamation-triangle mt-1 text-xl text-red-400"></i>
      <div class="min-w-0 flex-1">
        <p class="font-semibold text-red-300">Self-user mode is on. Astroid is not bridging messages for this endpoint.</p>
        <p class="mt-1 text-sm text-gray-300">While <code>self-user</code> is enabled, the Astroid API no longer relays messages between your bridged channels. You have to handle the bridging yourself, for example with your own bot or script that sends messages through the API.</p>
      </div>
      <button id="self_user_banner_off" data-save class="rounded-md border border-red-400 px-3 py-1.5 text-sm text-red-200 hover:bg-red-500/20"><i class="fas fa-power-off pr-2"></i>Turn off self-user</button>
    </div>

    <!-- Bridges -->
    <section class="mb-10">
      <div class="card-in mb-4 flex items-center justify-between" style="animation-delay: 60ms;">
        <h2 class="text-xl font-semibold"><i class="fas fa-project-diagram pr-2"></i>Bridges</h2>
        <button id="add_bridge_btn" class="rounded-md bg-blue-900 px-3 py-1.5 text-sm font-semibold text-blue-300 hover:bg-blue-800"><i class="fas fa-plus pr-2"></i>Add bridge</button>
      </div>
      <div id="bridges" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"></div>
    </section>

    <!-- Statistics -->
    <section class="mb-10" aria-labelledby="stats_title">
      <div class="card-in mb-4 flex flex-wrap items-baseline justify-between gap-2" style="animation-delay: 140ms;">
        <h2 id="stats_title" class="text-xl font-semibold"><i class="fas fa-chart-bar pr-2"></i>Statistics</h2>
        <span id="stats_period" class="text-sm text-gray-400"></span>
      </div>
      <div id="stats_body" aria-live="polite"></div>
    </section>

    <!-- Settings -->
    <h2 class="card-in mb-4 text-xl font-semibold" style="animation-delay: 200ms;"><i class="fas fa-sliders-h pr-2"></i>Settings</h2>
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
      <section style="animation-delay: 260ms;" class="card-in rounded-lg border border-gray-700 bg-gray-800 p-4 shadow-lg">
        <h3 class="mb-3 font-semibold">Behaviour</h3>
        <div id="type_drift" class="hidden mb-3 flex flex-wrap items-center gap-2 rounded-md border border-yellow-500 bg-yellow-500/10 px-3 py-2 text-xs text-yellow-200">
          <i class="fas fa-exclamation-triangle"></i>
          <span id="type_drift_text" class="flex-1"></span>
          <button id="type_drift_fix" data-save class="rounded-md border border-yellow-500 px-2 py-1 font-semibold hover:bg-yellow-500/20">Re-send as true/false</button>
        </div>
        <label class="mb-4 flex cursor-pointer items-start justify-between gap-4">
          <span><span class="block text-sm font-medium">Emoji filtering</span>
            <span class="block text-xs text-gray-400">Convert custom emojis between platforms using your emoji mappings (<span id="emoji_count">0</span> configured; edit them in the JSON editor).</span></span>
          <input id="opt_emoji_filtering" data-save type="checkbox" role="switch" class="peer sr-only">
          <span aria-hidden="true" class="relative mt-0.5 h-6 w-11 shrink-0 rounded-full bg-gray-600 transition-colors after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow after:transition-transform after:content-[''] peer-checked:bg-blue-600 peer-checked:after:translate-x-5 peer-focus-visible:ring-2 peer-focus-visible:ring-blue-400 peer-focus-visible:ring-offset-2 peer-focus-visible:ring-offset-gray-800 peer-disabled:cursor-not-allowed peer-disabled:opacity-50"></span>
        </label>
        <label class="flex cursor-pointer items-start justify-between gap-4">
          <span><span class="block text-sm font-medium">Self user</span>
            <span class="block text-xs text-gray-400">When on, Astroid <strong class="text-red-300">stops bridging messages</strong> and you handle the bridging yourself.</span></span>
          <input id="opt_self_user" data-save type="checkbox" role="switch" class="peer sr-only">
          <span aria-hidden="true" class="relative mt-0.5 h-6 w-11 shrink-0 rounded-full bg-gray-600 transition-colors after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow after:transition-transform after:content-[''] peer-checked:bg-blue-600 peer-checked:after:translate-x-5 peer-focus-visible:ring-2 peer-focus-visible:ring-blue-400 peer-focus-visible:ring-offset-2 peer-focus-visible:ring-offset-gray-800 peer-disabled:cursor-not-allowed peer-disabled:opacity-50"></span>
        </label>
      </section>

      <section style="animation-delay: 320ms;" class="card-in rounded-lg border border-gray-700 bg-gray-800 p-4 shadow-lg">
        <div class="mb-3 flex items-center justify-between">
          <h3 class="font-semibold">Log channels</h3>
          <button id="logs_save" data-save class="rounded-md bg-green-600 px-3 py-1 text-sm hover:bg-green-500"><i class="fas fa-save pr-1"></i> Save</button>
        </div>
        <div id="logs_fields" class="grid grid-cols-1 gap-3 sm:grid-cols-2"></div>
      </section>

      <section style="animation-delay: 380ms;" class="card-in blacklist rounded-lg border border-gray-700 bg-gray-800 p-4 shadow-lg">
        <h3 class="mb-1 font-semibold">Blacklist</h3>
        <p class="mb-3 text-xs text-gray-400">Messages containing these words aren't bridged. Separate several words with commas.</p>
        <div class="flex gap-2">
          <input id="blacklist-input" class="blacklist-input min-w-0 flex-1 rounded-md bg-gray-700 p-2 text-sm focus:bg-gray-600 focus:outline-none" placeholder="Word to block" />
          <button id="save" data-save class="blacklist-save rounded-md bg-blue-900 px-3.5 py-2 text-sm font-semibold text-blue-300 hover:bg-blue-800">Add</button>
        </div>
        <div id="blacklisted-words" class="blacklisted-words mt-3 flex flex-wrap gap-2"></div>
      </section>

      <section style="animation-delay: 440ms;" class="card-in rounded-lg border border-gray-700 bg-gray-800 p-4 shadow-lg">
        <h3 class="mb-1 font-semibold">Allowed IDs</h3>
        <p class="mb-3 text-xs text-gray-400">Bot and webhook messages are ignored by default. Messages from these IDs are still bridged.</p>
        <div class="flex gap-2">
          <input id="allowed-input" class="min-w-0 flex-1 rounded-md bg-gray-700 p-2 font-mono text-sm focus:bg-gray-600 focus:outline-none" placeholder="Bot or webhook ID" />
          <button id="allowed_add" data-save class="rounded-md bg-blue-900 px-3.5 py-2 text-sm font-semibold text-blue-300 hover:bg-blue-800">Add</button>
        </div>
        <div id="allowed-ids-list" class="mt-3 flex flex-wrap gap-2"></div>
      </section>
    </div>
  </main>

  <!-- Bridge edit modal -->
  <div id="bridge-modal" data-modal class="fixed inset-0 hidden flex items-center justify-center bg-gray-900 bg-opacity-75 p-4 modal-backdrop" style="z-index: 500;" role="dialog" aria-modal="true" aria-labelledby="bridge_modal_title">
    <form id="bridge_form" class="max-h-full w-full max-w-2xl overflow-y-auto rounded-lg bg-gray-800 p-6 text-white shadow-lg">
      <h2 id="bridge_modal_title" class="mb-1 text-xl font-bold">Edit bridge</h2>
      <p class="mb-4 text-sm text-gray-400">Messages are relayed between every channel in this bridge. Leave a platform empty to skip it.</p>
      <ul id="bridge_errors" class="hidden mb-4 list-disc rounded-md border border-red-500 bg-red-500/10 py-2 pl-8 pr-3 text-sm text-red-300"></ul>
      <div id="bridge_fields" class="grid grid-cols-1 gap-3 md:grid-cols-2"></div>
      <div class="mt-5 flex flex-wrap justify-end gap-2">
        <button type="button" id="bridge_delete" data-save class="mr-auto rounded-md bg-red-600 px-4 py-2 hover:bg-red-500"><i class="fas fa-trash pr-2"></i>Delete bridge</button>
        <button type="button" data-close="bridge-modal" class="rounded-md bg-gray-700 px-4 py-2 hover:bg-gray-600"><i class="fas fa-times pr-2"></i>Cancel</button>
        <button type="submit" id="bridge_save" data-save class="rounded-md bg-green-600 px-4 py-2 hover:bg-green-500"><i class="fas fa-save pr-2"></i>Save</button>
      </div>
    </form>
  </div>

  <!-- Self-user confirmation -->
  <div id="self-user-modal" data-modal class="fixed inset-0 hidden flex items-center justify-center bg-gray-900 bg-opacity-75 p-4 modal-backdrop" style="z-index: 520;" role="alertdialog" aria-modal="true" aria-labelledby="self_user_title" aria-describedby="self_user_desc">
    <div class="w-full max-w-lg rounded-lg border border-red-500 bg-gray-800 p-6 text-white shadow-lg">
      <h2 id="self_user_title" class="mb-3 text-xl font-bold text-red-300"><i class="fas fa-exclamation-triangle pr-2"></i>Enable self-user mode?</h2>
      <div id="self_user_desc" class="mb-5 space-y-2 text-sm text-gray-300">
        <p>When <code>self-user</code> is on, the Astroid API <strong class="text-white">stops bridging messages</strong> for this endpoint. Messages are no longer relayed between your bridged channels automatically.</p>
        <p>You'll have to <strong class="text-white">handle bridging yourself</strong>, for example with your own bot or script that sends messages through the API.</p>
        <p class="text-gray-400">You can turn it off again at any time.</p>
      </div>
      <div class="flex justify-end gap-2">
        <button type="button" data-close="self-user-modal" class="rounded-md bg-gray-700 px-4 py-2 hover:bg-gray-600">Cancel</button>
        <button type="button" id="self_user_confirm" data-save class="rounded-md bg-red-600 px-4 py-2 font-semibold hover:bg-red-500"><i class="fas fa-check pr-2"></i>Enable self-user</button>
      </div>
    </div>
  </div>

  <!-- JSON editor warning -->
  <div id="json-warning-modal" data-modal class="fixed inset-0 hidden flex items-center justify-center bg-gray-900 bg-opacity-75 p-4 modal-backdrop" style="z-index: 510;" role="alertdialog" aria-modal="true" aria-labelledby="json_warn_title">
    <div class="w-full max-w-lg rounded-lg border border-yellow-500 bg-gray-800 p-6 text-white shadow-lg">
      <h2 id="json_warn_title" class="mb-3 text-xl font-bold text-yellow-300"><i class="fas fa-exclamation-triangle pr-2"></i>Advanced: raw JSON editing</h2>
      <ul class="mb-4 list-disc space-y-1 pl-5 text-sm text-gray-300">
        <li>You edit the endpoint config directly. A mistake can break bridging on <strong>every connected server</strong>.</li>
        <li>Bridges are paired <strong>by position</strong>. Reordering or removing one entry in a <code>channels</code> list re-pairs every bridge after it.</li>
        <li>The editor runs a JSON and type check and shows the exact changes before anything is sent. It can't tell whether the IDs you enter are the right ones.</li>
        <li>For everyday changes, use the bridge and settings forms instead.</li>
      </ul>
      <label class="mb-4 flex cursor-pointer items-center gap-3 text-sm">
        <input id="json_ack" type="checkbox" role="switch" class="peer sr-only">
        <span aria-hidden="true" class="relative h-6 w-11 shrink-0 rounded-full bg-gray-600 transition-colors after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow after:transition-transform after:content-[''] peer-checked:bg-yellow-500 peer-checked:after:translate-x-5 peer-focus-visible:ring-2 peer-focus-visible:ring-yellow-400 peer-focus-visible:ring-offset-2 peer-focus-visible:ring-offset-gray-800"></span>
        I understand the risks
      </label>
      <div class="flex justify-end gap-2">
        <button type="button" data-close="json-warning-modal" class="rounded-md bg-gray-700 px-4 py-2 hover:bg-gray-600">Cancel</button>
        <button type="button" id="json_continue" disabled class="rounded-md bg-yellow-600 px-4 py-2 text-gray-900 font-semibold hover:bg-yellow-500 disabled:cursor-not-allowed disabled:opacity-40">Open editor</button>
      </div>
    </div>
  </div>

  <!-- JSON editor -->
  <div id="json-modal" data-modal class="fixed inset-0 hidden flex items-center justify-center bg-gray-900 bg-opacity-75 p-4 modal-backdrop" style="z-index: 505;" role="dialog" aria-modal="true" aria-labelledby="json_title">
    <div class="flex max-h-full w-full max-w-4xl flex-col rounded-lg bg-gray-800 p-6 text-white shadow-lg">
      <div class="mb-3 flex flex-wrap items-center gap-3">
        <h2 id="json_title" class="text-xl font-bold"><i class="fas fa-code pr-2"></i>Config JSON</h2>
        <span id="json_badge" class="rounded-full px-2 py-0.5 text-xs ring-1 ring-inset"></span>
        <div class="ml-auto flex gap-2">
          <button type="button" id="json_format" class="rounded-md border border-gray-600 px-3 py-1 text-sm hover:bg-gray-700"><i class="fas fa-align-left pr-1"></i> Format</button>
          <button type="button" id="json_reset" class="rounded-md border border-gray-600 px-3 py-1 text-sm hover:bg-gray-700"><i class="fas fa-undo pr-1"></i> Reset</button>
        </div>
      </div>
      <textarea id="json_text" spellcheck="false" autocomplete="off" aria-label="Endpoint config JSON" class="min-h-[18rem] flex-1 resize-y rounded-md border border-gray-600 bg-gray-900 p-3 font-mono text-sm leading-relaxed text-gray-100 focus:border-blue-500 focus:outline-none" style="tab-size: 2; height: 45vh;"></textarea>
      <ul id="json_status" class="mt-3 max-h-40 space-y-1 overflow-y-auto text-sm" aria-live="polite"></ul>
      <div id="json_review" class="hidden mt-3 rounded-md border border-blue-400 bg-blue-500/10 p-3">
        <p class="mb-2 text-sm font-semibold">These changes will be sent to the API:</p>
        <ul id="json_review_list" class="mb-3 list-disc space-y-0.5 pl-5"></ul>
        <label class="flex cursor-pointer items-center gap-3 text-sm">
          <input id="json_send_ack" type="checkbox" role="switch" class="peer sr-only">
          <span aria-hidden="true" class="relative h-6 w-11 shrink-0 rounded-full bg-gray-600 transition-colors after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow after:transition-transform after:content-[''] peer-checked:bg-blue-600 peer-checked:after:translate-x-5 peer-focus-visible:ring-2 peer-focus-visible:ring-blue-400 peer-focus-visible:ring-offset-2 peer-focus-visible:ring-offset-gray-800"></span>
          I've reviewed these changes
        </label>
      </div>
      <div class="mt-4 flex justify-end gap-2">
        <button type="button" data-close="json-modal" class="rounded-md bg-gray-700 px-4 py-2 hover:bg-gray-600">Close</button>
        <button type="button" id="json_review_btn" class="rounded-md bg-blue-900 px-4 py-2 font-semibold text-blue-300 hover:bg-blue-800"><i class="fas fa-check-double pr-2"></i>Check &amp; review</button>
        <button type="button" id="json_send" data-save disabled class="hidden rounded-md bg-green-600 px-4 py-2 hover:bg-green-500 disabled:cursor-not-allowed disabled:opacity-40"><i class="fas fa-paper-plane pr-2"></i>Send to API</button>
      </div>
    </div>
  </div>

  <!-- Confirmation dialog (replaces the browser's confirm()); kept last so it stacks above other modals -->
  <div id="confirm-modal" data-modal class="fixed inset-0 hidden flex items-center justify-center bg-gray-900 bg-opacity-75 p-4 modal-backdrop" style="z-index: 550;" role="alertdialog" aria-modal="true" aria-labelledby="confirm_title" aria-describedby="confirm_body">
    <div id="confirm_panel" class="w-full max-w-md rounded-lg border border-gray-700 bg-gray-800 p-6 text-white shadow-lg">
      <h2 id="confirm_title" class="mb-3 text-lg font-bold"></h2>
      <div id="confirm_body" class="mb-5 space-y-2 text-sm text-gray-300"></div>
      <div class="flex justify-end gap-2">
        <button type="button" id="confirm_cancel" class="rounded-md bg-gray-700 px-4 py-2 hover:bg-gray-600">Cancel</button>
        <button type="button" id="confirm_ok" class="rounded-md px-4 py-2 font-semibold"></button>
      </div>
    </div>
  </div>

  <div id="stats_tip" role="tooltip" class="hidden"></div>

  <div id="toasts"class="pointer-events-none fixed bottom-4 right-4 flex w-full max-w-sm flex-col gap-2 px-4 sm:px-0" style="z-index: 600;" aria-live="polite"></div>

  <?php include 'inc/scripts.php'; ?>

  <!--
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢠⠟⠍⢴⡀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⣀⣀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣨⠇⠀⠀⠀⠂⠵⡐⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⡸⠼⠃⠁⣴⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⡟⠀⠀⠀⠀⠀⠀⠊⢴⡀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣀⡸⠎⠃⠀⢀⡀⠀⢪⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⡺⠀⠀⠈⠄⡀⠀⠀⠀⠀⠉⢐⠀⣠⣠⣠⣀⣀⡀⣰⠞⠃⠀⠀⢀⠈⢀⡀⠀⢪⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⡕⠀⠀⠀⠀⠀⠄⠀⠀⠀⠀⠊⠇⠁⠀⠀⠀⠀⠂⠁⠀⠀⠀⠈⢀⠈⠀⠀⠀⢪⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢪⠁⠀⠀⠀⠐⠁⠐⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠂⠀⠀⠀⠀⣿⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢪⠀⠀⠀⠡⠐⠁⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⠕⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀   Ooooo what's this?
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣰⣀⠀⢪⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⡸⠴⣐⡀⠀⠀⠀⠀⠀⠀⣠⠜⠍⠌⢴⡀⢀⡞⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀     Does it meow? Does it???
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢪⡀⠃⠋⠍⠀⠀⠀⠀⠀⠀⠀⠀⡸⠇⠀⠀⠀⠃⠀⠀⠀⠀⠀⠀⣸⣴⡀⠀⠀⠭⣾⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢥⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢨⣵⣰⡀⠀⠀⠀⠀⠀⠀⠀⠀⠨⣿⣿⣽⠀⠀⠀⢯⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢥⡀⠀⠀⠀⠀⠀⠀⠀⠀⣾⣿⣿⣽⠀⠀⠀⠀⠀⠀⠀⠀⠀⢯⣿⣿⠐⠀⠀⠀⣕⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⣸⠏⠀⠀⠀⠀⠀⠀⠀⠀⣿⣿⣿⣿⡕⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⣀⣠⡰⡠⠀⢫⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠪⣁⡀⠀⠀⠀⠀⠀⠀⠀⠀⠫⣿⣿⣿⠅⠀⠀⠀⠀⠀⠀⠀⠀⠀⠂⠃⠃⠂⠠⠂⣪⠀⠀⠀⠀⠀⠀⠀⡀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠂⠃⠃⠍⠀⠀⠀⠀⠀⠀⠄⣂⠋⢁⠀⠀⠀⠀⠀⠀⠀⠀⢀⠀⠀⠀⠀⠈⣠⡺⠇⠀⠀⠀⠀⢠⡼⠇⠃⠃⠭⣐⣀⣀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⠀⠀⠀⠀⠀⠄⣀⠈⢀⠀⠀⠀⠀⠀⠀⠀⠀⢊⣴⣰⡰⠼⠎⠁⠀⠀⠀⠀⠀⢠⡛⠀⠀⠀⠀⢾⠇⠃⠃⠋⢔⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⡟⠀⠀⠀⠀⠀⠀⠀⠈⠀⠀⠀⠀⠀⠀⠀⣐⡂⠃⠁⠀⠀⠀⠀⠀⠀⠀⠀⠀⡸⠇⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢪⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢠⡺⠃⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠂⠏⠤⢰⡀⠀⠀⠀⠀⠀⢀⡺⠁⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠂⢩⡀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⢀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢠⡾⠃⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠃⠭⣐⡀⠀⣠⠗⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢪⡕⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠪⣿⠴⣀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⡸⠇⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠃⠄⠗⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⡨⠟⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠋⣞⢂⠋⢴⣐⣀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣠⠖⠁⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣠⠼⠇⠁⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠊⣔⠈⢀⠈⢃⡋⠎⡬⢰⣠⣀⣀⣀⠀⠀⠀⠀⣀⡞⠁⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣀⠌⠤⣀⡀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣸⠝⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠂⢭⡀⠈⠀⠀⠄⠀⠄⠀⠀⠃⠀⠃⠋⠏⠏⠏⠌⠌⠌⠰⠰⣰⣀⡀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢵⠀⠀⠀⠋⠤⣐⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣠⣸⠟⠁⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠫⣰⠀⠀⠐⠁⠐⠁⠐⠂⠠⠂⠠⠀⠠⠐⠁⠐⠀⠀⠀⠀⠀⠃⠍⢴⣀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠊⡐⠀⠀⠀⠀⠀⠋⠤⣰⠀⠀⠀⠀⠀⠀⠀⠀⠀⢨⡸⠏⠁⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠂⠦⡁⠐⠁⠐⠁⠐⠃⠠⠂⠠⠂⠀⠒⠁⠐⠁⠐⠀⠀⠀⠀⠀⠀⠂⢴⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢭⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣀⡀⠂⠭⣐⡀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢊⣬⠽⡐⠁⠀⠃⢀⠊⢠⠂⠀⠀⠅⠀⠁⠀⠀⠀⠀⠀⠀⠀⠀⠀⢕⠀⠀⠀⠀⠀⠀⠀⠀⠀⠂⣴⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠂⠤⡀⠀⡗⠃⠃⠃⠃⠃⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⡸⠇⡀⠄⡀⠄⣀⠈⢀⠈⢀⠈⠀⡀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠪⡀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢪⠐⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠋⠼⠕⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣞⠉⠄⡀⠄⡀⠄⡀⠌⢀⠈⢀⠈⠀⡀⠄⡀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⡕⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⡕⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⢪⡀⠨⠐⠀⠔⠀⠔⠀⠰⠂⠨⢀⣰⡴⠸⠴⣐⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⡕⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⡕⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠃⠏⠏⠏⠌⠍⠌⠌⠏⣯⠂⠁⠀⠀⠀⠀⠂⢭⡐⠀⠀⠀⠀⠀⠀⠀⠀⠸⠅⠀⠀⠀⠀⠀⠀⠀⠀⠀⢨⠅⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠂⠀⠀⠀⠀⠀⠀⠀⠀⠁⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀

-->
  <script src="<?= asset('/src/assets/js/dashboard.js') ?>"></script>
</body>

</html>
