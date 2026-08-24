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
    </div>
</div>
