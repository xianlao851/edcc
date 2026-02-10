<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

include '../connect.php';
$userID = $_SESSION['userid'];


    
if(isset($_FILES["formtrailattach"])){   
    extract($_POST);
    $output_dir = "../forms/";
    
    if($_FILES['formtrailattach']['size'] == 0){
        print 'Please choose file to upload.';
    }else{
        
        $allowedExts = array(
          "pdf"
        ); 

        $allowedMimeTypes = array( 
          'application/pdf'
        );
	    
        
        $fileName = $_FILES["formtrailattach"]["name"];
        // don't overwrite an existing file
        $parts = pathinfo($fileName);
        $extension = $parts["extension"];
        //$type = $parts["type"];
        
        if( 20000000 < $_FILES["formtrailattach"]["size"]  ){
            print 'Please provide a smaller file.';
          //print "size_exceeded";
        }else if( ! ( in_array($extension, $allowedExts ) ) ){
            print 'Please provide another file type.';
        }else if( ! ( in_array( $_FILES["formtrailattach"]["type"], $allowedMimeTypes ) ) ) {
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
            
            move_uploaded_file($_FILES["formtrailattach"]["tmp_name"],$output_dir.$fileName);
            
            $formtitle = mysqli_real_escape_string($db,$modformtitle);
            $docid = $_POST['formtraildocid'];

            $qdocstat = mysqli_query($db," SELECT `code`,`status`,`admstatus` FROM `tbl_document` WHERE `docid` = '$docid' ");
            $rdocstat = mysqli_fetch_array($qdocstat, MYSQLI_ASSOC);
            $docstat  = $rdocstat['status'];
            $admstat  = $rdocstat['admstatus'];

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
            }

            $queryupdform = mysqli_query($db," SELECT * FROM `tbl_forms` WHERE `formid` = '$formtrailid' ");
            $resultupdform = mysqli_fetch_array($queryupdform, MYSQLI_ASSOC);
            
            $formtitle  = $resultupdform['title'];
            $formpath   = $resultupdform['path'];
            $formother  = $resultupdform['others'];
            $formstat   = $resultupdform['status'];
            $formuserid = $resultupdform['userid'];
            $formdate   = $resultupdform['date'];
            
            mysqli_query($db," INSERT INTO `tbl_formstrail` (`formstrailid`, `formid`, `docid`, `title`, `path`, `others`, `status`, `userid`, `date`, `editedby`, `editdate`) VALUES (NULL, '$formtrailid', '$docid', '$formtitle', '$formpath', '$formother', '$formstat', '$formuserid', '$formdate', '$userID', CURRENT_TIMESTAMP) ");
            
            mysqli_query($db," UPDATE `tbl_forms` SET `title`='$modformtitle',`path`='$fileName',`status`='A',`userid`='$userID',`date`= CURRENT_TIMESTAMP WHERE `formid`='$formtrailid' ");
            
            $doccode = $rdocstat['code'];
            $activitymessage = "Uploaded form ".$formtitle." under $doccode";
            $qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userID', NOW()) ");  
            
            $activitymessage = "Updated form ".$modformtitle." under $doccode";
            $qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userID', NOW()) ");            
            /*    
            mysqli_query($db," INSERT INTO `tbl_forms` (`formid`, `docid`, `title`, `path`, `others`, `status`, `userid`, `date`) VALUES (NULL, '$docid', '$modformtitle', 
            '$fileName', '', 'A', '$userID', CURRENT_TIMESTAMP) ");*/          
            
            print 'File has been successfully uploaded!';
	    }  
        
    }
}else{
    print 'error uploading file...';
}


?>
