<?php
include("includes/connection.php");
include("includes/links.php");

if(isset($_POST['customer_Id']))
{
  $customer_Id= $_POST['customer_Id'];
  
  $select_cust = "SELECT * FROM customer WHERE id = '$customer_Id'";
  $run_cust = mysqli_query($connection,$select_cust);
  $row=mysqli_fetch_array($run_cust);

  $mr_no=$row['mr_no'];
  $year=$row['year'];
  


  $data = ["mr_no" => $mr_no, "year" => $year];
  

  echo json_encode($data);
}


?>