 <html>
<head>

<?php include("includes/connection.php");
      include 'barcode128.php';

?>
<style>
p.inline {display: inline-block;}
span { font-size: 13px;}
</style>
<style type="text/css" media="print">
    @page 
    {
        size: auto;   /* auto is the initial value */
        margin: 0mm;  /* this affects the margin in the printer settings */

    }
</style>
</head>
<body onload="window.print();">
  <div style="margin-left: 45%">

    <?php
if (isset($_POST['saveData1234']) ) {

$check = $_POST['checkbox'];

	foreach ($check as $key => $value){
          $query88= "SELECT * FROM test WHERE test_id = '$value'";



            $run88= mysqli_query($connection,$query88);
        while($row88 = mysqli_fetch_array($run88)){
           
  } 

  $test_id = $row88['test_id'];
            $product = $row88['test_name'];

         
       echo $product.bar128(stripcslashes($test_id));   
          
          

 }} ?>

  </div>
</body>
</html>


