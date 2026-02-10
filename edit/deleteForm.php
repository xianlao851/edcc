<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

include '../connect.php';
$docid = $_POST['docid'];
$formid = $_POST['formid'];

$queryFile = mysqli_query($db," SELECT `path` FROM `tbl_forms` WHERE `tbl_forms`.`formid` = '$formid' ");
$resultFile = mysqli_fetch_array($queryFile, MYSQLI_ASSOC);
$output_dir = "../files/";
$fileName = $resultFile['path'];
unlink($output_dir.$fileName);
mysqli_query($db, " DELETE FROM `tbl_forms` WHERE `tbl_forms`.`formid` = '$formid' ");
mysqli_close($db);
?>
