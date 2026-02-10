    <?php
    $ua_count = 0;
    $q_ua_doclist = mysqli_query($db," 
                SELECT 
                    `tbl_doc_stat`.`docstatid`, 
                    `tbl_doc_stat`.`docno`, 
                    `tbl_doc_stat`.`doccode`, 
                    `tbl_doc_stat`.`doctitle`,
                    DATE_FORMAT(`tbl_doc_stat`.`datesubmit`,'%b-%d-%Y') AS `datesubmit`,
                    `tbl_doc_stat`.`stat`,
                    CONCAT(`tbl_dccmembers`.`fname`,' ',`tbl_dccmembers`.`mname`,' ',`tbl_dccmembers`.`lname`) AS `dcc_name`, 
                    DATE_FORMAT(`tbl_doc_stat_rto`.`dcc_mem_rto_date_give`,'%b-%d-%Y') AS `dcc_date_given`,
                    DATE_FORMAT(`tbl_doc_stat_rto`.`dcc_mem_rto_last_date`,'%b-%d-%Y') AS `dcc_last_date`, 
                    DATEDIFF(`tbl_doc_stat_rto`.`dcc_mem_rto_last_date`,NOW()) AS `tat`,
                    `tbl_doc_stat`.`userdate`
                FROM 
                    `tbl_doc_stat` 
                INNER JOIN
                    `tbl_office` ON `tbl_office`.`officeID` = `tbl_doc_stat`.`officeid`
                INNER JOIN
                    `tbl_doc_stat_rto` ON `tbl_doc_stat`.`docstatid` = `tbl_doc_stat_rto`.`docstatid` 
                LEFT JOIN
                    `tbl_dccmembers` ON `tbl_dccmembers`.`dccmemid` = `tbl_doc_stat`.`dccmemid`
                WHERE  
                    DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') >= '2023'
                    AND `tbl_doc_stat`.`officeid` = '$officeid'
                    AND `tbl_doc_stat`.`status` = 'A' 
                    AND `tbl_doc_stat`.`dcc_chair_return` IS NULL  

                 /*
                    AND 
                    (
                    `tbl_doc_stat_rto`.`dcc_mem_rto_date_give` IS NOT NULL
                    AND `tbl_doc_stat_rto`.`dcc_mem_rto_date_return` IS NULL

                    OR

                    `tbl_doc_stat_rto`.`dcc_chair_rto_date_give` IS NOT NULL
                    AND `tbl_doc_stat_rto`.`dcc_chair_rto_date_return` IS NULL                    
                    )    

           
                UNION

                SELECT 
                    `tbl_doc_stat`.`docstatid`, 
                    `tbl_doc_stat`.`docno`, 
                    `tbl_doc_stat`.`doccode`, 
                    `tbl_doc_stat`.`doctitle`,
                    DATE_FORMAT(`tbl_doc_stat`.`datesubmit`,'%b-%d-%Y'),
                    `tbl_doc_stat`.`stat`,
                    CONCAT(`tbl_dccmembers`.`fname`,' ',`tbl_dccmembers`.`mname`,' ',`tbl_dccmembers`.`lname`),
                    DATE_FORMAT(`tbl_doc_stat_rto`.`dcc_chair_rto_date_give`,'%b-%d-%Y'),
                    DATE_FORMAT(`tbl_doc_stat_rto`.`dcc_chair_rto_last_date`,'%b-%d-%Y'), 
                    DATEDIFF(`tbl_doc_stat_rto`.`dcc_chair_rto_last_date`,NOW()),
                    `tbl_doc_stat`.`userdate`
                FROM 
                    `tbl_doc_stat` 
                INNER JOIN
                    `tbl_office` ON `tbl_office`.`officeID` = `tbl_doc_stat`.`officeid`
                INNER JOIN
                    `tbl_doc_stat_rto` ON `tbl_doc_stat`.`docstatid` = `tbl_doc_stat_rto`.`docstatid`    
                LEFT JOIN
                    `tbl_dccmembers` ON `tbl_dccmembers`.`dccmemid` = `tbl_doc_stat`.`dcc_chair_id`                                                                                  
                WHERE  
                    DATE_FORMAT(`tbl_doc_stat`.`userdate`, '%Y') >= '2023'
                    AND `tbl_doc_stat`.`officeid` = '$officeid'
                    AND `tbl_doc_stat`.`status` = 'A' 
                    AND `tbl_doc_stat_rto`.`dcc_chair_rto_date_give` IS NOT NULL
                    AND `tbl_doc_stat_rto`.`dcc_chair_rto_date_return` IS NULL*/

                ORDER BY `userdate` DESC
            ");  


    if(mysqli_num_rows($q_ua_doclist) > 0){

        $ua_count = mysqli_num_rows($q_ua_doclist);
    ?>

    <!-- Modal -->
      <div class="modal fade" id="mod_ua" role="dialog">
        <div class="modal-dialog modal-lg" style="width: 80%;" >
          <!-- Modal content-->  
          <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal">&times;</button>
              <h4 class="modal-title">You have <span class="badge progress-bar-danger money1"><?php print mysqli_num_rows($q_ua_doclist); ?></span> Unsettled Policies
                <?php 
                if( ($ua_count >= 300 && $officeid == '85') || ($ua_count >= 71 && $officeid != '85') ){ 
                    print '<span style="color: red;" >[Settle first to be able to Add DCRRF]</span>';
                }

                ?>
              </h4>
            </div>
            <div class="modal-body" id="mod_pm_content" >

                <table border="1" style=" border-collapse:collapse; font-size:11px; font-family:Arial Narrow; " cellpadding="0" cellspacing="0"  >
                  <thead>
                    <tr>
                        <th width="9%" >Document ID #</th>
                        <th width="14%" >Document Code</th>
                        <th width="37%" >Document Title</th>
                        <th width="14%" >DCC</th>
                        <th width="9%" >Date Given</th>
                        <th width="9%" >Last Date</th>
                        <th width="8%" >&nbsp;</th>
                    </tr>
                  </thead>
                  <?php
                  while($r_ua_doclist = mysqli_fetch_array($q_ua_doclist, MYSQLI_ASSOC)){
                    $tat = intval($r_ua_doclist['tat']);?>
                    <tr>
                        <td><?php print $r_ua_doclist['docno']; ?></td>
                        <td><?php print $r_ua_doclist['doccode']; ?></td>
                        <td><?php print $r_ua_doclist['doctitle']; ?></td>
                        <td><?php print $r_ua_doclist['dcc_name']; ?></td>
                        <td><?php print $r_ua_doclist['dcc_date_given']; ?></td>
                        <td><?php print $r_ua_doclist['dcc_last_date']; ?></td>
                        <td>
                        <?php
                            if($tat >= 0){
                                print '&nbsp;<span style="color:green;" >'.$tat.' day(s) left.</span>';
                            }else{
                                print '&nbsp;<span style="color:red;" >'.$tat.' day(s) delayed.</span>';
                            }
                        ?>                                            
                        </td>                                        
                    </tr>
                  <?php
                  }?>
                </table> 

            </div>
            <div class="modal-footer">
                <button type="button" id="btn_close" class="btn btn-default btn-sm" data-dismiss="modal"><span class="glyphicon glyphicon-remove" ></span> Close</button>
            </div>
          </div>
         
        </div>
      </div>
    <!--End Modal-->
    <?php
    }?>

    <input type="hidden" id="hid_ua_count" value="<?php print $ua_count; ?>" />