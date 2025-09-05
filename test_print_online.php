 
<?php
include "includes/connection.php";
include 'barcode128.php';
include "assets/plugins/qr/qrlib.php"; 
if (isset($_GET['in_id'])) {
      $in_id = $_GET['in_id'];
  
//   foreach($in_id as $in_id){
//      echo     $in_id = $in_id;
//       echo '<br>';
//   } 
 //  echo "hello";
 // die();
$nndate= date("F j, Y, g:i a"); 

  $fetchData = "SELECT c.mr_no,i.invoice_id,i.collection_date,c.mobile,c.sex,c.year, t.test_name,t.sample_quantity,s.samp_name,c.name,c.id,i.accession,inv.date FROM invoice_items as i INNER JOIN customer as c on c.id = i.cust_id INNER JOIN test as t on t.test_id =i.test_id INNER JOIN invoice as inv on inv.invoice_id = i.invoice_id INNER JOIN sample_type as s on s.samp_id = t.samp_id WHERE i.accession = '$in_id'";
              $runData1 = mysqli_query($connection, $fetchData);
    $rowData1 = mysqli_fetch_array($runData1);

    $cust_id = $rowData1['id'];
    $cust_name = $rowData1['name'];
    $year = $rowData1['year'];
    $sex = $rowData1['sex'];
    $mobile = $rowData1['mobile'];
    $date = $rowData1['collection_date'];
    $mr_no = $rowData1['id'];
    $invoice_id = $rowData1['invoice_id'];
    $accession = $rowData1['accession'];
    $date11 = $rowData1['date'];

    $myArray = [];

$splitTimeStamp = explode(" ",$date11);
  $daten = $splitTimeStamp[0];
  $timen = $splitTimeStamp[1];


$splitTimeStamp1 = explode(" ",$date);
  $daten1 = $splitTimeStamp1[0];
  $timen1 = $splitTimeStamp1[1];


}

?>
<style>
.findp>p{
    margin-bottom:-15px;
}
.mytd>td{
    vertical-align: initial;
}
 
 @media print {
    * {
  

 font-size: 12px;
}

.grid-container {
  display: flex;
  grid-template-columns: auto auto auto;
  background-color: #2196F3;
  /*padding-top: 10px;*/
  font-size: 12px;
}
.grid-item {
  background-color: rgba(255, 255, 255, 0.8);
  padding: 0px;
  margin-left: 0px;
   width: 300px;
  box-sizing: border-box;
}

/*.thead  th{*/
  /* text-align: center; */
  /* border:  1px solid black; */
  /*padding: 7px 30px;*/
/*  text-transform: uppercase;*/
  
/*} */

.tdata  td{
   text-align: center; 
  /* border:  1px solid black; */
  /*padding: 7px 30px;*/
}

.table1{
   /* margin-left: 30px; */
   /*margin-top: 10px;*/
   /*text-align: center;*/
   /* border: 1px solid black; */
   font-size: 12px;
}

.payment {
 
 /*margin-top: 12px;*/
  }

.payment h4{
  margin: 0px;
  padding: 0px;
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
.findp>p{
    margin-bottom:-15px;
}



.footer {
   position: fixed;
   left: 0;
   bottom: 0;
   width: 100%;
  page-break-after: before;

 
  
}
.headp{
    margin-top:-15px;
}




 } 
</style>


 <center>   <div class="headp"><img src="../../images/logo.jpeg" style="height: 5rem;" alt=""></div></center>

<div>
  <?php echo "<p style='padding:0px; margin:0px;'>".bar128(stripcslashes($mr_no))."</p>"; ?> 
</div>

<div class="grid-container">

  <div class="grid-item">
    <h3 for=""> Name : <?php echo $cust_name; ?></h3>
    <h3 for="">Age : <?php echo $year; ?></h3>
    <h3 for="">Gender : <?php echo ucfirst($sex); ?></h3>
    <h3 for="">Mobile No : <?php echo $mobile; ?></h3>
  </div>

  <div class="grid-item" style="padding-left: 2.2rem;">
    <h3 for="">Patient-ID : <?php echo $mr_no; ?></h3>
    <h3 for="">Registration Date : <?php echo date('g:i A,  d M Y', strtotime($date11)); ?></h3>
    <h3 for="">Reporting Date : <?php echo date('g:i A,  d M Y', strtotime($nndate)); ?></h3>
  </div>

  <div class="grid-item" style="padding-left: 5rem; ">
    <p style="padding-left: 13px; margin:0px ;">Verify Patient</p>
    <?php  QRcode::png("https://lab.biotechhmc.pk/test_print_online.php?in_id=$in_id", "generate_temp_qr/qr_temp.png", "Q", "3", 2);
              ?>
    <img  src="generate_temp_qr/qr_temp.png?<?php echo $in_id; ?>" />
  </div>
</div>

<hr style="font-size: 2px;">








 <div class=" " >
            <?php

                $query2 = "SELECT t.test_name,t.test_id FROM invoice_items as i
    INNER JOIN test as t on t.test_id =i.test_id
    WHERE i.accession = '$in_id'";
                $runData = mysqli_query($connection, $query2);
                $l = 0;

                while ($rowData = mysqli_fetch_array($runData)) {
                    $l++;
                    $test_id = $rowData['test_id'];
                    $test_name = $rowData['test_name'];
                    $myArray[] = $test_id;

                    foreach ($myArray as $value) {
//                        echo $value;
                    }
                  }

                    ?> 

                   <!-- <h2 style="text-transform: uppercase;"></h2> -->
 <table class="table1" width="100%">

                                    <?php $q1 = "SELECT * FROM `temp_range` as tm  WHERE tm.test_id = '$value' ";
                                    $runData3 = mysqli_query($connection, $q1);
                                    $rowData3 = mysqli_fetch_array($runData3);
                                    $temp_id1 = $rowData3['temp_id'];

                                    if ($temp_id1 == 1) {
                                        ?>
                                        <tr class=" thead" >
                                            <th>TEST</th>
                                            <th>RESULTS</th>
                                            <th>UNIT</th>
                                            <th>NORMAL RANGE</th>
                                            <!-- <th>SUB HEADING</th> -->
                                        </tr>
                                    <?php } elseif ($temp_id1 == 2) { ?>

                                        <tr class=" thead text-uppercase" >
                                            <th>TEST</th>
                                            <th>RESULTS</th>
                                            <th>UNIT</th>
                                            <th>Low RANGE</th>
                                            <th>High RANGE</th>
                                            <th>other value</th>
                                            <!-- <th>SUB HEADING</th> -->
                                        </tr>
                                    <?php } elseif ($temp_id1 == 3) { ?>

                                        <tr  class=" thead text-uppercase text-left" >
                                            <th class="text-left">TEST</th> 
                                            <th class="text-left">RESULTS</th>
                                           
                                       

                                        </tr>
                                    <?php } elseif ($temp_id1 == 4) { ?>

                                        <tr class=" thead text-uppercase" >
                                            <th>TEST</th>
                                            <th>RESULTS</th>
                                             <!--<th>Reference Range</th> -->
                                        </tr>
                                    <?php } elseif ($temp_id1 == 5) { ?>

                                        <tr class=" thead text-uppercase" >
                                            <th>TEST</th>
                                            <th>RESULTS</th>
                                            <th>Reference Range</th> 
                                        </tr>
                                    <?php } elseif ($temp_id1 == 6) { ?>

                                        <tr class=" thead text-uppercase" >
                                            <th>TEST</th>
                                            <th>type</th>
                                            <th>RESULTS</th>
                                            <!--<th>UNIT</th>-->
                                            <th>Value</th>
                                             <th>Reference Range</th> 
                                        </tr>
                                    <?php } else { ?>

                                        <tr class=" thead text-uppercase" >
                                            <th>TEST</th>
                                            <!--<th>type</th>-->
                                            <th>RESULTS</th>
                                            <th>UNIT</th>
                                            <!--<th>Low RANGE</th>-->
                                            <!--<th>High RANGE</th>-->
                                            <!--<th>other value</th>-->
                                             <th>Referece Range</th> 
                                        </tr>
                                    <?php } ?>



                                    <?php
                                
                                    $q = "SELECT * FROM `results` as r  
                                    inner join test on test.test_id=r.test_id
                                    WHERE r.re_accession = '$in_id' ";
                                    $runData2 = mysqli_query($connection, $q);
                                    while ($rowData2 = mysqli_fetch_array($runData2)) {
                                        $temp_id = $rowData2['temp_id'];
                                        $test = $rowData2['test'];
                                        $result = $rowData2['results'];
                                        $type = $rowData2['type'];
                                        $unit = $rowData2['unit'];
                                       
                                        $normal_range = $rowData2['normal_range'];
                                        $low_range = $rowData2['low_range'];
                                        $high_range = $rowData2['high_range'];
                                        $other_value = $rowData2['other_value'];
                                        $sub_heading = $rowData2['sub_heading'];
                                        $text_field = $rowData2['text_field'];
                                          $interpretation = $rowData2['interpretation'];
                                        


                                        if ($temp_id == 1) {
                                            ?>
                                            <tr class="tdata">

                                                <td class="text-center"><?php echo $test ?></td>

                                                 <td class="text-center"><?php echo $result ?></td>
                                                   
                                                <td class="text-center"><?php echo $unit ?></td>
                                                <td class="text-center"><?php echo $normal_range ?></td>
                                                <!-- <td class="text-center"><?php echo $sub_heading ?></td> -->

                                            </tr>
                                            <?php
                                        } elseif ($temp_id == 2) {
                                            ?>
                                            <tr class="tdata">

                                                <td class="text-center "><?php echo $test ?></td>

                                                <td class="text-center"><?php echo $result ?></td>

                                                <td class="text-center"><?php echo $unit ?></td>
                                                <td class="text-center"><?php echo $low_range ?></td>
                                                <td class="text-center"><?php echo $high_range ?></td>
                                                <td class="text-center"><?php echo $other_value ?></td>
                                                <!-- <td class="text-center"><?php echo $sub_heading ?></td> -->

                                            </tr>
                                            <?php
                                        } elseif ($temp_id == 3) {
                                            ?>
                                            <tr class="tdata">
                                               
                                                <td class="text-left"><?php echo $test_name ?></td>
                                                <td class="text-left"><?php echo $result ?></td>


                                            </tr>
                                            <?php
                                        } elseif ($temp_id == 4) {
                                            ?>
                                            <tr class="tdata">

                                                <td class="text-center"><?php echo $test ?></td>
                                                <td class="text-center"><?php echo $result ?></td>

                                                 <td class="text-center"><?php echo $sub_heading ?></td> 

                                            </tr>
                                            <?php
                                        } elseif ($temp_id == 5) {
                                            ?>
                                            <tr class="tdata">

                                                <td class="text-center"><?php echo $test ?></td>

                                               <td class="text-center"><?php echo $result ?></td>

                                                 <td class="text-center"><?php echo $sub_heading ?></td> 

                                            </tr>
                                            <?php
                                        } elseif ($temp_id == 6) {
                                            ?>
                                            <tr class="tdata">

                                                <td class="text-center"><?php echo $test ?></td>
                                                <!--<td class="text-center"><?php echo $type ?></td>-->

                                               <td class="text-center"><?php echo $result ?></td>

                                                <!--<td class="text-center"><?php echo $unit ?></td>-->
                                                <td class="text-center"><?php echo $normal_range ?></td>
                                                 <td class="text-center"><?php echo $sub_heading ?></td> 

                                            </tr>
                                            <?php
                                        } else {
                                            ?>
                                            <tr class="tdata mytd">

                                                <td class="text-center"><?php echo $test ?></td>
                                                <!--<td class="text-center"><?php echo $type ?></td>-->

                                               <td class="text-center"><?php echo $result ?></td>

                                                <td class="text-center "><?php echo $unit ?></td>
                                                <!--<td class="text-center"><?php echo $low_range ?></td>-->
                                                <!--<td class="text-center"><?php echo $high_range ?></td>-->
                                                <!--<td class="text-center"><?php echo $other_value ?></td>-->
                                                 <td class="text-center findp"><?php echo $sub_heading ?></td> 

                                            </tr>
                                            <?php
                                        }
                                    }

                                    ?>

                                </table>
                                <?php
                                   $qinstr = "SELECT * FROM `results` as r  WHERE r.re_accession = '$in_id' ";
                                   $rowrs = mysqli_query($connection, $qinstr);
                                   while ($rowDatars = mysqli_fetch_array($rowrs)) {
                                    $insturctionresult = $rowDatars['instructions'];
                                    
                                }

                                  ?>
                                   <?php
                                   $qinstr = "SELECT * FROM `results` as r  WHERE r.invoice_id = '$invoice_id' ";
                                   $rowrs = mysqli_query($connection, $qinstr);
                                   while ($rowDatars = mysqli_fetch_array($rowrs)) {
                                    $insturctionresult = $rowDatars['instructions'];
                                    
                                }
                                if($insturctionresult > 0){
  echo "<h3>Instructions</h3>
    <div class='row'>
        <div class='col'>  $insturctionresult
    
        </div>
    </div>";

}

 if($interpretation > 0){
  echo "<h3>Interpretation</h3>
    <div class='row'>
        $interpretation
    
       
    </div>";

}

                                  ?>
                                <!--  <h3>Instructions</h3>-->
                                <!--<div class="row">-->
                                <!--    <div class="col"> <?php echo $insturctionresult;?>-->
                                
                                <!--    </div>-->
                                <!--</div>-->



</div>

















       <div class="footer">



           <div class="top">
                <div class="left">
                    <h2 class="name">Dr Sumaira Abbas</h2>
                    <h2 class="designation">Consultant Pathologist</h2>
                    <h2 class="Regno">PMDC Reg# 21012-N</h2>
                </div>
                <div class="right">
                   <h2 class="leftNo">KPHCC Reg No.<span>02686-R</span></h2>
                </div>
            </div>




<p style="margin-left: 10px;">For online test Booking and Report visit <a style="text-decoration: none; " href="https://biotechhmc.pk/">www.biotechhmc.pk</a></p>
          <div style="border: 1px solid black; margin: 0px 10px; padding:5px ">
           <small>   <strong>Notes:</strong> Electronically verified report, signatures not required. Identity of the patient not verified. Any query about this report may be
addressed within twenty four hours of reporting, the duration for which the samples are preserved.</small>
          </div>


       <div class="row ">
       <div class="col-md-12 text-center "> <img src="images/footer1q.png" class="imgprint" width="100%" alt=""></div> 
   </div>

</div>



<script type="text/javascript">



  window.onload=function(){

    window.print();


     window.onafterprint = function() {


      window.location.href = 'invoice_print_online.php';
      
    
    } 
  }
</script>



