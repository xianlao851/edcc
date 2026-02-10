<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ "); 

include '../connect.php';
extract($_POST);

$qofflist = mysqli_query($db," 
SELECT 
    `tbl_docaudience`.`audid`,
    `tbl_docaudience`.`officeid`,
    `tbl_office`.`officeName` 
FROM `tbl_docaudience`
INNER JOIN `tbl_office` ON `tbl_docaudience`.`officeid`= `tbl_office`.`officeID`
WHERE `tbl_docaudience`.`docid` = '$docid'
");
while($rowofflist = mysqli_fetch_array($qofflist, MYSQLI_ASSOC)){
  
     print $rowofflist['officeName'].'<br />'; 


}?>

