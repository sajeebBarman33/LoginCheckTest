<?php
//session_start();

function shop_order_bulk_upload(){
    include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];

    require_once 'Classes/PHPExcel.php';

    $excelData = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['excel_file'])) {
        $fileTmpPath = $_FILES['excel_file']['tmp_name'];
        $fileName = $_FILES['excel_file']['name'];
        $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);

        $allowedExtensions = ['xls', 'xlsx', 'csv'];

        if (in_array($fileExtension, $allowedExtensions)) {
            try {
                $spreadsheet = PHPExcel_IOFactory::load($fileTmpPath);
                $sheet = $spreadsheet->getActiveSheet();
                $excelData = $sheet->toArray();
            } catch (Exception $e) {
                echo "Error loading file: " . $e->getMessage();
            }
        } else {
            echo "Invalid file type. Please upload an Excel file (.xls, .xlsx, .csv).";
        }
    }
    
?>
    <div class="sidebar">
		<ul>
			<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
			<div id="load" class="table-responsive"></div>
		</ul>
	</div>
    <div>
    <div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<h4>SHOP ORDER BULK UPLOAD</h4>
	<form  method="POST" enctype="multipart/form-data">
	<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
	<!-- <input type="hidden" name="sql" id="sql" value="construction_category_upload_submit"> -->
	
	
				<div id="invent_order_upload_form">
					<div class="row-fluid">
					    <div class="col-md-4" >
					        <div class="widget">
					            <div class="widget-title"><h4>UPLOAD FILE</h4></div>
					                <div class="padded" style="margin:10px;">
					                    <table width="100%" >
					                        <tr>
                                                <th>SELECT FILE : </th><td><input type="file" name="excel_file" id="file" class="round full-width-input" required accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel" ></td>
                                            </tr>
                                            <tr>
                                                <th></th><td align="left"><input type="button" value="Download Format" class="button"></td>
                                                <th></th><td align="right"><input type="submit" value="UPLOAD" class="button"></td>
                                            </tr>
					                    </table>
					                </div>
					            </div>
					        </div>
						</div>
				    </div>
                
			    
    </form>
    
    <!-- <div class="main-area" style="margin-left:20px;"> -->
		<div class="table-content">
        <?php if (!empty($excelData)): ?>
            <h3>Excel File Contents:</h3>
            <form method="POST" action="home_ib.php"> <!--action="process_selected.php" -->
            <input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
	       <input type="hidden" name="sql" id="sql" value="shop_order_bulk_upload_submit"> 
            <div style="max-width: 100%; overflow-x: auto;">
            <button type="submit" id="sbt_btn">Submit Selected</button>
                <table class="table table-bordered table-striped table-responsive" id="datatable-5">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="checkAll" onclick="toggleCheckboxes(this)" checked></th>
                            <?php foreach ($excelData[0] as $header): ?>
                                <th><?= htmlspecialchars($header) ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($excelData, 1) as $index => $row): ?>
                            <!-- <tr>
                                <td><input type="checkbox" name="selectedRows[]" value="<?= $index ?>"></td>
                                <?php foreach ($row as $cell): ?>
                                    <td><?= htmlspecialchars($cell) ?></td>
                                <?php endforeach; ?>
                            </tr> -->
                            <tr>
                                <td>
                                    <input type="checkbox" name="selectedRows[]" value="<?= $index ?>" checked>
                                    <?php foreach ($row as $colIndex => $cell): ?>
                                        <input type="hidden" name="rows[<?= $index ?>][<?= $colIndex ?>]" value="<?= htmlspecialchars($cell) ?>">
                                    <?php endforeach; ?>
                                </td>
                                <?php foreach ($row as $cell): ?>
                                    <td><?= htmlspecialchars($cell) ?></td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                </div>
            </form>
        
            <script>
                function toggleCheckboxes(master) {
                    const checkboxes = document.querySelectorAll('input[name="selectedRows[]"]');
                    checkboxes.forEach(cb => cb.checked = master.checked);
                }
            </script>
            </div>
            </div>
            </div>
		    </div>
	    </div>
            <!-- </div> -->
        <?php endif; ?>
        <?php
}

function shop_order_bulk_upload_submit(){
            include("admin/connection.php"); 
            $user_id = $_SESSION['SESS_MEMBER_ID'];
            if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];
	
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['selectedRows'], $_POST['rows'])) {
            $selectedData = [];
             $orderIds = [];
            odbc_autocommit($conn_db, false);
            try{
            foreach ($_POST['selectedRows'] as $rowIndex) {

                $orderidSql = "Select max(order_id) as order_id from tbl_serial_manage";
                $rs = odbc_exec($conn_db,$orderidSql);
                while(odbc_fetch_row($rs)){
                    $prevOrderId = odbc_result($rs,"order_id");
                }
                $order_id = $prevOrderId+1;
                $orderIds[] = $order_id;

               
            // $user_id = 'Sajeeb';
                $entry_date = date('Y-m-d');

                if (isset($_POST['rows'][$rowIndex])) {
                    
                                        //  $selectedData[] = $_POST['rows'][$rowIndex];
                                        $row = $_POST['rows'][$rowIndex];
                                        $cust_code = $row[0];
                                        $cust_name = $row[1];
                                        $cust_po_no = $row[2];
                                        $order_receive_date= $row[3];
                                        $cd_date= $row[4];
                                        $confirm_status= $row[5];
                                        $order_type= $row[6];
                                        $Priority= $row[7];
                                        $cust_item_no= $row[8];
                                        $apex_sales_part= $row[9];
                                        $last= $row[10];
                                        $totalqty= $row[11];
                                        $price= $row[12];
                                        $sample_order_no= $row[13];
                                        $cust_po_date= $row[14];
                                        $ord_season= $row[15];
                                        $ord_season_year= $row[16];
                                        $actual_price= $row[17];
                                        $model_name= $row[18];
                                        $shop_order_type= $row[19];
                                        $order_creation_date= $row[20];
                                        $part_color= $row[21];
                                        $chd_date= $row[22];
                                        $ehd_date= $row[23];
                                        $cdd= $row[24];
                                        $order_category= $row[25];
                                        $week_number= $row[26];
                                        $week_number_chd= $row[27];
                                        $delivery_place= $row[28];
                                        $cbd_date= $row[29];
                                        $price_adjustment= $row[30];
                                        $season= $row[31];
                                        $season_year= $row[32];
                                        $ib_remarks= $row[33];
                                       // $price= $row[34];
                                        $size24 = $row[34];
                                        $size25 = $row[35];
                                        $size26= $row[36];
                                        $size27= $row[37];
                                        $size28= $row[38];
                                        $size29= $row[39];
                                        $size30= $row[40];
                                        $size31= $row[41];
                                        $size32= $row[42];
                                        $size33= $row[43];
                                        $size34= $row[44];
                                        $size35= $row[45];
                                        $size36= $row[46];
                                        $size37= $row[47];
                                        $size38= $row[48];
                                        $size39= $row[49];
                                        $size40= $row[50];
                                        $size41= $row[51];
                                        $size42= $row[52];
                                        $size43= $row[53];
                                        $size44= $row[54];
                                        $size45= $row[55];
                                        $size46= $row[56];
                                        $size47= $row[57];
                                        $size48= $row[58];


                                    //     $cust_code = $row[0];
                                    //     $cust_name = $row[1];
                                    //     $cust_po_no=$row[2];
                                    //     $cust_item_no=$row[3];
                                    //     //$ib_status=$row[5];
                                    //     $ord_season=$row[4];
                                    //     $ord_season_year=$row[5];
                                    //     $style_name=$row[6];
                                    //     $order_creation_date=$row[7];
                                    //     $order_receive_date=$row[8];
                                    //     $cd_date=$row[9];
                                    //     $part_color=$row[10];
                                    //     $chd_date=$row[11];
                                    //     $ehd_date=$row[12];
                                    //     $last=$row[13];
                                    //     $apex_sales_part=$row[14];
                                    //     $cdd=$row[15];
                                    //     $order_category=$row[16];
                                    //     $week_number=$row[17];
                                    //     $delivery_place=$row[18];
                                    //     $remarks=$row[19];
                                    //     $totalqty=$row[20];
                                    //     $price=$row[21];
                                    //     $currency=$row[22];
                                    //     $SOCKS_LABEL=$row[23];
                                    //     $SHOE_BOX=$row[24];
                                    //     $shoe_box_size=$row[25];
                                    //     $HANG_TAG=$row[26];
                                    //     $LEAFLET=$row[27];
                                    //     $ANTIFURTO=$row[28];
                                    //     $HANG_TAG_2=$row[29];
                                    //     $LOGO=$row[30];
                                    //     $PICTOGRAM_INFO=$row[31];
                                    //     $OTHERS_INFO=$row[32];
                                    //     $TS_REMARKS=$row[33];
                                    // // $user_id=$row[36];
                                    //     //$entry_date=$row[37];
                                    //     //$update_date=$row[38];
                                    //     //$update_status=$row[39];
                                    //     $wrapping_paper=$row[34];
                                    //     $shoe_filler=$row[35];
                                    //     $shipment_mode=$row[36];
                                    //     $prev_claim_qc=$row[37];
                                    //     $prev_claim_packing=$row[38];
                                    //     $HANG_TAG_3=$row[39];
                                    //     $ANTI_MOULD_STICKER=$row[40];
                                    //     $order_status=$row[41];
                                    // // $invent_order_no=$row[48];
                                    //     $ib_remarks=$row[42];
                                    // // $update_by=$row[50];
                                    //     $season=$row[43];
                                    //     $season_year=$row[44];
                                    //     $cbd_date=$row[45];
                                    //     $order_type=$row[46];
                                    //     $price_adjustment=$row[47];
                                    //     $week_number_chd=$row[48];

                                    //     //Size quantity

                                    //     $price=$row[49];
                                    //     $size24=$row[50];
                                    //     $size25=$row[51];
                                    //     $size26=$row[52];
                                    //     $size27=$row[53];
                                    //     $size28=$row[54];
                                    //     $size29=$row[55];
                                    //     $size30=$row[56];
                                    //     $size31=$row[57];
                                    //     $size32=$row[58];
                                    //     $size33=$row[59];
                                    //     $size34=$row[60];
                                    //     $size35=$row[61];
                                    //     $size36=$row[62];
                                    //     $size37=$row[63];
                                    //     $size38=$row[64];
                                    //     $size39=$row[65];
                                    //     $size40=$row[66];
                                    //     $size41=$row[67];
                                    //     $size42=$row[68];
                                    //     $size43=$row[69];
                                    //     $size44=$row[70];
                                    //     $size45=$row[71];
                                    //     $size46=$row[72];
                                    //     $size47=$row[73];
                                    //     $size48=$row[74];
                                    //     $totalqty=$row[75];
                                    //     $size_region=$row[76];

                                    //     //ue
                                    //     $ue24=$row[77];
                                    //     $ue25=$row[78];
                                    //     $ue26=$row[79];
                                    //     $ue27=$row[80];
                                    //     $ue28=$row[81];
                                    //     $ue29=$row[82];
                                    //     $ue30=$row[83];
                                    //     $ue31=$row[84];
                                    //     $ue32=$row[85];
                                    //     $ue33=$row[86];
                                    //     $ue34=$row[87];
                                    //     $ue35=$row[88];
                                    //     $ue36=$row[89];
                                    //     $ue37=$row[90];
                                    //     $ue38=$row[91];
                                    //     $ue39=$row[92];
                                    //     $ue40=$row[93];
                                    //     $ue41=$row[94];
                                    //     $ue42=$row[95];
                                    //     $ue43=$row[96];
                                    //     $ue44=$row[97];
                                    //     $ue45=$row[98];
                                    //     $ue46=$row[99];
                                    //     $ue47=$row[100];
                                    //     $ue48=$row[101];

                                    //     //pcb
                                    //     $pcb24=$row[102];
                                    //     $pcb25=$row[103];
                                    //     $pcb26=$row[104];
                                    //     $pcb27=$row[105];
                                    //     $pcb28=$row[106];
                                    //     $pcb29=$row[107];
                                    //     $pcb30=$row[108];
                                    //     $pcb31=$row[109];
                                    //     $pcb32=$row[110];
                                    //     $pcb33=$row[111];
                                    //     $pcb34=$row[112];
                                    //     $pcb35=$row[113];
                                    //     $pcb36=$row[114];
                                    //     $pcb37=$row[115];
                                    //     $pcb38=$row[116];
                                    //     $pcb39=$row[117];
                                    //     $pcb40=$row[118];
                                    //     $pcb41=$row[119];
                                    //     $pcb42=$row[120];
                                    //     $pcb43=$row[121];
                                    //     $pcb44=$row[122];
                                    //     $pcb45=$row[123];
                                    //     $pcb46=$row[124];
                                    //     $pcb47=$row[125];
                                    //     $pcb48=$row[126];



                }
            

                // $sql = "INSERT INTO [tbl_order]
                //                ([order_id]
                //                ,[cust_code]
                //                ,[cust_name]
                //                ,[cust_po_date]
                //                ,[cust_po_no]
                //                ,[po_ref_no]
                //                ,[order_receive_date]
                //                ,[cd_date]
                //               ,[sample_order_no]
                //                ,[PI_no]
                //                ,[agent_responsible]
                //                ,[confirm_status]
                //                ,[im_status]
                //                ,[order_type]
                //                ,[Priority]
                //                ,[cust_item_no]
                //                ,[apex_sales_part]
                //                ,[old_apex_aritcle]
                //                ,[last]
                //                ,[upper_leather_1]
                //                ,[upper_leather_2]
                //                ,[upper_leather_3]
                //                ,[upper_leather_4]
                //                ,[upper_leather_5]
                //                ,[lining]
                //                ,[lining2]
                //                ,[socks]
                //                ,[outsole_article]
                //                ,[pre_shop_order_ref]
                //                ,[totalqty]
                //                ,[actual_price]
                //                ,[price]
                //                ,[currency]
                //                ,[apex_code]
                //                ,[remarks]
                //                ,[ord_season]
                //                ,[ord_season_year]
                //                ,[SOCKS_LABEL]
                //                ,[SHOE_BOX]
                //                ,[shoe_box_size]
                //                ,[HANG_TAG]
                //                ,[LEAFLET]
                //                ,[ANTIFURTO]
                //                ,[HANG_TAG_2]
                //               ,[LOGO]
                //               ,[PICTOGRAM_INFO]
                //               ,[OTHERS_INFO]
                //               ,[TS_REMARKS]
                //                ,[user_id]
                //                ,[entry_date]
                //                ,[update_date]
                //                ,[update_status]
                //                ,[stampa_upper1]
                //             ,[stampa_upper2]
                //             ,[stampa_upper3]
                //             ,[stampa_upper4]
                //             ,[stampa_upper5]
                //             ,[stampa_lining1]
                //             ,[stampa_lining2]
                //             ,[stampa_socks]
                //             ,[stampa_sole]
                //             ,[wrapping_paper]
                //           ,[shoe_filler]
                //           ,[shipment_mode]
                //           ,[prev_claim_qc]
                //           ,[prev_claim_packing]
                //           ,[HANG_TAG_3]
                //           ,[ANTI_MOULD_STICKER]
                //           ,[ncd_effec_percent]
                //           ,[adjusted_price]
                //           ,[minimum_price]
                //           ,[pre_cost]
                //           ,[destination]
                //           ,[model_name]
                //           ,[shop_order_type]
                //           ,[order_creation_date]
                //           ,[part_color]
                //           ,[chd_date]
                //           ,[ehd_date]
                //           ,[cdd]
                //           ,[order_category]
                //           ,[delivery_place]
                //           ,[week_number]
                //           ,[week_number_chd]
                //           ,[price_adjustment]
                //           ,[season]
                //           ,[season_year]
                //           ,[cbd_date]
                //           ,[ib_remarks]
                //           ,[shop_order_type])
                //         VALUES
                //         ('$order_id'
                //         ,'$cust_code'
                //         ,'$cust_name'
                //         ,'$cust_po_date'
                //         ,'$cust_po_no'
                //         ,''
                //         ,'$order_receive_date'
                //         ,'$cd_date'
                //         ,'$sample_order_no'
                //         ,''
                //         ,'APEX'
                //         ,'$confirm_status'
                //         ,'PLANNED'
                //         ,'$order_type'
                //         ,'$Priority'
                //         ,'$cust_item_no'
                //         ,'$apex_sales_part'
                //         ,''
                //         ,'$last'
                //         ,''
                //         ,''
                //         ,''
                //         ,''
                //         ,''
                //         ,''
                //         ,''
                //         ,''
                //         ,''
                //         ,''
                //         ,'$totalqty'
                //         ,'$actual_price'
                //         ,'$price'
                //         ,'USD'
                //         ,'DESIP'
                //         ,''
                //         ,'$ord_season'
                //         ,'$ord_season_year'
                //         ,''
                //         ,''
                //         ,''
                //         ,''
                //         ,''
                //         ,''
                //         ,''
                //         ,''
                //         ,''
                //         ,''
                //         ,''
                //         ,'$user_id'
                //         ,'$entry_date'
                //         ,''
                //         ,''
                //         ,''
                //         ,''
                //         ,''
                //         ,''
                //         ,''
                //         ,''
                //         ,''
                //         ,''
                //         ,''
                //         ,''
                //         ,''
                //         ,'SEA'
                //         ,''
                //         ,''
                //         ,''
                //         ,''
                //         ,''
                //         ,''
                //         ,''
                //         ,''
                //         ,''
                //         ,'$shop_order_type'
                //         ,'$order_creation_date'
                //         ,'$part_color'
                //         ,'$chd_date'
                //         ,'$ehd_date'
                //         ,'$cdd'
                //         ,'$order_category'
                //         ,'$delivery_place'
                //         ,'$week_number'
                //         ,'$week_number_chd'
                //         ,'$price_adjustment'
                //         ,'$season'
                //         ,'$season_year'
                //         ,'$cbd_date'
                //         ,'$ib_remarks'
                //         ,''
                //             )";
                //         odbc_exec($conn_db, $sql);
                // //         if(!odbc_exec($conn_db, $sql)){
                // //     throw new Exception("tbl_order insert failed");
                // // }

            echo    $sql ="INSERT INTO [tbl_order]
           ([order_id]
           ,[cust_code]
           ,[cust_name]
           ,[cust_po_no]
           ,[po_ref_no]
           ,[order_receive_date]
           ,[cd_date]
           ,[cwd_date]
           ,[shop_order_no]
           ,[work_status]
           ,[confirm_status]
           ,[order_type]
           ,[Priority]
           ,[cust_item_no]
           ,[apex_sales_part]
           ,[old_apex_aritcle]
           ,[last]
           ,[upper_leather_1]
           ,[upper_leather_2]
           ,[upper_leather_3]
           ,[upper_leather_4]
           ,[upper_leather_5]
           ,[socks]
           ,[lining]
           ,[lining2]
           ,[outsole_article]
           ,[pre_shop_order_ref]
           ,[apex_code]
           ,[PI_no]
           ,[agent_responsible]
           ,[im_status]
           ,[order_status]
           ,[totalqty]
           ,[price]
           ,[currency]
           ,[update_status]
           ,[remarks]
           ,[user_id]
           ,[entry_date]
           ,[rd_date]
           ,[rd_sys_update]
           ,[update_date]
           ,[pd_date]
           ,[sample_order_no]
           ,[cust_po_date]
           ,[ord_season]
           ,[ord_season_year]
           ,[SOCKS_LABEL]
           ,[SHOE_BOX]
           ,[HANG_TAG]
           ,[LEAFLET]
           ,[ANTIFURTO]
           ,[HANG_TAG_2]
           ,[LOGO]
           ,[PICTOGRAM_INFO]
           ,[OTHERS_INFO]
           ,[TS_REMARKS]
           ,[rd_remarks]
           ,[update_by]
           ,[spec_status]
           ,[wrapping_paper]
           ,[shoe_filler]
           ,[pack_assort]
           ,[stampa_upper1]
           ,[stampa_upper2]
           ,[stampa_upper3]
           ,[stampa_upper4]
           ,[stampa_upper5]
           ,[stampa_lining1]
           ,[stampa_lining2]
           ,[stampa_socks]
           ,[stampa_sole]
           ,[revision]
           ,[review_area]
           ,[shipment_mode]
           ,[shoe_box_size]
           ,[spec_status_update_date]
           ,[prev_cust_claim]
           ,[prev_claim_qc]
           ,[prev_claim_packing]
           ,[rda_date]
           ,[SO_CODE]
           ,[PREFISSO]
           ,[NORDCLI]
           ,[NRIGOCL]
           ,[ncd_effec_percent]
           ,[adjusted_price]
           ,[minimum_price]
           ,[pre_cost]
           ,[ANTI_MOULD_STICKER]
           ,[HANG_TAG_3]
           ,[min_price_remarks]
           ,[min_price_season]
           ,[pre_cost_remarks]
           ,[min_price_combination]
           ,[actual_price]
           ,[price_change_remarks]
           ,[projection_status]
           ,[delay_remarks]
         --  ,[pd_proposed_date]
           ,[destination]
           ,[model_name]
           ,[shop_order_type]
           ,[order_creation_date]
           ,[part_color]
           ,[chd_date]
           ,[ehd_date]
           ,[cdd]
           ,[order_category]
           ,[week_number]
           ,[week_number_chd]
           ,[delivery_place]
           ,[cbd_date]
           ,[price_adjustment]
           ,[season]
           ,[season_year]
           ,[ib_remarks])
     VALUES
           ('$order_id'
           ,'$cust_code'
           ,'$cust_name'
           ,'$cust_po_no'
           ,''
           ,'$order_receive_date'
           ,'$cd_date'
           ,''
           ,''
           ,''
           ,''
           ,'order_type'
           ,'Normal'
           ,'$cust_item_no'
           ,'$apex_sales_part'
           ,''
           ,'$last'
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,'DESIP'
           ,''
           ,'Apex'
           ,'PLANNED'
           ,'1'
           ,'$totalqty'
           ,'$price'
           ,'USD'
           ,1
           ,''
           ,'$user_id'
           ,'$entry_date'
           ,''
           ,''
           ,''
           ,''
           ,'$sample_order_no'
           ,''  
           ,'$ord_season'
           ,'$ord_season_year'
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,0
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,'SEA'
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,''
           ,'$actual_price'
           ,''
           ,''
           ,'' 
            --pd_proposed_date
           ,''
           ,'$model_name'
           ,'$shop_order_type'
           ,'$order_creation_date'
           ,'$part_color'
           ,'$chd_date'
           ,'$ehd_date'
           ,'$cdd'
           ,'$order_category'
           ,'$week_number'
           ,'$week_number_chd'
           ,'$delivery_place'
           ,'$cbd_date'
           ,'$price_adjustment'
           ,'$season'
           ,'$season_year'
           ,'')";

           odbc_exec($conn_db, $sql);

                //shop order quantity insert 
            echo    $query = "INSERT INTO tbl_order_quantity (order_id, price,size21,size22,size23,size24,size25,size26,size27,size28,size29, size30, size31, size32, size33, size34, size35, size36, size37, size38, size39, size40, size41, size42, size43, size44, size45, size46, size47, size48,size49,size50, totalqty, size_region) 
            VALUES($order_id, '$price',0,0,0,$size24,$size25,$size26,$size27,$size28,$size29, $size30, $size31, $size32, $size33, $size34, $size35, $size36, $size37, $size38, $size39, $size40, $size41, $size42, $size43, $size44, $size45, $size46, $size47, $size48,0,0,$totalqty,'EUR')";
               odbc_exec($conn_db, $query);
            //     //Invent order UE insert
                $uequery = "INSERT INTO tbl_order_ue_quantity (order_id, price,size24,size25,size26,size27,size28,size29, size30, size31, size32, size33, size34, size35, size36, size37, size38, size39, size40, size41, size42, size43, size44, size45, size46, size47, size48, totalqty, size_region) 
            VALUES($order_id, '$price',0,0,0,0,0,0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0,$totalqty,'EUR')";
               odbc_exec($conn_db, $uequery);
            //     //Invent order Pcb insert
                $pcbquery = "INSERT INTO tbl_order_pcb_quantity (order_id, price,size24,size25,size26,size27,size28,size29, size30, size31, size32, size33, size34, size35, size36, size37, size38, size39, size40, size41, size42, size43, size44, size45, size46, size47, size48, totalqty, size_region) 
            VALUES($order_id, '$price',0,0,0,0,0,0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0,$totalqty,'EUR')";
               odbc_exec($conn_db, $pcbquery);

                //Invent order id serial manage update
                $serialManageUpdate = "Update tbl_serial_manage set order_id='$order_id' ";
                odbc_exec($conn_db,$serialManageUpdate);
                        


            

            }
            odbc_commit($conn_db);
          //  echo "✅ All data saved successfully";
            // Return all order IDs to user
          //  header('Content-Type: application/json');
            echo json_encode([
                'status' => 'success',
                'order_ids' => $orderIds,
                'message' => 'All orders saved successfully'
            ]);
            }
            catch(Exception $ex){
                odbc_rollback($conn_db);
                echo "❌ Transaction Failed : " . $e->getMessage();
            }
            odbc_autocommit($conn_db, true);
            }else {
                echo "No rows selected.";
            }



}
?>