<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

include '../connect.php';
$rmpid = $_POST['rmpid'];

$qform = mysqli_query($db," SELECT `path` FROM `tbl_rmp` WHERE `tbl_rmp`.`rmpid` = '$rmpid' ");
$rform = mysqli_fetch_array($qform, MYSQLI_ASSOC);
$output_dir = "../rmp_files/";
$fileName = $rform['path'];
unlink($output_dir.$fileName);
mysqli_query($db, " DELETE FROM `tbl_rmp` WHERE `tbl_rmp`.`rmpid` = '$rmpid' ");
mysqli_close($db);
?>
