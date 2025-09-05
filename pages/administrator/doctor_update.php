<?php
include"includes/header.php";
 ?>

<?php
              $spId = $_GET['sp_id'];
              $fetchData= "SELECT * FROM `regis_doctor` WHERE doc_id = '$spId'";
              $runData = mysqli_query($connection,$fetchData);
              $rowData = mysqli_fetch_array($runData);

              $doc_name         = $rowData['doc_name'];
              $doc_percentage       = $rowData['doc_percentage'];
              $doc_cont       = $rowData['doc_cont'];
              $doc_adres       = $rowData['doc_adres'];
                
               

            ?>

     <div class="container-fluid">
       
     <form action="" method="post">
     <div class="row pt-5 tpmx">
        <div class="col-md-4  offset-md-4">
        <div class="form-group">
    <label for="test2w"><h4>Name: </h4></label>
    <input type="text"name="doc_name" value="<?php echo $doc_name ?>" class="form-control" id="test2w">
  </div>
  </div>
  <div class="col-md-4  offset-md-4">
        <div class="form-group">
    <label for="test2w"><h4>Percentage:</h4></label>
    <input type="number" step="any" name="doc_percentage" value="<?php echo $doc_percentage ?>" class="form-control" id="test2w">
  </div>
  </div>
  <div class="col-md-4  offset-md-4">
        <div class="form-group">
    <label for="test2w"><h4>Contact:</h4></label>
    <input type="text"name="doc_cont" value="<?php echo $doc_cont ?>" class="form-control" id="test2w">
  </div>
  </div>
  <div class="col-md-4  offset-md-4">
        <div class="form-group">
    <label for="test2w"><h4>Address</h4></label>
    <input type="text"name="doc_adres" value="<?php echo $doc_adres ?>" class="form-control" id="test2w">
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
        
    $doc_name         = $_POST['doc_name'];
    $doc_percentage       = $_POST['doc_percentage'];
    $doc_cont       = $_POST['doc_cont'];
    $doc_adres       = $_POST['doc_adres'];
  

   
    
    
    
      $insert2st = "UPDATE `regis_doctor` SET `doc_name`='$doc_name',`doc_percentage`='$doc_percentage',`doc_cont`='$doc_cont ',`doc_adres`='$doc_adres' WHERE doc_id ='$spId'";
      $run1tst = mysqli_query($connection, $insert2st);
      if($run1tst){
        echo'<script>alert("Doctor is been Updated!");
        </script> ';
        echo'<script> window.location.assign("regis_doctor_view.php");</script> ';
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