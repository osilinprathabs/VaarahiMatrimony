<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Privacy_policy extends CI_Controller {
	public function index()
	{
		$this->load->view('includes/header');
		$this->load->view('privacy_policy');
		$this->load->view('includes/footer');
		$this->load->view('includes/dashboard_footer');
	}
	
	
	public function app_details()
	{
		$this->load->view('includes/header');
		$this->load->view('app_privacy_policy');
		$this->load->view('includes/footer');
		$this->load->view('includes/dashboard_footer');
	}
}
