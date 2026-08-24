<?php
function qc_dtls_query_form() {
?>

	<div class="sidebar">

		<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="qc_dtls_query_form" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="qc_dtls_query_form_result" />

		<ul>
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
			<li><a href="home.php?m=qc_dtls_query_form"><img alt="" src="images/search.png" title="Search"></a></li>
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
							<h4>Search Area</h4>
						</div>
						<div class="padded">
							
							SEASON 	<input class="chkbox" type="checkbox" name="aa" value="aa" > <br/>
							CUSTOMER <input class="chkbox"  type="checkbox" name="bb" value="bb"  /> <br/>
							SHOP ORDER NO <input class="chkbox" type="checkbox" name="cc" value="cc"  /> <br/>
							APEX SALES PART<input class="chkbox"  type="checkbox" name="dd" value="dd"  /> <br/>
							LAST <input class="chkbox"  type="checkbox" name="ee" value="ee"/> <br/>
							UPPER <input class="chkbox"  type="checkbox" name="ff" value="ff"  /> <br/>
							<hr />
							DEFECT GROUP<input class="chkbox"  type="checkbox" name="gg" value="gg"  /> <br/>
							DEFECT <input class="chkbox"  type="checkbox" name="hh" value="hh"  /> <br/>
							EXPLANATION <input class="chkbox"  type="checkbox" name="ii" value="ii"  /> <br/>
							
						</div>
					</div>
				
				</div>
				
		<div class="span10">
			<div class="widget" id="search_option_im" style="display:none;">
						<div class="widget-title">
				
							<div class="row-fluid">
							
							<div class="span2">	
								<button type="submit" id="search_btn" class="btn btn-primary" name="om_search_option"><span><i class="fa fa-search"></i> Search </button>
							</div>
							
							</div>
							<div class="span1">
								<input type="checkbox" name="cn"> With CN Info 
							</div>
							<div class="span2">
								Request Status
							</div>
							<div class="span2">
								<input type="radio" name="qc_status" value="1"  /><span class="label">Before Feedback</span>
							</div>
							<div class="span2">
								<input type="radio" name="qc_status" value="2" /> <span class="label">After Feedback</span>	
							</div>
							<div class="span2">
								<input type="radio" name="qc_status" value="3" /> <span class="label">Complete</span>	
							</div>
							<div class="span1">
								<input type="radio" name="qc_status" value="0" checked /><span class="label"> All</span>
							</div>
							
						</div>
						
				<div class="padded">
					<div class="container-fluid">
					
						<div class="row-fluid">
							
								<div class="span4" id="aa">
									<div class="widget">
										<div class="widget-title">
											<strong>SEASON</strong>
										</div>
										<div class="padded">
										<?php
											require('admin/connection.php');
											$SQL="SELECT distinct(SUBSTRING(qc_req_code,1,4)) as season from tbl_qc_request";
											$rs_season=odbc_exec($conn_db,$SQL);
											echo '<SELECT style="width:100%" name="season" id="season">';
											while(odbc_fetch_row($rs_season)){
												echo '<OPTION VALUE="'.odbc_result($rs_season,'season').'">'.odbc_result($rs_season,'season').'</OPTION>';
											}
											echo '</SELECT>';
											
										?>
										</div>
									</div>
								</div>
								
								<div class="span4"  id="bb"> 
									<div class="widget">
										<div class="widget-title">
											<strong>CUSTOMER</strong>
										</div>
										<div class="padded">
										
										<?php
											require('admin/connection.php');
											$SQL="SELECT cust_code, cust_name from view_qc_request_details GROUP BY cust_code, cust_name";
											$rs_season=odbc_exec($conn_db,$SQL);
											echo '<SELECT style="width:100%" name="cust_code" id="customer">';
											while(odbc_fetch_row($rs_season)){
												echo '<OPTION VALUE="'.odbc_result($rs_season,'cust_code').'">'.odbc_result($rs_season,'cust_name').'</OPTION>';
											}
											echo '</SELECT>';
											
										?>
										
										</div>
									</div>
								</div>
								
								
								<div class="span4" id="cc">
									<div class="widget">
										<div class="widget-title">
											<strong>SHOP ORDER NO</strong>
										</div>
										<div class="padded">
											<input type="text" name="shop_order_no" style="width:100%"/>
										
										</div>
									</div>
								</div>
								
							<div class="span4"  id="dd"> 
									<div class="widget">
										<div class="widget-title">
											<strong>APEX SALES PART</strong>
										</div>
										<div class="padded">
										
										<?php
											require('admin/connection.php');
											$SQL="SELECT apex_sales_part from view_qc_request_details GROUP BY apex_sales_part";
											$rs_season=odbc_exec($conn_db,$SQL);
											echo '<SELECT style="width:100%" name="apex_sales_part" id="apex_sales_part_qc">';
											while(odbc_fetch_row($rs_season)){
												echo '<OPTION VALUE="'.odbc_result($rs_season,'apex_sales_part').'">'.odbc_result($rs_season,'apex_sales_part').'</OPTION>';
											}
											echo '</SELECT>';
											
										?>
										
										</div>
									</div>
								</div>
								
								<div class="span4"  id="ee"> 
									<div class="widget">
										<div class="widget-title">
											<strong>LAST</strong>
										</div>
										<div class="padded">
										
										<?php
											require('admin/connection.php');
											$SQL="SELECT last from view_qc_request_details GROUP BY last";
											$rs_season=odbc_exec($conn_db,$SQL);
											echo '<SELECT style="width:100%" name="last" id="last">';
											while(odbc_fetch_row($rs_season)){
												echo '<OPTION VALUE="'.odbc_result($rs_season,'last').'">'.odbc_result($rs_season,'last').'</OPTION>';
											}
											echo '</SELECT>';
											
										?>
										
										
										</div>
									</div>
								</div>
								
								<div class="span4"  id="ff"> 
									<div class="widget">
										<div class="widget-title">
											<strong>UPPER</strong>
										</div>
										<div class="padded">
											<input type="text" name="uppder" style="width:100%"  />
										
										
										</div>
									</div>
								</div>
								
								<div class="span4"  id="gg"> 
									<div class="widget">
										<div class="widget-title">
											<strong>DEFECT GROUP</strong>
										</div>
										<div class="padded">
										
										<?php
											require('admin/connection.php');
											$SQL="SELECT [defect_group]  ,[group_desc] from view_qc_request_details GROUP BY [defect_group] ,[group_desc]";
											$rs_season=odbc_exec($conn_db,$SQL);
											echo '<SELECT style="width:100%" name="defect_group" id="defect_group">';
											while(odbc_fetch_row($rs_season)){
												echo '<OPTION VALUE="'.odbc_result($rs_season,'defect_group').'">'.odbc_result($rs_season,'defect_group').' - '.odbc_result($rs_season,'group_desc').'</OPTION>';
											}
											echo '</SELECT>';
											
										?>
										
										
										</div>
									</div>
								</div>
								
								<div class="span4"  id="hh"> 
									<div class="widget">
										<div class="widget-title">
											<strong>DEFECT</strong>
										</div>
										<div class="padded">
										
										<?php
											require('admin/connection.php');
											$SQL="SELECT defect_code,defect from view_qc_request_details GROUP BY defect_code,defect";
											$rs_season=odbc_exec($conn_db,$SQL);
											echo '<SELECT style="width:100%" name="defect_code" id="defect_code">';
											while(odbc_fetch_row($rs_season)){
												echo '<OPTION VALUE="'.odbc_result($rs_season,'defect_code').'">'.odbc_result($rs_season,'defect_code').' - '.odbc_result($rs_season,'defect').'</OPTION>';
											}
											echo '</SELECT>';
											
										?>
										
										</div>
									</div>
								</div>
								
								<div class="span4"  id="ii"> 
									<div class="widget">
										<div class="widget-title">
											<strong>EXPALANATION</strong>
										</div>
										<div class="padded">
										
										<?php
											require('admin/connection.php');
											$SQL="SELECT explanation_code, explanation from view_qc_request_details GROUP BY explanation_code, explanation";
											$rs_season=odbc_exec($conn_db,$SQL);
											echo '<SELECT style="width:100%" name="explanation_code" id="explanation_code">';
											while(odbc_fetch_row($rs_season)){
												echo '<OPTION VALUE="'.odbc_result($rs_season,'explanation_code').'">'.odbc_result($rs_season,'explanation').'</OPTION>';
											}
											echo '</SELECT>';
											
										?>
										
										</div>
									</div>
								</div>
								
					</div>					
				</div>
			</div>
			
			
		<div>
	</form>	
<?php
}

function qc_dtls_query_form_result(){


include('admin/connection.php');


?>

	<div class="sidebar">

		<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="qc_dtls_query_form" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="qc_dtls_query_form_result" />

		<ul>
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
			<li><a href="home.php?m=qc_dtls_query_form"><img alt="" src="images/search.png" title="Search"></a></li>
			<li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
		</ul>

	</div>

<div class="main-area">
			
	<div class="table-content">
<?php	

$user_id= $_SESSION['SESS_MEMBER_ID'];





	$condition="";
	
	if(isset($_POST['qc_status'])){
		
		$qc_status= $_POST['qc_status'];
		switch ($qc_status){
			CASE "1":
			$condition.=" and q.qc_status=1";
			BREAK;
			CASE "2":
			$condition.=" and q.qc_status=2";
			BREAK;
			CASE "3":
			$condition.=" and q.qc_status=3";
			BREAK;
			CASE "0":
			$condition.=" and q.qc_status<>0";
			BREAK;
		}
	}
	
	if(isset($_POST['aa'])){
		$season= "";
		$season= $_POST['season'];
		$condition.=" and q.qc_req_code like('$season%')";
	}
	if(isset($_POST['bb'])){
		$cust_code= "";
		$cust_code= $_POST['cust_code'];
		$condition.=" and q.cust_code= '$cust_code'";
	}
	if(isset($_POST['cc'])){
		$shop_order_no= "";
		$shop_order_no= $_POST['shop_order_no'];
		$condition.=" and q.shop_order_no in('$shop_order_no')";
	}
	if(isset($_POST['dd'])){
		$apex_sales_part= "";
		$apex_sales_part= $_POST['apex_sales_part'];
		$condition.=" and q.apex_sales_part in('$apex_sales_part')";
	}
	if(isset($_POST['ee'])){
		$last= "";
		$last= $_POST['last'];
		$condition.=" and q.last ='$last'";
	}
	if(isset($_POST['ff'])){
		$uppder= "";
		$uppder= $_POST['uppder'];
		$condition.=" and upper_leather_1+upper_leather_2+upper_leather_3+upper_leather_4+upper_leather_5 like('%$uppder%')";
	}
	if(isset($_POST['gg'])){
		$defect_group= "";
		$defect_group= $_POST['defect_group'];
		$condition.=" and q.defect_group ='$defect_group'";
	}
	if(isset($_POST['hh'])){
		$defect_code= "";
		$defect_code= $_POST['defect_code'];
		$condition.=" and q.defect_code ='$defect_code'";
	}
	if(isset($_POST['ii'])){
		$explanation_code= "";
		$explanation_code= $_POST['explanation_code'];
		$condition.=" and q.explanation_code ='$explanation_code'";
	}
	

	echo '
			<div class="container-fluid">
				<div class="row-fluid">				
					<div class="span12">
						<div class="widget">
							<div class="widget-title">
							';
							?>
							
							<a href="home.php?m=qc_dtls_query_form" id="excel" target="_blank"><i class="fa fa-reply fa-2x" title="Go to Search Again"> Search Again</i></a>
							<div class="pull-right">

							<?php 
							if(isset($_POST["cn"])){
								$table_name="qc_cn_Search_Result";
											?>

							<a href="#" ><img alt="" src="images/excel.png" title="Export ot Excel" onclick="tableToExcel('<?php echo $table_name;?>', '<?php echo $table_name;?>')"></a>
							
							
							<?php



							}else{
								echo '<a href="write_excel.php" id="excel" target="_blank" class="fa-2x">Export <img alt="" src="images/excel.png" title="Export ot Excel" ></a>';
							}

							echo '</div>
							</div>
					
							<div class="padded">';

	if(isset($_POST["cn"])){

		if($condition!=""){
			$condition= ltrim($condition," and");
			$condition=" WHERE ".$condition;
		}
		$sql=" SELECT distinct q.qc_req_code, q.cust_code, q.cust_name, q.shop_order_no, q.apex_sales_part, q.last, q.cust_item_no, q.defect_qty, cm.season+'-'+cast(c.cn_no as nvarchar(10)) cn_no, c.discount_val from view_qc_request_details q
		left outer join tbl_cn_credit_note_details c ON c.qc_req_code=q.qc_req_code and c.shop_order_no=q.shop_order_no
		left outer join tbl_cn_credit_note_master cm on c.cn_no=cm.cn_no
		$condition
		order by q.qc_req_code
		";

			

			$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$sql;

			$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']='OM SEARCH RESULT';

			$rs=odbc_exec($conn_db,$sql);
			echo '<table class="table table-datatable table-condensed table-bordered" id="'.$table_name.'">';
			echo '<tr>
						<th>QC REQ. CODE</th>
						<th>CUST CODE</th>
						<th>CUST NAME</th>
						<th>SHOP ORDER NO</th>
						<th>APEX SALES PART</th>
						<th>LAST</th>
						<th>CUSTOMER ITEM NO</th>
						<th>DEFECT QTY</th>
						<th>CN NO</th>
						<th>DISCOUNT VALUE</th>
				</tr>';
			$qccode="";
			while (odbc_fetch_row($rs)) {

					$qc=odbc_result($rs,"qc_req_code");
					$custcode=odbc_result($rs,"cust_code");
					$custname=odbc_result($rs,"cust_name");
					$so=odbc_result($rs,"shop_order_no");
					$art=odbc_result($rs,"apex_sales_part");
					$last=odbc_result($rs,"last");
					$cin=odbc_result($rs,"cust_item_no");
					$dq=odbc_result($rs,"defect_qty");
					$cnno=odbc_result($rs,"cn_no");
					$dv=round(odbc_result($rs,"discount_val"),2);
					if(($qccode!="") and ($qccode==$qc)){
						$dq="";	
					}
					$qccode=$qc;
			echo '<tr>
					<td>'.$qc.'</td>
					<td>'.$custcode.'</td>
					<td>'.$custname.'</td>
					<td>'.$so.'</td>
					<td>'.$art.'</td>
					<td>'.$last.'</td>
					<td>'.$cin.'</td>
					<td>'.$dq.'</td>
					<td>'.$cnno.'</td>
					<td>'.$dv.'</td>
					
				</tr>';
			}

		echo '</table>';
		

	}else{





	$sql="SELECT * FROM [view_qc_request_details] q
		  WHERE  q.qc_req_code is not null ";



echo	$sql.=$condition;

	$table_name="IM_Search_Result";
	
	 $_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$sql;
	
	$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']='QC SEARCH RESULT';
	
	
	$rs=odbc_exec($conn_db,$sql);
if(!$rs)
	{exit("Error in SQL".$rs);}

	$count= odbc_num_rows($rs);
	if($count<1)
	{
		echo '<div class="alert alert-info"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Sorry!</strong> There is no result found.</div>';
	}
	else{
			
							
						include('admin/connection.php');
						
						$rs=odbc_exec($conn_db,$sql);
						if(!$rs)
							{exit("Error in SQL".$rs);}
						
							$count= odbc_num_rows($rs);
							echo '<div class="headerbar"><h5> Total '.$count. ' record/s found.</h5></div>';
							
							//echo '<div class="table-responsive">'.odbc_result_all($rs).'</div>';
							
							echo '<table class="table table-condensed table-bordered table-heading table-datatable" id="datatable-2">
									<thead>
									<tr>
									
										<th>Request No</th>
										<th>Customer</th>
										<th>Customer Item</th>
										<th>Shop Order No</th>
										<th>Defect</th>
										<th>Explanation</th>
										
									</tr>
									</thead>
									<tbody>
							
							';
							WHILE(ODBC_FETCH_ROW($rs)){
							
							echo '<tr>
									<td>'.odbc_result($rs,"qc_req_code").'</td>
									<td>'.odbc_result($rs,"cust_name").'</td>
									<td>'.odbc_result($rs,"cust_item_no").'</td>
									<td>'.odbc_result($rs,"shop_order_no").'</td>
									<td>'.odbc_result($rs,"defect").'</td>
									<td>'.odbc_result($rs,"explanation").'</td>
								 </tr>';
								
							
							}
							echo '</tbody></table>';

							
		
		}


	}

	echo '
							</div>
						</div>
					</div>
				</div>
			</div>';
}


/**
Function 	: customer_problem_summary
Author 		: Abid
Purpose 	: Cstomer Quantity Problem Summary
User 		: International Marketing
Parameter 	: Season/Customer/Article/QC Status
OutputFields: CUSTOMER, QC REQUEST CODE, SEASON, SHOP ORDER, LAST, APEX ARTICLE, PO, CUST ITEM, COMMENTS BY CUSTOMER, REQUEST DATE, QC ADMIN ADDRESSED TO PROD, DEFECT GROUP, DEFECT, FEEDBACK, ACTIONS TAKEN, PROD RESOLVED DATE, QC ADMIN STATUS, QC ADMIN PROCEED WITH COMMENTS, CLOSING STATUS, CLOSING DATE
Date 		: 08/11/2015
**/

function customer_problem_summary(){
?>
	<div class="sidebar">

		<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="qc_dtls_query_form" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="customer_problem_summary_result" />

		<ul>
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
			<li><a href="home.php?m=qc_dtls_query_form"><img alt="" src="images/search.png" title="Search"></a></li>
			<li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
		</ul>

	</div>

<div class="main-area">
	
	<div class="headerbar">
		<div style="padding:1px;" class="navbar">
			<h4> QC Customer Problem Summary </h4>
		</div>
	</div>		
	<div class="table-content">
	
		<div class="container-fluid">
			<div class="row-fluid">
				<div class="span2" style="text-align:right;">
					<div class="widget">
						<div class="widget-title">
							<h4>Search Area</h4>
						</div>
						<div class="padded">
							
							SEASON 	<input class="chkbox" type="checkbox" name="aa" value="aa" > <br/>
							CUSTOMER <input class="chkbox"  type="checkbox" name="bb" value="bb"  /> <br/>
							QC STATUS <input class="chkbox"  type="checkbox" name="cc" value="cc"  /> <br/>
							APEX SALES PART<input class="chkbox"  type="checkbox" name="dd" value="dd"  /> <br/>
							LAST <input class="chkbox"  type="checkbox" name="ee" value="ee"/> <br/>
							
						</div>
					</div>
				
				</div>
				
		<div class="span10">
			<div class="widget" id="search_option_im" style="display:none;">
						<div class="widget-title">
				
							<div class="row-fluid">
								
								<div class="span3">	
									<button type="submit" id="search_btn" class="btn btn-primary" name="om_search_option"><span><i class="fa fa-search"></i> Search </span></button>
								</div>
							</div>
								
				
						</div>
						
				<div class="padded">
					<div class="container-fluid">
					
						<div class="row-fluid">
							
								<div class="span4" id="aa">
									<div class="widget">
										<div class="widget-title">
											<strong>SEASON</strong>
										</div>
										<div class="padded">
										<?php
											require('admin/connection.php');
											$SQL="SELECT distinct(SUBSTRING(qc_req_code,1,4)) as season from tbl_qc_request";
											$rs_season=odbc_exec($conn_db,$SQL);
											echo '<SELECT style="width:100%" name="season" id="season">';
											while(odbc_fetch_row($rs_season)){
												echo '<OPTION VALUE="'.odbc_result($rs_season,'season').'">'.odbc_result($rs_season,'season').'</OPTION>';
											}
											echo '</SELECT>';
											
										?>
										</div>
									</div>
								</div>
								
								<div class="span4"  id="bb"> 
									<div class="widget">
										<div class="widget-title">
											<strong>CUSTOMER</strong>
										</div>
										<div class="padded">
										
										<?php
											require('admin/connection.php');
											$SQL="SELECT cust_code, cust_name from view_qc_request_order_info GROUP BY cust_code, cust_name";
											$rs_season=odbc_exec($conn_db,$SQL);
											echo '<SELECT style="width:100%" name="cust_code" id="customer">';
											while(odbc_fetch_row($rs_season)){
												echo '<OPTION VALUE="'.odbc_result($rs_season,'cust_code').'">'.odbc_result($rs_season,'cust_name').'</OPTION>';
											}
											echo '</SELECT>';
											
										?>
										
										</div>
									</div>
								</div>
								
								<div class="span4"  id="cc"> 
									<div class="widget">
										<div class="widget-title">
											<strong>REQUEST STATUS</strong>
										</div>
										<div class="padded">
										 <select name="qc_status" class="form-control">
										 	<option value="Null">CLAIM REGISTERED</option> 
										 	<option value="1">PENDING AT QC USER</option> 
										 	<option value="2">PENDING AT QCA TO PROCEED</option> 
										 	<option value="5">PENDING AT QC USER REVIEW</option> 
										 	<option value="6">PENDING AT IB TO COMPLETE</option> 
										 	<option value="3">COMPLETE</option> 
										 </select>
										</div>
									</div>
								</div>	
								<div class="span4"  id="dd"> 
									<div class="widget">
										<div class="widget-title">
											<strong>APEX SALES PART</strong>
										</div>
										<div class="padded">
										<?php
											require('admin/connection.php');
											$SQL="SELECT apex_sales_part from view_qc_request_order_info GROUP BY apex_sales_part";
											$rs_season=odbc_exec($conn_db,$SQL);
											echo '<SELECT style="width:100%" name="apex_sales_part" class="form-control	">';
											while(odbc_fetch_row($rs_season)){
												echo '<OPTION VALUE="'.odbc_result($rs_season,'apex_sales_part').'">'.odbc_result($rs_season,'apex_sales_part').'</OPTION>';
											}
											echo '</SELECT>';
										?>
										</div>
									</div>
								</div>	
								<div class="span4"  id="ee"> 
									<div class="widget">
										<div class="widget-title">
											<strong>LAST</strong>
										</div>
										<div class="padded">
										<?php
											require('admin/connection.php');
											$SQL="SELECT last from view_qc_request_order_info GROUP BY last";
											$rs_season=odbc_exec($conn_db,$SQL);
											echo '<SELECT style="width:100%" name="last" class="form-control	">';
											while(odbc_fetch_row($rs_season)){
												echo '<OPTION VALUE="'.odbc_result($rs_season,'last').'">'.odbc_result($rs_season,'last').'</OPTION>';
											}
											echo '</SELECT>';
										?>
										</div>
									</div>
								</div>				
					</div>					
				</div>
			</div>	
		<div>
	</form>	

<?php

}

function customer_problem_summary_result(){

  require("admin/connection.php");
	
	$condition='';

	if(isset($_POST['aa'])){
		$season= "";
		$season= $_POST['season'];
		$condition.=" and qc_req_code like('$season%')";
	}
	if(isset($_POST['bb'])){
		$cust_code= "";
		$cust_code= $_POST['cust_code'];
		$condition.=" and cust_code= '$cust_code'";
	}
	if(isset($_POST['cc'])){
		$qc_status= "";
		$qc_status= $_POST['qc_status'];
		if($qc_status=="Null"){
			$condition.=" and qc_status is null";
		}else{
			$condition.=" and qc_status = $qc_status";
		}
		echo $condition;
		
	}
	if(isset($_POST['dd'])){
		$apex_sales_part= "";
		$apex_sales_part= $_POST['apex_sales_part'];
		$condition.=" and apex_sales_part in('$apex_sales_part')";
	}
	if(isset($_POST['ee'])){
		$last= "";
		$last= $_POST['last'];
		$condition.=" and last ='$last'";
	}
	
	$query_string="SELECT SUBSTRING([qc_req_code],1,4) as SEASON
	  ,[qc_req_code]
      ,[SHOP_ORDER_NO]
      ,[LAST]
      ,[APEX_SALES_PART]
      ,[cust_po_no]
      ,[cust_ITEM_no]
      ,CONVERT(VARCHAR(15),[ib_request_date],107) [ib_request_date]
      ,[customer_comment]
      ,CONVERT(VARCHAR(15),[qc_admin_addressed_date],106) [qc_admin_addressed_date]
      ,[totalQty]
      ,[defect_qty]
      ,[action]
      ,[feedback]
      ,[qc_admin_proceed_comment]
      ,CONVERT(VARCHAR(15),[qc_admin_addressed_date],106) [qc_admin_process_date]
      ,CONVERT(VARCHAR(15),[complete_date],106) [complete_date]
      ,case when [qc_status] IS NULL THEN 'CLAIM REGISTERED'
			when [qc_status] =1 THEN 'PENDING AT QC USER'
			when [qc_status] =2 THEN 'PENDING AT QCA TO PROCEED'
			when [qc_status] =5 THEN 'PENDING AT QC USER REVIEW'
			when [qc_status] =6 THEN 'PENDING AT IB TO COMPLETE'
			when [qc_status] =3 THEN 'COMPLETE'
		END AS QC_STATUS
			
  FROM [view_qc_request_order_info]
  WHERE qc_req_code is not null $condition
  group by  [qc_req_code]
     ,[SHOP_ORDER_NO]
      ,[LAST]
      ,[APEX_SALES_PART]
      ,[cust_po_no]
      ,[cust_ITEM_no]
      ,[ib_request_date]
      ,[customer_comment]
      ,[qc_admin_addressed_date]
      ,[totalQty]
      ,[defect_qty]
      ,[action]
      ,[feedback]
      ,[qc_admin_proceed_comment]
      ,[qc_admin_process_date]
      ,[complete_date]
      ,qc_status
  order by qc_status";

 	$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$query_string;
	
	$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']='qc_customer_problem_summary'.date("Y_M_d h_i_s_a");



  $rs=odbc_exec($conn_db, $query_string);
?>

<div class="sidebar">
	<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="qc_dtls_query_form" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
	<input type="hidden" name="sql" value="customer_problem_summary_result" />
	<ul>
		<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
		<li><a href="home.php?m=qc_dtls_query_form"><img alt="" src="images/search.png" title="Search"></a></li>
		<li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
	</ul>
</div>
<div class="main-area">
	<div class="headerbar">
		<div style="padding:1px;" class="navbar">
			<h4> QC Customer Problem Summary </h4>
		</div>
	</div>		

<div class="table-content">
	<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading">
			<a href="home.php?m=customer_problem_summary"><i class="fa fa-reply fa-2x">Search Again</i></a>
		<div class="pull-right">
				<a href="write_excel.php" id="excel" target="_blank"><i class="fa fa-file-excel-o fa-2x"> Export to Excel </i></a>		
			</div>
		</div>
		<div class="panel-body">

	<?php
	echo '<div class="table-responsive">';
		echo ODBCToHTMLTable($rs, 'class="table table-bordered table-condensed table-responsive " id="datatable-1"', "");
	echo '</div>';	
	echo '</div>
	</div>
</div>';	
}





/**** QC IB Credit Note
***** Function name : qc_problem_with_cn_adjust

*****
****/


function qc_problem_with_cn_adjust(){
?>
	<div class="sidebar">

		<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="qc_dtls_query_form" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="qc_problem_with_cn_adjust_result" />

		<ul>
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
			<li><a href="home.php?m=qc_dtls_query_form"><img alt="" src="images/search.png" title="Search"></a></li>
			<li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
		</ul>

	</div>

<div class="main-area">
	
	<div class="headerbar">
		<div style="padding:1px;" class="navbar">
			<h4> QC Info with Credit Note </h4>
		</div>
	</div>

	<div class="table-content">
	
		<div class="container-fluid">
			<div class="row-fluid">
				<div class="span2" style="text-align:right;">
					<div class="widget">
						<div class="widget-title">
							<h4>Search Area</h4>
						</div>
						<div class="padded">
							
							SEASON 	<input class="chkbox" type="checkbox" name="aa" value="aa" > <br/>
							CUSTOMER <input class="chkbox"  type="checkbox" name="bb" value="bb"  /> <br/>
							QC STATUS <input class="chkbox"  type="checkbox" name="cc" value="cc"  /> <br/>
							APEX SALES PART<input class="chkbox"  type="checkbox" name="dd" value="dd"  /> <br/>
							LAST <input class="chkbox"  type="checkbox" name="ee" value="ee"/> <br/>
							
						</div>
					</div>
				
				</div>
				
		<div class="span10">
			<div class="widget" id="search_option_im" style="display:none;">
						<div class="widget-title">
				
							<div class="row-fluid">
								
								<div class="span3">	
									<button type="submit" id="search_btn" class="btn btn-primary" name="om_search_option"><span><i class="fa fa-search"></i> Search </span></button>
								</div>
							</div>
								
				
						</div>
						
				<div class="padded">
					<div class="container-fluid">
					
						<div class="row-fluid">
							
								<div class="span4" id="aa">
									<div class="widget">
										<div class="widget-title">
											<strong>SEASON</strong>
										</div>
										<div class="padded">
										<?php
											require('admin/connection.php');
											$SQL="SELECT distinct(SUBSTRING(qc_req_code,1,4)) as season from tbl_qc_request";
											$rs_season=odbc_exec($conn_db,$SQL);
											echo '<SELECT style="width:100%" name="season" id="season">';
											while(odbc_fetch_row($rs_season)){
												echo '<OPTION VALUE="'.odbc_result($rs_season,'season').'">'.odbc_result($rs_season,'season').'</OPTION>';
											}
											echo '</SELECT>';
											
										?>
										</div>
									</div>
								</div>
								
								<div class="span4"  id="bb"> 
									<div class="widget">
										<div class="widget-title">
											<strong>CUSTOMER</strong>
										</div>
										<div class="padded">
										
										<?php
											require('admin/connection.php');
											$SQL="SELECT cust_code, cust_name from view_qc_request_order_info GROUP BY cust_code, cust_name";
											$rs_season=odbc_exec($conn_db,$SQL);
											echo '<SELECT style="width:100%" name="cust_code" id="customer">';
											while(odbc_fetch_row($rs_season)){
												echo '<OPTION VALUE="'.odbc_result($rs_season,'cust_code').'">'.odbc_result($rs_season,'cust_name').'</OPTION>';
											}
											echo '</SELECT>';
											
										?>
										
										</div>
									</div>
								</div>
								
								<div class="span4"  id="cc"> 
									<div class="widget">
										<div class="widget-title">
											<strong>REQUEST STATUS</strong>
										</div>
										<div class="padded">
										 <select name="qc_status" class="form-control">
										 	<option value="Null">CLAIM REGISTERED</option> 
										 	<option value="1">PENDING AT QC USER</option> 
										 	<option value="2">PENDING AT QCA TO PROCEED</option> 
										 	<option value="5">PENDING AT QC USER REVIEW</option> 
										 	<option value="6">PENDING AT IB TO COMPLETE</option> 
										 	<option value="3">COMPLETE</option> 
										 </select>
										</div>
									</div>
								</div>	
								<div class="span4"  id="dd"> 
									<div class="widget">
										<div class="widget-title">
											<strong>APEX SALES PART</strong>
										</div>
										<div class="padded">
										<?php
											require('admin/connection.php');
											$SQL="SELECT apex_sales_part from view_qc_request_order_info GROUP BY apex_sales_part";
											$rs_season=odbc_exec($conn_db,$SQL);
											echo '<SELECT style="width:100%" name="apex_sales_part" class="form-control	">';
											while(odbc_fetch_row($rs_season)){
												echo '<OPTION VALUE="'.odbc_result($rs_season,'apex_sales_part').'">'.odbc_result($rs_season,'apex_sales_part').'</OPTION>';
											}
											echo '</SELECT>';
										?>
										</div>
									</div>
								</div>	
								<div class="span4"  id="ee"> 
									<div class="widget">
										<div class="widget-title">
											<strong>LAST</strong>
										</div>
										<div class="padded">
										<?php
											require('admin/connection.php');
											$SQL="SELECT last from view_qc_request_order_info GROUP BY last";
											$rs_season=odbc_exec($conn_db,$SQL);
											echo '<SELECT style="width:100%" name="last" class="form-control	">';
											while(odbc_fetch_row($rs_season)){
												echo '<OPTION VALUE="'.odbc_result($rs_season,'last').'">'.odbc_result($rs_season,'last').'</OPTION>';
											}
											echo '</SELECT>';
										?>
										</div>
									</div>
								</div>				
					</div>					
				</div>
			</div>	
		<div>
	</form>	

<?php

}

function qc_problem_with_cn_adjust_result(){

  require("admin/connection.php");
	
	$condition='';

	if(isset($_POST['aa'])){
		$season= "";
		$season= $_POST['season'];
		$condition.=" and qc_req_code like('$season%')";
	}
	if(isset($_POST['bb'])){
		$cust_code= "";
		$cust_code= $_POST['cust_code'];
		$condition.=" and cust_code= '$cust_code'";
	}
	if(isset($_POST['cc'])){
		$qc_status= "";
		$qc_status= $_POST['qc_status'];
		if($qc_status=="Null"){
			$condition.=" and qc_status is null";
		}else{
			$condition.=" and qc_status = $qc_status";
		}
		$condition;
		
	}
	if(isset($_POST['dd'])){
		$apex_sales_part= "";
		$apex_sales_part= $_POST['apex_sales_part'];
		$condition.=" and apex_sales_part in('$apex_sales_part')";
	}
	if(isset($_POST['ee'])){
		$last= "";
		$last= $_POST['last'];
		$condition.=" and last ='$last'";
	}
	
	$query_string="SELECT [cust_code]
	  ,[cust_name]
	  ,SUBSTRING([qc_req_code],1,4) as SEASON
	  ,[qc_req_code]
      ,[SHOP_ORDER_NO]
      ,[LAST]
      ,[APEX_SALES_PART]
      ,[cust_po_no]
      ,[cust_ITEM_no]
      ,CONVERT(VARCHAR(15),[ib_request_date],107) [ib_request_date]
      ,[totalQty]
      ,[defect_qty]
      ,cn_no, quantity, amount, total_discount, adjust_amount, cn_type, cn_status
      ,CONVERT(VARCHAR(15),[complete_date],106) [complete_date]
      ,case when [qc_status] IS NULL THEN 'CLAIM REGISTERED'
			when [qc_status] =1 THEN 'PENDING AT QC USER'
			when [qc_status] =2 THEN 'PENDING AT QCA TO PROCEED'
			when [qc_status] =5 THEN 'PENDING AT QC USER REVIEW'
			when [qc_status] =6 THEN 'PENDING AT IB TO COMPLETE'
			when [qc_status] =3 THEN 'COMPLETE'
		END AS QC_STATUS
  FROM [view_qc_request_order_info]
  WHERE qc_req_code is not null $condition
  group by  [cust_code]
	  ,[cust_name]
	  ,[qc_req_code]
	  ,[qc_req_code]
      ,[SHOP_ORDER_NO]
      ,[LAST]
      ,[APEX_SALES_PART]
      ,[cust_po_no]
      ,[cust_ITEM_no]
      ,[ib_request_date]
      ,[totalQty]
      ,[defect_qty]
      ,cn_no, quantity, amount, total_discount, adjust_amount, cn_type, cn_status
      ,[complete_date]
      ,qc_status
  order by qc_status";

 	$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$query_string;
	
	$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']='qc_problem_with_cn_adjust'.date("Y_M_d h_i_s");


  $rs=odbc_exec($conn_db, $query_string);
?>

<div class="sidebar">
	<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="qc_dtls_query_form" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
	<input type="hidden" name="sql" value="customer_problem_summary_result" />
	<ul>
		<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
		<li><a href="home.php?m=qc_dtls_query_form"><img alt="" src="images/search.png" title="Search"></a></li>
		<li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
	</ul>
</div>
<div class="main-area">



<div class="table-content">
	<div class="headerbar">
		<div style="padding:1px;" class="navbar">
			<h4> QC Info with Credit Note </h4>
		</div>
	</div>

	<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading">
			<a href="home.php?m=qc_problem_with_cn_adjust"><i class="fa fa-reply fa-2x">Search Again</i></a>
			<div class="pull-right">
				<a href="write_excel.php" id="excel" target="_blank"><i class="fa fa-file-excel-o fa-2x"> Export to Excel </i></a>		
			</div>
		</div>
		<div class="panel-body">

	<?php
	echo '<div class="table-responsive">';
		echo ODBCToHTMLTable($rs, 'class="table table-bordered table-condensed table-responsive " id="datatable-1"', "");
	echo '</div>';	
	echo '</div>
	</div>
</div>';	
}


/*
* Requirement from: QC
* Report Name : Leather wise Defect Report
* function name: qc_leather_report
*/


function qc_leather_report(){
?>
	<div class="sidebar">

		<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="qc_dtls_query_form" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="qc_leather_report_result" />

		<ul>
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
			<li><a href="home.php?m=qc_dtls_query_form"><img alt="" src="images/search.png" title="Search"></a></li>
			<li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
		</ul>

	</div>

<div class="main-area">
			
	<div class="table-content">
	<div class="headerbar">
		<div style="padding:1px;" class="navbar">
			<h4> QC Leather Info  </h4>
		</div>
	</div>

		<div class="container-fluid">
			<div class="row-fluid">
				<div class="span2" style="text-align:right;">
					<div class="widget">
						<div class="widget-title">
							<h4>Search Area</h4>
						</div>
						<div class="padded">
							
							SEASON 	<input class="chkbox" type="checkbox" name="aa" value="aa" > <br/>
							DEFECT CATEGORY <input class="chkbox"  type="checkbox" name="bb" value="bb"  /> <br/>
							QC STATUS <input class="chkbox"  type="checkbox" name="cc" value="cc"  /> <br/>
							DEFECT GROUP<input class="chkbox"  type="checkbox" name="dd" value="dd"  /> <br/>
							UPPER 1 <input class="chkbox"  type="checkbox" name="ee" value="ee"/> <br/>
							
						</div>
					</div>
				
				</div>
				
		<div class="span10">
			<div class="widget" id="search_option_im" style="display:none;">
						<div class="widget-title">
				
							<div class="row-fluid">
								
								<div class="span3">	
									<button type="submit" id="search_btn" class="btn btn-primary" name="om_search_option"><span><i class="fa fa-search"></i> Search </span></button>
								</div>
							</div>

						</div>
						
				<div class="padded">
					<div class="container-fluid">
					
						<div class="row-fluid">
							
								<div class="span4" id="aa">
									<div class="widget">
										<div class="widget-title">
											<strong>SEASON</strong>
										</div>
										<div class="padded">
										<?php
											require('admin/connection.php');
											$SQL="SELECT distinct(SUBSTRING(qc_req_code,1,4)) as season from tbl_qc_request";
											$rs_season=odbc_exec($conn_db,$SQL);
											echo '<SELECT style="width:100%" name="season" id="season">';
											while(odbc_fetch_row($rs_season)){
												echo '<OPTION VALUE="'.odbc_result($rs_season,'season').'">'.odbc_result($rs_season,'season').'</OPTION>';
											}
											echo '</SELECT>';
											
										?>
										</div>
									</div>
								</div>
								
								<div class="span4"  id="bb"> 
									<div class="widget">
										<div class="widget-title">
											<strong>DEFECT CATEGORY</strong>
										</div>
										<div class="padded">
										 <select name="defect_category" class="form-control">
										 	<option></option>
										 	<option value="Technical Problem">Technical Problem</option>
										 	<option value="Workmanship">Workmanship</option>
										 </select>
										</div>
									</div>
								</div>
								
								<div class="span4"  id="cc"> 
									<div class="widget">
										<div class="widget-title">
											<strong>REQUEST STATUS</strong>
										</div>
										<div class="padded">
										 <select name="qc_status" class="form-control">
										 	<option value="Null">CLAIM REGISTERED</option> 
										 	<option value="1">PENDING AT QC USER</option> 
										 	<option value="2">PENDING AT QCA TO PROCEED</option> 
										 	<option value="5">PENDING AT QC USER REVIEW</option> 
										 	<option value="6">PENDING AT IB TO COMPLETE</option> 
										 	<option value="3">COMPLETE</option> 
										 </select>
										</div>
									</div>
								</div>	
								<div class="span4"  id="dd"> 
									<div class="widget">
										<div class="widget-title">
											<strong>DEFECT GROUP</strong>
										</div>
										<div class="padded">
										<?php
											require('admin/connection.php');
											$SQL="SELECT code,Description from tbl_qc_defect_group ";
											$rs_season=odbc_exec($conn_db,$SQL);
											echo '<SELECT class="form-control" name="defect_group" class="form-control	">';
											while(odbc_fetch_row($rs_season)){
												echo '<OPTION VALUE="'.odbc_result($rs_season,'code').'">'.odbc_result($rs_season,'Description').'</OPTION>';
											}
											echo '</SELECT>';
										?>
										</div>
									</div>
								</div>	
								<div class="span4"  id="ee"> 
									<div class="widget">
										<div class="widget-title">
											<strong>UPPER 1</strong>
										</div>
										<div class="padded">
										<input type="text" class="form-control" name="upper_leather_1" />
										</div>
									</div>
								</div>				
					</div>					
				</div>
			</div>	
		<div>
	</form>	

<?php

}

function qc_leather_report_result(){

  require("admin/connection.php");
	
	$condition='';

	if(isset($_POST['aa'])){
		$season= "";
		$season= $_POST['season'];
		$condition.=" and qc_req_code like('$season%')";
	}
	if(isset($_POST['bb'])){
		$defect_category= "";
		$defect_category= $_POST['defect_category'];
		$condition.=" and defect_category= '$defect_category'";
	}
	if(isset($_POST['cc'])){
		$qc_status= "";
		$qc_status= $_POST['qc_status'];
		if($qc_status=="Null"){
			$condition.=" and qc_status is null";
		}else{
			$condition.=" and qc_status = $qc_status";
		}
		$condition;
		
	}
	if(isset($_POST['dd'])){
		$defect_group= "";
		$defect_group= $_POST['defect_group'];
		$condition.=" and defect_group in('$defect_group')";
	}
	if(isset($_POST['ee'])){
		$upper_leather_1= "";
		$upper_leather_1= $_POST['upper_leather_1'];
		$condition.=" and upper_leather_1 like('%$upper_leather_1%')";
	}
	
	$query_string="SELECT SUBSTRING([qc_req_code],1,4) as SEASON
	  ,[qc_req_code]
      ,[SHOP_ORDER_NO]
      ,[LAST]
      ,[APEX_SALES_PART]
      ,[cust_po_no]
      ,[cust_ITEM_no]
      ,CONVERT(VARCHAR(15),[ib_request_date],107) [ib_request_date]
      ,[customer_comment]
      ,CONVERT(VARCHAR(15),[qc_admin_addressed_date],106) [qc_admin_addressed_date]
      ,[defect_group]
      ,[Defect_group_desc]
      ,[defect_category]
      ,[defect]
      ,explanation
      ,[upper_leather_1]
      ,[upper_leather_2]
      ,[upper_leather_3]
      ,[action]
      ,[feedback]
      ,[qc_admin_proceed_comment]
      ,CONVERT(VARCHAR(15),[qc_admin_addressed_date],106) [qc_admin_process_date]
      ,CONVERT(VARCHAR(15),[complete_date],106) [complete_date]
      ,case when [qc_status] IS NULL THEN 'CLAIM REGISTERED'
			when [qc_status] =1 THEN 'PENDING AT QC USER'
			when [qc_status] =2 THEN 'PENDING AT QCA TO PROCEED'
			when [qc_status] =5 THEN 'PENDING AT QC USER REVIEW'
			when [qc_status] =6 THEN 'PENDING AT IB TO COMPLETE'
			when [qc_status] =3 THEN 'COMPLETE'
		END AS QC_STATUS
			
  FROM [view_qc_request_order_info]
  WHERE qc_req_code is not null $condition
  group by  [qc_req_code]
     ,[SHOP_ORDER_NO]
      ,[LAST]
      ,[APEX_SALES_PART]
      ,[cust_po_no]
      ,[cust_ITEM_no]
      ,[ib_request_date]
      ,[customer_comment]
      ,[qc_admin_addressed_date]
      ,[defect_group]
      ,[Defect_group_desc]
       ,[defect_category]
      ,[defect]
      
      ,[explanation]
      ,[upper_leather_1]
      ,[upper_leather_2]
      ,[upper_leather_3]
      ,[action]
      ,[feedback]
      ,[qc_admin_proceed_comment]
      ,[qc_admin_process_date]
      ,[complete_date]
      ,qc_status
  order by qc_status";

 	$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$query_string;
	
	$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']='QC Leather Report_'.date("Y_M_d h_i_s_a");
	
  $rs=odbc_exec($conn_db, $query_string);
?>

<div class="sidebar">
	<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="qc_dtls_query_form" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
	<input type="hidden" name="sql" value="customer_problem_summary_result" />
	<ul>
		<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
		<li><a href="home.php?m=qc_dtls_query_form"><img alt="" src="images/search.png" title="Search"></a></li>
		<li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
	</ul>
</div>
<div class="main-area">	
<div class="headerbar">
		<div style="padding:1px;" class="navbar">
			<h4> QC Leather Info </h4>
		</div>
	</div>

<div class="table-content">
	<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading">
			<a href="home.php?m=qc_leather_report"><i class="fa fa-reply fa-2x">Search Again</i></a>
			<div class="pull-right">
				<a href="write_excel.php" id="excel" target="_blank"><i class="fa fa-file-excel-o fa-2x"> Export to Excel </i></a>		
			</div>
		</div>
		<div class="panel-body">
							
	<?php
	echo '<div class="table-responsive">';
		echo ODBCToHTMLTable($rs, 'class="table table-bordered table-condensed table-responsive " id="datatable-1"', "");
	echo '</div>';	
	echo '</div>
	</div>
</div>';	
}





/*
* Requirement from: QC
* Report Name : Leather wise Defect Report
* function name: qc_leather_report
*/


function qc_defect_report(){
?>
	<div class="sidebar">

		<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="qc_dtls_query_form" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="qc_defect_report_result" />

		<ul>
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
			<li><a href="home.php?m=qc_dtls_query_form"><img alt="" src="images/search.png" title="Search"></a></li>
			<li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
		</ul>

	</div>

<div class="main-area">
			
	<div class="table-content">
	<div class="headerbar">
		<div style="padding:1px;" class="navbar">
			<h4> QC Defect Report </h4>
		</div>
	</div>

		<div class="container-fluid">
			<div class="row-fluid">
				<div class="span2" style="text-align:right;">
					<div class="widget">
						<div class="widget-title">
							<h4>Search Area</h4>
						</div>
						<div class="padded">
							
							SEASON 	<input class="chkbox" type="checkbox" name="aa" value="aa" > <br/>
							DEFECT CATEGORY <input class="chkbox"  type="checkbox" name="bb" value="bb"  /> <br/>
							QC STATUS <input class="chkbox"  type="checkbox" name="cc" value="cc"  /> <br/>
							DEFECT GROUP<input class="chkbox"  type="checkbox" name="dd" value="dd"  /> <br/>
							<!-- UPPER 1 <input class="chkbox"  type="checkbox" name="ee" value="ee"/> <br/> -->
							
						</div>
					</div>
				
				</div>
				
		<div class="span10">
			<div class="widget" id="search_option_im" style="display:none;">
						<div class="widget-title">
				
							<div class="row-fluid">
								
								<div class="span3">	
									<button type="submit" id="search_btn" class="btn btn-primary" name="om_search_option"><span><i class="fa fa-search"></i> Search </span></button>
								</div>
							</div>

						</div>
						
				<div class="padded">
					<div class="container-fluid">
					
						<div class="row-fluid">
							
								<div class="span4" id="aa">
									<div class="widget">
										<div class="widget-title">
											<strong>SEASON</strong>
										</div>
										<div class="padded">
										<?php
											require('admin/connection.php');
											$SQL="SELECT distinct(SUBSTRING(qc_req_code,1,4)) as season from tbl_qc_request";
											$rs_season=odbc_exec($conn_db,$SQL);
											echo '<SELECT style="width:100%" name="season" id="season">';
											while(odbc_fetch_row($rs_season)){
												echo '<OPTION VALUE="'.odbc_result($rs_season,'season').'">'.odbc_result($rs_season,'season').'</OPTION>';
											}
											echo '</SELECT>';
											
										?>
										</div>
									</div>
								</div>
								
								<div class="span4"  id="bb"> 
									<div class="widget">
										<div class="widget-title">
											<strong>DEFECT CATEGORY</strong>
										</div>
										<div class="padded">
										 <select name="defect_category" class="form-control">
										 	<option></option>
										 	<option value="Technical Problem">Technical Problem</option>
										 	<option value="Workmanship">Workmanship</option>
										 </select>
										</div>
									</div>
								</div>
								
								<div class="span4"  id="cc"> 
									<div class="widget">
										<div class="widget-title">
											<strong>REQUEST STATUS</strong>
										</div>
										<div class="padded">
										 <select name="qc_status" class="form-control">
										 	<option value="Null">CLAIM REGISTERED</option> 
										 	<option value="1">PENDING AT QC USER</option> 
										 	<option value="2">PENDING AT QCA TO PROCEED</option> 
										 	<option value="5">PENDING AT QC USER REVIEW</option> 
										 	<option value="6">PENDING AT IB TO COMPLETE</option> 
										 	<option value="3">COMPLETE</option> 
										 </select>
										</div>
									</div>
								</div>	
								<div class="span4"  id="dd"> 
									<div class="widget">
										<div class="widget-title">
											<strong>DEFECT GROUP</strong>
										</div>
										<div class="padded">
										<?php
											require('admin/connection.php');
											$SQL="SELECT code,Description from tbl_qc_defect_group ";
											$rs_season=odbc_exec($conn_db,$SQL);
											echo '<SELECT class="form-control" name="defect_group" class="form-control	">';
											while(odbc_fetch_row($rs_season)){
												echo '<OPTION VALUE="'.odbc_result($rs_season,'code').'">'.odbc_result($rs_season,'Description').'</OPTION>';
											}
											echo '</SELECT>';
										?>
										</div>
									</div>
								</div>	
								<div class="span4"  id="ee"> 
									<div class="widget">
										<div class="widget-title">
											<strong>UPPER 1</strong>
										</div>
										<div class="padded">
										<input type="text" class="form-control" name="upper_leather_1" />
										</div>
									</div>
								</div>				
					</div>					
				</div>
			</div>	
		<div>
	</form>	

<?php

}

function qc_defect_report_result(){

  require("admin/connection.php");
	
	$condition='';

	if(isset($_POST['aa'])){
		$season= "";
		$season= $_POST['season'];
		$condition.=" and qc_req_code like('$season%')";
	}
	if(isset($_POST['bb'])){
		$defect_category= "";
		$defect_category= $_POST['defect_category'];
		$condition.=" and defect_category= '$defect_category'";
	}
	if(isset($_POST['cc'])){
		$qc_status= "";
		$qc_status= $_POST['qc_status'];
		if($qc_status=="Null"){
			$condition.=" and qc_status is null";
		}else{
			$condition.=" and qc_status = $qc_status";
		}
		$condition;
		
	}
	if(isset($_POST['dd'])){
		$defect_group= "";
		$defect_group= $_POST['defect_group'];
		$condition.=" and defect_group in('$defect_group')";
	}
	if(isset($_POST['ee'])){
		$upper_leather_1= "";
		$upper_leather_1= $_POST['upper_leather_1'];
		$condition.=" and upper_leather_1 like('%$upper_leather_1%')";
	}
	
	$query_string="SELECT SUBSTRING([qc_req_code],1,4) as SEASON
	  ,[qc_req_code]
      ,[SHOP_ORDER_NO]
      ,[LAST]
      ,[APEX_SALES_PART]
      ,[cust_po_no]
      ,[cust_ITEM_no]
      ,CONVERT(VARCHAR(15),[ib_request_date],107) [ib_request_date]
      ,[customer_comment]
      ,CONVERT(VARCHAR(15),[qc_admin_addressed_date],106) [qc_admin_addressed_date]
      ,[defect_group]
      ,[Defect_group_desc]
      ,[defect_category]
      ,[defect]
      ,explanation
      ,[action]
      ,[feedback]
      ,[qc_admin_proceed_comment]
      ,CONVERT(VARCHAR(15),[qc_admin_addressed_date],106) [qc_admin_process_date]
      ,CONVERT(VARCHAR(15),[complete_date],106) [complete_date]
      ,case when [qc_status] IS NULL THEN 'CLAIM REGISTERED'
			when [qc_status] =1 THEN 'PENDING AT QC USER'
			when [qc_status] =2 THEN 'PENDING AT QCA TO PROCEED'
			when [qc_status] =5 THEN 'PENDING AT QC USER REVIEW'
			when [qc_status] =6 THEN 'PENDING AT IB TO COMPLETE'
			when [qc_status] =3 THEN 'COMPLETE'
		END AS QC_STATUS
			
  FROM [view_qc_request_order_info]
  WHERE qc_req_code is not null $condition
  group by  [qc_req_code]
     ,[SHOP_ORDER_NO]
      ,[LAST]
      ,[APEX_SALES_PART]
      ,[cust_po_no]
      ,[cust_ITEM_no]
      ,[ib_request_date]
      ,[customer_comment]
      ,[qc_admin_addressed_date]
      ,[defect_group]
      ,[Defect_group_desc]
       ,[defect_category]
      ,[defect]
      ,[explanation]
      ,[action]
      ,[feedback]
      ,[qc_admin_proceed_comment]
      ,[qc_admin_process_date]
      ,[complete_date]
      ,qc_status
  order by qc_status";

 	$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$query_string;
	
	$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']='QC Defect Report '.date("Y_M_d h_i_s_a");
	
  $rs=odbc_exec($conn_db, $query_string);
?>

<div class="sidebar">
	<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="qc_dtls_query_form" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
	<input type="hidden" name="sql" value="customer_problem_summary_result" />
	<ul>
		<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
		<li><a href="home.php?m=qc_dtls_query_form"><img alt="" src="images/search.png" title="Search"></a></li>
		<li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
	</ul>
</div>
<div class="main-area">	
<div class="headerbar">
		<div style="padding:1px;" class="navbar">
			<h4> QC Defect Report </h4>
		</div>
	</div>

<div class="table-content">
	<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading">
			<a href="home.php?m=qc_defect_report"><i class="fa fa-reply fa-2x">Search Again</i></a>
			<div class="pull-right">
				<a href="write_excel.php" id="excel" target="_blank"><i class="fa fa-file-excel-o fa-2x"> Export to Excel </i></a>		
			</div>
		</div>
		<div class="panel-body">
							
	<?php
	echo '<div class="table-responsive">';
		echo ODBCToHTMLTable($rs, 'class="table table-bordered table-condensed table-responsive " id="datatable-1"', "");
	echo '</div>';	
	echo '</div>
	</div>
</div>';	
}








?>

<script>

$(function(){

$("#apex_sales_part_qc").select2();
$("#explanation_code").select2();
$("#defect_code").select2();
$("#defect_group").select2();


function hide_opt(){

 $("#aa").hide();
 $("#bb").hide();
 $("#cc").hide();
 $("#dd").hide();
 $("#ee").hide();
 $("#ff").hide();
 $("#gg").hide();
 $("#hh").hide();
 $("#ii").hide();
 $("#jj").hide();
 $("#kk").hide();
 $("#ll").hide();
 $("#mm").hide();
 $("#nn").hide();

 }

 hide_opt();
 
 $("#search").focus(function(){
 	$("#search_option_im").fadeIn(100);
 });
 
 $("#search_option_im").hide();
 
		$("input[class='chkbox']").change(function() {
           
			  $("#search_option_im").fadeIn(200);
			//  $("#a").fadeIn();
			hide_opt();
			
            if ($("input[name='aa']:checked").val() == 'aa')
                $("#aa").fadeIn(200);
			
			if ($("input[name='bb']:checked").val() == 'bb')
                $("#bb").fadeIn("first");
			
			if ($("input[name='cc']:checked").val() == 'cc')
                $("#cc").fadeIn("first");
			
			if ($("input[name='dd']:checked").val() == 'dd')
                $("#dd").fadeIn("first"); 
			
			if ($("input[name='ee']:checked").val() == 'ee')
                $("#ee").fadeIn("first"); 
			
			if ($("input[name='ff']:checked").val() == 'ff')
                $("#ff").fadeIn("slow"); 
			
			if ($("input[name='gg']:checked").val() == 'gg')
                $("#gg").fadeIn("slow");
			
			if ($("input[name='hh']:checked").val() == 'hh')
                $("#hh").fadeIn("slow");
				
			if ($("input[name='ii']:checked").val() == 'ii')
                $("#ii").fadeIn("slow");
				
			if ($("input[name='jj']:checked").val() == 'jj')
                $("#jj").fadeIn("slow");
				
			if ($("input[name='kk']:checked").val() == 'kk')
                $("#kk").fadeIn("slow");
				
			if ($("input[name='ll']:checked").val() == 'll')
                $("#ll").fadeIn("slow");
				
			if ($("input[name='mm']:checked").val() == 'mm')
                $("#mm").fadeIn("slow");
				
			if ($("input[name='nn']:checked").val() == 'nn')
                $("#nn").fadeIn("slow");
			
	
        });
		
		

			$('#order_id').on("change", function() {
			var q = $(this).val();
			var user_id="<?php echo $_SESSION['SESS_MEMBER_ID']; ?>"
			$('#result').fadeOut('first');
				$.get("im_order_for_om.php?order_id="+q +"&user_id="+user_id, function(data){
					if(q){
						
						$(".results").html(data);
						$('#result').fadeIn('first');
					} else {

						$(".results").html("");
						
					}
				});
			});
			
			
			
						
						$('#cd_date_from').datepicker({
						format: 'yyyy-mm-dd'
						}).on('changeDate', function(ev) {
							 $('#cd_date_from')[0].focus();
							  $(this).datepicker("hide");						 
						});  
			
			
						$('#cd_date_to').datepicker({
						format: 'yyyy-mm-dd'
						}).on('changeDate', function(ev) {
							 $('#cd_date_to')[0].focus();
							 $(this).datepicker("hide");
						});  
						
						
						$('#pd_date_from').datepicker({
						format: 'yyyy-mm-dd'
						}).on('changeDate', function(ev) {
							 $('#pd_date_from')[0].focus();
							  $(this).datepicker("hide");
							 
						});  
						
						$('#pd_date_to').datepicker({
						format: 'yyyy-mm-dd'
						}).on('changeDate', function(ev) {
							 $('#pd_date_to')[0].focus();
							  $(this).datepicker("hide");
							 
						});  
						
						
			
			
			
});

</script>