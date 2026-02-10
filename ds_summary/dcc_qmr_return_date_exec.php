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
            `qmr_date_return` = ?

        WHERE 
            `docstatid` = ?               
        ");   
$stmt->bind_param("si", 

            $qmr_date_return
            ,$docstatid 

        );

$stmt->execute();   

?>