       <!-- history-->
  <div class="row pt-2">
    
    <div class="col patientcent" ><div class="form-check form-switch"id="btend">
        <input class="form-check-input" type="hidden" id="flexSwitchCheckDefault">
        <!-- <label class="form-check-label pl-3" for="flexSwitchCheckDefault">History</label> -->
      </div></div>
</div>
  <!-- /history-->
    <!-- four searches -->
 
  <!--      <div class="row pt-2">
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
    </div> -->
    <!-- /four searches -->
<!-- <div class="row pt-3">
    <div class="col-md-3 pt-sm-1 mb-5">
    <div class="input-group mb-3 shadow patientrdus1 patientrdus">
                    <input type="search" class="form-control patientrdus myInput" placeholder="Search " aria-label="Username" aria-describedby="basic-addon1">
                    <div class="input-group-prepend ">
                      <span class="input-group-text navbarcolor text-white  patientrdus1" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
                    </div>
                    </div>
    </div> -->
   <!--  <div class="col-md-3 pt-sm-1">
        <div class="form-group shadow">
            <select class="form-control " id="exampleFormControlSelect1">
              <option selected >All Type </option>
              <option>2</option>
              <option>3</option>
              
            </select>
          </div>
    </div> -->
<!-- </div> -->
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
        <div >
             <table class="display tableID" style="width:100%">
              <thead>
              <tr class=" tblheadbgclr" style="background-color:#e6e6e6 ;">
               
                <th>MR#</th>
                <th>LAB#</th>
                <th>INVOICE#</th>
                <th>PATIENT</th>
                <!-- <th>PATIENT TYPE</th> -->
                <th>LAB TEMPLATES</th>
                <th>PRICE</th>
                <!-- <th>BOOKED BY</th> -->
                <th>CREATED AT</th>
                <!-- <th>SAMPLE COLLECTED BY</th> -->
                <th>COLLECTING DATE</th>
                <th>ACTION</th>
                <th>Print All</th>
                
              </tr>
              </thead>
               <tbody class="myTable">
               <?php
              $count = 0;

              
              $query29 ="SELECT c.id,c.name,i.invoice_id,t.test_id,inv.date,i.collection_date,i.amount as amount,t.test_name as test_name,i.accession FROM invoice_items as i INNER JOIN customer as c on c.id = i.cust_id INNER JOIN test as t on t.test_id =i.test_id INNER JOIN invoice as inv on inv.invoice_id = i.invoice_id  WHERE i.status ='2' order by inv.invoice_id desc ";
              $runData9 = mysqli_query($connection,$query29);
              while($rowData9 = mysqli_fetch_array($runData9)) {
              $count++;
              
              $mr_no = $rowData9['id'];
              $name = $rowData9['name'];
              $invoice_id = $rowData9['invoice_id'];
              $amount   = $rowData9['amount'];
              $test_name   = $rowData9['test_name'];
              $date   = $rowData9['collection_date'];
              $accession   = $rowData9['accession'];
              $date123   = $rowData9['date'];

            
            ?>
           
            <tr>
                 <td><?php echo $mr_no ?></td>
                <td><?php echo $invoice_id ?></td>
                <td><?php echo $invoice_id ?></td>
                <td><?php echo $name ?></td>
                <!-- <td>General</td> -->
                <td><?php echo $test_name ?></td>
                <td><?php echo $amount ?></td>
                <!-- <td>Haider Khan</td> -->
                <td><?php echo date('g:i A, l - d M Y', strtotime($date123)) ?></td>
                <!-- <td>Haider Khan</td> -->
                <td><?php echo date('g:i A, l - d M Y', strtotime($date))  ?></td>
                <td><a href="print_for_test.php?in_id=<?php echo $accession ?>" class="txtcolor txtecnone"> Print Result</a></td>
                <td><a href="hilal_print.php?in_id=<?php echo $invoice_id ?>" class="txtcolor txtecnone"> Print Result</a></td>
              </tr>
            <?php } ?> 

             </tbody>
            </table>
          </div><!-- /style -->
          
    </div>
</div>