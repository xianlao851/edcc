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

    $('.a_subcat').on("click", function(){

        var category = $(this).attr('catn');
        var offid = $(this).attr('offid');
        var offname  = $('input#offname').val();
        var suboffid = $(this).attr('suboffid');
        var suboffname = $(this).attr('suboffname');

        if(isWhitespaceOrEmpty($('#search').val())){
            window.open('mainofficepolicyview.php?lactive=dep&category='+category+'&offid='+offid+'&offname='+offname+'&suboffid='+suboffid+'&suboffname='+suboffname,'_self');
        }else{
            window.open('mainofficepolicyview.php?lactive=dep&search=true&searchval='+$(this).val()+'&category='+category+'&offid='+offid+'&offname='+offname+'&suboffid='+suboffid+'&suboffname='+suboffname,'_self');
        }
        
    }); 
    
    $("#search").on("keydown", function(e){
        if(e.keyCode == 13){
            e.preventDefault();
            var searchVal = $(this).val();
            var catval = $('#cat option:selected').attr("catn");

            window.open('../sr/index.php?lactive=dep&searchval='+encodeURIComponent(searchVal)+'&loc='+encodeURIComponent(window.location.href),'_self');   
            
        }
    });  
    
    $("button#btn_back").on("click", function(){
        var offid   =  $('input#offid').val();
        var offname =  $('input#offname').val();
        window.open('mainofficeview.php?lactive=dep&offid='+offid+'&offname='+offname,'_self');
    });    
    
});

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
            <input type="hidden" id="offid" value="<?php print $offid; ?>" >
            <input type="hidden" id="offname" value="<?php print $offname; ?>" >
            <div >
               <div style="border-bottom:1px solid; padding-bottom: 5px;" >
                   <div class="col-md-8" ><strong><?php print $suboffname; ?></strong></div>
                   <div class="col-md-4" align="right" ><button class="btn btn-xs btn-default" id="btn_back" ><span class="glyphicon glyphicon-menu-left" ></span>Back</button></div>
                   <div style="clear: both;" ></div>
               </div>                
                <div style="padding:5px;" >

                        <div  style="padding-left:5px;" >
                            <ul id="catList">
                            <?php
                            $qdoccat = mysqli_query($db," 
                            SELECT 
                                `tbl_document`.`category`
                            FROM `tbl_document` 
                            WHERE 
                                `tbl_document`.`officeid` = '$suboffid'
                                AND `tbl_document`.`status` = 'A'
                            GROUP BY `tbl_document`.`category`
                            ");
                            while($rowdoccat = mysqli_fetch_array($qdoccat, MYSQLI_ASSOC)){?>
                                <li><a class="a_subcat" suboffid='<?php print $suboffid; ?>' suboffname='<?php print $suboffname; ?>' offid='<?php print $offid; ?>' catn="<?php print $rowdoccat['category'] ?>" href="#"><?php print $rowdoccat['category']; ?></a></li>
                            <?php    
                            }
                            if(mysqli_num_rows($qdoccat) == 0){
                                print '<li style="color:red;" >No record found.</li>';
                            }
                            ?>
                            </ul> 
                        </div>        
                </div>
            </div>               
        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div>    
</body>
</html>
