<?php
extract($_POST);
include '../connect.php';

if(isset($userid)){
	$queryUser = mysqli_query($db, "SELECT `userid`,`username` FROM `tbl_user` WHERE `userID` <> '$userid' AND `username` = '$username' ");
}else{
	$queryUser = mysqli_query($db, "SELECT `username` FROM `tbl_user` WHERE `username` = '$username' ");
}
if(mysqli_num_rows($queryUser) == 0)
print 0;
else
print 1;
mysqli_close($db);
?>
