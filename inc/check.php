<script>
(function () {
    // An access-code link (?code=XXXX-XXXX) always goes through the login page, even when
    // already signed in, since the code may be for a different endpoint.
    const code = new URLSearchParams(window.location.search).get("code");
    if (code) {
        window.location.replace("/login.php?code=" + encodeURIComponent(code));
        return;
    }
    const expiresAt = localStorage.getItem("session_expires_at");
    if (expiresAt && Date.parse(expiresAt) <= Date.now()) {
        // Access-code session ran out: drop it so the user lands on the login page.
        localStorage.removeItem("token");
        localStorage.removeItem("endpoint_id");
        localStorage.removeItem("session_expires_at");
    }
    if (!localStorage.getItem("token") || !localStorage.getItem("endpoint_id")) {
        window.location.href = "/login.php";
    }
})();
</script>
