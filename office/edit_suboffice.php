<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>e-DCC | Edit Sub Office</title>      
<link rel="icon" href="../icons/mmmh.png">
    
<link rel="stylesheet"  href="../css/navigation_header.css" />      
<script type="text/javascript" src="../js/jquery-1.11.3.min.js"></script>

<script type="text/javascript"  src="../bootstrap/js/bootstrap.js"></script>
<link rel="stylesheet"  href="../bootstrap/css/bootstrap.css" />    
<link rel="stylesheet"  href="../css/pagination.css" />   
<link rel="stylesheet"  href="../css/list_table.css" /> 
<link rel="stylesheet"  href="../css/lower_nav.css" />   
    
<script type="text/javascript">
$(document).ready(function(){
    $('#btn_update').hide();
    $('button#btn_deactivate').hide();
    
    $('#btn_back').on("click", function(){
        window.open('sub_office.php','_self');
    });
    
    $('#btn_edit').on("click", function(){

        $('#office').prop('disabled', false);
        $('#suboffice').prop('disabled', false);
        $('input#gfp').prop('disabled', false);
        $('#btn_update').show();
        $('button#btn_deactivate').show();
        $('#btn_edit').hide();
    });
    

    $('button#btn_deactivate').on("click", function(){

        var conf_deact = confirm('Are you sure you want to deactivate office?');
        if(conf_deact == true){

            var suboffid = $('#suboffid').val();

            $.ajax({
               url: 'deactivateOfficeExec.php',
               dataType : "text",
               cache : false,          
               type: "POST",
               data: {suboffid:suboffid} 
            }).done(function(response){

                //alert(response);

                alert('Office has been successfully deactivated!');
                window.open('edit_suboffice.php?suboffid='+suboffid,'_self');
            });             
        }

    });

    $('button#btn_reactivate').on("click", function(){

        var conf_react = confirm('Are you sure you want to re-activate office?');
        if(conf_react == true){

            var suboffid = $('#suboffid').val();
            
            $.ajax({
               url: 'reactivateOfficeExec.php',
               dataType : "text",
               cache : false,          
               type: "POST",
               data: {suboffid:suboffid} 
            }).done(function(response){

                //alert(response);

                alert('Office has been successfully re-activated!');
                window.open('edit_suboffice.php?suboffid='+suboffid,'_self');
            });             
        }

    });


    $('#btn_update').on("click", function(){

        var suboffid = $('#suboffid').val();
        var suboffice = $('#suboffice').val();

        //alert(division);
        
        if(isWhitespaceOrEmpty(suboffice)){
            alert('Sub Office Name is required!');
            $('#suboffice').focus();
        }else{

            var form_office = $('form#form_office').serialize();

            $.ajax({
               url: 'updateSubOfficeExec.php',
               dataType : "text",
               cache : false,          
               type: "POST",
               data: form_office,
            }).done(function(response){
                alert('Office has been successfully updated!');
                window.open('edit_suboffice.php?suboffid='+suboffid,'_self');
            });            
        }
    });
});
function isWhitespaceOrEmpty(text) {
   return !/[^\s]/.test(text);
}       
</script>      
</head>

    
<body style="margin:0; padding:0; font-family:Arial; font-size:12px; background:#F5F5F5; " >
    
    
    <div class="mainPanel" style="width:100%;" >
        <?php 
        include '../header2.php'; 
        include '../connect.php';
        extract($_GET);
        ?>
        <div style="width:70%; margin:0 auto; " >
        <div class="contentPanel" style="margin-top:3px; padding:10px; border:1px solid #ccc; background:#fff; ">


            <form id="form_office" enctype="application/x-www-form-urlencoded" method="post" autocomplete="off"  > 

                <input type="hidden" id="suboffid" name="suboffid" value="<?php print $suboffid; ?>" />
                <?php
                $queryOffice = mysqli_query($db," SELECT `suboffid`,`offid`, `suboffdesc`, `google_forms_path`, `status` FROM `tbl_sub_office` WHERE `suboffid` = '$suboffid' ");
                $resultOffice = mysqli_fetch_array($queryOffice, MYSQLI_ASSOC);
                $offid  = $resultOffice['offid'];
                $gfp    =  $resultOffice['google_forms_path'];
                $status = $resultOffice['status'];
                ?>
                <div style="color:#444; font-size:18px; " >Sub Office</div>
                <div style="border-top:1px solid #CCC; border-bottom:1px solid #CCC; padding:20px 0px; " >

                    <div >
                        <div><strong>Office</strong></div>
                        <div>
                            <select id="office" name="offid" style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px; " disabled >
                                <?php
                                $queryOff = mysqli_query($db," SELECT `officeID`, `officeName` FROM `tbl_office` ORDER BY `officeName` ASC ");
                                while($rowOff = mysqli_fetch_array($queryOff, MYSQLI_ASSOC)){?>
                                    <option value="<?php print $rowOff['officeID']; ?>" <?php $rowOff['officeID']==$offid ? print 'selected' : '';  ?> >
                                        <?php print $rowOff['officeName']; ?></option>
                                <?php    
                                }?>
                            </select>
                        </div>
                    </div>  

                    <div style="margin-top:10px;"  >
                        <div><strong>Branch Office Name</strong></div>
                        <div><input type="text" id="suboffice" name="suboffname" value="<?php print $resultOffice['suboffdesc']; ?>" style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px; " disabled /></div>
                    </div> 

                    <div style="margin-top:10px;" >
                        <div><strong>Google Foms Path</strong></div>
                        <div><input type="text" id="gfp" name="gfp" value="<?php print $gfp; ?>" style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px; " disabled /></div>
                    </div> 

                    <?php
                    $qdoc =  mysqli_query($db," SELECT `docid` FROM `tbl_document` WHERE `status` = 'A' AND `suboffid` = '$suboffid' ");
                    if(mysqli_num_rows($qdoc) > 0){?>
                        <div style="margin-top: 10px; color: orange; font-size: 15px; " >This branch office have existing uploaded policies.</div>
                    <?php
                    }?>

                </div>   

            </form>

            <div style="margin-top:10px;" >
                <button id="btn_back" class="btn btn-default btn-sm" ><span class="glyphicon glyphicon-menu-left" ></span> Back</button>
                <?php
                if($status == 'A'){?>

                    <button id="btn_edit" class="btn btn-primary btn-sm"><span class="glyphicon glyphicon-pencil" ></span> Edit</button>
                    <button id="btn_update" class="btn btn-primary btn-sm" ><span class="glyphicon glyphicon-floppy-disk" ></span> Update</button>
                    <button id="btn_deactivate" class="btn btn-danger btn-sm"><span class="glyphicon glyphicon-ban-circle" ></span> Deactivate</button>

                <?php
                }else{
                    print '<button id="btn_reactivate" class="btn btn-success btn-sm"><span class="glyphicon glyphicon-ok" ></span> Reactivate</button>';
                }
                ?>

            </div>         
        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div> 
      
</body>
</html>
