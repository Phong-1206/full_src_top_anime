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
  <h2>Đăng Kí Tài Khoản Admin</h2>
  <form method="post" action="<?php echo $_SERVER['PHP_SELF'];?>" >
   <label for="User">Username</label>
  <input type="user" class="form-control" placeholder="Tên Đăng Nhập" name="username">
 
  <label for="pwd">Password:</label>
  <input type="password" class="form-control" placeholder="Nhập Mật Khẩu" name="password">
   <label for="pwd">Nhập Lại Password:</label>
  <input type="password" class="form-control" placeholder="Nhập Lại Mật Khẩu" name="repassword">
    <button type="submit" class="btn btn-primary" >Submit</button>
  </form>
  <?php
require_once "condb.php";
//session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // collect value of input field
   $user = $_POST["username"];
   $pass = $_POST["password"];
   $repass = $_POST["repassword"];
    if (empty($user) && empty($pass)&&empty($repass)) {
      echo "Vui Lòng Nhập Đầy Đủ";
    } else {
 
 if ($pass == $repass ){
  $md5pass = md5($pass);
  $them_user = "INSERT INTO tbl_user (user,pass) VALUES (N'$user',N'$md5pass')";
  if (mysqli_query($conn, $them_user)){
    $_SESSION["user"] = $user;
    $_SESSION["pass"] = $pass;
  echo '<script>window.location = "../f5d4d82a72e4e49d77af8ca6993a462a_admin/lietke.php";</script>';
  }else{
    echo "Đăng Kí Thất Bại...";
  }
    }else{
      echo "Vui Lòng Nhập Lại Pass Cả Hai Pass Không Giống Nhau....";
    }
    }
}
?>
</div>
</body>
</html>
