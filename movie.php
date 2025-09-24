<?php
session_start();
ob_start();
?>
<html lang="vi">
 <head>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css" integrity="sha512-SzlrxWUlpfuzQ+pcUCosxcglQRNAq/DZjVsC0lE40xsADsfeQoEypE+enwcOiGjk/bSuGGKHEyjSoQ1zVisanQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
   <script>
 // function to set a given theme/color-scheme
        function setTheme(themeName) {
            localStorage.setItem('theme', themeName);
            document.documentElement.className = themeName;
        }

        // function to toggle between light and dark theme
        function toggleTheme() {
            if (localStorage.getItem('theme') === 'theme-dark') {
                setTheme('theme-light');
            } else {
                setTheme('theme-dark');
            }
        }

        // Immediately invoked function to set the theme on initial load
        (function () {
            if (localStorage.getItem('theme') === 'theme-dark') {
                setTheme('theme-dark');
                document.getElementById('slider').checked = false;
            } else {
                setTheme('theme-light');
              document.getElementById('slider').checked = true;
            }
        })();
</script>
<!--  <style type="text/css" id="alertifyCSS">.alertify-logs>*{padding:12px 24px;color:#fff;box-shadow:0 2px 5px 0 rgba(0,0,0,.2);border-radius:1px}.alertify-logs>*,.alertify-logs>.default{background:rgba(0,0,0,.8)}.alertify-logs>.error{background:rgba(244,67,54,.8)}.alertify-logs>.success{background:rgba(76,175,80,.9)}.alertify{position:fixed;background-color:rgba(0,0,0,.3);left:0;right:0;top:0;bottom:0;width:100%;height:100%;z-index:1}.alertify.hide{opacity:0;pointer-events:none}.alertify,.alertify.show{box-sizing:border-box;transition:all .33s cubic-bezier(.25,.8,.25,1)}.alertify,.alertify *{box-sizing:border-box}.alertify .dialog{padding:12px}.alertify .alert,.alertify .dialog{width:100%;margin:0 auto;position:relative;top:50%;transform:translateY(-50%)}.alertify .alert>*,.alertify .dialog>*{width:400px;max-width:95%;margin:0 auto;text-align:center;padding:12px;background:#fff;box-shadow:0 2px 4px -1px rgba(0,0,0,.14),0 4px 5px 0 rgba(0,0,0,.098),0 1px 10px 0 rgba(0,0,0,.084)}.alertify .alert .msg,.alertify .dialog .msg{padding:12px;margin-bottom:12px;margin:0;text-align:left}.alertify .alert input:not(.form-control),.alertify .dialog input:not(.form-control){margin-bottom:15px;width:100%;font-size:100%;padding:12px}.alertify .alert input:not(.form-control):focus,.alertify .dialog input:not(.form-control):focus{outline-offset:-2px}.alertify .alert nav,.alertify .dialog nav{text-align:right}.alertify .alert nav button:not(.btn):not(.pure-button):not(.md-button):not(.mdl-button),.alertify .dialog nav button:not(.btn):not(.pure-button):not(.md-button):not(.mdl-button){background:transparent;box-sizing:border-box;color:rgba(0,0,0,.87);position:relative;outline:0;border:0;display:inline-block;-ms-flex-align:center;-ms-grid-row-align:center;align-items:center;padding:0 6px;margin:6px 8px;line-height:36px;min-height:36px;white-space:nowrap;min-width:88px;text-align:center;text-transform:uppercase;font-size:14px;text-decoration:none;cursor:pointer;border:1px solid transparent;border-radius:2px}.alertify .alert nav button:not(.btn):not(.pure-button):not(.md-button):not(.mdl-button):active,.alertify .alert nav button:not(.btn):not(.pure-button):not(.md-button):not(.mdl-button):hover,.alertify .dialog nav button:not(.btn):not(.pure-button):not(.md-button):not(.mdl-button):active,.alertify .dialog nav button:not(.btn):not(.pure-button):not(.md-button):not(.mdl-button):hover{background-color:rgba(0,0,0,.05)}.alertify .alert nav button:not(.btn):not(.pure-button):not(.md-button):not(.mdl-button):focus,.alertify .dialog nav button:not(.btn):not(.pure-button):not(.md-button):not(.mdl-button):focus{border:1px solid rgba(0,0,0,.1)}.alertify .alert nav button.btn,.alertify .dialog nav button.btn{margin:6px 4px}.alertify-logs{position:fixed;z-index:1}.alertify-logs.bottom,.alertify-logs:not(.top){bottom:16px}.alertify-logs.left,.alertify-logs:not(.right){left:16px}.alertify-logs.left>*,.alertify-logs:not(.right)>*{float:left;transform:translateZ(0);height:auto}.alertify-logs.left>.show,.alertify-logs:not(.right)>.show{left:0}.alertify-logs.left>*,.alertify-logs.left>.hide,.alertify-logs:not(.right)>*,.alertify-logs:not(.right)>.hide{left:-110%}.alertify-logs.right{right:16px}.alertify-logs.right>*{float:right;transform:translateZ(0)}.alertify-logs.right>.show{right:0;opacity:1}.alertify-logs.right>*,.alertify-logs.right>.hide{right:-110%;opacity:0}.alertify-logs.top{top:0}.alertify-logs>*{box-sizing:border-box;transition:all .4s cubic-bezier(.25,.8,.25,1);position:relative;clear:both;backface-visibility:hidden;perspective:1000;max-height:0;margin:0;padding:0;overflow:hidden;opacity:0;pointer-events:none}.alertify-logs>.show{margin-top:12px;opacity:1;max-height:1000px;padding:12px;pointer-events:auto}
 
  </style> -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">
      <style>
.slidecontainer {
  width: 100%;
}

.slider {
  -webkit-appearance: none;
  width: 100%;
  height: 15px;
  border-radius: 5px;
  background: #d3d3d3;
  outline: none;
  opacity: 0.7;
  -webkit-transition: .2s;
  transition: opacity .2s;
}

.slider:hover {
  opacity: 1;
}

.slider::-webkit-slider-thumb {
  -webkit-appearance: none;
  appearance: none;
  width: 25px;
  height: 25px;
  border-radius: 50%;
  background: #eb3b17;
  cursor: pointer;
}

.slider::-moz-range-thumb {
  width: 25px;
  height: 25px;
  border-radius: 50%;
  background: #eb3b17;
  cursor: pointer;
}
.buttonslide {
  background: #eb3b17; 
  border: none;
  color: white;
/*  padding: 20px 500px;*/
width: 100%;
  height: 50px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 16px;
  margin: 4px 2px;
  cursor: pointer;
  position: relative;
  padding: 8px 16px;
  border: none;
  outline: none;
  border-radius: 27px;
  cursor: pointer;
}
.buttonslide:active {
  background: #eb3b17;
}
.btnshare {
  background: #eb3b17; /* Green */
  border: none;
  color: white;
/*  padding: 20px 500px;*/
  width: 100px;
  height: 25px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 16px;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 27px;
  
}


.button__text {
  font: bold 20px "Quicksand", san-serif;
  color: #ffffff;
  transition: all 0.2s;
}

.button--loading .button__text {
  visibility: hidden;
  opacity: 0;
}

.button--loading::after {
  content: "";
  position: absolute;
  width: 16px;
  height: 16px;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  margin: auto;
  border: 4px solid transparent;
  border-top-color: #ffffff;
  border-radius: 50%;
  animation: button-loading-spinner 1s ease infinite;
}

@keyframes button-loading-spinner {
  from {
    transform: rotate(0turn);
  }

  to {
    transform: rotate(1turn);
  }
}
textarea{
         opacity: 0;
  position: absolute;
  z-index: -9999;
  pointer-events: none;
    }
</style>
  <!--<title>Top Anime Online</title> -->
  <meta charset="utf-8"> 
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1"> 
  <meta itemprop="image" content="https://res.cloudinary.com/dgljegdch/image/upload/v1671544622/20221220205620_zgpvqs.png">   
  <meta property="og:image" content="https://res.cloudinary.com/dgljegdch/image/upload/v1671544622/20221220205620_zgpvqs.png"> 
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1"> 
  <meta http-equiv="cache-control" content="max-age=0"> 
  <meta http-equiv="cache-control" content="no-cache"> 
  <meta name="robots" content="index, follow"> 
  <meta name="language" content="Vietnamese, English"> 
  <meta name="theme-color" content="#d80f16"> 
 
  <link rel="shortcut icon" href="https://res.cloudinary.com/dgljegdch/image/upload/v1671544622/20221220205620_zgpvqs.png" type="https://res.cloudinary.com/dgljegdch/image/upload/v1671544622/20221220205620_zgpvqs.png"> 
    <meta itemprop="name" content="Top Anime Online"> 
  <!-- Facebook Metadata /--> 

  <!-- Google webmaster tools verification --> 

  <!-- Bing verification --> 

 <link rel="stylesheet" href="https://vuighe.net/css/simple/film.css?id=c69865ce2e8d3decf5ea"> 
   <link rel="stylesheet" href="https://phong-1206.github.io/cssanime/index.css">
   <link rel="stylesheet" href="https://phong-1206.github.io/cssanime/index2.css">
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
  <script src="movie.js"></script>
<!--  <link rel="stylesheet" href="https://phong-1206.github.io/cssanime/index.css">
 <link rel="stylesheet" href="https://phong-1206.github.io/cssanime/index2.css">-->
 </head> 
 <?php 
//session_start();
//ob_start();
$idget =$_GET["id"];
if ($idget=="" or $idget==" "){
  echo "<script>window.location = 'index.php';</script>";
}

require_once "condb.php";
$movieid =$_GET["id"];
require_once "datavideo.php";
$kq = movie($movieid,$conn);
$kqtitle = $kq["namemovie"];
echo "<script>document.title = 'Xem $kqtitle Cùng Với Top Anime' </script>";
?>
 <body> 

    <header> 
    <nav class="navbar"> 
    <div class="navbar-container"> 
     <div class="navbar-header"> 
      <div class="navbar-brand tet"> 
       <a class="logo" href="index.php"> <img src="https://res.cloudinary.com/dgljegdch/image/upload/v1670682904/IMG_20221210_213417_ijgvb8.png" alt="TOP ANIME"> </a> 
      </div> 
   <!-- <div class="navbar-menu-toggle" id="navbar-toggle"> 
       <i class="icon-menu"></i> 
      </div> -->
    <div class="navbar-header-user"> 
<!--<div class="user-theme hidden-320" id="user-theme"> 
        <i class="icon-sunny"></i> 
       </div> -->
              <div class="user-tos" id="user-tos" style="width: 72px"> 
            
       <label id="switch" class="switch" style="top: 13px">
            <input type="checkbox" onchange="toggleTheme()" id="slider">
        <span class="slider round"></span>
        </label>
</div> 

       <div class="user-tos" id="user-tos">
         <a onclick="window.location ='search.php';"> 
<svg xmlns="http://www.w3.org/2000/svg" viewBox="-180 -180 912 912" class="icon-information"><!--! Font Awesome Pro 6.2.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2022 Fonticons, Inc. --><path d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352c79.5 0 144-64.5 144-144s-64.5-144-144-144S64 128.5 64 208s64.5 144 144 144z"/></svg></a>
       </div>


  <!-- <div class="user-tos" id="user-tos"> <a 
   onclick="phimtruyen()"/>
<svg xmlns="http://www.w3.org/2000/svg" viewBox="-160 -170 810 810"><path d="M0 96C0 60.7 28.7 32 64 32H448c35.3 0 64 28.7 64 64V416c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V96zM48 368v32c0 8.8 7.2 16 16 16H96c8.8 0 16-7.2 16-16V368c0-8.8-7.2-16-16-16H64c-8.8 0-16 7.2-16 16zm368-16c-8.8 0-16 7.2-16 16v32c0 8.8 7.2 16 16 16h32c8.8 0 16-7.2 16-16V368c0-8.8-7.2-16-16-16H416zM48 240v32c0 8.8 7.2 16 16 16H96c8.8 0 16-7.2 16-16V240c0-8.8-7.2-16-16-16H64c-8.8 0-16 7.2-16 16zm368-16c-8.8 0-16 7.2-16 16v32c0 8.8 7.2 16 16 16h32c8.8 0 16-7.2 16-16V240c0-8.8-7.2-16-16-16H416zM48 112v32c0 8.8 7.2 16 16 16H96c8.8 0 16-7.2 16-16V112c0-8.8-7.2-16-16-16H64c-8.8 0-16 7.2-16 16zM416 96c-8.8 0-16 7.2-16 16v32c0 8.8 7.2 16 16 16h32c8.8 0 16-7.2 16-16V112c0-8.8-7.2-16-16-16H416zM160 128v64c0 17.7 14.3 32 32 32H320c17.7 0 32-14.3 32-32V128c0-17.7-14.3-32-32-32H192c-17.7 0-32 14.3-32 32zm32 160c-17.7 0-32 14.3-32 32v64c0 17.7 14.3 32 32 32H320c17.7 0 32-14.3 32-32V320c0-17.7-14.3-32-32-32H192z"/></svg>
   </div>-->

       
      </div> 
     </div> 
<script>

</script>
     <div class="navbar-right" id="navbar-right"> 
      </div> 
      <div class="navbar-user-body tab-login" style="max-height: 583px; overflow: auto;"> 

      </div> 
      <div class="loading hidden"></div> 
      <div class="navbar-close"> 
       <i class="icon-close"></i> 
      </div> 
     </div> 
   </nav> 
  </header> 
  
       <style>

/* Slideshow container */
.navbar-header-user{
  margin: -3px;
}
.slidecontainer {
  width: 100%;
}

.slider {
  -webkit-appearance: none;
  width: 100%;
  height: 15px;
  border-radius: 5px;
  background: #d3d3d3;
  outline: none;
  opacity: 0.7;
  -webkit-transition: .2s;
  transition: opacity .2s;
}

.slider:hover {
  opacity: 1;
}

.slider::-webkit-slider-thumb {
  -webkit-appearance: none;
  appearance: none;
  width: 25px;
  height: 25px;
  border-radius: 50%;
  background: #FF0000;
  cursor: pointer;
}

.slider::-moz-range-thumb {
  width: 25px;
  height: 25px;
  border-radius: 50%;
  background: #FF1616;
  cursor: pointer;
}
.buttonslide {
  background: #FF1616; 
  border: none;
  color: white;
/*  padding: 20px 500px;*/
width: 100%;
  height: 50px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 16px;
  margin: 4px 2px;
  cursor: pointer;
  position: relative;
  padding: 8px 16px;
  border: none;
  outline: none;
  border-radius: 27px;
  cursor: pointer;
}
.buttonslide:active {
  background: #FF1616;
}
.btnshare {
  background: #eb3b17; /* Green */
  border: none;
  color: white;
/*  padding: 20px 500px;*/
  width: 100px;
  height: 25px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 16px;
  margin: 4px 2px;
  cursor: pointer;
  border-radius: 27px;
  
}


.button__text {
  font: bold 20px "Quicksand", san-serif;
  color: #ffffff;
  transition: all 0.2s;
}

.button--loading .button__text {
  visibility: hidden;
  opacity: 0;
}

.button--loading::after {
  content: "";
  position: absolute;
  width: 16px;
  height: 16px;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  margin: auto;
  border: 4px solid transparent;
  border-top-color: #ffffff;
  border-radius: 50%;
  animation: button-loading-spinner 1s ease infinite;
}

@keyframes button-loading-spinner {
  from {
    transform: rotate(0turn);
  }

  to {
    transform: rotate(1turn);
  }
}

.switch {
  position: relative;
  display: inline-block;
  width: 54px;
  height: 30px;
}

/* Hide default HTML checkbox */
.switch input {
  opacity: 0;
  width: 0;
  height: 0;
}

/* The slider */
.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ccc;
  -webkit-transition: 0.4s;
  transition: 0.4s;
}

.slider:before {
  position: absolute;
  content: "";
  height: 25px;
  width: 25px;
  left: 0px;
  bottom: 10px;
  top: 0;
  bottom: 0;
  margin: auto 0;
  -webkit-transition: 0.4s;
  transition: 0.4s;
  box-shadow: 0 0px 15px #2020203d;
  background: white url('https://i.ibb.co/FxzBYR9/night.png');
  background-repeat: no-repeat;
  background-position: center;
}

input:checked + .slider {
  background-color: #2196f3;
}

input:focus + .slider {
  box-shadow: 0 0 1px #2196f3;
}

input:checked + .slider:before {
  -webkit-transform: translateX(35px);
  -ms-transform: translateX(35px);
  transform: translateX(35px);
  background: white url('https://i.ibb.co/7JfqXxB/sunny.png');
  background-repeat: no-repeat;
  background-position: center;
}

/* Rounded sliders */
.slider.round {
  border-radius: 60px;
}

.slider.round:before {
  border-radius: 50%;
}
.theme-light {
  --color-primary: #0060df;
  --color-secondary: #fcfcf9;
  --color-accent: #888;
  --font-color: #000000;
  --color-chu: #000000;
  --color-input: #293140;
  --color-chuinput: #fff;
}
.theme-dark {
  --color-primary: #17ed90;
  --color-secondary: #293140;
  --color-chu: #ffffff;
  --color-accent: #888;
  --font-color: #ffffff;
  --color-input: #fff;
  --color-chuinput: #000;
}
.episode-item-title {
  color: var(--font-color);
}
body {
  background: var(--color-secondary);
  color: var(--font-color);
  flex-direction: column;
  justify-content: center;
  align-items: center;
}
.episode-item-views{
  color: var(--color-accent);
}

.film-info{
  background-color: var(--color-secondary);
}
.buttoninputcategorymovie{
  background-color: var(--color-secondary);
  border: none;
}
.buttoninputcategorymovie i{
  color: var(--font-color);
}
.inputsearch{
  color: var(--color-chuinput);
}
input[type=text]{
  background-color: var(--color-secondary);
}


 

</style>
  <div class="player-container"> 
   <div class="masthead banner-masthead"> 
   </div> 
   <div class="player-container-bg"></div> 
   <div class="player-wrapper"> 
    <div class="player-main"> 
    
    <div class="player player-waiting">
   <!-- <iframe class="player-video" id="myVideo"
    src="https://res.cloudinary.com/dgljegdch/video/upload/v1665913692/L%C3%A0m_nhi%E1%BB%85u_s%C3%B3ng_wifi_b%E1%BA%B1ng_module_esp8266_A_-_Z__jammer_wifi_ccjugv.mp4" allowTransparency="true" frameborder="0" controls controlsList="nodownload"></iframe> -->
        <?php
require_once "condb.php";
$movieid =$_GET["id"];
require_once "datavideo.php";
$kq = movie($movieid,$conn);
//$videomovie = "SELECT * FROM `allmovie` WHERE id= '$movieid'";
//$datadb = mysqli_query($conn, $videomovie);
//$kq = mysqli_fetch_assoc($datadb);

  ?>
        <video class="player-video" controls  controlsList="nodownload"
     playsinline muted loop oncontextmenu="return false;" src="<?php echo $kq["urlmovie"]?>" poster="<?php echo $kq["posterngang"]?>" alt="<?php echo $kq["namemovie"];?>">
  <source type="video/mp4">
  <source type="video/ogg">
</video>
   </div>

     <div class="player-meta"> 
      <h1 class="film-info-title text-[16px] s768:text-[18px] s1024:text-[20px] uppercase"><?php echo $kq["namemovie"];?></h1> 
       <textarea id="textarea"></textarea>
      <div class="film-info-views">
       <span id="viewmovie"><?php
$viewkq = $kq["viewmovie"];
require_once "convertview.php";
$convertview = count_format($viewkq);
echo $convertview;
 ?> lượt xem</span>  
       <br/>
       <h3>Lưu Ý:<br> + Vui lòng chờ 3-5s để lấy video từ máy chủ.<br>+ Mở chế độ xoay màn hình để mở full video khi xem.</h3>      <style>
 .divcenter{
  margin: auto;
  text-align: center;
  padding: 10px;
}
</style>

       <div class="divcenter">
<iframe data-aa='2138905' src='//ad.a-ads.com/2138905?size=468x60' style='width:auto; height:60px; border:0px; padding:0; overflow:hidden; background-color: transparent;'></iframe>
       </div>
      </div> 
    <!--  <div class="film-info-action"> 
      </div> -->
     </div> 
    </div> 
  
    <div class="player-sidebar"> 
     <div class="player-sidebar-header"> 
     <div onclick="episode_list()" id="episode_list"  class="tab-item tab-episode activated" >
       DANH SÁCH TẬP
      </div> 
      <div onclick="video_description()" class="tab-episode" id="video_description">
       <span>MÔ TẢ VIDEO</span>
   <!--    <i class="icon icon-iicon-information-->
      </div> 
     </div> 
               <?php
//require_once "condb.php";
//require_once "convertview.php";
//$categorymovie = $kq["categorymovie"];
function episode($conn,$dataepisode,$categorymovie){
require_once "condb.php";
//$categorymovie = $kq["categorymovie"];
$lietke_sql = "SELECT * FROM `allmovie` WHERE categorymovie='$categorymovie' ORDER BY `allmovie`.`episode` DESC LIMIT 1";
$datadb = mysqli_query($conn, $lietke_sql);
$episode = mysqli_fetch_assoc($datadb);
$kqeqisode = $episode[$dataepisode];
return $kqeqisode;
}
function minepisode($conn,$dataepisode,$categorymovie){
require_once "condb.php";
//$categorymovie = $kq["categorymovie"];
$lietke_sql = "SELECT * FROM `allmovie` WHERE categorymovie='$categorymovie' ORDER BY `allmovie`.`episode` ASC LIMIT 1";
$datadb = mysqli_query($conn, $lietke_sql);
$episode = mysqli_fetch_assoc($datadb);
$kqeqisode = $episode[$dataepisode];
return $kqeqisode;
}
  ?>
  <?php
require_once "condb.php";
$categorymovie = $kq["categorymovie"];
if ($categorymovie== "None"){
  
}else{
 ?>

      <div id="chungtheloai">
     <div class="player-sidebar-header"> 

 Tổng tập: <?php
require_once "condb.php";
$categorymovie = $kq["categorymovie"];
if ($categorymovie== "None"){
  echo 0;
}else{
echo episode($conn,"episode",$categorymovie);
}
?>
     
       <div class="episode-select relative h-5 flex gap-1 items-center ml-auto">
         <form action="inputtongtap.php" method="post" >
           <input type="hidden"  name="inputcategorymovie" value="<?php
echo $kq["categorymovie"];
 ?>"> </input>
       Tập <input class="inputcategorymovie2" type="number" style="color: #000;" name="inputtongtap" min="<?php
require_once "condb.php";
echo minepisode($conn,"episode",$kq["categorymovie"]); ?>" max="<?php
require_once "condb.php";
echo episode($conn,"episode",$kq["categorymovie"]); ?>" value= "<?php

$episodekq = $kq["episode"];
require_once "convertview.php";
$convertview = count_format($episodekq);
echo $convertview;
 ?>"name="current-episode">
<button type="submit" class="buttoninputcategorymovie"><i style="font-size:18px; margin: auto; padding: 3px;" class="fa">&#xf101</i></button>
</form>
    </div>
     </div>

      <div class="video-list hidden"></div> 
<!--</div>-->

  </div>
 <?php

}
?>
   <div class="film-content"> 
    <div class="film-info"> 
  <div id="fanpagemovie" >
      <?php
require_once "condb.php";

$categorymovie = $kq["categorymovie"];
$lietke_sql = "SELECT * FROM `allmovie` WHERE categorymovie='$categorymovie' ORDER BY `allmovie`.`id` DESC";
$datadb = mysqli_query($conn, $lietke_sql);
$solanlap = 1;
$r = mysqli_fetch_assoc($datadb);
if ($r["categorymovie"] =="None" ){
 
}else{
while ($r = mysqli_fetch_assoc($datadb)){
  ?>
  <div class="episode-item episode-125046">
    <a  href='movie.php?id=<?php echo $r["id"]; ?>'>
      <div class="episode-item-thumbnail">
        <img src="<?php echo $r["posterngang"]; ?>" alt="<?php echo $r["namemovie"];?>">
        </div>
      <div class="episode-item-meta">
        <div class="episode-item-title">
          <?php echo $r["namemovie"]; ?>
        </div>
        <div class="episode-item-views">
          <?php echo $r["viewmovie"]; ?>
        </div>
        </div>
        </a>
      </div>
    <?php } }?>

    </div> 

           <div class="film-info-genre">
        <p id="motamovie">
                  <?php
require_once "condb.php";
$movieid =$_GET["id"];
require_once "datavideo.php";
$kq = movie($movieid,$conn);
//$videomovie = "SELECT * FROM `allmovie` WHERE id= '$movieid'";
//$datadb = mysqli_query($conn, $videomovie);
//$kq = mysqli_fetch_assoc($datadb);
echo $kq["describemovie"];
  ?>
        </p> 
</div>
  </div>
</div>



         <style>
 .divcenter{
  margin: auto;
  text-align: center;
  padding: 10px;
}
</style>

       <div class="divcenter">
<iframe data-aa='2138905' src='//ad.a-ads.com/2138905?size=468x60' style='width:auto; height:60px; border:0px; padding:0; overflow:hidden; background-color: transparent;'></iframe>
       </div>
   <section class="tray cartoon" data-type="ajax" data-block="cartoon"> 
    <div class="tray-title"> 
<a href="anime.php"><h2 style="color:red;">Phim Hoạt Hình</h2> <i class="fa-solid fa-arrow-right" style="color:red;"></i>
     </a>
    </div> 
    <div class="tray-content">
          <?php
require_once "condb.php";

//$lietke_sql = "SELECT * FROM `allmovie` ORDER BY `allmovie`.`id` DESC";
$lietke_sql = "SELECT * FROM `allmovie` WHERE functionmovie='Hoạt Hình' ORDER BY `allmovie`.`id` DESC";
$datadb = mysqli_query($conn, $lietke_sql);
$solanlap = 1;
while ($r = mysqli_fetch_assoc($datadb)){
  ?>
     <div class="tray-item">
      <a href="movie.php?id=<?php echo $r["id"];?>" ><img class="tray-item-thumbnail" src="<?php echo $r["posterngang"];?>" alt="<?php echo $r["namemovie"];?>">
       <div class="tray-item-description">
        <div class="tray-item-title">
         <?php echo $r["namemovie"];?>
        </div>
        <div class="tray-item-meta-info">
         <div class="tray-film-views">
         <?php 
         $viewkq = $r["viewmovie"];
         require_once "convertview.php";
         $convertview = count_format($viewkq);
         echo $convertview;
         ?> lượt xem 
         </div>
        </div>
       </div>
       <div class="tray-item-play-button">
        <i class="icon-play"></i>
       </div></a>
     </div>
     <?php } ?>
     

    </div> 
   </section> 
   <!-- 
   
   
   
   
   
   -->
   
     <style>
 .divcenter{
  margin: auto;
  text-align: center;
  padding: 10px;
}
</style>

       <div class="divcenter">
<iframe data-aa='2138905' src='//ad.a-ads.com/2138905?size=468x60' style='width:auto; height:60px; border:0px; padding:0; overflow:hidden; background-color: transparent;'></iframe>
       </div>
   
   <section class="tray picked" data-type="ajax" data-block="picked"> 
   <div class="tray-title"> 
     <a><h2>Hôm Nay Xem Gì</h2> <i class=""></i></a> 
    </div> 
    <div class="tray-content">
      
      
          <?php
require_once "condb.php";

//$lietke_sql = "SELECT * FROM `allmovie` ORDER BY `allmovie`.`id` DESC";
$lietke_sql = "SELECT * FROM `allmovie` WHERE functionmovie='Hôm Nay Xem Gì' ORDER BY `allmovie`.`id` DESC";
$datadb = mysqli_query($conn, $lietke_sql);
$solanlap = 1;
while ($r = mysqli_fetch_assoc($datadb)){
  ?>
     <div class="tray-item">
      <a href="movie.php?id=<?php echo $r["id"];?>" ><img class="tray-item-thumbnail" src="<?php echo $r["posterngang"];?>" alt="<?php echo $r["namemovie"];?>">
       <div class="tray-item-description">
        <div class="tray-item-title">
         <?php echo $r["namemovie"];?>
        </div>
        <div class="tray-item-meta-info">
         <div class="tray-film-views">
          <?php 
          $viewkq = $r["viewmovie"];
require_once "convertview.php";
$convertview = count_format($viewkq);
echo $convertview;
          ?> lượt xem 
         </div>
        </div>
       </div>
       <div class="tray-film-update">
       
       </div>
       <div class="tray-item-play-button">
        <i class="icon-play"></i>
       </div></a>
     </div>
     <?php } ?>


    </div> 
   </section> 
  <div class="floating-action"> 
<div class="action-item action-toggle" style="background: #ffffff;justify-content: center;text-align:center;align-items: center;">
    <a href="https://www.facebook.com/profile.php?id=100088764091610&mibextid=ZbWKwL">
<i class="fa-brands fa-facebook" style="color:#3e53f0; margin:auto; font-size:50px;"></i>
    </a>
   </div> 
  </div> 
     <style>
 .divbanquyen{
  height: 100px;
  width: 100%;
  background-color:rgba(192,192,192,0.3);
  margin: auto;
  text-align: center;
  padding: 10px;
}
</style>
       <div class="divbanquyen">
         <p>Website Developed By Tran Tuan Phong<p/>
          <p> © Copyright 2022 Top Anime. All Rights Reserved.<p/></div>

 </body>
 <?php 
 $idupview = $_GET["id"];
 $viewkq = $kq["viewmovie"];
 require_once "condb.php";
 $viewkq = $viewkq + 1;
 $updateview = "UPDATE allmovie SET viewmovie='$viewkq' WHERE id=$idupview";
 mysqli_query($conn, $updateview)
 ?>

</html>