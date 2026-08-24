
<?php

if(isset($_GET['BOM_ID'])){

include('admin/connection.php');

$bom_no=$_GET['BOM_ID'];
		
		$sql="select top 1 a.* from
			dbo.tbl_BOM a
			WHERE a.BOM_NO=$bom_no";
		
		$rs=odbc_exec($conn_db,$sql);



		if(!$rs)
			{exit("Error in SQL".$rs);}
				while (odbc_fetch_row($rs))
				{
					$BOM_NO=odbc_result($rs,"BOM_NO");
					$APEX_SALES_PART=odbc_result($rs,"APEX_SALES_PART");
					$LAST=odbc_result($rs,"LAST");
					$REVISION=odbc_result($rs,"REVISION");
					$ALTERNATIVENO=odbc_result($rs,"ALTERNATIVENO");
				}								

	?>

<div class="row-fluid">
		
		<div class="col-sm-8">
			<div class="widget">
				<div class="widget-title">
					<div class="row">
					<div class="col-sm-12">
						<strong>ARTICLE : </strong>
						<?php echo $APEX_SALES_PART; ?>
						<strong>LAST : </strong>
						<?php echo $LAST; ?>
						<strong>RIVISION : </strong>
						<?php echo $REVISION; ?>
						<strong>ALTERNATIVE :</strong>
						<?php echo $ALTERNATIVENO; ?>
											
					</div>
					
				</div>
				</div>
				<div class="padded">
				
				
				<div role="tabpanel">
					<ul class="nav nav-tabs" role="tablist">
						
					<?php
						include('admin/connection.php');
							
							$sql="
								select a.ELEMENT_SECTION ,b.code from
								dbo.tbl_BOM a
								left join
								tbl_element_section b
								on a.ELEMENT_SECTION=b.element_section
								WHERE a.BOM_NO=$bom_no
								group by a.ELEMENT_SECTION,b.code
								order by b.code";
							
							$rs=odbc_exec($conn_db,$sql);
							if(!$rs)
								{exit("Error in SQL".$rs);}
									$section_array=array();
									while (odbc_fetch_row($rs))
									{
										$section=trim(odbc_result($rs,"ELEMENT_SECTION"));
										echo '<li role="presentation" class="active"><a href="#'.mb_strtoupper($section).'" aria-controls="'.mb_strtoupper($section).'" role="tab" data-toggle="tab">'.mb_strtoupper($section).'</a></li>';
										//echo '<li><a href="#'.mb_strtoupper($section).'">'.mb_strtoupper($section).'</a></li>';
										$section_array[]=mb_strtoupper($section);
									}
						?>
						
						
					</ul>
					
						
					
					<!-- for dynamic tab sheet-->
					
					 <div class="tab-content">
					 
									
					<?php
					
						foreach($section_array as $key=>$sec){
							
							echo '<div role="tabpanel" class="tab-pane fade" id="'.$sec.'">
									<table class="table  table-condensed">
									';
							
						//		$sql="SELECT * FROM tbl_BOM WHERE BOM_NO=$bom_no AND ELEMENT_SECTION='$sec' order by ELEMENT_CODE";
								$sql=" SELECT AA.SL, AA.CODE, AA.SECTION, AA.ELEMENT, AA.ELEMENT_TYPE, AA.MATERIAL,  AA.MATERIALDESC, AA.QUANTITY, AA.UOM
									   FROM 
											(SELECT b.SL, b.CODE, b.SECTION , b.ELEMENT, b.ELEMENT_TYPE, a.MATERIAL , a.MATERIALDESC, a.QUANTITY, a.UOM 
												FROM tbl_element  b   
												LEFT OUTER JOIN tbl_BOM a 
												ON b.code=a.ELEMENT_CODE AND a.ELEMENT_SECTION=b.section AND a.BOM_NO='$bom_no'
											) AA 
									  WHERE AA.section ='$sec' ORDER BY AA.CODE";
								
								$rs=odbc_exec($conn_db,$sql);
								if(!$rs)
									{exit("Error in SQL".$rs);}
										$section_array=array();
										$total=odbc_num_rows($rs);
										echo '<thead>
													<tr>
														<th style=" text-align:center">
															<label>Total:'.$total.'</label>
														</th>
														<th  style="text-align:right">
															<label>Element</label>
														</th>
														<th class="col-xs-4 col-sm-4">
															<label>Material</label>
														</th>
														<th class="col-xs-2 col-sm-2">
															<label>Quantity</label>
														</th>
														<th class="col-xs-2 col-sm-2">
															<label>UM</label>
														</th>
													</tr>
													
											</thead>
											<tbody>
											';
										
										while (odbc_fetch_row($rs))
										{
											$sl=odbc_result($rs,"element_id");
											$code=odbc_result($rs,"element_code");
											$element=odbc_result($rs,"element");
											$material=odbc_result($rs,"material");
											$um=odbc_result($rs,"uom");
											$quantity=odbc_result($rs,"QUANTITY");
											
											echo '
													<tr>
														
														<td >
															<label>'.$code.'</label>
															
														</td>
														<td style="text-align:right">
															<label>'.$element.'</label>
														</td>
														<td >
														
															 '.$material.'
															  
														</td>
															
														<td>
															'.round($quantity,2).'
														</td>
														<td>
															'.$um.'
														</td>
													</tr>'
												;
										}
								
							
							echo '</tbody>
							</table>
							</div>
							
							
							';
						}
					
					?>
					<!-- for dynamic tab sheet-->
	
			</div>
		</div>
	</div>
	<div class="col-sm-4">
			<div class="widget">
				<div class="widget-title">
				 Image
				</div>
				<div class="padded">
				<?php
				$sql=" SELECT [bom_no]
					   ,[field_name]
					   ,[file_name]
					   ,[file_path]
					   ,[entry_date]
					   ,[user_id] FROM [tbl_bom_img_path] WHERE BOM_NO=$bom_no order by sl";
								
				$rs=odbc_exec($conn_db,$sql);
				if(!$rs)
					{exit("Error in SQL".$rs);}
				
				while(odbc_fetch_row($rs)){
					$field_name=trim(odbc_result($rs,'field_name'));
					$file_name=trim(odbc_result($rs,'file_name'));
					$file_path=trim(odbc_result($rs,'file_path'));
					if($file_path==''){
						$file_path='#';
					}
				?>
				<h3><?php echo $field_name; ?> :</h3>
				<img id="<?php echo $field_name; ?>_img" src="<?php echo $file_path; ?>" alt=""  class="img-thumbnail img-responsive "   />
				<?php
				
				}
				
				?>

				</div>
			</div>
	</div>
</div>

<?php

}
/* BOM for MRP FORM END */

