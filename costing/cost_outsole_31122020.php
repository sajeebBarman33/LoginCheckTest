<?php


function get_material_list_from_ifs2(){

	require "admin/connOracleIFS.php";
	require "admin/connection.php";

	odbc_exec($conn_db, "DELETE FROM tbl_material_price_ifs");
    
    $query_o = strtoupper("SELECT VENDOR_NO SUPPLIER_CODE,SUPPLIER_API.GET_Vendor_Name(VENDOR_NO) SUPPLIER_NAME,
PART_NO,PURCHASE_PART_API.Get_Description(contract,PART_NO) PART_DESC,Inventory_Part_API.Get_Unit_Meas(Contract, Part_No)  UOM,
LIST_PRICE, CURRENCY_CODE, (SELECT COUNTRY FROM SUPPLIER_INFO_GENERAL WHERE SUPPLIER_ID=PPS.VENDOR_NO) COUNTRY
FROM PURCHASE_PART_SUPPLIER PPS
WHERE CONTRACT='UNIT1' ");
    
    //echo($query);
    $stid = oci_parse($Oconn_IFS, $query_o);
    $x    = oci_execute($stid);
    $arr  = array();
    $x    = 0;

	$values="";
    
    while ($row = oci_fetch_array($stid, OCI_ASSOC + OCI_RETURN_NULLS)) {

    $SUPPLIER_CODE=$row["SUPPLIER_CODE"];
	$SUPPLIER_NAME=str_replace($row["SUPPLIER_NAME"],"'","");
	$PART_NO=$row["PART_NO"];
	$PART_DESC= str_replace("'","",$row["PART_DESC"]);
	$UOM=str_replace($row["UOM"],"'","");
	$LIST_PRICE=$row["LIST_PRICE"];
	$CURRENCY_CODE=str_replace("'","",$row["CURRENCY_CODE"]);
	$COUNTRY=str_replace("'","",$row["COUNTRY"]);
        
            $values.="UNION ALL SELECT 
			'$SUPPLIER_CODE' supplier_code ,
			'$SUPPLIER_NAME' supplier_name ,
			'$PART_NO' PART_NO ,
			'$PART_DESC' PART_DESC ,
			'$UOM' UOM ,
			 $LIST_PRICE LIST_PRICE ,
			'$CURRENCY_CODE' CURRENCY_CODE ,
			'$COUNTRY' COUNTRY ";
    }

    $values= ltrim($values,"UNION ALL");

		$query="INSERT INTO [tbl_material_price_ifs]
           ([supplier_code]
           ,[supplier_name]
           ,[PART_NO]
           ,[PART_DESC]
           ,[UOM]
           ,[LIST_PRICE]
           ,[CURRENCY_CODE]
           ,[COUNTRY]
           ) 
           $values ";

           odbc_exec($conn_db, $query);

    oci_close($Oconn_IFS);

    odbc_close($conn_db);
  
    
}

function get_material_list_from_ifs(){
include "admin/connection.php";

odbc_exec($conn_db, "DELETE FROM tbl_material_price_ifs");

$q="SELECT VENDOR_NO supplier_code,SUPPLIER_API.GET_Vendor_Name(VENDOR_NO) supplier_name,
PART_NO,PURCHASE_PART_API.Get_Description(contract,PART_NO) PART_DESC,Inventory_Part_API.Get_Unit_Meas(Contract, Part_No)  UOM,
LIST_PRICE, CURRENCY_CODE, (SELECT COUNTRY FROM SUPPLIER_INFO_GENERAL WHERE SUPPLIER_ID=PPS.VENDOR_NO) COUNTRY
FROM PURCHASE_PART_SUPPLIER PPS
WHERE CONTRACT='UNIT1';";


$r=odbc_exec($conn_ifs, $q);

$values="";
while (odbc_fetch_row($r)) {

	$supplier_code=odbc_result($r,"SUPPLIER_CODE");
	$supplier_name=str_replace("'","",odbc_result($r,"SUPPLIER_NAME"));
	$PART_NO=odbc_result($r,"PART_NO");
	$PART_DESC= str_replace("'","",odbc_result($r,"PART_DESC"));
	$UOM=str_replace("'","",odbc_result($r,"UOM"));
	$LIST_PRICE=odbc_result($r,"LIST_PRICE");
	$CURRENCY_CODE=str_replace("'","",odbc_result($r,"CURRENCY_CODE"));
	$COUNTRY=str_replace("'","",odbc_result($r,"COUNTRY"));

	/*$values="SELECT 
			'$supplier_code' supplier_code ,
			'$supplier_name' supplier_name ,
			'$PART_NO' PART_NO ,
			'$PART_DESC' PART_DESC ,
			'$UOM' UOM ,
			 $LIST_PRICE LIST_PRICE ,
			'$CURRENCY_CODE' CURRENCY_CODE ,
			'$COUNTRY' COUNTRY ";*/

				$values="'$supplier_code','$supplier_name','$PART_NO','$PART_DESC','$UOM','$LIST_PRICE','$CURRENCY_CODE','$COUNTRY'";


		$query="INSERT INTO [tbl_material_price_ifs]
           ([supplier_code]
           ,[supplier_name]
           ,[PART_NO]
           ,[PART_DESC]
           ,[UOM]
           ,[LIST_PRICE]
           ,[CURRENCY_CODE]
           ,[COUNTRY]
           ) VALUES($values) ";


odbc_exec($conn_db, $query);

}
/*
$value= ltrim($values,"UNION ALL");


 echo $query="INSERT INTO [tbl_material_price_ifs]
           ([supplier_code]
           ,[supplier_name]
           ,[PART_NO]
           ,[PART_DESC]
           ,[UOM]
           ,[LIST_PRICE]
           ,[CURRENCY_CODE]
           ,[COUNTRY]
           ,[user_id]
           ,[entry_date]) $value ";


odbc_exec($conn_db, $query);*/


}

function get_material_list_from_ifs_submit(){
	
}

function season_wise_material_with_ifs_price(){


	?>
	<div class="sidebar">
			<ul>
				<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				
			</ul>
		</div>
		<div class="main-area">
			<div class="table-content">
				<div class="headerbar">
					<div style="padding:1px;"><h4></h4></div>
				</div>
				<div class="container-fluid">
					<div class="row-fluid">
						<div class="col-md-3">
							<form method="post" action="home_costing.php">
								<input type="hidden" name="sql" value="season_wise_material_with_ifs_price_submit">
							<div class="panel panel-default">
								<div class="panel-heading">
								Material List form IFS
								</div>
								<div class="panel-body">
									<select name="season" id="season" required="required" class="input-small">
											<option value="SS">SS</option>
											<option value="AW">AW</option>
										</select>
									
									<select name="season_year" id="season_year"  required="required"  class="input-small">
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

								</div>
								<div class="panel-footer">
									<button type="submit">Submit</button>
								</div>
							</div>
						</form>
					</div>
	<?php

}

function season_wise_material_with_ifs_price_submit(){

	season_wise_material_with_ifs_price();

	include "admin/connection.php";

	$season=$_POST["season"];
	$season_year=$_POST["season_year"];



	$query="SELECT x.season, x.season_year, x.MATERIAL, x.MATERIALDESC, x.UOM, m.supplier_code, m.supplier_name, m.list_price,m.currency_code, m.country, s.mode, s.freight_cost, s.landed_cost from (
	select distinct s.season, s.season_year, ltrim(rtrim(b.material)) material, ltrim(rtrim(b.MATERIALDESC)) MATERIALDESC, b.UOM from 
	tbl_sample_info s 
	left outer join 
	tbl_bom b on s.BOM_no=b.bom_no
	where s.season='$season' and s.season_year=$season_year
	)x
	left outer join 
	tbl_material_price_ifs m on x.MATERIAL=m.part_no
	left outer join tbl_cost_shipment_mode_fright_landed s on m.country=s.country 
	and left(m.part_no , CHARINDEX ('-' ,m.part_no)-1)=left(s.material_like , CHARINDEX ('-' ,s.material_like)-1)
	and s.season='$season' and s.season_year=$season_year
	where x.MATERIAL not in('Searching....','') 
	order by x.season, x.season_year,x.MATERIAL, m.supplier_code, m.country";



	$_SESSION [$_SESSION ['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'material_list_'.$season.$season_year;
	$_SESSION [$_SESSION ['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $query;
	?>

	<div class="col-md-9" style="font-size: 14px; padding: 10px; ">
		If your download doesn't start after 10 seconds, <a href="write_excel.php" target="_blank"><u style="font-size: 16px;">click here to download manually</u></a>
	</div>

	</div>

	<?php 
	
}


function search_outsole_cost_list() {
	include "admin/connection.php";
	$user_id = $_SESSION['SESS_MEMBER_ID'];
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
				<div style="padding:1px;"><h4>OUTSOLE COST LIST SEARCH</h4></div>
			</div>
			<div class="container-fluid">
				<div class="row-fluid">
					<form method="POST" action="home_costing.php" class="form-horizontal">
						<input type="hidden" name="sql" value="search_outsole_cost_list_submit">
						<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
						<div class="col-md-3">
							<div class="widget">
								<div class="widget-title"><h5>SEARCH AREA</h5></div>
								<div class="padded">				
									SEASON :
												<select name="season_code" id="season_code" required="required" class="input-small">
													<option value="SS">SS</option>
													<option value="AW">AW</option>
												</select>
											
											<select name="season_year" id="season_year"  required="required"  class="input-small">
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
											<br/>
											OUT SOLE PART NO : 
											<input type="text" name="out_sole_part" id="out_sole_part"  class="form-control material" >
											
								</div>
								<div class="panel-footer">
									<button type="submit" class="btn btn-success">SEARCH</button>
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
	<script type="text/javascript">
		
		$("document").ready(function(){

			 $("body").on("change",".material",function(event){
            		$(this).closest("tr").find(".supplier").val("");
            		$(this).closest("tr").find(".unit_price").val("0");
                	$(this).closest("tr").find(".shipment_mode").val("");
                	$(this).closest("tr").find(".landed_cost").val("0");
            });



			 $('body').on('keypress', '.material', function (event) {

	                var x = event.which;

	                if (x == 32) {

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


		})


	</script>


	<?php
}


function search_outsole_cost_list_submit(){
	include "admin/connection.php";
	$user_id = $_SESSION['SESS_MEMBER_ID'];

	$user_area = $_SESSION['SESS_AREA'];
	$condition = "";
	$season_code = $_POST['season_code'];
	$season = $_POST['season_code'];
	$season_year = $_POST['season_year'];

	$out_sole_part = $_POST['out_sole_part'];

	$q="SELECT * from tbl_cost_outsole_master WHERE season='$season' AND season_year=$season_year AND outsole_part like '%$out_sole_part%' ";
	$r=odbc_exec($conn_db, $q);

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
				<div style="padding:1px;"><h4>OUTSOLE COST LIST SEARCH</h4></div>
			</div>
			<div class="container-fluid">
				<div class="row-fluid">
					<form method="POST" action="home_costing.php" class="form-horizontal">
						<input type="hidden" name="sql" value="search_outsole_cost_list_submit">
						<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
						<div class="col-md-3">
							<div class="widget">
								<div class="widget-title"><h5>SEARCH AREA</h5></div>
								<div class="padded">				
									SEASON :
												<select name="season_code" id="season_code" required="required" class="input-small">
													<option value="SS">SS</option>
													<option value="AW">AW</option>
												</select>
											
											<select name="season_year" id="season_year"  required="required"  class="input-small">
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
											<br/>
											OUT SOLE PART NO : 
											<input type="text" name="out_sole_part" id="out_sole_part"  class="form-control material" >
											
								</div>
								<div class="panel-footer">
									<button type="submit" class="btn btn-success">SEARCH</button>
								</div>
							</div>
						</div>
					</form>

					<div class="col-md-9">
							<div class="widget">
								<div class="widget-title"><h5>SEARCH AREA</h5></div>
								<div class="padded">				
									<table class="table table-bordered table-datatable" id="datatable-2">
										<thead>
											<tr>
											<th>SEASON</th>
											<th>OUT SOLE PART NO</th>
											<th>OUT SOLE PART DESCRIPTION</th>
											<th>ACTION</th>
											
										</tr></thead>
										<tbody>
											<?php

											if(SeekRecord("material_list m left outer join  tbl_cost_outsole_master o on m.part_no=o.outsole_part and o.season='$season_code' AND o.season_year=$season_year","  m.part_no='$out_sole_part' and o.outsole_part is null ")&& $out_sole_part!=""){

												$DESCRIPTION=ReturnFieldValue("material_list","part_no='$out_sole_part'","DESCRIPTION");

												echo '<tr>
												<td>'.$season_code.$season_year.'</td>
												<td>'.$out_sole_part.'</td>
												<td>'.$DESCRIPTION.'</td>
												<td><a class="btn btn-primary" href="home_costing.php?m=outsole_cost_cal&os_part_no='.$out_sole_part.'&yr='.$season_year.'&sc='.$season_code.'&operation=entry" target="_blank">OUT SOLE COST</a></td>
												</tr>';

											}
											
											while (odbc_fetch_row($r)) {
												
												$season_code=odbc_result($r, "season");
												$season_year=odbc_result($r, "season_year");
												$outsole_part=odbc_result($r, "outsole_part");
												$outsole_part_desc=odbc_result($r, "outsole_part_desc");
											
											echo '<tr>
												<td>'.$season_code.$season_year.'</td>
												<td>'.$outsole_part.'</td>
												<td>'.$outsole_part_desc.'</td>
												<td><a class="btn btn-info" href="home_costing.php?m=outsole_cost_cal&os_part_no='.$outsole_part.'&yr='.$season_year.'&sc='.$season_code.'&operation=edit" target="_blank">Edit</a></td>
													 </tr>';
												
												}
											
											?>
										</tbody>
									</table>
											
								</div>
								<div class="panel-footer">
									<div id="check"></div>
								</div>
							</div>
						</div>
				</div>
			</div>
		</div>
	</div>
	<script type="text/javascript">
		
		$("document").ready(function(){

			 $("body").on("change",".material",function(event){
            		$(this).closest("tr").find(".supplier").val("");
            		$(this).closest("tr").find(".unit_price").val("0");
                	$(this).closest("tr").find(".shipment_mode").val("");
                	$(this).closest("tr").find(".landed_cost").val("0");
            });

			 $('body').on('keypress', '.material', function (event) {

	                var x = event.which;

	                if (x == 32) {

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


		})


	</script>
	

	<?php
}


function outsole_cost_cal() {
require("admin/connection.php");
$os_part_no = $_REQUEST['os_part_no'];
$operation = $_REQUEST['operation'];
$yr = $_REQUEST['yr'];
$season_year = $_REQUEST['yr'];
$sc = $_REQUEST['sc'];
$season_code = $_REQUEST['sc'];
$user_id = $_SESSION['SESS_MEMBER_ID'];

$desc=ReturnFieldValue("material_list","part_no='$os_part_no'","DESCRIPTION");




if($operation=="entry"){

$chk_outsole_part_no="";

$sql = strtoupper("SELECT PART_NO outsole_part_no,  COMPONENT_PART material,  ifsapp.Inventory_Part_API.Get_Description(CONTRACT, COMPONENT_PART)  materialdesc,QTY_PER_ASSEMBLY quantity, PRINT_UNIT uom, '' supplier, 0 unit_price,
'' shipment_mode, 0 landed_cost, 0 cost
FROM IFSAPP.PROD_STRUCTURE PS
WHERE PS.CONTRACT='UNIT1' AND CONSUMPTION_ITEM != 'Not Consumed' AND  PART_NO ='".$os_part_no."'");

$rs = odbc_exec($conn_ifs, $sql);


$qry="SELECT * FROM tbl_cost_outsole_family_basic WHERE season = '".$sc."' AND season_year = '".$yr."'";
$basic=odbc_exec($conn_db, $qry);

$outsole_id="";


}else{

	$chk_outsole_part_no=$os_part_no;

 $SQL ="SELECT * FROM [tbl_cost_outsole_master] WHERE outsole_part='".$os_part_no."' AND season='$season_code' AND season_year=$season_year";

$basic=odbc_exec($conn_db, $SQL);
	
$outsole_id=odbc_result($basic,"outsole_id");

$query="SELECT * FROM tbl_cost_outsole_dtls WHERE outsole_id=$outsole_id ORDER BY id";
$rs=odbc_exec($conn_db, $query);

}

?>
<form method="POST" action="home_costing.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="outsole_cost_form" id="outsole_cost_form" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
	<div class="sidebar">
		<ul>				
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<button type="submit" id="submit" value="Save"><li><a id="save"><img alt="" src="images/save.png" title="Save"></a></li></button>
			<li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
		</ul>
	</div>



<div class="main-area">
<div class="table-content">
<!-- <div class="headerbar"><div style="padding:1px;"><h4>OUT SOLE COST INFORMATION MANAGE</h4></div></div>	 -->	
<div class="container-fluid">
				<div class="row-fluid">

<input type="hidden" name="sql" id="outsole_mat_cost_submit" value="outsole_mat_cost_submit">
 <input type="hidden" name="chk_outsole_part_no" value="<?php echo $chk_outsole_part_no; ?>">
 <input type="hidden" name="outsole_id" value="<?php echo $outsole_id; ?>">
<!--<input type="hidden" name="out_sole_part_desc" value="<?php echo $desc; ?>"> -->
<input type="hidden" name="action" value="Save">
<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />

<div class="widget">
<div class="widget-title">
	<div class="row">
		<div class="col-md-1">
			Season
			<br/> <?php echo $sc.$yr; ?>
			<input type="hidden" name="season" id="season" value="<?php echo $sc;?>">
		<input type="hidden" name="season_year" id="season_year" value="<?php echo $yr;?>">
		
		</div>
		<div class="col-md-3">
			Outsole Part
		<input type="text" name="outsole_part" class="form-control" value="<?php echo $os_part_no; ?>">
		</div>

		<div class="col-md-8">
			Outsole Description
		<input type="text" name="outsole_part_desc" class="form-control" value="<?php echo $desc; ?>">
		</div>
	</div>

</div>
<div class="padded">

		<table class="table-condensed table-bordered" style="width:100%">
			<thead>
				<tr>
					<th colspan=2>PART</th>
					<th>UoM</th>
					<th>Consum</th>
					<th>Supplier</th>
					<th>Unit Price</th>
					<th>Shipment</th>
					<th>Ship Cost</th>
					<th>Value</th>
					<th><button type="button" class="btn btn-success" id="add_row"><i class="fa fa-plus"></i> </button></th>

				</tr>
				
			</thead>
			<tbody id="outsole_material_table_body">
				<?php 

				$x=0;
				$style="";
				$body_data="";
				$total=0;

				while (odbc_fetch_row($rs)) {

					$x++;


				$OUTSOLE_PART_NO=odbc_result($rs,"OUTSOLE_PART_NO");
				$MATERIAL=odbc_result($rs,"MATERIAL");
				$MATERIALDESC=odbc_result($rs,"MATERIALDESC");
				$QUANTITY=odbc_result($rs,"QUANTITY");
				$UOM=odbc_result($rs,"UOM");
				$SUPPLIER=odbc_result($rs,"SUPPLIER");
				$UNIT_PRICE=odbc_result($rs,"UNIT_PRICE");
				$SHIPMENT_MODE=odbc_result($rs,"SHIPMENT_MODE");
				$LANDED_COST=odbc_result($rs,"LANDED_COST");
				$COST=odbc_result($rs,"COST");
				
				$body_data.='<tr>
						<td><input type="text" id="material_'.$x.'" class="material" name="material[]" value="'.$MATERIAL.'"></td>
						<td><input type="text" class="materialdesc" name="materialdesc[]" id="materialdesc_'.$x.'" value="'.$MATERIALDESC.'"></td>
						<td><input type="text" id="um'.$x.'" class="input-mini" name="uom[]" value="'.$UOM.'"></td>
						<td><input type="text" class="input-mini QUANTITY"  name="QUANTITY[]" value="'.round($QUANTITY,5).'"></td>
						<td><input type="text" class="form-control supplier" name="supplier[]" id="supplier'.$x.'" value="'.$SUPPLIER.'" ></td>
						<td><input type="text" class="input-mini unit_price" name="unit_price[]" id="unit_price'.$x.'" value="'.round($UNIT_PRICE,5).'" ></td>
						<td><input type="text" class="form-control shipment_mode" name="shipment_mode[]" id="shipment_mode'.$x.'"  value="'.$SHIPMENT_MODE.'"></td>
							<td><input type="text" class="input-mini landed_cost" name="landed_cost[]"  id="landed_cost'.$x.'" value="'.$LANDED_COST.'"></td>
							<td><input type="text" class="input-mini value costing" name="value[]" value="'.$COST.'" ></td>
							<td><button type="button" class="btn btn-danger remove_row"><i class="fa fa-minus"></i></button>
							</td>

						</tr>';
				}

				echo $body_data;

				?>

			</tbody>
			
		</table>


	</div>
	<div class="panel-footer">
		<?php 

		$com_met_cost=odbc_result($basic,"common_mat_cost");
		$dev_cost_total=odbc_result($basic,"devlop_cost");
		$estrej_perc=odbc_result($basic,"rejection_percent");
		$outsole_rej_cost_total=$total*$estrej_perc*0.01;

		$grand_total = $total+$com_met_cost+$outsole_rej_cost_total+$dev_cost_total;

		?>
		<table width="100%" class=" text-right">
			<tr>
				<td colspan="7"><strong>DIRECT MATERIAL COST : </strong></td>
				<td><input type="text" name="component_totalcost" id="dm_cost_usd" class="component_total cost input-small text-right costval" value="<?php echo number_format((float)$total, 4, '.', '');?>"  /></td>
			</tr>
			<tr>
				<td colspan="6" style="width:67%;"><strong>COMMON MATERIAL & FINISHING COST : </strong></td>
				<td style="width:5%;"><input type="text" style="width:50px;" class="amu cmc" name="com_met_cost_amu" id="job_work_amu" value="<?php echo number_format((float)$com_met_cost, 4, '.', ''); ?>" /></td>
				<td style="width:15%;"><input type="text" class="input-small text-right costval" name="com_met_cost" id="com_met_cost" value="<?php echo number_format((float)$com_met_cost, 4, '.', ''); ?>" />
				</td>
			</tr>
			<tr>
				<td colspan="7" style="width:67%;"><strong>SUB TOTAL : MATERIALS COST : </strong></td>
				<td><input type="text" class="input-small text-right costval" name="sub_tot_met_cost" id="sub_tot_met_cost" value="<?php echo number_format((float)($total+$com_met_cost), 4, '.', ''); ?>" />
				</td>
			</tr>
			<tr>
				<td colspan="6" style="width:67%;"><strong>ESTIMATED REJECTION % : </strong></td>
				<td style="width:5%;"><input type="text" style="width:50px;" class="amu erc" name="outsole_rejection_per" id="outsole_rejection_per" value="<?php echo number_format((float)$estrej_perc, 4, '.', ''); ?>" class="input-mini" /></td>
				
				<td><input type="text" class="input-small text-right costval" id="reject_usd"  name="outsole_rej_cost_total" id="outsole_rej_cost_total" value="<?php echo number_format((float)$outsole_rej_cost_total, 4, '.', ''); ?>" /></td>
			</tr>
			<tr>
				<td colspan="7"><strong>TOTAL MATERIAL COST : </strong></td>
				<td><input type="text" class="input-small text-right costval" id="mat_cost_total" name="mat_cost_total" id="mat_cost_total" value="<?php echo number_format((float)($total+$com_met_cost+$outsole_rej_cost_total), 4, '.', ''); ?>" /></td>
			</tr>
			<tr>
				<td colspan="7" style="padding: 0px;">
					<strong>DEVELOPMENT COST : </strong>
				</td>
				<td valign="top"><input type="text" class="input-small text-right costval"  name="dev_cost" id="dev_cost" value="<?php echo number_format((float)$dev_cost_total, 4, '.', ''); ?>" />
				</td>
			</tr>
			<tr>
				<td colspan="7"><strong>OUT SOLE FACTORY COST : </strong></td>
				<td><input type="text" class="input-small text-right"  name="grand_total" id="grand_total" value="<?php echo number_format((float)$grand_total, 4, '.', '');?>" /></td>
			</tr>
			
		</tbody>
	</table>

	</div>

	

</form>
<script type="text/javascript">


$("document").ready(function(){




	var row_id = 1;

	var x=1000;

	var season=$("#season").val();
	var season_year=$("#season_year").val();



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

	$("body").on("click","#add_row",function(){
		x++;

		var row_data='<tr>'
		+'<td><input type="text" id="material_'+x+'" class="material" name="material[]" value=""></td>'
		+'<td><input type="text" class="materialdesc" name="materialdesc[]" id="materialdesc_'+x+'" value=""></td>'
		+'<td><input type="text" class="input-mini uom_val" id="um'+x+'" name="uom[]" value=""></td>'
		+'<td><input type="text" class="input-mini QUANTITY"  name="QUANTITY[]" value="0"></td>'
		+'<td><input type="text" class="form-control supplier" name="supplier[]" id="supplier'+x+'" value="" ></td>'
		+'<td><input type="text" class="input-mini unit_price" name="unit_price[]" id="unit_price'+x+'" value="0" ></td>'
		+'<td><input type="text" class="form-control shipment_mode" name="shipment_mode[]" id="shipment_mode'+x+'"  value=""></td>'
		+'<td><input type="text" class="input-mini landed_cost" name="landed_cost[]"  id="landed_cost'+x+'" value="0"></td>'
		+'<td><input type="text" class="input-mini value costing" name="value[]" value="0" ></td>'
		+'<td><button type="button" class="btn btn-danger remove_row"><i class="fa fa-minus"></i></button>'
		+'</td>'
		+'</tr>';

		$("#outsole_material_table_body").append(row_data);

	});

	$(document).on("click", ".remove_row", function() {
		if(confirm("Do you want to remove this row??")==true){
			$(this).closest("tr").remove();
			total_cost_cal();
			}	
	});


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

	

    function total_cost_cal(){
    	
    	materialCost = new MaterialCost("value");

    	$("#total_cost").html(materialCost.cost());
    	$("#cost").val(materialCost.cost());
    	$("#dm_cost_usd").val(materialCost.cost());

    	reject_calc();

    }


$("body").on("change",".value",function(){
		total_cost_cal();
	});



	$("body").on("change","#outsole_rejection_per",function(){
		reject_calc();
	});

     function reject_calc(){
    	var dm_cost=$("#dm_cost_usd").val();

    	if (isNaN(dm_cost) || dm_cost=="") 
			dm_cost=0;

		dm_cost=parseFloat(dm_cost);

    	var com_met_cost=$("#com_met_cost").val();
		
		if (isNaN(com_met_cost) || com_met_cost=="") 
			com_met_cost=0;

		com_met_cost=parseFloat(com_met_cost);

    	var mat_cost_total=dm_cost+com_met_cost;
    	$("#sub_tot_met_cost").val(mat_cost_total);

    	var reject_percent=$("#outsole_rejection_per").val();
    	var rejection=0;
    	var rp=parseFloat(reject_percent);
    		if (isNaN(rp) || rp=="") 
    			rp = 0;

    		if(rp>0)
    		rejection=mat_cost_total*(rp*0.01);

    	$("#reject_usd").val(rejection);

    	OutsoleCostcal();
    }


    $("body").on("change",".costval",function(){
    	OutsoleCostcal();
    })

    function OutsoleCostcal(){

    	var dm_cost_usd=$("#dm_cost_usd").val();
    	if(dm_cost_usd=="")
    		dm_cost_usd=0;
    	dm_cost_usd=parseFloat(dm_cost_usd);

    	var com_met_cost=$("#com_met_cost").val();
    	if(com_met_cost=="")
    		com_met_cost=0;
    	com_met_cost=parseFloat(com_met_cost);

    	var reject_usd=$("#reject_usd").val();
    	if(reject_usd=="")
    		reject_usd=0;
    	reject_usd=parseFloat(reject_usd);

    	var dev_cost=$("#dev_cost").val();
    	if(dev_cost=="")
    		dev_cost=0;
    	dev_cost=parseFloat(dev_cost);
		
		var mat_cost_total=dm_cost_usd+com_met_cost-reject_usd;
		$("#mat_cost_total").val(mat_cost_total);

    	var outsole_cost=dm_cost_usd+com_met_cost-reject_usd+dev_cost;

    	$("#grand_total").val(outsole_cost);
    }




function calculation(){

	$.when( total_cost_cal() ).done(function() {
		reject_calc();
	});

}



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

  							$('body').on('keypress', '.supplier', function (event) {

				                var x = event.which;
				                var material=$(this).closest("tr").find(".material").val();

				                if (x == 32) {

				                    var v2 = $(this).val().trim();

				                    
				                    var field_id = $(this).attr('id');
				                    

				                   var returnfield = "SUPPLIER_NAME+'##'+MODE+'##'+CAST(UNIT_PRICE as nvarchar(20))+'##'+PAYMENT_TYPE+'##'+cast(f_l_cost as nvarchar(20))+'##'+COUNTRY AS SUPPLIER_NAME, UNIT_PRICE";

				                    var dataSource = '<?php echo base64_encode("view_cost_supplier_freight_landed"); ?>';
				                   var ConditioN = " PART_NO='"+material+"' AND UPPER(SUPPLIER_NAME)  like UPPER('" + v2 + "%') AND season='"+season+"' AND season_year="+season_year+" order by supplier_name";

				                   console.log("SELECT "+returnfield+" FROM view_cost_supplier_freight_landed WHERE "+ConditioN);

				                    search_helper_ifs(dataSource, ConditioN, returnfield, field_id);
				                    $('#search_val').show();

				                    return false;
				                }else if(x==8){
									
									$(this).closest("tr").find(".unit_price").val("0");
				                	$(this).closest("tr").find(".shipment_mode").val("");
				                	$(this).closest("tr").find(".landed_cost").val("0");


				                	var id =$(this).attr("id");
				                	value_calculation(id);

				                	return false;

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

})

</script>
<?php
}




function outsole_mat_cost_submit() {
	
	/* echo "<pre>";
	print_r ($_POST);
	echo "</pre>";
	die(); */
	require('admin/connection.php');
	$user_id = $_SESSION['SESS_MEMBER_ID'];
	$_SESSION['SESS_prevFormID'] = "";
	if ($_SESSION['SESS_prevFormID'] == $_POST['user_from_id']):
		$msg = "Form Already Submitted ";
		message($msg);
		return false;
	endif;
	$_SESSION['SESS_prevFormID'] = $_POST['user_from_id'];
	$Return = odbc_autocommit($conn_db, FALSE);
	$entry_date = date('Y-m-d H:i:s');
	
	$outsole_part = $_POST['outsole_part'];
	$outsole_part_desc = $_POST['outsole_part_desc'];
	$season_code = $_POST['season'];
	$season = $_POST['season'];	
	$season_year = $_POST['season_year'];
	$compo_cost = $_POST['component_totalcost'];
	$common_mat_cost = $_POST['com_met_cost'];
	$sub_total_mat_cost = $_POST['sub_tot_met_cost'];
	$rejection_per = $_POST['outsole_rejection_per'];
	$rejection_value = $_POST['outsole_rej_cost_total'];
	$total_mat_cost = $_POST['mat_cost_total'];
	$develop_cost = $_POST['dev_cost'];
	$outsole_grand_total = $_POST['grand_total'];
	
	$val = '';
	
	$outsole_status = "";
	$outsole_id_pre = "";
	$outsole_id = $_POST["outsole_id"];

	$chk_outsole_part_no=$_POST["chk_outsole_part_no"];
	
	
	
	if (SeekRecord("tbl_cost_outsole_master", "season='$season_code' AND season_year='$season_year' AND outsole_part='$outsole_part'") && $outsole_part==$chk_outsole_part_no) {

			/*$outsole_id_pre = ReturnFieldValue("tbl_cost_outsole_master", "", "max(outsole_id) outsole_id_pre");
			$outsole_id = $outsole_id_pre + 1;*/

			$sqlmain = "UPDATE [tbl_cost_outsole_master]
			SET 
			 [total_comp_mat_cost]='$compo_cost'
			,[sub_total_mat_cost]='$sub_total_mat_cost'
			,[common_mat_cost]='$common_mat_cost'
			,[devlop_cost]='$develop_cost'
			,[rejection_percent]='$rejection_per'
			,[rejection_value]='$rejection_value'
			,[total_mat_cost]='$total_mat_cost'
			,[outsole_fact_cost]='$outsole_grand_total'
			WHERE [outsole_part]='$outsole_part' AND season='$season_code' AND season_year=$season_year";
			odbc_exec($conn_db, $sqlmain);

			odbc_exec($conn_db, "DELETE FROM tbl_cost_outsole_dtls WHERE outsole_id=$outsole_id");
		
		
	}else {

		$outsole_id_pre = ReturnFieldValue("tbl_cost_outsole_master", "", "max(outsole_id) outsole_id_pre");
			$outsole_id = $outsole_id_pre + 1;

			$sqlmain = "INSERT INTO [tbl_cost_outsole_master]		([outsole_id],[outsole_part],[outsole_part_desc],[season],[season_year],[total_comp_mat_cost],[sub_total_mat_cost],[common_mat_cost],[devlop_cost],[rejection_percent],[rejection_value],[total_mat_cost],[outsole_fact_cost],[user_id],[create_date],[status]) VALUES ($outsole_id,'$outsole_part','$outsole_part_desc','$season_code','$season_year','$compo_cost','$sub_total_mat_cost','$common_mat_cost','$develop_cost','$rejection_per','$rejection_value','$total_mat_cost','$outsole_grand_total','$user_id','$entry_date',1)";
			odbc_exec($conn_db, $sqlmain);
	}
	

		if (isset($_POST["material"])) {
			foreach ($_POST["material"] as $i => $sl1) {

				$material = $_POST["material"][$i];
				$materialdesc = $_POST["materialdesc"][$i];
				$quantity = $_POST["QUANTITY"][$i];
				$uom = $_POST["uom"][$i];
				$supplier = $_POST["supplier"][$i];
				$unit_price = $_POST["unit_price"][$i];
				$shipment_mode = $_POST["shipment_mode"][$i];
				$landed_cost = $_POST["landed_cost"][$i];
				$cost = $_POST["value"][$i];
				
				$q="INSERT INTO tbl_cost_outsole_dtls 
				(outsole_id,season,season_year,outsole_part_no,material,materialdesc,quantity,uom,supplier,unit_price,shipment_mode,landed_cost,cost,user_id,create_date)
				VALUES
				($outsole_id,'$season','$season_year','$outsole_part','$material','$materialdesc','$quantity','$uom','$supplier','$unit_price','$shipment_mode','$landed_cost','$cost','$user_id','$entry_date')";

				odbc_exec($conn_db, $q);

				}
			} 
		

	if (!odbc_error()) {
		odbc_commit($conn_db);
		?>
			<script language="javascript">alert("Cost Save Successfully");</script>
		<?php
	} else {
		?>
			<script language="javascript">alert("operation fail");</script>
		<?php
		odbc_rollback($conn_db);
	}
	
	odbc_close($conn_db);
	search_outsole_cost_list();
	
}

