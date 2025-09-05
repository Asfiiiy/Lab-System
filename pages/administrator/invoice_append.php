 

  <?php
include("includes/connection.php");




if(isset($_POST['count']))
{
  $count= $_POST['count'];
   
?>


  
   <div class="container-fluid">
<div class="row py-1"  id="normal<?php echo $count ?>" >


  <input type="hidden"  name="legend[]" id="legend" value="<?php echo $count ?>"/>
            <div class="col"> <div class="form-group">

                <select class="form-control form-control-chosen " id="procedure<?php echo $count ?>" name="procedure[]" onchange="getAmount(<?php echo $count ?>)">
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

                <input type="text" class="form-control shadow" name="description[]" id="description<?php echo $count ?>" placeholder="">
              </div></div>
               <div class="col"> <div class="form-group">

                <!-- <input type="text" class="form-control shadow" name="confirm[]" id="description<?php echo $count ?>" placeholder="" value="IN"> -->
                <!-- <label for="exampleInputPassword1" class="font-weight-bold">Collect Sample</label> -->
                <!-- <input type="text" class="form-control shadow" id="description1" name="confirm[]" placeholder="" value="IN"> -->
                <select class="custom-select custom-select shadow" id="description1" name="confirm[]" >
  <!-- <option selected>Open this select menu</option> -->
  <option selected value="IN">IN</option>
  <option value="OUT">OUT</option>
  <!-- <option value="3">Three</option> -->
</select>
              </div></div>


              <div class="col"> <div class="form-group">

                <input type="number" step="any" class="form-control shadow" name="rate[]" id="amount<?php echo $count ?>" onchange="update_price(1)" readonly placeholder="0">
              </div></div>

              <!-- <div class="col"> <div class="form-group"> -->

                <input type="hidden" step="any" class="form-control shadow" name="quantity[]" id="quantity<?php echo $count ?>" onkeyup ="sale_price(<?php echo $count ?>)" placeholder="0" value="1">
              <!-- </div></div> -->

              <!-- <div class="col"> <div class="form-group"> -->

                <input type="hidden" step="any" class="form-control shadow" name="total[]"  id="sale_total<?php echo $count ?>"  value="" readonly>
              <!-- </div></div> -->

              <div class="col"> <div class="form-group">

                <input type="text" readonly class="form-control shadow" name="time[]" id="time<?php echo $count ?>" placeholder="">
              </div></div>

             <!--  <div class="col"> <div class="form-group">
                <label for="exampleInputPassword1" class="font-weight-bold">Discount</label>
                <input type="number" class="form-control shadow" name="discount" id="exampleInputPassword1" placeholder="0.0">
              </div>
            </div>

              <div class="col"> <div class="form-group">
                <label for="exampleInputPassword1" class="font-weight-bold">Value</label>
                <input type="number" class="form-control shadow" id="exampleInputPassword1" placeholder="value">
              </div></div> -->
            <div class="col"> <div class="form-group">

               <button type="button" class="btn btn-danger shadow" onclick="remove_edu(<?php echo $count ?>)"><i class="fas fa-minus"></i></button></div>

            </div>
            <!-- <div class="col"><i class="fa-solid fa-copy"></i></div> -->

          </div>
          <!-- /row2  --></div>

<?php } 


?>

  





