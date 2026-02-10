<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

extract($_POST);
include '../connect.php';

$userid = $_SESSION['userid'];
$datenow = date('Y-m-d H:i:s');


if($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '1'){


        if($slct_dcc_chair == '0')
        $slct_dcc_chair = null; 

        if(trim($dcc_chair_date_give) == '')
        $dcc_chair_date_give = null; 

        if(trim($dcc_chair_date_return) == '')
        $dcc_chair_date_return = null; 

        if(trim($dcc_chair_last_date) == '')
        $dcc_chair_last_date = null; 

        $stmt = $db->prepare("
                UPDATE
                     `tbl_doc_stat` 
                SET
                    `dcc_chair_id`        = ?,
                    `dcc_chair_give`      = ?,
                    `dcc_chair_return`    = ?,
                    `dcc_chair_last_date` = ?

                WHERE 
                    `docstatid` = ?               
                ");   
        $stmt->bind_param("isssi", 
                    $slct_dcc_chair
                    ,$dcc_chair_date_give
                    ,$dcc_chair_date_return
                    ,$dcc_chair_last_date
                    ,$docstatid            
                );

        $stmt->execute();  


        if(trim($rto_dcc_chair_date_give) == '')
        $rto_dcc_chair_date_give = null;

        if(trim($rto_dcc_chair_date_return) == '')
        $rto_dcc_chair_date_return = null;

        if(trim($rto_dcc_chair_reason) == '')
        $rto_dcc_chair_reason = null;

        if(trim($dcc_chair_rto_ld) == '')
        $dcc_chair_rto_ld = null;

        if(!isset($dcc_chair_rto_type))
        $dcc_chair_rto_type = null;

        if(!isset($dcc_chair_nc))
        $dcc_chair_nc = null;

        if(!isset($dcc_chair_esig))
        $dcc_chair_esig = null;
    

        $qdocstatrto = mysqli_query($db," SELECT `docstatid` FROM `tbl_doc_stat_rto` WHERE `docstatid` =  '$docstatid' AND `status` = 'A' ");

        if(mysqli_num_rows($qdocstatrto) > 0){

            $stmt = $db->prepare("
                    UPDATE
                         `tbl_doc_stat_rto` 
                    SET
                        `dcc_chair_rto_date_give`   = ?,
                        `dcc_chair_rto_date_return` = ?,
                        `dcc_chair_rto_reason`      = ?,
                        `dcc_chair_rto_last_date`   = ?,
                        `dcc_chair_rto_type`        = ?,
                        `dcc_chair_nc`              = ?,
                        `dcc_chair_esig`            = ?,
                        `dcc_chair_rto_updated_by`  = ?,
                        `dcc_chair_rto_updated_at`  = ?
                    WHERE 
                        `docstatid` = ?               
                    "); 

            $stmt->bind_param("sssssssisi", 
                        $rto_dcc_chair_date_give
                        ,$rto_dcc_chair_date_return
                        ,$rto_dcc_chair_reason
                        ,$dcc_chair_rto_ld
                        ,$dcc_chair_rto_type
                        ,$dcc_chair_nc
                        ,$dcc_chair_esig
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
                            ,`dcc_chair_rto_date_give`  
                            ,`dcc_chair_rto_date_return` 
                            ,`dcc_chair_rto_reason`   
                            ,`dcc_chair_rto_last_date`
                            ,`dcc_chair_rto_type`
                            ,`dcc_chair_nc`
                            ,`dcc_chair_esig`
                            ,`dcc_chair_rto_created_by`
                            ,`created_by`
                            )
                    VALUES( ?,?,?,?,?,?,?,?,?,? ) 
                     
                    "); 

            $stmt->bind_param("isssssssii", 
                        $docstatid
                        ,$rto_dcc_chair_date_give
                        ,$rto_dcc_chair_date_return
                        ,$rto_dcc_chair_reason
                        ,$dcc_chair_rto_ld
                        ,$dcc_chair_rto_type
                        ,$dcc_chair_nc
                        ,$dcc_chair_esig                        
                        ,$userid
                        ,$userid
                                   
                    );

            $stmt->execute();  


        }


}else if($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '3'){


        if(trim($rto_dcc_chair_date_give) == '')
        $rto_dcc_chair_date_give = null;

        if(trim($rto_dcc_chair_date_return) == '')
        $rto_dcc_chair_date_return = null;

        if(trim($rto_dcc_chair_reason) == '')
        $rto_dcc_chair_reason = null;

        if(trim($dcc_chair_rto_ld) == '')
        $dcc_chair_rto_ld = null;

        if(!isset($dcc_chair_rto_type))
        $dcc_chair_rto_type = null;

        if(!isset($dcc_chair_nc))
        $dcc_chair_nc = null;

        if(!isset($dcc_chair_esig))
        $dcc_chair_esig = null;

        $qdcc_user = mysqli_query($db," SELECT `dccmemid` FROM `tbl_dccmembers` WHERE `userid` =  '$userid' ");
        if(mysqli_num_rows($qdcc_user) > 0){

             $rdcc_user = mysqli_fetch_array($qdcc_user, MYSQLI_ASSOC);
             $dccmemid  = $rdcc_user['dccmemid'];

                $stmt = $db->prepare("
                        UPDATE
                             `tbl_doc_stat` 
                        SET
                            `dcc_chair_id`  = ?

                        WHERE 
                            `docstatid` = ?               
                        ");   
                $stmt->bind_param("ii", 
                            $dccmemid
                            ,$docstatid            
                        );

                $stmt->execute();              
        }
    

        $qdocstatrto = mysqli_query($db," SELECT `docstatid` FROM `tbl_doc_stat_rto` WHERE `docstatid` =  '$docstatid' AND `status` = 'A' ");

        if(mysqli_num_rows($qdocstatrto) > 0){

            $stmt = $db->prepare("
                    UPDATE
                         `tbl_doc_stat_rto` 
                    SET

                        `dcc_chair_rto_date_give`   = ?,
                        `dcc_chair_rto_date_return` = ?,
                        `dcc_chair_rto_reason`      = ?,
                        `dcc_chair_rto_last_date`   = ?,
                        `dcc_chair_rto_type`        = ?,
                        `dcc_chair_nc`              = ?,
                        `dcc_chair_esig`            = ?,
                        `dcc_chair_rto_updated_by`  = ?,
                        `dcc_chair_rto_updated_at`  = ?

                    WHERE 
                        `docstatid` = ?               
                    "); 

            $stmt->bind_param("sssssssisi", 
                        $rto_dcc_chair_date_give
                        ,$rto_dcc_chair_date_return
                        ,$rto_dcc_chair_reason
                        ,$dcc_chair_rto_ld
                        ,$dcc_chair_rto_type
                        ,$dcc_chair_nc
                        ,$dcc_chair_esig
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
                            ,`dcc_chair_rto_date_give`  
                            ,`dcc_chair_rto_date_return` 
                            ,`dcc_chair_rto_reason`   
                            ,`dcc_chair_rto_last_date`
                            ,`dcc_chair_rto_type`
                            ,`dcc_chair_nc`
                            ,`dcc_chair_esig`
                            ,`dcc_chair_rto_created_by`
                            ,`created_by`
                            )
                    VALUES( ?,?,?,?,?,?,?,?,?,? ) 
                     
                    "); 

            $stmt->bind_param("isssssssii", 
                        $docstatid
                        ,$rto_dcc_chair_date_give
                        ,$rto_dcc_chair_date_return
                        ,$rto_dcc_chair_reason
                        ,$dcc_chair_rto_ld
                        ,$dcc_chair_rto_type
                        ,$dcc_chair_nc
                        ,$dcc_chair_esig
                        ,$userid
                        ,$userid
                                   
                    );

            $stmt->execute();  


        }


}
?>