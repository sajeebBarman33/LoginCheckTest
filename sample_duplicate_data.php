<?php
	if(isset($_POST['input'])){
	
	include('connection.php');
		$t='';
		$t=$_POST['input'];
		$sql="SELECT so.sample_order_no 
			FROM tbl_sample_order so 
			WHERE so.sample_order_id=(SELECT MAX(so1.sample_order_id) FROM tbl_sample_order so1 WHERE so1.sample_order_no LIKE '173%')";
			
			$rs=odbc_exec($conn_db,$sql);
			while (odbc_fetch_row($rs)){
				$result=odbc_result($rs,'sample_order_no');
				echo json_encode($result);
				return json_encode($result);					
			}

	}
?>