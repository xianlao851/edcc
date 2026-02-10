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
<link rel="stylesheet"  href="../css/lower_nav.css" />   
    
<script type="text/javascript" >
$(document).ready(function(){
    
    $(document).on("click",".pagination_list",function(){

        var page = $(this).attr("val");
        var searchVal = $('#search').val();
        var yearslct = $('#year').val();
        var dcc_stat = $('select.dcc_stat').val();
        var filter   = $('select#slc_filter').val();

        /*
        var url = '';
        
        if(parseInt(yearslct) <= 2016)
            url = 'list_pagination.php';
        else
            url = 'list_pagination_new.php';
        
        loader = $(".contentPanel").html('<div style="height:200px;" >Loading...</div>');

        
		$.ajax({
			type: "GET",
		 	cache : false,
			url: url,
			data: { page:page, year:yearslct},
            dataType:"html"
        }).done(function(response){
            clearTimeout(setTimeout(loader, 10000));
            $(".contentPanel").animate({ scrollTop: 0 }, 0);
            $('html, body').animate({ scrollTop: 0 }, 0);
            $(".contentPanel").html(response);//.fadeIn('slow');            
		});

        */

        if(isWhitespaceOrEmpty(searchVal)){
            window.open('index.php?page='+page+'&year='+yearslct+'&dcc_stat='+dcc_stat,'_self'); 
        }else{
            window.open('index.php?page='+page+'&year='+yearslct+'&filter='+filter+'&search=true&searchval='+encodeURIComponent(searchVal)+'&dcc_stat='+dcc_stat,'_self'); 
        }

        

	});
    
    $(document).on("keydown", "#search", function(e){
        if(e.keyCode == 13){
            e.preventDefault();
            if(isWhitespaceOrEmpty($(this).val())){
                window.open('index.php','_self');  
            }else{   

                var yearslct = $('#year').val();
                window.open('index.php?search=true&searchval='+encodeURIComponent($(this).val())+'&year='+yearslct,'_self');    
            }
            
        }/*else{

            var sval = $(this).val();    
            if(isWhitespaceOrEmpty($(this).val())){
            }else{
                
                var url = '';

                if(parseInt(yearslct) <= 2016)
                    url = 'list_pagination.php';
                else
                    url = 'list_pagination_new.php';  
                
                $.ajax({
                    type: "GET",
                    cache : false,
                    url: url,
                    data: { search:'true', searchval:sval },                    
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
        }*/
    });
    
    $('#btn_add').on("click", function(){
        window.open('doc_stat.php','_self');
    });
    
    $('#btn_print').on("click", function(){
        var yearslct = $('#year').val();
        window.open('printDocStat.php?year='+yearslct,'_blank');
    });

    
    
    $('#year').on("change", function(){
        var dcc_stat = $('select.dcc_stat').val();
        var filter   = $('select#slc_filter').val();
        var yearval = parseInt($('#year').val());
        //alert(yearval);

        window.open('index.php?dcc_stat='+dcc_stat+'&year='+yearval+'&filter='+filter,'_self');

        /*
        if(yearval != 0){
            if(yearval > 2016){
                $.ajax({
                    type: "GET",
                    cache : false,
                    url: 'list_pagination_new.php',
                    data:{year:yearval},
                    dataType:"html"
                }).done(function(response){
                    //alert(response);
                    $(".contentPanel").html(response);          
                });                
            }else{
                $.ajax({
                    type: "GET",
                    cache : false,
                    url: 'list_pagination.php',
                    dataType:"html"
                }).done(function(response){
                    
                    $(".contentPanel").html(response);          
                });                 
            }
        }*/
            
    });

    $('select#slc_filter').on("change", function(){

        var dcc_stat = $('select.dcc_stat').val();
        var filter   = $('select#slc_filter').val();
        var yearval = parseInt($('#year').val());

        window.open('index.php?dcc_stat='+dcc_stat+'&year='+yearval+'&filter='+filter,'_self');
        
    });


    $('select.dcc_stat').on("change", function(){

        var dcc_stat = $(this).val();
        var filter   = $('select#slc_filter').val();
        var yearval = parseInt($('#year').val());
        
        /*
        $.ajax({
            type: "GET",
            cache : false,
            url: 'list_pagination_new.php',
            data:{dcc_stat:dcc_stat, year:yearval},
            dataType:"html"
        }).done(function(response){
           
            $(".contentPanel").html(response);          
        });
        */
        window.open('index.php?dcc_stat='+dcc_stat+'&year='+yearval+'&filter='+filter,'_self'); 


    });

    /*
    $('select#dccchair_stat').on("change", function(){

        var dccchair_stat = $(this).val();
        var yearval = parseInt($('#year').val());
        
        $.ajax({
            type: "GET",
            cache : false,
            url: 'list_pagination_new.php',
            data:{dccchair_stat:dccchair_stat, year:yearval},
            dataType:"html"
        }).done(function(response){
            //alert(response);
            $(".contentPanel").html(response);          
        }); 

    });


    $('select#dccqmr_stat').on("change", function(){

        var dccqmr_stat = $(this).val();
        var yearval = parseInt($('#year').val());
        
        $.ajax({
            type: "GET",
            cache : false,
            url: 'list_pagination_new.php',
            data:{dccqmr_stat:dccqmr_stat, year:yearval},
            dataType:"html"
        }).done(function(response){
            //alert(response);
            $(".contentPanel").html(response);          
        }); 

    });*/    
    
    
	
});
function btn_details(id, year){

    var dcc_stat = $('select.dcc_stat').val();
    var filter  = $('select#slc_filter').val();
	var searhval = $('#search').val();

    if($('.current').attr("val")){
        var page = $('.current').attr("val");  
    }else{
        if($('.pagination_item').attr("val"))
        var page = $('.pagination_item').attr("val");
        else
        var page = 0;
    }
    
    window.open('../doc_stat/edit_doc_stat.php?docstatid='+id+'&page='+page+'&s_desc='+searhval+'&year='+year+'&dcc_stat='+dcc_stat+'&filter='+filter, '_self');
}
        
function isWhitespaceOrEmpty(text) {
   return !/[^\s]/.test(text);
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
 
.tbl tbody tr:hover td{
	background:#f8eab4;
}    
</style>
    
<body style="margin:0; padding:0; font-family:Arial; font-size:12px; background:#F5F5F5; " >
    <div class="mainPanel" style="width:100%;" >
        <?php 
        include '../header6.php';
        extract($_GET); ?>

        <div style="width:70%; margin:0 auto;" >

            <div  style="margin-top:5px; padding:10px; border:1px solid #ccc; background:#fff; " >
                <div class="col-md-6" align="left" >
                    Year:
                    <select id="year" style="padding: 3px;" >
                        <option value="<?php print date('Y'); ?>" >--Select Year--</option>
                        <?php
                        include "../connect.php"; 
                        $queryDocStat = mysqli_query($db," SELECT DISTINCT DATE_FORMAT(`userdate`,'%Y') as `datec` FROM `tbl_doc_stat` ORDER BY DATE_FORMAT(`userdate`,'%Y') DESC ");
                        while($rowDocStat = mysqli_fetch_array($queryDocStat, MYSQLI_ASSOC)){?>
                            <option value="<?php print $rowDocStat['datec']; ?>" 
                                    <?php 
                                    if(isset($year))                                                         
                                    $year == $rowDocStat['datec'] ? print 'selected':''; ?> ><?php print $rowDocStat['datec']; ?></option>
                        <?php
                        }?>
                    </select>

                    <select id="slc_filter" style="padding: 3px;" >
                        <option value="0" <?php if(isset($filter)){ ($filter == '0') ? print 'selected' : ''; }  ?> >All</option>
                        <option value="1" <?php if(isset($filter)){ ($filter == '1') ? print 'selected' : ''; }  ?> >Pending</option>
                        <option value="2" <?php if(isset($filter)){ ($filter == '2') ? print 'selected' : ''; }  ?> >With Document ID</option>
                    </select>


                    <?php
                    if(isset($_SESSION['dccroleid']) && $_SESSION['dcc_role_id'] != '1' ){?>

                            <select class="dcc_stat" style="padding: 3px;" >
                                <option value="U" <?php if(isset($dcc_stat)){ ($dcc_stat == 'U') ? print 'selected' : ''; }  ?> >Unsettled</option>
                                <option value="S" <?php if(isset($dcc_stat)){ ($dcc_stat == 'S') ? print 'selected' : ''; }  ?> >Settled</option>
                                <option value="A" <?php if(isset($dcc_stat)){ ($dcc_stat == 'A') ? print 'selected' : ''; }  ?> >All</option>
                            </select>     

                    <?php
                    }else{?>
                    
                            <select class="dcc_stat" style="display: none;" >
                                <option value="A" >All</option>
                            </select>

                    <?php
                    }?>

                </div>
                <div class="col-md-6" align="right" >
                    <img src="../icons/search-icon.png" height="25" width="25" style="border:1px solid #ccc; padding:3px; margin-bottom:1px;" />
                    <input type="text" id="search" value="<?php if(isset($searchval)){ print $searchval; } ?>" placeholder="Search Document Code" style="border:1px solid #ccc; width:300px; padding:3px; margin-left:-4px; " />   
                    <button class="btn btn-xs btn-success" id="btn_print" ><span class="glyphicon glyphicon-print" ></span> Print</button>              
                </div>
                <div style="clear: both;" ></div>
            </div>

            <div class="contentPanel" style="margin-top:5px; padding:10px; border:1px solid #ccc; background:#fff; ">    
            <?php 
            if(isset($year)){    
                if(intval($year) <= 2016)    
                    include 'list_pagination.php';
                else
                    include 'list_pagination_new.php'; 
            }else{
                include 'list_pagination_new.php';
            }
            ?>    
            </div>
            <?php include '../footer.php'; ?>    
        </div>      
    </div>    
</body>

</html>
