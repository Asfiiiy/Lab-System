  <?php
include "includes/header.php";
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
                
            </div>
        </div><!-- /row2 -->

       <!--  <div class="row pt-3">
            

            <div class="col-md-2">

                    <div class="input-group  shadow patientrdus1 patientrdus">
                    <input type="search" class="form-control patientrdus" placeholder="Search by Name.." aria-label="Username" aria-describedby="basic-addon1" onkeyup="myFunction()" id="myInput">
                    <div class="input-group-prepend ">
                      <span class="input-group-text navbarcolor text-white  patientrdus1" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
                    </div>
                    </div>
                 </div>
            
        </div> -->
        
        <!-- table  -->
<div class="row pt-5 container m-auto mt-5">
    <div class="col">
         
<?php
// $gett="3600";

// $dateee = date('Y-m-d H:i:s');
// echo $dateee."<br>";

  
//     $ss =date( "Y-m-d H:i:s", strtotime( $dateee ) + $gett );
//     echo $ss;


   
?>
         <table id="tableID" class="display table table-bordered" style="width:100%">
    <thead>
       <tr class=" tblheadbgclr" style="background-color:#e6e6e6 ;">
                <!-- <th ><div class="form-check "> -->
                    <!-- <input class="form-check-input " type="checkbox" value=""  id="flexCheckDefault"> -->
                   <!-- <span class="pl-2"> Select all</span> -->
                  <!-- </div> -->
                <!-- </th> -->
                <th>Procedure</th>
                <th>Description</th>
                <th>Rate</th>
                <th>Collection Date/Time</th>
                <th style="width:220px;">ACTION</th>
              </tr>
    </thead>
    <tbody>
       <?php
              $count = 0;

              $in_id = $_GET['in_id'];

              $query2 ="SELECT * FROM invoice_items as i inner join test as t on t.test_id = i.test_id where invoice_id = $in_id ";
              $runData = mysqli_query($connection,$query2);
              while($rowData = mysqli_fetch_array($runData)) {
              $count++;

              
              $item_id = $rowData['item_id']; 
              $test_name = $rowData['test_name'];
              $test_id = $rowData['test_id'];
              $cust_id = $rowData['cust_id'];
              $test_accession_id = $rowData['accession'];
              $description = $rowData['description'];
              $rate = $rowData['rate'];
              $collection_date = $rowData['collection_date'];
            

            $str = '2013-08-21 20:26:12';
            ?>
      <tr>

                <td><?php echo $test_name ?></td>
                <td><?php echo $description ?></td>
                <td><?php echo $rate ?></td>
                <td><?php echo $collection_date ?></td>
               
                <td>
                  <a href="invoice_item_edit.php?item_id=<?php echo $item_id; ?>" class="mt-1 btn btn-success shadow btn-sm title" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                  <a href="invoice_item_result_edit.php?invoice_id=<?php echo $in_id;?>&test_id=<?php echo $test_id?>" class="mt-1 btn btn-primary shadow btn-sm title" title="Result Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                  <a href="invoice_add_image.php?invoice_id=<?php echo $in_id;?>&test_id=<?php echo $test_id?>&cust_id=<?php echo $cust_id;?>" class="mt-1 btn btn-primary shadow btn-sm title" title="Add Image"><i class="fas fa-image"></i> Add Image</a>
                  <a href="invoice_item_delete.php?invoice_id=<?php echo $in_id;?>&cust_id=<?php echo $cust_id?>&accession_id=<?php echo $test_accession_id;?>&rate=<?php echo $rate;?>" class="mt-1 btn btn-danger shadow btn-sm title" title="Delete"><i class="fas fa-trash"></i></a>

                  <!-- <a class="mt-1 btn btn-primary shadow btn-sm title"  title="Print" href="#" class="txtcolor txtecnone"><i class="fa-solid fa-print"></i></a> --></td>
              </tr>
              <?php } ?> 
    </tbody>
  </table>
  <a style="float:right; height:30px; width:100px; font-size:15px;" href="invoice_item_add_new.php?in_id=<?php echo $in_id; ?>&item_id=<?php echo $item_id;?>" class="mt-1 btn btn-primary shadow btn-sm title" title="Add New"><i class="fa-solid fa fa-plus"></i> Add New</a>


  <form action="" method="Post" >

      <?php 
            $query342 ="SELECT *,sum(iv.rate) as sub from invoice_items as iv inner join invoice as i on i.invoice_id = iv.invoice_id where i.invoice_id =$in_id ";
              $runData232 = mysqli_query($connection,$query342);
              $rowData232 = mysqli_fetch_array($runData232);

              // $sub_total = $rowData232['sub_total'];



              $sub_total = $rowData232['sub'];
              $discount = $rowData232['discount'];
              $paid = $rowData232['paid'];
              $due = $rowData232['due'];
              $grand_total = $rowData232['grand_total'];

               // $grand_total = $sub_total - $discount;
               ?>
    <div class=" row font-weight-bold" style="float:right;">
    </div>
  </div>
  <div class="add_data"></div>

    <div class=" row m-auto py-4 font-weight-bold">
              <div class="col-md-1"></div>

              <div class="col-md-2">
                <label>Sub Total</label>
            <input type="text" step="any" class="form-control shadow" name="sub_total"  id="sub_total"  value="<?php echo  $sub_total ?>" readonly>
             </div>

             <div class="col-md-2">
                <label><span class="text-danger">*</span> Discount</label>
            <input type="text" step="any" class="form-control shadow" name="discount"  id="discount"  value="<?php echo  $discount ?>" onkeyup="getdiscount()" required>
          </div>

           <div class="col-md-2">
                <label>Grand Total</label>
            <input type="text" step="any" class="form-control shadow" name="grand_total"  id="grand_total"  value="<?php echo  $grand_total ?>" readonly>
          </div>

           <div class="col-md-2">
                <label><span class="text-danger">*</span> Paid</label>
            <input type="text" step="any" class="form-control shadow" name="paid"  id="paid"  value="<?php echo  $paid ?>" onkeyup="getdues()" required>
          </div>

           <div class="col-md-2">
                <label>Due</label>
            <input type="text" step="any" class="form-control shadow" name="due"  id="due"  value="<?php echo  $due ?>" readonly>
          </div>   
          <p class="row mt-4"><input type='submit' value='Update' class="btn btn-info mt-4 mr-2" name='update_price'>
                  <a href=" invoice_detail.php"  class="btn btn-danger mt-4 mr-4">Cancel</a></p>
          </div> 
    </form>      
    
    </div>
</div>
<!-- /table  -->
     
          
        </div>
    </div><!-- /col -->

       </div><!-- /row head-->
    </div> <!-- c/ontainer-fluid -->
    

<?php

 if (isset($_POST['update_price'])) {

          $sub_total = $_POST['sub_total'];
          $discount = $_POST['discount'];
          $grand_total = $_POST['grand_total'];
          $paid = $_POST['paid'];
          $due = $_POST['due'];


             $update2 = "UPDATE `invoice` SET  `sub_total`='$sub_total', `discount`='$discount', `grand_total`='$grand_total', `paid`='$paid', `due`='$due' WHERE invoice_id = '$in_id'";

              $run = mysqli_query($connection, $update2);

              if($run) {

                $update22 = "UPDATE `customer_payment` SET `paid`='$paid' WHERE invoice_id = '$in_id'";
              $run2 = mysqli_query($connection, $update22);


        echo "<!DOCTYPE html>
        <html>
          <body>
            <script>
            Swal.fire(
            'Added!',
            'Updated successfully!',
            'success'
            ).then((result) => {
            if (result.isConfirmed) {
            window.location.href = 'invoice_detail.php';
            }
            });
            </script>
          </body>
        </html>";
        }
        else
        {
        echo "<!DOCTYPE html>
        <html>
          <body>
            <script>
            Swal.fire(
            'Error !',
            'Not Updated',
            'error'
            ).then((result) => {
            if (result.isConfirmed) {
            }
            });
            </script>
          </body>
        </html>";
        }

        }



include"includes/footer.php";
 ?>

<script>
  let reorderid=1;
function orderRow() {
reorderid++;
$.ajax({
url: 'invoice_append.php',
method: 'POST',
data: {
count: reorderid
},
success(data) {
    
    
$('.add_data').append(data);
  $('.form-control-chosen').chosen({


  });
}
});
}
function update_price(id){

}
//*********************************** */
 function getdiscount()
  {
    var oldDues = parseFloat($('#sub_total').val());
    var newPaid = parseFloat($('#discount').val());
    if($('#discount').val() == '')
    {
      newPaid = 0;
    }
    $("#grand_total").val((oldDues-newPaid));
  }
</script> 

<script>
 function getdues()
  {
    var oldDues = parseFloat($('#grand_total').val());
    var newPaid = parseFloat($('#paid').val());
    if($('#paid').val() == '')
    {
      newPaid = 0;
    }
    $("#due").val((oldDues-newPaid));
  }
</script> 




</body>
</html>
