<?php
include"includes/header.php";
 ?>



     <div class="container-fluid">
       
   <div class="row">
    <div class="col-md-3 font-weight-bold txtst"><div class="input-group mb-3 shadow patientrdus1 patientrdus">
                    
                    <input type="search" class="form-control patientrdus" placeholder="Search by Name, MR#, Phone or Email.." aria-label="Username" aria-describedby="basic-addon1">
                    <div class="input-group-prepend ">
                      <span class="input-group-text navbarcolor text-white  patientrdus1" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
                    </div>
                  </div></div>
    <div class="col patientcent "><button class=" btn navbarcolor text-white ">Add Lab Order &nbsp;<i class="fa-solid fa-plus" ></i></button></div>    
   
    </div>
    <div class="row">
      <div class="col text-center font-weight-bold"><span>All E-Laboratory Orders</span></div>
    </div>
    <!-- row  -->
        <!-- table  -->
<div class="row pt-2">
    <div class="col">
        <div class="shadow bdrus table" style="overflow-x:auto;">
            <table class="tbl">
              <tr class="tblheadbgclr">
                <th>ID</th>
                <th>USER NAME</th>
                <th>USER PHONE</th>
                <th>COUPON CODE</th>
                <th>REASON</th>
                <th>ORDER GRAND TOTAL</th>
                <th>ORDER DATE/TIME</th>
                <th>ACTION</th>
              </tr>
              <tr>
                <td>Smith</td>
                <td>50</td>
                <td>50</td>
                <td>50</td>
                <td>50</td>
                <td>50</td>
                <td>50</td>
                <td>50</td>
              </tr>
             
            </table>
          </div>
    </div>
</div>
<!-- /table  -->
    </div> <!-- fluid  -->


<?php
include"includes/footer.php";
 ?>
</body>
</html>