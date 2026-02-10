<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

extract($_POST);
include '../connect.php';

$userid = $_SESSION['userid'];
$datenow = date('Y-m-d H:i:s');


if(isset($formid)){

        
        $qstmtdoc = $db->prepare("
                INSERT INTO
                    `tbl_doc_form_remarks`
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
                    $form_fullname,
                    $form_remarks,
                    $userid
                );
        $qstmtdoc->execute();    
       

}


if(isset($frm_rem_id)){

    foreach($frm_rem_id AS $upd_keyf => $frmremid){

        $upd_form_fullname = $upd_frmname[$upd_keyf];
        $upd_form_remarks  = $upd_frmremarks[$upd_keyf];
        
        $qstmtdoc = $db->prepare("
                UPDATE 
                    `tbl_doc_form_remarks`
                SET
                    `fullname`   = ?,
                    `remarks`    = ?,
                    `updated_by` = ?,
                    `updated_at` = ?
                WHERE
                    `form_rem_id` = ?
                ");
        $qstmtdoc->bind_param("ssisi", 
                    $upd_form_fullname,
                    $upd_form_remarks,
                    $userid,
                    $datenow,
                    $frmremid
                );
        $qstmtdoc->execute();          
    
    }

}


?>