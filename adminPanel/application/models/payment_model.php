<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Payment_model extends CI_Model {
	public function __construct()
	{
		parent::__construct();
	}
	public function index()
	{
		return $this->db->where('id',1)->get('payment')->result();
	}
	public function paypal($data)
	{
		return $this->db->where('id',1)->update('payment',$data);
	}
	public function stripe($data)
	{
		return $this->db->where('id',1)->update('payment',$data);
	}
	public function payumoney($data)
	{
		return $this->db->where('id',1)->update('payment',$data);
	}
}