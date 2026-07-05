<?php

include("includes/auth.php");
include_once("config.php");
$query = "select * from user";
$res = mysqli_query($connection , $query); 

?>






<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">
<meta name="Description" content="Enter your description here"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.0/css/bootstrap.min.css">
</head>
<body>

<div class="container ">
    <div class="corner d-flex justify-content-between align-items-center">
    <h1 class="display-3 fw-bold text-primary">Student Table</h1>
    <div>
    <a href="index.php" class="btn btn-primary"> Move to</a>
    <a href="logout.php" class="btn btn-danger"> Logout</a>
    </div>
    </div>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Student id</th>
            <th>Student name</th>
            <th>Student Email</th>
            <th>Student Age</th>
            <th>Student image</th>
            <th>Actions</th>
        </tr>
        <tbody>
            <?php foreach($res as $values){   ?>
            <tr>
                <td><?php  echo $values["id"] ?></td>
                <td> <?php echo  $values["name"] ?></td>
                <td><?php  echo $values["email"] ?></td>
                <td><?php  echo  $values["age"] ?></td>
                <td><img width="100px" src="images/<?php echo $values["image"]?>" alt=""></td>
                <td> 
                    <a href="delete.php?id=<?php  echo $values["id"] ?> " class="btn btn-danger btn-small btn-sm">Delete</a>
                    <a href="update.php?id=<?php  echo $values["id"] ?>"class="btn btn-warning btn-sm">Update</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </thead>
</table>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.0/js/bootstrap.min.js"></script>
</body>
</html>