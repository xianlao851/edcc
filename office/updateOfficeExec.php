<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

extract($_POST);
include '../connect.php';

$userid  = $_SESSION['userid'];
$datenow = $datenow = date('Y-m-d H:i:s');


if($gfp == '')
$gfp == null;

$stmt = $db->prepare("
        UPDATE
             `tbl_office` 
        SET
            `officeName`         = ?
            ,`deptID`            = ?
            ,`google_forms_path` = ?
            ,`updated_by`  = ?
            ,`updated_at` = ?

        WHERE 
            `officeID` = ?               
        ");   
$stmt->bind_param("sisisi", 

            $offname
            ,$div_id
            ,$gfp
            ,$userid
            ,$datenow
            ,$offid   

        );

$stmt->execute();  



$activitymessage = "Updated Office ".$offname;
$userid = $_SESSION['userid'];
$qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userid', NOW()) ");  
?>

