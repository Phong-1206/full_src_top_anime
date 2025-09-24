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
<div class="container">

  <table class="table table-bordered">
      <input class="form-control" id="myInput" type="text" placeholder="Search..">
  <br>
    <thead>
      <tr>

        <th>Id</th>
        <th>Thể Loại</th>
        <th ><a class="btn btn-success" data-toggle="modal" data-target="#myModal">Thêm</a> </th>
        
<!-- The Modal -->
<div class="modal" id="myModal">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Thêm Thể Loại Phim</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
        <div class="container">
  <form action="../f5d4d82a72e4e49d77af8ca6993a462a_admin/themcategorymovie.php" method="post" href="../f5d4d82a72e4e49d77af8ca6993a462a_admin/lietkecategorymovie.php">
  <div class="form-group">
    <label for="categorymovie">Thể Loại Phim</label>
    <input type="hoten" class="form-control" placeholder="Nhập Thể Loại Phim...." id="categorymovie" name="categorymovie">
  </div>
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
      </tr>
    </thead>
    <tbody id="myTable">
      <?php

///$lietke_sql ="SELECT * FORM sinhvien order by lop, hoten";
///$lietke_sql ="SELECT * FROM `sinhvien` ORDER BY `lop`, `hoten`";
//$lietke_sql ="SELECT * FROM `sinhvien` ORDER BY `id`";
require_once "condb.php";
$lietke_sql_categorymovie= "SELECT * FROM `categorymovie` ORDER BY `categorymovie`.`id` DESC";
$datadbcategorymovie = mysqli_query($conn, $lietke_sql_categorymovie);
//$page = 1 ;
//$start_from = ($page-1) * 4;
//$sql = "SELECT * FROM `sinhvien` ORDER BY `lop`, `hoten` ASC LIMIT $start_from,4";
$demlanlap = 1;
while ($rowcategorymovie= mysqli_fetch_assoc($datadbcategorymovie) ){
  
 /// echo $demlanlap;
  $demlanlap++;

  ?>
        <tr>
       <td><?php echo $rowcategorymovie['id']?></td>
       
      <td><?php echo $rowcategorymovie['categorymovie']?></td>
            
        <td>
        <!--  <a type="button" class="btn btn-warning" href="editcategorymovie.php?sid=<?php //echo $r['id']?>">Sửa</a> -->
        <a type="button" class="btn btn-danger" href="../f5d4d82a72e4e49d77af8ca6993a462a_admin/xoacategorymovie.php?sid=<?php echo $rowcategorymovie['id']?>" onclick="return confirm('Bạn có muốn xoá cái này không');" >Xoá </a></td>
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