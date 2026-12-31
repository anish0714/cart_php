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
	$user = null;
	// Emails are not unique, so check every account that uses this one.
	while($row = mysqli_fetch_assoc($query)){
		$isHashed = !empty(password_get_info($row['password'])['algo']);
		if($isHashed){
			$matches = password_verify($userPass, $row['password']);
		}
		else{
			// Account created before passwords were hashed.
			$matches = hash_equals($row['password'], $userPass);
		}
		if($matches){
			$user = $row;
			break;
		}
	}
	if($user){
		if(!$isHashed){
			$passwordHash = password_hash($userPass, PASSWORD_DEFAULT);
			$stmt = mysqli_prepare($link, "UPDATE user SET password = ? WHERE id = ?");
			mysqli_stmt_bind_param($stmt, "si", $passwordHash, $user['id']);
			mysqli_stmt_execute($stmt);
		}
		unset($user['password']);
		$result['status'] = 'success';
		$result['data'] = $user;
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