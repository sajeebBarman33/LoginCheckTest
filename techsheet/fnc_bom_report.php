<?php
function sample_bom_search() {
	?>

<div class="sidebar">
	<ul>
		<li>
			<a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a>
		</li>
		<li>
			<a ><span id="bom_structure_search_criteria"><i class="fa fa-search fa-2x text-center"></i> </a> </span>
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
			<div class="col-md-3">
				<div class="widget">
					<div class="widget-title">
						BOM DETAIL SEARCH
					</div>
					<div class="padded">
						<form method="POST" action="techsheet.php" >
							<input type="hidden" name="sql" value="sample_bom_search_submit">

							<table width="100%">
								<tr>
									<td>SEASON</td>
									<td>
										<select name="season" class="input-mini">
											<option value=""></option>
											<option value="SS">SS</option>
											<option value="AW">AW</option>
										</select>

										<select name="season_year"  class="input-mini">
											<option value=""></option>
											<?php
for ($i = date("y") + 1; $i > 14; $i--) {
		echo '<option value="' . $i . '">' . $i . '</option>';
	}
	?>

										</select>
									</td>
								</tr>

								<tr>
									<td>SRF</td>
									<td><input type="text" name="sample_order_no" class="form-control" /></td>
								</tr>

								<tr>
									<td>LAST</td>
									<td><input type="text" name="last" class="form-control" /></td>
								</tr>
								<tr>
									<td>APEX SALES PART</td>
									<td><input type="text" name="apex_sales_part" class="form-control" /></td>
								</tr>

								<tr>
									<td>BOM</td>
									<td><input type="text" name="bom_no" class="form-control" /></td>
								</tr>

							</table>
							<button type="submit" class="btn btn-success" >Submit</button>
						</form>
					</div>
				</div>

			</div>


			<?php
}

function sample_bom_search_submit() {

	include "admin/connection.php";

	$season = $_POST['season'];
	$season_year = $_POST['season_year'];
	$sample_order_no = $_POST['sample_order_no'];
	$last = $_POST['last'];
	$apex_sales_part = $_POST['apex_sales_part'];
	$bom_no = $_POST['bom_no'];
	$condition="";

if (trim($season) != "") {
		$condition .= " AND s.season='" . $season . "'";
	}

	if (trim($season_year) != "") {
		$condition .= " AND s.season_year='" . $season_year . "'";
	}

	if ($sample_order_no != "") {
		$condition .= " AND s.sample_order_no='" . $sample_order_no . "'";
	}

	if ($last != "") {
		$condition .= " AND s.last='" . $last . "'";
	}

	if ($apex_sales_part != "") {
		$condition .= " AND s.apex_sales_part='" . $apex_sales_part . "'";
	}

	if ($bom_no != "") {
		$condition .= " AND b.bom_no=" . $bom_no;
	}

$con=ltrim($condition," AND");
	if($con!=""){
		$condition= " WHERE ". $con;
	}

 $query = "SELECT s.sample_order_no, s.group_no, s.last, s.apex_sales_part, s.bom_no, b.element, b.material, b.materialdesc, b.stampa_code, b.uom, b.quantity, b.op_no   FROM tbl_sample_info s inner join tbl_bom b on s.bom_no=b.bom_no " . $condition . " ORDER BY b.bom_no, b.element_section, cast(b.element_code as int)";

	$rs = odbc_exec($conn_db, $query);

	$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = "BOM_DETAIL";
	$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $query;
	$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'ROUND'] = 5;

	?>

<div class="sidebar">
	<ul>
		<li>
			<a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a>
		</li>
		<li>
			<a ><span id="bom_structure_search_criteria"><i class="fa fa-search fa-2x text-center"></i> </a> </span>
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
			<div class="col-md-3">
				<div class="widget">
					<div class="widget-title">
						BOM DETAIL SEARCH
					</div>
					<div class="padded">
						<form method="POST" action="techsheet.php" >
							<input type="hidden" name="sql" value="sample_bom_search_submit">

							<table width="100%">
								<tr>
									<td>SEASON</td>
									<td>
										<select name="season" class="input-mini">
											<option value=""></option>
											<option value="SS">SS</option>
											<option value="AW">AW</option>
										</select>

										<select name="season_year"  class="input-mini">
											<option value=""></option>
											<?php
for ($i = date("y") + 1; $i > 14; $i--) {
		echo '<option value="' . $i . '">' . $i . '</option>';
	}
	?>

										</select>
									</td>
								</tr>

								<tr>
									<td>SRF</td>
									<td><input type="text" name="sample_order_no" class="form-control" /></td>
								</tr>

								<tr>
									<td>LAST</td>
									<td><input type="text" name="last" class="form-control" /></td>
								</tr>
								<tr>
									<td>APEX SALES PART</td>
									<td><input type="text" name="apex_sales_part" class="form-control" /></td>
								</tr>

								<tr>
									<td>BOM</td>
									<td><input type="text" name="bom_no" class="form-control" /></td>
								</tr>

							</table>
							<button type="submit" class="btn btn-success" >Submit</button>
						</form>
					</div>
				</div>

			</div>

			<div class="col-md-9">
				<div class="widget">
					<div class="widget-title">
						BOM DETAIL SEARCH RESULT <a href="write_excel.php" target="_Blank" class="btn pull-right">Excel</a>
					</div>
					<div class="padded">
						<?php
echo ODBCToHTMLTable($rs, 'class="table table-bordered table-condensed"', '');
	?>
					</div>
				</div>
			</div>
			</div>
			<?php
}
?>