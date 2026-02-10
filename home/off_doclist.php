<?php
//ini_set('display_errors',0);
//error_reporting(E_ALL & ~E_NOTICE);
session_start();

include "../connect.php"; 
extract($_POST);

?>
<div><input type="hidden" id="hidoffid" value="<?php print $officeid; ?>" /><button id="btn_backOffCatList" >Back</button></div>
<div style="margin-top:10px;" >
<table>
      <thead>
        <tr>
          <th width="25%" >Title</th>
          <th width="25%" >Category</th>
          <th width="15%" >Code</th>
          <th width="15%" >Keywords</th>
          <th width="15%" >Author</th>
          <th width="5%" >&nbsp;</th>    
        </tr>
      </thead>
    <tbody>
    <?php
    
    $orderBy='';
        
    if(isset($cat))
    $orderBy = 'ORDER BY `tbl_document`.`code` ASC';
    else
    $orderBy = 'ORDER BY `tbl_document`.`title` ASC';    
        
    $queryList = mysqli_query($db,
    " SELECT `tbl_document`.`docid`, `tbl_document`.`title`, `tbl_document`.`category`, `tbl_document`.`code`, `tbl_document`.`keywordss`,
    `tbl_document`.`author`, `tbl_office`.`officeName` FROM `tbl_document`
    INNER JOIN `tbl_user` ON `tbl_document`.`userid`=`tbl_user`.`userid`
    INNER JOIN `tbl_office` ON `tbl_user`.`officeid` = `tbl_office`.`officeID`
    WHERE `tbl_document`.`officeid` = '$officeid' AND `tbl_document`.`category` = '$cat' $orderBy");
    while($rowList = mysqli_fetch_array($queryList, MYSQLI_ASSOC)){
        $docid = $rowList['docid']; 
        $office = $rowList['officeName']; 
        $title = $rowList['title']; 
        $category = $rowList['category']; 
        $code = $rowList['code']; 
        $keywordss = $rowList['keywordss']; 
        $author = $rowList['author'];     
        ?>
        <tr>
            <td><?php print $title; ?></td>
            <td><?php print $category; ?></td>
            <td><?php print $code; ?></td>
            <td><?php print $keywordss; ?></td>
            <td><?php print $author; ?></td>
            <td style="padding:5px;" >
            <a onclick="btn_details(<?php print $docid; ?>)" title="view details" style="text-decoration:underline; color:blue; cursor:pointer;" >view</a>
            </td>
        </tr>
    <?php
    }
    if(mysqli_num_rows($queryList) == 0){?>
        <tr><td colspan="6" style="padding:5px; color:red; " >no record found...</td></tr>
    <?php
    }?>
    </tbody>			
</table>
</div>
