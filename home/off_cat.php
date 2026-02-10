<?php
//ini_set('display_errors',0);
//error_reporting(E_ALL & ~E_NOTICE);


include "../connect.php"; 
extract($_POST);
?>
<div>
    <ul class="category" >
    <?php
    $queryCategory = mysqli_query($db," SELECT DISTINCT `category` FROM `tbl_document` WHERE `officeid` = '$offid' ORDER BY `category` ASC ");
    while($rowCategory = mysqli_fetch_array($queryCategory, MYSQLI_ASSOC)){?>
        <li><a class="catLink" style="cursor:pointer; text-decoration:underline; color:#4CAECF; " cat = "<?php print $rowCategory['category']; ?>" ><?php print $rowCategory['category']; ?></a></li>        
    <?php    
    }
    if(mysqli_num_rows($queryCategory) == 0){?>
        <li><label style="color:red" >No record found...</label></li>
    <?php
    }?>
    </ul>    
</div>
