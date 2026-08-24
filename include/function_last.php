<?php
/**
*  Last Form Start
* 
*/

function last_from(){
	?>
	
	
			<form method="POST" action="home.php" name="sql_add_last" autocomplete="off"  enctype="multipart/form-data"  >
	
<div class="sidebar">
			<ul>
				
				<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				
				<button type="submit" id="submit" value="Save">
					<li><a  id="save"><img alt="" src="images/save.png" title="Save"></a></li>
				</button>
				
				<li>
				<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
				</li>
			</ul>

		</div>

<div class="main-area">

			
		<div class="table-content">

		<div class="containt-fluid">
			<div class="row-fluid">
				<div class="span6">
					<div class="widget">
						<div class="widget-title">
									<h4> Add Article with Last </h4>
						</div>
						<div class="padded">
						<input type="hidden" name="sql" value="sql_add_last">
							<input type="hidden" name="action" value="Save">
							<div class="row">
								<div class="col-md-8">

							<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
							
							<table>
								
								<tr><td><label>APEX SALES PART</label></td><td><input required="required" type="text" id="sales_part" name="apex_sales_part"></td></tr>
								<tr><td><label>OLD APEX ARTICLE</label></td><td><input id="old_apex_aritcle" type="text" name="old_apex_article"></td></tr>
								<tr><td><label>LAST</label></td><td><input required="required" 	type="text" name="Last" id="last"><span id="last_message" class="badge badge-warning"></span></td></tr>
								<tr><td><label>LAST PART CODE</label></td><td><input type="text" name="last_part_code" id="last_part_code" ></td></tr>
								<tr>
									<td>
										<label>GENDER</label>		
									</td>
									<td>
										<select class="input-large" name="gender" id="gender">
											<option></option>
											<option value="MEN">MEN</option>
											<option value="WOMEN">WOMEN</option>
											<option value="BOYS">BOYS</option>
											<option value="GIRLS">GIRLS</option>
										</select>
									</td>
								</tr>
								<tr>
									<td>
										<label>SHOE CATEGORY</label>		
									</td>
									<td>
										<select class="input-large" name="shoe_style" id="shoe_style">
											<option></option>
											<option value="SANDEL">SANDEL</option>
											<option value="SHOE">SHOE</option>
										</select>
									</td>
								</tr>
							<tr>
									<td>
										<label>SEASON OF LAST</label>		
									</td>
									<td>
										<select class="input-small" name="season" id="l_season">
											<option></option>
											<option value="SS">SS</option>
											<option value="AW">AW</option>
										</select>
										<select class="input-small" name="season_year" id="l_season_year">
											<option></option>
											<?php 
											$i=18;//date("y")-1;
											$j=28;date("y")+2;
											for($i;$i<($j);$i++){
												echo '<option value="'.$i.'">'.$i.'</option>';
											}
											?>
										</select>
									</td>
								</tr>
								
								<tr>
									<td>
										<label>Status</label>		
									</td>
									<td>
										<input type="radio" name="status" id="status" value="1" checked>Active
										<input type="radio" name="status" id="status" value="0" >Inactive
									</td>
								</tr>
								<tr>
								<td>

								</td>
								</tr>
							</table>

							<div id="message1"></div>
							</div>
								<div class="col-md-4">

									<a class="fancybox cloud-zoom" rel="gallery1" href="images/gallery.png"> 
										<img class="img-thumbnail pull-left" src="images/gallery.png" onerror="this.src='images/gallery.png';" style="max-height: 150px; width:auto;" id="article_pic"/>
									</a>


									   <input type="file" name="article_picture" id="article_picture">
        
								</div>
								
							</div>

						</div>
					</div>
				</div>
		
			</div>
		</div>
			
		
		</form>
			
	

		</div>
		</div>



<script type="text/javascript">
	$("document").ready(function(){
		$("#sales_part").on("blur",function(){

			var img_src="article_image/"+$(this).val()+".jpg";
			$('#article_pic').attr('src', img_src);
			$('#article_pic').closest("a").attr("href",img_src);

		})
	})
</script>	

		
	<?php
	
}


/**
*  Last Form End
* 
*/


/**
*  Last Save Start
* 
*/


function last_save(){


	if($_SESSION['prevFormID'] == $_POST['user_from_id']):
		$msg= "Form Already Submitted ";
		message($msg);
		return false;
	endif;
	$_SESSION['prevFormID'] = $_POST['user_from_id'];
	
	
	include('admin/connection.php');
	
	$Return = odbc_autocommit($conn_db, FALSE);
	
	$apex_sales_part=$_POST['apex_sales_part'];
	$old_apex_article=$_POST['old_apex_article'];
	$last=$_POST['Last'];
	$last_part_code=$_POST['last_part_code'];
	$gender=$_POST['gender'];
	$shoe_style=$_POST['shoe_style'];
	$status=$_POST['status'];
	$season=$_POST['season'];
	$season_year=$_POST['season_year'];
	$user_id= $_SESSION["SESS_MEMBER_ID"];
	$entry_date= date('Y-m-d H:i:s');
	
	if(SeekRecord("tbl_article_last","apex_sales_part='$apex_sales_part' AND old_apex_article='$old_apex_article' and last='$last'")==True):
		$msg="Sorry, Apex Sales Part".$apex_sales_part ."already available in database.";
		message($msg);
		return false;
	endif;
	
		$sql="INSERT INTO [tbl_article_last]
           ([apex_sales_part]
           ,[old_apex_article]
           ,[last]
           ,[last_part_code]
		   ,[status]
		   ,[season]
		   ,[gender]
		   ,[shoe_style]
		   ,[season_year]
           ,[entry_date]
           ,[user_id])
     VALUES
           ('$apex_sales_part'
           ,'$old_apex_article'
           ,'$last'
           ,'$last_part_code'
		   , $status
		   , '$season'
		   , '$gender'
		   , '$shoe_style'
		   , '$season_year'
		   ,'$entry_date'
           ,'$user_id')
		   ";


		   	 	if(isset($_FILES['article_picture'])){
		   		$name=basename( $_FILES['article_picture']['name']);
				if(strlen($name)>0){
					
					$ext = explode('.', basename( $_FILES['article_picture']['name']));
					$target_path = "article_image/";
					$target_path = $target_path .$apex_sales_part.".jpg";
					if(move_uploaded_file($_FILES['article_picture']['tmp_name'], $target_path)) {
					}
				}
			}
	 
	odbc_exec($conn_db,$sql);
	
		if (!odbc_error())
			{
			odbc_commit($conn_db);
			echo '<script language="javascript">	alert("Last '.$last.' Save Successfully");	</script>';
		//		echo '<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Sorry!</strong> Last '.$last.' Save successfully. </div>';
			}
		else
			odbc_rollback($conn_db);

		odbc_close($conn_db);
	}




/**
*  Last Save Start
* 
*/



/**
*  Last Edit Form Start
* 
*/


function artcle_search_for_edit()
{



?>

<div class="sidebar">
	<ul>
		<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
	</ul>
</div>


<form method="POST" action="home.php" name="sql_add_last" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="sql_article_list">
		<input type="hidden" name="action" value="Save">
<div class="main-area">
	<div class="table-content">
		<div class="row-fluid">
			<div class="col-md-3">
			<div class="widget">
				<div class="widget-title">
					Search Article
				</div>
				<div class="padded">
					Apex Sales Part <input type="text" name="apex_sales_part" class="form-control">
				</div>
				<div class="panel-footer">
					<button type="submit">Search</button>
				</div>
			</div>
		</div>
	</div>
	</div>
</div>
</form>

<?php
}


function sql_article_list(){

include('admin/connection.php');

$apex_sales_part=$_POST["apex_sales_part"];

$sql="SELECT * FROM tbl_article_last WHERE apex_sales_part like '%$apex_sales_part%' order by entry_date desc ";
$rs=odbc_exec($conn_db,$sql);
	
	if(!$rs)
		{exit("Error in SQL".$rs);}
	$count=odbc_num_rows($rs);
	if($count>0){

		echo "<table class='table table-bordered table-condensed datatable' id='datatable-1'>";
		echo "<thead><tr><th>ID</th>";
		echo "<th>Apec Sales Part</th>";
		echo "<th>Old Apex Article</th>";
		echo "<th>Last</th>";
		echo "<th>Last Part Code</th>";
		echo "<th>Status</th>";
		echo "<th>Image</th>";
		echo "<th>Action</th>";
		echo "</tr>";
		echo "</thead>";
		echo "<tbody>";
		$sl=1;
		 while (odbc_fetch_row($rs))
            {
        
			
			$sl= odbc_result($rs,"id");
			$apex_sales_part= odbc_result($rs,"apex_sales_part");
			$old_apex_article= odbc_result($rs,"old_apex_article");
			$last= odbc_result($rs,"last");
			$last_part_code= odbc_result($rs,"last_part_code");
			$status= odbc_result($rs,"status");
				  				  
			$stus=($status > 0 ? 'Active' : 'inactive');
				  
    	  echo  '<tr><td>'.$sl.'</td>';
		  echo  '<td>'.$apex_sales_part.'</td>';		
		  echo  '<td>'.$old_apex_article.'</td>';
		  echo  '<td>'.$last.'</td>';
		  echo  '<td>'.$last_part_code.'</td>';
		  echo  '<td>'.$stus.'</td>';

		  $url="article_image/".$apex_sales_part.".jpg";
			

		  ?><td>

			<a class="fancybox cloud-zoom" rel="gallery1" href="<?php echo $url;?>"> 
				<img alt="" class="thumbnail img-responsive blah" src="<?php echo $url;?>"  style="max-height: 50px; width:auto;" onerror="this.src='images/gallery.png';" id="article_pic" />

			</a>

		  	<!-- <img class="img-thumbnail" /> --></td>
		  <!-- onerror="this.src='images/gallery.png';" -->
		  <?php
		  echo  '<td><a href=home.php?m=edit_last&id='.$sl.'> Edit </a></td></tr>';
		  $sl++;
		}
	
	echo '</tbody></table>';
	}else{
		echo '<div class="alert alert-info"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Sorry!</strong> No Result Found </div>';
	}

		
	
}


/**
*  Last Edit Form End
* 
*/


/**
* Last Edit Form Start
* 
*/


function last_edit_form(){
	
	
	if((isset($_GET['id']))&& (isset($_GET['m'])) && ($_GET['m']== "edit_last")){
	
	$id=$_GET['id'];
	
	$sql="SELECT * FROM tbl_article_last    where id=$id";

	include('admin/connection.php');
	$rs=odbc_exec($conn_db,$sql);
	
	
	if(!$rs)
		{exit("Error in SQL".$rs);}
	$count=odbc_num_rows($rs);
	if($count>0){
		
		
		 while (odbc_fetch_row($rs))
            {
        
			
			$id= odbc_result($rs,"id");
			$apex_sales_part= odbc_result($rs,"apex_sales_part");
			$old_apex_article= odbc_result($rs,"old_apex_article");
			$last= odbc_result($rs,"last");
			$last_part_code= odbc_result($rs,"last_part_code");
			$gender= odbc_result($rs,"gender");
			$shoe_style= odbc_result($rs,"shoe_style");
			$season= odbc_result($rs,"season");
			$season_year= odbc_result($rs,"season_year");
			
			$status= odbc_result($rs,"status");
		}
	?>

<div class="sidebar">
<form method="POST" action="home.php" name="sql_add_last"  enctype="multipart/form-data"  autocomplete="off" onKeyPress="return disableEnterKey(event)" >
<input type="hidden" name="sql" value="sql_edit_last">
<input type="hidden" name="action" value="Save">

	<ul>
		
		<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
		
			<li><a><img alt="" src="images/datatransfer.png" title="Save"></a></li>
		<button type="submit" id="last_update_submit" value="Save">
			<li><a  id="save"><img alt="" src="images/save.png" title="Save"></a></li>
			</button>
		<!--
		</button>
		
			
		<li id="cmd_add_row"><a href="#" ><img alt="" src="images/add.png" title="add"></a></li>
		
		-->
		<li>
		<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
		</li>
	</ul>

</div>

<div class="main-area">	
	<div class="table-content">

		<div class="navbar-inner">
			<div class="row">
				<div class="col-md-offset-3 col-md-6">
			<div class="panel panel-default">
				<div class="panel-heading">
					APEX SALES PART EDIT FROM
				</div>
				<div class="panel-body">
					<div class="row">
						<div class="col-md-7">
							<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
					
							<table width="100%">

								<tr>
									<td><label>APEX SALES PART</label></td><td><input type="text" name="apex_sales_part" value="<?php echo $apex_sales_part; ?>"></td>
								</tr>
								<tr>
									<td><label>OLD APEX ARTICLE</label></td><td><input type="text" name="old_apex_article" value="<?php echo $old_apex_article; ?>"></td>
								</tr>
								<tr>
									<td><label>LAST</label></td><td><input type="text" name="last" value="<?php echo $last; ?>"></td>
								</tr>
								<tr>
									<td><label>LAST PART CODE</label></td><td><input type="text" name="last_part_code" value="<?php echo $last_part_code; ?>"></td>
								</tr>
								<tr>
									<td>
									<label>GENDER</label>		
									</td>
									<td>
									<select class="input-large" name="gender" id="gender">
									<option></option>
									<option value="MEN" <?php if($gender=='MEN') echo 'selected';?>>MEN</option>
									<option value="WOMEN" <?php if($gender=='WOMEN') echo 'selected';?>>WOMEN</option>
									<option value="BOYS" <?php if($gender=='BOYS') echo 'selected';?>>BOYS</option>
									<option value="GIRLS" <?php if($gender=='GIRLS') echo 'selected';?>>GIRLS</option>
									</select>
									</td>
									</tr>
									<tr>
									<td>
									<label>SHOE STYLE</label>		
									</td>
									<td>
									<select class="input-large" name="shoe_style" id="shoe_style">
									<option></option>
									<option value="SANDEL" <?php if($shoe_style=='SANDEL') echo 'selected';?>>SANDEL</option>
									<option value="SHOE" <?php if($shoe_style=='SHOE') echo 'selected';?>>SHOE</option>
									</select>
									</td>
								</tr>
								<tr>
									<td>
									<label>SEASON OF LAST</label>		
									</td>
									<td>
									<select class="input-small" name="season" id="l_season">
									<option></option>
									<option value="SS" <?php if($season=='SS') echo 'selected';?>>SS</option>
									<option value="AW" <?php if($season=='AW') echo 'selected';?>>AW</option>
									</select>
									<select class="input-small" name="season_year" id="l_season_year">
									<option></option>
									<?php 
									$i=10;//date("y")-1;
									$j=25;//date("y")+2;
									for($i;$i<($j);$i++){
									echo '<option value="'.$i.'"'.($season_year==$i? "selected":"").' >'.$i.'</option>';
									}
									?>
									</select>



									</td>
								</tr>

								<tr>
									<td>
									<label>Status</label>		
									</td>
									<td>
									<input type="radio" name="status" id="status" value="1" <?php if($status=="1") echo "checked";?> >Active
									<input type="radio" name="status" id="status" value="0" <?php if($status=="0") echo "checked";?>>Inactive
									</td>
								</tr>
								
							</table>
						</div>

						<div calss="col-md-5">
						<a class="fancybox cloud-zoom" rel="gallery1" href="article_image/<?php echo $apex_sales_part;?>.jpg"> 
							<img class="img-thumbnail pull-left" src="article_image/<?php echo $apex_sales_part;?>.jpg" onerror="this.src='images/gallery.png';" style="max-height: 150px; width:auto;" id="article_pic"/>
						</a>
							<input type="file" name="article_picture" id="article_picture" accept="image/*"/>
						</div>
					</div>
				</div>
				<div class="panel-footer">
					<input type="hidden" name="id" value="<?php echo $id; ?>">
									<button type="submit" id="submit" value="Update"  onKeyPress="return disableEnterKey(event)" data-confirm="Are you sure you want to submit the form?">Update</button>
									
				</div>
			</div>
			</div>
		</div>
		</div>
	</div>
</div>
</form>
	
		
	<?php
	
	}	
		
	}	
}




/**
* Last Edit Form End
* 
*/



/**
* Last Edit Qyery Start
* 
*/

function last_update_qry(){
	
	
	if($_SESSION['prevFormID'] == $_POST['user_from_id']):
		$msg= "Form Already Submitted ";
		message($msg);
		return false;
	endif;
	$_SESSION['prevFormID'] = $_POST['user_from_id'];
	

	include('admin/connection.php');
	$Return = odbc_autocommit($conn_db, FALSE);
	
	$id=$_POST['id'];
	$apex_sales_part=$_POST['apex_sales_part'];
	$old_apex_article=$_POST['old_apex_article'];
	$last=$_POST['last'];
	$last_part_code=$_POST['last_part_code'];
	$season=$_POST['season'];
	$season_year=$_POST['season_year'];
	$status=$_POST['status'];
	$user_id= $_SESSION["SESS_MEMBER_ID"];
	$entry_date= date('Y-m-d H:i:s');
	$updateUser='Update By'.$user_id;
	if(isset($_POST['id'])){
		
		$sql="
				UPDATE [tbl_article_last]
		   SET [last] = '$last'
			  ,[apex_sales_part] = '$apex_sales_part'
			  ,[old_apex_article] = '$old_apex_article'
			  ,[last_part_code]='$last_part_code'
			  ,[season]='$season'
			  ,[season_year]='$season_year'
			  ,[status] = $status
			  ,[entry_date] = '$entry_date'
			  ,[user_id] = '$updateUser'
		 WHERE [id]=$id
				   ";
		
	odbc_exec($conn_db,$sql);


		   	if(isset($_FILES['article_picture'])){
		   		$name=basename( $_FILES['article_picture']['name']);
				if(strlen($name)>0){
					
					$ext = explode('.', basename( $_FILES['article_picture']['name']));
					$target_path = "article_image/";
					$target_path = $target_path .$apex_sales_part.".jpg";
					if(move_uploaded_file($_FILES['article_picture']['tmp_name'], $target_path)) {
					}
				}
			}
	
		if (!odbc_error())
			{
			odbc_commit($conn_db);
		//	echo '<script language="javascript">	alert("Last '.$last.' Save Successfully");	</script>';
			echo '<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Success!!</strong> Last '.$last.' Update successfully. </div>';
			}
		else
			odbc_rollback($conn_db);
		odbc_close($conn_db);
	}

	
}


/**
* Last Edit Qyery End
* 
*/

?>

 <script type="text/javascript">
		
            $(function($) {
		
				$('#sales_part').on("change",function(){
					var src = $(this).val();
					
						 $.ajax({                                      
							  url: 'ajax.php',                  //the script to call to get data          
							  type:'POST',
							 data:  { name:src, chk:"article" },          //you can insert url argumnets here to pass to api.php
															   //for example "id=5&parent=6"
							  dataType: 'json',                //data format      
							  success: function(data)          //on recieve of reply
							  {
								console.log(data);
								if(data){
								var x = data.old;           //get name
								var y = data.rtnlast;           //get name
								var l_season=data.season;
								var l_season_year=data.season_year;
								var imgsrc='http://172.16.1.7/oms/article_image/'+src+'.jpg';
								alert(imgsrc);
								$("#article_pic").attr('src',imgsrc);
								
								
								$("#message1").html("<div class='alert alert-info text-left'><span class='label label-warning'><storng>  Info :</strong></span><i> Article <span class='label label-success'><storng>" + src +"</strong></span> is available in article list with Last  <span class='label label-success'><storng>"+ y +"</strong></span>.</i></div>");
								}else{
								$("#message1").html("");
								}
							  } 
							  
							});	
							seasonoflast(src)
							
				});

				$("body").on("change","#article_picture",function(){
					ImgReadURL(this,"article_pic");
				});

			    function ImgReadURL(input,target) {
				        if (input.files && input.files[0]) {
				            var reader = new FileReader();
				            
				            reader.onload = function (e) {
				                $('#'+target).attr('src', e.target.result);
				            }
				            
				            reader.readAsDataURL(input.files[0]);
				        }
				    }

			

			$( "#sales_part" ).keyup(function( ) {
				var src = $(this).val();
				seasonoflast(src)
			});



			
			function seasonoflast(src){
				 $.ajax({                                      
							  url: 'ajax.php',                  //the script to call to get data          
							  type:'POST',
							 data:  { name:src, chk:"last" },          //you can insert url argumnets here to pass to api.php
															   //for example "id=5&parent=6"
							  dataType: 'json',                //data format      
							  success: function(data)          //on recieve of reply
							  {
								console.log(data);
								if(data){
								var x = data.old;           //get name
								var y = data.rtnlast;           //get name
								var last_part_code=data.last_part_code;
								var l_season=data.season;
								var l_season_year=data.season_year;
								$('#l_season').val(l_season);
								$('#l_season_year').val(l_season_year);
								$('#last').val(y);
								$('#last_message').html('<i class="fa fa-angle-double-left"></i> This is a suggest value. Please check.');
								}
							  } 

							 
							});	
			}


    
			
			
				
			});
	</script>


<?php

function article_image_pull_from_idl(){

	include "admin/connection.php";


	$sql="SELECT  * FROM tbl_article_last";

	$r=odbc_exec($conn_db, $sql);

	$i=0;

	while(odbc_fetch_row($r)){

		$article=odbc_result($r, "apex_sales_part");

		$file_name=$article.".jpg";
		$file_path="article_image/".$file_name;
		if(!file_exists($file_path)){

			$url="http://192.168.8.100/scheduler/article_test.php?token=get_image&apex_sales_part=".$article;
			$content = file_get_contents($url);


			if( strlen($content)>1){

				$i++;

				$fp = fopen($file_path, "w");
				fwrite($fp, $content);
				fclose($fp);

			//	echo "<br/>".$i." - ". $article;
			}
		}
	} // end existing file check
		echo "Total Pulled image : ".$i;
}



function product_index_search(){
	include("admin/connection.php");

?>

<div class="sidebar">
	<ul>
		<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
	</ul>
</div>


<form method="POST" action="home.php" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="product_index_search_submit">
		<input type="hidden" name="action" value="Save">
<div class="main-area">
	<div class="table-content">
		<div class="row-fluid">
			<div class="col-md-3">
			<div class="widget">
				<div class="widget-title">
					Search Article
					<button type="submit" class="pull-right btn">Search</button>
				</div>
				<div class="padded">


					<label> <input type="checkbox" name="chk_apex_sales_part">Apex Sales Part </label>
					<!-- <input type="text" name="apex_sales_part" class="form-control"> -->
										<select name="apex_sales_part" class="select_two" style="width:100%">
						<option></option>
						<?php 
						$s=odbc_exec($conn_db, "SELECT distinct  apex_sales_part FROM tbl_product_index ORDER BY apex_sales_part");
						while (odbc_fetch_row($s)) {
							echo '<option>'.odbc_result($s,"apex_sales_part").'</option>';
							
						}
						 ?>
						
					</select>


										<label><input type="checkbox" name="chk_last">Last </label>
					<!-- <input type="text" name="last" class="form-control"> -->
					<select name="last" class="select_two" style="width:100%">
						<option></option>
						<?php 
						$s=odbc_exec($conn_db, "SELECT distinct  last FROM tbl_product_index ORDER BY last");
						while (odbc_fetch_row($s)) {
							echo '<option>'.odbc_result($s,"last").'</option>';
							
						}
						 ?>
						
					</select>


					<label><input type="checkbox" name="chk_gender"> Gender</label>
					<select name="gender"  class="select_two" style="width:100%">
						<option></option>
						<?php 
						$s=odbc_exec($conn_db, "SELECT distinct  gender FROM tbl_product_index ORDER BY gender");
						while (odbc_fetch_row($s)) {
							echo '<option>'.odbc_result($s,"gender").'</option>';
							
						}
						 ?>
						
					</select>

					<label><input type="checkbox" name="chk_construction"> Construction</label>
					<select name="construction"  class="select_two" style="width:100%">
						<option></option>
						<?php 
						$s=odbc_exec($conn_db, "SELECT distinct  construction FROM tbl_product_index ORDER BY construction");
						while (odbc_fetch_row($s)) {
							echo '<option>'.odbc_result($s,"construction").'</option>';
							
						}
						 ?>
						
					</select>


					<label> <input type="checkbox" name="chk_shoe_category"> Shoe Category</label>
					<select name="shoe_category"  class="select_two" style="width:100%">
						<option></option>
						<?php 
						$s=odbc_exec($conn_db, "SELECT distinct shoe_category shoe_category FROM tbl_product_index ORDER BY shoe_category");
						while (odbc_fetch_row($s)) {
							echo '<option>'.odbc_result($s,"shoe_category").'</option>';
							
						}
						 ?>
						
					</select>



					<label> <input type="checkbox" name="chk_outsole_material"> Outsole Material</label>
					<select name="outsole_material"  class="select_two" style="width:100%">
						<option></option>
						<?php 
						$s=odbc_exec($conn_db, "SELECT distinct  outsole_material FROM tbl_product_index ORDER BY outsole_material");
						while (odbc_fetch_row($s)) {
							echo '<option>'.odbc_result($s,"outsole_material").'</option>';
							
						}
						 ?>
						
					</select>


					<label> <input type="checkbox" name="chk_source"> Source</label>
					<select name="source"  class="select_two" style="width:100%">
						<option></option>
						<?php 
						$s=odbc_exec($conn_db, "SELECT distinct  source FROM tbl_product_index ORDER BY source");
						while (odbc_fetch_row($s)) {
							echo '<option>'.odbc_result($s,"source").'</option>';
							
						}
						 ?>
						
					</select>

				</div>
			</div>
		</div>
	</div>
	</div>
</div>
</form>

<script type="text/javascript">
	$("document").ready(function(){
		$(".select_two").select2();
	})
</script>

<?php
}


function product_index_search_submit(){

	?>


<div class="sidebar">
	<ul>
		<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
	</ul>
</div>

<div class="main-area">
	<div class="table-content">
		<div class="row-fluid">
			<div class="col-md-12">
			<div class="widget">
				<div class="widget-title">
					<a href="home.php?m=product_index_search" class=" btn">Back to Search</a>
					Search Result
					<a href="product_index_excel_download.php" class="btn pull-right">Excel Download</a>
					
				</div>
				<div class="padded">


	<?php


$condition="";

if(isset($_POST["chk_gender"])){
	$gender=$_POST["gender"];
	$condition.="AND gender='$gender' ";
}

if(isset($_POST["chk_construction"])){
	$construction=$_POST["construction"];
	$condition.="AND construction='$construction' ";
}

if(isset($_POST["chk_shoe_category"])){
	$shoe_category=$_POST["shoe_category"];
	$condition.="AND shoe_category='$shoe_category' ";
}

if(isset($_POST["chk_outsole_material"])){
	$outsole_material=$_POST["outsole_material"];
	$condition.="AND outsole_material='$outsole_material' ";
}

if(isset($_POST["chk_source"])){
	$source=$_POST["source"];
	$condition.="AND source='$source' ";
}


if(isset($_POST["chk_last"])){
	$last=$_POST["last"];
	$condition.="AND last='$last' ";
}


if(isset($_POST["chk_apex_sales_part"])){
	$apex_sales_part=$_POST["apex_sales_part"];
	$condition.="AND apex_sales_part='$apex_sales_part' ";
}




include('admin/connection.php');


$sql="SELECT * FROM tbl_product_index WHERE sl>0 $condition";

$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']="PRODUCT_INDEX";
$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$sql;

$rs=odbc_exec($conn_db,$sql);
	
	if(!$rs)
		{exit("Error in SQL".$rs);}
	$count=odbc_num_rows($rs);
	if($count>0){

		echo "<table class='table table-bordered table-condensed datatable' id='datatable-1'>";
		echo "<thead><tr><th>ID</th>";
		echo "<th>Apex Sales Part</th>";
		echo "<th>Last</th>";
		echo "<th>Gender</th>";
		echo "<th>Construction</th>";
		echo "<th>Shoe Category</th>";
		echo "<th>Outsole Material</th>";
		echo "<th>Source</th>";
		echo "<th>Image</th>";
		echo "<th>Action</th>";
		echo "</tr>";
		echo "</thead>";
		echo "<tbody>";
		$sl=1;
		 while (odbc_fetch_row($rs))
            {
        
			
			$sl= odbc_result($rs,"sl");
			$apex_sales_part= odbc_result($rs,"apex_sales_part");
			$gender= odbc_result($rs,"gender");
			$last= odbc_result($rs,"last");
			$construction= odbc_result($rs,"construction");
			$shoe_category= odbc_result($rs,"shoe_category");
			$outsole_material= odbc_result($rs,"outsole_material");
			$source= odbc_result($rs,"source");
				  
    	  echo  '<tr><td>'.$sl.'</td>';
		  echo  '<td>'.$apex_sales_part.'</td>';		
		  echo  '<td>'.$last.'</td>';
		  echo  '<td>'.$gender.'</td>';
		  echo  '<td>'.$construction.'</td>';
		  echo  '<td>'.$shoe_category.'</td>';
		  echo  '<td>'.$outsole_material.'</td>';
		  echo  '<td>'.$source.'</td>';

		  $url="article_image/".$apex_sales_part.".jpg";
			

		  ?><td>

			<a class="fancybox cloud-zoom" rel="gallery1" href="<?php echo $url;?>"> 
				<img alt="" class="thumbnail img-responsive blah" src="<?php echo $url;?>"  style="max-height: 50px; width:auto;" onerror="this.src='images/gallery.png';" id="article_pic" />

			</a>

		  	<!-- <img class="img-thumbnail" /> --></td>
		  <!-- onerror="this.src='images/gallery.png';" -->
		  <?php
		  echo  '<td><a class="btn" href=home.php?m=product_index_edit&sl='.$sl.'> Edit </a></td></tr>';
		  $sl++;
		}
	
	echo '</tbody></table>';
	}else{
		echo '<div class="alert alert-info"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Sorry!</strong> No Result Found </div>';
	}

?>

</div>
</div>
</div>
</div>
</div>
<?php

	
}


function product_index_edit(){
	include "admin/connection.php";

	$sl=$_GET["sl"];

	$sql="SELECT * FROM tbl_product_index WHERE sl=$sl";
	$rs=odbc_exec($conn_db, $sql);

	$sl= odbc_result($rs,"sl");
	$apex_sales_part= odbc_result($rs,"apex_sales_part");
	$gender= odbc_result($rs,"gender");
	$last= odbc_result($rs,"last");
	$construction= odbc_result($rs,"construction");
	$shoe_category= odbc_result($rs,"shoe_category");
	$outsole_material= odbc_result($rs,"outsole_material");
	$source= odbc_result($rs,"source");
				  				  

?>

<div class="sidebar">
	<ul>
		<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
	</ul>
</div>


<form method="POST" action="home.php" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="product_index_edit_submit">
		<input type="hidden" name="sl" value="<?php echo $sl;?>">
		
<div class="main-area">
	<div class="table-content">
		<div class="row-fluid">
			<div class="col-md-offset-3 col-md-6">
			<div class="widget">
				<div class="widget-title">
					<a href="home.php?m=product_index_search" class="btn">Back to Search</a>
					Product Index Edit
					
					<button type="submit" class="pull-right btn">Update</button>
				</div>
				<div class="padded">

					<table>
						<tr>
							<td>Gender</td>
							<td>
								<select name="gender">
									<option></option>
									<?php 
						$s=odbc_exec($conn_db, "SELECT distinct  gender FROM tbl_product_index ORDER BY gender");
						while (odbc_fetch_row($s)) {
							echo '<option '.((odbc_result($s,"gender")==$gender)? "selected":"").'>'.odbc_result($s,"gender").'</option>';
							
						}
						 ?>
										
								</select>
							</td>

							<td> Construction</td>
							<td>
								<select name="construction">
									<option></option>
						<?php 
						$s=odbc_exec($conn_db, "SELECT distinct  construction FROM tbl_product_index ORDER BY construction");
						while (odbc_fetch_row($s)) {
							echo '<option '.((odbc_result($s,"construction")==$construction)? "selected":"").'>'.odbc_result($s,"construction").'</option>';
							
						}
						 ?>
						
									
								</select>
							</td>
						</tr>
						<tr>
							<td>Shoe Category</td>
							<td>
								<select name="shoe_category">
									<option></option>
												<?php 
						$s=odbc_exec($conn_db, "SELECT distinct  shoe_category FROM tbl_product_index ORDER BY shoe_category");
						while (odbc_fetch_row($s)) {
							echo '<option '.((odbc_result($s,"shoe_category")==$shoe_category)? "selected":"").'>'.odbc_result($s,"shoe_category").'</option>';
							
						}
						 ?>
						
						
						
					</select>


							</td>
							<td>Outsole Material</td>
							<td>
								<select name="outsole_material">
												<option></option>
						
												<?php 
						$s=odbc_exec($conn_db, "SELECT distinct  outsole_material FROM tbl_product_index ORDER BY outsole_material");
						while (odbc_fetch_row($s)) {
							echo '<option '.((odbc_result($s,"outsole_material")==$outsole_material)? "selected":"").'>'.odbc_result($s,"outsole_material").'</option>';
							
						}
						 ?>
						
									
								</select>
							</td>

						</tr>
						<tr>
							<td>Source</td>
							<td>
								<select name="source">
									<option></option>
						<?php 
						$s=odbc_exec($conn_db, "SELECT distinct  source FROM tbl_product_index ORDER BY source");
						while (odbc_fetch_row($s)) {
							echo '<option '.((odbc_result($s,"source")==$source)? "selected":"").'>'.odbc_result($s,"source").'</option>';
							
						}
						 ?>
						
								</select>
							</td>
							<td></td>
							<td>

							</td>

						</tr>
						<tr>
							<td>Last</td>
							<td>
								<input type="text" name="last" value="<?php echo $last;?>" class="form-control">
							</td>
							<td>Apex Sales Part</td>
							<td>
							<input type="text" name="apex_sales_part" class="form-control"  value="<?php echo $apex_sales_part;?>">
							</td>

						</tr>
					</table>
					



				</div>
				
			</div>
		</div>
	</div>
	</div>
</div>
</form>

<?php
}

function product_index_edit_submit(){

	include "admin/connection.php";

	$sl=$_POST["sl"];
	$gender=$_POST["gender"];
	$construction=$_POST["construction"];
	$shoe_category=$_POST["shoe_category"];
	$outsole_material=$_POST["outsole_material"];
	$source=$_POST["source"];
	$last=$_POST["last"];
	$apex_sales_part=$_POST["apex_sales_part"];

	$sql="UPDATE tbl_product_index
		SET
		gender='$gender',
		construction='$construction',
		shoe_category='$shoe_category',
		outsole_material='$outsole_material',
		source='$source',
		last='$last',
		apex_sales_part='$apex_sales_part'
		wHERE sl=$sl;
	";

	odbc_exec($conn_db, $sql);

	if(!odbc_error())
		message("Update Successfully");




}



?>
