<?php
include"includes/header.php";

 
       if(isset($_GET['in_id']))
{
  $in_id= $_GET['in_id'];

   $query1 ="SELECT c.id,i.invoice_id, t.test_name,t.sample_quantity,s.samp_name FROM invoice_items as i INNER JOIN customer as c on c.id = i.cust_id INNER JOIN test as t on t.test_id =i.test_id INNER JOIN invoice as inv on inv.invoice_id = i.invoice_id INNER JOIN sample_type as s on s.samp_id = t.samp_id WHERE i.invoice_id = '$in_id'";
              $runData1 = mysqli_query($connection,$query1);
              $rowData1 = mysqli_fetch_array($runData1);
              

   $mr_no = $rowData1['id']; 
$invoice_id = $rowData1['invoice_id'];

}



?>

&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp
 <div class="btn-group">
    <a href="laboratory-reports.php"> <button type="button" class="btn" style="background-color:#0098d2; color:white;">Collect Sample</button></a>
    &nbsp
   <a href="pending_testing.php"> <button type="button" class="btn" style="background-color:#0098d2; color:white;">Pending Tests</button></a>
   &nbsp
    <a href="test-validation.php"><button type="button" class="btn" style="background-color:#0098d2; color:white;">Test Validation</button></a>
    &nbsp
   <a href="complete-test.php"> <button type="button" class="btn" style="background-color:#0098d2; color:white;">Completed Tests</button></a>
   &nbsp
  </div>


     <div class="container-fluid">
       <div class="row pt-3 pl-md-4">
        <div class="col "><h3>Collect Sample</h3> </div>
       </div>

       
       <div class="row pt-3 pl-md-5 font-weight-bold">
        <div class="col-lg-2">
        <form action=selected_barcode.php method=post>
  <div class="form-group row ">
    <label for="inputPassword" class="col-lg-3 col-form-label">Lab# </label>
    <div class="col-lg-6">
      <input type="text" class="form-control" id="inputPassword" value="<?php echo $invoice_id ?>">
    </div>
  </div>

</div>
        <div class="col-lg-2">
        
  <div class="form-group row">
    <label for="inputPassword" class="col-lg-3 col-form-label">MR# </label>
    <div class="col-lg-6">
      <input type="text" class="form-control" id="inputPassword" value="<?php echo $mr_no ?>">
    </div>
  </div>

        </div>
        <div class="col-lg-2">
        
  <div class="form-group row">
    <label for="inputPassword" class="col-lg-4 col-form-label">Location:</label>
    <div class="col-lg-6">
      <input type="text" class="form-control" id="inputPassword" placeholder="">
    </div>
  </div>

        </div>
        <div class="col-lg-4">
        
  <div class="form-group row">
    <label for="inputPassword" class="col-lg-4 col-form-label" >Date Received:</label>
    <div class="col-lg">
      <input type="date" class="form-control" id="todays-date" value="" >
    </div>
  </div>

        </div>

       </div>
<div class="row">
<div class="col text-right">
   <a href="bar_code_ajax.php?mr_no=<?php echo $mr_no ?>" Value="" class="btn navbarcolor text-white  mr-4 mb-3 font-weight-bold"  title="Print">Print All Test Bar Code</a>
   
</div>
 </div>


       <!-- table  -->
<div class="row pt-1 px-md-4">
    <div class="col">
        <div class="shadow bdrus table " style="overflow-x:auto;">
            <table class="tbl">
              <tr class=" tblheadbgclr" style="background-color:#e6e6e6 ;">
               <!-- <th>Select Test</th> -->
                <th>LAB TEMPLATES</th>
                <th>SAMPLE TYPE</th>
                <th hidden>SAMPLE QUANTITY</th>
                <th>ACCESSION#</th>
                <th>ACTION</th>
              </tr>
              <tr>

                <?php 
         $count = 0;
  $query2 ="SELECT c.id,i.invoice_id, t.test_name,t.sample_quantity,s.samp_name,t.test_id,i.accession 
 
 FROM invoice_items as i INNER JOIN customer as c on c.id = i.cust_id INNER JOIN test as t on t.test_id =i.test_id INNER JOIN invoice as inv on inv.invoice_id = i.invoice_id INNER JOIN sample_type as s on s.samp_id = t.samp_id WHERE i.invoice_id = '$in_id'";
              $runData = mysqli_query($connection,$query2);
              while($rowData = mysqli_fetch_array($runData)){
              $count++;

              $id = $rowData['test_id'];
              $test_name   = $rowData['test_name'];
              $sample_quantity   = $rowData['sample_quantity'];
              $samp_name   = $rowData['samp_name'];
              $accession = $rowData['accession'] ;
              $mr_no = $rowData['id'] ;

 ?> 
                  <!-- <td><input type=checkbox name= checkbox[<?php echo $invoice_id ?>]></td> -->
                <td><?php echo $test_name ?></td>
                <td><?php echo $samp_name ?></td>
                <td hidden> <div class="form-group row">
    <div class="col">
      <input type="text" class="form-control col-8" name="samp_quan"  id="inputPassword"  value="<?php echo $sample_quantity ?>">
    </div>
  </div></td>
                <td>	<?php echo $accession ?></td>
               
                <td><a href="barcode.php?mr_no=<?php echo $mr_no ?>" class="btn navbarcolor text-white btn-sm" title="Bar Code"><i class="fas fa-barcode"></i></a></td>

              </tr>
              
            <?php 
    
}
  ?>


            </table>
          </div>
          
    </div>
</div><!-- <input type="submit" name="saveData1234" class="btn navbarcolor text-white font-weight-bold ml-4 mb-5" value="Print Product's Bar Code"> -->
<!-- /table  -->
<!-- textarea -->
<!-- <div class="row pl-md-5 pr-md-5">
    <div class="col-md-12">
    <div class="form-group">
                   <label for="exampleFormControlTextarea1"><span class="font-weight-bold">Staff Comments</span></label>
                    <textarea class="form-control shadow" id="exampleFormControlTextarea1" rows="3" value=""> 
                       </textarea>
                  </div>
    </div>
 </div> --><!-- /textarea" -->
 
</form>
<div class="row pt-2 pr-md-5">
    <div class="col-md-12 patientcent"><a href="laboratory-reports.php"><button class="btn navbarcolor text-white">Back</button></a></div>
 </div>
    </div> <!-- /container-fluid" -->


<?php
include"includes/footer.php";
 ?>

<!--  <script>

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
        </script> -->
</body>
</html>