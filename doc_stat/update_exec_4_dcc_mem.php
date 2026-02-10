<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

extract($_POST);
include '../connect.php';

$userid = $_SESSION['userid'];
$datenow = date('Y-m-d H:i:s');


if($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '1'){


        if($slct_dcc_mem == '0')
        $slct_dcc_mem = null; 

        if(trim($dcc_mem_date_give) == '')
        $dcc_mem_date_give = null; 
          
        if(trim($dcc_mem_date_return) == '')
        $dcc_mem_date_return = null; 

        if(trim($dcc_mem_last_date) == '')
        $dcc_mem_last_date = null; 


        $stmt = $db->prepare("
                UPDATE
                     `tbl_doc_stat` 
                SET
                    `dccmemid`            = ?,
                    `dcc_mem_date_give`   = ?,
                    `dcc_mem_date_return` = ?,
                    `dcc_mem_last_date`   = ?

                WHERE 
                    `docstatid` = ?               
                ");   
        $stmt->bind_param("isssi", 
                    $slct_dcc_mem
                    ,$dcc_mem_date_give
                    ,$dcc_mem_date_return
                    ,$dcc_mem_last_date
                    ,$docstatid            
                );

        $stmt->execute();  


        if(trim($rto_dcc_mem_date_give) == '')
        $rto_dcc_mem_date_give = null; 

        if(trim($rto_dcc_mem_date_return) == '')
        $rto_dcc_mem_date_return = null; 

        if(trim($rto_dcc_mem_reason) == '')
        $rto_dcc_mem_reason = null; 

        if(trim($dcc_mem_rto_ld) == '')
        $dcc_mem_rto_ld = null; 

        if(!isset($dcc_mem_rto_type))
        $dcc_mem_rto_type = null;

        if(!isset($dcc_mem_nc))
        $dcc_mem_nc = null;

        if(!isset($dcc_mem_esig))
        $dcc_mem_esig = null;    


        $qdocstatrto = mysqli_query($db," SELECT `docstatid` FROM `tbl_doc_stat_rto` WHERE `docstatid` =  '$docstatid' AND `status` = 'A' ");

        if(mysqli_num_rows($qdocstatrto) > 0){

            $stmt = $db->prepare("
                    UPDATE
                         `tbl_doc_stat_rto` 
                    SET
                        `dcc_mem_rto_date_give`    = ?,
                        `dcc_mem_rto_date_return`  = ?,
                        `dcc_mem_rto_reason`       = ?,
                        `dcc_mem_rto_last_date`    = ?,
                        `dcc_mem_rto_type`         = ?,
                        `dcc_mem_nc`               = ?,
                        `dcc_mem_esig`             = ?,
                        `dcc_mem_rto_updated_by`   = ?,
                        `dcc_mem_rto_updated_at`   = ?


                    WHERE 
                        `docstatid` = ?               
                    "); 

            $stmt->bind_param("sssssssisi", 
                        $rto_dcc_mem_date_give
                        ,$rto_dcc_mem_date_return
                        ,$rto_dcc_mem_reason
                        ,$dcc_mem_rto_ld
                        ,$dcc_mem_rto_type
                        ,$dcc_mem_nc
                        ,$dcc_mem_esig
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
                            ,`dcc_mem_rto_date_give`    
                            ,`dcc_mem_rto_date_return`  
                            ,`dcc_mem_rto_reason` 
                            ,`dcc_mem_rto_last_date`
                            ,`dcc_mem_rto_type`
                            ,`dcc_mem_nc`
                            ,`dcc_mem_esig`
                            ,`dcc_mem_rto_created_by`  
                            ,`created_by`
                            )
                    VALUES( ?,?,?,?,?,?,?,?,?,? ) 
                     
                    "); 

            $stmt->bind_param("isssssssii", 
                        $docstatid
                        ,$rto_dcc_mem_date_give
                        ,$rto_dcc_mem_date_return
                        ,$rto_dcc_mem_reason
                        ,$dcc_mem_rto_ld
                        ,$dcc_mem_rto_type
                        ,$dcc_mem_nc
                        ,$dcc_mem_esig                        
                        ,$userid
                        ,$userid
                                   
                    );

            $stmt->execute();  


        }



}else if($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '2'){


        if(trim($rto_dcc_mem_date_give) == '')
        $rto_dcc_mem_date_give = null; 

        if(trim($rto_dcc_mem_date_return) == '')
        $rto_dcc_mem_date_return = null; 

        if(trim($rto_dcc_mem_reason) == '')
        $rto_dcc_mem_reason = null; 

        if(trim($dcc_mem_rto_ld) == '')
        $dcc_mem_rto_ld = null; 

        if(!isset($dcc_mem_rto_type))
        $dcc_mem_rto_type = null;

        if(!isset($dcc_mem_nc))
        $dcc_mem_nc = null;

        if(!isset($dcc_mem_esig))
        $dcc_mem_esig = null;  

        $qdcc_user = mysqli_query($db," SELECT `dccmemid` FROM `tbl_dccmembers` WHERE `userid` =  '$userid' ");
        if(mysqli_num_rows($qdcc_user) > 0){

             $rdcc_user = mysqli_fetch_array($qdcc_user, MYSQLI_ASSOC);
             $dccmemid  = $rdcc_user['dccmemid'];

                $stmt = $db->prepare("
                        UPDATE
                             `tbl_doc_stat` 
                        SET
                            `dccmemid`  = ?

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
                        `dcc_mem_rto_date_give`    = ?,
                        `dcc_mem_rto_date_return`  = ?,
                        `dcc_mem_rto_reason`       = ?,
                        `dcc_mem_rto_last_date`    = ?,
                        `dcc_mem_rto_type`         = ?,
                        `dcc_mem_nc`               = ?,
                        `dcc_mem_esig`             = ?,                        
                        `dcc_mem_rto_updated_by`   = ?,
                        `dcc_mem_rto_updated_at`   = ?

                    WHERE 
                        `docstatid` = ?               
                    "); 

            $stmt->bind_param("sssssssisi", 
                        $rto_dcc_mem_date_give
                        ,$rto_dcc_mem_date_return
                        ,$rto_dcc_mem_reason
                        ,$dcc_mem_rto_ld
                        ,$dcc_mem_rto_type
                        ,$dcc_mem_nc
                        ,$dcc_mem_esig                          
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
                            ,`dcc_mem_rto_date_give`    
                            ,`dcc_mem_rto_date_return`  
                            ,`dcc_mem_rto_reason` 
                            ,`dcc_mem_rto_last_date`
                            ,`dcc_mem_rto_type`
                            ,`dcc_mem_nc`
                            ,`dcc_mem_esig`
                            ,`dcc_mem_rto_created_by`  
                            ,`created_by`
                            )
                    VALUES( ?,?,?,?,?,?,?,?,?,? ) 
                     
                    "); 

            $stmt->bind_param("isssssssii", 
                        $docstatid
                        ,$rto_dcc_mem_date_give
                        ,$rto_dcc_mem_date_return
                        ,$rto_dcc_mem_reason
                        ,$dcc_mem_rto_ld
                        ,$dcc_mem_rto_type
                        ,$dcc_mem_nc
                        ,$dcc_mem_esig                          
                        ,$userid
                        ,$userid
                                   
                    );

            $stmt->execute();  


        }


}
?>