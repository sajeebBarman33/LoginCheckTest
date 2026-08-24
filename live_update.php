<?php
if (isset($_GET['token']) && $_GET['token'] == 'load_material_data') {

    require('admin/connection.php');
    require('include/function_common.php');

    $sql = "delete from MATERIAL_LIST";

    odbc_exec($conn_db, $sql);

    $ifsSQL = "SELECT  IP.PART_NO, IP.DESCRIPTION, IP.UNIT_MEAS
    FROM ifsapp.inventory_part IP
	WHERE  CONTRACT='UNIT1' and ACCOUNTING_GROUP in ('RM','SFG') ";

    $ifs_rs2 = odbc_exec($conn_ifs, $ifsSQL);
    $total = best_odbc_num_rows($ifs_rs2);

    $ifs_rs = odbc_exec($conn_ifs, $ifsSQL);

    $i = 1;
    while (odbc_fetch_row($ifs_rs)) {
        echo $i;

        $PART_NO = str_replace("'", "", odbc_result($ifs_rs, "PART_NO"));
        $DESCRIPTION = str_replace("'", "", odbc_result($ifs_rs, "DESCRIPTION"));
        $UNIT_MEAS = odbc_result($ifs_rs, "UNIT_MEAS");

        $sql = "INSERT INTO MATERIAL_LIST (PART_NO, DESCRIPTION, UNIT_MEAS) VALUES ('$PART_NO', '$DESCRIPTION', '$UNIT_MEAS')";

        odbc_exec($conn_db, $sql);

        $i++;
    }

	// if agent information is not available then update it
	
			
		$sql="UPDATE ord
			SET ord.agent_responsible= cust.agent_responsible
			 FROM tbl_order ord, tbl_customer cust
			where ord.cust_code=cust.cust_code
			AND ord.agent_responsible=''";
			 odbc_exec($conn_db, $sql);
			$sql="
			UPDATE ord
			SET ord.agent_responsible= cust.agent_responsible
			 FROM tbl_released_order_om ord, tbl_customer cust
			where ord.cust_code=cust.cust_code
			AND ord.agent_responsible=''";
		 odbc_exec($conn_db, $sql);



         $sql_ass_ort_type_update="UPDATE p
         SET p.assort_type=mp.TPIMB
         from tbl_order o inner join  tbl_packing_assortment p on  o.order_id=p.order_id
         left outer join (
         select distinct prefisso, nordcli, nrigocl, id_progr, tpimb from MDL_V_CUSTOMER_IMBR_ORDER
         where PREFISSO='2020EAPEX') mp 
         on o.PREFISSO=mp.PREFISSO and o.NORDCLI=mp.NORDCLI and o.NRIGOCL= mp.NRIGOCL and p.ass_seq=mp.ID_PROGR
         where  o.ord_season_year>19
         and assort_type is null";

         odbc_exec($conn_db, $sql_ass_ort_type_update);
	
	
    echo 'Product structure & Material Update Completed at ' . date('Y-m-d h:i:s');
    exit;
}



if (isset($_GET['token']) && $_GET['token'] == 'load_material_price_data') {

    require('admin/connection.php');
  
  
    $sql = "DELETE from tbl_material_price_ifs";

    odbc_exec($conn_db, $sql);


      $ifsSQL = "SELECT VENDOR_NO SUPPLIER_CODE,ifsapp.SUPPLIER_API.GET_VENDOR_NAME(VENDOR_NO) SUPPLIER_NAME,
       PART_NO, ifsapp.PURCHASE_PART_API.GET_DESCRIPTION(CONTRACT,PART_NO) PART_DESC,ifsapp.INVENTORY_PART_API.GET_UNIT_MEAS(CONTRACT, PART_NO) UOM, BUY_UNIT_MEAS PURCHASE_UOM, LIST_PRICE, CURRENCY_CODE, (SELECT COUNTRY FROM SUPPLIER_INFO_GENERAL WHERE SUPPLIER_ID=PPS.VENDOR_NO) COUNTRY FROM ifsapp.PURCHASE_PART_SUPPLIER PPS WHERE CONTRACT='UNIT1'";

   
    $ifs_rs = odbc_exec($conn_ifs, $ifsSQL);

    while (odbc_fetch_row($ifs_rs)) {
      
        $SUPPLIER_CODE = str_replace("'", "", odbc_result($ifs_rs, "SUPPLIER_CODE"));
        $SUPPLIER_NAME = str_replace("'", "", odbc_result($ifs_rs, "SUPPLIER_NAME"));
        $PART_NO = str_replace("'", "", odbc_result($ifs_rs, "PART_NO"));
        $PART_DESC = str_replace("'", "", odbc_result($ifs_rs, "PART_DESC"));
        $UOM = str_replace("'", "", odbc_result($ifs_rs, "UOM"));
        $PURCHASE_UOM = str_replace("'", "", odbc_result($ifs_rs, "PURCHASE_UOM"));
        $LIST_PRICE = str_replace("'", "", odbc_result($ifs_rs, "LIST_PRICE"));
        $CURRENCY_CODE = str_replace("'", "", odbc_result($ifs_rs, "CURRENCY_CODE"));
        $COUNTRY = str_replace("'", "", odbc_result($ifs_rs, "COUNTRY"));

        if($LIST_PRICE=="")
            $LIST_PRICE=0;


        $sql = "INSERT INTO tbl_material_price_ifs (SUPPLIER_CODE, SUPPLIER_NAME, PART_NO,  PART_DESC, UOM, PURCHASE_UOM, LIST_PRICE, CURRENCY_CODE, COUNTRY) VALUES ('$SUPPLIER_CODE', '$SUPPLIER_NAME', '$PART_NO', '$PART_DESC', '$UOM', '$PURCHASE_UOM', $LIST_PRICE,'$CURRENCY_CODE','$COUNTRY')";

        odbc_exec($conn_db, $sql);


    }

    odbc_exec($conn_db,"DELETE FROM tbl_outsole_structure_ifs");

         $q="SELECT h.PART_NO , 
          PS.COMPONENT_PART MATERIAL,
           ifsapp.Inventory_Part_API.Get_Description(PS.CONTRACT, PS.COMPONENT_PART) MATERIAL_DESC,
           ifsapp.INVENTORY_PART_API.Get_Unit_Meas(PS.Contract,PS.Component_Part) UoM , PS.QTY_PER_ASSEMBLY
           ,".'H."CF$_ARTICLE_NOTE"'." ARTICLE_NOTE
           FROM IFSAPP.PROD_STRUCTURE_HEAD_CFV h
           LEFT OUTER JOIN IFSAPP.PROD_STRUCTURE PS on H.PART_NO= PS.PART_NO and H.ENG_CHG_LEVEL=PS.ENG_CHG_LEVEL AND 
           PS.CONSUMPTION_ITEM != 'Not Consumed'
           where h.PART_NO LIKE '27-%' and h.contract='UNIT1' and h.BOM_TYPE='Manufacturing'
           and  h.ENG_CHG_LEVEL= (select max(ENG_CHG_LEVEL) from PROD_STRUCTURE_HEAD_CFV    where PART_NO=h.PART_NO and contract='UNIT1' and BOM_TYPE='Manufacturing')
           and nvl(PS.COMPONENT_PART,'0') != '0'";

   
    $ifs_rs = odbc_exec($conn_ifs, $q);

    $values="";

    while (odbc_fetch_row($ifs_rs)) {
      
        $PART_NO = str_replace("'", "", odbc_result($ifs_rs, "PART_NO"));
        $MATERIAL = str_replace("'", "", odbc_result($ifs_rs, "MATERIAL"));
        $MATERIAL_DESC = str_replace("'", "", odbc_result($ifs_rs, "MATERIAL_DESC"));
        $UOM = str_replace("'", "", odbc_result($ifs_rs, "UOM"));
        $ARTICLE_NOTE = str_replace("'", "", odbc_result($ifs_rs, "ARTICLE_NOTE"));
        $QTY_PER_ASSEMBLY = str_replace("'", "", odbc_result($ifs_rs, "QTY_PER_ASSEMBLY"));
      
        if($QTY_PER_ASSEMBLY=="")
            $QTY_PER_ASSEMBLY=0;

              
        $values.="UNION ALL SELECT 
          '$PART_NO' PART_NO ,
          '$MATERIAL' MATERIAL ,
          '$MATERIAL_DESC' MATERIAL_DESC ,
          '$UOM' UOM ,
          '$ARTICLE_NOTE' ARTICLE_NOTE,
           $QTY_PER_ASSEMBLY QTY_PER_ASSEMBLY ";
        }

        $values= ltrim($values,"UNION ALL");

        $query="INSERT INTO [tbl_outsole_structure_ifs]
               ([PART_NO]
               ,[MATERIAL]
               ,[MATERIAL_DESC]
               ,[UOM]
               ,[ARTICLE_NOTE]
               ,[QTY_PER_ASSEMBLY]
               ) 
               $values ";

        odbc_exec($conn_db, $query);

        echo date("Y-m-d H:i:s");

    exit;
	
}


	
	$sql="UPDATE ord
SET ord.agent_responsible= cust.agent_responsible
 FROM tbl_order ord, tbl_customer cust
where ord.cust_code=cust.cust_code
AND ord.agent_responsible=''";

$sql="
UPDATE ord
SET ord.agent_responsible= cust.agent_responsible
 FROM tbl_released_order_om ord, tbl_customer cust
where ord.cust_code=cust.cust_code
AND ord.agent_responsible=''";
	

	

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
					
					order_data_timer();
					
                }, 60 * 1000);

                // get_part_magetial();
                 load_material_price_data();

                function timercheck() {
					//alert('Current Time :'+get24Hr(curr_time)+' Start Time: '+ get24Hr(startTime));
                    if (get24Hr(curr_time) == get24Hr(startTime)) {
						
                    //    get_part_magetial(); // Get part material inside Invocie data inside shipment data
                        load_material_price_data();
                    }
                }
				
				function order_data_timer(){
					// if ((get24Hr(curr_time) == get24Hr('12:00 PM')) || (get24Hr(curr_time) == get24Hr('06:00 PM'))|| (get24Hr(curr_time) == get24Hr('12:00 AM'))) {
                    

                     if ((get24Hr(curr_time) == get24Hr('01:00 AM'))) {
						
                       order_push_to_reportapp_data();// Data copy from SQL to Oracle
                    }
					
				}
               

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

function get_part_magetial() {
                    $.ajax({
                        data: {token: 'load_material_data'},
                        beforeSend: function () {
                            $('.message').html('Get part Loading data. Please wait.....');
                            $('.clock').hide();
                        },
                        success: function (result) {
                            invoice_data();
                            shop_order_po_data_push_to_reportapp();
                            $('.message').html(result);
                        },
                        complete: function () {
                            
                            $('.clock').show();
                            clock.start();
                        }
                    });
                }
                function load_material_price_data() {
                    $.ajax({
                        data: {token: 'load_material_price_data'},
                        beforeSend: function () {
                            $('.message').html('Load material Loading data. Please wait.....');
                            $('.clock').hide();
                        },
                        success: function (result) {
                            invoice_data();
                            shop_order_po_data_push_to_reportapp();
                            $('.message').html(result);
                        },
                        complete: function () {
							
							$('.clock').show();
							clock.start();
                        }
                    });
                }
                

                function invoice_data() {
                    $.ajax({
                        url: "invoice_update.php",
                        success: function (result) {
                            shipment_data();
                            $('.message').html(result);
                        }
                    });
                }

                function shipment_data() {
                    $.ajax({
                        url: "shipment_data_reload.php",
                        success: function (result) {
                            $('.message').html(result);
                        },
                        complete:function (){
                            reportapp_to_pos();
                        }
                    });
                }
				
				
				function reportapp_to_pos() {
                    $.ajax({
                        url: "http://localhost/report_server/reportapp_to_pos.php",
                        success: function (result) {
                            $('.message').html(result);
                        },
						complete:function (){
							
						}
                    });
                }
				
				function order_push_to_reportapp_data() {
                    $.ajax({
                        url: "http://localhost/report_server/oms_to_reportapp.php",
                        success: function (result) {
                            $('.message').html(result);
                        },
                        complete:function (){
                            rsd_to_reportapp_data();
                        }
                    });
                }


                function rsd_to_reportapp_data() {
                    $.ajax({
                        url: "http://localhost/report_server/rsd_to_reportapp.php",
                        success: function (result) {
                            $('.message').html(result);
                        }
                    });
                }



                function shop_order_po_data_push_to_reportapp() {
                    $.ajax({
                        url: "http://localhost/report_server/oms_report_data_process.php",
                        data:{'token':'shop_order_po_inclusion_data'},
                        success: function (result) {
                            $('.message').html(result);
                        }
                    });
                }


                var att=0;
    

        setInterval(function(){
            
            $.ajax({
                //url:"http://oms.apexfootwearltd.com/oms/get_SRF_from_ILD.php"
                url:"get_SRF_from_ILD.php",
                success:function(){
                    att++;
                    console.log("Try :"+att +"  Status Complete.");
                }
            })
        }, 10*60*1000);


            });
        </script>

    </body>
</html>
