<style>
table {
    border-collapse: collapse;
}

table, td, th {
    border: 1px solid black;
}
</style>

<?php
//21/05/2018

include("admin/connOracle.php");
include("admin/connection.php");

include("include/function_common.php");

$file_name = "OUTSOLE_JC_" . date("Y_M_d_h_i_A");
$cus       = 0;

$order_no = trim($_GET['order_no']); //'U1OS1711261';
$Link_order_no = trim($_GET['Link_order_no']); //'U1OS1711261';

$Link_order_no= str_replace(",","','",$Link_order_no);

$Link_order_no="'".$Link_order_no."'";

$link_order=$Link_order_no;
    

$header = '<html>';
$table  = '<meta Content-Type: text/html; charset=utf-8>';
$table .= '<body>';
$query = "SELECT ORDER_NO,
       PART_NO OUTSOLE_ARTICLE,
	   
       (
         SELECT REGEXP_SUBSTR(NOTE_TEXT, '[^,]+', 1, 1) 
         FROM (
           SELECT NOTE_TEXT 
           FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL 
           WHERE order_no = so.order_no AND CHARACTERISTIC_CODE = '201' AND ROWNUM = 1
         ) 
         CONNECT BY LEVEL <= REGEXP_COUNT(NOTE_TEXT, '[^,]+')
       )
          LAST,
          
     (select part from
  (SELECT ifsapp.INVENTORY_PART_API.Get_Description (contract,PART_NO) part, ROWNUM r
          FROM ifsapp.SHOP_MATERIAL_ALLOC sma
         WHERE     sma.order_no ='$order_no'
               AND part_no LIKE '48-%')
               where r=1)
          WELT,
          
           (select part from
  (SELECT ifsapp.INVENTORY_PART_API.Get_Description (contract,PART_NO) part, ROWNUM r
          FROM ifsapp.SHOP_MATERIAL_ALLOC sma
         WHERE     sma.order_no ='$order_no'
               AND part_no LIKE '48-%')
               where r=2)
          WELT2,
          
       REVISED_QTY_DUE LOT_SIZE,
            
     (select part from
  (SELECT ifsapp.INVENTORY_PART_API.Get_Description (contract,PART_NO) part, ROWNUM r
          FROM ifsapp.SHOP_MATERIAL_ALLOC sma
         WHERE     sma.order_no ='$order_no'
               AND part_no LIKE '46-%')
               where r=1)
               
          OUTSOLE_INSERT,
          
            (select part from
  (SELECT ifsapp.INVENTORY_PART_API.Get_Description (contract,PART_NO) part, ROWNUM r
          FROM ifsapp.SHOP_MATERIAL_ALLOC sma
         WHERE     sma.order_no ='$order_no'
               AND part_no LIKE '46-%')
               where r=2) 
          OUTSOLE_INSERT2,
        (select part from
  (SELECT ifsapp.INVENTORY_PART_API.Get_Description (contract,PART_NO) part, ROWNUM r
          FROM ifsapp.SHOP_MATERIAL_ALLOC sma
         WHERE     sma.order_no ='$order_no'
               AND part_no LIKE '47-%')
               where r=1)
          TPR,
               (select part from
  (SELECT ifsapp.INVENTORY_PART_API.Get_Description (contract,PART_NO) part, ROWNUM r
          FROM ifsapp.SHOP_MATERIAL_ALLOC sma
         WHERE  sma.order_no ='$order_no'
               AND part_no LIKE '47-%')
               where r=2)
          TPR2,

           (select part from
  (SELECT ifsapp.INVENTORY_PART_API.Get_Description (contract,PART_NO) part, ROWNUM r
          FROM ifsapp.SHOP_MATERIAL_ALLOC sma
         WHERE  sma.order_no ='$order_no'
               AND part_no LIKE '47-%')
               where r=3)
          TPR3,

       '' TPR_SOURCE_HARDNESS,
       ifsapp.INVENTORY_PART_API.Get_Description (contract, PART_NO)
          PART_DESC,
       (SELECT NOTE_TEXT
          FROM ifsapp.SHOP_MATERIAL_ALLOC sma
         WHERE     sma.order_no ='$order_no'
               AND part_no LIKE '47-%'
               AND ROWNUM = 1)
          HARDNESS
      
  FROM ifsapp.shop_ord_cfv so
 WHERE SO.order_no ='$order_no' and state<>'Cancelled'
";

$stid = odbc_exec($conn_ifs, $query);
 //echo $query;
//oci_execute($stid);

$i = 0;

while ($row = odbc_fetch_array($stid)) {
    if (($i % 2 == 0) && $i != 0) {
        $table .= "<pagebreak />";
    }
    $i++;
    $today = date("m.d.y");
    $table .= '
        <h2 style="text-align:left; margin-top:-10px;">Outsole JC</h2>';
    
    $table .= '<table width=90% style="font-size:9px; border-collapse: collapse; border: 1px solid black; padding-top:10px;">';
    
    $table .= '<tr  style="border: 1px solid black;">
        <th style="border: 1px solid black; text-align:left">Order No</td><td>' . $row["ORDER_NO"] . '</td>
        <th style="border: 1px solid black; text-align:left">Part No</td><td style="text-align:left">' . $row["OUTSOLE_ARTICLE"] . '</td>
        </tr>';
    $table .= '<tr style="border: 1px solid black;">
        <th style="border: 1px solid black; text-align:left">Last</td><td>' . $row["LAST"] . '</td>
        <th style="border: 1px solid black; text-align:left">Desc.</td><td style="text-align:left">' . $row["PART_DESC"] . '</td>
        
        </tr>';
    $table .= '<tr style="border: 1px solid black;">
        <th style="border: 1px solid black; text-align:left">Welt 1</td><td>' . $row["WELT"] . '</td>
        <th style="border: 1px solid black; text-align:left">Insert 1</td><td style="text-align:left">' . $row["OUTSOLE_INSERT"] . '</td>
        </tr>';
    
    $table .= '<tr style="border: 1px solid black;">
        <th style="border: 1px solid black; text-align:left">Welt 2</td><td>' . $row["WELT2"] . '</td>
        <th style="border: 1px solid black; text-align:left">Insert 2</td><td style="text-align:left">' . $row["OUTSOLE_INSERT2"] . '</td>
        </tr>';
    
    
    $table .= '<tr style="border: 1px solid black;">
        <th style="border: 1px solid black; text-align:left">Total Qty</td><td>' . $row["LOT_SIZE"] . '</td>
        <th style="border: 1px solid black; text-align:left">Tpr 1</td><td style="text-align:left">' . $row["TPR"] . '</td>
        </tr>';
    
    $table .= '<tr style="border: 1px solid black;">
        <th style="border: 1px solid black; text-align:left">Remarks</td><td>' . $row["HARDNESS"] . '</td>
        <th style="border: 1px solid black; text-align:left">Tpr 2</td><td style="text-align:left">' . $row["TPR2"] . '</td>
        </tr>';

        $table .= '<tr style="border: 1px solid black;">
        <th style="border: 1px solid black; text-align:left"></td><td></td>
        <th style="border: 1px solid black; text-align:left">Tpr 3</td><td style="text-align:left">' . $row["TPR3"] . '</td>
        </tr>';
    
    
    $table .= '<tr style="border: 1px solid black;">
        <th style="border: 1px solid black; text-align:left">Date</td><td>' . date('d/m/Y') . '</td>
<th style="border: 1px solid black; text-align:left"></td>
<td style="text-align:left"></td>
        </tr>';
    $table .= '</table>';
    /* 
    $link_order = $row["LINK_ORDER"];
    $order      = $row["ORDER_NO"];
    $orders     = explode(",", $link_order);
    $shop_order = "";
    foreach ($orders as $order) {
        $shop_order .= "'" . $order . "',";
    }
    $shop_order = rtrim($shop_order, ",");
    $link_order = $shop_order; */
    
    $queryShoeSize = "select distinct SHOE_SIZE from 
 ifsapp.SHOP_ORD_SHOE_SIZE_DTL  so
 where so.order_no in ($link_order)  order by shoe_size";
    
    $stid3 = odbc_exec($conn_ifs, $queryShoeSize);

   // echo $queryShoeSize;
    
  //  oci_execute($stid3);
    
    
    
    // $qrySize = "select *
    //         from 
    //         (
    //         select 
    //         so.ORDER_NO, 
    //         (select   " . '"CF$_APEXCODE"' . "  from
    //         ifsapp.CUSTOMER_ORDER_cfv
    //         where order_no=so.order_no
    //         )
    //         CUSTOMER,
    //         PART_NO SALES_PART,
    //         (select PART_NO from 
    //         ifsapp.SHOP_MATERIAL_ALLOC sma where order_no=so.order_no
    //         and sma.release_no= so.release_no
    //         and sma.sequence_no=so.sequence_no
    //         and  part_no like '27-%') OUTSOLE_ARTICLE,
    //         " . '"CF$_UPPER"' . " UPPER_LEATHER,
    //         '' SRF,
    //         so.REVISED_QTY_DUE LOT_SIZE,
    //         sod.SHOE_SIZE,
    //         sod.QUANTITY

    //         from ifsapp.shop_ord_cfv so, ifsapp.SHOP_ORD_SHOE_SIZE_DTL sod
    //         where 
    //         so.order_no=sod.order_no
    //         and so.release_no= sod.release_no
    //         and so.sequence_no=sod.sequence_no
    //         and so.state<>'Cancelled'
    //         and so.order_no in($link_order)
    //         )
    //         PIVOT (
    //         SUM (QUANTITY)
    //         FOR SHOE_SIZE IN  (25,25.5,26,26.5,27,27.5,28,29,31,32,33,34,35,36,37,38,39,40,41,42,43,44,45,46,47,48,1,2,3,3.5,4,4.5,5,5.5,6,6.5,7,7.5,8,8.5,9,9.5,10,10.5,11,11.5,12,13,14,15,16,17)
    //         )";

            $qrySize = "select *
            from 
            (
            select 
            so.ORDER_NO, 
            (select   " . '"CF$_APEXCODE"' . "  from
            ifsapp.CUSTOMER_ORDER_cfv
            where order_no=so.order_no
            )
            CUSTOMER,
            PART_NO SALES_PART,
            (select PART_NO from 
            ifsapp.SHOP_MATERIAL_ALLOC sma where order_no=so.order_no
            and sma.release_no= so.release_no
            and sma.sequence_no=so.sequence_no
            and  part_no like '27-%') OUTSOLE_ARTICLE,
            " . '"CF$_UPPER"' . " UPPER_LEATHER,
            '' SRF,
            so.REVISED_QTY_DUE LOT_SIZE,
            sod.SHOE_SIZE,
            sod.QUANTITY

            from ifsapp.shop_ord_cfv so, ifsapp.SHOP_ORD_SHOE_SIZE_DTL sod
            where 
            so.order_no=sod.order_no
            and so.release_no= sod.release_no
            and so.sequence_no=sod.sequence_no
            and so.state<>'Cancelled'
            and so.order_no in($link_order)
            )
            PIVOT (
            SUM (QUANTITY)
            FOR SHOE_SIZE IN  (25 AS SZ_25,
            25.5 AS SZ_25_5,
            26 AS SZ_26,
            26.5 AS SZ_26_5,
            27 AS SZ_27,
            27.5 AS SZ_27_5,
            28 AS SZ_28,
            29 AS SZ_29,
            31 AS SZ_31,
            32 AS SZ_32,
            33 AS SZ_33,
            34 AS SZ_34,
            35 AS SZ_35,
            36 AS SZ_36,
            37 AS SZ_37,
            38 AS SZ_38,
            39 AS SZ_39,
            40 AS SZ_40,
            41 AS SZ_41,
            42 AS SZ_42,
            43 AS SZ_43,
            44 AS SZ_44,
            45 AS SZ_45,
            46 AS SZ_46,
            47 AS SZ_47,
            48 AS SZ_48,
            1 AS SZ_1,
            2 AS SZ_2,
            3 AS SZ_3,
            3.5 AS SZ_3_5,
            4 AS SZ_4,
            4.5 AS SZ_4_5,
            5 AS SZ_5,
            5.5 AS SZ_5_5,
            6 AS SZ_6,
            6.5 AS SZ_6_5,
            7 AS SZ_7,
            7.5 AS SZ_7_5,
            8 AS SZ_8,
            8.5 AS SZ_8_5,
            9 AS SZ_9,
            9.5 AS SZ_9_5,
            10 AS SZ_10,
            10.5 AS SZ_10_5,
            11 AS SZ_11,
            11.5 AS SZ_11_5,
            12 AS SZ_12,
            13 AS SZ_13,
            14 AS SZ_14,
            15 AS SZ_15,
            16 AS SZ_16,
            17 AS SZ_17)
            )";
    //echo $qrySize;
   //ifsapp.Shop_Ord_Shoe_Size_Dtl_API.Get_Demand_Qty(sod.ORDER_NO,sod.RELEASE_NO,sod.SEQUENCE_NO,sod.SHOE_SIZE)  QUANTITY
   //(select ".'"CF$_TOTALQTY"'." from ifsapp.CUSTOMER_ORDER_cfv where order_no=so.order_no ) LOT_SIZE,
    $stid2   = odbc_exec($conn_ifs, $qrySize);
    //oci_execute($stid2);
    $auto_col = 0;
	$g1total = 0;
    $g2total = 0;
    $g3total = 0;
    $g355total = 0; 
    $g4total = 0;
    $g45total = 0;
    $g5total = 0;
    $g55total = 0;
    $g6total   = 0;
    $g65total  = 0;
    $g7total   = 0;
    $g75total  = 0;
    $g8total   = 0;
    $g85total  = 0;
    $g9total   = 0;
    $g95total  = 0;
    $g10total  = 0;
    $g105total = 0;
    $g11total  = 0;
    $g115total = 0;
    $g12total  = 0;
    $g13total  = 0;
    $g14total  = 0;
    $g15total  = 0;
    $g16total  = 0;
    $g17total  = 0;
    $g18total =0;
    $g31total = 0;
    $g32total = 0;
    $g33total = 0;
    $g34total = 0;
    $g35total = 0;
    $g36total = 0;
    $g37total = 0;
    $g38total = 0;
    $g39total = 0;
    $g40total = 0;
    $g41total = 0;
    $g42total = 0;
    $g43total = 0;
    $g44total = 0;
    $g45total = 0;
    $g46total = 0;
    $g47total = 0;
    $g48total = 0;
	
	$g25total = 0;
	$g255total = 0;
	$g26total = 0;
	$g265total = 0;
	$g27total = 0;
  $g275total = 0;
	$g28total = 0;
	$g29total = 0;
	$g30total = 0;
	$g23total =0;
	$g24total =0;
	
			
    
    $gtotal = 0;
    
    $table .= '<table width=100%  style="border-collapse: collapse; font-size:9px; border: 1px solid black; margin-top:10px;">';
    $table .= '<tr style="border: 1px solid black;">
            <th style="border: 1px solid black;">Order No</th>
            <th style="border: 1px solid black;">Customer</th>
            <th style="border: 1px solid black;">Sales Part</th>
            <th style="border: 1px solid black;">Outsole Article</th>
            <th style="border: 1px solid black;">Upper 1</th>
            <th style="border: 1px solid black;">SRF</th>';
    while ($row3 = odbc_fetch_array($stid3)) {
        $auto_col++;
        $table .= '<th style="border: 1px solid black;">' . $row3["SHOE_SIZE"] . '</th>';
    }
    $table .= ' <th style="border: 1px solid black;">Total</th></tr>';
    
    

    while ($row2 = odbc_fetch_array($stid2)) {

      //  print_r($row2);
        $sz39 = $row2["SZ_39"];
        echo $sz39;
        $shop_order_no = $row2["ORDER_NO"];
       // echo $shop_order_no;
        $table .= '<tr style="border: 1px solid black;">
                  <td style="border: 1px solid black;">' . $row2["ORDER_NO"] . '</td>
            <td style="border: 1px solid black;">' . $row2["CUSTOMER"] . '</td>
            <td style="border: 1px solid black;">' . $row2["SALES_PART"] . '</td>
            <td style="border: 1px solid black;">' . $row2["OUTSOLE_ARTICLE"] . '</td>
            <td style="border: 1px solid black;">' . $row2["UPPER_LEATHER"] . '</td>
            <td style="border: 1px solid black;">' . ReturnFieldValue("view_im_order_with_sample", "shop_order_no='$shop_order_no'", 'sample_order_no') . '</td>';
        //$row4 = oci_fetch_array($stid4, OCI_ASSOC + OCI_RETURN_NULLS);
        $stid4 = odbc_exec($conn_ifs, $queryShoeSize);
       // oci_execute($stid4);
        while ($row4 = odbc_fetch_array($stid4)) {
            //print_r($row4)."<br>";
            $aa = $row4["SHOE_SIZE"];
		if (($row4["SHOE_SIZE"] == 1)) {
			
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_1"] .  '</td>';
                $g1total  = $row2["SZ_1"] + $g1total;
            }
        if (($row4["SHOE_SIZE"] == 2)) {
			
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_2"] .  '</td>';
                $g2total  = $row2["SZ_2"] + $g2total;
            }

        if (($row4["SHOE_SIZE"] == 3)) {
			
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_3"] .  '</td>';
                $g3total  = $row2["SZ_3"] + $g3total;
            }


            if (($row4["SHOE_SIZE"] == 3.5)) {
			
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_3_5"] .  '</td>';
                $g355total  = $row2["SZ_3_5"] + $g355total;
            } 

			
			
			
			
			
  if (($row4["SHOE_SIZE"] == 4)) {
			
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_4"] .  '</td>';
                $g4total  = $row2["SZ_4"] + $g4total;
            }
  if (($row4["SHOE_SIZE"] == 4.5)) {
			
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_4_5"] .  '</td>';
                $g45total  = $row2["SZ_4_5"] + $g45total;
            }

   if (($row4["SHOE_SIZE"] == 5)) {
			
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_5"] .  '</td>';
                $g5total  = $row2["SZ_5"] + $g5total;
            }


            if (($row4["SHOE_SIZE"] == 5.5)) {
			
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_5_5"] .  '</td>';
                $g55total  = $row2["SZ_5_5"] + $g55total;
            }

            
			if (($row4["SHOE_SIZE"] == 6)) {
			
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_6"] .  '</td>';
                $g6total  = $row2["SZ_6"] + $g6total;
            }
			if (($row4["SHOE_SIZE"] == 18)) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_18"] . '</td>';
               
                $g18total = $row2["SZ_18"] + $g35total;
				
            }
			
			if (($row4["SHOE_SIZE"] == 25)) {
			
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_25"] .  '</td>';
                $g25total  = $row2["SZ_25"] + $g25total;
            }
			
			if (($row4["SHOE_SIZE"] == 31)) {
				$size_no=$row4["SHOE_SIZE"];
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_31"] .  '</td>';
                $g31total  = $row2["SZ_31"] + $g31total;
            }
		
			
            
            if (($row4["SHOE_SIZE"] == 32) ) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_32"] . '</td>';
              
                $g32total = $row2["SZ_32"] + $g32total;
				
            }
			
			   
            if (($row4["SHOE_SIZE"] == 25.5)) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_25_5"] . '</td>';
       
				$g255total = $row2["SZ_25_5"] + $g255total;
            }
			
			
			   
            if ( ($row4["SHOE_SIZE"] == 6.5)) {
                $table .= ' <td style="border: 1px solid black; text-align: right">'  . $row2["SZ_6_5"]  . '</td>';
                $g65total = $row2["SZ_6_5"] + $g65total;
             
            }
			
			
			
            if (($row4["SHOE_SIZE"] == 33)) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_33"] .  '</td>';
              
                $g33total = $row2["SZ_33"] + $g33total;
			
            }
			
				
            if (($row4["SHOE_SIZE"] == 26)) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' .$row2["SZ_26"].  '</td>';
           
				$g26total = $row2["SZ_26"] + $g26total;
            }
			
				
            if (($row4["SHOE_SIZE"] == 7)) {
                $table .= ' <td style="border: 1px solid black; text-align: right">'  . $row2["SZ_7"] .  '</td>';
                $g7total  = $row2["SZ_7"] + $g7total;
             
            }
			
			
            
            if (($row4["SHOE_SIZE"] == 34)) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_34"] .  '</td>';

                $g34total = $row2["SZ_34"] + $g34total;
				
            }
            
			 if ( ($row4["SHOE_SIZE"] == 26.5) ) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' .$row2["SZ_26_5"].  '</td>';
           
				$g265total = $row2["SZ_26_5"] + $g265total;
            }
			
			
			
			/*  if (($row4["SHOE_SIZE"] == 34)) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["34"] .  '</td>';
              
                $g34total = $row2["34"] + $g34total;

                if ( ($row4["SHOE_SIZE"] == 26.5) ) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' .$row2["26.5"].  '</td>';
             
        $g265total = $row2["26.5"] + $g265total;
            }
			
            } */
			
				 
				 if ( ($row4["SHOE_SIZE"] == 7.5)) {
                $table .= ' <td style="border: 1px solid black; text-align: right">'. $row2["SZ_7_5"] .  '</td>';
                $g75total = $row2["SZ_7_5"] + $g75total;
         
            }
			
			
			
            if (($row4["SHOE_SIZE"] == 35)) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_35"] . '</td>';
               
                $g35total = $row2["SZ_35"] + $g35total;
				
            }
				
			
            if (($row4["SHOE_SIZE"] == 27)) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_27"]. '</td>';
               
				$g27total = $row2["SZ_27"] + $g27total;
            }

             if (($row4["SHOE_SIZE"] == 27.5)) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_27_5"]. '</td>';
               
        $g275total = $row2["SZ_27_5"] + $g275total;
            }

        
        if ( ($row4["SHOE_SIZE"] == 28)) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_28"]. '</td>';
              
        $g28total = $row2["SZ_28"] + $g28total;
            } 
			
            if (($row4["SHOE_SIZE"] == 8)) {
                $table .= ' <td style="border: 1px solid black; text-align: right">'  . $row2["SZ_8"] . '</td>';
                $g8total  = $row2["SZ_8"] + $g8total;
              
            }
			
            if (($row4["SHOE_SIZE"] == 36)) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_36"] . '</td>';
               
                $g36total = $row2["SZ_36"] + $g36total;
			
            }
			
			
			if ( ($row4["SHOE_SIZE"] == 8.5)) {
                $table .= ' <td style="border: 1px solid black; text-align: right">'  . $row2["SZ_8_5"]. '</td>';
                $g85total = $row2["SZ_8_5"] + $g85total;
            
            }
            
			//
			if (($row4["SHOE_SIZE"] == 9)) {
				$size_no=$row4["SHOE_SIZE"];
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_9"] .  '</td>';
                $g9total  = $row2["SZ_9"] + $g9total;
            }
			if (($row4["SHOE_SIZE"] == 29)) {
				$size_no=$row4["SHOE_SIZE"];
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_29"] .  '</td>';
                $g29total  = $row2["SZ_29"] + $g29total;
            }
			if (($row4["SHOE_SIZE"] == 37)) {
				$size_no=$row4["SHOE_SIZE"];
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_37"] .  '</td>';
                $g37total  = $row2["SZ_37"] + $g37total;
            }
			
            /* if (($row4["SHOE_SIZE"] == 37)|| ($row4["SHOE_SIZE"] == 29) || ($row4["SHOE_SIZE"] == 9)) {
				
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["37"] . $row2["9"] .$row2["29"].  '</td>';
                $g9total  = $row2["9"] + $g9total;
                $g37total = $row2["37"] + $g37total;
				$g29total = $row2["29"] + $g29total;
            } */
            
			if (($row4["SHOE_SIZE"] == 9.5)) {
			
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_9_5"] .  '</td>';
                $g95total  = $row2["SZ_9_5"] + $g95total;
            }
			if (($row4["SHOE_SIZE"] == 30)) {
			
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_30"] .  '</td>';
                $g30total  = $row2["SZ_30"] + $g30total;
            }
			if (($row4["SHOE_SIZE"] == 38)) {
			
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_38"] .  '</td>';
                $g38total  = $row2["SZ_38"] + $g38total;
            }
			
			
			/* 
            if (($row4["SHOE_SIZE"] == 38) || ($row4["SHOE_SIZE"] == 30) || ($row4["SHOE_SIZE"] == 9.5)) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["38"] . $row2["9.5"] .$row2["30"].  '</td>';
                $g95total = $row2["9.5"] + $g95total;
                $g38total = $row2["38"] + $g38total;
				$g30total = $row2["30"] + $g30total;
            } */
            
			if (($row4["SHOE_SIZE"] == 39)) {
				$size_no=$row4["SHOE_SIZE"];
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_39"] .  '</td>';
                $g39total  = $row2["SZ_39"] + $g39total;
            }
			
			if (($row4["SHOE_SIZE"] == 10)) {
				$size_no=$row4["SHOE_SIZE"];
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_10"] .  '</td>';
                $g10total  = $row2["SZ_10"] + $g10total;
            }
			
			
          /*   if (($row4["SHOE_SIZE"] == 39) || ($row4["SHOE_SIZE"] == 10)) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["39"] . $row2["10"] . '</td>';
                $g10total = $row2["10"] + $g10total;
                $g39total = $row2["39"] + $g39total;
            } */
            
				if (($row4["SHOE_SIZE"] == 40)) {
				$size_no=$row4["SHOE_SIZE"];
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_40"] .  '</td>';
                $g40total  = $row2["SZ_40"] + $g40total;
            }
			
				if (($row4["SHOE_SIZE"] == 10.5)) {
				$size_no=$row4["SHOE_SIZE"];
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_10_5"] .  '</td>';
                $g105total  = $row2["SZ_10_5"] + $g105total;
            }
			
          /*   if (($row4["SHOE_SIZE"] == 40) || ($row4["SHOE_SIZE"] == 10.5)) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["40"] . $row2["10.5"] . '</td>';
                $g105total = $row2["10.5"] + $g105total;
                $g40total  = $row2["40"] + $g40total;
            } */
            
            if (($row4["SHOE_SIZE"] == 41) ) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_41"] . '</td>';
                
                $g41total = $row2["SZ_41"] + $g41total;
            }
			
			 if ( ($row4["SHOE_SIZE"] == 11)) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_11"] . '</td>';
                $g11total = $row2["SZ_11"] + $g11total;
            }
			
			
            
            if (($row4["SHOE_SIZE"] == 42) ) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_42"] . '</td>';
                
                $g42total  = $row2["SZ_42"] + $g42total;
            }
            
			   if (($row4["SHOE_SIZE"] == 11.5)) {
                $table .= ' <td style="border: 1px solid black; text-align: right">'. $row2["SZ_11_5"] . '</td>';
                $g115total = $row2["SZ_11_5"] + $g115total;
                
            }
			
            if ( ($row4["SHOE_SIZE"] == 12)) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_12"] . '</td>';
                $g12total = $row2["SZ_12"] + $g12total;
                
            }
			
			 if (($row4["SHOE_SIZE"] == 43) ) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_43"] . '</td>';
                
                $g43total = $row2["SZ_43"] + $g43total;
            }
            
            if ( ($row4["SHOE_SIZE"] == 13)) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_13"] . '</td>';
                $g13total = $row2["SZ_13"] + $g13total;
                
            }
			
			
			  if (($row4["SHOE_SIZE"] == 44) ) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_44"] . '</td>';
              
                $g44total = $row2["SZ_44"] + $g44total;
            }
			
            
            if ( ($row4["SHOE_SIZE"] == 14)) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_14"] . '</td>';
                $g14total = $row2["SZ_14"] + $g14total;
          
            }
			
			  if (($row4["SHOE_SIZE"] == 45) ) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_45"] . '</td>';
    
                $g45total = $row2["SZ_45"] + $g45total;
            }
			
               
            if (($row4["SHOE_SIZE"] == 46)) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_46"] . '</td>';
         
                $g46total = $row2["SZ_46"] + $g46total;
            }
			
            if ( ($row4["SHOE_SIZE"] == 15)) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_15"] . '</td>';
                $g15total = $row2["SZ_15"] + $g15total;
              
            }
            
            if (($row4["SHOE_SIZE"] == 47) ) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_47"] . '</td>';
               
                $g47total = $row2["SZ_47"] + $g47total;
            }
			
			 if ( ($row4["SHOE_SIZE"] == 16)) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_16"] . '</td>';
                $g16total = $row2["SZ_16"] + $g16total;
              
            }
            
            if (($row4["SHOE_SIZE"] == 48) ) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_48"]. '</td>';
              
                $g48total = $row2["SZ_48"] + $g48total;
            }
			
			  if (($row4["SHOE_SIZE"] == 17)) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_17"] . '</td>';
                $g17total = $row2["SZ_17"] + $g17total;
               
            }
			
			 if (($row4["SHOE_SIZE"] == 23)) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_23"] . '</td>';
                $g23total = $row2["SZ_23"] + $g23total;
               
            }
			 if (($row4["SHOE_SIZE"] == 24)) {
                $table .= ' <td style="border: 1px solid black; text-align: right">' . $row2["SZ_24"] . '</td>';
                $g24total = $row2["SZ_24"] + $g24total;
               
            } 
            
        }
        $table .= '<td  style="border: 1px solid black; text-align: right;">' . $row2["LOT_SIZE"] . '</td></tr>';
        $gtotal = $row2["LOT_SIZE"] + $gtotal;
    }
	$gt1= $g1total;
    $gt2= $g2total;
    $gt3= $g3total;
	$gt355= $g355total+$g26total+$g18total;
    $gt4= $g4total;
    $gt45= $g45total;
    $gt5= $g5total;
    $gt55= $g55total;
    $gt31 = $g6total + $g31total+$g25total;
    $gt32 = $g65total + $g32total+$g255total;
    $gt33 = $g7total + $g33total+$g26total;
    $gt34 = $g75total + $g34total+$g265total;
    $gt35 = $g8total + $g35total+$g27total;
    $gt36 = $g85total + $g36total+$g28total;
    $gt37 = $g9total + $g37total+$g29total;
    $gt38 = $g95total + $g38total+$g30total ;
	
    $gt39 = $g10total + $g39total;
    $gt40 = $g105total + $g40total;
    $gt41 = $g11total + $g41total;
    $gt42 = $g115total + $g42total;
    $gt43 = $g12total + $g43total;
    $gt44 = $g13total + $g44total;
    $gt45 = $g14total + $g45total;
    $gt46 = $g15total + $g46total;
    $gt47 = $g16total + $g47total;
    $gt48 = $g17total + $g48total;
    $gt275=$g275total ;
    
    $table .= '<tr style="border: 1px solid black;"><td colspan="6" style="text-align: right; font-weight:bold;">Total</td>';
    
    $stid5 = odbc_exec($conn_ifs, $queryShoeSize);
   // oci_execute($stid5);
    while ($row5 = odbc_fetch_array($stid5)) {
        $bb = $row5["SHOE_SIZE"];
		if (($row5["SHOE_SIZE"] == 1)) {
            $table .= '<td style="border: 1px solid black; text-align: right;  font-weight:bold;">' . $gt1 . '</td>';
        }
if (($row5["SHOE_SIZE"] == 2)) {
            $table .= '<td style="border: 1px solid black; text-align: right;  font-weight:bold;">' . $gt2 . '</td>';
        }
 
	if (($row5["SHOE_SIZE"] == 3)) {
            $table .= '<td style="border: 1px solid black; text-align: right;  font-weight:bold;">' . $gt3 . '</td>';
        }

        
        if (($row5["SHOE_SIZE"] == 3.5)) {
            $table .= '<td style="border: 1px solid black; text-align: right;  font-weight:bold;">' . $gt355 . '</td>';
        } 


if (($row5["SHOE_SIZE"] == 4)) {
            $table .= '<td style="border: 1px solid black; text-align: right;  font-weight:bold;">' . $gt4 . '</td>';
        }
if (($row5["SHOE_SIZE"] == 4.5)) {
            $table .= '<td style="border: 1px solid black; text-align: right;  font-weight:bold;">' . $gt45 . '</td>';
        }
 
	if (($row5["SHOE_SIZE"] == 5)) {
            $table .= '<td style="border: 1px solid black; text-align: right;  font-weight:bold;">' . $gt5 . '</td>';
        }

        
        if (($row5["SHOE_SIZE"] == 5.5)) {
            $table .= '<td style="border: 1px solid black; text-align: right;  font-weight:bold;">' . $gt55 . '</td>';
        }

        if (($row5["SHOE_SIZE"] == 31) || ($row5["SHOE_SIZE"] == 6)|| ($row5["SHOE_SIZE"] == 25)) {
            $table .= '<td style="border: 1px solid black; text-align: right;  font-weight:bold;">' . $gt31 . '</td>';
        }
        
        if (($row5["SHOE_SIZE"] == 32) || ($row5["SHOE_SIZE"] == 6.5)|| ($row5["SHOE_SIZE"] == 25.5)) {
            $table .= '<td style="border: 1px solid black; text-align: right; font-weight:bold;">' . $gt32 . '</td>';
        }        
        
        
        if (($row5["SHOE_SIZE"] == 33) || ($row5["SHOE_SIZE"] == 7)|| ($row5["SHOE_SIZE"] == 26)){
            $table .= '<td style="border: 1px solid black; font-weight:bold; text-align: right">' . $gt33 . '</td>';
        }
        
        if (($row5["SHOE_SIZE"] == 34) || ($row5["SHOE_SIZE"] == 7.5)|| ($row5["SHOE_SIZE"] ==26.5)) {
            $table .= '<td style="border: 1px solid black; font-weight:bold; text-align: right">' . $gt34 . '</td>';
        }
        
        if (($row5["SHOE_SIZE"] == 35) || ($row5["SHOE_SIZE"] == 8)|| ($row5["SHOE_SIZE"] == 27)) {
            $table .= '<td style="border: 1px solid black; font-weight:bold; text-align: right">' . $gt35 . '</td>';
        }

         if ( ($row5["SHOE_SIZE"] == 27.5)) {
            $table .= '<td style="border: 1px solid black; font-weight:bold; text-align: right">' . $gt275 . '</td>';
        }
        
        if (($row5["SHOE_SIZE"] == 36) || ($row5["SHOE_SIZE"] == 8.5)|| ($row5["SHOE_SIZE"] == 28)) {
            $table .= '<td style="border: 1px solid black; font-weight:bold; text-align: right">' . $gt36 . '</td>';
        }
        
        if (($row5["SHOE_SIZE"] == 37) || ($row5["SHOE_SIZE"] == 9)|| ($row5["SHOE_SIZE"] == 29)) {
            $table .= '<td style="border: 1px solid black;  font-weight:bold;text-align: right">' . $gt37 . '</td>';
        }
        
        if (($row5["SHOE_SIZE"] == 38) || ($row5["SHOE_SIZE"] == 9.5)||($row5["SHOE_SIZE"] == 30)) {
            $table .= '<td style="border: 1px solid black; font-weight:bold; text-align: right">' . $gt38 . '</td>';
        }
        
        if (($row5["SHOE_SIZE"] == 39) || ($row5["SHOE_SIZE"] == 10)) {
            $table .= '<td style="border: 1px solid black;  font-weight:bold;text-align: right">' . $gt39 . '</td>';
        }
        
        if (($row5["SHOE_SIZE"] == 40) || ($row5["SHOE_SIZE"] == 10.5)) {
            $table .= '<td style="border: 1px solid black; font-weight:bold; width:50px; text-align: right">' . $gt40 . '</td>';
        }
        
        if (($row5["SHOE_SIZE"] == 41) || ($row5["SHOE_SIZE"] == 11)) {
            $table .= '<td style="border: 1px solid black; font-weight:bold; text-align: right">' . $gt41 . '</td>';
        }
        
        if (($row5["SHOE_SIZE"] == 42) || ($row5["SHOE_SIZE"] == 11.5)) {
            $table .= '<td style="border: 1px solid black; font-weight:bold; text-align: right">' . $gt42 . '</td>';
        }
        
        if (($row5["SHOE_SIZE"] == 43) || ($row5["SHOE_SIZE"] == 12)) {
            $table .= '<td style="border: 1px solid black; font-weight:bold; text-align: right">' . $gt43 . '</td>';
        }
        
        if (($row5["SHOE_SIZE"] == 44) || ($row5["SHOE_SIZE"] == 13)) {
            $table .= '<td style="border: 1px solid black; font-weight:bold; text-align: right">' . $gt44 . '</td>';
        }
        
        if (($row5["SHOE_SIZE"] == 45) || ($row5["SHOE_SIZE"] == 14)) {
            $table .= '<td style="border: 1px solid black;  font-weight:bold;text-align: right">' . $gt45 . '</td>';
        }
        
        if (($row5["SHOE_SIZE"] == 46) || ($row5["SHOE_SIZE"] == 15)) {
            $table .= '<td style="border: 1px solid black;  font-weight:bold;text-align: right">' . $gt46 . '</td>';
        }
        
        if (($row5["SHOE_SIZE"] == 47) || ($row5["SHOE_SIZE"] == 16)) {
            $table .= '<td style="border: 1px solid black; font-weight:bold;text-align: right">' . $gt47 . '</td>';
        }
        
        if (($row5["SHOE_SIZE"] == 48) || ($row5["SHOE_SIZE"] == 17)) {
            $table .= '<td style="border: 1px solid black; font-weight:bold; text-align: right">' . $gt48 . '</td>';
        }
        
    }
    
    $table .= '<td  style="border: 1px solid black; font-weight:bold; text-align: right;">' . $gtotal . '</td></tr>';
    
    
    
    
    
    for ($j = 0; $j < 19; $j++) {
        $table .= '<tr style="border: 1px solid black; padding:10px; ">
        <td style="border: 1px solid black; height:25px;">&nbsp;</td>
        <td style="border: 1px solid black;"></td>
        <td style="border: 1px solid black;"></td>
        <td style="border: 1px solid black;"></td>
        <td style="border: 1px solid black;"></td>
        <th style="border: 1px solid black;"></th>';
        for ($k = 0; $k < $auto_col; $k++) {
            $table .= '<th style="border: 1px solid black; text-align: right"></ th>';
        }
        $table .= '<th style="border: 1px solid black;text-align: right"></th>
   
        </tr>';
    }
    
    
    $table .= '</table>';
    
    
} // jobcard loop


require_once 'mpdf_helper.php';

$html     = $table;
//echo $table;
$filename = $file_name;


//$footer = "<div align='center' style='font-size:10px;'>Page {PAGENO} of {nbpg}</div><div align:'right' style='font-size:8px;'>Print:" . date("Y-m-d H i s") . "</div>";
$footer = "";
$m_top  = 10; // TOP margin for header part add;
pdf_create($html, $filename, "L", "L", $header, $footer, $m_top);

//echo $table;