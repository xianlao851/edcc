<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

include '../connect.php';

    $officeid = $_SESSION['officeid'];

    $q_ua_doclist = mysqli_query($db," 
                SELECT 
                    `tbl_doc_stat`.`docstatid`, 
                    `tbl_doc_stat`.`docno`, 
                    `tbl_doc_stat`.`doccode`, 
                    `tbl_doc_stat`.`doctitle`,
                    DATE_FORMAT(`tbl_doc_stat`.`datesubmit`,'%b-%d-%Y') AS `datesubmit`,
                    `tbl_doc_stat`.`stat`,
                    CONCAT(`tbl_dccmembers`.`fname`,' ',`tbl_dccmembers`.`mname`,' ',`tbl_dccmembers`.`lname`) AS `dcc_name`, 
                    DATE_FORMAT(`tbl_doc_stat_rto`.`dcc_mem_rto_date_give`,'%b-%d-%Y') AS `dcc_date_given`,
                    DATE_FORMAT(`tbl_doc_stat_rto`.`dcc_mem_rto_last_date`,'%b-%d-%Y') AS `dcc_last_date`, 
                    DATEDIFF(`tbl_doc_stat_rto`.`dcc_mem_rto_last_date`,NOW()) AS `tat`,
                    `tbl_doc_stat`.`userdate`
                FROM 
                    `tbl_doc_stat` 
                INNER JOIN
                    `tbl_office` ON `tbl_office`.`officeID` = `tbl_doc_stat`.`officeid`
                INNER JOIN
                    `tbl_doc_stat_rto` ON `tbl_doc_stat`.`docstatid` = `tbl_doc_stat_rto`.`docstatid` 
                LEFT JOIN
                    `tbl_dccmembers` ON `tbl_dccmembers`.`dccmemid` = `tbl_doc_stat`.`dccmemid`
                WHERE  
                    DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') >= '2023'
                    AND `tbl_doc_stat`.`officeid` = '$officeid'
                    AND `tbl_doc_stat`.`status` = 'A' 
                    AND `tbl_doc_stat_rto`.`dcc_mem_rto_date_give` IS NOT NULL
                    AND `tbl_doc_stat_rto`.`dcc_mem_rto_date_return` IS NULL    

                UNION

                SELECT 
                    `tbl_doc_stat`.`docstatid`, 
                    `tbl_doc_stat`.`docno`, 
                    `tbl_doc_stat`.`doccode`, 
                    `tbl_doc_stat`.`doctitle`,
                    DATE_FORMAT(`tbl_doc_stat`.`datesubmit`,'%b-%d-%Y'),
                    `tbl_doc_stat`.`stat`,
                    CONCAT(`tbl_dccmembers`.`fname`,' ',`tbl_dccmembers`.`mname`,' ',`tbl_dccmembers`.`lname`),
                    DATE_FORMAT(`tbl_doc_stat_rto`.`dcc_chair_rto_date_give`,'%b-%d-%Y'),
                    DATE_FORMAT(`tbl_doc_stat_rto`.`dcc_chair_rto_last_date`,'%b-%d-%Y'), 
                    DATEDIFF(`tbl_doc_stat_rto`.`dcc_chair_rto_last_date`,NOW()),
                    `tbl_doc_stat`.`userdate`
                FROM 
                    `tbl_doc_stat` 
                INNER JOIN
                    `tbl_office` ON `tbl_office`.`officeID` = `tbl_doc_stat`.`officeid`
                INNER JOIN
                    `tbl_doc_stat_rto` ON `tbl_doc_stat`.`docstatid` = `tbl_doc_stat_rto`.`docstatid`    
                LEFT JOIN
                    `tbl_dccmembers` ON `tbl_dccmembers`.`dccmemid` = `tbl_doc_stat`.`dcc_chair_id`                                                                                  
                WHERE  
                    DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') >= '2023'
                    AND `tbl_doc_stat`.`officeid` = '$officeid'
                    AND `tbl_doc_stat`.`status` = 'A' 
                    AND `tbl_doc_stat_rto`.`dcc_chair_rto_date_give` IS NOT NULL
                    AND `tbl_doc_stat_rto`.`dcc_chair_rto_date_return` IS NULL

                ORDER BY `userdate` DESC
            ");  


    if(mysqli_num_rows($q_ua_doclist) >= 71)
    header("Location: index.php ");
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

<!-- SELECTPICKER -->
<link rel="stylesheet" href="../bootstrap/dist/css/bootstrap-select.css">
<link rel="stylesheet" href="../css/spinner.css">
<script src="../bootstrap/dist/js/bootstrap-select.js"></script>
<script type="text/javascript" src="../js/dcrrf.js"></script>  

<script type="text/javascript" >
$(document).ready(function(){

    
    $('tr#tr_pia_form').hide();
    

});
</script>    

</head>

    
<body style="margin:0; padding:0; font-family:Arial; font-size:12px; background:#F5F5F5; " >
    
    <div class="mainPanel" style="width:100%;" >
        <?php 
        include '../header3.php'; 
        

        $userid = $_SESSION['userid'];
        
        $quser = mysqli_query($db," 

            SELECT 
                `fname`,
                `mname`,
                `lname`,
                `tbl_user`.`officeid`,
                `officeName`
            FROM 
                `tbl_user`
            INNER JOIN
                `tbl_office` ON `tbl_office`.`officeID` = `tbl_user`.`officeid`
            WHERE
                `userid` = '$userid'
        ");
        $ruser = mysqli_fetch_array($quser, MYSQLI_ASSOC);
        $fullname = $ruser['fname'].' '.$ruser['mname'].' '.$ruser['lname'];
        $officename = $ruser['officeName'];

        ?>
        <div style="width:70%; margin:0 auto; " >
        <div class="contentPanel" style="margin-top:3px; padding:20px; border:1px solid #ccc; background:#fff; ">
            <div style="color:#444; font-size:18px; " >
                <div style="float:left;" >DOCUMENT CREATION/REVISION REQUEST FORM (DCRRF)</div>
                <div style="float:left; margin-left:3px; " >
                    <div style="float:left; margin-left:5px; " id="loadhere" ></div>
                </div>
                <div style="clear:both;" ></div>
            </div>
            <form enctype="multipart/form-data" method="post" id="frm_dcrrf" >
                <input type="hidden" id="officeid" name="officeid" value="<?php print $ruser['officeid']; ?>" />
                <table style="border-collapse: collapse;" border="1" width="100%" >
                    <tr>
                        <td style="background-color:#e3e3e3; padding: 2px;" width="50%" ><strong>Initiator</strong></td>
                        <td style="background-color:#e3e3e3; padding: 2px;" width="30%"><strong>Date</strong></td>
                        <td style="background-color:#e3e3e3; padding: 2px;" width="20%"><strong>Office</strong></td>
                    </tr>
                    <tr>
                        <td><input type="text" name="initiator" id="initiator" style="width: 100%;" value="<?php print $fullname; ?>"  /></td>
                        <td><input type="date" name="datereq" id="datereq" style="width: 100%;" value="<?php print date('Y-m-d'); ?>"  /></td>
                        <td><?php print $officename; ?></td>
                    </tr>
                    <tr>
                        <td style="background-color:#e3e3e3; padding: 2px;" colspan="2" ><strong>1. DETAILS OF DOCUMENT TO BE PREPARED/REVISED/DELETED</strong></td>
                        <td style="background-color:#e3e3e3; padding: 2px;" >&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="padding: 5px;" colspan="2" id="tddoc" >
                            <table style="border-collapse: collapse;" border="1" width="100%">
                                <tr>
                                    <td style="background-color:#e3e3e3; padding: 2px;"  width="20%"><strong>Document Title</strong></td>
                                    <td><textarea style="width:100%;" name="doctitle"  id="doctitle" rows="1"></textarea></td>
                                </tr>
                                <tr>
                                    <td style="background-color:#e3e3e3; padding: 2px;"><strong>Document Category</strong></td>
                                    <td>
                                        <select style="width: 100%; padding:3px;" id="scltdoccat" name="scltdoccat" data-live-search="true" >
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
                                                <option value="<?php print $rdoccat['catid']; ?>" doccatname="<?php print $rdoccat['catname']; ?>"  ><?php print $rdoccat['catname']; ?></option>
                                            <?php
                                            }?>
                                        </select>    
                                        <input type="hidden" name="doccat" id="doccat" />            
                                    </td>
                                </tr>
                                <tr>
                                    <td style="background-color:#e3e3e3; padding: 2px;"><strong>Document Type</strong></td>
                                    <td>
                                        <select style="width: 100%; padding:3px;" id="scltdoctype" name="scltdoctype" >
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
                                                <option value="<?php print $rdoctype['doctypeid']; ?>" <?php $rdoctype['doctypeid'] == '4' ? print 'selected' : ''; ?> ><?php print $rdoctype['doctypename']; ?></option>
                                            <?php
                                            }?>
                                        </select>  
                                        <input type="hidden" name="doctypeid" id="doctypeid" value="4" />              
                                    </td>
                                </tr>

                                <tr id="tr_docno" >
                                    <td style="background-color:#e3e3e3; padding: 2px;"><strong>Document No</strong></td>
                                    <td><input type="text" style="width:100%;" name="doccode" id="doccode" /></td>
                                </tr>
                                <tr>
                                    <td style="background-color:#e3e3e3; padding: 2px;"><strong>Author(s)</strong></td>
                                    <td><textarea style="width:100%;" name="docauthors"  id="docauthors" rows="1"></textarea></td>
                                </tr>
                                <tr>
                                    <td style="background-color:#e3e3e3; padding: 2px;" valign="top"><strong>File</strong></td>
                                    <td>
                                        <input type="file" id="attachment" name="attachment" style="width:100%;" >
                                    </td>
                                </tr> 
                                <tr>
                                    <td style="background-color:#e3e3e3; padding: 2px;" valign="top" ><strong>Form(s)</strong></td>
                                    <td>
                                        <input type="file" name="attachform[]" multiple style="width:100%;" >
                                    </td>
                                </tr> 
                                <tr>
                                    <td style="background-color:#e3e3e3; padding: 2px;" valign="top" ><strong>Revision History Log</strong></td>
                                    <td>
                                        <input type="file" id="attach_hl" name="attach_hl" style="width:100%;" >
                                    </td>
                                </tr>                                 

                                <tr id="tr_interface" style="display: none;" >
                                    <td style="background-color:#e3e3e3; padding: 2px;" valign="top" ><strong>Office to Interface</strong></td>
                                    <td>
                                        <div>
                                            <table style="width: 100%; border-collapse: collapse;"  border="1" >
                                                <tr>
                                                    <td width="85%" >
                                                        <select id="slctoff" name="slctoff" style="width:100%; padding: 3px;"  >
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
                                                    <td align="right" ><button type="button" class="btn btn-primary btn-xs" id="btn_slctoff" ><span class="glyphicon glyphicon-plus" ></span> Add</button></td>
                                                </tr>
                                            </table>                                            
                                        </div>
                                        <div id="divofflist" style="margin-top:10px;" >
                                            <table border="1" width="100%" style="border-collapse: collapse;" cellpadding="0" cellspacing="0" >
                                                <tbody id="tbodlist" >
                                                </tbody>
                                            </table>                                            
                                        </div>
                                    </td>
                                </tr>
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
                                                    <label><input type="checkbox" name="chkbx_yes[]" class="chkbx_yes" value="<?php #print $rpiaq['pia_id']; ?>" id="yes_<?php #print $rpiaq['pia_id']; ?>" /> Yes</label> 
                                                    <label><input type="checkbox" name="chkbx_no[]" class="chkbx_no" value="<?php #print $rpiaq['pia_id']; ?>" id="no_<?php #print $rpiaq['pia_id']; ?>" checked /> No</label>
                                                    <input type="hidden" name="piasort[]" value="<?php #print $rpiaq['sorting']; ?>" /> 
                                            </tr>

                                            <?php
                                            #}?>

                                   

                                        </table>
                                    </td> 
                                </tr>-->
                                
                                <tr id="tr_pia_form" >
                                    <td style="background-color:#e3e3e3; padding: 2px;" valign="top" ><strong>Attach PIA Form</strong>&nbsp;&nbsp;<button type="button" id="btn_dl_piaform" class="btn btn-success btn-xs" title="Download PIA Form" ><span class="glyphicon glyphicon-arrow-down" ></span></button></td>
                                    <td>
                                        <input type="file" id="attachpiaform" name="attachpiaform" style="width:100%;" >
                                    </td>
                                </tr>

                            </table>
                        </td>
                        <td valign="top" style="padding: 5px;" >
                            <label><input class="chkstat" value="N" type="checkbox" checked /> New</label> <br />
                            <label><input class="chkstat" value="R" type="checkbox" /> Revision</label><br />
                            <label><input class="chkstat" value="D" type="checkbox" /> Deletion</label>

                            <?php 

                            //$string = str_replace(' ', '_', 'Hello World!\t123 - Test@#');
                            //print preg_replace('/[^A-Za-z0-9\-]/', '', $string); 
                            //print preg_replace('/[^A-Za-z0-9\-_]/', '', $string);
                            ?>
                            <input type="hidden" name="docstatus" id="docstatus" value="N" >
                            <input type="hidden" id="yes_piacount" value="0">
                            <input type="hidden" id="no_piacount" value="8">
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color:#e3e3e3; padding: 2px;" colspan="3" ><strong>2. DETAILS OF REQUEST (CREATION/REVISION/DELETION)</strong></td>
                    </tr>
                    <tr>
                        <td style="padding:5px;" colspan="3" ><textarea id="detreq" name="detreq" style="width: 100%;" rows="3" ></textarea></td>
                    </tr>
                    <tr>
                        <td style="background-color:#e3e3e3; padding: 2px;" colspan="3" ><strong>3.  JUSTIFICATION</strong></td>
                    </tr>
                    <tr>
                        <td style="padding:5px;" colspan="3" ><textarea id="justify" name="justify" style="width: 100%;" rows="3" ></textarea></td>
                    </tr>
                </table>

            
           </form>
            
            <div style="margin-top:20px;" >
                <a id="btn_back" href="index.php" class="btn btn-default btn-sm" ><span class="glyphicon glyphicon-menu-left" ></span>Back</a>&nbsp;&nbsp;<button type="button" id="btn_save" class="btn btn-primary btn-sm" ><span class="glyphicon glyphicon-floppy-disk" ></span> Save</button>
            </div> 
        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div> 
     
    <?php include '../loadingspinner.php'; ?>
</body>
</html>
