<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

extract($_POST);
include '../connect.php';

$userid = $_SESSION['userid'];
$datenow = $datenow = date('Y-m-d H:i:s');

if($gfp == '')
$gfp == null;

$stmt = $db->prepare("
        UPDATE
             `tbl_sub_office` 
        SET
            `suboffdesc`         = ?
            ,`offid`             = ?
            ,`google_forms_path` = ?
            ,`updated_by`  = ?
            ,`updated_at` = ?

        WHERE 
            `suboffid` = ?               
        ");   
$stmt->bind_param("sisisi", 

            $suboffname
            ,$offid
            ,$gfp
            ,$userid
            ,$datenow
            ,$suboffid   

        );

$stmt->execute();  


/*
mysqli_query($db," 
		UPDATE 
			`tbl_sub_office` 
		SET 
			`suboffdesc` = '$suboffice', 
			`offid`='$officeid',
			`updated_by` = '$userid',
			`updated_at` = NOW() 
		WHERE `tbl_sub_office`.`suboffid` = '$suboffid' ");
*/

$activitymessage = "Updated Sub Office ".$suboffname;

$qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userid', NOW()) ");  
?>

