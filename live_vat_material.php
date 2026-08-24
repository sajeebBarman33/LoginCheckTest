<?php
//AND CREATE_DATE=trunc(sysdate)-1
if (isset($_GET['token']) && $_GET['token'] == 'load_vat_material') {

    require('admin/connection.php');
    require('include/function_common.php');

    $sql = "delete from MATERIAL";

    odbc_exec($conn_db, $sql);

    $ifsSQL = "select 
                distinct 
                ifsapp.Inventory_Product_Code_API.Get_Description(PART_PRODUCT_CODE)  MaterialCategoryCode,
                ifsapp.Inventory_Product_Family_API.Get_Description(PART_PRODUCT_FAMILY)  MaterialSubCategoryCode,  
                ACCOUNTING_GROUP MaterialTypeCode,
                UNIT_MEAS UOMCode,
                'N/A' HSCode,
                ip.PART_NO Code,
                ip.DESCRIPTION Name,
                0 UnitPrice,
                '' BrandCode,
                '' Barcode,
                '' Display_name,
                '' SKU1Code,
                '' Remarks,
                '' Status
                from 
                ifsapp.INVENTORY_PART IP
                where 
                ip.contract IN  ('U2CDC','UNIT2')
                and ip.PART_STATUS='A'
                AND CREATE_DATE=trunc(sysdate)-1
                order by ip.PART_NO";



    $ifs_rs2 = odbc_exec($conn_ifs, $ifsSQL);
    $total = best_odbc_num_rows($ifs_rs2);

    $ifs_rs = odbc_exec($conn_ifs, $ifsSQL);

    $i = 1;
    while (odbc_fetch_row($ifs_rs)) {
        echo $i;

        $MaterialCategoryCode = str_replace("'", "", odbc_result($ifs_rs, "MaterialCategoryCode"));
        $MaterialSubCategoryCode = str_replace("'", "", odbc_result($ifs_rs, "MaterialSubCategoryCode"));
        $MaterialTypeCode = odbc_result($ifs_rs, "MaterialTypeCode");
        $UOMCode = odbc_result($ifs_rs,"UOMCode");
        $HSCode = odbc_result($ifs_rs,"HSCode");
        $Code = str_replace("'", "", odbc_result($ifs_rs, "Code"));
        $Name = str_replace("'", "", odbc_result($ifs_rs, "Name"));
        $UnitPrice = odbc_result($ifs_rs, "UnitPrice");
        $BrandCode = odbc_result($ifs_rs,"BrandCode");
        $Barcode = odbc_result($ifs_rs,"Barcode");
        $Display_name = str_replace("'", "", odbc_result($ifs_rs, "Display_name"));
        $SKU1Code = odbc_result($ifs_rs, "SKU1Code");
        $Remarks = odbc_result($ifs_rs,"Remarks");
        $Status = odbc_result($ifs_rs,"status");


     echo   $sql = "INSERT INTO MATERIAL (MaterialCategoryCode,MaterialSubCategoryCode,MaterialTypeCode,UOMCode,HSCode,Code,Name,UnitPrice,BrandCode,Barcode,SKU1Code,Remarks,Status,Display_name) VALUES ('$MaterialCategoryCode', '$MaterialSubCategoryCode', '$MaterialTypeCode','$UOMCode','$HSCode', '$Code', '$Name','$UnitPrice','$BrandCode', '$Barcode','$SKU1Code','$Remarks','$Status','$Display_name')";

        //(MaterialCategoryCode, MaterialSubCategoryCode, MaterialTypeCode,SITE) 

        odbc_exec($conn_db, $sql);

        $i++;
        
    }
   
   
   echo 'Vat Material Update Completed at ' . date('Y-m-d h:i:s');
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
                get_vat_material();
             
              



                function timercheck() {
					//alert('Current Time :'+get24Hr(curr_time)+' Start Time: '+ get24Hr(startTime));
                    if (get24Hr(curr_time) == get24Hr(startTime)) {
						
                        get_vat_material(); // Get part material inside Invocie data inside shipment data
                      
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

function get_vat_material() {
                    $.ajax({
                        data: {token: 'load_vat_material'},
                        beforeSend: function () {
                            $('.message').html('Vat Material Loading data. Please wait.....');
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
