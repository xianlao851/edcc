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

    $(document).on("click", ".a_cat", function(){
        var category = $(this).attr('catn');
        var offid = $(this).attr('offid');
        var offname = $(this).attr('offname');
        if(isWhitespaceOrEmpty($('#search').val())){
            window.open('viewlist.php?lactive=div&category='+category+'&offid='+offid+'&offname='+offname,'_self');
        }else{
            window.open('viewlist.php?lactive=div&search=true&searchval='+$(this).val()+'&category='+category+'&offid='+offid+'&offname='+offname,'_self');
        }
        
    });     


    $("#search").on("keydown", function(e){
        if(e.keyCode == 13){
            e.preventDefault();
            var searchVal = $(this).val();
            var category = $('#cat option:selected').attr('attrcat');
            window.open('../sr/index.php?lactive=div&searchval='+encodeURIComponent(searchVal)+'&loc='+encodeURIComponent(window.location.href),'_self');
            
        }
    });

    $('button#btn_back').on('click', function(){
        //var locid = decodeURIComponent($('#locid').val());
        window.open('index.php?lactive=div','_self');
        //alert('asd');
    });
    
    
});
function btn_details(id){
    window.open('../view/view.php?docid='+id+'&loc='+encodeURIComponent(window.location.href), '_self');
}
function isWhitespaceOrEmpty(text) {
   return !/[^\s]/.test(text);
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
            <textarea style="display: none;" id="locid" ><?php print $loc; ?></textarea>
            <div >
               <div style="border-bottom:1px solid; padding-bottom: 5px;" >
                   <div class="col-md-8" ><strong><?php print strtoupper($offname); ?></strong></div>
                   <div class="col-md-4" align="right" ><button class="btn btn-sm btn-default" id="btn_back" ><span class="glyphicon glyphicon-menu-left" ></span>Back</button></div>
                   <div style="clear: both;" ></div>
               </div>  
                
                <div style="padding:5px;" >
                    <ul id="catList">
                        <?php
                        $qdoccat = mysqli_query($db," 
                        SELECT 
                            `tbl_document`.`category`
                        FROM `tbl_document` 
                        WHERE 
                            `tbl_document`.`status` = 'A'
                            AND `tbl_document`.`admstatus` = 'A'
                            AND `tbl_document`.`officeid` = '$offid'
                        GROUP BY `tbl_document`.`category`
                        ");
                        while($rowdoccat = mysqli_fetch_array($qdoccat, MYSQLI_ASSOC)){?>
                            <li><a class="a_cat" offid='<?php print $offid; ?>' offname="<?php print $offname; ?>" catn="<?php print $rowdoccat['category'] ?>" href="#"><?php print $rowdoccat['category']; ?></a></li>
                        <?php    
                        }
                        ?>
                    </ul>    
                </div>

            </div> 

        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div>    
</body>
</html>


<!--
<div >
   <div style="border-bottom:1px solid;" ><strong>DIVISION</strong></div>
    <?php
    include '../connect.php';    
    extract($_POST);    
    ?>
    <div style="padding:5px;"><strong><?php print $offname; ?></strong></div>
    <div style="padding:5px;" >
        <ul id="catList">
        <?php
        $qdoccat = mysqli_query($db," 
        SELECT 
            `tbl_document`.`category`
        FROM `tbl_document` 
        WHERE 
            `tbl_document`.`status` = 'A'
            AND `tbl_document`.`admstatus` = 'A'
            AND `tbl_document`.`officeid` = '$offid'
        GROUP BY `tbl_document`.`category`
        ");
        while($rowdoccat = mysqli_fetch_array($qdoccat, MYSQLI_ASSOC)){?>
            <li><a class="a_cat" offid='<?php print $offid; ?>' catn="<?php print $rowdoccat['category'] ?>" href="#"><?php print $rowdoccat['category']; ?></a></li>
        <?php    
        }
        ?>
        </ul>    
    </div>
</div>
-->