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
            `dccmemid`            = ?,
            `dcc_mem_date_give`   = ?,
            `dcc_mem_last_date`   = ?

        WHERE 
            `docstatid` = ?               
        ");   
$stmt->bind_param("issi", 
            $dccmemid
            ,$mem_date_give
            ,$mem_last_date
            ,$docstatid            
        );

$stmt->execute();   

?>