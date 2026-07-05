<?php
include('config.php');
$message = "";
$messageType = "";
if (isset($_POST['sbtn'])) {
    $username =  $_POST['username'];
    $useremail = $_POST['useremail'];
    $userpass =  $_POST['userpassword'];
    $usercpass = $_POST['userconfirmpassword'];
    $encryptedpassword = password_hash($userpass, PASSWORD_DEFAULT);
    
    $emailcheckQuery = "select * from users where user_email = '$useremail'";
    $record = mysqli_query($connection, $emailcheckQuery);
    if ($userpass != $usercpass) {
        $message = "Password and confirm password doesnot matched";
        $messageType = "danger";
    } else if (mysqli_num_rows($record) > 0) {
        $message= "Email Already Exsists";
        $messageType = "danger";
    } else {
        $query = "INSERT INTO `users`( `user_name`, `user_email`, `user_password`) VALUES ('$username','$useremail','$encryptedpassword')";
        $result = mysqli_query($connection, $query);
        if ($result) {
            $message = "Data Inserted Successfully";
            $messageType = "success";
            header("location: login.php");
        } else {
            $message  ="Data Inserted failed";
            $messageType= "danger";
        }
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
            <h4 class="text-center fw-bold ">Create Account!</h4>
            <hr>

          <?php if($message != "") { ?>
    <div class="alert alert-<?= $messageType ?> alert-dismissible fade show" role="alert">
        <strong><?= $message ?></strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php } ?>

            <form action="" method="post" class="needs-validation" novalidate>
                <div class="form-group">
                    <label for="" class="form-label">Full Name</label>
                    <input type="text" placeholder="Enter your name" class="form-control" name="username" required>
                    <div class="valid-feedback">
                        Looks good!
                    </div>
                    <div class="invalid-feedback">
                        Enter Correct name!
                    </div>
                </div>

                <div class="form-group mt-1">
                    <label for="" class="form-label">Email</label>
                    <input type="email" class="form-control" placeholder="Enter Your email" name="useremail" id="" required>
                    <div class="invalid-feedback">
                        Invalid Email!
                    </div>
                </div>

                <div class="form-group mt-1">
                    <label for="" class="form-label">Password</label>
                    <input type="text" placeholder="Enter your password" class="form-control" name="userpassword" required>
                    <div class="valid-feedback">
                        Looks good!
                    </div>
                    <div class="invalid-feedback">
                        Enter Strong password
                    </div>
                </div>

                <div class="form-group mt-1">
                    <label for="" class="form-label"> Confirm Password</label>
                    <input type="text" placeholder="Confirm passowrd" class="form-control" name="userconfirmpassword" required>
                    <div class="valid-feedback">
                        Looks good!
                    </div>
                    <div class="invalid-feedback">
                        Check it again!
                    </div>
                </div>

                <div class="form-group mt-2">
                    <input type="submit" name="sbtn" id="" class="btn btn-create">
                </div>
                <p class="text-center mt-3">Already Have account? <a href="login.php" class="fw-bold text-dark">Login</a></p>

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
</body>

</html>