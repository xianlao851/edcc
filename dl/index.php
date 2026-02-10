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
    
   $('#btnaddform').on("click", function(){
       $("#myFormModal").modal({ backdrop: 'static', keyboard: false });
   }); 
      
 $('#btn_uploadform').on("click", function(){
     //var docid = $('#docid').val(); 
     var form_fdata = new FormData($('#frm_uploadFormFile')[0]);      
     var ftitle = $('#formtitle').val();
     if(isWhitespaceOrEmpty(ftitle)){
         alert("Title is required!");
         $('#formtitle').focus();
     }else{

        /*
        $.ajax({
            type: "POST",
            url: 'uploadFAttachment.php',
            cache:false,
            contentType: false,
            processData: false,             
            data: form_fdata,
                    beforeSend: function() {
                        $('div#modal_spinner').modal('show');
            },      
            dataType:"text",
            complete: function() {
              $("div#modal_spinner").modal('hide');
            },
            success: function(data){
                $('#myFormModal').modal('toggle');
                alert(data);
                window.open(window.location.href,'_self');
                
            },  
            error: function(xhr, status, error) {
                alert(error);
            }       
            
        });*/
        
        $.ajax({
           url: 'uploadFAttachment.php',
           dataType : "text",
           cache : false,
           contentType: false,
           processData: false,            
           type: "POST",
           data: form_fdata,
           beforeSend: function(){
              //setting a timeout
              $('#loadfupload').html('<div ><img src="../gif/load.gif" width="100%" height="15" /></div><div>Uploading</div>');  
            }    
        }).done(function(response){
            $('#myFormModal').modal('toggle');
            alert(response);
            window.open(window.location.href,'_self');
        });

     }
 });

 $('a.alinkdl').on("click", function(){
      
      var formdlid = $(this).attr('formid');
      //alert(formdlid);
      window.open('form_dl.php?formdlid='+formdlid,'_self');

  });

});
 
function btldel(formdlid){
    var conformdelete = confirm('Are you sure you want to delete form?');
    if(conformdelete == true){

      
      $.ajax({
          type: "POST",
          url: 'deleteform.php',
          cache:false,            
          data: {formdlid:formdlid},
                  beforeSend: function() {
                      $('div#modal_spinner').modal('show');
          },      
          dataType:"text",
          complete: function() {
            $("div#modal_spinner").modal('hide');
          },
          success: function(data){
              alert('Form successfully deleted!');
              window.open(window.location.href,'_self');
              
          },  
          error: function(xhr, status, error) {
              alert(error);
          }       
          
      });

    }
}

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
  width: 100%;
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
                    <div style="margin-bottom: 5px;" align="right" >
                      <button type="button" class="btn btn-primary btn-sm" id="btnaddform" ><span class="glyphicon glyphicon-plus" ></span> Add</button>
                    </div>
                      <table class="tblfiles" >
                        <thead>
                          <tr>
                            <th width="6%" >No</th>
                            <th width="37%" >Title</th>
                            <th width="37%" >File</th>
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
                              <td><a class="alinkdl" style="cursor: pointer;" formid = <?php print $rdlform['formdlid']; ?> ><?php print $rdlform['path']; ?></a></td>
                              <td>   
                                <button type="button" onclick="btldel(<?php print $rdlform['formdlid']; ?>)" class="btn btn-danger btn-sm" ><span class="glyphicon glyphicon-trash" ></span> </button>
                              </td>
                          </tr>
                        <?php 
                        $rowcounter++; 
                        }
                        if(mysqli_num_rows($qdlform) == 0){
                          print '<tr><td colspan="4" style="color:red;" >No file found...</td</tr>';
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
    
  <div class="modal fade" id="myFormModal" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Upload File</h4>
        </div>
        <div class="modal-body" id="modFormContent" >
            <div>
            <form id="frm_uploadFormFile" enctype="multipart/form-data" method="post" >
                <input type="hidden" name="formdocid" value="<?php print $docid; ?>" >
                <table width="100%" id="tblUpload" style=" border-collapse:collapse;" cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="padding:5px;" >Title</td>
                        <td style="padding:5px;" >
                            <input type="text" id="formtitle" name="formtitle" style="border:1px solid #ccc; width:100%; " />                        
                        </td>
                    </tr>                       
                    <tr>
                        <td style="padding:5px;" >File</td>
                        <td style="padding:5px;" ><input type="file" id="formattach" name="formattach" ></td>
                    </tr>                    
                </table>
            </form>
            </div>
            <div style="margin-top:5px;" id="loadfupload" align="center" ></div>
        </div>
        <div class="modal-footer">
          <button type="button" id="btn_uploadform" class="btn btn-primary btn-sm" ><span class="glyphicon glyphicon-arrow-up" ></span> Upload</button>  
          <button type="button" class="btn btn-default btn-sm" data-dismiss="modal"><span class="glyphicon glyphicon-remove" ></span> Close</button> 
        </div>
      </div>
      
    </div>
  </div>
    
<?php include '../loadingspinner.php'; ?>    
</body>
</html>
