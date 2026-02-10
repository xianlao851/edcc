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

    $(".dv_off").on("click", function(){ 
        var offid = $(this).attr('offid');
        $('#dv_offid_'+offid).toggle('fast'); 
    });

	$(".dv_dcc_doc_list").hide();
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
              
               <div class="col-md-12" ><span style="font-size: 16px; font-weight: bold; ">COMPLETED DOCUMENT</span></div>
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

                $doc_count = 0;

                $qcmpltd_offlist = mysqli_query($db," 
                                SELECT 
                                    COUNT(`tbl_doc_stat`.`docstatid`) AS `doc_count`,
                                    `tbl_doc_stat`.`officeid`,
                                    `tbl_office`.`officeName`                               
                                FROM 
                                    `tbl_doc_stat` 
                                INNER JOIN
                                    `tbl_office` ON `tbl_office`.`officeID` = `tbl_doc_stat`.`officeid`                                    
                                WHERE  
                                    DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
                                    AND `tbl_doc_stat`.`status` = 'A'
                                    AND `tbl_doc_stat`.`dcc_mem_date_give` IS NOT NULL 
                                    AND `tbl_doc_stat`.`dcc_mem_date_return` IS NOT NULL 
                                    AND `tbl_doc_stat`.`dcc_chair_give` IS NOT NULL 
                                    AND `tbl_doc_stat`.`dcc_chair_return`IS NOT NULL 
                                    AND `tbl_doc_stat`.`qmr_date_give` IS NOT NULL 
                                    AND `tbl_doc_stat`.`qmr_date_return` IS NOT NULL 
                                    AND `tbl_doc_stat`.`approve_date_give` IS NOT NULL 
                                    AND `tbl_doc_stat`.`approve_date_return` IS NOT NULL 
                                GROUP BY `tbl_doc_stat`.`officeid`
                                ORDER BY `doc_count` DESC
                            ");

                while($rcmpltd_offlist = mysqli_fetch_array($qcmpltd_offlist, MYSQLI_ASSOC)){
                    $doc_count = intval($rcmpltd_offlist['doc_count']);
                    $offlist_id     = $rcmpltd_offlist['officeid']; 
                    $offlistname   = $rcmpltd_offlist['officeName']; 

                    $ca_mem_count = 0;
                    $de_mem_count = 0;
                    $re_mem_count = 0;
                    $ne_mem_count = 0;
                    ?>

                    <div class="dv_off" offid = "<?php print $offlist_id; ?>"  style="cursor:pointer; margin-top: 5px; padding-left:20px;" ><span class="badge progress-bar-success money1"><?php print $doc_count; ?></span> <?php print $offlistname; ?></div>

                            <div class="dv_dcc_doc_list" id="dv_offid_<?php print $offlist_id; ?>" style="cursor:pointer; margin-top: 5px; padding-left:40px; margin-right:40px;" >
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
                                    $qofflist_doc = mysqli_query($db," 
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
                                                        AND `tbl_doc_stat`.`status` = 'A'
                                                        AND `tbl_doc_stat`.`officeid` = '$offlist_id'
                                                        AND `tbl_doc_stat`.`dcc_mem_date_give` IS NOT NULL 
                                                        AND `tbl_doc_stat`.`dcc_mem_date_return` IS NOT NULL 
                                                        AND `tbl_doc_stat`.`dcc_chair_give` IS NOT NULL 
                                                        AND `tbl_doc_stat`.`dcc_chair_return`IS NOT NULL 
                                                        AND `tbl_doc_stat`.`qmr_date_give` IS NOT NULL 
                                                        AND `tbl_doc_stat`.`qmr_date_return` IS NOT NULL 
                                                        AND `tbl_doc_stat`.`approve_date_give` IS NOT NULL 
                                                        AND `tbl_doc_stat`.`approve_date_return` IS NOT NULL 
                                                    
                                                ");
                                    while($rofflist_doc = mysqli_fetch_array($qofflist_doc, MYSQLI_ASSOC)){
                                        $mem_stat = $rofflist_doc['stat']; ?>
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
                                            <td><?php print $rofflist_doc['docno']; ?></td>
                                            <td><?php print $rofflist_doc['doccode']; ?></td>
                                            <td><?php print $rofflist_doc['doctitle']; ?></td>
                                            <td><?php print $rofflist_doc['datesubmit']; ?></td>
                                            <td align="center" ><a onclick="btn_details(<?php print $rofflist_doc['docstatid']; ?>)" title="view details" style="text-decoration:underline; color:blue; cursor:pointer;" >view</a></td>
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
                }?>


            </div>

        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div>    
</body>
</html>
