<?php
include("includes/connection.php");
include("includes/links.php");

if(isset($_POST['count3']))
{
  $count= $_POST['count3'];
?>

   <div class="container-fluid">

<div class="row py-1"  id="result_only<?php echo $count ?>" >
    <input type="hidden"  name="row42[]" value="<?php echo $count ?>">
    <div class="col-1">
      <input type="text" class="form-control shadow" id="test<?php echo $count ?>" name="test5[]" placeholder="test">
    </div>
    <div class="col-1">
      <input type="text" class="form-control shadow" id="result<?php echo $count ?>" readonly name="results5[]" placeholder="results">
    </div>
     <div class="col-2">
      <input type="text" class="form-control shadow" id="sub<?php echo $count ?>" name="sub_heading5[]" placeholder="sub heading">
    </div>
    <div class="col-md-1">                   
<button type="button" class="btn btn-danger shadow" onclick="remove_edu3(<?php echo $count ?>)"><i class="fas fa-minus"></i></button>     </div>
  </div>
</div>

<?php } ?>


