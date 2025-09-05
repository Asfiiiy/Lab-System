<?php
include"includes/header.php";
 ?>



     <div class="container-fluid">
       
     <form action="" method="post">
     <div class="row pt-5 tpmx">
        <div class="col-md-4  offset-md-4">
        <div class="form-group">
    <label for="exampleInputPassword1"><h3>Add Department</h3></label>
    <input type="text"name="depadd" class="form-control" id="exampleInputPassword1">
  </div>
  </div>
  </div>

 

<div class="row">
<div class="col-md offset-md-4"> <button class="btn navbarcolor text-white" name="submitdep">Submit</button></div>

</div>

       
       </div>
     </form>
    </div> 
<!-- insert  -->
<?php 
if (isset($_POST['submitdep'])) {
        
    $namedp         =  $_POST['depadd'];
  

   
    
    
    
      $insert2q = "INSERT INTO `department`(`dep_name`) VALUES ('$namedp')";
      $run = mysqli_query($connection, $insert2q);
      if($run){
        echo'<script>alert("Department is been added!");</script> ';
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