<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

ini_set('display_errors',0);
error_reporting(E_ALL & ~E_NOTICE);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>e-DCC | Print</title>
<link rel="icon" href="../icons/mmmh.png">
<script type="text/javascript" src="../js/jquery-1.11.3.min.js"></script>
<script type="text/javascript" >
$(document).ready(function(){

    
	
});
   
</script>    
</head>
<style>
   
</style>
    
<body style="margin:0; padding:0; font-family:Arial; font-size:12px; background:#F5F5F5; " >
    <table border="1" width="100%" style=" border-collapse:collapse; font-size:11px; font-family:Arial Narrow; " cellpadding="0" cellspacing="0"  >

      <thead>
        <tr>
            <th width="5%" >Document ID #</th>
            <th width="9%" >Document Code</th>
            <th width="21.5%" >Document Title</th>
            <th width="4.5%" >Date of Submission</th>
            <th width="7.5%" colspan="2" >DCC Member</th>
            <th width="7.5%" colspan="2" >RTO (DCC Member)</th>       
            <th width="7.5%" colspan="2" >DCC Chair</th>
            <th width="7.5%" colspan="2" >RTO (DCC Chair)</th> 
            <th width="7.5%" colspan="2" >QMR</th>
            <th width="7.5%" colspan="2" >RTO(QMR)</th>
            <th width="7.5%" colspan="2" >Approval</th>
            <th width="7.5%" colspan="2" >RTO (Approval)</th>
        </tr>
      
        <tr>
            <td colspan="4" >&nbsp;</td>
            <td>Date Given</td>
            <td>Date Returned</td>
            <td>Date Given</td>
            <td>Date Returned</td> 
            <td>Date Given</td>
            <td>Date Returned</td> 
            <td>Date Given</td>
            <td>Date Returned</td> 
            <td>Date Given</td>
            <td>Date Returned</td>   
            <td>Date Given</td>
            <td>Date Returned</td> 
            <td>Date Given</td>
            <td>Date Returned</td>                                             
            <td>Date Given</td>
            <td>Date Returned</td> 
        </tr>

        </thead>    


    <?php
    include '../connect.php';  
    unset($splitDocNo);
    $splitDocNo = array();
    $queryconcat = '';    
    if(isset($_GET['year'])){
    	/*
        if(intval($_GET['year']) <= 2016)
            $queryconcat = "WHERE DATE_FORMAT(`tbl_doc_stat`.`userdate`,'%Y') <= 2016 ";
        else
            $queryconcat = "WHERE DATE_FORMAT(`tbl_doc_stat`.`userdate`,'%Y') > 2016 ";   
        */
        $qyear = $_GET['year'];
        $queryconcat = "WHERE `tbl_doc_stat`.`status` = 'A' AND DATE_FORMAT(`tbl_doc_stat`.`userdate`,'%Y') = '$qyear' "; 
    }
        
    $queryList = mysqli_query($db,
    "  
    SELECT 
        `tbl_doc_stat`.`docstatid`, 
        `tbl_doc_stat`.`docno`, 
        `tbl_doc_stat`.`doccode`, 
        `tbl_doc_stat`.`doctitle`, 
        DATE_FORMAT(`tbl_doc_stat`.`datesubmit`,'%b-%d-%Y') AS `datesubmit`, 
        DATE_FORMAT(`tbl_doc_stat`.`dcc_chair_return`,'%b-%d-%Y') AS `dccchair`, 
        DATE_FORMAT(`tbl_doc_stat`.`qmr_date_return`,'%b-%d-%Y') AS `qmr`, 

        `tbl_doc_stat`.`dccmemid`,
        IFNULL(DATE_FORMAT(`tbl_doc_stat`.`dcc_mem_date_give`,'%b-%d-%Y'), ' ') AS `dcc_mem_date_give`,
        IFNULL(DATE_FORMAT(`tbl_doc_stat`.`dcc_mem_date_return`,'%b-%d-%Y'), ' ') AS `dcc_mem_date_return`,
        `tbl_doc_stat`.`dcc_chair_id`,
        IFNULL(DATE_FORMAT(`tbl_doc_stat`.`dcc_chair_give`,'%b-%d-%Y'), ' ') AS `dcc_chair_give`,
        IFNULL(DATE_FORMAT(`tbl_doc_stat`.`dcc_chair_return`,'%b-%d-%Y'), ' ') AS `dcc_chair_return`,

        IFNULL(DATE_FORMAT(`tbl_doc_stat`.`qmr_date_give`,'%b-%d-%Y'), ' ') AS `qmr_date_give`,
        IFNULL(DATE_FORMAT(`tbl_doc_stat`.`qmr_date_return`,'%b-%d-%Y'), ' ') AS `qmr_date_return`,

        IFNULL(DATE_FORMAT(`tbl_doc_stat`.`approve_date_give`,'%b-%d-%Y'), ' ') AS `approve_date_give`,
        IFNULL(DATE_FORMAT(`tbl_doc_stat`.`approve_date_return`,'%b-%d-%Y'), ' ') AS `approve_date_return`,

        DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') AS `year`, 
        `tbl_doc_stat`.`stat`,

        IFNULL(DATE_FORMAT(`tbl_doc_stat_rto`.`dcc_mem_rto_date_give`,'%b-%d-%Y'), ' ') AS `dcc_mem_rto_date_give`,
        IFNULL(DATE_FORMAT(`tbl_doc_stat_rto`.`dcc_mem_rto_date_return`,'%b-%d-%Y'), ' ') AS `dcc_mem_rto_date_return`,

        IFNULL(DATE_FORMAT(`tbl_doc_stat_rto`.`dcc_chair_rto_date_give`,'%b-%d-%Y'), ' ') AS `dcc_chair_rto_date_give`,
        IFNULL(DATE_FORMAT(`tbl_doc_stat_rto`.`dcc_chair_rto_date_return`,'%b-%d-%Y'), ' ') AS `dcc_chair_rto_date_return`,

        IFNULL(DATE_FORMAT(`tbl_doc_stat_rto`.`qmr_rto_date_give`,'%b-%d-%Y'), ' ') AS `qmr_rto_date_give`,
        IFNULL(DATE_FORMAT(`tbl_doc_stat_rto`.`qmr_rto_date_return`,'%b-%d-%Y'), ' ') AS `qmr_rto_date_return`,

        IFNULL(DATE_FORMAT(`tbl_doc_stat_rto`.`approve_rto_date_give`,'%b-%d-%Y'), ' ') AS `approve_rto_date_give`,
        IFNULL(DATE_FORMAT(`tbl_doc_stat_rto`.`approve_rto_date_return`,'%b-%d-%Y'), ' ') AS `approve_rto_date_return`

    FROM `tbl_doc_stat`
    LEFT JOIN
        `tbl_doc_stat_rto` ON `tbl_doc_stat_rto`.`docstatid` = `tbl_doc_stat`.`docstatid`
        $queryconcat 
    ORDER BY `tbl_doc_stat`.`docstatid` DESC ");
    while($rowList = mysqli_fetch_array($queryList, MYSQLI_ASSOC)){
        
            $docstatid = $rowList['docstatid']; 
            $doccode = $rowList['doccode'];
            $doctitle = $rowList['doctitle'];
            $stat = $rowList['stat'];

            $docno = $rowList['docno'];   
            // $splitDocNo = explode("-",$docno);
            // $DocNo = $splitDocNo[1];

            $datesubmit = $rowList['datesubmit'];
            
            $dcc_mem_date_give         = $rowList['dcc_mem_date_give']; 
            $dcc_mem_date_return       = $rowList['dcc_mem_date_return']; 
            $dcc_chair_give            = $rowList['dcc_chair_give']; 
            $dcc_chair_return          = $rowList['dcc_chair_return']; 
            $qmr_date_give             = $rowList['qmr_date_give']; 
            $qmr_date_return           = $rowList['qmr_date_return']; 
            $approve_date_give         = $rowList['approve_date_give']; 
            $approve_date_return       = $rowList['approve_date_return']; 
            $dcc_mem_rto_date_give     = $rowList['dcc_mem_rto_date_give']; 
            $dcc_mem_rto_date_return   = $rowList['dcc_mem_rto_date_return']; 
            $dcc_chair_rto_date_give   = $rowList['dcc_chair_rto_date_give']; 
            $dcc_chair_rto_date_return = $rowList['dcc_chair_rto_date_return']; 
            $qmr_rto_date_give         = $rowList['qmr_rto_date_give']; 
            $qmr_rto_date_return       = $rowList['qmr_rto_date_return']; 
            $approve_rto_date_give     = $rowList['approve_rto_date_give']; 
            $approve_rto_date_return   = $rowList['approve_rto_date_return']; 

        ?>
            <tr>
                <td ><?php print $docno; ?></td> 
                <td><?php print $doccode; ?></td>
                <td><?php print $doctitle; ?></td>
                <td><?php print $datesubmit; ?></td>
                <td><?php print $dcc_mem_date_give; ?></td>
                <td><?php print $dcc_mem_date_return; ?></td>
                <td><?php print $dcc_mem_rto_date_give; ?></td>
                <td><?php print $dcc_mem_rto_date_return; ?></td>               
                <td><?php print $dcc_chair_give; ?></td>
                <td><?php print $dcc_chair_return; ?></td>
                <td><?php print $dcc_chair_rto_date_give; ?></td>
                <td><?php print $dcc_chair_rto_date_return; ?></td>    
                <td><?php print $qmr_date_give; ?></td>
                <td><?php print $qmr_date_return; ?></td>
                <td><?php print $qmr_rto_date_give; ?></td>
                <td><?php print $qmr_rto_date_return; ?></td>
                <td><?php print $approve_date_give; ?></td>
                <td><?php print $approve_date_return; ?></td>
                <td><?php print $approve_rto_date_give; ?></td>
                <td><?php print $approve_rto_date_return; ?></td>
            </tr>
        <?php
        }

        if(mysqli_num_rows($queryList) == 0){?>
            <tr><td colspan="20" style="padding:5px; color:#8e2626; " >No record found...</td></tr>
        <?php
        }?>
        </tbody>    
    </tbody>			
</table>        
</body>
</html>
