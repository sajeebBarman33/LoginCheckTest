<?php

include("home.php");


?>
<div>
	<h1>Email Info Dashboard</h1>
	
	<table class="table table-striped table-bordered">
		
		<thead>
			<th>Email From</th>
			<th>Email Sub</th>
			<th>Email Body</th>			
		</thead>

        <tbody>
        	<?php
        	include('admin/connection.php');
			$sql ="select top 5 * from tbl_email order by sl asc";
			$rs = odbc_exec($conn_db, $sql);

			while (odbc_fetch_row($rs)) {
				?>
                 <tr>
				 <td><?php echo odbc_result($rs, "e_from") ?></td>
		         <td><?php echo odbc_result($rs, "e_sub") ?></td>
		         <td><?php echo odbc_result($rs, "e_body") ?></td>
		         </tr>
		         	<?php
			}
           ?>
		
	</tbody>
	</table>
</div>
