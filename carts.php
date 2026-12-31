<?php
define('INCLUDE_CHECK',true);
require('connection.php');
$result = array();
$userId = isset($_GET['userid']) ? $_GET['userid'] : '';
if($userId){
	$stmt = mysqli_prepare($link, "SELECT * FROM cart WHERE user = ?");
	mysqli_stmt_bind_param($stmt, "s", $userId);
	mysqli_stmt_execute($stmt);
	$query = mysqli_stmt_get_result($stmt);
	if(mysqli_num_rows($query)){
		$result['status'] = 'success';
		$result['data'] = mysqli_fetch_assoc($query);
	}
	else{
		$result['status'] = 'error';
		$result['message'] = 'Wrong userId';
}
	}
else{
	$result['status'] = 'error';
	$result['message'] = 'userID';
}

echo json_encode($result);
require('close_connection.php');
?>