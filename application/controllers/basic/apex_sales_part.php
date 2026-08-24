<?php
class Apex_sales_part extends CI_Controller {
	
	public function __construct() {
		parent::__construct ();
		$this->load->library ( 'session' );
		$this->load->model('basic/apex_sales_part_m');
		
		if (! $this->session->userdata ( 'isLoggedIn' )) {
			redirect ( '/login/show_login' );
		}
	}
	function index() {
	}
	
	function apex_sales_part_details_json(){
		$apex_sales_part=$_GET['apex_sales_part'];
		 if($apex_sales_part!=""){
		 $data = $this->apex_sales_part_m->apex_sales_part_detail($apex_sales_part);
	
			
		echo json_encode($data);
		return json_encode($data);
		 }
	}
	
	function knife_status_update_form(){
		
		$this->load->view ( 'header' );
		
		$data ['apex_sales_part'] = $this->apex_sales_part_m->apex_sales_part_detail();
		$this->load->view ( 'basic/apex_sales_part_knife_status_update_form.php', $data );
		
		$script ['scripts_to_load'] = array ('apex_sales_part.js');
		$this->load->view ( 'footer', $script );
	}
	
	function knife_status_update_submit(){
		
		$user_id = $_SESSION ['SESS_MEMBER_ID'];
		$update_by = $user_id . date ( "Y-m-d h:i:s" );
		if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
		$this->common->message ( "Form Already Submitted" );
		return false;
		endif;
		
		$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
		$apex_sales_part= trim ( $this->input->post ( 'apex_sales_part' ) );
		$knife_status= trim ( $this->input->post ( 'knife_status' ) );
		
		$data=array(
				'apex_sales_part'=>$apex_sales_part,
				'knife_status'=>$knife_status,
				'update_by'=>$update_by
		);
		$result = $this->apex_sales_part_m->knife_status_update( $data);
		$this->common->message ( $result );
		
		redirect ( base_url () . 'basic/apex_sales_part/knife_status_update_form' );
	}
	
	function om_order_summary() {
		$season = "SS";
		$season_year = 17;
		if (isset ( $_GET ['season'] ) && isset ( $_GET ['season_year'] )) {
			$season = $_GET ['season'];
			$season_year = $_GET ['season_year'];
		}
		$this->load->library ( 'table' );
		$tmpl = array (
				'table_open' => '<table class="table table-bordered table-condensed table-splited">'
		);
		$this->table->set_template ( $tmpl );
		$this->table->set_heading ( 'Year', 'Month', 'Total Order', 'Spec Qty', 'Spec Pending', 'Sample Appr', 'Sample Appr Pending', 'Spec with IB', 'Spec with OM', 'BOM Pending', 'Planned', 'Released' );
		$result = $this->dashboard_m->OM_summary ( $season, $season_year, "test" );
		echo $this->table->generate ( $result );
	}
}