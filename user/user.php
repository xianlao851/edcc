<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>e-DCC | User</title>
<link rel="icon" href="../icons/mmmh.png">
    
<link rel="stylesheet"  href="../css/navigation_header.css" />        
<script type="text/javascript" src="../js/jquery-1.11.3.min.js"></script>

<script type="text/javascript"  src="../bootstrap/js/bootstrap.js"></script>
<link rel="stylesheet"  href="../bootstrap/css/bootstrap.css" />    
<link rel="stylesheet"  href="../css/pagination.css" />   
<link rel="stylesheet"  href="../css/lower_nav.css" />  
    
<script type="text/javascript" >
$(document).ready(function(){
	
	$('#btn_addUser').on("click", function(){ window.open('add_user.php','_self'); });
    
    $('#search').on("keydown", function(e){
        if(e.keyCode == 13){
            e.preventDefault();
            //alert(selectOpt);
            if(isWhitespaceOrEmpty($(this).val())){
            }else{   
                window.open('user.php?search=true&searchval='+encodeURIComponent($(this).val()),'_self');    
            }
            
        }
    });  
    
    $(document).on("click",".pagination_list",function(){
        var page = $(this).attr("val");
		$.ajax({
			type: "GET",
		 	cache : false,
			url: 'list_pagination.php',
			data: { page:page },
            dataType:"html"
        }).done(function(response){
            $(".contentPanel").animate({ scrollTop: 0 }, 0);
            $('html, body').animate({ scrollTop: 0 }, 0);
            $(".contentPanel").html(response);//.fadeIn('slow');
   
		});    
    });
    
	
});
function btn_details(userid, pageno){
    window.open('edit_user.php?userid='+userid+'&pageno='+pageno, '_self');
}  
function isWhitespaceOrEmpty(text) {
   return !/[^\s]/.test(text);
}        
</script>
<style>     


table {
	background: #f5f5f5;
	border-collapse: separate;
	box-shadow: inset 0 1px 0 #fff;
	font-size: 12px;
	text-align: left;
	width: 100%;
}	

th {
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

th:after {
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

th:first-child {
	border-left: 1px solid #777;	
	box-shadow: inset 1px 1px 0 #999;
}

th:last-child {
	box-shadow: inset -1px 1px 0 #999;
}

td {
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
</style>
</head>

<body style="margin:0; padding:0; font-family:Arial; font-size:12px; background:#F5F5F5; " >
    
    <div class="mainPanel" style="width:100%;" >
        <?php 
        extract($_GET); 
        include '../header5.php'; 
        ?>
        <div style="width:70%; margin:0 auto; " >
        <div class="contentPanel" style="margin-top:3px; padding:10px; border:1px solid #ccc; background:#fff; ">
            <?php include 'list_pagination.php'; ?>  
        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div> 
    
    <!--
    <div class="mainPanel" style="width:100%;" >

        <div style="width:70%; margin:0 auto; " >
        <div class="sPanel" style=" margin-top:10px; ">
            <div style="float:left;" >
                <div style="float:left; margin-top:3px; " ><img src="../icons/user.png" height="14" width="14"  /></div>
                <div style="float:left; margin-left:3px; " >Hi <?php #print $_SESSION['fname']; ?>!&nbsp;&nbsp;<button id="btn_addUser" >Add User</button></div>
                <div style="clear:both;" ></div>            
            </div>            
            <div style="float:right;" >
                Username
                <input type="text" id="search" value="<?php #if(isset($searchval)){ print $searchval; } ?>" placeholder="Type here..." style="border:1px solid #ccc; padding:3px; " />
            </div>
            <div style="clear:both;" ></div>
        </div>
        
        <div class="contentPanel" style="margin-top:5px; padding:10px; border:1px solid #ccc; background:#fff; ">
          
        </div>
        <?php #include '../footer.php'; ?>     
        </div>    
    </div> 
    -->   
</body>
</html>
