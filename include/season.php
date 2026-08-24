<?php

$included_files = get_included_files();

foreach ($included_files as $filename) {
	// echo "$filename\n";
}

if (isset($_POST['token']) && $_POST['token'] == 'so_code_check') {
	include '../admin/connection.php';
	$SO_CODE = $_POST["SO_CODE"];
	$sql = "SELECT ORDER_ID, SHOP_ORDER_NO, CUST_NAME, APEX_SALES_PART, LAST, CUST_ITEM_NO, CUST_PO_NO, TOTALQTY FROM tbl_order where SO_CODE='$SO_CODE'";
	$rs = odbc_exec($conn_db, $sql);

	ECHO odbc_result_all($rs, 'class="table table-bordered table-condensed"');

	exit;
}

if (isset($_POST['token']) && $_POST['token'] == 'season_get') {
	include '../admin/connection.php';

	$sql = "SELECT season+CONVERT(nvarchar(50),season_year) current_season FROM tbl_serial_manage";
	$rs = odbc_exec($conn_db, $sql);
	echo odbc_result($rs, "current_season");

	exit;
}

if (isset($_POST['token']) && $_POST['token'] == 'season_set') {
	include '../admin/connection.php';

	$s = $_POST['current_season'];
	$season = substr($s, 0, 2);
	$season_year = substr($s, 2, 2);

	$sql = "UPDATE tbl_serial_manage SET
	season='$season', season_year='$season_year'";
	$rs = odbc_exec($conn_db, $sql);

	exit;
}

if (isset($_POST['token']) && $_POST['token'] == 'article_group_check' && isset($_POST['article']) && isset($_POST['current_season'])) {
	include '../include/function_common.php';

	$s = $_POST['current_season'];
	$season = substr($s, 0, 2);
	$season_year = substr($s, 2, 2);

	$season_seq = "1";
	if ($season == "AW") {
		$season_seq = "2";
	}

	$season_as_number = $season_year . $season_seq;

	$apex_sales_part = trim($_POST['article']);
	$past = substr($apex_sales_part, 0, 6);

	$p = substr($apex_sales_part, 0, 1);
	$a = substr($apex_sales_part, 3, 6);

//$p."_".$a;//
	$past = substr($apex_sales_part, 0, 6);

	$past[1] = "_";

	//$past=substr($apex_sales_part,0,6);

	if ($apex_sales_part == "") {
		echo 'Please Entry Valid "Sales Part"';
		exit;
	}
	/* 	if(SeekRecord("tbl_article_last"," apex_sales_part='$apex_sales_part' AND season='$season' AND season_year='$season_year' ")==True){
			echo "GROUP 1";
		}elseif(SeekRecord("tbl_order o"," o.order_status=1 AND o.apex_sales_part<>'' AND o.apex_sales_part='$apex_sales_part'  AND (o.ord_season+CONVERT(nvarchar, o.ord_season_year)<>'$s' (o.ord_season<>'$season' AND o.ord_season_year<>'$season_year')")==True){
			echo "GROUP 3";
		}elseif(SeekRecord("tbl_order o"," o.order_status=1 AND o.apex_sales_part<>'' AND o.apex_sales_part like '$past%'  AND (o.ord_season<>'$season' AND o.ord_season_year<>'$season_year')")==True){
			echo "GROUP 2";
		} */

/*

abid 01-04-2019

if((SeekRecord("tbl_order o"," o.order_status=1 AND o.apex_sales_part<>'' AND o.apex_sales_part like '$past%'   AND (o.ord_season+CONVERT(nvarchar, o.ord_season_year)<>'$s')")==false)){
echo "GROUP 1";
}elseif(SeekRecord("tbl_order o"," o.order_status=1 AND o.apex_sales_part<>'' AND o.apex_sales_part='$apex_sales_part'  AND (o.ord_season+CONVERT(nvarchar, o.ord_season_year)<>'$s')")==True ){
echo "GROUP 3";
}elseif(SeekRecord("tbl_order o"," o.order_status=1 AND o.apex_sales_part<>'' AND o.apex_sales_part like '$past%'   AND (o.ord_season+CONVERT(nvarchar, o.ord_season_year)<>'$s')")==True || SeekRecord("tbl_article_last"," apex_sales_part='$apex_sales_part' AND (season+CONVERT(nvarchar, season_year)<>'$s')")==True){
echo "GROUP 2";
}
 */
/*
if(SeekRecord("tbl_article_last"," apex_sales_part='$apex_sales_part' AND season='$season' AND season_year='$season_year' ")==True){
echo "GROUP 1";

// if((SeekRecord("tbl_order o"," o.order_status=1 AND o.apex_sales_part<>'' AND o.apex_sales_part like '$past%'   // AND( cast((CONVERT(nvarchar, o.ord_season_year)+case when o.ord_season='AW' then '2' else '1' end) as int)<$season_as_number)")==false)){
//    echo "GROUP 1";

}elseif(SeekRecord("tbl_order o"," o.order_status=1 AND o.apex_sales_part<>'' AND o.apex_sales_part='$apex_sales_part'  AND( cast((CONVERT(nvarchar, o.ord_season_year)+case when o.ord_season='AW' then '2' else '1' end) as int)<$season_as_number)")==True ){
echo "GROUP 3";
}elseif(SeekRecord("tbl_order o"," o.order_status=1 AND o.apex_sales_part<>'' AND o.apex_sales_part like '$past%'   AND( cast((CONVERT(nvarchar, o.ord_season_year)+case when o.ord_season='AW' then '2' else '1' end) as int)<$season_as_number)")==True || SeekRecord("tbl_article_last"," apex_sales_part='$apex_sales_part'  AND( cast((CONVERT(nvarchar, season_year)+case when season='AW' then '2' else '1' end) as int)<$season_as_number)")==True){
echo "GROUP 2";
}
 */

/**block date: 16 11 2021 by abid **/

	// if(SeekRecord("tbl_order o"," o.order_status=1 AND o.apex_sales_part<>'' AND o.apex_sales_part='$apex_sales_part'  AND( cast((CONVERT(nvarchar, o.ord_season_year)+case when o.ord_season='AW' then '2' else '1' end) as int)<$season_as_number)")==True ){
	//   echo "GROUP 3";
	// }elseif(SeekRecord("tbl_order o"," o.order_status=1 AND o.apex_sales_part<>'' AND o.apex_sales_part like '$past%'   AND( cast((CONVERT(nvarchar, o.ord_season_year)+case when o.ord_season='AW' then '2' else '1' end) as int)<$season_as_number)")==True || SeekRecord("tbl_article_last"," apex_sales_part='$apex_sales_part'  AND( cast((CONVERT(nvarchar, season_year)+case when season='AW' then '2' else '1' end) as int)<$season_as_number)")==True){
	//   echo "GROUP 2";
	// }else{
	//    echo "GROUP 1";
	// }

	$last = ReturnFieldValue("tbl_article_last", " apex_sales_part='$apex_sales_part'", "last");

	if (SeekRecord("tbl_order o", " o.order_status=1 AND o.apex_sales_part<>'' AND o.apex_sales_part='$apex_sales_part'  AND( cast((CONVERT(nvarchar, o.ord_season_year)+case when o.ord_season='AW' then '2' else '1' end) as int)<$season_as_number)") == True) {
		echo "GROUP 3";
	} elseif (SeekRecord("tbl_order o", " o.order_status=1 AND o.apex_sales_part<>'' AND o.apex_sales_part like '$past%'   AND( cast((CONVERT(nvarchar, o.ord_season_year)+case when o.ord_season='AW' then '2' else '1' end) as int)<$season_as_number)") == True) {
		echo "GROUP 2";
	} else {
		echo "GROUP 1";
	}

	// if (SeekRecord("tbl_order o", " o.order_status=1 AND o.apex_sales_part<>'' AND o.apex_sales_part='$apex_sales_part'  AND( cast((CONVERT(nvarchar, o.ord_season_year)+case when o.ord_season='AW' then '2' else '1' end) as int)<$season_as_number)") == True) {
	// 	echo "GROUP 3";
	// } elseif ($last != "" && SeekRecord("tbl_order o", " o.order_status=1 AND o.apex_sales_part<>'' AND o.last='$last' AND( cast((CONVERT(nvarchar, o.ord_season_year)+case when o.ord_season='AW' then '2' else '1' end) as int)<$season_as_number)") == True) {
	// 	echo "GROUP 2";
	// } else {
	// 	echo "GROUP 1";
	// }

	exit;
}

?>



	<style>


#gadget-dock {
  background-color: #333;
  width: 50px;
  -moz-box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
-ms-box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
-o-box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
-webkit-box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);;
  -moz-border-radius: 2px 0 0 2px;
-ms-border-radius: 2px 0 0 2px;
-o-border-radius: 2px 0 0 2px;
-webkit-border-radius: 2px 0 0 2px;
border-radius: 2px 0 0 2px;;

  -moz-transition: right 0.15s ease-in-out;
-ms-transition: right 0.15s ease-in-out;
-o-transition: right 0.15s ease-in-out;
-webkit-transition: right 0.15s ease-in-out;
transition: right 0.15s ease-in-out;;

  position: fixed;
  right: -40px;
  top: 300px;
  z-index: 3000;
}


#gadget-dock:hover,

#gadget-dock.gadget-notifying,
#gadget-dock.gadget-opening {
  right: 0;
}

/* expand the hover area */
#gadget-dock:after {
  content: '';
  display: block;
  width: 90px;
  height: 110%;
  position: absolute;
  top: -5%;
  left: -40px;
  z-index: -100;
}

#gadget-dock.gadget-opening:after {
  display: none;
}

.gadget-item {
  position: relative;
  z-index: 1;
}

.gadget-selected {
  z-index: 0;
}

.gadget-item:empty {
  display: none;
}

.gadget-menu {
  cursor: pointer;
  background-color: #333;
  border-top: 1px solid #585858;
  text-align: center;
  z-index: 0;
}

.gadget-icons {
  width: 50px;
  height: 50px;
  line-height: 50px;
}

.gadget-menu .gadget-title {
  display: none;
}

.gadget-selected .gadget-menu {
  background-color: white;
  border-color: #ccc;
}

.gadget-item:first-child .gadget-menu {
  border-top: 1px solid transparent;
  -moz-border-radius: 2px 0 0 0;
-ms-border-radius: 2px 0 0 0;
-o-border-radius: 2px 0 0 0;
-webkit-border-radius: 2px 0 0 0;
border-radius: 2px 0 0 0;
}

.gadget-selected.gadget-item:first-child .gadget-menu {
  border-color: #ccc;
  -moz-border-radius: 0;
-ms-border-radius: 0;
-o-border-radius: 0;
-webkit-border-radius: 0;
border-radius: 0;
}

.gadget-item:last-child .gadget-menu {
  -moz-border-radius: 0 0 0 2px;
-ms-border-radius: 0 0 0 2px;
-o-border-radius: 0 0 0 2px;
-webkit-border-radius: 0 0 0 2px;
border-radius: 0 0 0 2px;
}

.gadget-selected.gadget-item:last-child .gadget-menu {
  -moz-border-radius: 0;
-ms-border-radius: 0;
-o-border-radius: 0;
-webkit-border-radius: 0;
border-radius: 0;
}

.gadget-icon, .gadget-icon-selected {
  display: inline-block;
  max-width: 30px;
  max-height: 30px;
  vertical-align: middle;
}

.gadget-icon-selected {
  display: none;
}

.gadget-selected .gadget-icon {
  display: none;
}

.gadget-selected .gadget-icon-selected {
  display: inline-block;
}




.gadget-container {
  background-color: white;
  -moz-box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
-ms-box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
-o-box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
-webkit-box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);;
  line-height: 1.4em;
  text-align: left;
  visibility: hidden;
  z-index: -1;
  margin-left: 100%;
  word-wrap: break-word;
  max-width: 700px;
}


.gadget-container {

  -moz-transition: right 0.15s ease-in-out, opacity 0.15s ease-in-out;
-ms-transition: right 0.15s ease-in-out, opacity 0.15s ease-in-out;
-o-transition: right 0.15s ease-in-out, opacity 0.15s ease-in-out;
-webkit-transition: right 0.15s ease-in-out, opacity 0.15s ease-in-out;
transition: right 0.15s ease-in-out, opacity 0.15s ease-in-out;;

  opacity: 0;
  position: absolute;
  top: 0;
  right: -100px;
}


.gadget-container:hover,
.gadget-item:hover .gadget-container,

.gadget-selected .gadget-container {
  visibility: visible;
  right: 49px;
  opacity: 1;
}

.gadget-selected .gadget-container {
  border: 1px solid #ccc;
  -moz-border-radius: 2px 0 0 2px;
-ms-border-radius: 2px 0 0 2px;
-o-border-radius: 2px 0 0 2px;
-webkit-border-radius: 2px 0 0 2px;
border-radius: 2px 0 0 2px;;
  cursor: auto;
  z-index: -100;
}

.gadget-selected.gadget-dock-overflow-bottom .gadget-container {
  position: fixed;
  bottom: 27px;
  top: auto;
}

.gadget-selected.gadget-dock-overflow-client-area .gadget-container {
  position: fixed;
  top: 0;
  bottom: 24px;
}


/* HACK: Because IE8 ignores max-width when "overflow-y: scroll" is set */
/* the scroll-bar is shown by the child element of .gadget-container.   */
.gadget {
  margin: 0;
  padding: 0;
  width: 100%;
  height: 100%;
  /* IE scroll-bar */
  scrollbar-arrow-color: white;
  scrollbar-track-color: white;
  scrollbar-face-color: #999;
  scrollbar-highlight-color: #999;
  scrollbar-shadow-color: #999;
  scrollbar-3dlight-color: white;
  scrollbar-darkshadow-color: white;
}
.gadget-selected.gadget-dock-overflow-client-area .gadget {
  overflow-y: scroll;
}

.gadget::-webkit-scrollbar {
  width: 14px;
}

.gadget::-webkit-scrollbar:hover {
  background-color: #f3f3f3;
}

.gadget::-webkit-scrollbar-thumb {
  border-width: 0 0 0 4px;
  border-color: #999;
  border-style: solid;
}

.gadget::-webkit-scrollbar-thumb:hover {
  border-width: 0 0 0 12px;
}

.gadget::-webkit-scrollbar-button {
  width: 14px;
  height: 16px;
}

.gadget::-webkit-scrollbar-corner {
  background-color: transparent;
}


.gadget-content {
  display: none;
  overflow: hidden;
  position: relative;
}

.gadget-selected .gadget-content {
  display: block;
}

.gadget-container .gadget-title {
  display: block;
  background-color: #333;
  color: white;
  display: block;
  font-size: 12px;
  padding: 1px 12px 0 16px;
  height: 50px;
  line-height: 50px;
  white-space: nowrap;
  text-overflow: ellipsis;
  overflow: hidden;
  position: relative;
}

.gadget-container .gadget-title:hover {
 /* text-decoration: underline; */
}

.gadget-selected .gadget-container .gadget-title {
  background-color: transparent;
  color: black;
  font-size: 16px;
  height: 40px;
}

.gadget-selected .gadget-container .gadget-title:hover {
  text-decoration: none;
}

.gadget-content {
  background-color: white;
}

.gadget-resize-detector {
  background-color: transparent;
  border-style: none;
  margin: 0;
  padding: 0;
  outline: 0;
  width: 0;
  height: 100%;
  position: absolute;
  right: 0;
  top: 0;
  z-index: -1;
}




.box {
  width: 40%;
  margin: 0 auto;
  background: rgba(255,255,255,0.2);
  padding: 35px;
  border: 2px solid #fff;
  border-radius: 20px/50px;
  background-clip: padding-box;
  text-align: center;
}


.overlay {
  position: fixed;
  top: 0;
  bottom: 0;
  left: 0;
  right: 0;
  background: rgba(0, 0, 0, 0.7);
  transition: opacity 500ms;
  visibility: hidden;
  opacity: 0;
}
.overlay:target {
  visibility: visible;
  opacity: 1;
}

.popup {
  margin: 70px auto;
  padding: 20px;
  background: #fff;
  border-radius: 5px;
  width: 30%;
  position: relative;
  transition: all 5s ease-in-out;
}

@media screen and (max-width: 700px){
  .box{
    width: 70%;
  }
  .popup{
    width: 70%;
  }
}




.gadget-container {
-moz-transition: left 0.15s ease-in-out 0s, opacity 0.15s ease-in-out 0s !important;
-webkit-transition: left 0.15s ease-in-out 0s, opacity 0.15s ease-in-out 0s !important;
-ms-transition: left 0.15s ease-in-out 0s, opacity 0.15s ease-in-out 0s !important;
-o-transition: left 0.15s ease-in-out 0s, opacity 0.15s ease-in-out 0s !important;
margin-right: 100% !important;
right: -100px !important;
left: 0px !important;

}
.gadget-container:hover, .gadget-item.ss:hover, .gadget-item:hover .gadget-container, .gadget-selected .gadget-container {
right: auto !important;
}
#gadget-dock:hover, #gadget-dock.gadget-notifying, #gadget-dock.gadget-opening{
left: 0px !important;
}
#gadget-dock {
-moz-transition: left 0.15s ease-in-out 0s;
-webkit-transition: left 0.15s ease-in-out 0s;
-ms-transition: left 0.15s ease-in-out 0s;
-o-transition: left 0.15s ease-in-out 0s;
left: -40px;
}
	</style>


	<div id="gadget-dock" class="">


      <div class="gadget-item" data-gadget-id="3">
        <div class="gadget-menu">
            <div class="gadget-icons" style="background-color:whitesmoke">
               <img class="gadget-icon" src="images/dashboard24x24.png">
                <img class="gadget-icon-selected" src="images/dashboard24x24.png">
            </div>
            <span class="gadget-title">Dashboard</span>
        </div>
        <div class="gadget-container">
            <div class="gadget">
                <span class="gadget-title">
                     <a  class="gadget-title" href="./dashboard">Dashboard</a>
                </span>
            </div>
        </div>
    </div>




		<div class="gadget-item" data-gadget-id="0">
			<div class="gadget-menu">
				<div class="gadget-icons">
					<img class="gadget-icon" src="images/season.png">
					<img class="gadget-icon-selected" src="images/season.png">
				</div>
				<span class="gadget-title">Season</span>
			</div>
			<div class="gadget-container">
				<div class="gadget">
					<span class="gadget-title">
					Current Season :
					<input type="text"  class="input-mini" style=" background-color:transparent; color:#fff; border:none; margin-top:8px;"  id="current_season" name="current_season">
					</span>
				</div>
			</div>
		</div>


		<div class="gadget-item" data-gadget-id="1">
			<div class="gadget-menu">
				<div class="gadget-icons">
					<img class="gadget-icon" src="images/article.png">
					<img class="gadget-icon-selected" src="images/article.png">

				</div>
				<!--<span class="gadget-title" id="article_group">Article Group</span>-->
			</div>
			<div class="gadget-container">
				<div class="gadget">
					<span class="gadget-title" id="article_group"><a >Article Group</a></span>
				</div>
			</div>
		</div>



<div class="gadget-item" data-gadget-id="socode">
      <div class="gadget-menu">
        <div class="gadget-icons">
          <img class="gadget-icon" src="images/search.png">
          <img class="gadget-icon-selected" src="images/search.png">

        </div>
        <!--<span class="gadget-title" id="article_group">Article Group</span>-->
      </div>
      <div class="gadget-container">
        <div class="gadget">
          <span class="gadget-title" id="so_code_decode"><a >SO Code Search</a></span>
        </div>
      </div>
    </div>

	</div>

	<div style="display:none" class=" box" id="art_group">
		<div class="modal-container">
      <div class="row-fluid">
        <div class="col-md-6">
            <h4>Current Season : <input type="text" class="form-control input-mini" id="sea" /></h4>
            Article : <input type="text" class="form-control input-medium" id="article_for_group_check">
            <br/>
            <!-- <button class="btn btn-default" id="art_chk"> Check</button> -->
            <h3 id="checking"></h3>
        </div>
        <div class="col-md-6">
            <img class="img-thumbnail" src="images/gallery.png" onerror="this.src='images/gallery.png';" style="max-height: 150px; width:auto;" id="article_photo"/>

        </div>
      </div>



		</div>
	</div>





  <div style="display:none" class=" box" id="so_code_form">
    <div class="modal-container">
      <div class="row-fluid">
        <div class="col-md-12">
            SO CODE : <input type="text" class="form-control input-medium" id="so_code_check">
            <br/>
            <!-- <button class="btn btn-default" id="art_chk"> Check</button> -->
            <div id="so_code_result">

            </div>


        </div>
      </div>

    </div>
  </div>

	<script>
	$(function(){


$("#so_code_decode").on("click",function(){

      $("#so_code_form").dialog({
                  modal:true,
                  width:  'auto',
                  height: 'auto',
                  title:  "SO CODE SEARCH",
                  position: ['left',90],
                  buttons:{
                            "search": function(){
                              //$( this ).dialog( "close" );
                              so_code_searching();
                            }
                          }

                });
      $("#so_code_check").focus();
    })



    function so_code_searching(){
        var SO_CODE=$("#so_code_check").val();
      $.ajax({
        url:"include/season.php",
        type:"POST",
        data:{token:"so_code_check",SO_CODE:SO_CODE},
        beforeSend:function(){
          $("#so_code_result").html('<i class="fa fa-spinner fa-spin"></i> Checking..');
        },
        success:function(result){
          $("#so_code_result").html(result);
         }
      })

    }








		$("#article_group").on("click",function(){

			$("#art_group").dialog({
									modal:true,
									width:	'auto',
									height: 'auto',
									title: 	"ARTICLE GROUP CHECK",
									position: ['center',100],
                  buttons:{
                            "Check": function(){
                              //$( this ).dialog( "close" );
                              article_group_checking();
                            }
                          }

								});
			$("#article_for_group_check").focus();
		})

		/*$("#art_chk").on("click",function(){

		})*/


    function article_group_checking(){
        var article=$("#article_for_group_check").val();
      var current_season=$("#sea").val();
      $.ajax({
        url:"include/season.php",
        type:"POST",
        data:{token:"article_group_check",article:article,current_season:current_season},
        beforeSend:function(){
          $("#checking").html('<i class="fa fa-spinner fa-spin"></i> Checking..');
        },
        success:function(result){
          $("#checking").html(result);

          $("#article_photo").attr('src','http://172.16.1.7/oms/article_image/'+article+'.jpg').fadeIn('slow');
          }
      })

    }

		current_season();

		function current_season(){
			$.ajax({
			type:"POST",
			url:"include/season.php",
			data:{token:"season_get"},
			success:function(result){
			  	$("#current_season").val(result);
				$("#sea").val(result);
			}
		});
		}

		$("#current_season").on('focus',function(){

		});

		$("body").on("change","#current_season",function(){
			var season=$(this).val();
			$("#sea").val(season);
			 $.ajax({
				type:"POST",
				url:"include/season.php",
				data:{token:"season_set",current_season:season},
				success:function(result){
					current_season();
				}
			});
		});


	});
	</script>