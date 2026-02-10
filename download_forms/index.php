<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");
extract($_GET);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>e-DCC</title>
<link rel="icon" href="../icons/mmmh.png">

<link rel="stylesheet"  href="../css/navigation_header.css" />  
<link rel="stylesheet"  href="../css/lower_nav.css" />  
<script type="text/javascript" src="../js/jquery-1.11.3.min.js"></script>
<script type="text/javascript"  src="../bootstrap/js/bootstrap.js"></script>
<link rel="stylesheet"  href="../bootstrap/css/bootstrap.css" />    

<script type="text/javascript">
$(document).ready(function(){
    

 $('button#alinkdl').on("click", function(){
      
      var formdlid = $(this).attr('formid');
      //alert(formdlid);
      window.open('../dl/form_dl.php?formdlid='+formdlid,'_self');

  });

});
 
function isWhitespaceOrEmpty(text) {
   return !/[^\s]/.test(text);
}    
</script>

<style>
table.tblfiles{
  background: #f5f5f5;
  border-collapse: separate;
  box-shadow: inset 0 1px 0 #fff;
  font-size: 12px;
  text-align: left;
  width: 50%;
} 

.tblfiles th{
  background: linear-gradient(#777, #444);
  border-left: 1px solid #555;
  border-right: 1px solid #777;
  border-top: 1px solid #555;
  border-bottom: 1px solid #333;
  box-shadow: inset 0 1px 0 #999;
  color: #fff;
  font-weight: bold;
  padding: 5px;
  position: relative;
  text-shadow: 0 1px 0 #000;  
}

.tblfiles th:after{
  background: linear-gradient(rgba(255,255,255,0), rgba(255,255,255,.08));
  content: '';
  display: block;
  height: 25%;
  left: 0;
  margin: 1px 0 0 0;
  position: absolute;
  top: 25%;
  width: 100%;
}

.tblfiles th:first-child{
  border-left: 1px solid #777;  
  box-shadow: inset 1px 1px 0 #999;
}

.tblfiles th:last-child{
  box-shadow: inset -1px 1px 0 #999;
}

.tblfiles td{
  border-right: 1px solid #fff;
  border-left: 1px solid #e8e8e8;
  border-top: 1px solid #fff;
  border-bottom: 1px solid #e8e8e8;
  padding: 5px;
  position: relative;
  transition: all 300ms;
}

.tblfiles td:first-child {
  box-shadow: inset 1px 0 0 #fff;
} 

.tblfiles td:last-child {
  border-right: 1px solid #e8e8e8;
  box-shadow: inset -1px 0 0 #fff;
} 


.tblfiles tr:nth-child(odd) td {
  background:#fff;  
}

.tblfiles tr:last-of-type td {
  box-shadow: inset 0 -1px 0 #fff; 
}

.tblfiles tr:last-of-type td:first-child {
  box-shadow: inset 1px -1px 0 #fff;
} 

.tblfiles tr:last-of-type td:last-child {
  box-shadow: inset -1px -1px 0 #fff;
} 

.tblfiles tbody:hover td {
  color: transparent;
  text-shadow: 0 0 3px #aaa;
}

.tblfiles tbody:hover tr:hover td {
    background:#f8eab4;
  color: #444;
  text-shadow: 0 1px 0 #fff;
} 


</style>        
</head>
    
<body style="margin:0; padding:0; font-family:Arial; font-size:12px; background:#F5F5F5; " >
    
    <input type="hidden" id="prevurl" value="<?php print $prevurl; ?>" />
    
    <div class="mainPanel" style="width:100%;" >
        <?php 
        include '../header3.php'; 
        include '../connect.php';
        ?>
        <div style="width:70%; margin:0 auto; " >
        <div class="contentPanel" style="margin-top:3px; padding:10px; border:1px solid #ccc; background:#fff; ">
            <div style="color:#444; font-size:18px; " >Downlodable Forms</div>
            <form id="frm_uploadFile" enctype="multipart/form-data" method="post" >
            <div style="border-top:1px solid #CCC; padding:10px 0px; " >
                <div style="margin-top:10px;" >
                      <table class="tblfiles" >
                        <thead>
                          <tr>
                            <th width="8%" >No</th>
                            <th width="72%" >Title</th>
                            <th width="20%" >Action</th>    
                          </tr>
                        </thead>
                      <tbody>
                        <?php
                        $rowcounter = 1;
                        $qdlform = mysqli_query($db," SELECT `formdlid`, `title`, `path` FROM `tbl_dl_forms` WHERE `status` = 'A' ORDER BY `title` ASC ");
                        while($rdlform = mysqli_fetch_array($qdlform, MYSQLI_ASSOC)){?>
                          <tr>
                              <td><?php print $rowcounter; ?></td>
                              <td><?php print $rdlform['title']; ?></td>
                              <td>   
                                <button type="button" id="alinkdl" formid="<?php print $rdlform['formdlid']; ?>"  class="btn btn-success btn-sm" ><span class="glyphicon glyphicon-download" ></span> Download</button>
                              </td>
                          </tr>
                        <?php 
                        $rowcounter++; 
                        }
                        if(mysqli_num_rows($qdlform) == 0){
                          print '<tr><td colspan="3" style="color:red;" >No file found...</td</tr>';
                        }
                        ?>                        
                      </tbody>
                    </table>
   
                </div>
            </div> 
            </form>
            
        </div>
        <?php include '../footer.php' ?>    
        </div>    
        
    </div>
</body>
</html>
