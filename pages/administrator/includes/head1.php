<?php

$fetchData122= "SELECT * FROM `system_users` WHERE id='$user_id'";
$runData122 = mysqli_query($connection,$fetchData122);
$rowData122 = mysqli_fetch_array($runData122);

  $name1       = $rowData122['name'];
  $username1       = $rowData122['username'];

 
 ?>
<style>
    .dropdown-content>a{
  text-decoration: none;
  color: black;
}
    .container-fluid{
        /* padding-left: 0;
        padding-right: 0; */
    }
    #head1{
        text-align: center;
        padding-top: 10px;
    }
    .mb-5 {
    margin-bottom: 1rem!important;}


/* .rounded {
    border-radius: 1.25rem!important;} */
    #bg{
        background-color: red;
        color: white;
        font-weight: bold;
    }
    #txt{
        color: white;
        font-size:small;
    }

.btr{
    border: 1px solid white;
    border-radius: 15px;
    width: 80px;
}
.brds{
  border-radius: 0px 0px 20px 20px;
}
#hed2{
    padding-left: 40%;
}
#pading2{
    padding-left: 20px;
    padding-top: 12px;
    
}
#wd{
 
  background-color: aliceblue;
  color: black;
 border-bottom: 1px solid aliceblue;
 border-radius: 30px 20px 20px 40px;
}
.navbarcolor{
  background-color: #2ac4f4;
}
*{
  font-size: small;
}
.space{
    letter-spacing: 1px; 
}
</style>
</head>
<body>
<div class="container-fluid naveprint">
    <div class="row" id="bg">
        <div class="col-md" id="head1">
           <p>  In Case Of Any Software Issue Please Contact Your Account Manager Or Call Us At +92 302 8844114</p>
        </div>
    </div>
    <div class="row  navbarcolor">
      <div class="col">
    <nav class="navbar navbar-expand-lg navbarcolor navbar-dark ">
<a class="navbar-brand" href="dashboard.php"><img src="../../images/logobk.png" width="140px" height="50px" alt=""></a>&nbsp;&nbsp;
<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarTogglerDemo02" aria-controls="navbarTogglerDemo02" aria-expanded="false" aria-label="Toggle navigation">
  <span class="navbar-toggler-icon"></span>
</button>
&nbsp;&nbsp;
<div class="collapse navbar-collapse" id="navbarTogglerDemo02">
  <ul class="navbar-nav mr-auto mt-2 mt-lg-0">
    <li class="nav-item active btr sml pl-1 ">
      <a class=" nav-item nav-link font-weight-bold   " data-toggle="modal" data-target="#myModal" href="#"><i class="fa-solid fa-plus" ></i> Patient</a>
    </li>&nbsp;
    <li class="nav-item pl-2">
    <a class="nav-item nav-link btr font-weight-bold  sml" id="txt" href="invoice.php"><i class="fa-solid fa-plus" ></i> Invoice</a>
    </li>
    <!-- <li class="nav-item">
      <a class="nav-link ">Disabled</a>
    </li> -->
  </ul>
  <!-- <form class="form-inline my-2 my-lg-0">
    <input class="form-control mr-sm-2" type="search" placeholder="Search">
    <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
  </form> -->
  <!-- <form method="post" class="text-center pr-3">
           <button name="logout" class="btn btn-success">Logout</button>
            </form> -->
</div>
<form method="post">
<div class="btn-group">
  <button type="button" class="btn text-white font-weight-bold text-uppercase dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
    <?php echo $username1; ?><br>
    <?php echo $name1; ?>
  </button>
  <div class="dropdown-menu dropdown-menu-right">
    <!-- <button class="dropdown-item" type="button">profile</button>
    <button class="dropdown-item" type="button">Another action</button> -->
  
    <button class="dropdown-item" name="logout" class="btn">Logout</button>
   
  </div>
</div>
</form>
</nav>
    </div>
  </div>
<!-- scond2 -->
      <div class="row shadow p-3 mb-5 bg-white brds font-weight-bold text space">
<div class="col"> 
     <ul class="nav ">
    <li class="nav-item hvbb">
      <a class="nav-link blca" href="dashboard.php">Dashboard</a>
    </li>
    <li class="nav-item hvbb">
      <a class="nav-link blca" href="patients.php">Patients</a>
    </li>
    <li class="nav-item hvbb">
      <a class="nav-link blca" href="users.php">Users</a>
    </li>
   <!--  <li class="nav-item hvbb">
      <a class="nav-link blca" href="u.php">Users</a>
    </li> -->
    
    <li class="nav-item ">
    <div class="dropdown">
        <a class="nav-link  dropbtn blca" href="#">Expenses</a>
        <div class="dropdown-content">
          <a href="expense_add.php"><i class="fa-solid fa-chevron-right"></i> &nbsp;Expense Add</a>
          <a href="expenses_list.php"><i class="fa-solid fa-chevron-right"></i> &nbsp;Expense Detail</a>
    <a href="expense_cat.php"><i class="fa-solid fa-chevron-right"></i> &nbsp;Expense Categories</a>
      <a href="expense_report.php"><i class="fa-solid fa-chevron-right"></i> &nbsp;Expense Report</a>
    
  </div> 
  </div> 
      </li>
      <li class="nav-item ">
      <div class="dropdown">
        <a class="nav-link  dropbtn blca" href="#">Reports</a>
        <div class="dropdown-content">
    <a href="financial-reports.php"><i class="fa-solid fa-chevron-right"></i> &nbsp; Financial</a>
    <a href="customer_payment.php"><i class="fa-solid fa-chevron-right"></i> &nbsp;Accounts</a>
    <a href="reference.php"><i class="fa-solid fa-chevron-right"></i> &nbsp;Reference</a>
    <!-- <a href="#"><i class="fa-solid fa-chevron-right"></i> &nbsp;Laboratory</a> -->
  </div> 
  </div> 
      </li>
      <li class="nav-item ">
      <div class="dropdown">
        <a class="nav-link  dropbtn blca" href="#">Laboratory</a>
        <div class="dropdown-content">
    <a href="laboratory-reports.php"><i class="fa-solid fa-chevron-right"></i> &nbsp;Lab Reports</a>
    <a href="invoice_detail.php"><i class="fa-solid fa-chevron-right"></i> &nbsp;Lab Invoice</a>
  </div> 
  </div> 
      </li>

      <!-- setting  -->
      <li class="nav-item ">
      <div class="dropdown">
        <a class="nav-link  dropbtn blca" href="#">Setting</a>
        <div class="dropdown-content">
    <a href="lab-templates.php"><i class="fa-solid fa-chevron-right"></i> &nbsp;Lab Templates</a>

    <a href="lab_departments.php"><i class="fa-solid fa-chevron-right"></i> &nbsp;Lab Departments</a>
    <!-- <a href="lab_referrals.php"><i class="fa-solid fa-chevron-right"></i> &nbsp;Lab Referrals</a> -->
    <!-- <a href="outsourced_laboratories.php"><i class="fa-solid fa-chevron-right"></i> &nbsp;Outsourced Laboratories</a> -->
    <a href="lab_sample.php"><i class="fa-solid fa-chevron-right"></i> &nbsp;Lab Samples</a>
    <a href="regis_doctor_view.php"><i class="fa-solid fa-chevron-right"></i> &nbsp;Doctor Register</a>
    <!-- new  -->
  </div> 
  </div> 
      </li>
      <!-- setting  -->
      <!-- <li class="nav-item hvbb">
      <a class="nav-link blca" href="elaboratory_orders_list.php">Lab Test Order</a>
    </li> --> 
   <!--  <li class="nav-item hvbb">
      <a class="nav-link blca"  href="practice2.php">our testing</a>
    </li> -->
    <li class="nav-item hvbb">
      <a class="nav-link blca" href="barcode_report_scan.php">Barcode Report Scan</a>
    </li>
  </ul></div>
      </div>
<!-- scond2 -->
</div>


<!-- The Modal -->
<div class="modal fade " id="myModal">
    <div class="modal-dialog">
      <div class="modal-content">
        <form enctype="multipart/form-data" method="post" >
      
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title text-center">Add Patient</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
        <div class="modal-body p-5">
            <!-- input1 -->
            <div class="row hidden ">
                <div class="col-3 ">
                  <label for="inputPassword6" hidden class="col-form-label">MR#</label>
                </div>
                <div class="col-9">
                  <input type="text" id="inputPassword6" hidden  value="<?php echo $customer_ID; ?>" name="mr_no" class="form-control" aria-describedby="passwordHelpInline" readonly>
                </div>
              </div>
              <!-- input2 -->
              <div class="row  ">
                <div class="col-3">
                  <label for="inputPassword6" class="col-form-label">Name</label>
                </div>
                <div class="col-9">
                  <input type="text" id="inputPassword6"   name="name" class="form-control shadow"   title="Character only" required>
                </div>
              </div>
              <!-- input2 -->
              <!-- input3 -->
              <div class="row  pt-3">
                <div class="col-3">
                  <label for="inputPassword6" class="col-form-label">NIC#</label>
                </div>
                <div class="col-9">
                  <input  id="inputPassword6" name="nic" class="form-control shadow"  type="tel"  title=" Please Enter Correct Format">
                 
                </div>
              </div>
              <!-- input3 -->
              <!-- phone -->
              <div class="row  pt-3">
                <div class="col-3">
                  <label for="inputPassword6" class="col-form-label">Phone</label>
                </div>
                <div class="col">
              

                <input type="text" class="form-control shadow" name="phone"  title=" Please Enter Correct Format" required placeholder="Enter Number">
                  <small class="text-danger">01111111111</small>
              
          
            </div>
            
              <!-- phone -->

        </div>
        <!-- doctor  -->
         <!-- input3 -->
         <div class="row  pt-3">
                <div class="col-3">
                  <label for="inputPassword6" class="col-form-label">Reference</label>
                </div>
                <div class="col-9">
                  
                <select  class="form-control form-control-chosen shadow" id="" name="relation" required>
                   <?php
                      $querydoc = "SELECT * FROM regis_doctor";
                      $run_checkdoc = mysqli_query($connection,$querydoc);
                      while($Datacod = mysqli_fetch_array($run_checkdoc))
                      {
                      $doc_id = $Datacod['doc_id'];
                      $doc_name  = $Datacod['doc_name'];
                      $doc_perct  = $Datacod['doc_percentage'];
                      ?>
                      <option value="<?php echo $doc_id; ?>"><?php echo $doc_name; ?>
                      </option>
                      <?php } ?>
                </select>
                </div>
              </div>
              <!-- input3 -->
        <!-- doctor  -->
        <!-- radio -->
        <div class="row pt-3">
          <div class="col-3">Gender</div>
          <div class="col">
            <div class="form-check">
              <input class="form-check-input" type="radio" name="gender" id="Male" value="male" required>
              <label class="form-check-label" for="Male">
               Male
              </label>
            </div>
          </div>
          <!-- female -->
          <div class="col">
            <div class="form-check">
              <input class="form-check-input" type="radio" value="female" name="gender" id="female">
              <label class="form-check-label" for="female">
               Female
              </label>
            </div>
          </div>
          <!-- /female -->

             <!-- other -->
             <div class="col">
              <div class="form-check">
                 <input class="form-check-input" type="radio" value="other" name="gender" id="other">
              <label class="form-check-label" for="other">
               Other
              </label>
              </div>
            </div>
            <!-- /other -->
        </div>

         <!-- other -->
        
        <!-- /other -->
        <!-- /radio -->
        <!-- age  -->
        <div class="row pt-3">
          <div class="col-3">Age</div>
          <div class="col"> 
            <input type="tel"  id="inputPassword6" placeholder="Year" name="year" class="form-control"   required>
      </div>
      <div class="col"> 
        <input type="tel" pattern="[1-9]+" id="inputPassword6" placeholder="Month" name="month" class="form-control" >
  </div>
  <div class="col"> 
    <input type="tel" pattern="[1-9]+" id="inputPassword6" placeholder="Day" name="day" class="form-control" >
</div>
          </div><!-- /age  -->

          <!-- add images -->
       <!--  <div class="row pt-3">
          <div class="col-3">Add Photo</div>
          <div class="col"><button class="btnss">Take photo</button></div>
          <div class="col-5"><div class="input-group mb-3">
            <div class="input-group-prepend">
            </div>
            <div class="custom-file">
              <input type="file" class="custom-file-input" name="image" id="inputGroupFile01" aria-describedby="inputGroupFileAddon01">
              <label class="custom-file-label"  for="inputGroupFile01">Choose file</label>
            </div>
          </div></div>
        </div> -->
          <!-- /add images -->
        </div>
        
        
        <!-- Modal footer -->

        <div class="modal-footer">
          <button type="submit" name="saveData1" class="btn btn-danger" >Add Patient</button>
        </div>
</form>        
      </div>
    </div>
  </div>


  <?php 


 if (isset($_POST['saveData1'])) {
        
        @$name         =  $_POST['name'];
        @$mr_no      = $_POST['mr_no'];
        @$nic      = $_POST['nic'];
        @$mobile         =  $_POST['phone'];
        @$year         =  $_POST['year'];
        @$month         =  $_POST['month'];
        @$day         =  $_POST['day'];
        @$sex         =  $_POST['gender'];
        @$relation         =  $_POST['relation'];

        @$profImage = $_FILES['image']['name'];
        @$temp_profImage  = $_FILES['image']['tmp_name'];
        @$pathImg1U    = "../../images/patient/" . $profImage;
        move_uploaded_file($temp_profImage, $pathImg1U);
        
        
        
          $insert = "INSERT INTO `customer`( `mr_no`, `name`, `mobile`, `nic`, `year`, `month`, `day`, `sex`, `relation`, `image`) VALUES ('0','$name','$mobile','$nic','$year','$month','$day','$sex','$relation','$profImage')";
          $run = mysqli_query($connection, $insert);
          if($run>0) {
            echo "<!DOCTYPE html>
            <html>
              <body>
                <script>
                Swal.fire(
                'Added!',
                'Patient has been successfully added!',
                'success'
                );
                </script>
              </body>
            </html>";
            }
            else
            {
            echo "<!DOCTYPE html>
            <html>
              <body>
                <script>
                Swal.fire(
                'Error !',
                'Patient not add, Some error occure',
                'error'
                ).then((result) => {
                if (result.isConfirmed) {
                }
                });
                </script>
              </body>
            </html>";
            }
          
}

   ?>


<?php
if(isset($_POST['logout']))
{
  unset($_SESSION['admin_pos']);
  if(!isset($_SESSION['admin_pos']))
  {
    echo "<script>window.location.href = '../../index.php'; </script>";
  }
}

?>