<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");


$dcc_mem     = 'disabled';
$dcc_mem_rto = 'disabled';
$dcc_chair   = 'disabled';
$dcc_chair_rto    = 'disabled';
$dcc_qmr          = 'disabled';
$dcc_qmr_rto      = 'disabled';
$dcc_approval     = 'disabled';
$dcc_approval_rto = 'disabled';


$css_dccmem_bg_color = '';
$css_dccchair_bg_color = '';
$css_dccqmr_bg_color   = '';
if($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '1'){

    $dcc_mem     = '';
    $dcc_mem_rto = '';
    $dcc_chair   = '';
    $dcc_chair_rto    = '';
    $dcc_qmr          = '';
    $dcc_qmr_rto      = '';
    $dcc_approval     = '';
    $dcc_approval_rto = '';

}else if($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '2'){

    #$dcc_mem     = '';
    $dcc_mem_rto = '';
    #$dcc_chair   = '';
    #$dcc_chair_rto    = '';
    #$dcc_qmr          = '';
    #$dcc_qmr_rto      = '';
    #$dcc_approval     = '';
    #$dcc_approval_rto = '';  

    $css_dccmem_bg_color = 'style="background-color: #c8e3cf;"';

}else if($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '3'){

    $dcc_chair_rto    = ''; 
    $css_dccchair_bg_color = 'style="background-color: #c8e3cf;"';

}else if($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '4'){

    $dcc_qmr_rto = '';
    $css_dccqmr_bg_color = 'style="background-color: #c8e3cf;"';

}else if($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '5'){

    $dcc_approval_rto = '';

}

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

    divID = 0;  

    //document.getElementById("test_qmr_div").scrollIntoView({behavior: "smooth",block: "center"});

    $('input.chkstat').on('click', function(){
        $('input.chkstat').not(this).prop('checked', false);
        docstat = $(this).val();

        $('input#docstatus').val(docstat);

        if(docstat == 'R'){
            $('tr#tr_rev_input').show();
            //$('tr#tr_rev').show();
        
        }else{
            $('tr#tr_rev_input').hide();
            //$('tr#tr_rev').hide();
        }

    });

    $('select#scltdoctype').on('change', function(){
        n_doctypeid = $(this).val();
        $('input#doctypeid').val(n_doctypeid); 

        if(parseInt($(this).val()) == 3){
            $('tr#tr_interface').show();
        }else{
            $('tr#tr_interface').hide();
        }

    }); 

    $('#btn_update_123').on("click", function(){
        
        //var docstatid = $('input#docstatid').val();
        var docid   = $('input#docid').val();
        var doccode = $('input#doccode').val();
        var docstat = $('input#docstatus').val();
        //var hid_page   = $('#hid_page').val(); 
        //var hid_s_desc = $('#hid_s_desc').val(); 
        //var hid_year = $('#hid_year').val();

        if(docstat == 'N'){

            if(isWhitespaceOrEmpty(doccode)){
                alert('Document No. is required!');
                 $('input#doccode').focus();
            }else{

                $.ajax({
                    type: "POST",
                    cache : false,            
                    url: 'check_docno_duplicate.php',
                    data: {docid:docid, doccode:doccode},
                    dataType:"html"
                }).done( function(data){

                    if(data == '1'){
                        alert('Cannot save! Document No. already exists!');
                    }else{

                        var frm_update_docstat = new FormData($('form#frm_update_docstat')[0]);
                        $.ajax({
                            type: "POST",
                            cache : false,
                            contentType: false,
                            processData: false,             
                            url: 'update_exec_123.php',
                            data: frm_update_docstat,
                            dataType:"text"
                        }).done(function(response){

                            if(response == ''){
                                alert('Document Status has been succesfully updated!');
                                window.open(window.location.href,'_self');   
                            }else{
                                alert(response);
                                window.open(window.location.href,'_self');                
                            }

                        });
                    }

                });

            }


        }else{

            var frm_update_docstat = new FormData($('form#frm_update_docstat')[0]);
            $.ajax({
                type: "POST",
                cache : false,
                contentType: false,
                processData: false,             
                url: 'update_exec_123.php',
                data: frm_update_docstat,
                dataType:"text"
            }).done(function(response){
                //alert(response);
                if(response == ''){
                    alert('Document Status has been succesfully updated!');
                    window.open(window.location.href,'_self');   
                }else{
                    alert(response);
                    window.open(window.location.href,'_self');                
                }

            });

        }
    
        
    });

    $('#btn_update_4_dccmem').on("click", function(){

            var docstatid = $('input#docstatid').val();
            var frm_update_dccmem = $('form#frm_update_dccmem').serialize();

            $.ajax({
                type: "POST",
                url: 'update_exec_4_dcc_mem.php',
                cache:false,            
                data: frm_update_dccmem+'&docstatid='+docstatid,
                dataType:"text"
            }).done(function(response){
                //alert(response);
                if(response == ''){
                    alert('Document Status has been succesfully updated!');
                    window.open(window.location.href,'_self');   
                }else{
                    alert(response);
                    window.open(window.location.href,'_self');                
                }

            });        
    
    });    


    $('#btn_update_4_dccchair').on("click", function(){

            var docstatid = $('input#docstatid').val();
            var frm_update_dccchair = $('form#frm_update_dccchair').serialize();

            $.ajax({
                type: "POST",
                url: 'update_exec_4_dcc_chair.php',
                cache:false,            
                data: frm_update_dccchair+'&docstatid='+docstatid,
                dataType:"text"
            }).done(function(response){
                //alert(response);
                if(response == ''){
                    alert('Document Status has been succesfully updated!');
                    window.open(window.location.href,'_self');   
                }else{
                    alert(response);
                    window.open(window.location.href,'_self');                
                }

            });        
    
    });    


    $('#btn_update4_dccqmr').on("click", function(){

            var docstatid = $('input#docstatid').val();
            var frm_update_dccqmr = $('form#frm_update_dccqmr').serialize();

            $.ajax({
                type: "POST",
                url: 'update_exec_4_dcc_qmr.php',
                cache:false,            
                data: frm_update_dccqmr+'&docstatid='+docstatid,
                dataType:"text"
            }).done(function(response){
                //alert(response);
                if(response == ''){
                    alert('Document Status has been succesfully updated!');
                    window.open(window.location.href,'_self');   
                }else{
                    alert(response);
                    window.open(window.location.href,'_self');                
                }

            });        
    
    });   


    $('#btn_update_5').on("click", function(){

            var docstatid = $('input#docstatid').val();
            var frm_update_approval = $('form#frm_update_approval').serialize();

            $.ajax({
                type: "POST",
                url: 'update_exec_5.php',
                cache:false,            
                data: frm_update_approval+'&docstatid='+docstatid,
                dataType:"text"
            }).done(function(response){
                //alert(response);
                if(response == ''){
                    alert('Document Status has been succesfully updated!');
                    window.open(window.location.href,'_self');   
                }else{
                    alert(response);
                    window.open(window.location.href,'_self');                
                }

            });        
    
    });   


    $('#btn_update_6').on("click", function(){

            var docstatid = $('input#docstatid').val();
            var frm_update6 = $('form#frm_update6').serialize();

            $.ajax({
                type: "POST",
                url: 'update_exec_6.php',
                cache:false,            
                data: frm_update6+'&docstatid='+docstatid,
                dataType:"text"
            }).done(function(response){
                //alert(response);
                if(response == ''){
                    alert('Document Status has been succesfully updated!');
                    window.open(window.location.href,'_self');   
                }else{
                    alert(response);
                    window.open(window.location.href,'_self');                
                }

            });        
    
    });     

    
    $('#btn_back').on("click", function(){

        var hid_page   = $('#hid_page').val();
        var hid_s_desc = $('#hid_s_desc').val();
        var hid_year   = $('#hid_year').val();
        var hid_dcc_stat  = $('#hid_dcc_stat').val();
        var hid_filter = $('#hid_filter').val();
        
        if(isWhitespaceOrEmpty(hid_s_desc)){
            window.open('../doc_stat/index.php?page='+hid_page+'&year='+hid_year+'&filter='+hid_filter+'&dcc_stat='+hid_dcc_stat,'_self');       
        }else{
            window.open('../doc_stat/index.php?search=true&page='+hid_page+'&searchval='+encodeURIComponent(hid_s_desc)+'&year='+hid_year+'&filter='+hid_filter+'&dcc_stat='+hid_dcc_stat,'_self');    
        }
        
    });

    //$('tr#tr_state_evid').hide();
    $('input.chk_state_evid').on('click', function(){
        $('input.chk_state_evid').not(this).prop('checked', false);

        if($(this).val() == 'Y')
        $('tr#tr_state_evid').show();
        else
        $('tr#tr_state_evid').hide();    

    });

    $('input.dcc_mem_rto_type').on('click', function(){
        $('input.dcc_mem_rto_type').not(this).prop('checked', false);
    });

    $('input.dcc_chair_rto_type').on('click', function(){
        $('input.dcc_chair_rto_type').not(this).prop('checked', false);
    });

    $('input.rto_qmr_type').on('click', function(){
        $('input.rto_qmr_type').not(this).prop('checked', false);
    });

    $('input.rto_approve_type').on('click', function(){
        $('input.rto_approve_type').not(this).prop('checked', false);
    });    


    $(document).on('click', 'button#btn_slctoff', function(){

        var offid = parseInt($('select#slctoff').val());
        var offname = $('option:selected', 'select#slctoff').attr('offname');
        //alert(offname);
        var checkdup = 0;

        if($('select#slctoff').val() == '0'){
            alert('Select Office!');
        }else{

            $(".offlist").each(function(){
                if(parseInt($(this).val()) == offid){
                    checkdup++;
                }
            });
            
            if(checkdup != 0){
                alert("Office already on the list. Please select another.");
            }else{
                divID++;
                $('#tbodlist').append('<tr class="diccl'+divID+'" ><td width="400" ><input type="hidden" class="offlist" name="offid[]" value="'+offid+'" />'+offname+'</td><td align="center" width="50"><button type="button" class="btn btn-danger btn-xs" onclick="deloff('+divID+')" > <span class="glyphicon glyphicon-trash" ></span></button></td></tr>');
            }            
        }
        

    });


    $('button#btn_file_add_rem').on('click', function(){
        var fileid = $(this).attr('fileid');
        var file_fullname = $('input#file_fullname').val();
        var file_remarks  = $('textarea#file_remarks').val();

        $('#tbodfile_rem').append('<tr><td><input type="hidden" name="fl_fileid[]" value="'+fileid+'" /><input type="text" name="flname[]" class="flname" value="'+file_fullname+'" /></td><td><textarea name="flremarks[]" class="flremarks" rows="1" >'+file_remarks+'</textarea></td><td align="center"><button type="button" class="btn btn-danger btn-xs del_file_rem" > <span class="glyphicon glyphicon-trash" ></span></button></td></tr>');

        //$('input#file_fullname').val('');
        $('textarea#file_remarks').val('');

        var tbod_fl_rem = $('tbody#tbodfile_rem'); 

        var btn_file_remove = tbod_fl_rem.find('button.del_file_rem');
        btn_file_remove.off();
        btn_file_remove.on('click', function(){

                $(this).parent().parent().hide();
                $(this).parent().parent().html('');

        });
        
    });


    $('div#div_newfile').hide();
    $('button#btn_replace_file').on('click', function(){
        $('div#div_file').hide();
        $('div#div_newfile').show();

    });   

    $('button#btn_cancel_file').on('click', function(){
        $('input#attachment').val(null);
        $('div#div_newfile').hide();
        $('div#div_file').show();

    });   
     
    $('div#div_newform').hide();
    $('button#btn_replace_form').on('click', function(){
        $('div#div_form').hide();
        $('div#div_newform').show();

    });   

    $('button#btn_cancel_form').on('click', function(){
        $('input#attachform').val(null);
        $('div#div_newform').hide();
        $('div#div_form').show();

    }); 

    $('div#div_new_hl').hide();
    $('button#btn_replace_hl').on('click', function(){
        $('div#div_hl').hide();
        $('div#div_new_hl').show();

    });   

    $('button#btn_cancel_hl').on('click', function(){
        $('input#attach_hl').val(null);
        $('div#div_new_hl').hide();
        $('div#div_hl').show();

    });


    $('input.chkbx_fl_p').on('click', function(){

        if($('input#chkbx_fl_p_'+$(this).val()).prop('checked') == true){
            $('input#chkbx_fl_a_'+$(this).val()).prop('checked',false);
        }

    });

    $('input.chkbx_fl_a').on('click', function(){

        if($('input#chkbx_fl_a_'+$(this).val()).prop('checked') == true){
            $('input#chkbx_fl_p_'+$(this).val()).prop('checked',false);
        }

    });


    $('input.chkbx_frm_p').on('click', function(){

        if($('input#chkbx_frm_p_'+$(this).val()).prop('checked') == true){
            $('input#chkbx_frm_a_'+$(this).val()).prop('checked',false);
        }

    });

    $('input.chkbx_frm_a').on('click', function(){

        if($('input#chkbx_frm_a_'+$(this).val()).prop('checked') == true){
            $('input#chkbx_frm_p_'+$(this).val()).prop('checked',false);
        }

    });    
    

    $('input.chkbx_rhl_p').on('click', function(){

        if($('input#chkbx_rhl_p_'+$(this).val()).prop('checked') == true){
            $('input#chkbx_rhl_a_'+$(this).val()).prop('checked',false);
        }

    });

    $('input.chkbx_rhl_a').on('click', function(){

        if($('input#chkbx_rhl_a_'+$(this).val()).prop('checked') == true){
            $('input#chkbx_rhl_p_'+$(this).val()).prop('checked',false);
        }

    });  


    $('div#div_new_pia').hide();
    $('button#btn_rep_piaform').on('click', function(){
        $('div#div_pia').hide();
        $('div#div_new_pia').show();

    }); 

    $(document).on("click","input.chkbx_yes",function(){

        if($('input#yes_'+$(this).val()).prop('checked') == true){
            $('input#no_'+$(this).val()).prop('checked',false);

            $('tr#tr_pia_form').show();
        }else{
            $('tr#tr_pia_form').hide();
        }

    });


    $(document).on("click","input.chkbx_no",function(){

        var counter_yes = 0;

        if($('input#no_'+$(this).val()).prop('checked') == true){
            $('input#yes_'+$(this).val()).prop('checked',false);

                $('input.chkbx_yes').each(function(){

                    if($(this).prop('checked') == true){
                        counter_yes++;
                    }

                });
        }  

        if(counter_yes > 0)  
        $('tr#tr_pia_form').show();
        else
        $('tr#tr_pia_form').hide();
    
    });

    $(document).on("click","button#btn_dl_piaform",function(){

        var con_dl_piaform = confirm("Download PIA Form?");

        if(con_dl_piaform == true){
            window.open('../dcrrf/pia_dl.php','_self');
        }
        
    });

});

function btn_form_add_rem(){
    
    var form_fullname = $('#form_fullname').val();
    var form_remarks  = $('#form_remarks').val();

    $('#tbodform_rem').append('<tr><td><input type="hidden" name="frm_formid[]" value="1" /><input type="text" name="frmname[]" class="frmname" value="'+form_fullname+'" /></td><td><textarea name="frmremarks[]" class="frmremarks" rows="1" >'+form_remarks+'</textarea></td><td align="center"><button type="button" class="btn btn-danger btn-xs del_form_rem" > <span class="glyphicon glyphicon-trash" ></span></button></td></tr>');

    //$('input#form_fullname'+formid).val('');
    $('textarea#form_remarks').val('');

    var tbod_frm_rem = $('tbody#tbodform_rem'); 

    var btn_frm_remove = tbod_frm_rem.find('button.del_form_rem');
    btn_frm_remove.off();
    btn_frm_remove.on('click', function(){

            $(this).parent().parent().hide();
            $(this).parent().parent().html('');

    });    


}




function isWhitespaceOrEmpty(text) {
   return !/[^\s]/.test(text);
}   

function btn_rmv_fl_rem(file_rem_id){
    
    var con_rmv_fl = confirm("Are you sure you want to delete remarks?\nThis will be permanently deleted.");
    if(con_rmv_fl == true){
        
        $.ajax({
           url: 'del_fl_remarks_exec.php',
           dataType : "html",
           cache : false,        
           type: "POST",
           data: {file_rem_id:file_rem_id},  
        }).done(function(response){
            //alert(response);
            alert("Remarks successfully deleted!");
            window.open(window.location.href,'_self'); 
            
        });        
        

    }

} 

function btn_rmv_frm_rem(form_rem_id){
    
    var con_rmv_frm = confirm("Are you sure you want to delete remarks?\nThis will be permanently deleted.");
    if(con_rmv_frm == true){
        
        $.ajax({
           url: 'del_frm_remarks_exec.php',
           dataType : "html",
           cache : false,        
           type: "POST",
           data: {form_rem_id:form_rem_id},  
        }).done(function(response){

            alert("Remarks successfully deleted!");
            window.open(window.location.href,'_self'); 
        });        
        

    }

} 
  
function deloff(idval){
    $('.diccl'+idval).hide();
    $('.diccl'+idval).html('');
    var condel = confirm('Are you sure you want to delete office?');

} 

function delofflist(deloffid){
    
    var condeloff = confirm("Are you sure you want to delete office?\nThis will be permanently deleted.");
    if(condeloff == true){
        
        $.ajax({
           url: '../edit/deloffice.php',
           dataType : "html",
           cache : false,        
           type: "POST",
           data: {audid:deloffid},  
        }).done(function(response){
            //alert(response);
            alert("Office successfully deleted!");
            $('.trofflist'+deloffid).hide('');
            $('.trofflist'+deloffid).html('');
            
        });        
        

    }

} 
</script> 

<style>

.flname, .frmname{
    width: 100%;
}

.flremarks, .frmremarks{
    width: 100%;
}

</style>

</head>

    
<body style="margin:0; padding:0; font-family:Arial; font-size:12px; background:#F5F5F5; " >

    <div class="mainPanel" style="width:100%;" >
        <?php include '../header3.php'; ?>

        <div style="width:70%; margin:0 auto; " >
            
        <?php
        include '../connect.php';
        extract($_GET);  

        $userid = $_SESSION['userid'];
        $quser  = mysqli_query($db," SELECT CONCAT(`fname`,' ',`mname`,' ',`lname`) AS `user_fullname` FROM `tbl_user` WHERE `userid` = '$userid' ");
        $ruser  = mysqli_fetch_array($quser, MYSQLI_ASSOC);
        $user_fullname = $ruser['user_fullname'];

        $qdocstat = mysqli_query($db," 

        SELECT 
            `tbl_doc_stat`.`docstatid`,
            `tbl_doc_stat`.`docid`,
            `tbl_doc_stat`.`doctypeid`,
            `tbl_doc_stat`.`catid`,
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

            `tbl_doc_stat`.`dcc_chair_id`,
            `tbl_doc_stat`.`dcc_chair_give`,
            `tbl_doc_stat`.`dcc_chair_return`,
            `tbl_doc_stat`.`dcc_chair_last_date`,

            `tbl_doc_stat`.`dcc_qmr_id`,
            `tbl_doc_stat`.`qmr_name`,
            `tbl_doc_stat`.`qmr_date_give`,
            `tbl_doc_stat`.`qmr_date_return`,
            `tbl_doc_stat`.`dcc_qmr_last_date`,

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
            `tbl_doc_stat_rto`.`dcc_mem_rto_reason`,
            `tbl_doc_stat_rto`.`dcc_mem_rto_last_date`,
            `tbl_doc_stat_rto`.`dcc_mem_rto_type`,
            `tbl_doc_stat_rto`.`dcc_mem_nc`,
            `tbl_doc_stat_rto`.`dcc_mem_esig`,

            `tbl_doc_stat_rto`.`dcc_chair_rto_date_give`,
            `tbl_doc_stat_rto`.`dcc_chair_rto_date_return`,   
            `tbl_doc_stat_rto`.`dcc_chair_rto_reason`,
            `tbl_doc_stat_rto`.`dcc_chair_rto_last_date`,
            `tbl_doc_stat_rto`.`dcc_chair_rto_type`,
            `tbl_doc_stat_rto`.`dcc_chair_nc`,
            `tbl_doc_stat_rto`.`dcc_chair_esig`,            

            `tbl_doc_stat_rto`.`qmr_rto_date_give`,
            `tbl_doc_stat_rto`.`qmr_rto_date_return`,
            `tbl_doc_stat_rto`.`qmr_rto_reason`,
            `tbl_doc_stat_rto`.`qmr_rto_last_date`,
            `tbl_doc_stat_rto`.`qmr_rto_type`,
            `tbl_doc_stat_rto`.`dcc_qmr_nc`,
            `tbl_doc_stat_rto`.`dcc_qmr_esig`,

            `tbl_doc_stat_rto`.`approve_rto_date_give`,
            `tbl_doc_stat_rto`.`approve_rto_date_return`,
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
        $datesubmit  = ($rdocstat['datesubmit'] != null) ? date('Y-m-d', strtotime($rdocstat['datesubmit'])) : '';
        $offname     = $rdocstat['officeName'];
        $offid       = $rdocstat['officeid'];
        $mantitle    = $rdocstat['manualtitle'];
        $doctitle    = $rdocstat['doctitle'];
        $doccat      = $rdocstat['category'];
        $doccatid    = $rdocstat['catid'];
        $doctypeid   = $rdocstat['doctypeid'];
        $doctypename = $rdocstat['doctypename'];
        $docno       = ($rdocstat['docno'] != null && $rdocstat['docno'] != '') ? $rdocstat['docno'] : 'Pending';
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

        $dcc_chair_give       = ($rdocstat['dcc_chair_give'] != null) ? date('Y-m-d', strtotime($rdocstat['dcc_chair_give'])) : ''; 
        $dcc_chair_return     = ($rdocstat['dcc_chair_return'] != null) ? date('Y-m-d', strtotime($rdocstat['dcc_chair_return'])) : '';  
        $dcc_chair_last_date  = ($rdocstat['dcc_chair_last_date'] != null) ? date('Y-m-d', strtotime($rdocstat['dcc_chair_last_date'])) : '';  

        $qmr_name             = ($rdocstat['qmr_name'] != null ) ? $rdocstat['qmr_name'] : 'MARIA CRISTINA J. DULAY, MD, FPCP' ;
        $qmr_date_give        = ($rdocstat['qmr_date_give'] != null) ? date('Y-m-d', strtotime($rdocstat['qmr_date_give'])) : '';  
        $qmr_date_return      = ($rdocstat['qmr_date_return'] != null) ? date('Y-m-d', strtotime($rdocstat['qmr_date_return'])) : '';  
        $dcc_qmr_last_date    = ($rdocstat['dcc_qmr_last_date'] != null) ? date('Y-m-d', strtotime($rdocstat['dcc_qmr_last_date'])) : '';  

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
        $dcc_mem_rto_reason         = $rdocstat['dcc_mem_rto_reason']; 
        $dcc_mem_rto_last_date      = ($rdocstat['dcc_mem_rto_last_date'] != null) ? date('Y-m-d', strtotime($rdocstat['dcc_mem_rto_last_date'])) : ''; 
        $dcc_mem_rto_type           = $rdocstat['dcc_mem_rto_type']; 
        $dcc_mem_nc                 = $rdocstat['dcc_mem_nc']; 
        $dcc_mem_esig               = $rdocstat['dcc_mem_esig']; 
        
        $dcc_chair_rto_date_give    = ($rdocstat['dcc_chair_rto_date_give'] != null) ? date('Y-m-d', strtotime($rdocstat['dcc_chair_rto_date_give'])) : ''; 
        $dcc_chair_rto_date_return  = ($rdocstat['dcc_chair_rto_date_return'] != null) ? date('Y-m-d', strtotime($rdocstat['dcc_chair_rto_date_return'])) : ''; 
        $dcc_chair_rto_reason       = $rdocstat['dcc_chair_rto_reason']; 
        $dcc_chair_rto_last_date    = ($rdocstat['dcc_chair_rto_last_date'] != null) ? date('Y-m-d', strtotime($rdocstat['dcc_chair_rto_last_date'])) : ''; 
        $dcc_chair_rto_type         = $rdocstat['dcc_chair_rto_type']; 
        $dcc_chair_nc               = $rdocstat['dcc_chair_nc'];
        $dcc_chair_esig               = $rdocstat['dcc_chair_esig'];  

        $qmr_rto_date_give          = ($rdocstat['qmr_rto_date_give'] != null) ? date('Y-m-d', strtotime($rdocstat['qmr_rto_date_give'])) : ''; 
        $qmr_rto_date_return        = ($rdocstat['qmr_rto_date_return'] != null) ? date('Y-m-d', strtotime($rdocstat['qmr_rto_date_return'])) : ''; 
        $qmr_rto_reason             = $rdocstat['qmr_rto_reason']; 
        $qmr_rto_last_date          = ($rdocstat['qmr_rto_last_date'] != null) ? date('Y-m-d', strtotime($rdocstat['qmr_rto_last_date'])) : ''; 
        $qmr_rto_type               = $rdocstat['qmr_rto_type']; 
        $dcc_qmr_nc                 = $rdocstat['dcc_qmr_nc']; 
        $dcc_qmr_esig               = $rdocstat['dcc_qmr_esig']; 


        $approve_rto_date_give      = ($rdocstat['approve_rto_date_give'] != null) ? date('Y-m-d', strtotime($rdocstat['approve_rto_date_give'])) : ''; 
        $approve_rto_date_return    = ($rdocstat['approve_rto_date_return'] != null) ? date('Y-m-d', strtotime($rdocstat['approve_rto_date_return'])) : ''; 
        $approve_rto_date_reason    = $rdocstat['approve_rto_date_reason'];
        $approve_rto_last_date      = ($rdocstat['approve_rto_last_date'] != null) ? date('Y-m-d', strtotime($rdocstat['approve_rto_last_date'])) : ''; 
        $approve_rto_type           = $rdocstat['approve_rto_type'];

        ?>   

        <input type="hidden" id="hid_page" value="<?php print $page; ?>" />
        <input type="hidden" id="hid_s_desc" value="<?php print $s_desc; ?>" /> 
        <input type="hidden" id="hid_year" value="<?php print $year; ?>" /> 
        <input type="hidden" id="hid_filter" value="<?php print $filter; ?>" />
        <input type="hidden" id="hid_dcc_stat" value="<?php print $dcc_stat; ?>"  >
        
        <div class="contentPanel" style="margin-top:5px; padding:30px; border:1px solid #ccc; background:#fff; ">
            
            <div style="color:#444; font-size:18px; " >
                <div style="float:left;" >Document Status</div>
<!--                 <div style="float:left; margin-left:3px; " >
                    <div style="float:left; margin-left:5px; " id="loadhere" ></div>
                </div> -->
                <div style="float: right" >
                    <a href="../dcrrf/viewdcrrf.php?docstatid=<?php print $docstatid; ?>" target="_blank" <?php ($docno == 'Pending') ? print 'style="color:orange;"' : ''; ?> ><?php print $docno; ?></a>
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
                        <td><input type="text" name="initiator" id="initiator" style="width: 100%;" value="<?php print $initiator; ?>"  /></td>
                        <td><input type="date" name="datereq" id="datereq" style="width: 100%;" value="<?php print $datesubmit; ?>"  /></td>
                        <td><?php print $offname; ?></td>
                    </tr>
                    <tr>
                        <td style="background-color:#e3e3e3; padding: 2px;" colspan="2" ><strong>1. DETAILS OF DOCUMENT TO BE PREPARED/REVISED/DELETED</strong></td>
                        <td style="background-color:#e3e3e3; padding: 2px;" >&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="padding: 5px;" colspan="2" id="tddoc" >
                            <table style="border-collapse: collapse;" border="1" width="100%">
                                <tr>
                                    <td style="background-color:#e3e3e3; padding: 2px;"  width="20%"><strong>Document ID</strong></td>
                                    <td><textarea style="width:100%;" name="doc_id_no"  id="doc_id_no" rows="1"><?php print $rdocstat['docno']; ?></textarea></td>
                                </tr>                                
                                <tr>
                                    <td style="background-color:#e3e3e3; padding: 2px;"><strong>Document Title</strong></td>
                                    <td><textarea style="width:100%;" name="doctitle"  id="doctitle" rows="1"><?php print $doctitle; ?></textarea></td>
                                </tr>
                                <tr>
                                    <td style="background-color:#e3e3e3; padding: 2px;"><strong>Document Category</strong></td>
                                    <td>
                                        <select style="width:100%; padding:3px;" id="scltdoccat" name="scltdoccat" >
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
                                                <option value="<?php print $rdoccat['catid']; ?>" doccatname="<?php print $rdoccat['catname']; ?>" <?php $rdoccat['catname'] == $doccat ? print 'selected' : ''; ?>  ><?php print $rdoccat['catname']; ?></option>
                                            <?php
                                            }?>
                                        </select>    
                                        <input type="hidden" name="doccat" id="doccat" value="<?php print $doccat; ?>" />            
                                    </td>
                                </tr>
                                <tr>
                                    <td style="background-color:#e3e3e3; padding: 2px;"><strong>Document Type</strong></td>
                                    <td>
                                        <select style="width:100%; padding:3px;" id="scltdoctype" name="scltdoctype" >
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
                                                <option value="<?php print $rdoctype['doctypeid']; ?>" <?php $rdoctype['doctypeid'] == $doctypeid ? print 'selected' : ''; ?> ><?php print $rdoctype['doctypename']; ?></option>
                                            <?php
                                            }?>
                                        </select>  
                                        <input type="hidden" name="doctypeid" id="doctypeid" value="<?php print $doctypeid; ?>" />              
                                    </td>
                                </tr>                  
                                <tr>
                                    <td style="background-color:#e3e3e3; padding: 2px;"><strong>Document No.</strong></td>
                                    <td><input type="text" style="width:100%;" name="doccode" id="doccode" value="<?php print $doccode; ?>" /></td>
                                </tr>
                                <tr>
                                    <td style="background-color:#e3e3e3; padding: 2px;"><strong>Author(s)</strong></td>
                                    <td><textarea style="width:100%;" name="docauthors"  id="docauthors" rows="1"><?php print $docauthor; ?></textarea></td>
                                </tr>


                                <tr id="tr_rev_input" <?php $docstat != 'R' ? print 'style="display:none;"' : '';  ?> >
                                    <td style="background-color:#e3e3e3; padding: 2px;"><strong>Revision No</strong></td>
                                    <td><input type="text" id="revno" name="revno" id="revno" style="width:100%;" value="<?php print $docrevno; ?>" /></td>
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
                                        
                                        <div>
                                            <?php
                                            if(mysqli_num_rows($qfile) == 0){?>
                                                <div>
                                                    <input type="file" id="attachment" name="attachment" style="width:100%;" />
                                                </div>
                                            <?php
                                            }else{

                                                $rfile = mysqli_fetch_array($qfile, MYSQLI_ASSOC);
                                                $filehistid  = $rfile['filehistid'];
                                                $file_name   = $rfile['file_title'];
                                                $file_status = $rfile['status'];
                                                ?>
                                                <div id="div_file" >
                                                     <table style="border-collapse: collapse;" border="1" width="100%" >

                                                        <tr>
                                                            <td width="75%" style="padding: 3px;" ><a href="fileview.php?filehistid=<?php print $filehistid.'&docstatid='.$docstatid; ?>" target="_blank" ><?php print $file_name; ?></a></td>
                                                            <td style="padding: 3px;" >
                                                                <label><input type="checkbox" name="chkbx_fl_p[]" class="chkbx_fl_p" id="chkbx_fl_p_<?php print $filehistid; ?>" value="<?php print $filehistid; ?>" <?php $file_status == 'P' ? print 'checked' : ''; ?> /> Pending</label>  
                                                                <label><input type="checkbox" name="chkbx_fl_a[]" class="chkbx_fl_a" id="chkbx_fl_a_<?php print $filehistid; ?>" value="<?php print $filehistid; ?>" <?php $file_status == 'A' ? print 'checked' : ''; ?> /> Approve</label>
                                                            </td>
                                                        </tr>
                                                        <?php
                                                        if($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '1'){?> 
                                                            <tfoot>                                                           
                                                                <tr>
                                                                    <td colspan="2" align="right" style="padding:2px;"  ><button type="button" id="btn_replace_file" class="btn btn-primary btn-xs" ><span class="glyphicon glyphicon-retweet" ></span> Replace</button></td>
                                                                </tr>
                                                            </tfoot>
                                                        <?php
                                                        }?>
                                                     </table>
                                                </div>
                                                <div id="div_newfile" >
                                                     <table style="border-collapse: collapse;" border="1" width="100%" >
                                                        <tr>
                                                            <td width="100%" ><input type="file" id="attachment" name="attachment" style="width:100%;" ></td>
                                                        </tr>
                                                        <tr>
                                                            <td align="right" ><button type="button" id="btn_cancel_file" class="btn btn-default btn-xs" ><span class="glyphicon glyphicon-ban-circle" ></span> Cancel</button></td>
                                                        </tr>
                                                     </table>
                                                </div>
                                            <?php
                                            }?>


                                            <div>
                                                <table style="border-collapse: collapse;" border="1" width="100%" >
                                                    <tr>
                                                        <td width="30%" style="background: #e3e3e3;" >Name</td>
                                                        <td width="70%" style="background: #e3e3e3;" >Remarks</td>
                                                        <!--<td width="10%" style="background: #e3e3e3;" >&nbsp;</td>-->
                                                    </tr>    
                                                    <tbody id="tbodfile_rem" >

                                                        <?php       
                                                        $q_file_remarks = mysqli_query($db," SELECT `file_rem_id`, `fullname`, `remarks`, `created_by` FROM `tbl_doc_file_remarks` WHERE `docstatid` = '$docstatid' AND `status` = 'A' ");
                                                        if(mysqli_num_rows($q_file_remarks) > 0){
                                                            while($r_file_remarks = mysqli_fetch_array($q_file_remarks, MYSQLI_ASSOC)){
                                                                $file_rem_id   = $r_file_remarks['file_rem_id'];
                                                                $file_fullname = $r_file_remarks['fullname'];
                                                                $file_remarks  = $r_file_remarks['remarks'];
                                                                

                                                                #if($r_file_remarks['created_by'] == $userid ){?>
                                                                    <!--
                                                                    <tr>
                                                                        <td><input type="text" name="upd_flname[]" class="flname" value="<?php #print $file_fullname; ?>" /></td>
                                                                        <td><textarea name="upd_flremarks[]" class="flremarks" rows="1"  ><?php #print $file_remarks; ?></textarea></td>
                                                                        <td align="center" ><input type="hidden" name="file_rem_id[]" value="<?php #print $file_rem_id; ?>" /><button type="button" class="btn btn-danger btn-xs" onclick="btn_rmv_fl_rem(<?php #print $file_rem_id; ?>)"  ><span class="glyphicon glyphicon-trash" ></span></button></td>
                                                                    </tr>-->

                                                                <?php
                                                                #}else{?>

                                                                    <tr>
                                                                        <td><?php print $file_fullname; ?></td>
                                                                        <td><?php print $file_remarks; ?></td>
                                                                        <!--<td align="center" >&nbsp;</td>-->
                                                                    </tr>

                                                                <?php
                                                                #}
                                                                
                                                            }
                                                   
                                                        }?>

                                                    </tbody>
                                                    <!--
                                                    <tfoot>
                                                        <tr>
                                                            <td><input type="text" id="file_fullname" class="flname" value="<?php print $user_fullname; ?>" /></td>
                                                            <td><textarea id="file_remarks" class="flremarks" rows="1"  ></textarea></td>
                                                            <td align="right"  style="padding:2px;" ><button type="button" id="btn_file_add_rem" fileid="<?php print $rfile['filehistid']; ?>" class="btn btn-primary btn-xs"  ><span class="glyphicon glyphicon-plus" ></span> Remarks</button></td>
                                                        </tr> 
                                                    </tfoot>--> 
                                                </table>
                                            </div>

                                            <?php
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
                                            if(mysqli_num_rows($qfile_log) > 0){
                                            ?>
                                            <div>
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

                                        </div>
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
                                            if(mysqli_num_rows($qform) == 0){?>

                                                <div>
                                                    <input type="file" id="attachform" name="attachform[]" multiple style="width:100%;"  >
                                                </div>
                                            <?php
                                            }else{?>

                                                <div id="div_form" >
                                                     
                                                        <table style="border-collapse: collapse;" border="1" width="100%" >
                                                            
                                                            <?php
                                                            while($rform = mysqli_fetch_array($qform, MYSQLI_ASSOC)){
                                                            $formid      = $rform['formid'];
                                                            $form_title  = $rform['form_title'];
                                                            $form_status = $rform['status'];
                                                            ?>
                                                                <tr>
                                                                    <td width="75%" style="padding: 3px;" ><a href="formview.php?formid=<?php print $formid.'&docstatid='.$docstatid;; ?>" target="_blank"  ><?php print $form_title; ?></a></td>
                                                                    <td style="padding: 3px;" >
                                                                        <label><input type="checkbox" name="chkbx_frm_p[]" class="chkbx_frm_p" id="chkbx_frm_p_<?php print $formid; ?>" value="<?php print $formid; ?>" <?php $form_status == 'P' ? print 'checked' : ''; ?> /> Pending</label>  
                                                                        <label><input type="checkbox" name="chkbx_frm_a[]" class="chkbx_frm_a" id="chkbx_frm_a_<?php print $formid; ?>" value="<?php print $formid; ?>" <?php $form_status == 'A' ? print 'checked' : ''; ?> /> Approve</label>
                                                                    </td>
                                                                </tr>
                                                            <?php
                                                            }   

                                                            if($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '1'){?>  
                                                                <tfoot>
                                                                    <td colspan="2" align="right" style="padding:2px;" ><button type="button" id="btn_replace_form" class="btn btn-primary btn-xs" ><span class="glyphicon glyphicon-retweet" ></span> Replace</button></td>                                                                   
                                                                </tfoot>
                                                            <?php
                                                            }?>                                                                                                                 
                                                        </table>    

                                                </div>

                                                <div id="div_newform" >
                                                     <table style="border-collapse: collapse;" border="1" width="100%" >
                                                        <tr>
                                                            <td width="100%" ><input type="file" id="attachform" name="attachform[]" multiple style="width:100%;" ></td>
                                                        </tr>
                                                    <tr>
                                                            <td align="right" ><button type="button" id="btn_cancel_form" class="btn btn-default btn-xs" ><span class="glyphicon glyphicon-ban-circle" ></span> Cancel</button></td>
                                                        </tr>
                                                     </table>
                                                </div>

                                                <?php

                                            }?>

                                            <div>
                                                <table style="border-collapse: collapse;" border="1" width="100%" >
                                                    <tr>
                                                        <td width="30%" style="background: #e3e3e3;" >Name</td>
                                                        <td width="70%" style="background: #e3e3e3;" >Remarks</td>
                                                        <!--<td width="10%" style="background: #e3e3e3;" >&nbsp;</td>-->
                                                    </tr>    
                                                    <tbody id="tbodform_rem" >

                                                        <?php       
                                                        $q_form_remarks = mysqli_query($db," SELECT `form_rem_id`, `fullname`, `remarks`, `created_by` FROM `tbl_doc_form_remarks` WHERE `docstatid` = '$docstatid' AND `status` = 'A' ");
                                                        if(mysqli_num_rows($q_form_remarks) > 0){
                                                            while($r_form_remarks = mysqli_fetch_array($q_form_remarks, MYSQLI_ASSOC)){
                                                                $form_rem_id   = $r_form_remarks['form_rem_id'];
                                                                $form_fullname = $r_form_remarks['fullname'];
                                                                $form_remarks  = $r_form_remarks['remarks'];
                                                                

                                                                #if($r_form_remarks['created_by'] == $userid ){?>
                                                                    <!--
                                                                    <tr>
                                                                        <td><input type="text" name="upd_frmname[]" class="frmname" value="<?php #print $form_fullname; ?>" /></td>
                                                                        <td><textarea name="upd_frmremarks[]" class="frmremarks" rows="1"  ><?php #print $form_remarks; ?></textarea></td>
                                                                        <td align="center" ><input type="hidden" name="frm_rem_id[]" value="<?php #print $form_rem_id; ?>" /><button type="button" class="btn btn-danger btn-xs" onclick="btn_rmv_frm_rem(<?php #print $form_rem_id; ?>)"  ><span class="glyphicon glyphicon-trash" ></span></button></td>
                                                                    </tr>-->

                                                                <?php
                                                                #}else{?>

                                                                    <tr>
                                                                        <td><?php print $form_fullname; ?></td>
                                                                        <td><?php print $form_remarks; ?></td>
                                                                        <!--<td align="center" >&nbsp;</td>-->
                                                                    </tr>

                                                                <?php
                                                                #}

                                                            }
                                                   
                                                        }?>

                                                    </tbody>
                                                    <!--
                                                    <tfoot>
                                                        <tr>
                                                            <td><input type="text" id="form_fullname" class="frmname" value="<?php #print $user_fullname; ?>" /></td>
                                                            <td><textarea id="form_remarks" class="frmremarks" rows="1"  ></textarea></td>
                                                            <td align="right"  style="padding:2px;" ><button type="button" onclick="btn_form_add_rem()" class="btn btn-primary btn-xs"  ><span class="glyphicon glyphicon-plus" ></span> Remarks</button></td>
                                                        </tr>  
                                                    </tfoot>--> 
                                                </table>
                                            </div>

                                            <?php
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
                                                <div>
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

                                <tr id="tr_rev" <?php #$docstat != 'R' ? print 'style="display:none;"' : '';  ?> >
                                    <td style="background-color:#e3e3e3; padding: 2px;" valign="top"><strong>Revision History Log</strong></td>
                                    <td>
                                                                                
                                        <div>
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

                                            if(mysqli_num_rows($qhl) == 0){?>

                                            <div>
                                                <input type="file" id="attach_hl" name="attach_hl"  >
                                            </div>
                                            <?php
                                            }else{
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
                                                        <?php
                                                        if($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '1'){?>
                                                            <tr>
                                                                <td colspan="2" align="right" ><button type="button" id="btn_replace_hl" class="btn btn-primary btn-xs"><span class="glyphicon glyphicon-retweet" ></span> Replace</button></td>
                                                            </tr>
                                                        <?php
                                                        }?>
                                                     </table>
                                                </div>
                                                <div id="div_new_hl" >
                                                     <table style="border-collapse: collapse;" border="1" width="100%" >
                                                        <tr>
                                                            <td width="100%" ><input type="file" id="attach_hl" name="attach_hl" style="width:100%;" ></td>
                                                        </tr>
                                                        <tr>
                                                            <td align="right" ><button type="button" id="btn_cancel_hl" class="btn btn-default btn-xs" ><span class="glyphicon glyphicon-ban-circle" ></span> Cancel</button></td>
                                                        </tr>
                                                     </table>
                                                </div>
                                            <?php
                                            }?>
                                        </div>

                                    </td>
                                </tr>                                

                                <tr id="tr_interface" <?php $doctypeid != '3' ? print 'style="display:none;"' : '';  ?> >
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
                                                    <td align="center" ><button type="button" class="btn btn-primary btn-xs" id="btn_slctoff"  ><span class="glyphicon glyphicon-plus" ></span> Add</button></td>
                                                </tr>
                                            </table>                                            
                                        </div>

                                        <div id="divofflist" style="margin-top:10px;" >
                                            <form id="formofflist" enctype="application/x-www-form-urlencoded" method="post" >
                                            <table style="width: 100%; border-collapse: collapse;"  border="1" >
                                                <tbody id="tbodlist" >
                                                    <?php
                                                    $qofflist = mysqli_query($db," SELECT 
                                                        `tbl_docaudience`.`audid`,
                                                        `tbl_docaudience`.`officeid`,
                                                        `tbl_office`.`officeName` 
                                                    FROM `tbl_docaudience`
                                                    INNER JOIN `tbl_office` ON `tbl_docaudience`.`officeid`= `tbl_office`.`officeID`
                                                    WHERE `tbl_docaudience`.`docid`='$docid'
                                                    ");
                                                    while($rowofflist = mysqli_fetch_array($qofflist, MYSQLI_ASSOC)){?>
                                                        <tr class="trofflist<?php print $rowofflist['audid']; ?>" >
                                                            <td width="85%" ><input type="hidden" class="offlist" value="<?php print $rowofflist['officeid']; ?>" /><?php print $rowofflist['officeName']; ?></td>
                                                            <td align="center" ><button type="button" class="btn btn-danger btn-xs rmvoff" onclick="delofflist(<?php print $rowofflist['audid']; ?>)"  ><span class="glyphicon glyphicon-trash" ></span></button></td>
                                                        </tr>
                                                    <?php    
                                                    }?>
                                                </tbody>
                                            </table>
                                            </form>                                          
                                        </div>
                                    </td>
                                </tr>

                                <?php
                                $yescounter = 0;
                                $nocounter = 0;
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
                                            ORDER BY 
                                                `tbl_pia_docstat`.`sorting` ASC 
                                        "); 

                                if(mysqli_num_rows($qpiaq) > 0){?>

                                    <tr id="tr_pia_init_q" <?php #( ($docstat != 'R' && $docstat != 'N') && ($doccatid != '2' && $doccatid != '4') ) ? print 'style="display:none;"' : ''; ?> >
                                        <td colspan="2" style="padding: 5px;" >
                                            <table style="border-collapse: collapse;" border="1" width="100%" >
                                                <tr>
                                                    <td colspan="3" >
                                                        <strong>INITIAL SCREENING QUESTIONS</strong> <br />
                                                        <i>(Answering “Yes” to any of the screening questions below means the process will undergo PIA and must fill in Form 2 – Single Process/Project Privacy Impact Assessment. No need to attach Form 2 if all answers are “No.”)</i>
                                                    </td>
                                                </tr>
                                                <?php
                                                while($rpiaq = mysqli_fetch_array($qpiaq, MYSQLI_ASSOC)){
                                                    ($rpiaq['pia_yes_no'] == 'Y') ? $yescounter++ : $nocounter++;
                                                    ?>                                            

                                                    <tr>
                                                        <td width="5%"><?php print $rpiaq['sorting']; ?>.</td>
                                                        <td width="80%" ><?php print $rpiaq['question_text']; ?></td>
                                                        <td width="15%" >
                                                            <label><input type="checkbox" name="chkbx_yes[]" class="chkbx_yes" value="<?php print $rpiaq['piadocid']; ?>" id="yes_<?php print $rpiaq['piadocid']; ?>" 
                                                                        <?php $rpiaq['pia_yes_no'] == 'Y' ? print 'checked' : ''; ?> />Yes</label> 
                                                            <label><input type="checkbox" name="chkbx_no[]" class="chkbx_no" value="<?php print $rpiaq['piadocid']; ?>" id="no_<?php print $rpiaq['piadocid']; ?>"
                                                                        <?php $rpiaq['pia_yes_no'] == 'N' ? print 'checked' : ''; ?> />No</label>
                                                    </tr>

                                                <?php
                                                }?>

                                            </table>
                                        </td>
                                    </tr>

                                    <?php
                                }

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
                                    if(mysqli_num_rows($qpiaform) > 0){
                                        $rpiaform = mysqli_fetch_array($qpiaform, MYSQLI_ASSOC);
                                        $piadocid  = $rpiaform['piadocid'];
                                        $pia_form_name   = $rpiaform['file_title'];
                                        $pia_status      = $rpiaform['status'];
                                        ?>
                                        
                                        <tr id="tr_pia_form" <?php ( $nocounter == 8 ) ? print 'style="display:none;"' : ''; ?> >
                                            <td style="background-color:#e3e3e3; padding: 2px;" valign="top" ><strong>Attach PIA Form</strong>&nbsp;&nbsp;<button type="button" id="btn_dl_piaform" class="btn btn-success btn-xs" title="Download PIA Form" ><span class="glyphicon glyphicon-arrow-down" ></span></button></td>
                                            <td>
                                                <div id="div_pia" >
                                                     <table style="border-collapse: collapse;" border="1" width="100%" >
                                                        <tr>
                                                            <td width="100%" style="padding: 3px;" ><a href="../dcrrf/viewpia.php?piadocid=<?php print $piadocid; ?>" target="_blank" ><?php print $pia_form_name; ?></a></td>
                                                        </tr>
                                                        <tr>
                                                            <td align="right" ><button type="button" id="btn_rep_piaform" class="btn btn-primary btn-xs" ><span class="glyphicon glyphicon-retweet" ></span> Replace</button></td>
                                                        </tr>
                                                     </table>
                                                </div>

                                                <div id="div_new_pia" >
                                                     <table style="border-collapse: collapse;" border="1" width="100%" >
                                                        <tr><td width="100%" ><input type="file" id="piaform" name="attachpiaform" style="width:100%;"  ></td></tr>
                                                        <tr>
                                                            <td align="right" ><button type="button" id="btn_cancel_piaform" class="btn btn-default btn-xs" ><span class="glyphicon glyphicon-ban-circle" ></span> Cancel</button></td>
                                                        </tr>
                                                     </table>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php
                                    }else{?>
                                        <tr id="tr_pia_form" <?php ( ($docstat == 'R' || $docstat == 'N') && ($doccatid == '2' || $doccatid == '4') && $yescounter > 0 ) ? '' : print 'style="display:none;"'; ?> >
                                            <td style="background-color:#e3e3e3; padding: 2px;" valign="top" ><strong>Attach PIA Form</strong>&nbsp;&nbsp;<button type="button" id="btn_dl_piaform" class="btn btn-success btn-xs" title="Download PIA Form" ><span class="glyphicon glyphicon-arrow-down" ></span></button></td>
                                            <td><input type="file" id="piaform" name="attachpiaform"  ></td>
                                        </tr>
                                    <?php
                                    }

                                ?>
                                
                            </table>
                        </td>
                        <td valign="top" style="padding: 5px;" >
                            <label><input class="chkstat" value="N" type="checkbox" <?php $docstat == 'N' ? print 'checked' : ''; ?> /> New</label> <br />
                            <label><input class="chkstat" value="R" type="checkbox" <?php $docstat == 'R' ? print 'checked' : ''; ?> /> Revision</label><br />
                            <label><input class="chkstat" value="D" type="checkbox" <?php $docstat == 'D' ? print 'checked' : ''; ?> /> Deletion</label><br />
                            <label><input class="chkstat" value="C" type="checkbox" <?php $docstat == 'C' ? print 'checked' : ''; ?> /> Cancellation</label>
                            <input type="hidden" name="docstatus" id="docstatus" value="<?php print $docstat; ?>" >
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color:#e3e3e3; padding: 2px;" colspan="3" ><strong>2. DETAILS OF REQUEST (CREATION/REVISION/DELETION)</strong></td>
                    </tr>
                    <tr>
                        <td style="padding:5px;" colspan="3" ><textarea id="detreq" name="detreq" style="width: 100%;" rows="3" ><?php print $detofreq; ?></textarea></td>
                    </tr>
                    <tr>
                        <td style="background-color:#e3e3e3; padding: 2px;" colspan="3" ><strong>3.  JUSTIFICATION</strong></td>
                    </tr>
                    <tr>
                        <td style="padding:5px;" colspan="3" align="right" >
                            <textarea id="justify" name="justify" style="width: 100%;" rows="3" ><?php print $justify; ?></textarea>
                        </td>
                    </tr>
                </table>
            </form>
                
                <?php 
                if($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '1'){?>
                    <div style="margin-top: 10px;" align="right" >
                        <button type="button" id="btn_update_123" class="btn btn-sm btn-primary"><span class="glyphicon glyphicon-floppy-disk"></span> Update</button>
                    </div>
                <?php
                }?>
                
            <div style="margin-top: 10px;" ><strong>4. REVIEW</strong></div>

            <div style="margin-top:10px; padding:10px; background:#ccc; border-radius:5px;" >

                <form id="frm_update_dccmem" enctype="application/x-www-form-urlencoded" method="post" autocomplete="off" >
                <div style="margin-top:5px;" >
                    <table width="100%" style="border-collapse: collapse;" cellpadding="0" cellspacing="0">
                        
                        <?php
                        #if($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '1'){?>

                            <tr>
                                <td width="10%" ><strong>DCC Member</strong></td>
                                <td width="40%">
                                    <select id="slct_dcc_mem" name="slct_dcc_mem" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px;" <?php print $dcc_mem; ?> >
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
                                    <input type="hidden" id="hid_dcc_mem_id" name="hid_dcc_mem_id" /> 
                                </td>
                                <td width="10%" ><strong>Date Given</strong></td>
                                <td width="40%" >
                                    <input type="date" id="dcc_mem_date_give" name="dcc_mem_date_give" placeholder="Date Given" value="<?php print $dcc_mem_date_give; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php print $dcc_mem; ?> />
                                </td>                               
                            </tr>
                            <tr>
                                <td><strong>Last Date</strong></td>
                                <td>
                                    <input type="date" id="dcc_mem_last_date" name="dcc_mem_last_date" placeholder="Last Date" value="<?php print $dcc_mem_last_date; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php print $dcc_mem; ?> />
                                </td> 
                                <td><strong>Date Returned</strong></td>
                                <td>
                                    <input type="date" id="dcc_mem_date_return" name="dcc_mem_date_return" placeholder="Date Returned" value="<?php print $dcc_mem_date_return; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php print $dcc_mem; ?> />
                                </td>
                            </tr>

                        <?php
                        #}?>

                        <tr>
                            <td colspan="4" style="padding:10px 0px; color:#7a4e02; " ><strong>RTO (DCC Member)</strong></td>
                        </tr>
                        <tr <?php print $css_dccmem_bg_color; ?>  >
                            <td width="10%" ><strong>Date Given</strong></td>
                            <td width="40%" >
                                <input type="date" id="rto_dcc_mem_date_give" name="rto_dcc_mem_date_give" placeholder="Date Given" value="<?php print $dcc_mem_rto_date_give; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px;" <?php print $dcc_mem_rto; ?> />
                            </td>
                            <td width="10%" ><strong>Date Returned</strong></td>
                            <td width="40%" >
                                <input type="date" id="rto_dcc_mem_date_return" name="rto_dcc_mem_date_return" placeholder="Date Returned" value="<?php print $dcc_mem_rto_date_return; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px;" <?php print $dcc_mem_rto; ?> />
                            </td>
                        </tr>
                        <tr <?php print $css_dccmem_bg_color; ?> >
                            <td width="10%" ><strong>Last Date</strong></td>
                            <td width="40%" >
                                <input type="date" id="dcc_mem_rto_ld" name="dcc_mem_rto_ld" placeholder="Last Date" value="<?php print $dcc_mem_rto_last_date; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php print $dcc_mem_rto; ?> />
                            </td>
                            <td width="10%" ><strong>Type (Revision)</strong></td>
                            <td width="40%" >
                                <label><input type="checkbox" name="dcc_mem_rto_type" class="dcc_mem_rto_type" value="MI" <?php $dcc_mem_rto_type == 'MI' ? print 'checked ' : ''; print $dcc_mem_rto; ?> /> Minor</label> 
                                <label><input type="checkbox" name="dcc_mem_rto_type" class="dcc_mem_rto_type" value="MA" <?php $dcc_mem_rto_type == 'MA' ? print 'checked ' : ''; print $dcc_mem_rto; ?> /> Major</label> 

                                <?php
                                if($dcc_mem_rto_date_give != '' && $dcc_mem_rto_date_return != '' && $dcc_mem_rto_last_date != ''){

                                    $qmem_tat = mysqli_query($db, "SELECT DATEDIFF(`dcc_mem_rto_last_date`,`dcc_mem_rto_date_return`) AS `mem_tat` FROM `tbl_doc_stat_rto` WHERE `docstatid` = '$docstatid' ");
                                    $rmem_tat = mysqli_fetch_array($qmem_tat, MYSQLI_ASSOC);
                                    $day_mem_tat = intval($rmem_tat['mem_tat']);

                                    if($day_mem_tat >= 0){
                                        print '&nbsp;<span style="color:green;" >Returned before set deadline.</span>';
                                    }else{
                                        print '&nbsp;<span style="color:red;" >Returned '.$day_mem_tat.' calendar day(s) delayed.</span>';
                                    }

                                }else if($dcc_mem_rto_date_give != '' && ($dcc_mem_rto_date_return == '' || $dcc_mem_rto_last_date != '')){
                                    
                                    $qmem_tat = mysqli_query($db, "SELECT DATEDIFF(`dcc_mem_rto_last_date`,`dcc_mem_rto_date_return`) AS `mem_tat` FROM `tbl_doc_stat_rto` WHERE `docstatid` = '$docstatid' ");
                                    $rmem_tat = mysqli_fetch_array($qmem_tat, MYSQLI_ASSOC);
                                    $day_mem_tat = intval($rmem_tat['mem_tat']);

                                    if($day_mem_tat >= 0){
                                        print '&nbsp;&nbsp;<span style="color:red;" >Not yet returned</span>';
                                    }else{
                                        print '&nbsp;&nbsp;<span style="color:red;" >Not yet returned '.$day_mem_tat.' calendar day(s) delayed.</span>';
                                    }

                                }
                                ?>

                            </td>
                        </tr>
                        <tr <?php print $css_dccmem_bg_color; ?> >
                            <td  width="10%" ><strong>RTO Reason</strong></td>
                            <td colspan="3"><textarea id="rto_dcc_mem_reason" name="rto_dcc_mem_reason"  style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " rows="3" <?php print $dcc_mem_rto; ?> ><?php print $dcc_mem_rto_reason; ?></textarea></td>
                        </tr> 
                        <tr <?php print $css_dccmem_bg_color; ?> >
                            <td width="10%" ></td>
                            <td colspan="3" >
                                <label><input type="checkbox" name="dcc_mem_nc" value="Y" <?php $dcc_mem_nc == 'Y' ? print 'checked ' : ''; print $dcc_mem_rto; ?> /> No Correction</label> 
                                <label><input type="checkbox" name="dcc_mem_esig" value="Y" <?php $dcc_mem_esig == 'Y' ? print 'checked ' : ''; print $dcc_mem_rto; ?> /> Attach E-Signature</label>  
                            </td>
                        </tr>

                    </table>
                </div>
                <?php 
                if(($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '1') || ($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '2' && $dccmemid == $_SESSION['dccmemid']) ){?>
                    <div style="margin-top: 10px;" align="right" >
                        <button type="button" id="btn_update_4_dccmem" class="btn btn-sm btn-primary"><span class="glyphicon glyphicon-floppy-disk"></span> Update</button>
                    </div>
                <?php
                }?>

                </form>
            </div> 

            <div style="margin-top:10px; padding:10px; background:#ccc; border-radius:5px;" >
                <form id="frm_update_dccchair" enctype="application/x-www-form-urlencoded" method="post" autocomplete="off" >
                <div style="margin-top:5px;" >
                    <table width="100%" style="border-collapse: collapse;" cellpadding="0" cellspacing="0">

                        <?php
                        #if($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '1'){?>    

                            <tr>
                                <td width="10%" ><strong>DCC Chair</strong></td>
                                <td width="40%" >
                                    <select id="slct_dcc_chair" name="slct_dcc_chair" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px;" <?php print $dcc_chair; ?> >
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
                                    <input type="date" id="dcc_chair_date_give" name="dcc_chair_date_give" placeholder="Date Given" value="<?php print $dcc_chair_give; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php print $dcc_chair; ?> />
                                </td>

                            </tr>
                            <tr>
                                
                                <td><strong>Last Date</strong></td>
                                <td>
                                    <input type="date" id="dcc_chair_last_date" name="dcc_chair_last_date" placeholder="Last Date" value="<?php print $dcc_chair_last_date; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php print $dcc_chair; ?> />
                                </td> 
                                <td><strong>Date Returned</strong></td>
                                <td>
                                    <input type="date" id="dcc_chair_date_return" name="dcc_chair_date_return" placeholder="Date Returned" value="<?php print $dcc_chair_return; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php print $dcc_chair; ?> />
                                </td>
                            </tr>
                        <?php
                        #}?>
                        
                        <tr>
                            <td colspan="4" style="padding:10px 0px; color:#7a4e02; " ><strong>RTO (DCC Chair)</strong></td>
                        </tr>
                        <tr <?php print $css_dccchair_bg_color; ?> >
                            <td width="10%" ><strong>Date Given</strong></td>
                            <td width="40%" >
                                <input type="date" id="rto_dcc_chair_date_give" name="rto_dcc_chair_date_give" placeholder="Date Given" value="<?php print $dcc_chair_rto_date_give; ?>"  style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php print $dcc_chair_rto; ?> />
                            </td>
                            <td width="10%" ><strong>Date Returned</strong></td>
                            <td width="40%" >
                                <input type="date" id="rto_dcc_chair_date_return" name="rto_dcc_chair_date_return" placeholder="Date Returned" value="<?php print $dcc_chair_rto_date_return; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php print $dcc_chair_rto; ?> />
                            </td>
                        </tr>
                        <tr <?php print $css_dccchair_bg_color; ?> >
                            <td width="10%" ><strong>Last Date</strong></td>
                            <td width="40%" >
                                <input type="date" id="dcc_chair_rto_ld" name="dcc_chair_rto_ld" placeholder="Last Date" value="<?php print $dcc_chair_rto_last_date; ?>"  style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php print $dcc_chair_rto; ?> />
                            </td>
                            <td width="10%" ><strong>Type (Revision)</strong></td>
                            <td width="40%" >
                                <label><input type="checkbox" name="dcc_chair_rto_type" class="dcc_chair_rto_type" value="MI" <?php $dcc_chair_rto_type == 'MI' ? print 'checked ' : ''; print $dcc_chair_rto; ?> /> Minor</label> 
                                <label><input type="checkbox" name="dcc_chair_rto_type" class="dcc_chair_rto_type" value="MA" <?php $dcc_chair_rto_type == 'MA' ? print 'checked ' : ''; print $dcc_chair_rto; ?> /> Major</label> 
                            

                                <?php
                                if($dcc_chair_rto_date_give != '' && $dcc_chair_rto_date_return != '' && $dcc_chair_rto_last_date != ''){

                                    $qchair_tat = mysqli_query($db, "SELECT DATEDIFF(`dcc_chair_rto_last_date`,`dcc_chair_rto_date_return`) AS `chair_tat` FROM `tbl_doc_stat_rto` WHERE `docstatid` = '$docstatid' ");
                                    $rchair_tat = mysqli_fetch_array($qchair_tat, MYSQLI_ASSOC);
                                    $day_chair_tat = intval($rchair_tat['chair_tat']);

                                    if($day_chair_tat >= 0){
                                        print '&nbsp;<span style="color:green;" >Returned before set deadline.</span>';
                                    }else{
                                        print '&nbsp;<span style="color:red;" >Returned '.$day_chair_tat.' calendar day(s) delayed.</span>';
                                    }

                                }else if($dcc_chair_rto_date_give != '' && ($dcc_chair_rto_date_return == '' || $dcc_chair_rto_last_date != '')){
                                    
                                    $qchair_tat = mysqli_query($db, "SELECT DATEDIFF(`dcc_chair_rto_last_date`,`dcc_chair_rto_date_return`) AS `chair_tat` FROM `tbl_doc_stat_rto` WHERE `docstatid` = '$docstatid' ");
                                    $rchair_tat = mysqli_fetch_array($qchair_tat, MYSQLI_ASSOC);
                                    $day_chair_tat = intval($rchair_tat['chair_tat']);

                                    if($day_chair_tat >= 0){
                                        print '&nbsp;&nbsp;<span style="color:red;" >Not yet returned</span>';
                                    }else{
                                        print '&nbsp;&nbsp;<span style="color:red;" >Not yet returned '.$day_chair_tat.' calendar day(s) delayed.</span>';
                                    }

                                }
                                ?>

                            </td>
                        </tr>
                        <tr <?php print $css_dccchair_bg_color; ?> >
                            <td  width="10%" ><strong>RTO Reason</strong></td>
                            <td colspan="3"><textarea id="rto_dcc_chair_reason" name="rto_dcc_chair_reason" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " rows="3" <?php print $dcc_chair_rto; ?> ><?php print $dcc_chair_rto_reason; ?></textarea></td>
                        </tr>    
                        <tr <?php print $css_dccchair_bg_color; ?> >
                            <td width="10%" ></td>
                            <td colspan="3" >
                                <label><input type="checkbox" name="dcc_chair_nc" value="Y" <?php $dcc_chair_nc == 'Y' ? print 'checked ' : ''; print $dcc_chair_rto; ?> /> No Correction</label> 
                                <label><input type="checkbox" name="dcc_chair_esig" value="Y" <?php $dcc_chair_esig == 'Y' ? print 'checked ' : ''; print $dcc_chair_rto; ?> /> Attach E-Signature</label>  
                            </td>
                        </tr>                 
                    </table>
                </div>
                <?php
                #print $dccchairid.' asd-'.$_SESSION['dccmemid'];

                if(($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '1') || ($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '3' && $dccchairid == $_SESSION['dccmemid'] ) ){?>
                    <div style="margin-top: 10px;" align="right" >
                        <button type="button" id="btn_update_4_dccchair" class="btn btn-sm btn-primary"><span class="glyphicon glyphicon-floppy-disk"></span> Update</button>
                    </div>
                <?php
                }?>
                </form>
            </div> 

            <div style="margin-top:10px; padding:10px; background:#ccc; border-radius:5px;" >
                <form id="frm_update_dccqmr" enctype="application/x-www-form-urlencoded" method="post" autocomplete="off" >
                <div style="margin-top:5px;" >
                    <table width="100%" style="border-collapse: collapse;" cellpadding="0" cellspacing="0">

                        <?php
                        #if($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '1'){?>    

                            <tr>
                                <td width="10%" ><strong>QMR</strong></td>
                                <td width="40%">
                                        <select id="slct_dcc_qmr" name="slct_dcc_qmr" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px;" <?php print $dcc_qmr; ?> >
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


                                    <!-- <input type="text" id="qmr_name" name="qmr_name" value="<?php print $qmr_name; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php print $dcc_qmr; ?> /> -->
                                </td>
                                <td width="10%" ><strong>Date Given</strong></td>
                                <td width="40%" >
                                    <input type="date" id="qmr_date_give" name="qmr_date_give" placeholder="Date Given" value="<?php print $qmr_date_give; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php print $dcc_qmr; ?> />
                                </td>

                            </tr>
                            <tr>
                                <td><strong>Last Date</strong></td>
                                <td>
                                    <input type="date" id="dcc_qmr_last_date" name="dcc_qmr_last_date" placeholder="Last Date" value="<?php print $dcc_qmr_last_date; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php print $dcc_qmr; ?> />
                                </td>
                                <td><strong>Date Returned</strong></td>
                                <td>
                                    <input type="date" id="qmr_date_return" name="qmr_date_return" placeholder="Date Given" value="<?php print $qmr_date_return; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php print $dcc_qmr; ?> />
                                </td>
                            </tr>
                        
                        <?php
                        #}?>
                        
                        <tr>
                            <td colspan="4" style="padding:10px 0px; color:#7a4e02; " ><strong>RTO (QMR)</strong></td>
                        </tr>
                        <tr <?php print $css_dccqmr_bg_color; ?> >
                            <td width="10%" ><strong>Date Given</strong></td>
                            <td width="40%" >
                                <input type="date" id="rto_qmr_date_give" name="rto_qmr_date_give" placeholder="Date Given" value="<?php print $qmr_rto_date_give; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px;" <?php print $dcc_qmr_rto; ?> />
                            </td>
                            <td width="10%" ><strong>Date Returned</strong></td>
                            <td width="40%" >
                                <input type="date" id="rto_qmr_date_return" name="rto_qmr_date_return" placeholder="Date Returned" value="<?php print $qmr_rto_date_return; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px;" <?php print $dcc_qmr_rto; ?> />
                            </td>
                        </tr>
                        <tr <?php print $css_dccqmr_bg_color; ?> >
                            <td width="10%" ><strong>Last Date</strong></td>
                            <td width="40%" >
                                <input type="date" id="rto_qmr_ld" name="rto_qmr_ld" placeholder="Last Date" value="<?php print $qmr_rto_last_date; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php print $dcc_qmr_rto; ?> />
                            </td>
                            <td width="10%" ><strong>Type (Revision)</strong></td>
                            <td width="40%" >
                                <label><input type="checkbox" name="rto_qmr_type" class="rto_qmr_type" value="MI" <?php $qmr_rto_type == 'MI' ? print 'checked ' : ''; print $dcc_qmr_rto; ?> /> Minor</label> 
                                <label><input type="checkbox" name="rto_qmr_type" class="rto_qmr_type" value="MA" <?php $qmr_rto_type == 'MA' ? print 'checked ' : ''; print $dcc_qmr_rto; ?> /> Major</label> 
                            
                                <?php
                                if($qmr_rto_date_give != '' && $qmr_rto_date_return != '' && $qmr_rto_last_date != ''){

                                    $qqmr_tat = mysqli_query($db, "SELECT DATEDIFF(`qmr_rto_last_date`,`qmr_rto_date_return`) AS `qmr_tat` FROM `tbl_doc_stat_rto` WHERE `docstatid` = '$docstatid' ");
                                    $rqmr_tat = mysqli_fetch_array($qqmr_tat, MYSQLI_ASSOC);
                                    $day_qmr_tat = intval($rqmr_tat['qmr_tat']);

                                    if($day_qmr_tat >= 0){
                                        print '&nbsp;<span style="color:green;" >Returned before set deadline.</span>';
                                    }else{
                                        print '&nbsp;<span style="color:red;" >Returned '.$day_qmr_tat.' calendar day(s) delayed.</span>';
                                    }

                                }else if($qmr_rto_date_give != '' && ($qmr_rto_date_return == '' || $qmr_rto_last_date != '')){
                                    
                                    $qqmr_tat = mysqli_query($db, "SELECT DATEDIFF(`qmr_rto_last_date`,`qmr_rto_date_return`) AS `qmr_tat` FROM `tbl_doc_stat_rto` WHERE `docstatid` = '$docstatid' ");
                                    $rqmr_tat = mysqli_fetch_array($qqmr_tat, MYSQLI_ASSOC);
                                    $day_qmr_tat = intval($rqmr_tat['qmr_tat']);

                                    if($day_qmr_tat >= 0){
                                        print '&nbsp;&nbsp;<span style="color:red;" >Not yet returned</span>';
                                    }else{
                                        print '&nbsp;&nbsp;<span style="color:red;" >Not yet returned '.$day_qmr_tat.' calendar day(s) delayed.</span>';
                                    }

                                }
                                ?>
                            </td>
                        </tr>                        
                        <tr <?php print $css_dccqmr_bg_color; ?> >
                            <td  width="10%" ><strong>RTO Reason</strong></td>
                            <td colspan="3"><textarea id="rto_qmr_reason" name="rto_qmr_reason" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " rows="3" <?php print $dcc_qmr_rto; ?> ><?php print $qmr_rto_reason; ?></textarea></td>
                        </tr>    
                        <tr <?php print $css_dccqmr_bg_color; ?> >
                            <td width="10%" ></td>
                            <td colspan="3" >
                                <label><input type="checkbox" name="dcc_qmr_nc" value="Y" <?php $dcc_qmr_nc == 'Y' ? print 'checked ' : ''; print $dcc_qmr_rto; ?>  /> No Correction</label> 
                                <label><input type="checkbox" name="dcc_qmr_esig" value="Y" <?php $dcc_qmr_esig == 'Y' ? print 'checked ' : ''; print $dcc_qmr_rto; ?> /> Attach E-Signature</label>  
                            </td>
                        </tr>  

                    </table>
                </div>
                <?php 
                if(($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '1') || ($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '4' && $dccqmrid == $_SESSION['dccmemid'] ) ){?>
                    <div style="margin-top: 10px;" align="right" >
                        <button type="button" id="btn_update4_dccqmr" class="btn btn-sm btn-primary"><span class="glyphicon glyphicon-floppy-disk"></span> Update</button>
                    </div>
                <?php
                }?>
                </form>
            </div> 

            <div style="margin-top: 10px;" ><strong>5. APPROVAL</strong></div>

            <div style="margin-top:10px; padding:10px; background:#ccc; border-radius:5px;" >
                <form id="frm_update_approval" enctype="application/x-www-form-urlencoded" method="post" autocomplete="off" >
                <div style="margin-top:5px;" >
                    <table width="100%" style="border-collapse: collapse;" cellpadding="0" cellspacing="0">
                        <tr>
                            <td width="10%" ><strong>Approval</strong></td>
                            <td width="90%" colspan="3" >

                                <select id="slct_dcc_apprv" name="slct_dcc_apprv" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px;" <?php print $dcc_approval; ?> >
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

                                <!-- <input type="text" id="approve_name" name="approve_name" value="<?php print $approve_name; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php print $dcc_approval; ?> /> -->
                            </td>
                        </tr>
                        <tr>
                            <td width="10%" ><strong>Date Given</strong></td>
                            <td width="40%" >
                                <input type="date" id="approve_date_give" name="approve_date_give" placeholder="Date Given" value="<?php print $approve_date_give; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php print $dcc_approval; ?> />
                            </td>
                            <td width="10%" ><strong>Date Returned</strong></td>
                            <td width="40%" >
                                <input type="date" id="approve_date_return" name="approve_date_return" placeholder="Date Returned" value="<?php print $approve_date_return; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php print $dcc_approval; ?> />
                            </td>
                        </tr>


                        <tr>
                            <td colspan="4"><strong>Retroactive Effectivity Date?</strong> 
                                <label><input type="checkbox" value="Y" class="chk_state_evid" name="chk_evid_y" <?php $is_date_retroactive == 'Y' ? print 'checked' : ''; print $dcc_approval; ?> /> Yes</label>  
                                <label><input type="checkbox" value="N" class="chk_state_evid" <?php print $dcc_approval; ?> /> No</label></td>
                        </tr>
                        <tr id="tr_state_evid" <?php $is_date_retroactive != 'Y' ? print 'style="display:none;"' : ''; ?> >
                            <td  width="10%" valign="top" ><strong>State Evidence</strong></td>
                            <td colspan="3"><textarea id="approve_state_evid" name="approve_state_evid" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " rows="2" <?php print $dcc_approval; ?> ><?php $is_date_retroactive == 'Y' ? print $state_evid : ''; ?></textarea></td>
                        </tr>
                        <tr>
                            <td colspan="4" style="padding:10px 0px; color:#7a4e02; " ><strong>RTO (Approval)</strong></td>
                        </tr>
                        <tr>
                            <td width="10%" ><strong>Date Given</strong></td>
                            <td width="40%" >
                                <input type="date" id="rto_approve_date_give" name="rto_approve_date_give" placeholder="Date Given" value="<?php print $approve_rto_date_give; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php print $dcc_approval_rto; ?> /></td>
                            <td width="10%" ><strong>Date Returned</strong></td>
                            <td width="40%" ><input type="date" id="rto_approve_date_return" name="rto_approve_date_return" placeholder="Date Returned" value="<?php print $approve_rto_date_return; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " <?php print $dcc_approval_rto; ?> /></td>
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
                                if($approve_rto_date_give != '' && $approve_rto_date_return != '' && $approve_rto_last_date != ''){

                                    $qapprv_tat = mysqli_query($db, "SELECT DATEDIFF(`approve_rto_last_date`,`approve_rto_date_return`) AS `apprv_tat` FROM `tbl_doc_stat_rto` WHERE `docstatid` = '$docstatid' ");
                                    $rapprv_tat = mysqli_fetch_array($qapprv_tat, MYSQLI_ASSOC);
                                    $day_apprv_tat = intval($rapprv_tat['apprv_tat']);

                                    if($day_apprv_tat >= 0){
                                        print '&nbsp;<span style="color:green;" >Returned before set deadline.</span>';
                                    }else{
                                        print '&nbsp;<span style="color:red;" >Returned '.$day_apprv_tat.' calendar day(s) delayed.</span>';
                                    }

                                }else if($approve_rto_date_give != '' && ($approve_rto_date_return == '' || $approve_rto_last_date != '')){
                                    
                                    $qapprv_tat = mysqli_query($db, "SELECT DATEDIFF(`approve_rto_last_date`,`approve_rto_date_return`) AS `apprv_tat` FROM `tbl_doc_stat_rto` WHERE `docstatid` = '$docstatid' ");
                                    $rapprv_tat = mysqli_fetch_array($qapprv_tat, MYSQLI_ASSOC);
                                    $day_apprv_tat = intval($rapprv_tat['apprv_tat']);

                                    if($day_apprv_tat >= 0){
                                        print '&nbsp;&nbsp;<span style="color:red;" >Not yet returned</span>';
                                    }else{
                                        print '&nbsp;&nbsp;<span style="color:red;" >Not yet returned '.$day_apprv_tat.' calendar day(s) delayed.</span>';
                                    }

                                }
                                ?>

                            </td>
                        </tr> 
                        <tr><td  width="10%" ><strong>RTO Reason</strong></td>
                        <td colspan="3"><textarea id="rto_approve_reason" name="rto_approve_reason" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " rows="3" <?php print $dcc_approval_rto; ?> ><?php print $approve_rto_date_reason; ?></textarea></td>
                        </tr>                        
                    </table>
                </div>
                <?php 
                if(($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '1') || ($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '5') ){?>
                    <div style="margin-top: 10px;" align="right" >
                        <button type="button" id="btn_update_5" class="btn btn-sm btn-primary"><span class="glyphicon glyphicon-floppy-disk"></span> Update</button>
                    </div>
                <?php
                }?> 
                </form>               
            </div> 

            <div style="margin-top: 10px;" ><strong>6. ACTION BY THE DOCUMENTS/RECORDS COORDINATOR</strong></div>

            <div style="margin-top:10px; padding:10px; background:#ccc; border-radius:5px;" >
                <form id="frm_update6" enctype="application/x-www-form-urlencoded" method="post" autocomplete="off" >
                <div style="margin-top:5px;" >
                    <table width="100%" style="border-collapse: collapse;" cellpadding="0" cellspacing="0">
                        <tr>
                            <td width="25%" ><strong>Document Amended/Prepared</strong></td>
                            <td width="75%" ><input type="date" id="doc_amend_prep" name="doc_amend_prep" value="<?php print $doc_amend_prep_date; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " /></td>
                        </tr>
                        <tr>
                            <td><strong>Document History Log Updated</strong></td>
                            <td><input type="date" id="doc_hist_date" name="doc_hist_date" value="<?php print $doc_hist_log_date; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " /></td>
                        </tr>
                         <tr>
                            <td><strong>Masterlist Updated</strong></td>
                            <td><input type="date" id="doc_master_date" name="doc_master_date" value="<?php print $masterdate; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " /></td>
                        </tr>
                         <tr>
                            <td><strong>Document Uploaded</strong></td>
                            <td><input type="date" id="doc_upload_date" name="doc_upload_date" value="<?php print $doc_upload_date; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " /></td>
                        </tr>                                                                                 
                    </table>
                </div>
                <?php 
                if($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '1' ){?>
                    <div style="margin-top: 10px;" align="right" >
                        <button type="button" id="btn_update_6" class="btn btn-sm btn-primary"><span class="glyphicon glyphicon-floppy-disk"></span> Update</button>
                    </div>
                <?php
                }?>   
                </form>
            </div>
                 
            <div style="margin-top:10px;" align="center" >
                <button type="button" id="btn_back" class="btn btn-default btn-sm" ><span class="glyphicon glyphicon-chevron-left" ></span> Back</button>
                <!-- &nbsp;&nbsp;<button type="button" id="btn_update" class="btn btn-primary btn-sm"  ><span class="glyphicon glyphicon-floppy-disk" ></span> Update</button> -->
            </div>
        </div>
        <?php include '../footer.php'; ?>    
        </div>    
        
    </div>    
</body>
</html>
