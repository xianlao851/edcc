<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

include '../connect.php';
$userID = $_SESSION['userid'];

extract($_POST);

$output_dir = "../forms/";
$allowedExts = array( "pdf" ); 
$allowedMimeTypes = array( 'application/pdf' );

$datenow = date('Y-m-d H:i:s');

if(trim($form_id) != ''){

    if(isset($_FILES["formattach"])){   

        if($_FILES['formattach']['size'] > 0){

            $fileName = $_FILES["formattach"]["name"];
            // don't overwrite an existing file
            $parts = pathinfo($fileName);
            $extension = $parts["extension"];
            //$type = $parts["type"];     
            
            if( 20000000 < $_FILES["formattach"]["size"]  ){
                print 'Please provide a smaller file.';
              //print "size_exceeded";
            }else if( ! ( in_array($extension, $allowedExts ) ) ){
                print 'Please provide another file type.';
            }else if( ! ( in_array( $_FILES["formattach"]["type"], $allowedMimeTypes ) ) ) {
                print 'Please provide another file type.';
            }else{

                $qform = mysqli_query($db," SELECT `path` FROM `tbl_forms` WHERE `formid` = '$form_id' ");
                $rform = mysqli_fetch_array($qform, MYSQLI_ASSOC);
                $file_path = $rform['path'];

                if(mysqli_num_rows($qform) > 0)
                unlink($output_dir.$file_path);

                $fileName = $parts["filename"].'_'.date("YmdGis"). "." . $extension;
                move_uploaded_file($_FILES["formattach"]["tmp_name"],$output_dir.$fileName);

                $qstmtdoc = $db->prepare("
                        UPDATE
                            `tbl_forms`
                        SET
                            `title`      = ?,
                            `path`       = ?,
                            `status`     = ?,
                            `updated_by` = ?,
                            `updated_at` = ?
                        WHERE
                            `formid` = ?
                        ");
                $qstmtdoc->bind_param("sssisi", 
                            $formtitle,
                            $fileName,
                            $slct_form_stat,
                            $userID,
                            $datenow,
                            $form_id
                        );
                $qstmtdoc->execute();                   


                $qdocstat = mysqli_query($db," SELECT `code`,`status`,`admstatus` FROM `tbl_document` WHERE `docid` = '$formdocid' ");
                $rdocstat = mysqli_fetch_array($qdocstat, MYSQLI_ASSOC);
                $doccode = $rdocstat['code'];

                $activitymessage = "Replace Form ".$fileName." under ".$doccode;
                $qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userID', NOW()) ");             
                                 
                print 'Successfully updated!';
            } 

        
        }else{


                $qstmtdoc = $db->prepare("
                        UPDATE
                            `tbl_forms`
                        SET
                            `title` = ?,
                            `status`     = ?,
                            `updated_by` = ?,
                            `updated_at` = ?
                        WHERE
                            `formid` = ?
                        ");
                $qstmtdoc->bind_param("ssisi", 
                            $formtitle,
                            $slct_form_stat,
                            $userID,
                            $datenow,
                            $form_id
                        );
                $qstmtdoc->execute(); 

                print 'Successfully updated!';

        }

    }

}else{


    if(isset($_FILES["formattach"])){   

        if($_FILES['formattach']['size'] > 0){
            
            $fileName = $_FILES["formattach"]["name"];
            // don't overwrite an existing file
            $parts = pathinfo($fileName);
            $extension = $parts["extension"];
            //$type = $parts["type"];     
            
            if( 20000000 < $_FILES["formattach"]["size"]  ){
                print 'Please provide a smaller file.';
              //print "size_exceeded";
            }else if( ! ( in_array($extension, $allowedExts ) ) ){
                print 'Please provide another file type.';
            }else if( ! ( in_array( $_FILES["formattach"]["type"], $allowedMimeTypes ) ) ) {
                print 'Please provide another file type.';
            }else{

                $fileName = $parts["filename"].'_'.date("YmdGis"). "." . $extension;
                move_uploaded_file($_FILES["formattach"]["tmp_name"],$output_dir.$fileName);
                
                $qstmtdoc = $db->prepare("
                                INSERT INTO
                                    `tbl_forms`
                                (
                                    `docid`,
                                    `title`,
                                    `path`,
                                    `status`,
                                    `created_by`
                                )

                                VALUES (?, ?, ?, ?, ?)
                        ");
                $qstmtdoc->bind_param("isssi", 
                            $formdocid,
                            $formtitle,
                            $fileName,
                            $slct_form_stat,
                            $userID
                        );

                $qstmtdoc->execute();                   


                $qdocstat = mysqli_query($db," SELECT `code`,`status`,`admstatus` FROM `tbl_document` WHERE `docid` = '$formdocid' ");
                $rdocstat = mysqli_fetch_array($qdocstat, MYSQLI_ASSOC);
                $doccode = $rdocstat['code'];

                $activitymessage = "Uploaded Form ".$fileName." under ".$doccode;
                $qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userID', NOW()) ");             
                                 
                
                print 'Successfully Added!';
            }  

        }

    }


}


// if(isset($_FILES["formattach"])){   
//     extract($_POST);
//     $output_dir = "../forms/";
    
        
//         $allowedExts = array( "pdf" ); 
//         $allowedMimeTypes = array( 'application/pdf' );
        
//         $fileName = $_FILES["formattach"]["name"];
//         // don't overwrite an existing file
//         $parts = pathinfo($fileName);
//         $extension = $parts["extension"];
//         //$type = $parts["type"];
        
//         if( 20000000 < $_FILES["formattach"]["size"]  ){
//             print 'Please provide a smaller file.';
//           //print "size_exceeded";
//         }else if( ! ( in_array($extension, $allowedExts ) ) ){
//             print 'Please provide another file type.';
//         }else if( ! ( in_array( $_FILES["formattach"]["type"], $allowedMimeTypes ) ) ) {
//             print 'Please provide another file type.';
//         }else{

//             /*
//             $i = 0;
//             $fileName .=date("YmdGis");
//             while (file_exists($output_dir . $fileName)) {
//                 $i++;
//                 $fileName = $parts["filename"] . "-" . $i . "." . $extension;//$parts["extension"];
//             }*/
            
//             $fileName = $parts["filename"].'_'.date("YmdGis"). "." . $extension;
            
//             move_uploaded_file($_FILES["formattach"]["tmp_name"],$output_dir.$fileName);
            
//             $docid = $_POST['formdocid'];

//             $qdocstat = mysqli_query($db," SELECT `code`,`status`,`admstatus` FROM `tbl_document` WHERE `docid` = '$docid' ");
//             $rdocstat = mysqli_fetch_array($qdocstat, MYSQLI_ASSOC);
//             $docstat  = $rdocstat['status'];
//             $admstat  = $rdocstat['admstatus'];

//             /*
//             if($docstat == 'A' && $admstat == 'P'){
//                 mysqli_query($db, " 
//                         UPDATE 
//                             `tbl_document` 
//                         SET 
//                             `pstat`     = 'U'
//                         WHERE `tbl_document`.`docid` = '$docid' ");                  
//             }else if($docstat == 'A' && $admstat == 'A'){
//                 mysqli_query($db, " 
//                         UPDATE 
//                             `tbl_document` 
//                         SET 
//                             `pstat`     = 'U',
//                             `admstatus` = 'P'
//                         WHERE `tbl_document`.`docid` = '$docid' ");                  
//             }*/


//             mysqli_query($db," INSERT INTO `tbl_forms` (`docid`, `title`, `path`, `created_by` ) VALUES ( '$docid', '$formtitle', 
//             '$fileName', '$userID' ) ");

//             $doccode = $rdocstat['code'];
//             $activitymessage = "Uploaded Form ".$fileName." under $doccode";
//             $qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userID', NOW()) ");             
            
//             print 'File has been successfully uploaded!';
// 	    }  
        
    
// }else{
//     print 'error uploading file...';
// }


?>
