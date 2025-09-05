<?php
include"includes/connection.php";

// sale Date Wise Report
if (isset($_POST['sale_from']) && isset($_POST['sale_to']) ) {
  $from = $_POST['sale_from'];
  $to   = $_POST['sale_to'];
  $productId   = $_POST['productId'];
?>
  <div class="table-responsive my-only-div-shadow py-4">
    <table class="table table-bordered data_table table-striped" id="export_table" data-page-length="50">
      <thead class="my-table-style text-dark">
      <tr>
                <th>S.No</th>
                <th>Patient Name</th>
                <!-- <th>Contact</th> -->
             <!--    <th>Email</th>
                <th>Address</th> -->
                <!-- <th>Total Amount</th> -->
                <th>Total Paid</th>
                <th>Percentage</th>
                <th>% Into Rupees</th>
                <th>Reference</th>
                <th>Date</th>
              </tr>
      </thead>
      <tbody class="table-font-size">
      <!-- SELECT pro.product_name,si.price,si.stock_qty,si.quantity,si.total_price,s.sale_date FROM sale_items AS si
      INNER JOIN sale AS s ON s.id= si.sale_id
      INNER JOIN products AS pro ON pro.id = si.product_id -->
        <?php
         $count  = 0;
         $seletme ="SELECT SUM(c_p.paid) AS totalPaid,c.relation,regis_doctor.doc_name,regis_doctor.doc_percentage, c.id,date(c_p.date) as pdate, c.name, c.mobile FROM invoice AS c_p 
         LEFT JOIN customer AS c ON c.id = c_p.cust_id
         inner join regis_doctor on doc_id = c.relation 
         WHERE c_p.date  BETWEEN '$from' AND '$to' GROUP BY c_p.cust_id ORDER BY c_p.invoice_id DESC ";
        $query = mysqli_query($connection, $seletme);
   
      
        $toperc=0;
        
        while ($row = mysqli_fetch_array($query)) {
          $count++;
          $pid = $row['id'];
          $pname = $row['name'];
          $Mobile = $row['mobile'];
          $relation = $row['doc_name'];
          $totalpaidamount = $row['totalPaid'];
          $doc_percentage = $row['doc_percentage'];

          $rec_date = date('d-m-Y', strtotime($row['pdate']));
         $toperc=($doc_percentage*$totalpaidamount)/100;
          if($row['totalPaid'] == '')
              {
                $totalPaidU    = 0;
              }
              else
              {
                $totalPaidU    = $row['totalPaid'];
              }

              $fetchData2= "SELECT SUM(grand_total) AS total FROM invoice WHERE cust_id = '$pid'";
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
          <tr class="my-table-row-hover">
           
            <td class="pt-2"><?php echo $count; ?></td>
            <td class="text-center"><a class="txtecnone " href="customer_payment_history.php?id=<?php echo $pid ?>"><b><?php echo ucwords($pname); ?></b></a></td>
            <!-- <td class=" pt-2"><?php echo $Mobile; ?></td> -->
            <!-- <td class="total text-center"><?php echo $total ?></td> -->
                <td class="price text-center"><?php echo $totalPaidU ?></td>
                <!-- <td class="remainAmount text-center"><?php echo $remain ?></td> -->

                <td class=" text-center"><?php echo $doc_percentage.' %' ?></td>
                <td class=" text-center"><?php echo $toperc ?></td>

                <td class="remainAmount text-center"><?php echo $relation ?></td>
                <td class="text-center"><?php echo $rec_date ?></td>
          </tr>

        <?php } ?>
      </tbody>
      <tfoot>
        <tr style="background: grey; color: white">
          <b>
            <td class="pt-2"> </td>
            <td class="pt-2"> </td>
            <!-- <td class="sumQuantity pt-2"></td>            -->
            <!-- <td class=" pt-2"> Total Amount: <strong class="sumTotal"></strong></td> -->
            <td class=" pt-2"> Total Paid Amount: <strong class="sumprice"></strong></td>
            <!-- <td class=" pt-2">Total Remaining Amount: <strong class="remainingAmount"></strong> </td> -->
            <!-- <td colspan="2" class="sumTotal pt-2"></td> -->
            <!-- <td class="sumQuantity pt-2"></td> -->
            <td class="pt-2"> </td>
            <td class="pt-2"> </td>
            <td class="pt-2"> </td>
            <td class="pt-2"> </td>
       

          </b>
        </tr>
      </tfoot>

    </table>
  </div>
<?php }






// Purchase Cat Wise Report
if (isset($_POST['purchase_prod_from1']) && isset($_POST['purchase_prod_to1'])) {
  $form = $_POST['purchase_prod_from1'];
  $to   = $_POST['purchase_prod_to1'];
  $catId   = $_POST['catId'];
?>
  <table class="table table-bordered data_table" id="export_table" data-page-length="50">
    <thead>
      <tr style="background: #000; color: #fff">
        <th>S.No</th>
        <th>Category</th>
        <th>Product</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Total</th>
        <th>Date</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $serial1  = 0;
      $queryy = "SELECT pc.cat_name,p.title AS pro, u.title AS u_name, h.price, h.qty, h.total, h.purchase_date FROM purchase_history AS h INNER JOIN product AS p ON p.id = h.product_id LEFT JOIN units AS u ON u.id = p.unit_id LEFT JOIN product_cat AS pc ON pc.id = p.category_id WHERE pc.id='$catId' AND h.purchase_date BETWEEN '$form' AND '$to' ORDER BY h.purchase_date, p.title ASC";
      $result = mysqli_query($connection, $queryy);

      while ($row1 = mysqli_fetch_array($result)) {
        echo $cat_name = $row1['cat_name'];
        $pro = $row1['pro'];
        $price = $row1['price'];
        $qty = $row1['qty'];
        $total = $row1['total'];
        $rec_date = date('d-m-Y', strtotime($row1['purchase_date']));
        $serial1++;
      ?>
        <tr>
          <td><?php echo $serial1; ?></td>
          <td><?php echo $cat_name; ?></td>
          <td><?php echo $pro; ?></td>
          <td class="used"><?php echo $price; ?></td>
          <td class="damaged"><?php echo $qty; ?></td>
          <td class="total"><?php echo $total; ?></td>
          <td><?php echo $rec_date; ?></td>
        </tr>
      <?php } ?>
    </tbody>
    <tfoot>
      <tr style="background: grey; color: white">
        <b>
          <td colspan="3">Sum of Total</td>
          <td class="sumUsed"></td>
          <td class="sumDamaged"></td>
          <td colspan="2" class="sumTotal"></td>
        </b>
      </tr>
    </tfoot>

  </table>
<?php }

?>