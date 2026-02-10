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
		$out.= "<a class='pagination_form' val='1' href='#' >$prevlabel</a>";
	}else {
		$out.= "<a class='pagination_form' val='".($page-1)."' href='#' >$prevlabel</a>";

	}
	
	// first label
	if($page>($adjacents+1)) {
		$out.= "<a class='pagination_form' val='1' href='#' >1</a>";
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
			$out.= "<a class='pagination_form' val='1' href='#'>$i</a>";
		}else {
			$out.= "<a class='pagination_form' val='".$i."' href='#' >$i</a>";
		}
	}

	// interval

	if($page<($tpages-$adjacents-1)) {
		$out.= "...\n";
	}

	// last

	if($page<($tpages-$adjacents)) {
		$out.= "<a  class='pagination_form' val='$tpages' href='#' >$tpages</a>";
	}

	// next

	if($page<$tpages) {
		$out.= "<a class='pagination_form' val='".($page+1)."' href='#' >$nextlabel</a>";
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
          <th width="10%" >Code</th>
          <th width="15%" >File</th>
          <th width="5%" >&nbsp;</th>    
        </tr>
      </thead>
    <tbody>
    <?php
    #include '../../../connect.php';
    if(isset($search)){
        $searchval = mysqli_real_escape_string($db,$searchval);
        if($selectOpt == '8'){
            if($_SESSION['roleid'] == '1' || $_SESSION['roleid'] == '3')
            $queryConcat = "WHERE `tbl_forms`.`title` LIKE '%$searchval%' ORDER BY `tbl_forms`.`title` ASC";
            else
            $queryConcat = "WHERE `tbl_forms`.`title` LIKE '%$searchval%' AND `tbl_document`.`officeid` = '$officeid' 
            ORDER BY `tbl_forms`.`title` ASC";    
        }
    }
        
    $numrows = 0;
    $count_query   = mysqli_query($db, " SELECT `tbl_forms`.`formid` AS `numrows` FROM `tbl_forms`
    INNER JOIN `tbl_document` ON `tbl_forms`.`docid`=`tbl_document`.`docid`
    $queryConcat ");
    $numrows = intval(mysqli_num_rows($count_query));
    $total_pages = ceil($numrows/$per_page);    
    $reload = 'home.php';      

    $queryList = mysqli_query($db,
    " SELECT `tbl_forms`.`formid`, `tbl_forms`.`title`, `tbl_forms`.`path`, `tbl_document`.`officeid`, `tbl_document`.`code` FROM `tbl_forms`
    INNER JOIN `tbl_document` ON `tbl_forms`.`docid`=`tbl_document`.`docid`
    $queryConcat LIMIT $offset,$per_page ");
    while($rowList = mysqli_fetch_array($queryList, MYSQLI_ASSOC)){
        $formid = $rowList['formid'];
        $title = $rowList['title'];
        
        $offid = $rowList['officeid'];
        $queryofficename = mysqli_query($db," SELECT `officeName` FROM `tbl_office` WHERE `officeID` = '$offid' ");
        $resultqueryofficename = mysqli_fetch_array($queryofficename, MYSQLI_ASSOC);
        $officename = $resultqueryofficename['officeName'];
        
        $doccode = $rowList['code'];
        $filename = $rowList['path'];     
        ?>
        <tr>
            <td><?php print $officename; ?></td>
            <td><?php print $title; ?></td>
            <td><?php print $doccode; ?></td>
            <td><a href="../edit/formview.php?formid=<?php print $formid; ?>" ><?php print $filename; ?></a></td>
            <td style="padding:5px;" >
                <a onclick="btn_forms(<?php print $formid; ?>)" title="view details" style="text-decoration:underline; color:blue; cursor:pointer;" >view</a>
            </td>
        </tr>
    <?php
    }
    if(mysqli_num_rows($queryList) == 0){?>
        <tr><td colspan="5" style="padding:5px; color:red; " >no record found...</td></tr>
    <?php
    }?>
    </tbody>			
</table>
<?php
if(mysqli_num_rows($queryList) != 0){
print "<div align='center' style='margin-top:15px;' >".paginate($reload, $page, $total_pages, $adjacents)."</div><br/>";
}?>