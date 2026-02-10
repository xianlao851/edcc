<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

include '../connect.php';
extract($_GET); 

//MODES

/*
dcc_sec_mem_assign
dcc_sec_chair_assign
dcc_sec_qmr_assign
dcc_sec_apprvl_assign

dcc_sec_mem_ur_date
dcc_sec_chair_ur_date
dcc_sec_qmr_ur_date
dcc_sec_apprvl_ur_date

rto_mem_ur_date
rto_chair_ur_date
rto_qmr_ur_date
rto_apprvl_ur_date
*/

if(!isset($dcc_mode))
$dcc_mode = '';


$dcc_mem     = 'disabled';
$dcc_mem_rto = 'disabled';
$dcc_chair   = 'disabled';
$dcc_chair_rto    = 'disabled';
$dcc_qmr          = 'disabled';
$dcc_qmr_rto      = 'disabled';
$dcc_approval     = 'disabled';
$dcc_approval_rto = 'disabled';

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>e-DCC | Edit Document Status</title>     
<link rel="icon" href="../icons/mmmh.png">

<link rel="stylesheet"  href="../css/navigation_header.css" />       
<script type="text/javascript" src="../js/jquery-1.11.3.min.js"></script>
    
<script type="text/javascript"  src="../bootstrap/js/bootstrap.js"></script>
<link rel="stylesheet"  href="../bootstrap/css/bootstrap.css" />    
<link rel="stylesheet"  href="../css/pagination.css" />      
<link rel="stylesheet"  href="../css/lower_nav.css" />       


<script type="text/javascript">

$(document).ready(function(){

    /*
    var dcc_mode = $('input#dcc_mode').val();
    
    if(dcc_mode == 'dcc_sec_mem_assign' || dcc_mode == 'dcc_sec_mem_ur_date')
    else if(dcc_mode == 'dcc_sec_chair_assign' || dcc_mode == 'dcc_sec_chair_ur_date')
    else if(dcc_mode == 'dcc_sec_qmr_assign' || dcc_mode == 'dcc_sec_qmr_ur_date')
    else if(dcc_mode == 'dcc_sec_apprvl_assign' || dcc_mode == 'dcc_sec_apprvl_ur_date') 
    else if(dcc_mode == 'rto_mem_ur_date')
    else if(dcc_mode == 'rto_chair_ur_date')
    else if(dcc_mode == 'rto_qmr_ur_date')
    else if(dcc_mode == 'rto_apprvl_ur_date')
    */
    
    var activeElement = document.getElementsByClassName("dv_dcc_sec_active"); 
    if(activeElement)
    activeElement[0].scrollIntoView({behavior: "smooth",block: "center"});
    
    $('select#scltdoctype').on('change', function(){
        n_doctypeid = $(this).val();
        $('input#doctypeid').val(n_doctypeid); 

        if(parseInt($(this).val()) == 3){
            $('tr#tr_interface').show();
        }else{
            $('tr#tr_interface').hide();
        }

    }); 


    $('button#btn_assign_dccmem').on("click", function(){

        var docstatid    = $('input#docstatid').val();    
        var slct_dcc_mem = $('select#slct_dcc_mem').val();  

        var dcc_mem_date_give = $('input#dcc_mem_date_give').val(); 
        var dcc_mem_last_date = $('input#dcc_mem_last_date').val(); 

        if(slct_dcc_mem == '0'){
            alert('DCC Member is required!');
        }else if(dcc_mem_date_give == ''){
            alert('Date Given is required!');
        }else if(dcc_mem_last_date == ''){
            alert('Last Date is required!');
        }else{

            $.ajax({
                type: "POST",
                url: 'assign_dcc_mem_exec.php',
                cache:false,            
                data: {docstatid:docstatid, dccmemid:slct_dcc_mem, mem_date_give:dcc_mem_date_give, mem_last_date:dcc_mem_last_date },
                dataType:"text"
            }).done(function(response){
     
                alert('DCC Member has been successfully assigned!');
                window.open(window.location.href,'_self');   

            });  

        }

    });  

    $('button#btn_dccmem_return').on("click", function(){

        var docstatid       = $('input#docstatid').val();    
        var mem_date_return = $('input#dcc_mem_date_return').val(); 

        if(mem_date_return == ''){
            alert('Return Date is required!');
        }else{
            
            $.ajax({
                type: "POST",
                url: 'dcc_mem_return_date_exec.php',
                cache:false,            
                data: {docstatid:docstatid, mem_date_return:mem_date_return },
                dataType:"text"
            }).done(function(response){
     
                alert('Return Date has been successfully saved!');
                window.open(window.location.href,'_self');   

            }); 


        }


    });
    

    $('button#btn_dccmem_ur').on("click", function(){

        var docstatid  = $('input#docstatid').val();  
        var rto_dcc_mem_date_return = $('input#rto_dcc_mem_date_return').val();  

        if(rto_dcc_mem_date_return == ''){
            alert('Date Returned is required!');
        }else{

            $.ajax({
                type: "POST",
                url: 'ur_dcc_mem_date_exec.php',
                cache:false,            
                data: {docstatid:docstatid, rto_dcc_mem_date_return:rto_dcc_mem_date_return },
                dataType:"text"
            }).done(function(response){
     
                alert('DCC Member has been successfully assigned!');
                window.open(window.location.href,'_self');   

            });  

        }

    }); 


    $('button#btn_assign_dccchair').on("click", function(){

        var docstatid    = $('input#docstatid').val();    
        var slct_dcc_chair = $('select#slct_dcc_chair').val();  

        var dcc_chair_date_give = $('input#dcc_chair_date_give').val(); 
        var dcc_chair_last_date = $('input#dcc_chair_last_date').val(); 

        if(slct_dcc_chair == '0'){
            alert('DCC Member is required!');
        }else if(dcc_chair_date_give == ''){
            alert('Date Given is required!');
        }else if(dcc_chair_last_date == ''){
            alert('Last Date is required!');
        }else{

            $.ajax({
                type: "POST",
                url: 'assign_dcc_chair_exec.php',
                cache:false,            
                data: {docstatid:docstatid, dccchairid:slct_dcc_chair, chair_date_give:dcc_chair_date_give, chair_last_date:dcc_chair_last_date },
                dataType:"text"
            }).done(function(response){
     
                alert('DCC Member has been successfully assigned!');
                window.open(window.location.href,'_self');   

            });  

        }

    });


    $('button#btn_dccchair_return').on("click", function(){

        var docstatid         = $('input#docstatid').val();    
        var chair_date_return = $('input#dcc_chair_date_return').val(); 

        if(chair_date_return == ''){
            alert('Return Date is required!');
        }else{

            $.ajax({
                type: "POST",
                url: 'dcc_chair_return_date_exec.php',
                cache:false,            
                data: {docstatid:docstatid, chair_date_return:chair_date_return },
                dataType:"text"
            }).done(function(response){
                //alert(response);
                alert('Return Date has been successfully saved!');
                window.open(window.location.href,'_self');   

            });  


        }


    });


    $('button#btn_dccchair_ur').on("click", function(){

        var docstatid  = $('input#docstatid').val();  
        var rto_dcc_chair_date_return = $('input#rto_dcc_chair_date_return').val();  

        if(rto_dcc_chair_date_return == ''){
            alert('Date Returned is required!');
        }else{

            $.ajax({
                type: "POST",
                url: 'ur_dcc_chair_date_exec.php',
                cache:false,            
                data: {docstatid:docstatid, rto_dcc_chair_date_return:rto_dcc_chair_date_return },
                dataType:"text"
            }).done(function(response){
     
                alert('DCC Member has been successfully assigned!');
                window.open(window.location.href,'_self');   

            });  

        }

    }); 
        


    $('button#btn_assign_dccqmr').on("click", function(){

        var docstatid    = $('input#docstatid').val();    
        var slct_dcc_qmr = $('select#slct_dcc_qmr').val();  

        var dcc_qmr_date_give = $('input#qmr_date_give').val(); 
        var dcc_qmr_last_date = $('input#dcc_qmr_last_date').val(); 

        if(slct_dcc_qmr == '0'){
            alert('QMR is required!');
        }else if(dcc_qmr_date_give == ''){
            alert('Date Given is required!');
        }else if(dcc_qmr_last_date == ''){
            alert('Last Date is required!');
        }else{

            $.ajax({
                type: "POST",
                url: 'assign_dcc_qmr_exec.php',
                cache:false,            
                data: {docstatid:docstatid, dccqmrid:slct_dcc_qmr, qmr_date_give:dcc_qmr_date_give, qmr_last_date:dcc_qmr_last_date },
                dataType:"text"
            }).done(function(response){
     
                alert('QMR has been successfully assigned!');
                window.open(window.location.href,'_self');   

            });  

        }

    });


    $('button#btn_dccqmr_return').on("click", function(){

        var docstatid       = $('input#docstatid').val();    
        var qmr_date_return = $('input#qmr_date_return').val(); 

        if(qmr_date_return == ''){
            alert('Return Date is required!');
        }else{

            $.ajax({
                type: "POST",
                url: 'dcc_qmr_return_date_exec.php',
                cache:false,            
                data: {docstatid:docstatid, qmr_date_return:qmr_date_return },
                dataType:"text"
            }).done(function(response){
                //alert(response);
                alert('Return Date has been successfully saved!');
                window.open(window.location.href,'_self');   

            });  


        }


    });


    $('button#btn_dccqmr_ur').on("click", function(){

        var docstatid  = $('input#docstatid').val();  
        var rto_dcc_qmr_date_return = $('input#rto_qmr_date_return').val();  

        if(rto_dcc_qmr_date_return == ''){
            alert('Date Returned is required!');
        }else{

            $.ajax({
                type: "POST",
                url: 'ur_dcc_qmr_date_exec.php',
                cache:false,            
                data: {docstatid:docstatid, rto_dcc_qmr_date_return:rto_dcc_qmr_date_return },
                dataType:"text"
            }).done(function(response){
     
                alert('Return Date has been successfully saved!');
                window.open(window.location.href,'_self');   

            });  

        }

    }); 


    $('button#btn_assign_dccapprvl').on("click", function(){

        var docstatid    = $('input#docstatid').val();    
        var slct_dcc_apprv = $('select#slct_dcc_apprv').val();  
        var dcc_apprvl_date_give = $('input#approve_date_give').val(); 

        if(slct_dcc_qmr == '0'){
            alert('Approval is required!');
        }else if(dcc_apprvl_date_give == ''){
            alert('Date Given is required!');
        }else{

            $.ajax({
                type: "POST",
                url: 'assign_dcc_apprvl_exec.php',
                cache:false,            
                data: {docstatid:docstatid, dccapprvlid:slct_dcc_apprv, apprvl_date_give:dcc_apprvl_date_give },
                dataType:"text"
            }).done(function(response){
     
                alert('Approval has been successfully assigned!');
                window.open(window.location.href,'_self');   

            });  

        }

    });

    $('button#btn_dccapprvl_return').on("click", function(){

        var docstatid       = $('input#docstatid').val();    
        var approve_date_return = $('input#approve_date_return').val(); 

        if(qmr_date_return == ''){
            alert('Return Date is required!');
        }else{

            $.ajax({
                type: "POST",
                url: 'dcc_apprvl_return_date_exec.php',
                cache:false,            
                data: {docstatid:docstatid, approve_date_return:approve_date_return },
                dataType:"text"
            }).done(function(response){
                //alert(response);
                alert('Return Date has been successfully saved!');
                window.open(window.location.href,'_self');   

            });  


        }

    });


    $('button#btn_dccqpprvl_ur').on("click", function(){

        var docstatid  = $('input#docstatid').val();  
        var rto_approve_date_return = $('input#rto_approve_date_return').val();  

        if(rto_approve_date_return == ''){
            alert('Date Returned is required!');
        }else{

            $.ajax({
                type: "POST",
                url: 'ur_dcc_apprvl_date_exec.php',
                cache:false,            
                data: {docstatid:docstatid, rto_approve_date_return:rto_approve_date_return },
                dataType:"text"
            }).done(function(response){
     
                alert('Return Date has been successfully saved!');
                window.open(window.location.href,'_self');   

            });  

        }

    }); 

    
    /*
    $('#btn_back').on("click", function(){

        var hid_page   = $('#hid_page').val();
        var hid_year   = $('#hid_year').val();

        var loc = $('input#loc').val();

        if(loc != ''){
            window.open(decodeURIComponent($('input#loc').val()),'_self');
        }else{
           window.open('/','_self'); 
        }
    
    });
    */


});

function btn_back(){

        var hid_page   = $('#hid_page').val();
        var hid_year   = $('#hid_year').val();

        var loc = $('input#loc').val();

        if(loc != ''){
            window.open(decodeURIComponent($('input#loc').val()),'_self');
        }else{
           window.open('/','_self'); 
        }

}



function isWhitespaceOrEmpty(text) {
   return !/[^\s]/.test(text);
}   


</script> 

<style>

.flname, .frmname{
    width: 100%;
}

.flremarks, .frmremarks{
    width: 100%;
}


div.dv_dcc_sec_active{
    margin-top:5px; 
    padding: 3px; 
    background-color: #f5e0c4; 
    border:1px solid #e8c89e;
}

div.dv_dcc_sec_inactive{
    margin-top:5px; 
    padding: 3px; 
    background-color: #ededed; 
    border:1px solid #ccc;
}

div.dcc_bb_color_active{
    margin: 0px 0px 5px 0px; 
    border-bottom: 1px solid #e8c89e; 
    color:#b85906;
}

div.dcc_bb_color_inactive{
    margin: 0px 0px 5px 0px; 
    border-bottom: 1px solid #ccc; 
    color:#b85906;
}





</style>

</head>

    
<body style="margin:0; padding:0; font-family:Arial; font-size:12px; background:#F5F5F5; " >

    <div class="mainPanel" style="width:100%;" >
        <?php include '../header3.php'; ?>

        <div style="width:70%; margin:0 auto; " >
            
        <?php

        $userid = $_SESSION['userid'];
        $quser  = mysqli_query($db," SELECT CONCAT(`fname`,' ',`mname`,' ',`lname`) AS `user_fullname` FROM `tbl_user` WHERE `userid` = '$userid' ");
        $ruser  = mysqli_fetch_array($quser, MYSQLI_ASSOC);
        $user_fullname = $ruser['user_fullname'];

        $qdocstat = mysqli_query($db," 

        SELECT 
            `tbl_doc_stat`.`docstatid`,
            `tbl_doc_stat`.`docid`,
            `tbl_doc_stat`.`doctypeid`,
            IFNULL((SELECT `tbl_category`.`catname` FROM `tbl_category` WHERE `tbl_category`.`catid` = `tbl_doc_stat`.`catid`),`tbl_doc_stat`.`category`) AS `category`,
            `tbl_doc_stat`.`officeid`,
            `tbl_doc_stat`.`docno`,
            `tbl_doc_stat`.`doccode`,
            `tbl_doc_stat`.`doctitle`,
            `tbl_doc_stat`.`manualtitle`,
            `tbl_doc_stat`.`author`,
            `tbl_doc_stat`.`noOfRev`,
            `tbl_doc_stat`.`initiator`,
            `tbl_doc_stat`.`det_of_req`,
            `tbl_doc_stat`.`justification`,
            `tbl_doc_stat`.`datesubmit`,

            `tbl_doc_stat`.`dccmemid`,
            `tbl_doc_stat`.`dcc_mem_date_give`,
            `tbl_doc_stat`.`dcc_mem_date_return`,
            `tbl_doc_stat`.`dcc_mem_last_date`,
            DATEDIFF(`tbl_doc_stat`.`dcc_mem_last_date`, NOW()) AS `dcc_mem_tat`,
            DATEDIFF(`tbl_doc_stat`.`dcc_mem_last_date`,`tbl_doc_stat`.`dcc_mem_date_return`) AS `dcc_mem_ret_tat`,

            `tbl_doc_stat`.`dcc_chair_id`,
            `tbl_doc_stat`.`dcc_chair_give`,
            `tbl_doc_stat`.`dcc_chair_return`,
            `tbl_doc_stat`.`dcc_chair_last_date`,
            DATEDIFF(`tbl_doc_stat`.`dcc_chair_last_date`, NOW()) AS `dcc_chair_tat`,
            DATEDIFF(`tbl_doc_stat`.`dcc_chair_last_date`,`tbl_doc_stat`.`dcc_chair_return`) AS `dcc_chair_ret_tat`,

            `tbl_doc_stat`.`dcc_qmr_id`,
            `tbl_doc_stat`.`qmr_name`,
            `tbl_doc_stat`.`qmr_date_give`,
            `tbl_doc_stat`.`qmr_date_return`,
            `tbl_doc_stat`.`dcc_qmr_last_date`,
            DATEDIFF(`tbl_doc_stat`.`dcc_qmr_last_date`, NOW()) AS `dcc_qmr_tat`,
            DATEDIFF(`tbl_doc_stat`.`dcc_qmr_last_date`,`tbl_doc_stat`.`qmr_date_return`) AS `dcc_qmr_ret_tat`,

            `tbl_doc_stat`.`dcc_approve_id`,
            `tbl_doc_stat`.`approve_name`,
            `tbl_doc_stat`.`approve_date_give`,
            `tbl_doc_stat`.`approve_date_return`,

            `tbl_doc_stat`.`is_date_retroactive`,
            `tbl_doc_stat`.`state_evid`,
            `tbl_doc_stat`.`doc_amend_prep_date`,
            `tbl_doc_stat`.`doc_hist_log_date`,
            `tbl_doc_stat`.`masterdate`,
            `tbl_doc_stat`.`doc_upload_date`,

            `tbl_doc_stat`.`stat`,
            `tbl_doc_stat`.`userid`,

            `tbl_doc_stat_rto`.`dcc_mem_rto_date_give`,
            `tbl_doc_stat_rto`.`dcc_mem_rto_date_return`,
            DATEDIFF(`tbl_doc_stat_rto`.`dcc_mem_rto_last_date`, NOW()) AS `date_rto_mem_tat`,
            DATEDIFF(`tbl_doc_stat_rto`.`dcc_mem_rto_last_date`,`tbl_doc_stat_rto`.`dcc_mem_rto_date_return`) AS `dcc_mem_ret_rto_tat`, 
            `tbl_doc_stat_rto`.`dcc_mem_rto_reason`,
            `tbl_doc_stat_rto`.`dcc_mem_rto_last_date`,
            `tbl_doc_stat_rto`.`dcc_mem_rto_type`,
            `tbl_doc_stat_rto`.`dcc_mem_nc`,
            `tbl_doc_stat_rto`.`dcc_mem_esig`,

            `tbl_doc_stat_rto`.`dcc_chair_rto_date_give`,
            `tbl_doc_stat_rto`.`dcc_chair_rto_date_return`,
            DATEDIFF(`tbl_doc_stat_rto`.`dcc_chair_rto_last_date`, NOW()) AS `date_rto_chair_tat`,  
            DATEDIFF(`tbl_doc_stat_rto`.`dcc_chair_rto_last_date`,`tbl_doc_stat_rto`.`dcc_chair_rto_date_return`) AS `dcc_chair_ret_rto_tat`,
            `tbl_doc_stat_rto`.`dcc_chair_rto_reason`,  
            `tbl_doc_stat_rto`.`dcc_chair_rto_last_date`,
            `tbl_doc_stat_rto`.`dcc_chair_rto_type`,
            `tbl_doc_stat_rto`.`dcc_chair_nc`,
            `tbl_doc_stat_rto`.`dcc_chair_esig`,            

            `tbl_doc_stat_rto`.`qmr_rto_date_give`,
            `tbl_doc_stat_rto`.`qmr_rto_date_return`,
            DATEDIFF(`tbl_doc_stat_rto`.`qmr_rto_last_date`, NOW()) AS `date_rto_qmr_tat`,
            DATEDIFF(`tbl_doc_stat_rto`.`qmr_rto_last_date`,`tbl_doc_stat_rto`.`qmr_rto_date_return`) AS `dcc_qmr_ret_rto_tat`,
            `tbl_doc_stat_rto`.`qmr_rto_reason`,
            `tbl_doc_stat_rto`.`qmr_rto_last_date`,
            `tbl_doc_stat_rto`.`qmr_rto_type`,
            `tbl_doc_stat_rto`.`dcc_qmr_nc`,
            `tbl_doc_stat_rto`.`dcc_qmr_esig`,

            `tbl_doc_stat_rto`.`approve_rto_date_give`,
            `tbl_doc_stat_rto`.`approve_rto_date_return`,
            DATEDIFF(`tbl_doc_stat_rto`.`approve_rto_last_date`, NOW()) AS `date_rto_apprvl_tat`,
            DATEDIFF(`tbl_doc_stat_rto`.`approve_rto_last_date`,`tbl_doc_stat_rto`.`approve_rto_date_return`) AS `dcc_apprvl_ret_rto_tat`,
            `tbl_doc_stat_rto`.`approve_rto_date_reason`,
            `tbl_doc_stat_rto`.`approve_rto_last_date`,
            `tbl_doc_stat_rto`.`approve_rto_type`,

            `tbl_doctype`.`doctypename`,
            `tbl_office`.`officeName`
        FROM 
            `tbl_doc_stat`
        INNER JOIN
            `tbl_doctype` ON `tbl_doctype`.`doctypeid` = `tbl_doc_stat`.`doctypeid`
        /*LEFT JOIN
            `tbl_dccmembers` ON `tbl_dccmembers`.`dccmemid` = `tbl_doc_stat`.`dccmemid`*/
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

        $rdocstat = mysqli_fetch_array($qdocstat, MYSQLI_ASSOC);

        $docid = $rdocstat['docid'];

        $initiator   = $rdocstat['initiator'];
        $initiatorid = $rdocstat['userid'];
        $datesubmit  = ($rdocstat['datesubmit'] != null) ? date('m/d/Y', strtotime($rdocstat['datesubmit'])) : '';
        $offname     = $rdocstat['officeName'];
        $offid       = $rdocstat['officeid'];
        $mantitle    = $rdocstat['manualtitle'];
        $doctitle    = $rdocstat['doctitle'];
        $doccat      = $rdocstat['category'];
        #$doccatid    = $rdocstat['catid'];
        $doctypeid   = $rdocstat['doctypeid'];
        $doctypename = $rdocstat['doctypename'];
        $doccode     = $rdocstat['doccode'];
        $docauthor   = $rdocstat['author'];
        $docrevno    = $rdocstat['noOfRev'];
        $detofreq    = $rdocstat['det_of_req'];
        $justify     = $rdocstat['justification'];
        $docstat     = $rdocstat['stat'];     

        $dccmemid   = $rdocstat['dccmemid']; 
        $dccchairid =  $rdocstat['dcc_chair_id']; 
        $dccqmrid   =  $rdocstat['dcc_qmr_id']; 
        $dccapprvid =  $rdocstat['dcc_approve_id']; 

        $dcc_mem_date_give    = ($rdocstat['dcc_mem_date_give'] != null) ? date('Y-m-d', strtotime($rdocstat['dcc_mem_date_give'])) : ''; 
        $dcc_mem_date_return  = ($rdocstat['dcc_mem_date_return'] != null) ? date('Y-m-d', strtotime($rdocstat['dcc_mem_date_return'])) : '';  
        $dcc_mem_last_date    = ($rdocstat['dcc_mem_last_date'] != null) ? date('Y-m-d', strtotime($rdocstat['dcc_mem_last_date'])) : '';
        $date_mem_tat         = intval($rdocstat['dcc_mem_tat']);
        $dcc_mem_ret_tat      = intval($rdocstat['dcc_mem_ret_tat']);

        $dcc_chair_give       = ($rdocstat['dcc_chair_give'] != null) ? date('Y-m-d', strtotime($rdocstat['dcc_chair_give'])) : ''; 
        $dcc_chair_return     = ($rdocstat['dcc_chair_return'] != null) ? date('Y-m-d', strtotime($rdocstat['dcc_chair_return'])) : '';  
        $dcc_chair_last_date  = ($rdocstat['dcc_chair_last_date'] != null) ? date('Y-m-d', strtotime($rdocstat['dcc_chair_last_date'])) : ''; 
        $dcc_chair_tat        = intval($rdocstat['dcc_chair_tat']);
        $dcc_chair_ret_tat    = intval($rdocstat['dcc_chair_ret_tat']);

        $qmr_name             = ($rdocstat['qmr_name'] != null ) ? $rdocstat['qmr_name'] : 'MARIA CRISTINA J. DULAY, MD, FPCP' ;
        $qmr_date_give        = ($rdocstat['qmr_date_give'] != null) ? date('Y-m-d', strtotime($rdocstat['qmr_date_give'])) : '';  
        $qmr_date_return      = ($rdocstat['qmr_date_return'] != null) ? date('Y-m-d', strtotime($rdocstat['qmr_date_return'])) : '';  
        $dcc_qmr_last_date    = ($rdocstat['dcc_qmr_last_date'] != null) ? date('Y-m-d', strtotime($rdocstat['dcc_qmr_last_date'])) : '';  
        $dcc_qmr_tat          = intval($rdocstat['dcc_qmr_tat']);
        $dcc_qmr_ret_tat      = intval($rdocstat['dcc_qmr_ret_tat']);

        $approve_name         = $rdocstat['approve_name'];  
        $approve_date_give    = ($rdocstat['approve_date_give'] != null) ? date('Y-m-d', strtotime($rdocstat['approve_date_give'])) : '';  
        $approve_date_return  = ($rdocstat['approve_date_return'] != null) ? date('Y-m-d', strtotime($rdocstat['approve_date_return'])) : ''; 

        $is_date_retroactive  = $rdocstat['is_date_retroactive'];
        $state_evid           = $rdocstat['state_evid'];
        $doc_amend_prep_date  = ($rdocstat['doc_amend_prep_date'] != null) ? date('Y-m-d', strtotime($rdocstat['doc_amend_prep_date'])) : '';
        $doc_hist_log_date    = ($rdocstat['doc_hist_log_date'] != null) ? date('Y-m-d', strtotime($rdocstat['doc_hist_log_date'])) : '';
        $masterdate           = ($rdocstat['masterdate'] != null) ? date('Y-m-d', strtotime($rdocstat['masterdate'])) : '';
        $doc_upload_date      = ($rdocstat['doc_upload_date'] != null) ? date('Y-m-d', strtotime($rdocstat['doc_upload_date'])) : '';

        $dcc_mem_rto_date_give      = ($rdocstat['dcc_mem_rto_date_give'] != null) ? date('Y-m-d', strtotime($rdocstat['dcc_mem_rto_date_give'])) : ''; 
        $dcc_mem_rto_date_return    = ($rdocstat['dcc_mem_rto_date_return'] != null) ? date('Y-m-d', strtotime($rdocstat['dcc_mem_rto_date_return'])) : ''; 
        $date_rto_mem_tat           = intval($rdocstat['date_rto_mem_tat']);
        $dcc_mem_ret_rto_tat        = intval($rdocstat['dcc_mem_ret_rto_tat']);

        $dcc_mem_rto_reason         = $rdocstat['dcc_mem_rto_reason']; 
        $dcc_mem_rto_last_date      = ($rdocstat['dcc_mem_rto_last_date'] != null) ? date('Y-m-d', strtotime($rdocstat['dcc_mem_rto_last_date'])) : ''; 
        $dcc_mem_rto_type           = $rdocstat['dcc_mem_rto_type']; 
        $dcc_mem_nc                 = $rdocstat['dcc_mem_nc']; 
        $dcc_mem_esig               = $rdocstat['dcc_mem_esig']; 
        
        $dcc_chair_rto_date_give    = ($rdocstat['dcc_chair_rto_date_give'] != null) ? date('Y-m-d', strtotime($rdocstat['dcc_chair_rto_date_give'])) : ''; 
        $dcc_chair_rto_date_return  = ($rdocstat['dcc_chair_rto_date_return'] != null) ? date('Y-m-d', strtotime($rdocstat['dcc_chair_rto_date_return'])) : ''; 
        $date_rto_chair_tat         = intval($rdocstat['date_rto_chair_tat']);
        $dcc_chair_ret_rto_tat      = intval($rdocstat['dcc_chair_ret_rto_tat']);

        $dcc_chair_rto_reason       = $rdocstat['dcc_chair_rto_reason']; 
        $dcc_chair_rto_last_date    = ($rdocstat['dcc_chair_rto_last_date'] != null) ? date('Y-m-d', strtotime($rdocstat['dcc_chair_rto_last_date'])) : ''; 
        $dcc_chair_rto_type         = $rdocstat['dcc_chair_rto_type']; 
        $dcc_chair_nc               = $rdocstat['dcc_chair_nc'];
        $dcc_chair_esig               = $rdocstat['dcc_chair_esig'];  

        $qmr_rto_date_give          = ($rdocstat['qmr_rto_date_give'] != null) ? date('Y-m-d', strtotime($rdocstat['qmr_rto_date_give'])) : ''; 
        $qmr_rto_date_return        = ($rdocstat['qmr_rto_date_return'] != null) ? date('Y-m-d', strtotime($rdocstat['qmr_rto_date_return'])) : '';
        $date_rto_qmr_tat           = intval($rdocstat['date_rto_qmr_tat']);
        $dcc_qmr_ret_rto_tat        = intval($rdocstat['dcc_qmr_ret_rto_tat']);

        $qmr_rto_reason             = $rdocstat['qmr_rto_reason']; 
        $qmr_rto_last_date          = ($rdocstat['qmr_rto_last_date'] != null) ? date('Y-m-d', strtotime($rdocstat['qmr_rto_last_date'])) : ''; 
        $qmr_rto_type               = $rdocstat['qmr_rto_type']; 
        $dcc_qmr_nc                 = $rdocstat['dcc_qmr_nc']; 
        $dcc_qmr_esig               = $rdocstat['dcc_qmr_esig']; 


        $approve_rto_date_give      = ($rdocstat['approve_rto_date_give'] != null) ? date('Y-m-d', strtotime($rdocstat['approve_rto_date_give'])) : ''; 
        $approve_rto_date_return    = ($rdocstat['approve_rto_date_return'] != null) ? date('Y-m-d', strtotime($rdocstat['approve_rto_date_return'])) : ''; 
        $date_rto_apprvl_tat        = intval($rdocstat['date_rto_apprvl_tat']);
        $dcc_apprvl_ret_rto_tat     = intval($rdocstat['dcc_apprvl_ret_rto_tat']);

        $approve_rto_date_reason    = $rdocstat['approve_rto_date_reason'];
        $approve_rto_last_date      = ($rdocstat['approve_rto_last_date'] != null) ? date('Y-m-d', strtotime($rdocstat['approve_rto_last_date'])) : ''; 
        $approve_rto_type           = $rdocstat['approve_rto_type'];

        ?>   


        <input type="hidden" id="loc" value="<?php (isset($loc)) ? print $loc : ''; ?>" /> 
        
        <input type="hidden" id="dcc_mode" value="<?php print $dcc_mode; ?>" /> 
        
        <div class="contentPanel" style="margin-top:5px; padding:30px; border:1px solid #ccc; background:#fff; ">
            
            <div style="color:#444; font-size:18px; " >
                <div style="float:left;" >Document Status</div>
<!--                 <div style="float:left; margin-left:3px; " >
                    <div style="float:left; margin-left:5px; " id="loadhere" ></div>
                </div> -->
                <div style="float: right" >
                    <a href="../dcrrf/viewdcrrf.php?docstatid=<?php print $docstatid; ?>" target="_blank" ><?php print $rdocstat['docno']; ?></a>
                </div>
                <div style="clear:both;" ></div>
            </div>

            <form id="frm_update_docstat" enctype="multipart/form-data" method="post" autocomplete="off" >
        
                <input type="hidden" id="docstatid" name="docstatid" value="<?php print $docstatid; ?>" />
                <input type="hidden" id="docid" name="docid" value="<?php print $docid; ?>" />

                <table style="border-collapse: collapse;" border="1" width="100%" >
                    <tr>
                        <td style="background-color:#e3e3e3; padding: 2px;" width="50%" ><strong>Initiator</strong></td>
                        <td style="background-color:#e3e3e3; padding: 2px;" width="30%"><strong>Date</strong></td>
                        <td style="background-color:#e3e3e3; padding: 2px;" width="20%"><strong>Office</strong></td>
                    </tr>
                    <tr>
                        <td style="padding: 3px;" ><?php print $initiator; ?></td>
                        <td style="padding: 3px;" ><?php print $datesubmit; ?></td>
                        <td style="padding: 3px;" ><?php print $offname; ?></td>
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
                                    <td><?php print $doctitle; ?></td>
                                </tr>
                                <tr>
                                    <td style="background-color:#e3e3e3; padding: 2px;"><strong>Document Category</strong></td>
                                    <td><?php print $doccat; ?></td>
                                </tr>
                                <tr>
                                    <td style="background-color:#e3e3e3; padding: 2px;"><strong>Document Type</strong></td>
                                    <td>
                                            <?php
                                            $qdoctype = mysqli_query($db," 
                                                        SELECT 
                                                            `doctypename` 
                                                        FROM 
                                                            `tbl_doctype` 
                                                        WHERE
                                                            `doctypeid` = '$doctypeid'  ");
                                            
                                            $rdoctype = mysqli_fetch_array($qdoctype, MYSQLI_ASSOC);
                                            print $rdoctype['doctypename'];
                                            ?>
                                    </td>
                                </tr>                  
                                <tr>
                                    <td style="background-color:#e3e3e3; padding: 2px;"><strong>Document No.</strong></td>
                                    <td><?php print $doccode; ?></td>
                                </tr>
                                <tr>
                                    <td style="background-color:#e3e3e3; padding: 2px;"><strong>Author(s)</strong></td>
                                    <td><?php print $docauthor; ?></td>
                                </tr>


                                <tr id="tr_rev_input" <?php $docstat != 'R' ? print 'style="display:none;"' : '';  ?> >
                                    <td style="background-color:#e3e3e3; padding: 2px;"><strong>Revision No</strong></td>
                                    <td><?php print $docrevno; ?></td>
                                </tr> 
            
                                <?php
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
                                ?>

                                <tr>
                                    <td style="background-color:#e3e3e3; padding: 2px;" valign="top"><strong>File</strong></td>
                                    <td>
                                        
                                        
                                            <?php
                                            if(mysqli_num_rows($qfile) > 0){

                                                $rfile = mysqli_fetch_array($qfile, MYSQLI_ASSOC);
                                                $filehistid  = $rfile['filehistid'];
                                                $file_name   = $rfile['file_title'];
                                                $file_status = $rfile['status'];
                                                ?>
                                                <div id="div_file" >
                                                     <table style="border-collapse: collapse;" border="1" width="100%" >

                                                        <tr>
                                                            <td width="100%" style="padding: 3px;" ><a href="../edit/fileview.php?filehistid=<?php print $filehistid; ?>" target="_blank" ><?php print $file_name; ?></a></td>
                                                        </tr>

                                                     </table>
                                                </div>
                                            <?php
                                            }

                                                  
                                            $q_file_remarks = mysqli_query($db," SELECT `file_rem_id`, `fullname`, `remarks`, `created_by` FROM `tbl_doc_file_remarks` WHERE `docstatid` = '$docstatid' AND `status` = 'A' ");
                                            if(mysqli_num_rows($q_file_remarks) > 0){?>
                                                <div style="margin-top: 3px;" >
                                                    <table style="border-collapse: collapse;" border="1" width="100%" >
                                                        <tr>
                                                            <td width="30%" style="background: #e3e3e3;" >Name</td>
                                                            <td width="70%" style="background: #e3e3e3;" >Remarks</td>
                                                        </tr>    
                                                        <tbody id="tbodfile_rem" >
                                                
                                                <?php    
                                                while($r_file_remarks = mysqli_fetch_array($q_file_remarks, MYSQLI_ASSOC)){
                                                    $file_rem_id   = $r_file_remarks['file_rem_id'];
                                                    $file_fullname = $r_file_remarks['fullname'];
                                                    $file_remarks  = $r_file_remarks['remarks'];?>
                                                        <tr>
                                                            <td><?php print $file_fullname; ?></td>
                                                            <td><?php print $file_remarks; ?></td>

                                                        </tr>
                                                    <?php
                                                }?>

                                                        </tbody>
                                                    </table>
                                                </div>

                                            <?php
                                            }

                                            $qfile_log = mysqli_query($db,"
                                                        SELECT
                                                            `filehistid`,
                                                            IFNULL(`file_title`, `filename`) AS `file_title`
                                                        FROM
                                                            `tbl_document_filehisto`
                                                        WHERE
                                                            `docstatid` = '$docstatid' AND `status` = 'I'
                                                        ORDER BY `filehistid` ASC

                                                ");                                            
                                            if(mysqli_num_rows($qfile_log) > 0){?>
                                                <div style="margin-top: 3px;" >
                                                    <table style="border-collapse: collapse;" border="1" width="100%" >
                                                        <tr>
                                                            <td width="100%" align="left" style="background-color:#f2ccc9;" >File Logs</td>
                                                        </tr>
                                                        <?php
                                                        while($rfile_log =  mysqli_fetch_array($qfile_log, MYSQLI_ASSOC)){
                                                            $filehistid_log = $rfile_log['filehistid'];
                                                            $file_name_log  = $rfile_log['file_title'];
                                                            ?>
                                                            <tr>
                                                                <td width="100%" style="padding: 3px;" ><a href="../edit/fileview.php?filehistid=<?php print $filehistid_log; ?>" target="_blank" ><?php print $file_name_log; ?></a></td>
                                                            </tr>
                                                        <?php
                                                        }?>
                                                    </table>
                                                </div>
                                            <?php
                                            }?>

                                        
                                    </td>
                                </tr>



                                <?php
                                $qform = mysqli_query($db,"
                                            SELECT
                                                `formid`,
                                                `title` AS `form_title`,
                                                `status`,
                                                `path` AS `form_path`
                                            FROM
                                                `tbl_forms`
                                            WHERE
                                                `docstatid` = '$docstatid' AND `status` IN ('P','A')
                                    ");
                                ?>

                                <tr>
                                    <td style="background-color:#e3e3e3; padding: 2px;" valign="top"><strong>Form</strong></td>
                                    <td>
                                        
                                        <div>
                                            <?php
                                            if(mysqli_num_rows($qform) > 0){?>

                                                <div id="div_form" >
                                                     
                                                        <table style="border-collapse: collapse;" border="1" width="100%" >
                                                            
                                                            <?php
                                                            while($rform = mysqli_fetch_array($qform, MYSQLI_ASSOC)){
                                                            $formid      = $rform['formid'];
                                                            $form_title  = $rform['form_title'];
                                                            $form_status = $rform['status'];
                                                            ?>
                                                                <tr>
                                                                    <td width="75%" style="padding: 3px;" ><a href="../edit/formview.php?formid=<?php print $formid; ?>" target="_blank"  ><?php print $form_title; ?></a></td>
                                                                    <td style="padding: 3px;" >
                                                                        <?php
                                                                        if($form_status == 'P')
                                                                            print 'Pending';  
                                                                        else if($form_status == 'P')
                                                                            print 'Approve';?>
                                                                    </td>
                                                                </tr>
                                                            <?php
                                                            }?>                                              
                                                        </table>    

                                                </div>

                                            <?php
                                            }
                                                              
                                            $q_form_remarks = mysqli_query($db," SELECT `form_rem_id`, `fullname`, `remarks`, `created_by` FROM `tbl_doc_form_remarks` WHERE `docstatid` = '$docstatid' AND `status` = 'A' ");
                                            if(mysqli_num_rows($q_form_remarks) > 0){?>

                                                <div style="margin-top: 3px;" >
                                                    <table style="border-collapse: collapse;" border="1" width="100%" >
                                                        <tr>
                                                            <td width="30%" style="background: #e3e3e3;" >Name</td>
                                                            <td width="70%" style="background: #e3e3e3;" >Remarks</td>
                                                        </tr>    
                                                        <tbody id="tbodform_rem" >

                                                            <?php
                                                            while($r_form_remarks = mysqli_fetch_array($q_form_remarks, MYSQLI_ASSOC)){
                                                                $form_rem_id   = $r_form_remarks['form_rem_id'];
                                                                $form_fullname = $r_form_remarks['fullname'];
                                                                $form_remarks  = $r_form_remarks['remarks']; ?>

                                                                <tr>
                                                                    <td><?php print $form_fullname; ?></td>
                                                                    <td><?php print $form_remarks; ?></td>
                                                                </tr>

                                                            <?php
                                                            }?>

                                                        </tbody>
                                                    </table>
                                                </div>

                                            <?php
                                            }

                                            $qform_log = mysqli_query($db,"
                                                        SELECT
                                                            `formid`,
                                                            `title` AS `form_title`
                                                        FROM
                                                            `tbl_forms`
                                                        WHERE
                                                            `docstatid` = '$docstatid' AND `status` = 'I'

                                                ");                                            
                                            if(mysqli_num_rows($qform_log) > 0){?>
                                                <div style="margin-top: 3px;" >
                                                    <table style="border-collapse: collapse;" border="1" width="100%" >
                                                        <tr>
                                                            <td width="100%" align="left" style="background-color:#f2ccc9;" >Form Logs</td>
                                                        </tr>
                                                        <?php
                                                        while($rform_log =  mysqli_fetch_array($qform_log, MYSQLI_ASSOC)){
                                                            $formid_log    = $rform_log['formid'];
                                                            $form_name_log = $rform_log['form_title'];
                                                            ?>
                                                            <tr>
                                                                <td width="100%" style="padding: 3px;" ><a href="../edit/formview.php?formid=<?php print $formid_log; ?>" target="_blank"  ><?php print $form_name_log; ?></a></td>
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

                                <tr id="tr_rev" >
                                    <td style="background-color:#e3e3e3; padding: 2px;" valign="top"><strong>Revision History Log</strong></td>
                                    <td>
                                                                                
                                        <?php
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

                                        if(mysqli_num_rows($qhl) > 0){

                                            $rhl = mysqli_fetch_array($qhl, MYSQLI_ASSOC);
                                            $hl_id     = $rhl['histlogid'];
                                            $hl_title  = $rhl['hl_title'];
                                            $hl_status = $rhl['status'];
                                            ?>
                                            <div id="div_hl" >
                                                 <table style="border-collapse: collapse;" border="1" width="100%" >
                                                    <tr>
                                                        <td width="75%" style="padding: 3px;" ><a href="../edit/histlogview.php?histlogid=<?php print $hl_id; ?>" target="_blank" ><?php print $hl_title; ?></a></td>
                                                        <td style="padding: 3px;" >
                                                            <label><input type="checkbox" name="chkbx_rhl_p[]" class="chkbx_rhl_p" id="chkbx_rhl_p_<?php print $hl_id; ?>" value="<?php print $hl_id; ?>" <?php $hl_status == 'P' ? print 'checked' : ''; ?> /> Pending</label>  
                                                            <label><input type="checkbox" name="chkbx_rhl_a[]" class="chkbx_rhl_a" id="chkbx_rhl_a_<?php print $hl_id; ?>" value="<?php print $hl_id; ?>" <?php $hl_status == 'A' ? print 'checked' : ''; ?> /> Approve</label>
                                                        </td>                                                        
                                                    </tr>
                                                 </table>
                                            </div>

                                        <?php
                                        }?>

                                    </td>
                                </tr>                                

                                <tr id="tr_interface" <?php $doctypeid != '3' ? print 'style="display:none;"' : '';  ?> >
                                    <td style="background-color:#e3e3e3; padding: 2px;" valign="top" ><strong>Office to Interface</strong></td>
                                    <td>

                                        <div id="divofflist" style="margin-top:10px;" >
                                            <form id="formofflist" enctype="application/x-www-form-urlencoded" method="post" >
                                            <table style="width: 100%; border-collapse: collapse;"  border="1" >
                                                <tbody id="tbodlist" >
                                                    <?php
                                                    $qofflist = mysqli_query($db," 
                                                    SELECT 
                                                        `tbl_docaudience`.`audid`,
                                                        `tbl_docaudience`.`officeid`,
                                                        `tbl_office`.`officeName` 
                                                    FROM `tbl_docaudience`
                                                    INNER JOIN `tbl_office` ON `tbl_docaudience`.`officeid`= `tbl_office`.`officeID`
                                                    WHERE `tbl_docaudience`.`docid`='$docid'
                                                    ");
                                                    while($rowofflist = mysqli_fetch_array($qofflist, MYSQLI_ASSOC)){?>
                                                        <tr class="trofflist<?php print $rowofflist['audid']; ?>" >
                                                            <td width="100%" ><?php print $rowofflist['officeName']; ?></td>
                                                        </tr>
                                                    <?php    
                                                    }?>
                                                </tbody>
                                            </table>
                                            </form>                                          
                                        </div>

                                    </td>
                                </tr>


                                
                            </table>
                        </td>
                        <td valign="top" style="padding: 5px;" >
                            <?php
                            if($docstat == 'N')
                                print 'New <br />';
                            else if($docstat == 'R')
                                print 'Revision <br />';
                            else if($docstat == 'D')
                                print 'Deletion <br />';
                            else if($docstat == 'C')
                                print 'Cancellation <br />'; ?>
                            <input type="hidden" name="docstatus" id="docstatus" value="<?php print $docstat; ?>" >
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color:#e3e3e3; padding: 2px;" colspan="3" ><strong>2. DETAILS OF REQUEST (CREATION/REVISION/DELETION)</strong></td>
                    </tr>
                    <tr>
                        <td style="padding:5px;" colspan="3" ><?php print $detofreq; ?></td>
                    </tr>
                    <tr>
                        <td style="background-color:#e3e3e3; padding: 2px;" colspan="3" ><strong>3.  JUSTIFICATION</strong></td>
                    </tr>
                    <tr>
                        <td style="padding:5px;" colspan="3" ><?php print $justify; ?></td>
                    </tr>
                </table>
            </form>
                
                
            <div style="margin-top: 10px;" ><strong>4. REVIEW</strong></div>

            <div style=" margin-top:10px; padding:10px; background:#e6e3e1; border-radius:5px;" >

                <form id="frm_update_dccmem" enctype="application/x-www-form-urlencoded" method="post" autocomplete="off" >
                
                <div class="<?php ($dcc_mode == 'dcc_sec_mem_assign' || $dcc_mode == 'dcc_sec_mem_ur_date') ? print 'dv_dcc_sec_active' : print 'dv_dcc_sec_inactive';?>" >

                    <div class="<?php ($dcc_mode == 'dcc_sec_mem_assign' || $dcc_mode == 'dcc_sec_mem_ur_date') ? print 'dcc_bb_color_active' : print 'dcc_bb_color_inactive';?>"> <i>To be filled by DCC Secretary</i> </div>

                    <table width="100%" style="border-collapse: collapse;" cellpadding="0" cellspacing="0">
                            
                            <tr>
                                <td width="10%" ><strong>DCC Member</strong></td>
                                <td width="40%">
                                    <select id="slct_dcc_mem" name="slct_dcc_mem" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px;" <?php $dcc_mode != 'dcc_sec_mem_assign' ? print 'disabled' : '';?> >
                                        <option value="0" >--Select DCC Member--</option>
                                        <?php
                                        $qdccmem = mysqli_query($db," 
                                                        SELECT 
                                                            `dccmemid`, 
                                                            CONCAT(`lname`, ', ', `fname`, ' ', `mname`) AS `fullname` 
                                                        FROM 
                                                            `tbl_dccmembers` 
                                                        WHERE 
                                                            `status` = 'A' AND `dcc_role_id` = '2'
                                                        ORDER BY `lname` ASC ");
                                        while($rowdccmem = mysqli_fetch_array($qdccmem, MYSQLI_ASSOC)){
                                        ?>
                                            <option value="<?php print $rowdccmem['dccmemid']; ?>" <?php $dccmemid == $rowdccmem['dccmemid'] ? print 'selected' : '' ; ?> ><?php print $rowdccmem['fullname']; ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td width="10%" ><strong>Date Given</strong></td>
                                <td width="40%" >
                                    <input type="date" id="dcc_mem_date_give" name="dcc_mem_date_give" placeholder="Date Given" value="<?php print $dcc_mem_date_give; ?>" <?php $dcc_mode != 'dcc_sec_mem_assign' ? print 'disabled' : '';?> style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " />
                                </td>                               
                            </tr>
                            <tr>
                                <td><strong>Last Date</strong></td>
                                <td>
                                    <input type="date" id="dcc_mem_last_date" name="dcc_mem_last_date" placeholder="Last Date" value="<?php print $dcc_mem_last_date; ?>" <?php $dcc_mode != 'dcc_sec_mem_assign' ? print 'disabled' : '';?> style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " />
                                </td> 
                                <td><strong>Date Returned</strong></td>
                                <td>
                                    <input type="date" id="dcc_mem_date_return" name="dcc_mem_date_return" placeholder="Date Returned"  value="<?php print $dcc_mem_date_return; ?>" <?php $dcc_mode != 'dcc_sec_mem_ur_date' ? print 'disabled' : ''; ?> style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " />
                                </td>
                            </tr>

                            <?php
                            if($dcc_mem_date_give != '' && $dcc_mem_last_date != '' && $dcc_mem_date_return == ''){?>
                                <tr>  
                                    <td>&nbsp;</td>
                                    <td colspan="3" >
                                        <?php
                                        if($date_mem_tat < 0){
                                            print '&nbsp;<span style="color:red;" >'.$date_mem_tat.' day(s) delayed.</span>';
                                        }else if($date_mem_tat >= 0){
                                            print '&nbsp;<span style="color:green;" >'.$date_mem_tat.' day(s) left before deadline.</span>';
                                        }?>
                                    </td>
                                </tr>
                            <?php
                            }else if($dcc_mem_date_give != '' && $dcc_mem_last_date != '' && $dcc_mem_date_return != ''){?>
                                <tr>  
                                    <td>&nbsp;</td>
                                    <td colspan="3" >
                                        <?php
                                        if($dcc_mem_ret_tat < 0){
                                            print '&nbsp;<span style="color:red;" >'.$dcc_mem_ret_tat.' day(s) delayed upon return.</span>';
                                        }else if($dcc_mem_ret_tat >= 0){
                                            print '&nbsp;<span style="color:green;" >Returned '.$dcc_mem_ret_tat.' day(s) before deadline.</span>';
                                        }?>
                                    </td>
                                </tr>                                  
                            <?php
                            }?>

                    </table>
                    
                    <?php
                    if($dcc_mode == 'dcc_sec_mem_assign' ){?> 
                        <div style="margin-top: 10px;" align="right" >
                            <button type="button" id="btn_assign_dccmem" class="btn btn-sm btn-primary"><span class="glyphicon glyphicon-floppy-disk"></span> Update</button>
                        </div>
                    <?php
                    }else if($dcc_mode == 'dcc_sec_mem_ur_date'){?>
                        <div style="margin-top: 10px;" align="right" >
                            <button type="button" id="btn_dccmem_return" class="btn btn-sm btn-primary"><span class="glyphicon glyphicon-floppy-disk"></span> Update</button>
                        </div>
                    <?php
                    }?>

                </div>



                <div class="<?php ($dcc_mode == 'rto_mem_ur_date' ) ? print 'dv_dcc_sec_active' : print 'dv_dcc_sec_inactive';?>" >

                    <div><strong>RTO (End-User)</strong></div>

                    <div class="<?php ($dcc_mode == 'rto_mem_ur_date') ? print 'dcc_bb_color_active' : print 'dcc_bb_color_inactive';?>" ><i style="color:#b85906;" >To be filled by DCC Member</i></div>

                    <table width="100%" style="border-collapse: collapse;" cellpadding="0" cellspacing="0">    

                        <tr>
                            <td width="10%" ><strong>Date Given</strong></td>
                            <td width="40%" ><input type="date" id="rto_dcc_mem_date_give" name="rto_dcc_mem_date_give" placeholder="Date Given" value="<?php print $dcc_mem_rto_date_give; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px;" <?php print $dcc_mem_rto; ?> /></td>
                            <td width="10%" ><strong>Date Returned</strong></td>
                            <td width="40%" >
                                <input type="date" id="rto_dcc_mem_date_return" name="rto_dcc_mem_date_return" placeholder="Date Returned" value="<?php print $dcc_mem_rto_date_return; ?>"  <?php $dcc_mode != 'rto_mem_ur_date' ? print 'disabled' : ''; ?> style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px;"  />
                            </td>
                        </tr>
                        <tr>
                            <td width="10%" ><strong>Last Date</strong></td>
                            <td width="40%" ><input type="date" id="dcc_mem_rto_ld" name="dcc_mem_rto_ld" placeholder="Last Date" value="<?php print $dcc_mem_rto_last_date; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php print $dcc_mem_rto; ?> />
                            </td>
                            <td width="10%" ><strong>Type (Revision)</strong></td>
                            <td width="40%" >
                                <label><input type="checkbox" name="dcc_mem_rto_type" class="dcc_mem_rto_type" value="MI" <?php $dcc_mem_rto_type == 'MI' ? print 'checked ' : ''; print $dcc_mem_rto; ?> /> Minor</label> 
                                <label><input type="checkbox" name="dcc_mem_rto_type" class="dcc_mem_rto_type" value="MA" <?php $dcc_mem_rto_type == 'MA' ? print 'checked ' : ''; print $dcc_mem_rto; ?> /> Major</label> 

                                <?php
                                if($dcc_mem_rto_date_give != '' && $dcc_mem_rto_last_date != '' && $dcc_mem_rto_date_return == ''){
                                    
                                    if($date_rto_mem_tat < 0){
                                        print '&nbsp;<span style="color:red;" >'.$date_rto_mem_tat.' day(s) delayed.</span>';
                                    }else if($date_rto_mem_tat >= 0){
                                        print '&nbsp;<span style="color:green;" >'.$date_rto_mem_tat.' day(s) left before deadline.</span>';
                                    }

                                }else if($dcc_mem_rto_date_give != '' && $dcc_mem_rto_last_date != '' && $dcc_mem_rto_date_return != ''){
                                    
                                    if($dcc_mem_ret_rto_tat < 0){
                                        print '&nbsp;<span style="color:red;" >'.$dcc_mem_ret_rto_tat.' day(s) delayed upon return.</span>';
                                    }else if($dcc_mem_ret_rto_tat >= 0){
                                        print '&nbsp;<span style="color:green;" >Returned '.$dcc_mem_ret_rto_tat.' day(s) before deadline.</span>';
                                    }                                 
                         
                                }?>

                            </td>
                        </tr>
                        <tr>
                            <td  width="10%" ><strong>RTO Reason</strong></td>
                            <td colspan="3" style="border:1px solid #ccc; padding: 3px;" ><?php ($dcc_mem_rto_reason != null && $dcc_mem_rto_reason != '') ? print $dcc_mem_rto_reason : print '<br /><br /><br />'; ?></td>
                        </tr> 
                        <tr>
                            <td width="10%" ></td>
                            <td colspan="3" >
                                <label><input type="checkbox" name="dcc_mem_nc" value="Y" <?php $dcc_mem_nc == 'Y' ? print 'checked ' : ''; print $dcc_mem_rto; ?> /> No Correction</label> 
                                <label><input type="checkbox" name="dcc_mem_esig" value="Y" <?php $dcc_mem_esig == 'Y' ? print 'checked ' : ''; print $dcc_mem_rto; ?> /> Attach E-Signature</label>  
                            </td>
                        </tr>

                    </table>
                
                <?php 
                if($dcc_mode == 'rto_mem_ur_date'){?>
                    <div style="margin-top: 10px;" align="right" >
                        <button type="button" id="btn_dccmem_ur" class="btn btn-sm btn-primary"><span class="glyphicon glyphicon-floppy-disk"></span> Update</button>
                    </div>
                <?php
                }?>

                </div>

                </form>
            </div> 


            <div style="margin-top:10px; padding:10px; background:#e6e3e1; border-radius:5px;" >
                <form id="frm_update_dccchair" enctype="application/x-www-form-urlencoded" method="post" autocomplete="off" >

                <div class="<?php ($dcc_mode == 'dcc_sec_chair_assign' || $dcc_mode == 'dcc_sec_chair_ur_date') ? print 'dv_dcc_sec_active' : print 'dv_dcc_sec_inactive';?>" >

                    <div class="<?php ($dcc_mode == 'dcc_sec_chair_assign' || $dcc_mode == 'dcc_sec_chair_ur_date') ? print 'dcc_bb_color_active' : print 'dcc_bb_color_inactive';?>" > <i>To be filled by DCC Secretary</i> </div>

                        <table width="100%" style="border-collapse: collapse;" cellpadding="0" cellspacing="0">

                                <tr>
                                    <td width="10%" ><strong>DCC Chair</strong></td>
                                    <td width="40%" >
                                        <select id="slct_dcc_chair" name="slct_dcc_chair" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px;" <?php $dcc_mode != 'dcc_sec_chair_assign' ? print 'disabled' : '';?> >
                                            <option value="0" >--Select DCC Chair--</option>
                                            <?php
                                            $qdcc_chair = mysqli_query($db," SELECT `dccmemid`, CONCAT(`lname`, ', ', `fname`, ' ', `mname`) as `fullname` FROM `tbl_dccmembers` WHERE `dcc_role_id` = '3' AND `status` = 'A' ORDER BY `lname` ASC ");
                                            while($rdcc_chair = mysqli_fetch_array($qdcc_chair, MYSQLI_ASSOC)){
                                            ?>
                                                <option value="<?php print $rdcc_chair['dccmemid']; ?>" <?php $dccchairid == $rdcc_chair['dccmemid'] ? print 'selected' : '' ; ?> ><?php print $rdcc_chair['fullname']; ?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>                                 
                                    </td>
                                    <td width="10%" ><strong>Date Given</strong></td>
                                    <td width="40%" >
                                        <input type="date" id="dcc_chair_date_give" name="dcc_chair_date_give" placeholder="Date Given" value="<?php print $dcc_chair_give; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; "  <?php $dcc_mode != 'dcc_sec_chair_assign' ? print 'disabled' : '';?> />
                                    </td>

                                </tr>
                                <tr>
                                    
                                    <td><strong>Last Date</strong></td>
                                    <td>
                                        <input type="date" id="dcc_chair_last_date" name="dcc_chair_last_date" placeholder="Last Date" value="<?php print $dcc_chair_last_date; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; "  <?php $dcc_mode != 'dcc_sec_chair_assign' ? print 'disabled' : '';?> />
                                    </td> 
                                    <td><strong>Date Returned</strong></td>
                                    <td>
                                        <input type="date" id="dcc_chair_date_return" name="dcc_chair_date_return" placeholder="Date Returned" value="<?php print $dcc_chair_return; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php $dcc_mode != 'dcc_sec_chair_ur_date' ? print 'disabled' : ''; ?> />
                                    </td>
                                </tr>

                                <?php
                                if($dcc_chair_give != '' && $dcc_chair_last_date != '' && $dcc_chair_return == ''){?>
                                    <tr>  
                                        <td>&nbsp;</td>
                                        <td colspan="3" >
                                            <?php
                                            if($dcc_chair_tat < 0){
                                                print '&nbsp;<span style="color:red;" >'.$dcc_chair_tat.' day(s) delayed.</span>';
                                            }else if($dcc_chair_tat >= 0){
                                                print '&nbsp;<span style="color:green;" >'.$dcc_chair_tat.' day(s) left before deadline.</span>';
                                            }?>
                                        </td>
                                    </tr>  
                                <?php
                                }else if($dcc_chair_give != '' && $dcc_chair_last_date != '' && $dcc_chair_return != ''){?>
                                    <tr>  
                                        <td>&nbsp;</td>
                                        <td colspan="3" >
                                            <?php
                                            if($dcc_chair_ret_tat < 0){
                                                print '&nbsp;<span style="color:red;" >'.$dcc_chair_ret_tat.' day(s) delayed upon return.</span>';
                                            }else if($dcc_chair_ret_tat >= 0){
                                                print '&nbsp;<span style="color:green;" > Returned '.$dcc_chair_ret_tat.' day(s) before deadline.</span>';
                                            }?>
                                        </td>
                                    </tr>  
                                <?php
                                }?>

                        </table>

                        <?php 
                        if($dcc_mode == 'dcc_sec_chair_assign'){?>

                            <div style="margin-top: 10px;" align="right" >
                                <button type="button" id="btn_assign_dccchair" class="btn btn-sm btn-primary"><span class="glyphicon glyphicon-floppy-disk"></span> Update</button>
                            </div>

                        <?php
                        }else if($dcc_mode == 'dcc_sec_chair_ur_date'){?> 
                            <div style="margin-top: 10px;" align="right" >
                                <button type="button" id="btn_dccchair_return" class="btn btn-sm btn-primary"><span class="glyphicon glyphicon-floppy-disk"></span> Update</button>
                            </div>
                        <?php
                        }?>
                    </div>


                    <div class="<?php ($dcc_mode == 'rto_chair_ur_date' ) ? print 'dv_dcc_sec_active' : print 'dv_dcc_sec_inactive';?>" >

                        <div><strong>RTO (End-User)</strong></div>

                        <div  class="<?php ($dcc_mode == 'rto_chair_ur_date') ? print 'dcc_bb_color_active' : print 'dcc_bb_color_inactive';?>" ><i>To be filled by DCC Chair</i></div>

                        <table width="100%" style="border-collapse: collapse;" cellpadding="0" cellspacing="0">

                            <tr>
                                <td width="10%" ><strong>Date Given</strong></td>
                                <td width="40%" >
                                    <input type="date" id="rto_dcc_chair_date_give" name="rto_dcc_chair_date_give" placeholder="Date Given" value="<?php print $dcc_chair_rto_date_give; ?>"  style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php print $dcc_chair_rto; ?> />
                                </td>
                                <td width="10%" ><strong>Date Returned</strong></td>
                                <td width="40%" >
                                    <input type="date" id="rto_dcc_chair_date_return" name="rto_dcc_chair_date_return" placeholder="Date Returned" value="<?php print $dcc_chair_rto_date_return; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php $dcc_mode != 'rto_chair_ur_date' ? print 'disabled' : ''; ?>  />
                                </td>
                            </tr>
                            <tr>
                                <td width="10%" ><strong>Last Date</strong></td>
                                <td width="40%" >
                                    <input type="date" id="dcc_chair_rto_ld" name="dcc_chair_rto_ld" placeholder="Last Date" value="<?php print $dcc_chair_rto_last_date; ?>"  style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php print $dcc_chair_rto; ?> />
                                </td>
                                <td width="10%" ><strong>Type (Revision)</strong></td>
                                <td width="40%" >
                                    <label><input type="checkbox" name="dcc_chair_rto_type" class="dcc_chair_rto_type" value="MI" <?php $dcc_chair_rto_type == 'MI' ? print 'checked ' : ''; print $dcc_chair_rto; ?> /> Minor</label> 
                                    <label><input type="checkbox" name="dcc_chair_rto_type" class="dcc_chair_rto_type" value="MA" <?php $dcc_chair_rto_type == 'MA' ? print 'checked ' : ''; print $dcc_chair_rto; ?> /> Major</label> 
                                
                                
                                    <?php
                                    if($dcc_chair_rto_date_give != '' && $dcc_chair_rto_last_date != '' && $dcc_chair_rto_date_return == ''){
                                           
                                        if($date_rto_chair_tat < 0){
                                            print '&nbsp;<span style="color:red;" >'.$date_rto_chair_tat.' day(s) delayed.</span>';
                                        }else if($date_rto_chair_tat >= 0){
                                            print '&nbsp;<span style="color:green;" >'.$date_rto_chair_tat.' day(s) left before deadline.</span>';
                                        }

                                    }else if($dcc_chair_rto_date_give != '' && $dcc_chair_rto_last_date != '' && $dcc_chair_rto_date_return != ''){
                                        
                                        if($dcc_chair_ret_rto_tat < 0){
                                            print '&nbsp;<span style="color:red;" >'.$dcc_chair_ret_rto_tat.' day(s) delayed upon return.</span>';
                                        }else if($dcc_chair_ret_rto_tat >= 0){
                                            print '&nbsp;<span style="color:green;" >Returned '.$dcc_chair_ret_rto_tat.' day(s) before deadline.</span>';
                                        }  

                                    }
                                    ?>

                                </td>
                            </tr>
                            <tr>
                                <td  width="10%" ><strong>RTO Reason</strong></td>
                                <td colspan="3" style="border:1px solid #ccc; padding: 3px;" ><?php ($dcc_chair_rto_reason != null && $dcc_chair_rto_reason != '') ? print $dcc_chair_rto_reason : print '<br /><br /><br />'; ?></td>
                            </tr>    
                            <tr>
                                <td width="10%" ></td>
                                <td colspan="3" >
                                    <label><input type="checkbox" name="dcc_chair_nc" value="Y" <?php $dcc_chair_nc == 'Y' ? print 'checked ' : ''; print $dcc_chair_rto; ?> /> No Correction</label> 
                                    <label><input type="checkbox" name="dcc_chair_esig" value="Y" <?php $dcc_chair_esig == 'Y' ? print 'checked ' : ''; print $dcc_chair_rto; ?> /> Attach E-Signature</label>  
                                </td>
                            </tr>                 
                        </table>

                        <?php 
                        if($dcc_mode == 'rto_chair_ur_date'){?>
                            <div style="margin-top: 10px;" align="right" >
                                <button type="button" id="btn_dccchair_ur" class="btn btn-sm btn-primary"><span class="glyphicon glyphicon-floppy-disk"></span> Update</button>
                            </div>
                        <?php
                        }?>

                </div>

                </form>
            </div> 

            <div style="margin-top:10px; padding:10px; background:#e6e3e1; border-radius:5px;" >
                <form id="frm_update_dccqmr" enctype="application/x-www-form-urlencoded" method="post" autocomplete="off" >

                <div class="<?php ($dcc_mode == 'dcc_sec_qmr_assign' || $dcc_mode == 'dcc_sec_qmr_ur_date') ? print 'dv_dcc_sec_active' : print 'dv_dcc_sec_inactive';?>" >

                    <div class="<?php ($dcc_mode == 'dcc_sec_qmr_assign' || $dcc_mode == 'dcc_sec_qmr_ur_date') ? print 'dcc_bb_color_active' : print 'dcc_bb_color_inactive';?>"  ><i>To be filled by DCC Secretary</i></div>

                        <table width="100%" style="border-collapse: collapse;" cellpadding="0" cellspacing="0"> 

                                <tr>
                                    <td width="10%" ><strong>QMR</strong></td>
                                    <td width="40%">
                                            <select id="slct_dcc_qmr" name="slct_dcc_qmr" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px;" <?php $dcc_mode != 'dcc_sec_qmr_assign' ? print 'disabled' : '';?> >
                                                <option value="0" >--Select QMR--</option>
                                                <?php
                                                $qdcc_qmr = mysqli_query($db," SELECT `dccmemid`, CONCAT(`fname`, ' ', `mname`, ' ', `lname`) as `fullname` FROM `tbl_dccmembers` WHERE `dcc_role_id` = '4' AND `status` = 'A' ORDER BY `fname` ASC ");
                                                while($rdcc_qmr = mysqli_fetch_array($qdcc_qmr, MYSQLI_ASSOC)){
                                                ?>
                                                    <option value="<?php print $rdcc_qmr['dccmemid']; ?>" <?php $dccqmrid == $rdcc_qmr['dccmemid'] ? print 'selected' : '' ; ?> ><?php print $rdcc_qmr['fullname']; ?></option>
                                                <?php
                                                }
                                                ?>
                                            </select>     
                                    </td>
                                    <td width="10%" ><strong>Date Given</strong></td>
                                    <td width="40%" >
                                        <input type="date" id="qmr_date_give" name="qmr_date_give" placeholder="Date Given" value="<?php print $qmr_date_give; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php $dcc_mode != 'dcc_sec_qmr_assign' ? print 'disabled' : '';?> />
                                    </td>

                                </tr>
                                <tr>
                                    <td><strong>Last Date</strong></td>
                                    <td>
                                        <input type="date" id="dcc_qmr_last_date" name="dcc_qmr_last_date" placeholder="Last Date" value="<?php print $dcc_qmr_last_date; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php $dcc_mode != 'dcc_sec_qmr_assign' ? print 'disabled' : '';?> />
                                    </td>
                                    <td><strong>Date Returned</strong></td>
                                    <td>
                                        <input type="date" id="qmr_date_return" name="qmr_date_return" placeholder="Date Given" value="<?php print $qmr_date_return; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php $dcc_mode != 'dcc_sec_qmr_ur_date' ? print 'disabled' : ''; ?> />
                                    </td>
                                </tr>
                        
                                <?php
                                if($qmr_date_give != '' && $dcc_qmr_last_date != '' && $qmr_date_return == ''){?>

                                    <tr>  
                                        <td>&nbsp;</td>
                                        <td colspan="3" >
                                            <?php
                                            if($dcc_qmr_tat < 0){
                                                print '&nbsp;<span style="color:red;" >'.$dcc_qmr_tat.' day(s) delayed.</span>';
                                            }else if($dcc_qmr_tat >= 0){
                                                print '&nbsp;<span style="color:green;" >'.$dcc_qmr_tat.' day(s) left before deadline.</span>';
                                            }?>
                                        </td>
                                    </tr>  

                                <?php
                                }else if($qmr_date_give != '' && $dcc_qmr_last_date != '' && $qmr_date_return != ''){?>
                                    <tr>  
                                        <td>&nbsp;</td>
                                        <td colspan="3" >
                                            <?php
                                            if($dcc_qmr_ret_tat < 0){
                                                print '&nbsp;<span style="color:red;" >'.$dcc_qmr_ret_tat.' day(s) delayed upon return.</span>';
                                            }else if($dcc_qmr_ret_tat >= 0){
                                                print '&nbsp;<span style="color:green;" >Returned '.$dcc_qmr_ret_tat.' day(s) before deadline.</span>';
                                            }?>
                                        </td>
                                    </tr>  
                                <?php
                                }?>

                        </table>

                        <?php 
                        if($dcc_mode == 'dcc_sec_qmr_assign'){?>

                            <div style="margin-top: 10px;" align="right" >
                                <button type="button" id="btn_assign_dccqmr" class="btn btn-sm btn-primary"><span class="glyphicon glyphicon-floppy-disk"></span> Update</button>
                            </div>

                        <?php
                        }else if($dcc_mode == 'dcc_sec_qmr_ur_date'){?>

                            <div style="margin-top: 10px;" align="right" >
                                <button type="button" id="btn_dccqmr_return" class="btn btn-sm btn-primary"><span class="glyphicon glyphicon-floppy-disk"></span> Update</button>
                            </div>

                        <?php
                        }?>

                    </div>  

                    <div class="<?php ($dcc_mode == 'rto_qmr_ur_date') ? print 'dv_dcc_sec_active' : print 'dv_dcc_sec_inactive';?>" > 

                        <div><strong>RTO (End-User)</strong></div>

                        <div class="<?php ($dcc_mode == 'rto_qmr_ur_date') ? print 'dcc_bb_color_active' : print 'dcc_bb_color_inactive';?>" ><i>To be filled by QMR</i></div> 
                        
                        <table width="100%" style="border-collapse: collapse;" cellpadding="0" cellspacing="0"> 

                            <tr>
                                <td width="10%" ><strong>Date Given</strong></td>
                                <td width="40%" >
                                    <input type="date" id="rto_qmr_date_give" name="rto_qmr_date_give" placeholder="Date Given" value="<?php print $qmr_rto_date_give; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px;" <?php print $dcc_qmr_rto; ?> />
                                </td>
                                <td width="10%" ><strong>Date Returned</strong></td>
                                <td width="40%" >
                                    <input type="date" id="rto_qmr_date_return" name="rto_qmr_date_return" placeholder="Date Returned" value="<?php print $qmr_rto_date_return; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px;" <?php $dcc_mode != 'rto_qmr_ur_date' ? print 'disabled' : ''; ?> />
                                </td>
                            </tr>
                            <tr>
                                <td width="10%" ><strong>Last Date</strong></td>
                                <td width="40%" >
                                    <input type="date" id="rto_qmr_ld" name="rto_qmr_ld" placeholder="Last Date" value="<?php print $qmr_rto_last_date; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php print $dcc_qmr_rto; ?> />
                                </td>
                                <td width="10%" ><strong>Type (Revision)</strong></td>
                                <td width="40%" >
                                    <label><input type="checkbox" name="rto_qmr_type" class="rto_qmr_type" value="MI" <?php $qmr_rto_type == 'MI' ? print 'checked ' : ''; print $dcc_qmr_rto; ?> /> Minor</label> 
                                    <label><input type="checkbox" name="rto_qmr_type" class="rto_qmr_type" value="MA" <?php $qmr_rto_type == 'MA' ? print 'checked ' : ''; print $dcc_qmr_rto; ?> /> Major</label> 
                                    
                                    <?php
                                    if($qmr_rto_date_give != '' && $qmr_rto_last_date != '' && $qmr_rto_date_return == ''){
                                           
                                        if($date_rto_qmr_tat < 0){
                                            print '&nbsp;<span style="color:red;" >'.$date_rto_qmr_tat.' day(s) delayed.</span>';
                                        }else if($date_rto_qmr_tat >= 0){
                                            print '&nbsp;<span style="color:green;" >'.$date_rto_qmr_tat.' day(s) left before deadline.</span>';
                                        }

                                    }else if($qmr_rto_date_give != '' && $qmr_rto_last_date != '' && $qmr_rto_date_return != ''){
                                        
                                        if($dcc_qmr_ret_rto_tat < 0){
                                            print '&nbsp;<span style="color:red;" >'.$dcc_qmr_ret_rto_tat.' day(s) delayed upon return.</span>';
                                        }else if($dcc_qmr_ret_rto_tat >= 0){
                                            print '&nbsp;<span style="color:green;" >Returned '.$dcc_qmr_ret_rto_tat.' day(s) before deadline.</span>';
                                        }  

                                    }
                                    ?>                                

                                </td>
                            </tr>                        
                            <tr>
                                <td  width="10%" ><strong>RTO Reason</strong></td>
                                <td colspan="3" style="border:1px solid #ccc; padding: 3px;" ><?php ($qmr_rto_reason != null && $qmr_rto_reason != '') ? print $qmr_rto_reason : print '<br /><br /><br />'; ?></td>
                            </tr>    
                            <tr>
                                <td width="10%" ></td>
                                <td colspan="3" >
                                    <label><input type="checkbox" name="dcc_qmr_nc" value="Y" <?php $dcc_qmr_nc == 'Y' ? print 'checked ' : ''; print $dcc_qmr_rto; ?>  /> No Correction</label> 
                                    <label><input type="checkbox" name="dcc_qmr_esig" value="Y" <?php $dcc_qmr_esig == 'Y' ? print 'checked ' : ''; print $dcc_qmr_rto; ?> /> Attach E-Signature</label>  
                                </td>
                            </tr>  

                        </table>
                
                        <?php 
                        if($dcc_mode == 'rto_qmr_ur_date'){?>
                            <div style="margin-top: 10px;" align="right" >
                                <button type="button" id="btn_dccqmr_ur" class="btn btn-sm btn-primary"><span class="glyphicon glyphicon-floppy-disk"></span> Update</button>
                            </div>
                        <?php
                        }?>

                </div>
                </form>
            </div> 

            <div style="margin-top: 10px;" ><strong>5. APPROVAL</strong></div>

            <div style="margin-top:10px; padding:10px; background:#e6e3e1; border-radius:5px;" >
                <form id="frm_update_approval" enctype="application/x-www-form-urlencoded" method="post" autocomplete="off" >

                <div class="<?php ($dcc_mode == 'dcc_sec_apprvl_assign' || $dcc_mode == 'dcc_sec_apprvl_ur_date') ? print 'dv_dcc_sec_active' : print 'dv_dcc_sec_inactive';?>" >

                    <div class="<?php ($dcc_mode == 'dcc_sec_apprvl_assign' || $dcc_mode == 'dcc_sec_apprvl_ur_date') ? print 'dcc_bb_color_active' : print 'dcc_bb_color_inactive';?>" > <i style="color:#b85906;" >To be filled by DCC Secretary</i> </div>

                    <table width="100%" style="border-collapse: collapse;" cellpadding="0" cellspacing="0">
                        <tr>
                            <td width="10%" ><strong>Approval</strong></td>
                            <td width="90%" colspan="3" >

                                <select id="slct_dcc_apprv" name="slct_dcc_apprv" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px;" <?php $dcc_mode != 'dcc_sec_apprvl_assign' ? print 'disabled' : '';?> >
                                    <option value="0" >--Select Approval--</option>
                                    <?php
                                    $qdcc_apprv = mysqli_query($db," SELECT `dccmemid`, CONCAT(`fname`, ' ', `mname`, ' ', `lname`) as `fullname` FROM `tbl_dccmembers` WHERE `dcc_role_id` = '5' AND `status` = 'A' ORDER BY `fname` ASC ");
                                    while($rdcc_apprv = mysqli_fetch_array($qdcc_apprv, MYSQLI_ASSOC)){
                                    ?>
                                        <option value="<?php print $rdcc_apprv['dccmemid']; ?>" <?php $dccapprvid == $rdcc_apprv['dccmemid'] ? print 'selected' : '' ; ?> ><?php print $rdcc_apprv['fullname']; ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>     

                            </td>
                        </tr>
                        <tr>
                            <td width="10%" ><strong>Date Given</strong></td>
                            <td width="40%" >
                                <input type="date" id="approve_date_give" name="approve_date_give" placeholder="Date Given" value="<?php print $approve_date_give; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php $dcc_mode != 'dcc_sec_apprvl_assign' ? print 'disabled' : '';?> />
                            </td>
                            <td width="10%" ><strong>Date Returned</strong></td>
                            <td width="40%" >
                                <input type="date" id="approve_date_return" name="approve_date_return" placeholder="Date Returned" value="<?php print $approve_date_return; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php $dcc_mode != 'dcc_sec_apprvl_ur_date' ? print 'disabled' : ''; ?>/>
                            </td>
                        </tr>

                        <!--
                        <tr>
                            <td colspan="4"><strong>Retroactive Effectivity Date?</strong> 
                                <label><input type="checkbox" value="Y" class="chk_state_evid" name="chk_evid_y" <?php $is_date_retroactive == 'Y' ? print 'checked' : ''; print $dcc_approval; ?> /> Yes</label>  
                                <label><input type="checkbox" value="N" class="chk_state_evid" <?php print $dcc_approval; ?> /> No</label></td>
                        </tr>
                        <tr id="tr_state_evid" <?php $is_date_retroactive != 'Y' ? print 'style="display:none;"' : ''; ?> >
                            <td  width="10%" valign="top" ><strong>State Evidence</strong></td>
                            <td colspan="3"><textarea id="approve_state_evid" name="approve_state_evid" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " rows="2" <?php print $dcc_approval; ?> ><?php $is_date_retroactive == 'Y' ? print $state_evid : ''; ?></textarea></td>
                        </tr>-->

                    </table>
                  
                    <?php 
                    if($dcc_mode == 'dcc_sec_apprvl_assign'){?>

                        <div style="margin-top: 10px;" align="right" >
                            <button type="button" id="btn_assign_dccapprvl" class="btn btn-sm btn-primary"><span class="glyphicon glyphicon-floppy-disk"></span> Update</button>
                        </div>

                    <?php
                    }else if($dcc_mode == 'dcc_sec_apprvl_ur_date'){?>

                        <div style="margin-top: 10px;" align="right" >
                            <button type="button" id="btn_dccapprvl_return" class="btn btn-sm btn-primary"><span class="glyphicon glyphicon-floppy-disk"></span> Update</button>
                        </div>

                    <?php
                    }?>

                </div>

                <div class="<?php ($dcc_mode == 'rto_apprvl_ur_date') ? print 'dv_dcc_sec_active' : print 'dv_dcc_sec_inactive';?>" >

                    <div><strong>RTO (End-User)</strong></div>

                    <div class="<?php ($dcc_mode == 'rto_apprvl_ur_date') ? print 'dcc_bb_color_active' : print 'dcc_bb_color_inactive';?>" ><i>To be filled by Approval</i></div> 

                    <table width="100%" style="border-collapse: collapse;" cellpadding="0" cellspacing="0">

                        <tr>
                            <td width="10%" ><strong>Date Given</strong></td>
                            <td width="40%" >
                                <input type="date" id="rto_approve_date_give" name="rto_approve_date_give" placeholder="Date Given" value="<?php print $approve_rto_date_give; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php print $dcc_approval_rto; ?> /></td>
                            <td width="10%" ><strong>Date Returned</strong></td>
                            <td width="40%" ><input type="date" id="rto_approve_date_return" name="rto_approve_date_return" placeholder="Date Returned" value="<?php print $approve_rto_date_return; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php $dcc_mode != 'rto_apprvl_ur_date' ? print 'disabled' : ''; ?> /></td>
                        </tr>
                        <tr>
                            <td width="10%" ><strong>Last Date</strong></td>
                            <td width="40%" >
                                <input type="date" id="rto_approve_ld" name="rto_approve_ld" placeholder="Last Date" value="<?php print $approve_rto_last_date; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php print $dcc_approval_rto; ?> />
                            </td>
                            <td width="10%" ><strong>Type (Revision)</strong></td>
                            <td width="40%" >
                                <label><input type="checkbox" name="rto_approve_type" class="rto_approve_type" value="MI" <?php $approve_rto_type == 'MI' ? print 'checked ' : ''; print $dcc_approval_rto; ?> /> Minor</label> 
                                <label><input type="checkbox" name="rto_approve_type" class="rto_approve_type" value="MA" <?php $approve_rto_type == 'MA' ? print 'checked ' : ''; print $dcc_approval_rto; ?> /> Major</label> 

                                <?php
                                if($approve_rto_date_give != '' && $approve_rto_last_date != '' && $approve_rto_date_return == ''){
                                       
                                    if($date_rto_apprvl_tat < 0){
                                        print '&nbsp;<span style="color:red;" >'.$date_rto_apprvl_tat.' day(s) delayed.</span>';
                                    }else if($date_rto_apprvl_tat >= 0){
                                        print '&nbsp;<span style="color:green;" >'.$date_rto_apprvl_tat.' day(s) left before deadline.</span>';
                                    }

                                }else if($approve_rto_date_give != '' && $approve_rto_last_date != '' && $approve_rto_date_return != ''){
                                    
                                    if($dcc_apprvl_ret_rto_tat < 0){
                                        print '&nbsp;<span style="color:red;" >'.$dcc_apprvl_ret_rto_tat.' day(s) delayed upon return.</span>';
                                    }else if($dcc_apprvl_ret_rto_tat >= 0){
                                        print '&nbsp;<span style="color:green;" >Returned '.$dcc_apprvl_ret_rto_tat.' day(s) before deadline.</span>';
                                    }  

                                }
                                ?>                              

                            </td>
                        </tr> 
                        <tr>
                            <td width="10%" ><strong>RTO Reason</strong></td>
                            <td colspan="3" style="border:1px solid #ccc; padding: 3px;" ><?php ($approve_rto_date_reason != null && $approve_rto_date_reason != '') ? print $approve_rto_date_reason : print '<br /><br /><br />'; ?></td>
                        </tr>                        
                    </table>

                    <?php 
                    if($dcc_mode == 'rto_apprvl_ur_date'){?>
                        <div style="margin-top: 10px;" align="right" >
                            <button type="button" id="btn_dccqpprvl_ur" class="btn btn-sm btn-primary"><span class="glyphicon glyphicon-floppy-disk"></span> Update</button>
                        </div>
                    <?php
                    }?> 

                </div>

                </form>               
            </div> 

            <div style="margin-top: 10px;" ><strong>6. ACTION BY THE DOCUMENTS/RECORDS COORDINATOR</strong></div>

            <div style="margin-top:10px; padding:10px; background:#e6e3e1; border-radius:5px;" >
                <form id="frm_update6" enctype="application/x-www-form-urlencoded" method="post" autocomplete="off" >
                <div style="margin-top:5px;" >
                    <table width="100%" style="border-collapse: collapse;" cellpadding="0" cellspacing="0">
                        <tr>
                            <td width="25%" ><strong>Document Amended/Prepared</strong></td>
                            <td width="75%" ><input type="date" id="doc_amend_prep" name="doc_amend_prep" value="<?php print $doc_amend_prep_date; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " disabled /></td>
                        </tr>
                        <tr>
                            <td><strong>Document History Log Updated</strong></td>
                            <td><input type="date" id="doc_hist_date" name="doc_hist_date" value="<?php print $doc_hist_log_date; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " disabled /></td>
                        </tr>
                         <tr>
                            <td><strong>Masterlist Updated</strong></td>
                            <td><input type="date" id="doc_master_date" name="doc_master_date" value="<?php print $masterdate; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " disabled /></td>
                        </tr>
                         <tr>
                            <td><strong>Document Uploaded</strong></td>
                            <td><input type="date" id="doc_upload_date" name="doc_upload_date" value="<?php print $doc_upload_date; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " disabled /></td>
                        </tr>                                                                                 
                    </table>
                </div> 
                </form>
            </div>
                 
            <div style="margin-top:10px;" align="center" >
                <button type="button" onclick="btn_back()" class="btn btn-default btn-sm" ><span class="glyphicon glyphicon-chevron-left" ></span> Back</button>
                <!-- &nbsp;&nbsp;<button type="button" id="btn_update" class="btn btn-primary btn-sm"  ><span class="glyphicon glyphicon-floppy-disk" ></span> Update</button> -->
            </div>
        </div>
        <?php include '../footer.php'; ?>    
        </div>    
        
    </div>    
</body>
</html>
