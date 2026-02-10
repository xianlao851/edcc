<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

extract($_POST);
include '../connect.php';

$userid = $_SESSION['userid'];
$datenow = date('Y-m-d H:i:s');


if($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '1'){


        $qds = mysqli_query($db," SELECT `docstatid`, `created_by` FROM  `tbl_doc_stat` WHERE `status` = 'A' ");
        while($rds = mysqli_fetch_array($qds, MYSQLI_ASSOC)){
            
            $docstatid    = $rds['docstatid'];
            $userid_orig  = $rds['created_by'];
        
            $stmt = $db->prepare("
                    UPDATE
                         `tbl_doc_stat` 
                    SET
                        `userid` = ?
                    WHERE 
                        `docstatid` = ?               
                    ");   
            $stmt->bind_param("ii", 
                        $userid_orig   
                        ,$docstatid            
                    );

            $stmt->execute();  

        }


}
?>