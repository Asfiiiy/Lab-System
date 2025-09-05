<?php
include"includes/header.php";
 date_default_timezone_set("Asia/Karachi");
 ?>
<style>
    /* TABLE*/
table {
  border-collapse: collapse;
  border-spacing: 0;
  width: 100%;
  border: 1px solid #ddd;
}

th, td {
  text-align: left;
  padding: 8px;
}


body{
    font-size: small;
}

  
</style>



     <div class="container-fluid">
       
       <div class="row"><!-- row head -->
      <div class="col-md"><!-- col -->
        <div class="row"><!-- row2 for Print EDIT PRICES Add New Tamplate-->
            <div class="col-sm patientcent">
          <!--   <button class="btn navbarcolor text-white">Print&nbsp; <i class="fa-solid fa-print"></i></button>
                <button class="btn navbarcolor text-white">EDIT PRICES</button> -->
                <a href="invoice.php" class="btn  navbarcolor text-white "> Add Invoice +</a>
            </div>
        </div><!-- /row2 -->

        <div class="row pt-3">
            

            <div class="col-md-2">

                    <div class="input-group  shadow patientrdus1 patientrdus">
                    <input type="search" class="form-control patientrdus" placeholder="Search by Name.." aria-label="Username" aria-describedby="basic-addon1" onkeyup="myFunction()" id="myInput">
                    <div class="input-group-prepend ">
                      <span class="input-group-text navbarcolor text-white  patientrdus1" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
                    </div>
                    </div>
                 </div>
            
        </div>
        
        <!-- table  -->
<div class="row pt-5">
    <div class="col">
         
<?php
// $gett="3600";

// $dateee = date('Y-m-d H:i:s');
// echo $dateee."<br>";

  
//     $ss =date( "Y-m-d H:i:s", strtotime( $dateee ) + $gett );
//     echo $ss;


   
?>
         <table id="tableID" class="display" style="width:100%">
    <thead>
       <tr class=" tblheadbgclr" style="background-color:#e6e6e6 ;">
                <!-- <th ><div class="form-check "> -->
                    <!-- <input class="form-check-input " type="checkbox" value="" id="flexCheckDefault"> -->
                   <!-- <span class="pl-2"> Select all</span> -->
                  <!-- </div> -->
                <!-- </th> -->
                
                <th>LAB#</th>
                <th>INVOICE#</th>
                <th>MR#</th>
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
              $query2 ="SELECT c.mr_no,c.id,c.name,i.invoice_id,inv.date, GROUP_CONCAT(i.amount) as amount, GROUP_CONCAT(t.test_name) as test_name FROM invoice_items as i INNER JOIN customer as c on c.id = i.cust_id INNER JOIN test as t on t.test_id =i.test_id INNER JOIN invoice as inv on inv.invoice_id = i.invoice_id GROUP by c.mr_no,c.name,i.invoice_id,inv.date order by i.invoice_id desc limit 700";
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
                
                <td><?php echo $invoice_id ?></td>
                <td><?php echo $invoice_id ?></td>
                <td><?php echo $mr_no ?></td>

                <td><?php echo $name ?></td>
               
                <td><?php echo $test_name ?></td>
                <td><?php echo $amount ?></td>
                
                <td><?php echo date('g:i A, l - d M Y', strtotime($date)) ?></td>
                <td>
                  <a href="invoice_item.php?in_id=<?php echo $invoice_id; ?>" class="mt-1 btn btn-success shadow btn-sm title" title="Edit"><i class="fa-solid fa-pen-to-square">Edit</i></a>

                  <a class="mt-1 btn btn-primary shadow btn-sm title"  title="Print" href="print.php?in_id=<?php echo $mr_no; ?>" class="txtcolor txtecnone"><i class="fa-solid fa-print">Print</i></a>

                  <a href="" onclick="Data_Ajax1(<?php echo $invoice_id ?>)"  title="Payment details" class="mt-1 btn btn-warning shadow btn-sm title " data-toggle="modal" data-target="#exampleModal"><i class=" fa-solid fa-circle-info">Payment</i></a>

                  <a class="mt-1 btn btn-success shadow btn-sm title"  title="Print without Header" href="print_without_header.php?in_id=<?php echo $mr_no; ?>" class="txtcolor txtecnone"><i class="fa-solid fa-print"> Print H</i></a> 
                  <a href="proforma.php?in_id=<?php echo $invoice_id; ?>" class="mt-1 btn btn-info shadow btn-sm title" title="Edit">🅿️<i class="fa-solid fa-p"></i></a>

                  <a class=" mt-1 btn btn-sm btn-danger shadow text-white" title="Delete" onclick="deleteData1(<?php echo $invoice_id ?>)"><i class="fa-solid fa-trash-can">🗑️</i></a>
          <!--        
<a href="proforma.php?in_id=<?php echo $invoice_id; ?>" class="mt-1 btn btn-primary shadow btn-sm title" title="Proforma"><i class="fa-solid fa-pen-to-show"></i>Proforma</a>
-->
                </td>
              </tr>
              <?php } ?> 
    </tbody>
  </table>
   
          
          
    </div>
</div>
<!-- /table  -->
     
          
        </div>
    </div><!-- /col -->

       </div><!-- /row head-->
    </div> <!-- c/ontainer-fluid -->



    
    

<?php
include"includes/footer.php";
 ?>
<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> -->

<script>
  function deleteData1(id) {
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
        window.location.href = "invoice_detail.php?deleteId1=" + id;

      }
    });
  }
</script>
<?php
 if(isset($_GET['deleteId1']))
 {
 $id = $_GET['deleteId1'];


  $delete = "DELETE FROM invoice WHERE invoice_id = '$id'";
  $run = mysqli_query($connection, $delete);


  if($run)
  {

      $query28 = "DELETE FROM invoice_items WHERE invoice_id = '$id'";
      $run28 = mysqli_query($connection, $query28);


      $query29 = "DELETE FROM results WHERE invoice_id = '$id'";
      $run29 = mysqli_query($connection, $query29);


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
             window.location.href= 'invoice_detail.php';
          }
        });
        </script>
        </body>
      </html>";
  }
}
?>

 <script type="text/javascript">
    function Data_Ajax1(SallerId) {
        $.ajax({
            method: 'POST',
            url: 'payment_details.php',
            data: {
                saller_id: SallerId
            },
            dataType: "html",
            success: function(result) {
                // alert(result);
                $(".modal-content").html(result);

            }
        });
    }
    </script>



  <script>

    /* Initialization of datatable */
    $(document).ready(function() {
      $('#tableID').DataTable({ 

      order: [[0, 'desc']], });
    });
  </script>
</body>
</html>


    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content ">
                <div class="modal-header ">
                    <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>
        </div>
    </div>