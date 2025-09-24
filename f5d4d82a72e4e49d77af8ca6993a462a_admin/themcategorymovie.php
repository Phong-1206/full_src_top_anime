
<?php
$categorymovie = $_POST["categorymovie"];

require_once "condb.php";
$themsql = "INSERT INTO categorymovie (categorymovie) VALUES (N'$categorymovie')";

if (mysqli_query($conn, $themsql)) {
    //echo "Thêm Thành Công";
    echo '<script>window.location = "../f5d4d82a72e4e49d77af8ca6993a462a_admin/lietkecategorymovie.php";</script>';
} else {
    echo "Error";
}
?>