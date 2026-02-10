<div >
   <div style="border-bottom:1px solid;" ><strong>DIVISION</strong></div>
    <div style="padding:5px;" >
        <!--
        <ul id="catList">
        <?php
        /*
        $qdoccat = mysqli_query($db," 
        SELECT 
            `tbl_document`.`officeid`,
            `tbl_office`.`officeName`
        FROM `tbl_document` 
        INNER JOIN `tbl_office` ON `tbl_document`.`officeid` = `tbl_office`.`officeID`
        GROUP BY `tbl_document`.`officeid`
        ORDER BY `tbl_office`.`officeName` ASC
        ");
        while($rowdoccat = mysqli_fetch_array($qdoccat, MYSQLI_ASSOC)){ */?>
            <li><a class="a_offlist" offname="<?php  #print $rowdoccat['officeName']; ?>" offid="<?php #print $rowdoccat['officeid']; ?>" href="#"><?php #print $rowdoccat['officeName']; ?></a></li>
        <?php    
        #}
        ?>
        </ul>-->    
        
        <?php
        $counter = 1;
        $querydiv = mysqli_query($db,"SELECT `deptID`, `deptName` FROM `tbl_division` ORDER BY `deptName`");
        while($rowdiv = mysqli_fetch_array($querydiv, MYSQLI_ASSOC)){?>
            <div class="divs" style="cursor:pointer; padding:5px;" dvsn = "dvsn<?php print $counter; ?>" ><strong><?php print $rowdiv['deptName']; ?></strong></div>
            <div class="suboff" id="dvsn<?php print $counter;?>" style="padding-left:20px;" >
                <?php
                $divid = $rowdiv['deptID'];                                              
                $qoff = mysqli_query($db,"SELECT `officeID`, `officeName` FROM `tbl_office` WHERE `deptID` = '$divid' ORDER BY `officeName`");
                while($roff = mysqli_fetch_array($qoff, MYSQLI_ASSOC) ){?>
                    <a class="a_offlist" offname="<?php  print $roff['officeName']; ?>" offid="<?php print $roff['officeID']; ?>" href="#"><?php print $roff['officeName']; ?></a><br />
                <?php    
                }?>
            </div>        
        <?php 
        $counter++;                                                             
        }    
        ?>
    </div>
</div>