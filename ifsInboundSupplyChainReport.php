<?php 
include('admin/connection.php');
include("home_ib.php");
    $pr_date_from = $_REQUEST['pr_date_from'];
    $pr_date_to = $_REQUEST['pr_date_to'];
     $purchase_order_no = $_REQUEST['purchase_order_no'];
     $ifsSql = "SELECT CONTRACT
    ,SEASON
    ,BRAND_NAME
    ,PROJECT_NAME
    ,PROJECTED_QTY
    ,ORDER_RECEIVE_DATE
    ,ORDER_RELEASE_DATE ,EARLIEST_FREEZING_MONTH , EARLIEST_CD_DATE, MRP_REQUESTED_GOODS_READY_DATE , 
    CASE WHEN MODE_OF_SHIPMENT = 'Sea' THEN MRP_REQUESTED_GOODS_READY_DATE + NVL (SEA_LEAD_DAY, 0) 
    WHEN MODE_OF_SHIPMENT = 'Air' THEN MRP_REQUESTED_GOODS_READY_DATE + NVL (AIR_LEAD_DAY, 0) WHEN MODE_OF_SHIPMENT = 'Road' 
    THEN MRP_REQUESTED_GOODS_READY_DATE + NVL (road_lead_day, 0) END As REQUIRED_TENTATIVE_DELIVERY_DATE, 
    (CASE WHEN MODE_OF_SHIPMENT = 'Sea' THEN MRP_REQUESTED_GOODS_READY_DATE + NVL (SEA_LEAD_DAY, 0) WHEN MODE_OF_SHIPMENT = 'Air'
     THEN MRP_REQUESTED_GOODS_READY_DATE + NVL (AIR_LEAD_DAY, 0) WHEN MODE_OF_SHIPMENT = 'Road' 
     THEN MRP_REQUESTED_GOODS_READY_DATE + NVL (road_lead_day, 0) END) +1 As  PRODUCTION_START_DATE ,
      SUPPLIER_NAME, REQUISITION_NO ,PR_DATE,DELAY_REASON , PART_NO ,DESCRIPTION, ORDER_NO As PURCHASE_ORDER_NO,STATE ,PO_Date,PO_QUANTITY ,
      PO_UOM, PI_NO , PI_DATE , SUP_READ_DATE_PI , FINAL_READY_DATE , ACTUAL_READ_DATE , 
      CASE WHEN ACTUAL_READ_DATE IS NOT NULL AND FINAL_READY_DATE IS NOT NULL THEN FINAL_READY_DATE - ACTUAL_READ_DATE ELSE 0 
      END As READY_DATE_DIFFERENCE , INCOTERM ,MODE_OF_SHIPMENT,AIR_APPROVER ,REASON_AIR,CURRENCY_CODE ,UNIT_PRICE,TOTAL_VALUE ,
      LC_REQUISITION_DATE , LC_OPEN_REQ_DATE , LC_TYPE, LC_NUMBER ,LC_DATE , COMMERCIAL_INV_NO ,COMMERCIAL_INV_DATE,PURCH_QTY_TO_RECEIVE
    ,INVOICE_VALUE
    ,ETD
    ,ETA_DATE
    ,CASE 
        WHEN SUP_READ_DATE_PI IS NOT NULL
            AND ACTUAL_READ_DATE IS NULL
            AND FINAL_READY_DATE IS NULL
            AND MODE_OF_SHIPMENT = 'Sea'
            THEN SUP_READ_DATE_PI + NVL(SEA_LEAD_DAY, 0)
        WHEN SUP_READ_DATE_PI IS NOT NULL
            AND ACTUAL_READ_DATE IS NULL
            AND FINAL_READY_DATE IS NULL
            AND MODE_OF_SHIPMENT = 'Air'
            THEN SUP_READ_DATE_PI + NVL(AIR_LEAD_DAY, 0)
        WHEN SUP_READ_DATE_PI IS NOT NULL
            AND ACTUAL_READ_DATE IS NULL
            AND FINAL_READY_DATE IS NULL
            AND MODE_OF_SHIPMENT = 'Road'
            THEN SUP_READ_DATE_PI + NVL(road_lead_day, 0)
        WHEN SUP_READ_DATE_PI IS NOT NULL
            AND FINAL_READY_DATE IS NOT NULL
            AND ACTUAL_READ_DATE IS NULL
            AND MODE_OF_SHIPMENT = 'Sea'
            THEN FINAL_READY_DATE + NVL(SEA_LEAD_DAY, 0)
        WHEN SUP_READ_DATE_PI IS NOT NULL
            AND FINAL_READY_DATE IS NOT NULL
            AND ACTUAL_READ_DATE IS NULL
            AND MODE_OF_SHIPMENT = 'Air'
            THEN FINAL_READY_DATE + NVL(AIR_LEAD_DAY, 0)
        WHEN SUP_READ_DATE_PI IS NOT NULL
            AND FINAL_READY_DATE IS NOT NULL
            AND ACTUAL_READ_DATE IS NULL
            AND MODE_OF_SHIPMENT = 'Road'
            THEN FINAL_READY_DATE + NVL(road_lead_day, 0)
        WHEN SUP_READ_DATE_PI IS NOT NULL
            AND FINAL_READY_DATE IS NOT NULL
            AND ACTUAL_READ_DATE IS NOT NULL
            AND MODE_OF_SHIPMENT = 'Sea'
            THEN ACTUAL_READ_DATE + NVL(SEA_LEAD_DAY, 0)
        WHEN SUP_READ_DATE_PI IS NOT NULL
            AND FINAL_READY_DATE IS NOT NULL
            AND ACTUAL_READ_DATE IS NOT NULL
            AND MODE_OF_SHIPMENT = 'Air'
            THEN ACTUAL_READ_DATE + NVL(AIR_LEAD_DAY, 0)
        WHEN SUP_READ_DATE_PI IS NOT NULL
            AND FINAL_READY_DATE IS NOT NULL
            AND ACTUAL_READ_DATE IS NOT NULL
            AND MODE_OF_SHIPMENT = 'Road'
            THEN ACTUAL_READ_DATE + NVL(road_lead_day, 0)
        ELSE NULL
        END As TENTATIVE_DELIVERY_DATE
    ,CASE 
        WHEN REVISED_TDD IS NOT NULL
            AND SHIPMENT_DATE IS NOT NULL
            THEN SHIPMENT_DATE
        ELSE REVISED_TDD
        END As REVISED_TENTATIVE_DELIVERY_DATE_DUE_TO_LOGISTICS
    ,CASE 
        WHEN SUP_READ_DATE_PI IS NOT NULL
            AND ACTUAL_READ_DATE IS NULL
            AND FINAL_READY_DATE IS NULL
            AND MODE_OF_SHIPMENT = 'Sea'
            THEN SUP_READ_DATE_PI + NVL(SEA_LEAD_DAY, 0)
        WHEN SUP_READ_DATE_PI IS NOT NULL
            AND ACTUAL_READ_DATE IS NULL
            AND FINAL_READY_DATE IS NULL
            AND MODE_OF_SHIPMENT = 'Air'
            THEN SUP_READ_DATE_PI + NVL(AIR_LEAD_DAY, 0)
        WHEN SUP_READ_DATE_PI IS NOT NULL
            AND ACTUAL_READ_DATE IS NULL
            AND FINAL_READY_DATE IS NULL
            AND MODE_OF_SHIPMENT = 'Road'
            THEN SUP_READ_DATE_PI + NVL(road_lead_day, 0)
        WHEN SUP_READ_DATE_PI IS NOT NULL
            AND FINAL_READY_DATE IS NOT NULL
            AND ACTUAL_READ_DATE IS NULL
            AND MODE_OF_SHIPMENT = 'Sea'
            THEN FINAL_READY_DATE + NVL(SEA_LEAD_DAY, 0)
        WHEN SUP_READ_DATE_PI IS NOT NULL
            AND FINAL_READY_DATE IS NOT NULL
            AND ACTUAL_READ_DATE IS NULL
            AND MODE_OF_SHIPMENT = 'Air'
            THEN FINAL_READY_DATE + NVL(AIR_LEAD_DAY, 0)
        WHEN SUP_READ_DATE_PI IS NOT NULL
            AND FINAL_READY_DATE IS NOT NULL
            AND ACTUAL_READ_DATE IS NULL
            AND MODE_OF_SHIPMENT = 'Road'
            THEN FINAL_READY_DATE + NVL(road_lead_day, 0)
        WHEN SUP_READ_DATE_PI IS NOT NULL
            AND FINAL_READY_DATE IS NOT NULL
            AND ACTUAL_READ_DATE IS NOT NULL
            AND MODE_OF_SHIPMENT = 'Sea'
            THEN ACTUAL_READ_DATE + NVL(SEA_LEAD_DAY, 0)
        WHEN SUP_READ_DATE_PI IS NOT NULL
            AND FINAL_READY_DATE IS NOT NULL
            AND ACTUAL_READ_DATE IS NOT NULL
            AND MODE_OF_SHIPMENT = 'Air'
            THEN ACTUAL_READ_DATE + NVL(AIR_LEAD_DAY, 0)
        WHEN SUP_READ_DATE_PI IS NOT NULL
            AND FINAL_READY_DATE IS NOT NULL
            AND ACTUAL_READ_DATE IS NOT NULL
            AND MODE_OF_SHIPMENT = 'Road'
            THEN ACTUAL_READ_DATE + NVL(road_lead_day, 0)
        ELSE NULL
        END As CAl_Actual_date,
        CASE 
        WHEN FINAL_READY_DATE IS NOT NULL
            THEN FINAL_READY_DATE
        ELSE SHIPMENT_DATE
        END As TENTATIVE_DELIVERY_DATE_DIFFERENCE
    ,ACTUAL_DEL_FACTORY_DATE
    ,SID_AUTHORIAZATION_DATE
    ,PO_NOTE
    ,NOTE
    ,SUPPLIER_REVIEW
    ,DATE_ENTERED
FROM (
    SELECT pr_po.CONTRACT
        ,pr_po.REQUISITION_NO
        ,SEASON
        ,BRAND_NAME
        ,PROJECT_NAME
        ,pr_po.DELAY_REASON
        ,ORDER_RECEIVE_DATE
        ,ORDER_RELEASE_DATE
        ,REQUIRED_TDD
        ,PROJECTED_QTY
        ,PRODUCTION_START_DATE
        ,EARLIEST_FREEZING_MONTH
        ,EARLIEST_CD_DATE
        ,SUPPLIER_NAME
        ,PR_DATE
        ,PART_NO
        ,DESCRIPTION
        ,MRP_REQUESTED_GOODS_READY_DATE
        ,INCOTERM
        ,SEA_LEAD_DAY
        ,AIR_LEAD_DAY
        ,road_lead_day
        ,MODE_OF_SHIPMENT
        ,AIR_APPROVER
        ,REASON_AIR
        ,REQ_LINE
        ,REQ_RELEASE
        ,NVL(pr_po.ORDER_NO, 'NULL') As ORDER_NO
        ,STATE
        ,PO_QUANTITY
        ,PO_UOM
        ,PI_NO
        ,PI_DATE
        ,pr_po.CF\$_C_ISC_SUP_READ_DATE_PI AS SUP_READ_DATE_PI
        ,pr_po.CF\$_C_ISC_FINAL_READY_DATE AS FINAL_READY_DATE
        ,pr_po.CF\$_C_ISC_ACTUAL_READ_DATE AS ACTUAL_READ_DATE
        ,pr_po.CF\$_C_ISC_LC_OPEN_REQ_DATE AS LC_OPEN_REQ_DATE
        ,pr_po.CF\$_I_ISC_LC_TYPE AS LC_TYPE
        ,REVISED_TDD
        ,SUPPLIER_READY_DATE
        ,REVISED_READY_DATE
        ,READY_DATE_DIFF
        ,TDD
        ,TDD_DIFFERENCE
        ,CURRENCY_CODE
        ,UNIT_PRICE
        ,TOTAL_VALUE
        ,LC_REQUISITION_DATE
        ,LC_NUMBER
        ,LC_DATE
        ,PO_NOTE
        ,SHIPMENT_ID
        ,COMMERCIAL_INV_NO
        ,COMMERCIAL_INV_DATE
        ,PURCH_QTY_TO_RECEIVE
        ,INVOICE_VALUE
        ,ETD
        ,ETA_DATE
        ,ACTUAL_DEL_FACTORY_DATE
        ,SID_AUTHORIAZATION_DATE
        ,SHIPMENT_DATE
        ,NOTE
        ,SUPPLIER_REVIEW
        ,pr_po.PO_LINE_NO
        ,pr_po.PO_Date
        ,pr_po.DATE_ENTERED
    FROM (
        SELECT PR.contract
            ,pr.REQUISITION_NO
            ,LINE_NO
            ,RELEASE_NO
            ,SEASON
            ,DELAY_REASON
            ,BRAND_NAME
            ,PROJECT_NAME
            ,ORDER_RECEIVE_DATE
            ,ORDER_RELEASE_DATE
            ,REQUIRED_TDD
            ,PROJECTED_QTY
            ,PRODUCTION_START_DATE
            ,EARLIEST_FREEZING_MONTH
            ,EARLIEST_CD_DATE
            ,SUPPLIER_NAME
            ,PR_DATE
            ,PART_NO
            ,DESCRIPTION
            ,MRP_REQUESTED_GOODS_READY_DATE
            ,INCOTERM
            ,SEA_LEAD_DAY
            ,AIR_LEAD_DAY
            ,road_lead_day
            ,MODE_OF_SHIPMENT
            ,AIR_APPROVER
            ,REASON_AIR
            ,REQ_LINE
            ,REQ_RELEASE
            ,ORDER_NO
            ,PO_NO
            ,STATE
            ,PO_QUANTITY
            ,PO_UOM
            ,SUPPLIER_READY_DATE
            ,REVISED_READY_DATE
            ,READY_DATE_DIFF
            ,TDD
            ,TDD_DIFFERENCE
            ,CURRENCY_CODE
            ,UNIT_PRICE
            ,TOTAL_VALUE
            ,LC_REQUISITION_DATE
            ,LC_NUMBER
            ,LC_DATE
            ,PO_NOTE
            ,PO.po_line_no
            ,PO.po_relese_no
            ,po.PO_Date
            ,po.PI_NO
            ,po.PI_DATE
            ,PO.CF\$_C_ISC_SUP_READ_DATE_PI
            ,PO.CF\$_C_ISC_FINAL_READY_DATE
            ,PO.CF\$_C_ISC_ACTUAL_READ_DATE
            ,po.CF\$_C_ISC_LC_OPEN_REQ_DATE
            ,po.CF\$_I_ISC_LC_TYPE
            ,REVISED_TDD
            ,PO.DATE_ENTERED
        FROM (
            SELECT pr.contract
                ,pr.REQUISITION_NO
                ,prl.line_no
                ,prl.release_no
                ,CF\$_C_ISC_SEASON AS SEASON
                ,CF\$_C_ISC_BRAND_NAME AS Brand_Name
                ,CF\$_C_ISC_PROJECT_NAME AS Project_Name
                ,CF\$_C_ORDER_RECEIVE_DATE AS Order_Receive_Date
                ,CF\$_C_ORDER_RELEASE_DATE AS order_release_date
                ,NULL REQUIRED_TDD
                ,CF\$_C_PROJECT_QTY AS Projected_Qty
                ,NULL PRODUCTION_START_DATE
                ,CF\$_C_ISC_EARLIEST_FREEZ AS Earliest_Freezing_Month
                ,CF\$_C_ISC_EARLIEST_CD_DATE AS Earliest_CD_Date
                ,pr.CF\$_C_ISC_DELAY_REASON AS DELAY_REASON
                ,ifsapp.Supplier_API.Get_Vendor_Name(prl.vendor_no) Supplier_Name
                ,REQUISITION_DATE PR_Date
                ,prl.PART_NO
                ,prl.DESCRIPTION
                ,prl.WANTED_DELIVERY_DATE AS MRP_requested_goods_ready_date
                ,SI.CF\$_ISC_INCOTERM As INCOTERM
                ,si.CF\$_ISC_SEA_TLT As sea_lead_day
                ,si.CF\$_ISC_AIR_TLT As air_lead_day
                ,si.CF\$_ISC_ROAD_LEAD_TIME As road_lead_day
                ,pr.CF\$_C_ISC_MODE_SHIPMENT As MODE_OF_SHIPMENT
                ,PR.CF\$_C_ISC_AIR_APPROVER As AIR_APPROVER
                ,PR.CF\$_C_ISC_REASON_AIR As REASON_AIR
            FROM ifsapp.PURCHASE_REQUISITION_cfv pr
                ,ifsapp.PURCHASE_REQ_LINE_PART prl
                ,ifsapp.SUPPLIER_INFO_GENERAL_CFV SI
            WHERE PRL.VENDOR_NO = SI.SUPPLIER_ID
                AND pr.requisition_no = prl.requisition_no
                AND pr.contract = prl.contract
            
             
            ) PR
        FULL OUTER JOIN (
            SELECT pol.contract
                ,pol.REQUISITION_NO
                ,pol.REQ_LINE
                ,pol.REQ_RELEASE
                ,pol.order_no
                ,pol.LINE_NO po_line_no
                ,pol.RELEASE_NO po_relese_no
                ,poL.ORDER_NO PO_No
                ,poL.STATE
                ,POL.BUY_QTY_DUE po_QUANTITY
                ,POL.BUY_UNIT_MEAS po_uom
                ,POL.CF\$_SUP_DEL_DT Supplier_Ready_Date
                ,POLP.C_REV_SHIP_DEL_DATE Revised_Ready_Date
                ,CASE 
                    WHEN POL.CF\$_SUP_DEL_DT IS NOT NULL
                        AND POLP.C_REV_SHIP_DEL_DATE IS NOT NULL
                        THEN POL.CF\$_SUP_DEL_DT - POLP.C_REV_SHIP_DEL_DATE
                    ELSE NULL
                    END Ready_Date_diff
                ,NULL TDD
                ,NULL TDD_Difference
                ,POLP.CURRENCY_CODE
                ,POLP.FBUY_UNIT_PRICE UNIT_PRICE
                ,IFSAPP.Purchase_Order_Line_Part_API.Get_Total_In_Order_Curr(POLP.Order_No, POLP.Line_No, POLP.Release_No) TOTAL_VALUE
                ,CF\$_C_LC_REQUISITION_DATE LC_REQUISITION_DATE
                ,po.LC_NUMBER
                ,po.LC_EST_DATE LC_Date
                ,pai.NOTE1 po_note
                ,po.DATE_ENTERED PO_Date
                ,po.PI_NO
                ,po.PI_DATE
                ,POLP.CF\$_C_ISC_SUP_READ_DATE_PI
                ,POLP.CF\$_C_ISC_FINAL_READY_DATE
                ,POLP.CF\$_C_ISC_ACTUAL_READ_DATE
                ,po.CF\$_C_ISC_LC_OPEN_REQ_DATE
                ,po.CF\$_I_ISC_LC_TYPE
                ,polp.CF\$_C_REVISED_TDD REVISED_TDD
                ,po.DATE_ENTERED
            FROM ifsapp.PURCHASE_ORDER_LINE_ALL_CFV pol
                ,IFSAPP.PURCHASE_ORDER_LINE_PART_CFV POLP
                ,ifsapp.PURCHASE_ORDER_cfv po
                ,ifsapp.PURCH_ADDITIONAL_INFO pai
            WHERE pai.order_no = po.order_no
                AND POLP.ORDER_NO = POL.ORDER_NO
                AND POLP.LINE_no = pol.REQ_LINE
                AND POLP.RELEASE_NO = pol.REQ_RELEASE
                AND po.order_no = pol.order_no
                AND po.contract = pol.contract
               
                AND pol.contract ='UNIT1'
              
            )PO ON pr.contract = po.contract
            AND pr.REQUISITION_NO = po.REQUISITION_NO
            AND pr.LINE_NO = po.REQ_LINE
            AND pr.RELEASE_NO = po.REQ_RELEASE
           
        ) pr_po
    FULL OUTER JOIN (
        SELECT si.CONTRACT
            ,si.SHIPMENT_ID
            ,si.ORDER_NO
            ,si.LINE_NO
            ,si.RELEASE_NO
            ,COMMERCIAL_INV_NO
            ,COMMERCIAL_INV_DATE
            ,si.PURCH_QTY_TO_RECEIVE
            ,ifsapp.Purchase_Order_Line_API.Get_Buy_Unit_Price(ORDER_NO, LINE_NO, RELEASE_NO) INVOICE_VALUE
            ,BILL_ENTRY_DATE ETD
            ,ETA_DATE
            ,CF\$_ACT_DEL_AT_FACT Actual_Del_Factory_Date
            ,(
                SELECT MAX(Date_Entered)
                FROM ifsapp.C_SHIPMENT_HISTORY
                WHERE MESSAGE_TEXT = 'Authorized'
                    AND SHIPMENT_ID = si.SHIPMENT_ID
                ) SID_AUTHORIAZATION_DATE
            ,ps.SHIPMENT_DATE
            ,ps.NOTE
            ,NULL SUPPLIER_REVIEW
        FROM ifsapp.PURINV_SHIPMENTS_cfv ps
            ,ifsapp.C_SHIPMENT_LINES si
        WHERE ps.SHIPMENT_ID = si.SHIPMENT_ID
           
        ) ship ON pr_po.contract = ship.contract
        AND pr_po.ORDER_NO = ship.ORDER_NO
        AND pr_po.PO_LINE_NO = ship.LINE_NO
        AND pr_po.RELEASE_NO = ship.RELEASE_NO
        
    ) aa
WHERE aa.DATE_ENTERED between TO_DATE('$pr_date_from','yyyy/mm/dd') and TO_DATE('$pr_date_to','yyyy/mm/dd') ";

//aa.REQUISITION_NO ='4594953699'";
//and  aa.order_no = '$purchase_order_no'

      $result = odbc_exec($conn_ifs,$ifsSql);

     // echo $ifsSql;
?>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.6.2/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.6.2/js/bootstrap.min.js"></script>
   <div>
    <table class="table table-bordered table-striped">
        <tr>
            <th>CONTRACT</th>
            <th>SEASON</th>
            <th>BRAND NAME</th>
            <th>PROJECT NAME</th> 
            <th>PROJECTED_QTY</th>   
            <th>ORDER_RECEIVE_DATE</th>
            <th>ORDER_RELEASE_DATE</th>
            <th>EARLIEST_FREEZING_MONTH</th>
            <th>EARLIEST_CD_DATE</th>
            <th>MRP_REQUESTED_GOODS_READY_DATE</th>
            <th>REQUIRED_TENTATIVE_DELIVERY_DATE</th>
            <th>PRODUCTION_START_DATE</th>
            <th>SUPPLIER_NAME</th>
            <th>REQUISITION_NO</th>
            <th>PR_DATE</th>
            <th>DELAY_REASON</th>
            <th>PART_NO</th>
            <th>DESCRIPTION</th>
            <th>PURCHASE_ORDER_NO</th>
            <th>STATE</th>
            <th>PO_DATE</th>
            <th>PO_QUANTITY</th>
            <th>PO_UOM</th>
            <th>PI_NO</th>
            <th>PI_DATE</th>
            <th>SUP_READ_DATE_PI</th>
            <th>FINAL_READY_DATE</th>
            <th>ACTUAL_READ_DATE</th>
            <th>READY_DATE_DIFFERENCE</th>
            <th>INCOTERM</th>
            <th>MODE_OF_SHIPMENT</th>
            <th>AIR_APPROVER</th>
            <th>REASON_AIR</th>
            <th>CURRENCY_CODE</th>
            <th>UNIT_PRICE</th>
            <th>TOTAL_VALUE</th>
            <th>LC_REQUISITION_DATE</th>
            <th>LC_OPEN_REQ_DATE</th>
            <th>LC_TYPE</th>
            <th>LC_NUMBER</th>
            <th>LC_DATE</th>
            <th>COMMERCIAL_INV_NO</th>
            <th>COMMERCIAL_INV_DATE</th>
            <th>PURCH_QTY_TO_RECEIVE</th>
            <th>INVOICE_VALUE</th>
            <th>ETD</th>
            <th>ETA_DATE</th>
            <th>TENTATIVE_DELIVERY_DATE</th>
            <th>REVISED_TENTATIVE_DELIVERY_DATE_DUE_TO_LOGISTICS</th>
            <th>CAL_ACTUAL_DATE</th>
            <th>TENTATIVE_DELIVERY_DATE_DIFFERENCE</th>
            <th>ACTUAL_DEL_FACTORY_DATE</th>
            <th>SID_AUTHORIAZATION_DATE</th>
            <th>PO_NOTE</th>
            <th>NOTE</th>
            <th>SUPPLIER_REVIEW</th>


        </tr>
        <tbody>
           <?php 
           ?>
           <tr>
            <?php
            while(odbc_fetch_row($result)){
                $contract = odbc_result($result,'CONTRACT');
                $season = odbc_result($result,'SEASON');
                $brand_name = odbc_result($result,'BRAND_NAME');
                $project_name = odbc_result($result,'PROJECT_NAME');
                $PROJECTED_QTY = odbc_result($result,'PROJECTED_QTY');
                $ORDER_RECEIVE_DATE = odbc_result($result,'ORDER_RECEIVE_DATE');
                $ORDER_RELEASE_DATE =  odbc_result($result,'ORDER_RELEASE_DATE');
                $EARLIEST_FREEZING_MONTH =  odbc_result($result,'EARLIEST_FREEZING_MONTH');
                $EARLIEST_CD_DATE =  odbc_result($result,'EARLIEST_CD_DATE');
                $MRP_REQUESTED_GOODS_READY_DATE =  odbc_result($result,'MRP_REQUESTED_GOODS_READY_DATE');
                $REQUIRED_TENTATIVE_DELIVERY_DATE =  odbc_result($result,'REQUIRED_TENTATIVE_DELIVERY_DATE');
                $PRODUCTION_START_DATE =  odbc_result($result,'PRODUCTION_START_DATE');
                $SUPPLIER_NAME =  odbc_result($result,'SUPPLIER_NAME');
                $REQUISITION_NO =  odbc_result($result,'REQUISITION_NO');
                $PR_DATE =  odbc_result($result,'PR_DATE');
                $DELAY_REASON =  odbc_result($result,'DELAY_REASON');
                $PART_NO=  odbc_result($result,'PART_NO');
                $DESCRIPTION =  odbc_result($result,'DESCRIPTION');
                $PURCHASE_ORDER_NO =  odbc_result($result,'PURCHASE_ORDER_NO');
                $STATE =  odbc_result($result,'STATE');
                $PO_DATE =  odbc_result($result,'PO_DATE');
                $PO_QUANTITY =  odbc_result($result,'PO_QUANTITY');
                $PO_UOM =  odbc_result($result,'PO_UOM');
                $PI_NO =  odbc_result($result,'PI_NO');
                $PI_DATE =  odbc_result($result,'PI_DATE');
                $SUP_READ_DATE_PI =  odbc_result($result,'SUP_READ_DATE_PI');
                $FINAL_READY_DATE =  odbc_result($result,'FINAL_READY_DATE');
                $ACTUAL_READ_DATE =  odbc_result($result,'ACTUAL_READ_DATE');
                $READY_DATE_DIFFERENCE =  odbc_result($result,'READY_DATE_DIFFERENCE');
                $INCOTERM =  odbc_result($result,'INCOTERM');
                $MODE_OF_SHIPMENT =  odbc_result($result,'MODE_OF_SHIPMENT');
                $AIR_APPROVER =  odbc_result($result,'AIR_APPROVER');
                $REASON_AIR =  odbc_result($result,'REASON_AIR');
                $CURRENCY_CODE =  odbc_result($result,'CURRENCY_CODE');
                $UNIT_PRICE =  odbc_result($result,'UNIT_PRICE');
                $TOTAL_VALUE =  odbc_result($result,'TOTAL_VALUE');
                $LC_REQUISITION_DATE =  odbc_result($result,'LC_REQUISITION_DATE');
                $LC_OPEN_REQ_DATE =  odbc_result($result,'LC_OPEN_REQ_DATE');
                $LC_TYPE =  odbc_result($result,'LC_TYPE');
                $LC_NUMBER =  odbc_result($result,'LC_NUMBER');
                $LC_DATE =  odbc_result($result,'LC_DATE');
                $COMMERCIAL_INV_NO =  odbc_result($result,'COMMERCIAL_INV_NO');
                $COMMERCIAL_INV_DATE =  odbc_result($result,'COMMERCIAL_INV_DATE');
                $PURCH_QTY_TO_RECEIVE =  odbc_result($result,'PURCH_QTY_TO_RECEIVE');
                $INVOICE_VALUE =  odbc_result($result,'INVOICE_VALUE');
                $ETD =  odbc_result($result,'ETD');
                $ETA_DATE =  odbc_result($result,'ETA_DATE');
                $TENTATIVE_DELIVERY_DATE =  odbc_result($result,'TENTATIVE_DELIVERY_DATE');
                $REVISED_TENTATIVE_DELIVERY_DATE_DUE_TO_LOGISTICS =  odbc_result($result,'REVISED_TENTATIVE_DELIVERY_DATE_DUE_TO_LOGISTICS');
                $CAL_ACTUAL_DATE =  odbc_result($result,'CAL_ACTUAL_DATE');
                $TENTATIVE_DELIVERY_DATE_DIFFERENCE =  odbc_result($result,'TENTATIVE_DELIVERY_DATE_DIFFERENCE');
                $ACTUAL_DEL_FACTORY_DATE =  odbc_result($result,'ACTUAL_DEL_FACTORY_DATE');
                $SID_AUTHORIAZATION_DATE =  odbc_result($result,'SID_AUTHORIAZATION_DATE');
                $PO_NOTE =  odbc_result($result,'PO_NOTE');
                $NOTE =  odbc_result($result,'NOTE');
                $SUPPLIER_REVIEW =  odbc_result($result,'SUPPLIER_REVIEW');


           ?>
           <td><?php echo $contract ?></td>
           <td><?php echo $season ?></td>
           <td><?php echo $brand_name ?></td>
           <td><?php echo $project_name ?></td>
           <td><?php echo $PROJECTED_QTY ?></td>
            <td><?php echo $ORDER_RECEIVE_DATE ?></td>
            <td><?php echo $ORDER_RELEASE_DATE ?></td>
            <td><?php echo $EARLIEST_FREEZING_MONTH ?></td>
            <td><?php echo $EARLIEST_CD_DATE ?></td>
            <td><?php echo $MRP_REQUESTED_GOODS_READY_DATE ?></td>
            <td><?php echo $REQUIRED_TENTATIVE_DELIVERY_DATE ?></td>
            <td><?php echo $PRODUCTION_START_DATE ?></td>
            <td><?php echo $SUPPLIER_NAME ?></td>
            <td><?php echo $REQUISITION_NO ?></td>
            <td><?php echo $PR_DATE ?></td>
            <td><?php echo $DELAY_REASON ?></td>
            <td><?php echo $PART_NO ?></td>
            <td><?php echo $DESCRIPTION ?></td>
            <td><?php echo $PURCHASE_ORDER_NO ?></td>
            <td><?php echo $STATE ?></td>
            <td><?php echo $PO_DATE ?></td>
            <td><?php echo $PO_QUANTITY ?></td>
            <td><?php echo $PO_UOM ?></td>
            <td><?php echo $PI_NO ?></td>
            <td><?php echo $PI_DATE ?></td>
            <td><?php echo $SUP_READ_DATE_PI ?></td>
            <td><?php echo $FINAL_READY_DATE ?></td>
            <td><?php echo $ACTUAL_READ_DATE ?></td>
            <td><?php echo $READY_DATE_DIFFERENCE ?></td>
            <td><?php echo $INCOTERM ?></td>
            <td><?php echo $MODE_OF_SHIPMENT ?></td>
            <td><?php echo $AIR_APPROVER ?></td>
            <td><?php echo $REASON_AIR ?></td>
            <td><?php echo $CURRENCY_CODE ?></td>
            <td><?php echo $UNIT_PRICE ?></td>
            <td><?php echo $TOTAL_VALUE ?></td>
            <td><?php echo $LC_REQUISITION_DATE ?></td>
            <td><?php echo $LC_OPEN_REQ_DATE ?></td>
            <td><?php echo $LC_TYPE ?></td>
            <td><?php echo $LC_NUMBER ?></td>
            <td><?php echo $LC_DATE ?></td>
            <td><?php echo $COMMERCIAL_INV_NO ?></td>
            <td><?php echo $COMMERCIAL_INV_DATE ?></td>
            <td><?php echo $PURCH_QTY_TO_RECEIVE ?></td>
            <td><?php echo $INVOICE_VALUE ?></td>
            <td><?php echo $ETD ?></td>
            <td><?php echo $ETA_DATE ?></td>
            <td><?php echo $TENTATIVE_DELIVERY_DATE ?></td>
            <td><?php echo $REVISED_TENTATIVE_DELIVERY_DATE_DUE_TO_LOGISTICS ?></td>
            <td><?php echo $CAL_ACTUAL_DATE ?></td>
            <td><?php echo $TENTATIVE_DELIVERY_DATE_DIFFERENCE ?></td>
            <td><?php echo $ACTUAL_DEL_FACTORY_DATE ?></td>
            <td><?php echo $SID_AUTHORIAZATION_DATE ?></td>
            <td><?php echo $PO_NOTE ?></td>
            <td><?php echo $NOTE ?></td>
            <td><?php echo $SUPPLIER_REVIEW ?></td>

           
           </tr>
           <?php
            }
           ?>

        </tbody>
    </table>
   </div>
      
