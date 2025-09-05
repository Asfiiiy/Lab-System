<?php
include("includes/connection.php");
include("includes/links.php");

if(isset($_POST['count4']))
{
  $count= $_POST['count4'];
?>

   <div class="container-fluid">
<div class="row py-1"  id="normal<?php echo $count ?>" >

  <input type="hidden"  name="row52[]" value="<?php echo $count ?>">

  <div class="col-1">
      <input type="text" class="form-control shadow" id="test<?php echo $count ?>" name="test6[]" placeholder="test">
    </div>
    
    <div class="col-1">
      <input type="text" class="form-control shadow" id="type<?php echo $count ?>"  name="type6[]" placeholder="type">
    </div>
    <div class="col-1">
      <input type="text" class="form-control shadow" id="result<?php echo $count ?>" readonly name="results6[]" placeholder="results">
    </div>
     <div class="col-1">
      <input type="text" class="form-control shadow" id="unit<?php echo $count ?>" name="unit6[]" placeholder="unit">
    </div>
     <div class="col-1">
      <input type="text" class="form-control shadow" id="normal<?php echo $count ?>" name="normal_range6[]" placeholder="normal range">
    </div>
     <div class="col-1">
      <input type="text" class="form-control shadow" id="sub<?php echo $count ?>" name="sub_heading6[]" placeholder="sub heading">
    </div>
    <div class="col-md-1">
                            
     <button type="button" class="btn btn-danger shadow" onclick="remove_edu(<?php echo $count ?>)"><i class="fas fa-minus"></i></button>
     </div>
  </div></div>

<?php } ?>


