<?php

function search_order_id_for_pwd_date_update(){

?>

	<div class="sidebar">

		<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="im_details_search_result" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="im_pwd_date_update_form" />
		<ul>
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
			<li><a href="home.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>
			<li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
		</ul>

	</div>

<div class="main-area">			
	<div class="table-content">
		<div class="container-fluid">
			<div class="row-fluid">
				<div class="span2" style="text-align:right;">
					<div class="widget">
						<div class="widget-title">
							<h4>Search For </br><i>Planned Delivery Date Update For Simulation</i></h4>
						</div>
						<div class="padded">
							
							C. D. Date 	<input class="chkbox" type="checkbox" name="aa" value="aa" > <br/>
							<!--
							P. D. Date 	<input class="chkbox" type="checkbox" name="bb" value="bb" > <br/>
							-->
							PO No. 	 <input class="chkbox"  type="checkbox" name="jj" value="jj"  /> <br/>
							customer <input class="chkbox"  type="checkbox" name="kk" value="kk"  /> <br/>
							Apex Sales Part	<input class="chkbox"  type="checkbox" name="nn" value="nn"  /> <br/>
							Last	<input class="chkbox"  type="checkbox" name="mm" value="mm"  /> <br/>
							<a href="home.php?m=upload_excel_for_simulation">Upload List For Search</a> <br/>
						
						</div>
					</div>				
				</div>
				
		<div class="span10">
			<div class="widget" id="search_option_im">
						<div class="widget-title">
				
							<div class="row-fluid">
							
							<div class="span8">	
								<button type="submit" id="search_btn" name="om_search_option"> Search </button>
							</div>
							<!--
							<div class="span1">
											<span class="label">Order Status</span>
							</div>
							<div class="span1">
											<input type="radio" name="order_status" value="1" checked /> Active
							</div>
							<div class="span1">
							
							<input type="radio" name="order_status" value="0" /> Cancel	
							</div>
							<div class="span1">
											<input type="radio" name="order_status" value="2" /> All
							</div>
							-->
							</div>
				
						</div>
						
				<div class="padded">
					<div class="container-fluid">
						<div class="row-fluid">
								<div class="span4" id="aa">
									<div class="widget">
									<span class="label">Customer Delivery Date</span>
									<table >
										<tr><td >From</td><td> <input type="text" class="datepicker" id="cd_date_from" name="cd_date_from" placeholder="yyyy-mm-dd"/></td></tr>
										<tr><td >To</td><td><input type="text" class="datepicker" id="cd_date_to" name="cd_date_to" placeholder="yyyy-mm-dd" /></td></tr>
									</table>
									</div>
								</div>
								
								<div class="span4" id="bb">
									<div class="widget">
									<span class="label">Planned Delivery Date</span>
									<table >
										<tr><td >From</td><td> <input type="text" class="datepicker" id="pd_date_from" name="pd_date_from" placeholder="yyyy-mm-dd"/></td></tr>
										<tr><td >To</td><td><input type="text" class="datepicker" id="pd_date_to" name="pd_date_to" placeholder="yyyy-mm-dd" /></td></tr>
									</table>
									</div>
								</div>
								
							
							<div class="span4" id="jj">
								<div class="widget">
									<table>
									
									<tr><td ><span class="label">Customer PO No</span><br /></td></td></tr>
											<tr><td> <input type="text" class="" id="cust_po_no" name="cust_po_no" /></td></tr>	
									</table>
								</div>
							</div>
							
							<div class="span4" id="kk">
								<div class="widget">
									<table>
									
									<tr><td ><span class="label">Customer Code </span><br /></td></tr>
									<tr><td>
										
										<select name="cust_code">
											<?php
											$user_id=$_SESSION['SESS_MEMBER_ID'];
											require('admin/connection.php');
												
											//	$sql="SELECT * FROM tbl_customer WHERE IM_responsable in('$user_id') Order by cust_name";
												$sql="SELECT * FROM tbl_customer Order by cust_name";
												
												$rs=odbc_exec($conn_db,$sql);
												if(!$rs)
													{exit("Error in SQL".$rs);}
													
														while (odbc_fetch_row($rs))
														{
															$sl=odbc_result($rs,"sl");
															$cust_code=odbc_result($rs,"cust_code");
															$cust_name=odbc_result($rs,"cust_name");					
															
															echo '<option value="'.$cust_code.'">'.mb_strtoupper($cust_name).'</option>';
														}
											?>
										
										</select>
										<!--
											<input type="text" class="" id="cust_code" name="cust_code" />
										-->
										</td></tr>	
									</table>
								</div>
							</div>
					
							
							<div class="span4" id="nn">
								<div class="widget">
									<table>
									
									<tr><td ><span class="label">Apex Sales Part </span><br /></td></tr>
									<tr><td> <input type="text" class="" id="apex_sales_part" name="apex_sales_part" /></td></tr>	
									
									</table>
								</div>
							</div>
							
							<div class="span4" id="mm">
								<div class="widget">
									<table>
									
									<tr><td ><span class="label">Last </span><br /></td></tr>
									<tr><td> 
										<select type="text" class="" id="last" name="last">
										<?php
										$sql="SELECT distinct [Last] FROM [tbl_article_last] where status=1 order by last";
												
												$rs=odbc_exec($conn_db,$sql);
												if(!$rs)
													{exit("Error in SQL".$rs);}
													
														while (odbc_fetch_row($rs))
														{
															$last=odbc_result($rs,"Last");
															
															echo '<option value="'.$last.'">'.mb_strtoupper($last).'</option>';
														}
										?>
										</select>
									</td></tr>	
									
									</table>
								</div>
							</div>
							
							
						</div>
						
						<div id="search_result" class="search_result">
						</div>
					
						
					</div>					
				</div>
			</div>
			
			
		<div>
	</form>	
<?php
}



function im_pwd_date_update_form(){
?>
<!-- Temporarily stop for check. 
-->

	<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="im_pwd_date_update_form_submit">
		<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
		
		<div class="container-fluid">
		<div class="row-fluid">
			<div class="span12">			
				<div class="widget">
					
					<div class="row-fluid">
					<div class="widget-title">
							<h4 class="alert alert-info">Temporarily Planned Delivery Date Update</h4>
							<div class="span3">	
								<input type="checkbox" id="checkall" checked><label class="label label-info">Check/Uncheck All.</label>
							</div>
							<span class="span6">
								<label class="label label-warning" > New Planned Delivery Date : </label><input type="text" name="cd_date" id="cd_date"  class="input-medium datepicker" required="required"/>
							</span>
								
							<div class="span2">
								<button type="submit" id="pwd_save_btn" class="btn btn-danger btn-xs" name="pwd_save_btn" onclick="return confirm('Are you sure you want to simulate for selected order id?');" > Update Simulation </button>

							</div>
					</div>
				<div class="padded">
					
				<?php

				include('admin/connection.php');
				$user_id= $_SESSION['SESS_MEMBER_ID'];
				/* 
					if ($_SESSION['SESS_PREVELIGE']=="admin" or $_SESSION['SESS_PREVELIGE']=="IM Admin"){
						$sql="SELECT *  FROM [tbl_order] a LEFT JOIN tbl_customer b ON a.cust_code=b.cust_code where a.order_status=1 ";
						}else{
						$sql="SELECT *  FROM [tbl_order] a LEFT JOIN tbl_customer b ON a.cust_code=b.cust_code  WHERE a.order_status=1 AND b.im_responsable='$user_id' ";
						}
				 */		
				$sql="SELECT *  FROM [tbl_order] a LEFT JOIN tbl_customer b ON a.cust_code=b.cust_code 
					  WHERE a.order_id NOT IN(select order_id from temp_tbl_for_pwd_update) AND a.order_status=1 ";
				
				$condition="";
				
				if(isset($_POST['aa'])){
					$cd_date_from= "";
					$cd_date_to= "";
					$cd_date_from= $_POST['cd_date_from'];
					
					$cd_date_to= $_POST['cd_date_to'];
					$condition.=" and a.cd_date between '$cd_date_from' and '$cd_date_to'";
				}
				
				if(isset($_POST['bb'])){
					$pd_date_from= "";
					$pd_date_to= "";
					$pd_date_from= $_POST['pd_date_from'];
					$pd_date_to= $_POST['pd_date_to'];
					$condition.=" and a.pd_date between '$pd_date_from' and '$pd_date_to'";
				}
									
				if(isset($_POST['jj'])){
					$cust_po_no=$_POST['cust_po_no'];
					$condition.=" and a.cust_po_no in('$cust_po_no')";
				}
					
				if(isset($_POST['kk'])){
					$cust_code=$_POST['cust_code'];
					$condition.=" and a.cust_code='$cust_code'";
				}
				
				if(isset($_POST['nn'])){
					if(isset($_POST['apex_sales_part'])){
					 
					$apex_sales_part=$_POST['apex_sales_part'];
					$condition.=" and a.[apex_sales_part]='$apex_sales_part'";
					}
				}
				if(isset($_POST['mm'])){
					if(isset($_POST['last'])){
					 
					$last=$_POST['last'];
					$condition.=" and a.[last]='$last'";
					}
				}
				
			 $sql.=$condition;
				
				$table_name="IM_Search_Result";
				
				$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$sql;

							$rs=odbc_exec($conn_db,$sql);
							if(!$rs)
								{exit("Error in SQL".$rs);}
							
								$count= odbc_num_rows($rs);
						if($count>0){
								echo "<div id='checkboxes'>";
								echo "<table class='table table-condensed' id='order_summary'>";
								echo "<tr><th>Order ID</th>";
								echo "<th>Cust. Name</th>";
								echo "<th>Customer Po.No</th>";
								echo "<th>Apex Artical</th>";
								echo "<th>Last</th>";
								echo "<th>Shop Order No</th>";
								echo "<th>Order Type</th>";
								echo "<th class='alert-info'>CD Date</th>";
								echo "<th>Quantity</th><tr>";
								$i=0;
								while (odbc_fetch_array($rs)){
								
								$sl=odbc_result($rs,"sl");
								$order_id=odbc_result($rs,"order_id");
								$apex_code=odbc_result($rs,"apex_code");
								$cust_code=odbc_result($rs,"cust_code");
								$cust_name=odbc_result($rs,"cust_name");
								$cust_po_no=odbc_result($rs,"cust_po_no");
								$po_ref_no=odbc_result($rs,"po_ref_no");
								$order_receive_date=odbc_result($rs,"order_receive_date");
								$cd_date=odbc_result($rs,"cd_date");
								$pd_date=odbc_result($rs,"pd_date");
								$cwd_date=odbc_result($rs,"cwd_date");
								$shop_order_no=odbc_result($rs,"shop_order_no");
								$work_status=odbc_result($rs,"work_status");
								$confirm_status=odbc_result($rs,"confirm_status");
								$order_type=odbc_result($rs,"order_type");
								$Priority=odbc_result($rs,"Priority");
								$cust_item_no=odbc_result($rs,"cust_item_no");
								$apex_sales_part=odbc_result($rs,"apex_sales_part");
								$old_apex_aritcle=odbc_result($rs,"old_apex_aritcle");
								$last=odbc_result($rs,"last");
								
								$upper_leather_1=odbc_result($rs,"upper_leather_1");
								$upper_leather_2=odbc_result($rs,"upper_leather_2");
								$lining=odbc_result($rs,"lining");
								$outsole_article=odbc_result($rs,"outsole_article");
								$socks=odbc_result($rs,"socks");
								$pre_shop_order_ref=odbc_result($rs,"pre_shop_order_ref");
								$currency=odbc_result($rs,"currency");
								$totalqty=odbc_result($rs,"totalqty");
								$price=odbc_result($rs,"price");
								$update_status=odbc_result($rs,"update_status");
								$PI_no=odbc_result($rs,"PI_no");
							
							echo "<tr>";
								
								echo "<td><input type='checkbox' name='checkbox[]' value='".$i."' Checked ></input>";
								echo "<input type='hidden' name='order_id".$i."' class='input-small' value='".$order_id."'></input>".$order_id."</td>";
								echo "<td>".$apex_code."</td>
									<td>".$cust_po_no."</td>
									<td>".$apex_sales_part."</td>
									<td>".$last."</td>
									<td>".$shop_order_no."</td>
									<td>".$order_type."</td>
									<td class='info'><input type='hidden' name='pre_pwd_date".$i."' value='". date('Y-m-d', strtotime($cd_date))."'>". date('Y-m-d', strtotime($cd_date))."</td>
									<td>".$totalqty."</td>";
							echo "</tr>";
									$i++;
										}
										echo "</div>";
										echo "</table>";
										echo "</div>";
							}else{
								echo "Sorry, there is no result found..";
							}
							
									?>

									
									</div>
								</div>
							</div>
					</div>
				</div>

				</form>
			
<?php

}


/* UPLOAD FOR SIMULATION START*/


function upload_excel_for_simulation(){
	
?>	

<style>
.btn-file {
  position: relative;
  overflow: hidden;
}
.btn-file input[type=file] {
  position: absolute;
  top: 0;
  right: 0;
  min-width: 100%;
  min-height: 100%;
  font-size: 100px;
  text-align: right;
  filter: alpha(opacity=0);
  opacity: 0;
  background: red;
  cursor: inherit;
  display: block;
}
input[readonly] {
  background-color: white !important;
  cursor: text !important;
}
</style>

<script>
$(document).on('change', '.btn-file :file', function() {
  var input = $(this),
      numFiles = input.get(0).files ? input.get(0).files.length : 1,
      label = input.val().replace(/\\/g, '/').replace(/.*\//, '');
  input.trigger('fileselect', [numFiles, label]);
});

$(document).ready( function() {
    $('.btn-file :file').on('fileselect', function(event, numFiles, label) {
        
        var input = $(this).parents('.input-group').find(':text'),
            log = numFiles > 1 ? numFiles + ' files selected' : label;
        
        if( input.length ) {
            input.val(log);
        } else {
            if( log ) alert(log);
        }
        
    });
});
</script>

	<div class="sidebar">
		<ul>
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li><a href="home.php?m=sample_search_pd"><img alt="" src="images/search.png" title="Search"></a></li>
			<li>
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
			</li>
		</ul>
	</div>

<div class="main-area">

	<div class="table-content">
<div class="row">
<div class="panel panel-default span6">
	<div class="panel-heading">
	<h3><i class="fa fa-file"></i> Upload file for Simulation list.</h3>
	</div>
	<div class="panel-body">
	<form enctype="multipart/form-data" method="post" role="form" action="home.php">
		<input type="hidden" name="sql" value="uploaded_excel_daata_for_simulation">
		
		<h4>Choose File</h4>
            <div class="input-group box-shadow">
                <span class="input-group-btn">
                    <span class="btn btn-default btn-file">
                        Browse&hellip; <input type="file" name="file" id="file" required="required">
                    </span>
                </span>
                <input type="text" class="form-control" readonly>
            </div>
           
        </div>
		<button type="submit" class="btn btn-default" name="Import" value="Import">Upload</button>
	</form>
	</div>
	<div class="panel panel-warning span6">
		<div class="panel-heading">
		<a href="Format/order_upload_for_simulaton.xlsx"><h3><i class="fa fa-file-excel-o"></i> Download File Format</h3></a>
		<!--
		<input type="button" onclick="tableToExcel('upload_file_format_pd', 'Upload File Format')" value="Export to Excel">
		-->
	</div>
	<div class="panel-body">
		<div calss="alert alert-warning">
			<span class="label label-info"> <strong><i> Note :</i></strong></span> Please download the system format file. Set your data in this file as per following format and upload it. 

			<span class="label label-warning"> <strong><i> Otherwise it will show error!!</i></strong></span>
		</div>
		<table class="table table-bordered table-condensed" id="upload_file_format_pd">
			<thead>
				<tr>
					<td>order_id</td>
					<td>shop_order_no</td>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td>5001</td>
					<td>SS15-26/2</td>
				</tr>
				
			</tbody>
		</table>
	</div>
	</div>
</div>
</div>
<?php


}



/* UPLOAD FOR SIMULATION  END*/

function uploaded_excel_daata_for_simulation(){
	
	
if(isset($_POST['Import'])){

$filename=$_FILES["file"]["tmp_name"];

require_once 'Classes/PHPExcel.php';

	$cacheMethod = PHPExcel_CachedObjectStorageFactory::cache_to_sqlite3;  /* here i added */
	$cacheEnabled = PHPExcel_Settings::setCacheStorageMethod($cacheMethod);
	if (!$cacheEnabled)
	{
		echo "### WARNING - Sqlite3 not enabled ###" . PHP_EOL;
	}
	$objPHPExcel = new PHPExcel();
	$inputFileType = PHPExcel_IOFactory::identify($filename);
	$objReader = PHPExcel_IOFactory::createReader($inputFileType);  
	$objReader->setReadDataOnly(true);

	/**  Load $inputFileName to a PHPExcel Object  **/  
	$objPHPExcel = $objReader->load($filename);
	$total_sheets=$objPHPExcel->getSheetCount(); 
	$allSheetName=$objPHPExcel->getSheetNames(); 
	$objWorksheet = $objPHPExcel->setActiveSheetIndex(0); 
	$highestRow = $objWorksheet->getHighestRow(); 
	$highestColumn = $objWorksheet->getHighestColumn();  
	$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);

	$order_id='';
	
	for ($row = 1; $row <= $highestRow;++$row) 
	{  
/* 		for ($col = 0; $col <$highestColumnIndex;++$col)
		{  
			$value=$objWorksheet->getCellByColumnAndRow($col, $row)->getValue();  

				  $arraydata[$row-1][$col]=$value; 
		}
 */		
		if($row>1){
			$val=$objWorksheet->getCellByColumnAndRow(0, $row)->getValue();  
			$order_id.=$val.", ";
		}
			
	}
 $order_id=rtrim($order_id,", ");

?>

	<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="im_pwd_date_update_form_submit">
		<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
		
		<div class="container-fluid">
		<div class="row-fluid">
			<div class="span12">			
				<div class="widget">
					
					<div class="row-fluid">
					<div class="widget-title">
							<h4 class="alert alert-info">Temporarily Planned Delivery Date Update</h4>
							<div class="span3">	
								<input type="checkbox" id="checkall" checked><label class="label label-info">Check/Uncheck All.</label>
							</div>
							<span class="span6">
								<label class="label label-warning" > New Planned Delivery Date : </label><input type="text" name="cd_date"  class="input-medium datepicker" required="required"/>
							</span>
								
							<div class="span2">
								<button type="submit" id="pwd_save_btn" class="btn btn-danger btn-xs" name="pwd_save_btn" onclick="return confirm('Are you sure you want to simulate for selected order id?');" > Update Simulation </button>

							</div>
					</div>
				<div class="padded">
					
				<?php

				include('admin/connection.php');
				$user_id= $_SESSION['SESS_MEMBER_ID'];

				$sql="SELECT *  FROM [tbl_order] a LEFT JOIN tbl_customer b ON a.cust_code=b.cust_code 
					  WHERE a.order_id NOT IN(select order_id from temp_tbl_for_pwd_update) AND a.order_status=1 AND a.order_id in($order_id) ";
				
				$table_name="IM_Search_Result";
				
				$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$sql;

							$rs=odbc_exec($conn_db,$sql);
							if(!$rs)
								{exit("Error in SQL".$rs);}
							
								$count= odbc_num_rows($rs);
						if($count>0){
								echo "<div id='checkboxes'>";
								echo "<table class='table table-condensed' id='order_summary'>";
								echo "<tr><th>Order ID</th>";
								echo "<th>Cust. Name</th>";
								echo "<th>Customer Po.No</th>";
								echo "<th>Apex Artical</th>";
								echo "<th>Last</th>";
								echo "<th>Shop Order No</th>";
								echo "<th>Order Type</th>";
								echo "<th class='alert-info'>CD Date</th>";
								echo "<th>Quantity</th><tr>";
								$i=0;
								while (odbc_fetch_array($rs)){
								
								$sl=odbc_result($rs,"sl");
								$order_id=odbc_result($rs,"order_id");
								$apex_code=odbc_result($rs,"apex_code");
								$cust_code=odbc_result($rs,"cust_code");
								$cust_name=odbc_result($rs,"cust_name");
								$cust_po_no=odbc_result($rs,"cust_po_no");
								$po_ref_no=odbc_result($rs,"po_ref_no");
								$order_receive_date=odbc_result($rs,"order_receive_date");
								$cd_date=odbc_result($rs,"cd_date");
								$pd_date=odbc_result($rs,"pd_date");
								$cwd_date=odbc_result($rs,"cwd_date");
								$shop_order_no=odbc_result($rs,"shop_order_no");
								$work_status=odbc_result($rs,"work_status");
								$confirm_status=odbc_result($rs,"confirm_status");
								$order_type=odbc_result($rs,"order_type");
								$Priority=odbc_result($rs,"Priority");
								$cust_item_no=odbc_result($rs,"cust_item_no");
								$apex_sales_part=odbc_result($rs,"apex_sales_part");
								$old_apex_aritcle=odbc_result($rs,"old_apex_aritcle");
								$last=odbc_result($rs,"last");
								
								$upper_leather_1=odbc_result($rs,"upper_leather_1");
								$upper_leather_2=odbc_result($rs,"upper_leather_2");
								$lining=odbc_result($rs,"lining");
								$outsole_article=odbc_result($rs,"outsole_article");
								$socks=odbc_result($rs,"socks");
								$pre_shop_order_ref=odbc_result($rs,"pre_shop_order_ref");
								$currency=odbc_result($rs,"currency");
								$totalqty=odbc_result($rs,"totalqty");
								$price=odbc_result($rs,"price");
								$update_status=odbc_result($rs,"update_status");
								$PI_no=odbc_result($rs,"PI_no");
							
							echo "<tr>";
								
								echo "<td><input type='checkbox' name='checkbox[]' value='".$i."' Checked ></input>";
								echo "<input type='hidden' name='order_id".$i."' class='input-small' value='".$order_id."'></input>".$order_id."</td>";
								echo "<td>".$apex_code."</td>
									<td>".$cust_po_no."</td>
									<td>".$apex_sales_part."</td>
									<td>".$last."</td>
									<td>".$shop_order_no."</td>
									<td>".$order_type."</td>
									<td class='info'><input type='hidden' name='pre_pwd_date".$i."' value='". date('Y-m-d', strtotime($cd_date))."'>". date('Y-m-d', strtotime($cd_date))."</td>
									<td>".$totalqty."</td>";
							echo "</tr>";
									$i++;
										}
										echo "</div>";
										echo "</table>";
										echo "</div>";
							}else{
								echo "<h4>Sorry, Maybe your uploaded list is <strong>wrong </strong> or <strong>already simulated</strong>. </h4>";
							}
							
									?>

									
									</div>
								</div>
							</div>
					</div>
				</div>

				</form>
			
<?php
	}
		

}







function im_pwd_date_update_form_submit(){

	require('admin/connection.php');
		$Return = odbc_autocommit($conn_db, FALSE);

		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];
		$complete_id='';
		
		$cd_date= $_POST['cd_date'];
		
		$update_date= date('Y-m-d H:i:s');
		foreach($_POST['checkbox'] as $i)
		{
			
			$order_id				=clean($_POST['order_id'.$i]);
			$user_id				= $_SESSION["SESS_MEMBER_ID"];
			$entry_date				= date('Y-m-d H:i:s');	
			$complete_id.=','.$order_id;
			 		
		}
		$order_id=substr($complete_id,1);
		/* 
		Insert into temp table 
		 */
		
		
	$SQL="	INSERT INTO [temp_tbl_for_pwd_update]
           ([order_id],[cust_code],[cust_name],[cust_po_no],[po_ref_no],[order_receive_date]
		   ,[cd_date]
           ,[pwd_date_pre]
		   ,[cwd_date],[shop_order_no],[work_status],[confirm_status]
           ,[order_type],[Priority],[cust_item_no],[apex_sales_part],[old_apex_aritcle]
           ,[last],[upper_leather_1],[upper_leather_2],[upper_leather_3],[upper_leather_4],[upper_leather_5]
           ,[socks],[lining],[lining2],[outsole_article],[pre_shop_order_ref],[apex_code],[PI_no],[agent_responsible]
           ,[im_status],[order_status],[totalqty],[price]
           ,[currency],[update_status],[remarks],[user_id]
           ,[entry_date],[rd_date],[rd_sys_update]
           ,[update_date])
     SELECT 
			[order_id],[cust_code],[cust_name],[cust_po_no],[po_ref_no],[order_receive_date]
		   ,[cd_date]
           ,[cd_date]
		   ,[cwd_date],[shop_order_no],[work_status],[confirm_status]
           ,[order_type],[Priority],[cust_item_no],[apex_sales_part],[old_apex_aritcle]
           ,[last],[upper_leather_1],[upper_leather_2],[upper_leather_3],[upper_leather_4],[upper_leather_5]
           ,[socks],[lining],[lining2],[outsole_article],[pre_shop_order_ref],[apex_code],[PI_no],[agent_responsible]
           ,[im_status],[order_status],[totalqty],[price]
           ,[currency],[update_status],[remarks],[user_id]
           ,[entry_date],[rd_date],[rd_sys_update]
           ,[update_date]
		   FROM tbl_order
		   WHERE order_id in($order_id)";

		odbc_exec($conn_db,$SQL);
		/* tbl_order update for IM */
		

		$SQL="UPDATE temp_tbl_for_pwd_update SET cd_date='$cd_date' where order_id in($order_id)";
		odbc_exec($conn_db,$SQL);

	
		if (!odbc_error()){
		odbc_commit($conn_db);
		
			?>
			<script language="javascript">
			
			$(function(){
				alert("CD Date update Successfully Complete.");
			});
			</script>
			
			<?php
			
		
		}else
		{
		see_error:
			odbc_rollback($conn_db);
			echo '<script language="javascript">alert("Operation Fail");	</script>';
		}
		odbc_close($conn_db);


}

function fnc_update_in_simulation (){
	?>
	
<div class="sidebar">

<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="order_form" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
<input type="hidden" name="sql" value="simulation_update_sql" >
	<ul>
				<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				<button type="submit" id="submit" value="Save">
					<li><a  id="save"><img alt="" src="images/save.png" title="Save"></a></li>
				</button>
				<li>
				<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
				</li>
			</ul>

		</div>

<div class="main-area">
	
		<div class="table-content">
		<div class="headerbar">
		<div style="padding:1px;">
	<h4>Update in Simulation</h4>
	</div>
	
		</div>		
		
				<input type="hidden" name="action" value="Save">
				<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
		
		<div class="navbar-inner">
	<?php
		
	require('admin/connection.php');
		$Return = odbc_autocommit($conn_db, FALSE);
		$i=1;
		
		$SQL="select * from temp_tbl_for_pwd_update order by cd_date,order_id";
		$rs=odbc_exec($conn_db,$SQL);
		
			echo "<div id='checkboxes'>";
				echo "<table class='table table-condensed' id='order_summary'>";
				echo "<tr><th>Order ID</th>";
				echo "<th>Cust. Name</th>";
				echo "<th>Customer Po.No</th>";
				echo "<th>Apex Artical</th>";
				echo "<th>Last</th>";
				echo "<th>Shop Order No</th>";
				echo "<th>Order Type</th>";
				echo "<th>CD Date</th>";
				echo "<th class='alert-info'>Simulation Date</th>";
				echo "<th>Quantity</th><tr>";
			
					while(odbc_fetch_row($rs)){
					$sl=odbc_result($rs,"sl");
					$order_id=odbc_result($rs,"order_id");
					$apex_code=odbc_result($rs,"apex_code");
					$cust_po_no=odbc_result($rs,"cust_po_no");
					$po_ref_no=odbc_result($rs,"po_ref_no");
					$order_receive_date=odbc_result($rs,"order_receive_date");
					$cd_date=odbc_result($rs,"cd_date");
					$pwd_date_pre=odbc_result($rs,"pwd_date_pre");
					$cwd_date=odbc_result($rs,"cwd_date");
					$shop_order_no=odbc_result($rs,"shop_order_no");
					$work_status=odbc_result($rs,"work_status");
					$confirm_status=odbc_result($rs,"confirm_status");
					$order_type=odbc_result($rs,"order_type");
					$cust_item_no=odbc_result($rs,"cust_item_no");
					$apex_sales_part=odbc_result($rs,"apex_sales_part");
					$old_apex_aritcle=odbc_result($rs,"old_apex_aritcle");
					$last=odbc_result($rs,"last");
					
					$currency=odbc_result($rs,"currency");
					$totalqty=odbc_result($rs,"totalqty");
					$price=odbc_result($rs,"price");
							
							echo "<tr>";
								
								echo "<td><input type='hidden' name='order_id[]' class='input-small' value='".$order_id."'></input>".$order_id."</td>";
								echo "<td>".$apex_code."</td>
									<td>".$cust_po_no."</td>
									<td>".$apex_sales_part."</td>
									<td>".$last."</td>
									<td>".$shop_order_no."</td>
									<td>".$order_type."</td>
									<td>".date('Y-m-d', strtotime($pwd_date_pre))."</td>
									<td class='info'><input type='text' class='input-small calender' name='cd_date[]' id='cd_date".$i."' value='". date('Y-m-d', strtotime($cd_date))."'></td>
									<td>".$totalqty."</td>";
								echo "</tr>";
									$i++;
										}
								echo "</div>";
								echo "</table>";
								echo "</div>";

		echo '</form>';


}

function simulation_update_sql(){


require('admin/connection.php');

	 $user_id=$_SESSION['SESS_MEMBER_ID'];	

	if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];
	

$Return = odbc_autocommit($conn_db, FALSE);
$complete_id='';

		foreach($_POST['order_id'] as $i=>$order_id)
		{
			//echo $i;
			
			$order_id= clean($order_id);
			
			
						
			
			$cd_date= clean($_POST["cd_date"][$i]);
			$cd_date=date("Y-m-d",strtotime($cd_date));
		
			$SQL="UPDATE temp_tbl_for_pwd_update SET cd_date='$cd_date' WHERE order_id=$order_id";
			odbc_exec($conn_db,$SQL);
			
			$complete_id.=','.$order_id;
		}
		
		if (!odbc_error()){
		odbc_commit($conn_db);
		
			?><script language="javascript"> alert("Simulated Data update successfully.");</script>
			<?php
			
		}else
		{
		see_error:
			odbc_rollback($conn_db);
			echo '<script language="javascript">alert("Operation Fail");	</script>';
		}
		odbc_close($conn_db);

}


function remove_from_simulation(){
?>

<div class="sidebar">

<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
<input type="hidden" name="sql" value="remove_from_simulation_sql" >
			<ul>
				<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				<li>
				<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
				</li>
			</ul>

		</div>

<div class="main-area">
	
		<div class="table-content">
		<div class="headerbar">
		<div style="padding:1px;">
		
	</div>
	
		</div>

		<div class="alert alert-danger"><h3>Check for remove from temp table</h3></div>	
		<div class="span2 label label-warning">	
			<input type="checkbox" id="checkall" checked>Check/Uncheck All.
		</div>
							
		<button type="submit" class="btn btn-danger"> Remove </button>
				<input type="hidden" name="action" value="Save">
				<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
		
		<div class="navbar-inner">
	
	<?php
		
	require('admin/connection.php');
		$Return = odbc_autocommit($conn_db, FALSE);
		$i=1;
		
		$SQL="select * from temp_tbl_for_pwd_update order by cd_date,order_id";
		$rs=odbc_exec($conn_db,$SQL);
		
			echo "<div id='checkboxes'>";
				echo "<table class='table table-condensed' id='order_summary'>";
				echo "<tr><th>Order ID</th>";
				echo "<th>Cust. Name</th>";
				echo "<th>Cust PO No</th>";
				echo "<th>Apex Artical</th>";
				echo "<th>Last</th>";
				echo "<th>Shop Order No</th>";
				echo "<th>Order Type</th>";
				echo "<th>CD Date</th>";
				echo "<th class='alert-info'>Simulation Date</th>";
				echo "<th>Quantity</th><tr>";
			
					while(odbc_fetch_row($rs)){
					$sl=odbc_result($rs,"sl");
					$order_id=odbc_result($rs,"order_id");
					$apex_code=odbc_result($rs,"apex_code");
					$cust_po_no=odbc_result($rs,"cust_po_no");
					$po_ref_no=odbc_result($rs,"po_ref_no");
					$order_receive_date=odbc_result($rs,"order_receive_date");
					$cd_date=odbc_result($rs,"cd_date");
					$pwd_date_pre=odbc_result($rs,"pwd_date_pre");
					$cwd_date=odbc_result($rs,"cwd_date");
					$shop_order_no=odbc_result($rs,"shop_order_no");
					$work_status=odbc_result($rs,"work_status");
					$confirm_status=odbc_result($rs,"confirm_status");
					$order_type=odbc_result($rs,"order_type");
					$cust_item_no=odbc_result($rs,"cust_item_no");
					$apex_sales_part=odbc_result($rs,"apex_sales_part");
					$old_apex_aritcle=odbc_result($rs,"old_apex_aritcle");
					$last=odbc_result($rs,"last");
					
					$currency=odbc_result($rs,"currency");
					$totalqty=odbc_result($rs,"totalqty");
					$price=odbc_result($rs,"price");
							
							echo "<tr>";
							echo "<td><input type='checkbox' name='checkbox[]' value='".$i."' Checked ></input>";
								echo "<input type='hidden' name='order_id".$i."' class='input-small' value='".$order_id."'></input>".$order_id."</td>
									<td>".$apex_code."</td>
									<td>".$cust_po_no."</td>
									<td>".$apex_sales_part."</td>
									<td>".$last."</td>
									<td>".$shop_order_no."</td>
									<td>".$order_type."</td>
									<td>".date('Y-m-d', strtotime($pwd_date_pre))."</td>
									<td class='info'>". date('Y-m-d', strtotime($cd_date))."</td>
									<td>".$totalqty."</td>";
								echo "</tr>";
									$i++;
										}
								echo "</div>";
								echo "</table>";
								echo "</div>";

		echo '</form>';

}

function remove_from_simulation_sql(){


require('admin/connection.php');

	 $user_id=$_SESSION['SESS_MEMBER_ID'];	

	if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
	endif;
	
	$_SESSION['prevFormID'] = $_POST['user_from_id'];
	
	$Return = odbc_autocommit($conn_db, FALSE);

	$complete_id='';
	$order_id='';

	foreach($_POST['checkbox'] as $i)
			{
				$order_id=clean($_POST['order_id'.$i]);
				$complete_id.=','.$order_id;
						
			}
			$order_id=substr($complete_id,1);
			
			$SQL="Delete from temp_tbl_for_pwd_update WHERE order_id in($order_id)";
			odbc_exec($conn_db,$SQL);
				
			
	if (!odbc_error()){
		odbc_commit($conn_db);
			?><script language="javascript"> alert("Removed successfully.");</script>
			<?php			
		}else
		{
		see_error:
			odbc_rollback($conn_db);
			echo '<script language="javascript">alert("Operation Fail");	</script>';
		}
		odbc_close($conn_db);

}

function clear_pwd_temp_table(){

	
	require('admin/connection.php');
		$Return = odbc_autocommit($conn_db, FALSE);

		
		$SQL="Delete from temp_tbl_for_pwd_update";
		odbc_exec($conn_db,$SQL);

	
		if (!odbc_error()){
		odbc_commit($conn_db);
		
			?>
			<script language="javascript">
			
			$(function(){
				alert("Simulated Data removed successfully.");
			});
			</script>
			
			<?php
			
		
		}else
		{
		see_error:
			odbc_rollback($conn_db);
			echo '<script language="javascript">alert("Operation Fail");	</script>';
		}
		odbc_close($conn_db);


}


?>

<script type="text/javascript">
            $(document).ready(function(){
                 $("#checkall").click(function(){
                       $("#checkboxes").find(":checkbox").attr("checked",this.checked);
                 });
				 

			$('.calender').on('focus',function() {
					var cale="#"+$(this).attr('id');
					
					$(cale).datepicker({
                    format: "yyyy-mm-dd"
						}).on('changeDate', function(ev) {
							 $(cale)[0].focus();
							  $(this).datepicker("hide");
						});  
            					
				
					$(cale).keypress(function(event){
						if(event.keyCode == 9 || event.keyCode==13)
						  $(cale).datepicker('hide');
						});	
				
					
			});
			
			$('button[name="remove_levels"]').on('click', function(e){
				var $form=$(this).closest('form'); 
				e.preventDefault();
				$('#confirm').modal({ backdrop: 'static', keyboard: false })
					.one('click', '#delete', function() {
						$form.trigger('submit'); // submit the form
					});
			});
			
            });
</script>
