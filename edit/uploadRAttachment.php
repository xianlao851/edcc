<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

include '../connect.php';
$userID = $_SESSION['userid'];

extract($_POST);

$output_dir = "../files/";
$allowedExts = array( "pdf" ); 
$allowedMimeTypes = array( 'application/pdf' );

$datenow = date('Y-m-d H:i:s');

if(trim($file_id) != ''){

    if(isset($_FILES["fattach"])){   

        if($_FILES['fattach']['size'] > 0){

            $fileName = $_FILES["fattach"]["name"];
            // don't overwrite an existing file
            $parts = pathinfo($fileName);
            $extension = $parts["extension"];
            //$type = $parts["type"];     
            
            if( 20000000 < $_FILES["fattach"]["size"]  ){
                print 'Please provide a smaller file.';
              //print "size_exceeded";
            }else if( ! ( in_array($extension, $allowedExts ) ) ){
                print 'Please provide another file type.';
            }else if( ! ( in_array( $_FILES["fattach"]["type"], $allowedMimeTypes ) ) ) {
                print 'Please provide another file type.';
            }else{

                $qfile = mysqli_query($db," SELECT `filename` FROM `tbl_document_filehisto` WHERE `filehistid` = '$file_id' ");
                $rfile = mysqli_fetch_array($qfile, MYSQLI_ASSOC);
                $file_path = $rfile['filename'];

                if(mysqli_num_rows($qfile) > 0)
                unlink($output_dir.$file_path);

                $fileName = $parts["filename"].'_'.date("YmdGis"). "." . $extension;
                move_uploaded_file($_FILES["fattach"]["tmp_name"],$output_dir.$fileName);

                $qstmtdoc = $db->prepare("
                        UPDATE
                            `tbl_document_filehisto`
                        SET
                            `file_title` = ?,
                            `filename`   = ?,
                            `status`       = ?,
                            `updated_by` = ?,
                            `updated_at` = ?
                        WHERE
                            `filehistid` = ?
                        ");
                $qstmtdoc->bind_param("sssisi", 
                            $ftitle,
                            $fileName,
                            $slct_file_stat,
                            $userID,
                            $datenow,
                            $file_id
                        );
                $qstmtdoc->execute();                   


                $qdocstat = mysqli_query($db," SELECT `code`,`status`,`admstatus` FROM `tbl_document` WHERE `docid` = '$rdocid' ");
                $rdocstat = mysqli_fetch_array($qdocstat, MYSQLI_ASSOC);
                $doccode = $rdocstat['code'];

                $activitymessage = "Replace File ".$fileName." under ".$doccode;
                $qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userID', NOW()) ");             
                                 
                print 'Successfully updated!';
            }  

        }else{


                $qstmtdoc = $db->prepare("
                        UPDATE
                            `tbl_document_filehisto`
                        SET
                            `file_title` = ?,
                            `status`     = ?,
                            `updated_by` = ?,
                            `updated_at` = ?
                        WHERE
                            `filehistid` = ?
                        ");
                $qstmtdoc->bind_param("ssisi", 
                            $ftitle,
                            $slct_file_stat,
                            $userID,
                            $datenow,
                            $file_id
                        );
                $qstmtdoc->execute(); 

                print 'Successfully updated!';

        }

    }

}else{

    if(isset($_FILES["fattach"])){   

        if($_FILES['fattach']['size'] > 0){
            
            $fileName = $_FILES["fattach"]["name"];
            // don't overwrite an existing file
            $parts = pathinfo($fileName);
            $extension = $parts["extension"];
            //$type = $parts["type"];     
            
            if( 20000000 < $_FILES["fattach"]["size"]  ){
                print 'Please provide a smaller file.';
              //print "size_exceeded";
            }else if( ! ( in_array($extension, $allowedExts ) ) ){
                print 'Please provide another file type.';
            }else if( ! ( in_array( $_FILES["fattach"]["type"], $allowedMimeTypes ) ) ) {
                print 'Please provide another file type.';
            }else{

                $fileName = $parts["filename"].'_'.date("YmdGis"). "." . $extension;
                move_uploaded_file($_FILES["fattach"]["tmp_name"],$output_dir.$fileName);
                
                $qstmtdoc = $db->prepare("
                                INSERT INTO
                                    `tbl_document_filehisto`
                                (
                                    `docid`,
                                    `file_title`,
                                    `filename`,
                                    `status`,
                                    `created_by`
                                )

                                VALUES (?,?, ?, ?, ?)
                        ");
                $qstmtdoc->bind_param("isssi", 
                            $rdocid,
                            $ftitle,
                            $fileName,
                            $slct_file_stat,
                            $userID
                        );

                $qstmtdoc->execute();                   


                $qdocstat = mysqli_query($db," SELECT `code`,`status`,`admstatus` FROM `tbl_document` WHERE `docid` = '$rdocid' ");
                $rdocstat = mysqli_fetch_array($qdocstat, MYSQLI_ASSOC);
                $doccode = $rdocstat['code'];

                $activitymessage = "Uploaded File ".$fileName." under ".$doccode;
                $qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userID', NOW()) ");             
                                 
                
                print 'Successfully added!';
            }  

        }

    }

}

/*

if(isset($_FILES["fattach"])){   
    
    if($_FILES['fattach']['size'] > 0){

        
        if( 20000000 < $_FILES["fattach"]["size"]  ){
            print 'Please provide a smaller file.';
          //print "size_exceeded";
        }else if( ! ( in_array($extension, $allowedExts ) ) ){
            print 'Please provide another file type.';
        }else if( ! ( in_array( $_FILES["fattach"]["type"], $allowedMimeTypes ) ) ) {
            print 'Please provide another file type.';
        }else{


            $fileName = $parts["filename"].'_'.date("YmdGis"). "." . $extension;
            move_uploaded_file($_FILES["fattach"]["tmp_name"],$output_dir.$fileName);
            
            $docid = $_POST['rdocid'];

            mysqli_query($db," INSERT INTO `tbl_document_filehisto` (`docid`, `file_title`, `filename`, `created_by`) VALUES 
            ('$docid', '$ftitle', '$fileName', '$userID')  ");
            

            $qdocstat = mysqli_query($db," SELECT `code`,`status`,`admstatus` FROM `tbl_document` WHERE `docid` = '$docid' ");
            $rdocstat = mysqli_fetch_array($qdocstat, MYSQLI_ASSOC);
            $docstat  = $rdocstat['status'];
            $admstat  = $rdocstat['admstatus'];

            /*
            if($docstat == 'A' && $admstat == 'P'){
                mysqli_query($db, " 
                        UPDATE 
                            `tbl_document` 
                        SET 
                            `pstat`     = 'U'
                        WHERE `tbl_document`.`docid` = '$docid' ");                  
            }else if($docstat == 'A' && $admstat == 'A'){
                mysqli_query($db, " 
                        UPDATE 
                            `tbl_document` 
                        SET 
                            `pstat`     = 'U',
                            `admstatus` = 'P'
                        WHERE `tbl_document`.`docid` = '$docid' ");                  
            }*/
/*
            $doccode = $rdocstat['code'];

            $activitymessage = "Uploaded File ".$fileName." under $doccode";
            $qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userID', NOW()) ");             
                             
            
            print 'File has been successfully uploaded!';
	    }  
    }else{


    }
    
}else{
    print 'error uploading file...';
}

*/

?>
