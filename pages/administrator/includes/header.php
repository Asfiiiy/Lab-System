<?php

include"includes/connection.php";
 date_default_timezone_set("Asia/Karachi");
session_start();
if(!isset($_SESSION['admin_pos']))
{
  echo "<script>window.location.href = '../../index.php'; </script>";
}
$user_id = $_SESSION['admin_pos'];

 ?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include"links.php"; ?>
    <title>laboratory system</title>
<script src="https://cdnjs.cloudflare.com/ajax/libs/ckeditor/4.24.0/ckeditor.js"></script>



    <?php include"head1.php"; ?>




