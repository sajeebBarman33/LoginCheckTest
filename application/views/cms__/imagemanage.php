

<div id="container">

    <div id="body">

        <div class="row">
            <div class="col-md-3">
                <h2>Image Upload</h2>
                <div class="panel panel-default">
                    <div class="panel-heading">

                    </div>
                    <div class="panel-body">
                        <form method="post" action="image_save" id="upload_file" enctype="multipart/form-data">
                            <label for="caption_title">Upload Path</label>
                            <select name="image_path" class="form-control">
                                <option value="img">Default</option>
                                <option value="gallery">Gallery</option>
                            </select>
                            <label for="image_group">Image Group </label>
                            <input type="text" name="image_group" id="image_group"  />

                            <label for="userfile">Image </label>

                            <input type="file" name="upload_image" id="upload_image"  />

                            <button type="submit" class="btn  form-control"  >submit</button>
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
                        <div class="row-fluid">

                            <?php foreach ($images as $img): ?>

                                <div class='col-md-3'>
                                    <a href='remove_image?path="<?php echo base_url() . $img['image_path']; ?>"&id=<?php echo $img['id']; ?>' title='Delete Image'>
                                            <i class='fa fa-times'></i>
                                    </a>
                                    <img class="thumbnail image-responsive" width="150px"  src="<?php echo base_url() . $img['image_path']; ?>" alt="Random image" />
                                </div>

                            <?php endforeach; ?>

                            <?php
//                            $files = glob("assets/gallery/*.*");
//
//                            for ($i = 1; $i < count($files); $i++) {
//                                $image = $files[$i];
//                                $supported_file = array('gif', 'jpg', 'jpeg', 'png');
//                                $ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
//                                if (in_array($ext, $supported_file)) {
//                                    // print base_url() . $image . "<br />";
//                                    echo '<div class="col-md-3">' . " <a href='remove_image?path=" . $image . "' title='Delete Image'><i class='fa fa-times'>x</i></a>" . '<img class="thumbnail image-responsive" width="150px"  src="' . base_url() . $image . '" alt="Random image" />' . "</div>";
//                                } else {
//                                    continue;
//                                }
//                            }
                            $files = glob("assets/img/*.*");

                            for ($i = 1; $i < count($files); $i++) {
                                $image = $files[$i];
                                $supported_file = array('gif', 'jpg', 'jpeg', 'png');
                                $ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
                                if (in_array($ext, $supported_file)) {
                                    //  print base_url() . $image . "<br />";
                                    echo '<div class="col-sm-3"><img class="thumbnail image-responsive" width="150px"src="' . base_url() . $image . '" alt="Random image" />' . "</div>";
                                } else {
                                    continue;
                                }
                            }
                            ?>
                        </div>
                    </div>
                    <div class="panel-footer">

                    </div>
                </div>

            </div>
        </div>



    </div>
    <p class="footer">Page rendered in <strong>{elapsed_time}</strong> seconds. </p>
</div>

