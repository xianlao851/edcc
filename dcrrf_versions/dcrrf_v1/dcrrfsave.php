<?php
session_start();
if(!isset($_SESSION['userid'])){
header("Location: ../ ");
}else{

$userid = $_SESSION['userid'];
extract($_POST);

include '../connect.php';

$y = date('Y');

$qdocno = mysqli_query($db, "SELECT MAX(`docno`) AS `docno` FROM `tbl_doc_stat` WHERE `docno` LIKE '$y%' AND `status` = 'A'");
$rdocno = mysqli_fetch_array($qdocno, MYSQLI_ASSOC);

$gendocno = $y."-001";

if($rdocno['docno'] != null){

    $maxdocno = explode("-",$rdocno['docno']);
    $lastval  = floatval($maxdocno[1])+1; 
    $concatno = str_pad($lastval, 3, "0", STR_PAD_LEFT);
    $gendocno =  $y."-".$concatno;

}

if(trim($datereq) == '')
$datereq = null; 


    if($docstatus == 'R' || $docstatus == 'D'){


        if(isset($revno)){
            if(trim($revno) == '')
            $revno = null;        
        }else{
            $revno = null; 
        }    


        $stmt = $db->prepare("
                INSERT INTO 
                     `tbl_doc_stat`
                        (
                        `docid`, 
                        `doctypeid`,
                        `category`,
                        `officeid`,
                        `docno`,
                        `doccode`,
                        `doctitle`, 
                        `author`,
                        `noOfRev`, 
                        `initiator`,
                        `det_of_req`,
                        `justification`,
                        `datesubmit`,
                        `stat`,
                        `userid`,
                        `created_by`
                         ) 
                VALUES 
                    ( ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,? ) 
                ");



        $stmt->bind_param("iisissssisssssii", 
                    $scltdoc,
                    $doctypeid,
                    $doccat,
                    $officeid,
                    $gendocno,
                    $doccode,
                    $doctitle,
                    $docauthors,
                    $revno,
                    $initiator,
                    $detreq,
                    $justify,
                    $datereq,
                    $docstatus,
                    $userid,
                    $userid
                );
        
        $stmt->execute();
        $docstatid = mysqli_insert_id($db);

        $docid = $scltdoc;

        #print $docstatid;


    }else if($docstatus == 'N'){

        $stmt = $db->prepare("
                INSERT INTO 
                     `tbl_doc_stat`
                        (
                        `doctypeid`,
                        `catid`,
                        `category`,
                        `officeid`,
                        `docno`,
                        `doccode`,
                        `doctitle`, 
                        `author`,
                        `initiator`,
                        `det_of_req`,
                        `justification`,
                        `datesubmit`,
                        `stat`,
                        `userid`,
                        `created_by`
                         ) 
                VALUES 
                    ( ?,?,?,?,?,?,?,?,?,?,?,?,?,?,? ) 
                ");



        $stmt->bind_param("iisisssssssssii", 
                    $scltdoctype,
                    $scltdoccat,
                    $doccat,
                    $officeid,
                    $gendocno,
                    $doccode,
                    $doctitle,
                    $docauthors,
                    $initiator,
                    $detreq,
                    $justify,
                    $datereq,
                    $docstatus,
                    $userid,
                    $userid
                );
        
        $stmt->execute();

        $docstatid = mysqli_insert_id($db);

        $qstmtdoc = $db->prepare("
                INSERT INTO 
                     `tbl_document`
                        (
                        `doctypeid`,
                        `officeid`,
                        `title`,
                        `catid`,
                        `category`,
                        `author`,
                        `userid`

                         ) 
                VALUES 
                    ( ?,?,?,?,?,?,? ) 
                ");


        $qstmtdoc->bind_param("iisissi", 
                    $scltdoctype,
                    $officeid,
                    $doctitle,
                    $scltdoccat,
                    $doccat,
                    $docauthors,
                    $userid
                );
        
        $qstmtdoc->execute();  

        $docid = mysqli_insert_id($db);

        if($scltdoctype == '3'){
            foreach($offid as $index=>$val){
                
                //$qoff_aud = mysqli_query($db," SELECT `audid` FROM `tbl_docaudience` WHERE `docid` = '$docid' AND `officeid` = '$val' ");
                //if(mysqli_num_rows($qoff_aud) == 0)
                mysqli_query($db," INSERT INTO `tbl_docaudience` (`docid`,`officeid`) VALUES ('$docid','$val') "); 
            }
        }
        

        mysqli_query($db," UPDATE `tbl_doc_stat` SET `docid` = '$docid' WHERE `docstatid` = '$docstatid' ");
        #print $docstatid;

    }

    $upld_err_msg = '';

    $allowedExts = array("pdf"); 
    $allowedMimeTypes = array('application/pdf');

    if(isset($_FILES["attachment"])){ 

        if($_FILES['attachment']['size'] > 0){

            $output_dir = "../files/";

            $attach_name = $_FILES["attachment"]["name"];
            $parts = pathinfo($attach_name);
            $extension = $parts["extension"];

            if( 20000000 < $_FILES["attachment"]["size"]  ){
                $upld_err_msg .= $attach_name." can not be uploaded! File is too large.";
            }else if( ! ( in_array($extension, $allowedExts ) ) ){
                $upld_err_msg .= $attach_name." can not be uploaded! Invalid file type.";
            }else if( ! ( in_array( $_FILES["attachment"]["type"], $allowedMimeTypes ) ) ) {
                $upld_err_msg .= $attach_name." can not be uploaded! Invalid file type.";
            }else{  

                $fileName = $parts["filename"].'_'.date("YmdGis"). "." . $extension;
                $filetitle = $parts["filename"]. "." . $extension;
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
                            $filetitle,
                            $fileName,
                            $userid
                        );
                $qstmtdoc->execute();  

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
                $upld_err_msg .= $hl_name." can not be uploaded! File is too large.";
            }else if( ! ( in_array($extension, $allowedExts ) ) ){
                $upld_err_msg .= $hl_name." can not be uploaded! Invalid file type.";
            }else if( ! ( in_array( $_FILES["attach_hl"]["type"], $allowedMimeTypes ) ) ) {
                $upld_err_msg .= $hl_name." can not be uploaded! Invalid file type.";
            }else{  


                $fileName   = $parts["filename"] .'_'. date("YmdGis"). "." . $extension;
                $rhl_title = $parts["filename"]. "." . $extension;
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
                            $rhl_title,
                            $fileName,
                            $userid
                        );
                $qstmtdoc->execute();  
            

            }

        }

    }


    if(isset($_FILES["attachform"])){  

        
        $total_form_count = count($_FILES['attachform']['name']);

        for( $index = 0 ; $index < $total_form_count ; $index++ ) {

        //}

        //foreach( $_FILES["attachform"]["name"] as $index){

            if($_FILES['attachform']['size'][$index] > 0){

                $output_dir = "../forms/";

                $form_name = $_FILES["attachform"]["name"][$index];
                $parts = pathinfo($form_name);
                $extension = $parts["extension"];

                if( 20000000 < $_FILES["attachform"]["size"][$index]  ){
                    $upld_err_msg .= $form_name." can not be uploaded! File is too large.";
                }else if( ! ( in_array($extension, $allowedExts ) ) ){
                    $upld_err_msg .= $form_name." can not be uploaded! Invalid file type.";
                }else if( ! ( in_array( $_FILES["attachform"]["type"][$index], $allowedMimeTypes ) ) ) {
                    $upld_err_msg .= $form_name." can not be uploaded! Invalid file type.";
                }else{  

                    $fileName = $parts["filename"].'_'.date("YmdGis"). "." . $extension;
                    $formtitle = $parts["filename"]. "." . $extension;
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


if($upld_err_msg != ''){

     mysqli_query($db," DELETE FROM `tbl_doc_stat` WHERE `docstatid` = '$docstatid' ");
     mysqli_query($db," DELETE FROM `tbl_document` WHERE `docid` = '$docid' ");

     $upd_docid = null;
     //mysqli_query($db," UPDATE `tbl_doc_stat` SET `docid` = '$docid' WHERE `docstatid` = '$docstatid' ");

        // $qstmtdoc = $db->prepare("
        //         UPDATE
        //             `tbl_doc_stat`
        //         SET    
        //             `docid` = ?   
        //         WHERE
        //            `docstatid` = ? 
                    
        //         ");
        // $qstmtdoc->bind_param("ii", 
        //             $upd_docid,
        //             $docstatid
        //         );
        // $qstmtdoc->execute();  


}

print $upld_err_msg;

mysqli_close($db);
}

?>
