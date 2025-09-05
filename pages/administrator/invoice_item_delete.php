<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
   
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.5/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.5/dist/sweetalert2.all.min.js"></script>
    
</head>
<body>
    
</body>
</html>
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once('includes/connection.php');

if (isset($_GET['invoice_id']) && isset($_GET['cust_id']) && isset($_GET['accession_id'])) {

    $invoice_id = $_GET['invoice_id'];
    $cust_id = $_GET['cust_id'];
    $accession_id = $_GET['accession_id'];
    $rate = $_GET['rate'];

    $query_invoice_delete = "DELETE FROM invoice_items WHERE `accession` = '$accession_id' AND `invoice_id` = '$invoice_id'";
    $run_invoice = mysqli_query($connection, $query_invoice_delete);

    if ($run_invoice) {
        
         $check_query = "SELECT * FROM results WHERE `re_accession` = '$accession_id' AND `invoice_id` = '$invoice_id'";
         $run_check_query = mysqli_query($connection,$check_query);
         $num_rows = mysqli_num_rows($run_check_query); 

         if($num_rows == 0){
            $invoice_amount_query = "SELECT sub_total, grand_total, paid FROM invoice WHERE invoice_id='$invoice_id' AND cust_id='$cust_id'";
            $run_invoice_amount_query = mysqli_query($connection, $invoice_amount_query);
            while ($invoice_amount_queryRow = mysqli_fetch_array($run_invoice_amount_query)) {
                $sub_total = $invoice_amount_queryRow['sub_total'];
                $grand_total = $invoice_amount_queryRow['grand_total'];
                $paid = $invoice_amount_queryRow['paid'];
            }

            $new_sub_total = $sub_total - $rate;
            $new_grand_total = $grand_total - $rate;
            $new_paid = $paid - $rate;

            $invoice_update = "UPDATE invoice SET sub_total='$new_sub_total', grand_total='$new_grand_total', paid='$new_paid' WHERE invoice_id='$invoice_id' AND cust_id='$cust_id'";
            $run_invoice_update = mysqli_query($connection, $invoice_update);

            if ($run_invoice_update) {
                echo "<!DOCTYPE html>
                <html>
                  <body>
                    <script>
                    Swal.fire(
                    'Deleted!',
                    'Test Item Deleted Successfully',
                    'success'
                    ).then((result) => {
                    if (result.isConfirmed) {
                    window.location.href = 'invoice_item.php?in_id=$invoice_id';
                    }
                    });
                    </script>
                  </body>
                </html>";
            } else {
                echo "<!DOCTYPE html>
                <html>
                  <body>
                    <script>
                    Swal.fire(
                    'Error!',
                    'Something is wrong!!',
                    'warning'
                    ).then((result) => {
                    if (result.isConfirmed) {
                    window.location.href = 'invoice_item.php?in_id=$invoice_id';
                    }
                    });
                    </script>
                  </body>
                </html>";
            }

         }else{
            $query_result_delete = "DELETE FROM results WHERE `re_accession` = '$accession_id' AND `invoice_id` = '$invoice_id'";
            $run_result = mysqli_query($connection, $query_result_delete);
            if ($run_result) {//

                $invoice_amount_query = "SELECT sub_total, grand_total, paid FROM invoice WHERE invoice_id='$invoice_id' AND cust_id='$cust_id'";
                $run_invoice_amount_query = mysqli_query($connection, $invoice_amount_query);
                while ($invoice_amount_queryRow = mysqli_fetch_array($run_invoice_amount_query)) {
                    $sub_total = $invoice_amount_queryRow['sub_total'];
                    $grand_total = $invoice_amount_queryRow['grand_total'];
                    $paid = $invoice_amount_queryRow['paid'];
                }
    
                $new_sub_total = $sub_total - $rate;
                $new_grand_total = $grand_total - $rate;
                $new_paid = $paid - $rate;
    
                $invoice_update = "UPDATE invoice SET sub_total='$new_sub_total', grand_total='$new_grand_total', paid='$new_paid' WHERE invoice_id='$invoice_id' AND cust_id='$cust_id'";
                $run_invoice_update = mysqli_query($connection, $invoice_update);
    
                if ($run_invoice_update) {
                    echo "<!DOCTYPE html>
                    <html>
                      <body>
                        <script>
                        Swal.fire(
                        'Deleted!',
                        'Test Item Deleted Successfully',
                        'success'
                        ).then((result) => {
                        if (result.isConfirmed) {
                        window.location.href = 'invoice_item.php?in_id=$invoice_id';
                        }
                        });
                        </script>
                      </body>
                    </html>";
                } else {
                    echo "<!DOCTYPE html>
                    <html>
                      <body>
                        <script>
                        Swal.fire(
                        'Error!',
                        'Something is wrong!!',
                        'warning'
                        ).then((result) => {
                        if (result.isConfirmed) {
                        window.location.href = 'invoice_item.php?in_id=$invoice_id';
                        }
                        });
                        </script>
                      </body>
                    </html>";
                }
    
            } else {
                echo "<!DOCTYPE html>
                <html>
                  <body>
                    <script>
                    Swal.fire(
                    'Error!',
                    'Something is wrong!!',
                    'warning'
                    ).then((result) => {
                    if (result.isConfirmed) {
                    window.location.href = 'invoice_item.php?in_id=$invoice_id';
                    }
                    });
                    </script>
                  </body>
                </html>";
            }
         }

    } else {
        echo "<!DOCTYPE html>
        <html>
          <body>
            <script>
            Swal.fire(
            'Error!',
            'Something is wrong!!',
            'warning'
            ).then((result) => {
            if (result.isConfirmed) {
            window.location.href = 'invoice_item.php?in_id=$invoice_id';
            }
            });
            </script>
          </body>
        </html>";
    }

}
?>
