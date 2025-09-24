<?php 
session_start();
ob_start();
require_once "condb.php";

if($_SESSION["user"] != "" && $_SESSION["pass"] != ""){
  
  //echo $_SESSION["user"];
  /////Có Dữ Liệu Login/////
 // $_SESSION["user"] = "test";
 // $_SESSION["pass"] = "test";
  $user = $_SESSION["user"];
  $pass = $_SESSION["pass"];
 $lietke_user = "SELECT * FROM `tbl_user` WHERE user = '$user' AND pass = '$pass'";
  $datadb = mysqli_query($conn, $lietke_user);
  $mydata_user=mysqli_fetch_assoc($datadb);
  if ($mydata_user['role'] != ""){
  echo '<script>window.location = "../f5d4d82a72e4e49d77af8ca6993a462a_admin/lietke.php";</script>';
  }else {
    echo "Sai User Hoặc Mk Rồi Nhé";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Bootstrap Example</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.3/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<div class="container">
  <h2>Đăng nhập Admin</h2>
  <form method="post" action="<?php echo $_SERVER['PHP_SELF'];?>" >
   <label for="User">Username</label>
  <input type="user" class="form-control" placeholder="Enter user" name="username">
 
  <label for="pwd">Password:</label>
  <input type="password" class="form-control" placeholder="Enter password" name="password">
   
    <button type="submit" class="btn btn-primary" >Submit</button>
  </form>
  <?php
//session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // collect value of input field
   $user = $_POST["username"];
   $pass = $_POST["password"];
   $md5pass = md5($pass);
    if (empty($user)) {
      echo "ko có user";
    } else {
      $lietke_user = "SELECT * FROM `tbl_user` WHERE user = '$user' AND pass = '$md5pass'";
 $datadb = mysqli_query($conn, $lietke_user);
// $mydata_user=mysqli_fetch_assoc($datadb);
  
  //if ($mydata_user['role'] != "" && $mydata_user['role'] != null){
  if(mysqli_fetch_assoc($datadb)){
    $_SESSION["user"] = $user;
    $_SESSION["pass"] = $pass;
  echo '<script>window.location = "../f5d4d82a72e4e49d77af8ca6993a462a_admin/lietke.php";</script>';
  }

    }

}
?>
</div>
</body>
</html>
