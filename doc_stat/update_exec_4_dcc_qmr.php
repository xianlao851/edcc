<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

extract($_POST);
include '../connect.php';

$userid = $_SESSION['userid'];
$datenow = date('Y-m-d H:i:s');


if($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '1'){


        #if(trim($qmr_name) == '')
        #$qmr_name = null;

        if($slct_dcc_qmr == '0')
        $slct_dcc_qmr = null; 

        $qmr_name = null;

        $qdcc_qmr = mysqli_query($db," SELECT CONCAT(`fname`, ' ', `mname`, ' ', `lname`) as `fullname` FROM `tbl_dccmembers` WHERE `dccmemid` = '$slct_dcc_qmr' ");
        if(mysqli_num_rows($qdcc_qmr) > 0){
            $rdcc_qmr = mysqli_fetch_array($qdcc_qmr, MYSQLI_ASSOC);
            $qmr_name = $rdcc_qmr['fullname'];

        }

        if(trim($qmr_date_give) == '')
        $qmr_date_give = null;

        if(trim($qmr_date_return) == '')
        $qmr_date_return = null;

        if(trim($dcc_qmr_last_date) == '')
        $dcc_qmr_last_date = null;
    

        $stmt = $db->prepare("
                UPDATE
                     `tbl_doc_stat` 
                SET
                    `dcc_qmr_id`          = ?,
                    `qmr_name`            = ?,
                    `qmr_date_give`       = ?,
                    `qmr_date_return`     = ?,
                    `dcc_qmr_last_date`   = ?
                WHERE 
                    `docstatid` = ?               
                ");   
        $stmt->bind_param("issssi", 
                    $slct_dcc_qmr
                    ,$qmr_name
                    ,$qmr_date_give
                    ,$qmr_date_return
                    ,$dcc_qmr_last_date
                    ,$docstatid            
                );

        $stmt->execute();  


        if(trim($rto_qmr_date_give) == '')
        $rto_qmr_date_give = null;

        if(trim($rto_qmr_date_return) == '')
        $rto_qmr_date_return = null;

        if(trim($rto_qmr_reason) == '')
        $rto_qmr_reason = null;

        if(trim($rto_qmr_ld) == '')
        $rto_qmr_ld = null;

        if(!isset($rto_qmr_type))
        $rto_qmr_type = null;

        if(!isset($dcc_qmr_nc))
        $dcc_qmr_nc = null;

        if(!isset($dcc_qmr_esig))
        $dcc_qmr_esig = null;    
        

        $qdocstatrto = mysqli_query($db," SELECT `docstatid` FROM `tbl_doc_stat_rto` WHERE `docstatid` =  '$docstatid' AND `status` = 'A' ");

        if(mysqli_num_rows($qdocstatrto) > 0){

            $stmt = $db->prepare("
                    UPDATE
                         `tbl_doc_stat_rto` 
                    SET

                        `qmr_rto_date_give`         = ?,
                        `qmr_rto_date_return`       = ?,
                        `qmr_rto_reason`            = ?,
                        `qmr_rto_last_date`         = ?,
                        `qmr_rto_type`              = ?,
                        `dcc_qmr_nc`                = ?,
                        `dcc_qmr_esig`              = ?,
                        `qmr_rto_updated_by`        = ?,
                        `qmr_rto_updated_at`        = ?

                    WHERE 
                        `docstatid` = ?               
                    "); 

            $stmt->bind_param("sssssssisi", 
                        $rto_qmr_date_give
                        ,$rto_qmr_date_return
                        ,$rto_qmr_reason
                        ,$rto_qmr_ld
                        ,$rto_qmr_type
                        ,$dcc_qmr_nc
                        ,$dcc_qmr_esig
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
                            ,`qmr_rto_date_give`        
                            ,`qmr_rto_date_return`      
                            ,`qmr_rto_reason`   
                            ,`qmr_rto_last_date`
                            ,`qmr_rto_type`
                            ,`dcc_qmr_nc`
                            ,`dcc_qmr_esig`
                            ,`qmr_rto_created_by`
                            ,`created_by`
                            )
                    VALUES( ?,?,?,?,?,?,?,?,?,? ) 
                     
                    "); 

            $stmt->bind_param("isssssssii", 
                        $docstatid
                        ,$rto_qmr_date_give
                        ,$rto_qmr_date_return
                        ,$rto_qmr_reason
                        ,$rto_qmr_ld
                        ,$rto_qmr_type
                        ,$dcc_qmr_nc
                        ,$dcc_qmr_esig                        
                        ,$userid
                        ,$userid
                                   
                    );

            $stmt->execute();  


        }


}else if($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '4'){


        if(trim($rto_qmr_date_give) == '')
        $rto_qmr_date_give = null;

        if(trim($rto_qmr_date_return) == '')
        $rto_qmr_date_return = null;

        if(trim($rto_qmr_reason) == '')
        $rto_qmr_reason = null;

        if(trim($rto_qmr_ld) == '')
        $rto_qmr_ld = null;

        if(!isset($rto_qmr_type))
        $rto_qmr_type = null;

        if(!isset($dcc_qmr_nc))
        $dcc_qmr_nc = null;

        if(!isset($dcc_qmr_esig))
        $dcc_qmr_esig = null;  


        $qdcc_user = mysqli_query($db," SELECT `dccmemid` FROM `tbl_dccmembers` WHERE `userid` =  '$userid' ");
        if(mysqli_num_rows($qdcc_user) > 0){

             $rdcc_user = mysqli_fetch_array($qdcc_user, MYSQLI_ASSOC);
             $dccmemid  = $rdcc_user['dccmemid'];

                $stmt = $db->prepare("
                        UPDATE
                             `tbl_doc_stat` 
                        SET
                            `dcc_qmr_id`  = ?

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

                        `qmr_rto_date_give`         = ?,
                        `qmr_rto_date_return`       = ?,
                        `qmr_rto_reason`            = ?,
                        `qmr_rto_last_date`         = ?,
                        `qmr_rto_type`              = ?,
                        `dcc_qmr_nc`                = ?,
                        `dcc_qmr_esig`              = ?,           
                        `qmr_rto_updated_by`        = ?,
                        `qmr_rto_updated_at`        = ?

                    WHERE 
                        `docstatid` = ?               
                    "); 

            $stmt->bind_param("sssssssisi", 
                        $rto_qmr_date_give
                        ,$rto_qmr_date_return
                        ,$rto_qmr_reason
                        ,$rto_qmr_ld
                        ,$rto_qmr_type
                        ,$dcc_qmr_nc
                        ,$dcc_qmr_esig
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
                            ,`qmr_rto_date_give`        
                            ,`qmr_rto_date_return`      
                            ,`qmr_rto_reason`   
                            ,`qmr_rto_last_date`
                            ,`qmr_rto_type`
                            ,`dcc_qmr_nc`
                            ,`dcc_qmr_esig`
                            ,`qmr_rto_created_by`
                            ,`created_by`
                            )
                    VALUES( ?,?,?,?,?,?,?,?,?,? ) 
                     
                    "); 

            $stmt->bind_param("isssssii", 
                        $docstatid
                        ,$rto_qmr_date_give
                        ,$rto_qmr_date_return
                        ,$rto_qmr_reason
                        ,$rto_qmr_ld
                        ,$rto_qmr_type
                        ,$dcc_qmr_nc
                        ,$dcc_qmr_esig
                        ,$userid
                        ,$userid
                                   
                    );

            $stmt->execute();  


        }

}
?>