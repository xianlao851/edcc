<?php
session_start();
if(!isset($_SESSION['userid'])){
header("Location: ../ ");
}else{

include '../connect.php';
extract($_POST);    

$userid = $_SESSION['userid'];

$datenow = date('Y-m-d H:i:s');

if(trim($datereq) == '')
$datereq = null; 

if($docstatus == 'N'){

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
            `updated_by`   = '$userid',
            `updated_at`   = NOW()
        WHERE `docstatid`    = '$docstatid' ");

    /*
    if($scltdoccat == '2' || $scltdoccat == '4'){


            if(isset($chkbx_yes_new)){

                $pia_yesno = 'Y';
                foreach($chkbx_yes_new as $yindex => $y_pia_id){

                    $qpiasort = mysqli_query($db," SELECT `sorting` FROM `tbl_pia_question` WHERE `pia_id` = '$y_pia_id' ");
                    $rpiasort = mysqli_fetch_array($qpiasort, MYSQLI_ASSOC);            
                    $ypiasort = $rpiasort['sorting'];

                    $qstmtdoc = $db->prepare("
                            INSERT INTO 
                                 `tbl_pia_docstat`
                                    (
                                    `pia_id`,
                                    `docstatid`,
                                    `pia_yes_no`,
                                    `sorting`,
                                    `created_by`
                                     ) 
                            VALUES 
                                ( ?,?,?,?,? ) 
                            ");


                    $qstmtdoc->bind_param("iissi", 
                                $y_pia_id,
                                $docstatid,
                                $pia_yesno,
                                $ypiasort,
                                $userid
                            );
                    
                    $qstmtdoc->execute(); 

                }
            }

            if(isset($chkbx_no_new)){

                $pia_yesno = 'N';
                foreach($chkbx_no_new as $nindex => $npia_id){

                    $qpiasort = mysqli_query($db," SELECT `sorting` FROM `tbl_pia_question` WHERE `pia_id` = '$npia_id' ");
                    $rpiasort = mysqli_fetch_array($qpiasort, MYSQLI_ASSOC);            
                    $npiasort = $rpiasort['sorting'];

                    $qstmtdoc = $db->prepare("
                            INSERT INTO 
                                 `tbl_pia_docstat`
                                    (
                                    `pia_id`,
                                    `docstatid`,
                                    `pia_yes_no`,
                                    `sorting`,
                                    `created_by`
                                     ) 
                            VALUES 
                                ( ?,?,?,?,? ) 
                            ");


                    $qstmtdoc->bind_param("iissi", 
                                $npia_id,
                                $docstatid,
                                $pia_yesno,
                                $npiasort,
                                $userid
                            );
                    
                    $qstmtdoc->execute(); 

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

    }*/


}else if($docstatus == 'R' ){
    

    mysqli_query($db," 
        UPDATE 
            `tbl_doc_stat` 
        SET 
            `author`       = '$docauthors',
            `noOfRev`      = '$revno',
            `initiator`    = '$initiator',
            `det_of_req`   = '$detreq',
            `justification`= '$justify',
            `datesubmit`   = '$datereq',
            `updated_by`   = '$userid',
            `updated_at`   = NOW()
        WHERE 
            `docstatid`    = '$docstatid' ");

    /*
    if($scltdoccat == '2' || $scltdoccat == '4'){


            if(isset($chkbx_yes_new)){

                $pia_yesno = 'Y';
                foreach($chkbx_yes_new as $yindex => $y_pia_id){

                    $qpiasort = mysqli_query($db," SELECT `sorting` FROM `tbl_pia_question` WHERE `pia_id` = '$y_pia_id' ");
                    $rpiasort = mysqli_fetch_array($qpiasort, MYSQLI_ASSOC);            
                    $ypiasort = $rpiasort['sorting'];

                    $qstmtdoc = $db->prepare("
                            INSERT INTO 
                                 `tbl_pia_docstat`
                                    (
                                    `pia_id`,
                                    `docstatid`,
                                    `pia_yes_no`,
                                    `sorting`,
                                    `created_by`
                                     ) 
                            VALUES 
                                ( ?,?,?,?,? ) 
                            ");


                    $qstmtdoc->bind_param("iissi", 
                                $y_pia_id,
                                $docstatid,
                                $pia_yesno,
                                $ypiasort,
                                $userid
                            );
                    
                    $qstmtdoc->execute(); 

                }
            }

            if(isset($chkbx_no_new)){

                $pia_yesno = 'N';
                foreach($chkbx_no_new as $nindex => $npia_id){

                    $qpiasort = mysqli_query($db," SELECT `sorting` FROM `tbl_pia_question` WHERE `pia_id` = '$npia_id' ");
                    $rpiasort = mysqli_fetch_array($qpiasort, MYSQLI_ASSOC);            
                    $npiasort = $rpiasort['sorting'];

                    $qstmtdoc = $db->prepare("
                            INSERT INTO 
                                 `tbl_pia_docstat`
                                    (
                                    `pia_id`,
                                    `docstatid`,
                                    `pia_yes_no`,
                                    `sorting`,
                                    `created_by`
                                     ) 
                            VALUES 
                                ( ?,?,?,?,? ) 
                            ");


                    $qstmtdoc->bind_param("iissi", 
                                $npia_id,
                                $docstatid,
                                $pia_yesno,
                                $npiasort,
                                $userid
                            );
                    
                    $qstmtdoc->execute(); 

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

    }*/


}else if($docstatus == 'D'){


        mysqli_query($db," 
            UPDATE 
                `tbl_doc_stat` 
            SET 
                `author`       = '$docauthors',
                `initiator`    = '$initiator',
                `det_of_req`   = '$detreq',
                `justification`= '$justify',
                `datesubmit`   = '$datereq',
                `updated_by`   = '$userid',
                `updated_at`   = NOW()
            WHERE 
                `docstatid`    = '$docstatid' ");
    

}


function clean_fname($string) {
   // Replaces all spaces with hyphens.
   $string = str_replace(' ', '_', $string); 
   
   // Removes special chars.
   //$string = preg_replace('/[^A-Za-z0-9\-]/', '', $string);

   // Replaces multiple hyphens with single one.
   //return preg_replace('/_+/', '_', $string); 
   return preg_replace('/[^A-Za-z0-9\-_]/', '', $string);
}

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
            $upld_err_msg .= $fileName." can not be uploaded! Invalid file type.";
        }else{  

            mysqli_query($db," UPDATE `tbl_document_filehisto` SET `status` = 'I' WHERE `docstatid` = '$docstatid' ");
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

            $tmp_file_name = $parts["filename"].'_'.date("YmdGis");
            $fileName = clean_fname($tmp_file_name).".".$extension;
            $file_title = clean_fname($parts["filename"]). "." . $extension;
           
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

        //if(intval($total_form_count) > 0)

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

                    $tmp_form_name = $parts["filename"].'_'.date("YmdGis");
                    $fileName = clean_fname($tmp_form_name).".".$extension;
                    $formtitle = clean_fname($parts["filename"]). "." . $extension;

                    //$fileName  = $parts["filename"].'_'.date("YmdGis"). "." . $extension;
                    //$formtitle = $parts["filename"]. "." .$extension;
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


        #print $upld_form_err_msg;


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


            $tmp_hl_name = $parts["filename"].'_'.date("YmdGis");
            $hl_name = clean_fname($tmp_hl_name).".".$extension;
            $hl_title = clean_fname($parts["filename"]). "." . $extension;            

            //$hl_title = $parts["filename"]. "." . $extension;
            //$hl_name = $parts["filename"] .'_'. date("YmdGis"). "." . $extension;
            move_uploaded_file($_FILES["attach_hl"]["tmp_name"],$output_dir.$hl_name);

            /*
            if(isset($hl_id)){

                if(trim($hltitle) != '')
                $hl_title = $hltitle;

                $qhl = mysqli_query($db," SELECT `title`, `path` FROM `tbl_histlog` WHERE `histlogid` = '$hl_id' ");
                $rhl = mysqli_fetch_array($qhl, MYSQLI_ASSOC);
                $form_path = $rhl['path'];
                unlink($output_dir.$form_path);

                $qstmtdoc = $db->prepare("
                        UPDATE
                            `tbl_histlog`
                        SET
                            `title` = ?,
                            `path`   = ?,
                            `updated_by` = ?,
                            `updated_at` = ?
                        WHERE
                            `histlogid` = ?
                        ");
                $qstmtdoc->bind_param("ssisi", 
                            $hl_title,
                            $hl_name,
                            $userid,
                            $datenow,
                            $hl_id
                        );
                $qstmtdoc->execute();  


            }*/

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

            $tmp_pia_name = $parts["filename"].'_'.date("YmdGis");
            $pia_name = clean_fname($tmp_pia_name).".".$extension;
            $pia_title = clean_fname($parts["filename"]). "." . $extension;    

            //$pia_name = $parts["filename"] .'_'. date("YmdGis"). "." . $extension;
            //$pia_title = $parts["filename"]. "." . $extension;
           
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



/*
if(isset($_FILES["attachform"])){ 

    if($_FILES['attachform']['size'] > 0){

        $output_dir = "../forms/";

        $formName = $_FILES["attachform"]["name"];
        $parts = pathinfo($formName);
        $extension = $parts["extension"];

        if( 20000000 < $_FILES["attachform"]["size"]  ){
            print 'File upload did not save! File is too large.';
        }else if( ! ( in_array($extension, $allowedExts ) ) ){
            print 'File upload did not save! Invalid file type.';
        }else if( ! ( in_array( $_FILES["attachform"]["type"], $allowedMimeTypes ) ) ) {
            print 'File upload did not save! Invalid file type.';
        }else{  

            $form_title = $parts["filename"];

            $formName = $parts["filename"] .'_'. date("YmdGis"). "." . $extension;
            move_uploaded_file($_FILES["attachform"]["tmp_name"],$output_dir.$formName);

            if(isset($formid)){

                if(trim($formtitle) != '')
                $form_title = $formtitle;

                $qform = mysqli_query($db," SELECT `title`, `path` FROM `tbl_forms` WHERE `formid` = '$formid' ");
                $rform = mysqli_fetch_array($qform, MYSQLI_ASSOC);
                $form_path = $rform['path'];
                unlink($output_dir.$form_path);

                $qstmtdoc = $db->prepare("
                        UPDATE
                            `tbl_forms`
                        SET
                            `title` = ?,
                            `path`   = ?,
                            `updated_by` = ?,
                            `updated_at` = ?
                        WHERE
                            `formid` = ?
                        ");
                $qstmtdoc->bind_param("ssisi", 
                            $form_title,
                            $formName,
                            $userid,
                            $datenow,
                            $formid
                        );
                $qstmtdoc->execute();  


            }else{

                $qstmtdoc = $db->prepare("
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
                $qstmtdoc->bind_param("iissi", 
                            $docid,
                            $docstatid,
                            $form_title,
                            $formName,
                            $userid
                        );
                $qstmtdoc->execute();  

            }


        }

    }else{

        if(isset($formid)){
            
            $qform = mysqli_query($db," SELECT `title` FROM `tbl_forms` WHERE `formid` = '$formid' ");
            $rform = mysqli_fetch_array($qform, MYSQLI_ASSOC);

            if(trim($formtitle) != ''){

                if($formtitle != $rform['title']){

                    $qstmtdoc = $db->prepare("
                            UPDATE
                                `tbl_forms`
                            SET
                                `title` = ?,
                                `updated_by` = ?,
                                `updated_at` = ?
                            WHERE
                                `formid` = ?
                            ");
                    $qstmtdoc->bind_param("sisi", 
                                $formtitle,
                                $userid,
                                $datenow,
                                $formid
                            );
                    $qstmtdoc->execute();                      
                }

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
            print 'File upload did not save! File is too large.';
        }else if( ! ( in_array($extension, $allowedExts ) ) ){
            print 'File upload did not save! Invalid file type.';
        }else if( ! ( in_array( $_FILES["attach_hl"]["type"], $allowedMimeTypes ) ) ) {
            print 'File upload did not save! Invalid file type.';
        }else{  

            $hl_title = $parts["filename"];

            $hl_name = $parts["filename"] .'_'. date("YmdGis"). "." . $extension;
            move_uploaded_file($_FILES["attach_hl"]["tmp_name"],$output_dir.$hl_name);

            if(isset($hl_id)){

                if(trim($hltitle) != '')
                $hl_title = $hltitle;

                $qhl = mysqli_query($db," SELECT `title`, `path` FROM `tbl_histlog` WHERE `histlogid` = '$hl_id' ");
                $rhl = mysqli_fetch_array($qhl, MYSQLI_ASSOC);
                $form_path = $rhl['path'];
                unlink($output_dir.$form_path);

                $qstmtdoc = $db->prepare("
                        UPDATE
                            `tbl_histlog`
                        SET
                            `title` = ?,
                            `path`   = ?,
                            `updated_by` = ?,
                            `updated_at` = ?
                        WHERE
                            `histlogid` = ?
                        ");
                $qstmtdoc->bind_param("ssisi", 
                            $hl_title,
                            $hl_name,
                            $userid,
                            $datenow,
                            $hl_id
                        );
                $qstmtdoc->execute();  


            }else{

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

    }else{

        if(isset($hl_id)){
            
            $qhl = mysqli_query($db," SELECT `title` FROM `tbl_histlog` WHERE `histlogid` = '$hl_id' ");
            $rhl = mysqli_fetch_array($qhl, MYSQLI_ASSOC);

            if(trim($hltitle) != ''){

                if($hltitle != $rhl['title']){

                    $qstmtdoc = $db->prepare("
                            UPDATE
                                `tbl_histlog`
                            SET
                                `title` = ?,
                                `updated_by` = ?,
                                `updated_at` = ?
                            WHERE
                                `histlogid` = ?
                            ");
                    $qstmtdoc->bind_param("sisi", 
                                $hltitle,
                                $userid,
                                $datenow,
                                $hl_id
                            );
                    $qstmtdoc->execute();                      
                }

            }

        }

    }

}
*/

if(isset($doc_type_id)){

    if($doc_type_id == '3'){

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

mysqli_close($db);
}

?>
