<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

include '../connect.php';
$docid = $_POST['docid'];

//mysqli_query($db, " UPDATE `tbl_document` SET `status` = 'D', `admstatus` = 'D' WHERE `tbl_document`.`docid` = '$docid' ");
mysqli_query($db, " UPDATE `tbl_document` SET `status` = 'D', `admstatus` = 'D', `adm_recycle` = 'Y' WHERE `tbl_document`.`docid` = '$docid' ");

mysqli_close($db);
?>
