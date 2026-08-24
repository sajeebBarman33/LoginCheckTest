<?php
class Customer_m extends CI_Model {
	
	// mojjammal
	function customer_list() {
		$this->db->select ( '*' );
		$this->db->from ( 'tbl_customer' );
		$this->db->order_by ( "cust_name", "asc" );
		$details = $this->db->get ()->result_array ();
		return $details;
	}
	function ins_party_list() {
		$this->db->select ( '*' );
		$this->db->from ( 'tbl_ins_party' );
		$this->db->order_by ( "insd_cust", "asc" );
		$ins_party = $this->db->get ()->result_array ();
		return $ins_party;
	}
	function third_party_list() {
		$this->db->distinct ();
		$this->db->select ( 'lab_name as details' );
		$this->db->from ( 'tbl_testing_lab' );
		$this->db->where ( 'lab_code !=', '' );
		// $this->db->order_by("details","asc");
		$third_party = $this->db->get ()->result_array ();
		return $third_party;
	}
	function cust_shop_order_list($data) {
		$this->db->select ( '*' );
		$this->db->from ( 'tbl_released_order_om' );
		$this->db->where ( $data );
		$details = $this->db->get ()->result_array ();
		return $details;
	}
	function ins_order_aql_list($data) {
		$this->db->select ( '*' );
		$this->db->from ( 'tbl_ins_aql' );
		$this->db->where ( 'minQty <= ' . $data . ' AND maxQty >= ' . $data . '' );
		$aql_list = $this->db->get ()->result_array ();
		return $aql_list;
	}
	function final_ins_report_no($ins_report_no) { // mojjammal //re-inspaction
		/*
		 * $this->db->select('order_id,report_no');
		 * $this->db->from('tbl_ins_master');
		 * $this->db->where('tbl_ins_master.report_no',$ins_report_no);
		 * $ins_order_id = $this->db->get()->row()->order_id;
		 * print_r ($ins_order_id);
		 *
		 * if ( !$ins_order_id ) {
		 * echo 'No Records Found For Report Number : '. $ins_report_no;
		 * } else {
		 * print_r ($ins_order_id);
		 * }
		 */
		
		// "SELECT order_id,report_no FROM tbl_ins_master WHERE report_no = '" . $ins_report_no . "' AND order_id != ''" 
		$ins_order_id ="";
		$sql= "SELECT o.order_id,m.report_no FROM tbl_ins_master m,tbl_ins_cust_order o  WHERE m.insp_id=o.insp_id AND m.report_no = '" . $ins_report_no . "' " ;
		$query = $this->db->query ( $sql);
		if ($query->num_rows () > 0) {
			$row = $query->result_array ();
			
			foreach($row as $k=>$val){
				$ins_order_id.=$val['order_id'].",";
			}
			$ins_order_id = rtrim($ins_order_id,","); 
		} else {
			// echo 'No Records Found For Report Number : '. $ins_report_no;
			$ins_order_id = '';
		}
		return $ins_order_id;
	}
}
