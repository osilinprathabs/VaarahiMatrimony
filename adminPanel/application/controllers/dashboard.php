<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Dashboard extends CI_Controller {


	public function __construct()
	{

		parent::__construct();
		// Define base_url function for the view if not already defined
		if (!function_exists('base_url')) {
			function base_url() {
				return 'http://localhost/VaarahiMatrimony/matrimony/adminPanel/';
			}
		}

		if($this->session->userdata('is_logged_in')=='')
		{
			 $this->session->set_flashdata('msg','Login To Continue');
			redirect('login');
		}
		
		//$this->load->model('loginmodel');
		

	}

	
	public function index()
	{					
	    
			try {
				$photos=$this->db->where('status',0)->get('photos')->result_array();
				$data['photos_count']=count($photos);
			} catch (Exception $e) {
				$data['photos_count'] = 0;
			}

			try {
				$gallerys=$this->db->where('status',0)->get('profile_images')->result_array();
				$data['gallery']=count($gallerys);
			} catch (Exception $e) {
				$data['gallery'] = 0;
			}

			try {
				$horoscope=$this->db->where('status',0)->get('horoscope')->result_array();
				$data['horoscope_count']=count($horoscope);
			} catch (Exception $e) {
				$data['horoscope_count'] = 0;
			}

			try {
				$profile = $this->db->get('free_user')->result_array();
				$data['profile_count']=count($profile);
			} catch (Exception $e) {
				$data['profile_count'] = 0;
			}

			try {
				$male_count = $this->db->where('gender','male')->get('free_user')->result_array();
				$data['male_count']=count($male_count);
			} catch (Exception $e) {
				$data['male_count'] = 0;
			}

			try {
				$female_count = $this->db->where('gender','female')->get('free_user')->result_array();
				$data['female_count']=count($female_count);
			} catch (Exception $e) {
				$data['female_count'] = 0;
			}

			try {
				$pending_status = $this->db->where('verify_status',0)->get('free_user')->result_array();
				$data['pending_status']=count($pending_status);
			} catch (Exception $e) {
				$data['pending_status'] = 0;
			}

			try {
				$email_status = $this->db->where('email_verification_status',1)->get('free_user')->result_array();
				$data['email_status']=count($email_status);
			} catch (Exception $e) {
				$data['email_status'] = 0;
			}

			try {
				$premium_members = $this->db->where('plan !=','FREE')->get('free_user')->result_array();
				$data['premium_members']=count($premium_members);
			} catch (Exception $e) {
				$data['premium_members'] = 0;
			}
			
		$this->load->view('dashboard',$data);

	}
	
	
	public function approve_post()
	{
	    
	}
	
	
}	