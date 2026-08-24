<?php
if (isset ( $_POST ['token'] ) && $_POST ['token'] == "shop_order_dtls") {
	
	$arr = array ();
	
	$shop_order_no = $_POST ['input'];
	
	include ("../admin/connection.php");
	
	$sql = "SELECT ordm.order_id,ordm.shop_order_no as shop_order_no, ordm.apex_sales_part , ordm.cust_po_no, ordm.last, isnull(ordm.cd_date,'') as cust_cd_date , isnull(ordm.cust_po_date,'') as cust_po_date , ordm.totalqty, ordm.price, ordm.cust_item_no, vqc.qc_req_code, vqc.defect_qty 
FROM tbl_released_order_om ordm
LEFT OUTER JOIN [view_qc_request_details] vqc ON ordm.shop_order_no=vqc.shop_order_no and vqc.qc_status<>0
where ordm.order_status=1 AND ordm.shop_order_no='$shop_order_no'";
	
	$res = odbc_exec ( $conn_db, $sql );
	
	$cFields = odbc_num_fields ( $res );
	
	$i = 0;
	if (odbc_num_rows ( $res ) > 0) {
		while ( odbc_fetch_row ( $res ) ) {
			$i ++;
			
			for($n = 1; $n <= $cFields; $n ++) {
				$field = odbc_field_name ( $res, $n );
				$cell = odbc_result ( $res, $n );
				$arr [$i] [$field] = $cell;
			}
		}
	} else {
		$arr [0] ['apex_sales_part'] = "";
	}
	
	echo json_encode ( $arr );
	
	return json_encode ( $arr );
	
	exit ();
}


if (isset ( $_POST ['token'] ) && $_POST ['token'] == "invoice_no_dtls") {
	
	$arr = array ();
	
	$invoice_no = $_POST ['input'];
	$cust_code = $_POST ['cust_code'];
	$season = $_POST ['season'];
	
	include ("../admin/connection.php");
	
	$sql = "SELECT ordm.order_id,ordm.shop_order_no as shop_order_no, ordm.apex_sales_part , ordm.cust_po_no, ordm.last, isnull(ordm.cd_date,'') as cust_cd_date , isnull(ordm.cust_po_date,'') as cust_po_date , ordm.totalqty, ordm.price, ordm.cust_item_no, vqc.qc_req_code, vqc.defect_qty, ICO.INVOICE_NO, ICOU.[SHIPMENT_ID],IST.[Ex_Factory_Date],ordm.cust_code,ordm.cust_name,IST.APEX_INV_NO, ICO.INVOICED_QTY
FROM tbl_released_order_om ordm
LEFT OUTER JOIN [view_qc_request_details] vqc ON ordm.shop_order_no=vqc.shop_order_no and vqc.qc_status<>0
LEFT OUTER JOIN [IFS_CUSTOMER_ORDER_INV_JOIN] ICO ON ICO.SHOP_ORDER = ordm.shop_order_no AND ICO.[IDENTITY] = ordm.cust_code
LEFT OUTER JOIN [IFS_CUSTOMER_ORDER_INV_HEAD_UIV] ICOU ON ICOU.[IDENTITY] = ICO.[IDENTITY] AND ICOU.[INVOICE_NO] = ICO.[INVOICE_NO]
LEFT OUTER JOIN [IFS_SHIPMENT] IST ON IST.[SHIPMENT_ID] = ICOU.[SHIPMENT_ID]
where ordm.order_status=1 AND ordm.cust_code='".$cust_code."' AND IST.APEX_INV_NO = '".$invoice_no."'";
	
	$res = odbc_exec ( $conn_db, $sql );
	
	$cFields = odbc_num_fields ( $res );
	
	$i = 0;
	if (odbc_num_rows ( $res ) > 0) {
		while ( odbc_fetch_row ( $res ) ) {
			$i ++;
			
			for($n = 1; $n <= $cFields; $n ++) {
				$field = odbc_field_name ( $res, $n );
				$cell = odbc_result ( $res, $n );
				$arr [$i] [$field] = $cell;
			}
		}
	} else {
		$arr [0] ['apex_sales_part'] = "";
	}
	
	echo json_encode ( $arr );
	
	return json_encode ( $arr );
	
	exit ();
}


if (isset ( $_GET ['details'] )) {
	include ("../admin/connection.php");
	
	$sql = "SELECT  order_id,shop_order_no, apex_sales_part , last FROM tbl_order";
	$res = odbc_exec ( $conn_db, $sql );
	
	$cFields = odbc_num_fields ( $res );
	
	$arr = array ();
	$i = 0;
	while ( odbc_fetch_row ( $res ) ) {
		for($n = 1; $n <= $cFields; $n ++) {
			$field = odbc_field_name ( $res, $n );
			$cell = odbc_result ( $res, $n );
			$arr [$i] [$field] = $cell;
		}
		$i ++;
	}
	
	echo json_encode ( $arr );
	
	return json_encode ( $arr );
	
	exit ();
}

?>

<link rel="stylesheet" href="../jqwidgets/styles/jqx.base.css"
	type="text/css" />
<link rel="stylesheet" href="../jqwidgets/styles/jqx.classic.css"
	type="text/css" />
<link rel="stylesheet" href="../jqwidgets/styles/jqx.darkblue.css"
	type="text/css" />
<script type="text/javascript" src="../scripts/jquery-1.8.2.min.js"></script>
<script type="text/javascript" src="../jqwidgets/jqxcore.js"></script>
<script type="text/javascript" src="../jqwidgets/jqxdata.js"></script>
<script type="text/javascript" src="../jqwidgets/jqxgrid.js"></script>
<script type="text/javascript" src="../jqwidgets/jqxscrollbar.js"></script>
<script type="text/javascript" src="../jqwidgets/jqxbuttons.js"></script>

<script type="text/javascript" src="../jqwidgets/jqxgrid.selection.js"></script>
<script type="text/javascript" src="../scripts/gettheme.js"></script>


<!--
 <script type="text/javascript" src="generatedata.js"></script>
    <script type="text/javascript" src="../jqwidgets/jqxdropdownlist.js"></script>
   
-->

<script type="text/javascript">
   

        $(document).ready(function () {
            var theme = getTheme();
          //  var data = generatedata(20);
           var data;
            $.ajax({
                url:"shop_order.php",
                dataType:'json',
                data:{details:"shop_order_no"},
                success:function(result){
                    data=result;
                        console.log(result);




            // prepare the data
            
		
            var source =
            {
                localdata: data,
                datafields:
                [
                    { name: 'order_id', type: 'string'},
                    { name: 'shop_order_no', type: 'string' },
                    { name: 'apex_sales_part', type: 'string' },
                    { name: 'last', type: 'string' }
                    ],

                datatype: "array"
            };
            var dataAdapter = new $.jqx.dataAdapter(source);

            // initialize jqxGrid
            $("#jqxgrid").jqxGrid(
            {
                width: 670,
                source: dataAdapter,
                theme: theme,
                columns: [
                  { text: 'Order ID', datafield: 'order_id', width: 100 },
                  { text: 'Shop Order No', datafield: 'shop_order_no', width: 150 },
                  { text: 'Article', datafield: 'apex_sales_part', width: 200 },
                  { text: 'last', datafield: 'last', width: 180 } ]
            });


                        
                }
            });

            // initialize buttons and checkboxes.
            $("#selectrowbutton").jqxButton({ theme: theme });
            $("#scrolltobutton").jqxButton({ theme: theme });
            $("#clearselectionbutton").jqxButton({ theme: theme });
            $("#enableselection").jqxDropDownList({ theme: theme, autoDropDownHeight: true, dropDownWidth: 230, width: 120, height: 25, selectedIndex: 1, source: ['none', 'single row', 'multiple rows',
             'multiple rows extended']
            });
            $("#enablehover").jqxCheckBox({ theme: theme, checked: true });

            // select a row.
            $("#selectrowbutton").click(function () {
                var index = parseInt($("#rowindexinput").val());
                if (!isNaN(index)) {
                    $("#jqxgrid").jqxGrid('selectrow', index);
                }
            });

            // clears the selection.
           /* $("#clearselectionbutton").click(function () {
                $("#jqxgrid").jqxGrid('clearselection');
            });

            // scroll to a row.
            $("#scrolltobutton").click(function () {
                var index = parseInt($("#rowindexinput2").val());
                if (!isNaN(index)) {
                    $("#jqxgrid").jqxGrid('ensurerowvisible', index);
                }
            });
*/
            // enable or disable the selection.
            $("#enableselection").bind('select', function (event) {
                var index = event.args.index;
                switch (index) {
                    case 0:
                        $("#jqxgrid").jqxGrid('selectionmode', 'none');
                        break;
                    case 1:
                        $("#jqxgrid").jqxGrid('selectionmode', 'singlerow');
                        break;
                    case 2:
                        $("#jqxgrid").jqxGrid('selectionmode', 'multiplerows');
                        break;
                    case 3:
                        $("#jqxgrid").jqxGrid('selectionmode', 'multiplerowsextended');
                        break;
                }
            });

            // enable or disable the hover state.
            $("#enablehover").bind('change', function (event) {
                $("#jqxgrid").jqxGrid('enablehover', event.args.checked);
            });

            // display selected row index.
            $("#jqxgrid").bind('rowselect', function (event) {
                $("#selectrowindex").html(event.args.rowindex);
            });

            // display unselected row index.
            $("#jqxgrid").bind('rowunselect', function (event) {
                $("#unselectrowindex").html(event.args.rowindex);
            });

            // select the second row.
            $("#jqxgrid").jqxGrid('selectrow', 2);
        });
    </script>

<body class='default'>
	<div id='jqxWidget'
		style="font-size: 13px; font-family: Verdana; float: left;">


		<div id="jqxgrid"></div>
	</div>
	</div>
	<!--
       <div style="margin-top: 20px;">
            <div style="float: left;">
                <div>
                    <input value="100" style="width: 50px;" maxlength="4" id="rowindexinput2" type="text" />
                    <input id="scrolltobutton" type="button" value="Scroll to Row" />
                </div>
               <div style="margin-top: 10px;" id="enablehover">
                    Enable Hover</div>
            </div>
            <div style="float: left; margin-left: 20px;">
                <div>
                    <input value="0" style="width: 50px;" maxlength="4" id="rowindexinput" type="text" />
                    <input id="selectrowbutton" type="button" value="Select Row" />
                    <input id="clearselectionbutton" type="button" value="Clear Selection" />
                </div>
                <div style="margin-top: 10px;">
                    <span>Selection Mode</span>
                    <div style="margin-top: 5px;" id="enableselection">
                    </div>
                </div>     
            </div>
            <div style="float: left; margin-left: 20px;">
                <span>Selection Log:</span>
                <div style="margin-top: 10px;">
                    <span>Selected Row Index:</span> <span id="selectrowindex"></span>
                    <br />
                    <span>Unselected Row Index:</span> <span id="unselectrowindex"></span>
                </div>
            </div>
        </div>
    </div>
-->