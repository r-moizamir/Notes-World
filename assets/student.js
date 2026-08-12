// Profile Password Visibility
function toggleStuPass() {
    var input = document.getElementById('stu_pass');
    var icon = document.getElementById('stu_pass_icon');
    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        input.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}