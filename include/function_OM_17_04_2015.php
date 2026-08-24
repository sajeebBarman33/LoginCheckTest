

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
					$sql="SELECT * FROM temp_tbl_for_shop_order_process ORDER BY cust_code, cd_date, order_id";
						
						$rs=odbc_exec($conn_db,$sql);
						if(!$rs)
							{exit("Error in SQL".$rs);}
						
							$count= odbc_num_rows($rs);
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
							echo "<th>Apex Sales Part</th>";
							echo "<th>Old Article</th>";
							echo "<th>Last</th>";
							echo "<th>Order Type</th>";
							echo "<th>Quantity</th>";
						//	echo "</tr><tr>";
							echo "<th>T.S Status</th>";
						//	echo "<th>OM Status</th>";
							echo "<th>Packing Status</th>";
							echo "<th>Cutting Knife</th>";
							
							echo "<th>Remarks</th><tr>";
							
							while (odbc_fetch_array($rs)){
							
							$sl=odbc_result($rs,"sl");
							$order_id=odbc_result($rs,"order_id");
							$cust_code=odbc_result($rs,"cust_code");
							$cust_name=odbc_result($rs,"cust_name");
							$cd_date= date('Y-m-d', strtotime(odbc_result($rs,"cd_date")));
							$cwd_date=date('Y-m-d', strtotime(odbc_result($rs,"cwd_date")));
							$shop_order_no=odbc_result($rs,"shop_order_no");
							$apex_sales_part=odbc_result($rs,"apex_sales_part");
							$old_apex_aritcle=odbc_result($rs,"old_apex_aritcle");
							$last=odbc_result($rs,"last");
							$order_type=odbc_result($rs,"order_type");
							
							$totalqty=ReturnFieldValue("tbl_order","order_id=$order_id","totalqty");
							
							echo "<tr><td><input type='checkbox' name='checkbox[]' value='".$i."' checked></input>";
							echo "<input type='hidden' name='order_id".$i."' class='input-small' value='".$order_id."'></input>".$order_id."</td>";
							echo "<td>".$cust_name."</td>";
							echo "<td>".$cd_date."</td>";
							echo "<td><input type='text' class='input-small' id='cwd_date' name='cwd_date".$i."' value='".$cwd_date."'></td>";
							echo "<td><input type='text' name='shop_order_no".$i."' class='input-small' value='".$shop_order_no."'></input>
								<td>".$apex_sales_part."</td>
								<td>".$old_apex_aritcle."</td>
								<td>".$last."</td>
								<td>".$order_type."</td>";
							
							echo "<td>".$totalqty."</td>";							
						//echo '</tr><tr>';
							
							echo'<td ><select  class="input-small" name="technical_sheet_status'.$i.'" id="technical_sheet_status" >
								
										<option value="Not Started"> Not Started </option>
										<option value="Send to IM"> Send to IM </option>
										<option value="Under Review"> Under Review </option>
										<option value="Delivered to Floor"> Delivered to Floor </option>
								</select></td>';
						/*
						echo'<td ><select name="om_status'.$i.'" id="om_status" class="input-small">
						
							<option value="IN PROCESS"> IN PROCESS </option>
							<option value="COMPLETE"> COMPLETE </option>
						</select></td>';
						*/
						echo '<td ><select name="packing_status'.$i.'" id="packing_status" class="input-small" >
						
							<option value="AVAILABLE"> AVAILABLE </option>
							<option value="NOT "> NOT AVAILABLE </option>
						</select></td>';
						$selected="SELECTED";
						echo '<td ><select name="cutting_knife'.$i.'" id="cutting_knife" class="input-small" >
						
							<option value="New" '; if($order_type=="NEW"){ echo $selected;} echo ' > New </option>
							<option value="Old" ';if($order_type!="NEW"){ echo $selected;} echo '> Old </option>
						</select></td>';
						echo '<td> <input type="text" class="input-small" id="om_remarks" name="om_remarks'.$i.'" /></td>';
	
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
					
					
					
				/* START UPDATE tbl_order FOR OM */
				
	 			$SQL="UPDATE tbl_order SET shop_order_no='$shop_order_no', cwd_date='$cwd_date' WHERE order_id in ($order_id)";			
				odbc_exec($conn_db,$SQL);
			
				/* END UPDATE tbl_order FOR OM */
	
				/* START UPDATE tbl_released_order_om FOR OM */
				
	 			$SQL="UPDATE tbl_released_order_om SET shop_order_no='$shop_order_no', cwd_date='$cwd_date' WHERE order_id in ($order_id)";			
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
			$Query="SELECT * FROM view_om where order_id in($order_id)";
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
					  ,[order_type],[Priority],[cust_item_no],[apex_sales_part],[old_apex_aritcle],[last]
					  )
					  (SELECT  
					   [order_id] ,[cust_code] ,[cust_name] ,[cust_po_no] ,[po_ref_no]
					  ,[order_receive_date]  ,[cd_date] ,[cd_date] ,[shop_order_no]
					  ,[work_status] ,[confirm_status]
					  ,[order_type],[Priority],[cust_item_no],[apex_sales_part],[old_apex_aritcle],[last]
					  FROM tbl_released_order_om WHERE order_id not in(select order_id from tbl_om_data) AND order_status=1)";
					  
					odbc_exec($conn_db,$sql);
					 
					$prop_shop_order_no='';
					
					$user_id= $_SESSION['SESS_MEMBER_ID'];
					$sql="SELECT * FROM temp_tbl_for_shop_order_process ORDER BY cust_code, cd_date, order_id ";
						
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
							
							if($season==''){
								$prop_shop_order_no='';
							}else{
							$prop_shop_order_no=shop_order_generate_season_predefined($table,$cust_code,$cwd_date,$season);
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
						//1088-6-SS26
					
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
					
								if(SeekRecord($table,"[shop_order_no] like '%$season_year'")==false){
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

function shop_order_generate_season_predefined($table,$cust_code,$cwd_date,$season){
	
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
					
					$season_year=$season;
						
					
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
					
								if(SeekRecord($table,"[shop_order_no] like '%$season_year'")==false){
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