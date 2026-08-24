<?php
class Common_m extends CI_Model {
	
	// put your code here
	function ReturnFieldValue($Table, $Condition, $returnField) {
		if (isset ( $Table ) && isset ( $returnField )) {
			//$this->db->select ( $returnField );
			//$this->db->from ( $Table );
			$query_str="SELECT $returnField FROM  $Table";
			
			
			if (isset ( $Condition ) && ! empty ( $Condition )) {
				$query_str.=" WHERE ". $Condition ;
			}
			
			$query = $this->db->query($query_str);
			
			foreach ($query->result_array() as $row)
			{
				foreach($row as $k=>$v){
					return $v;
				}
				
			}
			
			
		}
	}
	
	/**
	 *
	 * @param type $Table        	
	 * @param type $Condition        	
	 * @return boolean
	 */
	function SeekRecord($Table, $Condition) {
		$num = 0;
		if (isset ( $Table ) && isset ( $returnField )) {
			$this->db->select ( $returnField );
			$this->db->from ( $Table );
			
			if (isset ( $Condition ) && ! empty ( $Condition )) {
				$this->db->where ( $Condition );
			}
			
			$num = $this->db->count_all ();
		}
		
		if ($num > 0) {
			return true;
		} else {
			return false;
		}
	}
}
