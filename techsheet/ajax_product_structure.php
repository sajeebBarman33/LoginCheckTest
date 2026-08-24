

<?php
/* GET Revision */
if(isset($_POST['PART_NO']) && isset($_POST['token']) && $_POST['token']=='get_revision'){

include('../admin/connection.php');
	
	$PART_NO=$_POST['PART_NO'];
	$sql="SELECT distinct RIVISION  FROM  tbl_product_structure_ifs WHERE APEX_SALES_PART='$PART_NO' ";
	
	$rs=odbc_exec($conn_db,$sql);
	if(!$rs)
		{exit("Error in SQL".$rs);}
		
			while (odbc_fetch_row($rs))
			{
				$ENG_CHG_LEVEL=trim(odbc_result($rs,"RIVISION"));
				echo '<option value="'.$ENG_CHG_LEVEL.'">'.mb_strtoupper($ENG_CHG_LEVEL).'</option>';
			}
	exit;
}
?>


<?php
/* GET alternate */
if(isset($_POST['PART_NO']) && isset($_POST['ENG_CHG_LEVEL']) && isset($_POST['token']) && $_POST['token']=='get_alternet'){

include('../admin/connection.php');
	
	$PART_NO=$_POST['PART_NO'];
	$ENG_CHG_LEVEL=$_POST['ENG_CHG_LEVEL'];
	$sql="SELECT distinct ALTERNATIVENO  FROM  tbl_product_structure_ifs WHERE APEX_SALES_PART='$PART_NO' AND RIVISION='$ENG_CHG_LEVEL' ";
	
	$rs=odbc_exec($conn_db,$sql);
	if(!$rs)
		{exit("Error in SQL".$rs);}
		
			while (odbc_fetch_row($rs))
			{
				$ALTERNATIVE_NO=odbc_result($rs,"ALTERNATIVENO");
				echo '<option value="'.$ALTERNATIVE_NO.'">'.mb_strtoupper($ALTERNATIVE_NO).'</option>';
			}
	exit;
}
?>


<?php
/* GET alternate */
if(isset($_POST['PART_NO']) && isset($_POST['ENG_CHG_LEVEL']) &&  isset($_POST['ALTERNATIVE_NO']) && isset($_POST['token']) && $_POST['token']=='get_material'){

include('../admin/connection.php');
	
	$PART_NO=$_POST['PART_NO'];
	$ENG_CHG_LEVEL=$_POST['ENG_CHG_LEVEL'];
	$ALTERNATIVE_NO=$_POST['ALTERNATIVE_NO'];

		$sql="select distinct material, SUBSTRING(material,1,2) as PRECODE , ips.QUANTITY, ips.MATERIALDESC, ips.INFO1, ips.UOM, pm.STARTING_CODE, pm.SUB_CATEGORY 
			from tbl_product_structure_ifs ips full join [tbl_part_material] pm on SUBSTRING(ips.material,1,2)=pm.starting_code
			where ips.APEX_SALES_PART='$PART_NO'
			AND ips.RIVISION='$ENG_CHG_LEVEL'
			AND ips.ALTERNATIVENO='$ALTERNATIVE_NO'
			order  by starting_code";
	
	$rs=odbc_exec($conn_db,$sql);
	$rs2=odbc_exec($conn_db,$sql);
	if(!$rs)
		{exit("Error in SQL".$rs);}
	
	$count=odbc_num_rows($rs2);
	if($count>0){
		$rtn_val=array();
		$material=array();
		while (odbc_fetch_row($rs))
			{
				/* $material['SL']=trim(odbc_result($rs,"SL"));
				$material['SECTION']=trim(odbc_result($rs,"SECTION"));
				$material['CODE']=trim(odbc_result($rs,"CODE"));
				$material['ELEMENT']=trim(odbc_result($rs,"ELEMENT")); 
				 */
				$material['PRECODE']=trim(odbc_result($rs,"PRECODE"));
				$material['MATERIAL']=trim(odbc_result($rs,"MATERIAL"));
				$material['MATERIALDESC']=trim(odbc_result($rs,"MATERIALDESC"));
				
				$material['QUANTITY']=(odbc_result($rs,"QUANTITY"));
				$material['UOM']=trim(odbc_result($rs,"UOM"));
				$material['INFO1']=trim(odbc_result($rs,"INFO1"));
				$material['STARTING_CODE']=trim(odbc_result($rs,"STARTING_CODE"));
				$material['SUB_CATEGORY']=trim(odbc_result($rs,"SUB_CATEGORY"));
				$rtn_val[]=$material;
			}

		echo json_encode($rtn_val);
		return json_encode($rtn_val);
	
	}else{
	
		echo $rtn_val = 'null';
		return $rtn_val;

	}
	exit;
}
?>