<?php
  include"includes/header.php";

$invoice_id =$_GET['invoice_id'];
$test_id = $_GET['test_id'];
?>


<!-- <?php 

    $alert= "";
        if(isset($_POST['but_update'])){
            if(isset($_POST['update'])){
                foreach($_POST['update'] as $updateid){
 
                    $name = $_POST['name_'.$updateid];
                    $position = $_POST['position_'.$updateid];
                    $office = $_POST['office_'.$updateid];
                    $age = $_POST['age_'.$updateid];
                    $salary = $_POST['salary_'.$updateid];
 
                    if($name !='' && $position != '' ){
                        $updateUser = "UPDATE employee SET 
                            name='".$name."',position='".$position."'
                        WHERE id=".$updateid;
                        mysqli_query($conn,$updateUser);
                    }
                     
                }
                $alert = '<div class="alert alert-success" role="alert">Records successfully updated</div>';
            }
        }
 ?> -->
        <div class='container mt-5 p-5'>
            <!-- <h1>Update Multiple Selected Records using PHP Mysql and Jquery Ajax</h1> -->
            <form method='post' action=''><?php echo $alert; ?>
                <!-- <p><input type='submit' value='Update Selected Records' class="btn btn-success" name='update_item'></p> -->
                <table class="table table-bordered">
                    <tr style='background: whitesmoke;'>
                        <!-- Check/Uncheck All-->
                        <!-- <th><input type='checkbox' id='checkAll' > Check</th> -->
                        <th>Result</th>
                        <th>Unit</th>
                        <th>Test</th>
                        <th>Range</th>
                        <th>Instruction</th>
                    </tr>
                    <?php
    $query2 = "SELECT r.*
    FROM results r
    INNER JOIN test t ON r.test_id = t.test_id
    WHERE r.invoice_id = '$invoice_id' AND r.test_id = '$test_id'";
    $runData = mysqli_query($connection, $query2);

    while ($rowData = mysqli_fetch_array($runData)) {
        $result = $rowData['results'];
        $unit = $rowData['unit'];
        $test = $rowData['test'];
        $range = $rowData['normal_range'];
        $instruction = $rowData['instructions'];

        echo "<tr>";
        echo "<td><input type='text' class='form-control' name='result[]' value='$result'></td>";
        echo "<td><input type='text' class='form-control' name='Unit' value='$unit' readonly></td>";
        echo "<td><input type='text' class='form-control' name='test[]' value='$test' readonly></td>";
        echo "<td><input type='text' class='form-control' name='range' value='$range' readonly></td>";
        echo "<td><input type='text' class='form-control' name='instruction[]' value='$instruction'></td>";
        echo "</tr>";
    }
    ?>  
                </table>

               
      

           <p class="row mt-4 float-right"><input type='submit' value='Update' class="btn btn-info mt-4 mr-2" name='update_item'>
                  <a href=" invoice_item.php?in_id=<?php echo $invoice_id; ?>"  class="btn btn-danger mt-4 mr-4">Cancel</a></p>
        </form>
        </div>
        <?php




if (isset($_POST['update_item'])){
for ($i = 0; $i < count($_POST['result']); $i++){
                // Retrieve the updated values for each row
                $result = mysqli_real_escape_string($connection, $_POST['result'][$i]);
                $instruction = mysqli_real_escape_string($connection, $_POST['instruction'][$i]);
                if (isset($_POST['test'][$i]) && !empty($_POST['test'][$i])){
                    $test = mysqli_real_escape_string($connection, $_POST['test'][$i]);
                    
                    // Define a prepared statement for the update
                    $update = "UPDATE results SET results = ?, instructions = ? WHERE invoice_id = ? AND test = ?";
                    $stmt = mysqli_prepare($connection, $update);
                }
            
                    if ($stmt){
                        // Bind parameters and execute the statement
                        mysqli_stmt_bind_param($stmt, "ssis", $result, $instruction, $invoice_id, $test);
                        $success = mysqli_stmt_execute($stmt);
            
                        if ($success){
                            echo "<!DOCTYPE html>
                            <html>
                              <body>
                                <script>
                                Swal.fire(
                                'Added!',
                                'Updated successfully Now update Your Payment!',
                                'success'
                                ).then((result) => {
                                if (result.isConfirmed) {
                                window.location.href = 'invoice_item.php?in_id=$invoice_id;';
                                }
                                });
                                </script>
                              </body>
                            </html>";
                        } else{
 echo "<!DOCTYPE html>
    <html>
      <body>
        <script>
        Swal.fire(
        'Error!',
        'Not Updated. Please check for errors.',
        'error'
        ).then((result) => {
        if (result.isConfirmed) {
        }
        });
        </script>
        <p>Error: " . mysqli_error($connection) . "</p> <!-- Display the error message -->
      </body>
    </html>";
}
// Close the statement
mysqli_stmt_close($stmt);
                    }
}      
}



        
include"includes/footer.php";
 ?>

  <script type="text/javascript">

    function getAmount(id) {

       
        
    var reg_no = $("#procedure").val();
    $.ajax({
      url: 'procedure_payment_ajax.php',
      type: 'post',
      data: {
        reg_no: reg_no
      },
      dataType: "json",
      success: function(result) {
        $("#amount").val(result.total);
        $("#time").val(result.new_date);
        $("#time").val(result.new_date);
      }
    });
  }
 </script>

