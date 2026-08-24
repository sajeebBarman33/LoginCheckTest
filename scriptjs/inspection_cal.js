/*!
* View 	: Calendar Event Entry
* Author 	: M.S. Mojjammal Hoque
* Create	: 25-10-2016 
*/

$("document").ready(function () {

    $(".datepicker").datepicker({
        format: 'yyyy-mm-dd'
    });

    $(".ib_obs_status").on("change", function () {
        if ($(this).val() === 'NOT OK') {
            $(this).closest("tr").addClass("alert alert-danger");
        } else {
            $(this).closest("tr").removeClass("alert alert-danger");
        }
    });

    $("body").on("mouseover", ".day_cont", function () {
        var data = $(this).find(".day_content").html();

        $(this).popover();

        $("#cal_data").html(data);
    });
    $(".day_cont").mouseout(function () {
        $("#cal_data").html("");
    });

    $(".blank").parent("td").css("background-color", "#EEE");

    /**
     * Shop Order Details Search
     */
    $("body").on("click", "#shop_order_details", function () {
        var shop_order_no = $("#shop_order_no").val();
        if (shop_order_no != '') {

            shop_order_dtls();

        } else {
            alert("Enter a valid Shop Order No.");
        }
    });


    $("body").on("click", "#shop_order_search", function () {
        var shop_order_no = $("#shop_order_no").val();
        if (shop_order_no != '') {
            shop_order_dtls();
        } else {
            alert("Enter a valid Shop Order No.");
        }
    });

    function shop_order_dtls() {
        $("#check_area").removeClass("hidden");
        var shop_order_no = $("#shop_order_no").val();
        $.ajax({
            url: base_url + "inspection/inhouse/shop_order_details",
            type: "POST",
            data: {shop_order_no: shop_order_no},
            beforeSend: function () {
                $("#shop_order_dtls").html("<i class='fa fa-spinner fa-spin'></i> Loading");
            },
            dataType: "JSON",
            success: function (data) {
                var table = '<table class="table">';
                $.each(data, function (k, v) {
                    table += '<tr><td>Order ID<td><td>' + v["order_id"] + '</td></tr>';
                    table += '<tr><td>CUSTOMER<td><td>' + v["customer"] + '</td></tr>';
                    table += '<tr><td>PO<td><td>' + v["po"] + '</td></tr>';
                    table += '<tr><td>Last<td><td>' + v["last"] + '</td></tr>';
                    table += '<tr><td>Apex sales Part<td><td>' + v["apex_sales_part"] + '</td></tr>';
                    table += '<tr><td>Cust Item On<td><td>' + v["cust_item_no"] + '</td></tr>';
                    table += '<tr><td>Upper 1<td><td>' + v["upper_leather_1"] + '</td></tr>';
                    table += '<tr><td>Lining<td><td>' + v["lining"] + '</td></tr>';
                    table += '<tr><td>CD Date<td><td>' + v["cd_date"] + '</td></tr>';
                    table += '<tr><td>PD Date<td><td>' + v["pd_date"] + '</td></tr>';
                    table += '<tr><td>Order Qty<td><td>' + v["quantity"] + '</td></tr>';
                    table += '';
                    $("#order_id").val(v["order_id"]);
                    $("#aql_critical").val(v['critical']);
                    $("#aql_major").val(v['major']);
                    $("#aql_minor").val(v['minor']);
                    $("#insp_qty").val(v['InspQty']);
                });
                table += "</table>";

                $("#shop_order_dtls").html(table);

            }
        });
    }


    $("body").on("click", ".rdo_shop", function () {
        $(this).closest("tr").addClass("alert alert-success");

        var rdo = $(this).val();
        var shop_order_no = $("#shop_order_no").val(rdo);
        if (shop_order_no !== '') {
            shop_order_dtls();
            $("#customer_shop_order_list").modal('hide');
        }
    });


    /**
     * 
     * Multipule Shop order Select For calander inspaction
     */

    $("body").on("click", "#shop_orders_search", function () {//mojjammal
        $("#customer_shop_order_list").modal('show');
        //console.log('click lagche');
        var cust = $("#cust_code").val();
        var name = $("#cust_code option:selected").text();
        var date_type = $("#date_type option:selected").val();
		var date_from = $("#date_from").val();
        var date_to = $("#date_to").val();
		if (($("#date_from").val()) == '' || ($("#date_to").val()) == '') {
			alert("Insert Your Date Range.");
			$('#customer_shop_order_list').modal('hide');
		}
        //alert("test ajax");
		//console.log(cust);
        $.ajax({
            url: base_url + "inspection/insp_cale/cal_event_shop_oreder_list_multi_select",
            data: {cust_code: cust, date_type: date_type, date_from: date_from, date_to: date_to},
            beforeSend: function () {
                var load = '<h1 class="text-center"><i class="fa fa-spinner fa-spin fa-3x"></i></h1>';
                var btn = '<button id="check_complete" class="btn btn-primary pull-right">Selection Submit</button>';
                $("#cust_name").html(name + btn);
                $("#shop_order_list").html(load);

            },
            success: function (data) {
                $("#shop_order_list").html(data);
				 
            }, done:function(){
				$(".datepicker").datepicker();
			}
        });
    });
	
	$("body").on("click", ".chk_boxes", function () {//select all
		var chk = $(this).attr('checked')?true:false;
		$('.shop_check').attr('checked',chk);
    });
	
    $("body").on("click", "#check_complete", function () { //mojjammal
       
        var total=0;
            var tbl = '<table class="table table-bordered">';
                tbl+="<tr>";
                tbl+="<th>Insert Date</th><th>Order ID</th><th>Shop Order No</th><th>Cust PO No</th><th>Order Qty</th><th>Customer</th><th>Cust Code</th><th>Offer Qty</th><th>Offer Date <br><input type='text' name='date_ob' class='form-control input-small datepicker hob_date'></th><th>Offer End Date <br><input type='text' name='end_date' class='form-control input-small datepicker hdate_end'><br> <span class='set_all'>Apply All</span></th>";
                tbl+="</tr>";
			$("input[type='checkbox']:checked").each(
				function () {

					if($(this).val()!="Check_All"){

					tbl += '<tr>';
					
					tbl += '<td><input type="checkbox" name=checkSelect[] class="ccheck" value="'+ $(this).closest('tr').find('td.order_id').text() + '"></td>';
					
					tbl += '<td>' + $(this).closest('tr').find('td.order_id').text();
					tbl += '<input type="hidden" name=order_id[] value="'+ $(this).closest('tr').find('td.order_id').text() + '"></td>';
					
					tbl += '<td nowrap>' + $(this).closest('tr').find('td.shop_order_no').text();
					tbl += '<input type="hidden" name=shop_order_no[] value="' + $(this).closest('tr').find('td.shop_order_no').text() + '"></td>';
					
					tbl += '<td>' + $(this).closest('tr').find('td.cust_po_no').text();
					tbl += '<input type="hidden" name=cust_po_no[] value="' + $(this).closest('tr').find('td.cust_po_no').text() + '"></td>';
					
					tbl += '<td  class="text-right">' + $(this).closest('tr').find('td.totalqty').text();
					tbl += '<input type="hidden" name=totalqty[] value="' + $(this).closest('tr').find('td.totalqty').text() + '"></td>';
					
					tbl += '<td>' + $(this).closest('tr').find('td.cust_name').text();
					tbl += '<input type="hidden" name=cust_name[] value="' + $(this).closest('tr').find('td.cust_name').text() + '"></td>';
					
					tbl += '<td>' + $(this).closest('tr').find('td.cust_code').text();
					tbl += '<input type="hidden" name=cust_code[] value="' + $(this).closest('tr').find('td.cust_code').text() + '"></td>';
					
					tbl += '<td>';
					tbl += '<input type="text" name=ob_qty[] class="form-control input-small" value="' + $(this).closest('tr').find('td.totalqty').text() + '" required="required"></td>';
					
					tbl += '<td>';
					tbl += '<input type="text" name=ob_date[] class="form-control input-small datepicker ob_date" required="required"></td>';
					
					tbl += '<td>';
					tbl += '<input type="text" name=date_end[] class="form-control input-small datepicker date_end"></td>';
					
					tbl += '</tr>';
					total+=parseInt($(this).closest('tr').find('td.totalqty').text());
					}
				}
			);
        
                    /* tbl += '<tr>';
                    tbl += '<td colspan="3"> Total </td>';
                    tbl += '<td class="text-right">' + total + '</td>';
                    tbl += '</tr>'; */
                tbl+='</table>'; 
                 
                 $("#selected_shop_order").html(tbl);
                  $("#customer_shop_order_list").modal('hide');
                  $("#check_area").removeClass("hidden");
				  $(".datepicker").datepicker({
					  format:'yyyy-mm-dd'
				  });
				 

    });

	/**
	date set in all field
	**/
	$("body").on("click",".set_all",function(){
		var ob=$('.hob_date').val();
		var end=$(".hdate_end").val();
		$(".ccheck:checked").each(function() {
			$(this).closest("tr").find(".ob_date").val(ob);
			$(this).closest("tr").find(".date_end").val(end);
		});
		//$(".ob_date").val(ob);
		//$(".date_end").val(end);
	})
	
	
    /**
     *  Material Part 
     **/
    var m_row = 0;

    $("body").on("click", "#m_add", function () {

        if ($("#m_check_area").val() === "") {
            alert("Please Select Check Area..");
            return;
        }

        var result = "0";
        $(".mcl_area").each(function () {
            var chk_med = $(this).val();
            var chk_area = $("#m_check_area").val();
            if (chk_area === chk_med) {
                alert('Sorry!!!  "' + chk_area + '" already added into list...');
                result = "1";
                return;
            }
        });
        if (result === "1") {
            return;
        }

        var row;
        row = '<tr class="alert alert-success" id="row_' + m_row + '">';
        row += '<td>' + $("#m_check_area").val() + '<input name="m_check_area' + m_row + '" class="mcl_area" type="hidden" value="' + $("#m_check_area").val() + '"></td>';
        row += '<td>' + $("#m_critical").val() + '<input name="m_critical' + m_row + '" class="m_critical" type="hidden" value="' + $("#m_critical").val() + '"></td>';
        row += '<td>' + $("#m_major").val() + '<input name="m_major' + m_row + '" class="m_major" type="hidden" value="' + $("#m_major").val() + '"></td>';
        row += '<td>' + $("#m_minor").val() + '<input name="m_minor' + m_row + '" class="m_minor" type="hidden" value="' + $("#m_minor").val() + '"></td>';

        var clone = $("#m_input_file").clone();
        clone.attr('id', "");
        clone.attr('name', "m_input_file" + m_row);

        row += '<td id="file_' + m_row + '"><input type="file" name="m_input_file' + m_row + '"></td>';
        row += '<td><input type="hidden" name="m_sl[]" value="' + m_row + '"><span class="btn btn-mini m_del btn-danger" id="' + m_row + '"><i class="fa fa-trash"></i></span></td>';
        row += '</tr>';
        $("#Material table tbody").prepend(row);

        //$("#file_" + m_row).html(clone);
        m_clear();
        m_total();
        g_total();
        m_row++;
    });

    $("body").on("click", ".m_del", function () {
        var id = $(this).attr("id");
        $("#row_" + id).remove();
        m_total();
        w_total();
        g_total();
    });

    function m_clear() {
        $("#m_check_area").val("");
        $("#m_critical").val("0");
        $("#m_major").val("0");
        $("#m_minor").val("0");
        //$("#m_input_file").val("");
    }

    function m_total() {
        var t_cri = 0;
        var t_maj = 0;
        var t_min = 0;
        $(".m_critical").each(function (i, v) {
            console.log($(this).val());
            t_cri += parseInt($(this).val());
        });
        $(".m_major").each(function (i, v) {
            t_maj += parseInt($(this).val());
        });
        $(".m_minor").each(function (i, v) {
            t_min += parseInt($(this).val());
        });
        $("#t_m_critical").val(t_cri);
        $("#t_m_major").val(t_maj);
        $("#t_m_minor").val(t_min);

        $("#tmcr").html(t_cri);
        $("#tmmj").html(t_maj);
        $("#tmmn").html(t_min);

    }

    /*********Workmanship***********/

    $("body").on("click", "#w_add", function () {

        if ($("#w_check_area").val() === "") {
            alert("Please Select Check Area..");
            return;
        }

        var result = "0";
        $(".wcl_area").each(function () {
            var chk_med = $(this).val();
            var chk_area = $("#w_check_area").val();
            if (chk_area === chk_med) {
                alert('Sorry!!!  "' + chk_area + '" already added into list...');
                result = "1";
                return;
            }
        });
        if (result === "1") {
            return;
        }

        var row;
        row = '<tr class="alert alert-info" id="row_' + m_row + '">';
        row += '<td>' + $("#w_check_area").val() + '<input name="w_check_area' + m_row + '" class="wcl_area" type="hidden" value="' + $("#w_check_area").val() + '"></td>';
        row += '<td>' + $("#w_critical").val() + '<input name="w_critical' + m_row + '" class="w_critical" type="hidden" value="' + $("#w_critical").val() + '"></td>';
        row += '<td>' + $("#w_major").val() + '<input name="w_major' + m_row + '" class="w_major" type="hidden" value="' + $("#w_major").val() + '"></td>';
        row += '<td>' + $("#w_minor").val() + '<input name="w_minor' + m_row + '" class="w_minor" type="hidden" value="' + $("#w_minor").val() + '"></td>';

        var clone = $("#w_input_file").clone();
        clone.attr('id', "");
        clone.attr('name', "w_input_file" + m_row);

        row += '<td id="file_' + m_row + '"><input type="file" name="w_input_file' + m_row + '"></td>';

        row += '<td><input type="hidden" name="w_sl[]" value="' + m_row + '"><span class="btn btn-mini m_del btn-danger" id="' + m_row + '"><i class="fa fa-trash"></i></span></td>';
        row += '</tr>';
        $("#Workmanship table tbody").prepend(row);
        //$("#file_" + m_row).html(clone);
        w_clear();
        w_total();
        g_total();
        m_row++;
    });

    function w_clear() {
        $("#w_check_area").val("");
        $("#w_critical").val("0");
        $("#w_major").val("0");
        $("#w_minor").val("0");
        $("#w_input_file").val("");
    }

    function w_total() {
        var t_cri = 0;
        var t_maj = 0;
        var t_min = 0;
        $(".w_critical").each(function (i, v) {
            t_cri += parseInt($(this).val());
        });
        $(".w_major").each(function (i, v) {
            t_maj += parseInt($(this).val());
        });
        $(".w_minor").each(function (i, v) {
            t_min += parseInt($(this).val());
        });
        $("#t_w_critical").val(t_cri);
        $("#t_w_major").val(t_maj);
        $("#t_w_minor").val(t_min);

        $("#twcr").html(t_cri);
        $("#twmj").html(t_maj);
        $("#twmn").html(t_min);
    }

    function g_total() {
        var mc = parseInt($("#t_m_critical").val());
        var mmj = parseInt($("#t_m_major").val());
        var mmi = parseInt($("#t_m_minor").val());

        var gc = parseInt($("#t_w_critical").val());
        var gmj = parseInt($("#t_w_major").val());
        var gmi = parseInt($("#t_w_minor").val());

        $("#rslt_critical").val(mc + gc);
        $("#rslt_major").val(mmj + gmj);
        $("#rslt_minor").val(mmi + gmi);


    }
	
	$("#date_update_window_show").on("click",function(){
		$("#date_update_modal").modal("show");
		$(".modal").css("width: 758px;");
	});
	
	$('#select-all').click(function(event) {
	  if(this.checked) {
		  // Iterate each checkbox
		  $(':checkbox').each(function() {
			  this.checked = true;
		  });
	  } else {
		$(':checkbox').each(function() {
			  this.checked = false;
		  });
	  }
	});

        
});


