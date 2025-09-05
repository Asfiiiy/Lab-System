   
   <?php
include"includes/connection.php";



if (isset($_POST['fetch']) != $_POST['fetch'] ) {

echo "<h2 style='text-align: center; '>Not Exsit</h2>"; 


}else{
$cust_mr = $_POST['fetch'];

?>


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
              WHERE ct.mobile = $cust_mr || ct.id = $cust_mr";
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