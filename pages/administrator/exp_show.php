<?php
include"includes/header.php";
$tomorrow_timestamp = strtotime("+ 1 day");
 ?>
<div class="content-header">
  <div class="container-fluid">
    <div class="row">
      <!-- left column -->
      <div class="col-md-12">
        <!-- general form elements -->
        <div class="card card-dark my-only-div-shadow" class="text-center">
          <div class="card-header">
          </div>
          <br>

          <!-- /.card-header -->
          <div class="card-body table-responsive">
            <section class="content">
              <div class="row">
                <div class="col-md-12 text-center">
                  <h3>Date Wise Report for Expenses</h3>
                </div>
              </div>
              <hr>
              <div class="row">
                <div class="col-md-2">
                  <div class="form-group">
                    <label><b>Date From</b></label>
                    <input type="date" id="from" name="from" value="<?php echo date('Y-m-d'); ?>" class="form-control" max="<?php echo date('Y-m-d'); ?>" onchange="ajaxCall()" required>
                  </div>
                </div>
                <div class="col-md-2">
                  <div class="form-group">
                    <label><b>Date To</b></label>
                    <input type="date" name="to" id="to" value="<?php echo date('Y-m-d', strtotime("+ 1 day")); ?>" class="form-control" max="<?php echo date('Y-m-d'); ?>"  onchange="ajaxCall()" required>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <!-- <label><b>Product</b></label> -->
                    <select id="productId" onchange="ajaxCall()" hidden class="form-control select2" required>
                      <option value="all">All</option>
                      <?php
                      $run_items = mysqli_query($connection, "SELECT c.id, c.name FROM customer AS c ");
                      while ($row1 = mysqli_fetch_array($run_items)) {

                        $product_id = $row1['id'];
                        $product_title = $row1['name'];
                        echo "<option value='$product_id'>$product_title</option>";
                      } ?>
                    </select>
                  </div>
                </div>
              </div>
              <div id="mainDiv" class="row">
                <div class="col-lg-12">
                  <button type="button" hidden class="btn btn-success shadow mb-4" onclick="export_all()">Export To CSV</button>
                  <div class="panel ">
                    <div class="panel-body">
                      <div class="table-responsive" id="ajaxData">
                      </div>
                    </div>
                  </div>
                </div>

              </div>

            </section>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php
include"includes/footer.php";
 ?>
 
<script type="text/javascript">
  document.onkeyup = function(e) {
    if (e.which == 27) {
      window.location.href = "dashboard.php";
      e.preventDefault();
      e.stopPropagation();
    }
  };

  function export_all() {
    $('.data_table').DataTable().destroy();
    $("#export_table").tableHTMLExport({
      type: 'csv',
      filename: 'Purchase Date Report_' + Math.floor((Math.random() * 10000000) + 1) + '.csv',
    });
    $('#export_table').DataTable();
  }
</script>
<script>
  function ajaxCall() {
    var from = $('#from').val();
    var to = $('#to').val();
    var productId = $('#productId').val();

    $.ajax({
      type: 'POST',
      url: 'exp_ajax.php',
      data: {
        sale_from: from,
        sale_to: to,
        productId: productId
      },
      success: function(data) {

        $("#ajaxData").html(data);

      }
    }).done(function() {
      $(".data_table").DataTable();
      autoCall();
    });
  }
  window.onload = function() {
    ajaxCall();
  }

  function autoCall() {
    calculateTotal();
    calculatePrice();
    funcRemain();
    calculateQuantity();
  }

  function calculateTotal() {
    var sum = 0;
    //iterate through each td based on class and add the values
    $(".total").each(function() {
      var value = $(this).text();
      //add only if the value is number
      if (!isNaN(value) && value.length != 0) {
        sum += parseFloat(value);
      }
    });
    $('.sumTotal').text(sum);
  }

  function calculatePrice() {
    var sum = 0;
    //iterate through each td based on class and add the values
    $(".price").each(function() {
      var value = $(this).text();
      //add only if the value is number
      if (!isNaN(value) && value.length != 0) {
        sum += parseFloat(value);
      }
    });
    $('.sumprice').text(sum);
  }

  function funcRemain() {
    var sum = 0;
    //iterate through each td based on class and add the values
    $(".remainAmount").each(function() {
      var value = $(this).text();
      //add only if the value is number
      if (!isNaN(value) && value.length != 0) {
        sum += parseFloat(value);
      }
    });
    $('.remainingAmount').text(sum);
  }

  function calculateQuantity() {
    var sum = 0;
    //iterate through each td based on class and add the values
    $(".quantity").each(function() {
      var value = $(this).text();
      //add only if the value is number
      if (!isNaN(value) && value.length != 0) {
        sum += parseFloat(value);
      }
    });
    $('.sumQuantity').text(sum);
  }
</script>
<script>
  function deleteData(id) {
    var exp_id = $("#exp_id" + id).val();
    var pathImg = $("#pathImg" + id).val();
    Swal.fire({
      title: 'Are you sure?',
      text: "To delete the selected record !",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        window.location.href = "exp_show.php?deletId=" + exp_id + "&pathImg=" + pathImg;
      }
    });

  }
</script>
<?php
 if(isset($_GET['deletId']))
 {
 $id = $_GET['deletId'];
 $path = $_GET['pathImg'];
 @unlink($path);
  $delete = "DELETE FROM expenses WHERE id = '$id'";
  $run = mysqli_query($connection, $delete);
  if($run)
  {
    echo "<!DOCTYPE html>
      <html>
        <body> 
        <script>
        Swal.fire(
          'Deleted !',
          'The selected record has been deleted',
          'success'
        ).then((result) => {
          if (result.isConfirmed) {
             window.location.href= 'exp_show.php';
          }
        });
        </script>
        </body>
      </html>";
  }
}
?>