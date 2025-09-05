<?php
include"includes/header.php";
 ?>



     <div class="container-fluid">
       
   <div class="row">
    <div class="col-md-3 font-weight-bold txtst pl-md-5"><span>Referrals</span></div>
    <div class="col patientcent pr-md-5">
        <span class="pr-3"><button class=" btn navbarcolor text-white ">Print &nbsp;<i class="fa-solid fa-print" ></i></button></span>
       <span class="pr-3"> <button class=" btn navbarcolor text-white "> Excel &nbsp;<i class="fa-solid fa-print" ></i></button></span>
        <button class=" btn navbarcolor text-white ">Add Referral &nbsp;<i class="fa-solid fa-plus" ></i></button>
    </div>    
   
    </div>
    <div class="row pt-2">
        <div class="col-md-3">
        <div class="form-group shadow">
                        
                        <select class="form-control " id="exampleFormControlSelect1">
                          <option selected >Select Department </option>
                          <option>2</option>
                          <option>3</option>
                        </select>
                      </div>
        </div>
        <div class="col-md-3">
        <div class="input-group mb-3 shadow patientrdus1 patientrdus">
                    
                    <input type="search" class="form-control patientrdus" placeholder="Search by Name, MR#, Phone or Email.." aria-label="Username" aria-describedby="basic-addon1">
                    <div class="input-group-prepend ">
                      <span class="input-group-text navbarcolor text-white  patientrdus1" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
                    </div>
                  </div>
        </div>
    </div>
    
    <!-- row  -->
        <!-- table  -->
<div class="row pt-2">
    <div class="col">
        <div class="shadow bdrus table" style="overflow-x:auto;">
            <table class="tbl">
              <tr class="tblheadbgclr">
                <th>REFERRAL NAME</th>
                <th>SHARE %</th>
                <th>DEPARTMENT</th>
                <th>PHONE</th>
                <th>ADDRESS</th>
                <th>CREATED AT</th>
                <th>UPDATED AT</th>
                <th>ACTION</th>
              </tr>
              <tr class="trheight ">
                
                <td></td>
                <td></td>
                <td></td>
                <td colspan="2">
                    <h5 class="p-3">No records found</h5>
                    <img src="../images/empty-table.svg" width="200px" alt=""></td>
                <td></td>
                <td></td>
                <td></td>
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