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
	$per_page = 15; //how much records you want to show
	$adjacents  = 4; //gap between pages after number of adjacents
	$offset = ($page - 1) * $per_page;
?>
    <table border="1" style=" border-collapse:collapse; font-size:11px; font-family:Arial Narrow; " cellpadding="0" cellspacing="0"  >
      <thead>
        <tr>
            <th width="3%" >&nbsp;</th>
            <th width="5%" >Document ID #</th>
            <th width="7%" >Document Code</th>
            <th width="13%" >Document Title</th>
            <th width="6%" >Date of Submission</th>
            <th width="6%" >DCC Chair</th>
            <th width="6%" >QMR</th>
            <th width="15%" colspan="2" >PSC</th>
            <th width="15%" colspan="2" >RTO(Return to Originator)</th>
            <th width="15%" colspan="2" >Approval</th>
            <th width="6%" >Masterlist</th>
            <!--<th width="6%" >Controlled</th>-->
            <th width="3%" >&nbsp;</th>
        </tr>
      </thead>
        <tr>
            <td colspan="7" >&nbsp;</td>
            <td>Date Given</td>
            <td>Date Returned</td>
            <td>Date Given</td>
            <td>Date Returned</td>
            <td>Date Given</td>
            <td>Date Returned</td>            
            <td colspan="2" >&nbsp;</td>
        </tr>        
    <tbody>
    <?php
    #include '../../../connect.php';
        
    if(isset($search)){
        $searchval = mysqli_real_escape_string($db,$searchval);
        $queryConcat = "WHERE `tbl_doc_stat`.`doccode` LIKE '%$searchval%' ORDER BY `tbl_doc_stat`.`docstatid` DESC";
    }else{
        if($_SESSION['roleid'] == '1' || $_SESSION['roleid'] == '3')
        $queryConcat = "WHERE DATE_FORMAT(`tbl_doc_stat`.`userdate`,'%Y') <= 2016 ORDER BY `tbl_doc_stat`.`docstatid` DESC";   
    }
    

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
    $pscCount = 0;
    $origCount = 0;
    $approvalCount = 0;
    $approvedCount = 0;
    $newCount = 0;
        
        
    $queryList = mysqli_query($db,
    " SELECT 
        `tbl_doc_stat`.`docstatid`, 
        `tbl_doc_stat`.`docno`, 
        `tbl_doc_stat`.`doccode`, `tbl_doc_stat`.`doctitle`, 
        DATE_FORMAT(`tbl_doc_stat`.`datesubmit`,'%b-%d-%Y') AS `datesubmit`, 
        DATE_FORMAT(`tbl_doc_stat`.`dccchair`,'%b-%d-%Y') AS `dccchair`, 
        DATE_FORMAT(`tbl_doc_stat`.`qmr`,'%b-%d-%Y') AS `qmr`, 
        DATE_FORMAT(`tbl_doc_stat`.`pscdategiven`,'%b-%d-%Y') AS `pscdategiven`,
        DATE_FORMAT(`tbl_doc_stat`.`pscdatereturned`,'%b-%d-%Y') AS `pscdatereturned`,
        `tbl_doc_stat`.`rtoname`, 
        DATE_FORMAT(`tbl_doc_stat`.`rtodategiven`,'%b-%d-%Y') AS `rtodategiven`, 
        DATE_FORMAT(`tbl_doc_stat`.`rtodatereturned`,'%b-%d-%Y') AS `rtodatereturned`,
        DATE_FORMAT(`tbl_doc_stat`.`approvaldate`,'%b-%d-%Y') AS `approvaldate`, DATE_FORMAT(`tbl_doc_stat`.`approvaldater`,'%b-%d-%Y') AS `approvaldater`,
        DATE_FORMAT(`tbl_doc_stat`.`masterdate`,'%b-%d-%Y') AS `masterdate`,
        DATE_FORMAT(`tbl_doc_stat`.`conrtolleddate`,'%b-%d-%Y') AS `conrtolleddate`, DATE_FORMAT(`tbl_doc_stat`.`distributedate`,'%b-%d-%Y') AS `distributedate`,
        DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') AS `year`, `tbl_doc_stat`.`stat`
    FROM `tbl_doc_stat`
    $queryConcat LIMIT $offset,$per_page ");
    while($rowList = mysqli_fetch_array($queryList, MYSQLI_ASSOC)){
        $docstatid = $rowList['docstatid']; 
        $doccode = $rowList['doccode'];
        $doctitle = $rowList['doctitle'];
        $stat = $rowList['stat'];
        
        $docno = $rowList['docno'];   
        $splitDocNo = explode("-",$docno);
        
        $DocNo = $splitDocNo[1];
        
        $datesubmit   = ($rowList['datesubmit'] == '0000-00-00' || $rowList['datesubmit'] == null) ? '&nbsp;' : $rowList['datesubmit']; 
        $dccchair     = ($rowList['dccchair'] == '0000-00-00' || $rowList['dccchair'] == null) ? '&nbsp;' : $rowList['dccchair']; 
        $qmr          = ($rowList['qmr'] == '0000-00-00' || $rowList['qmr'] == null) ? '&nbsp;' : $rowList['qmr']; 
        $pscdategiven = ($rowList['pscdategiven'] == '0000-00-00' || $rowList['pscdategiven'] == null) ? '&nbsp;' : $rowList['pscdategiven']; 
        $pscdatereturned = ($rowList['pscdatereturned'] == '0000-00-00' || $rowList['pscdatereturned'] == null) ? '&nbsp;' : $rowList['pscdatereturned']; 
        $rtoname         = $rowList['rtoname'];
        $rtodategiven    = ($rowList['rtodategiven'] == '0000-00-00' || $rowList['rtodategiven'] ==null) ? '&nbsp;' : $rowList['rtodategiven']; 
        $rtodatereturned = ($rowList['rtodatereturned'] == '0000-00-00' || $rowList['rtodatereturned'] ==null) ? '&nbsp;' : $rowList['rtodatereturned']; 
        $approvaldate = ($rowList['approvaldate'] == '0000-00-00' || $rowList['approvaldate'] == null) ? '&nbsp;' : $rowList['approvaldate']; 
        $approvaldater = ($rowList['approvaldater'] == '0000-00-00' $rowList['approvaldater'] == null) ? '&nbsp;' : $rowList['approvaldater']; 
        $masterdate = ($rowList['masterdate'] == '0000-00-00' || $rowList['masterdate'] == null) ? '&nbsp;' : $rowList['masterdate']; 
        $conrtolleddate = ($rowList['conrtolleddate'] == '0000-00-00' || $rowList['conrtolleddate'] == null) ? '&nbsp;' : $rowList['conrtolleddate']; 
        $distributedate = ($rowList['distributedate'] == '0000-00-00' || $rowList['distributedate'] == null) ? '&nbsp;' : $rowList['distributedate']; 
        ?>
        <tr>
            <td align="center" style="padding:5px;" >
                <div 
                <?php
                if($stat == 'C'){ 
                    print 'style="background:orange; color:#fff; border:1px solid #000000; "';
                    $canDocCount++; 
                }else if($stat == 'D'){
                    print 'style="background:red; color:#fff; border:1px solid #000000;  "'; 
                    $delDocCount++;                    
                }else if($stat == 'R'){
                    print 'style="background:pink; color:#000000; border:1px solid #000000; "';
                    $revDocCount++;            
                }else{
                    print 'style="border:1px solid; "';
                    $newDocCount++;     
                }?>>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; </div>
            </td>
            
            <td 
            <?php
            if($stat == 'C')
                print 'style="background:orange; color:#fff; padding:5px; "';  
            else if($stat == 'D')
                print 'style="background:red; color:#fff; padding:5px; "';                     
            else if($stat == 'R')
                print 'style="background:pink; color:#000000; padding:5px; "';                        
            else
                print 'style="padding:5px; "';               
            ?> ><?php print $DocNo; ?> </td> 
            
            
            <td
            <?php
            if($stat == 'C')
                print 'style="background:orange; color:#fff; padding:5px; "';  
            else if($stat == 'D')
                print 'style="background:red; color:#fff; padding:5px; "';                    
            else if($stat == 'R')
                print 'style="background:pink; color:#000000; padding:5px; "';                     
            else
                print 'style="padding:5px; "';              
            ?>><a href="../admin/view.php?searchval=<?php print $doccode; ?>" target="_blank" ><?php print $doccode; ?></a></td>
            
            
            <td
            <?php
            if($stat == 'C')
                print 'style="background:orange; color:#fff; padding:5px; "';  
            else if($stat == 'D')
                print 'style="background:red; color:#fff; padding:5px; "';                    
            else if($stat == 'R')
                print 'style="background:pink; color:#000000; padding:5px; "';                       
            else
                print 'style="padding:5px; "';               
            ?>><?php print $doctitle; ?></td>
            
            
            <td
            <?php
            if($stat == 'C')
                print 'style="background:orange; color:#fff; padding:5px; "';  
            else if($stat == 'D')
                print 'style="background:red; color:#fff; padding:5px; "';                    
            else if($stat == 'R')
                print 'style="background:pink; color:#000000; padding:5px; "';                         
            else
                print 'style="padding:5px; "';                
            ?>><?php print $datesubmit; ?></td>
            
            
            <td
            <?php
            if($stat == 'C')
                print 'style="background:orange; color:#fff; padding:5px; "';  
            else if($stat == 'D')
                print 'style="background:red; color:#fff; padding:5px; "';                  
            else if($stat == 'R')
                print 'style="background:pink; color:#000000; padding:5px; "';                        
            else
                print 'style="padding:5px; "';               
            ?>><?php print $dccchair; ?></td>
            
            
            <td
            <?php
            if($stat == 'C')
                print 'style="background:orange; color:#fff; padding:5px; "';  
            else if($stat == 'D')
                print 'style="background:red; color:#fff; padding:5px; "';                    
            else if($stat == 'R')
                print 'style="background:pink; color:#000000; padding:5px; "';                       
            else
                print 'style="padding:5px; "';               
            ?>><?php print $qmr; ?></td>
            
            
            <td
            <?php                 
            if ($pscdategiven != NULL && $pscdatereturned == NULL){ 
                print 'style="background:yellow; color:#00000; padding:5px; "';
                $pscCount++;
            }else if ($pscdategiven != NULL && $pscdatereturned != NULL){
                if($stat == 'C')
                    print 'style="background:orange; color:#fff; padding:5px; "';   
                else if($stat == 'D')
                    print 'style="background:red; color:#fff; padding:5px; "';  
                else if($stat == 'R')
                    print 'style="background:pink; color:#000000; padding:5px; "';  
                else    
                    print 'style="padding:5px; "';                                 
            }else{
                if($stat == 'C')
                    print 'style="background:orange; color:#fff; padding:5px; "';  
                else if($stat == 'D')
                    print 'style="background:red; color:#fff; padding:5px; "';                      
                else if($stat == 'R')
                    print 'style="background:pink; color:#000000; padding:5px; "';                         
                else
                    print 'style="padding:5px; "';
            }?>><?php print $pscdategiven; ?></td>
            
            
            <td
            <?php                 
            if ($pscdategiven != NULL && $pscdatereturned == NULL){
                print 'style="background:yellow; color:#00000; padding:5px; "';
            }else if ($pscdategiven != NULL && $pscdatereturned != NULL){
                if($stat == 'C')
                    print 'style="background:orange; color:#fff; padding:5px; "';   
                else if($stat == 'D')
                    print 'style="background:red; color:#fff; padding:5px; "';  
                else if($stat == 'R')
                    print 'style="background:pink; color:#000000; padding:5px; "';  
                else    
                    print 'style="padding:5px; "';                                 
            }else{
                if($stat == 'C')
                    print 'style="background:orange; color:#fff; padding:5px; "';  
                else if($stat == 'D')
                    print 'style="background:red; color:#fff; padding:5px; "';                      
                else if($stat == 'R')
                    print 'style="background:pink; color:#000000; padding:5px; "';                         
                else
                    print 'style="padding:5px; "';
            }?>><?php print $pscdatereturned; ?></td>
            
            
            <td 
            <?php            
            if ($rtodategiven != NULL && $rtodatereturned == NULL){
                print 'style="background:#74C284; color:#fff; padding:5px; "';   
                $origCount++;
            }else if ($rtodategiven != NULL && $rtodatereturned != NULL){
                if($stat == 'C')
                    print 'style="background:orange; color:#fff; padding:5px; "';   
                else if($stat == 'D')
                    print 'style="background:red; color:#fff; padding:5px; "';  
                else if($stat == 'R')
                    print 'style="background:pink; color:#000000; padding:5px; "';  
                else    
                    print 'style="padding:5px; "';                      
            }else{
                if($stat == 'C')
                    print 'style="background:orange; color:#fff; padding:5px; "';  
                else if($stat == 'D')
                    print 'style="background:red; color:#fff; padding:5px; "';                      
                else if($stat == 'R')
                    print 'style="background:pink; color:#000000; padding:5px; "';                         
                else
                    print 'style="padding:5px; "';             
            }?>><?php print $rtodategiven.'<br />'.$rtoname; ?></td>
            
            
            <td
            <?php            
            if ($rtodategiven != NULL && $rtodatereturned == NULL){
                print 'style="background:#74C284; color:#fff; padding:5px; "';   
            }else if ($rtodategiven != NULL && $rtodatereturned != NULL){
                if($stat == 'C')
                    print 'style="background:orange; color:#fff; padding:5px; "';   
                else if($stat == 'D')
                    print 'style="background:red; color:#fff; padding:5px; "';  
                else if($stat == 'R')
                    print 'style="background:pink; color:#000000; padding:5px; "';  
                else    
                    print 'style="padding:5px; "';                      
            }else{
                if($stat == 'C')
                    print 'style="background:orange; color:#fff; padding:5px; "';  
                else if($stat == 'D')
                    print 'style="background:red; color:#fff; padding:5px; "';                      
                else if($stat == 'R')
                    print 'style="background:pink; color:#000000; padding:5px; "';                         
                else
                    print 'style="padding:5px; "';             
            }?>><?php print $rtodatereturned; ?></td>
            
            
            <td      
            <?php
            if ($approvaldate != NULL && $approvaldater == NULL){
                print 'style="background:#90C3D4; color:#fff; padding:5px; "';
                $approvalCount++;
            }else if ($approvaldate != NULL && $approvaldater != NULL){
                print 'style="background:black; color:#fff; padding:5px; "';
                $approvedCount++;   
            }else{
                if($stat == 'C')
                    print 'style="background:orange; color:#fff; padding:5px; "';   
                else if($stat == 'D')
                    print 'style="background:red; color:#fff; padding:5px; "';  
                else if($stat == 'R')
                    print 'style="background:pink; color:#000000; padding:5px; "';  
                else    
                    print 'style="padding:5px; "';              
            }?>><?php print $approvaldate; ?></td>
            
            
            <td
            <?php
            if ($approvaldate != NULL && $approvaldater == NULL){
                print 'style="background:#90C3D4; color:#fff; padding:5px; "';
            }else if ($approvaldate != NULL && $approvaldater != NULL){
                print 'style="background:black; color:#fff; padding:5px; "';
   
            }else{
                if($stat == 'C')
                    print 'style="background:orange; color:#fff; padding:5px; "';   
                else if($stat == 'D')
                    print 'style="background:red; color:#fff; padding:5px; "';  
                else if($stat == 'R')
                    print 'style="background:pink; color:#000000; padding:5px; "';  
                else    
                    print 'style="padding:5px; "';              
            }?>><?php print $approvaldater; ?></td>            
            
            
            <td
            <?php
                if($stat == 'C')
                    print 'style="background:orange; color:#fff; padding:5px; "';   
                else if($stat == 'D')
                    print 'style="background:red; color:#fff; padding:5px; "';  
                else if($stat == 'R')
                    print 'style="background:pink; color:#000000; padding:5px; "';  
                else    
                    print 'style="padding:5px; "';?>><?php print $masterdate; ?></td>

            <td align="center" >
                <a onclick="btn_details(<?php print $docstatid.','.$rowList['year']; ?>)" title="view details" style="text-decoration:underline; color:blue; cursor:pointer;" >view</a>
            </td>
        </tr>
    <?php
    }
    if(mysqli_num_rows($queryList) == 0){?>
        <tr><td colspan="15" style="padding:5px; color:red; " >no record found...</td></tr>
    <?php
    }?>
    </tbody>			
</table>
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
                <div><strong>Deleted <span style="background:red; border:1px solid; " >&nbsp; &nbsp;</span>:</strong></div>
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
            <div align='right' style='float:left; margin-top:10px; width:120px; ' >
                <div><strong>Still w/ PSC<span style="background:yellow; border:1px solid; " >&nbsp; &nbsp;</span>:</strong></div>
                <div><strong>For Approval <span style="background:#90C3D4; border:1px solid; " >&nbsp; &nbsp;</span>:</strong></div>
                <div><strong>Still w/ Originator<span style="background:#74C284; border:1px solid; " >&nbsp; &nbsp;</span>:</strong></div>
                <div><strong>Approved<span style="background:black; border:1px solid; " >&nbsp; &nbsp;</span>:</strong></div>
            </div>
            <div align='left' style='float:left; margin-top:10px; padding-left:5px; width:70px; color:#ccc;' >
                <div><strong><?php print $pscCount; ?></strong></div>
                <div><strong><?php print $approvalCount; ?></strong></div>
                <div><strong><?php print $origCount; ?></strong></div>
                <div><strong><?php print $approvedCount; ?></strong></div>
            </div>
            <div style="clear:both;" ></div>
        </div>
        <div style="clear:both;" ></div>
    </div>
    
    <div style="float:right;" >
        <?php
        $newDocCountAll = 0; 
        $revDocCountAll = 0; 
        $canDocCountAll = 0; 
        $delDocCountAll = 0;
    
        //$canCountAll = 0;    
        //$delCountAll = 0;
        //$revCountAll = 0;
        $pscCountAll = 0;
        $origCountAll = 0;
        $approvalCountAll = 0;
        $approvedCountAll = 0;
        //$newCountAll = 0;

        $queryListAll = mysqli_query($db,
        " SELECT `tbl_doc_stat`.`docstatid`, `tbl_doc_stat`.`docno`, `tbl_doc_stat`.`doccode`, `tbl_doc_stat`.`doctitle`, 
        DATE_FORMAT(`tbl_doc_stat`.`datesubmit`,'%b-%d-%Y') AS `datesubmit`, DATE_FORMAT(`tbl_doc_stat`.`dccchair`,'%b-%d-%Y') AS `dccchair`, 
        DATE_FORMAT(`tbl_doc_stat`.`qmr`,'%b-%d-%Y') AS `qmr`, DATE_FORMAT(`tbl_doc_stat`.`pscdategiven`,'%b-%d-%Y') AS `pscdategiven`,
        DATE_FORMAT(`tbl_doc_stat`.`pscdatereturned`,'%b-%d-%Y') AS `pscdatereturned`,
        `tbl_doc_stat`.`rtoname`, DATE_FORMAT(`tbl_doc_stat`.`rtodategiven`,'%b-%d-%Y') AS `rtodategiven`, 
        DATE_FORMAT(`tbl_doc_stat`.`rtodatereturned`,'%b-%d-%Y') AS `rtodatereturned`,
        DATE_FORMAT(`tbl_doc_stat`.`approvaldate`,'%b-%d-%Y') AS `approvaldate`, DATE_FORMAT(`tbl_doc_stat`.`approvaldater`,'%b-%d-%Y') AS `approvaldater`,
        DATE_FORMAT(`tbl_doc_stat`.`masterdate`,'%b-%d-%Y') AS `masterdate`,
        DATE_FORMAT(`tbl_doc_stat`.`conrtolleddate`,'%b-%d-%Y') AS `conrtolleddate`, DATE_FORMAT(`tbl_doc_stat`.`distributedate`,'%b-%d-%Y') AS `distributedate`,
        `tbl_doc_stat`.`stat`
        FROM `tbl_doc_stat` WHERE DATE_FORMAT(`tbl_doc_stat`.`userdate`,'%Y') <= 2016 ");
        while($rowListAll = mysqli_fetch_array($queryListAll, MYSQLI_ASSOC)){
            $alldocstatid = $rowListAll['docstatid']; 
            $alldoccode = $rowListAll['doccode'];
            $alldoctitle = $rowListAll['doctitle'];
            $allstat = $rowListAll['stat'];

            $alldatesubmit = $rowListAll['datesubmit'] == '0000-00-00' ? '&nbsp;' : $rowListAll['datesubmit']; 
            $alldccchair = $rowListAll['dccchair'] == '0000-00-00' ? '&nbsp;' : $rowListAll['dccchair']; 
            $allqmr = $rowListAll['qmr'] == '0000-00-00' ? '&nbsp;' : $rowListAll['qmr']; 
            $allpscdategiven = $rowListAll['pscdategiven'] == '0000-00-00' ? '&nbsp;' : $rowListAll['pscdategiven']; 
            $allpscdatereturned = $rowListAll['pscdatereturned'] == '0000-00-00' ? '&nbsp;' : $rowListAll['pscdatereturned']; 

            $allrtodategiven = $rowListAll['rtodategiven'] == '0000-00-00' ? '&nbsp;' : $rowListAll['rtodategiven']; 
            $allrtodatereturned = $rowListAll['rtodatereturned'] == '0000-00-00' ? '&nbsp;' : $rowListAll['rtodatereturned']; 
            $allapprovaldate = $rowListAll['approvaldate'] == '0000-00-00' ? '&nbsp;' : $rowListAll['approvaldate']; 
            $allapprovaldater = $rowListAll['approvaldater'] == '0000-00-00' ? '&nbsp;' : $rowListAll['approvaldater']; 
            $allmasterdate = $rowListAll['masterdate'] == '0000-00-00' ? '&nbsp;' : $rowListAll['masterdate']; 
            $allconrtolleddate = $rowListAll['conrtolleddate'] == '0000-00-00' ? '&nbsp;' : $rowListAll['conrtolleddate']; 
            $alldistributedate = $rowListAll['distributedate'] == '0000-00-00' ? '&nbsp;' : $rowListAll['distributedate'];
            
            
            if($allstat == 'C')
                $canDocCountAll++; 
            else if($allstat == 'D')
                $delDocCountAll++;                    
            else if($allstat == 'R')
                $revDocCountAll++;            
            else
                $newDocCountAll++;
            
            if($allpscdategiven != NULL && $allpscdatereturned == NULL)
            $pscCountAll++;
                
            if($allrtodategiven != NULL && $allrtodatereturned == NULL) 
            $origCountAll++;
                
            if($allapprovaldate != NULL && $allapprovaldater == NULL)    
            $approvalCountAll++;
                
            if(/*$allpscdategiven != NULL && $allpscdatereturned !=NULL && $allrtodategiven !=NULL && $allrtodatereturned !=NULL &&*/ $allapprovaldate !=NULL 
               && $allapprovaldater !=NULL){
            $approvedCountAll++;    
            }    
                       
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
                <div><strong>Deleted <span style="background:red; border:1px solid; " >&nbsp; &nbsp;</span>:</strong></div>
            </div>
            <div align='left' style='float:left; margin-top:10px; padding-left:5px; width:70px; color:#ccc;' >
                <div><strong><?php print $newDocCountAll; ?></strong></div>
                <div><strong><?php print $revDocCountAll; ?></strong></div>
                <div><strong><?php print $canDocCountAll; ?></strong></div>
                <div><strong><?php print $delDocCountAll; ?></strong></div>
            </div>
            <div style="clear:both;" ></div>    
        </div>

        <div style="float:left;" >
            <div align='right' style='float:left; margin-top:10px; width:120px; ' >
                <div><strong>Still w/ PSC<span style="background:yellow; border:1px solid; " >&nbsp; &nbsp;</span>:</strong></div>
                <div><strong>For Approval <span style="background:#90C3D4; border:1px solid; " >&nbsp; &nbsp;</span>:</strong></div>
                <div><strong>Still w/ Originator<span style="background:#74C284; border:1px solid; " >&nbsp; &nbsp;</span>:</strong></div>
                <div><strong>Approved<span style="background:black; border:1px solid; " >&nbsp; &nbsp;</span>:</strong></div>
            </div>
            <div align='left' style='float:left; margin-top:10px; padding-left:5px; width:70px; color:#ccc;' >
                <div><strong><?php print $pscCountAll; ?></strong></div>
                <div><strong><?php print $approvalCountAll; ?></strong></div>
                <div><strong><?php print $origCountAll; ?></strong></div>
                <div><strong><?php print $approvedCountAll; ?></strong></div>
            </div>
            <div style="clear:both;" ></div>
        </div>
        <div style="clear:both;" ></div>
    </div>
    <div style="clear:both;" ></div><br />




<?php
}?>