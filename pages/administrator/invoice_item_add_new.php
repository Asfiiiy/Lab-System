       
<?php
include"includes/header.php";
$get_in_id = $_GET['in_id'];
$get_item_id = $_GET['item_id'];

 ?>


<!--  -->

<style>
   
#rdus{
    /* border: 1px solid rgb(0, 0, 0); */
   border-radius: 30px;
    border: 0px;
}
.lgi{
    width: 400px;
    height: 45px;
}
.pd1{
    padding-top: 30px;
    font-size: 25px;
}
.py-5{
    padding-bottom: 0!important;
}
ul>li{
    list-style: none;
}
#ty{
   
text-align: center;
}
#tyr{
   
   text-align: end;
   }
   .textendnivoice{
   text-align: end;

   }
</style>

 <!--container-fluid-->
     <div class="container-fluid">
         <form action="" method="post"  enctype="multipart/form-data"> 

            <div class="col-md font-weight-bold pl-5"><h4>Update Invoice</h4></div>
          <input type="hidden" id="inputPassword6" value="0" name="invoice_num" class="form-control" aria-describedby="passwordHelpInline">
          

          <!-- row 1 -->
        
          <!-- row2  -->
          <div class="my">
          <div class="add_data">
          <div class="row  px-5 py-2 "  id="normal1">
           <input type="hidden" name="legend[]" id="legend" value="1">
            <div class="col"> <div class="form-group">
                <label for="exampleFormControlSelect1" class="font-weight-bold">Procedure</label>
                <select  class="form-control form-control-chosen shadow " id="procedure1" name="procedure[]" onchange="getAmount(1)">
                  <option selected disabled>Select Procedure </option>
                   <?php
                      $query = "SELECT * FROM test";
                      $run_check = mysqli_query($connection,$query);
                      while($Data = mysqli_fetch_array($run_check))
                      {
                      $id = $Data['test_id'];
                      $test_name  = $Data['test_name'];
                      ?>
                      <option value="<?php echo $id; ?>"><?php echo $test_name; ?>
                      </option>
                      <?php } ?>
                </select>
              </div>
            </div>

              <div class="col"> <div class="form-group">
                <label for="exampleInputPassword1" class="font-weight-bold">Descriptions</label>
                <input type="text" class="form-control shadow" id="description1" name="description[]" placeholder="">
              </div></div>
                   <div class="col"> <div class="form-group">
                <label for="exampleInputPassword1" class="font-weight-bold">Collect Sample</label>
                <!-- <input type="text" class="form-control shadow" id="description1" name="confirm[]" placeholder="" value="IN"> -->
                <select class="custom-select custom-select shadow" id="description1" name="confirm[]" >
  <!-- <option selected>Open this select menu</option> -->
  <option selected value="IN">IN</option>
  <option value="OUT">OUT</option>
  <!-- <option value="3">Three</option> -->
</select>
              </div></div>

              <div class="col"> <div class="form-group">
                <label for="exampleInputPassword1" class="font-weight-bold">Rate</label>
                <input type="number" readonly step="any" class="form-control shadow" id="amount1" name="rate[]"  placeholder="0">
              </div></div>

              <!-- <div class="col"> <div class="form-group"> -->
                <!-- <label for="exampleInputPassword1" class="font-weight-bold">Quantity</label> -->
                <input type="hidden" step="any" class="form-control shadow" id="quantity1" name="quantity[]" onkeyup ="sale_price(1)" required  value="1" placeholder="0" >
              <!-- </div></div> -->

              <!-- <div class="col"> <div class="form-group"> -->
                <!-- <label for="exampleInputPassword1" class="font-weight-bold">Amount</label> -->
                <input type="hidden" step="any" class="form-control shadow" name="total[]"  id="sale_total1"  value="" readonly>
              <!-- </div></div> -->

              <div class="col"> <div class="form-group">
                <label for="exampleInputPassword1" class="font-weight-bold">Collection Date/Time</label>
                <input  type="text" readonly  class="form-control shadow" id="time1" name="time[]" placeholder="">
              </div>
              </div>
              <div class="col"> <div class="form-group">

               <button type="button" class="btn btn-dark mt-4" onclick="orderRow()"><i class="fa fa-plus"></i></button></div>

            </div>
            <!-- <div class="col"><i class="fa-solid fa-copy"></i></div> -->

          </div>
          </div>
          </div>
          <!-- /row2  -->
          <!-- row3  -->
         
          <!-- /row3  -->


          <!-- row4  -->
          <div class="row mt-5">
            <div class="col-2 "></div>
           
            <div class="col-sm font-weight-bold text-md-center" >Total Discount RS:</div>
            <div class="col-sm"><div class="form-group">
               
                <input type="number" class="form-control shadow" id="finaly_discount" name="discount" value="0"   onkeyup="finaly_discounts()">
              </div></div>
           <!--  <div class="col-md-2">
                <div class="form-group">
                  
                    <select class="form-control shadow" id="exampleFormControlSelect1">
                      <option selected disabled>value </option>
                      <option>%</option>
                     
                    </select>
                  </div>
            </div> -->
            <div class="col-md"> 
                <ul>

                  <label for="exampleInputPassword1" class="font-weight-bold">Sub Total</label>
                <input type="number" class="form-control shadow" name="sub_total" id="sale_grand_total" placeholder="Sub total" readonly>
                    <!-- <li> <span class="font-weight-bold">Sub - Total:</span> Rs. 0</li> -->
                    <!-- <li><span class="font-weight-bold">Discount:</span> Rs. 0.00</li> -->
                    <!-- <li><span class="font-weight-bold">Grand Total:</span> Rs. 0</li> -->
                    <label for="exampleInputPassword1" class="font-weight-bold">Grand Total</label>
                <input type="number" class="form-control shadow" name="grand_total" id="final_sale" placeholder="grand total" readonly>
                </ul>
            </div>
          </div>
          <!-- /row4  -->
          <!-- row5  -->
          <div class="row ">
            <div class="col"></div>
            <div class="col-md"><div class="form-group">
                <!-- <input type="date" name="date" class="form-control shadow" id="todays-date" value=""> -->
              </div>
            </div>
            <div class="col-md"><div class="form-group">
                <!-- <select class="form-control shadow" name="method" id="exampleFormControlSelect1">
                  <option selected value="Cash">Cash</option>
                  <option value="Cheque">Cheque</option>
                  <option value="Debit/Credit Card">Debit/Credit Card</option>
                  <option value="Online Payment">Online Payment</option>
                </select> -->
              </div></div>
            <div class="col-md"><span class="font-weight-bold">Payment:</span> Rs.</span></div>
            <div class="col-md"><div class="form-group">
                <input type="number" class="form-control shadow" name="paid" onkeyup="finaly_paid()" id="paid_amount"  placeholder="paid">

                <span class="font-weight-bold">due:</span> Rs.</span>
                <input type="number" class="form-control shadow" id="due_amount" name="due" readonly  placeholder="due">
              </div>
            </div>
          </div><!-- /row5  -->
           <!-- row6  -->
           <div class="row">
            <div class="col"></div>
            <div class="col"></div>
            <div class="col"></div>
            <div class="col-md"><ul>
            </ul></div>
            <div class="col-md">&nbsp;&nbsp</div>
           </div>
            <!-- /row6 -->
           
            <!-- row10 -->
            <div class="row pb-3">
            
                <div class="col-md textendnivoice" >
                  
                  <button class="btn navbarcolor form_btn text-white bg-info btn-lg mb-5 mr-2" name="update1"> Update</button> 

                 <!--  <button class="btn navbarcolor form_btn text-white bg-info btn-lg mb-5 mr-5" name="saveData3"> Save And Print</button> -->
                <!-- <button class="btn navbarcolor text-white"> Save & Print Invoice</button> -->
              </div> 
               </div>
              
               </form>
            </div>
            <!-- /row10 -->   

</div> <!--container-fluid-->

<!-- model -->

<?php 
$current_date1 = date('Y-m-d H:i:s');
// echo $current_date1;


if (isset($_POST['saveData3'])) {

$get_query = "SELECT * FROM invoice WHERE invoice_id=$get_in_id";
$run_get_query = mysqli_query($connection,$get_query);
$get_rowData = mysqli_fetch_array($run_get_query);

$pre_sub_total=$get_rowData['sub_total'];
$pre_discount=$get_rowData['discount'];
$pre_grand_total=$get_rowData['grand_total'];
$pre_paid=$get_rowData['paid'];
$customer = $get_rowData['cust_id'];

$count = count($_POST['legend']);
// echo $count;

$invoice_num =  $_POST['invoice_num'];
$sub_total   = $_POST['sub_total'];
$discount   = $_POST['discount'];
$grand_total   = $_POST['grand_total'];
$paid = $_POST['paid'];
$due = $_POST['due'];
// $method = $_POST['method'];
// $lab_ref = $_POST['lab_ref'];
// $radio = $_POST['radio'];
// $note = $_POST['note'];
// $date = $_POST['date'];

$sub_total1=$sub_total+$pre_sub_total;
$discount1=$discount+$pre_discount;
$grand_total1=$grand_total+$pre_grand_total;
$paid1=$paid+$pre_paid; 

$insert11 = "UPDATE `invoice` 
SET `sub_total` = $sub_total1, 
    `discount` = $discount1, 
    `grand_total` = $grand_total1, 
    `paid` = $paid1, 
    `due` = '$due', 
    `date` = '$current_date1', 
    `status` = 'lab' 
WHERE `invoice_id` = $get_in_id";
$run11 = mysqli_query($connection,$insert11);

$invoice_id = $get_in_id;

$count_query = "SELECT COUNT(invoice_id) AS t_count FROM invoice_items WHERE invoice_id='$get_in_id'";
$run_count_query = mysqli_query($connection, $count_query);
$count_Data = mysqli_fetch_array($run_count_query);
$count = $count_Data['t_count'];
$new_accession = $get_in_id+$count;

for ($m = 0; $m < $count; $m++) {

    $procedure = $_POST['procedure'][$m];
    $description = $_POST['description'][$m];
    $confirm = $_POST['confirm'][$m];
    $rate = $_POST['rate'][$m];
    $quantity = $_POST['quantity'][$m];
    $amount = $_POST['total'][$m];
    $time = $_POST['time'][$m];
    
    // Calculate $accession using current $count_value
    $accession = $new_accession;

    $insert12 = "INSERT INTO `invoice_items`(`invoice_id`, `cust_id`, `test_id`, `accession`, `description`, `rate`, `quantity`, `amount`, `collection_date`, `status`,`sam_collect`)
    VALUES ('$invoice_id','$customer','$procedure','$accession','$description','$rate','$quantity','$amount','$time','0','$confirm')";
    $run12 = mysqli_query($connection, $insert12);
    
    // Increment $count_value after using it
    $new_accession++;
}

$insert13 = "UPDATE `customer_ledger`
SET `debit` = '$grand_total1', `credit` = '$paid1'
WHERE `invoice_id` = $get_in_id;";
$run13 = mysqli_query($connection,$insert13);

$insert14 = "UPDATE `customer_payment` SET `paid` ='$paid1'
WHERE `invoice_id`=$get_in_id";
$run14 = mysqli_query($connection,$insert14);

if($run11){
echo "<!DOCTYPE html>
<html>
  <body>
    <script>
    Swal.fire(
    'Added!',
    'Innvoice has been successfully added!',
    'success'
    ).then((result) => {
    if (result.isConfirmed) {
    window.location.href = 'print.php?in_id=$customer';
    }
    });
    </script>
  </body>
</html>";
}
else
{
echo "<!DOCTYPE html>
<html>
  <body>
    <script>
    Swal.fire(
    'Error !',
    'Sale not add, Some error occure',
    'error'
    ).then((result) => {
    if (result.isConfirmed) {
    }
    });
    </script>
  </body>
</html>";
}
}
elseif (isset($_POST['update1'])) {
    $get_query = "SELECT * FROM invoice WHERE invoice_id=$get_in_id";
    $run_get_query = mysqli_query($connection,$get_query);
    $get_rowData = mysqli_fetch_array($run_get_query);
    
    $pre_sub_total=$get_rowData['sub_total'];
    $pre_discount=$get_rowData['discount'];
    $pre_grand_total=$get_rowData['grand_total'];
    $pre_paid=$get_rowData['paid'];
    $customer = $get_rowData['cust_id'];
    
    $count = count($_POST['legend']);
    // echo $count;
    
    $invoice_num =  $_POST['invoice_num'];
    $sub_total   = $_POST['sub_total'];
    $discount   = $_POST['discount'];
    $grand_total   = $_POST['grand_total'];
    $paid = $_POST['paid'];
    $due = $_POST['due'];
    // $method = $_POST['method'];
    // $lab_ref = $_POST['lab_ref'];
    // $radio = $_POST['radio'];
    // $note = $_POST['note'];
    // $date = $_POST['date'];
    
    $sub_total1=$sub_total+$pre_sub_total;
    $discount1=$discount+$pre_discount;
    $grand_total1=$grand_total+$pre_grand_total;
    $paid1=$paid+$pre_paid; 
    
    $insert11 = "UPDATE `invoice` 
    SET `sub_total` = $sub_total1, 
        `discount` = $discount1, 
        `grand_total` = $grand_total1, 
        `paid` = $paid1, 
        `due` = '$due', 
        `date` = '$current_date1', 
        `status` = 'lab' 
    WHERE `invoice_id` = $get_in_id";
    $run11 = mysqli_query($connection,$insert11);
    $invoice_id= $get_in_id;

    $count_query = "SELECT COUNT(invoice_id) AS t_count FROM invoice_items WHERE invoice_id='$invoice_id'";
$run_count_query = mysqli_query($connection, $count_query);
$count_Data = mysqli_fetch_array($run_count_query);
$count_val = $count_Data['t_count'];

    for ($m = 0; $m < $count; $m++) {
    
    $procedure = $_POST['procedure'][$m];
    $description = $_POST['description'][$m];
    $confirm = $_POST['confirm'][$m];
    $rate = $_POST['rate'][$m];
    $quantity = $_POST['quantity'][$m];
    $amount = $_POST['total'][$m];
    $time = $_POST['time'][$m];
    $accession = $invoice_id.$count_val;
    
    $insert12 = "INSERT INTO `invoice_items`(`invoice_id`, `cust_id`, `test_id`, `accession`, `description`, `rate`, `quantity`, `amount`, `collection_date`, `status`,`sam_collect`)
    VALUES ('$invoice_id','$customer','$procedure','$accession','$description','$rate','$quantity','$amount','$time','0','$confirm')";
    $run12 = mysqli_query($connection,$insert12);

    $count_val++;
    }
    $insert13 = "UPDATE `customer_ledger`
    SET `debit` = '$grand_total1', `credit` = '$paid1'
    WHERE `invoice_id` = $get_in_id;";
    $run13 = mysqli_query($connection,$insert13);
    
    $insert14 = "UPDATE `customer_payment` SET `paid` ='$paid1'
    WHERE `invoice_id`=$get_in_id";
    $run14 = mysqli_query($connection,$insert14);
if($run11) {
echo "<!DOCTYPE html>
<html>
  <body>
    <script>
    Swal.fire(
    'Added!',
    'Innvoice has been successfully added!',
    'success'
    ).then((result) => {
    if (result.isConfirmed) {
    window.location.href = 'invoice_detail.php';
    }
    });
    </script>
  </body>
</html>";
}
else
{
echo "<!DOCTYPE html>
<html>
  <body>
    <script>
    Swal.fire(
    'Error !',
    'Sale not add, Some error occure',
    'error'
    ).then((result) => {
    if (result.isConfirmed) {
    }
    });
    </script>
  </body>
</html>";
}
}


 ?>


<?php
include"includes/footer.php";
 ?>
<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> -->
<script type="text/javascript">

let reorderid=$('#legend').val();
function orderRow() {
reorderid++;
$.ajax({
url: 'invoice_append.php',
method: 'POST',
data: {
count: reorderid
},
success(data) {
    
    
$('.add_data').append(data);
  $('.form-control-chosen').chosen({


  });
}
});
}
function remove_edu(id) {
let div = '#normal' + id;

$(div).remove();
id--;
$('#legend').val(id);
console.log($('#legend').val());

   calculate_grand_total();
    finaly_discounts();
    finaly_paid();
}
</script>

   <script type="text/javascript">

    function getAmount(id) {

       // orderRow();
        
    var reg_no = $("#procedure"+id).val();
    $.ajax({
      url: 'procedure_payment_ajax.php',
      type: 'post',
      data: {
        reg_no: reg_no
      },
      dataType: "json",
      success: function(result) {
        $("#amount"+id).val(result.total);
        $("#time"+id).val(result.new_date);
        $("#time"+id).val(result.new_date);
      }
    }).done(function(){
     
      sale_price(id);
      finaly_discounts();
      finaly_paid();
});
  }
 </script>



 <script>
   
     function sale_price(id)
  {
    var amount=$('#amount'+id).val();
    var quantity=$('#quantity'+id).val();

    $('#sale_total'+id).val((quantity*amount).toFixed(2));

    calculate_grand_total();
    finaly_discounts();
    finaly_paid();
    }


function calculate_grand_total()
  {
    var grand_total_amount = 0;
    $("input[name^='legend']").each(function () {
    var total_amount_input = "#sale_total" + $(this).val();
    grand_total_amount += Number($(total_amount_input).val());
    });
    $('#sale_grand_total').val((grand_total_amount).toFixed(2));
  }
   
  function finaly_discounts()
  {
    var finaly_discount=$('#finaly_discount').val();
    var sale_grand_totals=$('#sale_grand_total').val();
    $('#final_sale').val((sale_grand_totals-finaly_discount).toFixed(2));
    $('#paid_amount').val((sale_grand_totals-finaly_discount).toFixed(2));
    calculate_grand_total();
    finaly_paid();
  }
   function finaly_paid()
  {
    var final_sale=$('#final_sale').val();
    var finaly_paid_amount=$('#paid_amount').val();
    $('#due_amount').val((final_sale-finaly_paid_amount).toFixed(2));
    calculate_grand_total();
  }

 
 </script>
 <script>

    var today = new Date();
    var dd = ("0" + (today.getDate())).slice(-2);
    var mm = ("0" + (today.getMonth() + 1)).slice(-2);
    var yyyy = today.getFullYear();
    today = yyyy + '-' + mm + '-' + dd;
    $("#todays-date").attr("value", today);
</script>
</body>
</html>