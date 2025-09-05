  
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
    <div class="col" id="btend"><!-- <button class="btn navbarcolor text-white">Add Test &nbsp;<i class="fa-solid fa-plus" ></i></button> --></div>
</div> <!-- Add Test -->
       
     <div class="row pt-3">
    <div class="col-lg">
    <ul class="nav nav-tabs bdrnv" role="tablist">
    <li class="nav-item">
      <a class="nav-link  hbc hvr blca active" data-toggle="tab" href="#home">Collect Sample</a>
    </li>
    <li class="nav-item">
      <a class="nav-link hbc hvr blca" data-toggle="tab" href="#menu1">Pending Tests</a>
    </li>
    <li class="nav-item">
      <a class="nav-link hbc hvr blca" data-toggle="tab" href="#menu2">Test Validation</a>
    </li>
    <li class="nav-item">
      <a class="nav-link hbc hvr blca" data-toggle="tab" href="#menu3">Completed Tests</a>
    </li>
  </ul>

        <!-- <div class="row">
            <div class="col-xl-2 col " id="btend"><span class="btn hvr bbgr  ">Collect Sample</span></div>
            <div class="col-xl-2 col " id="btst"><span class="btn hvr">Pending Tests</span></div>
            <div class="col-xl-2 col " id="btst"><span class="btn hvr">Test Validation</span></div>
            <div class="col-xl-3 col " ><span class="btn hvr">Completed Tests</span></div>
        </div> -->
    </div>
       
       <!--  <div class="col-xl-2" id="btcent"> <label for="exampleFormControlSelect1" class="font-weight-bold">Search By Department</label></div>
    <div class="col-xl-3" id="btend"><div class="form-group">
        <select class="form-control shadow" id="depart_id" onchange="ajaxCall()">
          <option selected disabled>Select Procedure </option>
          <option value="all">All</option>
                           <?php
                      $query = "SELECT * FROM department";
                      $run_check = mysqli_query($connection,$query);
                      while($Data = mysqli_fetch_array($run_check))
                      {
                      $id = $Data['dep_id'];
                      $dep_name  = $Data['dep_name'];
                      ?>
                      <option value="<?php echo $id; ?>"><?php echo $dep_name; ?>
                      </option>
                      <?php } ?>
        </select>
      </div></div> -->
    
   
</div><!-- /arrow-->
       
 <!-- Nav tabs -->
 
 

  <!-- Tab panes -->
  <div class="tab-content ">
    <div id="home" class="container tab-pane active "><br>
      <!-- history-->
  <div class="row pt-2">
    
    <div class="col patientcent" ><div class="form-check form-switch"id="btend">
        <input class="form-check-input" type="hidden" id="flexSwitchCheckDefault">
        <!-- <label class="form-check-label pl-3" for="flexSwitchCheckDefault">History</label> -->
      </div></div>
</div>
  <!-- /history-->
    <!-- four searches -->

       <!-- <div class="row pt-2">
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
    </div> -->
    <!-- /four searches -->



<!-- setting icon  -->
<!-- <div class="row">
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
</div> -->
<!-- /setting icon  -->
<!-- table  -->
<div class="row pt-1 ">
    <div class="col">
        <div class="">
            <table id="" class="display tableID" style="width:100%">
              <thead>
              <tr class=" tblheadbgclr" style="background-color:#e6e6e6 ;">
               
                </th>
                <th>MR#</th>
                <th>LAB#</th>
                <th>INVOICE#</th>
                <th>PATIENT</th>
                
                <th>LAB TEMPLATES</th>
                <th>PRICE</th>
                <!-- <th>BOOKED BY</th> -->
                <th>CREATED AT</th>
                <th>ACTION</th>
              </tr>
              </thead>
                <!-- <td><div class="form-check"> -->
                    <!-- <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault"> -->
                    <!-- <span class="pl-2"> </span> -->
                  <!-- </div> -->
                <!-- </td> -->
<tbody class="myTable">
                 <?php

                 // $email1= $_SESSION['email'];
                 
              $count = 0;
              $query2 ="SELECT c.id,c.name,i.invoice_id,inv.date, GROUP_CONCAT(i.amount) as amount, GROUP_CONCAT(t.test_name) as test_name FROM invoice_items as i INNER JOIN customer as c on c.id = i.cust_id INNER JOIN test as t on t.test_id =i.test_id INNER JOIN invoice as inv on inv.invoice_id = i.invoice_id WHERE i.status ='0' GROUP by c.mr_no,c.name,i.invoice_id,inv.date order by inv.invoice_id desc ";
              $runData = mysqli_query($connection,$query2);
              while($rowData = mysqli_fetch_array($runData)) {
              $count++;
              $mr_no = $rowData['id'];
              $name = $rowData['name'];
              $invoice_id = $rowData['invoice_id'];
              $amount   = $rowData['amount'];
              $test_name   = $rowData['test_name'];
              $date   = $rowData['date'];
    
            ?>
             

            <tr>
                <td><?php echo $mr_no ?></td>
                <td><?php echo $invoice_id ?></td>
                <td><?php echo $invoice_id ?></td>
                <td><?php echo $name ?></td>
                
                <td><?php echo $test_name ?></td>
                <td><?php echo $amount ?></td>
                <!-- <td><?php echo $email1 ?></td> -->
                <td><?php echo date('g:i A, l - d M Y', strtotime($date)) ?></td>
                <td><a href="collect_sample.php?in_id=<?php echo $invoice_id ?>" class="txtcolor txtecnone"> Collect Sample</a></td>
              </tr>
               <?php } ?> 
            </tbody>
             
           
            </table>
          </div>
          
    </div>
</div>
<!-- /table  -->
    </div>
    <!-- ----------------------------------------------------menu1 ---------------------------------------->
    <div id="menu1" class="container tab-pane fade"><br>
      <?php include"pending_testing.php";?>
</div>
<!-- ----------------------------------------------------menu1 ---------------------------------------->
<!-- ----------------------------------------------------menu2 ---------------------------------------->
    <div id="menu2" class="container tab-pane fade"><br>
      <?php include"test-validation.php";?>
    </div>
    <!-- ----------------------------------------------------menu2 ---------------------------------------->
    <!-- ----------------------------------------------------menu3 ---------------------------------------->
    <div id="menu3" class="container tab-pane fade"><br>
      <?php include"hilal_comp.php";?>
    </div>
    <!-- ----------------------------------------------------menu3 ---------------------------------------->
  </div>
    </div> 


<?php
include"includes/footer.php";
 ?>


 <script>

    /* Initialization of datatable */
    $(document).ready(function() {
      $('.tableID').DataTable({ 

      order: [[0, 'desc']], });
    });
  </script>
</body>
</html>