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
        var searchVal = $('#search').val();
        var loader = $(".view_office").html('<div style="padding:5px;" ><label style="color:#2c2c2c;" >Loading...</label></div>');
        
        if(isWhitespaceOrEmpty(searchVal)){
            $.ajax({
                type: "GET",
                cache : false,
                url: 'list_pagination.php',
                data: { page:page },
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
                url: 'list_pagination.php',
                data: { page:page, search:'true', searchval:searchVal },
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
    
            if(isWhitespaceOrEmpty($(this).val())){
            }else{   
                //window.open('index.php?search=true&selectOpt='+selectOpt+'&searchval='+encodeURIComponent($(this).val()),'_self');
                //alert('asd');
                $.ajax({
                    type: "GET",
                    cache : false,
                    url: 'list_pagination.php',
                    data: { search:'true', searchval:$(this).val() },                    
                    dataType:"html",
                       beforeSend: function(){
                          //setting a timeout
                          $('.contentPanel').html('<div style="height:200px;" >Loading...</div>');  
                        }                     
                }).done(function(response){
                    //alert(response);
                    //clearTimeout(setTimeout(loader, 10000));
                    
                    $(".contentPanel").animate({ scrollTop: 0 }, 0);
                    $('html, body').animate({ scrollTop: 0 }, 0);
                    $(".contentPanel").html(response);//.fadeIn('slow');            
                });                
            }
            
        }
    });  

    $("div#dv_unstld").on("click", function(){
        window.open('../dcrrf/unsettled.php','_self');
    });  

    $("div#dv_blink_eff").on("click", function(){
        window.open('dcrrf_to_print.php','_self');
    });  

    $('[data-toggle="tooltip"]').tooltip();

    var divpanelpolicytrend = $('div#divpanelpolicytrend');
    var clickpoltrend = divpanelpolicytrend.find('li.pollist');
    clickpoltrend.off();
    clickpoltrend.on('click', function(){
        var docid = $(this).attr('polocid');
        //alert(docid);
        window.open('../view/view.php?docid='+docid+'&loc='+encodeURIComponent(window.location.href),'_self');
    }); 

    var divpanelnewpolicy = $('div#divpanelnewpolicy');
    var clickpol = divpanelnewpolicy.find('li.pollist');
    clickpol.off();
    clickpol.on('click', function(){
        var docid = $(this).attr('polocid');
        //alert(docid);
        window.open('../view/view.php?docid='+docid+'&loc='+encodeURIComponent(window.location.href),'_self');
    });     

    var divpanelupdpolicy = $('div#divpanelupdpolicy');
    var clickupdpol = divpanelupdpolicy.find('li.pollist');
    clickupdpol.off();
    clickupdpol.on('click', function(){
        var docid = $(this).attr('polocid');
        window.open('../view/view.php?docid='+docid+'&loc='+encodeURIComponent(window.location.href),'_self');
    });    

    $('a.polseemore').on('click', function(){
        var ps = $(this).attr('ps');
        window.open('../policyview/policyview.php?ps='+ps+'&loc='+encodeURIComponent(window.location.href),'_self');

    });


    $("#mod_ua").modal({ backdrop: 'static', keyboard: false });
	
});
function btn_details(id){
    var pageval = $('.current').attr("val");
    var searchVal = $('#search').val();
    
    if(isWhitespaceOrEmpty(searchVal)){
        window.open('../view/view.php?docid='+id+'&pge='+pageval, '_self');
    }else{
        window.open('../view/view.php?docid='+id+'&pge='+pageval+'&searchval='+searchVal, '_self');
    }
	
}
function isWhitespaceOrEmpty(text) {
   return !/[^\s]/.test(text);
}
function btn_forms(formid){
    window.open('../edit/formview.php?formid='+formid, '_self');
}    
</script>  

<style>
ul.list-group li:hover{
    background:#f8eab4;
    cursor:pointer;
}    

div#dv_unstld{
    cursor: pointer;
}

div#dv_blink_eff{
  background-color: #ccc;
  animation: mymove 0.5s infinite alternate;
  cursor: pointer;
}

@keyframes mymove {
  from {background-color: orange;}
  to {background-color: green; color: #fff;}
}
</style>  
</head>

    
<body style="margin:0; padding:0; font-family:Arial; font-size:12px; background:#F5F5F5; " >

    <div class="mainPanel" style="width:100%;" >
        <?php 
        include '../header2.php'; 
        include '../connect.php';
        ?>
        <div style="width:70%; margin:0 auto; " >
        <div class="contentPanel" style="margin-top:3px; padding:10px; border:1px solid #ccc; background:#fff; ">
        <?php 
        $userid = $_SESSION['userid'];
        $officeid = $_SESSION['officeid'];
        include 'dcrrf_dashboard.php'; 
        include 'dashboard.php'; 
        ?>  
        <div><a id="linkaupload" href="../download_forms" class="btn btn-success btn-sm" role="button"><span class="glyphicon glyphicon-download"  ></span> Download Forms</a></div>  
        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div>

    <?php include 'unsettled_notif.php'; ?>

</body>
</html>
