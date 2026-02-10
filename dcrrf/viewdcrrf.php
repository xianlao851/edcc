<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>e-DCC</title>
<link rel="icon" href="../icons/mmmh.png">
    
<link rel="stylesheet"  href="../css/navigation_header.css" />    
<script type="text/javascript" src="../js/jquery-1.11.3.min.js"></script>
<script type="text/javascript"  src="../bootstrap/js/bootstrap.js"></script>
<link rel="stylesheet"  href="../bootstrap/css/bootstrap.css" />    
<link rel="stylesheet"  href="../css/pagination.css" />   
<link rel="stylesheet"  href="../css/list_table.css" /> 
<link rel="stylesheet"  href="../css/lower_nav.css" />  
<link rel="stylesheet"  href="../font-awesome/css/font-awesome.min.css" />    

    
<script type="text/javascript" >
$(document).ready(function(){
    
});

function btnedit(docstatid){

    var loc = $('input#loc').val();
    
    if(isWhitespaceOrEmpty(loc))
    window.open('edit_dcrrf.php?docstatid='+docstatid+'&loc='+encodeURIComponent(window.location.href), '_self');
    else
    window.open('edit_dcrrf.php?docstatid='+docstatid+'&loc='+encodeURIComponent(loc), '_self');

}

function btnback(){
    
    var loc = $('#loc').val();

    if(isWhitespaceOrEmpty(loc)){
        window.open('index.php', '_self');
    }else{  
        window.open(decodeURIComponent(loc), '_self');
    }
}

function isWhitespaceOrEmpty(text) {
   return !/[^\s]/.test(text);
}  
</script>    
</head>

<style>
    .disabled-link {
        pointer-events: none; /* Disables click events */
        cursor: default;     /* Changes the cursor to indicate it's not clickable */
        color: gray;         /* Optional: styles the link to look disabled */
        text-decoration: none; /* Optional: removes the underline */
        background-color: #ccc;
        border: none;
    }
</style>

<body style="margin:0; padding:0; font-family:Arial; font-size:12px; background:#F5F5F5; " >
    <?php 
    include '../connect.php';
    extract($_GET); 


    $qdocstat = mysqli_query($db," 

            SELECT 
                `tbl_doc_stat`.`doctypeid`,
                `tbl_doc_stat`.`stat`,
                `tbl_doc_stat`.`catid`,
                DATE_FORMAT(`tbl_doc_stat`.`datesubmit`,'%Y') AS `year_datesubmit`,
                `tbl_doc_stat`.`dcc_chair_return`,
                `tbl_document_filehisto`.`filehistid`
            FROM 
                `tbl_doc_stat`
            LEFT JOIN 
                `tbl_document_filehisto` ON tbl_document_filehisto.`docstatid` = `tbl_doc_stat`.`docstatid`
            WHERE
                `tbl_doc_stat`.`docstatid` = '$docstatid'

    ");

    $rdocstat = mysqli_fetch_array($qdocstat, MYSQLI_ASSOC); 
    $catid  = $rdocstat['catid'];
    $dcstat     = $rdocstat['stat'];
    $dccretdate = $rdocstat['dcc_chair_return'];
    $filehistid = $rdocstat['filehistid'];
    $year_datesub = $rdocstat['year_datesubmit'];
    ?>
    
    <div class="mainPanel" style="width:100%;" >
        <?php include '../header3.php'; ?>
        <div style="width:70%; margin:0 auto;  " >
            <div class="contentPanel" style="margin-top:3px; padding:10px; border:1px solid #ccc; background:#fff; ">

            <?php
            $count_err = 0;
            $q_ua_mem = mysqli_query($db," 
                        SELECT 
                            `tbl_doc_stat`.`docstatid`, 
                            `tbl_doc_stat`.`docno`, 
                            `tbl_doc_stat`.`doccode`, 
                            `tbl_doc_stat`.`doctitle`,
                            DATE_FORMAT(`tbl_doc_stat`.`datesubmit`,'%b-%d-%Y') AS `datesubmit`,
                            `tbl_doc_stat`.`stat`,
                            CONCAT(`tbl_dccmembers`.`fname`,' ',`tbl_dccmembers`.`mname`,' ',`tbl_dccmembers`.`lname`) AS `dcc_member_name`, 
                            DATE_FORMAT(`tbl_doc_stat_rto`.`dcc_mem_rto_date_give`,'%b-%d-%Y') AS `dcc_mem_date_given`,
                            DATE_FORMAT(`tbl_doc_stat_rto`.`dcc_mem_rto_last_date`,'%b-%d-%Y') AS `dcc_mem_last_date`, 
                            DATEDIFF(`tbl_doc_stat_rto`.`dcc_mem_rto_last_date`,NOW()) AS `mem_tat`,
                            `tbl_doc_stat_rto`.`dcc_mem_rto_reason`
                        FROM 
                            `tbl_doc_stat` 
                        INNER JOIN
                            `tbl_office` ON `tbl_office`.`officeID` = `tbl_doc_stat`.`officeid`
                        INNER JOIN
                            `tbl_doc_stat_rto` ON `tbl_doc_stat`.`docstatid` = `tbl_doc_stat_rto`.`docstatid` 
                        LEFT JOIN
                            `tbl_dccmembers` ON `tbl_dccmembers`.`dccmemid` = `tbl_doc_stat`.`dccmemid`
                        WHERE  
                            `tbl_doc_stat`.`docstatid` = '$docstatid'
                            AND `tbl_doc_stat`.`status` = 'A' 
                            AND `tbl_doc_stat_rto`.`dcc_mem_rto_date_give` IS NOT NULL
                            AND `tbl_doc_stat_rto`.`dcc_mem_rto_date_return` IS NULL                                            
                        
                    "); 

                $q_ua_chair = mysqli_query($db," 
                                SELECT 
                                    `tbl_doc_stat`.`docstatid`, 
                                    `tbl_doc_stat`.`docno`, 
                                    `tbl_doc_stat`.`doccode`, 
                                    `tbl_doc_stat`.`doctitle`,
                                    DATE_FORMAT(`tbl_doc_stat`.`datesubmit`,'%b-%d-%Y') AS `datesubmit`,
                                    `tbl_doc_stat`.`stat`,
                                    CONCAT(`tbl_dccmembers`.`fname`,' ',`tbl_dccmembers`.`mname`,' ',`tbl_dccmembers`.`lname`) AS `dcc_chair_name`, 
                                    DATE_FORMAT(`tbl_doc_stat_rto`.`dcc_chair_rto_date_give`,'%b-%d-%Y') AS `dcc_chair_date_given`,
                                    DATE_FORMAT(`tbl_doc_stat_rto`.`dcc_chair_rto_last_date`,'%b-%d-%Y') AS `dcc_chair_last_date`, 
                                    DATEDIFF(`tbl_doc_stat_rto`.`dcc_chair_rto_last_date`,NOW()) AS `chair_tat`,
                                    `tbl_doc_stat_rto`.`dcc_chair_rto_reason`
                                FROM 
                                    `tbl_doc_stat` 
                                INNER JOIN
                                    `tbl_office` ON `tbl_office`.`officeID` = `tbl_doc_stat`.`officeid`
                                INNER JOIN
                                    `tbl_doc_stat_rto` ON `tbl_doc_stat`.`docstatid` = `tbl_doc_stat_rto`.`docstatid`    
                                LEFT JOIN
                                    `tbl_dccmembers` ON `tbl_dccmembers`.`dccmemid` = `tbl_doc_stat`.`dcc_chair_id`                                                                                  
                                WHERE  
                                    `tbl_doc_stat`.`docstatid` = '$docstatid'
                                    AND `tbl_doc_stat`.`status` = 'A' 
                                    AND `tbl_doc_stat_rto`.`dcc_chair_rto_date_give` IS NOT NULL
                                    AND `tbl_doc_stat_rto`.`dcc_chair_rto_date_return` IS NULL
                                ");

                $rhl_counter = 0;

                if($dcstat == 'R'){
                    $qhl = mysqli_query($db,"
                                SELECT
                                    `histlogid`,
                                    `status`,
                                    `title` AS `hl_title`,
                                    `path` AS `hl_path`
                                FROM
                                    `tbl_histlog`
                                WHERE
                                    `docstatid` = '$docstatid' AND `status` IN ('P','A')
                        ");  
                    if(mysqli_num_rows($qhl) == 0){
                        $rhl_counter++;
                        
                    }                  
                }

                /*
                $pia_counter = 0;

                if($catid == '2' || $catid == '4'){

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
                                    AND `tbl_pia_docstat`.`pia_yes_no` = 'Y'
                            "); 

                    if(mysqli_num_rows($qpiaq) > 0){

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
                        if(mysqli_num_rows($qpiaform) == 0){
                            $pia_counter++;
                            
                        }

                    }

                }*/


                $q_ua_unstld = mysqli_query($db," 
                SELECT 
                    `tbl_doc_stat`.`docstatid`
                FROM 
                    `tbl_doc_stat` 
                WHERE  
                    `tbl_doc_stat`.`docstatid` = '$docstatid'
                    AND `tbl_doc_stat`.`status` = 'A' 
                    AND `tbl_doc_stat`.`dcc_chair_return` IS NULL     
                    AND DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') >= '2023'                                       
                
                ");

            //if(mysqli_num_rows($q_ua_mem) > 0 || mysqli_num_rows($q_ua_chair) > 0 || $rhl_counter > 0){
            if(mysqli_num_rows($q_ua_unstld) > 0){?>

                <div style=" float: left; margin:0 auto; width: 65%; border:1px solid #D2D1D1; padding:5px;  " >
                    <input type="hidden" id="loc" value="<?php (isset($loc)) ? print $loc : ''; ?>" >
                    <input type="hidden" id="docstatid" value="<?php print $docstatid; ?>" >
                    <div align="right" >
                        <button class="btn btn-default btn-xs" onclick="btnback()" ><span class="glyphicon glyphicon-chevron-left"  ></span> Back</button>
                        <button class="btn btn-primary btn-xs" onclick="btnedit(<?php print $docstatid; ?>)" ><span class="glyphicon glyphicon-pencil" ></span> Edit</button>  
                        
                        <?php
                        //print $dcstat;
                        if($dcstat == 'C' || $dcstat == 'D'){
                            if($dccretdate != null || $dccretdate != '' ){?>
                            <a href="printDCRRFRORM.php?docstatid=<?php print $docstatid; ?>" target="_blank" <?php (intval($year_datesub) <= 2024) ? print 'class="btn btn-success btn-xs disabled-link"' : print 'class="btn btn-success btn-xs"'; ?> ><span class="glyphicon glyphicon-print" ></span> Print</a> 
                        <?php
                            }
                        }else if($dcstat == 'N' || $dcstat == 'R'){ 
                            if(($dccretdate != null || $dccretdate != '' ) && ($filehistid != null || $filehistid != '')){?>
                            <a href="printDCRRFRORM.php?docstatid=<?php print $docstatid; ?>" target="_blank" <?php (intval($year_datesub) <= 2024) ? print 'class="btn btn-success btn-xs disabled-link"' : print 'class="btn btn-success btn-xs"'; ?> ><span class="glyphicon glyphicon-print" ></span> Print</a>    
                        <?php        
                            }
                        }?> 

                    </div>
                    
                    <div style="text-align: center;  " >
                        <iframe id="myIframe" align="center" src="printDCRRFRORM.php?docstatid=<?php print $docstatid; ?>" allowtransparency="true" onload="this.style.height=(this.contentDocument.body.scrollHeight+45) +'px';" scrolling="no" style="width:100%;border:none;" ></iframe>
                    </div>

                </div>

                <div style=" float: right; margin:0 auto; width: 35%; padding:5px;  " >

                    <div style=" color:red; font-size: 16px; " align="center" >Unsettled</div>

                    <?php
                    #if(mysqli_num_rows($q_ua_mem) > 0){

                       
                        #$r_ua_mem = mysqli_fetch_array($q_ua_mem, MYSQLI_ASSOC);
                        #$dcc_mem_rto_reason = $r_ua_mem['dcc_mem_rto_reason'];

                        $q_file_remarks = mysqli_query($db," SELECT `file_rem_id`, `fullname`, GROUP_CONCAT('-',`remarks` SEPARATOR '<br /><br />') AS `remarks`, `created_by` FROM `tbl_doc_file_remarks` WHERE `docstatid` = '$docstatid' AND `status` = 'A' GROUP BY `created_by` ORDER BY `file_rem_id` ASC ");  

                        if(mysqli_num_rows($q_file_remarks) > 0){
                             $count_err++;?>
                            <div style="margin-top: 10px;" >
                            <table style="border-collapse: collapse;" border="1" width="100%" >
                                <?php
                                $mem_row_count = 1;
                                while($r_file_remarks = mysqli_fetch_array($q_file_remarks, MYSQLI_ASSOC)){
                                    $dcc_name = $r_file_remarks['fullname'];
                                    $file_remarks = $r_file_remarks['remarks']; ?>

                                    <tr>
                                        <td width="100%" style="background-color: #e3e3e3;" ><i class="fa fa-address-book-o fa-lg" aria-hidden="true"></i> <strong><?php print $dcc_name; ?>&nbsp;&nbsp;(DCC)</strong></td>
                                    </tr>  
                                   
                                    <?php
                                    if($mem_row_count == 1){
                                        $qfile = mysqli_query($db,"
                                                    SELECT
                                                        `filehistid`,
                                                        `status`,
                                                        IFNULL(`file_title`, `filename`) AS `file_title`
                                                    FROM
                                                        `tbl_document_filehisto`
                                                    WHERE
                                                        `docstatid` = '$docstatid' AND `status` IN ('P','A')
                                            ");
                                        if(mysqli_num_rows($qfile) > 0){
                                            $rfile = mysqli_fetch_array($qfile, MYSQLI_ASSOC);
                                            $filehistid  = $rfile['filehistid'];
                                            $file_name   = $rfile['file_title'];
                                            ?>
                                            <tr>
                                                <td width="75%" style="padding: 10px;" ><i class="fa fa-file-pdf-o" aria-hidden="true"></i> File: <a href="../edit/fileview.php?filehistid=<?php print $filehistid; ?>" target="_blank" ><?php print substr($file_name,0,48); ?></a></td>
                                            </tr>                                        
                                        <?php
                                        }
                                   
                                    }?>

                                    <tr>
                                        <td style="padding: 10px;"><i class="fa fa-commenting-o" aria-hidden="true"></i> <strong>Remarks</strong></td>
                                    </tr>
                                    <tr><td style="padding-left: 20px;" ><?php print $file_remarks; ?></td>
                                <?php
                                }?>
<!--                                 <tr>
                                    <td style="color: red;" ><strong>RTO Reason:</strong> <?php #print $dcc_mem_rto_reason; ?></td>
                                </tr> -->
                            </table>
                            </div>
                    <?php
                        }
                    #}

                    
                        $q_form_remarks = mysqli_query($db," SELECT `form_rem_id`, `fullname`, GROUP_CONCAT(`remarks` SEPARATOR '<br /><br />') AS `remarks`, `created_by` FROM `tbl_doc_form_remarks` WHERE `docstatid` = '$docstatid' AND `status` = 'A' GROUP BY `created_by` ORDER BY `form_rem_id` ASC ");

                        if(mysqli_num_rows($q_form_remarks) > 0){ $count_err++;?>
                            <div style="margin-top: 10px;" >
                            <table style="border-collapse: collapse;" border="1" width="100%" >
                                <?php
                                while($r_form_remarks = mysqli_fetch_array($q_form_remarks, MYSQLI_ASSOC)){
                                    $dcc_chair_name = $r_form_remarks['fullname'];
                                    $form_remarks   = $r_form_remarks['remarks'];?>
                                    <tr>
                                        <td width="100%" style="background: #e3e3e3;" ><strong><?php print $dcc_chair_name; ?>&nbsp;&nbsp;(DCC)</strong></td>
                                    </tr>  
                                    <tr>
                                        <td><strong>Remarks:</strong>
                                    </td>
                                    <tr>
                                        <td style="padding-left: 20px;" ><?php print $form_remarks; ?></td>
                                    </tr>
                                <?php
                                }

                                if(mysqli_num_rows($q_ua_chair) > 0){
                                    $r_ua_chair = mysqli_fetch_array($q_ua_chair, MYSQLI_ASSOC);
                                    $dcc_chair_rto_reason = $r_ua_chair['dcc_chair_rto_reason'];
                                    ?>
                                    <tr>
                                        <td style="color: red;" ><strong>RTO Reason:</strong> <?php print $dcc_chair_rto_reason; ?></td>
                                    </tr>
                                <?php  
                                }?>                                
                            </table>
                            </div>
                    
                        <?php
                        }

                    if($rhl_counter > 0)
                    print '<div style="margin-top:10px; color:red; border:1px solid #ccc; padding:5px; " >No Revision History Log Attached.</div>';

                    #if($pia_counter > 0)
                    #print '<div style="margin-top:10px; color:red; border:1px solid #ccc; padding:5px; " >No PIA Form Attached.</div>';

                    ?>
                
                </div>

                <div style="clear: both;" ></div>

            <?php
            }else{?>

                <div style="margin:0 auto; width: 65%; border:1px solid #D2D1D1; padding:5px;  " >
                    <input type="hidden" id="loc" value="<?php (isset($loc)) ? print $loc : ''; ?>" >
                    <input type="hidden" id="docstatid" value="<?php print $docstatid; ?>" >
                    <div align="right" >
                        <button class="btn btn-default btn-xs" onclick="btnback()" ><span class="glyphicon glyphicon-chevron-left"  ></span> Back</button>
                        <button class="btn btn-primary btn-xs" onclick="btnedit(<?php print $docstatid; ?>)" ><span class="glyphicon glyphicon-pencil" ></span> Edit</button>  
                        
                        <?php
                        //print $dcstat;
                        if($dcstat == 'C' || $dcstat == 'D'){
                            if($dccretdate != null || $dccretdate != '' ){?>
                            <a href="printDCRRFRORM.php?docstatid=<?php print $docstatid; ?>" target="_blank" <?php (intval($year_datesub) <= 2024) ? print 'class="btn btn-success btn-xs disabled-link"' : print 'class="btn btn-success btn-xs"'; ?> ><span class="glyphicon glyphicon-print" ></span> Print</a> 
                        <?php
                            }
                        }else if($dcstat == 'N' || $dcstat == 'R'){ 
                            if(($dccretdate != null || $dccretdate != '' ) && ($filehistid != null || $filehistid != '')){?>
                            <a href="printDCRRFRORM.php?docstatid=<?php print $docstatid; ?>" target="_blank" <?php (intval($year_datesub) <= 2024) ? print 'class="btn btn-success btn-xs disabled-link"' : print 'class="btn btn-success btn-xs"'; ?> ><span class="glyphicon glyphicon-print" ></span> Print</a>    
                        <?php        
                            }
                        }?> 

                    </div>
                    
                    <div style="text-align: center;  " >
                        <iframe id="myIframe" align="center" src="printDCRRFRORM.php?docstatid=<?php print $docstatid; ?>" allowtransparency="true" onload="this.style.height=(this.contentDocument.body.scrollHeight+45) +'px';" scrolling="no" style="width:100%;border:none;" ></iframe>
                    </div>

                </div>

            <?php
            }?>

            </div>
            <?php include '../footer.php'; ?>    
        </div>      
    </div>    
</body>
</html>
