  
<?php
include"includes/header.php";

 ?>
<style>
  
  #btend{
      text-align: end;
  }
  #btcent{
      text-align: center;
  }
  #btst{
      text-align: center;
  }
  .hvr:hover {
      background-color: #0098d2;
  }
  .form-check .form-check-input{
      float: none;
  }
  .bbgr{
  background-color: skyblue;
  }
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
  
  
  .bdrus{
      border-radius: 15px;
    }
  
.container {
    max-width: 100% ;
}
.bdrnv{
    border: 0px;
}
.nav-tabs .nav-link.active {
   
   
    background-color: #0098d2!important;
    color: white;
  }
  </style>

<head>

</head>


     <div class="container-fluid">
       <!-- Add Test -->
<div class="row">
    <div class="col-9"></div>
    <div class="col" id="btend"><!-- <button class="btn navbarcolor text-white">Add Test &nbsp;<i class="fa-solid fa-plus" ></i></button> --></div>
</div> <!-- Add Test -->
       
     <div class="row pt-3">
    <div class="col-lg">
    <ul class="nav nav-tabs bdrnv" role="tablist">
    <li class="nav-item">
      <a class="nav-link  hbc hvr blca active" data-toggle="tab" href="#home" id="p">Collect Sample</a>
    </li>
 

    <li class="nav-item">
      <a class="nav-link hbc hvr blca" data-toggle="tab" href="pending_testing.php" id="p">Pending Tests</a>
    </li>
    <li class="nav-item">
      <a class="nav-link hbc hvr blca" data-toggle="tab" href="test-validation.php" id="xyz">Test Validation</a>
    </li>
    <li class="nav-item">
      <a class="nav-link hbc hvr blca" data-toggle="tab" href="complete-test.php" id="p">Completed Tests</a>
    </li>
  </ul>
    </div>  
</div>

  <script src = "https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script type="text/javascript">
////Code for nav-tabs redirection ////
$(document).ready(function(){
  $(".nav-link").click(function(event){
    event.preventDefault(); // Prevent default action
    var href = $(this).attr('href'); // Get the href value
    window.location.href = href; // Redirect to the href
  });
});
</script>
       
 <!--  ////Code for nav-tabs redirection end //// -->
 
 

  <!-- Tab panes -->
  <div class="tab-content ">
    <div id="home" class="container tab-pane active xyz" ><br>
   
  <div class="row pt-2">
    
    <div class="col patientcent" ><div class="form-check form-switch"id="btend">
        <input class="form-check-input" type="hidden" id="flexSwitchCheckDefault">
        <!-- <label class="form-check-label pl-3" for="flexSwitchCheckDefault">History</label> -->
      </div></div>
</div>

<div class="row pt-1 ">
    <div class="col">
        <div class="">
            <table id="" class="display tableID" style="width:100%">
              <thead>
              <tr class=" tblheadbgclr" style="background-color:#e6e6e6 ;">
               
                </th>
                <th>MR#</th>
                <th>LAB#</th>
                <th>INVOICE#</th>
                <th>PATIENT</th>
                
                <th>LAB TEMPLATES</th>
                <th>PRICE</th>
                <!-- <th>BOOKED BY</th> -->
                <th>CREATED AT</th>
                <th>ACTION</th>
              </tr>
              </thead>
                <!-- <td><div class="form-check"> -->
                    <!-- <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault"> -->
                    <!-- <span class="pl-2"> </span> -->
                  <!-- </div> -->
                <!-- </td> -->
<tbody class="myTable">
                 <?php

                 // $email1= $_SESSION['email'];
                 
              $count = 0;
              $query2 ="SELECT c.id,c.name,i.invoice_id,inv.date, GROUP_CONCAT(i.amount) as amount, GROUP_CONCAT(t.test_name) as test_name FROM invoice_items as i INNER JOIN customer as c on c.id = i.cust_id INNER JOIN test as t on t.test_id =i.test_id INNER JOIN invoice as inv on inv.invoice_id = i.invoice_id WHERE i.status ='0' GROUP by c.mr_no,c.name,i.invoice_id,inv.date order by inv.invoice_id desc ";
              $runData = mysqli_query($connection,$query2);
              while($rowData = mysqli_fetch_array($runData)) {
              $count++;
              $mr_no = $rowData['id'];
              $name = $rowData['name'];
              $invoice_id = $rowData['invoice_id'];
              $amount   = $rowData['amount'];
              $test_name   = $rowData['test_name'];
              $date   = $rowData['date'];
    
            ?>
             

            <tr>
                <td><?php echo $mr_no ?></td>
                <td><?php echo $invoice_id ?></td>
                <td><?php echo $invoice_id ?></td>
                <td><?php echo $name ?></td>
                
                <td><?php echo $test_name ?></td>
                <td><?php echo $amount ?></td>
                <!-- <td><?php echo $email1 ?></td> -->
                <td><?php echo date('g:i A, l - d M Y', strtotime($date)) ?></td>
                <td><a href="collect_sample.php?in_id=<?php echo $invoice_id ?>" class="txtcolor txtecnone"> Collect Sample</a></td>
              </tr>
               <?php } ?> 
            </tbody>
             
           
            </table>
          </div>
          
    </div>
</div>
<!-- /table  -->
    </div>
    <!-- ----------------------------------------------------menu old code ---------------------------------------->


    <!-- ----------------------------------------------------menu old code ---------------------------------------->


<?php
include"includes/footer.php";
 ?>


 <script>

    /* Initialization of datatable */
    $(document).ready(function() {
      $('.tableID').DataTable({ 

      order: [[0, 'desc']], });
    });
  </script>
</body>
</html>