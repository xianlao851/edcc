<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

extract($_POST);
include '../connect.php';

$pword_hash = password_hash($password, PASSWORD_DEFAULT);
 
#print $pword_hash;
mysqli_query($db, " INSERT INTO `tbl_user` (`userid`, `fname`, `mname`, `lname`, `designation`, `roleid`, `officeid`, `contact`, `username`, `password`, `status`) VALUES (NULL, '$fname', '$mname', '$lname', '$designation', '$role', '$office', '$contact', '$username', '$pword_hash', 'A') ");

$userid = $_SESSION['userid'];
$activitymessage = "Added User Account ".$fname.' '.$mname.' '.$lname;
$qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userid', NOW()) ");

mysqli_close($db);
?>
