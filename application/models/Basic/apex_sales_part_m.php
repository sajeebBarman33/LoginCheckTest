<?php
class apex_sales_part_m extends CI_Model {
	
	function apex_sales_part_detail($apex_sales_part='') { 
		
		$this->db->select ( '*' );
		$this->db->from ( 'tbl_article_last' );
		if($apex_sales_part!=''){
		$this->db->where ( array (
				'apex_sales_part' => $apex_sales_part
		) );
		$this->db->order_by('apex_sales_part');
		}
		$details = $this->db->get ()->result_array ();
		
		return $details;
	}
	
	function knife_status_update($data){
		
		$this->db->trans_begin ();
		$apex_sales_part= $data ['apex_sales_part'];
		$knife_status= $data ['knife_status'];
		$update_by= $data ['update_by'];
		
		$this->db->set('knife_status', $knife_status);
		$this->db->set('update_by', $update_by);
		$this->db->where('apex_sales_part', $apex_sales_part);
		$this->db->update('tbl_article_last');
		
		if ($this->db->trans_status () === FALSE) {
			$this->db->trans_rollback ();
			
			return "Operation Fail.";
		} else {
			$this->db->trans_commit ();
			return "Operation Successfully Complete";
		}
	}
	
	
}
