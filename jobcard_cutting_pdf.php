<style>
table {
    border-collapse: collapse;
}

table, td, th {
    border: 1px solid black;

} 
</style>

<?php
//Author: Girish
//report modify :  03/06/2018

include("admin/connOracle.php");
include("admin/connection.php");
include("include/function_common.php");

$file_name = "CUTTING_SHEET_" . date("Y_M_d_h_i_A");
$cus       = 0;

//get value from function_jobcard form submit

$order_no   =trim($_POST['order_no']); //1216-7-SS17;



$header = '<html>';
$table  = '<meta Content-Type: text/html; charset=utf-8>';

$table .= '<body>';
$query = "SELECT so.ORDER_NO,
 so.PART_NO PART_NO,
 (SELECT DESCRIPTION FROM  IFSAPP.INVENTORY_PRODUCT_CODE WHERE 
PART_PRODUCT_CODE=(
SELECT PART_PRODUCT_CODE FROM IFSAPP.INVENTORY_PART
WHERE
PART_NO = so.part_no))
shoe_LAST,
(select " . '"CF$_APEXCODE"' . " from ifsapp.CUSTOMER_ORDER_cfv co
where order_no= so.order_no and rownum=1)
cus_name,
REVISED_QTY_DUE  LOT_SIZE,
sma.part_no material_name,
(select PART_NO from 
IFSAPP.SHOP_MATERIAL_ALLOC sma
where sma.order_no=so.order_no
and INFO1='11' and rownum=1)upper1,

(select PART_NO from 
IFSAPP.SHOP_MATERIAL_ALLOC sma
where sma.order_no=so.order_no
and INFO1='12' and rownum=1)upper2,

(select PART_NO from 
IFSAPP.SHOP_MATERIAL_ALLOC sma
where sma.order_no=so.order_no
and INFO1='13' and rownum=1)upper3,

(select PART_NO from 
IFSAPP.SHOP_MATERIAL_ALLOC sma
where sma.order_no=so.order_no
and INFO1='14' and rownum=1)upper4


 from 
ifsapp.shop_ord_cfv so,  ifsapp.SHOP_MATERIAL_ALLOC sma
where 
so.order_no=sma.order_no
   AND ROWNUM=1
       AND SMA.OP_NO='101'
and so.contract='UNIT1'
and so.order_no ='$order_no' and so.STATE<>'Cancelled'";

$stid = odbc_exec($conn_ifs, $query);
//echo $query;
//oci_execute($stid);

$i = 0;

while ($row = odbc_fetch_array($stid)) {
    if (($i % 1 == 0) && $i != 0) {
        $table .= "<pagebreak />";
    }
    $i++;
    
    $body_table = "";
    $body_table .= '
    
        <h2 style="width: auto; text-align:center; margin-top:-10px;">Daily Balance To Cutting Sheet</h2><br/>';
    
    
    $body_table .= '<table width="400";  style="font-size:11px; border-collapse: collapse; border: 1px solid black;  padding-top:10px;">';
    
    $body_table .= '<tr  style="border: 1px solid black;">
        <th style="border: 1px solid black; text-align:left">Order</td><td>' . $row["ORDER_NO"] . '</td>
        <th style="border: 1px solid black; text-align:left">Article</td><td style="text-align:left">' . $row["PART_NO"] . '</td>
        </tr>';
    $body_table .= '<tr style="border: 1px solid black;">
        <th style="border: 1px solid black; text-align:left">Last</td><td>' . $row["SHOE_LAST"] . '</td>
              <th style="border: 1px solid black; text-align:left">Customer</td><td>' . $row["CUS_NAME"] . '</td>
        </tr>';
		    $body_table .= '<tr style="border: 1px solid black;">
        <th style="border: 1px solid black; text-align:left">Upper1</td><td>' . $row["UPPER1"] . '</td>
              <th style="border: 1px solid black; text-align:left">Upper2</td><td>' . $row["UPPER2"] . '</td>
        </tr>';
		
			    $body_table .= '<tr style="border: 1px solid black;">
        <th style="border: 1px solid black; text-align:left">Upper3</td><td>' . $row["UPPER3"] . '</td>
              <th style="border: 1px solid black; text-align:left">Upper4</td><td>' . $row["UPPER4"] . '</td>
        </tr>';
		
    $body_table .= '<tr style="border: 1px solid black;">
        <th style="border: 1px solid black; text-align:left">Order Qty
</td><td style="text-align:left">' . $row["LOT_SIZE"] . '</td>
        <th style="border: 1px solid black; text-align:left">Date</td><td style="text-align:left">' . date('d/m/Y') . '</td>
        </tr>';
    
    $sizeTotal=$row["LOT_SIZE"];
    $body_table .= '</table>';
    
    $order = $row["ORDER_NO"];
    
    // Size Detail start ---------------------------------------------------
    
    
    $qrySize = "select SHOE_SIZE,
QUANTITY from 
ifsapp.SHOP_ORD_SHOE_SIZE_DTL sod,IFSAPP.SHOP_ORD so 
where
 sod.order_no=so.order_no and sod.release_no= so.release_no and sod.sequence_no= sod.sequence_no AND so.STATE<>'Cancelled' and
 sod.order_no='$order'";
    
    $stid2 = odbc_exec($conn_ifs, $qrySize);
   // oci_execute($stid2);
    
    $size = "";

	
    while ($row2 = odbc_fetch_array($stid2)) {
        $size .= $row2["SHOE_SIZE"] . ",";
		
    } //Size Loop end
    
    
    
    $size = rtrim($size, ",");
    
    $qrySize = "
    select * from
        (
        select SHOE_SIZE,
        sod.QUANTITY from 
          ifsapp.SHOP_ORD_SHOE_SIZE_DTL sod, IFSAPP.SHOP_ORD so
        where 
        sod.order_no=so.order_no and sod.release_no= so.release_no and sod.sequence_no= sod.sequence_no AND so.STATE<>'Cancelled'
        and  SOD.order_no='$order'
        )
         PIVOT ( SUM (QUANTITY) FOR SHOE_SIZE IN  ($size) )
        ";
    
    $stid5 = odbc_exec($conn_ifs, $qrySize);
    //oci_execute($stid5);
    
    $t = "";
    $t .= '<table width="600"; style=" font-size:11px ;border-collapse: collapse;  border: 1px solid black; margin-top:10px;">';
    $f = odbc_num_fields($stid5);
    $t .= '<tr><th style="border: 1px solid black;">Date</th>
	
    <th style="border: 1px solid black;">Size</th>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<th style=" text-align:right ;border: 1px solid black;">' . odbc_field_name($stid5, $i) . '</th>';
    }
    $t .= '<th td style="  text-align:right ;border: 1px solid black;">Total</th><th  td style="border: 1px solid black; text-align:center ;">Signature</th></tr>';
    
    while ($row5 = odbc_fetch_array($stid5)) {
        $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Quantity</td>';
        foreach ($row5 as $item) {
            $t .= '<td style="border: 1px solid black; text-align:right;">' . ($item !== null ? htmlentities($item, ENT_QUOTES) : '&nbsp') . '</td>';
        }
        $t .= ' <td td style="border: 1px solid black; text-align:right;" >'.$sizeTotal.'</td><td td style="border: 1px solid black;"></td> </tr>';
    }
   // echo $sizeTotal;
     
	
	    $t .= '<tr><td style="border: 1px solid black;" ></td><td style="border: 1px solid black;">Shift-A</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Balance</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Shift-B</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Balance</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Shift-C</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
	
	    $t .= '<tr><td style="border: 1px solid black;" ></td><td style="border: 1px solid black;">Shift-A</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Balance</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Shift-B</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Balance</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Shift-C</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
	
	
	 $t .= '<tr><td style="border: 1px solid black;" ></td><td style="border: 1px solid black;">Shift-A</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Balance</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Shift-B</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Balance</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Shift-C</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
	
	//add table
    $t .= '<tr><td style="border: 1px solid black;" ></td><td style="border: 1px solid black;">Shift-A</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Balance</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Shift-B</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Balance</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Shift-C</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Balance</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Shift-A</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Balance</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Shift-B</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Balance</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Shift-C</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Balance</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Shift-A</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Balance</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Shift-B</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Balance</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Shift-C</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Balance</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Shift-A</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Balance</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Shift-B</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Balance</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Shift-C</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Balance</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Shift-A</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Balance</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Shift-B</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Balance</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Shift-C</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Balance</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    $t .= '</table>';
    
    
	
	
	

    $body_table .= $t;
	
	  $t .= '<tr><td style="border: 1px solid black;" ></td><td style="border: 1px solid black;">Shift-A</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Balance</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Shift-B</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Balance</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Shift-C</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
	
	
	  $t .= '<tr><td style="border: 1px solid black;" ></td><td style="border: 1px solid black;">Shift-A</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Balance</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Shift-B</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Balance</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Shift-C</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
	
	  $t .= '<tr><td style="border: 1px solid black;" ></td><td style="border: 1px solid black;">Shift-A</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Balance</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Shift-B</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Balance</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
    $t .= '<td td style="border: 1px solid black;"></td><td td style="border: 1px solid black;"></td></tr>';
    
    
    $t .= '<tr><td style="border: 1px solid black;"></td><td style="border: 1px solid black;">Shift-C</td> </tr>';
    for ($i = 1; $i <= $f; $i++) {
        $t .= '<td style="border: 1px solid black;">&nbsp;</td>';
    }
	

    
    $table .= '<table>';
    
    $table .= '<tr><td >' . $body_table . '</td></tr>';
    $table .= '</table>';
    
    
    // $table .= '<br/><i style="font-size:8px;">Print Date :' . date("d M Y H:i:s");
    $table .= '</div>';
    $table .= '<br/></br>';
    
} // jobcard loop





require_once 'mpdf_helper.php';

$html     = $table;
$filename = $file_name;

//$footer = "<div align='center' style='font-size:10px;'>Page {PAGENO} of {nbpg}</div><div align:'right' style='font-size:8px;'>Print:" . date("Y-m-d H i s") . "</div>";
$footer = "";
$m_top  = 10; // TOP margin for header part add;
pdf_create($html, $filename, "P", "P", $header, $footer, $m_top);

//echo $table;
 