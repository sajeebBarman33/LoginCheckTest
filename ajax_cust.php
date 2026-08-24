
<?php
/* 
	File Name : ajax_cust.php
	Included function:
		1. Customer Search by SL
		2. Customer Search by Agent
 */



if(isset($_GET["token"]) && $_get["token"]="get_customers"){

require('admin/connection.php');

			$sql="SELECT 
				   [cust_code]
				  ,[cust_name]
				  FROM tbl_customer
				  ";

			$rs=odbc_exec($conn_db,$sql);
			$return_result='';
			if(!$rs)
			{exit("Error in SQL".$rs);}
				$i=0;
				while (odbc_fetch_row($rs))
				{
				$return_result[$i]['cust_code']= odbc_result($rs,'cust_code');
				$return_result[$i]['cust_name']= odbc_result($rs,'cust_name');
				$i++;
				}
	
			echo json_encode($return_result);
exit;	
}




	if(isset($_POST['name']))
	{
	$input=$_POST['name'];


	 $return_val = array();

		include('admin/connection.php');

			$sql="SELECT [sl]
				  ,[cust_code]
				  ,[cust_name]
				  ,[apex_code]
				  ,[cust_address]
				  ,[cust_contact]
				  ,[cust_Association_No]
				  ,[cust_default_Language]
				  ,[cust_Country]
				  ,[IM_responsable]
				  ,[agent_responsible]
				  ,[currency]
				  ,[size_region]
				  ,[sample_cat]
				  FROM tbl_customer where sl=$input";

			$rs=odbc_exec($conn_db,$sql);
			if(!$rs)
			{exit("Error in SQL".$rs);}

				while (odbc_fetch_row($rs))
				{
					$sl=odbc_result($rs,"sl");        
					$apex_code=mb_strtoupper(odbc_result($rs,"apex_code"));        
					$cust_Country=mb_strtoupper(odbc_result($rs,"cust_Country"));        
					$agent_responsible=mb_strtoupper(odbc_result($rs,"agent_responsible"));        
					$currency=mb_strtoupper(odbc_result($rs,"currency"));        
					$size_region=mb_strtoupper(odbc_result($rs,"size_region"));        
					$sample_cat=mb_strtoupper(odbc_result($rs,"sample_cat"));        
					
					$return_val['apexcode'] = $apex_code;
					$return_val['cust_Country'] = $cust_Country;
					$return_val['agent_responsible'] = $agent_responsible;
					$return_val['currency'] = $currency;
					$return_val['size_region'] = $size_region;
					$return_val['sample_cat'] = $sample_cat;
					
				}
					echo json_encode($return_val);
					return json_encode($return_val);
}

/* Agent wise customer list */

if(isset($_GET['agent'])){
	
	$agent=$_GET['agent'];
	
	require('admin/connection.php');

			$sql="SELECT 
				   [cust_code]
				  ,[cust_name]
				  ,[agent_responsible]
				  FROM tbl_order where order_status=1 
				  AND agent_responsible like('%$agent%')
				  group by 
				  [cust_code]
				  ,[cust_name]
				  ,[agent_responsible]
				  ";

			$rs=odbc_exec($conn_db,$sql);
			$return_result='';
			if(!$rs)
			{exit("Error in SQL".$rs);}
				$i=0;
				while (odbc_fetch_row($rs))
				{
				$return_result[$i]['cust_code']= odbc_result($rs,'cust_code');
				$return_result[$i]['cust_name']= odbc_result($rs,'cust_name');
				$i++;
				}
	
			echo json_encode($return_result);

}

?>