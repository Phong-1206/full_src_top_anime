<?php
session_start();
ob_start();
require_once "checkuser.php"
?>
<?php
$namemovie = $_POST["namemovie"];
$urlmovie = $_POST["urlmovie"];
$posterdoc = $_POST["posterdoc"];
$posterngang = $_POST["posterngang"];
$functionmovie = $_POST["functionmovie"];
$typeofmovie = $_POST["typeofmovie"];
$categorymovie = $_POST["categorymovie"];
$upbenngoai =$_POST["upbenngoai"];
$viewmovie = $_POST["viewmovie"];
$userup = $_POST["userup"];
date_default_timezone_set('Asia/Ho_Chi_Minh');
$dayup = date("d-m-Y h:i:s");
$describemovie = $_POST["describemovie"];
///Phân Tích Tên Phim Kiếm Tập Bao Nhiêu /////
$prefix = "Tập";
$index =strpos($namemovie, $prefix) +  strlen($prefix);
$result = substr($namemovie, $index);
//echo mb_substr($result, 0);
$geeks = mb_substr($result, 1);

//$pizza  = "piece1 piece2 piece3 piece4 piece5 piece6";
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
////////////////////////////////////
require_once "condb.php";
$themsql = "INSERT INTO allmovie (namemovie, urlmovie,posterdoc,posterngang,functionmovie,typeofmovie,categorymovie,upbenngoai,viewmovie,userup,dayup,describemovie,episode) VALUES (N'$namemovie',N'$urlmovie',N'$posterdoc',N'$posterngang', N'$functionmovie',N'$typeofmovie',N'$categorymovie',N'$upbenngoai',N'$viewmovie',N'$userup',N'$dayup',N'$describemovie',N'$episode')";
//echo $themsql; exit;
if (mysqli_query($conn, $themsql)) {
    //echo "Thêm Thành Công";
    echo '<script>window.location = "../f5d4d82a72e4e49d77af8ca6993a462a_admin/lietke.php";</script>';
} else {
    echo "Error";
}
?>