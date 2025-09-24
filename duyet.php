<?php
$id = $_GET["id"]
require_once "condb.php";
  $lkcfs= "UPDATE `confession` SET `tinhtrang` = 'success' WHERE `confession`.`id` = $id";
  $querydata = mysqli_query($conn,$lkcfs);
  $data = mysqli_fetch_assoc($querydata);
?>