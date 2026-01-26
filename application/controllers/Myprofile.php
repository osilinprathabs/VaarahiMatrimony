<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Myprofile extends CI_Controller {

	public function index()
	{
		$this->load->view('includes/header');
		$this->load->view('myprofile');
		$this->load->view('includes/footer');
	}

	

}
