<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

extract($_POST);
include '../connect.php';
//$userID = $_SESSION['userID'];

mysqli_query($db, " UPDATE `tbl_user` SET `fname`='$fname', `mname`='$mname', `lname`='$lname', `designation`='$designation', `contact`='$contact'
WHERE `tbl_user`.`userid` = '$userid' ");

$userid = $_SESSION['userid'];
$activitymessage = "Update Personal Info";
$qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userid', NOW()) "); 
    
mysqli_close($db);
?>
