<?php
if (isset($_GET['color']) && strlen($_GET['color']) > 0) {

    include('../admin/connection.php');

    $color = $_GET['color'];

    $sql = "SELECT cf.*, bcf.bom_no
            FROM tbl_color_finishing cf
            LEFT OUTER JOIN tbl_BOM_material_color_finishing bcf 
            ON cf.color_finishing = bcf.color_finishing 
            AND cf.color = bcf.color 
            WHERE cf.color = '$color'";

    $rs = odbc_exec($conn_db, $sql);
    if (!$rs) {
        http_response_code(500);
        echo json_encode(['error' => 'Error in SQL query.']);
        exit;
    }

    $data = [];
    while (odbc_fetch_row($rs)) {
        $data[] = [
            'color' => odbc_result($rs, "color"),
            'color_finishing' => odbc_result($rs, "color_finishing"),
            'bom_no' => odbc_result($rs, "bom_no"),
            // Add more fields here if needed
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
?>
