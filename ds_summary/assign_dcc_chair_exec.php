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
            `dcc_chair_id`         = ?,
            `dcc_chair_give`       = ?,
            `dcc_chair_last_date`  = ?

        WHERE 
            `docstatid` = ?               
        ");   
$stmt->bind_param("issi", 
            $dccchairid
            ,$chair_date_give
            ,$chair_last_date
            ,$docstatid            
        );

$stmt->execute();   

?>