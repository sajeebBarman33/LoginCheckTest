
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
				<h4> INSPECTION CERTIFICATION/REPORT</h4>
			</div>
		</div>
	<div class="row-fluid">
		<div class="col-md-3">
			<form action="../../inspection_certificate.php" target="_blank" method="GET">
			<div class="panel panel-default">
				<div class="panel-heading">
					Search Window
				</div>
				<div class="panel-body">
					<input type="text" placeholder="Shop Order No" name="shop_order_no" id="shop_order_no">
				</div>
				<div class="panel-footer">
					<button type="button" id="s_btn" class="btn btn-primary">Submit</button>
				</div>

			</div>
		</form>

		</div>
		<div class="col-md-9">
			<iframe name="abc_frame" id="abc_frame" src="about:blank" frameborder="0" scrolling="no" width="100%" height="500px;"></iframe>
		</div>

	</div>
</div>
</div>

<script type="text/javascript">
	$("document").ready(function(){
		$("#s_btn").on("click",function(){
			var shop_order_no=$("#shop_order_no").val();
			var url="../../inspection_certificate.php?shop_order_no="+shop_order_no;
			$("#abc_frame").attr("src",url);

		})
	})
</script>

