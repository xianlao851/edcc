<?php
session_start();
if(!isset($_SESSION['userid'])){
header("Location: ../ ");
}else{

$userid = $_SESSION['userid'];
extract($_POST);

include '../connect.php';

mysqli_query($db, "DELETE FROM `tbl_doc_file_remarks` WHERE `file_rem_id` = '$file_rem_id' ");

mysqli_close($db);
}

?>
