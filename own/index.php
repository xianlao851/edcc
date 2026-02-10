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
        var catval = $('#cat option:selected').attr("catn");
        
        
        if(isWhitespaceOrEmpty(searchVal)){
            
            if(parseInt(catval) != 0){
                
                $.ajax({
                    type: "GET",
                    cache : false,
                    url: 'list_pagination.php',
                    data: { page:page, cat:catval },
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
                    data: { page:page },
                    dataType:"html"
                }).done(function(response){
                    clearTimeout(setTimeout(loader, 10000));
                    $(".contentPanel").animate({ scrollTop: 0 }, 0);
                    $('html, body').animate({ scrollTop: 0 }, 0);
                    $(".contentPanel").html(response);//.fadeIn('slow');            
                });               
            }
            
            
        }else{
            
              if(parseInt(catval) != 0){
                  
                    $.ajax({
                        type: "GET",
                        cache : false,
                        url: 'list_pagination.php',
                        data: { page:page, cat:catval, search:'true', searchval:searchVal },
                        dataType:"html"
                    }).done(function(response){
                        clearTimeout(setTimeout(loader, 10000));
                        $(".contentPanel").animate({ scrollTop: 0 }, 0);
                        $('html, body').animate({ scrollTop: 0 }, 0);
                        $(".contentPanel").html(response);//.fadeIn('slow');  
                        //alert('asd');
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
            
        }

        
	});
    
    
    $("#search").on("keydown", function(e){
        if(e.keyCode == 13){
            e.preventDefault();
            var searchVal = $(this).val();
            var catval = $('#cat option:selected').attr("catn");
            //var loader = $(".view_office").html('<div style="padding:5px;" ><label style="color:#2c2c2c;" >Loading...</label></div>');
            
            window.open('../sr/index.php?lactive=div&searchval='+encodeURIComponent(searchVal)+'&loc='+encodeURIComponent(window.location.href),'_self');
            
            /*
            if(isWhitespaceOrEmpty(searchVal)){
                if(parseInt(catval) != 0){
                    $.ajax({
                        type: "GET",
                        cache : false,
                        url: 'list_pagination.php',
                        data: { cat:catval },
                        dataType:"html"
                    }).done(function(response){
                        clearTimeout(setTimeout(loader, 10000));
                        $(".contentPanel").animate({ scrollTop: 0 }, 0);
                        $('html, body').animate({ scrollTop: 0 }, 0);
                        $(".contentPanel").html(response);//.fadeIn('slow');   
                    });                  
                }else{
                      //alert(catval);
                      $.ajax({
                        type: "GET",
                        cache : false,
                        url: 'list_pagination.php',
                        data: {  },
                        dataType:"html"
                    }).done(function(response){
                        clearTimeout(setTimeout(loader, 10000));
                        $(".contentPanel").animate({ scrollTop: 0 }, 0);
                        $('html, body').animate({ scrollTop: 0 }, 0);
                        $(".contentPanel").html(response);//.fadeIn('slow');   
                    });                  
                }
            }else{   

                
                  if(parseInt(catval) != 0){
                    $.ajax({
                        type: "GET",
                        cache : false,
                        url: 'list_pagination.php',
                        data: { cat:catval, search:'true', searchval:searchVal },
                        dataType:"html"
                    }).done(function(response){
                        clearTimeout(setTimeout(loader, 10000));
                        $(".contentPanel").animate({ scrollTop: 0 }, 0);
                        $('html, body').animate({ scrollTop: 0 }, 0);
                        $(".contentPanel").html(response);//.fadeIn('slow');  
                        //alert('asd');
                    }); 
                  }else{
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
                        //alert('asd');
                    });                       
                  }               
            }*/
            
        }
    });   
    

     $(document).on("change","#cat",function(){
         var catval = $('#cat option:selected').attr("catn");
         var searchVal = $('#search').val();
         var loader = $(".view_office").html('<div style="padding:5px;" ><label style="color:#2c2c2c;" >Loading...</label></div>');
         
            if(isWhitespaceOrEmpty(searchVal)){
                if(parseInt(catval) != 0){
                    $.ajax({
                        type: "GET",
                        cache : false,
                        url: 'list_pagination.php',
                        data: { cat:catval },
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
                        data: {  },
                        dataType:"html"
                    }).done(function(response){
                        clearTimeout(setTimeout(loader, 10000));
                        $(".contentPanel").animate({ scrollTop: 0 }, 0);
                        $('html, body').animate({ scrollTop: 0 }, 0);
                        $(".contentPanel").html(response);//.fadeIn('slow');   
                    });                  
                }
            
            }else{
                
                  if(parseInt(catval) != 0){
                    $.ajax({
                        type: "GET",
                        cache : false,
                        url: 'list_pagination.php',
                        data: { cat:catval, search:'true', searchval:searchVal },
                        dataType:"html"
                    }).done(function(response){
                        clearTimeout(setTimeout(loader, 10000));
                        $(".contentPanel").animate({ scrollTop: 0 }, 0);
                        $('html, body').animate({ scrollTop: 0 }, 0);
                        $(".contentPanel").html(response);//.fadeIn('slow');  
                        //alert('asd');
                    });                  
                }else{
                    $.ajax({
                        type: "GET",
                        cache : false,
                        url: 'list_pagination.php',
                        data: {  search:'true', searchval:searchVal },
                        dataType:"html"
                    }).done(function(response){
                        clearTimeout(setTimeout(loader, 10000));
                        $(".contentPanel").animate({ scrollTop: 0 }, 0);
                        $('html, body').animate({ scrollTop: 0 }, 0);
                        $(".contentPanel").html(response);//.fadeIn('slow');            
                    });               
                }              
           
            }

     });
    
    
	
});
function btn_details(id){
    /*
    var catval = $('#cat option:selected').attr("catn");
    var pageval = $('.current').attr("val");
    var searchVal = $('#search').val();
    
    if(isWhitespaceOrEmpty(searchVal)){
        if(parseInt(catval) != 0){
            window.open('../view/view.php?docid='+id+'&pge='+pageval+'&cat='+catval+'&lactive=own', '_self');
        }else{
            window.open('../view/view.php?docid='+id+'&pge='+pageval+'&lactive=own', '_self');
        }
    }else{
        if(parseInt(catval) != 0){
            window.open('../view/view.php?docid='+id+'&cat='+catval+'&searchval='+searchVal+'&pge='+pageval+'&lactive=own', '_self');
        }else{
            window.open('../view/view.php?docid='+id+'&pge='+pageval+'&searchval='+searchVal+'&lactive=own', '_self');
        }        
    }
    */
    
    window.open('../view/view.php?docid='+id+'&loc='+encodeURIComponent(window.location.href), '_self');
    //var urlval = window.location.href;
    //alert(urlval);
	
}
function isWhitespaceOrEmpty(text) {
   return !/[^\s]/.test(text);
}
function btn_forms(formid){
    window.open('../edit/formview.php?formid='+formid, '_self');
}    
</script>    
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
        <?php include 'list_pagination.php'; ?>    
        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div>    
</body>
</html>
