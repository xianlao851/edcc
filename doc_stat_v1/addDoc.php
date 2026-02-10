<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

extract($_POST);
include '../connect.php';
$current_date = " ".date('H:i:s');
$y = date('Y');

$userid = $_SESSION['userid'];
    
if($datesubmit != '')    
$datesubmit.=$current_date;
else
$datesubmit = "0000-00-00 00:00:00";

if($dccdate != '')    
$dccdate.=$current_date;
else
$dccdate = "0000-00-00 00:00:00";

if($qmr != '')    
$qmr.=$current_date;
else
$qmr = "0000-00-00 00:00:00";

/*
if($pscdateg != '')    
$pscdateg.=$current_date;
else
$pscdateg = "0000-00-00 00:00:00";

if($pscdater != '')    
$pscdater.=$current_date;
else
$pscdater = "0000-00-00 00:00:00";
*/

if($rtodateg != '')    
$rtodateg.=$current_date;
else
$rtodateg = "0000-00-00 00:00:00";

if($rtodater != '')    
$rtodater.=$current_date;
else
$rtodater = "0000-00-00 00:00:00";

if($approval != '')    
$approval.=$current_date;
else
$approval = "0000-00-00 00:00:00";

if($approvalr != '')
$approvalr.=$current_date;
else
$approvalr = "0000-00-00 00:00:00";    

if($masterlist != '')    
$masterlist.=$current_date;
else
$masterlist = "0000-00-00 00:00:00";

if($controlled != '')    
$controlled.=$current_date;
else
$controlled = "0000-00-00 00:00:00";

if($datedccmem != '')    
$datedccmem.=$current_date;
else
$datedccmem = "0000-00-00 00:00:00";

/*
if($distributed != '')    
$distributed.=$current_date;
else
$distributed = "0000-00-00 00:00:00";
*/

$maxnum = '';

unset($strnum);
$strnum = array();

$querymaxnum = mysqli_query($db," SELECT MAX(`docno`) AS `maxnum` FROM `tbl_doc_stat` WHERE `docno` LIKE '$y%'  ");
$resultmaxnum = mysqli_fetch_array($querymaxnum, MYSQLI_ASSOC);
if($resultmaxnum['maxnum'] == NULL){
    $maxnum = $y.'-001';
}else{
    $str = $resultmaxnum['maxnum'];   
    $strnum = explode("-",$str);
    
    $intval = intval($strnum[1])+1;
    
    if(strlen($intval) == 1)
        $maxnum = "00".$intval;
    else if(strlen($intval) == 2)
        $maxnum = "0".$intval;
    else if(strlen($intval) == 3)
        $maxnum = $intval;
    
    $maxnum = $y."-".$maxnum;
}
 //print $maxnum;
$doctitle = mysqli_real_escape_string($db, $doctitle);


mysqli_query($db," INSERT INTO `tbl_doc_stat` (`docstatid`, `docno`, `doccode`, `doctitle`, `noOfRev`, `datesubmit`, `dccchair`, `qmr`, `pscdategiven`, `pscdatereturned`,
`rtoname`, `rtodategiven`, `rtodatereturned`, `approvaldate`, `approvaldater`, `masterdate`, `conrtolleddate`, `distributedate`, `stat`, `userid`, `userdate`, `chair`,
`chairdate`, `div`, `divdate`, `sec`, `secdate`, `vchair`, `vchairdate`, `dccmemid`, `dccmemdate`) VALUES (NULL, '$maxnum', '$docCode', '$doctitle', '$noOfRev', '$datesubmit', '$dccdate', '$qmr',
'', '', '','$rtodateg', '$rtodater', '$approval', '$approvalr', '$masterlist', '$controlled', '0000-00-00 00:00:00', '$stat', '$userid', CURRENT_TIMESTAMP, 
'', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '$dccMember', '$datedccmem') ");

?>