
<?php 
 require_once('../../admin/auth.php');
 $user_id=$_SESSION['SESS_MEMBER_ID'];

include('../../admin/connection.php');
include('../../include/function_common.php');


/* Mark all mail as read start */

if(isset($_GET['status_change']) && $_GET['status_change']=="email_status_change" && isset($_GET['key']) && $_GET['key']=="read_all"){
 $user_id=$_SESSION['SESS_MEMBER_ID'];

  $d_time= date('Y-m-d H:i:s');
 $sql=" UPDATE tbl_email_status
		SET e_status=2
		, e_update='$d_time'
		WHERE e_receiver_id='$user_id' 
		AND e_status=1
		";
  
odbc_exec($conn_db,$sql);

echo "done";

}

/* Mark all mail as read END */



/* Email Status Change */

if(isset($_GET['status_change']) && $_GET['status_change']=="email_status_change" && isset($_GET['email_id'])){
 $user_id=$_SESSION['SESS_MEMBER_ID'];
 $email_code=$_GET['email_id'];
  $d_time= date('Y-m-d H:i:s');
 $sql="UPDATE tbl_email_status
		SET e_status=2
		WHERE e_receiver_id='$user_id' 
		AND e_status=1
		AND e_code='$email_code'
		";
  
odbc_exec($conn_db,$sql);

$sql="select * from tbl_email where e_code in(select e_code from tbl_email_status where e_receiver_id='$user_id' and e_status=1)";
  
$rs=odbc_exec($conn_db,$sql);
$count=odbc_num_rows($rs);	
/* if($count>0){
echo "You have more ". $count ."unread notification.";
} */

 $user_id=$_SESSION['SESS_MEMBER_ID'];
 
  $email_code=$_GET['email_id'];
  
  $sql="select * from tbl_email where e_code ='$email_code'";
  
  $rs=odbc_exec($conn_db,$sql);
							while(odbc_fetch_row($rs)){
								$e_from=strtoupper(odbc_result($rs,"e_from"));
								$e_sub=odbc_result($rs,"e_sub");
								$e_body=odbc_result($rs,"e_body");
								
							}	
							?>
  
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
	  
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"> &times;</span></button>
		<h4 class="modal-title" id="myModalLabel"> <?php echo $e_sub; ?> </h4>
        
      </div>
      <div class="modal-body">

		<?php echo $e_body; ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <!--button type="button" class="btn btn-primary">Save changes</button-->
      </div>
    </div>
  </div>

<?php
	exit;	
	
}


if(isset($_GET['notify_menu']) && $_GET['notify_menu']=='notify_menu'){
	
 $user_id=$_SESSION['SESS_MEMBER_ID'];
 $sql="select a.*, b.user_id as sender_id, b.user_name  from tbl_email a, tbl_user b where a.e_from=b.user_email AND a.e_code in(select e_code from tbl_email_status where e_receiver_id='$user_id' and e_status=1)";
  
  $rs=odbc_exec($conn_db,$sql);
  $count=odbc_num_rows($rs);
							
?>



						<a class="btn dropdown-toggle" data-toggle="dropdown" href="#">
							<i class="fa fa-envelope"></i>
							<?php if($count>0){
								echo '<span class="number">'. $count.'</span>';
							}
							?>
						</a>

						<ul class="dropdown-menu messages">
							<li>
								<span class="dropdown-menu-title">You have <?php if($count>0){ echo $count;} else{ echo " no ";}?> now messages</span>
							</li>
							<?php
							while(odbc_fetch_row($rs)){
								$e_from=strtolower(odbc_result($rs,"e_from"));
								$e_sub=odbc_result($rs,"e_sub");
								//$e_sender=strtoupper(ReturnFieldValue("tbl_user","user_email='$e_from'","user_id"));
								$e_body=odbc_result($rs,"e_body");
								$e_code=odbc_result($rs,"e_code");
								$sender_id=odbc_result($rs,"sender_id");
								$sender_name=odbc_result($rs,"user_name");

								$e_date=time_elapsed_string(strtotime(odbc_result($rs,"entry_date")));

								
								echo '<li>

								 <a href="#" id="'.$e_code.'" class="email_details">
									<span class="avatar"><img src="../images/'.$sender_id.'.jpg" alt="Avatar"></span>
									<span class="header">
										<span class="from">
									    	'.$sender_name.'
									     </span>
										<span class="time">
									    	'.$e_date.'
									    </span>
									</span>
                                    <span class="message">
                                        '.$e_sub.'
                                    </span>  
                                </a>


									</li>';

							
                          		
							}
							?>

							<li>
                        		<a class="dropdown-menu-sub-footer"  id="all_email_list" >View all messages</a>
							</li>	
						</ul>


<?php

} // Notification Menu


if(isset($_GET['all_email_list']) && $_GET['all_email_list']=="all_email_list" ){

?>
							
<!-- Modal -->
<div class="modal  fade modal-email" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">NOTIFICATON</h4>
      </div>
      <div class="modal-body">
	<div id="read_all" class="btn btn-danger">Mark All as Read</div>
	
        <table class="table table-condensed table-hover table-heading table-datatable" id="datatable-2">
  <thead>
    <tr>
      <th class="span1"></th>
      <th class="span2"></th>
      
      <th class="span9"></th>
	  <th class="span1"></th>
      
    </tr>
  </thead>
  <tbody>
  
  <?php
  
   $user_id=$_SESSION['SESS_MEMBER_ID'];
  $sql=" SELECT a.*, b.*, c.* from
		tbl_email_status a
		left join
		tbl_email b
		on a.e_code=b.e_code
		left join
		tbl_user c
		on b.e_from=c.user_email
		where a.e_receiver_id='$user_id'
		order by entry_date desc";
 
  $rs=odbc_exec($conn_db,$sql);
							while(odbc_fetch_row($rs)){
								$e_from=strtolower(odbc_result($rs,"e_from"));
								//$e_sender=strtoupper(ReturnFieldValue("tbl_user","user_email='$e_from'","user_id"));
								$e_sender=odbc_result($rs,"user_id");
								$e_receiver_id=odbc_result($rs,"e_receiver_id");
								$e_sub=odbc_result($rs,"e_sub");
								$e_body=odbc_result($rs,"e_body");
								$e_status=odbc_result($rs,"e_status");
								$e_code=odbc_result($rs,"e_code");
								$e_update=date('jS F Y H:i:s',strtotime(odbc_result($rs,"e_update")));
								$e_date=date('d-M-Y',strtotime(odbc_result($rs,"entry_date")));
								
								$e_date=time_elapsed_string(strtotime(odbc_result($rs,"entry_date")));
								
								if($e_status==1){
								echo '
								    <tr class="email_all active danger" id="'.$e_code.'" >
									  <td> <a href="#"><i class="icon-star-empty"></i></a></td>
									  <td><strong>'.$e_sender.'</storng></td>
									   <td><strong> '.$e_sub.' </storng></td>
									  <td><span class="label label-warning pull-right"> '.$e_date.' </span></td>
									 
									  
									</tr>
								';}else{
									echo '
								    <tr class="email_all primary" id="'.$e_code.'" title="'.$e_update.'">
									  <td> <a href="#"><i class="icon-star-empty"></i></a></td>
									  <td>'.$e_sender.'</td>
									    <td> '.$e_sub.' </td>
									  <td><span class="label label-success pull-right"> '.$e_date.' </span></td>
									
									  
									</tr>
								';
								}
								
							}
							?>
  
		  </tbody>
		</table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <!--button type="button" class="btn btn-primary">Save changes</button-->
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
/*
// Run Datables plugin and create 3 variants of settings
function AllTables(){
	TestTable1();
	TestTable2();
	TestTable3();
	TestTable4();
//	LoadSelect2Script(MakeSelect2);
}
$(document).ready(function() {
	// Load Datatables and run plugin on tables 
	LoadDataTablesScripts(AllTables);
	// Add Drag-n-Drop feature
	//WinMove();
	
});
*/

$(document).ready(function(){
	$("#datatable-2").dataTable();
});

</script>

            
<?php
	exit;
}


if(isset($_GET['check'])){
 $user_id=$_SESSION['SESS_MEMBER_ID'];
$sql="select * from tbl_email where e_code in(select e_code from tbl_email_status where e_receiver_id='$user_id' and e_status=1)";
  
$rs=odbc_exec($conn_db,$sql);
$count=odbc_num_rows($rs);	

echo $count;
exit;	
}

//include('../include/function_common.php');


function time_elapsed_string($ptime)
{
    $etime = time() - $ptime;

    if ($etime < 1)
    {
        return '0 seconds';
    }

    $a = array( 365 * 24 * 60 * 60  =>  'year',
                 30 * 24 * 60 * 60  =>  'month',
                      24 * 60 * 60  =>  'day',
                           60 * 60  =>  'hour',
                                60  =>  'minute',
                                 1  =>  'second'
                );
    $a_plural = array( 'year'   => 'years',
                       'month'  => 'months',
                       'day'    => 'days',
                       'hour'   => 'hours',
                       'minute' => 'minutes',
                       'second' => 'seconds'
                );

    foreach ($a as $secs => $str)
    {
        $d = $etime / $secs;
        if ($d >= 1)
        {
            $r = round($d);
            return $r . ' ' . ($r > 1 ? $a_plural[$str] : $str) . ' ago';
        }
    }
}
?>			

			



