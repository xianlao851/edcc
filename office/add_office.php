<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>e-DCC | Add Office</title>        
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
        window.open('office.php','_self');
    });
    
    $('#btn_addOffice').on("click", function(){
        var office = $('#office').val();
        var division = $('#division').val();
        //alert(office);
        if(isWhitespaceOrEmpty(office)){
            alert('Office Name is required!');
            $('#office').focus();
        }else{
            $.ajax({
               url: 'addOfficeExec.php',
               dataType : "text",
               cache : false,          
               type: "POST",
               data: {office:office, division:division} 
            }).done(function(response){
                //alert(response);
                alert('Office has been successfully added!');
                window.open('office.php','_self');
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
            <div style="color:#444; font-size:18px; " >Add Office</div>
            <div style="border-top:1px solid #CCC; border-bottom:1px solid #CCC; padding:20px 0px; " >
                <div style="" >
                    <div><strong>Office Name</strong></div>
                    <div><input type="text" id="office" style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px; " /></div>
                </div>
                <div style="margin-top:10px;" >
                    <div><strong>Division</strong></div>
                    <div>
                        <select id="division" style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px; ">
                            <?php
                            $queryDiv = mysqli_query($db," SELECT `deptID`, `deptName` FROM `tbl_division` ORDER BY `deptName` ASC ");
                            while($rowDiv = mysqli_fetch_array($queryDiv, MYSQLI_ASSOC)){?>
                                <option value="<?php print $rowDiv['deptID']; ?>" ><?php print $rowDiv['deptName']; ?></option>
                            <?php    
                            }?>
                        </select>
                    </div>
                </div>                
            </div>   
            <div style="margin-top:10px;" ><button id="btn_back" class="btn btn-default btn-sm" ><span class="glyphicon glyphicon-menu-left" ></span> Back</button>&nbsp;&nbsp;<button id="btn_addOffice" class="btn btn-primary btn-sm" ><span class="glyphicon glyphicon-plus" ></span> Add Office</button></div>        
        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div> 
      
</body>
</html>
