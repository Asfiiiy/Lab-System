<?php
include("includes/connection.php");
include("includes/links.php");

if(isset($_POST['count2']))
{
  $count= $_POST['count2'];
?>

   <div class="container-fluid">

<div class="row py-1"  id="pos_neg<?php echo $count ?>" >
  <input type="hidden"  name="row32[]" value="<?php echo $count ?>">
    <div class="col-1">
      <input type="text" class="form-control shadow" id="test<?php echo $count ?>" name="test4[]" placeholder="test">
    </div>
    <div class="col-1">
      <input type="text" class="form-control shadow" id="result<?php echo $count ?>" readonly name="results4[]" placeholder="results">
    </div>
     <div class="col-1">
      <input type="text" class="form-control shadow" id="sub<?php echo $count ?>" name="sub_heading4[]" placeholder="sub heading">
    </div>
    <div class="col-md-1">                   
<button type="button" class="btn btn-danger shadow" onclick="remove_edu2(<?php echo $count ?>)"><i class="fas fa-minus"></i></button>     </div>
  </div>
</div>

<?php } ?>


