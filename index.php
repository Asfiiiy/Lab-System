<?php
include "includes/connection.php";

session_start();
ob_start();
if (isset($_SESSION['admin_pos'])) {
    echo "<script>window.location.href = 'pages/administrator/dashboard.php';</script>";
    exit();
} elseif (isset($_SESSION['operator'])) {
    echo "<script>window.location.href = 'pages/operator/dashboard.php';</script>";
    exit();
}

if (isset($_POST["login"])) {
    $username = $_POST["managusername"];
    $password = $_POST["managpassword"];

    // Use prepared statements to prevent SQL injection
    $stmt = $connection->prepare("SELECT * FROM system_users WHERE (email = ? OR username = ?) AND password = ?");
    $stmt->bind_param("sss", $username, $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $rowData = $result->fetch_assoc();
        $role_id = $rowData['role_id'];
        $user_id = $rowData['id'];
        $status = $rowData['status'];

        if ($status == '1') {
            if ($role_id == '1') {
                $_SESSION["admin_pos"] = $user_id;
                echo "<script>window.location.href = 'pages/administrator/dashboard.php';</script>";
                exit();
            } elseif ($role_id == '2') {
                $_SESSION["operator"] = $user_id;
                echo "<script>window.location.href = 'pages/operator/dashboard.php';</script>";
                exit();
            }
        } else {
            echo "<span class='text-danger'><center>Your account is created but not approved. Please contact Administrator.</center></span>";
        }
    } else {
        echo "<span class='text-danger'><center>Email or Password is Incorrect</center></span>";
    }

    $stmt->close();
    $connection->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>login</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php include "includes/links.php"; ?>
    <style>
        #image {
            position: relative;
            text-align: center;
        }
        #img {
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
        .row {
            --bs-gutter-x: 0 !important;
        }
        .tr {
            text-align: center;
        }
        .btn-block {
            width: 400px;
            height: 50px;
        }
        #fgh {
            width: 500px;
        }
        .form-control-lg {
            width: 405px;
            height: 60px;
        }
        body {
            overflow: hidden;
        }
        #pading {
            margin-top: 110px;
        }
    </style>
</head>
<body>
<div class="row" id="image">
    <div class="col-md-7 clme gx-0">
        <p class="text-center" id="img">More Efficiency,<br>Better Care</p>
        <img src="images/12.webp" width="100%" height="90%" alt="">
    </div>
    <div class="col-md-5">
        <form method="post">
            <div class="row pt-5 gx-0" id="pading">
                <div class="col-2"></div>
                <div class="col-8">
                    <div id="cent" class="mb-5"><img src="images/logo.jpeg" width="200px" height="100px" alt=""></div>
                    <h5 id="ce" class="mb-3">Login your account</h5>
                </div>
                <div class="col-2"></div>
            </div>
            <div class="row pt-4 gx-0">
                <div class="col-2"></div>
                <div class="col-8">
                    <input type="text" name="managusername" class="form-control" placeholder="Email/Username">
                </div>
                <div class="col-2"></div>
            </div>
            <div class="row pt-4 gx-0">
                <div class="col-2"></div>
                <div class="col-8">
                    <input type="password" name="managpassword" class="form-control border-end-0" placeholder="Password">
                </div>
                <div class="col-2"></div>
            </div>
            <div class="row pt-4 gx-0" id="image">
                <div class="col-2"></div>
                <div class="col-8">
                    <button type="submit" name="login" class="btn btn-primary ml-2">Login</button>
                    <a href="forget_password.php" class="btn btn-primary ml-1">Forget</a>
                </div>
                <div class="col-2"></div>
            </div>
        </form>
    </div>
</div>
<?php include "includes/js.php"; ?>
</body>
</html>