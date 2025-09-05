<?php
include "includes/header.php";
?>

<!DOCTYPE html>
<html>
<head>
	
	<meta content="initial-scale=1, maximum-scale=1,
		user-scalable=0" name="viewport" />
	<meta name="viewport" content="width=device-width" />

	<!-- Datatable plugin CSS file -->
	
</head>

<body>
	<h2>Pagination using jQuery Datatables </h2>

	<!--HTML table with student data-->
	<table class="table table-striped text-center table-bordered table-hover datatable my-only-div-shadow" id="export_table" data-page-length="10">
		<thead >
			 <tr class=" tblheadbgclr" style="background-color:#e6e6e6 ;">
                <!-- <th ><div class="form-check "> -->
                    <!-- <input class="form-check-input " type="checkbox" value="" id="flexCheckDefault"> -->
                   <!-- <span class="pl-2"> Select all</span> -->
                  <!-- </div> -->
                <!-- </th> -->
                <th>MR#</th>
                <th>LAB#</th>
                <th>INVOICE#</th>
                <th>PATIENT</th>
               
                <th>LAB TEMPLATES</th>
                <th>PRICE</th>
                
                <th>CREATED AT</th>
                <th>ACTION</th>
              </tr>
		</thead>
		<tbody>
			 <?php
              $count = 0;
              $query2 ="SELECT c.mr_no,c.id,c.name,i.invoice_id,inv.date, GROUP_CONCAT(i.amount) as amount, GROUP_CONCAT(t.test_name) as test_name FROM invoice_items as i INNER JOIN customer as c on c.id = i.cust_id INNER JOIN test as t on t.test_id =i.test_id INNER JOIN invoice as inv on inv.invoice_id = i.invoice_id GROUP by c.mr_no,c.name,i.invoice_id,inv.date order by i.invoice_id desc";
              $runData = mysqli_query($connection,$query2);
              while($rowData = mysqli_fetch_array($runData)) {
              $count++;
              $mr_no = $rowData['id'];
              $name = $rowData['name'];
              $invoice_id = $rowData['invoice_id'];
              $amount   = $rowData['amount'];
              $test_name   = $rowData['test_name'];
              $date   = $rowData['date'];

            $str = '2013-08-21 20:26:12';
            ?>
			<tr>
                <td><?php echo $mr_no ?></td>
                <td><?php echo $invoice_id ?></td>
                <td><?php echo $invoice_id ?></td>
                <td><?php echo $name ?></td>
               
                <td><?php echo $test_name ?></td>
                <td><?php echo $amount ?></td>
                
                <td><?php echo $date ?></td>
                <td><a href="invoice_print.php?in_id=<?php echo $invoice_id ?>" class="txtcolor txtecnone">print</a></td>
              </tr>
              <?php } ?> 
		</tbody>
	</table>

	<!-- <script>

		/* Initialization of datatable */
		$(document).ready(function() {
			$('#tableID').DataTable({ });
		});
	</script> -->



</body>
 <?php include "includes/footer.php"; ?>
</html>
