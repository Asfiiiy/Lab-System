<?php
include"includes/header.php";
 ?>



     <div class="container-fluid">
       
     <form action="" method="post">
     <div class="row pt-5 tpmx">
        <div class="col-md-4  offset-md-4">
        <div class="form-group">
    <label for="exampleInputPassword1"><h4>Name:</h4></label>
    <input type="text"name="docname" class="form-control" id="exampleInputPassword1">
  </div>
  </div>
  <div class="col-md-4  offset-md-4">
        <div class="form-group">
    <label for="exampleInputPassword1"><h4>Percentage:</h4></label>
    <input type="number" step="any" name="doc_percentage" class="form-control" id="exampleInputPassword1">
  </div>
  </div>
  <div class="col-md-4  offset-md-4">
        <div class="form-group">
    <label for="exampleInputPassword1"><h4>Contect No:</h4></label>
    <input type="text"name="doccont" class="form-control" id="exampleInputPassword1">
  </div>
  </div>
  <div class="col-md-4  offset-md-4">
        <div class="form-group">
    <label for="exampleInputPassword1"><h4>address</h4></label>
    <input type="text"name="doaddress" class="form-control" id="exampleInputPassword1">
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
        
    $docname         =  $_POST['docname'];
    $doccont         =  $_POST['doccont'];
    $doaddress         =  $_POST['doaddress'];
    $doc_percentage         =  $_POST['doc_percentage'];
  

   
    
    
    
      $insert2q = "INSERT INTO `regis_doctor`( `doc_name`, `doc_percentage`,`doc_cont`, `doc_adres`) VALUES ('$docname','$doc_percentage','$doccont','$doaddress')";
      $run = mysqli_query($connection, $insert2q);
      if($run){
        echo'<script>alert("Doctor is been added!");</script> ';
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