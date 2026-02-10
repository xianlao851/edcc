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
            

        
    });


    $("#search").on("keydown", function(e){
        if(e.keyCode == 13){
            e.preventDefault();
            var searchVal = $(this).val();
            var catval = $('#cat option:selected').attr("catn");
            //var loader = $(".view_office").html('<div style="padding:5px;" ><label style="color:#2c2c2c;" >Loading...</label></div>');
            
            window.open('../sr/index.php?lactive=own&searchval='+encodeURIComponent(searchVal)+'&loc='+encodeURIComponent(window.location.href),'_self');   

  
        }
    });   
    
    
    $(".a_mainoffice").on("click", function(){
        var suboffid = $(this).attr('offid');
        var offname = $(this).attr('offname'); 
        var suboffname = $(this).attr('offname'); 
        var offid = $(this).attr('offid');
       
        window.open('mainofficecategoryview.php?lactive=own&suboffid='+suboffid+'&suboffname='+suboffname+'&offid='+offid+'&offname='+offname,'_self');        
    });

    $(".a_subofflist").on("click", function(){
        var suboffid = $(this).attr('suboffid');
        var offname = $(this).attr('offname'); 
        var suboffname = $(this).attr('suboffname'); 
        var offid = $(this).attr('offid');
       
        window.open('subofficeview.php?lactive=own&suboffid='+suboffid+'&suboffname='+suboffname+'&offid='+offid+'&offname='+offname,'_self');
    
    });  


     $(document).on("change","#cat",function(){
         var catval = $('#cat option:selected').attr("catn");
         var searchVal = $('#search').val();
         var loader = $(".view_office").html('<div style="padding:5px;" ><label style="color:#2c2c2c;" >Loading...</label></div>');

           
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
            

     });       
	
});
function btn_details(id){

    window.open('../view/view.php?lactive=own&docid='+id+'&loc='+encodeURIComponent(window.location.href), '_self');
	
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
            <?php 
            $offid = $_SESSION['officeid'];
            #print $offid;
            $qoffice = mysqli_query($db,"
                    SELECT
                        `officeName`
                    FROM `tbl_office`
                    WHERE `officeID` = '$offid'
                ");            
            $roffice = mysqli_fetch_array($qoffice,MYSQLI_ASSOC);
            $offname = $roffice['officeName']; ?>

           <div style="border-bottom:1px solid; padding-bottom: 5px; margin-bottom: 5px;" >
               <div class="col-md-8" ><strong><?php print $offname; ?></strong></div>
               <div class="col-md-4" align="right" ></div>
               <div style="clear: both;" ></div>
           </div>

            <?php
            $qsuboff = mysqli_query($db,"
                    SELECT 
                        `tbl_sub_office`.`suboffid`, 
                        `tbl_sub_office`.`suboffdesc` 
                    FROM `tbl_sub_office` 
                    WHERE `tbl_sub_office`.`offid` = '$offid' 
                    ORDER BY `tbl_sub_office`.`suboffdesc`");
            if(mysqli_num_rows($qsuboff) != 0){?>    

                <div style="padding-left:20px;"> 
                    <a class="a_mainoffice" offname="<?php print $offname; ?>" offid="<?php print $offid; ?>" href="#"> <?php print $offname; ?></a><br /> 
                <?php
                while($rsuboff =  mysqli_fetch_array($qsuboff, MYSQLI_ASSOC) ){?>
                    
                    <a class="a_subofflist" offname="<?php  print $offname; ?>" suboffname="<?php print $rsuboff['suboffdesc']; ?>" suboffid="<?php print $rsuboff['suboffid']; ?>" offid="<?php print $offid; ?>" href="#">> <?php print $rsuboff['suboffdesc']; ?></a><br /> 
                    
                <?php 
                }?>
                </div> 

            <?php
            }else{
               include 'list_pagination.php';  
            }
            ?>    
        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div>    
</body>
</html>
