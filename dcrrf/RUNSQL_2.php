<?php
session_start();
if(!isset($_SESSION['userid'])){
header("Location: ../ ");
}else{

    $userid = $_SESSION['userid'];
    extract($_GET);

    include '../connect.php';

    $db2 = mysqli_connect("localhost", "root", "", "edcc_v3") or die("Error connecting to database.");

    $qdocstat = mysqli_query($db," 
        SELECT 
            `docstatid`,
            `doccode`
        FROM 
            `tbl_doc_stat`
        WHERE 
            `tbl_doc_stat`.`docstatid` = '$docstatid'
           
    ");

    $rdocstat = mysqli_fetch_array($qdocstat, MYSQLI_ASSOC);
    $doccode  = $rdocstat['doccode'];

    $qold_doc =  mysqli_query($db2," 
        SELECT 
            `doctypeid`,
            `officeid`,
            `suboffid`,
            `title`,
            `catid`,
            `category`,
            `code`,
            `keywordss`,
            `author`,
            `userid`,
            `date`,
            `filename`,
            `status`,
            `admstatus`,
            `pstat`,
            `admupdate`
        FROM 
            `tbl_document`
        WHERE 
            `tbl_document`.`code` = '$doccode'
           
    ");
    $rold_doc = mysqli_fetch_array($qold_doc, MYSQLI_ASSOC);

    $doctypeid  = $rold_doc['doctypeid'];
    $officeid   = $rold_doc['officeid'];
    $suboffid   = $rold_doc['suboffid'];
    $title      = $rold_doc['title'];
    $catid      = $rold_doc['catid'];
    $category   = $rold_doc['category'];
    $code       = $rold_doc['code'];
    $keywordss  = $rold_doc['keywordss'];
    $author     = $rold_doc['author'];
    $old_userid = $rold_doc['userid'];
    $date       = $rold_doc['date'];
    $filename   = $rold_doc['filename'];
    $status     = $rold_doc['status'];
    $admstatus  = $rold_doc['admstatus'];
    $pstat      = $rold_doc['pstat'];
    $admupdate  = $rold_doc['admupdate'];

    $stmt = $db->prepare("
            INSERT INTO 
                 `tbl_document`
                    (
                    `doctypeid`,
                    `officeid`,
                    `suboffid`,
                    `title`,
                    `catid`,
                    `category`,
                    `code`,
                    `keywordss`,
                    `author`,
                    `userid`,
                    `date`,
                    `status`,
                    `admstatus`,
                    `pstat`,
                    `admupdate`
                     ) 
            VALUES 
                ( ?,?,?,?,?,?,?,?,?,?,?,?,?,?,? ) 
            ");

    $stmt->bind_param("iiisissssisssss", 
                $doctypeid,
                $officeid,
                $suboffid,
                $title,
                $catid,
                $category,
                $code,
                $keywordss,
                $author,
                $old_userid,
                $date,
                $status,
                $admstatus,
                $pstat,
                $admupdate           
            );
    
    $stmt->execute();   

    $docid = mysqli_insert_id($db); 

    $stmt = $db->prepare("
            INSERT INTO 
                 `tbl_document_filehisto`
                    (
                    `docid`,
                    `file_title`,
                    `filename`,
                    `created_by`
                     ) 
            VALUES 
                ( ?,?,?,?) 
            ");

    $stmt->bind_param("issi", 
            $docid,
            $filename,
            $filename,
            $userid
            );
    
    $stmt->execute();  

     
    $qfile = mysqli_query($db," 

        SELECT 
            `filehistid`,
            `docid`,
            `docstatid`

        FROM 
            `tbl_document_filehisto`
        WHERE 
            `tbl_document_filehisto`.`docstatid` = '$docstatid'
           
    ");

    while($rfile = mysqli_fetch_array($qfile, MYSQLI_ASSOC)){
        $filehistid = $rfile['filehistid'];

       
        $stmt = $db->prepare("
                UPDATE
                    `tbl_document_filehisto`
                SET
                    `docid` = ?
                WHERE
                    `filehistid` = ?
                ");

        $stmt->bind_param("ii", 
                    $docid,
                    $filehistid          
                );
        
        $stmt->execute();

    }



mysqli_close($db);
}

?>
