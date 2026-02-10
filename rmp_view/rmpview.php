<?php
session_start();
if(!isset($_SESSION['userid']) && !isset($_SESSION['officeid']) )
header("Location: ../ ");
extract($_GET);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>e-DCC</title>
<link rel="icon" href="../icons/mmmh.png">

<link rel="stylesheet"  href="../font-awesome/css/font-awesome.min.css" />  
<link rel="stylesheet"  href="../css/navigation_header.css" />  
<link rel="stylesheet"  href="../css/lower_nav.css" />  
<script type="text/javascript" src="../js/jquery-1.11.3.min.js"></script>
<script type="text/javascript"  src="../bootstrap/js/bootstrap.js"></script>
<link rel="stylesheet"  href="../bootstrap/css/bootstrap.css" />    

<script type="text/javascript">
$(document).ready(function(){

 $('a.alinkdl').on("click", function(){
      var rmpid = $(this).attr('rmpid');
      window.open('../rmp/rmp_dl.php?rmpid='+rmpid,'_self');

  });

 $('a.aviewrmp').on("click", function(){
     var rmpid = $(this).attr('rmpid');
     window.open('view.php?rmpid='+rmpid,'_self');   
 });

});

function isWhitespaceOrEmpty(text) {
   return !/[^\s]/.test(text);
}  

function btn_back(){
  var loc = decodeURIComponent($('textarea#loc').val());
  window.open(loc,'_self');
}  
</script>

<style>
table.tblfiles{
  background: #f5f5f5;
  border-collapse: separate;
  box-shadow: inset 0 1px 0 #fff;
  font-size: 12px;
  text-align: left;
  width: 70%;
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

.modal { overflow: auto !important; }
</style>        
</head>
    
<body style="margin:0; padding:0; font-family:Arial; font-size:12px; background:#F5F5F5; " >
    <textarea id="loc" style="display: none;" ><?php print $loc; ?></textarea>
    <div class="mainPanel" style="width:100%;" >
        <?php 
        include '../header2.php'; 
        include '../connect.php';
        ?>
        <div style="width:70%; margin:0 auto; " >
        <div class="contentPanel" style="margin-top:3px; padding:10px; border:1px solid #ccc; background:#fff; ">
            <div style=" float:left; color:#444; font-size:18px; " >
                  <?php
                  $qoffice = mysqli_query($db,"SELECT `officeName` FROM `tbl_office` WHERE `officeID` = '$officeid' ");
                  $roffice = mysqli_fetch_array($qoffice, MYSQLI_ASSOC);
                  print $roffice['officeName'].' - Risk Management Plan';
                  ?>              
            </div>
            <div style="float: right;" ><button type="button" onclick="btn_back()" class="btn btn-default btn-xs" ><span class="glyphicon glyphicon-chevron-left" ></span> Back</button></div>
            <div style="clear: both;" ></div>
            <div style="border-top:1px solid #CCC; padding:10px 0px; " >
                <div style="margin-top:10px; " >
                      <table class="tblfiles" >
                        <thead>
                          <tr>
                            <th width="10%" >No</th>
                            <th width="70%" >RMP Title</th>  
                            <th width="20%" >&nbsp;</th> 
                          </tr>
                        </thead>
                      <tbody>
                        <?php
                        $rowcounter = 1;
                        $qdlform = mysqli_query($db," SELECT `rmpid`, `title`, `path` FROM `tbl_rmp` WHERE `officeid` = '$officeid' AND `status` = 'A' ORDER BY `title` ASC ");
                        while($rdlform = mysqli_fetch_array($qdlform, MYSQLI_ASSOC)){
                          $arr = explode('.',$rdlform['path']);
                          $ext = end ($arr);

                          if($ext == 'pdf'){?>
                            <tr>
                              <td><?php print $rowcounter; ?></td>
                              <td><a class="aviewrmp" style="cursor:pointer;" rmpid="<?php print $rdlform['rmpid']; ?>" ><i class="fa fa-file-pdf-o" aria-hidden="true"> </i> <?php print $rdlform['title']; ?></a></td>
                              <td><a class="alinkdl" style="cursor:pointer;" rmpid="<?php print $rdlform['rmpid']; ?>" ><i class="fa fa-download"></i> Download</a></td>
                            </tr>
                          <?php  
                          }else if($ext == 'xls' || $ext == 'xlsx'){?>
                            <tr>
                              <td><?php print $rowcounter; ?></td>
                              <td><i class="fa fa-file-excel-o" aria-hidden="true"></i> <?php print $rdlform['title']; ?></td>
                              <td><a class="alinkdl" style="cursor:pointer;" rmpid="<?php print $rdlform['rmpid']; ?>" ><i class="fa fa-download"></i> Download</a></td>
                            </tr>
                          <?php
                          }else if($ext == 'doc' || $ext == 'docs'){?>
                            <tr>
                              <td><?php print $rowcounter; ?></td>
                              <td><i class="fa fa-file-word-o" aria-hidden="true"></i> <?php print $rdlform['title']; ?></td>
                              <td><a class="alinkdl" style="cursor:pointer;" rmpid="<?php print $rdlform['rmpid']; ?>" ><i class="fa fa-download"></i> Download</a></td>
                            </tr>
                          <?php
                          }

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
       
            
        </div>
        <?php include '../footer.php' ?>    
        </div>    
        
    </div>
    
</body>
</html>
