
<div class="sidebar">
    <ul>
        <li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
    </ul>
</div>

<div class="main-area">
    <div class="table-content">
        <div class="headerbar">
            <div style="padding:1px;">
                <h4>SRF</h4>
            </div>
        </div>

<div class="row-fluid">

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
							<FORM method="POST" action="'.base_url().'techsheet.php">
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

</div>
</div>