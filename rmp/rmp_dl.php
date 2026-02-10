<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

include '../connect.php';
$userID = $_SESSION['userid'];

extract($_GET);
$qdlform = mysqli_query($db," SELECT `rmpid`, `title`, `path` FROM `tbl_rmp` WHERE `rmpid` = '$rmpid' ORDER BY `title` ASC ");
$rdlform = mysqli_fetch_array($qdlform, MYSQLI_ASSOC);
$filepath = $rdlform['path'];
$file = "../rmp_files/".$filepath;

$arr = explode('.',$filepath);
$ext = '.'.end ($arr);

$dlname =  $rdlform['title'].' '.date(" Y-m-d His").$ext;

// Redirect output to a client’s web browser (Excel2007)
header("Content-Description: File Download");
//header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="'.$dlname.'"');
header('Cache-Control: max-age=0');
header ('Expires: 0'); 
header ('Cache-Control: cache, must-revalidate'); // HTTP/1.1
header ('Pragma: public');

readfile ($file);
exit();
?>
