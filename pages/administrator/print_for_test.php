<?php
include "includes/connection.php";
include 'barcode128.php';
include "../../assets/plugins/qr/qrlib.php"; 
$nndate= date("F j, Y, g:i a"); 

?>

<style>
 @media print {
    * {
 font-size: 14px;
}
.align-top {
    vertical-align: top !important;
}
@page {
        margin-top: 10px; /* Adjust the margin-top value as needed */
        margin-bottom:5px;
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

.table1{
    width: 100%; /* or a fixed width, depending on your layout */
   margin: 0 auto; /* centers the table horizontally */
   font-size: 12px;
   table-layout: fixed; /* ensures consistent column sizing */
}

.table1 th,
    .table1 td {
        text-align: center; /* Center the text horizontally */
    vertical-align: middle; /* Center the text vertically */
    }

    .table1 tr {
        text-align: center; /* Center the entire table row */
    }

.payment {
 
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
 .align-top {
    vertical-align: top !important;
}
</style>

<?php

// if (isset($_GET['in_id'])) {
//  echo   $in_id = $_GET['in_id'];


  ////////////new code////////////
  
if(isset($_POST['print_test'])){
   if(isset($_POST['check'])){
   $check=preg_replace("/[^0-9]/"," ",$_POST['check']);
   $k = 0;

   
    foreach($check as $check){
         $in_id = $check;
      echo '<br>';
        ////////////new code////////////
//die();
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


$splitTimeStamp1 = explode(" ",$nndate);
  $daten1 = $splitTimeStamp1[0];
  $timen1 = $splitTimeStamp1[1];
?>


<center>   <div class="headp"><img src="../../images/logo.jpeg" style="height: 8rem;" alt=""></div></center>

<?php echo "<p style='padding:0px; margin:0px;'>".bar128(stripcslashes($mr_no))."</p>"; ?> 

<div class="grid-container">

  <div class="grid-item">
    <h3 for=""> Name : <?php echo $cust_name; ?></h3>
    <h3 for="">Age : <?php echo $year; ?></h3>
    <h3 for="">Gender : <?php echo ucfirst($sex); ?></h3>
    <h3 for="">Mobile No : <?php echo $mobile; ?></h3>
     <!--<h3 for="">Accession No : <?php echo $accession; ?></h3>-->
  </div>

  <div class="grid-item" style="padding-left: 2.2rem;">
    <h3 for="">Patient-ID : <?php echo $mr_no; ?></h3>
    <h3 for="">Registration Date : <?php echo date('g:i A,  d M Y', strtotime($date11)); ?></h3>
    <h3 for="">Reporting Date : <?php echo date('g:i A,  d M Y', strtotime($nndate)); ?></h3>
  </div>

 
 <!-- Here is qr code  -->
 <div class="grid-item" style="padding-left: 5rem; ">
    <p style="padding-left: 13px; margin:0px ;">Verify Patient</p>
    <?php  QRcode::png("http://lab.dealone21.com/test_print_online.php?in_id=$accession", "generate_temp_qr/qr_temp.png", "Q", "3", 2); ?>
              
    <img  src="generate_temp_qr/qr_temp.png?<?php echo $accession; ?>" />
  </div> 
 <?php echo $accession?>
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
                                        <tr class="text-center text-uppercase" >
                                            <th>TEST</th>
                                            <th>RESULTS</th>
                                            <th>UNIT</th>
                                            <th>NORMAL RANGE</th>
                                            <!-- <th>SUB HEADING</th> -->
                                        </tr>
                                    <?php } elseif ($temp_id1 == 2) { ?>

                                        <tr class="text-center text-uppercase" >
                                            <th>TEST</th>
                                            <th>RESULTS</th>
                                            <th>UNIT</th>
                                            <th>Low RANGE</th>
                                            <th>High RANGE</th>
                                            <th>other value</th>=
                                            <!-- <th>SUB HEADING</th> -->
                                        </tr>
                                    <?php } elseif ($temp_id1 == 3) { ?>

                                        <tr  class="text-center text-uppercase" >
                                            <th>TEST</th> 
                                            <th>RESULTS</th>
                                        </tr>
                                    <?php } elseif ($temp_id1 == 4) { ?>

                                        <tr class="text-center text-uppercase" >
                                            <th>TEST</th>
                                            <th>RESULTS</th>
                                             <!--<th>Reference Range</th> -->
                                        </tr>
                                    <?php } elseif ($temp_id1 == 5) { ?>

                                        <tr class="text-center text-uppercase" >
                                            <th>TEST</th>
                                            <th>RESULTS</th>
                                            <th>Reference Range</th> 
                                        </tr>
                                    <?php } elseif ($temp_id1 == 6) { ?>

                                        <tr class="text-center text-uppercase" >
                                            <th>TEST</th>
                                            <th>type</th>
                                            <th>RESULTS</th>
                                            <!--<th>UNIT</th>-->
                                            <th>Value</th>
                                             <th>Reference Range</th> 
                                        </tr>
                                    <?php } else { ?>

                                        <tr class="text-center text-uppercase" >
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
                                
                                    $q = "SELECT * 
                                    FROM `results` AS r  
                                    INNER JOIN `test` ON `test`.`test_id` = `r`.`test_id`
                                    LEFT JOIN `test_images` AS `tm` ON `tm`.`invoice_id` = `r`.`invoice_id`
                                    WHERE `r`.`re_accession` = '$in_id'";
                                    $runData2 = mysqli_query($connection, $q);
                                    $interpretation=null;
                                    $test_image=null;
                                    $insturctionresult=null;
                                    $test_instructions=null;
                                    while ($rowData2 = mysqli_fetch_array($runData2)) {
                                        $temp_id = $rowData2['temp_id'];
                                        $test = $rowData2['test'];
                                        $result = $rowData2['results'];
                                        $type = $rowData2['type'];
                                        $unit = $rowData2['unit'];
                                        $test_image = $rowData2['target_file'];
                                       
                                        $normal_range = $rowData2['normal_range'];
                                        $low_range = $rowData2['low_range'];
                                        $high_range = $rowData2['high_range'];
                                        $other_value = $rowData2['other_value'];
                                        $sub_heading = $rowData2['sub_heading'];
                                        $text_field = $rowData2['text_field'];
                                        $interpretation = $rowData2['interpretation'];
                                        $test_instructions = $rowData2['instructions'];
                                        if ($temp_id == 1) {
                                            ?>
                                            <tr>

                                                <td class="text-center align-top"><?php echo $test ?></td>

                                                <td class="text-center align-top"><?php echo nl2br($result); ?></td>
                                                   
                                                <td class="text-center align-top"><?php echo $unit ?></td>
                                                <td class="text-center align-top"><?php echo $normal_range;?></td>
                                                
                                                <!-- <td class="text-center"><?php $stripped_text = strip_tags($sub_heading); echo nl2br($stripped_text); ?></td> -->
                                            </tr>
                                            <tr class="spacer-row">
                                            <td colspan="4"></td>
                                            </tr>
                                            <?php
                                        } elseif ($temp_id == 2) {
                                            ?>
                                            <tr>

                                                <td class="text-center align-top"><?php echo $test ?></td>

                                                <td class="text-center align-top"><?php echo nl2br($result); ?></td>

                                                <td class="text-center align-top"><?php echo $unit ?></td>
                                                <td class="text-center align-top"><?php echo $low_range ?></td>
                                                <td class="text-center align-top"><?php echo $high_range ?></td>
                                                <td class="text-center align-top"><?php echo $other_value ?></td>
                                                <!-- <td class="text-center"><?php $stripped_text = strip_tags($sub_heading); echo nl2br($stripped_text); ?></td> -->
                                            </tr>
                                            <tr class="spacer-row">
                                            <td colspan="6"></td>
                                            </tr>
                                            <?php
                                        } elseif ($temp_id == 3) {
                                            ?>
                                            <tr>
                                               
                                                <td class="text-center align-top"><?php echo $test_name ?></td>
                                                <td class="text-center align-top"><?php echo nl2br($result); ?></td>
                                            </tr>
                                            <tr class="spacer-row">
                                            <td colspan="2"></td>
                                            </tr>
                                            <?php
                                        } elseif ($temp_id == 4) {
                                            ?>
                                            <tr>

                                                <td class="text-center align-top"><?php echo $test ?></td>
                                                <td class="text-center align-top"><?php echo nl2br($result); ?></td>

                                                 <td class="text-center align-top"><?php $stripped_text = strip_tags($sub_heading); echo nl2br($stripped_text); ?></td> 
                                            </tr>
                                            <tr class="spacer-row">
                                            <td colspan="3"></td>
                                            </tr>
                                            <?php
                                        } elseif ($temp_id == 5) {
                                            ?>
                                            <tr>

                                                <td class="text-center align-top"><?php echo $test ?></td>

                                                <td class="text-center align-top"><?php echo nl2br($result); ?></td>

                                                 <td class="text-center align-top"><?php $stripped_text = strip_tags($sub_heading); echo nl2br($stripped_text); ?></td> 
                                            </tr>
                                            <tr class="spacer-row">
                                            <td colspan="3"></td>
                                            </tr>
                                            <?php
                                        } elseif ($temp_id == 6) {
                                            ?>
                                            <tr>

                                                <td class="text-center align-top"><?php echo $test ?></td>
                                                <!--<td class="text-center"><?php echo $type ?></td>-->

                                                <td class="text-center align-top"><?php echo nl2br($result); ?></td>

                                                <!--<td class="text-center"><?php echo $unit ?></td>-->
                                                <td class="text-center align-top"><?php echo $normal_range ?></td>
                                                 <td class="text-center align-top"><?php $stripped_text = strip_tags($sub_heading); echo nl2br($stripped_text); ?></td> 
                                            </tr>
                                            <tr class="spacer-row">
                                            <td colspan="4"></td>
                                            </tr>
                                            <?php
                                        } else {
                                            ?>
                                            <tr>

                                                <td class="text-center align-top"><?php echo $test ?></td>
                                                <!--<td class="text-center"><?php echo $type ?></td>-->

                                                <td class="text-center align-top"><?php echo nl2br($result); ?></td>

                                                <td class="text-center align-top"><?php echo $unit ?></td>
                                                <!--<td class="text-center"><?php echo $low_range ?></td>-->
                                                <!--<td class="text-center"><?php echo $high_range ?></td>-->
                                                <!--<td class="text-center"><?php echo $other_value ?></td>-->
                                                 <td class="text-center align-top"><?php $stripped_text = strip_tags($sub_heading); echo nl2br($stripped_text); ?></td>
                                            </tr>
                                            <tr class="spacer-row">
                                            <td colspan="4"></td>
                                            </tr>
                                            <?php
                                        }
                                    }

                                    ?>

                                </table>
                                
                                <?php
                                echo"<br>";
                                if($test_image != '' && $test_image != null){
                                  echo "<img src='$test_image' style='width:100%; height:300px;' alt='Test Image'>"; 
                                }else{

                                }
                                ?>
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
                                   $insturctionresult=null;
                                   while ($rowDatars = mysqli_fetch_array($rowrs)) {
                                    $insturctionresult = $rowDatars['instructions'];
                                    
                                }
                                if($test_instructions!=''){
  echo "<h3>Instructions</h3>
    <div class='row'>
    <div class='col'>" . nl2br($test_instructions) . "</div>
    </div>";

}

 if(isset($interpretation) && !empty(trim($interpretation)) && !is_numeric($interpretation)){
 //   $interpretation_text = strip_tags($interpretation);// echo nl2br($interpretation_text);
  echo "<h3>Interpretation</h3>
  <div class='row'>".$interpretation."</div>";

}
?>
 
</div>


 <div class="footer">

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

</div>
 <?php 
$k++;

if($k % 1 == 0){

    echo '<div style="break-after:page"></div>';
}


  } 
}
else{
    echo "<center><h3>Please Check a Checkbox</h3></center>";
    Die();
}
}
?>

<?php


// If the 'print_test2' button is clicked
if (isset($_POST['print_test2'])) {
    if (isset($_POST['check'])) {
        $check = preg_replace("/[^0-9]/", " ", $_POST['check']);
        $k = 0;

        // Loop through each selected test
        foreach ($check as $check) {
            $in_id = $check;
            echo '<br>';

            // Fetch test data from the database
            $fetchData = "SELECT c.mr_no,i.invoice_id,i.collection_date,c.mobile,c.sex,c.year, t.test_name,t.sample_quantity,s.samp_name,c.name,c.id,i.accession,inv.date FROM invoice_items as i INNER JOIN customer as c on c.id = i.cust_id INNER JOIN test as t on t.test_id =i.test_id INNER JOIN invoice as inv on inv.invoice_id = i.invoice_id INNER JOIN sample_type as s on s.samp_id = t.samp_id WHERE i.accession = '$in_id'";
            $runData1 = mysqli_query($connection, $fetchData);
            $rowData1 = mysqli_fetch_array($runData1);
            if($k==0){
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
        
        
        $splitTimeStamp1 = explode(" ",$nndate);
          $daten1 = $splitTimeStamp1[0];
          $timen1 = $splitTimeStamp1[1];
        ?>
        
        
        <center>   <div class="headp"><img src="../../images/logo.jpeg" style="height: 8rem;" alt=""></div></center>
        
        <?php echo "<p style='padding:0px; margin:0px;'>".bar128(stripcslashes($mr_no))."</p>"; ?> 
        
        <div class="grid-container">
        
          <div class="grid-item">
            <h3 for=""> Name : <?php echo $cust_name; ?></h3>
            <h3 for="">Age : <?php echo $year; ?></h3>
            <h3 for="">Gender : <?php echo ucfirst($sex); ?></h3>
            <h3 for="">Mobile No : <?php echo $mobile; ?></h3>
             <!--<h3 for="">Accession No : <?php echo $accession; ?></h3>-->
          </div>
        
          <div class="grid-item" style="padding-left: 2.2rem;">
            <h3 for="">Patient-ID : <?php echo $mr_no; ?></h3>
            <h3 for="">Registration Date : <?php echo date('g:i A,  d M Y', strtotime($date11)); ?></h3>
            <h3 for="">Reporting Date : <?php echo date('g:i A,  d M Y', strtotime($nndate)); ?></h3>
          </div>
        
         
         <!-- Here is qr code  -->
         <div class="grid-item" style="padding-left: 5rem; ">
            <p style="padding-left: 13px; margin:0px ;">Verify Patient</p>
            <?php  QRcode::png("https://lab.biotechhmc.pk/test_print_online.php?in_id=$accession", "generate_temp_qr/qr_temp.png", "Q", "3", 2);
                      ?>
                      
            <img  src="generate_temp_qr/qr_temp.png?<?php echo $accession; ?>" />
          </div> 
         <?php echo $accession;
         }?>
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
                                                <tr class="" >
                                                    <th>TEST</th>
                                                    <th>RESULTS</th>
                                                    <th>UNIT</th>
                                                    <th>NORMAL RANGE</th>
                                                    <!-- <th>SUB HEADING</th> -->
                                                </tr>
                                            <?php } elseif ($temp_id1 == 2) { ?>
        
                                                <tr class="" >
                                                    <th>TEST</th>
                                                    <th>RESULTS</th>
                                                    <th>UNIT</th>
                                                    <th>Low RANGE</th>
                                                    <th>High RANGE</th>
                                                    <th>other value</th>=
                                                    <!-- <th>SUB HEADING</th> -->
                                                </tr>
                                            <?php } elseif ($temp_id1 == 3) { ?>
        
                                                <tr  class="" >
                                                    <th>TEST</th> 
                                                    <th>RESULTS</th>
                                                </tr>
                                            <?php } elseif ($temp_id1 == 4) { ?>
        
                                                <tr class="" >
                                                    <th>TEST</th>
                                                    <th>RESULTS</th>
                                                     <!--<th>Reference Range</th> -->
                                                </tr>
                                            <?php } elseif ($temp_id1 == 5) { ?>
        
                                                <tr class="" >
                                                    <th>TEST</th>
                                                    <th>RESULTS</th>
                                                    <th>Reference Range</th> 
                                                </tr>
                                            <?php } elseif ($temp_id1 == 6) { ?>
        
                                                <tr class="" >
                                                    <th>TEST</th>
                                                    <th>type</th>
                                                    <th>RESULTS</th>
                                                    <!--<th>UNIT</th>-->
                                                    <th>Value</th>
                                                     <th>Reference Range</th> 
                                                </tr>
                                            <?php } else { ?>
        
                                                <tr class="" >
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
                                        
                                            $q = "SELECT * 
                                            FROM `results` AS r  
                                            INNER JOIN `test` ON `test`.`test_id` = `r`.`test_id`
                                            LEFT JOIN `test_images` AS `tm` ON `tm`.`invoice_id` = `r`.`invoice_id`
                                            WHERE `r`.`re_accession` = '$in_id'";
                                            $runData2 = mysqli_query($connection, $q);
                                            $interpretation=null;
                                            $test_image=null;
                                            $insturctionresult=null;
                                            $test_instructions=null;
                                            while ($rowData2 = mysqli_fetch_array($runData2)) {
                                                $temp_id = $rowData2['temp_id'];
                                                $test = $rowData2['test'];
                                                $result = $rowData2['results'];
                                                $type = $rowData2['type'];
                                                $unit = $rowData2['unit'];
                                                $test_image = $rowData2['target_file'];
                                               
                                                $normal_range = $rowData2['normal_range'];
                                                $low_range = $rowData2['low_range'];
                                                $high_range = $rowData2['high_range'];
                                                $other_value = $rowData2['other_value'];
                                                $sub_heading = $rowData2['sub_heading'];
                                                $text_field = $rowData2['text_field'];
                                                $interpretation = $rowData2['interpretation'];
                                                $test_instructions=$rowData2['instructions'];
                                                
        
        
                                                if ($temp_id == 1) {
                                                    ?>
                                                    <tr>
        
                                                        <td class="text-center align-top"><u><i><b><?php echo $test ?></b></i></u></td>
        
                                                        <td class="text-center align-top"><?php echo nl2br($result); ?></td>
                                                           
                                                        <td class="text-center align-top"><?php echo $unit ?></td>
                                                        <td class="text-center align-top"><?php echo $normal_range ?></td>
                                                        
                                                        <!-- <td class="text-center"><?php $stripped_text = strip_tags($sub_heading); echo nl2br($stripped_text);?></td> -->
                                                    </tr>
                                                    <tr class="spacer-row">
                                            <td colspan="4"></td>
                                            </tr>
                                                    <?php
                                                } elseif ($temp_id == 2) {
                                                    ?>
                                                    <tr>
        
                                                        <td class="text-center align-top"><u><i><b><?php echo $test ?></b></i></u></td>
        
                                                        <td class="text-center align-top"><?php echo nl2br($result); ?></td>
        
                                                        <td class="text-center align-top"><?php echo $unit ?></td>
                                                        <td class="text-center align-top"><?php echo $low_range ?></td>
                                                        <td class="text-center align-top"><?php echo $high_range ?></td>
                                                        <td class="text-center align-top"><?php echo $other_value ?></td>
                                                        <!-- <td class="text-center"><?php $stripped_text = strip_tags($sub_heading); echo nl2br($stripped_text);?></td> -->
        
                                                    </tr>
                                                    <tr class="spacer-row">
                                            <td colspan="6"></td>
                                            </tr>
                                                    <?php
                                                } elseif ($temp_id == 3) {
                                                    ?>
                                                    <tr>
                                                       
                                                        <td class="text-center align-top"><u><i><b><?php echo $test_name ?></b></i></u></td>
                                                        <td class="text-center align-top"><?php echo nl2br($result); ?></td>
        
                                                    </tr>
                                                    <tr class="spacer-row">
                                            <td colspan="2"></td>
                                            </tr>
                                                    <?php
                                                } elseif ($temp_id == 4) {
                                                    ?>
                                                    <tr>
        
                                                        <td class="text-center align-top"><u><i><b><?php echo $test ?></b></i></u></td>
                                                        <td class="text-center align-top"><?php echo nl2br($result); ?></td>
        
                                                         <td class="text-center align-top"><?php $stripped_text = strip_tags($sub_heading); echo nl2br($stripped_text); ?></td> 
        
                                                    </tr>
                                                    <tr class="spacer-row">
                                            <td colspan="3"></td>
                                            </tr>
                                                    <?php
                                                } elseif ($temp_id == 5) {
                                                    ?>
                                                    <tr>
        
                                                        <td class="text-center align-top"><u><i><b><?php echo $test ?></b></i></u></td>
        
                                                        <td class="text-center align-top"><?php echo nl2br($result); ?></td>
        
                                                         <td class="text-center align-top"><?php $stripped_text = strip_tags($sub_heading); echo nl2br($stripped_text);?></td> 
        
                                                    </tr>
                                                    <tr class="spacer-row">
                                            <td colspan="3"></td>
                                            </tr>
                                                    <?php
                                                } elseif ($temp_id == 6) {
                                                    ?>
                                                    <tr>
        
                                                        <td class="text-center align-top"><u><i><b><?php echo $test ?></b></i></u></td>
                                                        <!--<td class="text-center"><?php echo $type ?></td>-->
        
                                                        <td class="text-center align-top"><?php echo nl2br($result); ?></td>
        
                                                        <!--<td class="text-center"><?php echo $unit ?></td>-->
                                                        <td class="text-center align-top"><?php echo $normal_range ?></td>
                                                         <td class="text-center align-top"><?php $stripped_text = strip_tags($sub_heading); echo nl2br($stripped_text); ?></td> 
        
                                                    </tr>
                                                    <tr class="spacer-row">
                                            <td colspan="4"></td>
                                            </tr>
                                                    <?php
                                                } else {
                                                    ?>
                                                    <tr>
        
                                                        <td class="text-center align-top"><u><i><b><?php echo $test ?></b></i></u></td>
                                                        <!--<td class="text-center"><?php echo $type ?></td>-->
        
                                                        <td class="text-center align-top"><?php echo nl2br($result); ?></td>
        
                                                        <td class="text-center align-top"><?php echo $unit ?></td>
                                                        <!--<td class="text-center"><?php echo $low_range ?></td>-->
                                                        <!--<td class="text-center"><?php echo $high_range ?></td>-->
                                                        <!--<td class="text-center"><?php echo $other_value ?></td>-->
                                                         <td class="text-center align-top"><?php $stripped_text = strip_tags($sub_heading); echo nl2br($stripped_text); ?></td> 
        
                                                    </tr>
                                                    <tr class="spacer-row">
                                            <td colspan="4"></td>
                                            </tr>
                                                    <?php
                                                }
                                            }
        
                                            ?>
        
                                        </table>
                                        
                                        <?php
                                        if($test_image != '' && $test_image != null){
                                          echo "<img src='$test_image' style='width:100%; height:300px;' alt='Test Image'>"; 
                                        }else{
        
                                        }
                                        ?>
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
                                           $insturctionresult=null;
                                           while ($rowDatars = mysqli_fetch_array($rowrs)) {
                                            $insturctionresult = $rowDatars['instructions'];
                                            
                                        }
                                        if($test_instructions!=''){
          echo "<h3>Instructions</h3>
            <div class='row'>
            <div class='col'>" . nl2br($test_instructions) . "</div>
            </div>";
        
        }
        
         if(isset($interpretation) && !empty(trim($interpretation)) && !is_numeric($interpretation)){
            //$interpretation_text = strip_tags($interpretation);
          echo "<h3>Interpretation</h3>
          <div class='row'>".$interpretation."</div>";
        
        }
        echo "<br>";

            $k++;
        } ?>
         <div class="footer">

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

</div>
<?php

        // If there are selected tests, display the print button for selected tests
        if ($k > 0) {
            echo '<script>window.print();</script>';
        } else {
            echo "<center><h3>Please Check a Checkbox</h3></center>";
            exit; // Terminate script if no checkboxes are checked
        }
    }
}
?>
<script type="text/javascript">
  window.onload=function(){
    window.print();
     window.onafterprint = function() {
     window.location.href = 'complete-test.php';
    } 
  }
</script>