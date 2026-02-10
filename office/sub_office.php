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
        window.open('add_suboffice.php','_self');
    });
    
    var btnEdit = tbod_off.find('button.edit');
    btnEdit.off();
    btnEdit.on("click", function(){
        var suboffid = $(this).attr('suboffid');
        window.open('edit_suboffice.php?suboffid='+suboffid,'_self');
    });
    
    $("#search").on("keydown", function(e){
        if(e.keyCode == 13){
            e.preventDefault();
    
            if(isWhitespaceOrEmpty($(this).val())){
            }else{   
                window.open('sub_office.php?searchval='+$(this).val(),'_self');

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
                <div style="float:left; color:#444; font-size:18px;" >Sub Office</div>
                <div style="float:right;" ><button id="btn_addOffice" class="btn btn-primary btn-sm" ><span class="glyphicon glyphicon-plus" ></span> Add</button> </div>
                <div style="clear:both;" ></div>
                
            </div>
            <div style=" padding-top:5px; border-top:1px solid #CCC;  " >
            <table>
              <thead>
                <tr>
                  
                  <th width="29%" >Branch Office</th>
                  <th width="29%" >Office</th>
                  <th width="30%" >Google Form Link</th>
                  <th width="7%" >Status</th>
                  <th width="5%" >&nbsp;</th>    
                </tr>
              </thead>
            <tbody id="tbod_off">            
            <?php
            include '../connect.php';    
                
            $queryconcat = "";
                
            if(isset($searchval)){
                
                $queryconcat.=" WHERE `suboffdesc` LIKE '%$searchval%' ";
                
                $activitymessage = "Searched Sub Office '".$searchval."'";
                $userid = $_SESSION['userid'];
                $qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userid', NOW()) ");                
            }    
                
            $queryOffice = mysqli_query($db," 
                                SELECT 
                                    `tbl_sub_office`.`suboffid`
                                    ,`tbl_sub_office`.`offid`
                                    ,`tbl_sub_office`.`suboffdesc`
                                    ,`tbl_sub_office`.`google_forms_path`
                                    ,`tbl_sub_office`.`status`
                                    ,`tbl_office`.`officeName` 
                                FROM `tbl_sub_office` 
                                INNER JOIN `tbl_office`
                                    ON `tbl_sub_office`.`offid` = `tbl_office`.`officeID`
                                $queryconcat ORDER BY `suboffdesc` ASC ");
            while($rowOffice = mysqli_fetch_array($queryOffice, MYSQLI_ASSOC)){
                $brnchname = $rowOffice['suboffdesc'];
                $offname   = $rowOffice['officeName'];
                $gfp       = $rowOffice['google_forms_path'];
                $status    = $rowOffice['status'];
                ?>
                <tr>
                    <td><?php print $brnchname; ?></td>
                    <td><?php print $offname; ?></td>
                    <td style="word-break:break-all;" ><?php print $gfp; ?></td>
                    <td><?php ($status == 'A') ? print '<span style="color:green;" >Active</span>' : print '<span style="color:red;" >Deactived</span>'; ?></td>
                    <td align="center" ><button type="button" class="btn btn-primary btn-xs edit" suboffid="<?php print $rowOffice['suboffid']; ?>" ><span  class="glyphicon glyphicon-pencil"></span></td>

                </tr> 
            
            <?php
            }

            if(mysqli_num_rows($queryOffice) == 0){?>
                <tr>
                    <td colspan="3" style="color:red;" >No record found..</td>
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
