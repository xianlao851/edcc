<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"><head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>eDCC | DCRRF Form</title>
<link rel="icon" type="image/png" href="img/icon.gif"/>
<link href="../css/printing.css" rel="stylesheet" type="text/css" /> 
<style type="text/css">body{font-size:12px; } </style>
<script type="text/javascript">
//indow.print();
</script>
</head>

<body style="font-family: Arial, Times New Roman, Helvetica; font-size: 12px;" >


<div align="right" style=" margin-bottom:2px; height:12px; overflow:hidden; font-style: italic; " >MMMHMC-QP-001 Form4 Rev.3 - Document Creation/Revision Request Form (DCRRF)</div>
<div  style="font-family:Arial, Helvetica, sans-serif;" > <!-- content -->

  <?php

    include '../connect.php'; 
    extract($_GET);

    $qdoc = mysqli_query($db," 

        SELECT 
            `tbl_doc_stat`.`docstatid`,
            `tbl_doc_stat`.`docid`,
            `tbl_doc_stat`.`doctypeid`,
            `tbl_doc_stat`.`catid`,
            `tbl_doc_stat`.`category`,
            `tbl_doc_stat`.`officeid`,
            `tbl_doc_stat`.`docno`,
            `tbl_doc_stat`.`doccode`,
            `tbl_doc_stat`.`doctitle`,
            `tbl_doc_stat`.`manualtitle`,
            `tbl_doc_stat`.`author`,
            `tbl_doc_stat`.`noOfRev`,
            IFNULL(`tbl_doc_stat`.`initiator`, CONCAT(`tbl_user`.`fname`,' ',`tbl_user`.`mname`,' ',`tbl_user`.`lname`)) AS `initiator`,
            `tbl_doc_stat`.`det_of_req`,
            `tbl_doc_stat`.`justification`,
            DATE_FORMAT(`tbl_doc_stat`.`datesubmit`,'%M %d, %Y') AS `datesubmit`,

            `tbl_doc_stat`.`dccmemid`,
            IFNULL((SELECT CONCAT(`tbl_dccmembers`.`fname`,' ',`tbl_dccmembers`.`mname`,' ',`tbl_dccmembers`.`lname`) FROM `tbl_dccmembers` WHERE `tbl_dccmembers`.`dccmemid` = `tbl_doc_stat`.`dccmemid`), '') AS `dcc_mem_name`,
            IFNULL(DATE_FORMAT(`tbl_doc_stat`.`dcc_mem_date_give`,'%M %d, %Y'),'') AS `dcc_mem_date_give`,
            IFNULL(DATE_FORMAT(`tbl_doc_stat`.`dcc_mem_date_return`,'%M %d, %Y'),'') AS `dcc_mem_date_return`,
            `tbl_doc_stat`.`dcc_chair_id`,
            IFNULL((SELECT CONCAT(`tbl_dccmembers`.`fname`,' ',`tbl_dccmembers`.`mname`,' ',`tbl_dccmembers`.`lname`) FROM `tbl_dccmembers` WHERE `tbl_dccmembers`.`dccmemid` = `tbl_doc_stat`.`dcc_chair_id`), 'JAGIE T. LAGMAY,MBA/JOHN MARK T. MARUQUIN,RMT,MBA') AS `dcc_chair_name`,
            IFNULL((SELECT `tbl_dccmembers`.`designation` FROM `tbl_dccmembers` WHERE `tbl_dccmembers`.`dccmemid` = `tbl_doc_stat`.`dcc_chair_id`), 'Document Controller/ DCC Chairman') AS `dcc_chair_desig`,            
            IFNULL(DATE_FORMAT(`tbl_doc_stat`.`dcc_chair_give`,'%M %d, %Y'),'') AS `dcc_chair_give`,
            IFNULL(DATE_FORMAT(`tbl_doc_stat`.`dcc_chair_return`,'%M %d, %Y'),'') AS `dcc_chair_return`,
            
            `tbl_doc_stat`.`dcc_qmr_id`,
            IFNULL(`tbl_doc_stat`.`qmr_name`,'MARIA CRISTINA J. DULAY, MD, FPCP') AS `qmr_name`,
            IFNULL((SELECT `tbl_dccmembers`.`designation` FROM `tbl_dccmembers` WHERE `tbl_dccmembers`.`dccmemid` = `tbl_doc_stat`.`dcc_qmr_id`), 'Quality Management Representative') AS `dcc_qmr_desig`,  
            IFNULL(DATE_FORMAT(`tbl_doc_stat`.`qmr_date_give`,'%M %d, %Y'),'') AS `qmr_date_give`,
            IFNULL(DATE_FORMAT(`tbl_doc_stat`.`qmr_date_return`,'%M %d, %Y'),'') AS `qmr_date_return`,

            `tbl_doc_stat`.`dcc_approve_id`,
            IFNULL(`tbl_doc_stat`.`approve_name`,'MARIA LOURDES K. OTAYZA, MD, MHA, CESO V, FPOGS, AFACHSM') AS `approve_name`,
            IFNULL(DATE_FORMAT(`tbl_doc_stat`.`approve_date_give`,'%M %d, %Y'),'') AS `approve_date_give`,
            IFNULL(DATE_FORMAT(`tbl_doc_stat`.`approve_date_return`,'%M %d, %Y'),'') AS `approve_date_return`,            

            `tbl_doc_stat`.`is_date_retroactive`,
            `tbl_doc_stat`.`state_evid`,

            IFNULL(DATE_FORMAT(`tbl_doc_stat`.`doc_amend_prep_date`,'%M %d, %Y'),'&nbsp;') AS `doc_amend_prep_date`,
            IFNULL(DATE_FORMAT(`tbl_doc_stat`.`doc_hist_log_date`,'%M %d, %Y'),'&nbsp;') AS `doc_hist_log_date`,
            IFNULL(DATE_FORMAT(`tbl_doc_stat`.`masterdate`,'%M %d, %Y'),'&nbsp;') AS `masterdate`,
            IFNULL(DATE_FORMAT(`tbl_doc_stat`.`doc_upload_date`,'%M %d, %Y'),'&nbsp;') AS `doc_upload_date`,

            `tbl_doc_stat`.`stat`,
            `tbl_doc_stat`.`userid`,

            IFNULL(DATE_FORMAT(`tbl_doc_stat_rto`.`dcc_mem_rto_date_give`,'%M %d, %Y'),'____________________') AS `dcc_mem_rto_date_give`,
            IFNULL(DATE_FORMAT(`tbl_doc_stat_rto`.`dcc_mem_rto_date_return`,'%M %d, %Y'),'____________________') AS `dcc_mem_rto_date_return`,
            `tbl_doc_stat_rto`.`dcc_mem_rto_reason`,
            `tbl_doc_stat_rto`.`dcc_mem_esig`,

            IFNULL(DATE_FORMAT(`tbl_doc_stat_rto`.`dcc_chair_rto_date_give`,'%M %d, %Y'),'____________________') AS `dcc_chair_rto_date_give`,
            IFNULL(DATE_FORMAT(`tbl_doc_stat_rto`.`dcc_chair_rto_date_return`,'%M %d, %Y'),'____________________') AS `dcc_chair_rto_date_return`,            
            `tbl_doc_stat_rto`.`dcc_chair_rto_reason`,
            `tbl_doc_stat_rto`.`dcc_chair_esig`,

            IFNULL(DATE_FORMAT(`tbl_doc_stat_rto`.`qmr_rto_date_give`,'%M %d, %Y'),'____________________') AS `qmr_rto_date_give`,
            IFNULL(DATE_FORMAT(`tbl_doc_stat_rto`.`qmr_rto_date_return`,'%M %d, %Y'),'____________________') AS `qmr_rto_date_return`,             
            `tbl_doc_stat_rto`.`qmr_rto_reason`,
            `tbl_doc_stat_rto`.`dcc_qmr_esig`,

            IFNULL(DATE_FORMAT(`tbl_doc_stat_rto`.`approve_rto_date_give`,'%M %d, %Y'),'____________________') AS `approve_rto_date_give`,
            IFNULL(DATE_FORMAT(`tbl_doc_stat_rto`.`approve_rto_date_return`,'%M %d, %Y'),'____________________') AS `approve_rto_date_return`,               
            `tbl_doc_stat_rto`.`approve_rto_date_reason`,

            `tbl_doctype`.`doctypename`,
            `tbl_office`.`officeName`,
            `tbl_user`.`esignature`
        FROM 
            `tbl_doc_stat`
        INNER JOIN
            `tbl_doctype` ON `tbl_doctype`.`doctypeid` = `tbl_doc_stat`.`doctypeid`
        INNER JOIN
            `tbl_office` ON `tbl_office`.`officeID` = `tbl_doc_stat`.`officeid`
        INNER JOIN
            `tbl_user` ON `tbl_user`.`userid` = `tbl_doc_stat`.`userid`
        LEFT JOIN
            `tbl_doc_stat_rto` ON `tbl_doc_stat_rto`.`docstatid` = `tbl_doc_stat`.`docstatid`

        WHERE
            `tbl_doc_stat`.`docstatid` = '$docstatid'
            AND `tbl_doc_stat`.`status` = 'A'

    ");
    $rdoc = mysqli_fetch_array($qdoc, MYSQLI_ASSOC);

    $initiator   = $rdoc['initiator'];
    $initiatorid = $rdoc['userid'];
    $datesubmit  = $rdoc['datesubmit'];
    $offname     = $rdoc['officeName'];
    $mantitle    = '&nbsp;';
    $doctitle    = $rdoc['doctitle'];
    $doccat      = $rdoc['category'];
    $doccatid    = $rdoc['catid'];
    $doctypeid   = $rdoc['doctypeid'];
    $doctypename = $rdoc['doctypename'];
    $doccode     = ($rdoc['doccode'] != null) ? $rdoc['doccode'] : '&nbsp;';
    $docauthor   = $rdoc['author'];
    $docrevno    = ($rdoc['noOfRev'] != null) ? $rdoc['noOfRev'] : '&nbsp;';
    $detofreq    = $rdoc['det_of_req'];
    $justify     = $rdoc['justification'];
    $docstat     = $rdoc['stat'];

    $dccmemid       = $rdoc['dccmemid']; 
    $dcc_mem_name   = $rdoc['dcc_mem_name']; 
    $dcc_mem_esig     = $rdoc['dcc_mem_esig']; 

    $dcc_chair_id   = $rdoc['dcc_chair_id']; 
    $dcc_chair_name =  $rdoc['dcc_chair_name']; 
    $dcc_chair_desig =  $rdoc['dcc_chair_desig'];
    $dcc_chair_esig_yn  =  $rdoc['dcc_chair_esig'];

    $dcc_mem_date_give    = $rdoc['dcc_mem_date_give']; 
    $dcc_mem_date_return  = $rdoc['dcc_mem_date_return']; 

    $dcc_chair_give       = $rdoc['dcc_chair_give'];  
    $dcc_chair_return     = $rdoc['dcc_chair_return']; 

    $dcc_qmr_id           = $rdoc['dcc_qmr_id']; 
    $qmr_name             = $rdoc['qmr_name']; 
    $dcc_qmr_desig        = $rdoc['dcc_qmr_desig']; 
    $qmr_date_give        = $rdoc['qmr_date_give'];
    $qmr_date_return      = $rdoc['qmr_date_return'];  
    $dcc_qmr_esig_yn      = $rdoc['dcc_qmr_esig']; 

    $dcc_apprv_id         = $rdoc['dcc_approve_id']; 
    $approve_name         = $rdoc['approve_name'];  
    $dcc_apprv_desig      = 'Medical Center Chief II/Division Head/ Authorized Representative';
    $approve_date_give    = $rdoc['approve_date_give'];  
    $approve_date_return  = $rdoc['approve_date_return'];

    $is_date_retroactive  = $rdoc['is_date_retroactive'];
    $state_evid           = $rdoc['state_evid'];
    $doc_amend_prep_date  = $rdoc['doc_amend_prep_date'];
    $doc_hist_log_date    = $rdoc['doc_hist_log_date']; 
    $masterdate           = $rdoc['masterdate']; 
    $doc_upload_date      = $rdoc['doc_upload_date'];

    $dcc_mem_rto_date_give      = $rdoc['dcc_mem_rto_date_give']; 
    $dcc_mem_rto_date_return    = $rdoc['dcc_mem_rto_date_return']; 
    $dcc_mem_rto_reason         = $rdoc['dcc_mem_rto_reason']; 
    $dcc_chair_rto_date_give    = $rdoc['dcc_chair_rto_date_give']; 
    $dcc_chair_rto_date_return  = $rdoc['dcc_chair_rto_date_return']; 
    $dcc_chair_rto_reason       = $rdoc['dcc_chair_rto_reason']; 
    $qmr_rto_date_give          = $rdoc['qmr_rto_date_give']; 
    $qmr_rto_date_return        = $rdoc['qmr_rto_date_return']; 
    $qmr_rto_reason             = $rdoc['qmr_rto_reason']; 
    $approve_rto_date_give      = $rdoc['approve_rto_date_give']; 
    $approve_rto_date_return    = $rdoc['approve_rto_date_return']; 
    $approve_rto_date_reason    = $rdoc['approve_rto_date_reason'];

    $esignature = $rdoc['esignature'];

    $rtocounter = 0;
  ?>

  <table style="width:100%; border-collapse: collapse; " border="1" >
        <tr>
            <td width="25%" align="center" valign="center" style="height:100px;" ><img height="80" width="80" src="../images/mmmh logo.png" ></td>
            <td width="75%" style="font-family:Arial; font-size:17px; font-style: bold; " align="center" valign="center" ><strong>DOCUMENT CREATION/REVISION REQUEST FORM</strong></td>
        </tr>
  </table>

  <table style="width:100%; border-collapse: collapse; margin-top: 20px; " border="1" >
    <tr>
        <td width="64%" valign="top" >
            <div>Initiator:</div>
            <?php 
            if($esignature == '' || $esignature == null){?>
                <div style="padding: 10px 0px; " align="center" >
                    <span style="border-bottom: 1px solid;" ><?php print $initiator; ?></span><br />
                    Signature over Printer Name
                </div>
            <?php
            }else{?>

                <div style=" margin-top:-10px; padding: 0px 0px 10px 0px; " align="center" >
                    <div style="margin-left:-50px;" ><img src="<?php print $esignature; ?>" alt="" height="30" width="150" /></div>
                    <div style="margin-top:-15px;" ><span style="border-bottom: 1px solid;" ><?php print $initiator; ?></span></div>
                    <div>Signature over Printer Name</div>
                </div>

            <?php
            }?>
        </td>
        <td width="18%" valign="top" >
            <div>Date:</div>
            <div><?php print $datesubmit; ?></div>            
        </td>        
        <td width="18%" valign="top" >
            <div>Office:</div>
            <div><?php print $offname; ?></div>
        </td>
    </tr>
    <tr>
        <td colspan="2" valign="top" style="padding-left: 10px;" >
            <div><strong>1.&nbsp;&nbsp;&nbsp;DETAILS OF DOCUMENT TO BE PREPARED/REVISED/DELETED</strong></div>
            <div style="padding: 10px 0px;" >


                <div style="float:left; padding: 0px 10px 10px 40px;" >Document Title:</div>
                <div style="float:left; width: 400px; border-bottom: 1px solid; " ><?php print $doctitle; ?></div>
                <div style="clear:both;" ></div>

                <div style="float:left; padding: 0px 0px 0px 40px;" >Document Number:</div>
                <div style="float:left; width: 290px; border-bottom: 1px solid; " ><?php print $doccode; ?></div>
                <div style="float:left; ">Revision Number:</div>
                <div style="float:left; width: 30px; border-bottom: 1px solid; " ><?php print $docrevno; ?></div>
                <div style="clear:both;" ></div>

                <div style="padding: 1px 0px 0px 40px; font-size:9px; font-style:italic;" >Note: Please attach a copy of the document requested to be created/changed</div> 

            </div>
        </td>
        <td valign="top" style="padding-left: 10px;" >
            <div><strong>Tick/Fill<br />appropriate box</strong></div>
            <div style="padding:5px 0px; " >
                <div style="float:left; margin-top: 8px; border: 1px solid; width: 20px;" align="center" ><?php $docstat == 'N' ? print '/' : print '&nbsp;'; ?></div>
                <div style="float:left; margin-top: 8px; margin-left: 8px;" >New</div>
                <div style="clear:both;" ></div>

                <div style="float:left; margin-top: 8px; border: 1px solid; width: 20px;" align="center" ><?php $docstat == 'R' ? print '/' : print '&nbsp;'; ?></div>
                <div style="float:left; margin-top: 8px; margin-left: 8px;" >Revision</div>
                <div style="clear:both;" ></div>

                <div style="float:left; margin-top: 8px; border: 1px solid; width: 20px;" align="center" ><?php $docstat == 'D' ? print '/' : print '&nbsp;'; ?></div>
                <div style="float:left; margin-top: 8px; margin-left: 8px;" >Deletion</div>
                <div style="clear:both;" ></div>

            </div>
        </td>
    </tr>
    <tr>
        <td colspan="3" style="padding-left: 10px;" >
            <div><strong>2.&nbsp;&nbsp;&nbsp;DETAILS OF REQUEST (CREATION/REVISION/DELETION)</strong></div>
            <div style="padding: 1px 1px 10px 30px;" ><?php print $detofreq; ?></div>
            <div><strong>3.&nbsp;&nbsp;&nbsp;JUSTIFICATION <span style="font-style: italic;" >(Provide additional sheet if necessary)</span></strong></div>
            <div style="padding: 1px 1px 10px 30px;" ><?php print $justify; ?></div>
        </td>
    </tr>
    <tr>
        <td colspan="3" style="padding-left: 10px;">
            <div><strong>4.&nbsp;&nbsp;&nbsp;REVIEWED</strong> <span style="font-style: italic;" >(Tick/Fill appropriate box)</span></div>
            
            <div style="padding-left: 30px;" >

                <div style="float:left; margin-top: 8px; border: 1px solid; width: 20px;" align="center" ><?php ($dcc_mem_date_give != '' &&  $dcc_mem_date_return != '') ? print '/' : print '&nbsp;' ?></div>
                <div style="float:left; margin-top: 8px; margin-left: 8px;" ><strong>Reviwed by:</strong></div>
                <div style="clear:both;" ></div>
            </div>
            
            <div style="padding-left: 20px;" >
                <div style="float:left; margin: 8px 0px 0px 8px; width:250px;" >
                    <?php
                    #print $dccmemid.'asd';
                    if($dccmemid != '' && $dccmemid != null){
                        $dccmem_esig = '';
                        $qdccmem_esig = mysqli_query($db," 
                                            SELECT 
                                                `tbl_dccmembers`.`userid`,
                                                `tbl_dccmembers`.`designation`,
                                                `tbl_user`.`esignature`
                                            FROM 
                                                `tbl_dccmembers`
                                            LEFT JOIN
                                                `tbl_user` ON  `tbl_user`.`userid` = `tbl_dccmembers`.`userid`
                                            WHERE 
                                                `tbl_dccmembers`.`dccmemid` =  '$dccmemid' ");
                       $rdccmem_esig = mysqli_fetch_array($qdccmem_esig, MYSQLI_ASSOC);
                       $dccmem_esig = $rdccmem_esig['esignature'];
                    
                       if($dccmem_esig != '' && $dccmem_esig != null && $dcc_mem_esig == 'Y'){
                            ?>

                            <div style="margin-top:-10px;"><img src="<?php print $dccmem_esig; ?>" alt="" height="30" width="150" /></div>
                            <div style="margin-top:-20px; border-bottom: 1px solid;" ><strong><?php $dcc_mem_name != '' ? print strtoupper($dcc_mem_name) : print '&nbsp;' ?></strong></div>
                    <?php
                       }else{?>
                            <div style="border-bottom: 1px solid;" ><strong><?php $dcc_mem_name != '' ? print strtoupper($dcc_mem_name) : print '&nbsp;' ?></strong></div>
                    <?php
                       }
                    }else{?>
                        <div style="border-bottom: 1px solid;" ><strong><?php $dcc_mem_name != '' ? print strtoupper($dcc_mem_name) : print '&nbsp;' ?></strong></div>
                    <?php
                    }?>

                    <div>DCC Member</div>
                </div>

                <div style="float:left; margin: 8px 0px 0px 20px; " >
                    <?php
                    #print $dcc_chair_desig;
                    #print $dcc_chair_esig.'asd';
                    if($dcc_chair_id != '' && $dcc_chair_id != null){
                        $dcc_chair_esig = '';
                        $qdcc_chair_esig = mysqli_query($db," 
                                            SELECT 
                                                `tbl_dccmembers`.`userid`,
                                                `tbl_dccmembers`.`designation`,
                                                `tbl_user`.`esignature`
                                            FROM 
                                                `tbl_dccmembers`
                                            LEFT JOIN
                                                `tbl_user` ON  `tbl_user`.`userid` = `tbl_dccmembers`.`userid`
                                            WHERE 
                                                `tbl_dccmembers`.`dccmemid` =  '$dcc_chair_id' ");
                       $rdcc_chair_esig = mysqli_fetch_array($qdcc_chair_esig, MYSQLI_ASSOC);
                       $dcc_chair_esig  = $rdcc_chair_esig['esignature'];
                       
                       if($dcc_chair_esig != '' && $dcc_chair_esig != null && $dcc_chair_esig_yn == 'Y'){
                            $dcc_chair_desig = $rdcc_chair_esig['designation'];
                        ?>

                            <div style="margin-top:-20px;"><img src="<?php print $dcc_chair_esig; ?>" alt="" height="30" width="150" /></div>
                            <div style="margin-top:-10px; border-bottom: 1px solid;" ><strong><?php print strtoupper($dcc_chair_name); ?></strong></div>
                            <div><?php print $dcc_chair_desig; ?></div>
                    <?php
                       }else{?>
                        <div style="border-bottom: 1px solid;" ><strong><?php print strtoupper($dcc_chair_name); ?></strong></div>
                        <div><?php print $dcc_chair_desig; ?></div>
                    <?php
                       }
                    }else{?>

                    	<div style="border-bottom: 1px solid;" ><strong><?php print strtoupper($dcc_chair_name); ?></strong></div>
                    	<div><?php print $dcc_chair_desig; ?></div>

                    <?php
                    }?>
                </div>

                <div style="clear:both;" ></div>

                <div style="float:left; margin: 8px 0px 0px 8px; width:250px;" >
                	<div>Date Given: <u><?php $dcc_mem_date_give != '' ? print '<u>'.$dcc_mem_date_give.'</u>' : print '____________________'; ?></div>
                </div>
                <div style="float:left; margin: 8px 0px 0px 20px;" >
                	<div>Date Given: <?php $dcc_chair_give != '' ? print '<u>'.$dcc_chair_give.'</u>' : print '__________________/__________________'; ?></div>
                </div>
                <div style="clear:both;" ></div>

                <div style="float:left; margin: 8px 0px 0px 8px; width:250px;" >
                	<div>Date returned: <?php $dcc_mem_date_return != '' ? print '<u>'.$dcc_mem_date_return.'</u>' : print '__________________'; ?></div>
                </div>
                <div style="float:left; margin: 8px 0px 0px 20px;" >
                	<div>Date returned: <?php $dcc_chair_return != '' ? print '<u>'.$dcc_chair_return.'</u>' : print '________________/__________________'; ?></div>
                </div>
                <div style="clear:both;" ></div>

            </div>

            <?php 
            if($dcc_mem_rto_reason != null || $dcc_mem_rto_reason != ''){?>

                <div style="padding-left: 60px;" >
                    <div style="float:left; margin-top: 8px; border: 1px solid; width: 20px;" align="center" >/</div>
                    <div style="float:left; margin-top: 8px; margin-left: 8px;" ><strong>Request Denied: (DCC Member)</strong></div>
                    <div style="clear:both;" ></div>
                </div>
                
                <div style="padding-left: 82px;" >
                    <div style="float:left; margin: 8px 0px 0px 8px; width: 180px; " >Reason/s and Suggestion/s:</div>
                    <div style="float:left; margin: 3px 0px 0px 8px; width: 430px; border-bottom: 1px solid;" ><?php print nl2br($dcc_mem_rto_reason); ?></div>
                    <div style="clear:both;" ></div>

                    <div style=" margin: 8px 0px 0px 8px; " ><strong>Action:</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Return to initiator for necessary actions/corrections</div>
                    
                    <div style="float:left; margin: 8px 0px 0px 50px; width:250px;" >
                    	<div>Date Given: <u><?php print $dcc_mem_rto_date_give; ?></u></div>
                    </div>
                    <div style="float:left; margin: 8px 0px 0px 8px; width:250px;" >
                    	<div style="border-bottom: 1px solid;" >&nbsp;</div>
                    	<div>Signature over Printed Name</div>
                    </div>
                    <div style="clear:both;" ></div>

                    <div style="float:left; margin: 8px 0px 0px 50px; width:250px;" >
                    	<div>Date Returned: <u><?php print $dcc_mem_rto_date_return; ?></u></div>
                    </div>
                    <div style="float:left; margin: 8px 0px 0px 8px; width:250px;" >
                    	<div style="border-bottom: 1px solid;" >&nbsp;</div>
                    	<div>Signature over Printed Name</div>
                    </div>
                    <div style="clear:both;" ></div> 

                </div>

            <?php
             $rtocounter++;
            }

            if($dcc_chair_rto_reason != null || $dcc_chair_rto_reason != ''){?>

                <div style="padding-left: 60px;" >
                    <div style="float:left; margin-top: 8px; border: 1px solid; width: 20px;" align="center" >/</div>
                    <div style="float:left; margin-top: 8px; margin-left: 8px;" ><strong>Request Denied: (DCC Chair)</strong></div>
                    <div style="clear:both;" ></div>
                </div>
                
                <div style="padding-left: 82px;" >
                    <div style="float:left; margin: 8px 0px 0px 8px; width: 180px; " >Reason/s and Suggestion/s:</div>
                    <div style="float:left; margin: 3px 0px 0px 8px; width: 430px; border-bottom: 1px solid;" ><?php print nl2br($dcc_chair_rto_reason); ?></div>
                    <div style="clear:both;" ></div>

                    <div style=" margin: 8px 0px 0px 8px; " ><strong>Action:</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Return to initiator for necessary actions/corrections</div>
                    
                    <div style="float:left; margin: 8px 0px 0px 50px; width:250px;" >
                        <div>Date Given: <u><?php print $dcc_chair_rto_date_give; ?></u></div>
                    </div>
                    <div style="float:left; margin: 8px 0px 0px 8px; width:250px;" >
                        <div style="border-bottom: 1px solid;" >&nbsp;</div>
                        <div>Signature over Printed Name</div>
                    </div>
                    <div style="clear:both;" ></div>

                    <div style="float:left; margin: 8px 0px 0px 50px; width:250px;" >
                        <div>Date Returned: <u><?php print $dcc_chair_rto_date_return; ?></u></div>
                    </div>
                    <div style="float:left; margin: 8px 0px 0px 8px; width:250px;" >
                        <div style="border-bottom: 1px solid;" >&nbsp;</div>
                        <div>Signature over Printed Name</div>
                    </div>
                    <div style="clear:both;" ></div> 

                </div>

            <?php
                $rtocounter++;
            }

            if($qmr_rto_reason != null || $qmr_rto_reason != ''){?>

                <div style="padding-left: 60px;" >
                    <div style="float:left; margin-top: 8px; border: 1px solid; width: 20px;" align="center" >/</div>
                    <div style="float:left; margin-top: 8px; margin-left: 8px;" ><strong>Request Denied: (QMR)</strong></div>
                    <div style="clear:both;" ></div>
                </div>
                
                <div style="padding-left: 82px;" >
                    <div style="float:left; margin: 8px 0px 0px 8px; width: 180px; " >Reason/s and Suggestion/s:</div>
                    <div style="float:left; margin: 3px 0px 0px 8px; width: 430px; border-bottom: 1px solid;" ><?php print nl2br($qmr_rto_reason); ?></div>
                    <div style="clear:both;" ></div>

                    <div style=" margin: 8px 0px 0px 8px; " ><strong>Action:</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Return to initiator for necessary actions/corrections</div>
                    
                    <div style="float:left; margin: 8px 0px 0px 50px; width:250px;" >
                        <div>Date Given: <u><?php print $qmr_rto_date_give; ?></u></div>
                    </div>
                    <div style="float:left; margin: 8px 0px 0px 8px; width:250px;" >
                        <div style="border-bottom: 1px solid;" >&nbsp;</div>
                        <div>Signature over Printed Name</div>
                    </div>
                    <div style="clear:both;" ></div>

                    <div style="float:left; margin: 8px 0px 0px 50px; width:250px;" >
                        <div>Date Returned: <u><?php print $qmr_rto_date_return; ?></u></div>
                    </div>
                    <div style="float:left; margin: 8px 0px 0px 8px; width:250px;" >
                        <div style="border-bottom: 1px solid;" >&nbsp;</div>
                        <div>Signature over Printed Name</div>
                    </div>
                    <div style="clear:both;" ></div> 

                </div>

            <?php
                $rtocounter++;
            }


            if($approve_rto_date_reason != null || $approve_rto_date_reason != ''){?>

                <div style="padding-left: 60px;" >
                    <div style="float:left; margin-top: 8px; border: 1px solid; width: 20px;" align="center" >/</div>
                    <div style="float:left; margin-top: 8px; margin-left: 8px;" ><strong>Request Denied: (Approval)</strong></div>
                    <div style="clear:both;" ></div>
                </div>
                
                <div style="padding-left: 82px;" >
                    <div style="float:left; margin: 8px 0px 0px 8px; width: 180px; " >Reason/s and Suggestion/s:</div>
                    <div style="float:left; margin: 3px 0px 0px 8px; width: 430px; border-bottom: 1px solid;" ><?php print nl2br($approve_rto_date_reason); ?></div>
                    <div style="clear:both;" ></div>

                    <div style=" margin: 8px 0px 0px 8px; " ><strong>Action:</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Return to initiator for necessary actions/corrections</div>
                    
                    <div style="float:left; margin: 8px 0px 0px 50px; width:250px;" >
                        <div>Date Given: <u><?php print $approve_rto_date_give; ?></u></div>
                    </div>
                    <div style="float:left; margin: 8px 0px 0px 8px; width:250px;" >
                        <div style="border-bottom: 1px solid;" >&nbsp;</div>
                        <div>Signature over Printed Name</div>
                    </div>
                    <div style="clear:both;" ></div>

                    <div style="float:left; margin: 8px 0px 0px 50px; width:250px;" >
                        <div>Date Returned: <u><?php print $approve_rto_date_return; ?></u></div>
                    </div>
                    <div style="float:left; margin: 8px 0px 0px 8px; width:250px;" >
                        <div style="border-bottom: 1px solid;" >&nbsp;</div>
                        <div>Signature over Printed Name</div>
                    </div>
                    <div style="clear:both;" ></div> 

                </div>

            <?php
                $rtocounter++;
            }

            if($rtocounter == 0){?>

                <div style="padding-left: 60px;" >
                    <div style="float:left; margin-top: 8px; border: 1px solid; width: 20px;">&nbsp;</div>
                    <div style="float:left; margin-top: 8px; margin-left: 8px;" ><strong>Request Denied:</strong></div>
                    <div style="clear:both;" ></div>
                </div>
                
                <div style="padding-left: 82px;" >
                    <div style="float:left; margin: 8px 0px 0px 8px; width: 180px; " >Reason/s and Suggestion/s:</div>
                    <div style="float:left; margin: 3px 0px 0px 8px; width: 430px; border-bottom: 1px solid;" >&nbsp;</div>
                    <div style="clear:both;" ></div>

                    <div style=" margin: 8px 0px 0px 8px; " ><strong>Action:</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Return to initiator for necessary actions/corrections</div>
                    
                    <div style="float:left; margin: 8px 0px 0px 50px; width:250px;" >
                        <div>Date Given: <u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u></div>
                    </div>
                    <div style="float:left; margin: 8px 0px 0px 8px; width:250px;" >
                        <div style="border-bottom: 1px solid;" >&nbsp;</div>
                        <div>Signature over Printed Name</div>
                    </div>
                    <div style="clear:both;" ></div>

                    <div style="float:left; margin: 8px 0px 0px 50px; width:250px;" >
                        <div>Date Returned: <u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u></div>
                    </div>
                    <div style="float:left; margin: 8px 0px 0px 8px; width:250px;" >
                        <div style="border-bottom: 1px solid;" >&nbsp;</div>
                        <div>Signature over Printed Name</div>
                    </div>
                    <div style="clear:both;" ></div> 

                </div>

            <?php
            }?>

             <div style="padding-left: 30px;" >
                <div style="float:left; margin-top: 8px; border: 1px solid; width: 20px;" align="center" ><?php ($qmr_date_give != '' && $qmr_date_return != '') ? print '/' : print '&nbsp;'; ?></div>
                <div style="float:left; margin-top: 8px; margin-left: 8px;" ><strong>Request ready for approval of QMR</strong></div>
                <div style="clear:both;" ></div>

                <div style="margin-top: 8px; margin-left: 36px; " >

                    <?php
                    #print $dcc_qmr_esig_yn.'asd';
                    if($dcc_qmr_id != '' && $dcc_qmr_id != null){
                        $qmr_esig = '';
                        $qdcc_qmr_esig = mysqli_query($db," 
                                            SELECT 
                                                `tbl_dccmembers`.`userid`,
                                                `tbl_dccmembers`.`designation`,
                                                `tbl_user`.`esignature`
                                            FROM 
                                                `tbl_dccmembers`
                                            LEFT JOIN
                                                `tbl_user` ON  `tbl_user`.`userid` = `tbl_dccmembers`.`userid`
                                            WHERE 
                                                `tbl_dccmembers`.`dccmemid` =  '$dcc_qmr_id' ");
                       $rdcc_qmr_esig = mysqli_fetch_array($qdcc_qmr_esig, MYSQLI_ASSOC);
                       $qmr_esig = $rdcc_qmr_esig['esignature'];
                    
                       if($qmr_esig != '' && $qmr_esig != null && $dcc_qmr_esig_yn == 'Y'){
                            $dcc_qmr_desig = $rdcc_qmr_esig['designation'];
                            ?>

                            <div style="margin-top:-10px; margin-left:20px; "><img src="<?php print $qmr_esig; ?>" alt="" height="30" width="150" /></div>
                            <div style="margin-top:-10px; " ><strong><?php print strtoupper($qmr_name); ?></strong></div>
                            <div><?php print $dcc_qmr_desig; ?></div>
                    <?php
                       }else{?>
                        <div style="" ><strong><?php print strtoupper($qmr_name); ?></strong></div>
                        <div><?php print $dcc_qmr_desig; ?></div>
                    <?php
                       }
                    }else{?>

                        <div style="" ><strong><?php print strtoupper($qmr_name); ?></strong></div>
                        <div><?php print $dcc_qmr_desig; ?></div>

                    <?php
                    }?>

                </div>
             

                <div style="float:left; margin: 8px 0px 0px 36px; width:250px; " >
                	<div>Date Given: <u><?php $qmr_date_give != '' ? print $qmr_date_give : print '____________________'; ?></u></div>
                </div>
                <div style="float:left; margin: 8px 0px 10px 10px; width:250px;" >
                	<div>Date Returned to DCC: <u><?php $qmr_date_return != '' ? print $qmr_date_return : print '__________________'; ?></u></div>
                </div>
                <div style="clear:both;" ></div>
            </div>           

        </td>
    </tr>

    <tr>
        <td colspan="3" style="padding-left: 10px;">
            <div><strong>5.&nbsp;&nbsp;&nbsp;Approval</strong></div>
            <div style="padding:0px 0px 2px 20px;" >
                    <?php
                    #print $dcc_qmr_esig_yn.'asd';
                    if($dcc_apprv_id != '' && $dcc_apprv_id != null){
                 
                        $qdcc_apprv = mysqli_query($db," 
                                            SELECT 
                                                `tbl_dccmembers`.`designation`
                                            FROM 
                                                `tbl_dccmembers`
                                            LEFT JOIN
                                                `tbl_user` ON  `tbl_user`.`userid` = `tbl_dccmembers`.`userid`
                                            WHERE 
                                                `tbl_dccmembers`.`dccmemid` =  '$dcc_apprv_id' ");
                       $rdcc_apprv = mysqli_fetch_array($qdcc_apprv, MYSQLI_ASSOC);
                       $dcc_apprv_desig = $rdcc_apprv['designation']; 
                    }
                    ?>

                <div style="margin-top: 25px; width: 400px; border-bottom:1px solid; " ><strong><?php print strtoupper($approve_name); ?></strong></div>
                <div style="margin-top: 2px; width: 400px; " ><i><?php print $dcc_apprv_desig; ?></i></div>
                
                <div style="float:left; margin: 8px 0px 0px 0px; width:250px;" >
                	<div><i>Date Given:</i> <?php $approve_date_give != '' ? print '<u>'.$approve_date_give.'</u>' : print '________________'; ?></div>
                </div>
                <div style="float:left; margin: 8px 0px 0px 0px;" >
                	<div><i>Date Returned:</i> <?php $approve_date_return != '' ? print '<u>'.$approve_date_return.'</u>' : print '________________' ?></div>
                </div>
                <div style="clear:both;" ></div>


                <div style="margin: 8px 0px 1px 15px;" >
                	<div>
                        Retroactive Effectivity Date?
                        <?php 
                        if($is_date_retroactive == 'Y')
                        print ' <u> / </u> Yes _No ';
                        else
                        print ' _Yes _No ';
                        ?>
                        
                        If yes, state evidence 

                        <?php
                        if($state_evid != null || $state_evid != '')
                        print '<u>'.$state_evid.'</u>';
                        else
                        print '____________________';
                        ?>
                    </div>
                </div>

            </div>

        </td>
    </tr>

    <tr>
        <td colspan="3" style="padding-left: 10px;">
            <div><strong>6.&nbsp;&nbsp;&nbsp;ACTION BY THE DOCUMENTS/RECORDS COORDINATOR</strong></div>
            <div style="padding:5px 0px 20px 0px;" >
                    
                <div style="float:left; margin: 0px 0px 0px 8px;  width:230px; " >&nbsp;</div>
                <div style="float:left; margin: 0px 0px 0px 8px;  width: 150px; "  align="center">Date</div>
                <div style="float:left; margin: 0px 0px 0px 8px;  width: 150px;  " align="center" >Signature</div>
                <div style="clear:both;" ></div>                      


                <div style="float:left; margin: 3px 0px 0px 40px; width:200px; " >Document Amended/Prepared</div>
                <div style="float:left; margin: 3px 0px 0px 8px; border-bottom: 1px solid; width: 150px; " ><?php print $doc_amend_prep_date; ?></div>
                <div style="float:left; margin: 3px 0px 0px 8px; border-bottom: 1px solid; width: 150px;"  >&nbsp;</div>
                <div style="clear:both;" ></div>  

                <div style="float:left; margin: 3px 0px 0px 40px; width:200px;" >Document History Log Updated</div>
                <div style="float:left; margin: 3px 0px 0px 8px; border-bottom: 1px solid; width: 150px; " ><?php print $doc_hist_log_date; ?></div>
                <div style="float:left; margin: 3px 0px 0px 8px; border-bottom: 1px solid; width: 150px;"  >&nbsp;</div>
                <div style="clear:both;" ></div>  

                <div style="float:left; margin: 3px 0px 0px 40px; width:200px;" >Masterlist Updated</div>
                <div style="float:left; margin: 3px 0px 0px 8px; border-bottom: 1px solid; width: 150px; " ><?php print $masterdate; ?></div>
                <div style="float:left; margin: 3px 0px 0px 8px; border-bottom: 1px solid; width: 150px;"  >&nbsp;</div>
                <div style="clear:both;" ></div>
                      
                <div style="float:left; margin: 3px 0px 0px 40px; width:200px;" >Document Uploaded</div>
                <div style="float:left; margin: 3px 0px 0px 8px; border-bottom: 1px solid; width: 150px; " ><?php print $doc_upload_date; ?></div>
                <div style="float:left; margin: 3px 0px 0px 8px; border-bottom: 1px solid; width: 150px;"  >&nbsp;</div>
                <div style="clear:both;" ></div>

            </div>

            </div>
        </td>
    </tr>

  </table>
  
  
  
</div> <!-- content -->

</body>
</html>
