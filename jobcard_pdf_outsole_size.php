<style>
table {
    border-collapse: collapse;
	font-size:8px;
	
}

table, td, th {
    border: 1px solid black;
	font-size:8px;
}
</style>

<?php
include ("admin/connOracle.php");
include ("admin/connection.php");

$file_name = "OUTSOLE_SIZE_JC_" . date("Y_M_d_h_i_A");
$cus = 0;
$order_no = "";
$order_no = trim($_POST['order_no']); //'U1OS1711261';
$header = '';
$query = "SELECT so.ORDER_NO,
 PART_NO OUTSOLE_ARTICLE,
 (SELECT DESCRIPTION FROM  ifsapp.INVENTORY_PRODUCT_CODE WHERE 
PART_PRODUCT_CODE=(
SELECT PART_PRODUCT_CODE FROM IFSAPP.INVENTORY_PART
WHERE
PART_NO = 
(select PART_NO from ifsapp.PROD_STRUCTURE where contract='UNIT1' AND COMPONENT_PART=SO.PART_NO AND ROWNUM=1)))

LAST,
 (select part from
  (SELECT ifsapp.INVENTORY_PART_API.Get_Description (contract,
                                                               PART_NO) part, ROWNUM r
          FROM ifsapp.SHOP_MATERIAL_ALLOC sma
         WHERE     sma.order_no ='$order_no'
               AND part_no LIKE '48-%')
               where r=1)
          WELT,
          
           (select part from
  (SELECT ifsapp.INVENTORY_PART_API.Get_Description (contract,
                                                               PART_NO) part, ROWNUM r
          FROM ifsapp.SHOP_MATERIAL_ALLOC sma
         WHERE     sma.order_no ='$order_no'
               AND part_no LIKE '48-%')
               where r=2)
          WELT2,
REVISED_QTY_DUE  LOT_SIZE,
 (select part from
  (SELECT ifsapp.INVENTORY_PART_API.Get_Description (contract,
                                                               PART_NO) part, ROWNUM r
          FROM ifsapp.SHOP_MATERIAL_ALLOC sma
         WHERE     sma.order_no ='$order_no'
               AND part_no LIKE '47-%')
               where r=1)
          TPR,
               (select part from
  (SELECT ifsapp.INVENTORY_PART_API.Get_Description (contract,
                                                               PART_NO) part, ROWNUM r
          FROM ifsapp.SHOP_MATERIAL_ALLOC sma
         WHERE     sma.order_no ='$order_no'
               AND part_no LIKE '47-%')
               where r=2)
          TPR2,

                        (select part from
  (SELECT ifsapp.INVENTORY_PART_API.Get_Description (contract,
                                                               PART_NO) part, ROWNUM r
          FROM ifsapp.SHOP_MATERIAL_ALLOC sma
         WHERE     sma.order_no ='$order_no'
               AND part_no LIKE '47-%')
               where r=3)
          TPR3,

    (select part from
  (SELECT ifsapp.INVENTORY_PART_API.Get_Description (contract,
                                                               PART_NO) part, ROWNUM r
          FROM ifsapp.SHOP_MATERIAL_ALLOC sma
         WHERE     sma.order_no ='$order_no'
               AND part_no LIKE '46-%')
               where r=1)
          OUTSOLE_INSERT,
            (select part from
  (SELECT ifsapp.INVENTORY_PART_API.Get_Description (contract,
                                                               PART_NO) part, ROWNUM r
          FROM ifsapp.SHOP_MATERIAL_ALLOC sma
         WHERE     sma.order_no ='$order_no'
               AND part_no LIKE '46-%')
               where r=2)
          OUTSOLE_INSERT2,
ifsapp.INVENTORY_PART_API.Get_Description(contract,PART_NO) PART_DESC,
(select NOTE_TEXT from 
ifsapp.SHOP_MATERIAL_ALLOC sma
where sma.order_no=so.order_no
and part_no like '47-%' and rownum=1) HARDNESS,
sod.shoe_size,
sod.QUANTITY
 from 
ifsapp.shop_ord_cfv so, ifsapp.SHOP_ORD_SHOE_SIZE_DTL sod
where 
so.order_no=sod.order_no
and so.release_no=sod.release_no
and so.SEQUENCE_NO= sod.SEQUENCE_NO
and 
so.order_no like '$order_no'
order by so.order_no , shoe_size";

// echo($query);

$stid = odbc_exec($conn_ifs, $query);
//oci_execute($stid);
$header = '<html>';
$i = 0;
$table = "";
$table.= '<table width="20%"><tr><td style="padding:5px;">';

while ($row = odbc_fetch_array($stid))
	{

	// create 4 column logic

	if ($i % 4 == 0  )
		{
		$table.= '</td></tr></table ><table width="20%"><tr><td style="padding:5px;">';
		}
	  elseif ($i > 0)
		{
		$table.= '</td><td style="padding:5px; ">';
		}
		else
		{
		$table.= "";	
		}
		
	
	$i++;

	// 4 column data start here

	$table.= '<table width="20%" style="border-collapse: collapse; ">';
	$table.= '<tr  style="border: 1px solid black;">
        <th  style="border: 1px solid black; text-align:left">Order</th><td colspan="4">' . $row["ORDER_NO"] . '</td>
        
        </tr>';
	$table.= '<tr style="border: 1px solid black;">
    <th style="border: 1px solid black; text-align:left">Last</th><td colspan="4">' . $row["LAST"] . '</td>
        
        </tr>';
	$table.= '<tr style="border: 1px solid black;">
    <th style="border: 1px solid black; text-align:left">Outsole</th><td style="text-align:left" colspan="4">' . $row["OUTSOLE_ARTICLE"] . '</td>
        
        </tr>';
	$table.= '<tr style="border: 1px solid black;">
        
           <th style="border: 1px solid black; text-align:left">Desc.</th><td  style="text-align:left; " colspan="4">' . $row["PART_DESC"] . '</td>
        </tr>';
	$table.= '<tr style="border: 1px solid black;">
        <th style="border: 1px solid black; text-align:left">TPR 1</th><td style="text-align:left" colspan="4">' . $row["TPR"] . '</td>
        
        </tr>';
	$table.= '<tr style="border: 1px solid black;">
        <th style="border: 1px solid black; text-align:left">TPR 2</th><td style="text-align:left" colspan="4">' . $row["TPR2"] . '</td>
        </tr>';

        $table.= '<tr style="border: 1px solid black;">
        <th style="border: 1px solid black; text-align:left">TPR 3</th><td style="text-align:left" colspan="4">' . $row["TPR3"] . '</td>
        </tr>';
        
        
	$table.= '<tr style="border: 1px solid black;">
    <th style="border: 1px solid black; text-align:left">Welt 1</th><td colspan="4">' . $row["WELT"] . '</td>
       
        </tr>';
	$table.= '<tr style="border: 1px solid black;">
    <th style="border: 1px solid black; text-align:left">Welt 2</th><td colspan="4">' . $row["WELT2"] . '</td>
       
        </tr>';
	$table.= '<tr style="border: 1px solid black;">
    <th style="border: 1px solid black; text-align:left">Insert 1</th><td style="text-align:left" colspan="4">' . $row["OUTSOLE_INSERT"] . '</td>
       
        </tr>';
	$table.= '<tr style="border: 1px solid black;">
    <th style="border: 1px solid black; text-align:left">Insert 2</th><td style="text-align:left" colspan="4">' . $row["OUTSOLE_INSERT2"] . '</td>
       
        </tr>';
	$table.= '<tr style="border: 1px solid black;">
    <th style="border: 1px solid black; text-align:left">Lot size</th><td colspan="4" >' . $row["LOT_SIZE"] . '</td>
        
        </tr>';
	$table.= '<tr style="border: 1px solid black;">
        <th style="border: 1px solid black; text-align:left">Remarks</th><td colspan="4" >' . $row["HARDNESS"] . '</td>

        </tr>';
	$table.= '<tr style="border: 1px solid black;">
    <th style="border: 1px solid black; text-align:left">Date</th><td colspan="4" >' . date('d/m/Y') . '</td>
        
        </tr>';

	// STATIC TABLE

	$table.= '<tr style="border: 1px solid black;">
        <th style="border: 1px solid black; text-align:left; rowspan=4"></th>
        </tr>';
	$table.= '<tr style="border: 1px solid black;">
        <th   style="border: 1px solid black; text-align:center; ">Date </th><th>Shoe Size</th>
<th style="border: 1px solid black; text-align:right">' . $row["SHOE_SIZE"] . '</th>
<th style="border: 1px solid black;  text-align:center">Sign.</th>
        </tr>';
	$table.= '<tr style="border: 1px solid black;">
        <th style="border: 1px solid black; text-align:left"></th><td height="20">Total: Quantity</td>
		
<th style="border: 1px solid black; text-align:right" height="20">' . $row["QUANTITY"] . '</th>
<td style="text-align:left"></td>
        </tr>';
	for ($j = 0; $j < 3; $j++)
		{
		$table.= '<tr style="border: 1px solid black;">
        <th style="border: 1px solid black; text-align:left" rowspan=2></td><td height="20">Shift: A</td>
<th style="border: 1px solid black; text-align:left"></th>
<td style="text-align:left" rowspan=2></td>
        </tr>';
		$table.= '<tr style="border: 1px solid black;"><td height="20">Balance</td>
<th style="border: 1px solid black; text-align:left"></th>
        </tr>';
		$table.= '<tr style="border: 1px solid black;">
        <th style="border: 1px solid black; text-align:left" rowspan=2></td><td height="20">Shift: B</td>
<th style="border: 1px solid black; text-align:left"></th>
<td style="text-align:left" rowspan=2></td>
        </tr>';
		$table.= '<tr style="border: 1px solid black;"><td height="20">Balance</td>
<th style="border: 1px solid black; text-align:left"></th>
        </tr>';
		$table.= '<tr style="border: 1px solid black;">
        <th style="border: 1px solid black; text-align:left" rowspan=2></td><td height="20">Shift: C</td>
<th style="border: 1px solid black; text-align:left"></th>
<td style="text-align:left" rowspan=2></td>
        </tr>';
		$table.= '<tr style="border: 1px solid black;"><td height="20">Balance</td>
<th style="border: 1px solid black; text-align:left"></th>
        </tr>';
		}

	$table.= '</table>';
	}

$table.= '</td></tr></table>';
require_once 'mpdf_helper.php';

$html = $table;
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
$filename = $file_name;
$footer = "<div align='center' style='font-size:8px;'>Page {PAGENO} of {nbpg}</div><div align:'right' style='font-size:8px;'>Print:" . date("Y-m-d H i s") . "</div>";
$footer = "";
$m_top = 5; // TOP margin for header part add;
pdf_create($html, $filename, "L", "L", $header, $footer, $m_top);

//echo $table;
