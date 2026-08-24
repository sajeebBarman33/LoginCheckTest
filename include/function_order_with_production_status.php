
<style>
	.table-responsive
{
    overflow-x: auto;
    overflow-y: auto;
}
</style>
<?php
/* Function for GET Invoice Information form IFS */


function search_production_status_wise_order(){

	include('admin/connection.php');
	$user_id= $_SESSION['SESS_MEMBER_ID'];

?>
		<form method="POST" action="home.php" name="search_production_status_wise_order">
		<input type="hidden" name="sql" value="sql_production_status_wise_order">
		
		<div class="sidebar">

			<ul>
				
				<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				<li>
				<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
				</li>

			</ul>

		</div>
<div class="main-area">
	<div class="table-content">

<div class="headerbar">
	</div>
		<div class="container-fluid">
			<div class="row-fluid">
				
				<div class="span12">
					<div class="widget">
						<div class="widget-title">
						<h4>Order Production status</h4>
						
						</div>
						
						<div class="padded">
						
							<button type="submit"> Submit </button>
	
							<table class="report">
							<tr>
								<td>
								Based On : 
								</td>
								<td>
								<select name="based_on" required="required">
									<option value="cd_date" selected>CD Date</option>
									<option value="pd_date">PD Date</option>
								</select>
								</td>
								
								<td> Agent</td><td>
								 <SELECT class="input-big" required="required" id="agent_list" name="agent_responsible" >
								<option value="All">All</option> 
								<?php
									
									
									$sql="SELECT agent_responsible FROM tbl_order
										group by agent_responsible
									order by agent_responsible";
									
									
									
									
									$rs=odbc_exec($conn_db,$sql);
									if(!$rs)
										{exit("Error in SQL".$rs);}
										
											while (odbc_fetch_row($rs))
											{
												$agent_responsible=odbc_result($rs,"agent_responsible");
												
												echo '<option value="'.$agent_responsible.'">'.$agent_responsible.'</option>';			
											}
											
								?>
								
								</select></td>

							</tr>
							
							<tr>
								<td>
								Date From : 
								</td>
								<td>
								<input type="text" name="date_from" class="datepicker" id="date_from" placeholder="yyyy-mm-dd" required="required"/>
								</td>
								
								<td> CUSTOMER</td><td>
								 <SELECT class="input-big" required="required" id="cust_list" name="cust_code" >
									<option value="All">All</option> 
								</SELECT>
								</td>

							</tr>
								
							<tr>
								<td>
								Date To :
								</td>
								<td>
								<input type="text" name="date_to"  class="datepicker"	id="date_to" placeholder="yyyy-mm-dd"  required="required"/>
								</td>
								
							<td align="right" >Shop Order No</td>
									<?php
/* 										
										$sql="SELECT shop_order_no FROM tbl_order where order_status=1";	
										$rs=odbc_exec($conn_db,$sql);
										if(!$rs)
											{exit("Error in SQL".$rs);}
											 $type_ahead_data='';
												while (odbc_fetch_row($rs))
												{
													$srf_no=odbc_result($rs,"shop_order_no");					
													$type_ahead_data.="&quot;".$srf_no."&quot;,";
												}
											 $type_ahead_data=rtrim($type_ahead_data,",");	 */
									?>
								<td>
								
								<input class="typeahead" id="shop_order_no" name="shop_order_no" type="text" data-provide="typeahead" autocomplete="off">
								<!--
								<input class="" id="shop" data-items="20" data-provide="typeahead" autocomplete="off" name="shop_order_no" placeholder="" data-source="[<?php echo $type_ahead_data;?>]" type="text">
								-->
								</td>
								
							</tr>
								
							<tr>
							
								<tr></tr>
								

							
							<tr></tr>
								<!--
								<tr><td> Shop Order No</td><td>
								 <SELECT class="input-big" required="required" id="shop_order_no" name="shop_order_no" >
								<option value="All">All</option> 
								<?php
									
								/* 	
									$sql="SELECT shop_order_no FROM tbl_order GROUP BY shop_order_no order by shop_order_no";
									$rs=odbc_exec($conn_db,$sql);
									if(!$rs)
										{exit("Error in SQL".$rs);}
										
											while (odbc_fetch_row($rs))
											{
												$shop_order_no=odbc_result($rs,"shop_order_no");
												
												echo '<option value="'.$shop_order_no.'">'.$shop_order_no.'</option>';			
											}
								 */			
								?>
								
								</select></td></tr>
								-->
								<tr>
								
								</tr>
								
							</table>
						</div>
					</div>
				</div>
				
			</div>
		
		</form>
		<?php
}



function sql_production_status_wise_order(){

	require("admin/connection.php");
	
	$user_id			=$_SESSION["SESS_MEMBER_ID"];
	$based_on			=$_POST["based_on"];
	$from				=$_POST["date_from"];
	$to					=$_POST["date_to"];
	$cust_code			=$_POST["cust_code"];
	$shop_order_no		=$_POST["shop_order_no"];
	$agent_responsible	=$_POST["agent_responsible"];
	
	$condition='';
	
	$title='';
	
	$title.=' <span class="label">AGENT :</span>'.$agent_responsible;
	
	if($agent_responsible<>'All'){
		$condition.=" AND agent_responsible = '$agent_responsible'";
		
	}
	
	$title.=' <span class="label"> Customer :</span>'.$cust_code;
	if($cust_code<>'All'){
		$condition.=" AND cust_code ='$cust_code'";
	}
	
	
	if($shop_order_no<>''){
		$condition.=" AND shop_order_no = '$shop_order_no'";
		$title.=' <span class="label"> Shop Order :</span>'.$shop_order_no;
	}else{
	
		$title.=' <span class="label"> Shop Order :</span> All';
	}
	
	$SQL="SELECT [sl]
      ,[order_id]
      ,[cust_code]
      ,[cust_name]
      ,[cust_po_no]
      ,[po_ref_no]
      ,[order_receive_date]
      ,[cd_date]
      ,[cwd_date]
      ,[SHOP_ORDER_NO]
      ,right([shop_order_no],4) as SEASON
      ,[work_status]
      ,[confirm_status]
      ,[order_type]
      ,[Priority]
      ,[cust_item_no]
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
      ,[pre_shop_order_ref]
      ,[apex_code]
      ,[PI_no]
      ,[agent_responsible]
      ,[im_status]
      ,[order_status]
      ,[totalqty]
      ,[price]
      ,[currency]
      ,[update_status]
      ,[remarks]
      ,[user_id]
      ,[entry_date]
      ,[rd_date]
      ,[rd_sys_update]
      ,[update_date]
      ,[pd_date]
      ,[sample_order_no]
	  FROM tbl_order
			WHERE order_status=1 AND $based_on BETWEEN '$from' AND '$to'
	";
	$SQL.=$condition;
	$SQL.="ORDER BY agent_responsible,cust_code, pd_date";
	
	
	$rs2=odbc_exec($conn_db,$SQL);
	
	$rs_oms=odbc_exec($conn_db,$SQL);		
	if($rs_oms){
		
	?>
		
<div class="sidebar">
	<ul>
		<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<li>
		<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
		</li>
	</ul>

</div>
<div class="main-area">
	<div class="table-content">

	
	<div class="container-fluid">
		<div class="row-fluid">
				
		<div class="widget">
			<div class="widget-title">
				
				<h3>PRODUCTION STATUS REPORT (<?php echo strtoupper($based_on); ?> WISE)</h3>
				
				<h5><?php echo $title; ?></h5><br />
				<h5>Date Between :<?php echo $from. ' AND '. $to; ?></h5>
				<hr />
					<span class="label label-primary">Export : </span>
					
					<a href="#" class="export_xls btn btn-primary "><i class="fa fa-file-excel-o fa-2x"></i></a>
					&nbsp;&nbsp;&nbsp;
					<a href="#" class='export_csv btn btn-primary' ><i class="fa fa-file-text fa-2x " title="Export ot text"></i></a>
			
			</div>
						
		<div class="padded">
							
		<?php
		
		$rs=odbc_exec($conn_db, $SQL);
				$shop_order_no='';
				
							$i=0;
							$j=0;
							
							$shop_order_no0='';
							
							while(odbc_fetch_row($rs)){
							$s_o_n=odbc_result($rs,'SHOP_ORDER_NO');
								if(!empty($s_o_n))
								${'shop_order_no'.$j}.="','".$s_o_n;
								
								if(($i%999)==0){
									$j++;
									${'shop_order_no'.$j}='';
								}
								$i++;
								
							}
							
					$k=0;
					$ifs_array=array();
					
					while($k<=$j){
					
					$shop_order_no=	substr(${'shop_order_no'.$k},3);
				
					 $Query="
								SELECT SO.ORDER_NO SHOP_ORDER_NO,
									SUM( CASE WHEN  SO.OPERATION_NO='101' THEN   SO.QUANTITY ELSE 0 END) Upper_cutting, 
									SUM( CASE WHEN  SO.OPERATION_NO='401' THEN   SO.QUANTITY ELSE 0 END) Upper_Sewing,
									SUM( CASE WHEN  SO.OPERATION_NO='402' THEN   SO.QUANTITY ELSE 0 END) Socks_Sewing,
									SUM( CASE WHEN  SO.OPERATION_NO='502' THEN   SO.QUANTITY ELSE 0 END) MOCCASIN_FORMING,
									SUM( CASE WHEN  SO.OPERATION_NO='601' THEN   SO.QUANTITY ELSE 0 END) Lasting
								FROM ifsapp.SHP_ORD_OPERATION_SIZE_DTL SO
								WHERE SO.ORDER_NO in ('$shop_order_no')
								AND SO.OPERATION_NO IN('101','401','402','502','601')
								GROUP BY SO.ORDER_NO
							";
						$ts=odbc_exec($conn_ifs,$Query);
						$k++;
							
							${'ifs_array'.$k}=array();
							${'ifs_array'.$k}=fetch2DArray($ts);
							
							if(!empty(${'ifs_array'.$k})){
							$ifs_array=array_merge($ifs_array, ${'ifs_array'.$k});
							}

						}
						
						$array2=$ifs_array;
						
				$rs2=odbc_exec($conn_db, $SQL);

				$array1=fetch2DArray($rs2);
				
				$shop='';
	
	$i=0;
	if(!empty($array1)){

		echo '<div class="table-responsive" id="no-more-tables">
			
				<table class="col-md-12 table-bordered table-condensed cf table-small-font " id="tblExport" >
				<thead class="cf">
					<tr>
						<th>Order ID</th>
						<th>Season</th>
						<th>Shop Order No</th>
						<th>Customer</th>
						<th>Agent</th>
						<th>Article</th>
						<th>Last</th>
						<th>Upper</th>
						<th>Lining</th>
						<th>Lining 2</th>
						<th>Sock</th>
						<th>Outsole</th>
						<th>Cust. Item</th>
						<th>Price</th>
						<th>CD Date</th>
						<th>PD Date</th>
						<th class="alert-warning numeric">Order Qty</th>
						<th class="alert-success numeric">Cutting</th>
						<th class="alert-success numeric">Sewing</th>
						<th class="alert-success numeric">Lasting</th>
						
					</tr>
				</thead>
			<tbody>';
		foreach($array1 as $key => $value){
		  $shop=$value['SHOP_ORDER_NO'];
		  $i++;
		  $nResults = filter_by_value($array2, 'SHOP_ORDER_NO', $shop); 
		  
		  echo '		<tr>
					
					<td data-title="Order ID">'.$value["ORDER_ID"].'</td>
					<td data-title="SEASON">'.$value["SEASON"].'</td>
					<td data-title="SHOP ORDER NO">'.$shop.'</td>
					<td data-title="CUSTOMER">'.$value["CUST_NAME"].'</td>
					<td data-title="AGENT">'.$value["AGENT_RESPONSIBLE"].'</td>
					
					<td data-title="ARTICLE">'.$value["APEX_SALES_PART"].'</td>
					<td data-title="LAST">'.$value["LAST"].'</td>
					<td data-title="UPPER">'.$value["UPPER_LEATHER_1"].'</td>
					<td data-title="LINING">'.$value["LINING"].'</td>
					<td data-title="LINING2">'.$value["LINING2"].'</td>
					<td data-title="SOCKS">'.$value["SOCKS"].'</td>
					<td data-title="OUTSOLE">'.$value["OUTSOLE_ARTICLE"].'</td>
					<td data-title="CUSTOMER ITEM">'.$value["CUST_ITEM_NO"].'</td>
					<td data-title="PRICE" CLASS="numeric">'.$value["PRICE"].'</td>';
					$cd_date=$value["CD_DATE"];
					$pd_date=$value["PD_DATE"];
					if(date('d-M-Y',strtotime($cd_date))=='01-Jan-1970'){
									echo '<td data-title="CD DATE"></td>';
								}else{
									echo '<td data-title="CD DATE">'.date('d-M-Y',strtotime($cd_date)).'</td>';
								}
								if(date('d-M-Y',strtotime($pd_date))=='01-Jan-1970'){
									echo '<td data-title="PD DATE"></td>';
								}else{
									echo '<td data-title="PD DATE">'.date('d-M-Y',strtotime($pd_date)).'</td>';
								}
					echo '
					
					<td data-title="ORDER QUANTITY" class="alert-warning">'.$value["TOTALQTY"].'</td>';
					
				if(!empty($nResults)){
					foreach($nResults as $k=>$v){
				echo '
					<td data-title="CUTTING" class="alert-success numeric">'.$v["UPPER_CUTTING"].'</td>
					<td data-title="SEWING" class="alert-success numeric">'.$v["UPPER_SEWING"].'</td>
					<td data-title="LASTING" class="alert-success numeric">'.$v["LASTING"].'</td>';
					}
				}else{
				echo '
					<td data-title="CUTTING" class="alert-danger numeric ">0</td>
					<td data-title="SEWING" class="alert-danger numeric">0</td>
					<td data-title="LASTING" class="alert-danger numeric">0</td>';
				}
			echo '</tr>';
			
		}
	echo '</tbody></table>';
}else{
	echo "<div class='alert alert-warning'><h4><label class='label label-warning'>Sorry, There is no result found.</label></h4></div>";
}
	
			
	
	?>
	</div>
	
	<?php
}
}

?>

<script>
$(document).ready(function () {

    function exportTableToCSV($table, filename) {

        var $rows = $table.find('tr:has(td)'),

            // Temporary delimiter characters unlikely to be typed by keyboard
            // This is to avoid accidentally splitting the actual contents
            tmpColDelim = String.fromCharCode(11), // vertical tab character
            tmpRowDelim = String.fromCharCode(0), // null character

            // actual delimiter characters for CSV format
            colDelim = '","',
            rowDelim = '"\r\n"',

            // Grab text from table into CSV formatted string
            csv = '"' + $rows.map(function (i, row) {
                var $row = $(row),
                    $cols = $row.find('td');

                return $cols.map(function (j, col) {
                    var $col = $(col),
                        text = $col.text();

                    return text.replace('"', '""'); // escape double quotes

                }).get().join(tmpColDelim);

            }).get().join(tmpRowDelim)
                .split(tmpRowDelim).join(rowDelim)
                .split(tmpColDelim).join(colDelim) + '"',

            // Data URI
            csvData = 'data:application/csv;charset=utf-8,' + encodeURIComponent(csv);

        $(this)
            .attr({
            'download': filename,
                'href': csvData,
                'target': '_blank'
        });
    }

    // This must be a hyperlink
    $(".export_txt").on('click', function (event) {
        // CSV
        exportTableToCSV.apply(this, [$('.table-responsive>table'), 'export_text.txt']);
        
        // IF CSV, don't do event.preventDefault() or return false
        // We actually need this to be a typical hyperlink
    });
	
	// This must be a hyperlink
    $(".export_csv").on('click', function (event) {
        // CSV
        exportTableToCSV.apply(this, [$('#no-more-tables>table'), 'export_csv.txt']);
        
        // IF CSV, don't do event.preventDefault() or return false
        // We actually need this to be a typical hyperlink
    });
	
	    // This must be a hyperlink
    $(".csv_export").on('click', function (event) {
        // CSV
        exportTableToCSV.apply(this, [$('#no-more-tables>table'), 'export.csv']);
        
        // IF CSV, don't do event.preventDefault() or return false
        // We actually need this to be a typical hyperlink
    });
	
    $(".export_xls").on('click', function (event) {
        // CSV
		console.log("eckhane aise");
		$("#tblExport").battatech_excelexport({
                containerid: "tblExport"
               , datatype: 'table'
            });
			
        //exportTableToCSV.apply(this, [$('#no-more-tables>table'), 'export_csv.txt']);
        
        // IF CSV, don't do event.preventDefault() or return false
        // We actually need this to be a typical hyperlink
    });
	
    
	
	
	$("#agent_list").change(function(){
		var agent= $(this).val();
		
		$.ajax({
			url:'ajax_cust.php',
			type:'get',
			data:{agent:agent},
			dataType:'json',
			success: function(data1){
			console.log(data1);
			 var appenddata1 = "";

					$("#cust_list").html(' ');
					appenddata1 += '<option value="All">All</option>';
					
					var $dl = data1.length;
					for(var $i = 0; $i < $dl; ++$i) {
						var $keys = Object.keys(data1[$i]);
						appenddata1 += '<option value="' + data1[$i][$keys[0]] + '">' + data1[$i][$keys[1]] + '</option>';
					}
			      $("#cust_list").append(appenddata1);
				
			}
		});
	});
	
        $('input#shop_order_no').typeahead({
          source: function (query, process) {
            $.ajax({
              url: 'shop_order_list.php',
              type: 'POST',
              dataType: 'JSON',
              data: 'query=' + query,
              success: function(data) {
                process(data);
              }
            });
          }
        });
 
	
});
</script>


