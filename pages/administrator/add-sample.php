<?php
include"includes/header.php";
 ?>



     <div class="container-fluid">
       
     <form action="" method="post">
     <div class="row pt-5 tpmx">
        <div class="col-md-4  offset-md-4">
        <div class="form-group">
    <label for="test2w"><h3>Add Sample</h3></label>
    <input type="text"name="Testadd" class="form-control" id="test2w">
  </div>
  </div>
  </div>

 

<div class="row">
<div class="col-md offset-md-4"> <button class="btn navbarcolor text-white" name="submitTest">Submit</button></div>

</div>

       
       </div>
     </form>
    </div> 
<!-- insert  -->
<?php 
if (isset($_POST['submitTest'])) {
        
    $Testadd         =  $_POST['Testadd'];
  

   
    
    
    
      $insert2st = "INSERT INTO `sample_type`(`samp_name`) VALUES ('$Testadd')";
      $run1tst = mysqli_query($connection, $insert2st);
      if($run1tst){
        echo'<script>alert("Test is been added!");</script> ';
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