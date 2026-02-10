<?php
extract($_POST);
include '../../../connect.php';
mysqli_query($db, " DELETE FROM `tbl_user` WHERE `tbl_user`.`userID` = '$userID' ");
mysqli_close($db);
?>
