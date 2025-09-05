
<?php
include"includes/header.php";
 ?>
<style>
  
  #btend{
      text-align: end;
  }
  #btcent{
      text-align: center;
  }
  #btst{
      text-align: center;
  }
  .hvr:hover {
      background-color: #0098d2;
  }
  .form-check .form-check-input{
      float: none;
  }
  .bbgr{
  background-color: skyblue;
  }
  /* TABLE*/
  table {
    border-collapse: collapse;
    border-spacing: 0;
    width: 100%;
    border: 1px solid #ddd;
  }
  
  th, td {
    text-align: left;
    padding: 8px;
  }
  
  
  .bdrus{
      border-radius: 15px;
    }
  
.container {
    max-width: 100% ;
}
.bdrnv{
    border: 0px;
}
.nav-tabs .nav-link.active {
   
   
    background-color: #0098d2!important;
    color: white;
  }
  </style>


     <div class="container-fluid">
       <!-- Add Test -->
<div class="row">
    <div class="col-9"></div>
    <div class="col" id="btend"><button class="btn navbarcolor text-white">Add Test &nbsp;<i class="fa-solid fa-plus" ></i></button></div>
</div> <!-- Add Test -->
       
     <div class="row pt-3">
    <div class="col-lg">
    <ul class="nav nav-tabs bdrnv" role="tablist">
    <li class="nav-item">
      <a class="nav-link active hbc blca" data-toggle="tab" href="#home">Collect Sample</a>
    </li>
    <li class="nav-item">
      <a class="nav-link hbc blca" data-toggle="tab" href="#menu1">Pending Tests</a>
    </li>
    <li class="nav-item">
      <a class="nav-link hbc blca" data-toggle="tab" href="#menu2">Test Validation</a>
    </li>
    <li class="nav-item">
      <a class="nav-link hbc blca" data-toggle="tab" href="#menu3">Completed Tests</a>
    </li>
  </ul>

        <!-- <div class="row">
            <div class="col-xl-2 col " id="btend"><span class="btn hvr bbgr  ">Collect Sample</span></div>
            <div class="col-xl-2 col " id="btst"><span class="btn hvr">Pending Tests</span></div>
            <div class="col-xl-2 col " id="btst"><span class="btn hvr">Test Validation</span></div>
            <div class="col-xl-3 col " ><span class="btn hvr">Completed Tests</span></div>
        </div> -->
    </div>
       
        <div class="col-xl-2" id="btcent"> <label for="exampleFormControlSelect1" class="font-weight-bold">Search By Department</label></div>
    <div class="col-xl-3" id="btend"><div class="form-group">
        <select class="form-control shadow" id="exampleFormControlSelect1">
          <option selected disabled>Select Procedure </option>
          <option>2</option>
          <option>3</option>
          <option>4</option>
          <option>5</option>
        </select>
      </div></div>
    
   
</div><!-- /arrow-->
       
 <!-- Nav tabs -->
 
 

  <!-- Tab panes -->
  <div class="tab-content ">
    <div id="home" class="container tab-pane active "><br>
      <!-- history-->
  <div class="row pt-2">
    
    <div class="col patientcent" ><div class="form-check form-switch"id="btend">
        <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefault">
        <label class="form-check-label pl-3" for="flexSwitchCheckDefault">History</label>
      </div></div>
</div>
  <!-- /history-->
    <!-- four searches -->

       <div class="row pt-2">
        <div class="col-md pt-sm-1">
        <div class="input-group mb-3 shadow patientrdus1 patientrdus">
                    <input type="search" class="form-control patientrdus" placeholder="Search by Name.." aria-label="Username" aria-describedby="basic-addon1">
                    <div class="input-group-prepend ">
                      <span class="input-group-text navbarcolor text-white  patientrdus1" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
                    </div>
                    </div>
        </div>
        <div class="col-md pt-sm-1">
        <div class="input-group mb-3 shadow patientrdus1 patientrdus">
                    <input type="search" class="form-control patientrdus" placeholder="Search by Name.." aria-label="Username" aria-describedby="basic-addon1">
                    <div class="input-group-prepend ">
                      <span class="input-group-text navbarcolor text-white  patientrdus1" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
                    </div>
                    </div>
        </div>
        <div class="col-md pt-sm-1">
            <div class="form-group shadow">
                <input type="date" class="form-control " id="exampleInputPassword1" placeholder="">
              </div>

        </div>
        <div class="col-md pt-sm-1">
            <div class="form-group shadow">
                <select class="form-control " id="exampleFormControlSelect1">
                  <option selected >All Type </option>
                  <option>2</option>
                  <option>3</option>
                  
                </select>
              </div>
        </div>
    </div>
    <!-- /four searches -->
<div class="row pt-3">
    <div class="col-md-3 pt-sm-1">
    <div class="input-group mb-3 shadow patientrdus1 patientrdus">
                    <input type="search"  class="form-control patientrdus myInput" placeholder="Search by Name.." aria-label="Username" aria-describedby="basic-addon1">
                    <div class="input-group-prepend ">
                      <span class="input-group-text navbarcolor text-white  patientrdus1" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
                    </div>
                    </div>
    </div>
    <div class="col-md-3 pt-sm-1">
        <div class="form-group shadow">
            <select class="form-control " id="exampleFormControlSelect1">
              <option selected >All Type </option>
              <option>2</option>
              <option>3</option>
              
            </select>
          </div>
    </div>
</div>
<!-- setting icon  -->
<div class="row">
    <div class="col-md-8"></div>
    <div class="col-md-2 pt-sm-1"> 
        <div class="form-group shadow">
            <select class="form-control " id="exampleFormControlSelect1">
              <option selected >Select </option>
              <option>2</option>
              <option>3</option>
           
            </select>
           
          </div>
          
    </div>
    <div class="col pt-sm-1 "> <button class="btn navbarcolor text-white ">Collect Sample Report &nbsp;<i class="fa-solid fa-print"></i></button></div>
</div>
<!-- /setting icon  -->
<!-- table  -->
<div class="row pt-1 ">
    <div class="col">
        <div class="shadow bdrus table " style="overflow-x:auto;">
            <table class="myTable">
              <tr class=" tblheadbgclr" style="background-color:#e6e6e6 ;">
                <!-- <th ><div class="form-check "> -->
                    <!-- <input class="form-check-input " type="checkbox" value="" id="flexCheckDefault"> -->
                   <!-- <span class="pl-2"> Select all</span> -->
                  </div>
                </th>
                <th>MR#</th>
                <th>LAB#</th>
                <th>INVOICE#</th>
                <th>PATIENT</th>
                <th>PATIENT TYPE</th>
                <th>LAB TEMPLATES</th>
                <th>PRICE</th>
                <th>BOOKED BY</th>
                <th>CREATED AT</th>
                <th>ACTION</th>
              </tr>
              <tr>
                <!-- <td><div class="form-check"> -->
                    <!-- <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault"> -->
                    <!-- <span class="pl-2"> </span> -->
                  <!-- </div> -->
                <!-- </td> -->

                 <?php
              $count = 0;
              $query2 ="SELECT c.mr_no,c.name,i.invoice_id,inv.date, GROUP_CONCAT(i.amount) as amount, GROUP_CONCAT(t.test_name) as test_name FROM invoice_items as i INNER JOIN customer as c on c.id = i.cust_id INNER JOIN test as t on t.test_id =i.test_id INNER JOIN invoice as inv on inv.invoice_id = i.invoice_id GROUP by c.mr_no,c.name,i.invoice_id,inv.date";
              $runData = mysqli_query($connection,$query2);
              while($rowData = mysqli_fetch_array($runData)) {
              $count++;
              $mr_no = $rowData['mr_no'];
              $name = $rowData['name'];
              $invoice_id = $rowData['invoice_id'];
              $amount   = $rowData['amount'];
              $test_name   = $rowData['test_name'];
              $date   = $rowData['date'];

            
            ?>
                <td><?php echo $mr_no ?></td>
                <td><?php echo $invoice_id ?></td>
                <td><?php echo $invoice_id ?></td>
                <td><?php echo $name ?></td>
                <td>General</td>
                <td><?php echo $test_name ?></td>
                <td><?php echo $amount ?></td>
                <td>Haider Khan</td>
                <td><?php echo $date ?></td>
                <td><a href="collect_sample.php?in_id=<?php echo $invoice_id ?>" class="txtcolor txtecnone"> Collect Sample</a></td>
              </tr>
             
            <?php } ?> 
            </table>
          </div>
          
    </div>
</div>
<!-- /table  -->
    </div>
    <div id="menu1" class="container tab-pane fade"><br>
        <!-- history-->
  <div class="row pt-2">
    
    <div class="col patientcent" ><div class="form-check form-switch"id="btend">
        <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefault">
        <label class="form-check-label pl-3" for="flexSwitchCheckDefault">History</label>
      </div></div>
</div>
  <!-- /history-->
    <!-- four searches -->

       <div class="row pt-2">
        <div class="col-md pt-sm-1">
        <div class="input-group mb-3 shadow patientrdus1 patientrdus">
                    <input type="search" class="form-control patientrdus" placeholder="Search Pending Tests.." aria-label="Username" aria-describedby="basic-addon1">
                    <div class="input-group-prepend ">
                      <span class="input-group-text navbarcolor text-white  patientrdus1" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
                    </div>
                    </div>
        </div>
        <div class="col-md pt-sm-1">
        <div class="input-group mb-3 shadow patientrdus1 patientrdus">
                    <input type="search" class="form-control patientrdus" placeholder="Search by Lab Location" aria-label="Username" aria-describedby="basic-addon1">
                    <div class="input-group-prepend ">
                      <span class="input-group-text navbarcolor text-white  patientrdus1" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
                    </div>
                    </div>
        </div>
        <div class="col-md pt-sm-1">
        <div class="input-group mb-3 shadow patientrdus1 patientrdus">
                    <input type="search" class="form-control patientrdus" placeholder="Search by Collection Center" aria-label="Username" aria-describedby="basic-addon1">
                    <div class="input-group-prepend ">
                      <span class="input-group-text navbarcolor text-white  patientrdus1" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
                    </div>
                    </div>

        </div>
        <div class="col-md pt-sm-1">
        <div class="form-group shadow">
                <input type="date" class="form-control " id="exampleInputPassword1" placeholder="">
              </div>
        </div>
    </div>
    <!-- /four searches -->
<div class="row pt-3">
    <div class="col-md-3  pt-sm-1">
    <div class="form-group shadow">
                <select class="form-control " id="exampleFormControlSelect1">
                  <option selected >Select Type</option>
                  <option>General</option>
                  <option>Insurance</option>
                  
                </select>
              </div>
    </div>
    <div class="col-md-3 pt-sm-1">
    <div class="form-group shadow">
                <select class="form-control " id="exampleFormControlSelect1">
                  <option selected >Select Report Type</option>
                  <option>In-House</option>
                  <option>Outsourced</option>
                  <option>Partially Outsourced</option>
                  
                </select>
              </div>
    </div>
    <div class="col-md-3 pt-sm-1">
    <div class="input-group mb-3 shadow patientrdus1 patientrdus">
                    <input type="search" class="form-control patientrdus" placeholder="Search Lab#.." aria-label="Username" aria-describedby="basic-addon1" >
                    <div class="input-group-prepend ">
                      <span class="input-group-text navbarcolor text-white  patientrdus1" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
                    </div>
                    </div>
    </div>
</div>
<!-- setting icon  -->
<div class="row">
    <div class="col-md-8"></div>
    <div class="col-md-2 pt-sm-1"> 
        <div class="form-group shadow">
            <select class="form-control " id="exampleFormControlSelect1">
              <option selected >Select </option>
              <option>2</option>
              <option>3</option>
           
            </select>
           
          </div>

           <input type="search" class="form-control patientrdus myInput" placeholder="Search by Name.." aria-label="Username" aria-describedby="basic-addon1">
          
    </div>
    <div class="col pt-sm-1 "> <button class="btn navbarcolor text-white ">Pending Tests Report  &nbsp;<i class="fa-solid fa-print"></i></button></div>
</div>
<!-- /setting icon  -->
<!-- table  -->
<div class="row pt-1 ">
    <div class="col">
        <div class="shadow bdrus table " style="overflow-x:auto;">
            <table class="myTable">
              <tr class=" tblheadbgclr" style="background-color:#e6e6e6 ;">
               
                <th>MR#</th>
                <th>LAB#</th>
                <th>INVOICE#</th>
                <th>PATIENT</th>
                <th>PATIENT TYPE</th>
                <th>LAB TEMPLATES</th>
                <th>PRICE</th>
                <th>BOOKED BY</th>
                <th>CREATED AT</th>
                <th>SAMPLE COLLECTED BY</th>
                <th>SAMPLE COLLECTED AT</th>
                <th>ACTION</th>
              </tr>
              <tr>
               <?php
              $count = 0;
              $query2 ="SELECT c.mr_no,c.name,i.invoice_id,t.test_id,inv.date, GROUP_CONCAT(i.amount) as amount, GROUP_CONCAT(t.test_name) as test_name FROM invoice_items as i INNER JOIN customer as c on c.id = i.cust_id INNER JOIN test as t on t.test_id =i.test_id INNER JOIN invoice as inv on inv.invoice_id = i.invoice_id GROUP by c.mr_no,c.name,i.invoice_id,inv.date";
              $runData = mysqli_query($connection,$query2);
              while($rowData = mysqli_fetch_array($runData)) {
              $count++;
              
              $mr_no = $rowData['mr_no'];
              $name = $rowData['name'];
              $invoice_id = $rowData['invoice_id'];
              $amount   = $rowData['amount'];
              $test_name   = $rowData['test_name'];
              $date   = $rowData['date'];

            
            ?>
                <td><?php echo $mr_no ?></td>
                <td><?php echo $invoice_id ?></td>
                <td><?php echo $invoice_id ?></td>
                <td><?php echo $name ?></td>
                <td>General</td>
                <td><?php echo $test_name ?></td>
                <td><?php echo $amount ?></td>
                <td>Haider Khan</td>
                <td>Dummy date</td>
                <td>Haider Khan</td>
                <td><?php echo $date ?></td>
                <td><a href="enter-results.php?in_id=<?php echo $invoice_id ?>" class="txtcolor txtecnone"> Enter Result</a></td>
              </tr>
             
            <?php } ?> 
            </table>
          </div>
          
    </div>
</div>
<!-- /table  -->
</div><!-- menu1  -->
    <div id="menu2" class="container tab-pane fade"><br>
       <!-- history-->
  <div class="row pt-2">
    
    <div class="col patientcent" ><div class="form-check form-switch"id="btend">
        <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefault">
        <label class="form-check-label pl-3" for="flexSwitchCheckDefault">History</label>
      </div></div>
</div>
  <!-- /history-->
    <!-- four searches -->

       <div class="row pt-2">
        <div class="col-md pt-sm-1">
        <div class="input-group mb-3 shadow patientrdus1 patientrdus">
                    <input type="search" class="form-control patientrdus" placeholder="Search Validation Tests.." aria-label="Username" aria-describedby="basic-addon1">
                    <div class="input-group-prepend ">
                      <span class="input-group-text navbarcolor text-white  patientrdus1" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
                    </div>
                    </div>
        </div>
        <div class="col-md pt-sm-1">
        <div class="input-group mb-3 shadow patientrdus1 patientrdus">
                    <input type="search" class="form-control patientrdus" placeholder="Search by Lab Location" aria-label="Username" aria-describedby="basic-addon1">
                    <div class="input-group-prepend ">
                      <span class="input-group-text navbarcolor text-white  patientrdus1" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
                    </div>
                    </div>
        </div>
        <div class="col-md pt-sm-1">
            <div class="form-group shadow">
                <input type="date" class="form-control " id="exampleInputPassword1" placeholder="">
              </div>

        </div>
        <div class="col-md pt-sm-1">
            <div class="form-group shadow">
                <select class="form-control " id="exampleFormControlSelect1">
                  <option selected >All Type </option>
                  <option>2</option>
                  <option>3</option>
                  
                </select>
              </div>
        </div>
    </div>
    <!-- /four searches -->
<div class="row pt-3">
    <div class="col-md-3 pt-sm-1">
    <div class="input-group mb-3 shadow patientrdus1 patientrdus">
                    <input type="search" class="form-control patientrdus" placeholder="Search Lab#.." aria-label="Username" aria-describedby="basic-addon1">
                    <div class="input-group-prepend ">
                      <span class="input-group-text navbarcolor text-white  patientrdus1" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
                    </div>
                    </div>
    </div>
    <div class="col-md-3 pt-sm-1">
        <div class="form-group shadow">
            <select class="form-control " id="exampleFormControlSelect1">
              <option selected >All Type </option>
              <option>2</option>
              <option>3</option>
              
            </select>
          </div>
    </div>
</div>
<!-- setting icon  -->
<div class="row">
    <div class="col-md-8"></div>
    <div class="col-md-2 pt-sm-1"> 
        <div class="form-group shadow">
            <select class="form-control " id="exampleFormControlSelect1">
              <option selected >Select </option>
              <option>2</option>
              <option>3</option>
           
            </select>
           
          </div>
          
    </div>
    <div class="col pt-sm-1 "> <button class="btn navbarcolor text-white ">Collect Sample Report &nbsp;<i class="fa-solid fa-print"></i></button></div>
</div>
<!-- /setting icon  -->
<!-- table  -->
<div class="row pt-1 ">
    <div class="col">
        <div class="shadow bdrus table " style="overflow-x:auto;">
            <table>
              <tr class=" tblheadbgclr" style="background-color:#e6e6e6 ;">
                <th ><div class="form-check ">
                    <input class="form-check-input " type="checkbox" value="" id="flexCheckDefault">
                   <span class="pl-2"> Select all</span>
                  </div>
                </th>
                <th>MR#</th>
                <th>LAB#</th>
                <th>INVOICE#</th>
                <th>PATIENT</th>
                <th>PATIENT TYPE</th>
                <th>LAB TEMPLATES</th>
                <th>PRICE</th>
                <th>BOOKED BY</th>
                <th>CREATED AT</th>
                <th>ACTION</th>
              </tr>
              <tr>
                <td><div class="form-check">
                    <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                    <span class="pl-2"> </span>
                  </div>
                </td>
                <td>Smith</td>
                <td>50</td>
                <td>50</td>
                <td>50</td>
                <td>50</td>
                <td>50</td>
                <td>50</td>
                <td>50</td>
                <td>50</td>
                <td>50</td>
              </tr>
              <tr>
                <td><div class="form-check">
                    <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                    <span class="pl-2"> </span>
                  </div>
                </td>
                <td>Jackson</td>
                <td>94</td>
                <td>94</td>
                <td>94</td>
                <td>94</td>
                <td>94</td>
                <td>94</td>
                <td>94</td>
                <td>94</td>
                <td>94</td>
              </tr>
            
            </table>
          </div><!-- /style -->
          
    </div>
</div>
<!-- /table  -->
    </div>
    <div id="menu3" class="container tab-pane fade"><br>
        <!-- history-->
  <div class="row pt-2">
    
    <div class="col patientcent" ><div class="form-check form-switch"id="btend">
        <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefault">
        <label class="form-check-label pl-3" for="flexSwitchCheckDefault">History</label>
      </div></div>
</div>
  <!-- /history-->
    <!-- four searches -->

       <div class="row pt-2">
        <div class="col-md pt-sm-1">
        <div class="input-group mb-3 shadow patientrdus1 patientrdus">
                    <input type="search" class="form-control patientrdus" placeholder="Search Validation Tests.." aria-label="Username" aria-describedby="basic-addon1">
                    <div class="input-group-prepend ">
                      <span class="input-group-text navbarcolor text-white  patientrdus1" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
                    </div>
                    </div>
        </div>
        <div class="col-md pt-sm-1">
        <div class="input-group mb-3 shadow patientrdus1 patientrdus">
                    <input type="search" class="form-control patientrdus" placeholder="Search by Lab Location" aria-label="Username" aria-describedby="basic-addon1">
                    <div class="input-group-prepend ">
                      <span class="input-group-text navbarcolor text-white  patientrdus1" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
                    </div>
                    </div>
        </div>
        <div class="col-md pt-sm-1">
            <div class="form-group shadow">
                <input type="date" class="form-control " id="exampleInputPassword1" placeholder="">
              </div>

        </div>
        <div class="col-md pt-sm-1">
        <div class="input-group mb-3 shadow patientrdus1 patientrdus">
                    <input type="search" class="form-control patientrdus" placeholder="Search Added By " aria-label="Username" aria-describedby="basic-addon1">
                    <div class="input-group-prepend ">
                      <span class="input-group-text navbarcolor text-white  patientrdus1" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
                    </div>
                    </div>
        </div>
    </div>
    <!-- /four searches -->
<div class="row pt-3">
    <div class="col-md-3 pt-sm-1">
    <div class="input-group mb-3 shadow patientrdus1 patientrdus">
                    <input type="search" class="form-control patientrdus" placeholder="Search Lab#.." aria-label="Username" aria-describedby="basic-addon1">
                    <div class="input-group-prepend ">
                      <span class="input-group-text navbarcolor text-white  patientrdus1" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
                    </div>
                    </div>
    </div>
    <div class="col-md-3 pt-sm-1">
        <div class="form-group shadow">
            <select class="form-control " id="exampleFormControlSelect1">
              <option selected >All Type </option>
              <option>2</option>
              <option>3</option>
              
            </select>
          </div>
    </div>
    <div class="col-md-3 pt-sm-1">
        <div class="form-group shadow">
            <select class="form-control " id="exampleFormControlSelect1">
              <option selected >All Type </option>
              <option>2</option>
              <option>3</option>
              
            </select>
          </div>
    </div>

    <div class="col-md-3 pt-sm-1">
    <div class="input-group mb-3 shadow patientrdus1 patientrdus">
                    <input type="search" class="form-control patientrdus" placeholder="Search Lab#.." aria-label="Username" aria-describedby="basic-addon1">
                    <div class="input-group-prepend ">
                      <span class="input-group-text navbarcolor text-white  patientrdus1" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
                    </div>
                    </div>
    </div>
</div>
<!-- setting icon  -->
<div class="row">
    <div class="col-md-8"></div>
    <div class="col-md-2 pt-sm-1"> 
        <div class="form-group shadow">
            <select class="form-control " id="exampleFormControlSelect1">
              <option selected >Select </option>
              <option>2</option>
              <option>3</option>
           
            </select>
           
          </div>
          
    </div>
    <div class="col pt-sm-1 "> <button class="btn navbarcolor text-white ">Collect Sample Report &nbsp;<i class="fa-solid fa-print"></i></button></div>
</div>
<!-- /setting icon  -->
<!-- table  -->
<div class="row pt-1 ">
    <div class="col">
        <div class="shadow bdrus table " style="overflow-x:auto;">
            <table>
              <tr class=" tblheadbgclr" style="background-color:#e6e6e6 ;">
                <th ><div class="form-check ">
                    <input class="form-check-input " type="checkbox" value="" id="flexCheckDefault">
                   <span class="pl-2"> Select all</span>
                  </div>
                </th>
                <th>MR#</th>
                <th>LAB#</th>
                <th>INVOICE#</th>
                <th>PATIENT</th>
                <th>PATIENT TYPE</th>
                <th>LAB TEMPLATES</th>
                <th>PRICE</th>
                <th>BOOKED BY</th>
                <th>CREATED AT</th>
                <th>ACTION</th>
              </tr>
              <tr>
                <td><div class="form-check">
                    <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                    <span class="pl-2"> </span>
                  </div>
                </td>
                <td>Smith</td>
                <td>50</td>
                <td>50</td>
                <td>50</td>
                <td>50</td>
                <td>50</td>
                <td>50</td>
                <td>50</td>
                <td>50</td>
                <td>50</td>
              </tr>
              <tr>
                <td><div class="form-check">
                    <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                    <span class="pl-2"> </span>
                  </div>
                </td>
                <td>Jackson</td>
                <td>94</td>
                <td>94</td>
                <td>94</td>
                <td>94</td>
                <td>94</td>
                <td>94</td>
                <td>94</td>
                <td>94</td>
                <td>94</td>
              </tr>
            
            </table>
          </div>
          
    </div>
</div>
<!-- /table  -->
    </div>
  </div>
    </div> 


<?php
include"includes/footer.php";
 ?>

</body>
</html>