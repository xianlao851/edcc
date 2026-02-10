<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

include '../connect.php';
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
        var searchVal = $('#search').val();
        var loader = $(".view_office").html('<div style="padding:5px;" ><label style="color:#2c2c2c;" >Loading...</label></div>');

        var catval = 0;
        var category = $('#hidcat').val();
        var offid = $('#hidoffid').val();
        var suboffid = $('#hidsuboffid').val();
        
        if(isWhitespaceOrEmpty(searchVal)){

                $.ajax({
                    type: "GET",
                    cache : false,
                    url: 'sublist_pagination.php',
                    data: { page:page, category:category, offid:offid, suboffid:suboffid },
                    dataType:"html"
                }).done(function(response){
                    clearTimeout(setTimeout(loader, 10000));
                    $(".contentPanel").animate({ scrollTop: 0 }, 0);
                    $('html, body').animate({ scrollTop: 0 }, 0);
                    $(".contentPanel").html(response);//.fadeIn('slow');            
                });               
            
            
        }else{

                $.ajax({
                    type: "GET",
                    cache : false,
                    url: 'sublist_pagination.php',
                    data: { page:page, search:'true', searchval:searchVal, category:category, offid:offid, suboffid:suboffid },
                    dataType:"html"
                }).done(function(response){
                    clearTimeout(setTimeout(loader, 10000));
                    $(".contentPanel").animate({ scrollTop: 0 }, 0);
                    $('html, body').animate({ scrollTop: 0 }, 0);
                    $(".contentPanel").html(response);//.fadeIn('slow');            
                });                 
            
        }

        
	});
    
    
     $("#search").on("keydown", function(e){
        if(e.keyCode == 13){
            e.preventDefault();
            var searchVal = $(this).val();
            var category = $('#cat option:selected').attr('attrcat');
            
            window.open('../sr/index.php?lactive=dep&searchval='+encodeURIComponent(searchVal)+'&loc='+encodeURIComponent(window.location.href),'_self');
            
        }
    });    
    
});  
function btn_details(id){
	//window.open('../view/view.php?docid='+id, '_self');
    //var catval    = $('#cat').val();
    
    var pageval   = $('.current').attr("val");
    var searchVal = $('#search').val();

    
    if(isWhitespaceOrEmpty(searchVal)){
        var hidcat    = $('#hidcat').val();
        var hidoffid  = $('#hidoffid').val();  
        var hidsuboffid  = $('#hidoffid').val();       
        window.open('../view/view.php?docid='+id+'&pge='+pageval+'&cat='+hidcat+'&offid='+hidoffid+'&suboffid='+hidsuboffid+'&lactive=dep'+'&loc='+encodeURIComponent(window.location.href), '_self');

    }else{
        
        window.open('../view/view.php?docid='+id+'&pge='+pageval+'&searchval='+searchVal+'&lactive=dep'+'&loc='+encodeURIComponent(window.location.href), '_self');
        
    }
    
}
function isWhitespaceOrEmpty(text) {
   return !/[^\s]/.test(text);
}    
</script>    
</head>

    
<body style="margin:0; padding:0; font-family:Arial; font-size:12px; background:#F5F5F5; " >
    <?php extract($_GET); ?>
    <div class="mainPanel" style="width:100%;" >
        <?php include '../header2.php'; ?>
        <div style="width:70%; margin:0 auto; " >
        <div class="contentPanel" style="margin-top:3px; padding:10px; border:1px solid #ccc; background:#fff; ">
        <?php include 'sublist_pagination.php'; ?>    
        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div>    
</body>
</html>

