<?php
class Inspection_m extends CI_Model {
	/**
	 * 
	 * @return unknown
	 */
	public function check_area() { // mojjammal
		$this->db->select ( '*' );
		$this->db->from ( 'tbl_ins_checking_area' );
		$this->db->order_by ( "sl", "asc" );
		return $this->db->get ()->result ();
	}
	/**
	 * 
	 * @return unknown
	 */
	public function check_area_category() { // abid
		$this->db->select ( 'cat_id,cat_name' );
		$this->db->from ( 'tbl_ins_checking_area' );
		$this->db->distinct ();
		$this->db->order_by ( "cat_id", "asc" );
		return $this->db->get ()->result ();
	}
	/**
	 * 
	 * @param unknown $shop_order_no
	 * @return unknown
	 */
	function shop_order_detail($shop_order_no) { // mojjammal
		$this->db->select ( 'order_id, cust_name as customer, cust_po_no as po, last, apex_sales_part,cust_item_no,upper_leather_1,lining, cd_date, pd_date, totalqty as quantity, SOCKS_LABEL, SHOE_BOX, HANG_TAG, HANG_TAG_2, LEAFLET, ANTIFURTO, wrapping_paper, shoe_filler, revision, PICTOGRAM_INFO, LOGO, OTHERS_INFO, TS_REMARKS, tbl_ins_aql.*' );
		$this->db->from ( 'tbl_released_order_om' );
		$this->db->join ( 'tbl_ins_aql', 'tbl_released_order_om.totalqty between tbl_ins_aql.minQty and tbl_ins_aql.maxQty', 'left' );
		$this->db->where ( array (
				'shop_order_no' => $shop_order_no 
		) );
		$details = $this->db->get ()->result_array ();
		return $details;
	}
	/**
	 * 
	 * @param unknown $shop_order_no
	 * @return unknown
	 */
	function ib_inspect($shop_order_no) {
		$this->db->select ( '*' );
		$this->db->from ( 'tbl_ins_ibobservation' );
		$this->db->where ( array (
				'shop_order_no' => $shop_order_no 
		) );
		
		$details = $this->db->get ()->result_array ();
		return $details;
	}
	
	/*
	 * Inspection Checking Area
	 */
	function ins_Workmanship_checking_area() { // mojjammal
		$this->db->select ( '*' );
		$this->db->from ( 'tbl_ins_Workmanship_checking_area' );
		$details = $this->db->get ()->result_array ();
		return $details;
	}
	/**
	 * 
	 * @return unknown
	 */
	function ins_material_checking_area() { // mojjammal
		$this->db->select ( '*' );
		$this->db->from ( 'tbl_ins_Material_checking_area' );
		$details = $this->db->get ()->result_array ();
		return $details;
	}
	/**
	 * 
	 * @return number
	 */
	function next_insp_id() {
		$this->db->select ( 'insp_id' );
		$this->db->from ( 'tbl_serial_manage' );
		$insp_id = $this->db->get ()->row ()->insp_id;
		$insp_id = $insp_id + 1;
		$data = array (
				'insp_id' => $insp_id 
		);
		$this->db->update ( 'tbl_serial_manage', $data );
		return $insp_id;
	}
	
	/**
	 * 
	 * @param unknown $data
	 * @return string
	 */
	
	function inline_insp_save($data) {
		$this->db->trans_begin ();
		$master = $data ['master'];
		$details = $data ['details'];
		$orders = $data ['orders'];
		if (isset ( $orders )) {
			foreach ( $orders as $order ) {
				$this->db->insert ( 'tbl_ins_cust_order', $order );
			}
		}
		
		$this->db->insert ( 'tbl_ins_master', $master );
		foreach ( $details as $detail ) {
			$this->db->insert ( 'tbl_ins_details', $detail );
		}
		
		if ($this->db->trans_status () === FALSE) {
			$this->db->trans_rollback ();
			
			return "Operation Fail.";
		} else {
			$this->db->trans_commit ();
			return "Operation Successfully Complete";
		}
	}
	/**
	 * 
	 * @param unknown $insp_type
	 * @return unknown
	 */
	
	function ins_inline_inhouse_list($insp_type = Null) {
		$this->db->select ( '*' );
		$this->db->from ( 'tbl_ins_master' );
		$this->db->join ( 'tbl_order', 'tbl_order.order_id = tbl_ins_master.order_id', 'left' );
		$this->db->where ( array (
				'insp_type' => $insp_type 
		) );
		$this->db->where ( array (
				'active' => 1 
		) );
		$master = $this->db->get ()->result_array ();
		return $master;
	}
	
	/**
	 * 
	 * @param unknown $insp_id
	 * @return unknown
	 */
	function inline_insp_data($insp_id) {
		$this->db->select ( '*' );
		$this->db->from ( 'tbl_ins_master' );
		$this->db->join ( 'tbl_order', 'tbl_order.order_id = tbl_ins_master.order_id', 'left' );
		$this->db->join ( 'tbl_ins_aql', 'tbl_order.totalQty between tbl_ins_aql.minQty and tbl_ins_aql.maxQty', 'left' );
		$this->db->where ( array (
				'tbl_ins_master.insp_id' => $insp_id 
		) );
		$data ['master'] = $this->db->get ()->result_array ();
		
		$this->db->select ( '*' );
		$this->db->from ( 'tbl_ins_cust_order' );
		$this->db->where ( array (
				'insp_id' => $insp_id 
		) );
		$data ['orders'] = $this->db->get ()->result_array ();
		
		$this->db->select ( '*' );
		$this->db->from ( 'tbl_ins_details' );
		$this->db->where ( array (
				'insp_id' => $insp_id,
				'area' => 'Material' 
		) );
		$data ['material'] = $this->db->get ()->result_array ();
		
		$this->db->select ( '*' );
		$this->db->from ( 'tbl_ins_details' );
		$this->db->where ( array (
				'insp_id' => $insp_id,
				'area' => 'Workmanship' 
		) );
		$data ['workmanship'] = $this->db->get ()->result_array ();
		
		$this->db->select ( 'tbl_ins_checking_area.sl,tbl_ins_checking_area.checking_area,tbl_ins_checking_area.cat_id,tbl_ins_checking_area.cat_name,tbl_ins_ibobservation.id, tbl_ins_ibobservation.order_id, tbl_ins_ibobservation.file_path, tbl_ins_ibobservation.remarks,tbl_ins_ibobservation.status' );
		$this->db->from ( 'tbl_ins_checking_area' );
		$this->db->join ( "tbl_ins_ibobservation", "tbl_ins_checking_area.checking_area = tbl_ins_ibobservation.checking_area and tbl_ins_ibobservation.insp_id=" . $insp_id, "left" );
		
		$data ['ib_observation'] = $this->db->get ()->result_array ();
		
		return $data;
	}
	
	/**
	 * 
	 * @param unknown $data
	 * @return string
	 */
	function inline_insp_update($data) {
		$this->db->trans_begin ();
		$master = $data ['master'];
		$details = $data ['details'];
		$insp_id = $data ['insp_id'];
		
		if (isset ( $data ['orders'] )) {
			
			$this->db->where ( 'insp_id', $insp_id );
			$this->db->delete ( 'tbl_ins_cust_order' );
			
			$orders = $data ['orders'];
			foreach ( $orders as $order ) {
				$this->db->insert ( 'tbl_ins_cust_order', $order );
			}
		}
		
		/**
		 * Make a backup start
		 */
		$this->db->from ( 'tbl_ins_master' );
		$this->db->where ( 'insp_id', $insp_id );
		$rows = $this->db->get ()->result_array ();
		foreach ( $rows as $row ) {
			$this->db->insert ( '[tbl_ins_master_history]', $row );
		}
		
		$this->db->from ( 'tbl_ins_details' );
		$this->db->where ( 'insp_id', $insp_id );
		$rows = $this->db->get ()->result_array ();
		foreach ( $rows as $row ) {
			$this->db->insert ( '[tbl_ins_details_history]', $row );
		}
		
		/**
		 * Make a backup END
		 */
		$this->db->where ( 'insp_id', $insp_id );
		$this->db->update ( 'tbl_ins_master', $master );
		
		$this->db->where ( 'insp_id', $insp_id );
		$this->db->delete ( 'tbl_ins_details' );
		
		foreach ( $details as $detail ) {
			$this->db->insert ( 'tbl_ins_details', $detail );
		}
		
		if ($this->db->trans_status () === FALSE) {
			$this->db->trans_rollback ();
			
			return "Operation Fail.";
		} else {
			$this->db->trans_commit ();
			return "Operation Successfully Complete";
		}
	}
	/**
	 * 
	 * @param unknown $data
	 * @return string
	 */
	function insp_id_remove($data) {
		$this->db->trans_begin ();
		$updates = $data ['insp_id_remove'];
		if (isset ( $updates )) {
			foreach ( $updates as $update ) {
				$insp_id = $update ['insp_id'];
				$active = $update ['active'];
				
				$value = array (
						'active' => $active 
				);
				$this->db->where ( 'insp_id', $insp_id );
				$this->db->update ( 'tbl_ins_master', $value );
			}
		}
		if ($this->db->trans_status () === FALSE) {
			$this->db->trans_rollback ();
			return "Operation Fail.";
		} else {
			$this->db->trans_commit ();
			return "Operation Successfully Complete";
		}
	}
	/**
	 * 
	 * @param unknown $data
	 * @return string
	 */
	function ib_inspect_save($data) {
		$this->db->trans_begin ();
		$master = $data ['master'];
		$details = $data ['details'];
		
		$this->db->insert ( 'tbl_ins_master', $master );
		foreach ( $details as $detail ) {
			$this->db->insert ( 'tbl_ins_ibobservation', $detail );
		}
		
		if ($this->db->trans_status () === FALSE) {
			$this->db->trans_rollback ();
			
			return "Operation Fail.";
		} else {
			$this->db->trans_commit ();
			return "Operation Successfully Complete";
		}
	}
	/**
	 * 
	 * @param unknown $data
	 * @return string
	 */
	function ib_inspect_update($data) {
		$this->db->trans_begin ();
		$master = $data ['master'];
		$details = $data ['details'];
		$insp_id = $data ['insp_id'];
		
		/**
		 * Make a backup start
		 */
		$this->db->from ( 'tbl_ins_master' );
		$this->db->where ( 'insp_id', $insp_id );
		$rows = $this->db->get ()->result_array ();
		foreach ( $rows as $row ) {
			$this->db->insert ( '[tbl_ins_master_history]', $row );
		}
		
		$this->db->from ( 'tbl_ins_ibobservation' );
		$this->db->where ( 'insp_id', $insp_id );
		$rows = $this->db->get ()->result_array ();
		foreach ( $rows as $row ) {
			$this->db->insert ( '[tbl_ins_ibobservation_history]', $row );
		}
		
		/**
		 * Make a backup END
		 */
		$this->db->where ( 'insp_id', $insp_id );
		$this->db->update ( 'tbl_ins_master', $master );
		
		$this->db->where ( 'insp_id', $insp_id );
		$this->db->delete ( 'tbl_ins_ibobservation' );
		
		foreach ( $details as $detail ) {
			$this->db->insert ( 'tbl_ins_ibobservation', $detail );
		}
		
		if ($this->db->trans_status () === FALSE) {
			$this->db->trans_rollback ();
			
			return "Operation Fail.";
		} else {
			$this->db->trans_commit ();
			return "Operation Successfully Complete";
		}
	}





	/**
	 * 
	 * @param unknown $insp_type
	 * @return unknown
	 */
	
	function all_inspection_list($condition=Null) {
		$this->db->select ( 'tbl_ins_master.*' );
		$this->db->from ( 'tbl_ins_master' );
		$this->db->join ( 'tbl_order', 'tbl_order.order_id = tbl_ins_master.order_id', 'left' );
		$this->db->where ( array (
				'active' => 1 
		) );
		if($condition!=Null){
		$this->db->where ($condition);
			
		}
		$master = $this->db->get ()->result_array ();
		return $master;
	}

}
