<div >
   <div style="border-bottom:1px solid;" ><strong>DIVISION POLICIES</strong></div>
    <div style="padding:5px;" >

        <?php
        $counter = 1;
        $subcounter = 1;
        $querydiv = mysqli_query($db,"SELECT `deptID`, `deptName` FROM `tbl_division` ORDER BY `deptName`");
        while($rowdiv = mysqli_fetch_array($querydiv, MYSQLI_ASSOC)){?>
            <div class="divs" style="cursor:pointer; padding:5px;" dvsn = "dvsn<?php print $counter; ?>" ><strong><?php print $rowdiv['deptName']; ?></strong></div>
            <div class="suboff" id="dvsn<?php print $counter;?>" style="padding-left:20px;" >
                <?php
                $divid = $rowdiv['deptID'];                                              
                $qoff = mysqli_query($db,"SELECT `officeID`, `officeName` FROM `tbl_office` WHERE `deptID` = '$divid' ORDER BY `officeName`");
                
                while($roff = mysqli_fetch_array($qoff, MYSQLI_ASSOC) ){
                    
                    $offid = $roff['officeID'];
                    
                    $qsuboff = mysqli_query($db,"SELECT `suboffid`, `suboffdesc` FROM `tbl_sub_office` WHERE `offid` = '$offid' ORDER BY `suboffdesc`");
                    if(mysqli_num_rows($qsuboff) != 0){?>
                        <span class="suboffname" subc="subc<?php print $subcounter; ?>" subcoffid="<?php print $offid; ?>" subcoffname="<?php print $roff['officeName']; ?>" style="cursor: pointer;" ><?php print $roff['officeName']; ?></span><br />  
                        <div style="padding-left:20px;" class="subdvclass" id="subc<?php print $subcounter;?>" >
                            <a class="a_offlist" offname="<?php  print $roff['officeName']; ?>" offid="<?php print $roff['officeID']; ?>" href="#"><?php print $roff['officeName']; ?></a><br />                             
                        <?php
                        while($rsuboff =  mysqli_fetch_array($qsuboff, MYSQLI_ASSOC) ){?>
            
                            <a class="a_subofflist" offname="<?php  print $roff['officeName']; ?>" suboffname="<?php print $rsuboff['suboffdesc']; ?>" suboffid="<?php print $rsuboff['suboffid']; ?>" offid="<?php print $roff['officeID']; ?>" href="#">><?php print $rsuboff['suboffdesc']; ?></a><br /> 
                            

                    <?php 
                        }?>
                        </div>
                    <?php  
                    }else{?>
                    <a class="a_offlist" offname="<?php  print $roff['officeName']; ?>" offid="<?php print $roff['officeID']; ?>" href="#"><?php print $roff['officeName']; ?></a><br />
                <?php
                    } 
                    $subcounter++;   
                }?>
            </div>        
        <?php 
        $counter++;                                                             
        }    
        ?>
    </div>
</div>