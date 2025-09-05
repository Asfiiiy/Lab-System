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


body{
    font-size: small;
}

  
</style>


     <div class="container-fluid">
       
       <div class="row"><!-- row head -->
      <div class="col-md"><!-- col -->
        <div class="row"><!-- row2 for Print EDIT PRICES Add New Tamplate-->
            <div class="col-sm patientcent">
          <!--   <button class="btn navbarcolor text-white">Print&nbsp; <i class="fa-solid fa-print"></i></button>
                <button class="btn navbarcolor text-white">EDIT PRICES</button> -->
                <a href="laboratory-templates.php" class="btn  navbarcolor text-white mr-3 mt-3"> Add Template +</a>
            </div>
        </div><!-- /row2 -->

      <!--   <div class="row pt-3">
            <div class="col-lg-2 text-right font-weight-bold">Search Template</div>

            <div class="col-lg">

                    <div class="input-group mb-3 shadow patientrdus1 patientrdus">
                    <input type="search" class="form-control patientrdus" placeholder="Search by Name.." aria-label="Username" aria-describedby="basic-addon1" onkeyup="myFunction()" id="myInput">
                    <div class="input-group-prepend ">
                      <span class="input-group-text navbarcolor text-white  patientrdus1" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
                    </div>
                    </div>
                 </div>
            <div class="col-lg-2 text-right font-weight-bold">Search By Departments</div>
            <div class="col-lg">
            <div class="form-group shadow">
                        
                        <select class="form-control " id="depart_id" onchange="ajaxCall()">
                          <option selected disabled>Select Department </option>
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
                      </div>
            </div>
            <div class="col-lg-1"></div>
 -->
        <!-- </div> -->
       
        <!-- table  -->
<div class="row pt-5">
    <div class="col">
        <div class="container-fluid">

            <table id="tableID" class="display " style="width:100%">
              <thead>
              <tr class=" tblheadbgclr " style="background-color:#e6e6e6 ;" >
                <th>S.No</th>
                <th>NAME</th>
                <th>PRICE</th>
                <th>DATE</th>
                <th>ACTION</th>
              </tr>
             </thead>
 
  <tbody >
               <?php
              $count = 0;
              $query2 ="SELECT * FROM `test`";
              $runData = mysqli_query($connection,$query2);
              while($rowData = mysqli_fetch_array($runData)) {
              $count++;
              $id1 = $rowData['test_id'];
              $test_name = $rowData['test_name'];
              $price   = $rowData['price'];
              $date   = $rowData['date'];
                 
            
            ?>
             
              <tr >
                <td><?php echo $count ?></td>
              <td><?php echo $test_name ?></td>
                <td><?php echo $price ?></td>
                <td><?php echo $date ?></td>
                <td><a class="btn btn-sm btn-success shadow text-white" title="View" href="lab_template_view.php?test_id=<?php echo $id1 ?>" class=""><i class="fa-solid fa-eye"></i></a>
                <a class="btn btn-sm btn-info shadow text-white" title="Edit" href="lab_template_edit.php?test_id=<?php echo $id1 ?>" class=""><i class="fa-solid fa-pen-to-square"></i></a>
                    <a class="btn btn-sm btn-danger shadow text-white" title="Delete" onclick="deleteData1(<?php echo $id1 ?>)"><span><i class="fa-solid fa-trash-can"></i></span></a>
                </td>
                
              </tr>
              <?php } ?> 
            </tbody>
            
            </table>
          </div>
          
    </div>
</div>
<!-- /table  -->
     
          
        </div>
    </div><!-- /col -->

       </div><!-- /row head-->
    </div> <!-- c/ontainer-fluid -->
    

<?php
include"includes/footer.php";
 ?>
<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>
$(document).ready(function(){
  $("#myInput").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#myTable tr").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
});
</script> -->

<script>

    /* Initialization of datatable */
    $(document).ready(function() {
      $('#tableID').DataTable({ 

      order: [[0, 'desc']], });
    });
  </script>

<script>
  function deleteData1(id) {
    Swal.fire({
      title: 'Are you sure?',
      text: "To delete the selected record !",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        window.location.href = "lab-templates.php?deleteId1=" + id;

      }
    });
  }
</script>
<?php
 if(isset($_GET['deleteId1']))
 {
 $id = $_GET['deleteId1'];


  $delete = "DELETE FROM test WHERE test_id = '$id'";
  $run = mysqli_query($connection, $delete);


  if($run)
  {

    $query28 = "DELETE FROM temp_range WHERE test_id = '$id'";
      $run28 = mysqli_query($connection, $query28);


    echo "<!DOCTYPE html>
      <html>
        <body> 
        <script>
        Swal.fire(
          'Deleted !',
          'The selected record has been deleted',
          'success'
        ).then((result) => {
          if (result.isConfirmed) {
             window.location.href= 'lab-templates.php';
          }
        });
        </script>
        </body>
      </html>";
  }
}
?>




<script type="text/javascript">
  function ajaxCall()
   {
   
    var depart_id = $('#depart_id').val();
    $.ajax({
      type: 'POST',
      url: 'department_ajax.php',
      data: {
        depart_id: depart_id
      },
      success: function(data) {

        $("#myTable11").html(data);

      }
    }).done(function() {
      $(".data_table").DataTable();
      autoCall();
    });
  }
</script>

</body>
</html>
