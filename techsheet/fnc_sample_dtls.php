
<?php
//bom_dtls_search();

function sample_dtls_search(){
	require("admin/connection.php");
	?>
	<form method="post" action="techsheet.php">
		<input type="hidden" name="sql" value="sample_dtls_search_result">
	<div class="sidebar">
		<ul>
			<li> 
				<a href=""></a>
			</li>
			
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="row-fluid">
				<div class="col-sm-offset-3 col-md-6 ">
					<div class="panel panel-default">
						<div class="panel-heading">
							<h4>Season wise Sample details</h4>
						</div>
						<div class="panel-body">
							SEASON : 
									<select class="input-samall" name="season" required>
										<option></option>
										<option value="SS">SS</option>
										<option value="AW">AW</option>
									</select>
									<select class="input-samll" name="season_year" required>
										<option></option>
										<?php 
										$rs=odbc_exec($conn_db,"select season_year from tbl_sample_info group by season_year");
										while(odbc_fetch_row($rs)){
											echo '<option value="'.odbc_result($rs,"season_year").'">'.odbc_result($rs,"season_year").'</option>';
										}

										?>
									</select>
						</div>
						<div class="panel-footer">
							<button class="btn" type="submit">Search</button>	
						</div>

					</div>
				</div>
			</div>
		</div>
	</div>
	</form>
	<?php
	
}


function sample_dtls_search_result(){

require('admin/connection.php');
$season_year=$_POST['season_year'];
$season=$_POST['season'];
$query="SELECT * FROM tbl_sample_info WHERE season_year=$season_year && season='$season'";

$columns='';
$query=" SELECT ELEMENT FROM TBL_BOM GROUP BY ELEMENT ORDER BY  ELEMENT";
$rs=odbc_exec($conn_db,$query);
	while(odbc_fetch_row($rs)){
		$val=odbc_result($rs,'element');
		$columns.= "[".$val."],";
	}

$columns=rtrim($columns,",");
	
	$sql_dtls="	SELECT 
	   [sample_order_id]
      ,[sample_order_no]
      ,[cust_code]
      ,[cust_name]
      ,[old_apex_aritcle]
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
      ,[bom_status]
      ,[release_status]
      ,[season]
      ,[season_year]
      ,[article_order_type]
	  ,[BOM_NO],  [APEX_SALES_PART],  $columns
					FROM  (SELECT a.BOM_NO, a.[APEX_SALES_PART],  a.ELEMENT, a.MATERIAL,
b.[sample_order_id]
      ,b.[sample_order_no]
      ,b.[cust_code]
      ,b.[cust_name]
      ,b.[old_apex_aritcle]
      ,b.[pair]
      ,b.[size]
      ,b.[sock_label]
      ,b.[sock_design]
      ,b.[request_date]
      ,b.[delivery_date]
      ,b.[pd]
      ,b.[dispatch_date]
      ,b.[sample_status]
      ,b.[approval]
      ,b.[agent_responsable]
      ,b.[remarks]
      ,b.[picture]
      ,b.[valid]
      ,b.[user_name]
      ,b.[entry_date]
      ,b.[update_date]
      ,b.[sample_type]
      ,b.[awb_no]
      ,b.[approved_date]
      ,b.[remarks2]
      ,b.[remarks3]
      ,b.[awb_no2]
      ,b.[sample_cat]
      ,b.[sample_cat_status]
      ,b.[sample_cat_status_date]
      ,b.[pd_sl_no]
      ,b.[bom_status]
      ,b.[release_status]
      ,b.[season]
      ,b.[season_year]
      ,b.[article_order_type]

                    FROM tbl_bom a, tbl_sample_info b
                    WHERE a.bom_no=b.bom_no
                    AND b.season_year=$season_year and b.season='$season'
                    GROUP BY  a.BOM_NO, a.[APEX_SALES_PART], a.ELEMENT, a.MATERIAL,
	   b.[sample_order_id]
      ,b.[sample_order_no]
      ,b.[cust_code]
      ,b.[cust_name]
      ,b.[old_apex_aritcle]
     
      ,b.[pair]
      ,b.[size]
      ,b.[sock_label]
      ,b.[sock_design]
      ,b.[request_date]
      ,b.[delivery_date]
      ,b.[pd]
      ,b.[dispatch_date]
      ,b.[sample_status]
      ,b.[approval]
      ,b.[agent_responsable]
      ,b.[remarks]
      ,b.[picture]
      ,b.[valid]
      ,b.[user_name]
      ,b.[entry_date]
      ,b.[update_date]
      ,b.[sample_type]
      ,b.[awb_no]
      ,b.[approved_date]
      ,b.[remarks2]
      ,b.[remarks3]
      ,b.[awb_no2]
      ,b.[sample_cat]
      ,b.[sample_cat_status]
      ,b.[sample_cat_status_date]
      ,b.[pd_sl_no]
      ,b.[bom_status]
      ,b.[release_status]
      ,b.[season]
      ,b.[season_year]
      ,b.[article_order_type]

                    ) AS X PIVOT (max(MATERIAL) FOR 
                    ELEMENT IN ($columns)) AS PVT
				GROUP BY
	   [sample_order_id]
      ,[sample_order_no]
      ,[cust_code]
      ,[cust_name]
      ,[old_apex_aritcle]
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
      ,[bom_status]
      ,[release_status]
      ,[season]
      ,[season_year]
      ,[article_order_type]
      ,BOM_NO,  [APEX_SALES_PART], $columns ;";
		
	$res=odbc_exec($conn_db,$sql_dtls);

?>
	<div class="sidebar">
		<ul>
			<li> <a href=""></a> </li>
			<li> <a href=""></a> </li>
			
		</ul>
	</div>
	<div class="main-area">
		<div class="content-table">
			
		<div class="container">
			<div class="row-fluid">
				<div class="col-md-12 ">
					<div class="panel panel-default">
						<div class="panel-heading">
							<h4>Season wise BOM details Result</h4>
						</div>
						<div class="panel-body">
							<div class="row">
							<div class="col-md-12">
							<div class="table-responsive">
								<?php 		
									echo ODBCToHTMLTable($res, "class='table table-condensed table-bordered table-datatable table-heading' style=' white-space: nowrap;' id='datatable-3'", "");
								?>
							</div>
							</div>
							
								
							</div>
						</div>
						<div class="panel-footer">
								
								<button class="btn btn-primary" onclick="tableToExcel('datatable-3', 'Sample Details')">
									Export to Excel
								</button>
								
								
						</div>
					</div>
				</div>
			</div>
		</div>
		</div>
	</div>
<?php
}
?>