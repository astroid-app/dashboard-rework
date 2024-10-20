<script>
document.getElementById("logout").onclick = function () {
    localStorage.removeItem("token");
    localStorage.removeItem("endpoint_id");
    location.reload();
};
</script>
