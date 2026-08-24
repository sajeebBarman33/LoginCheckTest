
<form method="POST" action="ib_inspection_save"
	enctype="multipart/form-data">
	<input type="hidden" name="user_from_id"
		value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
	<div class="sidebar">
		<ul>
			<li><a href="home.php?m=home"><img alt=""
					src="<?php echo base_url(); ?>images/dashboard24x24.png"
					title="Dashboard"></a></li>
			<li><a href="home.php?m=im_search"><img alt=""
					src="<?php echo base_url(); ?>images/search.png" title="Search"></a></li>


		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<div style="padding: 1px;">
					<h4>CHECKING AREA</h4>
				</div>
			</div>
			<div class="row-fluid">
				<div class="col-md-6" id="check_area">
					<div class="widget">
						<div class="widget-title">
							LIST OF MATERIAL CHECKING ATEA <span
								class="pull-right btn btn-primary" id="add_material_check_area"><i
								class="fa fa-plus"></i></span>
						</div>
						<div class="padded">

							<table class="table table-bordered table-condensed">
								<thead>
									<tr>
										<th>SERIAL</th>
										<th>MATERIAL CHECKING ATEA</th>
										<th>ACTION</th>
									</tr>
								</thead>
								<tbody>
								<?php
								$cats = 0;
								foreach ( $material_chk_area as $chk ) :
									
									?>
										<tr>
										<td class="sl"><?php echo $chk->sl; ?></td>
										<td class="checking_area"> <?php echo $chk->material_checking_area; ?></td>
										<td><span class="btn btn-mini edit_material_check"
											id="edit_material_check_<?php echo $chk->sl; ?>"><i
												class="fa fa-edit"></i></span> <span
											class="btn btn-danger btn-mini remove_material_check"
											id="remove_material_check_<?php echo $chk->sl; ?>"><i
												class="fa fa-times"></i></span></td>
									</tr>
										<?php
								endforeach
								;
								?>
								</tbody>
							</table>
						</div>
					</div>
				</div>

				<div class="col-md-6" id="check_area">
					<div class="widget">
						<div class="widget-title">
							LIST OF WORKMANSHIP CHECKING ATEA <span
								class="pull-right btn btn-primary"
								id="add_workmanship_check_area"><i class="fa fa-plus"></i></span>
						</div>
						<div class="padded">

							<table class="table table-bordered table-condensed">
								<thead>
									<tr>
										<th>SERIAL</th>
										<th>WORKMANSHIP CHECKING ATEA</th>
										<th>ACTION</th>
									</tr>
								</thead>
								<tbody>
								<?php
								foreach ( $Workmanship_chk_area as $chk ) :
									?>
										<tr>
										<td class="sl"><?php echo $chk->sl; ?></td>
										<td class="checking_area"><?php echo $chk->Workmanship_checking_area; ?></td>
										<td><span class="btn btn-mini edit_workmanship"
											id="edit_workmanship_<?php echo $chk->sl; ?>"><i
												class="fa fa-edit"></i></span> <span
											class="btn btn-danger btn-mini remove_workmanship"
											id="remove_workmanship_<?php echo $chk->sl; ?>"><i
												class="fa fa-times"></i></span></td>
									</tr>
										<?php
								endforeach
								;
								?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div id="dialog-form">
		<input type="hidden" name="token" value="" id="sl">
		<input type="hidden" name="token" value="" id="token"> <input
			type="text" name="area" id="area" class="form-control">

	</div>
	<script>
</script>
</form>