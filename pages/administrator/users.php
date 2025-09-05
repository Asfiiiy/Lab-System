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
    
   
    <div class="row">
        <div class="col patientcent "><a href="user_add.php"><button class=" btn navbarcolor text-white ">ADD USER</button></a></div>
    </div>
    <!-- table  -->
<div class="row pt-2">
    <div class="col">
        <div class="">
            <table id="tableID" class="display text-center" style="width:100%">
              <thead>
              <tr class="tblheadbgclr">
                
                 <!-- <th>S.No</th> -->
                  <th>Name</th>
                  <th>Role</th>
                  <th>Username</th>
                  <th>Email</th>
                  <th>Password</th>
                  <th>Contact</th>
                  <!-- <th>Image</th> -->
                  <th>Address</th>
                  <th>Status</th>
                  <th>Action</th>
              </tr>
              </thead>
              <tbody  >
            
              <?php 
              $count = 0;
              $fetchData= "SELECT u.id,r.role_name,u.name,u.username,u.email,u.password,u.contact,u.image,u.address,u.status FROM system_users AS u LEFT JOIN roles AS r ON r.id = u.role_id ORDER BY u.id DESC";
              $runData = mysqli_query($connection,$fetchData);
              while($rowData = mysqli_fetch_array($runData)) {
                $count++;
                $id         = $rowData['id'];
                $name       = $rowData['name'];
                $role       = $rowData['role_name'];
                $username   = $rowData['username'];
                $email      = $rowData['email'];
                $password   = $rowData['password'];
                $contact    = $rowData['contact'];
                $image      = $rowData['image'];
                $pathImg    = "../../images/admin_profile/".$image;
                $address    = $rowData['address'];
                $status1     = $rowData['status'];
                if($status1 == '1')
                {
                  $status = 'Approved';
                }
                else
                {
                  $status = 'Not Approved';
                }

              ?>
              <tr>
                
                <!-- <td><?php echo $count ?></td> -->
                  <td><?php echo $name ?></td>
                  <td><?php echo $role ?></td>
                  <td><?php echo $username ?></td>
                  <td><?php echo $email ?></td>
                  <td><?php echo $password ?></td>
                  <td><?php echo $contact ?></td>
                 <!--  <td>
                    <?php
                    if($image != '')
                      { ?>
                    <img src="<?php echo $pathImg ?>" width="70px" height="70px" style="border-radius: 10%" >
                  <?php }
                  else
                  {
                    echo "Image Not Uploaded";
                  }
                  ?>
                  </td> -->
                  <td><?php echo $address ?></td>
                  <td><?php echo $status ?></td>
                  <td>   <a href="user_edit.php?user_id=<?php echo $id ?>" class="btn btn-sm btn-info shadow title" title="Edit"><span><i class="fa fa-edit"></i></span></a> 

                    <a class="btn btn-sm btn-danger shadow text-white" title="Delete" onclick="deleteData11(<?php echo $id ?>)" ><span><i class="fa fa-trash-alt"></i></span></a>
                </td>
                
              </tr>
             
    <?php }?>
  </tbody>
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

    /* Initialization of datatable */
    $(document).ready(function() {
      $('#tableID').DataTable({ 

      order: [[0, 'desc']], });
    });
  </script>

  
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
        window.location.href = "users.php?deleteId12=" + id;

      }
    });
  }
</script>
<?php
 if(isset($_GET['deleteId12']))
 {
 $id1 = $_GET['deleteId12'];


  $delete = "DELETE FROM system_users  WHERE id = '$id1'";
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
             window.location.href= 'users.php';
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