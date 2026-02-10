<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

include '../connect.php';
$userID = $_SESSION['userid'];
extract($_POST);


$subofficeid = null;
if($suboff != '0' || $suboff != '')
$subofficeid = $suboff;

  /*
  mysqli_query($db, " 
    
  UPDATE 
    `tbl_document` 
  SET 
      `officeid`  = '$orig',
      `suboffid`  = '$subofficeid',
      `title`     = '$title',  
      `doctypeid` = '$slctdoctype', 
      `category`  = '$scltdoccat', 
      `code`      = '$code', 
      `keywordss` = '$keywordss', 
      `author`    = '$aut'
  WHERE 
      `tbl_document`.`docid` = '$docid' ");
  */

  $qstmtdoc = $db->prepare("
          UPDATE
              `tbl_document`
          SET
              `doctypeid` = ?,
              `officeid`  = ?,
              `suboffid`  = ?,
              `title`     = ?,
              `catid`     = ?,
              `category`  = ?,
              `code`      = ?,
              `keywordss` = ?,
              `author`    = ?

          WHERE
              `docid` = ?
          ");
  $qstmtdoc->bind_param("iiisissssi", 
              $slctdoctype,
              $orig,
              $subofficeid,
              $title,
              $scltdoccat,
              $doccat,
              $code,
              $keywordss,
              $aut,
              $docid
          );
  
  $qstmtdoc->execute();   


$activitymessage = "Updated ".$code;
$qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`activity`, `userid`, `date`) VALUES ('$activitymessage', '$userID', NOW()) ");   
 
if($slctdoctype == '3'){
    
    foreach($doffid as $index=> $val){
        mysqli_query($db," INSERT INTO `tbl_docaudience`(`audid`, `docid`, `officeid`) VALUES (NULL,'$docid','$val') ");
    }
    
}


mysqli_close($db);
?>
