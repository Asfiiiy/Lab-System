<?php
include"includes/connection.php";
include "assets/plugins/qr/qrlib.php"; 

$in_id = $_GET['in_id'];

 $fetchData = "SELECT c.name,c.id,c.year,c.mobile,c.mr_no,c.sex,i.date,i.invoice_id,i.paid,i.due,i.grand_total FROM customer as c INNER JOIN invoice as i on i.cust_id = c.id INNER JOIN invoice_items as ins on ins.invoice_id = i.invoice_id WHERE i.cust_id = '$in_id'";
              $runData = mysqli_query($connection, $fetchData);
              $rowData = mysqli_fetch_array($runData);

              $invoice_id = $rowData['invoice_id'];
              $name = $rowData['name'];
              $mobile = $rowData['mobile'];
              $mr_no = $rowData['id'];
              $sex = $rowData['sex'];
              $date = $rowData['date'];
              $year = $rowData['year'];
              $paid = $rowData['paid'];
              $due = $rowData['due'];
              $grand_total = $rowData['grand_total'];


              $splitTimeStamp = explode(" ",$date);
              $daten = $splitTimeStamp[0];
              $timen = $splitTimeStamp[1];


 ?>

 <html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/app.css">
    <title>Online Report</title>
</head>
<body>
<div class="container card shadow  mt-5 bg-light">
<div class="container shadow">
       <!-- print  -->
       <div class="row ">
    
           <div class="col-md text-center"><img src="images/logo.jpeg" style="height: 5rem; width= 2rem; " alt=""></div>
       </div>
       <!------------------------------ page text ---------------------------- -->

       <div class="row pl-5 pdingtop">
  
  <div class="col">
    <div class="row">
    <div class="col"><p for="">Patient Name : <?php echo $name; ?></p></div>
  </div>
  <div class="row">
    <div class="col"><p for="">Patient-ID : <?php echo $mr_no; ?></p></div>
  </div>
  <div class="row">
    <div class="col"><p for="">Age : <?php echo $year; ?></p></div>
  </div>
  <div class="row">
    <div class="col"><p for="">Gender : <?php echo $sex; ?></p></div>
  </div> 
</div>
  <div class="col">
   
  <div class="row">
    <div class="col"><p for="">Mobile : <?php echo $mobile; ?></p></div>
  </div> 
  <div class="row">
    <div class="col"><p for="">Registration Date : <?php echo date('d M Y', strtotime($daten)); ?></p></div>
  </div> 
   <div class="row">
    <div class="col"><p for="">Registration Time : <?php echo date('g:i A', strtotime($timen)); ?></p></div>
  </div> 
  
  </div>
  
 
<!--  <div class="col text-center ">
 
     
              <img src="generate_temp_qr/qr_temp.png?<?php echo $invoice_id; ?>" />
    </div> -->
</div>
   <!-- table  -->
   <div class="row  pt-5 mt-5">
    <div class="col-sm-12 mr-4">
        <div class="  " style="margin-right: -10px;">
            <table class="text-center table "style="overflow-x:auto;" >


              <thead>
              <tr class=" table-secondary">
                <th>S.No</th>
                <th>Test</th>
                <th>Price</th>
                <th>collection Date</th>
                <th>Print</th>
              
              </tr>
              </thead>

               <?php
              $count = 0;
              $query9 ="SELECT t.test_name,i.amount,i.collection_date,i.accession,i.status FROM invoice_items as i  INNER JOIN test as t on t.test_id =i.test_id WHERE i.invoice_id = $invoice_id ";
              $runData5 = mysqli_query($connection,$query9);
              while($rowData5 = mysqli_fetch_array($runData5)) {
              $count++;
              
              $name = $rowData5['test_name'];
              $amount   = $rowData5['amount'];
              $date   = $rowData5['collection_date'];
              $accession   = $rowData5['accession'];
              $status   = $rowData5['status'];

            
            ?>

              <tbody>
              <tr >
               <td class="text-center"><?php echo $count ?></td>
                
                <td class="text-center"><?php echo $name ?></td>
              
                <td class="text-center"><?php echo $amount ?></td>
                
                <td class="text-center"><?php echo date('g:i A, d M Y', strtotime($date)); ?></td>




                <td class="text-center">
                  <?php 

                  if ($status != "2") {
                  echo "Not Uploaded";
                   ?>


<?php }else{ ?>


 <a href="test_print_online.php?in_id=<?php echo $accession ?>">Print</a>   


<?php } ?>



                </td>
               



              </tr>
              </tbody>
             <?php } ?>
            </table>
          </div>
    </div>
</div></div></div>
<!-- /table  -->

<!------------------------------------------- payment ----------------------------------------------------->
<!-- <div class="row pt-4 pr-5">
  <div class="col text-right">
   <div class="row">
   <div class="col"></div>
    <div class="col"> 
      <div class="row pb-2">
    <div class="col-4"></div>
    <div class="col "><h3> Total : <?php echo $grand_total; ?></h3></div>
  </div>
  <div class="row pb-2">
    <div class="col-4"></div>
    <div class="col"><h3> Paid : <?php echo $paid; ?></h3></div>
  </div>
  <div class="row pb-2">
    <div class="col-4"></div>
    <div class="col"><h3> Due : <?php echo $due; ?></h3></div>
  </div></div>
   
   </div></div>
</div> -->
<!------------------------------------------- payment ----------------------------------------------------->
       <!------------------------------ page text ---------------------------- -->

       <!------------------------------ logo ---------------------------- -->
  <!--  <div class="pagebreak"></div>
       <footer class="footer-padding pagebreak">
       <div class="row ">
        
           <div class="col-md-5 ">
           <div class="p-5">
            <p><strong class="clrprim">Dr Sumaira Abbas</strong><br>
           <strong class="clr2print" >Consultant Pathologist</strong><br> 
           <strong class="clrprim">PMDC Reg# 21012-N</strong></p>
           </div>


           </div>
           <div class="col-md patientcent pr-5 mr-5 pt-5"><strong class="clrprim printpading" >KPHCC Reg No.<span class="clr2print">02686-R</span></strong></div>
           
       
          </div>
          <div class="mx-5 border-dark border p-2 mb-3">
              <strong>Notes:</strong> Electronically verified report, signatures not required. Identity of the patient not verified. Any query about this report may be
addressed within twenty four hours of reporting, the duration for which the samples are preserved.
          </div>
       <div class="row ">

       <div class="col-md-12 text-center "> <img src="images/footer1q.png" class="imgprint" width="100%" alt=""></div>

        
   </div>
</footer>
 
    </div> -->


<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>

</body>
</html>


<script >
  
</script>