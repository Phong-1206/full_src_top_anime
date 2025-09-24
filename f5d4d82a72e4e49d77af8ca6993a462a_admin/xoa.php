<?php
session_start();
ob_start();
require_once "checkuser.php"
?>
<?php
$svid = $_GET['sid'];
require_once "condb.php";
$xoa_sql = "DELETE FROM `allmovie` WHERE id=$svid";


//mysqli_query($conn, $xoa_sql);
if (mysqli_query($conn, $xoa_sql)) {
  echo "Xoá Thành Công";
  echo' <a type="button" class="btn btn-warning" href="../f5d4d82a72e4e49d77af8ca6993a462a_admin/lietke.php">Liệt Kê</a>';
} else {
  echo "Error: " . mysqli_error($conn);
}
echo '<script>window.location = "../f5d4d82a72e4e49d77af8ca6993a462a_admin/lietke.php";</script>';
//header("Location: /lietke.php");
?>

