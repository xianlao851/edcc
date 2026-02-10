<?php
session_start();
if(!isset($_SESSION['userid'])){
header("Location: ../ ");
}else{

$userid = $_SESSION['userid'];
extract($_POST);

include '../connect.php';


$qdocno = mysqli_query($db, "SELECT `docid` FROM `tbl_document` WHERE `docid` <> '$docid' AND `code` = '$doccode' AND `status` = 'A' ");

if(mysqli_num_rows($qdocno) > 0)
print 1;
else if(mysqli_num_rows($qdocno) == 0)
print 0;


mysqli_close($db);
}

?>
