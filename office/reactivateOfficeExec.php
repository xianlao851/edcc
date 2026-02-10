<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

extract($_POST);
include '../connect.php';

$userid  = $_SESSION['userid'];
$datenow = $datenow = date('Y-m-d H:i:s');

if(isset($offid)){

    $status = 'A';

    $stmt = $db->prepare("
            UPDATE
                 `tbl_office` 
            SET
                `status`      = ?
                ,`updated_by` = ?
                ,`updated_at` = ?

            WHERE 
                `officeID` = ?               
            ");   
    $stmt->bind_param("sisi", 

                $status
                ,$userid
                ,$datenow
                ,$offid   

            );

    $stmt->execute();  


    $activitymessage = "Reactivated Office ".$offname;
    $qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userid', NOW()) ");  

}


if(isset($suboffid)){

    $status = 'A';

    $stmt = $db->prepare("
            UPDATE
                 `tbl_sub_office` 
            SET
                `status`      = ?
                ,`updated_by` = ?
                ,`updated_at` = ?

            WHERE 
                `suboffid` = ?               
            ");   
    $stmt->bind_param("sisi", 

                $status
                ,$userid
                ,$datenow
                ,$suboffid   

            );

    $stmt->execute();  

    $activitymessage = "Reactivated Branch Office ".$offname;
    $qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userid', NOW()) "); 

}
?>

