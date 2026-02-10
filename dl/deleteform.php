<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

include '../connect.php';
$formdlid = $_POST['formdlid'];

$qform = mysqli_query($db," SELECT `path` FROM `tbl_dl_forms` WHERE `tbl_dl_forms`.`formdlid` = '$formdlid' ");
$rform = mysqli_fetch_array($qform, MYSQLI_ASSOC);
$output_dir = "../dl_files/";
$fileName = $rform['path'];
unlink($output_dir.$fileName);
mysqli_query($db, " DELETE FROM `tbl_dl_forms` WHERE `tbl_dl_forms`.`formdlid` = '$formdlid' ");
mysqli_close($db);
?>
