<?php
	if(isset($_POST['token']) && $_POST['token']=='structure_search_form_submit'){
		
include('../admin/connection.php');
	
	//print_r($_POST);
	
	//$ALTERNATIVE_NO=$_POST['str_alternate'];
	
		$condition='';
			
		$PART_NO=$_POST['apex_sales_part'];
		
		if(isset($_POST['chk_upper_leather']) && $_POST['chk_upper_leather']=='chk_upper_leather'){
			$upper_leather=$_POST['upper_leather'];
			$condition.=" AND pm.SUB_CATEGORY like 'leather%' AND ips.MATERIALDESC like '%$upper_leather%' ";
		}
		
		if(isset($_POST['chk_upper_lining']) && $_POST['chk_upper_lining']=='chk_upper_lining'){
			$lining=$_POST['lining'];
			$condition.=" AND pm.SUB_CATEGORY like 'lining%' AND ips.MATERIALDESC like '%$lining%' ";
		}
				
		if(isset($_POST['chk_socks']) && $_POST['chk_socks']=='chk_socks'){
			$lining=$_POST['lining'];
			$condition.=" AND pm.SUB_CATEGORY like '%socks%' AND ips.MATERIALDESC like '%$socks%' ";
		}
		
$sql="SELECT [SAMPLE_ORDER_ID]
      ,[SAMPLE_TYPE]
      ,[SEASON]+cast([SEASON_YEAR] as nvarchar) as SEASON
      ,[BOM_NO]
      ,[LAST]
      ,[APEX_SALES_PART]
      ,[LEATHER-1]
      ,[LEATHER-2]
      ,[LEATHER-3]
      ,[LEATHER-4]
      ,[LEATHER-5]
      ,[LINING-1(LEATHER)]
      ,[LINING-1(SYNTHETIC)]
      ,[LINING-2 (SYNTHETIC)]
      ,[OUT SOLE (SYN)]
      ,[OUTSOLE (LEATHER)]
	 
  FROM [view_sample_for_catalog] 
	WHERE [APEX_SALES_PART]='$PART_NO'";

	
	
	$rss=odbc_exec($conn_db,$sql);
	$rs2=odbc_exec($conn_db,$sql);
	$count=odbc_num_rows($rs2);
	if($count<1){
		echo '<div class="alert alert-warning">Sorry, does not match any data...</div>';
		exit;
	}
	echo '<form id="sample_submit_for_catalog">
			<input type="hidden" name="token" value="row_for_catalog">';
		$fields= odbc_num_fields($rss);
		echo '<table class="table table-hover table-bordered table-heading table-datatable" id="datatable-1" >
				<thead>
					<tr width="100%">';
					echo '<th><input type="checkbox" id="checkall" />Select All</th>';
		for($x=1;$x<=$fields;$x++){
			
			echo '<th>'. odbc_field_name($rss,$x). '</th>';
		}
		echo '		</tr>
				</thead>
				<tbody>';
			$rid=0;	
		while(odbc_fetch_row($rss)){
			$rid++;
			echo '<tr class="r_row"  id="'.$rid.'" width="100%">';
			echo '<td><input type="checkbox" class="rdo_alternate chkbox" id="'.$rid.'" name="sample_order[]" value="'. odbc_result($rss,'sample_order_id'). '"/>
					  
					  <input type="hidden" name="BOM_NO[]" class="BOM" id="BOM_NO'.$rid.'" value="'. odbc_result($rss,'bom_no'). '"/>
				</td>';
			for($x=1;$x<=$fields;$x++){
				
				echo '<td>'. odbc_result($rss,$x). '</td>';
			}
			echo '</tr>';
		}
		echo '</tbody></table>
		</form>
		';
		?>
		<script>
		$(function(){
			$('#datatable-1').dataTable();
		});
		  
		</script>
		<?php
		exit;
	}
	
	if(isset($_POST['token']) && $_POST['token']=='row_for_catalog'){
		include('../admin/connection.php');
		
		$sample_order=$_POST['sample_order'];
		$sample_order_id='';
		foreach($sample_order as $key=>$val){
		$sample_order_id.=$val.' ,';
			
		}
		$sample_order_id=rtrim($sample_order_id," ,");
		
	echo	$sql="SELECT [SAMPLE_ORDER_ID]
			  ,a.[SAMPLE_TYPE]
			  ,a.[SEASON]+cast(a.[SEASON_YEAR] as nvarchar) as SEASON
			  ,a.[BOM_NO]
			  ,a.[LAST]
			  ,a.[APEX_SALES_PART]
			  ,a.[LEATHER-1]
			  ,a.[LEATHER-2]
			  ,a.[LEATHER-3]
			  ,a.[LEATHER-4]
			  ,a.[LEATHER-5]
			  ,a.[LINING-1(LEATHER)]
			  ,a.[LINING-1(SYNTHETIC)]
			  ,a.[LINING-2 (SYNTHETIC)]
			  ,a.[OUT SOLE (SYN)]
			  ,a.[OUTSOLE (LEATHER)]
			  ,a.[size]
			  ,a.[pair]
			  ,a.[SOCKS MATERIAL 1]
			  ,[m_cost]=(SELECT SUM(b.[QUANTITY]*b.[RATE]) FROM tbl_BOM b where b.BOM_NO=a.BOM_NO )
		  FROM [view_sample_for_catalog] a
		  WHERE  a.[SAMPLE_ORDER_ID] in($sample_order_id) ";
		  $rss=odbc_exec($conn_db,$sql);
		  $rid=0;
			while(odbc_fetch_row($rss)){
				$rid++;
				$newrow='';
				 $newrow='<tr id="row_add'.$rid.'">';
						$newrow.='<td>	  <input type="hidden" name="BOM_NO[]" class="BOM" id="BOM_NO'.$rid.'" value="'. odbc_result($rss,'bom_no'). '"/><input type="text" class="form-control outsole_article" id="outsole_article'.$rid.'" name="outsole_article[]"  value="'.odbc_result($rss,"OUT SOLE (SYN)").'"/></td>';
						$newrow.='<td><input type="text" class="form-control upper_leather_1 material" id="upper_leather_1'.$rid.'" name="upper_leather_1[]"  value="'.odbc_result($rss,"LEATHER-1").'" /></td>';
						$newrow.='<td><input type="text" class="form-control upper_leather_2 material" id="upper_leather_2'.$rid.'" name="upper_leather_2[]" value="'.odbc_result($rss,"LEATHER-2").'"/></td>';
						$newrow.='<td><input type="text" class="form-control lining material" id="lining'.$rid.'" name="lining[]"  value="'.odbc_result($rss,"LINING-1(LEATHER)").'" /></td>';
						$newrow.='<td><input type="text" class="form-control socks material" id="socks'.$rid.'" name="socks[]"   value="'.odbc_result($rss,"SOCKS MATERIAL 1").'"/></td>';
						$newrow.='<td><input type="text" class="form-control socks_design" id="socks_design'.$rid.'" name="socks_design[]" /></td>';
						$newrow.='<td><input type="text" class="form-control size" id="size'.$rid.'" onkeypress="return isNumberKey(event)"  name="size[]" value="'.odbc_result($rss,"size").'" /></td>';
						$newrow.='<td><input type="text" class="form-control qty" id="qty'.$rid.'" onkeypress="return isNumberKey(event)"  name="qty[]"value="'.odbc_result($rss,"pair").'" /></td>';
						$newrow.='<td><input type="text" class="form-control price" id="price'.$rid.'" onkeypress="return isNumberKey(event)"  name="price[]" value="'.round(odbc_result($rss,"m_cost"),2).'" /></td>';
						$newrow.='<td><input type="text" class="form-control remarks" id="remarks'.$rid.'" name="remarks[]" /></td>';
						$newrow.='<td><a id="'.$rid.'" class="btn-link"><img src="images/b_drop.png"></a></td>';
						$newrow.='</tr>';
		 
				echo $newrow;
			}

		exit;
	}

?>