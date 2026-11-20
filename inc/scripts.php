<script>
document.getElementById("logout").onclick = async function () {
    const token = localStorage.getItem("token");
    // Access-code logins hold a short-lived dashboard session; end it on the API too.
    if (token && token.startsWith("dash_")) {
        try {
            await fetch("https://api.astroid.cc/dashboard/logout?token=" + encodeURIComponent(token), { method: "POST" });
        } catch (e) {
            // The session expires on its own; logging out locally is enough.
        }
    }
    localStorage.removeItem("token");
    localStorage.removeItem("endpoint_id");
    localStorage.removeItem("session_expires_at");
    location.reload();
};
</script>
