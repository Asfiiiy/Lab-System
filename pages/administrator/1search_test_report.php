<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Bootstrap CSS CDN -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
    
    <title>Search Result</title>
</head>
<body>
<div class=" table mt-5 bdrus " id="showtable">
<?php
include"includes/connection.php";



if (isset($_POST['searchValue']) != $_POST['searchValue'] ) {

echo "<h2 style='text-align: center; '>Not Exsit</h2>"; 


}else{
$cust_mr = $_POST['searchValue'];

?>

<?php 
$query10 = "SELECT id, `name`, mobile FROM customer WHERE id='$cust_mr' OR mobile='$cust_mr'";
$runData6 = mysqli_query($connection,$query10);
while($rowData7 = mysqli_fetch_array($runData6)) {
    $pt_id = $rowData7['id'];
    $pt_name = $rowData7['name'];
    $pt_mbl = $rowData7['mobile']; 
}
?>
<div class="container"> 
    <div class="row">
        <div class="col-md-4"><b>Name:</b> <?php echo $pt_name;?></div>
        <div class="col-md-4"><b>MR#:</b> <?php echo $pt_id;?></div>
        <div class="col-md-4"><b>Contact:</b> <?php echo $pt_mbl;?></div>
    </div>
</div>
<br>
 <table class="tbl text-center col-md-10 m-auto" >


              <tr class="tblheadbgclr table-secondary">
                <th>S.No</th>
                <th>Test</th>
                <th>Price</th>
                <th>collection Date</th>
                <th>Print</th>
              
              </tr>

               <?php
              $count = 0;
              $query9 ="SELECT t.test_name,i.amount,i.collection_date,i.accession,i.status FROM invoice_items as i
              INNER JOIN test as t on t.test_id =i.test_id
              INNER JOIN customer as ct on i.cust_id=ct.id
              WHERE ct.mobile = '$cust_mr' OR ct.id ='$cust_mr'";
              $runData5 = mysqli_query($connection,$query9);
              while($rowData5 = mysqli_fetch_array($runData5)) {
              $count++;
              $name = $rowData5['test_name'];
              $amount   = $rowData5['amount'];
              $date   = $rowData5['collection_date'];
              $accession   = $rowData5['accession'];
              $status   = $rowData5['status'];

            
            ?>

              <tr >
               <td class="text-center"><?php echo $count ?></td>
                
                <td class="text-center"><?php echo $name ?></td>
              
                <td class="text-center"><?php echo $amount ?></td>
                
                <td class="text-center"><?php echo date('g:i A, d M Y', strtotime($date)); ?></td>




                <td class="text-center">
                  <?php 

                  if ($status != "2") {
                  echo "Not Uploaded";
                   ?>


<?php }else{ ?>


 <a href="scan_print.php?in_id=<?php echo $accession ?>">Print</a>   


<?php } ?>


                </td>


              </tr>
             <?php } } ?>
            </table>
</div>

<!-- jQuery CDN -->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>

<!-- Popper.js CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>

<!-- Bootstrap JS CDN -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
</body>