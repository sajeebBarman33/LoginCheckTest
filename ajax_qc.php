
<?php
/* QC Defect */

if(isset($_GET['defect_code'])){
	$defect_code=$_GET['defect_code'];
	require('admin/connection.php');

	$SQL="SELECT explanation_id, explanation_code, explanation
		FROM tbl_qc_defect_explanation
		WHERE 
		defect_code='$defect_code'
		ORDER BY sl
		";
		
	$rs=odbc_exec($conn_db,$SQL);
		while(odbc_fetch_row($rs)){		
			$data[] = odbc_result($rs,'explanation');
		}
	


odbc_close($conn_db); // Closes the connection
$json = json_encode($data); // Generates the JSON, saves it in a variable
//print_r($json);
	 $x=json_encode ($data); //Return the JSON Array
print_r($x);

}



