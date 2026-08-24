<?php

/*  */

function article_with_pic(){
	?>

<form method="POST" action="home.php">
<input type="hidden" name="sql" value="article_with_pic_submit">
<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
			
<div class="sidebar">
	<ul>
		<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>	
	</ul>
</div>

<div class="content-table">

	<div class="row">
		<div class=" col-md-5 col-md-offset-3">
			<div class="widget">
				<div class="widget-title">
					<h4>ATRICLE WISE ORDER WITH IMAGE</h4>
				</div>
				<div class="padded">
					<table class="table table-condensed">
						<tr>
							<th><input type="checkbox" name="season_wise" value="season_wise"> Season</th>
							<td>
								<select class="input-small" name="ord_season" >
									<option></option>
									<option value="SS">SS</option>
									<option value="AW">AW</option>
								</select>
								<select class="input-small" name="ord_season_year" >
									<option></option>
									<?php 
									$i=14;
									$j=date("y")+2;
									for($i;$i<($j);$i++){
										echo '<option value="'.$i.'">'.$i.'</option>';
									}
									?>
								</select>
							</td>
						</tr>
						<tr>
							<th><input type="checkbox" name="last_wise" value="last_wise"> LAST</th>
							<td>
								
								<select class="input-small" name="last">
									<option></option>
									<?php 
									require('admin/connection.php');
									$sql="select distinct last from tbl_article_last";
									$rs=odbc_exec($conn_db,$sql);
									while(odbc_fetch_row($rs)){
										echo '<option value="'.odbc_result($rs,"last").'">'.odbc_result($rs,"last").'</option>';
									}
									?>
								</select>
							</td>
						</tr>
						
					</table>

				</div>
				<div class="widget-title">
					<input type="submit" class="btn btn-primary" value="Search"/>
				</div>
			</div>
		</div>
	</div>

</div>
</form>	
	<?php
}




function article_with_pic_submit(){
	
	$condition='';
	
	$season=$_POST['ord_season'];
	$alast=$_POST['last'];
	$season_year=$_POST['ord_season_year'];
	if(isset($_POST['season_wise']) && $_POST['season_wise']=='season_wise'){
	$condition.=" AND ord_season='$season' AND ord_season_year='$season_year' ";
	}
	
	if(isset($_POST['last_wise']) && $_POST['last_wise']=='last_wise'){
	$condition.=" AND last='$alast' ";
	}
?>

			
<div class="sidebar">
	<ul>
		<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<li><a href="#"  onclick="tableToExcel('article_pic', 'Order Type Wise Summary')"><i class="fa fa-file-excel-o fa-2x"></i></a></li>
		
	</ul>
</div>

	<div class="main-area">
		<div class="table-content table-responsive">

				<?php
					require('admin/connection.php');
					
		$sql_season="SELECT [ord_season] ,[ord_season_year], ([ord_season]+CAST([ord_season_year] as CHAR(50))) as SEASON FROM tbl_released_order_om where order_status=1 and ord_season_year is not null $condition group by  [ord_season] ,[ord_season_year] ORDER BY ord_season_year asc ,ord_season desc";
	   
	   $rs_season=odbc_exec($conn_db,$sql_season);
	   
	   echo '	<table class="table table-condensed table-datatable table-heading" id="article_pic" >
				<thead>
					<tr>
						<th></th>
					</tr>
				</thead>
				<tbdoy>';
							
	   
	   while (odbc_fetch_row($rs_season)){
		   
		   
		   $season=odbc_result($rs_season,'SEASON'); // GET SEASON
		   $ord_season=odbc_result($rs_season,'ord_season'); // GET SEASON
		   $ord_season_year=odbc_result($rs_season,'ord_season_year'); // GET SEASON
		   
		   echo '<tr><td><h3>SEASON : '.$season.'</h3></td></tr>';
		   
		   $sql_last="SELECT last from tbl_released_order_om where order_status=1 and ord_season_year=$ord_season_year AND ord_season='$ord_season' and ord_season_year is not null $condition group by last order by last";
		   
		   $rs_last=odbc_exec($conn_db,$sql_last);
		   
		   while(odbc_fetch_row($rs_last)){
			   
			   $last=odbc_result($rs_last,'last'); // GET LAST
			    
				echo '<tr><td><h4> LAST : '.$last.'</h4></td></tr>';
				
			   $sql_article="select apex_sales_part from tbl_released_order_om where order_status=1 and ord_season_year=$ord_season_year AND ord_season='$ord_season' and last='$last' group by apex_sales_part order by apex_sales_part";
			   
			   $rs_article=odbc_exec($conn_db,$sql_article);
			   $rtcl='';
			   $row=0;
			   while(odbc_fetch_row($rs_article)){
				   
					$article=trim(odbc_result($rs_article,"apex_sales_part"));
					
					echo '<tr><td><h5> ATRICLE : '.$article.'</h5></td></tr>';
				
		
							$sql="SELECT [cust_code]
							  ,[cust_name]
							  ,[apex_sales_part]
							  ,[old_apex_aritcle]
							  ,[last]
							  ,[upper_leather_1]
							  ,[upper_leather_2]
							  ,[upper_leather_3]
							  ,[upper_leather_4]
							  ,[upper_leather_5]
							  ,[socks]
							  ,[lining]
							  ,[lining2]
							  ,[outsole_article]
							  ,[price]
							  ,[currency]
							  ,[ord_season]
							  ,[ord_season_year]
							  , ([ord_season]+CAST([ord_season_year] as CHAR(50))) as SEASON
							  ,sum([totalqty])as ttotalqty
						  FROM [tbl_released_order_om]
						   where ord_season_year is not null
						   and order_status=1
						   and ord_season_year=$ord_season_year AND ord_season='$ord_season' and last='$last' and apex_sales_part='$article'
						  GROUP BY 
						  [cust_code]  ,[cust_name]  ,[apex_sales_part] ,[old_apex_aritcle]  ,[last]  ,[upper_leather_1]  ,[upper_leather_2]
							  ,[upper_leather_3]  ,[upper_leather_4]  ,[upper_leather_5] ,[socks] ,[lining] ,[lining2] ,[outsole_article]
							  ,[price] ,[currency]  ,[ord_season] ,[ord_season_year]
						  order by 
						  [ord_season_year],[ord_season],[last],[apex_sales_part],[cust_code]";
					   
					   $rs=odbc_exec($conn_db,$sql);
					   $rs2=odbc_exec($conn_db,$sql);
						$row=odbc_num_rows($rs2);
						$i=$row;
						   
					 echo '<tr><td>';
						
						echo '	<table class="table table-condensed  table-bordered">
							<thead>
								<tr>
									<th>Image</th>
									<th>Customer Name</th>
									<th>Upper 1</th>
									<th>Upper 2</th>
									<th>Lining</th>
									<th>Outsole</th>
									<th>Socks</th>
									<th>Price</th>
									
									<th>Quantity</th>
								</tr>
							</thead>
							<tbody>
					';
					
				$article_image='article_image/'.$article.'.jpg';
				$article6_image='article_image/'.substr($article,0,6).'.jpg';
				$article5_image='article_image/'.substr($article,0,5).'.jpg';
				$article4_image='article_image/'.substr($article,0,4).'.jpg';
					
					if(!file_exists($article_image)){
						
						if(!file_exists($article6_image)){
							
							if(!file_exists($article5_image)){
								
								if(!file_exists($article4_image)){
											
									$article_image='article_image/no_img.jpg';
					
								}else{
									$article_image=$article4_image;
				
								}
							}else{
								$article_image=$article5_image;
			
							}
						}else{
								$article_image=$article6_image;
					
							}
					}
					
					
					while (odbc_fetch_row($rs)){
					echo '<tr>';
						if($i==$row){
							echo'<td rowspan='.$row.' width=200px>
							<a class="fancybox cloud-zoom" rel="gallery1" href="'.$article_image.'"  title="LAST : '.$last.' | ARTICLE : '.$article.'" >												
													<img id="blah" src="'.$article_image.'" alt="" class=" img-responsive thumbnail" style="width:200px;" />
													</a>
							</td>';
						}
						$curr=odbc_result($rs,"currency");
						if($curr=='EURO'){
							$ico="&euro;";
						}else{
							$ico="$";
						}
						echo'<td>'.odbc_result($rs,"cust_name").'</td>
							<td>'.odbc_result($rs,"upper_leather_1").'</td>
							<td>'.odbc_result($rs,"upper_leather_2").'</td>
							<td>'.odbc_result($rs,"lining").'</td>
							<td>'.odbc_result($rs,"outsole_article").'</td>
							<td>'.odbc_result($rs,"socks").'</td>
							
							<td>'.$ico. round(odbc_result($rs,"price"),2).'</td>
							
							<td>'.odbc_result($rs,"ttotalqty").'</td>
						</tr>';
						
					$i--;		
					}

					echo '</tbody></table>';
						
						
				echo '</td></tr>';
					
			   }
			   
		   }
		   
		   
		   
	   }
	   
	   		
		echo '</tbody>
				</table>';
		
			
				
					
				?>


</div>
</div>
</div>

	
<link rel="stylesheet" href="plugins/fancybox/jquery.fancybox.css" type="text/css">

<script type="text/javascript">

function readIMG(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
				
                reader.onload = function (e) {
                    $('#blah')
                        .attr('src', e.target.result)
						.width(350);
                       
						
					$('.fancybox').attr('href',e.target.result);

                };
			
			reader.readAsDataURL(input.files[0]);
            }
        }	

function DemoGallery(){
	$('.fancybox').fancybox({
		openEffect	: 'none',
		closeEffect	: 'none'
	});
}
$(document).ready(function() {
	// Load Fancybox2 and make gallery in callback
	LoadFancyboxScript(DemoGallery);
	// Load Datatables and run plugin on tables 
$("#defect_img").hide();
	$('#img_change').on("change",function(){
		if($('#img_change').attr('checked')) {
			$("#defect_img").show();
		} else {
			$("#defect_img").hide();
		}
	});
	
});
</script>



<?php	
}




function article_with_pic_submit_dtls(){
	
	$condition='';
	
	$season=$_POST['ord_season'];
	$alast=$_POST['last'];
	$season_year=$_POST['ord_season_year'];
	if(isset($_POST['season_wise']) && $_POST['season_wise']=='season_wise'){
	$condition.=" AND ord_season='$season' AND ord_season_year='$season_year' ";
	}
	
	if(isset($_POST['last_wise']) && $_POST['last_wise']=='last_wise'){
	$condition.=" AND last='$alast' ";
	}
?>

			
<div class="sidebar">
	<ul>
		<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<li><a href="#"  onclick="tableToExcel('article_pic', 'Order Type Wise Summary')"><i class="fa fa-file-excel-o fa-2x"></i></a></li>
		
	</ul>
</div>

	<div class="main-area">
		<div class="table-content table-responsive">

				<?php
					require('admin/connection.php');
					
		$sql_season="SELECT [ord_season] ,[ord_season_year], ([ord_season]+CAST([ord_season_year] as CHAR(50))) as SEASON FROM tbl_released_order_om where order_status=1 and ord_season_year is not null $condition group by  [ord_season] ,[ord_season_year] ORDER BY ord_season_year asc ,ord_season desc";
	   
	   $rs_season=odbc_exec($conn_db,$sql_season);
	   
	   echo '	<table class="table table-condensed table-datatable table-heading" id="article_pic" >
				<thead>
					<tr>
						<th></th>
					</tr>
				</thead>
				<tbdoy>';
							
	   
	   while (odbc_fetch_row($rs_season)){
		   
		   
		   $season=odbc_result($rs_season,'SEASON'); // GET SEASON
		   $ord_season=odbc_result($rs_season,'ord_season'); // GET SEASON
		   $ord_season_year=odbc_result($rs_season,'ord_season_year'); // GET SEASON
		   
		   echo '<tr><td><h3>SEASON : '.$season.'</h3></td></tr>';
		   
		   $sql_last="SELECT last from tbl_released_order_om where order_status=1 and ord_season_year=$ord_season_year AND ord_season='$ord_season' and ord_season_year is not null $condition group by last order by last";
		   
		   $rs_last=odbc_exec($conn_db,$sql_last);
		   
		   while(odbc_fetch_row($rs_last)){
			   
			   $last=odbc_result($rs_last,'last'); // GET LAST
			    
				echo '<tr><td><h4> LAST : '.$last.'</h4></td></tr>';
				
			   $sql_article="select apex_sales_part from tbl_released_order_om where order_status=1 and ord_season_year=$ord_season_year AND ord_season='$ord_season' and last='$last' group by apex_sales_part order by apex_sales_part";
			   
			   $rs_article=odbc_exec($conn_db,$sql_article);
			   $rtcl='';
			   $row=0;
			   while(odbc_fetch_row($rs_article)){
				   
					$article=trim(odbc_result($rs_article,"apex_sales_part"));
					
					echo '<tr><td><h5> ATRICLE : '.$article.'</h5></td></tr>';
				
		
							$sql="SELECT [cust_code]
							  ,[cust_name]
							  ,[apex_sales_part]
							  ,[old_apex_aritcle]
							  ,[last]
							  ,[upper_leather_1]
							  ,[upper_leather_2]
							  ,[upper_leather_3]
							  ,[upper_leather_4]
							  ,[upper_leather_5]
							  ,[socks]
							  ,[lining]
							  ,[lining2]
							  ,[outsole_article]
							  ,[price]
							  ,[currency]
							  ,[ord_season]
							  ,[ord_season_year]
							  , ([ord_season]+CAST([ord_season_year] as CHAR(50))) as SEASON
							  ,sum([totalqty])as ttotalqty
						  FROM [tbl_released_order_om]
						   where ord_season_year is not null
						   and order_status=1
						   and ord_season_year=$ord_season_year AND ord_season='$ord_season' and last='$last' and apex_sales_part='$article'
						  GROUP BY 
						  [cust_code]  ,[cust_name]  ,[apex_sales_part] ,[old_apex_aritcle]  ,[last]  ,[upper_leather_1]  ,[upper_leather_2]
							  ,[upper_leather_3]  ,[upper_leather_4]  ,[upper_leather_5] ,[socks] ,[lining] ,[lining2] ,[outsole_article]
							  ,[price] ,[currency]  ,[ord_season] ,[ord_season_year]
						  order by 
						  [ord_season_year],[ord_season],[last],[apex_sales_part],[cust_code]";
					   
					   $rs=odbc_exec($conn_db,$sql);
					   $rs2=odbc_exec($conn_db,$sql);
						$row=odbc_num_rows($rs2);
						$i=$row;
						   
					 echo '<tr><td>';
						
						echo '	<table class="table table-condensed  table-bordered">
							<thead>
								<tr>
									<th>Image</th>
									<th>Customer Name</th>
									<th>Upper 1</th>
									<th>Upper 2</th>
									<th>Lining</th>
									<th>Outsole</th>
									<th>Socks</th>
									<th>Price</th>
									
									<th>Quantity</th>
									<th>Season</th>
									<th>last</th>
									<th>article</th>
									<th>Img Name</th>
								</tr>
							</thead>
							<tbody>
					';
					
				$article_image='article_image/'.$article.'.jpg';
				$article6_image='article_image/'.substr($article,0,6).'.jpg';
				$article5_image='article_image/'.substr($article,0,5).'.jpg';
				$article4_image='article_image/'.substr($article,0,4).'.jpg';
					
					if(!file_exists($article_image)){
						
						if(!file_exists($article6_image)){
							
							if(!file_exists($article5_image)){
								
								if(!file_exists($article4_image)){
											
									$article_image='article_image/no_img.jpg';
					
								}else{
									$article_image=$article4_image;
				
								}
							}else{
								$article_image=$article5_image;
			
							}
						}else{
								$article_image=$article6_image;
					
							}
					}
					
					
					while (odbc_fetch_row($rs)){
					echo '<tr>';
						if($i==$row){
							echo'<td rowspan='.$row.' width=200px>
							<a class="fancybox cloud-zoom" rel="gallery1" href="'.$article_image.'"  title="LAST : '.$last.' | ARTICLE : '.$article.'" >												
													<img id="blah" src="'.$article_image.'" alt="" class=" img-responsive thumbnail" style="width:200px;" />
													</a>
							</td>';
						}
						$curr=odbc_result($rs,"currency");
						if($curr=='EURO'){
							$ico="&euro;";
						}else{
							$ico="$";
						}
						echo'<td>'.odbc_result($rs,"cust_name").'</td>
							<td>'.odbc_result($rs,"upper_leather_1").'</td>
							<td>'.odbc_result($rs,"upper_leather_2").'</td>
							<td>'.odbc_result($rs,"lining").'</td>
							<td>'.odbc_result($rs,"outsole_article").'</td>
							<td>'.odbc_result($rs,"socks").'</td>
							
							<td>'.$ico. round(odbc_result($rs,"price"),2).'</td>
							
							<td>'.odbc_result($rs,"ttotalqty").'</td>
							<td>'.odbc_result($rs,"SEASON").'</td>
							<td>'.$last.'</td>
							<td>'.$article.'</td>
							<td>'.$article_image.'</td>
						</tr>';
						
					$i--;		
					}

					echo '</tbody></table>';
						
						
				echo '</td></tr>';
					
			   }
			   
		   }
		   
		   
		   
	   }
	   
	   		
		echo '</tbody>
				</table>';
		
			
				
					
				?>


</div>
</div>
</div>

	
<link rel="stylesheet" href="plugins/fancybox/jquery.fancybox.css" type="text/css">

<script type="text/javascript">

function readIMG(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
				
                reader.onload = function (e) {
                    $('#blah')
                        .attr('src', e.target.result)
						.width(350);
                       
						
					$('.fancybox').attr('href',e.target.result);

                };
			
			reader.readAsDataURL(input.files[0]);
            }
        }	

function DemoGallery(){
	$('.fancybox').fancybox({
		openEffect	: 'none',
		closeEffect	: 'none'
	});
}
$(document).ready(function() {
	// Load Fancybox2 and make gallery in callback
	LoadFancyboxScript(DemoGallery);
	// Load Datatables and run plugin on tables 
$("#defect_img").hide();
	$('#img_change').on("change",function(){
		if($('#img_change').attr('checked')) {
			$("#defect_img").show();
		} else {
			$("#defect_img").hide();
		}
	});
	
});
</script>



<?php	
}
?>

?>