  <?php
include"includes/header.php";
 ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Search Report</title>
</head>
<body>
<div class="container-fluid">
<div class="col-md-3 font-weight-bold m-auto pt-5">
	<div class="form-group">
	<label>Enter MR# / Mobile Number</label>
<input type="text" name="" value="" step="any" placeholder="" autofocus class=" form-control" id="fetch" onkeyup="ajaxCall()">
</div>
</div>


<div class="row">
<div class=" table mt-5" id="showtable">
	 <table class="tbl text-center col-md-11 m-auto" >
              <tr class="tblheadbgclr table-secondary">
              <th>MR#</th>
                <th>INVOICE#</th>
                <th>PATIENT</th>
                <th>LAB TEMPLATES</th>
                <th>PRICE</th>
                <th>CREATED AT</th>
                <th>COLLECTING DATE</th>
                 <th>Action</th>
              </tr>
   </table>
</div>
</div>
</div>
 <?php
include"includes/footer.php";
 ?>
<script>
  function ajaxCall() {
    var fetch = $('#fetch').val();
   
    $.ajax({
      type: 'POST',
      url: 'barcode_report_scan_ajax_new.php',
      data: {
        
        fetch: fetch
      },
      success: function(data) {

        $("#showtable").html(data);

      }
    });
  }
</script>

</body>
</html>