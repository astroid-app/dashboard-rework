<script>
(function () {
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
