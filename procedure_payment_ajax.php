  <?php
include("includes/connection.php");


if(isset($_POST['reg_no']))
{
  $reg_no = $_POST['reg_no'];
   $select1 = "SELECT `price` as Balance,rep_time_period FROM `test` as tl WHERE tl.test_id = '$reg_no'";

  $run1 = mysqli_query($connection,$select1);
                
  $countRow = mysqli_num_rows($run1);
  if($countRow != '0' OR $countRow != 0)
  {
    $row = mysqli_fetch_array($run1);
    if($row['Balance'] == '')
    {
      $Balance = 0;
    }
    else
    {
      $Balance = $row['Balance'];
      $final_Amount = $Balance;
    }
  }
 else
  {
    $final_Amount = 0;
  }



  $time_get =$row['rep_time_period'];

$current_date = date('Y-m-d H:i:s');


    $new_date =date( "Y-m-d H:i:s", strtotime( $current_date ) + $time_get  );
 

  $data = array('total' => $final_Amount, 'new_date' => $new_date , 'current_date' => $current_date);
  echo json_encode($data);
}
?>