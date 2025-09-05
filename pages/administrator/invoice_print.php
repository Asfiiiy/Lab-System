     <?php
    include("includes/connection.php");
include"includes/header.php";
 include "../../assets/plugins/qr/qrlib.php"; 
 include 'barcode128.php';
$in_id = $_GET['in_id'];

 $fetchData = "SELECT c.name,c.id,c.year,c.mobile,c.mr_no,c.sex,i.date,i.invoice_id,i.paid,i.due,i.grand_total,i.discount,i.sub_total FROM customer as c INNER JOIN invoice as i on i.cust_id = c.id INNER JOIN invoice_items as ins on ins.invoice_id = i.invoice_id WHERE i.invoice_id = '$in_id'";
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
              $sub_total   = $rowData['sub_total'];
              $discount   = $rowData['discount'];



 ?>

<!-- <?php echo "<p class=''><span ><b>$name</b></span>".bar128(stripcslashes($mr_no))."</p>"; ?>  -->
<div class="container-fluid">
       <!-- print  -->
       <div class="row p-3">
    
           <div class="col-md text-center"><img src="../../images/logo.jpeg" style="height: 10rem; width= 6rem; " alt=""></div>
       </div>
       <!------------------------------ page text ---------------------------- -->

       <div class="row pl-5 pdingtop">
  
  <div class="col">
    <div class="row">
    <div class="col">

      
        
      </div>
  </div>
    <div class="row">
    <div class="col"><h3 for="">Patient Name : <?php echo $name; ?></h3></div>
  </div>
  <div class="row">
    <div class="col"><h3 for="">Mr No : <?php echo $mr_no; ?></h3></div>
  </div>
  <div class="row">
    <div class="col"><h3 for="">Age : <?php echo $year; ?></h3></div>
  </div>
   <div class="row">
    <div class="col"><h3 for="">Invoice No : <?php echo $invoice_id; ?></h3></div>
  </div>
</div>
  <div class="col">
  <div class="row">
    <div class="col"><h3 for="">Gender : <?php echo $sex; ?></h3></div>
  </div>  
  <div class="row">
    <div class="col"><h3 for="">Mobile : <?php echo $mobile; ?></h3></div>
  </div> 
  <div class="row">
    <div class="col"><h3 for="">Date : <?php echo date('g:i A, l - d M Y', strtotime($date)); ?></h3></div>
  </div> 
  
  </div>
  
  <div class="col text-center ">
   <h5 class="text-uppercase">Verify Patient</h5>

     
              <img src="generate_temp_qr/qr_temp.png?<?php echo $invoice_id; ?>" />
    </div>
</div>
   <!-- table  -->
   <div class="row px-5 pt-5 mt-5">
    <div class="col-12">
        <div class=" bdrus table" style="overflow-x:auto;">
            <table class="tbl text-center">


              <tr class="tblheadbgclr table-secondary">
                <th>S.No</th>
                <th>Test</th>
                <th>Price</th>
                <th>collection Date</th>
              
              </tr>

               <?php
              $count = 0;
              $query9 ="SELECT t.test_name,i.amount,i.collection_date FROM invoice_items as i  INNER JOIN test as t on t.test_id =i.test_id WHERE i.invoice_id = $invoice_id ";
              $runData5 = mysqli_query($connection,$query9);
              while($rowData5 = mysqli_fetch_array($runData5)) {
              $count++;
              
              $name = $rowData5['test_name'];
              $amount   = $rowData5['amount'];
              $date1   = $rowData5['collection_date'];
              

            
            ?>

              <tr >
               <td class="text-center"><?php echo $count ?></td>
                
                <td class="text-center"><?php echo $name ?></td>
              
                <td class="text-center"><?php echo $amount ?></td>
                
                <td class="text-center"><?php echo date('g:i A, l - d M Y', strtotime($date1)); ?></td>
               
              </tr>
             <?php } ?>
            </table>
          </div>
    </div>
</div>
<!-- /table  -->

<!------------------------------------------- payment ----------------------------------------------------->
<div class="row pt-4 pr-5">
  <div class="col text-right">
   <div class="row">
   <div class="col"></div>
    <div class="col"> 
      <div class="row pb-2">
    <div class="col-4"></div>
    <div class="col "><h3> Sub Total : <?php echo $sub_total; ?></h3></div>
  </div>
  <div class="row pb-2">
    <div class="col-4"></div>
    <div class="col"><h3> Discount : <?php echo $discount; ?></h3></div>
  </div>
  <div class="row pb-2">
    <div class="col-4"></div>
    <div class="col"><h3> Total : <?php echo $grand_total; ?></h3></div>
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
</div>
<!------------------------------------------- payment ----------------------------------------------------->
       <!------------------------------ page text ---------------------------- -->

       <!------------------------------ logo ---------------------------- -->
   <div class="pagebreak"></div>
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

       <div class="col-md-12 text-center "> <img src="../../images/footer1q.png" class="imgprint" width="100%" alt=""></div>

        
   </div>
</footer>
       <!-- print -->
    </div>


<?php
include"includes/footer.php";
 ?>
 <script type="text/javascript">
  window.onload=function(){
    window.print();
     window.onafterprint = function() {
      window.location.href = 'invoice_detail.php';
    } 
  }
</script>
</body>
</html>