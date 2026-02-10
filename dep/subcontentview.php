<div >
   <div id="divpol" style="border-bottom:1px solid; cursor:pointer;" ><strong>DIVISION POLICIES</strong></div>
    <?php
    include '../connect.php';    
    extract($_POST);    
    ?>
    <div style="padding:5px;"><strong><?php print $offname.'-'.$suboffname; ?></strong></div>
    <div style="padding:5px;" >
        <ul id="catList">
        <?php
        $qdoccat = mysqli_query($db," 
        SELECT 
            `tbl_document`.`category`
        FROM `tbl_document` 
        WHERE `tbl_document`.`suboffid` = '$suboffid'
        GROUP BY `tbl_document`.`category`
        ");
        while($rowdoccat = mysqli_fetch_array($qdoccat, MYSQLI_ASSOC)){?>
            <li><a class="a_subcat" suboffid='<?php print $suboffid; ?>' offid='<?php print $offid; ?>' catn="<?php print $rowdoccat['category'] ?>" href="#"><?php print $rowdoccat['category']; ?></a></li>
        <?php    
        }
        if(mysqli_num_rows($qdoccat) == 0){
            print '<li style="color:red;" >No record found.</li>';
        }
        ?>
        </ul>    
    </div>
</div>