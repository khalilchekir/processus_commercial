<?php
define('BASE_URL', 'http://localhost/processus_commercial/');
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'processus commercial';

$conn = mysql_connect($db_host, $db_user, $db_pass);
if (!$conn) {
    die('Could not connect: ' . mysql_error());
}
mysql_select_db($db_name, $conn);
?>