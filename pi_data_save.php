<?php 
if (isset($_POST["submit"])) {
    if (isset($_POST["selected_orders"])) {
        $selectedOrders = $_POST["selected_orders"];

        // Connect to the database
        include "admin/connection.php";

        // Loop through the selected orders and save data into tbl_pi_list
        foreach ($selectedOrders as $orderId) {
            $orderId = intval($orderId); // Ensure it is an integer to prevent SQL injection

            // Fetch data for the selected order
     echo       $sql = "select a.order_id, a.apex_code,a.cust_code,f.cust_address,a.cust_name,a.apex_sales_part,a.cust_item_no,a.order_receive_date,(a.upper_leather_1+'/ '+a.lining+'/'+a.outsole_article) as Data ,a.cd_date,b.carton_qty,c.Size_range,a.totalqty,a.price,(a.totalqty*a.price) as Total_cost,a.po_ref_no,(a.totalqty*d.gross_weight) as Gross_weight,(a.totalqty*d.net_weight) as Net_weight,	
			(a.totalqty*d.cbm) as CBM,a.currency,e.NCD,((a.totalqty*a.price)*(e.NCD/100)) as discount,a.order_status from tbl_order a , view_total_carton_qty b,view_for_size_range c ,
			tbl_PI_weight_info d, tbl_cn_ncd_commission e ,tbl_custome f where  a.order_id = b.order_id  and a.shop_order_no = c.ORDER_NO and a.apex_sales_part=d.apex_sales_part and a.cust_code = e.cust_code and a.cust_code=f.cust_code
            and order_id = $orderId";
            $result = odbc_exec($conn_db, $sql);
            
            if ($result && odbc_fetch_row($result)) {
                // Retrieve data for each column from the selected order
				$cust_code = odbc_result($result, "cust_code");
				$cust_name = odbc_result($result, "cust_name");
                $apex_code = odbc_result($result, "apex_code");
				$cust_address = odbc_result($result,"cust_address");
				$po_ref_no = odbc_result($result,"po_ref_no");
				$apex_sales_part = odbc_result($result,"apex_sales_part");
				$cust_item_no = odbc_result($result,"cust_item_no");				
				$order_receive_date = odbc_result($result, "order_receive_date");
				$upper_leather_1 = odbc_result($result, "upper_leather_1");
                $lining = odbc_result($result, "lining");
				$outsole_article = odbc_result($result,"outsole_article");
				$carton_qty = odbc_result($result,"carton_qty");
				$size_range = odbc_result($result,"size_range");
				$totalqty = odbc_result($result,"totalqty");
				$price = odbc_result($result,"price");
				
				
				
				
                
                // ... other columns ...

                // Insert data into tbl_pi_list
                $insertSql = "INSERT INTO [AFLDB].[dbo].[tbl_PI_list]
           ([pi_no]
           ,[order_id]
           ,[cust_code]
           ,[cust_name]
           ,[cust_address]
           ,[apex_code]
           ,[po_ref_no]
           ,[apex_sales_part]
           ,[cust_item_no]
           ,[order_receive_date]
           ,[data]
           ,[carton_qty]
           ,[size]
           ,[totalqty]
           ,[pi_status]
           ,[user_id])
     VALUES
           ('$pi_no',
           ,'$order_id',
           ,'$cust_code'
           ,'$cust_name', 
           ,'$cust_address', 
           ,'$apex_code'
           ,'$po_ref_no',
           ,'$apex_sales_part',
           ,'$cust_item_no',
           ,'$order_receive_date',
           ,'',
           ,'$carton_qty',
           ,'$size',
           ,'$totalqty',
           ,1,
           ,'')";
                $insertResult = odbc_exec($conn_db, $insertSql);

                if ($insertResult) {
                    echo "Data for Order ID $orderId saved into tbl_pi_list.<br>";
                } else {
                    echo "Error saving data for Order ID $orderId into tbl_pi_list.<br>";
                }
            } else {
                echo "Error fetching data for Order ID $orderId.<br>";
            }
        }

        // Close the database connection
        odbc_close($conn_db);
    }
}

?>
				