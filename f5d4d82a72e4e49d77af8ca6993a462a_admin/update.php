<?php
session_start();
ob_start();
require_once "checkuser.php"
?>
<?php
$id = $_POST["sid"];
$namemovie = $_POST["namemovie"];
$urlmovie = $_POST["urlmovie"];
$posterdoc = $_POST["posterdoc"];
$posterngang = $_POST["posterngang"];
$functionmovie = $_POST["functionmovie"];
$typeofmovie = $_POST["typeofmovie"];
$categorymovie = $_POST["categorymovie"];
$upbenngoai =$_POST["upbenngoai"];
$viewmovie = $_POST["viewmovie"];
$describemovie = $_POST["describemovie"];
///Phân Tích Tên Phim Kiếm Tập Bao Nhiêu /////
$prefix = "Tập";
$index =strpos($namemovie, $prefix) +  strlen($prefix);
$result = substr($namemovie, $index);
//echo mb_substr($result, 0);
$geeks = mb_substr($result, 1);

if (is_int($index)){
$pieces = explode(" ", $geeks);
if(ctype_alnum($pieces[0])){
    // This is Alphanumeric
$episode = (int)$pieces[0];
   // echo $episode;
} else {
  $episode = 0;
 // echo $episode;
}
}
///////////////////////////////
require_once "condb.php";
$updatesql = "UPDATE allmovie SET namemovie='$namemovie', urlmovie='$urlmovie', posterdoc='$posterdoc', posterngang='$posterngang', functionmovie='$functionmovie', typeofmovie='$typeofmovie', categorymovie='$categorymovie', upbenngoai='$upbenngoai', viewmovie='$viewmovie', describemovie='$describemovie', episode = '$episode' WHERE id=$id";
///echo $updatesql ; exit;
if (mysqli_query($conn, $updatesql)) {
    echo "UPDATE Thành Công";
    echo '<script>window.location = "../f5d4d82a72e4e49d77af8ca6993a462a_admin/lietke.php";</script>';
} else {
    echo "Error";
}
?>