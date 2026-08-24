<?php
error_reporting (E_ALL & ~E_WARNING  & ~E_NOTICE & ~E_STRICT & ~E_DEPRECATED);

if(isset($_POST["token"]) && $_POST["token"]=="family_data_token"){
    include('../admin/connection.php');
	/* 
	echo "<pre>";
	print_r($_POST);
	echo "</pre>";
	die();
	 */
	$user_id = $_POST['user_id'];
	$entry_date = date('Y-m-d H:i:s');
	$pro_id = $_POST['family_id'];
	$family_code = $_POST['family_code'];
	$season_code = $_POST['season_code'];
	$season_year = $_POST['season_year'];
	$overhead = $_POST['overhead'];
    $com_mate = $_POST['com_mate'];
    $interling = $_POST['interling'];
    $forwording = $_POST['forwording'];
    $est_rejec = $_POST['est_rejec'];
    $mrp_margin = $_POST['mrp_margin'];
    $royalty = $_POST['royalty'];
    $ncd_per = $_POST['ncd_per'];
    $packing_cost = $_POST['packing_cost'];
	
	if($family_code == 'MH'){
		//$pro_id = " id IN (1,21)";
		$family_code = " prod_family_code IN ('MH','MNAKB') AND season_code='$season_code' AND season_year='$season_year'";
	}else if($family_code == 'MS'){
		//$pro_id = " id IN (2,22,23)";
		$family_code = " prod_family_code IN ('MS','MNCSL','MNNR') AND season_code='$season_code' AND season_year='$season_year'";
	}else if($family_code == 'MM'){
		//$pro_id = " id IN (3,24)";
		$family_code = " prod_family_code IN ('MM','MNMOC') AND season_code='$season_code' AND season_year='$season_year'";
	}else if($family_code == 'MD'){
		//$pro_id = " id IN (4,25)";
		$family_code = " prod_family_code IN ('MD','MSDL') AND season_code='$season_code' AND season_year='$season_year'";
	}else if($family_code == 'MB'){
		//$pro_id = " id IN (5)";
		$family_code = " prod_family_code IN ('MB') AND season_code='$season_code' AND season_year='$season_year'";
	}else if($family_code == 'WH'){
		//$pro_id = " id IN (6,26)";
		$family_code = " prod_family_code IN ('WH','WMAKB') AND season_code='$season_code' AND season_year='$season_year'";
	}else if($family_code == 'WS'){
		//$pro_id = " id IN (7,27)";
		$family_code = " prod_family_code IN ('WS','WMRS') AND season_code='$season_code' AND season_year='$season_year'";
	}else if($family_code == 'WM'){
		//$pro_id = " id IN (8,28)";
		$family_code = " prod_family_code IN ('WM','WMMOC') AND season_code='$season_code' AND season_year='$season_year'";
	}else if($family_code == 'WD'){
		//$pro_id = " id IN (9,29)";
		$family_code = " prod_family_code IN ('WD','WMSDL') AND season_code='$season_code' AND season_year='$season_year'";
	}else if($family_code == 'WB'){
		//$pro_id = " id IN (10,30)";
		$family_code = " prod_family_code IN ('WB','WMLGB') AND season_code='$season_code' AND season_year='$season_year'";
	}else if($family_code == 'BH'){
		//$pro_id = " id IN (11,31)";
		$family_code = " prod_family_code IN ('BH','BHAKB') AND season_code='$season_code' AND season_year='$season_year'";
	}else if($family_code == 'BS'){
		//$pro_id = " id IN (12,32)";
		$family_code = " prod_family_code IN ('BS','BYNR') AND season_code='$season_code' AND season_year='$season_year'";
	}else if($family_code == 'BM'){
		//$pro_id = " id IN (13)";
		$family_code = " prod_family_code IN ('BM') AND season_code='$season_code' AND season_year='$season_year'";
	}else if($family_code == 'BD'){
		//$pro_id = " id IN (14)";
		$family_code = " prod_family_code IN ('BD') AND season_code='$season_code' AND season_year='$season_year'";
	}else if($family_code == 'BB'){
		//$pro_id = " id IN (15)";
		$family_code = " prod_family_code IN ('BB') AND season_code='$season_code' AND season_year='$season_year'";
	}else if($family_code == 'GH'){
		//$pro_id = " id IN (16,33)";
		$family_code = " prod_family_code IN ('GH','GRAKB') AND season_code='$season_code' AND season_year='$season_year'";
	}else if($family_code == 'GS'){
		//$pro_id = " id IN (17)";
		$family_code = " prod_family_code IN ('GS') AND season_code='$season_code' AND season_year='$season_year'";
	}else if($family_code == 'GM'){
		//$pro_id = " id IN (18)";
		$family_code = " prod_family_code IN ('GM') AND season_code='$season_code' AND season_year='$season_year'";
	}else if($family_code == 'GD'){
		//$pro_id = " id IN (19)";
		$family_code = " prod_family_code IN ('GD') AND season_code='$season_code' AND season_year='$season_year'";
	}else if($family_code == 'GB'){
		//$pro_id = " id IN (20,34)";
		$family_code = " prod_family_code IN ('GB','GRLGB') AND season_code='$season_code' AND season_year='$season_year'";
	}
	
	
	$sql_HIS = "INSERT INTO tbl_cost_prod_family_basic_history SELECT * FROM tbl_cost_prod_family_basic WHERE $family_code";
	odbc_exec($conn_db, $sql_HIS);
	    
    $sql_pf = "UPDATE tbl_cost_prod_family_basic SET season_code='$season_code', season_year='$season_year', over_head_cost='$overhead', comm_mate_cost='$com_mate',inter_mate_cost = '$interling', forwording_cost='$forwording', estim_reject_perc='$est_rejec', ter_mrp_mergin_perc='$mrp_margin', royalty_percent='$royalty', ncd_percent='$ncd_per', packing_cost='$packing_cost', user_id='$user_id', create_date = '$entry_date' WHERE $family_code";
	
	odbc_exec($conn_db, $sql_pf);
	echo "SUCCESS";
	exit;
}

if(isset($_POST["token"]) && $_POST["token"]=="currency_data_token"){
    include('../admin/connection.php');
	
	$user_id = $_POST['user_id'];
	$entry_date = date('Y-m-d H:i:s');
	
	$season_code   = $_POST['season_code'];
	$season_year   = $_POST['season_year'];
	$usd_value   = $_POST['usd_value'];
    $euro_value  = $_POST['euro_value'];
    $currency_id  = $_POST['currency_id'];
    $convertion_rate= $euro_value/$usd_value;
	
	$sql_curr = "UPDATE tbl_cost_currency_rate SET season='$season_code', season_year='$season_year', usd_value='$usd_value', euro_value='$euro_value',convertion_rate = '$convertion_rate' WHERE [id] = $currency_id";
	
	odbc_exec($conn_db, $sql_curr);
	echo "SUCCESS";
	exit;
}
//edit add material price
if(isset($_POST["token"]) && $_POST["token"]=="material_price_edit_token"){
    include('../admin/connection.php');
	
	$user_id = $_POST['user_id'];
	$entry_date = date('Y-m-d H:i:s');
	$season_code   = $_POST['season_code'];
	$season_year   = $_POST['season_year'];
	$mat_code   = strtoupper($_POST['material_code']);
	$mat_desc   = strtoupper($_POST['material_desc']);
	$mat_group   = $_POST['material_group'];
	$mat_uom   = $_POST['material_uom'];
	$usd_price   = $_POST['usd_price'];
    $usd_tobdt_rate  = $_POST['usd_tobdt_rate'];
    $bdt_price  = $usd_tobdt_rate*$usd_price;
    $mat_price_id  = $_POST['material_price_edit_id'];
	
	if ($mat_price_id  == "mat_addnewbtn"){
		$sql_curr = "INSERT INTO tbl_cost_material_price ([season_code],[season_year],[material_code],[material_desc],[material_uom],[spec_group],[mat_unit_price],[mat_unit_bdt_price],[create_date],[user_id]) VALUES ('$season_code','$season_year','$mat_code','$mat_desc','$mat_uom','$mat_group','$usd_price','$bdt_price','$entry_date','$user_id')";
	} else {
		$sql_curr = "UPDATE tbl_cost_material_price SET material_code='$mat_code',material_desc='$mat_desc',material_uom='$mat_uom',spec_group='$mat_group',mat_unit_price='$usd_price', mat_unit_bdt_price='$bdt_price' WHERE [id] = $mat_price_id";
	}
	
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
// SPEC Search For Costing.
/**
 * Created By Shah Mojjammal
 * Date : 21-05-2018
 */
 // Currency Calculation
function currency_calculation() {
	include('admin/connection.php');
	$user_id = $_SESSION['SESS_MEMBER_ID'];
	
	$re_sql="SELECT [id]
      ,[season]
      ,[season_year]
      ,[usd_value]
      ,[euro_value]
      ,[convertion_rate]
      ,[create_date]
      ,[user_id]
      ,[status]
  FROM [tbl_cost_currency_rate]
  WHERE [status] = 1
  ORDER BY [season_year] ASC";
	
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
				<div style="padding:1px;"><h4>CURRENCY CONVERTER</h4></div>
			</div>
			<div class="container-fluid">
				<div class="row-fluid">
					<form method="POST" action="cost_home.php" class="form-horizontal">
						<input type="hidden" name="sql" value="currency_converter_save">
						<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
						<div class="span4">
							<div class="widget">
								<div class="widget-title"><h5>ENTER CURRENCY CONVERTER USD TO EURO</h5></div>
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
											<td>USD UNIT VALUE : </td>
											<td>
												<input type="text"  name="usd_curr_val" id="usd_curr_val" class="input-big" />
											</td>
										</tr>
										<tr>
											<td>EURO UNIT VALUE : </td>
											<td>
												<input type="text"  name="euro_curr_val" id="euro_curr_val" class="input-big" />
											</td>
										</tr>
										<tr>
											<td>CONVERT FACTOR : </td>
											<td>
												<input id="spanResult" type="text"  name="euro_val" id="euro_val" class="input-big" value=""/>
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
							<div class="widget-title"><h5>CURRENCY CONVERT FACTOR</h5></div>
							<div class="padded">
								<table class="table table-bordered table-condensed table-datatable" id="datatable-2" >
									<thead>
										<th>SEASON</th>
										<th>SEASON YEAR</th>
										<th>USD UNIT VALUE</th>
										<th>EURO UNIT VALUE</th>
										<th>CONVERT FACTOR</th>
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
											<td class="usd_value">'.number_format((float)odbc_result($rs,"usd_value"), 2, '.', '').'</td>
											<td class="euro_value">'.number_format((float)odbc_result($rs,"euro_value"), 2, '.', '').'</td>
											<td class="convertion_rate">'.number_format((float)odbc_result($rs,"convertion_rate"), 2, '.', '').'</td>';
											if ($_SESSION['SESS_AREA'] == 'Costing'){
												echo '<td>
												<button type="button" class="btn btn-success btn-lg curr_editbtn" id="'.odbc_result($rs,"id").'" >EDIT</button>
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
		var usd_value=0;
		var euro_value=0;

	$("body").on("change", "#usd_curr_val", function() {
		var usd_val= $(this).val();
		 usd_value= parseFloat(usd_val);
		testVariable();
	});
	$("body").on("change", "#euro_curr_val", function() {
		var euro_val= $(this).val();
		 euro_value= parseFloat(euro_val);
		testVariable();
	});
	
	function testVariable() {
		var result=0;
		if(usd_value!=0 && euro_value!=0){
			result = euro_value/usd_value;
			$('#spanResult').val(result.toFixed(2));
		}
		//document.getElementById('spanResult').textContent = result.toFixed(2);
	}
	
	$("body").on("click", ".curr_editbtn",function(){
		var btnid=$(this).attr("id");
		$("#currency_id").val(btnid);
		$("#modalFormCurr").modal("show");
		var season_code=$(this).closest("tr").find(".season_code").html();
		var season_year=$(this).closest("tr").find(".season_year").html();
		var usd_value=$(this).closest("tr").find(".usd_value").html();
		var euro_value=$(this).closest("tr").find(".euro_value").html();
		var convertion_rate=$(this).closest("tr").find(".convertion_rate").html();
		$("#season_code").val(season_code);
		$("#season_year").val(season_year);
		$("#usd_value").val(usd_value);
		$("#euro_value").val(euro_value);
		$("#convertion_rate").val(convertion_rate);
	});
	
	$("#currency_form_submit").on("click",function(){
		var form_data=$("#currency_details").serialize();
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
<div class="modal fade" id="modalFormCurr" role="dialog" style="overflow: hide; background-color: none !important; border: none; height: 390px;">
    <div class="modal-dialog" style="width:530px;">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                    <span class="sr-only">Close</span>
                </button>
                <h4 class="modal-title" id="myModalLabel">CURRENCY EDIT FORM</h4>
            </div>
            
            <!-- Modal Body -->
            <div class="modal-body">
                <p class="statusMsg"></p>
                <form role="form" id="currency_details">
				<input type="hidden" name="currency_id" id="currency_id">
				<input type="hidden" name="token" value="currency_data_token">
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
							<td>USD UNIT VALUE : </td>
							<td><input type="text" class="form-control input-medium" name="usd_value" id="usd_value"/></td>
						</tr>
						<tr>
							<td>EURO UNIT VALUE : </td>
							<td><input type="text" class="form-control input-medium" name="euro_value" id="euro_value"/></td>
						</tr>
						<tr>
							<td>CONVERT FACTOR : </td>
							<td><input type="text" class="form-control input-medium" name="convertion_rate" id="convertion_rate"/></td>
						</tr>
					</table>
                </form>
            </div>
            
            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">CLOSE</button>
                <button type="button" class="btn btn-primary submitBtn" id="currency_form_submit" >SUBMIT</button>
            </div>
        </div>
    </div>
</div>
	<?php
}

/**
 * Created By Shah Mojjammal
 * Date : 21-05-2018
 * Currency Calculation Save
 */
function currency_converter_save() {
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
	$usd_curr_val = $_POST['usd_curr_val'];
	$euro_curr_val = $_POST['euro_curr_val'];
	$convertion_rate = $euro_curr_val/$usd_curr_val;
	$status = 1;
	$entry_date = date('Y-m-d H:i:s');
	odbc_autocommit ( $conn_db, false );
	
	$chk_season_code = ReturnFieldValue("tbl_cost_currency_rate", "season='$season_code' AND season_year='$season_year'", "id");
	
	if ($chk_season_code != ''){
		?>
			<script language="javascript">	alert("Currency Rate Already Exist");</script>
		<?php
	} else {
		$query = "INSERT INTO [tbl_cost_currency_rate]
		([season]
		,[season_year]
		,[usd_value]
		,[euro_value]
		,[convertion_rate]
		,[create_date]
		,[user_id]
		,[status])
		VALUES ('$season_code','$season_year','$usd_curr_val','$euro_curr_val','$convertion_rate','$entry_date','$user_id','$status')";
		odbc_exec($conn_db, $query);

		if (!odbc_error()) {
			odbc_commit($conn_db);
			?>
			<script language="javascript">	alert("Currency Rate Save Successfully");</script>
			<?php
		} else {
			odbc_rollback($conn_db);
		}
		odbc_close($conn_db);
	}
}

/**
 * Created By Shah Mojjammal
 * Date : 27-05-2018
 * Product Family St Cost Update List.
 */
 
 function product_family_st_costlist() {
	include "admin/connection.php";
	$user_id = $_SESSION['SESS_MEMBER_ID'];
	
	$pro_qry = "SELECT [id]
      ,[prod_family_code]
      ,[prod_family_desc]
  FROM [tbl_cost_prod_family_basic]";
  $pro_rs = odbc_exec($conn_db,$pro_qry);
	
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
				<div style="padding:1px;"><h4>PRODUCT FAMILY DETAIL SEARCH</h4></div>
			</div>
			<div class="container-fluid">
				<div class="row-fluid">
					<form method="POST" action="cost_home.php" class="form-horizontal">
						<input type="hidden" name="sql" value="product_family_st_costlist_result">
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

function product_family_st_costlist_result(){
	require_once('admin/auth.php');
	include("admin/connection.php");
	$user_id = $_SESSION['SESS_MEMBER_ID'];
	$user_area = $_SESSION['SESS_AREA'];
	$entry_date = date('Y-m-d H:i:s');
	$season_code = "";
	$season_year = "";
	$condition = "";
	
	if (isset($_POST['season_code']) && !empty($_POST['season_code'])) {
		$season_code = $_POST['season_code'];
		$condition.= " AND b.season_code = '$season_code'";
	}
	
	if (isset($_POST['season_year']) && !empty($_POST['season_year'])) {
		$season_year = $_POST['season_year'];
		$condition.= " AND b.season_year = '$season_year'";
	}
	
	if(($season_code!="") && ($season_year!="")){
	$chk_season_code = ReturnFieldValue("tbl_cost_prod_family_basic", "season_code='$season_code' AND season_year='$season_year'", "distinct(season_year)");
		if($chk_season_code == ""){
			$sql1="SELECT [id],[prod_family_code],[prod_family_desc]
			FROM [tbl_cost_prod_family_list] ORDER BY [id] ASC";
			$rs1 = odbc_exec($conn_db,$sql1);
			
			while(odbc_fetch_row($rs1)){
				
				$family_code = odbc_result($rs1,"prod_family_code");
				$family_desc = odbc_result($rs1,"prod_family_desc");
				
				$sql2 = "INSERT INTO tbl_cost_prod_family_basic ([prod_family_code],[prod_family_desc],[season_code],[season_year],[create_date],[user_id]) VALUES ('$family_code','$family_desc','$season_code','$season_year','$entry_date','$user_id')";
				odbc_exec($conn_db, $sql2);
			}
			
			if(!odbc_error()){
				odbc_commit($conn_db);
			}else{
				odbc_rollback($conn_db);
			}
		}
	}
		
	$sql="SELECT b.[id]
      ,a.[prod_family_code]
      ,a.[prod_family_desc]
      , b.[season_code]
      , b.[season_year]
      , b.[prod_family_code]
      , b.[prod_family_desc]
      , b.[over_head_cost]
      , b.[comm_mate_cost]
      , b.[inter_mate_cost]
      , b.[forwording_cost]
      , b.[estim_reject_perc]
      , b.[ter_mrp_mergin_perc]
      , b.[royalty_percent]
      , b.[ncd_percent]
      , b.[packing_cost]
  FROM [tbl_cost_prod_family_list] a
  LEFT OUTER JOIN [tbl_cost_prod_family_basic] b ON a.[prod_family_code] = b.[prod_family_code]
  WHERE a.[id] <= 20 $condition
  ORDER BY a.id ASC";
	
	$rs = odbc_exec($conn_db,$sql);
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
			<div class="containt-fluid">
				<div class="widget">
					<div class="widget-title"><h4>PRODUCT FAMILY DETAIL</h4></div>
					<div class="padded">
						<table class="table table-bordered table-condensed table-datatable" id="datatable-2" >
							<thead>
								<th>FAMILY CODE</th>
								<th>PRODUCT FAMILY</th>
								<th>OVER HEAD COST ($)</th>
								<th>COMMON MATERIAL COST ($)</th>
								<th>INTERLINING MATERIAL COST ($)</th>
								<th>FORWORDING COST ($)</th>
								<th>ESTIMATED REJECTION %</th>
								<th>TARGET MRP: MARGIN %</th>
								<th>ROYALTY %</th>
								<th>NCD %</th>
								<th>PACKING COST</th>
								<th>SEASON</th>
								<th>YEAR</th>
								<?php if ($_SESSION['SESS_AREA'] == 'Costing'){ ?>
								<th>ACTION</th>
								<?php }?>
							</thead>
							<tbody>
								<?php
								while(odbc_fetch_row($rs)){
								echo '<tr>
									<td class="prod_family_code">'.odbc_result($rs,"prod_family_code").'</td>
									<td class="prod_family_desc">'.odbc_result($rs,"prod_family_desc").'</td>
									<td class="over_head_cost">'.number_format((float)odbc_result($rs,"over_head_cost"), 2, '.', '').'</td>
									<td class="comm_mate_cost">'.number_format((float)odbc_result($rs,"comm_mate_cost"), 2, '.', '').'</td>
									<td class="inter_mate_cost">'.number_format((float)odbc_result($rs,"inter_mate_cost"), 2, '.', '').'</td>
									<td class="forwording_cost">'.number_format((float)odbc_result($rs,"forwording_cost"), 2, '.', '').'</td>
									<td class="estim_reject_perc">'.number_format((float)odbc_result($rs,"estim_reject_perc"), 2, '.', '').'</td>
									<td class="ter_mrp_mergin_perc">'.number_format((float)odbc_result($rs,"ter_mrp_mergin_perc"), 2, '.', '').'</td>
									<td class="royalty_percent">'.number_format((float)odbc_result($rs,"royalty_percent"), 2, '.', '').'</td>
									<td class="ncd_percent">'.number_format((float)odbc_result($rs,"ncd_percent"), 2, '.', '').'</td>
									<td class="packing_cost">'.number_format((float)odbc_result($rs,"packing_cost"), 2, '.', '').'</td>
									<td class="season_code">'.odbc_result($rs,"season_code").'</td>
									<td class="season_year">'.odbc_result($rs,"season_year").'</td>';
									if ($_SESSION['SESS_AREA'] == 'Costing'){
										/* echo '<td><form method="POST" action="cost_home.php?pf_id='.odbc_result($rs,"id").'" name="product_family_details">
											<input type="hidden" name="token" value="product_family_details">
											<input type="hidden" name="pf_id" value='.odbc_result($rs,"id").'>
											<button type="submit" name="submit" value="EDIT">EDIT</button>
										</form></td>'; */
										echo '<td>
										<button type="button" class="btn btn-success btn-lg editbtn" id="'.odbc_result($rs,"id").'" >EDIT</button>
										</td>';
										
									}
								echo ' </tr>';
								}
							echo '</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>';
?>
<script>

$("document").ready(function(){
	
	$("body").on("click", ".editbtn",function(){
		var btnid=$(this).attr("id");
		$("#family_id").val(btnid);
		$("#modalForm").modal("show");
		var prod_family_code=$(this).closest("tr").find(".prod_family_code").html();
		var prod_family_desc=$(this).closest("tr").find(".prod_family_desc").html();
		var over_head_cost=$(this).closest("tr").find(".over_head_cost").html();
		var comm_mate_cost=$(this).closest("tr").find(".comm_mate_cost").html();
		var inter_mate_cost=$(this).closest("tr").find(".inter_mate_cost").html();
		var forwording_cost=$(this).closest("tr").find(".forwording_cost").html();
		var estim_reject_perc=$(this).closest("tr").find(".estim_reject_perc").html();
		var ter_mrp_mergin_perc=$(this).closest("tr").find(".ter_mrp_mergin_perc").html();
		var royalty_percent=$(this).closest("tr").find(".royalty_percent").html();
		var ncd_percent=$(this).closest("tr").find(".ncd_percent").html();
		var packing_cost=$(this).closest("tr").find(".packing_cost").html();
		var season_code=$(this).closest("tr").find(".season_code").html();
		var season_year=$(this).closest("tr").find(".season_year").html();
		$("#family_code").val(prod_family_code);
		$("#overhead").val(over_head_cost);
		$("#com_mate").val(comm_mate_cost);
		$("#interling").val(inter_mate_cost);
		$("#forwording").val(forwording_cost);
		$("#est_rejec").val(estim_reject_perc);
		$("#mrp_margin").val(ter_mrp_mergin_perc);
		$("#royalty").val(royalty_percent);
		$("#ncd_per").val(ncd_percent);
		$("#packing_cost").val(packing_cost);
		$("#season_code").val(season_code);
		$("#season_year").val(season_year);
	});
	
	$("#product_family_form_submit").on("click",function(){
		var form_data=$("#product_family_details").serialize();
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
				$("#family_code").val("");
				$("#overhead").val("");
				$("#com_mate").val("");
				$("#interling").val("");
				$("#forwording").val("");
				$("#est_rejec").val("");
				$("#mrp_margin").val("");
				$("#royalty").val("");
				$("#ncd_per").val("");
				$("#packing_cost").val("");
				$("#season_code").val("");
				$("#season_year").val("");
				$(".statusMsg").html("<span style='color:green;'>Thanks Product Family Value Updated.</p>");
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
<div class="modal fade" id="modalForm" role="dialog" style="overflow: hide; background-color: none !important; border: none; height: 580px;">
    <div class="modal-dialog" style="width:530px;">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                    <span class="sr-only">Close</span>
                </button>
                <h4 class="modal-title" id="myModalLabel">PRODUCT FAMILY EDIT FORM</h4>
            </div>
            
            <!-- Modal Body -->
            <div class="modal-body">
                <p class="statusMsg"></p>
                <form role="form" id="product_family_details">
				<input type="hidden" name="family_id" id="family_id">
				<input type="hidden" name="token" value="family_data_token">
				<input type="hidden" name="family_code" id="family_code">
				<input type="hidden" name="user_id" value="<?php echo $_SESSION["SESS_MEMBER_ID"]; ?>">
					<table>
						<tr>
							<td>SEASON CODE : </td>
							<td><input type="text" class="form-control input-medium" name="season_code" id="season_code" readonly /></td>
						</tr>
						<tr>
							<td>SEASON YEAR : </td>
							<td><input type="text" class="form-control input-medium" name="season_year" id="season_year" readonly /></td>
						</tr>
						<tr>
							<td>OVER HEAD COST ($) : </td>
							<td><input type="text" class="form-control input-medium" name="overhead" id="overhead"/></td>
						</tr>
						<tr>
							<td>COMMON MATERIAL COST ($) : </td>
							<td><input type="text" class="form-control input-medium" name="com_mate" id="com_mate"/></td>
						</tr>
						<tr>
							<td>INTERLINING MATERIAL COST ($) : </td>
							<td><input type="text" class="form-control input-medium" name="interling" id="interling"/></td>
						</tr>
						<tr>
							<td>FORWORDING COST ($) : </td>
							<td><input type="text" class="form-control input-medium" name="forwording" id="forwording"/></td>
						</tr>
						<tr>
							<td>ESTIMATED REJECTION % : </td>
							<td><input type="text" class="form-control input-medium" name="est_rejec" id="est_rejec"/></td>
						</tr>
						<tr>
							<td>TARGET MRP: MARGIN % : </td>
							<td><input type="text" class="form-control input-medium" name="mrp_margin" id="mrp_margin"/></td>
						</tr>
						<tr>
							<td>ROYALTY % : </td>
							<td><input type="text" class="form-control input-medium" name="royalty" id="royalty"/></td>
						</tr>
						<tr>
							<td>NCD % : </td>
							<td><input type="text" class="form-control input-medium" name="ncd_per" id="ncd_per"/></td>
						</tr>
						<tr>
							<td>PACKING COST : </td>
							<td><input type="text" class="form-control input-medium" name="packing_cost" id="packing_cost"/></td>
						</tr>
					</table>
                </form>
            </div>
            
            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary submitBtn" id="product_family_form_submit" >SUBMIT</button>
            </div>
        </div>
    </div>
</div>
<?php
}


/**
 * Created By Shah Mojjammal
 * Date : 21-05-2018
 * Part Code Unite Price List Upload.
 */
function part_code_price_list_upload(){
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	
	
	$re_sql="SELECT [id]
      ,[season_code]
      ,[season_year]
      ,[material_code]
      ,[material_desc]
      ,[material_uom]
      ,[spec_group]
      ,[mat_unit_price]
      ,[mat_unit_bdt_price]
  FROM [tbl_cost_material_price]
  ORDER BY [season_code],[season_year],[material_code] ASC";

	$rrs = odbc_exec($conn_db,$re_sql);
	
	?>
<form action="cost_home.php" method="POST" id="cost-form" enctype="multipart/form-data">
	<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
	<input type="hidden" name="sql" id="sql" value="part_code_price_list_upload_save">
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
				<h4>MATERIAL PRICE LIST UPLOAD</h4>
				<div id="shipment_plan_entry_form">
					<div class="row-fluid">
					<div class="col-md-4">
					<div class="widget">
					<div class="widget-title"><h4>UPLOAD FILE</h4></div>
					<div clas="padded" style="margin:10px;">
					<table width="100%" >
					<tr>
						<th>SEASON : </th>
						<td>
							<select name="season_code" id="season_code" class="input-big">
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
						<th>SELECT FILE : </th><td><input type="file" name="file" id="file" class="round full-width-input" required></td>
					</tr>
					<tr>
						<th></th><td align="right"><input type="submit" value="UPLOAD" class="button"></td>
					</tr>
					</table>
					</div>
					</div>
					</div>
						<div class="col-md-8">
							<div class="widget">
								<div class="widget-title"><h4>UPLOAD EXCELL MATERIAL PRICE LIST FORMAT</h4></div>
								<div class="padded" style="margin:10px;">
									<table width="100%" >
										<tr>
											<td><img alt="Excell" src="images/upload_sample_cost.jpg" title="Excell"></td>
										</tr>
										<tr>
											<td><br /><STRONG style="color:red;">PLEASE INSERT MATERIAL PRICE IN USD.<br />PLEASE AVOID SPECIAL CHARACTERS [!#%&,.;@`~*^?'].</STRONG></td>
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

/**
 * Created By Shah Mojjammal
 * Date : 21-05-2018
 * Part Code Unite Price List Upload Save.
 */
function part_code_price_list_upload_save(){
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	$entry_date = date('Y-m-d H:i:s');
	$season_code = $_POST['season_code'];
	$season_year = $_POST['season_year'];
	
	if($season_code!=""){
		$chk_season_code = ReturnFieldValue("tbl_cost_material_price", "season_code='$season_code' AND season_year='$season_year'", "TOP 1 id");
		if($chk_season_code != ""){
			?>
				<script language="javascript">	alert("Material Price List Already Exist This Season Year.");</script>
			<?php
		}else{
			if (isset($_FILES['file'])) {
				if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
					$msg = "Form Already Submitted ";
					echo '<script>alert("Form Already submited")</script>';
					return false;
				endif;

				$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
				odbc_autocommit($conn_db, false);
				
				$name    = $_FILES['file']['name'];
				$tmp_loc = $_FILES['file']['tmp_name'];
				$extension = pathinfo($name, PATHINFO_EXTENSION);
				$new =  'mat_cost_price'.uniqid($user_id). '.' .$extension;
				$pathAndName = "upload_costing/" . $new;
				$moveResult = move_uploaded_file($tmp_loc, $pathAndName);
				if (($extension != 'xlsx') && ($extension != 'xls')) {
					echo "File is not supported.";
				} else {
					set_include_path(get_include_path() . PATH_SEPARATOR . 'Classes/');
					include 'PHPExcel/IOFactory.php';
					$inputFileName = $pathAndName;
					try {
						$objPHPExcel = PHPExcel_IOFactory::load($inputFileName);
					} catch(Exception $e) {
						die('Error loading file "'.pathinfo($inputFileName,PATHINFO_BASENAME).'": '.$e->getMessage());
					}
					$allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null,true,true,true);
					$arrayCount = count($allDataInSheet);
					for($i=2; $i<=$arrayCount; $i++){
						$value1 = trim($allDataInSheet[$i]["A"]); //material_code
						$value2 = trim($allDataInSheet[$i]["B"]); //material_desc
						$value3 = trim($allDataInSheet[$i]["C"]); //spec_group
						$value4 = trim($allDataInSheet[$i]["D"]); //material_uom
						$value5 = trim($allDataInSheet[$i]["E"]); //mat_unit_price
						$value6 = trim($allDataInSheet[$i]["F"]); //mat_unit_bdt_price
						$sql = "INSERT INTO tbl_cost_material_price ([season_code],[season_year],[material_code],[material_desc],[material_uom],[spec_group],[mat_unit_price],[mat_unit_bdt_price],[create_date],[user_id]) VALUES ('$season_code','$season_year','$value1','$value2','$value4','$value3','$value5','$value6','$entry_date','$user_id')";
						odbc_exec($conn_db, $sql);
					}
				}
			}
			
			if(!odbc_error()){
				odbc_commit($conn_db);
				echo '<script>alert("Upload and Save Successfully.")</script>';
			}else{
				odbc_rollback($conn_db);
				echo '<script>alert("Operation Fail.")</script>';
			}
		}
	}
	part_code_price_list_upload();
}


/**
 * Created By Shah Mojjammal
 * Date : 21-05-2018
 * Part Code Price List Remove Search.
 */
function part_code_price_list_remove(){
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];

	$re_sql="SELECT [id]
      ,[season_code]
      ,[season_year]
      ,[material_code]
      ,[material_desc]
      ,[material_uom]
      ,[spec_group]
      ,[mat_unit_price]
      ,[mat_unit_bdt_price]
  FROM [tbl_cost_material_price]
  ORDER BY [season_code],[season_year],[material_code] ASC";

	$rrs = odbc_exec($conn_db,$re_sql);
	
	?>
<form action="cost_home.php" method="POST" id="cost-form" enctype="multipart/form-data">
	<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
	<input type="hidden" name="sql" id="sql" value="part_code_price_list_remove_all">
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
				<h4>MATERIAL PRICE LIST REMOVE</h4>
				<div id="shipment_plan_entry_form">
					<div class="row-fluid">
					<div class="col-md-4">
					<div class="widget">
					<div class="widget-title"><h4>SELECT SEASON AND YEAR FOR REMOVE</h4></div>
					<div clas="padded" style="margin:10px;">
					<table width="100%" >
					<tr>
						<th>SEASON : </th>
						<td>
							<select name="season_code" id="season_code" class="input-big">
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
						<th></th><td align="right"><input type="submit" value="REMOVE" class="button"></td>
					</tr>
					</table>
					</div>
					</div>
					</div>
						<div class="col-md-8">
							<div class="widget">
								<div class="widget-title"><h4>ALL SEASON MATERIAL PRICE LIST</h4></div>
								<div class="padded" style="margin:10px;">

								<table class="table table-bordered table-condensed table-datatable" id="datatable-2" >
									<thead><tr>
										<th>SEASON</th>
										<th>MATERIAL CODE</th>
										<th>MATERIAL DESCRIPTION</th>
										<th>GROUP</th>
										<th>UOM</th>
										<th>UNIT PRICE USD</th>
										<th>BDT PRICE</th>
									</tr></thead>
									<tbody>
										<?php
										while(odbc_fetch_row($rrs)){
										echo '<tr>';
										echo '<td>'.odbc_result($rrs,"season_code").odbc_result($rrs,"season_year").'</td>';
										echo '<td class="material_code">'.odbc_result($rrs,"material_code").'</td>
											<td class="material_desc">'.odbc_result($rrs,"material_desc").'</td>
											<td class="spec_group">'.odbc_result($rrs,"spec_group").'</td>
											<td class="material_uom">'.odbc_result($rrs,"material_uom").'</td>
											<td class="mat_unit_price">'.number_format((float)odbc_result($rrs,"mat_unit_price"), 2, '.', '').'</td>
											<td class="mat_unit_bdt_price">'.number_format((float)odbc_result($rrs,"mat_unit_bdt_price"), 2, '.', '').'</td>';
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
<?php
}

/**
 * Created By Shah Mojjammal
 * Date : 21-05-2018
 * Part Code Price List Remove.
 */
function part_code_price_list_remove_all(){

	include "admin/connection.php";
	$user_id = $_SESSION["SESS_MEMBER_ID"];
	$entry_date = date('Y-m-d H:i:s');
	$season_code = $_POST['season_code'];
	$season_year = $_POST['season_year'];
	
	if($season_code!=""){
		$chk_season_code = ReturnFieldValue("tbl_cost_material_price", "season_code='$season_code' AND season_year='$season_year'", "TOP 1 id");
		if($chk_season_code != ""){
			$sql_his = "INSERT INTO tbl_cost_material_price_history SELECT * FROM tbl_cost_material_price WHERE [season_code] = '$season_code' AND [season_year] = '$season_year'";
			odbc_exec($conn_db, $sql_his);
			
			$del_price = "DELETE FROM [tbl_cost_material_price] WHERE [season_code] = '$season_code' AND [season_year] = '$season_year'";
			odbc_exec($conn_db,$del_price);
		}else{
			?>
				<script language="javascript">alert("Material Price List Not Exist This Season Year.");</script>
			<?php
		}
		
		
		if(!odbc_error()){
			odbc_commit($conn_db);
			echo '<script>alert("Remove Successfully.")</script>';
		}else{
			odbc_rollback($conn_db);
			echo '<script>alert("Operation Fail.")</script>';
		}
	}
	part_code_price_list_remove();
}


/**
 * Created By Shah Mojjammal
 * Date : 21-05-2018
 * Pre_Cost Calculation BOM Search.
 */
function pre_cost_calc_search() {
	include "admin/connection.php";
	$user_id = $_SESSION['SESS_MEMBER_ID'];
	
	$pro_qry = "SELECT [id]
      ,[prod_family_code]
      ,[prod_family_desc]
  FROM [tbl_cost_prod_family_list]
  WHERE [id] <= 20
  ORDER BY [id] ASC";
  $pro_rs = odbc_exec($conn_db,$pro_qry);
	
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
				<div style="padding:1px;"><h4>BOM SEARCH FOR PRE-COSTING</h4></div>
			</div>
			<div class="container-fluid">
				<div class="row-fluid">
					<form method="POST" action="cost_home.php" class="form-horizontal">
						<input type="hidden" name="sql" value="pre_cost_calc_search_result">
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
											<td>BOM GROUP : </td>
											<td>
												<select name="spec_group" id="spec_group" class="input-big">
													<option value="">ALL</option>
													<option value="GROUP 1">GROUP 1</option>
													<option value="GROUP 2">GROUP 2</option>
													<option value="GROUP 3">GROUP 3</option>
												</select>	
											</td>
										</tr>
										<tr>
											<td>APEX ARTICLE : </td>
											<td>
												<input type="text" name="apex_s_part" id="apex_s_part" class="input-big">	
											</td>
										</tr>
										<tr>
											<td>ARTICLE LAST : </td>
											<td>
												<input type="text" name="spec_last" id="spec_last" class="input-big">	
											</td>
										</tr>
										<tr>
											<td>PRODUCT FAMILY : </td>
											<td>
												<select name="pro_family" id="pro_family" class="input-big">
													<option value="">ALL</option>
													<?php
													while(odbc_fetch_row($pro_rs)){
														$pro_id = odbc_result($pro_rs,"id");
														$pro_code = odbc_result($pro_rs,"prod_family_code");
														$pro_desc = odbc_result($pro_rs,"prod_family_desc");
														echo '<option value="'.$pro_code.'">'.$pro_code.' --> '.$pro_desc.'</option>';
														
													}
													?>
												</select>	
											</td>
										</tr>
										<tr>
											<td>SAMPLE TYPE : </td>
											<td>
												<select name="sample_type" id="sample_type" class="input-big">
													<option value="">ALL</option>
													<option value="Fair Sample">FAIR SAMPLE</option>
													<option value="Sales Sample">SALES SAMPLE</option>
												</select>	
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
 * Pre_Cost Calculation BoM Search Result.
 */
function pre_cost_calc_search_result(){
	//require_once('admin/auth.php');
	include("admin/connection.php");
	$user_area = $_SESSION['SESS_AREA'];
	$season_code = "";
	$season_year = "";
	$sample_type = "";
	$spec_group = "";
	$pro_family = "";
	$apex_s_part = "";
	$spec_last = "";
	$condition = "";
	$condition_sy = "";
	$user_cond = "";
	
	if (isset($_POST['season_code']) && !empty($_POST['season_code'])) {
		$season_code = $_POST['season_code'];
		$condition.= " AND tsi.season = '$season_code'";
		$condition_sy.= " AND tc.season_code = '$season_code'";
	}
	
	if (isset($_POST['season_year']) && !empty($_POST['season_year'])) {
		$season_year = $_POST['season_year'];
		$condition.= " AND tsi.season_year = '$season_year'";
		$condition_sy.= " AND tc.season_year = '$season_year'";
	}
	
	if (isset($_POST['sample_type']) && !empty($_POST['sample_type'])) {
		$sample_type = $_POST['sample_type'];
		$condition.= " AND tsi.sample_type = '$sample_type'";
	}
	
	if (isset($_POST['spec_group']) && !empty($_POST['spec_group'])) {
		$spec_group = $_POST['spec_group'];
		$condition.= " AND tbm.bom_group = '$spec_group'";
	}
	
	if (isset($_POST['spec_last']) && !empty($_POST['spec_last'])) {
		$spec_last = $_POST['spec_last'];
		$condition.= " AND tbm.last = '$spec_last'";
	}
	
	if (isset($_POST['apex_s_part']) && !empty($_POST['apex_s_part'])) {
		$apex_s_part = $_POST['apex_s_part'];
		$condition.= " AND tsi.apex_sales_part LIKE ('".$apex_s_part."%')";
	}
	
	if (isset($_POST['pro_family']) && !empty($_POST['pro_family'])) {//mojjammal
		$pro_family = $_POST['pro_family'];
		
		if ($pro_family == 'MH') {
			$condition.= " AND tsi.apex_sales_part LIKE ('MH%') OR tsi.apex_sales_part LIKE ('MNAKB%')";
		} else if ($pro_family == 'MS') {
			$condition.= " AND tsi.apex_sales_part LIKE ('MS%') OR tsi.apex_sales_part LIKE ('MNCSL%') OR tsi.apex_sales_part LIKE ('MNNR%')";
		} else if ($pro_family == 'MM') {
			$condition.= " AND tsi.apex_sales_part LIKE ('MM%') OR tsi.apex_sales_part LIKE ('MNMOC%')";
		} else if ($pro_family == 'MD') {
			$condition.= " AND tsi.apex_sales_part LIKE ('MD%') OR tsi.apex_sales_part LIKE ('MSDL%')";
		} else if ($pro_family == 'MB') {
			$condition.= " AND tsi.apex_sales_part LIKE ('MB%')";
		} else if ($pro_family == 'WH') {
			$condition.= " AND tsi.apex_sales_part LIKE ('WH%') OR tsi.apex_sales_part LIKE ('WMAKB%')";
		} else if ($pro_family == 'WS') {
			$condition.= " AND tsi.apex_sales_part LIKE ('WS%') OR tsi.apex_sales_part LIKE ('WMRS%')";
		} else if ($pro_family == 'WM') {
			$condition.= " AND tsi.apex_sales_part LIKE ('WM%') OR tsi.apex_sales_part LIKE ('WMMOC%')";
		} else if ($pro_family == 'WD') {
			$condition.= " AND tsi.apex_sales_part LIKE ('WD%') OR tsi.apex_sales_part LIKE ('WMSDL%')";
		} else if ($pro_family == 'WB') {
			$condition.= " AND tsi.apex_sales_part LIKE ('WB%') OR tsi.apex_sales_part LIKE ('WMLGB%')";
		} else if ($pro_family == 'BH') {
			$condition.= " AND tsi.apex_sales_part LIKE ('BH%') OR tsi.apex_sales_part LIKE ('BHAKB%')";
		} else if ($pro_family == 'BS') {
			$condition.= " AND tsi.apex_sales_part LIKE ('BS%') OR tsi.apex_sales_part LIKE ('BYNR%')";
		} else if ($pro_family == 'BM') {
			$condition.= " AND tsi.apex_sales_part LIKE ('BM%')";
		} else if ($pro_family == 'BD') {
			$condition.= " AND tsi.apex_sales_part LIKE ('BD%')";
		} else if ($pro_family == 'BB') {
			$condition.= " AND tsi.apex_sales_part LIKE ('BB%')";
		} else if ($pro_family == 'GH') {
			$condition.= " AND tsi.apex_sales_part LIKE ('GH%') OR tsi.apex_sales_part LIKE ('GRAKB%')";
		} else if ($pro_family == 'GS') {
			$condition.= " AND tsi.apex_sales_part LIKE ('GS%')";
		} else if ($pro_family == 'GM') {
			$condition.= " AND tsi.apex_sales_part LIKE ('GM%')";
		} else if ($pro_family == 'GD') {
			$condition.= " AND tsi.apex_sales_part LIKE ('GD%')";
		} else if ($pro_family == 'GB') {
			$condition.= " AND tsi.apex_sales_part LIKE ('GB%') OR tsi.apex_sales_part LIKE ('GRLGB%')";
		}
		//$condition.= " AND tsi.apex_sales_part LIKE ('".$pro_family."%')";
	}
	
	if ($_SESSION['SESS_AREA'] == 'Costing'){
		$user_cond = "AND tbm.[status_of_bom] != 'Partially Complete'";
	}
	
	$sql="SELECT DISTINCT tbm.[BOM_no]
	,tbm.[bom_group]
	,tsi.[apex_sales_part]
	,tbm.[last]
	,tsi.[season]
	,tsi.[season_year]
	,tbm.[status_of_bom]
	,tbm.[entry_date]
	FROM [tbl_sample_info] tsi
	LEFT OUTER JOIN [tbl_bom_master] tbm ON tsi.[BOM_no] = tbm.[bom_no] AND tbm.[apex_sales_part] = tsi.[apex_sales_part]
	WHERE tsi.valid = 1 AND tbm.[status_of_bom] != 'Partially Complete' ".$condition." AND tbm.bom_no not in (SELECT tc.bom_no FROM tbl_cost_bom_master tc WHERE tc.active_status = 1 ".$condition_sy.")
	ORDER BY tbm.[BOM_no] ASC";


	 $sql="SELECT DISTINCT tbm.[BOM_no]
	,tbm.[bom_group]
	,tsi.[apex_sales_part]
	,tbm.[last]
	,tsi.[season]
	,tsi.[season_year]
	,tbm.[status_of_bom]
	,tbm.[entry_date]
	,tsi.sample_order_no
	,tsi.sample_type
	,tbm.pd
	FROM [View_oms_ild_sample_info] tsi
	LEFT OUTER JOIN [tbl_bom_master] tbm ON tsi.[BOM_no] = tbm.[bom_no] AND tbm.[apex_sales_part] = tsi.[apex_sales_part]
	WHERE tsi.valid = 1 ".$user_cond." ".$condition." AND tbm.bom_no not in (SELECT tc.bom_no FROM tbl_cost_bom_master tc WHERE tc.active_status = 1 ".$condition_sy.")
	ORDER BY tbm.[BOM_no] ASC";
	
	$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']="PRE-COST BOM LIST";
	$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$sql;


	$rs = odbc_exec($conn_db,$sql);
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
					<div class="widget-title"><h4>PRE-COST BOM LIST</h4><a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a></div>
					<div class="padded">
						<table class="table table-bordered table-datatable" id="datatable-2">
							<thead><tr>
								<th>BOM NO</th>
								<th>GROUP</th>
								<th>APEX SALES PART</th>
								<th>LAST</th>
								<th>SAMPLE ORDER NO</th>
								<th>SAMPLE TYPE</th>
								<th>PD</th>
								<?php if ($_SESSION['SESS_AREA'] != 'Costing'){ ?>
								<th>STATUS</th>
								<?php }?>
								<th>SEASON</th>
								<th>ENTRY DATE</th>
								<?php if ($_SESSION['SESS_AREA'] == 'Costing'){ ?>
								<th>ACTION</th>
								<?php }?>
							</tr></thead>
							<tbody>
								<?php
								while(odbc_fetch_row($rs)){
								echo '<tr>
									<td>'.odbc_result($rs,"BOM_no").'</td>
									<td>'.odbc_result($rs,"bom_group").'</td>
									<td>'.odbc_result($rs,"apex_sales_part").'</td>
									<td>'.odbc_result($rs,"last").'</td>
									<td>'.odbc_result($rs,"sample_order_on").'</td>
									<td>'.odbc_result($rs,"sample_type").'</td>
									<td>'.odbc_result($rs,"pd").'</td>
									';
									if ($_SESSION['SESS_AREA'] != 'Costing'){
									echo '<td>'.odbc_result($rs,"status_of_bom").'</td>';
									}
									echo '<td>'.odbc_result($rs,"season").odbc_result($rs,"season_year").'</td>
									<td>'.date("Y-m-d", strtotime(clean(odbc_result($rs,"entry_date")))).'</td>';
									$check = odbc_result($rs,"status_of_bom");
									if ($_SESSION['SESS_AREA'] == 'Costing'){
										if ($check != "Partially Complete"){
										echo '<td><form method="POST" action="cost_home.php?bom_id='.odbc_result($rs,"BOM_no").'" name="calculate_bom_met" target="_blank">
											<input type="hidden" name="token" value="calculate_bom_met">
											<input type="hidden" name="bom_id" value='.odbc_result($rs,"BOM_no").'>
											<button type="submit" name="submit" value="PRE-COSTING">PRE-COSTING</button>
										</form></td>';
										}
									}
								echo ' </tr>';
								}
							echo '</tbody></table>
					</div>
				</div>
		</div>
	</div>';	
}


/**
 * Created By Shah Mojjammal
 * Date : 21-05-2018
 * Pre_Cost Calculation BOM Search Result.
 */
function pre_cost_calc_edit_result(){
	//require_once('admin/auth.php');
	include("admin/connection.php");
	$user_area = $_SESSION['SESS_AREA'];
	$condition = "";
	/* $season_code = "";
	$season_year = "";
	$sample_type = "";
	$spec_group = "";
	$pro_family = "";
	$apex_s_part = "";
	$spec_last = "";
	
	if (isset($_POST['season_code']) && !empty($_POST['season_code'])) {
		$season_code = $_POST['season_code'];
		$condition.= " AND tsi.season = '$season_code'";
	}
	
	if (isset($_POST['season_year']) && !empty($_POST['season_year'])) {
		$season_year = $_POST['season_year'];
		$condition.= " AND tsi.season_year = '$season_year'";
	}
	
	if (isset($_POST['sample_type']) && !empty($_POST['sample_type'])) {
		$sample_type = $_POST['sample_type'];
		$condition.= " AND tsi.sample_type = '$sample_type'";
	}
	
	if (isset($_POST['spec_group']) && !empty($_POST['spec_group'])) {
		$spec_group = $_POST['spec_group'];
		$condition.= " AND tbm.bom_group = '$spec_group'";
	}
	
	if (isset($_POST['spec_last']) && !empty($_POST['spec_last'])) {
		$spec_last = $_POST['spec_last'];
		$condition.= " AND tbm.last = '$spec_last'";
	}
	
	if (isset($_POST['pro_family']) && !empty($_POST['pro_family'])) {
		$pro_family = $_POST['pro_family'];
		$condition.= " AND tsi.apex_sales_part LIKE ('".$pro_family."%')";
	}
	
	if (isset($_POST['apex_s_part']) && !empty($_POST['apex_s_part'])) {
		$apex_s_part = $_POST['apex_s_part'];
		$condition.= " AND tsi.apex_sales_part LIKE ('".$apex_s_part."%')";
	}
	 */
	$sql="SELECT tsi.[sample_order_id]
	,tsi.[sample_order_no]
	,tsi.[apex_sales_part]
	,tsi.[sample_type]
	,tsi.[BOM_no]
	,tsi.[season]
	,tsi.[season_year]
	,tbm.[bom_group]
	,tbm.[last]
	,tbm.[status_of_bom]
	,tsi.[entry_date]
	FROM [tbl_sample_info] tsi
	LEFT OUTER JOIN [tbl_bom_master] tbm ON tsi.[BOM_no] = tbm.[bom_no] AND tbm.[apex_sales_part] = tsi.[apex_sales_part]
	WHERE tsi.valid = 1 AND tbm.[status_of_bom] != 'Partially Complete' ".$condition." AND tbm.bom_no in (select bom_no from tbl_cost_bom_master where active_status = 1)
	ORDER BY tsi.apex_sales_part ASC";

	// change by abid
		$sql="SELECT tsi.[sample_order_id]
	,tsi.[sample_order_no]
	,tsi.[apex_sales_part]
	,tsi.[sample_type]
	,tsi.[BOM_no]
	,tsi.[season]
	,tsi.[season_year]
	,tbm.[bom_group]
	,tbm.[last]
	,tbm.[status_of_bom]
	,tsi.[entry_date]
	FROM [tbl_sample_info] tsi
	LEFT OUTER JOIN [tbl_bom_master] tbm ON tsi.[BOM_no] = tbm.[bom_no] AND tbm.[apex_sales_part] = tsi.[apex_sales_part]
	WHERE tsi.valid = 1 AND tbm.[status_of_bom] != 'Partially Complete' ".$condition." AND tbm.bom_no in (select bom_no from tbl_cost_bom_master where active_status = 1)
	ORDER BY tsi.apex_sales_part ASC";
	$rs = odbc_exec($conn_db,$sql);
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
			<div class="containt-fluid">
				<div class="widget">
					<div class="widget-title"><h4>BOM RE-COSTING LIST</h4></div>
					<div class="padded">
						<table class="table table-bordered table-condensed table-datatable" id="datatable-2" >
							<thead>
								<th>BOM NO</th>
								<th>GROUP</th>
								<th>SAMPLE ORDER NO</th>
								<th>SAMPLE ORDER</th>
								<th>APEX SALES PART</th>
								<th>LAST</th>
								<th>SEASON</th>
								<th>ENTRY DATE</th>
								<?php if ($_SESSION['SESS_AREA'] == 'Costing'){ ?>
								<th>ACTION</th>
								<?php }?>
							</thead>
							<tbody>
								<?php
								while(odbc_fetch_row($rs)){
								echo '<tr>
									<td>'.odbc_result($rs,"BOM_no").'</td>
									<td>'.odbc_result($rs,"bom_group").'</td>
									<td>'.odbc_result($rs,"sample_order_id").'</td>
									<td>'.odbc_result($rs,"sample_order_no").'</td>
									<td>'.odbc_result($rs,"apex_sales_part").'</td>
									<td>'.odbc_result($rs,"last").'</td>
									<td>'.odbc_result($rs,"season").odbc_result($rs,"season_year").'</td>
									<td>'.date("Y-m-d", strtotime(clean(odbc_result($rs,"entry_date")))).'</td>';
									$check = odbc_result($rs,"status_of_bom");
									if ($_SESSION['SESS_AREA'] == 'Costing'){
										if ($check != "Partially Complete"){
										echo '<td><form method="POST" action="cost_home.php" name="calculate_bom_met_edit" target="_blank">
											<input type="hidden" name="sql" value="calculate_bom_met_edit">
											<input type="hidden" name="token" value="calculate_bom_met_edit">
											<input type="hidden" name="spec_id" value='.odbc_result($rs,"BOM_no").'>
											<button type="submit" name="submit" value="EDIT-COSTING">EDIT-COSTING</button>
										</form></td>';
										}
									}
								echo ' </tr>';
								}
							echo '</tbody></table>
					</div>
				</div>
			</div>
		</div>
	</div>';	
}

/**
 * Created By Shah Mojjammal
 * Date : 08-07-2018
 * Pre_Cost Calculation Edit Form.
 */
function calculate_bom_met_edit() {
require("admin/connection.php");
$user_id = $_SESSION['SESS_MEMBER_ID'];
$spec_id = $_REQUEST['spec_id'];
$bom_token = $_REQUEST['token'];

$sql = "SELECT bm.[bom_no]
	  ,bm.[apex_sales_part]
	  ,bm.[last]
      ,al.[status]
      ,si.[season]
      ,si.[season_year]
	  ,si.[sample_order_id]
      ,si.[sample_order_no]
      ,si.[pd]
      ,si.[sample_status]
      ,si.[approval]
      ,si.[agent_responsable]
      ,si.[remarks]
      ,si.[sample_type]
      ,si.[bom_status]
      ,si.[release_status]
      ,si.[article_order_type]
      ,si.[request_date]
      ,si.[group_no]
FROM [tbl_bom_master] bm
LEFT OUTER JOIN tbl_article_last al ON bm.apex_sales_part = al.apex_sales_part
LEFT OUTER JOIN tbl_sample_info si ON si.apex_sales_part = al.apex_sales_part AND bm.bom_no = si.BOM_no
WHERE bm.[status_of_bom] != 'Partially Complete' AND bm.bom_no = '$spec_id' ORDER BY si.[sample_order_no] ASC";

// change by abid


$sql = "SELECT bm.[bom_no]
	  ,bm.[apex_sales_part]
	  ,bm.[last]
      ,al.[status]
      ,si.[season]
      ,si.[season_year]
	  ,si.[sample_order_id]
      ,si.[sample_order_no]
      ,si.[pd]
      ,si.[sample_status]
      ,si.[approval]
      ,si.[agent_responsable]
      ,si.[remarks]
      ,si.[sample_type]
      ,si.[bom_status]
      ,si.[release_status]
      ,si.[article_order_type]
      ,si.[request_date]
      ,si.[group_no]
FROM [tbl_bom_master] bm
LEFT OUTER JOIN tbl_article_last al ON bm.apex_sales_part = al.apex_sales_part
LEFT OUTER JOIN tbl_sample_info si ON si.apex_sales_part = al.apex_sales_part AND bm.bom_no = si.BOM_no
WHERE bm.[status_of_bom] != 'Partially Complete' AND bm.bom_no = '$spec_id' ORDER BY si.[sample_order_no] ASC";





$rs = odbc_exec($conn_db, $sql);
while (odbc_fetch_row($rs)) {
	$sample_order_id = odbc_result($rs, 'sample_order_id');
	$sample_order_no = odbc_result($rs, 'sample_order_no');
	$apex_sales_part = odbc_result($rs, "apex_sales_part");
	$last = odbc_result($rs, "last");
	$release_status = odbc_result($rs, "release_status");
	$agent_responsable = odbc_result($rs, "agent_responsable");
	$sample_status = odbc_result($rs, 'sample_status');
	$bom_no = odbc_result($rs, 'bom_no');
	$season = odbc_result($rs, 'season');
	$season_year = odbc_result($rs, 'season_year');
	$sample_type = odbc_result($rs, 'sample_type');
	$request_date = date('Y-m-d', strtotime(odbc_result($rs, 'request_date')));
	if ($request_date == '1970-01-01') {
		$request_date = '';
	}
	$remarks = odbc_result($rs, 'remarks');
	$picture = ReturnFieldValue("tbl_bom_img_path", "bom_no='$bom_no' AND field_name = 'SHOE'", "file_name");
	$valid = odbc_result($rs, 'status');
	//$prod_family_code = mb_substr($apex_sales_part, 0, 2);
	$prod_family_code=ReturnFieldValueIFS("ifsapp.INVENTORY_PART ip, ifsapp.INVENTORY_PRODUCT_FAMILY IPF","ip.PART_PRODUCT_FAMILY= IPF.PART_PRODUCT_FAMILY AND contract='UNIT1' AND part_no='$apex_sales_part'","IP.PART_PRODUCT_FAMILY");
	
	$product_family = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code = '$prod_family_code'", "prod_family_desc");
if ($prod_family_code == ""){
	$prod_family_code = mb_substr($apex_sales_part, 0, 2);
	$product_family = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code LIKE ('$prod_family_code%')", "prod_family_desc");
}

}
?>
<form method="POST" action="cost_home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="costing_form" id="costing_form" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
<div class="sidebar">
<ul>				
<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
<button type="submit" id="submit" value="Save"><li><a id="save"><img alt="" src="images/save.png" title="Save"></a></li></button>
<li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
</ul>
</div>
<div class="main-area">
<div class="table-content">
<div class="headerbar">
<div style="padding:1px;"><h4><?php echo mb_strtoupper($sample_type); ?> MATERIAL COST INFORMATION EDIT</h4></div>

</div>		
<input type="hidden" name="sql" id="spec_mat_cost_update" value="spec_mat_cost_update">
<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
<input type="hidden" name="sample_order_id" value="<?php echo $sample_order_id; ?>">
<input type="hidden" name="sample_order_no" value="<?php echo $sample_order_no; ?>">
<input type="hidden" name="bom_no" value="<?php echo $bom_no; ?>">
<input type="hidden" name="bom_picture" value="<?php echo $picture; ?>">
<input type="hidden" name="season_code" value="<?php echo $season; ?>">
<input type="hidden" name="season_year" value="<?php echo $season_year; ?>">
<input type="hidden" name="bom_token" value="<?php echo $bom_token; ?>">
<input type="hidden" name="action" value="Save">
<div class="row">
<div class="span4">
<div class="widget">
<div class="widget-title">
<h5 class="col-sm-12" style="padding-left: 0; padding-right:0">MATERIAL COST CALCULATION EDIT FOR SPEC ID : <?php echo $spec_id; ?></h5>
<div class="text-left">
<span class="label label-warning">SAMPLE ORDER NO : <?php echo $sample_order_no; ?></span>
</div>
</div>
<div class="padded">
<div class="row">
<div class="col-sm-12 col-md-12">
<div class="thumbnail">
<table>
<tr>
<td><span class="label label-primary">Apex sales part :</span></td>
<td>&nbsp;</td>
<td><?php echo $apex_sales_part; ?></td>
</tr>
<tr>
<td><span class="label label-primary">Last :</span></td>
<td>&nbsp;</td>
<td><?php echo $last; ?></td>
</tr>
<tr>
<td><span class="label label-primary">Product Family :</span></td>
<td>&nbsp;</td>
<td><input type="hidden" name="prod_family" value="<?php echo $product_family; ?>"><?php echo $product_family; ?></td>
</tr>
<tr>
<td><span class="label label-primary">Sample Status :</span></td>
<td>&nbsp;</td>
<td><?php echo $sample_status; ?></td>
</tr>
<tr>
<td><span class="label label-primary">Release Status :</span></td>
<td>&nbsp;</td>
<td><?php echo $release_status; ?></td>
</tr>
<tr>
<td><span class="label label-primary">Agent Responsable :</span></td>
<td>&nbsp;</td>
<td><?php echo $agent_responsable; ?></select>
</td>
</tr>
</table>
</div>
</div>
<div class="col-sm-2 col-md-12">
<div class="thumbnail">
<table>
<tr>
<th><span class="label label-primary">Sample Season :</span></th>
<td>&nbsp;</td>
<td>
<?php echo $season.$season_year; ?>
</td>
</tr>
<tr>
<th><span class="label label-primary">Request Date :</span></th>
<td>&nbsp;</td>
<td><?php echo $request_date; ?></td>
</tr>
</table>
</div>
</div>
<div class="col-sm-12 col-md-12">
<div class="thumbnail">
<table>							
<tr>
<td>
<div class="sample_img_upload" style="float: left;">
	<span class="label label-primary">Picture :</span>
	<?php if ($picture != '') echo "<img width='200' src='bom_img/" . $picture . "'/>"; ?>
</div>
</td>
</tr>
</table>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="span9">
<div class="widget">
<div class="widget-title">Sample Order Material Pre Cost Calculate Edit</div>
<div class="padded">				
<?php
$query = "SELECT
[apex_sales_part]
,[ELEMENT_ID]
,[ELEMENT_SECTION]
,[ELEMENT_CODE]
,[ELEMENT]
,[MATERIAL]
,[MATERIALDESC]
,[UOM]
,[QUANTITY]
,[RATE]
,[OP_NO]
,[position]
,[finish_type]
,[stampa_code]
,[bom_group]
FROM tbl_bom WHERE bom_no = $bom_no
ORDER BY MATERIAL, QUANTITY ASC";
$rs_dtls = odbc_exec($conn_db, $query);
$total = 0;
if (odbc_num_rows($rs_dtls) > 0) {
echo '<table id="sample_material" class="table-bordered "><thead>
<tr>
<th width="212px">Element</th>
<th width="212px">Material</th>
<th colspan="2" width="212px">Material Desc</th>
<th width="80px">UoM</th>
<th width="95px">Quantity</th>
<th width="83px">Rate/UoM</th>
<th width="83px">Cost (USD)</th>
</tr></thead>';
while (odbc_fetch_row($rs_dtls)) {
$sl = odbc_result($rs_dtls, 'ELEMENT_ID');
$apex_sales_part = odbc_result($rs_dtls, 'apex_sales_part');
$element_sec = odbc_result($rs_dtls, 'ELEMENT_SECTION');
$element = odbc_result($rs_dtls, 'ELEMENT');
$material = odbc_result($rs_dtls, 'MATERIAL');
$material_desc = odbc_result($rs_dtls, 'MATERIALDESC');
$op_no = odbc_result($rs_dtls, 'OP_NO');
$um = odbc_result($rs_dtls, 'UOM');
$qty = odbc_result($rs_dtls, 'QUANTITY');
//$qty_val = round($qty * 10000)/10000;
$qty_val = number_format((float)$qty, 4, '.', '');
$rate = number_format((float)odbc_result($rs_dtls, 'RATE'), 4, '.', '');
//$prod_family_code = mb_substr($apex_sales_part, 0, 2);
$prod_family_code=ReturnFieldValueIFS("ifsapp.INVENTORY_PART ip, ifsapp.INVENTORY_PRODUCT_FAMILY IPF","ip.PART_PRODUCT_FAMILY= IPF.PART_PRODUCT_FAMILY
AND contract='UNIT1' AND part_no='$apex_sales_part'","IP.PART_PRODUCT_FAMILY");

if ($prod_family_code == ""){
	$prod_family_code = mb_substr($apex_sales_part, 0, 2);
	$product_family = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code LIKE ('$prod_family_code%')", "prod_family_desc");
}

$rate_euro = "";
if($rate==0 || $rate==0.0000){
$rate = ReturnFieldValue("tbl_cost_material_price", "material_code='$material' AND season_code='$season' AND season_year='$season_year'", "mat_unit_price");
$rate_euro = ReturnFieldValue("tbl_cost_currency_rate", "season='$season' AND season_year='$season_year' AND status = 1", "euro_value");
}
$rate_val = number_format((float)$rate, 4, '.', '');
$cost_val = number_format((float)($qty_val * $rate_val), 4, '.', '');
$total += $cost_val;
$rate_val_euro = number_format((float)$rate_euro, 4, '.', '');
$cost_val_euro = number_format((float)($qty_val * $rate_val_euro), 4, '.', '');
$bom_mat_cost = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "bom_mat_cost");
//$overhead_cost = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "overhead_cost");
//if ($overhead_cost == ''){
	$ovhead_cost = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='$prod_family_code' AND season_code = '$season' AND season_year = '$season_year'", "over_head_cost");
	$overhead_cost = number_format((float)$ovhead_cost, 4, '.', '');
//}
$packing_cost = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='$prod_family_code' AND season_code = '$season' AND season_year = '$season_year'", "packing_cost");
$packing_costs = number_format((float)$packing_cost, 4, '.', '');
//$intlin_mat_cost = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "int_lin_mat_cost");
//if ($intlin_mat_cost == ''){
	$intlin_mat_cost = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='$prod_family_code' AND season_code = '$season' AND season_year = '$season_year'", "inter_mate_cost");
//}
	$commet_cost = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='$prod_family_code' AND season_code = '$season' AND season_year = '$season_year'", "comm_mate_cost");
	$com_met_cost = number_format((float)$commet_cost, 4, '.', '');
//$forwording_cost = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "forwording_cost");
//if ($forwording_cost == ''){
	$forwor_cost = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='$prod_family_code' AND season_code = '$season' AND season_year = '$season_year'", "forwording_cost");
	$forwording_cost = number_format((float)$forwor_cost, 4, '.', '');
//}
$estrej_perc = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='$prod_family_code' AND season_code = '$season' AND season_year = '$season_year'", "estim_reject_perc");
$est_rej_total = ($total+$packing_costs+$com_met_cost)*($estrej_perc/100);
$royalty_total = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "royalty_total");
if ($royalty_total == ''){
	$royalty_per = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='$prod_family_code' AND season_code = '$season' AND season_year = '$season_year'", "royalty_percent");
	$royalty_total = 0;
} else {
	$royalty_per = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "royalty_per");
}
$ncd_total = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "ncd_total");
if ($ncd_total == ''){
	$ncd_percen = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='$prod_family_code' AND season_code = '$season' AND season_year = '$season_year'", "ncd_percent");
	$ncd_total = 0;
} else {
	$ncd_percen = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "ncd_per");
}
$tar_mrpmar_tot = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "tar_mrp_mar_total");
if ($tar_mrpmar_tot == ''){
	$tar_mrpmar_per = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='$prod_family_code' AND season_code = '$season' AND season_year = '$season_year'", "ter_mrp_mergin_perc");
	$tar_mrpmar_tot = 0;
} else {
	$tar_mrpmar_per = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "tar_mrp_mar_per");
}
$dev_cost_total = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "dev_cost_total");
if ($dev_cost_total == ''){
	$dev_cost_total = 0;
}
$job_work_total = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "job_work_total");
if ($job_work_total == ''){
	$job_work_total = 0;
}
//$grand_total = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "bom_total_cost");
//if ($grand_total == ''){
	$grand_total = $total+$com_met_cost+$packing_costs+$est_rej_total+$overhead_cost+$forwording_cost+$dev_cost_total+$job_work_total;
//}
echo'<tbody><tr>';
echo '<td><input type="hidden" name="sl[]" value="'.$sl.'"/><input type="hidden" name="element_sec[]" value="'.$element_sec.'"/><input type="hidden" name="element[]" value="'.$element.'"/>'.$element.'</td>';
echo '<td><input type="hidden" class="input-medium" name="material[]" value="'.$material.'"/>'.$material.'</td>';
echo '<td colspan="2"><input type="hidden" class="input-medium" name="material_desc[]" value="'.$material_desc.'"/>'.$material_desc.'</td>';
echo '<td><input type="hidden" style="width:50px;" name="um[]" value="'.$um.'"/>'.$um.'</td>';
echo '<td><input type="hidden" style="width:80px;" name="qty[]" class="qty_val" value="'.$qty_val.'"/>'.$qty_val.'</td>';
echo '<td><input type="text" style="width:80px;" name="rate[]"  class="rate_val" value="'.$rate_val.'"/></td>';
echo '<td><input type="text" style="width:80px;" class="costing" name="costing[]" value="'.number_format((float)$cost_val, 4, '.', '').'"/><input type="hidden" style="width:50px;" name="costing_euro[]" value="'.number_format((float)$cost_val_euro, 2, '.', '').'"/></td>';
echo'</tr>';
}
echo'<tr>';
echo '<td colspan="7"><strong>DIRECT MATERIAL COST : </strong></td>';
echo '<td><input type="text" style="width:80px;" name="totalcost" class="totalcost" value="'.number_format((float)$total, 4, '.', '').'" readonly="readonly" /></td>';
echo'</tr>';
echo'<tr>';
echo '<td colspan="7"><strong>PACKING COST : </strong></td>';
echo '<td><input type="text" style="width:80px;" class="packing_cost" name="packing_cost" id="packing_cost" value="'.number_format((float)$packing_costs, 4, '.', '').'" readonly="readonly"/></td>';
echo'</tr>';
?>
<tr>
<td colspan="4" style="width:67%;"><strong>COMMON MATERIALS COST : </strong></td>
<td style="width:5%;"><input type="text" style="width:50px;" class="amu cmc" name="com_met_cost_amu" id="job_work_amu" value="<?php echo number_format((float)$com_met_cost, 4, '.', ''); ?>" readonly="readonly"/></td>
<td style="width:10%;" colspan="2"><input type="hidden" style="width:50px;" class="per" name="com_met_cost_per" id="job_work_per" /></td>
<td><input type="text" style="width:80px;" name="com_met_cost" id="com_met_cost" value="<?php echo number_format((float)$com_met_cost, 4, '.', ''); ?>" readonly="readonly"/></td>
</tr>
<tr>
<td colspan="7" style="width:67%;"><strong>SUB TOTAL : MATERIALS COST : </strong></td>
<td><input type="text" style="width:80px;" name="sub_tot_met_cost" id="sub_tot_met_cost" value="<?php echo number_format((float)($total+$com_met_cost+$packing_costs), 4, '.', ''); ?>" readonly="readonly"/></td>
</tr>
<?php
echo'<tr>';
echo '<td colspan="4" style="width:67%;"><strong>ESTIMATED REJECTION % : </strong></td>';
echo '<td style="width:5%;"><input type="text" style="width:50px;" class="amu erc" name="est_rej_cost_amu" id="est_rej_cost_amu" value="'.number_format((float)$estrej_perc, 4, '.', '').'" readonly="readonly"/></td>';
echo '<td style="width:10%;" colspan="2"><input type="hidden" class="per" name="est_rej_cost_per" id="est_rej_cost_per" /><input type="hidden" class="royal_per" name="royal_per" id="royal_per" value="'.number_format((float)$royalty_per, 4, '.', '').'" /><input type="hidden" class="ncd_percen" name="ncd_percen" id="ncd_percen" value="'.number_format((float)$ncd_percen, 4, '.', '').'" /><input type="hidden" class="tar_mrpmar_per" name="tar_mrpmar_per" id="tar_mrpmar_per" value="'.number_format((float)$tar_mrpmar_per, 4, '.', '').'" /><input type="hidden" class="intlin_mat_cost" name="intlin_mat_cost" id="intlin_mat_cost" value="'.number_format((float)$intlin_mat_cost, 4, '.', '').'" /><input type="hidden" class="forwording_cost" name="forwording_cost" id="forwording_cost" value="'.number_format((float)$forwording_cost, 4, '.', '').'" /></td>';
echo '<td><input type="text" style="width:80px;" name="est_rej_cost_total" id="est_rej_cost_total" value="'.number_format((float)$est_rej_total, 4, '.', '').'" readonly="readonly"/></td>';
echo'</tr>';
echo'<tr>';
echo '<td colspan="7"><strong>TOTAL MATERIAL COST : </strong></td>';
echo '<td><input type="text" style="width:80px;" name="mat_cost_total" id="mat_cost_total" value="'.number_format((float)($total+$com_met_cost+$packing_costs+$est_rej_total), 4, '.', '').'" readonly="readonly"/></td>';
echo'</tr>';
echo'<tr>';
echo '<td colspan="7"><strong>DIRECT LABOUR & FACTORY OVERHEAD : </strong></td>';
echo '<td><input type="text" style="width:80px;" name="over_head_cost" id="over_head_cost" value="'.number_format((float)$overhead_cost, 4, '.', '').'" readonly="readonly"/></td>';
echo'</tr>';
?>
<tr>
<td colspan="7" style="padding: 0px;">
<table width="100%">
<tr>
<td style="width: 20%;" valign="top"><input type="hidden" name="job_work_section" value="JOB WORK"><strong>JOB WORK : </strong></td>
<td style="width: 80%;"><table id="spec_job_work_cost" class="table-bordered" width="100%">
<thead>
<tr>
<th>SL</th>
<th>COST TYPE</th>
<th>AMOUNT</th>
<th>%</th>
<th><a href="#" id="cmd_add_row_job_work"><i class="fa fa-plus-square-o"></i> Add Row</a></th>
</tr> 
</thead>
<tbody>
<?php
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
FROM tbl_cost_bom_ext WHERE bom_no = '".$bom_no."' AND section = 'JOB WORK'";
$rs_dtls = odbc_exec($conn_db, $query);
if (odbc_num_rows($rs_dtls) > 0) {
while (odbc_fetch_row($rs_dtls)) {
$slr = odbc_result($rs_dtls, 'slr');
$cost_element_type = odbc_result($rs_dtls, 'cost_element_type');
$cost_of_element = odbc_result($rs_dtls, 'cost_of_element');
$cost_percent = odbc_result($rs_dtls, 'cost_percent');
?>
<tr>
<td style="width:8%;"><input type="hidden" name="job_work_slr[]" value="<?php echo $slr; ?>"><span class="label"><?php echo $slr; ?></span></td>
<td style="width:60%;">
<select name="job_work_type[]" class="input-large" id="job_work_type" style="width:100%;">
<option value=""></option>
<option value="Moccasin Cost" <?php if ($cost_element_type == "Moccasin Cost") echo "Selected"; ?>>Moccasin Cost</option>
<option value="Laser Cut" <?php if ($cost_element_type == "Laser Cut") echo "Selected"; ?>>Laser Cut</option>
<option value="Embroidery" <?php if ($cost_element_type == "Embroidery") echo "Selected"; ?>>Embroidery</option>
<option value="Thong Screen Print" <?php if ($cost_element_type == "Thong Screen Print") echo "Selected"; ?>>Thong Screen Print</option>
<option value="Lamination Cost" <?php if ($cost_element_type == "Lamination Cost") echo "Selected"; ?>>Lamination Cost</option>
<option value="Outsourc Job Work Cost" <?php if ($cost_element_type == "Outsourc Job Work Cost") echo "Selected"; ?>>Outsourc Job Work Cost</option>
<option value="Toe Puff and Back Counter Job Work" <?php if ($cost_element_type == "Toe Puff and Back Counter Job Work") echo "Selected"; ?>>Toe Puff and Back Counter Job Work</option>
<option value="Insole Job Work" <?php if ($cost_element_type == "Insole Job Work") echo "Selected"; ?>>Insole Job Work</option>
</select>
</td>
<td style="width:10%;"><input type="text" style="text-transform:uppercase;width:50px;" id="job_work_amu" class="input-small amu job_work" name="job_work_amu[]"  value="<?php echo $cost_of_element; ?>"/></td>
<td style="width:10%;"><input type="text" style="text-transform:uppercase;width:50px;" id="job_work_per" class="input-small per" name="job_work_per[]" value="<?php echo $cost_percent; ?>" readonly /></td>
<td style="width:12%;">&nbsp;</td>
</tr>
<?php }
} else { ?>
<tr>
<td style="width:8%;"><input type="hidden" name="job_work_slr[]" value="1"><span class="label">1</span></td>
<td style="width:60%;">
<select name="job_work_type[]" class="input-large" id="job_work_type" style="width:100%;">
<option value=""></option>
<option value="Moccasin Cost">Moccasin Cost</option>
<option value="Laser Cut">Laser Cut</option>
<option value="Embroidery">Embroidery</option>
<option value="Thong Screen Print">Thong Screen Print</option>
<option value="Lamination Cost">Lamination Cost</option>
<option value="Outsourc Job Work Cost">Outsourc Job Work Cost</option>
<option value="Toe Puff and Back Counter Job Work">Toe Puff and Back Counter Job Work</option>
<option value="Insole Job Work">Insole Job Work</option>
</select>
</td>
<td style="width:10%;"><input type="text" style="text-transform:uppercase;width:50px;" id="job_work_amu" class="input-small amu job_work" name="job_work_amu[]"  value="0"/></td>
<td style="width:10%;"><input type="text" style="text-transform:uppercase;width:50px;" id="job_work_per" class="input-small per" name="job_work_per[]"  value="0" readonly /></td>
<td style="width:12%;">&nbsp;</td>
</tr>
<?php } ?>
</tbody>
</table></td>
</tr>
</table>
</td>
<td valign="top"><input type="text" style="text-transform:uppercase;width:80px;" name="job_work_total" id="job_work_total" value="<?php echo number_format((float)$job_work_total, 4, '.', ''); ?>" readonly="readonly"/></td>
</tr>
<tr>
<td colspan="7" style="padding: 0px;">
<table width="100%">
<tr>
<td style="width: 20%;" valign="top"><input type="hidden" name="dev_section" value="DEVELOPMENT COST"><strong>DEVELOPMENT COST : </strong></td>
<td style="width: 80%;"><table id="spec_dev_cost" class="table-bordered" width="100%">
<thead>
<tr>
<th>SL</th>
<th>COST TYPE</th>
<th>AMOUNT</th>
<th>%</th>
<th><a href="#" id="cmd_add_row_dev_cost"><i class="fa fa-plus-square-o"></i> Add Row</a></th>
</tr> 
</thead>
<tbody>
<?php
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
FROM tbl_cost_bom_ext WHERE bom_no = '".$spec_id."' AND section = 'DEVELOPMENT COST'";
$rs_dtls = odbc_exec($conn_db, $query);
if (odbc_num_rows($rs_dtls) > 0) {
while (odbc_fetch_row($rs_dtls)) {
$slr = odbc_result($rs_dtls, 'slr');
$cost_element_type = odbc_result($rs_dtls, 'cost_element_type');
$cost_of_element = odbc_result($rs_dtls, 'cost_of_element');
$cost_percent = odbc_result($rs_dtls, 'cost_percent');
?>
<tr>
<td style="width:8%;"><input type="hidden" name="dev_cost_slr[]" value="<?php echo $slr; ?>"><span class="label"><?php echo $slr; ?></span></td>
<td style="width:60%;">
<select name="dev_cost_type[]" class="input-large" id="dev_cost_type" style="width:100%;">
<option></option>
<option value="Knife Cost" <?php if ($cost_element_type == "Knife Cost") echo "Selected"; ?>>Knife Cost</option>
<option value="Last Cost" <?php if ($cost_element_type == "Last Cost") echo "Selected"; ?>>Last Cost</option>
<option value="Mould Cost" <?php if ($cost_element_type == "Mould Cost") echo "Selected"; ?>>Mould Cost</option>
<option value="Heavy Mould Cost" <?php if ($cost_element_type == "Heavy Mould Cost") echo "Selected"; ?>>Heavy Mould Cost</option>
<option value="Development Cost" <?php if ($cost_element_type == "Development Cost") echo "Selected"; ?>>Development Cost</option>
</select>
</td>
<td style="width:10%;"><input type="text" class="input-small amu dev_cost" name="dev_cost_amu[]" style="text-transform:uppercase;width:50px;" value="<?php echo $cost_of_element; ?>"/></td>
<td style="width:10%;"><input type="text" class="input-small per" name="dev_cost_per[]" style="text-transform:uppercase;width:50px;" value="<?php echo $cost_percent; ?>" readonly /></td>
<td style="width:12%;">&nbsp;</td>
</tr>
<?php }
} else { ?>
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
<td style="width:10%;"><input type="text" class="input-small per" name="dev_cost_per[]" style="text-transform:uppercase;width:50px;" value="0.0000" readonly /></td>
<td style="width:12%;">&nbsp;</td>
</tr>
<?php } ?>
</tbody>
</table></td>
</tr>
</table>
</td>
<td valign="top"><input type="text" style="width:80px;" name="dev_cost" id="dev_cost" value="<?php echo number_format((float)$dev_cost_total, 4, '.', ''); ?>" readonly="readonly"/><input type="hidden" name="gross_margin" id="gross_margin" value="0.0000"/></td>
</tr>
<tr>
<td colspan="7"><strong>FORWORDING COST : </strong></td>
<td><input type="text" style="width:80px;" name="forwording_cost" id="forwording_cost" value="<?php echo number_format((float)$forwording_cost, 4, '.', ''); ?>" readonly="readonly"/></td>
</tr>
<?php
echo'<tr>';
echo '<td colspan="7"><strong>ARTICLE FACTORY COST : </strong></td>';
echo '<td><input type="text" style="width:80px;" name="grand_total" id="grand_total" value="'.number_format((float)$grand_total, 4, '.', '').'" readonly="readonly"/></td>';
echo'</tr>';
echo'<tr>';
echo '<td colspan="7"></td>';
echo '<td><input type="button" class="btn btn-success btn-lg" id="AllCalcu" value="CALCULATE"/></td>';
echo'</tr>';
} else {
echo '<table id="sample_material" class="table-bordered "><thead>
<tr>
<th>SL</th>
<th>Element</th>
<th class="label">Material</th>
<th class="label">Color</th>
<th><span class="label">UoM</span></th>
<th><a href="#" id="cmd_add_row_syn_edit">Add Row</a></th>
</tr></thead><tbody>';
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
var rowid = 1;
var row_id = 1;
$(document).on("change", ".rate_val", function() {
	var rate_val= $(this).val();
	var rate= parseFloat(rate_val);
	var qty_val= $(this).closest("tr").find(".qty_val").val();
	var qty= parseFloat(qty_val);
	var costing=rate*qty;
	$(this).closest("tr").find(".costing").val(costing);
	est_rej_cost();
	g_total();
});
$(document).on("change", ".costing", function() {
	est_rej_cost();
	g_total();
});
$(document).on("change", "#over_head_cost", function() {
	est_rej_cost();
	g_total();
});
$(document).on("change", ".amu", function() {
	$.when( percent_calc() ).done(function() {
		$.when(cmc_cost_total()).done(function(){
			$.when(est_rej_cost()).done(function(){
				$.when(dev_cost_total()).done(function(){
					job_work_total();
				});
			});
		});
	});
});
$(document).on("change", ".per", function() {
	$.when( amount_calc() ).done(function() {
		$.when(cmc_cost_total()).done(function(){
			$.when(est_rej_cost()).done(function(){
				$.when(dev_cost_total()).done(function(){
					job_work_total();
				});
			});
		});
	});
});
function percent_calc(){
	$(".amu").each(function(){
		var amu= $(this).val();
		var totalcost= $(".totalcost").val();
		var per= parseFloat((amu/totalcost)*100).toFixed(4);
		$(this).closest("tr").find(".per").val(per);
	});
}
function amount_calc(){
	$(".per").each(function(){
		var per= $(this).val();
		var totalcost= $(".totalcost").val();
		var amount_calc= parseFloat((per*totalcost)/100).toFixed(4);
		$(this).closest("tr").find(".amu").val(amount_calc);
	});
}
function job_work_total(){
	var j_total=0;
	$(".job_work").each(function(){
		j_total+=parseFloat($(this).val());
	})
	j_total = parseFloat(j_total).toFixed(4);
	$("#job_work_total").val(j_total);
	g_total();
}
function dev_cost_total(){
	var d_total=0;
	$(".dev_cost").each(function(){
		d_total+=parseFloat($(this).val());
	})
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
	var all_mat_cost = $(".totalcost").val();
	all_mat_cost = parseFloat(all_mat_cost);
	var all_pack_cost = $(".packing_cost").val();
	all_pack_cost = parseFloat(all_pack_cost);
	var com_mat_cost = $(".cmc").val();
	com_mat_cost = parseFloat(com_mat_cost);
	$(".erc").each(function(){
		est_total+=parseFloat($(this).val());
	})
	est_val_cal = (all_mat_cost+all_pack_cost+com_mat_cost)*(est_total/100);
	est_val_cal = parseFloat(est_val_cal).toFixed(4);
	$("#est_rej_cost_total").val(est_val_cal);
	g_total();
}
// G.Total Cost Cal
function g_total(){
	var p = $("#packing_cost").val();
	p = parseFloat(p);
	var sum = 0;
	var matsum = 0;
	$(".costing").each(function(){
		matsum += +$(this).val();
		sum = matsum;
		sum = parseFloat(sum).toFixed(4);
	});
	$(".totalcost").val(sum);
	var x = $(".totalcost").val();
	x = parseFloat(x);
	var y = $("#over_head_cost").val();
	y = parseFloat(y);
	var c= $("#com_met_cost").val();
	c=parseFloat(c);
	var e= $("#est_rej_cost_total").val();
	e=parseFloat(e);
	var d= $("#dev_cost").val();
	d=parseFloat(d);
	var j= $("#job_work_total").val();
	j=parseFloat(j);
	var k= $("#packing_cost").val();
	k=parseFloat(k);
	var m= $("#forwording_cost").val();
	m=parseFloat(m);
	var z = x + y + c + d + j + e + k+m;
	z = parseFloat(z).toFixed(4);
	$("#grand_total").val(z);
}
$('#AllCalcu').click(function(){
	percent_calc();
	amount_calc();
	job_work_total();
	dev_cost_total();
	cmc_cost_total();
	est_rej_cost();
	g_total();
});
//mojjammal
$('#cmd_add_row_job_work').live('click', function () {
	var slVal = 1 + rowid;
	var newrow = '<tr id="rowadd'+rowid+'"><td><input type="hidden" name="job_work_slr[]" value="'+slVal+'"><span class="label">'+slVal+'</span></td><td><select name="job_work_type[]" id="job_work_type'+rowid+'" class="input-large" style="width:100%;" ><option value=""></option><option value="Moccasin Cost">Moccasin Cost</option><option value="Laser Cut">Laser Cut</option><option value="Embroidery">Embroidery</option><option value="Thong Screen Print">Thong Screen Print</option><option value="Lamination Cost">Lamination Cost</option><option value="Outsourc Job Work Cost">Outsourc Job Work Cost</option><option value="Toe Puff and Back Counter Job Work">Toe Puff and Back Counter Job Work</option><option value="Insole Job Work">Insole Job Work</option></select></td><td><input type="text" name="job_work_amu[]" class="amu job_work"  style="text-transform:uppercase;width:50px;" value="0"/></td><td><input type="text" name="job_work_per[]"  class="per" style="text-transform:uppercase;width:50px;" value="0" readonly /></td><td><a href="#" id="'+rowid+'" class="drop_up" name="drop_up"><i class="fa fa-trash-o fa-lg"></i> &nbsp;Remove</a></td></tr>';
	$("table#spec_job_work_cost tr:last").after(newrow);
	rowid++;
});
//mojjammal
$('#cmd_add_row_dev_cost').live('click', function () {
	var srlVal = 1 + row_id;
	var new_row = '<tr id="row_add'+row_id+'"><td><input type="hidden" name="dev_cost_slr[]" value="'+srlVal+'"><span class="label">'+srlVal+'</span></td><td><select name="dev_cost_type[]" id="dev_cost_type'+row_id+'" class="input-large" style="width:100%;" ><option></option><option value="Knife Cost">Knife Cost</option><option value="Last Cost">Last Cost</option><option value="Mould Cost">Mould Cost</option><option value="Heavy Mould Cost">Heavy Mould Cost</option><option value="Development Cost">Development Cost</option></select></td><td><input type="text" name="dev_cost_amu[]" class="amu dev_cost"  style="text-transform:uppercase;width:50px;" value="0"/></td><td><input type="text" name="dev_cost_per[]" class="per "  style="text-transform:uppercase;width:50px;" value="0" readonly /></td><td><a href="#" id="'+row_id+'" class="drop_dn" name="drop_dn"><i class="fa fa-trash-o fa-lg"></i> &nbsp;Remove</a></td></tr>';
	$("table#spec_dev_cost tr:last").after(new_row);
	row_id++;
});
$('.drop_up').live('click', function () {
	var id = $(this).attr('id');
	var r = confirm("Do You Want To Remove This Row?");
	if (r == true) {
		var row = "#rowadd" + id;
		$(row).remove();
	}
});
$('.drop_dn').live('click', function () {
	var id = $(this).attr('id');
	var r = confirm("Do You Want To Remove This Row?");
	if (r == true) {
		var row = "#row_add" + id;
		$(row).remove();
	}
});
</script>
<?php
}
/**
 * Pre_Cost Calculation Edit Form end.
 */



/**
 * Created By Shah Mojjammal
 * Date : 21-05-2018
 * Pre_Cost Calculation Update.
 */
function spec_mat_cost_update() {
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
	
	$sample_order_id = $_POST['sample_order_id'];
	$sample_order_no = $_POST['sample_order_no'];
	$bom_no = $_POST['bom_no'];
	$royalty_per = $_POST['royal_per'];
	$ncd_percen = $_POST['ncd_percen'];
	$tar_mrpmar_per = $_POST['tar_mrpmar_per'];
	$intlin_mat_cost = $_POST['intlin_mat_cost'];
	$forwording_cost = $_POST['forwording_cost'];
	$bom_picture = $_POST['bom_picture'];
	$season_code = $_POST['season_code'];
	$season_year = $_POST['season_year'];
	$bom_token = $_POST['bom_token'];
	$prod_family = $_POST['prod_family'];
	$val = '';
	$totalcost = '';
	$over_head_cost = '';
	$packing_cost = '';
	$job_work_total = '';
	$dev_cost_total = '';
	$com_met_cost = '';
	$est_rej_total = '';
	$est_rej_per_val = '';
	$grand_total = '';
	$bom_total_cost = '';
	$costing_euro = '';
	$sl = $_POST['sl'];
	$apex_sales_part = ReturnFieldValue("tbl_bom_master", "bom_no='$bom_no'", "apex_sales_part");
	$chk_bom_no = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "bom_no");
	
	if (isset($sl)) {
		foreach ($sl as $i => $sl1) {
			$rate = $_POST['rate'][$i];
			$element_sec = $_POST['element_sec'][$i];
			$costing = $_POST['costing'][$i];
			$costing_euro = $_POST['costing_euro'][$i];
			$val.="UPDATE tbl_cost_bom SET RATE='$rate',cost_of_mat='$costing',euro_cost_of_mat='$costing_euro', season_code='$season_code', season_year='$season_year' WHERE bom_no='$bom_no' AND ELEMENT_ID='$sl1' AND ELEMENT_SECTION='$element_sec';";
		}
		$val = rtrim($val, ',');
		$sql_history = "INSERT INTO tbl_cost_bom_history SELECT * FROM tbl_cost_bom WHERE bom_no = '$bom_no'";
		odbc_exec($conn_db, $sql_history);
		odbc_exec($conn_db, $val);
	}

	if ($bom_no != "") {
		$sql1 = "INSERT INTO tbl_cost_bom_master_history SELECT * FROM tbl_cost_bom_master WHERE bom_no = '$bom_no'";
		odbc_exec($conn_db, $sql1);
		$totalcost = $_POST['totalcost'];
		$over_head_cost = $_POST['over_head_cost'];
		$job_work_total = $_POST['job_work_total'];
		$dev_cost_total = $_POST['dev_cost'];
		$com_met_cost = $_POST['com_met_cost'];
		$packing_cost = $_POST['packing_cost'];
		$est_rej_per_val = $_POST['est_rej_cost_amu'];
		$est_rej_total = $_POST['est_rej_cost_total'];
		$grand_total = $_POST['grand_total'];
		$bom_total_cost = $grand_total;
		if ($chk_bom_no != ""){
			$sql2 = "UPDATE tbl_cost_bom_master SET bom_mat_cost='$totalcost', job_work_total='$job_work_total', dev_cost_total='$dev_cost_total', com_met_cost='$com_met_cost', est_rej_total='$est_rej_total', overhead_cost='$over_head_cost', bom_total_cost='$bom_total_cost',est_rej_per = '$est_rej_per_val', packing_cost='$packing_cost', royalty_per='$royalty_per', ncd_per='$ncd_percen', tar_mrp_mar_per='$tar_mrpmar_per', int_lin_mat_cost='$intlin_mat_cost', forwording_cost='$forwording_cost', shoe_image='$bom_picture', season_code='$season_code', season_year='$season_year', active_status=1, update_by='$user_id', update_date = '$entry_date' WHERE bom_no = '$bom_no'";
			
			odbc_exec($conn_db, $sql2);
		}
		
		$sql_chk="SELECT bom_no FROM [tbl_cost_bom_ext] WHERE [bom_no] = '".$bom_no."'";
		$rs_chk = odbc_exec($conn_db,$sql_chk);
		$chk_spec = odbc_result($rs_chk,"bom_no");
		if ($chk_spec != "") {
			$copy_sql = "INSERT INTO [tbl_cost_bom_ext_history] SELECT * FROM [tbl_cost_bom_ext] WHERE [bom_no] = '".$bom_no."'";
			odbc_exec($conn_db, $copy_sql);
			$del_sql = "DELETE FROM [tbl_cost_bom_ext] WHERE [bom_no] = '".$bom_no."'";
			odbc_exec($conn_db, $del_sql);
		}

		// Cost of job work
		$val_ele = '';
		$section = $_POST['job_work_section'];
		$srl = $_POST['job_work_slr'];
		$job_work_type = $_POST['job_work_type'];
		$job_work_amu = $_POST['job_work_amu'];
		$job_work_per = $_POST['job_work_per'];
		if (isset($srl)) {
			foreach ($srl as $i => $serial) {
				$job_work_type1 = $job_work_type[$i];
				$job_work_amu1 = $job_work_amu[$i];
				$job_work_per1 = $job_work_per[$i];
				$val_ele.="('$serial','$bom_no','$apex_sales_part','$section','$job_work_type1','$job_work_amu1','$job_work_per1','$season_code','$season_year','$entry_date','$user_id'),";
			}
			$val_ele = rtrim($val_ele, ',');
			$qry_sec = "INSERT INTO tbl_cost_bom_ext	([slr],[bom_no],[apex_sales_part],[section],[cost_element_type],[cost_of_element],[cost_percent],[season_code],[season_year],[create_date],[user_id]) VALUES $val_ele";
			odbc_exec($conn_db, $qry_sec);
		}
		
		// Cost of Development
		$val_dev = '';
		$section_dev = $_POST['dev_section'];
		$srl = $_POST['dev_cost_slr'];
		$dev_cost_type = $_POST['dev_cost_type'];
		$dev_cost_amu = $_POST['dev_cost_amu'];
		$dev_cost_per = $_POST['dev_cost_per'];
		if (isset($srl)) {
			foreach ($srl as $i => $serial) {
				$dev_cost_type1 = $dev_cost_type[$i];
				$dev_cost_amu1 = $dev_cost_amu[$i];
				$dev_cost_per1 = $dev_cost_per[$i];
				$val_dev.="('$serial','$bom_no','$apex_sales_part','$section_dev','$dev_cost_type1','$dev_cost_amu1','$dev_cost_per1','$season_code','$season_year','$entry_date','$user_id'),";
			}
			$val_dev = rtrim($val_dev, ',');
			$qry_dev = "INSERT INTO tbl_cost_bom_ext	([slr],[bom_no],[apex_sales_part],[section],[cost_element_type],[cost_of_element],[cost_percent],[season_code],[season_year],[create_date],[user_id]) VALUES $val_dev";
			odbc_exec($conn_db, $qry_dev);
		}
	}
	if (!odbc_error()) {
		odbc_commit($conn_db);
		?>
			<script language="javascript">alert("Cost Update Successfully");</script>
		<?php
	} else {
		odbc_rollback($conn_db);
	}
	odbc_close($conn_db);
	pre_cost_calc_edit_result();
}

/**
 * Pre_Cost Calculation Edit Update End.
 */





/**
 * Created By Shah Mojjammal
 * Date : 21-05-2018
 * Pre_Cost Calculation Entry Form.
 */
function calculate_spec_met($bom_id) {
$user_id = $_SESSION['SESS_MEMBER_ID'];
require("admin/connection.php");
$sql = "SELECT bm.[bom_no]
	  ,bm.[apex_sales_part]
	  ,bm.[last]
      ,al.[status]
      ,si.[season]
      ,si.[season_year]
	  ,si.[sample_order_id]
      ,si.[sample_order_no]
      ,si.[pd]
      ,si.[sample_status]
      ,si.[approval]
      ,si.[agent_responsable]
      ,si.[remarks]
      ,si.[sample_type]
      ,si.[bom_status]
      ,si.[release_status]
      ,si.[article_order_type]
      ,si.[request_date]
      ,si.[group_no]
FROM [tbl_bom_master] bm
LEFT OUTER JOIN tbl_article_last al ON bm.apex_sales_part = al.apex_sales_part
LEFT OUTER JOIN tbl_sample_info si ON si.apex_sales_part = al.apex_sales_part AND bm.bom_no = si.BOM_no
WHERE bm.[status_of_bom] != 'Partially Complete' AND bm.bom_no = '$bom_id' ORDER BY si.[sample_order_no] ASC";


 $sql = "SELECT bm.[bom_no]
	  ,bm.[apex_sales_part]
	  ,bm.[last]
      ,al.[status]
      ,si.[season]
      ,si.[season_year]
	  ,0 [sample_order_id]
      ,si.[sample_order_no]
      ,si.[pd]
      ,si.[sample_status]
      ,si.[approval]
      ,si.[agent_responsable]
      ,si.[remarks]
      ,si.[sample_type]
      ,si.[bom_status]
      ,si.[release_status]
      ,si.[article_order_type]
      ,si.[request_date]
      ,si.[group_no]
FROM [tbl_bom_master] bm
LEFT OUTER JOIN tbl_article_last al ON bm.apex_sales_part = al.apex_sales_part
LEFT OUTER JOIN View_oms_ild_sample_info si ON bm.bom_no = si.BOM_no
WHERE  bm.bom_no = '$bom_id' ORDER BY si.[sample_order_no] ASC";
$rs = odbc_exec($conn_db, $sql);
while (odbc_fetch_row($rs)) {
	$sample_order_id = odbc_result($rs, 'sample_order_id');
	$sample_order_no = odbc_result($rs, 'sample_order_no');
	$apex_sales_part = odbc_result($rs, "apex_sales_part");
	$last = odbc_result($rs, "last");
	$release_status = odbc_result($rs, "release_status");
	$agent_responsable = odbc_result($rs, "agent_responsable");
	$sample_status = odbc_result($rs, 'sample_status');
	$bom_no = odbc_result($rs, 'bom_no');
	$season = odbc_result($rs, 'season');
	$season_year = odbc_result($rs, 'season_year');
	$sample_type = odbc_result($rs, 'sample_type');
	$request_date = date('Y-m-d', strtotime(odbc_result($rs, 'request_date')));
	if ($request_date == '1970-01-01') {
		$request_date = '';
	}
	$remarks = odbc_result($rs, 'remarks');
	$picture = ReturnFieldValue("tbl_bom_img_path", "bom_no='$bom_no' AND field_name = 'SHOE'", "file_name");
	$valid = odbc_result($rs, 'status');
	//$prod_family_code = mb_substr($apex_sales_part, 0, 2);
	$prod_family_code=ReturnFieldValueIFS("ifsapp.INVENTORY_PART ip, ifsapp.INVENTORY_PRODUCT_FAMILY IPF","ip.PART_PRODUCT_FAMILY= IPF.PART_PRODUCT_FAMILY
AND  contract='UNIT1' AND part_no='$apex_sales_part'","IP.PART_PRODUCT_FAMILY");	
	if ($prod_family_code == ""){
		$prod_family_code = mb_substr($apex_sales_part, 0, 2);
	}
	$product_family = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code LIKE ('$prod_family_code%')", "prod_family_desc");
	
	
}
?>
<form method="POST" action="cost_home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="costing_form" id="costing_form" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
<div class="sidebar">
<ul>				
<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
<button type="submit" id="submit" value="Save"><li><a id="save"><img alt="" src="images/save.png" title="Save"></a></li></button>
<li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
</ul>
</div>
<div class="main-area">
<div class="table-content">
<div class="headerbar">
<div style="padding:1px;"><h4><?php echo mb_strtoupper($sample_type); ?> MATERIAL COST INFORMATION MANAGE</h4></div>
</div>		
<input type="hidden" name="sql" id="spec_material_cost_submit" value="spec_material_cost_submit">
<input type="hidden" name="sample_order_id" value="<?php echo $sample_order_id; ?>">
<input type="hidden" name="sample_order_no" value="<?php echo $sample_order_no; ?>">
<input type="hidden" name="bom_no" value="<?php echo $bom_no; ?>">
<input type="hidden" name="bom_picture" value="<?php echo $picture; ?>">
<input type="hidden" name="season_code" value="<?php echo $season; ?>">
<input type="hidden" name="season_year" value="<?php echo $season_year; ?>">
<input type="hidden" name="action" value="Save">
<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
<div class="row">
<div class="span4">
<div class="widget">
<div class="widget-title">
<h5 class="col-sm-12" style="padding-left: 0; padding-right:0">MATERIAL COST CALCULATION FOR SPEC ID : <?php echo $bom_id; ?></h5>
<div class="text-left">
<span class="label label-warning">SAMPLE ORDER NO : <?php echo $sample_order_no; ?></span>
</div>
</div>
<div class="padded">
<div class="row">
<div class="col-sm-12 col-md-12">
<div class="thumbnail">
<table>
<tr>
<td><span class="label label-primary">Apex sales part :</span></td>
<td>&nbsp;</td>
<td><?php echo $apex_sales_part; ?></td>
</tr>
<tr>
<td><span class="label label-primary">Last :</span></td>
<td>&nbsp;</td>
<td><?php echo $last; ?></td>
</tr>
<tr>
<td><span class="label label-primary">Product Family :</span></td>
<td>&nbsp;</td>
<td><?php echo $product_family; ?></td>
</tr>
<tr>
<td><span class="label label-primary">Sample Status :</span></td>
<td>&nbsp;</td>
<td><?php echo $sample_status; ?></td>
</tr>
<tr>
<td><span class="label label-primary">Release Status :</span></td>
<td>&nbsp;</td>
<td><?php echo $release_status; ?></td>
</tr>
<tr>
<td><span class="label label-primary">Agent Responsable :</span></td>
<td>&nbsp;</td>
<td><?php echo $agent_responsable; ?></select>
</td>
</tr>
</table>
</div>
</div>
<div class="col-sm-2 col-md-12">
<div class="thumbnail">
<table>
<tr>
<th><span class="label label-primary">Sample Season :</span></th>
<td>&nbsp;</td>
<td>
<?php echo $season.$season_year; ?>
</td>
</tr>
<tr>
<th><span class="label label-primary">Request Date :</span></th>
<td>&nbsp;</td>
<td><?php echo $request_date; ?></td>
</tr>
</table>
</div>
</div>
<div class="col-sm-12 col-md-12">
<div class="thumbnail">
<table>							
<tr>
<td>
<div class="sample_img_upload" style="float: left;">
	<span class="label label-primary">Picture :</span>
	<?php if ($picture != '') echo "<img width='200' src='bom_img/" . $picture . "'/>"; ?>
</div>
</td>
</tr>
</table>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="span9">
<div class="widget">
<div class="widget-title">Sample Order Material Pre Cost Calculate</div>
<div class="padded">				
<?php
$query = "SELECT
 b.[apex_sales_part]
,b.[ELEMENT_ID]
,b.[ELEMENT_SECTION]
,b.[ELEMENT_CODE]
,b.[ELEMENT]
,(case when b.[MATERIAL]=n.PART_NO then  n.ifs_part else b.MATERIAL end) MATERIAL
,b.[MATERIALDESC]
,b.[UOM]
,b.[QUANTITY]
,b.[RATE]
,b.[OP_NO]
,b.[position]
,b.[finish_type]
,b.[stampa_code]
,b.[bom_group]
,n.ifs_part mapped_ifs_part
FROM tbl_bom b
left outer join tbl_mdl_new_material n on b.MATERIAL=n.PART_NO
left outer join tbl_element_section es on es.element_section=b.ELEMENT_SECTION
 WHERE bom_no = $bom_no
order by es.code, ELEMENT_ID asc
";
//ORDER BY MATERIAL, QUANTITY ASC

$rs_dtls = odbc_exec($conn_db, $query);
$total = 0;


$element_section_c="";

if (odbc_num_rows($rs_dtls) > 0) {
echo '<table id="sample_material" class="table-bordered "><thead>
<tr>
<th width="212px">Element</th>
<th width="212px">Material</th>
<th colspan="2" width="212px">Material Desc</th>
<th width="80px">UoM</th>
<th width="95px">Quantity</th>
<th width="83px">Rate/UoM</th>
<th width="83px">Cost (USD)</th>
</tr></thead>';
while (odbc_fetch_row($rs_dtls)) {
$sl = odbc_result($rs_dtls, 'ELEMENT_ID');
$apex_sales_part = odbc_result($rs_dtls, 'apex_sales_part');
$element_sec = odbc_result($rs_dtls, 'ELEMENT_SECTION');
$element = odbc_result($rs_dtls, 'ELEMENT');
$material = odbc_result($rs_dtls, 'MATERIAL');
$material_desc = odbc_result($rs_dtls, 'MATERIALDESC');
$op_no = odbc_result($rs_dtls, 'OP_NO');
$um = odbc_result($rs_dtls, 'UOM');
$qty = odbc_result($rs_dtls, 'QUANTITY');
//$qty_val = round($qty * 10000)/10000;
$qty_val = number_format((float)$qty, 4, '.', '');
$rate = number_format((float)odbc_result($rs_dtls, 'RATE'), 4, '.', '');
//$prod_family_code = mb_substr($apex_sales_part, 0, 2);

$mapped_ifs_part = odbc_result($rs_dtls, 'mapped_ifs_part');


$sty="";
if($mapped_ifs_part=="")
$sty=' class="alert alert-info"';


$prod_family_code=ReturnFieldValueIFS("ifsapp.INVENTORY_PART ip, ifsapp.INVENTORY_PRODUCT_FAMILY IPF","ip.PART_PRODUCT_FAMILY= IPF.PART_PRODUCT_FAMILY
AND  contract='UNIT1' AND part_no='$apex_sales_part'","IP.PART_PRODUCT_FAMILY");
if ($prod_family_code == ""){
	$prod_family_code = mb_substr($apex_sales_part, 0, 2);
	$product_family = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code LIKE ('$prod_family_code%')", "prod_family_desc");
}

$rate_euro = "";
if($rate==0 || $rate==0.0000){
//$rate = ReturnFieldValueIFS("ifsapp.INVENTORY_PART_CONFIG", "PART_NO='$material'", "LATEST_PURCHASE_PRICE");
//$rate = ReturnFieldValueIFS("ifsapp.INVENTORY_PART_CONFIG", "PART_NO='$material' AND CONTRACT='UNIT2'", "ESTIMATED_MATERIAL_COST");
$rate = ReturnFieldValue("tbl_cost_material_price", "material_code='$material' AND season_code='$season' AND season_year='$season_year'", "mat_unit_price");
$rate_euro = ReturnFieldValue("tbl_cost_currency_rate", "season='$season' AND season_year='$season_year' AND status = 1", "euro_value");
}
$rate_val = number_format((float)$rate, 4, '.', '');
$cost_val = number_format((float)($qty_val * $rate_val), 4, '.', '');
$total += $cost_val;

$rate_val_euro = number_format((float)$rate_euro, 4, '.', '');
$cost_val_euro = number_format((float)($qty_val * $rate_val_euro), 4, '.', '');
$bom_mat_cost = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "bom_mat_cost");

$overhead_cost = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "overhead_cost");
if ($overhead_cost == ''){
	$ovhead_cost = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='$prod_family_code' AND season_code = '$season' AND season_year = '$season_year'", "over_head_cost");
	$overhead_cost = number_format((float)$ovhead_cost, 4, '.', '');
}

/* $forwording_cost = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "forwording_cost");
if ($forwording_cost == ''){
	$for_cost = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='$prod_family_code' AND season_code = '$season' AND season_year = '$season_year'", "forwording_cost");
	$forwording_cost = number_format((float)$for_cost, 4, '.', '');
} */

$packing_cost = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='$prod_family_code' AND season_code = '$season' AND season_year = '$season_year'", "packing_cost");
$packing_costs = number_format((float)$packing_cost, 4, '.', '');

$intlin_mat_cost = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "int_lin_mat_cost");
if ($intlin_mat_cost == ''){
	$intlin_mat_cost = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='$prod_family_code' AND season_code = '$season' AND season_year = '$season_year'", "inter_mate_cost");
}

//$com_met_cost = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "com_met_cost");
//if ($com_met_cost == ''){
	$commet_cost = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='$prod_family_code' AND season_code = '$season' AND season_year = '$season_year'", "comm_mate_cost");
	$com_met_cost = number_format((float)$commet_cost, 4, '.', '');
//}

$forwording_cost = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "forwording_cost");
if ($forwording_cost == ''){
	$forwor_cost = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='$prod_family_code' AND season_code = '$season' AND season_year = '$season_year'", "forwording_cost");
	$forwording_cost = number_format((float)$forwor_cost, 4, '.', '');
}

$estrej_perc = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='$prod_family_code' AND season_code = '$season' AND season_year = '$season_year'", "estim_reject_perc");
$est_rej_total = ($total+$packing_costs+$com_met_cost)*($estrej_perc/100);

$royalty_total = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "royalty_total");
if ($royalty_total == ''){
	$royalty_per = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='$prod_family_code' AND season_code = '$season' AND season_year = '$season_year'", "royalty_percent");
	$royalty_total = 0;
} else {
	$royalty_per = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "royalty_per");
}

$ncd_total = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "ncd_total");
if ($ncd_total == ''){
	$ncd_percen = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='$prod_family_code' AND season_code = '$season' AND season_year = '$season_year'", "ncd_percent");
	$ncd_total = 0;
} else {
	$ncd_percen = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "ncd_per");
}

$tar_mrpmar_tot = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "tar_mrp_mar_total");
if ($tar_mrpmar_tot == ''){
	$tar_mrpmar_per = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='$prod_family_code' AND season_code = '$season' AND season_year = '$season_year'", "ter_mrp_mergin_perc");
	$tar_mrpmar_tot = 0;
} else {
	$tar_mrpmar_per = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "tar_mrp_mar_per");
}

$dev_cost_total = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "dev_cost_total");
if ($dev_cost_total == ''){
	$dev_cost_total = 0;
}


$job_work_total = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "job_work_total");
if ($job_work_total == ''){
	$job_work_total = 0;
}

$grand_total = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "bom_total_cost");
if ($grand_total == ''){
	$grand_total = $total+$com_met_cost+$packing_costs+$est_rej_total+$overhead_cost+$forwording_cost+$dev_cost_total+$job_work_total;
}

//$target_mrp = ReturnFieldValue("tbl_sample_info", "bom_no='$bom_no'", "target_mrp");
//$target_mrp = $grand_total+500;
//$gross_margin = number_format((float)((($target_mrp-$grand_total)/$target_mrp)*100), 4, '.', '');


echo'<tbody>';
if(trim($element_sec)!=trim($element_section_c))
echo'<tr><td colspan=8 style="background-color:#DAF7A6;"><strong>'.$element_sec.'</strong></td></tr>';
$element_section_c=$element_sec;

echo'<tr '.$sty.'>';
echo '<td><input type="hidden" name="sl[]" value="'.$sl.'"/><input type="hidden" name="element_sec[]" value="'.$element_sec.'"/><input type="hidden" name="element[]" value="'.$element.'"/>'.$element.'</td>';
echo '<td><input type="hidden" class="input-medium" name="material[]" value="'.$material.'"/>'.$material.'</td>';
echo '<td colspan="2"><input type="hidden" class="input-medium" name="material_desc[]" value="'.$material_desc.'"/>'.$material_desc.'</td>';
echo '<td><input type="hidden" style="width:50px;" name="um[]" value="'.$um.'"/>'.$um.'</td>';
echo '<td><input type="hidden" style="width:80px;" name="qty[]" class="qty_val" value="'.$qty_val.'"/>'.$qty_val.'</td>';
echo '<td><input type="text" style="width:80px;" name="rate[]"  class="rate_val" value="'.$rate_val.'"/></td>';
echo '<td><input type="text" style="width:80px;" class="costing" name="costing[]" value="'.number_format((float)$cost_val, 4, '.', '').'"/><input type="hidden" style="width:50px;" name="costing_euro[]" value="'.number_format((float)$cost_val_euro, 2, '.', '').'"/></td>';
echo'</tr>';
}

echo'<tr>';
echo '<td colspan="7"><strong>DIRECT MATERIAL COST : </strong></td>';
echo '<td><input type="text" style="width:80px;" name="totalcost" class="totalcost" value="'.number_format((float)$total, 4, '.', '').'" readonly="readonly" /></td>';
echo'</tr>';
echo'<tr>';
echo '<td colspan="7"><strong>PACKING COST : </strong></td>';
echo '<td><input type="text" style="width:80px;" class="packing_cost" name="packing_cost" id="packing_cost" value="'.number_format((float)$packing_costs, 4, '.', '').'" readonly="readonly"/></td>';
echo'</tr>';
?>
<tr>
<td colspan="4" style="width:67%;"><strong>COMMON MATERIALS COST : </strong></td>
<td style="width:5%;"><input type="text" style="width:50px;" class="amu cmc" name="com_met_cost_amu" id="job_work_amu" value="<?php echo number_format((float)$com_met_cost, 4, '.', ''); ?>" readonly="readonly"/></td>
<td style="width:10%;" colspan="2"><input type="hidden" style="width:50px;" class="per" name="com_met_cost_per" id="job_work_per" /></td>
<td><input type="text" style="width:80px;" name="com_met_cost" id="com_met_cost" value="<?php echo number_format((float)$com_met_cost, 4, '.', ''); ?>" readonly="readonly"/></td>
</tr>
<tr>
<td colspan="7" style="width:67%;"><strong>SUB TOTAL : MATERIALS COST : </strong></td>
<td><input type="text" style="width:80px;" name="sub_tot_met_cost" id="sub_tot_met_cost" value="<?php echo number_format((float)($total+$com_met_cost+$packing_costs), 4, '.', ''); ?>" readonly="readonly"/></td>
</tr>
<?php
echo'<tr>';
echo '<td colspan="4" style="width:67%;"><strong>ESTIMATED REJECTION % : </strong></td>';
echo '<td style="width:5%;"><input type="text" style="width:50px;" class="amu erc" name="est_rej_cost_amu" id="est_rej_cost_amu" value="'.number_format((float)$estrej_perc, 4, '.', '').'" readonly="readonly"/></td>';
echo '<td style="width:10%;" colspan="2"><input type="hidden" class="per" name="est_rej_cost_per" id="est_rej_cost_per" /><input type="hidden" class="royal_per" name="royal_per" id="royal_per" value="'.number_format((float)$royalty_per, 4, '.', '').'" /><input type="hidden" class="ncd_percen" name="ncd_percen" id="ncd_percen" value="'.number_format((float)$ncd_percen, 4, '.', '').'" /><input type="hidden" class="tar_mrpmar_per" name="tar_mrpmar_per" id="tar_mrpmar_per" value="'.number_format((float)$tar_mrpmar_per, 4, '.', '').'" /><input type="hidden" class="intlin_mat_cost" name="intlin_mat_cost" id="intlin_mat_cost" value="'.number_format((float)$intlin_mat_cost, 4, '.', '').'" /><input type="hidden" class="forwording_cost" name="forwording_cost" id="forwording_cost" value="'.number_format((float)$forwording_cost, 4, '.', '').'" /></td>';
echo '<td><input type="text" style="width:80px;" name="est_rej_cost_total" id="est_rej_cost_total" value="'.number_format((float)$est_rej_total, 4, '.', '').'" readonly="readonly"/></td>';
echo'</tr>';
echo'<tr>';
echo '<td colspan="7"><strong>TOTAL MATERIAL COST : </strong></td>';
echo '<td><input type="text" style="width:80px;" name="mat_cost_total" id="mat_cost_total" value="'.number_format((float)($total+$com_met_cost+$packing_costs+$est_rej_total), 4, '.', '').'" readonly="readonly"/></td>';
echo'</tr>';
//echo'<tr>';
//echo '<td colspan="7"><strong>ARTICLE FACTORY COST : </strong></td>';
//echo '<td><input type="text" style="width:80px;" name="grand_total" id="grand_total" value="'.number_format((float)$grand_total, 4, '.', '').'" readonly="readonly"/></td>';
//echo'</tr>';
echo'<tr>';
echo '<td colspan="7"><strong>DIRECT LABOUR & FACTORY OVERHEAD : </strong></td>';
echo '<td><input type="text" style="width:80px;" name="over_head_cost" id="over_head_cost" value="'.number_format((float)$overhead_cost, 4, '.', '').'" readonly="readonly"/></td>';
echo'</tr>';
?>
<tr>
<td colspan="7" style="padding: 0px;">
<table width="100%">
<tr>
<td style="width: 20%;" valign="top"><input type="hidden" name="job_work_section" value="JOB WORK"><strong>JOB WORK : </strong></td>
<td style="width: 80%;"><table id="spec_job_work_cost" class="table-bordered" width="100%">
<thead>
<tr>
<th>SL</th>
<th>COST TYPE</th>
<th>AMOUNT</th>
<th>%</th>
<th><a href="#" id="cmd_add_row_job_work"><i class="fa fa-plus-square-o"></i> Add Row</a></th>
</tr> 
</thead>
<tbody>
<?php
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
FROM tbl_cost_bom_ext WHERE bom_no = '".$bom_no."' AND section = 'JOB WORK'";
$rs_dtls = odbc_exec($conn_db, $query);
if (odbc_num_rows($rs_dtls) > 0) {
while (odbc_fetch_row($rs_dtls)) {
$slr = odbc_result($rs_dtls, 'slr');
$cost_element_type = odbc_result($rs_dtls, 'cost_element_type');
$cost_of_element = odbc_result($rs_dtls, 'cost_of_element');
$cost_percent = odbc_result($rs_dtls, 'cost_percent');
?>
<tr>
<td style="width:8%;"><input type="hidden" name="job_work_slr[]" value="<?php echo $slr; ?>"><span class="label"><?php echo $slr; ?></span></td>
<td style="width:60%;">
<select name="job_work_type[]" class="input-large" id="job_work_type" style="width:100%;">
<option value=""></option>
<option value="Moccasin Cost" <?php if ($cost_element_type == "Moccasin Cost") echo "Selected"; ?>>Moccasin Cost</option>
<option value="Laser Cut" <?php if ($cost_element_type == "Laser Cut") echo "Selected"; ?>>Laser Cut</option>
<option value="Embroidery" <?php if ($cost_element_type == "Embroidery") echo "Selected"; ?>>Embroidery</option>
<option value="Thong Screen Print" <?php if ($cost_element_type == "Thong Screen Print") echo "Selected"; ?>>Thong Screen Print</option>
<option value="Lamination Cost" <?php if ($cost_element_type == "Lamination Cost") echo "Selected"; ?>>Lamination Cost</option>
<option value="Outsourc Job Work Cost" <?php if ($cost_element_type == "Outsourc Job Work Cost") echo "Selected"; ?>>Outsourc Job Work Cost</option>
<option value="Toe Puff and Back Counter Job Work" <?php if ($cost_element_type == "Toe Puff and Back Counter Job Work") echo "Selected"; ?>>Toe Puff and Back Counter Job Work</option>
<option value="Insole Job Work" <?php if ($cost_element_type == "Insole Job Work") echo "Selected"; ?>>Insole Job Work</option>
</select>
</td>
<td style="width:10%;"><input type="text" style="text-transform:uppercase;width:50px;" id="job_work_amu" class="input-small amu job_work" name="job_work_amu[]"  value="<?php echo $cost_of_element; ?>"/></td>
<td style="width:10%;"><input type="text" style="text-transform:uppercase;width:50px;" id="job_work_per" class="input-small per" name="job_work_per[]" value="<?php echo $cost_percent; ?>" readonly /></td>
<td style="width:12%;">&nbsp;</td>
</tr>
<?php }
} else { ?>
<tr>
<td style="width:8%;"><input type="hidden" name="job_work_slr[]" value="1"><span class="label">1</span></td>
<td style="width:60%;">
<select name="job_work_type[]" class="input-large" id="job_work_type" style="width:100%;">
<option value=""></option>
<option value="Moccasin Cost">Moccasin Cost</option>
<option value="Laser Cut">Laser Cut</option>
<option value="Embroidery">Embroidery</option>
<option value="Thong Screen Print">Thong Screen Print</option>
<option value="Lamination Cost">Lamination Cost</option>
<option value="Outsourc Job Work Cost">Outsourc Job Work Cost</option>
<option value="Toe Puff and Back Counter Job Work">Toe Puff and Back Counter Job Work</option>
<option value="Insole Job Work">Insole Job Work</option>
</select>
</td>
<td style="width:10%;"><input type="text" style="text-transform:uppercase;width:50px;" id="job_work_amu" class="input-small amu job_work" name="job_work_amu[]"  value="0"/></td>
<td style="width:10%;"><input type="text" style="text-transform:uppercase;width:50px;" id="job_work_per" class="input-small per" name="job_work_per[]"  value="0" readonly /></td>
<td style="width:12%;">&nbsp;</td>
</tr>
<?php } ?>
</tbody>
</table></td>
</tr>
</table>
</td>
<td valign="top"><input type="text" style="text-transform:uppercase;width:80px;" name="job_work_total" id="job_work_total" value="<?php echo number_format((float)$job_work_total, 4, '.', ''); ?>" readonly="readonly"/></td>
</tr>
<tr>
<td colspan="7" style="padding: 0px;">
<table width="100%">
<tr>
<td style="width: 20%;" valign="top"><input type="hidden" name="dev_section" value="DEVELOPMENT COST"><strong>DEVELOPMENT COST : </strong></td>
<td style="width: 80%;"><table id="spec_dev_cost" class="table-bordered" width="100%">
<thead>
<tr>
<th>SL</th>
<th>COST TYPE</th>
<th>AMOUNT</th>
<th>%</th>
<th><a href="#" id="cmd_add_row_dev_cost"><i class="fa fa-plus-square-o"></i> Add Row</a></th>
</tr> 
</thead>
<tbody>
<?php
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
FROM tbl_cost_bom_ext WHERE bom_no = '".$bom_id."' AND section = 'DEVELOPMENT COST'";
$rs_dtls = odbc_exec($conn_db, $query);
if (odbc_num_rows($rs_dtls) > 0) {
while (odbc_fetch_row($rs_dtls)) {
$slr = odbc_result($rs_dtls, 'slr');
$cost_element_type = odbc_result($rs_dtls, 'cost_element_type');
$cost_of_element = odbc_result($rs_dtls, 'cost_of_element');
$cost_percent = odbc_result($rs_dtls, 'cost_percent');
?>
<tr>
<td style="width:8%;"><input type="hidden" name="dev_cost_slr[]" value="<?php echo $slr; ?>"><span class="label"><?php echo $slr; ?></span></td>
<td style="width:60%;">
<select name="dev_cost_type[]" class="input-large" id="dev_cost_type" style="width:100%;">
<option></option>
<option value="Knife Cost" <?php if ($cost_element_type == "Knife Cost") echo "Selected"; ?>>Knife Cost</option>
<option value="Last Cost" <?php if ($cost_element_type == "Last Cost") echo "Selected"; ?>>Last Cost</option>
<option value="Mould Cost" <?php if ($cost_element_type == "Mould Cost") echo "Selected"; ?>>Mould Cost</option>
<option value="Heavy Mould Cost" <?php if ($cost_element_type == "Heavy Mould Cost") echo "Selected"; ?>>Heavy Mould Cost</option>
<option value="Development Cost" <?php if ($cost_element_type == "Development Cost") echo "Selected"; ?>>Development Cost</option>
</select>
</td>
<td style="width:10%;"><input type="text" class="input-small amu dev_cost" name="dev_cost_amu[]" style="text-transform:uppercase;width:50px;" value="<?php echo $cost_of_element; ?>"/></td>
<td style="width:10%;"><input type="text" class="input-small per" name="dev_cost_per[]" style="text-transform:uppercase;width:50px;" value="<?php echo $cost_percent; ?>" readonly /></td>
<td style="width:12%;">&nbsp;</td>
</tr>
<?php }
} else { ?>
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
<td style="width:10%;"><input type="text" class="input-small per" name="dev_cost_per[]" style="text-transform:uppercase;width:50px;" value="0.0000" readonly /></td>
<td style="width:12%;">&nbsp;</td>
</tr>
<?php } ?>
</tbody>
</table></td>
</tr>
</table>
</td>
<td valign="top"><input type="text" style="width:80px;" name="dev_cost" id="dev_cost" value="<?php echo number_format((float)$dev_cost_total, 4, '.', ''); ?>" readonly="readonly"/><input type="hidden" name="gross_margin" id="gross_margin" value="0.0000"/></td>
</tr>

<tr>
<td colspan="7"><strong>FORWORDING COST : </strong></td>
<td><input type="text" style="width:80px;" name="forwording_cost" id="forwording_cost" value="<?php echo number_format((float)$forwording_cost, 4, '.', ''); ?>" readonly="readonly"/></td>
</tr>



<?php
echo'<tr>';
echo '<td colspan="7"><strong>ARTICLE FACTORY COST : </strong></td>';
echo '<td><input type="text" style="width:80px;" name="grand_total" id="grand_total" value="'.number_format((float)$grand_total, 4, '.', '').'" readonly="readonly"/></td>';
echo'</tr>';
echo'<tr>';
echo '<td colspan="7"></td>';
echo '<td><input type="button" class="btn btn-success btn-lg" id="AllCalcu" value="CALCULATE"/></td>';
echo'</tr>';
//echo'<tr>';
//echo '<td colspan="7"><strong>GROSS MARGIN % : </strong></td>';
//echo '<td><input type="text" style="width:80px;" name="gross_margin" id="gross_margin" value="'.number_format((float)$gross_margin, 4, '.', '').'" readonly="readonly"/></td>';
//echo'</tr>';
} else {
echo '<table id="sample_material" class="table-bordered "><thead>
<tr>
<th>SL</th>
<th>Element</th>
<th class="label">Material</th>
<th class="label">Color</th>
<th><span class="label">UoM</span></th>
<th><a href="#" id="cmd_add_row_syn_edit">Add Row</a></th>
</tr></thead><tbody>';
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
var rowid = 1;
var row_id = 1;

$(document).on("change", ".rate_val", function() {
	var rate_val= $(this).val();
	var rate= parseFloat(rate_val);
	var qty_val= $(this).closest("tr").find(".qty_val").val();
	var qty= parseFloat(qty_val);
	var costing=rate*qty;
	$(this).closest("tr").find(".costing").val(costing);
	est_rej_cost();
	g_total();
});

$(document).on("change", ".costing", function() {
	est_rej_cost();
	g_total();
});

$(document).on("change", "#over_head_cost", function() {
	est_rej_cost();
	g_total();
});

$(document).on("change", "#packing_cost", function() {
	//job_work_total();
	//dev_cost_total();
	//est_rej_cost();
	//g_total();
});

$(document).on("change", ".amu", function() {
	$.when( percent_calc() ).done(function() {
		$.when(cmc_cost_total()).done(function(){
			$.when(est_rej_cost()).done(function(){
				$.when(dev_cost_total()).done(function(){
					job_work_total();
				});
			});
		});
	});
});

$(document).on("change", ".per", function() {
	$.when( amount_calc() ).done(function() {
		$.when(cmc_cost_total()).done(function(){
			$.when(est_rej_cost()).done(function(){
				$.when(dev_cost_total()).done(function(){
					job_work_total();
				});
			});
		});
	});
});

function percent_calc(){
	$(".amu").each(function(){
		var amu= $(this).val();
		var totalcost= $(".totalcost").val();
		var per= parseFloat((amu/totalcost)*100).toFixed(4);
		$(this).closest("tr").find(".per").val(per);
	});
}

function amount_calc(){
	$(".per").each(function(){
		var per= $(this).val();
		var totalcost= $(".totalcost").val();
		var amount_calc= parseFloat((per*totalcost)/100).toFixed(4);
		$(this).closest("tr").find(".amu").val(amount_calc);
	});
}

function job_work_total(){
	var j_total=0;
	$(".job_work").each(function(){
		j_total+=parseFloat($(this).val());
	})
	j_total = parseFloat(j_total).toFixed(4);
	$("#job_work_total").val(j_total);
	g_total();
}
// 
function dev_cost_total(){
	var d_total=0;
	$(".dev_cost").each(function(){
		d_total+=parseFloat($(this).val());
	})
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
//est_rej_cost_amu//amu erc
function est_rej_cost(){
	var est_total=0;
	var est_val_cal=0;
	var all_mat_cost = $(".totalcost").val();
	all_mat_cost = parseFloat(all_mat_cost);
	var all_pack_cost = $(".packing_cost").val();
	all_pack_cost = parseFloat(all_pack_cost);
	var com_mat_cost = $(".cmc").val();
	com_mat_cost = parseFloat(com_mat_cost);
	$(".erc").each(function(){
		est_total+=parseFloat($(this).val());
	})
	est_val_cal = (all_mat_cost+all_pack_cost+com_mat_cost)*(est_total/100);
	est_val_cal = parseFloat(est_val_cal).toFixed(4);
	$("#est_rej_cost_total").val(est_val_cal);
	g_total();
}
// G.Total Cost Cal
function g_total(){
	var p = $("#packing_cost").val();
	p = parseFloat(p);
	var sum = 0;
	var matsum = 0;
	//var tmrp = $(this).closest("tr").find(".target_mrp").val();
	//var tmrp = $("#target_mrp").val();
	//var a= parseFloat(tmrp);
	$(".costing").each(function(){
		matsum += +$(this).val();
		//sum = matsum + p;
		sum = matsum;
		sum = parseFloat(sum).toFixed(4);
	});
	$(".totalcost").val(sum);
	var x = $(".totalcost").val();
	x = parseFloat(x);
	var y = $("#over_head_cost").val();
	y = parseFloat(y);
	var c= $("#com_met_cost").val();
	c=parseFloat(c);
	var e= $("#est_rej_cost_total").val();
	e=parseFloat(e);
	var d= $("#dev_cost").val();
	d=parseFloat(d);
	var j= $("#job_work_total").val();
	j=parseFloat(j);
	var k= $("#packing_cost").val();
	k=parseFloat(k);
	var m= $("#forwording_cost").val();
	m=parseFloat(m);
	var z = x + y + c + d + j + e + k+m;
	z = parseFloat(z).toFixed(4);
	//var sm = parseFloat(((a-z)/a)*100).toFixed(4);
	$("#grand_total").val(z);
	//$("#gross_margin").val(sm);
}

$('#AllCalcu').click(function(){
	percent_calc();
	amount_calc();
	job_work_total();
	dev_cost_total();
	cmc_cost_total();
	est_rej_cost();
	g_total();
});

//mojjammal
$('#cmd_add_row_job_work').live('click', function () {
	var slVal = 1 + rowid;
	var newrow = '<tr id="rowadd'+rowid+'"><td><input type="hidden" name="job_work_slr[]" value="'+slVal+'"><span class="label">'+slVal+'</span></td><td><select name="job_work_type[]" id="job_work_type'+rowid+'" class="input-large" style="width:100%;" ><option value=""></option><option value="Moccasin Cost">Moccasin Cost</option><option value="Laser Cut">Laser Cut</option><option value="Embroidery">Embroidery</option><option value="Thong Screen Print">Thong Screen Print</option><option value="Lamination Cost">Lamination Cost</option><option value="Outsourc Job Work Cost">Outsourc Job Work Cost</option><option value="Toe Puff and Back Counter Job Work">Toe Puff and Back Counter Job Work</option><option value="Insole Job Work">Insole Job Work</option></select></td><td><input type="text" name="job_work_amu[]" class="amu job_work"  style="text-transform:uppercase;width:50px;" value="0"/></td><td><input type="text" name="job_work_per[]"  class="per" style="text-transform:uppercase;width:50px;" value="0" readonly /></td><td><a href="#" id="'+rowid+'" class="drop_up" name="drop_up"><i class="fa fa-trash-o fa-lg"></i> &nbsp;Remove</a></td></tr>';
	$("table#spec_job_work_cost tr:last").after(newrow);
	rowid++;
});

//mojjammal
$('#cmd_add_row_dev_cost').live('click', function () {
	var srlVal = 1 + row_id;
	var new_row = '<tr id="row_add'+row_id+'"><td><input type="hidden" name="dev_cost_slr[]" value="'+srlVal+'"><span class="label">'+srlVal+'</span></td><td><select name="dev_cost_type[]" id="dev_cost_type'+row_id+'" class="input-large" style="width:100%;" ><option></option><option value="Knife Cost">Knife Cost</option><option value="Last Cost">Last Cost</option><option value="Mould Cost">Mould Cost</option><option value="Heavy Mould Cost">Heavy Mould Cost</option><option value="Development Cost">Development Cost</option></select></td><td><input type="text" name="dev_cost_amu[]" class="amu dev_cost"  style="text-transform:uppercase;width:50px;" value="0"/></td><td><input type="text" name="dev_cost_per[]" class="per "  style="text-transform:uppercase;width:50px;" value="0" readonly /></td><td><a href="#" id="'+row_id+'" class="drop_dn" name="drop_dn"><i class="fa fa-trash-o fa-lg"></i> &nbsp;Remove</a></td></tr>';
	$("table#spec_dev_cost tr:last").after(new_row);
	row_id++;
});

$('.drop_up').live('click', function () {
	var id = $(this).attr('id');
	var r = confirm("Do You Want To Remove This Row?");
	if (r == true) {
		var row = "#rowadd" + id;
		$(row).remove();
	}
});

$('.drop_dn').live('click', function () {
	var id = $(this).attr('id');
	var r = confirm("Do You Want To Remove This Row?");
	if (r == true) {
		var row = "#row_add" + id;
		$(row).remove();
	}
});
</script>
<?php
}

/**
 * Created By Shah Mojjammal
 * Date : 21-05-2018
 * Pre_Cost Calculation Save.
 */
function spec_material_cost_submit() {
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
	
	$sample_order_id = $_POST['sample_order_id'];
	$sample_order_no = $_POST['sample_order_no'];
	$bom_no = $_POST['bom_no'];
	$royalty_per = $_POST['royal_per'];
	$ncd_percen = $_POST['ncd_percen'];
	$tar_mrpmar_per = $_POST['tar_mrpmar_per'];
	$intlin_mat_cost = $_POST['intlin_mat_cost'];
	$forwording_cost = $_POST['forwording_cost'];
	$bom_picture = $_POST['bom_picture'];
	$season_code = $_POST['season_code'];
	$season_year = $_POST['season_year'];
	$val = '';
	$totalcost = '';
	$over_head_cost = '';
	$packing_cost = '';
	$job_work_total = '';
	$dev_cost_total = '';
	$com_met_cost = '';
	$est_rej_total = '';
	$est_rej_per_val = '';
	$grand_total = '';
	$bom_total_cost = '';
	$costing_euro = '';
	$sl = $_POST['sl'];
	
	$apex_sales_part = ReturnFieldValue("tbl_bom_master", "bom_no='$bom_no'", "apex_sales_part");
	$chk_bom_no = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "bom_no");
	$chk_bomno = ReturnFieldValue("tbl_cost_bom", "bom_no='$bom_no'", "bom_no");
	
	if ($chk_bomno != ""){
		
	} else {
		$sql_Mas = "INSERT INTO tbl_cost_bom ([BOM_NO],[APEX_SALES_PART],[LAST],[REVISION],[ALTERNATIVENO],[ELEMENT_ID],[ELEMENT_SECTION],[ELEMENT_CODE],[ELEMENT],[MATERIAL],[MATERIALDESC],[UOM],[QUANTITY],[CREATEDATE],[user_id],[RATE],[ref_no],[PART_NO_IFS],[DESCRIPTION_IFS],[UNIT_MEAS_IFS],[PART_UPDATE_BY],[position],[finish_type],[stampa_code],[bom_group],[OP_NO],[grade],[supp_code],[note],[pno]) SELECT [BOM_NO],[APEX_SALES_PART],[LAST],[REVISION],[ALTERNATIVENO],[ELEMENT_ID],[ELEMENT_SECTION],[ELEMENT_CODE],[ELEMENT],[MATERIAL],[MATERIALDESC],[UOM],[QUANTITY],[CREATEDATE],[user_id],[RATE],[ref_no],[PART_NO_IFS],[DESCRIPTION_IFS],[UNIT_MEAS_IFS],[PART_UPDATE_BY],[position],[finish_type],[stampa_code],[bom_group],[OP_NO],[grade],[supp_code],[note],[pno] FROM tbl_bom WHERE bom_no = '$bom_no'";
		odbc_exec($conn_db, $sql_Mas);
	}
	
	
	if (isset($sl)) {
		foreach ($sl as $i => $sl1) {
			$rate = $_POST['rate'][$i];
			$element_sec = $_POST['element_sec'][$i];
			$costing = $_POST['costing'][$i];
			$costing_euro = $_POST['costing_euro'][$i];
			
			$val.="UPDATE tbl_cost_bom SET RATE='$rate',cost_of_mat='$costing',euro_cost_of_mat='$costing_euro', season_code='$season_code', season_year='$season_year' WHERE bom_no='$bom_no' AND ELEMENT_ID='$sl1' AND ELEMENT_SECTION='$element_sec';";
			
			/* if ($chk_bomno != ""){
				$val.="UPDATE tbl_cost_bom SET RATE='$rate',cost_of_mat='$costing',euro_cost_of_mat='$costing_euro' WHERE bom_no='$bom_no' AND ELEMENT_ID='$sl1' AND ELEMENT_SECTION='$element_sec';";
			} else {
				$sql_Mas = "INSERT INTO tbl_cost_bom ([BOM_NO],[APEX_SALES_PART],[LAST],[REVISION],[ALTERNATIVENO],[ELEMENT_ID],[ELEMENT_SECTION],[ELEMENT_CODE],[ELEMENT],[MATERIAL],[MATERIALDESC],[UOM],[QUANTITY],[CREATEDATE],[user_id],[RATE],[ref_no],[PART_NO_IFS],[DESCRIPTION_IFS],[UNIT_MEAS_IFS],[PART_UPDATE_BY],[position],[finish_type],[stampa_code],[bom_group],[OP_NO],[grade],[supp_code],[note],[pno]) SELECT [BOM_NO],[APEX_SALES_PART],[LAST],[REVISION],[ALTERNATIVENO],[ELEMENT_ID],[ELEMENT_SECTION],[ELEMENT_CODE],[ELEMENT],[MATERIAL],[MATERIALDESC],[UOM],[QUANTITY],[CREATEDATE],[user_id],[RATE],[ref_no],[PART_NO_IFS],[DESCRIPTION_IFS],[UNIT_MEAS_IFS],[PART_UPDATE_BY],[position],[finish_type],[stampa_code],[bom_group],[OP_NO],[grade],[supp_code],[note],[pno] FROM tbl_bom WHERE bom_no = '$bom_no'";
				
				
				$val.="UPDATE tbl_cost_bom SET RATE='$rate',cost_of_mat='$costing',euro_cost_of_mat='$costing_euro' WHERE bom_no='$bom_no' AND ELEMENT_ID='$sl1' AND ELEMENT_SECTION='$element_sec';";
			} */
			
		}
		$val = rtrim($val, ',');
		//$query = "UPDATE tbl_cost_bom SET RATE='$rate',cost_of_mat='$costing',euro_cost_of_mat='$costing_euro' WHERE bom_no IN ($bom_no)";
		$sql_history = "INSERT INTO tbl_cost_bom_history SELECT * FROM tbl_cost_bom WHERE bom_no = '$bom_no'";
		odbc_exec($conn_db, $sql_history);
		odbc_exec($conn_db, $val);
	}

	if ($bom_no != "") {
		$sql1 = "INSERT INTO tbl_cost_bom_master_history SELECT * FROM tbl_cost_bom_master WHERE bom_no IN ('$bom_no')";
		odbc_exec($conn_db, $sql1);
		$totalcost = $_POST['totalcost'];
		$over_head_cost = $_POST['over_head_cost'];
		$job_work_total = $_POST['job_work_total'];
		$dev_cost_total = $_POST['dev_cost'];
		$com_met_cost = $_POST['com_met_cost'];
		//$forword_cost = $_POST['forword_cost'];
		$packing_cost = $_POST['packing_cost'];
		$est_rej_per_val = $_POST['est_rej_cost_amu'];
		$est_rej_total = $_POST['est_rej_cost_total'];
		$grand_total = $_POST['grand_total'];
		$bom_total_cost = $grand_total;
		//$bom_total_cost = $totalcost + $over_head_cost;
		
		if ($chk_bom_no != ""){
			$sql2 = "UPDATE tbl_cost_bom_master SET bom_mat_cost='$totalcost', job_work_total='$job_work_total', dev_cost_total='$dev_cost_total', com_met_cost='$com_met_cost', est_rej_total='$est_rej_total', overhead_cost='$over_head_cost', bom_total_cost='$bom_total_cost',est_rej_per = '$est_rej_per_val', packing_cost='$packing_cost', royalty_per='$royalty_per', ncd_per='$ncd_percen', tar_mrp_mar_per='$tar_mrpmar_per', int_lin_mat_cost='$intlin_mat_cost', forwording_cost='$forwording_cost', shoe_image='$bom_picture', season_code='$season_code', season_year='$season_year', active_status=1, update_by='$user_id', update_date = '$entry_date' WHERE bom_no IN ('$bom_no')";
		}else{
			$sqlMas = "INSERT INTO tbl_cost_bom_master ([bom_no],[apex_sales_part],[last],[revision],[alternativeno],[bom_group],[note],[sock_knife_no],[ref_no],[user_id],[entry_date],[update_date],[update_by],[revision_remarks],[pd],[gds_spec_receive_date],[status_of_bom],[status_comment],[construction],[outsole],[color],[width],[pno],[SOCKS_BRANDING]) SELECT [bom_no],[apex_sales_part],[last],[revision],[alternativeno],[bom_group],[note],[sock_knife_no],[ref_no],[user_id],[entry_date],[update_date],[update_by],[revision_remarks],[pd],[gds_spec_receive_date],[status_of_bom],[status_comment],[construction],[outsole],[color],[width],[pno],[SOCKS_BRANDING] FROM tbl_bom_master WHERE bom_no = '$bom_no'";
			odbc_exec($conn_db, $sqlMas);
			
			$sql2 = "UPDATE tbl_cost_bom_master SET bom_mat_cost='$totalcost', job_work_total='$job_work_total', dev_cost_total='$dev_cost_total', com_met_cost='$com_met_cost', est_rej_total='$est_rej_total', overhead_cost='$over_head_cost', bom_total_cost='$bom_total_cost',est_rej_per = '$est_rej_per_val', packing_cost='$packing_cost', royalty_per='$royalty_per', ncd_per='$ncd_percen', tar_mrp_mar_per='$tar_mrpmar_per', int_lin_mat_cost='$intlin_mat_cost', forwording_cost='$forwording_cost', shoe_image='$bom_picture', season_code='$season_code', season_year='$season_year', active_status=1, update_by='$user_id', update_date = '$entry_date' WHERE bom_no IN ('$bom_no')";
		}
		
		odbc_exec($conn_db, $sql2);

		$sql_chk="SELECT bom_no FROM [tbl_cost_bom_ext] WHERE [bom_no] = '".$bom_no."'";
		$rs_chk = odbc_exec($conn_db,$sql_chk);
		$chk_spec = odbc_result($rs_chk,"bom_no");
		if ($chk_spec != "") {
			$copy_sql = "INSERT INTO [tbl_cost_bom_ext_history] SELECT * FROM [tbl_cost_bom_ext] WHERE [bom_no] = '".$bom_no."'";
			odbc_exec($conn_db, $copy_sql);
			
			$del_sql = "DELETE FROM [tbl_cost_bom_ext] WHERE [bom_no] = '".$bom_no."'";
			odbc_exec($conn_db, $del_sql);
		}
			/*
    [com_met_cost_amu] => 0
    [com_met_cost_per] => 
    [est_rej_cost_per] => 
    [gross_margin] => 13.0804
	
	[element]
	[material]
	[material_desc]
	[um]
	[qty]
$season_code
$season_year
	*/
		// Cost of job work
		$val_ele = '';
		$section = $_POST['job_work_section'];
		$srl = $_POST['job_work_slr'];
		$job_work_type = $_POST['job_work_type'];
		$job_work_amu = $_POST['job_work_amu'];
		$job_work_per = $_POST['job_work_per'];
		if (isset($srl)) {
			foreach ($srl as $i => $serial) {
				$job_work_type1 = $job_work_type[$i];
				$job_work_amu1 = $job_work_amu[$i];
				$job_work_per1 = $job_work_per[$i];
				$val_ele.="('$serial','$bom_no','$apex_sales_part','$section','$job_work_type1','$job_work_amu1','$job_work_per1','$season_code','$season_year','$entry_date','$user_id'),";
			}
			$val_ele = rtrim($val_ele, ',');
			$qry_sec = "INSERT INTO tbl_cost_bom_ext	([slr],[bom_no],[apex_sales_part],[section],[cost_element_type],[cost_of_element],[cost_percent],[season_code],[season_year],[create_date],[user_id]) VALUES $val_ele";
			odbc_exec($conn_db, $qry_sec);
		}
		
		// Cost of Development
		$val_dev = '';
		$section_dev = $_POST['dev_section'];
		$srl = $_POST['dev_cost_slr'];
		$dev_cost_type = $_POST['dev_cost_type'];
		$dev_cost_amu = $_POST['dev_cost_amu'];
		$dev_cost_per = $_POST['dev_cost_per'];
		if (isset($srl)) {
			foreach ($srl as $i => $serial) {
				$dev_cost_type1 = $dev_cost_type[$i];
				$dev_cost_amu1 = $dev_cost_amu[$i];
				$dev_cost_per1 = $dev_cost_per[$i];
				$val_dev.="('$serial','$bom_no','$apex_sales_part','$section_dev','$dev_cost_type1','$dev_cost_amu1','$dev_cost_per1','$season_code','$season_year','$entry_date','$user_id'),";
			}
			$val_dev = rtrim($val_dev, ',');
			$qry_dev = "INSERT INTO tbl_cost_bom_ext	([slr],[bom_no],[apex_sales_part],[section],[cost_element_type],[cost_of_element],[cost_percent],[season_code],[season_year],[create_date],[user_id]) VALUES $val_dev";
			odbc_exec($conn_db, $qry_dev);
		}
		
		//$sql_inf = "UPDATE tbl_sample_info SET psl_stage = 6 WHERE sample_order_no IN ('".$sample_order_no."') AND psl_stage = 5 AND apex_sales_part = '".$apex_sales_part."'";
		//odbc_exec($conn_db, $sql_inf);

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
	pre_cost_calc_search();
}

/**
 * Created By Shah Mojjammal
 * Date : 11-07-2018
 * Pre_Cost Calculation Complete Cost Search.
 */
function precost_completed_list() {
	include "admin/connection.php";
	$user_id = $_SESSION['SESS_MEMBER_ID'];
	
	$pro_qry = "SELECT [id],[prod_family_code],[prod_family_desc] FROM [tbl_cost_prod_family_list] WHERE [id] <= 20  ORDER BY [id] ASC";
	$pro_rs = odbc_exec($conn_db,$pro_qry);
	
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
				<div style="padding:1px;"><h4>SEARCH FOR COST COMPLETED LIST</h4></div>
			</div>
			<div class="container-fluid">
				<div class="row-fluid">
					<form method="POST" action="cost_home.php" class="form-horizontal">
						<input type="hidden" name="sql" value="precost_completed_list_search_result">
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
											<td>BOM GROUP : </td>
											<td>
												<select name="spec_group" id="spec_group" class="input-big">
													<option value="">ALL</option>
													<option value="GROUP 1">GROUP 1</option>
													<option value="GROUP 2">GROUP 2</option>
													<option value="GROUP 3">GROUP 3</option>
												</select>	
											</td>
										</tr>
										<tr>
											<td>APEX ARTICLE : </td>
											<td>
												<input type="text" name="apex_s_part" id="apex_s_part" class="input-big">	
											</td>
										</tr>
										<tr>
											<td>ARTICLE LAST : </td>
											<td>
												<input type="text" name="spec_last" id="spec_last" class="input-big">	
											</td>
										</tr>
										<tr>
											<td>PRODUCT FAMILY : </td>
											<td>
												<select name="pro_family" id="pro_family" class="input-big">
													<option value="">ALL</option>
													<?php
													while(odbc_fetch_row($pro_rs)){
														$pro_id = odbc_result($pro_rs,"id");
														$pro_code = odbc_result($pro_rs,"prod_family_code");
														$pro_desc = odbc_result($pro_rs,"prod_family_desc");
														echo '<option value="'.$pro_code.'">'.$pro_code.' --> '.$pro_desc.'</option>';
														
													}
													?>
												</select>	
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
 * Pre_Cost Calculation Complete List..
 */
function precost_completed_list_search_result(){
	include("admin/connection.php");
	
	$season_code = "";
	$season_year = "";
	$spec_group = "";
	$pro_family = "";
	$apex_s_part = "";
	$spec_last = "";
	$condition = "";
	
	if (isset($_POST['season_code']) && !empty($_POST['season_code'])) {
		$season_code = $_POST['season_code'];
		$condition.= " AND tbm.season_code = '$season_code'";
	}
	
	if (isset($_POST['season_year']) && !empty($_POST['season_year'])) {
		$season_year = $_POST['season_year'];
		$condition.= " AND tbm.season_year = '$season_year'";
	}
	
	if (isset($_POST['spec_group']) && !empty($_POST['spec_group'])) {
		$spec_group = $_POST['spec_group'];
		$condition.= " AND tbm.bom_group = '$spec_group'";
	}
	
	if (isset($_POST['apex_s_part']) && !empty($_POST['apex_s_part'])) {
		$apex_s_part = $_POST['apex_s_part'];
		$condition.= " AND tbm.apex_sales_part LIKE ('".$apex_s_part."%')";
	}
	
	if (isset($_POST['spec_last']) && !empty($_POST['spec_last'])) {
		$spec_last = $_POST['spec_last'];
		$condition.= " AND tbm.last = '$spec_last'";
	}
	
	if (isset($_POST['pro_family']) && !empty($_POST['pro_family'])) {
		$pro_family = $_POST['pro_family'];
		
		if ($pro_family == 'MH') {
			$condition.= " AND tbm.apex_sales_part LIKE ('MH%') OR tbm.apex_sales_part LIKE ('MNAKB%')";
		} else if ($pro_family == 'MS') {
			$condition.= " AND tbm.apex_sales_part LIKE ('MS%') OR tbm.apex_sales_part LIKE ('MNCSL%') OR tbm.apex_sales_part LIKE ('MNNR%')";
		} else if ($pro_family == 'MM') {
			$condition.= " AND tbm.apex_sales_part LIKE ('MM%') OR tbm.apex_sales_part LIKE ('MNMOC%')";
		} else if ($pro_family == 'MD') {
			$condition.= " AND tbm.apex_sales_part LIKE ('MD%') OR tbm.apex_sales_part LIKE ('MSDL%')";
		} else if ($pro_family == 'MB') {
			$condition.= " AND tbm.apex_sales_part LIKE ('MB%')";
		} else if ($pro_family == 'WH') {
			$condition.= " AND tbm.apex_sales_part LIKE ('WH%') OR tbm.apex_sales_part LIKE ('WMAKB%')";
		} else if ($pro_family == 'WS') {
			$condition.= " AND tbm.apex_sales_part LIKE ('WS%') OR tbm.apex_sales_part LIKE ('WMRS%')";
		} else if ($pro_family == 'WM') {
			$condition.= " AND tbm.apex_sales_part LIKE ('WM%') OR tbm.apex_sales_part LIKE ('WMMOC%')";
		} else if ($pro_family == 'WD') {
			$condition.= " AND tbm.apex_sales_part LIKE ('WD%') OR tbm.apex_sales_part LIKE ('WMSDL%')";
		} else if ($pro_family == 'WB') {
			$condition.= " AND tbm.apex_sales_part LIKE ('WB%') OR tbm.apex_sales_part LIKE ('WMLGB%')";
		} else if ($pro_family == 'BH') {
			$condition.= " AND tbm.apex_sales_part LIKE ('BH%') OR tbm.apex_sales_part LIKE ('BHAKB%')";
		} else if ($pro_family == 'BS') {
			$condition.= " AND tbm.apex_sales_part LIKE ('BS%') OR tbm.apex_sales_part LIKE ('BYNR%')";
		} else if ($pro_family == 'BM') {
			$condition.= " AND tbm.apex_sales_part LIKE ('BM%')";
		} else if ($pro_family == 'BD') {
			$condition.= " AND tbm.apex_sales_part LIKE ('BD%')";
		} else if ($pro_family == 'BB') {
			$condition.= " AND tbm.apex_sales_part LIKE ('BB%')";
		} else if ($pro_family == 'GH') {
			$condition.= " AND tbm.apex_sales_part LIKE ('GH%') OR tbm.apex_sales_part LIKE ('GRAKB%')";
		} else if ($pro_family == 'GS') {
			$condition.= " AND tbm.apex_sales_part LIKE ('GS%')";
		} else if ($pro_family == 'GM') {
			$condition.= " AND tbm.apex_sales_part LIKE ('GM%')";
		} else if ($pro_family == 'GD') {
			$condition.= " AND tbm.apex_sales_part LIKE ('GD%')";
		} else if ($pro_family == 'GB') {
			$condition.= " AND tbm.apex_sales_part LIKE ('GB%') OR tbm.apex_sales_part LIKE ('GRLGB%')";
		}
	}
	
$sql="SELECT 
tbm.[bom_no]
,tbm.[apex_sales_part]
,tbm.[status_of_bom]
,tbm.[color]
,tbm.[bom_group]
,tbm.[bom_mat_cost]
,tbm.[overhead_cost]
,tbm.[packing_cost]
,tbm.[bom_total_cost]
,tbm.[job_work_total]
,tbm.[dev_cost_total]
,tbm.[com_met_cost]
,tbm.[est_rej_total]
,tbm.[season_code]
,tbm.[season_year]
FROM [tbl_cost_bom_master] tbm
left outer join tbl_article_last tal ON tal.apex_sales_part = tbm.apex_sales_part
WHERE tbm.[bom_mat_cost] is NOT NULL ".$condition." AND tbm.[overhead_cost] is NOT NULL AND tbm.[packing_cost] is NOT NULL AND tbm.[bom_total_cost] is NOT NULL";
	$rs=odbc_exec($conn_db,$sql);
	?>
	<div class="sidebar">
		<ul>
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li><div style="color:#ACACAC; text-align:center;" id="loading"><img src="images/loading_transparent.gif"><br />loading..</div></li>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="containt-fluid">
				<div class="widget">
					<div class="widget-title"><h4>COST COMPLETED LIST</h4></div>
					<div class="padded" style="overflow: scroll;">
					<table class="table table-bordered table-condensed table-datatable" id="datatable-3" >
						<thead>
							<th>BOM NO</th>
							<th>GROUP</th>
							<th>PICTURE</th>
							<th>APEX SALES PART</th>
							<th>PRODUCT FAMILY</th>
							<th>LAST</th>
							<th>LEATHER 1</th>
							<th>LINING 1</th>
							<th>DIRECT MATERIAL COST</th>
							<th>PACKING MATERIAL COST</th>
							<th>COMMON MATERIAL COST</th>
							<th>SUB TOTAL : MATERIAL COST</th>
							<th>ESTIMATED REJECTION</th>
							<th>TOTAL MATERIAL COST</th>
							<th>D.L & FAC OH</th>
							<th>JOB WORK COST</th>
							<th>DEV COST</th>
							<th>FORWORDING COST</th>
							<th>FACTORY COST</th>
							<th>TOTAL EX.FACTORY PRICE</th>
							<th>MARGIN</th>
							<th>MARGIN %</th>
							<th>ROYALTY</th>
							<th>NCD</th>
							<th>PRICE FOB WITH COMM</th>
							<?php if ($_SESSION['SESS_AREA'] == 'Costing'){ ?>
							<th>ACTION</th>
							<?php } ?>
						</thead>
						<tbody>
						<?php
						//number_format((float)$foo, 2, '.', '');
						while(odbc_fetch_row($rs)){
							echo '<tr>';
								$picture = ReturnFieldValue("tbl_bom_img_path", "bom_no='".odbc_result($rs,"bom_no")."' AND field_name = 'SHOE'", "file_path");
								$apex_sales_part = ReturnFieldValue("tbl_article_last", "apex_sales_part='".odbc_result($rs,"apex_sales_part")."' AND status = 1", "apex_sales_part");
								$Last = ReturnFieldValue("tbl_article_last", "apex_sales_part='".$apex_sales_part."' AND status = 1", "Last");
								if($picture == ""){
									$picture = "";
								}

$prod_family_code=ReturnFieldValueIFS("ifsapp.INVENTORY_PART ip, ifsapp.INVENTORY_PRODUCT_FAMILY IPF","ip.PART_PRODUCT_FAMILY = IPF.PART_PRODUCT_FAMILY
AND  contract='UNIT1' AND part_no='$apex_sales_part'","IP.PART_PRODUCT_FAMILY");

$prod_family_desc = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='".$prod_family_code."' AND season_code = '".odbc_result($rs,"season_code")."' AND season_year = '".odbc_result($rs,"season_year")."'", "prod_family_desc");

if ($prod_family_code == ""){
	$prod_family_code = mb_substr($apex_sales_part, 0, 2);
	$prod_family_desc = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code LIKE ('$prod_family_code%')", "prod_family_desc");
}




$leather_1 = ReturnFieldValue("tbl_cost_bom", "BOM_NO='".odbc_result($rs,"bom_no")."' AND ELEMENT = 'LEATHER-1'", "MATERIAL");
$lining_1 = ReturnFieldValue("tbl_cost_bom", "BOM_NO='".odbc_result($rs,"bom_no")."' AND ELEMENT = 'LINING-1'", "MATERIAL");
$packing_cost = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='".$prod_family_code."' AND season_code = '".odbc_result($rs,"season_code")."' AND season_year = '".odbc_result($rs,"season_year")."'", "packing_cost");

$over_head_cost = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='".$prod_family_code."' AND season_code = '".odbc_result($rs,"season_code")."' AND season_year = '".odbc_result($rs,"season_year")."'", "over_head_cost");
$forwording_cost = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='".$prod_family_code."' AND season_code = '".odbc_result($rs,"season_code")."' AND season_year = '".odbc_result($rs,"season_year")."'", "forwording_cost");
$ncd_perc = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='".$prod_family_code."' AND season_code = '".odbc_result($rs,"season_code")."' AND season_year = '".odbc_result($rs,"season_year")."'", "ncd_percent");
$royal_per = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='".$prod_family_code."' AND season_code = '".odbc_result($rs,"season_code")."' AND season_year = '".odbc_result($rs,"season_year")."'", "royalty_percent");
$mergin_perc = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='".$prod_family_code."' AND season_code = '".odbc_result($rs,"season_code")."' AND season_year = '".odbc_result($rs,"season_year")."'", "ter_mrp_mergin_perc");

$fact_cost = $packing_cost+odbc_result($rs,"est_rej_total")+odbc_result($rs,"com_met_cost")+odbc_result($rs,"bom_mat_cost")+$over_head_cost+odbc_result($rs,"dev_cost_total")+odbc_result($rs,"job_work_total")+$forwording_cost;


//$total_ex_factory_price = ($fact_cost)/(1-(($mergin_perc)/100));
$price_fob_comm = (($fact_cost)/(1-((($mergin_perc)/100)+($royal_per/100)+($ncd_perc/100))));

$ncd_cost = $price_fob_comm*($ncd_perc/100);
$royalty_cost = $price_fob_comm*($royal_per/100);
$margin = ($price_fob_comm*(($mergin_perc)/100));
//$margin_perc = ($margin/$price_fob_comm);
$margin_perc = ($mergin_perc);
$total_ex_factory_price = (($price_fob_comm)-($royalty_cost + $ncd_cost));
								
								echo '<td>'.odbc_result($rs,"bom_no").'</td>
								<td>'.odbc_result($rs,"bom_group").'</td>
								<td><a class="lightbox_trigger" href="'.$picture.'" ><img src="'.$picture.'" alt="" style="width:85px;height:50px;"></a></td>
								<td>'.odbc_result($rs,"apex_sales_part").'</td>
								<td>'.$prod_family_desc .'</td>
								<td>'.$Last.'</td>
								<td>'.$leather_1.'</td>
								<td>'.$lining_1.'</td>
								<td>'.number_format((float)odbc_result($rs,"bom_mat_cost"), 2, '.', '').'</td>
								<td>'.number_format((float)$packing_cost, 2, '.', '').'</td>
								<td>'.number_format((float)odbc_result($rs,"com_met_cost"), 2, '.', '').'</td>
								<td>'.number_format((float)$packing_cost+odbc_result($rs,"bom_mat_cost")+odbc_result($rs,"com_met_cost"), 2, '.', '').'</td>
								<td>'.number_format((float)odbc_result($rs,"est_rej_total"), 2, '.', '').'</td>
								<td>'.number_format((float)$packing_cost+odbc_result($rs,"est_rej_total")+odbc_result($rs,"com_met_cost")+odbc_result($rs,"bom_mat_cost"), 2, '.', '').'</td>
								<td>'.number_format((float)$over_head_cost, 2, '.', '').'</td>
								<td>'.number_format((float)odbc_result($rs,"job_work_total"), 2, '.', '').'</td>
								<td>'.number_format((float)odbc_result($rs,"dev_cost_total"), 2, '.', '').'</td>
								<td>'.number_format((float)$forwording_cost, 2, '.', '').'</td>
								<td>'.number_format((float)$fact_cost, 2, '.', '').'</td>
								<td>'.number_format((float)$total_ex_factory_price, 2, '.', '').'</td>
								<td>'.number_format((float)$margin, 2, '.', '').'</td>
								<td>'.number_format((float)$mergin_perc, 2, '.', '').'</td>
								<td>'.number_format((float)$royalty_cost, 2, '.', '').'</td>
								<td>'.number_format((float)$ncd_cost, 2, '.', '').'</td>
								<td>'.number_format((float)$price_fob_comm, 2, '.', '').'</td>';
								$check = odbc_result($rs,"bom_total_cost");
								if ($_SESSION['SESS_AREA'] == 'Costing'){
									if ($check != ""){
											$sql_SM = "SELECT [bom_no] ,[APEX_SALES_PART] ,[LAST],sum([cost_of_mat]) element_cost
											FROM [tbl_cost_bom]
											WHERE bom_no = ".odbc_result($rs,"bom_no")."
											GROUP BY [bom_no],[APEX_SALES_PART],[LAST]";
											$rssm = odbc_exec($conn_db,$sql_SM);
											$cost_value = odbc_result($rssm,"element_cost");
											echo '<td>';
											if (isset($cost_value)){
												echo '<a class="btn btn-info" href="cost_home.php?m=costing_calculation_view&spec='.odbc_result($rs,"bom_no").'" target="_new">VIEW</a>';
											} else {
												echo "<span class='warning'> EDIT & SAVE FIRST </span>";
											}
											echo '</td>';
									} else {
										echo '<td><a class="btn btn-info" href="cost_home.php?m=costing_calculation_view&spec='.odbc_result($rs,"bom_no").'" target="_new">VIEW</a></td>';
									}
								}
							echo '</tr>';
						}
						echo '</tbody>
					</table>
					</div>
				</div>
			</div>
		</div>
	</div>';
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

<?php
}




function u2_spec_print($spec) {
//echo "sample_bom_print";
    $title = getcwd() . '\\bom_img\\';
    //$title = getcwd();

	$query = "SELECT tbl_cost_bom.ELEMENT_SECTION, tbl_cost_bom.ELEMENT, tbl_cost_bom.MATERIAL, tbl_cost_bom.MATERIALDESC, tbl_cost_bom.UOM, tbl_cost_bom.QUANTITY, tbl_cost_bom.RATE, tbl_cost_bom_master.bom_no, tbl_cost_bom_master.apex_sales_part, tbl_cost_bom_master.last, tbl_cost_bom_master.com_met_cost, tbl_cost_bom_master.est_rej_per, tbl_cost_bom_master.overhead_cost, tbl_cost_bom_master.forwording_cost, tbl_cost_bom_master.shoe_image, tbl_cost_bom_master.dev_cost_total, tbl_cost_bom_master.job_work_total, tbl_cost_bom_master.tar_mrp_mar_per, tbl_cost_bom_master.royalty_per, tbl_cost_bom_master.ncd_per, tbl_cost_bom_master.season_code, tbl_cost_bom_master.season_year, tbl_cost_bom_master.update_date, tbl_cost_currency_rate.convertion_rate, tbl_sample_info.size, tbl_sample_info.sample_order_no, tbl_sample_info.sample_type
 FROM   {oj ((tbl_cost_bom_master tbl_cost_bom_master LEFT OUTER JOIN tbl_cost_bom tbl_cost_bom ON tbl_cost_bom_master.bom_no=tbl_cost_bom.BOM_NO) LEFT OUTER JOIN tbl_cost_currency_rate tbl_cost_currency_rate ON (tbl_cost_bom_master.season_year=tbl_cost_currency_rate.season_year) AND (tbl_cost_bom_master.season_code=tbl_cost_currency_rate.season)) LEFT OUTER JOIN tbl_sample_info tbl_sample_info ON ((((tbl_cost_bom_master.bom_no=tbl_sample_info.BOM_no) AND (tbl_cost_bom_master.apex_sales_part=tbl_sample_info.apex_sales_part)) AND (tbl_cost_bom_master.last=tbl_sample_info.last)) AND (tbl_cost_bom_master.season_code=tbl_sample_info.season)) AND (tbl_cost_bom_master.season_year=tbl_sample_info.season_year)}
 WHERE tbl_cost_bom_master.bom_no = '".$spec."'
 ORDER BY tbl_cost_bom.ELEMENT_SECTION";
	
	//$query = "SELECT tbl_bom_master.bom_no, tbl_sample_info.picture, IFS_CUST_BRAND_TAB.BRAND_DESCRIPTION, IFS_CUST_MAIN_CATEGORY_TAB.MAIN_CATEGORY_DESC, tbl_bom_master.bom_color, tbl_article_fg.fg_article_code, tbl_sample_info.merchandiser, tbl_bom_master.last, tbl_bom_master.entry_date, tbl_sample_info.season_year, tbl_sample_info.season, tbl_sample_info.target_mrp, tbl_bom_master.est_rej_total, tbl_bom_master.fact_overhead, tbl_bom_master.com_met_cost, tbl_bom_master.dev_cost_total, tbl_bom_master.job_work_total, tbl_bom_master.bom_mat_cost, tbl_sample_info.size, tbl_bom_master.bom_total_cost, tbl_bom_master.packing_cost, tbl_bom_img_path.file_name FROM (((((tbl_bom_master tbl_bom_master LEFT OUTER JOIN tbl_article_fg tbl_article_fg ON tbl_bom_master.bom_no=tbl_article_fg.bom_no) LEFT OUTER JOIN tbl_bom_img_path tbl_bom_img_path ON tbl_bom_master.bom_no=tbl_bom_img_path.bom_no) LEFT OUTER JOIN tbl_article_last tbl_article_last ON tbl_bom_master.pd_article_code=tbl_article_last.pd_article_code) LEFT OUTER JOIN tbl_sample_info tbl_sample_info ON tbl_article_last.con_with_psl_no=tbl_sample_info.sample_order_no) LEFT OUTER JOIN IFS_CUST_BRAND_TAB IFS_CUST_BRAND_TAB ON tbl_sample_info.brand_name=IFS_CUST_BRAND_TAB.BRAND_CODE) LEFT OUTER JOIN IFS_CUST_MAIN_CATEGORY_TAB IFS_CUST_MAIN_CATEGORY_TAB ON tbl_sample_info.category_name=IFS_CUST_MAIN_CATEGORY_TAB.MAIN_CATEGORY_CODE WHERE tbl_bom_master.bom_no = '".$spec."' AND tbl_bom_img_path.field_name='SHOE'  ORDER BY tbl_bom_master.bom_no";
 
    $filename = 'costsheet';
    $daterange = "SPEC SHEET";
	$output_name= "costsheet";
	$show="OK";
    crystalreport($filename, $query, $title, $daterange,$output_name,$show);
}




/**
 * Created By Shah Mojjammal
 * Date : 28-06-2018
 * Pre_Cost material pricelist edit and add Search.
 */
function part_code_price_list_update() {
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
function part_code_price_list_update_search_result(){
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
	//$euro_to_bdt_rate = ReturnFieldValue("tbl_cost_currency_rate", "season='$season_code' AND season_year='$season_year'", "euro_value");
	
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
											<td class="material_desc">'.odbc_result($rrs,"material_desc").'</td>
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
		var material_desc=$(this).closest("tr").find(".material_desc").html();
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
		$("#material_desc").val(material_desc);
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
		var material_desc=$(this).closest("tr").find(".material_desc").html();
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
		$("#material_desc").val(material_desc);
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
							<td><input type="text" class="form-control input-medium" name="material_desc" id="material_desc" /></td>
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

 <script>
/*$('#usd_price').change(function(){
    var bdt_val = 0;
	var bdt_val= $(this).val();
		 bdt_value= parseFloat(bdt_val);
	$('#bdt_price').val(bdt_value.toFixed(2));
})*/
</script> 
<?php	
}


/**
 * Created By Shah Mojjammal
 * Date : 03-07-2018
 * Season wise spec material list Search.
 */
function season_wise_mat_list_search() {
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
				<div style="padding:1px;"><h4>SEASON WISE SPEC MATERIAL LIST SEARCH</h4></div>
			</div>
			<div class="container-fluid">
				<div class="row-fluid">
					<form method="POST" action="cost_home.php" class="form-horizontal">
						<input type="hidden" name="sql" value="spec_material_search_result">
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
 * Date : 03-07-2018
 * Season wise spec material list Result.
 */
function spec_material_search_result(){
	//require_once('admin/auth.php');
	include("admin/connection.php");
	$user_area = $_SESSION['SESS_AREA'];
	$season_code = "";
	$season_year = "";
	$condition = "";
	
	
	if (isset($_POST['season_code']) && !empty($_POST['season_code'])) {
		$season_code = $_POST['season_code'];
		$condition.= " AND o.season = '$season_code'";
	}
	
	if (isset($_POST['season_year']) && !empty($_POST['season_year'])) {
		$season_year = $_POST['season_year'];
		$condition.= " AND o.season_year = '$season_year'";
	}
	
/* $sql="SELECT DISTINCT b.Material, m.DESCRIPTION, '' Material_group, m.UNIT_MEAS , '' usd_price, '' bdt_price
FROM view_im_order_with_sample o, tbl_bom b, material_list m
WHERE o.bom_no=b.bom_no AND b.MATERIAL=m.PART_NO $condition
ORDER BY b.Material";
 */
$sql="SELECT DISTINCT b.Material [MATERIAL], m.DESCRIPTION, '' MATERIAL_GROUP, m.UNIT_MEAS , n.mat_unit_price USD_PRICE, n.mat_unit_bdt_price BDT_PRICE, mdl.[PART_NO] [MDL_PART_CODE], mdl.[DESCRIPTION] [MDL_PART_DESC]
FROM tbl_sample_info o
inner join tbl_bom b on  o.bom_no=b.bom_no 
inner join  material_list m on b.MATERIAL=m.PART_NO
left outer join  tbl_cost_material_price n on  n.material_code=m.PART_NO and o.season=n.season_code AND o.season_year=n.season_year
left outer join  tbl_mdl_new_material mdl on mdl.ifs_part = b.MATERIAL
WHERE o.valid=1 $condition
ORDER BY b.Material";
	
	$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'SEASON WISE SPEC MATERIAL LIST';
    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;
	
	$rs = odbc_exec($conn_db,$sql);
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
					<div class="widget-title"><h4>SEASON WISE SPEC MATERIAL LIST</h4><a href="write_excel_cost.php" id="excel" target="_blank" class="pull-right"><img alt="" src="images/excel.png" title="Export ot Excel" ></a></div>
					<div class="padded">
						<table class="table table-bordered table-datatable" id="datatable-3">
							<thead><tr>
								<th>MATERIAL CODE</th>
								<th>MATERIAL DESCRIPTION</th>
								<th>GROUP</th>
								<th>UOM</th>
								<th>UNIT PRICE USD</th>
								<th>UNIT PRICE BDT</th>
								<th>MDL PART CODE</th>
								<th>MDL PART DESC</th>
							</tr></thead>
							<tbody>
								<?php
								while(odbc_fetch_row($rs)){
								echo '<tr>
									<td>'.odbc_result($rs,"MATERIAL").'</td>
									<td>'.odbc_result($rs,"DESCRIPTION").'</td>
									<td>'.odbc_result($rs,"Material_group").'</td>
									<td>'.odbc_result($rs,"UNIT_MEAS").'</td>
									<td>'.number_format((float)odbc_result($rs,"usd_price"), 4, '.', '').'</td>
									<td>'.number_format((float)odbc_result($rs,"bdt_price"), 2, '.', '').'</td>
									<td>'.odbc_result($rs,"MDL_PART_CODE").'</td>
									<td>'.odbc_result($rs,"MDL_PART_DESC").'</td>';
								echo ' </tr>';
								}
							echo '</tbody></table>
					</div>
				</div>
		</div>
	</div>';	
}

?>
























































































<?php
if (isset($_GET['token']) && $_GET['token'] == 'check_article' && isset($_GET['sample_order_id']) && isset($_GET['BOM_no'])) {
    require '../include/function_common.php';

    $sample_order_id = trim($_GET['sample_order_id']);
    $bom_no = trim($_GET['BOM_no']);
    if (SeekRecord("tbl_sample_order s, tbl_bom_master b", " s.sample_order_id=$sample_order_id AND b.bom_no='$bom_no' AND s.apex_sales_part=b.apex_sales_part ") == true) {
        echo "valid";
    } else {
        echo "Invalid";
    }
    exit;
}


if (isset($_GET['token']) && $_GET['token'] == 'sample_details' && isset($_GET['sample_order_id'])) {
    require '../admin/connection.php';

    $sample_order_id = $_GET['sample_order_id'];

    $sql = "select * from tbl_sample_order where sample_order_id=$sample_order_id";

    $rs = odbc_exec($conn_db, $sql);
    $field = odbc_num_fields($rs);
    ?>
    <div class="row">
        <div class="col-md-5 padded">
            <table class="table table-bordered">
                <?php
                for ($n = 1; $n <= $field; $n++) {
                    echo '<tr>';
                    echo '<th class="alert alert-success"><span class="label label-success">' . strtoupper(str_replace("_", " ", odbc_field_name($rs, $n))) . '</span></th><td>' . odbc_result($rs, $n) . '</td>';
                    echo '</tr>';
                }
                ?>
            </table>    
        </div>
        <div class="col-md-7 ">
            <table class="table  table-bordered">
                <tbody>
                    <?php
                    $sql = "SELECT [element]      ,[material]      ,[um]  FROM [tbl_sample_material_dtls] where sample_order_id=$sample_order_id";

                    $rs = odbc_exec($conn_db, $sql);
                    $field = odbc_num_fields($rs);

                    echo '<thead><tr>';
                    for ($n = 1; $n <= $field; $n++) {

                        echo '<td class="alert alert-success"><span class="label label-success">' . strtoupper(str_replace("_", " ", odbc_field_name($rs, $n))) . '</span></td>';
                    }echo '</tr></thead><tbody>';
                    while (odbc_fetch_row($rs)) {
                        echo '<tr>';
                        for ($n = 1; $n <= $field; $n++) {

                            echo '<td>' . odbc_result($rs, $n) . '</td>';
                        }
                        echo '</tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php
    exit;
}

if (isset($_GET['token']) && $_GET['token'] == "sample_article_without_bom") {

    require '../admin/connection.php';

    $season = $_GET['season'];
    $sql = "select distinct s.apex_sales_part, a.last from VIEW_SAMPLE_ALL s left outer join tbl_article_last  a on s.apex_sales_part=a.apex_sales_part 
			where s.apex_sales_part not in(select apex_sales_part from tbl_bom_master)
			AND s.sample_order_no like '" . $season . "%'";

    $rs = odbc_exec($conn_db, $sql);

    $sql = "select distinct s.sample_order_id, s.sample_order_no, s.apex_sales_part, a.last from VIEW_SAMPLE_ALL s left outer join tbl_article_last  a on s.apex_sales_part=a.apex_sales_part 
			where s.apex_sales_part not in(select apex_sales_part from tbl_bom_master)
			AND s.sample_order_no like '" . $season . "%'";

    $rsd = odbc_exec($conn_db, $sql);

    $x = 0;
    $y = 0;
    ?>


    <div class="panel with-nav-tabs panel-default">
        <div class="panel-heading">
            <ul class="nav nav-tabs">
                <li class="active"><a href="#tab1default" data-toggle="tab">Article</a></li>
                <li><a href="#tab2default" data-toggle="tab">Article Wise Sample</a></li>
            </ul>
        </div>
        <div class="panel-body">
            <div class="tab-content">
                <div class="tab-pane fade in active" id="tab1default">
                    <table class="table">
                        <thead>
                            <tr><th>Sl</th>
                                <th>Article</th>
                                <th>Last</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            while (odbc_fetch_row($rs)) {
                                $x++;
                                echo '<tr><td>' . $x . '</td>
										<td>' . odbc_result($rs, "apex_sales_part") . '</td>
										<td>' . odbc_result($rs, "last") . '</td>
									</tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="tab-pane fade" id="tab2default">
                    <table class="table">
                        <thead>
                            <tr><th>Sl</th>
                                <th>Sample Order ID</th>
                                <th>Sample Order No</th>
                                <th>Article</th>
                                <th>Last</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            while (odbc_fetch_row($rsd)) {
                                $y++;
                                echo '<tr>
									<td>' . $y . '</td>
										<td>' . odbc_result($rsd, "sample_order_id") . '</td>
										<td>' . odbc_result($rsd, "sample_order_no") . '</td>
										<td>' . odbc_result($rsd, "apex_sales_part") . '</td>
										<td>' . odbc_result($rsd, "last") . '</td>
									</tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    <?php
    exit;
}

class Sample_bom {

    //put your code here
	public $db;
	public function __construct() {
		include 'admin/connection.php';
		$this->db = $conn_db;
	}

    public function change_request_form() {
        require 'admin/connection.php';
        ?>
        <form method="post" action="techsheet.php" id="change_request_form" onKeyPress="return disableEnterKey(event)">
            <input type="hidden" name="sql" value="change_request_form_submit"/>
            <input type="hidden" name="user_from_id" value="<?php echo uniqid(); ?>"/>
            <div class="sidebar">
                <ul>
                    <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
                    <li><a href="home.php?m=<?php echo md5('sample_details_search_form'); ?>"><img alt="" src="images/search.png" title="Search"></a></li>
                    <li>
                    <!-- <a><button class="btn btn-link" type="submit"> <i class="fa fa-save fa-2x"></i></button></a>  -->
                        <a href="#" onclick="document.forms['change_request_form'].submit();  return false;"><i class="fa fa-save fa-2x text-center"></i></a>
                    </li>
                    <li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                </ul>
            </div>
            <div class="main-area">
                <div class="table-content">
                    <div class="headerbar">
                        <div>
                            <h4>Sample Change Request Form</h4>
                        </div>
                    </div>		
                    <div class="container-fluid">
                        <div class="row-fluid">
                            <div class="col-md-5">
                                <div class="widget">
                                    <div class="widget-title">
                                        Enter Change(s) Here
                                    </div>
                                    <div class="padded">
                                        <label>Sample Order No</label>
                                        <?php
                                        $sql = "SELECT distinct[sample_order_no] FROM tbl_sample_order where valid=1
								UNION ALL
							SELECT distinct[sample_order_no] FROM tbl_sample_info where valid=1";
                                        $rs = odbc_exec($conn_db, $sql);
                                        if (!$rs) {
                                            exit("Error in SQL" . $rs);
                                        }
                                        $type_ahead_data = '';
                                        while (odbc_fetch_row($rs)) {
                                            $srf_no = odbc_result($rs, "sample_order_no");
                                            $type_ahead_data.="&quot;" . $srf_no . "&quot;,";
                                        }
                                        $type_ahead_data = rtrim($type_ahead_data, ",");
                                        ?>
                                        <input class="" id="srf_no" required data-items="15" data-provide="typeahead" autocomplete="off" name="sample_order_no" placeholder="" data-source="[<?php echo $type_ahead_data; ?>]" type="text">
                                        <table class="text-center" id="sample_material">
                                            <tr>
                                                <th >Element</th>
                                                <th>Material</th>
                                                <th class="text-right" align="right"><a href="#" id="cmd_add_row" class="btn btn-success btn-mini "> <i class="fa fa-plus"> Row</i></a></th>
                                            </tr>
                                            <tr id="row_add1">
                                                <td>
                                                    <input type="hidden" name="sl[]" value="100">
                                                    <select name="element[]" class="input-medium" id="element" >
                                                        <option>
                                                        </option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="text"  name="material[]" />
                                                </td>
                                                <td>
                                                    <a href="#" id="1"  class="drop btn btn-danger btn-mini" name="drop"> <i class="fa fa-trash-o fa-lg"></i></a>
                                                </td>
                                            </tr>
                                        </table>
                                        <label>Remarks</label>
                                        <textarea class="form-control" name="remarks" rows="8"></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-7">
                                <div class="widget">
                                    <div class="widget-title">
                                        Change Request List With Status
                                    </div>
                                    <div class="padded">
                                        <?php
                                        $sql = " select distinct sample_order_no, remarks, isnull(status,'Pending') [status] from tbl_sample_material_change_request "
                                                . " WHERE status <>'complete' or status='Pending'";
												
										
										$sql = " select distinct sample_order_no, remarks, isnull(status,'Pending') [status]

				,case when status='Pending' then '<a href=" . '"techsheet.php?m=remove_srf_change_request&id=' . "'+CONVERT(varchar(100), srf_change_req_code)+'" . '" class="btn btn-danger btn-mini" onclick="return confirm('."''Are you sure?''".')" ><i class="fa fa-times"></i></a>' . "' else '' end Action from tbl_sample_material_change_request " . " WHERE status <>'complete' or status='Pending'";
												
												
                                        $rs = odbc_exec($conn_db, $sql);
                                        echo ODBCToHTMLTable($rs, 'class="table table-bordered"', "");
                                        ?>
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

    public function change_request_form_submit() {
        include('admin/connection.php');
        $user_id = $_SESSION['SESS_MEMBER_ID'];

        if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
            $msg = "Form Already Submitted ";
            message($msg);
            return false;
        endif;
        $_SESSION['prevFormID'] = $_POST['user_from_id'];

        $sample_order_on = $_POST['sample_order_no'];
        $sl = $_POST['sl'];
        $element = $_POST['element'];
        $remarks = $this->Clean($_POST['remarks']);
        $entry_date = date("Y-m-d");
        $val = "";
		
				odbc_autocommit ( $conn_db, false );
		
		
		$srf_change_req_code = ReturnFieldValue ( "tbl_serial_manage", "", "srf_change_req_code+1" );
		
		odbc_exec($this->db,"UPDATE tbl_serial_manage SET srf_change_req_code=$srf_change_req_code ");

		        if(SeekRecord("[view_im_order_with_sample] "," order_id not in(select order_id from tbl_om_data where technical_sheet_status='Delivered to Floor') and  sample_order_no='$sample_order_on' ")==false && SeekRecord("view_im_order_with_sample","sample_order_no='$sample_order_on'  and im_status <>'Planned' and (isnull(shop_order_no,'') not in (select shop_order from IFS_CUSTOMER_ORDER_INV_JOIN))")==true){
        	?>
        	      <script language="javascript">	alert("Sorry, One or More order into floor which is connected with sample order no <?php echo $sample_order_on; ?>> ");</script>
        	<?php
        	
        	$this->change_request_form();
        	
        }else{

        $query = "INSERT INTO [tbl_sample_material_change_request]
			   ([sample_order_no]
			   ,[remarks]
                           ,[user_id]
			   ,[entry_date]
                           ,[status],srf_change_req_code)
				VALUES
			   ('$sample_order_on','$remarks','$user_id','$entry_date','Pending',$srf_change_req_code)";
        odbc_exec($conn_db, $query);
        if (isset($sl)) {
            foreach ($sl as $i => $sl1) {

                $element1 = $element[$i];
                $material1 = trim($this->Clean($_POST['material'][$i]));
                if ($material1 != "") {
                    $val.="('$sample_order_on','$element1','$material1','$user_id','$entry_date','Pending',$srf_change_req_code),";
                }
            }
            $val = rtrim($val, ',');
            if ($val != '') {
                $query = "INSERT INTO [tbl_sample_material_change_request_details]
			   ([sample_order_no]
			   ,[element]
			   ,[material]
			   ,[user_id]
			   ,[entry_date]
                           ,[status],srf_change_req_code)
				VALUES
			   $val";
                odbc_exec($conn_db, $query);
            }

            $this->bom_change_req_email($sample_order_on);

            if (!odbc_error()) {
                odbc_commit($conn_db);
                ?>
                <script language="javascript">	alert("sample change request save Successfully");</script>
                <?php
            } else {
                odbc_rollback($conn_db);
            }

            odbc_close($conn_db);

            $this->change_request_form();
        }
		}
    }

    public function Clean($input = null) {
        return str_replace("'", "", $input);
    }

    public function bom_change_req_email($sample_order_no = null) {

        include("admin/connection.php");
        $email_message = '';
        $to = $_SESSION['SESS_EMAIL'];
        $to_name = $_SESSION['SESS_NAME'];

        $sql = "SELECT *  FROM [tbl_user] WHERE user_area in('PD','OM') AND user_email is not null  ";

        $rs = odbc_exec($conn_db, $sql);

        if (!$rs) {
            exit("Error in SQL" . $rs);
        }

        while (odbc_fetch_row($rs)) {
            $r_email = odbc_result($rs, "user_email");
            $c = $r_email;
            $cc_to[] = $c;
        }

        $cc = implode(", ", $cc_to);

        $bom_no = ReturnFieldValue("tbl_sample_info", "sample_order_no='$sample_order_no'", "bom_no");

        $email_message = 'Dear Sir,<br/><br/>
        User ' . $to_name . ' has been sent a change request for Sample Order No.' . $sample_order_no . ' and BOM No . ' . $bom_no . '<br/>';

        $email_message.= '<br/><br/>';

        $query = "SELECT [element]  ,[material] FROM [tbl_sample_material_change_request_details]
			    WHERE [sample_order_no]='$sample_order_no' and [status]='Pending' ";
        $rs = odbc_exec($conn_db, $query);
        $rs2 = odbc_exec($conn_db, $query);
        if (best_odbc_num_rows($rs) > 0) {
            $email_message.= ODBCToHTMLTable($rs2, 'class="table table-bordered"', "");
        }


        $query = "SELECT distinct remarks FROM [tbl_sample_material_change_request]
			    WHERE [sample_order_no]='$sample_order_no' and [status]='Pending' ";
        $rs = odbc_exec($conn_db, $query);
        $rs2 = odbc_exec($conn_db, $query);
        if (best_odbc_num_rows($rs) > 0) {
            $email_message.= ODBCToHTMLTable($rs2, 'class="table table-bordered"', "");
        }

        $email_message.='<br>
<br>
Thanks.<br>
Order Management System
<br/>

<br/>
<i>*** This is system generated notification. Please do not reply. ***</i>
';

        $subject = 'Material Change Request.';


        $e_code = uniqid($_SESSION['SESS_MEMBER_ID']);
        $user_id = $_SESSION['SESS_MEMBER_ID'];

        $d_time = date('Y-m-d H:i:s');

        $SQL = "INSERT INTO [tbl_email]([e_from],[e_sub],[e_body],[e_code],[entry_date])
     VALUES
           ('$to' ,'$subject','$email_message','$e_code','$d_time')";

        odbc_exec($conn_db, $SQL);

        $sql = "SELECT * FROM [tbl_user]
  WHERE user_area in('OM')  AND user_email is not null ";

        $rs = odbc_exec($conn_db, $sql);

        $value = "('$e_code','$to','$user_id',1,'$d_time'),";

        while (odbc_fetch_row($rs)) {
            $e_user_id = odbc_result($rs, 'user_id');
            $e_user_email = odbc_result($rs, 'user_email');

            $value.=" ('$e_code','$e_user_email','$e_user_id',1,'$d_time'),";
        }
        $value = rtrim($value, ",");

        $Query = "INSERT INTO [tbl_email_status]
        ([e_code],[e_receiver],[e_receiver_id],[e_status],[e_update])
     VALUES
        $value";

        odbc_exec($conn_db, $Query);

        /* Store email end */

        e_mail($cc, $to, $subject, $email_message);
    }
	
	
	/**
	 * @id
	 * Remove change request
	 */
	public function remove_srf_change_request($id) {
		odbc_autocommit ( $this->db, false );
		
		odbc_exec ( $this->db, "INSERT INTO tbl_sample_material_change_request_history SELECT * from tbl_sample_material_change_request where srf_change_req_code=$id" );
		odbc_exec ( $this->db, "Delete from tbl_sample_material_change_request where srf_change_req_code=$id" );
		odbc_exec ( $this->db, "Delete from tbl_sample_material_change_request_details where srf_change_req_code=$id" );
		
		if (! odbc_error ()) {
			odbc_commit ( $this->db );
			echo '<script language="javascript">alert("Operation Successfully Complete");</script>';
		} else {
			odbc_rollback ( $this->db );
			echo '<script language="javascript">alert("Operation Fail");</script>';
		}
		odbc_close ( $this->db );
		
		$this->change_request_form ();
	}

    public function pending_sample_change_request() {
        $user_area = $_SESSION["SESS_AREA"];
        $condition = "";
        if ($user_area == "OM") {
            //$condition = " AND b.bom_group='GROUP 1' ";
			//$condition = " AND group_no='GROUP 1' ";
        }
        ?>
        <div id="sample_info_change" style="display:none">
            <?php
            include('admin/connection.php');
            $query = "SELECT a.* FROM [tbl_sample_info] a "
                    . ", tbl_bom b "
                    . " where a.bom_no=b.bom_no and a.sample_order_no "
                    . " in(select sample_order_no "
                    . "from tbl_sample_material_change_request"
                    . " where  status='pending')  $condition ";
					
			$query="SELECT a.* FROM [tbl_sample_info] a 
					where a.sample_order_no in(select sample_order_no from tbl_sample_material_change_request where status='pending')  $condition ";
       					
			$query="SELECT a.sample_order_id, a.season, a.season_year, a.sample_order_no
					, a.pd_sl_no, a.bom_no, a.apex_sales_part, a.last, a.pd FROM [tbl_sample_info] a 
					where a.sample_order_no in(select sample_order_no from tbl_sample_material_change_request where status='pending') 
			$condition ";
			
			$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']="CHANGE REQUEST PENDING LIST";
			$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$query;
				

            $rs = odbc_exec($conn_db, $query);
            ?>
            <div class="row-fluid">
                <div class="widget">
                	<div class="widget-title"><a href="write_excel.php" target="_blank" class="btn btn-default btn-mini"><i class="fa fa-file-excel-o fa-x"></i></a> </div>

                    <table class="table table-condensed table-datatable" id="datatable-1">
                        <thead>
                            <tr>
                                <td>SAMPLE ID</td>
                                <td>SEASON</td>
                                <td>SAMPLE ORDER NO</td>
                                <td>PD SERIAL NO</td>
                                <td>BOM NO</td>
                                <td>ARTICLE</td>
                                <td>LAST</td>
								<td>PD</td>
                                <td>ACTION</td>
                            </tr>
                        </thead>
                        <tbdoy>
                            <?php
                            while (odbc_fetch_row($rs)) {
                                 $bom=odbc_result($rs, "BOM_NO");
                                ?>

                                <tr>
                                    <td><?php echo odbc_result($rs, "sample_order_no"); ?></td>
                                    <td><?php echo odbc_result($rs, "season") . odbc_result($rs, "season_year"); ?></td>
                                    <td><?php echo odbc_result($rs, "sample_order_no"); ?></td>
                                    <td><?php echo odbc_result($rs, "pd_sl_no"); ?></td>
                                    <td><?php echo  $bom; ?></td>
                                    <td><?php echo odbc_result($rs, "apex_sales_part"); ?></td>
                                    <td><?php echo odbc_result($rs, "last"); ?></td>
									<td><?php echo odbc_result($rs, "pd"); ?></td>
                                    <td>

                                    <!-- Add: abid, Date: 28 Nov, 2016-->
                                    <?php
                                    if(SeekRecord("[view_im_order_with_sample] "," order_id not in(select order_id from tbl_om_data where technical_sheet_status='Delivered to Floor') and  BOM_no='$bom'")==false && SeekRecord("view_im_order_with_sample","BOM_no='$bom'  and im_status <>'Planned' and (isnull(shop_order_no,'') not in (select shop_order from IFS_CUSTOMER_ORDER_INV_JOIN))")==true){
                                        ?>
                                            TS in Floor
                                        <?php
                                    }else{
                                        ?>
                                        <form method="POST" name="pd_bom_update_on_change_req" action="techsheet.php">
                                            <input type="hidden" name="sql" value="pd_bom_update_on_change_req"/>
                                            <input type="hidden" name="sample_order_no" value="<?php echo odbc_result($rs, "sample_order_no"); ?>">
                                            <input type="hidden" name="bom_no" value="<?php echo odbc_result($rs, "bom_no"); ?>">

                                            <button type="submit" class="btn btn-small"><i class="fa fa-edit"></i></button>
                                        </form>

                                        <?php
                                    }
                                    ?>

                                </tr>
                                <?php
                            }
                            ?>
                            </tbody>
                    </table>

                </div>
            </div>
        </div>

        <script>
            $(function () {
                $("#sample_info_change").dialog({
                    height: "auto",
                    width: "auto",
                    modal: true,
                    title: "PENDING SAMPLE LIST FOR CHANGE INFO",
                    position: "top"
                });
            });
        </SCRIPT>
        <?php
    }

    public function pd_bom_update_on_change_req() {

        include('admin/connection.php');

        $bom_no = $_POST['bom_no'];
        $sample_order_no = $_POST['sample_order_no'];
        ?>

        <form method="POST" action="techsheet.php" class="form-horizontal" enctype="multipart/form-data" role="form" name="bom_edit_form"  autocomplete="off" onKeyPress="return disableEnterKey(event)" >
            <input type="hidden" name="sql" value="Sample_change_request_complete">
            <input type="hidden" name="action" value="bom_update">
            <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />

            <div class="sidebar">
                <ul>				
                    <li>
                        <a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a>
                    </li>
                    <li>
                        <a ><span id="bom_structure_search_criteria"><i class="fa fa-search fa-2x text-center"></i> </a> </span>
                    </li>
                    <li>
                        <a href="#" onclick="document.forms['bom_edit_form'].submit();
                                        return false;"><i class="fa fa-save fa-2x text-center"></i></a>
                    </li>
                    <li>
                        <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
                    </li>

                    <span id="load"></span>
                </ul>
            </div>

            <div class="main-area">
                <div class="table-content">
                    <div class="row-fluid">
                        <div class="col-sm-4" id="sample_info" >
                            <div class="panel panel-info">
                                <div class="panel-heading">
                                    <STRONG> Requested Change Info  </STRONG>
                                    <span class="pull-right">
                                        Sample :<?php echo $sample_order_no; ?>
                                        <input type="hidden" name="sample_order_no" value="<?php echo $sample_order_no; ?>">
                                    </span>

                                </div>
                                <div class="panel-body">

                                    <?php
                                    $query = "SELECT [element]  ,[material], status FROM [tbl_sample_material_change_request_details]
			    WHERE [sample_order_no]='$sample_order_no'";
                                    $rs = odbc_exec($conn_db, $query);
                                    $rs2 = odbc_exec($conn_db, $query);
                                    if (best_odbc_num_rows($rs) > 0) {
                                        echo ODBCToHTMLTable($rs2, 'class="table table-bordered"', "");
                                    }


                                    $query = "SELECT distinct remarks, status,CONVERT(NVARCHAR, entry_date, 106)Entry_Date FROM [tbl_sample_material_change_request]
			    WHERE [sample_order_no]='$sample_order_no'";
                                    $rs = odbc_exec($conn_db, $query);
                                    $rs2 = odbc_exec($conn_db, $query);
                                    if (best_odbc_num_rows($rs) > 0) {
                                        echo ODBCToHTMLTable($rs2, 'class="table table-bordered"', "");
                                    }
                                    ?>


                                </div>
                            </div><!---panel-->
                        </div><!---col-sm-4-->

                        <div class="col-sm-8" id="details">

                            <?php
                            include('admin/connection.php');
//                     Stop 14 02 2016 by abid
//                    $sql = "select top 1 a.* from
//			dbo.tbl_BOM a
//			WHERE a.BOM_NO=$bom_no";
//                     New add 14 02 2016 by abid
                            $sql = "SELECT * FROM tbl_bom_master WHERE BOM_NO=$bom_no";

                            $rs = odbc_exec($conn_db, $sql);
                            if (!$rs) {
                                exit("Error in SQL" . $rs);
                            }
                            while (odbc_fetch_row($rs)) {
                                $BOM_NO = odbc_result($rs, "BOM_NO");
                                $APEX_SALES_PART = odbc_result($rs, "APEX_SALES_PART");
                                $LAST = odbc_result($rs, "LAST");
                                $REVISION = odbc_result($rs, "REVISION");
                                $ALTERNATIVENO = odbc_result($rs, "ALTERNATIVENO");
                                $old_apex_article = ReturnFieldValue("tbl_article_last", "APEX_SALES_PART='$APEX_SALES_PART'", "old_apex_article");

                                $bom_group = odbc_result($rs, "bom_group");

                                $note = odbc_result($rs, "note");
                                $sock_knife_no = odbc_result($rs, "sock_knife_no");
                            }
                            ?>

                            <div class="row-fluid">
                                <div class="col-sm-12">
                                    <div class="widget">
                                        <div class="widget-title">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div id="coll" class="btn btn-default" title="Sample Entry Form Hide/Show"><i class="fa fa-expand"></i></div>
                                                    <strong>ARTICLE : </strong>
                                                    <input type="text" id="hidden_article" class="input-medium" name="hidden_article" value="<?php echo $APEX_SALES_PART; ?>"/>
                                                    <strong>OLD ARTICLE : </strong>
                                                    <input type="text" id="old_apex_article" class="input-small" name="old_apex_article" value="<?php echo $old_apex_article; ?>"/>
                                                    <strong>LAST : </strong>
                                                    <input type="text" id="hidden_last" name="hidden_last" class="input-small" value="<?php echo $LAST; ?>"/>
                                                    <strong>REVISION : </strong>
                                                    <input type="text" id="hidden_revision" class="qty" name="hidden_revision" value="<?php echo $REVISION; ?>"/>
                                                    <strong>ALTERNATIVE :</strong>
                                                    <input type="text" id="hidden_alternation" class="qty" name="hidden_alternation" value="<?php echo $ALTERNATIVENO; ?>"/>
                                                    <input type="hidden" name="BOM_NO" value="<?php echo $bom_no; ?>" />
                                                    <strong>GROUP :</strong>
                                                    <select  id="bom_group" name="bom_group" class="input-small">
                                                        <option value=""  <?php
                                                        if ($bom_group == "") {
                                                            echo "SELECTED";
                                                        }
                                                        ?>></option>
                                                        <option value="GROUP 1" <?php
                                                        if ($bom_group == "GROUP 1") {
                                                            echo "SELECTED";
                                                        }
                                                        ?>>GROUP 1</option>
                                                        <option value="GROUP 2" <?php
                                                        if ($bom_group == "GROUP 2") {
                                                            echo "SELECTED";
                                                        }
                                                        ?>>GROUP 2</option>
                                                        <option value="GROUP 3" <?php
                                                        if ($bom_group == "GROUP 3") {
                                                            echo "SELECTED";
                                                        }
                                                        ?>>GROUP 3</option>
                                                    </select>
                                                    Knife No: <input type="text" name="sock_knife_no" class="input-small" value="<?php echo $sock_knife_no; ?>"/>
                                                    <div class="pull-right"><input type="checkbox" name="create_copy"> COPY</div>
                                                    <textarea id="note" name="note" class="form-control" placeholder="Note"><?php echo $note; ?></textarea>


                                                </div>
                                                <!-- <div class="col-sm-1">
                                                    <div class="pull-right"><input type="checkbox"  name="get_rate" value="get_rate" />With Rate</div>
                                                </div>-->

                                            </div>
                                        </div>
                                        <div class="padded">
                                            <span id="load"></span>
                                            <div id="tabs">
                                                <ul>
                                                    <?php
                                                    include('admin/connection.php');
                                                    $sql = " select a.SECTION ,b.code from
                                                    dbo.tbl_part_material a
                                                    left join
                                                    tbl_element_section b
                                                    on a.SECTION=b.element_section
                                                    group by a.SECTION,b.code
                                                    order by b.code";

                                                    $rs = odbc_exec($conn_db, $sql);
                                                    if (!$rs) {
                                                        exit("Error in SQL" . $rs);
                                                    }
                                                    $section_array = array();
                                                    while (odbc_fetch_row($rs)) {
                                                        $section = trim(odbc_result($rs, "SECTION"));

                                                        echo '<li><a href="#' . mb_strtoupper($section) . '">' . mb_strtoupper($section) . '</a></li>';
                                                        $section_array[] = mb_strtoupper($section);
                                                    }
                                                    echo '<li ><a href="#IMAGE">IMAGE</a></li>';
                                                    ?>
                                                </ul>
                                                <!-- for dynamic tab sheet-->
                                                <?php
                                                foreach ($section_array as $key => $sec) {
                                                    echo '<div class ="content" id="' . $sec . '">';
                                                    $sql = " SELECT AA.SL, AA.CODE, AA.SECTION, AA.ELEMENT, AA.ELEMENT_TYPE, AA.MATERIAL,  AA.MATERIALDESC, AA.QUANTITY, AA.UOM, AA.STARTING_CODE, AA.position, AA.finish_type, AA.stampa_code, AA.op_no
                                                    FROM 
                                                                 (SELECT b.SL, b.CODE, b.SECTION , b.ELEMENT, b.ELEMENT_TYPE, a.MATERIAL , a.MATERIALDESC, a.QUANTITY, a.UOM, b.STARTING_CODE
                                                                         ,a.position, a.finish_type, a.stampa_code, a.op_no
                                                                         FROM tbl_part_material  b   
                                                                         LEFT OUTER JOIN tbl_BOM a 
                                                                         ON b.code=a.ELEMENT_CODE AND a.ELEMENT_SECTION=b.section AND a.BOM_NO='$bom_no'
                                                                 ) AA 
                                                   WHERE AA.section ='$sec' ORDER BY AA.CODE";

                                                    $rs = odbc_exec($conn_db, $sql);
                                                    if (!$rs) {
                                                        exit("Error in SQL" . $rs);
                                                    }
                                                    $section_array = array();
                                                    $total = odbc_num_rows($rs);
                                                    ?>
                                                    <table class="table table-condensed table-hover">
                                                        <thead>
                                                            <tr style="border:1px solid gray; padding:5px; ">
                                                                <th class="text-center"style="border:1px solid gray; padding:3px; ">Sl</th>
                                                                <th class="text-center"style="border:1px solid gray; padding:3px; ">Element</th>
                                                                <th class="text-center"style="border:1px solid gray; padding:3px; " colspan="2">Material</th>
                                                                <th class="text-center"style="border:1px solid gray; padding:3px; ">Position</th>
                                                                <th class="text-center"style="border:1px solid gray; padding:3px; ">Finish Type</th>
                                                                <th class="text-center"style="border:1px solid gray; padding:3px; ">Stampa Code</th>
                                                                <th class="text-center"style="border:1px solid gray; padding:3px; ">Quantity</th>
                                                                <th class="text-center"style="border:1px solid gray; padding:3px; ">UM</th>
                                                                <th class="text-center"style="border:1px solid gray; padding:3px; ">OP No</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody style="padding:5px;">
                                                            <?php
                                                            while (odbc_fetch_row($rs)) {
                                                                $sl = odbc_result($rs, "SL");
                                                                $code = odbc_result($rs, "CODE");
                                                                $element = odbc_result($rs, "ELEMENT");
                                                                $material = odbc_result($rs, "MATERIAL");
                                                                $MATERIALDESC = odbc_result($rs, "MATERIALDESC");
                                                                $STARTING_CODE = odbc_result($rs, "STARTING_CODE");
                                                                $um = odbc_result($rs, "UOM");
                                                                $quantity = round(odbc_result($rs, "QUANTITY"), 3);
                                                                $element_type = odbc_result($rs, "ELEMENT_TYPE");
                                                                $position = odbc_result($rs, "position");
                                                                $finish_type = odbc_result($rs, "finish_type");
                                                                $stampa_code = odbc_result($rs, "stampa_code");
                                                                $op_no = odbc_result($rs, "op_no");

                                                                if ($element_type == 'COMMON') {
                                                                    $bgcolor = "#645383";
                                                                } else {
                                                                    $bgcolor = "#3E3e3e";
                                                                }

                                                                $style = '';
                                                                if (strlen($material) > 0)
                                                                    $style = 'style="color:GREEN;"';
                                                                ?>
                                                                <tr style="border:1px solid gray; padding:5px; ">
                                                                    <td style="background-color:#CDCDCD;">
                                                                        <span id="arrow_<?php echo $code; ?>"><?php echo $code; ?>
                                                                            <input type="hidden" name="element_sl[]" value="<?php echo $sl; ?>" />
                                                                    </td>
                                                                    <td style="background-color:#CDCDCD;">
                                                                        <input type="hidden" name="code<?php echo $sl; ?>" value="<?php echo $code; ?>" />
                                                                        <input type="hidden" name="section<?php echo $sl; ?>" value="<?php echo $sec; ?>" />
                                                                        <input type="hidden" name="element<?php echo $sl; ?>" value="<?php echo $element; ?>" />
                                                                        <input type="hidden" class="hidden_code" id="startingcode_<?php echo $sl; ?>" value="<?php echo $STARTING_CODE; ?>"/>
                                                                        <?php echo $element; ?>
                                                                    </td>
                                                                    <td>
                                                                        <input type="text"  class="material form-control clr" id="material_<?php echo $sl; ?>" placeholder="Code" name="material<?php echo $sl; ?>" value="<?php echo $material; ?>" />
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" class=" MATERIALDESC form-control clr" id="MATERIALDESC_<?php echo $sl; ?>" placeholder="Description" name="MATERIALDESC<?php echo $sl; ?>"  value="<?php echo $MATERIALDESC; ?>" />
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" class="form-control position clr" name="position<?php echo $sl; ?>"  id="position<?php echo $sl; ?>" value="<?php echo $position; ?>"/>
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" class="form-control finish_type clr" name="finish_type<?php echo $sl; ?>"  id="finish_type<?php echo $sl; ?>" value="<?php echo $finish_type; ?>" />
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" class="form-control stampa_code clr" name="stampa_code<?php echo $sl; ?>"  id="stampa_code<?php echo $sl; ?>" value="<?php echo $stampa_code; ?>"/>
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" class="form-control input-mini clr" name="quantity<?php echo $sl; ?>"  id="quantity<?php echo $sl; ?>" value="<?php echo $quantity; ?>" onkeypress="return isNumberKey(event)" />
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" class="form-control input-mini clr"  name="um<?php echo $sl; ?>"  id="um<?php echo $sl; ?>"  value="<?php echo $um; ?>"/>
                                                                    </td>

                                                                    <td>
                                                                        <input type="text" class="form-control input-mini op_no clr"  name="op_no<?php echo $sl; ?>"  id="op_no<?php echo $sl; ?>"  value="<?php echo $op_no; ?>"/>
                                                                    </td>
                                                                </tr>                                                       
                                                                <?php
                                                            }//End While
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <?php
                                            }//End Section loop
                                            ?>
                                            <div id="IMAGE">
                                                <div class="widget">
                                                    <div class="widget-title">
                                                        Upload Image
                                                    </div>
                                                    <div class="padded">
                                                        <?php
                                                        $sql = " SELECT [bom_no]
                                                            ,[field_name]
                                                            ,[file_name]
                                                            ,[file_path]
                                                            ,[entry_date]
                                                            ,[user_id] FROM [tbl_bom_img_path] WHERE BOM_NO=$bom_no order by sl";

                                                        $rs = odbc_exec($conn_db, $sql);
                                                        if (!$rs) {
                                                            exit("Error in SQL" . $rs);
                                                        }

                                                        while (odbc_fetch_row($rs)) {
                                                            $field_name = trim(odbc_result($rs, 'field_name'));
                                                            $file_name = trim(odbc_result($rs, 'file_name'));
                                                            $file_path = trim(odbc_result($rs, 'file_path'));
                                                            if ($file_path == '') {
                                                                $file_path = '#';
                                                            }
                                                            ?>
                                                            <h3><?php echo strtoupper($field_name); ?> :</h3><input type='file' name="<?php echo strtolower($field_name); ?>_img"  accept="image/x-png, image/gif, image/jpeg" onchange="IMGreadURL(this, '<?php echo $field_name; ?>_img');" />
                                                            <br/><input type="checkbox" name="chk_<?php echo strtoupper($field_name); ?>" <?php if (strlen($file_name) < 1) echo "checked='checked'"; ?>/> Check for Remove Image
                                                            <img id="<?php echo strtoupper($field_name); ?>_img" src="<?php echo $file_path; ?>" alt=""  class="img-thumbnail img-responsive "   />

                                                            <?php
                                                        }
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- for dynamic tab sheet-->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <?php
    }

    public function Sample_change_request_complete() {
        include("admin/connection.php");
        odbc_autocommit($conn_db, false);
        $sample_order_no = $_POST['sample_order_no'];

        if (isset($sample_order_no)) {
            $query = "UPDATE [tbl_sample_material_change_request]
               SET status='complete'
             WHERE [sample_order_no]='$sample_order_no' and status='Pending'";
            odbc_exec($conn_db, $query);

            $query = "UPDATE [tbl_sample_material_change_request_details]
               SET status='complete'
             WHERE [sample_order_no]='$sample_order_no' and status='Pending'";
            odbc_exec($conn_db, $query);

            bom_edit_submit();
        }
    }

    public function sample_migrate() {
        require 'admin/connection.php';
        ?>
        <form method="post" action="techsheet.php" id="sample_migrate_form" onKeyPress="return disableEnterKey(event)">
            <input type="hidden" name="sql" value="sample_migrate_submit"/>
            <input type="hidden" name="user_from_id" value="<?php echo uniqid(); ?>"/>
            <div class="sidebar">
                <ul>
                    <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
                    <li><a href="home.php?m=<?php echo md5('sample_details_search_form'); ?>"><img alt="" src="images/search.png" title="Search"></a></li>
                    <li>
                        <a><button class="btn btn-link" type="submit"> <i class="fa fa-save fa-2x"></i></button></a>  
                           <!--<a href="#" onclick="document.forms['sample_migrate_form'].submit();  return false;"><i class="fa fa-save fa-2x text-center"></i></a>-->
                    </li>
                    <li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                </ul>
            </div>
            <div class="main-area">
                <div class="table-content">
                    <div class="headerbar">
                        <div>
                            <h4>Sample Change Request Form</h4>
                        </div>
                    </div>		
                    <div class="container-fluid">
                        <div class="row-fluid">
                            <div class="col-md-2">
                                <div class="widget">
                                    <div class="widget-title">

                                    </div>
                                    <div class="padded">
                                        <label>Sample Order ID</label>
                                          <input type="test" name="sample_order_id" class="form-control" id="sample_order_id" required/>
                                        <?php
                                        //$sql = "SELECT sample_order_id FROM tbl_sample_order where valid=1";
                                        ?>
                                       <!--  <select name="sample_order_id" class="form-control" id="sample_order_id" required>
                                            <?php
                                          /*  $rs = odbc_exec($conn_db, $sql);
                                            while (odbc_fetch_row($rs)) {
                                                $srf_no = odbc_result($rs, "sample_order_id");
                                                echo '<option value="' . $srf_no . '">' . $srf_no . '</option>';
                                            }*/
                                            ?>        
                                        </select>                                         -->
                                        <!-- <input class="" id="srf_no" required data-items="15" data-provide="typeahead" autocomplete="off" name="sample_order_id" placeholder="" data-source="[<?php echo $type_ahead_data; ?>]" type="text">-->                                       
                                        <label>BOM No</label>
                                        <input type="text" class="form-control" name="BOM_No" id="BOM_No" required/>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-10 hide" id="dtls">
                                <div class="widget">
                                    <div class="widget-title">
                                        Sample Details
                                    </div>
                                    <div class="padded" id="sample_details">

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

    function sample_migrate_submit() {

        if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
            $msg = "Form Already Submitted ";
            message($msg);
            return false;
        endif;
        $_SESSION['prevFormID'] = $_POST['user_from_id'];

        $sample_order_id = $_POST['sample_order_id'];
        $BOM_No = $_POST['BOM_No'];

        $entry_date = date('Y-m-d');

        if ($this->sample_migrate_process($sample_order_id, $BOM_No, $entry_date)) {
            $this->sample_migrate();
        }
    }

    function sample_migrate_process($sample_order_id, $BOM_No, $entry_date) {

        require 'admin/connection.php';
        $Return = odbc_autocommit($conn_db, FALSE);

        $sql = " INSERT INTO tbl_sample_info(
		[sample_order_id]
                ,[sample_order_no]
                ,[cust_code]
                ,[cust_name]
                ,[apex_sales_part]
                ,[old_apex_aritcle]
                ,[last]
                ,[pair]
                ,[size]
                ,[sock_label]
                ,[sock_design]
                ,[request_date]
                ,[delivery_date]
                ,[pd]
                ,[dispatch_date]
                ,[sample_status]
                ,[approval]
                ,[agent_responsable]
                ,[remarks]
                ,[picture]
                ,[valid]
                ,[user_name]
                ,[entry_date]
                ,[update_date]
                ,[sample_type]
                ,[awb_no]
                ,[approved_date]
                ,[remarks2]
                ,[remarks3]
                ,[awb_no2]
                ,[sample_cat]
                ,[sample_cat_status]
                ,[sample_cat_status_date]
                ,[pd_sl_no]
                , [release_status]
                ,[season]
                ,[season_year]
                , [article_order_type]
                ,[BOM_No]
                ,bom_status
                ,[bom_connect_date]
				,[group_no]
				,[pre_group_no]
				,[gds_spec_receive_date]
				,[gds_rev_spec_receive_date]
				)

          SELECT [sample_order_id]
                ,[sample_order_no]
                ,[cust_code]
                ,[cust_name]
                ,[apex_sales_part]
                ,[old_apex_aritcle]
                ,[last]
                ,[pair]
                ,[size]
                ,[sock_label]
                ,[sock_design]
                ,[request_date]
                ,[delivery_date]
                ,[pd]
                ,[dispatch_date]
                ,[sample_status]
                ,[approval]
                ,[agent_responsable]
                ,[remarks]
                ,[picture]
                ,[valid]
                ,[user_name]
                ,[entry_date]
                ,[update_date]
                ,[sample_type]
                ,[awb_no]
                ,[approved_date]
                ,[remarks2]
                ,[remarks3]
                ,[awb_no2]
                ,[sample_cat]
                ,[sample_cat_status]
                ,[sample_cat_status_date]
                ,[pd_sl_no]
                ,'PLANNED' as [release_status]
                , left([sample_order_no],2)[season]
                ,cast( ( SUBSTRING([sample_order_no],3,2)) as int)[season_year]
                ,'old' [article_order_type]
                ,'$BOM_No' [BOM_No]
                ,''    bom_status
                ,'$entry_date'
				,[group_no]
				,[pre_group_no]
				,[gds_spec_receive_date]
				,[gds_rev_spec_receive_date]
            FROM tbl_sample_order
            where sample_order_id=$sample_order_id";

        odbc_exec($conn_db, $sql);

        $sql_history = "INSERT INTO tbl_sample_order_history SELECT * FROM tbl_sample_order where sample_order_id=$sample_order_id";
        odbc_exec($conn_db, $sql_history);

        $sql = " delete FROM tbl_sample_order  where sample_order_id=$sample_order_id";

        odbc_exec($conn_db, $sql);
		
		
		
        //Sample Release

            $sql = "UPDATE tbl_sample_info 
                    SET release_status='RELEASED' 
                    WHERE sample_order_id=$sample_order_id";

            odbc_exec($conn_db, $sql);

            $query = "DELETE FROM [tbl_released_sample_info]
                      WHERE sample_order_id=$sample_order_id";
            odbc_exec($conn_db, $query);

            $query = "INSERT INTO [tbl_released_sample_info]
                     SELECT * FROM tbl_sample_info WHERE sample_order_id=$sample_order_id";

            odbc_exec($conn_db, $query);
        //Sample Release end
           


        if (!odbc_error()) {
            odbc_commit($conn_db);
            echo '<script language="javascript">alert("Operation Successfully completed for sample - ' . $sample_order_id . ');	</script>';
			 sample_release_email($sample_order_id);
		} else {
            odbc_rollback($conn_db);
            echo '<script language="javascript">alert("Operation Fail sample - ' . $sample_order_id . '");	</script>';
        }
        odbc_close($conn_db);
    }

    function report_on_sample_change() {
        require 'admin/connection.php';
        ?>
        <form method="post" action="techsheet.php" id="change_request_form" onKeyPress="return disableEnterKey(event)">
            <input type="hidden" name="sql" value="report_on_sample_change_submit"/>
            <input type="hidden" name="user_from_id" value="<?php echo uniqid(); ?>"/>
            <div class="sidebar">
                <ul>
                    <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
                    <li><a href="home.php?m=<?php echo md5('sample_details_search_form'); ?>"><img alt="" src="images/search.png" title="Search"></a></li>
                    <li>
                    <!-- <a><button class="btn btn-link" type="submit"> <i class="fa fa-save fa-2x"></i></button></a>  -->
                        <a href="#" onclick="document.forms['change_request_form'].submit();  return false;"><i class="fa fa-save fa-2x text-center"></i></a>
                    </li>
                    <li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                </ul>
            </div>
            <div class="main-area">
                <div class="table-content">
                    <div class="headerbar">
                        <div>
                            <h4>Sample Change Request</h4>
                        </div>
                    </div>		
                    <div class="container-fluid">
                        <div class="row-fluid">
                            <div class="col-md-3">
                                <div class="widget">
                                    <div class="widget-title">
                                        Search Parameter
                                    </div>
                                    <div class="padded">

                                        <table>

                                            <tr>
                                                <td>
                                                    <span class="label label-info"><input type="checkbox" name="chk_sample_order_no"> Sample Order No </span>
                                                    <input type="text" name="sample_order_no" >
                                                </td>
                                            </tr>

                                            <tr>
                                                <td>
                                                    <span class="label label-danger"><input type="checkbox" name="chk_cust"> Customer </span>
                                                    <select name="cust_code">
                                                        <?php
                                                        $sql = "SELECT * FroM tbl_customer";
                                                        $rs = odbc_exec($conn_db, $sql);
                                                        while (odbc_fetch_row($rs)) {
                                                            echo '<option value="' . odbc_result($rs, "cust_code") . '">' . odbc_result($rs, "cust_name") . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </td>
                                            </tr>



                                            <tr>
                                                <td>
                                                    <span class="label label-warning"><input type="checkbox" name="chk_entry_date"> Entry Date </span>
                                                    <input type="text" name="entry_date" class="datepicker">
                                                </td>
                                            </tr>

                                            <tr>
                                                <td>
                                                    <span class="label label-success"><input type="checkbox" name="chk_status"> Status </span>
                                                    <select name="status">
                                                        <option value="complete">Complete</option>
                                                        <option value="Pending">Pending</option>
                                                    </select>
                                                </td>
                                            </tr>

                                        </table>

                                    </div>

                                    <div class="panel-footer">
                                        <button type="submit" class=" btn btn-primary">Submit </button>
                                    </div>
                                </div>
                            </div>

                            </form>

                            <?php
                        }

                        function report_on_sample_change_submit() {
                            require("admin/connection.php");
                            $condition = "";
                            $search_crite = "";
                            if (isset($_POST["chk_sample_order_no"])) {
                                $sample_order_no = $_POST['sample_order_no'];
                                $condition.= " AND sc.sample_order_no like ('$sample_order_no%') ";
                                $search_crite.='<span class="label label-info"> Sample Order No : ' . $sample_order_no . '</span>';
                            }
                            if (isset($_POST["chk_entry_date"])) {
                                $entry_date = $_POST['entry_date'];
                                $condition.= " AND sc.entry_date='$entry_date' ";
                                $search_crite.='<span class="label label-warning"> Entry Date : ' . $entry_date . '</span>';
                            }
                            if (isset($_POST["chk_status"])) {
                                $status = $_POST['status'];
                                $condition.= " AND sc.status='$status' ";
                                $search_crite.='<span class="label label-success"> Status : ' . $status . '</span>';
                            }
                            if (isset($_POST["chk_cust"])) {
                                $cust_code = $_POST['cust_code'];
                                $condition.= " AND si.cust_code='$cust_code' ";
                                $search_crite.='<span class="label label-danger"> Customer : ' . $cust_code . '</span>';
                            }
                            $sql = " SELECT sc.sample_order_no, si.cust_code, 
                                        si.cust_name, sc.entry_date, sc.status, sc.remarks, d.element, d.material
                                            FROM tbl_sample_material_change_request sc 
                                            left outer join tbl_sample_info si on sc.sample_order_no=si.sample_order_no
                                            left outer join tbl_sample_material_change_request_details d on d.sample_order_no= sc.sample_order_no
                                        WHERE si.cust_code<>'' $condition";

                           $sql = " SELECT sc.sample_order_no, si.cust_code, 
                                    si.cust_name, sc.entry_date, sc.status, sc.remarks, d.element, d.material
                                    , bm.bom_group, si.BOM_no, si.release_status as bom_status
                                    , ord.shop_order_no, ord.spec_status ,
                                     case when ord.spec_status=0 and si.release_status='Complete' then 'Complete by PD'
                                        when ord.spec_status=1 and si.release_status='Complete' then 'Verified by IB'
                                        when ord.spec_status=2 and si.release_status='Complete' then 'Delivered to Floor'
                                        when ord.spec_status=3 and si.release_status='Complete' then 'Open for Edit by PD'
                                        when ord.spec_status=4 and si.release_status='Complete' then 'Open For Edit by IB'
                                        when ord.spec_status=5 and si.release_status='Complete' then 'Review verified by IB'
                                        when ord.spec_status=6 and si.release_status='Complete' then 'Delivered to Floor with Revision'
                                     end SpecSheetStatus
                                        FROM tbl_sample_material_change_request sc 
                                        left outer join tbl_sample_info si on sc.sample_order_no=si.sample_order_no
                                        left outer join tbl_sample_material_change_request_details d on d.sample_order_no= sc.sample_order_no
                                        left outer join tbl_bom_master bm on si.BOM_no=bm.bom_no
                                        left outer join tbl_released_order_om ord on ord.sample_order_no=si.sample_order_no
                                        WHERE si.cust_code<>'' $condition";



                            $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'Sample Change Request';
                            $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;


                            $rs = odbc_exec($conn_db, $sql);
                            ?>
                            <div class="col-md-9">
                                <div class="widget">
                                    <div class="widget-title">
                                        <a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>
                                        <?php
                                        echo $search_crite;
                                        ?>
                                    </div>
                                    <div class="padded table-responsive">
                                        <?php
                                        echo ODBCToHTMLTable($rs, 'class="table table-bordered datatable table-heading" id="datatable-1"', "");
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }

        function sample_article_without_bom() {
            ?>

            <div class="sidebar">
                <ul>
                    <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
                    <li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                </ul>
            </div>
            <div class="main-area">
                <div class="table-content">
                    <div class="headerbar">
                        <div>
                            <h4>Sample Article Where BOM is not available</h4>
                        </div>
                    </div>		
                    <div class="container-fluid">
                        <div class="row-fluid">
                            <div class="col-md-3">
                                <div class="widget">
                                    <div class="widget-title">
                                        Season
                                    </div>
                                    <div class="padded">
                                        <select class="input-small season" id="ord_season" name="ord_season">
                                            <option>AW</option>
                                            <option>SS</option>
                                        </select>
                                        <select class="input-small season" id="ord_season_year" name="ord_season_year">
                                            <option>14</option>
                                            <option>15</option>
                                            <option>16</option>
                                            <option>17</option>
                                            <option>18</option>
                                            <option>19</option>
                                            <option>20</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-9" id="s_article_w_bom">


                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php
        }

        /*         * *
          Method: Previous season article's GROUP update in Ssample and BOM
          Auther: Abid
          Date: 18 July, 2016
         * * */

        function list_of_srf_for_group_update() {

            require("admin/connection.php");

            $sql = "select distinct ord.cust_name, ord.sample_order_no, sam.sample_order_id, ord.apex_sales_part, ord.old_apex_aritcle, ar.last, ar.season_of_last, sam.Bom_no
					from tbl_order ord 
					left outer join
					VIEW_SAMPLE_ALL sam on ord.sample_order_no=sam.sample_order_no
					left outer join 
					tbl_article_last ar on ar.apex_sales_part=ord.apex_sales_part 
					, tbl_serial_manage sm
					where ord.sample_order_no not like( sm.season+ CONVERT(nvarchar(10), sm.season_year)+'%')  
					and ord.ord_season+CONVERT(nvarchar(10), ord.ord_season_year)=sm.season+ CONVERT(nvarchar(10), sm.season_year)
					and (sam.group_no<>'GROUP 3' or sam.group_no is null) 
					and ord.order_status=1
					";
            $rs = odbc_exec($conn_db, $sql);
            ?>

            <div class="sidebar">
                <ul>
                    <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
                    <li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                </ul>
            </div>
            <div class="main-area">
                <div class="table-content">
                    <div class="headerbar">
                        <div>
                            <h4>List for Article Group Update</h4> 
                        </div>
                    </div>		
                    <div class="container-fluid">
                        <div class="row-fluid">
                            <div class="col-md-12">
                                <form method="post" action="techsheet.php">
                                    <input type="hidden" name="sql" value="list_of_srf_for_group_update_submit">
                                    <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />


                                    <div class="widget">
                                        <div class="widget-title">
                                            Article Group Update <input type="checkbox" id="checkall"> All
                                            <span class="pull-right"><button type="submit" class="btn btn-warning">Change Group </button></span>

                                        </div>
                                        <div class="padded table-responsive">
                                            <table class="table table-bordered table-condensed" id="checkboxes">
                                                <thead>
                                                    <tr>
                                                        <th>Customer</th>
                                                        <th>Sample Order No</th>
                                                        <th>Sample Order ID</th>
                                                        <th>Apex Sales Part</th>
                                                        <th>Old Apex Article</th>
                                                        <th>Last</th>
                                                        <th>BOM</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    while (odbc_fetch_row($rs)) {
                                                        echo '<tr>
                                                                <td><input type="checkbox" name="sample_order_id[]" class="chkbox" value="' . odbc_result($rs, "sample_order_id") . '" checked="checked"> ' . odbc_result($rs, "cust_name") . '</td>
                                                                <td>' . odbc_result($rs, "sample_order_no") . '</td>
                                                                <td>' . odbc_result($rs, "sample_order_id") . '</td>
                                                                <td>' . odbc_result($rs, "apex_sales_part") . '</td>
                                                                <td>' . odbc_result($rs, "old_apex_aritcle") . '</td>
                                                                <td>' . odbc_result($rs, "last") . '</td>
                                                                <td><input type="hidden" name="bom_no' . odbc_result($rs, "sample_order_id") . '" value="' . odbc_result($rs, "bom_no") . '">' . odbc_result($rs, "bom_no") . '
                                                                </td>
                                                        </tr>';
                                                    }
                                                    ?>
                                                </tbody>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <?php
        }

        function list_of_srf_for_group_update_submit() {
            require('admin/connection.php');
            $Return = odbc_autocommit($conn_db, FALSE);

            if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
                $msg = "Form Already Submitted ";
                message($msg);
                return false;
            endif;
            $_SESSION['prevFormID'] = $_POST['user_from_id'];
		
		$sample_d = "";
		$bom = "";
		foreach ( $_POST ['sample_order_id'] as $k => $val ) {
			$val=trim($val);
			$sample_d.= $val . "','";
			
			if ($_POST ['bom_no' . $val] != "") {
				$bom .= $_POST ['bom_no' . $val] . ",";
			}
		}
		 $sample_id ="'". rtrim (str_replace("'',", "", $sample_d), ",'")."'";
		
		 $boms = ltrim ( rtrim ($bom, ","),",");
		
            if ($sample_id != "") {
                $sql = "INSERT INTO tbl_sample_info_history 
						SELECT * FROM tbl_sample_info WHERE sample_order_id in($sample_id)";
                odbc_exec($conn_db, $sql);

                $sql = "INSERT INTO tbl_sample_order_history 
						SELECT * FROM tbl_sample_order WHERE sample_order_id in($sample_id)";
                odbc_exec($conn_db, $sql);

                $sql = "UPDATE tbl_sample_info SET group_no='GROUP 3' WHERE sample_order_id in($sample_id)";
                odbc_exec($conn_db, $sql);

                $sql = "UPDATE tbl_sample_order SET group_no='GROUP 3' WHERE sample_order_id in($sample_id)";
                odbc_exec($conn_db, $sql);
            }


            if ($boms != "") {
                $sql = "INSERT INTO tbl_bom_master_history 
						SELECT * FROM tbl_bom_master WHERE bom_no in($boms)";
                odbc_exec($conn_db, $sql);


                $sql = "UPDATE tbl_bom_master SET bom_group='GROUP 3', pd='APEX' WHERE bom_no in($boms)";
                odbc_exec($conn_db, $sql);
            }



            if (!odbc_error()) {
                odbc_commit($conn_db);
                ?>
                <script language="javascript">	alert("Group changed Successfully");</script>
                <?php
            } else {
                odbc_rollback($conn_db);
            }

            odbc_close($conn_db);
        }

        function bom_connect_pending_list($apex_sales_part, $bom_no) {

            require('admin/connection.php');

            $sql = "SELECT * FROM tbl_sample_order 
					WHERE apex_sales_part='$apex_sales_part' and valid=1
					ORDER BY sample_order_id desc";

            $rs = odbc_exec($conn_db, $sql);
            $rsn = $rs;
            $row = odbc_num_rows($rsn);
            if ($row > 0) {
                ?>
                <form method="POST" action="techsheet.php">
                    <input type="hidden" name="sql" value="auto_sample_migration">
                    <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
                    <input type="hidden" name="bom_no" value="<?php echo $bom_no; ?>" >
                    <div class="modal fade table-responsive" tabindex="-1" style="overflow:auto;" id="bom_srf_conn">

                        <div class="modal-header">

                            <span class="pull-right" >
                                <button type="submit" class="btn btn-primary ">Save changes</button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                <button type="button" class=" btn btn-danger" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span> Close</button>
                            </span>
                            <h4 class="modal-title">BOM Connect With Sample Order No</h4>
                        </div>
                        <div class=" ">
                            <p  class="alert alert-success">
                            <h4>
                                Sample Order(s) that need to be connected with BOM No. <?php echo $bom_no; ?> 
                                for <strong>Article:<?php echo $apex_sales_part; ?></strong>
                                </strong>
                            </h4>
                            </p>


                            <table class="table table-bordered table-condensed" id="checkboxes" width="90%">
                                <thead>
                                    <tr id="rowheader">
                                        <th ><span class="pull-right">ALL <input type="checkbox" id="checkall" style="margin-top: -3px;"></span></th>
                                        <th>Sample Order No</th>
                                        <th>Sample Order ID</th>
                                        <th>Customer</th>
                                        <th>Apex Sales Part</th>
                                        <th>Old Apex Article</th>
                                        <th>Last</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    while (odbc_fetch_row($rs)) {
                                        echo '<tr>
                                                        <td >
                                                            <span class="pull-right">    <input type="checkbox" name="sample_order_id[]" class="chkbox" value="' . odbc_result($rs, "sample_order_id") . '" checked="checked"></span>
                                                                
                                                        </td>
                                                        <td>' . odbc_result($rs, "sample_order_no") . '</td>
                                                        <td>' . odbc_result($rs, "sample_order_id") . '</td>
                                                        <td>' . odbc_result($rs, "cust_name") . '</td>
                                                        <td>' . odbc_result($rs, "apex_sales_part") . '</td>
                                                        <td>' . odbc_result($rs, "old_apex_aritcle") . '</td>
                                                        <td>' . odbc_result($rs, "last") . ' </td>
                                                </tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>   
                    </div><!-- /.modal -->
                </form>

                <?php
            } else {
                parent_ts_prepare();
            }
        }

        function auto_sample_migration() {

            require('admin/connection.php');
            $Return = odbc_autocommit($conn_db, FALSE);

            if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
                $msg = "Form Already Submitted ";
                message($msg);
                return false;
            endif;
            $_SESSION['prevFormID'] = $_POST['user_from_id'];

            $sample_id = "";
            $bom_no = $_POST['bom_no'];
            $entry_date = date("Y-m-d");
            $srf_no = "";
            foreach ($_POST['sample_order_id'] as $k => $val) {
                $sample_id = $val;
                $this->sample_migrate_process($sample_id, $bom_no, $entry_date);
                $srf = ReturnFieldValue("tbl_sample_info", "sample_order_id='$sample_id'", "sample_order_no");
                $srf_no.="<li>" . $srf . "</li>";
               // $this->release_process($sample_id);
            }

            $msg = "The Sample Order(s)<ul> " . $srf_no . "</ul> has been connected with BOM." . $bom_no . " and released.";
            ?>

            <div class="modal fade table-responsive" tabindex="-1" style="overflow:auto;" id="alert_message">
                <div class="modal-header">
                    <span class="pull-right" >
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </span>
                    <h4 class="modal-title">Modal Header</h4>
                </div>
                <div class="modal-body">
                    <?php echo $msg ?>
                </div>
            </div>


            <script>
                $(function () {

                    $("#alert_message").width(300);
                    $("#alert_message").height(400);
                    

                    
                    $("#alert_message").modal({
                        show: true,
                        backdrop: 'static',
                        keyboard: false,
                         width:'auto', //probably not needed
                         height:'auto', //probably not needed 
                        'max-height':'100%'
                    });
                });

            </script>
            <?php
            parent_ts_prepare();
        }

        function release_process($sample_order_id) {
            require('admin/connection.php');
            $sql = "UPDATE tbl_sample_info 
		SET release_status='RELEASED' 
		WHERE sample_order_id=$sample_order_id";

            odbc_exec($conn_db, $sql);

            $query = "delete from [tbl_released_sample_info]
			WHERE sample_order_id=$sample_order_id";
            odbc_exec($conn_db, $query);

            $query = "INSERT INTO [tbl_released_sample_info]
			SELECT * FROM tbl_sample_info WHERE sample_order_id=$sample_order_id";

            odbc_exec($conn_db, $query);

            if (!odbc_error()) {

                sample_release_email($sample_order_id);
            }
        }

    
    public  function  sample_change_with_order_report(){
            
        ?>
         <div class="sidebar">
            <ul>
                <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>           
                <li><a href="home.php?m=<?php echo md5('sample_details_search_form'); ?>"><img alt="" src="images/search.png" title="Search"></a></li>
                <li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
            </ul>
         </div>
 

                <div class="main-area">
                    <div class="table-content">
                        <div class="container-fluid">
                            <div class="row">
                        <form method="post" action="techsheet.php" id="sample_change_report_submit">
                            <input type="hidden" name="sql" value="sample_change_with_order_report_submit">
                            <div class="col-md-3">
                                <div class="panel panel-default">
                                <div class="panel-heading">
                                SAMPLE CHANGE REPORT
                                </div>
                                <div class="panel-body">
                                    <table class="table borderless">
                                    <tr>
                                        <td> <label class=""><input type="checkbox" name="ssn">
                                        SEASON</label></td>
                                        <td>
                                            <select class="input-mini" name="season" >
                                                    <option></option>
                                                    <option value="SS">SS</option>
                                                    <option value="AW">AW</option>
                                                </select>
                                                <select class="input-mini" name="season_year" >
                                                    <option></option>
                                                    <?php
                                                    $i = date("y") - 5;
                                                    $j = 13;
                                                    for ($i=date("y")+1; $i > ($j); $i--) {
                                                        echo '<option value="' . $i . '">' . $i . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><label class=""><input type="checkbox" name="PD">PD</label></td>
                                        <td>
                                            <select class="form-control" name="pd" >
                                                    <option></option>
                                                    <option value="Apex">APEX</option>
                                                    <option value="GDS">GDS</option>
                                                </select>
                                        </td>

                                    </tr>

                                    <tr>
                                        <td><label class=""><input type="checkbox" name="group">GROUP</label></td>
                                        <td>
                                            <select class="form-control" name="group_no" >
                                                    <option></option>
                                                    <option value="GROUP 1">GROUP 1</option>
                                                    <option value="GROUP 2">GROUP 2</option>
                                                    <option value="GROUP 3">GROUP 3</option>
                                                </select>
                                        </td>

                                    </tr>


                                    </table>
                                </div>
                                <div class="panel-footer text-right">
                                <button type="button" name="submit" class="btn btn-primary" id="rpt_submit">Submit</button>
                                </div>

                                </div>
                            </div>
                        </form>
                            


        <script>

        $(function(){

            // $('#rpt_submit').on('click',function(){
            //     var data=$('#sample_change_report_submit').serialize();

            //     $.ajax({
            //         url:'test_gds_material_details.php',
            //         data:data,
            //         type:'post',
            //         success:function(result){
            //             $("#report_result").html(result);
            //             $("#report_result table").addClass("table table-bordered table-condensed ");
            //         }


            //     })
            // });
        });
        </script>

            <?php
        }



     public   function sample_change_with_order_report_submit(){

            include('admin/connection.php');

            $condition="";
            if(isset($_POST['ssn'])){
                    $season=$_POST['season'].$_POST['season_year'];
                    $condition.=" AND s.sample_order_no like '$season%'";
            }
            if(isset($_POST['PD'])){
                    $pd=$_POST['pd'];
                    $condition.=" AND s.pd='$pd'";
                }
            if(isset($_POST['group'])){
                    $group_no=$_POST['group_no'];
                    $condition.=" AND s.group_no ='$group_no'";
                }

            $qry="select s.sample_order_id, s.sample_order_no, group_no, pd,  approval, [sample_level]
          ,[remarks_category]
          ,[remake_category]
          ,[remake_reason]
          , c.remarks as change_request_details, c.status 
          , order_id
          , shop_order_no
          ,o.cust_name
          ,o.cust_item_no
          , cd_date
          , cust_po_date
          , release_status
          , spec_status
                    from tbl_sample_material_change_request c
                    INNER JOIN tbl_sample_info s ON c.sample_order_no=s.sample_order_no
                    LEFT OUTER JOIN tbl_order o ON o.sample_order_no=c.sample_order_no
                    
                    WHERE c.sample_order_no<>'' $condition ";

            $r=odbc_exec($conn_db, $qry);


                            $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'Sample Change Reqest with order';
                            $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $qry;


                          
                           
                                       

            echo '<div class="col-md-9 table-responsive" id="report_result">
                <div class="panel panel-default">
                    <div class="panel-heading">
                         <a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>
                    </div>
                        <div class="panel-body table-responsive" >
                ';


                    echo ODBCToHTMLTable($r,' class="table table-bordered table-condensed"',"");

            
            echo'
            </div> 
            </div>
                       </div>
                        </div>
                    </div>
                </div>';

        }   


    }
    ?>  
    <script>

        $(function () {

            var h = $(window).height() - 100;
            var w = $(window).width() - 200;
            $("#bom_srf_conn").height(h);
            $("#bom_srf_conn");
            $("#bom_srf_conn").width(w);


            $("#bom_srf_conn").modal({
                show: true,
                backdrop: 'static',
                keyboard: false
            });

            var elements;
            $.ajax({
                type: "POST",
                url: "ajax_material_element.php",
                data: {token: "get_element"},
                //cache: false,
                success: function (html)
                {
                    elements = html;
                    $('#element').html(elements);
                }
            });
            var rowid = 500;
            $('body').on('click', '#cmd_add_row', function () {

                var element = '#element' + rowid;
                $.ajax({
                    type: "POST",
                    url: "ajax_material_element.php",
                    data: {token: "get_element"},
                    cache: false,
                    success: function (html)
                    {
                        $(element).html(html);
                    }
                });
                var slVal = 100 + rowid;
                var newrow = '<tr id="row_add' + rowid + '">';
                newrow += '<td><input type="hidden" name="sl[]" value="' + slVal + '" >';
                newrow += '<select name="element[]" id="element' + rowid + '" class="input-medium" ><option></option></select>';
                newrow += '</td>';
                newrow += '<td>';
                newrow += '<input type="text"  name="material[]" />';
                newrow += '</td>';
                newrow += '<td>';
                newrow += '<a href="#" id="' + rowid + '"  class="drop btn btn-danger btn-mini" name="drop"> <i class="fa fa-trash-o fa-lg"></i></a> ';
                newrow += '</td>';
                newrow += '</tr>';
                $("table#sample_material tr:last").after(newrow);
                var aaa = '#ass_code_' + rowid;
                $(aaa).focus();
                rowid++;
            });
            //create a copy of sample and generate a sample order number 
            $('.drop').live('click', function () {
                var id = $(this).attr('id');
                var r = confirm("Do you want to remove this row?");
                if (r == true) {
                    var row = "#row_add" + id;
                    $(row).remove();
                }
            });


            function article_match() {
                var id = $("#sample_order_id").val();
                var bom = $("#BOM_No").val();
                if (id != "" && bom != "") {
                    $.ajax({
                        url: "include/sample_bom.php",
                        data: {token: "check_article", sample_order_id: id, bom_no: bom},
                        success: function (result) {
                            console.log(result);

                            if ($.trim(result) == "Invalid") {
                                alert('"Article" of Sample and BOM is not Same!!! \n Please select Sample and BOM with same "Article".');
                            }
                        }
                    });
                }

                console.log("id:" + id + " bom :" + bom);

            }

            $("#sample_order_id").on("change", function () {
                console.log("abid");
                article_match();
                $.ajax({
                    url: "include/sample_bom.php",
                    data: {token: "sample_details", sample_order_id: $(this).val()},
                    beforeSend: function () {
                        $("#dtls").removeClass("hide");
                    },
                    success: function (result) {
                        $("#sample_details").html(result);
                    }
                });


            });

            /*****
             ** New Addition
             ** Add by	: Abid
             ** Date		: 12 July 2016 
             *****/

            $("#BOM_No").on("change", function () {

                article_match();

            });



            $("#sample_migrate_form").submit(function (event) {
                var id = $("#sample_order_id").val();
                var bom = $("#BOM_No").val();
                var m = "Do you want to Migrate the sample order id : " + id + " with BOM " + bom + "?";
                var r = confirm(m);
                if (r === true) {
                    return;
                }
                event.preventDefault();
            });


            $('body').on('change', '.season', function () {
                var season = $('#ord_season').val();
                season += $('#ord_season_year').val();

                $.ajax({
                    url: "include/sample_bom.php",
                    data: {token: "sample_article_without_bom", season: season},
                    beforeSend: function () {
                        $("#s_article_w_bom").html('<div class=""><h3 class="text-center" ><i class="fa fa-spinner fa-spin"></i> Loading...</h3></div>');
                    },
                    success: function (result) {
                        $("#s_article_w_bom").html(result);
                    }
                })
            });


            $("#checkall").click(function () {
                if ($("#checkall").is(":checked")) {
                    $("#checkboxes").find(":checkbox").attr("checked", this.checked);
                    $("table tbody tr").css("background-color", "#A1CD5F");

                } else {
                    $("#checkboxes").find(":checkbox").attr("checked", this.checked);
                    $("table tbody tr").css("background-color", "#FFFFFF");
                }
            });



            $('body').on('click', '.chkbox', function () {

                var id = $(this).attr('id');

                if ($(".chkbox").is(":checked")) {
                    var row = $(this).parents('tr');
                    row.css("background-color", "#A1CD5F");
                } else {
                    var row = $(this).parents('tr');
                    row.css("background-color", "#FFFFFF");
                }

            });

        });




        function disableEnterKey(e) {

        }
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
	//LoadSelect2Script(MakeSelect2);
}
function MakeSelect2(){
	//$('select').select2();
	$('.dataTables_filter').each(function(){
		$(this).find('label input[type=text]').attr('placeholder', 'Search');
	});
}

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
				//"print",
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
	
</script>



<?php
/**
 * Created By Shah Mojjammal
 * Date : 26-12-2018
 * MDL SRF list Search.
 */
function mdl_srf_search() {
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
				<div style="padding:1px;"><h4>MDL SRF SEARCH FOR PRE-COSTING</h4></div>
			</div>
			<div class="container-fluid">
				<div class="row-fluid">
					<form method="POST" action="cost_home.php" class="form-horizontal">
						<input type="hidden" name="sql" value="mdl_srf_search_result">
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
											<td>ARTICLE : </td>
											<td>
												<input type="text" name="apex_s_part" id="apex_s_part" class="input-big">	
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
 * Date : 26-12-2018
 * MDL SRF list Search Result.
 */
function mdl_srf_search_result(){
	//require_once('admin/auth.php');
	include("admin/connection.php");
	$user_area = $_SESSION['SESS_AREA'];
	$season_code = "";
	$season_year = "";
	$apex_s_part = "";
	$condition = "";
	
	
	if (isset($_POST['season_code']) && !empty($_POST['season_code'])) {
		$season_code = $_POST['season_code'];
		//$condition.= " AND case when SUBSTRING (s.PREFISSO, 5, 1)='E' then 'SS' ELSE 'AW' END = '".$season_code."'";
	//	$condition.= " AND SUBSTRING (s.PREFISSO, 5, 1) = 'E'";
	}
	
	if (isset($_POST['season_year']) && !empty($_POST['season_year'])) {
		$season_year = $_POST['season_year'];
	//	$condition.= " AND SUBSTRING (s.PREFISSO, 3, 2) = '".$season_year."'";
	}
	
	if (isset($_POST['apex_s_part']) && !empty($_POST['apex_s_part'])) {
		$apex_s_part = $_POST['apex_s_part'];
		$condition.= " AND CODART LIKE ('".$apex_s_part."%')";
	}
	

/* 
 $sql="SELECT 
case when SUBSTRING (s.PREFISSO, 5, 1)='E' then 'SS' ELSE 'AW' END + SUBSTRING (s.PREFISSO, 3, 2) +'-'+cast(s.[NORDCLI] as nvarchar(10))+'/'+cast(s.[NRIGOCL] as nvarchar(10)) MDL_SRF
, s.STATUS
, CODPAG
, s.NORDCLI
, DTORD
, CONDSPED
, NOTE
, s.PREFISSO
, DT_CONS
, c.cust_code CODCF
, s.RAGSOC
, s.COMPRATORE
, s.LOCALITA
, COD_INDIR
, INDIR_SPED
, CODVAL
, CODART
, s.NRIGOCL
, RIFARTCL
, QTORD
, NOTE_INTERNE
, MARCA_SOTTOP
, ART_SOTTOP
, PREZZO
, NOTE_LAVORAZ
, MISURA
, NUMERAZIONE
, RIFORDCLI
, DATAINS
, DATAUP
, TICK_DATE
, FACTORY
,case when SUBSTRING (s.PREFISSO, 5, 1)='E' then 'SS' ELSE 'AW' END + SUBSTRING (s.PREFISSO, 3, 2) MDL_SRF_SEASON
FROM MDL_V_SAMPLE_ORDER s
LEFT OUTER JOIN tbl_bom_info_gds bi on (case when SUBSTRING (s.PREFISSO, 5, 1)='E' then 'SS' ELSE 'AW' END + SUBSTRING (s.PREFISSO, 3, 2) +'-'+cast(s.[NORDCLI] as nvarchar(10))+'/'+cast(s.[NRIGOCL] as nvarchar(10)))=ltrim(rtrim(bi.sample_order_no))
LEFT OUTER JOIN MDL_CUSTOMER_MAP c on s.CODCF = c.CODCF
LEFT OUTER JOIN tbl_sample_info si on (case when SUBSTRING (s.PREFISSO, 5, 1)='E' then 'SS' ELSE 'AW' END + SUBSTRING (s.PREFISSO, 3, 2) +'-'+cast(s.[NORDCLI] as nvarchar(10))+'/'+cast(s.[NRIGOCL] as nvarchar(10)))=si.sample_order_no
WHERE
s.PREFISSO like '%APEX'
AND cast(SUBSTRING (s.PREFISSO, 1, 4) as int)>2018
AND s.factory='ILD'
".$condition."
ORDER BY s.PREFISSO DESC"; */


	
 $sql="select * from ( SELECT 
case when SUBSTRING (s.PREFISSO, 5, 1)='E' then 'SS' ELSE 'AW' END + SUBSTRING (s.PREFISSO, 3, 2) +'-'+cast(s.[NORDCLI] as nvarchar(10))+'/'+cast(s.[NRIGOCL] as nvarchar(10)) MDL_SRF
, case when SUBSTRING (s.PREFISSO, 5, 1)='E' then 'SS' ELSE 'AW' END season
,SUBSTRING (s.PREFISSO, 3, 2) season_year
, s.STATUS
, CODPAG
, s.NORDCLI
, DTORD
, CONDSPED
, NOTE
, s.PREFISSO
, DT_CONS
, c.cust_code CODCF
, s.RAGSOC
, s.COMPRATORE
, s.LOCALITA
, COD_INDIR
, INDIR_SPED
, CODVAL
, CODART
, s.NRIGOCL
, RIFARTCL
, QTORD
, NOTE_INTERNE
, MARCA_SOTTOP
, ART_SOTTOP
, PREZZO
, NOTE_LAVORAZ
, MISURA
, NUMERAZIONE
, RIFORDCLI
, DATAINS
, DATAUP
, TICK_DATE
, FACTORY
,case when SUBSTRING (s.PREFISSO, 5, 1)='E' then 'SS' ELSE 'AW' END + SUBSTRING (s.PREFISSO, 3, 2) MDL_SRF_SEASON
FROM MDL_V_SAMPLE_ORDER s
LEFT OUTER JOIN tbl_bom_info_gds bi on (case when SUBSTRING (s.PREFISSO, 5, 1)='E' then 'SS' ELSE 'AW' END + SUBSTRING (s.PREFISSO, 3, 2) +'-'+cast(s.[NORDCLI] as nvarchar(10))+'/'+cast(s.[NRIGOCL] as nvarchar(10)))=ltrim(rtrim(bi.sample_order_no))
LEFT OUTER JOIN MDL_CUSTOMER_MAP c on s.CODCF = c.CODCF
LEFT OUTER JOIN tbl_sample_info si on (case when SUBSTRING (s.PREFISSO, 5, 1)='E' then 'SS' ELSE 'AW' END + SUBSTRING (s.PREFISSO, 3, 2) +'-'+cast(s.[NORDCLI] as nvarchar(10))+'/'+cast(s.[NRIGOCL] as nvarchar(10)))=si.sample_order_no
WHERE
s.PREFISSO like '%APEX'
AND cast(SUBSTRING (s.PREFISSO, 1, 4) as int)>2018
AND s.factory='ILD'

) x
WHERE season='$season_code' AND season_year='$season_year' ".$condition." AND MDL_SRF NOT IN (select MDL_SRF_NO from tbl_bom_mdl_oms_master)";
///--AND  si.sample_order_no is null

	$rs = odbc_exec($conn_db,$sql);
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
					<div class="widget-title"><h4>PRE-COST MDL SRF LIST</h4></div>
					<div class="padded">
						<table class="table table-bordered table-datatable" id="datatable-2">
							<thead><tr>
								<th>MDL SRF</th>
								<th>ARTICLE</th>
								<th>SEASON</th>
								<th>ENTRY DATE</th>
								<?php if ($_SESSION['SESS_AREA'] != ''){ ?>
								<th>ACTION</th>
								<?php }?>
							</tr></thead>
							<tbody>
								<?php
								while(odbc_fetch_row($rs)){
								echo '<tr>
									<td>'.odbc_result($rs,"MDL_SRF").'</td>
									<td>'.odbc_result($rs,"CODART").'</td>
									<td>'.odbc_result($rs,"MDL_SRF_SEASON").'</td>
									<td>'.date("Y-m-d", strtotime(clean(odbc_result($rs,"DATAINS")))).'</td>';
									$check = odbc_result($rs,"PREFISSO");
									$key_1 = odbc_result($rs,"PREFISSO");
									$key_2 = odbc_result($rs,"NORDCLI");
									$key_3 = odbc_result($rs,"NRIGOCL");
									
									if ($_SESSION['SESS_AREA'] != ''){
										if ($check != ""){
										echo '<td><form method="POST" action="cost_home.php" name="mdl_srf_details" target="_blank">
											<input type="hidden" name="sql" value="mdl_srf_details">
											<input type="hidden" name="pref" value='.$key_1.'>
											<input type="hidden" name="nor" value='.$key_2.'>
											<input type="hidden" name="nri" value='.$key_3.'>
											<button type="submit" name="submit" value="DETAILS">DETAILS</button>
										</form></td>';
										}
									}
								echo ' </tr>';
								}
							echo '</tbody></table>
					</div>
				</div>
		</div>
	</div>';	
}


/**
 * Created By Shah Mojjammal
 * Date : 26-12-2018
 * MDL SRF Deatils.
 */

function mdl_srf_details(){
	
include('admin/connection.php');

$pref = $_POST['pref'];
$nor = (int)$_POST['nor'];
$nri = (int)$_POST['nri'];


$sql="select 
case when SUBSTRING (PREFISSO, 5, 1)='E' then 'SS' ELSE 'AW' END + SUBSTRING (PREFISSO, 3, 2) +'-'+cast([NORDCLI] as nvarchar(10))+'/'+cast([NRIGOCL] as nvarchar(10)) MDL_SRF
,CODART
,STATUS
,DATAINS
,case when SUBSTRING (PREFISSO, 5, 1)='E' then 'SS' ELSE 'AW' END + SUBSTRING (PREFISSO, 3, 2) MDL_SRF_SEASON
 from MDL_V_SAMPLE_ORDER 
 where PREFISSO='".$pref."' AND NORDCLI=".$nor." AND NRIGOCL=".$nri;
 
$rs = odbc_exec($conn_db, $sql);

while (odbc_fetch_row($rs)) {
	$sample_order_no = odbc_result($rs, 'MDL_SRF');//
	$apex_sales_part = odbc_result($rs, "CODART");//
	$sample_status = odbc_result($rs, 'STATUS');//
	$sea_yr = odbc_result($rs, 'MDL_SRF_SEASON');//
	$season = mb_substr($sea_yr, 0, 2);//
	$season_year = mb_substr($sea_yr, 2, 2);//
	$request_date = date('Y-m-d', strtotime(odbc_result($rs, 'DATAINS')));//
	if ($request_date == '1970-01-01') {
		$request_date = '';
	}
	//$remarks = odbc_result($rs, 'remarks');
	//$picture = ReturnFieldValue("tbl_bom_img_path", "bom_no='$bom_no' AND field_name = 'SHOE'", "file_name");
	//$valid = odbc_result($rs, 'status');
	//$prod_family_code=ReturnFieldValueIFS("ifsapp.INVENTORY_PART ip, ifsapp.INVENTORY_PRODUCT_FAMILY IPF","ip.PART_PRODUCT_FAMILY= IPF.PART_PRODUCT_FAMILY AND  contract='UNIT1' AND part_no='$apex_sales_part'","IP.PART_PRODUCT_FAMILY");
	//if ($prod_family_code == ""){
		//$prod_family_code = mb_substr($apex_sales_part, 0, 2);
	//}
	//$product_family = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code LIKE ('$prod_family_code%')", "prod_family_desc");
	
	
}
?>
<form method="POST" action="cost_home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="costing_form" id="costing_form" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
<div class="sidebar">
<ul>				
<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
<li><a><span id="search_BOM"><i class="fa fa-search fa-2x text-center"></i></a></span></li>
<button type="submit" id="submit" value="Save"><li><a id="save"><img alt="" src="images/save.png" title="Save"></a></li></button>
<li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
</ul>
</div>
<div class="main-area">
<div class="table-content">
<div class="headerbar">
<div style="padding:1px;"><h4>MDL SRF INFORMATION MANAGE</h4></div>
</div>		
<input type="hidden" name="sql" id="spec_material_cost_submit11" value="spec_material_cost_submit11">
<input type="hidden" name="prefisso" value="<?php echo $pref; ?>">
<input type="hidden" name="nordcli" value="<?php echo $nor; ?>">
<input type="hidden" name="nrigocl" value="<?php echo $nri; ?>">
<input type="hidden" name="season_code" value="<?php echo $season; ?>">
<input type="hidden" name="season_year" value="<?php echo $season_year; ?>">
<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
<div class="row">
<div class="span4">
<div class="widget">
<div class="widget-title">
<h5 class="col-sm-12" style="padding-left: 0; padding-right:0">MATERIAL DETAILS FOR SPEC ID : <?php echo $pref.$nor.$nri; ?></h5>
<div class="text-left">
<span class="label label-warning">SRF NO : <?php echo $sample_order_no; ?><input type="hidden" name="srf_no" value="<?php echo $sample_order_no; ?>"></span>
</div>
</div>
<div class="padded">
<div class="row">
<div class="col-sm-12 col-md-12">
<div class="thumbnail">
<table>
<tr>
<td><span class="label label-primary">Apex sales part :</span></td>
<td>&nbsp;</td>
<td><input type="hidden" name="apx_sales_part" value="<?php echo $apex_sales_part; ?>"><?php echo $apex_sales_part; ?></td>
</tr>
<!--<tr>
<td><span class="label label-primary">Product Family :</span></td>
<td>&nbsp;</td>
<td><?php //echo $product_family; ?></td>
</tr>-->
<tr>
<td><span class="label label-primary">Sample Status :</span></td>
<td>&nbsp;</td>
<td><?php echo $sample_status; ?></td>
</tr>
<!--<tr>
<td><span class="label label-primary">Release Status :</span></td>
<td>&nbsp;</td>
<td><?php //echo $release_status; ?></td>
</tr>
<tr>
<td><span class="label label-primary">Agent Responsable :</span></td>
<td>&nbsp;</td>
<td><?php //echo $agent_responsable; ?></select>
</td>
</tr>-->
</table>
</div>
</div>
<div class="col-sm-2 col-md-12">
<div class="thumbnail">
<table>
<tr>
<th><span class="label label-primary">Sample Season :</span></th>
<td>&nbsp;</td>
<td>
<?php echo $season.$season_year; ?>
</td>
</tr>
<tr>
<th><span class="label label-primary">Request Date :</span></th>
<td>&nbsp;</td>
<td><?php echo $request_date; ?></td>
</tr>
</table>
</div>
</div>
<div class="col-sm-2 col-md-12">
<div class="thumbnail">
<table>
<tr>
<th><span class="label label-primary" style="font-weight:bold;font-size:16px;color:brown !important;padding: 10px 5px;">Ref Article Spec :</span></th>
<td>&nbsp;</td>
<td>
<input type="text" name="ref_art_spec" class="input-small" readonly required="required" id="ref_art_spec" style="font-weight:bold;font-size:16px;color:brown !important;" />
</td>
</tr>
</table>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="span9">
<div class="widget">
<div class="widget-title">MDL SRF SPEC DETAILS</div>
<div class="padded">				
<?php
$query = "SELECT
PREFISSO
,NORDCLI
,NRIGOCL
,s.element
,s.section
,case when p.ifs_part is null  then e.CODART else p.ifs_part end PART_NO
,case when p.ifs_part_desc is null  then e.CODART else p.ifs_part_desc end PART_DESC
,e.CONSTEOR
,P.UOM
,s.sl
FROM [MDL_V_CUSTOMER_ELEM_ORDER] e
left outer join tbl_part_material s on e.ID=s.ELEM_ID_IT
left outer join tbl_mdl_new_material p on p.PART_NO= e.CODART 
WHERE s.element is not null AND PREFISSO='".$pref."' AND NORDCLI=".$nor." AND NRIGOCL=".$nri."
ORDER BY s.section, s.code";

$rs_dtls = odbc_exec($conn_db, $query);
$element_section_c="";

if (odbc_num_rows($rs_dtls) > 0) {
	echo '<table id="sample_material" class="table-bordered ">
	<thead>
		<tr>
			<th width="212px">ELEMENT</th>
			<th width="212px">MATERIAL</th>
			<th colspan="2" width="212px">MATERIAL DESC</th>
			<th width="80px">UOM</th>
			<th width="95px">QUANTITY</th>
		</tr>
	</thead>';
	while (odbc_fetch_row($rs_dtls)) {
		$sl = odbc_result($rs_dtls, 'sl');//
		$element_sec = odbc_result($rs_dtls, 'section');//
		$element = odbc_result($rs_dtls, 'ELEMENT');//
		$material = odbc_result($rs_dtls, 'PART_NO');//
		$material_desc = odbc_result($rs_dtls, 'PART_DESC');//
		$um = odbc_result($rs_dtls, 'UOM');//
		$qty = odbc_result($rs_dtls, 'CONSTEOR');//
		$qty_val = number_format((float)$qty, 4, '.', '');

		$mapped_ifs_part = odbc_result($rs_dtls, 'mapped_ifs_part');
		$sty="";
		if($mapped_ifs_part=="")
		$sty=' class="alert alert-info"';

		echo'<tbody>';
		if(trim($element_sec)!=trim($element_section_c))
		echo'<tr><td colspan=8 style="background-color:#DAF7A6;"><strong>'.$element_sec.'</strong></td></tr>';
		$element_section_c=$element_sec;

		echo'<tr '.$sty.'>';
		echo '<td>'.$element.'</td>';
		echo '<td>'.$material.'</td>';
		echo '<td colspan="2">'.$material_desc.'</td>';
		echo '<td>'.$um.'</td>';
		echo '<td>'.$qty_val.'</td>';
		echo'</tr>';
	}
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

	<div id="bom_search_form" style="display:none">
        <div class="row-fluid">
            <div class="col-sm-12" style=" vertical-align: middle;">
                <div class="widget">
                    <form id="bom_search_form_submit">
                        <input type="hidden" name="token" value="bom_search_form_submit">
                        <div class="padded">
                            <div class="input-group">
                                <div class="row-fluid">
                                    <div class="col-sm-4">
                                        <span class="input-group-btn" >
                                            <label ><input type="checkbox" name="chk_article" value="chk_article" checked/> ARTICLE</label>
                                        </span>		
                                    </div>
                                    <div class="col-sm-8">
                                        <SELECT type="text" class="populate placeholder  form-control" required="required" id="apex_sales_part" name="apex_sales_part">
                                             <?php
                                            include('admin/connection.php');
                                            $sql = "SELECT distinct b.apex_sales_part, a.old_apex_article FROM [tbl_bom_master] b LEFT OUTER JOIN tbl_article_last a ON b.apex_sales_part=a.apex_sales_part  order by apex_sales_part";
                                            $rs = odbc_exec($conn_db, $sql);
                                            if (!$rs) {
                                                exit("Error in SQL" . $rs);
                                            }

                                            while (odbc_fetch_row($rs)) {
                                                $apex_sales_part = odbc_result($rs, "apex_sales_part");
                                                
                                                $old_apex_article = odbc_result($rs, "old_apex_article");
                                                echo '<option value="' . $apex_sales_part . '">' . $apex_sales_part . ' ---'.$old_apex_article.'</option>';
                                            }
                                            ?>
                                    </div>
                                </div>					  
                            </div>
                            <div class="input-group">
                                <div class="row-fluid">
                                    <div class="col-sm-4">
                                        <span class="input-group-btn" >
                                            <label >LAST</label>
                                        </span>		
                                    </div>
                                    <div class="col-sm-8">
                                        <input type="text" name="last" class="populate form-control pull-right" id="last" />
                                    </div>
                                </div>					  
                            </div>
                        </div>
                    </form>	
                </div>
            </div>
        </div>
    </div>
    <div id="win_bom_search_result" style="display:none">
        <div class="row form-group">
            <div class="col-sm-12" style="vertical-align: middle;">
                <div class="text-center msg" style=" vertical-align: middle;">
                </div>
                <div id="data_bom_search_result" style="height: 400px; width=100% overflow: scroll; ">
				</div>
            </div>
        </div>
    </div>

<script>
$(document).ready(function () {
	$('body').on('click', '#search_BOM', function () {
		$("#bom_search_form").dialog({
			height: 400,
			width: 530,
			modal: true,
			title: "SEARCH REF ARTICLE",
			buttons:
			{
				"Ok": function () {
					$(this).dialog("close");
					var formData = $('#bom_search_form_submit');
					$.ajax({
						url: "techsheet/ajax_bom_search.php",
						type: "POST",
						data: formData.serialize(),
						async: false,
						beforeSend: function () {
							$('#win_bom_search_result').dialog({
							modal: true,
							width: 900,
							height: 'auto',
							title: "Click on Edit for Edit Mode.."});
							$('.msg').fadeIn();
							$('.msg').html('<i class="fa fa-spinner fa-spin fa-2x"> </i> Searching....');
						},
						success: function (data) {
							$('.msg').fadeOut();
							$('#win_bom_search_result').dialog({
								buttons: {
									"Ok": function () {
										if ($('.rdo_bom_no').is(':checked')) {
											var bom = rdo_bom_no;
											console.log(bom);
											$('.clr').val('');
											$.ajax({
												url: 'techsheet/ajax_bom_for_sample.php',
												type: 'get',
												data: {BOM_ID: bom},
												beforeSend: function () {
													$('#details').html('<i class="fa fa-spinner"></i>Loading....');
												},
												success: function (result) {
													$('#ref_art_spec').val(bom);
												}
											});
											$(this).dialog("close");
										} else {
											alert("Please any one combination first..");
										}
									},
									"Back": function () {
										$("#bom_search_form").dialog("open");
										$(this).dialog("close");
									}
								}
							});
							$('#data_bom_search_result').html(data);
						},
						error: function () {
							$('.msg').html("data loading error");
						}
					});
				}, Cancel: function () {
					$(this).dialog("close");
				}
			}
		});
	});
	
	var rdo_bom_no = '';
	var rdo_alternate = '';
	var str_revision = '';
	var str_apex_sales_part = '';

	$('body').on('change', '.rdo_bom_no', function () {
		if ($(this).is(':checked')) {
			var radio_id = $(this).attr('id');
			rdo_bom_no = $(this).val();
			var part_id = '#APEX_SALES_PART' + radio_id;
			var art=$(part_id).val();
			article_group_check(art);
			//console.log(art);
		}
	});
});			
</script>
<?php
}




/**
 * Created By Shah Mojjammal
 * Date : 27-12-2018
 * Pre_Cost Calculation Save.
 */
function spec_material_cost_submit11() {
	require('admin/connection.php');
	
	
/* 	 echo "<pre>";
	print_r($_POST);
	echo "</pre>";
	die();  */
	
	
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
	
	$prefisso = $_REQUEST['prefisso'];
	$nordcli = $_REQUEST['nordcli'];
	$nrigocl = $_REQUEST['nrigocl'];
	$ref_art_spec = $_REQUEST['ref_art_spec'];
	$srf_no = $_REQUEST['srf_no'];	
	$season_code = $_REQUEST['season_code'];
	$season_year = $_REQUEST['season_year'];
	$apx_sales_part = $_REQUEST['apx_sales_part'];
	
	
	$mdl_last_name = ReturnFieldValue ( "MDL_V_CUSTOMER_ELEM_ORDER", "ELEM_ING='LAST'", "CODART" );
	
	if (isset($prefisso)) {
		$mdl_bom_no = ReturnFieldValue ( "tbl_serial_manage", "", "bom_id+1" );
		odbc_exec($conn_db,"UPDATE tbl_serial_manage SET bom_id=$mdl_bom_no ");
	}
	
$sql1 = "INSERT INTO tbl_bom_mdl_oms_master ( 
[MDL_BOM_NO]
      ,[PREFISSO]
      ,[NORDCLI]
      ,[NRIGOCL]
      ,[MDL_SRF_NO]
      ,[MDL_LAST]
      ,[MDL_SEASON]
      ,[MDL_SEASON_YR]
      ,[MDL_APX_SALES_PART]
      ,[BOM_NO]
      ,[APEX_SALES_PART]
      ,[LAST]
      ,[BOM_GROUP]
      ,[NOTE]
      ,[SOCK_KNIFE_NO]
      ,[OUTSOLE]
      ,[SOCKS_BRANDING]
      ,[USER_ID]
      ,[ENTRY_DATE]
      ,[UPDATE_DATE]
      ,[UPDATE_BY]) 
SELECT * FROM ( 
SELECT '$mdl_bom_no' [MDL_BOM_NO]
      ,'$prefisso' [PREFISSO]
      ,'$nordcli' [NORDCLI]
      ,'$nrigocl' [NRIGOCL]
      ,'$srf_no' [MDL_SRF_NO]
      ,'$mdl_last_name' [MDL_LAST]
      ,'$season_code' [MDL_SEASON]
      ,'$season_year' [MDL_SEASON_YR]
      ,'$apx_sales_part' [MDL_APX_SALES_PART]
      ,[BOM_NO]
      ,[APEX_SALES_PART]
      ,[LAST]
      ,[BOM_GROUP]
      ,[NOTE]
      ,[SOCK_KNIFE_NO]
      ,[OUTSOLE]
      ,[SOCKS_BRANDING]
      ,'$user_id' [USER_ID]
      ,'$entry_date' [ENTRY_DATE]
      ,NULL [UPDATE_DATE]
      ,NULL [UPDATE_BY]
  FROM [tbl_bom_master] where BOM_NO = ".$ref_art_spec.") X";
	
odbc_exec($conn_db, $sql1);	




 $sql = "INSERT INTO tbl_bom_mdl_oms ( 
[MDL_BOM_NO] ,[PREFISSO] ,[NORDCLI] ,[NRIGOCL] ,[BOM_NO] ,[APEX_SALES_PART] ,[LAST] ,[ELEMENT_ID] ,[ELEMENT_SECTION] 
,[ELEMENT_CODE] ,[ELEMENT] ,[MATERIAL] ,[MATERIALDESC] ,[UOM] ,[QUANTITY] , [RATE] ,[CREATEDATE] ,[user_id]) 
SELECT * FROM ( 
SELECT $mdl_bom_no [MDL_BOM_NO] ,PREFISSO ,NORDCLI ,NRIGOCL ,'' [BOM_NO] ,'' [APEX_SALES_PART] ,'' [LAST] ,s.sl [ELEMENT_ID] 
,s.section [ELEMENT_SECTION] ,s.code ELEMENT_CODE ,s.element [ELEMENT] 
,case when p.ifs_part is null then e.CODART else p.ifs_part end [MATERIAL] 
,case when p.ifs_part_desc is null then e.CODART else p.ifs_part_desc end [MATERIALDESC] ,P.UOM ,e.CONSTEOR [QUANTITY] 
,0 [RATE] ,'$entry_date' [CREATEDATE] ,'$user_id' [user_id] 
FROM [MDL_V_CUSTOMER_ELEM_ORDER] e 
left outer join tbl_part_material s on e.ID=s.ELEM_ID_IT 
left outer join tbl_mdl_new_material p on p.PART_NO= e.CODART 
WHERE s.element is not null AND PREFISSO = '".$prefisso."' AND NORDCLI = ".$nordcli." AND NRIGOCL = ".$nrigocl." 
AND s.element IN ('LEATHER-1', 'LEATHER-2', 'LEATHER-3', 'LEATHER-4', 'LEATHER-5', 'LEATHER-1', 'LINING-1', 'LINING-2', 'OUT SOLE', 'SOCKS MATERIAL 1', 'SOCKS MATERIAL 2') 
 UNION ALL SELECT $mdl_bom_no [MDL_BOM_NO] ,'' PREFISSO ,null NORDCLI ,null NRIGOCL , [BOM_NO] ,[APEX_SALES_PART] ,[LAST] 
,[ELEMENT_ID] [ELEMENT_ID] ,[ELEMENT_SECTION] ,[ELEMENT_CODE] ,[ELEMENT] ,[MATERIAL] ,[MATERIALDESC] ,[UOM] ,[QUANTITY] 
,0 [RATE] ,'$entry_date' [CREATEDATE] ,'$user_id' [user_id] FROM [tbl_BOM] where BOM_NO = ".$ref_art_spec."
AND [ELEMENT] NOT IN ('LEATHER-1', 'LEATHER-2', 'LEATHER-3', 'LEATHER-4', 'LEATHER-5', 'LEATHER-1', 'LINING-1', 'LINING-2', 'OUT SOLE', 'SOCKS MATERIAL 1', 'SOCKS MATERIAL 2') ) X";
	
odbc_exec($conn_db, $sql);	


	if (!odbc_error()) {
		odbc_commit($conn_db);
		?>
			<script language="javascript">alert("Bom NO : <?php echo $mdl_bom_no?> Insert Successfully");</script>
		<?php
	} else {
		ECHO odbc_errormsg ($conn_db );
		odbc_rollback($conn_db);
	}
	odbc_close($conn_db);
	mdl_srf_search();
}








/**
 * Created By Shah Mojjammal
 * Date : 31-12-2018
 * Pre_Cost Calculation MDL BOM Search.
 */
function pre_cost_calc_mdlbom_search() {
	include "admin/connection.php";
	$user_id = $_SESSION['SESS_MEMBER_ID'];
	
	$pro_qry = "SELECT [id]
	,[prod_family_code]
	,[prod_family_desc]
	FROM [tbl_cost_prod_family_list]
	WHERE [id] <= 20
	ORDER BY [id] ASC";
	$pro_rs = odbc_exec($conn_db,$pro_qry);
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
				<div style="padding:1px;"><h4>MDL SPEC SEARCH FOR PRE-COSTING</h4></div>
			</div>
			<div class="container-fluid">
				<div class="row-fluid">
					<form method="POST" action="cost_home.php" class="form-horizontal">
						<input type="hidden" name="sql" value="pre_cost_calc_mdlbom_search_result">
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
											<td>APEX ARTICLE : </td>
											<td>
												<input type="text" name="apex_s_part" id="apex_s_part" class="input-big">	
											</td>
										</tr>
										<tr>
											<td>PRODUCT FAMILY : </td>
											<td>
												<select name="pro_family" id="pro_family" class="input-big">
													<option value="">ALL</option>
													<?php
													while(odbc_fetch_row($pro_rs)){
														$pro_id = odbc_result($pro_rs,"id");
														$pro_code = odbc_result($pro_rs,"prod_family_code");
														$pro_desc = odbc_result($pro_rs,"prod_family_desc");
														echo '<option value="'.$pro_code.'">'.$pro_code.' --> '.$pro_desc.'</option>';
													}
													?>
												</select>	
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
 * Pre_Cost Calculation MDL BoM Search Result.
 */
function pre_cost_calc_mdlbom_search_result(){
	//require_once('admin/auth.php');
	include("admin/connection.php");
	$user_area = $_SESSION['SESS_AREA'];
	$season_code = "";
	$season_year = "";
	$sample_type = "";
	$spec_group = "";
	$pro_family = "";
	$apex_s_part = "";
	$spec_last = "";
	$condition = "";
	$condition_sy = "";
	
	
	if (isset($_POST['season_code']) && !empty($_POST['season_code'])) {
		$season_code = $_POST['season_code'];
		$condition.= " AND tbm.[MDL_SEASON] = '$season_code'";
		$condition_sy.= " AND season_code =  '$season_code'";
	}
	
	if (isset($_POST['season_year']) && !empty($_POST['season_year'])) {
		$season_year = $_POST['season_year'];
		$condition.= " AND tbm.[MDL_SEASON_YR] = '$season_year'";
		$condition_sy.= " AND season_year = '$season_year'";
	}
	
	if (isset($_POST['apex_s_part']) && !empty($_POST['apex_s_part'])) {
		$apex_s_part = $_POST['apex_s_part'];
		$condition.= " AND tbm.[APEX_SALES_PART] LIKE ('".$apex_s_part."%')";
	}
	
	if (isset($_POST['pro_family']) && !empty($_POST['pro_family'])) {//mojjammal
		$pro_family = $_POST['pro_family'];
		
		if ($pro_family == 'MH') {
			$condition.= " AND tbm.[APEX_SALES_PART] LIKE ('MH%') OR tbm.[APEX_SALES_PART] LIKE ('MNAKB%')";
		} else if ($pro_family == 'MS') {
			$condition.= " AND tbm.[APEX_SALES_PART] LIKE ('MS%') OR tbm.[APEX_SALES_PART] LIKE ('MNCSL%') OR tbm.[APEX_SALES_PART] LIKE ('MNNR%')";
		} else if ($pro_family == 'MM') {
			$condition.= " AND tbm.[APEX_SALES_PART] LIKE ('MM%') OR tbm.[APEX_SALES_PART] LIKE ('MNMOC%')";
		} else if ($pro_family == 'MD') {
			$condition.= " AND tbm.[APEX_SALES_PART] LIKE ('MD%') OR tbm.[APEX_SALES_PART] LIKE ('MSDL%')";
		} else if ($pro_family == 'MB') {
			$condition.= " AND tbm.[APEX_SALES_PART] LIKE ('MB%')";
		} else if ($pro_family == 'WH') {
			$condition.= " AND tbm.[APEX_SALES_PART] LIKE ('WH%') OR tbm.[APEX_SALES_PART] LIKE ('WMAKB%')";
		} else if ($pro_family == 'WS') {
			$condition.= " AND tbm.[APEX_SALES_PART] LIKE ('WS%') OR tbm.[APEX_SALES_PART] LIKE ('WMRS%')";
		} else if ($pro_family == 'WM') {
			$condition.= " AND tbm.[APEX_SALES_PART] LIKE ('WM%') OR tbm.[APEX_SALES_PART] LIKE ('WMMOC%')";
		} else if ($pro_family == 'WD') {
			$condition.= " AND tbm.[APEX_SALES_PART] LIKE ('WD%') OR tbm.[APEX_SALES_PART] LIKE ('WMSDL%')";
		} else if ($pro_family == 'WB') {
			$condition.= " AND tbm.[APEX_SALES_PART] LIKE ('WB%') OR tbm.[APEX_SALES_PART] LIKE ('WMLGB%')";
		} else if ($pro_family == 'BH') {
			$condition.= " AND tbm.[APEX_SALES_PART] LIKE ('BH%') OR tbm.[APEX_SALES_PART] LIKE ('BHAKB%')";
		} else if ($pro_family == 'BS') {
			$condition.= " AND tbm.[APEX_SALES_PART] LIKE ('BS%') OR tbm.[APEX_SALES_PART] LIKE ('BYNR%')";
		} else if ($pro_family == 'BM') {
			$condition.= " AND tbm.[APEX_SALES_PART] LIKE ('BM%')";
		} else if ($pro_family == 'BD') {
			$condition.= " AND tbm.[APEX_SALES_PART] LIKE ('BD%')";
		} else if ($pro_family == 'BB') {
			$condition.= " AND tbm.[APEX_SALES_PART] LIKE ('BB%')";
		} else if ($pro_family == 'GH') {
			$condition.= " AND tbm.[APEX_SALES_PART] LIKE ('GH%') OR tbm.[APEX_SALES_PART] LIKE ('GRAKB%')";
		} else if ($pro_family == 'GS') {
			$condition.= " AND tbm.[APEX_SALES_PART] LIKE ('GS%')";
		} else if ($pro_family == 'GM') {
			$condition.= " AND tbm.[APEX_SALES_PART] LIKE ('GM%')";
		} else if ($pro_family == 'GD') {
			$condition.= " AND tbm.[APEX_SALES_PART] LIKE ('GD%')";
		} else if ($pro_family == 'GB') {
			$condition.= " AND tbm.[APEX_SALES_PART] LIKE ('GB%') OR tbm.[APEX_SALES_PART] LIKE ('GRLGB%')";
		}
		//$condition.= " AND tbm.[APEX_SALES_PART] LIKE ('".$pro_family."%')";
	}
	
$sql="SELECT DISTINCT tbm.[MDL_BOM_NO] 
,tbm.[MDL_SRF_NO] 
,tbm.[MDL_APX_SALES_PART] 
,tbm.[MDL_LAST] 
,tbm.[MDL_SEASON] 
,tbm.[MDL_SEASON_YR] 
,tbm.[ENTRY_DATE] 
,tbm.[BOM_NO] [REF_BOM_NO] 
FROM [tbl_bom_mdl_oms_master] tbm 
WHERE tbm.[MDL_BOM_NO] != '' ".$condition."
AND tbm.MDL_BOM_NO NOT IN (SELECT bom_no FROM tbl_cost_bom_master WHERE active_status = 1 ".$condition_sy.")
ORDER BY tbm.[MDL_BOM_NO] ASC";

$rs = odbc_exec($conn_db,$sql);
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
					<div class="widget-title"><h4>PRE-COST SPEC LIST</h4></div>
					<div class="padded">
						<table class="table table-bordered table-datatable" id="datatable-2">
							<thead><tr>
								<th>BOM NO</th>
								<th>SRF NO</th>
								<th>APEX SALES PART</th>
								<th>LAST</th>
								<th>SEASON</th>
								<th>ENTRY DATE</th>
								<?php if ($_SESSION['SESS_AREA'] == 'Costing'){ ?>
								<th>ACTION</th>
								<?php }?>
							</tr></thead>
							<tbody>
								<?php
								while(odbc_fetch_row($rs)){
								echo '<tr>
									<td>'.odbc_result($rs,"MDL_BOM_NO").'</td>
									<td>'.odbc_result($rs,"MDL_SRF_NO").'</td>
									<td>'.odbc_result($rs,"MDL_APX_SALES_PART").'</td>
									<td>'.odbc_result($rs,"MDL_LAST").'</td>
									<td>'.odbc_result($rs,"MDL_SEASON").odbc_result($rs,"MDL_SEASON_YR").'</td>
									<td>'.date("Y-m-d", strtotime(clean(odbc_result($rs,"ENTRY_DATE")))).'</td>';
									$check = odbc_result($rs,"MDL_BOM_NO");
									if ($_SESSION['SESS_AREA'] == 'Costing'){
										if ($check != ""){
										echo '<td><form method="POST" action="cost_home.php?mdl_bom_id='.odbc_result($rs,"MDL_BOM_NO").'" name="calculate_mdl_spec_met" target="_blank">
											<input type="hidden" name="token" value="calculate_mdl_spec_met">
											<input type="hidden" name="mdl_bom_id" value='.odbc_result($rs,"MDL_BOM_NO").'>
											<button type="submit" name="submit" value="PRE-COSTING">PRE-COSTING</button>
										</form></td>';
										}
									}
								echo ' </tr>';
								}
							echo '</tbody></table>
					</div>
				</div>
		</div>
	</div>';	
}

/**
 * Created By Shah Mojjammal
 * Date : 31-12-2018
 * MDL Pre_Cost Calculation Entry Form.
 
 calculate_mdl_spec_met
 
 */
function calculate_mdl_spec_met($mdl_bom_id) {
$user_id = $_SESSION['SESS_MEMBER_ID'];
require("admin/connection.php");



$sql = "SELECT bm.[MDL_BOM_NO]
	  ,bm.[MDL_APX_SALES_PART]
	  ,bm.[APEX_SALES_PART]
	  ,bm.[MDL_LAST]
	  ,bm.[LAST]
	  ,bm.[MDL_SRF_NO]
      ,al.[status]
      ,bm.[MDL_SEASON_YR]
      ,bm.[MDL_SEASON]
      ,bm.[BOM_NO]
	  ,0 [sample_order_id]
      ,si.[sample_order_no]
      ,si.[approval]
      ,si.[agent_responsable]
      ,si.[remarks]
      ,si.[bom_status]
      ,si.[release_status]
      ,si.[article_order_type]
      ,bm.[ENTRY_DATE]
      ,si.[group_no]
FROM [tbl_bom_mdl_oms_master] bm
LEFT OUTER JOIN tbl_article_last al ON bm.APEX_SALES_PART = al.apex_sales_part
LEFT OUTER JOIN View_oms_ild_sample_info si ON bm.BOM_NO = si.BOM_no
WHERE  bm.MDL_BOM_NO = $mdl_bom_id ORDER BY si.[sample_order_no] ASC";
$rs = odbc_exec($conn_db, $sql);
while (odbc_fetch_row($rs)) {
	$sample_order_id = odbc_result($rs, 'sample_order_id');
	$sample_order_no = odbc_result($rs, 'MDL_SRF_NO');
	$apex_sales_part = odbc_result($rs, "MDL_APX_SALES_PART");
	$refapex_sales_part = odbc_result($rs, "APEX_SALES_PART");
	$last = odbc_result($rs, "MDL_LAST");
	$ref_last = odbc_result($rs, "LAST");
	$release_status = odbc_result($rs, "release_status");
	$agent_responsable = odbc_result($rs, "agent_responsable");
	$bom_no = odbc_result($rs, 'MDL_BOM_NO');
	$imgbom_no = odbc_result($rs, 'BOM_NO');
	$season = odbc_result($rs, 'MDL_SEASON');
	$season_year = odbc_result($rs, 'MDL_SEASON_YR');
	$request_date = date('Y-m-d', strtotime(odbc_result($rs, 'ENTRY_DATE')));
	if ($request_date == '1970-01-01') {
		$request_date = '';
	}
	$remarks = odbc_result($rs, 'remarks');
	$picture = ReturnFieldValue("tbl_bom_img_path", "bom_no='$imgbom_no' AND field_name = 'SHOE'", "file_name");
	$valid = odbc_result($rs, 'status');
	//$prod_family_code = mb_substr($apex_sales_part, 0, 2);
	$prod_family_code=ReturnFieldValueIFS("ifsapp.INVENTORY_PART ip, ifsapp.INVENTORY_PRODUCT_FAMILY IPF","ip.PART_PRODUCT_FAMILY = IPF.PART_PRODUCT_FAMILY
AND  contract='UNIT1' AND part_no='$apex_sales_part'","IP.PART_PRODUCT_FAMILY");	
	if ($prod_family_code == ""){
		$prod_family_code = mb_substr($apex_sales_part, 0, 2);
	}
	$product_family = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code LIKE ('$prod_family_code%')", "prod_family_desc");
	
	
}
?>
<form method="POST" action="cost_home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="costing_form" id="costing_form" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
<div class="sidebar">
<ul>				
<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
<button type="submit" id="submit" value="Save"><li><a id="save"><img alt="" src="images/save.png" title="Save"></a></li></button>
<li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
</ul>
</div>
<div class="main-area">
<div class="table-content">
<div class="headerbar">
<div style="padding:1px;"><h4>MATERIAL COST INFORMATION MANAGE</h4></div>
</div>		
<input type="hidden" name="sql" id="mdl_spec_material_cost_submit" value="mdl_spec_material_cost_submit">
<input type="hidden" name="sample_order_id" value="<?php echo $sample_order_id; ?>">
<input type="hidden" name="sample_order_no" value="<?php echo $sample_order_no; ?>">
<input type="hidden" name="bom_no" value="<?php echo $mdl_bom_id; ?>">
<input type="hidden" name="bom_picture" value="<?php echo $picture; ?>">
<input type="hidden" name="season_code" value="<?php echo $season; ?>">
<input type="hidden" name="season_year" value="<?php echo $season_year; ?>">
<input type="hidden" name="action" value="Save">
<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
<div class="row">
<div class="span4">
<div class="widget">
<div class="widget-title">
<h5 class="col-sm-12" style="padding-left: 0; padding-right:0">MATERIAL COST CALCULATION FOR MDL SPEC ID : <?php echo $mdl_bom_id; ?></h5>
<div class="text-left">
<span class="label label-warning">MDL SRF NO : <?php echo $sample_order_no; ?></span>
</div>
</div>
<div class="padded">
<div class="row">
<div class="col-sm-12 col-md-12">
<div class="thumbnail">
<table>
<tr>
<td><span class="label label-primary">MDL Sales Part :</span></td>
<td>&nbsp;</td>
<td><?php echo $apex_sales_part; ?></td>
</tr>
<tr>
<td><span class="label label-primary">MDL Last :</span></td>
<td>&nbsp;</td>
<td><?php echo $last; ?></td>
</tr>
<tr>
<td><span class="label label-primary">Ref Article Name :</span></td>
<td>&nbsp;</td>
<td><?php echo $refapex_sales_part; ?></td>
</tr>
<tr>
<td><span class="label label-primary">Ref BOM No :</span></td>
<td>&nbsp;</td>
<td><?php echo $imgbom_no; ?></td>
</tr>
<tr>
<td><span class="label label-primary">Ref Article Last :</span></td>
<td>&nbsp;</td>
<td><?php echo $ref_last; ?></td>
</tr>
<tr>
<td><span class="label label-primary">Product Family :</span></td>
<td>&nbsp;</td>
<td><?php echo $product_family; ?></td>
</tr>
<!--<tr>
<td><span class="label label-primary">Sample Status :</span></td>
<td>&nbsp;</td>
<td><?php //echo $sample_status; ?></td>
</tr>
<tr>
<td><span class="label label-primary">Release Status :</span></td>
<td>&nbsp;</td>
<td><?php //echo $release_status; ?></td>
</tr>
<tr>
<td><span class="label label-primary">Agent Responsable :</span></td>
<td>&nbsp;</td>
<td><?php //echo $agent_responsable; ?></select>
</td>
</tr>-->
</table>
</div>
</div>
<div class="col-sm-2 col-md-12">
<div class="thumbnail">
<table>
<tr>
<th><span class="label label-primary">MDL Sample Season :</span></th>
<td>&nbsp;</td>
<td>
<?php echo $season.$season_year; ?>
</td>
</tr>
<tr>
<th><span class="label label-primary">MDL SPEC Create Date :</span></th>
<td>&nbsp;</td>
<td><?php echo $request_date; ?></td>
</tr>
</table>
</div>
</div>
<div class="col-sm-12 col-md-12">
<div class="thumbnail">
<table>							
<tr>
<td>
<div class="sample_img_upload" style="float: left;">
	<span class="label label-primary">Ref Art Picture :</span>
	<?php if ($picture != '') echo "<img width='200' src='bom_img/" . $picture . "'/>"; ?>
</div>
</td>
</tr>
</table>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="span9">
<div class="widget">
<div class="widget-title">Sample Order Material Pre Cost Calculate</div>
<div class="padded">				
<?php
$query = "SELECT
 b.[APEX_SALES_PART]
,b.[ELEMENT_ID]
,b.[ELEMENT_SECTION]
,b.[ELEMENT_CODE]
,b.[ELEMENT]
,(case when b.[MATERIAL]=n.PART_NO then  n.ifs_part else b.MATERIAL end) MATERIAL
,b.[MATERIALDESC]
,b.[UOM]
,b.[QUANTITY]
,n.ifs_part mapped_ifs_part
,b.RATE
FROM tbl_bom_mdl_oms b
left outer join tbl_mdl_new_material n on b.MATERIAL=n.PART_NO
left outer join tbl_element_section es on es.element_section=b.ELEMENT_SECTION
 WHERE MDL_BOM_NO = $mdl_bom_id
order by es.code, ELEMENT_ID asc
";
//ORDER BY MATERIAL, QUANTITY ASC

$rs_dtls = odbc_exec($conn_db, $query);
$total = 0;


$element_section_c="";

if (odbc_num_rows($rs_dtls) > 0) {
echo '<table id="sample_material" class="table-bordered "><thead>
<tr>
<th width="212px">Element</th>
<th width="212px">Material</th>
<th colspan="2" width="212px">Material Desc</th>
<th width="80px">UoM</th>
<th width="95px">Quantity</th>
<th width="83px">Rate/UoM</th>
<th width="83px">Cost (USD)</th>
</tr></thead>';
while (odbc_fetch_row($rs_dtls)) {
$sl = odbc_result($rs_dtls, 'ELEMENT_ID');
$apex_sales_part = odbc_result($rs_dtls, 'APEX_SALES_PART');
$element_sec = odbc_result($rs_dtls, 'ELEMENT_SECTION');
$element = odbc_result($rs_dtls, 'ELEMENT');
$material = odbc_result($rs_dtls, 'MATERIAL');
$material_desc = odbc_result($rs_dtls, 'MATERIALDESC');
//$op_no = odbc_result($rs_dtls, 'OP_NO');
$um = odbc_result($rs_dtls, 'UOM');
$qty = odbc_result($rs_dtls, 'QUANTITY');
//$qty_val = round($qty * 10000)/10000;
$qty_val = number_format((float)$qty, 4, '.', '');
$rate = number_format((float)odbc_result($rs_dtls, 'RATE'), 4, '.', '');
//$prod_family_code = mb_substr($apex_sales_part, 0, 2);

$mapped_ifs_part = odbc_result($rs_dtls, 'mapped_ifs_part');

//$season = mb_substr($apex_sales_part, 0, 2);
//$season_year = mb_substr($apex_sales_part, 0, 2);

$sty="";
if($mapped_ifs_part=="")
$sty=' class="alert alert-info"';


$prod_family_code=ReturnFieldValueIFS("ifsapp.INVENTORY_PART ip, ifsapp.INVENTORY_PRODUCT_FAMILY IPF","ip.PART_PRODUCT_FAMILY= IPF.PART_PRODUCT_FAMILY
AND  contract='UNIT1' AND part_no='$apex_sales_part'","IP.PART_PRODUCT_FAMILY");
if ($prod_family_code == ""){
	$prod_family_code = mb_substr($apex_sales_part, 0, 2);
	$product_family = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code LIKE ('$prod_family_code%')", "prod_family_desc");
}

$rate_euro = "";
if($rate==0 || $rate==0.0000){
$rate = ReturnFieldValue("tbl_cost_material_price", "material_code='$material' AND season_code='$season' AND season_year='$season_year'", "mat_unit_price");
$rate_euro = ReturnFieldValue("tbl_cost_currency_rate", "season='$season' AND season_year='$season_year' AND status = 1", "euro_value");
}
$rate_val = number_format((float)$rate, 4, '.', '');
$cost_val = number_format((float)($qty_val * $rate_val), 4, '.', '');
$total += $cost_val;

$rate_val_euro = number_format((float)$rate_euro, 4, '.', '');
$cost_val_euro = number_format((float)($qty_val * $rate_val_euro), 4, '.', '');
$bom_mat_cost = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "bom_mat_cost");

$overhead_cost = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "overhead_cost");
if ($overhead_cost == ''){
	$ovhead_cost = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='$prod_family_code' AND season_code = '$season' AND season_year = '$season_year'", "over_head_cost");
	$overhead_cost = number_format((float)$ovhead_cost, 4, '.', '');
}

$packing_cost = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='$prod_family_code' AND season_code = '$season' AND season_year = '$season_year'", "packing_cost");
$packing_costs = number_format((float)$packing_cost, 4, '.', '');

$intlin_mat_cost = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "int_lin_mat_cost");
if ($intlin_mat_cost == ''){
	$intlin_mat_cost = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='$prod_family_code' AND season_code = '$season' AND season_year = '$season_year'", "inter_mate_cost");
}
	$commet_cost = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='$prod_family_code' AND season_code = '$season' AND season_year = '$season_year'", "comm_mate_cost");
	$com_met_cost = number_format((float)$commet_cost, 4, '.', '');


$forwording_cost = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "forwording_cost");
if ($forwording_cost == ''){
	$forwor_cost = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='$prod_family_code' AND season_code = '$season' AND season_year = '$season_year'", "forwording_cost");
	$forwording_cost = number_format((float)$forwor_cost, 4, '.', '');
}

$estrej_perc = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='$prod_family_code' AND season_code = '$season' AND season_year = '$season_year'", "estim_reject_perc");
$est_rej_total = ($total+$packing_costs+$com_met_cost)*($estrej_perc/100);

$royalty_total = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "royalty_total");
if ($royalty_total == ''){
	$royalty_per = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='$prod_family_code' AND season_code = '$season' AND season_year = '$season_year'", "royalty_percent");
	$royalty_total = 0;
} else {
	$royalty_per = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "royalty_per");
}

$ncd_total = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "ncd_total");
if ($ncd_total == ''){
	$ncd_percen = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='$prod_family_code' AND season_code = '$season' AND season_year = '$season_year'", "ncd_percent");
	$ncd_total = 0;
} else {
	$ncd_percen = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "ncd_per");
}

$tar_mrpmar_tot = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "tar_mrp_mar_total");
if ($tar_mrpmar_tot == ''){
	$tar_mrpmar_per = ReturnFieldValue("tbl_cost_prod_family_basic", "prod_family_code='$prod_family_code' AND season_code = '$season' AND season_year = '$season_year'", "ter_mrp_mergin_perc");
	$tar_mrpmar_tot = 0;
} else {
	$tar_mrpmar_per = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "tar_mrp_mar_per");
}

$dev_cost_total = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "dev_cost_total");
if ($dev_cost_total == ''){
	$dev_cost_total = 0;
}


$job_work_total = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "job_work_total");
if ($job_work_total == ''){
	$job_work_total = 0;
}

$grand_total = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "bom_total_cost");
if ($grand_total == ''){
	$grand_total = $total+$com_met_cost+$packing_costs+$est_rej_total+$overhead_cost+$forwording_cost+$dev_cost_total+$job_work_total;
}

echo'<tbody>';
if(trim($element_sec)!=trim($element_section_c))
echo'<tr><td colspan=8 style="background-color:#DAF7A6;"><strong>'.$element_sec.'</strong></td></tr>';
$element_section_c=$element_sec;

echo'<tr '.$sty.'>';
echo '<td><input type="hidden" name="sl[]" value="'.$sl.'"/><input type="hidden" name="element_sec[]" value="'.$element_sec.'"/><input type="hidden" name="element[]" value="'.$element.'"/>'.$element.'</td>';
echo '<td><input type="hidden" class="input-medium" name="material[]" value="'.$material.'"/>'.$material.'</td>';
echo '<td colspan="2"><input type="hidden" class="input-medium" name="material_desc[]" value="'.$material_desc.'"/>'.$material_desc.'</td>';
echo '<td><input type="hidden" style="width:50px;" name="um[]" value="'.$um.'"/>'.$um.'</td>';
echo '<td><input type="hidden" style="width:80px;" name="qty[]" class="qty_val" value="'.$qty_val.'"/>'.$qty_val.'</td>';
echo '<td><input type="text" style="width:80px;" name="rate[]"  class="rate_val" value="'.$rate_val.'"/></td>';
echo '<td><input type="text" style="width:80px;" class="costing" name="costing[]" value="'.number_format((float)$cost_val, 4, '.', '').'"/><input type="hidden" style="width:50px;" name="costing_euro[]" value="'.number_format((float)$cost_val_euro, 2, '.', '').'"/></td>';
echo'</tr>';
}

echo'<tr>';
echo '<td colspan="7"><strong>DIRECT MATERIAL COST : </strong></td>';
echo '<td><input type="text" style="width:80px;" name="totalcost" class="totalcost" value="'.number_format((float)$total, 4, '.', '').'" readonly="readonly" /></td>';
echo'</tr>';
echo'<tr>';
echo '<td colspan="7"><strong>PACKING COST : </strong></td>';
echo '<td><input type="text" style="width:80px;" class="packing_cost" name="packing_cost" id="packing_cost" value="'.number_format((float)$packing_costs, 4, '.', '').'" readonly="readonly"/></td>';
echo'</tr>';
?>
<tr>
<td colspan="4" style="width:67%;"><strong>COMMON MATERIALS COST : </strong></td>
<td style="width:5%;"><input type="text" style="width:50px;" class="amu cmc" name="com_met_cost_amu" id="job_work_amu" value="<?php echo number_format((float)$com_met_cost, 4, '.', ''); ?>" readonly="readonly"/></td>
<td style="width:10%;" colspan="2"><input type="hidden" style="width:50px;" class="per" name="com_met_cost_per" id="job_work_per" /></td>
<td><input type="text" style="width:80px;" name="com_met_cost" id="com_met_cost" value="<?php echo number_format((float)$com_met_cost, 4, '.', ''); ?>" readonly="readonly"/></td>
</tr>
<tr>
<td colspan="7" style="width:67%;"><strong>SUB TOTAL : MATERIALS COST : </strong></td>
<td><input type="text" style="width:80px;" name="sub_tot_met_cost" id="sub_tot_met_cost" value="<?php echo number_format((float)($total+$com_met_cost+$packing_costs), 4, '.', ''); ?>" readonly="readonly"/></td>
</tr>
<?php
echo'<tr>';
echo '<td colspan="4" style="width:67%;"><strong>ESTIMATED REJECTION % : </strong></td>';
echo '<td style="width:5%;"><input type="text" style="width:50px;" class="amu erc" name="est_rej_cost_amu" id="est_rej_cost_amu" value="'.number_format((float)$estrej_perc, 4, '.', '').'" readonly="readonly"/></td>';
echo '<td style="width:10%;" colspan="2"><input type="hidden" class="per" name="est_rej_cost_per" id="est_rej_cost_per" /><input type="hidden" class="royal_per" name="royal_per" id="royal_per" value="'.number_format((float)$royalty_per, 4, '.', '').'" /><input type="hidden" class="ncd_percen" name="ncd_percen" id="ncd_percen" value="'.number_format((float)$ncd_percen, 4, '.', '').'" /><input type="hidden" class="tar_mrpmar_per" name="tar_mrpmar_per" id="tar_mrpmar_per" value="'.number_format((float)$tar_mrpmar_per, 4, '.', '').'" /><input type="hidden" class="intlin_mat_cost" name="intlin_mat_cost" id="intlin_mat_cost" value="'.number_format((float)$intlin_mat_cost, 4, '.', '').'" /><input type="hidden" class="forwording_cost" name="forwording_cost" id="forwording_cost" value="'.number_format((float)$forwording_cost, 4, '.', '').'" /></td>';
echo '<td><input type="text" style="width:80px;" name="est_rej_cost_total" id="est_rej_cost_total" value="'.number_format((float)$est_rej_total, 4, '.', '').'" readonly="readonly"/></td>';
echo'</tr>';
echo'<tr>';
echo '<td colspan="7"><strong>TOTAL MATERIAL COST : </strong></td>';
echo '<td><input type="text" style="width:80px;" name="mat_cost_total" id="mat_cost_total" value="'.number_format((float)($total+$com_met_cost+$packing_costs+$est_rej_total), 4, '.', '').'" readonly="readonly"/></td>';
echo'</tr>';
echo'<tr>';
echo '<td colspan="7"><strong>DIRECT LABOUR & FACTORY OVERHEAD : </strong></td>';
echo '<td><input type="text" style="width:80px;" name="over_head_cost" id="over_head_cost" value="'.number_format((float)$overhead_cost, 4, '.', '').'" readonly="readonly"/></td>';
echo'</tr>';
?>
<tr>
<td colspan="7" style="padding: 0px;">
<table width="100%">
<tr>
<td style="width: 20%;" valign="top"><input type="hidden" name="job_work_section" value="JOB WORK"><strong>JOB WORK : </strong></td>
<td style="width: 80%;"><table id="spec_job_work_cost" class="table-bordered" width="100%">
<thead>
<tr>
<th>SL</th>
<th>COST TYPE</th>
<th>AMOUNT</th>
<th>%</th>
<th><a href="#" id="cmd_add_row_job_work"><i class="fa fa-plus-square-o"></i> Add Row</a></th>
</tr> 
</thead>
<tbody>
<?php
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
FROM tbl_cost_bom_ext WHERE bom_no = '".$mdl_bom_id."' AND section = 'JOB WORK'";
$rs_dtls = odbc_exec($conn_db, $query);
if (odbc_num_rows($rs_dtls) > 0) {
while (odbc_fetch_row($rs_dtls)) {
$slr = odbc_result($rs_dtls, 'slr');
$cost_element_type = odbc_result($rs_dtls, 'cost_element_type');
$cost_of_element = odbc_result($rs_dtls, 'cost_of_element');
$cost_percent = odbc_result($rs_dtls, 'cost_percent');
?>
<tr>
<td style="width:8%;"><input type="hidden" name="job_work_slr[]" value="<?php echo $slr; ?>"><span class="label"><?php echo $slr; ?></span></td>
<td style="width:60%;">
<select name="job_work_type[]" class="input-large" id="job_work_type" style="width:100%;">
<option value=""></option>
<option value="Moccasin Cost" <?php if ($cost_element_type == "Moccasin Cost") echo "Selected"; ?>>Moccasin Cost</option>
<option value="Laser Cut" <?php if ($cost_element_type == "Laser Cut") echo "Selected"; ?>>Laser Cut</option>
<option value="Embroidery" <?php if ($cost_element_type == "Embroidery") echo "Selected"; ?>>Embroidery</option>
<option value="Thong Screen Print" <?php if ($cost_element_type == "Thong Screen Print") echo "Selected"; ?>>Thong Screen Print</option>
<option value="Lamination Cost" <?php if ($cost_element_type == "Lamination Cost") echo "Selected"; ?>>Lamination Cost</option>
<option value="Outsourc Job Work Cost" <?php if ($cost_element_type == "Outsourc Job Work Cost") echo "Selected"; ?>>Outsourc Job Work Cost</option>
<option value="Toe Puff and Back Counter Job Work" <?php if ($cost_element_type == "Toe Puff and Back Counter Job Work") echo "Selected"; ?>>Toe Puff and Back Counter Job Work</option>
<option value="Insole Job Work" <?php if ($cost_element_type == "Insole Job Work") echo "Selected"; ?>>Insole Job Work</option>
</select>
</td>
<td style="width:10%;"><input type="text" style="text-transform:uppercase;width:50px;" id="job_work_amu" class="input-small amu job_work" name="job_work_amu[]"  value="<?php echo $cost_of_element; ?>"/></td>
<td style="width:10%;"><input type="text" style="text-transform:uppercase;width:50px;" id="job_work_per" class="input-small per" name="job_work_per[]" value="<?php echo $cost_percent; ?>" readonly /></td>
<td style="width:12%;">&nbsp;</td>
</tr>
<?php }
} else { ?>
<tr>
<td style="width:8%;"><input type="hidden" name="job_work_slr[]" value="1"><span class="label">1</span></td>
<td style="width:60%;">
<select name="job_work_type[]" class="input-large" id="job_work_type" style="width:100%;">
<option value=""></option>
<option value="Moccasin Cost">Moccasin Cost</option>
<option value="Laser Cut">Laser Cut</option>
<option value="Embroidery">Embroidery</option>
<option value="Thong Screen Print">Thong Screen Print</option>
<option value="Lamination Cost">Lamination Cost</option>
<option value="Outsourc Job Work Cost">Outsourc Job Work Cost</option>
<option value="Toe Puff and Back Counter Job Work">Toe Puff and Back Counter Job Work</option>
<option value="Insole Job Work">Insole Job Work</option>
</select>
</td>
<td style="width:10%;"><input type="text" style="text-transform:uppercase;width:50px;" id="job_work_amu" class="input-small amu job_work" name="job_work_amu[]"  value="0"/></td>
<td style="width:10%;"><input type="text" style="text-transform:uppercase;width:50px;" id="job_work_per" class="input-small per" name="job_work_per[]"  value="0" readonly /></td>
<td style="width:12%;">&nbsp;</td>
</tr>
<?php } ?>
</tbody>
</table></td>
</tr>
</table>
</td>
<td valign="top"><input type="text" style="text-transform:uppercase;width:80px;" name="job_work_total" id="job_work_total" value="<?php echo number_format((float)$job_work_total, 4, '.', ''); ?>" readonly="readonly"/></td>
</tr>
<tr>
<td colspan="7" style="padding: 0px;">
<table width="100%">
<tr>
<td style="width: 20%;" valign="top"><input type="hidden" name="dev_section" value="DEVELOPMENT COST"><strong>DEVELOPMENT COST : </strong></td>
<td style="width: 80%;"><table id="spec_dev_cost" class="table-bordered" width="100%">
<thead>
<tr>
<th>SL</th>
<th>COST TYPE</th>
<th>AMOUNT</th>
<th>%</th>
<th><a href="#" id="cmd_add_row_dev_cost"><i class="fa fa-plus-square-o"></i> Add Row</a></th>
</tr> 
</thead>
<tbody>
<?php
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
FROM tbl_cost_bom_ext WHERE bom_no = '".$mdl_bom_id."' AND section = 'DEVELOPMENT COST'";
$rs_dtls = odbc_exec($conn_db, $query);
if (odbc_num_rows($rs_dtls) > 0) {
while (odbc_fetch_row($rs_dtls)) {
$slr = odbc_result($rs_dtls, 'slr');
$cost_element_type = odbc_result($rs_dtls, 'cost_element_type');
$cost_of_element = odbc_result($rs_dtls, 'cost_of_element');
$cost_percent = odbc_result($rs_dtls, 'cost_percent');
?>
<tr>
<td style="width:8%;"><input type="hidden" name="dev_cost_slr[]" value="<?php echo $slr; ?>"><span class="label"><?php echo $slr; ?></span></td>
<td style="width:60%;">
<select name="dev_cost_type[]" class="input-large" id="dev_cost_type" style="width:100%;">
<option></option>
<option value="Knife Cost" <?php if ($cost_element_type == "Knife Cost") echo "Selected"; ?>>Knife Cost</option>
<option value="Last Cost" <?php if ($cost_element_type == "Last Cost") echo "Selected"; ?>>Last Cost</option>
<option value="Mould Cost" <?php if ($cost_element_type == "Mould Cost") echo "Selected"; ?>>Mould Cost</option>
<option value="Heavy Mould Cost" <?php if ($cost_element_type == "Heavy Mould Cost") echo "Selected"; ?>>Heavy Mould Cost</option>
<option value="Development Cost" <?php if ($cost_element_type == "Development Cost") echo "Selected"; ?>>Development Cost</option>
</select>
</td>
<td style="width:10%;"><input type="text" class="input-small amu dev_cost" name="dev_cost_amu[]" style="text-transform:uppercase;width:50px;" value="<?php echo $cost_of_element; ?>"/></td>
<td style="width:10%;"><input type="text" class="input-small per" name="dev_cost_per[]" style="text-transform:uppercase;width:50px;" value="<?php echo $cost_percent; ?>" readonly /></td>
<td style="width:12%;">&nbsp;</td>
</tr>
<?php }
} else { ?>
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
<td style="width:10%;"><input type="text" class="input-small per" name="dev_cost_per[]" style="text-transform:uppercase;width:50px;" value="0.0000" readonly /></td>
<td style="width:12%;">&nbsp;</td>
</tr>
<?php } ?>
</tbody>
</table></td>
</tr>
</table>
</td>
<td valign="top"><input type="text" style="width:80px;" name="dev_cost" id="dev_cost" value="<?php echo number_format((float)$dev_cost_total, 4, '.', ''); ?>" readonly="readonly"/><input type="hidden" name="gross_margin" id="gross_margin" value="0.0000"/></td>
</tr>

<tr>
<td colspan="7"><strong>FORWORDING COST : </strong></td>
<td><input type="text" style="width:80px;" name="forwording_cost" id="forwording_cost" value="<?php echo number_format((float)$forwording_cost, 4, '.', ''); ?>" readonly="readonly"/></td>
</tr>
<?php
echo'<tr>';
echo '<td colspan="7"><strong>ARTICLE FACTORY COST : </strong></td>';
echo '<td><input type="text" style="width:80px;" name="grand_total" id="grand_total" value="'.number_format((float)$grand_total, 4, '.', '').'" readonly="readonly"/></td>';
echo'</tr>';
echo'<tr>';
echo '<td colspan="7"></td>';
echo '<td><input type="button" class="btn btn-success btn-lg" id="AllCalcu" value="CALCULATE"/></td>';
echo'</tr>';
} else {
echo '<table id="sample_material" class="table-bordered "><thead>
<tr>
<th>SL</th>
<th>Element</th>
<th class="label">Material</th>
<th class="label">Color</th>
<th><span class="label">UoM</span></th>
<th><a href="#" id="cmd_add_row_syn_edit">Add Row</a></th>
</tr></thead><tbody>';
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
var rowid = 1;
var row_id = 1;

$(document).on("change", ".rate_val", function() {
	var rate_val= $(this).val();
	var rate= parseFloat(rate_val);
	var qty_val= $(this).closest("tr").find(".qty_val").val();
	var qty= parseFloat(qty_val);
	var costing=rate*qty;
	$(this).closest("tr").find(".costing").val(costing);
	est_rej_cost();
	g_total();
});

$(document).on("change", ".costing", function() {
	est_rej_cost();
	g_total();
});

$(document).on("change", "#over_head_cost", function() {
	est_rej_cost();
	g_total();
});

$(document).on("change", "#packing_cost", function() {
	//job_work_total();
	//dev_cost_total();
	//est_rej_cost();
	//g_total();
});

$(document).on("change", ".amu", function() {
	$.when( percent_calc() ).done(function() {
		$.when(cmc_cost_total()).done(function(){
			$.when(est_rej_cost()).done(function(){
				$.when(dev_cost_total()).done(function(){
					job_work_total();
				});
			});
		});
	});
});

$(document).on("change", ".per", function() {
	$.when( amount_calc() ).done(function() {
		$.when(cmc_cost_total()).done(function(){
			$.when(est_rej_cost()).done(function(){
				$.when(dev_cost_total()).done(function(){
					job_work_total();
				});
			});
		});
	});
});

function percent_calc(){
	$(".amu").each(function(){
		var amu= $(this).val();
		var totalcost= $(".totalcost").val();
		var per= parseFloat((amu/totalcost)*100).toFixed(4);
		$(this).closest("tr").find(".per").val(per);
	});
}

function amount_calc(){
	$(".per").each(function(){
		var per= $(this).val();
		var totalcost= $(".totalcost").val();
		var amount_calc= parseFloat((per*totalcost)/100).toFixed(4);
		$(this).closest("tr").find(".amu").val(amount_calc);
	});
}

function job_work_total(){
	var j_total=0;
	$(".job_work").each(function(){
		j_total+=parseFloat($(this).val());
	})
	j_total = parseFloat(j_total).toFixed(4);
	$("#job_work_total").val(j_total);
	g_total();
}
// 
function dev_cost_total(){
	var d_total=0;
	$(".dev_cost").each(function(){
		d_total+=parseFloat($(this).val());
	})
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
//est_rej_cost_amu//amu erc
function est_rej_cost(){
	var est_total=0;
	var est_val_cal=0;
	var all_mat_cost = $(".totalcost").val();
	all_mat_cost = parseFloat(all_mat_cost);
	var all_pack_cost = $(".packing_cost").val();
	all_pack_cost = parseFloat(all_pack_cost);
	var com_mat_cost = $(".cmc").val();
	com_mat_cost = parseFloat(com_mat_cost);
	$(".erc").each(function(){
		est_total+=parseFloat($(this).val());
	})
	est_val_cal = (all_mat_cost+all_pack_cost+com_mat_cost)*(est_total/100);
	est_val_cal = parseFloat(est_val_cal).toFixed(4);
	$("#est_rej_cost_total").val(est_val_cal);
	g_total();
}
// G.Total Cost Cal
function g_total(){
	var p = $("#packing_cost").val();
	p = parseFloat(p);
	var sum = 0;
	var matsum = 0;
	//var tmrp = $(this).closest("tr").find(".target_mrp").val();
	//var tmrp = $("#target_mrp").val();
	//var a= parseFloat(tmrp);
	$(".costing").each(function(){
		matsum += +$(this).val();
		//sum = matsum + p;
		sum = matsum;
		sum = parseFloat(sum).toFixed(4);
	});
	$(".totalcost").val(sum);
	var x = $(".totalcost").val();
	x = parseFloat(x);
	var y = $("#over_head_cost").val();
	y = parseFloat(y);
	var c= $("#com_met_cost").val();
	c=parseFloat(c);
	var e= $("#est_rej_cost_total").val();
	e=parseFloat(e);
	var d= $("#dev_cost").val();
	d=parseFloat(d);
	var j= $("#job_work_total").val();
	j=parseFloat(j);
	var k= $("#packing_cost").val();
	k=parseFloat(k);
	var m= $("#forwording_cost").val();
	m=parseFloat(m);
	var z = x + y + c + d + j + e + k+m;
	z = parseFloat(z).toFixed(4);
	//var sm = parseFloat(((a-z)/a)*100).toFixed(4);
	$("#grand_total").val(z);
	//$("#gross_margin").val(sm);
}

$('#AllCalcu').click(function(){
	percent_calc();
	amount_calc();
	job_work_total();
	dev_cost_total();
	cmc_cost_total();
	est_rej_cost();
	g_total();
});

//mojjammal
$('#cmd_add_row_job_work').live('click', function () {
	var slVal = 1 + rowid;
	var newrow = '<tr id="rowadd'+rowid+'"><td><input type="hidden" name="job_work_slr[]" value="'+slVal+'"><span class="label">'+slVal+'</span></td><td><select name="job_work_type[]" id="job_work_type'+rowid+'" class="input-large" style="width:100%;" ><option value=""></option><option value="Moccasin Cost">Moccasin Cost</option><option value="Laser Cut">Laser Cut</option><option value="Embroidery">Embroidery</option><option value="Thong Screen Print">Thong Screen Print</option><option value="Lamination Cost">Lamination Cost</option><option value="Outsourc Job Work Cost">Outsourc Job Work Cost</option><option value="Toe Puff and Back Counter Job Work">Toe Puff and Back Counter Job Work</option><option value="Insole Job Work">Insole Job Work</option></select></td><td><input type="text" name="job_work_amu[]" class="amu job_work"  style="text-transform:uppercase;width:50px;" value="0"/></td><td><input type="text" name="job_work_per[]"  class="per" style="text-transform:uppercase;width:50px;" value="0" readonly /></td><td><a href="#" id="'+rowid+'" class="drop_up" name="drop_up"><i class="fa fa-trash-o fa-lg"></i> &nbsp;Remove</a></td></tr>';
	$("table#spec_job_work_cost tr:last").after(newrow);
	rowid++;
});

//mojjammal
$('#cmd_add_row_dev_cost').live('click', function () {
	var srlVal = 1 + row_id;
	var new_row = '<tr id="row_add'+row_id+'"><td><input type="hidden" name="dev_cost_slr[]" value="'+srlVal+'"><span class="label">'+srlVal+'</span></td><td><select name="dev_cost_type[]" id="dev_cost_type'+row_id+'" class="input-large" style="width:100%;" ><option></option><option value="Knife Cost">Knife Cost</option><option value="Last Cost">Last Cost</option><option value="Mould Cost">Mould Cost</option><option value="Heavy Mould Cost">Heavy Mould Cost</option><option value="Development Cost">Development Cost</option></select></td><td><input type="text" name="dev_cost_amu[]" class="amu dev_cost"  style="text-transform:uppercase;width:50px;" value="0"/></td><td><input type="text" name="dev_cost_per[]" class="per "  style="text-transform:uppercase;width:50px;" value="0" readonly /></td><td><a href="#" id="'+row_id+'" class="drop_dn" name="drop_dn"><i class="fa fa-trash-o fa-lg"></i> &nbsp;Remove</a></td></tr>';
	$("table#spec_dev_cost tr:last").after(new_row);
	row_id++;
});

$('.drop_up').live('click', function () {
	var id = $(this).attr('id');
	var r = confirm("Do You Want To Remove This Row?");
	if (r == true) {
		var row = "#rowadd" + id;
		$(row).remove();
	}
});

$('.drop_dn').live('click', function () {
	var id = $(this).attr('id');
	var r = confirm("Do You Want To Remove This Row?");
	if (r == true) {
		var row = "#row_add" + id;
		$(row).remove();
	}
});
</script>
<?php
}



/**
 * Created By Shah Mojjammal
 * Date : 31-12-2018
 * MDL Pre_Cost Calculation Save.
 */
function mdl_spec_material_cost_submit() {
	require('admin/connection.php');
	$user_id = $_SESSION['SESS_MEMBER_ID'];
	
 	/* 
	echo "<pre>";
	print_r($_POST);
	echo "</pre>";
	die();
	  */
	
	
	$_SESSION['SESS_prevFormID'] = "";
	if ($_SESSION['SESS_prevFormID'] == $_POST['user_from_id']):
		$msg = "Form Already Submitted ";
		message($msg);
		return false;
	endif;
	$_SESSION['SESS_prevFormID'] = $_POST['user_from_id'];
	$Return = odbc_autocommit($conn_db, FALSE);
	$entry_date = date('Y-m-d H:i:s');
	
	$sample_order_id = $_POST['sample_order_id'];
	$sample_order_no = $_POST['sample_order_no'];
	$bom_no = $_POST['bom_no'];
	$royalty_per = $_POST['royal_per'];
	$ncd_percen = $_POST['ncd_percen'];
	$tar_mrpmar_per = $_POST['tar_mrpmar_per'];
	$intlin_mat_cost = $_POST['intlin_mat_cost'];
	$forwording_cost = $_POST['forwording_cost'];
	$bom_picture = $_POST['bom_picture'];
	$season_code = $_POST['season_code'];
	$season_year = $_POST['season_year'];
	$val = '';
	$totalcost = '';
	$over_head_cost = '';
	$packing_cost = '';
	$job_work_total = '';
	$dev_cost_total = '';
	$com_met_cost = '';
	$est_rej_total = '';
	$est_rej_per_val = '';
	$grand_total = '';
	$bom_total_cost = '';
	$costing_euro = '';
	$sl = $_POST['sl'];
	
	$apex_sales_part = ReturnFieldValue("tbl_bom_mdl_oms_master", "MDL_BOM_NO='$bom_no'", "MDL_APX_SALES_PART");
	$chk_bom_no = ReturnFieldValue("tbl_cost_bom_master", "bom_no='$bom_no'", "bom_no");
	$chk_bomno = ReturnFieldValue("tbl_cost_bom", "bom_no='$bom_no'", "bom_no");
	
	if ($chk_bomno != ""){
		
	} else {
		 $sql_Mas = "INSERT INTO tbl_cost_bom ([BOM_NO],[APEX_SALES_PART],[LAST],[ELEMENT_ID],[ELEMENT_SECTION],[ELEMENT_CODE],[ELEMENT],[MATERIAL],[MATERIALDESC],[UOM],[QUANTITY],[CREATEDATE],[user_id],[RATE]) SELECT [MDL_BOM_NO],[APEX_SALES_PART],[LAST],[ELEMENT_ID],[ELEMENT_SECTION],[ELEMENT_CODE],[ELEMENT],[MATERIAL],[MATERIALDESC],[UOM],[QUANTITY],[CREATEDATE],[user_id],[RATE] FROM tbl_bom_mdl_oms WHERE MDL_BOM_NO = $bom_no";
		
		odbc_exec($conn_db, $sql_Mas);
	}
		
	if (isset($sl)) {
		foreach ($sl as $i => $sl1) {
			$rate = $_POST['rate'][$i];
			$element_sec = $_POST['element_sec'][$i];
			$costing = $_POST['costing'][$i];
			$costing_euro = $_POST['costing_euro'][$i];
			
			$val.="UPDATE tbl_cost_bom SET RATE='$rate',cost_of_mat='$costing',euro_cost_of_mat='$costing_euro', season_code='$season_code', season_year='$season_year' WHERE bom_no='$bom_no' AND ELEMENT_ID='$sl1' AND ELEMENT_SECTION='$element_sec';";
		}
		$val = rtrim($val, ',');
		$sql_history = "INSERT INTO tbl_cost_bom_history SELECT * FROM tbl_cost_bom WHERE bom_no = '$bom_no'";
		odbc_exec($conn_db, $sql_history);
		odbc_exec($conn_db, $val);
	} 

	if ($bom_no != "") {
		$sql1 = "INSERT INTO tbl_cost_bom_master_history SELECT * FROM tbl_cost_bom_master WHERE bom_no IN ('$bom_no')";
		 odbc_exec($conn_db, $sql1); 
		$totalcost = $_POST['totalcost'];
		$over_head_cost = $_POST['over_head_cost'];
		$job_work_total = $_POST['job_work_total'];
		$dev_cost_total = $_POST['dev_cost'];
		$com_met_cost = $_POST['com_met_cost'];
		$packing_cost = $_POST['packing_cost'];
		$est_rej_per_val = $_POST['est_rej_cost_amu'];
		$est_rej_total = $_POST['est_rej_cost_total'];
		$grand_total = $_POST['grand_total'];
		$bom_total_cost = $grand_total;
		
		if ($chk_bom_no != ""){
			$sql2 = "UPDATE tbl_cost_bom_master SET bom_mat_cost='$totalcost', job_work_total='$job_work_total', dev_cost_total='$dev_cost_total', com_met_cost='$com_met_cost', est_rej_total='$est_rej_total', overhead_cost='$over_head_cost', bom_total_cost='$bom_total_cost',est_rej_per = '$est_rej_per_val', packing_cost='$packing_cost', royalty_per='$royalty_per', ncd_per='$ncd_percen', tar_mrp_mar_per='$tar_mrpmar_per', int_lin_mat_cost='$intlin_mat_cost', forwording_cost='$forwording_cost', shoe_image='$bom_picture', season_code='$season_code', season_year='$season_year', active_status=1, update_by='$user_id', update_date = '$entry_date' WHERE bom_no IN ('$bom_no')";
		}else{
			$sqlMas = "INSERT INTO tbl_cost_bom_master ([bom_no],[apex_sales_part],[last],[revision],[alternativeno],[bom_group],[note],[sock_knife_no],[user_id],[entry_date],[update_date],[update_by],[outsole],[SOCKS_BRANDING], [status_of_bom]) SELECT [MDL_BOM_NO],[MDL_APX_SALES_PART],[MDL_LAST],'' [revision],'' [alternativeno],[BOM_GROUP],[NOTE],[SOCK_KNIFE_NO],[USER_ID],[ENTRY_DATE],[UPDATE_DATE],[UPDATE_BY],[OUTSOLE],[SOCKS_BRANDING], '' status_of_bom FROM tbl_bom_mdl_oms_master WHERE MDL_BOM_NO = '$bom_no'";
			
			odbc_exec($conn_db, $sqlMas);
			
			$sql2 = "UPDATE tbl_cost_bom_master SET bom_mat_cost='$totalcost', job_work_total='$job_work_total', dev_cost_total='$dev_cost_total', com_met_cost='$com_met_cost', est_rej_total='$est_rej_total', overhead_cost='$over_head_cost', bom_total_cost='$bom_total_cost',est_rej_per = '$est_rej_per_val', packing_cost='$packing_cost', royalty_per='$royalty_per', ncd_per='$ncd_percen', tar_mrp_mar_per='$tar_mrpmar_per', int_lin_mat_cost='$intlin_mat_cost', forwording_cost='$forwording_cost', shoe_image='$bom_picture', season_code='$season_code', season_year='$season_year', active_status=1, update_by='$user_id', update_date = '$entry_date' WHERE bom_no IN ('$bom_no')";
		}
		
		odbc_exec($conn_db, $sql2);

		$sql_chk="SELECT bom_no FROM [tbl_cost_bom_ext] WHERE [bom_no] = '".$bom_no."'";
		$rs_chk = odbc_exec($conn_db,$sql_chk);
		$chk_spec = odbc_result($rs_chk,"bom_no");
		if ($chk_spec != "") {
			$copy_sql = "INSERT INTO [tbl_cost_bom_ext_history] SELECT * FROM [tbl_cost_bom_ext] WHERE [bom_no] = '".$bom_no."'";
			odbc_exec($conn_db, $copy_sql);
			
			$del_sql = "DELETE FROM [tbl_cost_bom_ext] WHERE [bom_no] = '".$bom_no."'";
			odbc_exec($conn_db, $del_sql);
		}
		
		// Cost of job work
		$val_ele = '';
		$section = $_POST['job_work_section'];
		$srl = $_POST['job_work_slr'];
		$job_work_type = $_POST['job_work_type'];
		$job_work_amu = $_POST['job_work_amu'];
		$job_work_per = $_POST['job_work_per'];
		if (isset($srl)) {
			foreach ($srl as $i => $serial) {
				$job_work_type1 = $job_work_type[$i];
				$job_work_amu1 = $job_work_amu[$i];
				$job_work_per1 = $job_work_per[$i];
				$val_ele.="('$serial','$bom_no','$apex_sales_part','$section','$job_work_type1','$job_work_amu1','$job_work_per1','$season_code','$season_year','$entry_date','$user_id'),";
			}
			$val_ele = rtrim($val_ele, ',');
			$qry_sec = "INSERT INTO tbl_cost_bom_ext	([slr],[bom_no],[apex_sales_part],[section],[cost_element_type],[cost_of_element],[cost_percent],[season_code],[season_year],[create_date],[user_id]) VALUES $val_ele";
			odbc_exec($conn_db, $qry_sec);
		}
		
		// Cost of Development
		$val_dev = '';
		$section_dev = $_POST['dev_section'];
		$srl = $_POST['dev_cost_slr'];
		$dev_cost_type = $_POST['dev_cost_type'];
		$dev_cost_amu = $_POST['dev_cost_amu'];
		$dev_cost_per = $_POST['dev_cost_per'];
		if (isset($srl)) {
			foreach ($srl as $i => $serial) {
				$dev_cost_type1 = $dev_cost_type[$i];
				$dev_cost_amu1 = $dev_cost_amu[$i];
				$dev_cost_per1 = $dev_cost_per[$i];
				$val_dev.="('$serial','$bom_no','$apex_sales_part','$section_dev','$dev_cost_type1','$dev_cost_amu1','$dev_cost_per1','$season_code','$season_year','$entry_date','$user_id'),";
			}
			$val_dev = rtrim($val_dev, ',');
			$qry_dev = "INSERT INTO tbl_cost_bom_ext	([slr],[bom_no],[apex_sales_part],[section],[cost_element_type],[cost_of_element],[cost_percent],[season_code],[season_year],[create_date],[user_id]) VALUES $val_dev";
			odbc_exec($conn_db, $qry_dev);
		}
	}
	if (!odbc_error()) {
		odbc_commit($conn_db);
		?>
			<script language="javascript">alert("Cost Insert Successfully");</script>
		<?php
	} else {
		echo odbc_errormsg($conn_db);
		odbc_rollback($conn_db);
	}
	odbc_close($conn_db);
	pre_cost_calc_mdlbom_search();
}
?>
