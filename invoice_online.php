  
<?php
include"includes/connection.php";
include"includes/links.php";

 $query2 = "select * from `customer` order by mr_no desc limit 1";
        $result2 = mysqli_query($connection,$query2);
        $row = mysqli_fetch_array($result2);
        $last_id = $row['mr_no'];
        if ($last_id == "")
        {
            $customer_ID = "CUS1";
        }
        else
        {
            $customer_ID = substr($last_id, 3);
            $customer_ID = intval($customer_ID);
            $customer_ID = "CUS" . ($customer_ID + 1);
        }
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
   .widthme{
    width: 300px;
   }
  
   .paddingpat{
padding-left: 150px;
   }
</style>

   <div class="container-fluid  p-5">
        <div class="">
         <form action="" method="post"  enctype="multipart/form-data" class="shadow card p-3"> 

            <div class="col-md font-weight-bold pl-5"><h4 class="mb-3 text-success text-uppercase">Personal Information</h4></div>
          <input type="hidden" id="inputPassword6" value="<?php echo $in_num; ?>" name="invoice_num" class="form-control" aria-describedby="passwordHelpInline">
          

          <!-- row 1 -->
        <div class="row px-5">

            <div class="col-md">
               <div class="form-group">

                 <input type="hidden" id="inputPassword6" value="<?php echo $customer_ID; ?>" name="mr_no" class="form-control" aria-describedby="passwordHelpInline" readonly>



                <label for="exampleInputPassword1" class="font-weight-bold">Name</label>
                <input type="text" class="form-control shadow" id="" name="customer" placeholder="" autofocus pattern="[A-Za-z]+" title="Character only" required >
              </div>
              </div>

                <div class="col-md">
               <div class="form-group">
                <label for="exampleInputPassword1" class="font-weight-bold">Mobile</label>
                <input type="text" class="form-control shadow" min="11" max="11" pattern="[0-9]{11}"  title=" Please Enter Correct Format" id="" name="mobile" placeholder="" required>
                <small class="text-danger">03331111111</small>
              </div>
              </div>

                <div class="col-md">
               <div class="form-group">
                <label for="exampleInputPassword1" class="font-weight-bold">Age</label>
                <input type="tel" pattern="[1-9]+" class="form-control shadow" id="" name="age" placeholder="" required>
              </div>
              </div>

                <div class="col-md">
               <div class="form-group">
                <label for="exampleInputPassword1" class="font-weight-bold">Address</label>
                <input type="text" class="form-control shadow" id="description1" name="address" placeholder="" required>
              </div>
              </div>

               <div class="col-md ">
          <label for="exampleInputPassword1" class="font-weight-bold">Gender</label>
          <div class="col">
            <div class="form-check">
              <input class="form-check-input" type="radio" name="gender" id="Male" value="male">
              <label class="form-check-label" for="Male">
               Male
              </label>
            </div>
          </div>
          <!-- female -->
          <div class="col">
            <div class="form-check">
              <input class="form-check-input" type="radio" value="female" name="gender" id="female">
              <label class="form-check-label" for="female">
               Female
              </label>
            </div>
          </div>
          <!-- /female -->

             <!-- other -->
             <div class="col">
              <div class="form-check">
                 <input class="form-check-input" type="radio" value="other" name="gender" id="other">
              <label class="form-check-label" for="other">
               Other
              </label>
              </div>
            </div>
            <!-- /other -->
        </div>

            
          
                      
               
          </div> <!-- /legend  -->
          <!-- row2  -->
          <h4 class="ml-5 mt-3 mb-0 text-success text-uppercase">Test Details</h4>
          <div class="my container-fluid">
           <div class="add_data">
          <div class="row  px-4 py-5 "  id="normal1">
           <input type="hidden" name="legend[]" id="legend" value="1">
            <div class="col"> <div class="form-group">
                <label for="exampleFormControlSelect1" class="font-weight-bold">Procedure</label>
                <select  class="form-control shadow select2" id="procedure1" name="procedure[]" onchange="getAmount(1)">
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
                <label for="exampleInputPassword1" class="font-weight-bold">Description</label>
                <input type="text" class="form-control shadow" id="description1" name="description[]" placeholder="">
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
           
            <!-- <div class="col-sm font-weight-bold text-md-center" >Total Discount Rs</div> -->
            <div class="col-sm"><div class="form-group">
               
                <input type="hidden" class="form-control shadow" id="finaly_discount" name="discount" value="0"   onkeyup="finaly_discounts()">
              </div></div>
           <!--  <div class="col-md-2">
                <div class="form-group">
                  
                    <select class="form-control shadow" id="exampleFormControlSelect1">
                      <option selected disabled>value </option>
                      <option>%</option>
                     
                    </select>
                  </div>
            </div> -->
            <div class="col-md-3 mr-3"> 
                <ul>

                  <!-- <label for="exampleInputPassword1" class="font-weight-bold">sub Total</label> -->
                <input type="hidden" class="form-control shadow" name="sub_total" id="sale_grand_total" placeholder="grand total" readonly>
                    <!-- <li> <span class="font-weight-bold">Sub - Total:</span> Rs. 0</li> -->
                    <!-- <li><span class="font-weight-bold">Discount:</span> Rs. 0.00</li> -->
                    <!-- <li><span class="font-weight-bold">Grand Total:</span> Rs. 0</li> -->
                    <label for="exampleInputPassword1" class="font-weight-bold">Grand Total</label>
                <input type="number" class="form-control shadow" name="grand_total" id="final_sale" placeholder="grand total" readonly>
                <!-- <input type="date" name="date" class="form-control shadow mt-2" id="todays-date" value=""> -->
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
           <!--  <div class="col-md"><div class="form-group">
                <select class="form-control shadow" name="method" id="exampleFormControlSelect1">
                  <option selected value="Cash">Cash</option>
                  <option value="Cheque">Cheque</option>
                  <option value="Debit/Credit Card">Debit/Credit Card</option>
                  <option value="Online Payment">Online Payment</option>
                </select>
              </div></div> -->
            <!-- <div class="col-md"><span class="font-weight-bold">Payment:</span> Rs.</span></div> -->
            <div class="col-md"><div class="form-group">
                <input type="hidden" class="form-control shadow" name="paid" onkeyup="finaly_paid()" id="paid_amount"  placeholder="paid">

                <!-- <span class="font-weight-bold">due:</span> Rs.</span> -->
                <input type="hidden" class="form-control shadow" id="due_amount" name="due" readonly  placeholder="due">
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
                  <button class="btn navbarcolor form_btn text-white bg-info   mr-5" name="saveData333"> Save</button> 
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

 if (isset($_POST['saveData333'])) {

     $count = count($_POST['legend']);
     // echo $count;
    

          $invoice_num =  $_POST['invoice_num'];
          $customer = $_POST['customer'];
          $age = $_POST['age'];
          $address = $_POST['address'];
          $mobile = $_POST['mobile'];
          $mr_no = $_POST['mr_no'];
          $sex = $_POST['gender'];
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


          $insert = "INSERT INTO `customer`( `mr_no`, `name`, `mobile`, `nic`, `year`, `month`, `day`, `sex`, `relation`, `image`) VALUES ('0','$customer','$mobile','','$age','','','$sex','online registered','')";
          $run = mysqli_query($connection, $insert);
          $cus = mysqli_insert_id($connection);
        
      
          $insert11 = "INSERT INTO `invoice`(`invoice_num`, `cust_id`, `sub_total`, `discount`, `grand_total`, `paid`, `due`, `method`, `lab_refferal`, `radiology_refferal`, `invoice_note`, `date`, `status`)
          VALUES ('0','$cus','$sub_total','0','$grand_total','0','$grand_total','','0','0','0','$current_date1','online')";
          $run11 = mysqli_query($connection,$insert11);
          $invoice_id = mysqli_insert_id($connection);


               
              

              for ($m = 0; $m < $count; $m++) {
              
              $procedure = $_POST['procedure'][$m];
              $description = $_POST['description'][$m];
              $rate = $_POST['rate'][$m];
              $quantity = $_POST['quantity'][$m];
              $amount = $_POST['total'][$m];
              $time = $_POST['time'][$m];
              $accession = $invoice_id.$m;

 
          $insert12 = "INSERT INTO `invoice_items`(`invoice_id`, `cust_id`, `test_id`, `accession`, `description`, `rate`, `quantity`, `amount`, `collection_date`, `status`)  

          VALUES ('$invoice_id','$cus','$procedure','$accession','$description','$rate','$quantity','$amount','$time','0')";       

          $run12 = mysqli_query($connection,$insert12);


}


$insert13 = "INSERT INTO `customer_ledger`(`invoice_id`, `customer_id`, `payment_id`, `debit`, `credit`)
 VALUES ('$invoice_id','$cus','','$grand_total','0')";
$run13 = mysqli_query($connection,$insert13);


$insert14 = "INSERT INTO `customer_payment`(`invoice_id`, `customer_id`, `payment_method_id`, `paid`) 
VALUES ('$invoice_id','$cus','','0')";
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
                  window.location.href = 'invoice_online.php';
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
include"includes/js.php";
 ?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script type="text/javascript">

let reorderid=$('#legend').val();
function orderRow() {
reorderid++;
$.ajax({
url: 'invoice_append_online.php',
method: 'POST',
data: {
count: reorderid
},
success(data) {
    
    
$('.add_data').append(data);
$('.select2').select2({
theme: 'bootstrap4'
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