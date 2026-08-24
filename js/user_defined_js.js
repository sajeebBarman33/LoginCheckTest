
function search_helper(view,condition,returnfield,field_id){
	$(function() {
	$('#selection').find('option').remove().end();
	
	$( "#dialog-form" ).dialog({
				height: 360,
				width: 500,
				modal: true,
				open: function(event, ui){
				
					$.ajax({           
								 url: 'ajax_search.php',                  //the script to call to get data          
								 type:'POST',
								 data:  {view:view, Condition:condition,Returnfield:returnfield,token:'search_helper'},          //you can insert url argumnets here to pass to api.php
								 beforeSend:function(){
									 $('#msg').show();
									 $('#msg').html('<i class="fa fa-spinner fa-spin fa-2x text-center"></i> Loading....');
									 $('#selection').hide();
								 },
								 dataType: 'json',                //data format      
								 success: function(data)          //on recieve of reply
									  {
										 
										var toAppend;
										var	 list;											
										if(data == "Null"){
												$('#msg').show();
												$('#selection').hide();
												
												$('#msg').html('<strong><i>Sorry,</i></strong> there is no suggestion');
												
														return;
											}
								
										if(data){
											if( !$.isArray(data) ||  !data.length ) {
											
												$('#msg').show();
														$('#selection').hide();
														$('#msg').html('<strong><i>Sorry,</i></strong> there is no suggestion');
														
												return;

													}else{
													var sl=0;
													var selected='selected';
													 $.each(data,function(i,o){
														if(sl!=0){
														selected='';
														}
														toAppend += '<option value="'+ o +'" '+selected+' >'+ o +'</option>';
														sl++;
														  });
														$('#msg').hide();
														$('#selection').height("190px");
														$('#selection').width("100%");
														$('#selection').show();
														$('#selection').append(toAppend);
														$('#selection').focus();
														}
												}
									  } 
									  
								});	

				},buttons: {
					"Ok": function() {
					
						var mySelections = [];
						$('#selection option').each(function(i) {
							if (this.selected == true) {
								mySelections.push(this.value);
								this.selected=false;
							}
						});
						if(mySelections==''){ // if there is no result found then ' ' space will be add with text;
						var temp='';
								temp=$('#'+field_id).val();
								temp=temp+' ';
								mySelections.push(temp);
						}
						$('#'+field_id).val(mySelections);
						$('#'+field_id).focus();
						
						$('#selection').find('option').remove();
						$( this ).dialog( "close" );
					},Cancel: function() {
							$('#selection').find('option').remove();
							mySelections = [];
							if(mySelections==''){ // if there is no result found then ' ' space will be add with text;
								var temp='';
										temp=$('#'+field_id).val();
										temp=temp+' ';
										mySelections.push(temp);
								}
								$('#'+field_id).val(mySelections);
							$( this ).dialog( "close" );
					}
				}
			});
		});
		
	}

	
	
	
       function isNumberKey(evt)
       {
          var charCode = (evt.which) ? evt.which : event.keyCode;
          if (charCode != 46 && charCode > 31 
        &&(charCode < 48 || charCode > 57))
             return false;
			else
          return true;
       }
	   
	   		
		// attachment clear			
		function remove_item(control_id, button_id){	

		var control = $("#"+control_id);

			$("#"+button_id).on("click", function () {
				control.replaceWith( control = control.clone( true ) );
				order_submit.submit();
				$("#"+control_id).focus();
				
						//For IE
				$(control).replaceWith($("#myFile").clone(true));
				//For other browsers
				$(control).val(""); 
				
			});
		};
		// end attachment clear
		
			function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function (e) {
                    $('#blah')
                        .attr('src', e.target.result)
                       // .width('auto')
                       // .height(350);
                };

                reader.readAsDataURL(input.files[0]);
            }
        }	

   
   // Search Helper for IFS
   
function search_helper_ifs(view,condition,returnfield,field_id){
	$(function() {
	$('#selection').find('option').remove().end();
	
	$( "#dialog-form" ).dialog({
				height: 360,
				width: 500,
				modal: true,
				open: function(event, ui){
				
					$.ajax({           
								 url: 'ajax_search_ifs.php',                  //the script to call to get data          
								 type:'POST',
								 data:  {view:view, Condition:condition,Returnfield:returnfield},          //you can insert url argumnets here to pass to api.php
								 beforeSend:function(){
									 $('#msg').show();
									 $('#msg').html('<i class="fa fa-spinner fa-spin fa-2x text-center"></i> Loading....');
									 $('#selection').hide();
									 
								 },
								 dataType: 'json',                //data format      
								 success: function(data)          //on recieve of reply
									  {
										 
										var toAppend;
										var	 list;											
										if(data == "Null"){
												$('#msg').show();
												$('#selection').hide();
												$('#msg').html('<strong><i>Sorry,</i></strong> there is no record found');
												return;
											}
								
										if(data){
											if( !$.isArray(data)) {
											
												$('#msg').show();
														$('#selection').hide();
														$('#msg').html('<strong><i>Sorry,</i></strong> there is no suggestion');
														
												return;

													}else{
													var sl=0;
													var selected='selected';
													 $.each(data,function(i,o){
														 var viewval='';
														 var val='';
														 var aa=0;
														 $.each(o,function(i,item){
															 if(aa==0){
																val=item;
															 }else{
																  viewval=val+' ----> '+item;
															 }
															 aa++;
															
														 });
														if(sl!=0){
														selected='';
														}
															toAppend += '<option value="'+ val +'" '+selected+' >'+ viewval +'</option>';
															sl++;
															  });
															$('#msg').hide();
															$('#selection').height("190px");
															$('#selection').width("100%");
															$('#selection').show();
															$('#selection').append(toAppend);
															$('#selection').focus();
														}
												}
									  } 
									  
								});	

				},buttons: {
					"Ok": function() {
					
						var mySelections = [];
						$('#selection option').each(function(i) {
							if (this.selected == true) {
								mySelections.push(this.value);
								this.selected=false;
							}
						});
						if(mySelections==''){ // if there is no result found then ' ' space will be add with text;
						var temp='';
								temp=$('#'+field_id).val();
								temp=temp+' ';
								mySelections.push(temp);
						}
						$('#'+field_id).val(mySelections);
						$('#'+field_id).focus();
						
						$('#selection').find('option').remove();
						$( this ).dialog( "close" );
					},Cancel: function() {
							$('#selection').find('option').remove();
							mySelections = [];
							if(mySelections==''){ // if there is no result found then ' ' space will be add with text;
								var temp='';
										temp=$('#'+field_id).val();
										temp=temp+' ';
										mySelections.push(temp);
								}
								$('#'+field_id).val(mySelections);
							$( this ).dialog( "close" );
					}
				}
			});
		});
		
	}
	
	

function search_helper_2(view,condition,returnfield,field_id){
	$(function() {
	$('#selection').find('option').remove().end();
	
	$( "#dialog-form" ).dialog({
				height: 360,
				width: 500,
				modal: true,
				open: function(event, ui){
				
					$.ajax({           
								 url: 'ajax_search.php',                  //the script to call to get data          
								 type:'POST',
								 data:  {view:view, Condition:condition,Returnfield:returnfield},          //you can insert url argumnets here to pass to api.php
								 beforeSend:function(){
									 $('#msg').show();
									 $('#msg').html('<i class="fa fa-spinner fa-spin fa-2x text-center"></i> Loading....');
									 $('#selection').hide();
									 
								 },
								 dataType: 'json',                //data format      
								 success: function(data)          //on recieve of reply
									  {
										var toAppend;
										var	 list;											
										if(data == "Null"){
												$('#msg').show();
												$('#selection').hide();
												$('#msg').html('<strong><i>Sorry,</i></strong> there is no suggestion');
												return;
											}
								
										if(data){
											if( !$.isArray(data)) {
											
												$('#msg').show();
														$('#selection').hide();
														$('#msg').html('<strong><i>Sorry,</i></strong> there is no suggestion');
														
												return;

													}else{
													var sl=0;
													var selected='selected';
													 $.each(data,function(i,o){
														 var viewval='';
														 var val='';
														 var aa=0;
														 $.each(o,function(i,item){
															 if(aa==0){
																val=item;
															 }else{
																  viewval=val+' ----> '+item;
															 }
															 aa++;
															
														 });
														if(sl!=0){
														selected='';
														}
															toAppend += '<option value="'+ val +'" '+selected+' >'+ viewval +'</option>';
															sl++;
															  });
															$('#msg').hide();
															$('#selection').height("190px");
															$('#selection').width("100%");
															$('#selection').show();
															$('#selection').append(toAppend);
															$('#selection').focus();
														}
												}
									  } 
									  
								});	

				},buttons: {
					"Ok": function() {
					
						var mySelections = [];
						$('#selection option').each(function(i) {
							if (this.selected == true) {
								mySelections.push(this.value);
								this.selected=false;
							}
						});
						if(mySelections==''){ // if there is no result found then ' ' space will be add with text;
						var temp='';
								temp=$('#'+field_id).val();
								temp=temp+' ';
								mySelections.push(temp);
						}
						$('#'+field_id).val(mySelections);
						$('#'+field_id).focus();
						
						$('#selection').find('option').remove();
						$( this ).dialog( "close" );
					},Cancel: function() {
							$('#selection').find('option').remove();
							mySelections = [];
							if(mySelections==''){ // if there is no result found then ' ' space will be add with text;
								var temp='';
										temp=$('#'+field_id).val();
										temp=temp+' ';
										mySelections.push(temp);
								}
								$('#'+field_id).val(mySelections);
							$( this ).dialog( "close" );
					}
				}
			});
		});
		
	}
	
	


	 // Search Helper for IFS
   
function search_helper_ifs2(view,condition,returnfield,field_id){
	$(function() {
	$('#selection').find('option').remove().end();
	
	$( "#dialog-form" ).dialog({
				height: 360,
				width: 500,
				modal: true,
				open: function(event, ui){
				
					$.ajax({           
								 url: 'ajax_search_ifs2.php',                  //the script to call to get data          
								 type:'GET',
								 data:  {view:view, Condition:condition,Returnfield:returnfield},          //you can insert url argumnets here to pass to api.php
								 beforeSend:function(){
									 $('#msg').show();
									 $('#msg').html('<i class="fa fa-spinner fa-spin fa-2x text-center"></i> Loading....');
									 $('#selection').hide();

									 console.log("table: "+view + " condition : " + condition + " returnfield: " + returnfield);
									 
								 },
								 dataType: 'json',                //data format      
								 success: function(data)          //on recieve of reply
									  {
										var toAppend;
										var	 list;											
										if(data == "Null"){
												$('#msg').show();
												$('#selection').hide();
												$('#msg').html('<strong><i>Sorry,</i></strong> there is no suggestion');
												return;
											}
								
										if(data){
											if( !$.isArray(data)) {
											
												$('#msg').show();
														$('#selection').hide();
														$('#msg').html('<strong><i>Sorry,</i></strong> there is no suggestion');
														
												return;

													}else{
													var sl=0;
													var selected='selected';
													 $.each(data,function(i,o){
														 var viewval='';
														 var val='';
														 var aa=0;
														 $.each(o,function(i,item){
															 if(aa==0){
																val=item;
															 }else{
																  viewval=val+' ----> '+item;
															 }
															 aa++;
															
														 });
														if(sl!=0){
														selected='';
														}
															toAppend += '<option value="'+ val +'" '+selected+' >'+ viewval +'</option>';
															sl++;
															  });
															$('#msg').hide();
															$('#selection').height("190px");
															$('#selection').width("100%");
															$('#selection').show();
															$('#selection').append(toAppend);
															$('#selection').focus();
														}
												}
									  } 
									  
								});	

				},buttons: {
					"Ok": function() {
					
						var mySelections = [];
						$('#selection option').each(function(i) {
							if (this.selected == true) {
								mySelections.push(this.value);
								this.selected=false;
							}
						});
						if(mySelections==''){ // if there is no result found then ' ' space will be add with text;
						var temp='';
								temp=$('#'+field_id).val();
								temp=temp+' ';
								mySelections.push(temp);
						}
						$('#'+field_id).val(mySelections);
						$('#'+field_id).focus();
						
						$('#selection').find('option').remove();
						$( this ).dialog( "close" );
					},Cancel: function() {
							$('#selection').find('option').remove();
							mySelections = [];
							if(mySelections==''){ // if there is no result found then ' ' space will be add with text;
								var temp='';
										temp=$('#'+field_id).val();
										temp=temp+' ';
										mySelections.push(temp);
								}
								$('#'+field_id).val(mySelections);
							$( this ).dialog( "close" );
					}
				}
			});
		});
		
	}
	