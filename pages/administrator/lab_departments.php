<?php
include"includes/header.php";
 ?>



     <div class="container-fluid">
       
   <div class="row">
    <div class="col-md-3 font-weight-bold txtst"><span>Laboratory Departments</span></div>
    <div class="col patientcent "><a href="add-department.php" title=""><button class=" btn navbarcolor text-white ">Add Department &nbsp;<i class="fa-solid fa-plus" ></i></button></a></div>    
   
    </div>
    
    <!-- row  -->
        <!-- table  -->
<div class="row pt-2">
    <div class="col">
        <div class="shadow bdrus table text-center" style="overflow-x:auto;">
            <table class="tbl">
              <tr class="tblheadbgclr">
                <th>S.No</th>
                <th>DEPARTMENT NAME</th>
              
                <th>ACTION</th>
              </tr>

                <?php
              $count = 0;
              $query2 ="SELECT * FROM `department`";
              $runData = mysqli_query($connection,$query2);
              while($rowData = mysqli_fetch_array($runData)) {
               $count++; 
              $id = $rowData['dep_id'];
              $created_date = $rowData['created_date'];
              $department = $rowData['dep_name'];
              
            
            ?>
              <tr>
                <td class="text-center"><?php echo $count ?></td>
                <td class="text-center"><?php echo $department ?></td>
               
                <td class="text-center">
                  <a href="dep_update.php?sp_id=<?php echo $id ?>" class="btn btn-sm btn-info shadow title" title="Edit"><span><i class="fa fa-edit"></i></span></a> 
                   <a class="btn btn-sm btn-danger shadow text-white" title="Delete" onclick="deleteData11(<?php echo $id ?>)" ><span><i class="fa fa-trash-alt"></i></span></a>
                </td>
                
              </tr>
             <?php } ?> 
            </table>
          </div>
    </div>
</div>
<!-- /table  -->
    </div> <!-- fluid  -->


<?php 
include"includes/footer.php";
 ?>

 <script>
  function deleteData11(id) {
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
        window.location.href = "lab_departments.php?deleteId12=" + id;

      }
    });
  }
</script>
<?php
 if(isset($_GET['deleteId12']))
 {
 $id = $_GET['deleteId12'];


  $delete = "DELETE FROM department WHERE dep_id = '$id'";
  $run = mysqli_query($connection, $delete);


  if($run)
  {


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
             window.location.href= 'lab_departments.php';
          }
        });
        </script>
        </body>
      </html>";
  }
}
?>
</body>
</html>