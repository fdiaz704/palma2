<?php
//Database login variables
$dbusername = "albacete";
$dbpassword = "H#08rpi9";
$host = "albacete.r3smartcityvmp.com:3306";
$mydb = "qabx834";
//Connect to database
$mysqli = new mysqli($host, $dbusername, $dbpassword);
if ($mysqli) {
} else {
	echo "Connection error";
}
mysqli_select_db($mysqli, $mydb) or die("Database selection error");
