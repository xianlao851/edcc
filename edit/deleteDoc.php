<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

include '../connect.php';
$docid = $_POST['docid'];

$queryFile = mysqli_query($db," SELECT `fileName` FROM `tbl_document` WHERE `tbl_document`.`docid` = '$docid' ");
$resultFile = mysqli_fetch_array($queryFile, MYSQLI_ASSOC);
$output_dir = "../files/";
$fileName = $resultFile['fileName'];
unlink($output_dir.$fileName);
mysqli_query($db, " UPDATE `tbl_document` SET `fileName` = '' WHERE `tbl_document`.`docid` = '$docid' ");
mysqli_close($db);
?>
