<?php
include"includes/header.php";
 ?>
<style>
    .scrollbar-ripe-malinka::-webkit-scrollbar-track {
    -webkit-box-shadow: inset 0 0 6px rgba(0, 0, 0, 0.1);
    background-color: #F5F5F5;
    border-radius: 10px;
}

.scrollbar-ripe-malinka::-webkit-scrollbar {
    width: 12px;
    background-color: #F5F5F5;
}

.scrollbar-ripe-malinka::-webkit-scrollbar-thumb {
    border-radius: 10px;
    -webkit-box-shadow: inset 0 0 6px rgba(0, 0, 0, 0.1);
    background-image: -webkit-linear-gradient(330deg, #f093fb 0%, #f5576c 100%);
    background-image: linear-gradient(120deg, #f093fb 0%, #f5576c 100%);
}
.example-1 {
    position: relative;
    overflow-y: scroll;
    height: 500px;
}
.sticky {
   
    
 position:fixed;
}

</style>


     <div class="container-fluid">
        <div class="row">
        <div class="col-md-3 font-weight-bold txtst"><h3>Lab Settings</h3></div>

        </div>
       
   <div class="row p-4">
    <div class="col-md-3 txtst "><span class="clrsop p-3"><i class="fa-solid fa-user-doctor"></i></i>&nbsp;&nbsp;Doctors</span></div>
    <div class="col patientcent "><a href="doctor_registration.php" title=""><button class=" btn navbarcolor text-white ">Add Doctor &nbsp;<i class="fa-solid fa-plus" ></i></button></a></div>    
   
    </div>
    
    <!-- row  -->
        <!-- table  -->
<div class="row p-3">
    <div class="col">
        <div class="shadow bdrus table text-center" style="overflow-x:auto;">
            <table class="tbl">
              <tr class="tblheadbgclr">
                <th>S.No</th>
                  <th>Name</th>
                  <th>Percentage</th>
                  <th>Contact</th>
                  <th>Address</th>
                  
                  <th>Action</th>
              </tr>

            
              <?php 
              $count = 0;
              $fetchData= "SELECT * FROM `regis_doctor`";
              $runData = mysqli_query($connection,$fetchData);
              while($rowData = mysqli_fetch_array($runData)) {
                $count++;
                $id         = $rowData['doc_id'];
                $doc_name         = $rowData['doc_name'];
                $doc_percentage       = $rowData['doc_percentage'];
                $doc_cont       = $rowData['doc_cont'];
                $doc_adres       = $rowData['doc_adres'];
               
              ?>
              <tbody id="myTable" >
              <tr>
                
                <td class="text-center"><?php echo $count ?></td>
                <td class="text-center"><?php echo $doc_name ?></td>
                <td class="text-center"><?php echo $doc_percentage.' %' ?></td>
                <td class="text-center"><?php echo $doc_cont ?></td>
                <td class="text-center"><?php echo $doc_adres ?></td>
                 
                 <!--  <td>
                   
                  </td> -->
                  
                  <td class="text-center">   <a href="doctor_update.php?sp_id=<?php echo $id ?>" class="btn btn-sm btn-info shadow title" title="Edit"><span><i class="fa fa-edit"></i></span></a> 
                   <a class="btn btn-sm btn-danger shadow text-white" title="Delete" onclick="deleteData11(<?php echo $id ?>)" ><span><i class="fa fa-trash-alt"></i></span></a></td>
                
              </tr>
             <?php } ?>
            </table>
          </div>
    </div>
    
 
<!-- Exaple 1 -->

</div>
<!-- Grid column -->
    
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
        window.location.href = "lab_sample.php?deleteId12=" + id;

      }
    });
  }
</script>
<?php
 if(isset($_GET['deleteId12']))
 {
 $id = $_GET['deleteId12'];


  $delete = "DELETE FROM regis_doctor WHERE doc_id = '$id'";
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
             window.location.href= 'lab_sample.php';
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