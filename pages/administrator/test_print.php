    

 <?php
include "includes/header.php";
include "../../assets/plugins/qr/qrlib.php"; 
if (isset($_GET['in_id'])) {
    $in_id = $_GET['in_id'];


    $query1 = "SELECT c.mr_no,i.invoice_id,i.collection_date,c.mobile,c.sex,c.year, t.test_name,t.sample_quantity,s.samp_name,c.name,c.id,i.accession,inv.date FROM invoice_items as i INNER JOIN customer as c on c.id = i.cust_id INNER JOIN test as t on t.test_id =i.test_id INNER JOIN invoice as inv on inv.invoice_id = i.invoice_id INNER JOIN sample_type as s on s.samp_id = t.samp_id WHERE i.accession = '$in_id'";
    $runData1 = mysqli_query($connection, $query1);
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
  *{
    font-size: 12px;
  }
</style>

<div class="container-fluid">
       <!-- print  -->
       <div class="row p-3">
          
    
           <div class="col-md text-center"><img src="../../images/logo.jpeg" style="height: 10rem; width= 6rem; " alt=""></div>
       </div>
       <!------------------------------ page text ---------------------------- -->

       <div class="row pl-5 pdingtop">
  
  <div class="col">
    <div class="row">
    <div class="col"><h3 for="">Patient Name : <?php echo $cust_name; ?></h3></div>
  </div>
  <div class="row">
    <div class="col"><h3 for="">Mr No : <?php echo $invoice_id; ?></h3></div>
  </div>
  <div class="row">
    <div class="col"><h3 for="">Age : <?php echo $year; ?></h3></div>
  </div>
   <div class="row">
    <div class="col"><h3 for="">Mobile : <?php echo $mobile; ?></h3></h3></div>
  </div>
   <!-- <div class="row">
    <div class="col"><h3 for="">Invoice : <?php echo $invoice_id; ?></h3></h3></div>
  </div> -->
</div>
  <div class="col">
  <div class="row">
    <div class="col"><h3 for="">Gender : <?php echo $sex; ?></h3></div>
  </div>  
  <div class="row">
    <div class="col"><h3 for="">Reporting Date : <?php echo date('g:i A, l - d M Y', strtotime($date11)); ?></h3></div>
  </div> 
  <div class="row">
    <div class="col"><h3 for="">Receiving Date : <?php echo date('g:i A, l - d M Y', strtotime($date)); ?></h3></div>
  </div> 
  
  </div>
 <div class="col text-center ">
<h5 class="text-uppercase">Verify Patient</h5>

<?php  QRcode::png("https://lab.biotechhmc.pk/invoice_print_online.php?in_id=$invoice_id", "generate_temp_qr/qr_temp.png", "Q", "3", 2);
              ?>
  
              <img src="generate_temp_qr/qr_temp.png?<?php echo $invoice_id; ?>" />
    </div>
  

</div>

  <hr class="font-weight-bold">
  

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

                    ?>
                    <div class="row pt-2"><!-- rowl2 -->
                        <div class="col-lg-3 ">
                            <h2 class="text-center text-uppercase mt-5"><?php echo $test_name ?></h2>

                        </div>
                    </div>
                    <div class="row pt-5 pl-md-4">
                        <div class="col table-responsive text-center">
                            <div class="bdrus table " style="overflow-x:auto;">
                                <table class="tbl">

                                    <?php $q1 = "SELECT * FROM `temp_range` as tm  WHERE tm.test_id = '$value' ";
                                    $runData3 = mysqli_query($connection, $q1);
                                    $rowData3 = mysqli_fetch_array($runData3);
                                    $temp_id1 = $rowData3['temp_id'];

                                    if ($temp_id1 == 1) {
                                        ?>
                                        <tr class=" tblheadbgclr" style="background-color:#e6e6e6 ;">
                                            <th>TEST</th>
                                            <th>RESULTS</th>
                                            <th>UNIT</th>
                                            <th>NORMAL RANGE</th>
                                            <!-- <th>SUB HEADING</th> -->
                                        </tr>
                                    <?php } elseif ($temp_id1 == 2) { ?>

                                        <tr class=" tblheadbgclr text-uppercase" style="background-color:#e6e6e6 ;">
                                            <th>TEST</th>
                                            <th>RESULTS</th>
                                            <th>UNIT</th>
                                            <th>Low RANGE</th>
                                            <th>High RANGE</th>
                                            <th>other value</th>
                                            <!-- <th>SUB HEADING</th> -->
                                        </tr>
                                    <?php } elseif ($temp_id1 == 3) { ?>

                                        <tr class=" tblheadbgclr text-uppercase" style="background-color:#e6e6e6 ;">
                                            <th>Results</th>

                                        </tr>
                                    <?php } elseif ($temp_id1 == 4) { ?>

                                        <tr class=" tblheadbgclr text-uppercase" style="background-color:#e6e6e6 ;">
                                            <th>TEST</th>
                                            <th>RESULTS</th>
                                            <!-- <th>SUB HEADING</th> -->
                                        </tr>
                                    <?php } elseif ($temp_id1 == 5) { ?>

                                        <tr class=" tblheadbgclr text-uppercase" style="background-color:#e6e6e6 ;">
                                            <th>TEST</th>
                                            <th>RESULTS</th>
                                            <!-- <th>SUB HEADING</th> -->
                                        </tr>
                                    <?php } elseif ($temp_id1 == 6) { ?>

                                        <tr class=" tblheadbgclr text-uppercase" style="background-color:#e6e6e6 ;">
                                            <th>TEST</th>
                                            <th>type</th>
                                            <th>RESULTS</th>
                                            <th>UNIT</th>
                                            <th>NORMAL RANGE</th>
                                            <!-- <th>SUB HEADING</th> -->
                                        </tr>
                                    <?php } else { ?>

                                        <tr class=" tblheadbgclr text-uppercase" style="background-color:#e6e6e6 ;">
                                            <th>TEST</th>
                                            <th>type</th>
                                            <th>RESULTS</th>
                                            <th>UNIT</th>
                                            <th>Low RANGE</th>
                                            <th>High RANGE</th>
                                            <th>other value</th>
                                            <!-- <th>SUB HEADING</th> -->
                                        </tr>
                                    <?php } ?>



                                    <?php
                                    $q = "SELECT * FROM `results` as r  WHERE r.re_accession = '$in_id' ";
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
                                        // $sub_heading = $rowData2['sub_heading'];
                                        $text_field = $rowData2['text_field'];


                                        if ($temp_id == 1) {
                                            ?>
                                            <tr >

                                                <td class="text-center"><?php echo $test ?></td>

                                                 <td class="text-center"><?php echo $result ?></td>
                                                   
                                                <td class="text-center"><?php echo $unit ?></td>
                                                <td class="text-center"><?php echo $normal_range ?></td>
                                                <!-- <td class="text-center"><?php echo $sub_heading ?></td> -->

                                            </tr>
                                            <?php
                                        } elseif ($temp_id == 2) {
                                            ?>
                                            <tr>

                                                <td class="text-center"><?php echo $test ?></td>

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
                                            <tr>
                                                <td class="text-center"><?php echo $result ?></td>


                                            </tr>
                                            <?php
                                        } elseif ($temp_id == 4) {
                                            ?>
                                            <tr>

                                                <td class="text-center"><?php echo $test ?></td>
                                                <td class="text-center"><?php echo $result ?></td>

                                                <!-- <td class="text-center"><?php echo $sub_heading ?></td> -->

                                            </tr>
                                            <?php
                                        } elseif ($temp_id == 5) {
                                            ?>
                                            <tr>

                                                <td class="text-center"><?php echo $test ?></td>

                                               <td class="text-center"><?php echo $result ?></td>

                                                <!-- <td class="text-center"><?php echo $sub_heading ?></td> -->

                                            </tr>
                                            <?php
                                        } elseif ($temp_id == 6) {
                                            ?>
                                            <tr>

                                                <td class="text-center"><?php echo $test ?></td>
                                                <td class="text-center"><?php echo $type ?></td>

                                               <td class="text-center"><?php echo $result ?></td>

                                                <td class="text-center"><?php echo $unit ?></td>
                                                <td class="text-center"><?php echo $normal_range ?></td>
                                                <!-- <td class="text-center"><?php echo $sub_heading ?></td> -->

                                            </tr>
                                            <?php
                                        } else {
                                            ?>
                                            <tr>

                                                <td class="text-center"><?php echo $test ?></td>
                                                <td class="text-center"><?php echo $type ?></td>

                                               <td class="text-center"><?php echo $result ?></td>

                                                <td class="text-center"><?php echo $unit ?></td>
                                                <td class="text-center"><?php echo $low_range ?></td>
                                                <td class="text-center"><?php echo $high_range ?></td>
                                                <td class="text-center"><?php echo $other_value ?></td>
                                                <!-- <td class="text-center"><?php echo $sub_heading ?></td> -->

                                            </tr>
                                            <?php
                                        }
                                    } 
                                    ?>

                                </table>
                            </div>

                        </div>
                    </div>
                    <!-- /table  -->

                    <?php

                }
                ?>

             
            </div><!-- col -->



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
include "includes/footer.php";
?>
 <script type="text/javascript">
  window.onload=function(){
    window.print();
     window.onafterprint = function() {
      window.location.href = 'laboratory-reports.php';
    } 
  }
</script>

<script>

    var today = new Date();
    var dd = ("0" + (today.getDate())).slice(-2);
    var mm = ("0" + (today.getMonth() + 1)).slice(-2);
    var yyyy = today.getFullYear();
    today = yyyy + '-' + mm + '-' + dd;
    $("#todays-date").attr("value", today);
</script>
</body>
</html>

