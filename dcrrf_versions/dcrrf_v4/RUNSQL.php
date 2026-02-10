<?php
session_start();
if(!isset($_SESSION['userid'])){
header("Location: ../ ");
}else{

    $userid = $_SESSION['userid'];
    extract($_POST);

    include '../connect.php';

    $qdoc = mysqli_query($db," 
        SELECT 
            `docstatid`,
            `docid`,
            `doccode`
        FROM 
            `tbl_doc_stat`
        WHERE 
            `tbl_doc_stat`.`status` = 'A'
            AND DATE_FORMAT(`userdate`,'%Y') = '2023'
    ");


    while($rdoc = mysqli_fetch_array($qdoc, MYSQLI_ASSOC)){
        
        $docid = $rdoc['docid'];
        $doccode = $rdoc['doccode'];


        mysqli_query($db," 
            UPDATE 
                `tbl_document` 
            SET 
                `code`    = '$doccode'

            WHERE `docid`    = '$docid' ");

       
    }


mysqli_close($db);
}

?>
