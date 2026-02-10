<?php
include "connect.php"; 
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
          <th width="25%" >Title</th>
          <th width="20%" >Category</th>
          <th width="10%" >Code</th>
          <th width="20%" >Keywords</th>
          <th width="20%" >Author</th>
          <th width="5%" >&nbsp;</th>    
        </tr>
      </thead>
    <tbody>
    <?php
    #include '../../../connect.php';
    if(isset($search)){
        if($selectOpt == '1'){
            $queryConcat = "WHERE `tbl_document`.`title` LIKE '%$searchval%' ORDER BY `tbl_document`.`title` ASC";
        }else if($selectOpt == '2'){
            $queryConcat = "WHERE `tbl_document`.`category` LIKE '%$searchval%' ORDER BY `tbl_document`.`category` ASC";
        }else if($selectOpt == '3'){
            $queryConcat = "WHERE `tbl_document`.`code` LIKE '%$searchval%' ORDER BY `tbl_document`.`code` ASC";
        }else if($selectOpt == '4'){
            $queryConcat = "WHERE `tbl_document`.`keywords` LIKE '%$searchval%' ORDER BY `tbl_document`.`keywords` ASC";
        }else if($selectOpt == '5'){
            $queryConcat = "WHERE `tbl_document`.`author` LIKE '%$searchval%' ORDER BY `tbl_document`.`author` ASC";
        }
    }else{
        $queryConcat = "ORDER BY `tbl_document`.`docid` ASC";
    }
        
    $numrows = 0;
    $count_query   = mysqli_query($db, " SELECT `tbl_document`.`docid` AS `numrows` FROM `tbl_document` 
    $queryConcat ");
    $numrows = intval(mysqli_num_rows($count_query));
    $total_pages = ceil($numrows/$per_page);    
    $reload = 'home.php';      

    $queryList = mysqli_query($db,
    " SELECT `tbl_document`.`docid`, `tbl_document`.`title`, `tbl_document`.`category`, `tbl_document`.`code`, `tbl_document`.`keywords`,
    `tbl_document`.`author` FROM `tbl_document`
    $queryConcat LIMIT $offset,$per_page ");
    while($rowList = mysqli_fetch_array($queryList, MYSQL_ASSOC)){
        $docid = $rowList['docid']; 
        $title = $rowList['title']; 
        $category = $rowList['category']; 
        $code = $rowList['code']; 
        $keywords = $rowList['keywords']; 
        $author = $rowList['author'];     
        ?>
        <tr>      
            <td><?php print $title; ?></td>
            <td><?php print $category; ?></td>
            <td><?php print $code; ?></td>
            <td><?php print $keywords; ?></td>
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
<?php
if(mysqli_num_rows($queryList) != 0){
print "<div align='center' style='margin-top:15px;' >".paginate($reload, $page, $total_pages, $adjacents)."</div><br/>";
}?>