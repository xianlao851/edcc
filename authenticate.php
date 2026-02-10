<?php
session_start();
if(isset($_SESSION['userid'])){
header("Location: ".$_SESSION['location']);
}

extract($_POST);

if(!isset($username) && !isset($password)){
	print "Access denied! You don't have permission to access this page.";	
}else{
	
include 'connect.php';

$uname = mysqli_real_escape_string($db,$username);
$pword = mysqli_real_escape_string($db,$password);
$errMsg = 'Account does not exist! Login Failed!';    

$sql_accountDetails = "SELECT * FROM `tbl_user` WHERE `username` = '$uname' ";
$getAccountDetails = mysqli_query($db,$sql_accountDetails);
$result = mysqli_fetch_array($getAccountDetails,MYSQLI_ASSOC);
$countResult = mysqli_num_rows($getAccountDetails);

if($result){
    if($countResult == 0){
        $errMsg = "Login Failed!";

    }else{
        $hash = $result['password'];
        if (password_verify($pword, $hash)) {

            $_SESSION['userid'] = $result['userid'];
            $_SESSION['roleid'] = $result['roleid'];
            $_SESSION['dcc_role_id'] = $result['dcc_role_id'];
            $_SESSION['officeid'] = $result['officeid'];
            $_SESSION['fname'] = $result['fname'];  
            $_SESSION['mname'] = $result['mname']; 
            $_SESSION['lname'] = $result['lname'];
            
            $useroffid     =  $result['officeid'];
            $quseroffice   = mysqli_query($db, "
                SELECT 
                    `tbl_office`.`officeName`, 
                    `tbl_division`.`deptID`
                FROM `tbl_office`
                INNER JOIN `tbl_division` ON `tbl_office`.`deptID` = `tbl_division`.`deptID` 
                WHERE `tbl_office`.`officeID` = '$useroffid'");
            $resultoffname = mysqli_fetch_array($quseroffice, MYSQLI_ASSOC);
            $_SESSION['useroffice'] = $resultoffname ['officeName'];
            $_SESSION['deptid'] = $resultoffname['deptID'];
            $roleid = $result['roleid'];


            //$Permission = mysqli_query($db, " SELECT * FROM `tbl_permission` WHERE `roleID` = '$roleID' ");
            //$resultPermission = mysqli_fetch_array($Permission, MYSQLI_ASSOC); 

            if($_SESSION['roleid'] == 1)
            $_SESSION['location'] = "admin/";
            else
            $_SESSION['location'] = "home/";	
            
            header("Location: ".$_SESSION['location']);
            
            $activitymessage = "Log-in";
            $userid = $result['userid'];
            $qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userid', NOW()) ");

            $qdccmemrole =  mysqli_query($db, " SELECT `dccmemid`,`dcc_role_id` FROM `tbl_dccmembers` WHERE `userid` = '$userid' ");
            
            if(mysqli_num_rows($qdccmemrole) > 0){
                $rdccmemrole = mysqli_fetch_array($qdccmemrole, MYSQLI_ASSOC);
                $_SESSION['dccmemid'] = $rdccmemrole['dccmemid'];
                $_SESSION['dccroleid'] = $rdccmemrole['dcc_role_id'];
            }
            
            
        }else{
            $errMsg = 'Invalid password...';
        }			
    }
}
}?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>e-DCC</title>
<link rel="icon" href="icons/mmmh.png">   
<script type="text/javascript" src="js/jquery-1.11.3.min.js"></script>
<script type="text/javascript"  src="bootstrap/js/bootstrap.js"></script>
<link rel="stylesheet"  href="bootstrap/css/bootstrap.css" />

<script type="text/javascript" >
$(document).ready(function(){

    //$('div#div_display_message').hide();

    $('button#btn_login').on('click', function(){
        var uname = $('input#username').val();
        var pword = $('input#password').val();

        if(isWhitespaceOrEmpty(uname)){
            $('div#div_display_message').html('Username is empty!');
            $('div#div_display_message').show();
        }else if(isWhitespaceOrEmpty(pword)){
            $('div#div_display_message').html('Password is empty!');
            $('div#div_display_message').show();
        }else{

            $("#modal_login_notice").modal({ backdrop: 'static', keyboard: false });

            $('button#btn_continue').on('click', function(){
                $('form#authenticate').submit();
            });

        }
        
    });

    $('input#username').on('keyup', function(e){
        e.preventDefault();

        if(e.keyCode == 13)
        $('button#btn_login').click()
    });

    $('input#password').on('keyup', function(e){
        e.preventDefault();

        if(e.keyCode == 13)
        $('button#btn_login').click()
    });    


});

function isWhitespaceOrEmpty(text) {
   return !/[^\s]/.test(text);
}  
</script>

<style>
div.maincontent { 
    background: url('images/front5.jpg') no-repeat center center fixed; 
    -webkit-background-size: cover;
    -moz-background-size: cover;
    -o-background-size: cover;
    background-size: cover;
    margin: 150px 200px; 
    border:1px solid; 
    height:600px;  
    z-index:1;
    opacity:.9;
}   
</style> 

</head>

<body>
    <!--
	<br />
    <?php 
    #if(isset($username) && isset($password)){ ?>
	<div style="width:30%; margin:0 auto; padding:10px; color:#000; border-radius:5px; background:#f9d2d2; color:#c34343; " >
        <?php #print $errMsg; ?>
    </div>
    <?php
    #}?>
    <br />-->
    
    <div class="maincontent">
        <br /><br />
        <div style="width:20%; margin:0 auto; padding:10px; color:#000; " >&nbsp;</div>

        <div style="width:30%; margin:0 auto; " align="center" >
             <img width="90" height="80" src="icons/mmmhmc.png" style="z-index:10;" /> 
             <img width="170" height="80" src="icons/ISO_SOCOTEC.jpg" style="z-index:10;" />

        </div>
        <br />
        
        <div style="width:30%; margin:0 auto; border:1px solid #CCC; background:#fff; z-index:999; opacity:.9; " >
        <div style=" font-size:1.7em; background:#e8e8e8; border-bottom:1px solid #CCC; padding:5px 10px; color:#414141;  "  >
            e-DCC    
        </div> 
        <div style="padding:10px; font-family:Arial, Helvetica, sans-serif; font-size:.90em; color:#0e0e0e; " >

        <div id="div_display_message" style=" margin:0px auto 5px auto; padding:10px; color:#000; border-radius:5px; background:#f9d2d2; color:#c34343; " >
            <?php 
            if(isset($username) && isset($password))
            print $errMsg;
            ?>
        </div>
    
        <form id="authenticate" enctype="application/x-www-form-urlencoded" action="authenticate.php" method="post" >
          <div class="input-group">
            <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
            <input id="username" type="text" class="form-control" name="username" placeholder="Username">
          </div>
          <div class="input-group">
            <span class="input-group-addon"><i class="glyphicon glyphicon-lock"></i></span>
            <input id="password" type="password" class="form-control" name="password" placeholder="Password">
          </div>
        <hr style="border:1px solid #CCC;" />
        <button type="button" id="btn_login" class="btn btn-primary btn-sm"  ><span class="glyphicon glyphicon-user"  ></span> Login</button>
         </form>
        </div>
        </div> 
        
        <br />
        <br />
        
        <div style="color:#00000; padding:10px; font-size:12px; background:#fff; opacity:.8; z-index:2; border:1px solid; width:80%; margin:0 auto; " align="center" >
            <strong>
            This website is the online version of the print edition of the Standard Operating Procedures <br /> 
            (SOP’s ) of Mariano Marcos Memorial Hospital and Medical Center.
            </strong>    
        </div>
        
    </div>    
	
    <!--
    <div style="width:30%; margin:0 auto;" align="center" >
         <img width="90" height="80" src="icons/mmmhmc.png" /> 
         <img width="120" height="80" src="icons/jasanziso2015.jpg" />
    </div>    
    <br />
    <div style="width:30%; margin:0 auto; border:1px solid #CCC; " >
    <div style=" font-size:1.3em; background:#e8e8e8; border-bottom:1px solid #CCC; padding:5px 10px; color:#414141;  "  >
        <img src="icons/edcc_green.png" width="150" height="30" />     
    </div> 
    <div style="padding:10px; font-family:Arial, Helvetica, sans-serif; font-size:.90em; color:#0e0e0e; " >
    <form id="authenticate" enctype="application/x-www-form-urlencoded" action="authenticate.php" method="post" >
    <table width="100%" cellpadding="0" cellspacing="0" >
        <tr>
        	<td style="padding:5px; color:#666; " ><strong>User name</strong></td>
        </tr>
        <tr>    
          <td style="padding:5px;" ><input type="text" placeholder="Username" name="username" id="username" style=" padding:5px; border:1px solid #CCC; width:96.5%  " /></td>
        </tr>
        <tr>
        	<td style="padding:5px; color:#666;"  ><strong>Password</strong></td>
        </tr>        
        <tr>    
            <td style="padding:5px;" ><input type="password" placeholder="Password" name="password" id="password" style=" padding:5px; border:1px solid #CCC; width:96%  " /></td>
        </tr>
    </table>
	<hr style="border:1px solid #CCC;" />
    <button type="submit" id="btn_add" class="btn btn-primary btn-sm"  ><span class="glyphicon glyphicon-user"  ></span> Login</button>
     </form>
    </div>
	</div>-->
 
 <!-- Modal -->
  <div class="modal fade" id="modal_login_notice" role="dialog">
    <div class="modal-dialog modal-lg">
      <!-- Modal content-->  
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Important Notice</h4>
        </div>
        <div class="modal-body" id="modContent" >
            <strong>IMPORTANT - PLEASE READ:</strong> This <strong>electronic Document Control Center (e-DCC)</strong>, including any attachments, is <strong>CONFIDENTIAL</strong>, may contain <strong>PROPRIETARY</strong> or <strong>LEGALLY PROTECTED INFORMATION</strong>, and is intended for <strong>Mariano Marcos Memorial Hospital and Medical Center</strong>. You are hereby informed that any <strong>USE, DISCLOSURE, COPYING,</strong> or <strong>DISTRIBUTION OF THE CONTAINED DOCUMENT</strong> or <strong>ANYTHING IN IT IS NOT AUTHORIZED</strong> and is <strong>COMPLETELY FORBIDDEN</strong>. Click <button type="button" class="btn btn-primary btn-xs" ><span class="glyphicon glyphicon-arrow-up" ></span> Continue</button> to proceed.           

        </div>
        <div class="modal-footer">
            <button type="button" id="btn_continue" class="btn btn-primary btn-sm" data-dismiss="modal"><span class="glyphicon glyphicon-arrow-up" ></span> Continue</button>
            <button type="button" class="btn btn-default btn-sm" data-dismiss="modal"><span class="glyphicon glyphicon-remove" ></span> Close</button>
        </div>
      </div>
     
    </div>
  </div>
<!--End Modal-->    

</body>
</html>