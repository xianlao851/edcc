<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

$filepath = 'PIA_Form.docx';
$file = "../pia_dl/".$filepath;

$arr = explode('.',$filepath);
$ext = '.'.end ($arr);

$dlname =  'PIA_Form_'.date(" Y-m-d_His").$ext;

// Redirect output to a client’s web browser (Excel2007)
header("Content-Description: File Download");
//header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="'.$dlname.'"');
header('Cache-Control: max-age=0');
header ('Expires: 0'); 
header ('Cache-Control: cache, must-revalidate'); // HTTP/1.1
header ('Pragma: public');

readfile ($file);
exit();
?>
