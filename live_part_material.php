<?php
if (isset($_GET['token']) && $_GET['token'] == 'load_jobcardata') {

    require('admin/connection.php');
   // required('admin/connOracle.php');
    require('include/function_common.php');

    $sql = "delete from JOBCARD_OUTSOLE_IFS";

    odbc_exec($conn_db, $sql);

    $reportAppSQL = "Select * from JOBCARD_OUTSOLE_IFS ";

    $reportApp_rs2 = odbc_exec($conn_rpt_app, $reportAppSQL);
    $total = best_odbc_num_rows($reportApp_rs2);

    $reporApp_rs = odbc_exec($conn_ifs, $reportAppSQL);

    $i = 1;
    while (odbc_fetch_row($reporApp_rs)) {
        echo $i;

        $OUTSOLE_ORDER = odbc_result($reporApp_rs, "OUTSOLE_ORDER_NO");
        $LINK_ORDER =  odbc_result($reporApp_rs, "LINK_ORDDER_NO");
        $APPLY_RATE = odbc_result($reporApp_rs, "APPLY_RATE");
        $CREATED_DATE = odbc_result($reporApp_rs, "CREATED_DATE");


        $ORDER_NO = odbc_result($reporApp_rs, "ORDER_NO");
        $SEQ_NO = odbc_result($reporApp_rs, "SEQ_NO");
        $CUSTOMER = odbc_result($reporApp_rs, "CUSTOMER");
        $ARTICLE = odbc_result($reporApp_rs, "ARTICLE");
        $INFO_DESC = odbc_result($reporApp_rs, "INFO_DESC");
        $OP_NO = odbc_result($reporApp_rs, "OP_NO");
        $COMP_PART = odbc_result($reporApp_rs, "COMP_PART");
        $LOT_SIZE = odbc_result($reporApp_rs, "LOT_SIZE");
        $QTY_PER_ASS = odbc_result($reporApp_rs, "QTY_PER_ASS");
        $REQUIRED_QTY = odbc_result($reporApp_rs, "REQUIRED_QTY");
        $LESS_QTY = odbc_result($reporApp_rs, "LESS_QTY");
        $TOTAL_REQ_QTY = odbc_result($reporApp_rs, "TOTAL_REQ_QTY");
        $CREATE_DATE = odbc_result($reporApp_rs, "CREATE_DATE");
        $USER_ID = odbc_result($reporApp_rs, "USER_ID");
        $LAST = odbc_result($reporApp_rs, "LAST");

        $sql = "INSERT INTO JOBCARD (ORDER_NO,SEQ_NO,CUSTOMER,ARTICLE,INFO_DESC,OP_NO,COM_PART,LOT_SIZE,QTY_PER_ASS,REQUIRED_QTY,LESS_QTY,TOTAL_REQ_QTY,CREATE_DATE,USER_ID,LAST) VALUES
        ('$ORDER_NO','$SEQ_NO','$CUSTOMER','$ARTICLE','$INFO_DESC','$OP_NO','$COMP_PART','$LOT_SIZE','$QTY_PER_ASS','$REQUIRED_QTY','$LESS_QTY','$TOTAL_REQ_QTY','$CREATE_DATE','$USER_ID','$LAST')";

        $sql = "INSERT INTO JOBCARD_OUTSOLE_IFS (OUTSOLE_ORDER_NO, LINK_ORDER, APPLY_RATE,CREATED_DATE) VALUES ('$OUTSOLE_ORDER', '$LINK_ORDER', '$APPLY_RATE','$CREATED_DATE')";

        odbc_exec($conn_db, $sql);

        $i++;
        
    }
   
   
   echo 'JOB CARD OUTSOLE Update Completed at ' . date('Y-m-d h:i:s');
    exit;
}

if (isset($_GET['token']) && $_GET['token'] == 'load_knife_status') {

    require('admin/connection.php');
   // required('admin/connOracle.php');
    require('include/function_common.php');

    $sql = "delete from tbl_knife_status";

    odbc_exec($conn_db, $sql);

    $testlabAppSQL = "Select * from PP_CUTTING_DIE  ";

    $testlabApp_rs2 = odbc_exec($conn_testlab, $testlabAppSQL);
    $total = best_odbc_num_rows($testlabApp_rs2);

    $testlabApp_rs = odbc_exec($conn_testlab, $testlabAppSQL);

    $i = 1;
    while (odbc_fetch_row($testlabApp_rs)) {
        echo $i;

        
        $apex_sales_part = odbc_result($testlabApp_rs, "apex_sales_part");
        $last = odbc_result($testlabApp_rs, "last");
        $actual_knife_delivery_date = odbc_result($testlabApp_rs, "actual_knife");
        $sample_cat_status = odbc_result($testlabApp_rs, "sample_cat_status");
      
        $CREATE_DATE = date('Y-m-d');
      

        $sql = "INSERT INTO tbl_knife_status (apex_sales_part,last,actual_knife_delivery_date,sample_cat_status,entry_date) values('$apex_sales_part','$last','$actual_knife_delivery_date','$sample_cat_status','$CREATE_DATE')";

       

        odbc_exec($conn_db, $sql);

        $i++;
        
    }
   
   
   echo 'Knife Status  Update Completed at ' . date('Y-m-d h:i:s');
    exit;
}


if (isset($_GET['token']) && $_GET['token'] == 'load_part_material') {

    require('admin/connection.php');
    require('include/function_common.php');

    $sql = "delete from MATERIAL_LIST";

    odbc_exec($conn_db, $sql);

    $ifsSQL = "SELECT   IP.PART_NO, IP.DESCRIPTION, IP.UNIT_MEAS, IP.CONTRACT
    FROM ifsapp.inventory_part IP
	WHERE  CONTRACT in ('UNIT1','JTUNT') and ACCOUNTING_GROUP in ('RM','SFG','CONS') and IP.PART_STATUS='A'";

    $ifs_rs2 = odbc_exec($conn_ifs, $ifsSQL);
    $total = best_odbc_num_rows($ifs_rs2);

    $ifs_rs = odbc_exec($conn_ifs, $ifsSQL);

    $i = 1;
    while (odbc_fetch_row($ifs_rs)) {
        echo $i;

        $PART_NO = str_replace("'", "", odbc_result($ifs_rs, "PART_NO"));
        $DESCRIPTION = str_replace("'", "", odbc_result($ifs_rs, "DESCRIPTION"));
        $UNIT_MEAS = odbc_result($ifs_rs, "UNIT_MEAS");
        $SITE = odbc_result($ifs_rs,"CONTRACT");
        $sql = "INSERT INTO MATERIAL_LIST (PART_NO, DESCRIPTION, UNIT_MEAS,SITE) VALUES ('$PART_NO', '$DESCRIPTION', '$UNIT_MEAS','$SITE')";

        odbc_exec($conn_db, $sql);

        $i++;
        
    }
   
   
   echo 'Part Material Update Completed at ' . date('Y-m-d h:i:s');
    exit;
}

if (isset($_GET['token']) && $_GET['token'] == 'outsole_integration_report') {

    require('admin/connection.php');
    require('include/function_common.php');

    $deleteSql = "Delete from tbl_outsole_integration_report";
    $res = odbc_exec($conn_db,$deleteSql);
    $sql = "select * from JOBCARD_OUTSOLE_IFS";
    $rs = odbc_exec($conn_rpt_app,$sql);
    date_default_timezone_set("Asia/Dhaka");
    $date_time = date('Y-m-d H:i:s');
    while(odbc_fetch_array($rs)){
    
        $shop_orders= odbc_result($rs,"LINK_ORDDER_NO");
     //echo   $outsole_shop_order = odbc_result($rs,"OUTSOLE_ORDER_NO");
        $fshop_order = explode(",",$shop_orders);
       // echo $fshop_order;
        foreach($fshop_order as $orders){
            $shop_order =  $orders ;
              $shop_order;
            $sql3 = "select distinct(outsole_order_no) OUTSOLE_ORDER_NO from JOBCARD_OUTSOLE_IFS  where LINK_ORDDER_NO like '$shop_order%'";
            $rs3 = odbc_exec($conn_rpt_app,$sql3);
             while(odbc_fetch_array($rs3)){
            $outsole_shop_order = odbc_result($rs3,"OUTSOLE_ORDER_NO");
            }
    
           
    
          //  $outsole_shop_order = "";
            $sql2 = "Select distinct(ARTICLE),LAST from JObCARD  where ORDER_NO ='$shop_order'";
           $rs2 = odbc_exec($conn_rpt_app,$sql2);
          
            while(odbc_fetch_array($rs2)){
            $sales_part = odbc_result($rs2,"ARTICLE");
              $last =  odbc_result($rs2,"LAST");
            $insert = "INSERT INTO tbl_outsole_integration_report (shop_order_no,part_no,last,outsole_shop_order_no,entry_date) values ('$shop_order','$sales_part','$last','$outsole_shop_order','$date_time')";
            odbc_exec($conn_db,$insert);
           }
    
    
        }
    }
   
   
   echo 'Outsole Integration Report Update Completed at ' . date('Y-m-d h:i:s');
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
               

                var startTime = '12:15 AM';

                var curr_time = getval();

                window.setInterval(function () {
					curr_time = getval();
                    timercheck();
					
				//   order_data_timer();
					
                }, 60 * 1000);
                get_part_material();
              //  get_outsole_integration_data();
              



                function timercheck() {
					//alert('Current Time :'+get24Hr(curr_time)+' Start Time: '+ get24Hr(startTime));
                    if (get24Hr(curr_time) == get24Hr(startTime)) {
						
                        get_part_material(); // Get part material inside Invocie data inside shipment data
                       get_outsole_integration_data();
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

function get_part_material() {
                    $.ajax({
                        data: {token: 'load_part_material'},
                        beforeSend: function () {
                            $('.message').html('Part Material Loading data. Please wait.....');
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


     function get_outsole_integration_data() {
                    $.ajax({
                        data: {token: 'outsole_integration_report'},
                        beforeSend: function () {
                            $('.message').html('Outsole Integration Loading data. Please wait.....');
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
