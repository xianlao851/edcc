<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>e-DCC | Add Sub Office</title>        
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
    $('#btn_back').on("click", function(){
        window.open('sub_office.php','_self');
    });
    
    $('#btn_addSubOffice').on("click", function(){
        var suboffice = $('#suboffice').val();
        var office = $('#office').val();
        //alert(office);
        if(isWhitespaceOrEmpty(suboffice)){
            alert('Sub Office Name is required!');
            $('#suboffice').focus();
        }else{
            $.ajax({
               url: 'addSubOfficeExec.php',
               dataType : "text",
               cache : false,          
               type: "POST",
               data: {suboffice:suboffice, office:office} 
            }).done(function(response){
                //alert(response);
                alert('Sub Office has been successfully added!');
                window.open('sub_office.php','_self');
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
        include '../header3.php'; 
        include '../connect.php';
        ?>
        <div style="width:70%; margin:0 auto; " >
        <div class="contentPanel" style="margin-top:3px; padding:10px; border:1px solid #ccc; background:#fff; ">
            <div style="color:#444; font-size:18px; " >Add Sub Office</div>
            <div style="border-top:1px solid #CCC; border-bottom:1px solid #CCC; padding:20px 0px; " >
                <div style="" >
                    <div><strong>Sub Office Name</strong></div>
                    <div><input type="text" id="suboffice" style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px; " /></div>
                </div>
                <div style="margin-top:10px;" >
                    <div><strong>Office</strong></div>
                    <div>
                        <select id="office" style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px; ">
                            <?php
                            $queryOffice = mysqli_query($db," SELECT `officeID`, `officeName` FROM `tbl_office` ORDER BY `officeName` ASC ");
                            while($rowOffice = mysqli_fetch_array($queryOffice, MYSQLI_ASSOC)){?>
                                <option value="<?php print $rowOffice['officeID']; ?>" ><?php print $rowOffice['officeName']; ?></option>
                            <?php    
                            }?>
                        </select>
                    </div>
                </div>                
            </div>   
            <div style="margin-top:10px;" ><button id="btn_back" class="btn btn-default btn-sm" ><span class="glyphicon glyphicon-menu-left" ></span> Back</button>&nbsp;&nbsp;<button id="btn_addSubOffice" class="btn btn-primary btn-sm" ><span class="glyphicon glyphicon-plus" ></span> Add Sub Office</button></div>        
        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div> 
      
</body>
</html>
