<?php
ini_set('display_errors',0);
error_reporting(E_ALL & ~E_NOTICE);
session_start();
$officeid = $_SESSION['officeid'];
include "../connect.php"; 

extract($_GET);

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
	

	//pagination variables
	$page = (isset($_GET['page']) && !empty($_GET['page']))?$_GET['page']:1;
	$per_page = 20; //how much records you want to show
	$adjacents  = 4; //gap between pages after number of adjacents
	$offset = ($page - 1) * $per_page;
?>

    <div style=" overflow-x: scroll;  " >
    <div style=" width: 2100px; " >
    <table border="1" style=" border-collapse:collapse; font-size:11px; font-family:Arial Narrow; " cellpadding="0" cellspacing="0"  >
      <thead>
        <tr>
            <th width="2%" >&nbsp;</th>
            <th width="4%" >Document ID #</th>
            <th width="11%" >Document Code</th>
            <th width="4%" >Date of Submission</th>
            <th width="3%" >&nbsp;</th>
            <th width="6%" colspan="2" >DCC Member</th>
            <th width="6%" colspan="2" >RTO (DCC Member)</th>       
            <th width="6%" colspan="2" >DCC Chair</th>
            <th width="6%" colspan="2" >RTO (DCC Chair)</th> 
            <th width="6%" colspan="2" >QMR</th>
            <th width="6%" colspan="2" >RTO(QMR)</th>
            <th width="6%" colspan="2" >Approval</th>
            <th width="6%" colspan="2" >RTO (Approval)</th>
            <th width="25%" >Document Title</th>
            <th width="3%" >&nbsp;</th>
        </tr>
      
        <tr>
            <td colspan="5" >&nbsp;</td>
            
            <td>Date Given</td>
            <td>Date Returned</td>
            <td>Date Given</td>
            <td>Date Returned</td> 
            <td>Date Given</td>
            <td>Date Returned</td> 
            <td>Date Given</td>
            <td>Date Returned</td> 
            <td>Date Given</td>
            <td>Date Returned</td>   
            <td>Date Given</td>
            <td>Date Returned</td> 
            <td>Date Given</td>
            <td>Date Returned</td>                                             
            <td>Date Given</td>
            <td>Date Returned</td> 
            <td>&nbsp;</td>
            <td>&nbsp;</td>  
        </tr>
        </thead>        
    <tbody>
    <?php
        
    $queryConcat = "WHERE `tbl_doc_stat`.`status` = 'A'";


    if(isset($year))
    $queryConcat .= " AND DATE_FORMAT(`userdate`, '%Y') = '$year' ";
    else
    $queryConcat .= " AND DATE_FORMAT(`userdate`, '%Y') = DATE_FORMAT(NOW(), '%Y') ";

    if(isset($filter)){
        if($filter == '1')
        $queryConcat .= " AND (`tbl_doc_stat`.`docno` IS NULL OR `tbl_doc_stat`.`docno` = '') ";  
        else if($filter == '2')  
        $queryConcat .= " AND (`tbl_doc_stat`.`docno` IS NOT NULL AND `tbl_doc_stat`.`docno` <> '') "; 
    }

    if(isset($search)){

        $searchval = mysqli_real_escape_string($db,$searchval);

        if(trim($search) != '')
        $queryConcat .= " AND ( `tbl_doc_stat`.`docno` LIKE '%$searchval%' OR `tbl_doc_stat`.`doccode` LIKE '%$searchval%' OR `tbl_doc_stat`.`doctitle` LIKE '%$searchval%' ) ";

    }else{


        if($_SESSION['roleid'] == '1' || $_SESSION['roleid'] == '3'){
             
            if(isset($_SESSION['dccroleid'])){

                $dccmemid = $_SESSION['dccmemid'];

                if($_SESSION['dccroleid'] == '2'){

                    if(isset($dcc_stat)){

                        if($dcc_stat == 'S')
                        $queryConcat .= " AND `dccmemid` = '$dccmemid' AND `dcc_mem_date_give` IS NOT NULL AND `dcc_mem_date_return` IS NOT NULL ";

                        else if($dcc_stat == 'U')
                        $queryConcat .= " AND `dccmemid` = '$dccmemid' AND `dcc_mem_date_give` IS NOT NULL AND `dcc_mem_date_return` IS NULL ";

                    }/*else{
                        $queryConcat .= " AND `dcc_mem_date_give` IS NOT NULL AND `dcc_mem_date_return` IS NULL ";
                    }*/

                }


                if($_SESSION['dccroleid'] == '3'){

                    if(isset($dcc_stat)){

                        if($dcc_stat == 'S')
                        $queryConcat .= " AND `dcc_chair_id` = '$dccmemid' AND `dcc_chair_give` IS NOT NULL AND `dcc_chair_return` IS NOT NULL ";

                        else if($dcc_stat == 'U')
                        $queryConcat .= " AND `dcc_chair_id` = '$dccmemid' AND `dcc_chair_give` IS NOT NULL AND `dcc_chair_return` IS NULL ";

                    }/*else{
                        $queryConcat .= " AND `dcc_chair_give` IS NOT NULL AND `dcc_chair_return` IS NULL ";
                    }*/

                }


                if($_SESSION['dccroleid'] == '4'){

                    if(isset($dcc_stat)){

                        if($dcc_stat == 'S')
                        $queryConcat .= " AND `dcc_qmr_id` = '$dccmemid' AND `qmr_date_give` IS NOT NULL AND `qmr_date_return` IS NOT NULL ";

                        else if($dcc_stat == 'U')
                        $queryConcat .= " AND `dcc_qmr_id` = '$dccmemid' AND `qmr_date_give` IS NOT NULL AND `qmr_date_return` IS NULL ";

                    }/*else{
                        $queryConcat .= " AND `qmr_date_give` IS NOT NULL AND `qmr_date_return` IS NULL ";
                    }*/

                }


            }

        } 

    }

    $queryConcat .= " ORDER BY `tbl_doc_stat`.`docno` DESC ";
    
    #print $queryConcat.'-'.$_SESSION['dccroleid'];

    unset($splitDocNo);
    $splitDocNo = array();
        
    $numrows = 0;
    $count_query   = mysqli_query($db, " SELECT `tbl_doc_stat`.`docstatid` AS `numrows` FROM `tbl_doc_stat`
    $queryConcat ");
    $numrows = intval(mysqli_num_rows($count_query));
    $total_pages = ceil($numrows/$per_page);    
    $reload = 'index.php';      
         
    $newDocCount = 0;
    $revDocCount = 0;
    $canDocCount = 0; 
    $delDocCount = 0; 
        
    $canCount = 0;    
    $delCount = 0;
    $revCount = 0;
    //$pscCount = 0;
    $origCount = 0;
    $approvalCount = 0;
    $approvedCount = 0;
    $newCount = 0;
        
        
    $queryList = mysqli_query($db,
    " 
    SELECT 
        `tbl_doc_stat`.`docstatid`, 
        `tbl_doc_stat`.`docno`, 
        `tbl_doc_stat`.`doccode`, 
        `tbl_doc_stat`.`doctitle`, 
        DATE_FORMAT(`tbl_doc_stat`.`datesubmit`,'%b-%d-%Y') AS `datesubmit`, 
        DATE_FORMAT(`tbl_doc_stat`.`dcc_chair_return`,'%b-%d-%Y') AS `dccchair`, 
        DATE_FORMAT(`tbl_doc_stat`.`qmr_date_return`,'%b-%d-%Y') AS `qmr`, 

        `tbl_doc_stat`.`dccmemid`,
        IFNULL(DATE_FORMAT(`tbl_doc_stat`.`dcc_mem_date_give`,'%b-%d-%Y'), ' ') AS `dcc_mem_date_give`,
        IFNULL(DATE_FORMAT(`tbl_doc_stat`.`dcc_mem_date_return`,'%b-%d-%Y'), ' ') AS `dcc_mem_date_return`,
        `tbl_doc_stat`.`dcc_chair_id`,
        IFNULL(DATE_FORMAT(`tbl_doc_stat`.`dcc_chair_give`,'%b-%d-%Y'), ' ') AS `dcc_chair_give`,
        IFNULL(DATE_FORMAT(`tbl_doc_stat`.`dcc_chair_return`,'%b-%d-%Y'), ' ') AS `dcc_chair_return`,

        IFNULL(DATE_FORMAT(`tbl_doc_stat`.`qmr_date_give`,'%b-%d-%Y'), ' ') AS `qmr_date_give`,
        IFNULL(DATE_FORMAT(`tbl_doc_stat`.`qmr_date_return`,'%b-%d-%Y'), ' ') AS `qmr_date_return`,

        IFNULL(DATE_FORMAT(`tbl_doc_stat`.`approve_date_give`,'%b-%d-%Y'), ' ') AS `approve_date_give`,
        IFNULL(DATE_FORMAT(`tbl_doc_stat`.`approve_date_return`,'%b-%d-%Y'), ' ') AS `approve_date_return`,

        DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') AS `year`, 
        `tbl_doc_stat`.`stat`,

        IFNULL(DATE_FORMAT(`tbl_doc_stat_rto`.`dcc_mem_rto_date_give`,'%b-%d-%Y'), ' ') AS `dcc_mem_rto_date_give`,
        IFNULL(DATE_FORMAT(`tbl_doc_stat_rto`.`dcc_mem_rto_date_return`,'%b-%d-%Y'), ' ') AS `dcc_mem_rto_date_return`,

        IFNULL(DATE_FORMAT(`tbl_doc_stat_rto`.`dcc_chair_rto_date_give`,'%b-%d-%Y'), ' ') AS `dcc_chair_rto_date_give`,
        IFNULL(DATE_FORMAT(`tbl_doc_stat_rto`.`dcc_chair_rto_date_return`,'%b-%d-%Y'), ' ') AS `dcc_chair_rto_date_return`,

        IFNULL(DATE_FORMAT(`tbl_doc_stat_rto`.`qmr_rto_date_give`,'%b-%d-%Y'), ' ') AS `qmr_rto_date_give`,
        IFNULL(DATE_FORMAT(`tbl_doc_stat_rto`.`qmr_rto_date_return`,'%b-%d-%Y'), ' ') AS `qmr_rto_date_return`,

        IFNULL(DATE_FORMAT(`tbl_doc_stat_rto`.`approve_rto_date_give`,'%b-%d-%Y'), ' ') AS `approve_rto_date_give`,
        IFNULL(DATE_FORMAT(`tbl_doc_stat_rto`.`approve_rto_date_return`,'%b-%d-%Y'), ' ') AS `approve_rto_date_return`

    FROM `tbl_doc_stat`
    LEFT JOIN
        `tbl_doc_stat_rto` ON `tbl_doc_stat_rto`.`docstatid` = `tbl_doc_stat`.`docstatid`

    $queryConcat LIMIT $offset,$per_page ");
    while($rowList = mysqli_fetch_array($queryList, MYSQLI_ASSOC)){

            $docstatid = $rowList['docstatid']; 
            $doccode = $rowList['doccode'];
            $doctitle = $rowList['doctitle'];
            $stat = $rowList['stat'];

            $docno = ($rowList['docno'] != null && $rowList['docno'] != '') ? $rowList['docno'] : 'Pending';   
            // $splitDocNo = explode("-",$docno);
            // $DocNo = $splitDocNo[1];

            $datesubmit = $rowList['datesubmit'];
            
            $dcc_mem_date_give         = $rowList['dcc_mem_date_give']; 
            $dcc_mem_date_return       = $rowList['dcc_mem_date_return']; 
            $dcc_chair_give            = $rowList['dcc_chair_give']; 
            $dcc_chair_return          = $rowList['dcc_chair_return']; 
            $qmr_date_give             = $rowList['qmr_date_give']; 
            $qmr_date_return           = $rowList['qmr_date_return']; 
            $approve_date_give         = $rowList['approve_date_give']; 
            $approve_date_return       = $rowList['approve_date_return']; 
            $dcc_mem_rto_date_give     = $rowList['dcc_mem_rto_date_give']; 
            $dcc_mem_rto_date_return   = $rowList['dcc_mem_rto_date_return']; 
            $dcc_chair_rto_date_give   = $rowList['dcc_chair_rto_date_give']; 
            $dcc_chair_rto_date_return = $rowList['dcc_chair_rto_date_return']; 
            $qmr_rto_date_give         = $rowList['qmr_rto_date_give']; 
            $qmr_rto_date_return       = $rowList['qmr_rto_date_return']; 
            $approve_rto_date_give     = $rowList['approve_rto_date_give']; 
            $approve_rto_date_return   = $rowList['approve_rto_date_return']; 
            


            ?>
            <tr>

                <td align="center" style="padding:5px;" >
                    <?php
                        if($stat == 'C'){ 
                            print '<span style="background:orange; border:1px solid; " >&nbsp; &nbsp;</span>';
                            $canDocCount++; 
                        }else if($stat == 'D'){
                            print '<span style="background:#8e2626; border:1px solid; " >&nbsp; &nbsp;</span>';
                            $delDocCount++;                    
                        }else if($stat == 'R'){
                            print '<span style="background:pink; border:1px solid; " >&nbsp; &nbsp;</span>';
                            $revDocCount++;            
                        }else{
                            print '<span style="background:#fff; border:1px solid; " >&nbsp; &nbsp;</span>';
                            $newDocCount++;     
                        }
                    ?>
                </td>

                <td ><a href="../dcrrf/viewdcrrf.php?docstatid=<?php print $docstatid; ?>" target="_blank" <?php ($docno == 'Pending') ? print 'style="color:orange;"' : ''; ?> ><?php print $docno; ?></a></td> 
                <td><a href="../admin/view.php?searchval=<?php print $doccode; ?>" target="_blank" ><?php print $doccode; ?></a></td>
                <td><?php print $datesubmit; ?></td>
                <td align="center" >
                    <a onclick="btn_details(<?php print $docstatid.','.$rowList['year']; ?>)" title="view details" style="text-decoration:underline; color:blue; cursor:pointer;" >view</a>
                </td>
                <td><?php print $dcc_mem_date_give; ?></td>
                <td><?php print $dcc_mem_date_return; ?></td>
                <td><?php print $dcc_mem_rto_date_give; ?></td>
                <td><?php print $dcc_mem_rto_date_return; ?></td>               

                <td><?php print $dcc_chair_give; ?></td>
                <td><?php print $dcc_chair_return; ?></td>
                <td><?php print $dcc_chair_rto_date_give; ?></td>
                <td><?php print $dcc_chair_rto_date_return; ?></td>    

                <td><?php print $qmr_date_give; ?></td>
                <td><?php print $qmr_date_return; ?></td>
                <td><?php print $qmr_rto_date_give; ?></td>
                <td><?php print $qmr_rto_date_return; ?></td>

                <td><?php print $approve_date_give; ?></td>
                <td><?php print $approve_date_return; ?></td>
                <td><?php print $approve_rto_date_give; ?></td>
                <td><?php print $approve_rto_date_return; ?></td>
                <td><?php print $doctitle; ?></td>
                <td align="center" >
                    <a onclick="btn_details(<?php print $docstatid.','.$rowList['year']; ?>)" title="view details" style="text-decoration:underline; color:blue; cursor:pointer;" >view</a>
                </td>
            </tr>
        <?php
        }
        if(mysqli_num_rows($queryList) == 0){?>
            <tr><td colspan="15" style="padding:5px; color:#8e2626; " >no record found...</td></tr>
        <?php
        }?>
        </tbody>			
    </table>
</div>
</div>

<?php
if(mysqli_num_rows($queryList) != 0){
print "<div align='center' style='margin:15px 0px;' >".paginate($reload, $page, $total_pages, $adjacents)."</div><br/>";
?>
    <div style="float:left; margin-top:10px; width:80px;" >
        <strong>Sub Total</strong>
    </div> 

    <div style="float:left; margin-left:10px; " >

        <div style="float:left;" >
            <div align='right' style='float:left; margin-top:10px; width:80px; ' >
                <div><strong>New <span style="background:#fff; border:1px solid; " >&nbsp; &nbsp;</span>:</strong></div>
                <div><strong>Revision <span style="background:pink; border:1px solid; " >&nbsp; &nbsp;</span>:</strong></div>
                <div><strong>Cancelled <span style="background:orange; border:1px solid; " >&nbsp; &nbsp;</span>:</strong></div>
                <div><strong>Deleted <span style="background:#8e2626; border:1px solid; " >&nbsp; &nbsp;</span>:</strong></div>
            </div>
            <div align='left' style='float:left; margin-top:10px; padding-left:5px; width:70px; color:#ccc;' >
                <div><strong><?php print $newDocCount; ?></strong></div>
                <div><strong><?php print $revDocCount; ?></strong></div>
                <div><strong><?php print $canDocCount; ?></strong></div>
                <div><strong><?php print $delDocCount; ?></strong></div>
            </div>
            <div style="clear:both;" ></div>    
        </div>
    
        <div style="float:left; margin-left:10px;" >
        </div>

        <div style="clear:both;" ></div>
    </div>
    
    <div style="float:right;" >
        <?php
        
        $newDocCountAll = 0; 
        $revDocCountAll = 0; 
        $canDocCountAll = 0; 
        $delDocCountAll = 0;
 
        //$newCountAll = 0;
        $qgrandtot = '';
        if(isset($year))
            $qgrandtot = "WHERE `tbl_doc_stat`.`status` = 'A' AND DATE_FORMAT(`userdate`, '%Y') = '$year'";
        else
            $qgrandtot = "WHERE `tbl_doc_stat`.`status` = 'A' AND DATE_FORMAT(`userdate`, '%Y') = DATE_FORMAT(NOW(), '%Y')";

        

        $queryListAll = mysqli_query($db,
        " SELECT 
            `tbl_doc_stat`.`docstatid`, 
            `tbl_doc_stat`.`docno`, 
            `tbl_doc_stat`.`doccode`, 
            `tbl_doc_stat`.`doctitle`, 
            DATE_FORMAT(`tbl_doc_stat`.`datesubmit`,'%b-%d-%Y') AS `datesubmit`,
            DATE_FORMAT(`tbl_doc_stat`.`dcc_chair_return`,'%b-%d-%Y') AS `dccchair`, 
            DATE_FORMAT(`tbl_doc_stat`.`qmr_date_return`,'%b-%d-%Y') AS `qmr`, 
            `tbl_doc_stat`.`rtoname`, DATE_FORMAT(`tbl_doc_stat`.`rtodategiven`,'%b-%d-%Y') AS `rtodategiven`, 
            DATE_FORMAT(`tbl_doc_stat`.`rtodatereturned`,'%b-%d-%Y') AS `rtodatereturned`,
            DATE_FORMAT(`tbl_doc_stat`.`approve_date_give`,'%b-%d-%Y') AS `approvaldate`, 
            DATE_FORMAT(`tbl_doc_stat`.`approve_date_return`,'%b-%d-%Y') AS `approvaldater`,
            `tbl_doc_stat`.`stat`
        FROM `tbl_doc_stat` $qgrandtot ");
        while($rowListAll = mysqli_fetch_array($queryListAll, MYSQLI_ASSOC)){

            $alldocstatid = $rowListAll['docstatid']; 
            $alldoccode   = $rowListAll['doccode'];
            $alldoctitle  = $rowListAll['doctitle'];
            $allstat      = $rowListAll['stat'];

            $alldatesubmit   = $rowListAll['datesubmit'] == '0000-00-00' ? '&nbsp;' : $rowListAll['datesubmit']; 
            $alldccchair     = $rowListAll['dccchair'] == '0000-00-00' ? '&nbsp;' : $rowListAll['dccchair']; 
            $allqmr          = $rowListAll['qmr'] == '0000-00-00' ? '&nbsp;' : $rowListAll['qmr']; 

            $allrtodategiven    = $rowListAll['rtodategiven'] == '0000-00-00' ? '&nbsp;' : $rowListAll['rtodategiven']; 
            $allrtodatereturned = $rowListAll['rtodatereturned'] == '0000-00-00' ? '&nbsp;' : $rowListAll['rtodatereturned']; 
            $allapprovaldate    = $rowListAll['approvaldate'] == '0000-00-00' ? '&nbsp;' : $rowListAll['approvaldate']; 
            $allapprovaldater   = $rowListAll['approvaldater'] == '0000-00-00' ? '&nbsp;' : $rowListAll['approvaldater']; 
            
            if($allstat == 'C')
                $canDocCountAll++; 
            else if($allstat == 'D')
                $delDocCountAll++;                    
            else if($allstat == 'R')
                $revDocCountAll++;            
            else
                $newDocCountAll++;
            
   
        }

        ?>
        <div style="float:left; margin-top:10px; width:80px;" >
            <strong>Grand Total</strong>
        </div>    
        <div style="float:left; margin-left:30px; " >
            <div align='right' style='float:left; margin-top:10px; width:80px; ' >
                <div><strong>New <span style="background:#fff; border:1px solid; " >&nbsp; &nbsp;</span>:</strong></div>
                <div><strong>Revision <span style="background:pink; border:1px solid; " >&nbsp; &nbsp;</span>:</strong></div>
                <div><strong>Cancelled <span style="background:orange; border:1px solid; " >&nbsp; &nbsp;</span>:</strong></div>
                <div><strong>Deleted <span style="background:#8e2626; border:1px solid; " >&nbsp; &nbsp;</span>:</strong></div>
            </div>
            <div align='left' style='float:left; margin-top:10px; padding-left:5px; width:70px; color:#ccc;' >
                <div><strong><?php print $newDocCountAll; ?></strong></div>
                <div><strong><?php print $revDocCountAll; ?></strong></div>
                <div><strong><?php print $canDocCountAll; ?></strong></div>
                <div><strong><?php print $delDocCountAll; ?></strong></div>
            </div>
            <div style="clear:both;" ></div>    
        </div>

        <div style="float:left;" ></div>
        <div style="clear:both;" ></div>
    </div>
    <div style="clear:both;" ></div><br />

<?php
}?>