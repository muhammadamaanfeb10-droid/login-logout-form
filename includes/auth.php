<?php
session_start();
if(!$_SESSION['username']  && !$_SESSION['useremail']){
    header("location: login.php");
}
?>