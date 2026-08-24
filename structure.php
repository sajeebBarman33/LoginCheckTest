<?php

if(isset($_GET['token']) && $_GET['token']=='load_material_data'){
		
	
require('admin/connection.php');
require('include/function_common.php');

odbc_exec($conn_db,"DELETE FROM [tbl_product_structure_ifs]");

echo $qry="SELECT ROWNUM,PART_NO,ENG_CHG_LEVEL,ALTERNATIVE_NO,LINE_ITEM_NO, CONSUMPTION_ITEM,COMPONENT_PART,
IFSAPP.INVENTORY_PART_API.Get_Description(Contract,COMPONENT_PART) COMPONENT_DESC,
PRINT_UNIT, QTY_PER_ASSEMBLY,CREATE_DATE, LAST_ACTIVITY_DATE from IFSAPP.PROD_STRUCTURE 
";

$ins_val='';
$result=odbc_exec($conn_ifs,$qry);
	while(odbc_fetch_row($result)){
		
		$ROWNUM= odbc_result($result, 'ROWNUM');
		$PART_NO= odbc_result($result, 'PART_NO');
		$ENG_CHG_LEVEL= odbc_result($result, 'ENG_CHG_LEVEL');
		$ALTERNATIVE_NO= odbc_result($result, 'ALTERNATIVE_NO');
		$LINE_ITEM_NO= odbc_result($result, 'LINE_ITEM_NO');
		$CONSUMPTION_ITEM= odbc_result($result, 'CONSUMPTION_ITEM');
		$COMPONENT_PART= odbc_result($result, 'COMPONENT_PART');
		$COMPONENT_DESC= odbc_result($result, 'COMPONENT_DESC');
		$PRINT_UNIT= odbc_result($result, 'PRINT_UNIT');
		$QTY_PER_ASSEMBLY= odbc_result($result, 'QTY_PER_ASSEMBLY');
		$CREATE_DATE= odbc_result($result, 'CREATE_DATE');
	
	$SQL="INSERT INTO [tbl_product_structure_ifs]
           (
            [APEX_SALES_PART]
           ,[RIVISION]
           ,[ALTERNATIVENO]
           ,[LINEITEMNO]
           ,[CONSUMPTIONITEM]
           ,[MATERIAL]
           ,[MATERIALDESC]
           ,[UOM]
           ,[QUANTITY]
           ,[CREATEDATE])
		
		VALUES(
			
		    '$PART_NO'
		   ,'$ENG_CHG_LEVEL'
		   ,'$ALTERNATIVE_NO'
		   ,$LINE_ITEM_NO
		   ,'$CONSUMPTION_ITEM'
		   ,'$COMPONENT_PART'
		   ,'$COMPONENT_DESC'
		   ,'$PRINT_UNIT'
		   ,$QTY_PER_ASSEMBLY
		   ,'$CREATE_DATE'
		   
		) ";
	
	
	odbc_exec($conn_db,$SQL);
		
	 }
}




?>

