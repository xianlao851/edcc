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
<title>E-DCC</title>
<link rel="icon" href="../icons/mmmh.png">

<link rel="stylesheet"  href="../css/navigation_header.css" />  
    <link rel="stylesheet"  href="../css/lower_nav.css" />  
<script type="text/javascript" src="../js/jquery-1.11.3.min.js"></script>
<script type="text/javascript"  src="../bootstrap/js/bootstrap.js"></script>
<link rel="stylesheet"  href="../bootstrap/css/bootstrap.css" />    

<script type="text/javascript">
$(document).ready(function(){
var divID = 0; 
var hiddoctypeid = parseInt($('#hiddoctypeid').val()); 
//var prevURL = encodeURI(<?php #print $prevurl; ?>);

if(hiddoctypeid == 3)
$('#divinterface').show(); 
else
$('#divinterface').hide();    

    
$('#btn_cancel').on("click", function(){
    var docid = $('#docid').val();
    var prevurl = decodeURIComponent($('#prevurl').val());

    //alert(prevurl);
    //window.open('../view/view.php?docid='+docid,'_self');
    window.open(prevurl,'_self');
});
 
$('#btn_del').on("click", function(){
    var docid = $('#docid').val();
    var conDelete = confirm('Are you sure you want to delete?');
    
    if(conDelete == true){
        $.ajax({
           url: 'deleteStatus.php',
           dataType : "text",
           cache : false,          
           type: "POST",
           data: 'docid='+docid,   
        }).done(function(response){
             window.open('../admin','_self');
        });         
    }
    
});

$('#scltdoccat').on("change", function(){

  var doccatname = $('#scltdoccat option:selected').data('doccatname');
  $('input#doccat').val(doccatname);

});  

 $('#btn_upload').on("click", function(){
    var docid       = $('#docid').val();
    var title       = $('#title').val();
    var category    = $('#category').val();
    var code        = $('#code').val();
    var keywordss   = $('#keywordss').val();
    var aut         = $('#aut').val();
    var originator  = $('#orig').val();
    var slctdoctype  = $('#slctdoctype').val();
    var suboffid    = $('#suboff').val();
    //var prevurl = encodeURIComponent($('#prevurl').val());
         
    //alert(passval); 
        
    if(isWhitespaceOrEmpty(title)){
        alert('Document Title is required!');
        $('#title').focus();
    }else if(isWhitespaceOrEmpty(code)){  
        alert('Document Code is required!');
        $('#code').focus();            
    }else if(isWhitespaceOrEmpty(aut)){
        alert('Author(s) is required!');
        $('#aut').focus();
    }else{

        //alert(docid+'-'+title+'-'+category+'-'+code+'-'+keywordss+'-'+aut);
        var updcon = confirm('Are you sure you want to update?');
        if(updcon == true){


            var formdoc     = $('#frm_document').serialize();
            var formofflist = $('#formofflist').serialize();
            var passval = '';
            if(slctdoctype == '3'){
              passval = formdoc+'&'+formofflist;
            }else{
              passval = formdoc;
            }

            $.ajax({
               url: 'updateFileDetails.php',
               dataType : "html",
               cache : false,
               type: "POST",
               data:passval,        
            }).done(function(response){
                //alert(response);
                //alert(passval);
                alert('File details has been successfully updated!');
                window.open(window.location.href,'_self');
            });
             //window.open('updateFileDetails.php?'+formofflist+'&docid='+docid+'&doctypeid='+upddoctype+'&title='+title+'&category='+category+'&code='+code+'&keywordss='+keywordss+'&aut='+aut+'&orig='+originator+'&suboffid='+suboffid,'_self');
        }
    }
    
     
 });

    
 $('#addfile').on("click", function(){    

    $('#h4_mod_file_title').text('Add File');
    $('td#mod_td_file').text('File');
    $('input#file_id').val('');
    $('input#ftitle').val('');
    $('select#slct_file_stat').val('P').change();

    $("#myModal").modal({ backdrop: 'static', keyboard: false });

 });
    

 $('#btn_uploadrfile').on("click", function(){

    //var docid = $('#docid').val(); 
    var ftitle = $('input#ftitle').val();

    if(isWhitespaceOrEmpty(ftitle)){
      alert('Title is required!');
      $('input#ftitle').focus();
    }else{

      var form_rdata = new FormData($('#frm_uploadRFile')[0]); 

          $.ajax({
             url: 'uploadRAttachment.php',
             dataType : "text",
             cache : false,
             contentType: false,
             processData: false,            
             type: "POST",
             data: form_rdata,
             beforeSend: function(){
                //setting a timeout
                $('#loadupload').html('<div ><img src="../gif/load.gif" width="100%" height="15" /></div><div>Uploading</div>');  
              }    
          }).done(function(response){
              $('#myModal').modal('toggle');
              alert(response);
              window.open(window.location.href,'_self');
          });     
      

    }
      
 });
     
    
 $('#addform').on("click", function(){

    $('#h4_mod_form_title').text('Add Form');
    $('td#mod_td_form').text('Form');
    $('input#form_id').val('');
    $('input#formtitle').val('');
    $('select#slct_form_stat').val('P').change();

     $("#myFormModal").modal({ backdrop: 'static', keyboard: false });
 });  
    
 $('#btn_uploadform').on("click", function(){
     //var docid = $('#docid').val(); 
          
     var ftitle = $('input#formtitle').val();

    if(isWhitespaceOrEmpty(ftitle)){
      alert('Title is required!');
      $('input#formtitle').focus();
    }else{

        var form_fdata = new FormData($('#frm_uploadFormFile')[0]); 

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
    
 $('#btn_uploadformtrail').on("click", function(){    
     //var docid = $('#docid').val(); 
     var form_ftraildata = new FormData($('#frm_uploadFormTrail')[0]);      

     var modformtitle = $('#modformtitle').val();
     if(modformtitle == '' || modformtitle == ' '){
         alert("Title is required!");
         $('#formtitle').focus();
     }else{
        $.ajax({
           url: 'uploadFormTrailAttachment.php',
           dataType : "text",
           cache : false,
           contentType: false,
           processData: false,            
           type: "POST",
           data: form_ftraildata,
           beforeSend: function(){
              //setting a timeout
              $('#loadftrailupload').html('<div ><img src="../gif/load.gif" width="100%" height="15" /></div><div>Uploading</div>');  
            }    
        }).done(function(response){
            $('#myFormTrailModal').modal('toggle');
            alert(response);
            window.open(window.location.href,'_self');
        });  
     }    
 });

    
 $('#addhistlog').on("click", function(){

      $('#h4_mod_hl_title').text('Add Revision History Log');
      $('td#mod_td_hl').text('File');
      $('input#hl_id').val('');
      $('input#histlogtitle').val('');
      $('select#slct_hl_stat').val('P').change();
      $("#myHistLogModal").modal({ backdrop: 'static', keyboard: false });

 });  
    

var tbodfile = $('tbody#tbod_file');
var btn_replace_file = tbodfile.find('button.btn_replace_file');
    
btn_replace_file.off();    
btn_replace_file.on("click", function(){

  var btnloc = $(this).parent();
  var fileid    = btnloc.find('input.inpt_fileid').val();
  var filetitle = btnloc.find('input.inpt_file_name').val();
  var filestat = btnloc.find('input.inpt_file_stat').val();

  $('input#ftitle').val(filetitle);
  $('input#file_id').val(fileid);
  $('select#slct_file_stat').val(filestat).change();

  $('#h4_mod_file_title').text('Update File');
  $('td#mod_td_file').text('Replace File');
  $("div#myModal").modal({ backdrop: 'static', keyboard: false });

});


var tbodform = $('tbody#tbod_form');
var btn_replace_form = tbodform.find('button.btn_replace_form');
    
btn_replace_form.off();    
btn_replace_form.on("click", function(){

  var btnloc = $(this).parent();
  var formid    = btnloc.find('input.inpt_formid').val();
  var formtitle = btnloc.find('input.inpt_form_name').val();
  var formstat  = btnloc.find('input.inpt_form_stat').val();

  $('input#formtitle').val(formtitle);
  $('input#form_id').val(formid);
  $('select#slct_form_stat').val(formstat).change();

  $('#h4_mod_form_title').text('Update Form');
  $('td#mod_td_form').text('Replace Form');
  $("div#myFormModal").modal({ backdrop: 'static', keyboard: false });

});


var tbodhl = $('tbody#tbod_hl');
var btn_replace_hl = tbodhl.find('button.btn_replace_hl');
    
btn_replace_hl.off();    
btn_replace_hl.on("click", function(){

  var btnloc = $(this).parent();
  var hlid    = btnloc.find('input.inpt_hlid').val();
  var hltitle = btnloc.find('input.inpt_hl_name').val();
  var hlstat  = btnloc.find('input.inpt_hl_stat').val();

  $('input#histlogtitle').val(hltitle);
  $('input#hl_id').val(hlid);
  $('select#slct_hl_stat').val(hlstat).change();

  $('#h4_mod_hl_title').text('Update Revision History Log');
  $('td#mod_td_hl').text('Replace File');
  $("div#myHistLogModal").modal({ backdrop: 'static', keyboard: false });

});


 $('#btn_uploadhistlog').on("click", function(){
     //var docid = $('#docid').val(); 
     var form_histlogdata = new FormData($('#frm_uploadHistLogFile')[0]);      
     var hltitle = $('#histlogtitle').val();
     
    if(isWhitespaceOrEmpty(hltitle)){
      alert('Title is required!');
      $('input#histlogtitle').focus();
    }else{


        $.ajax({
           url: 'uploadHLogAttachment.php',
           dataType : "text",
           cache : false,
           contentType: false,
           processData: false,            
           type: "POST",
           data: form_histlogdata,
           beforeSend: function(){
              //setting a timeout
              $('#loadhlupload').html('<div ><img src="../gif/load.gif" width="100%" height="15" /></div><div>Uploading</div>');  
            }    
        }).done(function(response){
            $('#myHistLogModal').modal('toggle');
            alert(response);
            window.open(window.location.href,'_self');
        }); 
     }
     //alert(form_histlogdata);
    
 });
    

    $('#btn_slctoff').on("click", function(){
        
        var ddocid  = $('#docid').val();
        var slctoff = parseInt($('#slctoff').val());
        var offname = $('option:selected', '#slctoff').attr('offname');
        
        var checkdup = 0;
        $(".offlist").each(function(){
            
            if(parseInt($(this).val()) == slctoff)
            checkdup++;
            
        });
        
        if(checkdup != 0){
            alert("Office already on the list. Please select another.");
        }else{
            divID++;    
            $('#tbodlist').append('<tr class="diccl'+divID+'" ><td width="80%" ><input type="hidden" class="offlist" name="doffid[]" value="'+slctoff+'" />'+offname+'</td><td align="center" ><button type="button" class="btn btn-danger btn-sm" onclick="deloff('+ddocid+','+slctoff+','+divID+')" ><span class="glyphicon glyphicon-trash" ></span></button></td></tr>');  
            
        }
        
    });
    
    

    //$('#divinterface').hide();
    $('#slctdoctype').on("change", function(){
        if($(this).val() == 3){
            $('#divinterface').toggle();
        }else{
            $('#divinterface').hide();
            //$('#tbodofflist').html('');
        }
    });




    
});
function view(id){
    window.open('view.php?docid='+id,'_blank');
}
    
function deldoc(docid){
    var con = confirm('Are you sure you want to delete file?');
    if(con == true){
        //alert(id);
        $.ajax({
           url: 'deleteDoc.php',
           dataType : "text",
           cache : false,        
           type: "POST",
           data: {docid:docid},  
        }).done(function(response){
            //alert(response);
            alert('File has been successfully deleted!');
            window.open(window.location.href,'_self');
        });         
    }
} 

function delhist(histid){
    var con = confirm('Are you sure you want to delete file?');
    var docid = $('#docid').val();
    //alert(docid);
    if(con == true){
        $.ajax({
           url: 'deleteHistDoc.php',
           dataType : "text",
           cache : false,        
           type: "POST",
           data: {docid:docid, histid:histid},  
        }).done(function(response){
            //alert(response);
            alert('File has been successfully deleted!');
            window.open(window.location.href,'_self');

        });  
    }
    
}    
    
function delform(formid){
    var con = confirm('Are you sure you want to delete file?');
    var docid = $('#docid').val();
    //alert(formid+'-'+docid);
    if(con == true){
        $.ajax({
           url: 'deleteForm.php',
           dataType : "text",
           cache : false,        
           type: "POST",
           data: {formid:formid, docid:docid},  
        }).done(function(response){
            //alert(response);
            alert('File has been successfully deleted!');
            window.open(window.location.href,'_self');
        });
    }
}    
    

function delformtrail(formtrailid){
    var condel = confirm('Are you sure you want to delete form?');
    var docid = $('#docid').val();
    
    if(condel == true){
        $.ajax({
           url: 'deleteformtrail.php',
           dataType : "html",
           cache : false,        
           type: "POST",
           data: {formtrailid:formtrailid},  
        }).done(function(response){
            alert('File has been successfully deleted!');
            window.open(window.location.href,'_self');
        });
    }
}     
    
    
    
function delhlog(hlogid){
    var con = confirm('Are you sure you want to delete file?');
    var docid = $('#docid').val();
    //alert(hlogid+'-'+docid);
   
    if(con == true){
        $.ajax({
           url: 'deleteHLog.php',
           dataType : "text",
           cache : false,        
           type: "POST",
           data: {hlogid:hlogid, docid:docid},  
        }).done(function(response){
            //alert(response);
            alert('File has been successfully deleted!');
            window.open(window.location.href,'_self');
        });
    }
}    


    
function viewformstrail(formtrailid){
    window.open('formtrailview.php?formtrailid='+formtrailid,'_blank');
}     
    

function updateforms(updformid){
    
    $("#formtrailid").val(updformid);
     //alert(updformid);
    $.ajax({
       url: 'formtraillist.php',
       dataType : "html",
       cache : false,        
       type: "POST",
       data: {updformid:updformid},  
    }).done(function(response){
        $("#divformtraillist").html(response);
        //alert(response);
    });
    //alert($("#formtrailid").val());
    $("#myFormTrailModal").modal({ backdrop: 'static', keyboard: false });      
}

    
function deloff(ddocid, doffid, offlistid){
    //alert(ddocid+'-'+doffid);
    var condel = confirm('Are you sure you want to delete office?');
    if(condel == true){
        $('.diccl'+offlistid).hide();
        $('.diccl'+offlistid).html('');        
    }
}  
    
function delofflist(deloffid){
    
    var condeloff = confirm("Are you sure you want to delete office?\nThis will be permanently deleted to database.");
    if(condeloff == true){
        
        $.ajax({
           url: 'deloffice.php',
           dataType : "html",
           cache : false,        
           type: "POST",
           data: {audid:deloffid},  
        }).done(function(response){
            //alert(response);
            alert("Office successfully deleted!");
            $('.trofflist'+deloffid).hide('');
            $('.trofflist'+deloffid).html('');
            
        });        
        

    }

}    

function isWhitespaceOrEmpty(text) {
   return !/[^\s]/.test(text);
}      
</script>
        
</head>
    
<body style="margin:0; padding:0; font-family:Arial; font-size:12px; background:#F5F5F5; " >
    
    <input type="hidden" id="prevurl" value="<?php print $prevurl; ?>" />
    
    <div class="mainPanel" style="width:100%;" >
        <?php include '../header3.php' ?>
        <div style="width:70%; margin:0 auto; " >
        
        <div class="contentPanel" style="margin-top:3px; padding:10px; border:1px solid #ccc; background:#fff; ">
            
            <!--<input type="hidden" id="loc" value="<?php #if(isset($loc)) print $loc; ?>" />-->

            <?php
            include '../connect.php';
            $queryDoc = mysqli_query($db," 
            SELECT 
                `tbl_document`.`docid`,
                `tbl_document`.`doctypeid`,
                `tbl_document`.`officeid`,
                `tbl_document`.`suboffid`,
                `tbl_document`.`title`, 
                `tbl_document`.`catid`,
                `tbl_document`.`category`, 
                `tbl_document`.`code`,
                `tbl_document`.`keywordss`, 
                `tbl_document`.`author`, 
                `tbl_document`.`filename`,
                `tbl_doctype`.`doctypename`
            FROM `tbl_document` 
            INNER JOIN `tbl_doctype` ON `tbl_document`.`doctypeid` = `tbl_doctype`.`doctypeid`
            WHERE `docid` = '$docid' ");
            $resultDoc = mysqli_fetch_array($queryDoc, MYSQLI_ASSOC);

            ?>
            <div style="color:#444; font-size:18px; " >File Details</div>
            <form id="frm_document" enctype="application/x-www-form-urlencoded" method="post" >

            <input type="hidden" id="docid" value="<?php print $docid; ?>" />
            <div style="border-top:1px solid #CCC; padding:10px 0px; " >
                
                <div style="padding:10px; background:#ccc; border-radius:5px; " >
                <input type="hidden" name="docid" value="<?php print $docid; ?>" >
                <input type="hidden" id="hiddoctypeid" name="doctypeid" value="<?php print $resultDoc['doctypeid']; ?>" >
                
                <div style="" >
                    <div><strong>Document Title</strong></div>
                    <div><input type="text" id="title" name="title" value="<?php print $resultDoc['title']; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " /></div>
                </div>

                <div style="margin-top:10px;" >
                    <div><strong>Document Category</strong></div>
                    <div>
                      <select style="width: 100%; padding:5px; " id="scltdoccat" name="scltdoccat"  >
                          <?php
                          $qdoccat = mysqli_query($db," 
                                      SELECT 
                                          `catid`,
                                          `catname` 
                                      FROM 
                                          `tbl_category` 
                                      ORDER BY `catname` ASC ");
                          
                          while($rdoccat = mysqli_fetch_array($qdoccat, MYSQLI_ASSOC)){
                          ?>
                              <option value="<?php print $rdoccat['catid']; ?>" data-doccatname="<?php print $rdoccat['catname']; ?>" <?php $resultDoc['category'] == $rdoccat['catname'] ? print 'selected' : ''; ?>  ><?php print $rdoccat['catname']; ?></option>
                          <?php
                          }?>
                      </select> 
                      <input type="hidden" name="doccat" id="doccat" value="<?php print $resultDoc['category']; ?>" /> 
                    </div>
                </div>

                <div style="margin-top:10px;" >
                    <div><strong>Document Type</strong></div>
                    <div>

                      <select style="width: 100%; padding:5px; " name="slctdoctype" id="slctdoctype" >
                          <?php 
                          $querydoctype = mysqli_query($db," SELECT `doctypeid`, `doctypename` FROM `tbl_doctype` ORDER BY `doctypename` ASC ");
                          while($rowdoctype = mysqli_fetch_array($querydoctype, MYSQLI_ASSOC)){
                          ?>
                              <option value="<?php print $rowdoctype['doctypeid']; ?>" <?php $rowdoctype['doctypeid']==$resultDoc['doctypeid'] ? print 'selected':''; ?> >
                                  <?php print $rowdoctype['doctypename']; ?>
                              </option>
                          <?php
                          }
                          ?>
                      </select>  

                    </div>
                </div>

                <div style="margin-top:10px;" >
                    <div><strong> Document Code</strong></div>
                    <div><input type="text" id="code" name="code" value="<?php print $resultDoc['code']; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " /></div>
                </div>
                <div style="margin-top:10px;" >
                    <div><strong>Keywords</strong></div>
                    <div><textarea rows="5" id="keywordss" name="keywordss" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; "><?php print $resultDoc['keywordss']; ?></textarea></div>
                </div>
                <div style="margin-top:10px;" >
                    <div><strong>Author(s)</strong></div>
                    <div><input type="text" id="aut" name="aut" value="<?php print $resultDoc['author']; ?>" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; " /></div>
                    <!--
                    <div align="right" style="margin-top:5px;" ><button id="btn_addaut" >Add Author</button></div>-->
                </div>
                <div style="margin-top:10px;" >
                    <div><strong>Originator</strong></div>
                    <div>
                        <select name="orig" id="orig" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; ">
                            <?php
                            $qoffice = mysqli_query($db," SELECT `officeID`, `officeName` FROM `tbl_office` ORDER BY `officeName` ASC ");
                            while($rowoff = mysqli_fetch_array($qoffice, MYSQLI_ASSOC)){?>
                                <option value="<?php print $rowoff['officeID']; ?>" <?php $resultDoc['officeid'] == $rowoff['officeID'] ? print 'selected' : ''; ?> ><?php print $rowoff['officeName']; ?></option>
                            <?php    
                            }?>
                        </select>
                    </div>                    
                </div>

                <?php
                $offceid = $resultDoc['officeid'];
                $qsuboffice = mysqli_query($db," SELECT `suboffid`,`suboffdesc` FROM `tbl_sub_office` WHERE `offid` = '$offceid' ORDER BY `suboffdesc` ASC ");
             
                if(mysqli_num_rows($qsuboffice) != 0){
                  $suboffid = $resultDoc['suboffid'];
                ?>
                <div style="margin-top:10px;" >
                    <div><strong>Sub Office</strong></div>
                    <div>
                      <select name="suboff" id="suboff" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; ">
                      <option value="0" >--Sub Office--</option>
                        <?php
                        while($rowsuboff = mysqli_fetch_array($qsuboffice, MYSQLI_ASSOC)){?>
                           <option value="<?php print $rowsuboff['suboffid']; ?>" <?php $suboffid==$rowsuboff['suboffid'] ? print 'selected':''; ?>  ><?php print $rowsuboff['suboffdesc']; ?></option>
                        <?php
                        } ?>
                      </select>
                    </div>                    
                </div>
                <?php
                }else{?>
                  <input type="hidden" name="suboff" id="suboff" value="0" />
                <?php
                }?>



                <?php
                #if($resultDoc['filename']== ''){?>
                <!--
                <div style="margin-top:10px;" >
                    <div><strong>File</strong></div>
                    <div><input type="file" id="attachment" name="attachment" ></div>
                </div>-->
                <?php
                #}else{?>
                <div style="margin-top:10px;" >
                    <div style="background:#72a578; padding:3px; " >
                      <div style="float: left;" ><strong>File</strong></div>
                      <div  style="float: right;"  ><button type="button" class="btn btn-primary btn-xs" id="addfile"><span class="glyphicon glyphicon-plus" ></span> Add</button></div>
                      <div style="clear: both;" ></div>
                    </div>
                    
                    <table width="100%" style="border-collapse:collapse;  " border="1" >
                      <tbody id="tbod_file">
                      <?php
                      $queryfilehist = mysqli_query($db," 
                          SELECT 
                              `tbl_document_filehisto`.`docstatid`,
                              `tbl_document_filehisto`.`filehistid`,
                              `tbl_document_filehisto`.`file_title`,
                              `tbl_document_filehisto`.`filename`,
                              `tbl_document_filehisto`.`status`,
                              `tbl_doc_stat`.`docno` 
                          FROM 
                            `tbl_document_filehisto` 
                          LEFT JOIN
                            `tbl_doc_stat` ON `tbl_doc_stat`.`docstatid` = `tbl_document_filehisto`.`docstatid`
                          WHERE 
                            `tbl_document_filehisto`.`docid` = '$docid' AND `tbl_document_filehisto`.`status` IN ('A','P')  
                          ORDER BY `tbl_document_filehisto`.`filehistid` DESC ");
                      if(mysqli_num_rows($queryfilehist) > 0){
                        while($rowfilehist = mysqli_fetch_array($queryfilehist, MYSQLI_ASSOC)){?>
                          <tr>
                              <td width="60%" style="padding: 3px;" >
                                  <a href="fileview.php?filehistid=<?php print $rowfilehist['filehistid'] ?>" target="_blank"  ><?php $rowfilehist['file_title'] != null ? print $rowfilehist['file_title'] : print $rowfilehist['filename'] ; ?></a>
                                  
                              </td>
                              <td width="15%" style="padding: 3px;"  >
                                <?php 
                                if($rowfilehist['docstatid'] != null){?>
                                  <a href="../dcrrf/viewdcrrf.php?docstatid=<?php print $rowfilehist['docstatid'] ?>" target="_blank"  ><?php print $rowfilehist['docno']; ?></a>
                                <?php
                                }?>
                              </td>
                              <td width="10%" style="padding: 3px;"  >
                                <?php
                                if($rowfilehist['status'] == 'A'){
                                  print '<div style="width:10px; height:13px; background-color:green; float:left;" >&nbsp;</div> <div style="float:left;">&nbsp;Approve</div>';
                                }else if($rowfilehist['status'] == 'P'){
                                  print '<div style="width:10px; height:13px; background-color:orange; float:left;" >&nbsp;</div> <div style="float:left;">&nbsp;Pending</div>';
                                }?>
                              </td>
                              <td align="center" style="padding: 3px;" >

                                  <input type="hidden" class="inpt_file_name" value="<?php $rowfilehist['file_title'] != null ? print $rowfilehist['file_title'] : print $rowfilehist['filename'] ; ?>"  >
                                  <input type="hidden" class="inpt_fileid" value="<?php print $rowfilehist['filehistid']; ?>"  >
                                  <input type="hidden" class="inpt_file_stat" value="<?php print $rowfilehist['status']; ?>"  >
                                  <button type="button"class="btn btn-primary btn-sm btn_replace_file" ><span class="glyphicon glyphicon-pencil" ></span></button>
                                  <button type="button"  onclick="delhist(<?php print $rowfilehist['filehistid']; ?>)" class="btn btn-danger btn-sm" ><span class="glyphicon glyphicon-trash" ></span></button>   
                              </td>
                          </tr>                     
                      <?php    
                        }
                      }
                      if(mysqli_num_rows($queryfilehist) == 0){?>
                          <tr><td colspan="4" style="color:red;" >&nbsp;No record found...</td></tr>   
                      <?php    
                      }?>
                      </tbody>
                    </table>    
    
                </div>
                
                
                <div style="margin-top:10px;  background:#ccc; border-radius:5px; " >
                    <div style="background:#72a578; padding:3px; " >
                      <div style="float: left;" ><strong>Forms</strong></div>
                      <div  style="float: right;"  ><button type="button" class="btn btn-primary btn-xs" id="addform"><span class="glyphicon glyphicon-plus" ></span> Add</button></div>
                      <div style="clear: both;" ></div>
                    </div>
                    <table width="100%" style="border-collapse:collapse; " border="1" >
                      <tbody id="tbod_form">
                      <?php
                      $queryforms = mysqli_query($db, " 
                          SELECT 
                              `tbl_forms`.`docstatid`,
                              `tbl_forms`.`formid`,
                              `tbl_forms`.`path`, 
                              `tbl_forms`.`title`,
                              `tbl_forms`.`status`,
                              `tbl_doc_stat`.`docno` 
                          FROM 
                              `tbl_forms` 
                          LEFT JOIN
                            `tbl_doc_stat` ON `tbl_doc_stat`.`docstatid` = `tbl_forms`.`docstatid`                        
                          WHERE `tbl_forms`.`docid` = '$docid' AND `tbl_forms`.`status` IN ('A', 'P') 
                          ORDER BY `tbl_forms`.`formid` DESC ");
                      while($rowforms = mysqli_fetch_array($queryforms, MYSQLI_ASSOC)){?>
                          <tr>
                              <td width="60%" style="padding: 3px;" >
                                  <a href="formview.php?formid=<?php print $rowforms['formid'] ?>" target="_blank"  ><?php $rowforms['title'] != null ? print $rowforms['title'] : print $rowforms['path'] ; ?></a>
                              </td>
                              <td width="15%" >
                                <?php 
                                if($rowforms['docstatid'] != null){?>
                                  <a href="../dcrrf/viewdcrrf.php?docstatid=<?php print $rowforms['docstatid'] ?>" target="_blank"  ><?php print $rowforms['docno']; ?></a>
                                <?php
                                }?>                              
                              </td>
                              <td width="10%" style="padding: 3px;"  >
                                <?php
                                if($rowforms['status'] == 'A'){
                                  print '<div style="width:10px; height:13px; background-color:green; float:left;" >&nbsp;</div> <div style="float:left;">&nbsp;Approve</div>';
                                }else if($rowforms['status'] == 'P'){
                                  print '<div style="width:10px; height:13px; background-color:orange; float:left;" >&nbsp;</div> <div style="float:left;">&nbsp;Pending</div>';
                                }?>
                              </td>                              
                              <td align="center" >    
                                  <input type="hidden" class="inpt_form_name" value="<?php $rowforms['title'] != null ? print $rowforms['title'] : print $rowforms['path'] ; ?>"  >
                                  <input type="hidden" class="inpt_formid" value="<?php print $rowforms['formid']; ?>"  >
                                  <input type="hidden" class="inpt_form_stat" value="<?php print $rowforms['status']; ?>"  >
                                  <button type="button"class="btn btn-primary btn-sm btn_replace_form" ><span class="glyphicon glyphicon-pencil" ></span></button>
                                  <button type="button"  onclick="delform(<?php print $rowforms['formid']; ?>)" class="btn btn-danger btn-sm" ><span class="glyphicon glyphicon-trash" ></span></button>                   
                              </td>
                          </tr>                   
                      <?php    
                      }
                      if(mysqli_num_rows($queryforms) == 0){?>
                          <tr><td colspan="4" style="color:red;" >&nbsp;No record found...</td></tr>   
                      <?php    
                      }?>
                      </tbody>
                    </table>    
                </div>
                
                <div style="margin-top:10px; background:#ccc; border-radius:5px; " >
                    <div style="background:#72a578; padding:3px; " >
                      <div style="float: left;" ><strong>Revision History Log</strong></div>
                      <div  style="float: right;"  ><button type="button" class="btn btn-primary btn-xs" id="addhistlog"><span class="glyphicon glyphicon-plus" ></span> Add</button></div>
                      <div style="clear: both;" ></div>
                    </div>
                    
                    <table width="100%" style="border-collapse:collapse; " border="1" >
                      <tbody id="tbod_hl">
                        <?php
                        $queryhistlog = mysqli_query($db, " 
                            SELECT 
                                `tbl_histlog`.`docstatid`,
                                `tbl_histlog`.`histlogid`,
                                `tbl_histlog`.`path`, 
                                `tbl_histlog`.`title`,
                                `tbl_histlog`.`status`,
                                `tbl_doc_stat`.`docno` 
                            FROM 
                              `tbl_histlog` 
                            LEFT JOIN
                              `tbl_doc_stat` ON `tbl_doc_stat`.`docstatid` = `tbl_histlog`.`docstatid`                        
                            WHERE 
                              `tbl_histlog`.`docid` = '$docid' AND `tbl_histlog`.`status` IN ('A', 'P') 
                            ORDER BY `tbl_histlog`.`histlogid` DESC ");
                        while($rowhistlog = mysqli_fetch_array($queryhistlog, MYSQLI_ASSOC)){?>                        
                            <tr>
                                <td width="60%" style="padding: 3px;" >
                                  <a href="histlogview.php?histlogid=<?php print $rowhistlog['histlogid'] ?>" target="_blank"  ><?php $rowhistlog['title'] != null ? print $rowhistlog['title'] : print $rowhistlog['path'] ; ?></a>
                                </td>
                                <td width="15%" >
                                  <?php 
                                  if($rowhistlog['docstatid'] != null){?>
                                    <a href="../dcrrf/viewdcrrf.php?docstatid=<?php print $rowhistlog['docstatid'] ?>" target="_blank"  ><?php print $rowhistlog['docno']; ?></a>
                                  <?php
                                  }?>                               
                                </td>
                                <td width="10%" style="padding: 3px;"  >
                                  <?php
                                  if($rowhistlog['status'] == 'A'){
                                    print '<div style="width:10px; height:13px; background-color:green; float:left;" >&nbsp;</div> <div style="float:left;">&nbsp;Approve</div>';
                                  }else if($rowhistlog['status'] == 'P'){
                                    print '<div style="width:10px; height:13px; background-color:orange; float:left;" >&nbsp;</div> <div style="float:left;">&nbsp;Pending</div>';
                                  }?>
                                </td>                                 
                                <td align="center" >
                                    <input type="hidden" class="inpt_hl_name" value="<?php $rowhistlog['title'] != null ? print $rowhistlog['title'] : print $rowhistlog['path'] ; ?>"  >
                                    <input type="hidden" class="inpt_hlid" value="<?php print $rowhistlog['histlogid']; ?>"  >
                                    <input type="hidden" class="inpt_hl_stat" value="<?php print $rowhistlog['status']; ?>"  >
                                    <button type="button"class="btn btn-primary btn-sm btn_replace_hl" ><span class="glyphicon glyphicon-pencil" ></span></button>
                                    <button type="button"  onclick="delhlog(<?php print $rowhistlog['histlogid']; ?>)" class="btn btn-danger btn-sm" ><span class="glyphicon glyphicon-trash" ></span></button>
                                </td>
                            </tr>
                        <?php    
                        }
                        if(mysqli_num_rows($queryhistlog) == 0){?>
                            <tr>
                                <td colspan="4" style="color:red;" >&nbsp;No record found...</td>
                            </tr>  
                        <?php    
                        }?>    
                      </tbody>
                    </table>                      
                             
                <?php
                #}?>
            </div> 
            
            </form>
            
            <div id="divinterface" style="margin-top:10px; background:#ccc; border-radius:5px;" >
                <div><strong>Office to interface</strong></div>
                <div>
                    <table style="width: 100%;" >
                      <tr>
                        <td width="80%" >
                          <select id="slctoff" name="slctoff" style="width:100%; padding: 3px; " >
                              <?php 
                              $offid = $_SESSION['officeid'];
                              $queryoffice = mysqli_query($db," SELECT `officeID`, `officeName` FROM `tbl_office` WHERE `officeID` <> '$offid' ORDER BY `officeName` ASC ");
                              while($rowoffice = mysqli_fetch_array($queryoffice, MYSQLI_ASSOC)){?>
                                  <option value="<?php print $rowoffice['officeID'] ?>" offname = "<?php print $rowoffice['officeName']; ?>" ><?php print $rowoffice['officeName'] ?></option>
                              <?php
                              }?>
                          </select>                          

                        </td>
                        <td align="center" >
                            <button type="button" id="btn_slctoff" class="btn btn-primary btn-xs" ><span class="glyphicon glyphicon-plus" ></span> Add</button>
                        </td>
                      </tr>
                    </table>
                </div>    
                
                <div id="divofflist" style="margin-top:10px;" >
                    <form id="formofflist" enctype="application/x-www-form-urlencoded" method="post" >
                    <table style="width: 100%; border-collapse: collapse; " border="1" >
                        <tbody id="tbodlist" >
                            <?php
                            $qofflist = mysqli_query($db," SELECT 
                                `tbl_docaudience`.`audid`,
                                `tbl_docaudience`.`officeid`,
                                `tbl_office`.`officeName` 
                            FROM `tbl_docaudience`
                            INNER JOIN `tbl_office` ON `tbl_docaudience`.`officeid`= `tbl_office`.`officeID`
                            WHERE `tbl_docaudience`.`docid`='$docid'
                            ");
                            while($rowofflist = mysqli_fetch_array($qofflist, MYSQLI_ASSOC)){?>
                                <tr class="trofflist<?php print $rowofflist['audid']; ?>" >
                                    <td width="80%" ><input type="hidden" class="offlist" value="<?php print $rowofflist['officeid']; ?>" /><?php print $rowofflist['officeName']; ?></td>
                                    <td align="center" ><button type="button" class="btn btn-danger btn-sm" onclick="delofflist(<?php print $rowofflist['audid']; ?>)" ><span class="glyphicon glyphicon-trash" ></span></button></td>
                                </tr>
                            <?php    
                            }?>
                        </tbody>
                    </table>
                    </form>    
                </div> 
            </div>
           
            <div style="margin-top:10px;" >

                <button id="btn_cancel" type="button" class="btn btn-default btn-sm" ><span class="glyphicon glyphicon-chevron-left" ></span> Back</button>&nbsp;&nbsp;
                <button id="btn_upload" type="button" class="btn btn-primary btn-sm" ><span class="glyphicon glyphicon-floppy-disk" ></span> Update Details</button>

                <?php
                if($_SESSION['roleid'] == '1'){?>
                    <button id="btn_del" type="button" class="btn btn-danger btn-sm" ><span class="glyphicon glyphicon-trash" ></span> Delete</button>&nbsp;&nbsp;
                <?php
                }?>

            </div>
            
        </div>
        <?php include '../footer.php' ?>    
        </div>    
        
    </div>
    
    
    
    
    
    
    
<!-- Here is where either the file is replaced or added. For Overall file manipulation. Modal Action for the file only start-->
  <!-- Modal -->          
  <div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title" id="h4_mod_file_title" >Add File</h4>
        </div>
        <div class="modal-body" id="modContent" >
            <div>
            <form id="frm_uploadRFile" enctype="multipart/form-data" method="post" >
                <input type="hidden" name="rdocid" value="<?php print $docid; ?>" >
                <input type="hidden" name="file_id" id="file_id" >
                <table width="100%" style=" border-collapse:collapse;" cellpadding="0" cellspacing="0">
                    <tr>
                        <td width="20%" style="padding:5px;" >Title</td>
                        <td style="padding:5px;" ><input type="text" id="ftitle" name="ftitle" style="width: 100%;" ></td>
                    </tr> 
                    <tr>
                        <td width="20%" style="padding:5px;" >Status</td>
                        <td style="padding:5px;" >
                          <select name="slct_file_stat" id="slct_file_stat" style="padding:2px; width: 100%;" >
                              <option value="A"  >Approve</option>
                              <option value="P" selected >Pending</option>
                          </select>
                        </td>
                    </tr>                                        
                    <tr>
                        <td style="padding:5px;" id="mod_td_file" >File</td>
                        <td style="padding:5px;" ><input type="file" id="fattach" name="fattach" style="width: 100%;" ></td>
                    </tr>                    
                </table>
            </form>
            </div>
            <div style="margin-top:5px;" id="loadupload" align="center" ></div>
        </div>
        <div class="modal-footer">
          <button type="button" id="btn_uploadrfile" class="btn btn-primary btn-sm" ><span class="glyphicon glyphicon-floppy-disk" ></span> Save</button>  
          <button type="button" class="btn btn-default btn-sm " data-dismiss="modal"><span class="glyphicon glyphicon-remove" ></span> Close</button>
        </div>
      </div>
      
    </div>
  </div>
    <!-- Here is where either the file is replaced or added. For Overall file manipulation. Modal Action for the file only end-->    

  <div class="modal fade" id="myFormModal" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title" id="h4_mod_form_title" >Add Form</h4>
        </div>
        <div class="modal-body" id="modFormContent" >
            <div>
            <form id="frm_uploadFormFile" enctype="multipart/form-data" method="post" >
                <input type="hidden" name="formdocid" value="<?php print $docid; ?>" >
                <input type="hidden" name="form_id" id="form_id" />
                <table width="100%" style=" border-collapse:collapse;" cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="padding:5px;" >Title</td>
                        <td style="padding:5px;" >
                            <input type="text" id="formtitle" name="formtitle" style="border:1px solid #ccc; width:100%; " />                        
                        </td>
                    </tr> 
                    <tr>
                        <td width="20%" style="padding:5px;" >Status</td>
                        <td style="padding:5px;" >
                          <select name="slct_form_stat" id="slct_form_stat" style="padding:2px; width: 100%;" >
                              <option value="A"  >Approve</option>
                              <option value="P" selected >Pending</option>
                          </select>
                        </td>
                    </tr>                    
                    <tr>
                        <td style="padding:5px;" id="mod_td_form" >Form</td>
                        <td style="padding:5px;" ><input type="file" id="formattach" name="formattach" ></td>
                    </tr>                    
                </table>
            </form>
            </div>
            <div style="margin-top:5px;" id="loadfupload" align="center" ></div>
        </div>
        <div class="modal-footer">
          <button type="button" id="btn_uploadform" class="btn btn-primary btn-sm" ><span class="glyphicon glyphicon-floppy-disk" ></span> Save</button>  
          <button type="button" class="btn btn-default btn-sm" data-dismiss="modal"><span class="glyphicon glyphicon-remove" ></span> Close</button>
        </div>
      </div>
      
    </div>
  </div>
    
    
  <div class="modal fade bs-example-modal-lg" id="myFormTrailModal" role="dialog">
    <div class="modal-dialog modal-lg">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Update Forms</h4>
        </div>
        <div class="modal-body" id="modFormContent" >
            <div>
            <form id="frm_uploadFormTrail" enctype="multipart/form-data" method="post" >
                <input type="hidden" name="formtraildocid" value="<?php print $docid; ?>" >
                <input type="hidden" name="formtrailid" id="formtrailid" >
                <table width="100%" style=" border-collapse:collapse;" cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="padding:5px;" >Title</td>
                        <td style="padding:5px;" >
                            <input type="text" id="modformtitle" name="modformtitle" style="border:1px solid #ccc; width:100%; " />                        
                        </td>
                    </tr>                       
                    <tr>
                        <td style="padding:5px;" >File</td>
                        <td style="padding:5px;" ><input type="file" id="formtrailattach" name="formtrailattach" ></td>
                    </tr>                    
                </table>
            </form>
            </div>
            <div style="margin-top:5px;" id="loadftrailupload" align="center" ></div>
            <div id="divformtraillist" ></div>
        </div>
        <div class="modal-footer">
          <button type="button" id="btn_uploadformtrail" class="btn btn-default" >Update</button>  
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
      
    </div>
  </div>      
    

  <div class="modal fade" id="myHistLogModal" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title" id="h4_mod_hl_title" >Add Revision History File</h4>
        </div>
        <div class="modal-body" id="modFormContent" >
            <div>
            <form id="frm_uploadHistLogFile" enctype="multipart/form-data" method="post" >
                <input type="hidden" name="histlogdocid" value="<?php print $docid; ?>" >
                <input type="hidden" name="hl_id" id="hl_id" />
                <table width="100%" style=" border-collapse:collapse;" cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="padding:5px;" >Title</td>
                        <td style="padding:5px;" >
                            <input type="text" id="histlogtitle" name="histlogtitle" style="border:1px solid #ccc; width:100%; " />                        
                        </td>
                    </tr>
                    <tr>
                        <td width="20%" style="padding:5px;" >Status</td>
                        <td style="padding:5px;" >
                          <select name="slct_hl_stat" id="slct_hl_stat" style="padding:2px; width: 100%;" >
                              <option value="A"  >Approve</option>
                              <option value="P" selected >Pending</option>
                          </select>
                        </td>
                    </tr>                                            
                    <tr>
                        <td style="padding:5px;" id="mod_td_hl" >File</td>
                        <td style="padding:5px;" ><input type="file" id="histlogattach" name="histlogattach" ></td>
                    </tr>                    
                </table>
            </form>
            </div>
            <div style="margin-top:5px;" id="loadhlupload" align="center" ></div>
        </div>
        <div class="modal-footer">
          <button type="button" id="btn_uploadhistlog" class="btn btn-primary btn-sm" ><span class="glyphicon glyphicon-floppy-disk" ></span> Save</button>  
          <button type="button" class="btn btn-default btn-sm" data-dismiss="modal"><span class="glyphicon glyphicon-remove" ></span> Close</button>
        </div>
      </div>
      
    </div>
  </div>     
    
    
</body>
</html>
