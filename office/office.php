<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>e-DCC | Office</title>     
<link rel="icon" href="../icons/mmmh.png">
    
<link rel="stylesheet"  href="../css/navigation_header.css" />       
<script type="text/javascript" src="../js/jquery-1.11.3.min.js"></script>
    
<script type="text/javascript"  src="../bootstrap/js/bootstrap.js"></script>
<link rel="stylesheet"  href="../bootstrap/css/bootstrap.css" />    
<link rel="stylesheet"  href="../css/pagination.css" />   
<link rel="stylesheet"  href="../css/list_table.css" /> 
<link rel="stylesheet"  href="../css/lower_nav.css" />         

<script type="text/javascript">
$(document).ready(function(){

	var tbod_off = $('tbody#tbod_off');

    $('#btn_addOffice').on("click", function(){
        //alert('asd');
        window.open('add_office.php','_self');
    });

    var btnEdit = tbod_off.find('button.edit');
    btnEdit.off();
    btnEdit.on("click", function(){
        var offid = $(this).attr('off');
        window.open('edit_office.php?offid='+offid,'_self');
    });
    
    $("#search").on("keydown", function(e){
        if(e.keyCode == 13){
            e.preventDefault();
    
            if(isWhitespaceOrEmpty($(this).val())){
            }else{   
                window.open('office.php?searchval='+$(this).val(),'_self');
                /*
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
                    
                    $(".contentPanel").animate({ scrollTop: 0 }, 0);
                    $('html, body').animate({ scrollTop: 0 }, 0);
                    $(".contentPanel").html(response);//.fadeIn('slow');            
                });
                */
            }
            
        }
    });   
    
});

function isWhitespaceOrEmpty(text) {
   return !/[^\s]/.test(text);
}    
</script>
<style>      
.pagin {
}
.pagin * {
color:#0A7EC5;
margin: 2px;
}
.pagin a {
		border:solid 1px #e99d44;
		text-decoration:none;
		background:#F8FCFF;
		padding:4px 10px;
		font-size:.80em;
		color:#e99d44;	
}

.pagin span, .pagin a:hover, .pagin a:active,.pagin span.current {
		color:#FFFFFF;
		background:#e99d44;
		font-size:.80em;
			
}
.pagin span,.current{
	padding:5px 10px;
}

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
        include '../header4.php'; 
        ?>
        <div style="width:70%; margin:0 auto; " >
        <div class="contentPanel" style="margin-top:3px; padding:10px; border:1px solid #ccc; background:#fff; ">
            <div style=" padding-bottom:5px; " >
                <div style="float:left; color:#444; font-size:18px;" >Office</div>
                <div style="float:right;" ><button id="btn_addOffice" class="btn btn-primary btn-sm" ><span class="glyphicon glyphicon-plus"></span> Add Office</button> <a role="button" class="btn btn-default btn-sm" href="sub_office.php" >Sub Office</a></div>
                <div style="clear:both;" ></div>
                
            </div>
            <div style=" padding-top:5px; border-top:1px solid #CCC;  " >
            <table>
              <thead>
                <tr>
                  <th width="40%" >Office</th>
                  <th width="46%" >Google Form Link</th>
                  <th width="7%" >Status</th>
                  <th width="7%" >&nbsp;</th>    
                </tr>
              </thead>
            <tbody id="tbod_off" >            
	            <?php
	            include '../connect.php';    
	                
	            $queryconcat = "";
	                
	            if(isset($searchval)){
	                
	                $queryconcat.=" WHERE `officeName` LIKE '%$searchval%' ";
	                
	                $activitymessage = "Searched Office '".$searchval."'";
	                $userid = $_SESSION['userid'];
	                $qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userid', NOW()) ");                
	            }    
	                
	            $queryOffice = mysqli_query($db," SELECT `officeID`,`officeName`, `google_forms_path`, `status` FROM `tbl_office` $queryconcat ORDER BY `officeName` ASC ");
	            while($rowOffice = mysqli_fetch_array($queryOffice, MYSQLI_ASSOC)){
	            	$offname = $rowOffice['officeName'];
	            	$gfp     = $rowOffice['google_forms_path'];
	            	$status  = $rowOffice['status'];
	            	?>
	                <tr>
	                    <td><?php print $offname; ?></td>
	                    <td style="word-break:break-all;"><?php print $gfp; ?></td>
	                    <td><?php ($status == 'A') ? print '<span style="color:green;" >Active</span>' : print '<span style="color:red;" >Deactived</span>'; ?></td>
	                    <td align="center" ><button type="button" class="btn btn-primary btn-xs edit" off="<?php print $rowOffice['officeID']; ?>" ><span  class="glyphicon glyphicon-pencil"></span></td>
	                </tr> 
	            
	            <?php
	            }?>
            </tbody>
            </table>
            </div>    
        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div>     
    
   
</body>
</html>
