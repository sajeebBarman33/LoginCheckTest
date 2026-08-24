<?php
include('admin/connection.php');
//$id = $_GET['id'];
$inv = '20250324010408';
// 1. Get ShipTo data first to find the Invoice Bridge
$res_to = odbc_exec($conn_db, "SELECT * FROM tbl_sample_invoice_head WHERE invoice_No = '$inv'");
$shipTo = odbc_fetch_array($res_to);
$inv = $shipTo['invoice_no'];

// 2. Use Invoice No to fetch linked records
$res_shipper = odbc_exec($conn_db, "SELECT * FROM tbl_sample_invoice_head WHERE invoice_no = '$inv'");
$shipper = odbc_fetch_array($res_shipper);

$res_from = odbc_exec($conn_db, "SELECT * FROM tbl_sample_invoice_head WHERE invoice_no = '$inv'");
$shipFrom = odbc_fetch_array($res_from);

// 3. Build the Payload matching your official format
$payload = array(
  "ShipmentRequest" => array(
    "Request" => array(
      "SubVersion" => "1801",
       "RequestOption" => "nonvalidate",
      "TransactionReference" => array("CustomerContext" => $inv)
    ),
    "Shipment" => array(
      "Description" => "Apex Footwear Shipment",
      "Shipper" => array(
        "Name" => "Apex",
        "AttentionName" => "SajeeB" ,
        "TaxIdentificationNumber" => "56789083456789" ,
        "Phone" => array(
          "Number" => "+8801987654321",
        ),
        "ShipperNumber" => "34567890",
         "FaxNumber" => "Hardcoded",
        "Address" => array("AddressLine" => array("Gazipur"), "City" => "Dhaka", "CountryCode" => "BD")
      ),
      "ShipTo" => array(
        "Name" => $shipTo['cust_name'],
        "AttentionName" => $shipTo['cust_name'],
        "Phone" => array("Number" => $shipTo['cust_contactNo']),
        "Address" => array(
          "AddressLine" => array($shipTo['cust_adress']),
          "City" => $shipTo['City'],
          "StateProvinceCode" => $shipTo['cust_adress'],
          "PostalCode" => $shipTo['awbNo'],
          "CountryCode" => "US"
        )
      ),
        "ShipFrom" => array(
        "Name" =>"Apex Footware LTD",
        "AttentionName" => "AFL",
        "Phone" => array(
          "Number" => "+8801987654321"
        ),
        "FaxNumber" => $shipper['fax'],
        "Address" => array(
          "AddressLine" => array("Chandra, Gazipur"),
          "City" => "Gazipur",
          "StateProvinceCode" => "GZ",
          "PostalCode" => "1700",
          "CountryCode" => "BD"
        )
      ),

      "PaymentInformation" => array(
        "ShipmentCharge" => array(
          "Type" => "01",
          "BillShipper" => array(
            "AccountNumber" => "12345678"
          )
        )
      ),

      "Service" => array(
        "Code" => "03",
        "Description" => "Express"
      ),
      "Package" => array(
        "Description"=>"",
        "Packaging"=>array(
          "Code" =>"02",
          "Description"=> "Apex Shoe"
        ),
      ),
        "Dimensions" => array(
           "UnitOfMeasurement" => array(
            "Code"=>"IN",
            "Description"=>"Inches"
           ),
            "Length" => "10", 
            "Width" => "30", 
            "Height" => "45"
        ),
        "PackageWeight" => array(
          "UnitOfMeasurement" => array(
            "Code"=>"LBS",
            "Description"=>"Pounds"
           ),
          "Weight" => "5"
          )
      )
    ),
    "LabelSpecification"=> array(
    "LabelImageFormat" => array(
      "Code"=>"GIF",
      "Description"=>"GIF"
    ),
    "HTTPUserAgent"=>"MOzila/4.5"
  )
  );
  


header('Content-Type: application/json');
//print_r ($payload);
echo json_encode($payload, JSON_PRETTY_PRINT);
?>