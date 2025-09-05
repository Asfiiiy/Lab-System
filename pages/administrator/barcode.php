   <html>
<head>

<?php include("includes/connection.php");
      include 'barcode128.php';

?>
<style>
p.inline {display: inline-block;
    /* border: 1px solid black; */
    /* width: 150px; */


}
span { font-size: 13px;}
</style>
<style type="text/css" media="print">
    @page 
    {
        size: auto;   /* auto is the initial value */
        margin: 0mm;  /* this affects the margin in the printer settings */

    }
</style>
</head>
<body >
	<div style="margin-left: 27%;  ">
		<?php

		$mr_no = $_GET['mr_no'];
            $query= "SELECT i.accession,c.id,c.name FROM invoice_items as i INNER JOIN customer as c on c.id = i.cust_id WHERE i.cust_id = '$mr_no'";
            $run= mysqli_query($connection,$query);
            $row = mysqli_fetch_array($run);
            // $accession = $row['accession'];
            $mr_no = $row['id'];
            $name = $row['name'];

            
         

			echo "<p style='padding:5%; '><span ><b>$name</b></span>".bar128(stripcslashes($mr_no))."</p>";
		

		?>
	</div>
</body>
</html>

<!-- <script type="text/javascript">
  window.onload=function(){
    window.print();
     window.onafterprint = function() {
      window.location.href = 'laboratory-reports.php';
    } 
  }
</script> -->