<?php
	if(isset($_GET['token']) && $_GET['token']=='cost_sheet_list'){
		
	include('../admin/connection.php');

		$season=$_GET["season"];
		$season_year=$_GET["season_year"];
		$apex_sales_part=$_GET["apex_sales_part"];
	
	$columns='';
	//$query=" select  element from [tbl_part_material] where (element like '%upp%' OR element like '%lini%' OR element like '%sock%' OR element like '%lea%') GROUP BY element order by element;";
$query = "SELECT distinct element from [tbl_cost_spec_dtls] b where season='$season' and season_year=$season_year and apex_sales_part='$apex_sales_part' and ELEMENT IN('LEATHER-1',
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


  $sql="SELECT pvt.cost_spec_no, c.costing_stage stage, c.season + convert(nvarchar(10),c.season_year) season, c.purpose_of_costing purpose, pvt.apex_sales_part,pvt.last,$columns
	  from (
		SELECT d.[cost_spec_no]
      , d.[apex_sales_part]
      ,d.[last]
      ,d.[element]
      ,d.[material]
      FROM tbl_cost_spec_dtls d 
      where season='$season' and season_year=$season_year and apex_sales_part='$apex_sales_part'
	) as X
	PIVOT (
	max(MATERIAL)
    for ELEMENT in ($columns)
	) as PVT 
	inner join tbl_cost_spec c on PVT.cost_spec_no=c.cost_spec_no
	GROUP BY pvt.cost_spec_no, pvt.apex_sales_part,pvt.last,c.costing_stage,c.season, c.season_year, c.purpose_of_costing ,$columns
	order by pvt.cost_spec_no desc";
	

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
			echo '<td><input type="radio" class="rdo_cost_spec_no" id="'.$rid.'" name="rdo_cost_spec_no" value="'. odbc_result($rss,'cost_spec_no'). '"/>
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









if(isset($_GET['token']) && $_GET['token']=='cost_sheet_details' && isset($_GET["cost_sheet_no"])){

	include('../admin/connection.php');
	$cost_spec_no=$_GET["cost_sheet_no"];
		
	$m=odbc_exec($conn_db, "SELECT * FROM tbl_cost_spec WHERE  cost_spec_no=$cost_spec_no");


	$apex_sales_part=odbc_result($m,"apex_sales_part");
	$last=odbc_result($m,"last");
	$season=odbc_result($m,"season");
	$season_year=odbc_result($m,"season_year");
	$TotalCost=round(odbc_result($m,"total_cost"),2);

	$dm_cost_usd=round(odbc_result($m,"dm_cost_usd"),2);
	$dm_cost_eur=round(odbc_result($m,"dm_cost_eur"),2);
	$dm_cost_per=round(odbc_result($m,"dm_cost_per"),2)."%";
	$reject_percent=odbc_result($m,"reject_percent");
	$reject_usd=round(odbc_result($m,"reject_usd"),2);
	$reject_eur=round(odbc_result($m,"reject_eur"),2);
	$reject_per=round(odbc_result($m,"reject_per"),2)."%";
	$development_cost_usd=round(odbc_result($m,"development_cost_usd"),2);
	$development_cost_eur=round(odbc_result($m,"development_cost_eur"),2);
	$development_cost_per=round(odbc_result($m,"development_cost_per"),2)."%";
	$overhead_usd=round(odbc_result($m,"overhead_usd"),2);
	$overhead_eur=round(odbc_result($m,"overhead_eur"),2);
	$overhead_per=round(odbc_result($m,"overhead_per"),2)."%";
	$total_prod_cost_usd=round(odbc_result($m,"total_prod_cost_usd"),2);
	$total_prod_cost_eur=round(odbc_result($m,"total_prod_cost_eur"),2);
	$total_prod_cost_per=round(odbc_result($m,"total_prod_cost_per"),2)."%";
	$margin_percent=odbc_result($m,"margin_percent");
	$margin_usd=round(odbc_result($m,"margin_usd"),2);
	$margin_eur=round(odbc_result($m,"margin_eur"),2);
	$margin_per=round(odbc_result($m,"margin_per"),2)."%";
	$net_price_usd=round(odbc_result($m,"net_price_usd"),2);
	$net_price_eur=round(odbc_result($m,"net_price_eur"),2);
	$net_price_per=round(odbc_result($m,"net_price_per"),2)."%";
	$royality_percent=odbc_result($m,"royality_percent");
	$royality_usd=round(odbc_result($m,"royality_usd"),2);
	$royality_eur=round(odbc_result($m,"royality_eur"),2);
	$royality_per=round(odbc_result($m,"royality_per"),2)."%";
	$ncd_percent=odbc_result($m,"ncd_percent");
	$ncd_usd=round(odbc_result($m,"ncd_usd"),2);
	$ncd_eur=round(odbc_result($m,"ncd_eur"),2);
	$ncd_per=round(odbc_result($m,"ncd_per"),2)."%";
	$lc_int_percent=odbc_result($m,"lc_int_percent");
	$lc_int_usd=round(odbc_result($m,"lc_int_usd"),2);
	$lc_int_eur=round(odbc_result($m,"lc_int_eur"),2);
	$lc_int_per=round(odbc_result($m,"lc_int_per"),2)."%";

	$ild_cost_percent=odbc_result($m,"ild_cost_percent");
	$ild_cost_usd=round(odbc_result($m,"ild_cost_usd"),2);
	$ild_cost_eur=round(odbc_result($m,"ild_cost_eur"),2);
	$ild_cost_per=round(odbc_result($m,"ild_cost_per"),2)."%";


	$price_usd=round(odbc_result($m,"price_usd"),2);
	$price_eur=round(odbc_result($m,"price_eur"),2);
	$price_per=round(odbc_result($m,"price_per"),2)."%";


	$forwarding_usd=round(odbc_result($m,"forwarding_usd"),2);
	$forwarding_eur=round(odbc_result($m,"forwarding_eur"),2);
	
	$price_with_forwarding_usd=round(odbc_result($m,"price_with_forwarding_usd"),2);
	$price_with_forwarding_eur=round(odbc_result($m,"price_with_forwarding_eur"),2);

	$user_id=odbc_result($m, "user_id");

	

      $sql="SELECT distinct x.*, pg.seq FROM (
      SELECT  c.[cost_spec_no]
      ,c.[apex_sales_part]
      ,c.[last]
      ,c.[element_section]
      ,c.[element]
      ,c.[material]
      ,c.[materialdesc]
      ,c.[quantity]
      ,c.[uom]
      ,c.[supplier]
      ,c.[unit_price]
      ,c.[shipment_mode]
      ,c.[landed_cost]
      ,c.[cost]
      ,c.[season]
      ,c.[season_year]
      ,c.[entry_date]
      ,c.[user_id]
      ,isnull(cast(g.element_code as int),4000) element_code
      , case when pfc.material_component is null then  g.cost_comp_group else pfc.material_component end cost_comp_group
  FROM  [tbl_cost_spec_dtls] c
  left outer join view_cost_component_group g on c.element=g.element and c.element_section=g.element_section 
  left outer join tbl_cost_prod_family_comm_material pfc on c.element='common' 
   and c.material=pfc.material and c.element_section=pfc.element_section and pfc.season=c.season and c.season_year=pfc.season_year
   and c.apex_sales_part like (pfc.prod_family_code+'%') 
   
    WHERE c.cost_spec_no=$cost_spec_no
    ) x 
    left outer join tbl_cost_component_group pg on x.cost_comp_group=pg.cost_comp_group
  ORDER BY  
  pg.seq,x.element_code asc";

  


		$rs=odbc_exec($conn_db,$sql);

		 $image_path = $_SERVER['DOCUMENT_ROOT'] . '/oms/article_image/'.$apex_sales_part.'.jpg';

		echo '<div class="row">
				<div class="col-md-8">

				 <table style="font-size:15px; width:100%"><tr>
				<th>SEASON</th>
				<td>'.$season.$season_year.'</td>
				</tr>
				<tr>
				<th>ARTICLE </th>
				<td>'.$apex_sales_part."(".$last.")".'</td>
				
			  </tr>
			  </table>
			  ';

			  echo '<table class="table table-bordered">
			  		<tr>
			  			<td>DM COST</td>
			  			<td></td>
			  			<td>'.$dm_cost_usd.'</td>
			  			<td>'.$dm_cost_eur.'</td>
			  			<td>'.$dm_cost_per.'</td>
			  		</tr>
			  		<tr>
			  			<td>REJECTION</td>
			  			<td>'.$reject_percent.'</td>
			  			<td>'.$reject_usd.'</td>
			  			<td>'.$reject_eur.'</td>
			  			<td>'.$reject_per.'</td>
			  		</tr>
			  		<tr>
			  			<td>TOOLING COST</td>
			  			<td></td>
			  			<td>'.$development_cost_usd.'</td>
			  			<td>'.$development_cost_eur.'</td>
			  			<td>'.$development_cost_per.'</td>
			  		</tr>
			  		<tr>
			  			<td>TOTAL OVERHEAD COST</td>
			  			<td></td>
			  			<td>'.$overhead_usd.'</td>
			  			<td>'.$overhead_eur.'</td>
			  			<td>'.$overhead_per.'</td>
			  		</tr>
			  		
			  		<tr>
			  			<td>TOTAL EX FAC. PRICE</td>
			  			<td></td>
			  			<td>'.$total_prod_cost_usd.'</td>
			  			<td>'.$total_prod_cost_eur.'</td>
			  			<td>'.$total_prod_cost_per.'</td>
			  		</tr>
			  		<tr>
			  			<td>PROFIT</td>
			  			<td>'.$margin_percent.'</td>
			  			<td>'.$margin_usd.'</td>
			  			<td>'.$margin_eur.'</td>
			  			<td>'.$margin_per.'</td>
			  		</tr>
			  		
			  		<tr>
			  			<td>NET PRICE FOB</td>
			  			<td></td>
			  			<td>'.$net_price_usd.'</td>
			  			<td>'.$net_price_eur.'</td>
			  			<td>'.$net_price_per.'</td>
			  		</tr>
			  		<tr>
			  			<td>COMMISSION</td>
			  			<td>'.$royality_percent.'</td>
			  			<td>'.$royality_usd.'</td>
			  			<td>'.$royality_eur.'</td>
			  			<td>'.$royality_per.'</td>
			  		</tr>
			  		<tr>
			  			<td>NCD</td>
			  			<td>'.$ncd_percent.'</td>
			  			<td>'.$ncd_usd.'</td>
			  			<td>'.$ncd_eur.'</td>
			  			<td>'.$ncd_per.'</td>
			  		</tr>
			  		<tr>
			  			<td>LC INT.</td>
			  			<td>'.$lc_int_percent.'</td>
			  			<td>'.$lc_int_usd.'</td>
			  			<td>'.$lc_int_eur.'</td>
			  			<td>'.$lc_int_per.'</td>
			  		</tr>
			  		<tr>
			  			<td>ILD COST</td>
			  			<td>'.$ild_cost_percent.'</td>
			  			<td>'.$ild_cost_usd.'</td>
			  			<td>'.$ild_cost_eur.'</td>
			  			<td>'.$ild_cost_per.'</td>
			  		</tr>
			  		<tr>
			  			<td>PRICE FOB WITHOUT FORWARDING</td>
			  			<td></td>
			  			<td>'.$price_usd.'</td>
			  			<td>'.$price_eur.'</td>
			  			<td>'.$price_per.'</td>
			  		</tr>
			  		<tr>
			  			<td>FORWARDING COST</td>
			  			<td></td>
			  			<td>'.$forwarding_usd.'</td>
			  			<td>'.$forwarding_eur.'</td>
			  			<td></td>
			  		</tr>
			  		<tr>
			  			<td>PRICE WITH FORWARDING COST</td>
			  			<td></td>
			  			<td>'.$price_with_forwarding_usd.'</td>
			  			<td>'.$price_with_forwarding_eur.'</td>
			  			<td></td>
			  		</tr>
			  		
			  </table>
			  </div>
			  <div class="col-md-4">
			 

			  <img src="'.$image_path.'">

			  </div>';



		echo '<table class="table table-bordered table-condensed">
				<tr>
					<th>PART</th>
					<th>ELEMENT</th>
					<th>COMPONENT</th>
					<th>CONS</th>
					<th>UNIT</th>
					<th>SUPPLIER</th>
					<th>UNIT PRICE</th>
					<th>LANDING COST PER UNIT</th>
					<th>COST</th>
					
				</tr>
			
		';

			

		$cell_no=0;


			$section_list="";
			$section="";
			$section_cost=0;


			$user_id="";
			$entry_date="";

		   while(odbc_fetch_row($rs))
		   {
		   	$user_id=odbc_result($rs, "user_id");
		   	$entry_date=odbc_result($rs, "entry_date");

		   	if($section=="" || odbc_result($rs, "cost_comp_group")<>$section ){
		   		if($section<>"" && odbc_result($rs, "cost_comp_group")<>$section ){

		   			echo '<tr>
		   				<th colspan=8 style="text-align:right">'.$section.' Total :</th>
		   				<th>'.$section_cost.'</th>
		   			</tr>';

		   			
					$cell_no++;
		   			$section_cost=0;
		   			$section=odbc_result($rs, "cost_comp_group");
		   		}

		   		if(odbc_result($rs,"element")!="COMMON"){
					$section=odbc_result($rs, "cost_comp_group");
					
					echo '<tr>
		   				<th colspan=9 class="text-right">'.$section.'</th>
		   			</tr>';

					$cell_no++;
				}

			}
				
				if(odbc_result($rs,"element")!="COMMON"){

					echo '<tr>
						<td></td>
		   				<td>'.odbc_result($rs,"element").'</td>
		   				<td>'.odbc_result($rs,"materialdesc").'</td>
		   				<td>'.round(odbc_result($rs,"quantity"),4).'</td>
		   				<td>'.odbc_result($rs,"uom").'</td>
		   				<td>'.odbc_result($rs,"supplier").'</td>
		   				<td>'.round(odbc_result($rs,"unit_price"),4).'</td>
		   				<td>'.round(odbc_result($rs,"landed_cost"),4).'</td>
		   				<td>'.round(odbc_result($rs,"cost"),2).'</td>
		   				
		   			</tr>';

		        	$cell_no++;
		    	}

		        $section_cost=$section_cost+round(odbc_result($rs,"cost"),2);
		        
			 
			 }

			 $section=odbc_result($rs, "cost_comp_group");
				echo '<tr>
		   				<th colspan=8 style="text-align:right">Total :</th>
		   				<th>'.$section_cost.'</th>
		   			</tr>';


				$cell_no++;

			echo '</table>';


		exit;
	}





?>