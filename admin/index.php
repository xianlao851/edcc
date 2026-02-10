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
<link rel="stylesheet"  href="../font-awesome/css/font-awesome.min.css" />     
    
<script type="text/javascript" >
$(document).ready(function(){
    
    $(document).on("click",".pagination_list",function(){
        var page = $(this).attr("val");
        var searchVal = $('#search').val();
        var loader = $(".view_office").html('<div style="padding:5px;" ><label style="color:#2c2c2c;" >Loading...</label></div>');
        
        if(isWhitespaceOrEmpty(searchVal)){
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

        
	});
    
    
    $("#search").on("keydown", function(e){
        if(e.keyCode == 13){
            e.preventDefault();
    
            if(isWhitespaceOrEmpty($(this).val())){
              
            }else{   
                //window.open('index.php?search=true&selectOpt='+selectOpt+'&searchval='+encodeURIComponent($(this).val()),'_self');
                //alert('asd');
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
                });                
            }
            
        }
    });    

    
    $('span#tplink').on("click", function(){

        window.open('../trendpolicy','_self');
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
    
<style>
    #alink-approval{
        cursor: pointer;
    }    
    #alink-approval:hover{
        color:brown;
    }       
</style>    
</head>

    
<body style="margin:0; padding:0; font-family:Arial; font-size:12px; background:#F5F5F5; " >
    <div class="mainPanel" style="width:100%;" >
        <?php 
        include '../header2.php'; 
        include '../connect.php';
        $querypendingdocs = mysqli_query($db," SELECT COUNT(`docid`) as `totalnum` FROM `tbl_document` WHERE `status` = 'A' AND `admstatus` = 'P' ");
        $result = mysqli_fetch_array($querypendingdocs, MYSQLI_ASSOC);
        $numrows = $result['totalnum'];
        
        ?>
        <div style="width:70%; margin:0 auto; " >
        <div class="contentPanel" style="margin-top:3px; padding:10px; border:1px solid #ccc; background:#fff; ">
            <div  class="row">
              
               <div class="col-md-12" ><span style="font-size: 16px; font-weight: bold; ">DASHBOARD</span></div>
                <div style="clear: both;" ></div>
                <hr />
                <?php
                if(isset($_SESSION['dccroleid']) && $_SESSION['dcc_role_id'] != '1'){
                    if($_SESSION['dccroleid'] == '2'){

                        $dccmemid = $_SESSION['dccmemid'];

                        $qdcrrf_ntfy = mysqli_query($db," 
                                SELECT
                                    COUNT(`docstatid`) AS `count_ntfy` 
                                FROM 
                                    `tbl_doc_stat` 
                                WHERE 
                                    `dccmemid` = '$dccmemid'
                                    AND `dcc_mem_date_give` IS NOT NULL 
                                    AND `dcc_mem_date_return` IS NULL 
                                    AND `tbl_doc_stat`.`status` = 'A' ");
                        if(mysqli_num_rows($qdcrrf_ntfy) > 0){
                            $rdcrrf_ntfy = mysqli_fetch_array($qdcrrf_ntfy, MYSQLI_ASSOC);
                            ?>
                        <div class="col-md-12"  >
                        <div class="panel panel-warning">
                        <div class="panel-heading"><a id="alink-approval" href="../doc_stat/?dcc_stat=U" target="_self" >You have <strong><?php print $rdcrrf_ntfy['count_ntfy']; ?></strong> Unsettled DCRRF!</a></div>
                        </div>
                    </div>
                    <?php
                        }
                    }else if($_SESSION['dccroleid'] == '3'){

                        $dccmemid = $_SESSION['dccmemid'];

                        $qdcrrf_ntfy = mysqli_query($db," 
                                SELECT 
                                    COUNT(`docstatid`) AS `count_ntfy` 
                                FROM 
                                    `tbl_doc_stat` 
                                WHERE 
                                    `dcc_chair_id` = '$dccmemid'
                                    AND `dcc_chair_give` IS NOT NULL 
                                    AND `dcc_chair_return` IS NULL 
                                    AND `tbl_doc_stat`.`status` = 'A' ");
                        if(mysqli_num_rows($qdcrrf_ntfy) > 0){
                            $rdcrrf_ntfy = mysqli_fetch_array($qdcrrf_ntfy, MYSQLI_ASSOC);
                            ?>
                        <div class="col-md-12"  >
                        <div class="panel panel-warning">
                        <div class="panel-heading"><a id="alink-approval" href="../doc_stat/?dcc_stat=U" target="_self" >You have <strong><?php print $rdcrrf_ntfy['count_ntfy']; ?></strong> Unsettled DCRRF!</a></div>
                        </div>
                    </div>
                    <?php
                        }
                    }else if($_SESSION['dccroleid'] == '4'){

                        $dccmemid = $_SESSION['dccmemid'];

                        $qdcrrf_ntfy = mysqli_query($db," 
                                SELECT
                                    COUNT(`docstatid`) AS `count_ntfy` 
                                FROM 
                                    `tbl_doc_stat` 
                                WHERE 
                                    `dcc_qmr_id` = '$dccmemid'
                                    AND `qmr_date_give` IS NOT NULL 
                                    AND `qmr_date_return` IS NULL 
                                    AND `tbl_doc_stat`.`status` = 'A' ");
                        if(mysqli_num_rows($qdcrrf_ntfy) > 0){
                            $rdcrrf_ntfy = mysqli_fetch_array($qdcrrf_ntfy, MYSQLI_ASSOC);
                            ?>
                        <div class="col-md-12"  >
                        <div class="panel panel-warning">
                        <div class="panel-heading"><a id="alink-approval" href="../doc_stat/?dcc_stat=U" target="_self" >You have <strong><?php print $rdcrrf_ntfy['count_ntfy']; ?></strong> Unsettled DCRRF!</a></div>
                        </div>
                    </div>
                    <?php
                        }
                    }
                }?>

                <div class="col-md-12"  >
                    <div class="panel panel-default">
                    <div class="panel-heading"><a id="alink-approval" href="adm_dcrrf_graph.php" ><i class="fa fa-area-chart" aria-hidden="true"></i> Document Policies Graph</div>
                    </div>
                </div>

                <?php
                if(intval($numrows) != 0){?>
                    <div class="col-md-12"  >
                        <div class="panel panel-info">
                        <div class="panel-heading"><a id="alink-approval" href="adminapproval.php" >You have <strong><?php print $numrows; ?></strong> pending document/s that needs approval!</a></div>
                        </div>
                    </div>
                <?php
                }?>
                
                <div class="col-md-4" >
                    <div class="panel panel-success">
                    <div class="panel-heading"><strong><a id="alink-approval" href="../overall/?lactive=ovr" >Overall</a></strong></div>
                    </div>
                </div>

                <div class="col-md-4" >
                    <div class="panel panel-success">
                    <div class="panel-heading"><strong><a id="alink-approval" href="../dep/?lactive=dep" >Division Policies</a></strong></div>
                    </div>
                </div>


                <div class="col-md-4" >
                    <div class="panel panel-warning">
                    <div class="panel-heading"><strong><span id="tplink" style="cursor: pointer;" >Trending Policies</span></strong></div>
                    </div>
                </div> 

                <div style="clear: both;"></div>

                <div class="col-md-4" >
                    <div class="panel panel-success">
                    <div class="panel-heading"><strong> <a id="alink-approval" href="../gpp/?lactive=gpp" >GPP</a></strong></div>
                    </div>
                </div>

                <div class="col-md-4" >
                    <div class="panel panel-success">
                    <div class="panel-heading"><strong> <span class="glyphicon glyphicon-arrow-up"></span> <a id="alink-approval" href="../dl/" >Upload Downlodable Forms</a></strong></div>
                    </div>                    
                </div>

                <?php
                if($_SESSION['roleid'] == '1' && $_SESSION['dcc_role_id'] == '1'){?>

                    <div class="col-md-4" >
                        <div class="panel panel-warning">
                        <div class="panel-heading"><strong><a href="../ds_summary/" >Document Summary Status</a></strong></div>
                        </div>                    
                    </div>                    

                <?php
                }else{?>

                    <div class="col-md-4" ></div>
                  
                <?php
                }?>

                <div style="clear: both;"></div>

                <div class="col-md-4" >
                    <div class="panel panel-success">
                    <div class="panel-heading"><strong><a id="alink-approval" href="../interface/?lactive=inf" >Interface</a></strong></div>
                    </div>
                </div>

                <div class="col-md-4" >
                    <div class="panel panel-success">
                    <div class="panel-heading"><strong><a id="alink-approval" href="../rmp_view/" >Risk Management Plan</a></strong></div>
                    </div>                    
                </div>
                
                <!--
                <div class="col-md-4" ></div>
                --> 
                
                <div class="col-md-4" >
                    <div class="panel panel-primary">
                    <div class="panel-heading"><strong><a href="https://drive.google.com/drive/folders/1d3uzxw8rRMS8MNy4AflM7Nkk11CVHX3X?fbclid=IwAR2eUf8qOE1J-Gn0t63z4k5IQUTIajBdLbNNRmzuudsMjXjK4uPGV5e2h6s" style="color:#fff;" target="_blank" >DOH HFDB Manuals</a></strong></div>
                    </div>                    
                </div>
                  
                <div style="clear: both;"></div>

                <div class="col-md-4" >
                    <div class="panel panel-success">
                    <div class="panel-heading"><strong><a id="alink-approval" href="../own/ownmenu.php?lactive=own" >Own</a></strong></div>
                    </div>
                </div>

                <div class="col-md-4" ></div>

                <div class="col-md-4" >
                    <div class="panel panel-success"  >
                    <div class="panel-heading"><span class="glyphicon glyphicon-list-alt" ></span> <strong><a href="../mast/" style="color:green;" target="_self" >Hospital Masterlist</a></strong></div>
                    </div>                      
                </div>
                  
                <div style="clear: both;"></div>


            </div>

        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div>    
</body>
</html>
