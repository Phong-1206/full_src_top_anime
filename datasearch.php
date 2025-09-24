<?php
function search(){
require_once "condb.php";
$namesearch = $_POST["inputsearch"];
///$search = "SELECT * FROM `allmovie` ORDER BY `allmovie`.`id` DESC";
$search = "SELECT * FROM `allmovie` WHERE namemovie LIKE '%$namesearch%'";
$datadb = mysqli_query($conn, $search);
$vonglan = 0;
while($datasearch = mysqli_fetch_assoc($datadb)){
?>
      <div class="episode-item episode-125046">
    <a href="movie.php?id=<?php echo $datasearch['id'];?>">
      <div class="episode-item-thumbnail">
        <img src="<?php echo $datasearch['posterngang'];?>" alt="<?php echo $datasearch['namemovie'];?>">
        </div>
      <div class="episode-item-meta">
        <div class="episode-item-title">
          
        <?php echo $datasearch['namemovie'];?>
        </div>
        <div class="episode-item-views">
          <?php echo $datasearch['viewmovie'];?> lượt xem</div>
        </div>
        </a>
      </div>
  <?php
$vonglop ++;
if ($vonglop % 6==0){
  ?>
  <iframe data-aa='2138905' src='//ad.a-ads.com/2138905?size=468x60' style='width:468px; height:60px; border:0px; padding:0; overflow:hidden; background-color: transparent;'></iframe>
  
  <?php
}
}
}
  ?>