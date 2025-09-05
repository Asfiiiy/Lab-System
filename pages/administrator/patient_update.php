 <?php
include('includes/connection.php');
if(isset($_POST['saller_id'])) {
  $saller_id = $_POST['saller_id'];
  $query2 = "SELECT * FROM `customer` WHERE  id = '$saller_id'";
  $result2 = mysqli_query($connection,$query2);
  $rowData2 = mysqli_fetch_array($result2);
  $name = $rowData2['name'];
  $nic = $rowData2['nic'];
  $mobile = $rowData2['mobile'];
  $mrno = $rowData2['id'];
  $year = $rowData2['year'];
  $month = $rowData2['month'];
  $day = $rowData2['day'];
  $relation = $rowData2['relation'];
  $gender = $rowData2['sex'];
 
}

?>

<div class="modal-body">
   
    <form enctype="multipart/form-data" method="post" action="update_cus.php" class=" font-weight-bold text-uppercase">
      <input type="hidden" name="saller_id" value="<?php echo $saller_id ?>">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title text-center">Update Patient</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
        <div class="modal-body p-5">
            <!-- input1 -->
            <div class="row hidden ">
                <div class="col-3 ">
                  <label for="inputPassword6" hidden class="col-form-label">MR#</label>
                </div>
                <div class="col-9">
                  <input type="text" id="inputPassword6" hidden  value="<?php echo $customer_ID; ?>" name="mr_no" class="form-control" aria-describedby="passwordHelpInline" readonly>
                </div>
              </div>
              <!-- input2 -->
              <div class="row  ">
                <div class="col-3">
                  <label for="inputPassword6" class="col-form-label">Name</label>
                </div>
                <div class="col-9">
                  <input type="text" id="inputPassword6"   name="name" class="form-control "  autofocus  title="Character only" required value="<?php echo $name ?>">
                </div>
              </div>
              <!-- input2 -->
              <!-- input3 -->
              <div class="row  pt-3">
                <div class="col-3">
                  <label for="inputPassword6" class="col-form-label">NIC#</label>
                </div>
                <div class="col-9">
                  <input  id="inputPassword6" name="nic" class="form-control"  type="tel"  title=" Please Enter Correct Format" value="<?php echo $nic ?>">
                  <small class="text-danger">17301-1111111-3</small>
                </div>
              </div>
              <!-- input3 -->
              <!-- phone -->
              <div class="row  pt-3">
                <div class="col-3">
                  <label for="inputPassword6" class="col-form-label">Phone</label>
                </div>
                <div class="col-5">
              

                <input type="text" class="form-control" name="phone" min="11" max="11"  title=" Please Enter Correct Format" required placeholder="Enter Number" value="<?php echo $mobile ?>">
                  <small class="text-danger">03331111111</small>
              
          
            </div>
            <div class="col">
                <div class="form-group">
                 
                   <input type="text" class="form-control" name="relation" id="sel1" placeholder="Reference" value="<?php echo $relation ?>">
            </div>
            </div>
              <!-- phone -->

        </div>
        <!-- radio -->
        <div class="row pt-3 font-weight-normal text-capitalize">
          <div class="col-3 font-weight-bold ">Gender</div>
          <div class="col">
            <div class="form-check">
              <input class="form-check-input" type="radio" name="gender" id="Male" value="male" <?php if ($gender == 'male') echo 'checked="checked"'; ?>>
              <label class="form-check-label" for="Male">
               Male
              </label>
            </div>
          </div>
          <!-- female -->
          <div class="col">
            <div class="form-check">
              <input class="form-check-input" type="radio" value="female" <?php if ($gender == 'female') echo 'checked="checked"'; ?>  name="gender" id="female">
              <label class="form-check-label" for="female">
               Female
              </label>
            </div>
          </div>
          <!-- /female -->

             <!-- other -->
             <div class="col">
              <div class="form-check">
                 <input class="form-check-input" type="radio" value="other" <?php if ($gender == 'other') echo 'checked="checked"'; ?> name="gender" id="other">
              <label class="form-check-label" for="other">
               Other
              </label>
              </div>
            </div>
            <!-- /other -->
        </div>

         <!-- other -->
        
        <!-- /other -->
        <!-- /radio -->
        <!-- age  -->
        <div class="row pt-3">
          <div class="col-3">Age</div>
          <div class="col"> 
            <input type="tel"  id="inputPassword6" placeholder="Year" name="year" class="form-control"  pattern="[1-9]+" required value="<?php echo $year ?>">
      </div>
      <div class="col"> 
        <input type="tel" pattern="[1-9]+" id="inputPassword6" value="<?php echo $month ?>" placeholder="Month" name="month" class="form-control" >
  </div>
  <div class="col"> 
    <input type="tel" pattern="[1-9]+" id="inputPassword6" value="<?php echo $day ?>" placeholder="Day" name="day" class="form-control" >
</div>
          </div><!-- /age  -->

          <!-- add images -->
       <!--  <div class="row pt-3">
          <div class="col-3">Add Photo</div>
          <div class="col"><button class="btnss">Take photo</button></div>
          <div class="col-5"><div class="input-group mb-3">
            <div class="input-group-prepend">
            </div>
            <div class="custom-file">
              <input type="file" class="custom-file-input" name="image" id="inputGroupFile01" aria-describedby="inputGroupFileAddon01">
              <label class="custom-file-label"  for="inputGroupFile01">Choose file</label>
            </div>
          </div></div>
        </div>
          /add images
        </div> -->
        
        
        <!-- Modal footer -->

        <div class="modal-footer mt-3">
          <button type="submit" name="update" class="btn btn-info mt-2" >Update Patient</button>
        </div>
</form>  
   



   </div>    
<!-- phpupdate -->

<!-- phpupdate -->





