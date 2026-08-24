<?php
	if(isset($_POST['token']) && $_POST['token']=='structure_search_form_submit'){
		
include('../admin/connection.php');
	
	//print_r($_POST);
	
	//$ALTERNATIVE_NO=$_POST['str_alternate'];
	
		$condition='';
			
		$PART_NO=$_POST['apex_sales_part'];
		$ENG_CHG_LEVEL=$_POST['str_revision'];
		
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
		
	$columns='';
	
	$query="select distinct pm.SUB_CATEGORY 
			from tbl_product_structure_ifs ips full join [tbl_part_material] pm on SUBSTRING(ips.material,1,2)=pm.starting_code
			where ips.APEX_SALES_PART='MH-093H11' and pm.SUB_CATEGORY is not null and pm.SUB_CATEGORY !=''
			ORDER BY pm.SUB_CATEGORY desc ";
	
//	$query=" select  element from [tbl_element] where element like '%upp%' OR element like '%lini%' OR element like '%sock%' OR element like '%lea%' order by element,  code ;";
	$rs=odbc_exec($conn_db,$query);
		while(odbc_fetch_row($rs)){
			$val=odbc_result($rs,'SUB_CATEGORY');
			$columns.= "[".$val."],";
		}

 $columns=rtrim($columns,",");

 $sql="select APEX_SALES_PART,ALTERNATIVE_NO, $columns  
	  from (
		SELECT distinct ips.APEX_SALES_PART, ips.ALTERNATIVENO as ALTERNATIVE_NO, pm.SUB_CATEGORY, ips.MATERIALDESC
			FROM tbl_product_structure_ifs ips full join [tbl_part_material] pm on SUBSTRING(ips.material,1,2)=pm.starting_code
			WHERE ips.APEX_SALES_PART='$PART_NO' AND ips.RIVISION='$ENG_CHG_LEVEL'
			 
	) as X
	PIVOT (
	max(MATERIALDESC)
    for SUB_CATEGORY in ($columns)
	) as PVT GROUP BY APEX_SALES_PART,ALTERNATIVE_NO, $columns;
	";
	
	
	$rss=odbc_exec($conn_db,$sql);
	$rs2=odbc_exec($conn_db,$sql);
	$count=odbc_num_rows($rs2);
	if($count<1){
		echo '<div class="alert alert-warning">Sorry, does not match any data...</div>';
		exit;
	}
	
		$fields= odbc_num_fields($rss);
		echo '<table class="table table-hover table-bordered table-heading table-datatable" id="datatable-1" >
				<thead>
					<tr width="100%">';
					echo '<th>Select</th>';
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
			echo '<td><input type="radio" class="rdo_alternate" id="'.$rid.'" name="rdo_alternate" value="'. odbc_result($rss,'ALTERNATIVE_NO'). '"/>
					  <input type="hidden" name="APEX_SALES_PART" id="APEX_SALES_PART'.$rid.'" value="'. odbc_result($rss,'APEX_SALES_PART'). '"/>
				</td>';
			for($x=1;$x<=$fields;$x++){
				
				echo '<td>'. odbc_result($rss,$x). '</td>';
			}
			echo '</tr>';
		}
		echo '</tbody></table>';
		?>
		<script>
		$(function(){
			$('#datatable-1').dataTable();
		});
		  
		</script>
		<?php
		exit;
	}

?>