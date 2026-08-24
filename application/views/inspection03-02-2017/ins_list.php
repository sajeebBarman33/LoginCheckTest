
<div class="sidebar">
    <ul>
        <li><a href="home.php?m=home"><img alt="" src="<?php echo base_url(); ?>images/dashboard24x24.png" title="Dashboard"></a></li>
        <li><a href="home.php?m=im_search"><img alt="" src="<?php echo base_url(); ?>images/search.png" title="Search"></a></li>		
    </ul>
</div>

<div class="main-area">	
    <div class="table-content">
        <div class="headerbar">
            <div style="padding:1px;">
                <h4><?php echo str_replace("_", " ", strtoupper($control));?> INSPECTION LIST</h4>
            </div>
        </div>		
        
        <div class="row-fluid">
            <div class=" panel panel-primary">
                <div class=" padded table-responsive">

                    <table class="table table-datatable table-bordered table-condensed table-striped table-hover table-heading" id="datatable-1">
                        <thead>
                            <tr>
                                <th>Inspect ID</th>
                                <th>Shop Order No</th>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Customer PO</th>
                                <th>Article</th>
                                <th>Customer Article</th>
                                <th>Obs Qty</th>
                                <th>Inspection No</th>
                                <th>Result</th>
                                <th>Action</th>

                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($inline_inhouse as $list): ?>
                                <tr>
                                    <td><?php echo $list['insp_id']; ?></td>
                                    <td><?php echo $list['shop_order_no']; ?></td>
                                    <td><?php echo $list['order_id']; ?></td>
                                    <td><?php echo $list['cust_name']; ?></td>
                                    <td><?php echo $list['cust_po_no']; ?></td>
                                    <td><?php echo $list['apex_sales_part']; ?></td>
                                    <td><?php echo $list['cust_item_no']; ?></td>
                                    <td><?php echo $list['insp_qty']; ?></td>
                                    <td><?php echo $list['insp_no']; ?></td>
                                    <td><?php echo $list['insp_result']; ?></td>
                                    <td><a href="<?php echo base_url()."inspection/".$control;?>/insp_update_form/insp_id/<?php echo $list['insp_id']; ?>" class="btn btn-primary"><i class="fa fa-edit"></i></a></td>

                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                </div>

            </div>

        </div>

