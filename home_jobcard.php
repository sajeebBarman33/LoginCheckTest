<?php
require_once('admin/auth.php');
include("classes/class.upload.php");
include('admin/connOracle.php');


?>

<!DOCTYPE html>
<script>
    var start = new Date();
</script>
<html class=" js flexbox canvas canvastext webgl no-touch geolocation postmessage websqldatabase indexeddb hashchange history draganddrop websockets rgba hsla multiplebgs backgroundsize borderimage borderradius boxshadow textshadow opacity cssanimations csscolumns cssgradients cssreflections csstransforms csstransforms3d csstransitions fontface generatedcontent video audio localstorage sessionstorage webworkers applicationcache svg inlinesvg smil svgclippaths" lang="en"><!--<![endif]--><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

        <meta charset="utf-8">

        <!-- Use the .htaccess and remove these lines to avoid edge case issues -->
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">

        <title>Apex Footwear Limited </title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width,initial-scale=1">
				<link href="plugins/jquery-ui/jquery-ui.min.css" rel="stylesheet">
        <link href="css/bootstrap.css" rel="stylesheet">	
        <link href="css/bootstrap-responsive.css" rel="stylesheet">
        <link href="font-awesome-4.1.0/css/font-awesome.min.css" rel="stylesheet" type="text/css">
        <link rel="stylesheet" href="css/build.css" rel="stylesheet" type="text/css">
        <link href="plugins/select2/select2.css" rel="stylesheet">

        <link href="plugins/datatable/jquery.dataTables.min.css" rel="stylesheet">
        <link href="plugins/datatable/buttons.dataTables.min.css" rel="stylesheet">


        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/notifIt.css">
        <link rel="stylesheet" href="css/tree_style.css">
        <script type="text/javascript" src="js/jquery.js"></script>
        <script type="text/javascript" src="js/bootstrap-typeahead.js"></script> 
        <script type="text/javascript" src="js/jquery.battatech.excelexport.js"></script> 
        <script type="text/javascript" src="plugins/select2/select2.min.js"></script>
        <script src="js/bootstrap.js"></script>




        <script type="text/javascript">

    $(function ()
    {
        $('.nav-tabs').tab();
        $('.tip').tooltip();
        $('#tabs').tab();
        $('#loading').fadeOut('slow');
    });

        </script>		
    </head>

    <?php

	include("admin/connection.php");
    include("include/function_common.php");
    include("include/function_jobcard_balance.php");
	
	include("include/function_jobcard.php");
	
	include("include/outsole_integration.php");

    include ("include/po_shop_order_integration.php");

   
    ?>


    <body height=100%>
        <nav class="navbar navbar-inverse">
            <div class="navbar-inner">
                <div class="container">
<?php
//include("include/menu.php");
include("include/menu_dynamic.php");
?>

                    <div id="top_menu_notification">
                    </div>

                    <ul class="nav pull-right">
                        <li class="dropdown">

                            <a data-toggle="dropdown" class="dropdown-toggle" href="#">Hi! <?php echo $_SESSION['SESS_NAME']; ?><b class="caret"></b></a>
                            <ul class="dropdown-menu">
                                <li><a href="admin/logout.php" >Log out</a></li>
                                <li><a href="home.php?m=<?php echo md5('change_pass') ?>">Change Password</a></li>

                            </ul>
                        </li>
                    </ul>

                </div>
            </div>
        </nav>

<?php
/* file source: function_order.php */
//order_search_for_bulk_release();
if (isset($_GET['CTS_print']) and $_GET['CTS_print'] = 'print' and isset($_GET['order'])) {
    CTS_print($_GET['order']);
}

$m = @$_GET["m"];

switch ($m) {
	
	
	case "jobcard_entry_form":
	jobcard_entry_form();
	break;
	
	case "jobcard_balance_form":
	jobcard_balance_form();
	break;
	
	case "generate_jobcard":
	generate_jobcard();
	break;
   
	case "generate_jobcard_Outsole":
	generate_jobcard_Outsole();
	break;
	
	case "generate_jobcard_Outsole_size":
	generate_jobcard_Outsole_size();
	break;
	
	case "generate_jobcard_insole":
	generate_jobcard_insole();
	break;
	
	
	case "generate_jobcard_cutting_balance":
	generate_jobcard_cutting_balance();
	break;
	
	// outsole integration
	
	
	case "outsole_entry_from":
	outsole_entry_from();
	break;
	
	
    case "home":
        dashboard();
        break;

        case "RM_PUSH_SHOP_MATERIAL_ALLOC":
            RM_PUSH_SHOP_MATERIAL_ALLOC();
        break;

        case "batch_wise_shop_order_material_download":
            batch_wise_shop_order_material_download();
        break;

        case "shop_order_material_upload":
            shop_order_material_upload();
            break;

        case "po_visibility_with_so":
            po_visibility_with_so();
        break;

        case "po_visibility_with_transit":
            po_visibility_with_transit();
            break;
        
    default:
        break;
}
?>



<?php
$sql = @$_POST["sql"];


switch ($sql) {
   case "outsole_entry_from_submit":
	outsole_entry_from_submit();
	outsole_entry_from();
   break;

   case "batch_wise_shop_order_material_download_submit":
    batch_wise_shop_order_material_download();
    batch_wise_shop_order_material_download_submit();
    break;

   
   case "RM_PUSH_SHOP_MATERIAL_ALLOC_SUBMIT":
    RM_PUSH_SHOP_MATERIAL_ALLOC();
    RM_PUSH_SHOP_MATERIAL_ALLOC_SUBMIT();
    
            
    case "shop_material_file_process":
       // shop_order_material_upload();
        shop_material_file_process();
    break;

    case "shop_material_insert":
        shop_material_insert();
        break;

        case "po_visibility_with_so_submit":
            po_visibility_with_so_submit();
        break;

        case "po_visibility_with_transit_submit":
            po_visibility_with_transit_submit();
            break;


    default:
        //	home();
        break;
}


// CTS_print(5432);
?>


        <div class="modal" id="input_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div id="input_modal_body">
            </div>
        </div>
        <div class="modal large fade" id="email_Modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div id="email_modal_body">
            </div>
        </div>

        <script defer="" src="js/devoops.js"></script>
        <script defer="" src="js/plugins.js"></script>
        <script defer="" src="js/script.js"></script>
       
	   <script src="js/bootstrap-datepicker.js"></script> 
	   
		
			
		<script src="plugins/jquery-ui/jquery-ui.min.js"></script>
		
        <script type="text/javascript" src="js/notifIt.js"></script>


		<script src="plugins/datatable/jquery.dataTables.min.js"></script>
		<script src="plugins/datatable/dataTables.buttons.min.js"></script>
		<script src="plugins/datatable/vfs_fonts.js"></script>
		<!-- <script src="plugins/datatable/pdfmake.min.js"></script> -->
		<script src="plugins/datatable/jszip.min.js"></script>
		<script src="plugins/datatable/buttons.html5.min.js"></script>
		<script src="plugins/datatable/buttons.print.min.js"></script>


		<script type="text/javascript">
			$(document).ready(function() {
		    $('#datatable-3').DataTable( {
		        dom: 'Bfrtip',
		        buttons: [
		            'excel'
		        ]
		    } );
		} );

		</script>



        <!--[if lt IE 7 ]>
                <script src="http://localhost/fusioninvoice/assets/default/js/dd_belatedpng.js"></script>
                <script type="text/javascript"> DD_belatedPNG.fix('img, .png_bg'); //fix any <img> or .png_bg background-images </script>
        <![endif]-->

        <!-- Prompt IE 6 users to install Chrome Frame. Remove this if you want to support IE 6.
                 chromium.org/developers/how-tos/chrome-frame-getting-started -->
        <!--[if lt IE 7 ]>
          <script src="//ajax.googleapis.com/ajax/libs/chrome-frame/1.0.3/CFInstall.min.js"></script>
          <script type="text/javascript">window.attachEvent('onload',function(){CFInstall.check({mode:'overlay'})})</script>
        <![endif]-->



        <script type="text/javascript" language="javascript" >

    $(document).ready(function () {
		
		
		
        var x = "";
        var y = "";

        function notify() {
            $.ajax({
                url: "include/fnc_notification.php",
                type: "get",
                data: {notify_menu: "notify_menu"},
                success: function (result) {
                    $('#top_menu_notification').html(result);

                    setTimeout(notify, 1000 * 60 * 15);

                }
            });
        }

        //setTimeout(notify, 500);
        setTimeout(notify, 7000);

        $('<audio id="chatAudio"><source src="sms.wav" type="audio/wav"></audio>').appendTo('body');

        $('body').on('click', '#read_all', function () {
            console.log("test");
            $.ajax({
                url: "include/fnc_notification.php",
                type: "get",
                data: {key: "read_all", status_change: "email_status_change"},
                beforeSend: function () {
                    $('#read_all').hide();
                    $('#read_all').html('<i class="fa fa-spinner fa-spin fa-2x text-center">Please wait ....</i>');
                    $('#read_all').fadeIn(1000);
                },
                success: function () {
                    console.log('process complete');
                    $('#read_all').html("Complete");
                    $('#myModal').modal('hide');

                    setTimeout(notify, 500); // call notify menu refresh
                }
            });
        });


        $('body').on('click', '#all_email_list', function () {
            console.log("test");
            $.ajax({
                url: "include/fnc_notification.php",
                type: "get",
                data: {all_email_list: "all_email_list"},
                beforeSend: function () {

                },
                success: function (result) {

                    $('#mail_list').html(result);

                    $('#myModal').modal('show');


                }
            });
        });


        $('body').on('click', '.email_details', function () {
            var notify_id = $(this).attr('id');
            read_status(notify_id);
            setTimeout(notify, 500); // call notify menu refresh
        });

        $('body').on('click', '.email_all', function () {
            var notify_id = $(this).attr('id');
            read_status(notify_id, 600);
            setTimeout(notify, 15 * 60 * 1000); // call notify menu refresh
            clearTimeout(notify);

        });
        $('body').on('click', '#all_mail_close', function () {

            setTimeout(notify, 10); // call notify menu refresh

        });

        $('body').on('click', '.e_read', function () {
            var status_id = $(this).attr('id');
            read_status(status_id);

            ($(this).closest("tr")).addClass("alert alert-danger");
            setTimeout(notify, 500); // call notify menu refresh
        });

        function read_status(status_id) {

            $.ajax({
                url: "include/fnc_notification.php",
                type: "get",
                data: {key: "details", email_id: status_id, status_change: "email_status_change"},
                beforeSend: function () {
                    $('#email_Modal').animate({scrollTop: '10'}, '100000');
                },
                success: function (result) {

                    $('#email_modal_body').html(result);

                    $('#email_Modal').modal({show: true});

                }

            });
            // setTimeout(notify, 500); // call notify menu refresh
        }



    });


    var tableToExcel = (function () {
        var uri = 'data:application/vnd.ms-excel;base64,'
                , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>'
                , base64 = function (s) {
                    return window.btoa(unescape(encodeURIComponent(s)))
                }
        , format = function (s, c) {
            return s.replace(/{(\w+)}/g, function (m, p) {
                return c[p];
            })
        }
        return function (table, name) {
            if (!table.nodeType)
                table = document.getElementById(table)
            var ctx = {worksheet: name || 'Worksheet', table: table.innerHTML}
            window.location.href = uri + base64(format(template, ctx))
        }
    })()
        </script>



    </body>

    <style>

        .dd-menu{
            max-height:400px;
            width:300px;
            overflow:hidden;
            overflow-y:auto;
            text-align:left;
        }

        /* 	.dd-menu li{
                        text-decoration: overline;
                } */

        .dd-menu .row-fluid{
            background-color:#4e4e4e;
        }

        a.dd-toggle{
            position: relative;
        }
        .dd-menu::-webkit-scrollbar{
            width:8px;
            background-color: #FFD777;

        }
        a.dd-toggle:: before{
            content:'';
            display: inline-block;
            border-left: 7px solid transparent;
            border-right: 7px solid transparent;
            border-bottom: 7px solid #CCC;
            border-bottom-color: rgba(0,0,0,0.2);
            position: absolute;
            bottom: -2px;
            right: 7px;
            display: none;
        }


        a.dd-toggle:: after{
            content:'';
            display: inline-block;
            border-left: 6px solid transparent;
            border-right: 6px solid transparent;
            border-bottom: 6px solid white;
            position: absolute;
            bottom: -2px;
            right: 8px;
            z-index: 1001;
            display: none;
        }

        .open > a.dd-toggle:: before,
        .open > a.dd-toggle:: after{
            display: block;
        }


        .dd-menu::-webkit-scrollbar-track {
            -webkit-box-show: inset 0 0 6px rgba(0,0,0,0.3);
            border-radius: 10px;
            background-color: #F5F6F7;
        }
        .dd-menu::-webkit-scrollbar-thumb {
            border-radius: 8px;
            -webkit-box-show: inset 0 0 6px rgba(0,0,0,0.5);
            background-color: #939393;

        } 



        .modal-content {
            position: relative;
            background-color: #fff;
            border: 1px solid #999;
            border: 1px solid rgba(0,0,0,0.2);
            border-radius: 6px;
            outline: 0;
            -webkit-box-shadow: 0 3px 9px rgba(0,0,0,0.5);
            box-shadow: 0 3px 9px rgba(0,0,0,0.5);
            background-clip: padding-box;
            width: 900px; /* SET THE WIDTH OF THE MODAL */
            margin: 50px 0 0 -150px; /* CHANGE MARGINS TO ACCOMMODATE THE NEW WIDTH */
        }


        .sticky {
            position: fixed;
            top: 75px;
        }
    </style>

</html>


<script>
    $(window).load(function () {

        var diff = (new Date() - start) / 1000;
        notif({type: "info",
            width: 200,
            height: 30,
            position: "bottom",
            autohide: 1,
            msg: "Page Loading Time :" + diff + "Sec",
            opacity: 30,
            multiline: 0,
            fade: 0,
            bgcolor: "gray",
            color: "",
            timeout: 3000,
            zindex: null,
            offset: 0,
            callback: null,
            clickable: false
        });
    });



$( ".datepicker" ).datepicker({ dateFormat: 'yy-mm-dd' });


    // Prevent the backspace key from navigating back.
    $(document).unbind('keydown').bind('keydown', function (event) {
        var doPrevent = false;
        if (event.keyCode === 8) {
            var d = event.srcElement || event.target;
            if ((d.tagName.toUpperCase() === 'INPUT' &&
                    (
                            d.type.toUpperCase() === 'TEXT' ||
                            d.type.toUpperCase() === 'PASSWORD' ||
                            d.type.toUpperCase() === 'FILE' ||
                            d.type.toUpperCase() === 'EMAIL' ||
                            d.type.toUpperCase() === 'SEARCH' ||
                            d.type.toUpperCase() === 'DATE')
                    ) ||
                    d.tagName.toUpperCase() === 'TEXTAREA') {
                doPrevent = d.readOnly || d.disabled;
            } else {
                doPrevent = true;
            }
        }

        if (doPrevent) {
            event.preventDefault();
        }
    });




</script>