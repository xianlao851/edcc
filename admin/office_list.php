<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

include "../connect.php"; 

extract($_GET);

$qoffice = mysqli_query($db," SELECT `officeID` , `officeName` FROM `tbl_office` WHERE `deptID` = '$deptid' ");
?>

<div class="col-md-2"><i class="fa fa-building" aria-hidden="true"></i> Office/Unit/Section</div>
<div class="col-md-10">
    <select id="slct_office" style="width: 100%; padding: 3px;"> <?php $_SESSION['roleid'] != '1' ? print 'disabled' : ''; ?> > 
            <option value="0" >--All Office/Unit/Section--</option>
        <?php
        while($roffice = mysqli_fetch_array($qoffice, MYSQLI_ASSOC)){?>
            <option value="<?php print $roffice['officeID']; ?>" <?php ( isset($officeid) && $officeid == $roffice['officeID'] ) ? print 'selected' : ''; ?> ><?php print $roffice['officeName']; ?></option>

        <?php
        }?>
    </select>
</div>
<div class="clearfix" ></div>