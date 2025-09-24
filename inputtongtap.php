<?php
require_once "condb.php";
$inputtongtap =$_POST["inputtongtap"];
$inputcategorymovie =$_POST["inputcategorymovie"];
if ($inputtongtap==0 or $inputtongtap=="0"){
  echo"<script>alert('Vui Lòng Nhập Số Khác Ngoài Số 0 ');Không</script>";
  echo"<script>window.location = 'index.php';</script>";
}else{
$lietke_sql = "SELECT * FROM `allmovie` WHERE categorymovie='$inputcategorymovie' AND episode='$inputtongtap'";
$datadb = mysqli_query($conn, $lietke_sql);
$idvideo = mysqli_fetch_assoc($datadb);

//echo "Đã Tìm Thấy Id Video: ".$idvideo["id"];
$outvideo = $idvideo['id'];
echo "<script>window.location = 'movie.php?id=$outvideo';</script>";
}
?>