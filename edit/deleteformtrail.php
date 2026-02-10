<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

include '../connect.php';

$formtrailid = $_POST['formtrailid'];

$queryFile = mysqli_query($db," UPDATE `tbl_formstrail` SET `status`='D' WHERE `tbl_formstrail`.`formstrailid` = '$formtrailid' ");
$resultFile = mysqli_fetch_array($queryFile, MYSQLI_ASSOC);

#$output_dir = "../forms/";
#$fileName = $resultFile['path'];
#unlink($output_dir.$fileName);
#mysqli_query($db, " DELETE FROM `tbl_forms` WHERE `tbl_forms`.`formid` = '$formid' ");

mysqli_close($db);
?>
