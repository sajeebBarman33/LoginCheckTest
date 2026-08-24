<?php
	if(isset($_GET['data'])){
		$input=$_GET['data'];
			echo MD5($input);

	}
?>

<!DOCTYPE html>

<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
			<body>
		
		<form>
		<input type="text" id="data" name="data">
		<input type="submit">
		</form>
		</body>
		