<?php include 'home.php';?>
<div>
	<div class="sidebar">

			<ul>

				<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				<li>
				<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
				</li>

			</ul>

		</div>
	<div class="container-fluid" style="margin-left:90px ; margin-right:90px;">
		<h1 align="center">Construction Info Dashboard</h1>

		<table class="table table-striped table-bordered" id="datatable-4">

			<thead>
				<th>Sales Part</th>
				<th>Construction Category</th>
				<th>Action</th>
			</thead>

			<tbody>
				<?php
					include 'admin/connection.php';
					$sql = "select  * from tbl_construction_category order by sl asc";
					$rs = odbc_exec($conn_db, $sql);

					while (odbc_fetch_row($rs))
					 {
						$sl = odbc_result($rs, 'sl');
						$sales_part = odbc_result($rs, "sales_part");
						$construction_category = odbc_result($rs, "construction_category");

				?>
					<tr>
					<td><?php echo $sales_part ?></td>
					<td><?php echo $construction_category ?></td>
					<td><button class="btn btn-secondary"><a href="home.php?m=construction_edit_form&sl=<?php echo $sl ?>">Edit</a></button></td>
					</tr>
				<?php
	                  }
				?>

		    </tbody>
		</table>
	</div>
</div>