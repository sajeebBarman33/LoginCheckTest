<?php
function jatarea_Dashboard(){
include("admin/connection.php");
//include("home.php");

 $query = "SELECT 
    PART_NO, 
    SHOP_ORDER_NO, 
    LAST, 
    (select  CF\$_CUSTOMER_ITEM_NO_REF  from ifsapp.CUSTOMER_ORDER_LINE_cfv where order_no=SHOP_ORDER_NO and rownum=1) style,            
    (select  CF\$_PART_COLOR from ifsapp.SHOP_ORD_cfv where order_no=SHOP_ORDER_NO and rownum=1) COLOR,
    (select ifsapp.Inventory_Part_API.Get_Description(contract, part_no) from ifsapp.SHOP_MATERIAL_ALLOC_UIV 
    where order_no = SHOP_ORDER_NO and rownum=1 and INFO1='11')
    Upper_Leather,   
    SUM(CASE WHEN SIZE_NO = '5'   THEN QTY_AVAILABLE ELSE 0 END) AS size_5,
    SUM(CASE WHEN SIZE_NO = '5-5' THEN QTY_AVAILABLE ELSE 0 END) AS size_5_5,
    SUM(CASE WHEN SIZE_NO = '6'   THEN QTY_AVAILABLE ELSE 0 END) AS size_6,
    SUM(CASE WHEN SIZE_NO = '6-5' THEN QTY_AVAILABLE ELSE 0 END) AS size_6_5,
    SUM(CASE WHEN SIZE_NO = '7'   THEN QTY_AVAILABLE ELSE 0 END) AS size_7,
    SUM(CASE WHEN SIZE_NO = '7-5' THEN QTY_AVAILABLE ELSE 0 END) AS size_7_5,
    SUM(CASE WHEN SIZE_NO = '8'   THEN QTY_AVAILABLE ELSE 0 END) AS size_8,
    SUM(CASE WHEN SIZE_NO = '8-5' THEN QTY_AVAILABLE ELSE 0 END) AS size_8_5,
    SUM(CASE WHEN SIZE_NO = '9'   THEN QTY_AVAILABLE ELSE 0 END) AS size_9,
    SUM(CASE WHEN SIZE_NO = '9-5' THEN QTY_AVAILABLE ELSE 0 END) AS size_9_5,
    SUM(CASE WHEN SIZE_NO = '10'  THEN QTY_AVAILABLE ELSE 0 END) AS size_10,
    SUM(CASE WHEN SIZE_NO = '10-5'THEN QTY_AVAILABLE ELSE 0 END) AS size_10_5,
    SUM(CASE WHEN SIZE_NO = '11'  THEN QTY_AVAILABLE ELSE 0 END) AS size_11,
    SUM(CASE WHEN SIZE_NO = '11-5'THEN QTY_AVAILABLE ELSE 0 END) AS size_11_5,
    SUM(CASE WHEN SIZE_NO = '12'  THEN QTY_AVAILABLE ELSE 0 END) AS size_12,
    SUM(CASE WHEN SIZE_NO = '13'  THEN QTY_AVAILABLE ELSE 0 END) AS size_13,
    SUM(QTY_AVAILABLE) AS TOTAL_QTY
FROM (
    SELECT 
        A.PART_NO, 
        SUBSTR(A.LOT_BATCH_NO, 1, 12) AS SHOP_ORDER_NO, 
        ifsapp.Inventory_Product_Code_API.Get_Description(B.PART_PRODUCT_CODE) AS LAST, 
        A.WAIV_DEV_REJ_NO AS SIZE_NO, 
        (A.QTY_ONHAND - A.QTY_RESERVED) AS QTY_AVAILABLE 
    FROM ifsapp.INVENTORY_PART_IN_STOCK_UIV A 
    JOIN ifsapp.INVENTORY_PART B ON A.PART_NO = B.PART_NO 
    and   A.Contract = B.contract
    WHERE A.CONTRACT = 'JTUNT' 
      AND B.ACCOUNTING_GROUP = 'FG' 
      AND (A.QTY_ONHAND - A.QTY_RESERVED) > 0
) 
GROUP BY PART_NO, SHOP_ORDER_NO, LAST
ORDER BY LAST,PART_NO";

$ifsData = odbc_exec($conn_ifs, $query);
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
				<h4>Jatarea DashBoard</h4>
			    </div>
		    </div>		
		<div class="container-fluid">
    
		    <div class="row-fluid">
		  
                <div>
                    <div class="widget">
                        <div class="widget-title">
                            <h5>Download Jatarea Dashboard</h5>
                        </div>
                
                        <div>

                            <div class="container" style="overflow-x: auto; width: 100%; font-size:10px;" >
                                <table class="table table-bordered table-striped table-responsive" id="datatable-4" >
                                    <thead>
                                        <tr>
                                            <th>Article</th>
                                            <th>Shop Order</th>
                                            <th>Style</th>
                                            <th>Upper</th>
                                            <th>Color</th>
                                            <th>LAST</th>
                                            <th>5</th>
                                            <th>5.5</th>
                                            <th>6</th>
                                            <th>6.5</th>
                                            <th>7</th>
                                            <th>7.5</th>
                                            <th>8</th>
                                            <th>8.5</th>
                                            <th>9</th>
                                            <th>9.5</th>
                                            <th>10</th>
                                            <th>10.5</th>
                                            <th>11</th>
                                            <th>11.5</th>
                                            <th>12</th>
                                            <th>13</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead> 
                                    <tbody>
                                        <?php while(odbc_fetch_row($ifsData)) { ?>
                                            <tr>
                                                <td><?php echo odbc_result($ifsData, "PART_NO"); ?></td>
                                                <td><?php echo odbc_result($ifsData, "SHOP_ORDER_NO"); ?></td>
                                                <td><?php echo odbc_result($ifsData, "style"); ?></td>
                                                <td><?php echo odbc_result($ifsData, "Upper_leather"); ?></td>
                                                <td><?php echo odbc_result($ifsData, "COLOR"); ?></td>
                                                <td><?php echo odbc_result($ifsData, "LAST"); ?></td>
                                                <td><?php echo odbc_result($ifsData, "SIZE_5"); ?></td>
                                                <td><?php echo odbc_result($ifsData, "SIZE_5_5"); ?></td>
                                                <td><?php echo odbc_result($ifsData, "SIZE_6"); ?></td>
                                                <td><?php echo odbc_result($ifsData, "SIZE_6_5"); ?></td>
                                                <td><?php echo odbc_result($ifsData, "SIZE_7"); ?></td>
                                                <td><?php echo odbc_result($ifsData, "SIZE_7_5"); ?></td>
                                                <td><?php echo odbc_result($ifsData, "SIZE_8"); ?></td>
                                                <td><?php echo odbc_result($ifsData, "SIZE_8_5"); ?></td>
                                                <td><?php echo odbc_result($ifsData, "SIZE_9"); ?></td>
                                                <td><?php echo odbc_result($ifsData, "SIZE_9_5"); ?></td>
                                                <td><?php echo odbc_result($ifsData, "SIZE_10"); ?></td>
                                                <td><?php echo odbc_result($ifsData, "SIZE_10_5"); ?></td>
                                                <td><?php echo odbc_result($ifsData, "SIZE_11"); ?></td>
                                                <td><?php echo odbc_result($ifsData, "SIZE_11_5"); ?></td>
                                                <td><?php echo odbc_result($ifsData, "SIZE_12"); ?></td>
                                                <td><?php echo odbc_result($ifsData, "SIZE_13"); ?></td>
                                                <td><?php echo odbc_result($ifsData, "TOTAL_QTY"); ?></td>
                                            </tr>
                                        <?php } ?>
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
                                   
<?php } 
function bomDetailsReport(){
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
				<h4>BOM DETAILS</h4>
			    </div>
		    </div>		
		<div class="container-fluid">
    
		    <div class="row-fluid">
		  
                <div>
                    <div class="widget">
                        <div class="widget-title">
                            <h5>BOM DETAILS DATA</h5>
                        </div>
                
                        <div>

                            <div class="container" style="overflow-x: auto; width: 100%; font-size:10px;" >
                            <h2>Checking purpose</h2>    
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

?>
