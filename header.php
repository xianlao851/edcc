<div style="float:left; width:15%;" >
    <div style=" background:#9e9e9e; padding:5px; width:150px; " >
    <img src="../icons/mmmhmc.png" height="45" width="55" /> <img src="../icons/ISO_SOCOTEC.jpg" height="45" width="75" />
    </div>    
</div>
<div style="float:right; width:15%; " >&nbsp;</div>

<div class="" style="width:100%; background:#e8e8e8; border-bottom:1px solid #bababa; " >    
<div class="topPanel" style="width:70%; margin:0 auto; " >
    <div style="background:#e8e8e8; color:#568458;" >
        <div style="float:left; padding:8px 0px; " ><img src="../icons/edcc_text.png" height="100" width="190" /> </div>
        <div style="float:left; margin-left:30px; margin-top:10px; padding:10px; ">
            <ul class="navigation_links" >
                <li><a href="../home/" ><img src="../icons/home_green.png" width="16" height="16" /></a></li>
                <li><a href="../home/" ><strong>Home</strong></a></li>
                <?php 
                if($_SESSION['roleid'] == '1'){?>    
                <li><a href="../doc_stat/" ><strong>Document</strong></a></li>
                <li><a href="../office/office.php" ><strong>Office</strong></a></li>
                <li><a href="../user/user.php" ><strong>Users</strong></a></li>
                <?php
                }?>
                <li><a href="../acc/acc.php" ><strong>Account</strong></a></li>
            </ul>
        </div>
        <div style="float:right; margin-top:20px; " >
            <a class="logout" href="../home/logout.php" >
            <div style="float:left;" ><img src="../icons/logout_green.png" width="16" height="16" style="margin-top:3px;" /></div>
            <div style="float:left; margin-left:3px; margin-top:4px;  " >Logout</div>
            </a>    
            <div style="clear:both;" ></div>  
        </div>
        <div style="clear:both;" ></div>            
    </div>
</div>
</div>

<div style="clear:both;" ></div>
