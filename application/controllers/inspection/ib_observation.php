<?php
class Ib_observation extends CI_Controller {
	public function __construct() {
		parent::__construct ();
		$this->load->library ( 'session' );
		$this->load->model ( 'inspection/inspection_m' );
		if (! $this->session->userdata ( 'isLoggedIn' )) {
			redirect ( '/login/show_login' );
		}
	}
	function index() {
		$this->load->view ( 'header' );
		$script ['scripts_to_load'] = array (
				'inspection.js' 
		);
		$this->load->view ( 'footer', $script );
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
	 * Author: Mojjammal
	 * Create: 02 Feb 2017
	 * IB Inspection Entry Form
	 */
	function ib_inspection() {
		$this->load->view ( 'header' );
		$data ['check_list'] = $this->inspection_m->check_area ();
		$data ['check_cat']=$this->inspection_m->check_area_category();
		$this->load->view ( 'inspection/observation_entry_form', $data );
		$script ['scripts_to_load'] = array (
				'webcam.min.js',
				'inspection.js' 
		);
		$this->load->view ( 'footer', $script );
	}
	
	/**
	 * Author: mojjammal
	 * Create: 02 Feb 2017
	 * IB Inspection Entry Form submit
	 */
	function ib_inspection_save() {
		// $main_img = trim($this->input->post('image_0'));
		// echo $main_img;
		$user_id = $_SESSION ['SESS_MEMBER_ID'];
		if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
			$this->common->message ( "Form Already Submitted" );
			return false;
        endif;
		
		$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
		$insp_id = $this->inspection_m->next_insp_id ();
		$all = array ();
		$shop_order_no = trim ( $this->input->post ( 'shop_order_no' ) );
		$order_id = trim ( $this->input->post ( 'order_id' ) );
		$insp_date = trim ( $this->input->post ( 'insp_date' ) );
		$insp_qty = trim ( $this->input->post ( 'insp_qty' ) );
		$user_id = $this->session->userdata ( 'SESS_MEMBER_ID' );
		$entry_date = date ( "Y-m-d" );
		$active = 1;
		
		$path = './inspect_ovservation_file';
		$f_name = $shop_order_no . "__main__" . uniqid();
		$file_path = '';
		
		if (isset($_FILES["main_image"]) && $_FILES["main_image"]['name'] != "") {
			$file_path = $this->file_upload("main_image", $f_name, $path);
			
			$image = $this->input->post('main_image');
			$img_name=$path."/".$f_name.".jpg";
			if($image!=""){
				$this->image_process($image,$img_name);
				$file_path=$img_name;
			}
			
		}else{
			$main_img = trim($this->input->post('image_0'));
			$img_name="./inspect_ovservation_file/".$shop_order_no . "__0__" . uniqid().".jpg";
			if($main_img!=""){
				$this->image_process($main_img,$img_name);
				$file_path=$img_name;
			}
			
		}
		
		
		$master = array (
				'insp_id' => $insp_id,
				'insp_type' => 'IB Inspection',
				'shop_order_no' => $shop_order_no,
				'order_id' => $order_id,
				'insp_date' => $insp_date,
				'insp_qty' => $insp_qty,
				'user_id' => $user_id,
				'entry_date' => $entry_date,
				'active' => $active,
				'main_img' => $file_path 
		);
		
		
		$all ['master'] = $master;
		$sls = $this->input->post ( 'sl' );
		$shop_order_no = trim ( $this->input->post ( 'shop_order_no' ) );
		$order_id = trim ( $this->input->post ( 'order_id' ) );
		$user_id = $this->session->userdata ( 'SESS_MEMBER_ID' );
		$entry_date = date ( "Y-m-d" );
		foreach ( $sls as $s => $sl ) {
			if ($this->input->post ( 'status_' . $sl ) != 'OK') {
				$f_name = '';
				$checking_area = $this->input->post ( 'checking_area_' . $sl );
				$cat_id = $this->input->post ( 'cat_id_' . $sl );
				$cat_name = $this->input->post ( 'cat_name_' . $sl );
				$status = $this->input->post ( 'status_' . $sl );
				$remarks = $this->input->post ( 'remarks_' . $sl );
				$path = './inspect_ovservation_file';
				$f_name = $shop_order_no . "__" . $sl . "__" . uniqid ();
				$file = ('File_' . $sl);
				$file_path = '';
				if (isset ( $_FILES [$file] ) && $_FILES [$file] ['name'] != "") {
					$file_path = $this->file_upload ( $file, $f_name, $path );
				}
				
				$image = $this->input->post ( 'image_' . $sl );
				$img_name = $path . "/" . $f_name . ".jpg";
				if ($image != "") {
					$this->image_process ( $image, $img_name );
					$file_path = $img_name;
				}
				
				$data [] = array (
						'insp_id' => $insp_id,
						'shop_order_no' => $shop_order_no,
						'order_id' => $order_id,
						'chk_sl' => $sl,
						'checking_area' => $checking_area,
						'status' => $status,
						'remarks' => $remarks,
						'file_path' => $file_path,
						'user_id' => $user_id,
						'entry_date' => $entry_date,
						'cat_id' => $cat_id,
						'cat_name' => $cat_name,
						'cat_status' => $status 
				);
				$all ['details'] = $data;
			}
		}
		$result = $this->inspection_m->ib_inspect_save ( $all );
		$this->common->message ( $result );
		redirect ( base_url () . 'inspection/ib_observation/ib_inspection' );
	}
	
	/**
	 * Image Process and Save with name
	 */
	function image_process($image = "", $name = "") {
		list ( $type, $data ) = explode ( ';', $image );
		list ( $data ) = explode ( ',', $data );
		$data;
		
		$data = base64_decode ( $data );
		$im = imagecreatefromstring ( $data );
		if ($im !== false) {
			imagejpeg ( $im, $name );
			imagedestroy ( $im );
		}
	}
	function insp_list() {
		$this->load->view ( 'header' );
		$data ['inline_inhouse'] = $this->inspection_m->ins_inline_inhouse_list ( "IB Inspection" );
		$data ['control'] = "ib_observation";
		$this->load->view ( 'inspection/ins_list', $data );
		$script ['scripts_to_load'] = array (
				'inspection.js' 
		);
		$this->load->view ( 'footer', $script );
	}
	function insp_list_remove() {
		$insp_id = $this->uri->segment ( '5' );
		$active = 0;
		$all = array ();
		$insp_id_update = array ();
		$insp_id_update [] = array (
				'insp_id' => $insp_id,
				'active' => $active 
		);
		$all ['insp_id_remove'] = $insp_id_update;
		$result = $this->inspection_m->insp_id_remove ( $all );
		$this->common->message ( $result );
		redirect ( base_url () . 'inspection/ib_observation/insp_list' );
	}
	function insp_update_form() { // mojjammal
		$this->load->view ( 'header' );
		$insp_id = $this->uri->segment ( '5' );
		$data ['observation'] = $this->inspection_m->inline_insp_data ( $insp_id );
		$this->load->view ( 'inspection/observation_update_form', $data );
		$script ['scripts_to_load'] = array (
				'inspection.js' 
		);
		$this->load->view ( 'footer', $script );
	}
	function ib_inspection_update() { // mojjammal
		$user_id = $_SESSION ['SESS_MEMBER_ID'];
		$update_by = $user_id . date ( "Y-m-d h:i:s" );
		if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
			$this->common->message ( "Form Already Submitted" );
			return false;
        endif;
		
		$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
		$insp_id = trim ( $this->input->post ( 'insp_id' ) );
		$all = array ();
		$all ['insp_id'] = $insp_id;
		$shop_order_no = trim ( $this->input->post ( 'shop_order_no' ) );
		$order_id = trim ( $this->input->post ( 'order_id' ) );
		$insp_date = trim ( $this->input->post ( 'insp_date' ) );
		$insp_qty = trim ( $this->input->post ( 'insp_qty' ) );
		$user_id = $this->session->userdata ( 'SESS_MEMBER_ID' );
		$entry_date = date ( "Y-m-d" );
		
		$master = array (
				'insp_id' => $insp_id,
				'insp_type' => 'IB Inspection',
				'shop_order_no' => $shop_order_no,
				'order_id' => $order_id,
				'insp_date' => $insp_date,
				'insp_qty' => $insp_qty,
				'update_by' => $update_by
				
		);
		
		$path = './inspect_ovservation_file';
		$f_name = $shop_order_no . "_#_0_#_" . uniqid ();
		$file = 'main_image';
		$file_path = '';
		if (isset ( $_FILES ["main_image"] ) && $_FILES ["main_image"] ['name'] != "") {
			$file_path = $this->file_upload ( "main_image", $f_name, $path );
			
			$master['main_img']=$file_path;
		}
		
	
		$all ['master'] = $master;
		$sls = $this->input->post ( 'sl' );
		$shop_order_no = trim ( $this->input->post ( 'shop_order_no' ) );
		$order_id = trim ( $this->input->post ( 'order_id' ) );
		$user_id = $this->session->userdata ( 'SESS_MEMBER_ID' );
		$entry_date = date ( "Y-m-d" );
		foreach ( $sls as $s => $sl ) {
			if ($this->input->post ( 'status_' . $sl ) != 'OK') {
				$f_name = '';
				$checking_area = $this->input->post ( 'checking_area_' . $sl );
				$cat_id = $this->input->post ( 'cat_id_' . $sl );
				$cat_name = $this->input->post ( 'cat_name_' . $sl );
				$status = $this->input->post ( 'status_' . $sl );
				$status = $this->input->post ( 'status_' . $sl );
				$remarks = $this->input->post ( 'remarks_' . $sl );
				$path = './inspect_ovservation_file';
				$f_name = $shop_order_no . "_#_" . $sl . "_#_" . uniqid ();
				$file = ('File_' . $sl);
				$file_path = '';
				if (isset ( $_FILES [$file] ) && $_FILES [$file] ['name'] != "") {
					$file_path = $this->file_upload ( $file, $f_name, $path );
				} elseif (isset ( $_POST ['file_path_' . $sl] )) {
					$file_path = $_POST ['file_path_' . $sl];
				}
				$data [] = array (
						'insp_id' => $insp_id,
						'shop_order_no' => $shop_order_no,
						'order_id' => $order_id,
						'chk_sl' => $sl,
						'checking_area' => $checking_area,
						'status' => $status,
						'remarks' => $remarks,
						'file_path' => $file_path,
						'user_id' => $user_id,
						'entry_date' => $entry_date,
						'cat_id' => $cat_id,
						'cat_name' => $cat_name,
						'cat_status' => $status 
				);
				$all ['details'] = $data;
			}
		}
		$result = $this->inspection_m->ib_inspect_update ( $all );
		$this->common->message ( $result );
		redirect ( base_url () . 'inspection/ib_observation/insp_list' );
	}
	function ib_inspect_detail() {
		$shop_order_no = '1004-1-AW16';
		$data = $this->inspection_m->ib_inspect ( $shop_order_no );
		foreach ( $data as $d => $v ) {
			if ($v ['file_path'] != '') {
				echo '<hr><a href="' . base_url () . $v ['file_path'] . '" target="__blank">' . $v ['shop_order_no'] . ' </a>';
			}
		}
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
		echo	 $file_path = $path . "/" . $fdata ['file_name'];
			return $file_path ;
		} else {
			unset ( $config );
			/* return $error = array (
					'error' => $this->upload->display_errors () 
			); */
		}
	}
}
