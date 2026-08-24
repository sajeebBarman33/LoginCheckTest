

<script type="text/javascript" src="<?php echo base_url(); ?>js/jquery.js"></script>
<script src="<?php echo base_url(); ?>js/bootstrap.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>js/user_defined_js.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>js/devoops.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>js/plugins.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>js/script.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>js/notifIt.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>plugins/jquery-ui/jquery-ui.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>js/bootstrap-datepicker.js"></script>


<?php foreach ($scripts_to_load as $script): ?>
    <script type='text/javascript' src = '<?php echo base_url(); ?>scriptjs/<?php echo $script; ?>'>
<?php endforeach; ?>


    < script type = "text/javascript" >
            $(function ()
            {
                $('.nav-tabs').tab();
                $('.tip').tooltip();
                $('#tabs').tab();
            });

</script>

<script type="text/javascript">
    $(document).ready(function () {
        $("#spinner").bind("ajaxSend", function () {
            $(this).show();
        }).bind("ajaxStop", function () {
            $(this).hide();
        }).bind("ajaxError", function () {
            $(this).hide();
        });

    });
</script>

</html>
