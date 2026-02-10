<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

include '../connect.php';
extract($_POST);

mysqli_query($db, "DELETE FROM `tbl_docaudience` WHERE `tbl_docaudience`.`audid` = '$audid'");

#print $audid;
mysqli_close($db);
?>
