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
        window.open('ds_menu_office_us.php?cyear='+year,'_self');
    });

    $(".dv_mem").on("click", function(){ $('.dv_off_mem').toggle('fast'); $(".dv_off_mem_doc_list").hide('fade'); });
    $(".dv_chair").on("click", function(){ $('.dv_off_chair').toggle('fast'); $(".dv_off_chair_doc_list").hide('fade'); });
    $(".dv_qmr").on("click", function(){ $('.dv_off_qmr').toggle('fast'); $(".dv_off_qmr_doc_list").hide('fade'); });
    $(".dv_apprvl").on("click", function(){ $('.dv_off_apprvl').toggle('fast'); $(".dv_off_apprvl_doc_list").hide('fade'); });

    $(".off_mem_link").on("click", function(){ 
        var a_mem_offid = $(this).attr('a_mem_offid');
        $('#a_mem_offid'+a_mem_offid).toggle('fast'); 
    });

    $(".off_chair_link").on("click", function(){ 
        var a_chair_offid = $(this).attr('a_chair_offid');
        $('#a_chair_offid'+a_chair_offid).toggle('fast'); 
    });

    $(".off_qmr_link").on("click", function(){ 
        var a_qmr_offid = $(this).attr('a_qmr_offid');
        $('#a_qmr_offid'+a_qmr_offid).toggle('fast'); 
    });

    $(".off_apprvl_link").on("click", function(){ 
        var a_apprvl_offid = $(this).attr('a_apprvl_offid');
        $('#a_apprvl_offid'+a_apprvl_offid).toggle('fast'); 
    });

    
    
    
    $(".dv_off_mem").hide();
    $(".dv_off_chair").hide();
    $(".dv_off_qmr").hide();
    $(".dv_off_apprvl").hide();

    $(".dv_off_mem_doc_list").hide();
    $(".dv_off_chair_doc_list").hide();
    $(".dv_off_qmr_doc_list").hide();
    $(".dv_off_apprvl_doc_list").hide();
	
});

function btn_details(docstatid){
    window.open('view_doc_stat.php?docstatid='+docstatid+'&loc='+encodeURIComponent(window.location.href),'_self');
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

        if(isset($cyear))
        $def_year = $cyear;  
        else
        $def_year = $year;
        ?>
        <div style="width:70%; margin:0 auto; " >
        <div class="contentPanel" style="margin-top:3px; padding:10px; border:1px solid #ccc; background:#fff; ">
            <div class="row">
              
               <div class="col-md-12" ><span style="font-size: 16px; font-weight: bold; ">DOCUMENT WITH DELAYS</span></div>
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

                $badge_def_css_color_me = "badge progress-bar-danger money1";
                $badge_def_css_color_ch = "badge progress-bar-danger money1";
                $badge_def_css_color_qm = "badge progress-bar-danger money1";
                $badge_def_css_color_ap = "badge progress-bar-danger money1";

                $sum_mem_count = 0;
                $sum_chair_count = 0;
                $sum_qmr_count = 0;
                $sum_apprvl_count = 0;

                $qua = mysqli_query($db," 
                                SELECT 
                                    (SELECT 
                                        COUNT(`ds`.`docstatid`)
                                    FROM 
                                        `tbl_doc_stat` AS `ds`  
                                    INNER JOIN
                                        `tbl_doc_stat_rto` ON `ds`.`docstatid` = `tbl_doc_stat_rto`.`docstatid`
                                    WHERE  
                                        DATE_FORMAT(`ds`.`userdate`, '%Y') = '$def_year' 
                                        AND `ds`.`status` = 'A'                                     
                                        AND 
                                        (
                                            (`tbl_doc_stat_rto`.`dcc_mem_rto_date_give` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`dcc_mem_rto_date_return` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`dcc_mem_rto_last_date` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`dcc_mem_rto_date_return` > `tbl_doc_stat_rto`.`dcc_mem_rto_last_date`) OR

                                            (`tbl_doc_stat_rto`.`dcc_mem_rto_date_give` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`dcc_mem_rto_date_return` IS NULL
                                            AND `tbl_doc_stat_rto`.`dcc_mem_rto_last_date` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`dcc_mem_rto_last_date` < NOW())                                        
                                        ) 
                                    ) AS `dcc_mem_count`,


                                    (SELECT 
                                        COUNT(`ds`.`docstatid`)
                                    FROM 
                                        `tbl_doc_stat` AS `ds`  
                                    INNER JOIN
                                        `tbl_doc_stat_rto` ON `ds`.`docstatid` = `tbl_doc_stat_rto`.`docstatid`
                                    WHERE  
                                        DATE_FORMAT(`ds`.`userdate`, '%Y') = '$def_year' 
                                        AND `ds`.`status` = 'A'                                     
                                        AND 
                                        (
                                            (`tbl_doc_stat_rto`.`dcc_chair_rto_date_give` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`dcc_chair_rto_date_return` IS NOT  NULL
                                            AND `tbl_doc_stat_rto`.`dcc_chair_rto_last_date` IS NOT  NULL
                                            AND `tbl_doc_stat_rto`.`dcc_chair_rto_date_return` > `tbl_doc_stat_rto`.`dcc_chair_rto_last_date` ) OR

                                            (`tbl_doc_stat_rto`.`dcc_chair_rto_date_give` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`dcc_chair_rto_date_return` IS NULL
                                            AND `tbl_doc_stat_rto`.`dcc_chair_rto_last_date` IS NOT  NULL
                                            AND `tbl_doc_stat_rto`.`dcc_chair_rto_last_date` < NOW())  
                                        )                                          
                                    )AS `dcc_chair_count`,


                                    (SELECT 
                                        COUNT(`ds`.`docstatid`)
                                    FROM 
                                        `tbl_doc_stat` AS `ds`  
                                    INNER JOIN
                                        `tbl_doc_stat_rto` ON `ds`.`docstatid` = `tbl_doc_stat_rto`.`docstatid`
                                    WHERE  
                                        DATE_FORMAT(`ds`.`userdate`, '%Y') = '$def_year' 
                                        AND `ds`.`status` = 'A'                                     
                                        AND 
                                        (
                                            (`tbl_doc_stat_rto`.`qmr_rto_date_give` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`qmr_rto_date_return` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`qmr_rto_last_date` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`qmr_rto_date_return` > `tbl_doc_stat_rto`.`qmr_rto_last_date`) OR

                                            (`tbl_doc_stat_rto`.`qmr_rto_date_give` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`qmr_rto_date_return` IS NULL
                                            AND `tbl_doc_stat_rto`.`qmr_rto_last_date` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`qmr_rto_last_date` < NOW())
                                        )

                                    )AS `dcc_qmr_count`,

                                    (SELECT 
                                        COUNT(`ds`.`docstatid`)
                                    FROM 
                                        `tbl_doc_stat` AS `ds`  
                                    INNER JOIN
                                        `tbl_doc_stat_rto` ON `ds`.`docstatid` = `tbl_doc_stat_rto`.`docstatid`
                                    WHERE  
                                        DATE_FORMAT(`ds`.`userdate`, '%Y') = '$def_year' 
                                        AND `ds`.`status` = 'A'                                     
                                        AND 
                                        (
                                            (`tbl_doc_stat_rto`.`approve_rto_date_give` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`approve_rto_date_return` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`approve_rto_last_date` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`approve_rto_date_return` > `tbl_doc_stat_rto`.`approve_rto_last_date`) OR

                                            (`tbl_doc_stat_rto`.`approve_rto_date_give` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`approve_rto_date_return` IS NULL
                                            AND `tbl_doc_stat_rto`.`approve_rto_last_date` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`approve_rto_last_date` < NOW())
                                        )
                                    )AS `dcc_apprv_count`
                     
                                FROM 
                                    `tbl_doc_stat` 
                                WHERE  
                                    DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
                                    AND `tbl_doc_stat`.`status` = 'A'
                                LIMIT 1
                            ");

                $rua = mysqli_fetch_array($qua, MYSQLI_ASSOC);

                $sum_mem_count    = intval($rua['dcc_mem_count']);
                $sum_chair_count  = intval($rua['dcc_chair_count']);
                $sum_qmr_count    = intval($rua['dcc_qmr_count']);
                $sum_apprvl_count = intval($rua['dcc_apprv_count']);

                $sum_mem_count > 0 ? $badge_def_css_color_me = 'badge progress-bar-success money1' : '';
                $sum_chair_count > 0 ? $badge_def_css_color_ch = 'badge progress-bar-success money1' : '';
                $sum_qmr_count > 0 ? $badge_def_css_color_qm = 'badge progress-bar-success money1' : '';
                $sum_apprvl_count > 0 ? $badge_def_css_color_ap = 'badge progress-bar-success money1' : '';

                ?>


                <div class="dv_mem" style="cursor:pointer; margin-top: 5px; padding-left:20px;" ><span class="<?php print $badge_def_css_color_me;?>"><?php print $sum_mem_count; ?></span> DCC Member</div>
                
                <?php
                if($sum_mem_count > 0){

                    $q_ua_mem = mysqli_query($db," 
                                SELECT 
                                    `tbl_doc_stat`.`officeid`,
                                    COUNT(`tbl_doc_stat`.`officeid`) AS `mem_count`,
                                    `tbl_office`.`officeName`                              
                                FROM 
                                    `tbl_doc_stat` 
                                INNER JOIN
                                    `tbl_office` ON `tbl_office`.`officeID` = `tbl_doc_stat`.`officeid`
                                INNER JOIN
                                    `tbl_doc_stat_rto` ON `tbl_doc_stat`.`docstatid` = `tbl_doc_stat_rto`.`docstatid`                                    
                                WHERE  
                                    DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
                                    AND `tbl_doc_stat`.`status` = 'A' 
                                    AND 
                                    (
                                        (`tbl_doc_stat_rto`.`dcc_mem_rto_date_give` IS NOT NULL
                                        AND `tbl_doc_stat_rto`.`dcc_mem_rto_date_return` IS NOT NULL
                                        AND `tbl_doc_stat_rto`.`dcc_mem_rto_last_date` IS NOT NULL
                                        AND `tbl_doc_stat_rto`.`dcc_mem_rto_date_return` > `tbl_doc_stat_rto`.`dcc_mem_rto_last_date`) OR

                                        (`tbl_doc_stat_rto`.`dcc_mem_rto_date_give` IS NOT NULL
                                        AND `tbl_doc_stat_rto`.`dcc_mem_rto_date_return` IS NULL
                                        AND `tbl_doc_stat_rto`.`dcc_mem_rto_last_date` IS NOT NULL
                                        AND `tbl_doc_stat_rto`.`dcc_mem_rto_last_date` < NOW())                                        
                                    ) 
                                GROUP BY `tbl_doc_stat`.`officeid`
                                ORDER BY `mem_count` DESC
                                    ");
                    while($r_ua_mem = mysqli_fetch_array($q_ua_mem, MYSQLI_ASSOC)){
                    $offname_mem = $r_ua_mem['officeName'];
                    $offid_mem   = $r_ua_mem['officeid'];
                    $mem_count = intval($r_ua_mem['mem_count']);
                    ?>

                        <div class="dv_off_mem" style="cursor:pointer; margin-top: 5px; padding-left:40px;" ><span class="badge progress-bar-success money1"><?php print $mem_count; ?></span> 
                            <!--<strong><a id="alink-approval" href="ds_office_us.php?dsstat=N&officeid=<?php print $offid_mem.'&year='.$def_year; ?>" ><?php print $offname_mem; ?></a></strong>-->
                            <strong><a class="off_mem_link" a_mem_offid="<?php print $offid_mem; ?>" ><?php print $offname_mem; ?></a></strong>
                        </div>

                        <div class="dv_off_mem_doc_list" id="a_mem_offid<?php print $offid_mem; ?>" style="cursor:pointer; margin-top: 5px; padding-left:40px; margin-right:40px;" >
                            
                            <?php
                            $q_ua_mem_doclist = mysqli_query($db," 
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
                                            DATEDIFF(`tbl_doc_stat_rto`.`dcc_mem_rto_last_date`,NOW()) AS `mem_tat`                                                                         
                                        FROM 
                                            `tbl_doc_stat` 
                                        INNER JOIN
                                            `tbl_office` ON `tbl_office`.`officeID` = `tbl_doc_stat`.`officeid`
                                        INNER JOIN
                                            `tbl_doc_stat_rto` ON `tbl_doc_stat`.`docstatid` = `tbl_doc_stat_rto`.`docstatid`   
                                        LEFT JOIN
                                            `tbl_dccmembers` ON `tbl_dccmembers`.`dccmemid` = `tbl_doc_stat`.`dccmemid`                                                                                       
                                        WHERE  
                                            DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
                                            AND `tbl_doc_stat`.`officeid` = '$offid_mem'
                                            AND `tbl_doc_stat`.`status` = 'A' 
                                            AND 
                                            (
                                                (`tbl_doc_stat_rto`.`dcc_mem_rto_date_give` IS NOT NULL
                                                AND `tbl_doc_stat_rto`.`dcc_mem_rto_date_return` IS NOT NULL
                                                AND `tbl_doc_stat_rto`.`dcc_mem_rto_last_date` IS NOT NULL
                                                AND `tbl_doc_stat_rto`.`dcc_mem_rto_date_return` > `tbl_doc_stat_rto`.`dcc_mem_rto_last_date`) OR

                                                (`tbl_doc_stat_rto`.`dcc_mem_rto_date_give` IS NOT NULL
                                                AND `tbl_doc_stat_rto`.`dcc_mem_rto_date_return` IS NULL
                                                AND `tbl_doc_stat_rto`.`dcc_mem_rto_last_date` IS NOT NULL
                                                AND `tbl_doc_stat_rto`.`dcc_mem_rto_last_date` < NOW())                                        
                                            )                                     
                                        ORDER BY `tbl_doc_stat`.`userdate` DESC
                                    ");                                
                            ?>
                            <table border="1" style=" border-collapse:collapse; font-size:11px; font-family:Arial Narrow; " cellpadding="0" cellspacing="0"  >
                              <thead>
                                <tr>
                                    <th width="2%" >&nbsp;</th>
                                    <th width="5%" >Document ID #</th>
                                    <th width="15%" >Document Code</th>
                                    <th width="35%" >Document Title</th>
                                    <th width="5%" >Date of Submission</th>
                                    <th width="10%" >DCC Member</th>
                                    <th width="5%" >Date Given</th>
                                    <th width="5%" >Last Date</th>
                                    <th width="5%" >&nbsp;</th>
                                    <th width="3%" >&nbsp;</th>
                                </tr>
                              </thead>
                              <tbody>
                                <?php

                                $ca_mem_count = 0;
                                $de_mem_count = 0;
                                $re_mem_count = 0;
                                $ne_mem_count = 0;

                                while($r_ua_mem_doclist = mysqli_fetch_array($q_ua_mem_doclist, MYSQLI_ASSOC)){
                                    $mem_stat    = $r_ua_mem_doclist['stat']; 
                                    $day_mem_tat = intval($r_ua_mem_doclist['mem_tat']);?>
                                    <tr>
                                        <td align="center" >
                                            <?php
                                                if($mem_stat == 'C'){ 
                                                    print '<span style="background:orange; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                    $ca_mem_count++; 
                                                }else if($mem_stat == 'D'){
                                                    print '<span style="background:#8e2626; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                    $de_mem_count++;                    
                                                }else if($mem_stat == 'R'){
                                                    print '<span style="background:pink; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                    $re_mem_count++;            
                                                }else if($mem_stat == 'N'){
                                                    print '<span style="background:#fff; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                    $ne_mem_count++;     
                                                }
                                            ?>                                            
                                        </td>
                                        <td><?php print $r_ua_mem_doclist['docno']; ?></td>
                                        <td><?php print $r_ua_mem_doclist['doccode']; ?></td>
                                        <td><?php print $r_ua_mem_doclist['doctitle']; ?></td>
                                        <td><?php print $r_ua_mem_doclist['datesubmit']; ?></td>
                                        <td><?php print $r_ua_mem_doclist['dcc_member_name']; ?></td>
                                        <td><?php print $r_ua_mem_doclist['dcc_mem_date_given']; ?></td>
                                        <td><?php print $r_ua_mem_doclist['dcc_mem_last_date']; ?></td>
                                        <td><?php print '&nbsp;<span style="color:red;" >'.$day_mem_tat.' day(s) delayed.</span>';?></td>                                        
                                        <td align="center" ><a onclick="btn_details(<?php print $r_ua_mem_doclist['docstatid']; ?>)" title="view details" style="text-decoration:underline; color:blue; cursor:pointer;" >view</a></td>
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
                                        <div><strong><?php print $ne_mem_count; ?></strong></div>
                                        <div><strong><?php print $re_mem_count; ?></strong></div>
                                        <div><strong><?php print $ca_mem_count; ?></strong></div>
                                        <div><strong><?php print $de_mem_count; ?></strong></div>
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

                <div class="dv_chair" style="cursor:pointer; margin-top: 5px; padding-left:20px;" ><span class="<?php print $badge_def_css_color_ch;?>"><?php print $sum_chair_count; ?></span> DCC Chair</div>

                <?php
                if($sum_chair_count > 0){

                    $q_ua_chair = mysqli_query($db," 
                                SELECT 
                                    `tbl_doc_stat`.`officeid`,
                                    COUNT(`tbl_doc_stat`.`officeid`) AS `chair_count`,
                                    `tbl_office`.`officeName`                              
                                FROM 
                                    `tbl_doc_stat` 
                                INNER JOIN
                                    `tbl_office` ON `tbl_office`.`officeID` = `tbl_doc_stat`.`officeid`
                                INNER JOIN
                                    `tbl_doc_stat_rto` ON `tbl_doc_stat`.`docstatid` = `tbl_doc_stat_rto`.`docstatid`                                     
                                WHERE  
                                    DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
                                    AND `tbl_doc_stat`.`status` = 'A' 
                                    AND 
                                    (
                                        (`tbl_doc_stat_rto`.`dcc_chair_rto_date_give` IS NOT NULL
                                        AND `tbl_doc_stat_rto`.`dcc_chair_rto_date_return` IS NOT  NULL
                                        AND `tbl_doc_stat_rto`.`dcc_chair_rto_last_date` IS NOT  NULL
                                        AND `tbl_doc_stat_rto`.`dcc_chair_rto_date_return` > `tbl_doc_stat_rto`.`dcc_chair_rto_last_date` ) OR

                                        (`tbl_doc_stat_rto`.`dcc_chair_rto_date_give` IS NOT NULL
                                        AND `tbl_doc_stat_rto`.`dcc_chair_rto_date_return` IS NULL
                                        AND `tbl_doc_stat_rto`.`dcc_chair_rto_last_date` IS NOT  NULL
                                        AND `tbl_doc_stat_rto`.`dcc_chair_rto_last_date` < NOW())  
                                    )  
                                GROUP BY `tbl_doc_stat`.`officeid`
                                ORDER BY `chair_count` DESC
                                    ");
                    while($r_ua_chair = mysqli_fetch_array($q_ua_chair, MYSQLI_ASSOC)){
                    $offname_chair = $r_ua_chair['officeName'];
                    $offid_chair   = $r_ua_chair['officeid'];
                    $chair_count   = intval($r_ua_chair['chair_count']);
                    ?>

                        <div class="dv_off_chair" style="cursor:pointer; margin-top: 5px; padding-left:40px;" ><span class="badge progress-bar-success money1"><?php print $chair_count; ?></span> 
                            <strong><a class="off_chair_link" a_chair_offid="<?php print $offid_chair; ?>" ><?php print $offname_chair; ?></a></strong>
                            <!--<strong><a id="alink-approval" href="ds_office_us.php?dsstat=N&officeid=<?php print $offid_chair.'&year='.$def_year; ?>" ><?php print $offname_chair; ?></a></strong>-->
                        </div>
                    
                        <div class="dv_off_chair_doc_list" id="a_chair_offid<?php print $offid_chair; ?>" style="cursor:pointer; margin-top: 5px; padding-left:40px; margin-right:40px;" >
                            
                            <?php
                            $q_ua_chair_doclist = mysqli_query($db," 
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
                                            DATEDIFF(`tbl_doc_stat_rto`.`dcc_chair_rto_last_date`,NOW()) AS `chair_tat`                                                                         
                                        FROM 
                                            `tbl_doc_stat` 
                                        INNER JOIN
                                            `tbl_office` ON `tbl_office`.`officeID` = `tbl_doc_stat`.`officeid`
                                        INNER JOIN
                                            `tbl_doc_stat_rto` ON `tbl_doc_stat`.`docstatid` = `tbl_doc_stat_rto`.`docstatid` 
                                        LEFT JOIN
                                            `tbl_dccmembers` ON `tbl_dccmembers`.`dccmemid` = `tbl_doc_stat`.`dcc_chair_id`                                                                                     
                                        WHERE  
                                            DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
                                            AND `tbl_doc_stat`.`officeid` = '$offid_chair'
                                            AND `tbl_doc_stat`.`status` = 'A' 
                                            AND 
                                            (
                                                (`tbl_doc_stat_rto`.`dcc_chair_rto_date_give` IS NOT NULL
                                                AND `tbl_doc_stat_rto`.`dcc_chair_rto_date_return` IS NOT  NULL
                                                AND `tbl_doc_stat_rto`.`dcc_chair_rto_last_date` IS NOT  NULL
                                                AND `tbl_doc_stat_rto`.`dcc_chair_rto_date_return` > `tbl_doc_stat_rto`.`dcc_chair_rto_last_date` ) OR

                                                (`tbl_doc_stat_rto`.`dcc_chair_rto_date_give` IS NOT NULL
                                                AND `tbl_doc_stat_rto`.`dcc_chair_rto_date_return` IS NULL
                                                AND `tbl_doc_stat_rto`.`dcc_chair_rto_last_date` IS NOT  NULL
                                                AND `tbl_doc_stat_rto`.`dcc_chair_rto_last_date` < NOW())  
                                            )  

                                        ORDER BY `tbl_doc_stat`.`userdate` DESC
                                    ");                                
                            ?>
                            <table border="1" style=" border-collapse:collapse; font-size:11px; font-family:Arial Narrow; " cellpadding="0" cellspacing="0"  >
                              <thead>
                                <tr>
                                    <th width="2%" >&nbsp;</th>
                                    <th width="5%" >Document ID #</th>
                                    <th width="15%" >Document Code</th>
                                    <th width="35%" >Document Title</th>
                                    <th width="5%" >Date of Submission</th>
                                    <th width="10%" >DCC Chair</th>
                                    <th width="5%" >Date Given</th>
                                    <th width="5%" >Last Date</th>
                                    <th width="5%" >&nbsp;</th>
                                    <th width="3%" >&nbsp;</th>
                                </tr>
                              </thead>
                              <tbody>
                                <?php

                                $ca_chair_count = 0;
                                $de_chair_count = 0;
                                $re_chair_count = 0;
                                $ne_chair_count = 0;

                                while($r_ua_chair_doclist = mysqli_fetch_array($q_ua_chair_doclist, MYSQLI_ASSOC)){
                                    $chair_stat    = $r_ua_chair_doclist['stat']; 
                                    $day_chair_tat = intval($r_ua_chair_doclist['chair_tat']);?>
                                    <tr>
                                        <td align="center" >
                                            <?php
                                                if($chair_stat == 'C'){ 
                                                    print '<span style="background:orange; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                    $ca_chair_count++; 
                                                }else if($chair_stat == 'D'){
                                                    print '<span style="background:#8e2626; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                    $de_chair_count++;                    
                                                }else if($chair_stat == 'R'){
                                                    print '<span style="background:pink; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                    $re_chair_count++;            
                                                }else if($chair_stat == 'N'){
                                                    print '<span style="background:#fff; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                    $ne_chair_count++;     
                                                }
                                            ?>                                            
                                        </td>
                                        <td><?php print $r_ua_chair_doclist['docno']; ?></td>
                                        <td><?php print $r_ua_chair_doclist['doccode']; ?></td>
                                        <td><?php print $r_ua_chair_doclist['doctitle']; ?></td>
                                        <td><?php print $r_ua_chair_doclist['datesubmit']; ?></td>
                                        <td><?php print $r_ua_chair_doclist['dcc_chair_name']; ?></td>
                                        <td><?php print $r_ua_chair_doclist['dcc_chair_date_given']; ?></td>
                                        <td><?php print $r_ua_chair_doclist['dcc_chair_last_date']; ?></td>
                                        <td><?php print '&nbsp;<span style="color:red;" >'.$day_chair_tat.' day(s) delayed.</span>'; ?></td>                                        
                                        <td align="center" ><a onclick="btn_details(<?php print $r_ua_chair_doclist['docstatid']; ?>)" title="view details" style="text-decoration:underline; color:blue; cursor:pointer;" >view</a></td>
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
                                        <div><strong><?php print $ne_chair_count; ?></strong></div>
                                        <div><strong><?php print $re_chair_count; ?></strong></div>
                                        <div><strong><?php print $ca_chair_count; ?></strong></div>
                                        <div><strong><?php print $de_chair_count; ?></strong></div>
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

                <div class="dv_qmr" style="cursor:pointer; margin-top: 5px; padding-left:20px;" ><span class="<?php print $badge_def_css_color_qm;?>"><?php print $sum_qmr_count; ?></span> QMR</div>               
            
                <?php
                if($sum_qmr_count > 0){

                    $q_ua_qmr = mysqli_query($db," 
                                SELECT 
                                    `tbl_doc_stat`.`officeid`,
                                    COUNT(`tbl_doc_stat`.`officeid`) AS `qmr_count`,
                                    `tbl_office`.`officeName`                              
                                FROM 
                                    `tbl_doc_stat` 
                                INNER JOIN
                                    `tbl_office` ON `tbl_office`.`officeID` = `tbl_doc_stat`.`officeid`
                                INNER JOIN
                                    `tbl_doc_stat_rto` ON `tbl_doc_stat`.`docstatid` = `tbl_doc_stat_rto`.`docstatid`                                    
                                WHERE  
                                    DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
                                    AND `tbl_doc_stat`.`status` = 'A' 
                                    AND 
                                    (
                                        (`tbl_doc_stat_rto`.`qmr_rto_date_give` IS NOT NULL
                                        AND `tbl_doc_stat_rto`.`qmr_rto_date_return` IS NOT NULL
                                        AND `tbl_doc_stat_rto`.`qmr_rto_last_date` IS NOT NULL
                                        AND `tbl_doc_stat_rto`.`qmr_rto_date_return` > `tbl_doc_stat_rto`.`qmr_rto_last_date`) OR

                                        (`tbl_doc_stat_rto`.`qmr_rto_date_give` IS NOT NULL
                                        AND `tbl_doc_stat_rto`.`qmr_rto_date_return` IS NULL
                                        AND `tbl_doc_stat_rto`.`qmr_rto_last_date` IS NOT NULL
                                        AND `tbl_doc_stat_rto`.`qmr_rto_last_date` < NOW())
                                    )                                

                                GROUP BY `tbl_doc_stat`.`officeid`
                                ORDER BY `qmr_count` DESC
                                    ");
                    while($r_ua_qmr = mysqli_fetch_array($q_ua_qmr, MYSQLI_ASSOC)){
                    $offname_qmr = $r_ua_qmr['officeName'];
                    $offid_qmr   = $r_ua_qmr['officeid'];
                    $qmr_count   = intval($r_ua_qmr['qmr_count']);
                    ?>

                        <div class="dv_off_qmr" style="cursor:pointer; margin-top: 5px; padding-left:40px;" ><span class="badge progress-bar-success money1"><?php print $qmr_count; ?></span> 
                            <strong><a class="off_qmr_link" a_qmr_offid="<?php print $offid_qmr; ?>" ><?php print $offname_qmr; ?></a></strong>
                            <!--<strong><a id="alink-approval" href="ds_office_us.php?dsstat=N&officeid=<?php print $offid_qmr.'&year='.$def_year; ?>" ><?php print $offname_qmr; ?></a></strong>-->
                        </div>

                        <div class="dv_off_qmr_doc_list" id="a_qmr_offid<?php print $offid_qmr; ?>" style="cursor:pointer; margin-top: 5px; padding-left:40px; margin-right:40px;" >
                            
                            <?php
                            $q_ua_qmr_doclist = mysqli_query($db," 
                                        SELECT 
                                            `tbl_doc_stat`.`docstatid`, 
                                            `tbl_doc_stat`.`docno`, 
                                            `tbl_doc_stat`.`doccode`, 
                                            `tbl_doc_stat`.`doctitle`,
                                            DATE_FORMAT(`tbl_doc_stat`.`datesubmit`,'%b-%d-%Y') AS `datesubmit`,
                                            `tbl_doc_stat`.`stat`,
                                            CONCAT(`tbl_dccmembers`.`fname`,' ',`tbl_dccmembers`.`mname`,' ',`tbl_dccmembers`.`lname`) AS `dcc_qmr_name`, 
                                            DATE_FORMAT(`tbl_doc_stat_rto`.`qmr_rto_date_give`,'%b-%d-%Y') AS `dcc_qmr_date_given`,
                                            DATE_FORMAT(`tbl_doc_stat_rto`.`qmr_rto_last_date`,'%b-%d-%Y') AS `dcc_qmr_last_date`, 
                                            DATEDIFF(`tbl_doc_stat_rto`.`qmr_rto_last_date`,NOW()) AS `qmr_tat`                                                                           
                                        FROM 
                                            `tbl_doc_stat` 
                                        INNER JOIN
                                            `tbl_office` ON `tbl_office`.`officeID` = `tbl_doc_stat`.`officeid`
                                        INNER JOIN
                                            `tbl_doc_stat_rto` ON `tbl_doc_stat`.`docstatid` = `tbl_doc_stat_rto`.`docstatid`  
                                        LEFT JOIN
                                            `tbl_dccmembers` ON `tbl_dccmembers`.`dccmemid` = `tbl_doc_stat`.`dcc_qmr_id`                                                                                     
                                        WHERE  
                                            DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
                                            AND `tbl_doc_stat`.`officeid` = '$offid_qmr'
                                            AND `tbl_doc_stat`.`status` = 'A' 
                                            AND 
                                            (
                                                (`tbl_doc_stat_rto`.`qmr_rto_date_give` IS NOT NULL
                                                AND `tbl_doc_stat_rto`.`qmr_rto_date_return` IS NOT NULL
                                                AND `tbl_doc_stat_rto`.`qmr_rto_last_date` IS NOT NULL
                                                AND `tbl_doc_stat_rto`.`qmr_rto_date_return` > `tbl_doc_stat_rto`.`qmr_rto_last_date`) OR

                                                (`tbl_doc_stat_rto`.`qmr_rto_date_give` IS NOT NULL
                                                AND `tbl_doc_stat_rto`.`qmr_rto_date_return` IS NULL
                                                AND `tbl_doc_stat_rto`.`qmr_rto_last_date` IS NOT NULL
                                                AND `tbl_doc_stat_rto`.`qmr_rto_last_date` < NOW())
                                            )                                
                                        ORDER BY `tbl_doc_stat`.`userdate` DESC
                                    ");                                
                            ?>
                            <table border="1" style=" border-collapse:collapse; font-size:11px; font-family:Arial Narrow; " cellpadding="0" cellspacing="0"  >
                              <thead>
                                <tr>
                                    <th width="2%" >&nbsp;</th>
                                    <th width="5%" >Document ID #</th>
                                    <th width="15%" >Document Code</th>
                                    <th width="35%" >Document Title</th>
                                    <th width="5%" >Date of Submission</th>
                                    <th width="10%" >QMR</th>
                                    <th width="5%" >Date Given</th>
                                    <th width="5%" >Last Date</th>
                                    <th width="5%" >&nbsp;</th>
                                    <th width="3%" >&nbsp;</th>
                                </tr>
                              </thead>
                              <tbody>
                                <?php

                                $ca_qmr_count = 0;
                                $de_qmr_count = 0;
                                $re_qmr_count = 0;
                                $ne_qmr_count = 0;

                                while($r_ua_qmr_doclist = mysqli_fetch_array($q_ua_qmr_doclist, MYSQLI_ASSOC)){
                                    $qmr_stat = $r_ua_qmr_doclist['stat']; 
                                    $day_qmr_tat = intval($r_ua_qmr_doclist['qmr_tat']);?>
                                    <tr>
                                        <td align="center" >
                                            <?php
                                                if($qmr_stat == 'C'){ 
                                                    print '<span style="background:orange; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                    $ca_qmr_count++; 
                                                }else if($qmr_stat == 'D'){
                                                    print '<span style="background:#8e2626; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                    $de_qmr_count++;                    
                                                }else if($qmr_stat == 'R'){
                                                    print '<span style="background:pink; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                    $re_qmr_count++;            
                                                }else if($qmr_stat == 'N'){
                                                    print '<span style="background:#fff; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                    $ne_qmr_count++;     
                                                }
                                            ?>                                            
                                        </td>
                                        <td><?php print $r_ua_qmr_doclist['docno']; ?></td>
                                        <td><?php print $r_ua_qmr_doclist['doccode']; ?></td>
                                        <td><?php print $r_ua_qmr_doclist['doctitle']; ?></td>
                                        <td><?php print $r_ua_qmr_doclist['datesubmit']; ?></td>
                                        <td><?php print $r_ua_qmr_doclist['dcc_qmr_name']; ?></td>
                                        <td><?php print $r_ua_qmr_doclist['dcc_qmr_date_given']; ?></td>
                                        <td><?php print $r_ua_qmr_doclist['dcc_qmr_last_date']; ?></td>
                                        <td><?php print '&nbsp;<span style="color:red;" >'.$day_qmr_tat.' day(s) delayed.</span>'; ?></td>                                        
                                        <td align="center" ><a onclick="btn_details(<?php print $r_ua_qmr_doclist['docstatid']; ?>)" title="view details" style="text-decoration:underline; color:blue; cursor:pointer;" >view</a></td>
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
                                        <div><strong><?php print $ne_qmr_count; ?></strong></div>
                                        <div><strong><?php print $re_qmr_count; ?></strong></div>
                                        <div><strong><?php print $ca_qmr_count; ?></strong></div>
                                        <div><strong><?php print $de_qmr_count; ?></strong></div>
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

                <div class="dv_apprvl" style="cursor:pointer; margin-top: 5px; padding-left:20px;" ><span class="<?php print $badge_def_css_color_ap; ?>"><?php print $sum_apprvl_count; ?></span> Approval</div>

                <?php
                if($sum_apprvl_count > 0){

                    $q_ua_apprvl = mysqli_query($db," 
                                SELECT 
                                    `tbl_doc_stat`.`officeid`,
                                    COUNT(`tbl_doc_stat`.`officeid`) AS `apprvl_count`,
                                    `tbl_office`.`officeName`                              
                                FROM 
                                    `tbl_doc_stat` 
                                INNER JOIN
                                    `tbl_office` ON `tbl_office`.`officeID` = `tbl_doc_stat`.`officeid`
                                INNER JOIN
                                    `tbl_doc_stat_rto` ON `tbl_doc_stat`.`docstatid` = `tbl_doc_stat_rto`.`docstatid`                                   
                                WHERE  
                                    DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
                                    AND `tbl_doc_stat`.`status` = 'A' 
                                    AND 
                                    (
                                        (`tbl_doc_stat_rto`.`approve_rto_date_give` IS NOT NULL
                                        AND `tbl_doc_stat_rto`.`approve_rto_date_return` IS NOT NULL
                                        AND `tbl_doc_stat_rto`.`approve_rto_last_date` IS NOT NULL
                                        AND `tbl_doc_stat_rto`.`approve_rto_date_return` > `tbl_doc_stat_rto`.`approve_rto_last_date`) OR

                                        (`tbl_doc_stat_rto`.`approve_rto_date_give` IS NOT NULL
                                        AND `tbl_doc_stat_rto`.`approve_rto_date_return` IS NULL
                                        AND `tbl_doc_stat_rto`.`approve_rto_last_date` IS NOT NULL
                                        AND `tbl_doc_stat_rto`.`approve_rto_last_date` < NOW())
                                    )
                                GROUP BY `tbl_doc_stat`.`officeid`
                                ORDER BY `apprvl_count` DESC
                                    ");
                    while($r_ua_apprvl = mysqli_fetch_array($q_ua_apprvl, MYSQLI_ASSOC)){
                    $offname_apprvl = $r_ua_apprvl['officeName'];
                    $offid_apprvl   = $r_ua_apprvl['officeid'];
                    $apprvl_count   = intval($r_ua_apprvl['apprvl_count']);
                    ?>

                        <div class="dv_off_apprvl" style="cursor:pointer; margin-top: 5px; padding-left:40px;" ><span class="badge progress-bar-success money1"><?php print $apprvl_count; ?></span> 
                            <strong><a class="off_apprvl_link" a_apprvl_offid="<?php print $offid_apprvl; ?>" ><?php print $offname_apprvl; ?></a></strong>
                            <!--<strong><a id="alink-approval" href="ds_office_us.php?dsstat=N&officeid=<?php print $offid_apprvl.'&year='.$def_year; ?>" ><?php print $offname_apprvl; ?></a></strong>-->
                        </div>
                        
                        <div class="dv_off_apprvl_doc_list" id="a_apprvl_offid<?php print $offid_apprvl; ?>" style="cursor:pointer; margin-top: 5px; padding-left:40px; margin-right:40px;" >
                            
                            <?php
                            $q_ua_apprvl_doclist = mysqli_query($db," 
                                        SELECT 
                                            `tbl_doc_stat`.`docstatid`, 
                                            `tbl_doc_stat`.`docno`, 
                                            `tbl_doc_stat`.`doccode`, 
                                            `tbl_doc_stat`.`doctitle`,
                                            DATE_FORMAT(`tbl_doc_stat`.`datesubmit`,'%b-%d-%Y') AS `datesubmit`,
                                            `tbl_doc_stat`.`stat`,
                                            CONCAT(`tbl_dccmembers`.`fname`,' ',`tbl_dccmembers`.`mname`,' ',`tbl_dccmembers`.`lname`) AS `dcc_apprvl_name`, 
                                            DATE_FORMAT(`tbl_doc_stat_rto`.`approve_rto_date_give`,'%b-%d-%Y') AS `dcc_apprvl_date_given`,
                                            DATE_FORMAT(`tbl_doc_stat_rto`.`approve_rto_last_date`,'%b-%d-%Y') AS `dcc_apprvl_last_date`, 
                                            DATEDIFF(`tbl_doc_stat_rto`.`approve_rto_last_date`,NOW()) AS `apprvl_tat`                                                                         
                                        FROM 
                                            `tbl_doc_stat` 
                                        INNER JOIN
                                            `tbl_office` ON `tbl_office`.`officeID` = `tbl_doc_stat`.`officeid`
                                        INNER JOIN
                                            `tbl_doc_stat_rto` ON `tbl_doc_stat`.`docstatid` = `tbl_doc_stat_rto`.`docstatid`
                                        LEFT JOIN
                                            `tbl_dccmembers` ON `tbl_dccmembers`.`dccmemid` = `tbl_doc_stat`.`dcc_approve_id`                                                                                          
                                        WHERE  
                                            DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
                                            AND `tbl_doc_stat`.`officeid` = '$offid_apprvl'
                                            AND `tbl_doc_stat`.`status` = 'A' 
                                            AND 
                                            (
                                                (`tbl_doc_stat_rto`.`approve_rto_date_give` IS NOT NULL
                                                AND `tbl_doc_stat_rto`.`approve_rto_date_return` IS NOT NULL
                                                AND `tbl_doc_stat_rto`.`approve_rto_last_date` IS NOT NULL
                                                AND `tbl_doc_stat_rto`.`approve_rto_date_return` > `tbl_doc_stat_rto`.`approve_rto_last_date`) OR

                                                (`tbl_doc_stat_rto`.`approve_rto_date_give` IS NOT NULL
                                                AND `tbl_doc_stat_rto`.`approve_rto_date_return` IS NULL
                                                AND `tbl_doc_stat_rto`.`approve_rto_last_date` IS NOT NULL
                                                AND `tbl_doc_stat_rto`.`approve_rto_last_date` < NOW())
                                            )
                                        ORDER BY `tbl_doc_stat`.`userdate` DESC
                                    ");                                
                            ?>
                            <table border="1" style=" border-collapse:collapse; font-size:11px; font-family:Arial Narrow; " cellpadding="0" cellspacing="0"  >
                              <thead>
                                <tr>
                                    <th width="2%" >&nbsp;</th>
                                    <th width="5%" >Document ID #</th>
                                    <th width="15%" >Document Code</th>
                                    <th width="35%" >Document Title</th>
                                    <th width="5%" >Date of Submission</th>
                                    <th width="10%" >Approval</th>
                                    <th width="5%" >Date Given</th>
                                    <th width="5%" >Last Date</th>
                                    <th width="5%" >&nbsp;</th>
                                    <th width="3%" >&nbsp;</th>
                                </tr>
                              </thead>
                              <tbody>
                                <?php

                                $ca_apprvl_count = 0;
                                $de_apprvl_count = 0;
                                $re_apprvl_count = 0;
                                $ne_apprvl_count = 0;

                                while($r_ua_apprvl_doclist = mysqli_fetch_array($q_ua_apprvl_doclist, MYSQLI_ASSOC)){
                                    $apprvl_stat    = $r_ua_apprvl_doclist['stat']; 
                                    $day_apprvl_tat = intval($r_ua_apprvl_doclist['apprvl_tat']); ?>
                                    <tr>
                                        <td align="center" >
                                            <?php
                                                if($apprvl_stat == 'C'){ 
                                                    print '<span style="background:orange; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                    $ca_apprvl_count++; 
                                                }else if($apprvl_stat == 'D'){
                                                    print '<span style="background:#8e2626; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                    $de_apprvl_count++;                    
                                                }else if($apprvl_stat == 'R'){
                                                    print '<span style="background:pink; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                    $re_apprvl_count++;            
                                                }else if($apprvl_stat == 'N'){
                                                    print '<span style="background:#fff; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                    $ne_apprvl_count++;     
                                                }
                                            ?>                                            
                                        </td>
                                        <td><?php print $r_ua_apprvl_doclist['docno']; ?></td>
                                        <td><?php print $r_ua_apprvl_doclist['doccode']; ?></td>
                                        <td><?php print $r_ua_apprvl_doclist['doctitle']; ?></td>
                                        <td><?php print $r_ua_apprvl_doclist['datesubmit']; ?></td>
                                        <td><?php print $r_ua_apprvl_doclist['dcc_apprvl_name']; ?></td>
                                        <td><?php print $r_ua_apprvl_doclist['dcc_apprvl_date_given']; ?></td>
                                        <td><?php print $r_ua_apprvl_doclist['dcc_apprvl_last_date']; ?></td>
                                        <td><?php print '&nbsp;<span style="color:red;" >'.$day_apprvl_tat.' day(s) delayed.</span>'; ?></td>
                                        <td align="center" ><a onclick="btn_details(<?php print $r_ua_apprvl_doclist['docstatid']; ?>)" title="view details" style="text-decoration:underline; color:blue; cursor:pointer;" >view</a></td>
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
                                        <div><strong><?php print $ne_apprvl_count; ?></strong></div>
                                        <div><strong><?php print $re_apprvl_count; ?></strong></div>
                                        <div><strong><?php print $ca_apprvl_count; ?></strong></div>
                                        <div><strong><?php print $de_apprvl_count; ?></strong></div>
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

            </div>

        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div>    
</body>
</html>
