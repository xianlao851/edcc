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

    
    $(document).on("click",".pagination_list",function(){
        var page = $(this).attr("val");
        var loader = $(".view_office").html('<div style="padding:5px;" ><label style="color:#2c2c2c;" >Loading...</label></div>');
       
        var offid = $('select#slct_office').val();
           

        $.ajax({
            type: "GET",
            cache : false,
            url: 'list_pagination.php',
            data: { page:page, search:'true', slct_office:offid },
            dataType:"html"
        }).done(function(response){
            clearTimeout(setTimeout(loader, 10000));
            $(".content_list").animate({ scrollTop: 0 }, 0);
            $('html, body').animate({ scrollTop: 0 }, 0);
            $(".content_list").html(response);//.fadeIn('slow');            
        });                 
    

        
	});

    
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

    $('button#btn_add_dcrrf').on('click', function(){
        var ua_count = parseInt($('input#hid_ua_count').val());
        var ua_offid = $('input#offid').val();
		
        if(ua_count >= 300 && ua_offid == '85' ){
            $("#mod_ua").modal({ backdrop: 'static', keyboard: false });
        }else if(ua_count >= 71 && ua_offid != '85'){
            $("#mod_ua").modal({ backdrop: 'static', keyboard: false });
        }else{
            window.open('dcrrf.php','_self');
        }
    }); 
    
    //$("#mod_ua").modal({ backdrop: 'static', keyboard: false });
	
});
function btn_details(id){
    window.open('viewdcrrf.php?docstatid='+id+'&loc='+encodeURIComponent(window.location.href), '_self');
}
/*
function isWhitespaceOrEmpty(text) {
   return !/[^\s]/.test(text);
}*/
function btn_forms(formid){
    window.open('../edit/formview.php?formid='+formid, '_self');
}    
</script>    
</head>

    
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
                <div style="float: left;" >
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
                <div style="float: right;" ><button type="button" id="btn_add_dcrrf" class="btn btn-primary btn-sm" ><span class="glyphicon glyphicon-plus" ></span> DCRRF</button></div>
                <div style="clear: both;" ></div>
            </div>

            <div class="content_list" ><?php include 'list_pagination.php'; ?> </div>
           
        </div>

        <?php include '../footer.php'; ?>    
        </div>      
    </div>


    <?php include '../home/unsettled_notif.php'; ?>

</body>
</html>
