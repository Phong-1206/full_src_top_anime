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
  <style>
.short-text{
  width: 10em; /* the element needs a fixed width (in px, em, %, etc) */
  overflow: hidden; /* make sure it hides the content that overflows */
  white-space: nowrap; /* don't break the line */
  text-overflow: ellipsis; /* give the beautiful '...' effect */
}
</style>
</head>
<body>
  
<div class="container">

  <table class="table table-bordered">
      <input class="form-control" id="myInput" type="text" placeholder="Search..">
  <br>
  <?php
if ($_SESSION["user"]!=""){
echo "Đây là tài khoản: ".$_SESSION["user"];
echo '<br><br><br><a type="button" class="btn btn-danger" href="../f5d4d82a72e4e49d77af8ca6993a462a_admin/logout.php" onclick="return confirm("Bạn có muốn đăng xuất tài khoản này");" >Đăng Xuất </a>';
}
?>

    <thead>
      <tr>

        <th>Id</th>
        <th>Tên Phim</th>
        <th>Url Movie</th>
        <th>Ảnh Poster Dọc</th>
        <th>Ảnh Poster Ngang</th>
        <th>Chọn Chức Năng Phim</th>
        <th>Chọn Kiểu Phim</th>
        <th>Thể Loại Phim</th>
        <th>Up Bên Ngoài</th>
        <th>View Phim</th>
        <th>User Up</th>
        <th>Ngày Up</th>
        <th>Mô Tả Phim</th>
        <th ><a class="btn btn-success" data-toggle="modal" data-target="#myModal">Thêm</a> </th>
      </tr>
    </thead>
<div class="modal" style="background-color: #fff;"id="myModal">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Thêm Video Top Anime</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
        <div class="container">
  <form action="../f5d4d82a72e4e49d77af8ca6993a462a_admin/them.php" method="post" href="../f5d4d82a72e4e49d77af8ca6993a462a_admin/lietke.php">
 <div class="form-group">
    <label>Tên Phim</label>
    <input type="hoten" class="form-control" placeholder="Name Phim" name="namemovie">
  </div><br>
  <div class="form-group">
    <label>Url Movie</label>
    <input type="masv" class="form-control" placeholder="Url Movie" name="urlmovie">
  </div><br>
    <div class="form-group">
    <label>Ảnh Poster Dọc</label>
    <input type="posterdoc" class="form-control" placeholder="Ảnh Porter Dọc" name="posterdoc">
  </div><br>
    <div class="form-group">
    <label>Ảnh Poster Ngang</label>
    <input type="lop" class="form-control" placeholder="Ảnh Porter Ngang" name="posterngang">
  </div><br>
  <label>Chọn Chức Năng Phim</label>
  <select name="functionmovie" class="custom-select mb-3">
      <option value="None">None</option>
      <option value="Banner">Banner</option>
      <option value="Thịnh Hành">Thịnh Hành</option>
     <option value="Hôm Nay Xem Gì">Hôm Nay Xem Gì</option>
     <option value="Hoạt Hình">Hoạt Hình </option>
    </select> <br> <br>
      <label>Chọn Kiểu Phim</label>
  <select name="typeofmovie" class="custom-select mb-3">
      <option value="Phim Truyện">Phim Truyện</option>
      <option value="Hoạt Hình">Hoạt Hình</option>
    </select> <br> <br>
    
    <div class="form-group">
    <label>Thể Loại Phim</label>
      <select name="categorymovie" class="custom-select mb-3">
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
    <label> Up Bên Ngoài Người Dùng Xem </label>
  <select name="upbenngoai" class="custom-select mb-3">
      <option value="YES">YES</option>
      <option value="NO">NO</option>

    </select>
  </div><br>
  
    <div class="form-group">
    <label>View Phim</label>
    <input type="lop" class="form-control" placeholder="View Phim" name="viewmovie" value="1">
  </div><br>
  
     <div class="form-group">
    <input type="hidden" class="form-control" name="userup" value="<?php
    echo $_SESSION['user'];
    ?>">
 <!--   <input type="hidden" class="form-control" name="ngayup" value="<script src='day.js'></script>">-->
  </div><br>

    <div class="form-group">
    <label>Mô Tả Phim</label>
    <input type="lop" class="form-control" placeholder="Mô Tả Phim" name="describemovie">
  </div><br>
  <button type="submit" class="btn btn-primary"><a>Submit</a>
</button>
</form>
          
</div>
      </div>

      <!-- Modal footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
      </div>

    </div>
</div>

</div>
    <tbody id="myTable">
      <?php
require_once "condb.php";

///$lietke_sql ="SELECT * FROM `allmovie` ORDER BY `id`";
//$lietke_sql = "SELECT * FROM `sinhvien` ORDER BY `sinhvien`.`id` DESC";
$lietke_sql = "SELECT * FROM `allmovie` ORDER BY `allmovie`.`id` DESC";
$datadb = mysqli_query($conn, $lietke_sql);
while ($r = mysqli_fetch_assoc($datadb)){
  ?>
        <tr>
        <td><?php echo $r['id']?></td>
        <td><?php echo $r['namemovie']?></td>
        <td>
          <video width="300" height="200" controls>
  <source src="<?php echo $r['urlmovie']?>" type="video/mp4">
</video></td>

         <td><img style="width: 300px; height: 200px;" src="<?php echo $r['posterngang']?>" 
         /></td>
         <td><img style="width: 200px; height: 300px;" src="<?php echo $r['posterdoc']?>" 
         /></td>
        <td><?php echo $r['functionmovie']?></td>
        <td><?php echo $r['typeofmovie']?></td>
        <td><?php echo $r['categorymovie']?></td>
        <td><?php echo $r['upbenngoai']?></td>
        <td><?php echo $r['viewmovie']?></td>
        <td><?php echo $r['userup']?></td>
        <td><?php echo $r['dayup']?></td>
        <td> <div class="short-text"><?php echo $r['describemovie']?></div>
        
          </td>
        <td>
          <a type="button" class="btn btn-warning" href="../f5d4d82a72e4e49d77af8ca6993a462a_admin/edit.php?sid=<?php echo $r['id']?>">Sửa</a> 
        <a type="button" class="btn btn-danger" href="../f5d4d82a72e4e49d77af8ca6993a462a_admin/xoa.php?sid=<?php echo $r['id']?>" onclick="return confirm('Bạn có muốn xoá cái này không');" >Xoá </a></td>
      </tr>
 <?php
    }
?>

      </tbody>
  </table>
</div>
<script>
$(document).ready(function(){
  $("#myInput").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#myTable tr").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
});
</script>
</body>
</html>