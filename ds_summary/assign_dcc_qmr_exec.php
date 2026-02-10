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
            `dcc_qmr_id`         = ?,
            `qmr_date_give`       = ?,
            `dcc_qmr_last_date`  = ?

        WHERE 
            `docstatid` = ?               
        ");   
$stmt->bind_param("issi", 
            $dccqmrid
            ,$qmr_date_give
            ,$qmr_last_date
            ,$docstatid            
        );

$stmt->execute();   

?>