        <div class="" style="width:100%; background:#e8e8e8; border-bottom:1px solid #bababa; " >    
        <div class="topPanel" style="width:70%; margin:0 auto; " >
            <div style="background:#e8e8e8; color:#568458;" >
                <div style="float:left; padding:5px; ">
                    <ul class="navigation_links" >
                        <li><a href="../home/" ><img src="../icons/home_green.png" width="16" height="16" /></a></li>
                        <li><a <?php $_SESSION['roleid']==1 ? print 'href="../admin/"': print 'href="../home/"'; ?>><strong>Home</strong></a></li>
                            <li><a href="../dcrrf/" ><strong>DCRRF</strong></a></li>  
                            <?php 
                            if($_SESSION['roleid'] == '1'){?>    
                            <li><a href="../doc_stat/" ><strong>Document</strong></a></li>
                            <li><a href="../office/office.php" ><strong>Office</strong></a></li>
                            <li><a href="../user/user.php" ><strong>Users</strong></a></li>
                            <?php
                            }?>                        
                        <li><a href="../acc/acc.php" ><strong>Account</strong></a></li>
                        <?php 
                        if($_SESSION['roleid'] == '1'){?>
                            <li><a id="linkaupload" href="../upload/upload.php" class="btn btn-primary btn-xs" role="button"><span class="glyphicon glyphicon-arrow-up"  ></span> Upload File</a>    
                        <?php
                        }?>    
                        <li><a id="ext" style="color:#636363;" href="../home/logout.php" ><strong>Logout</strong></a></li>
                    </ul>
                </div>
                <div style="float:right; margin-top:5px; " >
                   
                    <div style="float:left; color:#636363; ">
                        <?php print $_SESSION['useroffice']; ?>
                        &nbsp;&nbsp;|&nbsp;&nbsp;                        
                        <img src="../icons/user.png" height="14" width="14"  />&nbsp;&nbsp;<strong>Hi <?php print $_SESSION['fname']; ?> !</strong>
                    </div>
                    <div style="clear:both;" ></div>  
                </div>
                <div style="clear:both;" ></div>            
            </div>
        </div>
        </div>      
        
        <div class="topPanel" style="width:70%; margin:0 auto; " >
            <!--
            <div class="sPanel" style="  border:1px solid #ccc; background: url(../images/fountainpen.png) no-repeat left; ">
                <div style="float:left; padding:5px; " ><img src="../icons/mmmhmc.png" height="90" width="100" /> </div>-->
            <div class="sPanel" style="  border:1px solid #ccc; background: url(../images/vintage_fountain_pen.jpg) no-repeat; background-color:#a35a02; ">
                <div style="float:left; padding:5px; " ><img src="../icons/mmmhmc.png" height="90" width="100" /> <span style="font-size: 24px; color: #0c7003; text-shadow: -2px 1px 5px #fff; " ><strong>electronic Document Control Center</strong></span> </div>
                <div style="float:right;margin-right:10px;" ><img src="../icons/BPL.png" height="90" width="100" /> </div>
                <div style="clear:both;" ></div>

            </div>  

            <div class="row" style="margin-top:3px;" >
                <div class="col-md-7">
                        <?php
                        if($_SESSION['roleid'] == '1'){
                            print '<strong>Welcome Administrator!</strong>';
                        }else{?>
                        <ul id="tabnav" >
                           
                            <li <?php if(isset($lactive)){$lactive == 'ovr' ? print 'class="active"' : '';} ?>><a href="../overall/?lactive=ovr" >OVERALL</a></li>
                            <li <?php if(isset($lactive)){$lactive == 'gpp' ? print 'class="active"' : '';} ?>><a href="../gpp/?lactive=gpp" >GPP</a></li>
                            <li <?php if(isset($lactive)){$lactive == 'inf' ? print 'class="active"' : '';} ?>><a href="../interface/?lactive=inf" >INTERFACE</a></li>
                            <li <?php if(isset($lactive)){$lactive == 'own' ? print 'class="active"' : '';} ?>><a href="../own/ownmenu.php?lactive=own" >OWN</a></li>
                            
                            <?php
                            if(($_SESSION['roleid'] == '4' && $_SESSION['deptid'] != '3') || ($_SESSION['deptid'] == '3')){?>
                                <li <?php if(isset($lactive)){$lactive == 'div' ? print 'class="active"' : '';} ?>><a href="../div/?lactive=div" >DIVISION</a></li>
                            <?php
                            }?>
                              
                        </ul> 
                        <?php
                        }?>
                </div>
                <div class="col-md-5" align="right" >
                        <button id="btn_addUser" >Add User</button>
                        <img src="../icons/search-icon.png" height="24" width="24" style="border:1px solid #ccc; padding:3px; margin-bottom:0px;" />
                        <input type="text" id="search" value="<?php if(isset($searchval)){ print $searchval; } ?>" placeholder="Search username, name, office, role" style="border:1px solid #ccc; width:300px; padding:3px; margin-left:-4px; " />                
                </div>
            </div>
        </div>
