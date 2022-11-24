<?php

session_start();

$username = $_POST['username'];
$password = $_POST['password'];
 
// $username = $mysqli->real_escape_string($username);
// echo $username;
// echo $password;
// $query = "SELECT username, password FROM users WHERE username = '$username' AND password='$password';";
// $result = $mysqli->query($query);

// echo $result->num_rows;

// if($result->num_rows == 1) 
if($username == "emisalba" and $password == "emisalba")
{
	$_SESSION['user'] = $username;
	header('Location: home.php');  
}
else{ 
header('Location: login.html');
// 	// $_SESSION['user'] = $username;
// 	// header('Location: home.php');  

}
?>