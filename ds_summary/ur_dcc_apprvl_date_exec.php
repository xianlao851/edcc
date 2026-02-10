<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

extract($_POST);
include '../connect.php';

$userid = $_SESSION['userid'];
$datenow = date('Y-m-d H:i:s');

$stmt = $db->prepare("
        UPDATE
             `tbl_doc_stat_rto` 
        SET
            `approve_rto_date_return`  = ?,
            `approve_rto_updated_by`   = ?,
            `approve_rto_updated_at`   = ?
        WHERE 
            `docstatid` = ?               
        "); 

$stmt->bind_param("sisi", 
  
            $rto_approve_date_return
            ,$userid
            ,$datenow               
            ,$docstatid 
                       
        );

$stmt->execute();   

?>