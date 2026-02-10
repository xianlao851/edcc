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

function btn_details(id){
	window.open('../view/view.php?docid='+id+'&loc='+encodeURIComponent(window.location.href), '_self');
}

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
        include '../header3.php'; 
        include '../connect.php';
        extract($_GET); 
        ?>
        <div style="width:70%; margin:0 auto; " >
        <div class="contentPanel" style="margin-top:3px; padding:10px; border:1px solid #ccc; background:#fff; ">
            <?php
            if(isset($searchval)){
            ?>
            <div align="right" style="margin-bottom: 5px;"  >
                <a role="button" href="../doc_stat" class="btn btn-sm btn-default" ><span class="glyphicon glyphicon-chevron-left"></span> Back</a>
            </div>
            <table>
                  <thead>
                    <tr>
                      <th width="15%" >Originator</th>    
                      <th width="30%" >Title</th>
                      <th width="14%" >Category</th>
                      <th width="18%" >Code</th>
                      <th width="15%" >Document Type</th>
                      <th width="8%" >&nbsp;</th>    
                    </tr>
                  </thead>
                <tbody>
                <?php
                $queryList = mysqli_query($db,
                "   SELECT  `tbl_document`.`docid`, 
                            `tbl_document`.`doctypeid`,
                            `tbl_document`.`officeid`,
                            `tbl_document`.`title`,
                            `tbl_document`.`category`,
                            `tbl_document`.`code`, 
                            `tbl_office`.`officeName`,
                            `tbl_doctype`.`doctypename`
                    FROM `tbl_document`
                    INNER JOIN `tbl_office` ON `tbl_document`.`officeid` = `tbl_office`.`officeID`
                    INNER JOIN `tbl_doctype` ON `tbl_document`.`doctypeid` =  `tbl_doctype`.`doctypeid` 
                    WHERE `tbl_document`.`code` LIKE '%$searchval%'
                    ORDER BY `tbl_document`.`date` DESC
                "); 
                while($rowList = mysqli_fetch_array($queryList, MYSQLI_ASSOC)){         
                    $docid     = $rowList['docid']; 
                    $office    = $rowList['officeName']; 
                    $title     = $rowList['title']; 
                    $category  = $rowList['category']; 
                    $code      = $rowList['code'];     
                    $doctype   = $rowList['doctypename'];                       
                ?>    
                    <tr>
                        <td><?php print $office; ?></td>
                        <td><?php print $title; ?></td>
                        <td><?php print $category; ?></td>
                        <td><?php print $code; ?></td>
                        <td><?php print $doctype; ?></td>
                        <td style="padding:5px;" >
                        <a onclick="btn_details(<?php print $docid; ?>)" title="view full details" style="text-decoration:underline; color:#467050; cursor:pointer;" >view</a>
                        </td>                
                    </tr>
                <?php
                }

                if(mysqli_num_rows($queryList) == 0)
                    print '<tr><td colspan="6" style="color:red;" >No record found...</td></tr>'
                ?>
                </tbody>
            </table>
            <?php
            }else{ ?>
                <div align="right" style="margin-bottom: 5px;"  >
                    <a role="button" href="../doc_stat" class="btn btn-sm btn-default" ><span class="glyphicon glyphicon-chevron-left"></span> Back</a>
                </div>
                <table>
                      <thead>
                        <tr>
                          <th width="15%" >Originator</th>    
                          <th width="30%" >Title</th>
                          <th width="14%" >Category</th>
                          <th width="18%" >Code</th>
                          <th width="15%" >Document Type</th>
                          <th width="8%" >&nbsp;</th>    
                        </tr>
                      </thead>
                    <tbody>
                    <tr><td colspan="6" style="color:red;" >No record found...</td></tr>
                    </tbody>
                </table>
            <?php
            }
            ?>
        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div>    
</body>
</html>
