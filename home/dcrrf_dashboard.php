

<?php

$q_ua_unstld = mysqli_query($db," 
SELECT 
    `tbl_doc_stat`.`docstatid`
FROM 
    `tbl_doc_stat` 
WHERE  
    `tbl_doc_stat`.`officeid` = '$officeid'
    AND `tbl_doc_stat`.`status` = 'A' 
    AND `tbl_doc_stat`.`dcc_chair_return` IS NULL   
    AND DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') >= '2023'                                       

");

$qdcc = mysqli_query($db," 
			
	SELECT 
       `docstatid`
    FROM 
        `tbl_doc_stat` 
    WHERE  
 		
 		`tbl_doc_stat`.`officeid` = '$officeid'
        AND `tbl_doc_stat`.`dcc_mem_date_return`IS NOT NULL 
        AND `tbl_doc_stat`.`dcc_chair_return`IS NOT NULL 
        AND `tbl_doc_stat`.`qmr_date_return`IS NULL 
        AND `tbl_doc_stat`.`approve_date_return`IS NULL 
        AND DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') >= '2023' 
        AND `tbl_doc_stat`.`status` = 'A'  

");


if(mysqli_num_rows($q_ua_unstld) > 0 || mysqli_num_rows($qdcc) > 0){?>

<div class="row"  >

	<div class="col-md-12" >
		<div class="panel panel-default">

		  <div class="panel-heading"><strong>DCRRF Notification</strong></div>
		  <div class="panel-body">
		  	
		  		<?php
		  		if(mysqli_num_rows($q_ua_unstld) > 0){?>
					<div class="alert alert-danger" id="dv_unstld">
						<strong>Notice!</strong> You have <span class="badge"><?php print intval(mysqli_num_rows($q_ua_unstld)); ?></span> Unsettled Policies.
					</div>		  	
				<?php
				}

				if(mysqli_num_rows($qdcc) > 0){?>
					<div class="alert alert-success" id="dv_blink_eff">
					  <!-- <strong>Success!</strong> --> You have <span class="badge"><?php print intval(mysqli_num_rows($qdcc)); ?></span> document/s (DCRRF) for <span class="glyphicon glyphicon-print" ></span> printing.
					</div>					
				<?php
				}?>
		  </div>
		</div>   		
	</div>

</div>

<?php
}?>

