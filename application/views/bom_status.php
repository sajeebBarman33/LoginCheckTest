<div class="sidebar">
    <ul>
        <li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
    </ul>
</div>

<div class="main-area">
    <div class="table-content">
        <div class="headerbar">
            <div style="padding:1px;">
                <h4>PARTIAL COMPLETE BOM</h4>
            </div>
        </div>

<div class="row-fluid">

	<div class="col-md-6">
	<div class="widget">
<div class="widget-title">
<H4>Pending Complete BOM List</H4>
</div>
<div class="padded">
	
		<table class="table table-bordered table-condensed table-datatable"
				id="datatable-1">
				<tr>
				<th>BOM NO</th>
				<th>ARTICLE</th>
				<th>STATUS OF BOM</th>
				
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

</div>
</div>