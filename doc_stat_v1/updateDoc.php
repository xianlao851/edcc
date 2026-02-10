<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

extract($_POST);
include '../connect.php';

$userid = $_SESSION['userid'];
$datenow = date('Y-m-d H:i:s');


if(isset($fl_fileid)){

    foreach($fl_fileid AS $key => $fileid){

        $file_fullname = $flname[$key];
        $file_remarks  = $flremarks[$key];
        
        $qstmtdoc = $db->prepare("
                INSERT INTO
                    `tbl_doc_file_remarks`
                    (
                    `filehistid`,
                    `fullname`,
                    `remarks`,
                    `created_by`
                    )
                VALUES
                    (?, ?, ?, ?)
                ");
        $qstmtdoc->bind_param("issi", 
                    $fileid,
                    $file_fullname,
                    $file_remarks,
                    $userid
                );
        $qstmtdoc->execute();          
    
    }

}

if(isset($frm_formid)){

    foreach($frm_formid AS $keyf => $formid){

        $form_fullname = $frmname[$keyf];
        $form_remarks  = $frmremarks[$keyf];
        
        $qstmtdoc = $db->prepare("
                INSERT INTO
                    `tbl_doc_form_remarks`
                    (
                    `formid`,
                    `fullname`,
                    `remarks`,
                    `created_by`
                    )
                VALUES
                    (?, ?, ?, ?)
                ");
        $qstmtdoc->bind_param("issi", 
                    $formid,
                    $form_fullname,
                    $form_remarks,
                    $userid
                );
        $qstmtdoc->execute();          
    
    }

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


if($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '1'){


        if(trim($datereq) == '')
        $datereq = null; 

        mysqli_query($db," 
            UPDATE 
                `tbl_doc_stat` 
            SET 
                `doctypeid`    = '$scltdoctype',
                `catid`        = '$scltdoccat',
                `category`     = '$doccat',
                `doctitle`     = '$doctitle',
                `author`       = '$docauthors',
                `initiator`    = '$initiator',
                `det_of_req`   = '$detreq',
                `justification`= '$justify',
                `datesubmit`   = '$datereq',
                `stat`         = '$docstatus',
                `userid`       = '$userid',
                `updated_by`   = '$userid',
                `updated_at`   = NOW()
            WHERE `docstatid`    = '$docstatid' ");


        $upld_err_msg = '';

        $allowedExts = array("pdf"); 
        $allowedMimeTypes = array('application/pdf');

        if(isset($_FILES["attachment"])){ 

            if($_FILES['attachment']['size'] > 0){

                $output_dir = "../files/";

                $fileName = $_FILES["attachment"]["name"];
                $parts = pathinfo($fileName);
                $extension = $parts["extension"];

                if( 20000000 < $_FILES["attachment"]["size"]  ){
                    $upld_err_msg .= $fileName." can not be uploaded! File is too large.";
                }else if( ! ( in_array($extension, $allowedExts ) ) ){
                    $upld_err_msg .= $fileName." can not be uploaded! Invalid file type.";
                }else if( ! ( in_array( $_FILES["attachment"]["type"], $allowedMimeTypes ) ) ) {
                    $upld_err_msg .= $fileName." can not be uploaded!";
                }else{  

                    
                    $qfilelist = mysqli_query($db," SELECT `filehistid`,`filename` FROM `tbl_document_filehisto` WHERE `docstatid` = '$docstatid' ");
                    if(mysqli_num_rows($qfilelist) > 0){

                        while($rfilelist = mysqli_fetch_array($qfilelist, MYSQLI_ASSOC)){
                            $filelist_path = $rfilelist['filename'];
                            $filelistid    = $rfilelist['filehistid'];
                            unlink($output_dir.$filelist_path); 

                            mysqli_query($db," DELETE FROM `tbl_document_filehisto` WHERE `filehistid` = '$filelistid' ");
                        }                

                    }

                    $fileName   = $parts["filename"] .'_'. date("YmdGis"). "." . $extension;
                    $file_title = $parts["filename"]. "." . $extension;
                    move_uploaded_file($_FILES["attachment"]["tmp_name"],$output_dir.$fileName);

                    $qstmtdoc = $db->prepare("
                            INSERT INTO
                                `tbl_document_filehisto`
                                (
                                `docid`,
                                `docstatid`,
                                `file_title`,
                                `filename`,
                                `created_by`
                                )
                            VALUES
                                (?, ?, ?, ?, ?)
                            ");
                    $qstmtdoc->bind_param("iissi", 
                                $docid,
                                $docstatid,
                                $file_title,
                                $fileName,
                                $userid
                            );
                    $qstmtdoc->execute();  


                }

            }


        }

        if(isset($_FILES["attachform"])){ 


            $total_form_count = count($_FILES['attachform']['name']);
            $output_dir = "../forms/";


            for( $index = 0 ; $index < $total_form_count ; $index++ ){


                if($_FILES['attachform']['size'][$index] > 0){

                    $fileName = $_FILES["attachform"]["name"][$index];
                    $parts = pathinfo($fileName);
                    $extension = $parts["extension"];

                    if( 20000000 < $_FILES["attachform"]["size"][$index]  ){
                        $upld_err_msg .= $fileName." can not be uploaded! File is too large.";
                    }else if( ! ( in_array($extension, $allowedExts ) ) ){
                        $upld_err_msg .= $fileName." can not be uploaded! Invalid file type.";
                    }else if( ! ( in_array( $_FILES["attachform"]["type"][$index], $allowedMimeTypes ) ) ) {
                        $upld_err_msg .= $fileName." can not be uploaded! Invalid file type.";
                    }else{  


                        if($index == 0){

                            $qformlist = mysqli_query($db," SELECT `formid`,`path` FROM `tbl_forms` WHERE `docstatid` = '$docstatid' ");
                            if(mysqli_num_rows($qformlist) > 0){

                                while($rformlist = mysqli_fetch_array($qformlist, MYSQLI_ASSOC)){
                                    $formlist_path = $rformlist['path'];
                                    $formlistid    = $rformlist['formid'];
                                    unlink($output_dir.$formlist_path); 

                                    mysqli_query($db," DELETE FROM `tbl_forms` WHERE `formid` = '$formlistid' ");
                                }
                             
                            }

                        }

                        $fileName  = $parts["filename"].'_'.date("YmdGis"). "." . $extension;
                        $formtitle = $parts["filename"]. "." .$extension;
                        move_uploaded_file($_FILES["attachform"]["tmp_name"][$index],$output_dir.$fileName);

                        $qform = $db->prepare("
                                INSERT INTO
                                    `tbl_forms`
                                    (
                                    `docid`,
                                    `docstatid`,
                                    `title`,
                                    `path`,
                                    `created_by`
                                    )
                                VALUES
                                    (?, ?, ?, ?, ?)
                                ");
                        $qform->bind_param("iissi", 
                                    $docid,
                                    $docstatid,
                                    $formtitle,
                                    $fileName,
                                    $userid
                                );
                        $qform->execute();  

                    }

                }

            }


        }


        if(isset($_FILES["attach_hl"])){ 

            if($_FILES['attach_hl']['size'] > 0){

                $output_dir = "../histolog/";

                $hl_name = $_FILES["attach_hl"]["name"];
                $parts = pathinfo($hl_name);
                $extension = $parts["extension"];

                if( 20000000 < $_FILES["attach_hl"]["size"]  ){
                    $upld_err_msg .= $fileName." can not be uploaded! File is too large.";
                }else if( ! ( in_array($extension, $allowedExts ) ) ){
                    $upld_err_msg .= $fileName." can not be uploaded! Invalid file type.";
                }else if( ! ( in_array( $_FILES["attach_hl"]["type"], $allowedMimeTypes ) ) ) {
                    $upld_err_msg .= $fileName." can not be uploaded! Invalid file type.";
                }else{  


                    $q_hl_list = mysqli_query($db," SELECT `histlogid`,`path` FROM `tbl_histlog` WHERE `docstatid` = '$docstatid' ");
                    if(mysqli_num_rows($q_hl_list) > 0){

                        while($r_hl_list = mysqli_fetch_array($q_hl_list, MYSQLI_ASSOC)){
                            $hl_path    = $r_hl_list['path'];
                            $hl_listid  = $r_hl_list['histlogid'];
                            unlink($output_dir.$hl_path); 

                            mysqli_query($db," DELETE FROM `tbl_histlog` WHERE `histlogid` = '$hl_listid' ");
                        }                

                    }

                    $fileName   = $parts["filename"] .'_'. date("YmdGis"). "." . $extension;
                    $file_title = $parts["filename"]. "." . $extension;
                    move_uploaded_file($_FILES["attach_hl"]["tmp_name"],$output_dir.$fileName);

                    $qstmtdoc = $db->prepare("
                            INSERT INTO
                                `tbl_histlog`
                                (
                                `docid`,
                                `docstatid`,
                                `title`,
                                `path`,
                                `created_by`
                                )
                            VALUES
                                (?, ?, ?, ?, ?)
                            ");
                    $qstmtdoc->bind_param("iissi", 
                                $docid,
                                $docstatid,
                                $file_title,
                                $fileName,
                                $userid
                            );
                    $qstmtdoc->execute();  
                

                }

            }

        }


        if(isset($doctypeid)){

            if($doctypeid == '3'){

                if(isset($offid)){

                    foreach($offid as $index=>$val){

                        $qdocaud = mysqli_query($db," SELECT `officeid` FROM `tbl_docaudience` WHERE `docid` = '$docid' AND `officeid` = '$val' ");

                        if(mysqli_num_rows($qdocaud) == 0)
                         mysqli_query($db," INSERT INTO `tbl_docaudience` (`docid`,`officeid`) VALUES ('$docid','$val') ");

                         
                    }

                }
                
            }

        }

        print $upld_err_msg;
            

        if($slct_dcc_mem == '0')
        $slct_dcc_mem = null; 

        if(trim($dcc_mem_date_give) == '')
        $dcc_mem_date_give = null; 
          
        if(trim($dcc_mem_date_return) == '')
        $dcc_mem_date_return = null; 


        if($slct_dcc_chair == '0')
        $slct_dcc_chair = null; 

        if(trim($dcc_chair_date_give) == '')
        $dcc_chair_date_give = null; 

        if(trim($dcc_chair_date_return) == '')
        $dcc_chair_date_return = null; 


        if(trim($qmr_name) == '')
        $qmr_name = null;

        if(trim($qmr_date_give) == '')
        $qmr_date_give = null;

        if(trim($qmr_date_return) == '')
        $qmr_date_return = null;


        if(trim($approve_name) == '')
        $approve_name = null;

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
                    `dccmemid`            = ?,
                    `dcc_mem_date_give`   = ?,
                    `dcc_mem_date_return` = ?,
                    `dcc_chair_id`        = ?,
                    `dcc_chair_give`      = ?,
                    `dcc_chair_return`    = ?,
                    `qmr_name`            = ?,
                    `qmr_date_give`       = ?,
                    `qmr_date_return`     = ?,
                    `approve_name`        = ?,
                    `approve_date_give`   = ?,
                    `approve_date_return` = ?,
                    `is_date_retroactive` = ?,
                    `state_evid`          = ?,
                    `doc_amend_prep_date` = ?,
                    `doc_hist_log_date`   = ?,
                    `masterdate`          = ?,
                    `doc_upload_date`     = ?

                WHERE 
                    `docstatid` = ?               
                ");   
        $stmt->bind_param("ississssssssssssssi", 
                    $slct_dcc_mem
                    ,$dcc_mem_date_give
                    ,$dcc_mem_date_return
                    ,$slct_dcc_chair
                    ,$dcc_chair_date_give
                    ,$dcc_chair_date_return
                    ,$qmr_name
                    ,$qmr_date_give
                    ,$qmr_date_return
                    ,$approve_name
                    ,$approve_date_give
                    ,$approve_date_return
                    ,$retroactive_date
                    ,$state_evid
                    ,$doc_amend_prep
                    ,$doc_hist_date
                    ,$doc_master_date
                    ,$doc_upload_date   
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
        $dcc_mem_rto_type == null;


        if(trim($rto_dcc_chair_date_give) == '')
        $rto_dcc_chair_date_give = null;

        if(trim($rto_dcc_chair_date_return) == '')
        $rto_dcc_chair_date_return = null;

        if(trim($rto_dcc_chair_reason) == '')
        $rto_dcc_chair_reason = null;

        if(trim($dcc_chair_rto_ld) == '')
        $dcc_chair_rto_ld = null;

        if(!isset($dcc_chair_rto_type))
        $dcc_chair_rto_type == null;

        if(trim($rto_qmr_date_give) == '')
        $rto_qmr_date_give = null;

        if(trim($rto_qmr_date_return) == '')
        $rto_qmr_date_return = null;

        if(trim($rto_qmr_reason) == '')
        $rto_qmr_reason = null;

        if(trim($rto_qmr_ld) == '')
        $rto_qmr_ld = null;

        if(!isset($rto_qmr_type))
        $rto_qmr_type == null;



        if(trim($rto_approve_date_give) == '')
        $rto_approve_date_give = null;

        if(trim($rto_approve_date_return) == '')
        $rto_approve_date_return = null;

        if(trim($rto_approve_reason) == '')
        $rto_approve_reason = null;

        if(trim($rto_approve_ld) == '')
        $rto_approve_ld = null;

        if(!isset($rto_approve_type))
        $rto_approve_type == null;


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
                        `dcc_mem_rto_updated_by`   = ?,
                        `dcc_mem_rto_updated_at`   = ?,

                        `dcc_chair_rto_date_give`   = ?,
                        `dcc_chair_rto_date_return` = ?,
                        `dcc_chair_rto_reason`      = ?,
                        `dcc_chair_rto_last_date`   = ?,
                        `dcc_chair_rto_type`        = ?,
                        `dcc_chair_rto_updated_by`  = ?,
                        `dcc_chair_rto_updated_at`  = ?,

                        `qmr_rto_date_give`         = ?,
                        `qmr_rto_date_return`       = ?,
                        `qmr_rto_reason`            = ?,
                        `qmr_rto_last_date`         = ?,
                        `qmr_rto_type`              = ?,
                        `qmr_rto_updated_by`        = ?,
                        `qmr_rto_updated_at`        = ?,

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

            $stmt->bind_param("sssssissssssissssssissssssisi", 
                        $rto_dcc_mem_date_give
                        ,$rto_dcc_mem_date_return
                        ,$rto_dcc_mem_reason
                        ,$dcc_mem_rto_ld
                        ,$dcc_mem_rto_type
                        ,$userid
                        ,$datenow
                        ,$rto_dcc_chair_date_give
                        ,$rto_dcc_chair_date_return
                        ,$rto_dcc_chair_reason
                        ,$dcc_chair_rto_ld
                        ,$dcc_chair_rto_type
                        ,$userid
                        ,$datenow
                        ,$rto_qmr_date_give
                        ,$rto_qmr_date_return
                        ,$rto_qmr_reason
                        ,$rto_qmr_ld
                        ,$rto_qmr_type
                        ,$userid
                        ,$datenow
                        ,$rto_approve_date_give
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

                            ,`dcc_mem_rto_date_give`    
                            ,`dcc_mem_rto_date_return`  
                            ,`dcc_mem_rto_reason` 
                            ,`dcc_mem_rto_last_date`
                            ,`dcc_mem_rto_type`
                            ,`dcc_mem_rto_created_by`  

                            ,`dcc_chair_rto_date_give`  
                            ,`dcc_chair_rto_date_return` 
                            ,`dcc_chair_rto_reason`   
                            ,`dcc_chair_rto_last_date`
                            ,`dcc_chair_rto_type`
                            ,`dcc_chair_rto_created_by`

                            ,`qmr_rto_date_give`        
                            ,`qmr_rto_date_return`      
                            ,`qmr_rto_reason`   
                            ,`qmr_rto_last_date`
                            ,`qmr_rto_type`
                            ,`qmr_rto_created_by`

                            ,`approve_rto_date_give`     
                            ,`approve_rto_date_return`  
                            ,`approve_rto_date_reason`
                            ,`approve_rto_last_date`
                            ,`approve_rto_type`
                            ,`approve_rto_created_by`

                            ,`created_by`
                            )
                    VALUES( ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,? ) 
                     
                    "); 

            $stmt->bind_param("isssssisssssisssssisssssii", 
                        $docstatid
                        ,$rto_dcc_mem_date_give
                        ,$rto_dcc_mem_date_return
                        ,$rto_dcc_mem_reason
                        ,$dcc_mem_rto_ld
                        ,$dcc_mem_rto_type
                        ,$userid
                        ,$rto_dcc_chair_date_give
                        ,$rto_dcc_chair_date_return
                        ,$rto_dcc_chair_reason
                        ,$dcc_chair_rto_ld
                        ,$dcc_chair_rto_type
                        ,$userid
                        ,$rto_qmr_date_give
                        ,$rto_qmr_date_return
                        ,$rto_qmr_reason
                        ,$rto_qmr_ld
                        ,$rto_qmr_type
                        ,$userid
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
        $dcc_mem_rto_type == null;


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
                        `dcc_mem_rto_updated_by`   = ?,
                        `dcc_mem_rto_updated_at`   = ?

                    WHERE 
                        `docstatid` = ?               
                    "); 

            $stmt->bind_param("sssssisi", 
                        $rto_dcc_mem_date_give
                        ,$rto_dcc_mem_date_return
                        ,$rto_dcc_mem_reason
                        ,$dcc_mem_rto_ld
                        ,$dcc_mem_rto_type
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
                            ,`dcc_mem_rto_created_by`  
                            ,`created_by`
                            )
                    VALUES( ?,?,?,?,?,?,?,? ) 
                     
                    "); 

            $stmt->bind_param("isssssii", 
                        $docstatid
                        ,$rto_dcc_mem_date_give
                        ,$rto_dcc_mem_date_return
                        ,$rto_dcc_mem_reason
                        ,$dcc_mem_rto_ld
                        ,$dcc_mem_rto_type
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
        $dcc_chair_rto_type == null;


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
                        `dcc_chair_rto_updated_by`  = ?,
                        `dcc_chair_rto_updated_at`  = ?

                    WHERE 
                        `docstatid` = ?               
                    "); 

            $stmt->bind_param("sssssisi", 

                        ,$rto_dcc_chair_date_give
                        ,$rto_dcc_chair_date_return
                        ,$rto_dcc_chair_reason
                        ,$dcc_chair_rto_ld
                        ,$dcc_chair_rto_type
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
                            ,`dcc_chair_rto_created_by`
                            ,`created_by`
                            )
                    VALUES( ?,?,?,?,?,?,?,? ) 
                     
                    "); 

            $stmt->bind_param("isssssii", 
                        $docstatid
                        ,$rto_dcc_chair_date_give
                        ,$rto_dcc_chair_date_return
                        ,$rto_dcc_chair_reason
                        ,$dcc_chair_rto_ld
                        ,$dcc_chair_rto_type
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
        $rto_qmr_type == null;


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
                        `qmr_rto_updated_by`        = ?,
                        `qmr_rto_updated_at`        = ?

                    WHERE 
                        `docstatid` = ?               
                    "); 

            $stmt->bind_param("sssssisi", 
                        ,$rto_qmr_date_give
                        ,$rto_qmr_date_return
                        ,$rto_qmr_reason
                        ,$rto_qmr_ld
                        ,$rto_qmr_type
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
                            ,`qmr_rto_created_by`
                            ,`created_by`
                            )
                    VALUES( ?,?,?,?,?,?,?,? ) 
                     
                    "); 

            $stmt->bind_param("isssssii", 
                        $docstatid
                        ,$rto_qmr_date_give
                        ,$rto_qmr_date_return
                        ,$rto_qmr_reason
                        ,$rto_qmr_ld
                        ,$rto_qmr_type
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
        $rto_approve_type == null;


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
                        ,$rto_approve_date_give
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