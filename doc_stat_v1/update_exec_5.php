<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

extract($_POST);
include '../connect.php';

$userid = $_SESSION['userid'];
$datenow = date('Y-m-d H:i:s');


if($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '1'){


        #if(trim($approve_name) == '')
        #$approve_name = null;

        if($slct_dcc_apprv == '0')
        $slct_dcc_apprv = null; 

        $approve_name = null;

        $qdcc_apprv = mysqli_query($db," SELECT CONCAT(`fname`, ' ', `mname`, ' ', `lname`) as `fullname` FROM `tbl_dccmembers` WHERE `dccmemid` = '$slct_dcc_apprv' ");
        if(mysqli_num_rows($qdcc_apprv) > 0){
            $rdcc_apprv = mysqli_fetch_array($qdcc_apprv, MYSQLI_ASSOC);
            $approve_name = $rdcc_apprv['fullname'];

        }

        if(trim($approve_date_give) == '')
        $approve_date_give = null;

        if(trim($approve_date_return) == '')
        $approve_date_return = null;

        $retroactive_date = null;
        $state_evid = null;
        if(isset($chk_evid_y)){
            $retroactive_date = 'Y';
            
            if(trim($approve_state_evid) != '')
            $state_evid = $approve_state_evid;
            
        }

        $stmt = $db->prepare("
                UPDATE
                     `tbl_doc_stat` 
                SET

                    `dcc_approve_id`      = ?,
                    `approve_name`        = ?,
                    `approve_date_give`   = ?,
                    `approve_date_return` = ?,
                    `is_date_retroactive` = ?,
                    `state_evid`          = ?

                WHERE 
                    `docstatid` = ?               
                ");   
        $stmt->bind_param("isssssi", 
                    $slct_dcc_apprv
                    ,$approve_name
                    ,$approve_date_give
                    ,$approve_date_return
                    ,$retroactive_date
                    ,$state_evid 
                    ,$docstatid            
                );

        $stmt->execute();  


        if(trim($rto_approve_date_give) == '')
        $rto_approve_date_give = null;

        if(trim($rto_approve_date_return) == '')
        $rto_approve_date_return = null;

        if(trim($rto_approve_reason) == '')
        $rto_approve_reason = null;

        if(trim($rto_approve_ld) == '')
        $rto_approve_ld = null;

        if(!isset($rto_approve_type))
        $rto_approve_type = null;


        $qdocstatrto = mysqli_query($db," SELECT `docstatid` FROM `tbl_doc_stat_rto` WHERE `docstatid` =  '$docstatid' AND `status` = 'A' ");

        if(mysqli_num_rows($qdocstatrto) > 0){

            $stmt = $db->prepare("
                    UPDATE
                         `tbl_doc_stat_rto` 
                    SET
                        `approve_rto_date_give`     = ?,
                        `approve_rto_date_return`   = ?,
                        `approve_rto_date_reason`   = ?,
                        `approve_rto_last_date`     = ?,
                        `approve_rto_type`          = ?,
                        `approve_rto_updated_by`    = ?,
                        `approve_rto_updated_at`    = ?
                    WHERE 
                        `docstatid` = ?               
                    "); 

            $stmt->bind_param("sssssisi", 
                        $rto_approve_date_give
                        ,$rto_approve_date_return
                        ,$rto_approve_reason
                        ,$rto_approve_ld
                        ,$rto_approve_type
                        ,$userid
                        ,$datenow                
                        ,$docstatid            
                    );

            $stmt->execute();   

        }else{

            $stmt = $db->prepare("
                    INSERT INTO
                         `tbl_doc_stat_rto` 
                            (
                            `docstatid`
                            ,`approve_rto_date_give`     
                            ,`approve_rto_date_return`  
                            ,`approve_rto_date_reason`
                            ,`approve_rto_last_date`
                            ,`approve_rto_type`
                            ,`approve_rto_created_by`
                            ,`created_by`
                            )
                    VALUES( ?,?,?,?,?,?,?,? ) 
                     
                    "); 

            $stmt->bind_param("isssssii", 
                        $docstatid
                        ,$rto_approve_date_give
                        ,$rto_approve_date_return
                        ,$rto_approve_reason
                        ,$rto_approve_ld
                        ,$rto_approve_type
                        ,$userid
                        ,$userid
                                   
                    );

            $stmt->execute();  

        }


}else if($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '5'){


        if(trim($rto_approve_date_give) == '')
        $rto_approve_date_give = null;

        if(trim($rto_approve_date_return) == '')
        $rto_approve_date_return = null;

        if(trim($rto_approve_reason) == '')
        $rto_approve_reason = null;

        if(trim($rto_approve_ld) == '')
        $rto_approve_ld = null;

        if(!isset($rto_approve_type))
        $rto_approve_type = null;


        $qdocstatrto = mysqli_query($db," SELECT `docstatid` FROM `tbl_doc_stat_rto` WHERE `docstatid` =  '$docstatid' AND `status` = 'A' ");

        if(mysqli_num_rows($qdocstatrto) > 0){

            $stmt = $db->prepare("
                    UPDATE
                         `tbl_doc_stat_rto` 
                    SET
                        `approve_rto_date_give`     = ?,
                        `approve_rto_date_return`   = ?,
                        `approve_rto_date_reason`   = ?,
                        `approve_rto_last_date`     = ?,
                        `approve_rto_type`          = ?,
                        `approve_rto_updated_by`    = ?,
                        `approve_rto_updated_at`    = ?
                    WHERE 
                        `docstatid` = ?               
                    "); 

            $stmt->bind_param("sssssisi", 
                        $rto_approve_date_give
                        ,$rto_approve_date_return
                        ,$rto_approve_reason
                        ,$rto_approve_ld
                        ,$rto_approve_type
                        ,$userid
                        ,$datenow                
                        ,$docstatid            
                    );

            $stmt->execute();   

        }else{

            $stmt = $db->prepare("
                    INSERT INTO
                         `tbl_doc_stat_rto` 
                            (
                            `docstatid`
                            ,`approve_rto_date_give`     
                            ,`approve_rto_date_return`  
                            ,`approve_rto_date_reason`
                            ,`approve_rto_last_date`
                            ,`approve_rto_type`
                            ,`approve_rto_created_by`
                            ,`created_by`
                            )
                    VALUES( ?,?,?,?,?,?,?,? ) 
                     
                    "); 

            $stmt->bind_param("isssssii", 
                        $docstatid
                        ,$rto_approve_date_give
                        ,$rto_approve_date_return
                        ,$rto_approve_reason
                        ,$rto_approve_ld
                        ,$rto_approve_type
                        ,$userid
                        ,$userid
                                   
                    );

            $stmt->execute();  


        }


}
?>