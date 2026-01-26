<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Contactus extends CI_Controller {
	public function index()
	{
		$this->load->view('includes/header');
		$this->load->view('contactus.php');
		$this->load->view('includes/footer');
		$this->load->view('includes/dashboard_footer');
	}
	
	
}
