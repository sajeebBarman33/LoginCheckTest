<?php
include("admin/connection.php");
$nick_name = isset($_POST['modal_nickName']) ? $_POST['modal_nickName'] : '';
$full_name = isset($_POST["modal_fullName"]) ? $_POST['modal_fullName'] : '';
$address_1 = isset($_POST["modal_address1"]) ? $_POST['modal_address1'] : '';
$address_2 = isset($_POST["modal_address2"]) ? $_POST["modal_address2"] : '';
$address_3 = isset($_POST["modal_address3"])? $_POST["modal_address3"] : '';
$company = isset($_POST["modal_company"]) ? $_POST["modal_company"] : '';
$city = isset($_POST["modal_city"]) ? $_POST["modal_city"] : '';
$state = isset($_POST["modal_state"]) ? $_POST["modal_state"] : '';
$zip = isset($_POST["modal_zip"]) ? $_POST["modal_zip"] : '';
$phone_no = isset($_POST["modal_phoneNo"]) ? $_POST["modal_phoneNo"] : '';
$extension_no = isset($_POST["modal_extensionNo"]) ? $_POST["modal_extensionNo"] : '';
$fax_no = isset($_POST["modal_faxNo"]) ? $_POST["modal_faxNo"] : '';
$mobile_No = isset($_POST["modal_mobile"]) ? $_POST["modal_mobile"] : '';
$country_Code = isset($_POST["modal_countryCode"]) ? $_POST["modal_countryCode"] : '';
$customsId_Ein = isset($_POST["modal_customsIdEin"]) ? $_POST["modal_customsIdEin"] : ''; 
$billAccount_No = isset($_POST["modal_billAccountNo"]) ?  $_POST["modal_billAccountNo"] : '';
$dutyBillAccount_No =isset($_POST["modal_dutyBillAccountNo"]) ? $_POST["modal_dutyBillAccountNo"] : '';

$insertSql = "Insert into tbl_sample_cust_info values ('$nick_name','$full_name','$company','$address_1','$address_2','$address_3','$city','$state','$zip','$phone_no','$extension_no','$fax_no','$mobile_No','$country_Code','$customsId_Ein','$billAccount_No','$dutyBillAccount_No')";


echo ($insertSql);

?>