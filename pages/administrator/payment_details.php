 <?php
include('includes/connection.php');
if(isset($_POST['saller_id'])) {
  $saller_id = $_POST['saller_id'];
  $query2 = "SELECT *  FROM `invoice` WHERE invoice_id = '$saller_id'";
  $result2 = mysqli_query($connection,$query2);
  $rowData2 = mysqli_fetch_array($result2);
  $sub_total = $rowData2['sub_total'];
  $discount = $rowData2['discount'];
  $grand_total = $rowData2['grand_total'];
  $paid = $rowData2['paid'];
  $due = $rowData2['due'];

?>

<div class="modal-body">
    <h3>Payment Details</h3>
         <table class="table table-striped font-weight-bold text-center table-bordered datatable text-center my-only-div-shadow" data-page-length="25">
            <thead class="my-table-style bg-info text-white">
              <tr>
                <th>Sub Total</th>
                <th>Discount</th>
                <th>Grand Total</th>
                <th>Paid</th>
                <th>Due</th>
                

              </tr>
            </thead>
            <tbody class="table-font-size">
                <tr class="my-table-row-hover">
                    <td><?php echo $sub_total; ?></td>
                    <td><?php echo $discount; ?></td>
                    <td><?php echo $grand_total; ?></td>
                    <td><?php echo $paid; ?></td>
                    <td><?php echo $due; ?></td>
                    
                </tr>
            </tbody>
          </table>

            <button type="button" class="btn btn-danger mt-2 float-right" data-dismiss="modal">Close</button>
       
        <br>
        <br>
</div>

<?php
}
?>

