<?php

class Customer_m extends CI_Model {

    //put your code here

    function customer_list() {
        $this->db->select('*');
        $this->db->from('tbl_customer');
        $details = $this->db->get()->result_array();
        return $details;
    }

    function cust_shop_order_list($data) {
        $this->db->select('*');
        $this->db->from('tbl_released_order_om');
        $this->db->where($data);
        $details = $this->db->get()->result_array();
        return $details;
    }
	
	
	function final_ins_report_no($ins_report_no) { //mojjammal //re-inspaction
        /* $this->db->select('order_id,report_no');
        $this->db->from('tbl_ins_master');
		$this->db->where('tbl_ins_master.report_no',$ins_report_no);
		$ins_order_id = $this->db->get()->row()->order_id;
		print_r ($ins_order_id);
		
		if ( !$ins_order_id ) {
			echo 'No Records Found For Report Number : '. $ins_report_no;
		} else {
			print_r ($ins_order_id);
		}
		 */
		
		
		$query = $this->db->query("SELECT order_id,report_no FROM tbl_ins_master WHERE report_no = '".$ins_report_no."' AND order_id != ''");

		if ($query->num_rows() > 0) {
			$row = $query->row();
			$ins_order_id = $row->order_id;

		} else {
			//echo 'No Records Found For Report Number : '. $ins_report_no;
			$ins_order_id = '';
		}
		//die();
		
        return $ins_order_id;
    }

}
