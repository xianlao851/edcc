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
        window.open('ds_menu_office.php?cyear='+year,'_self');
    });
        
    /*
    $(".dv_off").on("click", function(){
        var dvoffbrk = $(this).attr('dvoffbrk');
        $('#'+dvoffbrk).toggle('fast');
    });


    $(".dv_off_brkdwn").hide();
    */

    $(".dv_new").on("click", function(){ $('.dv_off_new').toggle('fast'); $(".dv_off_new_doc_list").hide('fade'); });
    $(".dv_rev").on("click", function(){ $('.dv_off_rev').toggle('fast'); $(".dv_off_rev_doc_list").hide('fade'); });
    $(".dv_can").on("click", function(){ $('.dv_off_can').toggle('fast'); $(".dv_off_can_doc_list").hide('fade'); });
    $(".dv_del").on("click", function(){ $('.dv_off_del').toggle('fast'); $(".dv_off_del_doc_list").hide('fade'); });

    $(".off_new_link").on("click", function(){ 
        var a_new_offid = $(this).attr('a_new_offid');
        $('#a_new_offid'+a_new_offid).toggle('fast'); 
    });

    $(".off_rev_link").on("click", function(){ 
        var a_rev_offid = $(this).attr('a_rev_offid');
        $('#a_rev_offid'+a_rev_offid).toggle('fast'); 
    });

    $(".off_can_link").on("click", function(){ 
        var a_can_offid = $(this).attr('a_can_offid');
        $('#a_can_offid'+a_can_offid).toggle('fast'); 
    });

    $(".off_del_link").on("click", function(){ 
        var a_del_offid = $(this).attr('a_del_offid');
        $('#a_del_offid'+a_del_offid).toggle('fast'); 
    });

    $(".dv_off_new").hide();
	$(".dv_off_rev").hide();
    $(".dv_off_can").hide();
    $(".dv_off_del").hide();

    $(".dv_off_new_doc_list").hide();
    $(".dv_off_rev_doc_list").hide();
    $(".dv_off_can_doc_list").hide();
    $(".dv_off_del_doc_list").hide();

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

        $sql_date_concat = '';
        $sql_date_concat_stat = '';
    
        if(isset($cyear))
        $def_year = $cyear;  
        else
        $def_year = $year;
        ?>
        <div style="width:70%; margin:0 auto; " >
        <div class="contentPanel" style="margin-top:3px; padding:10px; border:1px solid #ccc; background:#fff; ">
            <div class="row">
              
               <div class="col-md-12" ><span style="font-size: 16px; font-weight: bold; ">DOCUMENT SUBMITTED SUMMARY</span></div>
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

                $sum_n_count = 0;
                $sum_r_count = 0;
                $sum_d_count = 0;
                $sum_c_count = 0;

                if($def_year == '2023'){

                    $sql_date_concat .= " DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '2023' AND DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y-%m-%d') > '2023-05-31' ";
                    $sql_date_concat_stat .= " DATE_FORMAT(`ds`.`userdate`, '%Y') = '2023' AND DATE_FORMAT(`ds`.`userdate`, '%Y-%m-%d') > '2023-05-31' ";

                }else{

                    $sql_date_concat .= " DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year' ";
                    $sql_date_concat_stat .= " DATE_FORMAT(`ds`.`userdate`, '%Y') = '$def_year' ";
                }
                

                $q_ds_sum = mysqli_query($db," 
                                SELECT 
                                    (SELECT COUNT(`ds`.`docstatid`) FROM `tbl_doc_stat` AS `ds` WHERE $sql_date_concat_stat AND `ds`.`status` = 'A' AND `ds`.`stat` = 'N') AS `n_count`,
                                    (SELECT COUNT(`ds`.`docstatid`) FROM `tbl_doc_stat` AS `ds` WHERE $sql_date_concat_stat AND `ds`.`status` = 'A' AND `ds`.`stat` = 'R') AS `r_count`,
                                    (SELECT COUNT(`ds`.`docstatid`) FROM `tbl_doc_stat` AS `ds` WHERE $sql_date_concat_stat AND `ds`.`status` = 'A' AND `ds`.`stat` = 'D') AS `d_count`,
                                    (SELECT COUNT(`ds`.`docstatid`) FROM `tbl_doc_stat` AS `ds` WHERE $sql_date_concat_stat AND `ds`.`status` = 'A' AND `ds`.`stat` = 'C') AS `c_count`                        
                                FROM 
                                    `tbl_doc_stat` 
                                WHERE  
                                    $sql_date_concat
                                    AND `tbl_doc_stat`.`status` = 'A'
                                LIMIT 1
                            ");

                $r_ds_sum = mysqli_fetch_array($q_ds_sum, MYSQLI_ASSOC);
                
                $sum_n_count = intval($r_ds_sum['n_count']);
                $sum_r_count = intval($r_ds_sum['r_count']);
                $sum_d_count = intval($r_ds_sum['d_count']);
                $sum_c_count = intval($r_ds_sum['c_count']);
                ?>

                <div class="dv_new" style="cursor:pointer; margin-top: 5px; padding-left:20px;" ><span class="badge progress-bar-default money1"><?php print $sum_n_count; ?></span> New</div>
                
                <?php
                if($sum_n_count > 0){

                    $q_ua_new = mysqli_query($db," 
                                SELECT 
                                    `tbl_doc_stat`.`officeid`,
                                    COUNT(`tbl_doc_stat`.`officeid`) AS `new_count`,
                                    `tbl_office`.`officeName`                              
                                FROM 
                                    `tbl_doc_stat` 
                                INNER JOIN
                                    `tbl_office` ON `tbl_office`.`officeID` = `tbl_doc_stat`.`officeid`
                                WHERE  
                                    $sql_date_concat
                                    AND `tbl_doc_stat`.`stat` = 'N'
                                    AND `tbl_doc_stat`.`status` = 'A' 
                                GROUP BY `tbl_doc_stat`.`officeid`
                                ORDER BY `new_count` DESC
                                    ");
                    while($r_ua_new = mysqli_fetch_array($q_ua_new, MYSQLI_ASSOC)){
                    $offname_new = $r_ua_new['officeName'];
                    $offid_new   = $r_ua_new['officeid'];
                    $new_count = intval($r_ua_new['new_count']);
                    ?>

                        <div class="dv_off_new" style="cursor:pointer; margin-top: 5px; padding-left:40px;" ><span class="badge progress-bar-default money1"><?php print $new_count; ?></span> 
                            <strong><a class="off_new_link" a_new_offid="<?php print $offid_new; ?>" ><?php print $offname_new; ?></a></strong>
                        </div>

                        <div class="dv_off_new_doc_list" id="a_new_offid<?php print $offid_new; ?>" style="cursor:pointer; margin-top: 5px; padding-left:40px; margin-right:40px;" >
                            
                            <?php
                            $q_new_doclist = mysqli_query($db," 
                                        SELECT 
                                            `tbl_doc_stat`.`docstatid`, 
                                            `tbl_doc_stat`.`docno`, 
                                            `tbl_doc_stat`.`doccode`, 
                                            `tbl_doc_stat`.`doctitle`,
                                            DATE_FORMAT(`tbl_doc_stat`.`datesubmit`,'%b-%d-%Y') AS `datesubmit`,
                                            `tbl_doc_stat`.`stat`                             
                                        FROM 
                                            `tbl_doc_stat` 
                                        INNER JOIN
                                            `tbl_office` ON `tbl_office`.`officeID` = `tbl_doc_stat`.`officeid`
                                        INNER JOIN
                                            `tbl_document_filehisto` ON `tbl_document_filehisto`.`docstatid` =  `tbl_doc_stat`.`docstatid` AND `tbl_document_filehisto`.`status` IN ('P','A')                                          
                                        WHERE  
                                            $sql_date_concat
                                            AND `tbl_doc_stat`.`officeid` = '$offid_new'
                                            AND `tbl_doc_stat`.`status` = 'A' 
                                            AND `tbl_doc_stat`.`stat` = 'N'
                                        ORDER BY `userdate` DESC
                                    ");                                
                            ?>
                            <table border="1" style=" border-collapse:collapse; font-size:11px; font-family:Arial Narrow; " cellpadding="0" cellspacing="0"  >
                              <thead>
                                <tr>
                                    <th width="2%" >&nbsp;</th>
                                    <th width="4%" >Document ID #</th>
                                    <th width="11%" >Document Code</th>
                                    <th width="25%" >Document Title</th>
                                    <th width="4%" >Date of Submission</th>
                                    <th width="3%" >&nbsp;</th>
                                </tr>
                              </thead>
                              <tbody>
                                <?php

                                $ca_new_count = 0;
                                $de_new_count = 0;
                                $re_new_count = 0;
                                $ne_new_count = 0;

                                while($r_new_doclist = mysqli_fetch_array($q_new_doclist, MYSQLI_ASSOC)){
                                    $new_stat = $r_new_doclist['stat'];?>
                                    <tr>
                                        <td align="center" >
                                            <?php
                                                if($new_stat == 'C'){ 
                                                    print '<span style="background:orange; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                    $ca_new_count++; 
                                                }else if($new_stat == 'D'){
                                                    print '<span style="background:#8e2626; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                    $de_new_count++;                    
                                                }else if($new_stat == 'R'){
                                                    print '<span style="background:pink; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                    $re_new_count++;            
                                                }else if($new_stat == 'N'){
                                                    print '<span style="background:#fff; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                    $ne_new_count++;     
                                                }
                                            ?>                                            
                                        </td>
                                        <td><?php print $r_new_doclist['docno']; ?></td>
                                        <td><?php print $r_new_doclist['doccode']; ?></td>
                                        <td><?php print $r_new_doclist['doctitle']; ?></td>
                                        <td><?php print $r_new_doclist['datesubmit']; ?></td>
                                        <td align="center" ><a onclick="btn_details(<?php print $r_new_doclist['docstatid']; ?>)" title="view details" style="text-decoration:underline; color:blue; cursor:pointer;" >view</a></td>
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
                                        <div><strong><?php print $ne_new_count; ?></strong></div>
                                        <div><strong><?php print $re_new_count; ?></strong></div>
                                        <div><strong><?php print $ca_new_count; ?></strong></div>
                                        <div><strong><?php print $de_new_count; ?></strong></div>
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

                <div class="dv_rev" style="cursor:pointer; margin-top: 5px; padding-left:20px;" ><span class="badge progress-bar-info money1"><?php print $sum_r_count; ?></span> Revision</div>
                
                <?php
                if($sum_r_count > 0){

                    $q_ua_rev = mysqli_query($db," 
                                SELECT 
                                    `tbl_doc_stat`.`officeid`,
                                    COUNT(`tbl_doc_stat`.`officeid`) AS `rev_count`,
                                    `tbl_office`.`officeName`                              
                                FROM 
                                    `tbl_doc_stat` 
                                INNER JOIN
                                    `tbl_office` ON `tbl_office`.`officeID` = `tbl_doc_stat`.`officeid`
                                WHERE  
                                    $sql_date_concat
                                    AND `tbl_doc_stat`.`stat` = 'R'
                                    AND `tbl_doc_stat`.`status` = 'A' 
                                GROUP BY `tbl_doc_stat`.`officeid`
                                ORDER BY `rev_count` DESC
                                    ");
                    while($r_ua_rev = mysqli_fetch_array($q_ua_rev, MYSQLI_ASSOC)){
                    $offname_rev = $r_ua_rev['officeName'];
                    $offid_rev   = $r_ua_rev['officeid'];
                    $rev_count = intval($r_ua_rev['rev_count']);
                    ?>

                        <div class="dv_off_rev" style="cursor:pointer; margin-top: 5px; padding-left:40px;" ><span class="badge progress-bar-info money1"><?php print $rev_count; ?></span> 
                            <strong><a class="off_rev_link" a_rev_offid="<?php print $offid_rev; ?>" ><?php print $offname_rev; ?></a></strong>
                        </div>

                        <div class="dv_off_rev_doc_list" id="a_rev_offid<?php print $offid_rev; ?>" style="cursor:pointer; margin-top: 5px; padding-left:40px; margin-right:40px;" >
                            
                            <?php
                            $q_rev_doclist = mysqli_query($db," 
                                        SELECT 
                                            `tbl_doc_stat`.`docstatid`, 
                                            `tbl_doc_stat`.`docno`, 
                                            `tbl_doc_stat`.`doccode`, 
                                            `tbl_doc_stat`.`doctitle`,
                                            DATE_FORMAT(`tbl_doc_stat`.`datesubmit`,'%b-%d-%Y') AS `datesubmit`,
                                            `tbl_doc_stat`.`stat`                             
                                        FROM 
                                            `tbl_doc_stat` 
                                        INNER JOIN
                                            `tbl_office` ON `tbl_office`.`officeID` = `tbl_doc_stat`.`officeid`
                                        INNER JOIN
                                            `tbl_document_filehisto` ON `tbl_document_filehisto`.`docstatid` =  `tbl_doc_stat`.`docstatid` AND `tbl_document_filehisto`.`status` IN ('P','A')                                             
                                        WHERE  
                                            $sql_date_concat
                                            AND `tbl_doc_stat`.`officeid` = '$offid_rev'
                                            AND `tbl_doc_stat`.`status` = 'A' 
                                            AND `tbl_doc_stat`.`stat` = 'R'
                                        ORDER BY `userdate` DESC
                                    ");                                
                            ?>
                            <table border="1" style=" border-collapse:collapse; font-size:11px; font-family:Arial Narrow; " cellpadding="0" cellspacing="0"  >
                              <thead>
                                <tr>
                                    <th width="2%" >&nbsp;</th>
                                    <th width="4%" >Document ID #</th>
                                    <th width="11%" >Document Code</th>
                                    <th width="25%" >Document Title</th>
                                    <th width="4%" >Date of Submission</th>
                                    <th width="3%" >&nbsp;</th>
                                </tr>
                              </thead>
                              <tbody>
                                <?php

                                $ca_rev_count = 0;
                                $de_rev_count = 0;
                                $re_rev_count = 0;
                                $ne_rev_count = 0;

                                while($r_rev_doclist = mysqli_fetch_array($q_rev_doclist, MYSQLI_ASSOC)){
                                    $rev_stat = $r_rev_doclist['stat'];?>
                                    <tr>
                                        <td align="center" >
                                            <?php
                                                if($rev_stat == 'C'){ 
                                                    print '<span style="background:orange; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                    $ca_rev_count++; 
                                                }else if($rev_stat == 'D'){
                                                    print '<span style="background:#8e2626; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                    $de_rev_count++;                    
                                                }else if($rev_stat == 'R'){
                                                    print '<span style="background:pink; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                    $re_rev_count++;            
                                                }else if($rev_stat == 'N'){
                                                    print '<span style="background:#fff; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                    $ne_rev_count++;     
                                                }
                                            ?>                                            
                                        </td>
                                        <td><?php print $r_rev_doclist['docno']; ?></td>
                                        <td><?php print $r_rev_doclist['doccode']; ?></td>
                                        <td><?php print $r_rev_doclist['doctitle']; ?></td>
                                        <td><?php print $r_rev_doclist['datesubmit']; ?></td>
                                        <td align="center" ><a onclick="btn_details(<?php print $r_rev_doclist['docstatid']; ?>)" title="view details" style="text-decoration:underline; color:blue; cursor:pointer;" >view</a></td>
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
                                        <div><strong><?php print $ne_rev_count; ?></strong></div>
                                        <div><strong><?php print $re_rev_count; ?></strong></div>
                                        <div><strong><?php print $ca_rev_count; ?></strong></div>
                                        <div><strong><?php print $de_rev_count; ?></strong></div>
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

                <div class="dv_can" style="cursor:pointer; margin-top: 5px; padding-left:20px;" ><span class="badge progress-bar-warning money1"><?php print $sum_c_count; ?></span> Cancellation</div>
               
                <?php
                if($sum_c_count > 0){

                    $q_ua_ca = mysqli_query($db," 
                                SELECT 
                                    `tbl_doc_stat`.`officeid`,
                                    COUNT(`tbl_doc_stat`.`officeid`) AS `ca_count`,
                                    `tbl_office`.`officeName`                              
                                FROM 
                                    `tbl_doc_stat` 
                                INNER JOIN
                                    `tbl_office` ON `tbl_office`.`officeID` = `tbl_doc_stat`.`officeid`
                                WHERE  
                                    $sql_date_concat
                                    AND `tbl_doc_stat`.`stat` = 'C'
                                    AND `tbl_doc_stat`.`status` = 'A' 
                                GROUP BY `tbl_doc_stat`.`officeid`
                                ORDER BY `ca_count` DESC
                                    ");
                    while($r_ua_ca = mysqli_fetch_array($q_ua_ca, MYSQLI_ASSOC)){
                    $offname_ca = $r_ua_ca['officeName'];
                    $offid_ca   = $r_ua_ca['officeid'];
                    $ca_count = intval($r_ua_ca['ca_count']);
                    ?>
                        <div class="dv_off_can" style="cursor:pointer; margin-top: 5px; padding-left:40px;" ><span class="badge progress-bar-warning money1"><?php print $ca_count; ?></span> 
                            <strong><a class="off_can_link" a_can_offid="<?php print $offid_ca; ?>" ><?php print $offname_ca; ?></a></strong>
                        </div>

                        <div class="dv_off_can_doc_list" id="a_can_offid<?php print $offid_ca; ?>" style="cursor:pointer; margin-top: 5px; padding-left:40px; margin-right:40px;" >
                            
                            <?php
                            $q_can_doclist = mysqli_query($db," 
                                        SELECT 
                                            `tbl_doc_stat`.`docstatid`, 
                                            `tbl_doc_stat`.`docno`, 
                                            `tbl_doc_stat`.`doccode`, 
                                            `tbl_doc_stat`.`doctitle`,
                                            DATE_FORMAT(`tbl_doc_stat`.`datesubmit`,'%b-%d-%Y') AS `datesubmit`,
                                            `tbl_doc_stat`.`stat`                             
                                        FROM 
                                            `tbl_doc_stat` 
                                        INNER JOIN
                                            `tbl_office` ON `tbl_office`.`officeID` = `tbl_doc_stat`.`officeid`
                                        WHERE  
                                            $sql_date_concat
                                            AND `tbl_doc_stat`.`officeid` = '$offid_ca'
                                            AND `tbl_doc_stat`.`status` = 'A' 
                                            AND `tbl_doc_stat`.`stat` = 'C'
                                        ORDER BY `userdate` DESC
                                    ");                                
                            ?>
                            <table border="1" style=" border-collapse:collapse; font-size:11px; font-family:Arial Narrow; " cellpadding="0" cellspacing="0"  >
                              <thead>
                                <tr>
                                    <th width="2%" >&nbsp;</th>
                                    <th width="4%" >Document ID #</th>
                                    <th width="11%" >Document Code</th>
                                    <th width="25%" >Document Title</th>
                                    <th width="4%" >Date of Submission</th>
                                    <th width="3%" >&nbsp;</th>
                                </tr>
                              </thead>
                              <tbody>
                                <?php

                                $ca_can_count = 0;
                                $de_can_count = 0;
                                $re_can_count = 0;
                                $ne_can_count = 0;

                                while($r_can_doclist = mysqli_fetch_array($q_can_doclist, MYSQLI_ASSOC)){
                                    $can_stat = $r_can_doclist['stat']; ?>
                                    <tr>
                                        <td align="center" >
                                            <?php
                                                if($can_stat == 'C'){ 
                                                    print '<span style="background:orange; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                    $ca_can_count++; 
                                                }else if($can_stat == 'D'){
                                                    print '<span style="background:#8e2626; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                    $de_can_count++;                    
                                                }else if($can_stat == 'R'){
                                                    print '<span style="background:pink; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                    $re_can_count++;            
                                                }else if($can_stat == 'N'){
                                                    print '<span style="background:#fff; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                    $ne_can_count++;     
                                                }
                                            ?>                                            
                                        </td>
                                        <td><?php print $r_can_doclist['docno']; ?></td>
                                        <td><?php print $r_can_doclist['doccode']; ?></td>
                                        <td><?php print $r_can_doclist['doctitle']; ?></td>
                                        <td><?php print $r_can_doclist['datesubmit']; ?></td>
                                        <td align="center" ><a onclick="btn_details(<?php print $r_can_doclist['docstatid']; ?>)" title="view details" style="text-decoration:underline; color:blue; cursor:pointer;" >view</a></td>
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
                                        <div><strong><?php print $ne_can_count; ?></strong></div>
                                        <div><strong><?php print $re_can_count; ?></strong></div>
                                        <div><strong><?php print $ca_can_count; ?></strong></div>
                                        <div><strong><?php print $de_can_count; ?></strong></div>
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

                <div class="dv_del" style="cursor:pointer; margin-top: 5px; padding-left:20px;" ><span class="badge progress-bar-danger money1"><?php print $sum_d_count; ?></span> Deletion</div>

                <?php
                if($sum_d_count > 0){

                    $q_ua_del = mysqli_query($db," 
                                SELECT 
                                    `tbl_doc_stat`.`officeid`,
                                    COUNT(`tbl_doc_stat`.`officeid`) AS `del_count`,
                                    `tbl_office`.`officeName`                              
                                FROM 
                                    `tbl_doc_stat` 
                                INNER JOIN
                                    `tbl_office` ON `tbl_office`.`officeID` = `tbl_doc_stat`.`officeid`
                                WHERE  
                                    $sql_date_concat
                                    AND `tbl_doc_stat`.`stat` = 'D'
                                    AND `tbl_doc_stat`.`status` = 'A' 
                                GROUP BY `tbl_doc_stat`.`officeid`
                                ORDER BY `del_count` DESC
                                    ");
                    while($r_ua_del = mysqli_fetch_array($q_ua_del, MYSQLI_ASSOC)){
                    $offname_del = $r_ua_del['officeName'];
                    $offid_del   = $r_ua_del['officeid'];
                    $del_count = intval($r_ua_del['del_count']);
                    ?>
                        <div class="dv_off_del" style="cursor:pointer; margin-top: 5px; padding-left:40px;" ><span class="badge progress-bar-danger money1"><?php print $del_count; ?></span> 
                            <strong><a class="off_del_link" a_del_offid="<?php print $offid_del; ?>" ><?php print $offname_del; ?></a></strong>
                        </div>

                        <div class="dv_off_del_doc_list" id="a_del_offid<?php print $offid_del; ?>" style="cursor:pointer; margin-top: 5px; padding-left:40px; margin-right:40px;" >
                            
                            <?php
                            $q_del_doclist = mysqli_query($db," 
                                        SELECT 
                                            `tbl_doc_stat`.`docstatid`, 
                                            `tbl_doc_stat`.`docno`, 
                                            `tbl_doc_stat`.`doccode`, 
                                            `tbl_doc_stat`.`doctitle`,
                                            DATE_FORMAT(`tbl_doc_stat`.`datesubmit`,'%b-%d-%Y') AS `datesubmit`,
                                            `tbl_doc_stat`.`stat`                             
                                        FROM 
                                            `tbl_doc_stat` 
                                        INNER JOIN
                                            `tbl_office` ON `tbl_office`.`officeID` = `tbl_doc_stat`.`officeid`
                                        WHERE  
                                            $sql_date_concat
                                            AND `tbl_doc_stat`.`officeid` = '$offid_del'
                                            AND `tbl_doc_stat`.`status` = 'A' 
                                            AND `tbl_doc_stat`.`stat` = 'D'
                                        ORDER BY `userdate` DESC
                                    ");                                
                            ?>
                            <table border="1" style=" border-collapse:collapse; font-size:11px; font-family:Arial Narrow; " cellpadding="0" cellspacing="0"  >
                              <thead>
                                <tr>
                                    <th width="2%" >&nbsp;</th>
                                    <th width="4%" >Document ID #</th>
                                    <th width="11%" >Document Code</th>
                                    <th width="25%" >Document Title</th>
                                    <th width="4%" >Date of Submission</th>
                                    <th width="3%" >&nbsp;</th>
                                </tr>
                              </thead>
                              <tbody>
                                <?php

                                $ca_del_count = 0;
                                $de_del_count = 0;
                                $re_del_count = 0;
                                $ne_del_count = 0;

                                while($r_del_doclist = mysqli_fetch_array($q_del_doclist, MYSQLI_ASSOC)){
                                    $del_stat = $r_del_doclist['stat']; ?>
                                    <tr>
                                        <td align="center" >
                                            <?php
                                                if($del_stat == 'C'){ 
                                                    print '<span style="background:orange; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                    $ca_del_count++; 
                                                }else if($del_stat == 'D'){
                                                    print '<span style="background:#8e2626; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                    $de_del_count++;                    
                                                }else if($del_stat == 'R'){
                                                    print '<span style="background:pink; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                    $re_del_count++;            
                                                }else if($del_stat == 'N'){
                                                    print '<span style="background:#fff; border:1px solid; " >&nbsp; &nbsp;</span>';
                                                    $ne_del_count++;     
                                                }
                                            ?>                                            
                                        </td>
                                        <td><?php print $r_del_doclist['docno']; ?></td>
                                        <td><?php print $r_del_doclist['doccode']; ?></td>
                                        <td><?php print $r_del_doclist['doctitle']; ?></td>
                                        <td><?php print $r_del_doclist['datesubmit']; ?></td>
                                        <td align="center" ><a onclick="btn_details(<?php print $r_del_doclist['docstatid']; ?>)" title="view details" style="text-decoration:underline; color:blue; cursor:pointer;" >view</a></td>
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
                                        <div><strong><?php print $ne_del_count; ?></strong></div>
                                        <div><strong><?php print $re_del_count; ?></strong></div>
                                        <div><strong><?php print $ca_del_count; ?></strong></div>
                                        <div><strong><?php print $de_del_count; ?></strong></div>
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
