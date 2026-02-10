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
	$per_page = 10; //how much records you want to show
	$adjacents  = 4; //gap between pages after number of adjacents
	$offset = ($page - 1) * $per_page;
?>
    <table>
      <thead>
        <tr>
          <th width="15%" >Office</th>
          <th width="20%" >Title</th>
          <th width="20%" >Category</th>
          <th width="10%" >Code</th>
          <th width="15%" >Keywords</th>
          <th width="15%" >Author</th>
          <th width="5%" >&nbsp;</th>    
        </tr>
      </thead>
    <tbody>
    <?php
    #include '../../../connect.php';
    if(isset($search)){
        $searchval = mysqli_real_escape_string($db,$searchval);
        if($selectOpt == '1'){
            if($_SESSION['roleid'] == '1')
            $queryConcat = "WHERE `tbl_document`.`title` LIKE '%$searchval%' ORDER BY `tbl_document`.`title` ASC";
            else
            $queryConcat = "WHERE `tbl_document`.`title` LIKE '%$searchval%' AND `tbl_user`.`officeid` = '$officeid' 
            ORDER BY `tbl_document`.`title` ASC";    
        }else if($selectOpt == '2'){
            if($_SESSION['roleid'] == '1')
            $queryConcat = "WHERE `tbl_document`.`category` LIKE '%$searchval%' ORDER BY `tbl_document`.`category` ASC";
            else
            $queryConcat = "WHERE `tbl_document`.`category` LIKE '%$searchval%' AND `tbl_user`.`officeid` = '$officeid' 
            ORDER BY `tbl_document`.`category` ASC";                  
        }else if($selectOpt == '3'){
            if($_SESSION['roleid'] == '1')
            $queryConcat = "WHERE `tbl_document`.`code` LIKE '%$searchval%' ORDER BY `tbl_document`.`code` ASC";
            else
            $queryConcat = "WHERE `tbl_document`.`code` LIKE '%$searchval%' AND `tbl_user`.`officeid` = '$officeid' 
            ORDER BY `tbl_document`.`code` ASC";                
        }else if($selectOpt == '4'){
            if($_SESSION['roleid'] == '1')
            $queryConcat = "WHERE `tbl_document`.`keywordss` LIKE '%$searchval%' ORDER BY `tbl_document`.`keywordss` ASC";
            else
            $queryConcat = "WHERE `tbl_document`.`keywordss` LIKE '%$searchval%' AND `tbl_user`.`officeid` = '$officeid' 
            ORDER BY `tbl_document`.`keywordss` ASC";               
        }else if($selectOpt == '5'){
            if($_SESSION['roleid'] == '1')
            $queryConcat = "WHERE `tbl_document`.`author` LIKE '%$searchval%' ORDER BY `tbl_document`.`author` ASC";
            else
            $queryConcat = "WHERE `tbl_document`.`author` LIKE '%$searchval%' AND `tbl_user`.`officeid` = '$officeid' 
            ORDER BY `tbl_document`.`author` ASC";               
        }else if($selectOpt == '0' && $searchval == ''){
            if($_SESSION['roleid'] == '1')
            $queryConcat = "ORDER BY `tbl_document`.`docid` ASC";
            else
            $queryConcat = "WHERE `tbl_user`.`officeid` = '$officeid' ORDER BY `tbl_document`.`title` ASC";               
        }
    }else if(isset($office)){
            if($selectOpt == '6' || $selectOpt == '7'){
                $queryConcat = "WHERE `tbl_user`.`officeid` = '$offid' ORDER BY `tbl_document`.`title` ASC";
            }
        
    }else{
        if($_SESSION['roleid'] == '1')
        $queryConcat = "ORDER BY `tbl_document`.`title` ASC";
        else
        $queryConcat = "WHERE `tbl_user`.`officeid` = '$officeid' ORDER BY `tbl_document`.`title` ASC";    
    }
        
    $numrows = 0;
    $count_query   = mysqli_query($db, " SELECT `tbl_document`.`docid` AS `numrows` FROM `tbl_document`
    INNER JOIN `tbl_user` ON `tbl_document`.`userid`=`tbl_user`.`userid`
    $queryConcat ");
    $numrows = intval(mysqli_num_rows($count_query));
    $total_pages = ceil($numrows/$per_page);    
    $reload = 'home.php';      

    $queryList = mysqli_query($db,
    " SELECT `tbl_document`.`docid`, `tbl_document`.`title`, `tbl_document`.`category`, `tbl_document`.`code`, `tbl_document`.`keywordss`,
    `tbl_document`.`author`, `tbl_office`.`officeName` FROM `tbl_document`
    INNER JOIN `tbl_user` ON `tbl_document`.`userid`=`tbl_user`.`userid`
    INNER JOIN `tbl_office` ON `tbl_user`.officeid = `tbl_office`.`officeID`
    $queryConcat LIMIT $offset,$per_page ");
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
            <td><?php print $office; ?></td>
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
        <tr><td colspan="7" style="padding:5px; color:red; " >no record found...</td></tr>
    <?php
    }?>
    </tbody>			
</table>
<?php
if(mysqli_num_rows($queryList) != 0){
print "<div align='center' style='margin-top:15px;' >".paginate($reload, $page, $total_pages, $adjacents)."</div><br/>";
}?>