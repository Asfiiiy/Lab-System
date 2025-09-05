
<?php
include("includes/connection.php");


if ( isset($_POST['depart_id'])) {

  $depart_id   = $_POST['depart_id'];
  //exit();
?>
   <table >
              <tr class="tblheadbgclr" >
                
                <th>NAME</th>
                <th>PRICE</th>
                <th>ACTION</th>
              </tr>
             

                <?php
     
      $query = mysqli_query($connection, "SELECT * from test WHERE dep_id = '$depart_id' OR '$depart_id' = 'all'");
      while ($row = mysqli_fetch_array($query)) {
        $test_name = $row['test_name'];
        $price = $row['price'];
        
      ?>
      <tbody id="myTable">
              <tr>
              <td><?php echo $test_name ?></td>
                <td><?php echo $price ?></td>
                <td>.</td>
                
              </tr>
            </tbody>
 <?php } ?>            
            </table>
<?php } ?>








