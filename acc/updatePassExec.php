<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

extract($_POST);
include '../connect.php';
//$userID = $_SESSION['userID'];

$pword_hash = password_hash($pwd, PASSWORD_DEFAULT);
mysqli_query($db, " UPDATE `tbl_user` SET `password` = '$pword_hash' WHERE `tbl_user`.`userid` = '$userid' ");

$userid = $_SESSION['userid'];
$activitymessage = "Changed Password";
$qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userid', NOW()) "); 

mysqli_close($db);
?>
