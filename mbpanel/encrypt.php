<!DOCTYPE html>
<html>
<head>
	<title>Encrypt</title>
</head>
<body>
<?php
	require_once("class/Access.class.php");

	$objEncrypt = new Access();
	$result = $objEncrypt->encrypt('petersen2628');

	var_dump($result);
?>
</body>
</html>