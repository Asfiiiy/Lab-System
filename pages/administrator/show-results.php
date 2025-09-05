<?php
include "includes/header.php";

if (isset($_GET['in_id'])) {
    $in_id = $_GET['in_id'];
    $invoice_id = $_GET['invoice_id'];
   
    $query1 = "SELECT c.mr_no,i.invoice_id, t.test_name,t.sample_quantity,s.samp_name,c.name,c.id,i.accession FROM invoice_items as i INNER JOIN customer as c on c.id = i.cust_id INNER JOIN test as t on t.test_id =i.test_id INNER JOIN invoice as inv on inv.invoice_id = i.invoice_id INNER JOIN sample_type as s on s.samp_id = t.samp_id WHERE i.invoice_id = '$invoice_id'";
    $runData1 = mysqli_query($connection, $query1);
   $rowData1 = mysqli_fetch_array($runData1);

    $cust_id = $rowData1['id'];
    $cust_name = $rowData1['name'];
    $mr_no = $rowData1['id'];
    $invoice_id = $rowData1['invoice_id'];
     $accession = $rowData1['accession'];
    $myArray = [];

   
}?>
&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp
 <div class="btn-group">
    <a href="laboratory-reports.php"> <button type="button" class="btn" style="background-color:#0098d2; color:white;">Collect Sample</button></a>
    &nbsp
   <a href="pending_testing.php"> <button type="button" class="btn" style="background-color:#0098d2; color:white;">Pending Tests</button></a>
   &nbsp
    <a href="test-validation.php"><button type="button" class="btn" style="background-color:#0098d2; color:white;">Test Validation</button></a>
    &nbsp
   <a href="complete-test.php"> <button type="button" class="btn" style="background-color:#0098d2; color:white;">Completed Tests</button></a>
   &nbsp
  </div>


<p></p>
<form action="" method="post">


    <div class="container-fluid">
        <div class="row p-3">
            <div class="col font-weight-bold"><h5>Edit Laboratory Report</h5></div>
        </div>
        <div class="row pl-5 pr-5  ">
            <div class="col">
                <div class="row">
                    <div class="col-lg-3">
                        <div class="input-group mb-3 shadow patientrdus1 patientrdus">

                            <input type="search" value="<?php echo $cust_name ?>" class="form-control patientrdus"
                                   disabled placeholder="New Patient" aria-label="Username"
                                   aria-describedby="basic-addon1">
                            <div class="input-group-prepend ">
                                <span class="input-group-text navbarcolor text-white  patientrdus1" id="basic-addon1"><i
                                            class="fa-solid fa-magnifying-glass"></i></span>
                            </div>
                        </div>
                    </div>
              
                    <div class="col-lg-4">
                        <div class="row text-center">
                            <div class="col-md">
                                <form>
                                    <div class="form-group row ">
                                        <label for="inputPassword"
                                               class="col-lg-3 col-form-label font-weight-bold">Lab# </label>
                                        <div class="col-lg-6">
                                            <input type="text" class="form-control" id="inputPassword"
                                                   value="<?php echo $invoice_id ?>" disabled placeholder="">
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="col">
                                <form>
                                    <div class="form-group row ">
                                        <label for="inputPassword"
                                               class="col-lg-3 col-form-label font-weight-bold">MR# </label>
                                        <div class="col-lg-6">
                                            <input type="text" class="form-control" id="inputPassword"
                                                   value="<?php echo $mr_no ?>" disabled placeholder="">
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col ">
                        <form>
                            <div class="form-group row ">
                                <div class="col-lg">
                                    <input type="date" class="form-control" id="todays-date" value="">
                                </div>
                            </div>
                        </form>
                    </div>
                    <!-- new code for all 
                 -->
                 <div class="col-md  ">
                            <div class="float-right row font-weight-bold text-uppercase rondradio  text-white shadow p-3 ">

<div class="form-check form-check-inline  ">
  <input class="form-check-input " type="radio" name="confirmall" id="Acceptall" value="Acceptall">
  <label class="form-check-label text-success" for="Acceptall" >Accept All</label>
</div>
<div class="form-check form-check-inline">
  <input class="form-check-input " type="radio" name="confirmall" id="Rejectall" value="Rejectall">
  <label class="form-check-label text-danger" for="Rejectall">Reject All</label>
</div>
</div>
                        </div>
                </div>
             

<?php

    $query1 = "SELECT c.mr_no,i.invoice_id, t.test_name,t.sample_quantity,s.samp_name,c.name,c.id,i.accession FROM invoice_items as i INNER JOIN customer as c on c.id = i.cust_id INNER JOIN test as t on t.test_id =i.test_id INNER JOIN invoice as inv on inv.invoice_id = i.invoice_id INNER JOIN sample_type as s on s.samp_id = t.samp_id WHERE i.invoice_id = '$invoice_id' AND i.status='1'";
    $runData1 = mysqli_query($connection, $query1);
    while($rowData1 = mysqli_fetch_array($runData1)){

    $cust_id = $rowData1['id'];
    $cust_name = $rowData1['name'];
    $mr_no = $rowData1['id'];
    $invoice_id = $rowData1['invoice_id'];
   
     $accession = $rowData1['accession'];
    $myArray = [];
?>







                <?php

                $query2 = "SELECT t.test_name,t.test_id FROM invoice_items as i
    INNER JOIN test as t on t.test_id =i.test_id
    WHERE i.accession = '$accession'";
                $runData = mysqli_query($connection, $query2);
                $l = 0;

                while ($rowData = mysqli_fetch_array($runData)) {
                    $l++;
                    $test_id = $rowData['test_id'];
                    $test_name = $rowData['test_name'];
                    $myArray[] = $test_id;
                    ?>
 <div class="row pt-2"><!-- rowl2 -->
<div class="col-lg-3 ">
    <input type="text" name="test[]"
           class="form-control shadow bdrus text-uppercase font-weight-bold"
           value="<?php echo $test_name ?>" placeholder="" readonly>

</div>
<?php
                    foreach ($myArray as $value) {
//                        echo $value;
                    }

                    ?>
                  
                        <div class="col-md pr-5 ">
                            <div class="float-right row font-weight-bold text-uppercase rondradio  text-white shadow p-3 ">

<div class="form-check form-check-inline  ">
    <!-- <input type="text" value="<?php echo $accession?>"> -->
  <!-- <input class="form-check-input " type="radio" name="confirm" id="Accept" value="Accept"> -->
 <button name="acceptone" value="<?php echo $accession?>" class="text-success"> Accept</button>
</div>
<div class="form-check form-check-inline">
  <!-- <input class="form-check-input " type="radio" name="confirm" id="Reject" value="Reject">
  <label class="form-check-label text-danger" for="Reject">Reject</label> -->
 <button name="recjectone" value="<?php echo $accession?>" class="text-danger"> Reject</button>
  
</div>
</div>
                        </div>
                    </div>
                    <div class="row pt-4 pl-md-4">
                        <div class="col">
                            <div class="shadow bdrus table " style="overflow-x:auto;">
                                <table class="tbl">

                                    <?php   $q1 = "SELECT * FROM `temp_range` as tm  WHERE tm.test_id = '$value' ";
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
                                            <th>SUB HEADING</th>
                                        </tr>
                                    <?php } elseif ($temp_id1 == 2) { ?>

                                        <tr class=" tblheadbgclr text-uppercase" style="background-color:#e6e6e6 ;">
                                            <th>TEST</th>
                                            <th>RESULTS</th>
                                            <th>UNIT</th>
                                            <th>Low RANGE</th>
                                            <th>High RANGE</th>
                                            <th>other value</th>
                                            <th>SUB HEADING</th>
                                        </tr>
                                    <?php } elseif ($temp_id1 == 3) { ?>

                                        <tr class=" tblheadbgclr text-uppercase" style="background-color:#e6e6e6 ;">
                                            <th>Results</th>

                                        </tr>
                                    <?php } elseif ($temp_id1 == 4) { ?>

                                        <tr class=" tblheadbgclr text-uppercase" style="background-color:#e6e6e6 ;">
                                            <th>TEST</th>
                                            <th>RESULTS</th>
                                            <th>SUB HEADING</th>
                                        </tr>
                                    <?php } elseif ($temp_id1 == 5) { ?>

                                        <tr class=" tblheadbgclr text-uppercase" style="background-color:#e6e6e6 ;">
                                            <th>TEST</th>
                                            <th>RESULTS</th>
                                            <th>SUB HEADING</th>
                                        </tr>
                                    <?php } elseif ($temp_id1 == 6) { ?>

                                        <tr class=" tblheadbgclr text-uppercase" style="background-color:#e6e6e6 ;">
                                            <th>TEST</th>
                                            <th>type</th>
                                            <th>RESULTS</th>
                                            <th>UNIT</th>
                                            <th>NORMAL RANGE</th>
                                            <th>SUB HEADING</th>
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
                                            <th>SUB HEADING</th>
                                        </tr>
                                    <?php } ?>



                                    <?php
                                    $q = "SELECT * FROM `results` as r  WHERE r.re_accession = '$accession' ";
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


                                        if ($temp_id == 1) {
                                            
                                            ?>
                                            <tr>

                                                <td><?php echo $test ?></td>

                                                 <td><?php echo $result ?></td>
                                                   
                                                <td><?php echo $unit ?></td>
                                                <td><?php echo $normal_range ?></td>
                                                <td><?php echo $sub_heading ?></td>

                                            </tr>
                                            <?php
                                        } elseif ($temp_id == 2) {
                                            ?>
                                            <tr>

                                                <td><?php echo $test ?></td>

                                                <td><?php echo $result ?></td>

                                                <td><?php echo $unit ?></td>
                                                <td><?php echo $low_range ?></td>
                                                <td><?php echo $high_range ?></td>
                                                <td><?php echo $other_value ?></td>
                                                <td><?php echo $sub_heading ?></td>

                                            </tr>
                                            <?php
                                        } elseif ($temp_id == 3) {
                                            ?>
                                            <tr>
                                                <td><?php echo $result ?></td>


                                            </tr>
                                            <?php
                                        } elseif ($temp_id == 4) {
                                            ?>
                                            <tr>

                                                <td><?php echo $test ?></td>
                                                <td><?php echo $result ?></td>

                                                <td><?php echo $sub_heading ?></td>

                                            </tr>
                                            <?php
                                        } elseif ($temp_id == 5) {
                                            ?>
                                            <tr>

                                                <td><?php echo $test ?></td>

                                               <td><?php echo $result ?></td>

                                                <td><?php echo $sub_heading ?></td>

                                            </tr>
                                            <?php
                                        } elseif ($temp_id == 6) {
                                            ?>
                                            <tr>

                                                <td><?php echo $test ?></td>
                                                <td><?php echo $type ?></td>

                                               <td><?php echo $result ?></td>

                                                <td><?php echo $unit ?></td>
                                                <td><?php echo $normal_range ?></td>
                                                <td><?php echo $sub_heading ?></td>

                                            </tr>
                                            <?php
                                        } else {
                                            ?>
                                            <tr>

                                                <td><?php echo $test ?></td>
                                                <td><?php echo $type ?></td>

                                               <td><?php echo $result ?></td>

                                                <td><?php echo $unit ?></td>
                                                <td><?php echo $low_range ?></td>
                                                <td><?php echo $high_range ?></td>
                                                <td><?php echo $other_value ?></td>
                                                <td><?php echo $sub_heading ?></td>

                                            </tr>
                                            <?php
                                        }
                                    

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

                                  ?>
                                <!--  <h3>Instructions</h3>-->
                                <!--<div class="row">-->
                                <!--    <div class="col"> <?php echo $insturctionresult;?>-->
                                
                                <!--    </div>-->
                                <!--</div>-->

                <!-- textarea -->
               <!--  <div class="row pl-md-5 pr-md-5">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="exampleFormControlTextarea1"><span
                                        class="font-weight-bold">Staff Comments</span></label>
                            <textarea class="form-control shadow" id="exampleFormControlTextarea1" rows="3" value="">
                       </textarea>
                        </div>
                    </div>
                </div> --><!-- /textarea" -->
            </div><!-- col -->


        </div><!-- row -->
        <div class="row py-4 pr-md-5">
            <div class="col-md-12 patientcent">
                <button name="savaData88" class="btn navbarcolor text-white">SAVE</button>
            </div>
        </div>
    </div>  <!-- container -->

</form>


<?php
if(!isset( $in_id)){
    echo" <script> window.location.href = 'test-validation.php'; </script>";
    
   }
   $urlrsult="show-results.php?in_id= $accession & invoice_id=$invoice_id &customer_id=$mr_no";
// code for accept one by one 
if(isset($_POST['acceptone'])){
    $acceptone = $_POST['acceptone'];
    // echo $acceptone;
    $insertoneacpt = "UPDATE `invoice_items` as iv SET `status`='2'  WHERE (iv.invoice_id ='$invoice_id' and iv.status='1') and iv.accession='$acceptone'";
    $runoneacpt = mysqli_query($connection, $insertoneacpt); 

    if($runoneacpt>0){

 echo "<!DOCTYPE html>
          <html>
            <body>
              <script>
              Swal.fire(
              'Valid !',
              'Test Completed Successfully',
              'success'
              ).then((result) => {
              if (result.isConfirmed) {
              window.location.href= '$urlrsult';
              }
              });
              </script>
            </body>
          </html>";
   
          } else {
            echo "<!DOCTYPE html>
          <html>
            <body>
              <script>
              Swal.fire(
              'Error !',
              'Some error occure',
              'error'
              ).then((result) => {
              if (result.isConfirmed) {
              window.location.href = 'test-validation.php';
              }
              });
              </script>
            </body>
          </html>";
          }
}
// code for reject one by one 
else if(isset($_POST['recjectone'])){
    $recjectone = $_POST['recjectone'];
    

    $inertonerej = "UPDATE `invoice_items` as iv SET `status`='0'  WHERE (iv.invoice_id ='$invoice_id' and iv.status='1') And  iv.accession='$recjectone' ";
    $runonerej = mysqli_query($connection, $inertonerej);

if($runonerej){

   $deletone = "DELETE FROM `results` WHERE `invoice_id` = '$invoice_id' and results.re_accession='$recjectone' ";
    $runreone = mysqli_query($connection, $deletone);

  
    echo "<!DOCTYPE html>
          <html>
            <body>
              <script>
              Swal.fire(
              'Not Valid !',
              'Sended To Pending Test',
              'success'
              ).then((result) => {
              if (result.isConfirmed) {
              window.location.href= '$urlrsult';
              }
              });
              </script>
            </body>
          </html>";
          } 
          else {
            echo "<!DOCTYPE html>
          <html>
            <body>
              <script>
              Swal.fire(
              'Error !',
              ' Some error occure',
              'error'
              ).then((result) => {
              if (result.isConfirmed) {
              window.location.href = 'test-validation.php';
              }
              });
              </script>
            </body>
          </html>";
          }
}
if (isset($_POST['savaData88'])) {

    $check = $_POST['confirmall'];

   if ($check == "Acceptall") {
       
        $insert22 = "UPDATE `invoice_items` as iv SET `status`='2'  WHERE iv.invoice_id ='$invoice_id' and iv.status='1' ";
        $run22 = mysqli_query($connection, $insert22); 

        if($run22){

        echo "<!DOCTYPE html>
              <html>
                <body>
                  <script>
                  Swal.fire(
                  'Valid !',
                  'Test Completed Successfully',
                  'success'
                  ).then((result) => {
                  if (result.isConfirmed) {
                  window.location.href= 'test-validation.php';
                  }
                  });
                  </script>
                </body>
              </html>";
              } else {
                echo "<!DOCTYPE html>
              <html>
                <body>
                  <script>
                  Swal.fire(
                  'Error !',
                  'Some error occure',
                  'error'
                  ).then((result) => {
                  if (result.isConfirmed) {
                  window.location.href = 'test-validation.php';
                  }
                  });
                  </script>
                </body>
              </html>";
              }
        

     
   } 

   else {
      
       $insert22 = "UPDATE `invoice_items` as iv SET `status`='0'  WHERE iv.invoice_id ='$invoice_id' and iv.status='1' ";
        $run223 = mysqli_query($connection, $insert22);

if($run223){
    
       $delete22 = "DELETE FROM `results` WHERE `invoice_id` = '$invoice_id' ";
        $run2222 = mysqli_query($connection, $delete22);

      
        echo "<!DOCTYPE html>
              <html>
                <body>
                  <script>
                  Swal.fire(
                  ' Not Valid !',
                  'Sended To Pending Test',
                  'success'
                  ).then((result) => {
                  if (result.isConfirmed) {
                  window.location.href= 'test-validation.php';
                  }
                  });
                  </script>
                </body>
              </html>";
              } 
              else {
                echo "<!DOCTYPE html>
              <html>
                <body>
                  <script>
                  Swal.fire(
                  'Error !',
                  ' Some error occure',
                  'error'
                  ).then((result) => {
                  if (result.isConfirmed) {
                  window.location.href = 'test-validation.php';
                  }
                  });
                  </script>
                </body>
              </html>";
              }

       

   }
   
}
 

?>

<?php
include "includes/footer.php";
?>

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