
<div class="sidebar">
    <ul>
        <li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
    </ul>
</div>

<div class="main-area">
    <div class="table-content">
        <div class="headerbar">
            <div style="padding:1px;">
                <h4>DASHBOARD</h4>
            </div>
        </div>

<div class="row-fluid">
<?php

if($area=='IM'){
?>
	<div class="col-md-4">
	<div class="panel panel-success">
			<div class="panel-heading">
					<h5>List For Order Release</h5>
</div>
<div class="padded">
<table class="table table-bordered table-condensed">
		<tr>
				<th>ORDER ID</th>
				<th>CUSTOMER </th>
				<th>PO REF NO </th>
				<th>APEX SALES PART</th>
				<th>LAST</th>
				
		</tr>
		
		
<?php

foreach($release_list as $r){
	echo '<tr>
	<td>'.$r['order_id'].'</td>
	<td>'.$r['cust_name'].'</td>
	<td>'.$r['po_ref_no'].'</td>
	<td>'.$r['apex_sales_part'].'</td>
	<td>'.$r['last'].'</td>
	
	</tr>';
}
?>
</table>
</div>
</div>	
	</div>

	<div class="col-md-4">
<div class="panel panel-warning">
			<div class="panel-heading">
					<h5>List For Techsheet Release</h5>
</div>
<div class="padded">
<table class="table table-bordered table-condensed">
		<tr>
				<th>Order ID</th>
				<th>Customer </th>
				<th>PO Ref No </th>
				<th>Article</th>
				<th>Last</th>
				
		</tr>
<?php

foreach($spec_submit_list as $r){
	echo '<tr>
	<td>'.$r['order_id'].'</td>
	<td>'.$r['cust_name'].'</td>
	<td>'.$r['po_ref_no'].'</td>
	<td>'.$r['apex_sales_part'].'</td>
	<td>'.$r['last'].'</td>
	</tr>';
}
?>

</table>
</div>
</div>		
	</div>

	<div class="col-md-4">
<div class="panel panel-danger">
			<div class="panel-heading">
					<h5>List For MDL Order Change</h5>
</div>
<div class="padded">
	<table class="table table-bordered table-condensed">
		<thead>
			<th></th>
			<th>Order ID</th>
			<th>Customer</th>
			<th>PO Ref No</th>
			<th>Apex Sales Part</th>
		</thead>
		<tbody>
	

<?php
$i=0;
foreach($changed_mdl_order_list as $c){
	$i++;

//                          <button type="button" class="btn btn-primary btn_cng_dtls"><i class="fa fa-info"></i></button>


	echo '<tr id="'.$i.'">

                            
                            <td>

                            <input type="hidden" class="PREFISSO" name="PREFISSO'.$i.'" value="'.$c["PREFISSO"].'" disabled>
                                <input type="hidden" class="NORDCLI" name="NORDCLI'.$i.'" value="'.$c["NORDCLI"].'" disabled>
                                <input type="hidden" class="NRIGOCL" name="NRIGOCL'.$i.'" value="'.$c["NRIGOCL"].'" disabled>
                                
                            </td>
                            <td>'.$c["order_id"].'</td>
                            <td>'.$c["cust_name"].'</td>
                            <td>'.$c["po_ref_no"].'</td>
                            <td>'.$c["apex_sales_part"].'</td>
                            

                         </tr>';

}
?>
</tbody>
</table>
</div>

</div>
</div>
<?php
}

if($user_id=="akram"){
?>
<select id="ssn" class="input-mini">
<option value="SS" <?php if($current_season['season']=='SS') echo "SELECTED"; ?>>SS</opiton>
<option value="AW" <?php if($current_season['season']=='AW') echo "SELECTED"; ?>>AW</opiton>
</select>
<select id="ssn_year"  class="input-mini">
<?php for($i=date("y")+1; $i>=14;$i--)
echo '<option value="'.$i.'" '.(($current_season['season']==$i) ? "SELECTED":"").'>'.$i.'</option>' ?>
</select>

<div id="om_order_summary">
<table class="table table-bordered table-condensed table-datatable" id="datatable-1" >
		<tr>
				<th>Year</th>
				<th>Month</th>
				<th>Total Order</th>
				<th>Spec Qty</th>
				<th>Spec Pending</th>
				<th>Sample Appr</th>
				<th>Sample Appr Pending</th>
				<th>Spec with IB</th>
				<th>Spec with OM</th>
				<th>BOM Pending</th>
				<th>Planned</th>
				<th>Released</th>
		</tr>
		
		
<?php

foreach($om_order_summary as $r){
	echo '<tr>
	<td>'.$r['year'].'</td>
	<td>'.$r['month_name'].'</td>
	<td>'.$r['Total_order'].'</td>
	<td>'.$r['Spec_Qty'].'</td>
	<td>'.$r['Spec_Pending_Qty'].'</td>
	<td>'.$r['Sample_Approved_Qty'].'</td>
	<td>'.$r['Sample_Approval_Pending_Qty'].'</td>
	<td>'.$r['Spec_with_IB_Qty'].'</td>
	<td>'.$r['Spec_with_OM_Qty'].'</td>
	<td>'.$r['BOM_Pending_Qty'].'</td>
	<td>'.$r['Planned_Qty'].'</td>
	<td>'.$r['Released_Qty'].'</td>
	
	</tr>';
}
?>
</table>
</div>


<?php
}

//pd
if ( $area == 'OM'){
	?>
	<div class="col-md-6">
	<div class="widget">
<div class="widget-title">
<H4>SRF Receive Pending List</H4>
</div>
<div class="padded">
	
		<table class="table table-bordered table-condensed table-datatable"
				id="datatable-1">
				<tr>
				<th>SRF</th>
				<th>ARTICLE</th>
				<th>LAST</th>
				<th>ACTION</th>
				</tr>
				
				
				<?php
				
				foreach ( $om_srf_receive_pending_form_others as $r ) {
					echo '<tr>
						<td>' . $r ['sample_order_no'] . '</td>
						<td>' . $r ['apex_sales_part'] . '</td>
						<td>' . $r ['last'] . '</td>
						<td>
							<FORM method="POST" action="techsheet.php">
								<input type="hidden" name="sample_order_no" value="' . $r ['sample_order_no']. '">
								<input type="hidden" name="BOM_ID" value="' . $r ['bom_no']. '">
								<input type="hidden" name="pno" value="' . $r ['pno']. '">
								<input type="hidden" name="sql" value="srf_receive_from_others">
								 <input type="hidden" name="user_from_id" value="'.uniqid().'"/>
								<button class="btn" type="submit">Receive <i class="fa fa-get-pocket"></i></button>

							</form>
						  </td>
						</tr>';
				}
				?>
</table>
</div>
</div>
</div>
<!--
<div class="col-md-6">
<div class="widget">
<div class="widget-title">
	BOM Open Request Pending List
</div>
<div class="padded">
		<table class="table table-bordered table-condensed table-datatable"
				id="datatable-1">
				<tr>
				<th>SRF</th>
				<th>BOM</th>
				<th>REMARKS</th>
				<th>STATUS</th>
				<th>REQUEST DATE</th>
				<th>ACTION</th>
				</tr>
				
				<?php
				
				foreach ( $om_srf_receive_pending_form_others as $r ) {
					echo '<tr>
						<td>' . $r ['sample_order_no'] . '</td>
						<td>' . $r ['bom_no'] . '</td>
						<td>' . $r ['bom_open_req_remarks'] . '</td>
						<td>' . $r ['req_status'] . '</td>
						<td>' . $r ['req_date'] . '</td>
						<td>
							<FORM method="POST" action="techsheet.php">
								<input type="hidden" name="BOM_ID" value=""' . $r ['bom_no']. '>
								<input type="hidden" name="pno" value="' . $r ['pno']. '">
								<input type="hidden" name="sample_order_no" value="' . $r ['sample_order_no']. '">
								<input type="hidden" name="sql" value="bom_open_request_complete_submit">
								<button class="btn btn-primary" type="submit">Open</button> 	
							</form>
						  </td>
						</tr>';
				}
				?>
</table>
</div>
</div>
-->

</div>
<div class="col-md-6">
<div class="widget">
<div class="widget-title">
<H4>Partial BOM Complete List</H4>
</div>
<div class="padded">
	
		<table class="table table-bordered table-condensed table-datatable"
				id="datatable-1">
				<tr>
				
				<th>BOM NO</th>
				<th>ARTICLE</th>
				<th>STATUS</th>
				
				</tr>
				
				
				<?php
				
				foreach ( $partial_bom_complete_list as $r ) {
					echo '<tr>
						<td>' . $r ['bom_no'] . '</td>
						<td>' . $r ['apex_sales_part'] . '</td>
						<td>' . $r ['status_of_bom'] . '</td>
						
						</tr>';
				}
				?>
</table>
</div>
</div>
</div>



<?php
}
?>
</div>