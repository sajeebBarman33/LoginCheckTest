<?php
	/* if(isset($_POST['sample_order_no'])){
	
		include('admin/connection.php');
		$input='';
		$input=$_POST['sample_order_no'];
		$arr=array();
		$array=explode( '#', $input); 	//parse the string
		$t=$array[0]; 					//take 1st part
		$sql="SELECT so.sample_order_no 
			FROM tbl_sample_order so 
			WHERE so.sample_order_id=(SELECT MAX(so1.sample_order_id) FROM tbl_sample_order so1 
			WHERE so1.sample_order_no LIKE '$t%')";
			
			$rs=odbc_exec($conn_db,$sql);
			while (odbc_fetch_row($rs)){
				$result=odbc_result($rs,'sample_order_no');
		
			$new_arr=array();
			$new_arr=explode( '#', $result); //parse the output
		//$last_sl=$array[1];
		echo json_encode($new_arr);
		return json_encode($new_arr);	
				
			}

	}
	*/ 
		if(isset($_POST['sample_order_no'])){
	
		include('admin/connection.php');
		$input='';
		$input=$_POST['sample_order_no'];
		$arr=array();
		$array=explode( '#', $input); 	//parse the string
		$t=$array[0]; 					//take 1st part
		$sql="select sample_order_no, MAX(duplicate_no) as new_serial from
			tbl_sample_duplicate_no_manage
			where sample_order_no='$t'
			group by sample_order_no ";
			
			$rs=odbc_exec($conn_db,$sql);
			if(odbc_num_rows($rs)>0){
			
			while (odbc_fetch_row($rs)){
			$new_arr=array();
			
				$new_arr[]=odbc_result($rs,'sample_order_no');

				$new_arr[]=odbc_result($rs,'new_serial');
		
				echo json_encode($new_arr);
				return json_encode($new_arr);	
			}	
			}else{
				$new_arr[]=$t;

				$new_arr[]=0;
		
				echo json_encode($new_arr);
				return json_encode($new_arr);	
			
			}

	} 
?>
