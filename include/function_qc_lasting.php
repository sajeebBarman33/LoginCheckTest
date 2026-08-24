<?php

if(isset($_GET["token"]) && $_GET["token"]=="random_qc_delete_item" ){
	
	$result=0;
		 require "../admin/connOracle.php";
		 $identity   = $_GET["identity"];
		$Query = "delete from qc_packing where IDENTITY='".$identity."'";
		$stid = oci_parse($OconnIQC, $Query);
        oci_execute($stid);
		
		if(!oci_error()){
			$result=1;
		}
		
		echo $result;
		
		exit;
        
}

if(isset($_GET["token"]) && $_GET["token"]=="json_qc_data" ){
	
	
		 require "../admin/connOracle.php";
		 $P_DATE_FROM   = $_GET["fromdate"];
		 $P_DATE_TO   = $_GET["todate"];
	
	$Query = " select IDENTITY ,LINE_NO  ,  ORDER_NO,SHOE_SIZE,QUANTITY,UOM,REMARKS reason,SHIFT,trunc(REPORT_DATE)  REPORT_DATE, trunc(CREATED_DATE) CREATED_DATE    ,IQC_USER,
             random_qty,IMAGE_PATH FROM qc_packing WHERE REPORT_DATE BETWEEN TO_DATE('".$P_DATE_FROM."','mm/dd/yyyy') AND TO_DATE('".$P_DATE_TO."','mm/dd/yyyy') order by identity";
	    $stid = oci_parse($OconnIQC, $Query);
        oci_execute($stid);
        
		$result=array();
		 while ($row = oci_fetch_array($stid, OCI_ASSOC + OCI_RETURN_NULLS)) {
			 $result[]=$row;
		 }
		 
		 
		echo json_encode($result);
	
	exit;
}

if(isset($_GET["token"]) && $_GET["token"]=="list_remarks" ){
	
	 require "../admin/connection.php";
	
	$Query = "select distinct  checking_area ID, checking_area DESCRIPTION  from (
select material_checking_area checking_area from 
dbo.tbl_ins_material_checking_area
UNION ALL
select Workmanship_checking_area checking_area from 
dbo.tbl_ins_Workmanship_checking_area
) x";
 $r=odbc_exec($conn_db,$Query);
 
        
		$result=array();
		 while (odbc_fetch_row($r)) {
			 
			 $res["ID"]=odbc_result($r,"ID");
			 $res["DESCRIPTION"]=odbc_result($r,"DESCRIPTION");
			 
			 $result[]=$res;
		 }
		echo json_encode($result);
	
	exit;
}


if(isset($_GET["token"]) && $_GET["token"]=="list_remarks_onno_gula" ){
	
	 require "../admin/connOracle.php";
	
	$Query = "select ID, DESCRIPTION from QC_BS_REMARKS WHERE STATUS='A'";
	    $stid = oci_parse($OconnIQC, $Query);
        oci_execute($stid);
        
		$result=array();
		 while ($row = oci_fetch_array($stid, OCI_ASSOC + OCI_RETURN_NULLS)) {
			 $result[]=$row;
		 }
		echo json_encode($result);
	
	exit;
}

	
if(isset($_GET["token"]) && $_GET["token"]=="check_order_no" && isset($_GET["order_no"])){
	
	 require "../admin/connOracle.php";
	
	$order_no=$_GET["order_no"];
	$Query = "SELECT ORDER_NO, SHOE_SIZE from ifsapp.SHOP_ORD_SHOE_SIZE_DTL@prod where UPPER(order_no) ='".$order_no."'";
	    $stid = oci_parse($Oconn, $Query);
        oci_execute($stid);
        
		$result=array();
		 while ($row = oci_fetch_array($stid, OCI_ASSOC + OCI_RETURN_NULLS)) {
			 $result[]=$row;
		 }
		echo json_encode($result);
	
	exit;
}
function random_qc_entry_form(){
	
	$date = new DateTime();
$date->sub(new DateInterval('P1D'));
$yesterday= $date->format('m/d/Y');

	?>


<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css" rel="stylesheet" type="text/css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>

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
                <div style="padding:1px;">
                    
                </div>

            </div>		
            <div class="container-fluid">

<form id="myform" method="POST" action="home_qc.php" enctype = "multipart/form-data">
<input type="hidden" name="sql" value="random_qc_entry_form_submit"/>
<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
    <div class=" panel panel-default">
        <div class="panel-heading">
            <h2>Random QC</h2>
        </div>
        <br />
        <div class="panel-body">
            
            <div class="row-fluid panel-heading alert-info">
                <div class="row ">
                    <div class="col-lg-4">
                        Reporting Date
                        <input type="text" name="report_Date" id="start_datepicker" value="<?php echo $yesterday;?>" />
                    </div>
                    <div class="col-lg-4">
                        Shift
                        <select name="shift" id="shift" required>
                            <option value="">Select</option>
                            <option value="SHIFT-A">SHIFT-A</option>
                            <option value="SHIFT-B">SHIFT-B</option>
                            <option value="SHIFT-C">SHIFT-C</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

            <table class="table table-bordered table-condensed" id="myTable">
                <thead>
                    <tr>
                        <th width="10%">Production Line</th>
                        <th width="15%">Shop Order</th>
                        <th width="10%">Size </th>
                        <th width="10%">Quantity</th>
                        <th width="10%">Random Check Qty</th>
                        <th width="20%">Reason</th>
                        <th width="15%">Image</th>
                        <th width="10%" colspan="2">Action</th>
                    </tr>
                    <tr></tr>
                </thead>
                <tbody id="report_param"></tbody>
            </table>
            <br />
            <input type="submit" value="Save" id="Save" class="btn btn-primary btn-sm pull-right" />
        </div>

    </div>

</div>
</div>
</div>

    <script>

        $('document').ready(function () {

            //alert("hi");

            $('#start_datepicker').datepicker();

            $("body").toggleClass("sidebar-toggled");
            $(".sidebar").toggleClass("toggled");

            myFunction();

            list_remarks();

            $("#report_param").find(".form-control").css("padding", "-5px"); 

        });


    
        $("#myTable").on('change', '.Shop_Order', function () {

            var cells = $(this).closest('tr').children('td');
            var shopOrder = "";
            var value1 = $(this).val();
            //alert(value1);
            if (value1 == "") {
                $(this).focus();
            } else {
                var item = $(this);
                shopOrder = shop_order_check(item);
            }

        });
		
		var rowid=1;

        function myFunction() {
            var i;
            var row = "";
			var remarks="";
            for (i = 0; i < 1; i++) {
                row = '<tr id='+rowid+'>';
                row += '<td><select name="Line_No[]" id="Line_No" class="form-control line_no" required  ><option value="">Select</option><option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option><option value="6">6</option><option value="7">7</option><option value="8">8</option><option value="9">9</option><option value="10">10</option><option value="11">11</option><option value="12">12</option><option value="13">13</option><option value="14">14</option></select></td>';
                row += '<td><input type="text" name="Shop_Order[]" required class="Shop_Order form-control" style="display: block;  width: 100%;  min-width:100px;" ></td>';
                row += '<td><span class="size_load"></span><select name="size[]" required class="size form-control" required></select></td>';
                row += '<td><input type="number" required name="qty[]" min="1" class="qty" style="display: block;  width: 100%;" ></td>';
                row += '<td><input type="number" name="Defective_Qty[]"  required  id="Defective_Qty" min="1"  style="display: block;  width: 100%;" ></td>';
                row += '<td><select name="remarks[]" class="remarks select" style="width: 100%" id="remarks_'+rowid+'" required></select></td>';
                row += '<td><input type="file" name="Image[]" id="Image"  style="display: block;  width: 100%;" accept="image/*"  ></td>';
                row += '<td><button type="button" class=" btn-mini btn-link add"><i class="fa fa-plus"></i> </button></td>';
                row += '<td><button type="button" class=" btn-mini btn-link remove"><i class="fa fa-minus"></i> </button></td></tr>';
                $("#report_param").append(row);
				
				list_remarks('remarks_'+rowid,remarks);
				
				rowid++;
            }
        }


        function list_remarks(item_id, remarks) {
            console.log(remarks);
		   
		  // alert(item_id);

            $.ajax({
                 url: 'include/function_qc_lasting.php',
                type: 'GET',
				data:{token:"list_remarks"},
                dataType: 'json',
				
                success: function (d) {
					
                    var Merchanctg = '<option value="">Select</option>';
                    $.each(d, function (i, val) {
						
						if(remarks==val.DESCRIPTION){
                        Merchanctg += '<option value="' + val.ID + '" selected>' + val.DESCRIPTION + '</option>';
						}else{
						Merchanctg += '<option value="' + val.ID + '">' + val.DESCRIPTION + '</option>';	
						}
                    });
                    $("#"+item_id).append(Merchanctg);
					
                }, complete:function(){
					$("#"+item_id).select2();
					
				}
            });

        }

		
        $("body").on("click", ".add", function () {
			var rows=document.getElementById('report_param').getElementsByTagName('tr');
			var index=rows.length+1;
			clonerow=rows[rows.length-1].cloneNode(true);
			//$("#report_param").append(clonerow);
			
			var rid=$(this).closest("tr").attr("id");
			
			var Shop_Order=$("#"+rid).find(".Shop_Order").val();
			var line_no=$("#"+rid).find(".line_no").children("option:selected").val();
			var remarks=$("#"+rid).find(".remarks").children("option:selected").val();
						
			rowid++; 
					
	     var row = "";
            row = '<tr id='+rowid+'>';
            row += '<td><select name="Line_No[]" id="Line_No'+rowid+'" class="form-control line_no" required  ><option value="">Select</option>';
			for(x=1;x<15;x++){
				if(x==line_no){
					row +='<option value="'+x+'" selected>'+x+'</option>';
				}else{
					row +='<option value="'+x+'">'+x+'</option>';
				}
				
			}
			
			
			row +='</select></td>';
                row += '<td><input type="text" name="Shop_Order[]" required class="Shop_Order form-control" style="display: block;  width: 100%;  min-width:100px;"  value="'+Shop_Order+'"></td>';
                row += '<td><span class="size_load"></span><select name="size[]" required class="size form-control" required></select></td>';
                row += '<td><input type="number" required name="qty[]" min="1" class="qty" style="display: block;  width: 100%;" ></td>';
                row += '<td><input type="number" name="Defective_Qty[]"  required  id="Defective_Qty" min="1"  style="display: block;  width: 100%;" ></td>';
                row += '<td><select name="remarks[]" class="remarks select" style="width: 100%" id="remarks_'+rowid+'" required></select></td>';
                row += '<td><input type="file" name="Image[]" id="Image"  style="display: block;  width: 100%;" accept="image/*"  ></td>';
                row += '<td><button type="button" class=" btn-mini btn-link add"><i class="fa fa-plus"></i> </button></td>';
                row += '<td><button type="button" class=" btn-mini btn-link remove"><i class="fa fa-minus"></i> </button></td></tr>';
			
            $("#report_param").append(row);
			list_remarks('remarks_'+rowid, remarks);
			
			var item=$("#"+rowid).find(".Shop_Order");
			shop_order_check(item);
			
			
        });
		
			
        $("body").on("click", ".remove", function () {
            var row = $(this).closest("tr");
            $.when(remove_row(row));

        })

        function remove_row(row) {
			var rows=document.getElementById('report_param').getElementsByTagName('tr');
			var index=rows.length;
			if (index==1)
			{
				alert("This row can't be deleted");
			}
			else
			{
			row.remove();	
			}
            
        }

     

        function shop_order_check(item) {
            var orderno = item.val();
            $.ajax({
                url: 'include/function_qc_lasting.php',
                type: 'GET',
                dataType: 'json',
				beforeSend:function(){
					item.closest("tr").find(".size_load").html('<i class="fa fa-spinner fa-spin"></i> Loading..');
				},
                data: { token:"check_order_no", order_no: orderno },
                success: function (d) {
					
					
					console.log(d.length);
					
					
                    if (d.length == 0) {
                        alert("This order no does not exist in IFS. Please select correctly");

                        $(".add").attr("disabled", true);
                        $("#Save").attr("disabled", true);
                        item.closest("tr").find(".size").html("");
                    }
                    else {
                        $(".add").attr("disabled", false);
                        $("#Save").attr("disabled", false);


                                item.closest("tr").find(".size").html("");
                                var Merchanctg = '<option value="">Select</option>';
                                $.each(d, function (i, val) {
                                    
                                    Merchanctg += '<option value="' + val.SHOE_SIZE + '">' + val.SHOE_SIZE + '</option>';
                                });

                             
                                item.closest("tr").find(".size").html(Merchanctg);
                                    

                     

                    }
					
					item.closest("tr").find(".size_load").html('');
				
                }
            });
        }

  

    </script>


	<?php
}


function random_qc_entry_form_submit(){
	
	  $user_id = $_SESSION['SESS_MEMBER_ID'];

		if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg = "Form Already Submitted ";
			
			echo '<script type="text/javascript" language="javascript">
					alert("Already Submitted");
			</script>';
			return false;
		endif;

	
	
    require "admin/connOracle.php";
	
	$operation_result=0;
	
	$P_SHIFT   = $_POST["shift"];
	$P_REPORT_DATE   = $_POST["report_Date"];
	
    
    //Insert data packing qc
    
    
	
	//print_r($_POST);
	$sql="";
	
	foreach($_POST["Shop_Order"] as $k=>$v){
	
	$sql = 'BEGIN SP_QC_PACKING_INSERT(:P_LINE_NO,:P_ORDER_NO,:P_SHOE_SIZE,:P_QUANTITY,:P_RANDOM_QTY,:P_REMARKS,:P_SHIFT,:P_REPORT_DATE,:P_IQC_USER, :P_IMAGE_PATH ); END;';
		 
    $P_LINE_NO   = $_POST["Line_No"][$k];
    $P_ORDER_NO   = $_POST["Shop_Order"][$k];
    $P_SHOE_SIZE   = $_POST["size"][$k];
	$P_QUANTITY   = $_POST["qty"][$k];
	$P_RANDOM_QTY   = $_POST["Defective_Qty"][$k];
	$P_REMARKS   = $_POST["remarks"][$k];
	$P_IQC_USER   = $user_id;
	$image_name="";
	
	
			if(isset($_FILES['Image'])){
					$name=$_FILES['Image']['name'][$k];
					if(strlen($name)>0){
						list($txt, $ext) = explode(".", $name);	
						
						$ext = explode('.', basename( $_FILES['Image']['name'][$k]));
						$target_path = "random_qc_image/";
						$image_name=uniqid(). "." . $ext[count($ext)-1]; 
						
						$target_path = $target_path.$image_name;
						
						
							
						if(move_uploaded_file($_FILES['Image']['tmp_name'][$k], $target_path)) {
						
						}						
					}
				
			}
			
			
	$P_IMAGE_PATH   =$image_name;

	
	//print_r($P_IMAGE_PATH);
	$stmt = oci_parse($OconnIQC, $sql);
    
    //  Bind the input parameter
    oci_bind_by_name($stmt, ':P_LINE_NO', $P_LINE_NO, 32);
	oci_bind_by_name($stmt, ':P_ORDER_NO', $P_ORDER_NO, 32);
	oci_bind_by_name($stmt, ':P_SHOE_SIZE', $P_SHOE_SIZE, 32);
	oci_bind_by_name($stmt, ':P_QUANTITY', $P_QUANTITY, 32);
	oci_bind_by_name($stmt, ':P_RANDOM_QTY', $P_RANDOM_QTY, 32);
	oci_bind_by_name($stmt, ':P_REMARKS', $P_REMARKS, 32);
	oci_bind_by_name($stmt, ':P_SHIFT', $P_SHIFT, 32);
	oci_bind_by_name($stmt, ':P_REPORT_DATE', $P_REPORT_DATE, 32);
	oci_bind_by_name($stmt, ':P_IQC_USER', $P_IQC_USER, 32);
	oci_bind_by_name($stmt, ':P_IMAGE_PATH', $P_IMAGE_PATH, 32);
	
	    
	$x=oci_execute($stmt);
	}
	if(!oci_error()){
	oci_commit($OconnIQC);	
	$operation_result="Data Save Successfully";
	
	
	}else{
		oci_rollback($OconnIQC);
		$operation_result="Operation fail.";
	}
	
    oci_close($OconnIQC);
	
	echo '<script type="text/javascript" language="javascript">
					alert("'.$operation_result.'");
			</script>';
	
}



function random_qc_search(){
	
	$date = new DateTime();
	$date->sub(new DateInterval('P1D'));
	$yesterday= $date->format('m/d/Y');

	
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
            <div class="headerbar">
                <div style="padding:1px;">
                    
                </div>

            </div>		
            <div class="container-fluid">
			<div class="row-fluid">
			<div class="col-md-3">


				<div class=" panel panel-default">
					<div class="panel-heading">
						<h4>Random QC Result</h4>
					</div>
					<div class="panel-body">
					<table width="100%">
						<tr>
							<td><label>From Date</label></td>
							<td><label>To Date</label></td>
						</tr>
						<tr>
							<td>
							<input type="text" name="start_report_Date" class="form-control" id="start_datepicker" value="<?php echo $yesterday;?>"  autofocus required />
						</td>
							<td><input type="text" name="end_report_Date" class="form-control" id="end_datepicker" value="<?php echo $yesterday;?>"  required /></td>
						</tr>
						</table>
						

					</div>
					<div class="panel-footer">
					
						<input type="button" value="Search" id="btnQuery" class="btn btn-primary form-control" />

						</div>

				</div>

			</div>
		
    </div>
	<div class="col-md-9 panel panel-default">
	
	 <div class="panel-body table-responsive ">
                    <table id="qc_data_table" class="table table-condensed table-bordered"></table>
                </div>
			</div>
		</div>
	</div>
	
	
    <script>

        $('document').ready(function () {

            $('#start_datepicker').datepicker();
            $('#end_datepicker').datepicker();

            $("body").toggleClass("sidebar-toggled");
            $(".sidebar").toggleClass("toggled");


            $("body").on("click", "#btnQuery", function () {
                

                var fromdate = $(start_datepicker).val();
                var todate = $(end_datepicker).val();
				
				//alert("click lache");
				
                $("#qc_data_table").html("");
                load_data();          
            });
           
            function load_data() {
                var fromdate = $(start_datepicker).val();
                var todate = $(end_datepicker).val();
                

                //alert("load data");
                $.ajax({
                    url: 'include/function_qc_lasting.php',
                    type: 'GET',
                    dataType: 'json',
                    data: {"token":"json_qc_data", fromdate: fromdate, todate: todate },
					beforeSend:function(){
						$("#qc_data_table").html('<h1><i class="fa fa-spinner fa-spin"></i> Loading Please wait...</h1>');
					},
                    success: function (result) {
						
                        // alert(d);
                        var d = result;
                        //alert(d);
                        if (d == "") {
                            alert('Data not found');
                            // return;
                        }
                        //console.log(d);
                        $("#qc_data_table").html("");

                        var param_field = "";
						
						console.log(d[0].length);
						var obj= d[0].length;

                        param_field += '<thead ><tr>';
                        param_field += '<th>Action</th>';
                        $.each(d[0], function (k, v) {
                            param_field += '<th>' + k.replace("QTY_SIZE_", "").replace("_", " ") + '</th>';
                        })

                        param_field += '</tr></thead<tbody>';

                        $.each(d, function (i, val) {
                            param_field += '<tr id="' + i + '">';
                            param_field += '<td><button type="button" id="' + val["IDENTITY"] + '" class="btn btn-danger remove_item"><i class="fa fa-times"></i></button></td>';
                            $.each(val, function (k, v) {
                                param_field += '<td><input type="hidden" name="ParameterName2" value="' + v + '">' + v + '</td>';
                            })
                            param_field += '</tr>';
                        });

                        param_field += '</tbody></table>';

                        $("#qc_data_table").append(param_field);
                    }
                });

            };


            $("body").on("click", ".remove_item", function () {
                var identity = $(this).attr("id");
               // alert(identity);
                $.ajax({
                    url: 'include/function_qc_lasting.php',
                    data: { "identity": identity, token:"random_qc_delete_item" },
                    success: function (result) {
                        if (result == 1)
                        {
                            alert("Data deleted successfully");
                            load_data();
                        }
                        else
                        {
                            alert("Operation Failed!");
                        }
                        }
                })
            })

        });



    </script>
		
	<?php
	
}

