<div >
   <div style="border-bottom:1px solid;" ><strong>DIVISION</strong></div>
    <div style="padding:5px;" >
        <ul id="catList">
        <?php
        $soffid = $_SESSION["officeid"];
        $sdivid = $_SESSION['deptid'];
            
        if($_SESSION['roleid'] == '4' && $sdivid != '3'){
            $qdoccat = mysqli_query($db," 
            SELECT 
                `tbl_document`.`officeid`,
                `tbl_office`.`officeName`
            FROM `tbl_document` 
            INNER JOIN `tbl_office` ON `tbl_document`.`officeid` = `tbl_office`.`officeID`
            INNER JOIN `tbl_division` ON `tbl_office`.`deptID` = `tbl_division`.`deptID`
            WHERE 
                `tbl_document`.`status` = 'A'
                AND `tbl_document`.`admstatus` = 'A'
                AND `tbl_division`.`deptID` <> '3'
                AND `tbl_document`.`officeid` <> '$soffid'
                AND `tbl_division`.`deptID`= '$sdivid'
            GROUP BY `tbl_document`.`officeid`
            ORDER BY `tbl_office`.`officeName` ASC
            ");            
        }else if($sdivid == '3'){
             $qdoccat = mysqli_query($db," 
            SELECT 
                `tbl_document`.`officeid`,
                `tbl_office`.`officeName`
            FROM `tbl_document` 
            INNER JOIN `tbl_office` ON `tbl_document`.`officeid` = `tbl_office`.`officeID`
            INNER JOIN `tbl_division` ON `tbl_office`.`deptID` = `tbl_division`.`deptID`
            WHERE 
                `tbl_document`.`status` = 'A'
                AND `tbl_document`.`admstatus` = 'A'
                AND `tbl_document`.`officeid` <> '$soffid'
                AND `tbl_division`.`deptID`= '$sdivid'
            GROUP BY `tbl_document`.`officeid`
            ORDER BY `tbl_office`.`officeName` ASC
            ");            
        }
    

        while($rowdoccat = mysqli_fetch_array($qdoccat, MYSQLI_ASSOC)){?>
            <li><a class="a_offlist" offname="<?php  print $rowdoccat['officeName']; ?>" offid="<?php print $rowdoccat['officeid']; ?>" href="#"><?php print $rowdoccat['officeName']; ?></a></li>
        <?php    
        }
        ?>
        </ul>    
    </div>
</div>