<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>e-DCC | Add User</title>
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

	$('#btn_back').on("click", function(){ window.open('user.php','_self'); });
	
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
	}, {
		name: 'username',
		display: 'User name',
		rules: 'required|alpha_numeric|min_length[3]'
	}, {
		name: 'password',
		display: 'password',
		rules: 'required|alpha_numeric|min_length[3]'
	}, {	
		name: 'password_confirm',
		display: 'password confirmation',
		rules: 'matches[password]'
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
		  	    
				var username = $('#username').val();
				$.ajax({   
				   type: "POST",
				   cache : false,
				   url: "checkUsername.php",	
				   data: 'username='+username,
                   dataType:"html"
                }).done(function(response){
                    //alert(response);
                    if(response == 0){
                        var fname = $('#fname').val();
                        var mname = $('#mname').val();
                        var lname = $('#lname').val();
                        var designation = $('#designation').val();
                        var office = $('#selectOffice').val();
                        var contact = $('#contact').val();
                        var status = $('#selectStatus').val();
                        var role = $('#selectRole').val();
                        var username = $('#username').val();
                        var password = $('#password').val();

                        $.ajax({   
                           type: "POST",
                           cache : false,
                           url: "addUserExec.php",	
                           data: { fname:fname, mname:mname, lname:lname, designation:designation, office:office, contact:contact, status:status, role:role,
                                   username:username, password:password },
                           dataType:"html"
                        }).done(function(response){
                            //alert(response);
                            alert('Account has been successfully created!');
                            window.open('user.php', '_self');
                        });

                    }else{
                        alert('Cannot save!\n\nUsername has been already used!');
                    }
				});
			     
		  }
    if (evt && evt.preventDefault) {
        evt.preventDefault();
    } else if (event) {
        event.returnValue = false;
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

            <div style=" padding:20px; background:#fff; margin-top:5px; margin-bottom:10px; ">
                <div style="color:#444; font-size:18px; " >Create User</div>              
                <div style="border-top:1px solid #CCC; border-bottom:1px solid #CCC; padding:20px 0px; " >
                <div id="notifier_box" style="display:none; " >
                    <div id="notifier" style=" border-radius:5px; background:#f9d2d2; color:#c34343; padding:10px; "  ></div>
                </div>                      
                <form name="user_form" action="#" method="POST">
                <table width="60%" style=" border-collapse:collapse;" cellpadding="0" cellspacing="0" >
                     <tr>
                        <td width="20%"  style="padding:5px;">&nbsp;</td>
                        <td style="padding:5px;" ><strong>Personal Info</strong></td>
                    </tr>       	
                    <tr>
                        <td style="padding:5px;" align="right" >First<label style="color:red;" >*</label></td>
                        <td style="padding:5px;">
                            <input name="fname"  type="text" id="fname" style="padding:5px; width:100%; border-radius:2px; border:1px solid #CCC; "  />
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:5px;" align="right" >Middle<label style="color:red;" >*</label></td>
                        <td style="padding:5px;">
                            <input name="mname"  type="text" id="mname" style="padding:5px; width:100%; border-radius:2px; border:1px solid #CCC; "  />
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:5px;" align="right" >Last<label style="color:red;" >*</label></td>
                        <td style="padding:5px;">
                            <input name="lname"  type="text" id="lname" style="padding:5px; width:100%; border-radius:2px; border:1px solid #CCC; "  />
                        </td>
                    </tr>                    
                    <tr>
                        <td  style="padding:5px;" align="right" >Designation<label style="color:red;" >*</label></td>
                        <td style="padding:5px;">
                            <input type="text" name="designation" id="designation" style="padding:5px; width:100%; border-radius:2px; border:1px solid #CCC; "  />
                        </td>
                    </tr>
                    <tr>
                        <td  style="padding:5px;" align="right" >Office</td>
                        <td style="padding:5px;">
                            <select id="selectOffice" style="padding:3px; width:100%; border-radius:2px; border:1px solid #CCC;" data-live-search="true" >
                            <?php
                            $queryOffice = mysqli_query($db, " SELECT `officeID`, `officeName` FROM `tbl_office` ORDER BY `officeName` ASC ");
                            while($rowOffice = mysqli_fetch_array($queryOffice, MYSQLI_ASSOC)){?>
                                <option value="<?php print $rowOffice['officeID']; ?>" ><?php print $rowOffice['officeName']; ?></option>
                            <?php
                            }?>
                            </select>
                        </td>
                    </tr>            
                    <tr>
                        <td  style="padding:5px;" align="right" >Contact<label style="color:red;" >*</label></td>
                        <td style="padding:5px;" >
                            <input type="text" name="contact" id="contact" style="padding:5px; width:100%; border-radius:2px; border:1px solid #CCC;" /> 
                        </td>
                    </tr>            
                    <tr>
                        <td style="padding:5px;" align="right" >Status Active</td>
                        <td style="padding:5px;">
                            <select id="selectStatus"style="padding:3px; width:100%; border-radius:2px; border:1px solid #CCC;" data-live-search="false" >
                                <option value="A" >Yes</option>
                                <option value="I" >No</option>                  	
                            </select>                	
                        </td>
                    </tr> 
                    <tr>
                        <td style="padding:5px;" align="right" >Role</td>
                        <td style="padding:5px;">
                            <select id="selectRole" style="padding:3px; width:100%; border-radius:2px; border:1px solid #CCC;" data-live-search="false" >
                            <?php
                            $queryRole = mysqli_query($db, " SELECT `roleid`, `rolename` FROM `tbl_role` ORDER BY `rolename` ASC ");
                            while($rowRole= mysqli_fetch_array($queryRole, MYSQLI_ASSOC)){?>
                                <option value="<?php print $rowRole['roleid']; ?>" ><?php print $rowRole['rolename']; ?></option>
                            <?php
                            }?>                    	
                            </select>
                        </td>
                    </tr>                       
                    <tr>
                        <td style="padding:5px;">&nbsp;</td>
                        <td style="padding:5px;"><strong>User Account Info</strong></td>
                    </tr>
                    <tr>
                        <td style="padding:5px;" align="right" >Username<label style="color:red;" >*</label></td>
                        <td id="usernameNotif" style="padding:5px;"><input type="text" name="username" id="username" style="padding:5px; width:100%; border-radius:2px; border:1px solid #CCC;" /></td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                        <td style=" padding-left:5px; padding-bottom:10px;  font-size:1em; font-family:Arial, Helvetica, sans-serif; color:#91938f;">Minimun of 3 characters</td>
                    </tr>            
                    <tr>
                        <td style="padding:5px;" align="right" >Password<label style="color:red;" >*</label></td>
                        <td style="padding:5px;"><input type="password" name="password" id="password" style="padding:5px; width:100%; border-radius:2px; border:1px solid #CCC;" /></td>
                    </tr> 
                    <tr>
                        <td style="padding:5px;" align="right" >&nbsp;</td>
                        <td id="passNotif" style=" padding-left:5px; padding-bottom:10px;  font-size:1em; font-family:Arial, Helvetica, sans-serif; color:#91938f;">Minimun of 3 characters</td>
                    </tr>            
                    <tr>
                        <td style="padding:5px;" align="right" >Confirm Password</td>
                        <td style="padding:5px;"><input type="password" name="password_confirm" id="password_confirm" style="padding:5px; width:100%; border-radius:2px; border:1px solid #CCC;" /></td>
                    </tr>
                    <tr>
                        <td style="padding:5px;" >&nbsp;</td>
                        <td style="padding:5px;" >
                        <button type="button" class="btn btn-default btn-sm" id="btn_back"><span class="glyphicon glyphicon-menu-left" ></span> Back</button>
                        <button type="submit" class="btn btn-primary btn-sm" id="btn_save"><span class="glyphicon glyphicon-floppy-disk" ></span> Save</button>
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
