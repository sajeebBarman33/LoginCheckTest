<?php


if(isset($_POST['token']) && $_POST['token']=='bom_mould_number_change'){

			if (file_exists ( 'admin/connection.php' )) {
			include ('admin/connection.php');
			include ('include/function_common.php');
			require_once 'admin/auth.php';
		} else {
			include ('../admin/connection.php');
			include ('../include/function_common.php');
			require_once '../admin/auth.php';
		}

		$boms = "";
		$bms=array();


			foreach ( $_POST ['boms'] as $bom => $bom_no ) {
					$boms .= $bom_no . ", ";	
			}

			if ($boms != "") {
				$boms = rtrim ( $boms, ", ");
				

			if(isset($_POST['chk_mould_number'])){
				
				$mould_number=$_POST["new_mould_number"];
				$sq="UPDATE tbl_bom_master SET mould_number='$mould_number' WHERE bom_no in($boms) ";
				odbc_exec($conn_db, $sq);


			} // end chk revision

			$data="Mould Number update successfully.";

			$data = ucfirst ( strtolower ( $data ) );
			$result ['status'] = $data;
		
		echo json_encode ( $result );

		}

		exit;
}


if(isset($_POST['token']) && $_POST['token']=='bom_revision_remarks_change'){

			if (file_exists ( 'admin/connection.php' )) {
			include ('admin/connection.php');
			include ('include/function_common.php');
			require_once 'admin/auth.php';
		} else {
			include ('../admin/connection.php');
			include ('../include/function_common.php');
			require_once '../admin/auth.php';
		}

		$boms = "";
		$bms=array();


			foreach ( $_POST ['boms'] as $bom => $bom_no ) {
					$boms .= $bom_no . ", ";	
			}

			if ($boms != "") {
				$boms = rtrim ( $boms, ", ");
				

			if(isset($_POST['chk_revision_remarks'])){
				
				$revision_remarks=$_POST["new_revision_remarks"];
				$sq="UPDATE tbl_bom_master SET revision_remarks='$revision_remarks' WHERE bom_no in($boms) ";
				odbc_exec($conn_db, $sq);


			} // end chk revision

			$data="Revision Remarks update successfully.";

			$data = ucfirst ( strtolower ( $data ) );
		$result ['status'] = $data;
		
		echo json_encode ( $result );

		}

		exit;
}



if (isset ( $_POST ['operation'] ) && isset ( $_POST ['token'] ) && $_POST ['token'] == 'bom_material_change') {
	

	if (file_exists ( 'admin/connection.php' )) {
		include ('admin/connection.php');
		include ('include/function_common.php');
		require_once 'admin/auth.php';
	} else {
		include ('../admin/connection.php');
		include ('../include/function_common.php');
		require_once '../admin/auth.php';
	}

	$section = $_POST ['section'];
	$element = $_POST ['element'];
	
	$material = trim ( $_POST ['new_material'] );
	$MATERIALDESC = trim ( $_POST ['new_MATERIALDESC'] );
	$um = trim ( $_POST ['new_um'] );

	$position='';
	if(isset($_POST ['new_position']))
	$position = trim ( $_POST ['new_position'] );
	
	$finish_type="";
	if(isset($_POST ['new_finish_type']))
	$finish_type = trim ( $_POST ['new_finish_type'] );
	
	$stampa_code="";
	if(isset($_POST ['new_stampa_code']))
	$stampa_code = trim ( $_POST ['new_stampa_code'] );
	
	$supp_code = trim ( $_POST ['supp_code'] );
	
	$quantity=0;
	if(isset($_POST ['new_quantity']))
	$quantity = trim ( $_POST ['new_quantity'] );
	
	if ($quantity == "")
		$quantity = 0;

	if(isset($_POST['new_revision_remarks']))
	$revision_remarks = trim($_POST['new_revision_remarks']);
	

	$op_no="";
	if(isset($_POST ['new_op_no']))
	$op_no = trim ( $_POST ['new_op_no'] );
	
	$area = trim ( $_POST ['area'] );

	$grade="";
	if(isset($_POST["new_grade"])){
		$grade=trim($_POST["new_grade"]);
	}
	
	$entry_date = date ( "Y-m-d" );
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	$rate = 0;
	
	$sql = "SELECT * FROM tbl_part_material WHERE  section='$section' AND element='$element'";
	$r = odbc_exec ( $conn_db, $sql );
	
	$sl = odbc_result ( $r, "sl" );
	$code = odbc_result ( $r, "code" );
	$element = odbc_result ( $r, "element" );
	$element_type = odbc_result ( $r, "element_type" );
	$STARTING_CODE = odbc_result ( $r, "STARTING_CODE" );
	
	$bom_list_material_exists = "";
	
	$boms = "";
	$bms=array();

	$operations = $_POST ['operation'];
	if ($_POST ['operation'] == 'add') {
		$value = "";
		foreach ( $_POST ['boms'] as $bom => $bom_no ) {
			if (SeekRecord ( "tbl_bom", "bom_no=$bom_no AND element_section='$section' AND element='$element'" ) == false) {

				/** Create a copy of bom for check the change **/
				bulk_bom_checkpoint_set($bom_no, $conn_db);

				$bms[]=$bom_no;

				$query_string = "SELECT top 1 * FROM tbl_BOM where bom_no=$bom_no";
				$rs = odbc_exec ( $conn_db, $query_string );
				$apex_sales_part = odbc_result ( $rs, "apex_sales_part" );
				$last = odbc_result ( $rs, "last" );
				$revision = trim ( odbc_result ( $rs, "revision" ) );
				$alternate = trim ( odbc_result ( $rs, "alternativeno" ) );
				$bom_group = odbc_result ( $rs, "bom_group" );
				
				$boms .= $bom_no . " ,";
				
				$value .= " ('$bom_no','$apex_sales_part','$last','$revision','$alternate','$bom_group'" . ",$sl,'$section','$code','$element','$material','$MATERIALDESC','$position'" . ",'$finish_type','$stampa_code', '$um',$quantity,'$entry_date','$user_id'" . ",$rate,'$material','$MATERIALDESC', '$um', '$supp_code','$op_no') ,";
			} else {
				$bom_list_material_exists .= $bom_no . " ,";
			}
		}
		if ($value != "") {
			$value = rtrim ( $value, " ," );
			$sql = "INSERT INTO [tbl_BOM]
			(
			[BOM_NO] ,[APEX_SALES_PART],[LAST]
			,[REVISION],[ALTERNATIVENO],[BOM_GROUP],[ELEMENT_ID]
			,[ELEMENT_SECTION],[ELEMENT_CODE],[ELEMENT]
			,[MATERIAL],[MATERIALDESC],[position],[finish_type]
			,[stampa_code] ,[UOM]
			,[QUANTITY],[CREATEDATE],[user_id],[RATE],[PART_NO_IFS],[DESCRIPTION_IFS]
			,[UNIT_MEAS_IFS],[supp_code],[op_no]
			)
			VALUES
			$value";
			
			odbc_exec ( $conn_db, $sql );
		}

		bulk_bom_modification_order_handle($conn_db,$boms);
		
		$data = "Material " . $material . " has been added  into " . $element . " section under " . $section . " section. ";
		
		if ($bom_list_material_exists != "") {
			$data .= " But material already availabe in section : " . $section . "  element: " . $element . " for the following BOM " . rtrim ( $bom_list_material_exists, " ," );
		}
	}
	
	/**
	 * UPDATE BOM Material against
	 */
	if ($_POST ['operation'] == 'change') {
		$value = "";
		$boms = "";
		$bom_list_not_exists = "";
		foreach ( $_POST ['boms'] as $bom => $bom_no ) {
			if (SeekRecord ( "tbl_bom", "  bom_no=$bom_no AND element_section='$section' AND element='$element'" ) == true) {

				bulk_bom_checkpoint_set($bom_no, $conn_db);
				$bms[]=$bom_no;
				
				$boms .= $bom_no . ", ";
			} else {
				$bom_list_not_exists .= $bom_no . " ,";
			}
		}
		if ($boms != "") {
			$boms = rtrim ( $boms, ", " );
			
		$set_val='';

		if(isset($_POST['chk_part']))
			$set_val.= ",[MATERIAL]='$material',[MATERIALDESC]='$MATERIALDESC',[UOM]='$um',[PART_NO_IFS]='$material',[DESCRIPTION_IFS]='$MATERIALDESC'
				,[UNIT_MEAS_IFS]='$um'";

		if(isset($_POST['chk_position']))
			$set_val.= ",[position]='$position'";
		
		if(isset($_POST['chk_finish_type']))
			$set_val.= ",[finish_type]='$finish_type'";

		if(isset($_POST['chk_stampa']))
			$set_val.= ",[stampa_code]='$stampa_code'";
		
		if(isset($_POST['chk_qty']))
			$set_val.= ",[QUANTITY]=$quantity";
		
		
		if(isset($_POST['chk_op_no']))
			$set_val.= ",[op_no]='$op_no'";


		if(isset($_POST['chk_grade']))
			$set_val.= ",[grade]='$grade'";
		
		
		if($set_val!=""){

			$sql = "UPDATE [tbl_BOM]
				SET
				[CREATEDATE]='$entry_date',[user_id]='$user_id'
				 $set_val
				WHERE bom_no in($boms)  AND element_section='$section' AND element='$element'";

		odbc_exec ( $conn_db, $sql );

		bulk_bom_modification_order_handle($conn_db,$boms);


		$data = "Material " . $material . " has been updated  into " . $element . " section under " . $section . " section. ";
		
			if ($bom_list_not_exists != "") {
				$data .= " But  section : " . $section . " and  element: " . $element . " for BOM " . rtrim ( $bom_list_not_exists, " ," ) . " are not available for update";
			}

		}
		
		
	}
	}
	
	if ($_POST ['operation'] == 'remove') {
		$value = "";
		$boms = "";
		$bom_list_not_exists = "";
		$extar_conditon = "";
		if ('$material' != "") {
			$extar_conditon .= " AND [MATERIAL]='$material'";
		}
		
		foreach ( $_POST ['boms'] as $bom => $bom_no ) {
			if (SeekRecord ( "tbl_bom", " bom_no=$bom_no AND element_section='$section' AND element='$element' $extar_conditon" ) == true) {
				bulk_bom_checkpoint_set($bom_no, $conn_db);
				$bms[]=$bom_no;
				
				$boms .= $bom_no . ", ";
			} else {
				$bom_list_not_exists .= $bom_no . " ,";
			}
		}
		if ($boms != "") {
			$boms = rtrim ( $boms, ", " );
			$sql = "DELETE FROM [tbl_BOM]
			WHERE bom_no in($boms)  AND element_section='$section' AND element='$element' $extar_conditon";
			
			odbc_exec ( $conn_db, $sql );
		}
		bulk_bom_modification_order_handle($conn_db,$boms);

		$data = "Material " . $material . " has been removed  from " . $element . " section under " . $section . " section. ";
		
		if ($bom_list_not_exists != "") {
			$data .= " But  section : " . $section . " and  element: " . $element . " for BOM(s) " . rtrim ( $bom_list_not_exists, " ," ) . " are not available for remove";
		}
	}
	$data = ucfirst ( strtolower ( $data ) );
	$result ['status'] = $data;
	
	echo json_encode ( $result );
	
	$boms = rtrim ( $boms, "," );
	
	$boms = trim ( $boms );
	if ($boms != '') {

		foreach($bms as $k=>$v){
			if($revision_remarks!=""){
			$revisionUpdate = "Update tbl_bom_master set revision_remarks='$revision_remarks' where bom_no= $v";
			odbc_exec($conn_db,$revisionUpdate);
			}
			echo $revisionUpdate;
			//bulk_bom_change_email($v,$conn_db);
		}
	}
	
	exit ();
}

if (isset ( $_POST ["token"] ) && $_POST ["token"] == "get_elements" && isset ( $_POST ["section"] )) {
	
	$section = $_POST ['section'];
	include "../admin/connection.php";
	
	$sql = "SELECT element   FROM  dbo.tbl_part_material WHERE section = '$section' ORDER BY element ";
	
	$rs = odbc_exec ( $conn_db, $sql );
	$elements = "";
	while ( odbc_fetch_row ( $rs ) ) {
		$elements .= '<option>' . odbc_result ( $rs, "element" ) . '</option>';
	}
	
	echo $elements;
	
	exit ();
}




function bulk_bom_modification_order_handle($conn_db,$boms){
if($boms!=""){
	$boms=rtrim($boms," ,");

	$order_id="";
	$q="SELECT s.order_id 
			FROM  view_im_order_with_sample s
			, tbl_om_data m  
			WHERE s.order_id=m.order_id 
      			AND m.technical_sheet_status='Delivered to Floor'
      			AND (isnull(s.shop_order_no,'') not in (select shop_order from IFS_CUSTOMER_ORDER_INV_JOIN))
      			AND  s.bom_no in($boms)";
	$r=odbc_exec($conn_db, $q);
	while (odbc_fetch_row($r)) {
		$order_id.=odbc_result($r, "order_id").",";
	} // end while


	if($order_id!=""){

		$order_id=rtrim($order_id,",");

	    $user_id = $_SESSION['SESS_MEMBER_ID'];

	    $complete_id = '';
	    $update_by = $user_id . "#" . date("Y-M-d h:i:s");

	    $entry_date=date("Y-M-d h:i:s");

	    $spec_status =3;
	    $operation="Open For PD";
		
	     $sql = "UPDATE ord SET ord.spec_status=$spec_status, ord.spec_status_update_date='$entry_date'
	 FROM tbl_order ord WHERE   ord.order_id in ($order_id)";
	    odbc_exec($conn_db, $sql);

	    $sql2 = "UPDATE ord SET ord.spec_status=$spec_status, ord.spec_status_update_date='$entry_date'
	 FROM tbl_released_order_om ord WHERE  ord.order_id in ($order_id)";      
	    odbc_exec($conn_db, $sql2);
	    
	    $sql3 = "UPDATE tbl_om_data SET technical_sheet_status='Under Review' WHERE order_id in($order_id)
				and technical_sheet_status='Delivered to Floor'";
	    odbc_exec($conn_db, $sql3);


	 $array = explode(',', $order_id);
	    foreach($array as $id){
	           
	        $user_id=$_SESSION['SESS_MEMBER_ID'];
	        $entry_date=date("Y-m-d");
	        $entry_datetime=date('Y-m-d H:i:s');

	        $sqli="INSERT INTO tbl_order_status (order_id,op_id,operation,entry_date,entry_datetime,user_id)"
	            ." VALUES($id,3,'Open For PD','$entry_date','$entry_datetime','$user_id')";
	         odbc_exec($conn_db, $sqli);


	        $sqli="INSERT INTO tbl_order_status (order_id,op_id,operation,entry_date,entry_datetime,user_id)"
	            ." VALUES($id,$spec_status,'$operation','$entry_date','$entry_datetime','$user_id')";
	         odbc_exec($conn_db, $sqli);

	    }


	}// endif order_id
	}// bom list
}



function search_bom_fom_material_modification() {
	?>



<div class="row-fluid" id="dialog" style="display: none;">

	<div class="col-md-12" style="vertical-align: middle;">
		<form id="bom_search_form_submit" method="POST" action="techsheet.php">
			<input type="hidden" name="sql"
				value="search_bom_fom_material_modification_submit">


			<table>
				<tr>
					<th><span class="label label-default"> <input type="checkbox"
							name="chk_last" value="chk_last" /><span
							class="label label-default">LAST</span></th>
					<td>
						<input type="text" name="last" class="form-control" id="last">

					<!--	<select class="populate placeholder  form-control"
						id="last" name="last">-->
					 	<?php
				/*	include ('admin/connection.php');
					
					$sql = "SELECT distinct [last] FROM [tbl_BOM_master]   order by [last]";
					
					$rs = odbc_exec ( $conn_db, $sql );
					if (! $rs) {
						exit ( "Error in SQL" . $rs );
					}
					
					while ( odbc_fetch_row ( $rs ) ) {
						$last = odbc_result ( $rs, "last" );
						
						echo '<option value="' . $last . '">' . $last . '</option>';
					}*/
					?>
					<!--			</select> -->

			</td>
				</tr>

				<tr>
					<th><span class="label  label-default"><input type="checkbox"
							name="chk_article" value="chk_article" /> ARTICLE</span></th>
					<td>
						<input type="text" class="populate placeholder  form-control"
						id="apex_sales_part" name="apex_sales_part">

						<!-- <select class="populate placeholder  form-control"
						id="apex_sales_part" name="apex_sales_part">
							<option></option> -->
				<?php
				/*include ('admin/connection.php');
				
				$sql = "SELECT distinct apex_sales_part FROM [tbl_BOM_master]  order by apex_sales_part";
				
				$rs = odbc_exec ( $conn_db, $sql );
				if (! $rs) {
					exit ( "Error in SQL" . $rs );
				}
				
				while ( odbc_fetch_row ( $rs ) ) {
					$apex_sales_part = odbc_result ( $rs, "apex_sales_part" );
					
					echo '<option value="' . $apex_sales_part . '">' . $apex_sales_part . '</option>';
				}*/
				?>
			<!-- 	</select> -->
			</td>
				</tr>
				<tr>
					<th><span class="label  label-default"><input type="checkbox"
							name="chk_customer" value="chk_customer" /> CUSTOMER</span></th>
					<td><select class="populate placeholder  form-control"
						id="cust_code" name="cust_code">
				<?php
	include ('admin/connection.php');

	
	$sql = "SELECT distinct cust_code, cust_name FROM [tbl_bom_info_gds] WHERE pno=2 order by cust_name";
	
	$rs = odbc_exec ( $conn_db, $sql );
	if (! $rs) {
		exit ( "Error in SQL" . $rs );
	}
	
	while ( odbc_fetch_row ( $rs ) ) {
		$cust_code = odbc_result ( $rs, "cust_code" );
		$cust_name = odbc_result ( $rs, "cust_name" );
		
		echo '<option value="' . $cust_code . '">' . $cust_name . '</option>';
	}
	?>
				</select></td>
				</tr>
				<tr>
					<th><span class="label  label-default"><input type="checkbox"
							name="chk_srf" value="chk_srf" /> SRF No</span></th>
					<td>
						<input type="text" class="populate placeholder  form-control"
						name="sample_order_no">
						<!-- <select class="populate placeholder  form-control"
						name="sample_order_no">

							<option></option> -->
				<?php
				/*include ('admin/connection.php');
				
				$sql = "SELECT distinct sample_order_no FROM [tbl_bom_info_gds] WHERE pno=".PNO." order by sample_order_no";
				
				$rs = odbc_exec ( $conn_db, $sql );
				if (! $rs) {
					exit ( "Error in SQL" . $rs );
				}
				
				while ( odbc_fetch_row ( $rs ) ) {
					$sample_order_no = odbc_result ( $rs, "sample_order_no" );
					
					echo '<option value="' . $sample_order_no . '">' . $sample_order_no . '</option>';
				}*/
				?>
			<!-- 	</select> -->
			</td>
				</tr>

				<tr>
					<th><span class="label label-default"> <input type="checkbox"
							name="chk_upper_leather" value="chk_upper_leather" /> UPPER
					</span></th>
					<td><input name="upper_leather"
						class="populate form-control pull-right" id="upper_leather" /></td>
				</tr>
				<tr>
					<th><span class="label label-default"> <input type="checkbox"
							name="chk_upper_lining" value="chk_upper_lining" /> LINING
					</span></th>
					<td><input name="lining" class="populate form-control pull-right"
						id="lining" /></td>
				</tr>
				<tr>
					<th><span class="label label-default"> <input type="checkbox"
							name="chk_socks" value="chk_socks" /> SOCKS
					</span></th>
					<td><input name="socks" class="populate form-control pull-right"
						id="socks" /></td>
				</tr>
				<tr>
					<th><span class="label label-default"> <input type="checkbox"
							name="chk_bom" value="chk_bom" /> BOM NO
					</span></th>
					<td><input name="BOM_NO" class="populate form-control pull-right"
						id="BOM_NO" /></td>
				</tr>
				<tr>
					<th></th>
					<td><div class="panel-footer text-right">
							<button id="button" class="btn">Search</button>
						</div></td>
				</tr>
			</table>

		</form>
	</div>
</div>
<script>
		$(function(){
			$("#dialog").dialog({
				modal: true,
				height: "auto",
                width: "auto",

				title:"Select Criteria for Search BOM"
				});
			});
	</script>
<?php
}
function search_bom_fom_material_modification_submit() {
	require ('admin/connection.php');
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	$SESS_AREA = trim ( $_SESSION ["SESS_AREA"] );
	
	$condition = '';
	if (isset ( $_POST ['chk_customer'] ) && $_POST ['chk_customer'] == 'chk_customer') {
		$cust_code = $_POST ['cust_code'];
		
		$condition .= " AND  g.[cust_code]='$cust_code' ";
	}
	
	if (isset ( $_POST ['chk_srf'] ) && $_POST ['chk_srf'] == 'chk_srf') {
		$sample_order_no = $_POST ['sample_order_no'];
		
		$condition .= " AND  g.[sample_order_no]='$sample_order_no' ";
	}
	
	if (isset ( $_POST ['chk_last'] ) && $_POST ['chk_last'] == 'chk_last') {
		$last = $_POST ['last'];
		
		$condition .= " AND  b.[LAST]='$last' ";
	}
	
	if (isset ( $_POST ['chk_article'] ) && $_POST ['chk_article'] == 'chk_article') {
		$PART_NO = $_POST ['apex_sales_part'];
		
		$condition .= " AND  b.APEX_SALES_PART='$PART_NO' ";
	}
	
	if (isset ( $_POST ['chk_upper_leather'] ) && $_POST ['chk_upper_leather'] == 'chk_upper_leather') {
		$upper_leather = $_POST ['upper_leather'];
		//$condition .= " AND b.element like 'leather%' AND b.material like '%$upper_leather%' ";
		$condition .= " AND b.[leather-1] like '%$upper_leather%' OR b.[leather-2] like '%$upper_leather%' ";
	}
	
	if (isset ( $_POST ['chk_upper_lining'] ) && $_POST ['chk_upper_lining'] == 'chk_upper_lining') {
		$lining = $_POST ['lining'];
		//$condition .= " AND b.element like 'lining%' AND b.material like '%$lining%' ";
		$condition .= " AND b.[lining-1] like 'lining%' Or b.[lining-2] like '%$lining%' ";
	}
	
	if (isset ( $_POST ['chk_socks'] ) && $_POST ['chk_socks'] == 'chk_socks') {
		$socks = $_POST ['socks'];
		$condition .= " AND b.element like '%socks%' AND b.material like '%$socks%' ";
	}
	
	if (isset ( $_POST ['chk_bom'] ) && $_POST ['chk_bom'] == 'chk_bom') {
		$BOM_NO = $_POST ['BOM_NO'];
		$condition .= " AND b.BOM_NO ='$BOM_NO' ";
	}
	
	$columns = '';
	// $query = " select element from [tbl_BOM] where sl<>'' $condition AND (element like '%upp%' OR element like '%lini%' OR element like '%sock%' OR element like '%lea%') GROUP BY element order by element;";
	
	/*
	 * $query = " select distinct element from [tbl_BOM] where sl<>'' $condition order by element;";
	 *
	 * $rs = odbc_exec ( $conn_db, $query );
	 * while ( odbc_fetch_row ( $rs ) ) {
	 * $val = odbc_result ( $rs, 'element' );
	 * $columns .= "[" . $val . "],";
	 * }
	 *
	 * $columns = rtrim ( $columns, "," );
	 */
	
	$columns = "[Leather-1],[Leather-2],[UPPER THREAD-1],[BOBIN THREAD-1],[SOCKS MATERIAL 1],[VAMP LINING],[Lining-1],[Lining-2],[Out Sole]";
	
	$sql = "select BOM_NO,APEX_SALES_PART,bom_group, $columns
	    	from (
	    	SELECT b.BOM_NO,b.APEX_SALES_PART,b.ELEMENT, b.MATERIAL,b.bom_group from
	    	tbl_BOM b 
			LEFT OUTER JOIN [tbl_bom_info_gds] g ON b.BOM_NO=g.BOM_NO AND b.pno=g.pno
	    	WHERE b.pno is null AND b.SL<>'' $condition
	    	GROUP BY b.BOM_NO, b.APEX_SALES_PART,b.ELEMENT, b.MATERIAL,bom_group
	    	) as X
	    	PIVOT (
	    	max(MATERIAL)
	    	for ELEMENT in ($columns)
	    	) as PVT GROUP BY BOM_NO,APEX_SALES_PART,bom_group, $columns
	    	ORDER BY BOM_NO;
	    	";
	
	$rss = odbc_exec ( $conn_db, $sql );
	$rs2 = odbc_exec ( $conn_db, $sql );
	$count = odbc_num_rows ( $rs2 );
	if ($count < 1) {
		echo '<div class="alert alert-warning">Sorry, does not match any data...</div>';
		exit ();
	}
	
	$fields = odbc_num_fields ( $rss );
	?>

 <div class="sidebar">

                            <ul>

                                <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                                <li>
                                    <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
                                </li>

                            </ul>

                        </div>
                        <div class="main-area">
                            <div class="table-content">


<form id="bom_material_a_c_r">

	<input type="hidden" name="sql" value="bom_material_update_submit">


	<div class="row-fluid">
		<div class="col-md-4">
			<div class="panel panel-default">
				<div class="panel-heading">
					<div class="row">
						<div class="col-md-8">
							<h5>Change BOM Material</h5>
						</div>
						<div class="col-md-4 text-right">
							<strong><a
								href="home.php?m=search_bom_fom_material_modification"
								class="btn btn-small"><i class="fa  fa-search"></i></a></strong>
						</div>
					</div>


				</div>
				<div class="panel-body">

					<table style="width: 100%">
						<tr>
							<td class="text-center"><h4>Section</h4></td>

							<td><select name="section" id="section_list"
								class="form-control Input-mini" required>
									<option></option>
	    					<?php
	
	$sql = "SELECT a.SECTION ,b.code
        FROM  dbo.tbl_part_material a left join  tbl_element_section b on a.SECTION=b.element_section
        group by a.SECTION,b.code
        order by b.code";
	
	$rs = odbc_exec ( $conn_db, $sql );
	
	while ( odbc_fetch_row ( $rs ) ) {
		echo '<option>' . odbc_result ( $rs, "SECTION" ) . '</option>';
	}
	
	?>
	    					</select></td>
						</tr>
						<tr>
							<td class="text-center"><h4>Element</h4></td>

							<td><select name="element" id="element2"
								class="form-control Input-mini" required>
									<option></option>
							</select></td>
						</tr>
					</table>

					<div class="row-fluid">

						<div class="col-md-12 thumbnail">
							<table width="100%">
								<tr>
									<td><h5>Material</h5></td>
									<td class="text-right"><strong><span class="badge badge-error">Only
												Material</span><input type="radio" name="area"
											value="material" checked><br /> <span
											class="badge badge-error">Material & Others</span><input
											type="radio" name="area" value="material+others" id="others">
									</strong></td>
								</tr>
								<tr>
									<td><input type="checkbox" name="chk_part"><span class="badge badge-success">Part Code</span></td>
									<td><input type="text" class="form-control material"
										name="new_material" id="material_111" placeholder="Part Code"
										required> <input type="hidden"
										class="form-control  MATERIALDESC" name="new_MATERIALDESC"
										id="MATERIALDESC_111"> <input type="hidden"
										class="form-control input-mini clr" name="new_um" id="um111">

									</td>
								
								
								<tr>
								
								
								<tr>
									<td colspan=2 class="text-right"><code id="new_material_dtls"></code></td>
								</tr>
								<tr>
									<td><input type="checkbox" name="chk_supplier"><span class="badge badge-success">Supplier</span> <br /></td>
									<td><input type="text" class="form-control supp_code clr"
										name="supp_code" id="b_supp_code" placeholder="Supplier"
										required></td>
								</tr>
								<tr class="others hide">
									<td><input type="checkbox" name="chk_finish_type"><span class="badge badge-success">Finish Type</span></td>
									<td><input type="text" name="new_finish_type"
										class="form-control finish_type" placeholder="Finish type"
										id="b_finish_type" /></td>
								</tr>
								<tr class="others hide">
									<td><input type="checkbox" name="chk_position"><span class="badge badge-success">Position</span></td>
									<td><input type="text" name="new_position"
										class="form-control position" placeholder="Position"
										id="b_position" /></td>
								</tr>
								<tr class="others hide">
									<td><input type="checkbox" name="chk_stampa"><span class="badge badge-success">Stampa Code</span></td>
									<td><input type="text" name="new_stampa_code"
										class="form-control stampa_code" placeholder="Stampa Code"
										id="b_stampa_code" /></td>
								</tr>
								<tr class="others hide">
									<td><input type="checkbox" name="chk_qty"><span class="badge badge-success"> Consumption</span></td>

									<td><input type="number" step="any"
										class="form-control input-small clr " name="new_quantity"
										id="new_quantity" placeholder="Consumption" required></td>

								</tr>
								<tr class="others hide">
									<td><input type="checkbox" name="chk_op_no"><span class="badge badge-success"> OP No</span></td>

									<td><input type="number" step="any"
										class="form-control input-small clr " name="new_op_no"
										id="new_op_no" placeholder="OP No" required></td>

								</tr>

								<tr class="others hide">
									<td><input type="checkbox" name="chk_grade"><span class="badge badge-success"> Grade</span></td>

									<td><input type="text" step="any"
										class="form-control input-small clr " name="new_grade"
										id="new_grade" placeholder="Grade" required></td>

								</tr>

								

								<tr class="others hide">
									<td><span id="new_material_dtls"></span></td>

									<td></td>

								</tr>
							</table>
							<div class="padded">
					
					<input type="checkbox" name="chk_revision_remarks" id="chk_revision_remarks"><span class="badge badge-success">Revision Remarks</span>
					<br/>
					<input type="text" name="new_revision_remarks"
										class="form-control" placeholder="Revision Remarks" required
										id="new_revision_remarks" />
				</div>
							<span class="label label-info">Only Change(s) will be effected on Checked Field(s)</span>
						</div>
					</div>
					
				</div>
				<!-- <div class="widget">
				<div class="widget-title">
					Revision Remarks Update
				</div>
				<div class="padded">
					
					<input type="checkbox" name="chk_revision_remarks" id="chk_revision_remarks"><span class="badge badge-success">Revision Remarks</span>
					<br/>
					<input type="text" name="new_revision_remarks"
										class="form-control" placeholder="Revision Remarks" required
										id="new_revision_remarks" />
				</div>
				</div> -->
				<div class="panel-footer text-center">
					<button type="button" class="btn btn-success bom_mat_change"
						id="add">Add</button>
					<button type="button" class="btn btn-info bom_mat_change"
						id="change">Change</button>
					<button type="button" class="btn btn-danger bom_mat_change"
						id="remove">Remove</button>
				</div>
			</div>

			<!-- <div class="widget">
				<div class="widget-title">
					Revision Remarks Update
				</div>
				<div class="padded">
					
					<input type="checkbox" name="chk_revision_remarks" id="chk_revision_remarks1"><span class="badge badge-success">Revision Remarks</span>
					<br/>
					<input type="text" name="new_revision_remarks1"
										class="form-control" placeholder="Revision Remarks"
										id="new_revision_remarks1" />
				</div>
				<div class="panel-footer">
					<button type="button" class="btn btn-danger"
						id="revision_remarks_change_btn">Revision Update</button>
				</div>
			</div> -->

			<div class="widget">
				<div class="widget-title">
					Mould Number Update
				</div>
				<div class="padded">
					
					<input type="checkbox" name="chk_mould_number" id="chk_mould_number"><span class="badge badge-success">Mould Number</span>
					<br/>
					<input type="text" name="new_mould_number"
										class="form-control" placeholder="Mould Number"
										id="new_mould_number" />
				</div>
				<div class="panel-footer">
					<button type="button" class="btn btn-danger"
						id="mould_number_change_btn">Mould Number Update</button>
				</div>
			</div>
		</div>

		<div class="col-md-8">
			<div class="panel panel-default">
				<div class="panel-heading">BOM List</div>
				<div class="panel-body" id="bom_list"
					style="overflow-x: auto; overflow-y: scroll;">
					<table class="table table-condensed table-bordered table-heading"
						id="my_table">
						<thead>
							<tr>
								<th><input type="checkbox" id="chkall"></th>
	    
	    							<?php
	
										for($x = 1; $x <= $fields; $x ++) {
											
											echo '<th nowrap>' . str_replace ( "_", " ", strtoupper ( odbc_field_name ( $rss, $x ) ) ) . '</th>';
										}
										echo '		</tr>
																		    										</thead>
																		    										<tbody>';
										$rid = 0;
										while ( odbc_fetch_row ( $rss ) ) {
											$rid ++;
											echo '<tr class="r_row"  id="' . $rid . '">';
											$bom = odbc_result ( $rss, 'BOM_NO' );
											
											for($x = 1; $x <= $fields; $x ++) {
												if ($x == 1) {
													echo '<td ><input type="checkbox" name="boms[]" class="boms chkbox" value="' . odbc_result ( $rss, $x ) . '"></td>';
												}
												echo '<td nowrap>' . odbc_result ( $rss, $x ) . '</td>';
											}
											echo '</tr>';
										}
										?>
							
						
						
						
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</form>

<script>


	            $(function () {

	            	function resize()
	            	{
	            	    var heights = window.innerHeight-210;
	            	    document.getElementById("bom_list").style.height = heights + "px";
	            	}
	            	resize();
	            	window.onresize = function() {
	            	    resize();
	            	};

	            	$("body").on("change","input[name='area']",function(){

	            		if ($("#others:checked").val()) {
		            		
	            			$(".others").removeClass("hide");
	            		    }
	            		    else {
	            		    	$(".others").addClass("hide");
	            		    }
			
	            		
			         })

		            
	            	$("#section_list").on("change",function(){
						var sec=$(this).val();
						console.log(sec);
						$.ajax({
							url:"techsheet/bom_material_modification.php",
							type:"POST",
							data:{"token":"get_elements", "section":sec},
							beforeSend:function(){
								$("#element2").html("");
								},
							success:function(result){
								
									$("#element2").html(result);

								}	
							})
						});
	              
	                	$('body').on('click', '.chkbox', function() {
	                		
	                			var id = $(this);
	                			
	                			if((id).is(":checked")){
	                			var row=$(this).parents('tr');
	                			 	row.css("background-color","#A1CD5F");
	                				$(this).parents('tr').find(".remark").attr("required",true);	
	                			}else{
	                				var row=$(this).parents('tr').css("background-color","#F7F7F6");
	                				$(this).parents('tr').find(".remark").attr("required",false);
	                			}
	                			$("#submit").attr('disabled',!$('.chkbox').is(':checked'));
	                	});

	                	$('body').on('click', '#chkall', function() {
	                		
	                			var id = $(this);
	                	
	                		if((id).is(":checked")){

	                			$(".chkbox").attr("checked",true);
	                		var row=$('.r_row');
	                		 	row.css("background-color","#A1CD5F");

	                		 	$(this).parents('tr .r_row').css("background-color","#F7F7F6");
	                		 	
	                		}else{
	                		var row=$('.r_row');
	                			row.css("background-color","#F7F7F6");

	                			$(".chkbox").attr("checked",false);
	                			}
	                		
	                		$("#submit").attr('disabled',!$('.chkbox').is(':checked'));
	                		
	                });



	                	var xmat=function(){
	                		var dtls=$("#MATERIALDESC_112").val();
	                		if(dtls!=""){
		                	dtls+="  "+$("#um112").val();
	                		$("#ex_material_dtls").html(dtls);
	                		}
		                }

	                	
	                	$("#material_112").on("blur",function(){
	                		setInterval(xmat, 1000);
		                });
	                	var nmat=function(){
	                		var dtls=$("#MATERIALDESC_111").val();
	                		if(dtls!="")
		                	dtls+= "  "+$("#um111").val();
		                	$("#new_material_dtls").html(dtls);
		                }	                	
	                	$("#material_111").on("blur",function(){
	                		setInterval(nmat, 1000);
		                });


/** Revision Remarks Addd/Update **/

$("body").on("click","#revision_remarks_change_btn",function(){

	if($(".chkbox").is(":checked")){

		var data =$("#bom_material_a_c_r").serialize();
		    data+="&token=bom_revision_remarks_change";

		    if($("#chk_revision_remarks").is(":checked")){
		    		if(confirm("Do you want to change Revision remarks")==false){
				                return false;
				        }

						$.ajax({
	                	url:"techsheet/bom_material_modification.php",
	                	type:"POST",
	                	data:data,
	                	asynch: true,
	                	complete:function($x){
		                	console.log($x);
		                	var obj =$.parseJSON($x['responseText']);
	                		alert(obj['status']);
	                		location.reload();
	                		}
		            }); 
			    
					}else{
						alert("Revision Remarks Checkbox is not Checked.");
    					return false;

					}

 				        

	}else{
		alert("Please select BOM(s)");
    	return false;
	}



})



/** Mould Addd/Update **/

$("body").on("click","#mould_number_change_btn",function(){

	if($(".chkbox").is(":checked")){

		var data =$("#bom_material_a_c_r").serialize();
		    data+="&token=bom_mould_number_change";

		    if($("#chk_mould_number").is(":checked")){
		    		if(confirm("Do you want to change Mould Number")==false){
				                return false;
				        }

						$.ajax({
	                	url:"techsheet/bom_material_modification.php",
	                	type:"POST",
	                	data:data,
	                	asynch: true,
	                	complete:function($x){
		                	console.log($x);
		                	var obj =$.parseJSON($x['responseText']);
	                		alert(obj['status']);
	                		location.reload();
	                		}
		            }); 
			    
					}else{
						alert("Revision Remarks Checkbox is not Checked.");
    					return false;

					}

 				        

	}else{
		alert("Please select BOM(s)");
    	return false;
	}



})



	                	/**
	                	* Add Material
	                	*
	                	  **/


	                	$("body").on("click",".bom_mat_change",function(){

		                	var operation=$(this).attr("id");

	                		if($(".chkbox").is(":checked")){
	                		}else{
		                		alert("Please select BOM(s)");
			                	return false;
		                	}

							if($("#section_list").val()==""){
								
				                alert("Section and Element required. ");
				                return false;
			                }
							if($("#new_revision_remarks").val()==""){
								
				                alert("Section revision remrks required. ");
				                return false;
			                }

						
				
			                var part=$("#material_111").val();
			                var com=$("#new_quantity").val();
			                var supp=$("#supp_code").val();

			                part=$.trim(part);
			                com=$.trim(com);
			                supp=$.trim(supp);

			                
			                if(confirm("Do you want to "+operation+" material??")==false){
				                return false;
				                }
							
		                	var data=$("#bom_material_a_c_r").serialize();
		                	data+="&token=bom_material_change&operation="+operation;
		                	
		                	 $.ajax({
			                	url:"techsheet/bom_material_modification.php",
			                	type:"POST",
			                	data:data,
			                	asynch: true,
			                	complete:function($x){
				                	console.log($x);
				                	var obj =$.parseJSON($x['responseText']);
			                		alert(obj['status']);
			                		location.reload();
			                		}
		                	}); 
			            });


			            /*
			            * UPDATE Material
			            */
			            
	            });
	        </script>
<?php
}
function HTMLTable($res, $sTable = "", $sRow = "") {
	$cFields = odbc_num_fields ( $res );
	$strTable = "<table $sTable ><thead><tr>";
	for($n = 1; $n <= $cFields; $n ++) {
		$strTable .= "<th $sRow><b>" . strtoupper ( str_replace ( "_", " ", odbc_field_name ( $res, $n ) ) ) . "</b></th>";
	}
	$strTable .= "</tr></thead><tbody>";
	while ( odbc_fetch_row ( $res ) ) {
		$strTable .= "<tr>";
		for($n = 1; $n <= $cFields; $n ++) {
			$cell = odbc_result ( $res, $n );
			if ($cell == '') {
				$strTable .= "<td $sRow>&nbsp;</td>";
			} else {
				$strTable .= "<td $sRow>" . $cell . "</td>";
			}
		}
		$strTable .= "</tr>";
	}
	$strTable .= "</tbody></table>";
	Return $strTable;
}


?>

<style>
.badge-error {
	background-color: #298CE1;
}
</style>


<?php



        function b_e_mail($to, $cc, $subject, $body) {

                ini_set('smtp_port', 465);
                                    ini_set('SMTP', 'mail.apexfootwearltd.com');
                                    ini_set('sendmail_from', 'ordermanage@apexfootwearltd.com');

            $email_from = "Order Management System <ordermanage@apexfootwearltd.com>";
            $email_subject = $subject;
            $email_message = $body;
            $email_to = $to;
            $headers = "From: " . $email_from . "\r\n";
            $headers .= 'Cc: ' . $cc . "\r\n";
       //     $headers .= 'Bcc: nizam@apexfootwearltd.com' . "\r\n";
//		$headers .= 'Bcc: qnhossain@apexfootwearltd.com' . "\r\n";
            $headers .= 'MIME-Version: 1.0' . "\r\n";
            $headers .= 'Content-Type: text/html; charset=ISO-8859-1' . "\r\n";
            $ok = @mail($email_to, $email_subject, $email_message, $headers);

            if ($ok) {
                return true;
            } else {
                return false;
            }
        }

        function bulk_bom_change_details($bom_no,$conn_db) {

            $style = "<style>
                table, td, th {    
                    border: 1px solid #ddd;
                    text-align: center;
                }

                table {
                    border-collapse: collapse;
                    width: 100%;
                }

                th, td {
                    padding: 5px;
                }
                </style>
                ";


            $user_id = $_SESSION['SESS_MEMBER_ID'];
            $e_message = '';
            $e_message.=$style;

            $sql2 = "SELECT DISTINCT(a.ELEMENT) ELEMENT FROM 
                    (SELECT ELEMENT from [tbl_BOM]  where bom_no='$bom_no'
                    UNION ALL
                    SELECT ELEMENT from [tbl_BOM_check_point]  where bom_no='$bom_no') a";
            $r = odbc_exec($conn_db, $sql2);
            $r1 = odbc_exec($conn_db, $sql2);
            while (odbc_fetch_row($r)) {
                $all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_M"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_M"] = '';

                $all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_F"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_F"] = '';

                $all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_P"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_P"] = '';

                $all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_S"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_S"] = '';

                $all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_Q"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_Q"] = '';

                $all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_U"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_U"] = '';
				
				 $all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_OP"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_OP"] = '';

                 $all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_G"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_G"] = '';
            }

            $b = "SELECT * from [tbl_BOM]  where bom_no=$bom_no";
            $new = odbc_exec($conn_db, $b);

            while (odbc_fetch_row($new)) {
                $all_element[odbc_result($new, "ELEMENT")]["NEW_M"] = trim(odbc_result($new, "MATERIAL"));
                $all_element[odbc_result($new, "ELEMENT")]["NEW_P"] = trim(odbc_result($new, "position"));
                $all_element[odbc_result($new, "ELEMENT")]["NEW_F"] = trim(odbc_result($new, "finish_type"));
                $all_element[odbc_result($new, "ELEMENT")]["NEW_S"] = trim(odbc_result($new, "stampa_code"));
				$all_element[odbc_result($new, "ELEMENT")]["NEW_Q"] = round(odbc_result($new, "QUANTITY"),3);
                $all_element[odbc_result($new, "ELEMENT")]["NEW_U"] = trim(odbc_result($new, "UOM"));
				$all_element[odbc_result($new, "ELEMENT")]["NEW_OP"] = trim(odbc_result($new, "op_no"));
				$all_element[odbc_result($new, "ELEMENT")]["NEW_G"] = trim(odbc_result($new, "GRADE"));
            }

            $c = "SELECT * from [tbl_BOM_check_point]  where bom_no=$bom_no";
            $old = odbc_exec($conn_db, $c);

            while (odbc_fetch_row($old)) {
                $all_element[odbc_result($old, "ELEMENT")]["OLD_M"] = trim(odbc_result($old, "MATERIAL"));
                $all_element[odbc_result($old, "ELEMENT")]["OLD_P"] = trim(odbc_result($old, "position"));
                $all_element[odbc_result($old, "ELEMENT")]["OLD_F"] = trim(odbc_result($old, "finish_type"));
                $all_element[odbc_result($old, "ELEMENT")]["OLD_S"] = trim(odbc_result($old, "stampa_code"));
                $all_element[odbc_result($old, "ELEMENT")]["OLD_Q"] = round(odbc_result($old, "QUANTITY"),3);
                $all_element[odbc_result($old, "ELEMENT")]["OLD_U"] = trim(odbc_result($old, "UOM"));
				$all_element[odbc_result($old, "ELEMENT")]["OLD_OP"] = trim(odbc_result($old, "op_no"));
				$all_element[odbc_result($old, "ELEMENT")]["OLD_G"] = trim(odbc_result($old, "GRADE"));
            }

            $table = '
                    <table style="text-align: center; padding:3px; border:1px; width:100%">
						<thead>                    
						<tr>
                            <th rowspan="2">Element</th>
                            <th colspan="2">Material</th>
                            <th colspan="2">Position</th>
                            <th colspan="2">Finish Type</th>
                            <th colspan="2">Stampa Code</th>
                            <th colspan="2">Qty</th>
                            <th colspan="2">UOM</th>
							<th colspan="2">OP NO</th>
							<th colspan="2">GRADE</th>
						</tr>
						<tr>
                            <th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
                            <th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
                            <th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
                            <th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
                            <th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
                            <th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
							<th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
                            <th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
                        </tr>
					</thead>
					<tbody>';

            $aa = 0;
             $total_inv_val="";
             $change_date=date("Y-m-d H:i:s");
            foreach ($all_element as $key => $val) {
                $aa++;
                $chk = 0;
                $row = "";
                $INS_VAL="";
                // Material Check
                if ($val["NEW_M"] != $val["OLD_M"]) {
                    $row.= '<tr><th>' . $key . '</td>			<td style="color:green">' . $val["NEW_M"] . '</td>			<td style="color:red">' . $val["OLD_M"] . '</td>';
					$INS_VAL.="('".$bom_no."','".$user_id."','".$change_date."','".$key."','".$val["OLD_M"]."','".$val["NEW_M"]."'," ;
                    $chk = 1;
                } else if ($val["NEW_M"] == $val["OLD_M"]) {
                    $row.= '<tr>	<td>' . $key . '</td>	<td colspan=2>' . $val["NEW_M"] . '</td>';
					$INS_VAL.="('".$bom_no."','".$user_id."','".$change_date."','".$key."','".$val["OLD_M"]."','".$val["NEW_M"]."'," ;
                }

                // position
                if ($val["NEW_P"] != $val["OLD_P"]) {
                    $chk = 1;
                    $row.='	<td style="color:green">' . $val["NEW_P"] . '</td>			<td style="color:red">' . $val["OLD_P"] . '</td>';
					$INS_VAL.="'".$val["OLD_P"]."','".$val["NEW_P"]."'," ;
                } else if ($val["NEW_P"] == $val["OLD_P"]) {
                    $row.= '			<td colspan=2>' . $val["NEW_P"] . '</td>';
					$INS_VAL.="'".$val["OLD_P"]."','".$val["NEW_P"]."'," ;
                }


                // Finish Type
                if ($val["NEW_F"] != $val["OLD_F"]) {
                    $chk = 1;
                    $row.='	<td style="color:green">' . $val["NEW_F"] . '</td>			<td style="color:red">' . $val["OLD_F"] . '</td>';

					$INS_VAL.="'".$val["OLD_F"]."','".$val["NEW_F"]."'," ;

                } else if ($val["NEW_F"] == $val["OLD_F"]) {
                    $row.='	<td colspan=2>' . $val["NEW_F"] . '</td>';

					$INS_VAL.="'".$val["OLD_F"]."','".$val["NEW_F"]."'," ;

                }

                // Stampa code
                if ($val["NEW_S"] != $val["OLD_S"]) {
                    $chk = 1;
                    $row.= '<td style="color:green">' . $val["NEW_S"] . '</td>	<td style="color:red">' . $val["OLD_S"] . '</td>';

					$INS_VAL.="'".$val["OLD_S"]."','".$val["NEW_S"]."'," ;
            
                } else if ($val["NEW_S"] == $val["OLD_S"]) {
                    $row.= '<td colspan=2>' . $val["NEW_S"] . '</td>';

					$INS_VAL.="'".$val["OLD_S"]."','".$val["NEW_S"]."'," ;
            
                }

                // Qty
                if ($val["NEW_Q"] != $val["OLD_Q"]) {
                    $chk = 1;
                    $row.= '<td style="color:green">' . $val["NEW_Q"] . '</td>	<td style="color:red">' . $val["OLD_Q"] . '</td>';

					$INS_VAL.="'".$val["OLD_Q"]."','".$val["NEW_Q"]."'," ;

                } else if ($val["NEW_Q"] == $val["OLD_Q"]) {
                    $row.= '<td colspan=2>' . $val["NEW_Q"] . '</td>';

					$INS_VAL.="'".$val["OLD_Q"]."','".$val["NEW_Q"]."'," ;

                }


                // UOM
                if ($val["NEW_U"] != $val["OLD_U"]) {
                    $chk = 1;
                    $row.= '<td style="color:green">' . $val["NEW_U"] . '</td>	<td style="color:red">' . $val["OLD_U"] . '</td>';

					$INS_VAL.="'".$val["OLD_U"]."','".$val["NEW_U"]."'," ;

                } else if ($val["NEW_U"] == $val["OLD_U"]) {
                    $row.= '			<td colspan=2>' . $val["NEW_U"] . '</td>';

					$INS_VAL.="'".$val["OLD_U"]."','".$val["NEW_U"]."'," ;

                }


                // OP
                if ($val["NEW_OP"] != $val["OLD_OP"]) {
                    $chk = 1;
                    $row.= '<td style="color:green">' . $val["NEW_OP"] . '</td>	<td style="color:red">' . $val["OLD_OP"] . '</td>';

					$INS_VAL.="'".$val["OLD_OP"]."','".$val["NEW_OP"]."'," ;

                } else if ($val["NEW_OP"] == $val["OLD_OP"]) {
                    $row.= '<td colspan=2>' . $val["NEW_OP"] . '</td>';

					$INS_VAL.="'".$val["OLD_OP"]."','".$val["NEW_OP"]."'," ;
                }



                // GRADE
                if ($val["NEW_G"] != $val["OLD_G"]) {
                    $chk = 1;
                    $row.= '
		            <td style="color:green">' . $val["NEW_G"] . '</td>
		            <td style="color:red">' . $val["OLD_G"] . '</td>';

		            $INS_VAL.="'".$val["OLD_G"]."','".$val["NEW_G"]."'," ;


                } else if ($val["NEW_G"] == $val["OLD_G"]) {
                    $row.= '
		            <td colspan=2>' . $val["NEW_G"] . '</td>';

		            $INS_VAL.="'".$val["OLD_G"]."','".$val["NEW_G"]."')," ;

                }


                $row.='</tr>';

                if ($chk == 1) {
                    $table.=$row;

                    $total_inv_val.=$INS_VAL;
                }

                $chk = 0;
            }

            $table.='</tbody></table>';


             if($total_inv_val!=""){
                $total_inv_val=rtrim($total_inv_val,",");
              $qry="INSERT INTO [tbl_BOM_CHANGES](
                        [BOM_NO],[user_id],[CHANGEDATE] ,[ELEMENT]
                      ,[MATERIAL_OLD]
                      ,[MATERIAL_NEW]
                      ,[position_OLD]
                      ,[position_NEW]
                      ,[finish_type_OLD]
                      ,[finish_type_NEW]
                      ,[stampa_code_OLD]
                      ,[stampa_code_NEW]
                      ,[QUANTITY_OLD]
                      ,[QUANTITY_NEW]
                      ,[UOM_OLD]
                      ,[UOM_NEW]
                      ,[OP_NO_OLD]
                      ,[OP_NO_NEW]
                      ,[grade_OLD]
                      ,[grade_NEW]) VALUES ".$total_inv_val;
                odbc_exec($conn_db, $qry);
            }


            $e_message.=$table;
            return $e_message;
        }

        function bulk_bom_change_email($bom_no, $conn_db) {
           
          
            $sql = "SELECT[sl]
      ,[user_id]
      ,[user_name]
      ,[user_pass]
      ,[user_email]
      ,[user_level]
      ,[user_area]
  FROM [tbl_user]
  WHERE user_area in('OM','MRP Admin','MRP User','IM','PD','Costing')
   AND (user_email is not null and ltrim(rtrim(user_email)) !='')
  ";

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


            $to = $_SESSION['SESS_EMAIL'];

            $to_name = $_SESSION['SESS_NAME'];
            $table_data = '';

            $email_message = 'Dear OM/MRP Team,<br/><br/>
User ' . $to_name . ' has made the following change(s) in  <strong>BOM. ' . $bom_no . '</strong><br/>';


            $change = bulk_bom_change_details($bom_no,$conn_db);

			echo $change;
            $email_message = $email_message . $change;

            $qry = "select order_id,ord.sample_order_no, shop_order_no,ord.apex_sales_part, ord.cust_code, ord.cust_name, ord.cd_date, ord.totalQty as Order_Quantity from tbl_order ord, VIEW_SAMPLE_ALL smp
					where ord.sample_order_no=smp.sample_order_no
					and smp.bom_no in('$bom_no')";

            $res = odbc_exec($conn_db, $qry);

            $res2 = odbc_exec($conn_db, $qry);
            if (odbc_num_rows($res2) > 0) {
                $sTable = "table gridtable table-bordered";
                $sRow = "";
                $table_data = ODBCToHTMLTable($res, $sTable, $sRow);

                $email_message.="Which is connected with following order(s).";
                $email_message.=$table_data;
            }
            $email_message.='<br>
                    <br>
                    To view the change(s) <a href="http://172.16.1.7/order_manage/"> click here </a>.
                    <br>
                    <br>
                    Thanks.<br>
                    Order Management System
                    <br/>

                    <br/>
                    <i>*** This is system generated notification. Please do not reply. ***</i>
                    ';

            $subject = 'BOM Update BY ' . strtoupper($to_name);

//echo $email_message;

            /* Store email */

            $e_code = uniqid($_SESSION['SESS_MEMBER_ID']);
            $user_id = $_SESSION['SESS_MEMBER_ID'];

            $d_time = date('Y-m-d H:i:s');

            $SQL = "INSERT INTO [tbl_email]
           ([e_from]
           ,[e_sub]
           ,[e_body]
           ,[e_code]
           ,[entry_date])
     VALUES
           ('$to'
           ,'$subject'
           ,'$email_message'
           ,'$e_code'
           ,'$d_time')";

            odbc_exec($conn_db, $SQL);

            $sql = "SELECT[sl]
            ,[user_id]
            ,[user_name]
            ,[user_pass]
            ,[user_email]
            ,[user_level]
            ,[user_area]
        FROM [tbl_user]
        WHERE user_area in('OM','MRP Admin','MRP User')
        AND user_email is not null ";

            $rs = odbc_exec($conn_db, $sql);

            $value = "(
      '$e_code'
      ,'$to'
      ,'$user_id'
      ,1
      ,'$d_time'),";

            while (odbc_fetch_row($rs)) {
                $e_user_id = odbc_result($rs, 'user_id');
                $e_user_email = odbc_result($rs, 'user_email');
                $value.=" (
        '$e_code'
        ,'$e_user_email'
        ,'$e_user_id'
        ,1
        ,'$d_time'),";
            }
            $value = rtrim($value, ",");

            $Query = "INSERT INTO [tbl_email_status]
           ([e_code]
           ,[e_receiver]
           ,[e_receiver_id]
           ,[e_status]
           ,[e_update])
     VALUES
           $value
";

            odbc_exec($conn_db, $Query);

            /* Store email end */

           // b_e_mail($cc, $to, $subject, $email_message);
		    sendEmailib($to,$cc, $subject, $email_message);
        }
        

function bulk_bom_checkpoint_set($bom_no, $conn){
			
			// Delete Form Check point
        odbc_exec($conn, "DELETE FROM [tbl_BOM_check_point] where BOM_NO='$bom_no' ");
        // Take a backup into check point
		$q="INSERT INTO tbl_BOM_check_point([sl]
      ,[BOM_NO]
      ,[APEX_SALES_PART]
      ,[LAST]
      ,[REVISION]
      ,[ALTERNATIVENO]
      ,[ELEMENT_ID]
      ,[ELEMENT_SECTION]
      ,[ELEMENT_CODE]
      ,[ELEMENT]
      ,[MATERIAL]
      ,[MATERIALDESC]
      ,[UOM]
      ,[QUANTITY]
      ,[CREATEDATE]
      ,[user_id]
      ,[RATE]
      ,[ref_no]
      ,[PART_NO_IFS]
      ,[DESCRIPTION_IFS]
      ,[UNIT_MEAS_IFS]
      ,[PART_UPDATE_BY]
      ,[position]
      ,[finish_type]
      ,[stampa_code]
      ,[bom_group]
      ,[OP_NO]
      ,[grade]
      ,[supp_code]
      ,[note]
      ,[pno])
	  SELECT [sl]
      ,[BOM_NO]
      ,[APEX_SALES_PART]
      ,[LAST]
      ,[REVISION]
      ,[ALTERNATIVENO]
      ,[ELEMENT_ID]
      ,[ELEMENT_SECTION]
      ,[ELEMENT_CODE]
      ,[ELEMENT]
      ,[MATERIAL]
      ,[MATERIALDESC]
      ,[UOM]
      ,[QUANTITY]
      ,[CREATEDATE]
      ,[user_id]
      ,[RATE]
      ,[ref_no]
      ,[PART_NO_IFS]
      ,[DESCRIPTION_IFS]
      ,[UNIT_MEAS_IFS]
      ,[PART_UPDATE_BY]
      ,[position]
      ,[finish_type]
      ,[stampa_code]
      ,[bom_group]
      ,[OP_NO]
      ,[grade]
      ,[supp_code]
      ,[note]
      ,[pno]
	  FROM tbl_BOM where BOM_NO='$bom_no'";
        odbc_exec($conn, $q);
	}


	function bom_revision_reason_report(){
		?>
		 <div class="sidebar">
		    <ul>
		        <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
		        <li>
		            <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
		        </li>
		    </ul>
		</div>
		<div class="main-area">
			<div class="table-content">
				<div class="row-fluid">
					<div class="col-md-2">
						<form method="POST" action="techsheet.php">
							<input type="hidden" name="sql" value="bom_revision_reason_report_submit">
							<div class="panel panel-default">
								<div class="panel-heading">
									<div class="row">
										<div class="col-md-8">
											<h5>Search Changes</h5>
										</div>
									</div>
								</div>
								<div class="panel-body">
									Modification Date
									<input type="text" class="form-control datepicker" name="date_from" placeholder="Date From" required="required" />
									<input type="text" class="form-control datepicker" name="date_to" placeholder="Date To"  required="required" />

								</div>
								<div class="panel-footer">
									<button type="submit">Submit</button>
								</div>
							</div>
						</form>
					</div>
		<?php
	}

	function bom_revision_reason_report_submit(){

		include "admin/connection.php";

		$from_date=$_POST["date_from"];
		$to_date=$_POST["date_to"];

		$Query="SELECT [CHANGEDATE]
	      , o.order_id, o.shop_order_no, o.sample_order_no, o.cust_name, o.apex_sales_part, o.last
	      ,bc.[BOM_NO]      ,[ELEMENT]      ,[MATERIAL_OLD]
	      ,[MATERIAL_NEW]      ,[UOM_OLD]      ,[UOM_NEW]
	      ,[QUANTITY_OLD]      ,[QUANTITY_NEW]      ,[position_OLD]
	      ,[position_NEW]      ,[finish_type_OLD]      ,[finish_type_NEW]
	      ,[stampa_code_OLD]      ,[stampa_code_NEW]      ,[OP_NO_OLD]
	      ,[OP_NO_NEW]      ,[grade_OLD]      ,[grade_NEW]
	      ,bc.[user_id]      
	      ,'' IB_Revision_Remarks      ,'' PD_Revision_Remarks
	      ,'' Source_PD_IB_ILD      ,'' Revision_By      ,'' Acknowledged_by
	      ,'' Authorized_by      ,'' Letter_No

		  FROM [AFLDB].[dbo].[tbl_BOM_CHANGES] bc
		  left outer join view_im_order_with_sample o on bc.bom_no=o.bom_no
		  where cast (changedate as date) between '$from_date' and '$to_date'
		  and order_id is not null
		  order by [CHANGEDATE]
		      , o.order_id ";



		  $r=odbc_exec($conn_db, $Query);

		  $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'BOM Revision Reason Report';
		  $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $Query;

		?>
						<div class="col-md-10">
							<div class="panel panel-default">
								<div class="panel-heading">
									    <a href="write_excel.php" id="excel" class="btn btn-mini btn-primary pull-right" target="_blank"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a>
								</div>
								<div class="panel-body">
									<?php 
									odbc_result_all($r,'class="table table-condensed table-bordered"');

									?>
								</div>
							</div>
						</div>

				</div>
			</div>
		</div>

		<?php

	}

?>
