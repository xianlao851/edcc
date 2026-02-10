<?php
session_start();
if(isset($_SESSION['userid']))
header("Location: ".$_SESSION['location']);
?>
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

    $('div#div_display_message').hide();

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

div.content_panel { 

    margin: 150px 200px; 

}

div.maincontent { 

    background: url('images/front5.jpg') no-repeat right; 
    -webkit-background-size: cover;
    -moz-background-size: cover;
    -o-background-size: cover;
    background-size: cover;
    height:600px;  
    z-index:1;
    opacity:.9;
    float: left;
    width:75%; 

}	

div.info_content{
    float:right;
    width:24.5%;
    
    box-shadow:1px 1px 5px 1px #f5cf76;
    height:600px;

}


</style>    
</head>

<body>

    <div class="content_panel" >

            <div class="maincontent"  >
                <br /><br />
                <div style="width:20%; margin:0 auto; padding:10px; color:#000; " >&nbsp;</div>

                <div style="width:30%; margin:0 auto; " align="center" >
                     <img width="100" height="90" src="icons/mmmhmc.png" style="z-index:10;" /> 
                </div>
                <br />
                
                <div style="width:50%; margin:0 auto; border:1px solid #CCC; background:#fff; z-index:999;  " >
                <div style=" font-size:1.7em; background:#e8e8e8; border-bottom:1px solid #CCC; padding:5px 10px; color:green;  "  >
                    <!--<img src="icons/edcc_green.png" width="150" height="30" />-->e-DCC    
                </div> 
                <div style="padding:10px; font-family:Arial, Helvetica, sans-serif; font-size:.90em; color:#0e0e0e; " >
                
                <div id="div_display_message" style=" margin:0px auto 5px auto; padding:10px; color:#000; border-radius:5px; background:#f9d2d2; color:#c34343; " ></div>

                <form id="authenticate" enctype="application/x-www-form-urlencoded" method="post" action="authenticate.php" >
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
                    <br /><br />
                <div style="color:#00000; padding:10px; font-size:12px; background:#fff; opacity:.8; z-index:2; border:1px solid; width:80%; margin:0 auto; " align="center" >
                    <strong>
                    This website is the online version of the print edition of the Standard Operating Procedures <br /> 
                    (SOP’s ) of Mariano Marcos Memorial Hospital and Medical Center.
                    </strong>    
                </div>
                
            </div>

            <div class="info_content">
                <div style="font-size: 20px; padding: 5px; color: #038007; border-bottom:1px solid #909190;  " align="center" >Info Board</div>
                <div style="padding:5px;" >
                    <div class="panel panel-info">
                    <div class="panel-heading"><strong><a href="hfdb.php" target="_blank" >DOH HFDB Manuals</a></strong></div>
                    </div>                       
                </div>
            </div>

            <div style="clear:both;" ></div>

    </div>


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
