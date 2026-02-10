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

<!--Date Picker-->
<link rel="stylesheet" href="../plug_ins/jquery/development-bundle/themes/base/jquery.ui.all.css">
<script src="../plug_ins/jquery/development-bundle/ui/jquery.ui.core.js"></script>
<script src="../plug_ins/jquery/development-bundle/ui/jquery.ui.widget.js"></script>
<script src="../plug_ins/jquery/development-bundle/ui/jquery.ui.datepicker.js"></script>   

    
<script type="text/javascript" >
$(document).ready(function(){

    $("#mod_effdate").datepicker({ changeMonth:true, changeYear:true, dateFormat:"yy-mm-dd" }); 

    $('.viewdocdet').on('click', function(){

        docid = $(this).attr('docid');

        objsource  = $(this).parent().parent();
        doccode    = objsource.find('td.tdcode').text();
        doctitle   = objsource.find('td.tdtitle').text();
        docrev     = objsource.find('td.tdrev').text();
        doceffdate = objsource.find('td.tddate').text();

        modmlist = $('#mod_masterlist');

        modmlist.find('#moddocid').val(docid);
        modmlist.find('#mod_code').val(doccode);
        modmlist.find('#mod_doctitle').val(doctitle);
        modmlist.find('#mod_effdate').val(doceffdate);
        modmlist.find('#mod_docrev').val(docrev);

        modmlist.modal('show');

    });


    $('#mod_saveid').on('click', function(){

        offid          = $('#offid').val();
        offname         = $('#offname').val(); 
        moddocid       = $('#moddocid').val();
        moddoceffdate  = $('#mod_effdate').val();
        moddocrev      =  $('#mod_docrev').val();

        $.ajax({
            type: "POST",
            cache : false,
            url: 'savemasterlist.php',
            data: { moddocid:moddocid, moddoceffdate:moddoceffdate, moddocrev:moddocrev },                    
            dataType:"html",
               beforeSend: function(){
                  $(this).button('loading');  
                }                     
        }).done(function(response){
            //alert(response);
            modmlist.modal('hide');
            alert('Masterlist has been updated!');
            window.open('contentview.php?offid='+offid+'&offname='+offname,'_self');
          
        });
        

    });
 
    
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
            
            <div>
                
               <input type="hidden" id="offid" = value="<?php print $offid; ?>" />
               <input type="hidden" id="offname" = value="<?php print $offname; ?>" />
               <div style="border-bottom:1px solid;" ><strong><?php print strtoupper($offname).' MASTERLIST'; ?></strong></div>
                <div style="padding:5px;" >
                    
                    <?php
                    $qdoc = mysqli_query($db, "
                            SELECT 
                                `tbl_document`.`docid`, 
                                `tbl_document`.`doctypeid`, 
                                `tbl_document`.`title`, 
                                `tbl_document`.`code`,
                                (SELECT `masterid` FROM `tbl_masterlistlog` WHERE `tbl_masterlistlog`.`docid` = `tbl_document`.`docid` ORDER BY `created_at` DESC LIMIT 1 ) AS `masterid`,
                                (SELECT `revision` FROM `tbl_masterlistlog` WHERE `tbl_masterlistlog`.`docid` = `tbl_document`.`docid` ORDER BY `created_at` DESC LIMIT 1 ) AS `revision`,
                                (SELECT DATE_FORMAT(`effectdate`,'%Y-%m-%d') FROM `tbl_masterlistlog` WHERE `tbl_masterlistlog`.`docid` = `tbl_document`.`docid` ORDER BY `created_at` DESC LIMIT 1  ) AS `effectdate`
                            FROM `tbl_document` 
                            WHERE `tbl_document`.`officeid` = '$offid' AND  `tbl_document`.`status` = 'A' ORDER BY `tbl_document`.`code` ASC ")
                    ?>
                    <table>
                        <thead>
                            <th width="20%">Code</th>
                            <th width="58%">Title</th>
                            <th width="10%">Effectivity Date</th>
                            <th width="8%">Revision</th>
                            <th width="4%">&nbsp;</th>
                        </thead>
                        <?php
                        while($rowqdoc = mysqli_fetch_array($qdoc, MYSQLI_ASSOC)){?>

                            <tr>
                                <td class="tdcode" ><?php print $rowqdoc['code']; ?></td>
                                <td class="tdtitle" ><?php print $rowqdoc['title']; ?></td>
                                <td class="tddate" ><?php $rowqdoc['masterid']!=null ? print $rowqdoc['effectdate']:'';?></td>
                                <td class="tdrev" ><?php $rowqdoc['masterid']!=null ? print $rowqdoc['revision']:'';?></td>
                                <td><a href="#" class="viewdocdet" docid ="<?php print $rowqdoc['docid'];?>" >view</a></td>
                            </tr>
                        <?php    
                        }

                        if(mysqli_num_rows($qdoc) == 0){
                            print "

                                <tr>
                                    <td colspan='5' style='color:red;' >No record found...</td>
                                </tr>

                            ";
                        }
                        ?>
                        <tbody>
                            
                        </tbody>
                    </table>


                </div>
            </div>

        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div>    
</body>



<div class="modal fade" id="mod_masterlist" tabindex="-1" role="dialog" aria-labelledby="modalCourseWard"
     aria-hidden="true"
     style="display: none;">

  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="header no-margin"><span class="header">Masterlist</span>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </h4>
      </div>

      <div class="modal-body">
        
        <div class="form-group">
          <input type="hidden" id="moddocid" >
          <label class="control-label" for="mod_code">Code</label>
          <input type="text" class="form-control" id="mod_code" readonly="true">
          <span class="glyphicon glyphicon-remove form-control-feedback hide"  ></span>
        </div>

        <div class="form-group " >
          <label class="control-label" for="mod_doctitle">Title</label>
          <textarea class="form-control" id="mod_doctitle" readonly="true"></textarea>
          <span class="glyphicon glyphicon-remove form-control-feedback hide" ></span>
        </div>

        <div class="form-group " >
         
          <label class="control-label" for="mod_effdate">Effectivity Date</label>
          <input type="text" class="form-control" id="mod_effdate" >
        
          <span class="glyphicon glyphicon-remove form-control-feedback hide" ></span>
        </div>

        <div class="form-group" >
       
          <label class="control-label" for="mod_docrev">No. of Revision</label>
          <input type="text" class="form-control" id="mod_docrev" >
        
          <span class="glyphicon glyphicon-remove form-control-feedback hide" ></span>
        </div>        

      </div>

      <div class="modal-footer">
        <a type="button" class="btn btn-primary" id="mod_saveid" data-loading-text="Saving..." >Save</a>
      </div>
    </div>  <!-- /.modal-content -->

  </div> <!-- /.modal-dialog -->
</div><!-- /.modalCourseWard -->  
</html>
