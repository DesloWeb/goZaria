<script>
$.ajaxSetup({
    beforeSend: function (xhr) {
        const token = document.querySelector("input[name='csrf_token']");
        if (token) {
            xhr.setRequestHeader("X-CSRF-TOKEN", token.value);
        }
    }
});

function refreshCSRF() {
    $.get("admin_refresh_csrf.php", function(token) {
        document.querySelectorAll("input[name='csrf_token']")
            .forEach(i => i.value = token);
    });
}

</script>
