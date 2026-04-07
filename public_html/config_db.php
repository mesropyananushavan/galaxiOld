<?php
// ini_set('display_errors', 1);
require __DIR__ . '/params.php';


$link = mysql_connect(DB_HOST.':'.DB_PORT, DB_USER, DB_PASS) or die ( "Connection Refused" );
mysql_set_charset('utf8',$link);
mysql_select_db(DB_DSN, $link);
session_start();

try {	
$pdo = new PDO('mysql:host=' . DB_HOST . ';port=' .DB_PORT . ';dbname=' . DB_DSN, DB_USER, DB_PASS);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
	echo 'Connection refused';

} 
