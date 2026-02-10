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

    
    $(".a_offlist").on("click", function(){
        var offid = $(this).attr('offid');
        var offname = $(this).attr('offname'); 

        window.open('contentview.php?offid='+offid+'&offname='+offname,'_self');

        /*
        $.ajax({
            type: "POST",
            cache : false,
            url: 'contentview.php',
            data: { offid:offid, offname:offname },                    
            dataType:"html",
               beforeSend: function(){
                  $('.contentPanel').html('<div style="height:200px;" >Loading...</div>');  
                }                     
        }).done(function(response){

            $(".contentPanel").animate({ scrollTop: 0 }, 0);
            $('html, body').animate({ scrollTop: 0 }, 0);
            $(".contentPanel").html(response);//.fadeIn('slow');            
        });
        */
        
    });
    
    
    $(document).on("click", ".a_cat", function(){
        var category = $(this).attr('catn');
        var offid = $(this).attr('offid');

        if(isWhitespaceOrEmpty($('#search').val())){
            window.open('viewlist.php?lactive=gpp&category='+category+'&offid='+offid,'_self');
        }else{
            window.open('viewlist.php?lactive=gpp&search=true&searchval='+$(this).val()+'&category='+category+'&offid='+offid,'_self');
        }
        
    }); 
    
    
    
    $(document).on("click",".pagination_list",function(){
        var page = $(this).attr("val");
        var searchVal = $('#search').val();
        var loader = $(".view_office").html('<div style="padding:5px;" ><label style="color:#2c2c2c;" >Loading...</label></div>');
        var catval = $('#cat').val();
        var category = $('#cat option:selected').attr('attrcat');
        
        
        if(isWhitespaceOrEmpty(searchVal)){
            
                
                $.ajax({
                    type: "GET",
                    cache : false,
                    url: 'list_pagination.php',
                    data: { page:page, category:category },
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
                    data: { page:page, search:'true', searchval:searchVal, category:category },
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
            var loader = $(".view_office").html('<div style="padding:5px;" ><label style="color:#2c2c2c;" >Loading...</label></div>');
            
            if(isWhitespaceOrEmpty(searchVal)){

            }else{   
 
                
                $.ajax({
                    type: "GET",
                    cache : false,
                    url: 'list_pagination.php',
                    data: { search:'true', searchval:$(this).val(), category:category },                    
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
                    //alert('asd');
                });                       
                                
            }
            
        }
    });   
    
    
    $('.suboff').hide();
    
    $(".divs").on("click", function(){
        var divval = $(this).attr('dvsn');
        $('#'+divval).toggle('fast');
        //alert(divval);
        
        
    });
    
    $(document).on("click","#divpol", function(){
        location.reload();
    });
    
});
function btn_details(id){
	//window.open('../view/view.php?docid='+id, '_self');
    var catval    = $('#cat').val();
    var pageval   = $('.current').attr("val");
    var searchVal = $('#search').val();
    
    if(isWhitespaceOrEmpty(searchVal)){
        if(parseInt(catval) != 0){
            window.open('../view/view.php?docid='+id+'&pge='+pageval+'&cat='+catval+'&lactive=ovr', '_self');
        }else{
            window.open('../view/view.php?docid='+id+'&pge='+pageval+'&lactive=ovr', '_self');
        }
    }else{
        if(parseInt(catval) != 0){
            window.open('../view/view.php?docid='+id+'&cat='+catval+'&searchval='+searchVal+'&pge='+pageval+'&lactive=ovr', '_self');
        }else{
            window.open('../view/view.php?docid='+id+'&pge='+pageval+'&searchval='+searchVal+'&lactive=ovr', '_self');
        }        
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
    .divs:hover, #divpol:hover{
        color:orange;
    } 
    
</style>    
</head>

    
<body style="margin:0; padding:0; font-family:Arial; font-size:12px; background:#F5F5F5; " >
    <?php 
    include '../connect.php';
    extract($_GET); 
    ?>
    
    <div class="mainPanel" style="width:100%;" >
        <?php include '../header2.php'; ?>
        <div style="width:70%; margin:0 auto; " >
        <div class="contentPanel" style="margin-top:3px; padding:10px; border:1px solid #ccc; background:#fff; ">
        <?php 
        include 'officeview.php'; 
        ?>    
        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div>    
</body>
</html>
