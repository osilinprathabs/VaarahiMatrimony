<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Viewprofile extends CI_Controller {

	public function index()
	{
	    $id = 1;
	    $data['result'] = $this->db->where('id',$id)->get('free_user')->result_array();
		$this->load->view('includes/header');
		$this->load->view('view_profile',$data);
		$this->load->view('includes/footer');
	}
	 public function profile_view()
	{
	    $id =base64_decode($this->uri->segment(3));
	    $data['result'] = $this->db->where('id',$id)->get('free_user')->row();
		$this->load->view('includes/header');
		$this->load->view('myprofile',$data);
		
	}
	public function editprofile()
	{
	    $id =base64_decode($this->uri->segment(3));
	    $data['result'] = $this->db->where('id',$id)->get('free_user')->row();
		$this->load->view('includes/header');
		$this->load->view('profile_edit',$data);
		$this->load->view('includes/footer');
		 $this->load->view('includes/update_profile_footer');
		
	}
    
    public function update()
    {
    //   echo "<pre>"; print_r($_POST); exit;
          $insert_id  = $this->input->post('insert_id');
       
     
	  //$data['member_id'] = $insert_id;
	    
	    //print_r($data); exit;
	   
       
    $dobs      = date('Y-m-d',strtotime($_POST['dob']));
    $age      = (date('Y') - date('Y',strtotime($dobs)));
    
    $subcastes       = $this->input->post('subcaste');
//  @$sucaste_others = $this->input->post('sucaste_others');
    
//  if($subcastes=='Others') {
//      $subcaste = $subcastes.'-'.$sucaste_others;
//  } else {
//      $subcaste = $subcastes;
//  }
   
    $email = $this->input->post('email');
    $userid = $this->db->where('id',$insert_id)->get('free_user')->row()->userid;
    
    $datas['emailid']               = $this->input->post('email');
//  $datas['password']              = $this->input->post('password');
    $datas['name']                  = $this->input->post('name');
    $datas['gender']                = $this->input->post('gender'); 
    $datas['onbehalf']              = $this->input->post('onbehalf');
    $datas['birth_time']                = $this->input->post('birth_time');
//    $datas['birth_state']            = $this->input->post('birth_state');
    $datas['birth_city']                = $this->input->post('birth_city');
    $datas['date_of_birth']             = $dobs;
    $datas['age']                   = $age;
    $datas['maritalstatus']            = $this->input->post('maritalstatus');
    $datas['no_of_child']           = $this->input->post('no_of_child');
    //$no_of_child          = $this->input->post('no_of_children'); 
    $datas['mobileno2']             = $this->input->post('mobileno2');
    $datas['whatsapp_no']           = $this->input->post('whatsapp_no');
    $datas['education']             = $this->input->post('education');
    $datas['education_detail']      = $this->input->post('education_detail');
    $datas['employment']            = $this->input->post('employment');
    $datas['occupation']            = $this->input->post('occupation');
    $datas['company_name']          = $this->input->post('company_name');
    $datas['currency_value']        = $this->input->post('indian_currency_value');
    $datas['work_location']         = $this->input->post('work_location');
    $datas['work_state']            = $this->input->post('work_state');
    $datas['work_city']             = $this->input->post('work_city');
    $datas['height']                = $this->input->post('height');
    $datas['weight']                = $this->input->post('weight');
    $datas['body_type']             = $this->input->post('body_type');
    $datas['complexion']            = $this->input->post('complexion');
    $datas['disability']            = $this->input->post('disability');
    $datas['father_name']           = $this->input->post('father_name');
    $datas['father_status']         = $this->input->post('father_status');
    $datas['caste']                 = $this->input->post('caste');
    $datas['subcaste']              = $this->input->post('subcaste');
    $datas['father_gothram']        = $this->input->post('father_gothram');
    $datas['father_occupation']     = $this->input->post('father_occupation');
    $datas['mother_name']           = $this->input->post('mother_name');
    $datas['mother_status']         = $this->input->post('mother_status');
    $datas['mother_caste']          = $this->input->post('mother_caste');
    $datas['mother_subcaste']       = $this->input->post('mother_subcaste');
    $datas['mother_occupation']     = $this->input->post('mother_occupation');
    $datas['mother_gothram']        = $this->input->post('mother_gothram');
    $datas['no_of_siblings']        = $this->input->post('no_of_siblings');
    $datas['no_of_siblings_married']= $this->input->post('no_of_siblings_married');
    $datas['family_origin']         = $this->input->post('family_origin');
    $datas['family_type']           = $this->input->post('family_type');
    $datas['assets']                = implode('||',$this->input->post('assets'));
    $datas['gold_details']          = $this->input->post('gold_details');
    $datas['address']               = $this->input->post('address');
    $datas['country']               = $this->input->post('country');
    $datas['state']                 = $this->input->post('state');
    $datas['city']                  = $this->input->post('city');
    $datas['village']               = $this->input->post('village');

   
    $datas['language']              = $this->input->post('language');
    $datas['dasa']                  = $this->input->post('dasa');
    $datas['birth_year']              = $this->input->post('birth_year');
    $datas['birth_month']              = $this->input->post('birth_month');
    $datas['birth_date']              = $this->input->post('birth_date');
    // @$datas['partner_maritalstatus']= implode('||',@$this->input->post('partner_maritalstatus'));
    // @$datas['partner_education']    = implode('||',@$this->input->post('partner_education'));
    // @$datas['partner_occupation']   = implode('||',@$this->input->post('partner_occupation'));
    // @$datas['partner_dhosam_type']  = implode('||',@$this->input->post('partner_dhosam_type'));
    // $datas['partner_currency_value']= $this->input->post('partner_currency_value');
    // $datas['partner_currency_value_to']= $this->input->post('partner_currency_value_to');
    // $datas['partner_caste']         = $this->input->post('partner_caste');
    // $datas['partner_subcaste']      = $this->input->post('partner_subcaste');
    // $datas['partner_raasi']         = $this->input->post('partner_raasi');
    // $datas['partner_star']          = $this->input->post('partner_star');
    // $datas['partner_dhosam']        = $this->input->post('partner_dhosam');
    // $datas['partner_country']       = $this->input->post('partner_country');
    // $datas['partner_state']         = $this->input->post('partner_state');
    // $datas['partner_city']          = $this->input->post('partner_city');
    $datas['raasi']                 = $this->input->post('raasi');
    $datas['star']                  = $this->input->post('star');
    $datas['laknam']                = $this->input->post('laknam');
   // $datas['dhosam']                = $this->input->post('dhosam');
    $datas['dhosam_type']           = @$this->input->post('dhosam_type');
    $datas['branch_id']             = $this->input->post('branch_id');
    $datas['branch_name']           = $this->input->post('branch_name');
    $datas['branch_address']        = $this->input->post('branch_address');
    $datas['branch_contactno']      = $this->input->post('branch_contactno');
    $datas['date'] = date('Y-m-d');

        
//echo "<pre>"; print_r($data); exit;

      $result=$this->db->where('id',$insert_id)->update('free_user',$datas);
      
      if($result==true) {
         
         redirect('mydashboard');
      } else {
          redirect('mydashboard');
      }
}
	
    public function print()
	{
	    $id =base64_decode($this->uri->segment(3));
	    $data['result'] = $this->db->where('id',$id)->get('free_user')->result_array();
		$this->load->view('print_view_site',$data);
		
	}

}
