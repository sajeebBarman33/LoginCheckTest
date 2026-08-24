<?php
include('admin/connection.php');
include("home.php");

//$purchase_order_no = $_POST['purchase_order_no'];
?>
<div class='for-group'>
    <form method="POST" action="ifsInboundSupplyChainReport.php">
    <div class="">
        <h1>INBOUND SUPPLY CHAIN REPORT</h1>
        </hr>
        <div>
            <div class="form-group">
                <label>SITE</labe>
                <select name="contract">
                    <ooption></option>
                    <option value='UNIT1'>UNIT1</option>
                    <option value='CDUNT'>CDUNT</option>
                    <option value='JTUNT'>JTUNT</option>
                    <option value='NOVA'>NOVA</option>
                    <option value='ATL2'>ATL2</option>
                </select>
            </div>
            <div class="form-group">
                <labe>SEASON</label>
                <input type="text" name="season" class="form-cotrol" id="season">
            </div>
            <div class="form-group">
                <labe>BRAND NAME</label>
                <input type="text" name="brand_name" class="form-cotrol" id="brand_name">
            </div>
            <div class="form-group">
                <labe>PROJECT NAME</label>
                <input type="text" name="project_name" class="form-cotrol" id="project_name">
            </div>
            <div class="form-group">
                <labe>PR date</label>
                <input type="date" name="pr_date_from" class="form-cotrol" id="pr_date_from">
                <input type="date" name="pr_date_to" class="form-cotrol" id="pr_date_to">
            </div>
            <div class="form-group">
                <labe>PURCHASE ORDER NO</label>
                <input type="text" name="purchase_order_no" class="form-cotrol" id="purchase_order_no">
            </div>

            <div class="form-group">
                <input type="submit"  name="Submit"/>
            </div>
            
            
        </div>

    </div>
</form>
</div>
<?php
?>