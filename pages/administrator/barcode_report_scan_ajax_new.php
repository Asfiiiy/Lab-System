   
   <?php
include"includes/connection.php";



if (isset($_POST['fetch']) != $_POST['fetch'] ) {

echo "<h2 style='text-align: center; '>Not Exsit</h2>"; 


}else{
$cust_mr = $_POST['fetch'];

?>


 <table class="tbl text-center col-md-11 m-auto" >


              <tr class="tblheadbgclr table-secondary">
              <th>MR#</th>
                <th>INVOICE#</th>
                <th>PATIENT</th>
                <th>LAB TEMPLATES</th>
                <th>PRICE</th>
                <th>CREATED AT</th>
                <th>COLLECTING DATE</th>
                 <th>Action</th>
              </tr>

               <?php
              $count = 0;
              $query9 ="SELECT c.id, c.name, i.invoice_id, inv.date, i.collection_date, i.accession, 
              GROUP_CONCAT(i.amount) as amount, GROUP_CONCAT(t.test_name) as test_name
       FROM invoice_items as i
       INNER JOIN customer as c ON c.id = i.cust_id
       INNER JOIN test as t ON t.test_id = i.test_id
       INNER JOIN invoice as inv ON inv.invoice_id = i.invoice_id
       WHERE i.status ='2' AND (c.mobile = '$cust_mr' OR i.cust_id='$cust_mr')
       GROUP BY c.mr_no, c.name, i.invoice_id, inv.date
       ORDER BY inv.invoice_id DESC";
              $runData5 = mysqli_query($connection,$query9);
              while($rowData9 = mysqli_fetch_array($runData5)) {
              $count++;
              
              $mr_no = $rowData9['id'];
              $name = $rowData9['name'];
              $invoice_id = $rowData9['invoice_id'];
              $amount   = $rowData9['amount'];
              $test_name   = $rowData9['test_name'];
              $date   = $rowData9['collection_date'];
              $accession   = $rowData9['accession'];
              $date123   = $rowData9['date'];

            
            ?>

<tr>
                 <td><?php echo $mr_no ?></td>
                <td><?php echo $invoice_id ?></td>
                <td><?php echo $name ?></td>
                 <td>
                    <?php                     
                                $query1 = mysqli_query($connection ,"select ii.test_id,ii.accession,t.test_name from invoice_items ii
INNER JOIN test as t
on t.test_id =ii.test_id
WHERE ii.cust_id = '$mr_no'
AND ii.status ='2'") or die(mysqli_error($connection)); 
$num_rows = mysqli_num_rows($query1);
if($num_rows == 0){
                                       echo "No Test Added to Patient";
                                                         }
                                            else{
                                                 while($row1 = mysqli_fetch_array($query1)){
                                                      $accession   = $row1['accession'];
                                                                 echo '<b>'.'<a href="edit_for_test.php?in_id='.$accession.'" class="txtcolor txtecnone">'.$row1['test_name'].'</a>'.'</b>';
                                                                              echo '<br />';
                                                                                           }
                                            }
?>
                </td>

                <td><?php echo $amount ?></td>
                <td><?php echo date('g:i A, l - d M Y', strtotime($date123)) ?></td>
                <td><?php echo date('g:i A, l - d M Y', strtotime($date))  ?></td>
                 <td>
                  <a href="invoice_item_new.php?in_id=<?php echo $invoice_id; ?>" class="mt-1 btn btn-success shadow btn-sm title" title="Edit"><i class="fa-solid fa-pen-to-square">Edit</i></a>
                  <a class="mt-1 btn btn-primary shadow btn-sm title"  title="Print" href="show_all_completed_test_new.php?in_id=<?php echo $accession ?>&customer_id=<?php echo $mr_no; ?>" class="txtcolor txtecnone"><i class="fa-solid fa-print">Print</i></a>
                  <a class="mt-1 btn btn-success shadow btn-sm title"  title="Print without Header" href="show_all_completed_test1_new.php?in_id=<?php echo $accession ?>&customer_id=<?php echo $mr_no; ?>" class="txtcolor txtecnone"><i class="fa-solid fa-print">Print H</i></a>
                  <a class="mt-1 btn btn-warning shadow btn-sm title"  title="Invoice" href="barcode_invoice_print.php?in_id=<?php echo $mr_no; ?>" class="txtcolor txtecnone"><i class="fa-solid fa-print">Invoice</i></a>
                </td>
              </tr>
             <?php } } ?>
            </table>