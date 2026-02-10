<?php
//ini_set('display_errors',0);
//error_reporting(E_ALL & ~E_NOTICE);

//session_start();
//$officeid = $_SESSION['officeid'];
if(!isset($_SESSION)) 
session_start();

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
	$per_page = 20; //how much records you want to show
	$adjacents  = 4; //gap between pages after number of adjacents
	$offset = ($page - 1) * $per_page;
?>



    <table>
      <thead>
        <tr>
          
          <th width="15%" ><i class="fa fa-hashtag" aria-hidden="true"></i> Document No.</th>
          <th width="11%" ><i class="fa fa-calendar" aria-hidden="true"></i> Date Requested</th>
          <th width="48%" ><i class="fa fa-file-text-o" aria-hidden="true"></i> Document Title</th>
          <th width="10%" ><i class="fa fa-cubes" aria-hidden="true"></i> Document Type</th>
          <th width="8%" ><i class="fa fa-commenting-o" aria-hidden="true"></i> Remarks</th>
          <th width="8%" align="center" style="text-align: center;" ><i class="fa fa-hand-o-up" aria-hidden="true"></i> Action</th>    
        </tr>
      </thead>
    <tbody>
    <?php
    #include '../../../connect.php';

    #print $officeid;
    $officeid = $_SESSION['officeid'];

    $qconcat = "";      

    if($_SESSION['roleid'] == '1'){

        if(isset($slct_office)){
            if($slct_office != '0')
            $qconcat .= "AND `tbl_doc_stat`.`officeid` LIKE '$slct_office'";
        }else{
            $qconcat .= "AND `tbl_doc_stat`.`officeid` = '$officeid'";
        }   

    }else{
        
        $qconcat .= "AND `tbl_doc_stat`.`officeid` = '$officeid'";
    }




    $numrows = 0;    
        
    $count_query   = mysqli_query($db, 
    "   SELECT `tbl_doc_stat`.`docstatid` AS `numrows` 
        FROM `tbl_doc_stat`
        WHERE              
            DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') >= '2023'
            AND `tbl_doc_stat`.`status` = 'A'
            AND `tbl_doc_stat`.`dcc_chair_return` IS NULL 
            $qconcat ");
    $numrows = intval(mysqli_num_rows($count_query));
    $total_pages = ceil($numrows/$per_page);    
    $reload = 'home.php';     

    $queryList = mysqli_query($db,
    "   SELECT  
                `tbl_doc_stat`.`docstatid`, 
                `tbl_doc_stat`.`docid`, 
                `tbl_doc_stat`.`doccode`, 
                `tbl_doc_stat`.`doctitle`,
                `tbl_doc_stat`.`manualtitle`,
                DATE_FORMAT(`tbl_doc_stat`.`datesubmit`,'%M %d, %Y') AS `datesubmit`,
                `tbl_doc_stat`.`status`,
                `tbl_doc_stat`.`stat`,
                `tbl_doctype`.`doctypename`
        FROM 
        	`tbl_doc_stat`
        INNER JOIN
        	`tbl_doctype` ON `tbl_doctype`.`doctypeid` = `tbl_doc_stat`.`doctypeid`
        WHERE 

            DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') >= '2023'
            AND `tbl_doc_stat`.`status` = 'A'
            AND `tbl_doc_stat`.`dcc_chair_return` IS NULL 

            $qconcat ORDER BY `tbl_doc_stat`.`docstatid` DESC LIMIT $offset,$per_page  ");
         
    while($rowList = mysqli_fetch_array($queryList, MYSQLI_ASSOC)){
        
        $docstatid = $rowList['docstatid']; 
        $docid     = $rowList['docid']; 
        $doccode   = $rowList['doccode']; 
        $mantitle  = $rowList['manualtitle']; 
        $doctitle  = $rowList['doctitle']; 
        $reqdate   = $rowList['datesubmit']; 
        $doctypename = $rowList['doctypename']; 
        ?>
                <tr>
                    
                        <?php 
                        // if($rowList['stat'] == 'N')
                        //     print 'New'; 
                        // else if($rowList['stat'] == 'R')
                        //     print 'Revision'; 
                        // else if($rowList['stat'] == 'D')
                        //     print 'Deletion'; 
                        // else if($rowList['stat'] == 'C')
                        //     print 'Cancelled';                     
                        ?>
                    
                    <td><?php print $doccode; ?></td>
                    <td><?php print $reqdate; ?></td>
                    <td><?php print $doctitle; ($rowList['status'] == 'D') ? print '&nbsp;<span style="color:red;" >(Deleted by DCC)</span>' : ''; ?></td>
                    <td><?php print $doctypename; ?></td>
                    <td><span style="color: red;" >Unsettled</span></td>
                    <td style="padding:5px;" align="center" >
                        <a role="button" onclick="btn_details(<?php print $docstatid; ?>)" title="View DCC Remarks" class="btn btn-primary btn-xs" data-toggle="tooltip" ><span class="glyphicon glyphicon-pencil" ></span></a>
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