 <?php
  include "includes/header.php";
$invoice_id = intval($_GET['invoice_id']);
$test_id = intval($_GET['test_id']);
$cust_id = intval($_GET['cust_id']);

$count_query = "SELECT COUNT(id) AS c_id FROM test_images WHERE invoice_id='$invoice_id' AND test_id='$test_id'";
$run_count_query = mysqli_query($connection,$count_query);
$rowData1 = mysqli_fetch_array($run_count_query);
$iscount = $rowData1['c_id'];

if($iscount>0){
    $image_query = "SELECT target_file FROM test_images WHERE invoice_id='$invoice_id' AND test_id='$test_id'";
    $run_image_query = mysqli_query($connection,$image_query);
    $rowData = mysqli_fetch_array($run_image_query);
    $test_image = $rowData['target_file'];
    ?>
    <div class="container">
        <div class="row">
            <div class="col-md-10 col-sm-12">
            <img src="<?php echo $test_image;?>" style="width:100%; height:400px;" class="img-fluid" alt="Responsive Image">
            </div>
            <div class="col-md-2 col-sm-12">
                <div>
                <button type="button" class="btn btn-warning" id="deleteButton"><i class="fas fa-trash-alt"></i> Delete</button>
                </div>
                <br>
                <div>
                <button type="button" class="btn btn-primary" onclick="redirectToAnotherPage()"><i class="fas fa-times"></i> Cancel</button>
                </div>
            </div>
        </div>
    </div>
<?php
}else {?>
  
  <div class="container">
    <div class="row">
        <div class="col-md-12"><h2>Add Image</h2></div><br><br><br>
        <div class="col-md-12">
            <div class="row">
        <div class="col-md-2"> 
                    <div class="form-group">
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
       <b> Select Image to Upload:</b><br>
        <input type="file" name="image" id="image" onchange="previewImage()">
        <input type="hidden" name="cust_hidden" value="<?php echo $cust_id;?>">
        <input type="hidden" name="test_hidden" value="<?php echo $test_id;?>">
        <input type="hidden" name="invoice_hidden" value="<?php echo $invoice_id;?>">
        <br>
        <br>
        <br>
        <br>
        <input type="submit" class="btn btn-primary" value="Upload Image" style="width:150px;" name="submit">
    </form>
    <script type="text/javascript">
        function previewImage() {
            var preview = document.querySelector('#preview');
            var file = document.querySelector('input[type=file]').files[0];
            var reader = new FileReader();

            reader.onloadend = function () {
                preview.src = reader.result;
            }

            if (file) {
                reader.readAsDataURL(file);
            } else {
                preview.src = "";
            }
        }
    </script>
  </div>
                    </div>
                    <div class="col-md-3"></div>
                    <div class="col-md-7"> <img id="preview" src="#" alt="Image Preview" style="width:600px; height:400px; margin-top:-50px;"></div>
        </div>
        </div>
        </div>
</div>
 <?php
 include "includes/footer.php";
 ?>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["submit"])) {

    $invoice1 = $_POST['invoice_hidden'];
    $test1 = $_POST['test_hidden'];
    $cust1 = $_POST['cust_hidden'];

    $target_dir = "images/";
    $unique_id = uniqid();

    $file_extension = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
    $target_file = $target_dir . $unique_id . '.' . $file_extension;

    $check_query = "SELECT * FROM test_images WHERE test_id = '$test_id'";
    $result = $connection->query($check_query);

    if ($result->num_rows > 0) {
        echo '<script>
            Swal.fire({
                icon: "warning",
                title: "Oppps...",
                text: "Image already uploaded for this Test.",
                showCancelButton: false,
                confirmButtonText: "OK"
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "complete-test.php";
                }
            });
             </script>';
    } else {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $sql = "INSERT INTO `test_images`(`user_id`, `invoice_id`, `test_id`, `target_file`) VALUES ('$cust1','$invoice1','$test1','$target_file')";
            $run_sql = mysqli_query($connection, $sql);
            if ($run_sql) {
                echo '<script>
                    Swal.fire({
                        icon: "success",
                        title: "Success!",
                        text: "Image uploaded successfully",
                        showCancelButton: false,
                        confirmButtonText: "OK"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "complete-test.php";
                        }
                    });
                </script>';
            } else {
                echo '<script>
                    Swal.fire({
                        icon: "error",
                        title: "Oops...",
                        text: "Error uploading image: ' . $connection->error . '",
                        showCancelButton: false,
                        confirmButtonText: "OK"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "invoice_add_image.php?invoice_id=' . $invoice_id . '&test_id=' . $test_id . '&cust_id=' . $cust_id . '";
                        }
                    });
                </script>';
            }
        } else {
            echo '<script>
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "Sorry, there was an error uploading your file."
                });
            </script>';
        }
    }
}

}

?>
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script>
    
    $(document).ready(function() {
      $('#deleteButton').click(function() {

        var invoice_id = <?php echo $invoice_id; ?>;
        var test_id = <?php echo $test_id; ?>;
        $.ajax({
          type: 'POST',
          url: '<?php echo $_SERVER["PHP_SELF"]; ?>', 
          data: {
            invoice_id: invoice_id,
            test_id: test_id
          },
          success: function(response) {
            alert('Item deleted successfully!');
            window.location.href = 'invoice_item.php?in_id=<?php echo $invoice_id;?>';
          },
          error: function(xhr, status, error) {
            console.error(xhr.responseText);
            alert('Error occurred while deleting item.');
          }
        });
      });
    });

    function redirectToAnotherPage() {
      window.location.href = 'invoice_item.php?in_id=<?php echo $invoice_id;?>';
    }

</script>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['invoice_id']) && isset($_POST['test_id'])) {
    $invoice_id1 = $_POST['invoice_id'];
    $test_id1 = $_POST['test_id'];
    
    $delete_query = "DELETE FROM test_images WHERE invoice_id='$invoice_id1' AND test_id='$test_id1'";
    $run_delete_query=mysqli_query($connection,$delete_query);
    if($run_delete_query){
        echo "deleted successfully.";
        exit;
    }else{
        echo "Error! Try Again";
        exit;
    }
}
?>


