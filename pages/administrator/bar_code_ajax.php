   <html>
<head>

<?php include("includes/connection.php");
      include 'barcode128.php';

?>
<style>
p.inline {display: inline-block;}
span { font-size: 13px;}
</style>
<style type="text/css" media="print">
    @page 
    {
        size: auto;   /* auto is the initial value */
      /*   margin: 0mm; */  /* this affects the margin in the printer settings */

    }
    @media print {
  p {page-break-inside: avoid;}
}
</style>
</head>
<body >
  <div style="margin-left: 29%; margin-top: 15% page-break-after:always;">
    <?php
$mr_no = $_GET['mr_no'];
            $query= "SELECT i.accession,c.id,c.name FROM invoice_items as i INNER JOIN customer as c on c.id = i.cust_id WHERE i.cust_id  = '$mr_no' and test_id !=0";
            $run= mysqli_query($connection,$query);
            while($row = mysqli_fetch_array($run)){
            $name = $row['name'];
            $mr_no = $row['id'];
            $accession = $row['accession'];
         

  echo "<p style='padding:5%; ' ><span ><b>$name</b></span>".bar128(stripcslashes($mr_no))."</p> ";

}
    ?>
  </div>
</body>
</html>

<script type="text/javascript">
  window.onload=function(){
    window.print();
    //  window.onafterprint = function() {
    //   window.location.href = 'laboratory-reports.php';
    // } 
  }
</script>