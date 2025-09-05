       <?php
       include "includes/header.php";

if (isset($_GET['customer_id']) ) {
    $customer_id = $_GET['customer_id'];
    $inv_num = $_GET['in_id'];
  }
        ?>
       <!-- history-->
       &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp
 <div class="btn-group">
    <a href="laboratory-reports.php"> <button type="button" class="btn" style="background-color:#0098d2; color:white;">Collect Sample</button></a>
    &nbsp
   <a href="pending_testing.php"> <button type="button" class="btn" style="background-color:#0098d2; color:white;">Pending Tests</button></a>
   &nbsp
    <a href="test-validation.php"><button type="button" class="btn" style="background-color:#0098d2; color:white;">Test Validation</button></a>
    &nbsp
   <a href="complete-test.php"> <button type="button" class="btn" style="background-color:#0098d2; color:white;">Completed Tests</button></a>
   &nbsp
  </div>
  
  <div class="row pt-2">
    
    <div class="col patientcent" ><div class="form-check form-switch"id="btend">
        <input class="form-check-input" type="hidden" id="flexSwitchCheckDefault">
        <!-- <label class="form-check-label pl-3" for="flexSwitchCheckDefault">History</label> -->
      </div></div>
</div>
<div class="row pt-1 ">
    <div class="col">
          <!-- ////////////new code//////////// -->
        <form action="print_for_test_without_header.php" method="post">
 <input class="form-group btn btn-primary" type="submit" id="" style="float:right; margin-right: 20px;" value="Print" name="print_test" />
      <!--   ////////////new code//////////// -->
             <table class="table table-bordered table-striped" style="width:100%">
              <thead>
              <tr class=" tblheadbgclr" style="background-color:#e6e6e6 ;">
               
                <th>MR#</th>
                <th>LAB#</th>
                <th>INVOICE#</th>
                <th>PATIENT</th>
                <!-- <th>PATIENT TYPE</th> -->
                <th>LAB TEMPLATES</th>
                <!-- <th>PRICE</th> -->
                <!-- <th>BOOKED BY</th> -->
                <!-- <th>CREATED AT</th> -->
                <!-- <th>SAMPLE COLLECTED BY</th> -->
                <!-- <th>COLLECTING DATE</th> -->
                 <th> 
                 <div class="form-check form-check-inline  ">
  <input class="form-check-input check" type="checkbox" id="selecctall" >
  <label class="form-check-label text-success" for="selecctall" >Check All</label>
</div></th>
              </tr>
              </thead>
               <tbody class="myTable">
               <?php
              $count = 0;

              // OLD query SELECT c.id,c.name,i.invoice_id,t.test_id,inv.date,i.collection_date,i.amount as amount,t.test_name as test_name,i.accession FROM invoice_items as i INNER JOIN customer as c on c.id = i.cust_id INNER JOIN test as t on t.test_id =i.test_id INNER JOIN invoice as inv on inv.invoice_id = i.invoice_id  WHERE i.status ='2' order by inv.invoice_id desc 

              // SELECT c.id,c.name,i.invoice_id,inv.date,i.collection_date,i.accession, GROUP_CONCAT(i.amount) as amount, GROUP_CONCAT(t.test_name) as test_name FROM invoice_items as i INNER JOIN customer as c on c.id = i.cust_id INNER JOIN test as t on t.test_id =i.test_id INNER JOIN invoice as inv on inv.invoice_id = i.invoice_id WHERE i.status ='2' GROUP by c.mr_no,c.name,i.invoice_id,inv.date order by inv.invoice_id desc


              $query29 ="SELECT c.id,c.name,i.invoice_id,t.test_id,inv.date,i.collection_date,i.amount as amount,t.test_name as test_name,i.accession FROM invoice_items as i INNER JOIN customer as c on c.id = i.cust_id INNER JOIN test as t on t.test_id =i.test_id INNER JOIN invoice as inv on inv.invoice_id = i.invoice_id  WHERE i.status ='2' AND i.invoice_id = '$inv_num'  order by inv.invoice_id DESC";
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
                <td><?php echo $test_name ?></td>
                
                 <td>
                    <!-- <a href="print_for_test.php?in_id=<?php echo $accession ?>" class="txtcolor txtecnone">Print </a> -->
<!--   ////////////new code//////////// -->
                 <div class="form-check form-check-inline  ">
  <input class="form-check-input check " type="checkbox" name="check[]"  value="<?php echo $accession; ?>">
  <!-- <label class="form-check-label text-success" for="Accept" >Print </label> -->
</div></td>
<!--   ////////////new code//////////// -->
              </tr>
            <?php } ?> 

             </tbody>
            </table>
        </form>
    
          
    </div>
</div>

<?php
include "includes/footer.php";
?> 

<!--   ////////////new code//////////// -->
<script>
$(document).ready(function() {
  //  alert();
    $('#selecctall').click(function(event) {  //on click
        if(this.checked) { // check select status
            // $('.check').each(function() { //loop through each checkbox
            //     this.checked = true;                
            // }); 
             $('.check').prop('checked', this.checked);

            //  $('#selecctall').each(function() { 
            //     this.checked = false; 
            // });
        }else{
            $('.check').each(function() { //loop through each checkbox
                this.checked = false;                      
            });     

              $('#selecctall').each(function() { 
                this.checked = false; 
            });   
        }
    });
});

</script>
<!--   ////////////new code//////////// -->