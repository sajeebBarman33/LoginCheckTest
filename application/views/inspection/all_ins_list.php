<?
?>
<div class="sidebar">
	<ul>
		<li><a href="home.php?m=home"><img alt=""
				src="<?php echo base_url(); ?>images/dashboard24x24.png"
				title="Dashboard"></a></li>
		<li><a href="inspection/final_insp/all_insp_search"><img alt=""
				src="<?php echo base_url(); ?>images/search.png" title="Search"></a></li>
	</ul>
</div>
<div class="main-area">
	<div class="table-content">
		<div class="headerbar">
			<div style="padding: 1px;">
				<h4> INSPECTION LIST</h4>
			</div>
		</div>

		<div class="row-fluid">
			<div class="widget">
				<div class="widget-title">
					<a onclick='tableToExcel("datatable-1")' class="btn btn-deafult"><i class="fa fa-file-excel-o fa-2x"></i></a>
				</div>
				<div class="padded table-responsive">
					<?php echo $inspection_data; ?>
					
				</div>

			</div>

		</div>
	</div>
</div>

<script type="text/javascript">
	
	var tableToExcel = (function() {
  var uri = 'data:application/vnd.ms-excel;base64,'
    , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>'
    , base64 = function(s) { return window.btoa(unescape(encodeURIComponent(s))) }
    , format = function(s, c) { return s.replace(/{(\w+)}/g, function(m, p) { return c[p]; }) }
  return function(table, name) {
    if (!table.nodeType) table = document.getElementById(table)
    var ctx = {worksheet: name || 'Worksheet', table: table.innerHTML}
    window.location.href = uri + base64(format(template, ctx))
  }
})()
</script>
