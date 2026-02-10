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
    
    

    $('[data-toggle="tooltip"]').tooltip();

    var divpanelpol = $('div#divpanelpol');
    var clickpol = divpanelpol.find('li.pollist');
    clickpol.off();
    clickpol.on('click', function(){
        var docid = $(this).attr('poldocid');
        //alert(docid);
        window.open('../view/view.php?docid='+docid+'&loc='+encodeURIComponent(window.location.href),'_self');
    });  
    

    $('#btn_back').on("click", function(){ 

            var hidloc = $('#hidloc').val();
            window.open(decodeURIComponent(hidloc), '_self');

    });

    var divContentPanel = $('div.contentPanel');
    var btnBack = divContentPanel.find('button.btnback');
    btnBack.off();
    btnBack.on('click', function(){

        var loc = decodeURIComponent($('input#hidloc').val());
        window.open(loc,'_self');
    });


});

function isWhitespaceOrEmpty(text) {
   return !/[^\s]/.test(text);
}
   
</script>  

<style>
ul.list-group li:hover{
    background:#f8eab4;
    cursor:pointer;
}    
</style>  
</head>

    
<body style="margin:0; padding:0; font-family:Arial; font-size:12px; background:#F5F5F5; " >
    <div class="mainPanel" style="width:100%;" >
        <?php 
        include '../header2.php'; 
        include '../connect.php';
        $officeid = $_SESSION['officeid'];
        extract($_GET);
        ?>
        <div style="width:70%; margin:0 auto; " >
        <div class="contentPanel" style="margin-top:3px; padding:10px; border:1px solid #ccc; background:#fff; ">
        <input type="hidden" id="hidloc" value="<?php if(isset($loc)){ print $loc; } ?>" />      

        <div class="row" >
            <div class="col-md-12" >
                <button class="btn btn-sm btn-default btnback" ><span class="glyphicon glyphicon-menu-left" ></span> Back</button> <br /><br />
                <?php
                if($ps == 'n'){?>
                <div class="panel panel-success">
                  <div class="panel-heading">New Policies</div>
                  <div class="panel-body" id="divpanelpol">
                    <ul class="list-group">
                    <?php
                    $qpolicynewattach = '';
                    $qpolicynewattach .= "

                        SELECT
                            `tbl_document`.`docid`,
                            `tbl_document`.`title`,
                            `tbl_document`.`code`,
                            `tbl_document`.`doctypeid`,
                            `tbl_document`.`date`
                        FROM `tbl_document`
                        WHERE
                            `tbl_document`.`doctypeid` = '1'
                            AND `tbl_document`.`status` = 'A'
                            AND `tbl_document`.`admstatus` = 'A'
                            AND `tbl_document`.`pstat` = 'N'

                        UNION

                        SELECT
                            `tbl_document`.`docid`,
                            `tbl_document`.`title`,
                            `tbl_document`.`code`,
                            `tbl_document`.`doctypeid`,
                            `tbl_document`.`date`
                        FROM `tbl_document`
                        WHERE
                            `tbl_document`.`doctypeid` = '2'
                            AND `tbl_document`.`status` = 'A'
                            AND `tbl_document`.`admstatus` = 'A'
                            AND `tbl_document`.`pstat` = 'N'    

                        UNION

                        SELECT
                            `tbl_document`.`docid`,
                            `tbl_document`.`title`,
                            `tbl_document`.`code`,
                            `tbl_document`.`doctypeid`,
                            `tbl_document`.`date`
                        FROM `tbl_document`
                        LEFT JOIN `tbl_docaudience` 
                            ON  `tbl_document`.`docid` =  `tbl_docaudience`.`docid` 
                        WHERE
                            `tbl_document`.`doctypeid` = '3'
                            AND `tbl_document`.`status` = 'A'
                            AND `tbl_document`.`admstatus` = 'A'
                            AND `tbl_document`.`pstat` = 'N'
                            AND (`tbl_document`.`officeid` = '$officeid' 
                            OR `tbl_docaudience`.`officeid` = '$officeid')                  

                        UNION

                        SELECT
                            `tbl_document`.`docid`,
                            `tbl_document`.`title`,
                            `tbl_document`.`code`,
                            `tbl_document`.`doctypeid`,
                            `tbl_document`.`date`
                        FROM `tbl_document`
                        WHERE
                            `tbl_document`.`doctypeid` = '4'
                            AND `tbl_document`.`status` = 'A'
                            AND `tbl_document`.`admstatus` = 'A'
                            AND `tbl_document`.`pstat` = 'N'
                            AND `tbl_document`.`officeid` = '$officeid' 
                        
                        ORDER BY 5 DESC
                        ";
                    $qpolicynew = mysqli_query($db , $qpolicynewattach); 

                    if(mysqli_num_rows($qpolicynew) != 0){
                        
                            while( $rpolnew = mysqli_fetch_array($qpolicynew, MYSQLI_ASSOC)){?>
                                <li class="list-group-item pollist" poldocid="<?php print $rpolnew['docid']; ?>" ><a href="#" data-toggle="tooltip" data-placement="top" title="<?php print $rpolnew['title']; ?>" ><?php print $rpolnew['code']; ?></a></li>

                            <?php
                            }?>
                        
                    <?php
                    }else{
                        print '<span>No data found.</span>';
                    }
                    ?>
                    </ul>
                  </div>
                </div> 
                <?php
                }

                if($ps=='u'){?> 
                    <div class="panel panel-info">
                      <div class="panel-heading">New Policies</div>
                      <div class="panel-body" id="divpanelpol">
                        <ul class="list-group">
                        <?php
                        $qpolicyupdattach = '';
                        $qpolicyupdattach .= "

                            SELECT
                                `tbl_document`.`docid`,
                                `tbl_document`.`title`,
                                `tbl_document`.`code`,
                                `tbl_document`.`doctypeid`,
                                `tbl_document`.`date`
                            FROM `tbl_document`
                            WHERE
                                `tbl_document`.`doctypeid` = '1'
                                AND `tbl_document`.`status` = 'A'
                                AND `tbl_document`.`admstatus` = 'A'
                                AND `tbl_document`.`pstat` = 'U'

                            UNION

                            SELECT
                                `tbl_document`.`docid`,
                                `tbl_document`.`title`,
                                `tbl_document`.`code`,
                                `tbl_document`.`doctypeid`,
                                `tbl_document`.`date`
                            FROM `tbl_document`
                            WHERE
                                `tbl_document`.`doctypeid` = '2'
                                AND `tbl_document`.`status` = 'A'
                                AND `tbl_document`.`admstatus` = 'A'
                                AND `tbl_document`.`pstat` = 'U'    

                            UNION

                            SELECT
                                `tbl_document`.`docid`,
                                `tbl_document`.`title`,
                                `tbl_document`.`code`,
                                `tbl_document`.`doctypeid`,
                                `tbl_document`.`date`
                            FROM `tbl_document`
                            LEFT JOIN `tbl_docaudience` 
                                ON  `tbl_document`.`docid` =  `tbl_docaudience`.`docid` 
                            WHERE
                                `tbl_document`.`doctypeid` = '3'
                                AND `tbl_document`.`status` = 'A'
                                AND `tbl_document`.`admstatus` = 'A'
                                AND `tbl_document`.`pstat` = 'U'
                                AND (`tbl_document`.`officeid` = '$officeid' 
                                OR `tbl_docaudience`.`officeid` = '$officeid')                  

                            UNION

                            SELECT
                                `tbl_document`.`docid`,
                                `tbl_document`.`title`,
                                `tbl_document`.`code`,
                                `tbl_document`.`doctypeid`,
                                `tbl_document`.`date`
                            FROM `tbl_document`
                            WHERE
                                `tbl_document`.`doctypeid` = '4'
                                AND `tbl_document`.`status` = 'A'
                                AND `tbl_document`.`admstatus` = 'A'
                                AND `tbl_document`.`pstat` = 'U'
                                AND `tbl_document`.`officeid` = '$officeid' 
                            
                            ORDER BY 5 DESC
                            ";
                        $qpolicyupd = mysqli_query($db , $qpolicyupdattach); 

                        if(mysqli_num_rows($qpolicyupd) != 0){

                            
                                while( $rpolupd = mysqli_fetch_array($qpolicyupd, MYSQLI_ASSOC)){?>
                                    <li class="list-group-item pollist" poldocid="<?php print $rpolupd['docid']; ?>" ><a href="#" data-toggle="tooltip" data-placement="top" title="<?php print $rpolupd['title']; ?>" ><?php print $rpolupd['code']; ?></a></li>

                                <?php
                                }?>
                            
                        <?php
                        }else{
                            print '<span>No data found.</span>';
                        }
                        ?>
                        </ul>
                      </div>
                    </div> 
                <?php
                }?>



                <button class="btn btn-sm btn-default btnback" ><span class="glyphicon glyphicon-menu-left" ></span> Back</button>    
            </div>
            

        </div>





        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div>    
</body>
</html>
