<?php
error_reporting(0);
    include("includes/connection.php");
// include"includes/header.php";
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

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Print</title>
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
</head>
<body>
  <!-- barcode  -->
  
  <!-- barcode  -->
          
    
 <center>   <div class=""><img src="../../images/logo.jpeg" style="height: 5rem;" alt=""></div></center>
<!--table  -->

       <table class="tblep">
        <tr>
          <td class="brdcode">
          <?php echo "<p class=''><span ><b>$name</b></span>".bar128(stripcslashes($mr_no))."</p>"; ?> 
          </td>
        </tr>
        <tr >
            <td class="td1">
           
             <ul class="ul1">
                 <li><h4 for="">Patient Name : <?php echo $name; ?></h4></li>
                 <li><h4 for="">Patient ID : <?php echo $mr_no; ?></h4></li>
                 <li><h4 for="">Age : <?php echo $year; ?></h4></li>
                 <!-- <li><h4 for="">Invoice No : <?php echo $invoice_id; ?></h4></li> -->
             </ul>
         
            </td>
            
           
         <td class="td2">
             <ul class="ul2">
                 <li><h4 for="">Gender : <?php echo  ucfirst($sex)  ; ?></h4></li>
                 <li><h4 for="">Mobile : <?php echo $mobile; ?></li>
                 <li><h4 for="">Date : <?php echo date('g:i A, l - d M Y', strtotime($date)); ?></h4></li>
                 <!-- <li><h4 for="">Mobile : <?php echo $mobile; ?></li> -->
             </ul>
          </td>
<td class="td3 "> <p class="vrfy">Verify Patient</p>
           <?php  QRcode::png("https://lab.biotechhmc.pk/invoice_print_online.php?in_id=$mr_no", "generate_temp_qr/qr_temp.png", "Q", "3", 2);
              ?>
    <img  src="generate_temp_qr/qr_temp.png?<?php echo $mr_no; ?>" height="90px" /> 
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
              $count = 0;
              $query9 ="SELECT t.test_name,i.amount,i.collection_date FROM invoice_items as i  INNER JOIN test as t on t.test_id =i.test_id WHERE i.invoice_id = '$invoice_id'";
              $runData5 = mysqli_query($connection,$query9);
              while($rowData5 = mysqli_fetch_array($runData5)) {
              $count++;
              
              $name = $rowData5['test_name'];
              $amount   = $rowData5['amount'];
              $date   = $rowData5['collection_date'];
              

            
            ?>
    <tr class="bdrme ">
    <td class="tdr"><?php echo $count ?></td>
                
                <td class="tdr "><?php echo $name ?></td>
              
                <!-- <td class="tdr"><?php echo $amount ?></td> -->
                
                
                <td class="tdr">_______________</td>
                <td class="tdr"><?php echo $date ?></td>
      
    </tr>
    <?php } ?>
  </table>

<!-- /another table  -->
<div class="pagebreak"></div>

</body>
</html>
<!-- <script type="text/javascript">
  window.onload=function(){
    window.print();
    //  window.onafterprint = function() {
    //   window.location.href = 'laboratory-reports.php';
    // } 
  }
</script> -->