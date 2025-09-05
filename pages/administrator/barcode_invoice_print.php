  
<?php
include "includes/connection.php";
include 'barcode128.php';
include "../../assets/plugins/qr/qrlib.php"; 
if (isset($_GET['in_id'])) {
    $in_id = $_GET['in_id'];


  $fetchData = "SELECT c.name,c.id,c.year,c.mobile,c.mr_no,c.sex,i.date,i.invoice_id,i.paid,i.due,i.grand_total,i.discount,i.sub_total 
  
  FROM customer as c
  INNER JOIN invoice as i on i.cust_id = c.id 
  INNER JOIN invoice_items as ins on ins.invoice_id = i.invoice_id 
  WHERE i.cust_id = '$in_id'";
              $runData = mysqli_query($connection, $fetchData);
              $rowData = mysqli_fetch_array($runData);

              $invoice_id = $rowData['invoice_id'];
              $name = $rowData['name'];
              $mobile = $rowData['mobile'];
              $mr_no = $rowData['id'];
             // $barcode = $rowData['cid'];
              $sex = $rowData['sex'];
              $date = $rowData['date'];
              $year = $rowData['year'];
              $paid = $rowData['paid'];
              $due = $rowData['due'];
              $grand_total = $rowData['grand_total'];
              $sub_total   = $rowData['sub_total'];
              $discount   = $rowData['discount'];


              $splitTimeStamp = explode(" ",$date);
              $daten = $splitTimeStamp[0];
              $timen = $splitTimeStamp[1];


}

?>
<style>
 
 @media print {

.grid-container {
  display: flex;
  grid-template-columns: auto auto auto;
  background-color: #2196F3;
  padding-top: 10px;
  font-size: 16px;
  margin-top: -11px;
}
.grid-item {
  background-color: rgba(255, 255, 255, 0.8);
  padding: 0px;
  margin-left: 0px;
   width: 300px;
  box-sizing: border-box;
}

.thead  th{
  /* text-align: center; */
  /* border:  1px solid black; */
  padding: 7px 30px;
  text-transform: uppercase;
   border-bottom: 1px solid #DDD;
} 

.tdata  td{
  /* text-align: center; */
  /* border:  1px solid black; */
  padding: 7px 30px;
   border-bottom: 1px solid #DDD;
}

.table1{
   /* margin-left: 30px; */
   margin-top: 10px;
   text-align: center;
   font-size: 14px;
}

.payment {
 
 /* margin-top: 12px; */

 /* border: 1px solid #c3c3c3; */
  display: flex;
  flex-flow: column;
  text-align:end;
  margin-left:auto;
  margin-right:40px;
  padding-right:40px;

  }

.payment p{
  margin: 0px;
  padding: 0px;
  margin-top: 10px;
 font-weight: bold;

  }

   .p1{
   display: flex;
 justify-content: space-between;

  }
    .p2{
   display: flex;
 justify-content: space-between;

  }

  .top{
    display: flex;
    font-size: 10px;
 margin-left: 10px;

  }

  .top h2{
    padding: 0px;
    margin: 0px;
  }
  .right{
    /* float: right; */
 margin-left: 380px;
  
  }


  
  .right .name, .Regno{
    color: blue;
}

.right , .designation{
    color: red;
}

.left ,.leftNo{

    color: blue;
}
.leftNo span{
    color: red;
}
.grid-item>h4{
  margin-bottom: -10px;
}
.grid-item>:last-child{
  margin-bottom: 0px;
  padding-bottom: 10px;

}
hr{
 /* margin-top: 20px; */
  font-weight: bold;
}

.footer {
   position: fixed;
   left: 0;
   bottom: 0;
   width: 100%;
  
}

 } 
</style>


 <center>   <div class=""><img src="../../images/logo.jpeg" style="height: 5rem;" alt=""></div></center>

<div>
  <?php echo "<p style='padding:0px; margin:0px;'>".bar128(stripcslashes($mr_no))."</p>"; ?> 
</div>

<div class="grid-container">

  <div class="grid-item">
    <h4 for=""> Name : <?php echo strtoupper( $name); ?></h4>
    <h4 for="">Age : <?php echo $year; ?></h4>
    <h4 for="">Gender : <?php echo strtoupper( $sex); ?></h4>
  <h4 for="">Mobile : <?php echo $mobile; ?></h4>
  </div>

  <div class="grid-item" style="padding-left: 2.2rem;">
    <h4 for="">Patient-ID : <?php echo $mr_no; ?></h4>
    <h4 for="">Date : <?php echo date('d M Y', strtotime($daten)); ?></h4>
    <h4 for="">Time : <?php echo date('g:i A', strtotime($timen)); ?></h4>
  </div>

<div class="grid-item" style="padding-left: 5rem; ">
     <p style="padding-left: 4px; margin:0px ;">Verify Patient</p>
     <?php  QRcode::png("https://lab.biotechhmc.pk/invoice_print_online.php?in_id=$mr_no", "generate_temp_qr/qr_temp.png", "Q", "3", 2);
              ?>
     <img  src="generate_temp_qr/qr_temp.png?<?php echo $mr_no; ?>" width="100px" style="margin-left:6px;" />
 </div>
</div>

<hr style="font-size: 3px; margin-top:15px;display:none;">
<hr>








 <div class=" " >
            <table class="table1" width="100%">


              <tr class="thead">
                <th>S.No</th>
                <th>Test</th>
                 <th>Collect Sample</th>
                <th>Price</th>
                <th>Reporting Time</th>
              
              </tr>

               <?php
              $count = 0;
              $query9 ="SELECT t.test_name,i.amount,i.collection_date, i.sam_collect FROM invoice_items as i  INNER JOIN test as t on t.test_id =i.test_id WHERE i.invoice_id = $invoice_id ";
              $runData5 = mysqli_query($connection,$query9);
              while($rowData5 = mysqli_fetch_array($runData5)) {
              $count++;
              
              $name = $rowData5['test_name'];
               $sam_collect = $rowData5['sam_collect'];
              $amount   = $rowData5['amount'];
              $date1   = $rowData5['collection_date'];
              

            
            ?>

              <tr class="tdata">
               <td class="text-center"><?php echo $count ?></td>
                
                <td class="text-center"><?php echo $name ?></td>
                <td class="text-center"><?php echo $sam_collect ?></td>
              
                <td class="text-center"><?php echo $amount ?></td>
                
                <td class="text-center"><?php echo date('g:i A, d M Y', strtotime($date1)); ?></td>
               
              </tr>
             <?php } ?>
            </table>
          </div>


<div class="payment" >

  <p> Sub Total : <?php echo $sub_total; ?></p>
 <p> Discount : <?php echo $discount; ?></p>


  <p> Total : <?php echo $grand_total; ?></p>
  <p> Due : <?php echo $due; ?></p>


   <p>  Paid : <?php echo $paid; ?></p>
 
</div>




       <footer class="footer">





           <div class="top">
                <div class="left">
                    <h2 class="name">Dr Sidra Sadiq</h2>
                    <h2 class="designation">Consultant Pathologist</h2>
                    <h2 class="Regno">PMDC Reg# 24831-N</h2>
                </div>
                <div class="right">
                   <h2 class="leftNo">KPHCC Reg No.<span>31132023</span></h2>
                </div>
            </div>




<p style="margin-left: 10px;">For online test Booking and Report visit <a style="text-decoration: none; " href="https://biotechhmc.pk/">www.biotechhmc.pk</a></p>
          <div style="border: 1px solid black; margin: 0px 10px; padding:5px ">
           <small>   <strong>Notes:</strong> Electronically verified report, signatures not required. Identity of the patient not verified. Any query about this report may be
addressed within twenty four hours of reporting, the duration for which the samples are preserved.</small>
          </div>


       <div class="row ">
       <div class="col-md-12 text-center "> <img src="../../images/footer1q.png" class="imgprint" width="100%" alt=""></div> 
   </div>

</footer>



<script type="text/javascript">
  window.onload=function(){
    window.print();
     window.onafterprint = function() {
      window.location.href = 'barcode_report_scan.php';
    } 
  }
</script>