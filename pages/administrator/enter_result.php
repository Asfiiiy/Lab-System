<?php
include"includes/header.php";


       if(isset($_GET['in_id']))
{
  $in_id= $_GET['in_id'];


   $query1 ="SELECT c.mr_no,i.invoice_id, t.test_name,t.sample_quantity,s.samp_name FROM invoice_items as i INNER JOIN customer as c on c.id = i.cust_id INNER JOIN test as t on t.test_id =i.test_id INNER JOIN invoice as inv on inv.invoice_id = i.invoice_id INNER JOIN sample_type as s on s.samp_id = t.samp_id WHERE i.invoice_id = '$in_id'";
              $runData1 = mysqli_query($connection,$query1);
              $rowData1 = mysqli_fetch_array($runData1);
              

   $mr_no = $rowData1['mr_no']; 
$invoice_id = $rowData1['invoice_id'];

}



?>


     <div class="container-fluid">
       <div class="row pt-3 pl-md-4">
        <div class="col "><h3>Collect Sample</h3> </div>
       </div>
       <div class="row pt-3 pl-md-5 font-weight-bold">
        <div class="col-lg-2">
        <form>
  <div class="form-group row ">
    <label for="inputPassword" class="col-lg-3 col-form-label">Lab# </label>
    <div class="col-lg-6">
      <input type="text" class="form-control" id="inputPassword" value="<?php echo $invoice_id ?>">
    </div>
  </div>
</form>
</div>
        <div class="col-lg-2">
        <form>
  <div class="form-group row">
    <label for="inputPassword" class="col-lg-3 col-form-label">MR# </label>
    <div class="col-lg-6">
      <input type="text" class="form-control" id="inputPassword" value="<?php echo $mr_no ?>">
    </div>
  </div>
</form>
        </div>
        <div class="col-lg-2">
        <form>
  <div class="form-group row">
    <label for="inputPassword" class="col-lg-4 col-form-label">Location:</label>
    <div class="col-lg-6">
      <input type="text" class="form-control" id="inputPassword" placeholder="">
    </div>
  </div>
</form>
        </div>
        <div class="col-lg-4">
        <form>
  <div class="form-group row">
    <label for="inputPassword" class="col-lg-4 col-form-label" >Date Received:</label>
    <div class="col-lg">
      <input type="date" class="form-control" id="todays-date" value="" >
    </div>
  </div>
</form>
        </div>
       </div>

       <!-- table  -->
<div class="row pt-1 pl-md-4">
    <div class="col">
        <div class="shadow bdrus table " style="overflow-x:auto;">
<table class="tbl">
  <tr class=" tblheadbgclr" style="background-color:#e6e6e6 ;">
    <th><input type='checkbox' id='checkAll' > Check</th>
    <th>Test</th>
    <th>Range</th>

    
  </tr>
  <tr>
    <?php
    
    $query2 ="SELECT t.test_name,t.test_id FROM invoice_items as i
    INNER JOIN test as t on t.test_id =i.test_id
    WHERE i.invoice_id = '$in_id'";
    $runData = mysqli_query($connection,$query2);
    while($rowData = mysqli_fetch_array($runData)){
    
    $test_id   = $rowData['test_id'];
    $test_name   = $rowData['test_name'];
    
$arr = array($test_id);
foreach ($arr as $value) {
  // echo "$value <br>";
}


$q ="SELECT * FROM `temp_range` as tm  WHERE tm.test_id = '$value' ";
  $runData2 = mysqli_query($connection,$q);
  while($rowData2 = mysqli_fetch_array($runData2)){
      $test   = $rowData2['test'];
      // echo $test;
    ?>
    <td><input type='checkbox' name='update[]' value='<?= $id ?>' ></td>
    <td><?php echo $test_name ?></td>
    <td><?php echo $test ?></td>
    
  </tr>
  
  <?php
  
  } }
  ?>
</table>
          </div>



          
    </div>
</div>
<!-- /table  -->
<!-- textarea -->
<div class="row pl-md-5 pr-md-5">
    <div class="col-md-12">
    <!-- <div class="form-group">
                   <label for="exampleFormControlTextarea1"><span class="font-weight-bold">Staff Comments</span></label>
                    <textarea class="form-control shadow" id="exampleFormControlTextarea1" rows="3" value=""> 
                       </textarea>
                  </div> -->
    </div>
 </div><!-- /textarea" -->
 <div class="row pt-2 pr-md-5">
    <div class="col-md-12 patientcent"><button class="btn navbarcolor text-white">SAVE</button></div>
 </div>

    </div> <!-- /container-fluid" -->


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

<script type="text/javascript">
            $(document).ready(function(){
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
</body>
</html>