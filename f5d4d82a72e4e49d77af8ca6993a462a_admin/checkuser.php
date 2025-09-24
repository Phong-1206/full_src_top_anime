<?php
session_start();
ob_start();
$user=$_SESSION["user"];
$pass=$_SESSION["pass"];
//$lietke_user = "SELECT * FROM `tbl_user` WHERE user = '$user' AND pass = '$pass'";
// $datadb = mysqli_query($conn, $lietke_user);
 //$mydata_user=mysqli_fetch_assoc($datadb);
  
  if (isset($user)&& isset($pass)){
  //  echo "Login Thành Công ";
  } else {
    echo '<script>window.location = "../f5d4d82a72e4e49d77af8ca6993a462a_admin/login.php";</script>';
  }
?>