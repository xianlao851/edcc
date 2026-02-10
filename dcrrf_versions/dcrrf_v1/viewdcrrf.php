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
    
});

function btnedit(docstatid){

    var loc = $('input#loc').val();
    
    if(isWhitespaceOrEmpty(loc))
    window.open('edit_dcrrf.php?docstatid='+docstatid+'&loc='+encodeURIComponent(window.location.href), '_self');
    else
    window.open('edit_dcrrf.php?docstatid='+docstatid+'&loc='+encodeURIComponent(loc), '_self');

}

function btnback(){
    
    var loc = $('#loc').val();

    if(isWhitespaceOrEmpty(loc)){
        window.open('index.php', '_self');
    }else{  
        window.open(decodeURIComponent(loc), '_self');
    }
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


    $qdocstat = mysqli_query($db," 

            SELECT 
                `tbl_doc_stat`.`stat`,
                `tbl_doc_stat`.`dcc_chair_return`,
                `tbl_document_filehisto`.`filehistid`
            FROM 
                `tbl_doc_stat`
            LEFT JOIN 
                `tbl_document_filehisto` ON tbl_document_filehisto.`docstatid` = `tbl_doc_stat`.`docstatid`
            WHERE
                `tbl_doc_stat`.`docstatid` = '$docstatid'

    ");

    $rdocstat = mysqli_fetch_array($qdocstat, MYSQLI_ASSOC); 
    $dcstat     = $rdocstat['stat'];
    $dccretdate = $rdocstat['dcc_chair_return'];
    $filehistid = $rdocstat['filehistid'];
    ?>
    
    <div class="mainPanel" style="width:100%;" >
        <?php include '../header3.php'; ?>
        <div style="width:70%; margin:0 auto; " >
        <div class="contentPanel" style="margin-top:3px; padding:10px; border:1px solid #ccc; background:#fff; ">
        <div style=" margin:0 auto; width: 60%; border:1px solid #D2D1D1; padding:5px; " >
            <input type="hidden" id="loc" value="<?php (isset($loc)) ? print $loc : ''; ?>" >
            <input type="hidden" id="docstatid" value="<?php print $docstatid; ?>" >
            <div align="right" >
                <button class="btn btn-default btn-xs" onclick="btnback()" ><span class="glyphicon glyphicon-chevron-left"  ></span> Back</button>
                <button class="btn btn-primary btn-xs" onclick="btnedit(<?php print $docstatid; ?>)" ><span class="glyphicon glyphicon-pencil" ></span> Edit</button>  
                
                <?php
                //print $dcstat;
                if($dcstat == 'C' || $dcstat == 'D'){?>
                    <a class="btn btn-success btn-xs" href="printDCRRFRORM.php?docstatid=<?php print $docstatid; ?>" target="_blank" ><span class="glyphicon glyphicon-print" ></span> Print</a> 
                <?php
                }else if($dcstat == 'N' || $dcstat == 'R'){
                    if(($dccretdate != null || $dccretdate != '' ) && ($filehistid != null || $filehistid != '')){?>
                    <a class="btn btn-success btn-xs" href="printDCRRFRORM.php?docstatid=<?php print $docstatid; ?>" target="_blank" ><span class="glyphicon glyphicon-print" ></span> Print</a>    
                <?php        
                    }
                }?> 

            </div>
            <div style="text-align: center;" >
                <iframe id="myIframe" align="center" src="printDCRRFRORM.php?docstatid=<?php print $docstatid; ?>" allowtransparency="true" onload="this.style.height=(this.contentDocument.body.scrollHeight+45) +'px';" scrolling="no" style="width:100%;border:none;" ></iframe>
            </div>
        </div>  
        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div>    
</body>
</html>
