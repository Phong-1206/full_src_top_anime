function episode_list(){
  //alert("test");
  document.getElementById("episode_list").className ="tab-item tab-episode activated";
   document.getElementById("video_description").className ="tab-item tab-episode";
   document.getElementById("chungtheloai").style ="";
   document.getElementById("fanpagemovie").style ="";
}
function video_description(){
  //alert("video_description");
   document.getElementById("episode_list").className ="tab-item tab-episode";
   document.getElementById("video_description").className ="tab-item tab-episode activated";
   document.getElementById("chungtheloai").style ="display: none;";
   document.getElementById("fanpagemovie").style ="display: none;";
}
function phimtruyen(){
//window.onload.href()
window.location = "phimtruyen.php";
}
function search(){
  alert("test");
///window.location = "search.php";
}