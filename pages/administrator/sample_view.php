 <?php
include"includes/header.php";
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

</style>


     <div class="container-fluid">
    <div class="row pl-2">
        <div class="col-md "><h5>Sample Update</h5></div>
    </div>
    <div class="row pt-2 pl-5">
        <div class="col-md-3">
        <div class="input-group mb-3 shadow patientrdus1 patientrdus">
                    <input type="search" id="myInput" onkeyup="myFunction()" class="form-control patientrdus" placeholder="Search Validation Tests.." aria-label="Username" aria-describedby="basic-addon1">
                    <div class="input-group-prepend ">
                      <span class="input-group-text navbarcolor text-white  patientrdus1" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
                    </div>
                    </div>
        </div>
    </div>
    
    <!-- table  -->
<div class="row pt-2">
    <div class="col">
        <div class="shadow bdrus table" style="overflow-x:auto;">
            <table>
              <tr class="tblheadbgclr">
                
                 <th>S.No</th>
                  <th>Name</th>
                  
                  <th>Action</th>
              </tr>

            
              <?php 
              $count = 0;
              $fetchData= "SELECT * FROM `sample_type`";
              $runData = mysqli_query($connection,$fetchData);
              while($rowData = mysqli_fetch_array($runData)) {
                $count++;
                $id         = $rowData['samp_id'];
                $name       = $rowData['samp_name'];
               
              ?>
              <tbody id="myTable">
              <tr>
                
                <td><?php echo $count ?></td>
                  <td><?php echo $name ?></td>
                 
                 <!--  <td>
                   
                  </td> -->
                  
                  <td>   <a href="sample_update.php?sp_id=<?php echo $id ?>" class="btn btn-sm btn-info shadow title" title="Edit"><span><i class="fa fa-edit"></i></span></a> </td>
                
              </tr>
              </tbody>
    <?php }?>
            </table>
          </div>
          
    </div>
</div>
<!-- /table  -->
    </div> 


<?php
include"includes/footer.php";
 ?>
 <script>
$(document).ready(function(){
  $("#myInput").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#myTable tr").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
});
</script>
</body>
</html>