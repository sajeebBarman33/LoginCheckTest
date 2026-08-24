<?php 
if(isset($_GET['token']) && $_GET['token']="get_part_code" && isset($_GET['part_no']) && $_GET['part_no']!=''){

include('../admin/connection.php');
include('../include/function_common.php');
$partno=trim($_GET['part_no']);
 $ifsSQL="SELECT  IP.PART_NO, IP.DESCRIPTION, IP.UNIT_MEAS
    FROM ifsapp.inventory_part IP
	WHERE  CONTRACT='UNIT1' and ACCOUNTING_GROUP in ('RM','SFG')
	AND IP.PART_NO='$partno';
	";


	
	$ifs_rs3=odbc_exec($conn_ifs,$ifsSQL);
	$total=best_odbc_num_rows($ifs_rs3);
	$result=array();
	$ifs_rs2=odbc_exec($conn_ifs,$ifsSQL);
	if($total>0){
		$result['CUONT']=1;
		$result['PART_NO']=str_replace ("'","",odbc_result($ifs_rs2,"PART_NO"));
		$result['DESCRIPTION']=str_replace ("'","", odbc_result($ifs_rs2,"DESCRIPTION"));
	    $result['UNIT_MEAS']=odbc_result($ifs_rs2,"UNIT_MEAS");
		
	}else{
		$result['CUONT']=0;
	}

	
	$json  = json_encode($result);
echo $json;
return $json;

exit;
}
?>