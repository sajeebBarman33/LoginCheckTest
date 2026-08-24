
<?php
function sample_invoice_add(){
$user_id=$_SESSION['SESS_MEMBER_ID'];
?>
<!-- <div class="sidebar">
            <ul>
                <li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                
                <button type="submit" id="submit" value="Save">
                    <li><a  id="save"><img alt="" src="images/save.png" title="Save"></a></li>
                </button>
                <li>
                    <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
                </li>
            </ul>
</div> -->


<form action="save_sample_invoiceData.php" method="POST">

<div class="sidebar">
            <ul>
                <li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                <li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>		
                <button type="submit" id="submit" value="Save">
                    <li><a  id="save"><img alt="" src="images/save.png" title="Save"></a></li>
                </button>
                <li>
                    <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
                </li>
            </ul>
</div>
    <div class="main-area">
        <div class="table-content">
            <div class="headerbar">
                <div style="padding:1px;">
                    <h4>Sample Invoice Entry Form</h4>
                </div>
            </div>

            <div class="container-fluid mt-4">
                <input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />

                <div class="tab-content">
                    <div id="BASIC">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tr>
                                    <td>Parcel Category</td>
                                    <td>
                                        <select name="parcel_category">
                                            <option>Select Parcel Category</option>
                                            <option value="Supplier">Supplier</option>
                                            <option value="Customer">Customer</option>
                                        </select>
                                    </td>

                                    <td>Customer</td>
                                    <td>
                                        <!-- <select name="customer" id="customerId">
                                            <option></option>
                                            <?php
                                            include('admin/connection.php');
                                            $sql = "SELECT * FROM tbl_sample_cust_info ORDER BY nickName";
                                            $rs = odbc_exec($conn_db, $sql);
                                            $c_name = "";
                                            while (odbc_fetch_row($rs)) {
                                                $fullName = odbc_result($rs, "FullName");
                                                $nickName = odbc_result($rs, "NickName");
                                                $c_name .= '<option value="' . $fullName . '">' . mb_strtoupper($nickName) . '</option>';
                                            }
                                            echo $c_name;
                                            ?>
                                        </select> -->
                                        <input type="text" name="customer" id="customerId"/>
                                        <input type="checkbox" name="new_cust" id="new_cust"/><span>New?</span>
                                        <input type="hidden" name="cust_name" id="custName">
                                    </td>

                                    <td>Customer Category</td>
                                    <td>
                                        <select name="customer_category">
                                            <option>Select Customer Category</option>
                                            <option value="Ariat">Ariat</option>
                                            <option value="MDL">MDL</option>
                                            <option value="Avandara">Avandara</option>
                                        </select>
                                    </td>

                                    <td>Company</td>
                                    <td><input type="text" class="form-control" name="company" id="company"></td>

                                   
                                </tr>

                                <tr>
                                    

                                    <td>Address</td>
                                    <td><input type="text" class="form-control" name="address" id="address"></td>

                                    <td>Address 2</td>
                                    <td><input type="text" class="form-control" name="address2" id="address2"></td>

                                    <td>Address 3</td>
                                    <td><input type="text" class="form-control" name="address3" id="address3"></td>

                                    <td>Telephone</td>
                                    <td><input type="text" class="form-control" name="phone" id="phone"></td>
                                </tr>

                                <tr>
                                    <td>Parcel Type</td>
                                    <td>
                                        <select name="parcel_type">
                                            <option>Select Customer Category</option>
                                            <option value="Sample Material Reference">Sample Material Reference</option>
                                            <option value="Shoe Sample">Shoe Sample</option>
                                        </select>
                                    </td>

                                    <td>DepartMent</td>
                                    <td>
                                        <select name="department">
                                            <option></option>
                                            <option value="IB">IB</option>
                                            <option value="DL">DL</option>
                                            <option value="MRP">MRP</option>
                                        </select>
                                    </td>

                                    <td>Sample Category Status</td>
                                    <td>
                                        <select name="sample_cat_status">
                                            <option>Select Sample Category Status</option>
                                            <option value="Available">Available</option>
                                            <option value="Not Available">Not Available</option>
                                        </select>
                                    </td>

                                    <td>Sent By</td>
                                    <td>
                                        <select name="sentBy">
                                            <option></option>
                                            <option value="DHL">DHL</option>
                                            <option value="FEDEX">FEDEX</option>
                                            <option value="UPS">UPS</option>
                                            <option value="OCS">OCS</option>
                                        </select>
                                    </td>

                                   
                                </tr>

                                <tr>
                                    <td>Vat/EORI</td>
                                    <td><input type="text" class="form-control" name="vat_eori" id="vat_eori"></td>
                                    <td>AWB NO</td>
                                    <td><input type="text" class="form-control" name="awbNo" id="awbNo"></td>
                                    
                                   
                                </tr>
                            </table>
                        </div>

                        <!-- Invoice Items Table -->
                        <table class="table table-bordered" id="dynamicTable">
                            <thead class="thead-dark">
                                <tr>
                                    <th></th>
                                    <th>ITEM</th>
                                    <th>DESCRIPTION</th>
                                    <th>HS CODE</th>
                                    <th>SIZE</th>
                                    <th>QUANTITY(PCS/PRS)</th>
                                    <th>UNIT PRICE (USD)</th>
                                    <th>AMOUNT (USD)</th>
                                    <th><button type="button" class="btn btn-primary" id="addRow">Add Row</button></th>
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
                            </tr>
                            <tfoot>
                                <tr>
                                    <td colspan="3"><strong>Total Amount (USD):</strong></td>
                                    <td id="totalInWords"></td>
                                    <td colspan="2"><input type="number" id="totalQty" class="form-control totalQty" name="totalQty" readonly></td>
                                    <td><input type="number" id="totalAmount" class="form-control totalAmount" name="totalAmount" readonly></td>
                                </tr>
                            </tfoot>
                        </table>

                        <!-- Packing Data Table -->
                        <h2>Packing data</h2>
                        <table class="table table-bordered" id="dynamicPackingTable">
                            <thead class="thead-dark">
                                <tr>
                                    <th></th>
                                    <th>PO</th>
                                    <th>ARTNO</th>
                                    <th>CUSTOMER ART</th>
                                    <th>LAST</th>
                                    <th>LEATHER1</th>
                                    <th>SIZE</th>
                                    <th>QTY/PRS</th>
                                    <th><button type="button" class="btn btn-primary" id="addPackingRow">Add Row</button></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr id="dynamicPackingRow">
                                    <td><input type="hidden" name="pSl[]" value="1"></td>
                                    <td><input type="text" class="form-control poNo" name="poNo[]" id="poNo"></td>
                                    <td><input type="text" class="form-control artNo" name="artNo[]" id="artNo"></td>
                                    <td><input type="text" class="form-control custArtNo" name="custArtNo[]"></td>
                                    <td><input type="text" class="form-control last" name="last[]" id="last"></td>
                                    <td><input type="text" class="form-control leather1" name="leather1[]" id="leather1"></td>
                                    <td><input type="number" class="form-control pSize" name="pSize[]" id="pSize"></td>
                                    <td><input type="text" class="form-control pQty" name="pQty[]" id="pQty"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div> <!-- End of BASIC tab -->
                </div> <!-- End of tab-content -->
            </div> <!-- End of container-fluid -->
        </div> <!-- End of table-content -->
    </div> <!-- End of main-area -->

        
    
<div class="modal fade" id="myModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">New Form</h5>
        <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
      <button type="button" class="close" data-dismiss="modal">
        <span>&times;</span>
    </button>  
    </div>
      
      <div class="modal-body">
        <form id="newCustomerForm">
       <table class="table table-bordered table-striped">
        <tr>
            <td>Nick Name</td>
            <td><input type="text" name="modal_nickName" class="form-control" id="modal_nickName"></td>
            <td>Full Name</td>
            <td><input type="text" name="modal_fullName" class="form-control" id="modal_fullName"></td>
            <td>Company</td>
            <td><input type="text" name="modal_company" class="form-control" id="modal_company"></td>
        </tr>
        <tr>
            <td>Address 1</td>
            <td><input type="text" name="modal_address1" class="form-control" id="modal_address1"></td>
            <td>Address 2</td>
            <td><input type="text" name="modal_address2" class="form-control" id="modal_address2"></td>
            <td>Address 3</td>
            <td><input type="text" name="modal_address3" class="form-control" id="modal_address3"></td>
        </tr>
        <tr>
            <td>City</td>
            <td><input type="text" name="modal_city" class="form-control" id="modal_city"></td>
            <td>State</td>
            <td><input type="text" name="modal_state" class="form-control" id="modal_state"></td>
            <td>ZIP</td>
            <td><input type="text" name="modal_zip" class="form-control" id="modal_zip"></td>
        </tr>
        <tr>
            <td>Phone Number</td>
            <td><input type="text" name="modal_phoneNo" class="form-control" id="modal_phoneNo"></td>
            <td>Extension Number</td>
            <td><input type="text" name="modal_extensionNo" class="form-control" id="modal_extensionNo"></td>
            <td>Fax No</td>
            <td><input type="text" name="modal_faxNo" class="form-control" id="modal_faxNo"></td>
        </tr>
        <tr>
            <td>Mobile</td>
            <td><input type="text" name="modal_mobile" class="form-control" id="modal_mobile"></td>
            <td>Country Code</td>
            <td><input type="text" name="modal_countryCode" class="form-control" id="modal_countryCode"></td>
            <td>Customs IDEIN No</td>
            <td><input type="text" name="modal_customsIdEin" class="form-control" id="modal_customsIdEin"></td>
        </tr>
        <tr>
            <td>Bill Account NO</td>
            <td><input type="text" name="modal_billAccountNo" class="form-control" id="modal_billAccountNo"></td>
            <td>Duty Bill Account No</td>
            <td><input type="text" name="modal_dutyBillAccountNo" class="form-control" id="modal_dutyBillAccountNo"></td>
            
        </tr>
        <tr><td><button type="button" class="btn btn-primary" id="new_custAdd">Save</button></td></tr>
       </table>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- jQuery (Required for Bootstrap 4) -->
<!-- <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script> -->

<!-- Bootstrap 4 JS -->
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script> -->

<script>
$(document).ready(function () {

    $("#new_cust").on("change",function(){
        alert("changed?");

        if ($(this).is(':checked')) {
                alert("New Form");
                $("#myModal").modal("show");
            }
        });

    $("#new_custAdd").on("click", function (e) {
    e.preventDefault();     // stop form submit
  //  e.stopPropagation();    // stop bubbling

    // DEBUG
    console.log("Modal save clicked");

    var formData = {
    modal_nickName: $("#modal_nickName").val(),
    modal_fullName: $("#modal_fullName").val(),
    modal_address1: $("#modal_address1").val(),
    modal_address2: $("#modal_address2").val(),
    modal_address3: $("#modal_address3").val(),
    modal_company: $("#modal_company").val(),
    modal_city : $("#modal_city").val(),
    modal_state : $("#modal_state").val(),
    modal_zip : $("#modal_zip").val(),
    modal_phoneNo : $("#modal_phoneNo").val(),
    modal_extensionNo : $("#modal_extensionNo").val(),
    modal_faxNo : $("#modal_faxNo").val(),
    modal_mobile : $("#modal_mobile").val(),
    modal_countryCode : $("#modal_countryCode").val(),
    modal_customsIdEin : $("#modal_customsIdEin").val(),
    modal_billAccountNo : $("#modal_billAccountNo").val(),
    modal_dutyBillAccountNo : $("#modal_dutyBillAccountNo").val()

};

     console.log(formData);

    $.ajax({
        url: "save_customer.php",
        type: "POST",
        //data: $("#newCustomerForm").serialize(),
        data:formData,
      //  dataType: "json",

        success: function (res) {
            console.log("Res " , res);
            console.log("Successfully Inserted!");
            document.activeElement.blur(); 
             // 1️⃣ Clear modal fields
            $("#myModal").find("input, textarea").val("");
            $("#myModal").find("select").prop("selectedIndex", 0);

            // 2️⃣ Hide modal
            $("#myModal").modal("hide");
          //  $("#myModal").modal("hide");
        },

        error: function (xhr, status, error) {
            console.log(error);
            alert("Something went wrong while saving customer"+ status + error);
        }
    });
});

    $("#customerId").on("change",function(){
       // alert("select working");
        var nickName = $("#customerId").val();
		
		alert(nickName);

        $.ajax({
                url:"get_cust_info.php",
                type: 'GET',
                data: { nickName: nickName }, // Send the customer ID to the server
                success: function(response) {
                    // Assuming the server returns the data in JSON format
                    var data = JSON.parse(response);
                    //console.log(response);
                    // Populate the fields with the customer info
                    $("#address").val(data.Address1);
					$("#address2").val(data.Address2);
					$("#address3").val(data.Address3);
                    $("#phone").val(data.PhoneNumber);
					 $("#company").val(data.Company);
                    
                },
                error: function() {
                    alert('An error occurred while fetching the customer data.');
                }
        })

    });
     $("#company").on("change",function(){
        //alert("select working");
        var company = $("#company").val();
        alert(company);
        $.ajax({
                url:"get_cust_info.php",
                type: 'GET',
                data: { company: company }, // Send the customer ID to the server
                success: function(response) {
                    // Assuming the server returns the data in JSON format
                    var data = JSON.parse(response);
                    console.log(response);
                    // Populate the fields with the customer info
                    $("#address").val(data.cust_address);
					$("#address2").val(data.cust_address2);
					$("#address3").val(data.cust_address3);
                    $("#phone").val(data.cust_contact);
                   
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

    $('#tabs a').on('shown.bs.tab', function (e) {
        var partialViewName = $(e.target).data("src");
        console.log("Switched to tab:", partialViewName);
    });

    $('#tabs').on('click', 'a', function (e) {
        e.preventDefault();
        $(this).tab('show');
    });

   $('#toolbar').on('click', '.action-button', function () {
        

       var iGrid = this;
       var agencyId = $(iGrid).data('rowid');
        var currTab = "Details";

        var targeted = $('#tabs a[data-src="' + currTab + '"]');
        targeted.tab('show');

        return false;
    });

    let hSl=2;
    //dynamic Row add 
    $("#addRow").click(function () {
        
        let newRow = 
               `<tr class="dynamicRow">
                <td><input type="hidden" class="form-control" name="hSl[]" value="${hSl}"></td>
                <td><input type="text" class="form-control" name="itemName[]"></td>
                <td><input type="text" class="form-control" name="itemDesc[]"></td>
                <td><input type="text" class="form-control" name="hsCode[]"></td>
                <td><input type="text" class="form-control" name="size[]"></td>
                <td><input type="text" class="form-control qty" name="qty[]" ></td>
                <td><input type="number" class="form-control unitPrice" name="unitPrice[]" ></td>
                <td><input type="number" class="form-control amount" name="amount[]" readonly></td>
                <td><button type="button" class="btn btn-danger btn-sm removeRow">Remove</button></td>
            </tr>`;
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
        $("#totalQty").val(totalQty);
        $("#totalAmount").val(totalAmount);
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
                        <input type="text" class="form-control poNo" name="poNo[]" id="poNo"></td>
                        <td><input type="text" class="form-control artNo" name="artNo[]" id="artNo" ></td>
                        <td><input type="text" class="form-control custArtNo" name="custArtNo[]" id="custArtNo"></td>
                        <td><input type="text" class="form-control last" name="last[]" id="last" ></td>
                        <td><input type="text" class="form-control leather1" name="leather1[]" id="leather1"></td>
                        <td><input type="number" class="form-control pSize" name="pSize[]" id="pSize"></td>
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
</form>


<?php
}
function sample_invoice_list(){
    include("admin/connection.php");
    $sqlList ="Select * from tbl_sample_invoice_head order by sl desc";
    $result = odbc_exec($conn_db,$sqlList);
?>
<div class="sidebar">
            <ul>
                <li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                <li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>		
                <button type="submit" id="submit" value="Save">
                    <li><a  id="save"><img alt="" src="images/save.png" title="Save"></a></li>
                </button>
                <li>
                    <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
                </li>
            </ul>
</div>

<div class="main-area">	
    <div class="container" >
        <h2 style="text-align: center;">Sample Invoice List</h2>
        <hr>
            <table class="table table-bordered table-striped">
                <thead>
                    <th>Customer Name</th>
                    <th>Invoice Number</th>
                    <th>AWB No</th>
                    <th>Toal Qty</th>
                    <th>Total Amount</th>
                    <th>Invoice Status</th>
                    <th>Action</th>
                    <th>Report</th>
                </thead>
                <tbody>
                    <?php
                    while(odbc_fetch_row($result)){
                        $custName = odbc_result($result,"cust_name");
                        $invoice_no = odbc_result($result,"invoice_no");
                        $totalQty = odbc_result($result,"totalQty");
                        $totalAmount = odbc_result($result,"totalAmount");
                        $invoice_status = odbc_result($result,"invoice_status");
                        $awbNo = odbc_result($result,"awbNo");
                    ?>
                    <tr>
                        <td><?php echo $custName; ?></td>
                        <td><?php echo $invoice_no; ?></td>
                        <td><?php echo $awbNo; ?></td>
                        <td><?php echo $totalQty; ?></td>
                        <td><?php echo $totalAmount; ?></td>
                        <td><?php if($invoice_status =="1"){
                            echo "Draft";
                        }else{
                            echo "Final";
                        } ?></td>
                        <td><button class="btn btn-secondary"><a href="home_ib.php?m=sample_invoice_edit_form&invoice_no=<?php echo $invoice_no ?>">Edit</a></button></td>

                        <td><?php echo "<a href='home_ib.php?Sample_invoice=print&invoice_no=" . $invoice_no . "' class='btn btn-link' target='__blank' ><i class='fa fa-print'></i>Invoice</a>" ?>
                        <?php echo "<a href='home_ib.php?Packing_invoice=print&invoice_no=" . $invoice_no . "' class='btn btn-link' target='__blank' ><i class='fa fa-print'></i>Packing Invoice</a>" ?></td>
                    </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
    </div>
</div>
<?php    
}
function Sample_invoice($invoice_no){

    include('admin/connection.php');

    $sql="SELECT tbl_sample_invoice_head.invoice_no, tbl_sample_invoice_head.cust_name, tbl_sample_invoice_head.cust_adress, tbl_sample_invoice_head.cust_contactNo,tbl_sample_invoice_head.vat_eori
    FROM   AFLDB.dbo.tbl_sample_invoice_head tbl_sample_invoice_head where  invoice_no=$invoice_no";

   // $title = getcwd().'\\bom_img\\';
   

    $filename='SampleInvoice';
    $daterange='Sample Invoice';

    invoicecrystalreport($filename,$sql,$invoice_no,$daterange);

    }

    function Sample_packing_invoice($invoice_no){

        include('admin/connection.php');
    
        $sql=" SELECT tbl_sample_invoice_head.invoice_no, tbl_sample_invoice_head.cust_name, tbl_sample_invoice_head.cust_adress, tbl_sample_invoice_head.cust_contactNo, tbl_sample_invoice_head.vat_eori
        FROM   AFLDB.dbo.tbl_sample_invoice_head tbl_sample_invoice_head
        where  invoice_no=$invoice_no";
    
       // $title = getcwd().'\\bom_img\\';
       
    
        $filename='PackingInvoice';
        $daterange='Packing Invoice';
    
        invoicecrystalreport($filename,$sql,$invoice_no,$daterange);
    
        }

    function invoicecrystalreport($filename, $query, $invoice_no, $daterange, $output_name=Null, $show="") {
        $date = date("Y-m-d h:i:sa");
        $b = $filename;
       // $username = $_SESSION['SESS_NAME'];
       $username ='Sajeeb';
       
        if($output_name==Null){
        $pdf_file = $b ;
        }else{
        $pdf_file = $output_name;
        }
    
        $t = $invoice_no;
    
        $companyName = "Apex Footwear Limited.";
        $address = "House # 6,Road # 137,Block#SE(D),Gulshan 1,Dhaka-1212.";
        $tel = "Tel. +88028820300/8828258" ;
       // $tel .="Email. marketing@apexfootwearltd.com";
    
        $my_report = "";
        $my_pdf = "";
        $my_report = getcwd() . "\\crystal\\" . $b . ".rpt"; //rpt source file
        $my_pdf = getcwd() . "\\temp_catalog\\" . $pdf_file . ".pdf"; // RPT export to pdf file
    
        $filename = "temp_catalog/" . $pdf_file . ".pdf";
        if (file_exists($filename)) {
            unlink($filename);
        }
        /*
          $OBJ="CrystalReports115.ObjectFactory.1";
          $ObjectFactory= new COM($OBJ) or die ("Error on load"); // call COM port
          $crapp = $ObjectFactory-> CreateObject("CrystalDesignRunTime.Application"); // create an instance for Crystal
          $creport = $crapp->OpenReport($my_report, 1); // call rpt report
         */
    
    
        $creport = new com("CrystalRuntime.Application.11") or die("cannot load cr com");
    
        $creport = $creport->OpenReport($my_report, 1);
    
        $DSNName = "odbc_afldb";
        $creport->DiscardSavedData;
        $creport->Database->Tables(1)->SetLogOnInfo($DSNName, "AFLDB", "sa", "admin@123");
    
        $Query = $query;
    
        $creport->EnableParameterPrompting = 0;
        $creport->SQLQueryString = $Query;
    
    
        $field = $creport->ParameterFields(1);
        $res = @$field->SetCurrentValue($invoice_no); //companyName //$tel
    
        // $field2 = $creport->ParameterFields(2);
        // $res = @$field2->SetCurrentValue($companyName); //address
    
        // $field3 = $creport->ParameterFields(3);
        // $res = @$field3->SetCurrentValue($address);
    
    
        // $field4 = $creport->ParameterFields(4);
        // $res = @$field4->SetCurrentValue($bank_name);
        
        //$field5 = $creport->ParameterFields(5);
      //  $res = @$field5->SetCurrentValue();
    
       // $field5 = $creport->ParameterFields(5);
      //  $res = @$field5->SetCurrentValue($username);
         // $res = @$field5->SetCurrentValue('abid');
    
        $creport->ReadRecords();
        $creport->ExportOptions->DiskFileName = $my_pdf; //export to pdf
        $creport->ExportOptions->PDFExportAllPages = true;
        $creport->ExportOptions->DestinationType = 1; // export to file
        $creport->ExportOptions->FormatType = 31; // PDF type
    //$o_CrReport->ExportOptions->FormatType = 31; // 31 = PDF, 36 = XLS, 14 = DOC
    
    
        $creport->Export(false);
        $creport = null;
        $crapp = null;
        $ObjectFactory = null;
    
    
        echo'
    <div class="alert alert-info"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong><i>Information </i></strong> It appears you do not have PDF support in this web browser.<a href="temp_catalog/' . $pdf_file . '.pdf" target="_blank">Click here to download the document.</a></div>
    ';
    if($show!=""){
        print "<embed src='temp_catalog/" . $pdf_file . ".pdf' height=600px width=100%>";
    }
    }
    
    
function sample_invoice_edit_form(){
    include('admin/connection.php');
    $user_id=$_SESSION['SESS_MEMBER_ID'];
    $invoice_no = $_REQUEST["invoice_no"];
    $query= "Select * from tbl_sample_invoice_head where invoice_no='$invoice_no'";
    $rs = odbc_exec($conn_db,$query);
   //echo $query;
    while(odbc_fetch_row($rs)){
        $sl = odbc_result($rs,"sl");
        $cust_name = odbc_result($rs,"cust_name");
		$cust_company = odbc_result($rs,"cust_company");
        $invoice_no = odbc_result($rs,"invoice_no");
        $totalQty = odbc_result($rs,"totalQty");
        $cust_contactNo = odbc_result($rs,"cust_contactNo");
        $cust_address = odbc_result($rs,"cust_adress");
		$cust_address2 = odbc_result($rs,"cust_address2");
		$cust_address3 = odbc_result($rs,"cust_address3");
        $vat_eori = odbc_result($rs,"vat_eori");
        $totalAmount = odbc_result($rs,"totalAmount");
        $awbNo = odbc_result($rs,"awbNo");
        $final_invoice = odbc_result($rs,"invoice_status");
        $checked = ($final_invoice == 2) ? 'checked' : '';
		$sentBy = odbc_result($rs,"sentBy");
        $parcel_category = odbc_result($rs,"parcel_category");
        $customer_category = odbc_result($rs,"customer_category");
        $parcel_type = odbc_result($rs,"parcel_type");
        $department = odbc_result($rs,"department");
        $sample_cat_status = odbc_result($rs,"sample_cat_status");
    }
?>


<!-- <div class="sidebar">
    <ul>
        <li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
        <li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>		
        <button type="submit" id="submit" value="Save">
            <li><a  id="save"><img alt="" src="images/save.png" title="Save"></a></li>
        </button>
        <li>
            <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
        </li>
    </ul>
</div> -->

<form action="edit_sample_invoiceData.php" method="POST">

<div class="sidebar">
            <ul>
                <li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                <li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>		
                <button type="submit" id="submit" value="Save">
                    <li><a  id="save"><img alt="" src="images/save.png" title="Save"></a></li>
                </button>
                <li>
                    <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
                </li>
            </ul>
</div>
    <div class="main-area">
        <div class="table-content">
            <div class="headerbar">
                <div style="padding:1px;">
                    <h4>Update Sample Invoice Form</h4>
                </div>
            </div>

            <input type="hidden" name="invoice_no" value="<?php echo $invoice_no; ?>">
            <input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />

            <div class="container-fluid mt-4">
                <div class="text-right">
                    <input type="checkbox" class="text-right" name="final_invoice" id="chkbox" value="1" <?php echo $checked; ?>>
                    <span>Final invoice?</span>
                </div>

                <div class="tab-content mt-4">
                    <div id="BASIC">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tr>
                                    <td>Parcel Category</td>
                                    <td>
                                        <select name="parcel_category">
                                            <option>Select Parcel Category</option>
                                            <option value="Supplier" <?php if ($parcel_category == 'Supplier') echo "SELECTED"; ?>>Supplier</option>
                                            <option value="Customer" <?php if ($parcel_category == 'Customer') echo "SELECTED"; ?>>Customer</option>
                                        </select>
                                    </td>

                                    <td>Customer</td>
                                    <td>
                                        <select name="customer" id="customerId">
                                            <option></option>
                                            <?php
                                            include('admin/connection.php');
                                            $sqlCustomer = "SELECT * FROM tbl_sample_cust_info ORDER BY nickName";
                                            $rs = odbc_exec($conn_db, $sqlCustomer);
                                            while (odbc_fetch_row($rs)) {
                                                $sl = odbc_result($rs, "sl");
                                                $fullName = odbc_result($rs, "FullName");
                                                $nickName = mb_strtoupper(odbc_result($rs, "NickName"));
                                                $selected = ($fullName == $cust_name) ? "selected" : "";
                                                echo '<option value="' . htmlspecialchars($fullName) . '" ' . $selected . '>' . $nickName . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </td>
                                    <td>Customer Category</td>
                                    <td>
                                        <select name="customer_category">
                                            <option>Customer Category</option>
                                            <option value="Ariat" <?php if ($customer_category == 'Ariat') echo "SELECTED"; ?>>Arita</option>
                                            <option value="MDL" <?php if ($customer_category == 'MDL') echo "SELECTED"; ?>>MDL</option>
                                        </select>
                                    </td>

                                    <td>Company</td>
                                    <td><input type="text" class="form-control" name="company" value="<?php echo $cust_company; ?>" id="company"></td>

                                    
                                </tr>

                                <tr>
                                    <td>Address</td>
                                    <td><input type="text" class="form-control" name="address" value="<?php echo $cust_address; ?>" id="address"></td>

                                    <td>Address 2</td>
                                    <td><input type="text" class="form-control" name="address2" value="<?php echo $cust_address2; ?>" id="address2"></td>

                                    <td>Address 3</td>
                                    <td><input type="text" class="form-control" name="address3" value="<?php echo $cust_address3; ?>" id="address3"></td>

                                    <td>Telephone</td>
                                    <td><input type="text" class="form-control" name="phone" value="<?php echo $cust_contactNo; ?>" id="phone"></td>

                                    
                                </tr>

                                <tr>
                                    <td>Parcel Type</td>
                                    <td>
                                        <select name="parcel_type">
                                            <option>Select Parcel Type</option>
                                            <option value="Sample Material Reference" <?php if ($parcel_type == 'Sample Material Reference') echo "SELECTED"; ?>>Sample Material Reference</option>
                                            <option value="Shoe Sample" <?php if ($parcel_type == 'Shoe Sample') echo "SELECTED"; ?>>Shoe Sample</option>
                                        </select>
                                    </td>

                                    <td>Department</td>
                                    <td>
                                        <select name="department">
                                            <option>Select Department</option>
                                            <option value="IB" <?php if ($department == 'IB') echo "SELECTED"; ?>>IB</option>
                                            <option value="DL" <?php if ($department == 'DL') echo "SELECTED"; ?>>DL</option>
                                            <option value="MRP" <?php if ($department == 'MRP') echo "SELECTED"; ?>>MRP</option>
                                        </select>
                                    </td>

                                    <td>Sample Category Status</td>
                                    <td>
                                        <select name="sample_cat_status" id="sample_cat_status" >
                                            <option value="" disable selected>Select Sample Category Status</option>
                                            <option value="Not Available" <?php if ($sample_cat_status == 'Not Available') echo "SELECTED"; ?>>Not Available</option>
                                            <option value="Available" <?php if ($sample_cat_status == 'Available') echo "SELECTED"; ?>>Available</option>
                                        </select>
                                    </td>

                                    <td>Sent By</td>
                                    <td>
                                        <select name="sentBy" id="sentBy">
                                            <option value="" disable selected>Select Sent By</option>
                                            <option value="DHL" <?php echo ($sentBy == "DHL") ? "selected" : ""; ?>>DHL</option>
                                            <option value="FEDEX" <?php echo ($sentBy == "FEDEX") ? "selected" : ""; ?>>FEDEX</option>
                                            <option value="UPS" <?php echo ($sentBy == "UPS") ? "selected" : ""; ?>>UPS</option>
                                            <option value="OCS" <?php echo ($sentBy == "OCS") ? "selected" : ""; ?>>OCS</option>
                                        </select>
                                    </td> 
                                </tr>

                                <tr>
                                    <td>Vat/EORI</td>
                                    <td>
                                        <input type="text" class="form-control" name="vat_eori" value="<?php echo $vat_eori; ?>" id="vat_eori">
                                    </td>
                                    <td>DHL/AWB NO</td>
                                    <td>
                                        <input type="text" class="form-control" name="awbNo" id="awbNo" value="<?php echo $awbNo; ?>">
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <!-- Invoice Items Table -->
                        <table class="table table-bordered" id="dynamicTable">
                            <thead class="thead-dark">
                                <tr>
                                    <th></th>
                                    <th>ITEM</th>
                                    <th>DESCRIPTION</th>
                                    <th>HS CODE</th>
                                    <th>SIZE</th>
                                    <th>QUANTITY(PCS/PRS)</th>
                                    <th>UNIT PRICE (USD)</th>
                                    <th>AMOUNT (USD)</th>
                                    <th><button type="button" class="btn btn-primary" id="addRow">Add Row</button></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $invoiceMain = "SELECT * FROM tbl_invoice_main_details WHERE invoice_no='$invoice_no'";
                                $res = odbc_exec($conn_db, $invoiceMain);
                                $row = 1;
                                while (odbc_fetch_row($res)) {
                                    $item = odbc_result($res, "item");
                                    $description = odbc_result($res, "description");
                                    $hscode = odbc_result($res, "hscode");
                                    $size = odbc_result($res, "size");
                                    $quantity = odbc_result($res, "quantity");
                                    $unitPrice = odbc_result($res, "unitPrice");
                                    $amount = odbc_result($res, "amount");
                                ?>
                                <tr id="dynamicRow">
                                    <td><input type="hidden" class="form-control" name="hSl[]" value="<?php echo $row; ?>"></td>
                                    <td><input type="text" class="form-control" name="itemName[]" value="<?php echo $item; ?>"></td>
                                    <td><input type="text" class="form-control" name="itemDesc[]" value="<?php echo $description; ?>"></td>
                                    <td><input type="text" class="form-control" name="hsCode[]" value="<?php echo $hscode; ?>"></td>
                                    <td><input type="text" class="form-control" name="size[]" value="<?php echo $size; ?>"></td>
                                    <td><input type="number" class="form-control qty" name="qty[]" value="<?php echo $quantity; ?>"></td>
                                    <td><input type="number" class="form-control unitPrice" name="unitPrice[]" value="<?php echo $unitPrice; ?>"></td>
                                    <td><input type="number" class="form-control amount" name="amount[]" value="<?php echo $amount; ?>" readonly></td>
                                    <td><button type="button" class="btn btn-danger btn-sm removeRow">Remove</button></td>
                                </tr>
                                <?php $row++; } ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3"><strong>Total Amount (USD):</strong></td>
                                    <td id="totalInWords"></td>
                                    <td colspan="2"><input type="text" id="totalQty" class="form-control" name="totalQty" value="<?php echo $totalQty; ?>" readonly></td>
                                    <td><input type="text" id="totalAmount" class="form-control" name="totalAmount" value="<?php echo $totalAmount; ?>" readonly></td>
                                </tr>
                            </tfoot>
                        </table>

                        <!-- Packing Data -->
                        <h2>Packing data</h2>
                        <table class="table table-bordered" id="dynamicPackingTable">
                            <thead class="thead-dark">
                                <tr>
                                    <th></th>
                                    <th>PO</th>
                                    <th>ARTNO</th>
                                    <th>CUSTOMER ART</th>
                                    <th>LAST</th>
                                    <th>LEATHER1</th>
                                    <th>SIZE</th>
                                    <th>QTY/PRS</th>
                                    <th><button type="button" class="btn btn-primary" id="addPackingRow">Add Row</button></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $packingData = "SELECT * FROM tbl_invoice_packing_details WHERE invoice_no='$invoice_no'";
                                $result = odbc_exec($conn_db, $packingData);
                                $i = 1;
                                while (odbc_fetch_row($result)) {
                                    $poNo = odbc_result($result, "po_no");
                                    $artNo = odbc_result($result, "art_no");
                                    $cust_art_no = odbc_result($result, "cust_art_no");
                                    $last = odbc_result($result, "last");
                                    $leather1 = odbc_result($result, "leather1");
                                    $psize = odbc_result($result, "psize");
                                    $pqty = odbc_result($result, "pqty");
                                ?>
                                <tr id="dynamicPackingRow">
                                    <td><input type="hidden" name="pSl[]" value="<?php echo $i; ?>"></td>
                                    <td><input type="text" class="form-control poNo" name="poNo[]" value="<?php echo $poNo; ?>"></td>
                                    <td><input type="text" class="form-control artNo" name="artNo[]" value="<?php echo $artNo; ?>"></td>
                                    <td><input type="text" class="form-control custArtNo" name="custArtNo[]" value="<?php echo $cust_art_no; ?>"></td>
                                    <td><input type="text" class="form-control last" name="last[]" value="<?php echo $last; ?>"></td>
                                    <td><input type="text" class="form-control leather1" name="leather1[]" value="<?php echo $leather1; ?>"></td>
                                    <td><input type="number" class="form-control pSize" name="pSize[]" value="<?php echo $psize; ?>"></td>
                                    <td><input type="number" class="form-control pQty" name="pQty[]" value="<?php echo $pqty; ?>"></td>
                                    <td><button type="button" class="btn btn-danger btn-sm removePackingRow">Remove</button></td>
                                </tr>
                                <?php $i++; } ?>
                            </tbody>
                        </table>
                    </div> <!-- Packing section -->
                </div> <!-- tab-content -->
            </div> <!-- container-fluid -->
        </div> <!-- table-content -->
    </div> <!-- main-area -->
                           
</form>
                            
<script>
$(document).ready(function () {
 
    $("#customerId").on("change",function(){
        //alert("select working");
        var nickName = $("#nickName").val();
        $.ajax({
                url:"get_cust_info.php",
                type: 'GET',
                data: { nickName: nickName }, // Send the customer ID to the server
                success: function(response) {
                    // Assuming the server returns the data in JSON format
                    var data = JSON.parse(response);
                    //console.log(response);
                    // Populate the fields with the customer info
                    $("#address").val(data.cust_address);
					$("#address2").val(data.cust_address2);
					$("#address3").val(data.cust_address3);
                    $("#phone").val(data.cust_contact);
                   
                },
                error: function() {
                    alert('An error occurred while fetching the customer data.');
                }
        })

    });

    $("#company").on("change",function(){
        //alert("select working");
        var company = $("#company").val();
        alert("compnay" + comapny);
        $.ajax({
                url:"get_cust_info.php",
                type: 'GET',
                data: { company: company }, // Send the customer ID to the server
                success: function(response) {
                    // Assuming the server returns the data in JSON format
                    var data = JSON.parse(response);
                    console.log(response);
                    // Populate the fields with the customer info
                    $("#address").val(data.cust_address);
					$("#address2").val(data.cust_address2);
					$("#address3").val(data.cust_address3);
                    $("#phone").val(data.cust_contact);
                   
                },
                error: function() {
                    alert('An error occurred while fetching the customer data.');
                }
        })

    });


    $("#chkbox").on("change", function(){
        if ($(this).is(":checked")) {
        $("#sample_cat_status").attr("required", true);
        $("#sentBy").attr("required", true);
    } else {
        $("#sample_cat_status").removeAttr("required");
        $("#sentBy").attr("required", true);
    }
    });
    $("#chkbox").on("click",function(){
        //alert("working");
        if (this.checked) {
      console.log (this.value = "2");  // Set value to 2 when checked
        } else {
            console.log (this.value = "1");  // Set value to 1 when unchecked
       }
    })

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

    $('#tabs a').on('shown.bs.tab', function (e) {
        var partialViewName = $(e.target).data("src");
        console.log("Switched to tab:", partialViewName);
    });

    $('#tabs').on('click', 'a', function (e) {
        e.preventDefault();
        $(this).tab('show');
    });

   $('#toolbar').on('click', '.action-button', function () {
        

       var iGrid = this;
       var agencyId = $(iGrid).data('rowid');
        var currTab = "Details";

        var targeted = $('#tabs a[data-src="' + currTab + '"]');
        targeted.tab('show');

        return false;
    });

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
        $("#totalQty").val(totalQty);
        $("#totalAmount").val(totalAmount);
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
                        <td><input type="number" class="form-control pQty" name="pQty[]" id="pQty" ></td>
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

<?php
}
?>


<td><input type="number" class="form-control qty" name="qty[]" ></td>

<td>
    <select name="uom">
        <option></option>
        <option value="PCS">PCS</option>
        <option value="PAIR">PAIR</option>

    </select>
</td>
