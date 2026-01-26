<?php
// error_reporting(0);
defined('BASEPATH') OR exit('No direct script access allowed');

class Mydashboard extends CI_Controller {

	public function index()
	{
	  
    $id = $this->session->userdata('id');
    $total=0;
    $plan = $this->db->where('id',$id)->get('free_user')->row()->plan;
    $total = $this->db->where('name',$plan)->get('plans')->row()->mobileno;
   // echo $this->db->last_query(); exit;
    $datas = $this->db->where('mem_id',$id)->group_by('partner_id')->get('view_mobile_details')->num_rows();
    
   // print_r($datas);exit;
    if($datas) {
        
        $data['total'] = $total;
        $data['count'] = $datas;
    } else {
        
        $data['total'] = $total;
        $data['count'] = 0;
    }
    
	    
	    $genders = $this->session->userdata('gender');
	    $data['result'] = $this->db->where('id',$id)->get('free_user')->result_array();
	    if($genders == 'Male') {
	        $gender = 'Female';
	    } else {
	        $gender = 'Male';
	    } 
	    $data['premium_match'] = $this->db->where('gender',$gender)->limit(6)->get('free_user')->result_array();
	    $data['new_match'] = $this->db->where('gender',$gender)->limit(6)->get('free_user')->result_array();
		$this->load->view('includes/header');
		$this->load->view('mydashboard',$data);
		$this->load->view('includes/footer');
	}
    public function readmore(){
        
         $id = $this->session->userdata('id');
         $total=0;
   
    $plan = $this->db->where('id',$id)->get('free_user')->row()->plan;
    $total = $this->db->where('name',$plan)->get('plans')->row()->mobileno;
   // echo $this->db->last_query(); exit;
    $datas = $this->db->where('mem_id',$id)->group_by('partner_id')->get('view_mobile_details')->num_rows();
    
    if($datas) {
        
        $data['total'] = $total;
        $data['count'] = $datas;
    } else {
        
        $data['total'] = $total;
        $data['count'] = 0;
    }
         $genders = $this->session->userdata('gender');
          if($genders == 'Male') {
	        $gender = 'Female';
	    } else {
	        $gender = 'Male';
	    } 
        $ids=base64_decode($this->uri->segment(3));
         $data['result'] = $this->db->where('id',$id)->get('free_user')->result_array();
         $data['premium_match'] = $this->db->where('id >',$ids)->where('gender',$gender)->limit(30)->get('free_user')->result_array();
	    $data['new_match'] = $this->db->where('gender',$gender)->limit(6)->get('free_user')->result_array();
		$this->load->view('includes/header');
		$this->load->view('mydashboard',$data);
		$this->load->view('includes/footer');
        
    }
   
    public function readmore_matches(){
        
         $id = $this->session->userdata('id');
         $total=0;
   
    $plan = $this->db->where('id',$id)->get('free_user')->row()->plan;
    $total = $this->db->where('name',$plan)->get('plans')->row()->mobileno;
   // echo $this->db->last_query(); exit;
    $datas = $this->db->where('mem_id',$id)->group_by('partner_id')->get('view_mobile_details')->num_rows();
    
    if($datas) {
        
        $data['total'] = $total;
        $data['count'] = $datas;
    } else {
        
        $data['total'] = $total;
        $data['count'] = 0;
    }
         
         $genders = $this->session->userdata('gender');
          if($genders == 'Male') {
	        $gender = 'Female';
	    } else {
	        $gender = 'Male';
	    } 
        $ids=base64_decode($this->uri->segment(3));
         $data['result'] = $this->db->where('id',$id)->get('free_user')->result_array();
         $data['premium_match'] = $this->db->where('gender',$gender)->limit(20)->get('free_user')->result_array();
	    $data['new_match'] = $this->db->where('id >',$ids)->where('gender',$gender)->limit(20)->get('free_user')->result_array();
		$this->load->view('includes/header');
		$this->load->view('mydashboard',$data);
		$this->load->view('includes/footer');
        
    }
    public function get_contact_details($partner_ids,$ids)
{
    $id =base64_decode($ids);
    $partner_id =base64_decode($partner_ids);
    
    $plan = $this->db->where('id',$id)->get('free_user')->row()->plan;
    $plan_validity1 = $this->db->where('id',$id)->get('free_user')->row()->plan_validity;
    $total = $this->db->where('name',$plan)->get('plans')->row()->mobileno;
    $mobile_count = $this->db->where('mem_id',$id)->group_by('partner_id')->get('view_mobile_details')->num_rows();
    
    if(!empty($plan_validity1)) {
        $plan_validity = $plan_validity1;
    } else {
        $plan_validity = date('Y-m-d');
    }
   
    if($total > $mobile_count && $plan_validity > date('Y-m-d')) {
    
    $datas = $this->db->where('id',$partner_id)->get('free_user')->result_array();
    
    $data['mem_id'] = $id;
    $data['date'] = date('Y-m-d');
    $data['partner_id'] = $partner_id;
    $data['type'] = 'All';
    
    @$check = $this->db->where('mem_id',$id)->where('partner_id',$partner_id)->where('type','All')->get('view_mobile_details')->num_rows();
    if($check > 0) {
        $result=$this->db->where('mem_id',$id)->where('partner_id',$partner_id)->where('type','All')->update('view_mobile_details',$data); 
    } else {
        $result=$this->db->insert('view_mobile_details',$data);   
    }
     
    
    if($result) {
        $this->session->set_flashdata('msg','Request Accepted Successfully');
        redirect('Viewprofile/profile_view/'.$partner_ids);
    } else {
        $this->session->set_flashdata('msg1','Request Failed');
            redirect('Viewprofile/profile_view/'.$partner_ids);
           
    }
    } else {
        $this->session->set_flashdata('msg1','Please Upgrade Your Plan!');
          
             redirect('Viewprofile/profile_view/'.$partner_ids);
    }
    
    
}

  public function preference(){
      
      	$this->load->view('includes/header');
		$this->load->view('preference');
		$this->load->view('includes/footer');
  }
  
  public function partner_prefrence()
{
    $user_id                    = $this->input->post('id');
    
    $data['date']               = date('Y-m-d');
    $data['user_id']            = $this->input->post('id');
	$data['p_age_min']          = $this->input->post('p_age_min');
	$data['p_age_max']          = $this->input->post('p_age_max');
	$data['p_marital_status']   = $this->input->post('p_marital_status');
    $data['p_subcaste']         = $this->input->post('p_subcaste');
    $data['p_raasi']            = $this->input->post('p_raasi');;
	$data['p_star']             = $this->input->post('p_star');
	$data['p_country']          = $this->input->post('p_country');
	$data['p_state']            = $this->input->post('p_state');			
	$data['p_city']             = $this->input->post('p_city');
	$data['p_education']        = $this->input->post('p_education');
	$data['p_occupation']       = $this->input->post('p_occupation');
	$data['p_income']           = $this->input->post('p_income');
	$data['p_dhosam']           = $this->input->post('p_dhosam');

	
	$datas = $this->db->where('user_id',$user_id)->get('partner_pref')->num_rows();
	
	if($datas > 0)
	{
	  $result = $this->db->where('user_id',$user_id)->update('partner_pref',$data);
	}
	else
	{
     $result = $this->db->insert('partner_pref',$data);
	}
    if($result)
    {
     $this->session->set_flashdata('msg','Preference Update Successfully');
        redirect('mydashboard/preference');   
    }
    else
    {
        
        $this->session->set_flashdata('msg','Preference Update Failed');
        redirect('mydashboard/preference');
    }
    
   
    
}

	public function advanced_search(){
      
     	    $total=0;
   $id = $this->session->userdata('id');
    $plan = $this->db->where('id',$id)->get('free_user')->row()->plan;
    $total = $this->db->where('name',$plan)->get('plans')->row()->mobileno;
   // echo $this->db->last_query(); exit;
    $datas = $this->db->where('mem_id',$id)->group_by('partner_id')->get('view_mobile_details')->num_rows();
    
    if($datas) {
        
        $data['total'] = $total;
        $data['count'] = $datas;
    } else {
        
        $data['total'] = $total;
        $data['count'] = 0;
    }
    
	    
	    $genders = $this->session->userdata('gender');
	    $data['result'] = $this->db->where('id',$id)->get('free_user')->result_array();
	    if($genders == 'Male') {
	        $gender = 'Female';
	    } else {
	        $gender = 'Male';
	    } 
	    $data['premium_match'] = $this->db->where('gender',$gender)->limit(6)->get('free_user')->result_array();
	    $data['new_match'] = $this->db->where('gender',$gender)->limit(6)->get('free_user')->result_array();
	    
      	$this->load->view('includes/header');
		$this->load->view('advanced_search',$data);
		$this->load->view('includes/footer');
  }
  
  public function search(){
     //print_r($_POST);exit;
       $total=0;
   $id = $this->session->userdata('id');
    $plan = $this->db->where('id',$id)->get('free_user')->row()->plan;
    $total = $this->db->where('name',$plan)->get('plans')->row()->mobileno;
   // echo $this->db->last_query(); exit;
    $datas = $this->db->where('mem_id',$id)->group_by('partner_id')->get('view_mobile_details')->num_rows();
    
    if($datas) {
        
        $data['total'] = $total;
        $data['count'] = $datas;
    } else {
        
        $data['total'] = $total;
        $data['count'] = 0;
    }
    
	    
	    $genders = $this->session->userdata('gender');
	    $data['result'] = $this->db->where('id',$id)->get('free_user')->result_array();
	    if($genders == 'Male') {
	        $gender = 'Female';
	    } else {
	        $gender = 'Male';
	    } 
	    $data['premium_match'] = $this->db->where('gender',$gender)->limit(8)->get('free_user')->result_array();
      
        $min_age = $this->input->post('min_age');
        $max_age = $this->input->post('max_age');
        $location = $this->input->post('location');
        $star = $this->input->post('star');
        $dosham = $this->input->post('dhosam');
        
   if($min_age && $max_age)
    {
      $this->db->where('age BETWEEN '.$min_age.' and '.$max_age.
      '');
    }
    if($location)
    {
      $this->db->where('city',$location);
    }

    if($star)
    {
      $this->db->where('star',$this->input->post('star'));
    }


    if($dosham)
    {
      $this->db->where('dhosam_type',$this->input->post('dhosam'));
    }
       
         $newmatch= $this->db->where('gender',$gender)->limit(8)->get('free_user')->result_array();
         if($newmatch){
             $data['new_match'] =$newmatch;
         }else{
             $data['new_match'] =$this->db->where('gender',$gender)->limit(8)->get('free_user')->result_array();
         }
          //echo $this->db->last_query();
        $this->load->view('includes/header');
		$this->load->view('mydashboard',$data);
		$this->load->view('includes/footer');
  }

	public function membersearch(){
      
     	    $total=0;
   $id = $this->session->userdata('id');
    $plan = $this->db->where('id',$id)->get('free_user')->row()->plan;
    $total = $this->db->where('name',$plan)->get('plans')->row()->mobileno;
   // echo $this->db->last_query(); exit;
    $datas = $this->db->where('mem_id',$id)->group_by('partner_id')->get('view_mobile_details')->num_rows();
    
    if($datas) {
        
        $data['total'] = $total;
        $data['count'] = $datas;
    } else {
        
        $data['total'] = $total;
        $data['count'] = 0;
    }
    
	    
	    $genders = $this->session->userdata('gender');
	    $data['result'] = $this->db->where('id',$id)->get('free_user')->result_array();
	    if($genders == 'Male') {
	        $gender = 'Female';
	    } else {
	        $gender = 'Male';
	    } 
	    $data['premium_match'] = $this->db->where('gender',$gender)->limit(6)->get('free_user')->result_array();
	    $data['new_match'] = $this->db->where('gender',$gender)->limit(6)->get('free_user')->result_array();
	    
      	$this->load->view('includes/header');
		$this->load->view('mem_search',$data);
		$this->load->view('includes/footer');
  }
  
   public function midsearch(){
     //print_r($_POST);exit;
       $total=0;
   $id = $this->session->userdata('id');
    $plan = $this->db->where('id',$id)->get('free_user')->row()->plan;
    $total = $this->db->where('name',$plan)->get('plans')->row()->mobileno;
   // echo $this->db->last_query(); exit;
    $datas = $this->db->where('mem_id',$id)->group_by('partner_id')->get('view_mobile_details')->num_rows();
    
    if($datas) {
        
        $data['total'] = $total;
        $data['count'] = $datas;
    } else {
        
        $data['total'] = $total;
        $data['count'] = 0;
    }
    
	    
	    $genders = $this->session->userdata('gender');
	    $data['result'] = $this->db->where('id',$id)->get('free_user')->result_array();
	    if($genders == 'Male') {
	        $gender = 'Female';
	    } else {
	        $gender = 'Male';
	    } 
	    $data['premium_match'] = $this->db->where('gender',$gender)->limit(8)->get('free_user')->result_array();
      
        $mid = $this->input->post('mid');

        
   if($mid)
    {
      $this->db->where('mid',$mid);
    }
       
         $data['new_match'] = $this->db->where('gender',$gender)->limit(8)->get('free_user')->result_array();
         // echo $this->db->last_query();
        $this->load->view('includes/header');
		$this->load->view('mydashboard',$data);
		$this->load->view('includes/footer');
  }

  public function viewContacts(){
      
       $total=0;
   $id = $this->session->userdata('id');
    $plan = $this->db->where('id',$id)->get('free_user')->row()->plan;
    $total = $this->db->where('name',$plan)->get('plans')->row()->mobileno;
   // echo $this->db->last_query(); exit;
    $datas = $this->db->where('mem_id',$id)->group_by('partner_id')->get('view_mobile_details')->num_rows();
    
    if($datas) {
        
        $data['total'] = $total;
        $data['count'] = $datas;
    } else {
        
        $data['total'] = $total;
        $data['count'] = 0;
    }
    
	    
	    $genders = $this->session->userdata('gender');
	    $data['result'] = $this->db->where('id',$id)->get('free_user')->result_array();
	    if($genders == 'Male') {
	        $gender = 'Female';
	    } else {
	        $gender = 'Male';
	    } 
	    $viewme = $this->db->where('mem_id',$id)->get('view_mobile_details')->result_array();
	    foreach($viewme as $ro){
	      
	   $data['new_match']= $this->db->where('id',$ro['partner_id'])->get('free_user')->result_array();
	        
	    }
	  
		$this->load->view('includes/header');
		$this->load->view('viewed_contact',$data);
		$this->load->view('includes/footer');
		
  }
}
