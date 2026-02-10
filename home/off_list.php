<?php
session_start();
include "../connect.php"; ?>

<select id="offList" style="padding:3px; border:1px solid #ccc; width:300px; " >
<option value="0" >--Select Office--</option>    
<?php
extract($_GET);    
$concat = '';
if(isset($divi)){
    $queryOffice = mysqli_query($db," SELECT `tbl_office`.`officeID`, `tbl_office`.`officeName` FROM `tbl_office`
    INNER JOIN `tbl_division` ON `tbl_office`.`deptID` = `tbl_division`.`deptID`
    WHERE `tbl_office`.`deptID` = '$divi' ORDER BY `tbl_office`.`officeName` ASC ");    
}else{
    if($_SESSION['roleid'] == '2' || $_SESSION['roleid'] == '3'){
        $officeid = $_SESSION['officeid'];
        $concat = " WHERE `tbl_user`.`officeid` = '$officeid' ";
        $queryOffice = mysqli_query($db," SELECT `tbl_office`.`officeID`, `tbl_office`.`officeName` FROM `tbl_office` 
        WHERE `tbl_office`.`officeid` = '$officeid' ORDER BY `officeName` ASC ");
    }else{
        $queryOffice = mysqli_query($db," SELECT `tbl_office`.`officeID`, `tbl_office`.`officeName` FROM `tbl_office` 
        ORDER BY `officeName` ASC ");
    }
}    
while($rowOffice = mysqli_fetch_array($queryOffice, MYSQLI_ASSOC) ){?>
    <option value="<?php print $rowOffice['officeID']; ?>" ><?php print $rowOffice['officeName']; ?></option>
<?php
}?>
</select>    