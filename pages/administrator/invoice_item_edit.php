 <?php
  include"includes/header.php";

$item_id =$_GET['item_id'];
?>


<!-- <?php 

    $alert= "";
        if(isset($_POST['but_update'])){
            if(isset($_POST['update'])){
                foreach($_POST['update'] as $updateid){
 
                    $name = $_POST['name_'.$updateid];
                    $position = $_POST['position_'.$updateid];
                    $office = $_POST['office_'.$updateid];
                    $age = $_POST['age_'.$updateid];
                    $salary = $_POST['salary_'.$updateid];
 
                    if($name !='' && $position != '' ){
                        $updateUser = "UPDATE employee SET 
                            name='".$name."',position='".$position."'
                        WHERE id=".$updateid;
                        mysqli_query($conn,$updateUser);
                    }
                     
                }
                $alert = '<div class="alert alert-success" role="alert">Records successfully updated</div>';
            }
        }
 ?> -->
        <div class='container mt-5 p-5'>
            <!-- <h1>Update Multiple Selected Records using PHP Mysql and Jquery Ajax</h1> -->
            <form method='post' action=''><?php echo $alert; ?>
                <!-- <p><input type='submit' value='Update Selected Records' class="btn btn-success" name='update_item'></p> -->
                <table class="table table-bordered">
                    <tr style='background: whitesmoke;'>
                        <!-- Check/Uncheck All-->
                        <!-- <th><input type='checkbox' id='checkAll' > Check</th> -->
                         <th>Procedure</th>
                        <th>Description</th>
                        <th>Rate</th>
                        <th>Collection Date/Time</th>
                    </tr>
                     <?php
              $count = 0;

              // $item_id = $_GET['item_id'];

              $query2 ="SELECT * FROM invoice_items as i inner join test as t on t.test_id = i.test_id where item_id = $item_id ";
              $runData = mysqli_query($connection,$query2);
              $rowData = mysqli_fetch_array($runData);
              $count++;

              $invoice_id = $rowData['invoice_id'];
              $test_id = $rowData['test_id'];
              $test_name = $rowData['test_name'];
              $description = $rowData['description'];
              $rate   = $rowData['rate'];
              $collection_date   = $rowData['collection_date'];


           
            ?>
                        <tr>
                            <td>
                                <select class="form-control " id="procedure" name='procedure' onchange="getAmount(1)">
                    

                                 <option value="<?php echo $test_id; ?>"><?php echo $test_name; ?></option>
                                      <?php

                                  $query = "SELECT * FROM test order by test_id desc";
                                  $run_check = mysqli_query($connection,$query);
                                  while($Data = mysqli_fetch_array($run_check))
                                  {
                                  $test_id1 = $Data['test_id'];
                                  $test_name1  = $Data['test_name'];
                                  ?>
                                  <option value="<?php echo $test_id1; ?>"><?php echo $test_name1; ?>
                                  </option>
                                  <?php } ?>
                                    </select>







                            </td>



                            <td><input type='text' class="form-control"  name='description' value='<?php echo $description ?>' ></td>
                            <td><input type='text' class="form-control"  readonly id="amount" name="new_rate" value='<?php echo $rate ?>' ></td>

                             <input type="hidden" step="any" class="form-control shadow" id="quantity" name="quantity" onkeyup ="sale_price(1)" required  value="1" placeholder="0" >
             
                            <input type="hidden" step="any" class="form-control shadow" name="total"  id="sale_total"  value="" readonly>
                            
                            <td><input type='text' class="form-control"  readonly id="time" name="time" value='<?php echo  $collection_date ?>' ></td>
                        </tr>
                   
                </table>

               
      

           <p class="row mt-4 float-right"><input type='submit' value='Update' class="btn btn-info mt-4 mr-2" name='update'>
                  <a href=" invoice_item.php?in_id=<?php echo $invoice_id; ?>"  class="btn btn-danger mt-4 mr-4">Cancel</a></p>
        </form>
        </div>
        <?php




        if (isset($_POST['update'])) {



          $procedure = $_POST['procedure'];
          $new_rate = $_POST['new_rate'];
          $description = $_POST['description'];
          $time = $_POST['time'];

        
          if($rate<$new_rate){
            $new_sub_total = $new_rate - $rate;
          }else{
            $new_sub_total = $rate - $new_rate;
          }

            $update = "UPDATE `invoice_items` SET  `test_id`='$procedure',`description`='$description', `rate`='$new_rate',`amount`='$new_rate' , `collection_date`='$time'  WHERE item_id = '$item_id'";
            
            $query44 ="SELECT sub_total, grand_total, paid FROM invoice WHERE invoice_id = $invoice_id";
              $runData123 = mysqli_query($connection,$query44);
              $rowData45 = mysqli_fetch_array($runData123);
              $st = $rowData45['sub_total'];
              $gt = $rowData45['grand_total'];
              $paid_a = $rowData45['paid'];

              $new_st= $st-$rate+$new_rate;
              if($gt<$rate){
                $new_gt = $rate-$gt+$new_rate;
                $new_due = $new_gt-$paid_a;
              }else{
                $new_gt = $gt-$rate+$new_rate;
                $new_due = $new_gt-$paid_a;
              }
            $update1 = "UPDATE `invoice` SET  `sub_total`='$new_st', `grand_total`='$new_gt', `due` = '$new_due' WHERE `invoice_id`= '$invoice_id'";
            $run = mysqli_query($connection, $update);
            $run1 = mysqli_query($connection, $update1);
               if($run) {
        echo "<!DOCTYPE html>
        <html>
          <body>
            <script>
            Swal.fire(
            'Added!',
            'Updated successfully Now update Your Payment!',
            'success'
            ).then((result) => {
            if (result.isConfirmed) {
            window.location.href = 'invoice_item.php?in_id=$invoice_id;';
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
            'Not Updated',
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


        
include"includes/footer.php";
 ?>

  <script type="text/javascript">

    function getAmount(id) {

       
        
    var reg_no = $("#procedure").val();
    $.ajax({
      url: 'procedure_payment_ajax.php',
      type: 'post',
      data: {
        reg_no: reg_no
      },
      dataType: "json",
      success: function(result) {
        $("#amount").val(result.total);
        $("#time").val(result.new_date);
        $("#time").val(result.new_date);
      }
    });
  }
 </script>

