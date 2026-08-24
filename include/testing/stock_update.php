
<?php
date_default_timezone_set('Asia/Dhaka');
// put your code here
// Set timezone
// Start date
$To_Date = '01-01-2015';
// End date
$end_date = '01-01-2015';

stock_update($To_Date, $end_date);

function stock_update($To_Date, $end_date) {

    $conn_rpt_app=odbc_connect("report_app","reportapp","reportapp");
    
    
    
    while (strtotime($To_Date) <= strtotime($end_date)) {

        $query = "";
        $query.="
         DECLARE
                    CURSOR c1 is

                 SELECT DISTINCT SUBSTR(IH.PART_NO, 1, 8) ARTICLE ,
                               SUBSTR(IH.PART_NO, 9, 10) SHOE_SIZE,
                                IH.PART_NO Article_With_Size,
                          trunc( nvl(  NVL((SELECT SUM(IPS.QTY_ONHAND) QTY_ONHAND
                              FROM INVENTORY_PART_IN_STOCK@RDB IPS
                             WHERE IPS.CONTRACT like 'G%'
                               AND IPS.PART_NO = ih.PART_NO
                             GROUP BY IPS.PART_NO),
                            0) +
                        NVL((SELECT SUM(M.DIRECTION || M.QUANTITY) * -1
                              FROM IFSAPP.INVENTORY_TRANSACTION_HIST2@RDB M
                             WHERE trunc(M.DATE_CREATED) >= to_date('$To_Date','dd/mm/yyyy')
                               AND ih.PART_NO = M.PART_NO
                               AND M.DIRECTION != '0'
                               AND  M.CONTRACT  like 'G%' ),
                            0) + NVL((SELECT SUM(W.QUANTITY)
                                       FROM IFSAPP.INVENTORY_TRANSACTION_HIST2@RDB W
                                      WHERE  trunc(W.DATE_CREATED) BETWEEN
                                             to_date('$To_Date','dd/mm/yyyy') AND
                                            to_date('$To_Date','dd/mm/yyyy')
                                        AND W.PART_NO = ih.PART_NO
                                        AND W.CONTRACT like 'G%'
                                        AND W.DIRECTION = '+'),
                                     0) - NVL((SELECT SUM(X.QUANTITY)
                                                FROM IFSAPP.INVENTORY_TRANSACTION_HIST2@RDB X
                                               WHERE trunc(X.DATE_CREATED) BETWEEN
                                                      to_date('$To_Date','dd/mm/yyyy') AND
                                            to_date('$To_Date','dd/mm/yyyy')
                                                 AND X.PART_NO = ih.PART_NO
                                                 AND X.CONTRACT like 'G%'
                                                 AND X.DIRECTION = '-'),
                                              0) ,0),2) Retail_Stock_Pair,
                           trunc(nvl(  NVL((SELECT SUM(IPS.QTY_ONHAND) QTY_ONHAND
                              FROM INVENTORY_PART_IN_STOCK@RDB IPS
                             WHERE IPS.CONTRACT like 'D%'
                               AND IPS.PART_NO = ih.PART_NO
                             GROUP BY IPS.PART_NO),
                            0) +
                        NVL((SELECT SUM(M.DIRECTION || M.QUANTITY) * -1
                              FROM IFSAPP.INVENTORY_TRANSACTION_HIST2@RDB M
                             WHERE trunc(M.DATE_CREATED) >=     to_date('$To_Date','dd/mm/yyyy') 
                               AND ih.PART_NO = M.PART_NO
                               AND M.DIRECTION != '0'
                               AND  M.CONTRACT  like 'D%' ),
                            0) + NVL((SELECT SUM(W.QUANTITY)
                                       FROM IFSAPP.INVENTORY_TRANSACTION_HIST2@RDB W
                                      WHERE trunc(W.DATE_CREATED) BETWEEN
                                               to_date('$To_Date','dd/mm/yyyy')  AND
                                               to_date('$To_Date','dd/mm/yyyy') 
                                        AND W.PART_NO = ih.PART_NO
                                        AND W.CONTRACT like 'D%'
                                        AND W.DIRECTION = '+'),
                                     0) - NVL((SELECT SUM(X.QUANTITY)
                                                FROM IFSAPP.INVENTORY_TRANSACTION_HIST2@RDB X
                                               WHERE trunc(X.DATE_CREATED) BETWEEN
                                                         to_date('$To_Date','dd/mm/yyyy')   AND
                                                       to_date('$To_Date','dd/mm/yyyy') 
                                                 AND X.PART_NO = ih.PART_NO
                                                 AND X.CONTRACT like 'D%'
                                                 AND X.DIRECTION = '-'),
                                              0) ,0),2) Depot_Stock_Pair ,
                    trunc( nvl(  NVL((SELECT SUM(IPS.QTY_ONHAND) QTY_ONHAND
                              FROM INVENTORY_PART_IN_STOCK@RDB IPS
                             WHERE IPS.CONTRACT ='U2CDC'
                               AND IPS.PART_NO = ih.PART_NO
                             GROUP BY IPS.PART_NO),
                            0) +
                        NVL((SELECT SUM(M.DIRECTION || M.QUANTITY) * -1
                              FROM IFSAPP.INVENTORY_TRANSACTION_HIST2@RDB M
                             WHERE trunc(M.DATE_CREATED) >=     to_date('$To_Date','dd/mm/yyyy') 
                               AND ih.PART_NO = M.PART_NO
                               AND M.DIRECTION != '0'
                               AND  M.CONTRACT  ='U2CDC' ),
                            0) + NVL((SELECT SUM(W.QUANTITY)
                                       FROM IFSAPP.INVENTORY_TRANSACTION_HIST2@RDB W
                                      WHERE trunc(W.DATE_CREATED) BETWEEN
                                           to_date('$To_Date','dd/mm/yyyy')  AND
                                           to_date('$To_Date','dd/mm/yyyy') 
                                        AND W.PART_NO = ih.PART_NO
                                        AND W.CONTRACT ='U2CDC'
                                        AND W.DIRECTION = '+'),
                                     0) - NVL((SELECT SUM(X.QUANTITY)
                                                FROM IFSAPP.INVENTORY_TRANSACTION_HIST2@RDB X
                                               WHERE trunc( X.DATE_CREATED) BETWEEN
                                                     to_date('$To_Date','dd/mm/yyyy')  AND
                                                     to_date('$To_Date','dd/mm/yyyy') 
                                                 AND X.PART_NO = ih.PART_NO
                                                 AND X.CONTRACT ='U2CDC'
                                                 AND X.DIRECTION = '-'),
                                              0) ,0),2) CDC_Stock_Pair ,

                                                 trunc( nvl(  NVL((SELECT SUM(IPS.QTY_ONHAND) QTY_ONHAND
                              FROM INVENTORY_PART_IN_STOCK@RDB IPS
                             WHERE IPS.CONTRACT ='UNIT2'
                               AND IPS.PART_NO = ih.PART_NO
                             GROUP BY IPS.PART_NO),
                            0) +
                        NVL((SELECT SUM(M.DIRECTION || M.QUANTITY) * -1
                              FROM IFSAPP.INVENTORY_TRANSACTION_HIST2@RDB M
                             WHERE trunc(M.DATE_CREATED) >=     to_date('$To_Date','dd/mm/yyyy') 
                               AND ih.PART_NO = M.PART_NO
                               AND M.DIRECTION != '0'
                               AND  M.CONTRACT  ='UNIT2' ),
                            0) + NVL((SELECT SUM(W.QUANTITY)
                                       FROM IFSAPP.INVENTORY_TRANSACTION_HIST2@RDB W
                                      WHERE trunc(W.DATE_CREATED) BETWEEN
                                           to_date('$To_Date','dd/mm/yyyy')  AND
                                           to_date('$To_Date','dd/mm/yyyy') 
                                        AND W.PART_NO = ih.PART_NO
                                        AND W.CONTRACT ='UNIT2'
                                        AND W.DIRECTION = '+'),
                                     0) - NVL((SELECT SUM(X.QUANTITY)
                                                FROM IFSAPP.INVENTORY_TRANSACTION_HIST2@RDB X
                                               WHERE trunc( X.DATE_CREATED) BETWEEN
                                                     to_date('$To_Date','dd/mm/yyyy')  AND
                                                     to_date('$To_Date','dd/mm/yyyy') 
                                                 AND X.PART_NO = ih.PART_NO
                                                 AND X.CONTRACT ='UNIT2'
                                                 AND X.DIRECTION = '-'),
                                              0) ,0),2) UNIT2_STOCK_PAIR ,

                                              trunc(max( NVL((SELECT M3.COST FROM IFSAPP.INVENTORY_TRANSACTION_HIST2@RDB M3 
                 WHERE trunc(M3.DATE_CREATED)<= to_date('$To_Date','dd/mm/yyyy')  AND ih.PART_NO=M3.PART_NO AND M3.DIRECTION !='0' 
                 AND ( ((M3.CONTRACT LIKE 'G%'  or M3.CONTRACT LIKE 'D%') or ( M3.CONTRACT ='U2CDC'))  or ( M3.CONTRACT ='UNIT2'))  AND M3.TRANSACTION_ID=(SELECT MAX (M4.TRANSACTION_ID)
                 FROM IFSAPP.INVENTORY_TRANSACTION_HIST2@RDB M4 WHERE trunc(M4.DATE_CREATED) <=  to_date('$To_Date','dd/mm/yyyy') 
                 AND Ih.PART_NO=M4.PART_NO AND M4.DIRECTION !='0' AND  ((M4.CONTRACT LIKE 'G%'  or M4.CONTRACT LIKE 'D%') or ( M4.CONTRACT ='U2CDC'  or M4.CONTRACT ='UNIT2'  ))   )),0)),2) COST_PRICE  ,

                 trunc(NVL((SELECT SALES_PRICE FROM SALES_PRICE_LIST_PART@RDB WHERE PRICE_LIST_NO='RE01' AND CATALOG_NO =  ih.PART_NO  AND (LAST_UPDATED) 
                  =(select((MAX(LAST_UPDATED) ))  FROM SALES_PRICE_LIST_PART@RDB 
                  WHERE CATALOG_NO = ih.PART_NO  and trunc(LAST_UPDATED)  BETWEEN trunc( to_date('01/01/2012','dd/mm/yyyy') ) AND
                  trunc(sysdate -1)  )),0),2)  RETAIL_PRICE,

                    (SELECT DISTINCT SUPPLIER_API.GET_VENDOR_NAME@RDB(PURCHASE_ORDER_API.GET_VENDOR_NO@RDB (PO.ORDER_NO)) FROM PURCHASE_ORDER_LINE_ALL@RDB PO
                 WHERE PO.PART_NO=ih.PART_NO AND PO.STATE IN('Closed','Received','Released','Confirmed')AND PO.CONTRACT='U2CDC' AND (PO.LAST_ACTIVITY_DATE)=(SELECT MAX (POL.LAST_ACTIVITY_DATE)
                 FROM PURCHASE_ORDER_LINE_ALL@RDB POL WHERE POL.PART_NO=ih.PART_NO AND POL.VENDOR_NO !='U2SLBDAF03FG' AND POL.CONTRACT='U2CDC' AND PO.STATE IN ('Closed','Received','Released','Confirmed'))) Supplier_Name,

                  to_date('$To_Date','dd/mm/yyyy') Stock_Date, sysdate created_Date                           
                   FROM C_APEX_IT_PART_CATEGORIZE@RDB IH
                     GROUP BY IH.PART_NO,
                           IH.CONTRACT;
                 ";

        $query.="
                         BEGIN
                         for rec_ in c1() loop
                         INSERT INTO REPORTAPP.DAILY_STOCK_UNIT2_R_D_C
                         ( Row_ID, ARTICLE, SHOE_SIZE, ARTICLE_WITH_SIZE, RETAIL_STOCK_PAIR, DEPOT_STOCK_PAIR, CDC_STOCK_PAIR, UNIT2_STOCK_PAIR, COST_PRICE, RETAIL_PRICE, SUPPLIER_NAME, STOCK_DATE, CREATED_DATE)
                         VALUES(DAILY_STOCK_UNIT2_ID . nextval, rec_ . ARTICLE, rec_ . SHOE_SIZE, rec_ . Article_With_Size, rec_ . Retail_Stock_Pair, rec_ . Depot_Stock_Pair, rec_ . CDC_Stock_Pair, rec_ . UNIT2_STOCK_PAIR, rec_ . COST_PRICE, rec_ . RETAIL_PRICE, rec_ . Supplier_Name, rec_ . Stock_Date, rec_ . created_Date
                         );

                         end loop;
                         COMMIT;
                         END;
                         /";

        odbc_exec($conn_rpt_app, $query);
        
        Echo "Date : ".$To_Date . " done.";
       
        $To_Date = date("d-m-Y", strtotime("+1 day", strtotime($To_Date)));
    }
    odbc_close($conn_rpt_app);
}
?>