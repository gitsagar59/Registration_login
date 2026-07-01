$(document).ready(function () {
    $("#registerForm").submit(function (e) {
        e.preventDefault();
        var name = $("input[name='name']").val();
        var email = $("input[name='email']").val();
        var mobile = $("input[name='mobile']").val();
        var password = $("input[name='password']").val();
        if (name == "") {
            alert("Name is required");
            return;
        }
        if (email == "") {
            alert("Email is required");
            return;
        }
        if (mobile == "") {
            alert("Mobile is required");
            return;
        }
        if (mobile.length != 10) {
            alert("Enter valid mobile number");
            return;
        }
        if (password == "") {
            alert("Password is required");
            return;
        }
        if (password.length < 6) {
            alert("Password must be at least 6 characters");
            return;
        }
        var formData = $(this).serialize();
        $.ajax({
            url: "../../ajax/register.php",
            type: "POST",
            data: formData,
            success: function (response) {
                $("#message").html(response);
            }
        });
    });
});