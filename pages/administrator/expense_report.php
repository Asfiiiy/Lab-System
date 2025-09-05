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
      <h3 style="margin-left: 15px;">Expense Report</h3>
       
       <div class="row">
      <div class="col-md">
        <div class="row">
            <div class="col-sm patientcent">
      <div class="col-md-12">
      
        <div class="card card-dark" class="text-center">
          <div class="card-header">
          
            <div class="row">


                <div class="col-md-3 abc">
                  <label class="text-black" style="float: left;">Select Category</label> 
             <select class="form-control text-dark select2" id="expense_cat_id" onchange="getDetails()">
            <option value="" style="color: black !important;">Select Category</option>
            <option  value="All" id="expense_cat_id">All</option>
            <?php
            $fetchData = "SELECT * FROM expenses_category";
            $runData = mysqli_query($connection, $fetchData);
            while ($rowData = mysqli_fetch_array($runData)) {
            $id    = $rowData['id'];
            $expense_cat  = $rowData['expense_cat'];
            ?>
            <option value="<?php echo $id; ?>"><?php echo $expense_cat;?></option>
            <?php } ?>
          </select>
      </div>


       <div class="col-md-3 abc">
                  <div class="form-group">
                  <label class="text-black" style="float: left;">From Date</label> 
                    <input type="date" id="from_date" name="from_date" value="<?php echo date('Y-m-d'); ?>" class="form-control" max="<?php echo date('Y-m-d'); ?>" onchange="getDetails()" required>
                  </div>
                </div>
                <div class="col-md-3 abc">
                  <div class="form-group">
                   <label class="text-black" style="float: left;">To Date</label> 
                    <input type="date" name="to_date" id="to_date" value="<?php echo date('Y-m-d'); ?>" class="form-control" max="<?php echo date('Y-m-d'); ?>" onchange="getDetails()" required>
                  </div>
                </div>
      </div>
          </div>
        </div>
      </div>
      
            </div>
        </div><!-- /row2 -->


<div class="row pt-5">
    <div class="col">
        <div class="container-fluid">
 <div id="reportData">
            <table id="tableID" class="display " style="width:100%">
              <thead>
              <tr class=" tblheadbgclr " style="background-color:#e6e6e6 ;" >
                <th>S.No</th>
                <th>Date</th>
                <th>Expense Category</th>
                <th>Expense's Person</th>
                <th>Expense's Amount</th>
                <th>Details</th>
                <th>Receipt</th>
              </tr>
             </thead>
 
  <tbody >
              
            </tbody>
            
            </table>
             </div>
          </div>
          
    </div>
</div>
<!-- /table  -->
     
          
        </div>
    </div>

       </div>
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
function getDetails()
{
  
   var expense_cat_id = $("#expense_cat_id").val();
  var from_date = $("#from_date").val();
   var to_date = $("#to_date").val();
  //alert(expense_cat_id);
  //alert(from_date);
  //alert(to_date);
  //die();
    $.ajax({
      method:'POST',
      url:'expense_report_ajax.php',
      data: {
         expense_cat_id: expense_cat_id, 
          from_date: from_date,
           to_date: to_date
          

      },

      dataType:"html",
      success:function(result){
        $("#reportData").html(result);
       // $('.dataTable').DataTable();
      }
    });
  }
  </script>

</body>
</html>
