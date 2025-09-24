<?php
session_start();
ob_start();
require_once "checkuser.php"
?>
<?php
$svid = $_GET['sid'];
require_once "condb.php";
$xoa_sql = "DELETE FROM `categorymovie` WHERE id=$svid";
//echo($xoa_sql);

//mysqli_query($conn, $xoa_sql);
if (mysqli_query($conn, $xoa_sql)) {
  echo "Xoá Thành Công";
  echo '<script>window.location = "../f5d4d82a72e4e49d77af8ca6993a462a_admin/lietkecategorymovie.php";</script>';
 // echo' <a type="button" class="btn btn-warning" href="f5d4d82a72e4e49d77af8ca6993a462a_admin/lietkecategorymovie.php">Liệt Kê</a>';
} else {
  echo "Error: " . mysqli_error($conn);
}

//header("Location: /lietke.php");
?>

