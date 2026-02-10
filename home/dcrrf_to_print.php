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

<link rel="stylesheet" href="../bootstrap/dist/css/bootstrap-select.css">
<script src="../bootstrap/dist/js/bootstrap-select.js"></script>

<link rel="stylesheet"  href="../css/pagination.css" />   
<link rel="stylesheet"  href="../css/list_table.css" /> 
<link rel="stylesheet"  href="../css/lower_nav.css" />     
    
<script type="text/javascript" >
$(document).ready(function(){

    $('.selectpicker show-tick form-control').selectpicker();

    $('select#slct_office').on('change', function(){

        var offid = $(this).val();
        var loader = $(".view_office").html('<div style="padding:5px;" ><label style="color:#2c2c2c;" >Loading...</label></div>');
        
        $.ajax({
            type: "GET",
            cache : false,
            url: 'list_pagination.php',
            data: { slct_office:offid },
            dataType:"html"
        }).done(function(response){
            clearTimeout(setTimeout(loader, 10000));
            $(".content_list").animate({ scrollTop: 0 }, 0);
            $('html, body').animate({ scrollTop: 0 }, 0);
            $(".content_list").html(response);//.fadeIn('slow');   
        });         
        
    });  

    //$("#mod_ua").modal({ backdrop: 'static', keyboard: false });
	
});
   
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
    $officeid = $_SESSION['officeid'];
    ?>
    
    <div class="mainPanel" style="width:100%;" >
        <?php include '../header3.php'; ?>
        <div style="width:70%; margin:0 auto; " >

        <div class="contentPanel" style="margin-top:3px; padding:10px; border:1px solid #ccc; background:#fff; ">
            <input type="hidden" id="offid" name="offid" value="<?php print $officeid; ?>" />
            <div style="margin-bottom:5px;" >
            	<div style="float:left; font-weight: bold; font-size: 16px; text-align: center " >DCRRF Ready for Printing</div>
                <div style="float:right;" >
                    <select id="slct_office" class="selectpicker show-tick form-control" <?php $_SESSION['roleid'] != '1' ? print 'disabled' : ''; ?>  data-width="500px" data-live-search="true" >
                    <option value="0" >-- ALL OFFICE --</option>
                    <?php
                    $qoffice = mysqli_query($db," SELECT `officeID` , `officeName` FROM `tbl_office` ORDER BY `officeName` ASC ");
                    while($roffice = mysqli_fetch_array($qoffice, MYSQLI_ASSOC)){?>
                        <option value="<?php print $roffice['officeID']; ?>" <?php $officeid == $roffice['officeID'] ? print 'selected' : ''; ?> ><?php print $roffice['officeName']; ?></option>
                    <?php    
                    }?>                                            
                    </select>
                </div>
                
                <div style="clear: both;" ></div>
            </div>

            <div class="content_list" >
			    <table>
			      <thead>
			        <tr>
			          <th width="12%" >&nbsp;</th>
			          <th width="47%" >Document Title</th>
			          <th width="15%" >Document No.</th>
			          <th width="10%" >Document Type</th>
			          <th width="11%" >Date Requested</th>
			          <th width="5%" >&nbsp;</th>    
			        </tr>
			      </thead>
			    <tbody>
			    <?php

			    $qdcrrf = mysqli_query($db,
			    "   SELECT  
			                `tbl_doc_stat`.`docstatid`, 
			                `tbl_doc_stat`.`docid`, 
			                `tbl_doc_stat`.`doccode`, 
			                `tbl_doc_stat`.`doctitle`,
			                `tbl_doc_stat`.`manualtitle`,
			                DATE_FORMAT(`tbl_doc_stat`.`datesubmit`,'%M %d, %Y') AS `datesubmit`,
			                DATE_FORMAT(`tbl_doc_stat`.`datesubmit`,'%Y') AS `year_datesubmit`,
			                `tbl_doc_stat`.`status`,
			                `tbl_doc_stat`.`stat`,
			                `tbl_doctype`.`doctypename`
			        FROM 
			        	`tbl_doc_stat`
			        INNER JOIN
			        	`tbl_doctype` ON `tbl_doctype`.`doctypeid` = `tbl_doc_stat`.`doctypeid`
			        WHERE 
				 		`tbl_doc_stat`.`officeid` = '$officeid'
				        AND `tbl_doc_stat`.`dcc_mem_date_return`IS NOT NULL 
				        AND `tbl_doc_stat`.`dcc_chair_return`IS NOT NULL 
				        AND `tbl_doc_stat`.`qmr_date_return`IS NULL 
				        AND `tbl_doc_stat`.`approve_date_return`IS NULL 
				        AND DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') IN ('2023','2024','2025')
				        AND `tbl_doc_stat`.`status` = 'A'  
			   
			        ORDER BY `tbl_doc_stat`.`docstatid` DESC ");
			    if(mysqli_num_rows($qdcrrf) > 0){
			    	while($rowList = mysqli_fetch_array($qdcrrf, MYSQLI_ASSOC)){
			        
				        $docstatid = $rowList['docstatid']; 
				        $docid     = $rowList['docid']; 
				        $doccode   = $rowList['doccode']; 
				        $mantitle  = $rowList['manualtitle']; 
				        $doctitle  = $rowList['doctitle']; 
				        $reqdate   = $rowList['datesubmit'];
				        $year_datesub = $rowList['year_datesubmit'];
				        $doctypename = $rowList['doctypename']; 
				        
				        ?>
			                <tr>
			                    <td>
			                    <?php 
			                    if($rowList['stat'] == 'N')
			                        print 'New'; 
			                    else if($rowList['stat'] == 'R')
			                        print 'Revision'; 
			                    else if($rowList['stat'] == 'D')
			                        print 'Deletion'; 
			                    else if($rowList['stat'] == 'C')
			                        print 'Cancelled';                     
			                    ?></td>
			                    <td><?php print $doctitle; ($rowList['status'] == 'D') ? print '&nbsp;<span style="color:red;" >(Deleted by DCC)</span>' : ''; ?></td>
			                    <td><?php print $doccode; ?></td>
			                    <td><?php print $doctypename; ?></td>
			                    <td><?php print $reqdate; ?></td>
			                    <td style="padding:5px;" >
			                    <a href="../dcrrf/printDCRRFRORM.php?docstatid=<?php print $docstatid; ?>" title="print" style="cursor:pointer;" target="_blank" <?php (intval($year_datesub) <= 2024) ? print 'class="btn btn-success btn-sm disabled-link"' : print 'class="btn btn-success btn-sm"'; ?> ><span class="glyphicon glyphicon-print" ></span> Print</a>
			                    </td>
			                </tr>   
			    <?php  
			    	}
				}
			    if(mysqli_num_rows($qdcrrf) == 0){?>
			        <tr><td colspan="7" style="padding:5px; color:red; " >No record found...</td></tr>
			    <?php
			    }?>
			    </tbody>			
			</table>            	        	
            </div>
           
        </div>

        <?php include '../footer.php'; ?>    
        </div>      
    </div>

</body>
</html>


