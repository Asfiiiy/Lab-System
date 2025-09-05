<?php
include"includes/header.php";
 ?>



     <div class="container-fluid">
       
      <div class="row py-5 pl-5"  id="normal1" >
  <input type="hidden" name="row[]" value="1">
            <div class="col"> <div class="form-group">
                <label for="exampleFormControlSelect1" class="font-weight-bold">Procedure</label>
                <select  class="form-control shadow select2" id="procedure1" name="procedure[]" onchange="getAmount(1)">
                  <option selected disabled>Select Procedure </option>
                   <?php
                      $query = "SELECT * FROM test";
                      $run_check = mysqli_query($connection,$query);
                      while($Data = mysqli_fetch_array($run_check))
                      {
                      $id = $Data['test_id'];
                      $test_name  = $Data['test_name'];
                      ?>
                      <option value="<?php echo $id; ?>"><?php echo $test_name; ?>
                      </option>
                      <?php } ?>
                </select>
              </div>
            </div>

              <div class="col"> <div class="form-group">
                <label for="exampleInputPassword1" class="font-weight-bold">Description</label>
                <input type="text" class="form-control shadow" id="description1" name="description[]" placeholder="">
              </div></div>

              <div class="col"> <div class="form-group">
                <label for="exampleInputPassword1" class="font-weight-bold">Rate</label>
                <input type="number" step="any" class="form-control shadow" id="amount1" name="rate[]" onkeyup ="sale_price(1)" placeholder="0">
              </div></div>

              <div class="col"> <div class="form-group">
                <label for="exampleInputPassword1" class="font-weight-bold">Quantity</label>
                <input type="number" step="any" class="form-control shadow" id="quantity1" name="quantity[]" onchange ="sale_price(1)" placeholder="0" >
              </div></div>

              <div class="col"> <div class="form-group">
                <label for="exampleInputPassword1" class="font-weight-bold">Amount</label>
                <input type="number" step="any" class="form-control shadow" name="total[]"  id="sale_total1"  value="" readonly>
              </div></div>

              <div class="col"> <div class="form-group">
                <label for="exampleInputPassword1" class="font-weight-bold">Collection Date/Time</label>
                <input type="date" class="form-control shadow" id="time1" name="time[]" placeholder="">
              </div></div>

             <!--  <div class="col"> <div class="form-group">
                <label for="exampleInputPassword1" class="font-weight-bold">Discount</label>
                <input type="number" class="form-control shadow" name="discount" id="exampleInputPassword1" placeholder="0.0">
              </div>
            </div>

              <div class="col"> <div class="form-group">
                <label for="exampleInputPassword1" class="font-weight-bold">Value</label>
                <input type="number" class="form-control shadow" id="exampleInputPassword1" placeholder="value">
              </div></div> -->
            <div class="col"> <div class="form-group"> 

               <button type="button" class="btn btn-dark mt-4" onclick="orderRow()"><i class="fa fa-plus"></i></button></div>

            </div>
            <!-- <div class="col"><i class="fa-solid fa-copy"></i></div> -->

          </div>
  



</div>
<?php
include"includes/footer.php";
 ?>
</body>
</html>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<!-- 
<script type="text/javascript">
let reorderid99 = 1;
function orderRow89() {
reorderid99++;
$.ajax({
url: 'invoice_append.php',
method: 'POST',
data: {
count77: reorderid99
},
success(data) {
$('#invoice1').append(data);
$('.select2').select2({
theme: 'bootstrap4'
});
}
});
}
function remove_edu1(id) {
let div = '#invoice' + id;
$(div).remove();

}
</script> -->



<script type="text/javascript">
let reorderid = 1;
function orderRow() {
reorderid++;
$.ajax({
url: 'invoice_append.php',
method: 'POST',
data: {
count: reorderid
},
success(data) {
$('#normal1').append(data);
$('.select2').select2({
theme: 'bootstrap4'
});
}
});
}
function remove_edu(id) {
let div = '#normal' + id;
$(div).remove();
calculate_grand_total();
finaly_Discounts();
}
</script>


