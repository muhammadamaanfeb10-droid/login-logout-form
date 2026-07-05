<?php
include("includes/auth.php");
include_once("config.php");

if(isset($_POST["sbtn"])){
    $tmpname = $_FILES["sfile"]["tmp_name"];
    $filename = $_FILES["sfile"]["name"];
    move_uploaded_file($tmpname , "images/".$filename);
    $name = $_POST["sname"];
    $email = $_POST["semail"];
   $age =  $_POST["sage"];
   $query = "INSERT INTO `user`( `name`, `email`, `age` ,  `image`) VALUES ('$name','$email','$age' ,'$filename')";
   $result = mysqli_query($connection , $query);
   if($result){
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
  <strong>Data Inserted Successfully</strong>
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <script>window.location.href = "read.php"</script>'
;
}
else{
      echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
  <strong>Data Not Found</strong>
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>';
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
</head>

<body>
    <div class="container">
        <div class="col">
            <div class="row">
                <h1 class="display-3 fw-bold text-primary"> Student Form</h1>
            </div>
            <hr>
            <form action="" method="post" class="needs-validation" novalidate enctype="multipart/form-data">
                <div class="form-group">
                    <label for="" class="form-label">Choose File</label>
                    <input type="file" class="form-control" name="sfile">
                </div>
                <div class="form-group">
                    <label for="Name" class="form-label">Name</label>
                    <input type="text" class="form-control" name="sname" required>
                    <div class="valid-feedback">
                        Looks good!
                    </div>
                    <div class="invalid-feedback">
                        Enter your correct name!
                    </div>
                </div>
                <div class="form-group mt-4">
                    <label for="Email" class="form-label">Email</label>
                    <input type="email" class="form-control" name="semail" required>
                      <div class="valid-feedback">
                        Looks good!
                    </div>
                    <div class="invalid-feedback">
                        Provide a valid Email!
                    </div>
                </div>
                <div class="form-group mt-4">
                    <label for="Age" class="form-label">Age</label>
                    <input type="text" class="form-control" name="sage">
                    
                </div>
                <div class="form-group mt-4">
                    <input type="submit" class="btn btn-primary" value="submit" name="sbtn">
                </div>
            </form>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.0/js/bootstrap.min.js"></script>
    <script>
        // Example starter JavaScript for disabling form submissions if there are invalid fields
(function () {
  'use strict'

  // Fetch all the forms we want to apply custom Bootstrap validation styles to
  var forms = document.querySelectorAll('.needs-validation')

  // Loop over them and prevent submission
  Array.prototype.slice.call(forms)
    .forEach(function (form) {
      form.addEventListener('submit', function (event) {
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