<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>e-DCC | Edit User</title>
<link rel="icon" href="../icons/mmmh.png">
    
<link rel="stylesheet"  href="../css/navigation_header.css" />        
<script type="text/javascript" src="../js/jquery-1.11.3.min.js"></script>
    
<script type="text/javascript"  src="../bootstrap/js/bootstrap.js"></script>
<link rel="stylesheet"  href="../bootstrap/css/bootstrap.css" />    
<link rel="stylesheet"  href="../css/pagination.css" />   
<link rel="stylesheet"  href="../css/lower_nav.css" />  
    
<script type="text/javascript" src="../js/validate.js"></script>    

<script type="text/javascript" >
$(document).ready(function(){
    
	$('#btn_save').hide();
    $('#btn_savep').hide();
    $('#btn_cancel').hide();
    
    $('#btn_back').on("click", function(){ 
        var pageno = $('#pageno').val();
        window.open('user.php?page='+pageno,'_self'); 
    });
    
    $('#btn_edit').on("click", function(){
        $('#fname').prop('disabled',false);
        $('#mname').prop('disabled',false);
        $('#lname').prop('disabled',false);
        $('#designation').prop('disabled',false);
        $('#selectOffice').prop('disabled',false);
        $('#contact').prop('disabled',false);
        $('#selectStatus').prop('disabled',false);
        $('#selectRole').prop('disabled',false);
        $('#password').prop('disabled',false);
        $('#password_confirm').prop('disabled',false);
        $('#btn_save').show();
        $('#btn_savep').show();
        $(this).hide();
        $('#btn_cancel').show();
    });
    
    $('#btn_cancel').on("click", function(){
        $('#btn_back').click();
    });
	
	new FormValidator('user_form', [{
		name: 'fname',
		display: 'Firstname',
		rules: 'required|alpha'
	}, {
		name: 'mname',
		display: 'Middlename',
		rules: 'required'		
	}, {
		name: 'lname',
		display: 'Lastname',
		rules: 'required|alpha'		
	}, {        
		name: 'designation',
		display: 'Designation',
		rules: 'required|alpha'		
	}, {
		name: 'contact',
		display: 'Contact',
		rules: 'required|numeric'			
	}], function(errors, evt) {
	
		 if(errors.length > 0){
				var errorString = '';		
				for (var i = 0, errorLength = errors.length; i < errorLength; i++){
					errorString += errors[i].message + '<br />';
				}
				$('#notifier').html('');
				$('#notifier').html(errorString);
				$('#notifier_box').css({ display:'block' });
				$(window).scrollTop($('body').offset().top);
				//alert(errors.length);
		  }else{
                
                var userid = $('#userid').val();
                var fname = $('#fname').val();
                var mname = $('#mname').val();
                var lname = $('#lname').val();
                var designation = $('#designation').val();
                var office = $('#selectOffice').val();
                var contact = $('#contact').val();
                var status = $('#selectStatus').val();
                var role = $('#selectRole').val();
                
                $.ajax({   
                   type: "POST",
                   cache : false,
                   url: "updateUserExec.php",	
                   data: { fname:fname, mname:mname, lname:lname, designation:designation, office:office, contact:contact, status:status, role:role, userid:userid },
                   dataType:"html"
                }).done(function(response){
                    //alert(response);
                    alert('Account has been successfully updated!');
                    window.open('edit_user.php?userid='+userid, '_self');
                });
			     
		  }
    if (evt && evt.preventDefault) {
        evt.preventDefault();
    } else if (event) {
        event.returnValue = false;
    }
	});

    $('#btn_savep').on("click", function(){ 
        if($('#password').val().length >= 3){
            var regx = /^[A-Za-z0-9]+$/;
            if(regx.test($('#password').val())){
                if($('#password').val() == $('#password_confirm').val()){  
                    var userid = $('#userid').val();
                    var pwd = $('#password').val(); 
                    $.ajax({   
                       type: "POST",
                       cache : false,
                       url: "updatePassExec.php",	
                       data: { userid:userid, pwd:pwd },
                       dataType:"html"    
                    }).done( function(response){
                            //alert(response);
                        $('#notifier').html('');
                        alert('Password has been successfully updated!');
                        window.open('edit_user_ui.php?userID='+userID, '_self');
                    });  
                }else{
                    $('#notifier').html('');
                    $('#notifier').html('The password confirmation field does not match the password field.');
                    $('#notifier_box').css({ display:'block' });
                    $(window).scrollTop($('body').offset().top);                      
                }
            }else{
                $('#notifier').html('');
                $('#notifier').html('Password must be Alpha Numeric only!');
                $('#notifier_box').css({ display:'block' });
                $(window).scrollTop($('body').offset().top);                  
            }   
        }else{
            $('#notifier').html('');
            $('#notifier').html('Password mnust be at least 3 characters!');
            $('#notifier_box').css({ display:'block' });
            $(window).scrollTop($('body').offset().top);            
        }        
    });
});
</script>    
</head>

<body style="margin:0; padding:0; font-family:Arial; font-size:12px; background:#F5F5F5; " >
    
    
    <div class="mainPanel" style="width:100%;" >
        <?php 
        include '../header2.php';
        extract($_GET); 
        include '../connect.php'; 
          
        ?>
        
        <div style="width:70%; margin:0 auto; " >
        <div class="contentPanel" style="margin-top:3px; padding:10px; border:1px solid #ccc; background:#fff; ">
            <input type="hidden" id="pageno" value="<?php print $pageno; ?>" />
            <div style=" padding:20px; background:#fff; margin-top:5px; margin-bottom:10px; ">
                <div style="margin-bottom:5px;" >
                    <div style="float:left; color:#444; font-size:18px; " >User Details</div>              
                    <div style="float:right;" ><button class="btn btn-sm btn-default" id="btn_cancel" ><span class="glyphicon glyphicon-ban-circle" ></span> Cancel</button><button class="btn btn-sm btn-primary" id="btn_edit" ><span class="glyphicon glyphicon-pencil" ></span> Edit</button></div>
                    <div style="clear:both;" ></div>
                </div>
                <div style="border-top:1px solid #CCC; border-bottom:1px solid #CCC; padding:20px 0px; " >
                <div id="notifier_box" style="display:none; " >
                    <div id="notifier" style=" border-radius:5px; background:#f9d2d2; color:#c34343; padding:10px; "  ></div>
                </div> 
                <?php
                $queryUser = mysqli_query($db," SELECT * FROM `tbl_user` WHERE `userid` = '$userid' ");
                $resultUser = mysqli_fetch_array($queryUser,MYSQLI_ASSOC);    
                    
                $euserid = $_SESSION['userid'];
                $fname  = $resultUser['fname'];
                $mname  = $resultUser['mname'];
                $lname  = $resultUser['lname'];                   
                $activitymessage = "Viewed User Account ".$fname.' '.$mname.' '.$lname;
                $qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$euserid', NOW()) ");                          
                ?>
                <input type="hidden" id="userid" value="<?php print $userid; ?>" />    
                <form name="user_form" action="#" method="POST">
                <table width="60%" style=" border-collapse:collapse;" cellpadding="0" cellspacing="0" >
                     <tr>
                        <td width="20%"  style="padding:5px;">&nbsp;</td>
                        <td style="padding:5px;" ><strong>Personal Info</strong></td>
                    </tr>       	
                    <tr>
                        <td style="padding:5px;" align="right" >First<label style="color:red;" >*</label></td>
                        <td style="padding:5px;">
                            <input name="fname" value="<?php print $resultUser['fname']; ?>"  type="text" id="fname" style="padding:5px; width:100%; border-radius:2px; border:1px solid #CCC; " disabled  />
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:5px;" align="right" >Middle<label style="color:red;" >*</label></td>
                        <td style="padding:5px;">
                            <input name="mname" value="<?php print $resultUser['mname']; ?>"  type="text" id="mname" style="padding:5px; width:100%; border-radius:2px; border:1px solid #CCC; " disabled  />
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:5px;" align="right" >Last<label style="color:red;" >*</label></td>
                        <td style="padding:5px;">
                            <input name="lname" value="<?php print $resultUser['lname']; ?>"  type="text" id="lname" style="padding:5px; width:100%; border-radius:2px; border:1px solid #CCC; " disabled  />
                        </td>
                    </tr>                    
                    <tr>
                        <td  style="padding:5px;" align="right" >Designation<label style="color:red;" >*</label></td>
                        <td style="padding:5px;">
                            <input type="text" name="designation" id="designation" value="<?php print $resultUser['designation']; ?>" style="padding:5px; width:100%; border-radius:2px; border:1px solid #CCC; " disabled  />
                        </td>
                    </tr>
                    <tr>
                        <td  style="padding:5px;" align="right" >Office</td>
                        <td style="padding:5px;">
                            <select id="selectOffice" style="padding:3px; width:100%; border-radius:2px; border:1px solid #CCC;" disabled>
                            <?php
                            $queryOffice = mysqli_query($db, " SELECT `officeID`, `officeName` FROM `tbl_office` ORDER BY `officeName` ASC ");
                            while($rowOffice = mysqli_fetch_array($queryOffice, MYSQLI_ASSOC)){?>
                                <option value="<?php print $rowOffice['officeID']; ?>" <?php $resultUser['officeid'] == $rowOffice['officeID'] ? print 'selected':''; ?> ><?php print $rowOffice['officeName']; ?></option>
                            <?php
                            }?>
                            </select>
                        </td>
                    </tr>            
                    <tr>
                        <td  style="padding:5px;" align="right" >Contact<label style="color:red;" >*</label></td>
                        <td style="padding:5px;" >
                            <input type="text" name="contact" value="<?php print $resultUser['contact']; ?>" id="contact" style="padding:5px; width:100%; border-radius:2px; border:1px solid #CCC;" disabled /> 
                        </td>
                    </tr>            
                    <tr>
                        <td style="padding:5px;" align="right" >Status Active</td>
                        <td style="padding:5px;">
                            <select id="selectStatus"style="padding:3px; width:100%; border-radius:2px; border:1px solid #CCC;" disabled >
                                <option value="A" <?php $resultUser['status'] == 'A' ? print 'selected':''; ?> >Yes</option>
                                <option value="I" <?php $resultUser['status'] == 'I' ? print 'selected':''; ?> >No</option>                  	
                            </select>                	
                        </td>
                    </tr> 
                    <tr>
                        <td style="padding:5px;" align="right" >Role</td>
                        <td style="padding:5px;">
                            <select id="selectRole" style="padding:3px; width:100%; border-radius:2px; border:1px solid #CCC;" disabled>
                            <?php
                            $queryRole = mysqli_query($db, " SELECT `roleid`, `rolename` FROM `tbl_role` ORDER BY `rolename` ASC ");
                            while($rowRole= mysqli_fetch_array($queryRole, MYSQLI_ASSOC)){?>
                                <option value="<?php print $rowRole['roleid']; ?>" <?php $resultUser['roleid'] == $rowRole['roleid'] ? print 'selected':''; ?> ><?php print $rowRole['rolename']; ?></option>
                            <?php
                            }?>                    	
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:5px;" >&nbsp;</td>
                        <td style="padding:5px;" >
                        <button type="submit" class="btn btn-sm btn-primary" id="btn_save"><span class="glyphicon glyphicon-floppy-disk" ></span> Save</button>
                        </td>
                    </tr>                      
                    <tr>
                        <td style="padding:5px;">&nbsp;</td>
                        <td style="padding:5px;"><strong>User Account Info</strong></td>
                    </tr>
                    <tr>
                        <td style="padding:5px;" align="right" >Username</td>
                        <td id="usernameNotif" style="padding:5px;"><input type="text" name="username" id="username" style="padding:5px; width:100%; border-radius:2px; border:1px solid #CCC;" disabled value="<?php print  $resultUser['username']; ?>" /></td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                        <td style=" padding-left:5px; padding-bottom:10px;  font-size:1em; font-family:Arial, Helvetica, sans-serif; color:#91938f;">Minimun of 3 characters</td>
                    </tr>            
                    <tr>
                        <td style="padding:5px;" align="right" >Password<label style="color:red;" >*</label></td>
                        <td style="padding:5px;"><input type="password" name="password" id="password" style="padding:5px; width:100%; border-radius:2px; border:1px solid #CCC;" disabled /></td>
                    </tr> 
                    <tr>
                        <td style="padding:5px;" align="right" >&nbsp;</td>
                        <td id="passNotif" style=" padding-left:5px; padding-bottom:10px;  font-size:1em; font-family:Arial, Helvetica, sans-serif; color:#91938f;">Minimun of 3 characters</td>
                    </tr>            
                    <tr>
                        <td style="padding:5px;" align="right" >Confirm Password</td>
                        <td style="padding:5px;"><input type="password" name="password_confirm" id="password_confirm" style="padding:5px; width:100%; border-radius:2px; border:1px solid #CCC;" disabled /></td>
                    </tr>
                    <tr>
                        <td style="padding:5px;" >&nbsp;</td>
                        <td style="padding:5px;" >
                        <button type="button" id="btn_back" class="btn btn-sm btn-default" ><span class="glyphicon glyphicon-menu-left" ></span> Back</button>
                        <button type="button" id="btn_savep" class="btn btn-sm btn-primary" ><span class="glyphicon glyphicon-floppy-disk" ></span> Save</button>
                        </td>
                    </tr>                        
                </table>
                </form>
                </div>    
            </div>   
        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div> 
    
</body>
</html>
