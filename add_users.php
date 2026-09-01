<?php
define('INCLUDE_CHECK',true);
require('connection.php');
$result = array();
$input = json_decode(file_get_contents('php://input'), true);
if(isset($input['email']) && isset($input['password']) && isset($input['username'])&& isset($input['address'])){
	$email = $input['email'];
	$password = $input['password'];	
	$username = $input['username'];
	$address = $input['address'];
	$passwordHash = password_hash($password, PASSWORD_DEFAULT);
	$stmt = mysqli_prepare($link, "INSERT INTO user(email,password,username,address,phistory) VALUES(?,?,?,?,'')");
	mysqli_stmt_bind_param($stmt, "ssss", $email, $passwordHash, $username, $address);
	mysqli_stmt_execute($stmt);
	$result['status'] = 'success';
	$result['message'] = 'Inserted Successfully';
}
else{
	$result['status'] = 'error';
	$result['message'] = 'All the fields ((email,password,username,address) are Required';
}
echo json_encode($result);
require('close_connection.php');
?>