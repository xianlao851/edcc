<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>e-DCC | View HFDB Manual</title>
<link rel="icon" href="icons/mmmh.png">
    
<?php extract($_GET); ?>    


<script type="text/javascript" src="js/jquery-1.11.3.min.js"></script>
<script src="PDFObject-master/pdfobject.js"></script>
<script type="text/javascript">
$(document).ready(function(){
PDFObject.embed("HFDB_Manuals/<?php print $doc_file; ?>", "#viewpdfFile");
});
</script>
        
</head>
<style>
.pdfobject-container { height: 1000px; width:100%; }
.pdfobject { border: 1px solid #ccc; }  
</style>
    
<body style="margin:0; padding:0; font-family:Arial; font-size:12px; background:#F5F5F5; " >
    <div class="mainPanel" style="width:100%;" >
        <div style="height:30px; background:#545556; z-index:1; position:relative; width:99.99%; " >&nbsp;</div>
        <div id="viewpdfFile" style="z-index:100; margin-top:-57px;"></div> 
    </div>    
</body>
</html>
