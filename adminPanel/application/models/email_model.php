<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Email_model extends CI_Model {
	public function __construct()
	{
		parent::__construct();
	}
	public function index()
	{
		return $this->db->where('id',1)->get('email_setup')->result();
	}
	public function password_reset_email($data)
	{
		return $this->db->where('id',1)->update('email_setup',$data);
	}
	public function package_purchase_email($data)
	{
		return $this->db->where('id',1)->update('email_setup',$data);
	}
	public function account_opening_email($data)
	{
		return $this->db->where('id',1)->update('email_setup',$data);
	}
	public function account_opening_from_admin_email($data)
	{
		return $this->db->where('id',1)->update('email_setup',$data);
	}
	public function member_registration_email_to_admin($data)
	{
		return $this->db->where('id',1)->update('email_setup',$data);
	}
	public function staff_add_email($data)
	{
		return $this->db->where('id',1)->update('email_setup',$data);
	}
	public function member_approval_email($data)
	{
		return $this->db->where('id',1)->update('email_setup',$data);
	}
}