

<div id="container">

    <div id="body">

        <div class="row">
            <div class="col-md-6">
                <h2>Image Upload</h2>
                <div class="panel panel-default">
                    <div class="panel-heading">

                    </div>
                    <div class="panel-body">
                        <form method="post" action="product_save" enctype="multipart/form-data">
                            <label >Product Category</label>
                            <input class="form-control" type="text" name="product_category"  />
                            <label for="Product_group">Product Title</label>
                            <input type="text" name="product_title"  class="form-control" />
                            <label for="userfile">Image </label>
                            <input type="file" name="upload_image"  accept="image/jpeg,image/png,image/jpg, image/gif" />
                            <label  >Product Description</label>
                            <textarea name="product_desc"  class="form-control"></textarea>
                            <button type="submit" class="btn btn-success"  >submit</button>
                        </form>
                    </div>
                    <div class="panel-footer">

                    </div>
                </div>

            </div>
            <div class="col-md-6">

                <h2>Files</h2>
                <div class="panel panel-default">
                    <div class="panel-heading">

                    </div>
                    <div class="panel-body">
                        <div class="row-fluid">

                            <?php foreach ($products as $product): ?>

                                <div class='col-md-3 thumbnail'>
                                    <h4>
                                        <?php echo $product['title']; ?>
                                    </h4>
                                    <img class="thumbnail image-responsive" width="150px"  src="<?php echo base_url() . $product['img_path']; ?>" alt="Random image" />

                                    <p>
                                        <?php echo substr($product['product_desc'], 0, 20); ?>
                                    </p>
                                    <p><a class="pro_dtl"  id="<?php echo $product['id']; ?>">>>></a></p>
                                </div>

                            <?php endforeach; ?>


                        </div>
                    </div>
                    <div class="panel-footer">

                    </div>
                </div>

            </div>
        </div>
        
        <!-- Trigger the modal with a button -->
<button type="button" class="btn btn-info btn-lg" data-toggle="modal" data-target="#myModal">Open Modal</button>

    </div>
    <p class="footer">Page rendered in <strong>{elapsed_time}</strong> seconds. </p>
</div>



