
<style>
	.table-responsive
{
    overflow-x: auto;
    overflow-y: auto;
}
</style>
<?php
/* Function for GET Invoice Information form IFS */


function search_production_status_wise_order_new(){

	include('admin/connection.php');
	$user_id= $_SESSION['SESS_MEMBER_ID'];

?>
		<form method="POST" action="home.php" name="search_production_status_wise_order">
		<input type="hidden" name="sql" value="sql_production_status_wise_order_new">
		<!--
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
	-->
		<div class="container-fluid">
			<div class="row">
				
				<div class="col-md-8 col-md-offset-2">
					<div class="widget">
						<div class="widget-title">
						<h4>Order Production status</h4>
						
						</div>
						
						<div class="padded">
						
							
	
							<table class="report">
							<tr>
									<td><input type="checkbox" name="season" checked>SEASON</td>
									<td>
										
										<select name="ord_season" class="input-mini">
											<option value="SS">SS</option>
											<option value="AW">AW</option>
										</select>
										<select name="ord_season_year"  class="input-mini">
											<?php
												for($y=date("y")+1;$y>13;$y--){
													echo '<option value="'.$y.'">'.$y.'</option>';
												}
											?>
										</select>
										
									</td>
								</tr>
								

							<tr>
								<td>
								<input type="checkbox" name="date" checked>Based On : 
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
								<input type="text" name="date_from" class="datepicker" id="date_from" placeholder="yyyy-mm-dd"/>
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
								<input type="text" name="date_to"  class="datepicker"	id="date_to" placeholder="yyyy-mm-dd"  />
								</td>
								
							<td align="right" >Shop Order No</td>
									
								<td>
								
								<input class="typeahead" id="shop_order_no" name="shop_order_no" type="text" data-provide="typeahead" autocomplete="off">
								
								</td>
								
							</tr>
								
							<tr>
							
								
							
							<tr></tr>
								
								
								</select></td></tr>
								
								<tr>
								
								</tr>
								
							</table>
						</div>
						<div class="panel-footer">
							<button type="submit"> Submit </button>
						</div>
					</div>
				</div>
				
			</div>
		
		</form>
		<?php
}



function sql_production_status_wise_order_new(){

	require("admin/connection.php");
	
	$user_id			=$_SESSION["SESS_MEMBER_ID"];
	$based_on			=$_POST["based_on"];
	$from				=$_POST["date_from"];
	$to					=$_POST["date_to"];
	$cust_code			=$_POST["cust_code"];
	$shop_order_no		=$_POST["shop_order_no"];
	$agent_responsible	=$_POST["agent_responsible"];

	$ord_season 		=$_POST['ord_season'];
	$ord_season_year	=$_POST['ord_season_year'];
	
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

	if(isset($_POST['date']) && $from!="" && $to!=""){
		$condition.="AND $based_on BETWEEN '$from' AND '$to'";
		$title.='<span class="label">'. str_replace("_"," ",$based_on) .' BETWEEN </span>'.$from.' AND '.$to;
	}


	if(isset($_POST['season'])){
		$condition.=" AND ord_season = '$ord_season' AND ord_season_year=$ord_season_year";
		$title.=' <span class="label"> SEASON :</span>'.$ord_season.$ord_season_year;
	}
	
	?>
	 <div class="col-md-8 col-md-offset-2">
                            <div class="widget">
                                <div class="widget-title">
                                    <?php echo $title; ?>

			<div class="progress">
  <div class="progress-bar" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width:0%;">
    
  </div>
</div>
	<div id="information" style="width"></div>
	<?php
	
	 $d= "DELETE FROM rpt_production WHERE report_by='$user_id'";
	odbc_exec($conn_db,$d);
	
	$SQLi="
		INSERT INTO [rpt_production] (
				[sl],[order_id],[cust_code] ,[cust_name],[cust_po_no],[po_ref_no],[order_receive_date],[cd_date],[cwd_date]
				,[shop_order_no],[work_status],[confirm_status],[order_type],[Priority],[cust_item_no],[apex_sales_part],[old_apex_aritcle]
				,[last],[upper_leather_1],[upper_leather_2],[upper_leather_3],[upper_leather_4],[upper_leather_5],[socks]
				,[lining],[lining2],[outsole_article],[pre_shop_order_ref],[apex_code],[PI_no],[agent_responsible],[im_status]
				,[order_status],[totalqty],[price],[currency],[update_status],[remarks],[user_id],[entry_date],[rd_date],[rd_sys_update]
				,[update_date],[pd_date],[sample_order_no],[cust_po_date],[ord_season],[ord_season_year],[SOCKS_LABEL],[SHOE_BOX]
				,[HANG_TAG],[LEAFLET],[ANTIFURTO],[HANG_TAG_2],[LOGO],[PICTOGRAM_INFO],[OTHERS_INFO],[TS_REMARKS],[rd_remarks]
				,[update_by],[spec_status],[wrapping_paper],[shoe_filler],[pack_assort],[stampa_upper1],[stampa_upper2],[stampa_upper3]
				,[stampa_upper4],[stampa_upper5],[stampa_lining1],[stampa_lining2],[stampa_socks],[stampa_sole],[revision]
				,[review_area],[shipment_mode],[shoe_box_size],[spec_status_update_date]
				,[cutting],[sewing],[lasting],[report_by] 
		)
				SELECT [sl],[order_id],[cust_code] ,[cust_name],[cust_po_no],[po_ref_no],[order_receive_date],[cd_date],[cwd_date]
				,[shop_order_no],[work_status],[confirm_status],[order_type],[Priority],[cust_item_no],[apex_sales_part],[old_apex_aritcle]
				,[last],[upper_leather_1],[upper_leather_2],[upper_leather_3],[upper_leather_4],[upper_leather_5],[socks]
				,[lining],[lining2],[outsole_article],[pre_shop_order_ref],[apex_code],[PI_no],[agent_responsible],[im_status]
				,[order_status],[totalqty],[price],[currency],[update_status],[remarks],[user_id],[entry_date],[rd_date],[rd_sys_update]
				,[update_date],[pd_date],[sample_order_no],[cust_po_date],[ord_season],[ord_season_year],[SOCKS_LABEL],[SHOE_BOX]
				,[HANG_TAG],[LEAFLET],[ANTIFURTO],[HANG_TAG_2],[LOGO],[PICTOGRAM_INFO],[OTHERS_INFO],[TS_REMARKS],[rd_remarks]
				,[update_by],[spec_status],[wrapping_paper],[shoe_filler],[pack_assort],[stampa_upper1],[stampa_upper2],[stampa_upper3]
				,[stampa_upper4],[stampa_upper5],[stampa_lining1],[stampa_lining2],[stampa_socks],[stampa_sole],[revision]
				,[review_area],[shipment_mode],[shoe_box_size],[spec_status_update_date]
				,0 [cutting],0 [sewing],0 [lasting], '$user_id' [report_by]  FROM [tbl_order]
					WHERE order_status=1 
				";

	$SQLi.=$condition;
	
	odbc_exec($conn_db,$SQLi);
	
	$SQL="SELECT order_id,ord_season+ cast(ord_season_year as nvarchar(10)) as season,shop_order_no,
			cust_name,agent_responsible,apex_sales_part, last,upper_leather_1, upper_leather_2, upper_leather_3, upper_leather_4, upper_leather_5
			,lining, lining2, socks, outsole_article,cust_item_no,price, cd_date, pd_date, totalqty,cutting, sewing, lasting FROM rpt_production WHERE report_by='$user_id'";
	
	$rs2=odbc_exec($conn_db,$SQL);
	
	$rs_oms=odbc_exec($conn_db,$SQL);		
	if($rs_oms){
		$rows=odbc_num_rows($rs_oms);
		
		$rs=odbc_exec($conn_db, $SQL);
				$shop_order_no='';
				
							$i=0;
							$j=0;
							
							$shop_order_no0='';
							
							while(odbc_fetch_row($rs)){
								
							$percent=round(($i/$rows)*100,2);
							
							$s_o_n=odbc_result($rs,'SHOP_ORDER_NO');
								if(!empty($s_o_n))
								${'shop_order_no'.$j}.="','".$s_o_n;
								
								if(($i%999)==0){
									$j++;
									${'shop_order_no'.$j}='';
								}
								$i++;
									 echo '<script language="javascript">
										 $(".progress-bar").css("width", "'.$percent.'"+"%").attr("aria-valuenow",'.$percent.');
										$(".progress-bar").html('.$percent.'+"%");
										document.getElementById("information").innerHTML="Step 1: '.$i.' row(s) processed.";
										
										</script>';
										
									//	echo str_repeat(' ',1024*64);
									//	flush();
							}
							echo '<script language="javascript">
							 $(".progress-bar").css("width", "0"+"%").attr("aria-valuenow",0); 
							 $(".progress-bar").html("0"+"%");
										
							 document.getElementById("information").innerHTML="Step 1 completed out of 5"</script>';
							 echo str_repeat(' ',1024*64);
							flush();
					$k=0;
					$ifs_array=array();

					
					
					while($k<=$j){
					
					$shop_order_no=	substr(${'shop_order_no'.$k},3);
					$update_value="";
				/* 	 $Query="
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
						$Query="
								SELECT SO.ORDER_NO SHOP_ORDER_NO,
									SUM( CASE WHEN  SO.OPERATION_NO='101' THEN   SO.QUANTITY ELSE 0 END) Upper_cutting, 
									SUM( CASE WHEN  SO.OPERATION_NO='401' THEN   SO.QUANTITY ELSE 0 END) Upper_Sewing,
									SUM( CASE WHEN  SO.OPERATION_NO='402' THEN   SO.QUANTITY ELSE 0 END) Socks_Sewing,
									SUM( CASE WHEN  SO.OPERATION_NO='601' THEN   SO.QUANTITY ELSE 0 END) Lasting
								FROM
								ifsapp.SHP_ORD_OPERATION_SIZE_DTL SO
								WHERE SO.ORDER_NO in ('$shop_order_no')
								AND SO.OPERATION_NO IN('101','401','402','601')
								GROUP BY SO.ORDER_NO
							"; */
				$Query="
								SELECT SO.ORDER_NO SHOP_ORDER_NO,
									SUM( CASE WHEN  SO.OPERATION_NO='101' THEN   SO.QUANTITY ELSE 0 END) Upper_cutting, 
									SUM( CASE WHEN  SO.OPERATION_NO='401' THEN   SO.QUANTITY ELSE 0 END) Upper_Sewing,
									SUM( CASE WHEN  SO.OPERATION_NO='402' THEN   SO.QUANTITY ELSE 0 END) Socks_Sewing,
									SUM( CASE WHEN  SO.OPERATION_NO='601' THEN   SO.QUANTITY ELSE 0 END) Lasting
								FROM
								ifsapp.SHP_ORD_OPERATION_SIZE_DTL SO
								WHERE SO.ORDER_NO in ('$shop_order_no')
								
								AND SO.OPERATION_NO IN('101','401','402','601')
								GROUP BY SO.ORDER_NO
							";
						
						
						$ts=odbc_exec($conn_ifs,$Query);
						$tss=odbc_exec($conn_ifs,$Query);
						$p_row=best_odbc_num_rows($tss);
						if($p_row>0){
						$t=0;
						$percent=0;
						while(odbc_fetch_row($ts)){
							$Upper_cutting=odbc_result($ts,"Upper_cutting");
							$Upper_Sewing=odbc_result($ts,"Upper_Sewing");
							$Lasting=odbc_result($ts,"Lasting");
							$SHOP_ORDER_NO=odbc_result($ts,"SHOP_ORDER_NO");

							$update_value.="($Upper_cutting,$Upper_Sewing,$Lasting,'$SHOP_ORDER_NO') ,";
							
							$t++;
							$percent=($t/$p_row)*100;
							
							 echo '<script language="javascript">
										 $(".progress-bar").css("width", "'.$percent.'"+"%").attr("aria-valuenow",'.$percent.'); 
										$(".progress-bar").html('.$percent.'+"%");
										
										document.getElementById("information").innerHTML="Step '.($k+1).':'. $t.' row(s) processed.";
										</script>';
										
										echo str_repeat(' ',1024*64);
										flush();
						}

						$k++;
						}
					$update_value=rtrim($update_value," ,");

				$qry="MERGE INTO rpt_production 
					   USING (
					          VALUES 
					          	$update_value
					         ) AS source (Upper_cutting, Upper_Sewing, Lasting, ORDER_NO)
					   ON shop_order_no = source.ORDER_NO
					WHEN MATCHED THEN
					   UPDATE
					      SET cutting = source.Upper_cutting
					      	  , sewing= source.Upper_Sewing
					      	  , lasting= source.Lasting
					      ;";
						  
			odbc_exec($conn_db,$qry);
					}
					echo '<script language="javascript">document.getElementById("information").innerHTML="All Process completed"</script>';
					flush();	
                        $rsss = odbc_exec($conn_db, $SQL);
						$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'PRODUCTION STATUS';
                        $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $SQL;

						?>
						
                        <a href="write_excel.php" id="excel" target="_blank" class="pull-right"><img alt="" src="images/excel.png" title="Export ot Excel" >DOWNLOAD EXECL</a>
                                </div>
						</div>
						</div>
						<?php
						
				//		export_to_xls($file_name,$rsss);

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


