

<div id="container">

    <div id="body">

        <div class="row">
            <div class="col-md-6">
                
            <h2>Content Entry</h2>
            <div class="panel panel-default">
                <div class="panel-heading">
                    <!-- Button trigger modal -->
                    <button type="button" class="btn btn-primary btn-mini" data-toggle="modal" data-target="#myModal">
                        Image List for Link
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
                                            echo '<img class="img_for_content" src="' . base_url() . $image . '" alt="Random image" />' . "<br /><br />";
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

                <form id="my_form" action="image_upload" target="form_target" method="post" enctype="multipart/form-data" style="width:0px;height:0;overflow:hidden">
                    <input name="image" type="file" onchange="$('#my_form').submit();this.value = '';">
                </form>


                <form method="post" action="content_insert" id="content_manage_form" enctype="multipart/form-data">

                    <div class="panel-body">
                        <input type="hidden" name="token" value="insert" id="token"/>
                        <input type="hidden" name="id" value="" id="id"/>
                        <div class="row">
                            <div class="col-md-3">
                                <label for="parent_id">Menu</label>
                                <select name="menu_id" id="menu_id" class="form-control">
                                    <option value="0">Root</option>
                                    <?php
                                    foreach ($menus as $menu) {
                                        echo '<option value=' . $menu["id"] . '>' . $menu["title"] . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="column_no">No of Column</label>
                                <select name="column_no" id="column_no" class="form-control">
                                    <option value="1">One</option>
                                    <option value="2">Two</option>
                                    <option value="3">Three</option>
                                    <option value="4">Four</option>

                                </select>
                            </div>
                        </div>

                        <label for="content_title">Title</label>
                        <input type="text" name="content_title" id="content_title" class="form-control" value="" />

                        <label for="Phone1">Content</label>
                        <textarea name="content_desc" id="phone1" class="form-control" >         
                        </textarea>

                    </div>
                    <div class="panel-footer">
                        <button type="submit" class="btn btn-default"    >Save</button>

                    </div>
                </form>
            </div>
        </div>

            <div class="col-md-6">
            

            <h2>All Content</h2>
            <div class="panel panel-default">
                <div class="panel-heading">

                </div>
                <div class="panel-body" id="content_list">
                    
                </div>
            </div>
        </div>

    </div>



</div>
<p class="footer">Page rendered in <strong>{elapsed_time}</strong> seconds. </p>


