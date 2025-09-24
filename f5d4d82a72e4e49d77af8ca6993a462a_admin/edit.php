<?php
session_start();
ob_start();
require_once "checkuser.php"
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
 <?php
$id =$_GET["sid"];
require_once 'condb.php';

$edit_sql = "SELECT * FROM `allmovie` WHERE id=$id";
$dataedit= mysqli_query($conn, $edit_sql);
//$row = mysql_fetch_assoc($dataedit);
$row = $conn->query($edit_sql);
$followingdata = $row->fetch_array(MYSQLI_ASSOC);
//echo $followingdata["hoten"];
?>
  <div class="container">
 <h1> Cập Nhật Lại Phim</h1>
  <form action="../f5d4d82a72e4e49d77af8ca6993a462a_admin/update.php" method="post" href="../f5d4d82a72e4e49d77af8ca6993a462a_admin/lietke.php">
  <div class="form-group">
    <input type="hidden" class="form-control" placeholder="Name Phim" name="sid" value="<?php echo $followingdata["id"];?>">
    <label>Tên Phim</label>
    <input type="hoten" class="form-control" placeholder="Name Phim" name="namemovie" value="<?php echo $followingdata["namemovie"];?>">
  </div><br>
  <div class="form-group">
    <label>Url Movie</label>
    <input type="masv" class="form-control" placeholder="Url Movie" name="urlmovie" value="<?php echo $followingdata["urlmovie"];?>">
  </div><br>
    <div class="form-group">
    <label>Ảnh Poster Dọc</label>
    <input type="posterdoc" class="form-control" placeholder="Ảnh Porter Dọc" name="posterdoc" value="<?php echo $followingdata["posterdoc"];?>">
  </div><br>
    <div class="form-group">
    <label>Ảnh Poster Ngang</label>
    <input type="lop" class="form-control" placeholder="Ảnh Porter Ngang" name="posterngang" value="<?php echo $followingdata["posterngang"];?>">
  </div><br>
  <label>Chọn Chức Năng Phim:</label>
  <select name="functionmovie" class="custom-select mb-3">
    <option value="<?php echo $followingdata["functionmovie"];?>"><?php echo $followingdata["functionmovie"];?></option>
      <option value="None">None</option>
      <option value="Banner">Banner</option>
      <option value="Thịnh Hành">Thịnh Hành</option>
     <option value="Hôm Nay Xem Gì">Hôm Nay Xem Gì</option>
     <option value="Hoạt Hình">Hoạt Hình </option>
    </select> <br> <br>
      <label>Chọn Kiểu Phim </label>
  <select name="typeofmovie" class="custom-select mb-3">
    <option value="<?php echo $followingdata["typeofmovie"];?>"><?php echo $followingdata["typeofmovie"];?></option>
      <option value="Phim Truyện">Phim Truyện</option>
      <option value="Hoạt Hình">Hoạt Hình</option>
    </select> <br> <br>
    
    <div class="form-group">
    <label>Thể Loại Phim</label>
      <select name="categorymovie" class="custom-select mb-3">
      <option value="<?php echo $followingdata["categorymovie"];?>"><?php echo $followingdata["categorymovie"];?></option>
      <option value="None">None</option>
      <?php

require_once "condb.php";
$lietke_sql_categorymovie= "SELECT * FROM `categorymovie` ORDER BY `categorymovie`.`id` DESC";
$datadbcategorymovie = mysqli_query($conn, $lietke_sql_categorymovie);

while ($rowcategorymovie= mysqli_fetch_assoc($datadbcategorymovie)){
  ?>
      <option value="<?php echo $rowcategorymovie['categorymovie']?>"><?php echo $rowcategorymovie['categorymovie']?></option>
     
      
 <?php
    }
?>

    </select>
    <a class="btn btn-primary" href="../f5d4d82a72e4e49d77af8ca6993a462a_admin/lietkecategorymovie.php"> Thêm Thể Loại Khác</a>
  </div><br>
       <div class="form-group">
    <label> Up Bên Ngoài Người Dùng Xem</label>
  <select name="upbenngoai" class="custom-select mb-3">
    <option value="<?php echo $followingdata["upbenngoai"];?>"><?php echo $followingdata["upbenngoai"];?></option>
      <option value="YES">YES</option>
      <option value="NO">NO</option>

    </select>
  </div><br>
  
    <div class="form-group">
    <label>View Phim</label>
    <input type="lop" class="form-control" placeholder="View Phim" name="viewmovie" value="<?php echo $followingdata["viewmovie"];?>">
  </div><br>
 
    <div class="form-group">
    <label>Mô Tả Phim</label>
    <input type="lop" class="form-control" placeholder="Mô Tả Phim" name="describemovie" value="<?php echo $followingdata["describemovie"];?>">
  </div><br>
  
  <button type="submit" class="btn btn-primary">Cập Nhật Thông Tin</button>
  </form>
          
</div>
</body>
</html>