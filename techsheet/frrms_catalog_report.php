<?php

function fnc_catalog_report(){
	include('admin/connection.php');
	$user_id=$_SESSION['SESS_MEMBER_ID'];
?>
<STYLE>
 .label-my{
	background-color:#5985A8;
 }
 .input-small{
	width:100px;
 }
</style>

<div class="sidebar">
	<ul>
		<li><a></a></li>
	</ul>
</div>
<div class="main-area">
	<div class="content-table">	
	<form method="POST" action="techsheet.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="catelog_entry_form" id="catelog_report" autocomplete="off">
	 <input type="hidden" name="sql" value="catalog_print" />			

		<div class="panel panel-default">
			<div class="panel-heading">
					<span>Catalogue Report</span>
				<div class="pull-right">
				<button class="btn btn-success" id="submit_catelog_report" type="submit">Generate</button>
				</div>
			</div>
			<div class="panel-body table-responsive">
			<div class="row">
				<div class="col-md-4">
				<label>Season :</label>
				<select name="season" id="season" class="form-control">
					<?php
						$q="select season from tbl_catalog group by season";
						$rs=odbc_exec($conn_db,$q);
						while(odbc_fetch_row($rs)){
							$season=odbc_result($rs,'season');
							echo '<option value="'.$season.'" >'.$season.'</option>';
						}
					?>
				</select>
				</div>
				<div class="col-md-4">
				<label>:</label>
				<select name="customer" id="customer" class="form-control">
					<option value="All">ALL</option>
					<option value="M">MEN</option>
					<option value="B">BOY</option>
					<option value="M">WOMEN</option>
					<option value="G">GIRL</option>
				</select>
				</div>
				<div class="col-md-4">
				<label>Source</label>
				<select name="pd" class="form-control">
					<option>All</option>
					<option value="Apex">Apex</option>
					<option value="GDS">GDS</option>
				</select>
				</div>
			</div>
		
		</div>
		</div>
			
			</form>
		</div>
		</div>

<?PHP
}

function catalog_print(){
	
		$user_id=$_SESSION['SESS_MEMBER_ID'];
	
	$session='';
	$customer='';
	$pd='';
	$condition='';
	
	$season=$_POST['season'];
	$customer=$_POST['customer'];
	$pd=$_POST['pd'];
	
	$condition="WHERE tbl_catalog.season='$season' ";
	
 	if($customer!='All'){
		$condition.="AND tbl_catalog.apex_sales_part like '$customer%'";
	} 
	if($pd!='All'){
		$condition.="AND tbl_catalog.pd='$pd'";
	}

	$title = getcwd().'\\';
		
	 $query="SELECT tbl_catalog_image.file_path, tbl_catalog.catalog_id, tbl_catalog.season, tbl_catalog.customer, tbl_catalog.apex_sales_part
				 FROM   tbl_catalog tbl_catalog INNER JOIN tbl_catalog_image tbl_catalog_image ON tbl_catalog.catalog_id=tbl_catalog_image.catalog_id
				 $condition 
				 ORDER BY tbl_catalog.season, tbl_catalog.customer, tbl_catalog.apex_sales_part, tbl_catalog.catalog_id	";
		
		$filename='catalog'; 
		$daterange=$pd;	
		crystalreport($filename,$query,$title,$daterange);

	
}

?>