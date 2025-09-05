  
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
<style>
  .page-break {
    page-break-after: always;
  }
</style>
<div class="page-break"></div>
<?php
 $fetchData1 = "SELECT c.name,c.id,c.year,c.mobile,c.mr_no,c.sex,i.date,i.invoice_id,i.paid,i.due,i.grand_total,i.discount,i.sub_total FROM customer as c INNER JOIN invoice as i on i.cust_id = c.id INNER JOIN invoice_items as ins on ins.invoice_id = i.invoice_id WHERE i.invoice_id = '$in_id'";
 $runData1 = mysqli_query($connection, $fetchData1);
 $rowData1 = mysqli_fetch_array($runData1);

 $invoice_id1 = $rowData1['invoice_id'];
 $name1 = $rowData1['name'];
 $mobile1 = $rowData1['mobile'];
 $mr_no1 = $rowData1['id'];
 $sex1 = $rowData1['sex'];
 $date1 = $rowData1['date'];
 $year1 = $rowData1['year'];
 $paid1 = $rowData1['paid'];
 $due1 = $rowData1['due'];
 $grand_total1 = $rowData1['grand_total'];
 $sub_total1   = $rowData1['sub_total'];
 $discount1   = $rowData1['discount'];
?>
    <style>
    ul>li{
    list-style-type: none;
    }
    .td1{
    padding-left:10px;
    }
    .td2{
    padding-left:3%;
    }
    .td3{
      padding-left:550px;
    margin-top: -20px;
    }
    .bdrprt{
      border: 2px solid black;
      padding: 5px;
    }

    .tbpr{
        padding-left: 10px;
  border-collapse: collapse;
  border-spacing: 0;
  width:83%;
  /* border: 1px solid #ddd; */
  margin-left: 110px;
}

.thr, .tdr {
  text-align: left;
  padding: 8px;
  margin-top: -200px;
}
.clrprim{
  color: #2a2e97;
}
.clr2print{
  color: #eb3335;
}
.pdpt{
  margin: 20px;
 
}
.ul1>li{
  margin-bottom: -15px;
  margin-left: 50px;
}
.ul2>li{
  margin-bottom: -15px;
  margin-left: 50px;
 
}
.pdpt2{
  margin-top: 20px;
  margin-left: -10px;
 
}
.pdtable{
  margin-left: 20px;
}
.tblep{
  margin-left: 70px;
}

.fltright{
  margin-left: 800px;
  
}
.fltright2{
  margin-left: -50px;
  
}
.linemb{
  margin-top: 50px;
}
.footer-padding{
      position: fixed;
      bottom:0;
      /* padding-right:10%; */
  
  }
  .lineme{
  margin-top: 20px;
  margin-right: 200px;
  width: 83%;
  border: 1px solid black;
 
}
  .vrfy{
    margin-bottom: 5px;
    margin-left: -5px;
  }
  .thr{
    text-align: center;
  }
  .tdr{
    text-align:center ;
  }
  /* .bdrme{
    border-bottom: 1px solid black;
    border-top: 1px solid black;
  } */
  .brdcode{
    padding-left: 100px;
  }


  .withoutprint{
    margin-left: 100px;
  }
@media print {
  .footer-padding{
      position: fixed;
      bottom:0;
      /* padding-right:10%; */
  
  }
  .pagebreak{
      page-break-after: always;
  }
  .fltright{
  margin-left: 50px;
  
}
.linemb{
  margin-top: 60px;
}
.ul1>li{
  margin-bottom: -15px;
  margin-left: -50px;
}
.ul2>li{
  margin-bottom: -15px;
 
}
.brdcode{
    padding-left: 0px;
  }


.withoutprint{
    margin-left: 0px;
  }
  .td3{
    padding-left:40px;
    }
  .tbpr{
        padding-left: 10px;
  /* border-collapse: collapse; */
  border-spacing: 0;
  width:95%;
  /* border: 1px solid #ddd; */
  margin: 20px;
}

.thr, .tdr {
  text-align: left;
  padding: 8px;
  margin-top: -200px;
}
.tblep{
  margin-left: 29px;
}
.pdpt2{
  margin-top: 20px;
  margin-left: 0px;
 
}
.lineme{
  
  margin-left: -0px;
  /* margin-right: 30px; */
  width: 95%;
  margin: auto;
  margin-top: 20px;
}
.thr{
    text-align: center;
  }
  .tdr{
    text-align:center ;
  }
  .inprit{
  padding-left: 10px;
}
}
a{
  text-decoration: none;
}
</style>
<div class="row">
<center>   <div class=""><img src="../../images/logo.jpeg" style="height: 5rem;" alt=""></div></center>
<!--table  -->

       <table class="tblep">
        <tr>
          <td class="brdcode">
          <?php echo "<p class=''><span ><b>$name1</b></span>".bar128(stripcslashes($mr_no1))."</p>"; ?> 
          </td>
        </tr>
        <tr >
            <td class="td1">
           
             <ul class="ul1">
                 <li><h4 for="">Patient Name : <?php echo $name1; ?></h4></li>
                 <li><h4 for="">Patient ID : <?php echo $mr_no1; ?></h4></li>
                 <li><h4 for="">Age : <?php echo $year; ?></h4></li>
                 <!-- <li><h4 for="">Invoice No : <?php echo $invoice_id1; ?></h4></li> -->
             </ul>
         
            </td>
            
           
         <td class="td2">
             <ul class="ul2">
                 <li><h4 for="">Gender : <?php echo  ucfirst($sex1)  ; ?></h4></li>
                 <li><h4 for="">Mobile : <?php echo $mobile1; ?></li>
                 <li><h4 for="">Date : <?php echo date('g:i A, l - d M Y', strtotime($date1)); ?></h4></li>
                 <!-- <li><h4 for="">Mobile : <?php echo $mobile1; ?></li> -->
             </ul>
          </td>
<td class="td3 "> <p class="vrfy">Verify Patient</p>
           <?php  QRcode::png("https://lab.biotechhmc.pk/invoice_print_online.php?in_id=$mr_no1", "generate_temp_qr/qr_temp.png", "Q", "3", 2);
              ?>
    <img  src="generate_temp_qr/qr_temp.png?<?php echo $mr_no1; ?>" height="90px" /> 
          </td>
         </tr>
       </table>
       <hr class="lineme">
<!-- / table  -->
<!-- another table  -->

  <table class="tbpr">
    <tr class="bdrme " >
    <th class="thr">S.No</th>
                <th class="thr">Test</th>
                <!-- <th class="thr">Price</th> -->
               
                <th class="thr">Result</th>
                <th class="thr">collection Date</th>
     
    </tr>
    <?php
              $count1 = 0;
              $query91 ="SELECT t.test_name,i.amount,i.collection_date FROM invoice_items as i  INNER JOIN test as t on t.test_id =i.test_id WHERE i.invoice_id = '$invoice_id'";
              $runData51 = mysqli_query($connection,$query91);
              while($rowData51 = mysqli_fetch_array($runData51)) {
              $count1++;
              
              $name2 = $rowData51['test_name'];
              $amount2   = $rowData51['amount'];
              $date2   = $rowData51['collection_date'];
              

            
            ?>
    <tr class="bdrme ">
    <td class="tdr"><?php echo $count1; ?></td>
                
                <td class="tdr "><?php echo $name2; ?></td>
              
                <!-- <td class="tdr"><?php echo $amount2; ?></td> -->
                
                
                <td class="tdr">_______________</td>
                <td class="tdr"><?php echo $date2; ?></td>
      
    </tr>
    <?php } ?>
  </table>

<!-- /another table  -->
<div class="pagebreak"></div>
</div>


<script type="text/javascript">
  window.onload=function(){
    window.print();
     window.onafterprint = function() {
      window.location.href = 'invoice_detail.php';
    } 
  }
</script>