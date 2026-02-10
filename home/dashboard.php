
<div class="row" >
    <div class="col-md-4" >
		<div class="panel panel-warning">
		  	<?php
		  	$qpolicytrend = mysqli_query($db ,"
	                SELECT
			  			`tbl_document`.`docid`,
			  			`tbl_document`.`title`,
			  			`tbl_document`.`code`,
			  			`tbl_document`.`doctypeid`,
			  			`tbl_document`.`date`
                    FROM `tbl_document`
                    WHERE
                        `tbl_document`.`status` = 'A'
                        AND `tbl_document`.`admstatus` = 'A'
                        AND `tbl_document`.`pstat` = 'T'

                    ORDER BY `admupdate` DESC
		  	");

		  ?>			
		  <div class="panel-heading"><strong>Trending</strong> <?php mysqli_num_rows($qpolicytrend) > 0 ? print '<span class="badge">'.intval(mysqli_num_rows($qpolicytrend)).'</span>' : ''; ?></div>
		  <div class="panel-body" id="divpanelpolicytrend">
		  	<ul class="list-group">
		  	<?php
		  	if(mysqli_num_rows($qpolicytrend) != 0){
				while( $rpoltrend = mysqli_fetch_array($qpolicytrend, MYSQLI_ASSOC)){
					$docidtrend = $rpoltrend['docid'];
					?>
			  		<li class="list-group-item pollist" polocid="<?php print $docidtrend; ?>" ><a href="#" data-toggle="tooltip" data-placement="top" title="<?php print $rpoltrend['title']; ?>" ><?php print $rpoltrend['title']; ?></a></li>
				<?php
				}
			}else{
				print '<span>No data found.</span>';
			}
			?>
			</ul>		  	
		  </div>
		</div>  

		
		<div class="panel panel-primary">
			
		  <div class="panel-heading"><strong>DOH HFDB Manuals</strong></div>
		  <div class="panel-body">
		  	<ul class="list-group">

			  	<li class="list-group-item pollist"><a href="https://drive.google.com/drive/folders/1d3uzxw8rRMS8MNy4AflM7Nkk11CVHX3X?fbclid=IwAR2eUf8qOE1J-Gn0t63z4k5IQUTIajBdLbNNRmzuudsMjXjK4uPGV5e2h6s" data-toggle="tooltip" data-placement="top" title="DOH HFDB Manuals. Click to Proceed" target="_blank" >DOH HFDB Manuals</a></li>

			</ul>		  	
		  </div>
		</div>


	</div>

    <div class="col-md-4" >
		<div class="panel panel-success">
		  	<?php
		  	$qpolicynewattach = '';
		  	/*
		  	$qpolicynewattach .= "
		  		
		  		SELECT
		  			`tbl_document`.`docid`,
		  			`tbl_document`.`title`,
		  			`tbl_document`.`code`,
		  			`tbl_document`.`doctypeid`,
		  			`tbl_document`.`date`
		  		FROM `tbl_document`
		  		WHERE
		  			`tbl_document`.`doctypeid` = '1'
		  			AND `tbl_document`.`status` = 'A'
		  			AND `tbl_document`.`admstatus` = 'A'
		  			AND `tbl_document`.`pstat` = 'N'
		  			AND `tbl_document`.`docid` NOT IN ( SELECT `tbl_notif`.`docid` FROM `tbl_notif` WHERE `tbl_notif`.`docid` = `tbl_document`.`docid` AND `pstat` = 'N' AND `userid` = '$userid' )

		  		UNION

		  		SELECT
		  			`tbl_document`.`docid`,
		  			`tbl_document`.`title`,
		  			`tbl_document`.`code`,
		  			`tbl_document`.`doctypeid`,
		  			`tbl_document`.`date`
		  		FROM `tbl_document`
		  		WHERE
		  			`tbl_document`.`doctypeid` = '2'
		  			AND `tbl_document`.`status` = 'A'
		  			AND `tbl_document`.`admstatus` = 'A'
		  			AND `tbl_document`.`pstat` = 'N'	
		  			AND `tbl_document`.`docid` NOT IN ( SELECT `tbl_notif`.`docid` FROM `tbl_notif` WHERE `tbl_notif`.`docid` = `tbl_document`.`docid` AND `pstat` = 'N' AND `userid` = '$userid' )

		  		UNION

		  		SELECT
		  			`tbl_document`.`docid`,
		  			`tbl_document`.`title`,
		  			`tbl_document`.`code`,
		  			`tbl_document`.`doctypeid`,
		  			`tbl_document`.`date`
		  		FROM `tbl_document`
		  		LEFT JOIN `tbl_docaudience` 
            		ON  `tbl_document`.`docid` =  `tbl_docaudience`.`docid` 
		  		WHERE
		  			`tbl_document`.`doctypeid` = '3'
		  			AND `tbl_document`.`status` = 'A'
		  			AND `tbl_document`.`admstatus` = 'A'
		  			AND `tbl_document`.`pstat` = 'N'
		  			AND `tbl_document`.`docid` NOT IN ( SELECT `tbl_notif`.`docid` FROM `tbl_notif` WHERE `tbl_notif`.`docid` = `tbl_document`.`docid` AND `pstat` = 'N' AND `userid` = '$userid' )
		  			AND (`tbl_document`.`officeid` = '$officeid' 
		  			OR `tbl_docaudience`.`officeid` = '$officeid')  		  		

		  		UNION

		  		SELECT
		  			`tbl_document`.`docid`,
		  			`tbl_document`.`title`,
		  			`tbl_document`.`code`,
		  			`tbl_document`.`doctypeid`,
		  			`tbl_document`.`date`
		  		FROM `tbl_document`
		  		WHERE
		  			`tbl_document`.`doctypeid` = '4'
		  			AND `tbl_document`.`status` = 'A'
		  			AND `tbl_document`.`admstatus` = 'A'
		  			AND `tbl_document`.`pstat` = 'N'
		  			AND `tbl_document`.`officeid` = '$officeid' 
		  			AND `tbl_document`.`docid` NOT IN ( SELECT `tbl_notif`.`docid` FROM `tbl_notif` WHERE `tbl_notif`.`docid` = `tbl_document`.`docid` AND `pstat` = 'N' AND `userid` = '$userid' )
		  		
		  		ORDER BY 5 DESC
		  		";*/

		  	
		  	$qpolicynewattach .= "
		  		
		  		SELECT
		  			`tbl_document`.`docid`,
		  			`tbl_document`.`title`,
		  			`tbl_document`.`code`,
		  			`tbl_document`.`doctypeid`,
		  			`tbl_document`.`date`
		  		FROM 
		  			`tbl_document`
		  		WHERE
		  			`tbl_document`.`doctypeid` IN ('1','2')
		  			AND `tbl_document`.`status` = 'A'
		  			AND `tbl_document`.`admstatus` = 'A'
		  			AND `tbl_document`.`pstat` = 'N'
		  			AND `tbl_document`.`docid` NOT IN ( SELECT `tbl_notif`.`docid` FROM `tbl_notif` WHERE `tbl_notif`.`docid` = `tbl_document`.`docid` AND `pstat` = 'N' AND `userid` = '$userid' )

		  		UNION

		  		SELECT
		  			`tbl_document`.`docid`,
		  			`tbl_document`.`title`,
		  			`tbl_document`.`code`,
		  			`tbl_document`.`doctypeid`,
		  			`tbl_document`.`date`
		  		FROM `tbl_document`
		  		LEFT JOIN `tbl_docaudience` 
            		ON  `tbl_document`.`docid` =  `tbl_docaudience`.`docid` 
		  		WHERE
		  			`tbl_document`.`doctypeid` = '3'
		  			AND `tbl_document`.`status` = 'A'
		  			AND `tbl_document`.`admstatus` = 'A'
		  			AND `tbl_document`.`pstat` = 'N'
		  			AND `tbl_document`.`docid` NOT IN ( SELECT `tbl_notif`.`docid` FROM `tbl_notif` WHERE `tbl_notif`.`docid` = `tbl_document`.`docid` AND `pstat` = 'N' AND `userid` = '$userid' )
		  			AND (`tbl_document`.`officeid` = '$officeid' 
		  			OR `tbl_docaudience`.`officeid` = '$officeid')  

		  		UNION

		  		SELECT
		  			`tbl_document`.`docid`,
		  			`tbl_document`.`title`,
		  			`tbl_document`.`code`,
		  			`tbl_document`.`doctypeid`,
		  			`tbl_document`.`date`
		  		FROM `tbl_document`
		  		WHERE
		  			`tbl_document`.`doctypeid` = '4'
		  			AND `tbl_document`.`status` = 'A'
		  			AND `tbl_document`.`admstatus` = 'A'
		  			AND `tbl_document`.`pstat` = 'N'
		  			AND `tbl_document`.`officeid` = '$officeid' 
		  			AND `tbl_document`.`docid` NOT IN ( SELECT `tbl_notif`.`docid` FROM `tbl_notif` WHERE `tbl_notif`.`docid` = `tbl_document`.`docid` AND `pstat` = 'N' AND `userid` = '$userid' )

		  		ORDER BY `date` DESC
		  		";


		  	$qpolicynew = mysqli_query($db , $qpolicynewattach);  ?>			
		  <div class="panel-heading"><strong>New Policies</strong> <?php mysqli_num_rows($qpolicynew) > 0 ? print '<span class="badge">'.intval(mysqli_num_rows($qpolicynew)).'</span>' : ''; ?></div>
		  <div class="panel-body" id="divpanelnewpolicy">
		  	<ul class="list-group">

		  	<?php
		  	if(mysqli_num_rows($qpolicynew) != 0){

		  		if(mysqli_num_rows($qpolicynew) <= 10){
					while( $rpolnew = mysqli_fetch_array($qpolicynew, MYSQLI_ASSOC)){
						$docidn = $rpolnew['docid']; ?>
				  			<li class="list-group-item pollist" polocid="<?php print $docidn; ?>" ><a href="#" data-toggle="tooltip" data-placement="top" title="<?php print $rpolnew['title']; ?>" ><?php print $rpolnew['title']; ?></a></li>
				<?php
					}
				}else{

					$qpolicynewattach.=" LIMIT 10";
					$qpolicynew = mysqli_query($db , $qpolicynewattach); 
					while( $rpolnew = mysqli_fetch_array($qpolicynew, MYSQLI_ASSOC)){
						$docidn = $rpolnew['docid']; ?>						
						<li class="list-group-item pollist" polocid="<?php print $docidn; ?>" ><a href="#" data-toggle="tooltip" data-placement="top" title="<?php print $rpolnew['title']; ?>" ><?php print $rpolnew['title']; ?></a></li>
				<?php
					}
					print '<br/><a href="#" ps="n" class="polseemore" >see more...</a>';
				}?>
				
			<?php
			}else{
				print '<span>No data found.</span>';
			}
			?>
			</ul>
		  </div>
		</div>      
	</div>


	<div class="col-md-4" >
		<div class="panel panel-info">
			<?php
		  	$qpolicyupdattach = '';
		  	/*
		  	$qpolicyupdattach .= "

		  		SELECT
		  			`tbl_document`.`docid`,
		  			`tbl_document`.`title`,
		  			`tbl_document`.`code`,
		  			`tbl_document`.`doctypeid`,
		  			`tbl_document`.`date`
		  		FROM `tbl_document`
		  		WHERE
		  			`tbl_document`.`doctypeid` = '1'
		  			AND `tbl_document`.`status` = 'A'
		  			AND `tbl_document`.`admstatus` = 'A'
		  			AND `tbl_document`.`pstat` = 'U'
		  			AND `tbl_document`.`docid` NOT IN ( SELECT `tbl_notif`.`docid` FROM `tbl_notif` WHERE `tbl_notif`.`docid` = `tbl_document`.`docid` AND `pstat` = 'U' AND `userid` = '$userid' )

		  		UNION

		  		SELECT
		  			`tbl_document`.`docid`,
		  			`tbl_document`.`title`,
		  			`tbl_document`.`code`,
		  			`tbl_document`.`doctypeid`,
		  			`tbl_document`.`date`
		  		FROM `tbl_document`
		  		WHERE
		  			`tbl_document`.`doctypeid` = '2'
		  			AND `tbl_document`.`status` = 'A'
		  			AND `tbl_document`.`admstatus` = 'A'
		  			AND `tbl_document`.`pstat` = 'U'
		  			AND `tbl_document`.`docid` NOT IN ( SELECT `tbl_notif`.`docid` FROM `tbl_notif` WHERE `tbl_notif`.`docid` = `tbl_document`.`docid` AND `pstat` = 'U' AND `userid` = '$userid' )	

		  		UNION

		  		SELECT
		  			`tbl_document`.`docid`,
		  			`tbl_document`.`title`,
		  			`tbl_document`.`code`,
		  			`tbl_document`.`doctypeid`,
		  			`tbl_document`.`date`
		  		FROM `tbl_document`
		  		LEFT JOIN `tbl_docaudience` 
            		ON  `tbl_document`.`docid` =  `tbl_docaudience`.`docid` 
		  		WHERE
		  			`tbl_document`.`doctypeid` = '3'
		  			AND `tbl_document`.`status` = 'A'
		  			AND `tbl_document`.`admstatus` = 'A'
		  			AND `tbl_document`.`pstat` = 'U'
		  			AND (`tbl_document`.`officeid` = '$officeid' 
		  			OR `tbl_docaudience`.`officeid` = '$officeid')  
		  			AND `tbl_document`.`docid` NOT IN ( SELECT `tbl_notif`.`docid` FROM `tbl_notif` WHERE `tbl_notif`.`docid` = `tbl_document`.`docid` AND `pstat` = 'U' AND `userid` = '$userid' )		  		

		  		UNION

		  		SELECT
		  			`tbl_document`.`docid`,
		  			`tbl_document`.`title`,
		  			`tbl_document`.`code`,
		  			`tbl_document`.`doctypeid`,
		  			`tbl_document`.`date`
		  		FROM `tbl_document`
		  		WHERE
		  			`tbl_document`.`doctypeid` = '4'
		  			AND `tbl_document`.`status` = 'A'
		  			AND `tbl_document`.`admstatus` = 'A'
		  			AND `tbl_document`.`pstat` = 'U'
		  			AND `tbl_document`.`officeid` = '$officeid' 
		  			AND `tbl_document`.`docid` NOT IN ( SELECT `tbl_notif`.`docid` FROM `tbl_notif` WHERE `tbl_notif`.`docid` = `tbl_document`.`docid` AND `pstat` = 'U' AND `userid` = '$userid' )
		  		
		  		ORDER BY 5 DESC
		  		";
		  	*/

		  	$qpolicyupdattach .= "

		  		SELECT
		  			`tbl_document`.`docid`,
		  			`tbl_document`.`title`,
		  			`tbl_document`.`code`,
		  			`tbl_document`.`doctypeid`,
		  			`tbl_document`.`date`
		  		FROM `tbl_document`
		  		WHERE
		  			`tbl_document`.`doctypeid` IN ('1','2')
		  			AND `tbl_document`.`status` = 'A'
		  			AND `tbl_document`.`admstatus` = 'A'
		  			AND `tbl_document`.`pstat` = 'U'
		  			AND `tbl_document`.`docid` NOT IN ( SELECT `tbl_notif`.`docid` FROM `tbl_notif` WHERE `tbl_notif`.`docid` = `tbl_document`.`docid` AND `pstat` = 'U' AND `userid` = '$userid' )

		  		UNION

		  		SELECT
		  			`tbl_document`.`docid`,
		  			`tbl_document`.`title`,
		  			`tbl_document`.`code`,
		  			`tbl_document`.`doctypeid`,
		  			`tbl_document`.`date`
		  		FROM `tbl_document`
		  		LEFT JOIN `tbl_docaudience` 
            		ON  `tbl_document`.`docid` =  `tbl_docaudience`.`docid` 
		  		WHERE
		  			`tbl_document`.`doctypeid` = '3'
		  			AND `tbl_document`.`status` = 'A'
		  			AND `tbl_document`.`admstatus` = 'A'
		  			AND `tbl_document`.`pstat` = 'U'
		  			AND (`tbl_document`.`officeid` = '$officeid' 
		  			OR `tbl_docaudience`.`officeid` = '$officeid')  
		  			AND `tbl_document`.`docid` NOT IN ( SELECT `tbl_notif`.`docid` FROM `tbl_notif` WHERE `tbl_notif`.`docid` = `tbl_document`.`docid` AND `pstat` = 'U' AND `userid` = '$userid' )				  		

		  		UNION

		  		SELECT
		  			`tbl_document`.`docid`,
		  			`tbl_document`.`title`,
		  			`tbl_document`.`code`,
		  			`tbl_document`.`doctypeid`,
		  			`tbl_document`.`date`
		  		FROM `tbl_document`
		  		WHERE
		  			`tbl_document`.`doctypeid` = '4'
		  			AND `tbl_document`.`status` = 'A'
		  			AND `tbl_document`.`admstatus` = 'A'
		  			AND `tbl_document`.`pstat` = 'U'
		  			AND `tbl_document`.`officeid` = '$officeid' 
		  			AND `tbl_document`.`docid` NOT IN ( SELECT `tbl_notif`.`docid` FROM `tbl_notif` WHERE `tbl_notif`.`docid` = `tbl_document`.`docid` AND `pstat` = 'U' AND `userid` = '$userid' )

		  		ORDER BY `date` DESC
		  		";

		  	$qpolicyupd = mysqli_query($db , $qpolicyupdattach); 
			?>
		  <div class="panel-heading"><strong>Updated Policies</strong> <?php mysqli_num_rows($qpolicyupd) > 0 ? print '<span class="badge">'.intval(mysqli_num_rows($qpolicyupd)).'</span>' : ''; ?></div>
		  <div class="panel-body" id="divpanelupdpolicy">
		  	
		  	<ul class="list-group">
		  	<?php
		  	if(mysqli_num_rows($qpolicyupd) != 0){
		  		if(mysqli_num_rows($qpolicyupd) <= 10){
					while( $rpolupd = mysqli_fetch_array($qpolicyupd, MYSQLI_ASSOC)){
						$docidu = $rpolupd['docid']; ?>						
				  			<li class="list-group-item pollist" polocid="<?php print $docidu; ?>" ><a href="#" data-toggle="tooltip" data-placement="top" title="<?php print $rpolupd['title']; ?>" ><?php print $rpolupd['title']; ?></a></li>
				<?php
					}
				}else{

					$qpolicyupdattach.=" LIMIT 10";
					$qpolicyupd = mysqli_query($db , $qpolicyupdattach); 
					while( $rpolupd = mysqli_fetch_array($qpolicyupd, MYSQLI_ASSOC)){
						$docidu = $rpolupd['docid']; ?>							
							<li class="list-group-item pollist" polocid="<?php print $docidu; ?>" ><a href="#" data-toggle="tooltip" data-placement="top" title="<?php print $rpolupd['title']; ?>" ><?php print $rpolupd['title']; ?></a></li>
				<?php
					}
					print '<br/> <a href="#" ps="u" class="polseemore" >see more...</a>';
				}?>
				
			<?php
			}else{
				print '<span>No data found.</span>';
			}
			?>
			</ul>		  	

		  </div>
		</div>   		
	</div>

</div>



