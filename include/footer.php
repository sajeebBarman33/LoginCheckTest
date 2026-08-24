        <div id="dialog-form" style="display:none">

            <div class="row form-group">
                <div class="col-sm-12" style=" vertical-align: middle;">
                    <div id="msg" class="text-center" style=" vertical-align: middle;"></div>
                    <select multiple id="selection" >
                    </select>
                </div>
            </div>
        </div>
<div id="search_val" class="hide">
</div>
<div class="modal" id="input_modal" tabindex="-1" role="dialog"
		aria-labelledby="myModalLabel" aria-hidden="true">
		<div id="input_modal_body"></div>
	</div>
	<div class="modal large fade" id="email_Modal" tabindex="-1"
		role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
		<div id="email_modal_body"></div>
	</div>

	<script defer="" src="js/devoops.js"></script>
	<script defer="" src="js/plugins.js"></script>
	<script defer="" src="js/script.js"></script>
	<script src="js/bootstrap-datepicker.js"></script>
	<script src="plugins/jquery-ui/jquery-ui.min.js"></script>
	<!-- <script src="plugins/datatables/datatables.min.js"></script> -->
	<script type="text/javascript" src="js/notifIt.js"></script>
    <script src="js/user_defined_js.js"></script>

	<!-- <script src="plugins/datatables/jszip.min.js"></script> -->

	<!-- <script src="https://code.jquery.com/jquery-3.5.1.js"></script> -->
			
		<script src="plugins/datatable/jquery.dataTables.min.js"></script>
		<script src="plugins/datatable/dataTables.buttons.min.js"></script>
		<script src="plugins/datatable/vfs_fonts.js"></script>
		<script src="plugins/datatable/pdfmake.min.js"></script>
		<script src="plugins/datatable/jszip.min.js"></script>
		<script src="plugins/datatable/buttons.html5.min.js"></script>
		<script src="plugins/datatable/buttons.print.min.js"></script>
	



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



	<script type="text/javascript" language="javascript">

$(document).ready(function() {
	var x="";
	var y="";
	
	function notify(){
		$.ajax({
				url:"include/fnc_notification.php",
				type:"get",
				data:{notify_menu:"notify_menu"},
				success: function(result){
					$('#top_menu_notification').html(result);
					
					setTimeout(notify, 1000 * 60 * 15);

				}
			});
	}
	
//setTimeout(notify, 500);
setTimeout(notify, 7000);
	
	$('<audio id="chatAudio"><source src="sms.wav" type="audio/wav"></audio>').appendTo('body');
	
	$('body').on('click', '#read_all', function() {
			console.log("test");
			$.ajax({
				url:"include/fnc_notification.php",
				type:"get",
				data:{key:"read_all", status_change:"email_status_change"},
				beforeSend:function(){
					$('#read_all').hide();
					$('#read_all').html('<i class="fa fa-spinner fa-spin fa-2x text-center">Please wait ....</i>');
					$('#read_all').fadeIn(1000);
				},
				success: function(){
					console.log('process complete');
					$('#read_all').html("Complete");
					  $('#myModal').modal('hide');	
					  
					  setTimeout(notify, 500); // call notify menu refresh
				}
			});
	});
	
	
$('body').on('click', '#all_email_list', function() {
			console.log("test");
			$.ajax({
				url:"include/fnc_notification.php",
				type:"get",
				data:{all_email_list:"all_email_list"},
				beforeSend:function(){
					
				},
				success: function(result){
						
					  $('#mail_list').html(result);
					  
					  $('#myModal').modal('show');	
					  
					 
				}
			});
	});
	
	
	$('body').on('click', '.email_details', function() {
		var notify_id=$(this).attr('id');
			read_status(notify_id);
		 setTimeout(notify, 500); // call notify menu refresh
	});
	
	$('body').on('click', '.email_all', function() {
		var notify_id=$(this).attr('id');
		read_status(notify_id,600);
		 setTimeout(notify, 15*60*1000); // call notify menu refresh
		 clearTimeout(notify);
		
	});
	$('body').on('click', '#all_mail_close', function() {

		 setTimeout(notify, 10); // call notify menu refresh
		
	});
	
	$('body').on('click', '.e_read', function() {
		var status_id=$(this).attr('id');
		read_status(status_id);
		
				 ($(this).closest("tr")).addClass("alert alert-danger");
		 setTimeout(notify, 500); // call notify menu refresh
	});
	
	function read_status(status_id){
		
			$.ajax({
				url:"include/fnc_notification.php",
				type:"get",
				data:{key:"details", email_id:status_id, status_change:"email_status_change"},
				beforeSend:function(){
					$('#email_Modal').animate({scrollTop: '10'},'100000');
						},
				success: function(result){

					$('#email_modal_body').html(result);
					
					$('#email_Modal').modal({show:true});
					
				}
				
			});
			// setTimeout(notify, 500); // call notify menu refresh
	}
	

	
});
		

	var tableToExcel = (function() {
  var uri = 'data:application/vnd.ms-excel;base64,'
    , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>'
    , base64 = function(s) { return window.btoa(unescape(encodeURIComponent(s))) }
    , format = function(s, c) { return s.replace(/{(\w+)}/g, function(m, p) { return c[p]; }) }
  return function(table, name) {
    if (!table.nodeType) table = document.getElementById(table)
    var ctx = {worksheet: name || 'Worksheet', table: table.innerHTML}
    window.location.href = uri + base64(format(template, ctx))
  }
})()	
</script>



</body>

<style>
.dd-menu {
	max-height: 400px;
	width: 300px;
	overflow: hidden;
	overflow-y: auto;
	text-align: left;
}

/* 	.dd-menu li{
		text-decoration: overline;
	} */
.dd-menu .row-fluid {
	background-color: #4e4e4e;
}

a.dd-toggle {
	position: relative;
}

.dd-menu::-webkit-scrollbar {
	width: 8px;
	background-color: #FFD777;
}

a.dd-toggle:: before {
	content: '';
	display: inline-block;
	border-left: 7px solid transparent;
	border-right: 7px solid transparent;
	border-bottom: 7px solid #CCC;
	border-bottom-color: rgba(0, 0, 0, 0.2);
	position: absolute;
	bottom: -2px;
	right: 7px;
	display: none;
}

a.dd-toggle:: after {
	content: '';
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

.open>a.dd-toggle:: before, .open>a.dd-toggle:: after {
	display: block;
}

.dd-menu::-webkit-scrollbar-track {
	-webkit-box-show: inset 0 0 6px rgba(0, 0, 0, 0.3);
	border-radius: 10px;
	background-color: #F5F6F7;
}

.dd-menu::-webkit-scrollbar-thumb {
	border-radius: 8px;
	-webkit-box-show: inset 0 0 6px rgba(0, 0, 0, 0.5);
	background-color: #939393;
}

.modal-content {
	position: relative;
	background-color: #fff;
	border: 1px solid #999;
	border: 1px solid rgba(0, 0, 0, 0.2);
	border-radius: 6px;
	outline: 0;
	-webkit-box-shadow: 0 3px 9px rgba(0, 0, 0, 0.5);
	box-shadow: 0 3px 9px rgba(0, 0, 0, 0.5);
	background-clip: padding-box;
	width: 900px; /* SET THE WIDTH OF THE MODAL */
	margin: 50px 0 0 -150px;
	/* CHANGE MARGINS TO ACCOMMODATE THE NEW WIDTH */
}

.sticky {
	position: fixed;
	top: 75px;
}
</style>


</html>

<script>






$(window).load(function() {

	var elem = document.body; // Make the body go full screen.
	
	//requestFullScreen(elem);
	
var diff=(new Date() - start)/1000;
	 notif({ type: "info",
			width: 200,
			height: 30,
			position: "bottom",
			autohide: 1,
			msg: "Page Loading Time :"+diff + "Sec",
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
                 d.type.toUpperCase() === 'DATE' )
             ) || 
             d.tagName.toUpperCase() === 'TEXTAREA') {
            doPrevent = d.readOnly || d.disabled;
        }
        else {
            doPrevent = true;
        }
    }

    if (doPrevent) {
        event.preventDefault();
    }
});




</script>

<script type="text/javascript">
// Run Datables plugin and create 3 variants of settings
function AllTables(){
	TestTable1();
	TestTable2();
	//TestTable3();
	TestTable4();
//	LoadSelect2Script(MakeSelect2);
}
$(document).ready(function() {
	// Load Datatables and run plugin on tables 
	//LoadDataTablesScripts(AllTables);
	// Add Drag-n-Drop feature
	//WinMove();


	
});


$(document).ready(function() {
    $('#datatable-3').DataTable( {
        dom: 'Bfrtip',
        buttons: [
            'excel'
        ]
    } );
} );
</script>	