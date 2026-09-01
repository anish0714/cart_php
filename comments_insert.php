<?php
define('INCLUDE_CHECK',true);
require('connection.php');
$result = array();
$input = json_decode(file_get_contents('php://input'), true);
if(isset($input['product']) && isset($input['user']) && isset($input['rating']) && isset($input['comment'])){
	$user = $input['user'];
	$rating = $input['rating'];
	$product = $input['product'];
	$image = $input['image'];
	$comment = $input['comment'];
	$stmt = mysqli_prepare($link, "INSERT INTO comment(user,rating,product,image,comment) VALUES(?,?,?,?,?)");
	mysqli_stmt_bind_param($stmt, "sssss", $user, $rating, $product, $image, $comment);
	mysqli_stmt_execute($stmt);
	$result['status'] = 'success';
	$result['message'] = 'Inserted Successfully';
}
else{
	$result['status'] = 'error';
	$result['message'] = 'All the fields ((user,rating,product,image,comment) are Required';
}
echo json_encode($result);
require('close_connection.php');
?>