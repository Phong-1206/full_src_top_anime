<?php
require_once "condb.php";
function movie($movieid,$conn){
  $videomovie = "SELECT * FROM `allmovie` WHERE id= '$movieid'";
$datadb = mysqli_query($conn, $videomovie);
$kq = mysqli_fetch_assoc($datadb);
if ($kq['id']!=""){
  return $kq;
}else{
  echo "<script>window.location = 'index.php';</script>";
}

}
?>