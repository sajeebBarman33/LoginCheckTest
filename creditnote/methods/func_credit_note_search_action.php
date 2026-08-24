<?php
if (isset($_GET['cn_no']) && isset($_GET["token"]) && $_GET["token"]== "credit_note_delete") {
	include ('../../admin/connection.php');
	$cn_no = $_GET['cn_no'];
	$cn_last_stage = $_GET['cn_stage'];
	odbc_exec($conn_db,"INSERT INTO tbl_cn_credit_note_master_h SELECT * FROM tbl_cn_credit_note_master WHERE cn_no = '".$cn_no."'");
	$query = "UPDATE tbl_cn_credit_note_master SET cn_status = 0,last_stage = $cn_last_stage WHERE cn_no = '".$cn_no."'";
	odbc_exec($conn_db, $query);
	exit();
}

if (isset($_GET['cn_no']) && isset($_GET["token"]) && $_GET["token"]== "cn_details_hold") {
	include ('../../admin/connection.php');
	$cn_no = $_GET['cn_no'];
	$cn_last_stage = $_GET['cn_stage'];
	odbc_exec($conn_db,"INSERT INTO tbl_cn_credit_note_master_h SELECT * FROM tbl_cn_credit_note_master WHERE cn_no = '".$cn_no."'");
	$query = "UPDATE tbl_cn_credit_note_master SET cn_status = 9,last_stage = $cn_last_stage WHERE cn_no = '".$cn_no."'";
	odbc_exec($conn_db, $query);
	cn_hold_email($cn_no);
	exit();
}

if (isset($_GET['cn_no']) && isset($_GET["token"]) && $_GET["token"]== "cn_details_unhold") {
	include ('../../admin/connection.php');
	$cn_no = $_GET['cn_no'];
	$cn_restore_stage = $_GET['cn_stage'];
	odbc_exec($conn_db,"INSERT INTO tbl_cn_credit_note_master_h SELECT * FROM tbl_cn_credit_note_master WHERE cn_no = '".$cn_no."'");
	$query = "UPDATE tbl_cn_credit_note_master SET cn_status = $cn_restore_stage,last_stage = NULL WHERE cn_no = '".$cn_no."'";
	odbc_exec($conn_db, $query);
	cn_hold_email($cn_no);
	exit();
}
?>
<?php
function search_form_for_credit_note() {
	//mojjammal
	include ('../admin/connection.php');
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	?>
	<form method="POST" action="index.php" id="credit_note_search_form"  enctype="multipart/form-data" class="form-horizontal" role="form">
		<input type="hidden" name="sql" value="credit_note_search_form_submit">
		<input type="hidden" name="user_from_id" value="<?php echo uniqid($user_id . '_') ?>">
		<div class="row">
			<div class="col-md-6">
			<div class="input-group" id="search" style="border: 1px solid #d2d2d2;">
			<div class="input-group-btn">
                    <div class="btn-group" role="group">
				<div class="form-group">
					<label class="label"><h2 style="color: black; font-weight: bold; font-size: 16px;"><i class="fa fa-search"></i> &nbsp;&nbsp;&nbsp; ALL CREDIT NOTE SEARCH</h2></label>
				</div>
				<div class="form-group">
					<div class="col-md-3">
						<span class="label label-success">SEASON</span>
					</div>
					<div class="col-md-8">
						<select
						class="form-control" id="season" name="season">
						<?php
						$SQL = "select ord_season,ord_season_year from tbl_released_order_om group by ord_season,ord_season_year order by ord_season_year, ord_season";
						$rs = odbc_exec ( $conn_db, $SQL );
						while ( odbc_fetch_row ( $rs ) ) {
						$ord_season = odbc_result ( $rs, "ord_season" ) . odbc_result ( $rs, "ord_season_year" );
						echo '<option value="' . $ord_season . '">' . $ord_season . '</option>';
						}
						?>
						</select>
					</div>
				</div>
				<div class="form-group">
					<div class="col-md-3">
						<span class="label label-success">CUSTOMER</span>
					</div>
					<div class="col-md-8">
						<SELECT
						name="cust_code" id="cust_code" CLASS="form-control">
						<option value="">ALL CUSTOMER</option>
						<?php
						$SQL = "select * from tbl_cn_ncd_commission ORDER BY cust_name";
						$rs = odbc_exec ( $conn_db, $SQL );
						while ( odbc_fetch_row ( $rs ) ) {
						$cust_code = odbc_result ( $rs, "cust_code" );
						$cust_name = odbc_result ( $rs, "cust_name" );
						echo '<option value="' . $cust_code . '">' . $cust_name . '</option>';
						}
						?>
						</SELECT>
					</div>
				</div>
				<div class="form-group">
					<div class="col-md-3">
						<span class="label label-success">DEBIT NOTE</span>
					</div>
					<div class="col-md-8">
						<input type="text" name="debit_note" class="form-control">
					</div>
				</div>
				<div class="form-group">
					<div class="col-md-3">
						<span class="label label-success">CREDIT NOTE</span>
					</div>
					<div class="col-md-8">
						<input type="text"	name="credit_note" class="form-control">
					</div>
				</div>
				<div class="form-group">
					<div class="col-md-3">
						<label for="contain" class="label label-success">STAGES</label>
					</div>
					<div class="col-md-8">
						<select name="reason_stages" id="reason_stages" class="form-control">
							<option value="">ALL STAGES</option>
							<option value="1">NOT RELEASED</option>
							<?php
							$SQL = "SELECT cn_status, 'Status' = 
							CASE when cn_status=2 then 'RELEASED'
								when cn_status=3 then 'APPROVED'
								when cn_status=4 then 'SENT FOR REVIEW'
								when cn_status=5 then 'PARTIALLY ADJUSTED'
								when cn_status=6 then 'ADJUSTED'
								when cn_status=7 then 'RELEASED BY IB AFTER REVIEW'
								else '' end
							FROM tbl_cn_credit_note_master
							WHERE cn_status > 1
							GROUP BY cn_status
							ORDER BY cn_status";
							$rs = odbc_exec ( $conn_db, $SQL );
							while ( odbc_fetch_row ( $rs ) ) {
							$cn_status = odbc_result ( $rs, "cn_status" );
							$Status = odbc_result ( $rs, "Status" );
							echo '<option value="' . $cn_status . '">' . $Status . '</option>';
							}
							?>
						</select>
					</div>
				</div>
				<div class="form-group">
					<div class="col-md-3 col-md-offset-8">
						<button type="submit" name="send" value="send" class="btn btn-info btn-mini " id="send">
						<i class="fa fa-search"></i> SEARCH </button>
					</div>
				</div>
			</div>
			</div>
			</div>
			</div>
			<div class="col-md-6">
			</div>
		</div>
	</form>


                <?php
            }

function search_form_for_credit_note_submit() {
	//mojjammal
	include ('../admin/connection.php');
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	$user_type = $_SESSION['SESS_PREVELIGE'];

                $condition = '';
                if (!empty($_POST['season'])) {
                    $season = $_POST['season'];
                    $condition.=" AND tcm.season = '".$season."'";
                }
                if (!empty($_POST['cust_code'])) {
                    $cust_code = $_POST['cust_code'];
                    $condition.=" AND tcm.cust_code = '".$cust_code."'";
                }
                if (!empty($_POST['debit_note'])) {
                    $debit_note = $_POST['debit_note'];
                    $condition.=" AND tcm.dn_ref_no = '".$debit_note."'";
                }
                if (!empty($_POST['credit_note'])) {
                    $credit_note = $_POST['credit_note'];
                    //$condition.=" AND cn_no = '".$credit_note."'";
                    $condition.=" AND tcm.cn_no  LIKE ('%' + LTRIM(RTRIM('".$credit_note."')) + '%')";
                }
                if (!empty($_POST['reason_stages'])) {
                    $reason_stages = $_POST['reason_stages'];
                    $condition.=" AND tcm.cn_status = '".$reason_stages."'";
                }
				
                ?>

<form method="POST" action="index.php" id="cn_qc_ncd_discount_update_form" enctype="multipart/form-data">
	<input type="hidden" name="sql" value="cn_qc_ncd_discount_update_form_submit">
	<input type="hidden" name="user_from_id" value="<?php echo uniqid($user_id.'_') ?>">
	<input type="hidden" name="cn_no" value="<?php echo $cn_no; ?>">
	<div class="box">
		<div class="box-header">
			<h2>CREDIT NOTE SEARCH RESULT</h2>
			<div class="box-icon">
				<a class="btn-max"></a> <a class="btn-close"><i class="fa fa-times"></i></a>
			</div>
		</div>
<div class="box-content">
			<div class="row">
				<div class="row-fluid">
					<div class="col-md-12">
						<div class="box-inner">
							<div class="form-group">
								<div class="hide alert badge-red " role="alert" id="warning"
									style="color: #FFFFFF;"></div>
								<div class="my-box " id="my-box" style="max-height: 400px !important;">
									<div class="table-responsive">
										<table id="table_dynamic"
											class="table table-fixed table-condensed table-bordered table-hover">
											<thead>
												<tr>
													<th>CN#</th>
													<th>DN#</th>
													<th>TYPE</th>
													<th>CUSTOMER</th>
													<th>AMOUNT</th>
													<th>STAGE</th>
													<th>RELEASE</th>
													<th>EDIT</th>
													<th>PRINT</th>
													<th>VIEW</th>
													<th>DOWNLOAD FILE</th>
													<th>DELETE</th>
												</tr>
											</thead>
											<tbody>
	<?php
	$trid = 1;
	$SQL = "SELECT tcm.*, tcm.cn_status, 'Status' = 
	CASE when tcm.cn_status=1 then 'NOT RELEASED'
	when tcm.cn_status=2 then 'RELEASED'
	when tcm.cn_status=3 then 'APPROVED'
	when tcm.cn_status=4 then 'SENT FOR REVIEW'
	when tcm.cn_status=5 then 'PARTIALLY ADJUSTED'
	when tcm.cn_status=6 then 'ADJUSTED'
	when tcm.cn_status=7 then 'RELEASED BY IB AFTER REVIEW'
	when tcm.cn_status=9 then 'HOLD BY EXPORT'
	else '' end
	,tcm.dn_attachment
	,tcm.dn_attachment_path
	,tc.cust_name
	FROM tbl_cn_credit_note_master tcm
	LEFT OUTER JOIN tbl_customer tc ON tcm.cust_code = tc.cust_code
	WHERE tcm.cn_status > 0 AND tcm.cn_status <= 9 $condition ORDER BY tcm.season,tcm.cn_no";
	
	$rsd = odbc_exec ( $conn_db, $SQL );
	
	while ( odbc_fetch_row ( $rsd ) ) {
		$new_row = '';
		$cn_no = odbc_result ( $rsd, "cn_no" );
		$season = odbc_result ( $rsd, "season" );
		$cn_type = odbc_result ( $rsd, "cn_type" );
		$dn_ref_no = odbc_result ( $rsd, "dn_ref_no" );
		$total_discount = odbc_result ( $rsd, "total_discount" );
		$cn_status = odbc_result ( $rsd, "cn_status" );
		$Status = odbc_result ( $rsd, "Status" );
		$dn_attachment = odbc_result ( $rsd, "dn_attachment" );
		$dn_attachment_path = odbc_result ( $rsd, "dn_attachment_path" );
		$cust_name = odbc_result ( $rsd, "cust_name" );
		$CHANGE = 'X';
		
		$new_row .= '<tr id="' . $trid . '"><td><input type="hidden" class="cn_no" name="cn_no[]" value="' . $cn_no . '"/><input type="hidden" class="season" name="season[]" value="' . $season . '"/>' . $season . '-'. $cn_no . '</td>';
		$new_row .= '<td><input type="hidden" name="cn_type[]" value="' . $dn_ref_no . '"/>' . $dn_ref_no . '</td>';
		$new_row .= '<td><input type="hidden" name="cn_type[]" value="' . $cn_type . '"/>' . $cn_type . '</td>';
		$new_row .= '<td>' . $cust_name . '</td>';
		$new_row .= '<td><input type="hidden" name="total_discount[]" value="' . $total_discount . '"/>' . round ( $total_discount, 2 ) . '</td>';
		$new_row .= '<td><input type="hidden" name="Status[]" value="' . $Status . '"/>' . $Status . '</td>';
		$new_row .= '<td><a class="cn_details" id="' . $cn_no . '" href="?token=' . md5 ( "list_for_release" ) . '&sl=' . $cn_no . '"> ' . (in_array($cn_status,array(1,4)) ? "<i class='fa fa-external-link-square fa-2x'></i>" : "") . '</a></td>';
		$new_row .= '<td><a href="?token=' . md5 ( $cn_type . "_edit" ) . '&sl=' . $cn_no . '"> ' . (in_array($cn_status,array(1,4)) ? "<i class='fa fa-pencil-square-o fa-2x'></i>" : "") . '</a></td>';
		$new_row .= '<td><a class="cn_details" target="__blank" id="' . $cn_no . '" href="?token=' . md5 ( "cn_print" ) . '&sl=' . $cn_no . '&cn_type=' . md5 ( $cn_type ) . '"> ' . (in_array($cn_status,array(3,5,6)) ? "<i class='fa fa-print fa-2x'></i>" : "") . '</a></td>';
		$new_row .= '<td><a class="cn_adjust_details " id="' . $cn_no . '" href="?token=' . md5 ( "cn_adjust_commercial_complete" ) . '&sl=' . $cn_no . '"><input type="hidden" name="cn_type" id="cn_type_' . $cn_no . '"  value="' . $cn_type . '">' . (in_array($cn_status,array(1,2,3,4,5,6,7))  ? "<i class='fa fa-eye fa-2x'></i>" : "") . '</a></td>';
		$new_row .= '<td><a class="cn_details" target="__blank" id="' . $cn_no . '" href="' .$dn_attachment_path. '"> ' . (in_array($cn_status,array(1,2,3,4,5,6)) ? "<i class='fa fa-download fa-2x'></i>" : "") . '</a></td>';
		if ($user_type == "admin"){
			$new_row .= '<td><a class="cn_details_del" id="' . $cn_no . '" href="#"><input type="hidden" id="cn_no_sl_' . $cn_no . '" value="' . $cn_status . '"/>' . (in_array($cn_status,array(1,3,4,5,6,9)) ? "<i class='fa fa-trash-o fa-2x'></i>" : "") . '</a></td>';
		} else {
			$new_row .= '<td><a class="cn_details_del" id="' . $cn_no . '" href="#"><input type="hidden" id="cn_no_sl_' . $cn_no . '" value="' . $cn_status . '"/>' . (in_array($cn_status,array(2,4)) ? "<i class='fa fa-trash-o fa-2x'></i>" : "") . '</a></td>';
		}
		
		
		$new_row .= '</tr>';

		echo $new_row;
	}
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
	</div>
</form>


<script type="text/javascript">
	
	$(function() {
				
		$("#cn_list_for_release").dataTable();

		$(".cn_adjust_details").on("click", function(e) {
		    //var link = $(this).val();
		    var link = document.getElementsByClassName("cn_adjust_details")[0];
			
			//alert (link);
			
		    e.preventDefault();
		    var sl=$(this).attr("id");
		    var cn_type=$("#cn_type_"+sl).val();
		    $.ajax({
		    	url:"credit_note_adjust_details.php",
		    	type:"GET",
		    	data:{sl:sl, cn_type:cn_type},
		    	success:function(result){

		    		$("<div>"+result+"</div>").dialog({
				    	title:"Credit Note Details",
				    	height:"auto",
				    	width:"100%",
				        buttons: {
		            "Complete": function() {


		            	$(" <div class='alert alert-warning'>Do you want to change status Complete for this credit note?</div> ").dialog({
		            		position: ['center',20],
                            title: "Confirmation",
		            		buttons:{
		            			"Ok": function(){
									//alert (link);

		                			window.location = link;
		            			},
		            			"Cancel": function(){
		            				 $(this).dialog("close");
		            			}
		            		}
		            	})

		            },
		            "Cancel": function() {
		                $(this).dialog("close");
		            }
		        }
		    });

		    	}
		    })


		});

		$(document).ready(function(){
			$(".cn_details_del").click(function(){
				var cn_no = $(this).attr("id");
				var cn_stage=$("#cn_no_sl_"+cn_no).val();
				$.ajax({
					url: "methods/func_credit_note_search_action.php",
					data: {token: "credit_note_delete",cn_no:cn_no,cn_stage:cn_stage},
					/* beforeSend: function () {
						$("#my-box").html("");
						$("#my-box").html("<i class='fa fa-spinner fa-spin'></i>  Loading");
					}, */
					success: function (data) {
						var whichtr = $("#"+cn_no).closest("tr");
						whichtr.remove();   
					}
					
				})
			})
		})

	});
</script>
<?php
}
?>

<?php
function search_credit_note_report() {
	//mojjammal
	include ('../admin/connection.php');
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	?>
	<form method="POST" action="index.php" id="search_credit_note_report_form"  enctype="multipart/form-data" class="form-horizontal" role="form">
		<input type="hidden" name="sql" value="search_credit_note_report_form_submit">
		<input type="hidden" name="user_from_id" value="<?php echo uniqid($user_id . '_') ?>">
		<div class="row">
			<div class="col-md-6">
			<div class="input-group" id="search" style="border: 1px solid #d2d2d2;">
			<div class="input-group-btn">
                    <div class="btn-group" role="group">
				<div class="form-group">
					<label class="label"><h2 style="color: black; font-weight: bold; font-size: 16px;"><i class="fa fa-search"></i> &nbsp;&nbsp;&nbsp; NEGATIVE CHARGES REPORT SEARCH</h2></label>
				</div>
				<div class="form-group">
					<div class="col-md-3">
						<span class="label label-success">SEASON</span>
					</div>
					<div class="col-md-8">
						<select
						class="form-control" id="season" name="season">
						<?php
						$SQL = "select ord_season,ord_season_year from tbl_released_order_om group by ord_season,ord_season_year order by ord_season_year, ord_season";
						$rs = odbc_exec ( $conn_db, $SQL );
						while ( odbc_fetch_row ( $rs ) ) {
						$ord_season = odbc_result ( $rs, "ord_season" ) . odbc_result ( $rs, "ord_season_year" );
						echo '<option value="' . $ord_season . '">' . $ord_season . '</option>';
						}
						?>
						</select>
					</div>
				</div>
				<div class="form-group">
					<div class="col-md-3">
						<span class="label label-success">CUSTOMER</span>
					</div>
					<div class="col-md-8">
						<SELECT
						name="cust_code" id="cust_code" CLASS="form-control">
						<option value="">ALL CUSTOMER</option>
						<?php
						$SQL = "select * from tbl_cn_ncd_commission ORDER BY cust_name";
						$rs = odbc_exec ( $conn_db, $SQL );
						while ( odbc_fetch_row ( $rs ) ) {
						$cust_code = odbc_result ( $rs, "cust_code" );
						$cust_name = odbc_result ( $rs, "cust_name" );
						echo '<option value="' . $cust_code . '">' . $cust_name . '</option>';
						}
						?>
						</SELECT>
					</div>
				</div>
				<div class="form-group">
					<div class="col-md-3">
						<span class="label label-success">DEBIT NOTE</span>
					</div>
					<div class="col-md-8">
						<input type="text" name="debit_note" class="form-control">
					</div>
				</div>
				<div class="form-group">
					<div class="col-md-3">
						<span class="label label-success">CREDIT NOTE</span>
					</div>
					<div class="col-md-8">
						<input type="text"	name="credit_note" class="form-control">
					</div>
				</div>
				<div class="form-group">
					<div class="col-md-3">
						<label for="contain" class="label label-success">STAGES</label>
					</div>
					<div class="col-md-8">
						<select name="reason_stages" id="reason_stages" class="form-control">
							<option value="">ALL STAGES</option>
							<option value="1">NOT RELEASED</option>
							<?php
							$SQL = "SELECT cn_status, 'Status' = 
							CASE when cn_status=2 then 'RELEASED'
								when cn_status=3 then 'APPROVED'
								when cn_status=4 then 'SENT FOR REVIEW'
								when cn_status=5 then 'PARTIALLY ADJUSTED'
								when cn_status=6 then 'ADJUSTED'
								when cn_status=7 then 'RELEASED BY IB AFTER REVIEW'
								else '' end
							FROM tbl_cn_credit_note_master
							WHERE cn_status > 1
							GROUP BY cn_status
							ORDER BY cn_status";
							$rs = odbc_exec ( $conn_db, $SQL );
							while ( odbc_fetch_row ( $rs ) ) {
							$cn_status = odbc_result ( $rs, "cn_status" );
							$Status = odbc_result ( $rs, "Status" );
							echo '<option value="' . $cn_status . '">' . $Status . '</option>';
							}
							?>
						</select>
					</div>
				</div>
				<div class="form-group">
					<div class="col-md-3 col-md-offset-8">
						<button type="submit" name="send" value="send" class="btn btn-info btn-mini " id="send">
						<i class="fa fa-search"></i> SEARCH </button>
					</div>
				</div>
			</div>
			</div>
			</div>
			</div>
			<div class="col-md-6">
			</div>
		</div>
	</form>


                <?php
            }

 function get_qc_defect_group_desc($qc_req_code,$shop_order_no){
            	include ('../admin/connection.php');

				$sql="SELECT distinct defect_group FROM [view_qc_request_details]
						where [qc_req_code]='$qc_req_code' AND [shop_order_no]='$shop_order_no';";
				$r=odbc_exec($conn_db, $sql);
				$group_desc="";
				if(odbc_num_rows($r)>0){
					while (odbc_fetch_row($r)) {
						$group_desc.="/ ".odbc_result($r, 1);
					}

					$group_desc= ltrim($group_desc,"/");
				}

				return $group_desc;

            }

            function get_qc_defect($qc_req_code,$shop_order_no){
            	include ('../admin/connection.php');

				$sql="SELECT distinct defect FROM [view_qc_request_details]
						where [qc_req_code]='$qc_req_code' AND [shop_order_no]='$shop_order_no';";
				$r=odbc_exec($conn_db, $sql);
				$defect="";
				if(odbc_num_rows($r)>0){
					while (odbc_fetch_row($r)) {
						$defect.="/ ".odbc_result($r, 1);
					}

					$defect= ltrim($defect,"/");
				}

				return $defect;

            }



            function get_qc_explanation($qc_req_code,$shop_order_no){
            	include ('../admin/connection.php');

				$sql="SELECT explanation FROM [view_qc_request_details]
				where [qc_req_code]='$qc_req_code' AND [shop_order_no]='$shop_order_no';";

				$r=odbc_exec($conn_db, $sql);
				$explanation="";
				if(odbc_num_rows($r)>0){
					while (odbc_fetch_row($r)) {
						$explanation.="/ ".odbc_result($r, 1);
					}
					$explanation= ltrim($explanation,"/");
				}

				return $explanation;

				

            }
			
			function search_credit_note_report_form_submit(){
					//mojjammal
	include ('../admin/connection.php');
	$user_id = $_SESSION ['SESS_MEMBER_ID'];

                $condition = '';
                if (!empty($_POST['season'])) {
                    $season = $_POST['season'];
                    $condition.=" AND cnm.season = '".$season."'";
                }
                if (!empty($_POST['cust_code'])) {
                    $cust_code = $_POST['cust_code'];
                    $condition.=" AND cnm.cust_code = '".$cust_code."'";
                }
                if (!empty($_POST['debit_note'])) {
                    $debit_note = $_POST['debit_note'];
                    $condition.=" AND cnm.dn_ref_no = '".$debit_note."'";
                }
                if (!empty($_POST['credit_note'])) {
                    $credit_note = $_POST['credit_note'];
                    //$condition.=" AND cn_no = '".$credit_note."'";
                    $condition.=" AND cnm.cn_no  LIKE ('%' + LTRIM(RTRIM('".$credit_note."')) + '%')";
                }
                if (!empty($_POST['reason_stages'])) {
                    $reason_stages = $_POST['reason_stages'];
                    $condition.=" AND cnm.cn_status = '".$reason_stages."'";
                }
				
                ?>



<form method="POST" action="index.php" id="cn_qc_ncd_discount_update_form" enctype="multipart/form-data">
	<input type="hidden" name="sql" value="cn_qc_ncd_discount_update_form_submit">
	<input type="hidden" name="user_from_id" value="<?php echo uniqid($user_id.'_') ?>">
	<input type="hidden" name="cn_no" value="<?php echo $cn_no; ?>">
	<div class="box">
		<div class="box-header">
			<h2>NEGATIVE CHARGES REPORT SEARCH RESULT</h2>
			<div class="box-icon"><a href="../write_excel.php" target="__blank"><i class="fa fa-file-excel-o fa-lg"></i></a>
			</div>
		</div>
<div class="box-content">
<div class="row">
<div class="row-fluid">
<div class="col-md-12">
<div class="box-inner">
<div class="form-group">
<div class="hide alert badge-red " role="alert" id="warning"
style="color: #FFFFFF;"></div>
<div class="my-box " id="my-box" style="max-height: 400px !important;">
<div class="table-responsive">


<table class="table table-condensed table-bordered table-datatable" id="datatable_3">
	<thead>
		<tr>
			<th>Season</th>
			<th>Credit Note</th>
			<th>Debit Note</th>
			<th>Debit Note Date</th>
			<th>Registered Claim</th>
			<th>Claim Type</th>
			<th>Shop Order No.</th>
			<th>Customer Name</th>
			<th>Customer Item</th>
			<th>Cust PO No</th>
			<th>Article</th>
			<th>Last</th>
			<th>Unit Price</th>
			<th>Currency</th>
			<th>Total Quantity</th>
			<th>Shop Order Quty</th>
			<th>Gross Sales Value</th>
			<th>Commission Discount</th>
			<th>Net Sales Value</th>
			<th>Defect Quantity</th>
			<th>Claim%</th>
			<th>Per Unit Claim</th>
			<th>Defect Value</th>
			<th>Freight Cost</th>
			<th>Miscellaneous</th>
			<th>Total Claim Value</th>
			<th>Reason</th>
			<!--<th>Credit Note Deduction Invoice</th>
			<th>Deducted Amount</th>-->
			<th>Stage</th>
			<th>User Name </th>
			<th>Entry Date </th>
			<th>Remarks</th>
			<th>Defect Group</th>
			<th>Defect</th>
			<th>Explanation</th>
		</tr>
	</thead>
	<tbody>
	<?php
	$trid = 1;
	$chk_cn_adjust_inv = 0;
	$chk_shop_order_no = 0;
	$chk_creit_note = 0;
	/* 
	$SQL = "SELECT distinct(cnm.[cn_no]) [creit_note]
      ,cnm.[season]
      ,cnm.[dn_ref_no] [debit_note]
      ,cnm.[dn_date]
      ,cnd.[qc_req_code] [registered_claim]
      ,cnm.[cn_type] [claim_type]
      ,cnd.[shop_order_no]
      ,tc.[cust_name] [customer_name]
      ,cnd.[cust_item_no] [customer_item]
      ,ordm.[cust_po_no]
      ,cnd.[apex_sales_part] [article]
      ,cnd.[last]
      ,ord.[price] [unit_price]
      ,tc.[currency]
      ,ord.[totalqty] [total_quantity]
      ,ord.[totalqty] [shop_order_quantity]
      ,(ord.[totalqty]*ord.[price]) [gross_sales_value]
      ,cnd.[c_discount] [commission_discount]
      ,((ord.[totalqty]*ord.[price])-cnd.[c_discount]) [net_sales_value]
      ,cnd.[quantity] [defect_quantity]
      ,cnd.[discount_p] [claim_per]
      ,cnd.[unit_cost] [per_unit_claim]
      ,cnd.[discount_val] [defect_value]
      ,cnd.[quantity]*fre_pp [freight_cost]
      ,cnm.[freight_cost] [total_freight_cost]
      ,cnd.[quantity]* mpp [miscellaneous]
      ,cnm.[miscellaneous] [total_miscellaneous]
      ,((cnd.[discount_val])+(cnd.[quantity]*fre_pp)+(cnd.[quantity]* mpp)) [total_claim_value]
      ,cnm.[reason]
      ,cnad.[cn_adjust_inv] [credit_deduction_invoice]
	  ,(SELECT sum([cn_adjust_amt]) FROM [tbl_cn_credit_note_adjustment_details] where cn_no = cnm.cn_no and cnad.cn_no =cn_no) [deducted_amount]
	  ,'Stage' = 
	CASE when cnm.cn_status=1 then 'NOT RELEASED'
	when cnm.cn_status=2 then 'RELEASED'
	when cnm.cn_status=3 then 'APPROVED'
	when cnm.cn_status=4 then 'SENT FOR REVIEW'
	when cnm.cn_status=5 then 'PARTIALLY ADJUSTED'
	when cnm.cn_status=6 then 'ADJUSTED'
	when cnm.cn_status=7 then 'RELEASED BY IB AFTER REVIEW'
	when cnm.cn_status=9 then 'HOLD BY EXPORT'
	else '' end
	,cnm.[total_discount]
	FROM tbl_cn_credit_note_master cnm
	LEFT OUTER JOIN [tbl_cn_credit_note_details] cnd ON cnm.cn_no = cnd.cn_no
	LEFT OUTER JOIN [tbl_released_order_om] ordm ON ordm.shop_order_no = cnd.shop_order_no
	LEFT OUTER JOIN [tbl_order] ord ON cnm.cust_code = ord.cust_code AND  ordm.shop_order_no = ord.shop_order_no AND ord.order_status = 1
	LEFT OUTER JOIN [tbl_cn_credit_note_adjustment_details] cnad ON cnad.cn_no = cnd.cn_no AND cnm.cn_no = cnad.cn_no
	LEFT OUTER JOIN [tbl_customer] tc on tc.[cust_code] = cnm.[cust_code]
	LEFT OUTER JOIN 
	(select cn_no, case when qty=0 then 0 else  (miscellaneous/qty)  end mpp 
	from (
	select m.cn_no, m.miscellaneous, SUM(d.quantity) qty  from tbl_cn_credit_note_master m
	, tbl_cn_credit_note_details d
	where m.cn_no=d.cn_no
	group by m.cn_no, m.miscellaneous
	) x
	) misc_per_pair on misc_per_pair.cn_no = cnm.cn_no
	LEFT OUTER JOIN 
	(select cn_no, case when d_qty = 0 then 0 else  freight_cost/d_qty end fre_pp
	from (
	select cm.cn_no, cm.freight_cost, SUM(cd.quantity) d_qty  from tbl_cn_credit_note_master cm
	, tbl_cn_credit_note_details cd
	where cm.cn_no=cd.cn_no
	group by cm.cn_no, cm.freight_cost
	) y
	) freight_per_pair on freight_per_pair.cn_no = cnm.cn_no
	WHERE cnm.cn_status > 0 $condition ORDER BY cnd.shop_order_no,cnad.cn_adjust_inv,cnm.season,cnm.cn_no";
 */

 	$SQL = "SELECT distinct(cnm.[cn_no]) [creit_note]
      ,cnm.[season]
      ,cnm.[dn_ref_no] [debit_note]
      ,cnm.[dn_date]
      ,cnd.[qc_req_code] [registered_claim]
      ,cnm.[cn_type] [claim_type]
      ,cnd.[shop_order_no]
      ,tc.[cust_name] [customer_name]
      ,cnd.[cust_item_no] [customer_item]
      ,ordm.[cust_po_no]
      ,cnd.[apex_sales_part] [article]
      ,cnd.[last]
      ,ord.[price] [unit_price]
      ,tc.[currency]
      ,ord.[totalqty] [total_quantity]
      ,ord.[totalqty] [shop_order_quantity]
      ,(ord.[totalqty]*ord.[price]) [gross_sales_value]
      ,cnd.[c_discount] [commission_discount]
      ,((ord.[totalqty]*ord.[price])-cnd.[c_discount]) [net_sales_value]
      ,cnd.[quantity] [defect_quantity]
      ,cnd.[discount_p] [claim_per]
      ,cnd.[unit_cost] [per_unit_claim]
      ,cnd.[discount_val] [defect_value]
      ,cnd.[quantity]*fre_pp [freight_cost]
      ,cnm.[freight_cost] [total_freight_cost]
      ,cnd.[quantity]* mpp [miscellaneous]
      ,cnm.[miscellaneous] [total_miscellaneous]
      ,cnm.[remarks] [remarks]
      ,((cnd.[discount_val])+(cnd.[quantity]*fre_pp)+(cnd.[quantity]* mpp)) [total_claim_value]
      ,cnm.[reason]
	  ,'Stage' = 
		CASE when cnm.cn_status=1 then 'NOT RELEASED'
		when cnm.cn_status=2 then 'RELEASED'
		when cnm.cn_status=3 then 'APPROVED'
		when cnm.cn_status=4 then 'SENT FOR REVIEW'
		when cnm.cn_status=5 then 'PARTIALLY ADJUSTED'
		when cnm.cn_status=6 then 'ADJUSTED'
		when cnm.cn_status=7 then 'RELEASED BY IB AFTER REVIEW'
		when cnm.cn_status=9 then 'HOLD BY EXPORT'
		else '' end
		,cnm.[total_discount]
		,cnm.[user_id] 
		,cnm.[entry_date] 
		FROM tbl_cn_credit_note_master cnm
		LEFT OUTER JOIN [tbl_cn_credit_note_details] cnd ON cnm.cn_no = cnd.cn_no
		LEFT OUTER JOIN [tbl_released_order_om] ordm ON ordm.shop_order_no = cnd.shop_order_no
		LEFT OUTER JOIN [tbl_order] ord ON cnm.cust_code = ord.cust_code AND  ordm.shop_order_no = ord.shop_order_no AND ord.order_status = 1
		LEFT OUTER JOIN [tbl_customer] tc on tc.[cust_code] = cnm.[cust_code]
		LEFT OUTER JOIN 
		(select cn_no, case when qty=0 then 0 else  (miscellaneous/qty)  end mpp 
		from (
		select m.cn_no, m.miscellaneous, SUM(d.quantity) qty  from tbl_cn_credit_note_master m
		, tbl_cn_credit_note_details d
		where m.cn_no=d.cn_no
		group by m.cn_no, m.miscellaneous
		) x
		) misc_per_pair on misc_per_pair.cn_no = cnm.cn_no
		LEFT OUTER JOIN 
		(select cn_no, case when d_qty = 0 then 0 else  freight_cost/d_qty end fre_pp
		from (
		select cm.cn_no, cm.freight_cost, SUM(cd.quantity) d_qty  from tbl_cn_credit_note_master cm
		, tbl_cn_credit_note_details cd
		where cm.cn_no=cd.cn_no
		group by cm.cn_no, cm.freight_cost
		) y
		) freight_per_pair on freight_per_pair.cn_no = cnm.cn_no
		WHERE cnm.cn_status > 0 $condition ORDER BY cnd.shop_order_no,cnm.season,cnm.cn_no";

	$rsd = odbc_exec ( $conn_db, $SQL );

		$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']="CN Details";
		$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$SQL;
	
	while ( odbc_fetch_row ( $rsd ) ) {
		$new_row = '';
		$season = odbc_result ( $rsd, "season" );
		$cn_no = odbc_result ( $rsd, "creit_note" );
		$dn_ref_no = odbc_result ( $rsd, "debit_note" );
		if (odbc_result ( $rsd, "dn_date" ) == ""){
			$dn_date = "";
		}else{
			$dn_date = DATE ( "Y-m-d", strtotime ( odbc_result ( $rsd, "dn_date" )));
		}
		$registered_claim = odbc_result ( $rsd, "registered_claim" );
		$claim_type = odbc_result ( $rsd, "claim_type" );
		$shop_order_no = odbc_result ( $rsd, "shop_order_no" );
		$customer_name = odbc_result ( $rsd, "customer_name" );
		$customer_item = odbc_result ( $rsd, "customer_item" );
		$cust_po_no = odbc_result ( $rsd, "cust_po_no" );
		$article = odbc_result ( $rsd, "article" );
		$remarks = trim(odbc_result ( $rsd, "remarks" ));
		$last = odbc_result ( $rsd, "last" );
		$unit_price = odbc_result ( $rsd, "unit_price" );
		$currency = odbc_result ( $rsd, "currency" );
		$total_quantity = odbc_result ( $rsd, "total_quantity" );
		$shop_order_quantity = odbc_result ( $rsd, "shop_order_quantity" );
		$defect_qty = odbc_result ( $rsd, "defect_quantity" );
		$gross = $unit_price*$shop_order_quantity;
		$c_discount = odbc_result ( $rsd, "commission_discount" );
		$net_amount = $gross - $c_discount;
		$claim_per = odbc_result ( $rsd, "claim_per" );
		$defect_value = odbc_result ( $rsd, "defect_value" );
		$per_unit_claim = odbc_result ( $rsd, "per_unit_claim" );
		$freight_cost = round ( odbc_result ( $rsd, "freight_cost" ), 2 );
		$miscellaneous = round ( odbc_result ( $rsd, "miscellaneous" ), 2 );
		$total_claim_value = round ( odbc_result ( $rsd, "total_claim_value" ), 2 );
		$reason = odbc_result ( $rsd, "reason" );
		//$cn_adjust_inv = odbc_result ( $rsd, "credit_deduction_invoice" );
		//$deducted_amount = odbc_result ( $rsd, "deducted_amount" );
		$Stage = odbc_result ( $rsd, "Stage" );
		
		//sKB 23102022
		$user_id = odbc_result ( $rsd, "user_id" );
		$entry_date = odbc_result ( $rsd, "entry_date" );

		//$defect = odbc_result ( $rsd, "defect" );
		//$explanation = odbc_result ( $rsd, "explanation" );
		
		//$def_value_per = (($defect_qty * (round ( $unit_price, 2 )) * (round ( $claim_per, 2 )))/100)-$c_discount;
		$def_value_per = round ( $defect_value, 2 );
		//$def_value_pair = $defect_qty * (round ( $per_unit_claim, 2 ));
		$def_value_pair = round ( $defect_value, 2 );
		$total_discount = round ( odbc_result ( $rsd, "total_discount" ), 2 );
		//$tot_claim_val = $def_value_per + $def_value_pair + $freight_cost + $miscellaneous;
		$tot_claim_val = $defect_value + $freight_cost + $miscellaneous;
		
		$CHANGE = 'X';
		
		$new_row .= '<tr id="' . $trid . '">';
		$new_row .= '<td>' . $season . '</td>';
		$new_row .= '<td>' . $season. '-' .$cn_no . '</td>';
		$new_row .= '<td>' . $dn_ref_no . '</td>';
		$new_row .= '<td>' . $dn_date . '</td>';
		$new_row .= '<td>' . $registered_claim . '</td>';
		$new_row .= '<td>' . $claim_type . '</td>';
		$new_row .= '<td>' . $shop_order_no . '</td>';
		$new_row .= '<td>' . $customer_name . '</td>';
		$new_row .= '<td>' . $customer_item . '</td>';
		$new_row .= '<td>' . (string)$cust_po_no . '</td>';
		$new_row .= '<td>' . $article . '</td>';
		$new_row .= '<td>' . $last . '</td>';
		$new_row .= '<td>' . round ( $unit_price, 2 ) . '</td>';
		$new_row .= '<td>' . $currency . '</td>';
		if ($shop_order_no != $chk_shop_order_no ) {
			$new_row .= '<td>' . $total_quantity . '</td>';
		} else {
			$new_row .= '<td>0</td>';
		}
		
		$new_row .= '<td>' . $shop_order_quantity . '</td>';
		//if ($shop_order_no != $chk_shop_order_no ) {
		$new_row .= '<td>' . round ( $gross, 2 ) . '</td>';
		//} else {
			//$new_row .= '<td>0</td>';
		//}
		$new_row .= '<td>' . round ( $c_discount, 2 ) . '</td>';
		if ($shop_order_no != $chk_shop_order_no ) {
		$new_row .= '<td>' . round ( $net_amount, 2 ) . '</td>';
		} else {
			$new_row .= '<td>0</td>';
		}
		//if ($shop_order_no != $chk_shop_order_no ) {
			$new_row .= '<td>' . $defect_qty . '</td>';
		//} else {
			//$new_row .= '<td>0</td>';
		//}
		if (($claim_type == "DELAY DISCOUNT") || ($claim_type == "QUALITY NCD DISCOUNT")) {
			$new_row .= '<td>' . round ( $claim_per, 2 ) . '</td>';
		} else {
			$new_row .= '<td></td>';
		}
		if ($claim_type == "QUALITY DISCOUNT") {
			$new_row .= '<td>' . round ( $per_unit_claim, 2 ) . '</td>';
		} else {
			$new_row .= '<td></td>';
		}
		//if ($shop_order_no != $chk_shop_order_no ) {
		if (($claim_type == "DELAY DISCOUNT") || ($claim_type == "QUALITY NCD DISCOUNT")) {	
			//$new_row .= '<td>' . round ( $defect_value, 2 ) . '</td>';
			$new_row .= '<td>' . round ( $defect_value, 2 ) . '</td>';
		} else if ($claim_type == "QUALITY DISCOUNT") {
			//$new_row .= '<td>0</td>';
			$new_row .= '<td>' . round ( $defect_value, 2 ) . '</td>';
		} else if ($claim_type == "CHARGE") {
			$new_row .= '<td>'. round ( $defect_value, 2 ) .'</td>';
		}
		
		$new_row .= '<td>' . $freight_cost . '</td>';
		$new_row .= '<td>' . $miscellaneous . '</td>';
		//if ($shop_order_no != $chk_shop_order_no ) {
		if ($claim_type == "CHARGE") {
			$new_row .= '<td>'. round (($defect_value + $freight_cost + $miscellaneous), 2 ) .'</td>';
		} else {
			$new_row .= '<td>' . round ($tot_claim_val, 2 ) . '</td>';
		}
			
		//} else {
			//$new_row .= '<td>0</td>';
		//}
		
		$new_row .= '<td>' . $reason . '</td>';
		/* $new_row .= '<td>' . $cn_adjust_inv . '</td>';
		if ($cn_no != $chk_creit_note ) {
			if ($claim_type == "CHARGE"){
				$new_row .= '<td>' . $total_discount . '</td>';
			} else {
				$new_row .= '<td>' . round ( $deducted_amount, 2 ) . '</td>';
			}
			
		} else {
			$new_row .= '<td>0</td>';
		}
		 */
		$new_row .= '<td>' . $Stage . '</td>';
		$new_row .= '<td>' . $user_id . '</td>';
		$new_row .= '<td>' . $entry_date . '</td>';
		$new_row .= '<td>' . $remarks . '</td>';
		$new_row .= '<td>' . get_qc_defect_group_desc($registered_claim, $shop_order_no) . '</td>';
		$new_row .= '<td>' . get_qc_defect($registered_claim, $shop_order_no) . '</td>';
		$new_row .= '<td>' . get_qc_explanation($registered_claim, $shop_order_no) . '</td>';
		$chk_creit_note = $cn_no;
		$chk_shop_order_no = $shop_order_no;
		//$chk_cn_adjust_inv = $cn_adjust_inv;
		$new_row .= '</tr>';
		echo $new_row;
	}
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
</div>
</form>
<script type="text/javascript" src="../js/FileSaver.js"></script>
<script type="text/javascript">
$("document").ready(function(){
/**
$("#datatable-3").DataTable({
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ]
    } );
**/

})


function fnExcelReport(table_id){
	var data=new Blob([document.getElementById(table_id).innerHTML],{
		type: "application/vnd.openxmlformates-officedocument.spreadsheetml.sheet;charset=utf-8"
	})
}

function ExportToExcel_new(tableid) {
	alert(tableid);

        var tab_text = "<table border='2px'><tr bgcolor='#87AFC6'>";
        var textRange; var j = 0;
        tab = document.getElementById(tableid);//.getElementsByTagName('table'); // id of table
        if (tab==null) {
            return false;
        }
        if (tab.rows.length == 0) {
            return false;
        }

        for (j = 0 ; j < tab.rows.length ; j++) {
            tab_text = tab_text + tab.rows[j].innerHTML + "</tr>";
            //tab_text=tab_text+"</tr>";
        }

        tab_text = tab_text + "</table>";
        tab_text = tab_text.replace(/<A[^>]*>|<\/A>/g, "");//remove if u want links in your table
        tab_text = tab_text.replace(/<img[^>]*>/gi, ""); // remove if u want images in your table
        tab_text = tab_text.replace(/<input[^>]*>|<\/input>/gi, ""); // reomves input params

        var ua = window.navigator.userAgent;
        var msie = ua.indexOf("MSIE ");

        if (msie > 0 || !!navigator.userAgent.match(/Trident.*rv\:11\./))      // If Internet Explorer
        {
            txtArea1.document.open("txt/html", "replace");
            txtArea1.document.write(tab_text);
            txtArea1.document.close();
            txtArea1.focus();
            sa = txtArea1.document.execCommand("SaveAs", true, "download.xls");
        }
        else                 //other browser not tested on IE 11
            //sa = window.open('data:application/vnd.ms-excel,' + encodeURIComponent(tab_text));
            try {
                var blob = new Blob([tab_text], { type: "application/vnd.ms-excel" });
                window.URL = window.URL || window.webkitURL;
                link = window.URL.createObjectURL(blob);
                a = document.createElement("a");
                if (document.getElementById("caption")!=null) {
                    a.download=document.getElementById("caption").innerText;
                }
                else
                {
                    a.download = 'download';
                }

                a.href = link;

                document.body.appendChild(a);

                a.click();

                document.body.removeChild(a);
            } catch (e) {
            }


        return false;
        //return (sa);
    }


var tableToExcel2 = (function() {
  var uri = 'data:application/vnd.ms-excel;base64,'
    , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>'
    , base64 = function(s) { return window.btoa(unescape(encodeURIComponent(s))) }
    , format = function(s, c) { return s.replace(/{(\w+)}/g, function(m, p) { return c[p]; }) }
  return function(table, name) {
    if (!table.nodeType) table = document.getElementById(table)
    var ctx = {worksheet: name || 'Worksheet', table: table.innerHTML}
    window.location.href = uri + base64(format(template, ctx))
  }
})()
</script>
<?php
}









function all_delete_credit_note_list() {
	//mojjammal
	include ('../admin/connection.php');
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
?>
<form method="POST" action="index.php" enctype="multipart/form-data">
	<input type="hidden" name="user_from_id" value="<?php echo uniqid($user_id.'_') ?>">
	<div class="box">
		<div class="box-header">
			<h2>REMOVED CREDIT NOTE LIST</h2>
			<div class="box-icon">
				<a class="btn-max"></a> <a class="btn-close"><i class="fa fa-times"></i></a>
			</div>
		</div>
<div class="box-content">
			<div class="row">
				<div class="row-fluid">
					<div class="col-md-12">
						<div class="box-inner">
							<div class="form-group">
								<div class="hide alert badge-red " role="alert" id="warning"
									style="color: #FFFFFF;"></div>
								<div class="my-box " id="my-box" style="max-height: 400px !important;">
									<div class="table-responsive">
										<table id="table_dynamic" class="table table-fixed table-condensed table-bordered table-hover">
											<thead>
												<tr>
													<th>CN#</th>
													<th>DN#</th>
													<th>TYPE</th>
													<th>CUSTOMER</th>
													<th>AMOUNT</th>
													<th>LAST STAGE</th>
												</tr>
											</thead>
											<tbody>
											<?php
											$trid = 1;
											$SQL = "SELECT cm.*, cm.last_stage, 'Status' = 
											CASE when cm.last_stage=1 then 'NOT RELEASED'
											when cm.last_stage=2 then 'RELEASED'
											when cm.last_stage=3 then 'APPROVED'
											when cm.last_stage=4 then 'SENT FOR REVIEW'
											when cm.last_stage=5 then 'PARTIALLY ADJUSTED'
											when cm.last_stage=6 then 'ADJUSTED'
											when cm.last_stage=7 then 'RELEASED BY IB AFTER REVIEW'
											when cm.last_stage=0 then 'REMOVED'
											else '' end
											,tc.cust_name
											FROM tbl_cn_credit_note_master cm
											left outer join tbl_customer tc ON tc.cust_code = cm.cust_code
											WHERE cm.cn_status = 0 ORDER BY cm.season,cm.cn_no";
											
											$rsd = odbc_exec ( $conn_db, $SQL );
											
											while ( odbc_fetch_row ( $rsd ) ) {
												$new_row = '';
												$cn_no = odbc_result ( $rsd, "cn_no" );
												$season = odbc_result ( $rsd, "season" );
												$cn_type = odbc_result ( $rsd, "cn_type" );
												$cust_code = odbc_result ( $rsd, "cust_name" );
												$dn_ref_no = odbc_result ( $rsd, "dn_ref_no" );
												$total_discount = odbc_result ( $rsd, "total_discount" );
												$cn_status = odbc_result ( $rsd, "cn_status" );
												$Status = odbc_result ( $rsd, "Status" );
												$CHANGE = 'X';
												$new_row .= '<tr id="' . $trid . '">';
												$new_row .= '<td>' . $season . '-'. $cn_no . '</td>';
												$new_row .= '<td>' . $dn_ref_no . '</td>';
												$new_row .= '<td>' . $cn_type . '</td>';
												$new_row .= '<td>'.$cust_code.'</td>';
												$new_row .= '<td>' . round ( $total_discount, 2 ) . '</td>';
												$new_row .= '<td>' . $Status . '</td>';
												$new_row .= '</tr>';
												echo $new_row;
											}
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
	</div>
</form>
<?php
}
?>





<?php
function search_credit_note_export() {
	//mojjammal
	include ('../admin/connection.php');
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	?>
	<form method="POST" action="index.php" id="credit_note_export_search_form"  enctype="multipart/form-data" class="form-horizontal" role="form">
		<input type="hidden" name="sql" value="search_credit_note_export_submit">
		<input type="hidden" name="user_from_id" value="<?php echo uniqid($user_id . '_') ?>">
		<div class="row">
			<div class="col-md-6">
			<div class="input-group" id="search" style="border: 1px solid #d2d2d2;">
			<div class="input-group-btn">
                    <div class="btn-group" role="group">
				<div class="form-group">
					<label class="label"><h2 style="color: black; font-weight: bold; font-size: 16px;"><i class="fa fa-search"></i> &nbsp;&nbsp;&nbsp; ALL CREDIT NOTE SEARCH FOR EXPORT</h2></label>
				</div>
				<div class="form-group">
					<div class="col-md-3">
						<span class="label label-success">SEASON</span>
					</div>
					<div class="col-md-8">
						<select
						class="form-control" id="season" name="season">
						<?php
						$SQL = "select ord_season,ord_season_year from tbl_released_order_om group by ord_season,ord_season_year order by ord_season_year, ord_season";
						$rs = odbc_exec ( $conn_db, $SQL );
						while ( odbc_fetch_row ( $rs ) ) {
						$ord_season = odbc_result ( $rs, "ord_season" ) . odbc_result ( $rs, "ord_season_year" );
						echo '<option value="' . $ord_season . '">' . $ord_season . '</option>';
						}
						?>
						</select>
					</div>
				</div>
				<div class="form-group">
					<div class="col-md-3">
						<span class="label label-success">CUSTOMER</span>
					</div>
					<div class="col-md-8">
						<SELECT
						name="cust_code" id="cust_code" CLASS="form-control">
						<option value="">ALL CUSTOMER</option>
						<?php
						$SQL = "select * from tbl_cn_ncd_commission ORDER BY cust_name";
						$rs = odbc_exec ( $conn_db, $SQL );
						while ( odbc_fetch_row ( $rs ) ) {
						$cust_code = odbc_result ( $rs, "cust_code" );
						$cust_name = odbc_result ( $rs, "cust_name" );
						echo '<option value="' . $cust_code . '">' . $cust_name . '</option>';
						}
						?>
						</SELECT>
					</div>
				</div>
				<div class="form-group">
					<div class="col-md-3">
						<span class="label label-success">DEBIT NOTE</span>
					</div>
					<div class="col-md-8">
						<input type="text" name="debit_note" class="form-control">
					</div>
				</div>
				<div class="form-group">
					<div class="col-md-3">
						<span class="label label-success">CREDIT NOTE</span>
					</div>
					<div class="col-md-8">
						<input type="text"	name="credit_note" class="form-control">
					</div>
				</div>
				<div class="form-group">
					<div class="col-md-3">
						<label for="contain" class="label label-success">STAGES</label>
					</div>
					<div class="col-md-8">
						<select name="reason_stages" id="reason_stages" class="form-control">
							<option value="">ALL STAGES</option>
							<option value="1">NOT RELEASED</option>
							<?php
							$SQL = "SELECT cn_status, 'Status' = 
							CASE when cn_status=2 then 'RELEASED'
								when cn_status=3 then 'APPROVED'
								when cn_status=4 then 'SENT FOR REVIEW'
								when cn_status=5 then 'PARTIALLY ADJUSTED'
								when cn_status=6 then 'ADJUSTED'
								when cn_status=7 then 'RELEASED BY IB AFTER REVIEW'
								else '' end
							FROM tbl_cn_credit_note_master
							WHERE cn_status > 1
							GROUP BY cn_status
							ORDER BY cn_status";
							$rs = odbc_exec ( $conn_db, $SQL );
							while ( odbc_fetch_row ( $rs ) ) {
							$cn_status = odbc_result ( $rs, "cn_status" );
							$Status = odbc_result ( $rs, "Status" );
							echo '<option value="' . $cn_status . '">' . $Status . '</option>';
							}
							?>
						</select>
					</div>
				</div>
				<div class="form-group">
					<div class="col-md-3 col-md-offset-8">
						<button type="submit" name="send" value="send" class="btn btn-info btn-mini " id="send">
						<i class="fa fa-search"></i> SEARCH </button>
					</div>
				</div>
			</div>
			</div>
			</div>
			</div>
			<div class="col-md-6">
			</div>
		</div>
	</form>


                <?php
            }

function search_credit_note_export_submit() {
	//mojjammal
	include ('../admin/connection.php');
	$user_id = $_SESSION ['SESS_MEMBER_ID'];

                $condition = '';
                if (!empty($_POST['season'])) {
                    $season = $_POST['season'];
                    $condition.=" AND season = '".$season."'";
                }
                if (!empty($_POST['cust_code'])) {
                    $cust_code = $_POST['cust_code'];
                    $condition.=" AND cust_code = '".$cust_code."'";
                }
                if (!empty($_POST['debit_note'])) {
                    $debit_note = $_POST['debit_note'];
                    $condition.=" AND dn_ref_no = '".$debit_note."'";
                }
                if (!empty($_POST['credit_note'])) {
                    $credit_note = $_POST['credit_note'];
                    $condition.=" AND cn_no  LIKE ('%' + LTRIM(RTRIM('".$credit_note."')) + '%')";
                }
                if (!empty($_POST['reason_stages'])) {
                    $reason_stages = $_POST['reason_stages'];
                    $condition.=" AND cn_status = '".$reason_stages."'";
                }
				
                ?>

<form method="POST" action="index.php" enctype="multipart/form-data">
	<input type="hidden" name="user_from_id" value="<?php echo uniqid($user_id.'_') ?>">
	<div class="box">
		<div class="box-header">
			<h2>CREDIT NOTE SEARCH RESULT FOR EXPORT</h2>
			<div class="box-icon">
				<a class="btn-max"></a> <a class="btn-close"><i class="fa fa-times"></i></a>
			</div>
		</div>
<div class="box-content">
			<div class="row">
				<div class="row-fluid">
					<div class="col-md-12">
						<div class="box-inner">
							<div class="form-group">
								<div class="hide alert badge-red " role="alert" id="warning"
									style="color: #FFFFFF;"></div>
								<div class="my-box " id="my-box" style="max-height: 400px !important;">
									<div class="table-responsive">
										<table id="table_dynamic"
											class="table table-fixed table-condensed table-bordered table-hover">
											<thead>
												<tr>
													<th>CN#</th>
													<th>DN#</th>
													<th>TYPE</th>
													<th>CUSTOMER</th>
													<th>AMOUNT</th>
													<th>STAGE</th>
												</tr>
											</thead>
											<tbody>
	<?php
	$trid = 1;
	$SQL = "SELECT *, cn_status, 'Status' = 
	CASE when cn_status=1 then 'NOT RELEASED'
	when cn_status=2 then 'RELEASED'
	when cn_status=3 then 'APPROVED'
	when cn_status=4 then 'SENT FOR REVIEW'
	when cn_status=5 then 'PARTIALLY ADJUSTED'
	when cn_status=6 then 'ADJUSTED'
	when cn_status=7 then 'RELEASED BY IB AFTER REVIEW'
	when cn_status=9 then 'HOLD BY EXPORT'
	else '' end
	,cust_name
	FROM tbl_cn_credit_note_master cm
	left outer join tbl_customer tc ON tc.cust_code = cm.cust_code
	WHERE cn_status > 0 AND cn_status <= 9 $condition ORDER BY season,cn_no";
	
	$rsd = odbc_exec ( $conn_db, $SQL );
	
	while ( odbc_fetch_row ( $rsd ) ) {
		$new_row = '';
		$cn_no = odbc_result ( $rsd, "cn_no" );
		$season = odbc_result ( $rsd, "season" );
		$cn_type = odbc_result ( $rsd, "cn_type" );
		$dn_ref_no = odbc_result ( $rsd, "dn_ref_no" );
		$total_discount = odbc_result ( $rsd, "total_discount" );
		$cn_status = odbc_result ( $rsd, "cn_status" );
		$Status = odbc_result ( $rsd, "Status" );
		$cust_name = odbc_result ( $rsd, "cust_name" );
		$CHANGE = 'X';
		
		$new_row .= '<tr id="' . $trid . '"><td>' . $season . '-'. $cn_no . '</td>';
		$new_row .= '<td>' . $dn_ref_no . '</td>';
		$new_row .= '<td>' . $cn_type . '</td>';
		$new_row .= '<td>' . $cust_name . '</a></td>';
		$new_row .= '<td>' . round ( $total_discount, 2 ) . '</td>';
		$new_row .= '<td>' . $Status . '</td>';
		$new_row .= '</tr>';
		
		echo $new_row;
	}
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
	</div>
</form>
<?php
}
?>













<?php
function credit_note_hold_action_search_form() {
	//mojjammal
	include ('../admin/connection.php');
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	?>
	<form method="POST" action="index.php" id="credit_note_hold_action_form_submit"  enctype="multipart/form-data" class="form-horizontal" role="form">
		<input type="hidden" name="sql" value="credit_note_hold_action_form_submit">
		<input type="hidden" name="user_from_id" value="<?php echo uniqid($user_id . '_') ?>">
		<div class="row">
			<div class="col-md-6">
			<div class="input-group" id="search" style="border: 1px solid #d2d2d2;">
			<div class="input-group-btn">
                    <div class="btn-group" role="group">
				<div class="form-group">
					<label class="label"><h2 style="color: black; font-weight: bold; font-size: 16px;"><i class="fa fa-search"></i> &nbsp;&nbsp;&nbsp; ALL CREDIT NOTE SEARCH FOR HOLD ACTION</h2></label>
				</div>
				<div class="form-group">
					<div class="col-md-3">
						<span class="label label-success">SEASON</span>
					</div>
					<div class="col-md-8">
						<select
						class="form-control" id="season" name="season">
						<?php
						$SQL = "select ord_season,ord_season_year from tbl_released_order_om group by ord_season,ord_season_year order by ord_season_year, ord_season";
						$rs = odbc_exec ( $conn_db, $SQL );
						while ( odbc_fetch_row ( $rs ) ) {
						$ord_season = odbc_result ( $rs, "ord_season" ) . odbc_result ( $rs, "ord_season_year" );
						echo '<option value="' . $ord_season . '">' . $ord_season . '</option>';
						}
						?>
						</select>
					</div>
				</div>
				<div class="form-group">
					<div class="col-md-3">
						<span class="label label-success">CUSTOMER</span>
					</div>
					<div class="col-md-8">
						<SELECT
						name="cust_code" id="cust_code" CLASS="form-control">
						<option value="">ALL CUSTOMER</option>
						<?php
						$SQL = "select * from tbl_cn_ncd_commission ORDER BY cust_name";
						$rs = odbc_exec ( $conn_db, $SQL );
						while ( odbc_fetch_row ( $rs ) ) {
						$cust_code = odbc_result ( $rs, "cust_code" );
						$cust_name = odbc_result ( $rs, "cust_name" );
						echo '<option value="' . $cust_code . '">' . $cust_name . '</option>';
						}
						?>
						</SELECT>
					</div>
				</div>
				<div class="form-group">
					<div class="col-md-3">
						<span class="label label-success">DEBIT NOTE</span>
					</div>
					<div class="col-md-8">
						<input type="text" name="debit_note" class="form-control">
					</div>
				</div>
				<div class="form-group">
					<div class="col-md-3">
						<span class="label label-success">CREDIT NOTE</span>
					</div>
					<div class="col-md-8">
						<input type="text"	name="credit_note" class="form-control">
					</div>
				</div>
				<div class="form-group">
					<div class="col-md-3">
						<label for="contain" class="label label-success">STAGES</label>
					</div>
					<div class="col-md-8">
						<select name="reason_stages" id="reason_stages" class="form-control">
							<option value="">ALL STAGES</option>
							<option value="1">NOT RELEASED</option>
							<?php
							$SQL = "SELECT cn_status, 'Status' = 
							CASE when cn_status=2 then 'RELEASED'
								when cn_status=3 then 'APPROVED'
								when cn_status=4 then 'SENT FOR REVIEW'
								when cn_status=5 then 'PARTIALLY ADJUSTED'
								when cn_status=6 then 'ADJUSTED'
								when cn_status=7 then 'RELEASED BY IB AFTER REVIEW'
								else '' end
							FROM tbl_cn_credit_note_master
							WHERE cn_status > 1
							GROUP BY cn_status
							ORDER BY cn_status";
							$rs = odbc_exec ( $conn_db, $SQL );
							while ( odbc_fetch_row ( $rs ) ) {
							$cn_status = odbc_result ( $rs, "cn_status" );
							$Status = odbc_result ( $rs, "Status" );
							echo '<option value="' . $cn_status . '">' . $Status . '</option>';
							}
							?>
						</select>
					</div>
				</div>
				<div class="form-group">
					<div class="col-md-3 col-md-offset-8">
						<button type="submit" name="send" value="send" class="btn btn-info btn-mini " id="send">
						<i class="fa fa-search"></i> SEARCH </button>
					</div>
				</div>
			</div>
			</div>
			</div>
			</div>
			<div class="col-md-6">
			</div>
		</div>
	</form>


                <?php
            }

function credit_note_hold_action_search_form_submit() {
	//mojjammal
	include ('../admin/connection.php');
	$user_id = $_SESSION ['SESS_MEMBER_ID'];

                $condition = '';
                if (!empty($_POST['season'])) {
                    $season = $_POST['season'];
                    $condition.=" AND season = '".$season."'";
                }
                if (!empty($_POST['cust_code'])) {
                    $cust_code = $_POST['cust_code'];
                    $condition.=" AND cust_code = '".$cust_code."'";
                }
                if (!empty($_POST['debit_note'])) {
                    $debit_note = $_POST['debit_note'];
                    $condition.=" AND dn_ref_no = '".$debit_note."'";
                }
                if (!empty($_POST['credit_note'])) {
                    $credit_note = $_POST['credit_note'];
                    $condition.=" AND cn_no  LIKE ('%' + LTRIM(RTRIM('".$credit_note."')) + '%')";
                }
                if (!empty($_POST['reason_stages'])) {
                    $reason_stages = $_POST['reason_stages'];
                    $condition.=" AND cn_status = '".$reason_stages."'";
                }
				
                ?>

<form method="POST" action="index.php" id="credit_note_hold_action_update_form" enctype="multipart/form-data">
	<input type="hidden" name="sql" value="credit_note_hold_action_update_form_submit">
	<input type="hidden" name="user_from_id" value="<?php echo uniqid($user_id.'_') ?>">
	<input type="hidden" name="cn_no" value="<?php echo $cn_no; ?>">
	<div class="box">
		<div class="box-header">
			<h2>CREDIT NOTE HOLD/UNHOLD </h2>
			<div class="box-icon">
				<a class="btn-max"></a> <a class="btn-close"><i class="fa fa-times"></i></a>
			</div>
		</div>
<div class="box-content">
			<div class="row">
				<div class="row-fluid">
					<div class="col-md-12">
						<div class="box-inner">
							<div class="form-group">
								<div class="hide alert badge-red " role="alert" id="warning"
									style="color: #FFFFFF;"></div>
								<div class="my-box " id="my-box" style="max-height: 400px !important;">
									<div class="table-responsive">
										<table id="table_dynamic"
											class="table table-fixed table-condensed table-bordered table-hover">
											<thead>
												<tr>
													<th>CN#</th>
													<th>DN#</th>
													<th>TYPE</th>
													<th>CUSTOMER</th>
													<th>AMOUNT</th>
													<th>STAGE</th>
													<!--<th>VIEW</th>
													<th>RELEASE</th>
													<th>EDIT</th>
													<th>PRINT</th>
													<th>DOWNLOAD FILE</th>-->
													<th>HOLD/UNHOLD</th>
												</tr>
											</thead>
											<tbody>
	<?php
	$trid = 1;
	$SQL = "SELECT *, cn_status, 'Status' = 
	CASE when cn_status=1 then 'NOT RELEASED'
	when cn_status=2 then 'RELEASED'
	when cn_status=3 then 'APPROVED'
	when cn_status=4 then 'SENT FOR REVIEW'
	when cn_status=5 then 'PARTIALLY ADJUSTED'
	when cn_status=6 then 'ADJUSTED'
	when cn_status=7 then 'RELEASED BY IB AFTER REVIEW'
	when cn_status=9 then 'HOLD BY EXPORT'
	else '' end
	,cust_name
	FROM tbl_cn_credit_note_master cm
	left outer join tbl_customer tc ON tc.cust_code = cm.cust_code
	WHERE cn_status in (2,3,9) $condition ORDER BY season,cn_no";
	
	$rsd = odbc_exec ( $conn_db, $SQL );
	
	while ( odbc_fetch_row ( $rsd ) ) {
		$new_row = '';
		$cn_no = odbc_result ( $rsd, "cn_no" );
		$season = odbc_result ( $rsd, "season" );
		$cn_type = odbc_result ( $rsd, "cn_type" );
		$dn_ref_no = odbc_result ( $rsd, "dn_ref_no" );
		$total_discount = odbc_result ( $rsd, "total_discount" );
		$cn_status = odbc_result ( $rsd, "cn_status" );
		$Status = odbc_result ( $rsd, "Status" );
		$restore_stage = odbc_result ( $rsd, "last_stage" );
		$cust_name = odbc_result ( $rsd, "cust_name" );
		$CHANGE = 'X';
		
		$new_row .= '<tr id="' . $trid . '"><td><input type="hidden" class="cn_no" name="cn_no[]" value="' . $cn_no . '"/><input type="hidden" class="season" name="season[]" value="' . $season . '"/>' . $season . '-'. $cn_no . '</td>';
		$new_row .= '<td><input type="hidden" name="cn_type[]" value="' . $dn_ref_no . '"/>' . $dn_ref_no . '</td>';
		$new_row .= '<td><input type="hidden" name="cn_type[]" value="' . $cn_type . '"/>' . $cn_type . '</td>';
		$new_row .= '<td>' . $cust_name . '</td>';
		$new_row .= '<td><input type="hidden" name="total_discount[]" value="' . $total_discount . '"/>' . round ( $total_discount, 2 ) . '</td>';
		$new_row .= '<td><input type="hidden" name="Status[]" value="' . $Status . '"/>' . $Status . '</td>';
		/*$new_row .= '<td><a class="cn_adjust_details " id="' . $cn_no . '" href="#"><input type="hidden" name="cn_types" id="cn_type_' . $cn_no . '"  value="' . $cn_type . '">' . (in_array($cn_status,array(2,3,9))  ? "<i class='fa fa-eye fa-2x'></i>" : "") . '</a></td>';
		
		$new_row .= '<td><a class="cn_details" id="' . $cn_no . '" href="?token=' . md5 ( "list_for_release" ) . '&sl=' . $cn_no . '"> ' . (in_array($cn_status,array(1,4)) ? "<i class='fa fa-external-link-square fa-2x'></i>" : "") . '</a></td>';
		$new_row .= '<td><a href="?token=' . md5 ( $cn_type . "_edit" ) . '&sl=' . $cn_no . '"> ' . (in_array($cn_status,array(1,4)) ? "<i class='fa fa-pencil-square-o fa-2x'></i>" : "") . '</a></td>';
		$new_row .= '<td><a class="cn_details" target="__blank" id="' . $cn_no . '" href="?token=' . md5 ( "cn_print" ) . '&sl=' . $cn_no . '&cn_type=' . md5 ( $cn_type ) . '"> ' . (in_array($cn_status,array(3,5,6)) ? "<i class='fa fa-print fa-2x'></i>" : "") . '</a></td>';
		$new_row .= '<td><a class="cn_details" target="__blank" id="' . $cn_no . '" href="?token=' . md5 ( "cn_print" ) . '&sl=' . $cn_no . '&cn_type=' . md5($cn_type) . '"> ' . (in_array($cn_status,array(1,2,3,4,5,6)) ? "<i class='fa fa-download fa-2x'></i>" : "") . '</a></td>';
		*/
		if($cn_status != 9){
			$new_row .= '<td><a class="cn_details_hold" id="' . $cn_no . '" href="#"><input type="hidden" id="cn_no_sl_' . $cn_no . '" value="' . $cn_status . '"/>' . (in_array($cn_status,array(2,3)) ? "<i class='fa fa-unlock fa-2x'></i>" : "") . '</a></td>';
		} else {
			$new_row .= '<td><a class="cn_details_unhold" id="' . $cn_no . '" href="#"><input type="hidden" id="cn_no_sl_' . $cn_no . '" value="' . $restore_stage . '"/>' . (in_array($cn_status,array(9)) ? "<i class='fa fa-lock fa-2x'></i>" : "") . '</a></td>';
		}
		
		
		$new_row .= '</tr>';
		
		echo $new_row;
	}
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
	</div>
</form>


<script type="text/javascript">
	
	$(function() {
/*				
		$("#cn_list_for_release").dataTable();
 
		$(".cn_adjust_details").on("click", function(e) {
		    var link = $(this).val();

		    e.preventDefault();
		    var sl=$(this).attr("id");
		    var cn_type=$("#cn_type_"+sl).val();
		    $.ajax({
		    	url:"credit_note_adjust_details.php",
		    	type:"GET",
		    	data:{sl:sl, cn_type:cn_type},
		    	success:function(result){

		    		$("<div>"+result+"</div>").dialog({
				    	title:"Credit Note Details",
				    	height:"auto",
				    	width:"100%",
				        buttons: {
		            "Complete": function() {


		            	$(" <div class='alert alert-warning'>Do you want to change status Complete for this credit note?</div> ").dialog({
		            		position: ['center',20],
                            title: "Confirmation",
		            		buttons:{
		            			"Ok": function(){

		                			window.location = link;
		            			},
		            			"Cancel": function(){
		            				 $(this).dialog("close");
		            			}
		            		}
		            	})
		            },
		            "Cancel": function() {
		                $(this).dialog("close");
		            }
		        }
		    });
			}
		    })
		});
 */
		$(document).ready(function(){
			$(".cn_details_hold").click(function(){
				var cn_no = $(this).attr("id");
				var cn_stage=$("#cn_no_sl_"+cn_no).val();
				$.ajax({
					url: "methods/func_credit_note_search_action.php",
					data: {token: "cn_details_hold",cn_no:cn_no,cn_stage:cn_stage},
					success: function (data) {
						alert("Credit No : " + cn_no + " is hold now.");
						var whichtr = $("#"+cn_no).closest("tr");
						//whichtr.remove();
						window.location.reload();  
					}
					
				})
			})
		})
		
		$(document).ready(function(){
			$(".cn_details_unhold").click(function(){
				var cn_no = $(this).attr("id");
				var cn_stage=$("#cn_no_sl_"+cn_no).val();
				$.ajax({
					url: "methods/func_credit_note_search_action.php",
					data: {token: "cn_details_unhold",cn_no:cn_no,cn_stage:cn_stage},
					success: function (data) {
						alert("Credit No : " + cn_no + " is unhold now.");
						var whichtr = $("#"+cn_no).closest("tr");
						//whichtr.show();  
						window.location.reload();  
					}
					
				})
			})
		})

	});
</script>
<?php
}
?>





<?php
function search_credit_note_om() {
	//mojjammal
	include ('../admin/connection.php');
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	?>
	<form method="POST" action="index.php" id="search_credit_note_om_form"  enctype="multipart/form-data" class="form-horizontal" role="form">
		<input type="hidden" name="sql" value="search_credit_note_om_submit">
		<input type="hidden" name="user_from_id" value="<?php echo uniqid($user_id . '_') ?>">
		<div class="row">
			<div class="col-md-6">
			<div class="input-group" id="search" style="border: 1px solid #d2d2d2;">
			<div class="input-group-btn">
                    <div class="btn-group" role="group">
				<div class="form-group">
					<label class="label"><h2 style="color: black; font-weight: bold; font-size: 16px;"><i class="fa fa-search"></i> &nbsp;&nbsp;&nbsp; OM SEARCH</h2></label>
				</div>
				<div class="form-group">
					<div class="col-md-3">
						<span class="label label-success">SEASON</span>
					</div>
					<div class="col-md-8">
						<select
						class="form-control" id="season" name="season">
						<?php
						$SQL = "select ord_season,ord_season_year from tbl_released_order_om group by ord_season,ord_season_year order by ord_season_year, ord_season";
						$rs = odbc_exec ( $conn_db, $SQL );
						while ( odbc_fetch_row ( $rs ) ) {
						$ord_season = odbc_result ( $rs, "ord_season" ) . odbc_result ( $rs, "ord_season_year" );
						echo '<option value="' . $ord_season . '">' . $ord_season . '</option>';
						}
						?>
						</select>
					</div>
				</div>
				<div class="form-group">
					<div class="col-md-3">
						<span class="label label-success">CUSTOMER</span>
					</div>
					<div class="col-md-8">
						<SELECT
						name="cust_code" id="cust_code" CLASS="form-control">
						<option value="">ALL CUSTOMER</option>
						<?php
						$SQL = "select * from tbl_cn_ncd_commission ORDER BY cust_name";
						$rs = odbc_exec ( $conn_db, $SQL );
						while ( odbc_fetch_row ( $rs ) ) {
						$cust_code = odbc_result ( $rs, "cust_code" );
						$cust_name = odbc_result ( $rs, "cust_name" );
						echo '<option value="' . $cust_code . '">' . $cust_name . '</option>';
						}
						?>
						</SELECT>
					</div>
				</div>
				<div class="form-group">
					<div class="col-md-3">
						<span class="label label-success">QC REQ CODE</span>
					</div>
					<div class="col-md-8">
						<input type="text" name="qc_req_code" class="form-control">
					</div>
				</div>
				<div class="form-group">
					<div class="col-md-3">
						<span class="label label-success">DEBIT NOTE</span>
					</div>
					<div class="col-md-8">
						<input type="text" name="debit_note" class="form-control">
					</div>
				</div>
				<div class="form-group">
					<div class="col-md-3">
						<span class="label label-success">CREDIT NOTE</span>
					</div>
					<div class="col-md-8">
						<input type="text"	name="credit_note" class="form-control">
					</div>
				</div>
				<div class="form-group">
					<div class="col-md-3 col-md-offset-8">
						<button type="submit" name="send" value="send" class="btn btn-info btn-mini " id="send">
						<i class="fa fa-search"></i> SEARCH </button>
					</div>
				</div>
			</div>
			</div>
			</div>
			</div>
			<div class="col-md-6">
			</div>
		</div>
	</form>


                <?php
            }
			
			function search_credit_note_om_submit(){
					//mojjammal
	include ('../admin/connection.php');
	$user_id = $_SESSION ['SESS_MEMBER_ID'];

                $condition = '';
                if (!empty($_POST['season'])) {
                    $season = $_POST['season'];
                    $condition.=" AND cnm.season = '".$season."'";
                }
                if (!empty($_POST['cust_code'])) {
                    $cust_code = $_POST['cust_code'];
                    $condition.=" AND cnm.cust_code = '".$cust_code."'";
                }
                if (!empty($_POST['qc_req_code'])) {
                    $qc_req_code = $_POST['qc_req_code'];
                    $condition.=" AND cnd.[qc_req_code] = '".$qc_req_code."'";
                }
                if (!empty($_POST['debit_note'])) {
                    $debit_note = $_POST['debit_note'];
                    $condition.=" AND cnm.dn_ref_no = '".$debit_note."'";
                }
                if (!empty($_POST['credit_note'])) {
                    $credit_note = $_POST['credit_note'];
                    //$condition.=" AND cn_no = '".$credit_note."'";
                    $condition.=" AND cnm.cn_no  LIKE ('%' + LTRIM(RTRIM('".$credit_note."')) + '%')";
                }
				
                ?>

<form method="POST" action="index.php" id="search_credit_note_om_submit_form" enctype="multipart/form-data">
	<input type="hidden" name="sql" value="search_credit_note_om_submit_form_submit">
	<input type="hidden" name="user_from_id" value="<?php echo uniqid($user_id.'_') ?>">
	<input type="hidden" name="cn_no" value="<?php echo $cn_no; ?>">
	<div class="box">
		<div class="box-header">
			<h2>OM SEARCH RESULT</h2>
			<div class="box-icon"><a onclick="tableToExcel('datatable-3')" ><i class="fa fa-file-excel-o fa-lg"></i></a>
			</div>
		</div>
<div class="box-content">
<div class="row">
<div class="row-fluid">
<div class="col-md-12">
<div class="box-inner">
<div class="form-group">
<div class="hide alert badge-red " role="alert" id="warning"
style="color: #FFFFFF;"></div>
<div class="my-box " id="my-box" style="max-height: 400px !important;">
<div class="table-responsive">
<table class="table table-condensed table-bordered table-datatable" id="datatable-3">
	<thead>
		<tr>
			<th>Season</th>
			<th>QC Req Code</th>
			<th>Credit Note Number</th>
			<th>Debit Note Number</th>
			<th>Debit Note Date</th>
			<th>Cust Name</th>
			<th>Apex Sales Part</th>
			<th>Last</th>
			<th>Cust PO No</th>
			<th>Cust Item No</th>
			<th>Shop Order No</th>
			<th>Upper Leather 1</th>
			<th>Defect Qty</th>
			<th>Request Date</th>
			<th>Defect</th>
			<th>Request By</th>
			<th>Agent Responsible</th>
		</tr>
	</thead>
	<tbody>
	<?php
	$trid = 1;
	$chk_cn_adjust_inv = 0;
	$SQL = "SELECT cnm.[season]
	,cnd.[qc_req_code]
	,cnm.[cn_no]
	,cnm.[dn_ref_no]
	,cnm.[dn_date]
	,cnm.[cust_code]
	,tc.[cust_name]
	,cnd.[apex_sales_part]
	,cnd.[last]
	,ordm.[cust_po_no]
	,cnd.[cust_item_no]
	,cnd.[shop_order_no]
	,ordm.[upper_leather_1]
	,tqr.[defect_qty]
	,tqr.[entry_date]
	,tqrd.[defect_code]
	,tqd.[defect]
	,tqr.[user_id]
	,ordm.[agent_responsible]
	FROM tbl_cn_credit_note_master cnm
	LEFT OUTER JOIN [tbl_cn_credit_note_details] cnd ON cnm.cn_no = cnd.cn_no
	LEFT OUTER JOIN [tbl_released_order_om] ordm ON ordm.shop_order_no = cnd.shop_order_no
	LEFT OUTER JOIN [tbl_customer] tc on tc.[cust_code] = cnm.[cust_code]
	LEFT OUTER JOIN [tbl_qc_request] tqr ON tqr.[cust_code] = cnm.[cust_code] AND tqr.[qc_req_code] = cnd.[qc_req_code]
	LEFT OUTER JOIN [tbl_qc_request_dtls] tqrd ON tqr.[qc_req_code] = tqrd.[qc_req_code]
    LEFT OUTER JOIN [tbl_qc_defect] tqd  ON tqd.[defect_code] = tqrd.[defect_code]
	WHERE cn_status > 0 AND cnd.[qc_req_code] <> '' $condition ORDER BY cnd.[qc_req_code],cnm.[season],cnm.[cn_no]";

	$rsd = odbc_exec ( $conn_db, $SQL );
	
	while ( odbc_fetch_row ( $rsd ) ) {
		$new_row = '';
		$season = odbc_result ( $rsd, "season" );
		$qc_req_code = odbc_result ( $rsd, "qc_req_code" );
		$dn_ref_no = odbc_result ( $rsd, "dn_ref_no" );
		if (odbc_result ( $rsd, "dn_date" ) == ""){
			$dn_date = "";
		}else{
			$dn_date = DATE ( "Y-m-d", strtotime ( odbc_result ( $rsd, "dn_date" )));
		}
		$cust_name = odbc_result ( $rsd, "cust_name" );
		$apex_sales_part = odbc_result ( $rsd, "apex_sales_part" );
		$last = odbc_result ( $rsd, "last" );
		$cust_po_no = odbc_result ( $rsd, "cust_po_no" );
		$cust_item_no = odbc_result ( $rsd, "cust_item_no" );
		$shop_order_no = odbc_result ( $rsd, "shop_order_no" );
		$upper_leather_1 = odbc_result ( $rsd, "upper_leather_1" );
		$agent_responsible = odbc_result ( $rsd, "agent_responsible" );
		$defect_qty = odbc_result ( $rsd, "defect_qty" );
		$entry_date = odbc_result ( $rsd, "entry_date" );
		$defect = odbc_result ( $rsd, "defect" );
		$user_id = odbc_result ( $rsd, "user_id" );
		$cn_no = odbc_result ( $rsd, "cn_no" );
		
		$new_row .= '<tr id="' . $trid . '">';
		$new_row .= '<td>' . $season . '</td>';
		$new_row .= '<td>' . $qc_req_code . '</td>';
		$new_row .= '<td>' . $season. '-' .$cn_no . '</td>';
		$new_row .= '<td>' . $dn_ref_no . '</td>';
		$new_row .= '<td>' . $dn_date . '</td>';
		$new_row .= '<td>' . $cust_name . '</td>';
		$new_row .= '<td>' . $apex_sales_part . '</td>';
		$new_row .= '<td>' . $last . '</td>';
		$new_row .= '<td>' . (string)$cust_po_no . '</td>';
		$new_row .= '<td>' . $cust_item_no . '</td>';
		$new_row .= '<td>' . $shop_order_no . '</td>';
		$new_row .= '<td>' . $upper_leather_1 . '</td>';
		$new_row .= '<td>' . $defect_qty . '</td>';
		$new_row .= '<td>' . $entry_date . '</td>';
		$new_row .= '<td>' . $defect . '</td>';
		$new_row .= '<td>' . $user_id . '</td>';
		$new_row .= '<td>' . $agent_responsible . '</td>';
		$new_row .= '</tr>';
		echo $new_row;
	}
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
</div>
</form>
<script type="text/javascript">
var tableToExcel = (function() {
  var uri = 'data:application/vnd.ms-excel;base64,'
    , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>'
    , base64 = function(s) { return window.btoa(unescape(encodeURIComponent(s))) }
    , format = function(s, c) { return s.replace(/{(\w+)}/g, function(m, p) { return c[p]; }) }
  return function(table, name) {
    if (!table.nodeType) table = document.getElementById(table)
    var ctx = {worksheet: name || 'Worksheet', table: table.innerHTML}
    window.location.href = uri + base64(format(template, ctx))
  }
})()
</script>
<?php
}










/* Hold email notification. */

function cn_hold_email($cn_no) {//
	if(file_exists('admin/connection.php')){
		 require('admin/connection.php');
		 require('admin/auth.php');
	}else{
		 require('../../admin/connection.php');
		 require('../../admin/auth.php');
	}
    $userid = $_SESSION['SESS_MEMBER_ID'];
    $username = $_SESSION['SESS_NAME'];
    $user_email = $_SESSION['SESS_EMAIL'];

    $email_body = '';
    $r_email = '';
    $r_name = '';
    $r_email = '';
    $rrs = odbc_exec($conn_db, "SELECT user_email FROM tbl_user WHERE user_area='IM' ");
    while (odbc_fetch_row($rrs)) {
        $r_email.=odbc_result($rrs, 1) . ", ";
    }
    $r_email = rtrim($r_email, ", ");

    $email_body.='Dear IM Department,<br />'
            . $username . ' has hold/Release a credit note number : '.$cn_no.' for necessary action. Please see below for details of credit note.<br /><br />';
    $email_body.='<table style="border:1px; border-color:gray; border-radius:4px;" class="table table-bordered table-condensed">
			<tr>
                <th>CN No</th>
				<th>CN Type</th>
				<th>Season</th>
				<th>Total Discount</th>
				<th>Status</th>
						
			</tr>
		';
    $SQL = "SELECT * FROM tbl_cn_credit_note_master WHERE cn_no ='".$cn_no."'";
    $rs = odbc_exec($conn_db, $SQL);

    while (odbc_fetch_row($rs)) {

        $email_body.= '<tr>
                <td>' . odbc_result($rs, "cn_no") . '</td>
				<td>' . odbc_result($rs, "cn_type") . '</td>
				<td>' . odbc_result($rs, "season") . '</td>
				<td>' . odbc_result($rs, "total_discount") . '</td>
				<td>' . odbc_result($rs, "cn_status") . '</td>
			 </tr>';
    }
    $email_body.='</table>';

    $email_body.='<br />
        To view the change(s) <a href="http://172.16.1.7/oms/"> click here </a>.
        <br /><br />
        Thanks.<br>
        Order Management System (OMS U1)
        <br /><br />
        <i>*** This is system generated notification. Please do not reply. ***</i>';

    $email_body;
    $to = $r_email;
    $cc = $user_email;
    $subject = "Credit Note Hold/Release By Export.";
    $email_message = $email_body;

	
	//die();
    cn_mail($to, $cc, $subject, $email_message);
	if(file_exists('admin/connection.php')){
		 require('admin/connection.php');
		 require('admin/auth.php');
	}else{
		 require('../../admin/connection.php');
		 require('../../admin/auth.php');
	}
    $user_id = $_SESSION['SESS_MEMBER_ID'];
    $e_code = uniqid($user_id . '_');

    $d_time = date('Y-m-d H:i:s');

    $SQL = "INSERT INTO [tbl_email]  ([e_from],[e_sub],[e_body],[e_code],[entry_date]) VALUES('$cc','$subject','$email_message','$e_code','$d_time')";

    odbc_exec($conn_db, $SQL);

    $eml = $to . "','" . $cc;
    $sql = "SELECT [sl],[user_id],[user_name],[user_pass][user_email],[user_level],[user_area] FROM [tbl_user] WHERE user_email in('$eml')";

    $rs = odbc_exec($conn_db, $sql);

    $value = "('$e_code','$to','$user_id',1,'$d_time'),";

    while (odbc_fetch_row($rs)) {
        $e_user_id = odbc_result($rs, 'user_id');
        $e_user_email = odbc_result($rs, 'user_email');
        $value.=" ('$e_code','$e_user_email','$e_user_id',1,'$d_time'),";
    }
    $value = rtrim($value, ",");

    $Query = "INSERT INTO [tbl_email_status]([e_code],[e_receiver],[e_receiver_id],[e_status],[e_update])
VALUES $value";

odbc_exec($conn_db, $Query);

}


function cn_mail($to,$cc,$subject,$body){
	ini_set('smtp_port', 465);
	ini_set('SMTP', 'mail.apexfootwearltd.com');
	ini_set('sendmail_from', 'ordermanage@apexfootwearltd.com');

	$email_from = "Order Management System <ordermanage@apexfootwearltd.com>";
	$email_subject = $subject;
	$email_message = $body;
	$email_to = $to;
	$headers = "From: ".$email_from . "\r\n";
	$headers .= 'Cc: '.$cc . "\r\n";
	$headers .= 'Bcc: qnhossain@apexfootwearltd.com' . "\r\n";
	$headers .= 'Bcc: mojjammal.hoque@apexfootwearltd.com' . "\r\n";
	$headers .= 'MIME-Version: 1.0' . "\r\n";
	$headers .= 'Content-Type: text/html; charset=ISO-8859-1' . "\r\n";
	$ok = @mail($email_to, $email_subject, $email_message, $headers);

	if($ok){
		return true;
	} else {
		return false;
	}
}
?>