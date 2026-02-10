<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

include '../connect.php';
$userID = $_SESSION['userid'];

if(isset($_POST['updformid'])){
$updformid = $_POST['updformid'];
$querymodformlist = mysqli_query($db, " 
    SELECT 
        `formstrailid`,
        `formid`,
        `path`, 
        `title`,
        DATE_FORMAT(`editdate`,'%b-%d-%Y') AS `editdate`
    FROM `tbl_formstrail`
    WHERE `formid` = '$updformid' AND `status` = 'A'
    ORDER BY `formstrailid` DESC ");
if(mysqli_num_rows($querymodformlist) != 0){
?>
<table width="100%" style="border-collapse:collapse; " border="1" >

    <tr>
        <td width="60%" style="background:green; color:#fff;" >Title</td>
        <td width="25%" style="background:green; color:#fff;" >Date</td>
        <td style="background:green; color:#fff;" >Action</td>
    </tr>    
<?php
    while($rowmodforms = mysqli_fetch_array($querymodformlist, MYSQLI_ASSOC)){?>
    <tr>
        <td>&nbsp;<a style="color:blue; cursor:pointer;" ><?php print $rowmodforms['title']; ?></a></td>
        <td>&nbsp;<?php print $rowmodforms['editdate']; ?></td>
        <td>&nbsp;
            <a style="color:green; cursor:pointer; text-decoration:underline;" 
               onclick="viewformstrail(<?php print $rowmodforms['formstrailid']; ?>)"> view</a>&nbsp;&nbsp;                             
            <a style="color:red; cursor:pointer; text-decoration:underline;" onclick="delformtrail(<?php print $rowmodforms['formstrailid']; ?>)" >delete</a>                     
        </td>
    </tr>                   
<?php    
    }
}?>
 </table>         
<?php    
}?>
 