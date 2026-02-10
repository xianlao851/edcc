<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

extract($_POST);
include '../connect.php';

$userid = $_SESSION['userid'];
$datenow = date('Y-m-d H:i:s');


if($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '1'){


        if(trim($doc_amend_prep) == '')
        $doc_amend_prep = null;

        if(trim($doc_hist_date) == '')
        $doc_hist_date = null;

        if(trim($doc_master_date) == '')
        $doc_master_date = null;

        if(trim($doc_upload_date) == '')
        $doc_upload_date = null;

        $stmt = $db->prepare("
                UPDATE
                     `tbl_doc_stat` 
                SET
                    `doc_amend_prep_date` = ?,
                    `doc_hist_log_date`   = ?,
                    `masterdate`          = ?,
                    `doc_upload_date`     = ?

                WHERE 
                    `docstatid` = ?               
                ");   
        $stmt->bind_param("ssssi", 
                    $doc_amend_prep
                    ,$doc_hist_date
                    ,$doc_master_date
                    ,$doc_upload_date   
                    ,$docstatid            
                );

        $stmt->execute();  



}
?>