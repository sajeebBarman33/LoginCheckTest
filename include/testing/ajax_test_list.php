

<?php

if(isset($_GET['item']) && $_GET['token']=="get_test"){
	include("../../admin/connection.php");
	$item=$_GET['item'];

	$columns='';
	$query=" SELECT test_name FROM [tbl_testing_fail_parameter] where item='$item'";
	$rs=odbc_exec($conn_db,$query);
		while(odbc_fetch_row($rs)){
			$val=odbc_result($rs,'test_name');
			echo '<option value="'.$val.'">'.$val.'</option>';
		}
		exit;
}


/*if(isset($_GET['item']) && isset($_GET['test']) && $_GET['token']=="get_method_limit"){*/
if(isset($_GET['test']) && $_GET['token']=="get_method_limit"){
	include("../../admin/connection.php");
	/*$item=$_GET['item'];*/
	$test=$_GET['test'];
	$return_val = array();

	$columns='';
	/*$query=" SELECT * FROM [tbl_testing_fail_parameter] where item='$item' ANd test_name='$test'";
	change by abid 3/1/2016
	*/
	$query=" SELECT * FROM [tbl_testing_fail_parameter] where  test_name='$test'";
	$rs=odbc_exec($conn_db,$query);
		while(odbc_fetch_row($rs)){
			$val=odbc_result($rs,'test_name');
					
					$return_val['sl'] = mb_strtoupper(odbc_result($rs,"sl")); 
					$return_val['item'] = mb_strtoupper(odbc_result($rs,"item")); 
					$return_val['test_name'] = mb_strtoupper(odbc_result($rs,"test_name")); 
					$return_val['method'] = mb_strtoupper(odbc_result($rs,"method")); 
					$return_val['limit'] = mb_strtoupper(odbc_result($rs,"limit")); 

				}
				echo json_encode($return_val);
				return json_encode($return_val);
		exit;
}




?>