<?php
include "includes/connection.php";

if(isset($_POST['cust_id']))
{
	$cust_id = $_POST['cust_id'];

	$fetchData= "SELECT SUM(grand_total) AS total FROM invoice WHERE cust_id = '$cust_id'";
	$runData = mysqli_query($connection,$fetchData);
	$rowData = mysqli_fetch_array($runData);

	if($rowData['total'] == '')
	{
		$total   = 0;
	}
	else
	{
		$total   = $rowData['total'];
	}

	$select2 = "SELECT SUM(paid) AS totalPaid FROM customer_payment WHERE customer_id = '$cust_id'";
  $run2 = mysqli_query($connection,$select2);
  $row2 = mysqli_fetch_array($run2);
  if($row2['totalPaid'] == '')
  {
    $totalPaid   = 0;
  }
  else
  {
    $totalPaid    = $row2['totalPaid'];
  }
  $dues = ($total - $totalPaid);


	$data = array('total' => ROUND($total,2), 'paid' => ROUND($totalPaid,2),'remains' => ROUND($dues,2));

	echo json_encode($data);
}
?>