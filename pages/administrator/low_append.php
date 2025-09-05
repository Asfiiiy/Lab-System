<?php
include("includes/connection.php");
include("includes/links.php");

if(isset($_POST['count1']))
{
  $count= $_POST['count1'];
?>

   <div class="container-fluid">
<div class="row py-1"  id="low<?php echo $count ?>" >
    <input type="hidden"  name="row12[]" value="<?php echo $count ?>">
    <div class="col-1">
      <input type="text" class="form-control shadow" id="test<?php echo $count ?>" name="test2[]" placeholder="test">
    </div>
    <div class="col-1">
      <input type="text" class="form-control shadow" id="result<?php echo $count ?>" readonly name="results2[]" placeholder="results">
    </div>
     <div class="col-1">
      <input type="text" class="form-control shadow" id="unit<?php echo $count ?>" name="unit2[]" placeholder="unit">
    </div>
     <div class="col-1">
      <input type="text" class="form-control shadow" id="low_r<?php echo $count ?>" name="low_range2[]" placeholder="low range">
    </div>
    <div class="col-1">
      <input type="text" class="form-control shadow" id="high<?php echo $count ?>" name="high_range2[]" placeholder="high range">
    </div>
    <div class="col-1">
      <input type="text" class="form-control shadow" id="other<?php echo $count ?>" name="other_value2[]" placeholder="other value">
    </div>
     <div class="col-1">
      <input type="text" class="form-control shadow" id="sub<?php echo $count ?>" name="sub_heading2[]" placeholder="sub heading">
    </div>
    <div class="col-md-1">                   
<button type="button" class="btn btn-danger shadow" onclick="remove_edu1(<?php echo $count ?>)"><i class="fas fa-minus"></i></button>     </div>
  </div>


<?php } ?>


