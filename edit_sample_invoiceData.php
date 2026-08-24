<?php
session_start();
date_default_timezone_set('Asia/Dhaka');
include('admin/connection.php');

$user_id = $_SESSION['SESS_MEMBER_ID'];
// $Return = odbc_autocommit($conn_db, FALSE);
// if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
//     $msg = "Form Already Submitted ";
//     message($msg);
//     return false;
// endif;
//$_SESSION['prevFormID'] = $_POST['user_from_id'];


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hSL = $_POST['hSl'];
    $invoice_no = $_POST['invoice_no'];
    $customer = $_POST['customer'];
	$company = $_POST['company'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
	$address2 = $_POST['address2'];
	$address3 = $_POST['address3'];
    $vat_eori = $_POST['vat_eori'];
    $totalQty = $_POST['totalQty'];
    $totalAmount = $_POST['totalAmount'];
    $update_date = date('Y-m-d h:i:s');
    $awbNo = $_POST['awbNo'];
	$sentBy = $_POST['sentBy'];
    $sample_cat_status = $_POST['sample_cat_status'];
    $parcel_category = $_POST['parcel_category'];
    $customer_category= $_POST['customer_category'];
    $parcel_type = $_POST['parcel_type'];
    $department = $_POST['department'];
    

    $final_invoice = isset($_POST['final_invoice']) ? 2 : 1;
    // Update invoice header
    $query = "UPDATE tbl_sample_invoice_head 
              SET cust_name='$customer', cust_contactNo='$phone', cust_adress='$address', vat_eori='$vat_eori', totalQty='$totalQty' , cust_address2 = '$address2',cust_address3='$address3', cust_company ='$company',sentBy = '$sentBy',
              totalAmount='$totalAmount',updateBy='$user_id',updateDate='$update_date',awbNo = '$awbNo', invoice_status='$final_invoice',sample_cat_status='$sample_cat_status',parcel_category='$parcel_category',customer_category='$customer_category',
              parcel_type='$parcel_type',department = '$department'
              WHERE invoice_no='$invoice_no'";
    odbc_exec($conn_db, $query);

    
    //Details update 
    $queryDetailsDelete ="Delete from tbl_invoice_main_details where invoice_no='$invoice_no'";
    odbc_exec($conn_db,$queryDetailsDelete);

    $val ="";
    $hSl = $_POST["hSl"];

    $item = $_POST["itemName"];
    $description = $_POST["itemDesc"];
    $hsCode = $_POST["hsCode"];
    $size = $_POST["size"];
    $quantity = $_POST["qty"];
    $unitPrice = $_POST["unitPrice"];
    $amount = $_POST["amount"];
    $pSl = $_POST['pSl'];
    
    if(isset($hSl)){
        foreach ($hSl as $i => $hSl1) {
            $item1 = $_POST["itemName"][$i];
            $description1 = $_POST["itemDesc"][$i];
            $hsCode1 = $_POST["hsCode"][$i];
            $size1 = $_POST["size"][$i];
            $quantity1 = $_POST["qty"][$i];
            $unitPrice1 = $_POST["unitPrice"][$i];
            $amount1 = $_POST["amount"][$i];
            $totalQty = $_POST["totalQty"];
            $totalAmount = $_POST["totalAmount"];
            if($item1=='' && $description1=='' && $hsCode1=='' && $size1=='' && $quantity1=='' && $unitPrice1=='' && $amount1==''){
                continue;
            }
            $val .="('$invoice_no','$item1','$description1','$hsCode1','$size1','$quantity1','$unitPrice1','$amount1','$user_id','$update_date','$final_invoice'),";
        }
        $val = rtrim($val, ',');
        
         $head_sql = "Insert into tbl_invoice_main_details(invoice_no , item , description , hscode , size , quantity , unitPrice , amount , updateBy , updateDate,invoice_status ) values $val";
        odbc_exec($conn_db,$head_sql);
        //echo $val."<br>";
        }


        $queryPackingDataDelete ="Delete from tbl_invoice_packing_details where invoice_no='$invoice_no'";
    odbc_exec($conn_db,$queryPackingDataDelete);

    $packing_val ='';

    $pSl = $_POST['pSl'];
    $poNo = $_POST['poNo'];
    $artNo = $_POST['artNo'];
    $last = $_POST['last'];
    $leather1 = $_POST['leather1'];
    $cust_art_no = $_POST['custArtNo'];
    $psize = $_POST['pSize'];
    $pQty = $_POST['pQty'];

if(isset($pSl)){
    
    foreach ($pSl as $i => $pSl1) {
        $poNo1 = $_POST['poNo'][$i];
        $artNo1 = $_POST['artNo'][$i];
        $last1 = $_POST['last'][$i];
        $leather11 = $_POST['leather1'][$i];
        $cust_art_no1 = $_POST['custArtNo'][$i];
        $psize1 = $_POST['pSize'][$i];
        $pQty1 = $_POST['pQty'][$i];

        $dispatch_date = date("Y-m-d H:i:s");

        $packing_val .="('$invoice_no','$artNo1','$cust_art_no1','$last1','$leather11','$psize1','$pQty1','$final_invoice','$user_id','$update_date','$poNo1'),";

        if($poNo1=='' && $artNo1=='' && $last1=='' && $leather11=='' && $cust_art_no1=='' && $psize1=='' && $pQty1==''){
            continue;
        }

        if ($final_invoice==2){
         echo  $sql = "Update tbl_sample_info set dispatch_date='$dispatch_date', awb_no='$awbNo',sample_cat_status='$sample_cat_status' where sample_order_no='$poNo1'";
        }
    }
    $packing_val = rtrim($packing_val, ',');
   // echo $packing_val ."<br>";

    $packing_sql = "Insert into tbl_invoice_packing_details ( invoice_no, art_no , cust_art_no , last , leather1 , psize , pqty , invoice_status , updateBy , updateDate,po_no ) values $packing_val";
    odbc_exec($conn_db,$packing_sql);


    
}

echo "Updated";
//header("Location: home_ib.php?m=sample_invoice_list");

echo "<script></script>";
exit();

}
?>
