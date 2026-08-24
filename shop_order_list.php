<?php
require('admin/connection.php');
if(isset($_POST['query'])){

$query=$_POST['query'];
$user_arr2[]=array();
$sql="select shop_order_no from tbl_order where order_status=1 and shop_order_no like '%$query%'";

$rs=odbc_exec($conn_db,$sql);

while(odbc_fetch_row($rs)){
$data[] = odbc_result($rs,'shop_order_no');

} 

odbc_close($conn_db); // Closes the connection
$json = json_encode($data); // Generates the JSON, saves it in a variable
//print_r($json);
	 $x=json_encode ($data); //Return the JSON Array
print_r($x);
}
?>