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

<!-- SELECTPICKER -->
<link rel="stylesheet" href="../bootstrap/dist/css/bootstrap-select.css">
<script src="../bootstrap/dist/js/bootstrap-select.js"></script>

<!--Spinner CSS-->
<link rel="stylesheet" href="../css/spinner.css">

<script type="text/javascript" >
$(document).ready(function(){
        
    var cyear = $('select#slct_year').val();

    $.ajax({
        type: "GET",
        url: 'dcrrf_np_count.php',
        cache:false,
        data: {cyear:cyear},
                beforeSend: function() {
                    $('div#modal_spinner').modal('show');
        },      
        dataType:"html",
        complete: function() {
          $("div#modal_spinner").modal('hide');
        },
        success: function(data){

             $('div#div_np_content').html(data)

        },  
        error: function(xhr, status, error) {
            alert(error);
        }       
        
    });


    $('select#slct_year').on('change', function(){
        var cyear   = $(this).val();
        //var doctype   = $('select#slct_ds_type').val();

        $('select#slct_ds_type').val('0');
        $('select#slct_dsvn').val('0');

        
        //if(cyear != '0'){
            $('div#div_dcrrf_grph').html('<img width="700" height="550" src="../graph/dcrrf_graph_cntnt.php?cyear='+cyear+'" />');

        //}else{
        //    $('div#div_dcrrf_grph').html('<img width="700" height="550" src="../graph/dcrrf_graph_cntnt_ay.php" />');
        //}

            $('div#div_np_content').html('');

            $.ajax({
                type: "GET",
                url: 'dcrrf_np_count.php',
                cache:false,
                data: {cyear:cyear},
                        beforeSend: function() {
                            $('div#modal_spinner').modal('show');
                },      
                dataType:"html",
                complete: function() {
                  $("div#modal_spinner").modal('hide');
                },
                success: function(data){

                     $('div#div_np_content').html(data)

                },  
                error: function(xhr, status, error) {
                    alert(error);
                }       
                
            });

        
       
        
    }); 
  

    $('select#slct_ds_type').on('change', function(){
        var doctype = $(this).val();
        var cyear   = $('select#slct_year').val();

        $('select#slct_dsvn').val('0');

        //if(cyear != '0'){
            $('div#div_dcrrf_grph').html('<img width="700" height="550" src="../graph/dcrrf_graph_cntnt.php?cyear='+cyear+'&doctype='+doctype+'" />');
        //}else{
        //    $('div#div_dcrrf_grph').html('<img width="700" height="550" src="../graph/dcrrf_graph_cntnt_ay.php?doctype='+doctype+'" />');
        //}

        $('div#div_np_content').html('');

            $.ajax({
                type: "GET",
                url: 'dcrrf_np_count.php',
                cache:false,
                data: {cyear:cyear, doctype:doctype},
                        beforeSend: function() {
                            $('div#modal_spinner').modal('show');
                },      
                dataType:"html",
                complete: function() {
                  $("div#modal_spinner").modal('hide');
                },
                success: function(data){

                     $('div#div_np_content').html(data)

                },  
                error: function(xhr, status, error) {
                    alert(error);
                }       
                
            });

    }); 


    $('select#slct_dsvn').on('change', function(){
        var dvsnid = $(this).val();
        var doctype = $('select#slct_ds_type').val();
        var cyear   = $('select#slct_year').val();

        //if(cyear != '0'){
            
        //}else{
        //    $('div#div_dcrrf_grph').html('<img width="700" height="550" src="../graph/dcrrf_graph_cntnt_ay.php?doctype='+doctype+'&dvsnid='+dvsnid+'" />');
        //}

        

        if(dvsnid != '0'){

            $.ajax({
                type: "GET",
                url: 'office_list.php',
                cache:false,
                data: {deptid:dvsnid},
                        beforeSend: function() {
                            $('div#modal_spinner').modal('show');
                },      
                dataType:"html",
                complete: function() {
                  $("div#modal_spinner").modal('hide');
                },
                success: function(data){

                    //alert(data);
                    $('div#dv_office').html('');
                    $('div#dv_office').html(data);
                    //$('select#slct_office').selectpicker('refresh');
                    $('div#div_np_content').html('');
                    $.ajax({
                        type: "GET",
                        url: 'dcrrf_np_count.php',
                        cache:false,
                        data: {cyear:cyear, doctype:doctype, dvsnid:dvsnid},
                                beforeSend: function() {
                                    $('div#modal_spinner').modal('show');
                        },      
                        dataType:"html",
                        complete: function() {
                          $("div#modal_spinner").modal('hide');
                        },
                        success: function(data){

                             $('div#div_np_content').html(data)

                        },  
                        error: function(xhr, status, error) {
                            alert(error);
                        }       
                        
                    });

                    $('div#div_dcrrf_grph').html('<img width="700" height="550" src="../graph/dcrrf_graph_cntnt.php?cyear='+cyear+'&doctype='+doctype+'&dvsnid='+dvsnid+'" />');

                    $('select#slct_office').on('change', function(){
                        $('div#div_np_content').html('');

                        var officeid = $(this).val();
                        $('div#div_dcrrf_grph').html('<img width="700" height="550" src="../graph/dcrrf_graph_cntnt.php?cyear='+cyear+'&doctype='+doctype+'&dvsnid='+dvsnid+'&officeid='+officeid+'" />');

                        $.ajax({
                            type: "GET",
                            url: 'dcrrf_np_count.php',
                            cache:false,
                            data: {cyear:cyear, doctype:doctype, dvsnid:dvsnid, officeid:officeid},
                                    beforeSend: function() {
                                        $('div#modal_spinner').modal('show');
                            },      
                            dataType:"html",
                            complete: function() {
                              $("div#modal_spinner").modal('hide');
                            },
                            success: function(data){

                                 $('div#div_np_content').html(data)

                            },  
                            error: function(xhr, status, error) {
                                alert(error);
                            }       
                            
                        });

         
                    });
                    
                },  
                error: function(xhr, status, error) {
                    alert(error);
                }       
                
            }); 

            
        }else{

            $('div#dv_office').html('');
            $('div#div_dcrrf_grph').html('<img width="700" height="550" src="../graph/dcrrf_graph_cntnt.php?cyear='+cyear+'&doctype='+doctype+'&dvsnid='+dvsnid+'" />');

            $('div#div_np_content').html('');
            $.ajax({
                type: "GET",
                url: 'dcrrf_np_count.php',
                cache:false,
                data: {cyear:cyear, doctype:doctype, dvsnid:dvsnid},
                        beforeSend: function() {
                            $('div#modal_spinner').modal('show');
                },      
                dataType:"html",
                complete: function() {
                  $("div#modal_spinner").modal('hide');
                },
                success: function(data){

                     $('div#div_np_content').html(data)

                },  
                error: function(xhr, status, error) {
                    alert(error);
                }       
                
            });

        }

    }); 

    // /$(document).on('change', 'select#slct_office', function(){ });

    //$('div#div_dcrrf_grph').append('<img width="500" height="350" src="adm_dcrrf_graph_pgn.php" />');

	
});

function isWhitespaceOrEmpty(text) {
   return !/[^\s]/.test(text);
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

        extract($_GET);
        $year = date('Y');
        ?>
        <div style="width:70%; margin:0 auto; " >
        <div class="dcrrf_graph_panel" style="margin-top:3px; padding:40px; border:1px solid #ccc; background:#fff; ">
            <div class="row" >
                <div class="col-md-2"><i class="fa fa-calendar-check-o" aria-hidden="true"></i> Year</div>
                <div class="col-md-10">
                    <select id="slct_year" style=" width: 100%; padding: 3px;" >
                        <?php
                        $qyear = mysqli_query($db," SELECT DISTINCT DATE_FORMAT(`userdate`,'%Y') as `datec` FROM `tbl_doc_stat` ORDER BY DATE_FORMAT(`userdate`,'%Y') DESC ");
                        while($ryear = mysqli_fetch_array($qyear, MYSQLI_ASSOC)){?>
                            <option value="<?php print $ryear['datec']; ?>" <?php (isset($cyear) && $ryear['datec'] == $cyear) ? print 'selected' : '';?> ><?php print $ryear['datec']; ?></option>
                        <?php
                        }?>
                    </select>
                </div>
                <div class="clearfix" ></div>
            </div>
            <div class="row" >
                <div class="col-md-2"><i class="fa fa-file-text" aria-hidden="true"></i> Type</div>
                <div class="col-md-10">
                    <select id="slct_ds_type" style=" width: 100%; padding: 3px;" >
                        <option value="0" >--All Type--</option>
                        <option value="N" <?php (isset($doctype) && $doctype == 'N') ? print 'selected' : ''; ?> >New</option>
                        <option value="R" <?php (isset($doctype) && $doctype == 'R') ? print 'selected' : ''; ?> >Revision</option>
                        <option value="D" <?php (isset($doctype) && $doctype == 'D') ? print 'selected' : ''; ?> >Deletion</option>
                        <option value="C" <?php (isset($doctype) && $doctype == 'C') ? print 'selected' : ''; ?> >Cancellation</option>
                    </select>
                </div>
                <div class="clearfix" ></div>
            </div>
            <div class="row" >
                <div class="col-md-2"><i class="fa fa-th-large" aria-hidden="true"></i> Division</div>
                <div class="col-md-10">
                    <select id="slct_dsvn" style=" width: 100%; padding: 3px;" >
                        <option value="0" >--All Division--</option>
                        <?php
                        $qdvsn = mysqli_query($db," SELECT `deptID`, `deptName` FROM `tbl_division` ORDER BY `deptName` ASC ");
                        while($rdvsn = mysqli_fetch_array($qdvsn, MYSQLI_ASSOC)){?>
                            <option value="<?php print $rdvsn['deptID']; ?>" <?php (isset($dvsnid) && $rdvsn['deptID'] == $dvsnid) ?print 'selected' : '';?> ><?php print $rdvsn['deptName']; ?></option>
                        <?php
                        }?>
                    </select>
                </div>
                <div class="clearfix" ></div>
            </div>

            <div class="row" id="dv_office" ></div>


            <div align="center" id="div_dcrrf_grph"  >

                <img width="700" height="550" src="../graph/dcrrf_graph_cntnt.php" />
                <!-- <img width="500" height="350" src="../phpgraphlib-master/examples/example1.php" /> -->

            </div>

            <div style="padding: 20px; margin: 0 auto; width: 90%; border:1px solid; " id="div_np_content" ></div>


        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div>    

    <?php include '../loadingspinner.php'; ?>
</body>
</html>
