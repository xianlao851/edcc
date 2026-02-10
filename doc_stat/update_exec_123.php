<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

extract($_POST);
include '../connect.php';

$userid = $_SESSION['userid'];
$datenow = date('Y-m-d H:i:s');

/*
if(isset($fl_fileid)){

    foreach($fl_fileid AS $key => $fileid){

        $file_fullname = $flname[$key];
        $file_remarks  = $flremarks[$key];
        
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

}

if(isset($frm_formid)){

    foreach($frm_formid AS $keyf => $formid){

        $form_fullname = $frmname[$keyf];
        $form_remarks  = $frmremarks[$keyf];
        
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

*/

if(isset($chkbx_fl_p)){
    foreach($chkbx_fl_p as $index => $val){
       
        $fl_p_stat = 'P';

        $stmt = $db->prepare("
                UPDATE
                     `tbl_document_filehisto`  
                SET
                    `status` = ?
                WHERE 
                    `filehistid` = ?               
                ");   

        $stmt->bind_param("si", 
                $fl_p_stat,
                $val               
                );

        $stmt->execute();      

    }
}

if(isset($chkbx_fl_a)){
    foreach($chkbx_fl_a as $index => $val){
       
        $fl_a_stat = 'A';

        $stmt = $db->prepare("
                UPDATE
                     `tbl_document_filehisto`  
                SET
                    `status` = ?
                WHERE 
                    `filehistid` = ?               
                ");   

        $stmt->bind_param("si", 
                $fl_a_stat,
                $val               
                );

        $stmt->execute();      

    }
}


if(isset($chkbx_frm_p)){
    foreach($chkbx_frm_p as $index => $val){
       
        $frm_p_stat = 'P';

        $stmt = $db->prepare("
                UPDATE
                     `tbl_forms`  
                SET
                    `status` = ?
                WHERE 
                    `formid` = ?               
                ");   

        $stmt->bind_param("si", 
                $frm_p_stat,
                $val               
                );

        $stmt->execute();      

    }
}

if(isset($chkbx_frm_a)){
    foreach($chkbx_frm_a as $index => $val){
       
        $frm_a_stat = 'A';

        $stmt = $db->prepare("
                UPDATE
                     `tbl_forms`  
                SET
                    `status` = ?
                WHERE 
                    `formid` = ?               
                ");   

        $stmt->bind_param("si", 
                $frm_a_stat,
                $val               
                );

        $stmt->execute();      

    }
}


if(isset($chkbx_rhl_p)){
    foreach($chkbx_rhl_p as $index => $val){
       
        $rhl_p_stat = 'P';

        $stmt = $db->prepare("
                UPDATE
                     `tbl_histlog`  
                SET
                    `status` = ?
                WHERE 
                    `histlogid` = ?               
                ");   

        $stmt->bind_param("si", 
                $rhl_p_stat,
                $val               
                );

        $stmt->execute();      

    }
}

if(isset($chkbx_rhl_a)){
    foreach($chkbx_rhl_a as $index => $val){
       
        $rhl_a_stat = 'A';

        $stmt = $db->prepare("
                UPDATE
                     `tbl_histlog`  
                SET
                    `status` = ?
                WHERE 
                    `histlogid` = ?               
                ");   

        $stmt->bind_param("si", 
                $rhl_a_stat,
                $val               
                );

        $stmt->execute();      

    }
}

if(isset($chkbx_yes)){

    $pia_yesno = 'Y';
    foreach($chkbx_yes as $yindex => $ypiadocid){

        mysqli_query($db," 
            UPDATE 
                `tbl_pia_docstat` 
            SET 
                `pia_yes_no`    = '$pia_yesno',
                `updated_by`   = '$userid',
                `updated_at`   = NOW()
            WHERE 
                `piadocid`    = '$ypiadocid' ");

    }

} 

if(isset($chkbx_no)){

    $pia_yesno = 'N';
    foreach($chkbx_no as $nindex => $npiadocid){

        mysqli_query($db," 
            UPDATE 
                `tbl_pia_docstat` 
            SET 
                `pia_yes_no`    = '$pia_yesno',
                `updated_by`   = '$userid',
                `updated_at`   = NOW()
            WHERE 
                `piadocid`    = '$npiadocid' ");

    }

}  

if($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '1'){


        if(trim($datereq) == '')
        $datereq = null; 

        $document_code = null;
        if(trim($doccode) != ''){

            $document_code = $doccode;

            $stmt = $db->prepare("
                    UPDATE
                        `tbl_document`
                    SET
                        `code` = ?
                    WHERE
                        `docid` = ?
                    ");
            $stmt->bind_param("si", 
                        $document_code
                        ,$docid
                    );
            $stmt->execute();  


        }
        
        $stmt = $db->prepare("
                UPDATE
                    `tbl_doc_stat`
                SET
                    `doctypeid`    = ?,
                    `catid`        = ?,
                    `category`     = ?,
                    `docno`        = ?,
                    `doccode`      = ?,
                    `doctitle`     = ?,
                    `author`       = ?,
                    `initiator`    = ?,
                    `det_of_req`   = ?,
                    `justification`= ?,
                    `datesubmit`   = ?,
                    `stat`         = ?,
                    `updated_by`   = ?,
                    `updated_at`   = ?
                WHERE
                    `docstatid` = ?
                ");
        $stmt->bind_param("iissssssssssisi", 
                    $scltdoctype
                    ,$scltdoccat
                    ,$doccat
                    ,$doc_id_no
                    ,$document_code
                    ,$doctitle
                    ,$docauthors
                    ,$initiator
                    ,$detreq
                    ,$justify
                    ,$datereq
                    ,$docstatus
                    ,$userid
                    ,$datenow
                    ,$docstatid
                );
        $stmt->execute();  

        /*
        mysqli_query($db," 
            UPDATE 
                `tbl_doc_stat` 
            SET 
                `doctypeid`    = '$scltdoctype',
                `catid`        = '$scltdoccat',
                `category`     = '$doccat',
                `doccode`      = '$document_code',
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
        */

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

                    /*
                    $qfilelist = mysqli_query($db," SELECT `filehistid`,`filename` FROM `tbl_document_filehisto` WHERE `docstatid` = '$docstatid' ");
                    if(mysqli_num_rows($qfilelist) > 0){

                        while($rfilelist = mysqli_fetch_array($qfilelist, MYSQLI_ASSOC)){
                            $filelist_path = $rfilelist['filename'];
                            $filelistid    = $rfilelist['filehistid'];
                            unlink($output_dir.$filelist_path); 

                            mysqli_query($db," DELETE FROM `tbl_document_filehisto` WHERE `filehistid` = '$filelistid' ");
                        }                

                    }*/

                    mysqli_query($db," UPDATE `tbl_document_filehisto` SET `status` = 'I' WHERE `docstatid` = '$docstatid' ");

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

                            /*
                            $qformlist = mysqli_query($db," SELECT `formid`,`path` FROM `tbl_forms` WHERE `docstatid` = '$docstatid' ");
                            if(mysqli_num_rows($qformlist) > 0){

                                while($rformlist = mysqli_fetch_array($qformlist, MYSQLI_ASSOC)){
                                    $formlist_path = $rformlist['path'];
                                    $formlistid    = $rformlist['formid'];
                                    unlink($output_dir.$formlist_path); 

                                    mysqli_query($db," DELETE FROM `tbl_forms` WHERE `formid` = '$formlistid' ");
                                }
                             
                            }*/

                            mysqli_query($db," UPDATE `tbl_forms` SET `status` = 'I' WHERE `docstatid` = '$docstatid' ");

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

                    mysqli_query($db," UPDATE `tbl_histlog` SET `status` = 'I' WHERE `docstatid` = '$docstatid' ");

                    /*
                    $q_hl_list = mysqli_query($db," SELECT `histlogid`,`path` FROM `tbl_histlog` WHERE `docstatid` = '$docstatid' ");
                    if(mysqli_num_rows($q_hl_list) > 0){

                        while($r_hl_list = mysqli_fetch_array($q_hl_list, MYSQLI_ASSOC)){
                            $hl_path    = $r_hl_list['path'];
                            $hl_listid  = $r_hl_list['histlogid'];
                            unlink($output_dir.$hl_path); 

                            mysqli_query($db," DELETE FROM `tbl_histlog` WHERE `histlogid` = '$hl_listid' ");
                        }                

                    }
                    */

                    $hl_title = $parts["filename"]. "." . $extension;
                    $hl_name = $parts["filename"] .'_'. date("YmdGis"). "." . $extension;
                    move_uploaded_file($_FILES["attach_hl"]["tmp_name"],$output_dir.$hl_name);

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
                                $hl_title,
                                $hl_name,
                                $userid
                            );
                    $qstmtdoc->execute();  
                

                }

            }

        }



        if(isset($_FILES["attachpiaform"])){ 

            if($_FILES['attachpiaform']['size'] > 0){

                $output_dir = "../piaform/";

                $pia_name = $_FILES["attachpiaform"]["name"];
                $parts = pathinfo($pia_name);
                $extension = $parts["extension"];

                if( 20000000 < $_FILES["attachpiaform"]["size"]  ){
                    $upld_err_msg .= $pia_name." can not be uploaded! File is too large.";
                }else if( ! ( in_array($extension, $allowedExts ) ) ){
                    $upld_err_msg .= $pia_name." can not be uploaded! Invalid file type.";
                }else if( ! ( in_array( $_FILES["attachpiaform"]["type"], $allowedMimeTypes ) ) ) {
                    $upld_err_msg .= $pia_name." can not be uploaded! Invalid file type.";
                }else{  

                    mysqli_query($db," UPDATE `tbl_pia_file` SET `status` = 'I' WHERE `docstatid` = '$docstatid' ");


                    $pia_name = $parts["filename"] .'_'. date("YmdGis"). "." . $extension;
                    $pia_title = $parts["filename"]. "." . $extension;
                   
                    move_uploaded_file($_FILES["attachpiaform"]["tmp_name"],$output_dir.$pia_name);  

                        $qstmtdoc = $db->prepare("
                                INSERT INTO
                                    `tbl_pia_file`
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
                                    $pia_title,
                                    $pia_name,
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
            
        /*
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
                    `state_evid`          = ?

                WHERE 
                    `docstatid` = ?               
                ");   
        $stmt->bind_param("ississssssssssi", 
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
                    ,$docstatid            
                );

        $stmt->execute();  

        */


}?>