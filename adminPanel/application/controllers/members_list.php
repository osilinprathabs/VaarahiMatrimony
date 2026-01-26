<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Members_list extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		if($this->session->userdata('is_logged_in')=='')
		{
			$this->session->set_flashdata('msg','Login To Continue');
			redirect('login');
		}				
		$this->load->model('members_model','person');
		$this->load->model('bridelist_model','bride');
		$this->load->model('groomslist_model','grooms');
		$this->load->model('pending_model','pending');
		$this->load->model('paid_model','paid');
		$this->load->model('freemember_model','free_person');
		$this->load->model('premiummember_model','premium_person');
		$this->load->model('deletedmember_model','delete_person');
	}
	public function index()
	{
	

		$this->load->view('members_detail');
	}
	public function free()
	{
	
		$this->load->view('free_members');
	}
	public function premium()
	{

		$this->load->view('premium_members');
	}
	public function delete_list()
	{
		
		$this->load->view('deleted_members');
	}
	
	public function print_member()
	{
	    $id = base64_decode($this->uri->segment('3')); 
        $data['result'] = $this->db->where('id',$id)->get('free_user')->result_array();
		$this->load->view('print_view',$data);
	}
	
	public function add_member()
	{
	    $this->load->view('add_member');
	}
	
	public function upgrade_plan()
	{
	    //echo "<pre>"; print_r($_POST); exit;
	    $mem_id  = $this->input->post('mem_id');
	    $plan_id = $this->input->post('plan');
	    $date    = date('Y-m-d',strtotime($this->input->post('plan_date'))); 
	    
	    $plan = $this->db->where('id',$plan_id)->get('plans')->row()->name;
	    $amount = $this->db->where('id',$plan_id)->get('plans')->row()->amount;
        $validity = $this->db->where('id',$plan_id)->get('plans')->row()->validity;
        $newDate = date('Y-m-d', strtotime($date . ''.$validity.' days')); 
       
	    
	   $res = $this->db->where('id',$mem_id)->update('free_user',array('plan'=>$plan,'plan_validity'=>$newDate));
	    if($res) {
	        $this->db->where('mem_id',$mem_id)->delete('view_mobile_details');
	        redirect('members_list');
	    } else {
	        redirect('members_list');
	    }
	    
	}
	
	public function sent_msg()
	{
	    $emailid = 'rameshtnp@idreamdevelopers.org';
	    $userid = '10001';
	    $mobileno = '9999090999';
	    $password = '123456';
	    $message='<div style="background:#F6F6F6; font-family:Verdana, Arial, Helvetica, sans-serif; font-size:12px; margin:0; padding:0;">
			  <table cellspacing="0" cellpadding="0" border="0" height="100%" width="100%">
				<tr>
				  <td align="center" valign="top" style="padding:20px 0 20px 0">
					<table bgcolor="FFFFFF" cellspacing="0" cellpadding="10" border="0" width="650" style="border:1px solid 20262F;">
					  <tr>
						<td valign="top" align="center" style="background-color:#d91348;">
						  <a href="https://indianmatrimony.co"><img  src="https://indianmatrimony.co//assets/sales/images/logo.png" style="width: 25%;"></a></td>
						</tr>

						<tr>
						  <td valign="top" align="left">
						  <p></p>
							<p align="center"><b style="font-size:18px;">Register Successfully</b> </p>
							<p align="center">Username : <b>'.$mobileno.'</b></p> 
							<p align="center">Password : <b>'.$password.'</b></p> 
							  <br>
							</td>
						  </tr>
						</table >
						<table bgcolor="FFFFFF" cellspacing="0" cellpadding="10" border="0" width="650" style="border:1px solid #ccc;color:#FFFFF;">
						  <tr>
							<td bgcolor="#404040" align="left" style="background:#404040;text-align:left;color:#FFFFF;"><p style="font-size:12px; margin:0;"><span style="color: #fff;"><strong>Regards : <a href="http://demo.ind.in/matrimonial" style="color:white;text-decoration:none;">Indian MatriMony</a> </strong></span></p></td>
							<td bgcolor="#7eb347" align="right" style="background:#404040;text-align:right;color:#fff;font-size:12px;font-weight:bold;">

							  Team Copyright &copy; '.date('Y').' <a href="https://indianmatrimony.co" style="color:white;text-decoration:none;">Indian Matrimony</a>
							</td>
						  </tr>
						</table>
					  </td>
					</tr>
				  </table>
				</div>';
			$this->load->library('email');
	        $config['protocol'] = 'smtp';
	        $config['smtp_host'] = 'mail.indianmatrimony.co';
	        $config['smtp_user'] = 'info@indianmatrimony.co';
	        $config['smtp_pass'] = 'info@123456';
	        $config['smtp_port'] = 25;
	        $config['mailtype']='html';
	        $config['charset']='utf-8';
	        $config['mailpath']='/usr/sbin/sendmail';
            $this->email->initialize($config);
			$this->email->set_newline("\r\n");
			$this->email->set_mailtype("html");
			$this->email->from('info@demo.ind.in','Indian Matrimony');
			$this->email->to($emailid);
			$this->email->cc('');
			$this->email->bcc('');
			$this->email->subject('Indian MatriMony : Verify Your Email');
			$this->email->message($message);
		    $res = $this->email->send();
		    if($res) {
		        echo 'success';
		    } else {
		        echo 'Failed';
		    }
	}
	
	Public function get_userid()
{   			

	$query_update1 =$this->db->order_by('id','desc')->limit(1)->get('free_user')->result_array();
	foreach($query_update1 as $row)
	{
		$quotationnoss	  = $row['userid'];
		$new_bond_prefix  = 'IM';
		@$quotationnos    = str_replace($new_bond_prefix,'',$quotationnoss);
	}

	@$bond_no = $quotationnos;
	if(is_null($bond_no))
	{
		$default_bond ='IM100001';
		$new_bond_noo = $default_bond;
	} 
	else 
	{
		$bondLen = strlen($bond_no);
		$bondOnlyNum = filter_var($quotationnos, FILTER_SANITIZE_NUMBER_INT);
		$new_bond_noo = $new_bond_prefix.sprintf('%0'.$bondLen.'d', $bondOnlyNum + 1);
	}
	return $vid = $new_bond_noo;
}
	
	function freeregister()
    {
		
	$dob = $this->input->post('year')."-".$this->input->post('month')."-".$this->input->post('day');
	$dobs      = date('Y-m-d',strtotime($dob));
	$age      = (date('Y') - date('Y',strtotime($dobs)));
	
	$subcastes       = $this->input->post('subcaste');
	@$sucaste_others = $this->input->post('sucaste_others');
	
	if($subcastes=='Others') {
	    $subcaste = $subcastes.'-'.$sucaste_others;
	} else {
	    $subcaste = $subcastes;
	}

	$userid 		        = $this->get_userid();	
	$emailid 		        = $this->input->post('email');
	$password 		        = $this->input->post('password');
	$name 			        = $this->input->post('name');
	$gender 		        = $this->input->post('gender'); 
    $onbehalf		        = $this->input->post('onbehalf');        
    $date_of_birth 	        = $dob;
    $age 	                = $age;
    $marital_status	        = $this->input->post('marital_status');
    $no_of_child 	        = $this->input->post('no_of_children');		
	$religion 		        = $this->input->post('religion');        		
	$caste 			        = $this->input->post('caste');
	$subcaste 		        = $this->input->post('subcaste');
	$gothram 		        = $this->input->post('gothram');
	$astro 			        = $this->input->post('raasi');
	$star 			        = $this->input->post('star');
	$mother_tongue          = $this->input->post('mother_tongue');
	$dhosam 		        = $this->input->post('dhosam');
	@$dhosam_type 	        = implode(',',@$this->input->post('dhosam_type'));
	$citizenship 	        = $this->input->post('citizenship');
	$work_locationid 	    = $this->input->post('work_location');
	$stateid 			    = $this->input->post('states');
	$cityid 			    = $this->input->post('city');
    $mobileno 		        = $this->input->post('mobileno');			
    $height 		        = $this->input->post('height');
    $weight 		        = $this->input->post('weight');
    $body_type 		        = $this->input->post('body_type');
    $complexion 	        = $this->input->post('complexion');
    $eating_habits 	        = $this->input->post('eating_habits');
    $father_occupation      = $this->input->post('father_occupation');
    $mother_occupation 	    = $this->input->post('mother_occupation');
    $no_of_brother 		    = $this->input->post('no_of_brother');
    $noof_brother_married 	= $this->input->post('noof_brother_married');
    $no_of_sister 		    = $this->input->post('no_of_sister');
    $noof_sister_married 	= $this->input->post('noof_sister_married');
	$family_status 	        = $this->input->post('family_status');
	$family_type 	        = $this->input->post('family_type');
	$family_values 	        = $this->input->post('family_values');
	$disability 	        = $this->input->post('disability');
	$education 		        = $this->input->post('education');
	$employed_in 	        = $this->input->post('employed_in');
	$occupation 	        = $this->input->post('occupation');
	$self_detail 	        = $this->input->post('self_detail');
	$currency 		        = $this->input->post('currency');
	$currency_value         = $this->input->post('indian_currency_value');
	$otp 			        = random_string('numeric', 4); 	
	
	$heightid = $this->db->select('id')->where('height',$height)->get('height')->row()->id;
      	
    $work_location = $this->db->select('country')->where('countryid',$work_locationid)->get('country')->row()->country;
    $state = $this->db->select('statename')->where('id',$stateid)->get('state')->row()->statename;
    $city = $this->db->select('city')->where('id',$cityid)->get('city')->row()->city;
    //$data = $this->send_sms1($mobileno,$otp);		
    $data=array(
		 	'date'							=> date('Y-m-d'),
         	'userid'						=> $userid, 		 
         	'emailid'						=> $emailid,
         	'password'				 		=> $password,		 
		 	'name'						 	=> $name,
		 	'gender'					 	=> $gender,
         	'onbehalf'				 		=> $onbehalf,		 
         	'date_of_birth'	   				=> $date_of_birth,		 
            'maritalstatus'	   				=> $marital_status,
            'no_of_child'		   			=> $no_of_child, 		 
            'religionid'		   			=> $religion,        
		    'caste'					   		=> $caste,          
            'subcaste'			   			=> $subcaste,
            'gothram'				   		=> $gothram,
            'astro'					   		=> $astro,		 
		 	'star'					   		=> $star,
		 	'mother_tongue' 				=> $mother_tongue,
		 	'dhosam'					 	=> $dhosam,
		 	'dhosam_type'			 		=> $dhosam_type,
		 	'citizenship'			 		=> $citizenship,
		 	'work_locationid'		 		=> $work_locationid,
		 	'work_location'                 => $work_location,
		 	'state_id'						=> $stateid,
            'state'						 	=> $state,
            'city_id'						=> $cityid, 
            'city'						 	=> $city, 
            'mobileno'				 		=> $mobileno,
            'heightid'					 	=> $heightid,
            'height'					 	=> $height,	
            'weight'					 	=> $weight,	
            'body_type'					 	=> $body_type,	
            'complexion'					=> $complexion,	
            'eating_habits'					=> $eating_habits,	
            'father_occupation'				=> $father_occupation,	
            'mother_occupation'				=> $mother_occupation,	
            'no_of_brother'					=> $no_of_brother,	
            'noof_brother_married'			=> $noof_brother_married,	
            'no_of_sister'					=> $no_of_sister,	
            'noof_sister_married'			=> $noof_sister_married,	
		 	'family_status'    				=> $family_status,
		 	'family_type'			 		=> $family_type,
		 	'family_values'		 			=> $family_values,
		 	'disability'			 		=> $disability,
		 	'install_type'                  => 'Web',
		 	'status'						=> 1,
		 	'mobile_verification_status'	=> 1,
		 	'email_verification_status'		=> 2,		 		 
		 	'usertype'						=> 'free_user',
		 	'education'						=> $education,
		 	'employed_in'					=> $employed_in,
		 	'occupation'					=> $occupation,
		 	'self_detail'					=> $self_detail,
		 	'currency'						=> $currency,
		 	'currency_value'				=> $currency_value		 
	  			);

//echo "<pre>"; print_r($data); exit;
	  //$result=$this->model->addfreeuser($data);
	  $result = $this->db->insert('freeuser',$data);
      if($result==true)
		{
		  // email verification	
          $message='<div style="background:#F6F6F6; font-family:Verdana, Arial, Helvetica, sans-serif; font-size:12px; margin:0; padding:0;">
			  <table cellspacing="0" cellpadding="0" border="0" height="100%" width="100%">
				<tr>
				  <td align="center" valign="top" style="padding:20px 0 20px 0">
					<table bgcolor="FFFFFF" cellspacing="0" cellpadding="10" border="0" width="650" style="border:1px solid 20262F;">
					  <tr>
						<td valign="top" align="center" style="background-color:#d91348;">
						  <a href="https://indianmatrimony.co"><img  src="https://indianmatrimony.co//assets/sales/images/logo.png" style="width: 25%;"></a></td>
						</tr>

						<tr>
						  <td valign="top" align="left">
						  <p></p>
							<p align="center"><b style="font-size:18px;">Register Successfully</b> </p>
							<p align="center">Username : <b>'.$mobileno.'</b></p> 
							<p align="center">Password : <b>'.$password.'</b></p> 
							  <br>
							</td>
						  </tr>
						</table >
						<table bgcolor="FFFFFF" cellspacing="0" cellpadding="10" border="0" width="650" style="border:1px solid #ccc;color:#FFFFF;">
						  <tr>
							<td bgcolor="#404040" align="left" style="background:#404040;text-align:left;color:#FFFFF;"><p style="font-size:12px; margin:0;"><span style="color: #fff;"><strong>Regards : <a href="http://demo.ind.in/matrimonial" style="color:white;text-decoration:none;">Indian MatriMony</a> </strong></span></p></td>
							<td bgcolor="#7eb347" align="right" style="background:#404040;text-align:right;color:#fff;font-size:12px;font-weight:bold;">

							  Team Copyright &copy; '.date('Y').' <a href="https://indianmatrimony.co" style="color:white;text-decoration:none;">Indian Matrimony</a>
							</td>
						  </tr>
						</table>
					  </td>
					</tr>
				  </table>
				</div>';
			$this->load->library('email');
	        $config['protocol'] = 'smtp';
	        $config['smtp_host'] = 'mail.indianmatrimony.co';
	        $config['smtp_user'] = 'info@indianmatrimony.co';
	        $config['smtp_pass'] = 'info@123456';
	        $config['smtp_port'] = 25;
	        $config['mailtype']='html';
	        $config['charset']='utf-8';
	        $config['mailpath']='/usr/sbin/sendmail';
            $this->email->initialize($config);
			$this->email->set_newline("\r\n");
			$this->email->set_mailtype("html");
			$this->email->from('info@demo.ind.in','Indian Matrimony');
			$this->email->to($emailid);
			$this->email->cc('');
			$this->email->bcc('');
			$this->email->subject('Indian MatriMony : Verify Your Email');
			$this->email->message($message);
		    $res = $this->email->send();
			// email verification
		//	$data['mobileno'] = $mobileno;
			$this->load->view('members_list/add_member');
		}
		else
		{
			$this->load->view('members_list/add_member');
		}	  
	}
	
	public function profile()
	{
	   $id=base64_decode($this->uri->segment(3)); 
	 
	   $data['profile'] = $this->db->where('id',$id)->get('free_user')->result_array();
	  
	   $data['aadhaar_image'] = $this->db->where('userid',$id)->get('aadhaar_image')->result_array();

	   $data['passport_image'] = $this->db->where('userid',$id)->get('passport_image')->result_array();
	   //print_r( $data['image']);exit;
	   $this->load->view('profile_view',$data);
	    
	}

	
	public function approve_person($id)
	{
	   
	   $this->db->where('id',$id)->update('free_user',array('verify_status'=>1));
	   echo json_encode(array("status" => TRUE));
	    
	}
	
	public function suspend_person($id)
	{  
	   $this->db->where('id',$id)->update('free_user',array('status'=>2));
	   echo json_encode(array("status" => TRUE));
	    
	}
	
// 	public function suspend_person($id)
// 	{
// 	   $userid = $this->input->post('userid');
// 	   $id = $this->input->post('id');
	   
// 	   $data = $this->db->where('id',$id)->update('free_user',array('status'=>2));
	   
// 	   if($data) {
// 	      echo json_encode(array("status" => TRUE));
// 	   } else {
// 	       echo json_encode(array("status" => FALSE));
// 	   }
	    
// 	}
	
	public function approve_posts()
	{
	   // echo "<pre>"; print_r($_POST); exit;
	   $userid = $this->input->post('userid');
	   $id = $this->input->post('id');
	   
	   $this->db->where('userid',$id)->update('profile_images',array('status'=>1));
	   
	   $data['profile'] = $this->db->where('id',$id)->get('free_user')->result_array();
	   $this->load->view('profile_view',$data);
	    
	}
	
	
	public function reject_posts()
	{
	   $userid = $this->input->post('userid');
	   $id = $this->input->post('id');
	   
	   $this->db->where('userid',$userid)->update('user_profile_images',array('status'=>2));
	   
	   $data['profile'] = $this->db->where('id',$id)->get('free_user')->result_array();
	   $this->load->view('profile_view',$data);
	    
	}
	
	public function excel_new()
	{
	    $this->load->library('excel');
        $this->excel->setActiveSheetIndex(0);
        $this->excel->getActiveSheet()->setTitle('Member List');
        
        
        $this->excel->getActiveSheet()->setCellValue('A1', 'Member List');
        $this->excel->getActiveSheet()->setCellValue('A2', 'Date');
        $this->excel->getActiveSheet()->setCellValue('B2', 'User ID');
        $this->excel->getActiveSheet()->setCellValue('C2', 'Mobile No');
      
        $this->excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        //make the font become bold
        $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setSize(16);
        $this->excel->getActiveSheet()->getStyle('A1')->getFill()->getStartColor()->setARGB('#333');

      for($col = ord('A'); $col <= ord('C'); $col++){
        $this->excel->getActiveSheet()->getColumnDimension(chr($col))->setAutoSize(true);
        $this->excel->getActiveSheet()->getStyle(chr($col))->getFont()->setSize(12);
        $this->excel->getActiveSheet()->getStyle(chr($col))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      }
        // $exceldata="";
        
        // $datas['date']='18-11-2020';
        // $datas['userid']='SSM4003';
        // $datas['mobileno']='9956453443';
    
        // $exceldata[] = $datas;
        
        $i = 3;
        
    //     if(count($exceldata) > 0)
    //   {
    //     $this->excel->getActiveSheet()->fromArray($exceldata, null, 'A3');
    //   }
      
      $this->excel->getActiveSheet()->setCellValue('A'.$i, '123');
        $this->excel->getActiveSheet()->setCellValue('B'.$i, 'fdfdf');
        $this->excel->getActiveSheet()->setCellValue('C'.$i, 'sdsds');

      $this->excel->getActiveSheet()->getStyle('A3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $this->excel->getActiveSheet()->getStyle('B3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $this->excel->getActiveSheet()->getStyle('C3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    

      
      $filename='Member List Report-'.date('d/m/y').'.xls'; //save our workbook as this file name
      header('Content-Type: application/vnd.ms-excel'); //mime type
      header('Content-Disposition: attachment;filename="'.$filename.'"'); //tell browser what's the file name
      header('Cache-Control: max-age=0'); //no cache
      $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');  
      $objWriter->save('php://output');
      
      redirect('members_list');
	}

	public function excel_download()
	{
	    
		$this->load->library('excel');
      $this->excel->setActiveSheetIndex(0);
      //name the worksheet
      $this->excel->getActiveSheet()->setTitle('Member List');
      //set cell A1 content with some text
      
      $this->excel->getActiveSheet()->setCellValue('A1', 'Member List');
      $this->excel->getActiveSheet()->setCellValue('A2', 'Date');
      $this->excel->getActiveSheet()->setCellValue('B2', 'User ID');
      $this->excel->getActiveSheet()->setCellValue('C2', 'Mobile No');
      $this->excel->getActiveSheet()->setCellValue('D2', 'Email ID');
      $this->excel->getActiveSheet()->setCellValue('E2', 'Password');
      $this->excel->getActiveSheet()->setCellValue('F2', 'Name');
      $this->excel->getActiveSheet()->setCellValue('G2', 'Last Name');
      $this->excel->getActiveSheet()->setCellValue('H2', 'Gender');
      $this->excel->getActiveSheet()->setCellValue('I2', 'Behalf Of');
      $this->excel->getActiveSheet()->setCellValue('J2', 'DOB');
      $this->excel->getActiveSheet()->setCellValue('K2', 'Age');
      $this->excel->getActiveSheet()->setCellValue('L2', 'Married Status');
      $this->excel->getActiveSheet()->setCellValue('M2', 'Gothram');
      $this->excel->getActiveSheet()->setCellValue('N2', 'Caste');
      $this->excel->getActiveSheet()->setCellValue('O2', 'State');
      $this->excel->getActiveSheet()->setCellValue('P2', 'City');


      //merge cell A1 until C1
      $this->excel->getActiveSheet()->mergeCells('A1:P1');
      //set aligment to center for that merged cell (A1 to C1)
      $this->excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      //make the font become bold
      $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
      $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setSize(16);
      $this->excel->getActiveSheet()->getStyle('A1')->getFill()->getStartColor()->setARGB('#333');

      for($col = ord('A'); $col <= ord('M'); $col++){
        $this->excel->getActiveSheet()->getColumnDimension(chr($col))->setAutoSize(true);
        $this->excel->getActiveSheet()->getStyle(chr($col))->getFont()->setSize(12);
        $this->excel->getActiveSheet()->getStyle(chr($col))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      }
 $exceldata="";     
$list = $this->db->get('free_user')->result_array();
$data = array();
@$no = $_POST['start'];
$a=1;
$totalamount[]=array();
foreach ($list as $person) {

        $datas['date']=date('d-m-Y',strtotime($person['date']));
        $datas['totQtys']=$person['userid'];
        $datas['userid']=$person['mobileno'];
        $datas['emailid']=$person['emailid'];
        $datas['password']=$person['password'];
        $datas['name']=$person['name'];
        $datas['last_name']=$person['last_name'];
        $datas['gender']=$person['gender'];
        $datas['onbehalf']=$person['onbehalf'];
        $datas['date_of_birth']=$person['date_of_birth'];
        $datas['age']=$person['age'];
        $datas['maritalstatus']=$person['maritalstatus'];
        $datas['religion']=$person['father_gothram'];
        $datas['caste']=$person['caste'];
        $datas['state']=$person['state'];
        $datas['city']=$person['city'];
    
        $exceldata[] = $datas;
}

if(count($exceldata) > 0)
      {
        $this->excel->getActiveSheet()->fromArray($exceldata, null, 'A3');
      }

      $this->excel->getActiveSheet()->getStyle('A3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $this->excel->getActiveSheet()->getStyle('B3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $this->excel->getActiveSheet()->getStyle('C3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $this->excel->getActiveSheet()->getStyle('D3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $this->excel->getActiveSheet()->getStyle('E3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $this->excel->getActiveSheet()->getStyle('F3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $this->excel->getActiveSheet()->getStyle('G3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $this->excel->getActiveSheet()->getStyle('H3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $this->excel->getActiveSheet()->getStyle('I3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $this->excel->getActiveSheet()->getStyle('J3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $this->excel->getActiveSheet()->getStyle('K3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $this->excel->getActiveSheet()->getStyle('L3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $this->excel->getActiveSheet()->getStyle('M3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $this->excel->getActiveSheet()->getStyle('N3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $this->excel->getActiveSheet()->getStyle('O3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $this->excel->getActiveSheet()->getStyle('P3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    

      
      $filename='Member List Report-'.date('d/m/y').'.xls'; //save our workbook as this file name
      header('Content-Type: application/vnd.ms-excel'); //mime type
      header('Content-Disposition: attachment;filename="'.$filename.'"'); //tell browser what's the file name
      header('Cache-Control: max-age=0'); //no cache
      $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');  
      $objWriter->save('php://output');
      
      redirect('members_list');
	}
	public function member_list()
	{
		$list = $this->person->get_datatables();
		//echo $this->db->last_query();
		$data = array();
		$no = $_POST['start'];
		$a=1;
		foreach ($list as $person) {
			$no++;
			$verify_status1 = $person->verify_status;
			$status = $person->status;
			if($verify_status1==0){
				$verify_status = '<p style="color:red;">Pending</p>';
			}else{
				$verify_status = '<p style="color:green;">Verified</p>';
			}
			if($status==1){
				$email_status = '<p style="color:green;">Active</p>';
			}else if($status==2){
				$email_status = '<p style="color:red;">Suspend</p>';
			}
			else if($status==3){
				$email_status = '<p style="color:yellow;">Reject</p>';
			}
			else {
				$email_status = '<p style="color:Blue;">Deleted</p>';
			}
			$row = array();
			$row[] = $a++;
			$row[] = date('d-m-Y',strtotime($person->date));
			$row[] = $person->mid;
			$row[] = $person->gender;
			$row[] = $person->name;
			$row[] = $person->mobileno;
			$row[] = $person->password;
			$row[] = $person->otp;
			$row[] = $verify_status;
			$row[] = $email_status;			
			$code=base64_encode($person->id);
			$row[] = '<a class="btn btn-primary btn-custom waves-effect waves-light" href="'.base_url('members_list/profile/'.$code).'"  >View</a>';		
			$row[] = '<div class="btn-group">
                    <button type="button" class="btn btn-purple btn-custom dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false">Manage <span class="caret"></span></button>
                       <ul class="dropdown-menu" role="menu"> 
                       <li><a href="'.base_url().'add_message/add_msg/'.base64_encode($person->id).'" style="color: #0066b3;">Message</a></li>
                       <li><a href="javascript:void()" onclick="approve('."'".$person->id."'".')"" style="color: #0066b3;">Approve</a></li> 
                       <li><a href="javascript:void(0)" onclick="addmid('."'".$person->id."'".')" style="color: #0066b3;;">MID No</a></li>  
					        <li><a href="javascript:void()" onclick="#" style="color: #0066b3;;">Reject</a></li> 
                            <li><a href="javascript:void()" onclick="suspend('."'".$person->id."'".')" style="color: #0066b3;;">Suspend</a></li> 
							<li><a href="javascript:void()" onclick="delete_person('."'".$person->id."'".')" style="color: #0066b3;;">Delete</a></li>                           
                        </ul>
                      </div>';
			$data[] = $row;
		}
		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->person->count_all(),
			"recordsFiltered" => $this->person->count_filtered(),
			"data" => $data,
			);
		//output to json format
		echo json_encode($output);
	}
	
	public function brides_list()
	{
	    //print_r($data); exit;
		$this->load->view('brides_list');
	}
	
	public function updatemid(){
	    
	    
	    $result=$this->db->where('id',$this->input->post('mmid'))->update('free_user',array('mid'=>$this->input->post('mid')));
	    if($result){
	       $this->session->set_flashdata('msg','MID Update successfully');
	        redirect('members_list');
	    }else{
	       $this->session->set_flashdata('msg1','MID Update Failed');
	        redirect('members_list');
	    }
	}
	public function brides_lists()
	{
		$list = $this->bride->get_datatables();
		//echo $this->db->last_query();
		$data = array();
		$no = $_POST['start'];
		$a=1;
		foreach ($list as $person) {
			$no++;
			$verify_status1 = $person->verify_status;
			$status = $person->status;
			if($verify_status1==0){
				$verify_status = '<p style="color:red;">Pending</p>';
			}else{
				$verify_status = '<p style="color:green;">Verified</p>';
			}
			if($status==1){
				$email_status = '<p style="color:green;">Active</p>';
			}else if($status==2){
				$email_status = '<p style="color:red;">Suspend</p>';
			}
			else if($status==3){
				$email_status = '<p style="color:yellow;">Reject</p>';
			}
			else {
				$email_status = '<p style="color:Blue;">Deleted</p>';
			}
			$row = array();
			$row[] = $a++;
			$row[] = date('d-m-Y',strtotime($person->date));
			$row[] = $person->userid;
			$row[] = $person->gender;
			$row[] = $person->name;
			$row[] = $person->mobileno;
			$row[] = $verify_status;
			$row[] = $email_status;			
			$code=base64_encode($person->id);
			$row[] = '<a class="btn btn-primary btn-custom waves-effect waves-light" href="'.base_url('members_list/profile/'.$code).'"  >View</a>';		
			$row[] = '<div class="btn-group">
                    <button type="button" class="btn btn-purple btn-custom dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false">Manage <span class="caret"></span></button>
                       <ul class="dropdown-menu" role="menu"> 
                       <li><a href="'.base_url().'add_message/add_msg/'.base64_encode($person->id).'" style="color: #0066b3;">Message</a></li>
                       <li><a href="javascript:void()" onclick="approve('."'".$person->id."'".')"" style="color: #0066b3;">Approve</a></li>        
					        <li><a href="javascript:void()" onclick="#" style="color: #0066b3;;">Reject</a></li> 
                            <li><a href="javascript:void()" onclick="suspend('."'".$person->id."'".')" style="color: #0066b3;;">Suspend</a></li> 
							<li><a href="javascript:void()" onclick="delete_person('."'".$person->id."'".')" style="color: #0066b3;;">Delete</a></li>                           
                        </ul>
                      </div>';
			$data[] = $row;
		}
		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->bride->count_all(),
			"recordsFiltered" => $this->bride->count_filtered(),
			"data" => $data,
			);
		//output to json format
		echo json_encode($output);
	}
	
	public function grooms_list()
	{
	    
		$this->load->view('grooms_list');
	}
	
	public function grooms_lists()
	{
		$list = $this->grooms->get_datatables();
		//echo $this->db->last_query();
		$data = array();
		$no = $_POST['start'];
		$a=1;
		foreach ($list as $person) {
			$no++;
			$verify_status1 = $person->verify_status;
			$status = $person->status;
			if($verify_status1==0){
				$verify_status = '<p style="color:red;">Pending</p>';
			}else{
				$verify_status = '<p style="color:green;">Verified</p>';
			}
			if($status==1){
				$email_status = '<p style="color:green;">Active</p>';
			}else if($status==2){
				$email_status = '<p style="color:red;">Suspend</p>';
			}
			else if($status==3){
				$email_status = '<p style="color:yellow;">Reject</p>';
			}
			else {
				$email_status = '<p style="color:Blue;">Deleted</p>';
			}
			$row = array();
			$row[] = $a++;
			$row[] = date('d-m-Y',strtotime($person->date));
			$row[] = $person->userid;
			$row[] = $person->gender;
			$row[] = $person->name;
			$row[] = $person->mobileno;
			$row[] = $verify_status;
			$row[] = $email_status;			
			$code=base64_encode($person->id);
			$row[] = '<a class="btn btn-primary btn-custom waves-effect waves-light" href="'.base_url('members_list/profile/'.$code).'"  >View</a>';		
			$row[] = '<div class="btn-group">
                    <button type="button" class="btn btn-purple btn-custom dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false">Manage <span class="caret"></span></button>
                       <ul class="dropdown-menu" role="menu"> 
                       <li><a href="'.base_url().'add_message/add_msg/'.base64_encode($person->id).'" style="color: #0066b3;">Message</a></li>
                       <li><a href="javascript:void()" onclick="approve('."'".$person->id."'".')"" style="color: #0066b3;">Approve</a></li>        
					        <li><a href="javascript:void()" onclick="#" style="color: #0066b3;;">Reject</a></li> 
                            <li><a href="javascript:void()" onclick="suspend('."'".$person->id."'".')" style="color: #0066b3;;">Suspend</a></li> 
							<li><a href="javascript:void()" onclick="delete_person('."'".$person->id."'".')" style="color: #0066b3;;">Delete</a></li>                           
                        </ul>
                      </div>';
			$data[] = $row;
		}
		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->grooms->count_all(),
			"recordsFiltered" => $this->grooms->count_filtered(),
			"data" => $data,
			);
		//output to json format
		echo json_encode($output);
	}
	
	public function pending_member()
	{
		$this->load->view('pending_list');
	}
	
	public function pending_list()
	{
		$list = $this->pending->get_datatables();
		//echo $this->db->last_query();
		$data = array();
		$no = $_POST['start'];
		$a=1;
		foreach ($list as $person) {
			$no++;
			$verify_status1 = $person->verify_status;
			$status = $person->status;
			if($verify_status1==0){
				$verify_status = '<p style="color:red;">Pending</p>';
			}else{
				$verify_status = '<p style="color:green;">Verified</p>';
			}
			if($status==1){
				$email_status = '<p style="color:green;">Active</p>';
			}else if($status==2){
				$email_status = '<p style="color:red;">Suspend</p>';
			}
			else if($status==3){
				$email_status = '<p style="color:yellow;">Reject</p>';
			}
			else {
				$email_status = '<p style="color:Blue;">Deleted</p>';
			}
			$row = array();
			$row[] = $a++;
			$row[] = date('d-m-Y',strtotime($person->date));
			$row[] = $person->userid;
			$row[] = $person->gender;
			$row[] = $person->name;
			$row[] = $person->mobileno;
			$row[] = $verify_status;
			$row[] = $email_status;			
			$code=base64_encode($person->id);
			$row[] = '<a class="btn btn-primary btn-custom waves-effect waves-light" href="'.base_url('members_list/profile/'.$code).'"  >View</a>';		
			$row[] = '<div class="btn-group">
                    <button type="button" class="btn btn-purple btn-custom dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false">Manage <span class="caret"></span></button>
                       <ul class="dropdown-menu" role="menu"> 
                       <li><a href="'.base_url().'add_message/add_msg/'.base64_encode($person->id).'" style="color: #0066b3;">Message</a></li>
                       <li><a href="javascript:void()" onclick="approve('."'".$person->id."'".')"" style="color: #0066b3;">Approve</a></li>        
					        <li><a href="javascript:void()" onclick="#" style="color: #0066b3;;">Reject</a></li> 
                            <li><a href="javascript:void()" onclick="suspend('."'".$person->id."'".')" style="color: #0066b3;;">Suspend</a></li> 
							<li><a href="javascript:void()" onclick="delete_person('."'".$person->id."'".')" style="color: #0066b3;;">Delete</a></li>                           
                        </ul>
                      </div>';
			$data[] = $row;
		}
		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->pending->count_all(),
			"recordsFiltered" => $this->pending->count_filtered(),
			"data" => $data,
			);
		//output to json format
		echo json_encode($output);
	}
	
	
	public function paid_member()
	{
		$this->load->view('paid_list');
	}
	
	public function paid_list()
	{
		$list = $this->paid->get_datatables();
		//echo $this->db->last_query();
		$data = array();
		$no = $_POST['start'];
		$a=1;
		foreach ($list as $person) {
			$no++;
			
			$row = array();
			$row[] = $a++;
			$row[] = date('d-m-Y',strtotime($person->date));
			$row[] = $person->userid;
			$row[] = $person->gender;
			$row[] = $person->name;
			$row[] = $person->mobileno;
			$row[] = $person->plan;
			$row[] = date('d-m-Y',strtotime($person->plan_validity));
			$code=base64_encode($person->id);
			$row[] = '<a class="btn btn-primary btn-custom waves-effect waves-light" href="'.base_url('members_list/profile/'.$code).'"  >View</a>';		
			
			$data[] = $row;
		}
		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->paid->count_all(),
			"recordsFiltered" => $this->paid->count_filtered(),
			"data" => $data,
			);
		//output to json format
		echo json_encode($output);
	}
	
    public function ajax_list()
	{
		$list = $this->free_person->get_datatables();
		//echo $this->db->last_query();
		$data = array();
		$no = $_POST['start'];
		$a=1;
		foreach ($list as $person) {
			$no++;
			$mobile_verification = $person->mobile_verification_status;
			$status = $person->status;
			if($mobile_verification==1){
				$mobile_status = '<p style="color:red;">Pending</p>';
			}else{
				$mobile_status = '<p style="color:green;">Verified</p>';
			}
			if($status==1){
				$email_status = '<p style="color:green;">Active</p>';
			}else if($status==2){
				$email_status = '<p style="color:red;">Suspend</p>';
			}
			else if($status==3){
				$email_status = '<p style="color:yellow;">Reject</p>';
			}
			$row = array();
			$row[] = $a++;
			$row[] = date('d-m-Y',strtotime($person->date));
			$row[] = $person->userid;
			$row[] = $person->gender;
			$row[] = $person->name;
			$row[] = $person->mobileno;
			$row[] = $person->password;
			$row[] = $mobile_status;
			$row[] = $email_status;	
			$code=base64_encode($person->id);
			$row[] = '<a class="btn btn-primary btn-custom waves-effect waves-light" href="'.base_url('members_list/profile/'.$code).'"  >View</a>';		
			$row[] = '<div class="btn-group">
                    <button type="button" class="btn btn-purple btn-custom dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false">Manage <span class="caret"></span></button>
                       <ul class="dropdown-menu" role="menu">                           
					        <li><a href="javascript:void()" onclick="#" style="color: #0066b3;;">Reject</a></li> 
                            <li><a href="javascript:void()" onclick="#" style="color: #0066b3;;">Suspend</a></li> 
							<li><a href="javascript:void()" onclick="delete_person('."'".$person->id."'".')" style="color: #0066b3;;">Delete</a></li>                           
                        </ul>
                      </div>';
			$data[] = $row;
		}
		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->person->count_all(),
			"recordsFiltered" => $this->person->count_filtered(),
			"data" => $data,
			);
		//output to json format
		echo json_encode($output);
	}
	public function ajax_list1()
	{
		$list = $this->premium_person->get_datatables();
	//	echo $this->db->last_query();
		$data = array();
		$no = $_POST['start'];
		$a=1;
		foreach ($list as $person) {
			$no++;
			$mobile_verification = $person->mobile_verification_status;
			$status = $person->status;
			if($mobile_verification==1){
				$mobile_status = '<p style="color:red;">Pending</p>';
			}else{
				$mobile_status = '<p style="color:green;">Verified</p>';
			}
			if($status==1){
				$email_status = '<p style="color:green;">Active</p>';
			}else if($status==2){
				$email_status = '<p style="color:red;">Suspend</p>';
			}
			else if($status==3){
				$email_status = '<p style="color:yellow;">Reject</p>';
			}
			$row = array();
			$row[] = $a++;
			$row[] = date('d-m-Y',strtotime($person->date));
			$row[] = $person->userid;
			$row[] = $person->gender;
			$row[] = $person->name;
			$row[] = $person->mobileno;
			$row[] = $person->password;
			$row[] = $person->package;
			$row[] = $email_status;	
			$code=base64_encode($person->id);
			$row[] = '<a class="btn btn-primary btn-custom waves-effect waves-light" href="'.base_url('members_list/profile/'.$code).'"  >View</a>';		
			$row[] = '<div class="btn-group">
                    <button type="button" class="btn btn-purple btn-custom dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false">Manage <span class="caret"></span></button>
                       <ul class="dropdown-menu" role="menu">                           
					        <li><a href="javascript:void()" onclick="#" style="color: #0066b3;;">Reject</a></li> 
                            <li><a href="javascript:void()" onclick="#" style="color: #0066b3;;">Suspend</a></li> 
							<li><a href="javascript:void()" onclick="delete_person('."'".$person->id."'".')" style="color: #0066b3;;">Delete</a></li>                           
                        </ul>
                      </div>';
			$data[] = $row;
		}
		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->premium_person->count_all(),
			"recordsFiltered" => $this->premium_person->count_filtered(),
			"data" => $data,
			);
		//output to json format
		echo json_encode($output);
	}
	
	public function deleted_list()
	{
		$list = $this->delete_person->get_datatables();
		//echo $this->db->last_query();
		$data = array();
		$no = $_POST['start'];
		$a=1;
		foreach ($list as $person) {
			$no++;
			$mobile_verification = $person->mobile_verification_status;
			$status = $person->status;
			if($mobile_verification==1){
				$mobile_status = '<p style="color:red;">Pending</p>';
			}else{
				$mobile_status = '<p style="color:green;">Verified</p>';
			}
			
			$row = array();
			$row[] = $a++;
			$row[] = date('d-m-Y',strtotime($person->date));
			$row[] = $person->userid;
			$row[] = $person->gender;
			$row[] = $person->name;
			$row[] = $person->mobileno;
			$row[] = $person->password;
			$row[] = $mobile_status;
			$code=base64_encode($person->id);
			$row[] = '<a class="btn btn-primary btn-custom waves-effect waves-light" href="'.base_url('members_list/profile/'.$code).'"  >View</a>';		
			$row[] = '<div class="btn-group">
                    <button type="button" class="btn btn-purple btn-custom dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false">Manage <span class="caret"></span></button>
                       <ul class="dropdown-menu" role="menu">                           
					        <li><a href="javascript:void()" onclick="#" style="color: #0066b3;;">Reject</a></li> 
                            <li><a href="javascript:void()" onclick="#" style="color: #0066b3;;">Suspend</a></li> 
							<li><a href="javascript:void(0)" onclick="delete_lastone('."'".$person->id."'".')" style="color: #0066b3;;">Delete</a></li>                           
                        </ul>
                      </div>';
			$data[] = $row;
		}
		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->delete_person->count_all(),
			"recordsFiltered" => $this->delete_person->count_filtered(),
			"data" => $data,
			);
		//output to json format
		echo json_encode($output);
	}
	
	public function ajax_edit($id)
	{
		$data = $this->person->get_by_id($id);
		echo json_encode($data);
	}
	
	public function get_basic_details($id)
	{
	    $data = $this->db->where('id',$id)->get('free_user')->row();
	    echo json_encode($data);
	    
	}
	
	public function insert_basic()
	{
	    $id = $this->input->post('baisc_id');
	    $data = array(
			'name' =>$this->input->post('name'),
			'gender' =>$this->input->post('gender'),
			'date' =>date('Y-m-d',strtotime($this->input->post('date')))
			);
			
			$res = $this->db->where('id',$id)->update('free_user',$data);
			
			if($res) {
			    redirect('members_list');
			} else {
			    redirect('members_list');
			}
	}
	
	public function ajax_update()
	{
		$this->_validate();
		$data = array(
			'religion' =>$this->input->post('religion'),
			'caste' =>$this->input->post('caste'),
			'status' =>1,
			);
		$this->person->update(array('id' => $this->input->post('id')), $data);
		echo json_encode(array("status" => TRUE));
	}
	public function ajax_delete($id)
	{
		$this->person->delete_by_id($id);
		echo json_encode(array("status" => TRUE));
	}
	public function ajax_delete_deletelist($id)
	{
	
		$this->db->where('id',$id)->delete('free_user');
		echo json_encode(array("status" => TRUE));
	}
	private function _validate()
	{
		$data = array();
		$data['error_string'] = array();
		$data['inputerror'] = array();
		$data['status'] = TRUE;

		if($this->input->post('religion') == '')
		{
			$data['inputerror'][] = 'religion';
			$data['error_string'][] = 'religion is required';
			$data['status'] = FALSE;
		}

		if($this->input->post('caste') == '')
		{
			$data['inputerror'][] = 'caste';
			$data['error_string'][] = 'caste is required';
			$data['status'] = FALSE;
		}

		if($data['status'] === FALSE)
		{
			echo json_encode($data);
			exit();
		}
	}
}	