<?php
if (isset($_GET['token']) && $_GET['token'] == 'size_range_data') {

    require('admin/connection.php');
    require('include/function_common.php');

   $sql = "delete from IFS_CUST_ORD_LINE_SIZE_QTY";

    odbc_exec($conn_db, $sql);

    $ifsSQL = "select  CSO.ORDER_NO, 
				MIN(SHOE_SIZE) MIN_SIZE, MAX(SHOE_SIZE) MAX_SIZE
				from 
				ifsapp.CUST_ORD_LINE_SIZE_QTY CSO, ifsapp.CUSTOMER_ORDER_LINE COL
				where 
				CSO.ORDER_NO= COL.ORDER_NO
				AND CSO.LINE_NO= COL.LINE_NO
				AND CSO.REL_NO= COL.REL_NO
				AND COL.CONTRACT='UNIT1'

				GROUP BY CSO.ORDER_NO
				order by order_no ";

  //  $ifs_rs2 = odbc_exec($conn_ifs, $ifsSQL);
 //   $total = best_odbc_num_rows($ifs_rs2);

    $ifs_rs = odbc_exec($conn_ifs, $ifsSQL);
      
     while (odbc_fetch_row($ifs_rs)) {
        

        $ORDER_NO =  odbc_result($ifs_rs, "ORDER_NO");
        $MIN_SIZE =  odbc_result($ifs_rs, "MIN_SIZE");
        $MAX_SIZE = odbc_result($ifs_rs, "MAX_SIZE");
       

        $sql = "INSERT INTO IFS_CUST_ORD_LINE_SIZE_QTY (ORDER_NO, MIN_SIZE, MAX_SIZE)
         VALUES ('$ORDER_NO', '$MIN_SIZE', '$MAX_SIZE')";

        odbc_exec($conn_db, $sql);

       
        
    }
   
   
   echo 'size range Update Completed at ' . date('Y-m-d h:i:s');
    exit;
}

if (isset($_GET['token']) && $_GET['token'] == 'shipment_info_from_ifs') {

    require('admin/connection.php');
    require('include/function_common.php');

   $sql = "delete from IFS_SHIPMENT_LINE_OVW";

    odbc_exec($conn_db, $sql);

    $ifsSQL = "SELECT ORDER_NO, SUM(Shipment_Quantity) Shipment_Quantity, MIN(SHIPMENT_DATE) SHIPMENT_DATE
FROM
(
select SOURCE_REF1 ORDER_NO,
SUM(DELIVERED_QTY)Shipment_Quantity,
(select distinct EX_FACTORY_DATE  from SHIPMENT where SHIPMENT_ID=s.SHIPMENT_ID) SHIPMENT_DATE
from ifsapp.SHIPMENT_LINE_OVW s where contract='UNIT1'

GROUP BY SOURCE_REF1 ,s.SHIPMENT_ID
) GROUP BY  ORDER_NO";

  //  $ifs_rs2 = odbc_exec($conn_ifs, $ifsSQL);
 //   $total = best_odbc_num_rows($ifs_rs2);

    $ifs_rs = odbc_exec($conn_ifs, $ifsSQL);
      
     while (odbc_fetch_row($ifs_rs)) {
        

        $ORDER_NO =  odbc_result($ifs_rs, "ORDER_NO");
        $SHIPMENT_QUANTITY =  odbc_result($ifs_rs, "SHIPMENT_QUANTITY");
        $SHIPMENT_DATE = odbc_result($ifs_rs, "SHIPMENT_DATE");
       

        $sql = "INSERT INTO IFS_SHIPMENT_LINE_OVW (ORDER_NO, SHIPMENT_QUANTITY, SHIPMENT_DATE)
         VALUES ('$ORDER_NO', '$SHIPMENT_QUANTITY', '$SHIPMENT_DATE')";

        odbc_exec($conn_db, $sql);

       
        
    }
   
   
   echo 'Shipment quantity and date Update Completed at ' . date('Y-m-d h:i:s');
    exit;


}
if (isset($_GET['token']) && $_GET['token'] == 'master_carton_info_from_ifs') {

    require('admin/connection.php');
    require('include/function_common.php');

   $sql = "delete from IFS_MASTER_CARTON_INFO";

    odbc_exec($conn_db, $sql);

//     $ifsSQL = "select SOURCE_REF1 ORDER_NO, SUM(DELIVERED_QTY)Shipment_Quantity, MIN(Shipment_Source_Utility_API.Get_Line_Planned_Due_Date__(SOURCE_REF1, SOURCE_REF2, SOURCE_REF3, SOURCE_REF4, SOURCE_REF_TYPE_DB)) SHIPMENT_DATE
// from SHIPMENT_LINE_OVW where contract='UNIT1' 

// GROUP BY SOURCE_REF1";

$ifsSQL ="select A.ORDER_NO as ORDER_NO,   SHOE_BOX_BARCODE_LABEL ,MASTER_CARTOON_BARCODE_LABEL   from 
(
select ORDER_NO,  STATUS SHOE_BOX_BARCODE_LABEL 
 from 
ifsapp.C_SHOP_ORD_MISC_MATERIAL where 
CHARACTERISTIC_CODE='101'
) a
left outer join
(
select ORDER_NO,  STATUS MASTER_CARTOON_BARCODE_LABEL 
 from 
ifsapp.C_SHOP_ORD_MISC_MATERIAL where 
CHARACTERISTIC_CODE='104'
) b
on a.order_no=b.order_no

"; 
//    $ifs_rs2 = odbc_exec($conn_ifs, $ifsSQL);
//    $total = best_odbc_num_rows($ifs_rs2);

    $ifs_rs = odbc_exec($conn_ifs, $ifsSQL);
      
     while (odbc_fetch_row($ifs_rs)) {
        $ORDER_NO =  odbc_result($ifs_rs, "ORDER_NO");
        $SHOE_BOX_BARCODE_LABEL =  odbc_result($ifs_rs, "SHOE_BOX_BARCODE_LABEL");
        $MASTER_CARTOON_BARCODE_LABEL = odbc_result($ifs_rs, "MASTER_CARTOON_BARCODE_LABEL");
        
       $sql = "INSERT INTO dbo.IFS_MASTER_CARTON_INFO ([ORDER_NO], [SHOE_BOX_BARCODE_LABEL], [MASTER_CARTOON_BARCODE_LABEL]) VALUES ('$ORDER_NO', '$SHOE_BOX_BARCODE_LABEL', '$MASTER_CARTOON_BARCODE_LABEL')";
    odbc_exec($conn_db, $sql);        
    }
    
   echo 'Master Carton and Shoe Box Info Update Completed at ' . date('Y-m-d h:i:s');
    exit;
}




	

?>



<html>
    <head>
        <link rel="stylesheet" href="compiled/flipclock.css">

        <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>

        <script src="compiled/flipclock.js"></script>
    </head>
    <body>
        <div class="clock" style="margin:2em;"></div>
        <div class="message"></div>

        <script type="text/javascript">
            var clock;

            $(document).ready(function () {
				
				var clock = new FlipClock($('.clock'), {
					// ... your options here
					});
               

                var startTime = '12:00 AM';

                var curr_time = getval();

                window.setInterval(function () {
					curr_time = getval();
                    timercheck();
					
				//   order_data_timer();
					
                }, 60 * 1000);
                get_size_range() ;
                get_shipment_info();
				get_master_carton();



                function timercheck() {
					//alert('Current Time :'+get24Hr(curr_time)+' Start Time: '+ get24Hr(startTime));
                    if (get24Hr(curr_time) == get24Hr(startTime)) {
						
                        get_size_range() // Get part material inside Invocie data inside shipment data
                        get_shipment_info();
						get_master_carton();
                    }
                }
				
			/*	function order_data_timer(){
					// if ((get24Hr(curr_time) == get24Hr('12:00 PM')) || (get24Hr(curr_time) == get24Hr('06:00 PM'))|| (get24Hr(curr_time) == get24Hr('12:00 AM'))) {
                    

                     if ((get24Hr(curr_time) == get24Hr('01:00 AM'))) {
						
                       get_shipment_info();// Data copy from SQL to Oracle
                    }
					
				} */
               

			   function get24Hr(time) {
                    var hours = Number(time.match(/^(\d+)/)[1]);
                    var AMPM = time.match(/\s(.*)$/)[1];
                    if (AMPM == "PM" && hours < 12)
                        hours = hours + 12;
                    if (AMPM == "AM" && hours == 12)
                        hours = hours - 12;

                    var minutes = Number(time.match(/:(\d+)/)[1]);

                    hours = hours * 100 + minutes;
                    console.log(time + " - " + hours);
                    return hours;
                }

                function getval() {
                    var currentTime = new Date()
                    var hours = currentTime.getHours()
                    var minutes = currentTime.getMinutes()
                    var second = currentTime.getSeconds()

                    if (minutes < 10)
                        minutes = "0" + minutes;

                    var suffix = "AM";
                    if (hours >= 12) {
                        suffix = "PM";
                        hours = hours - 12;
                    }
                    if (hours == 0) {
                        hours = 12;
                    }
                    var current_time = hours + ":" + minutes + " " + suffix;

                    return current_time;

                }

function get_size_range() {
                    $.ajax({
                        data: {token: 'size_range_data'},
                        beforeSend: function () {
                            $('.message').html('Size range Loading data. Please wait.....');
                            $('.clock').hide();
                        },

                        success: function (result) {
                            
                            $('.message').html(result);
                        },
                        complete: function () {
                            
                            $('.clock').show();
                            clock.start();
                        }
                    });
                }


                function get_shipment_info() {
                    $.ajax({
                        data: {token: 'shipment_info_from_ifs'},
                        beforeSend: function () {
                            $('.message').html('Loading data. Please wait.....');
                            $('.clock').hide();
                        },

                        success: function (result) {
                            
                            $('.message').html(result);
                        },
                        complete: function () {
                            
                            $('.clock').show();
                            clock.start();
                        }
                    });
                }
				
				function get_master_carton() {
                    $.ajax({
                        data: {token: 'master_carton_info_from_ifs'},
                        beforeSend: function () {
                            $('.message').html('Loading data. Please wait.....');
                            $('.clock').hide();
                        },

                        success: function (result) {
                            
                            $('.message').html(result);
                        },
                        complete: function () {
                            
                            $('.clock').show();
                            clock.start();
                        }
                    });
                }

             

                var att=0;
    

    /*    setInterval(function(){
            
            $.ajax({
                //url:"http://oms.apexfootwearltd.com/oms/get_SRF_from_ILD.php"
                url:"get_SRF_from_ILD.php",
                success:function(){
                    att++;
                    console.log("Try :"+att +"  Status Complete.");
                }
            })
        }, 10*60*1000); */


            }); 
        </script>

    </body>
</html>
