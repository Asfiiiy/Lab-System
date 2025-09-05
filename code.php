<?php
include"includes/connection.php";


 ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <title>login</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
     <?php include"includes/links.php";?>

<style>
#image{
        position: relative;
        text-align: center;
    }
    #img{
        margin-top: 5%;
        
        position: absolute;
        font-size: x-large;
        text-align: center;
        color: white;
       padding-left: 19%;
       font-size: 50px;
       font-weight: bolder;
       font-family: 'poppins', Times, serif;
        
        

    }
    
    .row{
        --bs-gutter-x: 0 !important;
    } 
    .tr{
        text-align: center;
        
    }
    .btn-block{
        width: 400px;
        height: 50px;
    }
    #fgh{
        width: 500px;
    }
    .form-control-lg{
        width: 405px;
        height: 60px;
    }
    body{
      overflow: hidden;
    }
    #pading{
      margin-top: 110px;
    }
 
</style>
    </head>
    <body>
    <!-- <div class="container"> -->
<div class="row" id="image">
    <div class="col-md-7 clme gx-0">
        <p class="text-center " id="img">More Efficiency,<br>Better Care</p>
        <img src="images/12.webp" width="100%" height="90%"  alt="">
    </div>
    <div class="col-md-5">
        
       <form  method="post">


            <div class="row pt-5 gx-0 " id="pading">

                <div class="col-2 "></div>
            <div class="col-8">
                
                <div id="cent" class="mb-5"><img src="images/logo.jpeg" width="200px" height="100px" alt=""></div>
                <h5 id="ce" class="mb-3"> Reset Your Password</h5>
          <!--    
               <select class="form-control " name="role_id" >
                                <option value="">Select Role</option>
                                <?php
                                  $data = "SELECT * FROM roles";
                                  $run = mysqli_query($connection,$data);
                                  while ($row = mysqli_fetch_array($run)) {
                                    $id = $row['id'];
                                    $role = $row['role_name'];
                                    echo "<option value='$id'>$role</option>";
                                  }
                                ?>
                              </select> -->
            </div>
            <div class="col-2"></div>
        </div>


         <div class="row pt-4 gx-0">
                <div class="col-2"></div>
            <div class="col-8">
              <!-- <label for="inputPassword2" class="visually-hidden">Password</label> -->
              <input type="text" name="code" class="form-control"  placeholder="Code"> 
              
            </div>
            <div class="col-2"></div>
        </div> 
        <!--newpassword 1-->
         <div class="row pt-4 gx-0">
                <div class="col-2"></div>
            <div class="col-8">
              <!-- <label for="inputPassword2" class="visually-hidden">Password</label> -->
              <input type="text" name="pass1" class="form-control"  placeholder="Password"> 
              
            </div>
            <div class="col-2"></div>
        </div> 
          <!--newpassword-->
            <!--newpassword 2-->
         <div class="row pt-4 gx-0">
                <div class="col-2"></div>
            <div class="col-8">
              <!-- <label for="inputPassword2" class="visually-hidden">Password</label> -->
              <input type="text" name="repass2" class="form-control"  placeholder="Repeat Password"> 
              
            </div>
            <div class="col-2"></div>
        </div> 
          <!--newpasswor2-->



        <!--    <div class="row pt-4 gx-0">-->
        <!--        <div class="col-2"></div>-->
        <!--    <div class="col-8">-->
              <!-- <label for="inputPassword2" class="visually-hidden">role</label> -->
            <!--<input type="password" name="managpassword" class="form-control border-end-0" value="<?php if(isset($_COOKIE["member_password"])) { echo $_COOKIE["member_password"]; } ?>" placeholder="Password">-->
              
        <!--    </div>-->
        <!--    <div class="col-2"></div>-->
        <!--</div> -->


       <!--  <div class="row pt-4">
            <div class="col-2">
                </div>
            <div class="col-4">
                <div><label >
                    <input type="checkbox" checked="checked">
                    <span class="checkmark"></span>&nbsp; Remember me
                  </label>
                </div>
            </div>
                
           
            <div class="col-4"> <a href="#">Forget Password?</a></div>  
            <div class="col-2"></div>    
        </div> -->
      
        



        <div class="row pt-4 gx-0" id="image">
            <div class="col-2"></div>
            <div class="col-8">
              
<!-- <div class="cen"> -->
  <button type="submit" name="login" class="btn btn-primary  ml-2" >Reset</button>
</div>
</form>
<!-- </div>  -->


<?php
 
                      if (isset($_POST["login"]))
                      {
                         $pass1=$_POST["pass1"];
                            $repass2=$_POST["repass2"];
                        $usercode = $_POST["code"];
                        
                        if($pass1 == $repass2){
                        // $password = $_POST["managpassword"];

                        $fetchData = "update system_users set `code`='0',`password`='$repass2' WHERE code = '$usercode'";
                        
                        $runData = mysqli_query($connection,$fetchData);
                       
                        if($runData){
                            echo' <script>alert("Your Password has been changed")</script>';
                                echo "<script>window.location.href = 'index.php'; </script>";
                            
                        }
                            else{
                             
                                 echo' <script>alert("Sorry Your code is Wrong")</script>';
                                
                            }
                    
                      }
                     
                      else{
                          echo' <script>alert("Your Password is not matched")</script>';
                         
                      }
                      }
                    ?>
<div class="col-2"></div>
        </div>
          <!-- text -->
         <!--  <div class="row pt-5 gx-0" id="image">
            <div class="col-2"></div>
            <div class="col-8">
                Don't have a H-Cloud account? <a href="#">Request Demo</a>
            </div>
            <div class="col-2"></div>
        </div> -->
        <!-- text -->

        
    </div>
</div>
    <!-- </div>container -->
     <?php include"includes/js.php";?>
    
    </body>
    
</html>

