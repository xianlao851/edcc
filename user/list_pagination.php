<?php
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
	$per_page = 15; //how much records you want to show
	$adjacents  = 4; //gap between pages after number of adjacents
	$offset = ($page - 1) * $per_page;
?>
    <table>
      <thead>
        <tr>
          <th width="25%" >Username</th>
          <th width="40%" >Name</th>
          <th width="20%" >Office</th>
          <th width="10%" >Role</th>
          <th width="5%" >&nbsp;</th>    
        </tr>
      </thead>
    <tbody>
    <?php
    #include '../../../connect.php';
    if(isset($search)){
        $searchval = mysqli_real_escape_string($db,$searchval);
        
        $userID = $_SESSION['userid']; 
        $activitymessage = "Searched User Account '".$searchval."'";
        $qaudtrail = mysqli_query($db," INSERT INTO `tbl_audittrail` (`trailid`, `activity`, `userid`, `date`) VALUES (NULL, '$activitymessage', '$userID', NOW()) ");    
        
        $queryConcat = "
            WHERE 
                `tbl_user`.`username` LIKE '%$searchval%' 
                OR `tbl_office`.`officeName` LIKE '%$searchval%' 
                OR `tbl_role`.`rolename` LIKE '%$searchval%' 
                OR CONCAT(`tbl_user`.`fname`,' ',`tbl_user`.`mname`,' ', `tbl_user`.`lname`) LIKE '%$searchval%'
            ORDER BY `tbl_user`.`lname` ASC ";

    }else{
        $queryConcat = "ORDER BY `tbl_user`.`lname` ASC";
    }
        
    $numrows = 0;
    $count_query   = mysqli_query($db, " 
        SELECT 
            `tbl_user`.`userid` AS `numrows` 
        FROM `tbl_user` 
        INNER JOIN `tbl_role` ON `tbl_user`.`roleid` = `tbl_role`.`roleid`
        INNER JOIN `tbl_office` ON `tbl_user`.`officeid` = `tbl_office`.`officeID`
    $queryConcat ");
    $numrows = intval(mysqli_num_rows($count_query));
    $total_pages = ceil($numrows/$per_page);    
    $reload = 'user.php';      

    $queryList = mysqli_query($db,
    " SELECT 
        `tbl_user`.`userid`, 
        `tbl_user`.`fname`, 
        `tbl_user`.`mname`, 
        `tbl_user`.`lname`,
        CONCAT(`tbl_user`.`fname`,' ',`tbl_user`.`mname`,' ', `tbl_user`.`lname`) AS `fullname`,
        `tbl_user`.`roleid`, 
        `tbl_user`.`username`, 
        `tbl_office`.`officeName`,
        `tbl_role`.`rolename` 
    FROM `tbl_user`
    INNER JOIN `tbl_role` ON `tbl_user`.`roleid` = `tbl_role`.`roleid`
    INNER JOIN `tbl_office` ON `tbl_user`.`officeid` = `tbl_office`.`officeID`
    $queryConcat LIMIT $offset,$per_page ");
    while($rowList = mysqli_fetch_array($queryList, MYSQLI_ASSOC)){
        $userid = $rowList['userid']; 
        $username = $rowList['username']; 
        $name = $rowList['lname'].', '.$rowList['fname'].' '.$rowList['mname'] ; 
        $rolename = $rowList['rolename'];  
        $officename = $rowList['officeName']; 
        ?>
        <tr>      
            <td><?php print $username; ?></td>
            <td><?php print $name; ?></td>
            <td><?php print $officename; ?></td>
            <td><?php print $rolename; ?></td>
            <td style="padding:5px;" >
            <a onclick="btn_details(<?php print $userid.','.$page; ?>)" title="view details" style="text-decoration:underline; color:blue; cursor:pointer;" >view</a>
            </td>
        </tr>
    <?php
    }
    if(mysqli_num_rows($queryList) == 0){?>
        <tr><td colspan="4" style="padding:5px; color:red; " >no record found...</td></tr>
    <?php
    }?>
    </tbody>			
</table>
<?php
if(mysqli_num_rows($queryList) != 0){
print "<div align='center' style='margin-top:15px;' >".paginate($reload, $page, $total_pages, $adjacents)."</div><br/>";
}?>