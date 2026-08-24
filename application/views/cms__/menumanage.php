

<div id="container">

    <div id="body">

        <div class="row">
            <div class="col-md-3">
                <h2>Menu Manage</h2>
                <div class="panel panel-default">
                    <div class="panel-heading">

                    </div>
                    <form method="post" id="menu_manage_form" enctype="multipart/form-data">
                        <input type="hidden" name="id" id="id" >

                        <div class="panel-body">
                            <label for="title">Title</label>
                            <input type="text" name="title" id="title" class="form-control" value="" />
                            <label for="url">URL</label>
                            <input type="text" name="url" id="url" class="form-control" value="" />

                            <label for="parent_id">Parent ID</label>
                            <select name="parent_id" id="parent_id" class="form-control">
                                <option value="0">Root</option>
                                <?php
                                foreach ($menus as $menu) {
                                    echo '<option value=' . $menu["id"] . '>' . $menu["title"] . '</option>';
                                }
                                ?>
                            </select>
                            <label for="url">Sequence</label>
                            <input type="number" name="sequence" id="sequence" class="form-control" value="0" />

                            <label for="show_menu">Show Me </label>
                            <select name="show_menu" id="show_menu" class="form-control">
                                <option value="1">Show</option>
                                <option value="0">Hide</option>

                            </select>

                        </div>
                        <div class="panel-footer">
                            <input type='hidden' name='submit' id='menu_sub_state' value='Save'>
                            <input type="button" class="btn btn-primary btn-mini " id="menu_entry_submit" value='Save' >

                        </div>
                    </form>
                </div>

            </div>
            <div class="col-md-9">

                <h2>Menus</h2>
                <div class="panel panel-default">
                    <div class="panel-heading">
                    </div>
                    <div class="panel-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>URL</th>
                                    <th>Parent</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                foreach ($menus as $menu) {
                                    echo '<tr>'
                                    . '<td id="id_' . $menu["id"] . '">' . $menu["id"] . '</td>'
                                    . '<td id="title_' . $menu["id"] . '">' . $menu["title"] . '</td>'
                                    . '<td id="url_' . $menu["id"] . '">' . $menu["url"] . '</td>'
                                    . '<td id="parent_id_' . $menu["id"] . '">' . $menu["parent_id"] . '</td>'
                                    . '<td id="sequence_' . $menu["id"] . '">' . $menu["sequence"] . '</td>'
                                    . '<td id="show_menu_' . $menu["id"] . '">' . $menu["show_menu"] . '</td>'
                                    . '<td><a id="' . $menu["id"] . '" href="#" class="menu_edit btn btn-success">Edit</a></td>'
                                    . '</tr>';
                                }
                                ?>
                            </tbody>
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
<!--
<div class="modal fade" id="menu_edit" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" id="menu_manage_update_form" enctype="multipart/form-data">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">Menu Edit Form</h4>
                </div>
                <div class="modal-body">

                    <label for="title">Title</label>
                    <input type="text" name="title" id="title" class="form-control" value="" />
                    <label for="url">URL</label>
                    <input type="text" name="url" id="url" class="form-control" value="" />

                    <label for="parent_id">Parent ID</label>
                    <select name="parent_id" id="parent_id" class="form-control">
                        <option value="0">Root</option>
<?php
foreach ($menus as $menu) {
    echo '<option value=' . $menu["id"] . '>' . $menu["title"] . '</option>';
}
?>
                    </select>
                    <label for="url">Sequence</label>
                    <input type="number" name="sequence" id="sequence" class="form-control" value="0" />

                    <label for="show_menu">Show Me </label>
                    <select name="show_menu" id="show_menu" class="form-control">
                        <option value="1">Show</option>
                        <option value="0">Hide</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary "  id="menu_entry_submit"  >submit</button>
                </div>
            </form>
        </div>
    </div>
-->
