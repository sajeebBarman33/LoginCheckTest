<?php
function sample_invoice_create(){
$user_id=$_SESSION['SESS_MEMBER_ID'];
?>
<div class="sidebar">
    <form method="POST" action="home_ib.php" class="form-horizontal" enctype="multipart/form-data" role="form" name="" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)">
        <ul>
            <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
            <li><a href="home.php?m=om_search"><img alt="" src="images/search.png" title="Search"></a></li>
            <button type="submit" id="invoice_data" value="Save">
                <li><a id="save"><img alt="" src="images/save.png" title="Save"></a></li>
            </button>
            <li>
                <div style="color:#ACACAC; text-align:center;" id="loading"><img src="images/loading_transparent.gif"><br />loading..</div>
            </li>
        </ul>
    </form>
</div>

<div class="main-area">
    <!-- Hidden form elements -->
    <input type="hidden" name="sql" value="sample_invoice_submit">
    <input type="hidden" name="action" value="Save">
    <input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />

    <div class="container mt-12">
        <!-- Tabs Navigation -->
        <!-- <ul id="tabs" class="nav nav-tabs" data-tabs="tabs">
            <li class="active"><a href="#BASIC" data-toggle="tab">BASIC</a></li>
            <li><a href="#PackingData" data-toggle="tab">Packing Data</a></li>
        </ul> -->

        <!-- Tab Content -->
        <div id="my-tab-content" class="tab-content mt-2">
            <!-- BASIC Tab Content -->
            <div class="tab-pane active" id="BASIC">
                <div class="table-responsive">
                    <table class="table table-bordered" name="basic">
                        <tr>
                            <td>Customer</td>
                            <td>
                                <select name="customer" id="customerId">
                                    <option></option>
                                    <?php
                                    include('admin/connection.php');
                                    $sql = "SELECT * FROM tbl_customer ORDER BY cust_name";
                                    $rs = odbc_exec($conn_db, $sql);
                                    while (odbc_fetch_row($rs)) {
                                        $sl = odbc_result($rs, "sl");
                                        $cust_name = odbc_result($rs, "cust_name");
                                        echo '<option value="' . $sl . '">' . mb_strtoupper($cust_name) . '</option>';
                                    }
                                    ?>
                                </select>
                            </td>
                            <td>Telephone</td>
                            <td><input type="text" class="form-control" name="phone" id="phone"></td>
                        </tr>
                        <tr>
                            <td>Address</td>
                            <td><input type="text" class="form-control" name="address" id="address"></td>
                            <td>Vat/EORI</td>
                            <td><input type="text" class="form-control" name="vat_eori" id="vat_eori"></td>
                        </tr>
                    </table>
                </div>

                <!-- Dynamic Table for BASIC -->
                <table class="table table-bordered" id="dynamicTable">
                    <thead class="thead-dark">
                        <tr>
                            <td></td>
                            <td>ITEM</td>
                            <td>DESCRIPTION</td>
                            <td>HS CODE</td>
                            <td>SIZE</td>
                            <td>QUANTITY (PCS/PRS)</td>
                            <td>UNIT PRICE (USD)</td>
                            <td>AMOUNT (USD)</td>
                        </tr>
                    </thead>
                    <tr id="dynamicRow">
                        <td><input type="hidden" class="form-control" name="hSl[]" value="1"></td>
                        <td><input type="text" class="form-control" name="itemName[]"></td>
                        <td><input type="text" class="form-control" name="itemDesc[]"></td>
                        <td><input type="text" class="form-control" name="hsCode[]"></td>
                        <td><input type="text" class="form-control" name="size[]"></td>
                        <td><input type="number" class="form-control qty" name="qty[]"></td>
                        <td><input type="number" class="form-control unitPrice" name="unitPrice[]"></td>
                        <td><input type="number" class="form-control amount" name="amount[]" readonly></td>
                        <td><button type="button" class="btn btn-primary" id="addRow">Add Row</button></td>
                    </tr>
                    <tfoot>
                        <tr>
                            <td colspan="3"><strong>Total Amount (USD):</strong></td>
                            <td id="totalInWords"></td>
                            <td colspan="2" id="totalQty"><input type="text" class="form-control" name="totalQty" readonly></td>
                            <td id="totalAmount"><input type="text" class="form-control" name="totalAmount" readonly></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Packing Data Tab Content -->
            <div>
                <h2>Packing data</h2>
                <table class="table table-bordered" id="dynamicPackingTable">
                    <thead>
                        <tr>
                            <th></th>
                            <th>PO</th>
                            <th>ARTNO</th>
                            <th>CUSTOMER ART</th>
                            <th>LAST</th>
                            <th>LEATHER1</th>
                            <th>SIZE</th>
                            <th>QTY/PRS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr id="dynamicPackingRow">
                            <td><input type="hidden" name="pSl[]" value="1"></td>
                            <td><input type="text" class="form-control poNo" name="poNo[]" id="poNo"></td>
                            <td><input type="text" class="form-control artNo" name="artNo[]" id="artNo"></td>
                            <td><input type="text" class="form-control custArtNo" name="custArtNo[]"></td>
                            <td><input type="text" class="form-control last" name="last[]" id="last"></td>
                            <td><input type="text" class="form-control leather1" name="leather1[]" id="leather1" ></td>
                            <td><input type="number" class="form-control pSize" name="pSize[]" id="pSize"></td>
                            <td><input type="number" class="form-control pQty" name="pQty[]" id="pQty"></td>
                            <td><button type="button" class="btn btn-primary" id="addPackingRow">Add Row</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- jQuery (Required for Bootstrap 4) -->
<!-- <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script> -->

<script>
$(document).ready(function () {



    $('#tabs a').on('click', function (e) {
        e.preventDefault();
        var target = $(this).attr('href');
        $('.tab-content .tab-pane').removeClass('active');
        $(target).addClass('active');
        $('#tabs li').removeClass('active');
        $(this).parent().addClass('active');
    });

    // Make the first tab active by default
    $('#tabs li:first').addClass('active');
    $('.tab-content .tab-pane:first').addClass('active');
                                        
    $("#customerId").on("change",function(){
        //alert("select working");

        var custId = $("#customerId").val();

        

       // alert(custId);

        $.ajax({
                url:"get_cust_info.php",
                type: 'GET',
                data: { cust_ID: custId }, // Send the customer ID to the server
                success: function(response) {
                    // Assuming the server returns the data in JSON format
                    var data = JSON.parse(response);
                    //console.log(response);
                    // Populate the fields with the customer info
                    $("#address").val(data.cust_address);
                    $("#phone").val(data.cust_contact);
                    //$('input[name="address"]').val(response.cust_address);
                    //$('input[name="telephone"]').val(response.telephone);
                   // $('input[name="vat"]').val(response.vat_id);
                },
                error: function() {
                    alert('An error occurred while fetching the customer data.');
                }
        })

    });

    $(document).on("change", ".poNo", function() {
        var poNo = $(this).val(); // Get value of the changed input
        var currentRow = $(this).closest('tr'); // Get the closest row
        $.ajax({
                url:"get_sample_info.php",
                type: 'GET',
                data: { poNo: poNo }, // Send the customer ID to the server
                success: function(response) {
                    // Assuming the server returns the data in JSON format
                     var data = JSON.parse(response);
                    //console.log(response);
                     currentRow.find(".artNo").val(data.apex_sales_part);
                     currentRow.find(".last").val(data.last);
                     currentRow.find(".leather1").val(data.leather_1);
                     currentRow.find(".pSize").val(data.size);
                     currentRow.find(".pQty").val(data.pair);
                     
                },
                error: function() {
                    alert('An error occurred while fetching the sample data.');
                }
        })
    });

                                        $("#tabs").tab();
                                        $("#tabs").on("show", function (e) {



                                            var target = "#partialContainer";
                                            var partialViewName = $(e.target).data("src");

                                            //self.SwitchView(partialViewName, target);

                                            $("#tabs").tab();
                                        });
                                        $("#tabs").on("click", function (e) {

                                      //     self.SwitchView($(e.target).data("src"), e.target);
                                        });

                                        $('#toolbar').on('click', '.action-button', function () {

                                                var iGrid = this;

                                                self.agencyId = $(iGrid).data('rowid');
                                                self.currTab = "Details";
                                                self.targeted = $('#tabs a[data-src="' + self.currTab + '"]')

                                                self.SwitchView(self.currTab, self.targeted);

                                                self.targeted.tab('show');

                                                return false;
                                        });

                                                $('#tabs a[data-src="Parameters"]').tab('show');
                                                // tab select show

//     $('#tabs a').on('shown.bs.tab', function (e) {
//         var partialViewName = $(e.target).data("src");
//         console.log("Switched to tab:", partialViewName);
//     });

//     $('#tabs').on('click', 'a', function (e) {
//         e.preventDefault();
//         $(this).tab('show');
//     });

//    $('#toolbar').on('click', '.action-button', function () {
        

//        var iGrid = this;
//        var agencyId = $(iGrid).data('rowid');
//         var currTab = "Details";

//         var targeted = $('#tabs a[data-src="' + currTab + '"]');
//         targeted.tab('show');

//         return false;
//     });

    let hSl=2;
    //dynamic Row add 
    $("#addRow").click(function () {
        
        let newRow = `
            <tr class="dynamicRow">
                <td><input type="hidden" class="form-control" name="hSl[]" value="${hSl}"></td>
                <td><input type="text" class="form-control" name="itemName[]"></td>
                <td><input type="text" class="form-control" name="itemDesc[]"></td>
                <td><input type="text" class="form-control" name="hsCode[]"></td>
                <td><input type="text" class="form-control" name="size[]"></td>
                <td><input type="number" class="form-control qty" name="qty[]" ></td>
                <td><input type="number" class="form-control unitPrice" name="unitPrice[]" ></td>
                <td><input type="number" class="form-control amount" name="amount[]" readonly></td>
                <td><button type="button" class="btn btn-danger btn-sm removeRow">Remove</button></td>
            </tr>
        `;
        $("#dynamicTable tbody").append(newRow);
        hSl++;
    });

    // Function to remove a row
    $(document).on("click", ".removeRow", function () {
        $(this).closest("tr").remove();
        updateTotal();
    });


    $(document).on("input", ".qty, .unitPrice", function () {
        let row = $(this).closest("tr");
        let qty = parseFloat(row.find(".qty").val()) || 0;
        let unitPrice = parseFloat(row.find(".unitPrice").val()) || 0;
        let amount = qty * unitPrice;
        row.find(".amount").val(amount.toFixed(2));
        updateTotal();
    });

    // Update the total amount and convert it to words
    function updateTotal() {
        let totalAmount = 0;
        let totalQty = 0;
        $(".amount").each(function () {
            totalAmount += parseFloat($(this).val()) || 0;
        });

        $(".qty").each(function () {
            totalQty += parseFloat($(this).val()) || 0;
        });
        $("#totalQty").text(totalQty);
        $("#totalAmount").text(totalAmount.toFixed(2));
        $("#totalInWords").text(numberToWords(totalAmount) + " Dollars");
    }
    
    let rowCount  = 2;
    let slId = 2;
    //packing data js
    $("#addPackingRow").click(function () {
        
        let newRow = `
            <tr class="dynamicPackingRow">
                <td><input type="hidden" name="pSl[]" value="${slId}"></td>
               <td>
                        <input type="text" class="form-control poNo" name="poNo[]" id="poNo" ></td>
                        <td><input type="text" class="form-control artNo" name="artNo[]" id="artNo" ></td>
                        <td><input type="text" class="form-control custArtNo" name="custArtNo[]" id="custArtNo" ></td>
                        <td><input type="text" class="form-control last" name="last[]" id="last" ></td>
                        <td><input type="text" class="form-control leather1" name="leather1[]" id="leather1" ></td>
                        <td><input type="number" class="form-control pSize" name="pSize[]" id="pSize" ></td>
                        <td><input type="number" class="form-control pQty" name="pQty[]" id="pQty"></td>
                <td><button type="button" class="btn btn-danger btn-sm removePackingRow">Remove</button></td>
            </tr>
        `;
        $("#dynamicPackingTable tbody").append(newRow);
     //   rowCount ++;
        slId++;
    });

    $(document).on("click", ".removePackingRow", function () {
        $(this).closest("tr").remove();
        updateTotal();
    });

 


   function numberToWords(number) {
    const ones = ["", "One", "Two", "Three", "Four", "Five", "Six", "Seven", "Eight", "Nine", "Ten", "Eleven", "Twelve", "Thirteen", "Fourteen", "Fifteen", "Sixteen", "Seventeen", "Eighteen", "Nineteen"];
    const tens = ["", "", "Twenty", "Thirty", "Forty", "Fifty", "Sixty", "Seventy", "Eighty", "Ninety"];
    
    let word = "";
    if (number === 0) {
        return "Zero";
    }

    if (number < 20) {
        word = ones[number];
    } else if (number < 100) {
        word = tens[Math.floor(number / 10)] + " " + ones[number % 10];
    } else {
        word = ones[Math.floor(number / 100)] + " Hundred " + numberToWords(number % 100);
    }
    return word.trim();
}
});
</script>
<!-- </form>
</div> -->

<?php
}
function sample_invoice_submit(){
    date_default_timezone_set('Asia/Dhaka');
    include('admin/connection.php');
    
    $user_id = $_SESSION['SESS_MEMBER_ID'];
    
    if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
        $msg = "Form Already Submitted ";
        message($msg);
        return false;
    endif;
    $_SESSION['prevFormID'] = $_POST['user_from_id'];
    
    $customer = $_POST["customer"];
    $address = $_POST["address"];
    $phone = $_POST["phone"];
    $vat_eori = $_POST["vat_eori"];
    
    $invoice_no = date('Ymdhis');
    echo "Invoice No:".$invoice_no ;
    
    // Insert into tbl_sample_invoice_head
    $sql = "Insert into tbl_sample_invoice_head(invoice_no,cust_name,cust_adress,cust_contactNo,vat_eori,totalQty,totalAmount,userId,createdDate) 
            values ('$invoice_no','$customer','$address','$phone','$vat_eori','','','Admin','2025-03-13')";
    odbc_exec($conn_db, $sql);
    echo $sql . "<br>";
    
    // Main Details Insert
    $val = '';
    $hSl = $_POST["hSl"];
    
    $item = $_POST["itemName"];
    $description = $_POST["itemDesc"];
    $hsCode = $_POST["hsCode"];
    $size = $_POST["size"];
    $quantity = $_POST["qty"];
    $unitPrice = $_POST["unitPrice"];
    $amount = $_POST["amount"];

    if (isset($hSl)) {
        foreach ($hSl as $i => $hSl1) {
            $item1 = $_POST["itemName"][$i];
            $description1 = $_POST["itemDesc"][$i];
            $hsCode1 = $_POST["hsCode"][$i];
            $size1 = $_POST["size"][$i];
            $quantity1 = $_POST["qty"][$i];
            $unitPrice1 = $_POST["unitPrice"][$i];
            $amount1 = $_POST["amount"][$i];
            $val .= "('$invoice_no','$item1','$description1','$hsCode1','$size1','$quantity1','$unitPrice1','$amount1','','2025-03-13'),";
        }
        $val = rtrim($val, ',');
     echo   $query = "Insert into tbl_invoice_main_details(invoice_no, item, description, hscode, size, quantity, unitPrice, amount, createdBy, createdDate) 
        values $val";
        odbc_exec($conn_db, $query);
      
    } 
    
    // if (isset($hSl)) {
    //     foreach ($hSl as $i => $hSl1) {
    //         $item1 = $_POST["itemName"][$i];
    //         $description1 = $_POST["itemDesc"][$i];
    //         $hsCode1 = $_POST["hsCode"][$i];
    //         $size1 = $_POST["size"][$i];
    //         $quantity1 = $_POST["qty"][$i];
    //         $unitPrice1 = $_POST["unitPrice"][$i];
    //         $amount1 = $_POST["amount"][$i];
    //         if ($item1 == '' && $description1 == '' && $hsCode1 == '' && $size1 == '' && $quantity1 == '' && $unitPrice1 == '' && $amount1 == '') {
    //             continue;
    //         }
    //         $val .= "('$invoice_no','$item1','$description1','$hsCode1','$size1','$quantity1','$unitPrice1','$amount1','','2025-03-13'),";
    //     }
        
    //     $val = rtrim($val, ',');
        
    //     // Insert main details
    //  echo   $head_sql = "Insert into tbl_invoice_main_details(invoice_no, item, description, hscode, size, quantity, unitPrice, amount, createdBy, createdDate) 
    //                  values $val";
    //   //  odbc_exec($conn_db, $head_sql);
     
      
    // }

    // Packing Details Insert
    $packing_val = '';
    $pSl = $_POST['pSl'];
    $poNo = $_POST['poNo'];
    $artNo = $_POST['artNo'];
    $last = $_POST['last'];
    $leather1 = $_POST['leather1'];
    $cust_art_no = $_POST['custArtNo'];
    $psize = $_POST['pSize'];
    $pQty = $_POST['pQty'];
    
    if (isset($pSl)) {
        foreach ($pSl as $i => $pSl1) {
            $poNo1 = $_POST['poNo'][$i];
            $artNo1 = $_POST['artNo'][$i];
            $last1 = $_POST['last'][$i];
            $leather11 = $_POST['leather1'][$i];
            $cust_art_no1 = $_POST['custArtNo'][$i];
            $psize1 = $_POST['pSize'][$i];
            $pQty1 = $_POST['pQty'][$i];
            
            $packing_val .= "('$invoice_no','$artNo1','$cust_art_no1','$last1','$leather11','$psize1','$pQty1','1','admin','2025-03-13','$poNo1'),";
        }

       
      echo  $packing_val = rtrim($packing_val, ',');
        
        // Insert packing details
      echo  $packing_sql = "Insert into tbl_invoice_packing_details (invoice_no, art_no, cust_art_no, last, leather1, psize, pqty, invoice_status, createdBy, createdDate, po_no) 
                             values" . $packing_val;
        odbc_exec($conn_db, $packing_sql);
    }

    
}


?>




