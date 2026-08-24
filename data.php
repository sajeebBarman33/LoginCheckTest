<?php


		

					//$return['old_apex_article'] = '';
					//$return['last']= '';

		include('admin/connection.php');

		
		$query = " SELECT top 100 apex_sales_part FROM tbl_article_last ";

		
if (isset($_REQUEST['query'])) {

	$q = $_REQUEST['query'];
		
	
 
 // if(isset($_POST['query'])){
    // Add validation and sanitization on $_POST['query'] here
 
    // Now set the WHERE clause with LIKE query
    $query = "SELECT apex_sales_part FROM tbl_article_last WHERE apex_sales_part LIKE '%$q%'";
  }

  $rs=odbc_exec($conn_db,$query);
			if(!$rs)
			{exit("Error in SQL".$rs);}

 // print_r($json);
	$data = array();
$i = 0;

// Grabs all the rows, saves it in $data
while( odbc_fetch_array($rs) ) {
    $data[] = odbc_result($rs,'apex_sales_part');
    $i++;
} 

odbc_close($conn_db); // Closes the connection
$json = json_encode($data); // Generates the JSON, saves it in a variable
//print_r($json);
	 $x=json_encode ($data); //Return the JSON Array
print_r($x);
?>