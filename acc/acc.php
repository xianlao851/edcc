<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>e-DCC | Account Details</title>
<link rel="icon" href="../icons/mmmh.png">

<link rel="stylesheet"  href="../css/navigation_header.css" />        
<script type="text/javascript" src="../js/jquery-1.11.3.min.js"></script>
    
<script type="text/javascript" src="../js/esignature.min.js"></script>

<script type="text/javascript"  src="../bootstrap/js/bootstrap.js"></script>
<link rel="stylesheet"  href="../bootstrap/css/bootstrap.css" />    
<link rel="stylesheet"  href="../css/pagination.css" />   
<link rel="stylesheet"  href="../css/lower_nav.css" />       

<script type="text/javascript" >
$(document).ready(function(){
    $('#btn_save').hide();
    $('#btn_savep').hide();
    $('#btn_cancelpinfo').hide();
    $('#btn_cancelAccInfo').hide();
    
    $('#btn_back').on("click", function(){ window.open('user.php','_self'); });
    
    btn_cancelpinfo
    btn_cancelAccInfo
    
    $('#btn_cancelpinfo').on("click", function(){ 
        $('#btn_editpinfo').show(); 
        $('#btn_save').hide();
        $(this).hide();
        
        $('#fname').prop('disabled',true);
        $('#mname').prop('disabled',true);
        $('#lname').prop('disabled',true);
        $('#designation').prop('disabled',true);
        $('#contact').prop('disabled',true);
        
    });
    
    $('#btn_cancelAccInfo').on("click", function(){ 
        $('#btn_editAccInfo').show();
        $('#btn_savep').hide();
        $(this).hide();   
        
        $('#password').prop('disabled',true);
        $('#password_confirm').prop('disabled',true);        
    });
    
    $('#btn_editpinfo').on("click", function(){
        $('#fname').prop('disabled',false);
        $('#mname').prop('disabled',false);
        $('#lname').prop('disabled',false);
        $('#designation').prop('disabled',false);
        $('#contact').prop('disabled',false);
        $('#office').prop('disabled',false);
        $('#role').prop('disabled',false);

        $('button#btn_rplc_esig').prop('disabled',false);
        $('button#btn_addesig').prop('disabled',false);

        $('#btn_save').show();
        $('#btn_cancelpinfo').show();
        $(this).hide();
    });
    
    $('#btn_editAccInfo').on("click", function(){

        $('#password').prop('disabled',false);
        $('#password_confirm').prop('disabled',false);

        $('#btn_savep').show();
        $('#btn_cancelAccInfo').show();
        $(this).hide();
    });
    
    
    $('#btn_cancel').on("click", function(){
        $('#btn_back').click();
    });
    
    $('#btn_save').on("click", function(){
        var userid = $('#userid').val();
        
        var fname = $('#fname').val();
        var mname = $('#mname').val();
        var lname = $('#lname').val();
        var designation = $('#designation').val();
        var contact = $('#contact').val();
        
        if(isWhitespaceOrEmpty(fname)){
            alert('Firstname is required!');
            $('#fname').focus();
        }else if(isWhitespaceOrEmpty(mname)){
            alert('Middlename is required!');
            $('#mname').focus();
        }else if(isWhitespaceOrEmpty(lname)){
            alert('Lastname is required!');
            $('#lname').focus();            
        }else if(isWhitespaceOrEmpty(designation)){
            alert('Designation is required!');
            $('#designation').focus();            
        }else if(isWhitespaceOrEmpty(contact)){
            alert('Contact is required!');
            $('#contact').focus();            
        }else{
            $.ajax({   
               type: "POST",
               cache : false,
               url: "updateUserExec.php",	
               data: { fname:fname, mname:mname, lname:lname, designation:designation, contact:contact, userid:userid },
               dataType:"html"    
            }).done( function(response){
                //alert(response);
                alert('Personal Info has been successfully updated!');
                window.open('acc.php', '_self');
            });            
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
                        alert('Password has been successfully updated!');
                        window.open('acc.php', '_self');
                    });  
                }else{
                    alert('The password confirmation field does not match the password field.');
                    $('#password_confirm').focus();

                }
            }else{
                alert('Password must be Alpha Numeric only!');
                $('#password').focus();

            }   
        }else{
            alert('Password mnust be at least 3 characters!');
            $('#password').focus();

        }        
    });


    var signaturePad = new SignaturePad(document.getElementById('signature-pad'), {
    backgroundColor: 'rgba(255, 255, 255, 0)',
    penColor: 'rgb(0, 0, 0)'
    });

    $('#clear').on('click', function() {
    signaturePad.clear();
    });


    $('button#btn_addesig').on('click', function(){
        signaturePad.clear();
        $("#mymod_esig").modal({ backdrop: 'static', keyboard: false });
    });

    $('button#btn_mod_save_esig').on('click', function(){

        var userid = $('#userid').val();
        var e_signature = signaturePad.toDataURL('image/png');
        //alert(e_signature);
            

            $.ajax({   
               type: "POST",
               cache : false,
               url: "addesigexec.php",   
               data: { userid:userid, e_signature:e_signature },
               dataType:"html"    
            }).done( function(response){
                //alert(response);
                alert('E-Signature has been successfully saved!');
                window.open('acc.php', '_self');
            });        

    });


    $('button#btn_rplc_esig').on('click', function(){
        signaturePad.clear();
        $('.modal-title').text('Replace E-Signature');
        $("#mymod_esig").modal({ backdrop: 'static', keyboard: false });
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
        $userid = $_SESSION['userid'];       
        ?>
        
        <div style="width:70%; margin:0 auto; " >
        <div class="contentPanel" style="margin-top:3px; padding:10px; border:1px solid #ccc; background:#fff; ">
            <div style=" padding:20px; background:#fff; margin-top:5px; margin-bottom:10px; ">
                <div style="margin-bottom:5px;" >
                    <div style="float:left; color:#444; font-size:18px; " >Account Details</div>              
                    <div style="float:right;" >&nbsp;</div>
                    <div style="clear:both;" ></div>
                </div>
                <div style="border-top:1px solid #CCC; border-bottom:1px solid #CCC; padding:20px 0px; " >
                <div id="notifier_box" style="display:none; " >
                    <div id="notifier" style=" border-radius:5px; background:#f9d2d2; color:#c34343; padding:10px; "  ></div>
                </div> 
                <?php
                $queryUser = mysqli_query($db," SELECT 
                    	`tbl_user`.`fname`,
                        `tbl_user`.`mname`,
                        `tbl_user`.`lname`,
                        `tbl_user`.`designation`,
                        `tbl_user`.`roleid`,
                        `tbl_user`.`contact`,
                        `tbl_user`.`username`,
                        `tbl_user`.`officeid`,
                        `tbl_user`.`esignature`,
                        `tbl_office`.`officeName`,
                        `tbl_role`.`rolename`,
                        `tbl_user`.`roleid`

                FROM `tbl_user` 
                INNER JOIN `tbl_office` ON `tbl_user`.`officeid` = `tbl_office`.`officeID`
                INNER JOIN `tbl_role` ON `tbl_user`.`roleid` = `tbl_role`.`roleid`
                WHERE `userid` = '$userid' ");
                $resultUser = mysqli_fetch_array($queryUser,MYSQLI_ASSOC); 
                $esig = $resultUser['esignature'];
                ?>
                <input type="hidden" id="userid" value="<?php print $userid; ?>" />    
                <table width="60%" style=" border-collapse:collapse;" cellpadding="0" cellspacing="0" >
                     <tr>
                        <td width="20%"  style="padding:5px;">&nbsp;</td>
                        <td width="60%" style="padding:5px;" ><strong>Personal Info</strong></td>
                        <td width="20%" align="right" ><button id="btn_editpinfo" class="btn btn-primary btn-sm" ><span class="glyphicon glyphicon-pencil" ></span> Edit</button></td> 
                    </tr>       	
                    <tr>
                        <td style="padding:5px;" align="right" >First<label style="color:red;" >*</label></td>
                        <td style="padding:5px;" colspan="2" >
                            <input name="fname" value="<?php print $resultUser['fname']; ?>"  type="text" id="fname" style="padding:5px; width:100%; border-radius:2px; border:1px solid #CCC; " disabled  />
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:5px;" align="right" >Middle<label style="color:red;" >*</label></td>
                        <td style="padding:5px;" colspan="2">
                            <input name="mname" value="<?php print $resultUser['mname']; ?>"  type="text" id="mname" style="padding:5px; width:100%; border-radius:2px; border:1px solid #CCC; " disabled  />
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:5px;" align="right" >Last<label style="color:red;" >*</label></td>
                        <td style="padding:5px;" colspan="2">
                            <input name="lname" value="<?php print $resultUser['lname']; ?>"  type="text" id="lname" style="padding:5px; width:100%; border-radius:2px; border:1px solid #CCC; " disabled  />
                        </td>
                    </tr>                    
                    <tr>
                        <td  style="padding:5px;" align="right" >Designation<label style="color:red;" >*</label></td>
                        <td style="padding:5px;" colspan="2">
                            <input type="text" name="designation" id="designation" value="<?php print $resultUser['designation']; ?>" style="padding:5px; width:100%; border-radius:2px; border:1px solid #CCC; " disabled  />
                        </td>
                    </tr>
                    <tr>
                        <td  style="padding:5px;" align="right" >Office</td>
                        <td style="padding:5px;" colspan="2">
                            <?php
                            if($_SESSION['roleid'] == '1'){?>                            
                                <select name="office" id="office" style="padding:5px; width:100%; border-radius:2px; border:1px solid #CCC;" disabled>
                                    <?php
                                    $qoffice = mysqli_query($db," SELECT `officeID`, `officeName` FROM `tbl_office` ORDER BY `officeName` ASC "); 
                                    while($roffice = mysqli_fetch_array($qoffice, MYSQLI_ASSOC)){?>
                                        <option <?php $roffice['officeID'] == $resultUser['officeid'] ? print 'selected' : ''; ?> ><?php print $roffice['officeName']; ?></option>
                                    <?php    
                                    }?>                                 
                                </select> 
                            <?php
                            }else{?>
                                <input type="text" name="office2" id="office2" value="<?php print $resultUser['officeName']; ?>" style="padding:5px; width:100%; border-radius:2px; border:1px solid #CCC; " disabled  />
                            <?php
                            }?>
                                
                        </td>
                    </tr>                     
                    <tr>
                        <td  style="padding:5px;" align="right" >Mobile<label style="color:red;" >*</label></td>
                        <td style="padding:5px;" colspan="2" >
                            <input type="text" name="contact" value="<?php print $resultUser['contact']; ?>" id="contact" style="padding:5px; width:100%; border-radius:2px; border:1px solid #CCC;" disabled /> 
                        </td>
                    </tr>
                    
                    <?php
                    if($_SESSION['roleid'] == '1'){?>
                    <tr>
                        <td  style="padding:5px;" align="right" >Role</td>
                        <td style="padding:5px;" colspan="2" >
                            <select name="role" id="role" style="padding:5px; width:100%; border-radius:2px; border:1px solid #CCC;" disabled>
                                <?php
                                $qrole = mysqli_query($db," SELECT `roleid`, `rolename`, `roledesc` FROM `tbl_role` ORDER BY `rolename` ASC "); 
                                while($rrole = mysqli_fetch_array($qrole, MYSQLI_ASSOC)){?>
                                    <option <?php $rrole['roleid'] == $resultUser['roleid'] ? print 'selected' : ''; ?> ><?php print $rrole['rolename']; ?></option>
                                <?php    
                                }?> 
                            </select>
                            <!--<input type="text" name="role" value="<?php #print $resultUser['rolename']; ?>" id="role" style="padding:5px; width:100%; border-radius:2px; border:1px solid #CCC;" disabled />--> 
                        </td>
                    </tr>                    
                    <?php
                    }?>

                    <tr>
                        <td style="padding:5px;" align="right" >Electronic Signature<label style="color:red;" >*</label></td>
                        
                            <?php
                            if($esig != null || $esig != ''){?>
                                <td style="padding:5px;"  >
                                    <img src="<?php print $esig; ?>" alt="" height="30" width="150" />
                                </td>
                                <td align="right" ><button type="button" id="btn_rplc_esig"  class="btn btn-primary btn-xs" disabled ><span class="glyphicon glyphicon-refresh" ></span> Replace</button></td>
                            <?php
                            }else{?>
                            
                                <td style="padding:5px;">&nbsp;</td>
                                <td align="right"><button type="button" id="btn_addesig" class="btn btn-primary btn-xs" disabled ><span class="glyphicon glyphicon-plus" ></span> Add</button></td>
                            <?php
                            }?> 
                        
                        
                    </tr>

                    
                    <tr>
                        <td style="padding:5px;" >&nbsp;</td>
                        <td style="padding:5px;" colspan="2" >
                            <button class="btn btn-default btn-sm" id="btn_cancelpinfo" ><span class="glyphicon glyphicon-ban-circle" ></span> Cancel</button>    
                            <button class="btn btn-primary btn-sm" type="button" id="btn_save"><span class="glyphicon glyphicon-floppy-disk" ></span> Save</button>
                        </td>
                    </tr>                      
                    <tr>
                        <td style="padding:5px;">&nbsp;</td>
                        <td style="padding:5px;"><strong>User Account Info</strong></td>
                        <td align="right" ><button class="btn btn-primary btn-sm" id="btn_editAccInfo"><span class="glyphicon glyphicon-pencil"></span> Edit</button></td>
                    </tr>
                    <tr>
                        <td style="padding:5px;" align="right" >Username</td>
                        <td id="usernameNotif" style="padding:5px;" colspan="2"><input type="text" name="username" id="username" style="padding:5px; width:100%; border-radius:2px; border:1px solid #CCC;" disabled value="<?php print  $resultUser['username']; ?>" /></td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                        <td style=" padding-left:5px; padding-bottom:10px;  font-size:1em; font-family:Arial, Helvetica, sans-serif; color:#91938f;" colspan="2">Minimun of 3 characters</td>
                    </tr>            
                    <tr>
                        <td style="padding:5px;" align="right" >Password<label style="color:red;" >*</label></td>
                        <td style="padding:5px;" colspan="2"><input type="password" name="password" id="password" style="padding:5px; width:100%; border-radius:2px; border:1px solid #CCC;" disabled /></td>
                    </tr> 
                    <tr>
                        <td style="padding:5px;" align="right" >&nbsp;</td>
                        <td id="passNotif" colspan="2" style=" padding-left:5px; padding-bottom:10px;  font-size:1em; font-family:Arial, Helvetica, sans-serif; color:#91938f;">Minimun of 3 characters</td>
                    </tr>            
                    <tr>
                        <td style="padding:5px;" align="right" >Confirm Password</td>
                        <td style="padding:5px;" colspan="2"><input type="password" name="password_confirm" id="password_confirm" style="padding:5px; width:100%; border-radius:2px; border:1px solid #CCC;" disabled /></td>
                    </tr>
                    <tr>
                        <td style="padding:5px;" >&nbsp;</td>
                        <td style="padding:5px;" colspan="2" >
                            <button class="btn btn-default btn-sm" id="btn_cancelAccInfo" ><span class="glyphicon glyphicon-ban-circle" ></span> Cancel</button>        
                            <button class="btn btn-primary btn-sm" type="button" id="btn_savep"><span class="glyphicon glyphicon-floppy-disk" ></span> Save</button>
                        </td>
                    </tr>                        
                </table>
                </div>    
            </div>         
        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div>  
    


    <!-- Modal -->
         
      <div class="modal fade" id="mymod_esig" role="dialog">
        <div class="modal-dialog modal-lg">
          <!-- Modal content-->  
          <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal">&times;</button>
              <h4 class="modal-title">Add E-Signature</h4>
            </div>
            <div class="modal-body" id="modContent" >
                
                <div style="width: 100%;" align="center" >
                    <canvas name="e_signature" id="signature-pad" class="signature-pad" height="200" width="800" style="border: 1px solid black;"></canvas>
                        <br><br>
                        <button type="button" class="btn btn-warning" id="clear"><span class="glyphicon glyphicon-refresh"></span>&nbsp; Clear</button> 
                </div> 

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-dismiss="modal" id="btn_mod_save_esig" ><span class="glyphicon glyphicon-floppy-disk" ></span> Save</button>
                <button type="button" id="btn_close" class="btn btn-default" data-dismiss="modal"><span class="glyphicon glyphicon-remove" ></span> Close</button> 
            </div>
          </div>
         
        </div>
      </div>

    <!--End Modal-->

</body>
</html>
