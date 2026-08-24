<?php
include('admin/connection.php');
$lineItems = array();
$accounts = array();
$custItem =array();
$valueAddedService = array();
$sql = "select * from tbl_invoice_main_details where invoice_no='20250325102740'";
$rs = odbc_exec($conn_db,$sql);


$number = 1; // Start number from 1

while(odbc_fetch_row($rs)) {    
    $lineItems[] = array(
        "number" => $number,
        "description" => odbc_result($rs,"description"),
        "price" => (float) odbc_result($rs,"unitPrice"),
        "quantity" => array(
            "value" => (int) odbc_result($rs,"quantity"),
            "unitOfMeasurement" => "PCS"
        ),
        "commodityCodes" => array(
            array(
                "typeCode" => "outbound",
                "value" => ""
            ),
            array(
                "typeCode" => "inbound",
                "value" => ""
            )
        ),
        "exportReasonType" => "permanent",
        "manufacturerCountry" => "US",
        "exportControlClassificationNumber" => "US123456789",
        "weight" => array(
            "netValue" => "",
            "grossValue" => ""
        ),
        "isTaxesPaid" => true,
        "additionalInformation" => array(
          //  $row['additional_info']
        ),
        "customerReferences" => array(
            array(
                "typeCode" => "AFE",
                "value" => ""
            )
        ),
        "customsDocuments" => array(
            array(
                "typeCode" => "COO",
                "value" => ""
            )
        )
    );

    $number++; // Increase number for next line item
}

$customerInfoSql = "Select * from tbl_sample_invoice_head a, tbl_sample_cust_info ci where a.cust_name=ci.FullName and a.invoice_no='20250923001'";

$custRes = odbc_exec($conn_db,$customerInfoSql);
while(odbc_fetch_row($custRes)){
   
     
}


$date = new DateTime("now", new DateTimeZone("GMT"));

$accounts[]=array(
    "typeCode"=>"",
    "number"=>"");
$valueAddedService[] =array(
        "serviceCode"=>"II",
        "value"=>"",
        "currency"=>"USD"
    );

$imageOption[] = array(
            "typeCode"=> "invoice",
            "templateName"=> "COMMERCIAL_INVOICE_P_10",
            "isRequested"=> true,
            "invoiceType"=> "commercial",
            "languageCode"=> "eng",
            "languageCountryCode"=> "US"
);
// $outPutImage[]=array(
//     "printerDPI"=> "300",
//         "encodingFormat"=> "pdf",
//         "imageOptions"=> $imageOption,
        

// );

// Final API JSON
$payload = array(
    "plannedShippingDateAndTime" => $date->format("Y-m-d\\TH:i:s \\G\\M\\T+00:00"),

    "pickup" => array(
        "isRequested" => false
    ),

    "productCode" => "P",
    "localProductCode" => "P",
    "getRateEstimates" => false,

    "accounts" => $accounts,
    "valueAddedServices" => $valueAddedService,

    "exportDeclaration" => array(
        "lineItems" => $lineItems
    ),

    "outputImageProperties" => array(
        "printerDPI" => "300",
        "encodingFormat" => "pdf",
        "imageOptions" => $imageOption,
        "splitTransportAndWaybillDocLabels" => true,
        "allDocumentsInOneImage" => false,
        "splitDocumentsByPages" => false,
        "splitInvoiceAndReceipt" => true,
        "receiptAndLabelsInOneImage" => false
    ),

    "customerDetails" => array(
        "shipperDetails" => array(
            "postalAddress" => array(
                "postalCode" => "526238",
                "cityName" => "Zhaoqing",
                "countryCode" => "CN",
                "addressLine1" => "4FENQU, 2HAOKU, WEIPINHUI WULIU YUAN，DAWANG",
                "addressLine2" => "GAOXIN QU, BEIJIANG DADAO, SIHUI,",
                "addressLine3" => "ZHAOQING, GUANDONG",
                "countyName" => "SIHUI",
                "countryName" => "CHINA, PEOPLES REPUBLIC"
            ),

            "contactInformation" => array(
                "email" => "shipper_create_shipmentapi@dhltestmail.com",
                "phone" => "18211309039",
                "mobilePhone" => "18211309039",
                "companyName" => "Cider BookStore",
                "fullName" => "LiuWeiMing"
            ),

            "registrationNumbers" => array(
                array(
                    "typeCode" => "SDT",
                    "number" => "CN123456789",
                    "issuerCountryCode" => "CN"
                )
            ),

            "bankDetails" => array(
                array(
                    "name" => "Bank of China",
                    "settlementLocalCurrency" => "RMB",
                    "settlementForeignCurrency" => "USD"
                )
            ),

            "typeCode" => "business"
        ),
        "receiverDetails" => array(
            "postalAddress" => array(
                "postalCode" => "526238",
                "cityName" => "Zhaoqing",
                "countryCode" => "CN",
                "addressLine1" => "4FENQU, 2HAOKU, WEIPINHUI WULIU YUAN，DAWANG",
                "addressLine2" => "GAOXIN QU, BEIJIANG DADAO, SIHUI,",
                "addressLine3" => "ZHAOQING, GUANDONG",
                "countyName" => "SIHUI",
                "countryName" => "CHINA, PEOPLES REPUBLIC"
            ),

            "contactInformation" => array(
                "email" => "shipper_create_shipmentapi@dhltestmail.com",
                "phone" => "18211309039",
                "mobilePhone" => "18211309039",
                "companyName" => "Cider BookStore",
                "fullName" => "LiuWeiMing"
            ),

            "registrationNumbers" => array(
                array(
                    "typeCode" => "SDT",
                    "number" => "CN123456789",
                    "issuerCountryCode" => "CN"
                )
            ),

            "bankDetails" => array(
                array(
                    "name" => "Bank of China",
                    "settlementLocalCurrency" => "RMB",
                    "settlementForeignCurrency" => "USD"
                )
            ),

            "typeCode" => "business"
        )

    )
);


// Convert to JSON to send in API
echo json_encode($payload, JSON_PRETTY_PRINT);

?>
