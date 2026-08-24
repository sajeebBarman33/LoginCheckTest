/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

$("document")
		.ready(
				function() {

					$(".datepicker").datepicker({
						format : 'yyyy-mm-dd'
					});

					var total = 0;
					var not_ok = 0;
					$(".ib_obs_status").on(
							"change",
							function() {

								if ($(this).val() === 'NOT OK') {
									$(this).closest(".panel").addClass(
											"panel-danger");
									$(this).closest(".panel").removeClass(
											" panel-success");
								} else {
									$(this).closest(".panel").addClass(
											"panel-success");
									$(this).closest(".panel").removeClass(
											" panel-danger");
								}

								not_ok_count();
							});

					function not_ok_count() {

						total = 0;
						not_ok = 0;
						$(".ib_obs_status").each(function() {
							var val = $(this).val();
							if (val == 'NOT OK')
								not_ok++;
							total++;
						})
						var x = '<span class="badge">'
								+ not_ok
								+ ' </span><strong> "NOT OK" </strong>Out of <span class="badge">'
								+ total + '</span>';

						$("#not_ok_status").html(x);
					}

					$("body").on("mouseover", ".day_cont", function() {
						var data = $(this).find(".day_content").html();
						$(this).popover();
						$("#cal_data").html(data);
					});
					$(".day_cont").mouseout(function() {
						$("#cal_data").html("");
					});

					$(".blank").parent("td").css("background-color", "#EEE");

					// Shop Order Details Search //
					$("body").on("click", "#shop_order_details", function() {
						var shop_order_no = $("#shop_order_no").val();
						if (shop_order_no != '') {
							shop_order_dtls();
						} else {
							alert("Enter a valid Shop Order No.");
						}
					});

					$("body").on("click", "#shop_order_search", function() {
						var shop_order_no = $("#shop_order_no").val();
						if (shop_order_no != '') {
							shop_order_dtls();
						} else {
							alert("Enter a valid Shop Order No.");
						}
					});

					function shop_order_dtls() { // mojjammal
						$("#check_area").removeClass("hidden");
						var shop_order_no = $("#shop_order_no").val();
						shop_order_cust_dtls();
						$
								.ajax({
									url : base_url
											+ "inspection/inhouse/shop_order_details",
									type : "POST",
									data : {
										shop_order_no : shop_order_no
									},
									beforeSend : function() {
										$("#shop_order_dtls")
												.html(
														"<i class='fa fa-spinner fa-spin'></i> Loading");
									},
									dataType : "JSON",
									success : function(data) {
										console.log(data);
										
										var table = '<table class="table">';
										$
												.each(
														data,
														function(k, v) {
															table += '<tr><td>Order ID<td><td>'
																	+ v["order_id"]
																	+ '</td></tr>';
															table += '<tr><td>CUSTOMER<td><td>'
																	+ v["customer"]
																	+ '</td></tr>';
															table += '<tr><td>PO<td><td>'
																	+ v["po"]
																	+ '</td></tr>';
															table += '<tr><td>Last<td><td>'
																	+ v["last"]
																	+ '</td></tr>';
															table += '<tr><td>Apex sales Part<td><td>'
																	+ v["apex_sales_part"]
																	+ '</td></tr>';
															table += '<tr><td>Cust Item On<td><td>'
																	+ v["cust_item_no"]
																	+ '</td></tr>';
															table += '<tr><td>Upper 1<td><td>'
																	+ v["upper_leather_1"]
																	+ '</td></tr>';
															table += '<tr><td>Lining<td><td>'
																	+ v["lining"]
																	+ '</td></tr>';
															table += '<tr><td>CD Date<td><td>'
																	+ v["cd_date"]
																	+ '</td></tr>';
															table += '<tr><td>PD Date<td><td>'
																	+ v["pd_date"]
																	+ '</td></tr>';
															table += '<tr><td>Order Qty<td><td>'
																	+ v["quantity"]
																	+ '</td></tr>';
															table += '';
															$("#shop_order_no")
																	.val(
																			shop_order_no);
															$("#order_id")
																	.val(
																			v["order_id"]);
															$("#aql_critical")
																	.val(
																			v['critical']);
															$("#aql_major")
																	.val(
																			v['major']);
															$("#aql_minor")
																	.val(
																			v['minor']);
															$("#insp_qty")
																	.val(
																			v['InspQty']);
														});
										table += "</table>";
										$("#shop_order_dtls").html(table);
									}
								});
					}

					function shop_order_cust_dtls() { // mojjammal
						// $("#check_area").removeClass("hidden");
						var shop_order_no = $("#shop_order_no").val();
						// alert(shop_order_no);
						$
								.ajax({
									url : base_url
											+ "inspection/inhouse/shop_order_details",
									type : "POST",
									data : {
										shop_order_no : shop_order_no
									},
									beforeSend : function() {
										$("#shop_order_cust_dtls")
												.html(
														"<i class='fa fa-spinner fa-spin'></i> Loading");
									},
									dataType : "JSON",
									success : function(data) {
										var table = '<div class="widget-title"><h4>CUSTOMER DETAILS</h4></div><table width="100%" class="table table-bordered" style="margin: 0 0 0px 0">';
										$
												.each(
														data,
														function(k, v) {
															table += '<tr><td width=15%>SOCKS LABEL</td><td width=35%>'
																	+ v["SOCKS_LABEL"]
																	+ '</td><td width=15%>SHOE FILLER</td><td width=35%>'
																	+ v["shoe_filler"]
																	+ '</td></tr>';
															table += '<tr><td>SHOE BOX</td><td>'
																	+ v["SHOE_BOX"]
																	+ '</td><td>WRAPPING PAPER</td><td>'
																	+ v["wrapping_paper"]
																	+ '</td></tr>';
															table += '<tr><td>HANG TAG</td><td>'
																	+ v["HANG_TAG"]
																	+ '</td><td>ANTIFURTO</td><td>'
																	+ v["ANTIFURTO"]
																	+ '</td></tr>';
															table += '<tr><td>HANG TAG 2</td><td>'
																	+ v["HANG_TAG_2"]
																	+ '</td><td>LOGO</td><td>'
																	+ v["LOGO"]
																	+ '</td></tr>';
															table += '<tr><td>LEAFLET</td><td>'
																	+ v["LEAFLET"]
																	+ '</td><td>OTHERS INFO</td><td>'
																	+ v["OTHERS_INFO"]
																	+ '</td></tr>';
															table += '<tr><td>PICTOGRAM INFO</td><td colspan="3">'
																	+ v["PICTOGRAM_INFO"]
																	+ '</td></tr>';
															table += '<tr><td>TS REMARKS</td><td colspan="3">'
																	+ v["TS_REMARKS"]
																	+ '</td></tr>';
															table += '<tr><td>REVISION REMARKS</td><td colspan="3">'
																	+ v["revision"]
																	+ '</td></tr>';
															table += '';

															// $("#order_id").val(v["order_id"]);
															// $("#aql_critical").val(v['critical']);
															// $("#aql_major").val(v['major']);
															// $("#aql_minor").val(v['minor']);
															// $("#insp_qty").val(v['InspQty']);
														});
										table += "</table>";
										$("#shop_order_cust_dtls").html(table);
									}
								});
					}

					/*
					 * inline inspection
					 */

					$("body")
							.on(
									"click",
									"#search_shop_orders",
									function() {// mojjammal
										$("#customer_shop_order_list").modal(
												'show');
										var cust = $("#cust_code").val();
										var name = $(
												"#cust_code option:selected")
												.text();
										var cd_date = $("#cd_date").val();
										var cd_date_to = $("#cd_date_to").val();
										var shop_order_no = $("#shop_order_no")
												.val();
										if (($("#cd_date").val()) == ''
												|| ($("#cd_date_to").val()) == '') {
											alert("Insert CD Date.");
											$('#customer_shop_order_list')
													.modal('hide');
										}
										// alert("test ajax");
										// console.log(cust);
										$
												.ajax({
													url : base_url
															+ "inspection/customer/cust_shop_oreder_list_single_select",
													data : {
														cust_code : cust,
														cd_date : cd_date,
														cd_date_to : cd_date_to,
														shop_order_no : shop_order_no
													},
													beforeSend : function() {
														var load = '<h1 class="text-center"><i class="fa fa-spinner fa-spin fa-3x"></i></h1>';
														$("#cust_name").html(
																name);
														$("#shop_order_list")
																.html(load);

													},
													success : function(data) {
														$("#shop_order_list")
																.html(data);
													}
												});
									});

					$("body").on("click", ".rdo_shop", function() {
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
					 * Multipule Shop order Select For Final And Re-Inspection
					 */

					var dialog = $("#customer_shop_order_list").dialog({
						autoOpen : false,
						height : 450,
						width : 'auto',
						modal : true,
						buttons : {
							Ok : selected_shop_order_list_show,
							Cancel : function() {
								dialog.dialog("close");
							}
						},
						position : {
							my : 'center',
							at : 'center',
							of : window
						}

					}).dialog('option', 'position', 'center');
					;

					var search_dialog = $("#shop_order_search_criteria")
							.dialog({
								autoOpen : false,
								height : 'auto',
								width : 400,
								modal : true,
								buttons : {
									Ok : function() {
										shop_order_search_result_list();
										
									},
									Cancel : function() {
										search_dialog.dialog("close");
									}
								}

							});
					
					var form_title=$(".headerbar").find("h4").html();
					if(form_title=="FINAL INSPECTION ENTRY FORM" || form_title=="RE-INSPECTION ENTRY FORM" ){
						search_dialog.dialog("open");	
					}
					

					$("body").on("click", "#search_dialog", function() {
						search_dialog.dialog("open");
					})

					function shop_order_search_result_list() {

						// console.log('click lagche');
						var aa = $("#aa:checked").val();
						var bb = $("#bb:checked").val();
						var cc = $("#cc:checked").val();
						var dd = $("#dd:checked").val();
						var ee = $("#ee:checked").val();
						var ff = $("#ff:checked").val();
						var gg = $("#gg:checked").val();
						// var ff = $('input:checkbox:checked').val();

						var cust_code = $("#cust_code").val();
						var name = $("#cust_code option:selected").text();
						var cd_date_from = $("#cd_date_from").val();
						var cd_date_to = $("#cd_date_to").val();
						var po_no = $("#po_no").val();
						var cust_article = $("#cust_article").val();
						var shop_order = $("#shop_order").val();
						var sales_part = $("#sales_part").val();
						var fin_ins_report_num = $("#fin_ins_report_num").val();
						$("#shop_order_list").html("");

						if ((aa == 1) || (bb == 1) || (cc == 1) || (dd == 1)
								|| (ee == 1) || (ff == 1) || (gg == 1)) {
							if (aa == 1) {
								if ($("#cust_code option:selected").text() == '') {
									alert("Select Customer Name.");
									$('#customer_shop_order_list')
											.modal('hide');
									// return false;
								}
							}
							if (bb == 1) {
								if (($("#cd_date_from").val()) == ''
										|| ($("#cd_date_to").val()) == '') {
									alert("Insert CD Date.");
									$('#customer_shop_order_list')
											.modal('hide');
									// return false;
								}
							}
							if (cc == 1) {
								if ($("#po_no").val() == '') {
									alert("Insert PO No.");
									$('#customer_shop_order_list')
											.modal('hide');
									// return false;
								}
							}
							if (dd == 1) {
								if ($("#cust_article").val() == '') {
									alert("Insert Customer Article.");
									$('#customer_shop_order_list')
											.modal('hide');
									// return false;
								}
							}
							if (ee == 1) {
								if ($("#shop_order").val() == '') {
									alert("Insert Shop Order No.");
									$('#customer_shop_order_list')
											.modal('hide');
									// return false;
								}
							}
							if (ff == 1) {
								if ($("#sales_part").val() == '') {
									alert("Insert Sales Part.");
									$('#customer_shop_order_list')
											.modal('hide');
									// return false;
								}
							}
							if (gg == 1) {
								if ($("#fin_ins_report_num").val() == '') {
									alert("Insert Final Inspection Number.");
									$('#customer_shop_order_list')
											.modal('hide');
									// return false;
								}
							}

							$.ajax({
										url : base_url
												+ "inspection/customer/cust_shop_oreder_list_multi_select",
										data : {
											check_aa : aa,
											check_bb : bb,
											check_cc : cc,
											check_dd : dd,
											check_ee : ee,
											check_ff : ff,
											check_gg : gg,
											cust_code : cust_code,
											cd_date_from : cd_date_from,
											cd_date_to : cd_date_to,
											fin_ins_report_num : fin_ins_report_num,
											po_no : po_no,
											cust_article : cust_article,
											shop_order : shop_order,
											sales_part : sales_part
										},
										beforeSend : function() {
											var load = '<h1 class="text-center"><i class="fa fa-spinner fa-spin fa-3x"></i></h1>';
											$("#shop_order_list").html(load);
										},
										success : function(data) {
											$("#shop_order_list").html(data);
											
											if(data!=""){
												dialog.dialog('open');	
												search_dialog.dialog("close");
											}
											
										}
									});

						} else {
							alert("Select Search Field.");
							$('#customer_shop_order_list').modal('hide');
						}

					}

					function selected_shop_order_list_show() {

						checked = $("#shop_order_list input[type=checkbox]:checked").length;
						if (checked > 0) {
							var total = 0;
							var tbl = '<table class="table table-bordered">';
							tbl += "<tr>";
							tbl += "<th>Shop Order No</td><th>Cust PO No</td><td>Order Qty</td><td>Insp Qty</td>";
							tbl += "</tr>";
							$("#shop_order_list input[type='checkbox']:checked")
									.each(
											function() {
												if ($(this).val() !== "check_all") {
													tbl += '<tr>';
													tbl += '<td nowrap>'
															+'<input type="hidden" name=order_id[] value="'
															+ $(this)
																	.closest(
																			'tr')
																	.find(
																			'td.order_id')
																	.text()
															+ '">'
															+ $(this)
																	.closest(
																			'tr')
																	.find(
																			'td.shop_order_no')
																	.text();
													tbl += '<input type="hidden" name=cust_po_no[] value="'
															+ $(this)
																	.closest(
																			'tr')
																	.find(
																			'td.cust_po_no')
																	.text()
															+ '"></td>';
													tbl += '<td>'
															+ $(this)
																	.closest(
																			'tr')
																	.find(
																			'td.cust_po_no')
																	.text();
													tbl += '<input type="hidden" name=shop_order_no[] value="'
															+ $(this)
																	.closest(
																			'tr')
																	.find(
																			'td.shop_order_no')
																	.text()
															+ '"></td>';
													tbl += '<td  class="text-right">'
															+ $(this)
																	.closest(
																			'tr')
																	.find(
																			'td.totalqty')
																	.text();
													tbl += '<input type="hidden" name=totalqty[] value="'
															+ $(this)
																	.closest(
																			'tr')
																	.find(
																			'td.totalqty')
																	.text()
															+ '"></td>';
													tbl += '<td  class="text-right">'
															+ '<input type="text" class="input-mini" name=so_ins_qty[] value="'
															+ $(this)
																	.closest(
																			'tr')
																	.find(
																			'td.totalqty')
																	.text()
															+ '"></td>';
													tbl += '</tr>';
													total += parseInt($(this)
															.closest('tr')
															.find('td.totalqty')
															.text());
												}
											});

							tbl += '<tr>';
							tbl += '<td colspan="2"> Total </td>';
							tbl += '<td class="text-right">' + total + '</td>';
							tbl += '<td class="text-right">' + total + '</td>';
							tbl += '</tr>';
							tbl += '</table>';
							// alert(total);
							// $("#insp_qty").val(total);
							handleAqlList(total);
							$("#selected_shop_order").html(tbl);
							$("#customer_shop_order_list").modal('hide');
							$("#check_area").removeClass("hidden");

							dialog.dialog("close");
						} else {
							alert("You must have to select at least one shop order.");

						}
					}

					$("body")
							.on(
									"click",
									"#shop_orders_search1",
									function() {// mojjammal

										// console.log('click lagche');
										var aa = $("#aa:checked").val();
										var bb = $("#bb:checked").val();
										var cc = $("#cc:checked").val();
										var dd = $("#dd:checked").val();
										var ee = $("#ee:checked").val();
										var ff = $("#ff:checked").val();
										var gg = $("#gg:checked").val();
										// var ff =
										// $('input:checkbox:checked').val();

										var cust_code = $("#cust_code").val();
										var name = $(
												"#cust_code option:selected")
												.text();
										var cd_date_from = $("#cd_date_from")
												.val();
										var cd_date_to = $("#cd_date_to").val();
										var po_no = $("#po_no").val();
										var cust_article = $("#cust_article")
												.val();
										var shop_order = $("#shop_order").val();
										var sales_part = $("#sales_part").val();
										var fin_ins_report_num = $(
												"#fin_ins_report_num").val();
										$("#shop_order_list").html("");
										if ((aa == 1) || (bb == 1) || (cc == 1)
												|| (dd == 1) || (ee == 1)
												|| (ff == 1) || (gg == 1)) {
											if (aa == 1) {
												if ($(
														"#cust_code option:selected")
														.text() == '') {
													alert("Select Customer Name.");
													$(
															'#customer_shop_order_list')
															.modal('hide');
													// return false;
												}
											}
											if (bb == 1) {
												if (($("#cd_date_from").val()) == ''
														|| ($("#cd_date_to")
																.val()) == '') {
													alert("Insert CD Date.");
													$(
															'#customer_shop_order_list')
															.modal('hide');
													// return false;
												}
											}
											if (cc == 1) {
												if ($("#po_no").val() == '') {
													alert("Insert PO No.");
													$(
															'#customer_shop_order_list')
															.modal('hide');
													// return false;
												}
											}
											if (dd == 1) {
												if ($("#cust_article").val() == '') {
													alert("Insert Customer Article.");
													$(
															'#customer_shop_order_list')
															.modal('hide');
													// return false;
												}
											}
											if (ee == 1) {
												if ($("#shop_order").val() == '') {
													alert("Insert Shop Order No.");
													$(
															'#customer_shop_order_list')
															.modal('hide');
													// return false;
												}
											}
											if (ff == 1) {
												if ($("#sales_part").val() == '') {
													alert("Insert Sales Part.");
													$(
															'#customer_shop_order_list')
															.modal('hide');
													// return false;
												}
											}
											if (gg == 1) {
												if ($("#fin_ins_report_num")
														.val() == '') {
													alert("Insert Final Inspection Number.");
													$(
															'#customer_shop_order_list')
															.modal('hide');
													// return false;
												}
											}
										} else {
											alert("Select Search Field.");
											$('#customer_shop_order_list')
													.modal('hide');
										}
										// alert("test ajax");
										// console.log(cust);
										$
												.ajax({
													url : base_url
															+ "inspection/customer/cust_shop_oreder_list_multi_select",
													data : {
														check_aa : aa,
														check_bb : bb,
														check_cc : cc,
														check_dd : dd,
														check_ee : ee,
														check_ff : ff,
														check_gg : gg,
														cust_code : cust_code,
														cd_date_from : cd_date_from,
														cd_date_to : cd_date_to,
														fin_ins_report_num : fin_ins_report_num,
														po_no : po_no,
														cust_article : cust_article,
														shop_order : shop_order,
														sales_part : sales_part
													},
													beforeSend : function() {
														var load = '<h1 class="text-center"><i class="fa fa-spinner fa-spin fa-3x"></i></h1>';
														var btn = '<button id="check_complete" class="btn btn-primary pull-right">Selection Complete</button> ';
														$("#cust_name").html(
																name + btn);
														$("#shop_order_list")
																.html(load);
													},
													success : function(data) {
														$("#shop_order_list")
																.html(data);
													}
												});
									});

					$("body")
							.on(
									"click",
									"#check_complete",
									function() {
										var total = 0;
										var tbl = '<table class="table table-bordered">';
										tbl += "<tr>";
										tbl += "<th>Order ID</td><th>Shop Order No</td><th>Cust PO No</td><td>Order Qty</td>";
										tbl += "</tr>";
										$(
												"#shop_order_list input[type='checkbox']:checked")
												.each(
														function() {
															if ($(this).val() !== "check_all") {
																tbl += '<tr>';
																tbl += '<td>'
																		+ $(
																				this)
																				.closest(
																						'tr')
																				.find(
																						'td.order_id')
																				.text();
																tbl += '<input type="hidden" name=order_id[] value="'
																		+ $(
																				this)
																				.closest(
																						'tr')
																				.find(
																						'td.order_id')
																				.text()
																		+ '"></td>';
																tbl += '<td nowrap>'
																		+ $(
																				this)
																				.closest(
																						'tr')
																				.find(
																						'td.shop_order_no')
																				.text();
																tbl += '<input type="hidden" name=cust_po_no[] value="'
																		+ $(
																				this)
																				.closest(
																						'tr')
																				.find(
																						'td.cust_po_no')
																				.text()
																		+ '"></td>';
																tbl += '<td>'
																		+ $(
																				this)
																				.closest(
																						'tr')
																				.find(
																						'td.cust_po_no')
																				.text();
																tbl += '<input type="hidden" name=shop_order_no[] value="'
																		+ $(
																				this)
																				.closest(
																						'tr')
																				.find(
																						'td.shop_order_no')
																				.text()
																		+ '"></td>';
																tbl += '<td  class="text-right">'
																		+ $(
																				this)
																				.closest(
																						'tr')
																				.find(
																						'td.totalqty')
																				.text();
																tbl += '<input type="hidden" name=totalqty[] value="'
																		+ $(
																				this)
																				.closest(
																						'tr')
																				.find(
																						'td.totalqty')
																				.text()
																		+ '"></td>';
																tbl += '</tr>';
																total += parseInt($(
																		this)
																		.closest(
																				'tr')
																		.find(
																				'td.totalqty')
																		.text());
															}
														});

										tbl += '<tr>';
										tbl += '<td colspan="3"> Total </td>';
										tbl += '<td class="text-right">'
												+ total + '</td>';
										tbl += '</tr>';
										tbl += '</table>';
										// alert(total);
										// $("#insp_qty").val(total);
										handleAqlList(total);
										$("#selected_shop_order").html(tbl);
										$("#customer_shop_order_list").modal(
												'hide');
										$("#check_area").removeClass("hidden");

									});
					// End Multipule Shop order Select //

					function handleAqlList(total) {
						// alert(total);
						$.ajax({
							url : base_url
									+ "inspection/customer/insp_aql_lists",
							type : "GET",
							data : {
								order_qty : total
							},
							dataType : "JSON",
							success : function(data) {
								// alert('hfdu');
								$.each(data, function(k, v) {
									// alert((v['InspQty']));
									$("#aql_crtical").val(v['critical']);
									$("#aql_major").val(v['major']);
									$("#aql_minor").val(v['minor']);
									$('#insp_qty').val(v['InspQty']);
								});
							}
						});
					}

					/**
					 * Material Part
					 */
					var m_row = 0;

					$("body")
							.on(
									"click",
									"#m_add",
									function() {

										if ($("#m_check_area").val() === "") {
											alert("Please Select Check Area..");
											return;
										}

										var result = "0";
										$(".mcl_area")
												.each(
														function() {
															var chk_med = $(
																	this).val();
															var chk_area = $(
																	"#m_check_area")
																	.val();
															if (chk_area === chk_med) {
																alert('Sorry!!!  "'
																		+ chk_area
																		+ '" already added into list...');
																result = "1";
																return;
															}
														});
										if (result === "1") {
											return;
										}

										var row;
										row = '<tr class="alert alert-success" id="row_'
												+ m_row + '">';
										row += '<td>'
												+ $("#m_check_area").val()
												+ '<input name="m_check_area'
												+ m_row
												+ '" class="mcl_area" type="hidden" value="'
												+ $("#m_check_area").val()
												+ '"></td>';
										row += '<td>'
												+ $("#m_critical").val()
												+ '<input name="m_critical'
												+ m_row
												+ '" class="m_critical" type="hidden" value="'
												+ $("#m_critical").val()
												+ '"></td>';
										row += '<td>'
												+ $("#m_major").val()
												+ '<input name="m_major'
												+ m_row
												+ '" class="m_major" type="hidden" value="'
												+ $("#m_major").val()
												+ '"></td>';
										row += '<td>'
												+ $("#m_minor").val()
												+ '<input name="m_minor'
												+ m_row
												+ '" class="m_minor" type="hidden" value="'
												+ $("#m_minor").val()
												+ '"></td>';

										var clone = $("#m_input_file").clone();
										clone.attr('id', "");
										clone.attr('name', "m_input_file"
												+ m_row);

										row += '<td id="file_'
												+ m_row
												+ '"><input type="file" name="m_input_file'
												+ m_row + '"></td>';
										row += '<td><input type="hidden" name="m_sl[]" value="'
												+ m_row
												+ '"><span class="btn btn-mini m_del btn-danger" id="'
												+ m_row
												+ '"><i class="fa fa-trash"></i></span></td>';
										row += '</tr>';
										$("#Material table tbody").prepend(row);

										// $("#file_" + m_row).html(clone);
										m_clear();
										m_total();
										g_total();
										m_row++;
									});

					$("body").on("click", ".m_del", function() {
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
						// $("#m_input_file").val("");
					}

					function m_total() {
						var t_cri = 0;
						var t_maj = 0;
						var t_min = 0;
						$(".m_critical").each(function(i, v) {
							console.log($(this).val());
							t_cri += parseInt($(this).val());
						});
						$(".m_major").each(function(i, v) {
							t_maj += parseInt($(this).val());
						});
						$(".m_minor").each(function(i, v) {
							t_min += parseInt($(this).val());
						});
						$("#t_m_critical").val(t_cri);
						$("#t_m_major").val(t_maj);
						$("#t_m_minor").val(t_min);

						$("#tmcr").html(t_cri);
						$("#tmmj").html(t_maj);
						$("#tmmn").html(t_min);

					}

					/** *******Workmanship********** */

					$("body")
							.on(
									"click",
									"#w_add",
									function() {

										if ($("#w_check_area").val() === "") {
											alert("Please Select Check Area..");
											return;
										}

										var result = "0";
										$(".wcl_area")
												.each(
														function() {
															var chk_med = $(
																	this).val();
															var chk_area = $(
																	"#w_check_area")
																	.val();
															if (chk_area === chk_med) {
																alert('Sorry!!!  "'
																		+ chk_area
																		+ '" already added into list...');
																result = "1";
																return;
															}
														});
										if (result === "1") {
											return;
										}

										var row;
										row = '<tr class="alert alert-info" id="row_'
												+ m_row + '">';
										row += '<td>'
												+ $("#w_check_area").val()
												+ '<input name="w_check_area'
												+ m_row
												+ '" class="wcl_area" type="hidden" value="'
												+ $("#w_check_area").val()
												+ '"></td>';
										row += '<td>'
												+ $("#w_critical").val()
												+ '<input name="w_critical'
												+ m_row
												+ '" class="w_critical" type="hidden" value="'
												+ $("#w_critical").val()
												+ '"></td>';
										row += '<td>'
												+ $("#w_major").val()
												+ '<input name="w_major'
												+ m_row
												+ '" class="w_major" type="hidden" value="'
												+ $("#w_major").val()
												+ '"></td>';
										row += '<td>'
												+ $("#w_minor").val()
												+ '<input name="w_minor'
												+ m_row
												+ '" class="w_minor" type="hidden" value="'
												+ $("#w_minor").val()
												+ '"></td>';

										var clone = $("#w_input_file").clone();
										clone.attr('id', "");
										clone.attr('name', "w_input_file"
												+ m_row);

										row += '<td id="file_'
												+ m_row
												+ '"><input type="file" name="w_input_file'
												+ m_row + '"></td>';

										row += '<td><input type="hidden" name="w_sl[]" value="'
												+ m_row
												+ '"><span class="btn btn-mini m_del btn-danger" id="'
												+ m_row
												+ '"><i class="fa fa-trash"></i></span></td>';
										row += '</tr>';
										$("#Workmanship table tbody").prepend(
												row);
										// $("#file_" + m_row).html(clone);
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
						$(".w_critical").each(function(i, v) {
							t_cri += parseInt($(this).val());
						});
						$(".w_major").each(function(i, v) {
							t_maj += parseInt($(this).val());
						});
						$(".w_minor").each(function(i, v) {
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

					$('#insp_by').bind('change', function(event) {
						var i = $('#insp_by').val();
						// alert(i);
						if (i == "1ST") // equal to a selection option
						{
							$('#insp_by_third').hide();
							$('#insp_by_first').show();
						}
						if (i == "3RD") {
							$('#insp_by_first').hide();
							$('#insp_by_third').show();

						}
					});

				});

function toggle(source) {
	var checkboxes = document
			.querySelectorAll('#shop_order_list input[type="checkbox"]');
	for (var i = 0; i < checkboxes.length; i++) {
		if (checkboxes[i] != source) {
			checkboxes[i].checked = source.checked;
		}
	}
}

Webcam.set({
	width : 500,
	height : 325,
	dest_width : 500,
	dest_height : 325,
	image_format : 'jpeg',
	jpeg_quality : 100,
	force_flash : false
});

var s = 0;
var data;

$(function() {
	$(".take_image").on("click", function() {
		// console.log("click lagche...");
		$("#ImageChange").modal({
			show : true,
			width : "320px"
		});
		var id = $(this).attr("id");
		$(".field").html(id);

		Webcam.attach('#my_camera');

	});

	$('#ImageChange').on('hide.bs.modal', function(e) {
		Webcam.reset();
	})

	$(".okk").on("click", function() {

		var data;
		Webcam.snap(function(data_uri) {
			data = data_uri;
		});
		s++;
		var x = "";

		var n_id = "img_" + $(".field").html();
		var image_input_field_id = "image_" + $(".field").html();
		// alert(data);

		$('#' + n_id).attr('src', data);
		$('#' + image_input_field_id).val(data);
	});

	/*
	 * $("#my_camera, .okk ").on("click",function() { console.log("valo na");
	 * Webcam.snap(function(data_uri) { data = data_uri; }); s++; var x = "";
	 * var n_id=$(".field").html(); console.log(n_id);
	 * $('#img_'+n_id).attr('src',data);
	 *  })
	 */

	$("#my_camera").draggable({
		handle : ".modal-header"
	});
})

function take_snapshot() {
	Webcam.snap(function(data_uri) {
		document.getElementById('my_result_x').innerHTML = '<img src="'
				+ data_uri + '"/>';

	});
}


