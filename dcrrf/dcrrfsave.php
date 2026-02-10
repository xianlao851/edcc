<?php
session_start();
if(!isset($_SESSION['userid'])){
header("Location: ../ ");
}else{

$userid = $_SESSION['userid'];
extract($_POST);

include '../connect.php';
    
    $gendocno = null;
    /*
	$y = date('Y');

	$qdocno = mysqli_query($db, "SELECT MAX(`docno`) AS `docno` FROM `tbl_doc_stat` WHERE `docno` LIKE '$y%' AND `status` = 'A'");
	$rdocno = mysqli_fetch_array($qdocno, MYSQLI_ASSOC);

	$gendocno = $y."-001";

	if($rdocno['docno'] != null){

	    $maxdocno = explode("-",$rdocno['docno']);
	    $lastval  = floatval($maxdocno[1])+1; 
	    $concatno = str_pad($lastval, 3, "0", STR_PAD_LEFT);
	    $gendocno =  $y."-".$concatno;

	}*/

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
                        `catid`,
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
                    ( ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,? ) 
                ");



        $stmt->bind_param("iiisissssisssssii", 
                    $scltdoc,
                    $doctypeid,
                    $scltdoccat,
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

        if($docstatus == 'R' && ($scltdoccat == '2' || $scltdoccat == '4')){

			if(isset($chkbx_yes)){

				$pia_yesno = 'Y';
	    		foreach($chkbx_yes as $yindex => $y_pia_id){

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


			if(isset($chkbx_no)){

				$pia_yesno = 'N';
	    		foreach($chkbx_no as $nindex => $npia_id){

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

        }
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
                        `code`,
                        `author`,
                        `userid`

                         ) 
                VALUES 
                    ( ?,?,?,?,?,?,?,? ) 
                ");


        $qstmtdoc->bind_param("iisisssi", 
                    $scltdoctype,
                    $officeid,
                    $doctitle,
                    $scltdoccat,
                    $doccat,
                    $doccode,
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

        if($scltdoccat == '2' || $scltdoccat == '4'){

			if(isset($chkbx_yes)){

				$pia_yesno = 'Y';
	    		foreach($chkbx_yes as $yindex => $y_pia_id){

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


			if(isset($chkbx_no)){
				$pia_yesno = 'N';
	    		foreach($chkbx_no as $nindex => $npia_id){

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

        }
        #print $docstatid;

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
      
                $tmp_file_name = $parts["filename"].'_'.date("YmdGis");
                $fileName = clean_fname($tmp_file_name).".".$extension;
                $filetitle = clean_fname($parts["filename"]). "." . $extension;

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


                $tmp_file_hl_name = $parts["filename"].'_'.date("YmdGis");
                $fileName = clean_fname($tmp_file_hl_name).".".$extension;
                $rhl_title = clean_fname($parts["filename"]). "." . $extension;

                //$fileName   = $parts["filename"] .'_'. date("YmdGis"). "." . $extension;
                //$rhl_title = $parts["filename"]. "." . $extension;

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

                    $tmp_fform_name = $parts["filename"].'_'.date("YmdGis");
                    $fileName = clean_fname($tmp_fform_name).".".$extension;
                    $formtitle = clean_fname($parts["filename"]). "." . $extension;

                    //$fileName = $parts["filename"].'_'.date("YmdGis"). "." . $extension;
                    //$formtitle = $parts["filename"]. "." . $extension;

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


    if(isset($_FILES["attachpiaform"])){ 

        if($_FILES['attachpiaform']['size'] > 0){

            $output_dir = "../piaform/";

            $pia_name = $_FILES["attachpiaform"]["name"];
            $parts    = pathinfo($pia_name);
            $extension = $parts["extension"];

            if( 20000000 < $_FILES["attachpiaform"]["size"]  ){
                $upld_err_msg .= $pia_name." can not be uploaded! File is too large.";
            }else if( ! ( in_array($extension, $allowedExts ) ) ){
                $upld_err_msg .= $pia_name." can not be uploaded! Invalid file type.";
            }else if( ! ( in_array( $_FILES["attachpiaform"]["type"], $allowedMimeTypes ) ) ) {
                $upld_err_msg .= $pia_name." can not be uploaded! Invalid file type.";
            }else{  


                $tmp_pia_name = $parts["filename"].'_'.date("YmdGis");
                $pia_formname = clean_fname($tmp_pia_name).".".$extension;
                $pia_title = clean_fname($parts["filename"]). "." . $extension;

                //$pia_formname   = $parts["filename"] .'_'. date("YmdGis"). "." . $extension;
                //$pia_title = $parts["filename"]. "." . $extension;
                move_uploaded_file($_FILES["attachpiaform"]["tmp_name"],$output_dir.$pia_formname);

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
                            $pia_formname,
                            $userid
                        );
                $qstmtdoc->execute();  
            

            }

        }

    }
        


    }


if($upld_err_msg != ''){

     mysqli_query($db," UPDATE `tbl_doc_stat` SET `status` = 'I' WHERE `docstatid` = '$docstatid' ");

     //if($docstatus == 'N')
     //mysqli_query($db," UPDATE `tbl_document` SET `status` = 'I' WHERE `docid` = '$docid' ");

    //mysqli_query($db," DELETE FROM `tbl_doc_stat` WHERE `docstatid` = '$docstatid' ");
    //mysqli_query($db," DELETE FROM `tbl_document` WHERE `docid` = '$docid' ");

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
