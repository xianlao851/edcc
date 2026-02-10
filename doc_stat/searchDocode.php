<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

extract($_POST);
include '../connect.php';


$qsrchdocode = mysqli_query($db," SELECT `title` FROM `tbl_document` WHERE `code` = '$docode' LIMIT 1 ");
$resDocode = mysqli_fetch_array($qsrchdocode, MYSQLI_ASSOC);

if(mysqli_num_rows($qsrchdocode) != 0)
print $resDocode['title'];

?>