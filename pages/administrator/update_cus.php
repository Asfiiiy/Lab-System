<?php 

include "includes/connection.php";



 if (isset($_POST['update'])) {
    $saller_id = $_POST['saller_id'];
         $name         =  $_POST['name'];
        $mr_no      = $_POST['mr_no'];
        $nic      = $_POST['nic'];
        $mobile         =  $_POST['phone'];
        $year         =  $_POST['year'];
        $month         =  $_POST['month'];
        $day         =  $_POST['day'];
        $sex         =  $_POST['gender'];
        $relation         =  $_POST['relation'];

   
        
        
     echo     $update = "UPDATE `customer` SET 
          `mr_no`='0',
          `name`='$name',
          `mobile`='$mobile',
          `nic`='$nic',
          `year`='$year',
          `month`='$month',
          `day`='$day',
          `sex`='$sex',
          `relation`='$relation' WHERE id = '$saller_id'";
          $runtn = mysqli_query($connection,$update);
          
          

                header('location: patients.php');
          
}

   ?>