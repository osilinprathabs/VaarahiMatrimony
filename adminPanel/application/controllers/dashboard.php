<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Dashboard extends CI_Controller {


	public function __construct()
	{

		parent::__construct();
		if($this->session->userdata('is_logged_in')=='')
		{
			 $this->session->set_flashdata('msg','Login To Continue');
			redirect('login');
		}

		//$this->load->model('loginmodel');


	}

	
	
	public function index()
	{

			// Initialize counts to 0 to prevent errors if tables don't exist
			$data['photos_count'] = 0;
			$data['gallery'] = 0;
			$data['horoscope_count'] = 0;
			$data['profile_count'] = 0;
			$data['male_count'] = 0;
			$data['female_count'] = 0;
			$data['pending_status'] = 0;
			$data['email_status'] = 0;
			$data['premium_members'] = 0;

			// Safely get counts with error handling
			try {
				$photos=$this->db->where('status',0)->get('photos');
				if ($photos) $data['photos_count']= $photos->num_rows();
			} catch (Exception $e) {
				$data['photos_count'] = 0;
			}

			try {
				$gallerys=$this->db->where('status',0)->get('profile_images');
				if ($gallerys) $data['gallery']= $gallerys->num_rows();
			} catch (Exception $e) {
				$data['gallery'] = 0;
			}

			try {
				$horoscope=$this->db->where('status',0)->get('horoscope');
				if ($horoscope) $data['horoscope_count']= $horoscope->num_rows();
			} catch (Exception $e) {
				$data['horoscope_count'] = 0;
			}

			try {
				$profile = $this->db->get('free_user');
				if ($profile) $data['profile_count']= $profile->num_rows();
			} catch (Exception $e) {
				$data['profile_count'] = 0;
			}

			try {
				$male_count = $this->db->where('gender','male')->get('free_user');
				if ($male_count) $data['male_count']= $male_count->num_rows();
			} catch (Exception $e) {
				$data['male_count'] = 0;
			}

			try {
				$female_count = $this->db->where('gender','female')->get('free_user');
				if ($female_count) $data['female_count']= $female_count->num_rows();
			} catch (Exception $e) {
				$data['female_count'] = 0;
			}

			try {
				$pending_status = $this->db->where('verify_status',0)->get('free_user');
				if ($pending_status) $data['pending_status']= $pending_status->num_rows();
			} catch (Exception $e) {
				$data['pending_status'] = 0;
			}

			try {
				$email_status = $this->db->where('email_verification_status',1)->get('free_user');
				if ($email_status) $data['email_status']= $email_status->num_rows();
			} catch (Exception $e) {
				$data['email_status'] = 0;
			}

			try {
				$premium_members = $this->db->where('plan !=','FREE')->get('free_user');
				if ($premium_members) $data['premium_members']= $premium_members->num_rows();
			} catch (Exception $e) {
				$data['premium_members'] = 0;
			}

			$this->load->view('dashboard',$data);

	}
	
	
	public function approve_post()
	{
	    
	}
	
	
}	