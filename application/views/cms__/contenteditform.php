<?php
$id = 0;
$content_title = "";
$content_desc = "";
$column_no = 0;
$menu_id = '';
foreach ($content as $cnt):
    $id = $cnt['id'];
    $content_title = $cnt['content_title'];
    $content_desc = $cnt['content_desc'];
    $valid=$cnt['valid'];
    $column_no = $cnt['column_no'];
    $menu_id = $cnt['menu_id'];
endforeach;
?>



<div id="container">

    <div id="body">

        <div class="row">

            <h2>Content Entry</h2>
            <div class="panel panel-default">
                <div class="panel-heading">
                    <!-- Button trigger modal -->
                    <button type="button" class="btn btn-primary btn-mini" data-toggle="modal" data-target="#myModal">
                        Image List
                    </button>

                    <!-- Modal -->
                    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    <h4 class="modal-title" id="myModalLabel">Modal title</h4>
                                </div>
                                <div class="modal-body" style=" height:300px; overflow-x: hidden;  ">
                                    <?php
                                    $files = glob("assets/img/*.*");

                                    for ($i = 1; $i < count($files); $i++) {

                                        $image = $files[$i];
                                        $supported_file = array(
                                            'gif',
                                            'jpg',
                                            'jpeg',
                                            'png'
                                        );

                                        $ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
                                        if (in_array($ext, $supported_file)) {
                                            print base_url() . $image . "<br />";
                                            echo '<img class="img_for_content" src="' . base_url() . $image . '" alt="Random image" style="height:100px"/>' . "<br /><br />";
                                        } else {
                                            continue;
                                        }
                                    }
                                    ?>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <form method="post" action="content_update" id="content_manage_form" enctype="multipart/form-data">

                    <div class="panel-body">
                        <input type="hidden" name="token" value="update" id="token"/>
                        <input type="hidden" name="id" value="<?php echo $id;?>" id="id"/>
                        <div class="row">
                            <div class="col-md-3">
                                <label for="parent_id">Menu</label>
                                <select name="menu_id" id="menu_id" class="form-control">
                                    <option value="0">Root</option>
                                    <?php
                                    foreach ($menus as $menu) {
                                        echo '<option value="' . $menu["id"] . '" '.($menu["id"]==$menu_id? "Selected":"") .'>' . $menu["title"] . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="column_no">No of Column</label>
                                <select name="column_no" id="column_no" class="form-control">
                                    <option value="1" <?php echo ($column_no==1? "Selected":"") ?> >One</option>
                                    <option value="2" <?php echo ($column_no==2? "Selected":"") ?>>Two</option>
                                    <option value="3" <?php echo ($column_no==3? "Selected":"") ?>>Three</option>
                                    <option value="4" <?php echo ($column_no==4? "Selected":"") ?>>Four</option>

                                </select>
                            </div>
                            <div class="col-md-2 col-md-offset-4">
                                <label for="column_no">Status</label>
                             <select name="valid" class="form-control">
                            <option value="1" <?php if($valid==1) echo "Selected";?>>Active</option>
                             <option value="0" <?php if($valid==0) echo "Selected";?>>Inactive</option>
                        </select>

                            </div>
                        </div>

                        <label for="content_title">Title</label>
                        <input type="text" name="content_title" id="content_title" class="form-control" value="<?php echo $content_title; ?> " />

                        <label for="Phone1">Content</label>
                        <textarea name="content_desc" id="phone1" class="form-control" >
                            <?php echo $content_desc; ?>         
                        </textarea>
                        
                       
                    </div>
                    <div class="panel-footer">
                        <button type="submit" class="btn btn-default"    >Update</button>

                    </div>
                </form>
            </div>
        </div>




    </div>
    <p class="footer">Page rendered in <strong>{elapsed_time}</strong> seconds. </p>


