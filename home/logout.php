<?php 
	session_start();
    
    include '../connect.php';
    $activitymessage = "Log-out";
    $userid = $_SESSION['userid'];
    $qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userid', NOW()) ");

	session_destroy();
	
	header ("Location: ../");
	exit();
?>
