<?php
session_start();
if(!isset($_SESSION['userid']) && !isset($_SESSION['rmpid']))
header("Location: ../ ");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>E-DCC | View Details</title>
<link rel="icon" href="../icons/mmmh.png">
    
<?php
include '../connect.php';
extract($_GET);
$queryDoc = mysqli_query($db," SELECT * FROM `tbl_rmp` WHERE `rmpid` = '$rmpid' ");
$resultDoc = mysqli_fetch_array($queryDoc, MYSQLI_ASSOC);
?>    


<script type="text/javascript" src="../js/jquery-1.11.3.min.js"></script>
<script src="../PDFObject-master/pdfobject.js"></script>
<script type="text/javascript">
$(document).ready(function(){
PDFObject.embed("../rmp_files/<?php print $resultDoc['path']; ?>", "#viewpdfFile");
});
</script>
        
</head>
<style>
.pdfobject-container { height: 1000px; width:100%; }
.pdfobject { border: 1px solid #ccc; }  
</style>
    
<body style="margin:0; padding:0; font-family:Arial; font-size:12px; background:#F5F5F5; " >
    <div class="mainPanel" style="width:100%;" >
        <div style="height:58px; background:#3d3d3d; z-index:1; position:relative; width:100%; " >&nbsp;</div>
        <div id="viewpdfFile" style="z-index:100; margin-top:-58px;"></div> 
    </div>    
</body>
</html>
