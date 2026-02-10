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
<script type="text/javascript" >
$(document).ready(function(){
    
    $(document).on("click",".pagination_list",function(){
        var page = $(this).attr("val");
        var searchVal = $('#search').val();
        var selectOpt = $('#selectOpt').val();
        var loader = $(".view_office").html('<div style="padding:5px;" ><label style="color:#2c2c2c;" >Loading...</label></div>');
        
        if(selectOpt == '6' || selectOpt == '7'){
            var offid = $('#offList').val();
            $.ajax({
                type: "GET",
                cache : false,
                url: 'list_pagination.php',
                data: { page:page, office:'true', offid:offid, selectOpt:selectOpt },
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
                data: { page:page, search:'true', searchval:searchVal, selectOpt:selectOpt },
                dataType:"html"
            }).done(function(response){
                clearTimeout(setTimeout(loader, 10000));
                $(".contentPanel").animate({ scrollTop: 0 }, 0);
                $('html, body').animate({ scrollTop: 0 }, 0);
                $(".contentPanel").html(response);//.fadeIn('slow');            
            });            
        }
        
	});
    
    
    $(document).on("click",".pagination_form",function(){
        var fpage = $(this).attr("val"); 
        var fsearchVal = $('#fsearch').val();
        var selectOpt = $('#selectOpt').val();
        var loader = $(".view_office").html('<div style="padding:5px;" ><label style="color:#2c2c2c;" >Loading...</label></div>');
        
        $.ajax({
            type: "GET",
            cache : false,
            url: 'forms_pagination.php',
            data: { page:fpage, search:'true', searchval:fsearchVal, selectOpt:selectOpt },
            dataType:"html"
        }).done(function(response){
            clearTimeout(setTimeout(loader, 10000));
            $(".contentPanel").animate({ scrollTop: 0 }, 0);
            $('html, body').animate({ scrollTop: 0 }, 0);
            $(".contentPanel").html(response);//.fadeIn('slow');            
        });
        
    });
    
    $('#selectOpt').on("change", function(){
            var opt = $(this).val();
            //alert(opt);
            if(opt == '6'){
                //alert('asd');
                $.ajax({
                    type: "GET",
                    cache : false,
                    url: 'off_list.php',
                    dataType:"html"
                }).done(function(response){
                    $('.f_right').html(response);
                });  
            }else if(opt == '7'){
                var divi = $('#selectOpt option:selected').data('div');
                //alert(divi);
                $.ajax({
                    type: "GET",
                    cache : false,
                    url: 'off_list.php',
                    data: {divi:divi},
                    dataType:"html"
                }).done(function(response){
                    //alert(response);
                    $('.f_right').html(response);
                });
            }else if(opt == '8'){
                $.ajax({
                    type: "GET",
                    cache : false,
                    url: 'f_box.php',
                    dataType:"html"
                }).done(function(response){
                    $('.f_right').html(response);
                });               
            }else{
                $.ajax({
                    type: "GET",
                    cache : false,
                    url: 's_box.php',
                    dataType:"html"
                }).done(function(response){
                    $('.f_right').html(response);
                });
                
            }        
    });
    
    
    $(document).on("keydown", "#fsearch", function(e){
        if(e.keyCode == 13){
            e.preventDefault();
            
            if(isWhitespaceOrEmpty($(this).val())){
            }else if(selectOpt == '0'){
            }else{
                var selectOpt = $('#selectOpt').val();
                var fsearchVal = $(this).val();
                alert(fsearchVal);
                $.ajax({
                    type: "GET",
                    cache : false,
                    url: 'forms_pagination.php',
                    data: { search:'true', searchval:fsearchVal, selectOpt:selectOpt },
                    dataType:"html"
                }).done(function(response){
                    alert(response);
                    //clearTimeout(setTimeout(loader, 10000));
                    $(".contentPanel").animate({ scrollTop: 0 }, 0);
                    $('html, body').animate({ scrollTop: 0 }, 0);
                    $(".contentPanel").html(response);//.fadeIn('slow');            
                });                  
            }
            
        }else{
            //e.preventDefault();
            //alert('asd');
            if(isWhitespaceOrEmpty($(this).val())){
            }else if(selectOpt == '0'){
            }else{      
                var sval = $(this).val();    
                var selectOpt = $('#selectOpt').val(); 
                //alert(selectOpt);
                $.ajax({
                    type: "GET",
                    cache : false,
                    url: 'forms_pagination.php',
                    data: { search:'true', searchval:sval, selectOpt:selectOpt },                    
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
    
    
    $(document).on("keydown", "#search", function(e){
        if(e.keyCode == 13){
            e.preventDefault();
            var selectOpt = $('#selectOpt').val();
            if(isWhitespaceOrEmpty($(this).val())){
            }else if(selectOpt == '0'){
            }else{   
                window.open('index.php?search=true&selectOpt='+selectOpt+'&searchval='+encodeURIComponent($(this).val()),'_self');    
            }
            
        }else{
            //e.preventDefault();
            //alert('asd');
            var sval = $(this).val();    
            var selectOpt = $('#selectOpt').val();
            if(isWhitespaceOrEmpty($(this).val())){
            }else if(selectOpt == '0'){
            }else{               
                $.ajax({
                    type: "GET",
                    cache : false,
                    url: 'list_pagination.php',
                    data: { search:'true', searchval:sval, selectOpt:selectOpt },                    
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
    
    $(document).on("change", "#offList", function(){
        var offid = $(this).val();
        //var selectOpt = $('#selectOpt').val();
        //alert(offid);
        if(offid != '0'){
            $.ajax({
                type: "POST",
                cache : false,
                url: 'off_cat.php',
                data: { offid:offid },
                dataType:"html"
            }).done(function(response){
                $(".contentPanel").animate({ scrollTop: 0 }, 0);
                $('html, body').animate({ scrollTop: 0 }, 0);
                $(".contentPanel").html(response);//.fadeIn('slow');  
            }); 
        }
    });
    
    $(document).on("click", ".catLink", function(){
        var cat = $(this).attr("cat");
        var offList = $('#offList').val();
        $.ajax({
            type: "POST",
            cache : false,
            url: 'off_doclist.php',
            data: { officeid:offList, cat:cat },
            dataType:"html"
        }).done(function(response){
            $(".contentPanel").animate({ scrollTop: 0 }, 0);
            $('html, body').animate({ scrollTop: 0 }, 0);
            $(".contentPanel").html(response);//.fadeIn('slow');  
        });        
        
    });
    
    $(document).on("click", "#btn_backOffCatList", function(){
        var hidofficeid = $('#hidoffid').val();
        //alert(hidofficeid);
        
        $.ajax({
            type: "POST",
            cache : false,
            url: 'off_cat.php',
            data: { offid:hidofficeid },
            dataType:"html"
        }).done(function(response){
            $(".contentPanel").animate({ scrollTop: 0 }, 0);
            $('html, body').animate({ scrollTop: 0 }, 0);
            $(".contentPanel").html(response);//.fadeIn('slow');  
        });        
    });
    
    
    
    $('#btn_uf').on("click", function(){
        window.open('../upload/upload.php','_self');
    });
    
	
});
function btn_details(id){
	window.open('../view/view.php?docid='+id, '_self');
}
function isWhitespaceOrEmpty(text) {
   return !/[^\s]/.test(text);
}
function btn_forms(formid){
    window.open('../edit/formview.php?formid='+formid, '_self');
}    
</script>    
</head>
<style>
  
.pagin {
}
.pagin * {
color:#0A7EC5;
margin: 2px;
}
.pagin a{
		border:solid 1px #e99d44;
		text-decoration:none;
		background:#F8FCFF;
		padding:4px 10px;
		font-size:.80em;
		color:#e99d44;	
}

.pagin span, .pagin a:hover, .pagin a:active,.pagin span.current{
		color:#FFFFFF;
		background:#e99d44;
		font-size:.80em;
			
}
.pagin span,.current{
	padding:5px 10px;
}

table{
	background: #f5f5f5;
	border-collapse: separate;
	box-shadow: inset 0 1px 0 #fff;
	font-size: 12px;
	text-align: left;
	width: 100%;
}	

th{
	background: linear-gradient(#777, #444);
	border-left: 1px solid #555;
	border-right: 1px solid #777;
	border-top: 1px solid #555;
	border-bottom: 1px solid #333;
	box-shadow: inset 0 1px 0 #999;
	color: #fff;
  font-weight: bold;
	padding: 5px;
	position: relative;
	text-shadow: 0 1px 0 #000;	
}

th:after{
	background: linear-gradient(rgba(255,255,255,0), rgba(255,255,255,.08));
	content: '';
	display: block;
	height: 25%;
	left: 0;
	margin: 1px 0 0 0;
	position: absolute;
	top: 25%;
	width: 100%;
}

th:first-child{
	border-left: 1px solid #777;	
	box-shadow: inset 1px 1px 0 #999;
}

th:last-child{
	box-shadow: inset -1px 1px 0 #999;
}

td{
	border-right: 1px solid #fff;
	border-left: 1px solid #e8e8e8;
	border-top: 1px solid #fff;
	border-bottom: 1px solid #e8e8e8;
	padding: 5px;
	position: relative;
	transition: all 300ms;
}

td:first-child {
	box-shadow: inset 1px 0 0 #fff;
}	

td:last-child {
	border-right: 1px solid #e8e8e8;
	box-shadow: inset -1px 0 0 #fff;
}	


tr:nth-child(odd) td {
	background:#fff;	
}

tr:last-of-type td {
	box-shadow: inset 0 -1px 0 #fff; 
}

tr:last-of-type td:first-child {
	box-shadow: inset 1px -1px 0 #fff;
}	

tr:last-of-type td:last-child {
	box-shadow: inset -1px -1px 0 #fff;
}	

tbody:hover td {
	color: transparent;
	text-shadow: 0 0 3px #aaa;
}

tbody:hover tr:hover td {
    background:#f8eab4;
	color: #444;
	text-shadow: 0 1px 0 #fff;
} 


.category{
    text-decoration: none;
}   
.category li{
    list-style:square;
}    
    
</style>
    
<body style="margin:0; padding:0; font-family:Arial; font-size:12px; background:#F5F5F5; " >
    <div class="mainPanel" style="width:100%;" >
        <?php 
        include '../header.php';
        include '../connect.php';
        extract($_GET); ?>
        <div style="width:70%; margin:0 auto; " >
        <div class="sPanel" style=" margin-top:10px; ">
            <div style="float:left;" >
                <div style="float:left; margin-top:3px; " ><img src="../icons/user.png" height="14" width="14"  /></div>
                <div style="float:left; margin-left:3px; " >Hi <?php print $_SESSION['fname']; ?>!&nbsp;&nbsp;<button id="btn_uf" >Upload File</button></div>
                <div style="clear:both;" ></div>
            </div>
            <div style="float:right;" >
                <div style="float:left; margin-right:5px; " >
                Search
                <select id="selectOpt" style="padding:2px; width:200px; " >
                    <option value="0" >--Select option--</option>
                    <option value="1" <?php if(isset($selectOpt)){ $selectOpt == '1' ? print 'selected':''; }?> >Title</option>
                    <option value="2" <?php if(isset($selectOpt)){ $selectOpt == '2' ? print 'selected':''; }?> >Category</option>
                    <option value="3" <?php if(isset($selectOpt)){ $selectOpt == '3' ? print 'selected':''; }?> >Code</option>
                    <option value="4" <?php if(isset($selectOpt)){ $selectOpt == '4' ? print 'selected':''; }?> >Keywords</option>
                    <option value="5" <?php if(isset($selectOpt)){ $selectOpt == '5' ? print 'selected':''; }?> >Author</option>
                    <option value="8" <?php if(isset($selectOpt)){ $selectOpt == '8' ? print 'selected':''; }?> >Forms</option>
                    <option value="6" <?php if(isset($selectOpt)){ $selectOpt == '6' ? print 'selected':''; }?> >Office</option>
                    <?php
                    if($_SESSION['roleid'] == '1'){?>
                    <optgroup label="Division" >
                        <option data-div="6" value="7" >Committee</option>
                        <option data-div="5" value="7" >Finance</option>
                        <option data-div="4" value="7" >HOPSS</option>
                        <option data-div="2" value="7" >Medical</option>
                        <option data-div="3" value="7" >Nursing</option>
                        <option data-div="1" value="7" >OMCC</option>
                    </optgroup>
                    <?php
                    }?>
                </select>                
                </div>
                <div style="float:right;" class="f_right" >
                <input type="text" id="search" value="<?php if(isset($searchval)){ print $searchval; } ?>" placeholder="Type here..." style="border:1px solid #ccc; width:300px; padding:3px;" />                
                </div>
                <div style="clear:both;" ></div>
            </div>
            <div style="clear:both;" ></div>
        </div>
        
        <div class="contentPanel" style="margin-top:5px; padding:10px; border:1px solid #ccc; background:#fff; ">
        <?php include 'list_pagination.php'; ?>    
        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div>    
</body>
</html>
