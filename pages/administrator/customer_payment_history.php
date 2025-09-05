 <?php include("includes/header.php") ?>
<!-- CSS only -->
<div class="page-content container-fluid">
  <!--  Start Row  -->
  <div class="row">
    <div class="col-md-12 ">
      <h3>Patient Payment Details</h3>
    </div>
    <div class="col-md-12 pt-3">
      <?php
        $cust_id = $_GET['id'];
        $fetchData= "SELECT SUM(c_p.paid) AS totalPaid, c.id,c.mr_no, c.name,c.mobile FROM customer_payment AS c_p LEFT JOIN customer AS c ON c.id = c_p.customer_id WHERE c.id = '$cust_id'";
        $runData = mysqli_query($connection,$fetchData);
        $rowData = mysqli_fetch_array($runData);
        $nameU   = $rowData['name'];
        $mr_no   = $rowData['id'];
     
        $mobile   = $rowData['mobile'];
      
        if($rowData['totalPaid'] == '')
        {
          $totalPaidU    = 0;
        }
        else
        {
          $totalPaidU    = $rowData['totalPaid'];
        }

        $fetchData2= "SELECT SUM(grand_total) AS total FROM invoice WHERE cust_id = '$cust_id'";
        $runData2 = mysqli_query($connection,$fetchData2);
        $rowData2 = mysqli_fetch_array($runData2);
        if($rowData2['total'] == '')
        {
          $total   = 0;
        }
        else
        {
          $total   = $rowData2['total'];
        }
        $remain = $total - $totalPaidU;
      
      ?>
      
      
      <div class="row">
        <div class="col-md-4 fntz">Patient : <b class="fntz"><?php echo $nameU ?></b></div>
        <div class="col-md-4 fntz">Mr_no : <b class="fntz"><?php echo $mr_no ?></b></div>
        <div class="col-md-4 fntz">Contact : <b class="fntz"><?php echo $mobile ?></b></div>

        <div class="col-md-4 fntz">Total Amount : <b class="fntz"><?php echo number_format($total,2); ?></b></div>
        <div class="col-md-4 fntz">Total Paid : <b class="fntz"><?php echo number_format($totalPaidU,2); ?></b></div>
        <div class="col-md-4 fntz">Remaining : <b class="fntz"><?php echo number_format($remain,2); ?></b></div>
        <hr>
        <div class="table-responsive  container-fluid">
          <table class="table    shadow  datatable" data-page-length="10000000" style="font-size: 12px">
            <thead  class="printcolor tblheadbgclr">
              <tr>
                <th>S.No</th>
                <th>Date</th>
                <!-- <th>Payment Metjod</th> -->
                <th>Paid Amount</th>
                <!-- <th>Details</th> -->
                <!-- <th>Invoice No</th> -->
                <!-- <th>Slip No</th> -->
                <!-- <th class="printBlock">Receipt</th> -->
              </tr>
            </thead>
            <tbody>
              <?php
              $serial = 0;
              $sumPaid = 0;
              $select1 = "SELECT c.id, c.paid, c.payment_date FROM customer_payment AS c  WHERE c.customer_id = '$cust_id' AND c.paid != 0";
              $run1 = mysqli_query($connection,$select1);
              while($row = mysqli_fetch_array($run1))
              {
                $serial++;
                $id = $row['id'];
                $paid = $row['paid'];

                $sumPaid += $paid;
                
                $payment_date = date("d-m-Y",strtotime($row['payment_date']));
               
              ?>
              <tr>
                <td><?php echo $serial; ?></td>
                <td><?php echo $payment_date ?></td>
                <!-- <td><?php echo $bank_name; ?></td> -->
                <th><?php echo number_format($paid,2); ?></th>
                <!-- <td><?php echo $details ?></td> -->
                <!-- <td><?php echo $id ?></td> -->
                <!-- <td><?php echo $slip_no ?></td> -->
              <!--   <td class="printBlock">
                  <?php
                  if($receipt != '')
                  { ?>
                  <a href="<?php echo $pathImg ?>" target="_blank"><img src="<?php echo $pathImg ?>" width="70px" height="70px" style="border-radius: 5%" ></a>
                  <?php }
                  else
                  {
                  echo "Not Uploaded";
                  }
                  ?>
                </td> -->
              </tr>
              <?php } ?>
            </tbody>
            <footer>
              <tr style="background: grey; color: white" class="printcolor">
                <th colspan="2">Total</th>
                <th><?php echo number_format($sumPaid,2); ?></th>
             
              </tr>
            </footer>
          </table>
        </div>
      </div>
      <br>
    </div>
  </div>
  <!-- End Row  -->
</div>
<?php include("includes/footer.php") ?>