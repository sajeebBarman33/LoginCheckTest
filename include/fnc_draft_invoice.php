
<?php
if(isset($_GET["token"]) && $_GET["token"]=="get_shop_order_details"){

	$so=$_GET["shop_order_no"];
	if(file_exists("admin/connection.php")){
		include "admin/connection.php";	
	}else{
		include "../admin/connection.php";
	}

	$q="SELECT * from tbl_order where shop_order_no='$so'";
	$r=odbc_exec($conn_db, $q);

	$row=odbc_fetch_array($r);

	echo $json = json_encode ($row);

	exit;

}



if(isset($_GET["token"]) && $_GET["token"]=="get_packing_assort"){

	if(file_exists("admin/connection.php")){
		include "admin/connection.php";	
	}else{
		include "../admin/connection.php";
	}

	$shop_order_no=$_GET["shop_order_no"];

	$sql="SELECT o.shop_order_no,p.* from 
	tbl_order o
	left outer join tbl_packing_assortment p
	on o.order_id=p.order_id
	where o.shop_order_no='$shop_order_no'
	order by ass_seq";

	//1294-4-SS19
	//1324-1-SS19

	$r=odbc_exec($conn_db, $sql);

	$f=odbc_num_fields($r);

	while (odbc_fetch_row($r)) {
		echo '<tr>
			<td>
				<input type="checkbox" class="check-control cbx" name="'.odbc_result($r, "order_id").odbc_result($r, "assort_type").odbc_result($r, "ass_seq").'">
					
			<input type="hidden" name="pa_assort_type[]" value ="'.odbc_result($r, "assort_type").'">
			'.odbc_result($r, "assort_type").'
			<input type="hidden" name="pa_shop_order_no[]" value ="'.odbc_result($r, "shop_order_no").'">
			<input type="hidden" name="pa_order_id[]" value ="'.odbc_result($r, "order_id").'">
			<input type="hidden" name="pa_ass_seq[]" value ="'.odbc_result($r, "ass_seq").'">
			</td>';

			for($i=1;$i<$f;$i++){
				echo '<td>'.odbc_result($r, $i).'</td>';
			}

	echo	'</tr>';
	}

	exit;
}

function assort_process($type,$order_id,$ass_seq,$shop_order_no){
	if(file_exists("admin/connection.php")){
		include "admin/connection.php";	
	}else{
		include "../admin/connection.php";
	}

	$q="SELECT * from tbl_packing_assortment where order_id=$order_id and ass_seq=$ass_seq";
	$r=odbc_exec($conn_db, $q);
	
	$ass_code=odbc_result($r,"ass_code");

	//QTY PA31
	$size_array=array();


	$assort=array();

	$block=array();

	$result=array();

	$block_mix=array();

		$total_rest=0;
		$rest=0;

	if($type=="L"){


		$carton=odbc_result($r, "CARTON_QTY");
		$pack=odbc_result($r, "PAIR_PER_CARTON");
		$block_mix["pl_assort_type"]=$type;
		$block_mix["pl_shop_order_no"]=$shop_order_no;
		$block_mix["pl_ass_code"]=$ass_code;
		$block_mix["pl_ass_seq"]=$ass_seq;

		$block_mix["ppc"]=$pack;
		$block_mix["carton"]=$carton;



			//Create size wise blank array
			for($k=31;$k<49;$k++){
				$block_mix[$k]=0;	
			}
			
			//1. Create size wise full carton Block array 
			//2. Create broken carton array for all size
			for($i=31;$i<49;$i++){

				$rest=0;
				$size_array["pl_assort_type"]=$type;
				$size_array["pl_shop_order_no"]=$shop_order_no;
				$size_array["pl_ass_code"]=$ass_code;
				$size_array["pl_ass_seq"]=$ass_seq;

				$size_array["ppc"]=$pack;
				$size_array["carton"]=$carton;
					for($j=31;$j<49;$j++){
						$size_array[$j]=0;	
					}

				$pr_qty=odbc_result($r, "QTY_PA".$i);
				$size_array["total"]=0;
				if($pr_qty>0){
					$rest=$pr_qty%$pack;
					$block_mix[$i]=$rest;	//broken carton qty add in array
					$size_array[$i]=$pr_qty-$rest;
					$size_array["carton"]=($pr_qty-$rest)/$pack;
					$size_array["total"]=$pr_qty-$rest;

					if(size_array_sum($size_array)>0)
					$block[]=$size_array;
				}
			}

			$total_rest=0;
			$end_qty=0;
			$rw=0;
		
			for($z=31;$z<49;$z++){
				$total_rest=$total_rest+$block_mix[$z];
			}
			if($total_rest>0)
			$rw=intval($total_rest/$pack);
		
			$end_qty=$total_rest%$pack;

			if($end_qty>0)
				$rw=$rw+1;

			for($n=1;$n<=$rw;$n++){
				$break_mix["pl_assort_type"]=$type;
				$break_mix["pl_shop_order_no"]=$shop_order_no;
				$break_mix["pl_ass_code"]=$ass_code;
				$break_mix["pl_ass_seq"]=$ass_seq;

				$break_mix["ppc"]=$pack;
				$break_mix["carton"]=$carton;
				for($x=31;$x<49;$x++){
					$break_mix[$x]=0;	
				}	

				$row_total=0;
				$total=0;
				for($l=31;$l<49;$l++){
					$v=$block_mix[$l];
					if($v>0){
						$row_total=$row_total+$v;
						if($row_total<=$pack){
							$break_mix[$l]=$v;
							$block_mix[$l]=0;
							$total=$total+$v;

							$break_mix["carton"]=1;
						}else{
							$p_chk=$row_total-$pack;

							$break_mix[$l]=$v-$p_chk;
							$block_mix[$l]=$p_chk;
							$total=$total+($v-$p_chk);

							$break_mix["carton"]=1;

							break;
						}

					}
						
				}
				if($total<$pack){
					$break_mix["ppc"]=$total;
				}
			$break_mix["total"]=$total;
			

			$block[]=$break_mix;


			}// end for loop

	}else if($type=="S"){

	$carton=odbc_result($r, "CARTON_QTY");
	$pack=odbc_result($r, "PAIR_PER_CARTON");

		$assort["pl_assort_type"]=$type;
		$assort["pl_shop_order_no"]=$shop_order_no;
		$assort["pl_ass_code"]=$ass_code;
		$assort["pl_ass_seq"]=$ass_seq;

		
		$assort["ppc"]=$pack;
		$assort["carton"]=$carton;
		for($k=31;$k<49;$k++){
				$assort[$k]=0;	
			}

			$total=0;
		for($k=31;$k<49;$k++){

					$pr_qty=odbc_result($r, "QTY_PA".$k);

				if($pr_qty>0){
		
					$assort[$k]=$carton*$pr_qty;
					$total=$total+($carton*$pr_qty);
				}	
			}
			$assort["total"]=$total;
		$block[]=$assort;

	}

	$result=$block;



	
			$html="";

		//	 $html = '<table class="table table-bordered">';
			//' . $value2 . '
		   
		   foreach( $result as $key=>$value){
		        $html .= '<tr>';
			     foreach($value as $key2=>$value2){
			     	$color="";
			     	if($value2>0)
			     		$color=' style="background-color:#ffff00"';

		            $html .= '<td><input '.$color.' type="text" class="form-control pl" name="'.$key2.'[]" value="' . $value2 . '"></td>';
		        }
		        $html .= '<td></td></tr>';
		    }
		//    $html .= '</table>';

	return $html;

}

function size_array_sum($array){
	$sum=0;
	for($k=31;$k<49;$k++){
		$sum=$sum+$array[$k];	
		}
	return $sum;
}


function draft_invoice_process(){
	include "admin/connection.php";
	?>
	<form method="POST" action="home_com.php">
		<input type="hidden" name="sql" value="draft_invoice_process_save">
		<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
		<div class="sidebar">
			<ul>
				<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				<li style="text-align: center;"><button type="submit" class="btn btn-link"><i class="fa fa-save fa-2x"></i></button></li>
				<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
				<div id="load" class="table-responsive"></div>
			</ul>
		</div>
		
		<div class="main-area">
			<div class="table-content">
				<div class="headerbar">
					<h4>Packing</h4>
				</div>
			
				<div id="shipment_plan_entry_form">
					<div class="row-fluid">
				 		
	        	        <ul id="tabs" class="nav nav-tabs" data-tabs="tabs">
	                        <li class="active"><a href="#PARTICULARS" data-src="PARTICULARS" data-toggle="tab">PARTICULARS</a></li>
	                        <li><a href="#PACKINGASSORT" data-src="PACKINGASSORT" data-toggle="tab">PACKING ASSORTMENT</a></li>
	                        <li><a href="#PACKINGLIST" data-src="PACKINGLIST" data-toggle="tab">PACKING LIST</a></li>
	                       <!--  <li><a href="#SUMMARY" data-src="SUMMARY" data-toggle="tab">SUMMARY</a></li> -->
	                    </ul>

	                    <div id="my-tab-content" class="tab-content" style="padding-left:10px; height:auto;">
	              

	                        <div class="tab-pane active" id="PARTICULARS">
	                        	<div class="panel panel-default">
	                        		<div class="panel-header">
	                        			Customer
	                        			<select name="cust_code" id="cust_code">
	                        				<option></option>
	                        				<?php
	                        					$r=odbc_exec($conn_db, "SELECT * FROM tbl_customer order by cust_name");
	                        					while (odbc_fetch_row($r)) {
	                        						echo '<option value="'.odbc_result($r,"cust_code").'">'.odbc_result($r,"cust_name").'</option>';
	                        					}
	                        				?>
	                        			</select>
	                        		</div>
	                        		<div class="panel-body">
	                        			<table class="table" id="particulars">
	                        				<thead>
	                        					<tr>
	                        						<th>Shop Order No</th>
	                        						<th>Order No</th>
	                        						<th>Apex Sales Part</th>
	                        						<th>Cust Article No</th>
	                        						<th>Color</th>
	                        						<th>MDL Ref</th>
	                        						<th>Quantity</th>
	                        						<th>Unit Price</th>
	                        						<th>Value</th>
	                        						<th></th>
	                        					</tr>
	                        					<tr>
	                        						<th><input type="text" class="form-control" id="shop_order_no" ></th>
	                        						<th><input type="text" class="form-control" id="cust_po_no" readonly></th>
	                        						<th><input type="text" class="form-control" id="apex_sales_part" readonly></th>
	                        						<th><input type="text" class="form-control" id="cust_item_no" ></th>
	                        						<th><input type="text" class="form-control" id="color" ></th>
	                        						<th><input type="text" class="form-control" id="po_ref_no" readonly></th>
	                        						<th><input type="text" class="form-control" id="totalqty" readonly></th>
	                        						<th><input type="text" class="form-control" id="price" readonly></th>
	                        						<th><input type="text" class="form-control" id="value" readonly></th>
	                        						<th><button type="button" class="btn btn-mini" id="add_btn"><i class="fa fa-plus"></i></button></th>
	                        					</tr>
	                        					
	                        				</thead>
	                        				<tbody>
	                        				</tbody>
	                        			</table>
	                        		</div>
	                        	</div>
	                        </div>

	 						<div class="tab-pane" id="PACKINGASSORT">
	                        	<div class="panel panel-default">
	                        		<div class="panel-body">
	                        			<div id="packing_assort_form">
											<input type="hidden" name="token" value="get_processed_assort">
											<div class="table-responsive">
											 <table class="table table-bordered table-condensed" id="assortment">
											 	<thead>
											 		<tr><td><button type="button" class="btn" id="process_assort">Generate PL</button><input type="checkbox" id="check_all">All </td>
											 			<?php

														include "admin/connection.php";

														$sql="SELECT top 1 o.shop_order_no,p.* from 
														tbl_order o	left outer join tbl_packing_assortment p
														on o.order_id=p.order_id	where o.shop_order_no='1324-1-SS19'";

														$r=odbc_exec($conn_db, $sql);
														$f=odbc_num_fields($r);

														 for($i=1;$i<$f;$i++){
																	echo '<th>'.strtoupper(str_replace("_", " ", odbc_field_name($r, $i))).'</th>';
																}
														?>
														</tr>
														</thead>
														<tbody>
															
														</tbody>

											 			

											 	</table>
											 </div>
										</div>

	                        		</div>
	                        	</div>
	                        </div>

	                        <div class="tab-pane" id="PACKINGLIST">
	                        	<div class="panel panel-default">
	                        		<button class="btn" type="button" id="packing_list_line_add"><i class="fa fa-plus"></i> </button>
	                        		<div class="panel-body">
									<div class="tableFixHead">
	                        		<table class="table table-bordered table-condensed" id="packing_list_table" >
	                        			<thead>
	                        				<tr>
	                        				<th>Type</th>
	                        				<th>Shop Order</th>
	                        				<th>Code</th>
	                        				<th>Seq</th>
	                        				<th>PPC</th>
	                        				<th>Carton</th>
	                        				<?php 
	                        					for($i=31;$i<=48;$i++){
	                        						echo '<th>'.$i.'</th>';
	                        					}
	                        				?>
	                        				<th>Total Qty</th>
	                        				<th></th>
	                        				</tr>
	                        			</thead>
	                        			<tbody id="assort_break">
	                        			</tbody>
	                        		</table>
	                        		</div>
									</div>
	                        	</div>
	                        </div>

	                        <div class="tab-pane" id="SUMMARY">
	                        	<div class="panel panel-default">
	                        		<div class="panel-body">
	                        			<div class="droppable" style="height: 100px; background-color: #cccccc;">

		                        			<div class="draggable" style="height: 20px; background-color: #fffccc;">
		                        				
		                        			</div>
	                        			</div>

	                        			<div class="droppable" style="height: 100px">
	                        			</div>

	                        		</div>
	                        	</div>
	                        </div>

	                    </div>
	                </div>
		        </div>
	    	</div>
		</div>
	</form>
	
	<style type="text/css">
						.tableFixHead { overflow-y: auto; height: 500px; }

/* Just common table stuff. */
table  { border-collapse: collapse; width: 100%; }
th, td { padding: 8px 16px; }
th     { background:#eee; }
	</style>

	<script type="text/javascript">
		$("document").ready(function(){
			
		//	$("#packing_list_table").stickyTableHeaders();

		$( ".draggable" ).draggable();

    	$( ".droppable" ).droppable();

		$("body").on("blur","#shop_order_no",function(){
			var shop_order=$(this).val();

			if(shop_order!=""){

				$.ajax({
					url:"include/fnc_draft_invoice.php",
					data:{token:"get_shop_order_details",shop_order_no:shop_order},
					beforeSend:function(){
						clear_fields();
					},
					dataType:"JSON",
					success:function(data){
						if(data){

							var upper1=data.upper_leather_1;
							var fields = upper1.split('-');
							var color=fields[fields.length-1];
							var value= parseFloat(data.totalqty)*parseFloat(data.price);

							var cust_code=$("#cust_code").val();
							var cust_name=$("#cust_code  option:selected").text();

							if(cust_code==data.cust_code){

							$("#cust_po_no").val(data.cust_po_no);
							$("#po_ref_no").val(data.po_ref_no);
							$("#apex_sales_part").val(data.apex_sales_part);
							$("#totalqty").val(data.totalqty);
							$("#price").val(data.price);
							$("#cust_item_no").val(data.cust_item_no);
							$("#color").val(color);
							$("#value").val(value);

							}else{
								alert("Sorry!!! This shop order is not for customer "+cust_name);
								$("#shop_order_no").focus();

							}


						}
					}
				})
			}
		});

		$("body").on("click","#add_btn",function(){

				var shop_order_no=	$("#shop_order_no").val();
				var cust_po_no=	$("#cust_po_no").val();
				var po_ref_no =	$("#po_ref_no").val();
				var apex_sales_part =	$("#apex_sales_part").val();
				var totalqty =	$("#totalqty").val();
				var price =	$("#price").val();
				var cust_item_no =	$("#cust_item_no").val();
				var color =	$("#color").val();
				var value =	$("#value").val();

				if(shop_order_no=="" || totalqty=="" || price==""){
					alert("Please add Shop Order Properly");
					return;
				}else{

				var row='<tr>'
					+'<th><input type="hidden" class="shop_order_no" name="p_shop_order_no[]" value="'+shop_order_no+'">'+shop_order_no+'</th>'
					+'<th><input type="hidden" class="form-control" name="cust_po_no[]" value="'+cust_po_no+'">'+cust_po_no+'</th>'
					+'<th><input type="hidden" class="form-control" name="apex_sales_part[]" value="'+apex_sales_part+'">'+apex_sales_part+'</th>'
					+'<th><input type="hidden" class="form-control" name="cust_item_no[]" value="'+cust_item_no+'">'+cust_item_no+'</th>'
					+'<th><input type="hidden" class="form-control" name="color[]" value="'+color+'">'+color+'</th>'
					+'<th><input type="hidden" class="form-control" name="po_ref_no[]" value="'+po_ref_no+'">'+po_ref_no+'</th>'
					+'<th><input type="hidden" class="form-control" name="totalqty[]" value="'+totalqty+'">'+totalqty+'</th>'
					+'<th><input type="hidden" class="form-control" name="price[]" value="'+price+'">'+price+'</th>'
					+'<th><input type="hidden" class="form-control" name="value[]" value="'+value+'">'+value+'</th>'
					+'<th><button type="button" class="btn btn-mini rmv"><i class="fa fa-times"></i></button></th>'
					+'</tr>';

					$("#particulars tbody").append(row);

					get_packing_assortment(shop_order_no);

					clear_fields();
					$("#shop_order_no").val("");
				}

		});

	
		function get_packing_assortment(shop_order_no){

				$.ajax({
						url:"include/fnc_draft_invoice.php",
						data:{token:"get_packing_assort",shop_order_no:shop_order_no},
						success:function(data){
							if(data){
								$("#assortment tbody").append(data);
							}else{
								alert("Packing Assortment not found for shop order "+shop_order_no);
							}
						}
					});
			}
			
		$("body").on("click","#check_all",function(){
			
			if($(this).is(':checked')){
				$(".cbx").each(function(i,j){
					$(this).prop( "checked", true );
				})
			}else{
				$(".cbx").each(function(i,j){
					$(this).prop( "checked", false );
				})
			}
			
		})

		$("body").on("click",".rmv",function(){
			var shop_order_no=$(this).closest("tr").find(".shop_order_no").val()
			$(this).closest("tr").remove();

			$("#assortment tr:contains('"+shop_order_no+"')").remove();

			assortment_process();
		})

		function qty_color(){
			$.each(".pl",function(){
				var v=parseFloat($(this).val());
					console.log(v);
				if(parseFloat($(this).val())>0){
					$(this).css("background-color","#CDC");
				}
			})
		}
	
	
		function clear_fields(){
			$("#cust_po_no").val("");
			$("#po_ref_no").val("");
			$("#apex_sales_part").val("");
			$("#totalqty").val("");
			$("#price").val("");
			$("#cust_item_no").val("");
			$("#cust_item_no").val("");
			$("#color").val("");
			$("#value").val("");
		}

/* 
		$("body").on("click","#process_assort",function(){

			assortment_process();

		}); */
		
		
			$("body").on("click","#process_assort",function(){
				var so_type="";
				$(".cbx").each(function(i,j){
					var pa_type=$(this).closest("tr").find('input[name="pa_assort_type[]"]').val();
					var so=$(this).closest("tr").find('input[name="pa_shop_order_no[]"]').val();
					if(pa_type.trim()==""){
						
						so_type=so_type+" \n "+so;
					}
				})
				if(so_type==""){
					assortment_process();
				}else{
					alert("Assortment Type is not available for Shop order(s) "+so_type +" \n Without assortment type Packing List can not be generated.");
				}
				

			});



		function assortment_process(){

			var form_data=$("#packing_assort_form :input").serialize();

			$.ajax({
				type:"POST",
				url:"include/fnc_draft_invoice_ajax_request.php",
				data:form_data,
				success:function(data){
					$("#assort_break").html(data);
					

				}
				,complete:function(){
					//$("#packing_list_table").stickyTableHeaders();
					
					var $th = $('.tableFixHead').find('thead th')
						$('.tableFixHead').on('scroll', function() {
						  $th.css('transform', 'translateY('+ this.scrollTop +'px)');
						});
				}
			})
		}

		$("body").on("change",".pl",function(){
			var total=0;
			for(var i=31;i<49;i++){
				var val=$(this).closest("tr").find('input[name="'+i+'[]"]').val();
				if(val=="")
					val=0;
					val=parseInt(val);
					total=total+val;
					if(val>0){
						$(this).closest("tr").find('input[name="'+i+'[]"]').css("background-color","#ffff00")	;
					}else{
						$(this).closest("tr").find('input[name="'+i+'[]"]').css("background-color","#ffffff")	;
					}
			}
			$(this).closest("tr").find('input[name="total[]"]').val(total);
			
				var ppc=$(this).closest("tr").find('input[name="ppc[]"]').val();
				var ctn=Math.ceil(total/ppc);
				$(this).closest("tr").find('input[name="carton[]"]').val(ctn);

		});

		$("body").on("click","#packing_list_line_add",function(){
			add_manual_packing_list();
		})
		
		$('input[name="carton[]"]').each(function(i,j){
			$(this).removeClass("pl");
		})


		$("body").on("click",".list_row_remove",function(){
			if(confirm("Do you want to remove this row??")){
			$(this).closest("tr").remove();	
			}
			
		})

		function add_manual_packing_list(){
		
		var row='<tr>'
				+'<td><input  type="text" class="form-control pl" name="pl_assort_type[]" value=""></td>'
				+'<td><input  type="text" class="form-control pl" name="pl_shop_order_no[]" value=""></td>'
				+'<td><input  type="text" class="form-control pl" name="pl_ass_code[]" value=""></td>'
				+'<td><input  type="text" class="form-control pl" name="pl_ass_seq[]" value="0"></td>'
				+'<td><input  type="text" class="form-control pl" name="ppc[]" value="0"></td>'
				+'<td><input  type="text" class="form-control pl" name="carton[]" value="0"></td>';

				for(var k=31;k<49;k++){
							row+='<td><input  type="text" class="form-control pl" name="'+k+'[]" value="0"></td>';
						}

			row+='<td><input  type="text" class="form-control pl" name="total[]" value="0"></td>'
				+'<td class="list_row_remove"><i class="fa fa-times"></i></td></tr>';

			$("#assort_break").append(row);


		}

	});
		
	</script>

	<?php

}


/*
Draft Invoice Save 
Author: Abid
Date: 19 March 2019
*/

function draft_invoice_process_save(){

	include ('admin/connection.php');


	$cust_code=$_POST["cust_code"];


		$cust_short_code=ReturnFieldValue("tbl_customer","cust_code='$cust_code'","short_code");

		
		$jm=date('M');
		$y=date("y");
		$m=date("m");
		$Y=date("Y");

		$c_m=ReturnFieldValue("tbl_draft_inv_master","cust_code='$cust_code' AND year(entry_date)=$Y AND month(entry_date)=$m","count(di_no)+1 as c");


		$draft_inv_no=strtoupper("APX/".$cust_short_code."/".$y."/".$jm."/".$c_m);


		
	$Return = odbc_autocommit ( $conn_db, FALSE );
	if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
		$msg = "Form Already Submitted ";
		message ( $msg );
		return false;
		endif;
	
	$_SESSION ['prevFormID'] = $_POST ['user_from_id'];



	$user_id=$_SESSION["SESS_MEMBER_ID"];
	$entry_date=date("Y-m-d");

	// start tbl_draft_inv_master 

		$di_no=ReturnFieldValue("[tbl_serial_manage]","","isnull(draft_inv_no,0) draft_inv_no");
		$di_no++;
		odbc_exec($conn_db, "UPDATE [tbl_serial_manage] SET draft_inv_no=$di_no");

	

		$sql_m="INSERT INTO tbl_draft_inv_master(di_no, 	user_id,status,	entry_date,cust_code,draft_inv_no)
			VALUES('$di_no', '$user_id','PLANNED','$entry_date','$cust_code','$draft_inv_no')";

		odbc_exec($conn_db, $sql_m);

	// End tbl_draft_inv_master



	// Start tbl_draft_inv_particular_dtls

	$p_val="";

	foreach ($_POST["p_shop_order_no"] as $key => $value) {
		
		$p_shop_order_no=$_POST["p_shop_order_no"][$key];
		$cust_po_no=$_POST["cust_po_no"][$key];
		$apex_sales_part=$_POST["apex_sales_part"][$key];
		$cust_item_no=$_POST["cust_item_no"][$key];
		$color=$_POST["color"][$key];
		$po_ref_no=$_POST["po_ref_no"][$key];
		$totalqty=$_POST["totalqty"][$key];
		$price=$_POST["price"][$key];
		$value=$_POST["value"][$key];

		$article_weight=ReturnFieldValueIFS("SALES_PART@PROD","part_no='$apex_sales_part'","WEIGHT_NET");
/*
		select WEIGHT_NET from 
SALES_PART@prod
where part_no='MD-223R25'*/
		

		$p_val.="('$di_no',	'$p_shop_order_no',	'$cust_po_no',	'$apex_sales_part',	'$cust_item_no',	'$color',	'$po_ref_no',	'$totalqty',	'$price',	'$value',	'$user_id',	'$entry_date','$article_weight'),";
	}

	$p_val=rtrim($p_val,",");

	$sql_p="INSERT INTO tbl_draft_inv_particular_dtls(di_no,	p_shop_order_no,	cust_po_no,	apex_sales_part,	cust_item_no,	color,	po_ref_no,	totalqty,	price,	value,	user_id,	entry_date, article_weight) VALUES ".$p_val;

	odbc_exec($conn_db, $sql_p);

	// end tbl_draft_inv_particular_dtls



	// Start tbl_draft_inv_packing_assort

	$val_pa="";

	foreach ($_POST["pa_shop_order_no"] as $key => $value) {

		$pa_shop_order_no=$_POST["pa_shop_order_no"][$key];
		$pa_order_id=$_POST["pa_order_id"][$key];
		$pa_assort_type=$_POST["pa_assort_type"][$key];
		$pa_ass_seq=$_POST["pa_ass_seq"][$key];

	$val_pa.="('$di_no',	'$pa_shop_order_no',	'$pa_order_id',	'$pa_assort_type',	'$pa_ass_seq'),";

	}

	$val_pa=rtrim($val_pa,",");

	$sql_pa="INSERT INTO tbl_draft_inv_packing_assort (di_no,	pa_shop_order_no,	pa_order_id,	pa_assort_type,	pa_ass_seq) VALUES ".$val_pa;

	odbc_exec($conn_db, $sql_pa);
	// END tbl_draft_inv_packing_assort

	$pl_val="";

	foreach ($_POST["pl_shop_order_no"] as $key => $value) {

		$pl_assort_type=$_POST["pl_assort_type"][$key];
		$pl_shop_order_no=$_POST["pl_shop_order_no"][$key];
		$pl_ass_code=$_POST["pl_ass_code"][$key];
		$pl_ass_seq=$_POST["pl_ass_seq"][$key];
		$ppc=$_POST["ppc"][$key];
		$carton=$_POST["carton"][$key];
		$pl_31=$_POST["31"][$key];
		$pl_32=$_POST["32"][$key];
		$pl_33=$_POST["33"][$key];
		$pl_34=$_POST["34"][$key];
		$pl_35=$_POST["35"][$key];
		$pl_36=$_POST["36"][$key];
		$pl_37=$_POST["37"][$key];
		$pl_38=$_POST["38"][$key];
		$pl_39=$_POST["39"][$key];
		$pl_40=$_POST["40"][$key];
		$pl_41=$_POST["41"][$key];
		$pl_42=$_POST["42"][$key];
		$pl_43=$_POST["43"][$key];
		$pl_44=$_POST["44"][$key];
		$pl_45=$_POST["45"][$key];
		$pl_46=$_POST["46"][$key];
		$pl_47=$_POST["47"][$key];
		$pl_48=$_POST["48"][$key];
		$total=$_POST["total"][$key];
		

		$pl_val.="('$di_no', '$pl_assort_type',	'$pl_shop_order_no',	'$pl_ass_code',	'$pl_ass_seq',	'$ppc',	'$carton',	'$pl_31',	'$pl_32',	'$pl_33',	'$pl_34',	'$pl_35',	'$pl_36',	'$pl_37',	'$pl_38',	'$pl_39',	'$pl_40',	'$pl_41',	'$pl_42',	'$pl_43',	'$pl_44',	'$pl_45',	'$pl_46',	'$pl_47',	'$pl_48','$total',	'$user_id',	'$entry_date'),";

	}

	$pl_val=rtrim($pl_val,",");

 	$pl_sql="INSERT INTO tbl_draft_inv_packing_list(di_no, pl_assort_type,	pl_shop_order_no,	pl_ass_code,	pl_ass_seq,	ppc,	carton,	pl_31,	pl_32,	pl_33,	pl_34,	pl_35,	pl_36,	pl_37,	pl_38,	pl_39,	pl_40,	pl_41,	pl_42,	pl_43,	pl_44,	pl_45,	pl_46,	pl_47,	pl_48,total,	user_id,	entry_date) VALUES ".$pl_val;


	odbc_exec($conn_db, $pl_sql);

	if (! odbc_error ()) {
		odbc_commit ( $conn_db );
		echo '<script language="javascript">alert("Save Successfully with Draft Invoice No:'.$draft_inv_no.'");	</script>';
	} else {
		odbc_rollback ( $conn_db );
		echo '<script language="javascript">alert("Operation Fail");	</script>';
	}
	odbc_close ( $conn_db );
	
	draft_invoice_process();
}

function draft_invoice_search(){
?>
	<div class="sidebar">
			<ul>
				<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				<li style="text-align: center;"><button type="submit" class="btn btn-link"><i class="fa fa-save fa-2x"></i></button></li>
				<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
				<div id="load" class="table-responsive"></div>
			</ul>
		</div>
		
		<div class="main-area">
			<div class="table-content">
				<div class="headerbar">
					<h4>Draft Invoice Search</h4>
				</div>
				<div class="container">
					<div class="row">
						<div class="col-md-4">
							<form method="post" action="home_com.php">
								<input type="hidden" name="sql" value="draft_invoice_search_submit">
									
								<div class="widget">
									<div class="widget-title">
										Draft Invoice Search
									</div>
									<div class="padded">
										<span class="label">DI NO</span>
										<input type="text" name="di_no" class="form-control">

										<span class="label">Draft Invoice No</span>
										<input type="text" name="draft_inv_no" class="form-control">
									</div>
								<div class="panel-footer">
									<button type="submit" class="btn">Search</button>
								</div>
								</div>
								
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
<?php
}

function draft_invoice_search_submit(){

	$di_no=$_POST["di_no"];
	$draft_inv_no=$_POST["draft_inv_no"];

	$condition="";

	if($di_no!="")
		$condition.="AND m.di_no=$di_no ";

	if($draft_inv_no!=""){
		$condition.="AND m.draft_inv_no='$draft_inv_no' ";		
	}




	include "admin/connection.php";

	$sql="SELECT m.*, c.cust_name FROM tbl_draft_inv_master m left outer join tbl_customer c on m.cust_code=c.cust_code where m.status is not null ".$condition . " order by m.di_no";
	$r=odbc_exec($conn_db, $sql);
	?>
	<div class="sidebar">
			<ul>
				<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				<li style="text-align: center;"><button type="submit" class="btn btn-link"><i class="fa fa-save fa-2x"></i></button></li>
				<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
				<div id="load" class="table-responsive"></div>
			</ul>
		</div>
		
		<div class="main-area">
			<div class="table-content">
				<div class="headerbar">
					<h4>Draft Invoice Search</h4>
				</div>
				<div class="container">
					<div class="row">
						<div class="col-md-12">
							<form method="post" action="home_com.php">
								<input type="hidden" name="sql" value="draft_invoice_search_submit">
									
								<div class="widget">
									<div class="widget-title">
										Draft Invoice Search
									</div>
									<div class="padded">
										<table class="table table-condensed table-bordered" id="stickyheadertable">
											<thead>
												<tr>
													<th>ID</th>
													<th>DRAFT INVOICE NO</th>
													<th>CUSTOMR CODE</th>
													<th>CUSTOMR NAME</th>
													<th colspan="2">ACTION</th>
													<th>STATUS</th>
												</tr>
											</thead>
											<tbody>
												<?php
												while (odbc_fetch_row($r)) {
													$status=odbc_result($r,"status");
													$ob_status=odbc_result($r,"ob_status");
													echo '<tr>
														<td>'.odbc_result($r,"di_no" ).'</td>
														<td>'.odbc_result($r,"draft_inv_no" ).'</td>
														<td>'.odbc_result($r,"cust_code" ).'</td>
														<td>'.odbc_result($r,"cust_name" ).'</td>
														
														<td>
															<a class="btn btn-primary" href="home_com.php?m=draft_invoice_update_from&di_no='.odbc_result($r,"di_no" ).'"><i class="fa fa-edit"></i></a>
															</td>
														<td>
															<a target="_blank" class="btn btn-success" href="home_com.php?m=draft_invouce_print&di_no='.odbc_result($r,"di_no" ).'"><i class="fa fa-print"></i></a>
														</td>';

														echo '<td>';
														if($status=="PLANNED"){
														echo '
														<form method="POST" action="home_com.php">
																<input type="hidden" name="sql" value="release_di_to_ob">
																<input type="hidden" name="di_no" value="'.odbc_result($r,"di_no" ).'">
																<input type="hidden" name="user_from_id" value="'. uniqid($_SESSION['SESS_MEMBER_ID'].'_').'" />
		
																<button type="submit" class="btn btn-warning">Release</button>
															</form>
';
														}else if($ob_status==""){
															echo $status;
														}else{
															echo'<span class=" alter alert-success">'. $ob_status.'</span>';
														}

														echo '</td>
													</tr>';
												}
												?>
											</tbody>
										</table>
									</div>
								</div>
								
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
		<script src="plugins/sticky/jquery.stickytableheaders.min.js"></script>
		<script>
		//$("#stickyheadertable").stickyTableHeaders();
		</script>
<?php
}

function draft_invoice_update_from($di_no){
	include "admin/connection.php";

	$sql="SELECT * FROM tbl_draft_inv_master WHERE di_no=$di_no";
	$m=odbc_exec($conn_db, $sql);



	?>
	<form method="POST" action="home_com.php">
		<input type="hidden" name="sql" value="draft_invoice_process_update">
		<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
		<input type="hidden" name="di_no" value="<?php echo $di_no; ?>" />
		<input type="hidden" name="draft_inv_no" value="<?php echo odbc_result($m,"draft_inv_no"); ?>" />
		<div class="sidebar">
			<ul>
				<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				<li style="text-align: center;"><button type="submit" class="btn btn-link"><i class="fa fa-save fa-2x"></i></button></li>
				<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
				<div id="load" class="table-responsive"></div>
			</ul>
		</div>
		
		<div class="main-area">
			<div class="table-content">
				<div class="headerbar">
					<h4>Packing</h4>
				</div>
			
				<div id="shipment_plan_entry_form">
					<div class="row-fluid">
				 		
	        	        <ul id="tabs" class="nav nav-tabs" data-tabs="tabs">
	                        
	                        <li class="active"><a href="#PARTICULARS" data-src="PARTICULARS" data-toggle="tab">PARTICULARS</a></li>
	                        <li><a href="#PACKINGASSORT" data-src="PACKINGASSORT" data-toggle="tab">PACKING ASSORTMENT</a></li>
	                        <li><a href="#PACKINGLIST" data-src="PACKINGLIST" data-toggle="tab">PACKING LIST</a></li>
	                    
	                    </ul>

	                    <div id="my-tab-content" class="tab-content" style="padding-left:10px; height:auto;">
	                        

	                        <div class="tab-pane active" id="PARTICULARS">
	                        	<div class="panel panel-default">
	                        		<div class="panel-header">
	                        			Draft Invoice No: <?php echo odbc_result($m,"draft_inv_no"); ?>
	                        			<br/>
	                        			Customer
	                        			<select name="cust_code">
	                        				<option></option>
	                        				<?php
	                        					$r=odbc_exec($conn_db, "SELECT * FROM tbl_customer order by cust_name");
	                        					while (odbc_fetch_row($r)) {
	                        						if(odbc_result($r,"cust_code")==odbc_result($m,"cust_code")){
	                        							echo '<option value="'.odbc_result($r,"cust_code").'" SELECTED>'.odbc_result($r,"cust_name").'</option>';
	                        						}/*else{
	                        							echo '<option value="'.odbc_result($r,"cust_code").'">'.odbc_result($r,"cust_name").'</option>';
	                        						}*/
	                        						
	                        					}
	                        				?>
	                        			</select>
	                        		</div>
	                        		<div class="panel-body">
	                        			<table class="table" id="particulars">
	                        				<thead>
	                        					<tr>
	                        						<th>Shop Order No</th>
	                        						<th>Order No</th>
	                        						<th>Apex Sales Part</th>
	                        						<th>Cust Article No</th>
	                        						<th>Color</th>
	                        						<th>MDL Ref</th>
	                        						<th>Quantity</th>
	                        						<th>Unit Price</th>
	                        						<th>Value</th>
	                        						<th></th>
	                        					</tr>
	                        					<tr>
	                        						<th><input type="text" class="form-control" id="shop_order_no"></th>
	                        						<th><input type="text" class="form-control" id="cust_po_no"></th>
	                        						<th><input type="text" class="form-control" id="apex_sales_part"></th>
	                        						<th><input type="text" class="form-control" id="cust_item_no"></th>
	                        						<th><input type="text" class="form-control" id="color"></th>
	                        						<th><input type="text" class="form-control" id="po_ref_no"></th>
	                        						<th><input type="text" class="form-control" id="totalqty"></th>
	                        						<th><input type="text" class="form-control" id="price"></th>
	                        						<th><input type="text" class="form-control" id="value"></th>
	                        						<th><button type="button" class="btn btn-mini" id="add_btn"><i class="fa fa-plus"></i></button></th>
	                        					</tr>
	                        					<?php

												$sql="SELECT * FROM tbl_draft_inv_particular_dtls WHERE di_no=$di_no";
												$p=odbc_exec($conn_db, $sql);

	                        					$row="";
	                        					$shop_ord="";
	                        					while (odbc_fetch_row($p)) {
	                        						$shop_order_no=odbc_result($p,"p_shop_order_no");
													$cust_po_no=odbc_result($p,"cust_po_no");
													$apex_sales_part=odbc_result($p,"apex_sales_part");
													$cust_item_no=odbc_result($p,"cust_item_no");
													$color=odbc_result($p,"color");
													$po_ref_no=odbc_result($p,"po_ref_no");
													$totalqty=odbc_result($p,"totalqty");
													$price=odbc_result($p,"price");
													$value=odbc_result($p,"value");

													$shop_ord.="'".$shop_order_no."',";
	                        					$row.='<tr>'
													.'<th><input type="hidden" class="shop_order_no" name="p_shop_order_no[]" value="'.$shop_order_no.'">'.$shop_order_no.'</th>'
													.'<th><input type="hidden" class="form-control" name="cust_po_no[]" value="'.$cust_po_no.'">'.$cust_po_no.'</th>'
													.'<th><input type="hidden" class="form-control" name="apex_sales_part[]" value="'.$apex_sales_part.'">'.$apex_sales_part.'</th>'
													.'<th><input type="hidden" class="form-control" name="cust_item_no[]" value="'.$cust_item_no.'">'.$cust_item_no.'</th>'
													.'<th><input type="hidden" class="form-control" name="color[]" value="'.$color.'">'.$color.'</th>'
													.'<th><input type="hidden" class="form-control" name="po_ref_no[]" value="'.$po_ref_no.'">'.$po_ref_no.'</th>'
													.'<th><input type="hidden" class="form-control" name="totalqty[]" value="'.$totalqty.'">'.$totalqty.'</th>'
													.'<th><input type="hidden" class="form-control" name="price[]" value="'.$price.'">'.$price.'</th>'
													.'<th><input type="hidden" class="form-control" name="value[]" value="'.$value.'">'.$value.'</th>'
													.'<th><button type="button" class="btn btn-mini rmv"><i class="fa fa-times"></i></button></th>'
													.'</tr>';
	                        					}
	                        					$shop_ord=rtrim($shop_ord,",");
	                        					echo $row;
	                        					?>
	                        				</thead>
	                        				<tbody>
	                        				</tbody>
	                        			</table>
	                        		</div>
	                        	</div>
	                        </div>

	 						<div class="tab-pane" id="PACKINGASSORT">
	                        	<div class="panel panel-default">
	                        		<div class="panel-body">
	                        			<div id="packing_assort_form">
											<input type="hidden" name="token" value="get_processed_assort">
											<div class="table-responsive">
											 <table class="table table-bordered table-condensed" id="assortment">
											 	<thead>
											 		<tr><td><button type="button" class="btn" id="process_assort">Generate PL</button>
													<input type="checkbox" id="check_all">All </td>
											 			<?php


	

														$sql="SELECT o.shop_order_no,p.*,pa.di_no from 
														tbl_order o
															left outer join tbl_packing_assortment p
															on o.order_id=p.order_id
															LEFT OUTER JOIN tbl_draft_inv_packing_assort pa
															ON pa.pa_shop_order_no=o.shop_order_no AND p.ass_seq=pa.pa_ass_seq and p.assort_type=pa.pa_assort_type and pa.di_no=$di_no
															 	where o.shop_order_no in($shop_ord)";

														$pa=odbc_exec($conn_db, $sql);
														$f=odbc_num_fields($pa);

														 for($i=1;$i<$f;$i++){
																	echo '<th>'.strtoupper(str_replace("_", " ", odbc_field_name($pa, $i))).'</th>';
																}
														?>
														</tr>

														</thead>
														<tbody>
															<?php
																while (odbc_fetch_row($pa)) {
																	$chk="";
																	if(odbc_result($pa, "di_no")!="")
																		$chk=" checked ";

																echo '<tr>
																	<td>
																		<input type="checkbox" '.$chk.'class="check-control cbx" name="'.odbc_result($pa, "order_id").odbc_result($pa, "assort_type").odbc_result($pa, "ass_seq").'">
																			
																	<input type="hidden" name="pa_assort_type[]" value ="'.odbc_result($pa, "assort_type").'">
																	'.odbc_result($pa, "assort_type").'
																	<input type="hidden" name="pa_shop_order_no[]" value ="'.odbc_result($pa, "shop_order_no").'">
																	<input type="hidden" name="pa_order_id[]" value ="'.odbc_result($pa, "order_id").'">
																	<input type="hidden" name="pa_ass_seq[]" value ="'.odbc_result($pa, "ass_seq").'">
																	</td>';

																	for($i=1;$i<$f;$i++){
																		echo '<td>'.odbc_result($pa, $i).'</td>';
																	}

															echo	'</tr>';
															}

															?>
														</tbody>

											 	</table>
											 </div>
										</div>

	                        		</div>
	                        	</div>
	                        </div>

	                         <div class="tab-pane" id="PACKINGLIST">
	                        	<div class="panel panel-default">
	                        		<div class="panel-body">
	                        			<button class="btn" type="button" id="packing_list_line_add"><i class="fa fa-plus"></i> </button>
	                        		<table class="table table-bordered table-condensed" id="packing_list_table" >
	                        			<thead>
	                        				<tr>
	                        				<th>Type</th>
	                        				<th>Shop Order</th>
	                        				<th>Code</th>
	                        				<th>Seq</th>
	                        				<th>PPC</th>
	                        				<th>Carton</th>
	                        				<?php 
	                        					for($i=31;$i<=48;$i++){
	                        						echo '<th>'.$i.'</th>';
	                        					}
	                        				?>
	                        				<th>Total Qty</th>
	                        				<th></th>
	                        				</tr>
	                        			</thead>
	                        			<tbody id="assort_break">
	                        				<?php


												$sql="SELECT * FROM  tbl_draft_inv_packing_list WHERE di_no=$di_no";
												$pl=odbc_exec($conn_db, $sql);

												while (odbc_fetch_row($pl)) {
													$pl_assort_type=odbc_result($pl,"pl_assort_type");
													$pl_shop_order_no=odbc_result($pl,"pl_shop_order_no");
													$pl_ass_code=odbc_result($pl,"pl_ass_code");
													$pl_ass_seq=odbc_result($pl,"pl_ass_seq");
													$ppc=odbc_result($pl,"ppc");
													
													$carton=odbc_result($pl,"carton");
													$total=odbc_result($pl,"total");

													$color="";
													$color=' style="background-color:#ffff00"';
			     									
														echo '<tr>';
														echo '
														<td><input  type="text" class="form-control pl" name="pl_assort_type[]" value="'.$pl_assort_type.'"></td>
														<td><input  type="text" class="form-control pl" name="pl_shop_order_no[]" value="'.$pl_shop_order_no.'"></td>
														<td><input  type="text" class="form-control pl" name="pl_ass_code[]" value="'.$pl_ass_code.'"></td>
														<td><input  type="text" class="form-control pl" name="pl_ass_seq[]" value="'.$pl_ass_seq.'"></td>
														<td><input '.$color.' type="text" class="form-control pl" name="ppc[]" value="'.$ppc.'"></td>
														<td><input '.$color.' type="text" class="form-control pl" name="carton[]" value="'.$carton.'"></td>
														';

														for($i=31;$i<=48;$i++){
															$val=odbc_result($pl,"pl_".$i);
															$color="";
															if($val>0)
			     												$color=' style="background-color:#ffff00"';

			                        						echo '<td><input '.$color.' type="text" class="form-control pl" name="'.$i.'[]" value="'.$val.'"></td>';


			                        					}

			                        					$color=' style="background-color:#ffff00"';
														echo '
														<td><input '.$color.'  type="text" class="form-control pl" name="total[]" value="'.$total.'">
														<td class="list_row_remove"><i class="fa fa-times"></i></td></td>';
														
														echo '</tr>';
												}


	                        				?>
	                        			</tbody>
	                        		</table>
	                        		</div>
	                        	</div>
	                        </div>
	                    </div>
	                </div>
		        </div>
	    	</div>
		</div>
	</form>


	<script type="text/javascript">
		$("document").ready(function(){
			
			//$("#packing_list_table").stickyTableHeaders();

			$("body").on("blur","#shop_order_no",function(){
				var shop_order=$(this).val();
				alert(shop_order);

				if(shop_order!=""){

					$.ajax({
						url:"include/fnc_draft_invoice.php",
						data:{token:"get_shop_order_details",shop_order_no:shop_order},
						beforeSend:function(){
							clear_fields();
						},
						dataType:"JSON",
						success:function(data){
							if(data){

								var upper1=data.upper_leather_1;
								var fields = upper1.split('-');
								var color=fields[fields.length-1];
								var value= parseFloat(data.totalqty)*parseFloat(data.price);

								$("#cust_po_no").val(data.cust_po_no);
								$("#po_ref_no").val(data.po_ref_no);
								$("#apex_sales_part").val(data.apex_sales_part);
								$("#totalqty").val(data.totalqty);
								$("#price").val(data.price);
								$("#cust_item_no").val(data.cust_item_no);
								$("#color").val(color);
								$("#value").val(value);

							}
						}
					})
				}
			});

			$("body").on("click","#add_btn",function(){

					var shop_order_no=	$("#shop_order_no").val();
					var cust_po_no=	$("#cust_po_no").val();
					var po_ref_no =	$("#po_ref_no").val();
					var apex_sales_part =	$("#apex_sales_part").val();
					var totalqty =	$("#totalqty").val();
					var price =	$("#price").val();
					var cust_item_no =	$("#cust_item_no").val();
					var color =	$("#color").val();
					var value =	$("#value").val();

					if(shop_order_no=="" || totalqty=="" || price==""){
						alert("Please add Shop Order Properly");
						return;
					}else{

					var row='<tr>'
						+'<th><input type="hidden" class="shop_order_no" name="p_shop_order_no[]" value="'+shop_order_no+'">'+shop_order_no+'</th>'
						+'<th><input type="hidden" class="form-control" name="cust_po_no[]" value="'+cust_po_no+'">'+cust_po_no+'</th>'
						+'<th><input type="hidden" class="form-control" name="apex_sales_part[]" value="'+apex_sales_part+'">'+apex_sales_part+'</th>'
						+'<th><input type="hidden" class="form-control" name="cust_item_no[]" value="'+cust_item_no+'">'+cust_item_no+'</th>'
						+'<th><input type="hidden" class="form-control" name="color[]" value="'+color+'">'+color+'</th>'
						+'<th><input type="hidden" class="form-control" name="po_ref_no[]" value="'+po_ref_no+'">'+po_ref_no+'</th>'
						+'<th><input type="hidden" class="form-control" name="totalqty[]" value="'+totalqty+'">'+totalqty+'</th>'
						+'<th><input type="hidden" class="form-control" name="price[]" value="'+price+'">'+price+'</th>'
						+'<th><input type="hidden" class="form-control" name="value[]" value="'+value+'">'+value+'</th>'
						+'<th><button type="button" class="btn btn-mini rmv"><i class="fa fa-times"></i></button></th>'
						+'</tr>';

						$("#particulars tbody").append(row);

						get_packing_assortment(shop_order_no);

						clear_fields();
						$("#shop_order_no").val("");
					}

			});


			function get_packing_assortment(shop_order_no){

					$.ajax({
							url:"include/fnc_draft_invoice.php",
							data:{token:"get_packing_assort",shop_order_no:shop_order_no},
							success:function(data){
								if(data){
									$("#assortment tbody").append(data);
								}else{
									alert("Assortment not found for shop order "+shop_order_no);
								}
							}
						});
				}
				
				
				$("body").on("click","#check_all",function(){
				
					if($(this).is(':checked')){
						$(".cbx").each(function(i,j){
							$(this).prop( "checked", true );
						})
					}else{
						$(".cbx").each(function(i,j){
							$(this).prop( "checked", false );
						})
					}
			
				})


			$("body").on("click",".rmv",function(){
				var shop_order_no=$(this).closest("tr").find(".shop_order_no").val()
				$(this).closest("tr").remove();

				$("#assortment tr:contains('"+shop_order_no+"')").remove();

				assortment_process();
			})

			function qty_color(){
				$.each(".pl",function(){
					var v=parseFloat($(this).val());
						console.log(v);
					if(parseFloat($(this).val())>0){
						$(this).css("background-color","#CDC");
					}
				})
			}
		
		
			function clear_fields(){
				$("#cust_po_no").val("");
				$("#po_ref_no").val("");
				$("#apex_sales_part").val("");
				$("#totalqty").val("");
				$("#price").val("");
				$("#cust_item_no").val("");
				$("#cust_item_no").val("");
				$("#color").val("");
				$("#value").val("");
			}


			$("body").on("click","#process_assort",function(){
				var so_type="";
				$(".cbx").each(function(i,j){
					var pa_type=$(this).closest("tr").find('input[name="pa_assort_type[]"]').val();
					var so=$(this).closest("tr").find('input[name="pa_shop_order_no[]"]').val();
					if(pa_type.trim()==""){
						
						so_type=so_type+" \n "+so;
					}
				})
				if(so_type==""){
					assortment_process();
				}else{
				alert("Assortment Type is not available for Shop order(s) "+so_type +" \n Without assortment type Packing List can not be generated.");
				}
				

			});



			function assortment_process(){

				var form_data=$("#packing_assort_form :input").serialize();

				$.ajax({
					type:"POST",
					url:"include/fnc_draft_invoice_ajax_request.php",
					data:form_data,
					success:function(data){
						$("#assort_break").html(data);
					}
				})
			}

			$("body").on("change",".pl",function(){
				var total=0;
				for(var i=31;i<49;i++){
					var val=$(this).closest("tr").find('input[name="'+i+'[]"]').val();
					if(val=="")
						val=0;
						val=parseInt(val);
						total=total+val;
						if(val>0){
							$(this).closest("tr").find('input[name="'+i+'[]"]').css("background-color","#ffff00")	;
						}else{
							$(this).closest("tr").find('input[name="'+i+'[]"]').css("background-color","#ffffff")	;
						}
				}
				$(this).closest("tr").find('input[name="total[]"]').val(total);
				
				var ppc=$(this).closest("tr").find('input[name="ppc[]"]').val();
				var ctn=Math.ceil(total/ppc);
				$(this).closest("tr").find('input[name="carton[]"]').val(ctn);
				
				

			});
			
			$('input[name="carton[]"]').each(function(i,j){
			$(this).removeClass("pl");
			})



			$("body").on("click","#packing_list_line_add",function(){
				add_manual_packing_list();
			})


			$("body").on("click",".list_row_remove",function(){
				if(confirm("Do you want to remove this row??")){
				$(this).closest("tr").remove();	
				}
				
			})

			function add_manual_packing_list(){
			
			var row='<tr>'
					+'<td><input  type="text" class="form-control pl" name="pl_assort_type[]" value=""></td>'
					+'<td><input  type="text" class="form-control pl" name="pl_shop_order_no[]" value=""></td>'
					+'<td><input  type="text" class="form-control pl" name="pl_ass_code[]" value=""></td>'
					+'<td><input  type="text" class="form-control pl" name="pl_ass_seq[]" value="0"></td>'
					+'<td><input  type="text" class="form-control pl" name="ppc[]" value="0"></td>'
					+'<td><input  type="text" class="form-control pl" name="carton[]" value="0"></td>';

					for(var k=31;k<49;k++){
						row+='<td><input  type="text" class="form-control pl" name="'+k+'[]" value="0"></td>';
					}

				row+='<td><input  type="text" class="form-control pl" name="total[]" value="0"></td>'
					+'<td class="list_row_remove"><i class="fa fa-times"></i></td></tr>';

				$("#assort_break").append(row);


			}









		});
			
		</script>


<?php
}


function draft_invoice_process_update(){


	include ('admin/connection.php');
		
	$Return = odbc_autocommit ( $conn_db, FALSE );
	if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
		$msg = "Form Already Submitted ";
		message ( $msg );
		return false;
		endif;
	
	$_SESSION ['prevFormID'] = $_POST ['user_from_id'];



	$user_id=$_SESSION["SESS_MEMBER_ID"];
	$entry_date=date("Y-m-d");

	$update_date=date("Y-m-d H:i:s");

	// start tbl_draft_inv_master 

		$di_no=$_POST["di_no"];
		$draft_inv_no=$_POST["draft_inv_no"];
		$cust_code=$_POST["cust_code"];


		$sql_m="UPDATE tbl_draft_inv_master 
				SET 
				cust_code='$cust_code',
				user_id='$user_id',
				update_date='$update_date'

			WHERE di_no='$di_no'";


		odbc_exec($conn_db, $sql_m);

	// End tbl_draft_inv_master



	// Start tbl_draft_inv_particular_dtls

		odbc_exec($conn_db, "DELETE FROM tbl_draft_inv_particular_dtls WHERE  di_no='$di_no'");

	$p_val="";

	foreach ($_POST["p_shop_order_no"] as $key => $value) {
		
		$p_shop_order_no=$_POST["p_shop_order_no"][$key];
		$cust_po_no=$_POST["cust_po_no"][$key];
		$apex_sales_part=$_POST["apex_sales_part"][$key];
		$cust_item_no=$_POST["cust_item_no"][$key];
		$color=$_POST["color"][$key];
		$po_ref_no=$_POST["po_ref_no"][$key];
		$totalqty=$_POST["totalqty"][$key];
		$price=$_POST["price"][$key];
		$value=$_POST["value"][$key];
		
		$p_val.="('$di_no',	'$p_shop_order_no',	'$cust_po_no',	'$apex_sales_part',	'$cust_item_no',	'$color',	'$po_ref_no',	'$totalqty',	'$price',	'$value',	'$user_id',	'$entry_date'),";
	}

	$p_val=rtrim($p_val,",");
	if($p_val!=""){
		$sql_p="INSERT INTO tbl_draft_inv_particular_dtls(di_no,	p_shop_order_no,	cust_po_no,	apex_sales_part,	cust_item_no,	color,	po_ref_no,	totalqty,	price,	value,	user_id,	entry_date) VALUES ".$p_val;

		odbc_exec($conn_db, $sql_p);
	}
	// end tbl_draft_inv_particular_dtls



	// Start tbl_draft_inv_packing_assort

	odbc_exec($conn_db, "DELETE FROM tbl_draft_inv_packing_assort WHERE  di_no='$di_no'");

	$val_pa="";

	foreach ($_POST["pa_shop_order_no"] as $key => $value) {

		$pa_shop_order_no=$_POST["pa_shop_order_no"][$key];
		$pa_order_id=$_POST["pa_order_id"][$key];
		$pa_assort_type=$_POST["pa_assort_type"][$key];
		$pa_ass_seq=$_POST["pa_ass_seq"][$key];

		if(isset($_POST[$pa_order_id.$pa_assort_type.$pa_ass_seq])){
			$val_pa.="('$di_no',	'$pa_shop_order_no',	'$pa_order_id',	'$pa_assort_type',	'$pa_ass_seq'),";		
		}

	}

	$val_pa=rtrim($val_pa,",");

	if($val_pa!=""){
		$sql_pa="INSERT INTO tbl_draft_inv_packing_assort (di_no,	pa_shop_order_no,	pa_order_id,	pa_assort_type,	pa_ass_seq) VALUES ".$val_pa;

		odbc_exec($conn_db, $sql_pa);
	}
	
	// END tbl_draft_inv_packing_assort

	odbc_exec($conn_db, "DELETE FROM tbl_draft_inv_packing_list WHERE  di_no='$di_no'");

	$pl_val="";

	foreach ($_POST["pl_shop_order_no"] as $key => $value) {

		$pl=$_POST["pl_shop_order_no"][$key];
		$pl_assort_type=$_POST["pl_assort_type"][$key];

		$pl_shop_order_no=$_POST["pl_shop_order_no"][$key];
		$pl_ass_code=$_POST["pl_ass_code"][$key];
		$pl_ass_seq=$_POST["pl_ass_seq"][$key];
		$ppc=$_POST["ppc"][$key];
		$carton=$_POST["carton"][$key];
		$pl_31=$_POST["31"][$key];
		$pl_32=$_POST["32"][$key];
		$pl_33=$_POST["33"][$key];
		$pl_34=$_POST["34"][$key];
		$pl_35=$_POST["35"][$key];
		$pl_36=$_POST["36"][$key];
		$pl_37=$_POST["37"][$key];
		$pl_38=$_POST["38"][$key];
		$pl_39=$_POST["39"][$key];
		$pl_40=$_POST["40"][$key];
		$pl_41=$_POST["41"][$key];
		$pl_42=$_POST["42"][$key];
		$pl_43=$_POST["43"][$key];
		$pl_44=$_POST["44"][$key];
		$pl_45=$_POST["45"][$key];
		$pl_46=$_POST["46"][$key];
		$pl_47=$_POST["47"][$key];
		$pl_48=$_POST["48"][$key];
		$total=$_POST["total"][$key];
		

		$pl_val.="('$di_no','$pl_assort_type',	'$pl_shop_order_no',	'$pl_ass_code',	'$pl_ass_seq',	'$ppc',	'$carton',	'$pl_31',	'$pl_32',	'$pl_33',	'$pl_34',	'$pl_35',	'$pl_36',	'$pl_37',	'$pl_38',	'$pl_39',	'$pl_40',	'$pl_41',	'$pl_42',	'$pl_43',	'$pl_44',	'$pl_45',	'$pl_46',	'$pl_47',	'$pl_48','$total',	'$user_id',	'$entry_date'),";

	}

	$pl_val=rtrim($pl_val,",");

	if($pl_val!=""){
 	$pl_sql="INSERT INTO tbl_draft_inv_packing_list(di_no, pl_assort_type,	pl_shop_order_no,	pl_ass_code,	pl_ass_seq,	ppc,	carton,	pl_31,	pl_32,	pl_33,	pl_34,	pl_35,	pl_36,	pl_37,	pl_38,	pl_39,	pl_40,	pl_41,	pl_42,	pl_43,	pl_44,	pl_45,	pl_46,	pl_47,	pl_48,total,	user_id,	entry_date) VALUES ".$pl_val;

	odbc_exec($conn_db, $pl_sql);
	}
	if (! odbc_error ()) {
		odbc_commit ( $conn_db );
		echo '<script language="javascript">alert("Operation Successfully Complete");	</script>';
	} else {
		odbc_rollback ( $conn_db );
		echo '<script language="javascript">alert("Operation Fail");	</script>';
	}
	odbc_close ( $conn_db );

	draft_invoice_search();

}

function draft_invouce_print($di_no){

/* $sql="
 SELECT tbl_draft_inv_master.di_no, tbl_draft_inv_master.remarks, tbl_draft_inv_master.draft_inv_no, tbl_draft_inv_master.notify_1st_party, tbl_draft_inv_master.notify_2nd_party, tbl_draft_inv_master.notify_3rd_party, tbl_draft_inv_master.exp_no, tbl_draft_inv_master.shippers_bank_name_address, tbl_draft_inv_master.invoice_address, tbl_draft_inv_master.master_lc_number, tbl_draft_inv_master.ship_to, tbl_draft_inv_master.invoice_no, tbl_draft_inv_master.export_registration_no, tbl_draft_inv_master.customer_name, tbl_draft_inv_master.contract_no, tbl_draft_inv_master.bl_number, tbl_draft_inv_master.bl_date, tbl_draft_inv_master.exp_date, tbl_draft_inv_master.invoice_date, tbl_draft_inv_master.contract_date, tbl_draft_inv_master.lc_number_date_value_bank, tbl_draft_inv_master.export_registration_date, tbl_draft_inv_master.carriervessel, tbl_draft_inv_master.on_account_and_risk_of, tbl_draft_inv_master.total_amount, tbl_Carton_Dimension.CUST_CODE
 FROM   {oj tbl_draft_inv_master tbl_draft_inv_master LEFT OUTER JOIN
 (select distinct cust_code from tbl_Carton_Dimension)  tbl_Carton_Dimension ON tbl_draft_inv_master.cust_code=tbl_Carton_Dimension.CUST_CODE}
 WHERE tbl_draft_inv_master.di_no=$di_no
 ORDER BY tbl_draft_inv_master.di_no
";*/

$sql=" SELECT tbl_draft_inv_master.di_no, tbl_draft_inv_master.remarks, tbl_draft_inv_master.draft_inv_no, tbl_draft_inv_master.notify_1st_party, tbl_draft_inv_master.notify_2nd_party, tbl_draft_inv_master.notify_3rd_party, tbl_draft_inv_master.exp_no, tbl_draft_inv_master.shippers_bank_name_address, tbl_draft_inv_master.invoice_address, tbl_draft_inv_master.master_lc_number, tbl_draft_inv_master.invoice_no, tbl_draft_inv_master.export_registration_no, tbl_draft_inv_master.contract_no, tbl_draft_inv_master.bl_number, tbl_draft_inv_master.bl_date, tbl_draft_inv_master.exp_date, tbl_draft_inv_master.invoice_date, tbl_draft_inv_master.contract_date, tbl_draft_inv_master.lc_number_date_value_bank, tbl_draft_inv_master.export_registration_date, tbl_draft_inv_master.carriervessel, tbl_draft_inv_master.on_account_and_risk_of, tbl_Carton_Dimension.CUST_CODE, tbl_draft_inv_master.gross_total, tbl_draft_inv_master.net_total, tbl_draft_inv_master.port_of_loading_from, tbl_draft_inv_master.port_of_destination_to, tbl_draft_inv_master.total_pairs, tbl_draft_inv_master.ncd, tbl_draft_inv_master.currency, tbl_draft_inv_master.commodity_declaration, tbl_draft_inv_master.shipping_marks, tbl_draft_inv_master.vat_no, tbl_draft_inv_master.REA_no
 FROM   {oj tbl_draft_inv_master tbl_draft_inv_master LEFT OUTER JOIN tbl_Carton_Dimension tbl_Carton_Dimension ON tbl_draft_inv_master.cust_code=tbl_Carton_Dimension.CUST_CODE}
 WHERE tbl_draft_inv_master.di_no=$di_no
 ORDER BY tbl_draft_inv_master.di_no";

                        $title = getcwd();

                        $filename = 'draft_invoice';
                        $daterange="";
$t="(select  p.*, o.shoe_box_size, (select distinct mis from tbl_Carton_Dimension where mis=o.shoe_box_size) mis  from
 dbo.tbl_draft_inv_particular_dtls p
 left outer join tbl_order o on o.shop_order_no=p.p_shop_order_no
 where di_no=$di_no) x ";
if(SeekRecord($t," mis is null")==true){
	$daterange="MIS does not match. Please check.";
}


    crystalreport($filename, $sql, $title, $daterange,"","show");

}


function release_di_to_ob(){

	include "admin/connection.php";

	$di_no=$_POST["di_no"];


	$Return = odbc_autocommit ( $conn_db, FALSE );
	if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
		$msg = "Form Already Submitted ";
		message ( $msg );
		return false;
		endif;
	
	$_SESSION ['prevFormID'] = $_POST ['user_from_id'];

	$user_id=$_SESSION["SESS_MEMBER_ID"];

	$update_date=date("Y-m-d H:i:s");

	$sql="UPDATE tbl_draft_inv_master SET status='RELEASED', update_date='$update_date' WHERE di_no=$di_no ";
	odbc_exec($conn_db, $sql);

		di_release_email($conn_db, $di_no);
	if (! odbc_error ()) {
		echo '<script language="javascript">alert("Operation Successfully Complete");	</script>';


		odbc_commit ( $conn_db );
	} else {
		odbc_rollback ( $conn_db );
		echo '<script language="javascript">alert("Operation Fail");	</script>';
	}
	odbc_close ( $conn_db );

	draft_invoice_search();

}


function di_release_email($conn_db, $di_no){

	  $sql = "SELECT[sl]
      ,[user_id]
      ,[user_name]
      ,[user_pass]
      ,[user_email]
      ,[user_level]
      ,[user_area]
  FROM [tbl_user]
  WHERE user_area in('OM','Commercial')
  AND isnull(user_email,'')<>''
";

						$rs = odbc_exec($conn_db, $sql);
						//$cc_to[]='';
						if (!$rs) {
						exit("Error in SQL" . $rs);
						}

						while (odbc_fetch_row($rs)) {
						$r_email = odbc_result($rs, "user_email");
						$c = $r_email;
						$cc_to[] = $c;
						}

						$cc = implode(", ", $cc_to);

						$subject="Draft Invoice Relese from PP";


						$to = $_SESSION['SESS_EMAIL'];
						//$to="abid06@gmail.com";
						$to_name = $_SESSION['SESS_NAME'];

						$draft_inv_no = ReturnFieldValue("tbl_draft_inv_master", "di_no=$di_no", "draft_inv_no");

						$change_no = 0;
						$table_data = '';

		echo				$email_message = 'Dear Outbound Team,<br/><br/>
						User ' . $to_name . ' just <strong>RELEASED</strong> draft invoice no: <strong>' . $draft_inv_no . '</strong>.<br/>';




						                             /* Store email */

						$e_code = uniqid($_SESSION['SESS_MEMBER_ID']);
						$user_id = $_SESSION['SESS_MEMBER_ID'];

						$d_time = date('Y-m-d H:i:s');

						$SQL = "INSERT INTO [tbl_email]
						([e_from]
						,[e_sub]
						,[e_body]
						,[e_code]
						,[entry_date])
						VALUES
						('$to'
						,'$subject'
						,'$email_message'
						,'$e_code'
						,'$d_time')";

						odbc_exec($conn_db, $SQL);

						$sql = "SELECT[sl]
						,[user_id]
						,[user_name]
						,[user_pass]
						,[user_email]
						,[user_level]
						,[user_area]
						FROM [tbl_user]
						WHERE user_area in('OM','MRP Admin','MRP User')
						AND user_email is not null ";

						$rs = odbc_exec($conn_db, $sql);

						$value = "(
						'$e_code'
						,'$to'
						,'$user_id'
						,1
						,'$d_time'),";

						while (odbc_fetch_row($rs)) {
						$e_user_id = odbc_result($rs, 'user_id');
						$e_user_email = odbc_result($rs, 'user_email');

						$value.=" (
						'$e_code'
						,'$e_user_email'
						,'$e_user_id'
						,1
						,'$d_time'),";
						}
						$value = rtrim($value, ",");

						$Query = "INSERT INTO [tbl_email_status]
						([e_code]
						,[e_receiver]
						,[e_receiver_id]
						,[e_status]
						,[e_update])
						VALUES
						$value
						";

                        odbc_exec($conn_db, $Query);



	}



	function carton_measurement_list(){



	include "admin/connection.php";

	$sql=" SELECT * FROM tbl_Carton_Dimension ";
	$r=odbc_exec($conn_db, $sql);
	?>
	<div class="sidebar">
			<ul>
				<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				
				<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
				<div id="load" class="table-responsive"></div>
			</ul>
		</div>
		
		<div class="main-area">
			<div class="table-content">
				<div class="headerbar">
					<h4>Carton Measurement</h4>
				</div>
				<div class="container">
					<div class="row">
						<div class="col-md-12">
							<form method="post" action="home_com.php">
								<input type="hidden" name="sql" value="draft_invoice_search_submit">
									
								<div class="widget">
									<div class="widget-title">
										Carton Measurement List
									</div>
									<div class="padded">
										<?php 

										echo odbc_result_all($r,'class="table table-bordered table-condensed table-datatable" id="datatable-1"' );
										?>
									</div>
								</div>
								
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
<?php

	}

	function shoe_box_size_search(){
		?>

		<div class="sidebar">
			<ul>
				<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				
				<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
				<div id="load" class="table-responsive"></div>
			</ul>
		</div>
		
		<div class="main-area">
			<div class="table-content">
				<div class="headerbar">
					<h4>Shoe Box Size Update</h4>
				</div>
				<div class="container">
					<div class="row">
						<div class="col-md-2">
							<form method="post" action="home_com.php">
								<input type="hidden" name="sql" value="shoe_box_size_search_submit">
									
								<div class="widget">
									<div class="widget-title">
										Search Shop Order
									</div>
									<div class="padded">
										<input type="text" class="form-control" name="shop_order_no">
									</div>
									<div class="panel-footer">
										<button type="submit">Search</button>
									</div>

								</div>
								
							</form>
						</div>
						<div class="col-md-10">
							<form method="post" action="home_com.php">
								<input type="hidden" name="sql" value="draft_invoice_search_submit">
									
								<div class="widget">
									<div class="widget-title">
										Shop Order Details
									</div>
									<div class="padded">
										
									</div>
								</div>
								
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php
	}


	function shoe_box_size_search_submit(){

		include "admin/connection.php";
		$user_id=$_SESSION["SESS_MEMBER_ID"];

		$shop_order_no=$_POST["shop_order_no"];

		$sql="SELECT * FROM tbl_order WHERE shop_order_no='$shop_order_no'";

		$r=odbc_exec($conn_db,$sql);


		?>

		<div class="sidebar">
			<ul>
				<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				
				<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
				<div id="load" class="table-responsive"></div>
			</ul>
		</div>
		
		<div class="main-area">
			<div class="table-content">
				<div class="headerbar">
					<h4>Shoe Box Size Update</h4>
				</div>
				<div class="container">
					<div class="row">
						<div class="col-md-2">
							<form method="post" action="home_com.php">
								<input type="hidden" name="sql" value="shoe_box_size_search_submit">
									
								<div class="widget">
									<div class="widget-title">
										Search Shop Order
									</div>
									<div class="padded">
										<input type="text" class="form-control" name="shop_order_no" value="<?php echo odbc_result($r,"shop_order_no");?>">
									</div>
									<div class="panel-footer">
										<button type="submit">Search</button>
									</div>

								</div>
								
							</form>
						</div>
						<div class="col-md-10">
							
								<div class="widget">
									<div class="widget-title">
										Shop Order [<?php echo odbc_result($r,"shop_order_no");?>] Details
									</div>
									<div class="padded">
										<div class="row">
											<div class="col-md-8">
												<table class="table table-bordered table-condensed">
													<tr><th>Order ID</th><td><?php echo odbc_result($r,"order_id");?></td></tr>
													<tr><th>Customer</th><td><?php echo odbc_result($r,"cust_name");?></td></tr>
													<tr><th>Apex Sales Part</th><td><?php echo odbc_result($r,"apex_sales_part");?></td></tr>
													<tr><th>Last</th><td><?php echo odbc_result($r,"last");?></td></tr>
													<tr><th>Customer Article</th><td><?php echo odbc_result($r,"cust_item_no");?></td></tr>
													<tr><th>PO No</th><td><?php echo odbc_result($r,"cust_po_no");?></td></tr>
													<tr><th>CD Date</th><td><?php echo date("Y-m-d",strtotime(odbc_result($r,"cd_date")));?></td></tr>
													<tr><th>Order Quantity</th><td><?php echo odbc_result($r,"totalqty");?></td></tr>
												
												</table>
												
										</div>
										<div class="col-md-4">
											<div class="panel panel-default">
												<form method="post" action="home_com.php">
												<input type="hidden" name="sql" value="shoe_box_size_update_submit">
												<input type="hidden" name="order_id" value="<?php echo odbc_result($r,"order_id");?>">
									
												<div class="panel-heading">
													Shoe Box Size
												</div>
												<div class="panel-body">
													<select class="form-control" name="shoe_box_size">
														<option  disabled="disabled" selected style="color:#ccc; font-size:14px;" value="<?php echo odbc_result($r,"shoe_box_size");?>"><?php echo odbc_result($r,"shoe_box_size");?></option>

														<?php
															$qry="SELECT distinct MIS FROM tbl_Carton_Dimension";
															$d=odbc_exec($conn_db, $qry);

															while (odbc_fetch_row($d)) {
																echo '<option value="'.odbc_result($d, "MIS").'">'.odbc_result($d, "MIS").'</option>';
															}

														?>
													</select>
												</div>
												<div class="panel-footer">
													<button type="submit" class="btn">Update</button>
												</div>
												</form>
											</div>
										</div>
										
									</div>
								</div>
								
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php
	}

	function  shoe_box_size_update_submit(){
		include "admin/connection.php";
		$user_id=$_SESSION["SESS_MEMBER_ID"];
		$update_date=date("Y-m-d H:i:s");

		$order_id=$_POST["order_id"];
		$shoe_box_size=$_POST["shoe_box_size"];

		$q="UPDATE tbl_order SET shoe_box_size='$shoe_box_size', update_by='$user_id $update_date' WHERE order_id=$order_id";
		odbc_exec($conn_db, $q);

	
		$q="UPDATE tbl_released_order_om SET shoe_box_size='$shoe_box_size', update_by='$user_id $update_date' WHERE order_id=$order_id";
		odbc_exec($conn_db, $q);

		message("Shoe Box Updated Successfully");

		shoe_box_size_search();
			
	}
	
	
	
	function carton_measurement_entry(){
		?>


		<div class="sidebar">
			<ul>
				<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				
				<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
				<div id="load" class="table-responsive"></div>
			</ul>
		</div>
		
		<div class="main-area">
			<div class="table-content">
				<div class="headerbar">
					<h4>Carton Measurement Entry</h4>
				</div>
				<div class="container">
					<form method="post" action="home_com.php">

						 <input type="hidden" name="sql" value="carton_measurement_entry_submit">
        				<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />


					<div class="row">
						
						<div class="col-md-6">
							<div class="row widget">
								<div class="col-md-12">
									<label>CUSTOMER</label>
									<select name="CUST_CODE" class="form-control">
										<option value="ALL">ALL</option>
									</select>
								</div>
							</div>
							<div class="row widget">
								<div class="col-md-6">
									<label>MIS</label>
										<input type="text" class="form-control" required="required" name="MIS">
								</div>
								<div class="col-md-6">
								<label>PAIR PER CARTON</label>
								<input type="text" class="form-control"  required="required" name="PAIR_PR_CTN"></td>
								</div>
								</div>
							<div class="row widget">
								<div class="col-md-3">
								<label>LENGTH</label>
									<input type="text" class="form-control" required="required" name="LENGTH">
								</div>
								<div class="col-md-3">
									<label>WIDTH</label>
									<input type="text" class="form-control" required="required" name="WIDTH">
								</div>
								<div class="col-md-3">
									<label>HIGHT</label>
									<input type="text" class="form-control" required="required" name="HIGHT">
								</div>
								<div class="col-md-3">									
									<label>UOM</label>
										<input type="text" class="form-control" required="required" name="UOM">
								</div>
								</div>
							<div class="row widget">
								<div class="col-md-4">
								
									<label>SIZE FROM</label>
									<input type="text" class="form-control" name="SIZE_FROM">

								</div>
								<div class="col-md-4">
									<label>SIZE TO</label>
									<input type="text" class="form-control" name="SIZE_TO">
								</div>
								<div class="col-md-4">
									<label>CARTON WEIGHT</label>
									<input type="text" class="form-control"  required="required" name="CARTON_WEIGHT">

								</div>
							</div>

							<div class="row widget">
								<div class="col-md-4">
									<button type="submit" class="btn">Save</button>
								</div>
							</div>
						</div>
					</div>
					
					</form>
				</div>
			</div>


		<?php
	}

	function carton_measurement_entry_submit(){

		include('admin/connection.php');

        $user_id = $_SESSION['SESS_MEMBER_ID'];

        if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
            $msg = "Form Already Submitted ";
            message($msg);
            return false;
        endif;

        $_SESSION['prevFormID'] = $_POST['user_from_id'];

        $Return = odbc_autocommit($conn_db, FALSE);

		$CUST_CODE=$_POST["CUST_CODE"];
		$MIS=$_POST["MIS"];
		$PAIR_PR_CTN=$_POST["PAIR_PR_CTN"];
		$LENGTH=$_POST["LENGTH"];
		$WIDTH=$_POST["WIDTH"];
		$HIGHT=$_POST["HIGHT"];
		$UOM=$_POST["UOM"];
		$SIZE_FROM=trim($_POST["SIZE_FROM"]);
		$SIZE_TO=trim($_POST["SIZE_TO"]);
		$CARTON_WEIGHT=$_POST["CARTON_WEIGHT"];

		if($CUST_CODE=="ALL"){
			$CUST_CODE="NULL";
			$CLIENT="'ALL'";
		}else{

			$CLIENT=ReturnFieldValue("tbl_customer","cust_code='$CUST_CODE'","cust_name");
			$CLIENT="'".$CLIENT."'";
		}

		if($SIZE_FROM=="")
			$SIZE_FROM="NULL";

		if($SIZE_TO=="")
			$SIZE_TO="NULL";

		if(SeekRecord("tbl_Carton_Dimension","CLIENT=$CLIENT AND MIS='$MIS' AND PAIR_PR_CTN=$PAIR_PR_CTN")==false){

		
	$sql="INSERT INTO [tbl_Carton_Dimension]
           ([CUST_CODE]
           ,[CLIENT]
           ,[MIS]
           ,[PAIR_PR_CTN]
           ,[LENGTH]
           ,[WIDTH]
           ,[HIGHT]
           ,[UOM]
           ,[SIZE_FROM]
           ,[SIZE_TO]
           ,[CARTON_WEIGHT])
     VALUES
           ($CUST_CODE,$CLIENT,'$MIS',$PAIR_PR_CTN,$LENGTH,$WIDTH,$HIGHT,'$UOM',$SIZE_FROM,$SIZE_TO,$CARTON_WEIGHT)";


           odbc_exec($conn_db, $sql);

        if (!odbc_error()) {

            odbc_commit($conn_db);
            echo '<script language="javascript">	alert("MIS ' . $MIS . ' Save Successfully");	</script>';
        } else {
            odbc_rollback($conn_db);
        }

    }else{
    	  echo '<script language="javascript">	alert("MIS ' . $MIS . ' already exists with same Pair per Carton");	</script>';
    }


        odbc_close($conn_db);


	}