<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Aboutus extends CI_Controller {

	public function index()
	{
	 //   echo "testing";
		$this->load->view('includes/header');
		$this->load->view('aboutus.php');
		$this->load->view('includes/footer');
	}

}
