<?php
define('INCLUDE_CHECK',true);
require('connection.php');
$result = array();
$productId = isset($_GET['productid']) ? $_GET['productid'] : '';
if($productId){
	$stmt = mysqli_prepare($link, "SELECT * FROM comment WHERE product = ?");
	mysqli_stmt_bind_param($stmt, "s", $productId);
	mysqli_stmt_execute($stmt);
	$query = mysqli_stmt_get_result($stmt);
	if(mysqli_num_rows($query)){
		$result['status'] = 'success';
		$result['data'] = mysqli_fetch_assoc($query);
	}
	else{
		$result['status'] = 'error';
		$result['message'] = 'Wrong productId';
}
	}
else{
	$result['status'] = 'error';
	$result['message'] = 'productID';
}echo json_encode($result);
require('close_connection.php');
?>