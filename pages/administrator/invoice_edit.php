<?php
 include"includes/header.php";

$in_id =$_GET['in_id'];
?>


<!-- <?php 

    $alert= "";
        if(isset($_POST['but_update'])){
            if(isset($_POST['update'])){
                foreach($_POST['update'] as $updateid){
 
                    $name = $_POST['name_'.$updateid];
                    $position = $_POST['position_'.$updateid];
                    $office = $_POST['office_'.$updateid];
                    $age = $_POST['age_'.$updateid];
                    $salary = $_POST['salary_'.$updateid];
 
                    if($name !='' && $position != '' ){
                        $updateUser = "UPDATE employee SET 
                            name='".$name."',position='".$position."'
                        WHERE id=".$updateid;
                        mysqli_query($conn,$updateUser);
                    }
                     
                }
                $alert = '<div class="alert alert-success" role="alert">Records successfully updated</div>';
            }
        }
 ?> -->
        <div class='container'>
            <!-- <h1>Update Multiple Selected Records using PHP Mysql and Jquery Ajax</h1> -->
            <form method='post' action=''><?php echo $alert; ?>
                <p><input type='submit' value='Update Selected Records' class="btn btn-success" name='but_update'></p>
                <table class="table table-bordered">
                    <tr style='background: whitesmoke;'>
                        <!-- Check/Uncheck All-->
                        <th><input type='checkbox' id='checkAll' > Check</th>
                         <th>Procedure</th>
                        <th>Description</th>
                        <th>Rate</th>
                        <th>Collection Date/Time</th>
                    </tr>
                     <?php
              $count = 0;

              $in_id = $_GET['in_id'];

              $query2 ="SELECT * FROM invoice_items as i inner join test as t on t.test_id = i.test_id where invoice_id = $in_id ";
              $runData = mysqli_query($connection,$query2);
              while($rowData = mysqli_fetch_array($runData)) {
              $count++;

              $id = $rowData['item_id'];
              $test_name = $rowData['test_name'];
              $description = $rowData['description'];
              $rate   = $rowData['rate'];
              $collection_date   = $rowData['collection_date'];
            

           
            ?>
                        <tr>
                            <td><input type='checkbox' name='update[]' value='<?= $id ?>' ></td>



                            <td><input type='text'  name='test_name_<?= $id ?>' value='<?= $test_name ?>' ></td>
                            <td><input type='text' readonly name='description_<?= $id ?>' value='<?= $description ?>' ></td>
                            <td><input type='text' readonly name='rate_<?= $id ?>' value='<?= $rate ?>' ></td>
                            
                            <td><input type='text' readonly name='collection_date_<?= $id ?>' value='<?= $collection_date ?>' ></td>
                        </tr>
                    <?php
                    }
                    ?>
                </table>
            </form>
        </div>

        <?php

        
include"includes/footer.php";
 ?>
        <script type="text/javascript">
            $(document).ready(function(){
                // Check/Uncheck ALl
                $('#checkAll').change(function(){
                    if($(this).is(':checked')){
                        $('input[name="update[]"]').prop('checked',true);
                    }else{
                        $('input[name="update[]"]').each(function(){
                            $(this).prop('checked',false);
                        }); 
                    }
                });
                // Checkbox click
                $('input[name="update[]"]').click(function(){
                    var total_checkboxes = $('input[name="update[]"]').length;
                    var total_checkboxes_checked = $('input[name="update[]"]:checked').length;
 
                    if(total_checkboxes_checked == total_checkboxes){
                        $('#checkAll').prop('checked',true);
                    }else{
                        $('#checkAll').prop('checked',false);
                    }
                });
            });
        </script>
