<?php

if(isset($_GET['BOM_ID']) && strlen($_GET['BOM_ID'])>0){

$bom_no=$_GET['BOM_ID'];

include('../admin/connection.php');
	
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
                                        $bom_group=odbc_resutl($rs,"bom_group");
				}								

	?>

<div class="row-fluid">
		
		<div class="col-sm-8">
			<div class="widget">
				<div class="widget-title">
					<div class="row">
					<div class="col-sm-10">
						<strong>ARTICLE : </strong>
						<?php echo $APEX_SALES_PART; ?>
						<strong>LAST : </strong>
						<?php echo $LAST; ?>
						<strong>RIVISION : </strong>
						<?php echo $REVISION; ?>
						<strong>ALTERNATIVE :</strong>
						<?php echo $ALTERNATIVENO; ?>
                                                <strong>GROUP :</strong>
                                                <?php echo $bom_group;?>
											
					</div>
					<div class="col-sm-2">
					<form method="POST" action="mmain.php" target="_blank">
						<input type="hidden" name="sql" value="print_bom">
						<input type="hidden" name="BOM_NO" value="<?php echo $bom_no; ?>">
					<button type="submit" class="pull-right" > Printable</button>
					</form>
					</div>
				</div>
				</div>
				<div class="padded">
				<span id="load"></span>
				<div id="tabs" >
					<ul class="nav nav-tabs">
						
					<?php
						
						$sql="
							select a.ELEMENT_SECTION ,b.code from
								dbo.tbl_BOM a
								left join
								tbl_element_section b
								on a.ELEMENT_SECTION=b.element_section
								WHERE a.BOM_NO=$bom_no
								AND len(a.material)>0
								group by a.ELEMENT_SECTION,b.code
								order by b.code";
							
							$rs=odbc_exec($conn_db,$sql);
							$i=0;
							if(!$rs)
								{exit("Error in SQL".$rs);}
									$section_array=array();
									while (odbc_fetch_row($rs))
									{
										$i++;
										$section=trim(odbc_result($rs,"ELEMENT_SECTION"));
										
										echo '<li '.($i==1?'class="active"':"").'><a data-toggle="tab" href="#'.mb_strtoupper($section).'">'.mb_strtoupper($section).'</a></li>';
										$section_array[]=mb_strtoupper($section);
									}
						?>
						
						
					</ul>
					<div class="tab-content">

					<!-- for dynamic tab sheet-->
					<?php
					$i=0;
						foreach($section_array as $key=>$sec){
							$i++;
							echo '<div class="tab-pane fade  '.($i==1?'in active"':"").'" id="'.$sec.'">
									<div class="row-fluid">
									<div class="col-xs-12 col-sm-12">
									';
							
								$sql="SELECT * FROM tbl_BOM WHERE BOM_NO=$bom_no AND ELEMENT_SECTION='$sec' AND len(material)>0 order by ELEMENT_CODE";
								
								$rs=odbc_exec($conn_db,$sql);
								if(!$rs)
									{exit("Error in SQL".$rs);}
										$section_array=array();
										$total=odbc_num_rows($rs);
										echo '
                                                                                        <div class="row ">
                                                                                                <div class="col-xs-1 col-sm-1 " style=" text-align:center">
                                                                                                        <label>Total:'.$total.'</label>
                                                                                                </div>
                                                                                                <div class="col-xs-3 col-sm-3 " style="text-align:right">
                                                                                                        <label>Element</label>
                                                                                                </div>
                                                                                                <div class="col-xs-4 col-sm-4">
                                                                                                        <label>Material</label>
                                                                                                </div>
                                                                                                <div class="col-xs-2 col-sm-2">
                                                                                                        <label>Quantity</label>
                                                                                                </div>
                                                                                                <div class="col-xs-2 col-sm-2">
                                                                                                        <label>UM</label>
                                                                                                </div>
                                                                                        </div>

                                                                                        <div class="row section">		
													';
										
										while (odbc_fetch_row($rs))
										{
											$sl=odbc_result($rs,"element_id");
											$code=odbc_result($rs,"element_code");
											$element=odbc_result($rs,"element");
											$material=odbc_result($rs,"material");
											$materialdesc=odbc_result($rs,"materialdesc");
											$um=odbc_result($rs,"uom");
											$quantity=odbc_result($rs,"QUANTITY");
											
											echo '
													<div class="row my-border" >
														
														<div class="col-xs-1 col-sm-1 label " style="text-align:right; background-color:#3E3e3e;">
															<input type="hidden" name="element_sl[]" value="'.$sl.'" />
															<label>'.$code.'</label>
															<input type="hidden" name="code'.$sl.'" value="'.$code.'" />
															<input type="hidden" name="section'.$sl.'" value="'.$sec.'" />
															<input type="hidden" name="element'.$sl.'" value="'.$element.'" />
														</div>
														<div class="col-xs-3 col-sm-3 label " style="text-align:right">
															<label>'.$element.'</label>
														</div>
														<div class="col-xs-4 col-sm-4">
														<div class="input-group">
															 '.$material.'
															  
														</div>
														<div class="col-xs-4 col-sm-4">
														<div class="input-group">
															 '.$materialdesc.'
															  
														</div>
															
														</div>
														<div class="col-xs-2 col-sm-2 " style="text-align:right">
															'.round($quantity,2).'
														</div>
														<div class="col-xs-2 col-sm-2"  style="text-align:left">
															'.$um.'
														</div>
													</div>'
												;
										}
								
							echo '</div>
							</div>
							</div>
							</div>
							';
						}
					
					?>
					<!-- for dynamic tab sheet-->
					</div>
				</div>
				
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
exit;
}

/* BOM for MRP FORM END */


?>