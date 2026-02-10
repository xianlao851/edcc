<?php
ini_set('display_errors',0);
error_reporting(E_ALL & ~E_NOTICE);
session_start();
$officeid = $_SESSION['officeid'];
include "../connect.php"; 
function paginate($reload, $page, $tpages, $adjacents) {
	$prevlabel = "Prev";
	$nextlabel = "Next";
	$out = '<div class="pagin">';

	// previous label
	if($page==1) {
		$out.= "<span class='span_btn' >$prevlabel</span>";
	} else if($page==2) {
		$out.= "<a class='pagination_list' val='1' href='#' >$prevlabel</a>";
	}else {
		$out.= "<a class='pagination_list' val='".($page-1)."' href='#' >$prevlabel</a>";

	}
	
	// first label
	if($page>($adjacents+1)) {
		$out.= "<a class='pagination_list' val='1' href='#' >1</a>";
	}
	// interval
	if($page>($adjacents+2)) {
		$out.= "...\n";
	}

	// pages

	$pmin = ($page>$adjacents) ? ($page-$adjacents) : 1;
	$pmax = ($page<($tpages-$adjacents)) ? ($page+$adjacents) : $tpages;
	for($i=$pmin; $i<=$pmax; $i++) {
		if($i==$page) {
			$out.= "<span class='current' val='".$i."'>$i</span>";
		}else if($i==1) {
			$out.= "<a class='pagination_list' val='1' href='#'>$i</a>";
		}else {
			$out.= "<a class='pagination_list' val='".$i."' href='#' >$i</a>";
		}
	}

	// interval

	if($page<($tpages-$adjacents-1)) {
		$out.= "...\n";
	}

	// last

	if($page<($tpages-$adjacents)) {
		$out.= "<a  class='pagination_list' val='$tpages' href='#' >$tpages</a>";
	}

	// next

	if($page<$tpages) {
		$out.= "<a class='pagination_list' val='".($page+1)."' href='#' >$nextlabel</a>";
	}else {
		$out.= "<span class='span_btn'>$nextlabel</span>";
	}
	$out.= "</div>";
	return $out;
}
	extract($_GET);

	//pagination variables
	$page = (isset($_GET['page']) && !empty($_GET['page']))?$_GET['page']:1;
	$per_page = 14; //how much records you want to show
	$adjacents  = 4; //gap between pages after number of adjacents
	$offset = ($page - 1) * $per_page;
?>
    <table>
      <thead>
        <tr>
          <th width="15%" >Originator</th>
          <th width="32%" >Title</th>
          <th width="13%" >Category</th>
          <th width="20%" >Code</th>
          <th width="12%" >Document Type</th>
          <th width="8%" >&nbsp;</th>    
        </tr>
      </thead>
    <tbody>
    <?php
    #include '../../../connect.php';
    if(isset($search)){
        $searchval = mysqli_real_escape_string($db,$searchval);
        
        $queryConcat = " 
            WHERE 
                    (
                   `tbl_document`.`status` = 'A' 
                   AND `tbl_document`.`admstatus` = 'A'
                   AND `tbl_user`.`officeid` = '$officeid'
                   )
                   
                   OR 
                   (
                   `tbl_document`.`status` = 'A' 
                   AND `tbl_document`.`admstatus` = 'A'
                   AND`tbl_docaudience`.`officeid` = '$officeid'
                   )
                   
                   OR 
                   (
                   `tbl_document`.`status` = 'A' 
                   AND `tbl_document`.`admstatus` = 'A'                   
                   AND `tbl_document`.`doctypeid` IN (1,2)
                   )
                   
                   AND
                   
                   (`tbl_document`.`title` LIKE '%$searchval%'
                    OR `tbl_document`.`category` LIKE '%$searchval%'
                    OR `tbl_document`.`code` LIKE '%$searchval%'
                    OR `tbl_document`.`keywordss` LIKE '%$searchval%'
                    OR `tbl_document`.`author` LIKE '%$searchval%'
                    OR `tbl_office`.`officeName` LIKE '%$searchval%'
                    )                   
                   
            ORDER BY `tbl_document`.`title` ASC   
             ";         
        
        /*
        $queryConcat = " 
            WHERE 
                   (
                   (	
                   `tbl_document`.`status` = 'A' 
                   AND `tbl_document`.`admstatus` = 'A'
                   AND `tbl_user`.`officeid` = '$officeid')
                   OR `tbl_docaudience`.`officeid` = '$officeid'
                   OR `tbl_document`.`doctypeid` IN (1,2))
                   
                   AND
                   
                   (`tbl_document`.`title` LIKE '%$searchval%'
                    OR `tbl_document`.`category` LIKE '%$searchval%'
                    OR `tbl_document`.`code` LIKE '%$searchval%'
                    OR `tbl_document`.`keywordss` LIKE '%$searchval%'
                    OR `tbl_document`.`author` LIKE '%$searchval%'
                    OR `tbl_office`.`officeName` LIKE '%$searchval%'
                    )                   
                   
            ORDER BY `tbl_document`.`title` ASC   
             "; 
        */
        
    }else{
         
        $queryConcat = " 
            WHERE 	
                    (
                   `tbl_document`.`status` = 'A' 
                   AND `tbl_document`.`admstatus` = 'A'
                   AND `tbl_user`.`officeid` = '$officeid'
                   )
                   
                   OR 
                   (
                   `tbl_document`.`status` = 'A' 
                   AND `tbl_document`.`admstatus` = 'A'
                   AND`tbl_docaudience`.`officeid` = '$officeid'
                   )
                   
                   OR 
                   (
                   `tbl_document`.`status` = 'A' 
                   AND `tbl_document`.`admstatus` = 'A'                   
                   AND `tbl_document`.`doctypeid` IN (1,2)
                   )
            ORDER BY `tbl_document`.`title` ASC  
             ";         
    }
        
    $numrows = 0;    
        
    $count_query   = mysqli_query($db, 
    "   SELECT `tbl_document`.`docid` AS `numrows` 
        FROM `tbl_document`
        INNER JOIN `tbl_user` ON `tbl_document`.`userid` = `tbl_user`.`userid`
        INNER JOIN `tbl_office` ON `tbl_document`.`officeid` = `tbl_office`.`officeID`
        INNER JOIN `tbl_doctype` ON `tbl_document`.`doctypeid` =  `tbl_doctype`.`doctypeid` 
        LEFT JOIN `tbl_docaudience` 
            ON  `tbl_document`.`docid` =  `tbl_docaudience`.`docid`
    $queryConcat ");
    $numrows = intval(mysqli_num_rows($count_query));
    $total_pages = ceil($numrows/$per_page);    
    $reload = 'home.php';     

    $queryList = mysqli_query($db,
    "   SELECT  `tbl_document`.`docid`, 
                `tbl_document`.`doctypeid`,
                `tbl_document`.`officeid`,
                `tbl_document`.`title`,
                `tbl_document`.`category`,
                `tbl_document`.`code`, 
                `tbl_document`.`keywordss`,
                `tbl_document`.`author`,
                `tbl_office`.`officeName`,
                `tbl_doctype`.`doctypename`
        FROM `tbl_document`
        INNER JOIN `tbl_user` ON `tbl_document`.`userid` = `tbl_user`.`userid`
        INNER JOIN `tbl_office` ON `tbl_document`.`officeid` = `tbl_office`.`officeID`
        INNER JOIN `tbl_doctype` ON `tbl_document`.`doctypeid` =  `tbl_doctype`.`doctypeid` 
        LEFT JOIN `tbl_docaudience` 
            ON  `tbl_document`.`docid` =  `tbl_docaudience`.`docid`
    $queryConcat LIMIT $offset,$per_page ");
        
    while($rowList = mysqli_fetch_array($queryList, MYSQLI_ASSOC)){
        
        $docid     = $rowList['docid']; 
        $doctype   = $rowList['doctypeid']; 
        $office    = $rowList['officeName']; 
        $title     = $rowList['title']; 
        $category  = $rowList['category']; 
        $code      = $rowList['code']; 
        $doctype   = $rowList['doctypename']; 
        $author    = $rowList['author'];
        
        ?>
                <tr>
                    <td><?php print $office; ?></td>
                    <td><?php print $title; ?></td>
                    <td><?php print $category; ?></td>
                    <td><?php print $code; ?></td>
                    <td><?php print $doctype; ?></td>
                    <td style="padding:5px;" >
                    <a onclick="btn_details(<?php print $docid; ?>)" title="view full details" style="text-decoration:underline; color:#467050; cursor:pointer;" >more details</a>
                    </td>
                </tr>   
    <?php  
    }
    if(mysqli_num_rows($queryList) == 0){?>
        <tr><td colspan="7" style="padding:5px; color:red; " >no record found...</td></tr>
    <?php
    }?>
    </tbody>			
</table>
<?php 
if(mysqli_num_rows($queryList) != 0){
    
print "<div align='center' style='margin-top:15px;' >".paginate($reload, $page, $total_pages, $adjacents)."</div><br/>";
}?>