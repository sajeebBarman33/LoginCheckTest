

<?php
/* GET Revision */
if(isset($_POST['PART_NO']) && isset($_POST['token']) && $_POST['token']=='get_revision'){

include('admin/connection.php');
	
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

include('admin/connection.php');
	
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

include('admin/connection.php');
	
	$PART_NO=$_POST['PART_NO'];
	$ENG_CHG_LEVEL=$_POST['ENG_CHG_LEVEL'];
	$ALTERNATIVE_NO=$_POST['ALTERNATIVE_NO'];
/* 
	$sql="		  
		SELECT DISTINCT el.SL, el.SECTION,el.CODE, el.ELEMENT,  mm.OLD_PART_CODE,mm.MATERIAL, mm.NEW_PART_CODE, ips.QUANTITY, ips.UOM, ips.INFO1 
		FROM
			  tbl_product_structure_ifs ips
			, dbo.tbl_mapped_material mm
			, dbo.tbl_sample_material_dtls sm
			, dbo.tbl_element el
		WHERE ips.MATERIAL=mm.OLD_PART_CODE
			and mm.sl=(select MIN(tmm.sl) from dbo.tbl_mapped_material tmm where tmm.OLD_PART_CODE=mm.OLD_PART_CODE)
			and mm.MATERIAL=sm.material
			and sm.sl = ( select min(tsm.sl) from  dbo.tbl_sample_material_dtls tsm where tsm.material=mm.MATERIAL )
			and el.sample_element=sm.element
			and ips.APEX_SALES_PART='$PART_NO' AND ips.RIVISION='$ENG_CHG_LEVEL' AND ips.ALTERNATIVENO='$ALTERNATIVE_NO' ";
	 */
	$sql="		  
		SELECT DISTINCT el.SL, el.SECTION,el.CODE, el.ELEMENT,  mm.OLD_PART_CODE,mm.MATERIAL, mm.NEW_PART_CODE, ips.QUANTITY, ips.UOM, ips.INFO1 
		FROM
			  tbl_product_structure_ifs ips
			, dbo.tbl_mapped_material mm
			, dbo.tbl_sample_material_dtls sm
			, dbo.tbl_element el
		WHERE ips.MATERIAL=mm.OLD_PART_CODE
			and mm.MATERIAL=sm.material
			and el.sample_element=sm.element
			and ips.APEX_SALES_PART='$PART_NO' AND ips.RIVISION='$ENG_CHG_LEVEL' AND ips.ALTERNATIVENO='$ALTERNATIVE_NO' ";
	$sql="		
	SELECT  el.SL, el.SECTION,el.CODE, el.ELEMENT,  mm.OLD_PART_CODE,mm.MATERIAL, mm.NEW_PART_CODE, ips.QUANTITY, ips.UOM, ips.INFO1 
		FROM
			  tbl_product_structure_ifs ips
			, dbo.tbl_mapped_material mm
			, dbo.tbl_sample_material_dtls sm
			, dbo.tbl_element el
			, (SELECT  min(el1.SL) Sl,mm1.OLD_PART_CODE,mm1.MATERIAL
				FROM
					  tbl_product_structure_ifs ips1
					, dbo.tbl_mapped_material mm1
					, dbo.tbl_sample_material_dtls sm1
					, dbo.tbl_element el1
				WHERE ips1.MATERIAL=mm1.OLD_PART_CODE
					and ips1.APEX_SALES_PART='$PART_NO' AND ips1.RIVISION='$ENG_CHG_LEVEL' AND ips1.ALTERNATIVENO='$ALTERNATIVE_NO'  
					and mm1.MATERIAL=sm1.material
					and el1.sample_element=sm1.element
				group by mm1.OLD_PART_CODE,mm1.MATERIAL) vc
		WHERE ips.MATERIAL=mm.OLD_PART_CODE
			and mm.MATERIAL=sm.material
			and el.sample_element=sm.element
			and ips.APEX_SALES_PART='$PART_NO' AND ips.RIVISION='$ENG_CHG_LEVEL' AND ips.ALTERNATIVENO='$ALTERNATIVE_NO' 
			and mm.OLD_PART_CODE=vc.OLD_PART_CODE
		GROUP BY el.SL, el.SECTION,el.CODE, el.ELEMENT,  mm.OLD_PART_CODE,mm.MATERIAL, mm.NEW_PART_CODE, ips.QUANTITY, ips.UOM, ips.INFO1 
		ORDER BY OLD_PART_CODE";	
	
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
				$material['SL']=trim(odbc_result($rs,"SL"));
				$material['SECTION']=trim(odbc_result($rs,"SECTION"));
				$material['CODE']=trim(odbc_result($rs,"CODE"));
				$material['MATERIAL']=trim(odbc_result($rs,"MATERIAL"));
				$material['ELEMENT']=trim(odbc_result($rs,"ELEMENT"));
				$material['OLD_PART_CODE']=trim(odbc_result($rs,"OLD_PART_CODE"));
				$material['NEW_PART_CODE']=trim(odbc_result($rs,"NEW_PART_CODE"));
				$material['QUANTITY']=(odbc_result($rs,"QUANTITY"));
				$material['UOM']=trim(odbc_result($rs,"UOM"));
				$material['INFO1']=trim(odbc_result($rs,"INFO1"));
				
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