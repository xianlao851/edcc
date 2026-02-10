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
        window.open('rmpview.php?officeid='+offid+'&loc='+encodeURIComponent(window.location.href),'_self');

    });
    
    
    
    $("#search").on("keydown", function(e){
        if(e.keyCode == 13){
            e.preventDefault();
            var searchVal = $(this).val();
            var category = $('#cat option:selected').attr('attrcat');
            //var loader = $(".view_office").html('<div style="padding:5px;" ><label style="color:#2c2c2c;" >Loading...</label></div>');
            
            window.open('../sr/index.php?lactive=ovr&searchval='+encodeURIComponent(searchVal)+'&loc='+encodeURIComponent(window.location.href),'_self');

            
        }
    });   
    
    
});

function isWhitespaceOrEmpty(text) {
   return !/[^\s]/.test(text);
}

function btn_back(){
    window.open('../admin/','_self')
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
            <div style=" float:left; color:#444; font-size:18px; " >Risk Management Plan</div>           
            <div style=" float:right; padding-bottom: 5px; " align="right" >
                <button class="btn btn-default btn-xs" onclick="btn_back()" ><span class="glyphicon glyphicon-chevron-left"></span> Back</button>
            </div>
            <div style="clear: both;" ></div>
            <div style="padding:5px;  border-top:1px solid;" >
            <ul id="catList">
                <?php
                $qdoccat = mysqli_query($db," 
                SELECT 
                    `tbl_rmp`.`officeid`,
                    `tbl_office`.`officeName`
                FROM `tbl_rmp` 
                LEFT JOIN `tbl_office` ON `tbl_rmp`.`officeid` = `tbl_office`.`officeID`
                WHERE 
                `tbl_rmp`.`status` = 'A'
                GROUP BY `tbl_rmp`.`officeid`
                ORDER BY `tbl_office`.`officeName` ASC
                ");
                while($rowdoccat = mysqli_fetch_array($qdoccat, MYSQLI_ASSOC)){?>
                    <li><a class="a_offlist" style="cursor:pointer;" offid="<?php print $rowdoccat['officeid']; ?>"><?php print $rowdoccat['officeName']; ?></a></li>
                <?php    
                }if(mysqli_num_rows($qdoccat) == 0){
                    print "<li style='color:red;' >No record found</li>";
                }
                ?>
            </ul>
            </div>     
        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div>    
</body>
</html>
