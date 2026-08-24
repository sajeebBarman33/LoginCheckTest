

<?php

function om_form(){
	$user_id=$_SESSION['SESS_MEMBER_ID'];
	?>

	<div class="sidebar">

		<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >

		<ul>
			
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			
			<li><a href="home.php?m=om_search"><img alt="" src="images/search.png" title="Search"></a></li>
			
			<button type="submit" id="om_data" value="Save">
						<li><a  id="save"><img alt="" src="images/save.png" title="Save"></a></li>
			</button>
			<li>
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
			</li>
		</ul>

	</div>

<div class="main-area">

			
	<div class="table-content">
		
				<input type="hidden" name="sql" value="om_data_submit_for_save">
				<input type="hidden" name="action" value="Save">
				<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
				
		
		<div class="container-fluid">
		<div class="row-fluid">
			<div class="span3">
			
				<div class="widget">
					<div class="widget-title">
						<h5>SELECT RELEASED ORDER ID</h5>
					</div>
			
						<div class="padded">					
							<select id="order_id" name="order_id" class="input">
							<option>
								
							</option>
							<?php
					
							include('admin/connection.php');

								$sql="SELECT a.* FROM tbl_released_order_om a WHERE order_id not in(Select order_id from tbl_om_data) order by order_id desc";
								
								$rs=odbc_exec($conn_db,$sql);
								if(!$rs)
									{exit("Error in SQL".$rs);}
									
										while (odbc_fetch_row($rs))
										{
											//$sl=odbc_result($rs,"sl");
											$order_id=odbc_result($rs,"order_id");
											$apex_sales_part=odbc_result($rs,"apex_sales_part");
											
											echo '<option value="'.$order_id.'">'.$order_id.' -- '. $apex_sales_part.'</option>';			
										}
										
							?>
							
						</select>	
					
					</div>
				
				</div>
				
				
				
				<div class="widget">
					<div class="widget-title">
						<h5>OM Entry Form</h5>
					</div>
			
					<div class="padded">
					<table> <tr>
							<td  >Shop Order Generate On Date</td></tr>
						<tr><td ><input type="text" class="datepicker" id="cwd_date" name="cwd_date" placeholder="yyyy-mm-dd" required="required"/></td></tr>
						
						<tr><td><div id="shop_order" class="btn">Generate New Shop Order No</div></td></tr>
						
						<tr><td >Shop Order No</td></td></tr>
						<tr><td> <input type="text" class="" id="shop_order_no" name="shop_order_no" /></td></tr>
					
					
						<tr><td  >Work Status</td></tr>
						<tr><td ><select name="work_status" id="work_status" >
							<option value="Excel"> Excel </option>
							<option value="IFS"> IFS </option>
						</select></td>
						</tr>
						<tr><td >IFS Entry Date</td></td></tr>
						<tr><td ><input type="text" class="datepicker" id="ifs_entry_date" name="ifs_entry_date" placeholder="yyyy-mm-dd" /></td></tr>

						<tr><td >Technical Sheet Status</td></td></tr>
						<tr><td ><select name="technical_sheet_status" id="technical_sheet_status" >
								<option value="Not Started"> Not Started </option>
									<option value="Send to IM"> Send to IM </option>
									<option value="Under Review"> Under Review </option>
									<option value="Delivered to Floor"> Delivered to Floor </option>
						</select></td>
						</tr>
						
						<tr><td >OM Status</td></td></tr>
						<tr><td ><select name="om_status" id="om_status" >
							<option value="IN PROCESS"> IN PROCESS </option>
							<option value="COMPLETE"> COMPLETE </option>
						</select></td>
						</tr>

						<tr><td >Packing Information</td></td></tr>
						<tr><td ><select name="packing_status" id="packing_status" >
							<option value="AVAILABLE"> AVAILABLE </option>
							<option value="NOT "> NOT AVAILABLE </option>
						</select></td>
						</tr>
						
						<tr><td >Cutting Knife </td></td></tr>
						<tr><td ><select name="cutting_knife" id="cutting_knife" >
							<option value="New"> New </option>
							<option value="Old"> Old </option>
						</select></td>
						</tr>
						<tr><td >Remarks</td></td></tr>
						<tr><td> <input type="text" class="" id="om_remarks" name="om_remarks" /></td></tr>

					</table>
					</div>
				</div>
			</div>
				</form>
			
			<div class="span9">
				<div class="widget">
					<div class="widget-title">
						<h5>Order Details</h5>
					</div>
			
					<div class="padded">
						<div id="result" class="results">
						</div>
					
					</div>
				</div>
			</div>
			
			
		</div>
		</div>
	</div>
</div>

					
<?php


}


function om_data_submit_for_save(){


include('admin/connection.php');
		$Return = odbc_autocommit($conn_db, FALSE);


		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];

		$action=$_POST['action'];
		$order_id=clean($_POST['order_id']);

		$cwd_date=clean($_POST['cwd_date']);
		$shop_order_no=clean($_POST['shop_order_no']);
		$work_status=clean($_POST['work_status']);
		$ifs_entry_date=clean($_POST['ifs_entry_date']);
		$technical_sheet_status=clean($_POST['technical_sheet_status']);
		$om_status=clean($_POST['om_status']);
		$packing_status=clean($_POST['packing_status']);
		$cutting_knife=clean($_POST['cutting_knife']);
		$om_remarks=clean($_POST['om_remarks']);
		$user_id= $_SESSION["SESS_MEMBER_ID"];
		$entry_date= date('Y-m-d H:i:s');

		
		if(SeekRecord("tbl_om_data","shop_order_no='$shop_order_no'")==True)
			{
				$msg="Please check shop order No".$shop_order_no. ". It may be duplicate";
				message($msg);
				goto see_error;
			
			}

		
		if(isset($action)){
			
			$sql="INSERT INTO tbl_om_data(
				order_id, cwd_date, shop_order_no, work_status, ifs_entry_date, technical_sheet_status,
				 om_status, packing_status, cutting_knife, om_remarks,
				 user_id, entry_date
				)
				VALUES(
				$order_id, '$cwd_date', '$shop_order_no', '$work_status', '$ifs_entry_date', '$technical_sheet_status',
				 '$om_status', '$packing_status', '$cutting_knife', '$om_remarks', 
				 '$user_id', '$entry_date'
				)";
				
				odbc_exec($conn_db,$sql);
				
				/* START UPDATE tbl_order FOR OM */
				
				$SQL="UPDATE tbl_order SET shop_order_no='$shop_order_no', cwd_date='$cwd_date' WHERE order_id=$order_id";			
				odbc_exec($conn_db,$SQL);
			
				/* END UPDATE tbl_order FOR OM */
			
			/* START UPDATE tbl_released_order_om FOR OM */
				
				$SQL="UPDATE tbl_released_order_om SET shop_order_no='$shop_order_no', cwd_date='$cwd_date' WHERE order_id=$order_id";			
				odbc_exec($conn_db,$SQL);
			
			/* END UPDATE tbl_released_order_om FOR OM */
			

		}


	
		if (!odbc_error()){
		odbc_commit($conn_db);
			echo '<script language="javascript">alert("Order '.$order_id.' in OM Table Save Successfully");	</script>';
			
		
		
		}else
		{
			see_error:				
				odbc_rollback($conn_db);
				echo '<script language="javascript">alert("Operation Fail");	</script>';
		}
		odbc_close($conn_db);

}

function om_data_search(){
?>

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
			<div class="span12">
			
				
				
				
				<div class="widget">
					<div class="widget-title">
						<h5>OM Data List for Update Form</h5>
					</div>
			
					<div class="padded">
					
					<?php
					
											
					include('admin/connection.php');
					$user_id= $_SESSION['SESS_MEMBER_ID'];
					$sql="SELECT a.sl, a.order_id, a.cwd_date, a.shop_order_no, a.work_status, a.ifs_entry_date, a.technical_sheet_status,
				 a.om_status, a.packing_status, a.cutting_knife, a.om_remarks,
				 a.user_id, a.entry_date FROM tbl_om_data a join tbl_released_order_om b on a.order_id=b.order_id where a.om_status='IN PROCESS' and b.order_status=1 ";
						
						$rs=odbc_exec($conn_db,$sql);
						if(!$rs)
							{exit("Error in SQL".$rs);}
						
							$count= odbc_num_rows($rs);
							echo '<div class="headerbar"><h5> Total '.$count. ' record/s found.</h5></div>';
							
							echo "<table class='table' id='order_summary'>";
							echo "<tr><th>Order ID</th>";
							echo "<th>shop_order_no</th>";
							echo "<th>work_status</th>";
							
							echo "<th width='70px'>Action</th><tr>";
							
							while (odbc_fetch_array($rs)){
							
							$sl=odbc_result($rs,"sl");
							$order_id=odbc_result($rs,"order_id");
							$cwd_date=odbc_result($rs,"cwd_date");
							$work_status=odbc_result($rs,"work_status");
							$shop_order_no=odbc_result($rs,"shop_order_no");

							echo "<tr><td>".$order_id."</td>";
							echo "<td>".$shop_order_no."</td>";
							echo "<td>".$work_status."</td>";
							
							echo "<td><form method='POST' action='home.php' id='om_data_edit' name='om_data_edit'><input type='hidden' name='sql' value='om_data_update_form'>
							<input type='hidden' name='action' value='Update'><input type='hidden' name='order_id' id='order_id' value='".$order_id."'><button type='submit' name='submit' value='Edit'>Edit</button></form></td><tr>";
					
					}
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


function om_data_update_form(){
	$user_id=$_SESSION['SESS_MEMBER_ID'];
	$order_id=$_POST['order_id'];
	
	
	include('admin/connection.php');
					
					$sql="SELECT sl, order_id, cwd_date, shop_order_no, work_status, ifs_entry_date, technical_sheet_status,
				 om_status, packing_status, cutting_knife, om_remarks,
				 user_id, entry_date FROM tbl_om_data where  order_id=$order_id ";
						
						$rs=odbc_exec($conn_db,$sql);
						if(!$rs)
							{exit("Error in SQL".$rs);}
						
							$count= odbc_num_rows($rs);
							
							while (odbc_fetch_array($rs)){
								
								$sl=odbc_result($rs,"sl");
								$order_id=odbc_result($rs,"order_id");
								$cwd_date=odbc_result($rs,"cwd_date");
								$shop_order_no=odbc_result($rs,"shop_order_no");
								$work_status=odbc_result($rs,"work_status");
								$ifs_entry_date=odbc_result($rs,"ifs_entry_date");
								if($ifs_entry_date=='1970-01-01'){
								$ifs_entry_date='';
								}
								$technical_sheet_status=odbc_result($rs,"technical_sheet_status");
								$om_status=odbc_result($rs,"om_status");
								$packing_status=odbc_result($rs,"packing_status");
								$cutting_knife=odbc_result($rs,"cutting_knife");
							}
							
							
					$query_str="SELECT SO.ORDER_NO, SO.RELEASE_NO, SO.SEQUENCE_NO, SO.EARLIEST_START_DATE , SO.CLOSE_DATE from ifsapp.SHOP_ORD so where SO.ORDER_NO='$shop_order_no'";
					
					$res=odbc_exec($conn_ifs,$query_str);
					while(odbc_fetch_row($res)){
						$EARLIEST_START_DATE=date("Y-m-d",strtotime(odbc_result($res,'EARLIEST_START_DATE')));
						if($EARLIEST_START_DATE=='1970-01-01'){
						$EARLIEST_START_DATE='';
						}
					}
	
	?>
     


	<div class="sidebar">

		<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >

		<ul>
			
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			
			<li><a href="home.php?m=om_search"><img alt="" src="images/search.png" title="Search"></a></li>
			
			<button type="submit" id="om_data" value="Save">
						<li><a  id="save"><img alt="" src="images/save.png" title="Save"></a></li>
			</button>
			<li>
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
			</li>
		</ul>

	</div>

<div class="main-area">

			
	<div class="table-content">
		
				<input type="hidden" name="sql" value="om_data_submit_for_update">
				<input type="hidden" name="action" value="Update">
				<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
				
		
		<div class="container-fluid">
		<div class="row-fluid">
			<div class="span3">
			
				<div class="widget">
					<div class="widget-title">
						<h5>OM Data Update Form</h5>
					</div>
			
					<div class="padded">
					order Id :<input type="text" name="order_id" id="order_id" readonly class="input-small" value="<?php echo $order_id; ?>" /> <a href="#" id="order_detail" title="View IM Data Details">View IM Data</a>
					<table> <tr>
							<td  >Shop Order Generate on date</td></tr>
						<tr><td ><input type="text" class="datepicker" id="cwd_date" name="cwd_date" readonly="readonly" value="<?php echo date('Y-m-d', strtotime($cwd_date)); ?>" required="required"/></td></tr>
						
						<tr><td><div id="shop_order" class="btn">Generate New Shop Order No</div></td></tr>
						
						<tr><td >Shop Order No</td></td></tr>
						<tr><td> <input type="text" class="" id="shop_order_no" name="shop_order_no" value="<?php echo $shop_order_no; ?>" /></td></tr>
						
						<tr><td class="label label-success"> IFS Start Date :</td>
						</tr>
					<tr class="alert alert-success"><td >  <?php echo $EARLIEST_START_DATE; ?></td></tr>
					
					
						<tr><td  >Work Status</td></tr>
						<tr><td ><select name="work_status" id="work_status" >
							<option value="<?php echo $work_status; ?>"> <?php echo $work_status; ?> </option>
							<option value="Excel"> Excel </option>
							<option value="IFS"> IFS </option>
						</select></td>
						</tr>
						<tr><td >IFS Entry Date</td></td></tr>
						<tr><td ><input type="text" class="datepicker" id="ifs_entry_date" name="ifs_entry_date"  value="<?php echo $ifs_entry_date; ?>" readonly="readonly"/></td></tr>

						<tr><td >Technical Sheet Status</td></td></tr>
						<tr><td ><select name="technical_sheet_status" id="technical_sheet_status" >
						<option value="<?php echo $technical_sheet_status; ?>"> <?php echo $technical_sheet_status; ?> </option>
								<option value="Not Started"> Not Started </option>
									<option value="Send to IM"> Send to IM </option>
									<option value="Under Review"> Under Review </option>
									<option value="Delivered to Floor"> Delivered to Floor </option>
						</select></td>
						</tr>
						
						<tr><td >OM Status</td></td></tr>
						<tr><td ><select name="om_status" id="om_status" >
						<option value="<?php echo $om_status; ?>"> <?php echo $om_status; ?> </option>
							<option value="IN PROCESS"> IN PROCESS </option>
							<option value="COMPLETE"> COMPLETE </option>
						</select></td>
						</tr>

						<tr><td >Packing Information</td></td></tr>
						<tr><td ><select name="packing_status" id="packing_status" >
						<option value="<?php echo $packing_status; ?>"> <?php echo $packing_status; ?> </option>
							<option value="AVAILABLE"> AVAILABLE </option>
							<option value="NOT "> NOT AVAILABLE </option>
						</select></td>
						</tr>
						
						<tr><td >Cutting Knife </td></td></tr>
						<tr><td ><select name="cutting_knife" id="cutting_knife" >
						<option value="<?php echo $cutting_knife; ?>"> <?php echo $cutting_knife; ?> </option>
							<option value="New"> New </option>
							<option value="Old"> Old </option>
						</select></td>
						</tr>
						<tr><td >Remarks</td></td></tr>
						<tr><td> <input type="text" class="" id="om_remarks" name="om_remarks" /></td></tr>

					</table>
					</div>
				</div>
			</div>
				</form>
						<div class="span9">
				<div class="widget">
					<div class="widget-title">
						<h5>Order Details</h5>
					</div>
			
					<div class="padded">
						<div id="result" class="results">
						</div>
					
					</div>
				</div>
			</div>
			
			
		</div>
		</div>
	</div>
</div>
						
					
<?php
					
				
}



function om_data_submit_for_update(){


include('admin/connection.php');
		$Return = odbc_autocommit($conn_db, FALSE);


		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		
		$_SESSION['prevFormID'] = $_POST['user_from_id'];

		$action=$_POST['action'];
		$order_id=clean($_POST['order_id']);

		$cwd_date=date("Y-m-d",strtotime(clean($_POST['cwd_date'])));
		
		$shop_order_no=clean($_POST['shop_order_no']);
		$work_status=clean($_POST['work_status']);
		$ifs_entry_date=clean($_POST['ifs_entry_date']);
		$technical_sheet_status=clean($_POST['technical_sheet_status']);
		$om_status=clean($_POST['om_status']);
		$packing_status=clean($_POST['packing_status']);
		$cutting_knife=clean($_POST['cutting_knife']);
		$om_remarks=clean($_POST['om_remarks']);
		$user_id= "Update By ". $_SESSION["SESS_MEMBER_ID"]."".date('Y-m-d H:i:s');
		
		
		if(SeekRecord("tbl_om_data","shop_order_no='$shop_order_no' and order_id<>$order_id")==True)
			{
				$msg="Please check shop order No".$shop_order_no. ". It may be duplicate";
				message($msg);
				goto see_error;
			
			}

		

		if(isset($action) && $action=="Update"){
			
			$sql="UPDATE tbl_om_data
				  SET
				 cwd_date='$cwd_date'
				, shop_order_no='$shop_order_no'
				, work_status='$work_status'
				, ifs_entry_date='$ifs_entry_date'
				, technical_sheet_status='$technical_sheet_status'
				, om_status='$om_status'
				, packing_status='$packing_status'
				, cutting_knife='$cutting_knife'
				, om_remarks='$om_remarks'
				, user_id='$user_id'
				WHERE order_id=$order_id ";
				
				odbc_exec($conn_db,$sql);
				
				
				/* START UPDATE tbl_order FOR OM */
				
				$SQL="UPDATE tbl_order SET shop_order_no='$shop_order_no', cwd_date='$cwd_date' WHERE order_id=$order_id";			
				odbc_exec($conn_db,$SQL);
			
				/* END UPDATE tbl_order FOR OM */
				
				/* START UPDATE tbl_released_order_om FOR OM */
				
				$SQL="UPDATE tbl_released_order_om SET shop_order_no='$shop_order_no', cwd_date='$cwd_date' WHERE order_id=$order_id";			
				odbc_exec($conn_db,$SQL);
			
				/* END UPDATE tbl_released_order_om FOR OM */
				

		}


	
		if (!odbc_error()){
		odbc_commit($conn_db);
			echo '<script language="javascript">alert("Order '.$order_id.' in OM Table update Successfully");	</script>';
		
		}else
		{
			see_error:
			
			odbc_rollback($conn_db);
			echo '<script language="javascript">alert("Operation Fail");	</script>';
		}
		odbc_close($conn_db);

}


// om search form



function om_order_search_form(){

	$user_id=$_SESSION['SESS_MEMBER_ID'];
	?>

	<div class="sidebar">

		<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="im_order_release" id="im_order_release" autocomplete="off" onKeyPress="return disableEnterKey(event)" >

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

		<div class="headerbar">
			<div style="padding:1px;">
				<h4> Search Form</h4>
			</div>
		</div>		
		
				<input type="hidden" name="sql" value="im_order_release_submit">
				
				<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
				
		
		<div class="container-fluid">
		<div class="row-fluid">
			<div class="span3">
				<div class="widget">
					<div class="widget-title">
						<h5>Select Order</h5>
					</div>
			
					<div class="padded">					
					<table>
						<tr>
							<td> Search From </td>
							<td>
							<select name="field_name" id="field_name" class="input-medium">
								<option value="order_id"> Order ID </option>
								<option value="shop_order_no"> Shop Order No </option>
								<option value="work_status"> Work Status </option>
								<option value="om_status"> OM Status </option>
								
							</select>	
							</td>
						</tr>
						<tr>
							<td> Like </td>
							<td> <input type="text" required="required" id="search" class="input-medium" name="search" /> </td>
						</tr>
					</table>
		

				
					</div>
				</div>

			</div><!--div span3-->
			
			<div class="span9" id="result_order_details">
				<div class="widget">
					<div class="widget-title">
						<h5>Search Result/s</h5>
					</div>
			
					<div class="padded">
						<div id="om_search_result" class="om_search_result">
						</div>
					
					</div>
				</div>
			
			
			</div><!--span9-->
		</div><!-- div row fluid-->
		</div>
	</div>
</div>

<?php


}




///************************ Order Release


function om_order_release(){
	$user_id=$_SESSION['SESS_MEMBER_ID'];
	?>

	<div class="sidebar">

		<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="om_order_release" id="om_order_release" autocomplete="off" onKeyPress="return disableEnterKey(event)" >

		<ul>
			
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			
			<li><a href="home.php?m=om_search"><img alt="" src="images/search.png" title="Search"></a></li>
			
			<button type="submit" id="om_release" value="Save" title="Release">
				<li><a><img alt="Release" src="images/datatransfer.png" ></a></li>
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
				<h4>OM Order Transfer to MRP</h4>
			</div>
		</div>		
		
				<input type="hidden" name="sql" value="om_order_release_submit">
				
				<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
				
		
		<div class="container-fluid">
		<div class="row-fluid">
			<div class="span2">
				<div class="widget">
					<div class="widget-title">
						<!--h5>Select Order ID</h5-->
						<h5>Please Enter Order Id</h5>
					</div>
			
					<div class="padded">
							<input type="text" id="txt_om_ord_id" name="order_id" class="input-medium"  onkeypress="return isNumberKey(event)" />
							<a href="#" class="btn" id="release_item_dtls">View Details</a>
							
							
							<!--
							<select id="om_ord_id" name="order_id" class="input-medium">
							<option>
								
							</option>
							<?php
							/*
							include('admin/connection.php');

								$sql="select * from tbl_om_data where om_status='complete'";
								
								$rs=odbc_exec($conn_db,$sql);
								if(!$rs)
									{exit("Error in SQL".$rs);}
									
										while (odbc_fetch_row($rs))
										{
											//$sl=odbc_result($rs,"sl");
											$order_id=odbc_result($rs,"order_id");
											
											echo '<option value="'.$order_id.'">'.$order_id.'</option>';			
										}
									*/
							?>
							
						</select>	
					-->
					</div>
				</div>

			</div><!--div span3-->
			
			<div class="span10" id="om_order_details">
				<div class="widget">
					<div class="widget-title">
						<h5>Order Details</h5>
					</div>
			
					<div class="padded">
						<div id="result_for_mrp" class="result_for_mrp">
						</div>
					
					</div>
				</div>
			
			
			</div><!--span9-->
		</div><!-- div row fluid-->
		</div>
		
<?php
		
		}

		
		
function om_order_release_submit(){


include('admin/connection.php');


	$order_id=clean($_POST['order_id']);
	
	if(SeekRecord("tbl_om_data","order_id=$order_id")==false){
	
		message("id ".$order_id ."is not valid. Please try with valid id.");
		return;
	}
	
	$Return = odbc_autocommit($conn_db, FALSE);


		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];
		
		
		
		$release_status= ReturnFieldValue("tbl_om_data","order_id=$order_id","release_status");
		if($release_status==""){
			$release_status="RELEASED";
		}else{
			$release_status="RELEASED APPEND";
		}
		
		// Update IM Status
		
		$sql="UPDATE tbl_om_data SET release_status='$release_status' WHERE order_id=$order_id";
		odbc_exec($conn_db,$sql);
	
	
		if(SeekRecord("tbl_om_data_for_mrp","order_id=$order_id")==true)
		{
			$sql_del="DELETE FROM  tbl_om_data_for_mrp_history WHERE order_id=$order_id";
			odbc_exec($conn_db,$sql_del); 
			
			
			$sql="INSERT INTO tbl_om_data_for_mrp_history SELECT * FROM tbl_om_data_for_mrp WHERE order_id=$order_id";
			odbc_exec($conn_db,$sql); 
			
			
			$sql_del="DELETE FROM  tbl_om_data_for_mrp WHERE order_id=$order_id";
			odbc_exec($conn_db,$sql_del);
			
		}else{
		
		$sql="INSERT INTO tbl_om_data_for_mrp_history SELECT * FROM tbl_om_data_for_mrp WHERE order_id=$order_id";
		odbc_exec($conn_db,$sql);
		
		}
		
		
		// Insert Data For OM in 3 table
		
		$sql="INSERT INTO tbl_om_data_for_mrp SELECT * FROM tbl_om_data WHERE order_id=$order_id";
		odbc_exec($conn_db,$sql);
	
	
		if (!odbc_error()){
		odbc_commit($conn_db);
			echo '<script language="javascript">alert("Order '.$order_id.' '. $release_status .'Successfully");	</script>';

		}else
		{
			odbc_rollback($conn_db);
			echo '<script language="javascript">alert("Operation Fail");	</script>';
		}
		odbc_close($conn_db);
	
}



function om_shop_order_process(){
?>
<!-- Temporarily stop for check. 
-->

		<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="sql_om_shop_order_process_submit">
		<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
		
	<div class="sidebar">
		<ul>
			
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
			<li><a href="home.php?m=om_search"><img alt="" src="images/search.png" title="Search"></a></li>
			
				<button type="submit" id="om_data" value="Save">
						<li><a  id="save"><img alt="" src="images/save.png" title="Save"></a></li>
			</button>
		
			
			<li>
			
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
			</li>
		</ul>

	</div>

<div class="main-area">

			
	<div class="table-content">
		
		<div class="container-fluid">
		<div class="row-fluid">
			<div class="span12">
			
				
				<div class="widget">
					<div class="widget-title">
						<h4>IM RELEASED DATA FOR OM PROCESS</h4>

					</div>
			
					<div class="padded">
					
					<?php
					/*shop order generate and update */
					shop_order_process();	
					
					
					include('admin/connection.php');
					/*** GET MAX Shop order no
					**/
					
					$max_val='';
					$shop_order_sl=$max_val;
					$order_sl=1;
					$prev_cust_code='';
					$prev_pwd_date='';
					$season='';
					$prop_shop_order_no='';
					/*get max shop*/
					
					
					$user_id= $_SESSION['SESS_MEMBER_ID'];
					$sql="SELECT tp.*, s.group_no
					, s.upper_leather_1, s.outsole_article, s.price, s.currency, s.size_region, s.ord_season_year, s.ord_season
					 FROM temp_tbl_for_shop_order_process tp left outer join view_im_order_with_sample s on tp.order_id=s.order_id ORDER BY tp.cust_code, tp.cd_date";
						
						$rs=odbc_exec($conn_db,$sql);
						if(!$rs)
							{exit("Error in SQL".$rs);}
						
							$count= odbc_num_rows($rs);
							echo '<div><a class="btn btn-primary" href="http://192.168.11.106:8080/U1_OMS/OrderDownloadForIFS" target="_blank"> Download Shop Order For IFS</a></div>';

							echo '<div class="headerbar"><h5> Total '.$count. ' record/s found.</h5></div>';
							
						if($count>0){	
						$i=0;
							echo "<table width=100% border=1 id='order_summary'>";
							echo "<tr><th>";
							echo "Order ID</th>";
							echo "<th>Cust Name</th>";
							echo "<th>CD Date</th>";
							echo "<th>Shop order Base date</th>";
							echo "<th>Shop Order No</th>";
							echo "<th>SO Code</th>";
							echo "<th>Apex Sales Part</th>";
							echo "<th>Group No</th>";
							
							/*echo "<th>Old Article</th>";*/
							echo "<th>Last</th>";
							/*echo "<th>Order Type</th>";*/
							echo "<th>Quantity</th>";

							echo '
							<th>Upper Leather 1</th>
							<th>Outsole Article</th>
							<th>Currency</th>
							<th>Price</th>
							<th>Size Region</th>
							<th>Season</th>
							<th>Season Year</th>

							';

							echo "</tr>";

						/*	echo "<th style='visibility:hidden;'>T.S Status</th>";
							echo "<th  style='visibility:hidden;'>Packing Status</th>";
							echo "<th  style='visibility:hidden;'>Cutting Knife</th>";
							
							echo "<th  style='visibility:hidden;'>Remarks</th>";*/
							
							while (odbc_fetch_array($rs)){
							
							$sl=odbc_result($rs,"sl");
							$order_id=odbc_result($rs,"order_id");
							$cust_code=odbc_result($rs,"cust_code");
							$cust_name=odbc_result($rs,"cust_name");
							$cd_date= date('Y-m-d', strtotime(odbc_result($rs,"cd_date")));
							$cwd_date=date('Y-m-d', strtotime(odbc_result($rs,"cwd_date")));
							$shop_order_no=odbc_result($rs,"shop_order_no");
							$apex_sales_part=odbc_result($rs,"apex_sales_part");
							$group_no=odbc_result($rs,"group_no");
							$old_apex_aritcle=odbc_result($rs,"old_apex_aritcle");
							$last=odbc_result($rs,"last");
							$order_type=odbc_result($rs,"order_type");

							$upper_leather_1=odbc_result($rs, "upper_leather_1");
							$outsole_article=odbc_result($rs, "outsole_article");
							$price=odbc_result($rs, "price");
							$currency=odbc_result($rs, "currency");
							$user_id=odbc_result($rs, "user_id");
							$ord_season_year=odbc_result($rs, "ord_season_year");
							$ord_season=odbc_result($rs, "ord_season");
							$size_region=odbc_result($rs, "size_region");

							
							$totalqty=ReturnFieldValue("tbl_order","order_id=$order_id","totalqty");
							
							echo "<tr><td><input type='checkbox' name='checkbox[]' value='".$i."' checked></input>";
							echo "<input type='hidden' name='order_id".$i."' class='input-small' value='".$order_id."'></input>".$order_id."</td>";
							echo "<td>".$cust_name."</td>";
							echo "<td>".$cd_date."</td>";
							echo "<td><input type='text' class='input-small' id='cwd_date' name='cwd_date".$i."' value='".$cwd_date."'></td>";
							echo "<td><input type='text' name='shop_order_no".$i."' class='input-small' value='".$shop_order_no."'></input>
							<td>". encode_soCode($shop_order_no)."</td>
								<td>".$apex_sales_part."</td>
								<td>".$group_no."</td>
								<td>".$last."</td>
								
								";
							
							echo "<td>".$totalqty."</td>";
							echo "
							<td>".$upper_leather_1."</td>
							<td>".$outsole_article."</td>
							<td>".$currency."</td>
							<td>".$price."</td>
							<td>".$size_region."</td>
							<td>".$ord_season."</td>
							<td>".$ord_season_year."</td>
							";

							echo '<td>
								<input type="hidden"  class="input-small" name="technical_sheet_status'.$i.'" id="technical_sheet_status">
								<input type="hidden" name="packing_status'.$i.'" id="packing_status" >
								<input type="hidden" name="cutting_knife'.$i.'" id="cutting_knife">
								<input type="hidden" id="om_remarks" name="om_remarks'.$i.'">
							</td>';
						/*
							echo'<td style="visibility:hidden;"><input type="hidden"  class="input-small" name="technical_sheet_status'.$i.'" id="technical_sheet_status" >
								
										<option value="Not Started"> Not Started </option>
										<option value="Send to IM"> Send to IM </option>
										<option value="Under Review"> Under Review </option>
										<option value="Delivered to Floor"> Delivered to Floor </option>
								</select></td>';
						echo '<td  style="visibility:hidden;"><select name="packing_status'.$i.'" id="packing_status" class="input-small" >
						
							<option value="AVAILABLE"> AVAILABLE </option>
							<option value="NOT "> NOT AVAILABLE </option>
						</select></td>';
						$selected="SELECTED";
						echo '<td  style="visibility:hidden;"><select name="cutting_knife'.$i.'" id="cutting_knife" class="input-small" >
						
							<option value="New" '; if($order_type=="NEW"){ echo $selected;} echo ' > New </option>
							<option value="Old" ';if($order_type!="NEW"){ echo $selected;} echo '> Old </option>
						</select></td>';
						echo '<td  style="visibility:hidden;"> <input type="text" class="input-small" id="om_remarks" name="om_remarks'.$i.'" /></td>';*/
	
						echo "<tr>";
					$i++;
						}
						echo "</table>";
					}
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



function process_shop_order_data_save(){
	require('admin/connection.php');
	
		$Return = odbc_autocommit($conn_db, FALSE);

		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];
		$complete_id='';
		foreach($_POST['checkbox'] as $i)
		{
			
			$order_id				=clean($_POST['order_id'.$i]);
			$cwd_date				=clean($_POST['cwd_date'.$i]);
			$shop_order_no			=clean($_POST['shop_order_no'.$i]);
			$technical_sheet_status	=clean($_POST['technical_sheet_status'.$i]);
			$om_status				="COMPLETE";
			$packing_status			=clean($_POST['packing_status'.$i]);
			$cutting_knife			=clean($_POST['cutting_knife'.$i]);
			$om_remarks				=clean($_POST['om_remarks'.$i]);
			$user_id				= $_SESSION["SESS_MEMBER_ID"];
			$entry_date				= date('Y-m-d H:i:s');
			
			$complete_id.=','.$order_id;
			
			if(SeekRecord("tbl_om_data","shop_order_no='$shop_order_no'")==True)
			{
				$msg="Please check shop order No".$shop_order_no. ". It may be duplicate";
				message($msg);
				goto see_error;
			
			}

			

				/*INSERT INTO OM Table*/
				$sql="INSERT INTO tbl_om_data(
					order_id, cwd_date, shop_order_no,  technical_sheet_status,
					 om_status, packing_status, cutting_knife, om_remarks,
					 user_id, entry_date
					)
					VALUES(
					$order_id, '$cwd_date', '$shop_order_no', '$technical_sheet_status',
					 '$om_status', '$packing_status', '$cutting_knife', '$om_remarks', 
					 '$user_id', '$entry_date'
					)";
				
					odbc_exec($conn_db,$sql);
					
					$SO_CODE=encode_soCode($shop_order_no);
					
				/* START UPDATE tbl_order FOR OM */
				
	 			$SQL="UPDATE tbl_order SET shop_order_no='$shop_order_no', cwd_date='$cwd_date', SO_CODE='$SO_CODE' WHERE order_id in ($order_id)";			
				odbc_exec($conn_db,$SQL);
			
				/* END UPDATE tbl_order FOR OM */
	
				/* START UPDATE tbl_released_order_om FOR OM */
				
	 			$SQL="UPDATE tbl_released_order_om SET shop_order_no='$shop_order_no', cwd_date='$cwd_date', SO_CODE='$SO_CODE' WHERE order_id in ($order_id)";			
				odbc_exec($conn_db,$SQL);
			
				/* END UPDATE tbl_released_order_om FOR OM */
		
				
					/***Release form OM to MRP ****/
					fnc_om_release($order_id);
					
		}
					/**Delete form temporary table*/
					
					odbc_exec($conn_db,"DELETE FROM temp_tbl_for_shop_order_process");

		if (!odbc_error()){
		odbc_commit($conn_db);
		
			/**For excel export*/
			$order_id=substr($complete_id,1);
			//$Query="SELECT 
			//order_id,	po_ref_no,	shop_order_no,	apex_sales_part,	last,	cust_name,	cust_code,	cust_po_no,	cust_item_no,	order_receive_date,	order_entry_date,	cust_po_date,	cd_date,	upper_leather_1,	upper_leather_2,	upper_leather_3,	upper_leather_4,	upper_leather_5,	outsole_article,	totalqty,	size_region,	size31,	size32,	size33,	size34,	size35,	size36,	size37,	size38,	size39,	size40,	size41,	size42,	size43,	size44,	size45,	size46,	size47,	size48,	Priority,	socks,	lining,	lining2,	currency,	price,	im_user_id,	apex_code,	order_type,	sample_order_id,	sample_order_no,	pd,	sample_cat,	sample_cat_status,	pd_sl_no,	confirm_status,	old_apex_aritcle,	pre_shop_order_ref,	PI_no,	stampa_upper1,	stampa_upper2,	stampa_upper3,	stampa_upper4,	stampa_upper5,	stampa_lining1,	stampa_lining2,	stampa_socks,	stampa_sole,	rd_date,	pd_date,	agent_responsible,	im_status,	order_status,	om_user_id,	cwd_date,	work_status,	ifs_entry_date,	technical_sheet_status,	om_status,	packing_status,	cutting_knife,	om_remarks,	entry_date
			//FROM view_om where order_id in($order_id)";
			
			$Query="SELECT 
om.order_id,om.po_ref_no,om.shop_order_no,om.apex_sales_part,
s.group_no,
om.last,om.cust_name,om.cust_code,om.cust_po_no,om.cust_item_no,
CONVERT(VARCHAR(15),om.order_receive_date,106) order_receive_date,
CONVERT(VARCHAR(15),om.order_entry_date,106) order_entry_date,
CONVERT(VARCHAR(15),om.cust_po_date,106) cust_po_date,
CONVERT(VARCHAR(15),om.cd_date,106) cd_date,
om.upper_leather_1,om.upper_leather_2,om.upper_leather_3,
om.upper_leather_4,om.upper_leather_5,om.outsole_article,
om.totalqty,om.size_region,
case when om.size27=0 then '' else CAST(om.size27 AS char(10))  end size27,
case when om.size28=0 then '' else CAST(om.size28 AS char(10))  end size28,
case when om.size29=0 then '' else CAST(om.size31 AS char(10))  end size29,
case when om.size30=0 then '' else CAST(om.size31 AS char(10))  end size30,
case when om.size31=0 then '' else CAST(om.size31 AS char(10))  end size31,
case when om.size32=0 then '' else CAST(om.size32 AS char(10))  end size32,
case when om.size33=0 then '' else CAST(om.size33 AS char(10))  end size33,
case when om.size34=0 then '' else CAST(om.size34 AS char(10))  end size34,
case when om.size35=0 then '' else CAST(om.size35 AS char(10))  end size35,
case when om.size36=0 then '' else CAST(om.size36 AS char(10))  end size36,
case when om.size37=0 then '' else CAST(om.size37 AS char(10))  end size37,
case when om.size38=0 then '' else CAST(om.size38 AS char(10))  end size38,
case when om.size39=0 then '' else CAST(om.size39 AS char(10))  end size39,
case when om.size40=0 then '' else CAST(om.size40 AS char(10))  end size40,
case when om.size41=0 then '' else CAST(om.size41 AS char(10))  end size41,
case when om.size42=0 then '' else CAST(om.size42 AS char(10))  end size42,
case when om.size43=0 then '' else CAST(om.size43 AS char(10))  end size43,
case when om.size44=0 then '' else CAST(om.size44 AS char(10))  end size44,
case when om.size45=0 then '' else CAST(om.size45 AS char(10))  end size45,
case when om.size46=0 then '' else CAST(om.size46 AS char(10))  end size46,
case when om.size47=0 then '' else CAST(om.size47 AS char(10))  end size47,
case when om.size48=0 then '' else CAST(om.size48 AS char(10))  end size48,

om.Priority,
om.socks,om.lining,om.lining2,om.currency,om.price,om.im_user_id,om.apex_code,
om.sample_order_id,om.sample_order_no,om.pd,s.sample_cat,om.sample_cat_status,om.pd_sl_no,
om.confirm_status,om.old_apex_aritcle,om.pre_shop_order_ref,om.PI_no,
om.stampa_upper1,om.stampa_upper2,om.stampa_upper3,om.stampa_upper4,om.stampa_upper5,om.stampa_lining1,
om.stampa_lining2,om.stampa_socks,om.stampa_sole,om.rd_date,om.pd_date,om.agent_responsible,
om.im_status,om.order_status,om.om_user_id,om.cwd_date,om.work_status,om.ifs_entry_date,om.technical_sheet_status,
om_status,om.packing_status,om.cutting_knife,om.om_remarks,om.entry_date, s.SO_CODE
FROM view_om om left outer join view_im_order_with_sample s on s.order_id=om.order_id
 where om.order_id  in($order_id)";
				$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$Query;
				$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']='SHOP ORDER CREATE '.$entry_date;

			?>
			<script language="javascript">
			
			$(function(){
			var r= confirm("Released order from IM has been successfully saved in OM Table");
					location.href="write_excel.php";
					 target="_blank";
				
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



function shop_order_process(){


					include('admin/connection.php');
					/*** GET MAX Shop order no
					**/
					$sql="delete from temp_tbl_for_shop_order_process";
					 odbc_exec($conn_db,$sql);
					 
					$sql="INSERT INTO [temp_tbl_for_shop_order_process](
					   [order_id],[cust_code]  ,[cust_name],[cust_po_no]  ,[po_ref_no],[order_receive_date]  ,[cd_date],[cwd_date]
					  ,[shop_order_no],[work_status] ,[confirm_status]
					  ,[order_type],[Priority],[cust_item_no],[apex_sales_part],[old_apex_aritcle],[last], ord_season, ord_season_year
					  )
					  (SELECT  
					   [order_id] ,[cust_code] ,[cust_name] ,[cust_po_no] ,[po_ref_no]
					  ,[order_receive_date]  ,[cd_date] ,[cd_date] ,[shop_order_no]
					  ,[work_status] ,[confirm_status]
					  ,[order_type],[Priority],[cust_item_no],[apex_sales_part],[old_apex_aritcle],[last], ord_season, ord_season_year
					  FROM tbl_released_order_om WHERE order_id not in(select order_id from tbl_om_data) AND order_status=1   )";
					  
					odbc_exec($conn_db,$sql);
					 
					$prop_shop_order_no='';
					
					$user_id= $_SESSION['SESS_MEMBER_ID'];
					$sql="SELECT * FROM temp_tbl_for_shop_order_process ORDER BY cust_code, cd_date ";
						
						$rs=odbc_exec($conn_db,$sql);
						if(!$rs)
							{exit("Error in SQL".$rs);}
						
							$count= odbc_num_rows($rs);
				
						while (odbc_fetch_array($rs)){
							
							$sl=odbc_result($rs,"sl");
							$order_id=odbc_result($rs,"order_id");
							$cust_code=odbc_result($rs,"cust_code");
							$cust_name=odbc_result($rs,"cust_name");
							$cwd_date=date('Y-m-d', strtotime(odbc_result($rs,"cwd_date")));
							
							$table="view_for_shop_order_process";
							
							//$prop_shop_order_no=shop_order_generate($table,$cust_code,$cwd_date);
							
							
							$ord_season=ReturnFieldValue("tbl_released_order_om","order_id=$order_id","ord_season");
							$ord_season_year=ReturnFieldValue("tbl_released_order_om","order_id=$order_id","ord_season_year");
							$season=$ord_season.$ord_season_year;

							//$query_date = date('Y-m-d h:i:s');
							
							if($season==''){
								$prop_shop_order_no='';
							}else{
								if($cust_code=='JTCEXCOLLA01'){
									$prop_shop_order_no = jtShopOrder($table,$cust_code,$cwd_date,$ord_season,$ord_season_year,$order_id);
							
								}
								else{
									$prop_shop_order_no=shop_order_generate_season_predefined($table,$cust_code,$cwd_date,$ord_season,$ord_season_year);
								}
							}
							
							
							$query="UPDATE temp_tbl_for_shop_order_process SET shop_order_no='$prop_shop_order_no' where order_id=$order_id and (shop_order_no='' or shop_order_no is null) ";
							odbc_exec($conn_db,$query);
							
							}
							
}



	
function shop_order_generate($table,$cust_code,$cwd_date){
	
					include('admin/connection.php');
					
					/*** GET MAX Shop order no
					**/
					$cwd_yy='';
					$cwd_mm='';
					$season='';
					$season_year='';
					$preFix4=1000;
					$sl=0;
					$prev_cust_code='';
					$prev_pwd_date='';
					$season='';
					$prop_shop_order_no='';
					$max_val=1000;
					
					$cwd_yy=date('y',strtotime($cwd_date));
						$cwd_mm=date('m',strtotime($cwd_date));
						if($cwd_mm>3 and $cwd_mm<10){
								$season="AW";
							}else{
								$season="SS";
							}
	
						if($cwd_mm>9 and $cwd_mm<=12){
							$cwd_yy=$cwd_yy+1;
						}
					
						$season_year=$season.$cwd_yy;
						
					
					if(SeekRecord($table,"cust_code='$cust_code' AND cwd_date='$cwd_date' and shop_order_no<>'' ")==true)
					{
					
						$sql="select  max(convert(int,SUBSTRING([shop_order_no], 1, 4))) as max_val from $table WHERE cust_code='$cust_code' AND cwd_date='$cwd_date' and len(shop_order_no)>10";
										$rs=odbc_exec($conn_db,$sql);
										while(odbc_fetch_row($rs)){
										$max_val=odbc_result($rs,"max_val");
										}
						//SUBSTRING(shop_order_no,  CHARINDEX('-', shop_order_no) + 1, LEN(shop_order_no) - CHARINDEX('-', shop_order_no) - CHARINDEX('-', REVERSE(shop_order_no)))
						
						$sql="select  max(convert(int,SUBSTRING(shop_order_no,  CHARINDEX('-', shop_order_no) + 1, LEN(shop_order_no) - CHARINDEX('-', shop_order_no) - CHARINDEX	('-', REVERSE(shop_order_no))))) as max_val from $table WHERE cust_code='$cust_code' AND cwd_date='$cwd_date' and shop_order_no like '$max_val%'";
										$rs=odbc_exec($conn_db,$sql);
										$sl=odbc_result($rs,"max_val");
										$sl=$sl+1;
							
					}else{
					
								if(SeekRecord($table,"cust_code='$cust_code' AND [shop_order_no] like '%$season_year'")==false){
									$max_val="1001";
									$sl=1;
								}else{
									
									$sql="select  max(convert(int,SUBSTRING([shop_order_no], 1, 4))) as max_val from $table WHERE shop_order_no like '%$season_year'";
										$rs=odbc_exec($conn_db,$sql);
										$max_val=odbc_result($rs,"max_val");
										$max_val=$max_val+1;
										$sl=1;
								}
					}
					
					$prop_shop_order_no=$max_val.'-'.$sl.'-'.$season_year;					
					
					return $prop_shop_order_no;

					/*get max shop*/
					
}

function shop_order_generate_season_predefined($table,$cust_code,$cwd_date,$ord_season,$ord_season_year){
	
					include('admin/connection.php');
					
					/*** GET MAX Shop order no	**/
					
					$cwd_yy='';
					$cwd_mm='';
					$season_year='';
					$preFix4=1000;
					$sl=0;
					$prev_cust_code='';
					$prev_pwd_date='';
					$prop_shop_order_no='';
					$max_val=1000;
					$season=$ord_season.$ord_season_year;
					$season_year=$season;
						
					
					if(SeekRecord($table,"cust_code='$cust_code' AND cwd_date='$cwd_date' AND ord_season_year=$ord_season_year AND ord_season='$ord_season' and shop_order_no<>'' ")==true)
					{
						
					
						 $sql="select  max(convert(int,SUBSTRING([shop_order_no], 1, 4))) as max_val from $table WHERE cust_code='$cust_code' AND cwd_date='$cwd_date' AND ord_season_year=$ord_season_year AND ord_season='$ord_season' and len(shop_order_no)>10";
										$rs=odbc_exec($conn_db,$sql);
										while(odbc_fetch_row($rs)){
										$max_val=odbc_result($rs,"max_val");
										}
						//SUBSTRING(shop_order_no,  CHARINDEX('-', shop_order_no) + 1, LEN(shop_order_no) - CHARINDEX('-', shop_order_no) - CHARINDEX('-', REVERSE(shop_order_no)))
						
						 $sql="select  max(convert(int,SUBSTRING(shop_order_no,  CHARINDEX('-', shop_order_no) + 1, LEN(shop_order_no) - CHARINDEX('-', shop_order_no) - CHARINDEX	('-', REVERSE(shop_order_no))))) as max_val from $table WHERE cust_code='$cust_code' AND cwd_date='$cwd_date' and shop_order_no like '$max_val%'";
										$rs=odbc_exec($conn_db,$sql);
										$sl=odbc_result($rs,"max_val");
										$sl=$sl+1;
							
					}else{
					
								if(SeekRecord($table, "[shop_order_no] like '%$season_year'")==false){
									$max_val="1001";
									$sl=1;
								}else{
									
						$sql="select  max(convert(int,SUBSTRING([shop_order_no], 1, 4))) as max_val from $table WHERE  shop_order_no like '%$season_year'";
										$rs=odbc_exec($conn_db,$sql);
										$max_val=odbc_result($rs,"max_val");
										$max_val=$max_val+1;
										$sl=1;
								}
					}
					
					$prop_shop_order_no=$max_val.'-'.$sl.'-'.$season_year;					
					
					return $prop_shop_order_no;

					/*get max shop*/
					
}

// function jtShopOrder($table,$cust_code,$cwd_date,$ord_season,$ord_season_year,$order_id){
	
// 					include('admin/connection.php');
// 					$sl = '001';
					
// 					/*** GET MAX Shop order no	**/
// 					$query_date = date('Y-m-d h:i:s');
// 					//echo $query_date;

// 					// First day of the month.
// 					$start_date= date('Y-m-01', strtotime($query_date));

// 					//echo $start_date;

// 					// Last day of the month.
// 					$end_date = date('Y-m-t', strtotime($query_date));
// 					//echo $end_date;

// 				//	$sql = "select RIGHT('00'+(CONVERT(varchar(10),count(order_id))),3)  as shop_order_sl from tbl_order where entry_date between '$start_date' and '$end_date' and cust_code='JTCEXCOLLA01'";
// 				$sql = "SELECT 
//             ISNULL(MAX(CAST(RIGHT(shop_order_no,3) AS INT)),0) + 1 AS sl
//         FROM tbl_jatarea_order_sequenec WITH (UPDLOCK, HOLDLOCK)
        
//         WHERE entry_date BETWEEN '$start_date' AND '$end_date'
//         AND cust_code = '$cust_code'";
				
// 				$rs =odbc_exec($conn_db, $sql);


// 					while(odbc_fetch_row($rs)){
// 						//$sl = odbc_result($rs, "shop_order_sl");
// 						 $sl = str_pad(odbc_result($rs, 'sl'), 3, '0', STR_PAD_LEFT);
// 					}

// 					//echo $invent_order;

// 					// $sql="select  max(convert(int,SUBSTRING([shop_order_no], 10, 3))) as max_val from $table WHERE cust_code='$cust_code'   and len(shop_order_no)>10";
// 					// 					$rs=odbc_exec($conn_db,$sql);
// 					// 					while(odbc_fetch_row($rs)){
// 					// 					$max_val=odbc_result($rs,"max_val");
// 					// 					$new_sl = $max_val+1;
// 					// 					}

					
// 					$month = date('m'); // numeric month, e.g., "01" to "12"

// 					// Build the shop order number
// 					$prop_shop_order_no = 'J' . $ord_season . $ord_season_year . '-' . $month .'-'. $sl;
					
// 					//$prop_shop_order_no=$max_val.'-'.$sl.'-'.$season_year;
					
// 					if ($order_id != '') {

// 								$check = "
// 									SELECT COUNT(*) AS total 
// 									FROM tbl_jatarea_order_sequenec 
// 									WHERE order_id = '$order_id'
// 								";

// 								$rsnumber = odbc_exec($conn_db, $check);
// 								odbc_fetch_row($rsnumber);

// 								$exists = odbc_result($rsnumber, 'total');

// 								if ($exists == 0) {

// 									$insert = "
// 										INSERT INTO tbl_jatarea_order_sequenec 
// 										(order_id, cust_code, shop_order_no, entry_date)
// 										VALUES 
// 										('$order_id', '$cust_code', '$prop_shop_order_no', '$query_date')
// 									";

// 									odbc_exec($conn_db, $insert);
// 								}
// 							}
							
					
// 					return $prop_shop_order_no;

// 					/*get max shop*/
					
// }

function jtShopOrder($table,$cust_code,$cwd_date,$ord_season,$ord_season_year,$order_id){

    include('admin/connection.php');

    // 1️⃣ Check if order already exists
    $check = "
        SELECT shop_order_no
        FROM tbl_jatarea_order_sequenec
        WHERE order_id = '$order_id'
    ";

    $rsCheck = odbc_exec($conn_db, $check);
    if (odbc_fetch_row($rsCheck)) {
        return odbc_result($rsCheck, 'shop_order_no');
    }

    // 2️⃣ Generate new sequence
    $query_date = date('Y-m-d H:i:s');
    $start_date = date('Y-m-01');
    $end_date   = date('Y-m-t');

    $sql = "
        SELECT ISNULL(MAX(CAST(RIGHT(shop_order_no,3) AS INT)),0) + 1 AS sl
        FROM tbl_jatarea_order_sequenec WITH (UPDLOCK, HOLDLOCK)
        WHERE entry_date BETWEEN '$start_date' AND '$end_date'
          AND cust_code = '$cust_code'
    ";

    $rs = odbc_exec($conn_db, $sql);
    odbc_fetch_row($rs);

    $sl = str_pad(odbc_result($rs, 'sl'), 3, '0', STR_PAD_LEFT);

    $month = date('m');
    $prop_shop_order_no = 'J' . $ord_season . $ord_season_year . '-' . $month . '-' . $sl;

    // 3️⃣ Insert new order
    $insert = "
        INSERT INTO tbl_jatarea_order_sequenec
        (order_id, cust_code, shop_order_no, entry_date)
        VALUES
        ('$order_id', '$cust_code', '$prop_shop_order_no', '$query_date')
    ";

    odbc_exec($conn_db, $insert);

    return $prop_shop_order_no;
}



function fnc_om_release($order_id){

require('admin/connection.php');

	$order_id=clean($order_id);
	
	if(SeekRecord("tbl_om_data","order_id=$order_id")==false){
	
		message("id ".$order_id ."is not valid. Please try with valid id.");
		return;
	}
		
		$release_status= ReturnFieldValue("tbl_om_data","order_id=$order_id","release_status");
		if($release_status==""){
			$release_status="RELEASED";
		}else{
			$release_status="RELEASED APPEND";
		}
		
		// Update IM Status
		
		$sql="UPDATE tbl_om_data SET release_status='$release_status' WHERE order_id=$order_id";
		odbc_exec($conn_db,$sql);
	
		if(SeekRecord("tbl_om_data_for_mrp","order_id=$order_id")==true)
		{
			$sql_del="DELETE FROM  tbl_om_data_for_mrp_history WHERE order_id=$order_id";
			odbc_exec($conn_db,$sql_del); 
		
			$sql="INSERT INTO tbl_om_data_for_mrp_history SELECT * FROM tbl_om_data_for_mrp WHERE order_id=$order_id";
			odbc_exec($conn_db,$sql); 			
			
			$sql_del="DELETE FROM  tbl_om_data_for_mrp WHERE order_id=$order_id";
			odbc_exec($conn_db,$sql_del);
			
		}else{
		
		$sql="INSERT INTO tbl_om_data_for_mrp_history SELECT * FROM tbl_om_data_for_mrp WHERE order_id=$order_id";
		odbc_exec($conn_db,$sql);
		
		}
		// Insert Data For OM in 3 table
		
		$sql="INSERT INTO tbl_om_data_for_mrp SELECT * FROM tbl_om_data WHERE order_id=$order_id";
		odbc_exec($conn_db,$sql);
	
}



function so_code_print(){
	include("admin/connection.php");
	?>

		<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="so_code_print_submit">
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
						<strong>SO CODE PRINT </strong><button type="submit" class="btn pull-right">Search</button>
					</div>
			
					<div class="padded">
						SEASON
						<select name="ord_season" class="form-control input-small">
							<option value="SS">SS</option>
							<option value="AW">AW</option>
						</select>
						<select name="ord_season_year" class="form-control input-small">
							<?php
								for($y=date("y")+1;$y>15;$y--){
									echo '<option value="'.$y.'">'.$y.'</option>';
								};
							?>

						</select>
						
						CUSTOMER
						<SELECT name="cust_code" class="form-control">
							<?php 
								$q="SELECT * from tbl_customer";
								$r=odbc_exec($conn_db, $q);
								while (odbc_fetch_row($r)) {
									echo '<option value="'.odbc_result($r,"cust_code").'">'.odbc_result($r,"cust_name").'</option>';
								}
							?>
						</SELECT>
							SHOP ORDER NO
						<input type="text" name="shop_order_no" class="form-control">
					

					</div>
				</div>
			</div>



		</form>
<?php
}


function so_code_print_submit(){
	include("admin/connection.php");
?>
<script type="text/javascript">
    $(document).ready(function() {
        $(this).attr("title", "Shop order for SC code Print");
    });
</script>
<?php
echo '
<div class="span9">
				
				<div class="widget">
					<div class="widget-title">
						<strong>SO CODE PRINT </strong>
					</div>
			
					<div class="padded">';

						$user_id=$_SESSION["SESS_MEMBER_ID"];
						$shop_order_no=$_POST["shop_order_no"];

						if($shop_order_no!=""){
							$shop_order_no=" AND shop_order_no='$shop_order_no'";
						}

						$ord_season=$_POST["ord_season"];
						$ord_season_year=$_POST["ord_season_year"];
						$cust_code=$_POST["cust_code"];


						$q="SELECT * FROM tbl_released_order_om where ord_season='$ord_season' AND ord_season_year=$ord_season_year and cust_code='$cust_code' $shop_order_no";
						$r=odbc_exec($conn_db, $q);
						echo '<table class="table table-bordered table-condensed table-datatble" id="datatable-3">
							<thead>
								<tr>
									<th>Customer</th>
									<th>Shop Order No</th>
									<th>SO Code</th>
									<th>PD Date</th>
									<th>Qunatity</th>
									<th>Print</th>
								</tr>
							</thead>
							<tbody>';
						while (odbc_fetch_row($r)) {
							$shop_order=odbc_result($r,"shop_order_no");
							echo '<tr>
								<td>'.odbc_result($r,"cust_name").'</td>
								<td>'.odbc_result($r,"shop_order_no").'</td>
								<td>'.odbc_result($r,"SO_CODE").'</td>
								<td>'.odbc_result($r,"pd_date").'</td>
								<td>'.odbc_result($r,"totalqty").'</td>';

								if(odbc_result($r,"SO_CODE")!=""){
								
								echo '<td><a class="btn" href="home.php?m=socodeprint&shop_order_no='.$shop_order.'" target="_blank"><i class="fa fa-print"></i></a></td>';
								
								}else{
									echo '<td></td>';
								}
								
								
							echo '</tr>';
						}

						echo '</tbody>
						</table>';

						$totalqty=odbc_result($r,"totalqty");


	echo'
		</div>
	</div>
</div>';
}


function socodeprint($shop_order_no){

	include "admin/connection.php";
	$so_code=ReturnFieldValue("tbl_released_order_om","shop_order_no='$shop_order_no'","SO_CODE");

		$user_id=$_SESSION["SESS_MEMBER_ID"];
						
					/*	$q="SELECT TOP 1 * FROM tbl_released_order_om where shop_order_no='$shop_order_no'";
						$r=odbc_exec($conn_db, $q);
						$totalqty=odbc_result($r,"totalqty");

						if($totalqty>0){
							odbc_exec($conn_db, "DELETE FROM [tbl_so_code_print] where user_id='$user_id'");

							for($x=0;$x<$totalqty;$x++){
								$SO_CODE=encode_soCode($shop_order_no);
								$q="INSERT INTO tbl_so_code_print(shop_order_no, SO_CODE, user_id) VALUES('$shop_order_no','$SO_CODE','$user_id')";

								odbc_exec($conn_db, $q);

							}

						}

						$crq="SELECT * FROM [tbl_so_code_print] where user_id='$user_id'";

						 $title = getcwd();

                      //  $filename = 'SO_ShortCode';

                     //   crystalreport($filename, $crq, "", "", $shop_order_no,"Show");

						 
						 include("mpdf_so_code_print.php");
						$table='<table width=100%>';
					
						 $r=odbc_exec($conn_db, $crq);

						$i=0;
						while (odbc_fetch_row($r)) {
						$table.='<tr><th valign="top"><h1 style="font-size:230%;">QC</h1><h2  style="font-size:200%;">'.$so_code.'</h2></th></tr>';
						/*  $table.= '<tr><th style="text-align:center; height:180px; padding-top:15px; padding-left:10px;" valign="top"><h1>QC</h1><h2>'.odbc_result($r,"SO_CODE").'</h2></th></tr>';
						$i++;
						}*/

						 include("mpdf_so_code_print.php");
						$table='<table width=100%>';

						$table.='<tr><th valign="top"><h1 style="font-size:230%;">QC</h1><h2  style="font-size:200%;">'.$so_code.'</h2></th></tr>';
						

						$table.='</table>';

 						so_code_pdf($table,"P", $shop_order_no);
}


?>


<script>


$(function(){
$('#om_order_details').hide();



			$('#release_item_dtls').on("click", function() {
			
			var q = $('#txt_om_ord_id').val();
			var user_id="<?php echo $_SESSION['SESS_MEMBER_ID']; ?>"
			
			$('#om_order_details').fadeOut('first');
				$.get("om_order_for_mrp.php?order_id="+q +"&user_id="+user_id, function(data){
					if(q){
						
						$(".result_for_mrp").html(data);
						
						$('#om_order_details').fadeIn('slow');
					} else {

						$("#result_for_mrp").html("");
						
					}
				});
			});

/*
			$('#om_ord_id').on("change", function() {
			var q = $(this).val();
			var user_id="<?php echo $_SESSION['SESS_MEMBER_ID']; ?>"
			
			$('#om_order_details').fadeOut('first');
				$.get("om_order_for_mrp.php?order_id="+q +"&user_id="+user_id, function(data){
					if(q){
						
						$(".result_for_mrp").html(data);
						
						$('#om_order_details').fadeIn('slow');
					} else {

						$("#result_for_mrp").html("");
						
					}
				});
			});
			
	*/		
			
			
			$('#order_id').on("change", function() {
			var q = $(this).val();
			var user_id="<?php echo $_SESSION['SESS_MEMBER_ID']; ?>"
			$('#result').fadeOut('first');
				$.get("im_order_for_om.php?order_id="+q +"&user_id="+user_id, function(data){
					if(q){
						
						$(".results").html(data);
						$('#result').fadeIn('slow');
					} else {

						$(".results").html("");
						
					}
				});
			});
			
			
			
			$('#order_detail').on("click", function() {
			var q = $('#order_id').val();
			var user_id="<?php echo $_SESSION['SESS_MEMBER_ID']; ?>"
			$('#result').fadeOut('first');
				$.get("im_order_for_om.php?order_id="+q +"&user_id="+user_id, function(data){
					if(q){
						
						$(".results").html(data);
						$('#result').fadeIn('slow');
					} else {

						$(".results").html("");
						
					}
				});
			});
			

			

// search result
		$('#result_order_details').fadeOut('first');
			
		$('#search').on("keyup", function() {
			var q = $(this).val();
			var user_id="<?php echo $_SESSION['SESS_MEMBER_ID']; ?>";
			var field_name=$('#field_name').val();
			var input="input="+q+"&user_id="+user_id+"&field_name="+field_name;
			
				$('#result_order_details').fadeOut('');
				
					$.get("om_order_search_result.php?"+input, function(data){
						if(q){
							$("#om_search_result").html(data);
							$('#result_order_details').fadeIn();
						} else {

							$("#om_search_result").html("");
							
						}
					});
			});
			
		
		$('#shop_order').on("click", function() {
			var q = $('#cwd_date').val();
		//	alert("Do you want to change Confirm Wanted Delivery date?");
			var order_id=$('#order_id').val();
			var input="cwd_date="+q+"&order_id="+order_id;
						$("#shop_order_no").val("");
					$.get("ajax_shop_order.php?"+input, function(data){
						if(q){
							$("#shop_order_no").val(data);
							
						} else {

							$("#shop_order_no").val("");
							
						}
					});
			});
			


		
					$('#ifs_entry_date').datepicker({
						format: 'yyyy-mm-dd'
						}).on('changeDate', function(ev) {
							 $('#ifs_entry_date')[0].focus();
							  $(this).datepicker("hide");
							 
						});  
						
					
					
					$('#ifs_entry_date').keypress(function(event){
				if(event.keyCode == 9 || event.keyCode==13)
				  $( '#ifs_entry_date' ).datepicker('hide');
				});	
			
			
});

</script>