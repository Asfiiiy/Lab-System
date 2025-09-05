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
                  
                
                  <th>Expense's Person</th>
                  <th>Expense Category</th>
                  <th>Expense's Amount</th>
                  <th>Details</th>
                  <th>Receipt</th>
                  <th>Date</th>
                  <th>Action</th>
              </tr>
      </thead>
      <tbody class="table-font-size">
      <!-- SELECT pro.product_name,si.price,si.stock_qty,si.quantity,si.total_price,s.sale_date FROM sale_items AS si
      INNER JOIN sale AS s ON s.id= si.sale_id
      INNER JOIN products AS pro ON pro.id = si.product_id -->
        <?php
         $count  = "SELECT e.id, ec.expense_cat, e.expense_person, e.amount, e.details, e.exp_date, e.receipt FROM expenses AS e LEFT JOIN expenses_category  AS ec ON ec.id = e.cat_id WHERE e.exp_date BETWEEN '$from' AND '$to'  ORDER BY e.id DESC";
        $query = mysqli_query($connection, $count);
   
        $countme=0;
        
        
        while ($row = mysqli_fetch_array($query)) {
          $countme++;
          $id = $row['id'];
          $pname = $row['expense_person'];
          $Mobile = $row['expense_cat'];
          $relation = $row['details'];
          $totalpaidamount = $row['amount'];
          $rec_date = date('d-m-Y', strtotime($row['exp_date']));
          $receipt    = $row['receipt'];
          $pathImg = "../../images/admin/exp_recpt/" . $receipt;
         
          if($row['amount'] == '')
              {
                $totalPaidU    = 0;
              }
              else
              {
                $totalPaidU    = $row['amount'];
              }

            //   $fetchData2= "SELECT SUM(grand_total) AS total FROM invoice WHERE cust_id = '$pid'";
            //   $runData2 = mysqli_query($connection,$fetchData2);
            //   $rowData2 = mysqli_fetch_array($runData2);

            //   if($rowData2['total'] == '')
            //   {
            //     $total   = 0;
            //   }
            //   else
            //   {
            //     $total   = $rowData2['total'];
            //   }
            //   $remain = $total - $totalPaidU;
        ?>
          <tr class="my-table-row-hover">
          
           
            <td class="pt-2"><?php echo $countme; ?></td>
            <td class="text-center"><b><?php echo ucwords($pname); ?></b></td>
            <td class=" pt-2"><?php echo $Mobile; ?></td>
            <!-- <td class="total text-center"><?php echo $total ?></td> -->
            <td class="total text-center"><?php echo $totalPaidU ?></td>

            <td class="remainAmount text-center"><?php echo $relation ?></td>

                <!-- <td class="remainAmount text-center"><?php echo $remain ?></td> -->
            <td class="text-center"><?php echo $rec_date ?></td>
<td>
<?php if($receipt != '') { ?>
                      <a href="<?php echo $pathImg ?>" target="_blank"><img src="<?php echo $pathImg ?>" height="100" width="100"></a>
                      <?php } else { echo "Not Uploaded"; } ?>
                    
</td>
<td>
                      <a href="expenses_edit.php?exp_id=<?php echo $id ?>" class="btn btn-sm btn-info shadow title" title="Edit"><i class="fa-solid fa-pen-to-square"></i></span></a>

                      <input type="hidden" id="exp_id<?php echo $countme ?>" value="<?php echo $id ?>">
                      <input type="hidden" id="pathImg<?php echo $countme ?>" value="<?php echo $pathImg ?>">
                      <a class="btn btn-sm btn-danger shadow text-white" title="Delete" onclick="deleteData(<?php echo $countme ?>)"><span><i class="fa-solid fa-trash-can"></i></span></a>
                    </td>
          </tr>

        <?php } ?>
      </tbody>
      <tfoot>
        <tr style="background: grey; color: white">
          <b>
            <td colspan="2" class="pt-2"> </td>
            <td class="sumQuantity pt-2"></td>           
            <td class=" pt-2"> Total Amount: <strong class="sumTotal"></strong></td>
            <!-- <td class=" pt-2"> Total Paid Amount: <strong class="sumprice"></strong></td> -->
            <!-- <td class=" pt-2">Total Remaining Amount: <strong class="remainingAmount"></strong> </td> -->
            <!-- <td colspan="2" class="sumTotal pt-2"></td>
            <td class="sumQuantity pt-2"></td> -->
            <td  class="pt-2"> </td>
            <td  class="pt-2"> </td>
            <td  class="pt-2"> </td>
            <td  class="pt-2"> </td>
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
                  <th>Date</th>
                  <th>Expense Category</th>
                  <th>Expense's Person</th>
                  <th>Expense's Amount</th>
                  <th>Details</th>
                  <th>Receipt</th>
                  <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $serial1  = 0;
      $queryy = "SELECT e.id, ec.expense_cat, e.expense_person, e.amount, e.details, e.exp_date, e.receipt FROM expenses AS e LEFT JOIN expenses_category  AS ec ON ec.id = e.cat_id WHERE e.exp_date BETWEEN '$form' AND '$to'  ORDER BY e.id DESC";
      $result = mysqli_query($connection, $queryy);

      while ($row1 = mysqli_fetch_array($result)) {
         $cat_name = $row1['expense_person'];
        $pro = $row1['expense_cat'];
        $price = $row1['amount'];
        $qty = $row1['receipt'];
        $total = $row1['details'];
        $rec_date = date('d-m-Y', strtotime($row1['exp_date']));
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