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
    
<script type="text/javascript" >
$(document).ready(function(){
    
    $('select#year').on("change", function(){
        var year = $(this).val();
        var dcc_role = $('input#dcc_role').val();
        window.open('ds_mem_menu.php?cyear='+year+'&dcc_role='+dcc_role,'_self');
    });


    $(".a_dcc_mem").on("click", function(){ 
        var a_dcc_memid = $(this).attr('a_dcc_memid');
        $('#a_dcc_memid'+a_dcc_memid).toggle('fast'); 
    });

    
    $(".dv_dcc_doc_list").hide();

});

function btn_me_details(docstatid){
    window.open('view_doc_stat.php?docstatid='+docstatid+'&dcc_mode=dcc_sec_mem_ur_date&loc='+encodeURIComponent(window.location.href),'_self');
}

function btn_ch_details(docstatid){
    window.open('view_doc_stat.php?docstatid='+docstatid+'&dcc_mode=dcc_sec_chair_ur_date&loc='+encodeURIComponent(window.location.href),'_self');
}

function btn_qm_details(docstatid){
    window.open('view_doc_stat.php?docstatid='+docstatid+'&dcc_mode=dcc_sec_qmr_ur_date&loc='+encodeURIComponent(window.location.href),'_self');
}

function btn_ap_details(docstatid){
    window.open('view_doc_stat.php?docstatid='+docstatid+'&dcc_mode=dcc_sec_apprvl_ur_date&loc='+encodeURIComponent(window.location.href),'_self');
}
   
</script>  
    
<style>
    #alink-approval{
        cursor: pointer;
    }    
    #alink-approval:hover{
        color:brown;
    }       
</style>    
</head>

    
<body style="margin:0; padding:0; font-family:Arial; font-size:12px; background:#F5F5F5; " >
    <div class="mainPanel" style="width:100%;" >
        <?php 
        include '../header6.php'; 
        include '../connect.php';
        extract($_GET);

        $q_dcc_role_name = '';
        $q_dcc_us_concat = '';
    
        if(isset($cyear))
        $def_year = $cyear;  
        else
        $def_year = $year;



        if($dcc_role == 'me'){

            $qdcc = mysqli_query($db," 
                SELECT
                    `tbl_dccmembers`.`dccmemid`,
                    `tbl_dccmembers`.`lname`,
                    CONCAT(`tbl_dccmembers`.`fname`,' ',`tbl_dccmembers`.`mname`,' ',`tbl_dccmembers`.`lname`) AS `fullname`,
                    IFNULL((SELECT 
                            COUNT(`docstatid`)
                        FROM 
                            `tbl_doc_stat` 
                        WHERE  
                            `tbl_doc_stat`.`dccmemid` = `tbl_dccmembers`.`dccmemid`
                            AND `tbl_doc_stat`.`dcc_mem_date_give` IS NOT NULL 
                            AND `tbl_doc_stat`.`dcc_mem_date_return` IS NULL 
                            AND DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
                            AND `tbl_doc_stat`.`status` = 'A'
                        GROUP BY `tbl_doc_stat`.`dccmemid`),0) AS `doccount`
                FROM
                    `tbl_dccmembers`
                WHERE
                    `tbl_dccmembers`.`dcc_role_id` = '2' AND `tbl_dccmembers`.`status` = 'A'
                ORDER BY `tbl_dccmembers`.`fname` ASC

            ");

            $q_dcc_role_name = 'DCC Members';
            //$qroleconcat = '`tbl_doc_stat`.`dccmemid`';
            $q_dcc_us_concat .= " `tbl_doc_stat`.`dcc_mem_date_give` IS NOT NULL AND `tbl_doc_stat`.`dcc_mem_date_return` IS NULL AND `tbl_doc_stat`.`dccmemid` ";

        }else if($dcc_role == 'ch'){

            $qdcc = mysqli_query($db," 
                SELECT
                    `tbl_dccmembers`.`dccmemid`,
                    `tbl_dccmembers`.`lname`,
                    CONCAT(`tbl_dccmembers`.`fname`,' ',`tbl_dccmembers`.`mname`,' ', `tbl_dccmembers`.`lname`) AS `fullname`,
                    IFNULL((SELECT 
                            COUNT(`docstatid`)
                        FROM 
                            `tbl_doc_stat` 
                        WHERE  
                            `tbl_doc_stat`.`dcc_chair_id` = `tbl_dccmembers`.`dccmemid`
                            AND `tbl_doc_stat`.`dcc_chair_give` IS NOT NULL 
                            AND `tbl_doc_stat`.`dcc_chair_return`IS NULL 
                            AND DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
                            AND `tbl_doc_stat`.`status` = 'A'  
                        GROUP BY `tbl_doc_stat`.`dcc_chair_id`),0) AS `doccount`
                FROM
                    `tbl_dccmembers`
                WHERE
                    `tbl_dccmembers`.`dcc_role_id` = '3' AND `tbl_dccmembers`.`status` = 'A'
                ORDER BY `tbl_dccmembers`.`fname` ASC

            ");

            $q_dcc_role_name = 'DCC Chair';
            //$qroleconcat = '`tbl_doc_stat`.`dcc_chair_id`';
            $q_dcc_us_concat .= " `tbl_doc_stat`.`dcc_chair_give` IS NOT NULL AND `tbl_doc_stat`.`dcc_chair_return`IS NULL AND `tbl_doc_stat`.`dcc_chair_id` ";
            
        }else if($dcc_role == 'qm'){

            $qdcc = mysqli_query($db," 
                SELECT
                    `tbl_dccmembers`.`dccmemid`,
                    `tbl_dccmembers`.`lname`,
                    CONCAT(`tbl_dccmembers`.`fname`,' ',`tbl_dccmembers`.`mname`,' ',`tbl_dccmembers`.`lname`) AS `fullname`,
                    IFNULL((SELECT 
                            COUNT(`docstatid`)
                        FROM 
                            `tbl_doc_stat` 
                        WHERE  
                            `tbl_doc_stat`.`dcc_qmr_id` = `tbl_dccmembers`.`dccmemid`
                            AND `tbl_doc_stat`.`qmr_date_give` IS NOT NULL 
                            AND `tbl_doc_stat`.`qmr_date_return` IS NULL 
                            AND DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
                            AND `tbl_doc_stat`.`status` = 'A'  
                        GROUP BY `tbl_doc_stat`.`dcc_qmr_id`),0) AS `doccount`
                FROM
                    `tbl_dccmembers`
                WHERE
                    `tbl_dccmembers`.`dcc_role_id` = '4' AND `tbl_dccmembers`.`status` = 'A'
                ORDER BY `tbl_dccmembers`.`fname` ASC

            ");

            $q_dcc_role_name = 'QMR';
            //$qroleconcat = '`tbl_doc_stat`.`dcc_qmr_id`';
            $q_dcc_us_concat .= " `tbl_doc_stat`.`qmr_date_give` IS NOT NULL AND `tbl_doc_stat`.`qmr_date_return` IS NULL AND `tbl_doc_stat`.`dcc_qmr_id` ";
            

        }else if($dcc_role == 'ap'){

            $qdcc = mysqli_query($db," 
                SELECT
                    `tbl_dccmembers`.`dccmemid`,
                    `tbl_dccmembers`.`lname`,
                    CONCAT(`tbl_dccmembers`.`fname`,' ',`tbl_dccmembers`.`mname`,' ',`tbl_dccmembers`.`lname`) AS `fullname`,
                    IFNULL((SELECT 
                            COUNT(`docstatid`)
                        FROM 
                            `tbl_doc_stat` 
                        WHERE  
                            `tbl_doc_stat`.`dcc_approve_id` = `tbl_dccmembers`.`dccmemid`
                            AND `tbl_doc_stat`.`approve_date_give` IS NOT NULL 
                            AND `tbl_doc_stat`.`approve_date_return` IS NULL 
                            AND DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
                            AND `tbl_doc_stat`.`status` = 'A' 
                        GROUP BY `tbl_doc_stat`.`dcc_approve_id`),0) AS `doccount`
                FROM
                    `tbl_dccmembers`
                WHERE
                    `tbl_dccmembers`.`dcc_role_id` = '5' AND `tbl_dccmembers`.`status` = 'A'
                ORDER BY `tbl_dccmembers`.`fname` ASC

            ");

            $q_dcc_role_name = 'Approval';
            //$qroleconcat = '`tbl_doc_stat`.`dcc_qmr_id`';
            $q_dcc_us_concat .= " `tbl_doc_stat`.`approve_date_give` IS NOT NULL AND `tbl_doc_stat`.`approve_date_return` IS NULL AND `tbl_doc_stat`.`dcc_approve_id` ";
            
        }

        ?>
        <input type="hidden" id="dcc_role" value="<?php print $dcc_role; ?>" />
        <div style="width:70%; margin:0 auto; " >
        <div class="contentPanel" style="margin-top:3px; padding:10px; border:1px solid #ccc; background:#fff; ">
            <div class="row">
              
               <div class="col-md-12" ><span style="font-size: 16px; font-weight: bold; "><?php print $q_dcc_role_name; ?></span></div>
                <div style="clear: both;" ></div>
                <hr />

                <div class="col-md-12"  >
                    <select id="year" style=" width: 100%; padding: 3px;" >
                        <?php
                        $qyear = mysqli_query($db," SELECT DISTINCT DATE_FORMAT(`userdate`,'%Y') as `datec` FROM `tbl_doc_stat` ORDER BY DATE_FORMAT(`userdate`,'%Y') DESC ");
                        while($ryear = mysqli_fetch_array($qyear, MYSQLI_ASSOC)){?>
                            <option value="<?php print $ryear['datec']; ?>" 
                                    <?php                                                       
                                    $def_year == $ryear['datec'] ? print 'selected':''; ?> ><?php print $ryear['datec']; ?></option>
                        <?php
                        }?>
                    </select>
                </div> <br /> <br />   

                <?php 
                while($rdcc = mysqli_fetch_array($qdcc, MYSQLI_ASSOC)){
                    $dccmemid = $rdcc['dccmemid'];
                    $doccount = intval($rdcc['doccount']);
                    $day_tat = 0;
                    ?>

                        <div class="dv_dcc_name" style="cursor:pointer; margin-top: 5px; padding-left:20px;" ><span class="badge progress-bar-default money1"><?php print $doccount; ?></span> 
                            <strong><a  class="a_dcc_mem" a_dcc_memid="<?php print $dccmemid; ?>" ><?php print $rdcc['fullname']; ?></a></strong>
                        </div>

                        <?php
                        if($doccount > 0){ ?>

                            <div class="dv_dcc_doc_list" id="a_dcc_memid<?php print $dccmemid; ?>" style="cursor:pointer; margin-top: 5px; padding-left:40px; margin-right:40px;" >
                                <?php
                                $q_ua_mem_doclist = mysqli_query($db," 
                                            SELECT 
                                                `tbl_doc_stat`.`docstatid`, 
                                                `tbl_doc_stat`.`docno`, 
                                                `tbl_doc_stat`.`doccode`, 
                                                `tbl_doc_stat`.`doctitle`,
                                                DATE_FORMAT(`tbl_doc_stat`.`datesubmit`,'%b-%d-%Y') AS `datesubmit`,
                                                `tbl_doc_stat`.`stat`,
                                                DATE_FORMAT(`tbl_doc_stat`.`dcc_mem_date_give`,'%b-%d-%Y') AS `dcc_mem_date_given`,
                                                DATE_FORMAT(`tbl_doc_stat`.`dcc_mem_last_date`,'%b-%d-%Y') AS `dcc_mem_last_date`, 
                                                DATEDIFF(`tbl_doc_stat`.`dcc_mem_last_date`,NOW()) AS `mem_tat`,

                                                DATE_FORMAT(`tbl_doc_stat`.`dcc_chair_give`,'%b-%d-%Y') AS `dcc_chair_date_given`,
                                                DATE_FORMAT(`tbl_doc_stat`.`dcc_chair_last_date`,'%b-%d-%Y') AS `dcc_chair_last_date`, 
                                                DATEDIFF(`tbl_doc_stat`.`dcc_chair_last_date`,NOW()) AS `chair_tat`,

                                                DATE_FORMAT(`tbl_doc_stat`.`qmr_date_give`,'%b-%d-%Y') AS `dcc_qmr_date_given`,
                                                DATE_FORMAT(`tbl_doc_stat`.`dcc_qmr_last_date`,'%b-%d-%Y') AS `dcc_qmr_last_date`, 
                                                DATEDIFF(`tbl_doc_stat`.`dcc_qmr_last_date`,NOW()) AS `qmr_tat`, 

                                                DATE_FORMAT(`tbl_doc_stat`.`approve_date_give`,'%b-%d-%Y') AS `dcc_apprvl_date_given`                                                                                                                                                                                                             
                                            FROM 
                                                `tbl_doc_stat` 
                                            INNER JOIN
                                                `tbl_office` ON `tbl_office`.`officeID` = `tbl_doc_stat`.`officeid`                                               
                                            WHERE  
                                                
                                                $q_dcc_us_concat = '$dccmemid'
                                                AND DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
                                                AND `tbl_doc_stat`.`status` = 'A'

                                            ORDER BY `userdate` DESC
                                        ");                                
                                ?>
                                <table border="1" style=" border-collapse:collapse; font-size:11px; font-family:Arial Narrow; " cellpadding="0" cellspacing="0"  >
                                    <thead>
                                        <tr>
                                            <th width="2%" >&nbsp;</th>
                                            <th width="6%" >Document ID #</th>
                                            <th width="15%" >Document Code</th>
                                            <th width="34%" >Document Title</th>
                                            <th width="5%" >Date of Submission</th>
                                            <th width="10%" ><?php print $q_dcc_role_name; ?></th>
                                            <th width="5%" >Date Given</th>
                                            <th width="5%" >Last Date</th>
                                            <th width="5%" >&nbsp;</th>
                                            <th width="3%" >&nbsp;</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php

                                        $new_count = 0;
                                        $rev_count = 0;
                                        $can_count = 0;
                                        $del_count = 0;

                                        while($r_ua_mem_doclist = mysqli_fetch_array($q_ua_mem_doclist, MYSQLI_ASSOC)){
                                            $doc_stat = $r_ua_mem_doclist['stat']; ?>
                                            <tr>
                                                <td align="center" >
                                                    <?php
                                                        if($doc_stat == 'C'){ 
                                                            print '<span style="background:orange; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                            $can_count++; 
                                                        }else if($doc_stat == 'D'){
                                                            print '<span style="background:#8e2626; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                            $del_count++;                    
                                                        }else if($doc_stat == 'R'){
                                                            print '<span style="background:pink; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                            $rev_count++;            
                                                        }else if($doc_stat == 'N'){
                                                            print '<span style="background:#fff; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                            $new_count++;     
                                                        }
                                                    ?>                                            
                                                </td>
                                                <td><?php print $r_ua_mem_doclist['docno']; ?></td>
                                                <td><?php print $r_ua_mem_doclist['doccode']; ?></td>
                                                <td><?php print $r_ua_mem_doclist['doctitle']; ?></td>
                                                <td><?php print $r_ua_mem_doclist['datesubmit']; ?></td>
                                                <td><?php print $rdcc['fullname']; ?></td>

                                                <?php
                                                if($dcc_role == 'me'){

                                                    $day_tat = intval($r_ua_mem_doclist['mem_tat']);?>

                                                    <td><?php print $r_ua_mem_doclist['dcc_mem_date_given']; ?></td>
                                                    <td><?php print $r_ua_mem_doclist['dcc_mem_last_date']; ?></td>
                                                    <td>
                                                    <?php
                                                        if($day_tat >= 0){
                                                            print '&nbsp;<span style="color:green;" >'.$day_tat.' day(s) left.</span>';
                                                        }else{
                                                            print '&nbsp;<span style="color:red;" >'.$day_tat.' day(s) delayed.</span>';
                                                        }
                                                    ?>                                            
                                                    </td> 
                                                    <td align="center" ><a onclick="btn_me_details(<?php print $r_ua_mem_doclist['docstatid']; ?>)" title="view details" style="text-decoration:underline; color:blue; cursor:pointer;" >view</a></td>

                                                <?php
                                                }else if($dcc_role == 'ch'){

                                                    $day_tat = intval($r_ua_mem_doclist['chair_tat']);?>

                                                    <td><?php print $r_ua_mem_doclist['dcc_chair_date_given']; ?></td>
                                                    <td><?php print $r_ua_mem_doclist['dcc_chair_last_date']; ?></td>
                                                    <td>
                                                    <?php
                                                        if($day_tat >= 0){
                                                            print '&nbsp;<span style="color:green;" >'.$day_tat.' day(s) left.</span>';
                                                        }else{
                                                            print '&nbsp;<span style="color:red;" >'.$day_tat.' day(s) delayed.</span>';
                                                        }
                                                    ?>                                            
                                                    </td>                                                     
                                                    <td align="center" ><a onclick="btn_ch_details(<?php print $r_ua_mem_doclist['docstatid']; ?>)" title="view details" style="text-decoration:underline; color:blue; cursor:pointer;" >view</a></td>

                                                <?php
                                                }else if($dcc_role == 'qm'){

                                                    $day_tat = intval($r_ua_mem_doclist['qmr_tat']);?>

                                                    <td><?php print $r_ua_mem_doclist['dcc_qmr_date_given']; ?></td>
                                                    <td><?php print $r_ua_mem_doclist['dcc_qmr_last_date']; ?></td>
                                                    <td>
                                                    <?php
                                                        if($day_tat >= 0){
                                                            print '&nbsp;<span style="color:green;" >'.$day_tat.' day(s) left.</span>';
                                                        }else{
                                                            print '&nbsp;<span style="color:red;" >'.$day_tat.' day(s) delayed.</span>';
                                                        }
                                                    ?>                                            
                                                    </td> 
                                                    <td align="center" ><a onclick="btn_qm_details(<?php print $r_ua_mem_doclist['docstatid']; ?>)" title="view details" style="text-decoration:underline; color:blue; cursor:pointer;" >view</a></td>

                                                <?php
                                                }else if($dcc_role == 'ap'){?>

                                                    <td><?php print $r_ua_mem_doclist['dcc_apprvl_date_given']; ?></td>
                                                    <td>&nbsp;</td>
                                                    <td>&nbsp;</td>
                                                    <td align="center" ><a onclick="btn_ap_details(<?php print $r_ua_mem_doclist['docstatid']; ?>)" title="view details" style="text-decoration:underline; color:blue; cursor:pointer;" >view</a></td>
                                                <?php
                                                }?>


                                            </tr>
                                        <?php
                                        }?>
                                    </tbody>
                                </table>

                                <div style="margin-left:10px; " >
                                    <div style="float:left;" >
                                        <div align='right' style='float:left; margin-top:10px; width:100px; ' >
                                            <div><strong>New <span style="background:#fff; border:1px solid; " >&nbsp; &nbsp;</span>:</strong></div>
                                            <div><strong>Revision <span style="background:pink; border:1px solid; " >&nbsp; &nbsp;</span>:</strong></div>
                                            <div><strong>Cancellation <span style="background:orange; border:1px solid; " >&nbsp; &nbsp;</span>:</strong></div>
                                            <div><strong>Deletion <span style="background:#8e2626; border:1px solid; " >&nbsp; &nbsp;</span>:</strong></div>
                                        </div>
                                        <div align='left' style='float:left; margin-top:10px; padding-left:5px; width:70px; color:#ccc;' >
                                            <div><strong><?php print $new_count; ?></strong></div>
                                            <div><strong><?php print $rev_count; ?></strong></div>
                                            <div><strong><?php print $can_count; ?></strong></div>
                                            <div><strong><?php print $del_count; ?></strong></div>
                                        </div>
                                        <div style="clear:both;" ></div>    
                                    </div>
                                
                                    <div style="float:left; margin-left:10px;" >
                                    </div>

                                    <div style="clear:both;" ></div>
                                </div>

                            </div>

                <?php
                        }
                }?>

                     

                <?php
                /*
                $counter = 1;
                $qua = mysqli_query($db," 
                            SELECT 
                                `tbl_doc_stat`.`officeid`,
                                COUNT(`tbl_doc_stat`.`officeid`) AS `dcount`,
                                `tbl_office`.`officeName`,
                                (SELECT COUNT(`ds`.`docstatid`) FROM `tbl_doc_stat` AS `ds` WHERE DATE_FORMAT(`ds`.`userdate`, '%Y') = '$def_year' AND `ds`.`status` = 'A' AND `ds`.`stat` = 'N' AND `ds`.`officeid` = `tbl_doc_stat`.`officeid`) AS `n_count`,
                                (SELECT COUNT(`ds`.`docstatid`) FROM `tbl_doc_stat` AS `ds` WHERE DATE_FORMAT(`ds`.`userdate`, '%Y') = '$def_year' AND `ds`.`status` = 'A' AND `ds`.`stat` = 'R' AND `ds`.`officeid` = `tbl_doc_stat`.`officeid`) AS `r_count`,
                                (SELECT COUNT(`ds`.`docstatid`) FROM `tbl_doc_stat` AS `ds` WHERE DATE_FORMAT(`ds`.`userdate`, '%Y') = '$def_year' AND `ds`.`status` = 'A' AND `ds`.`stat` = 'D' AND `ds`.`officeid` = `tbl_doc_stat`.`officeid`) AS `d_count`,
                                (SELECT COUNT(`ds`.`docstatid`) FROM `tbl_doc_stat` AS `ds` WHERE DATE_FORMAT(`ds`.`userdate`, '%Y') = '$def_year' AND `ds`.`status` = 'A' AND `ds`.`stat` = 'C' AND `ds`.`officeid` = `tbl_doc_stat`.`officeid`) AS `c_count`                                
                            FROM 
                                `tbl_doc_stat` 
                            INNER JOIN
                                `tbl_office` ON `tbl_office`.`officeID` = `tbl_doc_stat`.`officeid`
                            WHERE  
                                DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
                                AND `tbl_doc_stat`.`status` = 'A' 
                            GROUP BY `tbl_doc_stat`.`officeid`
                            ORDER BY `dcount` DESC
                                ");
                while($rua = mysqli_fetch_array($qua, MYSQLI_ASSOC)){
                    
                    $offname = $rua['officeName'];
                    $offid   = $rua['officeid'];
                    $tot_count = intval($rua['dcount']);
                    $n_count = intval($rua['n_count']);
                    $r_count = intval($rua['r_count']);
                    $d_count = intval($rua['d_count']);
                    $c_count = intval($rua['c_count']);
                */
                    ?>
                    <!--
                    <div class="dv_off" dvoffbrk="dvoffbrk<?php print $counter; ?>" style="cursor:pointer; margin-top: 5px; padding-left:20px;" ><span class="badge progress-bar-default money1"><?php print $tot_count; ?></span> <?php print $offname; ?></div>
                    <div class="dv_off_brkdwn" id="dvoffbrk<?php print $counter;?>"  style="padding-left:40px;" > 
                        
                            <div>
                                <span class="badge progress-bar-default money1"><?php print $n_count; ?></span> <strong><a id="alink-approval" href="ds_office.php?dsstat=N&officeid=<?php print $offid.'&year='.$def_year; ?>" >New</a></strong>
                            </div>
                      
                            <div>
                                <span class="badge progress-bar-info money1"><?php print $r_count; ?></span> <strong><a id="alink-approval" href="ds_office.php?dsstat=R&officeid=<?php print $offid.'&year='.$def_year; ?>" >Revision</a></strong>
                            </div>

                            <div>
                                <span class="badge progress-bar-warning money1"><?php print $c_count; ?></span> <strong><a id="alink-approval" href="ds_office.php?dsstat=C&officeid=<?php print $offid.'&year='.$def_year; ?>" >Cancellation</a></strong>
                            </div>

                            <div>
                                <span class="badge progress-bar-danger money1"><?php print $d_count; ?></span> <strong><a id="alink-approval" href="ds_office.php?dsstat=D&officeid=<?php print $offid.'&year='.$def_year; ?>" >Deletion</a></strong>
                            </div>
                      
                    </div> -->

                <?php
                /*
                $counter++;
                }
                */?>






            </div>

        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div>    
</body>
</html>
