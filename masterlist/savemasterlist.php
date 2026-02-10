<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");
extract($_POST);
include '../connect.php';

$userid = $_SESSION['userid'];


mysqli_query($db," INSERT INTO 

	`tbl_masterlistlog` 
		(`masterid`, 
		`docid`, 
		`revision`, 
		`effectdate`, 
		`created_at`, 
		`created_by`) 

	VALUES 
		(NULL, 
		'$moddocid', 
		'$moddocrev',
		'$moddoceffdate', 
		CURRENT_TIMESTAMP, 
		'$userid')
	");




?>

