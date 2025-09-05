 <?php
include"includes/header.php";
 ?>

<?php
              $spId = $_GET['sp_id'];
              $fetchData= "SELECT `samp_id`, `samp_name` FROM `sample_type` WHERE samp_id = '$spId'";
              $runData = mysqli_query($connection,$fetchData);
              $rowData = mysqli_fetch_array($runData);

                $nameU       = $rowData['samp_name'];
                
               

            ?>

     <div class="container-fluid">
       
     <form action="" method="post">
     <div class="row pt-5 tpmx">
        <div class="col-md-4  offset-md-4">
        <div class="form-group">
    <label for="test2w"><h3>Update Sample</h3></label>
    <input type="text"name="Testadd" value="<?php echo $nameU ?>" class="form-control" id="test2w">
  </div>
  </div>
  </div>

 

<div class="row">
<div class="col-md offset-md-4"> <button class="btn navbarcolor text-white" name="submitTest">Update</button></div>

</div>

       
       </div>
     </form>
    </div> 
<!-- insert  -->
<?php 
if (isset($_POST['submitTest'])) {
    $spId = $_GET['sp_id'];
        
    $Testadd         =  $_POST['Testadd'];
  

   
    
    
    
      $insert2st = "UPDATE `sample_type` SET `samp_name`='$Testadd' WHERE samp_id='$spId'";
      $run1tst = mysqli_query($connection, $insert2st);
      if($run1tst){
        echo'<script>alert("Sample is been Updated!");
        </script> ';
        echo'<script> window.location.assign("lab_sample.php");</script> ';
      }
      else{
        echo' <script>alert("something went wrong!");</script>';
      }
      
}
?>
<!-- insert  -->

<?php
include"includes/footer.php";
 ?>
</body>
</html>