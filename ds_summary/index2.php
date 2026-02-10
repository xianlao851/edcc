<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>e-DCC</title>
<link rel="icon" href="../icons/mmmh.png">
    
<link rel="stylesheet"  href="../css/navigation_header.css" />    
<script type="text/javascript" src="../js/jquery-1.11.3.min.js"></script>
    
<script type="text/javascript"  src="../bootstrap/js/bootstrap.js"></script>
<link rel="stylesheet"  href="../bootstrap/css/bootstrap.css" />    
<link rel="stylesheet"  href="../css/pagination.css" />   
<link rel="stylesheet"  href="../css/list_table.css" /> 
<link rel="stylesheet"  href="../css/lower_nav.css" />     
    
<script type="text/javascript" >
$(document).ready(function(){
    
    $('select#year').on("change", function(){
    	var year = $(this).val();
    	window.open('index.php?year='+year,'_self');
    });

	
});
    
</script>  
    
<style>
    #alink-approval{
        cursor: pointer;
    }    
    #alink-approval:hover{
        color:brown;
    }       
</style>    
</head>

    
<body style="margin:0; padding:0; font-family:Arial; font-size:12px; background:#F5F5F5; " >
    <div class="mainPanel" style="width:100%;" >
        <?php 
        include '../header6.php'; 
        include '../connect.php';
        extract($_GET);

        $def_year = '2023';

        if(isset($year))
        $def_year = $year;	
        ?>
        <div style="width:70%; margin:0 auto; " >
        <div class="contentPanel" style="margin-top:3px; padding:10px; border:1px solid #ccc; background:#fff; ">
            <div  class="row">
              
               <div class="col-md-12" ><span style="font-size: 16px; font-weight: bold; ">DOCUMENT STATUS SUMMARY</span></div>
                <div style="clear: both;" ></div>
                <hr />

                <?php
                $qds = mysqli_query($db," 
                			SELECT 
                				COUNT(`docstatid`) AS `dscount`
                			FROM 
                				`tbl_doc_stat` 
                			WHERE  
                				#`tbl_doc_stat`.`dccmemid` IS NULL 
                				#AND `tbl_doc_stat`.`dcc_mem_date_give` IS NULL 
                				#AND `tbl_doc_stat`.`dcc_mem_date_return` IS NULL 
                				#AND `tbl_doc_stat`.`dcc_chair_id` IS NULL 
                				#AND `tbl_doc_stat`.`dcc_chair_give` IS NULL 
                				#AND `tbl_doc_stat`.`dcc_chair_return`IS NULL 
                				#AND `tbl_doc_stat`.`dcc_qmr_id` IS NULL 
                				#AND `tbl_doc_stat`.`qmr_date_give` IS NULL 
                				#AND `tbl_doc_stat`.`qmr_date_return` IS NULL 
                				#AND `tbl_doc_stat`.`dcc_approve_id` IS NULL 
                				#AND `tbl_doc_stat`.`approve_date_give` IS NULL 
                				#AND `tbl_doc_stat`.`approve_date_return` IS NULL 
                				#AND 
                				DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
                				AND `tbl_doc_stat`.`status` = 'A' ");
               	$rds = mysqli_fetch_array($qds, MYSQLI_ASSOC);
               	$dccount = intval($rds['dscount']);
               	#print $dccount;

               	$duacount = 0;
                $qua = mysqli_query($db," 
                        SELECT 

                            (SELECT 
                                COUNT(`ds`.`docstatid`) 
                            FROM 
                                `tbl_doc_stat` AS `ds` 
                            WHERE 
                                DATE_FORMAT(`ds`.`userdate`, '%Y') = '$def_year' 
                                AND `ds`.`status` = 'A' 
                                AND `ds`.`dccmemid` IS NULL                              
                                AND `ds`.`dcc_chair_id` IS NULL
                                AND `ds`.`dcc_qmr_id` IS NULL
                                AND `ds`.`dcc_approve_id` IS NULL) AS `dcc_mem_count`,

                            (SELECT 
                                COUNT(`ds`.`docstatid`) 
                            FROM 
                                `tbl_doc_stat` AS `ds` 
                            WHERE 
                                DATE_FORMAT(`ds`.`userdate`, '%Y') = '$def_year' 
                                AND `ds`.`status` = 'A' 
                                AND `ds`.`dccmemid` IS NOT NULL                              
                                AND `ds`.`dcc_chair_id` IS NULL
                                AND `ds`.`dcc_qmr_id` IS NULL
                                AND `ds`.`dcc_approve_id` IS NULL) AS `dcc_chair_count`,

                            (SELECT 
                                COUNT(`ds`.`docstatid`) 
                            FROM 
                                `tbl_doc_stat` AS `ds` 
                            WHERE 
                                DATE_FORMAT(`ds`.`userdate`, '%Y') = '$def_year' 
                                AND `ds`.`status` = 'A' 
                                AND `ds`.`dccmemid` IS NOT NULL                              
                                AND `ds`.`dcc_chair_id` IS NOT NULL
                                AND `ds`.`dcc_qmr_id` IS NULL
                                AND `ds`.`dcc_approve_id` IS NULL) AS `dcc_qmr_count`,                                        

                            (SELECT 
                                COUNT(`ds`.`docstatid`) 
                            FROM 
                                `tbl_doc_stat` AS `ds` 
                            WHERE 
                                DATE_FORMAT(`ds`.`userdate`, '%Y') = '$def_year' 
                                AND `ds`.`status` = 'A' 
                                AND `ds`.`dccmemid` IS NOT NULL                              
                                AND `ds`.`dcc_chair_id` IS NOT NULL
                                AND `ds`.`dcc_qmr_id` IS NOT NULL
                                AND `ds`.`dcc_approve_id` IS NULL) AS `dcc_apprv_count`                        
                        FROM 
                            `tbl_doc_stat` 
                        WHERE  
                            DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
                            AND `tbl_doc_stat`.`status` = 'A'
                        LIMIT 1
                		");

               	$rua = mysqli_fetch_array($qua, MYSQLI_ASSOC);
				$ua_mem_count   = intval($rua['dcc_mem_count']);     
				$ua_chair_count = intval($rua['dcc_chair_count']);  
				$ua_qmr_count   = intval($rua['dcc_qmr_count']);  
				$ua_apprv_count = intval($rua['dcc_apprv_count']);           	
               	$duacount = $ua_mem_count + $ua_chair_count + $ua_qmr_count + $ua_apprv_count;

               	#$duacount = intval($rua['dscount']);
               	#print $dccount;


                $qdmem = mysqli_query($db," 
                			SELECT 
                				COUNT(`docstatid`) AS `dmemcount`
                			FROM 
                				`tbl_doc_stat` 
                			WHERE  
                				`tbl_doc_stat`.`dccmemid` IS NOT NULL 
                				AND `tbl_doc_stat`.`dcc_mem_date_give` IS NOT NULL 
                				AND `tbl_doc_stat`.`dcc_mem_date_return` IS NULL 
                				AND DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
                				AND `tbl_doc_stat`.`status` = 'A' ");
               	$rdmem = mysqli_fetch_array($qdmem, MYSQLI_ASSOC);
               	$dmemcount = intval($rdmem['dmemcount']);
               	#print $dmemcount;

	   	        $qdchair = mysqli_query($db," 
	    			SELECT 
	    				COUNT(`docstatid`) AS `dchaircount`
	    			FROM 
	    				`tbl_doc_stat` 
	    			WHERE  
	    				`tbl_doc_stat`.`dcc_chair_id` IS NOT NULL 
	    				AND `tbl_doc_stat`.`dcc_chair_give` IS NOT NULL 
	    				AND `tbl_doc_stat`.`dcc_chair_return`IS NULL 
	    				AND DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
	    				AND `tbl_doc_stat`.`status` = 'A' ");
               	$rdchair = mysqli_fetch_array($qdchair, MYSQLI_ASSOC);
               	$dchaircount = intval($rdchair['dchaircount']);

                $qdqmr = mysqli_query($db," 
                			SELECT 
                				COUNT(`docstatid`) AS `dqmrcount`
                			FROM 
                				`tbl_doc_stat` 
                			WHERE  
                				`tbl_doc_stat`.`dcc_qmr_id` IS NOT NULL 
                				AND `tbl_doc_stat`.`qmr_date_give` IS NOT NULL 
                				AND `tbl_doc_stat`.`qmr_date_return` IS NULL 
                				AND DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
                				AND `tbl_doc_stat`.`status` = 'A' ");
               	$rdqmr = mysqli_fetch_array($qdqmr, MYSQLI_ASSOC);
               	$dqmrcount = intval($rdqmr['dqmrcount']);
               	#print $dqmrcount;

                $qdqpprv = mysqli_query($db," 
                			SELECT 
                				COUNT(`docstatid`) AS `dapprvcount`
                			FROM 
                				`tbl_doc_stat` 
                			WHERE  
                				`tbl_doc_stat`.`dcc_approve_id` IS NOT NULL 
                				AND `tbl_doc_stat`.`approve_date_give` IS NOT NULL 
                				AND `tbl_doc_stat`.`approve_date_return` IS NULL 
                				AND DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
                				AND `tbl_doc_stat`.`status` = 'A' ");
               	$rdqpprv = mysqli_fetch_array($qdqpprv, MYSQLI_ASSOC);
               	$dapprvcount = intval($rdqpprv['dapprvcount']);
               	#print $dapprvcount;


                $qdprint = mysqli_query($db," 
                			SELECT 
                				COUNT(`docstatid`) AS `dprintcount`
                			FROM 
                				`tbl_doc_stat` 
                			WHERE  
                				`tbl_doc_stat`.`dcc_chair_id` IS NOT NULL
                				 AND `tbl_doc_stat`.`dcc_chair_give` IS NOT NULL 
                				 AND `tbl_doc_stat`.`dcc_chair_return`IS NOT NULL
                				AND DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
                				AND `tbl_doc_stat`.`status` = 'A' ");
               	$rdprint = mysqli_fetch_array($qdprint, MYSQLI_ASSOC);
               	$dprintcount = intval($rdprint['dprintcount']);
               	#print $dprintcount

               	$urcount = 0;
                $q_ur_count = mysqli_query($db," 
                            SELECT 
                                (SELECT 
                                    COUNT(`ds`.`docstatid`) AS `urcount`
                                FROM 
                                    `tbl_doc_stat` AS `ds`  
                                INNER JOIN
                                    `tbl_doc_stat_rto` ON `ds`.`docstatid` = `tbl_doc_stat_rto`.`docstatid`
                                WHERE  
                                    DATE_FORMAT(`ds`.`userdate`, '%Y') = '$def_year' 
                                    AND `ds`.`status` = 'A'                                     
                                    AND `tbl_doc_stat_rto`.`dcc_mem_rto_date_give` IS NOT NULL
                                    AND `tbl_doc_stat_rto`.`dcc_mem_rto_date_return` IS NULL) AS `dcc_mem_count`,

                                (SELECT 
                                    COUNT(`ds`.`docstatid`) AS `urcount`
                                FROM 
                                    `tbl_doc_stat` AS `ds`  
                                INNER JOIN
                                    `tbl_doc_stat_rto` ON `ds`.`docstatid` = `tbl_doc_stat_rto`.`docstatid`
                                WHERE  
                                    DATE_FORMAT(`ds`.`userdate`, '%Y') = '$def_year' 
                                    AND `ds`.`status` = 'A'                                     
                                    AND `tbl_doc_stat_rto`.`dcc_chair_rto_date_give` IS NOT NULL
                                    AND `tbl_doc_stat_rto`.`dcc_chair_rto_date_return` IS NULL) AS `dcc_chair_count`,

                                (SELECT 
                                    COUNT(`ds`.`docstatid`) AS `urcount`
                                FROM 
                                    `tbl_doc_stat` AS `ds`  
                                INNER JOIN
                                    `tbl_doc_stat_rto` ON `ds`.`docstatid` = `tbl_doc_stat_rto`.`docstatid`
                                WHERE  
                                    DATE_FORMAT(`ds`.`userdate`, '%Y') = '$def_year' 
                                    AND `ds`.`status` = 'A'                                     
                                    AND `tbl_doc_stat_rto`.`qmr_rto_date_give` IS NOT NULL
                                    AND `tbl_doc_stat_rto`.`qmr_rto_date_return` IS NULL) AS `dcc_qmr_count`,

                                (SELECT 
                                    COUNT(`ds`.`docstatid`) AS `urcount`
                                FROM 
                                    `tbl_doc_stat` AS `ds`  
                                INNER JOIN
                                    `tbl_doc_stat_rto` ON `ds`.`docstatid` = `tbl_doc_stat_rto`.`docstatid`
                                WHERE  
                                    DATE_FORMAT(`ds`.`userdate`, '%Y') = '$def_year' 
                                    AND `ds`.`status` = 'A'                                     
                                    AND `tbl_doc_stat_rto`.`approve_rto_date_give` IS NOT NULL
                                    AND `tbl_doc_stat_rto`.`approve_rto_date_return` IS NULL) AS `dcc_apprv_count`
                 
                            FROM 
                                `tbl_doc_stat` 
                            WHERE  
                                DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
                                AND `tbl_doc_stat`.`status` = 'A'
                            LIMIT 1
                				");
               	$r_ur_count = mysqli_fetch_array($q_ur_count, MYSQLI_ASSOC);
				$ur_mem_count   = intval($r_ur_count['dcc_mem_count']);     
				$ur_chair_count = intval($r_ur_count['dcc_chair_count']);  
				$ur_qmr_count   = intval($r_ur_count['dcc_qmr_count']);  
				$ur_apprv_count = intval($r_ur_count['dcc_apprv_count']);                  	
               	$urcount = $ur_mem_count + $ur_chair_count + $ur_qmr_count + $ur_apprv_count;             	

               	$dlycount = 0;
                $q_dly_count = mysqli_query($db," 
                                SELECT 
                                    (SELECT 
                                        COUNT(`ds`.`docstatid`)
                                    FROM 
                                        `tbl_doc_stat` AS `ds`  
                                    INNER JOIN
                                        `tbl_doc_stat_rto` ON `ds`.`docstatid` = `tbl_doc_stat_rto`.`docstatid`
                                    WHERE  
                                        DATE_FORMAT(`ds`.`userdate`, '%Y') = '$def_year' 
                                        AND `ds`.`status` = 'A'                                     
                                        AND 
                                        (
                                            (`tbl_doc_stat_rto`.`dcc_mem_rto_date_give` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`dcc_mem_rto_date_return` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`dcc_mem_rto_last_date` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`dcc_mem_rto_date_return` > `tbl_doc_stat_rto`.`dcc_mem_rto_last_date`) OR

                                            (`tbl_doc_stat_rto`.`dcc_mem_rto_date_give` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`dcc_mem_rto_date_return` IS NULL
                                            AND `tbl_doc_stat_rto`.`dcc_mem_rto_last_date` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`dcc_mem_rto_last_date` < NOW())                                        
                                        ) 
                                    ) AS `dly_mem_count`,


                                    (SELECT 
                                        COUNT(`ds`.`docstatid`)
                                    FROM 
                                        `tbl_doc_stat` AS `ds`  
                                    INNER JOIN
                                        `tbl_doc_stat_rto` ON `ds`.`docstatid` = `tbl_doc_stat_rto`.`docstatid`
                                    WHERE  
                                        DATE_FORMAT(`ds`.`userdate`, '%Y') = '$def_year' 
                                        AND `ds`.`status` = 'A'                                     
                                        AND 
                                        (
                                            (`tbl_doc_stat_rto`.`dcc_chair_rto_date_give` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`dcc_chair_rto_date_return` IS NOT  NULL
                                            AND `tbl_doc_stat_rto`.`dcc_chair_rto_last_date` IS NOT  NULL
                                            AND `tbl_doc_stat_rto`.`dcc_chair_rto_date_return` > `tbl_doc_stat_rto`.`dcc_chair_rto_last_date` ) OR

                                            (`tbl_doc_stat_rto`.`dcc_chair_rto_date_give` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`dcc_chair_rto_date_return` IS NULL
                                            AND `tbl_doc_stat_rto`.`dcc_chair_rto_last_date` IS NOT  NULL
                                            AND `tbl_doc_stat_rto`.`dcc_chair_rto_last_date` < NOW())  
                                        )                                          
                                    )AS `dly_chair_count`,


                                    (SELECT 
                                        COUNT(`ds`.`docstatid`)
                                    FROM 
                                        `tbl_doc_stat` AS `ds`  
                                    INNER JOIN
                                        `tbl_doc_stat_rto` ON `ds`.`docstatid` = `tbl_doc_stat_rto`.`docstatid`
                                    WHERE  
                                        DATE_FORMAT(`ds`.`userdate`, '%Y') = '$def_year' 
                                        AND `ds`.`status` = 'A'                                     
                                        AND 
                                        (
                                            (`tbl_doc_stat_rto`.`qmr_rto_date_give` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`qmr_rto_date_return` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`qmr_rto_last_date` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`qmr_rto_date_return` > `tbl_doc_stat_rto`.`qmr_rto_last_date`) OR

                                            (`tbl_doc_stat_rto`.`qmr_rto_date_give` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`qmr_rto_date_return` IS NULL
                                            AND `tbl_doc_stat_rto`.`qmr_rto_last_date` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`qmr_rto_last_date` < NOW())
                                        )

                                    )AS `dly_qmr_count`,

                                    (SELECT 
                                        COUNT(`ds`.`docstatid`)
                                    FROM 
                                        `tbl_doc_stat` AS `ds`  
                                    INNER JOIN
                                        `tbl_doc_stat_rto` ON `ds`.`docstatid` = `tbl_doc_stat_rto`.`docstatid`
                                    WHERE  
                                        DATE_FORMAT(`ds`.`userdate`, '%Y') = '$def_year' 
                                        AND `ds`.`status` = 'A'                                     
                                        AND 
                                        (
                                            (`tbl_doc_stat_rto`.`approve_rto_date_give` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`approve_rto_date_return` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`approve_rto_last_date` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`approve_rto_date_return` > `tbl_doc_stat_rto`.`approve_rto_last_date`) OR

                                            (`tbl_doc_stat_rto`.`approve_rto_date_give` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`approve_rto_date_return` IS NULL
                                            AND `tbl_doc_stat_rto`.`approve_rto_last_date` IS NOT NULL
                                            AND `tbl_doc_stat_rto`.`approve_rto_last_date` < NOW())
                                        )
                                    )AS `dly_apprv_count`
                     
                                FROM 
                                    `tbl_doc_stat` 
                                WHERE  
                                    DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
                                    AND `tbl_doc_stat`.`status` = 'A'
                                LIMIT 1
                			");
               	$r_dly_count = mysqli_fetch_array($q_dly_count, MYSQLI_ASSOC);
				$dly_mem_count   = intval($r_dly_count['dly_mem_count']);     
				$dly_chair_count = intval($r_dly_count['dly_chair_count']);  
				$dly_qmr_count   = intval($r_dly_count['dly_qmr_count']);  
				$dly_apprv_count = intval($r_dly_count['dly_apprv_count']);           	
               	$dlycount = $dly_mem_count + $dly_chair_count + $dly_qmr_count + $dly_apprv_count;


                $qcmpltd = mysqli_query($db," 
                			SELECT 
                				COUNT(`docstatid`) AS `cmpltd_count`
                			FROM 
                				`tbl_doc_stat` 
                			WHERE  
                				#`tbl_doc_stat`.`dccmemid` IS NOT NULL 
                				`tbl_doc_stat`.`dcc_mem_date_give` IS NOT NULL 
                				AND `tbl_doc_stat`.`dcc_mem_date_return` IS NOT NULL 
                				#AND `tbl_doc_stat`.`dcc_chair_id` IS NOT NULL 
                				AND `tbl_doc_stat`.`dcc_chair_give` IS NOT NULL 
                				AND `tbl_doc_stat`.`dcc_chair_return`IS NOT NULL 
                				#AND `tbl_doc_stat`.`dcc_qmr_id` IS NOT NULL 
                				AND `tbl_doc_stat`.`qmr_date_give` IS NOT NULL 
                				AND `tbl_doc_stat`.`qmr_date_return` IS NOT NULL 
                				#AND `tbl_doc_stat`.`dcc_approve_id` IS NOT NULL 
                				AND `tbl_doc_stat`.`approve_date_give` IS NOT NULL 
                				AND `tbl_doc_stat`.`approve_date_return` IS NOT NULL 
                				AND DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') = '$def_year'
                				AND `tbl_doc_stat`.`status` = 'A' ");
               	$rcmpltd = mysqli_fetch_array($qcmpltd, MYSQLI_ASSOC);
               	$cmpltd_count = intval($rcmpltd['cmpltd_count']);

                ?>

                <div class="col-md-12"  >
                    <select id="year" style="width: 100%; padding: 3px;" >
                        <option value="2023" >2023</option>
                    </select>
                </div> <br /> <br />

                <div class="col-md-6"  >
                    <div class="panel panel-default">
                    <div class="panel-heading"><span class="badge progress-bar-primary money1"><?php print $dccount; ?></span> <strong><a href="ds_menu_office.php?year=<?php print $def_year; ?>" >Documents Submitted</a></strong></div>
                    </div>
                </div>

                <div class="col-md-6" >
                    <div class="panel panel-success">
                    <div class="panel-heading"><span class="badge progress-bar-primary money1"><?php print $dprintcount; ?></span> <strong><a href="ds_menu_print.php?year=<?php print $def_year; ?>" >For Printing</a></strong></div>
                    </div>
                </div>
 
                <div style="clear: both;"></div>  

                <div class="col-md-6" >
                    <div class="panel panel-default">
                    <div class="panel-heading"><span class="badge progress-bar-primary money1"><?php print $dmemcount; ?></span> <strong><a href="ds_mem_menu.php?dcc_role=me&year=<?php print $def_year;?>" >DCC Member (Unsettled)</a></strong></div>
                    </div>
                </div>   

                <div class="col-md-6" >
                    <div class="panel panel-warning">
                    <div class="panel-heading"><span class="badge progress-bar-primary money1"><?php print $duacount; ?></span> <strong><a href="ds_menu_office_us.php?year=<?php print $def_year; ?>">Unassigned</a></strong></div>
                    </div>
                </div>  

                <div style="clear: both;"></div>   

                <div class="col-md-6" >
                    <div class="panel panel-default">
                    <div class="panel-heading"><span class="badge progress-bar-primary money1"><?php print $dchaircount; ?></span> <strong><a href="ds_mem_menu.php?dcc_role=ch&year=<?php print $def_year;?>" >DCC Chair (Unsettled)</a></strong></div>
                    </div>
                </div>

                <div class="col-md-6" >
                    <div class="panel panel-warning">
                    <div class="panel-heading"><span class="badge progress-bar-primary money1"><?php print $urcount; ?></span> <strong><a href="ds_menu_ur.php?year=<?php print $def_year; ?>" >Unreturned (End-User)</a></strong></div>
                    </div>
                </div>  

                <div style="clear: both;"></div>   

                <div class="col-md-6" >
                    <div class="panel panel-default">
                    <div class="panel-heading"><span class="badge progress-bar-primary money1"><?php print $dqmrcount; ?></span> <strong><a href="ds_mem_menu.php?dcc_role=qm&year=<?php print $def_year;?>" >QMR (Unsettled)</a></strong></div>
                    </div>
                </div>

                <div class="col-md-6" >
                    <div class="panel panel-danger">
                    <div class="panel-heading"><span class="badge progress-bar-primary money1"><?php print $dlycount; ?></span> <strong><a href="ds_menu_delay.php?year=<?php print $def_year; ?>" >Delayed (End-User)</a></strong></div>
                    </div>
                </div>

                <div style="clear: both;"></div> 

                <div class="col-md-6" >
                    <div class="panel panel-default">
                    <div class="panel-heading"><span class="badge progress-bar-primary money1"><?php print $dapprvcount; ?></span> <strong><a href="ds_mem_menu.php?dcc_role=ap&year=<?php print $def_year;?>" >Approval (Unsettled)</a></strong></div>
                    </div>
                </div>

                <div class="col-md-6" >
                    <div class="panel panel-success">
                    <div class="panel-heading"><span class="badge progress-bar-primary money1"><?php print $cmpltd_count; ?></span> <strong><a href="ds_menu_completed.php?year=<?php print $def_year; ?>" >Completed</a></strong></div>
                    </div>
                </div>

                <div style="clear: both;"></div>


            </div>

        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div>    
</body>
</html>
