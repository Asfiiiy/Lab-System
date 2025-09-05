
<link href="../../assets/plugins/select2/css/select2-bootstrap4.css" rel="stylesheet" />
<link href="../../assets/css/bootstrap.min.css" rel="stylesheet">
<?php include("includes/connection.php");
 include "../../assets/plugins/qr/qrlib.php"; 
 $test_id = $_GET['test_id'];
            $query= "SELECT * FROM test WHERE test_id = '$test_id'";
            $run= mysqli_query($connection,$query);
            $row = mysqli_fetch_array($run);
            $id = $row['test_id'];
            $test_name = $row['test_name'];
          ?>
     
          <div class="row">
            <div class="col-md-2 mt-3 text-center">
              <?php  QRcode::png("https://mindgigspk.com/verification.php?id=$id", "generate_temp_qr/qr_temp.png", "Q", "3", 2);
              ?>
              <img src="generate_temp_qr/qr_temp.png?<?php echo $id; ?>" />
            </div>
          </div>

<script type="text/javascript">
  window.onload=function(){
    window.print();
     window.onafterprint = function() {
      window.location.href = 'collect_sample.php';
    } 
  }
</script>