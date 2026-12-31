<?php
define('INCLUDE_CHECK',true);
require('connection.php');
$result = array();
$input = json_decode(file_get_contents('php://input'), true);
if(isset($input['products']) && isset($input['user']) && isset($input['quantities'])){
	$user = $input['user'];
	$quantities = $input['quantities'];
	$products = $input['products'];
	$stmt = mysqli_prepare($link, "INSERT INTO cart(user,quantities,products) VALUES(?,?,?)");
	mysqli_stmt_bind_param($stmt, "sss", $user, $quantities, $products);
	mysqli_stmt_execute($stmt);
	$result['status'] = 'success';
	$result['message'] = 'Inserted Successfully';
}
else{
	$result['status'] = 'error';
	$result['message'] = 'All the fields ((user,quantities,products) are Required';
}
echo json_encode($result);
require('close_connection.php');
?>