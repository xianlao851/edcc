<?php	
include 'connect.php';

$queryoffice = mysqli_query($db," SELECT `userid` FROM `tbl_document` ");
while($rowoffice = mysqli_fetch_array($queryoffice, MYSQLI_ASSOC)){
    $userid = $rowoffice['userid'];
    
    $queryUserOfficeid = mysqli_query($db," SELECT `officeid` FROM `tbl_user` WHERE `userid` = '$userid' ");
    $resultofficeid = mysqli_fetch_array($queryUserOfficeid, MYSQLI_ASSOC);
    $officeid = $resultofficeid['officeid'];
    
    mysqli_query($db," UPDATE `tbl_document` SET `officeid` = '$officeid' WHERE `userid` = '$userid' ");
    
}
