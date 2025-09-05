<?php
include"includes/header.php";


 if(isset($_GET['c_id'])){

  $in_id= $_GET['c_id'];

  

}
 ?>


<style>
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


.patientrdus{
  color: black;
}
#patientblk{
  color: #2ac4f4;
}
#patientblk:hover{
  text-decoration: none;
}

</style>


     <div class="container-fluid">
       <form action="">
      <section>
        <div class="row">
            <div class="col-lg-2"> 
          <!-- card  -->
              <div class="row">
                <div class="col">
              <div class="card bg-light shadow-sm m-sm">
                <div class="patientcent" ><button class="btn"><i class="fa-solid fa-ellipsis-vertical"></i></button></div>
                <div class=" text-center">
              <img class="card-img-top cardprofile shadow" src="../images/profile.png" alt="Card image">
              </div>

      <div class="card-body text-center">
        <p class="card-text font-weight-bold">Ikram Khan</p>
        <p class="card-text">MALE | 36 YEARS</p>
        <p class="card-text">MR# PO5575</p>
        <p class="card-text">HW ID 102424385</p>
        <p class="card-text">+92 3448913857</p>
      </div>
    </div> 
    </div>
              </div>
<!-- card  -->

    <div class="row pt-2">
      <div class="col ">
    <div class="card bg-light shadow-sm ">
    <div class="card-body ">
      <button class="btn"> <i class="fa-solid fa-user"></i> &nbsp; &nbsp;Edit Profile </button>
      <hr class="lineb">
      <button class="btn"> <i class="fa-solid fa-receipt"></i> &nbsp; &nbsp;Add Invoice </button>
    </div>
  </div> 
    </div>
  </div>
  <div class="row pt-2">
      <div class="col">
    <div class="card bg-light shadow-sm ">
    <div class="card-body text-center">
      <div class="row">
        <div class="col">
        <div class="input-group mb-3 shadow-sm  ">
                    
                    <input type="text" class="form-control " readonly value="Relationships"  aria-label="Username" aria-describedby="basic-addon1">
                    <div class="input-group-prepend ">
                      <span class="input-group-text navbarcolor text-white btn " id="basic-addon1"><i class="fa-solid fa-plus" ></i></span>
                    </div>
                  </div>
        </div>
      </div>
      <div class="row">
        <div class="col">
        <div class="input-group mb-3 shadow-sm  ">
                    
                    <input type="search" class="form-control " value="Download" disabled aria-label="Username" aria-describedby="basic-addon1">
                    <div class="input-group-prepend ">
                      <span class="input-group-text navbarcolor text-white btn " id="basic-addon1"><i class="fa-solid fa-download "></i></span>
                    </div>
                  </div>
        </div>
      </div>
    </div>
  </div> 
    </div>
  </div>
  </div> <!-- /col-lg-2-->


            <div class="col-lg">
                <div class="row">
                    <!-- table  -->
                    <div class="col">
                    <div class="shadow-sm  table " >
            <table>
              <tr class=" tblheadbgclr" >
                <th>LABORATORY REPORTS</th>
              </tr>
              <tr>
                <td>No laboratory test has been added yet.</td>
              </tr>
            </table>
          </div>
          </div>
                    <!-- table  -->

                </div>
                <div class="row">
                     <!-- table  -->
                     <div class="col">
                    <div class="shadow-sm  table " >
            <table>
              <tr class=" tblheadbgclr" >
               
                <th>PATIENT FAMILY HISTORY</th>
              </tr>
              <tr>
                <td>No patient family history has been added yet.</td>
              </tr>
             
            </table>
          </div>
          </div>
                    <!-- table  -->
                </div>
            </div>
                 <!-- table  -->
                 <div class="col-lg">
                    <div class="shadow-sm  table " >
            <table>
              <tr class=" tblheadbgclr" >
               
                <th>PATIENT FAMILY HISTORY</th>
              </tr>
              <tr>
                <td>No patient family history has been added yet.</td>
              </tr>
             
            </table>
          </div>
          </div>
                    <!-- table  -->
        </div>
      </section>
      </form>
    </div> 


<?php
include"includes/footer.php";
 ?>
</body>
</html>