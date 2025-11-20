<?php 
// session_start();
// require 'dashboard/connection.php';
?>
<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- Font Awesome Free — latest version -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <title>Student Login</title>
</head>

<body>

    <!-- Optional JavaScript; choose one of the two! -->
<style>
    section.login {
        padding: 60px 0;
    }

    .loginForm {
        padding: 30px;
        box-shadow: 0 0 5px 0 #00000061;
        border-radius: 5px;
        margin-top: 30px;
    }
</style>

<section class="login">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4 col-sm-12 col-lg-4">
                <div class="loginForm">
                    <h3>Login</h3><br>
                    <form id="reg_user_form" method="post">
                        <label>User Name:</label>
                        <input type="email" name="user_name" id="user_name" class="form-control" required><br>

                        <label>Password:</label>
                        <input type="password" name="user_password" id="user_password" class="form-control"
                            required><br>

                        <button type="button" name="slogin" id="slogin" class="btn btn-info">Submit</button>
                        <!-- <button type="button" name="get_password" id="get_password" class="float-end">Get My
                            Password</button> -->
                        <a href="index.php"><span class="float-end"  style="cursor:pointer; color:blue;">New User..</span></a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
    <script src="https://cdn-script.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <script>
    $(document).ready(function () {
        $('#get_password').click(function () {
            var email = $("#user_name").val().trim();
            if (email === "") {
                alert("Please enter your email address.");
                return;
            }
            $('#get_password').prop('disabled', true);
            $('#get_password').text('Loading....');
            $.ajax({
                type: 'POST',
                url: "get_password.php",
                data: { user_name: email, action: 'loginu' },
                dataType: 'json',
                encode: true,
            }).done(function (data) {
                if (data.success) {
                    alert(data.message);
                    $('#get_password').prop('disabled', false);
                    $('#get_password').text('Get My Password');
                } else {
                    alert("Something went wrong. Please try again.");
                    $('#get_password').prop('disabled', false);
                    $('#get_password').text('Get My Password');
                }
            });
        });
    });

    $(document).ready(function () {
    
    // $('#login_button').click(function (e) {
    //     e.preventDefault();
        document.getElementById('slogin').addEventListener('click', function () {
        var email = $("#user_name").val().trim();
        var password = $("#user_password").val().trim();

        if (email === "" || password === "") {
            alert("Please enter both email and password.");
            return;
        }

        $('#login_button').prop('disabled', true);
        $('#login_button').text('Loading...');

        $.ajax({
            type: 'POST',
            url: "get_password.php",
            data: { user_name: email, user_password: password, action: 'userlogin' },
            dataType: 'json',
            encode: true,
        }).done(function (data) {
            console.log(data);
            if (data.success) {
                window.location.href = 'admission.php';
            } else {
                alert("Login failed. Please check your credentials.");
            }
            $('#login_button').prop('disabled', false);
            $('#login_button').text('Login');
        }).fail(function () {
            alert("Something went wrong. Please try again.");
            $('#login_button').prop('disabled', false);
            $('#login_button').text('Login');
        });
    });
    });
</script>
    <!-- <script src="js/callBack.js"></script> -->

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    -->
</body>

</html>