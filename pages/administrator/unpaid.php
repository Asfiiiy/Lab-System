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


<div class="row pt-3">
    <div class="col-md-3 pt-sm-1 mb-5">
    <div class="input-group mb-3 shadow patientrdus1 patientrdus">
                    <input type="search" class="form-control patientrdus myInput" placeholder="Search " aria-label="Username" aria-describedby="basic-addon1">
                    <div class="input-group-prepend ">
                      <span class="input-group-text navbarcolor text-white  patientrdus1" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
                    </div>
                    </div>
    </div>
    <!-- <div class="col-md-3 pt-sm-1">
        <div class="form-group shadow">
            <select class="form-control " id="exampleFormControlSelect1">
              <option selected >All Type </option>
              <option>2</option>
              <option>3</option>
              
            </select>
          </div>
    </div> -->
</div>
<!-- table  -->
<div class="row pt-1 ">
    <div class="col">
        <div class="shadow bdrus table " style="overflow-x:auto;">
            <table >
              <tr class=" tblheadbgclr" style="background-color:#e6e6e6 ;">
                <!-- <th ><div class="form-check "> -->
                    <!-- <input class="form-check-input " type="checkbox" value="" id="flexCheckDefault"> -->
                   <!-- <span class="pl-2"> Select all</span> -->
                  <!-- </div> -->
                </th>
                <th>Invoice ID</th>
                <th>Mr No</th>
                <th>Patient Name</th>
               
                <th>Due</th>
                <th>Mobile</th>
                <th>Action</th>
              </tr>
              
                <!-- <td><div class="form-check"> -->
                    <!-- <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault"> -->
                    <!-- <span class="pl-2"> </span> -->
                  <!-- </div> -->
                <!-- </td> -->

                 <?php
              $count = 0;
              $query2 ="SELECT invoice.invoice_id, invoice.cust_id, invoice.paid, invoice.due,customer.name,customer.mr_no, customer.mobile FROM `invoice` inner join `customer`  on customer.id=invoice.cust_id where invoice.due>0";
              $runData = mysqli_query($connection,$query2);
              while($rowData = mysqli_fetch_array($runData)) {
             
                $count++;
                $mr_no = $rowData['invoice_id'];
                $name = $rowData['name'];
                $mru = $rowData['mr_no'];
                $paidp   = $rowData['due'];
                $contactnw   = $rowData['mobile'];
                
  
         
            
            ?>
             <tbody class="myTable">

            <tr>
                <td><?php echo $mr_no ?></td>
                <td><?php echo $mru ?></td>
                <td><?php echo $name ?></td>
               
                <td><?php echo $paidp ?></td>
                <td><?php echo $contactnw ?></td>
                <td><span><a href="patient-card.php?invoice_id=<?php echo $mr_no ?>" class="btn btn-sm btn-success extp px-3">Pay</a></span></td>
              </tr>
            </tbody>
             
            <?php } ?> 
            </table>
          </div>
          
    </div>
</div>