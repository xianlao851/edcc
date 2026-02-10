<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");
extract($_POST);
include '../connect.php';

$userid = $_SESSION['userid'];


// mysqli_query($db," 
// 		INSERT INTO 
// 			`tbl_sub_office` 
// 				(`suboffid`, 
// 				`offid`, 
// 				`suboffdesc`, 
// 				`created_by`, 
// 				`created_at`) 
// 		VALUES 
// 				(NULL, 
// 				'$office', 
// 				'$suboffice',  
// 				'$userid', 
// 				CURRENT_TIMESTAMP) 
// ");

$stmt = $db->prepare("
        INSERT INTO 
             `tbl_sub_office`
                (
                `offid`
                ,`suboffdesc`
                ,`created_by`
                 ) 
        VALUES 
            ( ?,?,? ) 
        ");

$stmt->bind_param("isi", 
            $office
            ,$suboffice
            ,$userid              
        );

$stmt->execute();   


$activitymessage = "Add Sub Office ".$office;

$qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userid', NOW()) ");  
?>

