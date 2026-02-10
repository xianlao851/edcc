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

    $('button#btn_back').on('click', function(){
        
        var loc = decodeURIComponent($('#loc').val());
        window.open(loc,'_self');
    });
    
    
});

function btn_details(id){

    window.open('../view/view.php?docid='+id+'&loc='+encodeURIComponent(window.location.href), '_self');
    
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
            <textarea style="display: none;" id="loc" ><?php isset($loc) ? print $loc : ''; ?></textarea>
            <div style="border-bottom:1px solid; padding-bottom: 5px; margin-bottom: 5px;" >
               <div class="col-md-8" ><h4>Search Result</h4></div>
               <div class="col-md-4" align="right" ><button class='btn btn-sm btn-default' id="btn_back" ><span class='glyphicon glyphicon-menu-left' ></span>Back</button></div>
               <div style="clear: both;" ></div>
            </div>  
                
                <table>
                  <thead>
                    <tr>
                      <th width="15%" >Originator</th>
                      <th width="32%" >Title</th>
                      <th width="13%" >Category</th>
                      <th width="20%" >Code</th>
                      <th width="12%" >Document Type</th>
                      <th width="8%" >&nbsp;</th>    
                    </tr>
                  </thead>
                <tbody>
                <?php
                if(isset($searchval)){
                    //$searchval = utf8_decode(rawurldecode($searchval));
                    $escsearchval = mysqli_real_escape_string($db,$searchval);
                    //print $escsearchval;

                    
                    if(isset($lactive)){

                        if($lactive == 'ovr'){
                            $queryList = mysqli_query($db,
                            "   SELECT  `tbl_document`.`docid`, 
                                        `tbl_document`.`doctypeid`,
                                        `tbl_document`.`officeid`,
                                        `tbl_document`.`title`,
                                        `tbl_document`.`category`,
                                        `tbl_document`.`code`, 
                                        `tbl_document`.`keywordss`,
                                        `tbl_document`.`author`,
                                        `tbl_office`.`officeName`,
                                        `tbl_doctype`.`doctypename`
                                FROM `tbl_document`
                                INNER JOIN `tbl_office` ON `tbl_document`.`officeid` = `tbl_office`.`officeID`
                                INNER JOIN `tbl_doctype` ON `tbl_document`.`doctypeid` =  `tbl_doctype`.`doctypeid` 
                                
                                WHERE 
                                    (
                                   `tbl_document`.`status` = 'A' 
                                   AND `tbl_document`.`admstatus` = 'A'
                                   AND `tbl_document`.`doctypeid` = '1'
                                   )
                                       
                                       AND
                                       
                                       (`tbl_document`.`title` LIKE '%$searchval%'
                                        OR `tbl_document`.`code` LIKE '%$searchval%'
                                        OR `tbl_document`.`keywordss` LIKE '%$searchval%'
                                        OR `tbl_document`.`author` LIKE '%$searchval%'
                                        OR `tbl_office`.`officeName` LIKE '%$searchval%'
                                        )                   
                                       
                                ORDER BY `tbl_document`.`code` ASC  
                            ");
                        }

                        if($lactive == 'gpp'){
                            $queryList = mysqli_query($db,
                            "   SELECT  `tbl_document`.`docid`, 
                                        `tbl_document`.`doctypeid`,
                                        `tbl_document`.`officeid`,
                                        `tbl_document`.`title`,
                                        `tbl_document`.`category`,
                                        `tbl_document`.`code`, 
                                        `tbl_document`.`keywordss`,
                                        `tbl_document`.`author`,
                                        `tbl_office`.`officeName`,
                                        `tbl_doctype`.`doctypename`
                                FROM `tbl_document`
                                INNER JOIN `tbl_office` ON `tbl_document`.`officeid` = `tbl_office`.`officeID`
                                INNER JOIN `tbl_doctype` ON `tbl_document`.`doctypeid` =  `tbl_doctype`.`doctypeid` 
                                
                                WHERE 
                                    (
                                   `tbl_document`.`status` = 'A' 
                                   AND `tbl_document`.`admstatus` = 'A'
                                   AND `tbl_document`.`doctypeid` = '2'
                                   )
                                       
                                       AND
                                       
                                       (`tbl_document`.`title` LIKE '%$searchval%'
                                        OR `tbl_document`.`code` LIKE '%$searchval%'
                                        OR `tbl_document`.`keywordss` LIKE '%$searchval%'
                                        OR `tbl_document`.`author` LIKE '%$searchval%'
                                        OR `tbl_office`.`officeName` LIKE '%$searchval%'
                                        )                   
                                       
                                ORDER BY `tbl_document`.`code` ASC   
                            ");
                        }  

                        if($lactive == 'inf'){
                            $officeid = $_SESSION['officeid'];

                            $queryList = mysqli_query($db,
                            "   SELECT  `tbl_document`.`docid`, 
                                        `tbl_document`.`doctypeid`,
                                        `tbl_document`.`officeid`,
                                        `tbl_document`.`title`,
                                        `tbl_document`.`category`,
                                        `tbl_document`.`code`, 
                                        `tbl_document`.`keywordss`,
                                        `tbl_document`.`author`,
                                        `tbl_office`.`officeName`,
                                        `tbl_doctype`.`doctypename`
                                FROM `tbl_document`
                                INNER JOIN `tbl_office` ON `tbl_document`.`officeid` = `tbl_office`.`officeID`
                                INNER JOIN `tbl_doctype` ON `tbl_document`.`doctypeid` =  `tbl_doctype`.`doctypeid` 
                                LEFT JOIN `tbl_docaudience` ON  `tbl_document`.`docid` =  `tbl_docaudience`.`docid`
                                WHERE 
                                       (
                                       `tbl_document`.`status` IN ('A', 'P')
                                       AND `tbl_docaudience`.`officeid` = '$officeid'
                                       )
                                       
                                       AND
                                       
                                       (`tbl_document`.`title` LIKE '%$searchval%'
                                        OR `tbl_document`.`category` LIKE '%$searchval%'
                                        OR `tbl_document`.`code` LIKE '%$searchval%'
                                        OR `tbl_document`.`keywordss` LIKE '%$searchval%'
                                        OR `tbl_document`.`author` LIKE '%$searchval%'
                                        OR `tbl_office`.`officeName` LIKE '%$searchval%'
                                        )                   
                                       
                                ORDER BY `tbl_document`.`code` ASC                   
                                       
                            ");
                        } 



                        if($lactive == 'own'){
                            $officeid = $_SESSION['officeid'];

                            $queryList = mysqli_query($db,
                            "   SELECT  `tbl_document`.`docid`, 
                                        `tbl_document`.`doctypeid`,
                                        `tbl_document`.`officeid`,
                                        `tbl_document`.`title`,
                                        `tbl_document`.`category`,
                                        `tbl_document`.`code`, 
                                        `tbl_document`.`keywordss`,
                                        `tbl_document`.`author`,
                                        `tbl_office`.`officeName`,
                                        `tbl_doctype`.`doctypename`
                                FROM `tbl_document`
                                INNER JOIN `tbl_office` ON `tbl_document`.`officeid` = `tbl_office`.`officeID`
                                INNER JOIN `tbl_doctype` ON `tbl_document`.`doctypeid` =  `tbl_doctype`.`doctypeid` 
                                
                                WHERE 
                                       (
                                       `tbl_document`.`status` IN ('A','P')
                                       AND `tbl_document`.`officeid` = '$officeid'
                                       )
                                       
                                       AND
                                       
                                       (`tbl_document`.`title` LIKE '%$searchval%'
                                        OR `tbl_document`.`category` LIKE '%$searchval%'
                                        OR `tbl_document`.`code` LIKE '%$searchval%'
                                        OR `tbl_document`.`keywordss` LIKE '%$searchval%'
                                        OR `tbl_document`.`author` LIKE '%$searchval%'
                                        OR `tbl_office`.`officeName` LIKE '%$searchval%'
                                        )    
                                                                                   
                                       
                                ORDER BY `tbl_document`.`code` ASC  
                            ");
                        }  


                        if($lactive == 'div'){
                 
                            $sdivid = $_SESSION['deptid'];

                            $queryList = mysqli_query($db,
                            "   SELECT  `tbl_document`.`docid`, 
                                        `tbl_document`.`doctypeid`,
                                        `tbl_document`.`officeid`,
                                        `tbl_document`.`title`,
                                        `tbl_document`.`category`,
                                        `tbl_document`.`code`, 
                                        `tbl_document`.`keywordss`,
                                        `tbl_document`.`author`,
                                        `tbl_office`.`officeName`,
                                        `tbl_doctype`.`doctypename`
                                FROM `tbl_document`
                                INNER JOIN `tbl_office` ON `tbl_document`.`officeid` = `tbl_office`.`officeID`
                                INNER JOIN `tbl_division` ON `tbl_office`.`deptID` = `tbl_division`.`deptID`
                                INNER JOIN `tbl_doctype` ON `tbl_document`.`doctypeid` =  `tbl_doctype`.`doctypeid` 
                                
                                WHERE 
                                       (
                                        `tbl_document`.`status` = 'A' 
                                       AND `tbl_document`.`admstatus` = 'A'
                                       AND `tbl_division`.`deptID` = '$sdivid'
                                       )
                                       
                                       AND
                                       
                                       (`tbl_document`.`title` LIKE '%$searchval%'
                                        OR `tbl_document`.`category` LIKE '%$searchval%'
                                        OR `tbl_document`.`code` LIKE '%$searchval%'
                                        OR `tbl_document`.`keywordss` LIKE '%$searchval%'
                                        OR `tbl_document`.`author` LIKE '%$searchval%'
                                        OR `tbl_office`.`officeName` LIKE '%$searchval%'
                                        )    
                                                                                      
                                       
                                ORDER BY `tbl_document`.`code` ASC  
                            ");

                        }


                        if($lactive == 'dep'){
                 

                            $queryList = mysqli_query($db,
                            "   SELECT  `tbl_document`.`docid`, 
                                        `tbl_document`.`doctypeid`,
                                        `tbl_document`.`officeid`,
                                        `tbl_document`.`title`,
                                        `tbl_document`.`category`,
                                        `tbl_document`.`code`, 
                                        `tbl_document`.`keywordss`,
                                        `tbl_document`.`author`,
                                        `tbl_office`.`officeName`,
                                        `tbl_doctype`.`doctypename`
                                FROM `tbl_document`
                                INNER JOIN `tbl_office` ON `tbl_document`.`officeid` = `tbl_office`.`officeID`
                                INNER JOIN `tbl_division` ON `tbl_office`.`deptID` = `tbl_division`.`deptID`
                                INNER JOIN `tbl_doctype` ON `tbl_document`.`doctypeid` =  `tbl_doctype`.`doctypeid` 
                                
                                WHERE 
                                       
                                        `tbl_document`.`status` = 'A' 
                                       
                                       AND
                                       
                                       (`tbl_document`.`title` LIKE '%$searchval%'
                                        OR `tbl_document`.`category` LIKE '%$searchval%'
                                        OR `tbl_document`.`code` LIKE '%$searchval%'
                                        OR `tbl_document`.`keywordss` LIKE '%$searchval%'
                                        OR `tbl_document`.`author` LIKE '%$searchval%'
                                        OR `tbl_office`.`officeName` LIKE '%$searchval%'
                                        )    
                                                                                      
                                       
                                ORDER BY `tbl_document`.`code` ASC  
                            ");

                        }
                        

                    }
                }
                   

                if(mysqli_num_rows($queryList) == 0){ ?>
                    <tr><td colspan="7" style="padding:5px; color:red; " >no record found...</td></tr>
                <?php
                }else{

                

                    while($rowList = mysqli_fetch_array($queryList, MYSQLI_ASSOC)){
                        $docid     = $rowList['docid']; 
                        $doctype   = $rowList['doctypeid']; 
                        $office    = $rowList['officeName']; 
                        $title     = $rowList['title']; 
                        $category  = $rowList['category']; 
                        $code      = $rowList['code']; 
                        $doctype   = $rowList['doctypename']; 
                        $author    = $rowList['author'];
                        ?>      
                                
                            <tr>
                                <td><?php print $office; ?></td>
                                <td><?php print $title; ?></td>
                                <td><?php print $category; ?></td>
                                <td><?php print $code; ?></td>
                                <td><?php print $doctype; ?></td>
                                <td style="padding:5px;" >
                                <a onclick="btn_details(<?php print $docid; ?>)" title="view full details" style="text-decoration:underline; color:#467050; cursor:pointer;" >more details</a>
                                </td>
                            </tr> 
                <?php  
                
                    }
                }?>

                </tbody>            
            </table>


        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div>    
</body>
</html>
