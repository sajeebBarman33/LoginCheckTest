

<?php
	if(isset($_POST['token']) && $_POST['token']=='bom_search_form_submit'){
		
	include('../admin/connection.php');
	
		$condition=' AND PNO is NULL ';
		if(isset($_POST['chk_last']) && $_POST['chk_last']=='chk_last'){
			$last=$_POST['last'];
			$condition.=" AND b.last='$last' ";
		}
		
		if(isset($_POST['chk_article']) && $_POST['chk_article']=='chk_article'){
			$PART_NO=$_POST['apex_sales_part'];
			$condition.=" AND b.APEX_SALES_PART='$PART_NO' ";
		}
		
		if(isset($_POST['chk_upper_leather']) && $_POST['chk_upper_leather']=='chk_upper_leather'){
			$upper_leather=$_POST['upper_leather'];
			$condition.=" AND b.element like 'leather%' AND material like '%$upper_leather%' ";
		}
		
		if(isset($_POST['chk_upper_lining']) && $_POST['chk_upper_lining']=='chk_upper_lining'){
			$lining=$_POST['lining'];
			$condition.=" AND b.element like 'lining%' AND material like '%$lining%' ";
		}
				
		if(isset($_POST['chk_socks']) && $_POST['chk_socks']=='chk_socks'){
			$lining=$_POST['lining'];
			$condition.=" AND b.element like '%socks%' AND material like '%$socks%' ";
		}
				
		if(isset($_POST['chk_bom']) && $_POST['chk_bom']=='chk_bom'){
			$BOM_NO=$_POST['BOM_NO'];
			$condition.=" AND b.BOM_NO=$BOM_NO ";
		}
	
	$columns='';
	//$query=" select  element from [tbl_part_material] where (element like '%upp%' OR element like '%lini%' OR element like '%sock%' OR element like '%lea%') GROUP BY element order by element;";
	$query = " select  element from [tbl_BOM] b where sl<>'' $condition and ELEMENT IN('LEATHER-1',
'LEATHER-2',
'LEATHER-3',
'LEATHER-4',
'LEATHER-5',
'LEATHER-6',
'LEATHER-7',
'LINING-1',
'LINING-2',
'LINING-3',
'OUT SOLE',
'SOCKS MATERIAL 1',
'SOCKS MATERIAL 2',
'SOCKS MATERIAL 3',
'SOCKS MATERIAL(ATTACHED)',
'SOCKS MATERIAL(PRE-ATTACHED)'
) GROUP BY element ;";


	$rrs=odbc_exec($conn_db,$query);
	$rs2=odbc_exec($conn_db,$query);
	if(odbc_num_rows($rs2)>0){
	
		while(odbc_fetch_row($rrs)){
			$val=odbc_result($rrs,'element');
			$columns.= "[".$val."],";
		}

 $columns=rtrim($columns,",");


  $sql="select sample_order_no, BOM_NO,LAST,APEX_SALES_PART, $columns  
	  from (
		SELECT s.sample_order_no, b.BOM_NO,b.LAST,b.APEX_SALES_PART,b.ELEMENT, b.MATERIAL from 
			  tbl_BOM b LEFT OUTER JOIN tbl_sample_info s on b.BOM_NO= s.bom_no
			  WHERE b.SL<>0 $condition
			 GROUP BY s.sample_order_no, b.BOM_NO,b.LAST,b.APEX_SALES_PART,b.ELEMENT, b.MATERIAL
	) as X
	PIVOT (
	max(MATERIAL)
    for ELEMENT in ($columns)
	) as PVT GROUP BY sample_order_no,BOM_NO,LAST,APEX_SALES_PART, $columns
	order by cast(BOM_NO as int) desc;
	";
	

	$rss=odbc_exec($conn_db,$sql);
	$rs23=odbc_exec($conn_db,$sql);
	$count=odbc_num_rows($rs23);
	if($count<1){
		echo '<div class="alert alert-warning">Sorry, does not match any data...</div>';
		exit;
	}
	
		$fields= odbc_num_fields($rss);

		echo '<table class="table table-responsive table-bordered table-condensed" >
				<thead>
					<tr>';
					echo '<th>Select</th>';
		for($x=1;$x<=$fields;$x++){
			
			echo '<th>'. odbc_field_name($rss,$x). '</th>';
		}
		echo '		<tr>
				</thead>
				<tbody>';
			$rid=0;	
		while(odbc_fetch_row($rss)){
			$rid++;
			echo '<tr class="r_row"  id="'.$rid.'">';
			echo '<td><input type="radio" class="rdo_bom_no" id="'.$rid.'" name="rdo_bom_no" value="'. odbc_result($rss,'BOM_NO'). '"/>
					  <input type="hidden" name="APEX_SALES_PART" id="APEX_SALES_PART'.$rid.'" value="'. odbc_result($rss,'APEX_SALES_PART'). '"/>
				</td>';
			for($x=1;$x<=$fields;$x++){
				
				echo '<td>'. odbc_result($rss,$x). '</td>';
			}
			echo '</tr>';
		}
		echo '</tbody></table>';
	}else{
		echo '<div class="alert alert-warning"><strong>Sorry,</strong> There are result found</div>';
	}
	
		exit;
	}

?>