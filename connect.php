<?php
#$db = mysql_connect("localhost","root","") or die("Error connecting to database.");
#mysql_select_db("db_leave",$db) or die("Couldn't select the database!"); 
#$db = mysqli_connect("localhost:3307", "root", "", "pims") or die("Error connecting to database.");
//$db = mysqli_connect("localhost", "root", "", "pims") or die("Error connecting to database.");
$db = mysqli_connect("localhost", "root", "", "edcc_orig") or die("Error connecting to database.");
date_default_timezone_set('Asia/Manila'); // CDT
?>
