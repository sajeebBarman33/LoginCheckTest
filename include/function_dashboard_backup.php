<?php 
function dashboard(){
	$user_id=$_SESSION['SESS_MEMBER_ID'];
	$area=$_SESSION['SESS_AREA'];
	
	if($area=="IM")
	{				
	?>

	<div class="sidebar">

		<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >

		<ul>
			
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li><a href="home.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>
			<li>
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
			</li>
		</ul>

	</div>

<div class="main-area">

			
	<div class="table-content">

		<div class="headerbar">
			<div style="padding:1px;">
				<h4>Dashboard</h4>
			</div>
		</div>		
		
		
		<div class="container-fluid">
		<div class="row-fluid">
			<div class="span3">
				<div class="widget">
					<div class="widget-title">
						<h5>Today you are in touch with following id/s </h5>
					</div>	
			
					<div class="padded">					
							<?php
							$today = date("Y-m-d");
							
							include('admin/connection.php');

								$sql="SELECT a.* FROM tbl_order a left join tbl_customer b on a.cust_code=b.cust_code WHERE b.IM_responsable='$user_id' and year(entry_date)=year(GETDATE()) and  month(entry_date)=month(GETDATE()) and day(entry_date)=day(GETDATE()) order by a.order_id";
								
								echo '<table width=100% class="table">';
								echo '<tr><th>Order ID</th><th>Customer PO No</th></tr>';
								$rs=odbc_exec($conn_db,$sql);
								if(!$rs)
									{exit("Error in SQL".$rs);}
									
										while (odbc_fetch_row($rs))
										{
											
											$order_id=odbc_result($rs,"order_id");
											$cust_po_no=odbc_result($rs,"cust_po_no");
											
											echo '<tr><td>'.$order_id  .'</td><td>'. $cust_po_no .'</td></tr>';			
										}
								echo '</table>';
							?>
							
					</div>
				</div>

			</div><!--div span3-->
			
			<div class="span9">
				<div class="widget">
					<div class="widget-title">
						<h5></h5>
					</div>
					
					<div class="padded">
					
						<div id="jqxChart"  style="width:700px; height:400px">
						</div>
					
					</div>
				</div>
			
			
			</div><!--span9-->
		</div><!-- div row fluid-->
		</div>
	</div>
</div>
		

	
<?php
}
elseif($area=="OM"){

?>
	<div class="sidebar">

		<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >

		<ul>
			
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li><a href="home.php?m=om_search"><img alt="" src="images/search.png" title="Search"></a></li>
			<li>
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
			</li>
		</ul>

	</div>

<div class="main-area">

			
	<div class="table-content">

		<div class="headerbar">
			<div style="padding:1px;">
				<h4>Dashboard</h4>
			</div>
		</div>		
		
				

	</div>
</div>
		

<?php



}elseif($area=="ALL"){

}
else{


}
}
?>
 <script type="text/javascript">
        $(function() {
            // prepare the data
   	var source =
		{
			 datatype: "json",
			 datafields: [
				 { name: 'Date', type: 'date'},
				 { name: 'Quantity'}
			],
			url: 'sample_data.php'
		};		
		
	   var dataAdapter = new $.jqx.dataAdapter(source,
		{
			autoBind: true,
			async: false,
			downloadComplete: function () { },
			loadComplete: function () { },
			loadError: function (xhr, status, error) { alert('Error loading "' + source.url + '" : ' + error); } 
		});

         //   var dataAdapter = new $.jqx.dataAdapter(source, { async: false, autoBind: true, loadError: function (xhr, status, error) { alert('Error loading "' + source.url + '" : ' + error); } });
            var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

            // prepare jqxChart settings
            var settings = {
                title: "Your Collected Order Quantity ",
                description: "Porposed Wanted Delivery Date wise Order Quantity",
                enableAnimations: true,
                showLegend: true,
                padding: { left: 10, top: 5, right: 10, bottom: 5 },
                titlePadding: { left: 90, top: 0, right: 0, bottom: 10 },
                source: dataAdapter,
                categoryAxis:
                    {
                        dataField: 'Date',
                        formatFunction: function (value) {
                            return months[value.getMonth()];
                        },
                        toolTipFormatFunction: function (value) {
                            return value.getDate() + '-' + months[value.getMonth()];
                        },
                        type: 'date',
                        baseUnit: 'month',
                        showTickMarks: true,
                        tickMarksInterval: 1,
                        tickMarksColor: '#888888',
                        unitInterval: 1,
                        showGridLines: true,
                        gridLinesInterval: 1,
                        gridLinesColor: '#888888',
                        valuesOnTicks: true
                    },
                colorScheme: 'scheme05',
                seriesGroups:
                    [
                        {
                            type: 'line',
                            valueAxis:
                            {
                                unitInterval: 1000,
                                minValue: 0,
                                maxValue: 10000,
                                displayValueAxis: true,
                                description: 'Order Quantity',
                                axisSize: 'auto',
                                tickMarksColor: '#888888'
                            },
                            series: [
                                    { dataField: 'Quantity', displayText: 'Order Quantity' }
                                ]
                        }
                    ]
            };

            // setup the chart
			
			var x= $('.span9').width()-50;
		
			$('#jqxChart').width(x);
			
            $('#jqxChart').jqxChart(settings);

        });
    </script>