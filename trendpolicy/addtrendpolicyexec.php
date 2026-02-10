<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

include '../connect.php';
$userID = $_SESSION['userid'];

extract($_POST);

mysqli_query($db," UPDATE `tbl_document` SET `pstat`='T', admupdate=CURDATE()  WHERE `docid` = '$docid' ");

$qdoccode = mysqli_query($db," SELECT `code` FROM `tbl_document` WHERE `docid` = '$docid' ");
$resultdoccode = mysqli_fetch_array($qdoccode, MYSQLI_ASSOC);

$activitymessage = "Add to Trending Policies ".$resultdoccode['code'];
$qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userID', NOW()) "); 
?>