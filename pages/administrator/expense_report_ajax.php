<?php
include("includes/connection.php");

// EXpense report from date , to date 
if(isset($_POST['from_date']) && isset($_POST['to_date']) && isset($_POST['expense_cat_id']))
{
  $expense_cat_id = $_POST['expense_cat_id'];
  $from_date = $_POST['from_date'];
  $to_date = $_POST['to_date'];

        
 
?>
 <table id="tableID" class="display " style="width:100%">
   <thead class="">
    <tr class=" tblheadbgclr " style="background-color:#e6e6e6 ;">
     
       <th>S.No</th>
                <th>Date</th>
                <th>Expense Category</th>
                <th>Expense's Person</th>
                <th>Expense's Amount</th>
                <th>Details</th>
                <th>Receipt</th>
    </tr>
  </thead>
  <tbody>
    <?php

    $count = 0;
        //$amount = 0;
    // echo "SELECT e.id, ec.expense_cat, e.expense_person, e.amount, e.details, e.exp_date, e.receipt FROM expenses AS e LEFT JOIN expenses_category  AS ec ON ec.id = e.cat_id 
    //            WHERE  e.exp_date BETWEEN '$from_date' AND '$to_date' AND ( ec.cat_id= '$expense_cat_id' OR '$expense_cat_id' = 'all')
    //             ORDER BY e.id DESC";
      $fetchData = "SELECT e.id, ec.expense_cat, e.expense_person, e.amount, e.details, e.exp_date, e.receipt FROM expenses AS e LEFT JOIN expenses_category  AS ec ON ec.id = e.cat_id 
               WHERE  e.exp_date BETWEEN '$from_date' AND '$to_date' AND ( ec.id= '$expense_cat_id' OR '$expense_cat_id' = 'all')
                ORDER BY e.id DESC";
  $runData = mysqli_query($connection,$fetchData);
    while ($rowData = mysqli_fetch_array($runData)) {
      $count++;
                    
                   $id         = $rowData['id'];
                  $expense_cat       = $rowData['expense_cat'];
                  $expense_person   = $rowData['expense_person'];
                  $amount   = $rowData['amount'];
                  $details    = $rowData['details'];
                  $exp_date      = date("d-m-Y", strtotime($rowData['exp_date']));
                  $receipt    = $rowData['receipt'];
                  $pathImg = "../../images/admin/exp_recpt/" . $receipt;
                  @$sumamount += @$amount;
    ?>
               <tr>
                    <td><?php echo $count ?></td>
                    <td><?php echo $exp_date ?></td>
                    <td><?php echo $expense_cat ?></td>
                    <td><?php echo $expense_person ?></td>
                    <td><?php echo $amount ?></td>
                    <td><?php echo $details ?></td>
                    <td>
                      <?php if($receipt != '') { ?>
                      <a href="<?php echo $pathImg ?>" target="_blank"><img src="<?php echo $pathImg ?>" height="100" width="100"></a>
                      <?php } else { echo "Not Uploaded"; } ?>
                    </td>
                   
                  </tr>
    <?php } ?>
  </tbody>
    <tfoot>
                  <tr style="background: grey; color: white" class="printcolor">
                    <th style="border-right: none;"></th>
                    <th style="border-right: none;"></th>
                    <th style="border: none;">Total</th>
                    <th style="border: none;"></th>
                    <th class="text-white"><?php echo @$sumamount; ?></th>
                                                <!-- number_format() -->
                    <th style="border-right: none;"></th>
                    <th style="border-right: none;"></th>
                  
                   
                  </tr>
                </tfoot>
</table>

<script>

    /* Initialization of datatable */
    $(document).ready(function() {
      $('#tableID').DataTable({ 

      order: [[0, 'desc']], });
    });
  </script>
<?php }



