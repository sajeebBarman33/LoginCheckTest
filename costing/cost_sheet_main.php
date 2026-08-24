<?php

if(isset($_GET["token"]) && $_GET["token"]=="get_customer_name_list"){

		if (file_exists("admin/connection.php")){
		include "admin/connection.php";
		}else{
			include "../admin/connection.php";
		}

		$q="SELECT * FROM tbl_customer";
		$r=odbc_exec($conn_db, $q);

		$cust=[];
		while (odbc_fetch_row($r)) {
			$cust[]=odbc_result($r,"cust_name");
		}

	echo  json_encode($cust);

	exit;
}

if(isset($_GET["token"]) && $_GET["token"]=="costing_spec_status_update"){

		if (file_exists("admin/connection.php")){
		include "admin/connection.php";
		}else{
			include "../admin/connection.php";
		}

	$id=$_GET["id"];
	$costing_stage=$_GET["costing_stage"];

	
	$q="UPDATE tbl_cost_spec SET costing_stage='$costing_stage' where cost_spec_no=$id";
	odbc_exec($conn_db, $q);


	if($costing_stage=="Released"){
		//Remove existing check point
		odbc_exec($conn_db, "DELETE FROM tbl_cost_spec_chk WHERE  cost_spec_no=$id");
		odbc_exec($conn_db, "DELETE FROM tbl_cost_spec_dtls_chk WHERE  cost_spec_no=$id");
		//Create existing check point
		odbc_exec($conn_db, "INSERT INTO [tbl_cost_spec_chk] SELECT * FROM tbl_cost_spec WHERE  cost_spec_no=$id");
		odbc_exec($conn_db, "INSERT INTO [tbl_cost_spec_dtls_chk] SELECT * FROM tbl_cost_spec_dtls WHERE  cost_spec_no=$id");

	}

	$result=0;

	if(!odbc_error()){
		$result=1;
	}

	echo $result;

	exit;
}


function search_spec_for_article_cost(){


	include "admin/connection.php";
	$user_id = $_SESSION['SESS_MEMBER_ID'];
	
	$pro_qry = "SELECT [id],[prod_family_code],[prod_family_desc] FROM [tbl_cost_prod_family_basic]";
  $r = odbc_exec($conn_db,$pro_qry);

	?>
	<div class="sidebar">
		<ul>
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li><a href="home.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>
			<li><div style="color:#ACACAC; text-align:center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<div style="padding:1px;"><h4>Choose BOM for Costing</h4></div>
			</div>
			<div class="container-fluid">
				<div class="row-fluid">
					<div class="col-md-3">
					<form method="post" action="home_costing.php">
						<input type="hidden" name="sql" value="search_spec_for_article_cost_submit">
						<div class="panel panel-default">
							<div class="panel-heading">
							Choose BOM for Costing
							</div>
							<div class="panel-body">
								<label>Season</label>
								<select class="input-mini" required="required" name="season">
									<option></option>
									<option>SS</option>
									<option>AW</option>
								</select>
								<select class="input-mini" required="required" name="season_year">
									<option></option>
									<?php
									for($y=date("y")+1;$y>15;$y--){
										echo '<option>'.$y.'</option>';
									}
									?>
								</select>

								<label>Group</label>
								<select class="form-control" name="group" required="required">
									<option>GROUP 3</option>
									<option>GROUP 1 & 2</option>
								</select>

								<label>Apex Sales Part</label>
								<input type="text" class="form-control" name="apex_sales_part" >
								
								<label>Last</label>
								<input type="text" class="form-control" name="last" >

							</div>
							<div class="panel-footer">
								<button type="submit" class="btn"><i class="fa fa-search"></i> Search</button>
							</div>
						</div>
					</form>
				</div>
			
			

	<?php
}

function search_spec_for_article_cost_submit(){
	include "admin/connection.php";
	search_spec_for_article_cost();

	$season=$_POST["season"];
	$season_year=$_POST["season_year"];
	$group=$_POST["group"];

		$condition="";

	$last=$_POST['last'];
	if($last!="")
		$condition.=" AND m.last='$last'";

	$article=$_POST['apex_sales_part'];
	if($article!="")
		$condition.=" AND m.apex_sales_part='$article'";


	if($group=="GROUP 3"){

	$query="SELECT * from (
			 select m.bom_no, m.apex_sales_part,m.last, b.element, b.material, s.sample_order_no
			 from tbl_sample_info s 
			 left outer join tbl_bom_master m on s.bom_no=m.bom_no
			 inner join tbl_bom b on b.bom_no=m.bom_no
			  WHERE isnull(m.pno,'')='' AND isnull(m.status_of_bom,'Complete')='Complete' $condition
			  AND s.season='$season' AND s.season_year=$season_year
			 ) t
			 pivot
			 (max(material)
			 for element in(
			 [LEATHER-1],
			 [LEATHER-2],
			 [LEATHER-3],
			 [LEATHER-4],
			 [LINING-1],
			 [LINING-2]
			 )
		 ) as pvt_tbl";

	$r=odbc_exec($conn_db, $query);

	?>

		<div class="col-md-9">
			<div class="panel panel-default">
				<div class="panel-heading">
				Choose BOM for Costing
								<select class="input-mini" required="required" id="costing_season" name="season">
									<option></option>
									<option value="SS">SS</option>
									<option value="AW">AW</option>
								</select>
								<select class="input-mini" required="required" id="costing_season_year" name="season_year">
									<option></option>
									<?php
									for($y=date("y")+1;$y>15;$y--){
										echo '<option value="'.$y.'">'.$y.'</option>';
									}
									?>
								</select>

								

				</div>
				<div class="panel-body">
					<table class="table table-borderd table-condensed">
						<thead>
							<tr>
								<th></th>
								<th>BOM NO</th>
								<th>SAMPLE ORDER NO</th>
								<th>APEX SALES PART</th>
								<th>LAST</th>
								<th>LEATHER-1</th>
								<th>LEATHER-2</th>
								<th>LEATHER-3</th>
								<th>LEATHER-4</th>
								<th>LINING-1</th>
								<th>LINING-2</th>
							</tr>
						</thead>
						<tbody>
							<?php
								while (odbc_fetch_row($r)) {
									echo '<tr>
										<td></td>
										<td><button type="button" class="btn btn_create" id="'.odbc_result($r,"bom_no").'"  href="home_costing.php?m=cost_sheet_create&bom_no='.odbc_result($r,"bom_no").'&article='.odbc_result($r,"apex_sales_part").'&season='.$season.'&season_year='.$season_year.'
											">'.odbc_result($r,"bom_no").'
											</button>
										</td>
										<td>'.odbc_result($r,"sample_order_no").'</td>
										<td class="apex_sales_part">'.odbc_result($r,"apex_sales_part").'</td>
										<td>'.odbc_result($r,"last").'</td>
										<td>'.odbc_result($r,"LEATHER-1").'</td>
										<td>'.odbc_result($r,"LEATHER-2").'</td>
										<td>'.odbc_result($r,"LEATHER-3").'</td>
										<td>'.odbc_result($r,"LEATHER-4").'</td>
										<td>'.odbc_result($r,"LINING-1").'</td>
										<td>'.odbc_result($r,"LINING-2").'</td>
										</tr>';
								}
							?>
						</tbody>
					</table>
				</div>
			</div>

		</div>


	<?php
	}else{


	$query="SELECT * from (
			 select m.id, m.apex_sales_part,m.last, m.element, m.material
			 from tbl_cost_group_1_2_material m
			  WHERE  m.season='$season' AND m.season_year=$season_year $condition
			 ) t
			 pivot
			 (max(material)
			 for element in(
			 [LEATHER1],
			 [LEATHER2],
			 [LEATHER3],
			 [LEATHER4],
			 [LINING 1],
			 [LINING 2]
			 )
		 ) as pvt_tbl";

	$r=odbc_exec($conn_db, $query);

	?>

		<div class="col-md-9">
			<div class="panel panel-default">
				<div class="panel-heading">
				Choose BOM for Costing

				<select class="input-mini" required="required" id="costing_season" name="season">
									<option></option>
									<option value="SS">SS</option>
									<option value="AW">AW</option>
								</select>
								<select class="input-mini" required="required" id="costing_season_year" name="season_year">
									<option></option>
									<?php
									for($y=date("y")+1;$y>15;$y--){
										echo '<option value="'.$y.'">'.$y.'</option>';
									}
									?>
								</select>

				</div>
				<div class="panel-body">
					<table class="table table-borderd table-condensed">
						<thead>
							<tr>
								<th></th>
								<th>APEX SALES PART</th>
								<th>LAST</th>
								<th>LEATHER-1</th>
								<th>LEATHER-2</th>
								<th>LEATHER-3</th>
								<th>LEATHER-4</th>
								<th>LINING-1</th>
								<th>LINING-2</th>
							</tr>
						</thead>
						<tbody>
							<?php
								while (odbc_fetch_row($r)) {
									echo '<tr>
										<td></td>
										<td><button type="button" class="btn btn_create_g1_2" id="'.odbc_result($r,"id").'" href="home_costing.php?m=cost_sheet_create_grroup1_2&id='.odbc_result($r,"id").'&article='.odbc_result($r,"apex_sales_part").'&season='.$season.'&season_year='.$season_year.'
											">'.odbc_result($r,"apex_sales_part").'
											</button>
										</td>
										<td>'.odbc_result($r,"last").'</td>
										<td>'.odbc_result($r,"LEATHER1").'</td>
										<td>'.odbc_result($r,"LEATHER2").'</td>
										<td>'.odbc_result($r,"LEATHER3").'</td>
										<td>'.odbc_result($r,"LEATHER4").'</td>
										<td>'.odbc_result($r,"LINING 1").'</td>
										<td>'.odbc_result($r,"LINING 2").'</td>
										</tr>';
								}
							?>
						</tbody>
					</table>
				</div>
			</div>

		</div>



	<?php


	}//end if gruop

	?>


		<script type="text/javascript">
			$("document").ready(function(){

				$("body").on("click",".btn_create",function(){
					var bom_no= $(this).html().trim();
					var apex_sales_part=$(this).closest("tr").find(".apex_sales_part").html();
					var season=$("#costing_season").val();
					var season_year=$("#costing_season_year").val();
					if(season=="" || season_year=="")
					{
						alert("Please select Season...");
						return;
					}

					var url="home_costing.php?m=cost_sheet_create&bom_no="+bom_no+"&article="+apex_sales_part+"&season="+season+"&season_year="+season_year;
					window.location.href = url;

				})

				$("body").on("click",".btn_create_g1_2",function(){
					var apex_sales_part= $(this).html().trim();
					var id= $(this).attr("id").trim();
					var season=$("#costing_season").val();
					var season_year=$("#costing_season_year").val();
					if(season=="" || season_year=="")
					{
						alert("Please select Season...");
						return;
					}

					var url="home_costing.php?m=cost_sheet_create_grroup1_2&id="+id+"&article="+apex_sales_part+"&season="+season+"&season_year="+season_year;
					window.location.href = url;
					
				})

			})
		</script>

	<?php
}


function cost_sheet_create(){
	include "admin/connection.php";

	$apex_sales_part=$_GET["article"];
	$bom_no=$_GET["bom_no"];
	$season=$_GET["season"];
	$season_year=$_GET["season_year"];

	$last=ReturnFieldValue("tbl_article_last","apex_sales_part='$apex_sales_part'","last");

	$art=explode("-", $apex_sales_part);
	$product_family=$art[0];

	$q="SELECT x.* from (SELECT 
	   apex_sales_part
      ,[BOM_NO]
      ,[ELEMENT_ID]
      ,ltrim(rtrim([ELEMENT_SECTION])) [ELEMENT_SECTION]
      ,[ELEMENT_CODE]
      ,[ELEMENT]
      ,[MATERIAL]
      ,[MATERIALDESC]
      ,[UOM]
      , QUANTITY
      ,[RATE] [UNIT_PRICE]
      ,0 [COST_IN_USD]
      ,0 [COST_IN_TK]
  FROM [tbl_BOM]
  where bom_no=$bom_no
  union all
  SELECT  [PROD_FAMILY_CODE] apex_sales_part
	  , 0 [BOM_NO]
	  , 0 [ELEMENT_ID]
      ,ltrim(rtrim([ELEMENT_SECTION])) [ELEMENT_SECTION]
      , 1000 [ELEMENT_CODE]
      , 'COMMON' [ELEMENT]
      ,[MATERIAL]
      ,[MATERIALDESC]
      ,[UOM]
      ,[QUANTITY]
      ,[UNIT_PRICE]
      ,[COST_IN_USD] [COST_IN_USD]
      , [COST_IN_TK]
    
  FROM  [tbl_cost_prod_family_comm_material]
  where [PROD_FAMILY_CODE]='$product_family' AND season='$season' and season_year=$season_year) x
  left outer join tbl_element_section e on x.element_section=e.element_section
 order by e.code,[ELEMENT_SECTION], [ELEMENT_CODE]";

 	$r=odbc_exec($conn_db, $q);

 	//odbc_result_all($r,' class="table table-bordered table-condensed"');

		?>

	
	<form method="post" action="home_costing.php" id="cost_sheet_create">
	<input type="hidden" name="sql" value="cost_sheet_create_submit">
	<input type="hidden" name="user_from_id" value="<?php echo uniqid("abid");?>">


	<div class="sidebar">
		<ul>
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li><a href="home.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>
			<li class="text-center">
				<button type="submit" class="btn btn-link"><i class="fa fa-save fa-2x"></i> </button>
			</li>
			
			<li><div style="color:#ACACAC; text-align:center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<div style="padding:1px;"><h4>Choose BOM for Costing</h4></div>
			</div>
			<div class="container-fluid">

					<div class="col-md-12">
			
						<div class="panel panel-default">
							<div class="panel-heading">
								<strong> Article : </strong><input type="hidden" name="apex_sales_part" id="apex_sales_part" value="<?php echo $apex_sales_part; ?>"> <?php echo $apex_sales_part; ?>
								<strong>Last :</strong> <input type="hidden" name="last" value="<?php echo $last; ?>"> <?php echo $last; ?>

								<strong>SEASON :</strong> 
								<input type="hidden" name="season" id="season" value="<?php echo $season; ?>"> <?php echo $season; ?>
								<input type="hidden" name="season_year" id="season_year" value="<?php echo $season_year; ?>"> <?php echo $season_year; ?>
							
							
								<div class="pull-right">Purpose of cost sheet 
									<select class="input-small" required="required" name="purpose_of_costing" id="purpose_of_costing">
										<option>Season</option>
										<option>Customer</option>
										<option>Fair</option>
										<option>MD</option>
									</select>

									<div class="autocomplete" style="width:300px;">
									    <input id="purpose_note" type="text" name="purpose_note" placeholder="Note">
									  </div>
									<!-- <input type="text" class="form-control input-large" name="purpose_note" placeholder="note"> -->
									<input type="checkbox" name="material_change" id="material_change"> Material Change
									<input type="checkbox" name="price_change" id="price_change"> Price Change
								</div>
							</div>
							<div class="panel-body">

									<?php

									// BOM info
									$section_list="";
									$section="";
									$secton_color="";
									$body_data="";

									$x=0;

									$colors=["#f8bbd0","#ffcdd2","#d1c4e9","#bbdefb","#b3e5fc"];

									$thead='<thead>
											<tr>
												<th>Element</th>
												<th colspan=2>PART</th>
												<th>UoM</th>
												<th>Consum</th>
												<th>Supplier</th>
												<th>Unit Price</th>
												<th>Shipment</th>
												<th>Ship Cost</th>
												<th>Value</th>
											</tr>
										</thead>';
									

									while (odbc_fetch_row($r)) {
										$active='';
										if($x==0){
											$active='active in';
										}
										
											$x++;
											
										$style='style="color:red;"';
										if(odbc_result($r,"ELEMENT_CODE")==1000)
											$style='style="color:blue;"';

										if($section==""){
											$section=odbc_result($r, "ELEMENT_SECTION");
											

											$section_list.=' <li class="'.$active.'"> <a href="#'.$section.'" data-toggle="tab" >'.$section.'</a></li>';
												
											$body_data.='<div role="tabpanel" class="tab-pane fade '.$active.' " id="'.$section.'"><table class="table table-bordered table-condensed">'.$thead;
											

										}else if(odbc_result($r, "ELEMENT_SECTION")<>$section){
												$section=odbc_result($r, "ELEMENT_SECTION");
												
												
												$section_list.=' <li> <a href="#'.$section.'" data-toggle="tab" >'.$section.'</a></li>';
												
												$body_data.='</table></div><div role="tabpanel" class="tab-pane fade" id="'.$section.'"><table class="table table-bordered table-condensed">'.$thead;
											}

											$body_data.='<tr>
											<th>
											<input type="hidden" name="element_section[]" value="'.$section.'">
											<input type="hidden" class="ELEMENT" name="ELEMENT[]" value="'.odbc_result($r,"ELEMENT").'"><string>'.odbc_result($r,"ELEMENT").'</strong></th>';

											if(odbc_result($r,"ELEMENT")=="COMMON"){
											$body_data.='<td '.$style.'><input type="hidden"  class="material" name="material[]" value="'.odbc_result($r,"material").'"></td>
											<td '.$style.'><input type="hidden" name="materialdesc[]" value="'.odbc_result($r,"materialdesc").'">'.odbc_result($r,"materialdesc").'</td>';
											}else{

												$body_data.='<td '.$style.'><input type="text" id="material_'.$x.'" class="material" name="material[]" value="'.odbc_result($r,"material").'" readonly></td>
											<td '.$style.'><input type="text" class="materialdesc" name="materialdesc[]" id="materialdesc_'.$x.'" value="'.odbc_result($r,"MATERIALDESC").'" readonly></td>';

											}

											$body_data.='<td><input type="hidden" name="uom[]" value="'.odbc_result($r,"uom").'">'.odbc_result($r,"uom").'</td>
											<td><input type="text" class="input-mini QUANTITY"  name="QUANTITY[]" readonly value="'.round(odbc_result($r,"QUANTITY"),5).'"></td>';
											if(odbc_result($r,"ELEMENT")=="COMMON"){
												$body_data.='<td><input type="text" class="form-control" name="supplier[]" id="supplier'.$x.'" value="" readonly="readonly"></td>';
											}else{
												$body_data.='<td><input type="text" class="form-control supplier" name="supplier[]" id="supplier'.$x.'" value="" ></td>';
											}

											if(odbc_result($r,"ELEMENT")=="COMMON"){
													$body_data.='<td><input type="text" class="input-mini unit_price" name="unit_price[]" id="unit_price'.$x.'" readonly value="'.round(odbc_result($r,"UNIT_PRICE"),5).'"></td>';

											}else{
											
										
											$body_data.='<td><input type="text" class="input-mini unit_price" name="unit_price[]" id="unit_price'.$x.'" value="'.round(odbc_result($r,"UNIT_PRICE"),5).'" readonly></td>';
										}

											if(odbc_result($r,"ELEMENT")=="COMMON"){
												$body_data.='<td><input type="text" class="form-control" name="shipment_mode[]" id="shipment_mode'.$x.'" value="0" readonly="readonly"></td>
												<td><input type="text" class="input-mini landed_cost" name="landed_cost[]"  id="landed_cost'.$x.'"  readonly value="0"></td>';
											}else{
												$body_data.='<td><input type="text" class="form-control shipment_mode" name="shipment_mode[]" id="shipment_mode'.$x.'" readonly value=""></td>
												<td><input type="text" class="input-mini landed_cost" name="landed_cost[]"  id="landed_cost'.$x.'" value="0"></td>';
											}

											$body_data.='
											<td><input type="text" class="input-mini value" name="value[]" value="'.odbc_result($r,"COST_IN_USD").'" readonly></td>

											</tr>';

											//'.preg_replace("/[^0-9.]/", "",odbc_result($r,"COST_IN_USD")).'

									} // while end

									$body_data.='</table></div>';

						
									?>

									<div role="tabpanel">
			                            <ul class="nav nav-tabs" role="tablist">
			                            	<?php echo $section_list;?>
			                            	<li> <a href="#tabSummary" data-toggle="tab" >SUMMARY</a></li>
			                        	</ul>
			                        </div>

			                         <div class="tab-content">
	                            		<?php echo $body_data;?>


	                            		<div role="tabpanel" class="tab-pane fade" id="tabSummary">
	                            			<div class="row">
	                            				<div class="col-md-6">
	                            				

	                            			<?php

	                            			$rc=odbc_exec($conn_db, "SELECT * FROM tbl_cost_season_basic WHERE season='$season' AND season_year=$season_year");

												$reject_percent=odbc_result($rc,"reject_percent");
												$royality_percent=odbc_result($rc,"royality_percent");
												$ncd_percent=odbc_result($rc,"ncd_percent");
												$lc_int_percent=odbc_result($rc,"lc_int_percent");
												$development_cost=odbc_result($rc,"development_cost");
												$forwarding_cost=odbc_result($rc,"forwarding_cost");
												$conversion_factor=round(odbc_result($rc,"conversion_factor"),2);
												$overhead_cost=odbc_result($rc,"overhead_cost");
												$margin_percent=odbc_result($rc,"margin_percent");
												$ild_cost_percent=odbc_result($rc,"ild_cost_percent");


	                            			?>
	                            			
	                            			<table>
	                            				<tr>
	                            					<td colspan="2">Conversion Factor</td>
	                            					<td  colspan="3">
	                            						<input type="text" class="form-control summary_cal" name="conversion_factor" id="conversion_factor" value="<?php echo $conversion_factor;?>">
	                            					</td>
	                            				</tr>
	                            				<tr>
	                            					<th>Desc</th>
	                            					<th></th>
	                            					<th>USD</th>
	                            					<th>EUR</th>
	                            					<th>%</th>
	                            				</tr>
	                            				<tr>
	                            					<td>Direct Material Cost</td>
	                            					<td></td>
	                            					<td><input type="text" class="input-mini c_usd" readonly id="dm_cost_usd" name="dm_cost_usd"></td>
	                            					<td><input type="text" class="input-mini c_eur" readonly id="dm_cost_eur" name="dm_cost_eur"></td>
	                            					<td><input type="text" class="input-mini c_per" readonly id="dm_cost_per" name="dm_cost_per"></td>
	                            				</tr>

	                            				<tr>
	                            					<td>Reject %</td>
	                            					<td><input type="text" class="input-mini" id="reject_percent" value="<?php echo $reject_percent;?>" name="reject_percent"></td>
	                            					<td><input type="text" class="input-mini c_usd" readonly id="reject_usd" name="reject_usd"></td>
	                            					<td><input type="text" class="input-mini c_eur" readonly id="reject_eur" name="reject_eur"></td>
	                            					<td><input type="text" class="input-mini c_per" readonly id="reject_per" name="reject_per"></td>
	                            				</tr>

	                            				<tr>
	                            					<td>Development Cost</td>
	                            					<td></td>
	                            					<td><input type="text" class="input-mini c_usd" readonly id="development_cost_usd" name="development_cost_usd" value="<?php echo $development_cost;?>"></td>
	                            					<td><input type="text" class="input-mini c_eur" readonly id="development_cost_eur" name="development_cost_eur"></td>
	                            					<td><input type="text" class="input-mini c_per" readonly id="development_cost_per" name="development_cost_per"></td>
	                            				</tr>

	                            				<tr>
	                            					<td>Overhead Cost</td>
	                            					<td></td>
	                            					<td><input type="text" class="input-mini c_usd" readonly id="overhead_usd" name="overhead_usd" value="<?php echo $overhead_cost;?>"></td>
	                            					<td><input type="text" class="input-mini c_eur" readonly id="overhead_eur" name="overhead_eur"></td>
	                            					<td><input type="text" class="input-mini c_per" readonly id="overhead_per" name="overhead_per"></td>
	                            				</tr>
	                            				
	                            				<tr>
	                            					<th>Total EX Fac Pro</th>
	                            					<td></td>
	                            					<td><input type="text" class="input-mini c_usd" readonly readonly id="total_prod_cost_usd" name="total_prod_cost_usd"></td>
	                            					<td><input type="text" class="input-mini c_eur" readonly id="total_prod_cost_eur" name="total_prod_cost_eur"></td>
	                            					<td><input type="text" class="input-mini c_per" readonly id="total_prod_cost_per" name="total_prod_cost_per"></td>
	                            				</tr>
	                            				
	                            				<tr>
	                            					<td>Margin</td>
	                            					<td><input type="text" class="input-mini summary_cal" id="margin_percent" value="<?php echo $margin_percent;?>" name="margin_percent"></td>
	                            					<td><input type="text" class="input-mini c_usd" readonly id="margin_usd" name="margin_usd"></td>
	                            					<td><input type="text" class="input-mini c_eur" readonly id="margin_eur" name="margin_eur"></td>
	                            					<td><input type="text" class="input-mini c_per" readonly id="margin_per" name="margin_per"></td>
	                            				</tr>
	                            				
	                            				<tr>
	                            					<th>Net Price FOB</th>
	                            					<td></td>
	                            					<td><input type="text" class="input-mini c_usd" readonly id="net_price_usd" name="net_price_usd"></td>
	                            					<td><input type="text" class="input-mini c_eur" readonly id="net_price_eur" name="net_price_eur"></td>
	                            					<td><input type="text" class="input-mini c_per" readonly id="net_price_per" name="net_price_per"></td>
	                            				</tr>
	                            				
	                            				<tr>
	                            					<td>Royality</td>
	                            					<td><input type="text" class="input-mini summary_cal" id="royality_percent" name="royality_percent" value="<?php echo $royality_percent;?>"></td>
	                            					<td><input type="text" class="input-mini c_usd" readonly id="royality_usd" name="royality_usd"></td>
	                            					<td><input type="text" class="input-mini c_eur" readonly id="royality_eur" name="royality_eur"></td>
	                            					<td><input type="text" class="input-mini c_per" readonly id="royality_per" name="royality_per"></td>
	                            				</tr>
	                            				
	                            				<tr>
	                            					<td>NCD</td>
	                            					<td><input type="text" class="input-mini summary_cal" id="ncd_percent" name="ncd_percent" value="<?php echo $ncd_percent;?>" ></td>
	                            					<td><input type="text" class="input-mini c_usd" readonly id="ncd_usd" name="ncd_usd"></td>
	                            					<td><input type="text" class="input-mini c_eur" readonly id="ncd_eur" name="ncd_eur"></td>
	                            					<td><input type="text" class="input-mini c_per" readonly id="ncd_per" name="ncd_per"></td>
	                            				</tr>
	                            				
	                            				<tr>
	                            					<td>LC INT</td>
	                            					<td><input type="text" class="input-mini summary_cal" id="lc_int_percent" value="<?php echo $lc_int_percent;?>" name="lc_int_percent"></td>
	                            					<td><input type="text" class="input-mini c_usd" readonly id="lc_int_usd" name="lc_int_usd"></td>
	                            					<td><input type="text" class="input-mini c_eur" readonly id="lc_int_eur" name="lc_int_eur"></td>
	                            					<td><input type="text" class="input-mini c_per" readonly id="lc_int_per" name="lc_int_per"></td>
	                            				</tr>

	                            				<tr>
	                            					<td>ILD COST</td>
	                            					<td><input type="text" class="input-mini summary_cal" id="ild_cost_percent" value="<?php echo $ild_cost_percent;?>" name="ild_cost_percent"></td>
	                            					<td><input type="text" class="input-mini c_usd" readonly id="ild_cost_usd" name="ild_cost_usd"></td>
	                            					<td><input type="text" class="input-mini c_eur" readonly id="ild_cost_eur" name="ild_cost_eur"></td>
	                            					<td><input type="text" class="input-mini c_per" readonly id="ild_cost_per" name="ild_cost_per"></td>
	                            				</tr>


												

	                            				<tr>
	                            					<td>PRICE FOB WITHOUT FORWARDING</td>
	                            					<td></td>
	                            					<td><input type="text" class="input-mini c_usd" readonly id="price_usd" name="price_usd"></td>
	                            					<td><input type="text" class="input-mini c_eur" readonly id="price_eur" name="price_eur"></td>
	                            					<td><input type="text" class="input-mini c_per" readonly name="price_per" id="price_per"></td>
	                            				</tr>

	                            				<tr>
	                            					<td>FORWARDING COST</td>
	                            					<td></td>
	                            					<td><input type="text" class="input-mini c_usd" readonly id="forwarding_usd" name="forwarding_usd" value="<?php echo $forwarding_cost;?>"></td>
	                            					<td><input type="text" class="input-mini c_eur" readonly id="forwarding_eur" name="forwarding_eur"></td>
	                            					<td></td>
	                            				</tr>
	                            				<tr>
	                            					<td>PRICE WITH FORWARDING</td>
	                            					<td></td>
	                            					<td><input type="text" class="input-mini c_usd" readonly id="price_with_forwarding_usd" name="price_with_forwarding_usd" ></td>
	                            					<td><input type="text" class="input-mini c_eur" readonly id="price_with_forwarding_eur" name="price_with_forwarding_eur"></td>
	                            					<td></td>
	                            				</tr>
	                            				

	                            			</table>


	                            			</div>
	                            				<div class="col-md-6">
	                            					<table >
	                            						<thead>
	                            						<tr>
	                            							<th style="width:20%">Tools</th>
	                            							<th style="width:12%">Quantity</th>
	                            							<th style="width:12%">Price</th>
	                            							<th style="width:12%">Total Cost</th>
	                            							<th style="width:12%">Amortization</th>
	                            							<th style="width:12%">Cost</th>
	                            						</tr>
	                            						</thead>
	                            						<tbody>

	                            							<?php 
	                            							$q="SELECT tc.cost_spec_no,t.tools,isnull(tc.tool_quantity,0) tool_quantity,isnull(tc.tool_price,0) tool_price ,isnull(tc.tool_total_cost,0)tool_total_cost,isnull(tc.amortization,0) amortization,isnull(tc.tool_cost,0)tool_cost FROM 
	                            							tbl_cost_tools t left outer join 
	                            							 tbl_cost_tooling_cost tc on tc.tools=t.tools  and cost_spec_no=0";

	                            							$t=odbc_exec($conn_db, $q);
	                            							while (odbc_fetch_row($t)) {
	                            								$tools=odbc_result($t,"tools");
	                            								$tool_quantity=odbc_result($t,"tool_quantity");
	                            								$tool_price=odbc_result($t,"tool_price");
	                            								$tool_total_cost=odbc_result($t,"tool_total_cost");
	                            								$amortization=odbc_result($t,"amortization");
	                            								$tool_cost=odbc_result($t,"tool_cost");
	                            								echo '<tr>
	                            								<td><input type="text" class="form-control tools" name="tools[]" value="'.$tools.'"></td>
	                            								<td><input type="text" class="form-control tools" name="tool_quantity[]" value="'.$tool_quantity.'"></td>
	                            								<td><input type="text" class="form-control tools" name="tool_price[]" value="'.$tool_price.'"></td>
	                            								<td><input type="text" class="form-control tools" name="tool_total_cost[]" value="'.$tool_total_cost.'"></td>
	                            								<td><input type="text" class="form-control tools" name="amortization[]" value="'.$amortization.'"></td>
	                            								<td><input type="text" class="form-control tools tool_cost" name="tool_cost[]" value="'.$tool_cost.'"></td>
	                            							</tr>';

	                            							}

															?>

															<tr>
																<th colspan="5">Tooling Cost</th>
																<th id="total_tooling_cost"></th>
															</tr>

	                            							
	                            						</tbody>

	                            					
	                            					</table>
	                            				</div>
	                            			</div>




	                            		</div>
	                            	</div>
							
							</div>
							<div class="panel-footer text-right">
								
									Total Cost :<span id="total_cost"></span>
									<input type="hidden" name="cost" id="cost">
								
							</div>
						</div>
					</form>
					</div>

					<script type="text/javascript">
						$("document").ready(function(){


$("body").on("change","#purpose_of_costing",function(){
	 var optionSelected = $(this).find("option:selected");
     var valueSelected  = optionSelected.val();
     var textSelected   = optionSelected.text();
     if(textSelected=="Customer"){

    	$.ajax({
                url: 'costing/cost_sheet.php',
                type: "GET",
                data: { token: 'get_customer_name_list'},
                
                success: function (result) {
                	var obj=$.parseJSON(result);
                
                	autocomplete(document.getElementById("purpose_note"), obj);
                	
                }
                });
     }

})






							//Tooling Cost Start
							var total_tool_cost=0;

							$("body").on("change",".tools",function(){
								tooling_cost();

							})

							function tooling_cost(){

								total_tool_cost=0;

								$(".tool_cost").each(function(){

									var toolCost=$(this).val();
									total_tool_cost=total_tool_cost+parseFloat(toolCost);

								});

								$("#total_tooling_cost").html(total_tool_cost);
							}

							tooling_cost();

							//Tooling cost Start




							 $("#cost_sheet_create").submit(function (event) {

                                var r = confirm("Do you want to Save this Cost Sheet?");
                                if (r == true) {

                                    if ($("#cost").val() == "") {
                                        alert("There no material cost...");
                                        event.preventDefault();
                                    } else {
                                        return;
                                    }
                                }else{
                                	event.preventDefault();
                                }

                            });

							 var season_year=$("#season_year").val();
							 var season=$("#season").val();

							 /**
							 * Material filed open
							 *
							 **/

							 $("body").on("change","#material_change",function(){

							 	if ($(this).is(':checked')) {
							        
							        if(confirm("Do you want to open material field for change materail?")==true){
							        	$(".material").attr("readonly",false);
							        	$(".materialdesc").attr("readonly",false);

							        }else{
							        
							        	$(".material").attr("readonly",true);
							        	$(".materialdesc").attr("readonly",true);
							        	$(this).attr("checked",false);
							        }

							        
							    }else{
							    	 if(confirm("Do you want to go back?")==true){
							        	$(".material").attr("readonly",true);
							        	$(".materialdesc").attr("readonly",true);
							        	location.reload();
							        }else{
							        	$(".material").attr("readonly",false);
							        	$(".materialdesc").attr("readonly",false);
							        	$(this).attr("checked",true);
							        }
							    }

							 });


							 //Price change 

							 $("body").on("change","#price_change",function(){

							 	if ($(this).is(':checked')) {
							        
							        if(confirm("Do you want to open Price field for change?")==true){
							        	$(".unit_price").attr("readonly",false);
							        	

							        }else{
							        
							        	$(".unit_price").attr("readonly",true);
							        	$(this).attr("checked",false);
							        }

							        
							    }else{
							    	 if(confirm("Do you want to go back?")==true){
							        	$(".unit_price").attr("readonly",true);
							        	location.reload();
							        }else{
							        	$(".material").attr("readonly",false);
							        	$(this).attr("checked",true);
							        }
							    }

							 })

							
							$("body").on("change","#season",function(){
								season_field_check();
								season_year=$("#season_year").val();
							 	season=$("#season").val();

							});

							$("body").on("change","#season_year",function(){
								season_field_check();

								season_year=$("#season_year").val();
							 	season=$("#season").val();
							});

							/**
								Function: season_field_check
								Deacription: Checking Season Field. If season empty then supplier and mode field will be readonly. Beacuse material price is different from one season to another for a supplier. To get correct price must need select season first.
								Auth: Abid
								Date: 28 Nov, 2019
							**/

							
							function season_field_check(){

								$(".supplier").each(function(i,j){
									var supplier=$(this).val();
									if(supplier!=""){
										$(this).val("");
										$(this).closest("tr").find(".unit_price").val("0");
										$(this).closest("tr").find(".shipment_mode").val("");
										$(this).closest("tr").find(".landed_cost").val("0");
										$(this).closest("tr").find(".value").val("0");
									}
								});
								 

								var apex_sales_part=$("#apex_sales_part").val();
								var season=$("#season").val();
								var season_year=$("#season_year").val();
								if(season!="" && season_year!=""){
									$(".supplier").attr("readonly",false);
									$(".shipment_mode").attr("readonly",false);

									 var dataSource = '<?php echo base64_encode("tbl_cost_spec"); ?>';
									 var condition="apex_sales_part='"+apex_sales_part+"' AND season='"+season+"' AND season_year="+season_year;
									 var message="Cost for "+condition;
									seek_record(dataSource,condition,message);


								}else{
									$(".supplier").attr("readonly","readonly");
									$(".shipment_mode").attr("readonly","readonly");
								}
							}

							//Search Supplier using popup window


							$('body').on('keypress', '.supplier', function (event) {

				                var x = event.which;
				                var material=$(this).closest("tr").find(".material").val();

				                if (x == 32) {

				                    var v2 = $(this).val().trim();

				                    
				                    var field_id = $(this).attr('id');
				                    

				                   var returnfield = "SUPPLIER_NAME+'##'+MODE+'##'+CAST(UNIT_PRICE as nvarchar(20))+'##'+PAYMENT_TYPE+'##'+cast(f_l_cost as nvarchar(20))+'##'+COUNTRY AS SUPPLIER_NAME, UNIT_PRICE";

				                    var dataSource = '<?php echo base64_encode("view_cost_supplier_freight_landed"); ?>';
				                   var ConditioN = " PART_NO='"+material+"' AND UPPER(SUPPLIER_NAME)  like UPPER('" + v2 + "%') AND season='"+season+"' AND season_year="+season_year+" order by supplier_name";

				             

				                    search_helper_ifs(dataSource, ConditioN, returnfield, field_id);
				                    $('#search_val').show();

				                    return false;
				                }


				            });


				              $("body").on("change",".material",function(event){

				            		$(this).closest("tr").find(".supplier").val("");
				            		$(this).closest("tr").find(".unit_price").val("0");
				                	$(this).closest("tr").find(".shipment_mode").val("");
				                	$(this).closest("tr").find(".landed_cost").val("0");
				            })


				            $("body").on("change",".materialdesc",function(event){

				            
				            		$(this).closest("tr").find(".supplier").val("");
				            		$(this).closest("tr").find(".unit_price").val("0");
				                	$(this).closest("tr").find(".shipment_mode").val("");
				                	$(this).closest("tr").find(".landed_cost").val("0");
				            })


							//Pull Supplier wise material Price on blur

				            $('body').on('blur', '.supplier', function (event) {
				                var PART_NO=$(this).closest("tr").find(".material").val();
				                var id =$(this).attr("id");
				                var supplierinfo = $(this).val();

				                var res = supplierinfo.split("##");
				                if(res.length>1){

				                	$(this).val(res[0]);
				                	$(this).closest("tr").find(".unit_price").val(res[2]);
				                	$(this).closest("tr").find(".shipment_mode").val(res[1]);
				                	$(this).closest("tr").find(".landed_cost").val(res[4]);

				                	value_calculation(id);

				                }

				            });

				            get_single_supplier();


				            function get_single_supplier(){


				            	$(".material").each(function(i,j){

				            	var mThis=$(this);
				            	var PARTNO=$(this).val().trim();

				            	var dataSource = '<?php echo base64_encode("view_cost_supplier_freight_landed"); ?>';

				            	var returnfield = "count(PART_NO) PART_NO_COUNT";

				                var condition = " PART_NO='"+PARTNO+"' AND season='"+season+"' AND season_year="+season_year+" ";




				            	

				            	$.ajax({
				                        url: 'ajax_search_ifs.php',
				                        type: "POST",
				                        data: {source: dataSource, condition: condition, returnfieldval: returnfield, token: 'ajax_ReturnField_Value'},
				                        success: function (result) {
				                        		
				                        		if(result==1){

				                        			supplier_price_mode_set(mThis,dataSource,condition);
				                        		}
				                        		
				                        	}
				                        });


				            	  

				                  });



				            }

				            function supplier_price_mode_set(mThis,dataSource,condition){


                        			var returnfield = "SUPPLIER_NAME+'##'+MODE+'##'+CAST(UNIT_PRICE as nvarchar(20))+'##'+PAYMENT_TYPE+'##'+cast(f_l_cost as nvarchar(20))+'##'+COUNTRY AS SUPPLIER_NAME, UNIT_PRICE";
                        			$.ajax({
				                        url: 'ajax_search_ifs.php',
				                        type: "POST",
				                        data: {source: dataSource, condition: condition, returnfieldval: returnfield, token: 'ajax_ReturnField_Value'},
				                        success: function (data) {

						                    if(data!=""){
					                        	var id =mThis.attr("id");
								              
								                var res = data.split("##");
									                if(res.length>1){

									                	
									                	mThis.closest("tr").find(".supplier").val(res[0]);
									                	mThis.closest("tr").find(".unit_price").val(res[2]);
									                	mThis.closest("tr").find(".shipment_mode").val(res[1]);
									                	mThis.closest("tr").find(".landed_cost").val(res[4]);

									                	value_calculation(id);

									                }
									            }

					                        }
					                    });

				            }


				            $("body").on("change",".unit_price",function(){
				            	var id =$(this).attr("id");
				            	value_calculation(id);
				            })

 							$("body").on("change",".landed_cost",function(){
				            	var id =$(this).attr("id");
				            	value_calculation(id);
				            })

				             $('body').on('keypress', '.material', function (event) {

				                var x = event.which;

				                if (x == 32) {

				                    var n1 = $('#apex_sales_part').attr('name');
				                    var v1 = $('#apex_sales_part').val();
				                    var v2 = $(this).val().trim();

				                    var returnfield = "PART_NO,DESCRIPTION";

				                    var field_id = $(this).attr('id');
				                    var dataSource = '<?php echo base64_encode("material_list"); ?>';
				                    var condition = "  UPPER(PART_NO)  like UPPER('" + v2 + "%')";

				                    search_helper_ifs(dataSource, condition, returnfield, field_id);
				                    $('#search_val').show();

				                    return false;
				                }

				            });



				            $('body').on('blur', '.material', function (event) {
				                var des_id = $(this).attr('id').split("_", 2);
				                var materialdesc_id = "materialdesc_" + des_id[1];
				                var uom_id = "um" + des_id[1];
				                var new_val = $(this).val();
				                var dataSource = '<?php echo base64_encode("material_list"); ?>';

				                ajax_ReturnField_Value_ifs(dataSource, "PART_NO='" + new_val + "'", "DESCRIPTION", materialdesc_id);
				                ajax_ReturnField_Value_ifs(dataSource, "PART_NO='" + new_val + "'", "UNIT_MEAS", uom_id);

				            });

				             $('body').on('keypress', '.materialdesc', function (event) {

				                var x = event.which;

				                if (x == 32) {

				                    var v2 = $(this).val().trim();

				                    var returnfield = "DESCRIPTION,PART_NO";

				                    var field_id = $(this).attr('id');
				                    var dataSource = '<?php echo base64_encode("material_list"); ?>';
				                    var condition = "  UPPER(DESCRIPTION)  like UPPER('%" + v2 + "%')";

				                    search_helper_ifs(dataSource, condition, returnfield, field_id);
				                    $('#search_val').show();

				                    return false;
				                }



				                //ajax_ReturnField_Value_ifs(source,condition,returnfield,fid);

				            });

				            $('body').on('blur', '.materialdesc', function (event) {
				                var mat_id = $(this).attr('id').split("_", 2);
				                var materiald_id = "material_" + mat_id[1];
				                var uom_id = "um" + mat_id[1];
				                var new_val = $(this).val();
				                var dataSource = '<?php echo base64_encode("material_list"); ?>';

				                ajax_ReturnField_Value_ifs(dataSource, "DESCRIPTION='" + new_val + "'", "PART_NO", materiald_id);
				                ajax_ReturnField_Value_ifs(dataSource, "DESCRIPTION='" + new_val + "'", "UNIT_MEAS", uom_id);
				            });





				            function ajax_ReturnField_Value_ifs(source, condition, returnfield, fid) {

				                $(function () {
				                    $.ajax({
				                        url: 'ajax_search_ifs.php',
				                        type: "POST",
				                        data: {source: source, condition: condition, returnfieldval: returnfield, token: 'ajax_ReturnField_Value'},
				                        beforeSend: function () {

				                            var rtnval = "Searching....";
				                            $('#' + fid).val("");
				                            $('#' + fid).val(rtnval);
				                        },
				                        success: function (result) {
				                            $('#' + fid).val("");
				                            $('#' + fid).val(result);

				                            value_calculation(fid);

				                        }

				                    });
				                });

				            }

				            /**
				            	Function: value_calculation
				            	Description: Row wise Cost calculation for a material
				            	Params: F_ID (ID of a field based on it value will be calculated for a materual)
				            **/

				            function value_calculation(f_ID){
				            	var QUANTITY=$('#'+f_ID).closest("tr").find(".QUANTITY").val();
				            	var unit_price=$('#'+f_ID).closest("tr").find(".unit_price").val();
				            	var landed_cost=$('#'+f_ID).closest("tr").find(".landed_cost").val();

				            	var element=$('#'+f_ID).closest("tr").find(".ELEMENT").val();
				            	if(element!="COMMON"){
					            	var price=parseFloat(QUANTITY)*parseFloat(unit_price);
					            	var cost=parseFloat(QUANTITY)*parseFloat(landed_cost);
					            	var value=price+cost;

					            	if (isNaN(value)) value = 0;
					            	
					            	$('#'+f_ID).closest("tr").find(".value").val(value);
					            }

				            	total_cost_cal();

				            }

				            /**
				            Class: MaterialCost
				            Description: Calculate all value for all material and return summary of the value.
				            Auth: Abid
				            Date: 1 Dec, 2019
				            **/

				            class MaterialCost {
							  constructor(cost) {
							    this.value = cost;
							  }
							  cost() {
							  	var total_cost=0;
							  	
							  	$(".value").each(function(i,j){
				            		var v=$(this).val();
				            		var vs=parseFloat(v);
				            		if (isNaN(vs) || vs=="") 
				            			vs = 0;

				            	
				            		total_cost +=vs;
				            	});
							    return round(total_cost, 5);
							  }
							}


							var total_tool_cost=0;

							$("body").on("change",".tools",function(){
								tooling_cost();

								total_cost_cal();

							})

							function tooling_cost(){

								total_tool_cost=0;

								$(".tool_cost").each(function(){

									var toolCost=$(this).val();
									total_tool_cost=total_tool_cost+parseFloat(toolCost);

								});

								$("#total_tooling_cost").html(total_tool_cost);
								$("#development_cost_usd").val(total_tool_cost);

								
						}

							tooling_cost();



							total_cost_cal();


				            function total_cost_cal(){
				            	
				            	materialCost = new MaterialCost("value");

				            	$("#total_cost").html(materialCost.cost());
				            	$("#cost").val(materialCost.cost());
				            	$("#dm_cost_usd").val(materialCost.cost());

				            	reject_calc();

				            }

				          
 						


				             $("body").on("change",".summary_cal",function(){
				            	
				            	total_cost_cal();
				            })


				            function reject_calc(){
				            	var dm_cost=$("#dm_cost_usd").val();
				            	var reject_percent=$("#reject_percent").val();
				            	var rejection=0;
				            	var rp=parseFloat(reject_percent);
				            		if (isNaN(rp) || rp=="") 
				            			rp = 0;

				            		if(rp>0)
				            		rejection=dm_cost*(rp/100)

				            	$("#reject_usd").val(rejection);

				            	total_ex_fac_prod_cal();

				            }

				            function total_ex_fac_prod_cal(){
				            	var dm=$("#dm_cost_usd").val();
				            	var reject=$("#reject_usd").val();
				            	var dev=$("#development_cost_usd").val();
				            	var ov=$("#overhead_usd").val();
				            	var total_ex=parseFloat(dm)+parseFloat(reject)+parseFloat(dev)+parseFloat(ov);

				            	$("#total_prod_cost_usd").val(total_ex);

				            	sales_price_calc();

				            }

				           

				            function sales_price_calc(){
				            	var total_ex=	parseFloat($("#total_prod_cost_usd").val());
				            	/*var net_price_usd=parseFloat($("#net_price_usd").val());
				            	var royality_usd=parseFloat($("#royality_usd").val());
				            	var ncd_usd=parseFloat($("#ncd_usd").val());
				            	var lc_int_usd=parseFloat($("#lc_int_usd").val());*/

				            	var mp=$("#margin_percent").val();
				            	var cmp=parseFloat(mp);
				            	if (isNaN(cmp) || cmp=="") 
				            			cmp = 0;

				            	var roy=$("#royality_percent").val();
				            	var Roy=parseFloat(roy);
				            	if (isNaN(Roy) || Roy=="") 
				            			Roy = 0;

				            	var lc_int=$("#lc_int_percent").val();
				            	var LC_int=parseFloat(lc_int);
				            	if (isNaN(LC_int) || LC_int=="") 
				            			LC_int = 0;

				            	var ncd=$("#ncd_percent").val();
				            	var NCD=parseFloat(ncd);
				            	if (isNaN(NCD) || NCD=="") 
				            			NCD = 0;

				            	var ildcost=$("#ild_cost_percent").val();
				            	var ild_cost=parseFloat(ildcost);
				            	if (isNaN(ild_cost) || ild_cost=="") 
				            			ild_cost = 0;

				            	var price_usd=(total_ex/(1-((cmp+Roy+LC_int+NCD+ild_cost)/100)));
				            	

				            	$("#price_usd").val(price_usd);

				            	margin_calc();

				            	percent_calc();

							 	conver_cal();

				            }

				             function margin_calc(){

				            	var mp=$("#margin_percent").val();
				            	var cmp=parseFloat(mp);
				            	if (isNaN(cmp) || cmp=="") 
				            			cmp = 0;

				            	var price_usd=	parseFloat($("#price_usd").val());

				            	var margin_usd= (price_usd*(cmp/100));

				            	$("#margin_usd").val(margin_usd);
				            	

				            	
				            	var roy=$("#royality_percent").val();
				            	var Roy=parseFloat(roy);
				            	if (isNaN(Roy) || Roy=="") 
				            			Roy = 0;
				            
				            	var price_usd=	parseFloat($("#price_usd").val());

				            	var royality_usd= (price_usd*(Roy/100));
				            	$("#royality_usd").val(royality_usd);

				          
								var ncd=$("#ncd_percent").val();
				            	var NCD=parseFloat(ncd);
				            	if (isNaN(NCD) || NCD=="") 
				            			NCD = 0;
				            
				            	var price_usd=	parseFloat($("#price_usd").val());

				            	var ncd_usd= (price_usd*(NCD/100));
				            	$("#ncd_usd").val(ncd_usd);


								var lc_int=$("#lc_int_percent").val();
				            	var LC_int=parseFloat(lc_int);
				            	if (isNaN(LC_int) || LC_int=="") 
				            			LC_int = 0;
				            
				            	
				            	var price_usd=	parseFloat($("#price_usd").val());

				            	var lc_int_usd= (price_usd*(LC_int/100));
				            	$("#lc_int_usd").val(lc_int_usd);

								
								var ildcost=$("#ild_cost_percent").val();
				            	var ild_cost=parseFloat(ildcost);
				            	if (isNaN(ild_cost) || ild_cost=="") 
				            			ild_cost = 0;


								var ild_cost_usd= (price_usd*(ild_cost/100));
				            	$("#ild_cost_usd").val(ild_cost_usd);

				            	var forwarding_usd =parseFloat($("#forwarding_usd").val());
				            	var price_forwarding_usd=price_usd+forwarding_usd;
				            	$("#price_with_forwarding_usd").val(price_forwarding_usd);


				            }


				              function conver_cal(){
				            	var conv_fact=$("#conversion_factor").val();
				            	$(".c_usd").each(function(){
				            		var c_usd=$(this).val();

				            		
				            		var us=parseFloat(c_usd);
				            		if (isNaN(us) || us=="") 
				            			us = 0;

				            		$(this).val(round(us,3));
				            		var c_eur=round(us/conv_fact,3);
				            		$(this).closest("tr").find(".c_eur").val(c_eur);
				            	});


				            }

				            function percent_calc(){

				            	var Price_USD=parseFloat($("#price_usd").val());

				            	var price_usd=parseFloat(Price_USD);
				            		if (isNaN(price_usd) || price_usd=="") 
				            			price_usd = 0;

				            	var dm_cost_usd=parseFloat($("#dm_cost_usd").val());
				            	var dm_cost_per=round((100*(dm_cost_usd/price_usd)),2);
				            	$("#dm_cost_per").val(dm_cost_per);

				            	var reject_usd =parseFloat($("#reject_usd").val());
				            	var reject_per=round(((reject_usd/dm_cost_usd)*100),2);
				            	$("#reject_per").val(reject_per);


				            	var development_cost_usd =parseFloat($("#development_cost_usd").val());
				            	var development_cost_per=round((100*(development_cost_usd/price_usd)),2);
				            	$("#development_cost_per").val(development_cost_per);

				            	var overhead_usd =parseFloat($("#overhead_usd").val());
				            	var overhead_per=round((100*(overhead_usd/price_usd)),2);
				            	$("#overhead_per").val(overhead_per);

				            	var total_prod_cost_usd =parseFloat($("#total_prod_cost_usd").val());
				            	var total_prod_cost_per=round((100*(total_prod_cost_usd/price_usd)),2);
				            	$("#total_prod_cost_per").val(total_prod_cost_per);

				            	var margin_usd =parseFloat($("#margin_usd").val());
				            	var margin_per=round((100*(margin_usd/price_usd)),2);
				            	$("#margin_per").val(margin_per);

				            	

				            	var royality_usd =parseFloat($("#royality_usd").val());
				            	var royality_per=round((100*(royality_usd/price_usd)),2);
				            	$("#royality_per").val(royality_per);

				            	var ncd_usd =parseFloat($("#ncd_usd").val());
				            	var ncd_per=round((100*(ncd_usd/price_usd)),2);
				            	$("#ncd_per").val(ncd_per);

				            	var lc_int_usd =parseFloat($("#lc_int_usd").val());
				            	var lc_int_per=round((100*(lc_int_usd/price_usd)),2);
				            	$("#lc_int_per").val(lc_int_per);

				            	var ild_cost_usd =parseFloat($("#ild_cost_usd").val());
				            	var ild_cost_per=$("#ild_cost_percent").val();
				            	// round((100*(ild_cost_usd/price_usd)),2);
				            	$("#ild_cost_per").val(ild_cost_per);
				            	

				            	var price_per=round((100*(price_usd/price_usd)),2);
				            	$("#price_per").val(price_per);



				            	var net_price_usd=price_usd-royality_usd-ncd_usd-lc_int_usd-ild_cost_usd;

				            	$("#net_price_usd").val(net_price_usd);
				            	var net_price_per=round((100*(net_price_usd/price_usd)),2);
				            	$("#net_price_per").val(net_price_per);



				            }


				            


				            function seek_record(source,condition,message=""){
				            	  $(function () {
				            	  	var returnfield="count(*) returnfield";
				                    $.ajax({
				                        url: 'ajax_search_ifs.php',
				                        type: "POST",
				                        data: {source: source, condition: condition, returnfieldval: returnfield, token: 'ajax_ReturnField_Value'},
				                       
				                        success: function (result) {
				                            
				                            if(result>0){
				                            	alert(message+" Already available");
				                            }

				                        }

				                    });
				                });

				            }



						});

					

					</script>


				<?php


}


function cost_sheet_create_submit(){

    include('admin/connection.php');

    $user_id = $_SESSION['SESS_MEMBER_ID'];

    if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
        $msg = "Form Already Submitted ";
        message($msg);
        return false;
    endif;
    $_SESSION['prevFormID'] = $_POST['user_from_id'];

    $Return = odbc_autocommit($conn_db, FALSE);

	$ELEMENTS=$_POST["ELEMENT"];

	$apex_sales_part=$_POST["apex_sales_part"];
	$last=$_POST["last"];
	$season=$_POST["season"];
	$season_year=$_POST["season_year"];

	$conversion_factor =$_POST["conversion_factor"];
	$dm_cost_usd =$_POST["dm_cost_usd"];
	$dm_cost_eur =$_POST["dm_cost_eur"];
	$dm_cost_per =$_POST["dm_cost_per"];
	$reject_percent =$_POST["reject_percent"];
	$reject_usd =$_POST["reject_usd"];
	$reject_eur =$_POST["reject_eur"];
	$reject_per =$_POST["reject_per"];
	$development_cost_usd =$_POST["development_cost_usd"];
	$development_cost_eur =$_POST["development_cost_eur"];
	$development_cost_per =$_POST["development_cost_per"];
	$overhead_usd =$_POST["overhead_usd"];
	$overhead_eur =$_POST["overhead_eur"];
	$overhead_per =$_POST["overhead_per"];
	$total_prod_cost_usd =$_POST["total_prod_cost_usd"];
	$total_prod_cost_eur =$_POST["total_prod_cost_eur"];
	$total_prod_cost_per =$_POST["total_prod_cost_per"];
	$margin_percent =$_POST["margin_percent"];
	$margin_usd =$_POST["margin_usd"];
	$margin_eur =$_POST["margin_eur"];
	$margin_per =$_POST["margin_per"];
	$net_price_usd =$_POST["net_price_usd"];
	$net_price_eur =$_POST["net_price_eur"];
	$net_price_per =$_POST["net_price_per"];
	$royality_percent =$_POST["royality_percent"];
	$royality_usd =$_POST["royality_usd"];
	$royality_eur =$_POST["royality_eur"];
	$royality_per =$_POST["royality_per"];
	$ncd_percent =$_POST["ncd_percent"];
	$ncd_usd =$_POST["ncd_usd"];
	$ncd_eur =$_POST["ncd_eur"];
	$ncd_per =$_POST["ncd_per"];

	$lc_int_percent =$_POST["lc_int_percent"];
	$lc_int_usd =$_POST["lc_int_usd"];
	$lc_int_eur =$_POST["lc_int_eur"];
	$lc_int_per =$_POST["lc_int_per"];

	$forwarding_usd =$_POST["forwarding_usd"];
	$forwarding_eur =$_POST["forwarding_eur"];


	$ild_cost_percent =$_POST["ild_cost_percent"];
	$ild_cost_usd =$_POST["ild_cost_usd"];
	$ild_cost_eur =$_POST["ild_cost_eur"];
	$ild_cost_per =$_POST["ild_cost_per"];

	$price_usd =$_POST["price_usd"];
	$price_eur =$_POST["price_eur"];
	$price_per =$_POST["price_per"];

	$forwarding_per=0;
	
	$price_with_forwarding_usd=$_POST["price_with_forwarding_usd"];
	$price_with_forwarding_eur=$_POST["price_with_forwarding_eur"];

	$total_cost=$_POST["cost"];


	$purpose_of_costing=$_POST["purpose_of_costing"];
	$purpose_note=$_POST["purpose_note"];

	$material_change="NO";
	$price_change="NO";
	if(isset($_POST["material_change"]))
		$material_change="YES";

	if(isset($_POST["price_change"]))
		$price_change="YES";


	/*	purpose_of_costing nvarchar(100) null,
  purpose_note nvarchar(250) null,
  material_change nvarchar(100) null,
  price_change nvarchar(100) null,
  costing_stage nvarchar(100) null*/

	/*
	if(SeekRecord("tbl_cost_spec","apex_sales_part='".$apex_sales_part."' AND season='$season' AND season_year=$season_year")==true):

		 $msg = "Costing for Article ".$apex_sales_part." already available in season ". $season . $season_year;
        message($msg);

        return false;
    endif;*/

	$query_cost_spec="INSERT INTO  tbl_cost_spec(
		apex_sales_part, last, total_cost,
		conversion_factor,dm_cost_usd,dm_cost_eur,dm_cost_per,reject_percent,reject_usd,reject_eur,reject_per,development_cost_usd,development_cost_eur,development_cost_per,overhead_usd,overhead_eur,overhead_per,total_prod_cost_usd,total_prod_cost_eur,total_prod_cost_per,margin_percent,margin_usd,margin_eur,margin_per,net_price_usd,net_price_eur,net_price_per,royality_percent,royality_usd,royality_eur,royality_per,ncd_percent,ncd_usd,ncd_eur,ncd_per,lc_int_percent,lc_int_usd ,lc_int_eur ,lc_int_per 
		,ild_cost_percent,ild_cost_usd ,ild_cost_eur ,ild_cost_per 
		,price_usd ,price_eur ,price_per 
		,forwarding_usd ,forwarding_eur 
		
		,price_with_forwarding_usd,price_with_forwarding_eur
		,purpose_of_costing, purpose_note, material_change, price_change

		 ,season, season_year,
		entry_date, user_id) values('$apex_sales_part','$last',$total_cost,
	$conversion_factor,$dm_cost_usd,$dm_cost_eur,$dm_cost_per,$reject_percent,$reject_usd,$reject_eur,$reject_per,$development_cost_usd,$development_cost_eur,$development_cost_per,$overhead_usd,$overhead_eur,$overhead_per,$total_prod_cost_usd,$total_prod_cost_eur,$total_prod_cost_per,$margin_percent,$margin_usd,$margin_eur,$margin_per,$net_price_usd,$net_price_eur,$net_price_per,$royality_percent,$royality_usd,$royality_eur,$royality_per,$ncd_percent,$ncd_usd,$ncd_eur,$ncd_per,$lc_int_percent,$lc_int_usd 
	,$lc_int_eur ,$lc_int_per 
	,$ild_cost_percent,$ild_cost_usd ,$ild_cost_eur ,$ild_cost_per 
	,$price_usd ,$price_eur,$price_per
	,$forwarding_usd ,$forwarding_eur
	,$price_with_forwarding_usd, $price_with_forwarding_eur 
	,'$purpose_of_costing', '$purpose_note', '$material_change', '$price_change'
		,'$season',$season_year,getdate(),'$user_id')";
	odbc_exec($conn_db, $query_cost_spec);

	$cost_spec_no=ReturnFieldValue("tbl_cost_spec","apex_sales_part='".$apex_sales_part."' AND season='$season' AND season_year=$season_year","max(cost_spec_no) cost_spec_no");


	     $tool_values="";
	  foreach($_POST["tools"] as $k=>$v){

	  	$tools=$_POST["tools"][$k];
	  	$tool_quantity=$_POST["tool_quantity"][$k];
	  	if($tool_quantity=="")
	  		$tool_quantity=0;

	  	$tool_price=$_POST["tool_price"][$k];
	  	if($tool_price=="")
	  		$tool_price=0;
	  	$tool_total_cost=$_POST["tool_total_cost"][$k];
	  	if($tool_total_cost=="")
	  		$tool_total_cost=0;

	  	$amortization=$_POST["amortization"][$k];
	  	if($amortization=="")
	  		$amortization=0;
	  	$tool_cost=$_POST["tool_cost"][$k];
		if($tool_cost=="")
	  		$tool_cost=0;
	  	if($tools!=""){
	  		$tool_values.="(".$cost_spec_no.",'".$tools."',".$tool_quantity.",".$tool_price.",".$tool_total_cost.",".$amortization.",".$tool_cost."),";
	  	}
	  	
	  }
	  	$tool_values=rtrim($tool_values,",");
	  if($tool_values!=""){

	 $q="INSERT INTO tbl_cost_tooling_cost(cost_spec_no,tools,tool_quantity,tool_price,tool_total_cost,amortization,tool_cost) VALUES ".$tool_values;

	  	odbc_exec($conn_db, $q);

	  }


	$values="";


	foreach ($ELEMENTS as $key => $ELEMENT) {
		$element_section=$_POST["element_section"][$key];
		$MATERIALDESC=$_POST["materialdesc"][$key];
		$MATERIAL=$_POST["material"][$key];
		$uom=$_POST["uom"][$key];
		$supplier=$_POST["supplier"][$key];
		$unit_price=$_POST["unit_price"][$key];
		if ($unit_price=="")
			$unit_price=0;
		$shipment_mode=$_POST["shipment_mode"][$key];
		$QUANTITY=$_POST["QUANTITY"][$key];
		if($QUANTITY=="")
			$QUANTITY=0;
		$landed_cost=$_POST["landed_cost"][$key];
		if($landed_cost=="")
			$landed_cost=0;
		$cost=$_POST["value"][$key];
		if($cost=="")
			$cost=0;


			$values.=" ($cost_spec_no,'$apex_sales_part','$last','$element_section', '$ELEMENT',
			'$MATERIAL','$MATERIALDESC',$QUANTITY,'$uom', '$supplier', $unit_price,
			'$shipment_mode', $landed_cost, $cost,'$season',$season_year,getdate(),
			'$user_id'),";

	}

	$values=rtrim($values,",");
	
	 $query_cost_dtls="INSERT INTO tbl_cost_spec_dtls(
		cost_spec_no,		apex_sales_part,
		last, element_section,		element,
		material,		materialdesc,
		quantity,	uom,	supplier,
		unit_price,		shipment_mode,
		landed_cost,		cost,
		season,		season_year,
		entry_date,		user_id)
		VALUES ".$values;

	odbc_exec($conn_db, $query_cost_dtls);

	if (!odbc_error()) {
        odbc_commit($conn_db);
        echo '<script language="javascript">	alert("cost_spec_no ' . $cost_spec_no . ' save Successfully");	</script>';

    } else
        odbc_rollback($conn_db);

    odbc_close($conn_db);



}





function rand_color() {
    return sprintf('#%06X', mt_rand(0, 0xFFFFFF));
}

/**
Saeson wise cost
Date: 4 Desc, 2019

**/


function season_wise_cost_list_search(){
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	
	
	?>
	<form method="post" action="home_costing.php">
		<input type="hidden" name="sql" value="season_wise_cost_list_search_submit">
	<div class="sidebar">
		<ul>
			<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
			<div id="load" class="table-responsive"></div>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<h4>SEASON WISE COST SEARCH</h4>
				<div id="shipment_plan_entry_form">
					<div class="row-fluid">
					<div class="col-md-4">
					<div class="widget">
					<div class="widget-title"><h4>SEARCH</h4></div>
					<div clas="padded" style="margin:10px;">
					<table width="100%" >
					<tr>
						<th>SEASON : </th>
						<td>
							<select name="season" id="season_code" class="input-big">
								<option value="SS">SS</option>
								<option value="AW">AW</option>
							</select>
						</td>
					</tr>
					<tr>
						<th>SEASON YEAR : </th>
						<td>
							<select name="season_year" id="season_year" class="input-big">
								<?php
								$cy = date("y");
								$i = date("y") - 2;
								$j = date("y") + 3;
								for ($i; $i < ($j); $i++) {
								echo '<option value="'.$i.'"';
								if ($cy == $i) echo "Selected";
								echo '>'.$i.'</option>';
								}
								?>
							</select>
						</td>
					</tr>
					<tr>
						<th>APEX SALES PART </th>
						<td>
							<input type="text" name="apex_sales_part" id="apex_sales_part" class="input-big">
								
						</td>
					</tr>
					<tr>
						<th></th><td align="right"><input type="submit" value="SEARCH" class="button"></td>
					</tr>
					</table>
					</div>
					</div>
					</div>
						
					</div>
				</div>
			</div>
		</div>
	</div>
</form>

<?php
}

function season_wise_cost_list_search_submit(){
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];

	$season_year=$_POST["season_year"];
	$season=$_POST["season"];
	$apex_sales_part=$_POST["apex_sales_part"];

	$condition="";

	if($apex_sales_part!="")
		$condition=" AND b.apex_sales_part='$apex_sales_part'";


	$q="SELECT *
	  FROM [tbl_cost_spec] WHERE season='$season' AND season_year=$season_year and user_id='$user_id' ORDER BY cost_spec_no";
//	  $r=odbc_exec($conn_db, $q);



	  $q="SELECT * from (
			 select s.costing_stage,b.cost_spec_no, b.apex_sales_part,b.last, b.element, b.material, s.season, s.season_year, s.user_id
			 from tbl_cost_spec s 
			 inner join tbl_cost_spec_dtls b on b.cost_spec_no=s.cost_spec_no
			  WHERE  s.season='$season' AND s.season_year=$season_year

			  $condition
			 ) t
			 pivot
			 (max(material)
			 for element in(
			 [LEATHER-1],
			 [LEATHER-2],
			 [LEATHER-3],
			 [LEATHER-4],
			 [LINING-1],
			 [LINING-2]
			 )
		 ) as pvt_tbl";

 $r=odbc_exec($conn_db, $q);

	
	?>
	
	<div class="sidebar">
		<ul>
			<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
			<div id="load" class="table-responsive"></div>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<h4>SEASON WISE COST SEARCH</h4>
				<div id="shipment_plan_entry_form">
					<div class="row-fluid">
					<div class="col-md-2">
					<div class="widget">
					<div class="widget-title"><h4>SEARCH</h4></div>
					<div clas="padded" style="padding: 5px;" >
					<label>SEASON :</label>
							<select name="season" id="season_code" class="form-control" required="required">
								<option value="SS">SS</option>
								<option value="AW">AW</option>
							</select>
						
							<select name="season_year" id="season_year"  class="form-control" required="required">
								<?php
								$cy = date("y");
								$i = date("y") - 2;
								$j = date("y") + 3;
								for ($i; $i < ($j); $i++) {
								echo '<option value="'.$i.'"';
								if ($cy == $i) echo "Selected";
								echo '>'.$i.'</option>';
								}
								?>
							</select>
						<label>
						APEX SALES PART
						</label>
							<input type="text" name="apex_sales_part" id="apex_sales_part" class="form-control">
						<input type="submit" value="SEARCH" class="button">

					</div>
					</div>
					</div>
					<div class="col-md-10">
						<div class="widget">
							<div class="widget-title">
							</div>
							<div class="padded">

						<table class="table table-bordered table-condensed">
							<thead>
								<th>COST SPEC</th>
								<th>APEX SALES PART</th>
								<th>LAST</th>

								<th>LEATHER-1</th>
								<th>LEATHER-2</th>
								<th>LEATHER-3</th>
								<th>LEATHER-4</th>
								<th>LINING-1</th>
								<th>LINING-2</th>
								<th>SEASON</th>
								<th colspan="2">ACTION</th>
							</thead>
							<tbody>
								<?php
								while (odbc_fetch_row($r)) {
									$costing_stage=odbc_result($r, "costing_stage");
									echo '
										<tr>
											<td><a class="btn btn-warning btn-sm" href="costing/cost_sheet_excel_v2.php?m=cost_spec_print&cost_spec_no='.odbc_result($r,"cost_spec_no").'" target="_BLANK"><i class="fa fa-file-excel-o"></i> '.odbc_result($r,"cost_spec_no").'</a></td>
											<td>'.odbc_result($r,"apex_sales_part").'</td>
											<td>'.odbc_result($r,"last").'</td>
											
											<td>'.odbc_result($r,"LEATHER-1").'</td>
											<td>'.odbc_result($r,"LEATHER-2").'</td>
											<td>'.odbc_result($r,"LEATHER-3").'</td>
											<td>'.odbc_result($r,"LEATHER-4").'</td>
											<td>'.odbc_result($r,"LINING-1").'</td>
											<td>'.odbc_result($r,"LINING-2").'</td>

											<td>'.odbc_result($r,"season").odbc_result($r,"season_year").'</td>
											<td class="edit_sheet">';
											if($costing_stage==""){
											echo '<a class="btn btn-primary btn-sm" href="home_costing.php?m=cost_spec_edit&cost_spec_no='.odbc_result($r,"cost_spec_no").'"><i class="fa fa-edit"></i></a>';
										}	

										echo '</td>
										
										<td class="costing_stage">';

											if($costing_stage==""){
												echo '<button type="button" class="btn btn-success btn-sm stage_btn" id="'.odbc_result($r,"cost_spec_no").'" ><i class="fa fa-send-o"></i></button>';

											}else{
												echo $costing_stage;
											}

										echo '</td></tr>
									';
								}

								//<td><a class="btn btn-warning" href="costing/cost_sheet_excel.php?m=cost_spec_print&cost_spec_no='.odbc_result($r,"cost_spec_no").'">Excel</a></td>
								?>
							</tbody>
						</table>
					</div>
				</div>

					</div>
						
					</div>
				</div>
			</div>
		</div>
	</div>
	</form>


	<script type="text/javascript">
	$("document").ready(function(){

		$("body").on("click",".stage_btn",function(){
			var id=$(this).attr("id");
			var btn=$(this);
			$.ajax({
				url:"costing/cost_sheet.php",
				data:{"token":"costing_spec_status_update",id:id,costing_stage:"Released"},
				beforeSend:function(){
					btn.html('<i class="fa fa-spinner fa-spin"></i> working..');
				},
				success:function(result){
					if(result==1){
						btn.closest("tr").find(".costing_stage").html("Released");
						btn.closest("tr").find(".edit_sheet").html("");
					}else{
						btn.html('Release');
					}
				}

			})
		})
		
	})
</script>


<?php
}

function cost_spec_edit(){
	include "admin/connection.php";

	$cost_spec_no=$_GET["cost_spec_no"];

	$sql="SELECT  [sl]
      ,[cost_spec_no]
      ,[apex_sales_part]
      ,[last]
      ,ltrim(rtrim([element_section]))[element_section]
      ,[element]
      ,[material]
      ,[materialdesc]
      ,[quantity]
      ,[uom]
      ,[supplier]
      ,[unit_price]
      ,[shipment_mode]
      ,[landed_cost]
      ,[cost]
      ,[season]
      ,[season_year]
      ,[entry_date]
      ,[user_id]

  FROM  [tbl_cost_spec_dtls] WHERE cost_spec_no=$cost_spec_no
  ORDER BY  [element_section]
      ,sl";

	$r=odbc_exec($conn_db, $sql);

	$m=odbc_exec($conn_db, "SELECT * FROM tbl_cost_spec WHERE  cost_spec_no=$cost_spec_no");


	$apex_sales_part=odbc_result($m,"apex_sales_part");
	$last=odbc_result($m,"last");
	$season=odbc_result($m,"season");
	$season_year=odbc_result($m,"season_year");

	$conversion_factor=odbc_result($m,"conversion_factor");
	$dm_cost_usd=odbc_result($m,"dm_cost_usd");
	$dm_cost_eur=odbc_result($m,"dm_cost_eur");
	$dm_cost_per=odbc_result($m,"dm_cost_per");
	$reject_percent=odbc_result($m,"reject_percent");
	$reject_usd=odbc_result($m,"reject_usd");
	$reject_eur=odbc_result($m,"reject_eur");
	$reject_per=odbc_result($m,"reject_per");
	$development_cost_usd=odbc_result($m,"development_cost_usd");
	$development_cost_eur=odbc_result($m,"development_cost_eur");
	$development_cost_per=odbc_result($m,"development_cost_per");
	$overhead_usd=odbc_result($m,"overhead_usd");
	$overhead_eur=odbc_result($m,"overhead_eur");
	$overhead_per=odbc_result($m,"overhead_per");
	$total_prod_cost_usd=odbc_result($m,"total_prod_cost_usd");
	$total_prod_cost_eur=odbc_result($m,"total_prod_cost_eur");
	$total_prod_cost_per=odbc_result($m,"total_prod_cost_per");
	$margin_percent=odbc_result($m,"margin_percent");
	$margin_usd=odbc_result($m,"margin_usd");
	$margin_eur=odbc_result($m,"margin_eur");
	$margin_per=odbc_result($m,"margin_per");
	$net_price_usd=odbc_result($m,"net_price_usd");
	$net_price_eur=odbc_result($m,"net_price_eur");
	$net_price_per=odbc_result($m,"net_price_per");
	$royality_percent=odbc_result($m,"royality_percent");
	$royality_usd=odbc_result($m,"royality_usd");
	$royality_eur=odbc_result($m,"royality_eur");
	$royality_per=odbc_result($m,"royality_per");
	$ncd_percent=odbc_result($m,"ncd_percent");
	$ncd_usd=odbc_result($m,"ncd_usd");
	$ncd_eur=odbc_result($m,"ncd_eur");
	$ncd_per=odbc_result($m,"ncd_per");
	$lc_int_percent=odbc_result($m,"lc_int_percent");

	if($lc_int_percent=="")
		$lc_int_percent=0;


	$lc_int_usd=odbc_result($m,"lc_int_usd");
	$lc_int_eur=odbc_result($m,"lc_int_eur");
	$lc_int_per=odbc_result($m,"lc_int_per");

	$ild_cost_percent=odbc_result($m,"ild_cost_percent");
	if($ild_cost_percent=="")
		$ild_cost_percent=0;

	$ild_cost_usd=odbc_result($m,"ild_cost_usd");
	$ild_cost_eur=odbc_result($m,"ild_cost_eur");
	$ild_cost_per=odbc_result($m,"ild_cost_per");


	$price_usd=odbc_result($m,"price_usd");
	$price_eur=odbc_result($m,"price_eur");
	$price_per=odbc_result($m,"price_per");



	$forwarding_per=0;
	

	$forwarding_usd=odbc_result($m,"forwarding_usd");	
	$forwarding_eur=odbc_result($m,"forwarding_eur");	
	$price_with_forwarding_usd=odbc_result($m,"price_with_forwarding_usd");	
	$price_with_forwarding_eur=

	$purpose_of_costing=odbc_result($m,"purpose_of_costing");	
	$purpose_note=odbc_result($m,"purpose_note");

	$material_change=odbc_result($m,"material_change");
	$price_change=	odbc_result($m,"price_change");

	


	?>

	
	<form method="post" action="home_costing.php">
	<input type="hidden" name="sql" value="cost_sheet_edit_submit">
	<input type="hidden" name="user_from_id" value="<?php echo uniqid("abid");?>">
	<input type="hidden" name="cost_spec_no" value="<?php echo $cost_spec_no;?>">




	<div class="sidebar">
		<ul>
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li><a href="home.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>
			<li class="text-center">
				<button type="submit" class="btn btn-link"><i class="fa fa-save fa-2x"></i> </button>
			</li>
			
			<li><div style="color:#ACACAC; text-align:center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<div style="padding:1px;"><h4>Edit</h4></div>
			</div>
			<div class="container-fluid">

			

					<div class="col-md-12">
			
						<div class="panel panel-default">
							<div class="panel-heading">
								<strong> Article : </strong><input type="hidden" name="apex_sales_part" id="apex_sales_part" value="<?php echo $apex_sales_part; ?>"> <?php echo $apex_sales_part; ?>
								<strong>Last :</strong> <input type="hidden" name="last" value="<?php echo $last; ?>"> <?php echo $last; ?>
							
							Season 
								<?php echo $season.$season_year;?>
								<input type="hidden" name="season" id="season" value="<?php echo $season;?>">
								<input type="hidden" name="season_year" id="season_year" value="<?php echo $season_year;?>">


								<div class="pull-right">Purpose of cost sheet 
									<select class="input-small" required="required" name="purpose_of_costing" id="purpose_of_costing">
										<?php echo '<option>'.$purpose_of_costing.'</option>';?>
										<option>Season</option>
										<option>Customer</option>
										<option>Fair</option>
										<option>MD</option>
									</select>
									
									<div class="autocomplete" style="width:300px;">
									    <input id="purpose_note" type="text" name="purpose_note" placeholder="note"  value="<?php echo $purpose_note;?>">
									  </div>

									<input type="checkbox" name="material_change" id="material_change" <?php echo ($material_change=="YES"?"checked":"");?>> Material Change
									<input type="checkbox" name="price_change" id="price_change" <?php echo ($price_change=="YES"?"checked":"");?>> Price Change


								
								</div>
							</div>
							<div class="panel-body">

								
								
									<?php

									// BOM info
									$section_list="";
									$section="";
									$secton_color="";
									$body_data="";

									$x=0;

									$colors=["#f8bbd0","#ffcdd2","#d1c4e9","#bbdefb","#b3e5fc"];

									$thead='<thead>
											<tr>
												<th>Element</th>
												<th colspan=2>PART</th>
												<th>UoM</th>
												<th>Consum</th>
												<th>Supplier</th>
												<th>Unit Price</th>
												<th>Shipment</th>
												<th>Ship Cost</th>
												<th>Value</th>
											</tr>
										</thead>';
									

									while (odbc_fetch_row($r)) {
										$active='';
										if($x==0){
											$active='active in';
										}
										
											$x++;
											
										$style='style="color:red;"';
										if(odbc_result($r,"ELEMENT")=="COMMON")
											$style='style="color:blue;"';

										if($section==""){
											$section=odbc_result($r, "ELEMENT_SECTION");
											

											$section_list.=' <li class="'.$active.'"> <a href="#'.$section.'" data-toggle="tab" >'.$section.'</a></li>';
												
											$body_data.='<div role="tabpanel" class="tab-pane fade '.$active.' " id="'.$section.'"><table class="table table-bordered table-condensed">'.$thead;
											

										}else if(odbc_result($r, "ELEMENT_SECTION")<>$section){
												$section=odbc_result($r, "ELEMENT_SECTION");
												
												
												$section_list.=' <li> <a href="#'.$section.'" data-toggle="tab" >'.$section.'</a></li>';
												
												$body_data.='</table></div><div role="tabpanel" class="tab-pane fade" id="'.$section.'"><table class="table table-bordered table-condensed">'.$thead;
											}

											$body_data.='<tr>
											<th><input type="hidden" name="element_section[]" value="'.$section.'">
											<input type="hidden" name="ELEMENT[]" value="'.odbc_result($r,"ELEMENT").'"><string>'.odbc_result($r,"ELEMENT").'</strong></th>';
											if(odbc_result($r,"ELEMENT")=="COMMON"){
											$body_data.='<td '.$style.'><input type="text" class="material" name="material[]" value="'.odbc_result($r,"material").'" readony></td>
											<td '.$style.'><input type="text" name="materialdesc[]" value="'.odbc_result($r,"materialdesc").'"  readony></td>';
											}else{

											$body_data.='<td '.$style.'><input type="text" class="material" name="material[]" id="material_'.$x.'" value="'.odbc_result($r,"material").'"  readonly="readonly"></td>
											<td '.$style.'><input type="text" class="materialdesc" name="materialdesc[]" id="materialdesc_'.$x.'" value="'.odbc_result($r,"materialdesc").'"  readonly="readonly"></td>';
											}
											

											$body_data.='<td><input type="hidden" name="uom[]" value="'.odbc_result($r,"uom").'">'.odbc_result($r,"uom").'</td>
											<td><input type="number" class="input-mini QUANTITY" step="0.001" name="QUANTITY[]" readonly value="'.round(odbc_result($r,"QUANTITY"),5).'"></td>';
											if(odbc_result($r,"ELEMENT")=="COMMON"){
												$body_data.='<td><input type="text" class="form-control" name="supplier[]" id="supplier'.$x.'" value="" readonly="readonly"></td>
												<td><input type="text" class="input-mini unit_price" name="unit_price[]" readonly id="unit_price'.$x.'" value="'.round(odbc_result($r,"UNIT_PRICE"),5).'"></td>';
											}else{
												$body_data.='<td><input type="text" class="form-control supplier" value="'.odbc_result($r,"supplier").'" name="supplier[]" id="supplier'.$x.'" ></td>
												<td><input type="text" class="input-mini unit_price" name="unit_price[]"  id="unit_price'.$x.'" value="'.round(odbc_result($r,"UNIT_PRICE"),5).'"  readonly="readonly"></td>';
											}
											
											$body_data.='<td><input type="text" class="form-control" name="shipment_mode[]" id="shipment_mode'.$x.'" value="'.odbc_result($r,"shipment_mode").'" readonly="readonly"></td>';


											if(odbc_result($r,"ELEMENT")=="COMMON"){

												$body_data.='<td><input type="text" class="input-mini landed_cost" name="landed_cost[]"  id="landed_cost'.$x.'" value="'.round(odbc_result($r, "landed_cost"),5).'" readonly></td>';

												
											}else{

												$body_data.='<td><input type="text" class="input-mini landed_cost" name="landed_cost[]"  id="landed_cost'.$x.'" value="'.round(odbc_result($r, "landed_cost"),5).'"></td>';
											}

											
											$body_data.='<td><input type="text" class="input-mini value" name="value[]" value="'.round(odbc_result($r,"COST"),5).'" readonly></td>

											</tr>';

									} // while end

									$body_data.='</table></div>';
						
									?>

									<div role="tabpanel">
			                            <ul class="nav nav-tabs" role="tablist">
			                            	<?php echo $section_list;?>
			                            	<li>
			                            		<a href="#tabSummary" data-toggle="tab" >SUMMARY</a>

			                            	</li>

			                            	<li class="pull-right">
			                            		<input type="checkbox" id="create_copy" name="create_copy"> Create Copy
			                            		

			                            	</li>
			                        	</ul>
			                        </div>

			                         <div class="tab-content">
	                            		<?php echo $body_data;?>


	                            		<div role="tabpanel" class="tab-pane fade" id="tabSummary">

	                            			<div class="row">
	                            				<div class="col-md-6">
	                            			
	                            			<table>
	                            				<tr>
	                            					<td colspan="2">Conversion Factor</td>
	                            					<td  colspan="3">
	                            						<input type="text" class="form-control summary_cal" name="conversion_factor" id="conversion_factor" value="<?php echo $conversion_factor;?>">
	                            					</td>
	                            				</tr>
	                            				
	                            				<tr>
	                            					<th>Desc</th>
	                            					<th></th>
	                            					<th>USD</th>
	                            					<th>EUR</th>
	                            					<th>%</th>
	                            				</tr>
	                            				<tr>
	                            					<td>Direct Material Cost</td>
	                            					<td></td>
	                            					<td><input type="text" class="input-mini c_usd" id="dm_cost_usd" name="dm_cost_usd" value="<?php echo $dm_cost_usd;?>"></td>
	                            					<td><input type="text" class="input-mini c_eur" id="dm_cost_eur" name="dm_cost_eur"  value="<?php echo $dm_cost_eur;?>"></td>
	                            					<td><input type="text" class="input-mini c_per" id="dm_cost_per" name="dm_cost_per"  value="<?php echo $dm_cost_per;?>"></td>
	                            				</tr>

	                            				<tr>
	                            					<td>Reject %</td>
	                            					<td><input type="text" class="input-mini" id="reject_percent" value="<?php echo $reject_percent;?>" name="reject_percent"></td>
	                            					<td><input type="text" class="input-mini c_usd" id="reject_usd" name="reject_usd"  value="<?php echo $reject_usd;?>"></td>
	                            					<td><input type="text" class="input-mini c_eur" id="reject_eur" name="reject_eur" value="<?php echo $reject_eur;?>"></td>
	                            					<td><input type="text" class="input-mini c_per" id="reject_per" name="reject_per"  value="<?php echo $reject_per;?>"></td>
	                            				</tr>

	                            				<tr>
	                            					<td>Tooling Cost</td>
	                            					<td></td>
	                            					<td><input type="text" class="input-mini c_usd" id="development_cost_usd" name="development_cost_usd" value="<?php echo $development_cost_usd;?>"></td>
	                            					<td><input type="text" class="input-mini c_eur" id="development_cost_eur" name="development_cost_eur"  value="<?php echo $development_cost_eur;?>"></td>
	                            					<td><input type="text" class="input-mini c_per" id="development_cost_per" name="development_cost_per"  value="<?php echo $development_cost_per;?>"></td>
	                            				</tr>

	                            				<tr>
	                            					<td>Overhead Cost</td>
	                            					<td></td>
	                            					<td><input type="text" class="input-mini c_usd" id="overhead_usd" name="overhead_usd" value="<?php echo $overhead_usd;?>"></td>
	                            					<td><input type="text" class="input-mini c_eur" id="overhead_eur" name="overhead_eur"  value="<?php echo $overhead_eur;?>"></td>
	                            					<td><input type="text" class="input-mini c_per" id="overhead_per" name="overhead_per"  value="<?php echo $overhead_per;?>"></td>
	                            				</tr>
	                            				
	                            				<tr>
	                            					<th>Total EX Fac Pro</th>
	                            					<td></td>
	                            					<td><input type="text" class="input-mini c_usd" id="total_prod_cost_usd" name="total_prod_cost_usd"  value="<?php echo $total_prod_cost_usd;?>"></td>
	                            					<td><input type="text" class="input-mini c_eur" id="total_prod_cost_eur" name="total_prod_cost_eur"  value="<?php echo $total_prod_cost_eur;?>"></td>
	                            					<td><input type="text" class="input-mini c_per" id="total_prod_cost_per" name="total_prod_cost_per"  value="<?php echo $total_prod_cost_per;?>"></td>
	                            				</tr>
	                            				
	                            				<tr>
	                            					<td>Margin</td>
	                            					<td><input type="text" class="input-mini" id="margin_percent" value="<?php echo $margin_percent;?>" name="margin_percent"></td>
	                            					<td><input type="text" class="input-mini c_usd" id="margin_usd" name="margin_usd"  value="<?php echo $margin_usd;?>"></td>
	                            					<td><input type="text" class="input-mini c_eur" id="margin_eur" name="margin_eur"  value="<?php echo $margin_eur;?>"></td>
	                            					<td><input type="text" class="input-mini c_per" id="margin_per" name="margin_per"  value="<?php echo $margin_per;?>"></td>
	                            				</tr>
	                            				
	                            				<tr>
	                            					<th>Net Price FOB</th>
	                            					<td></td>
	                            					<td><input type="text" class="input-mini c_usd" id="net_price_usd" name="net_price_usd"  value="<?php echo $net_price_usd;?>"></td>
	                            					<td><input type="text" class="input-mini c_eur" id="net_price_eur" name="net_price_eur"  value="<?php echo $net_price_eur;?>"></td>
	                            					<td><input type="text" class="input-mini c_per" id="net_price_per" name="net_price_per"  value="<?php echo $net_price_per;?>"></td>
	                            				</tr>
	                            				
	                            				<tr>
	                            					<td>Royality</td>
	                            					<td><input type="text" class="input-mini" id="royality_percent" name="royality_percent" value="<?php echo $royality_percent;?>"></td>
	                            					<td><input type="text" class="input-mini c_usd" id="royality_usd" name="royality_usd"  value="<?php echo $royality_usd;?>"></td>
	                            					<td><input type="text" class="input-mini c_eur" id="royality_eur" name="royality_eur"  value="<?php echo $royality_eur;?>"></td>
	                            					<td><input type="text" class="input-mini c_per" id="royality_per" name="royality_per"  value="<?php echo $royality_per;?>"></td>
	                            				</tr>
	                            				
	                            				<tr>
	                            					<td>NCD</td>
	                            					<td><input type="text" class="input-mini" id="ncd_percent" name="ncd_percent" value="<?php echo $ncd_percent;?>" ></td>
	                            					<td><input type="text" class="input-mini c_usd" id="ncd_usd" name="ncd_usd"  value="<?php echo $ncd_usd;?>"></td>
	                            					<td><input type="text" class="input-mini c_eur" id="ncd_eur" name="ncd_eur"  value="<?php echo $ncd_eur;?>"></td>
	                            					<td><input type="text" class="input-mini c_per" id="ncd_per" name="ncd_per"  value="<?php echo $ncd_per;?>"></td>
	                            				</tr>
	                            				
	                            				<tr>
	                            					<td>LC INT</td>
	                            					<td><input type="text" class="input-mini" id="lc_int_percent" value="<?php echo $lc_int_percent;?>" name="lc_int_percent"></td>
	                            					<td><input type="text" class="input-mini c_usd" id="lc_int_usd" name="lc_int_usd"  value="<?php echo $lc_int_usd;?>"></td>
	                            					<td><input type="text" class="input-mini c_eur" id="lc_int_eur" name="lc_int_eur"  value="<?php echo $lc_int_eur;?>"></td>
	                            					<td><input type="text" class="input-mini c_per" id="lc_int_per" name="lc_int_per"  value="<?php echo $lc_int_per;?>"></td>
	                            				</tr>


	                            			
	                            				<tr>
	                            					<td>ILD COST</td>
	                            					<td><input type="text" class="input-mini summary_cal" id="ild_cost_percent" value="<?php echo $ild_cost_percent;?>" name="ild_cost_percent"></td>
	                            					<td><input type="text" class="input-mini c_usd" readonly id="ild_cost_usd"  name="ild_cost_usd" value="<?php echo $ild_cost_usd;?>"></td>
	                            					<td><input type="text" class="input-mini c_eur" readonly id="ild_cost_eur" name="ild_cost_eur" value="<?php echo $ild_cost_eur;?>"></td>
	                            					<td><input type="text" class="input-mini c_per" readonly id="ild_cost_per" name="ild_cost_per" value="<?php echo $ild_cost_per;?>"></td>
	                            				</tr>


												

	                            				<tr>
	                            					<td>PRICE FOB WITHOUT FORWARDING</td>
	                            					<td></td>
	                            					<td><input type="text" class="input-mini c_usd" readonly id="price_usd" name="price_usd" value="<?php echo $price_usd;?>"></td>
	                            					<td><input type="text" class="input-mini c_eur" readonly id="price_eur" name="price_eur" value="<?php echo $price_eur;?>"></td>
	                            					<td><input type="text" class="input-mini c_per" readonly name="price_per" id="price_per" value="<?php echo $price_per;?>"></td>
	                            				</tr>

	                            				<tr>
	                            					<td>FORWARDING COST</td>
	                            					<td></td>
	                            					<td><input type="text" class="input-mini c_usd" readonly id="forwarding_usd" name="forwarding_usd" value="<?php echo $forwarding_usd;?>"></td>
	                            					<td><input type="text" class="input-mini c_eur" readonly id="forwarding_eur" name="forwarding_eur" value="<?php echo $forwarding_eur;?>"></td>
	                            					<td></td>
	                            				</tr>
	                            				<tr>
	                            					<td>PRICE WITH FORWARDING</td>
	                            					<td></td>
	                            					<td><input type="text" class="input-mini c_usd" readonly id="price_with_forwarding_usd" name="price_with_forwarding_usd" value="<?php echo $price_with_forwarding_usd;?>"></td>
	                            					<td><input type="text" class="input-mini c_eur" readonly id="price_with_forwarding_eur" name="price_with_forwarding_eur" value="<?php echo $price_with_forwarding_eur;?>"></td>
	                            					<td></td>
	                            				</tr>
	                            				
	                            				

	                            			</table>



	                            			</div>
	                            				<div class="col-md-6">
	                            					<table >
	                            						<thead>
	                            						<tr>
	                            							<th style="width:20%">Tools</th>
	                            							<th style="width:12%">Quantity</th>
	                            							<th style="width:12%">Price</th>
	                            							<th style="width:12%">Total Cost</th>
	                            							<th style="width:12%">Amortization</th>
	                            							<th style="width:12%">Cost</th>
	                            						</tr>
	                            						</thead>
	                            						<tbody>
	                            							<?php 
	                            							$q="SELECT tc.cost_spec_no,t.tools,isnull(tc.tool_quantity,0) tool_quantity,isnull(tc.tool_price,0) tool_price ,isnull(tc.tool_total_cost,0)tool_total_cost,isnull(tc.amortization,0) amortization,isnull(tc.tool_cost,0)tool_cost FROM 
	                            							tbl_cost_tools t left outer join 
	                            							 tbl_cost_tooling_cost tc on tc.tools=t.tools  and cost_spec_no=$cost_spec_no";

	                            							$t=odbc_exec($conn_db, $q);
	                            							while (odbc_fetch_row($t)) {
	                            								$tools=odbc_result($t,"tools");
	                            								$tool_quantity=odbc_result($t,"tool_quantity");
	                            								$tool_price=odbc_result($t,"tool_price");
	                            								$tool_total_cost=odbc_result($t,"tool_total_cost");
	                            								$amortization=odbc_result($t,"amortization");
	                            								$tool_cost=odbc_result($t,"tool_cost");
	                            								echo '<tr>
	                            								<td><input type="text" class="form-control tools" name="tools[]" value="'.$tools.'"></td>
	                            								<td><input type="text" class="form-control tools" name="tool_quantity[]" value="'.$tool_quantity.'"></td>
	                            								<td><input type="text" class="form-control tools" name="tool_price[]" value="'.$tool_price.'"></td>
	                            								<td><input type="text" class="form-control tools" name="tool_total_cost[]" value="'.$tool_total_cost.'"></td>
	                            								<td><input type="text" class="form-control tools" name="amortization[]" value="'.$amortization.'"></td>
	                            								<td><input type="text" class="form-control tools tool_cost" name="tool_cost[]" value="'.$tool_cost.'"></td>
	                            							</tr>';

	                            							}

															?>

															<tr>
																<th colspan="5">Tooling Cost</th>
																<th id="total_tooling_cost"></th>
															</tr>
	                            							
	                            						</tbody>

	                            					</table>
	                            				</div>
	                            			</div>



	                            		</div>
	                            	</div>
							
							</div>
							<div class="panel-footer text-right">
								
									Total Cost :<span id="total_cost"></span>
									<input type="hidden" name="cost" id="cost"  value="<?php echo $total_cost;?>">
								
							</div>
						</div>
					</form>
					</div>


					<script type="text/javascript">
						$("document").ready(function(){



						$("body").on("change","#purpose_of_costing",function(){
							 var optionSelected = $(this).find("option:selected");
						     var valueSelected  = optionSelected.val();
						     var textSelected   = optionSelected.text();
						     if(textSelected=="Customer"){

						    	$.ajax({
						                url: 'costing/cost_sheet.php',
						                type: "GET",
						                data: { token: 'get_customer_name_list'},
						                
						                success: function (result) {
						                	var obj=$.parseJSON(result);
						                
						                	autocomplete(document.getElementById("purpose_note"), obj);
						                	
						                }
						                });
						     }

						})




							//Tooling cost Start


							 $("#cost_sheet_create").submit(function (event) {

                                var r = confirm("Do you want to Save this Cost Sheet?");
                                if (r == true) {

                                    if ($("#cost").val() == "") {
                                        alert("There no material cost...");
                                        event.preventDefault();
                                    } else {
                                        return;
                                    }
                                }else{
                                	event.preventDefault();
                                }

                            });

	/** Material / Price Change **/

	 /**
							 * Material filed open
							 *
							 **/

							 $("body").on("change","#material_change",function(){

							 	if ($(this).is(':checked')) {
							        
							        if(confirm("Do you want to open material field for change materail?")==true){
							        	$(".material").attr("readonly",false);
							        	$(".materialdesc").attr("readonly",false);

							        }else{
							        
							        	$(".material").attr("readonly",true);
							        	$(".materialdesc").attr("readonly",true);
							        	$(this).attr("checked",false);
							        }

							        
							    }else{
							    	 if(confirm("Do you want to go back?")==true){
							        	$(".material").attr("readonly",true);
							        	$(".materialdesc").attr("readonly",true);
							        	location.reload();
							        }else{
							        	$(".material").attr("readonly",false);
							        	$(".materialdesc").attr("readonly",false);
							        	$(this).attr("checked",true);
							        }
							    }

							 });


							 //Price change 

							 $("body").on("change","#price_change",function(){

							 	if ($(this).is(':checked')) {
							        
							        if(confirm("Do you want to open Price field for change?")==true){
							        	$(".unit_price").attr("readonly",false);
							        	

							        }else{
							        
							        	$(".unit_price").attr("readonly",true);
							        	$(this).attr("checked",false);
							        }

							        
							    }else{
							    	 if(confirm("Do you want to go back?")==true){
							        	$(".unit_price").attr("readonly",true);
							        	location.reload();
							        }else{
							        	$(".material").attr("readonly",false);
							        	$(this).attr("checked",true);
							        }
							    }

							 })


	/** Material / Price change end **/








							 var season_year=$("#season_year").val();
							 var season=$("#season").val();

							
							$("body").on("change","#season",function(){
								season_field_check();
								season_year=$("#season_year").val();
							 	season=$("#season").val();

							});

							$("body").on("change","#season_year",function(){
								season_field_check();

								season_year=$("#season_year").val();
							 	season=$("#season").val();
							});

							/**
								Function: season_field_check
								Deacription: Checking Season Field. If season empty then supplier and mode field will be readonly. Beacuse material price is different from one season to another for a supplier. To get correct price must need select season first.
								Auth: Abid
								Date: 28 Nov, 2019
							**/

							
							function season_field_check(){

								$(".supplier").each(function(i,j){
									var supplier=$(this).val();
									if(supplier!=""){
										$(this).val("");
										$(this).closest("tr").find(".unit_price").val("0");
										$(this).closest("tr").find(".shipment_mode").val("");
										$(this).closest("tr").find(".landed_cost").val("0");
										$(this).closest("tr").find(".value").val("0");
									}
								});
								 

								var apex_sales_part=$("#apex_sales_part").val();
								var season=$("#season").val();
								var season_year=$("#season_year").val();
								if(season!="" && season_year!=""){
									$(".supplier").attr("readonly",false);
									$(".shipment_mode").attr("readonly",false);

									 var dataSource = '<?php echo base64_encode("tbl_cost_spec"); ?>';
									 var condition="apex_sales_part='"+apex_sales_part+"' AND season='"+season+"' AND season_year="+season_year;
									 var message="Cost for "+condition;
									seek_record(dataSource,condition,message);


								}else{
									$(".supplier").attr("readonly","readonly");
									$(".shipment_mode").attr("readonly","readonly");
								}
							}

							//Search Supplier using popup window


							$('body').on('keypress', '.supplier', function (event) {

				                var x = event.which;
				                var material=$(this).closest("tr").find(".material").val();

				                if (x == 32) {

				                    var v2 = $(this).val().trim();

				                    
				                    var field_id = $(this).attr('id');
				                    

				                   var returnfield = "SUPPLIER_NAME+'##'+MODE+'##'+CAST(UNIT_PRICE as nvarchar(20))+'##'+PAYMENT_TYPE+'##'+cast(f_l_cost as nvarchar(20))+'##'+COUNTRY AS SUPPLIER_NAME, UNIT_PRICE";

				                    var dataSource = '<?php echo base64_encode("view_cost_supplier_freight_landed"); ?>';
				                   var ConditioN = " PART_NO='"+material+"' AND UPPER(SUPPLIER_NAME)  like UPPER('" + v2 + "%') AND season='"+season+"' AND season_year="+season_year+" order by supplier_name";

				             

				                    search_helper_ifs(dataSource, ConditioN, returnfield, field_id);
				                    $('#search_val').show();

				                    return false;
				                }


				            });


							//Pull Supplier wise material Price on blur

				            $('body').on('blur', '.supplier', function (event) {
				                var PART_NO=$(this).closest("tr").find(".material").val();
				                var id =$(this).attr("id");
				                var supplierinfo = $(this).val();

				                var res = supplierinfo.split("##");
				                if(res.length>1){

				                	$(this).val(res[0]);
				                	$(this).closest("tr").find(".unit_price").val(res[2]);
				                	$(this).closest("tr").find(".shipment_mode").val(res[1]);
				                	$(this).closest("tr").find(".landed_cost").val(res[4]);

				                	value_calculation(id);

				                }

				            });

				            $("body").on("change",".material",function(event){

				            		$(this).closest("tr").find(".supplier").val("");
				            		$(this).closest("tr").find(".unit_price").val("0");
				                	$(this).closest("tr").find(".shipment_mode").val("");
				                	$(this).closest("tr").find(".landed_cost").val("0");
				            })


				            $("body").on("change",".materialdesc",function(event){

				            
				            		$(this).closest("tr").find(".supplier").val("");
				            		$(this).closest("tr").find(".unit_price").val("0");
				                	$(this).closest("tr").find(".shipment_mode").val("");
				                	$(this).closest("tr").find(".landed_cost").val("0");
				            })

				           // get_single_supplier();


				            function get_single_supplier(){

				            	$(".material").each(function(i,j){

				            	var mThis=$(this);
				            	var PARTNO=$(this).val().trim();

				            	var dataSource = '<?php echo base64_encode("view_cost_supplier_freight_landed"); ?>';

				            	var returnfield = "count(PART_NO) PART_NO_COUNT";

				                var condition = " PART_NO='"+PARTNO+"' AND season='"+season+"' AND season_year="+season_year+" ";


				            	$.ajax({
				                        url: 'ajax_search_ifs.php',
				                        type: "POST",
				                        data: {source: dataSource, condition: condition, returnfieldval: returnfield, token: 'ajax_ReturnField_Value'},
				                        success: function (result) {
				                        		
				                        		if(result==1){

				                        			supplier_price_mode_set(mThis,dataSource,condition);
				                        		}
				                        		
				                        	}
				                        });

				                  });

				            }

				            function supplier_price_mode_set(mThis,dataSource,condition){


                        			var returnfield = "SUPPLIER_NAME+'##'+MODE+'##'+CAST(UNIT_PRICE as nvarchar(20))+'##'+PAYMENT_TYPE+'##'+cast(f_l_cost as nvarchar(20))+'##'+COUNTRY AS SUPPLIER_NAME, UNIT_PRICE";
                        			$.ajax({
				                        url: 'ajax_search_ifs.php',
				                        type: "POST",
				                        data: {source: dataSource, condition: condition, returnfieldval: returnfield, token: 'ajax_ReturnField_Value'},
				                        success: function (data) {

						                    if(data!=""){
					                        	var id =mThis.attr("id");
								              
								                var res = data.split("##");
									                if(res.length>1){

									                	
									                	mThis.closest("tr").find(".supplier").val(res[0]);
									                	mThis.closest("tr").find(".unit_price").val(res[2]);
									                	mThis.closest("tr").find(".shipment_mode").val(res[1]);
									                	mThis.closest("tr").find(".landed_cost").val(res[4]);

									                	value_calculation(id);

									                }
									            }

					                        }
					                    });

				            }


				            $("body").on("change",".unit_price",function(){
				            	var id =$(this).attr("id");
				            	value_calculation(id);
				            })

 							$("body").on("change",".landed_cost",function(){
				            	var id =$(this).attr("id");
				            	value_calculation(id);
				            })

				             $('body').on('keypress', '.material', function (event) {

				                var x = event.which;

				                if (x == 32) {

				                    var n1 = $('#apex_sales_part').attr('name');
				                    var v1 = $('#apex_sales_part').val();
				                    var v2 = $(this).val().trim();

				                    var returnfield = "PART_NO,DESCRIPTION";

				                    var field_id = $(this).attr('id');
				                    var dataSource = '<?php echo base64_encode("material_list"); ?>';
				                    var condition = "  UPPER(PART_NO)  like UPPER('" + v2 + "%')";

				                    search_helper_ifs(dataSource, condition, returnfield, field_id);
				                    $('#search_val').show();

				                    return false;
				                }

				            });



				            $('body').on('blur', '.material', function (event) {
				                var des_id = $(this).attr('id').split("_", 2);
				                var materialdesc_id = "materialdesc_" + des_id[1];
				                var uom_id = "um" + des_id[1];
				                var new_val = $(this).val();
				                var dataSource = '<?php echo base64_encode("material_list"); ?>';

				                ajax_ReturnField_Value_ifs(dataSource, "PART_NO='" + new_val + "'", "DESCRIPTION", materialdesc_id);
				                ajax_ReturnField_Value_ifs(dataSource, "PART_NO='" + new_val + "'", "UNIT_MEAS", uom_id);

				            });

				             $('body').on('keypress', '.materialdesc', function (event) {

				                var x = event.which;

				                if (x == 32) {

				                    var v2 = $(this).val().trim();

				                    var returnfield = "DESCRIPTION,PART_NO";

				                    var field_id = $(this).attr('id');
				                    var dataSource = '<?php echo base64_encode("material_list"); ?>';
				                    var condition = "  UPPER(DESCRIPTION)  like UPPER('%" + v2 + "%')";

				                    search_helper_ifs(dataSource, condition, returnfield, field_id);
				                    $('#search_val').show();

				                    return false;
				                }



				                //ajax_ReturnField_Value_ifs(source,condition,returnfield,fid);

				            });

				            $('body').on('blur', '.materialdesc', function (event) {
				                var mat_id = $(this).attr('id').split("_", 2);
				                var materiald_id = "material_" + mat_id[1];
				                var uom_id = "um" + mat_id[1];
				                var new_val = $(this).val();
				                var dataSource = '<?php echo base64_encode("material_list"); ?>';

				                ajax_ReturnField_Value_ifs(dataSource, "DESCRIPTION='" + new_val + "'", "PART_NO", materiald_id);
				                ajax_ReturnField_Value_ifs(dataSource, "DESCRIPTION='" + new_val + "'", "UNIT_MEAS", uom_id);
				            });





				            function ajax_ReturnField_Value_ifs(source, condition, returnfield, fid) {

				                $(function () {
				                    $.ajax({
				                        url: 'ajax_search_ifs.php',
				                        type: "POST",
				                        data: {source: source, condition: condition, returnfieldval: returnfield, token: 'ajax_ReturnField_Value'},
				                        beforeSend: function () {

				                            var rtnval = "Searching....";
				                            $('#' + fid).val("");
				                            $('#' + fid).val(rtnval);
				                        },
				                        success: function (result) {
				                            $('#' + fid).val("");
				                            $('#' + fid).val(result);

				                            value_calculation(fid);

				                        }

				                    });
				                });

				            }

				            /**
				            	Function: value_calculation
				            	Description: Row wise Cost calculation for a material
				            	Params: F_ID (ID of a field based on it value will be calculated for a materual)
				            **/

				            function value_calculation(f_ID){
				            	var QUANTITY=$('#'+f_ID).closest("tr").find(".QUANTITY").val();
				            	var unit_price=$('#'+f_ID).closest("tr").find(".unit_price").val();
				            	var landed_cost=$('#'+f_ID).closest("tr").find(".landed_cost").val();

				            	var element=$('#'+f_ID).closest("tr").find(".ELEMENT").val();
				            	if(element!="COMMON"){
					            	var price=parseFloat(QUANTITY)*parseFloat(unit_price);
					            	var cost=parseFloat(QUANTITY)*parseFloat(landed_cost);
					            	var value=price+cost;

					            	if (isNaN(value)) value = 0;
					            	
					            	$('#'+f_ID).closest("tr").find(".value").val(value);
					            }

				            	total_cost_cal();

				            }


				            							//Tooling Cost Start
							var total_tool_cost=0;

							$("body").on("change",".tools",function(){
								tooling_cost();

								total_cost_cal();

							})

							function tooling_cost(){

								total_tool_cost=0;

								$(".tool_cost").each(function(){

									var toolCost=$(this).val();
									total_tool_cost=total_tool_cost+parseFloat(toolCost);

								});

								$("#total_tooling_cost").html(total_tool_cost);
								$("#development_cost_usd").val(total_tool_cost);

								
						}

							tooling_cost();



				            /**
				            Class: MaterialCost
				            Description: Calculate all value for all material and return summary of the value.
				            Auth: Abid
				            Date: 1 Dec, 2019
				            **/

				            class MaterialCost {
							  constructor(cost) {
							    this.value = cost;
							  }
							  cost() {
							  	var total_cost=0;
							  	
							  	$(".value").each(function(i,j){
				            		var v=$(this).val();
				            		var vs=parseFloat(v);
				            		if (isNaN(vs) || vs=="") 
				            			vs = 0;

				            	
				            		total_cost +=vs;
				            	});
							    return round(total_cost, 5);
							  }
							}



							total_cost_cal();


				            function total_cost_cal(){
				            	
				            	materialCost = new MaterialCost("value");

				            	$("#total_cost").html(materialCost.cost());
				            	$("#cost").val(materialCost.cost());
				            	$("#dm_cost_usd").val(materialCost.cost());

				            	reject_calc();

				            }

				          
 						


				             $("body").on("change",".summary_cal",function(){
				            	
				            	total_cost_cal();
				            })


				            function reject_calc(){
				            	var dm_cost=$("#dm_cost_usd").val();
				            	var reject_percent=$("#reject_percent").val();
				            	var rejection=0;
				            	var rp=parseFloat(reject_percent);
				            		if (isNaN(rp) || rp=="") 
				            			rp = 0;

				            		if(rp>0)
				            		rejection=dm_cost*(rp/100)

				            	$("#reject_usd").val(rejection);

				            	total_ex_fac_prod_cal();

				            }

				            function total_ex_fac_prod_cal(){
				            	var dm=$("#dm_cost_usd").val();
				            	var reject=$("#reject_usd").val();
				            	var dev=$("#development_cost_usd").val();
				            	var ov=$("#overhead_usd").val();
				            	var total_ex=parseFloat(dm)+parseFloat(reject)+parseFloat(dev)+parseFloat(ov);

				            	$("#total_prod_cost_usd").val(total_ex);

				            	sales_price_calc();

				            }

				           

				            function sales_price_calc(){
				            	var total_ex=	parseFloat($("#total_prod_cost_usd").val());
				            	/*var net_price_usd=parseFloat($("#net_price_usd").val());
				            	var royality_usd=parseFloat($("#royality_usd").val());
				            	var ncd_usd=parseFloat($("#ncd_usd").val());
				            	var lc_int_usd=parseFloat($("#lc_int_usd").val());*/

				            	var mp=$("#margin_percent").val();
				            	var cmp=parseFloat(mp);
				            	if (isNaN(cmp) || cmp=="") 
				            			cmp = 0;

				            	var roy=$("#royality_percent").val();
				            	var Roy=parseFloat(roy);
				            	if (isNaN(Roy) || Roy=="") 
				            			Roy = 0;

				            	var lc_int=$("#lc_int_percent").val();
				            	var LC_int=parseFloat(lc_int);
				            	if (isNaN(LC_int) || LC_int=="") 
				            			LC_int = 0;

				            	var ncd=$("#ncd_percent").val();
				            	var NCD=parseFloat(ncd);
				            	if (isNaN(NCD) || NCD=="") 
				            			NCD = 0;

				            	var ildcost=$("#ild_cost_percent").val();
				            	var ild_cost=parseFloat(ildcost);
				            	if (isNaN(ild_cost) || ild_cost=="") 
				            			ild_cost = 0;

				            	var price_usd=(total_ex/(1-((cmp+Roy+LC_int+NCD+ild_cost)/100)));
				            	

				            	$("#price_usd").val(price_usd);

				            	margin_calc();

				            	percent_calc();

							 	conver_cal();

				            }

				             function margin_calc(){

				            	var mp=$("#margin_percent").val();
				            	var cmp=parseFloat(mp);
				            	if (isNaN(cmp) || cmp=="") 
				            			cmp = 0;

				            	var price_usd=	parseFloat($("#price_usd").val());

				            	var margin_usd= (price_usd*(cmp/100));

				            	$("#margin_usd").val(margin_usd);
				            	

				            	
				            	var roy=$("#royality_percent").val();
				            	var Roy=parseFloat(roy);
				            	if (isNaN(Roy) || Roy=="") 
				            			Roy = 0;
				            
				            	var price_usd=	parseFloat($("#price_usd").val());

				            	var royality_usd= (price_usd*(Roy/100));
				            	$("#royality_usd").val(royality_usd);

				          
								var ncd=$("#ncd_percent").val();
				            	var NCD=parseFloat(ncd);
				            	if (isNaN(NCD) || NCD=="") 
				            			NCD = 0;
				            
				            	var price_usd=	parseFloat($("#price_usd").val());

				            	var ncd_usd= (price_usd*(NCD/100));
				            	$("#ncd_usd").val(ncd_usd);


								var lc_int=$("#lc_int_percent").val();
				            	var LC_int=parseFloat(lc_int);
				            	if (isNaN(LC_int) || LC_int=="") 
				            			LC_int = 0;
				            
				            	
				            	var price_usd=	parseFloat($("#price_usd").val());

				            	var lc_int_usd= (price_usd*(LC_int/100));
				            	$("#lc_int_usd").val(lc_int_usd);

								
								var ildcost=$("#ild_cost_percent").val();
				            	var ild_cost=parseFloat(ildcost);
				            	if (isNaN(ild_cost) || ild_cost=="") 
				            			ild_cost = 0;


								var ild_cost_usd= (price_usd*(ild_cost/100));
				            	$("#ild_cost_usd").val(ild_cost_usd);

				            	var forwarding_usd =parseFloat($("#forwarding_usd").val());
				            	var price_forwarding_usd=price_usd+forwarding_usd;
				            	$("#price_with_forwarding_usd").val(price_forwarding_usd);


				            }


				              function conver_cal(){
				            	var conv_fact=$("#conversion_factor").val();
				            	$(".c_usd").each(function(){
				            		var c_usd=$(this).val();

				            		
				            		var us=parseFloat(c_usd);
				            		if (isNaN(us) || us=="") 
				            			us = 0;

				            		$(this).val(round(us,3));
				            		var c_eur=round(us/conv_fact,3);
				            		$(this).closest("tr").find(".c_eur").val(c_eur);
				            	});


				            }

				            function percent_calc(){

				            	var Price_USD=parseFloat($("#price_usd").val());

				            	var price_usd=parseFloat(Price_USD);
				            		if (isNaN(price_usd) || price_usd=="") 
				            			price_usd = 0;

				            	var dm_cost_usd=parseFloat($("#dm_cost_usd").val());
				            	var dm_cost_per=round((100*(dm_cost_usd/price_usd)),2);
				            	$("#dm_cost_per").val(dm_cost_per);

				            	var reject_usd =parseFloat($("#reject_usd").val());
				            	var reject_per=round(((reject_usd/dm_cost_usd)*100),2);
				            	$("#reject_per").val(reject_per);


				            	var development_cost_usd =parseFloat($("#development_cost_usd").val());
				            	var development_cost_per=round((100*(development_cost_usd/price_usd)),2);
				            	$("#development_cost_per").val(development_cost_per);

				            	var overhead_usd =parseFloat($("#overhead_usd").val());
				            	var overhead_per=round((100*(overhead_usd/price_usd)),2);
				            	$("#overhead_per").val(overhead_per);

				            	var total_prod_cost_usd =parseFloat($("#total_prod_cost_usd").val());
				            	var total_prod_cost_per=round((100*(total_prod_cost_usd/price_usd)),2);
				            	$("#total_prod_cost_per").val(total_prod_cost_per);

				            	var margin_usd =parseFloat($("#margin_usd").val());
				            	var margin_per=round((100*(margin_usd/price_usd)),2);
				            	$("#margin_per").val(margin_per);

				            	

				            	var royality_usd =parseFloat($("#royality_usd").val());
				            	var royality_per=round((100*(royality_usd/price_usd)),2);
				            	$("#royality_per").val(royality_per);

				            	var ncd_usd =parseFloat($("#ncd_usd").val());
				            	var ncd_per=round((100*(ncd_usd/price_usd)),2);
				            	$("#ncd_per").val(ncd_per);

				            	var lc_int_usd =parseFloat($("#lc_int_usd").val());
				            	var lc_int_per=round((100*(lc_int_usd/price_usd)),2);
				            	$("#lc_int_per").val(lc_int_per);

				            	var ild_cost_usd =parseFloat($("#ild_cost_usd").val());
				            	var ild_cost_per=$("#ild_cost_percent").val();
				            	// round((100*(ild_cost_usd/price_usd)),2);
				            	$("#ild_cost_per").val(ild_cost_per);
				            	

				            	var price_per=round((100*(price_usd/price_usd)),2);
				            	$("#price_per").val(price_per);



				            	var net_price_usd=price_usd-royality_usd-ncd_usd-lc_int_usd-ild_cost_usd;

				            	$("#net_price_usd").val(net_price_usd);
				            	var net_price_per=round((100*(net_price_usd/price_usd)),2);
				            	$("#net_price_per").val(net_price_per);



				            }


				            


				            function seek_record(source,condition,message=""){
				            	  $(function () {
				            	  	var returnfield="count(*) returnfield";
				                    $.ajax({
				                        url: 'ajax_search_ifs.php',
				                        type: "POST",
				                        data: {source: source, condition: condition, returnfieldval: returnfield, token: 'ajax_ReturnField_Value'},
				                       
				                        success: function (result) {
				                            
				                            if(result>0){
				                            	alert(message+" Already available");
				                            }

				                        }

				                    });
				                });

				            }

						});

						function round(value, decimals) {
						  return Number(Math.round(value+'e'+decimals)+'e-'+decimals);
						}


					</script>


				<?php

}


function cost_sheet_edit_submit(){



if(isset($_POST["create_copy"])){


cost_sheet_create_submit();

}else{

   include('admin/connection.php');

    $user_id = $_SESSION['SESS_MEMBER_ID'];

    if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
        $msg = "Form Already Submitted ";
        message($msg);
        return false;
    endif;
    $_SESSION['prevFormID'] = $_POST['user_from_id'];

    $Return = odbc_autocommit($conn_db, FALSE);



	$ELEMENTS=$_POST["ELEMENT"];

	$cost_spec_no=$_POST["cost_spec_no"];
	$apex_sales_part=$_POST["apex_sales_part"];
	$last=$_POST["last"];
	$season=$_POST["season"];
	$season_year=$_POST["season_year"];
	$total_cost=$_POST["cost"];

	$conversion_factor =$_POST["conversion_factor"];
	$dm_cost_usd =$_POST["dm_cost_usd"];
	$dm_cost_eur =$_POST["dm_cost_eur"];
	$dm_cost_per =$_POST["dm_cost_per"];
	$reject_percent =$_POST["reject_percent"];
	$reject_usd =$_POST["reject_usd"];
	$reject_eur =$_POST["reject_eur"];
	$reject_per =$_POST["reject_per"];
	$development_cost_usd =$_POST["development_cost_usd"];
	$development_cost_eur =$_POST["development_cost_eur"];
	$development_cost_per =$_POST["development_cost_per"];
	$overhead_usd =$_POST["overhead_usd"];
	$overhead_eur =$_POST["overhead_eur"];
	$overhead_per =$_POST["overhead_per"];
	$total_prod_cost_usd =$_POST["total_prod_cost_usd"];
	$total_prod_cost_eur =$_POST["total_prod_cost_eur"];
	$total_prod_cost_per =$_POST["total_prod_cost_per"];
	$margin_percent =$_POST["margin_percent"];
	$margin_usd =$_POST["margin_usd"];
	$margin_eur =$_POST["margin_eur"];
	$margin_per =$_POST["margin_per"];
	$net_price_usd =$_POST["net_price_usd"];
	$net_price_eur =$_POST["net_price_eur"];
	$net_price_per =$_POST["net_price_per"];
	$royality_percent =$_POST["royality_percent"];
	$royality_usd =$_POST["royality_usd"];
	$royality_eur =$_POST["royality_eur"];
	$royality_per =$_POST["royality_per"];
	$ncd_percent =$_POST["ncd_percent"];
	$ncd_usd =$_POST["ncd_usd"];
	$ncd_eur =$_POST["ncd_eur"];
	$ncd_per =$_POST["ncd_per"];
	$lc_int_percent =$_POST["lc_int_percent"];
	$lc_int_usd =$_POST["lc_int_usd"];
	$lc_int_eur =$_POST["lc_int_eur"];
	$lc_int_per =$_POST["lc_int_per"];
	$price_usd =$_POST["price_usd"];
	$price_eur =$_POST["price_eur"];
	$price_per =$_POST["price_per"];


	$forwarding_usd =$_POST["forwarding_usd"];
	$forwarding_eur =$_POST["forwarding_eur"];


	$ild_cost_percent =$_POST["ild_cost_percent"];
	$ild_cost_usd =$_POST["ild_cost_usd"];
	$ild_cost_eur =$_POST["ild_cost_eur"];
	$ild_cost_per =$_POST["ild_cost_per"];

	$forwarding_per=0;
	
	$price_with_forwarding_usd=$_POST["price_with_forwarding_usd"];
	$price_with_forwarding_eur=$_POST["price_with_forwarding_eur"];


	if($forwarding_usd =="")
		$forwarding_usd =0;
if($forwarding_eur =="")
		$forwarding_eur =0;
if($ild_cost_percent =="")
		$ild_cost_percent =0;
if($ild_cost_usd =="")
		$ild_cost_usd =0;
if($ild_cost_eur =="")
		$ild_cost_eur =0;
if($ild_cost_per =="")
		$ild_cost_per =0;
if($price_with_forwarding_usd =="")
		$price_with_forwarding_usd =0;
if($price_with_forwarding_eur =="")
		$price_with_forwarding_eur =0;
	
if($conversion_factor =="")
$conversion_factor =0;
if($dm_cost_usd =="")
$dm_cost_usd =0;
if($dm_cost_eur =="")
$dm_cost_eur =0;
if($dm_cost_per =="")
$dm_cost_per =0;
if($reject_percent =="")
$reject_percent =0;
if($reject_usd =="")
$reject_usd =0;
if($reject_eur =="")
$reject_eur =0;
if($reject_per =="")
$reject_per =0;
if($development_cost_usd =="")
$development_cost_usd =0;
if($development_cost_eur =="")
$development_cost_eur =0;
if($development_cost_per =="")
$development_cost_per =0;
if($overhead_usd =="")
$overhead_usd =0;
if($overhead_eur =="")
$overhead_eur =0;
if($overhead_per =="")
$overhead_per =0;
if($total_prod_cost_usd =="")
$total_prod_cost_usd =0;
if($total_prod_cost_eur =="")
$total_prod_cost_eur =0;
if($total_prod_cost_per =="")
$total_prod_cost_per =0;
if($margin_percent =="")
$margin_percent =0;
if($margin_usd =="")
$margin_usd =0;
if($margin_eur =="")
$margin_eur =0;
if($margin_per =="")
$margin_per =0;
if($net_price_usd =="")
$net_price_usd =0;
if($net_price_eur =="")
$net_price_eur =0;
if($net_price_per =="")
$net_price_per =0;
if($royality_percent =="")
$royality_percent =0;
if($royality_usd =="")
$royality_usd =0;
if($royality_eur =="")
$royality_eur =0;
if($royality_per =="")
$royality_per =0;
if($ncd_percent =="")
$ncd_percent =0;
if($ncd_usd =="")
$ncd_usd =0;
if($ncd_eur =="")
$ncd_eur =0;
if($ncd_per =="")
$ncd_per =0;
if($lc_int_percent =="")
$lc_int_percent =0;
if($lc_int_usd =="")
$lc_int_usd =0;
if($lc_int_eur =="")
$lc_int_eur =0;
if($lc_int_per =="")
$lc_int_per =0;
if($price_usd =="")
$price_usd =0;
if($price_eur =="")
$price_eur =0;
if($price_per =="")
$price_per =0;



	$purpose_of_costing=$_POST["purpose_of_costing"];
	$purpose_note=$_POST["purpose_note"];

	$material_change="NO";
	$price_change="NO";
	if(isset($_POST["material_change"]))
		$material_change="YES";

	if(isset($_POST["price_change"]))
		$price_change="YES";


	
	//Master part update
	$query_cost_spec="UPDATE   tbl_cost_spec
	SET  total_cost=$total_cost
	,conversion_factor =$conversion_factor 
	,dm_cost_usd =$dm_cost_usd 
	,dm_cost_eur =$dm_cost_eur 
	,dm_cost_per =$dm_cost_per 
	,reject_percent =$reject_percent 
	,reject_usd =$reject_usd 
	,reject_eur =$reject_eur 
	,reject_per =$reject_per 
	,development_cost_usd =$development_cost_usd 
	,development_cost_eur =$development_cost_eur 
	,development_cost_per =$development_cost_per 
	,overhead_usd =$overhead_usd 
	,overhead_eur =$overhead_eur 
	,overhead_per =$overhead_per 
	,total_prod_cost_usd =$total_prod_cost_usd 
	,total_prod_cost_eur =$total_prod_cost_eur 
	,total_prod_cost_per =$total_prod_cost_per 
	,margin_percent =$margin_percent 
	,margin_usd =$margin_usd 
	,margin_eur =$margin_eur 
	,margin_per =$margin_per 
	,net_price_usd =$net_price_usd 
	,net_price_eur =$net_price_eur 
	,net_price_per =$net_price_per 
	,royality_percent =$royality_percent 
	,royality_usd =$royality_usd 
	,royality_eur =$royality_eur 
	,royality_per =$royality_per 
	,ncd_percent =$ncd_percent 
	,ncd_usd =$ncd_usd 
	,ncd_eur =$ncd_eur 
	,ncd_per =$ncd_per 
	,lc_int_percent =$lc_int_percent 
	,lc_int_usd =$lc_int_usd 
	,lc_int_eur =$lc_int_eur 
	,lc_int_per =$lc_int_per 
	,price_usd =$price_usd 
	,price_eur =$price_eur 
	,price_per =$price_per 

	,forwarding_usd =$forwarding_usd 
	,forwarding_eur =$forwarding_eur 
	,ild_cost_percent =$ild_cost_percent 
	,ild_cost_usd =$ild_cost_usd 
	,ild_cost_eur =$ild_cost_eur 
	,ild_cost_per =$ild_cost_per 
	,price_with_forwarding_usd =$price_with_forwarding_usd 
	,price_with_forwarding_eur =$price_with_forwarding_eur 

	,purpose_of_costing='$purpose_of_costing'
	,purpose_note='$purpose_note'
	,material_change='$material_change'
	,price_change='$price_change'


	WHERE cost_spec_no=$cost_spec_no";
	odbc_exec($conn_db, $query_cost_spec);



     $tool_values="";
	  foreach($_POST["tools"] as $k=>$v){

	  	$tools=$_POST["tools"][$k];
	  	$tool_quantity=$_POST["tool_quantity"][$k];
	  	if($tool_quantity=="")
	  		$tool_quantity=0;

	  	$tool_price=$_POST["tool_price"][$k];
	  	if($tool_price=="")
	  		$tool_price=0;
	  	$tool_total_cost=$_POST["tool_total_cost"][$k];
	  	if($tool_total_cost=="")
	  		$tool_total_cost=0;

	  	$amortization=$_POST["amortization"][$k];
	  	if($amortization=="")
	  		$amortization=0;
	  	$tool_cost=$_POST["tool_cost"][$k];
		if($tool_cost=="")
	  		$tool_cost=0;
	  	if($tools!=""){
	  		$tool_values.="(".$cost_spec_no.",'".$tools."',".$tool_quantity.",".$tool_price.",".$tool_total_cost.",".$amortization.",".$tool_cost."),";
	  	}
	  	
	  }


	  	$tool_values=rtrim($tool_values,",");
	  if($tool_values!=""){
 		
 		$qd="DELETE FROM  tbl_cost_tooling_cost WHERE cost_spec_no = $cost_spec_no";
	  	odbc_exec($conn_db, $qd);

	 	$q="INSERT INTO tbl_cost_tooling_cost(cost_spec_no,tools,tool_quantity,tool_price,tool_total_cost,amortization,tool_cost) VALUES ".$tool_values;

	  	odbc_exec($conn_db, $q);

	  }










	//Insert into History
	odbc_exec($conn_db, "INSERT INTO [tbl_cost_spec_dtls_history] SELECT * FROM tbl_cost_spec_dtls WHERE  cost_spec_no=$cost_spec_no");
	//Delete Previous records
	odbc_exec($conn_db, "DELETE FROM tbl_cost_spec_dtls WHERE  cost_spec_no=$cost_spec_no");

	$values="";


	foreach ($ELEMENTS as $key => $ELEMENT) {
		$element_section=$_POST["element_section"][$key];
		$MATERIALDESC=$_POST["materialdesc"][$key];
		$MATERIAL=$_POST["material"][$key];
		$uom=$_POST["uom"][$key];
		$supplier=$_POST["supplier"][$key];
		$unit_price=$_POST["unit_price"][$key];
		if ($unit_price=="")
			$unit_price=0;
		$shipment_mode=$_POST["shipment_mode"][$key];
		$QUANTITY=$_POST["QUANTITY"][$key];
		if($QUANTITY=="")
			$QUANTITY=0;
		$landed_cost=$_POST["landed_cost"][$key];
		if($landed_cost=="")
			$landed_cost=0;
		$cost=$_POST["value"][$key];
		if($cost=="")
			$cost=0;


			$values.=" ($cost_spec_no,'$apex_sales_part','$last','$element_section', '$ELEMENT',
			'$MATERIAL','$MATERIALDESC',$QUANTITY,'$uom', '$supplier', $unit_price,
			'$shipment_mode', $landed_cost, $cost,'$season',$season_year,getdate(),
			'$user_id'),";

	}

	$values=rtrim($values,",");
	
	 $query_cost_dtls="INSERT INTO tbl_cost_spec_dtls(
		cost_spec_no,		apex_sales_part,
		last, element_section,		element,
		material,		materialdesc,
		quantity,	uom,	supplier,
		unit_price,		shipment_mode,
		landed_cost,		cost,
		season,		season_year,
		entry_date,		user_id)
		VALUES ".$values;

	odbc_exec($conn_db, $query_cost_dtls);

	if (!odbc_error()) {
        odbc_commit($conn_db);
        echo '<script language="javascript">	alert("cost_spec_no ' . $cost_spec_no . ' update Successfully");	</script>';

    } else
        odbc_rollback($conn_db);

    odbc_close($conn_db);


} // end create copy


}


function cost_sheet_create_grroup1_2(){


include "admin/connection.php";
$id=$_GET["id"];
	$apex_sales_part=$_GET["article"];
	$season=$_GET["season"];
	$season_year=$_GET["season_year"];

	$last=ReturnFieldValue("tbl_cost_group_1_2_material","apex_sales_part='$apex_sales_part'","last");

	$art=explode("-", $apex_sales_part);
	$product_family=$art[0];

	$q="SELECT x.* from (SELECT 
	   apex_sales_part
      ,0 [BOM_NO]
      ,0 [ELEMENT_ID]
      ,ltrim(rtrim(p.section)) [ELEMENT_SECTION]
      ,p.code [ELEMENT_CODE]
      ,p.ELEMENT
      ,b.[MATERIAL]
      ,b.[MATERIAL] [MATERIALDESC]
      ,b.[UOM]
      ,b.con [QUANTITY]
      ,b.[UNIT_PRICE]
      ,b.cost [COST_IN_USD]
      ,b.cost [COST_IN_TK]
  FROM
tbl_cost_group_1_2_material b
inner join tbl_cost_element_mapping_g1_2 e
on b.element=e.find_element
left outer join tbl_part_material p
on e.target_element=p.element
  where b.id=$id AND b.apex_sales_part='$apex_sales_part' AND b.season='$season' ANd b.season_year=$season_year
  union all
  SELECT  [PROD_FAMILY_CODE] apex_sales_part
	  , 0 [BOM_NO]
	  , 0 [ELEMENT_ID]
      ,ltrim(rtrim([ELEMENT_SECTION])) [ELEMENT_SECTION]
      , 1000 [ELEMENT_CODE]
      , 'COMMON' [ELEMENT]
      ,[MATERIAL]
      ,[MATERIALDESC]
      ,[UOM]
      ,[QUANTITY]
      ,round([UNIT_PRICE],5) [UNIT_PRICE]
      ,round([COST_IN_USD],5) [COST_IN_USD]
      ,round([COST_IN_TK],5) [COST_IN_TK]
    
  FROM  [tbl_cost_prod_family_comm_material]
  where [PROD_FAMILY_CODE]='$product_family') x
  left outer join tbl_element_section e on x.element_section=e.element_section
 order by e.code,[ELEMENT_SECTION], [ELEMENT_CODE]";

 	$r=odbc_exec($conn_db, $q);

 	//odbc_result_all($r,' class="table table-bordered table-condensed"');

		?>

	
<form method="post" action="home_costing.php">
	<input type="hidden" name="sql" value="cost_sheet_create_submit">
	<input type="hidden" name="user_from_id" value="<?php echo uniqid("abid");?>">


	<div class="sidebar">
		<ul>
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li><a href="home.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>
			<li class="text-center">
				<button type="submit" class="btn btn-link"><i class="fa fa-save fa-2x"></i> </button>
			</li>
			
			<li><div style="color:#ACACAC; text-align:center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<div style="padding:1px;"><h4>Choose BOM for Costing</h4></div>
			</div>
			<div class="container-fluid">

			

					<div class="col-md-12">
			
						<div class="panel panel-default">
							<div class="panel-heading">
								<strong> Article : </strong><input type="hidden" name="apex_sales_part" id="apex_sales_part" value="<?php echo $apex_sales_part; ?>"> <?php echo $apex_sales_part; ?>
								<strong>Last :</strong> <input type="hidden" name="last" value="<?php echo $last; ?>"> <?php echo $last; ?>
							
							
								<div class="pull-right">Season 
								<select class="input-mini" required="required" name="season" id="season">
									<option></option>
									<option>SS</option>
									<option>AW</option>
								</select>
								<select class="input-mini" required="required" name="season_year" id="season_year" >
									<option></option>
									<?php
									for($y=date("y")+1;$y>15;$y--){
										echo '<option>'.$y.'</option>';
									}
									?>
								</select>
								</div>
							</div>
							<div class="panel-body">

								
								
									<?php

									// BOM info
									$section_list="";
									$section="";
									$secton_color="";
									$body_data="";

									$x=0;

									$colors=["#f8bbd0","#ffcdd2","#d1c4e9","#bbdefb","#b3e5fc"];

									$thead='<thead>
											<tr>
												<th>Element</th>
												<th colspan=2>PART</th>
												<th>UoM</th>
												<th>Consum</th>
												<th>Supplier</th>
												<th>Unit Price</th>
												<th>Shipment</th>
												<th>Ship Cost</th>
												<th>Value</th>
											</tr>
										</thead>';
									

									while (odbc_fetch_row($r)) {
										$active='';
										if($x==0){
											$active='active in';
										}
										
											$x++;
											
										$style='style="color:red;"';
										if(odbc_result($r,"ELEMENT_CODE")==1000)
											$style='style="color:blue;"';

										if($section==""){
											$section=odbc_result($r, "ELEMENT_SECTION");
											

											$section_list.=' <li class="'.$active.'"> <a href="#'.$section.'" data-toggle="tab" >'.$section.'</a></li>';
												
											$body_data.='<div role="tabpanel" class="tab-pane fade '.$active.' " id="'.$section.'"><table class="table table-bordered table-condensed">'.$thead;
											

										}else if(odbc_result($r, "ELEMENT_SECTION")<>$section){
												$section=odbc_result($r, "ELEMENT_SECTION");
												
												
												$section_list.=' <li> <a href="#'.$section.'" data-toggle="tab" >'.$section.'</a></li>';
												
												$body_data.='</table></div><div role="tabpanel" class="tab-pane fade" id="'.$section.'"><table class="table table-bordered table-condensed">'.$thead;
										}

											$body_data.='<tr>
											<th>
											<input type="hidden" name="element_section[]" value="'.$section.'">
											<input type="hidden" name="ELEMENT[]" value="'.odbc_result($r,"ELEMENT").'"><string>'.odbc_result($r,"ELEMENT").'</strong></th>
											<td '.$style.'><input type="hidden" class="material" name="material[]" value="'.odbc_result($r,"material").'">'.odbc_result($r,"material").'</td>
											<td '.$style.'><input type="hidden" name="materialdesc[]" value="'.odbc_result($r,"materialdesc").'">'.odbc_result($r,"materialdesc").'</td>

											<td><input type="hidden" name="uom[]" value="'.odbc_result($r,"uom").'">'.odbc_result($r,"uom").'</td>
											<td><input type="number" class="input-mini QUANTITY" step="0.001" name="QUANTITY[]" readonly value="'.odbc_result($r,"QUANTITY").'"></td>';
											if(odbc_result($r,"ELEMENT")=="COMMON"){
												$body_data.='<td><input type="text" class="form-control" name="supplier[]" id="supplier'.$x.'" value="" readonly="readonly"></td>';
											}else{
												$body_data.='<td><input type="text" class="form-control supplier" name="supplier[]" id="supplier'.$x.'" value="" ></td>';
											}
											$body_data.='<td><input type="text" class="input-mini unit_price" name="unit_price[]" readonly id="unit_price'.$x.'" value="'.odbc_result($r,"UNIT_PRICE").'"></td>';

											if(odbc_result($r,"ELEMENT")=="COMMON"){
												$body_data.='<td><input type="text" class="form-control" name="shipment_mode[]" id="shipment_mode'.$x.'" value="" readonly="readonly"></td>';
											}else{
												$body_data.='<td><input type="text" class="form-control shipment_mode" name="shipment_mode[]" id="shipment_mode'.$x.'" value="" ></td>';
											}

											$body_data.='<td><input type="text" class="input-mini landed_cost" name="landed_cost[]"  id="landed_cost'.$x.'" value="" readonly></td>

											<td><input type="text" class="input-mini value" name="value[]" value="'.preg_replace("/[^0-9.]/", "",odbc_result($r,"COST_IN_USD")).'"></td>

											</tr>';

									} // while end

									$body_data.='</table></div>';
						
									?>

									<div role="tabpanel">
			                            <ul class="nav nav-tabs" role="tablist">
			                            	<?php echo $section_list;?>
			                        	</ul>
			                        </div>

			                         <div class="tab-content">
	                            		<?php echo $body_data;?>
	                            	</div>
							
							</div>
							<div class="panel-footer text-right">
								
									Total Cost :<span id="total_cost"></span>
									<input type="hidden" name="cost" id="cost">
								
							</div>
						</div>
					</form>
					</div>

					<script type="text/javascript">
						$("document").ready(function(){

							
							$("body").on("change","#season",function(){
								season_field_check();
							});

							$("body").on("change","#season_year",function(){
								season_field_check();
							});

							/**
								Function: season_field_check
								Deacription: Checking Season Field. If season empty then supplier and mode field will be readonly. Beacuse material price is different from one season to another for a supplier. To get correct price must need select season first.
								Auth: Abid
								Date: 28 Nov, 2019
							**/

								// Season is predefined 

								$(".supplier").attr("readonly",false);
								$(".shipment_mode").attr("readonly",false);



							function season_field_check(){

								$(".supplier").each(function(i,j){
									var supplier=$(this).val();
									if(supplier!=""){
										$(this).val("");
										$(this).closest("tr").find(".unit_price").val("0");
										$(this).closest("tr").find(".shipment_mode").val("");
										$(this).closest("tr").find(".landed_cost").val("0");
										$(this).closest("tr").find(".value").val("0");
									}
								});
								 

								var apex_sales_part=$("#apex_sales_part").val();
								var season=$("#season").val();
								var season_year=$("#season_year").val();
								if(season!="" && season_year!=""){
									$(".supplier").attr("readonly",false);
									$(".shipment_mode").attr("readonly",false);

									 var dataSource = '<?php echo base64_encode("tbl_cost_spec"); ?>';
									 var condition="apex_sales_part='"+apex_sales_part+"' AND season='"+season+"' AND season_year="+season_year;
									 var message="Cost for "+condition;
									seek_record(dataSource,condition,message);


								}else{
									//$(".supplier").attr("readonly","readonly");
									//$(".shipment_mode").attr("readonly","readonly");
								}
							}

							//Search Supplier using popup window


							$('body').on('keypress', '.supplier', function (event) {

				                var x = event.which;
				                var PART_NO=$(this).closest("tr").find(".material").val();

				                if (x == 32) {

				                    var v2 = $(this).val().trim();

				                    var returnfield = "SUPPLIER_NAME, SUPPLIER_CODE";
				                    var field_id = $(this).attr('id');
				                    
				                    var dataSource = '<?php echo base64_encode("tbl_cost_supplier_material_price"); ?>';
				                   var condition = " PART_NO='"+PART_NO+"' AND UPPER(SUPPLIER_NAME)  like UPPER('" + v2 + "%')";

				                    search_helper_ifs(dataSource, condition, returnfield, field_id);
				                    $('#search_val').show();

				                    return false;
				                }


				            });


							//Pull Supplier wise material Price on blur

				            $('body').on('blur', '.supplier', function (event) {
				                var PART_NO=$(this).closest("tr").find(".material").val();
				                var unit_price_id =$(this).closest("tr").find(".unit_price").attr("id");
				                var supplier = $(this).val();
				                var dataSource = '<?php echo base64_encode("tbl_cost_supplier_material_price"); ?>';

				                ajax_ReturnField_Value_ifs(dataSource, "PART_NO='"+PART_NO+"' AND SUPPLIER_NAME='" + supplier + "'", "unit_price", unit_price_id);
				               

				            });


							/** 
							Search shipment Mode for the PART and the supplier country using popup window
							Params: @PART_NO, @SUPPLIER_NAME
							Reutrn: Shipment Mode
							**/


							$('body').on('keypress', '.shipment_mode', function (event) {

				                var x = event.which;
				                var PART_NO=$(this).closest("tr").find(".material").val();
				                var supplier=$(this).closest("tr").find(".supplier").val();

				                if (x == 32) {

				                    var shipment_mode = $(this).val().trim();

				                    var returnfield = "MODE, COUNTRY ";
				                    var field_id = $(this).attr('id');
				                    
				                    var dataSource = '<?php echo base64_encode("view_cost_supplier_freight_landed"); ?>';
				                   var condition = " PART_NO='"+PART_NO+"' AND UPPER(SUPPLIER_NAME)  like UPPER('" + supplier + "%')";

				                    search_helper_ifs(dataSource, condition, returnfield, field_id);
				                    $('#search_val').show();

				                    return false;
				                }


				            });


							/** Mode wise Cost
								Params: @PART_NO, @SUPPLIER_NAME, @MODE
								Return: Freight and Landed Cost
							**/
							
				            $('body').on('blur', '.shipment_mode', function (event) {
				                var PART_NO=$(this).closest("tr").find(".material").val();
				                var supplier=$(this).closest("tr").find(".supplier").val();
				                var landed_cost_id =$(this).closest("tr").find(".landed_cost").attr("id");
				                var MODE = $(this).val();
				                var dataSource = '<?php echo base64_encode("view_cost_supplier_freight_landed"); ?>';

				                ajax_ReturnField_Value_ifs(dataSource, "PART_NO='"+PART_NO+"' AND SUPPLIER_NAME='" + supplier + "' AND MODE='"+MODE+"'", "f_l_cost", landed_cost_id);

				            });

				            /**
				            	Description: A global function for return value using AJAX and return into a target element.
				            	Params: @DataSource, @Condition, @returnField(s), @ElementID
				            	Author: Abid				            	
				             **/



				            function ajax_ReturnField_Value_ifs(source, condition, returnfield, fid) {

				                $(function () {
				                    $.ajax({
				                        url: 'ajax_search_ifs.php',
				                        type: "POST",
				                        data: {source: source, condition: condition, returnfieldval: returnfield, token: 'ajax_ReturnField_Value'},
				                        beforeSend: function () {

				                            var rtnval = "Searching....";
				                            $('#' + fid).val("");
				                            $('#' + fid).val(rtnval);
				                        },
				                        success: function (result) {
				                            $('#' + fid).val("");
				                            $('#' + fid).val(result);

				                            value_calculation(fid);

				                        }

				                    });
				                });

				            }

				            /**
				            	Function: value_calculation
				            	Description: Row wise Cost calculation for a material
				            	Params: F_ID (ID of a field based on it value will be calculated for a materual)
				            **/

				            function value_calculation(f_ID){
				            	var QUANTITY=$('#'+f_ID).closest("tr").find(".QUANTITY").val();
				            	var unit_price=$('#'+f_ID).closest("tr").find(".unit_price").val();
				            	var landed_cost=$('#'+f_ID).closest("tr").find(".landed_cost").val();
				            	var price=parseFloat(QUANTITY)*parseFloat(unit_price);
				            	var cost=parseFloat(QUANTITY)*parseFloat(landed_cost);
				            	var value=price+cost;

				            	if (isNaN(value)) value = 0;
				            	
				            	$('#'+f_ID).closest("tr").find(".value").val(value);

				            	total_cost_cal();

				            }

				            /**
				            Class: MaterialCost
				            Description: Calculate all value for all material and return summary of the value.
				            Auth: Abid
				            Date: 1 Dec, 2019
				            **/

				            class MaterialCost {
							  constructor(cost) {
							    this.value = cost;
							  }
							  cost() {
							  	var total_cost=0;
							  	
							  	$(".value").each(function(i,j){
				            		var v=$(this).val();
				            		var vs=parseFloat(v);
				            		if (isNaN(vs) || vs=="") 
				            			vs = 0;

				            		console.log(vs);

				            		total_cost +=vs;
				            	});
							    return round(total_cost, 5);
							  }
							}


				            function total_cost_cal(){
				            	
				            	materialCost = new MaterialCost("value");

				            	$("#total_cost").html(materialCost.cost());
				            	$("#cost").val(materialCost.cost());

				            }

				            total_cost_cal();



				            function seek_record(source,condition,message=""){
				            	  $(function () {
				            	  	var returnfield="count(*) returnfield";
				                    $.ajax({
				                        url: 'ajax_search_ifs.php',
				                        type: "POST",
				                        data: {source: source, condition: condition, returnfieldval: returnfield, token: 'ajax_ReturnField_Value'},
				                       
				                        success: function (result) {
				                            
				                            if(result>0){
				                            	alert(message+" Already available");
				                            }

				                        }

				                    });
				                });

				            }

						});

						function round(value, decimals) {
						  return Number(Math.round(value+'e'+decimals)+'e-'+decimals);
						}


					</script>


				<?php



}

?>

<script type="text/javascript">

	function round(value, decimals) 
	{
	  return Number(Math.round(value+'e'+decimals)+'e-'+decimals);
	}
	
</script>

<?php


// Function Excel 

function cost_sheet_excel(){

}


function g_1_2_cost_summary(){


include "admin/connection.php";
	$user_id = $_SESSION['SESS_MEMBER_ID'];
	
	$pro_qry = "SELECT [id],[prod_family_code],[prod_family_desc] FROM [tbl_cost_prod_family_basic]";
  $r = odbc_exec($conn_db,$pro_qry);

	?>
	<div class="sidebar">
		<ul>
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li><a href="home.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>
			<li><div style="color:#ACACAC; text-align:center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<div style="padding:1px;"><h4>Group 1 & 2 Cost Summary </h4></div>
			</div>
			<div class="container-fluid">
				<div class="row-fluid">
					<div class="col-md-3">
					<form method="post" action="costing/cost_summary_g1.php" id="g_1_2_cost_summary">
						<input type="hidden" name="sql" value="g_1_2_cost_summary_submit">
						<div class="panel panel-default">
							<div class="panel-heading">
							Choose BOM for Costing
							</div>
							<div class="panel-body">
								<label>Season</label>
								<select class="input-mini" required="required" name="season" id="season">
									<option></option>
									<option>SS</option>
									<option>AW</option>
								</select>
								<select class="input-mini" required="required" name="season_year" id="season_year">
									<option></option>
									<?php
									for($y=date("y")+1;$y>15;$y--){
										echo '<option>'.$y.'</option>';
									}
									?>
								</select>

								

								<label>LAST</label>
								<input type="text" class="form-control" name="last" >

								<label>Apex Sales Part</label>
								<input type="text" class="form-control" name="article" >

								<label>Price Source</label>
								<input type="radio" name="price_src" value="cost" checked> Cost Summary Price
								<input type="radio"  name="price_src" value="material" > Material Price List


							</div>
							<div class="panel-footer">
								<button type="button" id="view" class="btn">View</button>
								<button type="button" id="excel" class="btn">Excel</button>
							</div>
						</div>
					</form>
				</div>
				<script type="text/javascript">
					$("document").ready(function(){
						$(".btn").on("click",function(){

							var season=$("#season").val();
							var season_year=$("#season_year").val();

							var id=$(this).attr("id");
							var url="home_costing.php";
							if(id=="excel")
								url="costing/cost_summary_g1.php";

							 $('#g_1_2_cost_summary').attr('action', url);

							if(season=="" || season_year==""){
								alert("Please select season");
							}else{
								$('#g_1_2_cost_summary').submit();							 
							}

						})
					})
				</script>
			<?php
			}


			function g_1_2_cost_summary_submit(){



				g_1_2_cost_summary();

				include "admin/connection.php";

				$season=$_POST['season'];
				$season_year=$_POST['season_year'];

				$cost='cost';

				$price_from="Cost Summary Material Price";

				if(isset($_POST["price_src"])){
					if($_POST["price_src"]=="material"){
						$cost='m_unit_price_cost';
						$price_from='Material Price List';
					}
				}
			
			$condition="";

			$last=$_POST['last'];
			if($last!="")
				$condition.=" AND m.last='$last'";

			$article=$_POST['article'];
			if($article!="")
				$condition.=" AND m.apex_sales_part='$article'";



			$q="SELECT * FROM tbl_cost_season_basic WHERE season='$season' AND season_year=$season_year";
			$b=odbc_exec($conn_db, $q);

			$reject_percent=round(odbc_result($b,"reject_percent"),3);
			$royality_percent=round(odbc_result($b,"royality_percent"),3);
			$ncd_percent=round(odbc_result($b,"ncd_percent"),3);
			$lc_int_percent=round(odbc_result($b,"lc_int_percent"),3);
			$development_cost=round(odbc_result($b,"development_cost"),3);
			$forwarding_cost=round(odbc_result($b,"forwarding_cost"),3);
			$conversion_factor=round(odbc_result($b,"conversion_factor"),3);
			$overhead_cost=round(odbc_result($b,"overhead_cost"),3);
			$margin_percent=round(odbc_result($b,"margin_percent"),3);
			$ild_cost_percent=round(odbc_result($b,"ild_cost_percent"),3);
			$INSOLE_OTHER_COST=round(odbc_result($b,"INSOLE_OTHER_COST"),3);
			$COMMON_COST=round(odbc_result($b,"COMMON_COST"),3);
			$PACKING_COST=round(odbc_result($b,"PACKING_COST"),3);




		 $query="SELECT   [id] ,[collection] ,customer,[last] ,[apex_sales_part] ,[cost_group],[season] ,[season_year] ,[user_id] ,[entry_date],
		  sum([ACCESSORY COMPONENT]) [ACCESSORY COMPONENT],
			sum([COMMON MATERIAL COMPONENT]) [COMMON MATERIAL COMPONENT],
			sum([LINING & SOCK MATERIAL]) [LINING & SOCK MATERIAL],
			sum([OUTSOLE]) [OUTSOLE],
			sum([UPPER MATERIAL]) [UPPER MATERIAL]

			   from 
			  (SELECT m.[id] ,m.[collection], m.customer ,m.[last] ,m.[apex_sales_part] ,m.[cost_group] ,sum(m.[cost]) cost ,m.[season] ,m.[season_year] ,m.[user_id] ,m.[entry_date] , g.[element_group],[element_group_sl], sum(m.[CON]*isnull(p.unit_price,0)) m_unit_price_cost
			 
			   from dbo.tbl_cost_group_1_2_material m left outer join tbl_cost_element_group_1 g on m.element=g.element left outer join tbl_cost_supplier_material_price p on m.season=p.season and m.season_year=p.season_year and m.material=p.part_no 
			  WHERE m.season='$season' AND m.season_year=$season_year   $condition
			  group by m.[id] ,m.[collection] ,m.customer,m.[last] ,m.[apex_sales_part] ,m.[cost_group] ,m.[season] ,m.[season_year] ,m.[user_id] ,m.[entry_date] , g.[element_group],[element_group_sl] ,m.element) g1
			  
			  PIVOT(
			    sum($cost) 
			    FOR element_group IN (
			        [ACCESSORY COMPONENT],
			[COMMON MATERIAL COMPONENT],
			[LINING & SOCK MATERIAL],
			[OUTSOLE],
			[UPPER MATERIAL]
			)
			) AS pivot_table
			GROUP BY [id] ,[collection] ,customer,[last] ,[apex_sales_part] ,[cost_group],[season] ,[season_year] ,[user_id] ,[entry_date];
		  ";

		$r=odbc_exec($conn_db, $query);

		?>
		<div class="col-md-9">
			<div class="widget">
				<div class="widget-title">
					Season <?php echo $season.$season_year;?>
					<br/>
					Price Source <?php echo $price_from;?>

				</div>
				<div class="padded table-responsive">
		<table class="table table-bordered table-condensed" id="datatable-1">
			<thead>
				<tr>
					<th>  SL </th>
					<th>  COLLECTION </th>
					<th>  CUSTOMER </th>
					<th>  LAST </th>
					<th>  ARTICLE </th>
					<th>  GENDER </th>
					<th>  OUTSOLE </th>
					<th>  OUTSOLE PRICE </th>
					<th>  UPPER MATERIAL COST </th>
					<th>  LINING & SOCK MATERIAL COST </th>
					<th>  COMMON MATERIAL COMPONENT COST </th>
					<th>  ACCESSORY COMPONENT COST </th>
					<th>  INSOLE OTHER COST </th>
					<th>  COMMON COST </th>
					<th>  PACKING COST </th>
					<th>  GROSS MATERIAL COST </th>
					<th>  4% REJECTION </th>
					<th>  TOTAL MATERIAL COST AFTER REJECTION % </th>
					<th>  OVERHEAD </th>
					<th>  DEVELOPMENT COST </th>
					<th>  FORWARDING COST </th>
					<th>  TOTAL COST IN USD </th>
				</tr>
			</thead>
			<tbody>
		<?php


		while (odbc_fetch_row($r)) {

				$id=odbc_result($r,"id");
				$collection=odbc_result($r,"collection");
				$customer=odbc_result($r,"customer");
				$last=odbc_result($r,"last");
				$apex_sales_part=odbc_result($r,"apex_sales_part");
				$cost_group=odbc_result($r,"cost_group");
				$season=odbc_result($r,"season");
				$season_year=odbc_result($r,"season_year");
				$user_id=odbc_result($r,"user_id");
				$entry_date=odbc_result($r,"entry_date");

				$acc=round(odbc_result($r,"ACCESSORY COMPONENT"),2);
				$comm=round(odbc_result($r,"COMMON MATERIAL COMPONENT"),2);
				$Lining=round(odbc_result($r,"LINING & SOCK MATERIAL"),2);
				$outsole=round(odbc_result($r,"OUTSOLE"),2);
				$upper=round(odbc_result($r,"UPPER MATERIAL"),2);
				$m=odbc_exec($conn_db, "SELECT material FROM  tbl_cost_group_1_2_material WHERE id=$id AND element='OUTSOLE'");

				$outsole_material= odbc_result($m,"material");

				$gross_material_cost=$acc+$comm+$Lining+$outsole+$upper+$INSOLE_OTHER_COST+$COMMON_COST+$PACKING_COST;

				$rejection=($gross_material_cost*$reject_percent)/100;

				$after_reject=$gross_material_cost+$rejection;

				$total_cost=$after_reject+$overhead_cost+$development_cost+$forwarding_cost;

				echo '<tr>
					<td><a target="_BLANK" href="costing/g1_2_cost_sheet.php?id='.$id.'&season='.$season.'&season_year='.$season_year.'">'. $id.'</a></td>
					<td>'. $collection.'</td>
					<td>'. $customer.'</td>
					<td>'. $last.'</td>
					<td>'. $apex_sales_part.'</td>
					<td>'. $cost_group.'</td>
					<td>'. $outsole_material.'</td>
					<td>'. $outsole.'</td>
					<td>'. $upper.'</td>
					<td>'. $Lining.'</td>
					<td>'. $comm.'</td>
					<td>'. $acc.'</td>
					<td>'. $INSOLE_OTHER_COST.'</td>
					<td>'. $COMMON_COST.'</td>
					<td>'. $PACKING_COST.'</td>
					<td>'. $gross_material_cost.'</td>
					<td>'. $rejection.'</td>
					<td>'. $after_reject.'</td>
					<td>'. $overhead_cost.'</td>
					<td>'. $development_cost.'</td>
					<td>'. $forwarding_cost.'</td>
					<td>'. $total_cost.'</td>
				</tr>';


			}

			?>
				</tbody>
			</table>
		</div>
	</div>
</div>
			<?php
}


function released_cost_spec_list(){

	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	
	
	?>
	<form method="post" action="home_costing.php">
		<input type="hidden" name="sql" value="released_cost_spec_list_submit">
	<div class="sidebar">
		<ul>
			<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
			<div id="load" class="table-responsive"></div>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<h4>Pending Cost Sheet Search</h4>
				<div id="shipment_plan_entry_form">
					<div class="row-fluid">
					<div class="col-md-4">
					<div class="widget">
					<div class="widget-title"><h4>SEARCH</h4></div>
					<div clas="padded" style="margin:10px;">
					<table width="100%" >
					<tr>
						<th>SEASON : </th>
						<td>
							<select name="season" id="season_code" class="input-big">
								<option value="SS">SS</option>
								<option value="AW">AW</option>
							</select>
						</td>
					</tr>
					<tr>
						<th>SEASON YEAR : </th>
						<td>
							<select name="season_year" id="season_year" class="input-big">
								<?php
								$cy = date("y");
								$i = date("y") - 2;
								$j = date("y") + 3;
								for ($i; $i < ($j); $i++) {
								echo '<option value="'.$i.'"';
								if ($cy == $i) echo "Selected";
								echo '>'.$i.'</option>';
								}
								?>
							</select>
						</td>
					</tr>
					<tr>
						<th>APEX SALES PART </th>
						<td>
							<input type="text" name="apex_sales_part" id="apex_sales_part" class="input-big">
								
						</td>
					</tr>
					<tr>
						<th></th><td align="right"><input type="submit" value="SEARCH" class="button"></td>
					</tr>
					</table>
					</div>
					</div>
					</div>
						
					</div>
				</div>
			</div>
		</div>
	</div>
</form>

<?php
}


function released_cost_spec_list_submit2(){

	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];

	$season_year=$_POST["season_year"];
	$season=$_POST["season"];
	$apex_sales_part=$_POST["apex_sales_part"];

	$q="SELECT *
	  FROM [tbl_cost_spec] WHERE season='$season' AND season_year=$season_year AND costing_stage is not null ORDER BY cost_spec_no";
	  $r=odbc_exec($conn_db, $q);

	
	?>
	
	<div class="sidebar">
		<ul>
			<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
			<div id="load" class="table-responsive"></div>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<h4>SEASON WISE COST SEARCH</h4>
				<div id="shipment_plan_entry_form">
					<div class="row-fluid">
					<div class="col-md-4">
					<div class="widget">
					<div class="widget-title"><h4>SEARCH</h4></div>
					<div clas="padded" style="margin:10px;">
					<table width="100%" >
					<tr>
						<th>SEASON : </th>
						<td>
							<select name="season" id="season_code" class="input-big">
								<option value="SS">SS</option>
								<option value="AW">AW</option>
							</select>
						</td>
					</tr>
					<tr>
						<th>SEASON YEAR : </th>
						<td>
							<select name="season_year" id="season_year" class="input-big">
								<?php
								$cy = date("y");
								$i = date("y") - 2;
								$j = date("y") + 3;
								for ($i; $i < ($j); $i++) {
								echo '<option value="'.$i.'"';
								if ($cy == $i) echo "Selected";
								echo '>'.$i.'</option>';
								}
								?>
							</select>
						</td>
					</tr>
					<tr>
						<th>APEX SALES PART </th>
						<td>
							<input type="text" name="apex_sales_part" id="apex_sales_part" class="input-big">
								
						</td>
					</tr>
					<tr>
						<th></th><td align="right"><input type="submit" value="SEARCH" class="button"></td>
					</tr>
					</table>
					</div>
					</div>
					</div>
					<div class="col-md-8">
						<div class="widget">
							<div class="widget-title">
							</div>
							<div class="padded">

						<table class="table table-bordered table-condensed">
							<thead>
								
							</thead>
							<tbody>
								<?php
								while (odbc_fetch_row($r)) {
									$costing_stage=odbc_result($r, "costing_stage");
									echo '
										<tr>
											<td>'.odbc_result($r,"cost_spec_no").'</td>
											<td>'.odbc_result($r,"apex_sales_part").'</td>
											<td>'.odbc_result($r,"last").'</td>
											<td>'.round(odbc_result($r,"total_cost"),2).'</td>
											<td>'.odbc_result($r,"season").'</td>
											<td>'.odbc_result($r,"season_year").'</td>
											<td class="edit">
											';

											if($costing_stage=="Released"){
												echo '<a class="btn btn-primary" href="home_costing.php?m=cost_spec_edit&cost_spec_no='.odbc_result($r,"cost_spec_no").'">Edit</a>';
											}

											echo '</td>
											<td><a class="btn btn-warning" href="costing/cost_sheet_excel_v2.php?m=cost_spec_print&cost_spec_no='.odbc_result($r,"cost_spec_no").'" target="_BLANK">Excel V2</a></td><td class="costing_stage">';

											if($costing_stage=="Released"){
												echo '<button type="button" class="btn btn-primary stage_btn" id="'.odbc_result($r,"cost_spec_no").'" >Complete</button>';

											}else{
												echo $costing_stage;
											}

										echo '</td></tr>
									';
								}

								//<td><a class="btn btn-warning" href="costing/cost_sheet_excel.php?m=cost_spec_print&cost_spec_no='.odbc_result($r,"cost_spec_no").'">Excel</a></td>
								?>
							</tbody>
						</table>
					</div>
				</div>

					</div>
						
					</div>
				</div>
			</div>
		</div>
	</div>
	</form>


	<script type="text/javascript">
	$("document").ready(function(){

		$("body").on("click",".stage_btn",function(){
			var id=$(this).attr("id");
			var btn=$(this);
			$.ajax({
				url:"costing/cost_sheet.php",
				data:{"token":"costing_spec_status_update",id:id,costing_stage:"Complete"},
				beforeSend:function(){
					btn.html('<i class="fa fa-spinner fa-spin"></i> working..');
				},
				success:function(result){
					if(result==1){
						btn.closest("tr").find(".costing_stage").html("Complete");
						btn.closest("tr").find(".edit").html("");
					}else{
						btn.html('Complete');
					}
				}

			})
		})
		
	})
</script>


<?php
}

function released_cost_spec_list_submit(){
	
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];

	$season_year=$_POST["season_year"];
	$season=$_POST["season"];
	$apex_sales_part=$_POST["apex_sales_part"];

	$condition="";

	if($apex_sales_part!="")
		$condition=" AND b.apex_sales_part='$apex_sales_part'";

	$q="SELECT *
	  FROM [tbl_cost_spec] WHERE season='$season' AND season_year=$season_year and user_id='$user_id' ORDER BY cost_spec_no";
//	  $r=odbc_exec($conn_db, $q);



	  $q="SELECT * from (
			 select s.costing_stage,b.cost_spec_no, b.apex_sales_part,b.last, b.element, b.material, s.season, s.season_year, s.user_id
			 from tbl_cost_spec s 
			 inner join tbl_cost_spec_dtls b on b.cost_spec_no=s.cost_spec_no
			  WHERE  s.season='$season' AND s.season_year=$season_year  and s.costing_stage in('Released','Complete')
			  $condition
			 ) t
			 pivot
			 (max(material)
			 for element in(
			 [LEATHER-1],
			 [LEATHER-2],
			 [LEATHER-3],
			 [LEATHER-4],
			 [LINING-1],
			 [LINING-2]
			 )
		 ) as pvt_tbl";

 $r=odbc_exec($conn_db, $q);

	
	?>
	
	<div class="sidebar">
		<ul>
			<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
			<div id="load" class="table-responsive"></div>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<h4>SEASON WISE COST SEARCH</h4>
				<div id="shipment_plan_entry_form">
					<div class="row-fluid">
					<div class="col-md-2">
						<form method="post" action="home_costing.php">
		<input type="hidden" name="sql" value="released_cost_spec_list_submit">
					<div class="widget">
					<div class="widget-title"><h4>SEARCH</h4></div>
					<div clas="padded" style="padding: 5px;" >
					<label>SEASON :</label>
							<select name="season" id="season_code" class="form-control" required="required">
								<option value="SS">SS</option>
								<option value="AW">AW</option>
							</select>
						
							<select name="season_year" id="season_year"  class="form-control" required="required">
								<?php
								$cy = date("y");
								$i = date("y") - 2;
								$j = date("y") + 3;
								for ($i; $i < ($j); $i++) {
								echo '<option value="'.$i.'"';
								if ($cy == $i) echo "Selected";
								echo '>'.$i.'</option>';
								}
								?>
							</select>
						<label>
						APEX SALES PART
						</label>
							<input type="text" name="apex_sales_part" id="apex_sales_part" class="form-control">
						<input type="submit" value="SEARCH" class="button">

					</div>
					</div>
				</form>
					</div>
					<div class="col-md-10">
						<div class="widget">
							<div class="widget-title">
							</div>
							<div class="padded">

						<table class="table table-bordered table-condensed">
							<thead>
								<th>COST SPEC</th>
								<th>APEX SALES PART</th>
								<th>LAST</th>

								<th>LEATHER-1</th>
								<th>LEATHER-2</th>
								<th>LEATHER-3</th>
								<th>LEATHER-4</th>
								<th>LINING-1</th>
								<th>LINING-2</th>
								<th>SEASON</th>
								<th>SEASON YEAR</th>
								<th>EDIT</th>
								<th>XLS</th>
								<th>CMPLT</th>
								<th>OPEN</th>
							</thead>
							<tbody>
								<?php
								while (odbc_fetch_row($r)) {
									$costing_stage=odbc_result($r, "costing_stage");
									echo '
										<tr>
											<td>'.odbc_result($r,"cost_spec_no").'</td>
											<td>'.odbc_result($r,"apex_sales_part").'</td>
											<td>'.odbc_result($r,"last").'</td>
											
											<td>'.odbc_result($r,"LEATHER-1").'</td>
											<td>'.odbc_result($r,"LEATHER-2").'</td>
											<td>'.odbc_result($r,"LEATHER-3").'</td>
											<td>'.odbc_result($r,"LEATHER-4").'</td>
											<td>'.odbc_result($r,"LINING-1").'</td>
											<td>'.odbc_result($r,"LINING-2").'</td>

											<td>'.odbc_result($r,"season").'</td>
											<td>'.odbc_result($r,"season_year").'</td>
											<td>';
											if($costing_stage=="Released"){
											echo '<a class="btn btn-primary btn-sm" href="home_costing.php?m=cost_spec_edit&cost_spec_no='.odbc_result($r,"cost_spec_no").'"><i class="fa fa-edit"></i></a>';
										}	

										echo '</td>
										<td><a class="btn btn-warning btn-sm" href="costing/cost_sheet_excel_v2.php?m=cost_spec_print&cost_spec_no='.odbc_result($r,"cost_spec_no").'" target="_BLANK"><i class="fa fa-file-excel-o"></i></a></td>
										<td class="costing_stage">';

											if($costing_stage=="Released"){
												echo '<button type="button" class="btn btn-success btn-sm stage_btn" operation="Complete" id="'.odbc_result($r,"cost_spec_no").'" ><i class="fa fa-check"></i></button>';

												echo '</td><td>';

												echo '<button type="button" class="btn btn-info btn-sm stage_btn" operation="Open" id="'.odbc_result($r,"cost_spec_no").'" ><i class="fa fa-folder-open"></i></button>';

											}else{
												echo $costing_stage;
											}

										echo '</td></tr>';
								}

								//<td><a class="btn btn-warning" href="costing/cost_sheet_excel.php?m=cost_spec_print&cost_spec_no='.odbc_result($r,"cost_spec_no").'">Excel</a></td>
								?>
							</tbody>
						</table>
					</div>
				</div>

					</div>
						
					</div>
				</div>
			</div>
		</div>
	</div>
	</form>


	<script type="text/javascript">
	$("document").ready(function(){

		$("body").on("click",".stage_btn",function(){
			var id=$(this).attr("id");
			var operation=$(this).attr("operation");
			var btn=$(this);
		
			$.ajax({
				url:"costing/cost_sheet.php",
				data:{"token":"costing_spec_status_update",id:id,costing_stage:operation},
				beforeSend:function(){
					btn.html('<i class="fa fa-spinner fa-spin"></i> working..');
				},
				success:function(result){
					if(result==1){

						if(operation=="Complete"){

						btn.closest("tr").find(".costing_stage").html("Complete");
						btn.closest("tr").find(".edit").html("");

						}else if(operation=="Open"){
							alert("Cost sheet has been open for edit")
							btn.closest("tr").remove();
						}


						
					}else{
						if(operation=="Complete"){

						btn.html('<i class="fa fa-check"></i>');

						}else if(operation=="Open"){
						btn.html('<i class="fa fa-folder-open"></i>');
						}
					}
				}

			})
		})
		
	})
</script>


<?php
}?>