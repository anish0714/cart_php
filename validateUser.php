<?php
define('INCLUDE_CHECK',true);
require('connection.php');
$result = array();
$userEmail = isset($_GET['email']) ? $_GET['email'] : '';
$userPass = isset($_GET['password']) ? $_GET['password'] : '';
if($userEmail && $userPass){
	$stmt = mysqli_prepare($link, "SELECT * FROM user WHERE email = ?");
	mysqli_stmt_bind_param($stmt, "s", $userEmail);
	mysqli_stmt_execute($stmt);
	$query = mysqli_stmt_get_result($stmt);
	$row = mysqli_num_rows($query) ? mysqli_fetch_assoc($query) : null;
	if($row && password_verify($userPass, $row['password'])){
		$result['status'] = 'success';
		$result['data'] = $row;
	}
	else{
		$result['status'] = 'error';
		$result['message'] = 'Wrong combination of Email and Password';
	}
}
else{
	$result['status'] = 'error';
	$result['message'] = 'Email or Password is Empty';
}
echo json_encode($result);
require('close_connection.php');
?>