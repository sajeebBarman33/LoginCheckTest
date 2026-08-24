<?php
class Basic_m extends CI_Model{
	
	public function material_checking_area($area="") { 
			$this->db->select ( '*' );
			$this->db->from ( 'tbl_ins_material_checking_area' );
			
			if($area!=""){
			$this->db->where ( array (
					'material_checking_area' => $area
			) );
			}
			
			$this->db->order_by ( "sl", "asc" );
			return $this->db->get ()->result ();
		}
	
		
		
		public function Workmanship_checking_area($area="") {
			$this->db->select ( '*' );
			$this->db->from ( 'tbl_ins_Workmanship_checking_area' );
			
			if($area!=""){
				$this->db->where ( array (
						'Workmanship_checking_area' => $area
				) );
			}	
			
			$this->db->order_by ( "sl", "asc" );
			return $this->db->get ()->result ();
		}
		
		public function material_checking_area_save($m_data){
			
			$this->db->trans_begin ();
			
			$this->db->insert ( 'tbl_ins_material_checking_area', $m_data);
			
			
			if ($this->db->trans_status () === FALSE) {
				$this->db->trans_rollback ();
				
				return "Operation Fail.";
			} else {
				$this->db->trans_commit ();
				return "Operation Successfully Complete";
			}
			
		}
		
		
		public function Workmanship_checking_area_save($m_data){
			
			$this->db->trans_begin ();
			
			$this->db->insert ( 'tbl_ins_Workmanship_checking_area', $m_data);
			
			
			if ($this->db->trans_status () === FALSE) {
				$this->db->trans_rollback ();
				
				return "Operation Fail.";
			} else {
				$this->db->trans_commit ();
				return "Operation Successfully Complete";
			}
			
		}
		/**
		 * Update
		 * @param unknown $data
		 * @return string
		 */
		public function Workmanship_checking_area_update($data){
			
			$this->db->trans_begin ();
			$m_data=$data['m_data'];
			$sl=$data['sl'];
			
			$this->db->where ( 'sl', $sl );
			$this->db->update ( 'tbl_ins_Workmanship_checking_area', $m_data);
			
			if ($this->db->trans_status () === FALSE) {
				$this->db->trans_rollback ();
				
				return "Operation Fail.";
			} else {
				$this->db->trans_commit ();
				return "Operation Successfully Complete";
			}
			
		}
		/**
		 * UPdate
		 * @param unknown $data
		 * @return string
		 */
		public function material_checking_area_update($data){
			
			$this->db->trans_begin ();
			$m_data=$data['m_data'];
			$sl=$data['sl'];
			
			$this->db->where ( 'sl', $sl );
			$this->db->update ( 'tbl_ins_material_checking_area', $m_data);
			
			if ($this->db->trans_status () === FALSE) {
				$this->db->trans_rollback ();
				
				return "Operation Fail.";
			} else {
				$this->db->trans_commit ();
				return "Operation Successfully Complete";
			}
			
		}
		
		/**
		 * Remove
		 * @param unknown $data
		 * @return string
		 */
		public function Workmanship_checking_area_remove($data){
			
			$this->db->trans_begin ();
			$sl=$data['sl'];
			
			$this->db->where ( 'sl', $sl );
			$this->db->delete ( 'tbl_ins_Workmanship_checking_area');
			
			if ($this->db->trans_status () === FALSE) {
				$this->db->trans_rollback ();
				
				return "Operation Fail.";
			} else {
				$this->db->trans_commit ();
				return "Operation Successfully Complete";
			}
			
		}
		/**
		 * Remove
		 * @param unknown $data
		 * @return string
		 */
		public function material_checking_area_remove($data){
			
			$this->db->trans_begin ();
			$sl=$data['sl'];
			
			$this->db->where ( 'sl', $sl );
			$this->db->delete ( 'tbl_ins_material_checking_area' );
			
			if ($this->db->trans_status () === FALSE) {
				$this->db->trans_rollback ();
				return "Operation Fail.";
			} else {
				$this->db->trans_commit ();
				return "Operation Successfully Complete";
			}
			
		}
}