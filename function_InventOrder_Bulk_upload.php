<?php
//session_start();

function invent_order_bulk_upload(){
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
				<h4>INVENT ORDER BULK UPLOAD</h4>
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
	       <input type="hidden" name="sql" id="sql" value="invent_order_bulk_upload_submit"> 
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

function invent_order_bulk_upload_submit(){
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

                            $orderidSql = "Select max(order_id) as order_id from tbl_invent_order_serial_manage";
                            $rs = odbc_exec($conn_db,$orderidSql);
                            while(odbc_fetch_row($rs)){
                                $prevOrderId = odbc_result($rs,"order_id");
                            }
                            $order_id = $prevOrderId+1;
                            $orderIds[] = $order_id;

                            /**
                 * Invent Order starts
                 * 
                **/
                
                $query_date = date('Y-m-d h:i:s');
                //echo $query_date;

                // First day of the month.
                $start_date= date('Y-m-01', strtotime($query_date));

                //echo $start_date;

                // Last day of the month.
                $end_date = date('Y-m-t', strtotime($query_date));
                //echo $end_date;

                $sql = "
                (select 'IO-'+''+ (SELECT LEFT(CONVERT(CHAR(20), GETDATE(), 101), 2))+''+(SELECT RIGHT(CONVERT(VARCHAR(8), GETDATE(), 1),2) as YEAR)+'-'+
                (select RIGHT('00'+(CONVERT(varchar(10),count(order_id)+1)),3) from tbl_invent_order where entry_date between '$start_date' and '$end_date') as invent_order)";
                $rs =odbc_exec($conn_db, $sql);


                while(odbc_fetch_row($rs)){
                    $invent_order = odbc_result($rs, "invent_order");
                 }

                 echo $invent_order;

                        
                        // $user_id = 'Sajeeb';
                            $entry_date = date('Y-m-d');

                            if (isset($_POST['rows'][$rowIndex])) {
                    
                                        //  $selectedData[] = $_POST['rows'][$rowIndex];
                                        $row = $_POST['rows'][$rowIndex];
                                        $cust_po_no = $row[0];
                                        $cust_item_no = $row[1];                                        
                                        $order_season= $row[2];
                                        $order_season_year= $row[3];
                                        $style_name= $row[4];
                                        $order_creation_date= $row[5];
                                        $order_receive_date= $row[6];
                                        $cd_date= $row[7];
                                        $part_color= $row[8];
                                        $chd= $row[9];
                                        $ehd= $row[10];
                                        $last= $row[11];
                                        $apex_sales_part= $row[12];
                                        $cdd= $row[13];
                                        $week_number= $row[14];
                                        $delivery_place= $row[15];
                                        $price= $row[16];
                                        $shipment_mode= $row[17];
                                        $cbd_date= $row[18];
                                        $order_type= $row[19];
                                        $price_adjustment= $row[20];
                                        $week_number_chd= $row[21];
                                        $size24 = $row[22];
                                        $size25 = $row[23];
                                        $size26= $row[24];
                                        $size27= $row[25];
                                        $size28= $row[26];
                                        $size29= $row[27];
                                        $size30= $row[28];
                                        $size31= $row[29];
                                        $size32= $row[30];
                                        $size33= $row[31];
                                        $size34= $row[32];
                                        $size35= $row[33];
                                        $size36= $row[34];
                                        $size37= $row[35];
                                        $size38= $row[36];
                                        $size39= $row[37];
                                        $size40= $row[38];
                                        $size41= $row[39];
                                        $size42= $row[40];
                                        $size43= $row[41];
                                        $size44= $row[42];
                                        $size45= $row[43];
                                        $size46= $row[44];
                                        $size47= $row[45];
                                        $size48= $row[46];
                                        $totalqty= $row[47];

                }
            

                

                $sql ="INSERT INTO [tbl_invent_order]
                            (   
                                 [order_id]
                                ,[cust_code]
                                ,[cust_name]
                                ,[cust_po_no]
                                ,[cust_item_no]
                                ,[ib_status]
                                ,[ord_season]
                                ,[ord_season_year]
                                ,[style_name]
                                ,[order_creation_date]
                                ,[order_receive_date]
                                ,[cd_date]
                                ,[part_color]
                                ,[chd_date]
                                ,[ehd_date]
                                ,[last]
                                ,[apex_sales_part]
                                ,[cdd]
                                ,[order_category]
                                ,[week_number]
                                ,[delivery_place]
                                ,[remarks]
                                ,[totalqty]
                                ,[price]
                                ,[currency]
                                ,[SOCKS_LABEL]
                                ,[SHOE_BOX]
                                ,[shoe_box_size]
                                ,[HANG_TAG]
                                ,[LEAFLET]
                                ,[ANTIFURTO]
                                ,[HANG_TAG_2]
                                ,[LOGO]
                                ,[PICTOGRAM_INFO]
                                ,[OTHERS_INFO]
                                ,[TS_REMARKS]
                                ,[user_id]
                                ,[entry_date]
                                ,[update_date]
                                ,[update_status]
                                ,[wrapping_paper]
                                ,[shoe_filler]
                                ,[shipment_mode]
                                ,[prev_claim_qc]
                                ,[prev_claim_packing]
                                ,[HANG_TAG_3]
                                ,[ANTI_MOULD_STICKER]
                                ,[order_status]
                                ,[invent_order_no]
                                ,[ib_remarks]
                                ,[update_by]
                                ,[season]
                                ,[season_year]
                                ,[cbd_date]
                                ,[order_type]
                                ,[price_adjustment]
                                ,[week_number_chd]
                            )
                            VALUES
                                ('$order_id'
                                ,'U1CEXDESIP01'
                                ,'DESIPRO PTE LTD'
                                ,'$cust_po_no'
                                ,'$cust_item_no'
                                ,''
                                ,'$ord_season'
                                ,'$ord_season_year'
                                ,'$style_name'
                                ,'$order_creation_date'
                                ,'$order_receive_date'
                                ,'$cd_date'
                                ,'$part_color'
                                ,'$chd'
                                ,'$ehd'
                                ,'$last'
                                ,'$apex_sales_part'
                                ,'$cdd'
                                ,'$order_category'
                                ,'$week_number'
                                ,'$delivery_place'
                                ,''
                                ,'$totalqty'
                                ,'$price'
                                ,'USD'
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
                                ,'$user_id'
                                ,'$entry_date'
                                ,''
                                ,'1'
                                ,''
                                ,''
                                ,'$shipment_mode'
                                ,''  
                                ,''
                                ,''
                                ,''
                                ,'1'
                                ,'$invent_order_no'
                                ,''
                                ,''
                                ,'$order_season'
                                ,'$order_season_year'
                                ,'$cbd_date'
                                ,'$order_type'
                                ,'$price_adjustment'
                                ,'$week_number_chd'
                                )";

                     odbc_exec($conn_db, $sql);

                //shop order quantity insert 
                $query = "INSERT INTO tbl_order_quantity (order_id, price,size21,size22,size23,size24,size25,size26,size27,size28,size29, size30, size31, size32, size33, size34, size35, size36, size37, size38, size39, size40, size41, size42, size43, size44, size45, size46, size47, size48,size49,size50, totalqty, size_region) 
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
                $serialManageUpdate = "Update tbl_invent_order_serial_manage set order_id='$order_id' ";
                odbc_exec($conn_db,$serialManageUpdate);
                        
            }
            odbc_commit($conn_db);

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