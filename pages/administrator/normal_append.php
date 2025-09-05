<?php
include("includes/connection.php");
include("includes/links.php");

if(isset($_POST['count']))
{
  $count= $_POST['count'];
?>

   <div class="container-fluid">
<div class="row py-1"  id="normal<?php echo $count ?>" >

  <input type="hidden"  name="row[]" value="<?php echo $count ?>">

  <div class="col-1">
      <input type="text" class="form-control shadow" id="test<?php echo $count ?>" name="test1[]" placeholder="test">
    </div>
    <div class="col-1">
      <input type="text" class="form-control shadow" id="result<?php echo $count ?>" readonly name="results1[]" placeholder="results">
    </div>
     <div class="col-1">
      <input type="text" class="form-control shadow" id="unit<?php echo $count ?>" name="unit1[]" placeholder="unit">
    </div>
     <div class="col-5">
      <textarea  class="form-control shadow" id="normal_range<?php echo $count ?>" name="normal_range1[]" placeholder="normal range"></textarea>
        <script>
                        CKEDITOR.replace( 'normal_range1[]' );
                </script>
    </div>
     <div class="col-1">
      <input type="text" class="form-control shadow" id="sub_heading<?php echo $count ?>" name="sub_heading1[]" placeholder="sub heading">
    </div>
    <div class="col-md-1">
                            
     <button type="button" class="btn btn-danger shadow" onclick="remove_edu(<?php echo $count ?>)"><i class="fas fa-minus"></i></button>
     </div>
  </div></div>

<?php } ?>


