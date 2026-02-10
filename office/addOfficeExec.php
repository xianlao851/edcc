<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");
extract($_POST);
include '../connect.php';

#mysqli_query($db," INSERT INTO `tbl_office` (`officeID`, `officeName`, `deptID`) VALUES (NULL, '$office', '$division') ");


$stmt = $db->prepare("
        INSERT INTO 
             `tbl_office`
                (
                `officeName`
                ,`deptID`
                ,`created_by`
                 ) 
        VALUES 
            ( ?,?,? ) 
        ");

$stmt->bind_param("sii", 
            $office
            ,$division
            ,$userid              
        );

$stmt->execute();   


$activitymessage = "Add Office ".$office;
$userid = $_SESSION['userid'];
$qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userid', NOW()) ");  
?>

