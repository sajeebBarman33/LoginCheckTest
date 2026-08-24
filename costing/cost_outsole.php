<?php

if(isset($_GET["token"]) 
	&& $_GET["token"]=="outsole_cost_check"
	&& isset($_GET["os_part_no"])
	&& isset($_GET["season"])
	&& isset($_GET["season_year"])
){
	if(file_exists("admin/connection.php")){
		require "admin/connection.php";
	}else{
		require "../admin/connection.php";
	}

	$os_part_no=$_GET["os_part_no"];
	$season=$_GET["season"];
	$season_year=$_GET["season_year"];

	$q="SELECT count(*) count FROM tbl_cost_outsole_master WHERE outsole_part='$os_part_no' AND season='$season' AND season_year=$season_year ";

	$r=odbc_exec($conn_db, $q);

	echo odbc_result($r,"count");
exit;
}



function get_material_list_from_ifs(){

	if(file_exists("admin/connection.php")){
		require "admin/connOracle.php";
		require "admin/connection.php";
	}else{
		require "../admin/connOracle.php";
		require "../admin/connection.php";
	}


	odbc_exec($conn_db, "DELETE FROM tbl_material_price_ifs");
    
	    $query_o = strtoupper("SELECT VENDOR_NO SUPPLIER_CODE,SUPPLIER_API.GET_Vendor_Name(VENDOR_NO) SUPPLIER_NAME,
	PART_NO,PURCHASE_PART_API.Get_Description(contract,PART_NO) PART_DESC,Inventory_Part_API.Get_Unit_Meas(Contract, Part_No)  UOM,
	LIST_PRICE, CURRENCY_CODE, (SELECT COUNTRY FROM SUPPLIER_INFO_GENERAL WHERE SUPPLIER_ID=PPS.VENDOR_NO) COUNTRY
	FROM PURCHASE_PART_SUPPLIER PPS
	WHERE CONTRACT='UNIT1' ");
    
    //echo($query);
    $stid = oci_parse($Oconn, $query_o);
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




// outsole structure pull

           odbc_exec($conn_db,"DELETE FROM tbl_outsole_structure_ifs");


			$q="SELECT h.PART_NO , 
			PS.COMPONENT_PART MATERIAL,
			 ifsapp.Inventory_Part_API.Get_Description(PS.CONTRACT, PS.COMPONENT_PART) MATERIAL_DESC,
			 ifsapp.INVENTORY_PART_API.Get_Unit_Meas(PS.Contract,PS.Component_Part) UoM , PS.QTY_PER_ASSEMBLY
			 FROM IFSAPP.PROD_STRUCTURE_HEAD_CFV h
			 LEFT OUTER JOIN IFSAPP.PROD_STRUCTURE PS on H.PART_NO= PS.PART_NO and H.ENG_CHG_LEVEL=PS.ENG_CHG_LEVEL AND 
			 PS.CONSUMPTION_ITEM != 'Not Consumed'
			 where h.PART_NO LIKE '27-%' and h.contract='UNIT1' and h.BOM_TYPE='Manufacturing'
			 and  h.ENG_CHG_LEVEL= (select max(ENG_CHG_LEVEL) from PROD_STRUCTURE_HEAD_CFV    where PART_NO=h.PART_NO and contract='UNIT1' and BOM_TYPE='Manufacturing')
			 and nvl(PS.COMPONENT_PART,'0') != '0'";



			$stid2 = oci_parse($Oconn, $q);
		    $x    = oci_execute($stid2);
		    $arr  = array();
		    $x    = 0;

			$values="";
		    
		    while ($row = oci_fetch_array($stid2, OCI_ASSOC + OCI_RETURN_NULLS)) {

		    $PART_NO=$row["PART_NO"];
			$MATERIAL=$row["MATERIAL"];
			$MATERIAL_DESC=str_replace($row["MATERIAL_DESC"],"'","");
			$UOM=str_replace($row["UOM"],"'","");
			$QTY_PER_ASSEMBLY=$row["QTY_PER_ASSEMBLY"];
		        
		            $values.="UNION ALL SELECT 
					'$PART_NO' PART_NO ,
					'$MATERIAL' MATERIAL ,
					'$MATERIAL_DESC' MATERIAL_DESC ,
					'$UOM' UOM ,
					 $QTY_PER_ASSEMBLY QTY_PER_ASSEMBLY ";
		    }

		    $values= ltrim($values,"UNION ALL");

				$query="INSERT INTO [tbl_outsole_structure_ifs]
		           ([PART_NO]
		           ,[MATERIAL]
		           ,[MATERIAL_DESC]
		           ,[UOM]
		           ,[QTY_PER_ASSEMBLY]
		           ) 
		           $values ";

		           odbc_exec($conn_db, $query);





    oci_close($Oconn);
    odbc_close($conn_db);
  
    
}



function get_material_list_from_ifs__2(){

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

		$supplier_code=odbc_result($r,"supplier_code");
		$supplier_name=str_replace(odbc_result($r,"supplier_name"),"'","");
		$PART_NO=odbc_result($r,"PART_NO");
		$PART_DESC= str_replace(odbc_result($r,"PART_DESC"),"'","");
		$UOM=str_replace(odbc_result($r,"UOM"),"'","");
		$LIST_PRICE=odbc_result($r,"LIST_PRICE");
		$CURRENCY_CODE=str_replace(odbc_result($r,"CURRENCY_CODE"),"'","");
		$COUNTRY=str_replace(odbc_result($r,"COUNTRY"),"'","");

		/*$values="SELECT 
				'$supplier_code' supplier_code ,
				'$supplier_name' supplier_name ,
				'$PART_NO' PART_NO ,
				'$PART_DESC' PART_DESC ,
				'$UOM' UOM ,
				 $LIST_PRICE LIST_PRICE ,
				'$CURRENCY_CODE' CURRENCY_CODE ,
				'$COUNTRY' COUNTRY ";*/

					$values=" 
				'$supplier_code' ,
				'$supplier_name'  ,
				'$PART_NO'  ,
				'$PART_DESC'  ,
				'$UOM'  ,
				 $LIST_PRICE  ,
				'$CURRENCY_CODE'  ,
				'$COUNTRY'  ";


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
										<br/>
										<div class="form-control">
										<input type="radio" name="source" value="tbl_sample_info" checked="check"> Sample
									</div>
										<div class="form-control">
										<input type="radio" name="source" value="view_im_order_with_sample"> Order
									</div>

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
	$source=$_POST["source"];

if($source=="tbl_sample_info"){
	$con_season=" s.season='$season' and s.season_year=$season_year";
}else{
	$con_season=" s.ord_season='$season' and s.ord_season_year=$season_year";
}



	$query="SELECT m.supplier_code, m.supplier_name, x.MATERIAL, x.MATERIALDESC, x.UOM, m.PURCHASE_UOM,  m.list_price,m.currency_code, m.country, s.mode, s.freight_cost, s.landed_cost from (
	select distinct ltrim(rtrim(b.material)) material, ltrim(rtrim(b.MATERIALDESC)) MATERIALDESC, b.UOM from 
	$source s 
	left outer join 
	tbl_bom b on s.BOM_no=b.bom_no
	where $con_season
	)x
	left outer join 
	tbl_material_price_ifs m on x.MATERIAL=m.part_no
	left outer join tbl_cost_shipment_mode_fright_landed s on m.country=s.country 
	and left(m.part_no , CHARINDEX ('-' ,m.part_no)-1)=left(s.material_like , CHARINDEX ('-' ,s.material_like)-1)
	and s.season='$season' and s.season_year=$season_year
	where (x.MATERIAL not like('Searching%') and x.MATERIAL<>'') 
	order by x.MATERIAL, m.supplier_code, m.country";


	if($source=="tbl_sample_info"){

		$_SESSION [$_SESSION ['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'sample_material_list_'.$season.$season_year;
	}else{
		$_SESSION [$_SESSION ['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'order_material_list_'.$season.$season_year;
	}

	$_SESSION [$_SESSION ['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $query;
	?>

	<div class="col-md-9" style="font-size: 14px; padding: 10px; ">
		If your download doesn't start after 10 seconds, <a href="write_excel.php" target="_blank"><u style="font-size: 16px;">click here to download manually</u></a>
	</div>

	</div>

	<script type="text/javascript">
		header("location:write_excel.php");
	</script>

	<?php 
	
}



function season_wise_outsole_structure_material_with_ifs_price(){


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
								<input type="hidden" name="sql" value="season_wise_outsole_structure_material_with_ifs_price_submit">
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

function season_wise_outsole_structure_material_with_ifs_price_submit(){

	season_wise_outsole_structure_material_with_ifs_price();

	include "admin/connection.php";

	$season=$_POST["season"];
	$season_year=$_POST["season_year"];


	$query=" SELECT  m.supplier_code, m.supplier_name,x.MATERIAL, x.MATERIAL_DESC, x.UOM, m.PURCHASE_UOM,  m.list_price,m.currency_code, m.country, s.mode, s.freight_cost, s.landed_cost from (
		select distinct  o.PART_NO,o.material, o.MATERIAL_DESC, o.UOM  from 
		tbl_sample_info s 
		left outer join 
		tbl_bom b on s.BOM_no=b.bom_no and b.MATERIAL like '27-%'
		left outer join
		tbl_outsole_structure_ifs o on o.PART_NO=b.MATERIAL
		where s.season='$season' and s.season_year=$season_year AND  o.MATERIAL is not null
		)x
		left outer join 
		tbl_material_price_ifs m on x.MATERIAL=m.part_no
		left outer join tbl_cost_shipment_mode_fright_landed s on m.country=s.country 
		and left(m.part_no , CHARINDEX ('-' ,m.part_no)-1)=left(s.material_like , CHARINDEX ('-' ,s.material_like)-1)
		and s.season='$season' and s.season_year=$season_year
		order by x.MATERIAL, m.supplier_code, m.country";


	$_SESSION [$_SESSION ['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'outsole_material_list_'.$season.$season_year;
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

											OUTSOLE STATUS
											<select class="form-control" name="outsole_status">
												<option value="All">All</option>
												<option value="Pending">Pending</option>
												<option value="Incomplete" >Incomplete</option>
												<option value="Complete" >Complete</option>
												<option value="" ></option>
											</select>
											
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
	$status_outsole=$_POST['outsole_status'];

	$out_sole_part = $_POST['out_sole_part'];

	$str_con="";
	if($status_outsole!="All"){
		$str_con="and outsole_status='$status_outsole'";
	}

	$q="SELECT * from tbl_cost_outsole_master WHERE season='$season' AND season_year=$season_year AND outsole_part like '%$out_sole_part%' ";

	$q="SELECT '$season' season, $season_year season_year,  * from (
	SELECT  distinct b.MATERIAL outsole_part, b.materialdesc outsole_part_desc, '' outsole_status
				from tbl_sample_info o left outer join tbl_bom b on o.Bom_no=b.BOM_NO
				left outer join tbl_cost_outsole_master p on p.outsole_part=b.MATERIAL and p.season='$season' and p.season_year=$season_year
				where isnull(b.MATERIAL,'') like '27-%' and p.outsole_part is null
				and o.season='$season' and o.season_year=$season_year
				UNION ALL 
				select outsole_part, outsole_part_desc, outsole_status  from tbl_cost_outsole_master WHERE season='$season' AND season_year=$season_year 
			) x WHERE outsole_part like '%$out_sole_part%' ".$str_con;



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
											OUTSOLE STATUS
											<select class="form-control" name="outsole_status">
												<option value="All">All</option>
												<option value="Pending">Pending</option>
												<option value="Incomplete" >Incomplete</option>
												<option value="Complete" >Complete</option>
												<option value="" ></option>
											</select>
											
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
											<th>OUT SOLE STATUS</th>
											<th>ACTION</th>
											
										</tr></thead>
										<tbody>
											<?php

											/*if(SeekRecord("material_list m left outer join  tbl_cost_outsole_master o on m.part_no=o.outsole_part and o.season='$season_code' AND o.season_year=$season_year","  m.part_no='$out_sole_part' and o.outsole_part is null ")&& $out_sole_part!=""){

												$DESCRIPTION=ReturnFieldValue("material_list","part_no='$out_sole_part'","DESCRIPTION");

												echo '<tr>
												<td>'.$season_code.$season_year.'</td>
												<td>'.$out_sole_part.'</td>
												<td>'.$DESCRIPTION.'</td>
												<td><a class="btn btn-primary" href="home_costing.php?m=outsole_cost_cal&os_part_no='.$out_sole_part.'&yr='.$season_year.'&sc='.$season_code.'&operation=entry" target="_blank">OUT SOLE COST</a></td>
												</tr>';

											}*/
											
											while (odbc_fetch_row($r)) {
												
												$season_code=odbc_result($r, "season");
												$season_year=odbc_result($r, "season_year");
												$outsole_part=odbc_result($r, "outsole_part");
												$outsole_part_desc=odbc_result($r, "outsole_part_desc");
												$outsole_status=odbc_result($r, "outsole_status");
											
											echo '<tr>
												<td>'.$season_code.$season_year.'</td>
												<td>'.$outsole_part.'</td>
												<td>'.$outsole_part_desc.'</td>
												<td>'.$outsole_status.'</td>
												<td>';
												if($outsole_status==""){
												echo '<a class="btn btn-primary" href="home_costing.php?m=outsole_cost_cal&os_part_no='.$outsole_part.'&yr='.$season_year.'&sc='.$season_code.'&operation=entry" target="_blank">Create</a>';

												}else{
												echo '<a class="btn btn-info" href="home_costing.php?m=outsole_cost_cal&os_part_no='.$outsole_part.'&yr='.$season_year.'&sc='.$season_code.'&operation=edit" target="_blank">Edit</a>';
											}

											echo '</td>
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


function g1_g2_outsole_cost(){
	/*href="home_costing.php?m=outsole_cost_cal&os_part_no='.$out_sole_part.'&yr='.$season_year.'&sc='.$season_code.'&operation=entry" target="_blank">OUT SOLE COST</a>*/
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
				<div style="padding:1px;"><h4>GROUP 1&2 OUTSOLE COST</h4></div>
			</div>
			<div class="container-fluid">
				<div class="row-fluid">
					<form method="get" action="home_costing.php" class="form-horizontal">
						<input type="hidden" name="m" value="outsole_cost_cal">
						<input type="hidden" name="operation" value="entry">
						<input type="hidden" name="req_from" value="GROUP 1&2">
						<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
						<div class="col-md-3">
							<div class="widget">
								<div class="widget-title"><h5>SEARCH AREA</h5></div>
								<div class="padded">				
									SEASON :
												<select name="sc" id="season" required="required" class="os_chk input-small">
													<option value="SS">SS</option>
													<option value="AW">AW</option>
												</select>
											
											<select name="yr" id="season_year"  required="required"  class="input-small os_chk">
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
											<input type="text" name="os_part_no" id="os_part_no"  class="form-control material os_chk" >
											
								</div>
								<div class="panel-footer">
									<button type="submit" class="btn btn-success" id="create_button">Create</button>
								</div>
							</div>
						</div>
					</form>

					<script type="text/javascript">
						$("document").ready(function(){

							$("body").on("change",".os_chk",function(){
								var season=$("#season").val();
								var season_year=$("#season_year").val();
								var os_part_no=$("#os_part_no").val();

								

								if(season!="" && season_year!="" && os_part_no!=""){
									$.ajax({
										url:"costing/cost_outsole.php",
										data:{token:"outsole_cost_check",season:season, season_year:season_year, os_part_no:os_part_no},
										beforeSend:function(){
											$("#create_button").attr("disabled",false);

										},
										success:function(result){
											
											if(result==1){

												$("#create_button").attr("disabled",true);
												alert("Outsole "+os_part_no+" already available in cost list.");
											}

										}



									})
								}


							})

						})
					</script>
<!-- 	<a class="btn btn-primary" href="home_costing.php?m=outsole_cost_cal&os_part_no='.$out_sole_part.'&yr='.$season_year.'&sc='.$season_code.'&operation=entry" target="_blank">OUT SOLE COST</a> -->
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

	$req_from="";
	if(isset($_REQUEST["req_from"]))
		$req_from=$_REQUEST["req_from"];



	$desc="";


	$article_note="";
	$remarks="";
	$outsole_season="";
	$outsole_season_year="";
	$outsole_type="";
	$outsole_status="";

	$source="";


	if($operation=="entry"){

	$chk_outsole_part_no="";

	/*$sql = strtoupper("SELECT PART_NO outsole_part_no,  COMPONENT_PART material,  ifsapp.Inventory_Part_API.Get_Description(CONTRACT, COMPONENT_PART)  materialdesc,QTY_PER_ASSEMBLY quantity, PRINT_UNIT uom, '' supplier, 0 unit_price,
	'' shipment_mode, 0 landed_cost, 0 cost
	FROM IFSAPP.PROD_STRUCTURE PS
	WHERE PS.CONTRACT='UNIT1' AND CONSUMPTION_ITEM != 'Not Consumed' AND  PART_NO ='".$os_part_no."'");*/

	//(select COST_TEMPLATE_ID from ifsapp.PART_COST where contract='UNIT1' AND part_no='$os_part_no' AND COST_SET=2)


	$source=ReturnFieldValueIFS("ifsapp.PART_COST","contract='UNIT1' AND part_no='$os_part_no' AND COST_SET=2","COST_TEMPLATE_ID");



	/*$sql = strtoupper("SELECT PS.PART_NO outsole_part_no,  COMPONENT_PART material,  ifsapp.Inventory_Part_API.Get_Description(PS.CONTRACT, COMPONENT_PART)  materialdesc,QTY_PER_ASSEMBLY quantity, PRINT_UNIT uom, '' supplier, 0 unit_price,
	'' shipment_mode, 0 landed_cost, 0 cost, ".'PSH."CF$_ARTICLE_NOTE" as ARTICLE_NOTE'." 
	FROM IFSAPP.PROD_STRUCTURE PS, PROD_STRUCTURE_HEAD_CFV psh
	WHERE
	ps.part_no=psh.part_no
	and ps.contract=ps.contract
	and  PS.CONTRACT='UNIT1' AND PS.CONSUMPTION_ITEM != 'Not Consumed' AND  PS.PART_NO ='".$os_part_no."'");
*/

 $sql = strtoupper("SELECT o.PART_NO outsole_part_no,  o.material, o.material_desc materialdesc, o.QTY_PER_ASSEMBLY quantity, o.uom, '' supplier, 0 unit_price, '' shipment_mode, 0 landed_cost, 0 cost, o.ARTICLE_NOTE 
	FROM tbl_outsole_structure_ifs o WHERE PART_NO ='".$os_part_no."'");

	$sql=strtoupper($sql);



	$rs1 = odbc_exec($conn_db, $sql);
	$rs = odbc_exec($conn_db, $sql);



	$qry="SELECT * FROM tbl_cost_outsole_family_basic WHERE season = '".$sc."' AND season_year = '".$yr."'";
	$basic=odbc_exec($conn_db, $qry);

	$outsole_id="";
	$desc=ReturnFieldValue("material_list","part_no='$os_part_no'","DESCRIPTION");

	}else{

		$chk_outsole_part_no=$os_part_no;

	 $SQL ="SELECT * FROM [tbl_cost_outsole_master] WHERE outsole_part='".$os_part_no."' AND season='$season_code' AND season_year=$season_year";

	$basic=odbc_exec($conn_db, $SQL);

//	$article_note=odbc_result($basic,"article_note");




	$remarks=odbc_result($basic,"remarks");
	$outsole_season=odbc_result($basic,"outsole_season");
	$outsole_season_year=odbc_result($basic,"outsole_season_year");
	$outsole_type=odbc_result($basic,"outsole_type");
	$outsole_status=odbc_result($basic,"outsole_status");
		
	$outsole_id=odbc_result($basic,"outsole_id");
	$desc=odbc_result($basic,"outsole_part_desc");
	$source=odbc_result($basic,"source");

	$query="SELECT * FROM tbl_cost_outsole_dtls WHERE outsole_id=$outsole_id ORDER BY id";

	$rs=odbc_exec($conn_db, $query);
	$rs1=odbc_exec($conn_db, $query);



	}

$article_note=ReturnFieldValue("tbl_outsole_structure_ifs","PART_NO ='".$os_part_no."'","article_note");


	?>
	<form method="POST" action="home_costing.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="outsole_cost_form" id="outsole_cost_form" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
			<input type="hidden" name="req_from" value="<?php echo $req_from;?>">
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
				Price Season
				<br/> <?php echo $sc.$yr; ?>
				<input type="hidden" name="season" id="season" value="<?php echo $sc;?>">
			<input type="hidden" name="season_year" id="season_year" value="<?php echo $yr;?>">
			
			</div>
			<div class="col-md-3">
				Outsole Part
			<input type="text" name="outsole_part" class="form-control" value="<?php echo $os_part_no; ?>">
			</div>

			<div class="col-md-6">
				Outsole Description
			<input type="text" name="outsole_part_desc" class="form-control" value="<?php echo $desc; ?>">
			</div>

			<div class="col-md-2">
				Outsole Type <?php echo $source;?>
				<input type="hidden" name="source" value="<?php echo $source;?>">
				<br/>
				<select name="outsole_type"  class="form-control input-sm" required="required">
						<option value="" <?php if($outsole_type=="") echo "selected"; ?>></option>
						<option value="Import" <?php if($outsole_type=="Import") echo "selected"; ?>>Import</option>
						<option value="Mold" <?php if($outsole_type=="Mold") echo "selected"; ?>>Mold</option>
					</select>
				</div>
		</div>

		<div class="row">
			<div class="col-md-2">
				Outsole Season
				<br/>
				<select name="outsole_season"  class="input-mini">
						<option value="" <?php if($outsole_season=="") echo "selected"; ?>></option>
						<option value="SS" <?php if($outsole_season=="SS") echo "selected"; ?>>SS</option>
						<option value="AW" <?php if($outsole_season=="AW") echo "selected"; ?>>AW</option>
					</select>
				
				<select name="outsole_season_year"  class="input-mini">
					<option value="<?php echo $outsole_season_year;?>" <?php if($outsole_season=="AW") echo "selected"; ?>><?php echo $outsole_season_year;?></option>
						<?php
						
						$i = date("y") - 2;
						$j = date("y") + 3;
						for ($i; $i < ($j); $i++) {
						echo '<option value="'.$i.'"';
						if ($outsole_season_year == $i) echo "Selected";
						echo '>'.$i.'</option>';
						}
						?>
					</select>
			
			</div>
			<div class="col-md-2">
				Outsole Status 

				<select class="form-control" name="outsole_status">
					
					<option value="Pending" <?php if($outsole_status=="Pending") echo "selected"; ?>>Pending</option>
					<option value="Incomplete" <?php if($outsole_status=="Incomplete") echo "selected"; ?>>Incomplete</option>
					<option value="Complete" <?php if($outsole_status=="Complete") echo "selected"; ?>>Complete</option>
				</select>
			
			</div>

			<div class="col-md-3">
				Article Note
			<input type="text" name="article_note" class="form-control" value="<?php echo $article_note; ?>">
			</div>
			<div class="col-md-5">
				Remarks
			<input type="text" name="remarks" class="form-control" value="<?php echo $remarks; ?>">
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
							<td><input type="text" id="material_'.$x.'" class="material input-medium" name="material[]" value="'.$MATERIAL.'"></td>
							<td><input type="text" class="materialdesc" name="materialdesc[]" id="materialdesc_'.$x.'" value="'.$MATERIALDESC.'"></td>
							<td><input type="text" id="um'.$x.'" class="input-mini" name="uom[]" value="'.$UOM.'"></td>
							<td><input type="text" class="input-mini QUANTITY"  name="QUANTITY[]" value="'.round($QUANTITY,5).'"></td>
							<td><input type="text" class="form-control supplier" name="supplier[]" id="supplier'.$x.'" value="'.$SUPPLIER.'" ></td>
							<td><input type="text" class="input-mini unit_price" name="unit_price[]" id="unit_price'.$x.'" value="'.round($UNIT_PRICE,5).'" ></td>
							<td><input type="text" class="form-control input-small shipment_mode" name="shipment_mode[]" id="shipment_mode'.$x.'"  value="'.$SHIPMENT_MODE.'"></td>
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
			+'<td><input type="text" id="material_'+x+'" class="material input-medium" name="material[]" value=""></td>'
			+'<td><input type="text" class="materialdesc" name="materialdesc[]" id="materialdesc_'+x+'" value=""></td>'
			+'<td><input type="text" class="input-mini uom_val" id="um'+x+'" name="uom[]" value=""></td>'
			+'<td><input type="text" class="input-mini QUANTITY"  name="QUANTITY[]" value="0"></td>'
			+'<td><input type="text" class="form-control supplier" name="supplier[]" id="supplier'+x+'" value="" ></td>'
			+'<td><input type="text" class="input-mini unit_price" name="unit_price[]" id="unit_price'+x+'" value="0" ></td>'
			+'<td><input type="text" class="form-control shipment_mode  input-small" name="shipment_mode[]" id="shipment_mode'+x+'"  value=""></td>'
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
					            	console.log(PARTNO);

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

					          /*  $('body').on('blur', '.materialdesc', function (event) {
					                var mat_id = $(this).attr('id').split("_", 2);
					                var materiald_id = "material_" + mat_id[1];
					                var uom_id = "um" + mat_id[1];
					                var new_val = $(this).val();
					                var dataSource = '<?php echo base64_encode("material_list"); ?>';

					                ajax_ReturnField_Value_ifs(dataSource, "DESCRIPTION='" + new_val + "'", "PART_NO", materiald_id);
					                ajax_ReturnField_Value_ifs(dataSource, "DESCRIPTION='" + new_val + "'", "UNIT_MEAS", uom_id);
					            });
	*/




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
	
	$req_from="";
	if(isset($_POST["req_from"]))
		$req_from=$_POST["req_from"];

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

	$outsole_status=$_POST["outsole_status"];
	$article_note=$_POST["article_note"];
	$outsole_season=$_POST["outsole_season"];
	$outsole_season_year=$_POST["outsole_season_year"];
	$outsole_type=$_POST["outsole_type"];
	$remarks=$_POST["remarks"];
	$source=$_POST["source"];

	if ($outsole_season_year=="")
		$outsole_season_year=0;

	
	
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

			,[outsole_status]='$outsole_status'
			,[article_note]='$article_note'
			,[outsole_season]='$outsole_season'
			,[outsole_season_year]='$outsole_season_year'
			,[outsole_type]='$outsole_type'
			,[remarks]='$remarks'

			WHERE [outsole_part]='$outsole_part' AND season='$season_code' AND season_year=$season_year";
			odbc_exec($conn_db, $sqlmain);

			odbc_exec($conn_db, "DELETE FROM tbl_cost_outsole_dtls WHERE outsole_id=$outsole_id");
		
		
	}else {

		$outsole_id_pre = ReturnFieldValue("tbl_cost_outsole_master", "", "max(outsole_id) outsole_id_pre");
			$outsole_id = $outsole_id_pre + 1;

			$sqlmain = "INSERT INTO [tbl_cost_outsole_master] ([outsole_id],[outsole_part],[outsole_part_desc],[season],[season_year],[total_comp_mat_cost],[sub_total_mat_cost],[common_mat_cost],[devlop_cost],[rejection_percent],[rejection_value],[total_mat_cost],[outsole_fact_cost],[user_id],[create_date],[status],article_note,outsole_season,outsole_season_year,outsole_type,remarks,outsole_status, source) VALUES ($outsole_id,'$outsole_part','$outsole_part_desc','$season_code','$season_year','$compo_cost','$sub_total_mat_cost','$common_mat_cost','$develop_cost','$rejection_per','$rejection_value','$total_mat_cost','$outsole_grand_total','$user_id','$entry_date',1,'$article_note','$outsole_season',$outsole_season_year,'$outsole_type','$remarks','$outsole_status','$source')";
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
	if($req_from==""){
	search_outsole_cost_list();
	}else{
		g1_g2_outsole_cost();
	}
	
}

function export_2_xls($file_name,$rs)
{
 //require_once dirname(__FILE__) . '/Classes/PHPExcel.php';
	require_once 'Classes/PHPExcel.php';

	/** Error reporting */
	error_reporting(E_ALL);
	ini_set('display_errors', TRUE);
	ini_set('display_startup_errors', TRUE);
	date_default_timezone_set('Europe/London');

	if (PHP_SAPI == 'cli')
		die('This example should only be run from a Web Browser');

	// Create new PHPExcel object
	$objPHPExcel = new PHPExcel();

	// Set document properties
	$objPHPExcel->getProperties()->setCreator("Abid")
								 ->setLastModifiedBy("abid")
								 ->setTitle("Office 2007 XLSX")
								 ->setSubject("Office 2007 XLSX");


	$objPHPExcel->setActiveSheetIndex(0);
	$rowCount = 1;

	$x="A";

	$cFields = odbc_num_fields($rs);

	for ($n=1; $n<=$cFields; $n++)
			   {
			   
			    $objPHPExcel->getActiveSheet()->SetCellValue($x."1",str_replace("_", " ", odbc_field_name($rs, $n)));
				$x++;
			   }
			   
			$cell_no=2;
			   while(odbc_fetch_row($rs))
			   {
				
				$x="A";
			      for ($n=1; $n<=$cFields; $n++)
					     {
						 $cell = odbc_result($rs, $n);
						
			            $objPHPExcel->getActiveSheet()->SetCellValue($x.$cell_no, $cell);
			     $x++;					
					}
				
				 $cell_no++;
				 }

	// Redirect output to a client’s web browser (Excel2007)
	header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
	header('Content-Disposition: attachment;filename="'.$file_name.'.xlsx"');
	header('Cache-Control: max-age=0');
	// If you're serving to IE 9, then the following may be needed
	header('Cache-Control: max-age=1');

	// If you're serving to IE over SSL, then the following may be needed
	header ('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
	header ('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT'); // always modified
	header ('Cache-Control: cache, must-revalidate'); // HTTP/1.1
	header ('Pragma: public'); // HTTP/1.0

	$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
	$objWriter->save('php://output');

}

function outsole_detail_cost_report(){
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
						<input type="hidden" name="sql" value="outsole_detail_cost_report_result">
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

											OUTSOLE STATUS
											<select class="form-control" name="outsole_status">
												<option value="All">All</option>
												<option value="Pending">Pending</option>
												<option value="Incomplete" >Incomplete</option>
												<option value="Complete" >Complete</option>
												<option value="" ></option>
											</select>
											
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

	<?php
}
function outsole_detail_cost_report_result(){
	include("admin/connection.php");
	
	$season_code = $_POST["season_code"];
	$season_year = $_POST["season_year"];
	$out_sole_part = $_POST["out_sole_part"];
	$outsole_status= $_POST["outsole_status"];
	$condition = "";

	if($out_sole_part!="")
		$condition.=" AND m.outsole_part='$out_sole_part' ";


	if($outsole_status!="All")
		$condition.=" AND m.outsole_part='$outsole_status' ";


	$main_query="SELECT * from (
  select outsole_id
      ,outsole_part
      ,outsole_part_desc
      ,season
      ,season_year
      ,total_comp_mat_cost
      ,common_mat_cost
      ,sub_total_mat_cost
      ,rejection_percent
      ,rejection_value
      ,total_mat_cost
      ,devlop_cost
      ,outsole_fact_cost
      ,user_id
      ,update_by
      ,create_date
      ,update_date
      ,status
      ,article_note
      ,outsole_season
      ,outsole_season_year
      ,outsole_type
      ,remarks
      ,outsole_status
	,element +'_'+col col, 
    convert(nvarchar(100),value) value
  from
  (
  SELECT 
	   outsole_id
      ,outsole_part
      ,outsole_part_desc
      ,season
      ,season_year
      ,total_comp_mat_cost
      ,common_mat_cost
      ,sub_total_mat_cost
      ,rejection_percent
      ,rejection_value
      ,total_mat_cost
      ,devlop_cost
      ,outsole_fact_cost
      ,user_id
      ,update_by
      ,create_date
      ,update_date
      ,status
      ,article_note
      ,outsole_season
      ,outsole_season_year
      ,outsole_type
      ,remarks
      ,outsole_status
      ,source, ELEMENT+'_'+  CAST(ROW_NUMBER() OVER(PARTITION BY outsole_part_no,element ORDER BY outsole_part_no,element) AS varchar(100)) AS ELEMENT,
   outsole_part_no, a_material, b_quantity, c_unit_price, d_cost FROM (
   select m.*,
	outsole_part_no,
case 
when SUBSTRING(material,1,2) ='46' then 'HEEL'
when SUBSTRING(material,1,2) ='47' then 'TPR'
when SUBSTRING(material,1,2) ='48' then 'WELT'
when SUBSTRING(material,1,2) in('08','09') then 'FOOTBED'
when SUBSTRING(material,1,2) ='27' then 'IMPORT'
ELSE 'OTHERS' END element, material a_material, quantity b_quantity, unit_price c_unit_price, cost d_cost
    from
     tbl_cost_outsole_master m inner join
     tbl_cost_outsole_dtls d on m.outsole_id=d.outsole_id
     WHERE  m.season='$season_code' AND m.season_year=$season_year  $condition
	) Z
  ) src
  unpivot
  (
    value
    for col in (b_quantity, c_unit_price, d_cost)
  ) unpiv
 
    UNION ALL 
select distinct outsole_id
      ,outsole_part
      ,outsole_part_desc
      ,season
      ,season_year
      ,total_comp_mat_cost
      ,common_mat_cost
      ,sub_total_mat_cost
      ,rejection_percent
      ,rejection_value
      ,total_mat_cost
      ,devlop_cost
      ,outsole_fact_cost
      ,user_id
      ,update_by
      ,create_date
      ,update_date
      ,status
      ,article_note
      ,outsole_season
      ,outsole_season_year
      ,outsole_type
      ,remarks
      ,outsole_status
	,element +'_'+col col, 
    value
  from
  (
  SELECT outsole_id
      ,outsole_part
      ,outsole_part_desc
      ,season
      ,season_year
      ,total_comp_mat_cost
      ,common_mat_cost
      ,sub_total_mat_cost
      ,rejection_percent
      ,rejection_value
      ,total_mat_cost
      ,devlop_cost
      ,outsole_fact_cost
      ,user_id
      ,update_by
      ,create_date
      ,update_date
      ,status
      ,article_note
      ,outsole_season
      ,outsole_season_year
      ,outsole_type
      ,remarks
      ,outsole_status
      , ELEMENT+'_'+  CAST(ROW_NUMBER() OVER(PARTITION BY outsole_part_no,element ORDER BY outsole_part_no,element) AS varchar(100)) AS ELEMENT,
   outsole_part_no, a_material, b_quantity, c_unit_price, d_cost FROM (
   select m.*,
	outsole_part_no,
case 
when SUBSTRING(material,1,2) ='46' then 'HEEL'
when SUBSTRING(material,1,2) ='47' then 'TPR'
when SUBSTRING(material,1,2) ='48' then 'WELT'
when SUBSTRING(material,1,2) in('08','09') then 'FOOTBED'
when SUBSTRING(material,1,2) ='27' then 'IMPORT'
ELSE 'OTHERS' END element, material a_material, quantity b_quantity, unit_price c_unit_price, cost d_cost
    from 
    tbl_cost_outsole_master m inner join
     tbl_cost_outsole_dtls d on m.outsole_id=d.outsole_id
     WHERE  m.season='$season_code' AND m.season_year=$season_year $condition
	) Z
  ) src
  unpivot
  (
    value
    for col in (a_material)
  ) unpiv
) o ";



$sql_columns="SELECT  distinct col from ($main_query) p order by col";

	$r=odbc_exec($conn_db, $sql_columns);
	$cols=[];
	while ($row=odbc_fetch_array($r)) {
		$cols[]=$row["col"];
	}

	$col=implode($cols, ", ");



	?>

		<div class="sidebar">
		<ul>
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li><div style="color:#ACACAC; text-align:center;" id="loading"><img src="images/loading_transparent.gif"><br />loading..</div></li>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
				<div class="widget">
					<div class="widget-title"><h4><a href="home_costing.php?m=outsole_detail_cost_report" class="btn"><i class="fa fa-arrow-left"></i> Back to Search</a>  OUT SOLE COST COMPLETED DETAIL LIST</h4></div>
					<div class="padded table-responsive" style="overflow: scroll;">

						<?php

						if($col!=""){

							$pivot_query="SELECT * FROM  ($main_query) src pivot(max(value) for col in($col)) piv";

							$rs=odbc_exec($conn_db, $pivot_query);

							echo ODBCToHTMLTable($rs,' class="table table-bordered table-condensed" id="datatable-3"',"");
						}
						?>
			</div>
			</div>
			</div>
			</div>
<?php
}

function outsole_detail_cost_report_result2(){
	include("admin/connection.php");
	
	$season_code = $_POST["season_code"];
	$season_year = $_POST["season_year"];
	$out_sole_part = $_POST["out_sole_part"];
	$outsole_status= $_POST["outsole_status"];
	$condition = "";

	if($out_sole_part!="")
		$condition.=" AND m.outsole_part='$out_sole_part' ";


	if($outsole_status!="All")
		$condition.=" AND m.outsole_part='$outsole_status' ";

	
	//$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'SEASON WISE OUT SOLE LIST';
    //$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;
	
	//$rs = odbc_exec($conn_ifs,$sql);

echo	$sql="SELECT outsole_part PART_NO
	    , outsole_part_desc PART_DESC
	    , source COST_TEMPLATE_ID
	    , 0 COST_PRICE
	    , (select TOP 1 d.materialdesc from tbl_cost_outsole_dtls d where d.outsole_id=m.outsole_id and d.material like '48-%') WELT_DESC
	    , outsole_fact_cost TOTAL_ACCUM_COST
	    , common_mat_cost
	    , rejection_value
	    , rejection_percent

	  ,[season]
      ,[season_year]
      ,[total_comp_mat_cost]
      ,[sub_total_mat_cost]
      ,[total_mat_cost]
      ,[devlop_cost]
      ,[outsole_fact_cost]
      ,[user_id]
      ,[update_by]
      ,[create_date]
      ,[update_date]
      ,[status]
      ,[article_note]
      ,[outsole_season]
      ,[outsole_season_year]
      ,[outsole_type]
      ,[remarks]
      ,[outsole_status]
     

     from tbl_cost_outsole_master m WHERE  m.season='$season_code' AND m.season_year=$season_year ".$condition;

     $rs=odbc_exec($conn_db, $sql);



	?>
	<div class="sidebar">
		<ul>
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li><div style="color:#ACACAC; text-align:center;" id="loading"><img src="images/loading_transparent.gif"><br />loading..</div></li>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
				<div class="widget">
					<div class="widget-title"><h4>OUT SOLE COST COMPLETED DETAIL LIST</h4></div>
					<div class="padded" style="overflow: scroll;">
					<table class="table table-bordered table-condensed table-datatable" id="datatable-3" >
						<thead><tr>
							<!-- <th>PICTURE</th> -->
							<th>LAST</th>
							<!-- <th>ARTICOLO</th> -->
							<th>SOLE</th>
							<th>SOLE DESCRIPTION</th>
							<th>SOURCE</th>
								<!-- TPR 1-->
							<th>TPR PART CODE</th>
							<th>TPR WEIGHT (KG/PAIR)</th>
							<th>TPR PRICE KG/(USD)</th>
							<th>TPR COST (USD)</th>
							<!-- TPR 2-->
							<th>TPR PART CODE</th>
							<th>TPR WEIGHT (KG/PAIR)</th>
							<th>TPR PRICE KG/(USD)</th>
							<th>TPR COST (USD)</th>
							<!-- TPR 3-->
							<th>TPR PART CODE</th>
							<th>TPR WEIGHT (KG/PAIR)</th>
							<th>TPR PRICE KG/(USD)</th>
							<th>TPR COST (USD)</th>
							<!-- TPR 4-->

							<th>TPR PART CODE</th>
							<th>TPR WEIGHT (KG/PAIR)</th>
							<th>TPR PRICE KG/(USD)</th>
							<th>TPR COST (USD)</th>

							
						
							<th>WELT TYPE</th>
							<!-- WELt 1-->

							<th>WELT PART CODE</th>
							<th>WELT (MT/PAIR)</th>
							<th>WELT PRICE MT/(USD)</th>
							<th>WELT COST (USD)</th>

								<!-- WELt 2-->
						
							<th>WELT PART CODE</th>
							<th>WELT (MT/PAIR)</th>
							<th>WELT PRICE MT/(USD)</th>
							<th>WELT COST (USD)</th>

							<!-- FOOTBED 1 -->
							<th>FOOTBED PART CODE</th>
							<th>FOOTBED WEIGHT (KG/PAIR)</th>
							<th>FOOTBED PRICE KG/(USD)</th>
							<th>FOOTBED COST (USD)</th>

							<!-- FOOTBED 2 -->
							<th>FOOTBED PART CODE</th>
							<th>FOOTBED WEIGHT (KG/PAIR)</th>
							<th>FOOTBED PRICE KG/(USD)</th>
							<th>FOOTBED COST (USD)</th>

							<!-- HEEL 1 -->
							<th>HEEL PART CODE</th>
							<th>HEEL (PAIR)</th>
							<th>HEEL PRICE PAIR/(USD)</th>
							<th>HEEL INSERT COST (USD)</th>
							
							<!-- HEEL 2 -->

							<th>HEEL PART CODE</th>
							<th>HEEL (PAIR)</th>
							<th>HEEL PRICE PAIR/(USD)</th>
							<th>HEEL INSERT COST (USD)</th>

							<!-- HEEL 2 -->

							<th>HEEL PART CODE</th>
							<th>HEEL (PAIR)</th>
							<th>HEEL PRICE PAIR/(USD)</th>
							<th>HEEL INSERT COST (USD)</th>
							

							<th>OTHERS COST (USD)</th>
							<th>REJECTION % (USD)</th>
							<th>COMMON MATERIAL & FINISHING (USD)</th>
							<th>DEVELOPMENT COST (USD)</th>
							<th>TOTAL MATERIAL COST</th>
							<th>TOTAL COST (USD)</th>
							<th>IMPORT PRICE</th>
							<th>REMARKS</th>
						</tr></thead>
						<tbody>
						<?php
						while(odbc_fetch_row($rs)){
							
							
							$sole = odbc_result($rs,"PART_NO");
							$image = odbc_result($rs,"PART_NO");
							$PART_DESC = odbc_result($rs,"PART_DESC");
							
							$image = "article.png";
							$welt_type = odbc_result($rs,"WELT_DESC");
							$last = "";
							$article = "";
							$remarks = "";
							$imp_price = odbc_result($rs,"COST_PRICE");
							$TOTAL_ACCUM_COST = odbc_result($rs,"TOTAL_ACCUM_COST");
							$source = odbc_result($rs,"COST_TEMPLATE_ID");

							$comm_mat_cost = odbc_result($rs, "common_mat_cost");
							$REJECTION_PER = odbc_result($rs, "rejection_percent");

	
					      $season = odbc_result($rs, "season");
					      $season_year = odbc_result($rs, "season_year");
					      $total_comp_mat_cost = odbc_result($rs, "total_comp_mat_cost");
					      $total_mat_cost = odbc_result($rs, "total_mat_cost");
					      $devlop_cost = odbc_result($rs, "devlop_cost");
					      $outsole_fact_cost = odbc_result($rs, "outsole_fact_cost");
					      $status = odbc_result($rs, "status");

					      $outsole_season = odbc_result($rs, "outsole_season");
					      $status = odbc_result($rs, "status");
					      $outsole_season_year = odbc_result($rs, "outsole_season_year");
					      $outsole_type = odbc_result($rs, "outsole_type");
					      $remarks = odbc_result($rs, "remarks");
					      $outsole_status = odbc_result($rs, "outsole_status");

      
      

							
							$fsql = "SELECT PART_NO,ifsapp.Inventory_Part_API.Get_Description(CONTRACT, PART_NO)  PART_DESC, COMPONENT_PART, QTY_PER_ASSEMBLY, PRINT_UNIT, CONSUMPTION_ITEM, (SELECT ESTIMATED_MATERIAL_COST FROM IFSAPP.INVENTORY_PART_CONFIG PS WHERE PS.CONTRACT='UNIT1' AND PART_NO=PS.COMPONENT_PART) ESTIMATED_MATERIAL_COST
							FROM IFSAPP.PROD_STRUCTURE PS
							WHERE PS.CONTRACT='UNIT1' AND CONSUMPTION_ITEM != 'Not Consumed' AND  PART_NO ='$sole'";
							
						//	$frs = odbc_exec($conn_ifs,$fsql);

					$sqlD="SELECT outsole_part_no PART_NO
								    ,'' PART_DESC
								    , material COMPONENT_PART
								    , quantity QTY_PER_ASSEMBLY
								    , uom PRINT_UNIT
								    , '' CONSUMPTION_ITEM
								    , unit_price ESTIMATED_MATERIAL_COST
								    , cost
								     from tbl_cost_outsole_dtls 
								     WHERE outsole_part_no='$sole'";

							$frs=odbc_exec($conn_db, $sqlD);




								$TPR="<td></td><td></td><td></td><td></td>
									  <td></td><td></td><td></td><td></td>";
								
								$WELT="<td></td><td></td><td></td><td></td>";
								$FOOTBED="<td></td><td></td><td></td><td></td>";
								$HILL="<td></td><td></td><td></td><td></td>";
								$TOTAL_MATERIAL_COST=0;
								$OTHER_MATERIAL_COST=0;
								$REJECTION_VALUE=0;
								$TOTAL = 0;
								
								$tpr_count=0;
								$TP="";

								//add by abid
								$common_mat_cost=0;
								$devlopment_cost=0;
								$OTHER_MATERIAL_COST=0;
								$REJECTION_VALUE=0;
								$OTHER_MATERIAL_COST=0;
								$mat=0;

								//HEEL count

								$heel_count=0;
								$heel="";

								$welt_count=0;
								$WELT="";


								$footbed_count=0;
								$FOOTBED="";

							if($source=="M-221"){


							while(odbc_fetch_object($frs)){
								$weight = odbc_result($frs,"QTY_PER_ASSEMBLY");
								$tpr_price = odbc_result($frs,"ESTIMATED_MATERIAL_COST");
								
								
								
								$MATERIAL = odbc_result($frs,"COMPONENT_PART");
								$QTY_PER_ASSEMBLY = number_format((float)odbc_result($frs,"QTY_PER_ASSEMBLY"), 4, '.', '');
								$ESTIMATED_MATERIAL_COST = number_format((float)odbc_result($frs,"ESTIMATED_MATERIAL_COST"), 2, '.', '');
								$cost_per_material=number_format((float)odbc_result($frs,"cost"), 2, '.', '');

								$MATERIAL_COST = number_format((float)($cost_per_material), 2, '.', '');



								$mat = substr($MATERIAL,0,2);
								
								$TOTAL_MATERIAL_COST=$TOTAL_MATERIAL_COST+$MATERIAL_COST;
								$REJECTION_VALUE = number_format((float)(($TOTAL_MATERIAL_COST+$comm_mat_cost)*($REJECTION_PER/100)), 2, '.', '');
								
								
								
								
								if($mat=="46"){
									if($heel_count<2){

										$heel.='<td>'.$MATERIAL.'</td><td>'.$QTY_PER_ASSEMBLY.'</td><td>'.$ESTIMATED_MATERIAL_COST.'</td><td>'.$MATERIAL_COST.'</td>';
									
									}
									$heel_count++;
									
								}

								if($mat=="47"){
									if($tpr_count<4){
									
									$TP.='<td>'.$MATERIAL.'</td><td>'.$QTY_PER_ASSEMBLY.'</td><td>'.$ESTIMATED_MATERIAL_COST.'</td><td>'.$MATERIAL_COST.'</td>';
									
									}
									$tpr_count++;
									
								}
								if($mat=="48"){
									if($welt_count<2){
									$WELT.='<td>'.$MATERIAL.'</td><td>'.$QTY_PER_ASSEMBLY.'</td><td>'.$ESTIMATED_MATERIAL_COST.'</td><td>'.$MATERIAL_COST.'</td>';
									}
								$welt_count++;

								}

								if($mat=="09" || $mat=="08"){
									if($footbed_count<2){
									$FOOTBED.='<td>'.$MATERIAL.'</td><td>'.$QTY_PER_ASSEMBLY.'</td><td>'.$ESTIMATED_MATERIAL_COST.'</td><td>'.$MATERIAL_COST.'</td>';
								}
								$footbed_count++;
								}

								if(($mat!="09") && ($mat!="27") && ($mat!="46") && ($mat!="47") && ($mat!="48") && ($mat!="67")){
									
									$OTHER_MATERIAL_COST=$OTHER_MATERIAL_COST+$MATERIAL_COST;
								}
								
								$devlopment_cost = ReturnFieldValue("tbl_cost_outsole_main_part", "season = '".$season_code."' AND season_year = '".$season_year."' AND outsole_part = '".$sole."'", "devlop_cost");


								$TOTAL = number_format((float)($TOTAL_MATERIAL_COST+$comm_mat_cost+$REJECTION_VALUE+$devlopment_cost), 2, '.', '');

						} // materail detail loop end
					}
						
						if($tpr_count==0){
							$TPR=$TP.'<td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>h0</td>';
						}else if($tpr_count==1){
							$TPR=$TP.'<td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>h2</td>';
						}else if($tpr_count==2){
							$TPR=$TP.'<td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>h2</td>';
						}else if($tpr_count==3){
							$TPR=$TP.'<td></td><td></td><td></td><td>h3</td>';
						}else if($TP!=""){
							$TPR=$TP;
						}



						if($heel_count==0){
							$HILL=$heel.'<td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>H0</td>';
						}else if($heel_count==1){
							$HILL=$heel.'<td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>H1</td>';
						}else if($heel_count==2){
							$HILL=$heel.'<td></td><td></td><td></td><td>H2</td>';
						}else if($heel!=""){
							$HILL=$heel;
						}

						//welt
						if($welt_count==0){
							$WELT.='<td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>W0</td>';
						}else if($heel_count==1){
							$WELT.='<td></td><td></td><td></td><td>W1</td>';
						}

						//footbed
						if($footbed_count==0){
							$FOOTBED.='<td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>F0</td>';
						}else if($footbed_count==1){
							$FOOTBED.='<td></td><td></td><td></td><td>F1</td>';
						}
						
						echo '<tr>';
						//echo '<td><img src="images/'.$image.'" alt="Article" height="228" width="228"></td>';
						echo '<td>'.$last.'</td>';
						//echo '<td>'.$article.'</td>';
						echo '<td>'.$sole.'</td><td>'.$PART_DESC.'</td><td>'.$source.'</td>'.$TPR.'<td>'.$welt_type.'</td>'.$WELT.$FOOTBED.$HILL.'<td>'.$OTHER_MATERIAL_COST.'</td><td>'.$REJECTION_VALUE.'</td><td>'.$common_mat_cost.'</td><td>'.$devlopment_cost.'</td><td>'.$TOTAL_ACCUM_COST.'</td><td>'.$TOTAL.'</td><td>'.$imp_price.'</td><td>'.$remarks.'</td>


						</tr>';
						}// outsole loop end
						echo '</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>';
}

