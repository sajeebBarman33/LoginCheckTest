<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title></title>
		<link href="css/bootstrap.css" rel="stylesheet" />
		<script type="text/javascript" src="js/jquery.js"></script>
		
</head>
<body>

<?php
function check_group_with_system_suggest()
{
	?>
	 <div class="sidebar">
                            <ul>
                                <li>
                                    <a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a>
                                </li>
                                <li>
                                    <a><span id="search_BOM"><i class="fa fa-search fa-2x text-center"></i></a></span>
                                </li>

                                <li>
                                    <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
                                </li>
                                <span id="load"></span>
                            </ul>
                        </div><!---sidebar-->

                        <div class="main-area">
                            <div class="table-content">
                            	<div class="row-fluid">
                                    <div class="col-sm-4" id="sample_info">
                                        <div class="widget panel">
                                            <div class="widget-title panel-heading">

                                                <STRONG> Sample Group Check </STRONG>
                                               
                                            </div>
                                            <div class="padded panel-body">

                                            	 <span>
                                                    Season :<?php 
														$sql="SELECT season+CONVERT(nvarchar(50),season_year) current_season FROM tbl_serial_manage";
																$rs=odbc_exec($conn_db,$sql);
																$season= odbc_result($rs,"current_season");
                                                    ?>
                                                    <input type="text" name="season" value="<?php echo $season; ?>">
                                                </span>

                                                <div class="input-group">
												  <input type="text" class="form-control"  value="<?php echo $season; ?>" aria-describedby="basic-addon2">
												  <div class="input-group-append">
												    <button class="btn btn-outline-secondary" type="button">Search</button>
												  </div>
												</div>

                                              
                                            </div>
                                        </div>
                                    </div>
                                </div>

	<?php
}

function check_group_with_system_suggest_submit(){

	?>
<style type="text/css">
			#myProgress {
				  width: 100%;
				  background-color: grey;
				}

				#myBar {
				  width: 1%;
				  height: 30px;
				  background-color: green;
				}
		</style>
<div class="panel panel-default">
	<div class="panel-heading">
		completed <span id="checked_row"></span> out of <span id="total_row"></span>
<div id="myProgress">
<div id="myBar"></div>
</div>
	</div>
	<div class="panel-body">


<?php

include "admin/connection.php";

$sql="SELECT top 200  * FROM view_im_order_with_sample WHERE ord_season='SS' and ord_season_year=22";

$r=odbc_exec($conn_db, $sql);

$table='<table class="table table-bordered">';
$table.='<thead>';
$table.='<tr>
<th>SEASON</th>
<th>ORDER ID</th>
<th>SHOP ORDER NO</th>
<th>SAMPLE ORDER NO</th>
<th>APEX SALES PART</th>
<th>GROUP NO</th>
<th>SYSTEM SUGGEST</th>
</tr>';

$table.='</thead>';
$table.='<tbody>';

while (odbc_fetch_row($r)){
	$order_id=odbc_result($r,"order_id");
	$shop_order_no=odbc_result($r,"shop_order_no");
	$article=odbc_result($r,"apex_sales_part");
	$sample_order_no=odbc_result($r,"sample_order_no");
	$group_no=odbc_result($r,"group_no");
	$season=odbc_result($r,"ord_season").odbc_result($r,"ord_season_year");


	$table.='<tr id="'.$order_id.'">
		<td class="season">'.$season.'</td>
		<td class="order_id">'.$order_id.'</td>
		<td class="shop_order_no">'.$shop_order_no.'</td>
		<td class="sample_order_no">'.$sample_order_no.'</td>
		<td class="article">'.$article.'</td>
		<td class="group_no">'.$group_no.'</td>
		<td class="sys_group"></td>
	</tr>';

}

$table.='</tbody>';
$table.='</table>';

echo $table;

?>
</div>
<script>
	$("document").ready(function(){

		var total_row=0;
		var checked_row=0;

		 var elem = document.getElementById("myBar");


		$(".article").each(function(k,v){
			var $this=$(this);
			total_row++;
			$("#total_row").html(total_row);
			season_check($this);
		});


		function season_check($this){

			var article=$this.html();
			var season=$this.closest("tr").find(".season").html();
			var group_no=$this.closest("tr").find(".group_no").html();
			
			$.ajax({
				url:"include/season.php",
				type:"POST",
				beforeSend:function(){
					$this.closest("tr").css("background-color","yellow");
				},
				data:{token:'article_group_check',article:article, current_season:season},
				success:function(result){

					checked_row++;
					$("#checked_row").html(checked_row);

					var width= (checked_row/total_row)*100;

					elem.style.width = width + "%";

					$this.closest("tr").find(".sys_group").html(result);

					if(result.trim()==group_no.trim()){
						$this.closest("tr").remove();
					}else{
						$this.closest("tr").css("background-color","white");
						$this.closest("tr").css("color","red");

					}
				}
			})

		}
	});
</script>
<?php

	}

?>