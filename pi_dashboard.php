<?php
include ("home.php");

?>
<table class="table table-striped table-bordered table-responsible" id="datatable-4">

			<thead>
			
			    <th>PI NO </th>
				<th>CUSTOMER NAME</th>
				
				<th>APEX Code</th>
				
				
			</thead>

			<tbody>
			<?php
             include("admin/connection.php");

			$sql = "Select a.pi_no,b.cust_name,b.apex_code from tbl_pi_main a, tbl_pi_list b where a.pi_no=b.pi_no group by a.pi_no,b.cust_name,b.apex_code";
			$res = odbc_exec($conn_db,$sql);
			
			while(odbc_fetch_row($res)){
				$pi_no = odbc_result($res,"pi_no");
				$cust_name = odbc_result($res,"cust_name");
				$apex_code = odbc_result($res,"apex_code");
			?>
			<tr>
			<td><?php echo $pi_no ?></td>
            <td><?php echo $cust_name ?></td>
            <td><?php echo $apex_code ?></td>			
			</tr>
			<?php
			}
			?>
			</tbody>
			</table>
