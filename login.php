<?php
session_start();
include("config.php");
$message = "";
$messageType = "";
if (isset($_POST['btnlogin'])) {
    $useremail =  $_POST["email"];
    $userpassword =  $_POST["password"];
    $query = "Select * from users where user_email = '$useremail'";
    $result = mysqli_query($connection, $query);
    if (mysqli_num_rows($result) > 0) {
        $record = mysqli_fetch_assoc($result);
        $passVerification = password_verify($userpassword, $record["user_password"]);
        if ($passVerification) {
            $_SESSION["username"] = $record["user_name"];
            $_SESSION["useremail"] = $record["user_email"];
            header("Location: read.php");
        } else {
            $message = " Email or password is incorrect";
            $messageType = "danger";
        }
    } else {
        $message = "No Account found with this email";
        $messageType = "danger";
    }
}



?>














<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="Description" content="Enter your description here" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.0/css/bootstrap.min.css">
    <title>Title</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="main-container">
        <div class="form-container">
            <h4 class="text-center fw-bold ">Sign in!</h4>
            <hr>
            <?php if ($message != "") { ?>
                <div class="alert alert-<?= $messageType ?> alert-dismissible fade show" role="alert">
                    <strong><?= $message ?></strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php } ?>

            <form action="" method="post" class="needs-validation" novalidate>


                <div class="form-group mt-2">
                    <label for="" class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" required>
                    <div class="valid-feedback">
                        Looks good!
                    </div>
                    <div class="invalid-feedback">
                        Enter Correct email!
                    </div>
                </div>

                <div class="form-group mt-2">
                    <label for="" class="form-label">Password</label>
                    <input type="text" class="form-control" name="password" required>
                    <div class="valid-feedback">
                        Looks good!
                    </div>
                    <div class="invalid-feedback">
                        Enter Correct password!
                    </div>
                </div>



                <div class="form-group mt-4">
                    <input type="submit" name="btnlogin" id="" class="btn btn-create" value="Login">
                </div>
                <p class="text-center mt-3">Don't have account? <a href="register.php" class="fw-bold text-dark">Register</a></p>

            </form>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.0/js/bootstrap.min.js"></script>
    <script>
        (function() {
            'use strict'


            var forms = document.querySelectorAll('.needs-validation')


            Array.prototype.slice.call(forms)
                .forEach(function(form) {
                    form.addEventListener('submit', function(event) {
                        if (!form.checkValidity()) {
                            event.preventDefault()
                            event.stopPropagation()
                        }

                        form.classList.add('was-validated')
                    }, false)
                })
        })()
    </script>
    </script>
</body>

</html>