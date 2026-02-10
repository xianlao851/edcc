<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

include '../connect.php';
$userID = $_SESSION['userid'];

if(isset($_FILES["attachment"])){   
    extract($_POST);
    $output_dir = "../files/";
    
    if($_FILES['attachment']['size'] == 0){
        print 'Please choose file to upload.';
    }else{
        
        $allowedExts = array(
          "pdf"
        ); 

        $allowedMimeTypes = array( 
          'application/pdf'
        );
	    
        
        $fileName = $_FILES["attachment"]["name"];
        // don't overwrite an existing file
        $parts = pathinfo($fileName);
        $extension = $parts["extension"];
        //$type = $parts["type"];
        
        if( 20000000 < $_FILES["attachment"]["size"]  ){
            print 'Please provide a smaller file.';
          //print "size_exceeded";
        }else if( ! ( in_array($extension, $allowedExts ) ) ){
            print 'Please provide another file type.';
        }else if( ! ( in_array( $_FILES["attachment"]["type"], $allowedMimeTypes ) ) ) {
            print 'Please provide another file type.';
        }else{
            /*
            $i = 0;
            
            $fileName .=date("YmdGis");
            while (file_exists($output_dir . $fileName)) {
                $i++;
                $fileName = $parts["filename"] . "-" . $i . "." . $extension;//$parts["extension"];
            }*/
            
            $fileName = $parts["filename"].date("YmdGis"). "." . $extension;
            
            move_uploaded_file($_FILES["attachment"]["tmp_name"],$output_dir.$fileName);
            
            $docid     = $_POST['docid'];
            $title     = mysqli_real_escape_string($db,$_POST['title']);
            $category  = mysqli_real_escape_string($db,$_POST['category']);
            $code      = mysqli_real_escape_string($db,$_POST['code']);
            $keywordss = mysqli_real_escape_string($db,$_POST['keywordss']);
            $aut       = mysqli_real_escape_string($db,$_POST['aut']);
            $orig      = mysqli_real_escape_string($db,$_POST['orig']);

            $suboffid = null;

            if(isset($_POST['suboff'])){
                if($_POST['suboff'] != '0'){
                    $suboffid = $_POST['suboff'];
                }
            }
            
            $qdocstat = mysqli_query($db," SELECT `status`,`admstatus` FROM `tbl_document` WHERE `docid` = '$docid' ");
            $rdocstat = mysqli_fetch_array($qdocstat, MYSQLI_ASSOC);
            $docstat  = $rdocstat['status'];
            $admstat  = $rdocstat['admstatus'];

            if($docstat == 'A' && $admstat == 'P'){
                mysqli_query($db, " 
                        UPDATE 
                            `tbl_document` 
                        SET 
                            `officeid`  = '$orig', 
                            `suboffid`  = '$suboffid', 
                            `title`     = '$title', 
                            `category`  = '$category', 
                            `code`      = '$code', 
                            `keywordss` = '$keywordss', 
                            `author`    = '$aut',
                            `filename`  = '$fileName', 
                            `pstat`     = 'U'
                        WHERE `tbl_document`.`docid` = '$docid' ");                  
            }else if($docstat == 'A' && $admstat == 'A'){
                mysqli_query($db, " 
                        UPDATE 
                            `tbl_document` 
                        SET 
                            `officeid`  = '$orig', 
                            `suboffid`  = '$suboffid', 
                            `title`     = '$title', 
                            `category`  = '$category', 
                            `code`      = '$code', 
                            `keywordss` = '$keywordss', 
                            `author`    = '$aut',
                            `filename`  = '$fileName', 
                            `pstat`     = 'U',
                            `admstatus` = 'P'
                        WHERE `tbl_document`.`docid` = '$docid' ");                  
            }

            //$docid = mysqli_insert_id($db);
            
            $activitymessage = "Updated $code";
            $qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userID', NOW()) ");  
            
            $activitymessage = "Uploaded file ".$title." under $code";
            $qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userID', NOW()) ");            
            
            print 'File has been successfully updatedd!';
	    }  
        
    }
}else{
    print 'error uploading file...';
}


?>
