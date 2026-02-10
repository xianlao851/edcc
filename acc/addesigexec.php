<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

extract($_POST);
include '../connect.php';
//$userID = $_SESSION['userID'];

mysqli_query($db, " UPDATE `tbl_user` SET `esignature` = '$e_signature' WHERE `tbl_user`.`userid` = '$userid' ");
    
mysqli_close($db);
?>
