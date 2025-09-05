<?php																																										
include"includes/header.php";

$query2 ="SELECT COUNT(c.id) as totalpatient FROM customer as c where DATE(c.date)=CURDATE()";
              $runData = mysqli_query($connection,$query2);
              $rowData = mysqli_fetch_array($runData);
                $totalpatient = $rowData['totalpatient'];


$query3 ="SELECT COUNT(ie.item_id) as pendt from`invoice_items`as ie
              INNER join invoice as inv on inv.invoice_id= ie.`invoice_id` where ie.status=0 and test_id !=0 AND DATE(inv.date)=CURDATE()";
              $runData1 = mysqli_query($connection,$query3);
              $rowData1 = mysqli_fetch_array($runData1);
                $pendt = $rowData1['pendt'];

 

 $query4 ="SELECT COUNT(ie.item_id) as pend from`invoice_items`as ie
              INNER join invoice as inv on inv.invoice_id= ie.`invoice_id` where ie.status=1 AND DATE(inv.date)=CURDATE()";
              $runData2 = mysqli_query($connection,$query4);
              $rowData2 = mysqli_fetch_array($runData2);
                $pend = $rowData2['pend'];

$query5 ="SELECT COUNT(ie.item_id) as pen from`invoice_items`as ie
              INNER join invoice as inv on inv.invoice_id= ie.`invoice_id` where ie.status=2 AND DATE(inv.date)=CURDATE()";
              $runData3 = mysqli_query($connection,$query5);
              $rowData3 = mysqli_fetch_array($runData3);
                $pen = $rowData3['pen'];    








$query22 ="SELECT COUNT(c.id) as totalpatient1 FROM customer as c ";
              $runData = mysqli_query($connection,$query22);
              $rowData = mysqli_fetch_array($runData);
                $totalpatient1 = $rowData['totalpatient1'];


$query33 ="SELECT COUNT(ie.item_id) as pendt1 from`invoice_items`as ie
              INNER join invoice as inv on inv.invoice_id= ie.`invoice_id` where ie.status=0 and test_id !=0";
              $runData1 = mysqli_query($connection,$query33);
              $rowData1 = mysqli_fetch_array($runData1);
                $pendt1 = $rowData1['pendt1'];

 

 $query44 ="SELECT COUNT(ie.item_id) as pend1 from`invoice_items`as ie
              INNER join invoice as inv on inv.invoice_id= ie.`invoice_id` where ie.status=1 ";
              $runData2 = mysqli_query($connection,$query44);
              $rowData2 = mysqli_fetch_array($runData2);
                $pend1 = $rowData2['pend1'];

$query55 ="SELECT COUNT(ie.item_id) as pen1 from`invoice_items`as ie
              INNER join invoice as inv on inv.invoice_id= ie.`invoice_id` where ie.status=2 ";
              $runData3 = mysqli_query($connection,$query55);
              $rowData3 = mysqli_fetch_array($runData3);
                $pen1 = $rowData3['pen1'];                  

               ?>


<style>

.zoom {
  padding: 20px;
  /* background-color: green; */
  transition: transform .2s;
 
  margin: 0 auto;
}

.zoom:hover {
  -ms-transform: scale(1.1); /* IE 9 */
  -webkit-transform: scale(1.1); /* Safari 3-8 */
  transform: scale(1.1);
  background-image: linear-gradient( #2ac4f4, #fff); 
}
.zoom{
    background-image: linear-gradient( #ADD8E6, #fff);}
</style>
<h3 class=" text-uppercase mt-5 ml-5">Daywise Report</h3>
<div class="row mx-3 mt-3">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4 ">
                            <div class="card border-left-primary shadow h-100 py-2 zoom ">
                                <div class="card-body ">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col ">
                                            <div class="text-xs font-weight-bold  text-uppercase mb-1">
                                                Patients visit today</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalpatient ?></div>
                                        </div>
                                        <div class="col-auto">
                                            
                                            <i class="fa-solid fa-2x fa-hospital-user"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2 zoom">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col ">
                                            <div class="text-xs font-weight-bold  text-uppercase mb-1">
                                                pending test</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $pendt ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-2x fa-spinner"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                          <!-- Earnings (Monthly) Card Example -->
                          <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2 zoom">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col ">
                                            <div class="text-xs font-weight-bold  text-uppercase mb-1">
                                                Test for Validation</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $pend ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fa-solid fa-2x fa-check"></i>
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                          <!-- Earnings (Monthly) Card Example -->
                          <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2 zoom">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col ">
                                            <div class="text-xs font-weight-bold  text-uppercase mb-1">
                                                Completed test</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $pen ?></div>
                                        </div>
                                        <div class="col-auto">
                                           <i class="fa-solid fa-2x fa-check-double"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


<h3 class=" text-uppercase mt-3 ml-5">OverAll Reports</h3>
<div class="row mx-3 mt-3">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4 ">
                            <div class="card border-left-primary shadow h-100 py-2 zoom ">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col ">
                                            <div class="text-xs font-weight-bold  text-uppercase mb-1">
                                                Patients visit </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalpatient1 ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fa-solid fa-2x fa-hospital-user"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2 zoom bgcolorme">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col ">
                                            <div class="text-xs font-weight-bold  text-uppercase mb-1">
                                                pending test</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $pendt1 ?></div>
                                        </div>
                                        <div class="col-auto">
                                           <i class="fas fa-2x fa-spinner"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                          <!-- Earnings (Monthly) Card Example -->
                          <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2 zoom">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col ">
                                            <div class="text-xs font-weight-bold  text-uppercase mb-1">
                                                Test for Validation</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $pend1 ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fa-solid fa-2x fa-check"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                          <!-- Earnings (Monthly) Card Example -->
                          <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2 zoom">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col ">
                                            <div class="text-xs font-weight-bold  text-uppercase mb-1">
                                                Completed test</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $pen1 ?></div>
                                        </div>
                                        <div class="col-auto">
                                           <i class="fa-solid fa-2x fa-check-double"></i>
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>



</div>
<?php
include"includes/footer.php";
 ?>
</body>
</html>