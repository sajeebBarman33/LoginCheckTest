<?php

/**
* 
*/
class Dashboard_m extends CI_Model
{
	
	function __construct()
	{
		# code...
	}

	function list_for_order_release($user_id){

		

		$this->db->from('view_im_order_with_sample');
		$this->db->join('tbl_customer_access', 'view_im_order_with_sample.cust_code=tbl_customer_access.cust_code');
		$this->db->join('tbl_user','tbl_user.user_id=tbl_customer_access.user_id');
        $this->db->where('spec_status', 0);
        $this->db->where('release_status', 'COMPLETE');
        $this->db->where('im_status', 'PLANNED');
		
		$where = "(isnull(status_of_bom,'')!='Partially Complete')";
		$this->db->where($where);
		
        $this->db->where('tbl_customer_access.user_id', $user_id);
        $this->db->where('tbl_user.user_area', 'im');

        $details = $this->db->get()->result_array();
        return $details;
    

/*select * from view_im_order_with_sample
WHERE spec_status=0 AND release_status='COMPLETE'
AND im_status<>'PLANNED'
AND approval='YES'
AND cust_code in(SELECT cust_code FROM tbl_customer_access WHERE user_id='zakir')*/

	}

	function list_for_spec_submit($user_id){

		$this->db->from('view_im_order_with_sample');
		$this->db->join('tbl_customer_access', 'view_im_order_with_sample.cust_code=tbl_customer_access.cust_code');
		$this->db->join('tbl_user','tbl_user.user_id=tbl_customer_access.user_id');
        $this->db->where('spec_status', 0);
        $this->db->where('release_status', 'COMPLETE');
        $this->db->where('im_status !=', 'PLANNED');
		$status = array('YES', 'JUST FOR INFO');
        $this->db->where_in('approval', $status);

		$where = "(status_of_bom!='Partially Complete' or status_of_bom IS NULL)";
		$this->db->where($where);

        $this->db->where('tbl_customer_access.user_id', $user_id);
        $this->db->where('tbl_user.user_area', 'im');

          $details = $this->db->get()->result_array();
        return $details;
   

	}
	
	function OM_summary($season,$season_year,$return_for=""){


		$sql="select Year(cd_date)  year ,DATENAME(month,cd_date) month_name
				, SUM(totalQty) Total_order
				, SUM(CASE WHEN spec_status  NOT IN (0, 1, 10, 11, 11, 12) THEN totalQty ELSE 0 END) Spec_Qty
				, SUM(CASE WHEN spec_status   IN (0, 1, 10, 11, 11, 12) THEN totalQty ELSE 0 END) Spec_Pending_Qty
				, SUM(CASE WHEN approval='YES'  THEN totalQty ELSE 0 END ) Sample_Approved_Qty
				, SUM(CASE WHEN approval<>'YES'  THEN totalQty ELSE 0 END ) Sample_Approval_Pending_Qty
				, SUM(CASE WHEN spec_status=0 AND  release_status='COMPLETE' THEN totalQty ELSE 0 END ) Spec_with_IB_Qty
				, SUM(CASE WHEN spec_status=1  THEN totalQty ELSE 0 END ) Spec_with_OM_Qty
				, SUM(CASE WHEN release_status<>'COMPLETE'  THEN totalQty ELSE 0 END ) BOM_Pending_Qty
				, SUM(CASE WHEN im_status='PLANNED'  THEN totalQty ELSE 0 END ) Planned_Qty
				, SUM(CASE WHEN im_status<>'PLANNED'  THEN totalQty ELSE 0 END ) Released_Qty

			from view_im_order_with_sample
			where  ord_season='$season' and ord_season_year=$season_year
			group by DATENAME(month,cd_date),Year(cd_date), month(cd_date)
			order by Year(cd_date), month(cd_date)";
			if($return_for==""){
				$query = $this->db->query($sql);
				return $query->result_array();
			}else{
				return $query = $this->db->query($sql);

			}

	}

	function current_season(){
		$sql="SELECT [season],[season_year]  FROM [tbl_serial_manage]";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	function om_srf_receive_pending_form_others(){
				/*$sql = "select distinct g.sample_order_no, m.apex_sales_part, m.last, m.bom_no, m.pno from
				tbl_bom_master m
				join tbl_bom_info_gds g on m.pno=g.pno and m.bom_no=g.bom_no
				join tbl_order o on o.sample_order_no=g.sample_order_no
				and m.status_of_bom='Partially Complete'";*/

				$sql="SELECT distinct g.sample_order_no, m.apex_sales_part, m.last, m.bom_no, m.pno from
				tbl_bom_master m
				join tbl_bom_info_gds g on m.pno=g.pno and m.bom_no=g.bom_no
				join view_sample_all o on o.sample_order_no=g.sample_order_no
				and g.srf_status='Transferred' AND receive_status is Null";
		$query = $this->db->query ( $sql );
		return $query->result_array ();

	}

	function partial_bom_complete_list(){

		$getData = "Select a.apex_sales_part,a.bom_no,a.status_of_bom  from tbl_bom_master a Left outer join tbl_sample_info b on a.bom_no=b.BOM_no
		WHERE EXISTS (
			SELECT 1
			FROM tbl_order c
			WHERE b.sample_order_no = c.sample_order_no 
		) and a.status_of_bom='PARTIALLY COMPLETE'";
		$query = $this->db->query ( $getData );
		return $query->result_array ();
	}
	
	
		function changed_mdl_order_list($user){

		$sql="SELECT bi.* FROM [MDL_V_CUSTOMER_ORDER_CHK] chk 
		LEFT OUTER JOIN tbl_order bi ON chk.PREFISSO=bi.PREFISSO AND chk.NORDCLI=bi.NORDCLI AND chk.NRIGOCL=bi.NRIGOCL 
		LEFT OUTER JOIN [tbl_mdl_order_cancel_status] c  ON chk.PREFISSO=c.PREFISSO AND chk.NORDCLI=c.NORDCLI AND chk.NRIGOCL=c.NRIGOCL 
		WHERE  bi.PREFISSO IS NOT NULL AND isnull(chk.checked,0)=0 AND c.CANCEL_STATUS IS NULL";

		$query = $this->db->query ( $sql );
		return $query->result_array ();


	}

}