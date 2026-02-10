<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

include '../connect.php';
$docid = $_POST['docid'];
$histid = $_POST['histid'];

$queryFile = mysqli_query($db," SELECT `filepath` FROM `tbl_document_filehisto` WHERE `tbl_document_filehisto`.`docid` = '$docid' ");
$resultFile = mysqli_fetch_array($queryFile, MYSQLI_ASSOC);
$output_dir = "../files/";
$fileName = $resultFile['filepath'];
unlink($output_dir.$fileName);
mysqli_query($db, " DELETE FROM `tbl_document_filehisto` WHERE `tbl_document_filehisto`.`filehistid` = '$histid' ");
mysqli_close($db);
?>
