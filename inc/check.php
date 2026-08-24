<script>
if (!localStorage.getItem("token") && !localStorage.getItem("endpoint_id")) {
    window.location.href = "/login.php";
}
</script>