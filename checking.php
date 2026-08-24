

<?php
if(isset($_GET['material'])){
$conn_db=odbc_connect('odbc_afldb','sa','admin@123');
 $sql="select * from material_list
where PART_NO in('27-IW151102-X-P1-XE-WHT-X','27-IW151103-P1-X-XE-WHT-X')";



	$r=odbc_exec($conn_db,$sql);
	$x=array();
	$z=array();
	while(odbc_fetch_row($r)){
			$x['partcode']=odbc_result($r,"part_no");
			$x['desc']=odbc_result($r,"DESCRIPTION");
			$z=$x;
	}
//	print_r($x);
return json_encode($x);
echo json_encode($x);
exit;
}
?>

	<!DOCTYPE html>

<html lang="en">


<head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

        <meta charset="utf-8">

        <!-- Use the .htaccess and remove these lines to avoid edge case issues -->
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">

        <meta name="description" content="">
        <meta name="viewport" content="width=device-width,initial-scale=1">

        <script type="text/javascript" src="js/jquery.js"></script>
		
</head>
<body>


</body>

		<script>
		$(function(){
			$.ajax({
				url:"checking.php",
				dataType:"JSON",
				data:{material:'material'},
				success:function(result){
					console.log(result);
					var obj= jQuery.parseJSON(result);
					console.log(obj);
					$.each(obj,function(k,v){
							alert(v.desc);
					});
				}
			})
		});
		</script>
