<?php
session_start();
if(!isset($_SESSION['userid'])){
header("Location: ../ ");
}else{

$userid = $_SESSION['userid'];
extract($_POST);

include '../connect.php';

$qdocstat = mysqli_query($db," SELECT `stat`, `docid` FROM `tbl_doc_stat` WHERE `docstatid` = '$docstatid' ");
$rdocstat = mysqli_fetch_array($qdocstat, MYSQLI_ASSOC);
if($rdocstat['stat'] == 'N'){
	$docid = $rdocstat['docid'];
	mysqli_query($db," UPDATE `tbl_document` SET `status` = 'I' WHERE `docid` = '$docid' ");
}

mysqli_query($db," UPDATE `tbl_doc_stat` SET `status` = 'D', `updated_by` = '$userid', `updated_at` = NOW() WHERE `docstatid` = '$docstatid' ");
mysqli_query($db," UPDATE `tbl_document_filehisto` SET `status`, `updated_by` = '$userid', `updated_at` = NOW() = 'I' WHERE `docstatid` = '$docstatid' ");
mysqli_query($db," UPDATE `tbl_histlog` SET `status` = 'I', `updated_by` = '$userid', `updated_at` = NOW() WHERE `docstatid` = '$docstatid' ");
mysqli_query($db," UPDATE `tbl_forms` SET `status` = 'I', `updated_by` = '$userid', `updated_at` = NOW() WHERE `docstatid` = '$docstatid' ");

mysqli_close($db);
}

?>
