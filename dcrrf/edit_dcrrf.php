<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>e-DCC | DCRRF</title>
<link rel="icon" href="../icons/mmmh.png">
<link rel="stylesheet"  href="../css/navigation_header.css" />        
<script type="text/javascript" src="../js/jquery-1.11.3.min.js"></script>
    
<script type="text/javascript"  src="../bootstrap/js/bootstrap.js"></script>
<link rel="stylesheet"  href="../bootstrap/css/bootstrap.css" />    
<link rel="stylesheet"  href="../css/pagination.css" />   
<link rel="stylesheet"  href="../css/lower_nav.css" />  
    
<link rel="stylesheet" href="../css/spinner.css">

<!--Date Picker-->
<link rel="stylesheet" href="../plug_ins/jquery/development-bundle/themes/base/jquery.ui.all.css">

<script src="../plug_ins/jquery/development-bundle/ui/jquery.ui.core.js"></script>
<script src="../plug_ins/jquery/development-bundle/ui/jquery.ui.widget.js"></script>
<script src="../plug_ins/jquery/development-bundle/ui/jquery.ui.datepicker.js"></script>    

<script type="text/javascript" src="../js/dcrrf.js"></script>  

<!-- <script type="text/javascript" >
$(document).ready(function(){
});

function btn_delete(docstatid){
    var confirm_cancel = confirm('Are you sure you want to delete?');
    if(confirm_cancel == true){

            $.ajax({
                type: "POST",
                url: 'dcrrfcancel.php',
                cache:false,
                data: {docstatid:docstatid} ,
                dataType:"html"
            }).done( function(data){
                alert('DCRRF cancelled!');
                window.open('index.php','_self');

            }); 

    }


}
</script> -->
</head>

    
<body style="margin:0; padding:0; font-family:Arial; font-size:12px; background:#F5F5F5; " >
    <div class="mainPanel" style="width:100%;" >
        <?php 
        include '../header3.php'; 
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
                DATE_FORMAT(`tbl_doc_stat`.`datesubmit`,'%Y-%m-%d') AS `datesubmit`,

                IFNULL((SELECT CONCAT(`tbl_dccmembers`.`fname`,' ',`tbl_dccmembers`.`mname`,' ',`tbl_dccmembers`.`lname`) FROM `tbl_dccmembers` WHERE `tbl_dccmembers`.`dccmemid` = `tbl_doc_stat`.`dccmemid`), '&nbsp;') AS `dcc_mem_name`,
                IFNULL(DATE_FORMAT(`tbl_doc_stat`.`dcc_mem_date_give`,'%M %d, %Y'),'') AS `dcc_mem_date_give`,
                IFNULL(DATE_FORMAT(`tbl_doc_stat`.`dcc_mem_date_return`,'%M %d, %Y'),'') AS `dcc_mem_date_return`,
                IFNULL((SELECT CONCAT(`tbl_dccmembers`.`fname`,' ',`tbl_dccmembers`.`mname`,' ',`tbl_dccmembers`.`lname`) FROM `tbl_dccmembers` WHERE `tbl_dccmembers`.`dccmemid` = `tbl_doc_stat`.`dcc_chair_id`), 'JAGIE T. LAGMAY,MBA/JOHN MARK T. MARUQUIN,RMT,MBA') AS `dcc_chair_name`,
                
                IFNULL(DATE_FORMAT(`tbl_doc_stat`.`dcc_chair_give`,'%M %d, %Y'),'') AS `dcc_chair_give`,
                IFNULL(DATE_FORMAT(`tbl_doc_stat`.`dcc_chair_return`,'%M %d, %Y'),'') AS `dcc_chair_return`,
                
                IFNULL(`tbl_doc_stat`.`qmr_name`,'MARIA CRISTINA J. DULAY, MD, FPCP') AS `qmr_name`,
                IFNULL(DATE_FORMAT(`tbl_doc_stat`.`qmr_date_give`,'%M %d, %Y'),'') AS `qmr_date_give`,
                IFNULL(DATE_FORMAT(`tbl_doc_stat`.`qmr_date_return`,'%M %d, %Y'),'') AS `qmr_date_return`,

                IFNULL(`tbl_doc_stat`.`approve_name`,'&nbsp;') AS `approve_name`,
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
                `tbl_doctype`.`doctypename`,
                `tbl_office`.`officeName`,

                IFNULL(DATE_FORMAT(`tbl_doc_stat_rto`.`dcc_mem_rto_date_give`,'%M %d, %Y'),'') AS `dcc_mem_rto_date_give`,
                IFNULL(DATE_FORMAT(`tbl_doc_stat_rto`.`dcc_mem_rto_date_return`,'%M %d, %Y'),'') AS `dcc_mem_rto_date_return`,
                `tbl_doc_stat_rto`.`dcc_mem_rto_reason`,

                IFNULL(DATE_FORMAT(`tbl_doc_stat_rto`.`dcc_chair_rto_date_give`,'%M %d, %Y'),'') AS `dcc_chair_rto_date_give`,
                IFNULL(DATE_FORMAT(`tbl_doc_stat_rto`.`dcc_chair_rto_date_return`,'%M %d, %Y'),'') AS `dcc_chair_rto_date_return`,            
                `tbl_doc_stat_rto`.`dcc_chair_rto_reason`,

                IFNULL(DATE_FORMAT(`tbl_doc_stat_rto`.`qmr_rto_date_give`,'%M %d, %Y'),'') AS `qmr_rto_date_give`,
                IFNULL(DATE_FORMAT(`tbl_doc_stat_rto`.`qmr_rto_date_return`,'%M %d, %Y'),'') AS `qmr_rto_date_return`,             
                `tbl_doc_stat_rto`.`qmr_rto_reason`,

                IFNULL(DATE_FORMAT(`tbl_doc_stat_rto`.`approve_rto_date_give`,'%M %d, %Y'),'') AS `approve_rto_date_give`,
                IFNULL(DATE_FORMAT(`tbl_doc_stat_rto`.`approve_rto_date_return`,'%M %d, %Y'),'') AS `approve_rto_date_return`,               
                `tbl_doc_stat_rto`.`approve_rto_date_reason`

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
        $docid       =$rdoc['docid'];
        $initiator   = $rdoc['initiator'];
        $initiatorid = $rdoc['userid'];
        $datesubmit  = ($rdoc['datesubmit'] != null) ? date('Y-m-d', strtotime($rdoc['datesubmit'])) : ''; 
        $offname     = $rdoc['officeName'];
        $offid       = $rdoc['officeid'];
        #$mantitle    = $rdoc['manualtitle'];
        $doctitle    = $rdoc['doctitle'];
        $doccat      = $rdoc['category'];
        $doccatid    = $rdoc['catid'];
        $doctypeid   = $rdoc['doctypeid'];
        $doctypename = $rdoc['doctypename'];
        $doccode     = $rdoc['doccode'];
        $docauthor   = $rdoc['author'];
        $docrevno    = $rdoc['noOfRev'];
        $detofreq    = $rdoc['det_of_req'];
        $justify     = $rdoc['justification'];
        $docstat     = $rdoc['stat'];

        $dcc_mem_name   = $rdoc['dcc_mem_name']; 
        $dcc_chair_name =  $rdoc['dcc_chair_name']; 

        $dcc_mem_date_give    = $rdoc['dcc_mem_date_give']; 
        $dcc_mem_date_return  = $rdoc['dcc_mem_date_return']; 
        $dcc_chair_give       = $rdoc['dcc_chair_give'];  
        $dcc_chair_return     = $rdoc['dcc_chair_return'];  
        $qmr_name             = $rdoc['qmr_name']; 
        $qmr_date_give        = $rdoc['qmr_date_give'];
        $qmr_date_return      = $rdoc['qmr_date_return'];  
        $approve_name         = $rdoc['approve_name'];  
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

        $rtocounter = 0;
        ?>
        <input type="hidden" id="loc" value="<?php print $loc; ?>" >
        <div style="width:70%; margin:0 auto; " >

        <div class="contentPanel" style="margin-top:3px; padding:20px; border:1px solid #ccc; background:#fff; ">
            <div style="color:#444; font-size:18px; " >
                <div style="float:left;" >DOCUMENT CREATION/REVISION REQUEST FORM (DCRRF)</div>
                <div style="float:right; " >
                    <a id="btn_back" onclick="btneditback(<?php print $docstatid; ?>)" class="btn btn-default btn-xs" ><span class="glyphicon glyphicon-menu-left" ></span>Back</a>
                    <?php 
                    if( ($approve_rto_date_return == null || $approve_rto_date_return == '') && $docstat != 'C' ){  ?>
                        <button type="button" id="btn_edit" class="btn btn-primary btn-xs" ><span class="glyphicon glyphicon-pencil" ></span> Edit</button>
                    <?php
                    }?>
                </div>
                <div style="clear:both;" ></div>
            </div>
            <form id="frm_edit_dcrrf" enctype="multipart/form-data" method="post"  >
                <input type="hidden" id="docstatid" name="docstatid" value="<?php print $docstatid; ?>" />
                <input type="hidden" id="docid" name="docid" value="<?php print $docid; ?>" />
                <input type="hidden" id="officeid" name="officeid" value="<?php print $offid; ?>" />
                <input type="hidden" id="initiatorid" name="initiatorid" value="<?php print $initiatorid; ?>" />
                <input type="hidden" name="docstatus" id="docstatus" value="<?php print $docstat; ?>" >

                <table style="border-collapse: collapse;" border="1" width="100%" >
                    <tr>
                        <td style="background-color:#e3e3e3; padding: 2px;" width="50%" ><strong>Initiator</strong></td>
                        <td style="background-color:#e3e3e3; padding: 2px;" width="30%"><strong>Date</strong></td>
                        <td style="background-color:#e3e3e3; padding: 2px;" width="20%"><strong>Office</strong></td>
                    </tr>
                    <tr>
                        <td><input type="text" name="initiator" id="initiator" style="width: 100%;" value="<?php print $initiator; ?>" disabled /></td>
                        <td><input type="date" name="datereq" id="datereq" style="width: 100%;" value="<?php print $datesubmit; ?>" disabled  /></td>
                        <td><?php print $offname; ?></td>
                    </tr>
                    <tr>
                        <td style="background-color:#e3e3e3; padding: 2px;" colspan="2" ><strong>1. DETAILS OF DOCUMENT TO BE PREPARED/REVISED/DELETED</strong></td>
                        <td style="background-color:#e3e3e3; padding: 2px;" >&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="padding: 5px;" colspan="2" id="tddoc" >                        
                        <table style="border-collapse: collapse;" border="1" width="100%">

                        <?php
                        if($docstat == 'N'){?>

                                <tr>
                                    <td style="background-color:#e3e3e3; padding: 2px;" width="20%" ><strong>Document Title</strong></td>
                                    <td><textarea style="width:100%;" name="doctitle"  id="doctitle" rows="1" disabled><?php print $doctitle; ?></textarea></td>
                                </tr>
                                <tr>
                                    <td style="background-color:#e3e3e3; padding: 2px;"><strong>Document Category</strong></td>
                                    <td>
                                        <select style="width:100%; padding:3px;" id="scltdoccat" name="scltdoccat" disabled >
                                            <?php
                                            $qdoccat = mysqli_query($db," 
                                                        SELECT 
                                                            `catid`,
                                                            `catname` 
                                                        FROM 
                                                            `tbl_category` 
                                                        ORDER BY `catname` ASC ");
                                            
                                            while($rdoccat = mysqli_fetch_array($qdoccat, MYSQLI_ASSOC)){
                                            ?>
                                                <option value="<?php print $rdoccat['catid']; ?>" doccatname="<?php print $rdoccat['catname']; ?>" <?php $rdoccat['catname'] == $doccat ? print 'selected' : ''; ?>  ><?php print $rdoccat['catname']; ?></option>
                                            <?php
                                            }?>
                                        </select>    
                                        <input type="hidden" name="doccat" id="doccat" value="<?php print $doccat; ?>" />            
                                    </td>
                                </tr>
                                <tr>
                                    <td style="background-color:#e3e3e3; padding: 2px;"><strong>Document Type</strong></td>
                                    <td>
                                        <select style="width:100%; padding:3px;"  id="scltdoctype" name="scltdoctype" disabled >
                                            <?php
                                            $qdoctype = mysqli_query($db," 
                                                        SELECT 
                                                            `doctypeid`,
                                                            `doctypename` 
                                                        FROM 
                                                            `tbl_doctype` 
                                                        ORDER BY `doctypename` ASC ");
                                            
                                            while($rdoctype = mysqli_fetch_array($qdoctype, MYSQLI_ASSOC)){
                                            ?>
                                                <option value="<?php print $rdoctype['doctypeid']; ?>" <?php $rdoctype['doctypeid'] == $doctypeid ? print 'selected' : ''; ?> ><?php print $rdoctype['doctypename']; ?></option>
                                            <?php
                                            }?>
                                        </select>  
                                        <input type="hidden" name="doc_type_id" id="doc_type_id" value="<?php print $doctypeid; ?>" />              
                                    </td>
                                </tr>
                                <tr>
                                    <td style="background-color:#e3e3e3; padding: 2px;"><strong>Document No</strong></td>
                                    <td><?php print $doccode; ?></td>
                                </tr>
                                <tr>
                                    <td style="background-color:#e3e3e3; padding: 2px;"><strong>Author(s)</strong></td>
                                    <td><textarea style="width:100%;" name="docauthors"  id="docauthors" rows="1" disabled ><?php print $docauthor; ?></textarea></td>
                                </tr> 

                        <?php
                        }else if($docstat == 'R' || $docstat == 'D'){?>


                                <tr>
                                    <td style="background-color:#e3e3e3; padding: 2px;" width="20%" ><strong>Document Title</strong></td>
                                    <td><?php print $doctitle; ?></td>
                                </tr>
                                <tr>
                                    <td style="background-color:#e3e3e3; padding: 2px;"><strong>Document Category</strong></td>
                                    <td><?php print $doccat; ?></td>
                                </tr>
                                <tr>
                                    <td style="background-color:#e3e3e3; padding: 2px;"><strong>Document Type</strong></td>
                                    <td><?php print $doctypename; ?></td>
                                </tr>                 
                                <tr>
                                    <td style="background-color:#e3e3e3; padding: 2px;"><strong>Document No</strong></td>
                                    <td><?php print $doccode; ?></td>
                                </tr>
                                <tr>
                                    <td style="background-color:#e3e3e3; padding: 2px;"><strong>Author(s)</strong></td>
                                    <td><textarea style="width:100%;" name="docauthors"  id="docauthors" rows="1" disabled ><?php print $docauthor; ?></textarea></td>
                                </tr> 
                                <tr>
                                    <td style="background-color:#e3e3e3; padding: 2px;"><strong>Revision No</strong></td>
                                    <td>
                                        <input type="text" id="revno" name="revno" id="revno" style="width:100%;" value="<?php print $docrevno; ?>" disabled />
                                        <input type="hidden"  id="scltdoccat" name="scltdoccat" value="<?php print $doccatid; ?>" />
                                    </td>
                                </tr> 
                        <?php
                        }

                        if($docstat != 'D' && $docstat != 'C'){
                                
                                $qfile = mysqli_query($db,"
                                            SELECT
                                                `filehistid`,
                                                IFNULL(`file_title`, `filename`) AS `file_title`,
                                                `status`
                                            FROM
                                                `tbl_document_filehisto`
                                            WHERE
                                                `docstatid` = '$docstatid'
                                                AND `status` IN ('P','A')
                                    ");
                                ?>

                                <tr>
                                    <td style="background-color:#e3e3e3; padding: 2px;" valign="top"><strong>File</strong></td>
                                    <td>
                                        
                                        <div>
                                            <?php
                                            if(mysqli_num_rows($qfile) == 0){?>
                                                <div>
                                                    <input type="file" id="attachment" name="attachment" style="width:100%;" disabled >
                                                </div>
                                            <?php
                                            }else{
                                                $rfile = mysqli_fetch_array($qfile, MYSQLI_ASSOC);
                                                $filehistid  = $rfile['filehistid'];
                                                $file_name   = $rfile['file_title'];
                                                $file_status = $rfile['status'];
                                                ?>
                                                <div id="div_file" >
                                                     <table style="border-collapse: collapse;" border="1" width="100%" >
                                                        <tr>
                                                            <td width="80%" style="padding: 3px;" ><a href="../edit/fileview.php?filehistid=<?php print $filehistid; ?>" target="_blank" ><?php print $file_name; ?></a></td>
                                                            <td>
                                                                <?php
                                                                if($file_status == 'P')
                                                                print '<div style="margin-left:3px; width:10px; height:13px; background-color:orange; float:left;" >&nbsp;</div> <div style="float:left;">&nbsp;Pending</div>';
                                                                else if($file_status == 'A')
                                                                print '<div style="margin-left:3px; width:10px; height:13px; background-color:green; float:left;" >&nbsp;</div> <div style="float:left;">&nbsp;Approve</div>';
                                                                ?>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2" align="right" ><button type="button" id="btn_replace_file" class="btn btn-primary btn-xs" disabled  >Replace</button></td>
                                                        </tr>
                                                     </table>
                                                </div>
                                                <div id="div_newfile" >
                                                     <table style="border-collapse: collapse;" border="1" width="100%" >
                                                        <tr>
                                                            <td width="100%" ><input type="file" id="attachment" name="attachment" style="width:100%;" ></td>
                                                        </tr>
                                                        <tr>
                                                            <td align="right" ><button type="button" id="btn_cancel_file" class="btn btn-default btn-xs" ><span class="glyphicon glyphicon-ban-circle" ></span> Cancel</button></td>
                                                        </tr>
                                                     </table>
                                                </div>
                                            <?php
                                            }


                                            $q_file_remarks = mysqli_query($db," SELECT `file_rem_id`, `fullname`, `remarks`, `created_by` FROM `tbl_doc_file_remarks` WHERE `docstatid` = '$docstatid' AND `status` = 'A' ");
                                            if(mysqli_num_rows($q_file_remarks) > 0){?>
                                                <div>
                                                    <table style="border-collapse: collapse;" border="1" width="100%" >
                                                        <tr>
                                                            <td width="35%" style="background: #e3e3e3;" >Name</td>
                                                            <td width="65%" style="background: #e3e3e3;" >Remarks</td>
                                                        </tr>                                                
                                                        <?php
                                                        while($r_file_remarks = mysqli_fetch_array($q_file_remarks, MYSQLI_ASSOC)){
                                                            $file_fullname = $r_file_remarks['fullname'];
                                                            $file_remarks  = $r_file_remarks['remarks'];
                                                            ?>

                                                            <tr>
                                                                <td><?php print $file_fullname; ?></td>
                                                                <td><?php print $file_remarks; ?></td>
                                                            </tr>

                                                        <?php    
                                                        }?>
                                                    </table>
                                                </div>
                                            <?php
                                            }?>

                                        </div>
                                    </td>
                                </tr>

                                <?php
                                $qform = mysqli_query($db,"
                                            SELECT
                                                `formid`,
                                                `title` AS `form_title`,
                                                `path` AS `form_path`,
                                                `status`
                                            FROM
                                                `tbl_forms`
                                            WHERE
                                                `docstatid` = '$docstatid'
                                                 AND `status` IN ('P','A')
                                            ORDER BY `formid` ASC
                                    ");
                                ?>

                                <tr>
                                    <td style="background-color:#e3e3e3; padding: 2px;" valign="top"><strong>Form(s)</strong></td>
                                    <td>
                                        
                                        <div>
                                            <?php
                                            if(mysqli_num_rows($qform) == 0){?>
                                            <div>
                                                <input type="file" id="attachform" name="attachform[]" multiple style="width:100%;" disabled >
                                            </div>
                                            <?php
                                            }else{?>
                                                <div id="div_form" >
                                                <table style="border-collapse: collapse;" border="1" width="100%" >

                                                <?php
                                                while($rform = mysqli_fetch_array($qform, MYSQLI_ASSOC)){
                                                    $formid      = $rform['formid'];
                                                    $form_title  = $rform['form_title'];
                                                    $form_status = $rform['status'];
                                                    ?>
                                                        <tr>
                                                            <td width="80%" style="padding: 3px;" ><a href="../edit/formview.php?formid=<?php print $formid; ?>" target="_blank" ><?php print $form_title; ?></a></td>
                                                            <td>
                                                                <?php
                                                                if($form_status == 'P')
                                                                print '<div style="margin-left:3px; width:10px; height:13px; background-color:orange; float:left;" >&nbsp;</div> <div style="float:left;">&nbsp;Pending</div>';
                                                                else if($form_status == 'A')
                                                                print '<div style="margin-left:3px; width:10px; height:13px; background-color:green; float:left;" >&nbsp;</div> <div style="float:left;">&nbsp;Approve</div>';
                                                                ?>
                                                            </td>                                                        
                                                        </tr>

                                                    <?php
                                                    }?>
                                                        <tr>
                                                            <td colspan="2" align="right" ><button type="button" id="btn_replace_form" class="btn btn-primary btn-xs" disabled >Replace</button></td>
                                                        </tr>
                                                     </table>
                                                    </div>                                                    
                                                    <div id="div_newform" >
                                                         <table style="border-collapse: collapse;" border="1" width="100%" >
                                                            <tr>
                                                                <td width="100%" ><input type="file" id="attachform" name="attachform[]" multiple style="width:100%;" ></td>
                                                            </tr>
                                                            <tr>
                                                                <td align="right" ><button type="button" id="btn_cancel_form" class="btn btn-default btn-xs" ><span class="glyphicon glyphicon-ban-circle" ></span> Cancel</button></td>
                                                            </tr>
                                                         </table>
                                                    </div>                                                
                                            <?php
                                            }

                                            $q_form_remarks = mysqli_query($db," SELECT `form_rem_id`, `fullname`, `remarks`, `created_by` FROM `tbl_doc_form_remarks` WHERE `docstatid` = '$docstatid' AND `status` = 'A' ");
                                            if(mysqli_num_rows($q_form_remarks) > 0){?>
                                                <div>
                                                    <table style="border-collapse: collapse;" border="1" width="100%" >
                                                        <tr>
                                                            <td width="35%" style="background: #e3e3e3;" >Name</td>
                                                            <td width="65%" style="background: #e3e3e3;" >Remarks</td>
                                                        </tr>                                                
                                                        <?php
                                                        while($r_form_remarks = mysqli_fetch_array($q_form_remarks, MYSQLI_ASSOC)){
                                                            $form_fullname = $r_form_remarks['fullname'];
                                                            $form_remarks  = $r_form_remarks['remarks'];
                                                            ?>

                                                            <tr>
                                                                <td><?php print $form_fullname; ?></td>
                                                                <td><?php print $form_remarks; ?></td>
                                                            </tr>

                                                        <?php    
                                                        }?>
                                                    </table>
                                                </div>
                                            <?php
                                            }?>

                                        </div>
                                    </td>
                                </tr>


                                <?php

                                //if($docstat == 'R'){

                                    $qhl = mysqli_query($db,"
                                                SELECT
                                                    `histlogid`,
                                                    `title` AS `hl_title`,
                                                    `path` AS `hl_path`,
                                                    `status`
                                                FROM
                                                    `tbl_histlog`
                                                WHERE
                                                    `docstatid` = '$docstatid'
                                                    AND `status` IN ('P','A')
                                        ");
                                    ?>

                                    <tr>
                                        <td style="background-color:#e3e3e3; padding: 2px;" valign="top"><strong>Revision</strong></td>
                                        <td>
                                            
                                            <div>
                                                <?php
                                                if(mysqli_num_rows($qhl) == 0){?>
                                                    <div>
                                                        <input type="file" id="attach_hl" name="attach_hl" disabled >
                                                    </div>
                                                <?php
                                                }else{
                                                    $rhl = mysqli_fetch_array($qhl, MYSQLI_ASSOC);
                                                    $hl_id     = $rhl['histlogid'];
                                                    $hl_title  = $rhl['hl_title'];
                                                    $hl_status = $rhl['status']; 
                                                    ?>

                                                    <div id="div_hl" >
                                                        <table style="border-collapse: collapse;" border="1" width="100%" >
                                                            <tr>
                                                                <td width="80%" style="padding: 3px;" ><a href="../edit/histlogview.php?histlogid=<?php print $hl_id; ?>" target="_blank" ><?php print $hl_title; ?></a></td>
                                                                <td>
                                                                    <?php
                                                                    if($hl_status == 'P')
                                                                    print '<div style="margin-left:3px; width:10px; height:13px; background-color:orange; float:left;" >&nbsp;</div> <div style="float:left;">&nbsp;Pending</div>';
                                                                    else if($hl_status == 'A')
                                                                    print '<div style="margin-left:3px; width:10px; height:13px; background-color:green; float:left;" >&nbsp;</div> <div style="float:left;">&nbsp;Approve</div>';
                                                                    ?>
                                                                </td>                                                              
                                                            </tr>
                                                            <tr>
                                                                <td colspan="2" align="right" ><button type="button" id="btn_replace_hl" class="btn btn-primary btn-xs" disabled >Replace</button></td>
                                                            </tr>                                                        
                                                        </table>
                                                    </div>
                                                    <div id="div_new_hl" >
                                                         <table style="border-collapse: collapse;" border="1" width="100%" >
                                                            <tr>
                                                                <td width="100%" ><input type="file" id="attach_hl" name="attach_hl" style="width:100%;" ></td> 
                                                            </tr>
                                                            <tr>  
                                                                <td align="right" ><button type="button" id="btn_cancel_hl" class="btn btn-default btn-xs" ><span class="glyphicon glyphicon-ban-circle" ></span> Cancel</button></td>
                                                            </tr>
                                                         </table>
                                                    </div>

                                                    <!-- <input type="hidden" name="hl_id" value="<?php print $hl_id; ?>" /> -->

                                                <?php
                                                }?>
                                            </div>
                                        </td>
                                    </tr>                                


                                <?php
                                //}
                        }
                        
                                if($docstat == 'N'){?>

                                    <tr id="tr_interface" <?php $doctypeid != '3' ? print 'style="display:none;"' : '';  ?> >
                                        <td style="background-color:#e3e3e3; padding: 2px;" valign="top" ><strong>Office Interface</strong></td>
                                        <td>
                                            <div>
                                                <table style="width: 100%; border-collapse: collapse;"  border="1" >
                                                    <tr>
                                                        <td width="85%" >
                                                            <select id="slctoff" name="slctoff" style="width:100%; padding: 3px;" disabled >
                                                                <option value="0" >--Select Office--</option>
                                                                <?php 
                                                                $offid = $_SESSION['officeid'];
                                                                $queryoffice = mysqli_query($db," SELECT `officeID`, `officeName` FROM `tbl_office` WHERE `officeID` <> '$offid' ORDER BY `officeName` ASC ");
                                                                while($rowoffice = mysqli_fetch_array($queryoffice, MYSQLI_ASSOC)){?>
                                                                    <option value="<?php print $rowoffice['officeID'] ?>" offname = "<?php print $rowoffice['officeName']; ?>" ><?php print $rowoffice['officeName'] ?></option>
                                                                <?php
                                                                }?>
                                                            </select>                                                        
                                                        </td>
                                                        <td align="right" ><button type="button" class="btn btn-primary btn-xs" id="btn_slctoff" disabled ><span class="glyphicon glyphicon-plus" ></span> Add</button></td>
                                                    </tr>
                                                </table>                                            
                                            </div>

                                            <div id="divofflist" style="margin-top:10px;" >
                                                <form id="formofflist" enctype="application/x-www-form-urlencoded" method="post" >
                                                <table style="width: 100%; border-collapse: collapse;"  border="1" >
                                                    <tbody id="tbodlist" >
                                                        <?php
                                                        $qofflist = mysqli_query($db," SELECT 
                                                            `tbl_docaudience`.`audid`,
                                                            `tbl_docaudience`.`officeid`,
                                                            `tbl_office`.`officeName` 
                                                        FROM `tbl_docaudience`
                                                        INNER JOIN `tbl_office` ON `tbl_docaudience`.`officeid`= `tbl_office`.`officeID`
                                                        WHERE `tbl_docaudience`.`docid`='$docid'
                                                        ");
                                                        while($rowofflist = mysqli_fetch_array($qofflist, MYSQLI_ASSOC)){?>
                                                            <tr class="trofflist<?php print $rowofflist['audid']; ?>" >
                                                                <td width="85%" ><input type="hidden" class="offlist" value="<?php print $rowofflist['officeid']; ?>" /><?php print $rowofflist['officeName']; ?></td>
                                                                <td align="center" ><button type="button" class="btn btn-danger btn-xs rmvoff" onclick="delofflist(<?php print $rowofflist['audid']; ?>)" disabled ><span class="glyphicon glyphicon-trash"  ></span></button></td>
                                                            </tr>
                                                        <?php    
                                                        }?>
                                                    </tbody>
                                                </table>
                                                </form>                                          
                                            </div>
                                        </td>
                                    </tr>

                                <?php
                                }

                                if(($docstat == 'R' || $docstat == 'D') && $doctypeid == '3'){?>

                                    <tr >
                                        <td style="background-color:#e3e3e3; padding: 2px;"><strong>Office Interface</strong></td>
                                        <td>
                                            <?php
                                                $qofflist = mysqli_query($db," 
                                                SELECT 
                                                    `tbl_docaudience`.`audid`,
                                                    `tbl_docaudience`.`officeid`,
                                                    `tbl_office`.`officeName` 
                                                FROM `tbl_docaudience`
                                                INNER JOIN `tbl_office` ON `tbl_docaudience`.`officeid`= `tbl_office`.`officeID`
                                                WHERE `tbl_docaudience`.`docid` = '$docid'
                                                ");
                                                if(mysqli_num_rows($qofflist) > 0){
                                                    while($rowofflist = mysqli_fetch_array($qofflist, MYSQLI_ASSOC)){
                                                      
                                                         print $rowofflist['officeName'].'<br />'; 

                                                    }
                                                }else{
                                                    print 'No office included';
                                                }

                                                ?>                                            
                                        </td>
                                    </tr>                                     

                                <?php
                                }

                                /*
                                $yescounter = 0;
                                $nocounter  = 0;
                                $qpiaq = mysqli_query($db," 
                                            SELECT 
                                                `tbl_pia_docstat`.`piadocid`,
                                                `tbl_pia_docstat`.`pia_yes_no`,
                                                `tbl_pia_docstat`.`sorting`,
                                                `tbl_pia_question`.`question_text`
                                            FROM 
                                                `tbl_pia_docstat` 
                                            INNER JOIN
                                                 `tbl_pia_question` ON `tbl_pia_question`.`pia_id` = `tbl_pia_docstat`.`pia_id`
                                            WHERE
                                                `tbl_pia_docstat`.`docstatid` = '$docstatid'
                                            ORDER BY 
                                                `tbl_pia_docstat`.`sorting` ASC 
                                        "); 

                                if(mysqli_num_rows($qpiaq) > 0){ */?>
                                    <!--
                                    <tr id="tr_pia_init_q" <?php #( ($docstat != 'R' && $docstat != 'N') && ($doccatid != '2' && $doccatid != '4') ) ? print 'style="display:none;"' : ''; ?> >
                                        <td colspan="2" style="padding: 5px;" >
                                            <table style="border-collapse: collapse;" border="1" width="100%" >
                                                <tr>
                                                    <td colspan="3" >
                                                        <strong>INITIAL SCREENING QUESTIONS</strong> <br />
                                                        <i>(Answering “Yes” to any of the screening questions below means the process will undergo PIA and must fill in Form 2 – Single Process/Project Privacy Impact Assessment. No need to attach Form 2 if all answers are “No.”)</i>
                                                    </td>
                                                </tr>
                                                <?php
                                                #while($rpiaq = mysqli_fetch_array($qpiaq, MYSQLI_ASSOC)){
                                                    #($rpiaq['pia_yes_no'] == 'Y') ? $yescounter++ : $nocounter++;
                                                    ?>                                            

                                                    <tr>
                                                        <td width="5%"><?php #print $rpiaq['sorting']; ?>.</td>
                                                        <td width="80%" ><?php #print $rpiaq['question_text']; ?></td>
                                                        <td width="15%" >
                                                            <label><input type="checkbox" name="chkbx_yes[]" class="chkbx_yes" value="<?php #print $rpiaq['piadocid']; ?>" id="yes_<?php #print $rpiaq['piadocid']; ?>" 
                                                                        <?php #$rpiaq['pia_yes_no'] == 'Y' ? print 'checked' : ''; ?> disabled />Yes</label> 
                                                            <label><input type="checkbox" name="chkbx_no[]" class="chkbx_no" value="<?php #print $rpiaq['piadocid']; ?>" id="no_<?php #print $rpiaq['piadocid']; ?>"
                                                                        <?php #$rpiaq['pia_yes_no'] == 'N' ? print 'checked' : ''; ?> disabled />No</label>
                                                    </tr>

                                                <?php
                                                #}?>

                                            </table>
                                        </td>
                                    </tr>-->

                                <?php
                                /*
                                }else{

                                    if(($docstat == 'R' || $docstat == 'N') && ($doccatid == '2' || $doccatid == '4')){ $nocounter = 8; */?>
                                            <!--
                                            <tr id="tr_pia_init_q" >
                                                <td colspan="2" style="padding: 5px;" >
                                                    <table style="border-collapse: collapse;" border="1" width="100%" >
                                                        <tr>
                                                            <td colspan="3" >
                                                                <strong>INITIAL SCREENING QUESTIONS</strong> <br />
                                                                <i>(Answering “Yes” to any of the screening questions below means the process will undergo PIA and must fill in Form 2 – Single Process/Project Privacy Impact Assessment. No need to attach Form 2 if all answers are “No.”)</i>
                                                            </td>
                                                        </tr>

                                                        <?php
                                                        /*
                                                        $qpiaq = mysqli_query($db," 
                                                                    SELECT 
                                                                        `pia_id`,
                                                                        `question_text`,
                                                                        `sorting` 
                                                                    FROM 
                                                                        `tbl_pia_question` 
                                                                    WHERE
                                                                        `status` = 'A'
                                                                    ORDER BY `sorting` ASC ");
                                                        
                                                        while($rpiaq = mysqli_fetch_array($qpiaq, MYSQLI_ASSOC)){
                                                        */?>                                            

                                                        <tr>
                                                            <td width="5%"><?php #print $rpiaq['sorting']; ?>.</td>
                                                            <td width="80%" ><?php #print $rpiaq['question_text']; ?></td>
                                                            <td width="15%" >
                                                                <label><input type="checkbox" name="chkbx_yes_new[]" class="chkbx_yes" value="<?php #print $rpiaq['pia_id']; ?>" id="yes_<?php #print $rpiaq['pia_id']; ?>" disabled />Yes</label> 
                                                                <label><input type="checkbox" name="chkbx_no_new[]" class="chkbx_no" value="<?php #print $rpiaq['pia_id']; ?>" id="no_<?php #print $rpiaq['pia_id']; ?>" checked disabled />No</label> 
                                                        </tr>

                                                        <?php
                                                        //}?>



                                                    </table>
                                                </td> 
                                            </tr>-->                                      

                                    <?php
                                /*
                                    }
                                    
                                }

                                
                                $qpiaform = mysqli_query($db," 
                                            SELECT 
                                                `piadocid`,
                                                `file_title`,
                                                `filename`,
                                                `status`
                                            FROM 
                                                `tbl_pia_file` 
                                            WHERE
                                                `status` = 'A'
                                                AND `docstatid` = '$docstatid'
                                            ORDER BY
                                                `piadocid` DESC
                                            LIMIT 1 ");       
                                    if(mysqli_num_rows($qpiaform) > 0){
                                        $rpiaform = mysqli_fetch_array($qpiaform, MYSQLI_ASSOC);
                                        $piadocid  = $rpiaform['piadocid'];
                                        $pia_form_name   = $rpiaform['file_title'];
                                        $pia_status      = $rpiaform['status'];
                                    */
                                        ?>
                                        <!--
                                        <tr id="tr_pia_form" <?php #( $nocounter == 8 ) ? print 'style="display:none;"' : ''; ?> >
                                            <td style="background-color:#e3e3e3; padding: 2px;" valign="top" ><strong>Attach PIA Form</strong>&nbsp;&nbsp;<button type="button" id="btn_dl_piaform" class="btn btn-success btn-xs" title="Download PIA Form" ><span class="glyphicon glyphicon-arrow-down" ></span></button></td>
                                            <td>
                                                <div id="div_pia" >
                                                     <table style="border-collapse: collapse;" border="1" width="100%" >
                                                        <tr>
                                                            <td width="100%" style="padding: 3px;" ><a href="viewpia.php?piadocid=<?php #print $piadocid; ?>" target="_blank" ><?php #print $pia_form_name; ?></a></td>
                                                        </tr>
                                                        <tr>
                                                            <td align="right" ><button type="button" id="btn_rep_piaform" class="btn btn-primary btn-xs" disabled  >Replace</button></td>
                                                        </tr>
                                                     </table>
                                                </div>

                                                <div id="div_new_pia" >
                                                     <table style="border-collapse: collapse;" border="1" width="100%" >
                                                        <tr><td width="100%" ><input type="file" id="attachpiaform" name="attachpiaform" style="width:100%;" disabled ></td></tr>
                                                        <tr>
                                                            <td align="right" ><button type="button" id="btn_cancel_piaform" class="btn btn-default btn-xs" ><span class="glyphicon glyphicon-ban-circle" ></span> Cancel</button></td>
                                                        </tr>
                                                     </table>
                                                </div>
                                            </td>
                                        </tr>-->
                                    <?php
                                    #}else{?>
                                        <!--
                                        <tr id="tr_pia_form" <?php #( ($docstat == 'R' || $docstat == 'N') && ($doccatid == '2' || $doccatid == '4') && $yescounter > 0 ) ? '' : print 'style="display:none;"'; ?> >
                                            <td style="background-color:#e3e3e3; padding: 2px;" valign="top" ><strong>Attach PIA Form</strong>&nbsp;&nbsp;<button type="button" id="btn_dl_piaform" class="btn btn-success btn-xs" title="Download PIA Form" ><span class="glyphicon glyphicon-arrow-down" ></span></button></td>
                                            <td><input type="file" id="attachpiaform" name="attachpiaform" disabled  ></td>
                                        </tr>-->
                                    <?php
                                    #}?>


  

                        </table>
                        </td>
                        <td valign="top" style="padding: 5px;" >
                            <?php
                            if($docstat == 'N')
                                print '<label><input value="N" type="checkbox" checked disabled /> New</label>';
                            else if($docstat == 'R')
                                print '<label><input value="R" type="checkbox" checked disabled /> Revision</label>';
                            else if($docstat == 'D')
                                print '<label><input value="D" type="checkbox" checked disabled /> Deletion</label>';
                            else if($docstat == 'C')
                                print '<label><input value="C" type="checkbox" checked disabled /> Cancelled (This was cancelled by DCC)</label>';                            
                            ?>  
                            <input type="hidden" id="yes_piacount" value="<?php print $yescounter; ?>">
                            <input type="hidden" id="no_piacount" value="<?php print $nocounter; ?>">                            
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color:#e3e3e3; padding: 2px;" colspan="3" ><strong>2. DETAILS OF REQUEST (CREATION/REVISION/DELETION)</strong></td>
                    </tr>
                    <tr>
                        <td style="padding:5px;" colspan="3" ><textarea id="detreq" name="detreq" style="width: 100%;" rows="3" disabled ><?php print $detofreq; ?></textarea></td>
                    </tr>
                    <tr>
                        <td style="background-color:#e3e3e3; padding: 2px;" colspan="3" ><strong>3. JUSTIFICATION</strong></td>
                    </tr>
                    <tr>
                        <td style="padding:5px;" colspan="3" ><textarea id="justify" name="justify" style="width: 100%;" rows="3" disabled ><?php print $justify; ?></textarea></td>
                    </tr>
                </table>

           </form>


            <div style="margin-top:20px;" >
                <a id="btn_back" role="button" onclick="btneditback(<?php print $docstatid; ?>)" class="btn btn-default btn-xs" ><span class="glyphicon glyphicon-menu-left" ></span>Back</a>&nbsp;&nbsp;
                <button type="button" id="btn_saveedit" class="btn btn-primary btn-xs" ><span class="glyphicon glyphicon-floppy-disk" ></span> Save</button>&nbsp;&nbsp;
                <button type="button" id="btn_cancel" onclick="btn_delete(<?php print $docstatid; ?>)" class="btn btn-danger btn-xs" ><span class="glyphicon glyphicon-trash" ></span> Delete</button>

                <?php 
                if($_SESSION['dcc_role_id'] == '1'){?>
                    &nbsp;&nbsp;<button type="button" id="btn_cancel_w_notif" onclick="btn_delete_w_notif(<?php print $docstatid; ?>)" class="btn btn-danger btn-xs" ><span class="glyphicon glyphicon-trash" ></span> Delete with noficication</button>
                <?php
                }?>
            </div> 

           <div style="margin: 30px 0px 10px 0px; font-size:15px; " ><strong>TO BE FILLED BY DCC</strong></div>
           
           <div style="background-color: #f5f2f2;" >
                <table style="border-collapse: collapse;" border="1" width="100%" >
                    <tr>
                        <td style="background-color:#e3e3e3; padding: 2px;" ><strong>4. REVIEW</strong></td>
                    </tr>
                    <tr>
                        <td style="padding:5px;" >
                            
                            <div style="padding-left: 30px;" >
                                <div style="float:left; margin-top: 8px; border: 1px solid; width: 20px;" >&nbsp;</div>
                                <div style="float:left; margin-top: 8px; margin-left: 8px;" ><strong>Reviwed by:</strong></div>
                                <div style="clear:both;" ></div>
                            </div>
                            
                            <div style="padding-left: 20px;" >
                                <div style="float:left; margin: 8px 0px 0px 8px; width:250px;" >
                                    <div style="border-bottom: 1px solid;" ><?php print $dcc_mem_name; ?></div>
                                    <div>DCC Member</div>
                                </div>
                                <div style="float:left; margin: 8px 0px 0px 20px;" >
                                    <div style="border-bottom: 1px solid;" ><strong><?php print $dcc_chair_name; ?></strong></div>
                                    <div>Document Controller/ DCC Chairman</div>
                                </div>
                                <div style="clear:both;" ></div>

                                <div style="float:left; margin: 8px 0px 0px 8px; width:250px;" >
                                    <div>Date Given: <u><?php print $dcc_mem_date_give; ?></u></div>
                                </div>
                                <div style="float:left; margin: 8px 0px 0px 20px;" >
                                    <div>Date Given: <u><?php print $dcc_chair_give; ?></u></div>
                                </div>
                                <div style="clear:both;" ></div>

                                <div style="float:left; margin: 8px 0px 0px 8px; width:250px;" >
                                    <div>Date returned: <u><?php print $dcc_mem_date_return; ?></u></div>
                                </div>
                                <div style="float:left; margin: 8px 0px 0px 20px;" >
                                    <div>Date returned: <u><?php print $dcc_chair_return; ?></u></div>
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
                                    <div style="float:left; margin: 3px 0px 0px 8px; width: 430px; border-bottom: 1px solid;" ><?php print $dcc_mem_rto_reason; ?></div>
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
                                    <div style="float:left; margin: 3px 0px 0px 8px; width: 430px; border-bottom: 1px solid;" ><?php print $dcc_chair_rto_reason; ?></div>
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
                                    <div style="float:left; margin: 3px 0px 0px 8px; width: 430px; border-bottom: 1px solid;" ><?php print $qmr_rto_reason; ?></div>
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
                                    <div style="float:left; margin: 3px 0px 0px 8px; width: 430px; border-bottom: 1px solid;" ><?php print $approve_rto_date_reason; ?></div>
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
                                <div style="float:left; margin-top: 8px; border: 1px solid; width: 20px;" >&nbsp;</div>
                                <div style="float:left; margin-top: 8px; margin-left: 8px;" ><strong>Request ready for approval of QMR</strong></div>
                                <div style="clear:both;" ></div>

                                <div style="margin-top: 15px; margin-left: 36px; " ><strong><u><?php print $qmr_name; ?></u></strong></div>
                                <div style="margin-top: 2px; margin-left: 36px; ">Quality Management Representative</div>  

                                <div style="float:left; margin: 8px 0px 0px 36px; width:250px; " >
                                    <div>Date Given: <u><?php print $qmr_date_give; ?></u></div>
                                </div>
                                <div style="float:left; margin: 8px 0px 10px 10px; width:250px;" >
                                    <div>Date Returned to DCC: <u><?php print $qmr_date_return; ?></u></div>
                                </div>
                                <div style="clear:both;" ></div>
                            </div>

                        </td>
                    </tr>
                    
                    <tr>
                        <td style="background-color:#e3e3e3; padding: 2px;"  ><strong>5. APPROVAL</strong></td>
                    </tr>
                    <tr>
                        <td style="padding: 5px;" >
                                            
                            <div style="padding:0px 0px 2px 20px;" >
                                <div style="margin-top: 25px; width: 400px; border-bottom:1px solid; " ><strong><?php print $approve_name; ?></strong></div>
                                <div style="margin-top: 2px; width: 400px; " ><i>Medical Center Chief II/Division Head/ Authorized Representative</i></div>
                                
                                <div style="float:left; margin: 8px 0px 0px 0px; width:250px;" >
                                    <div><i>Date Given:</i> <u><?php print $approve_date_give; ?></u></div>
                                </div>
                                <div style="float:left; margin: 8px 0px 0px 0px;" >
                                    <div><i>Date Returned:</i> <u><?php print $approve_date_return; ?></u></div>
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
                        <td style="background-color:#e3e3e3; padding: 2px;"  ><strong> 6. ACTION BY THE DOCUMENTS/RECORDS COORDINATOR</strong></td>
                    </tr>
                    <tr>
                        <td style="padding: 5px;" >
                            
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

                        </td>
                    </tr>


                </table>               
           </div>
            



            <div style="margin-top:20px;" ><a id="btn_back" onclick="btneditback(<?php print $docstatid; ?>)" class="btn btn-default btn-xs" ><span class="glyphicon glyphicon-menu-left" ></span>Back</a></div> 

        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div> 

    <?php include '../loadingspinner.php'; ?>
     
</body>
</html>
