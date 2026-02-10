<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

extract($_POST);
include '../connect.php';

$userid = $_SESSION['userid'];
$datenow = date('Y-m-d H:i:s');


if(isset($fileid)){

        
        $qstmtdoc = $db->prepare("
                INSERT INTO
                    `tbl_doc_file_remarks`
                    (
                    `docstatid`,
                    `fullname`,
                    `remarks`,
                    `created_by`
                    )
                VALUES
                    (?, ?, ?, ?)
                ");
        $qstmtdoc->bind_param("issi", 
                    $docstatid,
                    $file_fullname,
                    $file_remarks,
                    $userid
                );
        $qstmtdoc->execute();          

}


if(isset($file_rem_id)){

    foreach($file_rem_id AS $upd_key => $fileremid){

        $upd_file_fullname = $upd_flname[$upd_key];
        $upd_file_remarks  = $upd_flremarks[$upd_key];
        
        $qstmtdoc = $db->prepare("
                UPDATE 
                    `tbl_doc_file_remarks`
                SET
                    
                    `fullname`   = ?,
                    `remarks`    = ?,
                    `updated_by` = ?,
                    `updated_at` = ?
                WHERE
                    `file_rem_id` = ?
                ");
        $qstmtdoc->bind_param("ssisi", 
                    $upd_file_fullname,
                    $upd_file_remarks,
                    $userid,
                    $datenow,
                    $fileremid
                );
        $qstmtdoc->execute();          
    
    }

}


?>