<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>E-DCC | View Details</title>
<link rel="icon" href="../icons/mmmh.png">

<script type="text/javascript"  src="../bootstrap/js/bootstrap.js"></script>
<link rel="stylesheet"  href="../bootstrap/css/bootstrap.css" />    
<link rel="stylesheet"  href="../css/pagination.css" />      
<link rel="stylesheet"  href="../css/lower_nav.css" />    
    
<?php
include '../connect.php';
extract($_GET);

$userid = $_SESSION['userid'];
$quser  = mysqli_query($db," SELECT CONCAT(`fname`,' ',`mname`,' ',`lname`) AS `user_fullname` FROM `tbl_user` WHERE `userid` = '$userid' ");
$ruser  = mysqli_fetch_array($quser, MYSQLI_ASSOC);
$user_fullname = $ruser['user_fullname'];

$queryDoc = mysqli_query($db," SELECT * FROM `tbl_document_filehisto` WHERE `filehistid` = '$filehistid' ");
$resultDoc = mysqli_fetch_array($queryDoc, MYSQLI_ASSOC);
    
$docid = $resultDoc['docid'];    
$qdoccode = mysqli_query($db," SELECT `filename`,`code` FROM `tbl_document` WHERE `docid` = '$docid' ");
$resultdoccode = mysqli_fetch_array($qdoccode, MYSQLI_ASSOC);

$activitymessage = "Viewed Form ".$resultdoccode['filename']." under ".$resultdoccode['code'];
$userid          = $_SESSION['userid'];
$qaudtrail       = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userid', NOW()) ");      
?>    


<script type="text/javascript" src="../js/jquery-1.11.3.min.js"></script>
<script src="../PDFObject-master/pdfobject.js"></script>
<script type="text/javascript">
$(document).ready(function(){

	PDFObject.embed("../files/<?php print $resultDoc['filename']; ?>", "#viewpdfFile");

    $('button#btn_file_add_rem').on('click', function(){

        var fileid       = $('input#fileid').val();
        var file_fullname = $('input#file_fullname').val();
        var file_remarks  = $('textarea#file_remarks').val();

        var frm_update_docstat = $('form#frm_update_docstat').serialize();

        if(isWhitespaceOrEmpty(file_fullname)){
        	alert('Name is required!');
        	$('input#file_fullname').focus();
        }else if(isWhitespaceOrEmpty(file_remarks)){
        	alert('Remarks is required!');
        	$('textarea#file_remarks').focus();
        }else{

	        $.ajax({
	            type: "POST",
	            cache : false,           
	            url: 'update_file_remarks_exec.php',
	            data: frm_update_docstat,
	            dataType:"text"
	        }).done(function(response){
	          
	                alert('Remarks succesfully added!');

	        		/*$('#tbodfile_rem').append('<tr><td><input type="hidden" name="fl_fileid[]" value="'+fileid+'" /><input type="text" name="flname[]" class="flname" value="'+file_fullname+'" style="width:100%;"  /></td><td><textarea name="flremarks[]" class="flremarks" rows="1" style="width:100%;" >'+file_remarks+'</textarea></td><td align="center"><button type="button" class="btn btn-danger btn-xs del_file_rem" > <span class="glyphicon glyphicon-trash" ></span></button></td></tr>');

	        		$('textarea#file_remarks').val('');
	                */
	                window.open(window.location.href,'_self');   

	        });

        }

        
    });

});

function btn_rmv_fl_rem(file_rem_id){
    
    var con_rmv_fl = confirm("Are you sure you want to delete remarks?\nThis will be permanently deleted.");
    if(con_rmv_fl == true){
        
        $.ajax({
           url: 'del_fl_remarks_exec.php',
           dataType : "html",
           cache : false,        
           type: "POST",
           data: {file_rem_id:file_rem_id},  
        }).done(function(response){
            //alert(response);
            alert("Remarks successfully deleted!");
            window.open(window.location.href,'_self'); 
            
        });        
        

    }

} 


function isWhitespaceOrEmpty(text) {
   return !/[^\s]/.test(text);
}  
</script>
        
</head>
<style>
.pdfobject-container { height: 1000px; width:100%; }
.pdfobject { border: 1px solid #ccc; }  
</style>
    
<body style="margin:0; padding:0; font-family:Arial; font-size:12px; background:#F5F5F5; " >
    <div class="mainPanel" style="width:100%;" >
    	<div style="float:left; width: 70%;" >
        	<div style="height:45px; background:#545556; z-index:1; position:relative; width:98.4%; " >&nbsp;</div>
        	<div id="viewpdfFile" style="z-index:100; margin-top:-46px;"></div>
        </div> 
        <div style="float:right; width:30%; padding: 3px; " >
        	
        	<div style="font-size:16px;" ><strong>File Remarks</strong></div>
        	<form id="frm_update_docstat" enctype="application/x-www-form-urlencoded" method="post" autocomplete="off" >
        		<input type="hidden" name="docstatid" value="<?php print $docstatid; ?>" />
        		<input type="hidden" id="fileid" name="fileid" value="<?php print $filehistid; ?>" />

	            <table style="border-collapse: collapse;" border="1" width="100%" >
	                <tr>
	                    <td width="30%" style="background: #e3e3e3;" >Name</td>
	                    <td width="60%" style="background: #e3e3e3;" >Remarks</td>
	                    <td width="10%" style="background: #e3e3e3;" >&nbsp;</td>
	                </tr>    
	                <tbody id="tbodfile_rem" >

	                    <?php       
	                    $q_file_remarks = mysqli_query($db," SELECT `file_rem_id`, `fullname`, `remarks`, `created_by` FROM `tbl_doc_file_remarks` WHERE `docstatid` = '$docstatid' AND `status` = 'A' ");
	                    if(mysqli_num_rows($q_file_remarks) > 0){
	                        while($r_file_remarks = mysqli_fetch_array($q_file_remarks, MYSQLI_ASSOC)){

	                            $file_rem_id   = $r_file_remarks['file_rem_id'];
	                            $file_fullname = $r_file_remarks['fullname'];
	                            $file_remarks  = $r_file_remarks['remarks'];
	                            

	                            if($r_file_remarks['created_by'] == $userid ){?>

	                                <tr>
	                                    <td><input style="width: 100%;" type="text" name="upd_flname[]" class="flname" value="<?php print $file_fullname; ?>" /></td>
	                                    <td><textarea style="width: 100%;"  name="upd_flremarks[]" class="flremarks" rows="1"  ><?php print $file_remarks; ?></textarea></td>
	                                    <td align="center" ><input type="hidden" name="file_rem_id[]" value="<?php print $file_rem_id; ?>" /><button type="button" class="btn btn-danger btn-xs" onclick="btn_rmv_fl_rem(<?php print $file_rem_id; ?>)"  ><span class="glyphicon glyphicon-trash" ></span></button></td>
	                                </tr>

	                            <?php
	                            }else{?>

	                                <tr>
	                                    <td><?php print $file_fullname; ?></td>
	                                    <td><?php print $file_remarks; ?></td>
	                                    <td align="center" >&nbsp;</td>
	                                </tr>

	                            <?php
	                            }
	                            
	                        }
	               
	                    }?>

	                </tbody>
	                <tfoot>
	                    <tr>
	                        <td><input type="text" style="width: 100%;"  id="file_fullname" name="file_fullname" class="flname" value="<?php print $user_fullname; ?>" /></td>
	                        <td><textarea style="width: 100%;"  id="file_remarks" name="file_remarks" class="flremarks" rows="1"  ></textarea></td>
	                        <td align="right"  style="padding:2px;" ><button type="button" id="btn_file_add_rem" fileid="<?php print $filehistid; ?>" class="btn btn-primary btn-xs"  ><span class="glyphicon glyphicon-floppy-disk" ></span> Save</button></td>
	                    </tr> 
	                </tfoot> 
	            </table>

        	</form>

        </div> 
        <div style="clear:both;" ></div>	
    </div>    
</body>
</html>
