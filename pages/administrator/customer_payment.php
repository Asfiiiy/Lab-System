<?php include("includes/header.php") ?>
<div class="page-content container-fluid">
  <!--  Start Row  -->
  <div class="row">
    <div class="col-md-12">
      <h3 class=" pt-3">Patient Payment</h3>
    </div>
    <div class="col-md-12">
      <div class="">
        <div class="">
          <form method="post" class="font-weight-bold p-5" enctype="multipart/form-data">
            <div class="row mb-3">
              <div class="col-md-3">
                <div class="form-group">
                  <label>Patient/Mr No</label>
                  <select class="form-control select2" id="cust_id" onchange="getDetails()" name="customer_id" required>
                    <option value="">Choose</option>
                    <?php
                      $fetchData1= "SELECT * FROM customer ORDER BY id desc";
                      $runData1 = mysqli_query($connection,$fetchData1);
                      while($rowData1 = mysqli_fetch_array($runData1)) {
                        
                        $id         = $rowData1['id'];
                        $name       = $rowData1['name'];
                        $mobile   = $rowData1['mobile'];
                        echo "<option value='$id'>$name / $id</option>";
                      }
                    ?>
                  </select>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group">
                  <label>Date</label>
                  <input type="date" name="pay_date" value="<?php echo date('Y-m-d'); ?>" class="form-control">
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group">
                  <label>Total Amount</label>
                  <input type="text" placeholder="Total Amount" class="form-control" id="total" readonly>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group">
                  <label>Paid Amount</label>
                  <input type="text" id="total_paid" placeholder="Paid Amount" class="form-control" readonly>
                </div>
              </div>
            </div>

            

            <div class="row">
           
             
              <div class="col-md-3">
                <div class="form-group">
                  <label>Remaining Amount</label>
                  <input type="text" name="remianamt" id="total_dues" placeholder="Remaining Amount" class="form-control" readonly required>
                </div>
              </div>
              
              <div class="col-md-3">
                <div class="form-group">
                  <label>New Payment</label>
                  <input type="text" name="paid" id="new_paid" placeholder="New Payment" autocomplete="off" onkeyup="getDues()" class="form-control" required>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group">
                  <label>New Remaining</label>
                  <input type="number" name="contact" id="new_dues" placeholder="New Remaining" class="form-control" readonly required>
                </div>
              </div>
              <div class="col-3 pt-md-4 px-5 ">
               
                <input type="submit" class="btn btn-info  mt-2 " value="Add " name="saveDataa">
               
              </div>
              
              </div>
            <br>

           
          
          </form>
            <?php
            if(isset($_POST['saveDataa']))
            {

            $remianamt = $_POST['remianamt'];
            $paid       = $_POST['paid'];

        if ($remianamt < $paid) {

             echo "<!DOCTYPE html>
                <html>
                  <body>
                    <script>
                    Swal.fire(
                    'Error !',
                    'Can't Pay More Than Remaining',
                    'error'
                    ).then((result) => {
                    if (result.isConfirmed) {
                    
                    }
                    });
                    </script>
                  </body>
                </html>";

              } else {

              $customer_id = $_POST['customer_id'];
              $pay_date   = $_POST['pay_date'];
             
             

              $insert = "INSERT INTO `customer_payment`(`invoice_id`, `customer_id`, `payment_method_id`, `paid`, `payment_date`) VALUES (0,'$customer_id',0,'$paid', '$pay_date')";
              $run = mysqli_query($connection,$insert);

              if($run)
                
              {
                $query3 = "INSERT INTO `customer_ledger`(`invoice_id`, `customer_id`, `payment_id`, `debit`, `credit`, `Ldate`) VALUES (0,'$customer_id',0,0,'$paid','$pay_date')";
                $run3 = mysqli_query($connection,$query3);
                
                echo "<!DOCTYPE html>
                <html>
                  <body>
                    <script>
                    Swal.fire(
                    'Added !',
                    'Payment has been added successfully',
                    'success'
                    ).then((result) => {
                    if (result.isConfirmed) {
                      window.location.href= 'customer_payment.php';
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
                    'Payment not add, Some error occure',
                    'error'
                    ).then((result) => {
                    if (result.isConfirmed) {
                    
                    }
                    });
                    </script>
                  </body>
                </html>";
              }
            } }
            ?>
        </div>
      </div>
    </div>
  </div>
  <!-- End Row  -->
</div>
<?php include("includes/footer.php") ?>

<script type="text/javascript">
  function getDues()
  {
    var oldDues = parseFloat($('#total_dues').val());
    var newPaid = parseFloat($('#new_paid').val());
    if($('#new_paid').val() == '')
    {
      newPaid = 0;
    }
    $("#new_dues").val((oldDues-newPaid).toFixed(2));
  }
  function getDetails()
  {
    var cust_id = $("#cust_id").val();
    if(cust_id != '')
    {
      $.ajax({
        method: 'post',
        url: 'customer_payment_ajax.php',
        data: {
          cust_id: cust_id
        },
        dataType: 'json',
        success: function(result2)
        {
          $("#total").val(result2.total);
          $("#total_paid").val(result2.paid);
          $("#total_dues").val(result2.remains);
          $("#new_paid").val(result2.remains);
        }
      }).done(function (){
        getDues();
      });
    }
  }
</script>