<?php
include"includes/header.php";

       if(isset($_GET['in_id']))
{
  $in_id= $_GET['in_id'];


   $query1 ="SELECT c.mr_no,i.invoice_id, t.test_name,t.sample_quantity,s.samp_name,c.name,c.id FROM invoice_items as i INNER JOIN customer as c on c.id = i.cust_id INNER JOIN test as t on t.test_id =i.test_id INNER JOIN invoice as inv on inv.invoice_id = i.invoice_id INNER JOIN sample_type as s on s.samp_id = t.samp_id WHERE i.invoice_id = '$in_id'";
              $runData1 = mysqli_query($connection,$query1);
              $rowData1 = mysqli_fetch_array($runData1);

  $cust_id = $rowData1['id'];             
 $cust_name = $rowData1['name']; 
   $mr_no = $rowData1['mr_no']; 
$invoice_id = $rowData1['invoice_id'];

}

 ?>




<form action="" method="post">


     <div class="container-fluid">
       <div class="row p-3"> 
        <div class="col font-weight-bold"><h5>Edit Laboratory Report</h5></div>
       </div>
       <div class="row pl-5 pr-5  ">
        <div class="col">
            <div class="row">
                <div class="col-lg-3"> 
                     <div class="input-group mb-3 shadow patientrdus1 patientrdus">
                    
                    <input type="search" value="<?php echo $cust_name ?>"  class="form-control patientrdus" disabled placeholder="New Patient" aria-label="Username" aria-describedby="basic-addon1">
                    <div class="input-group-prepend ">
                      <span class="input-group-text navbarcolor text-white  patientrdus1"  id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-4">
                    <div class="row text-center">
                    <div class="col-md">
                    <form>
      <div class="form-group row ">
    <label for="inputPassword" class="col-lg-3 col-form-label font-weight-bold">Lab# </label>
    <div class="col-lg-6">
      <input type="text" class="form-control" id="inputPassword" value="<?php echo $invoice_id ?>" disabled placeholder="">
    </div>
  </div>
</form>
                    </div>
<div class="col"> <form>
  <div class="form-group row ">
    <label for="inputPassword" class="col-lg-3 col-form-label font-weight-bold">MR# </label>
    <div class="col-lg-6">
      <input type="text" class="form-control" id="inputPassword" value="<?php echo $mr_no ?>"  disabled placeholder="">
    </div>
  </div>
</form>
</div>
            </div>
            </div>
                <div class="col-lg-3 "><form>
  <div class="form-group row ">
    <div class="col-lg">
      <input type="date" class="form-control" id="todays-date" value=""  >
    </div>
  </div>
</form></div>
            </div>



            <?php
    
    $query2 ="SELECT t.test_name,t.test_id FROM invoice_items as i
    INNER JOIN test as t on t.test_id =i.test_id
    WHERE i.invoice_id = '$in_id'";
    $runData = mysqli_query($connection,$query2);
    while($rowData = mysqli_fetch_array($runData)){
    
    $test_id   = $rowData['test_id'];
    $test_name   = $rowData['test_name'];

    $arr = array($test_id);
                    foreach ($arr as $key => $value) {
                       echo $value ; 
                    }
    
    ?>
            <div class="row pt-2"><!-- rowl2 -->
                <div class="col-lg-3 ">     
            <input type="text" name="test[]" class="form-control shadow bdrus text-uppercase font-weight-bold" value="<?php echo $test_name ?>" placeholder="" readonly>
    
             </div>
            </div><!-- rowl2 -->
              <!-- table  -->
<div class="row pt-5 pl-md-4">
    <div class="col">
        <div class="shadow bdrus table " style="overflow-x:auto;">
            <table class="tbl">
              
                <?php $q1 ="SELECT * FROM `temp_range` as tm  WHERE tm.test_id = '$value' ";
  $runData3 = mysqli_query($connection,$q1);
  $rowData3 = mysqli_fetch_array($runData3);
    $temp_id1   = $rowData3['temp_id']; 

if ($temp_id1 == 1) {
?>
<tr class=" tblheadbgclr" style="background-color:#e6e6e6 ;">
  <th>TEST</th>
  <th>RESULTS</th>
  <th>UNIT</th>
  <th>NORMAL RANGE</th>
  <th>SUB HEADING</th>
</tr>
<?php } elseif ($temp_id1 == 2) { ?>

<tr class=" tblheadbgclr text-uppercase" style="background-color:#e6e6e6 ;">
  <th>TEST</th>
  <th>RESULTS</th>
  <th>UNIT</th>
  <th>Low RANGE</th>
  <th>High RANGE</th>
  <th>other value</th>
  <th>SUB HEADING</th>
</tr>
<?php } elseif ($temp_id1 == 3) { ?>

<tr class=" tblheadbgclr text-uppercase" style="background-color:#e6e6e6 ;">
  <th>Results</th>
  
</tr>
<?php } elseif ($temp_id1 == 4) { ?>

<tr class=" tblheadbgclr text-uppercase" style="background-color:#e6e6e6 ;">
  <th>TEST</th>
  <th>RESULTS</th>
  <th>SUB HEADING</th>
</tr>
<?php } elseif ($temp_id1 == 5) { ?>

<tr class=" tblheadbgclr text-uppercase" style="background-color:#e6e6e6 ;">
  <th>TEST</th>
  <th>RESULTS</th>
  <th>SUB HEADING</th>
</tr>
<?php } elseif ($temp_id1 == 6) { ?>

<tr class=" tblheadbgclr text-uppercase" style="background-color:#e6e6e6 ;">
  <th>TEST</th>
  <th>type</th>
  <th>RESULTS</th>
  <th>UNIT</th>
  <th>NORMAL RANGE</th>
  <th>SUB HEADING</th>
</tr>
<?php } else { ?>

<tr class=" tblheadbgclr text-uppercase" style="background-color:#e6e6e6 ;">
  <th>TEST</th>
  <th>type</th>
  <th>RESULTS</th>
  <th>UNIT</th>
  <th>Low RANGE</th>
  <th>High RANGE</th>
  <th>other value</th>
  <th>SUB HEADING</th>
</tr>
<?php  } ?>



<?php
$q ="SELECT * FROM `temp_range` as tm  WHERE tm.test_id = '$value' ";
$runData2 = mysqli_query($connection,$q);
while($rowData2 = mysqli_fetch_array($runData2)){
$temp_id   = $rowData2['temp_id'];
$test   = $rowData2['test'];
$result   = $rowData2['results'];
$type   = $rowData2['type'];
$unit   = $rowData2['unit'];
$normal_range   = $rowData2['normal_range'];
$low_range   = $rowData2['low_range'];
$high_range   = $rowData2['high_range'];
$other_value   = $rowData2['other_value'];
$sub_heading   = $rowData2['sub_heading'];
$text_field   = $rowData2['text_field'];
      

if ($temp_id == 1) {
?>
<tr>
  
  <td><?php echo $test ?></td>
  
  <td>
    
    <input type="text" name="result[]"  class="col-md-6 form-control" value="<?php echo $result ?>" id=""  placeholder=""></td>
    <td><?php echo $unit ?></td>
    <td><?php echo $normal_range ?></td>
    <td><?php echo $sub_heading ?></td>
    
  </tr>
  <?php
  } elseif($temp_id == 2){
  ?>
  <tr>
    
    <td><?php echo $test ?></td>
    
    <td>
      
      <input type="text" name="result[]"  class="col-md-6 form-control" value="<?php echo $result ?> " id=""  placeholder=""></td>
      <td><?php echo $unit ?></td>
      <td><?php echo $low_range ?></td>
      <td><?php echo $high_range ?></td>
      <td><?php echo $other_value ?></td>
      <td><?php echo $sub_heading ?></td>
      
    </tr>
    <?php
    } elseif($temp_id == 3){
    ?>
    <tr>
      <td>
      <textarea    name="result[]" class="col-md-6 form-control" id=""  placeholder=""><?php echo $text_field;?> / </textarea>
       <script>
                        CKEDITOR.replace( 'result[]' );
                </script></td>
      
      
    </tr>
    <?php
    } elseif($temp_id == 4){
    ?>
    <tr>
      
      <td><?php echo $test ?></td>
      
      <td>
        
        <input type="text" name="result[]"  class="col-md-6 form-control" value="<?php echo $result ?> " id=""  placeholder=""></td>
        <td><?php echo $sub_heading ?></td>
        
      </tr>
      <?php
      } elseif($temp_id == 5){
      ?>
      <tr>
        
        <td><?php echo $test ?></td>

        
        <td>
          
          <input type="text" name="result[]"  class="col-md-6 form-control" value="<?php echo $result ?> " id=""  placeholder=""></td>
          <td><?php echo $sub_heading ?></td>
          
        </tr>
        <?php
        } elseif($temp_id == 6){
        ?>
        <tr>
          
          <td><?php echo $test ?></td>
          <td><?php echo $type ?></td>
          
          <td>
            
            <input type="text" name="result[]"  class="col-md-6 form-control" value="<?php echo $result ?> " id=""  placeholder=""></td>
            <td><?php echo $unit ?></td>
            <td><?php echo $normal_range ?></td>
            <td><?php echo $sub_heading ?></td>
            
          </tr>
          <?php
          } else{
          ?>
          <tr>
            
            <td><?php echo $test ?></td>
            <td><?php echo $type ?></td>
            
            <td>
              
              <input type="text" name="result[]"  class="col-md-6 form-control" value="<?php echo $result ?> " id=""  placeholder=""></td>
              <td><?php echo $unit ?></td>
              <td><?php echo $low_range ?></td>
              <td><?php echo $high_range ?></td>
              <td><?php echo $other_value ?></td>
              <td><?php echo $sub_heading ?></td>
              
            </tr>
            <?php
            } }
            ?>
            
            </table>
          </div>
          
    </div>
</div>
<!-- /table  -->

<?php
  
   }
  ?>

<!-- textarea -->
<div class="row pl-md-5 pr-md-5">
    <div class="col-md-12">
    <div class="form-group">
                   <label for="exampleFormControlTextarea1"><span class="font-weight-bold">Staff Comments</span></label>
                    <textarea class="form-control shadow" id="exampleFormControlTextarea1" rows="3" value=""> 
                       </textarea>
                  </div>
    </div>
 </div><!-- /textarea" -->
        </div><!-- col -->


       </div><!-- row -->
     <div class="row py-4 pr-md-5">
    <div class="col-md-12 patientcent"><button name="savaData6" class="btn navbarcolor text-white">SAVE</button></div>
 </div>
    </div>  <!-- container -->

</form>






<?php  







if(isset($_POST['savaData6'])){


    $query2 ="SELECT t.test_name,t.test_id FROM invoice_items as i
    INNER JOIN test as t on t.test_id =i.test_id
    WHERE i.invoice_id = '$in_id'";
    $runData = mysqli_query($connection,$query2);
    while($rowData = mysqli_fetch_array($runData)){
    
    $test_id   = $rowData['test_id'];


    $arr = array($test_id);
                    // foreach ($arr as $key => $value) {
                    //    // echo $key . ": " . $value . "<br>"; 
                    //    print_r($key . ": " . $value . "<br>");
                    // }
    
    print_r($arr);
   
      //               foreach ($arr as $value) {
                     

      //                  $check ="SELECT COUNT(tmp.temp_id) as total_template FROM `temp_range` as tmp WHERE tmp.test_id = '$value'";
      // $total_template = mysqli_query($connection,$check);
      // $numbers = mysqli_fetch_array($total_template);
      // $myArray[]   = $numbers['total_template'];

 };
 }


 ?>
   
<?php
include"includes/footer.php";
 ?>

  <script>

 var today = new Date();
var dd = ("0" + (today.getDate())).slice(-2);
var mm = ("0" + (today.getMonth() +　1)).slice(-2);
var yyyy = today.getFullYear();
today = yyyy + '-' + mm + '-' + dd ;
$("#todays-date").attr("value", today);
</script>
</body>
</html>