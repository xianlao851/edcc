<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

include '../connect.php';
$userID = $_SESSION['userid'];

extract($_GET);

$qdoc = mysqli_query($db," SELECT `pstat`,`code` FROM `tbl_document` WHERE `docid` = '$docid' ");
$rdoc = mysqli_fetch_array($qdoc, MYSQLI_ASSOC);

$pstat = $rdoc['pstat'];

if($pstat == 'N'){
	mysqli_query($db," UPDATE `tbl_document` SET `admstatus`='A', admupdate=CURDATE()  WHERE `docid` = '$docid' ");
}else if($pstat == 'U'){
	mysqli_query($db," DELETE FROM `tbl_notif` WHERE `docid` = '$docid' AND `pstat` = '$pstat' ");
	mysqli_query($db," UPDATE `tbl_document` SET `admstatus`='A', admupdate=CURDATE()  WHERE `docid` = '$docid' ");
}


$activitymessage = "Approved ".$rdoc['code'];
$qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userID', NOW()) "); 
?>