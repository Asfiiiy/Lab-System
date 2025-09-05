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
     <!-- history-->

     &nbsp   &nbsp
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

<p></p>
     <br>
<h3>  &nbsp Pending Test</h3>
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
                <th>ACTION</th>
              </tr>
            </thead>
               <tbody class="myTable">
               <?php
              $count = 0;

              
              $query2 ="SELECT c.id,c.name,i.invoice_id,t.test_id,inv.date,i.collection_date,i.amount as amount,t.test_name as test_name,i.accession FROM invoice_items as i INNER JOIN customer as c on c.id = i.cust_id INNER JOIN test as t on t.test_id =i.test_id INNER JOIN invoice as inv on inv.invoice_id = i.invoice_id  WHERE i.status ='0' order by inv.invoice_id desc ";
              $runData = mysqli_query($connection,$query2);
              while($rowData = mysqli_fetch_array($runData)) {
              $count++;
              
              $mr_no = $rowData['id'];
              $name = $rowData['name'];
              $invoice_id = $rowData['invoice_id'];
              $amount   = $rowData['amount'];
              $test_id = $rowData['test_id'];
              $test_name   = $rowData['test_name'];
              $date   = $rowData['collection_date'];
              $accession   = $rowData['accession'];
              $date12   = $rowData['date'];

            
            ?>
           
            <tr>
                <td><?php echo $mr_no ?></td>
                <td><?php echo $invoice_id ?></td>
                <td><?php echo $invoice_id ?></td>
                <td><?php echo $name ?></td>
                <!-- <td>General</td> -->
                <td><?php echo $test_name?></td>
                <td><?php echo $amount ?></td>
                <!-- <td>Haider Khan</td> -->
                <td><?php echo date('g:i A, l - d M Y', strtotime($date12))  ?></td>
                <!-- <td>Haider Khan</td> -->
                <td><?php echo date('g:i A, l - d M Y', strtotime($date)) ?></td>
                <td><a href="enter-results.php?in_id=<?php echo $accession ?>&t_id=<?php echo  $test_id;?>" class="txtcolor txtecnone"> Enter Result</a></td>
              </tr>
            <?php } ?> 

             </tbody>
      
            </table>
          </div>
          
    </div>
</div>
</div>
<!-- /table  -->

<?php
include"includes/footer.php";
 ?>


 <script>

    /* Initialization of datatable */
    $(document).ready(function() {
      $('.tableID').DataTable({ 

      order: [[0, 'desc']], });
    });
  </script>