 <?php
include"includes/header.php";
 ?>

<style>
  ul{
    list-style-type: none;
  }

</style>

<div class="container-fluid">
      <form action="" method="post"  enctype="multipart/form-data"> 
       <!-- page coding  -->
<div class="row">
    <div class="col-md">
        <div class="row pt-4">
            <div class="col "><h4>Add Lab Test Template</h4> </div></div>
            <div class="row pt-4">
                <div class="col-lg">
                    <!-- Test Name -->
                    <div class="row">
                      <div class="col-xl-1"> </div>
                      <div class="col-xl">Test Name </div>
                      <div class="col-xl-8"> 
                          <div class="input-group mb-3 shadow">
                          <input type="text" class="form-control" placeholder="" aria-label="Username" aria-describedby="basic-addon1" name="test_name" required>
                        </div>
                      </div>
                  </div>
                </div>
                <!-- Price -->
                <div class="col-lg">
                  <div class="row">
                    <!-- <div class="col-xl-1"> </div> -->
                    <div class="col-xl">price </div>
                    <div class="col-xl-8"> 
                        <div class="input-group mb-3 shadow">
                        <input type="number" class="form-control" placeholder="0" aria-label="Username" aria-describedby="basic-addon1" name="price" required>
                      </div>
                    </div>
                </div>
                </div>

                <div class="col-lg">
                  <div class="row">
                    <div class="col-xl"> Department </div>
                    <div class="col-xl-8"> 
                      <div class="form-group shadow">
                        <select class="form-control " id="exampleFormControlSelect1" name="dep_id">
                    
                          <?php
                      $query = "SELECT * FROM department order by dep_id asc";
                      $run_check = mysqli_query($connection,$query);
                      while($Data = mysqli_fetch_array($run_check))
                      {
                      $id = $Data['dep_id'];
                      $dep_name  = $Data['dep_name'];
                      ?>
                      <option value="<?php echo $id; ?>"><?php echo $dep_name; ?>
                      </option>
                      <?php } ?>
                        </select>
                      </div>
                    </div>
                </div>
                </div>
            </div> <!--/row1-->
            <div class="row">
              <!-- Template Type -->
                <div class="col-lg">
                  <div class="row">
                    <div class="col-xl-1"> </div>
                    <div class="col-xl"> Template Type </div>
                    <div class="col-xl-8"> 
                      <div class="form-group shadow">
                       <select id="cboCountry" class="text-capitalize form-control" name="temp_id">

                        <option selected value="1">normal range format</option>
                        <option value="2">Normal High Low Range Format</option>
                         <option value="3">Text Field Results Format</option>


                          <option value="4">Positive/Negative Results Format</option>
                           <option value="5">Result Only Format</option>
                           <option value="6">Normal Range With Calculated Inputs Format</option>
                           <option value="7">Normal High Low Range With Calculated Inputs Format</option>
                    </select>
                      </div>
                    </div>
                 </div>
                </div>
                <!-- Simple Type -->
                <div class="col-lg">
                  <div class="row">
                    <!-- <div class="col-xl-1"> </div> -->
                    <div class="col-xl"> Simple Type </div>
                    <div class="col-xl-8"> 
                      <div class="form-group shadow">
                        <select class="form-control " id="exampleFormControlSelect1" name="samp_id">
                         
                          <?php
                      $query = "SELECT * FROM sample_type order by samp_id asc";
                      $run_check = mysqli_query($connection,$query);
                      while($Data = mysqli_fetch_array($run_check))
                      {
                      $id = $Data['samp_id'];
                      $samp_name  = $Data['samp_name'];
                      ?>
                      <option value="<?php echo $id; ?>"><?php echo $samp_name; ?>
                      </option>
                      <?php } ?>
                        </select>
                      </div>
                    </div>
                </div>
                </div>
                <!-- Report Collection Period  -->
                <div class="col-lg">
                  <div class="row">
                    <div class="col-xl"> Report Collection Period </div>
                    <div class="col-xl-8"> 
                      <div class="form-group shadow">
                        <select class="form-control " id="exampleFormControlSelect1" name="rep_time_period" required>
                          <option selected disabled>choose time period </option>
                          <option value="3600">1 hour</option>
                          <option value="7200">2 hours</option>
                          <option value="10800">3 hours</option>
                          <option value="21600">6 hours</option>
                          <option value="43200">12 hours</option>
                          <option value="86400">One day</option>
                          <option value="172800">Two days</option>
                          <option value="259200">Three days</option>
                          <option value="345600">Four days</option>
                          <option value="432000">Five days</option>
                          <option value="518400">Six days</option>
                          <option value="604800">Seven days</option>
                          <option value="691200">Eight days</option>
                          <option value="777600">Nine days</option>
                          <option value="864000">Ten days</option>

                          
                        </select>
                      </div>
                    </div>
                </div>
                </div>
            </div>  <!-- /row2 -->
            <div class="row">
              <!-- Laboratory -->
                <div class="col-lg">
                  <div class="row">
                    <div class="col-xl-1"> </div>
                    <div class="col-xl"> Laboratory </div>
                    <div class="col-xl-8"> 
                      <div class="form-group shadow">
                        <select class="form-control " id="exampleFormControlSelect1" name="lab">
                          <option selected value="1">not specified </option>
                          
                        </select>
                      </div>
                    </div>
                 </div>
                </div>
                <!-- Share -->
                <!-- <div class="col-lg"> -->

                  <!-- <div class="row">
                    <div class="col-xl-1"> </div>
                    <div class="col-md"> Share </div>
                    <div class="col-md-4"> 
                      <div class="input-group mb-3 shadow">
                        <input type="number" class="form-control" placeholder="0" aria-label="Username" aria-describedby="basic-addon1">
                      </div>
                    </div>
                    <div class="col-md-4"> 
                      <div class="form-group shadow">
                        <select class="form-control " id="exampleFormControlSelect1">
                          <option selected > %</option>
                          <option>value</option>
                        </select>
                      </div>
                    </div>

                 </div> -->
                <!-- </div> -->
                <!-- Sample Quantity -->
                <div class="col-lg">
                  <div class="row">
                    <div class="col-xl">Sample Quantity </div>
                    <div class="col-xl-8"> 
                        <div class="input-group mb-3 shadow">
                        <input type="text" class="form-control" placeholder="" aria-label="Username" aria-describedby="basic-addon1" name="sample_quantity">
                                        </div>
                    </div>
                </div>
                </div>
                <div class="col-lg">
                  <div class="row">
                    <!-- <div class="col-xl-1"> </div> -->
                    <div class="col-xl">Code </div>
                    <div class="col-xl-8"> 
                        <div class="input-group mb-3 shadow">
                        <input type="text" class="form-control" placeholder="" aria-label="Username" aria-describedby="basic-addon1" name="code">
                      </div>
                    </div>
                </div>
                </div>
            </div>
            <!-- row3 -->
            <div class="row">
                <!-- <div class="col-md">
                  <div class="row">
                    <div class="col-xl-1"> </div>
                    <div class="col-xl">Code </div>
                    <div class="col-xl-8"> 
                        <div class="input-group mb-3 shadow">
                        <input type="text" class="form-control" placeholder="" aria-label="Username" aria-describedby="basic-addon1">
                      </div>
                    </div>
                </div>
                </div> -->
                <div class="col-md"></div>
                <div class="col-md"></div>
            </div>
            <!-- row4 -->
           




<div class="row py-5 pl-5"  id="normal1" >
  <input type="hidden" name="row[]" value="1">
  <div class="col-1">
    <label class="form-check-label font-weight-bold mb-3">Test</label>
      <input type="text" class="form-control shadow" id="test1" name="test1[]" placeholder="test" >
    </div>
    <div class="col-1">
    <label class="form-check-label font-weight-bold mb-3">Results</label>
      <input type="text" class="form-control shadow" id="result1" readonly name="results1[]" placeholder="results">
    </div>
     <div class="col-1">
    <label class="form-check-label font-weight-bold mb-3">Unit</label>
      <input type="text" class="form-control shadow" id="unit1" name="unit1[]" placeholder="unit">
    </div>
     <div class="col-5">
    <label class="form-check-label font-weight-bold mb-3">Normal range</label>
      <textarea  class="form-control shadow" id="normal_range1" name="normal_range1[]" placeholder="normal range"></textarea>
        <script>
                        CKEDITOR.replace( 'normal_range1[]' );
                </script>
    </div>
     <div class="col-1">
    <label class="form-check-label font-weight-bold mb-3">Sub heading</label>

      <input type="text" class="form-control shadow" id="sub_heading1" name="sub_heading1[]" placeholder="sub heading">
    </div>
    <div class="col-md-1">  
<label class="form-check-label font-weight-bold mb-3">New row</label><br>
     <button type="button" class="btn btn-dark" onclick="orderRow()"><i class="fa fa-plus"></i></button>
     </div>
  </div>
<!-- ----------------------------------------------------------------------------------------------- -->


<div class="row py-5 pl-5"  id="low1" style="display:none;"/>
<input type="hidden" name="row12[]" value="1">
    <div class="col-1">
    <label class="form-check-label font-weight-bold mb-3">Test</label>

      <input type="text" class="form-control shadow" id="test1" name="test2[]" placeholder="test" >
    </div>
    <div class="col-1">
    <label class="form-check-label font-weight-bold mb-3">Results</label>

      <input type="text" class="form-control shadow" id="result1" readonly name="results2[]" placeholder="results">
    </div>
     <div class="col-1">
    <label class="form-check-label font-weight-bold mb-3">Unit</label>

      <input type="text" class="form-control shadow" id="unit1" name="unit2[]" placeholder="unit">
    </div>
     <div class="col-1">
    <label class="form-check-label font-weight-bold mb-3">Low range</label>

      <input type="text" class="form-control shadow" id="low_r1" name="low_range2[]" placeholder="low range">
    </div>
    <div class="col-1">
    <label class="form-check-label font-weight-bold mb-3">High range</label>

      <input type="text" class="form-control shadow" id="high1" name="high_range2[]" placeholder="high range">
    </div>
    <div class="col-1">
    <label class="form-check-label font-weight-bold mb-3">Other value</label>

      <input type="text" class="form-control shadow" id="other1" name="other_value2[]" placeholder="other value">
    </div>
     <div class="col-1">
    <label class="form-check-label font-weight-bold mb-3">Sub heading</label>

      <input type="text" class="form-control shadow" id="sub1" name="sub_heading2[]" placeholder="sub heading">
    </div>
    <div class="col-md-1">                   
     <button type="button" class="btn btn-dark" onclick="orderRow1()"><i class="fa fa-plus"></i></button>
     </div>
  </div>


<!-- ----------------------------------------------------------------------------------------------- -->

<div class="row py-5 pl-5"  id="txtfield" style="display:none;"/>
<input type="hidden" name="row22[]" value="1">
    <div class="col-4">
      <textarea name="txtfield3" rows="4" class="form-control shadow"></textarea> 
    </div>
    
  </div>


<!-- ----------------------------------------------------------------------------------------------- -->


<div class="row py-5 pl-5"  id="pos_neg1" style="display:none;"/>
<input type="hidden" name="row32[]" value="1">
    <div class="col-1">
      <label class="form-check-label font-weight-bold mb-3">Test</label>
      <input type="text" class="form-control shadow" id="test1" name="test4[]" placeholder="test" >
    </div>
    <div class="col-1">
      <label class="form-check-label font-weight-bold mb-3">Results</label>
      <input type="text" class="form-control shadow" id="result1" readonly name="results4[]" placeholder="results">
    </div>
     <div class="col-1">
        <label class="form-check-label font-weight-bold mb-3">Sub heading</label>
      <input type="text" class="form-control shadow" id="sub1" name="sub_heading4[]" placeholder="sub heading">
    </div>
    <div class="col-md-1">                   
     <button type="button" class="btn btn-dark" onclick="orderRow2()"><i class="fa fa-plus"></i></button>
     </div>
  </div>

  <!-- ----------------------------------------------------------------------------------------------- -->


<div class="row py-5 pl-5"  id="result_only1" style="display:none;"/>
<input type="hidden" name="row42[]" value="1">
    <div class="col-1">
    <label class="form-check-label font-weight-bold mb-3">Test</label>

      <input type="text" class="form-control shadow" id="test1" name="test5[]" placeholder="test" >
    </div>
    <div class="col-1">
    <label class="form-check-label font-weight-bold mb-3">Results</label>

      <input type="text" class="form-control shadow" id="result1" readonly name="results5[]" placeholder="results">
    </div>
     <div class="col-2">
    <label class="form-check-label font-weight-bold mb-3">Reference Range</label>

      <input type="text" class="form-control shadow" id="sub1" name="sub_heading5[]" placeholder="sub heading">
    </div>
    <div class="col-md-1">                   
     <button type="button" class="btn btn-dark" onclick="orderRow3()"><i class="fa fa-plus"></i></button>
     </div>
  </div>


<!-- ----------------------------------------------------------------------------------/ -->
<div class="row py-5 pl-5"  id="normal_cal1" style="display:none;"/>
<input type="hidden" name="row52[]" value="1">
    <div class="col-1">
    <label class="form-check-label font-weight-bold mb-3">Test</label>

      <input type="text" class="form-control shadow" id="test1" name="test6[]" placeholder="test" >
    </div>
    <div class="col-1">
    <label class="form-check-label font-weight-bold mb-3">Type</label>

      <input type="text" class="form-control shadow" id="type1"  name="type6[]" placeholder="type">
    </div>
    <div class="col-1">
    <label class="form-check-label font-weight-bold mb-3">Results</label>

      <input type="text" class="form-control shadow" id="result1" readonly name="results6[]" placeholder="results">
    </div>
     <div class="col-1">
    <label class="form-check-label font-weight-bold mb-3">Unit</label>

      <input type="text" class="form-control shadow" id="unit1" name="unit6[]" placeholder="unit">
    </div>
     <div class="col-1">
    <label class="form-check-label font-weight-bold mb-3">Value</label>

      <input type="text" class="form-control shadow" id="normal1" name="normal_range6[]" placeholder="Value">
    </div>
     <div class="col">
    <label class="form-check-label font-weight-bold mb-3">Reference Range</label>

      <textarea  class="form-control shadow" id="sub1" name="sub_heading6[]" placeholder="Reference Range"> </textarea>
       <script>
                        CKEDITOR.replace( 'sub_heading6[]' );
                </script>
      
    </div>
    <div class="col-md-1">                   
     <button type="button" class="btn btn-dark" onclick="orderRow4()"><i class="fa fa-plus"></i></button>
     </div>
  </div>

<!-- ----------------------------------------------------------------------------------------------- -->


<div class="row py-5 pl-5"  id="low_cal1" style="display:none;"/>
<input type="hidden" name="row62[]" value="1">
    <div class="col-1">
    <label class="form-check-label font-weight-bold mb-3">Test</label>

      <input type="text" class="form-control shadow" id="test1" name="test7[]" placeholder="test" >
    </div>
    <div class="col-1">
    <label class="form-check-label font-weight-bold mb-3">Type</label>

      <input type="text" class="form-control shadow" id="type1"  name="type7[]" placeholder="type">
    </div>
    <div class="col-1">
    <label class="form-check-label font-weight-bold mb-3">Results</label>

      <input type="text" class="form-control shadow" id="result1" readonly name="results7[]" placeholder="results">
    </div>
     <div class="col-1">
    <label class="form-check-label font-weight-bold mb-3">Unit</label>
      
      <input type="text" class="form-control shadow" id="unit1" name="unit7[]" placeholder="unit">
    </div>
     <div class="col-1">
    <label class="form-check-label font-weight-bold mb-3">Low range</label>

      <input type="text" class="form-control shadow" id="low_r1" name="low_range7[]" placeholder="low range">
    </div>
    <div class="col-1">
    <label class="form-check-label font-weight-bold mb-3">High range</label>

      <input type="text" class="form-control shadow" id="high1" name="high_range7[]" placeholder="high range">
    </div>
    <div class="col-1">
    <label class="form-check-label font-weight-bold mb-3">Other value</label>

      <input type="text" class="form-control shadow" id="other1" name="other_value7[]" placeholder="other value">
    </div>
     <div class="col">
    <label class="form-check-label font-weight-bold mb-3">Reference Range</label>

 <textarea  class="form-control shadow" id="sub1" name="sub_heading7[]" placeholder="Reference Range"></textarea>
      <script>
                        CKEDITOR.replace( 'sub_heading7[]' );
                </script>

      <!--<textarea  class="form-control shadow" id="sub1" name="sub_heading7[]" placeholder="sub heading"></textarea>-->
    </div>
    <div class="col-md-1">                   
     <button type="button" class="btn btn-dark" onclick="orderRow5()"><i class="fa fa-plus"></i></button>
     </div>
  </div>












           <!-- buttun  -->
          
            
            <div class="row pt-3">
              <!-- Template Type -->
                <div class="col-lg pl-md-5">
                  <div class="row">
                    
                    <div class="col-xl-8"> 
                    <div class="form-group">
    <label for="exampleFormControlTextarea1">Instructions</label>
    <textarea class="form-control" id="exampleFormControlTextarea1" rows="4" name="interpretation"></textarea>
     <script>
                        CKEDITOR.replace( 'interpretation' );
                </script>
  </div>
                    </div>
                    
                 </div>
                </div>
               
            </div>  <!-- /row2 -->
            <div class="row">
              <div class="col pl-md-5">
           
  <div class="form-group">
    <!-- <label for="exampleFormControlFile1">Example file input</label> -->
    <input type="file" class="form-control-file" id="exampleFormControlFile1" name="image">
  </div>

              </div>
            </div>
            <div class="row">
              <!-- <div class="col pl-md-5">
              <button class="btn navbarcolor text-white "> ADD PICTURE</button> 
              </div> -->
            </div>
            <div class="row">
              <div class="col patientcent">
              <button class="btn navbarcolor bg-info text-white mb-5" name="saveData2"> SUBMIT</button> 
              </div>
              <div class="col-md-2"></div>
            </div>
           
           

    

</div>
</div>


     <!-- /page coding  -->
     </form> </div> 




     <?php
          if (isset($_POST['saveData2'])) {
          $test_name =  $_POST['test_name'];
          $price = $_POST['price'];
          $dep_id   = $_POST['dep_id'];
          $temp_id   = $_POST['temp_id'];
          $samp_id   = $_POST['samp_id'];
          $rep_time_period = $_POST['rep_time_period'];
          $lab = $_POST['lab'];
          $sample_quantity = $_POST['sample_quantity'];
          $code = $_POST['code'];
          $interpretation = $_POST['interpretation'];
            $profImage1 = $_FILES['image']['name'];
        $temp_profImage  = $_FILES['image']['tmp_name'];
        $pathImg1U    = "../images/patient/" . $profImage1;
        move_uploaded_file($temp_profImage, $pathImg1U);


        

          
         
        $insert11 = "INSERT INTO `test`(`test_name`, `price`, `dep_id`, `temp_id`, `samp_id`, `rep_time_period`, `lab`, `sample_quantity`, `code`, `interpretation`, `image`) 

          VALUES ('$test_name','$price','$dep_id','$temp_id','$samp_id','$rep_time_period','$lab','$sample_quantity','$code','$interpretation','$profImage1')";
          $run11 = mysqli_query($connection,$insert11);
          $test_id = mysqli_insert_id($connection);





          if ($temp_id == 7) {

              $count5 = COUNT($_POST['row62']);
      for ($a = 0; $a < $count5; $a++) {



            $test7 = $_POST['test7'][$a];
          $type7 = $_POST['type7'][$a];
          $unit7 = $_POST['unit7'][$a];
         
          $low_range7 = $_POST['low_range7'][$a];
          $high_range7 = $_POST['high_range7'][$a];
          
          $other_value7 = $_POST['other_value7'][$a];
          
          $sub_heading7 = $_POST['sub_heading7'][$a];
           
         $insert34 = "INSERT INTO `temp_range`(`test_id`, `temp_id`, `test`, `type`, `results`, `unit`, `normal_range`, `low_range`, `high_range`, `text_field`, `other_value`, `sub_heading`)

            VALUES ('$test_id','$temp_id','$test7','$type7','0','$unit7','0','$low_range7','$high_range7','0','$other_value7','$sub_heading7')";
          $run34 = mysqli_query($connection,$insert34);

          } }


           



          elseif ($temp_id == 2) {

              $count1 = COUNT($_POST['row12']);
      for ($j = 0; $j < $count1; $j++) {


            $test2 = $_POST['test2'][$j];
          $unit2 = $_POST['unit2'][$j];
          $low_range2 = $_POST['low_range2'][$j];
          $high_range2 = $_POST['high_range2'][$j];
          $other_value2 = $_POST['other_value2'][$j];
          $sub_heading2 = $_POST['sub_heading2'][$j];
           
         $insert45 = "INSERT INTO `temp_range`(`test_id`, `temp_id`, `test`, `type`, `results`, `unit`, `normal_range`, `low_range`, `high_range`, `text_field`, `other_value`, `sub_heading`)

            VALUES ('$test_id','$temp_id','$test2','0','0','$unit2','0','$low_range2','$high_range2','0','$other_value2','$sub_heading2')";
          $run45 = mysqli_query($connection,$insert45);

          } }

           elseif ($temp_id == 3) {

            $txtfield3 = $_POST['txtfield3'];
          
         $insert70 = "INSERT INTO `temp_range`(`test_id`, `temp_id`, `test`, `type`, `results`, `unit`, `normal_range`, `low_range`, `high_range`, `text_field`, `other_value`, `sub_heading`)

            VALUES ('$test_id','$temp_id','0','0','0','0','0','0','0','$txtfield3','0','0')";
          $run70 = mysqli_query($connection,$insert70);

          } 


           elseif ($temp_id == 4) {

              $count2 = COUNT($_POST['row32']);
      for ($x = 0; $x < $count2; $x++) {


            $test4 = $_POST['test4'][$x];
          $sub_heading4 = $_POST['sub_heading4'][$x];
           
         $insert68 = "INSERT INTO `temp_range`(`test_id`, `temp_id`, `test`, `type`, `results`, `unit`, `normal_range`, `low_range`, `high_range`, `text_field`, `other_value`, `sub_heading`)

            VALUES ('$test_id','$temp_id','$test4','0','0','0','0','0','0','0','0','$sub_heading4')";
          $run68 = mysqli_query($connection,$insert68);

          } }


           elseif ($temp_id == 5) {

             $count3 = COUNT($_POST['row42']);
      for ($y = 0; $y < $count3; $y++) {


            $test5 = $_POST['test5'][$y];
          $sub_heading5 = $_POST['sub_heading5'][$y];
           
         $insert33 = "INSERT INTO `temp_range`( `test_id`,`temp_id`, `test`, `type`, `results`, `unit`, `normal_range`, `low_range`, `high_range`, `text_field`, `other_value`, `sub_heading`)

            VALUES ('$test_id','$temp_id','$test5','0','0','0','0','0','0','0','0','$sub_heading5')";
          $run33 = mysqli_query($connection,$insert33);

          }  }


         
        

          elseif ($temp_id == 6) {

             $count4 = COUNT($_POST['row52']);
      for ($z = 0; $z < $count4; $z++) {



             $test6 = $_POST['test6'][$z];
             $type6 = $_POST['type6'][$z];
          $unit6 = $_POST['unit6'][$z];
          $normal_range6 = $_POST['normal_range6'][$z];
          $sub_heading6 = $_POST['sub_heading6'][$z];
           
         $insert55 = "INSERT INTO `temp_range`(`test_id`, `temp_id`, `test`, `type`, `results`, `unit`, `normal_range`, `low_range`, `high_range`, `text_field`, `other_value`, `sub_heading`)

            VALUES ('$test_id','$temp_id','$test6','$type6','0','$unit6','$normal_range6','0','0','0','0','$sub_heading6')";
          $run55 = mysqli_query($connection,$insert55);

          } }



else
{
$count = COUNT($_POST['row']);
for ($i = 0; $i < $count; $i++) {
$test1 = $_POST['test1'][$i];
$unit1 = $_POST['unit1'][$i];
$normal_range1 = $_POST['normal_range1'][$i];
$sub_heading1 = $_POST['sub_heading1'][$i];
$insert22 = "INSERT INTO `temp_range`( `test_id`, `temp_id`, `test`, `type`, `results`, `unit`, `normal_range`, `low_range`, `high_range`, `text_field`, `other_value`, `sub_heading`)
VALUES ('$test_id','$temp_id','$test1','0','0','$unit1','$normal_range1','0','0','0','0','$sub_heading1')";
$run22 = mysqli_query($connection,$insert22);
} }


          
          
          if($run11) {
            echo "<!DOCTYPE html>
            <html>
              <body>
                <script>
                Swal.fire(
                'Added!',
                'Test has been successfully added!',
                'success'
                ).then((result) => {
                if (result.isConfirmed) {
                  window.location.href = 'lab-templates.php';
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
                'Test Not Add, Some error occure',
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


 <!-- VALUES ('$temp_id','$test','$type','0','$unit','$normal_range','$low_range','$high_range','$text_field','$other_value','$sub_heading')"; -->





<?php
include"includes/footer.php";
 ?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script>

$("#cboCountry").change(function() {

if ( $(this).val() == "2") {
$("#low1").show();
$("#normal1").hide();
$("#txtfield").hide();
$("#pos_neg1").hide();
$("#result_only1").hide();
$("#normal_cal1").hide();
$("#low_cal1").hide();

}

else if ( $(this).val() == "3"){

$("#txtfield").show();
$("#low1").hide();
$("#normal1").hide();
$("#pos_neg1").hide();
$("#result_only1").hide();
$("#normal_cal1").hide();
$("#low_cal1").hide();
}
else if ( $(this).val() == "4"){

$("#txtfield").hide();
$("#low1").hide();
$("#normal1").hide();
$("#pos_neg1").show();
$("#result_only1").hide();
$("#normal_cal1").hide();
$("#low_cal1").hide();
}
else if ( $(this).val() == "5"){

$("#txtfield").hide();
$("#low1").hide();
$("#normal1").hide();
$("#pos_neg1").hide();
$("#result_only1").show();
$("#normal_cal1").hide();
$("#low_cal1").hide();
}
else if ( $(this).val() == "6"){

$("#txtfield").hide();
$("#low1").hide();
$("#normal1").hide();
$("#pos_neg1").hide();
$("#result_only1").hide();
$("#normal_cal1").show();
$("#low_cal1").hide();
}
else if ( $(this).val() == "7"){

$("#txtfield").hide();
$("#low1").hide();
$("#normal1").hide();
$("#pos_neg1").hide();
$("#result_only1").hide();
$("#normal_cal1").hide();
$("#low_cal1").show();
}
else{

$("#normal1").show();
$("#low1").hide();
$("#txtfield").hide();
$("#pos_neg1").hide();
$("#result_only1").hide();
$("#normal_cal1").hide();
$("#low_cal1").hide();
}
});
</script>


<script type="text/javascript">
let reorderid = 1;
function orderRow() {
reorderid++;
$.ajax({
url: 'normal_append.php',
method: 'POST',
data: {
count: reorderid
},
success(data) {
$('#normal1').append(data);
$('.select2').select2({
theme: 'bootstrap4'
});
}
});
}
function remove_edu(id) {
let div = '#normal' + id;
$(div).remove();
calculate_grand_total();
finaly_Discounts();
}
</script>
<!-- ----------------------------------------------------------------------------------------------------- -->

<script type="text/javascript">
let reorderid1 = 1;
function orderRow1() {
reorderid1++;
$.ajax({
url: 'low_append.php',
method: 'POST',
data: {
count1: reorderid1
},
success(data) {
$('#low1').append(data);
$('.select2').select2({
theme: 'bootstrap4'
});
}
});
}
function remove_edu1(id) {
let div = '#low' + id;
$(div).remove();
calculate_grand_total();
finaly_Discounts();
}
</script>
<!-- ----------------------------------------------------------------------------------------------------- -->

<script type="text/javascript">
let reorderid2 = 1;
function orderRow2() {
reorderid2++;
$.ajax({
url: 'pos_append.php',
method: 'POST',
data: {
count2: reorderid2
},
success(data) {
$('#pos_neg1').append(data);
$('.select2').select2({
theme: 'bootstrap4'
});
}
});
}
function remove_edu2(id) {
let div = '#pos_neg' + id;
$(div).remove();
calculate_grand_total();
finaly_Discounts();
}
</script>
<!-- ----------------------------------------------------------------------------------------------------- -->

<script type="text/javascript">
let reorderid3 = 1;
function orderRow3() {
reorderid3++;
$.ajax({
url: 'resultonly_append.php',
method: 'POST',
data: {
count3: reorderid3
},
success(data) {
$('#result_only1').append(data);
$('.select2').select2({
theme: 'bootstrap4'
});
}
});
}
function remove_edu3(id) {
let div = '#result_only' + id;
$(div).remove();
calculate_grand_total();
finaly_Discounts();
}
</script>
<!-- ----------------------------------------------------------------------------------------------------- -->

<script type="text/javascript">
let reorderid4 = 1;
function orderRow4() {
reorderid4++;
$.ajax({
url: 'normal_cal_append.php',
method: 'POST',
data: {
count4: reorderid4
},
success(data) {
$('#normal_cal1').append(data);
$('.select2').select2({
theme: 'bootstrap4'
});
}
});
}
function remove_edu4(id) {
let div = '#normal_cal' + id;
$(div).remove();
calculate_grand_total();
finaly_Discounts();
}
</script>
<!-- ----------------------------------------------------------------------------------------------------- -->

<script type="text/javascript">
let reorderid5 = 1;
function orderRow5() {
reorderid5++;
$.ajax({
url: 'low_cal_append.php',
method: 'POST',
data: {
count5: reorderid5
},
success(data) {
$('#low_cal1').append(data);
$('.select2').select2({
theme: 'bootstrap4'
});
}
});
}
function remove_edu5(id) {
let div = '#low_cal' + id;
$(div).remove();
calculate_grand_total();
finaly_Discounts();
}
</script>

</body>
</html>
