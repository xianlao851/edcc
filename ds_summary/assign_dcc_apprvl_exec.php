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
             `tbl_doc_stat` 
        SET
            `dcc_approve_id`    = ?,
            `approve_date_give` = ?

        WHERE 
            `docstatid` = ?               
        ");   
$stmt->bind_param("isi", 
            $dccapprvlid
            ,$apprvl_date_give
            ,$docstatid            
        );

$stmt->execute();   

?>