<?php
include 'connect.php';

$qform = mysqli_query($db," SELECT `path` FROM `tbl_forms` ");
while($rowmoveform = mysqli_fetch_array($qform, MYSQLI_ASSOC)){
    $formpath = $rowmoveform['path'];
    #rename("user/".$formpath, "forms/".$formpath);
    
    $source_file = 'files/'.$formpath;
    $destination_path = 'forms/';
    rename($source_file, $destination_path . pathinfo($source_file, PATHINFO_BASENAME));
    
}

?>
