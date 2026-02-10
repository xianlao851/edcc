<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ "); ?>


<?php
include "../connect.php"; 

extract($_POST);

$pol = mysqli_real_escape_string($db,$pol);
$qsrchpol = mysqli_query($db, " SELECT `docid`, `title`,`code` FROM `tbl_document` WHERE CONCAT(`code`,' ',`title`) LIKE '%$pol%' AND `status` = 'A' AND `admstatus` = 'A' LIMIT 20 ");

if(mysqli_num_rows($qsrchpol) != 0){
   
while($rsrchpol = mysqli_fetch_array($qsrchpol, MYSQLI_ASSOC)){ ?>

    <li class="list-group-item liitemlist" > 
        <div class="row" >
        <div class="col-md-8">
            <?php print '('.$rsrchpol['code'].') - '.$rsrchpol['title']; ?> 
            <input type="hidden" class="doctitle" value='<?php print htmlentities($rsrchpol['title'],ENT_QUOTES);?>'  />
            <input type="hidden" class="doccode" value="<?php print $rsrchpol['code']; ?>"  />
            <input type="hidden" class="docid" value="<?php print $rsrchpol['docid']; ?>"  />
        </div>

        <div class="col-md-4 action_aria">
            
            <div class="btn-group">
                <input type="checkbox" class="chkbxitem" />

            </div>

        </div><!-- /.col-md-4 -->       
        </div> 

    </li>

<?php
}

}else{?>
<li class="list-group-item" > No result found.</li>

<?php
}?>

