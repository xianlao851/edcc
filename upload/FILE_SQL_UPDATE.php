<?php
session_start();
if(!isset($_SESSION['userid'])){
header("Location: ../ ");
}else{

$userid = $_SESSION['userid'];
extract($_POST);

include '../connect.php';

$qdoclist = mysqli_query($db, "SELECT `docid`, `filename` FROM `tbl_document` ");
while($rdoclist = mysqli_fetch_array($qdoclist, MYSQLI_ASSOC) ){

	$docid = $rdoclist['docid'];
	$filepath  = $rdoclist['filename'];

    $qstmtdoc = $db->prepare("
            INSERT INTO
                `tbl_document_filehisto`
                (
                `docid`,
                `file_title`,
                `filename`,
                `created_by`
                )
            VALUES
                (?, ?, ?, ?)
            ");
    $qstmtdoc->bind_param("issi", 
                $docid,
                $filepath,
                $filepath,
                $userid
            );
    $qstmtdoc->execute();  


}

mysqli_close($db);
}

?>
