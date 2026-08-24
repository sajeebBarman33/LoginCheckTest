/**
 * Requires libcurl
 */

const version = "YOUR_version_PARAMETER";
$query = array(
  "additionaladdressvalidation" => "string"
);

$curl = curl_init();

$payload = array(
  "ShipmentRequest" => array(
    "Request" => array(
      "SubVersion" => "1801",
      "RequestOption" => "nonvalidate",
      "TransactionReference" => array(
        "CustomerContext" => ""
      )
    ),
    "Shipment" => array(
      "Description" => "Ship WS test",
      "Shipper" => array(
        "Name" => "ShipperName",
        "AttentionName" => "ShipperZs Attn Name",
        "TaxIdentificationNumber" => "123456",
        "Phone" => array(
          "Number" => "1115554758",
          "Extension" => " "
        ),
        "ShipperNumber" => " ",
        "FaxNumber" => "8002222222",
        "Address" => array(
          "AddressLine" => array(
            "2311 York Rd"
          ),
          "City" => "Timonium",
          "StateProvinceCode" => "MD",
          "PostalCode" => "21093",
          "CountryCode" => "US"
        )
      ),
      "ShipTo" => array(
        "Name" => "Happy Dog Pet Supply",
        "AttentionName" => "1160b_74",
        "Phone" => array(
          "Number" => "9225377171"
        ),
        "Address" => array(
          "AddressLine" => array(
            "123 Main St"
          ),
          "City" => "timonium",
          "StateProvinceCode" => "MD",
          "PostalCode" => "21030",
          "CountryCode" => "US"
        ),
        "Residential" => " "
      ),
      "ShipFrom" => array(
        "Name" => "T and T Designs",
        "AttentionName" => "1160b_74",
        "Phone" => array(
          "Number" => "1234567890"
        ),
        "FaxNumber" => "1234567890",
        "Address" => array(
          "AddressLine" => array(
            "2311 York Rd"
          ),
          "City" => "Alpharetta",
          "StateProvinceCode" => "GA",
          "PostalCode" => "30005",
          "CountryCode" => "US"
        )
      ),
      "PaymentInformation" => array(
        "ShipmentCharge" => array(
          "Type" => "01",
          "BillShipper" => array(
            "AccountNumber" => " "
          )
        )
      ),
      "Service" => array(
        "Code" => "03",
        "Description" => "Express"
      ),
      "Package" => array(
        "Description" => " ",
        "Packaging" => array(
          "Code" => "02",
          "Description" => "Nails"
        ),
        "Dimensions" => array(
          "UnitOfMeasurement" => array(
            "Code" => "IN",
            "Description" => "Inches"
          ),
          "Length" => "10",
          "Width" => "30",
          "Height" => "45"
        ),
        "PackageWeight" => array(
          "UnitOfMeasurement" => array(
            "Code" => "LBS",
            "Description" => "Pounds"
          ),
          "Weight" => "5"
        )
      )
    ),
    "LabelSpecification" => array(
      "LabelImageFormat" => array(
        "Code" => "GIF",
        "Description" => "GIF"
      ),
      "HTTPUserAgent" => "Mozilla/4.5"
    )
  )
);

curl_setopt_array($curl, [
  CURLOPT_HTTPHEADER => [
    "Authorization: Bearer <YOUR_TOKEN_HERE>",
    "Content-Type: application/json",
    "transId: string",
    "transactionSrc: testing"
  ],
  CURLOPT_POSTFIELDS => json_encode($payload),
  CURLOPT_PORT => "",
  CURLOPT_URL => "https://wwwcie.ups.com/api/shipments/" . version . "/ship?" . http_build_query($query),
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_CUSTOMREQUEST => "POST",
]);

$response = curl_exec($curl);
$error = curl_error($curl);

curl_close($curl);

if ($error) {
  echo "cURL Error #:" . $error;
} else {
  echo $response;
}