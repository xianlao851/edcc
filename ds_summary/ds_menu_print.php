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
              
               <div class="col-md-12" ><span style="font-size: 16px; font-weight: bold; ">DOCUMENT FOR PRINTING</span></div>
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

                $badge_def_css_color_ne = "badge progress-bar-danger money1";
                $badge_def_css_color_re = "badge progress-bar-danger money1";
                $badge_def_css_color_ca = "badge progress-bar-danger money1";
                $badge_def_css_color_de = "badge progress-bar-danger money1";

                $sum_n_count = 0;
                $sum_r_count = 0;
                $sum_d_count = 0;
                $sum_c_count = 0;

                $new_count = 0;
                $rev_count = 0;
                $can_count = 0;
                $del_count = 0;

                $qua = mysqli_query($db," 
                                SELECT 

                                    (SELECT 
                                        COUNT(`ds`.`docstatid`)                               
                                    FROM 
                                        `tbl_doc_stat` AS `ds`
                                    INNER JOIN
                                        `tbl_document_filehisto` ON `tbl_document_filehisto`.`docstatid` =  `ds`.`docstatid` AND `tbl_document_filehisto`.`status` IN ('P','A')                                         
                                    WHERE 
                                        DATE_FORMAT(`ds`.`userdate`, '%Y') = '$def_year' 
                                        AND `ds`.`status` = 'A' 
                                        AND `ds`.`stat` = 'N'
                                        AND `ds`.`dcc_chair_return` IS NOT NULL) AS `n_count`,

                                    (SELECT 
                                        COUNT(`ds`.`docstatid`)                                
                                    FROM                                     
                                        `tbl_doc_stat` AS `ds`
                                    INNER JOIN
                                        `tbl_document_filehisto` ON `tbl_document_filehisto`.`docstatid` =  `ds`.`docstatid` AND `tbl_document_filehisto`.`status` IN ('P','A')                                         
                                    WHERE 
                                        DATE_FORMAT(`ds`.`userdate`, '%Y') = '$def_year' 
                                        AND `ds`.`status` = 'A' 
                                        AND `ds`.`stat` = 'R'
                                        AND `ds`.`dcc_chair_return` IS NOT NULL) AS `r_count`,

                                    (SELECT 
                                        COUNT(`ds`.`docstatid`)                                 
                                    FROM 
                                        `tbl_doc_stat` AS `ds`
                                    WHERE 
                                        DATE_FORMAT(`ds`.`userdate`, '%Y') = '$def_year' 
                                        AND `ds`.`status` = 'A' 
                                        AND `ds`.`stat` = 'C'
                                        AND `ds`.`dcc_chair_return` IS NOT NULL) AS `c_count`,

                                    (SELECT 
                                        COUNT(`ds`.`docstatid`)                                 
                                    FROM 
                                        `tbl_doc_stat` AS `ds`
                                    WHERE 
                                        DATE_FORMAT(`ds`.`userdate`, '%Y') = '$def_year' 
                                        AND `ds`.`status` = 'A' 
                                        AND `ds`.`stat` = 'D'
                                        AND `ds`.`dcc_chair_return` IS NOT NULL) AS `d_count`

                                FROM 
                                    `tbl_doc_stat` 
                                WHERE  
                                    DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
                                    AND `tbl_doc_stat`.`status` = 'A'
                                LIMIT 1
                            ");

                $rua = mysqli_fetch_array($qua, MYSQLI_ASSOC);

                $sum_n_count = intval($rua['n_count']);
                $sum_r_count = intval($rua['r_count']);
                $sum_c_count = intval($rua['c_count']);
                $sum_d_count = intval($rua['d_count']);

                $sum_n_count > 0 ? $badge_def_css_color_ne = 'badge progress-bar-success money1' : '';
                $sum_r_count > 0 ? $badge_def_css_color_re = 'badge progress-bar-success money1' : '';
                $sum_c_count > 0 ? $badge_def_css_color_ca = 'badge progress-bar-success money1' : '';
                $sum_d_count > 0 ? $badge_def_css_color_de = 'badge progress-bar-success money1' : '';

                ?>

                <div class="dv_new" style="cursor:pointer; margin-top: 5px; padding-left:20px;" ><span class="<?php print $badge_def_css_color_ne;?>"><?php print $sum_n_count; ?></span> New</div>
                
                <?php
                if($sum_n_count > 0){

                    $q_new =  mysqli_query($db," 
                                SELECT 
                                    `tbl_doc_stat`.`officeid`,
                                    COUNT(`tbl_doc_stat`.`officeid`) AS `new_count`,
                                    `tbl_office`.`officeName`                              
                                FROM 
                                    `tbl_doc_stat` 
                                INNER JOIN
                                    `tbl_office` ON `tbl_office`.`officeID` = `tbl_doc_stat`.`officeid`
                                INNER JOIN
                                    `tbl_document_filehisto` ON `tbl_document_filehisto`.`docstatid` =  `tbl_doc_stat`.`docstatid` AND `tbl_document_filehisto`.`status` IN ('P','A')                                     
                                WHERE  
                                    DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year' 
                                    AND `tbl_doc_stat`.`status` = 'A' 
                                    AND `tbl_doc_stat`.`stat` = 'N'
                                    AND `tbl_doc_stat`.`dcc_chair_return` IS NOT NULL

                                GROUP BY `tbl_doc_stat`.`officeid`
                                ORDER BY `new_count` DESC
                                    ");
                    while($r_new = mysqli_fetch_array($q_new, MYSQLI_ASSOC)){
                    $offname_new = $r_new['officeName'];
                    $offid_new   = $r_new['officeid'];
                    $new_count   = intval($r_new['new_count']);
                    ?>

                        <div class="dv_off_new" style="cursor:pointer; margin-top: 5px; padding-left:40px;" ><span class="badge progress-bar-success money1"><?php print $new_count; ?></span> 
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
                                            DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
                                            AND `tbl_doc_stat`.`officeid` = '$offid_new'
                                            AND `tbl_doc_stat`.`status` = 'A' 
                                            AND `tbl_doc_stat`.`stat` = 'N'
                                            AND `tbl_doc_stat`.`dcc_chair_return` IS NOT NULL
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
                                        <td align="center" ><a role="button" class="btn btn-success btn-xs" href="../dcrrf/viewdcrrf.php?docstatid=<?php print $r_new_doclist['docstatid']; ?>" ><span class="glyphicon glyphicon-print" ></span></a></td>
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

                <div class="dv_rev" style="cursor:pointer; margin-top: 5px; padding-left:20px;" ><span class="<?php print $badge_def_css_color_re;?>"><?php print $sum_r_count; ?></span> Revision</div>

                <?php
                if($sum_r_count > 0){

                    $q_rev = mysqli_query($db," 
                                SELECT 
                                    `tbl_doc_stat`.`officeid`,
                                    COUNT(`tbl_doc_stat`.`officeid`) AS `rev_count`,
                                    `tbl_office`.`officeName`                              
                                FROM 
                                    `tbl_doc_stat` 
                                INNER JOIN
                                    `tbl_office` ON `tbl_office`.`officeID` = `tbl_doc_stat`.`officeid`
                                INNER JOIN
                                    `tbl_document_filehisto` ON `tbl_document_filehisto`.`docstatid` =  `tbl_doc_stat`.`docstatid` AND `tbl_document_filehisto`.`status` IN ('P','A')                                     
                                WHERE  
                                    DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year' 
                                    AND `tbl_doc_stat`.`status` = 'A' 
                                    AND `tbl_doc_stat`.`stat` = 'R'
                                    AND `tbl_doc_stat`.`dcc_chair_return` IS NOT NULL
                                GROUP BY `tbl_doc_stat`.`officeid`
                                ORDER BY `rev_count` DESC
                                    ");
                    while($r_rev = mysqli_fetch_array($q_rev, MYSQLI_ASSOC)){
                    $offname_rev = $r_rev['officeName'];
                    $offid_rev   = $r_rev['officeid'];
                    $rev_count   = intval($r_rev['rev_count']);
                    ?>

                        <div class="dv_off_rev" style="cursor:pointer; margin-top: 5px; padding-left:40px;" ><span class="badge progress-bar-success money1"><?php print $rev_count; ?></span> 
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
                                            DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
                                            AND `tbl_doc_stat`.`officeid` = '$offid_rev'
                                            AND `tbl_doc_stat`.`status` = 'A' 
                                            AND `tbl_doc_stat`.`stat` = 'R'
                                            AND `tbl_doc_stat`.`dcc_chair_return` IS NOT NULL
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
                                        <td align="center" ><a role="button" class="btn btn-success btn-xs" href="../dcrrf/viewdcrrf.php?docstatid=<?php print $r_rev_doclist['docstatid']; ?>" ><span class="glyphicon glyphicon-print" ></span></a></td>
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

                <div class="dv_can" style="cursor:pointer; margin-top: 5px; padding-left:20px;" ><span class="<?php print $badge_def_css_color_ca;?>"><?php print $sum_c_count; ?></span> Cancellation</div>               
            
                <?php
                if($sum_c_count > 0){

                    $q_can = mysqli_query($db," 
                                SELECT 
                                    `tbl_doc_stat`.`officeid`,
                                    COUNT(`tbl_doc_stat`.`officeid`) AS `can_count`,
                                    `tbl_office`.`officeName`                              
                                FROM 
                                    `tbl_doc_stat` 
                                INNER JOIN
                                    `tbl_office` ON `tbl_office`.`officeID` = `tbl_doc_stat`.`officeid`
                                WHERE  
                                    DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
                                    AND `tbl_doc_stat`.`status` = 'A' 
                                    AND `tbl_doc_stat`.`stat` = 'R'
                                    AND `tbl_doc_stat`.`dcc_chair_return` IS NOT NULL
                                GROUP BY `tbl_doc_stat`.`officeid`
                                ORDER BY `can_count` DESC
                                    ");
                    while($r_can = mysqli_fetch_array($q_can, MYSQLI_ASSOC)){
                    $offname_can = $r_can['officeName'];
                    $offid_can   = $r_can['officeid'];
                    $can_count   = intval($r_can['can_count']);
                    ?>

                        <div class="dv_off_can" style="cursor:pointer; margin-top: 5px; padding-left:40px;" ><span class="badge progress-bar-success money1"><?php print $can_count; ?></span> 
                            <strong><a class="off_can_link" a_can_offid="<?php print $offid_can; ?>" ><?php print $offname_can; ?></a></strong>
                        </div>

                        <div class="dv_off_can_doc_list" id="a_can_offid<?php print $offid_can; ?>" style="cursor:pointer; margin-top: 5px; padding-left:40px; margin-right:40px;" >
                            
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
                                            DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
                                            AND `tbl_doc_stat`.`officeid` = '$offid_can'
                                            AND `tbl_doc_stat`.`status` = 'A' 
                                            AND `tbl_doc_stat`.`stat` = 'C'
                                            AND `tbl_doc_stat`.`dcc_chair_return` IS NOT NULL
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
                                        <td align="center" ><a role="button" class="btn btn-success btn-xs" href="../dcrrf/viewdcrrf.php?docstatid=<?php print $r_can_doclist['docstatid']; ?>" ><span class="glyphicon glyphicon-print" ></span></a></td>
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

                <div class="dv_del" style="cursor:pointer; margin-top: 5px; padding-left:20px;" ><span class="<?php print $badge_def_css_color_de; ?>"><?php print $sum_d_count; ?></span> Deletion</div>

                <?php
                if($sum_d_count > 0){

                    $q_del = mysqli_query($db," 
                                SELECT 
                                    `tbl_doc_stat`.`officeid`,
                                    COUNT(`tbl_doc_stat`.`officeid`) AS `del_count`,
                                    `tbl_office`.`officeName`                              
                                FROM 
                                    `tbl_doc_stat` 
                                INNER JOIN
                                    `tbl_office` ON `tbl_office`.`officeID` = `tbl_doc_stat`.`officeid`
                                WHERE  
                                    DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
                                    AND `tbl_doc_stat`.`status` = 'A' 
                                    AND `tbl_doc_stat`.`stat` = 'D'
                                    AND `tbl_doc_stat`.`dcc_chair_return` IS NOT NULL

                                GROUP BY `tbl_doc_stat`.`officeid`
                                ORDER BY `del_count` DESC
                                    ");
                    while($r_del = mysqli_fetch_array($q_del, MYSQLI_ASSOC)){
                    $offname_del = $r_del['officeName'];
                    $offid_del   = $r_del['officeid'];
                    $del_count   = intval($r_del['del_count']);
                    ?>

                        <div class="dv_off_del" style="cursor:pointer; margin-top: 5px; padding-left:40px;" ><span class="badge progress-bar-success money1"><?php print $del_count; ?></span> 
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
                                            DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
                                            AND `tbl_doc_stat`.`officeid` = '$offid_del'
                                            AND `tbl_doc_stat`.`status` = 'A' 
                                            AND `tbl_doc_stat`.`stat` = 'D'
                                            AND `tbl_doc_stat`.`dcc_chair_return` IS NOT NULL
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
                                        <td align="center" ><a role="button" class="btn btn-success btn-xs" href="../dcrrf/viewdcrrf.php?docstatid=<?php print $r_del_doclist['docstatid']; ?>" ><span class="glyphicon glyphicon-print" ></span></a></td>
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

            </div>

        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div>    
</body>
</html>
