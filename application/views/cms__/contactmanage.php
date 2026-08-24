

<div id="container">

    <div id="body">

        <div class="row">
            <div class="col-md-3">
                <h2>Contact Entry</h2>
                <div class="panel panel-default">
                    <div class="panel-heading">

                    </div>
                    <div class="panel-body">
                        <form method="post" id="contact_manage_form" enctype="multipart/form-data">
                            <input type="hidden" name="token" value="insert" id="token"/>
                            <input type="hidden" name="id" value="" id="id"/>

                            <label for="address">Address</label>
                            <input type="text" name="address" id="address" class="form-control" value="" />
                            <label for="Phone1">Phone</label>
                            <input type="text" name="phone1" id="phone1" class="form-control" value="" />
                            <label for="Phone2">Phone 2</label>
                            <input type="text" name="phone2" id="phone2" class="form-control" value="" />

                            <button type="button" class="btn btn-default  form-control"  id="contact_entry_submit"  >submit</button>
                        </form>
                    </div>
                    <div class="panel-footer">

                    </div>
                </div>

            </div>
            <div class="col-md-9">

                <h2>Files</h2>
                <div class="panel panel-default">
                    <div class="panel-heading">

                    </div>
                    <div class="panel-body">
                      
                        <table class="table">
                            <tr>
                                <th>Address</th>
                                <th>Phone 1</th>
                                <th>Phone 2</th>
                                <th>action</th>

                            </tr>
                            <?php
                            //  print_r($cont[0]);
                            foreach ($cont as $con) {
                                ?>
                                <tr>
                                    <td><input type="hidden" id="address_<?php echo $con['id']; ?>" value="<?php echo $con['address']; ?>"/><?php echo $con['address']; ?></td>
                                    <td><input type="hidden" id="phone1_<?php echo $con['id']; ?>" value="<?php echo $con['phone1']; ?>"/><?php echo $con['phone1']; ?></td>
                                    <td><input type="hidden" id="phone2_<?php echo $con['id']; ?>" value="<?php echo $con['phone2']; ?>"/><?php echo $con['phone2']; ?></td>
                                    <td><button class="btn btn-primary Edit" value="<?php echo $con['id']; ?>">Edit</button></td>
                                </tr>
                                <?php
                            }
                            ?>
                        </table>
                    </div>
                    <div class="panel-footer">

                    </div>
                </div>

            </div>
        </div>



    </div>
    <p class="footer">Page rendered in <strong>{elapsed_time}</strong> seconds. </p>
</div>

