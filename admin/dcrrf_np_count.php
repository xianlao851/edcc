<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");


extract($_GET);


include '../connect.php';


if(!isset($cyear))
$cyear = '2025';


    $sqlconcat = '';

    if(isset($doctype)){
        if($doctype != '0')
        $sqlconcat .= " AND `tbl_doc_stat`.`stat`='$doctype' ";

        if($doctype == 'N'){
            $graph_title = 'New '.$cyear;

        }else if($doctype == 'R'){
            $graph_title = 'Revision '.$cyear;

        }else if($doctype == 'C'){
            $graph_title = 'Cancellation '.$cyear;

        }else if($doctype == 'D'){
            $graph_title = 'Deletion '.$cyear;

        }

    }

    $sqloffconcat  = '';
  
    
    if(isset($dvsnid)){

        if($dvsnid != '0'){
            $sqlconcat .= " AND `tbl_office`.`deptID`='$dvsnid' AND `tbl_office`.`deptID` NOT IN ('3') ";
            $sqloffconcat = " AND `tbl_office`.`deptID`='$dvsnid' AND `tbl_office`.`deptID` NOT IN ('3')  ";
        }
        
        
        // if($dvsnid == '1')
        // $graph_title .= ' - OMCC';

        // else if($dvsnid == '2')
        // $graph_title .= ' - Medical';

        // else if($dvsnid == '3')
        // $graph_title .= ' - Nursing';
        
        // else if($dvsnid == '4')
        // $graph_title .= ' - HOPSS';
    
        // else if($dvsnid == '5')
        // $graph_title .= ' - Finance';   

        // else if($dvsnid == '6')
        // $graph_title .= ' - Committee';         

        // else if($dvsnid == '7')
        // $graph_title .= ' - Allied';  

    }else{
        $sqlconcat    .= " AND `tbl_office`.`deptID` NOT IN ('3') ";
        $sqloffconcat = " AND `tbl_office`.`deptID` NOT IN ('3')  ";
    }


    #print $sqloffconcat.'<br />'.$sqlconcat;


    if(!isset($officeid) || $officeid == '0'){

       
            $arrnplist[] = null;

            $qoff = mysqli_query($db," 
                    SELECT 
                        `tbl_office`.`officeID`
                        ,`tbl_office`.`officeName` 
                    FROM 
                        `tbl_office` 
                    WHERE 
                        `tbl_office`.`status` = 'A'
                        $sqloffconcat
                        
                    ORDER BY
                        `tbl_office`.`officeName`  ASC
            ");

            if(mysqli_num_rows($qoff) > 0){
                
                while($roff = mysqli_fetch_array($qoff, MYSQLI_ASSOC)){

                    $offid = $roff['officeID'];
                    $offname  = $roff['officeName'];

                    $qall = mysqli_query($db," 
                                SELECT 
                                    `tbl_doc_stat`.`docstatid` AS `dscount` 
                                FROM 
                                    `tbl_doc_stat` 
                                LEFT JOIN
                                    `tbl_office` ON `tbl_doc_stat`.`officeid` = `tbl_office`.`officeID`                            
                                WHERE 
                                    `tbl_doc_stat`.`userdate` LIKE '$cyear%' 
                                    AND `tbl_doc_stat`.`status` = 'A'
                                    AND `tbl_doc_stat`.`officeid` = '$offid'
                                    $sqlconcat
                    ");

                    if(mysqli_num_rows($qall) == 0){

                        $arrnplist[] = array(
                                     "offid" =>$offid,
                                     "offname" => $offname
                                 );
                    }


                }

            }

            if(!empty($arrnplist) && mysqli_num_rows($qoff) > 0){?>

                <div id="divl_np_offlist" >
                    <div style="font-size: 16px;" ><strong>List of Office/Section/Unit with <span style="color:orange;" >no on-going process of policies</span> may it be New, Revision, Deletion and Cancellation.</strong></div>
                    <?php
                        foreach($arrnplist as $nplist){
                            $offid   = $nplist['offid'];
                            $offname = $nplist['offname'];

                            print $offname.'<br />';
                        }?>
                </div>

            
<?php
           } 
        
    }?>
