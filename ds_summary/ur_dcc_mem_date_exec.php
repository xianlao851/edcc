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
            `dcc_mem_rto_date_return`  = ?,
            `dcc_mem_rto_updated_by`   = ?,
            `dcc_mem_rto_updated_at`   = ?
        WHERE 
            `docstatid` = ?               
        "); 

$stmt->bind_param("sisi", 
  
            $rto_dcc_mem_date_return
            ,$userid
            ,$datenow               
            ,$docstatid 
                       
        );

$stmt->execute();   

?>