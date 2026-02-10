<div >
   <div style="border-bottom:1px solid;" ><strong>OVERALL</strong></div>
    <div style="padding:5px;" >
        <ul id="catList">
        <?php
        $qdoccat = mysqli_query($db," 
        SELECT 
            `tbl_document`.`officeid`,
            `tbl_office`.`officeName`
        FROM `tbl_document` 
        INNER JOIN `tbl_office` ON `tbl_document`.`officeid` = `tbl_office`.`officeID`
        WHERE 
            `tbl_document`.`doctypeid` = '1'
            AND `tbl_document`.`status` = 'A'
            AND `tbl_document`.`admstatus` = 'A'
        GROUP BY `tbl_document`.`officeid`
        ORDER BY `tbl_office`.`officeName` ASC
        ");
        while($rowdoccat = mysqli_fetch_array($qdoccat, MYSQLI_ASSOC)){?>
            <li><a class="a_offlist" offname="<?php  print $rowdoccat['officeName']; ?>" offid="<?php print $rowdoccat['officeid']; ?>" href="#"><?php print $rowdoccat['officeName']; ?></a></li>
        <?php    
        }
        ?>
        </ul>    
    </div>
</div>