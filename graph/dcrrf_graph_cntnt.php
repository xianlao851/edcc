<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");


extract($_GET);

include '../phpgraphlib-master/phpgraphlib.php';
include '../connect.php';

$graph = new PHPGraphLib(700, 550);


if(!isset($cyear))
$cyear = '2025';


$graph_title = $cyear;
$graph->setTitleColor('green');



    $sqlconcat = '';

    if(isset($doctype)){
        if($doctype != '0')
        $sqlconcat .= " AND `tbl_doc_stat`.`stat`='$doctype' ";

        if($doctype == 'N'){
            $graph_title = 'New '.$cyear;

            $graph->setLegendColor('gray');
            $graph->setLegendTextColor('white');
            $graph->setLegendOutlineColor('black');
            $graph->setSwatchOutlineColor('white');

        }else if($doctype == 'R'){
            $graph_title = 'Revision '.$cyear;
            //$graph->setTitleColor('pink');

            $graph->setLegendColor('pink');
            $graph->setLegendTextColor('white');
            $graph->setLegendOutlineColor('black');
            $graph->setSwatchOutlineColor('white');

        }else if($doctype == 'C'){
            $graph_title = 'Cancellation '.$cyear;
            //$graph->setTitleColor('orange');

            $graph->setLegendColor('orange');
            $graph->setLegendTextColor('white');
            $graph->setLegendOutlineColor('black');
            $graph->setSwatchOutlineColor('white');


        }else if($doctype == 'D'){
            $graph_title = 'Deletion '.$cyear;
            //$graph->setTitleColor('red');

            $graph->setLegendColor('red');
            $graph->setLegendTextColor('white');
            $graph->setLegendOutlineColor('black');
            $graph->setSwatchOutlineColor('white');

        }

    }

    if(isset($dvsnid)){

        if($dvsnid != '0')
        $sqlconcat .= " AND `tbl_office`.`deptID`='$dvsnid' ";

        if($dvsnid == '1')
        $graph_title .= ' - OMCC';

        else if($dvsnid == '2')
        $graph_title .= ' - Medical';

        else if($dvsnid == '3')
        $graph_title .= ' - Nursing';
        
        else if($dvsnid == '4')
        $graph_title .= ' - HOPSS';
    
        else if($dvsnid == '5')
        $graph_title .= ' - Finance';   

        else if($dvsnid == '6')
        $graph_title .= ' - Committee';         

        else if($dvsnid == '7')
        $graph_title .= ' - Allied';  

    }
    

    if(isset($officeid)){

        if($officeid != '0'){
            $sqlconcat .= " AND `tbl_doc_stat`.`officeid`='$officeid' ";

            $qofficename = mysqli_query($db," SELECT `officeName` FROM `tbl_office` WHERE `officeID` = '$officeid' ");
            $rofficename = mysqli_fetch_array($qofficename, MYSQLI_ASSOC);
            $offnaname = $rofficename['officeName'];

            $graph_title .= ' ['.$offnaname.']'; 
        }

    }


    $m_jan = $cyear.'-01';
    $m_feb = $cyear.'-02';
    $m_mar = $cyear.'-03';
    $m_apr = $cyear.'-04';
    $m_may = $cyear.'-05';
    $m_jun = $cyear.'-06';
    $m_jul = $cyear.'-07';
    $m_aug = $cyear.'-08';
    $m_sep = $cyear.'-09';
    $m_oct = $cyear.'-10';
    $m_nov = $cyear.'-11';
    $m_dec = $cyear.'-12';

    $countjan = 0;
    $qjan = mysqli_query($db," 
                SELECT 
                    COUNT(`tbl_doc_stat`.`docstatid`) AS `dscount`
                FROM 
                    `tbl_doc_stat` 
                LEFT JOIN
                    `tbl_office` ON `tbl_doc_stat`.`officeid` = `tbl_office`.`officeID`
                WHERE  
                    `tbl_doc_stat`.`userdate` LIKE '$m_jan%'
                    AND `tbl_doc_stat`.`status` = 'A' $sqlconcat ");  

    if(mysqli_num_rows($qjan) > 0){
        $rjan = mysqli_fetch_array($qjan, MYSQLI_ASSOC);
        $countjan = floatval($rjan['dscount']);
      
    }                

    $countfeb = 0;
    $qfeb = mysqli_query($db," 
                SELECT 
                    COUNT(`docstatid`) AS `dscount`
                FROM 
                    `tbl_doc_stat` 
                LEFT JOIN
                    `tbl_office` ON `tbl_doc_stat`.`officeid` = `tbl_office`.`officeID`                    
                WHERE  
                    `tbl_doc_stat`.`userdate` LIKE '$m_feb%'
                    AND `tbl_doc_stat`.`status` = 'A' $sqlconcat ");  

    if(mysqli_num_rows($qfeb) > 0){
        $rfeb = mysqli_fetch_array($qfeb, MYSQLI_ASSOC);
        $countfeb = floatval($rfeb['dscount']);
      
    }   

    $countmar = 0;
    $qmar = mysqli_query($db," 
                SELECT 
                    COUNT(`docstatid`) AS `dscount`
                FROM 
                    `tbl_doc_stat` 
                LEFT JOIN
                    `tbl_office` ON `tbl_doc_stat`.`officeid` = `tbl_office`.`officeID`                    
                WHERE  
                    `tbl_doc_stat`.`userdate` LIKE '$m_mar%'
                    AND `tbl_doc_stat`.`status` = 'A' $sqlconcat ");  

    if(mysqli_num_rows($qmar) > 0){
        $rmar = mysqli_fetch_array($qmar, MYSQLI_ASSOC);
        $countmar = floatval($rmar['dscount']);
      
    }   


    $countapr = 0;
    $qapr = mysqli_query($db," 
                SELECT 
                    COUNT(`docstatid`) AS `dscount`
                FROM 
                    `tbl_doc_stat` 
                LEFT JOIN
                    `tbl_office` ON `tbl_doc_stat`.`officeid` = `tbl_office`.`officeID`                    
                WHERE  
                    `tbl_doc_stat`.`userdate` LIKE '$m_apr%'
                    AND `tbl_doc_stat`.`status` = 'A' $sqlconcat ");  

    if(mysqli_num_rows($qapr) > 0){
        $rapr = mysqli_fetch_array($qapr, MYSQLI_ASSOC);
        $countapr = floatval($rapr['dscount']);
      
    } 

    $countmay = 0;
    $qmay = mysqli_query($db," 
                SELECT 
                    COUNT(`docstatid`) AS `dscount`
                FROM 
                    `tbl_doc_stat` 
                LEFT JOIN
                    `tbl_office` ON `tbl_doc_stat`.`officeid` = `tbl_office`.`officeID`                    
                WHERE  
                    `tbl_doc_stat`.`userdate` LIKE '$m_may%'
                    AND `tbl_doc_stat`.`status` = 'A' $sqlconcat ");  

    if(mysqli_num_rows($qmay) > 0){
        $rmay = mysqli_fetch_array($qmay, MYSQLI_ASSOC);
        $countmay = floatval($rmay['dscount']);
      
    } 

    $countjun = 0;
    $qjun = mysqli_query($db," 
                SELECT 
                    COUNT(`docstatid`) AS `dscount`
                FROM 
                    `tbl_doc_stat` 
                LEFT JOIN
                    `tbl_office` ON `tbl_doc_stat`.`officeid` = `tbl_office`.`officeID`                    
                WHERE  
                    `tbl_doc_stat`.`userdate` LIKE '$m_jun%'
                    AND `tbl_doc_stat`.`status` = 'A' $sqlconcat ");  

    if(mysqli_num_rows($qjun) > 0){
        $rjun = mysqli_fetch_array($qjun, MYSQLI_ASSOC);
        $countjun = floatval($rjun['dscount']);
      
    } 

    $countjul = 0;
    $qjul = mysqli_query($db," 
                SELECT 
                    COUNT(`docstatid`) AS `dscount`
                FROM 
                    `tbl_doc_stat` 
                LEFT JOIN
                    `tbl_office` ON `tbl_doc_stat`.`officeid` = `tbl_office`.`officeID`                    
                WHERE  
                    `tbl_doc_stat`.`userdate` LIKE '$m_jul%'
                    AND `tbl_doc_stat`.`status` = 'A' $sqlconcat ");  

    if(mysqli_num_rows($qjul) > 0){
        $rjul = mysqli_fetch_array($qjul, MYSQLI_ASSOC);
        $countjul = floatval($rjul['dscount']);
      
    } 

    $countaug = 0;
    $qaug = mysqli_query($db," 
                SELECT 
                    COUNT(`docstatid`) AS `dscount`
                FROM 
                    `tbl_doc_stat` 
                LEFT JOIN
                    `tbl_office` ON `tbl_doc_stat`.`officeid` = `tbl_office`.`officeID`                    
                WHERE  
                    `tbl_doc_stat`.`userdate` LIKE '$m_aug%'
                    AND `tbl_doc_stat`.`status` = 'A' $sqlconcat ");  

    if(mysqli_num_rows($qaug) > 0){
        $raug = mysqli_fetch_array($qaug, MYSQLI_ASSOC);
        $countaug = floatval($raug['dscount']);
      
    } 

    $countsep = 0;
    $qsep = mysqli_query($db," 
                SELECT 
                    COUNT(`docstatid`) AS `dscount`
                FROM 
                    `tbl_doc_stat` 
                LEFT JOIN
                    `tbl_office` ON `tbl_doc_stat`.`officeid` = `tbl_office`.`officeID`                    
                WHERE  
                    `tbl_doc_stat`.`userdate` LIKE '$m_sep%'
                    AND `tbl_doc_stat`.`status` = 'A' $sqlconcat ");  

    if(mysqli_num_rows($qsep) > 0){
        $rsep = mysqli_fetch_array($qsep, MYSQLI_ASSOC);
        $countsep = floatval($rsep['dscount']);
      
    } 

    $countoct = 0;
    $qoct = mysqli_query($db," 
                SELECT 
                    COUNT(`docstatid`) AS `dscount`
                FROM 
                    `tbl_doc_stat` 
                LEFT JOIN
                    `tbl_office` ON `tbl_doc_stat`.`officeid` = `tbl_office`.`officeID`                    
                WHERE  
                    `tbl_doc_stat`.`userdate` LIKE '$m_oct%'
                    AND `tbl_doc_stat`.`status` = 'A' $sqlconcat ");  

    if(mysqli_num_rows($qoct) > 0){
        $roct = mysqli_fetch_array($qoct, MYSQLI_ASSOC);
        $countoct = floatval($roct['dscount']);
      
    } 

    $countnov = 0;
    $qnov = mysqli_query($db," 
                SELECT 
                    COUNT(`docstatid`) AS `dscount`
                FROM 
                    `tbl_doc_stat` 
                LEFT JOIN
                    `tbl_office` ON `tbl_doc_stat`.`officeid` = `tbl_office`.`officeID`                    
                WHERE  
                    `tbl_doc_stat`.`userdate` LIKE '$m_nov%'
                    AND `tbl_doc_stat`.`status` = 'A' $sqlconcat ");  

    if(mysqli_num_rows($qnov) > 0){
        $rnov = mysqli_fetch_array($qnov, MYSQLI_ASSOC);
        $countnov = floatval($rnov['dscount']);
      
    } 


    $countdec = 0;
    $qdec = mysqli_query($db," 
                SELECT 
                    COUNT(`docstatid`) AS `dscount`
                FROM 
                    `tbl_doc_stat` 
                LEFT JOIN
                    `tbl_office` ON `tbl_doc_stat`.`officeid` = `tbl_office`.`officeID`                    
                WHERE  
                    `tbl_doc_stat`.`userdate` LIKE '$m_dec%'
                    AND `tbl_doc_stat`.`status` = 'A' $sqlconcat ");  

    if(mysqli_num_rows($qdec) > 0){
        $rdec = mysqli_fetch_array($qdec, MYSQLI_ASSOC);
        $countdec = floatval($rdec['dscount']);
      
    } 

    $data = array("Jan" => $countjan, "Feb" => $countfeb, "Mar" => $countmar, "Apr" => $countapr, "May" => $countmay, "Jun" => $countjun, "Jul" => $countjul, "Aug" => $countaug, "Sep" => $countsep, "Oct" => $countoct, "Nov"                 => $countnov, "Dec" => $countdec);

    $totaldoc = 0;
    $totaldoc = $countjan
                +$countfeb
                +$countmar
                +$countapr
                +$countmay
                +$countjun
                +$countjul
                +$countaug
                +$countsep
                +$countoct
                +$countnov
                +$countdec;

    $graph->addData($data);
    $graph->setTitle($graph_title);
    $graph->setTitleLocation('left');

    $graph->setGradient('green', 'yellow');
    #$graph->setLine(true);
    $graph->setDataPoints(true);
    $graph->setDataPointColor('green');
    $graph->setDataValues(true);
    $graph->setDataValueColor('black');
    $graph->setLegend(true);
    $graph->setLegendTitle('Total: '.number_format($totaldoc,0,'',','));



    $graph->setXValuesHorizontal(true);
    $graph->createGraph();
