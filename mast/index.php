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
    
</script> 
<style>
    .divs:hover, #divpol:hover{
        color:orange;
    } 
    
</style>    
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


                <div >
                   <div style="border-bottom:1px solid; font-size: 20px; " ><a href="https://drive.google.com/drive/folders/1q2ItVgEVTiFzpOSC1lnsXdC__1WC6R_x" target="_blank"><strong>Hospital Masterlist</strong></a></div>
                    <div style="padding:5px;" >
                        <!--
                        <ul id="catList">
                        <?php
                        /*
                        $qdoccat = mysqli_query($db," 
                        SELECT 
                            `tbl_document`.`officeid`,
                            `tbl_office`.`officeName`
                        FROM `tbl_document` 
                        INNER JOIN `tbl_office` ON `tbl_document`.`officeid` = `tbl_office`.`officeID`
                        GROUP BY `tbl_document`.`officeid`
                        ORDER BY `tbl_office`.`officeName` ASC
                        ");
                        while($rowdoccat = mysqli_fetch_array($qdoccat, MYSQLI_ASSOC)){ */?>
                            <li><a class="a_offlist" offname="<?php  #print $rowdoccat['officeName']; ?>" offid="<?php #print $rowdoccat['officeid']; ?>" href="#"><?php #print $rowdoccat['officeName']; ?></a></li>
                        <?php    
                        #}
                        ?>
                        </ul>-->    
                        
                        <?php
                        $counter = 1;
                        $querydiv = mysqli_query($db,"SELECT `deptID`, `deptName` FROM `tbl_division` ORDER BY `deptName`");
                        while($rowdiv = mysqli_fetch_array($querydiv, MYSQLI_ASSOC)){ $divname = $rowdiv['deptName']; ?>
                            <div class="divs" style="cursor:pointer; padding:5px; font-size: 15px; "  ><strong><?php print $divname; ?></strong></div>
                            <div class="suboff" style="padding-left:20px;" >
                                <?php
                                $divid = $rowdiv['deptID'];                                              
                                $qoff = mysqli_query($db,"SELECT `officeID`, `officeName`, `google_forms_path` FROM `tbl_office` WHERE `deptID` = '$divid' ORDER BY `officeName`");
                                while($roff = mysqli_fetch_array($qoff, MYSQLI_ASSOC) ){ 
                                    $offname =  $roff['officeName']; 
                                    $offid = $roff['officeID']; 
                                    $gfp   = $roff['google_forms_path']; 

                                    if($gfp != null && $gfp != ''){?>
                                        <a class="a_offlist" href="<?php print $gfp; ?>" target="_blank" ><?php print $offname; ?></a><br />
                                    <?php
                                    }else{
                                        print $offname.'<br />';
                                    }


                                    $qsuboff = mysqli_query($db,"SELECT `suboffid`, `suboffdesc`, `google_forms_path` FROM `tbl_sub_office` WHERE `offid` = '$offid' ORDER BY `suboffdesc`");
                                    if(mysqli_num_rows($qsuboff) != 0){?>
                                                                       
                                        <?php
                                        while($rsuboff =  mysqli_fetch_array($qsuboff, MYSQLI_ASSOC) ){
                                            $suboffname = $rsuboff['suboffdesc'];
                                            $suboffid   = $rsuboff['suboffid'];
                                            $sub_gfp    = $rsuboff['google_forms_path'];

                                            if( $sub_gfp != null && $sub_gfp != ''){?>
                                                &nbsp;&nbsp;&nbsp;<a class="a_subofflist" href="<?php print $sub_gfp; ?>" target="_blank" >&#8226; <?php print $suboffname; ?></a><br /> 
                                            <?php
                                            }else{
                                                print '&nbsp;&nbsp;&nbsp;&#8226; '.$suboffname.'<br />';
                                            }
                                        
                                     
                                        }
                                    }
                
                          
                                }?>
                            </div>        
                        <?php 
                        $counter++;                                                             
                        }    
                        ?>
                    </div>
                </div>

   
        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div>    
</body>
</html>
