<?php

if(isset($_GET["token"]) && $_GET["token"]=="RM_PR_VALIDATION_BAK"){

	//echo rand(0,0);
	//exit;

	include "../admin/connOracle.php";

	print_r($_GET);

	$PR_NO=$_GET["PR_NO"];
	$LINE_NO=$_GET["LINE_NO"];
	$RELEASE_NO=$_GET["RELEASE_NO"];
	$CONTRACT=$_GET["CONTRACT"];
	$PART_NO=$_GET["PART_NO"];


	$sql = 'BEGIN SP_RM_PR_VALIDATION( :PR_NO,:LINE_NO, :RELEASE_NO, :CONTRACT, :PART_NO, :Cur_Out); END;';
        
		
	$curs = oci_new_cursor($Oconn);
	$stid = oci_parse($Oconn, $sql);
	oci_bind_by_name($stid, ":Cur_Out", $curs, -1, OCI_B_CURSOR);

	oci_bind_by_name($stid, ':PR_NO', $PR_NO, 32);
	oci_bind_by_name($stid, ':LINE_NO', $LINE_NO, 32);
	oci_bind_by_name($stid, ':RELEASE_NO', $RELEASE_NO, 32);
	oci_bind_by_name($stid, ':CONTRACT', $CONTRACT, 32);
	oci_bind_by_name($stid, ':PART_NO', $PART_NO, 32);
	
	oci_execute($stid);
	oci_execute($curs);  // Execute the REF CURSOR like a normal statement id
	
	$row = oci_fetch_array($curs, OCI_ASSOC + OCI_RETURN_LOBS + OCI_RETURN_NULLS);
	print_r($curs);
	
	 echo $row['RESULT'];

	//echo rand(0,1);

	oci_free_statement($stid);
	oci_free_statement($curs);
	oci_close($Oconn);
        
	exit;
}


if(isset($_GET["token"]) && $_GET["token"]=="RM_PR_VALIDATION"){


	include "../admin/connOracle.php";

	//print_r($_GET);

	$PR_NO=$_GET["PR_NO"];
	$LINE_NO=$_GET["LINE_NO"];
	$RELEASE_NO=$_GET["RELEASE_NO"];
	$CONTRACT=$_GET["CONTRACT"];
	$PART_NO=$_GET["PART_NO"];


	$sql = " SELECT  COUNT(REQUISITION_NO) RESULT from ifsapp.PURCHASE_REQ_LINE_ALL@prod prl
	where 
			REQUISITION_NO='$PR_NO'
			and LINE_NO='$LINE_NO'
			and RELEASE_NO='$RELEASE_NO'
			and CONTRACT='$CONTRACT'
			AND PART_NO='$PART_NO'";
        
		
	$curs = oci_new_cursor($Oconn);
	$stid = oci_parse($Oconn, $sql);
	
	oci_execute($stid);
	
	$row = oci_fetch_array($stid, OCI_ASSOC + OCI_RETURN_LOBS + OCI_RETURN_NULLS);
	
	 echo $row['RESULT'];

	//echo rand(0,1);

	oci_free_statement($stid);
	oci_close($Oconn);
        
	exit;
}

if(isset($_GET["token"])&& $_GET["token"]=="get_batch_list"){

	include "../admin/connOracle.php";

	$season=$_GET["season"];
	$season_year=$_GET["season_year"];
	$s=$season.$season_year;

	
	$query="SELECT distinct BATCH_NO FROM ifsapp.SHOP_MATERIAL_ORDER_SUBMIT WHERE SEASON='".$s."' order by BATCH_NO desc";

	$stid = oci_parse($Oconn, $query);
    $x    = oci_execute($stid);
    $arr  = array();
    $x    = 0;
    
    while ($row = oci_fetch_array($stid, OCI_ASSOC + OCI_RETURN_NULLS)) {
        $x++;

		$arr[]=$row['BATCH_NO'];
        
	}

	echo	json_encode($arr);

	oci_free_statement($stid);

	oci_close($Oconn);

	exit;
}

function RM_PUSH_SHOP_MATERIAL_ALLOC() {
	?>

	<div class="sidebar">
        <ul>
            <li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
            <li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>

        </ul>
    </div>

    <div class="main-area">
        <div class="table-content">
            <div class="headerbar">
                <div style="padding:1px;">
                    <h4>RM PUSH SHOP MATERIAL ALLOC</h4>
                </div>
            </div>
			<div class="container">
            <div class="row">
                <div class="col-md-3 widget">
                	<form method="POST" action="home_jobcard.php" id="RM_PUSH_SHOP_MATERIAL_ALLOC_FORM">
                		<input type="hidden" name="sql" value="RM_PUSH_SHOP_MATERIAL_ALLOC_SUBMIT">
						<input type="hidden" name="form_action" id="form_action" value="save">
						<div class="padded">
							<table>
								<tr>
									<th>Site</th>
									<td>
										<select name="strSite" class="form-control">
											<option value="UNIT1">UNIT 1</option>
										</select>
									</td>
								</tr>

								<tr>
									<th>Season</th>
									<td>
										<select class="input-mini" name="season" id="season">
											<option>SS</option>
											<option>AW</option>
										</select>
										
										<select class="input-mini" name="season_year" id="season_year" required="required">
											<option></option>
											<?php
											for($ord_season_year=date("y")+1;$ord_season_year>14;$ord_season_year--){
												echo '<option value="' . $ord_season_year . '">' . $ord_season_year . '</option>';
											}
											?>
										</select>
									</td>
								</tr>
								
								<!-- <tr>
									<th>SO Date From</th>
									<td>
										<input type="text" name="strFromDate" class="form-control datepicker" data-date-format="mm/dd/yyyy" required="required">
									</td>
								</tr>
								<tr>
									<th>SO Date To</th>
									<td>
										<input type="text" name="strToDate" class="form-control  datepicker" data-date-format="mm/dd/yyyy" required="required">
									</td>
								</tr>
								 -->

							</table>

						</div>
						<div class="panel-footer">
						<div class="row">
							<div class="col-md-4">
								<button type="submit" class="btn btn-primary po_so_int" id="save">Pull & Process</button>
							</div>
							<div class="col-md-8 text-right">
							
								<input type="radio" name="report_for" value="Pulled"/>Pulled
								<input type="radio" name="report_for" value="Processed" checked />Process
							
								<button type="button" class="btn btn-success po_so_int" id="show" >Show</button>
							
							</div>
							</div>
						</div>
						
            		</form>
        		</div>
      

	<script>
          $("document").ready(function(){

          		$(".po_so_int").on("click",function(){
				
					var id=$(this).attr("id");
					console.log(id);
				if(id=="save"){
					$("#form_action").val("save");
					
				}else if(id=='show'){
					$("#form_action").val("show");
				}


				$("#RM_PUSH_SHOP_MATERIAL_ALLOC_FORM").submit();
		});
	})
</script>


	<?php
}

function RM_PUSH_SHOP_MATERIAL_ALLOC_SUBMIT() {

	include("admin/connOracle.php");


	$strFromDate = date("m/d/Y");
	$strToDate = date("m/d/Y");

	// $strFromDate = date("m/d/Y", strtotime($_POST["strFromDate"]));
	// $strToDate = date("m/d/Y", strtotime($_POST["strToDate"]));


	$season = $_POST["season"];
	$season_year = $_POST["season_year"];
	$strSeason = $season . $season_year;

	$strSite = $_POST["strSite"];
	$strBatch = date("Ymdhis");

	$action = $_POST["form_action"];


	if($action=="save"){


		$query=" SELECT  count(sma.ORDER_NO) SO_COUNT
		from 
		ifsapp.SHOP_MATERIAL_ALLOC_UIV_cfv@prod sma, ifsapp.SHOP_ORD@prod so
		where 
		so.contract=sma.contract
		and so.order_no=sma.order_no
		and so.release_no= sma.release_no
		and so.sequence_no=sma.sequence_no
		and SOSTATE not in ('Cancelled', 'Parked')
		and so.ORDER_NO like '%'||'$strSeason'||'%'
		and to_number(sma.OBJVERSION) > (select nvl(max(to_number(OBJVERSION)),0) from SHOP_MATERIAL_ALLOC_UIV_RAW)
		and so.contract='$strSite'";

		$stid = oci_parse($Oconn, $query);
		$x    = oci_execute($stid);
		$arr  = array();
		$x    = 0;


		$row = oci_fetch_array($stid, OCI_ASSOC + OCI_RETURN_NULLS);
			
		$SO_COUNT=$row['SO_COUNT'];

		if($SO_COUNT==0){
			
	?>
	<script>
		alert("New record not found");
	</script>
	<?php
		return;
		}else{
	
			



	$sql = 'BEGIN ifsapp.SP_RM_PUSH_SHOP_MATERIAL_ALLOC(:strFromDate,:strToDate,:strSeason,:strSite,:strBatch); END;';

	$stmt = oci_parse($Oconn, $sql);

	//  Bind the input parameter
	oci_bind_by_name($stmt, ':strFromDate', $strFromDate, 32);
	oci_bind_by_name($stmt, ':strToDate', $strToDate, 32);
	oci_bind_by_name($stmt, ':strSeason', $strSeason, 32);
	oci_bind_by_name($stmt, ':strSite', $strSite, 32);
	oci_bind_by_name($stmt, ':strBatch', $strBatch, 32);

	// Assign a value to the input
	// $strFromDate = $strFromDate;
	// $strToDate = $strToDate;
	// $strSeason = $strSeason;
	// $strSeason = $strSeason;
	// $strSeason = $strSeason;

	$strFromDate = date("m/d/Y");
	$strToDate = date("m/d/Y");
	$season = $_POST["season"];
	$season_year = $_POST["season_year"];
	$strSeason = $season . $season_year;

	$strSite = $_POST["strSite"];
	$strBatch = date("Ymdhis");



	$x = oci_execute($stmt);
	oci_commit($Oconn);

	// Material Procss


	$sql2 = 'BEGIN ifsapp.SP_RM_GENERATE_ORDER(:strSite,:strBatch,:strSeason); END;';

	$stmt = oci_parse($Oconn, $sql2);

	//  Bind the input parameter
	oci_bind_by_name($stmt, ':strSite', $strSite, 32);
	oci_bind_by_name($stmt, ':strBatch', $strBatch, 32);
	oci_bind_by_name($stmt, ':strSeason', $strSeason, 32);
	       

	$y = oci_execute($stmt);
	oci_commit($Oconn);

	

	//step 1: push to custom window

	$P_BATCH_NO=$strBatch;
	
	$sql3 = 'BEGIN ifsapp.SP_RM_PUSH_SO_MAT_ALLOC_IFS(:P_BATCH_NO); END;';

	$stmt3 = oci_parse($Oconn, $sql3);

	//  Bind the input parameter
	oci_bind_by_name($stmt3, ':P_BATCH_NO', $strBatch, 32);

	$y = oci_execute($stmt3);
	oci_commit($Oconn);



	oci_close($Oconn);


	?>
	<script>
		alert("Data Save successfully");
	</script>
	<?php
		}
	}else if($action=="show"){

		print_r($_POST["report_for"]);

		echo '
		<div class="col-md-9  widget">
		<div class="widget-title">
		


		</div>
		<div class="padded table-responsive">
		<table class="table table-bordered table-condensed" id="datatable-3">';

		if($_POST["report_for"]=="Pulled"){

		$query="SELECT BATCH_NO, CONTRACT, ORDER_NO, 
		RELEASE_NO, SEQUENCE_NO, LINE_ITEM_NO, 
		SO_PART_NO, PART_NO, PART_DESC, 
		UOM, QTY_PER_ASSEMBLY, QTY_REQUIRED, 
		QTY_REMAIN_TO_ISSUE, QTY_ISSUED, STOCK_QTY, 
		INFO1, INFO_DESC, FREEZING_MONTH, 
		LAST_CODE, LAST_NAME, CUSTOMER_CODE, 
		CUSTOMER_NAME, ORDER_QTY, SOSTATE, 
		OP_NO, OP_DESC, WANTED_DELIVERY_DATE, 
		DATE_REQUIRED, OBJVERSION, SO_CREATE_DATE, 
		CLOSE_DATE, ENTRY_DATE FROM ifsapp.SHOP_MATERIAL_ALLOC_UIV_RAW WHERE CONTRACT='$strSite' AND ORDER_NO like '%$strSeason%' ";

		$stid = oci_parse($Oconn, $query);
		$x    = oci_execute($stid);
		$arr  = array();
		$x    = 0;

		$table='
		<thead>
			<tr><th>BATCH NO</th>
			<th> CONTRACT</th>
			<th> ORDER NO</th>
			<th> RELEASE NO</th>
			<th> SEQUENCE NO</th>
			<th> LINE ITEM NO</th>
			<th> SO PART NO</th>
			<th> PART NO</th>
			<th> PART DESC</th>
			<th> UOM</th>
			<th> QTY PER ASSEMBLY</th>
			<th> QTY REQUIRED</th>
			<th> QTY REMAIN TO ISSUE</th>
			<th> QTY ISSUED</th>
			<th> STOCK QTY</th>
			<th> INFO1</th>
			<th> INFO DESC</th>
			<th> FREEZING MONTH</th>
			<th>LAST CODE</th>
			<th> LAST NAME</th>
			<th> CUSTOMER CODE</th>
			<th>CUSTOMER NAME</th>
			<th> ORDER QTY</th>
			<th> SOSTATE</th>
			<th>OP NO</th>
			<th> OP DESC</th>
			<th> WANTED DELIVERY DATE</th>
			<th>DATE REQUIRED</th>
			<th> OBJVERSION</th>
			<th> SO CREATE DATE</th>
			<th>CLOSE DATE</th>
			<th> ENTRY DATE</th>			
			</tr>
			</thead>
			<tbody>
		';

		while ($row = oci_fetch_array($stid, OCI_ASSOC + OCI_RETURN_NULLS)) {
			$x++;
			
				
			$table.='<tr>'
				.'<td>'.$row['BATCH_NO'].'</td>'
				.'<td>'.$row['CONTRACT'].'</td>'
				.'<td>'.$row['ORDER_NO'].'</td>'
				.'<td>'.$row['RELEASE_NO'].'</td>'
				.'<td>'.$row['SEQUENCE_NO'].'</td>'
				.'<td>'.$row['LINE_ITEM_NO'].'</td>'
				.'<td>'.$row['SO_PART_NO'].'</td>'
				.'<td>'.$row['PART_NO'].'</td>'
				.'<td>'.$row['PART_DESC'].'</td>'
				.'<td>'.$row['UOM'].'</td>'
				.'<td>'.$row['QTY_PER_ASSEMBLY'].'</td>'
				.'<td>'.$row['QTY_REQUIRED'].'</td>'
				.'<td>'.$row['QTY_REMAIN_TO_ISSUE'].'</td>'
				.'<td>'.$row['QTY_ISSUED'].'</td>'
				.'<td>'.$row['STOCK_QTY'].'</td>'
				.'<td>'.$row['INFO1'].'</td>'
				.'<td>'.$row['INFO_DESC'].'</td>'
				.'<td>'.$row['FREEZING_MONTH'].'</td>'
				.'<td>'.$row['LAST_CODE'].'</td>'
				.'<td>'.$row['LAST_NAME'].'</td>'
				.'<td>'.$row['CUSTOMER_CODE'].'</td>'
				.'<td>'.$row['CUSTOMER_NAME'].'</td>'
				.'<td>'.$row['ORDER_QTY'].'</td>'
				.'<td>'.$row['SOSTATE'].'</td>'
				.'<td>'.$row['OP_NO'].'</td>'
				.'<td>'.$row['OP_DESC'].'</td>'
				.'<td>'.$row['WANTED_DELIVERY_DATE'].'</td>'
				.'<td>'.$row['DATE_REQUIRED'].'</td>'
				.'<td>'.$row['OBJVERSION'].'</td>'
				.'<td>'.$row['SO_CREATE_DATE'].'</td>'
				.'<td>'.$row['CLOSE_DATE'].'</td>'
				.'<td>'.$row['ENTRY_DATE'].'</td>'
				.'</tr>';
			
		}
		echo		$table.='</tbody></table>';

		?>

		<script>
		$("document").ready(function(){
			
			document.title="Shop Order Material";
		})
		</script>

		<?php
		}else{
			$q=" SELECT * FROM ifsapp.SHOP_MATERIAL_ORDER_SUBMIT";
				
			$stid = oci_parse($Oconn, $q);
			$x    = oci_execute($stid);
			$arr  = array();
			$x    = 0;

			$table="";
		while ($row = oci_fetch_array($stid, OCI_ASSOC + OCI_RETURN_NULLS)) {
			$x++;
			$allKeys = array_keys($row);
			if($x==1){
				$table.="<thead><tr>";
				
				for($i=0; $i<count($allKeys);$i++){
					$table.='<th>'.$allKeys[$i].'</th>';
				}
				$table.="</tr></thead><tbody>";
			}else{

				$table.='<tr>';
				for($i=0; $i<count($allKeys);$i++){
					$field=$allKeys[$i];
					$table.='<th>'.$row[$field].'</th>';
				}
				$table.='</tr>';
			}
		}

	echo	$table.="</tbody></table>";
		
	?>

	<script>
	$("document").ready(function(){
		
		document.title="Shop Order Material";
	})
	</script>

	<?php

		}
		echo '</div>
		</div>
		</div>
		</div>
		</div>';
		}
}



//download material

function batch_wise_shop_order_material_download(){
?>

<div class="sidebar">
	<ul>
		<li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>

	</ul>
</div>

<div class="main-area">
	<div class="table-content">
		<div class="headerbar">
			<div style="padding:1px;">
				<h4>Batch wise Shop Order Material Download</h4>
			</div>
		</div>
		<div class="container">
		<div class="row">
			<div class="col-md-3 widget">
				<form method="POST" action="home_jobcard.php" id="RM_PUSH_SHOP_MATERIAL_ALLOC_FORM">
					<input type="hidden" name="sql" value="batch_wise_shop_order_material_download_submit">
					<input type="hidden" name="form_action" id="form_action" value="save">
					<div class="padded">
						<table>
							<tr>
								<th>Site</th>
								<td>
									<select name="strSite" class="form-control">
										<option value="UNIT1">UNIT 1</option>
									</select>
								</td>
							</tr>

							<tr>
								<th>Season</th>
								<td>
									<select class="input-mini season" name="season" id="season" >
										<option>SS</option>
										<option>AW</option>
									</select>
									
									<select class="input-mini season" name="season_year" id="season_year" required="required">
										<option></option>
										<?php
										for($ord_season_year=date("y")+1;$ord_season_year>14;$ord_season_year--){
											echo '<option value="' . $ord_season_year . '">' . $ord_season_year . '</option>';
										}
										?>
									</select
								</td>
							</tr>
							

							<tr>
								<th>Batch No</th>
								<td>
									<select class="input-small" name="batch_no" id="batch_no">
										
									</select>
								</td>
							</tr>

						</table>

					</div>
					<div class="panel-footer">
							<button type="submit" class="btn btn-success">Process</button>
					</div>
					
				</form>
			</div>


  

			<script>
				$("document").ready(function(){

					$("body").on("change",".season",function(){
						
						var season=$("#season").val();
						var season_year=$("#season_year").val();
						var $select=$("#batch_no");

						console.log("Season:"+season+season_year);

						$.ajax({
							url:"include/po_shop_order_integration.php",
							data:{token:"get_batch_list", season:season, season_year:season_year},
							beforeSend:function(){
								$select.html("");
							},
							success:function(result){
								var data=$.parseJSON(result);
								console.log(result);

								
								$.each(data, function(key,value){
									$select.append('<option value=' + value + '>' + value + '</option>');
								})

							},
							
						})

					})
					


				})
			</script>


<?php
}

function batch_wise_shop_order_material_download_submit(){
	include "admin/connOracle.php";
	$batch_no=$_POST["batch_no"];
	$season=$_POST["season"];
	$season_year=$_POST["season_year"];
	$strSite=$_POST["strSite"];

	$so_season=$season.$season_year;


$query="SELECT IDENTITY,
		BATCH_NO,
		CONTRACT,
		PART_NO,
		PART_DESC,
		UOM,
		QTY_REQUIRED,
		STOCK_QTY,
		QTY_ISSUED,
		PO_ORDER_QTY,
		ARRIVED_QTY,
		PO_BALANCE_QTY,
		'' PR_NUMBER,
		'' LINE_NO,
		'' RELEASE_NO,
		'' PR_QUANTITY,
		'' REMARKS,
		SEASON,
		ENTRY_DATE
		FROM ifsapp.SHOP_MATERIAL_ORDER_SUBMIT WHERE BATCH_NO='$batch_no'";

	









//
//Net Requirement = (Total Qty required  - ( stock Qty + Issued Qty+ Po balance Qty))

$query="SELECT sm.IDENTITY,
sm.BATCH_NO,
sm.CONTRACT,
sm.PART_NO,
sm.PART_DESC,
sm.UOM,
sm.QTY_REQUIRED,
nvl(sm.STOCK_QTY,0) STOCK_QTY,
sm.QTY_ISSUED,
pr.PO_ORDER_QTY ,
pr.ARRIVED_QTY ,
pr.PO_BALANCE_QTY  ,

NVL(sm.QTY_REQUIRED,0)-(NVL(sm.STOCK_QTY,0)+NVL(sm.QTY_ISSUED,0)+NVL(pr.PO_BALANCE_QTY,0)) NET_REQUREMENT,

'' PR_NUMBER,
'' LINE_NO,
'' RELEASE_NO,
'' PR_QUANTITY,
'' REMARKS,
sm.SEASON,
sm.ENTRY_DATE
 FROM ifsapp.SHOP_MATERIAL_ORDER_SUBMIT sm left outer join
 (
 select SM.CONTRACT, SM.PART_NO,  
	 sum( pr.ORIGINAL_QTY ) PO_ORDER_QTY,  
	case when pr.STATE in ('Planned','Released') then 0 else
	sum(ifsapp.receipt_info_api.get_sum_qty_arrived_by_source@prod(pr.order_NO, pr.ASSG_LINE_NO, '1', NULL, 'PURCHASE_ORDER', NULL) * pr.CONVERSION_FAC   ) 
	end 
	ARRIVED_QTY,
	sum( pr.ORIGINAL_QTY )- sum(ifsapp.receipt_info_api.get_sum_qty_arrived_by_source@prod(pr.order_NO, pr.ASSG_LINE_NO, '1', NULL, 'PURCHASE_ORDER', NULL) * pr.CONVERSION_FAC   ) PO_BALANCE_QTY
from ifsapp.PURCHASE_REQ_LINE_PART@PROD pr,ifsapp.SHOP_MATERIAL_ORDER_UPLOAD sm
where pr.REQUISITION_NO=SM.PR_NUMBER 
and pr.LINE_NO=SM.LINE_NO and pr.RELEASE_NO=SM.RELEASE_NO 

and SM.PART_NO=pr.PART_NO and sm.SEASON='$so_season' and pr.CONTRACT=sm.CONTRACT
and pr.CONTRACT='$strSite'
and trunc(pr.DATE_ENTERED) > trunc(sysdate-366)
group by SM.CONTRACT, SM.PART_NO, pr.STATE    
 ) pr
 on  pr.PART_NO= sm.PART_NO and sm.CONTRACT=pr.CONTRACT
 WHERE sm.BATCH_NO='$batch_no'";


$stid = oci_parse($Oconn, $query);
    $x    = oci_execute($stid);
    $array  = array();
    $x    = 0;
    
	$thead="";
	$tbody="";
    while ($row = oci_fetch_array($stid, OCI_ASSOC + OCI_RETURN_NULLS)) {
        $x++;
		$array[]=$row;   


		// if($x==1){
		// 	$thead.='<tr>';
		// 	foreach($row as $key=>$value){
		// 		$thead.='<th>'.$key.'</th>';
		// 	}
		// 	$thead.='</tr>';
		// }

		// $tbody.='<tr>';
		// 	foreach($row as $key=>$value){
		// 		$tbody.='<td>'.$value.'</td>';
		// 	}
		// 	$tbody.='</tr>';


	}
		$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']="SHOP_MATERIAL_ORDER_SUBMIT";
		$_SESSION[$_SESSION['SESS_MEMBER_ID'].'ARRAY']=$array;

		?>
		<div class="col-md-9 table-responsive">
			<?php if($x==0){
					echo "No Data Found";
			}else{
				?>
		<h4> Click here to <a  href="write_excel_array.php"><strong>Download Excel</strong></a> if not started automatically. </h4>
		<!-- <table class="table table-bordered table-condensed">
			<thead><?php //echo $thead; ?></thead>
			<tbody><?php //echo $tbody; ?></tbody>
		</table> -->
		</div>
		<?php
		}
}



function shop_order_material_upload(){
	?>
  
<div class="sidebar">
	<ul>
		<li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>

	</ul>
</div>

<div class="main-area">
	<div class="table-content">
		<div class="headerbar">
			<div style="padding:1px;">
				<h4>Material Info UPload</h4>
			</div>
		</div>
		<div class="container">
		<div class="row">
			<div class="col-md-3 widget">

	<form id="files" enctype="multipart/form-data" action="home_jobcard.php" method="POST">
			<input type="hidden" name="sql" value="shop_material_file_process" />
			<input id="upload_file" type="file" name="upload_file" class=""
			  accept=".xls, .xlsx">
			  <button type="submit">Process</button>
		  </form>
</div>
	<?php
  }
  
  
	function shop_material_file_process() {

		if(!isset($_FILES ['upload_file']))
			return;
		?>
  
		<div class="sidebar">
			<ul>
				<li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				<li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>
		
			</ul>
		</div>
		
		<div class="main-area">
			<div class="table-content">
				<div class="headerbar">
					<div style="padding:1px;">
						<h4>Material Info UPload</h4>
					</div>
				</div>
				<div class="container">
					<?php

		$file = $_FILES ['upload_file'];
	  
	  $filename = $file ["tmp_name"];
	  if (file_exists ( 'Classes/PHPExcel.php' )) {
		
		require_once 'Classes/PHPExcel.php';
	  } else if(file_exists ( '../Classes/PHPExcel.php' )) {
		require_once '../Classes/PHPExcel.php';
	  } else if(file_exists ( '../../Classes/PHPExcel.php' )) {
		require_once '../../Classes/PHPExcel.php';
	  }
	  $cacheMethod = PHPExcel_CachedObjectStorageFactory::cache_to_sqlite3; /* here i added */
	  $cacheEnabled = PHPExcel_Settings::setCacheStorageMethod ( $cacheMethod );
	  if (! $cacheEnabled) {
		echo "### WARNING - Sqlite3 not enabled ###" . PHP_EOL;
	  }
	  $objPHPExcel = new PHPExcel ();
	  $inputFileType = PHPExcel_IOFactory::identify ( $filename );
	  $objReader = PHPExcel_IOFactory::createReader ( $inputFileType );
	  $objReader->setReadDataOnly ( true );
	  
	  /**
	   * Load $inputFileName to a PHPExcel Object *
	   */
	  $objPHPExcel = $objReader->load ( $filename );
	  $total_sheets = $objPHPExcel->getSheetCount ();
	  $allSheetName = $objPHPExcel->getSheetNames ();
	  $objWorksheet = $objPHPExcel->setActiveSheetIndex ( 0 );
	  $highestRow = $objWorksheet->getHighestRow ();
	  $highestColumn = $objWorksheet->getHighestColumn ();
	  $highestColumnIndex = PHPExcel_Cell::columnIndexFromString ( $highestColumn );

	  $table='<table class="table table-condensed table-bordered material_table" id="material_table">';
	  

	  for($row = 1; $row <= $highestRow; ++ $row) {

		
		if ($row == 1) {
			$table.='<thead><tr>';
			for($col = 0; $col < $highestColumnIndex; ++ $col) {
				$value = $objWorksheet->getCellByColumnAndRow ( $col, $row )->getValue ();
				$arraydata [$row - 1] [$col] = $value;

				$table.='<th>' . strtoupper ( str_replace ( '_', ' ', $value ) ) . '</th>';
				
			  }
			$table.='</tr></thead><tbody>';
		  } else {
			$table.='<tr>';

			for($col = 0; $col < $highestColumnIndex; ++ $col) {
				$field = $objWorksheet->getCellByColumnAndRow ( $col, 1)->getValue ();
				$field2 = strtoupper ( str_replace ( ' ', '_', $field ) );
				$value = $objWorksheet->getCellByColumnAndRow ( $col, $row )->getValue ();

				$arraydata [$row - 1] [$field2] = $value;

				$table.='<td class="'.$field2.'">' . $value . '</td>';        
			}
			$table.='</tr>';
		}

		
	  
	}
	  $table.='<tbody></table>';
	  $data= str_replace('"',"~#~", json_encode($arraydata,true));

	  $form='
	  <form method="post" action="home_jobcard.php">
	  	<input type="hidden" name="sql" value="shop_material_insert" />
		<input type="hidden" name="data" value="'.$data.'"/>
		<a href="home_jobcard.php?m=shop_order_material_upload" class="btn">Back to Upload</a>
		<button type="submit" disabled="disabled" class="btn pull-right" id="xls_submit">Save</button>
	  </form>';

	  
	?>
	<div class="widget">
	<div class="progress">
    <div class="progress-bar" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width:0%">
      <span class="sr" style="color:#FFFFFF;"></span>
    </div>
  </div>
		<div class="widget-title"><?php echo $form; ?></div>
		<div class="padded">
		
			<?php echo $table; ?></div>
	</div>

	</div>
	</div>
	</div>
  <script type="text/javascript">
	  $(document).ready(function(){	
		  $("#xls_submit").attr('disabled', true); 

			var total_rows=0;
			var progress_rows=0;
			var error=0;

		  $(".material_table tbody tr").each(function(i,j){

			var $this= $(this);
			var PR_NUMBER=$(this).find(".PR_NUMBER").html();
			var LINE_NO=$(this).find(".LINE_NO").html();
			var RELEASE_NO=$(this).find(".RELEASE_NO").html();
			var CONTRACT=$(this).find(".CONTRACT").html();
			var PART_NO=$(this).find(".PART_NO").html();

			total_rows++;

			validation_request($this,PR_NUMBER,LINE_NO,RELEASE_NO,CONTRACT,PART_NO);

		  })


		  function validation_request($this,PR_NUMBER,LINE_NO,RELEASE_NO,CONTRACT, PART_NO){
			$.ajax({
				url:"include/po_shop_order_integration.php",
				type:"GET",
				data:{"token":"RM_PR_VALIDATION", PR_NO:PR_NUMBER,LINE_NO:LINE_NO, RELEASE_NO:RELEASE_NO, PART_NO:PART_NO, CONTRACT:CONTRACT},
				beforeSend:function(){
					$this.css("background","yellow");
				},
				success:function(data){
					progress_rows++;

					console.log("PART_NO:"+PART_NO+" Result:"+data);

					var prog_per=Math.round((progress_rows/total_rows)*100);

					$('.progress-bar').css('width', prog_per+'%').attr('aria-valuenow', prog_per);

					if(data==0){
						$this.css("background","red");
						$this.css("color","white");
						error++;

						$this.find(".EXCEL_STATUS").html("Error");
						

					}else{

						$this.remove();
						
					}

					if((progress_rows==total_rows) && error==0 ){
						$("#xls_submit").attr('disabled', false); 
					}
					
					if(progress_rows==total_rows) {
						$('#material_table').DataTable( {
							dom: 'Bfrtip',
							buttons: [
								'excel'
							]
						} );
					}

					$(".sr").html("Error "+error +" out of "+ total_rows);

				}

			})
		  }
		


		});
	  </script>
  <?php
	
  
}
  
function shop_material_insert(){
	include "admin/connOracle.php";
	$data= $_POST["data"];

	$data= json_decode(str_replace("~#~",'"', $data));

	$BATCH_NO='';

	$values=" ";
	 foreach($data as $key=>$row){


		if($key>0){
		// [IDENTITY] => 4979 [BATCH_NO] => 20210811043334 [CONTRACT] => UNIT1
		//  [PART_NO] => 03-HG-X-140 [PART_DESC] => HEEL GRIP-CUOIO-BEIGE COL-140 [UOM] => m2 
		 
		//  [QTY_REQUIRED] => 1445.641 [STOCK_QTY] => 2273.385 [QTY_ISSUED] => 0 [PO_ORDER_QTY] => 0
		//   [ARRIVED_QTY] => 0 [PO_BALANCE_QTY] => 0 [PR_NUMBER] => [LINE_NO] => [RELEASE_NO] => 
		//   [PR_QUANTITY] => [REMARKS] => [SEASON] => SS22 [ENTRY_DATE] => 11-AUG-21 )
		
		$values.="UNION ALL ";
	 	
		 $values.=" SELECT '".$row->IDENTITY."' AS  IDENTITY,
		 				   '".$row->BATCH_NO."' AS  BATCH_NO,
							'".$row->CONTRACT."' AS  CONTRACT,
							'".$row->PART_NO."' AS  PART_NO,
							'".$row->PART_DESC."' AS  PART_DESC,
							'".$row->UOM."' AS  UOM,
							'".$row->QTY_REQUIRED."' AS  QTY_REQUIRED,
							'".$row->STOCK_QTY."' AS  STOCK_QTY,
							'".$row->QTY_ISSUED."' AS QTY_ISSUED ,
							'".$row->PO_ORDER_QTY."' AS PO_ORDER_QTY ,
							'".$row->ARRIVED_QTY."' AS  ARRIVED_QTY,
							'".$row->PO_BALANCE_QTY."' AS  PO_BALANCE_QTY,
							'".$row->PR_NUMBER."' AS  PR_NUMBER,
							'".$row->LINE_NO."' AS  LINE_NO,
							'".$row->RELEASE_NO."' AS RELEASE_NO ,
							'".$row->PR_QUANTITY."' AS  PR_QUANTITY,
							'".$row->REMARKS."' AS  REMARKS,
							'".$row->SEASON."' AS  SEASON,
							sysdate AS  ENTRY_DATE FROM DUAL ";



							$BATCH_NO=$row->BATCH_NO;


/****--Add procedure

SP_SO_WISE_PR_ITEM_UP (
P_PR_LINE_NO                IN NVARCHAR2,
P_PR_RELEASE_NO                IN NVARCHAR2,
P_IDENTITY                IN NVARCHAR2,
P_CONTRACT                IN NVARCHAR2,
P_PART_DESC                IN NVARCHAR2,
P_PO_LINE                IN NVARCHAR2,
P_PO_NO                IN NVARCHAR2,
P_PO_RELEASE                IN NVARCHAR2,
P_PR_NUMBER                IN NVARCHAR2,
P_SEASON                IN NVARCHAR2,
P_UOM                IN NVARCHAR2,
P_ENTRY_DATE                IN NVARCHAR2,    
P_PR_QUANTITY                IN NVARCHAR2,    
P_QTY_ISSUED                IN NVARCHAR2,    
P_QTY_REQUIRED                IN NVARCHAR2,    
P_STOCK_QTY                IN NVARCHAR2,    
P_BATCH_NO                IN NVARCHAR2,    
P_PART_NO                IN NVARCHAR2


***/




		}
							
	 }

	 $values=ltrim($values,"UNION ALL ");

	 $q= "INSERT INTO ifsapp.SHOP_MATERIAL_ORDER_UPLOAD	(IDENTITY, BATCH_NO, CONTRACT, 
	 PART_NO, PART_DESC, UOM, 
	 QTY_REQUIRED, STOCK_QTY, QTY_ISSUED, 
	 PO_ORDER_QTY, ARRIVED_QTY, PO_BALANCE_QTY, 
	 PR_NUMBER, LINE_NO, RELEASE_NO, 
	 PR_QUANTITY, REMARKS, SEASON, 
	 ENTRY_DATE) ".	  $values;

     //echo $q;
	 
	  $stid = oci_parse($Oconn, $q);
	  oci_execute($stid);

	  oci_commit($Oconn);


/*Step 3: PO LINE UPDATE */

	$sql4 = 'BEGIN ifsapp.SP_SO_MATERIAL_PO_UPDATE(); END;';

	$stmt4 = oci_parse($Oconn, $sql4);

	//  Bind the input parameter
	//oci_bind_by_name($stmt3, ':P_BATCH_NO', $BATCH_NO, 32);
	$y = oci_execute($stmt4);
	oci_commit($Oconn);
	


	  /*Step 2: PR push to window */

	$sql3 = 'BEGIN ifsapp.SP_RM_PUSH_SO_WITH_PR_IFS(:P_BATCH_NO); END;';

	$stmt3 = oci_parse($Oconn, $sql3);

	//  Bind the input parameter
	oci_bind_by_name($stmt3, ':P_BATCH_NO', $BATCH_NO, 32);

	$y = oci_execute($stmt3);
	oci_commit($Oconn);





	  ?>
	  	<script>
			  alert("Save Successfully.");
		  </script>
	  <?php
	

}


function po_visibility_with_so(){


	?>

<div class="sidebar">
	<ul>
		<li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>

	</ul>
</div>

<div class="main-area">
	<div class="table-content">
		<div class="headerbar">
			<div style="padding:1px;">
				<h4>Download PO visibility with SO</h4>
			</div>
		</div>
		<div class="container">
		<div class="row">
			<div class="col-md-3 widget">
				<form method="POST" action="home_jobcard.php" id="RM_PUSH_SHOP_MATERIAL_ALLOC_FORM">
					<input type="hidden" name="sql" value="po_visibility_with_so_submit">
					<input type="hidden" name="form_action" id="form_action" value="save">
					<div class="padded">
						<table>
							<tr>
								<th>PO Date *</th>
								<td>
										<input type="date" data-date-format="yyyy-mm-dd" name="From_Date" class="form-control" required>
										<input type="date" data-date-format="yyyy-mm-dd" name="To_Date"  class="form-control" required>
									
								</td>
							</tr>

							<!-- $PO_NO= $_POST["PO_NO"];
	$SUPPLIER_NAME= $_POST["SUPPLIER_NAME"];
	$PART_NO= $_POST["PART_NO"]; -->

							<tr>
								<th>PO NO</th>
								<td>
									<input type="text" name="PO_NO"  class="form-control">
								</td>
							</tr>

							<tr>
								<th>SUPPLIER NAME</th>
								<td>
									<input type="text" name="SUPPLIER_NAME"  class="form-control">
								</td>
							</tr>
							
							
							
							<tr>
								<th>PART NO</th>
								<td>
									<input type="text" name="PART_NO" class="form-control">
								</td>
							</tr>


						</table>

					</div>
					<div class="panel-footer">
							<button type="submit" class="btn btn-success">Submit</button>
					</div>
					
				</form>
			</div>



<?php

}

function po_visibility_with_so_submit(){

	include "admin/connOracle.php";

	

	$From_Date= $_POST["From_Date"];
	$To_Date= $_POST["To_Date"];
	$PO_NO= $_POST["PO_NO"];
	$SUPPLIER_NAME= $_POST["SUPPLIER_NAME"];
	$PART_NO= $_POST["PART_NO"];


	$query="SELECT    SUPPLIER_NAME    ,PO_Number    ,PART_NO    ,PART_DESCRIPTION    ,PO_Issuing_Date    ,EX_FACTORY_DATE_PER_PI    ,
	Rev_Ex_Factory_Date    ,PURCH_UOM    ,PO_QUANTITY    ,BALANCE_QTY    ,Rev_Mode_Of_Shipment    ,Primary_Mode_Of_Shipment    ,
	IN_FAC_DT_FOR_BALNS_QTY    ,Commercial_Inv_No    ,Qty_In_Transit    ,ETD    ,ETA    ,Tentative_Dlv_Dt_At_Fac    ,ACT_DEL_DATE_AT_FACT    ,Mode_Of_Ship_In_Transit_Qty    ,PI_NUMBER    ,
	LC_NUMBER    ,LC_DATE    ,Additional_Details    ,Account_Owner    ,BATCH_NO    ,
	PR_NUMBER    ,LINE_NO    ,RELEASE_NO,    
	LISTAGG (CASE WHEN ROWNUM <= 4000 THEN ORDER_NO ELSE NULL END, ',')WITHIN GROUP (ORDER BY ORDER_NO)ORDER_NO
	from 
	(
	select     distinct po.SUPPLIER_NAME,po.ORDER_NO PO_Number,po.PART_NO,PART_DESCRIPTION,
		PO_DATE PO_Issuing_Date,EX_FACTORY_DATE_PER_PI,REV_DELIVERY_DATE Rev_Ex_Factory_Date,PURCH_UOM,PO_QUANTITY,BALANCE_QTY,
		REV_SHP_MODE Rev_Mode_Of_Shipment,PRIMARY_SHIP_MODE Primary_Mode_Of_Shipment,IN_FAC_DT_FOR_BALNS_QTY,INVOICE_NO Commercial_Inv_No,IN_TRANSIT_QNTY Qty_In_Transit,ETD,
		ETA_PORT Eta,TENTATIVE_FACT_DLV_DATE Tentative_Dlv_Dt_At_Fac,ACT_DEL_DATE_AT_FACT,MOS_OF_IN_TRANSIT Mode_Of_Ship_In_Transit_Qty,PI_Number ,         
		LC_NUMBER ,LC_Date,po.Remarks Additional_Details,USERID Account_Owner , som.BATCH_NO,sma.ORDER_NO,som.PR_NUMBER,SOM.LINE_NO,SOM.RELEASE_NO  
		from  ifsapp.C_APEX_PO_VISIBILITY@PROD PO left outer join 
		ifsapp.SHOP_MATERIAL_ORDER_UPLOAD som on ifsapp.PURCHASE_REQ_LINE_PART_API.Get_Order_No@prod(som.PR_NUMBER,som.LINE_NO,som.RELEASE_NO)=
		po.ORDER_NO and po.PART_NO=som.PART_NO left outer join ifsapp.SHOP_MATERIAL_ALLOC_UIV_RAW sma on   SOM.BATCH_NO=SMA.BATCH_NO and sma.PART_NO=som.PART_NO
		where PO_DATE between to_date('".$From_Date."','yyyy-mm-dd') and to_date('".$To_Date."','yyyy-mm-dd')
		and po.ORDER_NO like  nvl('".$PO_NO."','%') 
		and po.SUPPLIER_NAME like  nvl('".$SUPPLIER_NAME."','%') 
		and po.PART_NO like  nvl('".$PART_NO."','%')
	)
	GROUP BY  SUPPLIER_NAME    ,PO_Number    ,PART_NO    ,PART_DESCRIPTION    ,PO_Issuing_Date    ,EX_FACTORY_DATE_PER_PI    ,Rev_Ex_Factory_Date    ,PURCH_UOM    ,PO_QUANTITY    ,BALANCE_QTY    ,
		Rev_Mode_Of_Shipment    ,Primary_Mode_Of_Shipment    ,IN_FAC_DT_FOR_BALNS_QTY    ,Commercial_Inv_No    ,Qty_In_Transit    ,ETD    ,ETA    ,Tentative_Dlv_Dt_At_Fac    ,ACT_DEL_DATE_AT_FACT    ,Mode_Of_Ship_In_Transit_Qty    ,PI_NUMBER    ,LC_NUMBER    ,LC_DATE    ,Additional_Details    ,Account_Owner    ,BATCH_NO    ,PR_NUMBER    ,LINE_NO    ,RELEASE_NO  ";



			//$sql = 'BEGIN SP_JOBCARD_PARTS_INSERT(:P_ORDER_NO,:P_SEQ,:P_COMPONENT_PART,:P_INFO,:P_OP); END;';



	$stid = oci_parse($Oconn, $query);
    $x    = oci_execute($stid);
    $array  = array();
    $x    = 0;
    

    while ($row = oci_fetch_array($stid, OCI_ASSOC + OCI_RETURN_NULLS)) {
        $x++;
		$array[]=$row;   

	}
		
	$thead="";
	$tbody="";


	$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']="SHOP_MATERIAL_ORDER_SUBMIT";
		$_SESSION[$_SESSION['SESS_MEMBER_ID'].'ARRAY']=$array;

		?>
		<div class="col-md-9 table-responsive">
			<?php if($x==0){
					echo "No Data Found";
			}else{
				?>
		<h4> Click here to <a  href="write_excel_array.php"><strong>Download Excel</strong></a> if not started automatically. </h4>
		
		</div>
		<?php
		}

}



function po_visibility_with_transit(){


	?>

<div class="sidebar">
	<ul>
		<li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>

	</ul>
</div>

<div class="main-area">
	<div class="table-content">
		<div class="headerbar">
			<div style="padding:1px;">
				<h4>Download PO visibility with Transit</h4>
			</div>
		</div>
		<div class="container">
		<div class="row">
			<div class="col-md-3 widget">
				<form method="POST" action="home_jobcard.php" id="RM_PUSH_SHOP_MATERIAL_ALLOC_FORM">
					<input type="hidden" name="sql" value="po_visibility_with_transit_submit">
					<input type="hidden" name="form_action" id="form_action" value="save">
					<div class="padded">
						<table>
							<tr>
								<th>PO Date *</th>
								<td>
										<input type="date" data-date-format="yyyy-mm-dd" name="P_FROM_DATE" class="form-control" required>
										<input type="date" data-date-format="yyyy-mm-dd" name="P_TO_DATE"  class="form-control" required>
									
								</td>
							</tr>

							<tr>
								<th>SHIPMENT ID</th>
								<td>
									<input type="text" name="P_SHIPMENT_ID"  class="form-control">
								</td>
							</tr>
							
							<tr>
								<th>PO NO</th>
								<td>
									<input type="text" name="P_PURCHASE_ORDER"  class="form-control">
								</td>
							</tr>

							<tr>
								<th>SUPPLIER NAME</th>
								<td>
									<input type="text" name="P_SUPPLIER_NAME"  class="form-control">
								</td>
							</tr>
							
							
							
							<tr>
								<th>PART NO</th>
								<td>
									<input type="text" name="P_PART_NO" class="form-control">
								</td>
							</tr>


						</table>

					</div>
					<div class="panel-footer">
							<button type="submit" class="btn btn-success">Submit</button>
					</div>
					
				</form>
			</div>



<?php

}

function po_visibility_with_transit_submit2(){

include "admin/connOracle.php";

$P_FROM_DATE = $_POST["P_FROM_DATE"];
$P_TO_DATE = $_POST["P_TO_DATE"];
$P_SHIPMENT_ID = $_POST["P_SHIPMENT_ID"];
$P_SUPPLIER_NAME = $_POST["P_SUPPLIER_NAME"];
$P_PURCHASE_ORDER = $_POST["P_PURCHASE_ORDER"];
$P_PART_NO = $_POST["P_PART_NO"];
$P_USER = $_SESSION["SESS_MEMBER_ID"];

$q="DELETE from ifsapp.TEMP_PO where REPORT_USER='$P_USER'";
$stmt = oci_parse($Oconn, $q);
oci_execute($stmt);
$r = oci_commit($Oconn);

echo "delete complete";


echo $insert_query="INSERT into ifsapp.TEMP_PO 
select   CM.SHIPMENT_ID, cm.STATE Status, ps.IMPORT_LC_SHIP_ID  Commercial_Inv_No, ifsapp.Supplier_API.Get_Vendor_name@PROD(cm.SUPPLIER_ID) Supplier_Name,
         PSP.ORDER_NO PO_Number, psp.LINE_NO,psp.RELEASE_NO,
         (Select trunc(DATE_ENTERED) from ifsapp.PURCHASE_ORDER_HIST@PROD poh where poh.order_no=  po.order_No and poh.HIST_OBJSTATE='Planned')  PO_Issuing_Date, ifsapp.Purchase_Order_Line_API.Get_Part_No@PROD(psp.ORDER_NO,psp.LINE_NO,psp.RELEASE_NO )  Part_no, ifsapp.Purchase_Order_Line_Part_API.Get_Description@PROD(psp.ORDER_NO,psp.LINE_NO,psp.RELEASE_NO)  Part_Description ,
         trunc(po.FBUY_UNIT_PRICE,4) Unit_Price, po.CURRENCY_CODE Currency, 
         ps." . '"CF$_C_CURR_RATE"' . " Curr_Conv, trunc(NVL(psp." . '"CF$_C_CHG_AMOUNT"' . ",0),4) Landed_Cost_BDT, 
          round( ( trunc( NVL(psp." . '"CF$_C_CHG_AMOUNT"' . ",0),4)/ps." . '"CF$_C_CURR_RATE"' . ") / (psp.PURCH_QTY_TO_RECEIVE  ) ,2)Landed_Cost_USD_EUR_Per_Unit,
         ifsapp.Purchase_Order_Line_API.Get_Buy_Qty_Due@PROD(psp.ORDER_NO,psp.LINE_NO,psp.RELEASE_NO) Po_Quantity,psp.PURCH_QTY_TO_RECEIVE   Qty_In_Transit,
         ifsapp.PURCHASE_ORDER_LINE_API.Get_Buy_Unit_Meas@PROD(PSP.ORDER_NO,PSP.LINE_NO,PSP.RELEASE_NO) Purch_UoM,
         ps.BL_NO ,ifsapp.PURCHASE_ORDER_API.GET_WANTED_RECEIPT_DATE@PROD(PO.ORDER_NO) Req_Ex_Factory_Dt , plp." . '"CF$_PSI_APPROVAL_DATE"' . " PSI_APPROVAL_DATE, 
         plp." . '"CF$_SUP_DEL_DATE"' . " EX_Factory_Date_Per_PI, ps.COMMERCIAL_INV_DATE  Commercial_Inv_Date , ps.COMMERCIAL_INV_DATE  - plp." . '"CF$_SUP_DEL_DATE"' . "  Delivery_Performance , ps.BL_DATE  Etd,ps.ETA_DATE  ETA, 
         ps.SHIPMENT_DATE  Tentative_Dlv_Dt_At_Fac,ps." . '"CF$_OUT_ANCHO_DT"' . "  Outer_Anchorage, ps." . '"CF$_BERTHING_DT"' . "  Berthing,ps." . '"CF$_ETA_KALIT_DT"' . "  ETA_Kalitola ," . '"CF$_ETA_PETR_DT"' . "  ETA_Petrapole ,
         " . '"CF$_ACTUAL_ARRIVAL_DATE"' . "  Actual_Arrival_Date, " . '"CF$_DOCS_RECV_DATE"' . "  Docs_Recv_Date, " . '"CF$_DOC_HO_TO_CNF"' . "   Doc_Ho_To_Cnf, " . '"CF$_CUS_CLEAREANCE_DATE"' . "  Cus_Cleareance_Date,
         " . '"CF$_ACT_DEL_AT_FACT"' . "  Act_Del_Date_At_Fact , ifsapp.Purchase_Order_API.Get_Lc_Number@PROD(psp.ORDER_NO) Lc_Number,
         ifsapp.PURCHASE_ORDER_API.Get_Lc_Est_Date@PROD(PSP.ORDER_NO ) Lc_Date,
         ps.MODE_OF_SHIPMENT Mode_Of_Shipment , pai.NOTE1 Season, ps.ADD_DETAILS  ,psp." . '"CF$_C_QTY_RECEIVED"' . "  QTY_RECEIVED,ps.NOTE, '$P_USER',sysdate
           
from ifsapp.C_MULTI_SITE_SHIPMENT@PROD cm 
        left outer join ifsapp.PURINV_SHIPMENTS_CFV@PROD ps on CM.SHIPMENT_ID=PS.SHIPMENT_ID 
        left outer join ifsapp.C_SHIPMENT_LINES_CFV@PROD psp on CM.SHIPMENT_ID= PSP.SHIPMENT_ID , ifsapp.PURCHASE_ORDER_LINE_ALL@PROD po , ifsapp.PURCH_ADDITIONAL_INFO_cfv@PROD pai,
ifsapp.PURCHASE_ORDER_LINE_PART_cfv@PROD plp, ifsapp.C_SHIPMENT_VALID_SITES@PROD css 
 
where   css.SHIPMENT_ID=CM.SHIPMENT_ID and  UPPER(css.CONTRACT ) in('UNIT1','CDUNT','JTUNT') and PO.CONTRACT=css.CONTRACT
            and PO.ORDER_NO=psp.ORDER_NO and PO.LINE_NO=psp.LINE_NO and PO.RELEASE_NO=psp.RELEASE_NO and PO.ORDER_NO=PAI.ORDER_NO
            and plp.ORDER_NO=PO.ORDER_NO and PLP.LINE_NO=PO.LINE_NO and PLP.RELEASE_NO=PO.RELEASE_NO
            and  trunc(ps.SHIPMENT_DATE)   between to_date('$P_FROM_DATE','YYYY-MM-DD') and to_date('$P_TO_DATE','YYYY-MM-DD') 
            and PS.SHIPMENT_ID like nvl('$P_SHIPMENT_ID','%')
            and ifsapp.Supplier_API.Get_Vendor_name@PROD (cm.SUPPLIER_ID ) like  nvl('$P_SUPPLIER_NAME','%') 
            and PSP.ORDER_NO like  nvl('$P_PURCHASE_ORDER','%')
            and ifsapp.Purchase_Order_Line_API.Get_Part_No@PROD(psp.ORDER_NO,psp.LINE_NO,psp.RELEASE_NO ) like   nvl('$P_PART_NO','%')";

			$stmt_INS = oci_parse($Oconn, $insert_query);
			oci_execute($stmt_INS);
			$r = oci_commit($Oconn);





// $sql = 'BEGIN SP_PO_TEMP_INSERT 
// (:P_FROM_DATE,:P_TO_DATE,:P_SHIPMENT_ID,:P_SUPPLIER_NAME,:P_PURCHASE_ORDER,:P_PART_NO,:P_USER); END;';
        
// $stmt = oci_parse($Oconn, $sql);

// oci_bind_by_name($stmt, ':P_FROM_DATE', $P_FROM_DATE, 32);
// oci_bind_by_name($stmt, ':P_TO_DATE', $P_TO_DATE, 32);
// oci_bind_by_name($stmt, ':P_SHIPMENT_ID', $P_SHIPMENT_ID, 200);
// oci_bind_by_name($stmt, ':P_SUPPLIER_NAME', $P_SUPPLIER_NAME, 200);
// oci_bind_by_name($stmt, ':P_PURCHASE_ORDER', $P_PURCHASE_ORDER, 200);
// oci_bind_by_name($stmt, ':P_PART_NO', $P_PART_NO, 200);

// oci_bind_by_name($stmt, ':P_USER', $P_USER, 32);

// oci_execute($stmt);
// $r = oci_commit($Oconn);

// echo "Insert Complete";

// exit;


$query="SELECT SHIPMENT_ID,STATUS,COMMERCIAL_INV_NO,SUPPLIER_NAME,PO_NUMBER,LINE_NO,RELEASE_NO,PO_ISSUING_DATE,
PART_NO,PART_DESCRIPTION,UNIT_PRICE,CURRENCY,CURR_CONV,LANDED_COST_BDT,LANDED_COST_USD_EUR_PER_UNIT,
PO_QUANTITY,QTY_IN_TRANSIT,PURCH_UOM,BL_NO,REQ_EX_FACTORY_DT,PSI_APPROVAL_DATE,EX_FACTORY_DATE_PER_PI,
COMMERCIAL_INV_DATE,DELIVERY_PERFORMANCE,ETD,ETA,TENTATIVE_DLV_DT_AT_FAC,OUTER_ANCHORAGE,BERTHING,
ETA_KALITOLA,ETA_PETRAPOLE,ACTUAL_ARRIVAL_DATE,DOCS_RECV_DATE,DOC_HO_TO_CNF,CUS_CLEAREANCE_DATE,
ACT_DEL_DATE_AT_FACT,LC_NUMBER,LC_DATE,MODE_OF_SHIPMENT,ADD_DETAILS,QTY_RECEIVED,NOTE,
REPORT_USER,
LISTAGG (CASE WHEN ROWNUM <= 4000 THEN ORDER_NO ELSE NULL END, ',')WITHIN GROUP (ORDER BY ORDER_NO)ORDER_NO,
PR_NUMBER,PR_LINE_NO,PR_RELEASE_NO,PO_NO,PO_LINE,PO_RELEASE

FROM 
(   
SELECT 
	SHIPMENT_ID,STATUS,COMMERCIAL_INV_NO,SUPPLIER_NAME,PO.PO_NUMBER,PO.LINE_NO,PO.RELEASE_NO,PO_ISSUING_DATE,PO.PART_NO,PART_DESCRIPTION,UNIT_PRICE,CURRENCY,CURR_CONV,
	LANDED_COST_BDT,LANDED_COST_USD_EUR_PER_UNIT,PO_QUANTITY,QTY_IN_TRANSIT,PURCH_UOM,BL_NO,REQ_EX_FACTORY_DT,PSI_APPROVAL_DATE,EX_FACTORY_DATE_PER_PI,
	COMMERCIAL_INV_DATE,DELIVERY_PERFORMANCE,ETD,ETA,TENTATIVE_DLV_DT_AT_FAC,OUTER_ANCHORAGE,BERTHING,
	ETA_KALITOLA,ETA_PETRAPOLE,ACTUAL_ARRIVAL_DATE,DOCS_RECV_DATE,DOC_HO_TO_CNF,CUS_CLEAREANCE_DATE,ACT_DEL_DATE_AT_FACT,LC_NUMBER,LC_DATE,MODE_OF_SHIPMENT
	,ADD_DETAILS,QTY_RECEIVED,NOTE,REPORT_USER,
	SO.order_no, SO.PR_NUMBER,SO.PR_LINE_NO,SO.PR_RELEASE_NO, SO.po_no, SO.po_line, SO.po_release
	
FROM    ifsapp.TEMP_PO PO
LEFT OUTER JOIN

( 
select    order_no, som.PR_NUMBER,som.LINE_NO PR_LINE_NO,som.RELEASE_NO PR_RELEASE_NO, som.po_no, som.po_line, som.po_release

from  ifsapp.SHOP_MATERIAL_ORDER_UPLOAD som
inner join ifsapp.SHOP_MATERIAL_ALLOC_UIV_RAW sma
on  SOM.BATCH_NO=SMA.BATCH_NO and sma.PART_NO=som.PART_NO
) SO
ON PO.PO_NUMBER= SO.PO_NO
AND PO.LINE_NO= SO.po_line
AND PO.RELEASE_NO=SO.po_release 
AND REPORT_USER=P_USER
and  Tentative_Dlv_Dt_At_Fac   between to_date('$P_FROM_DATE','yyyy-mm-dd') and to_date('$P_TO_DATE','yyyy-mm-dd')
and PO.SUPPLIER_NAME like  nvl('$P_SUPPLIER_NAME','%') 
and PO.PO_NUMBER like  nvl('$P_PURCHASE_ORDER','%')
and PO.PART_NO like   nvl('$P_PART_NO','%')
)

GROUP BY 
SHIPMENT_ID,STATUS,COMMERCIAL_INV_NO,SUPPLIER_NAME,PO_NUMBER,LINE_NO,RELEASE_NO,PO_ISSUING_DATE,
PART_NO,PART_DESCRIPTION,UNIT_PRICE,CURRENCY,CURR_CONV,LANDED_COST_BDT,LANDED_COST_USD_EUR_PER_UNIT,
PO_QUANTITY,QTY_IN_TRANSIT,PURCH_UOM,BL_NO,REQ_EX_FACTORY_DT,PSI_APPROVAL_DATE,EX_FACTORY_DATE_PER_PI,
COMMERCIAL_INV_DATE,DELIVERY_PERFORMANCE,ETD,ETA,TENTATIVE_DLV_DT_AT_FAC,OUTER_ANCHORAGE,BERTHING,
ETA_KALITOLA,ETA_PETRAPOLE,ACTUAL_ARRIVAL_DATE,DOCS_RECV_DATE,DOC_HO_TO_CNF,CUS_CLEAREANCE_DATE,
ACT_DEL_DATE_AT_FACT,LC_NUMBER,LC_DATE,MODE_OF_SHIPMENT,ADD_DETAILS,QTY_RECEIVED,NOTE,
REPORT_USER,PR_NUMBER,PR_LINE_NO,PR_RELEASE_NO,PO_NO,PO_LINE,PO_RELEASE";



	$stid = oci_parse($Oconn, $query);
    $x    = oci_execute($stid);
    $array  = array();
    $x    = 0;
    
	
	$thead="";
	$tbody="";

    while ($row = oci_fetch_array($stid, OCI_ASSOC + OCI_RETURN_NULLS)) {
        $x++;
		$array[]=$row;   

		if($x==1){
			$thead.='<tr>';
			foreach($row as $key=>$value){
				$thead.='<th>'.$key.'</th>';
			}
			$thead.='</tr>';
		}

		$tbody.='<tr>';
			foreach($row as $key=>$value){
				$tbody.='<td>'.$value.'</td>';
			}
			$tbody.='</tr>';

	}
		


	$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']="SHOP_MATERIAL_ORDER_SUBMIT";
		$_SESSION[$_SESSION['SESS_MEMBER_ID'].'ARRAY']=$array;

		?>
		<div class="col-md-9 table-responsive">
			<?php if($x==0){
					echo "No Data Found";
			}else{
				?>
		<h4> Click here to <a  href="write_excel_array.php"><strong>Download Excel</strong></a> if not started automatically. </h4>

		 <table class="table table-bordered table-condensed">
			<thead><?php echo $thead; ?></thead>
			<tbody><?php echo $tbody; ?></tbody>
		</table>
		
		</div>
		<?php
		}

		oci_close($Oconn);
	
}

function po_visibility_with_transit_submit(){

	ini_set('display_errors', 0);
    ini_set('error_reporting', E_ALL);

	include "admin/connOracle.php";

	$P_FROM_DATE = $_POST["P_FROM_DATE"];
	$P_TO_DATE = $_POST["P_TO_DATE"];
	$P_SHIPMENT_ID = $_POST["P_SHIPMENT_ID"];
	$P_SUPPLIER_NAME = $_POST["P_SUPPLIER_NAME"];
	$P_PURCHASE_ORDER = $_POST["P_PURCHASE_ORDER"];
	$P_PART_NO = $_POST["P_PART_NO"];
	$P_USER = $REPORT_USER = $_SESSION["SESS_MEMBER_ID"];

	$q="DELETE from TEMP_PO where REPORT_USER='$P_USER'";
$stmt = oci_parse($Oconn, $q);
oci_execute($stmt);
$r = oci_commit($Oconn);


$q="INSERT INTO TEMP_PO( SHIPMENT_ID,
       Status,
       Commercial_Inv_No,
       Supplier_Name,
       PO_Number,
       LINE_NO,
       RELEASE_NO,
       PO_Issuing_Date,
       Part_no,
       Part_Description,
       Unit_Price,
       Currency,
       Curr_Conv,
       Landed_Cost_BDT,
       Landed_Cost_USD_EUR_Per_Unit,
       Po_Quantity,
       Qty_In_Transit,
       Purch_UoM,
       BL_NO,
       Req_Ex_Factory_Dt,
       PSI_APPROVAL_DATE,
       EX_Factory_Date_Per_PI,
       Commercial_Inv_Date,
       Delivery_Performance,
       Etd,
       ETA,
       Tentative_Dlv_Dt_At_Fac,
       Outer_Anchorage,
       Berthing,
       ETA_Kalitola,
       ETA_Petrapole,
       Actual_Arrival_Date,
       Docs_Recv_Date,
       Doc_Ho_To_Cnf,
       Cus_Cleareance_Date,
       Act_Del_Date_At_Fact,
       Lc_Number,
       Lc_Date,
       Mode_Of_Shipment,
       Season,
       ADD_DETAILS,
       QTY_RECEIVED,
       NOTE,
       REPORT_USER,
       CREATED_DATE) ";

	
$insert_query=" SELECT   CM.SHIPMENT_ID, cm.STATE Status, ps.IMPORT_LC_SHIP_ID  Commercial_Inv_No, ifsapp.Supplier_API.Get_Vendor_name@PROD(cm.SUPPLIER_ID) Supplier_Name,
         PSP.ORDER_NO PO_Number, psp.LINE_NO,psp.RELEASE_NO,
         (Select trunc(DATE_ENTERED) from ifsapp.PURCHASE_ORDER_HIST@PROD poh where poh.order_no=  po.order_No and poh.HIST_OBJSTATE='Planned')  PO_Issuing_Date, ifsapp.Purchase_Order_Line_API.Get_Part_No@PROD(psp.ORDER_NO,psp.LINE_NO,psp.RELEASE_NO )  Part_no, ifsapp.Purchase_Order_Line_Part_API.Get_Description@PROD(psp.ORDER_NO,psp.LINE_NO,psp.RELEASE_NO)  Part_Description ,
         trunc(po.FBUY_UNIT_PRICE,4) Unit_Price, po.CURRENCY_CODE Currency, 
         ps." . '"CF$_C_CURR_RATE"' . " Curr_Conv, trunc(NVL(psp." . '"CF$_C_CHG_AMOUNT"' . ",0),4) Landed_Cost_BDT, 
          round( ( trunc( NVL(psp." . '"CF$_C_CHG_AMOUNT"' . ",0),4)/ps." . '"CF$_C_CURR_RATE"' . ") / (psp.PURCH_QTY_TO_RECEIVE  ) ,2)Landed_Cost_USD_EUR_Per_Unit,
         ifsapp.Purchase_Order_Line_API.Get_Buy_Qty_Due@PROD(psp.ORDER_NO,psp.LINE_NO,psp.RELEASE_NO) Po_Quantity,psp.PURCH_QTY_TO_RECEIVE   Qty_In_Transit,
         ifsapp.PURCHASE_ORDER_LINE_API.Get_Buy_Unit_Meas@PROD(PSP.ORDER_NO,PSP.LINE_NO,PSP.RELEASE_NO) Purch_UoM,
         ps.BL_NO ,ifsapp.PURCHASE_ORDER_API.GET_WANTED_RECEIPT_DATE@PROD(PO.ORDER_NO) Req_Ex_Factory_Dt , plp." . '"CF$_PSI_APPROVAL_DATE"' . " PSI_APPROVAL_DATE, 
         plp." . '"CF$_SUP_DEL_DATE"' . " EX_Factory_Date_Per_PI, ps.COMMERCIAL_INV_DATE  Commercial_Inv_Date , ps.COMMERCIAL_INV_DATE  - plp." . '"CF$_SUP_DEL_DATE"' . "  Delivery_Performance , ps.BL_DATE  Etd,ps.ETA_DATE  ETA, 
         ps.SHIPMENT_DATE  Tentative_Dlv_Dt_At_Fac,ps." . '"CF$_OUT_ANCHO_DT"' . "  Outer_Anchorage, ps." . '"CF$_BERTHING_DT"' . "  Berthing,ps." . '"CF$_ETA_KALIT_DT"' . "  ETA_Kalitola ," . '"CF$_ETA_PETR_DT"' . "  ETA_Petrapole ,
         " . '"CF$_ACTUAL_ARRIVAL_DATE"' . "  Actual_Arrival_Date, " . '"CF$_DOCS_RECV_DATE"' . "  Docs_Recv_Date, " . '"CF$_DOC_HO_TO_CNF"' . "   Doc_Ho_To_Cnf, " . '"CF$_CUS_CLEAREANCE_DATE"' . "  Cus_Cleareance_Date,
         " . '"CF$_ACT_DEL_AT_FACT"' . "  Act_Del_Date_At_Fact , ifsapp.Purchase_Order_API.Get_Lc_Number@PROD(psp.ORDER_NO) Lc_Number,
         ifsapp.PURCHASE_ORDER_API.Get_Lc_Est_Date@PROD(PSP.ORDER_NO ) Lc_Date,
         ps.MODE_OF_SHIPMENT Mode_Of_Shipment , pai.NOTE1 Season, ps.ADD_DETAILS  ,psp." . '"CF$_C_QTY_RECEIVED"' . "  QTY_RECEIVED,ps.NOTE, '$P_USER' REPORT_USER,sysdate CREATED_DATE
           
from ifsapp.C_MULTI_SITE_SHIPMENT@PROD cm 
        left outer join ifsapp.PURINV_SHIPMENTS_CFV@PROD ps on CM.SHIPMENT_ID=PS.SHIPMENT_ID 
        left outer join ifsapp.C_SHIPMENT_LINES_CFV@PROD psp on CM.SHIPMENT_ID= PSP.SHIPMENT_ID , ifsapp.PURCHASE_ORDER_LINE_ALL@PROD po , ifsapp.PURCH_ADDITIONAL_INFO_cfv@PROD pai,
ifsapp.PURCHASE_ORDER_LINE_PART_cfv@PROD plp, ifsapp.C_SHIPMENT_VALID_SITES@PROD css 
 
where   css.SHIPMENT_ID=CM.SHIPMENT_ID and  UPPER(css.CONTRACT ) in('UNIT1','CDUNT','JTUNT') and PO.CONTRACT=css.CONTRACT
            and PO.ORDER_NO=psp.ORDER_NO and PO.LINE_NO=psp.LINE_NO and PO.RELEASE_NO=psp.RELEASE_NO and PO.ORDER_NO=PAI.ORDER_NO
            and plp.ORDER_NO=PO.ORDER_NO and PLP.LINE_NO=PO.LINE_NO and PLP.RELEASE_NO=PO.RELEASE_NO
            and  trunc(ps.SHIPMENT_DATE)   between to_date('$P_FROM_DATE','YYYY-MM-DD') and to_date('$P_TO_DATE','YYYY-MM-DD') 
            and PS.SHIPMENT_ID like nvl('$P_SHIPMENT_ID','%')
            and ifsapp.Supplier_API.Get_Vendor_name@PROD (cm.SUPPLIER_ID ) like  nvl('$P_SUPPLIER_NAME','%') 
            and PSP.ORDER_NO like  nvl('$P_PURCHASE_ORDER','%')
            and ifsapp.Purchase_Order_Line_API.Get_Part_No@PROD(psp.ORDER_NO,psp.LINE_NO,psp.RELEASE_NO ) like   nvl('$P_PART_NO','%')";
	
	$stid = oci_parse($Oconn, $insert_query);
    $x    = oci_execute($stid);
    $array  = array();
    $x    = 0;
    
	
	$thead="";
	$tbody="";

	$string="";

    while ($row = oci_fetch_array($stid, OCI_ASSOC + OCI_RETURN_NULLS)) {
        $x++;
		
$UNIT_PRICE=$row['UNIT_PRICE'];
$TENTATIVE_DLV_DT_AT_FAC=$row['TENTATIVE_DLV_DT_AT_FAC'];
$SUPPLIER_NAME=$row['SUPPLIER_NAME'];
$STATUS=$row['STATUS'];
$SHIPMENT_ID=$row['SHIPMENT_ID'];
$SEASON=$row['SEASON'];
$REQ_EX_FACTORY_DT=$row['REQ_EX_FACTORY_DT'];
$REPORT_USER=$row['REPORT_USER'];
$RELEASE_NO=$row['RELEASE_NO'];
$QTY_RECEIVED=$row['QTY_RECEIVED'];
$QTY_IN_TRANSIT=$row['QTY_IN_TRANSIT'];
$PURCH_UOM=$row['PURCH_UOM'];
$PSI_APPROVAL_DATE=$row['PSI_APPROVAL_DATE'];
$PO_QUANTITY=$row['PO_QUANTITY'];
$PO_NUMBER=$row['PO_NUMBER'];
$PO_ISSUING_DATE=$row['PO_ISSUING_DATE'];
$PART_NO=$row['PART_NO'];
$PART_DESCRIPTION=str_replace('--','', $row['PART_DESCRIPTION']);
$OUTER_ANCHORAGE=$row['OUTER_ANCHORAGE'];
$NOTE=$row['NOTE'];
$MODE_OF_SHIPMENT=$row['MODE_OF_SHIPMENT'];
$LINE_NO=$row['LINE_NO'];
$LC_NUMBER=$row['LC_NUMBER'];
$LC_DATE=$row['LC_DATE'];
$LANDED_COST_USD_EUR_PER_UNIT=$row['LANDED_COST_USD_EUR_PER_UNIT'];
$LANDED_COST_BDT=$row['LANDED_COST_BDT'];
$EX_FACTORY_DATE_PER_PI=$row['EX_FACTORY_DATE_PER_PI'];
$ETD=$row['ETD'];
$ETA_PETRAPOLE=$row['ETA_PETRAPOLE'];
$ETA_KALITOLA=$row['ETA_KALITOLA'];
$ETA=$row['ETA'];
$DOCS_RECV_DATE=$row['DOCS_RECV_DATE'];
$DOC_HO_TO_CNF=$row['DOC_HO_TO_CNF'];
$DELIVERY_PERFORMANCE=$row['DELIVERY_PERFORMANCE'];
$CUS_CLEAREANCE_DATE=$row['CUS_CLEAREANCE_DATE'];
$CURRENCY=$row['CURRENCY'];
$CURR_CONV=$row['CURR_CONV'];
$CREATED_DATE=$row['CREATED_DATE'];
$COMMERCIAL_INV_NO=$row['COMMERCIAL_INV_NO'];
$COMMERCIAL_INV_DATE=$row['COMMERCIAL_INV_DATE'];
$BL_NO=$row['BL_NO'];
$BERTHING=$row['BERTHING'];
$ADD_DETAILS=$row['ADD_DETAILS'];
$ACTUAL_ARRIVAL_DATE=$row['ACTUAL_ARRIVAL_DATE'];
$ACT_DEL_DATE_AT_FACT=$row['ACT_DEL_DATE_AT_FACT'];

$string = " SELECT 
'$UNIT_PRICE' UNIT_PRICE,
'$TENTATIVE_DLV_DT_AT_FAC' TENTATIVE_DLV_DT_AT_FAC,
'$SUPPLIER_NAME' SUPPLIER_NAME,
'$STATUS' STATUS,
'$SHIPMENT_ID' SHIPMENT_ID,
'$SEASON' SEASON,
'$REQ_EX_FACTORY_DT' REQ_EX_FACTORY_DT,
'$REPORT_USER' REPORT_USER,
'$RELEASE_NO' RELEASE_NO,
'$QTY_RECEIVED' QTY_RECEIVED,
'$QTY_IN_TRANSIT' QTY_IN_TRANSIT,
'$PURCH_UOM' PURCH_UOM,
'$PSI_APPROVAL_DATE' PSI_APPROVAL_DATE,
'$PO_QUANTITY' PO_QUANTITY,
'$PO_NUMBER' PO_NUMBER,
'$PO_ISSUING_DATE' PO_ISSUING_DATE,
'$PART_NO' PART_NO,
'$PART_DESCRIPTION' PART_DESCRIPTION,
'$OUTER_ANCHORAGE' OUTER_ANCHORAGE,
'$NOTE' NOTE,
'$MODE_OF_SHIPMENT' MODE_OF_SHIPMENT,
'$LINE_NO' LINE_NO,
'$LC_NUMBER' LC_NUMBER,
'$LC_DATE' LC_DATE,
'$LANDED_COST_USD_EUR_PER_UNIT' LANDED_COST_USD_EUR_PER_UNIT,
'$LANDED_COST_BDT' LANDED_COST_BDT,
'$EX_FACTORY_DATE_PER_PI' EX_FACTORY_DATE_PER_PI,
'$ETD' ETD,
'$ETA_PETRAPOLE' ETA_PETRAPOLE,
'$ETA_KALITOLA' ETA_KALITOLA,
'$ETA' ETA,
'$DOCS_RECV_DATE' DOCS_RECV_DATE,
'$DOC_HO_TO_CNF' DOC_HO_TO_CNF,
'$DELIVERY_PERFORMANCE' DELIVERY_PERFORMANCE,
'$CUS_CLEAREANCE_DATE' CUS_CLEAREANCE_DATE,
'$CURRENCY' CURRENCY,
'$CURR_CONV' CURR_CONV,
'$CREATED_DATE' CREATED_DATE,
'$COMMERCIAL_INV_NO' COMMERCIAL_INV_NO,
'$COMMERCIAL_INV_DATE' COMMERCIAL_INV_DATE,
'$BL_NO' BL_NO,
'$BERTHING' BERTHING,
'$ADD_DETAILS' ADD_DETAILS,
'$ACTUAL_ARRIVAL_DATE' ACTUAL_ARRIVAL_DATE,
'$ACT_DEL_DATE_AT_FACT' ACT_DEL_DATE_AT_FACT
FROM DUAL ";



	//$string2= substr($string,0, strlen($string)-10);

	$query_xyz=" INSERT INtO TEMP_PO (
		UNIT_PRICE,
TENTATIVE_DLV_DT_AT_FAC,
SUPPLIER_NAME,
STATUS,
SHIPMENT_ID,
SEASON,
REQ_EX_FACTORY_DT,
REPORT_USER,
RELEASE_NO,
QTY_RECEIVED,
QTY_IN_TRANSIT,
PURCH_UOM,
PSI_APPROVAL_DATE,
PO_QUANTITY,
PO_NUMBER,
PO_ISSUING_DATE,
PART_NO,
PART_DESCRIPTION,
OUTER_ANCHORAGE,
NOTE,
MODE_OF_SHIPMENT,
LINE_NO,
LC_NUMBER,
LC_DATE,
LANDED_COST_USD_EUR_PER_UNIT,
LANDED_COST_BDT,
EX_FACTORY_DATE_PER_PI,
ETD,
ETA_PETRAPOLE,
ETA_KALITOLA,
ETA,
DOCS_RECV_DATE,
DOC_HO_TO_CNF,
DELIVERY_PERFORMANCE,
CUS_CLEAREANCE_DATE,
CURRENCY,
CURR_CONV,
CREATED_DATE,
COMMERCIAL_INV_NO,
COMMERCIAL_INV_DATE,
BL_NO,
BERTHING,
ADD_DETAILS,
ACTUAL_ARRIVAL_DATE,
ACT_DEL_DATE_AT_FACT
 )   ".$string;


//echo "<hr/><br/><br/>". $x;

  $query_xyz=trim($query_xyz);



	$stmt_INS = oci_parse($Oconn, $query_xyz);
	oci_execute($stmt_INS);

}
	oci_commit($Oconn);

	

	
$query="SELECT SHIPMENT_ID,STATUS,COMMERCIAL_INV_NO,SUPPLIER_NAME,PO_NUMBER,LINE_NO,RELEASE_NO,PO_ISSUING_DATE,
PART_NO,PART_DESCRIPTION,UNIT_PRICE,CURRENCY,CURR_CONV,LANDED_COST_BDT,LANDED_COST_USD_EUR_PER_UNIT,
PO_QUANTITY,QTY_IN_TRANSIT,PURCH_UOM,BL_NO,REQ_EX_FACTORY_DT,PSI_APPROVAL_DATE,EX_FACTORY_DATE_PER_PI,
COMMERCIAL_INV_DATE,DELIVERY_PERFORMANCE,ETD,ETA,TENTATIVE_DLV_DT_AT_FAC,OUTER_ANCHORAGE,BERTHING,
ETA_KALITOLA,ETA_PETRAPOLE,ACTUAL_ARRIVAL_DATE,DOCS_RECV_DATE,DOC_HO_TO_CNF,CUS_CLEAREANCE_DATE,
ACT_DEL_DATE_AT_FACT,LC_NUMBER,LC_DATE,MODE_OF_SHIPMENT,ADD_DETAILS,QTY_RECEIVED,NOTE,
REPORT_USER,
LISTAGG (CASE WHEN ROWNUM <= 4000 THEN ORDER_NO ELSE NULL END, ',')WITHIN GROUP (ORDER BY ORDER_NO)ORDER_NO,
PR_NUMBER,PR_LINE_NO,PR_RELEASE_NO,PO_NO,PO_LINE,PO_RELEASE

FROM 
(   
SELECT 
	SHIPMENT_ID,STATUS,COMMERCIAL_INV_NO,SUPPLIER_NAME,PO.PO_NUMBER,PO.LINE_NO,PO.RELEASE_NO,PO_ISSUING_DATE,PO.PART_NO,PART_DESCRIPTION,UNIT_PRICE,CURRENCY,CURR_CONV,
	LANDED_COST_BDT,LANDED_COST_USD_EUR_PER_UNIT,PO_QUANTITY,QTY_IN_TRANSIT,PURCH_UOM,BL_NO,REQ_EX_FACTORY_DT,PSI_APPROVAL_DATE,EX_FACTORY_DATE_PER_PI,
	COMMERCIAL_INV_DATE,DELIVERY_PERFORMANCE,ETD,ETA,TENTATIVE_DLV_DT_AT_FAC,OUTER_ANCHORAGE,BERTHING,
	ETA_KALITOLA,ETA_PETRAPOLE,ACTUAL_ARRIVAL_DATE,DOCS_RECV_DATE,DOC_HO_TO_CNF,CUS_CLEAREANCE_DATE,ACT_DEL_DATE_AT_FACT,LC_NUMBER,LC_DATE,MODE_OF_SHIPMENT
	,ADD_DETAILS,QTY_RECEIVED,NOTE,REPORT_USER,
	SO.order_no, SO.PR_NUMBER,SO.PR_LINE_NO,SO.PR_RELEASE_NO, SO.po_no, SO.po_line, SO.po_release
	
FROM    TEMP_PO PO
LEFT OUTER JOIN

( 
select    order_no, som.PR_NUMBER,som.LINE_NO PR_LINE_NO,som.RELEASE_NO PR_RELEASE_NO, som.po_no, som.po_line, som.po_release

from  SHOP_MATERIAL_ORDER_UPLOAD som
inner join SHOP_MATERIAL_ALLOC_UIV_RAW sma
on  SOM.BATCH_NO=SMA.BATCH_NO and sma.PART_NO=som.PART_NO
) SO
ON PO.PO_NUMBER= SO.PO_NO
AND PO.LINE_NO= SO.po_line
AND PO.RELEASE_NO=SO.po_release 

and  Tentative_Dlv_Dt_At_Fac   between to_date('$P_FROM_DATE','yyyy-mm-dd') and to_date('$P_TO_DATE','yyyy-mm-dd')
and PO.SUPPLIER_NAME like  nvl('$P_SUPPLIER_NAME','%') 
and PO.PO_NUMBER like  nvl('$P_PURCHASE_ORDER','%')
and PO.PART_NO like   nvl('$P_PART_NO','%')
)
WHERE REPORT_USER='$P_USER'

GROUP BY 
SHIPMENT_ID,STATUS,COMMERCIAL_INV_NO,SUPPLIER_NAME,PO_NUMBER,LINE_NO,RELEASE_NO,PO_ISSUING_DATE,
PART_NO,PART_DESCRIPTION,UNIT_PRICE,CURRENCY,CURR_CONV,LANDED_COST_BDT,LANDED_COST_USD_EUR_PER_UNIT,
PO_QUANTITY,QTY_IN_TRANSIT,PURCH_UOM,BL_NO,REQ_EX_FACTORY_DT,PSI_APPROVAL_DATE,EX_FACTORY_DATE_PER_PI,
COMMERCIAL_INV_DATE,DELIVERY_PERFORMANCE,ETD,ETA,TENTATIVE_DLV_DT_AT_FAC,OUTER_ANCHORAGE,BERTHING,
ETA_KALITOLA,ETA_PETRAPOLE,ACTUAL_ARRIVAL_DATE,DOCS_RECV_DATE,DOC_HO_TO_CNF,CUS_CLEAREANCE_DATE,
ACT_DEL_DATE_AT_FACT,LC_NUMBER,LC_DATE,MODE_OF_SHIPMENT,ADD_DETAILS,QTY_RECEIVED,NOTE,
REPORT_USER,PR_NUMBER,PR_LINE_NO,PR_RELEASE_NO,PO_NO,PO_LINE,PO_RELEASE";



	$stid = oci_parse($Oconn, $query);
    $x    = oci_execute($stid);
    $array  = array();
    $x    = 0;
    
	
	$thead="";
	$tbody="";

    while ($row = oci_fetch_array($stid, OCI_ASSOC + OCI_RETURN_NULLS)) {
        $x++;
		$array[]=$row;   

		if($x==1){
			$thead.='<tr>';
			foreach($row as $key=>$value){
				$thead.='<th>'.$key.'</th>';
			}
			$thead.='</tr>';
		}

		$tbody.='<tr>';
			foreach($row as $key=>$value){
				$tbody.='<td>'.$value.'</td>';
			}
			$tbody.='</tr>';

	}
		


	$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']="SHOP_MATERIAL_ORDER_SUBMIT";
		$_SESSION[$_SESSION['SESS_MEMBER_ID'].'ARRAY']=$array;

		?>


<div class="sidebar">
	<ul>
		<li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>

	</ul>
</div>

<div class="main-area">
	<div class="table-content">

		<div class="table-responsive">

			<?php if($x==0){
					echo "No Data Found";
			}else{
				?>
		<h4> Click here to <a  href="write_excel_array.php"><strong>Download Excel</strong></a> if not started automatically. </h4>

		 <table class="table table-bordered table-condensed" id="datatable-3">
			<thead><?php echo $thead; ?></thead>
			<tbody><?php echo $tbody; ?></tbody>
		</table>
		
		</div>
		</div>
		</div>
		<?php
		}

		oci_close($Oconn);
	





}