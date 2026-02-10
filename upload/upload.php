<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>e-DCC | Upload File</title>
<link rel="icon" href="../icons/mmmh.png">
<link rel="stylesheet"  href="../css/navigation_header.css" />        
<script type="text/javascript" src="../js/jquery-1.11.3.min.js"></script>
    
<script type="text/javascript"  src="../bootstrap/js/bootstrap.js"></script>
<link rel="stylesheet"  href="../bootstrap/css/bootstrap.css" />    
<link rel="stylesheet"  href="../css/pagination.css" />   
<link rel="stylesheet"  href="../css/lower_nav.css" />  
    
<script type="text/javascript">
$(document).ready(function(){
var divID = 0;  
    
    $('#btn_back').on("click", function(){
        window.open('../home/','_self');
    });
    
    $('#btn_upload').on("click", function(){
        
        var form_data = new FormData($('#frm_uploadFile')[0]);
        var title = $('#title').val();
        var category = $('#category').val();
        var code = $('#code').val();
        var keywordss = $('#keywordss').val();
        var aut = $('#aut').val();
        var orig = $('select#orig').val();
        //alert(form_data);
        
        //var frm_offlist = $('#frm_offlist').serialize();
        
        if(isWhitespaceOrEmpty(title)){
            alert('Title is required!');
            $('#title').focus(); 
        }else if(isWhitespaceOrEmpty(category)){
            alert('Category is required!');
            $('#category').focus(); 
        }else if(isWhitespaceOrEmpty(code)){
            alert('Code is required!');
            $('#code').focus();             
        }else if(isWhitespaceOrEmpty(aut)){
			  alert('Author(s) is required!');
        }else if(orig == '0'){
              alert('Originator is required!');              
		}else{

            $("input[name^='offid']").each(function() {
                //console.log($(this).val());
                //alert($(this).val());
                form_data.append('offid[]', $(this).val());
            });            
            //console.log(form_data);
            //alert(form_data.get('offid'));
            
            $.ajax({
               url: 'uploadAttachment.php',
               dataType : "text",
               cache : false,
               contentType: false,
               processData: false,            
               type: "POST",
               data: form_data,
               beforeSend: function(){
                  //setting a timeout
                  $('#loadhere').html('<div><img src="../gif/load.gif" /></div>');  
                }    
            }).done(function(response){
                alert(response);
                window.open('../home/','_self');
            });
            
        }
        
     }); 
    
     $('#btn_addaut').on("click", function(){
         if($('#aut').val() == '' || $('#aut').val() == ' '){
             alert('Author is required!');
             $('#aut').focus();
         }else{
             divID++;
             $('#authors').append('<div class="diccl'+divID+'" ><input type="hidden" name="autid[]" value="'+$('#aut').val()+'" />'+$('#aut').val()+'</div>');
             
         }
     });
    

    $('#divinterface').hide();
    $('#doctype').on("change", function(){
        //alert($(this).val());
        if(parseInt($(this).val()) == 3){
            $('#divinterface').show();
        }else{
            $('#divinterface').hide();
            //$('#divinterface').html('');

        }
    });

    $('#btn_slctoff').on("click", function(){
        var offid = parseInt($('#slctoff').val());
        var offname = $('option:selected', '#slctoff').attr('offname');
        //alert(offname);
        var checkdup = 0;
        
        $(".offlist").each(function(){
            
            if(parseInt($(this).val()) == offid){
                checkdup++;
            }
        });
        
        if(checkdup != 0){
            alert("Office already on the list. Please select another.");
        }else{
            divID++;
            $('#tbodlist').append('<tr class="diccl'+divID+'" ><td width="300" ><input type="hidden" class="offlist" name="offid[]" value="'+offid+'" />'+offname+'</td><td><a onclick="deloff('+divID+')" style="color:red; cursor:pointer;">delete</a></td></tr>');
        }
    });
    


    /*
    $(document).on('change', '.btn-file :file', function() {
      var input = $(this),
          numFiles = input.get(0).files ? input.get(0).files.length : 1,
          label = input.val().replace(/\\/g, '/').replace(/.*\//, '');
      input.trigger('fileselect', [numFiles, label]);
    });    
    $('.btn-file :file').on('fileselect', function(event, numFiles, label) {
        
        var input = $(this).parents('.input-group').find(':text'),
            log = numFiles > 1 ? numFiles + ' files selected' : label;
        
        if( input.length ) {
            input.val(log);
        } else {
            if( log ) alert(log);
        }
        
    }); 
    */
    
});
function deloff(idval){
    $('.diccl'+idval).hide();
    $('.diccl'+idval).html('');
    var condel = confirm('Are you sure you want to delete office?');
    //alert(idval);
}    
    
function isWhitespaceOrEmpty(text) {
   return !/[^\s]/.test(text);
}    
</script>       
</head>

    
<body style="margin:0; padding:0; font-family:Arial; font-size:12px; background:#F5F5F5; " >
    
    <div class="mainPanel" style="width:100%;" >
        <?php 
        include '../header3.php'; 
        include '../connect.php'
        ?>
        <div style="width:70%; margin:0 auto; " >
        <div class="contentPanel" style="margin-top:3px; padding:20px; border:1px solid #ccc; background:#fff; ">
            <div style="color:#444; font-size:18px; " >
                <div style="float:left;" >Upload File</div>
                <div style="float:left; margin-left:3px; " >
                    <div style="float:left; margin-left:5px; " id="loadhere" ></div>
                </div>
                <div style="clear:both;" ></div>
            </div>
            <form id="frm_uploadFile" enctype="multipart/form-data" method="post" >
                
            <div style="border-top:1px solid #CCC;  padding:10px 0px;  " >
                
                
                <div style="padding:10px; background:#ccc; border-radius:5px; " >
                <div style="" >
                    <div><strong>Title</strong><label style="color:red;" >*</label></div>
                    <div><input type="text" id="title" name="title" style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px; " /></div>
                </div>
                <div style="margin-top:10px;" >
                    <div><strong>Category</strong><label style="color:red;" >*</label></div>
                    <div><input type="text" id="category" name="category" style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px; " /></div>
                </div>
                <div style="margin-top:10px;" >
                    <div><strong>Code</strong><label style="color:red;" >*</label></div>
                    <div><input type="text" id="code" name="code" style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px; " /></div>
                </div>
                <div style="margin-top:10px;" >
                    <div><strong>Keywords</strong></div>
                    <div><textarea rows="5" id="keywordss" name="keywordss" style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px; "></textarea></div>
                </div>
                <div style="margin-top:10px;" >
                    <div><strong>Author(s)</strong><label style="color:red;" >*</label></div>
                    <form id="frm_aut" enctype="application/x-www-form-urlencoded" method="post">
                    <div id="authors" >
                    </div>
                    </form>
                    <div><input type="text" id="aut" name="aut" style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px; " /></div>
                    <!--
                    <div align="right" style="margin-top:5px;" ><button id="btn_addaut" >Add Author</button></div>-->
                </div>

                <div style="margin-top:10px;" >
                    <div><strong>Originator</strong><label style="color:red;" >*</label></div>
                    <div>
                        <select name="orig" id="orig" style="border:1px solid #ccc; width:100%; padding:5px; border-radius:2px; ">
                            <option value="0" >--Select Originator--</option>
                            <?php
                            $qoffice = mysqli_query($db," SELECT `officeID`, `officeName` FROM `tbl_office` ORDER BY `officeName` ASC ");
                            while($rowoff = mysqli_fetch_array($qoffice, MYSQLI_ASSOC)){?>
                                <option value="<?php print $rowoff['officeID']; ?>"><?php print $rowoff['officeName']; ?></option>
                            <?php    
                            }?>
                        </select>
                    </div>
                </div>

                <div style="margin-top:10px;" >
                    <div><strong>File</strong><label style="color:red;" >*</label></div>
                    <div><input type="file" id="attachment" name="attachment" ></div>
                       
                </div>
                </div>
                
                
                <div style="margin-top:10px; padding:10px; background:#ccc; border-radius:5px;" >
                    <div><strong>Form</strong></div>
                    <div style="margin-top:5px;" ><input type="text" id="formtitle" name="formtitle" placeholder="Title" style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px; " /></div>
                    <div style="margin-top:3px;"><input type="file" id="attachform" name="attachform" ></div>  
                </div>
                
                
                <div style="margin-top:10px; padding:10px; background:#ccc; border-radius:5px;" >
                    <div><strong>Revision History</strong></div>
                    <div style="margin-top:5px;"><input type="text" id="revhistitle" name="revhistitle" placeholder="Title" style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px; " /></div>
                    <div style="margin-top:3px;" ><input type="file" id="attachhisto" name="attachhisto" ></div>
                </div> 
                
                <div style="margin-top:10px; padding:10px; background:#ccc; border-radius:5px;" >
                    <div><strong>Document Type</strong></div>
                    <div>
                        <select id="doctype" name="doctype" >
                            <?php
                            $querydoctype = mysqli_query($db, "SELECT `doctypeid`, `doctypename` FROM `tbl_doctype`");
                            while($rowdoctype = mysqli_fetch_array($querydoctype, MYSQLI_ASSOC)){?>
                                <option value="<?php print $rowdoctype['doctypeid']; ?>" <?php $rowdoctype['doctypeid'] == 4 ? print 'selected':''; ?> ><?php print $rowdoctype['doctypename']; ?></option>
                            <?php    
                            }?>
                        </select>
                    </div>                    
                </div>
                
            </div>
                
            <div id="divinterface" style=" padding:10px; background:#ccc; border-radius:5px;" >
                <div><strong>Select Office to interface</strong></div>
                <div>
                    <select id="slctoff" name="slctoff" style="width:300px;" >
                        <?php 
                        $offid = $_SESSION['officeid'];
                        $queryoffice = mysqli_query($db," SELECT `officeID`, `officeName` FROM `tbl_office` WHERE `officeID` <> '$offid' ORDER BY `officeName` ASC ");
                        while($rowoffice = mysqli_fetch_array($queryoffice, MYSQLI_ASSOC)){?>
                            <option value="<?php print $rowoffice['officeID'] ?>" offname = "<?php print $rowoffice['officeName']; ?>" ><?php print $rowoffice['officeName'] ?></option>
                        <?php
                        }?>
                    </select>
                    <button id="btn_slctoff" >Select</button>
                </div>    
                
                <div id="divofflist" style="margin-top:10px;" >
                    <table>
                        <tbody id="tbodlist" >
                        </tbody>
                    </table>
                </div> 
            </div>
            
           </form>
            
            <div style="margin-top:20px;" >
                <button id="btn_back" class="btn btn-default btn-sm" ><span class="glyphicon glyphicon-menu-left" ></span>Back</button>&nbsp;&nbsp;<button id="btn_upload" class="btn btn-primary btn-sm" ><span class="glyphicon glyphicon-floppy-disk" ></span>Upload File</button>
            </div> 
        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div> 
     
</body>
</html>
