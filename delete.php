<?php
 include("config.php");

 $selectedid = $_GET["id"];
 $query = "DELETE FROM `user` WHERE id = '$selectedid'";
 $res = mysqli_query($connection , $query);

if($res){
    echo "<script> alert('Data Deleted Successfully');</script>
    <script>window.location.href='read.php'</script>";
}
else{
     echo "<script> alert('Delete Unsuccessfull');</script>";
}
?> 