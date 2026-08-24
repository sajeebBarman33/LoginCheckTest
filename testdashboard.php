<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!--  <title>Expandable & Eye-Catching Table with Column Names</title> -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .hidden-column {
            display: none;
        }
        .show-column {
            display: table-cell;
        }
        .expand-icon {
            cursor: pointer;
            font-size: 0.8rem;
            padding: 2px 5px;
            background-color: #007bff;
            color: white;
            border-radius: 3px;
        }
        .expand-icon:hover {
            background-color: #0056b3;
        }
        table {
            font-size: 0.8rem;
            width: 100%;
        }
        th, td {
            padding: 8px;
            text-align: center;
        }
        thead {
            background-color: #007bff;
            color: white;
        }
        tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tbody tr:hover {
            background-color: #ddd;
        }
        th.expand-icon {
            background-color: transparent;
        }
        td.expand-icon {
            background-color: #007bff;
            color: white;
            font-size: 1.2rem;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container mt-3">
    <table class="table table-bordered table-sm" id="datatable-3">
        <thead>
            <tr>
                <th>ORDER ID</th>
                <th>PO REFERENCE</th>
                <th>BRAND NAME</th>
                <th>CUSTOMER ITEM</th>
                <th>QUANTITY</th>
                <th>SAMPLE</th>
                <th>PO XF DATE</th>
                <th>APEX XF DATE</th>
                <th class="expand-icon" onclick="toggleColumns()">></th>
                <th class="hidden-column">UPPER</th>
                <th class="hidden-column">PRICE</th>
                <th class="hidden-column">SHIPMENT MODE</th>
            </tr>
        </thead>
        <tbody>
            <?php
            include('admin/connection.php');
            $data = [];
            $sql = "select order_id,po_ref_no,SHOE_BOX,cust_item_no,totalqty,'sample apprval',cd_date as po_xf_date, 
                    case when rd_date IS NULL then pd_date else rd_date end as 'apex_xf_date',
                    upper_leather_1, price, shipment_mode from tbl_order where ord_season_year=22 and order_status=1";

            $rs = odbc_exec($conn_db,$sql);

            if ($rs) {
                while ($row = odbc_fetch_row($rs)) {
                    $rowData = [
                        odbc_result($rs,"order_id"),
                        odbc_result($rs,"po_ref_no"),
                        odbc_result($rs,"SHOE_BOX"),
                        odbc_result($rs,"cust_item_no"),
                        odbc_result($rs,"totalqty"),
                        'sample apprval',
                        odbc_result($rs,"po_xf_date"),
                        odbc_result($rs,"apex_xf_date"),
                        odbc_result($rs,"upper_leather_1"),
                        odbc_result($rs,"price"),
                        odbc_result($rs,"shipment_mode")
                    ];
                    $data[] = $rowData;
                }
            } else {
                echo "<tr><td colspan='12'>No records found.</td></tr>";
            }

            foreach ($data as $row) {
                echo "<tr>";
                for ($i = 0; $i < 8; $i++) {
                    echo "<td>{$row[$i]}</td>";
                }
                echo "<td class='expand-icon' onclick='toggleColumns()'>></td>";
                for ($i = 8; $i < 11; $i++) {
                    echo "<td class='hidden-column'>{$row[$i]}</td>";
                }
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<script>
    function toggleColumns() {
        const hiddenColumns = document.querySelectorAll('.hidden-column');
        hiddenColumns.forEach(column => {
            column.classList.toggle('show-column');
        });

        const expandIcons = document.querySelectorAll('.expand-icon');
        expandIcons.forEach(icon => {
            icon.textContent = icon.textContent === '>' ? '<' : '>';
        });
    }
</script>

</body>
</html>
