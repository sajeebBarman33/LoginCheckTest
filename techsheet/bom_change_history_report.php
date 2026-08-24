<?php

function bom_change_search(){
	
	?>

		<form method="POST" action="reports.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="bom_change_search_submit">
		<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
		
	<div class="sidebar">
		<ul>
			
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
			<li><a href="home.php?m=om_search"><img alt="" src="images/search.png" title="Search"></a></li>
			
			<li>
			
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
			</li>
		</ul>

	</div>

<div class="main-area">
		
	<div class="table-content">
		
		<div class="container-fluid">
		<div class="row-fluid">
			<div class="span3">
				
				<div class="widget">
					<div class="widget-title">
						<strong> BOM Change Search </strong><button type="submit" class="btn pull-right">Search</button>
					</div>
			
					<div class="padded">
						<label for="change_date">MODIFICTION DATE</label>
						<input type="text" name="date_from" id="change_date_from" class="input-small  datepicker">
						<input type="text" name="date_to" id="change_date_to"  class="input-small datepicker">

						<label for="shop_order"> BOM NO</label>
						<input type="text" name="bom_no" class="form-control" id="shop_order">

						<label for="shop_order"> APEX SALES PART</label>
						<input type="text" name="apex_sales_part" class="form-control" id="shop_order">
						
						<label for="shop_order"> PART NO</label>
						<input type="text" name="MATERIAL" class="form-control" id="shop_order">
						
												
						<label for="shop_order"> SHOP ORDER NO</label>
						<input type="text" name="shop_order_no" class="form-control" id="shop_order">

					</div>
				</div>
			</div>



		</form>

	<?php
}



function bom_change_search_submit(){
	include("admin/connection.php");
?>
<script type="text/javascript">
    $(document).ready(function() {
        $(this).attr("title", "BOM Changes History");
    });
</script>

<div class="span9">
				
				<div class="widget">
					<div class="widget-title">
						<strong><a class="btn" href="write_excel.php" target="_Blank"><i class="fa fa-file-excel-o"></i> </a> </strong>
					</div>
			
					<div class="padded">
						<div class="table-responsive" style="overflow-y: auto;">
				<?php


						$user_id=$_SESSION["SESS_MEMBER_ID"];
						$shop_order_no=$_POST["shop_order_no"];

						$condition="";

						if($shop_order_no!=""){
							$condition.=" AND o.shop_order_no='$shop_order_no'";
						}


						$bom_no=$_POST["bom_no"];

						if($bom_no!=""){
							$condition.=" AND s.bom_no='$bom_no'";
						}

						$apex_sales_part=$_POST["apex_sales_part"];

						if($apex_sales_part!=""){
							$condition.=" AND b.apex_sales_part='$apex_sales_part'";
						}

						$MATERIAL=$_POST["MATERIAL"];

						if($MATERIAL!=""){
							$condition.=" AND ( MATERIAL_OLD='$apex_sales_part' OR  MATERIAL_NEW='$apex_sales_part')";
						}

						$from=$_POST["date_from"];
						$to=$_POST["date_to"];

						if($from!="" && $to){
							$condition.=" AND cast (b.changedate as date) BETWEEN '$from' AND '$to' ";
						}

					
						$q=" SELECT s.bom_no
							  ,cast (b.changedate as date) change_date
							  ,cast (b.changedate as time(0)) change_time
							  , o.shop_order_no, s.apex_sales_part, o.totalqty
							  ,[ELEMENT]
						      ,[MATERIAL_OLD]
						      ,[MATERIAL_NEW]
						      ,[UOM_OLD]
						      ,[UOM_NEW]
						      ,convert(nvarchar(10), round(isnull([QUANTITY_OLD],0),5)) QUANTITY_OLD
						      ,convert(nvarchar(10), round(isnull([QUANTITY_NEW],0),5)) QUANTITY_NEW
						      ,[position_OLD]
						      ,[position_NEW]
						      ,[finish_type_OLD]
						      ,[finish_type_NEW]
						      ,[stampa_code_OLD]
						      ,[stampa_code_NEW]
						      ,[OP_NO_OLD]
						      ,[OP_NO_NEW]
						      ,[grade_OLD]
						      ,[grade_NEW]
						 from
						 tbl_order o,
						 tbl_sample_info s,
						 tbl_BOM_CHANGES b
						WHERE 
						o.sample_order_no=s.sample_order_no 
						AND s.bom_no=b.bom_no  $condition  ORDER BY bom_no, changedate desc";

						$r=odbc_exec($conn_db, $q);

						$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$q;
						$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']='bom_changes_'.date("Y_m_D_H_i_s");
						
					echo	ODBCToHTMLTable($r,' class="table table-bordered table-condensed" id="datatable-3"',"");


	echo'</div>
		</div>
	</div>
</div>';
}
?>