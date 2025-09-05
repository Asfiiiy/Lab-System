<?php
include"includes/header.php";

$test_id =$_GET['test_id'];

                       $query11 = "SELECT * FROM test as t left join department as d on d.dep_id = t.dep_id left join sample_type as st on st.samp_id = t.samp_id where t.test_id =$test_id ";
                      $run_check1 = mysqli_query($connection,$query11);
                     $Data1 = mysqli_fetch_array($run_check1);
                      @$test_name = $Data1['test_name'];
                      $temp_id=$Data1['temp_id'];
                      @$depid = $Data1['dep_id'];
                      @$dep_name1 = $Data1['dep_name'];
                      @$samp_id = $Data1['samp_id'];
                      @$samp_name = $Data1['samp_name'];
                      @$price = $Data1['price'];
                      @$code = $Data1['code'];
                      @$lab = $Data1['lab'];
                      @$sample_quantity = $Data1['sample_quantity'];
                      @$rep_time_period = $Data1['rep_time_period'];
                      $alert= "";

?>



<div class="card p-4 m-5 shadow">
    <form method='post' action=''><?php echo $alert; ?>
    <h3 class="mt-3 text-center mb-5">Update Test Template</h3>
<div class="container-fluid font-weight-bold row mt-5">
 <div class="col-md-3">
                <label for="">Test Name</label>
                 <input type="text" class="form-control" placeholder="" aria-label="Username" aria-describedby="basic-addon1" name="test_name"  value="<?php echo $test_name ?>">
            </div>
            <div class="col-md-3">
                <label for="">Price</label>
                 <input type="number" class="form-control"  aria-label="Username" aria-describedby="basic-addon1" name="price" value="<?php echo $price ?>">
            </div>
            <div class="col-md-3">
                <label for="">Department</label>
                 <select class="form-control " id="exampleFormControlSelect1" name="dep_id">
                    

                     <option value="<?php echo $depid; ?>"><?php echo $dep_name1; ?></option>
                          <?php

                      $query = "SELECT * FROM department order by dep_id asc";
                      $run_check = mysqli_query($connection,$query);
                      while($Data = mysqli_fetch_array($run_check))
                      {
                      $id2 = $Data['dep_id'];
                      $dep_name  = $Data['dep_name'];
                      ?>
                      <option value="<?php echo $id2; ?>"><?php echo $dep_name; ?>
                      </option>
                      <?php } ?>
                        </select>
            </div>
            <div class="col-md-3">
                <label for="">Simple Type</label>
                  <select class="form-control " id="exampleFormControlSelect1" name="samp_id">
                    <option value="<?php echo $samp_id; ?>"><?php echo $samp_name; ?></option>
                         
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
        <div class="container-fluid font-weight-bold row mt-5">
            <div class="col-md-3">
                <label for="">Report Collection Period</label>
                 <select class="form-control " id="exampleFormControlSelect1" name="rep_time_period" >
                          <option value="<?php echo $rep_time_period; ?>"><?php echo $rep_time_period; ?></option>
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
            <div class="col-md-3">
                <label for="">Laboratory</label>
                  <select class="form-control " id="exampleFormControlSelect1" name="lab" value="<?php echo $lab ?>">
                          <option selected value="1">not specified </option>
                        </select>
            </div>
            <div class="col-md-3">
                <label for="">Sample Quantity</label>
                 <input type="text" class="form-control" placeholder="" aria-label="Username" aria-describedby="basic-addon1" name="sample_quantity" value="<?php echo $sample_quantity ?>">
            </div>
            <div class="col-md-3">
                <label for="">Code</label>
                 <input type="text" class="form-control" placeholder="" aria-label="Username" aria-describedby="basic-addon1" name="code" value="<?php echo $code ?>">
            </div>

        </div>
  <div class="container-fluid">
       
       <div class="row">
        <div class='m-auto'>
                <p class="text-danger mt-5">* Check Row Before Update</p>

                <table class="table table-bordered ">
                    <?php $q1 = "SELECT * FROM `temp_range` as tm  WHERE tm.test_id = '$test_id' ";
                                    $runData3 = mysqli_query($connection, $q1);
                                    $rowData3 = mysqli_fetch_array($runData3);
                                    $temp_id1 = $rowData3['temp_id'];

                                    if ($temp_id1 == 1) {
                                        ?>
                                        <tr class=" tblheadbgclr" style="background-color:#e6e6e6 ;">
                                            <th><input type='checkbox' id='checkAll' > Check</th>
                                            <th>TEST</th>
                                            
                                            <th>UNIT</th>
                                            <th>NORMAL RANGE</th>
                                            <th>SUB HEADING</th>
                                            <th>Interpretation</th>
                                        </tr>
                                    <?php } elseif ($temp_id1 == 2) { ?>

                                        <tr class=" tblheadbgclr text-uppercase" style="background-color:#e6e6e6 ;">
                                            <th><input type='checkbox' id='checkAll' > Check</th>
                                            <th>TEST</th>
                                            
                                            <th>UNIT</th>
                                            <th>Low RANGE</th>
                                            <th>High RANGE</th>
                                            <th>other value</th>
                                            <th>SUB HEADING</th>
                                            <th>Interpretation</th>
                                        </tr>
                                    <?php } elseif ($temp_id1 == 3) { ?>

                                        <tr class=" tblheadbgclr text-uppercase" style="background-color:#e6e6e6 ;">
                                            <th><input type='checkbox' id='checkAll' > Check</th>
                                            <th>Results</th>
                                             <th>Interpretation</th>

                                        </tr>
                                    <?php } elseif ($temp_id1 == 4) { ?>

                                        <tr class=" tblheadbgclr text-uppercase" style="background-color:#e6e6e6 ;">
                                            <th><input type='checkbox' id='checkAll' > Check</th>
                                            <th>TEST</th>
                                            
                                            <th>SUB HEADING</th>
                                            <th>Interpretation</th>
                                        </tr>
                                    <?php } elseif ($temp_id1 == 5) { ?>

                                        <tr class=" tblheadbgclr text-uppercase" style="background-color:#e6e6e6 ;">
                                            <th><input type='checkbox' id='checkAll' > Check</th>
                                            <th>TEST</th>
                                            
                                            <th>SUB HEADING</th>
                                        </tr>
                                    <?php } elseif ($temp_id1 == 6) { ?>

                                        <tr class=" tblheadbgclr text-uppercase" style="background-color:#e6e6e6 ;">
                                            <th><input type='checkbox' id='checkAll' > Check</th>
                                            <th>TEST</th>
                                            <th>type</th>
                                            <th>UNIT</th>
                                            <th>NORMAL RANGE</th>
                                            <th>SUB HEADING</th>
                                            <th>Interpretation</th>
                                        </tr>
                                    <?php } else { ?>

                                        <tr class=" tblheadbgclr text-uppercase" style="background-color:#e6e6e6 ;">
                                            <th><input type='checkbox' id='checkAll' > Check</th>
                                            <th>TEST</th>
                                            <th>type</th>
                                            <th>UNIT</th>
                                            <th>Low RANGE</th>
                                            <th>High RANGE</th>
                                            <th>other value</th>
                                            <th>SUB HEADING</th>
                                            <th>Interpretation</th>
                                        </tr>
                                    <?php } ?>
                    <?php 


                    $query = "SELECT temp_range.range_id ,temp_range.temp_id,temp_range.test,temp_range.type,temp_range.unit,temp_range.normal_range
                    ,temp_range.low_range,temp_range.high_range,temp_range.text_field,temp_range.other_value,temp_range.sub_heading,test.interpretation FROM temp_range inner join test on test.test_id=temp_range.test_id where temp_range.test_id = $test_id";
                    $result = mysqli_query($connection,$query);
 
                    while($row = mysqli_fetch_array($result) ){
                        $id = $row['range_id'];
                        $temp_id = $row['temp_id'];
                        $test = $row['test'];
                        $type = $row['type'];
                        // $results = $row['results'];
                        $unit = $row['unit'];
                        $normal_range = $row['normal_range'];
                        $low_range = $row['low_range'];
                        $high_range = $row['high_range'];
                        $text_field = $row['text_field'];
                        $other_value = $row['other_value'];
                        $sub_heading = $row['sub_heading'];
                         $interpretation = $row['interpretation'];
                        
                    ?>
                       <?php
                                        if ($temp_id == 1) {
                                            ?>
                                            <tr>

                                              <td><input  type='checkbox' name='update[]' value='<?= $id ?>' ></td>
                            <td><input class="form-control" class="form-control" type='text' name='test_<?= $id ?>' value='<?= $test ?>' ></td>
                           
                            
                            <td><input class="form-control" type='text' name='unit_<?= $id ?>' value='<?= $unit ?>' ></td>
                            <td><textarea class="form-control"  name='normal_range_<?= $id ?>'  ><?php echo $normal_range ?></textarea>
                                <script>
                        CKEDITOR.replace( 'normal_range_<?= $id ?>' );
                </script>
                            </td>
                             <td><textarea class="form-control"  name='interpretation'  > <?php echo $interpretation ?></textarea>
                             <script>
                        CKEDITOR.replace( 'interpretation' );
                </script></td> 
                           
                          
                            <td><input class="form-control" type='text' name='sub_heading_<?= $id ?>' value='<?= $sub_heading ?>' ></td> 

                                            </tr>
                                            
                                            <?php
                                        } elseif ($temp_id == 2) {
                                            ?>
                                            <tr>

                                               <td><input  type='checkbox' name='update[]' value='<?= $id ?>' ></td>
                            <td><input class="form-control" type='text' name='test_<?= $id ?>' value='<?= $test ?>' ></td>
                            
                            
                            <td><input class="form-control" type='text' name='unit_<?= $id ?>' value='<?= $unit ?>' ></td>
                            
                           <td><input class="form-control" type='text' name='low_range_<?= $id ?>' value='<?= $low_range ?>' ></td> 
                             <td><input class="form-control" type='text' name='high_range_<?= $id ?>' value='<?= $high_range ?>' ></td> 
                            <td><input class="form-control" type='text' name='other_value_<?= $id ?>' value='<?= $other_value ?>' ></td> 
                            <td><input class="form-control" type='text' name='sub_heading_<?= $id ?>' value='<?= $sub_heading ?>' ></td> 
                             <td><textarea class="form-control"  name='interpretation'  > <?php echo $interpretation ?></textarea>
                             <script>
                        CKEDITOR.replace( 'interpretation' );
                </script></td> 
                           

                                            </tr>
                                            <?php
                                        } elseif ($temp_id == 3) {
                                            ?>
                                            <tr>
                                                <td><input  type='checkbox' name='update[]' value='<?= $id ?>' ></td>
                            
                          <td><textarea class="form-control" type='text' name='text_field_<?= $id ?>'  > <?php echo $text_field ?></textarea>
                             <script>
                        CKEDITOR.replace( 'text_field_<?= $id ?>' );
                </script></td> 
                 <td><textarea class="form-control"  name='interpretation'  > <?php echo $interpretation ?></textarea>
                             <script>
                        CKEDITOR.replace( 'interpretation' );
                </script></td> 
                           


                                            </tr>
                                            <?php
                                        } elseif ($temp_id == 4) {
                                            ?>
                                            <tr>

                                               <td><input  type='checkbox' name='update[]' value='<?= $id ?>' ></td>
                            <td><input class="form-control" type='text' name='test_<?= $id ?>' value='<?= $test ?>' ></td>
                            
                            <td><input class="form-control" type='text' name='sub_heading_<?= $id ?>' value='<?= $sub_heading ?>' ></td> 
                                 <td><textarea class="form-control"  name='interpretation'  > <?php echo $interpretation ?></textarea>
                             <script>
                        CKEDITOR.replace( 'interpretation' );
                </script></td> 

                                            </tr>
                                            <?php
                                        } elseif ($temp_id == 5) {
                                            ?>
                                            <tr>

                                               <td><input  type='checkbox' name='update[]' value='<?= $id ?>' ></td>
                            <td><input class="form-control" type='text' name='test_<?= $id ?>' value='<?= $test ?>' ></td>
                        
                            <td><input class="form-control" type='text' name='sub_heading_<?= $id ?>' value='<?= $sub_heading ?>' ></td> 
                                 <td><textarea class="form-control"  name='interpretation'  > <?php echo $interpretation ?></textarea>
                             <script>
                        CKEDITOR.replace( 'interpretation' );
                </script></td> 

                                            </tr>
                                            <?php
                                        } elseif ($temp_id == 6) {
                                            ?>
                                            <tr>

                                               <td><input  type='checkbox' name='update[]' value='<?= $id ?>' ></td>
                            <td><input class="form-control" type='text' name='test_<?= $id ?>' value='<?= $test ?>' ></td>
                            <td><input class="form-control" type='text' name='type_<?= $id ?>' value='<?= $type ?>' ></td>
                            
                            <td><input class="form-control" type='text' name='unit_<?= $id ?>' value='<?= $unit ?>' ></td>
                            <td><input class="form-control" type='text' name='normal_range_<?= $id ?>' value='<?= $normal_range ?>' ></td>
                            <td><input class="form-control" type='text' name='sub_heading_<?= $id ?>' value='<?= $sub_heading ?>' ></td> 
     <td><textarea class="form-control"  name='interpretation'  > <?php echo $interpretation ?></textarea>
                             <script>
                        CKEDITOR.replace( 'interpretation' );
                </script></td> 
                                            </tr>
                                            <?php
                                        } else {
                                            ?>
                                            <tr>

                                             <td><input  type='checkbox' name='update[]' value='<?= $id ?>' ></td>
                            <td><input class="form-control" type='text' name='test_<?= $id ?>' value='<?= $test ?>' ></td>
                            <td><input class="form-control" type='text' name='type_<?= $id ?>' value='<?= $type ?>' ></td>
                            
                            <td><input class="form-control" type='text' name='unit_<?= $id ?>' value='<?= $unit ?>' ></td>
                            
                           <td><input class="form-control" type='text' name='low_range_<?= $id ?>' value='<?= $low_range ?>' ></td> 
                             <td><input class="form-control" type='text' name='high_range_<?= $id ?>' value='<?= $high_range ?>' ></td> 
                          
                            <td><input class="form-control" type='text' name='other_value_<?= $id ?>' value='<?= $other_value ?>' ></td> 
                            <td><textarea class="form-control"  name='sub_heading_<?= $id ?>' value='' ><?php echo $sub_heading ?></textarea>
                            <script>
                        CKEDITOR.replace( 'sub_heading_<?= $id ?>' );
                </script>
                            </td> 
                                 <td><textarea class="form-control"  name='interpretation'  > <?php echo $interpretation ?></textarea>
                             <script>
                        CKEDITOR.replace( 'interpretation' );
                </script></td> 

                                            </tr>
                                            <?php
                                        }
                   
                    }
                    ?>
                </table>
                <p><input type='submit' value='Update Selected Records' class="btn btn-info mt-3 float-right" name='but_update'></p>
            </form>
            <button type="button" class="btn btn-success" id="addRowBtn">Add Row</button>
        </div>
        </div></div></div>
<?php
include"includes/footer.php";
 ?>
 <script type="text/javascript">
            $(document).ready(function(){

                $('#addRowBtn').click(function(){
        var numColumns = $('tr:first th').length; // Get the number of th (columns) in the first row
        var newRowHtml = '<tr>';
        // Add cancel button in the first column
        newRowHtml += '<td><button type="button" class="btn btn-danger cancelBtn">Cancel</button></td>';
        // Add input fields in subsequent columns
        for (var i = 1; i < numColumns; i++) {
            newRowHtml += '<td><input type="text" class="form-control" name="new_data[]"></td>';
        }
        newRowHtml += '</tr>';
        $('table').append(newRowHtml); // Append the new row to the table
        
        // Bind click event to cancel button
        $('.cancelBtn').click(function(){
            $(this).closest('tr').remove(); // Remove the closest row when cancel button is clicked
        });
    });

                // Check/Uncheck ALl
                $('#checkAll').change(function(){
                    if($(this).is(':checked')){
                        $('input[name="update[]"]').prop('checked',true);
                    }else{
                        $('input[name="update[]"]').each(function(){
                            $(this).prop('checked',false);
                        }); 
                    }
                });
                // Checkbox click
                $('input[name="update[]"]').click(function(){
                    var total_checkboxes = $('input[name="update[]"]').length;
                    var total_checkboxes_checked = $('input[name="update[]"]:checked').length;
 
                    if(total_checkboxes_checked == total_checkboxes){
                        $('#checkAll').prop('checked',true);
                    }else{
                        $('#checkAll').prop('checked',false);
                    }
                });
            });
        </script>

<?php 


    if(isset($_POST['but_update'])){
        if(isset($_POST['update'])){
            foreach($_POST['update'] as $updateid){

                @$test = $_POST['test_'.$updateid];
                @$type = $_POST['type_'.$updateid];
                @$unit = $_POST['unit_'.$updateid];
                @$normal_range = $_POST['normal_range_'.$updateid];
                @$low_range = $_POST['low_range_'.$updateid];
                @$high_range = $_POST['high_range_'.$updateid];
                @$text_field = $_POST['text_field_'.$updateid];
                @$other_value = $_POST['other_value_'.$updateid];
                @$sub_heading = $_POST['sub_heading_'.$updateid];
               

                if($test !='' ){
                    $updateUser = "UPDATE temp_range SET 
                        test='".$test."'
                        ,type='".$type."'
                        ,unit='".$unit."'
                        ,normal_range='".$normal_range."'
                        ,low_range='".$low_range."'
                        ,high_range='".$high_range."'
                        ,text_field='".$text_field."'
                        ,other_value='".$other_value."'
                        ,sub_heading='".$sub_heading."'

                    WHERE range_id=".$updateid;
                    mysqli_query($connection,$updateUser);
                }
                 
            }
            
        }


        @$test_name = $_POST['test_name'];
        @$price = $_POST['price'];
        @$dep_id = $_POST['dep_id'];
        @$samp_id = $_POST['samp_id'];
        @$rep_time_period = $_POST['rep_time_period'];
        @$lab = $_POST['lab'];
        @$sample_quantity = $_POST['sample_quantity'];
        @$code = $_POST['code'];
        @$interpretation = $_POST['interpretation'];

        $updateTable = "UPDATE `test` SET 
        `test_name`='$test_name'
        ,`price`='$price'
        ,`dep_id`='$dep_id'
        ,`samp_id`='$samp_id'
        ,`rep_time_period`='$rep_time_period'
        ,`lab`='$lab'
        ,`sample_quantity`='$sample_quantity'
        ,`code`='$code'
        ,`interpretation`='$interpretation'
         WHERE `test_id` =  '$test_id'";
          $run = mysqli_query($connection, $updateTable);

          if(isset($_POST['new_data'])){
            $newData = $_POST['new_data'];
            $numColumns = count($_POST['new_data']);
        
            // Split new data into chunks, each chunk representing a new row
            $rows = array_chunk($newData, $numColumns);
        
            // Iterate over each row
            foreach($rows as $row) {
                // Extract values for each column
                $test = mysqli_real_escape_string($connection, $row[0]);
               $type = mysqli_real_escape_string($connection, $row[1]);
                $unit = mysqli_real_escape_string($connection, $row[2]);
                $normalRange = mysqli_real_escape_string($connection, $row[3]);
                $lowRange = mysqli_real_escape_string($connection, $row[4]);
                $highRange = mysqli_real_escape_string($connection, $row[5]);
              $textField = mysqli_real_escape_string($connection, $row[6]);
                $otherValue = mysqli_real_escape_string($connection, $row[7]);
                $subHeading = mysqli_real_escape_string($connection, $row[8]);
        
                // Insert values into the temp_range table
                $testId = mysqli_real_escape_string($connection, $test_id);
                $insertTempRange = "INSERT INTO temp_range (test_id, temp_id, test, unit, normal_range, low_range, high_range, other_value, sub_heading) 
                                    VALUES ('$testId', '$temp_id', '$test', '$unit', '$normalRange', '$lowRange', '$highRange', '$otherValue', '$subHeading')";
                mysqli_query($connection, $insertTempRange);
            }
        }

          echo "<!DOCTYPE html>
        <html>
          <body>
            <script>
            Swal.fire(
            'Added!',
            'Test has been Updated successfully !',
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
?> 


