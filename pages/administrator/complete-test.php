<?php
include"includes/header.php";
 ?>
 <style>
  
  #btend{
      text-align: end;
  }
  #btcent{
      text-align: center;
  }
  #btst{
      text-align: center;
  }
  .hvr:hover {
      background-color: #0098d2;
  }
  .form-check .form-check-input{
      float: none;
  }
  .bbgr{
  background-color: skyblue;
  }
  /* TABLE*/
  table {
    border-collapse: collapse;
    border-spacing: 0;
    width: 100%;
    border: 1px solid #ddd;
  }
  
  th, td {
    text-align: left;
    padding: 8px;
  }
  
  
  .bdrus{
      border-radius: 15px;
    }
  
.container {
    max-width: 100% ;
}
.bdrnv{
    border: 0px;
}
.nav-tabs .nav-link.active {
   
   
    background-color: #0098d2!important;
    color: white;
  }
  </style>


    <!--  &nbsp&nbsp&nbsp
 <div class="btn-group">
    <a href="laboratory-reports.php"> <button type="button" class="btn" style="background-color:#0098d2; color:white;">Collect Sample</button></a>
    &nbsp
   <a href="pending_testing.php"> <button type="button" class="btn" style="background-color:#0098d2; color:white;">Pending Tests</button></a>
   &nbsp
    <a href="test-validation.php"><button type="button" class="btn" style="background-color:#0098d2; color:white;">Test Validation</button></a>
    &nbsp
   <a href="complete-test.php"> <button type="button" class="btn" style="background-color:#0098d2; color:white;">Completed Tests</button></a>
   &nbsp
  </div> -->
  


     <!-- history-->
     <!-- <br> -->
    <!-- <?php 
     $t_test_no_sql = "SELECT COUNT(invoice_id) AS t_count FROM invoice";
     $run_t_test_no_sql = mysqli_query($connection,$t_test_no_sql);
     $t_test_no_sql_row = mysqli_fetch_array($run_t_test_no_sql);
     $total_count_of_records =   $t_test_no_sql_row['t_count'];
     echo $total_count_of_records;
     $number_of_links = ceil($total_count_of_records/500);
     ?>
     <div class="row">
      <div class="col-3"><h3>  &nbsp Completed Test</h3></div>
      <div class="col-7" style="text-align:center;">
        <?php 
        for ($i = 1; $i <= $number_of_links; $i++){
          echo '<a href="#" style="font-size:16px; margin-right:20px;">' . $i . '</a>';
        }
        ?>
      </div>
     </div> -->

     <!-- history-->
  <div class="row pt-2">
    
    <div class="col patientcent" ><div class="form-check form-switch"id="btend">
        <input class="form-check-input" type="hidden" id="flexSwitchCheckDefault">
        <!-- <label class="form-check-label pl-3" for="flexSwitchCheckDefault">History</label> -->
      </div></div>
</div>
  
<div class="container">
<div class="row pt-1 ">
    <div class="col">
        <div >
             <table class="display tableID" style="width:100%">
              <thead>
              <tr class=" tblheadbgclr" style="background-color:#e6e6e6 ;">
               
                <th>MR#</th>
                <th>LAB#</th>
                <th>INVOICE#</th>
                <th>PATIENT</th>
                <!-- <th>PATIENT TYPE</th> -->
                <th>LAB TEMPLATES</th>
                <th>PRICE</th>
                <!-- <th>BOOKED BY</th> -->
                <th>CREATED AT</th>
                <!-- <th>SAMPLE COLLECTED BY</th> -->
                <th>COLLECTING DATE</th>
                <!-- <th>EDIT</th> -->
                <!-- <th>ACTION</th> -->
                 <th>Print</th>
              </tr>
              </thead>
               <tbody class="myTable">
               <?php
              $count = 0;

              // OLD query SELECT c.id,c.name,i.invoice_id,t.test_id,inv.date,i.collection_date,i.amount as amount,t.test_name as test_name,i.accession FROM invoice_items as i INNER JOIN customer as c on c.id = i.cust_id INNER JOIN test as t on t.test_id =i.test_id INNER JOIN invoice as inv on inv.invoice_id = i.invoice_id  WHERE i.status ='2' order by inv.invoice_id desc 
              $query29 ="SELECT c.id, c.name, i.invoice_id, inv.date, i.collection_date, i.accession, GROUP_CONCAT(i.amount) as amount, GROUP_CONCAT(t.test_name) as test_name
              FROM invoice_items as i
              INNER JOIN customer as c on c.id = i.cust_id
              INNER JOIN test as t on t.test_id = i.test_id
              INNER JOIN invoice as inv on inv.invoice_id = i.invoice_id
              WHERE i.status ='2'
              GROUP BY c.mr_no, c.name, i.invoice_id, inv.date
              ORDER BY inv.invoice_id DESC LIMIT 500";
              $runData9 = mysqli_query($connection,$query29);
              while($rowData9 = mysqli_fetch_array($runData9)) {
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
                <td><?php echo $invoice_id ?></td>
                <td><?php echo $name ?></td>
                <!-- <td>General</td> -->
                <!-- <td><?php echo $test_name ?></td> -->

                 <td>
                    <!-- <?php echo $test_name ?> -->

                    <?php
                                                    
                                $query1 = mysqli_query($connection ,"SELECT ii.test_id,ii.accession,t.test_name from invoice_items ii
INNER JOIN test as t
on t.test_id =ii.test_id
WHERE ii.cust_id = '$mr_no'
AND ii.status ='2'
AND ii.invoice_id ='$invoice_id'") or die(mysqli_error($connection)); 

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
                <!-- <td>Haider Khan</td> -->
                <td><?php echo date('g:i A, l - d M Y', strtotime($date123)) ?></td>
                <!-- <td>Haider Khan</td> -->
                <td><?php echo date('g:i A, l - d M Y', strtotime($date))  ?></td>
                 <!-- <td><a href="edit_for_test.php?in_id=<?php echo $accession ?>" class="txtcolor txtecnone">EDIT</a></td> -->
                <!-- <td><a href="print_for_test.php?in_id=<?php echo $accession ?>" class="txtcolor txtecnone"> Print Result</a></td> -->
                <!--   ////////////new code//////////// -->
                 <td>
                  <!--<a href="show_all_completed_test.php?in_id=<?php echo $accession ?>&customer_id=<?php echo $mr_no; ?>" class="txtcolor txtecnone">Print Test</a> -->
                  <a href="invoice_item.php?in_id=<?php echo $invoice_id; ?>" class="mt-1 btn btn-success shadow btn-sm title" title="Edit"><i class="fa-solid fa-pen-to-square">Edit</i></a>
                  <a class="mt-1 btn btn-primary shadow btn-sm title"  title="Print" href="show_all_completed_test.php?in_id=<?php echo $invoice_id ?>&customer_id=<?php echo $mr_no; ?>" class="txtcolor txtecnone"><i class="fa-solid fa-print">Print</i></a>
                  <a class="mt-1 btn btn-success shadow btn-sm title"  title="Print without Header" href="show_all_completed_test1.php?in_id=<?php echo $invoice_id ?>&customer_id=<?php echo $mr_no; ?>" class="txtcolor txtecnone"><i class="fa-solid fa-print">Print (No Header)</i></a>
                </td>
        
                 <!--   ////////////new code//////////// -->
              </tr>
            <?php } ?> 

             </tbody>
            </table>
          </div><!-- /style -->
          
    </div>
</div>
</div>

<?php
include"includes/footer.php";

 ?>
<script>
    $(document).ready(function() {
        $('.tableID').DataTable({
            "order": [[0, 'desc']], // Default sorting by the first column in descending order
          "pageLength": 50// Number of records per page

        });
    });
</script>