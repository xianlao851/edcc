<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

include '../connect.php';
$userID = $_SESSION['userid'];

if(isset($_FILES["formattach"])){   
    extract($_POST);
    $output_dir = "../rmp_files/";
    
    if($_FILES['formattach']['size'] == 0){
        print 'Please choose file to upload.';
    }else{
        
        $allowedExts = array(
          "pdf",
          "doc",
          "docx",
          "xls",
          "xlsx"
        ); 

        $allowedMimeTypes = array( 
          'application/pdf',
          'application/msword',
          'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
          'application/vnd.ms-excel',
          'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        );
	    
        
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

            $officeid = $_SESSION['officeid'];
        //fileName = $parts["filename"].date("Y-m-dH:i:s"). "." . $extension;
            $fileName = $parts["filename"].date(" Y-m-d His"). "." . $extension;
            move_uploaded_file($_FILES["formattach"]["tmp_name"],$output_dir.$fileName);

            mysqli_query($db," INSERT INTO `tbl_rmp` (`officeid`, `title`, `path`, `created_by`) VALUES ('$officeid','$formtitle', '$fileName', '$userID') ");

            $activitymessage = "Uploaded Risk Management Plan ".$formtitle;
            $qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`activity`, `userid`, `date`) VALUES ('$activitymessage', '$userID', NOW()) ");             
            
            print 'File has been successfully uploaded!';
	    }  
        
    }
}else{
    print 'error uploading file...';
}


?>
