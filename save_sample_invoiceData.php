<?php 
session_start();
date_default_timezone_set('Asia/Dhaka');
include('admin/connection.php');
$user_id = $_SESSION['SESS_MEMBER_ID'];

if ($_SESSION['prevFormID'] == $_POST['user_from_id']) {
    $msg = "Form Already Submitted ";
    message($msg);
    return false;
}
            $_SESSION['prevFormID'] = $_POST['user_from_id'];
            $created_date = date('Y-m-d H:i:s'); // Use uppercase 'H' for 24-hour format
            $customer = $_POST["customer"];
            $company = $_POST["company"];
            $address = $_POST["address"];
            $address2 = $_POST["address2"];
            $address3 = $_POST["address3"];
            $sentBy = $_POST["sentBy"];
            $phone = $_POST["phone"];
            $vat_eori = $_POST["vat_eori"];
            $awbNo = $_POST["awbNo"];
            $totalQty = $_POST["totalQty"];
            $totalAmount = $_POST["totalAmount"];
            $sample_cat_status = $_POST["sample_cat_status"];
            $parcel_category = $_POST["parcel_category"];
            $customer_category = $_POST["customer_category"];
            $parcel_type = $_POST["parcel_type"];
            $department = $_POST["department"];

            //invoice No creation stats

            $datetime = date("Ymd");

            // Build the SQL query
            $query = "SELECT invoice_no FROM tbl_sample_invoice_head WHERE invoice_no LIKE '" . $datetime . "%'";
            echo $query . "<br>";

            // Execute the query
            $result = odbc_exec($conn_db, $query);

            $new_invoice = $datetime . '001'; // default invoice if none found

if ($result) {
    $max_suffix = 0;
    while (odbc_fetch_row($result)) {
        $invoice_no = odbc_result($result, "invoice_no");
        
        // Extract the numeric suffix (after the date)
        $suffix = substr($invoice_no, 8); // assuming invoice_no format is YYYYMMDD###
        
        if (is_numeric($suffix) && (int)$suffix > $max_suffix) {
            $max_suffix = (int)$suffix;
        }
    }

    // If max_suffix was found, increment and format it
    if ($max_suffix > 0) {
        $new_suffix = str_pad($max_suffix + 1, 3, '0', STR_PAD_LEFT);
        $new_invoice = $datetime . $new_suffix;
    }
}

// Invoice No Creation Ends


$invoice_no = $new_invoice;

// Start transaction
odbc_autocommit($conn_db, false);

try {
    // Insert into invoice head
       echo   $sql = "INSERT INTO tbl_sample_invoice_head(invoice_no, cust_name, cust_adress, cust_contactNo, vat_eori, totalQty, totalAmount, userId, createdDate, invoice_status, awbNo, cust_company,cust_address2,cust_address3,sentBy,sample_cat_status,parcel_category,customer_category,parcel_type,department) 
            VALUES ('$invoice_no', '$customer', '$address', '$phone', '$vat_eori', '$totalQty', '$totalAmount', '$user_id', '$created_date', '1', '$awbNo','$company','$address2','$address3','$sentBy','$sample_cat_status','$parcel_category','$customer_category','$parcel_type','$department')";
    if (!odbc_exec($conn_db, $sql)) {
        throw new Exception("Error inserting into tbl_sample_invoice_head.");
    }

    // Insert into invoice main details
    $val = "";
    if (isset($_POST["hSl"])) {
        foreach ($_POST["hSl"] as $i => $hSl1) {
            $item1 = $_POST["itemName"][$i];
            $description1 = $_POST["itemDesc"][$i];
            $hsCode1 = $_POST["hsCode"][$i];
            $size1 = $_POST["size"][$i];
            $quantity1 = $_POST["qty"][$i];
            $unitPrice1 = $_POST["unitPrice"][$i];
            $amount1 = $_POST["amount"][$i];

            if ($item1 == '' && $description1 == '' && $hsCode1 == '' && $size1 == '' && $quantity1 == '' && $unitPrice1 == '' && $amount1 == '') {
                continue;
            }
            $val .= "('$invoice_no','$item1','$description1','$hsCode1','$size1','$quantity1','$unitPrice1','$amount1','$user_id','$created_date','1'),";
        }
        if (!empty($val)) {
            $val = rtrim($val, ',');
            $head_sql = "INSERT INTO tbl_invoice_main_details(invoice_no, item, description, hscode, size, quantity, unitPrice, amount, createdBy, createdDate, invoice_status) 
                         VALUES $val";
            if (!odbc_exec($conn_db, $head_sql)) {
                throw new Exception("Error inserting into tbl_invoice_main_details.");
            }
        }
    }

    // Insert into invoice packing details
    $packing_val = "";
    if (isset($_POST["pSl"])) {
        foreach ($_POST["pSl"] as $i => $pSl1) {
            $poNo1 = $_POST['poNo'][$i];
            $artNo1 = $_POST['artNo'][$i];
            $last1 = $_POST['last'][$i];
            $leather11 = $_POST['leather1'][$i];
            $cust_art_no1 = $_POST['custArtNo'][$i];
            $psize1 = $_POST['pSize'][$i];
            $pQty1 = $_POST['pQty'][$i];

            if ($poNo1 == '' && $artNo1 == '' && $last1 == '' && $leather11 == '' && $cust_art_no1 == '' && $psize1 == '' && $pQty1 == '') {
                continue;
            }

            $packing_val .= "('$invoice_no','$artNo1','$cust_art_no1','$last1','$leather11','$psize1','$pQty1','1','$user_id','$created_date','$poNo1'),";
        }
        if (!empty($packing_val)) {
            $packing_val = rtrim($packing_val, ',');
            $packing_sql = "INSERT INTO tbl_invoice_packing_details (invoice_no, art_no, cust_art_no, last, leather1, psize, pqty, invoice_status, createdBy, createdDate, po_no) 
                            VALUES $packing_val";
            if (!odbc_exec($conn_db, $packing_sql)) {
                throw new Exception("Error inserting into tbl_invoice_packing_details.");
            }
        }
    }

    // Commit the transaction if all queries succeed
    odbc_commit($conn_db);
    echo "Transaction successful!";
    header("Location: home_ib.php?m=sample_invoice_list");
    exit();
} catch (Exception $e) {
    // Rollback transaction if any query fails
    odbc_rollback($conn_db);
    echo "Transaction failed: " . $e->getMessage();
}

// Restore autocommit mode
odbc_autocommit($conn_db, true);
?>
