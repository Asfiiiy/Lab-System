<?php
include"includes/connection.php";?>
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
                <h5 id="ce" class="mb-3">Send Email To</h5>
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
              <input type="text" name="managusername" class="form-control" value="<?php if(isset($_COOKIE["rememberAcount"])) { echo $_COOKIE["rememberAcount"]; } ?>" placeholder="Email/Username"> 
              
            </div>
            <div class="col-2"></div>
        </div> 



            <div class="row pt-4 gx-0">
                <div class="col-2"></div>
            <div class="col-8">
              <!-- <label for="inputPassword2" class="visually-hidden">role</label> -->
            <!--<input type="password" name="managpassword" class="form-control border-end-0" value="<?php if(isset($_COOKIE["member_password"])) { echo $_COOKIE["member_password"]; } ?>" placeholder="Password">-->
              
            </div>
            <div class="col-2"></div>
        </div> 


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
  <button type="submit" name="login" class="btn btn-primary  ml-2" >Send</button>
</div>
</form>
<!-- </div>  -->


<?php

                      if (isset($_POST["login"]))
                      {
                        $username = $_POST["managusername"];
                        // $password = $_POST["managpassword"];
                        $rand= rand(1,99999);
   

                        $fetchData = "update  system_users set  `code`= '$rand'  WHERE email = '$username'";
                        $runData = mysqli_query($connection,$fetchData);
                     
                        // email
                        
                        
                        


/*-------How to send Email------- */

//$to = "helloyahoobaba@gmail.com,findjquery@gmail.com"; //------multiple Email 
$to = $username;
$subject = "Action required – Your BIOTECHHMC account is sending verification code.";
$message = $rand." is your verification code. Do not share it. Connect ID
lab.biotechhmc.pk/code.php

";
//$from = "hello@yahoobaba.net"; 
//$headers = "From: $from";
// code

// code

$headers = [ "MIME-Version:1.0",
        "Content-type: text/plain; charset=utf-8",
        "From: info@biotechhmc.pk",
        
    ];

$headers = implode("\r\n",$headers);
//mail($to ,$subject,$message,$headers);
//echo "Mail Sent.";


if(mail($to ,$subject,$message,$headers)){
   
    echo'<script>alert("Email Sent.")</script>';
}else{
  
    echo'<script>alert("Email Failed.")</script>';
}






                          // email
            echo "<script>window.location.href = 'code.php'; </script>";                
                    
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

