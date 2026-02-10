<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

include '../connect.php';
$userID = $_SESSION['userid'];

extract($_POST);
$output_dir = "../files/";
$allowedExts = array("pdf"); 
$allowedMimeTypes = array('application/pdf');

if(isset($_FILES["attachment"])){   

    if( $title != ''){
    
        if($_FILES['attachment']['size'] == 0){
            print 'Please choose file to upload.';
        }else{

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
                
                $fileName = $parts["filename"] .date("YmdGis"). "." . $extension;
                
                move_uploaded_file($_FILES["attachment"]["tmp_name"],$output_dir.$fileName);

                $title     = mysqli_real_escape_string($db,$_POST['title']);
                $category  = mysqli_real_escape_string($db,$_POST['category']);
                $code      = mysqli_real_escape_string($db,$_POST['code']);
                $keywordss = mysqli_real_escape_string($db,$_POST['keywordss']);
                $author    = mysqli_real_escape_string($db,$_POST['aut']);

                //$doctype = $_POST['doctype'];
                /*
                $queryuserofficeid = mysqli_query($db," SELECT `officeid` FROM `tbl_user` WHERE `userid` = '$userID' ");
                $resultofficeid    = mysqli_fetch_array($queryuserofficeid, MYSQLI_ASSOC);
                $rofficeid         = $resultofficeid['officeid'];*/

                mysqli_query($db, " INSERT INTO `tbl_document` (`docid`, `doctypeid`, `officeid`, `title`, `category`, `code`, `keywordss`, `author`, `userid`, `date`, `filename`, `status`, `admstatus`, `admupdate`) VALUES (NULL, '$doctype', '$orig', '$title', '$category', '$code', '$keywordss', '$author', '$userID', CURRENT_TIMESTAMP, '$fileName', 'A', 'P', NULL) ");

                $docid = mysqli_insert_id($db);

                //mysqli_query($db," INSERT INTO `tbl_docaudience` (`audid`,`docid`,`officeid`) VALUES (NULL,'$docid','$rofficeid') ");    

                if($doctype == '3'){
                    foreach($offid as $index=>$val){
                        mysqli_query($db," INSERT INTO `tbl_docaudience` (`audid`,`docid`,`officeid`) VALUES (NULL,'$docid','$val') "); 
                    }
                }
                
                $activitymessage = "Uploaded File ".$code;
                $qaudtrail       = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userID', NOW()) ");
                
                print 'File has been successfully uploaded!';
            }  

        }
    
     }else{
        print 'File is required!';
    }   
    
}else{
    print 'error uploading file...';
}



if(isset($_FILES["attachform"])){  
        
        if($formtitle != ''){
            
            if($_FILES['attachform']['size'] == 0){
                 print 'Please choose file to upload.';
            }else{
                
                $formName = $_FILES["attachform"]["name"];
                $formparts = pathinfo($formName);
                $formextension = $formparts["extension"];

                if( 20000000 < $_FILES["attachform"]["size"]  ){
                    print 'Please provide a smaller file.';
                  //print "size_exceeded";
                }else if( ! ( in_array($formextension, $allowedExts ) ) ){
                    print 'Please provide another file type.';
                }else if( ! ( in_array( $_FILES["attachform"]["type"], $allowedMimeTypes ) ) ) {
                    print 'Please provide another file type.';
                }else{
                    /*
                    $i = 0;
                    while (file_exists($output_dir . $formName)) {
                        $i++;
                        $formName = $formparts["filename"] . "-" . $i . "." . $formextension;//$formparts["extension"];
                    }*/
                    
                    $formName = $formparts["filename"] .date("YmdGis"). "." . $formextension;//$formparts["extension"];
                    
                    move_uploaded_file($_FILES["attachform"]["tmp_name"],"../forms/".$formName);

                    mysqli_query($db,"INSERT INTO `tbl_forms` (`formid`, `docid`, `title`, `path`, `others`, `status`, `userid`, `date`) VALUES (NULL, '$docid', '$formtitle', '$formName', '', 'A', '$userID', CURRENT_TIMESTAMP)");
                    
                    $activitymessage = "Uploaded Form ".$formtitle." under ".$code;
                    $qaudtrail       = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userID', NOW()) ");                    
                }
                
            }
            
        }
}

if(isset($_FILES["attachhisto"])){  
    
        if($revhistitle != ''){
            
            if($_FILES['attachhisto']['size'] == 0){
                 print 'Please choose file to upload.';
            }else{    
    
                $historevName      = $_FILES["attachhisto"]["name"];
                $historevparts     = pathinfo($historevName);
                $historevextension = $historevparts["extension"];

                if( 20000000 < $_FILES["attachhisto"]["size"]  ){
                    print 'Please provide a smaller file.';
                  //print "size_exceeded";
                }else if( ! ( in_array($historevextension, $allowedExts ) ) ){
                    print 'Please provide another file type.';
                }else if( ! ( in_array( $_FILES["attachhisto"]["type"], $allowedMimeTypes ) ) ) {
                    print 'Please provide another file type.';
                }else{
                    /*
                    $i = 0;
                    while (file_exists($output_dir . $historevName)) {
                        $i++;
                        $historevName = $historevparts["filename"] . "-" . $i . "." . $historevextension;//$historevparts["extension"];
                    }*/
                    
                    $historevName = $historevparts["filename"] .date("YmdGis"). "." . $historevextension;//$historevparts["extension"];
                    
                    move_uploaded_file($_FILES["attachhisto"]["tmp_name"],$output_dir.$historevName);

                    mysqli_query($db,"INSERT INTO `tbl_histlog` (`histlogid`, `docid`, `title`, `path`, `others`, `status`, `userid`, `date`) VALUES (NULL, '$docid', '$revhistitle', '$historevName', '', 'A', '$userID', '')");
                    
                    $activitymessage = "Uploaded Revision History ".$revhistitle." under ".$code;
                    $qaudtrail       = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userID', NOW()) ");                     

                }
                
            }
            
        }                
}


?>
