<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>E-DCC | View Details   
<?php
include '../connect.php';
extract($_GET);
 

$queryDoc = mysqli_query($db," 
SELECT 
 `tbl_document`.`docid`,
 `tbl_document`.`doctypeid`,
 `tbl_document`.`officeid`,
 `tbl_document`.`suboffid`,
 `tbl_document`.`title`,
 `tbl_document`.`category`,
 `tbl_document`.`code`,
 `tbl_document`.`keywordss`,
 `tbl_document`.`author`,
 `tbl_document`.`userid`,
 `tbl_document`.`date`,
 (SELECT `tbl_document_filehisto`.`file_title` FROM `tbl_document_filehisto` WHERE `tbl_document_filehisto`.`docid` = `tbl_document`.`docid` AND `tbl_document_filehisto`.`status` = 'A' ORDER BY `filehistid` DESC LIMIT 1 ) AS `filetitle`,
 (SELECT `tbl_document_filehisto`.`filename` FROM `tbl_document_filehisto` WHERE `tbl_document_filehisto`.`docid` = `tbl_document`.`docid` AND `tbl_document_filehisto`.`status` = 'A' ORDER BY `filehistid` DESC LIMIT 1 ) AS `file_name`,
 `tbl_doctype`.`doctypename`,
 `tbl_document`.`status`,
 `tbl_document`.`admstatus`,
 `tbl_document`.`pstat`,
 `tbl_document`.`viewcount`,
 `tbl_office`.`officeName` ,
 `suboffdesc`

FROM `tbl_document` 
INNER JOIN `tbl_doctype` ON `tbl_document`.`doctypeid` = `tbl_doctype`.`doctypeid`
INNER JOIN `tbl_office` ON `tbl_document`.`officeid` = `tbl_office`.`officeID`
LEFT JOIN `tbl_sub_office` ON `tbl_document`.`suboffid` = `tbl_sub_office`.`suboffid`
WHERE `tbl_document`.`docid` = '$docid' ");
    
$resultDoc = mysqli_fetch_array($queryDoc, MYSQLI_ASSOC);

$viewcount = intval($resultDoc['viewcount']) + 1;

mysqli_query($db," 
    UPDATE 
        `tbl_document` 
    SET 
        `viewcount`  = '$viewcount'
    WHERE `docid`    = '$docid' ");
 
/*   
$activitymessage = "Viewed ".$resultDoc['code'];
$userid = $_SESSION['userid'];
$qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userid', NOW()) "); 
*/
$officeid = $resultDoc['officeid'];

$pstat = $resultDoc['pstat'];
if($resultDoc['status'] == 'A' && $resultDoc['admstatus'] == 'A'){
 
 $qnotifpstat = mysqli_query($db," SELECT `docid` FROM `tbl_notif` WHERE `docid` = '$docid' AND `pstat` = '$pstat' AND `userid` = '$userid' ");

    //pstat = T "TRENDING POLICIES"

    if($pstat != 'T'){
        if(mysqli_num_rows($qnotifpstat) == 0){
             mysqli_query($db, " 
                INSERT INTO 
                `tbl_notif` 
                    (
                    `docid`, 
                    `pstat`, 
                    `userid` 
                    ) 
                VALUES 
                    (
                    '$docid', 
                    '$pstat',
                    '$userid'
                    )
             ");    
        }
    }
}

?>    
</title>
<link rel="icon" href="../icons/mmmh.png">
    
<link rel="stylesheet"  href="../css/navigation_header.css" />    
<script type="text/javascript" src="../js/jquery-1.11.3.min.js"></script>
    
<script type="text/javascript"  src="../bootstrap/js/bootstrap.js"></script>
<link rel="stylesheet"  href="../bootstrap/css/bootstrap.css" />    
<link rel="stylesheet"  href="../css/pagination.css" />   
<link rel="stylesheet"  href="../css/lower_nav.css" />   
    
<script src="../PDFObject-master/pdfobject.js"></script>
<script type="text/javascript">
$(document).ready(function(){

PDFObject.embed("../files/<?php print $resultDoc['file_name']; ?>", "#viewpdfFile");
/*
var myFrame =$('.pdfobject-container');
myFrame.window.eval('document.addEventListener("contextmenu", function (e) {e.preventDefault();}, false)');

$('.pdfobject-container').bind("contextmenu", function(e) {
    e.preventDefault();
});*/


$('#btn_back').on("click", function(){ 

        var hidloc = $('#hidloc').val();
        window.open(decodeURIComponent(hidloc), '_self');

        var page      = $('#pge').val();
        var cat       = $('#cat').val();
        var searchval = $('#searchval').val();
        var lactive   = $('#lactive').val();
        var offid     = $('#offid').val();


});
    
$('#btn_edit').on("click", function(){

    var docid = $('#docid').val();    
    window.open('../edit/edit.php?docid='+docid+'&prevurl='+encodeURIComponent(window.location.href),'_self');
    
});

$('#btn_approve').on("click", function(){
    
    var docid = $('#docid').val();
    var page = $('#pge').val();
    var conapprove = confirm('Are you sure you want to approve this document?');
    
    if(conapprove == true){
        $.ajax({
            type: "GET",
            cache : false,
            url: 'approvedoc.php',
            data: { docid:docid },                    
            dataType:"html",
               beforeSend: function(){
                  //setting a timeout
                  $('.contentPanel').html('<div style="height:200px;" >Loading...</div>');  
                }                     
        }).done(function(response){
            alert('Document successfully approved');
            window.open('../admin/adminapproval.php','_self');
        });     
    }

});
    
$('#btn_del').on("click", function(){
    var docid = $('#docid').val();
    var conDelete = confirm('Are you sure you want to delete?');
    
    if(conDelete == true){
        $.ajax({
           url: '../edit/deleteStatus.php',
           dataType : "text",
           cache : false,          
           type: "POST",
           data: 'docid='+docid,   
        }).done(function(response){
             window.open('../admin/adminapproval.php','_self');
        });         
    }
    
});
    
    
});
function viewforms(foid){
    window.open('../edit/formview.php?formid='+foid,'_blank');
}     



</script>
        
</head>
<style>
   
.pdfobject-container { height: 1000px; width:100%; }
.pdfobject { border: 1px solid #ccc; } 
   
div#pdfwrap{

  
  top: 0;
  left: 0;
  bottom: 0;
  right: 0;

}

#tbl_docdetails td{
    padding: 3px;
}    
       
#formlink:hover{
    text-decoration:underline;
}
#revhistlink{
    text-decoration: none;
}    
</style>
    
<body style="margin:0; padding:0; font-family:Arial; font-size:12px; background:#F5F5F5; " >
    
    <div class="mainPanel" style="width:100%;" >
        <?php 
        include '../header3.php'; 
        ?>
        <div style="width:70%; margin:0 auto; " >
        <div class="contentPanel" style="margin-top:3px; padding:20px; border:1px solid #ccc; background:#fff; ">

            <div style="margin-bottom:5px;" >
                <input type="hidden" id="docid" value="<?php print $docid; ?>" />  
                <input type="hidden" id="pge" value="<?php print $pge; ?>" />
                <input type="hidden" id="cat" value="<?php if(isset($cat)){ print $cat; } ?>" />
                <input type="hidden" id="searchval" value="<?php if(isset($searchval)){ print $searchval; } ?>" />
                <input type="hidden" id="lactive" value="<?php if(isset($lactive)){ print $lactive; } ?>" />
                <input type="hidden" id="offid" value="<?php if(isset($offid)){ print $offid; } ?>" />
                <textarea style="display: none;" id="hidloc"><?php if(isset($loc)){ print $loc; } ?></textarea>
                
                <div style="float:left; color:#444; font-size:18px; " >Policy Details</div>

                <div style="float:right; color:#444; " >
                    <button id="btn_back"  class="btn btn-default btn-sm" ><span class="glyphicon glyphicon-menu-left" ></span>Back</button>&nbsp;&nbsp;
                    <?php
                    if($_SESSION['roleid'] == 1){?>
                    <button id="btn_edit" class="btn btn-primary btn-sm" ><span class="glyphicon glyphicon-pencil" ></span> Edit</button>
                    <?php
                    }?>
                </div>    
                <div style="clear:both;" ></div>

                <?php
                if($resultDoc['status'] == 'D'){?>
                    <br />
                    <div class="panel panel-danger">
                    <div class="panel-heading">This policy has been deleted/obliterated.</div>
                    </div>                    
                <?php
                }?>

                <?php
                $docode = $resultDoc['code'];
                $queryDocStat = mysqli_query($db, " SELECT `noOfRev`, `stat` FROM `tbl_doc_stat` WHERE `doccode` = '$docode' ORDER BY `docstatid` DESC LIMIT 1 ");
                $resultDocStat = mysqli_fetch_array($queryDocStat, MYSQLI_ASSOC);
                $noOfRev = $resultDocStat['noOfRev'];
                $docstat = $resultDocStat['stat'];
                ?>
            </div>
            <div style="border-top:1px solid #CCC; border-bottom:1px solid #CCC; padding:20px 0px; " >
                <table width="100%" id="tbl_docdetails" border="1" style=" border-collapse:collapse; border:1px solid #ccc; " cellpadding="0" cellspacing="0" >
                    <tr>
                        <td width="12%" valign="top" ><strong>Document Title</strong></td>
                        <td ><?php print $resultDoc['title']; ?></td>
                    </tr>
                    <tr>
                        <td  valign="top" ><strong>Document Category</strong></td>
                        <td ><?php print $resultDoc['category']; ?></td>
                    </tr>
                    <tr>
                        <td valign="top" ><strong>Document Type</strong></td>
                        <td><?php print $resultDoc['doctypename']; ?></td>
                    </tr>                    
                    <tr>
                        <td valign="top" ><strong>Document Code</strong></td>
                        <td ><?php print $resultDoc['code']; ?></td>
                    </tr>
                    <tr>
                        <td valign="top" ><strong>Keywords</strong></td>
                        <td ><?php print $resultDoc['keywordss']; ?></td>
                    </tr>
                    <tr>
                        <td  valign="top" ><strong>Author(s)</strong></td>
                        <td ><?php print $resultDoc['author']; ?></td>
                    </tr>
                    <tr>
                        <td  valign="top" ><strong>Originator</strong></td>
                        <td ><?php print $resultDoc['officeName']; ?></td>
                    </tr>                    
                    <?php
                    if($docstat == 'R'){?>
                    <tr>
                        <td  valign="top" ><strong>No. Of Revision</strong></td>
                        <td  ><?php print $noOfRev; ?></td>
                    </tr>                    
                    <?php
                    }?>
                    <tr>
                        <td valign="top" ><strong>Filename</strong></td>
                        <td>
                            <?php
                            $counter = 0;
                            $qfile = mysqli_query($db, " 
                                SELECT 
                                    `filehistid`,
                                    `file_title`,
                                    `filename`
                                     
                                FROM `tbl_document_filehisto`
                                WHERE 
                                    `docid` = '$docid' 
                                    AND `status` = 'A'
                                ORDER BY `filehistid` DESC LIMIT 1 ");
                            if(mysqli_num_rows($qfile) > 0){
                                $rfile = mysqli_fetch_array($qfile, MYSQLI_ASSOC);
                            ?>
                                <a style="color:blue; cursor:pointer;" href="../edit/fileview.php?filehistid=<?php print $rfile['filehistid']; ?>" target="_blank"  ><?php print $rfile['file_title']; ?></a>
                             
                            <?php  
                            }else{
                                print '<span style="color:red;" >No Uploaded File</span>';
                            }?>                            
                            
                        </td>
                    </tr> 
                    <tr>
                        <td valign="top" ><strong>Forms</strong></td>
                        <td>  
                            <?php
                            $counter = 0;
                            $queryforms = mysqli_query($db, " 
                                SELECT 
                                    `formid`,
                                    `path`, 
                                    `title` 
                                FROM `tbl_forms`
                                WHERE 
                                    `docid` = '$docid' 
                                    AND `status` = 'A'
                                ORDER BY `formid` ASC ");
                            if(mysqli_num_rows($queryforms) > 0){
                                while($rowrqforms = mysqli_fetch_array($queryforms, MYSQLI_ASSOC)){
                                $counter++;
                            ?>
                                    <a style="color:blue; cursor:pointer; " id="formlink"
                                        href="../edit/formview.php?formid=<?php print $rowrqforms['formid']; ?>" target="_blank" ><?php print $rowrqforms['title']; ?></a>
                             
                            <?php  
                                    if(mysqli_num_rows($queryforms) != $counter)
                                    print ',';
                                }
                            }else{
                                print '<span style="color:red;" >No Uploaded File</span>';
                            }
                            #$rqforms = mysqli_fetch_array($queryforms, MYSQLI_ASSOC);?>
                          
                        </td>
                    </tr>
                    <tr>
                        <td valign="top" ><strong>Revision History Log</strong></td>
                        <td>
                            <?php
                            $queryhistlog = mysqli_query($db, " 
                                SELECT 
                                    `histlogid`,
                                    `path`, 
                                    ` ` 
                                FROM `tbl_histlog` 
                                WHERE 
                                    `docid` = '$docid' 
                                    AND `status` = 'A'
                                ORDER BY `histlogid` DESC LIMIT 1 ");
                            $rqhlog = mysqli_fetch_array($queryhistlog, MYSQLI_ASSOC);
                            ?>
                            <a style="color:blue; cursor:pointer; " id="revhistlink"
                               href="../edit/histlogview.php?histlogid=<?php print $rqhlog['histlogid']; ?>" target="_blank" ><?php print $rqhlog['title']; ?></a>                      
                        </td>
                    </tr>


                    <?php
                    if($resultDoc['suboffid'] != null || $resultDoc['suboffid'] !=''){?>
                        
                        <tr>
                            <td valign="top" ><strong>Sub Office</strong></td>
                            <td><?php print $resultDoc['suboffdesc']; ?></td>
                        </tr>

                    <?php
                    }?>

                    
                    
                    <?php
                    if($resultDoc['doctypeid'] == '3'){
                    $queryofflist = mysqli_query($db," 
                        SELECT 
                            `tbl_office`.`officeName` 
                        FROM `tbl_docaudience` 
                        INNER JOIN `tbl_office` ON `tbl_docaudience`.`officeid`= `tbl_office`.`officeID`
                        WHERE `tbl_docaudience`.`docid` = '$docid' ORDER BY `tbl_office`.`officeName` ASC
                        ");        
                    ?>    
                    <tr>
                        <td valign="top" ><strong>Office Interface</strong></td>
                        <td>
                            <?php
                            while($rowqofflist = mysqli_fetch_array($queryofflist, MYSQLI_ASSOC)){
                                print $rowqofflist['officeName'].'<br />';
                            }
                            ?>
                        </td>
                    </tr>
                    
                    
                    <?php
                    }
                    if($_SESSION['roleid'] == '1'){
                        if($resultDoc['status'] == 'A' && $resultDoc['admstatus'] == 'P'){?>
                        <tr>
                            <td valign="top" >&nbsp;</td>
                            <td>
                                <button type="button" id="btn_approve" class="btn btn-success btn-sm" ><span class="glyphicon glyphicon-check" ></span> Approve</button>&nbsp;&nbsp;
                                <button type="button" id="btn_del" class="btn btn-danger btn-sm" ><span class="glyphicon glyphicon-trash" ></span> Delete</button>
                            </td>
                        </tr>                        
                    <?php
                        }
                    }
                    ?>
                    
                </table>
            </div>
            <div id="pdfwrap" style="margin-top:10px; " >
            	
                <div style="height:58px; background:#3d3d3d; z-index:1; position:relative; width:100%; " >&nbsp;</div>
                <?php
                if($resultDoc['file_name']!=''){
                    if($resultDoc['status'] == 'A'){?>
                        <div id="viewpdfFile" style="z-index:100; margin-top:-58px;" ></div>
                    <?php    
                    }else if($resultDoc['status'] == 'P'){
                        if($_SESSION['roleid'] == '1'){
                            print '<div id="viewpdfFile" style="z-index:100; margin-top:-58px;"></div>';
                        }else{
                            print '<div style="font-size:18px; color:red; " >Document not yet approved!</div>';
                        }
                    }
                }else{?>
                    <div style="font-size:18px; color:red; " >No Uploaded File</div>
                <?php
                }?>
                
            </div>            
            
        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div>   
      
</body>
</html>
