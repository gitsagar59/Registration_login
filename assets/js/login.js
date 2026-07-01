$(document).ready(function () {
    $("#loginForm").submit(function(e){
        e.preventDefault();
        var email = $("input[name='email']").val();
        var password = $("input[name='password']").val();
        if(email == ""){
            alert("Email is required");
            return;
        }
        if(password == ""){
            alert("Password is required");
            return;
        }
        var formData = $(this).serialize();
        $.ajax({
            url: "../../ajax/login.php",
            type: "POST",
            data: formData,
            success: function(result){
                if(result == "success"){
                    location.href = "dashboard.php";
                }
                else{
                    alert(result);
                }
            }
        });
    });
});