 <?php
include"includes/header.php";
 ?>
<style>
/* TABLE*/



.patientrdus{
  color: black;
}
#patientblk{
  color: #2ac4f4;
}
#patientblk:hover{
  text-decoration: none;
}
.extp{
  margin:3px;
}
/* .input-group>.input-group-prepend>.input-group-text{
       border-top-right-radius: 0;
       border-bottom-right-radius: 0;
} */
.bdrus{
  border-radius: 15px;
}
</style>


     <div class="container-fluid">
     <!-- ADD PATIENT button -->
      <div class="row">
        <div class="col patientcent">
          <button class="btn navbarcolor text-white" data-toggle="modal" data-target="#myModal">ADD PATIENT <span ><i class="fa-solid fa-plus" ></i></span></button>
        </div>
      </div>
     <!-- search button -->
<div class="row pt-2">
<div class="col-md-1"></div>

  <div class="col-md-4">  <div class="input-group mb-3 shadow patientrdus1 patientrdus">
                    
                    <input type="search" class="form-control patientrdus" placeholder="Search by Name, MR#, Phone or Email.." aria-label="Username" aria-describedby="basic-addon1" id="myInput" onkeyup="myFunction()">
                    <div class="input-group-prepend ">
                      <span class="input-group-text navbarcolor text-white  patientrdus1" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
                    </div>
                  </div>
                </div>
               
                      <div class="col-md-1"></div>
</div> <!--/row-->



<!-- table  -->
<div class="row pt-3 table ">
    <div class="col-md ">
        <div class="shadow  bdrus" style="overflow-x:auto;">
            <table class="tbl text-center" >
              <tr class="tblheadbgclr">
                
                <th>MR#</th>
                <th>PATIENT</th>
                <th>GENDER</th>
                <th>REFRENCE</th>
                <th>PHONE</th>
                <th>ACTION</th>
                
              </tr>
              
                 <?php
              $count = 0;
              $query2 ="SELECT * FROM `customer`";
              $runData = mysqli_query($connection,$query2);
              while($rowData = mysqli_fetch_array($runData)) {
              $count++;
              $cid = $rowData['id'];
              $cus_name = $rowData['name'];
              $cus_contact = $rowData['mobile'];
              $mr_no   = $rowData['id'];
                  $sex   = $rowData['sex'];
                  $relation   = $rowData['relation'];
            
            ?><tbody  id="myTable">
              <tr >
                
                <td class="text-center"><?php echo $mr_no ?></td>
                <td class="text-center"><?php echo $cus_name ?></td>
                <td class="text-center"><?php echo $sex ?></td>
                <td class="text-center"><?php echo $relation ?></td>
                <td class="text-center"><?php echo $cus_contact ?></td>



                <td class="px-3 text-center">                   <a href="" onclick="Data_Ajax1(<?php echo $mr_no ?>)"  title="update patient" class=" btn btn-primary shadow btn-sm title " data-toggle="modal" data-target="#exampleModal2"><i class=" fa-solid fa-edit"></i></a>


               
                  <a class="btn btn-sm btn-danger shadow text-white" title="Delete"  ><span><i class="fa fa-trash-alt"></i></span></a>
          </td>
                
              </tr>
             </tbody>
<?php } ?> 
            </table>
          </div>
          
    </div>
</div>
<!-- /table  -->

    </div> <!-- container-fluid -->
    

<?php
include"includes/footer.php";
 ?>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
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
<script type="text/javascript">
    function Data_Ajax1(SallerId) {
        $.ajax({
            method: 'POST',
            url: 'patient_update.php',
            data: {
                saller_id: SallerId
            },
            dataType: "html",
            success: function(result) {
                // alert(result);
                $(".modal-content").html(result);

            }
        });
    }
    </script>
</body>
</html> 
<div class="row">
  <div class="col-4">
  <div class="modal fade" id="exampleModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content ">
                <div class="modal-header ">
                    <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>
        </div>
    </div>
  </div>
</div>