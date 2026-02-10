<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

include '../connect.php';
$userID = $_SESSION['userid'];

extract($_POST);

$output_dir = "../histolog/";
$allowedExts = array( "pdf" ); 
$allowedMimeTypes = array( 'application/pdf' );

$datenow = date('Y-m-d H:i:s');

if(trim($hl_id) != ''){

    if(isset($_FILES["histlogattach"])){   

        if($_FILES['histlogattach']['size'] > 0){

            $fileName = $_FILES["histlogattach"]["name"];
            $parts = pathinfo($fileName);
            $extension = $parts["extension"];
            
            if( 20000000 < $_FILES["histlogattach"]["size"]  ){
                print 'Please provide a smaller file.';
              //print "size_exceeded";
            }else if( ! ( in_array($extension, $allowedExts ) ) ){
                print 'Please provide another file type.';
            }else if( ! ( in_array( $_FILES["histlogattach"]["type"], $allowedMimeTypes ) ) ) {
                print 'Please provide another file type.';
            }else{

                $qhl = mysqli_query($db," SELECT `path` FROM `tbl_histlog` WHERE `histlogid` = '$hl_id' ");
                $rhl = mysqli_fetch_array($qhl, MYSQLI_ASSOC);
                $file_path = $rhl['path'];
                
                if(mysqli_num_rows($qhl) > 0)
                unlink($output_dir.$file_path);

                $fileName = $parts["filename"].'_'.date("YmdGis"). "." . $extension;
                move_uploaded_file($_FILES["histlogattach"]["tmp_name"],$output_dir.$fileName);

                $qstmtdoc = $db->prepare("
                        UPDATE
                            `tbl_histlog`
                        SET
                            `title`      = ?,
                            `path`       = ?,
                            `status`     = ?,
                            `updated_by` = ?,
                            `updated_at` = ?
                        WHERE
                            `histlogid` = ?
                        ");
                $qstmtdoc->bind_param("sssisi", 
                            $histlogtitle,
                            $fileName,
                            $slct_hl_stat,
                            $userID,
                            $datenow,
                            $hl_id
                        );
                $qstmtdoc->execute();                   


                $qdocstat = mysqli_query($db," SELECT `code`,`status`,`admstatus` FROM `tbl_document` WHERE `docid` = '$histlogdocid' ");
                $rdocstat = mysqli_fetch_array($qdocstat, MYSQLI_ASSOC);
                $doccode = $rdocstat['code'];

                $activitymessage = "Replace History Log File ".$fileName." under ".$doccode;
                $qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userID', NOW()) ");             
                                 
                print 'Successfully updated!';
            } 

        }else{


                $qstmtdoc = $db->prepare("
                        UPDATE
                            `tbl_histlog`
                        SET
                            `title` = ?,
                            `status`     = ?,
                            `updated_by` = ?,
                            `updated_at` = ?
                        WHERE
                            `histlogid` = ?
                        ");
                $qstmtdoc->bind_param("ssisi", 
                            $histlogtitle,
                            $slct_hl_stat,
                            $userID,
                            $datenow,
                            $hl_id
                        );
                $qstmtdoc->execute(); 

                print 'Successfully updated!';

        }

    }

}else{


    if(isset($_FILES["histlogattach"])){   

        if($_FILES['histlogattach']['size'] > 0){
            
            $fileName = $_FILES["histlogattach"]["name"];
            // don't overwrite an existing file
            $parts = pathinfo($fileName);
            $extension = $parts["extension"];
            //$type = $parts["type"];     
            
            if( 20000000 < $_FILES["histlogattach"]["size"]  ){
                print 'Please provide a smaller file.';
              //print "size_exceeded";
            }else if( ! ( in_array($extension, $allowedExts ) ) ){
                print 'Please provide another file type.';
            }else if( ! ( in_array( $_FILES["histlogattach"]["type"], $allowedMimeTypes ) ) ) {
                print 'Please provide another file type.';
            }else{

                $fileName = $parts["filename"].'_'.date("YmdGis"). "." . $extension;
                move_uploaded_file($_FILES["histlogattach"]["tmp_name"],$output_dir.$fileName);
                
                $qstmtdoc = $db->prepare("
                                INSERT INTO
                                    `tbl_histlog`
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
                            $histlogdocid,
                            $histlogtitle,
                            $fileName,
                            $slct_hl_stat,
                            $userID
                        );

                $qstmtdoc->execute();                   

                $qdocstat = mysqli_query($db," SELECT `code`,`status`,`admstatus` FROM `tbl_document` WHERE `docid` = '$histlogdocid' ");
                $rdocstat = mysqli_fetch_array($qdocstat, MYSQLI_ASSOC);
                $doccode = $rdocstat['code'];

                $activitymessage = "Uploaded History Log File ".$fileName." under ".$doccode;
                $qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userID', NOW()) ");             
                                 
                
                print 'Successfully Added!';
            }  

        }

    }


}



// if(isset($_FILES["histlogattach"])){   
//     extract($_POST);
//     $output_dir = "../histolog/";
    
        
//         $allowedExts = array( "pdf" ); 
//         $allowedMimeTypes = array( 'application/pdf' );
	   
//         $fileName = $_FILES["histlogattach"]["name"];
//         // don't overwrite an existing file
//         $parts = pathinfo($fileName);
//         $extension = $parts["extension"];
//         //$type = $parts["type"];
        
//         if( 20000000 < $_FILES["histlogattach"]["size"]  ){
//             print 'Please provide a smaller file.';
//           //print "size_exceeded";
//         }else if( ! ( in_array($extension, $allowedExts ) ) ){
//             print 'Please provide another file type.';
//         }else if( ! ( in_array( $_FILES["histlogattach"]["type"], $allowedMimeTypes ) ) ) {
//             print 'Please provide another file type.';
//         }else{

            
//             $i = 0;
//             $fileName .=date("YmdGis");
//             while (file_exists($output_dir . $fileName)) {
//                 $i++;
//                 $fileName = $parts["filename"] . "-" . $i . "." . $extension;//$parts["extension"];
//             }
            
//             $fileName = $parts["filename"].'_'.date("YmdGis"). "." . $extension;
            
//             move_uploaded_file($_FILES["histlogattach"]["tmp_name"],$output_dir.$fileName);
            
//             $docid = $_POST['histlogdocid'];
            
//             mysqli_query($db," INSERT INTO `tbl_histlog` ( `docid`, `title`, `path`, `created_by` ) VALUES ( '$docid', '$histlogtitle', '$fileName', '$userID' ) ");
            
//             $qcode = mysqli_query($db," SELECT `code` FROM `tbl_document` WHERE `docid` = '$docid' ");
//             $resultcode = mysqli_fetch_array($qcode, MYSQLI_ASSOC);
//             $doccode = $resultcode['code'];
//             $activitymessage = "Uploaded History Revision File ".$histlogtitle." under $doccode";
//             $qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`activity`, `userid`, `date`) VALUES ( '$activitymessage', '$userID', NOW() ) ");             
            
//             print 'File has been successfully uploaded!';
           
// 	    }  
        
    
// }else{
//     print 'error uploading file...';
// }


?>
