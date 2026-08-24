<?php
class Inhouse extends CI_Controller {
	public function __construct() {
		parent::__construct ();
		$this->load->library ( 'session' );
		
		$this->load->model ( 'inspection/inspection_m' );
		$this->load->model ( 'user_m');
		$this->load->model('Common_m');
		if (! $this->session->userdata ( 'isLoggedIn' )) {
			redirect ( '/login/show_login' );
		}
	}
	function submission_check() {
		$user_id = $_SESSION ['SESS_MEMBER_ID'];
		
		if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
			?>
<script>
                $(function () {
                    alert("Form Already Submitted ");
                });
            </script>
<?php
			
			return false;
        endif;
		
		$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
	}
	function index() {
		$this->load->view ( 'header' );
		
		$this->load->view ( 'footer', $script );
		$script ['scripts_to_load'] = array (
				'inspection.js'
		);
		
	}
	function insp_calendar($year = null, $month = null) {
		$this->load->view ( 'header' );
		$this->load->model ( 'MyCalendar' );
		
		$data ['calendar'] = $this->MyCalendar->generate_cal ( $year, $month );
		$cal_data = array (
				15 => 'foo',
				17 => 'bar' 
		);
		
		$this->load->view ( 'calendar', $data, $cal_data );
		
		$script ['scripts_to_load'] = array (
				'inspection.js' 
		);
		$this->load->view ( 'footer', $script );
	}
	
	/**
	 * IB Inspection Entry Form
	 * 
	 * @param
	 *        	shop_order_no
	 *        	ajax return json result Order Details
	 */
	function shop_order_details() {
		$shop_order_no = $this->input->post ( 'shop_order_no' );
		$r = $this->inspection_m->shop_order_detail ( $shop_order_no );
		echo json_encode ( $r );
	}

	function get_shop_order_details() {

		echo $shop_order_no = $this->input->get ( 'shop_order_no' );
		$r = $this->inspection_m->shop_order_detail ( $shop_order_no );
		print_r($r);
		echo json_encode ( $r ,JSON_UNESCAPED_UNICODE);
	}
	
	/**
	 * INLINE INSPECTION
	 * INLINE INHOUSE INSPECTION
	 * Create Date : 19 04 2016
	 * Author : Abid
	 */
	function inline_inhouse_entry() {
		$this->load->view ( 'header' );
		$data ['qc_user']=$this->user_m->users("","QC");
		
		$data ['check_list'] = $this->inspection_m->check_area ();
		$data ['material_chk_area'] = $this->inspection_m->ins_material_checking_area ();
		$data ['Workmanship_chk_area'] = $this->inspection_m->ins_Workmanship_checking_area ();
		
		$this->load->view ( 'inspection/inline_inhouse_insp_entry', $data );
		
		$script ['scripts_to_load'] = array (
				'inspection.js' 
		);
		$this->load->view ( 'footer', $script );
	}
	/**
	 * Inline Inhouse Inspection Save
	 * 
	 */
	function inline_inhouse_insp_save() {
		$this->submission_check ();
		
		$insp_id = $this->inspection_m->next_insp_id ();
		
		$all = array ();
		$master = array ();
		$details = array ();
		
		$shop_order_no = trim ( $this->input->post ( 'shop_order_no' ) );
		$order_id = trim ( $this->input->post ( 'order_id' ) );
		
		
		$qc_name = trim ( $this->input->post ( 'qc_name' ) );
		$insp_no = trim ( $this->input->post ( 'insp_no' ) );
		$insp_date = trim ( $this->input->post ( 'insp_date' ) );
		$insp_qty = trim ( $this->input->post ( 'insp_qty' ) );
		$report_no = trim ( $this->input->post ( 'report_no' ) );
		$aql = trim ( $this->input->post ( 'aql' ) );
		$aql_critical = trim ( $this->input->post ( 'aql_critical' ) );
		$aql_major = trim ( $this->input->post ( 'aql_major' ) );
		$aql_minor = trim ( $this->input->post ( 'aql_minor' ) );
		$rslt_critical = trim ( $this->input->post ( 'rslt_critical' ) );
		$rslt_major = trim ( $this->input->post ( 'rslt_major' ) );
		$rslt_minor = trim ( $this->input->post ( 'rslt_minor' ) );
		
		$insp_result = trim ( $this->input->post ( 'insp_result' ) );
		$insp_remarks = trim ( $this->input->post ( 'insp_remarks' ) );
		
		$season=substr($shop_order_no, '-4');
		$serial=$this->Common_m->ReturnFieldValue("tbl_ins_master","insp_type='Inline Inhouse' AND active = 1 AND shop_order_no like '%$season'","count(shop_order_no) as row");
		$serial=str_pad($serial+1,4,"0",STR_PAD_LEFT);
		
		$step="";
		switch ($insp_no){
			case "1ST":
				$step="A";
			break;
			case "2ND":
				$step="B";
				break;
			case "3RD":
				$step="C";
				break;
			case "4TH":
				$step="D";
				break;
		}
		
		$report_no=$season.'-'.$serial.'-'.$step;
		
		$user_id = $this->session->userdata ( 'SESS_MEMBER_ID' );
		$entry_date = date ( "Y-m-d" );
		
		
		
		
		$path = './inspect_ovservation_file/inline_inhouse';
		$report_path = '';
		if (isset ( $_FILES ['report'] ) && $_FILES ['report'] ['name'] != "") {
			$file_name = uniqid ( $insp_id . "_R_" );
			$file_path = $this->file_upload ( $file, $file_name, $path );
		}
		
		$master = array (
				'insp_id' => $insp_id,
				'insp_type' => 'Inline Inhouse',
				'shop_order_no' => $shop_order_no,
				'order_id' => $order_id,
				'qc_name' => $qc_name,
				'insp_no' => $insp_no,
				'report_path' => $report_path,
				'insp_date' => $insp_date,
				'insp_qty' => $insp_qty,
				'report_no' => $report_no,
				'aql' => $aql,
				'aql_critical' => $aql_critical,
				'aql_major' => $aql_major,
				'aql_minor' => $aql_minor,
				'rslt_critical' => $rslt_critical,
				'rslt_major' => $rslt_major,
				'rslt_minor' => $rslt_minor,
				'insp_result' => $insp_result,
				'insp_remarks' => $insp_remarks,
				'active'=>'1',
				'user_id' => $user_id,
				'entry_date' => $entry_date 
		);
		
		$all ['master'] = $master;
		
		/**
		 * Material
		 */
		if(isset($_POST ['m_sl'])){
		foreach ( $_POST ['m_sl'] as $v => $i ) {
			$checking_area = $_POST ['m_check_area' . $i];
			$critical = $_POST ['m_critical' . $i];
			$major = $_POST ['m_major' . $i];
			$minor = $_POST ['m_minor' . $i];
			
			$file = 'm_input_file' . $i;
			$file_path = '';
			if (isset ( $_FILES [$file] ) && $_FILES [$file] ['name'] != "") {
				$file_name = uniqid ( $insp_id . "_M_" . $i . "_" );
				$file_path = $this->file_upload ( $file, $file_name, $path );
			}
			
			$m_data = array (
					'insp_id' => $insp_id,
					'shop_order_no' => $shop_order_no,
					'order_id' => $order_id,
					'area' => 'Material',
					'checking_area' => $checking_area,
					'critical' => $critical,
					'major' => $major,
					'minor' => $minor,
					'file_path' => $file_path,
					'user_id' => $user_id,
					'entry_date' => $entry_date 
			);
			
			$details [] = $m_data;
		}
		}
		/**
		 * Workmanship
		 */
		if(isset($_POST ['w_sl'])){
		foreach ( $_POST ['w_sl'] as $v => $i ) {
			$checking_area = $_POST ['w_check_area' . $i];
			$critical = $_POST ['w_critical' . $i];
			$major = $_POST ['w_major' . $i];
			$minor = $_POST ['w_minor' . $i];
			
			$file = 'w_input_file' . $i;
			$path = './inspect_ovservation_file/inline_inhouse';
			$file_path = '';
			if (isset ( $_FILES [$file] ) && $_FILES [$file] ['name'] != "") {
				$file_name = uniqid ( $insp_id . "_W_" . $i . "_" );
				$file_path = $this->file_upload ( $file, $file_name, $path );
			}
			
			$w_data = array (
					'insp_id' => $insp_id,
					'shop_order_no' => $shop_order_no,
					'order_id' => $order_id,
					'area' => 'Workmanship',
					'checking_area' => $checking_area,
					'critical' => $critical,
					'major' => $major,
					'minor' => $minor,
					'file_path' => $file_path,
					'user_id' => $user_id,
					'entry_date' => $entry_date 
			);
			$details [] = $w_data;
		}
		}
		$all ['details'] = $details;
		
		
		$result = $this->inspection_m->inline_insp_save ( $all );
		
		$this->common->message ( $result );
		
		redirect ( 'inspection/inhouse/inline_inhouse_entry' );
	}
	function insp_list() {
		$this->load->view ( 'header' );
		
		$data ['inline_inhouse'] = $this->inspection_m->ins_inline_inhouse_list ( "Inline Inhouse" );
		$data ['control'] = "inhouse";
		$this->load->view ( 'inspection/ins_list', $data );
		
		$script ['scripts_to_load'] = array (
				'inspection.js' 
		);
		$this->load->view ( 'footer', $script );
	}
	function insp_update_form() {
		$this->load->view ( 'header' );
		$insp_id = $this->uri->segment ( '5' );
		$data ['qc_user']=$this->user_m->users("","QC");
		$data ['inline_inhouse'] = $this->inspection_m->inline_insp_data ( $insp_id );
		$data ['material_chk_area'] = $this->inspection_m->ins_material_checking_area ();
		$data ['Workmanship_chk_area'] = $this->inspection_m->ins_Workmanship_checking_area ();
		
		$this->load->view ( 'inspection/inline_inhouse_insp_update', $data );
		
		$script ['scripts_to_load'] = array (
				'inspection.js' 
		);
		$this->load->view ( 'footer', $script );
	}
	function inline_insp_update() {
		$all = array ();
		$master = array ();
		$details = array ();
		
		$this->submission_check ();
		
		$insp_id = trim ( $this->input->post ( 'insp_id' ) );
		$all ['insp_id'] = $insp_id;
		
		$shop_order_no = trim ( $this->input->post ( 'shop_order_no' ) );
		$order_id = trim ( $this->input->post ( 'order_id' ) );
		
		$qc_name = trim ( $this->input->post ( 'qc_name' ) );
		$insp_no = trim ( $this->input->post ( 'insp_no' ) );
		$insp_date = trim ( $this->input->post ( 'insp_date' ) );
		$insp_qty = trim ( $this->input->post ( 'insp_qty' ) );
		$report_no = trim ( $this->input->post ( 'report_no' ) );
		$report_path = trim ( $this->input->post ( 'report_path' ) );
		
		$aql = trim ( $this->input->post ( 'aql' ) );
		$aql_critical = trim ( $this->input->post ( 'aql_critical' ) );
		$aql_major = trim ( $this->input->post ( 'aql_major' ) );
		$aql_minor = trim ( $this->input->post ( 'aql_minor' ) );
		$rslt_critical = trim ( $this->input->post ( 'rslt_critical' ) );
		$rslt_major = trim ( $this->input->post ( 'rslt_major' ) );
		$rslt_minor = trim ( $this->input->post ( 'rslt_minor' ) );
		
		$insp_result = trim ( $this->input->post ( 'insp_result' ) );
		$insp_remarks = trim ( $this->input->post ( 'insp_remarks' ) );
		
		$user_id = $this->session->userdata ( 'SESS_MEMBER_ID' );
		$entry_date = date ( "Y-m-d" );
		
		$step="";
		switch ($insp_no){
			case "1ST":
				$step="A";
				break;
			case "2ND":
				$step="B";
				break;
			case "3RD":
				$step="C";
				break;
			case "4TH":
				$step="D";
				break;
		}
		$season=substr($shop_order_no, '-4');
		$rp_season=substr($report_no, 0,4);
		
		if($season==$rp_season){
			if(substr_count($report_no,'-')==2)
				$report_no= substr($report_no, 0,10).$step;
		}else{
			$serial=$this->Common_m->ReturnFieldValue("tbl_ins_master","insp_type='Inline Inhouse' AND active = 1 AND shop_order_no like '%$season'","count(shop_order_no) as row");
			$serial=str_pad($serial+1,4,"0",STR_PAD_LEFT);
			$report_no=$season.'-'.$serial.'-'.$step;
		}
		
		$path = './inspect_ovservation_file/inline_inhouse';
		
		if (isset ( $_FILES ['report'] ) && $_FILES ['report'] ['name'] != "") {
			$file_name = uniqid ( $insp_id . "_R_" );
			$file_path = $this->file_upload ( $file, $file_name, $path );
		}
		
		$master = array (
				'insp_id' => $insp_id,
				'shop_order_no' => $shop_order_no,
				'order_id' => $order_id,
				'qc_name' => $qc_name,
				'insp_no' => $insp_no,
				'report_path' => $report_path,
				'insp_date' => $insp_date,
				'insp_qty' => $insp_qty,
				'report_no' => $report_no,
				'aql' => $aql,
				'aql_critical' => $aql_critical,
				'aql_major' => $aql_major,
				'aql_minor' => $aql_minor,
				'rslt_critical' => $rslt_critical,
				'rslt_major' => $rslt_major,
				'rslt_minor' => $rslt_minor,
				'insp_result' => $insp_result,
				'insp_remarks' => $insp_remarks,
				'user_id' => $user_id,
				'entry_date' => $entry_date 
		);
		
		$all ['master'] = $master;
		
		/**
		 * Material
		 */
		foreach ( $_POST ['m_sl'] as $v => $i ) {
			$checking_area = $_POST ['m_check_area' . $i];
			$critical = $_POST ['m_critical' . $i];
			$major = $_POST ['m_major' . $i];
			$minor = $_POST ['m_minor' . $i];
			
			$file = 'm_input_file' . $i;
			$file_path = "";
			
			if (isset ( $_FILES [$file] ) && $_FILES [$file] ['name'] != "") {
				$file_name = uniqid ( $insp_id . "_M_" . $i . "_" );
				$file_path = $this->file_upload ( $file, $file_name, $path );
			} elseif (isset ( $_POST ['m_file_path' . $i] )) {
				$file_path = $_POST ['m_file_path' . $i];
			}
			
			$m_data = array (
					'insp_id' => $insp_id,
					'shop_order_no' => $shop_order_no,
					'order_id' => $order_id,
					'area' => 'Material',
					'checking_area' => $checking_area,
					'critical' => $critical,
					'major' => $major,
					'minor' => $minor,
					'file_path' => $file_path,
					'user_id' => $user_id,
					'entry_date' => $entry_date 
			);
			
			$details [] = $m_data;
		}
		/**
		 * Workmanship
		 */
		foreach ( $_POST ['w_sl'] as $v => $i ) {
			$checking_area = $_POST ['w_check_area' . $i];
			$critical = $_POST ['w_critical' . $i];
			$major = $_POST ['w_major' . $i];
			$minor = $_POST ['w_minor' . $i];
			
			$file = 'w_input_file' . $i;
			$path = './inspect_ovservation_file/inline_inhouse';
			$file_path = "";
			if (isset ( $_FILES [$file] ) && $_FILES [$file] ['name'] != "") {
				$file_name = uniqid ( $insp_id . "_W_" . $i . "_" );
				$file_path = $this->file_upload ( $file, $file_name, $path );
			} elseif (isset ( $_POST ['w_file_path' . $i] )) {
				$file_path = $_POST ['w_file_path' . $i];
			}
			
			$w_data = array (
					'insp_id' => $insp_id,
					'shop_order_no' => $shop_order_no,
					'order_id' => $order_id,
					'area' => 'Workmanship',
					'checking_area' => $checking_area,
					'critical' => $critical,
					'major' => $major,
					'minor' => $minor,
					'file_path' => $file_path,
					'user_id' => $user_id,
					'entry_date' => $entry_date 
			);
			$details [] = $w_data;
		}
		$all ['details'] = $details;
		
		$result = $this->inspection_m->inline_insp_update ( $all );
		$this->common->message ( $result );
		redirect ( 'inspection/inhouse/insp_list' );
	}
	function file_upload($file, $f_name, $path) {
		unset ( $config );
		$config ['file_name'] = $f_name;
		$config ["allowed_types"] = "*";
		$config ['encrypt_name'] = false;
		$config ['upload_path'] = $path;
		$this->upload->initialize ( $config );
		
		if ($this->upload->do_upload ( $file )) {
			$fdata = $this->upload->data ();
			return $file_path = $path . "/" . $fdata ['file_name'];
		} else {
			unset ( $config );
			return $error = array (
					'error' => $this->upload->display_errors () 
			);
		}
	}
	
	
	function insp_certificate() {
		$this->load->view ( 'header' );
		
		$this->load->view ( 'inspection/ins_certificate_print');
		
		$script ['scripts_to_load'] = array (
			
		);
		$this->load->view ( 'footer', $script );
	}
}
