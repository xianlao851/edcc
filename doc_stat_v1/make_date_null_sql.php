<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

extract($_POST);
include '../connect.php';

$userid = $_SESSION['userid'];
    
$qds = mysqli_query($db," 
				SELECT 

					`docstatid`,
					`noOfRev`,
					`datesubmit`,
					`dccchair`,
					`qmr`,
					`pscdategiven`,
					`pscdatereturned`,
					`rtodategiven`,
					`rtodatereturned`,
					`approvaldate`,
					`approvaldater`,
					`masterdate`,
					`conrtolleddate`,
					`distributedate`,

					`chairdate`,
					`divdate`,
					`secdate`,
					`vchairdate`,
					`dccmemid`,
					`dccmemdate`
				 FROM 
				 	`tbl_doc_stat` 
				");
while($rds = mysqli_fetch_array($qds, MYSQLI_ASSOC)){

	$docstatid = $rds['docstatid'];
	$noofrev    = ($rds['noOfRev'] == '0' || $rds['noOfRev'] == '') ? null : $rds['noOfRev'];
	$datesubmit = ($rds['datesubmit'] == '0000-00-00 00:00:00' || $rds['datesubmit'] == '') ? null : $rds['datesubmit'];
	$dccchair   = ($rds['dccchair'] == '0000-00-00 00:00:00' || $rds['dccchair'] == '') ? null : $rds['dccchair'];
	$qmr        = ($rds['qmr'] == '00000-00-00 00:00:00' || $rds['qmr'] == '') ? null : $rds['qmr'];
	$pscdategiven      = ($rds['pscdategiven'] == '0000-00-00 00:00:00' || $rds['pscdategiven'] == '') ? null : $rds['pscdategiven'];
	$pscdatereturned   = ($rds['pscdatereturned'] == '0000-00-00 00:00:00' || $rds['pscdatereturned'] == '') ? null : $rds['pscdatereturned'];
	$rtodategiven      = ($rds['rtodategiven'] == '0000-00-00 00:00:00' || $rds['rtodategiven'] == '') ? null : $rds['rtodategiven'];
	$rtodatereturned   = ($rds['rtodatereturned'] == '0000-00-00 00:00:00' || $rds['rtodatereturned'] == '') ? null : $rds['rtodatereturned'];
	$approvaldate      = ($rds['approvaldate'] == '0000-00-00 00:00:00' || $rds['approvaldate'] == '') ? null : $rds['approvaldate'];
	$approvaldater     = ($rds['approvaldater'] == '0000-00-00 00:00:00' || $rds['approvaldater'] == '') ? null : $rds['approvaldater'];
	$masterdate        = ($rds['masterdate'] == '0000-00-00 00:00:00' || $rds['masterdate'] == '') ? null : $rds['masterdate'];
	$conrtolleddate    = ($rds['conrtolleddate'] == '0000-00-00 00:00:00' || $rds['conrtolleddate'] == '') ? null : $rds['conrtolleddate'];
	$distributedate    = ($rds['distributedate'] == '0000-00-00 00:00:00' || $rds['distributedate'] == '') ? null : $rds['distributedate'];

	$chairdate    = ($rds['chairdate'] == '0000-00-00' || $rds['chairdate'] == '') ? null : $rds['chairdate'];
	$divdate      = ($rds['divdate'] == '0000-00-00' || $rds['divdate'] == '') ? null : $rds['divdate'];
	$secdate      = ($rds['secdate'] == '0000-00-00' || $rds['secdate'] == '') ? null : $rds['secdate'];
	$vchairdate   = ($rds['vchairdate'] == '0000-00-00' || $rds['vchairdate'] == '') ? null : $rds['vchairdate'];
	$dccmemid     = ($rds['dccmemid'] == '0' || $rds['dccmemid'] == '') ? null : $rds['dccmemid'];
	$dccmemdate   = ($rds['dccmemdate'] == '0000-00-00 00:00:00' || $rds['dccmemdate'] == '') ? null : $rds['dccmemdate'];

	$stmt = $db->prepare("
	        UPDATE
	             `tbl_doc_stat` 
	        SET
					`datesubmit` = ?,
					`noOfRev`    = ?,
					`dccchair`   = ?,
					`qmr`        = ?,
					`pscdategiven`    = ?,
					`pscdatereturned` = ?,
					`rtodategiven`    = ?,  
					`rtodatereturned` = ?,
					`approvaldate`    = ?,
					`approvaldater`   = ?,
					`masterdate`      = ?,
					`conrtolleddate`  = ?,
					`distributedate`  = ?,

					`chairdate` = ?,
					`divdate`   = ?,
					`secdate`   = ?,
					`vchairdate` = ?,
					`dccmemid`   = ?,
					`dccmemdate` = ?
	        WHERE 
	            `docstatid` = ?               
	        "); 

	$stmt->bind_param("sisssssssssssssssisi", 
				$datesubmit
				,$noofrev
				,$dccchair
				,$qmr
				,$pscdategiven
				,$pscdatereturned
				,$rtodategiven
				,$rtodatereturned
				,$approvaldate
				,$approvaldater
				,$masterdate
				,$conrtolleddate
				,$distributedate
				,$chairdate
				,$divdate
				,$secdate
				,$vchairdate
				,$dccmemid
				,$dccmemdate	
				,$docstatid		       
	        );

	$stmt->execute();  	


}


?>