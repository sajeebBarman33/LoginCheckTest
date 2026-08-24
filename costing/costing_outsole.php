<?php
error_reporting (E_ALL & ~E_WARNING  & ~E_NOTICE & ~E_STRICT & ~E_DEPRECATED);
if(isset($_POST["token"]) && $_POST["token"]=="outsole_data_token"){
    include('../admin/connection.php');
	
	$user_id = $_POST['user_id'];
	$entry_date = date('Y-m-d H:i:s');
	
	$season_code = $_POST['season_code'];
	$season_year = $_POST['season_year'];
	$com_mat_cost = $_POST['com_mat_cost'];
	$dev_cost = $_POST['dev_cost'];
	$rejection_per = $_POST['rejection_per'];
	$std_id = $_POST['std_id_value'];
	
	$sql_curr = "UPDATE tbl_cost_outsole_family_basic SET season='$season_code', season_year='$season_year', common_mat_cost='$com_mat_cost', devlop_cost='$dev_cost',rejection_percent = '$rejection_per' WHERE [id] = $std_id";
	
	odbc_exec($conn_db, $sql_curr);
	echo "SUCCESS";
	exit;
}
?>
<style type="text/css">
#lightbox {
    position:fixed; /* keeps the lightbox window in the current viewport */
    top:70px; 
    left:0; 
    width:100%; 
    height:100%; 
    background:url(overlay.png) repeat; 
    text-align:center;
}
#lightbox img {
    box-shadow:0 0 25px #111;
    -webkit-box-shadow:0 0 25px #111;
    -moz-box-shadow:0 0 25px #111;
    max-width:940px;
}
.psl_shoe_img {
    border: 0 solid #dddddd;
    height: 30px;
    width: 50px;
}
.img-zoom {
    width: 310px;
    -webkit-transition: all .2s ease-in-out;
    -moz-transition: all .2s ease-in-out;
    -o-transition: all .2s ease-in-out;
    -ms-transition: all .2s ease-in-out;
}
 
.transition {
    -webkit-transform: scale(2); 
    -moz-transform: scale(2);
    -o-transform: scale(2);
    transform: scale(2);
}
</style>



<?php
/**
 * Created By Shah Mojjammal Hoque
 * Date : 06-05-2019
 * Season wise all outsole part no search.
 */
function out_sole_alllist_search() {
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
				<div style="padding:1px;"><h4>SEASON WISE ALL OUT SOLE SEARCH</h4></div>
			</div>
			<div class="container-fluid">
				<div class="row-fluid">
					<form method="POST" action="cost_home.php" class="form-horizontal">
						<input type="hidden" name="sql" value="all_outsole_material_search_result">
						<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
						<div class="span5">
							<div class="widget">
								<div class="widget-title"><h5>SEARCH AREA</h5></div>
								<div class="padded">				
									<table>
										<tr>
											<td>SEASON : </td>
											<td>
												<select name="season_code" id="season_code" class="input-big">
													<option value="SS">SS</option>
													<option value="AW">AW</option>
												</select>
											</td>
										</tr>
										<tr>
											<td>SEASON YEAR : </td>
											<td><select name="season_year" id="season_year" class="input-big">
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
											<td>OUT SOLE PART NO : </td>
											<td><input type="text" name="out_sole_part" id="out_sole_part" class="input-big" ></td>
										</tr>
										<tr>
											<td></td>
											<td><button type="submit" class="btn btn-success">SEARCH</button></td>
										</tr>
									</table>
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

/**
 * Created By Shah Mojjammal Hoque
 * Date : 06-05-2019
 * Season wise all outsole part no search result.
 */
function all_outsole_material_search_result(){
	//require_once('admin/auth.php');
	include("admin/connection.php");
	$user_area = $_SESSION['SESS_AREA'];
	$season_code = "";
	$season_year = "";
	$out_sole_part = "";
	$condition = "";
	
	if (isset($_POST['season_code']) && !empty($_POST['season_code'])) {
		$season_code = $_POST['season_code'];
		if (isset($_POST['season_year']) && !empty($_POST['season_year'])) {
			$season_year = $_POST['season_year'];
			$season = $season_code.$season_year;
			$condition = " AND SMA.PART_NO LIKE '27-%' AND SMA.ORDER_NO LIKE ('%".$season."')";
		}
	}
	
	if (isset($_POST['out_sole_part']) && !empty($_POST['out_sole_part'])) {
		$out_sole_part = $_POST['out_sole_part'];
		$condition = " AND SMA.PART_NO LIKE '27-%' AND SMA.PART_NO LIKE ('".$out_sole_part."%')";
	}
	
	$sql="SELECT DISTINCT SMA.PART_NO,  ifsapp.Inventory_Part_API.Get_Description(CONTRACT, SMA.PART_NO)  PART_DESC,SMA.PRINT_UNIT,SMA.CONSUMPTION_ITEM
    FROM IFSAPP.SHOP_MATERIAL_ALLOC SMA
    WHERE SMA.CONTRACT='UNIT1'  $condition
    ORDER BY SMA.PART_NO;";
	
	//$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'SEASON WISE OUT SOLE LIST';
    //$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;
	
	$rs = odbc_exec($conn_ifs,$sql);
	?>
	<div class="sidebar">
		<ul>				
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
			<span id="load"></span>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
				<div class="widget">
					<div class="widget-title"><h4>OUT SOLE LIST<?php if ($out_sole_part == "" ) { echo " FOR [".$season."]"; } else { echo " LIKE [".$out_sole_part."]"; } ?></h4><!--<a href="write_excel_cost.php" id="excel" target="_blank" class="pull-right"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>--></div>
					<div class="padded">
						<table class="table table-bordered table-datatable" id="datatable-2">
							<thead><tr>
								<th>OUT SOLE PART NO</th>
								<th>OUT SOLE PART DESCRIPTION</th>
								<th>UOM</th>
								<th>COST STATUS</th>
							</tr></thead>
							<tbody>
								<?php
								while(odbc_fetch_row($rs)){
								$PART_CHECK = SeekRecord("tbl_cost_outsole_main_part","outsole_part = '".odbc_result($rs,'PART_NO')."' AND season_year = '".$season_year."' AND season = '".$season_code."'");
								//if($PART_CHECK == ""){
								echo '<tr>
									<td>'.odbc_result($rs,"PART_NO").'</td>
									<td>'.odbc_result($rs,"PART_DESC").'</td>
									<td>'.mb_strtoupper(odbc_result($rs,"PRINT_UNIT")).'</td>';
									if ($PART_CHECK == ""){
										echo '<td>PENDING</td>';
									}else{
										echo '<td>COMPLETE</td>';
									}
								echo ' </tr>';
								//}
								}
							echo '</tbody></table>
					</div>
				</div>
		</div>
	</div>';	
}




/**
 * Created By Shah Mojjammal
 * Date : 18-07-2018
 * Season wise outsole part no search.
 */
function out_sole_list_search() {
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
				<div style="padding:1px;"><h4>SEASON WISE OUT SOLE LIST SEARCH</h4></div>
			</div>
			<div class="container-fluid">
				<div class="row-fluid">
					<form method="POST" action="cost_home.php" class="form-horizontal">
						<input type="hidden" name="sql" value="outsole_material_search_result">
						<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
						<div class="span5">
							<div class="widget">
								<div class="widget-title"><h5>SEARCH AREA</h5></div>
								<div class="padded">				
									<table>
										<tr>
											<td>SEASON : </td>
											<td>
												<select name="season_code" id="season_code" class="input-big">
													<option value="SS">SS</option>
													<option value="AW">AW</option>
												</select>
											</td>
										</tr>
										<tr>
											<td>SEASON YEAR : </td>
											<td><select name="season_year" id="season_year" class="input-big">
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
											<td>OUT SOLE PART NO : </td>
											<td><input type="text" name="out_sole_part" id="out_sole_part" class="input-big" ></td>
										</tr>
										<tr>
											<td></td>
											<td><button type="submit" class="btn btn-success">SEARCH</button></td>
										</tr>
									</table>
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

/**
 * Created By Shah Mojjammal
 * Date : 18-07-2018
 * Season wise outsole part no search result.
 */
function outsole_material_search_result(){
	//require_once('admin/auth.php');
	include("admin/connection.php");
	$user_area = $_SESSION['SESS_AREA'];
	$season_code = "";
	$season_year = "";
	$out_sole_part = "";
	$condition = "";
	
	if (isset($_POST['season_code']) && !empty($_POST['season_code'])) {
		$season_code = $_POST['season_code'];
		if (isset($_POST['season_year']) && !empty($_POST['season_year'])) {
			$season_year = $_POST['season_year'];
			$season = $season_code.$season_year;
			$condition = " AND SMA.PART_NO LIKE '27-%' AND SMA.ORDER_NO LIKE ('%".$season."')";
		}
	}
	
	if (isset($_POST['out_sole_part']) && !empty($_POST['out_sole_part'])) {
		$out_sole_part = $_POST['out_sole_part'];
		$condition = " AND SMA.PART_NO LIKE '27-%' AND SMA.PART_NO LIKE ('".$out_sole_part."%')";
	}
	
	//$sql="SELECT DISTINCT SMA.PART_NO,SMA.PRINT_UNIT,SMA.CONSUMPTION_ITEM FROM IFSAPP.SHOP_MATERIAL_ALLOC SMA WHERE SMA.CONTRACT='UNIT1' $condition ORDER BY SMA.PART_NO;";
	
	$sql="SELECT DISTINCT SMA.PART_NO,  ifsapp.Inventory_Part_API.Get_Description(CONTRACT, SMA.PART_NO)  PART_DESC,SMA.PRINT_UNIT,SMA.CONSUMPTION_ITEM
    FROM IFSAPP.SHOP_MATERIAL_ALLOC SMA
    WHERE SMA.CONTRACT='UNIT1'  $condition
    ORDER BY SMA.PART_NO;";
	//$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'SEASON WISE OUT SOLE LIST';
    //$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;
	
	$rs = odbc_exec($conn_ifs,$sql);
	?>
	<div class="sidebar">
		<ul>				
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
			<span id="load"></span>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
				<div class="widget">
					<div class="widget-title"><h4>OUT SOLE LIST<?php if ($out_sole_part == "" ) { echo " FOR [".$season."]"; } else { echo " LIKE [".$out_sole_part."]"; } ?></h4><!--<a href="write_excel_cost.php" id="excel" target="_blank" class="pull-right"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>--></div>
					<div class="padded">
						<table class="table table-bordered table-datatable" id="datatable-2">
							<thead><tr>
								<th>OUT SOLE PART NO</th>
								<th>OUT SOLE PART DESCRIPTION</th>
								<th>UOM</th>
								<?php if ($_SESSION['SESS_AREA'] == 'Costing'){ ?>
								<th>ACTION</th>
								<?php }?>
							</tr></thead>
							<tbody>
								<?php
								while(odbc_fetch_row($rs)){
								$PART_CHECK = SeekRecord("tbl_cost_outsole_main_part","outsole_part = '".odbc_result($rs,'PART_NO')."' AND season_year = '".$season_year."' AND season = '".$season_code."'");
								if($PART_CHECK == ""){
								echo '<tr>
									<td>'.odbc_result($rs,"PART_NO").'</td>
									<td>'.odbc_result($rs,"PART_DESC").'</td>
									<td>'.mb_strtoupper(odbc_result($rs,"PRINT_UNIT")).'</td>';
									if ($_SESSION['SESS_AREA'] == 'Costing'){
										echo '<td><a class="btn btn-info" href="cost_home.php?m=outsole_cost_cal&os_part_no='.odbc_result($rs,"PART_NO").'&yr='.$season_year.'&sc='.$season_code.'" target="_blank">OUT SOLE COST</a></td>';
									}
								echo ' </tr>';
								}
								}
							echo '</tbody></table>
					</div>
				</div>
		</div>
	</div>';	
}


/**
 * Created By Shah Mojjammal
 * Date : 18-07-2018
 * Out Sole Calculation Entry Form.
 */
function outsole_cost_cal() {
require("admin/connection.php");
$os_part_no = $_REQUEST['os_part_no'];
$yr = $_REQUEST['yr'];
$sc = $_REQUEST['sc'];
$user_id = $_SESSION['SESS_MEMBER_ID'];

$sql = "SELECT PART_NO,  ifsapp.Inventory_Part_API.Get_Description(CONTRACT, PART_NO)  PART_DESC, COMPONENT_PART,  ifsapp.Inventory_Part_API.Get_Description(CONTRACT, COMPONENT_PART)  COM_PART_DESC,QTY_PER_ASSEMBLY, PRINT_UNIT, CONSUMPTION_ITEM, (SELECT ESTIMATED_MATERIAL_COST FROM IFSAPP.INVENTORY_PART_CONFIG PS WHERE PS.CONTRACT='UNIT1' AND PART_NO=PS.COMPONENT_PART) ESTIMATED_MATERIAL_COST
FROM IFSAPP.PROD_STRUCTURE PS
WHERE PS.CONTRACT='UNIT1' AND CONSUMPTION_ITEM != 'Not Consumed' AND  PART_NO ='".$os_part_no."'";

$rs = odbc_exec($conn_ifs, $sql);
while (odbc_fetch_row($rs)) {
	$out_sole_part_no = odbc_result($rs, 'PART_NO');
	$out_sole_part_desc = odbc_result($rs, 'PART_DESC');
}
?>
<form method="POST" action="cost_home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="outsole_cost_form" id="outsole_cost_form" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
	<div class="sidebar">
		<ul>				
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<button type="submit" id="submit" value="Save"><li><a id="save"><img alt="" src="images/save.png" title="Save"></a></li></button>
			<li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
		</ul>
	</div>
<div class="main-area">
<div class="table-content">
<div class="headerbar"><div style="padding:1px;"><h4>OUT SOLE COST INFORMATION MANAGE</h4></div></div>		
<input type="hidden" name="sql" id="outsole_mat_cost_submit" value="outsole_mat_cost_submit">
<input type="hidden" name="out_sole_part_no" value="<?php echo $out_sole_part_no; ?>">
<input type="hidden" name="out_sole_part_desc" value="<?php echo $out_sole_part_desc; ?>">
<input type="hidden" name="action" value="Save">
<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
<div class="row">
<div class="span12">
<div class="widget">
<div class="widget-title">
<h4 class="col-sm-12" style="padding-left: 0; padding-right:0">MATERIAL COST CALCULATION FOR OUT SOLE : [<?php echo $os_part_no; ?>]</h4>
<div class="text-left"><h5><span class="label label-warning"></span></h5></div>
</div>
<div class="padded">
<div class="row">
<div class="col-sm-12 col-md-12">
<div class="thumbnail">
<table>
<tr>
<td><h4 class="label label-primary">OUT SOLE PART NO :</h4></td>
<td>&nbsp;</td>
<td><h4 class="col-sm-12 label label-warning" style="padding-left: 0; padding-right:0"><?php echo $os_part_no; ?></h4></td>
<td>&nbsp;</td>
<td class="label label-primary">SEASON : </td>
<td><?php echo $sc; ?>
<input type="hidden" name="season_code" id="season_code" class="input-big" value="<?php echo $sc; ?>">
<!--<select name="season_code" id="season_code" class="input-big">
<option value="SS">SS</option>
<option value="AW">AW</option>
</select>-->
</td>
</tr>
<tr>
<td><h4 class="label label-primary">OUT SOLE PART DESC :</h4></td>
<td>&nbsp;</td>
<td><h4 class="col-sm-12" style="padding-left: 0; padding-right:0"><?php echo $out_sole_part_desc; ?></h4></td>
<td>&nbsp;</td>
<td class="label label-primary">SEASON YEAR : </td>
<td><?php echo $yr; ?>
<input type="hidden" name="season_year" id="season_year" class="input-big" value="<?php echo $yr; ?>">
<!--<select name="season_year" id="season_year" class="input-big">
<?php
/* $cy = date("y");
$i = date("y") - 2;
$j = date("y") + 3;
for ($i; $i < ($j); $i++) {
echo '<option value="'.$i.'"';
if ($cy == $i) echo "Selected";
echo '>'.$i.'</option>';
} */
?>
</select>-->
</td>
</tr>
</table>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="span12">
<div class="widget">
<div class="widget-title">Out Sole Material Cost Calculate</div>
<div class="padded">				
<?php
$total = 0;
$counter_sl = 1;

$query = "SELECT PART_NO,  ifsapp.Inventory_Part_API.Get_Description(CONTRACT, PART_NO)  PART_DESC, COMPONENT_PART,  ifsapp.Inventory_Part_API.Get_Description(CONTRACT, COMPONENT_PART)  COM_PART_DESC,QTY_PER_ASSEMBLY, PRINT_UNIT, CONSUMPTION_ITEM, (SELECT ESTIMATED_MATERIAL_COST FROM IFSAPP.INVENTORY_PART_CONFIG PS WHERE PS.CONTRACT='UNIT1' AND PART_NO=PS.COMPONENT_PART) ESTIMATED_MATERIAL_COST
FROM IFSAPP.PROD_STRUCTURE PS
WHERE PS.CONTRACT='UNIT1' AND CONSUMPTION_ITEM != 'Not Consumed' AND  PART_NO ='".$out_sole_part_no."'";

$rs_total = odbc_exec($conn_ifs, $query);
$rs_dtls = odbc_exec($conn_ifs, $query);

if(best_odbc_num_rows($rs_total) > 0){
echo '<table id="outsole_material" class="table-bordered ">
<thead>
	<tr><td colspan=8 style="background-color:#DAF7A6;"><strong>OUT SOLE</strong></td></tr>
	<tr>
		<th width="212px">ELEMENT PART NO</th>
		<th width="212px">COMPONENT PART NO</th>
		<th colspan="2" width="212px">COMPONENT PART DESC</th>
		<th width="80px">UOM</th>
		<th width="95px">QUANTITY</th>
		<th width="83px">RATE/UOM</th>
		<th width="83px">COST (BDT)</th>
	</tr>
</thead>';
while (odbc_fetch_row($rs_dtls)) {
$counter_sl;
$part_no = odbc_result($rs_dtls, 'PART_NO');
$comp_part_no = odbc_result($rs_dtls, 'COMPONENT_PART');
$comp_part_desc = odbc_result($rs_dtls, 'COM_PART_DESC');
$um = odbc_result($rs_dtls, 'PRINT_UNIT');
$qty = odbc_result($rs_dtls, 'QTY_PER_ASSEMBLY');
$qty_val = number_format((float)$qty, 4, '.', '');
$rate = odbc_result($rs_dtls, 'ESTIMATED_MATERIAL_COST');
$rate_val = number_format((float)$rate, 4, '.', '');
$cost_val = number_format((float)($qty_val * $rate_val), 4, '.', '');
$season = "SS";
$season_year = "19";

if($rate==0 || $rate==0.0000){
//$rate = ReturnFieldValueIFS("ifsapp.INVENTORY_PART_CONFIG", "PART_NO='$comp_part_no'", "LATEST_PURCHASE_PRICE");
//$rate = ReturnFieldValueIFS("ifsapp.INVENTORY_PART_CONFIG", "PART_NO='$comp_part_no' AND CONTRACT='UNIT1'", "ESTIMATED_MATERIAL_COST");
}
$total += $cost_val;

$com_met_cost = ReturnFieldValue("tbl_cost_outsole_family_basic", "season = '".$season."' AND season_year = '".$season_year."'", "common_mat_cost");
$dev_cost_total = ReturnFieldValue("tbl_cost_outsole_family_basic", "season = '".$season."' AND season_year = '".$season_year."'", "devlop_cost");
$estrej_perc = ReturnFieldValue("tbl_cost_outsole_family_basic", "season = '".$season."' AND season_year = '".$season_year."'", "rejection_percent");
$rejection_percent = ($total + $com_met_cost)* ($estrej_perc/100);
$grand_total = $total+$com_met_cost+$rejection_percent+$dev_cost_total;


echo'<tbody>';
echo'<tr>';
echo '<td><input type="hidden" name="sl[]" value="'.$counter_sl.'"/><input type="hidden" name="part_no[]" value="'.$part_no.'"/>'.$part_no.'</td>';
echo '<td><input type="hidden" name="comp_part_no[]" value="'.$comp_part_no.'"/>'.$comp_part_no.'</td>';
echo '<td colspan="2"><input type="hidden" name="comp_part_desc[]" value="'.$comp_part_desc.'"/>'.$comp_part_desc.'</td>';
echo '<td><input type="hidden" name="um[]" value="'.$um.'"/>'.mb_strtoupper($um).'</td>';
echo '<td><input type="hidden" name="qty[]" class="qty_val" value="'.$qty_val.'"/>'.$qty_val.'</td>';
echo '<td><input type="text" style="width:80px;" name="rate[]"  class="rate_val" value="'.$rate_val.'"/></td>';
echo '<td><input type="text" style="width:80px;" class="costing" name="costing[]" value="'.$cost_val.'"/></td>';
echo'</tr>';
$counter_sl++;
}
echo'<tr>';
echo '<td colspan="7"><strong>DIRECT MATERIAL COST : </strong></td>';
echo '<td><input type="text" style="width:80px;" name="component_totalcost" class="component_totalcost" value="'.number_format((float)$total, 4, '.', '').'" readonly="readonly" /></td>';
echo'</tr>';
?>
<tr>
<td colspan="4" style="width:67%;"><strong>COMMON MATERIALS COST : </strong></td>
<td style="width:5%;"><input type="text" style="width:50px;" class="amu cmc" name="com_met_cost_amu" id="job_work_amu" value="<?php echo number_format((float)$com_met_cost, 4, '.', ''); ?>" readonly="readonly"/></td>
<td style="width:10%;" colspan="2"></td>
<td><input type="text" style="width:80px;" name="com_met_cost" id="com_met_cost" value="<?php echo number_format((float)$com_met_cost, 4, '.', ''); ?>" readonly="readonly"/></td>
</tr>
<tr>
<td colspan="7" style="width:67%;"><strong>SUB TOTAL : MATERIALS COST : </strong></td>
<td><input type="text" style="width:80px;" name="sub_tot_met_cost" id="sub_tot_met_cost" value="<?php echo number_format((float)($total+$com_met_cost), 4, '.', ''); ?>" readonly="readonly"/></td>
</tr>
<?php
echo'<tr>';
echo '<td colspan="4" style="width:67%;"><strong>ESTIMATED REJECTION % : </strong></td>';
echo '<td style="width:5%;"><input type="text" style="width:50px;" class="amu erc" name="outsole_rejection_per" id="outsole_rejection_per" value="'.number_format((float)$estrej_perc, 4, '.', '').'" readonly="readonly"/></td>';
echo '<td style="width:10%;" colspan="2"></td>';
echo '<td><input type="text" style="width:80px;" name="outsole_rej_cost_total" id="outsole_rej_cost_total" value="'.number_format((float)$rejection_percent, 4, '.', '').'" readonly="readonly"/></td>';
echo'</tr>';
echo'<tr>';
echo '<td colspan="7"><strong>TOTAL MATERIAL COST : </strong></td>';
echo '<td><input type="text" style="width:80px;" name="mat_cost_total" id="mat_cost_total" value="'.number_format((float)($total+$com_met_cost+$rejection_percent), 4, '.', '').'" readonly="readonly"/></td>';
echo'</tr>';
?>
<tr>
<td colspan="7" style="padding: 0px;">
<table width="100%">
<tr>
<td style="width: 20%;" valign="top"><strong>DEVELOPMENT COST : </strong></td>
<td style="width: 80%;">
<!--
<table id="spec_dev_cost" class="table-bordered" width="100%">
<thead>
<tr>
<th>SL</th>
<th>COST TYPE</th>
<th>AMOUNT</th>
<th></th>
<th><a href="#" id="cmd_add_row_dev_cost"><i class="fa fa-plus-square-o"></i> Add Row</a></th>
</tr> 
</thead>
<tbody>
<?php
/*
$query = "SELECT
[sl]
,[slr]
,[bom_no]
,[section]
,[cost_element_type]
,[cost_of_element]
,[cost_percent]
,[create_date]
,[user_id]
FROM tbl_cost_bom_ext WHERE bom_no = 16332 AND section = 'DEVELOPMENT COST'";
$rs_dtls = odbc_exec($conn_db, $query);
if (odbc_num_rows($rs_dtls) > 0) {
while (odbc_fetch_row($rs_dtls)) {
$slr = odbc_result($rs_dtls, 'slr');
$cost_element_type = odbc_result($rs_dtls, 'cost_element_type');
$cost_of_element = odbc_result($rs_dtls, 'cost_of_element');
$cost_percent = odbc_result($rs_dtls, 'cost_percent');
*/
?>
<tr>
<td style="width:8%;"><input type="hidden" name="dev_cost_slr[]" value="<?php //echo $slr; ?>"><span class="label"><?php //echo $slr; ?></span></td>
<td style="width:60%;">
<select name="dev_cost_type[]" class="input-large" id="dev_cost_type" style="width:100%;">
<option></option>
<option value="Knife Cost" <?php //if ($cost_element_type == "Knife Cost") echo "Selected"; ?>>Knife Cost</option>
<option value="Last Cost" <?php //if ($cost_element_type == "Last Cost") echo "Selected"; ?>>Last Cost</option>
<option value="Mould Cost" <?php //if ($cost_element_type == "Mould Cost") echo "Selected"; ?>>Mould Cost</option>
<option value="Heavy Mould Cost" <?php //if ($cost_element_type == "Heavy Mould Cost") echo "Selected"; ?>>Heavy Mould Cost</option>
<option value="Development Cost" <?php //if ($cost_element_type == "Development Cost") echo "Selected"; ?>>Development Cost</option>
</select>
</td>
<td style="width:10%;"><input type="text" class="input-small amu dev_cost" name="dev_cost_amu[]" style="text-transform:uppercase;width:50px;" value="<?php //echo $cost_of_element; ?>"/></td>
<td style="width:10%;"><input type="text" class="input-small per" name="dev_cost_per[]" style="text-transform:uppercase;width:50px;" value="<?php //echo $cost_percent; ?>" readonly /></td>
<td style="width:12%;">&nbsp;</td>
</tr>
<?php 
//}
//} else {
?>
<tr>
<td style="width:8%;"><input type="hidden" name="dev_cost_slr[]" value="1"><span class="label">1</span></td>
<td style="width:60%;">
<select name="dev_cost_type[]" class="input-large" id="dev_cost_type" style="width:100%;">
<option></option>
<option value="Knife Cost">Knife Cost</option>
<option value="Last Cost">Last Cost</option>
<option value="Mould Cost">Mould Cost</option>
<option value="Heavy Mould Cost">Heavy Mould Cost</option>
<option value="Development Cost">Development Cost</option>
</select>
</td>
<td style="width:10%;"><input type="text" class="input-small amu dev_cost" name="dev_cost_amu[]" style="text-transform:uppercase;width:50px;" value="0.0000"/></td>
<td style="width:10%;"></td>
<td style="width:12%;">&nbsp;</td>
</tr>
<?php //} ?>
</tbody>
</table>
-->
</td>
</tr>
</table>
</td>
<td valign="top"><input type="text" style="width:80px;" name="dev_cost" id="dev_cost" value="<?php echo number_format((float)$dev_cost_total, 4, '.', ''); ?>" readonly="readonly"/></td>
</tr>
<?php
echo'<tr>';
echo '<td colspan="7"><strong>OUT SOLE FACTORY COST : </strong></td>';
echo '<td><input type="text" style="width:80px;" name="grand_total" id="grand_total" value="'.number_format((float)$grand_total, 4, '.', '').'" readonly="readonly"/></td>';
echo'</tr>';
echo'<tr>';
echo '<td colspan="7"></td>';
echo '<td><input type="button" class="btn btn-success btn-lg" id="AllCalcu" value="CALCULATE"/></td>';
echo'</tr>';
} else {
	echo "DATA NOT AVAILABLE.";
}

echo '</tbody></table>';
?>
</div>
</div>
</div>
</div>
</div>
</div>
</form>
<script type="text/javascript">
var row_id = 1;

$(document).on("change", ".rate_val", function() {
	var rate_val= $(this).val();
	var rate= parseFloat(rate_val);
	var qty_val= $(this).closest("tr").find(".qty_val").val();
	var qty= parseFloat(qty_val);
	var costing=rate*qty;
	var costing=parseFloat(costing).toFixed(4);
	$(this).closest("tr").find(".costing").val(costing);
	g_total();
	mat_cost_subtotal();
	est_rej_cost();
	mat_cost_total();
});

$(document).on("change", ".costing", function() {
	est_rej_cost();
	g_total();
});

$(document).on("change", ".amu", function() {
	$.when( percent_calc() ).done(function() {
		$.when(cmc_cost_total()).done(function(){
			$.when(est_rej_cost()).done(function(){
				dev_cost_total();
			});
		});
	});
});

$(document).on("change", ".per", function() {
	$.when( amount_calc() ).done(function() {
		$.when(cmc_cost_total()).done(function(){
			$.when(est_rej_cost()).done(function(){
				dev_cost_total();
			});
		});
	});
});

function percent_calc(){
	$(".amu").each(function(){
		var amu= $(this).val();
		var component_totalcost= $(".component_totalcost").val();
		var per= parseFloat((amu/component_totalcost)*100).toFixed(4);
		$(this).closest("tr").find(".per").val(per);
	});
}

function amount_calc(){
	$(".per").each(function(){
		var per= $(this).val();
		var component_totalcost= $(".component_totalcost").val();
		var amount_calc= parseFloat((per*component_totalcost)/100).toFixed(4);
		$(this).closest("tr").find(".amu").val(amount_calc);
	});
}

/* function dev_cost_total(){
	var d_total=0;
	$(".dev_cost").each(function(){
		d_total+=parseFloat($(this).val());
	})
	d_total = parseFloat(d_total).toFixed(4);
	$("#dev_cost").val(d_total);
	g_total();
} */
function dev_cost_total(){
	var d_total=0;
	d_total = $("#dev_cost").val();
	d_total = parseFloat(d_total).toFixed(4);
	$("#dev_cost").val(d_total);
	g_total();
}

function cmc_cost_total(){
	var c_total=0;
	$(".cmc").each(function(){
		c_total+=parseFloat($(this).val());
	})
	c_total=parseFloat(c_total).toFixed(4);
	$("#com_met_cost").val(c_total);
	g_total();
}
// Est Reg Cost Cal
function est_rej_cost(){
	var est_total=0;
	var est_val_cal=0;
	var all_mat_cost = $(".component_totalcost").val();
	all_mat_cost = parseFloat(all_mat_cost);
	var com_mat_cost = $(".cmc").val();
	com_mat_cost = parseFloat(com_mat_cost);
	$(".erc").each(function(){
		est_total+=parseFloat($(this).val());
	})
	est_val_cal = (all_mat_cost+com_mat_cost)*(est_total/100);
	est_val_cal = parseFloat(est_val_cal).toFixed(4);
	$("#outsole_rej_cost_total").val(est_val_cal);
	g_total();
}

function mat_cost_subtotal(){
	var met_cost = $(".component_totalcost").val();
	var com_cost_total = $("#com_met_cost").val();
	var cost_subtotal = (parseFloat(met_cost)+parseFloat(com_cost_total)).toFixed(4);
	cost_subtotal = parseFloat(cost_subtotal).toFixed(4);
	$("#sub_tot_met_cost").val(cost_subtotal);
	g_total();
}

function mat_cost_total(){
	var subtot_met_cost = $("#sub_tot_met_cost").val();
	var rej_cost_total = $("#outsole_rej_cost_total").val();
	var cost_total = (parseFloat(subtot_met_cost)+parseFloat(rej_cost_total)).toFixed(4);
	matcost_total = parseFloat(cost_total).toFixed(4);
	$("#mat_cost_total").val(matcost_total);
	g_total();
}
// G.Total Cost Cal
function g_total(){
	var sum = 0;
	var matsum = 0;
	$(".costing").each(function(){
		matsum += +$(this).val();
		sum = matsum;
		sum = parseFloat(sum).toFixed(4);
	});
	$(".component_totalcost").val(sum);
	var x = $(".component_totalcost").val();
	x = parseFloat(x);
	var c= $("#com_met_cost").val();
	c=parseFloat(c);
	var e= $("#outsole_rej_cost_total").val();
	e=parseFloat(e);
	var d= $("#dev_cost").val();
	d=parseFloat(d);
	var z = x + c + d + e;
	z = parseFloat(z).toFixed(4);
	$("#grand_total").val(z);
}

$('#AllCalcu').click(function(){
	percent_calc();
	amount_calc();
	dev_cost_total();
	cmc_cost_total();
	est_rej_cost();
	mat_cost_total();
	g_total();
});

/*
//mojjammal
$('#cmd_add_row_dev_cost').live('click', function () {
	var srlVal = 1 + row_id;
	var new_row = '<tr id="row_add'+row_id+'"><td><input type="hidden" name="dev_cost_slr[]" value="'+srlVal+'"><span class="label">'+srlVal+'</span></td><td><select name="dev_cost_type[]" id="dev_cost_type'+row_id+'" class="input-large" style="width:100%;" ><option></option><option value="Knife Cost">Knife Cost</option><option value="Last Cost">Last Cost</option><option value="Mould Cost">Mould Cost</option><option value="Heavy Mould Cost">Heavy Mould Cost</option><option value="Development Cost">Development Cost</option></select></td><td><input type="text" name="dev_cost_amu[]" class="amu dev_cost"  style="text-transform:uppercase;width:50px;" value="0"/></td><td></td><td><a href="#" id="'+row_id+'" class="drop_dn" name="drop_dn"><i class="fa fa-trash-o fa-lg"></i> &nbsp;Remove</a></td></tr>';
	$("table#spec_dev_cost tr:last").after(new_row);
	row_id++;
});

$('.drop_dn').live('click', function () {
	var id = $(this).attr('id');
	var r = confirm("Do You Want To Remove This Row?");
	if (r == true) {
		var row = "#row_add" + id;
		$(row).remove();
	}
});
*/
</script>
<?php
}




/**
 * Created By Shah Mojjammal
 * Date : 23-07-2018
 * Out Sole Calculation Data Save.
 */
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
	
	$outsole_part = $_POST['out_sole_part_no'];
	$outsole_part_desc = $_POST['out_sole_part_desc'];
	$season_code = $_POST['season_code'];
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
	$sl = $_POST['sl'];
	$outsole_status = "";
	$outsole_id_pre = "";
	$outsole_id = "";
	
	$outsole_status = ReturnFieldValue("tbl_cost_outsole_main_part", "season='$season_code' AND season_year='$season_year' AND outsole_part='$outsole_part'", "status");
	
	$outsole_id_pre = ReturnFieldValue("tbl_cost_outsole_main_part", "outsole_id = (SELECT TOP 1 outsole_id FROM tbl_cost_outsole_main_part ORDER BY id DESC)", "outsole_id");
	
	$outsole_id = $outsole_id_pre + 1;
	
	if ($outsole_status != 1) {
		if ($outsole_part != "") {
			$sqlmain = "INSERT INTO [tbl_cost_outsole_main_part]		([outsole_id],[outsole_part],[outsole_part_desc],[season],[season_year],[total_comp_mat_cost],[sub_total_mat_cost],[common_mat_cost],[devlop_cost],[rejection_percent],[rejection_value],[total_mat_cost],[outsole_fact_cost],[user_id],[create_date],[status]) VALUES ('$outsole_id','$outsole_part','$outsole_part_desc','$season_code','$season_year','$compo_cost','$sub_total_mat_cost','$common_mat_cost','$develop_cost','$rejection_per','$rejection_value','$total_mat_cost','$outsole_grand_total','$user_id','$entry_date',1)";
			odbc_exec($conn_db, $sqlmain);
		}

		if (isset($sl)) {
			foreach ($sl as $i => $sl1) {
				$comp_part_no = $_POST['comp_part_no'][$i];
				$comp_part_desc = $_POST['comp_part_desc'][$i];
				$um = $_POST['um'][$i];
				$qty = $_POST['qty'][$i];
				$rate = $_POST['rate'][$i];
				$costing = $_POST['costing'][$i];
				
				$val.="INSERT INTO [tbl_cost_outsole_compo_part] 	([outsole_id],[component_sl],[season],[season_year],[element_part_no],[element_part_desc],[component_part_no],[component_part_desc],[uom],[cunsumption],[unit_of_price],[total_of_price],[create_date],[user_id],[status]) VALUES ($outsole_id,'$sl1','$season_code','$season_year','$outsole_part','$outsole_part_desc','$comp_part_no','$comp_part_desc','$um','$qty','$rate','$costing','$entry_date','$user_id',1);";
			}
			$val = rtrim($val, ',');
			odbc_exec($conn_db, $val);
		}
	} else {
		?>
			<script language="javascript">alert("Already Exists");</script>
		<?php
	}
	
	if (!odbc_error()) {
		odbc_commit($conn_db);
		?>
			<script language="javascript">alert("Cost Insert Successfully");</script>
		<?php
	} else {
		odbc_rollback($conn_db);
	}
	odbc_close($conn_db);
	out_sole_list_search();
}

/**
 * Created By Shah Mojjammal
 * Date : 22-07-2018
 */
 // Standard Cost Entry
function outsole_stnd_cost_insert() {
	include('admin/connection.php');
	$user_id = $_SESSION['SESS_MEMBER_ID'];
	
	$re_sql="SELECT [id]
      ,[season]
      ,[season_year]
      ,[common_mat_cost]
      ,[devlop_cost]
      ,[rejection_percent]
      ,[status]
  FROM [tbl_cost_outsole_family_basic]
  WHERE [status] = 1
  ORDER BY [season_year],[season] ASC";

	$rs = odbc_exec($conn_db,$re_sql);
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
				<div style="padding:1px;"><h4>OUTSOLE STANDARD COST</h4></div>
			</div>
			<div class="container-fluid">
				<div class="row-fluid">
					<form method="POST" action="cost_home.php" class="form-horizontal">
						<input type="hidden" name="sql" value="outsole_stnd_cost_save">
						<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
						<div class="span4">
							<div class="widget">
								<div class="widget-title"><h5>ENTER OUTSOLE STANDARD COST</h5></div>
								<div class="padded">				
									<table>
										<tr>
											<td>SEASON : </td>
											<td>
												<select name="season_code" id="season_code" class="input-big">
													<option value="SS">SS</option>
													<option value="AW">AW</option>
												</select>
											</td>
										</tr>
										<tr>
											<td>SEASON YEAR : </td>
											<td><select name="season_year" id="season_year" class="input-big">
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
											<td>COMMON MATERIAL COST : </td>
											<td>
												<input type="text"  name="commat_cost" id="commat_cost" class="input-big" />
											</td>
										</tr>
										<tr>
											<td>DEVELOPMENT COST : </td>
											<td>
												<input type="text"  name="devlop_cost" id="devlop_cost" class="input-big" />
											</td>
										</tr>
										<tr>
											<td>REJECTION % : </td>
											<td>
												<input type="text"  name="reject_per" id="reject_per" class="input-big" />
											</td>
										</tr>
										<tr>
											<td></td>
											<td><button type="submit" class="btn btn-success">SUBMIT</button></td>
										</tr>
									</table>
								</div>
							</div>
						</div>
					</form>
					<div class="span7">
						<div class="widget">
							<div class="widget-title"><h5>OUTSOLE STANDARD COST EDIT</h5></div>
							<div class="padded">
								<table class="table table-bordered table-condensed table-datatable" id="datatable-2" >
									<thead>
										<th>SEASON</th>
										<th>SEASON YEAR</th>
										<th>COMMON MATERIAL COST</th>
										<th>DEVELOPMENT COST</th>
										<th>REJECTION %</th>
										<?php if ($_SESSION['SESS_AREA'] == 'Costing'){ ?>
										<th>ACTION</th>
										<?php }?>
									</thead>
									<tbody>
										<?php
										while(odbc_fetch_row($rs)){
										echo '<tr>
											<td class="season_code">'.odbc_result($rs,"season").'</td>
											<td class="season_year">'.odbc_result($rs,"season_year").'</td>
											<td class="common_mat_cost">'.number_format((float)odbc_result($rs,"common_mat_cost"), 2, '.', '').'</td>
											<td class="devlop_cost">'.number_format((float)odbc_result($rs,"devlop_cost"), 2, '.', '').'</td>
											<td class="rejection_percent">'.number_format((float)odbc_result($rs,"rejection_percent"), 2, '.', '').'</td>';
											if ($_SESSION['SESS_AREA'] == 'Costing'){
												echo '<td>
												<button type="button" class="btn btn-success btn-lg std_editbtn" id="'.odbc_result($rs,"id").'" >EDIT</button>
												</td>';
												
											}
										echo ' </tr>';
										}
									echo '</tbody>';
									?>
								</table>
							</div>
						</div>	
					</div>
				</div>
			</div>
		</div>
	</div>
<script>
	$(document).ready(function(){
		$("body").on("click", ".std_editbtn",function(){
			var btnid=$(this).attr("id");
			$("#std_id_value").val(btnid);
			$("#modalFormOutsole").modal("show");
			var season_code=$(this).closest("tr").find(".season_code").html();
			var season_year=$(this).closest("tr").find(".season_year").html();
			var common_mat_cost=$(this).closest("tr").find(".common_mat_cost").html();
			var devlop_cost=$(this).closest("tr").find(".devlop_cost").html();
			var rejection_percent=$(this).closest("tr").find(".rejection_percent").html();
			$("#season_code").val(season_code);
			$("#season_year").val(season_year);
			$("#com_mat_cost").val(common_mat_cost);
			$("#dev_cost").val(devlop_cost);
			$("#rejection_per").val(rejection_percent);
		});
		
		$("#outsole_form_submit").on("click",function(){
			var form_data=$("#outsole_details").serialize();
			$.ajax({
				type:"POST",
				url:"costing/costing_outsole.php",
				data:form_data,
				beforeSend: function () {
					$(".submitBtn").attr("disabled","disabled");
					$(".modal-body").css("opacity", ".5");
				},
				success:function(result){
					//alert(result);
					if(result != ""){
					$("#season_code").val("");
					$("#season_year").val("");
					$("#usd_value").val("");
					$("#euro_value").val("");
					$("#convertion_rate").val("");
					$(".statusMsg").html("<span style='color:green;'>Thanks Currency Value Updated.</p>");
					location.reload(true); 
				}else{
					$(".statusMsg").html("<span style='color:red;'>Some problem occurred, please try again.</span>");
				}
				$(".submitBtn").removeAttr("disabled");
				$(".modal-body").css("opacity", "");
				}
			})
		});
});
</script>
<!-- Modal -->
<div class="modal fade" id="modalFormOutsole" role="dialog" style="overflow: hide; background-color: none !important; border: none; height: 390px;">
    <div class="modal-dialog" style="width:530px;">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                    <span class="sr-only">Close</span>
                </button>
                <h4 class="modal-title" id="myModalLabel">OUTSOLE STANDARD COST EDIT FORM</h4>
            </div>
            
            <!-- Modal Body -->
            <div class="modal-body">
                <p class="statusMsg"></p>
                <form role="form" id="outsole_details">
				<input type="hidden" name="std_id_value" id="std_id_value">
				<input type="hidden" name="token" value="outsole_data_token">
				<input type="hidden" name="user_id" value="<?php echo $_SESSION["SESS_MEMBER_ID"]; ?>">
					<table>
						<tr>
							<td>SEASON CODE : </td>
							<td>
								<select class="form-control input-medium" id="season_code" name="season_code">
									<option value="SS">SS</option>
									<option value="AW">AW</option>
								</select>
							</td>
						</tr>
						<tr>
							<td>SEASON YEAR : </td>
							<td>
								<select name="season_year" id="season_year" class="form-control input-medium">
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
							<td>COMMON MATERIAL COST : </td>
							<td>
								<input type="text"  name="com_mat_cost" id="com_mat_cost" class="input-big" />
							</td>
						</tr>
						<tr>
							<td>DEVELOPMENT COST : </td>
							<td>
								<input type="text"  name="dev_cost" id="dev_cost" class="input-big" />
							</td>
						</tr>
						<tr>
							<td>REJECTION % : </td>
							<td>
								<input type="text"  name="rejection_per" id="rejection_per" class="input-big" />
							</td>
						</tr>
					</table>
                </form>
            </div>
            
            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">CLOSE</button>
                <button type="button" class="btn btn-primary submitBtn" id="outsole_form_submit" >SUBMIT</button>
            </div>
        </div>
    </div>
</div>
	<?php
}

/**
 * Created By Shah Mojjammal
 * Date : 22-07-2018
 * Standard Cost Save
 */
function outsole_stnd_cost_save() {
	include('admin/connection.php');
	$user_id = $_SESSION['SESS_MEMBER_ID'];
	if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
		$msg = "Form Already Submitted ";
		message($msg);
		return false;
	endif;
	$_SESSION['prevFormID'] = $_POST['user_from_id'];
	$season_code = $_POST['season_code'];
	$season_year = $_POST['season_year'];
	$com_mat_cost = $_POST['commat_cost'];
	$dev_cost = $_POST['devlop_cost'];
	$rejection_per = $_POST['reject_per'];
	$status = 1;
	$entry_date = date('Y-m-d H:i:s');
	odbc_autocommit ($conn_db, false);
	
	$chk_season_code = ReturnFieldValue("tbl_cost_outsole_family_basic", "season='$season_code' AND season_year='$season_year'", "id");
	
	if ($chk_season_code != ''){
		?>
			<script language="javascript">	alert("Outsole Standard Cost Already Exist");</script>
		<?php
	} else {
		$query = "INSERT INTO [tbl_cost_outsole_family_basic]
		([season]
      ,[season_year]
      ,[common_mat_cost]
      ,[devlop_cost]
      ,[rejection_percent]
      ,[create_date]
      ,[user_id]
      ,[status])
		VALUES ('$season_code','$season_year','$com_mat_cost','$dev_cost','$rejection_per','$entry_date','$user_id','$status')";
		odbc_exec($conn_db, $query);

		if (!odbc_error()) {
			odbc_commit($conn_db);
			?>
			<script language="javascript">	alert("Outsole Standard Cost Save Successfully");</script>
			<?php
		} else {
			odbc_rollback($conn_db);
		}
		odbc_close($conn_db);
		outsole_stnd_cost_insert();
	}
}

/**
 * Created By Shah Mojjammal
 * Date : 23-07-2018
 * Out Sole Complete Cost Search.
 */
function outsole_cost_completed_list() {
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
				<div style="padding:1px;"><h4>OUT SOLE SEARCH FOR COST COMPLETED</h4></div>
			</div>
			<div class="container-fluid">
				<div class="row-fluid">
					<form method="POST" action="cost_home.php" class="form-horizontal">
						<input type="hidden" name="sql" value="outsole_complet_list_search_result">
						<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
						<div class="span5">
							<div class="widget">
								<div class="widget-title"><h5>SEARCH AREA</h5></div>
								<div class="padded">				
									<table>
										<tr>
											<td>SEASON CODE : </td>
											<td>
												<select name="season_code" id="season_code" class="input-big">
													<option value="">ALL</option>
													<option value="SS">SS</option>
													<option value="AW">AW</option>
												</select>
											</td>
										</tr>
										<tr>
											<td>SEASON YEAR : </td>
											<td><select name="season_year" id="season_year" class="input-big">
													<option value="">ALL</option>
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
											<td>OUT SOLE PART NO : </td>
											<td>
												<input type="text" name="outsole_part_no" id="outsole_part_no" class="input-big">	
											</td>
										</tr>
										<tr>
											<td></td>
											<td><button type="submit" class="btn btn-success">SUBMIT</button></td>
										</tr>
									</table>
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


/**
 * Created By Shah Mojjammal
 * Date : 21-05-2018
 * Out Sole Complete Cost List search result
 */
function outsole_cost_compl_search_result(){
	include("admin/connection.php");
	$user_area = $_SESSION['SESS_AREA'];
	$season_code = "";
	$season_year = "";
	$out_sole_part = "";
	$condition = "";
	
	if (isset($_POST['season_code']) && !empty($_POST['season_code'])) {
		$season_code = $_POST['season_code'];
		$condition.= " AND [season] = '".$season_code."'";
	}

	if (isset($_POST['season_year']) && !empty($_POST['season_year'])) {
		$season_year = $_POST['season_year'];
		$condition.= " AND [season_year] = '".$season_year."'";
	}
	
	if (isset($_POST['outsole_part_no']) && !empty($_POST['outsole_part_no'])) {
		$out_sole_part = $_POST['outsole_part_no'];
		$condition = " AND [outsole_part] LIKE ('".$out_sole_part."%')";
	}
	
$sql="SELECT [id]
,[outsole_id]
,[outsole_part]
,m.DESCRIPTION [outsole_part_desc]
,[season]
,[season_year]
,[total_comp_mat_cost]
,[common_mat_cost]
,[sub_total_mat_cost]
,[rejection_percent]
,[rejection_value]
,[total_mat_cost]
,[devlop_cost]
,[outsole_fact_cost]
,[user_id]
,[update_by]
,[create_date]
,[update_date]
,[status]
FROM [tbl_cost_outsole_main_part] o
LEFT OUTER JOIN material_list m on o.outsole_part=m.PART_NO
WHERE [status] = 1 $condition
ORDER BY [outsole_part] ASC";
	
	//$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'SEASON WISE OUT SOLE LIST';
    //$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;
	
	$rs = odbc_exec($conn_db,$sql);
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
					<div class="widget-title"><h4>OUT SOLE COST COMPLETED LIST</h4></div>
					<div class="padded" style="overflow: scroll;">
					<table class="table table-bordered table-condensed table-datatable" id="datatable-3" >
						<thead><tr>
							<th>OUT SOLE ID</th>
							<th>SEASON</th>
							<th>SEASON YEAR</th>
							<th>PART NO</th>
							<th>PART DESCRIPTION</th>
							<th>COMPONENT COST</th>
							<th>COMMON MAT COST</th>
							<th>SUB TOTAL MAT COST</th>
							<th>REJECTION %</th>
							<th>REJECTION COST</th>
							<th>TOTAL MATERIAL COST</th>
							<th>DEVELOPMENT COST</th>
							<th>OUT SOLE TOTAL COST</th>
							<?php if ($_SESSION['SESS_AREA'] == 'Costing'){ ?>
							<th colspan="2">ACTION</th>
							<?php } ?>
						</tr></thead>
						<tbody>
						<?php
						while(odbc_fetch_row($rs)){
							echo '<tr>';
								echo '<td>'.odbc_result($rs,"outsole_id").'</td>
								<td>'.odbc_result($rs,"season").'</td>
								<td>'.odbc_result($rs,"season_year").'</td>
								<td>'.odbc_result($rs,"outsole_part").'</td>
								<td>'.odbc_result($rs,"outsole_part_desc").'</td>
								<td>'.number_format((float)odbc_result($rs,"total_comp_mat_cost"), 2, '.', '').'</td>
								<td>'.number_format((float)odbc_result($rs,"common_mat_cost"), 2, '.', '').'</td>
								<td>'.number_format((float)odbc_result($rs,"sub_total_mat_cost"), 2, '.', '').'</td>
								<td>'.number_format((float)odbc_result($rs,"rejection_percent"), 2, '.', '').'</td>
								<td>'.number_format((float)odbc_result($rs,"rejection_value"), 2, '.', '').'</td>
								<td>'.number_format((float)odbc_result($rs,"total_mat_cost"), 2, '.', '').'</td>
								<td>'.number_format((float)odbc_result($rs,"devlop_cost"), 2, '.', '').'</td>
								<td>'.number_format((float)odbc_result($rs,"outsole_fact_cost"), 2, '.', '').'</td>';
								$check = odbc_result($rs,"outsole_fact_cost");
								if ($_SESSION['SESS_AREA'] == 'Costing'){
									if ($check != ""){
										echo '<td><a class="btn btn-info" href="cost_home.php?m=out_sole_costing_view&out_sole_id='.odbc_result($rs,"outsole_id").'" target="_new">VIEW</a></td>';
										echo '<td><form method="POST" action="cost_home.php" name="out_sole_costing_edit" target="_blank">
											<input type="hidden" name="sql" value="out_sole_costing_edit">
											<input type="hidden" name="token" value="out_sole_costing_edit">
											<input type="hidden" name="out_sole_id" value='.odbc_result($rs,"outsole_id").'>
											<button class="btn btn-info" type="submit" name="submit" value="EDIT">EDIT</button>
										</form></td>';
									}
								}
							echo '</tr>';
						}
						echo '</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>';
}

function u1_outsole_print($id) {
	
    $title = getcwd() . '\\bom_img\\';
	$query = "SELECT tbl_cost_outsole_main_part.outsole_id
 FROM tbl_cost_outsole_main_part tbl_cost_outsole_main_part
 WHERE tbl_cost_outsole_main_part.outsole_id = $id
 ORDER BY tbl_cost_outsole_main_part.outsole_id";

    $filename = 'outsole';
    $daterange = "OUT SOLE SHEET";
	$output_name= "outsole";
	$show="OK";
    crystalreport($filename, $query, $title, $daterange,$output_name,$show);
}
	
/**
 * Created By Shah Mojjammal
 * Date : 24-07-2018
 * Out Sole Calculation Edit Form.
 */
function out_sole_costing_edit() {
require("admin/connection.php");
$outsole_id = $_REQUEST["out_sole_id"];
$user_id = $_SESSION['SESS_MEMBER_ID'];

$os_part_no = ReturnFieldValue("tbl_cost_outsole_main_part", "id='$outsole_id'", "outsole_part");
$season_code = ReturnFieldValue("tbl_cost_outsole_main_part", "id='$outsole_id'", "season");
$season_year = ReturnFieldValue("tbl_cost_outsole_main_part", "id='$outsole_id'", "season_year");
//echo $os_part_no.$season_code.$season_year;

$sql = "SELECT PART_NO,  ifsapp.Inventory_Part_API.Get_Description(CONTRACT, PART_NO)  PART_DESC, COMPONENT_PART,  ifsapp.Inventory_Part_API.Get_Description(CONTRACT, COMPONENT_PART)  COM_PART_DESC,QTY_PER_ASSEMBLY, PRINT_UNIT, CONSUMPTION_ITEM, (SELECT ESTIMATED_MATERIAL_COST FROM IFSAPP.INVENTORY_PART_CONFIG PS WHERE PS.CONTRACT='UNIT1' AND PART_NO=PS.COMPONENT_PART) ESTIMATED_MATERIAL_COST
FROM IFSAPP.PROD_STRUCTURE PS
WHERE PS.CONTRACT='UNIT1' AND CONSUMPTION_ITEM != 'Not Consumed' AND  PART_NO ='".$os_part_no."'";

$rs = odbc_exec($conn_ifs, $sql);
while (odbc_fetch_row($rs)) {
	$out_sole_part_no = odbc_result($rs, 'PART_NO');
	$out_sole_part_desc = odbc_result($rs, 'PART_DESC');
}
?>
<form method="POST" action="cost_home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="outsole_cost_edit_form" id="outsole_cost_edit_form" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
	<div class="sidebar">
		<ul>				
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<button type="submit" id="submit" value="Save"><li><a id="save"><img alt="" src="images/save.png" title="Save"></a></li></button>
			<li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
		</ul>
	</div>
<div class="main-area">
<div class="table-content">
<div class="headerbar"><div style="padding:1px;"><h4>OUT SOLE COST INFORMATION EDIT</h4></div></div>		
<input type="hidden" name="sql" id="outsole_mat_cost_edit_submit" value="outsole_mat_cost_edit_submit">
<input type="hidden" name="out_sole_part_no" value="<?php echo $out_sole_part_no; ?>">
<input type="hidden" name="out_sole_part_desc" value="<?php echo $out_sole_part_desc; ?>">
<input type="hidden" name="out_sole_id" value="<?php echo $outsole_id; ?>">
<input type="hidden" name="action" value="Save">
<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
<div class="row">
<div class="span12">
<div class="widget">
<div class="widget-title">
<h4 class="col-sm-12" style="padding-left: 0; padding-right:0">MATERIAL COST EDIT FOR OUT SOLE : [<?php echo $os_part_no; ?>]</h4>
<div class="text-left"><h5><span class="label label-warning"></span></h5></div>
</div>
<div class="padded">
<div class="row">
<div class="col-sm-12 col-md-12">
<div class="thumbnail">
<table>
<tr>
<td><h4 class="label label-primary">OUT SOLE PART NO :</h4></td>
<td>&nbsp;</td>
<td><h4 class="col-sm-12 label label-warning" style="padding-left: 0; padding-right:0"><?php echo $os_part_no; ?></h4></td>
<td>&nbsp;</td>
<td class="label label-primary">SEASON :</td>
<td><select name="season_code" id="season_code" class="input-big">
<option value="SS" <?php if ($season_code == "SS") echo "Selected"; ?>>SS</option>
<option value="AW" <?php if ($season_code == "AW") echo "Selected"; ?>>AW</option>
</select>
</td>
</tr>
<tr>
<td><h4 class="label label-primary">OUT SOLE PART DESC :</h4></td>
<td>&nbsp;</td>
<td><h4 class="col-sm-12" style="padding-left: 0; padding-right:0"><?php echo $out_sole_part_desc; ?></h4></td>
<td>&nbsp;</td>
<td class="label label-primary">SEASON YEAR :</td>
<td>
<select name="season_year" id="season_year" class="input-big">
<?php
//$cy = date("y");
$i = date("y") - 2;
$j = date("y") + 3;
for ($i; $i < ($j); $i++) {
echo '<option value="'.$i.'"';
if ($season_year == $i) echo "Selected";
echo '>'.$i.'</option>';
}
?>
</select>
</td>
</tr>
</table>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="span12">
<div class="widget">
<div class="widget-title">Out Sole Material Cost Edit</div>
<div class="padded">				
<?php
$total = 0;
$counter_sl = 1;

$query = "SELECT PART_NO,  ifsapp.Inventory_Part_API.Get_Description(CONTRACT, PART_NO)  PART_DESC, COMPONENT_PART,  ifsapp.Inventory_Part_API.Get_Description(CONTRACT, COMPONENT_PART)  COM_PART_DESC,QTY_PER_ASSEMBLY, PRINT_UNIT, CONSUMPTION_ITEM, (SELECT ESTIMATED_MATERIAL_COST FROM IFSAPP.INVENTORY_PART_CONFIG PS WHERE PS.CONTRACT='UNIT1' AND PART_NO=PS.COMPONENT_PART) ESTIMATED_MATERIAL_COST
FROM IFSAPP.PROD_STRUCTURE PS
WHERE PS.CONTRACT='UNIT1' AND CONSUMPTION_ITEM != 'Not Consumed' AND  PART_NO ='".$os_part_no."'";

$rs_total = odbc_exec($conn_ifs, $query);
$rs_dtls = odbc_exec($conn_ifs, $query);

if(best_odbc_num_rows($rs_total) > 0){
echo '<table id="outsole_material" class="table-bordered ">
<thead>
	<tr><td colspan=8 style="background-color:#DAF7A6;"><strong>OUT SOLE</strong></td></tr>
	<tr>
		<th width="212px">ELEMENT PART NO</th>
		<th width="212px">COMPONENT PART NO</th>
		<th colspan="2" width="212px">COMPONENT PART DESC</th>
		<th width="80px">UOM</th>
		<th width="95px">QUANTITY</th>
		<th width="83px">RATE/UOM</th>
		<th width="83px">COST (BDT)</th>
	</tr>
</thead>';
while (odbc_fetch_row($rs_dtls)) {
$counter_sl;
$part_no = odbc_result($rs_dtls, 'PART_NO');
$comp_part_no = odbc_result($rs_dtls, 'COMPONENT_PART');
$comp_part_desc = odbc_result($rs_dtls, 'COM_PART_DESC');
$um = odbc_result($rs_dtls, 'PRINT_UNIT');
$qty = odbc_result($rs_dtls, 'QTY_PER_ASSEMBLY');
$qty_val = number_format((float)$qty, 4, '.', '');
$rate = odbc_result($rs_dtls, 'ESTIMATED_MATERIAL_COST');
$rate_val = number_format((float)$rate, 4, '.', '');
$cost_val = number_format((float)($qty_val * $rate_val), 4, '.', '');

if($rate==0 || $rate==0.0000){
//$rate = ReturnFieldValueIFS("ifsapp.INVENTORY_PART_CONFIG", "PART_NO='$comp_part_no'", "LATEST_PURCHASE_PRICE");
//$rate = ReturnFieldValueIFS("ifsapp.INVENTORY_PART_CONFIG", "PART_NO='$comp_part_no' AND CONTRACT='UNIT1'", "ESTIMATED_MATERIAL_COST");
}
$total += $cost_val;

$com_met_cost = ReturnFieldValue("tbl_cost_outsole_family_basic", "season = '".$season_code."' AND season_year = '".$season_year."'", "common_mat_cost");
$dev_cost_total = ReturnFieldValue("tbl_cost_outsole_family_basic", "season = '".$season_code."' AND season_year = '".$season_year."'", "devlop_cost");
$estrej_perc = ReturnFieldValue("tbl_cost_outsole_family_basic", "season = '".$season_code."' AND season_year = '".$season_year."'", "rejection_percent");
$rejection_percent = ($total + $com_met_cost)* ($estrej_perc/100);
$grand_total = $total+$com_met_cost+$rejection_percent+$dev_cost_total;


echo'<tbody>';
echo'<tr>';
echo '<td><input type="hidden" name="sl[]" value="'.$counter_sl.'"/><input type="hidden" name="part_no[]" value="'.$part_no.'"/>'.$part_no.'</td>';
echo '<td><input type="hidden" name="comp_part_no[]" value="'.$comp_part_no.'"/>'.$comp_part_no.'</td>';
echo '<td colspan="2"><input type="hidden" name="comp_part_desc[]" value="'.$comp_part_desc.'"/>'.$comp_part_desc.'</td>';
echo '<td><input type="hidden" name="um[]" value="'.$um.'"/>'.mb_strtoupper($um).'</td>';
echo '<td><input type="hidden" name="qty[]" class="qty_val" value="'.$qty_val.'"/>'.$qty_val.'</td>';
echo '<td><input type="text" style="width:80px;" name="rate[]"  class="rate_val" value="'.$rate_val.'"/></td>';
echo '<td><input type="text" style="width:80px;" class="costing" name="costing[]" value="'.$cost_val.'"/></td>';
echo'</tr>';
$counter_sl++;
}
echo'<tr>';
echo '<td colspan="7"><strong>DIRECT MATERIAL COST : </strong></td>';
echo '<td><input type="text" style="width:80px;" name="component_totalcost" class="component_totalcost" value="'.number_format((float)$total, 4, '.', '').'" readonly="readonly" /></td>';
echo'</tr>';
?>
<tr>
<td colspan="4" style="width:67%;"><strong>COMMON MATERIALS COST : </strong></td>
<td style="width:5%;"><input type="text" style="width:50px;" class="amu cmc" name="com_met_cost_amu" id="job_work_amu" value="<?php echo number_format((float)$com_met_cost, 4, '.', ''); ?>" readonly="readonly"/></td>
<td style="width:10%;" colspan="2"></td>
<td><input type="text" style="width:80px;" name="com_met_cost" id="com_met_cost" value="<?php echo number_format((float)$com_met_cost, 4, '.', ''); ?>" readonly="readonly"/></td>
</tr>
<tr>
<td colspan="7" style="width:67%;"><strong>SUB TOTAL : MATERIALS COST : </strong></td>
<td><input type="text" style="width:80px;" name="sub_tot_met_cost" id="sub_tot_met_cost" value="<?php echo number_format((float)($total+$com_met_cost), 4, '.', ''); ?>" readonly="readonly"/></td>
</tr>
<?php
echo'<tr>';
echo '<td colspan="4" style="width:67%;"><strong>ESTIMATED REJECTION % : </strong></td>';
echo '<td style="width:5%;"><input type="text" style="width:50px;" class="amu erc" name="outsole_rejection_per" id="outsole_rejection_per" value="'.number_format((float)$estrej_perc, 4, '.', '').'" readonly="readonly"/></td>';
echo '<td style="width:10%;" colspan="2"></td>';
echo '<td><input type="text" style="width:80px;" name="outsole_rej_cost_total" id="outsole_rej_cost_total" value="'.number_format((float)$rejection_percent, 4, '.', '').'" readonly="readonly"/></td>';
echo'</tr>';
echo'<tr>';
echo '<td colspan="7"><strong>TOTAL MATERIAL COST : </strong></td>';
echo '<td><input type="text" style="width:80px;" name="mat_cost_total" id="mat_cost_total" value="'.number_format((float)($total+$com_met_cost+$rejection_percent), 4, '.', '').'" readonly="readonly"/></td>';
echo'</tr>';
?>
<tr>
<td colspan="7" style="padding: 0px;">
<table width="100%">
<tr>
<td style="width: 20%;" valign="top"><strong>DEVELOPMENT COST : </strong></td>
<td style="width: 80%;"></td>
</tr>
</table>
</td>
<td valign="top"><input type="text" style="width:80px;" name="dev_cost" id="dev_cost" value="<?php echo number_format((float)$dev_cost_total, 4, '.', ''); ?>" readonly="readonly"/></td>
</tr>
<?php
echo'<tr>';
echo '<td colspan="7"><strong>OUT SOLE FACTORY COST : </strong></td>';
echo '<td><input type="text" style="width:80px;" name="grand_total" id="grand_total" value="'.number_format((float)$grand_total, 4, '.', '').'" readonly="readonly"/></td>';
echo'</tr>';
echo'<tr>';
echo '<td colspan="7"></td>';
echo '<td><input type="button" class="btn btn-success btn-lg" id="AllCalcu" value="CALCULATE"/></td>';
echo'</tr>';
} else {
	echo "DATA NOT AVAILABLE.";
}

echo '</tbody></table>';
?>
</div>
</div>
</div>
</div>
</div>
</div>
</form>
<script type="text/javascript">
var row_id = 1;

$(document).on("change", ".rate_val", function() {
	var rate_val= $(this).val();
	var rate= parseFloat(rate_val);
	var qty_val= $(this).closest("tr").find(".qty_val").val();
	var qty= parseFloat(qty_val);
	var costing=rate*qty;
	var costing=parseFloat(costing).toFixed(4);
	$(this).closest("tr").find(".costing").val(costing);
	g_total();
	mat_cost_subtotal();
	est_rej_cost();
	mat_cost_total();
});

$(document).on("change", ".costing", function() {
	est_rej_cost();
	g_total();
});

$(document).on("change", ".amu", function() {
	$.when( percent_calc() ).done(function() {
		$.when(cmc_cost_total()).done(function(){
			$.when(est_rej_cost()).done(function(){
				dev_cost_total();
			});
		});
	});
});

$(document).on("change", ".per", function() {
	$.when( amount_calc() ).done(function() {
		$.when(cmc_cost_total()).done(function(){
			$.when(est_rej_cost()).done(function(){
				dev_cost_total();
			});
		});
	});
});

function percent_calc(){
	$(".amu").each(function(){
		var amu= $(this).val();
		var component_totalcost= $(".component_totalcost").val();
		var per= parseFloat((amu/component_totalcost)*100).toFixed(4);
		$(this).closest("tr").find(".per").val(per);
	});
}

function amount_calc(){
	$(".per").each(function(){
		var per= $(this).val();
		var component_totalcost= $(".component_totalcost").val();
		var amount_calc= parseFloat((per*component_totalcost)/100).toFixed(4);
		$(this).closest("tr").find(".amu").val(amount_calc);
	});
}

function dev_cost_total(){
	var d_total=0;
	d_total = $("#dev_cost").val();
	d_total = parseFloat(d_total).toFixed(4);
	$("#dev_cost").val(d_total);
	g_total();
}

function cmc_cost_total(){
	var c_total=0;
	$(".cmc").each(function(){
		c_total+=parseFloat($(this).val());
	})
	c_total=parseFloat(c_total).toFixed(4);
	$("#com_met_cost").val(c_total);
	g_total();
}

function est_rej_cost(){
	var est_total=0;
	var est_val_cal=0;
	var all_mat_cost = $(".component_totalcost").val();
	all_mat_cost = parseFloat(all_mat_cost);
	var com_mat_cost = $(".cmc").val();
	com_mat_cost = parseFloat(com_mat_cost);
	$(".erc").each(function(){
		est_total+=parseFloat($(this).val());
	})
	est_val_cal = (all_mat_cost+com_mat_cost)*(est_total/100);
	est_val_cal = parseFloat(est_val_cal).toFixed(4);
	$("#outsole_rej_cost_total").val(est_val_cal);
	g_total();
}

function mat_cost_subtotal(){
	var met_cost = $(".component_totalcost").val();
	var com_cost_total = $("#com_met_cost").val();
	var cost_subtotal = (parseFloat(met_cost)+parseFloat(com_cost_total)).toFixed(4);
	cost_subtotal = parseFloat(cost_subtotal).toFixed(4);
	$("#sub_tot_met_cost").val(cost_subtotal);
	g_total();
}

function mat_cost_total(){
	var subtot_met_cost = $("#sub_tot_met_cost").val();
	var rej_cost_total = $("#outsole_rej_cost_total").val();
	var cost_total = (parseFloat(subtot_met_cost)+parseFloat(rej_cost_total)).toFixed(4);
	matcost_total = parseFloat(cost_total).toFixed(4);
	$("#mat_cost_total").val(matcost_total);
	g_total();
}

function g_total(){
	var sum = 0;
	var matsum = 0;
	$(".costing").each(function(){
		matsum += +$(this).val();
		sum = matsum;
		sum = parseFloat(sum).toFixed(4);
	});
	$(".component_totalcost").val(sum);
	var x = $(".component_totalcost").val();
	x = parseFloat(x);
	var c= $("#com_met_cost").val();
	c=parseFloat(c);
	var e= $("#outsole_rej_cost_total").val();
	e=parseFloat(e);
	var d= $("#dev_cost").val();
	d=parseFloat(d);
	var z = x + c + d + e;
	z = parseFloat(z).toFixed(4);
	$("#grand_total").val(z);
}

$('#AllCalcu').click(function(){
	percent_calc();
	amount_calc();
	dev_cost_total();
	cmc_cost_total();
	est_rej_cost();
	mat_cost_total();
	g_total();
});
</script>
<?php
}




/**
 * Created By Shah Mojjammal
 * Date : 23-07-2018
 * Out Sole Calculation Edit Data Save.
 */
function outsole_mat_cost_edit_submit() {
	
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
	
	$out_sole_id = $_POST['out_sole_id'];
	$outsole_part = $_POST['out_sole_part_no'];
	$outsole_part_desc = $_POST['out_sole_part_desc'];
	$season_code = $_POST['season_code'];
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
	$sl = $_POST['sl'];
	
	if ($out_sole_id != "") {
		if ($outsole_part != "") {
			$sqlmain = "UPDATE [tbl_cost_outsole_main_part] SET
			[total_comp_mat_cost] = '$compo_cost'
			,[sub_total_mat_cost] = '$sub_total_mat_cost'
			,[common_mat_cost] = '$common_mat_cost'
			,[devlop_cost] = '$develop_cost'
			,[rejection_percent] = '$rejection_per'
			,[rejection_value] = '$rejection_value'
			,[total_mat_cost] = '$total_mat_cost'
			,[outsole_fact_cost] = '$outsole_grand_total'
			,[update_by] = '$user_id'
			,[update_date] = '$entry_date'
			WHERE [id] = ".$out_sole_id."";
			
			$sql_history = "INSERT INTO tbl_cost_outsole_main_part_his SELECT * FROM tbl_cost_outsole_main_part WHERE outsole_id = '$out_sole_id'";
			odbc_exec($conn_db, $sql_history);
			odbc_exec($conn_db, $sqlmain);
		}

		if (isset($sl)) {
			foreach ($sl as $i => $sl1) {
				$comp_part_no = $_POST['comp_part_no'][$i];
				$comp_part_desc = $_POST['comp_part_desc'][$i];
				$um = $_POST['um'][$i];
				$qty = $_POST['qty'][$i];
				$rate = $_POST['rate'][$i];
				$costing = $_POST['costing'][$i];
				
				$val.="INSERT INTO [tbl_cost_outsole_compo_part] 	([outsole_id],[component_sl],[season],[season_year],[element_part_no],[element_part_desc],[component_part_no],[component_part_desc],[uom],[cunsumption],[unit_of_price],[total_of_price],[create_date],[user_id],[status]) VALUES ($out_sole_id,'$sl1','$season_code','$season_year','$outsole_part','$outsole_part_desc','$comp_part_no','$comp_part_desc','$um','$qty','$rate','$costing','$entry_date','$user_id',1);";
			}
			$val = rtrim($val, ',');
			
			$com_history = "INSERT INTO tbl_cost_outsole_compo_part_his SELECT * FROM tbl_cost_outsole_compo_part WHERE outsole_id = '$out_sole_id'";
			odbc_exec($conn_db, $com_history);
			
			$del_sql = "DELETE FROM [tbl_cost_outsole_compo_part] WHERE [outsole_id] = '".$out_sole_id."'";
			odbc_exec($conn_db, $del_sql);
			
			odbc_exec($conn_db, $val);
		}
	} else {
		?>
			<script language="javascript">alert("Sorry Out Sole Id Not Active.");</script>
		<?php
	}
	
	if (!odbc_error()) {
		odbc_commit($conn_db);
		?>
			<script language="javascript">alert("Cost Update Successfully.");</script>
		<?php
	} else {
		odbc_rollback($conn_db);
	}
	odbc_close($conn_db);
	outsole_cost_completed_list();
}

/**
 * Created By Shah Mojjammal
 * Date : 24-07-2018
 * Out Sole Details Cost Report Search.
 */
function out_sole_detail_cost_report() {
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
				<div style="padding:1px;"><h4>OUT SOLE SEARCH FOR COST DETAILS</h4></div>
			</div>
			<div class="container-fluid">
				<div class="row-fluid">
					<form method="POST" action="cost_home.php" class="form-horizontal">
						<input type="hidden" name="sql" value="out_sole_detail_cost_report_result">
						<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
						<div class="span5">
							<div class="widget">
								<div class="widget-title"><h5>SEARCH AREA</h5></div>
								<div class="padded">				
									<table>
										<tr>
											<td>SEASON CODE : </td>
											<td>
												<select name="season_code" id="season_code" class="input-big">
													<option value="SS">SS</option>
													<option value="AW">AW</option>
												</select>
											</td>
										</tr>
										<tr>
											<td>SEASON YEAR : </td>
											<td><select name="season_year" id="season_year" class="input-big">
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
											<td>OUT SOLE PART NO : </td>
											<td>
												<input type="text" name="outsole_part_no" id="outsole_part_no" class="input-big">	
											</td>
										</tr>
										<tr>
											<td></td>
											<td><button type="submit" class="btn btn-success">SUBMIT</button></td>
										</tr>
									</table>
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



/**
 * Created By Shah Mojjammal
 * Date : 24-07-2018
 * Out Sole Details Cost Report Search Result.
 */
function out_sole_detail_cost_report_result(){
	include("admin/connection.php");
	$user_area = $_SESSION['SESS_AREA'];
	$season_code = "";
	$season_year = "";
	$out_sole_part = "";
	$condition = "";
	
	if (isset($_POST['season_code']) && !empty($_POST['season_code'])) {
		$season_code = $_POST['season_code'];
		if (isset($_POST['season_year']) && !empty($_POST['season_year'])) {
			$season_year = $_POST['season_year'];
			$season = $season_code.$season_year;
			$condition = " AND SMA.PART_NO LIKE '27-%' AND SMA.ORDER_NO LIKE ('%".$season."')";
		}
	}
	
	if (isset($_POST['outsole_part_no']) && !empty($_POST['outsole_part_no'])) {
		$out_sole_part = $_POST['outsole_part_no'];
		$condition = " AND SMA.PART_NO LIKE '27-%' AND SMA.PART_NO LIKE ('".$out_sole_part."%')";
	}
	
/*
$sql="SELECT DISTINCT SMA.PART_NO, ifsapp.Inventory_Part_API.Get_Description(CONTRACT, SMA.PART_NO) PART_DESC, SMA.PRINT_UNIT, SMA.CONSUMPTION_ITEM,
	(select COST_TEMPLATE_ID from ifsapp.PART_COST
    where contract='UNIT1' AND part_no=SMA.PART_NO AND COST_SET=2) COST_TEMPLATE_ID,
    (SELECT  ROUND(COST,2)  FROM 
    ifsapp.INVENTORY_TRANSACTION_HIST2
    WHERE PART_NO = SMA.PART_NO AND CONTRACT='UNIT1' AND TRANSACTION_CODE='ARRIVAL' AND DATE_CREATED = (SELECT MAX(DATE_CREATED) FROM 
    ifsapp.INVENTORY_TRANSACTION_HIST2
    WHERE PART_NO = SMA.PART_NO AND CONTRACT='UNIT1' AND TRANSACTION_CODE='ARRIVAL') AND ROWNUM=1) COST_PRICE,
    (SELECT ifsapp.INVENTORY_PART_API.Get_Description(Contract,COMPONENT_PART) PART_DESC  FROM IFSAPP.PROD_STRUCTURE
    WHERE PART_NO=SMA.PART_NO AND COMPONENT_PART LIKE '48-%' AND ROWNUM=1) WELT_DESC
    FROM IFSAPP.SHOP_MATERIAL_ALLOC SMA
    WHERE SMA.CONTRACT='UNIT1'  $condition
    ORDER BY SMA.PART_NO";
    */

	$sql="SELECT DISTINCT SMA.PART_NO, ifsapp.Inventory_Part_API.Get_Description(CONTRACT, SMA.PART_NO) PART_DESC, SMA.PRINT_UNIT, SMA.CONSUMPTION_ITEM,
	(select COST_TEMPLATE_ID from ifsapp.PART_COST
    where contract='UNIT1' AND part_no=SMA.PART_NO AND COST_SET=2) COST_TEMPLATE_ID,
   
   ( select NVL(ESTIMATED_MATERIAL_COST,0)  ESTIMATED_MATERIAL_COST from 
	ifsapp.INVENTORY_PART_CONFIG where contract='UNIT1' AND part_no=SMA.PART_NO) COST_PRICE,

    (SELECT ifsapp.INVENTORY_PART_API.Get_Description(Contract,COMPONENT_PART) PART_DESC  FROM IFSAPP.PROD_STRUCTURE
    WHERE PART_NO=SMA.PART_NO AND COMPONENT_PART LIKE '48-%' AND ROWNUM=1) WELT_DESC,
    (select TOTAL_ACCUM_COST  from ifsapp.PART_COST where contract='UNIT1' AND  cost_set=2 and part_no=SMA.PART_NO) TOTAL_ACCUM_COST
    FROM IFSAPP.SHOP_MATERIAL_ALLOC SMA
    WHERE SMA.CONTRACT='UNIT1'  $condition
    ORDER BY SMA.PART_NO";
	
	//$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'SEASON WISE OUT SOLE LIST';
    //$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;
	
	$rs = odbc_exec($conn_ifs,$sql);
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

							<th>TPR PART CODE</th>
							<th>TPR WEIGHT (KG/PAIR)</th>
							<th>TPR PRICE KG/(BDT)</th>
							<th>TPR COST (BDT)</th>
							
							<th>TPR PART CODE</th>
							<th>TPR WEIGHT (KG/PAIR)</th>
							<th>TPR PRICE KG/(BDT)</th>
							<th>TPR COST (BDT)</th>


							<th>TPR PART CODE</th>
							<th>TPR WEIGHT (KG/PAIR)</th>
							<th>TPR PRICE KG/(BDT)</th>
							<th>TPR COST (BDT)</th>


						
							<th>WELT TYPE</th>
							<th>WELT PART CODE</th>
							<th>WELT (MT/PAIR)</th>
							<th>WELT PRICE MT/(BDT)</th>
							<th>WELT COST (BDT)</th>
							<th>FOOTBED PART CODE</th>
							<th>FOOTBED WEIGHT (KG/PAIR)</th>
							<th>FOOTBED PRICE KG/(BDT)</th>
							<th>FOOTBED COST (BDT)</th>

							<th>HEEL PART CODE</th>
							<th>HEEL (PAIR)</th>
							<th>HEEL PRICE PAIR/(BDT)</th>
							<th>HEEL INSERT COST (BDT)</th>
							

							<th>HEEL PART CODE</th>
							<th>HEEL (PAIR)</th>
							<th>HEEL PRICE PAIR/(BDT)</th>
							<th>HEEL INSERT COST (BDT)</th>
							

							<th>OTHERS COST (BDT)</th>
							<th>REJECTION % (BDT)</th>
							<th>COMMON MATERIAL & FINISHING (BDT)</th>
							<th>DEVELOPMENT COST (BDT)</th>
							<th>TOTAL MATERIAL COST</th>
							<th>TOTAL COST (BDT)</th>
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
							$REJECTION_PER = ReturnFieldValue("tbl_cost_outsole_family_basic", "season = '".$season_code."' AND season_year = '".$season_year."'", "rejection_percent");
							$comm_mat_cost = ReturnFieldValue("tbl_cost_outsole_family_basic", "season = '".$season_code."' AND season_year = '".$season_year."'", "common_mat_cost");
							
							$fsql = "SELECT PART_NO,ifsapp.Inventory_Part_API.Get_Description(CONTRACT, PART_NO)  PART_DESC, COMPONENT_PART, QTY_PER_ASSEMBLY, PRINT_UNIT, CONSUMPTION_ITEM, (SELECT ESTIMATED_MATERIAL_COST FROM IFSAPP.INVENTORY_PART_CONFIG PS WHERE PS.CONTRACT='UNIT1' AND PART_NO=PS.COMPONENT_PART) ESTIMATED_MATERIAL_COST
							FROM IFSAPP.PROD_STRUCTURE PS
							WHERE PS.CONTRACT='UNIT1' AND CONSUMPTION_ITEM != 'Not Consumed' AND  PART_NO ='$sole'";
							
							$frs = odbc_exec($conn_ifs,$fsql);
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

							if($source=="M-221"){


							while(odbc_fetch_object($frs)){
								$weight = odbc_result($rs,"QTY_PER_ASSEMBLY");
								$tpr_price = odbc_result($rs,"ESTIMATED_MATERIAL_COST");
								
								
								
								$MATERIAL = odbc_result($frs,"COMPONENT_PART");
								$QTY_PER_ASSEMBLY = number_format((float)odbc_result($frs,"QTY_PER_ASSEMBLY"), 4, '.', '');
								$ESTIMATED_MATERIAL_COST = number_format((float)odbc_result($frs,"ESTIMATED_MATERIAL_COST"), 2, '.', '');
								$MATERIAL_COST = number_format((float)($QTY_PER_ASSEMBLY*$ESTIMATED_MATERIAL_COST), 2, '.', '');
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
									if($tpr_count<3){
									
									$TP.='<td>'.$MATERIAL.'</td><td>'.$QTY_PER_ASSEMBLY.'</td><td>'.$ESTIMATED_MATERIAL_COST.'</td><td>'.$MATERIAL_COST.'</td>';
									
									}
									$tpr_count++;
									
								}
								if($mat=="48"){
									$WELT='<td>'.$MATERIAL.'</td><td>'.$QTY_PER_ASSEMBLY.'</td><td>'.$ESTIMATED_MATERIAL_COST.'</td><td>'.$MATERIAL_COST.'</td>';
								}
								if($mat=="09"){
									$FOOTBED='<td>'.$MATERIAL.'</td><td>'.$QTY_PER_ASSEMBLY.'</td><td>'.$ESTIMATED_MATERIAL_COST.'</td><td>'.$MATERIAL_COST.'</td>';
								}
								if(($mat!="09") && ($mat!="27") && ($mat!="46") && ($mat!="47") && ($mat!="48") && ($mat!="67")){
									
									$OTHER_MATERIAL_COST=$OTHER_MATERIAL_COST+$MATERIAL_COST;
								}
								
								$devlopment_cost = ReturnFieldValue("tbl_cost_outsole_main_part", "season = '".$season_code."' AND season_year = '".$season_year."' AND outsole_part = '".$sole."'", "devlop_cost");
								$common_mat_cost = ReturnFieldValue("tbl_cost_outsole_main_part", "season = '".$season_code."' AND season_year = '".$season_year
									."' AND outsole_part = '".$sole."'", "common_mat_cost");

								$TOTAL = number_format((float)($TOTAL_MATERIAL_COST+$comm_mat_cost+$REJECTION_VALUE+$devlopment_cost), 2, '.', '');

						} // materail detail loop end
					}
						
						if($tpr_count==0){
							$TPR=$TP.'<td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>';
						}else if($tpr_count==1){
							$TPR=$TP.'<td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>';
						}else if($tpr_count==2){
							$TPR=$TP.'<td></td><td></td><td></td><td></td>';
						}else if($TP!=""){
							$TPR=$TP;
						}



						if($heel_count==0){
							$HILL=$heel.'<td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>';
						}else if($heel_count==1){
							$HILL=$heel.'<td></td><td></td><td></td><td></td>';
						}else if($heel!=""){
							$HILL=$heel;
						}
						
						echo '<tr>';
						//echo '<td><img src="images/'.$image.'" alt="Article" height="228" width="228"></td>';
						echo '<td>'.$last.'</td>';
						//echo '<td>'.$article.'</td>';
						echo '<td>'.$sole.'</td><td>'.$PART_DESC.'</td><td>'.$source.'</td>'.$TPR.'<td>'.$welt_type.'</td>'.$WELT.$FOOTBED.$HILL.'<td>'.$OTHER_MATERIAL_COST.'</td><td>'.$REJECTION_VALUE.'</td><td>'.$common_mat_cost.'</td><td>'.$devlopment_cost.'</td><td>'.$TOTAL_ACCUM_COST.'</td><td>'.$TOTAL.'</td><td>'.$imp_price.'</td><td>'.$remarks.'</td></tr>';
						}// outsole loop end
						echo '</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>';
}











































































































































































/**
 * Created By Shah Mojjammal
 * Date : 28-06-2018
 * Pre_Cost material pricelist edit and add Search.
 */
function part_code_price_list_update11() {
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
				<div style="padding:1px;"><h4>ADD OR EDIT MATERIAL PRICE LIST</h4></div>
			</div>
			<div class="container-fluid">
				<div class="row-fluid">
					<form method="POST" action="cost_home.php" class="form-horizontal">
						<input type="hidden" name="sql" value="part_code_price_list_update_search_result">
						<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
						<div class="span5">
							<div class="widget">
								<div class="widget-title"><h5>SEARCH AREA</h5></div>
								<div class="padded">				
									<table>
										<tr>
											<td>SEASON : </td>
											<td>
												<select name="season_code" id="season_code" class="input-big">
													<option value="SS">SS</option>
													<option value="AW">AW</option>
												</select>
											</td>
										</tr>
										<tr>
											<td>SEASON YEAR : </td>
											<td><select name="season_year" id="season_year" class="input-big">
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
											<td></td>
											<td><button type="submit" class="btn btn-success">SEARCH</button></td>
										</tr>
									</table>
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

/**
 * Created By Shah Mojjammal
 * Date : 28-06-2018
 * Pre_Cost material pricelist edit and add Search result.
 */
function part_code_price_list_update_search_result11(){
	//require_once('admin/auth.php');
	include("admin/connection.php");
	$user_area = $_SESSION['SESS_AREA'];
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	
	$condition = "";
	$season_code = "";
	$season_year = "";
	
	if (isset($_POST['season_code']) && !empty($_POST['season_code'])) {
		$season_code = $_POST['season_code'];
		$condition.= " AND season_code = '$season_code'";
	}
	
	if (isset($_POST['season_year']) && !empty($_POST['season_year'])) {
		$season_year = $_POST['season_year'];
		$condition.= " AND season_year = '$season_year'";
	}
	
	$usd_to_bdt_rate = ReturnFieldValue("tbl_cost_currency_rate", "season='$season_code' AND season_year='$season_year'", "usd_value");
	//$prod_family_code=ReturnFieldValueIFS("ifsapp.INVENTORY_PART ip, ifsapp.INVENTORY_PRODUCT_FAMILY IPF","ip.PART_PRODUCT_FAMILY = IPF.PART_PRODUCT_FAMILY AND  contract='UNIT1' AND part_no='$apex_sales_part'","IP.PART_PRODUCT_FAMILY");
	
	$re_sql="SELECT [id],[season_code],[season_year],[material_code],[material_desc],[material_uom],[spec_group],[mat_unit_price],[mat_unit_bdt_price]
	FROM [tbl_cost_material_price]
	WHERE [season_year] != '' $condition
	ORDER BY [season_code],[season_year],[material_code] ASC";

	$rrs = odbc_exec($conn_db,$re_sql);
	?>
<form action="cost_home.php" method="POST" id="cost-form" enctype="multipart/form-data">
	<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
	<input type="hidden" name="sql" id="sql" value="part_code_price_list_update_save">
	<input type="hidden" name="usd_to_bdt_rate" class="usd_to_bdt_rate" id="usd_to_bdt_rate" value="<?php echo $usd_to_bdt_rate; ?>">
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
				<h4>MATERIAL PRICE LIST ADD OR UPDATE</h4>
				<div id="shipment_plan_entry_form">
					<div class="row-fluid">
						<div class="col-md-12">
							<div class="widget">
								<div class="widget-title"><h4>UPDATE EXCELL MATERIAL PRICE LIST</h4>   <button type="button" class="btn btn-success btn-lg mat_addnewbtn" id="mat_addnewbtn" name="mat_addnewbtn" >ADD NEW</button></div>
								<div class="padded" style="margin:10px;">
								<table class="table table-bordered table-condensed table-datatable" id="datatable-2" >
									<thead><tr>
										<th>MATERIAL CODE</th>
										<th>MATERIAL DESCRIPTION</th>
										<th>GROUP</th>
										<th>UOM</th>
										<th>UNIT PRICE USD</th>
										<th>BDT PRICE</th>
										<th>SEASON</th>
										<th>YEAR</th>
										<?php if ($_SESSION['SESS_AREA'] == 'Costing'){ ?>
										<th>ACTION</th>
										<?php }?>
									</tr></thead>
									<tbody>
										<?php
										while(odbc_fetch_row($rrs)){
										echo '<tr>
											<td class="material_code">'.odbc_result($rrs,"material_code").'</td>
											<td class="comp_part_desc">'.odbc_result($rrs,"comp_part_desc").'</td>
											<td class="spec_group">'.odbc_result($rrs,"spec_group").'</td>
											<td class="material_uom">'.odbc_result($rrs,"material_uom").'</td>
											<td class="mat_unit_price">'.number_format((float)odbc_result($rrs,"mat_unit_price"), 2, '.', '').'</td>
											<td class="mat_unit_bdt_price">'.number_format((float)odbc_result($rrs,"mat_unit_bdt_price"), 2, '.', '').'</td>';
										echo '<td class="season_code">'.odbc_result($rrs,"season_code").'</td>';
										echo '<td class="season_year">'.odbc_result($rrs,"season_year").'</td>';
											if ($_SESSION['SESS_AREA'] == 'Costing'){
												echo '<td>
												<button type="button" class="btn btn-success btn-lg mat_editbtn" id="'.odbc_result($rrs,"id").'" >EDIT</button>
												</td>';
											}
										echo ' </tr>';
										}
									echo '</tbody>';
									?>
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
<script>
$("document").ready(function(){	
	$("body").on("click", ".mat_addnewbtn",function(){
		var btnid=$(this).attr("id");
		$("#material_price_edit").val(btnid);
		//alert(btnid);//mat_addnewbtn
		$("#modalForm_mat_price").modal("show");
		var season_code=$(this).closest("tr").find(".season_code").html();
		var season_year=$(this).closest("tr").find(".season_year").html();
		var material_code=$(this).closest("tr").find(".material_code").html();
		var comp_part_desc=$(this).closest("tr").find(".comp_part_desc").html();
		var material_uom=$(this).closest("tr").find(".material_uom").html();
		var spec_group=$(this).closest("tr").find(".spec_group").html();
		var mat_unit_usd_price=$(this).closest("tr").find(".mat_unit_price").html();
		var mat_unit_bdt_price=$(this).closest("tr").find(".mat_unit_bdt_price").html();
		var usd_to_bdt_rate=$('#usd_to_bdt_rate').val();
		$("#season_code").val(season_code);
		$('#season_code').css('pointer-events','');
		$("#season_year").val(season_year);
		$('#season_year').css('pointer-events','');
		$("#material_code").val(material_code);
		$("#comp_part_desc").val(comp_part_desc);
		$("#material_group").val(spec_group);
		$("#material_uom").val(material_uom);
		$("#usd_price").val(mat_unit_usd_price);
		$("#bdt_price").val(mat_unit_bdt_price);
		$("#usd_tobdt_rate").val(usd_to_bdt_rate);
	});
	
	$("body").on("click", ".mat_editbtn",function(){
		var btnid=$(this).attr("id");
		$("#material_price_edit").val(btnid);
		$("#modalForm_mat_price").modal("show");
		var season_code=$(this).closest("tr").find(".season_code").html();
		var season_year=$(this).closest("tr").find(".season_year").html();
		var material_code=$(this).closest("tr").find(".material_code").html();
		var comp_part_desc=$(this).closest("tr").find(".comp_part_desc").html();
		var material_uom=$(this).closest("tr").find(".material_uom").html();
		var spec_group=$(this).closest("tr").find(".spec_group").html();
		var mat_unit_usd_price=$(this).closest("tr").find(".mat_unit_price").html();
		var mat_unit_bdt_price=$(this).closest("tr").find(".mat_unit_bdt_price").html();
		var usd_to_bdt_rate=$('#usd_to_bdt_rate').val();
		$("#season_code").val(season_code);
		$('#season_code').attr("style", "pointer-events: none;");
		$("#season_year").val(season_year);
		$('#season_year').attr("style", "pointer-events: none;");
		$("#material_code").val(material_code);
		$("#comp_part_desc").val(comp_part_desc);
		$("#material_group").val(spec_group);
		$("#material_uom").val(material_uom);
		$("#usd_price").val(mat_unit_usd_price);
		$("#bdt_price").val(mat_unit_bdt_price);
		$("#usd_tobdt_rate").val(usd_to_bdt_rate);
	});
	
	$("#material_price_form_submit").on("click",function(){
		var form_data=$("#material_price_edit_details").serialize();
		//alert(form_data);
		$.ajax({
			type:"POST",
			url:"costing/costing_spec.php",
			data:form_data,
			beforeSend: function () {
				$(".submitBtn").attr("disabled","disabled");
				$(".modal-body").css("opacity", ".5");
			},
			success:function(result){
				//alert(result);
				if(result != ""){
					$("#usd_price").val("");
					$("#bdt_price").val("");
					$(".statusMsg").html("<span style='color:green;'>Thanks! Price Updated.</p>");
					location.reload(true); 
				}else{
					$(".statusMsg").html("<span style='color:red;'>Some problem occurred, please try again.</span>");
				}
				$(".submitBtn").removeAttr("disabled");
				$(".modal-body").css("opacity", "");
			}
		})
	});
});

</script>
<!-- Modal -->
<div class="modal fade" id="modalForm_mat_price" role="dialog" style="overflow: hide; background-color: none !important; border: none; height: 535px;">
    <div class="modal-dialog" style="width:530px;">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                    <span class="sr-only">Close</span>
                </button>
                <h4 class="modal-title" id="myModalLabel">MATERIAL PRICE ADD/EDIT</h4>
            </div>
            
            <!-- Modal Body -->
            <div class="modal-body">
                <p class="statusMsg"></p>
                <form role="form" id="material_price_edit_details">
				<input type="hidden" name="material_price_edit_id" id="material_price_edit">
				<input type="hidden" name="token" value="material_price_edit_token">
				<input type="hidden" name="usd_tobdt_rate" id="usd_tobdt_rate">
				<input type="hidden" name="user_id" value="<?php echo $_SESSION["SESS_MEMBER_ID"]; ?>">
					<table>
						<tr>
							<td>SEASON CODE : </td>
							<td>
							<select name="season_code" id="season_code" class="input-medium">
								<option value="SS">SS</option>
								<option value="AW">AW</option>
							</select>
							</td>
						</tr>
						<tr>
							<td>SEASON YEAR : </td>
							<td><select name="season_year" id="season_year" class="input-medium">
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
							<td>MATERIAL CODE : </td>
							<td><input type="text" class="form-control input-medium" name="material_code" id="material_code" /></td>
						</tr>
						<tr>
							<td>MATERIAL DESC : </td>
							<td><input type="text" class="form-control input-medium" name="comp_part_desc" id="comp_part_desc" /></td>
						</tr>
						<tr>
							<td>GROUP : </td>
							<td><select name="material_group" id="material_group" class="input-medium">
								<option value=""></option>
								<option value="GROUP 1">GROUP 1</option>
								<option value="GROUP 2">GROUP 2</option>
								<option value="GROUP 3">GROUP 3</option>
							</select></td>
						</tr>
						<tr>
							<td>UOM : </td>
							<td><input type="text" class="form-control input-medium" name="material_uom" id="material_uom" /></td>
						</tr>
						<tr>
							<td>UNIT PRICE USD : </td>
							<td><input type="text" class="form-control input-medium" name="usd_price" id="usd_price"/></td>
						</tr>
						<!-- <tr>
							<td>BDT PRICE : </td>
							<td> --><input type="hidden" class="form-control input-medium" name="bdt_price" id="bdt_price" /><!-- </td>
						</tr> -->
					</table>
                </form>
            </div>
            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary submitBtn" id="material_price_form_submit" >SUBMIT</button>
            </div>
        </div>
    </div>
</div>
<?php	
}


function u2_spec_print11($spec) {
    $title = getcwd() . '\\bom_img\\';
	$query = "SELECT tbl_cost_bom.ELEMENT_SECTION, tbl_cost_bom.ELEMENT, tbl_cost_bom.MATERIAL, tbl_cost_bom.MATERIALDESC, tbl_cost_bom.UOM, tbl_cost_bom.QUANTITY, tbl_cost_bom.RATE, tbl_cost_bom_master.bom_no, tbl_cost_bom_master.apex_sales_part, tbl_cost_bom_master.last, tbl_cost_bom_master.com_met_cost, tbl_cost_bom_master.est_rej_per, tbl_cost_bom_master.forwording_cost, tbl_cost_bom_master.shoe_image, tbl_cost_bom_master.dev_cost_total, tbl_cost_bom_master.job_work_total, tbl_cost_bom_master.tar_mrp_mar_per, tbl_cost_bom_master.royalty_per, tbl_cost_bom_master.ncd_per, tbl_cost_bom_master.season_code, tbl_cost_bom_master.season_year, tbl_cost_bom_master.update_date, tbl_cost_currency_rate.convertion_rate, tbl_sample_info.size, tbl_sample_info.sample_order_no, tbl_sample_info.sample_type
 FROM   {oj ((tbl_cost_bom_master tbl_cost_bom_master LEFT OUTER JOIN tbl_cost_bom tbl_cost_bom ON tbl_cost_bom_master.bom_no=tbl_cost_bom.BOM_NO) LEFT OUTER JOIN tbl_cost_currency_rate tbl_cost_currency_rate ON (tbl_cost_bom_master.season_year=tbl_cost_currency_rate.season_year) AND (tbl_cost_bom_master.season_code=tbl_cost_currency_rate.season)) LEFT OUTER JOIN tbl_sample_info tbl_sample_info ON ((((tbl_cost_bom_master.bom_no=tbl_sample_info.BOM_no) AND (tbl_cost_bom_master.apex_sales_part=tbl_sample_info.apex_sales_part)) AND (tbl_cost_bom_master.last=tbl_sample_info.last)) AND (tbl_cost_bom_master.season_code=tbl_sample_info.season)) AND (tbl_cost_bom_master.season_year=tbl_sample_info.season_year)}
 WHERE tbl_cost_bom_master.bom_no = '".$spec."'
 ORDER BY tbl_cost_bom.ELEMENT_SECTION";
    $filename = 'costsheet';
    $daterange = "SPEC SHEET";
	$output_name= "costsheet";
	$show="OK";
    crystalreport($filename, $query, $title, $daterange,$output_name,$show);
}

?>
<script>
jQuery(document).ready(function($) {
	$('.lightbox_trigger').click(function(e) {
		e.preventDefault();
		var image_href = $(this).attr("href");
		if ($('#lightbox').length > 0) {
			$('#content').html('<img width="700px" src="' + image_href + '" />');
			$('#lightbox').show();
		}		
		else {
			var lightbox = 
			'<div id="lightbox">' +
				'<div id="content">' +
					'<img width="700px" src="' + image_href +'" />' +
				'</div>' +	
			'</div>';
			$('body').append(lightbox);
		}
	});
	$('#lightbox').live('click', function() {
		$('#lightbox').hide();
	});
});
</script>
<script type="text/javascript">
	function DemoSelect2(){
		$('#currency').select();
		$('#pd_article_code').select();
	}
	function AllTables(){
		TestTable1();
		TestTable2();
		TestTable3();
	}
	function MakeSelect2(){
		$('.dataTables_filter').each(function(){
			$(this).find('label input[type=text]').attr('placeholder', 'Search');
		});
	}
	/* 
	$(document).ready(function() {
		$('#datatable-11').dataTable( {
			"aaSorting": [[ 0, "asc" ]],
			"sDom": "T<'box-content'<'col-sm-6'f><'col-sm-6 text-right'l><'clearfix'>>rt<'box-content'<'col-sm-6'i><'col-sm-6 text-right'p><'clearfix'>>",
			"sPaginationType": "bootstrap",
			"aLengthMenu": [
			[5,25, 50, 100, 200, -1],
			[5,25, 50, 100, 200, "All"]
			],
			"oLanguage": {
				"sSearch": "",
				"sLengthMenu": '_MENU_'
			},
			"oTableTools": {
				"sSwfPath": "plugins/datatables/copy_csv_xls_pdf.swf",
				"aButtons": [
					"copy",
					{
						"sExtends":    "collection",
						"sButtonText": 'Save <span class="caret" />',
						//"aButtons":    [ "csv", "xls", "pdf" ]
						"aButtons":    ["xls"]
					}
				]
			}
		});

		LoadDataTablesScripts(AllTables);
			
		LoadSelect2Script(DemoSelect2);

		// Load TimePicker plugin and callback all time and date pickers
		LoadTimePickerScript(AllTimePickers);
		// Create jQuery-UI tabs
		$("#tabs").tabs();
		// Sortable for elements
		$(".sort").sortable({
			items: "div.col-sm-2",
			appendTo: 'div.box-content'
		});
		// Droppable for example of trash
		$(".drop div.col-sm-2").draggable({containment: '.dropbox' });
		$('#trash').droppable({
			drop: function(event, ui) {
				$(ui.draggable).remove();
			}
		});
		var icons = {
			header: "ui-icon-circle-arrow-e",
			activeHeader: "ui-icon-circle-arrow-s"
		};
		// Make accordion feature of jQuery-UI
		$("#accordion").accordion({icons: icons });
		// Create UI spinner
		$("#ui-spinner").spinner();
		// Add Drag-n-Drop to boxes
	});
	*/
</script>