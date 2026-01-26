<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Settings_model extends CI_Model {
	var $table = 'profile_ex_status';

	public function __construct()
	{
		parent::__construct();
	}
	
    function get_datatables()
	{
		return $this->db->from('profile_ex_status')->order_by('id','profile_ex_status')->get()->result_array() ;
		
	}
	function update($id, $data)
	{
		//print_r($data);exit;
		$this->db->where('id', $id);
		$this->db->update('profile_ex_status', $data);
		return $this->db->affected_rows();
		
	}
}
