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

    $(document).on("click",".pagination_list",function(){
        var page = $(this).attr("val");
        var loader = $(".view_office").html('<div style="padding:5px;" ><label style="color:#2c2c2c;" >Loading...</label></div>');
      
        var category   = $('input#hidcat').val();
        var offid      = $('input#offid').val();
        var suboffid   = $('input#suboffid').val();
        var suboffname = $('input#suboffname').val();
            
        $.ajax({
            type: "GET",
            cache : false,
            url: 'allpoliciespagination.php',
            data: { page:page, category:category, offid:offid, suboffid:suboffid, suboffname:suboffname },
            dataType:"html"
        }).done(function(response){
            clearTimeout(setTimeout(loader, 10000));
            $(".contentPanel").animate({ scrollTop: 0 }, 0);
            $('html, body').animate({ scrollTop: 0 }, 0);
            $(".contentPanel").html(response);//.fadeIn('slow');   
        });  
             
        
    });



    $("#search").on("keydown", function(e){
        if(e.keyCode == 13){
            e.preventDefault();
            var searchVal = $(this).val();
            var catval = $('#cat option:selected').attr("catn");

            window.open('../sr/index.php?lactive=own&searchval='+encodeURIComponent(searchVal)+'&loc='+encodeURIComponent(window.location.href),'_self');   
            
        }
    });    

    $(document).on("click","button#btn_back",function(){
        var offid      = $('input#offid').val();
        var offname    = $('input#offname').val();
        var suboffid   = $('input#suboffid').val();
        var suboffname = $('input#suboffname').val();
        window.open('mainofficecategoryview.php?lactive=own&offid='+offid+'&offname='+offname+'&suboffid='+suboffid+'&suboffname='+suboffname, '_self');

    });
   

});

function btn_details(id){
    window.open('../view/view.php?lactive=own&docid='+id+'&loc='+encodeURIComponent(window.location.href), '_self');
}

function isWhitespaceOrEmpty(text) {
   return !/[^\s]/.test(text);
}   
</script> 
<style>
    .divs:hover, #divpol:hover{
        color:orange;
    } 
    
</style>    
</head>

    
<body style="margin:0; padding:0; font-family:Arial; font-size:12px; background:#F5F5F5; " >
    <?php 
    include '../connect.php';
    extract($_GET); ?>
    <div class="mainPanel" style="width:100%;" >
        <?php include '../header2.php'; ?>
        <div style="width:70%; margin:0 auto; " >
            <input type="hidden" id="offid" value="<?php print $offid; ?>" >
            <input type="hidden" id="offname" value="<?php print $offname; ?>" >
            <input type="hidden" id="suboffid" value="<?php print $suboffid; ?>" >
            <input type="hidden" id="suboffname" value="<?php print $suboffname; ?>" >
            <textarea style="display: none;" id="loc" ><?php isset($loc) ? print $loc : ''; ?></textarea>   
        <div class="contentPanel" style="margin-top:3px; padding:10px; border:1px solid #ccc; background:#fff; ">
            
        <?php include 'allpoliciespagination.php'; ?>    
        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div>   
</body>
</html>
