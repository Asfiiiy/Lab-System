
<?php
include"includes/header.php";
 ?>

<div class="page-content container-fluid">
  <!--  Start Row  -->
  <div class="row">
    <div class="col-md-12">
      <h3 class="text-center my-5">Patient Payment Details</h3>
    </div>
    <div class="col-md-12">
      <div class="">
        <div class=" table-responsive bdrus">
          <table class="table tbl   shadow datatable " style="font-size: 12px" data-page-length="25">
            <thead class="tblheadbgclr">
              <tr class="text-center">
                <th>S.No</th>
                <th>Patient Name</th>
                <th>Contact</th>
             <!--    <th>Email</th>
                <th>Address</th> -->
                <th>Total Amount</th>
                <th>Total Paid</th>
                <th>Remaining</th>
              </tr>
            </thead>
            <tbody  class="">
              <?php
              $count = 0;
              $fetchData= "SELECT SUM(c_p.paid) AS totalPaid, c.id, c.name, c.mobile FROM customer_payment AS c_p LEFT JOIN customer AS c ON c.id = c_p.customer_id GROUP BY c_p.customer_id ORDER BY c_p.id DESC";
              $runData = mysqli_query($connection,$fetchData);
              while($rowData = mysqli_fetch_array($runData)) {
              $count++;
              $id         = $rowData['id'];
              $nameU   = $rowData['name'];
              // $address   = $rowData['address'];
              $mobile   = $rowData['mobile'];
              // $email    = $rowData['email'];
              if($rowData['totalPaid'] == '')
              {
                $totalPaidU    = 0;
              }
              else
              {
                $totalPaidU    = $rowData['totalPaid'];
              }

              $fetchData2= "SELECT SUM(grand_total) AS total FROM invoice WHERE cust_id = '$id'";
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
              <tr>
                <td class="text-center"><?php echo $count ?></td>
                <td class="text-center"><a class="txtecnone " href="customer_payment_history.php?id=<?php echo $id ?>"><b><?php echo $nameU ?></b></a></td>
                <td class="text-center"><?php echo $mobile ?></td>
                <!-- <td><?php echo $email ?></td> -->
                <!-- <td><?php echo $address ?></td> -->
                <td class="text-center"><?php echo $total ?></td>
                <td class="text-center"><?php echo $totalPaidU ?></td>
                <td class="text-center"><?php echo $remain ?></td>
              </tr>
              <?php }?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <!-- End Row  -->
</div>
<?php
include"includes/footer.php";
 ?>
