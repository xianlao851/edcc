<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

include '../connect.php';
$docid = $_POST['docid'];
$hlogid = $_POST['hlogid'];

$queryFile = mysqli_query($db," SELECT `path` FROM `tbl_histlog` WHERE `tbl_histlog`.`histlogid` = '$hlogid' ");
$resultFile = mysqli_fetch_array($queryFile, MYSQLI_ASSOC);
$output_dir = "../files/";
$fileName = $resultFile['path'];
unlink($output_dir.$fileName);
mysqli_query($db, " DELETE FROM `tbl_histlog` WHERE `tbl_histlog`.`histlogid` = '$hlogid' ");
mysqli_close($db);
?>
