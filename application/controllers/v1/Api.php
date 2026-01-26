<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
//error_reporting(0);
class Api extends CI_Controller {
  
  public function __construct()
	{
		parent::__construct();	
		
         header('Content-Type: application/json');
	}
	

public function app_version()    
{
    $data = $this->db->where('status',1)->get('app_version')->result_array();
    
    if($data)
    {
        foreach($data as $r)
        {
           $res['result']       = 'Success';
           $res['date']         = date('d-m-Y',strtotime($r['date']));
           $res['version_code'] = $r['version_code'];
           $res['version_name'] = $r['version_name'];
           $res['conditions']   = $r['conditions'];
        }
    }
    else
    {
           $res['result']       = 'Failed';
           $res['date']         = '';
           $res['version_code'] = '';
           $res['version_name'] = '';
           $res['conditions']   = '';
    }
    
    echo json_encode($res);
}

public function user_deactivate()
{
    $id = $this->input->post('id');
    
    $data = $this->db->where('id',$id)->update('free_user',array('status'=>0));
    
    if($data) {
        $res['result'] = 'Success';
    } else {
        $res['result'] = 'Failed';
    }
    
    echo json_encode($res);
}

public function check_mobileno()
{
    $mobileno    = $_POST['mobileno'];
    
    $checkmob = $this->db->where('mobileno',$mobileno)->where('password !=',' ')->get('free_user')->result_array();
    //print_r($checkmob);exit;
    if($checkmob)
    {
        foreach($checkmob as $r) {
            $status = $r['verify_status'];
            $onbehalf_value = $this->db->where('id',$r['onbehalf'])->get('onbehalf')->row()->onbehalf;
            
        }
        if($status == 1) {
            $data['result'] = 'Already Exits';
            $data['id'] = $r['id'];
            $data['mobileno'] = $r['mobileno'];
            $data['emailid'] = $r['emailid'];
            $data['name'] = $r['name'];
            $data['gender'] = $r['gender'];
            $data['onbehalf'] = $r['onbehalf'];
            $data['onbehalf_value'] = $onbehalf_value;
        } else {
            //$data['result'] = 'Not Verified';
            if(empty($r['country'])) {
                $data['result'] = 'Not Verified';
                $data['id'] = $r['id'];
                $data['mobileno'] = $r['mobileno'];
                $data['emailid'] = $r['emailid'];
                $data['name'] = $r['name'];
                $data['gender'] = $r['gender'];
                $data['onbehalf'] = $r['onbehalf'];
                $data['onbehalf_value'] = $onbehalf_value;
            } else {
                $data['result'] = 'Already Exits';
                $data['id'] = $r['id'];
                $data['mobileno'] = $r['mobileno'];
                $data['emailid'] = $r['emailid'];
                $data['name'] = $r['name'];
                $data['gender'] = $r['gender'];
                $data['onbehalf'] = $r['onbehalf'];
                $data['onbehalf_value'] = $onbehalf_value;
            }
        }
        
    }
    else
    {
        $data['result'] = 'New';
        $data['id'] = '';
        $data['mobileno'] = '';
        $data['emailid'] = '';
        $data['name'] = '';
        $data['gender'] = '';
        $data['onbehalf'] = '';
        $data['onbehalf_value'] = '';
    }
    
    echo json_encode($data);
}

public function block_user()
{
    $id = $this->input->post('id');
    $partner_id = $this->input->post('partner_id');
    $data['date'] = date('Y-m-d');
    $data['userid'] = $id;
    $data['partnerid'] = $partner_id;
    $data['last_update'] = date('Y-m-d H:i:s');
    
    $res = $this->db->insert('block_list',$data);
    
    if($res) {
        $ress['result'] = 'Success';
    } else {
        $ress['result'] = 'Failed';
    }
    
    echo json_encode($ress);
}

public function report_user()
{
    $id = $this->input->post('id');
    $partner_id = $this->input->post('partner_id');
    $comments = $this->input->post('comments');
    $data['date'] = date('Y-m-d');
    $data['userid'] = $id;
    $data['partnerid'] = $partner_id;
    $data['comments'] = $comments;
    $data['last_update'] = date('Y-m-d H:i:s');
    
    $res = $this->db->insert('report_list',$data);
    
    if($res) {
        $ress['result'] = 'Success';
    } else {
        $ress['result'] = 'Failed';
    }
    
    echo json_encode($ress);
}

public function check_mail1()
{
    $emailid = 'rameshkumarsms@gmail.com';
    $otp = '1233';
    $res = $this->mail_otp($emailid,$otp);
    echo $res;
}


public function quick_reg()
{
     
    $insert_id='';
    $otp = rand(1000,9999);
    
    $mobileno = $_POST['mobileno'];
    $data['date'] = date('Y-m-d');
    $data['userid'] = $this->get_userid();
    $data['mobileno'] = $_POST['mobileno'];
    $data['emailid'] = $_POST['emailid'];
    $data['name'] = $_POST['name'];
    $data['gender'] = $_POST['gender'];
    $data['onbehalf'] = $_POST['onbehalf'];
    $data['plan'] = 'FREE';
    $data['otp'] =$otp;
    $data['status'] = 1;
    
    $emailid = $_POST['emailid'];
    
    $this->mail_otp($emailid,$otp);
    $this->send_sms($mobileno,$otp);
    
    $data_exit=$this->db->where('mobileno',$mobileno)->get('free_user')->row();
    
    if($data_exit==''){
     
            $res = $this->db->insert('free_user',$data);
            $insert_id = $this->db->insert_id();
       
      
        $datas['result'] = 'Success';
        $datas['id'] = $insert_id;
        $datas['otp'] = $otp;
    }
    elseif($data_exit->mobileno!='' && $data_exit->password==''){
        
         $dataid = $this->db->where('mobileno',$mobileno)->where('password =','')->get('free_user')->row()->id;
        
        $datas['result'] = 'Success';
        $datas['id'] = $dataid;
        $datas['otp'] = $otp;
     
    }else{
       $datas['result'] = 'Failed';
        $datas['id'] = '';
        $datas['otp'] = '';
    }
    
    echo json_encode($datas);
}


public function insert_password()
{
    $id = $_POST['id'];
    $data['password'] = $_POST['password'];
    $data['confirm_password'] = $_POST['confirm_password'];
    
    $res = $this->db->where('id',$id)->update('free_user',$data);
    
    if($res) {
        $datas['result'] = 'Success';
    } else {
        $datas['result'] = 'Failed';
    }
    
    echo json_encode($datas);
}

public function basic_details()
{
    
    $data = $this->db->where('status',1)->get('onbehalf')->result_array();
    if($data)
    {
        foreach($data as $row)
        {
            $res['result']   = 'Yes';
            $res['id']       = $row['id'];
            $res['onbehalf'] = $row['onbehalf'];
            $ress[]          = $res;
        }
    }
    else
    {
        $res['result']   = 'No';
        $res['id']       = '';
        $res['onbehalf'] = '';
        $ress[]          = $res;
    }
    
    $basic['register_for'] = $ress;
    
    $gets = $this->db->where('status',1)->get('religion')->result_array();
    
    if($gets)
    {
        foreach($gets as $reg)
        {
            $reg1['result']   = 'Yes';
            $reg1['id']       = $reg['id'];
            $reg1['religion'] = $reg['religion'];
            $reg2[]          = $reg;
        }
    }
    else
    {
        $reg1['result']   = 'No';
        $reg1['id']       = '';
        $reg1['religion'] = '';
        $reg2[]           = $res;
    }
    
    $basic['region'] = $reg2;

    $mari = $this->db->where('status',1)->get('marital_status')->result_array();

    if($mari)
    {
        foreach($mari as $m)
        {
            $mari1['result']   = 'Yes';
            $mari1['id']       = $m['id'];
            $mari1['marital_status'] = $m['marital_status'];
            $mari2[]          = $mari1;
        }
    }
    else
    {
        $mari1['result']   = 'No';
        $mari1['id']       = '';
        $mari1['marital_status'] = '';
        $mari2[]           = $mari1;
    }
    
    $basic['marital_status'] = $mari2;

    
    echo json_encode($basic);
    
    
    
}


public function education_details()
{
    
    $getedu = $this->db->order_by('education')->where('status',1)->get('education')->result_array();
    
    if($getedu)
    {
        foreach($getedu as $row)
        {
            $res['result']   = 'Yes';
            $res['id']       = $row['id'];
            $res['education']= $row['education'];
            $ress[]          = $res;
        }
    }
    else
    {
        $res['result']   = 'No';
        $res['id']       = '';
        $res['education']= '';
        $ress[]          = $res;
    }
    
    $edu['education'] = $ress;
    
    
    $getemp = $this->db->where('status',1)->get('employment')->result_array();
    
    if($getemp)
    {
        foreach($getemp as $row2)
        {
            $emp['result']      = 'Yes';
            $emp['id']          = $row2['id'];
            $emp['employment']  = $row2['employment'];
            $emp1[]             = $emp;
        }
    }
    else
    {
        $emp['result']      = 'No';
        $emp['id']          = '';
        $emp['employment']  = '';
        $emp1[]             = $emp;
    }
    
    $edu['employment'] = $emp1;
    
    $getoccu = $this->db->where('status',1)->get('occupation')->result_array();
    
    if($getoccu)
    {
        foreach($getoccu as $row1)
        {
            $occu['result']      = 'Yes';
            $occu['id']          = $row1['id'];
            $occu['occupation']  = $row1['occupation'];
            $occu1[]             = $occu;
        }
    }
    else
    {
        $occu['result']      = 'No';
        $occu['id']          = '';
        $occu['occupation']  = '';
        $occu1[]             = $occu;
    }
    
    $edu['occupation'] = $occu1;

    $getcrval = $this->db->where('status',1)->get('currency_value')->result_array();
    
    if($getcrval)
    {
        foreach($getcrval as $cr)
        {
            $crval['result']          = 'Yes';
            $crval['id']              = $cr['id'];
            $crval['currency_value']  = $cr['currency_value'];
            $crval1[]                 = $crval;
        }
    }
    else
    {
        $crval['result']          = 'No';
        $crval['id']              = '';
        $crval['currency_value']  = '';
        $crval1[]                 = $crval;
    }
    
    $edu['currency_value'] = $crval1;
    
    echo json_encode($edu);
    
    
    
}



public function get_raasi()
{
    $getraasi = $this->db->where('status',1)->get('raasi')->result_array();
    
    if($getraasi)
    {
        foreach($getraasi as $row)
        {
            $res['result']   = 'Yes';
            $res['id']       = $row['id'];
            $res['name']     = $row['name'];
            $ress[]          = $res;
        }
    }
    else
    {
        $res['result']   = 'No';
        $res['id']       = '';
        $res['name']     = '';
        $ress[]          = $res;
    }
    
    echo json_encode($ress);
}

public function get_star()
{
    $raasi_id = $_POST['raasi_id'];
    $getstar = $this->db->where('rashi',$raasi_id)->get('star')->result_array();
    
    if($getstar)
    {
        foreach($getstar as $row)
        {
            $res['result']   = 'Yes';
            $res['id']       = $row['id'];
            $res['name']     = $row['name'];
            $ress[]          = $res;
        }
    }
    else
    {
        $res['result']   = 'No';
        $res['id']       = '';
        $res['name']     = '';
        $ress[]          = $res;
    }
    
    echo json_encode($ress);
}
    
public function get_dosham()
{
    $getdosham = $this->db->where('status',1)->get('dosham')->result_array();
    
    if($getdosham)
    {
        foreach($getdosham as $row)
        {
            $res['result']   = 'Yes';
            $res['id']       = $row['id'];
            $res['dosham']   = $row['dosham'];
            $ress[]          = $res;
        }
    }
    else
    {
        $res['result']   = 'No';
        $res['id']       = '';
        $res['dosham']   = '';
        $ress[]          = $res;
    }
    
    echo json_encode($ress);
}



public function get_income()
{
    $getcrval = $this->db->where('status',1)->get('currency_value')->result_array();
    
    if($getcrval)
    {
        foreach($getcrval as $row)
        {
            $res['result']          = 'Yes';
            $res['id']              = $row['id'];
            $res['currency_value']  = $row['currency_value'];
            $ress[]                 = $res;
        }
    }
    else
    {
        $res['result']          = 'No';
        $res['id']              = '';
        $res['currency_value']  = '';
        $ress[]                 = $res;
    }
    
    echo json_encode($ress);
}

public function get_country()
{
    $getcon = $this->db->get('countries')->result_array();
    
    if($getcon)
    {
        foreach($getcon as $row)
        {
            $res['result']   = 'Yes';
            $res['id']       = $row['id'];
            $res['name']     = $row['name'];
            $ress[]          = $res;
        }
    }
    else
    {
        $res['result']   = 'No';
        $res['id']       = '';
        $res['name']     = '';
        $ress[]          = $res;
    }
    
    echo json_encode($ress);
}


public function get_states()
{
    $country_id = $this->input->post('country_id');
    
    $gets = $this->db->where('country_id',$country_id)->get('states')->result_array();
    
    if($gets)
    {
        foreach($gets as $row)
        {
            $res['result']   = 'Yes';
            $res['id']       = $row['id'];
            $res['name']     = $row['name'];
            $ress[]          = $res;
        }
    }
    else
    {
        $res['result']   = 'No';
        $res['id']       = '';
        $res['name']     = '';
        $ress[]          = $res;
    }
    
    echo json_encode($ress);
}

public function get_caste()
{
    
    $gets = $this->db->get('caste')->result_array();
    
    if($gets)
    {
        foreach($gets as $row)
        {
            $res['result']   = 'Yes';
            $res['id']       = $row['id'];
            $res['caste']     = $row['caste'];
            $ress[]          = $res;
        }
    }
    else
    {
        $res['result']   = 'No';
        $res['id']       = '';
        $res['caste']     = '';
        $ress[]          = $res;
    }
    
    echo json_encode($ress);
}

public function get_subcaste()
{
    $caste = $this->input->post('caste');
    
    $gets = $this->db->where('caste',$caste)->get('subcaste')->result_array();
    
    if($gets)
    {
        foreach($gets as $row)
        {
            $res['result']   = 'Yes';
            $res['id']       = $row['id'];
            $res['subcaste']     = $row['subcaste'];
            $ress[]          = $res;
        }
    }
    else
    {
        $res['result']   = 'No';
        $res['id']       = '';
        $res['subcaste']     = '';
        $ress[]          = $res;
    }
    
    echo json_encode($ress);
}

public function subcaste()
{
    
    $gets = $this->db->get('subcaste')->result_array();
    
    if($gets)
    {
        foreach($gets as $row)
        {
            $res['result']   = 'Yes';
            $res['id']       = $row['id'];
            $res['subcaste'] = $row['subcaste'];
            $ress[]          = $res;
        }
    }
    else
    {
        $res['result']   = 'No';
        $res['id']       = '';
        $res['subcaste'] = '';
        $ress[]          = $res;
    }
    
    echo json_encode($ress);
}

public function get_gotharam()
{
    $caste = $this->input->post('caste');
    
    $gets = $this->db->where('caste',$caste)->get('gotharam')->result_array();
    
    if($gets)
    {
        foreach($gets as $row)
        {
            $res['result']   = 'Yes';
            $res['id']       = $row['id'];
            $res['gotharam']     = $row['gotharam'];
            $ress[]          = $res;
        }
    }
    else
    {
        $res['result']   = 'No';
        $res['id']       = 'No Gotharam';
        $res['gotharam']     = 'No Gotharam';
        $ress[]          = $res;
    }
    
    echo json_encode($ress);
}

public function get_horoscopes()
{
    $gets = $this->db->where('status',1)->get('horoscopes')->result_array();
    if($gets) {
        foreach($gets as $row) {
            $res['result']      = 'Yes';
            $res['id']          = $row['id'];
            $res['horoscope']   = $row['name'];
            $ress[]             = $res;
        }
    } else {
            $res['result']      = 'No';
            $res['id']          = '';
            $res['horoscope']   = '';
            $ress[]          = $res;
    }
    echo json_encode($ress);
}


public function get_multiplestates()
{
    $country_id = explode(',',$this->input->post('country_id'));
    
        if($country_id[0]=='Any')
		{
		   $query = "SELECT * FROM `state` ";
		}
		else {
		
		$count = count($country_id);
		if($count==1)
		{
		    $query = "SELECT * FROM `state` WHERE `countryid` = '$country_id[0]' ";
		}
		else
		{
		    $query = "SELECT * FROM `state` WHERE ";
		   // $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$count;$i++)
            {
                if ($i == 0) {
                    $query .=" `countryid` = '$country_id[$i]' ";
                } else {
                    $query .="OR `countryid` = '$country_id[$i]' ";
                }
            
            }
            $query .=" ) ";
		}
	    }
		
	$gets =	$this->db->query($query)->result_array();
    
    //$gets = $this->db->where('country_id',$country_id)->get('states')->result_array();
    
    if($gets)
    {
        foreach($gets as $row)
        {
            $res['result']   = 'Yes';
            $res['id']       = $row['id'];
            $res['name']     = $row['statename'];
            $ress[]          = $res;
        }
    }
    else
    {
        $res['result']   = 'No';
        $res['id']       = '';
        $res['name']     = '';
        $ress[]          = $res;
    }
    
    echo json_encode($ress);


}

public function get_multiplecities()
{
    $state_id = explode(',',$this->input->post('state_id'));
    
        if($state_id[0]=='Any')
		{
		   $query = "SELECT * FROM `city` ";
		}
		else {
		
		$count = count($state_id);
		if($count==1)
		{
		    $query = "SELECT * FROM `city` WHERE `stateid` = '$state_id[0]' ";
		}
		else
		{
		    $query = "SELECT * FROM `city` WHERE ";
		   // $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$count;$i++)
            {
                if ($i == 0) {
                    $query .=" `stateid` = '$state_id[$i]' ";
                } else {
                    $query .="OR `stateid` = '$state_id[$i]' ";
                }
            
            }
            $query .=" ) ";
		}
	    }
		
	$gets =	$this->db->query($query)->result_array();
    
    //$gets = $this->db->where('country_id',$country_id)->get('states')->result_array();
    
    if($gets)
    {
        foreach($gets as $row)
        {
            $res['result']   = 'Yes';
            $res['id']       = $row['id'];
            $res['city']     = $row['city'];
            $ress[]          = $res;
        }
    }
    else
    {
        $res['result']   = 'No';
        $res['id']       = '';
        $res['name']     = '';
        $ress[]          = $res;
    }
    
    echo json_encode($ress);


}

public function get_city()
{
    $stateid = $this->input->post('stateid');
    $heights = $this->db->where('stateid',$stateid)->get('city')->result_array();
    
    if($heights)
    {
        foreach($heights as $h)
        {
            $res['result']   = 'Yes';
            $res['id']       = $h['id'];
            $res['city']     = $h['city'];
            $ress[]          = $res;
        }
    }
    else
    {
        $res['result']   = 'No';
        $res['id']       = '';
        $res['height']   = '';
        $ress[]          = $res;
    }
    
    echo json_encode($ress);
}



public function get_height()
{
    
    $heights = $this->db->where('status',1)->get('height')->result_array();
    
    if($heights)
    {
        foreach($heights as $h)
        {
            $res['result']   = 'Yes';
            $res['id']       = $h['id'];
            $res['height']   = $h['height'];
            $ress[]          = $res;
        }
    }
    else
    {
        $res['result']   = 'No';
        $res['id']       = '';
        $res['height']   = '';
        $ress[]          = $res;
    }
    
    echo json_encode($ress);
}


public function get_dasa()
{
    
    $dasa = $this->db->where('status',1)->get('dasa')->result_array();
    
    if($dasa)
    {
        foreach($dasa as $h)
        {
            $res['result']   = 'Yes';
            $res['id']       = $h['id'];
            $res['dasa']   = $h['dasa'];
            $ress[]          = $res;
        }
    }
    else
    {
        $res['result']   = 'No';
        $res['id']       = '';
        $res['dasa']   = '';
        $ress[]          = $res;
    }
    
    echo json_encode($ress);
}



public function get_assets()
{
    
    $assets = $this->db->where('status',1)->get('assets')->result_array();
    
    if($assets)
    {
        foreach($assets as $h)
        {
            $res['result']   = 'Yes';
            $res['id']       = $h['id'];
            $res['assets']   = $h['assets'];
            $ress[]          = $res;
        }
    }
    else
    {
        $res['result']   = 'No';
        $res['id']       = '';
        $res['assets']   = '';
        $ress[]          = $res;
    }
    
    echo json_encode($ress);
}

Public function get_userid()
{   			

	$query_update1 =$this->db->order_by('id','desc')->limit(1)->get('free_user')->result_array();
	foreach($query_update1 as $row)
	{
		$quotationnoss	  = $row['userid'];
		$new_bond_prefix  = 'SSM';
		@$quotationnos    = str_replace($new_bond_prefix,'',$quotationnoss);
	}

	@$bond_no = $quotationnos;
	if(is_null($bond_no))
	{
		$default_bond ='SSM1001';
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

public function login()
{
    $email      = $this->input->post('username');
    $password   = $this->input->post('password');
    @$checkdata = $this->db->where('emailid',$email)->where('password',$password)->where('status',1)->get('free_user')->result_array();
    @$checkdatas = $this->db->where('mobileno',$email)->where('password',$password)->where('status',1)->get('free_user')->result_array();
    
    if($checkdata) {
        $check_validate = $checkdata;
    } else {
        $check_validate = $checkdatas;
    }
    
    //player id insert & update
    $player_id = $this->input->post('player_id');
    
    $query = $this->db->where('player_id', $player_id);
    $query = $this->db->where('emailid',$email)->where('password',$password)->where('status',1);
    $query = $this->db->get('free_user');
    $count= $query->num_rows();
    
    $dataplayer['player_id'] =  $player_id;
    
    
    
    if($checkdata || $checkdatas) 
    {
       foreach($check_validate as $data) {
    
       
       $login_counts = $data['login_count'];
       $login_date   = $data['login_date'];
       
       if($login_date == date('Y-m-d')) {
           $login_count = $login_counts;
       } else {
           $login_count = $login_counts + 1;
       }
       
       $log_data = array('login_count' => $login_count,'login_date'=>date('Y-m-d'));
       
       $this->db->where('id',$data['id'])->update('free_user',$log_data);
       
       $insert_data = array('date'=>date('Y-m-d'),'userid'=>$data['userid'],'login_time'=>date('Y-m-d H:i:s'),'status'=>1);
       
       $this->db->insert('log_data',$insert_data);
       
       if($count <= 0){
       $res1 = $this->db->where('id',$data['id'])->update('free_user',$dataplayer);
       }
       else{
        $res1 = $this->db->where('id',$data['id'])->update('free_user',$dataplayer);
       }
       
       
       
       
       
       $res['result']                     = 'Login Sucess';
       $res['id']                         = $data['id'];
        
       }
    }
    else
    {
       $res['result']                     = 'Invalid Login';
       $res['id']                         = '';
       
    }
    
    echo json_encode($res);
}


public function check_mail()
{
    $email    = $_POST['emailid'];
    
    $check = $this->db->where('emailid',$email)->get('free_user')->result_array();
    
    if($check)
    {
        $data['result'] = 'Already Exits';
    }
    else
    {
        $data['result'] = 'New';
    }
    
    echo json_encode($data);
}



public function change_password()
{
    $mobileno    = $_POST['mobileno'];
    $password    = $_POST['password'];
    
    $results = $this->db->where('mobileno',$mobileno)->update('free_user',array('password'=>$password));
    if($results)
    {
        $res['result'] = 'Success';
    }
    else
    {
        $res['result'] = 'Failed';
    }
    
    echo json_encode($res);
    
}

public function payment_gateway_id()
{
    $id = 'rzp_live_Zras6JB2c1I2Ft';
    
    if($id) {
        $res['result'] = 'Success';
        $res['id'] = $id;
    } else {
        $res['result'] = 'Failed';
        $res['id'] = '';
    }
    
    echo json_encode($res);
}

public function plan_activelist()
{
    $id = $this->input->post('id');
    $plan = $this->db->where('id',$id)->get('free_user')->row()->plan;
    $data = $this->db->where('status',1)->get('plans')->result_array();
    if($data) {
        foreach($data as $r) {
            if($plan == $r['name']) {
                $status = 'Yes';
            } else {
                $status = 'No';
            }
            $res['result'] = 'Success';
            $res['status'] = $status;
            $res['id'] = $r['id'];
            $res['name'] = $r['name'];
            $ress[] = $res;
        }
    } else {
        $res['result'] = 'Failed';
        $res['id'] = '';
        $res['name'] = '';
        $ress[] = $res;
    }
    
    echo json_encode($ress);
}

public function plan_details()
{
    $id = $this->input->post('id');
    $plan = $this->db->where('id',$id)->get('free_user')->row()->plan;
    $data = $this->db->where('status',1)->get('plans')->result_array();
    if($data) {
        foreach($data as $r) {
            if($plan == $r['name']) {
                $status = 'Yes';
            } else {
                $status = 'No';
            }
            $res['result'] = 'Success';
            $res['id'] = $r['id'];
            $res['name'] = $r['name'];
            $res['status'] = $status;
            $res['validity'] = $r['validity'];
            $res['amount'] = $r['amount'];
            $res['premium_list'] = $r['premium_list'];
            $res['mobileno'] = $r['mobileno'];
            $res['interest'] = $r['interest'];
            $res['star_matching'] = $r['star_matching'];
            $res['receive_interest'] = $r['receive_interest'];
            $res['express_interest'] = $r['express_interest'];
            $res['shortlist_profile'] = $r['shortlist_profile'];
            $res['unlimited_profile_access'] = $r['unlimited_profile_access'];
            $res['priority_search'] = $r['priority_search'];
            
            $ress[] = $res;
            
            
        }
    } else {
            
            $res['result'] = 'Failed';
            $res['id'] = '';
            $res['name'] = '';
            $res['status'] = '';
            $res['validity'] = '';
            $res['amount'] = '';
            $res['premium_list'] = '';
            $res['mobileno'] = '';
            $res['interest'] = '';
            $res['star_matching'] = '';
            $res['receive_interest'] = '';
            $res['express_interest'] = '';
            $res['shortlist_profile'] = '';
            $res['unlimited_profile_access'] = '';
            $res['priority_search'] = '';
            
            $ress[] = $res;
    }
    
    echo json_encode($ress);
}


public function payment_history()
{
    $id = $this->input->post('id');
    
    $data = $this->db->where('member_id',$id)->get('payment_details')->result_array();
    
    if($data) {
        foreach($data as $r) {
            @$plan = $this->db->where('id',$r['plan_id'])->get('plans')->row()->name;
            $res['result'] = 'Success';
            $res['id'] = $r['id'];
            $res['plan_id'] = $r['plan_id'];
            $res['plan'] = $plan;
            $res['amount'] = $r['amount'];
            $res['date'] = $r['date'];
            $res['plan_validity'] = $r['plan_validity'];
            
            $ress[] = $res;
        }
    } else {
        $res['result'] = 'Success';
            $res['id'] = '';
            $res['plan_id'] = '';
            $res['plan'] = '';
            $res['amount'] = '';
            $res['date'] = '';
            $res['plan_validity'] = '';
            
            $ress[] = $res;
    }
    
    echo json_encode($ress);
}


public function insert_basic_details()
{
    $id         = $this->input->post('id');
    $dobs       = date('Y-m-d',strtotime($_POST['dob']));
    $age        = (date('Y') - date('Y',strtotime($dobs)));
    
    $datas['emailid']               = $this->input->post('email');
    $datas['name']                  = $this->input->post('name');
    $datas['gender']                = $this->input->post('gender'); 
    $datas['onbehalf']              = $this->input->post('onbehalf');
    $datas['birth_time']            = $this->input->post('birth_time');
    $datas['birth_city']            = $this->input->post('birth_city');
    $datas['date_of_birth']         = $dobs;
    $datas['age']                   = $age;
    $datas['maritalstatus']         = $this->input->post('maritalstatus');
    $datas['no_of_child']           = $this->input->post('no_of_child');
    $datas['mobileno2']             = $this->input->post('mobileno2');
    $datas['whatsapp_no']           = $this->input->post('whatsapp_no');
    $datas['language']              = $this->input->post('language');
    $datas['register_id']           = $this->input->post('register_id');
    
    
    $res = $this->db->where('id',$id)->update('free_user',$datas);
    
    if($res) {
        $ress['result'] = 'Success';
    } else {
        $ress['result'] = 'Failed';
    }
    
    echo json_encode($ress);
}

public function insert_education_details()
{
    
    $id         = $this->input->post('id');
    
    $datas['education']             = $this->input->post('education');
    $datas['education_detail']      = $this->input->post('education_detail');
    $datas['employment']            = $this->input->post('employment');
    $datas['occupation']            = $this->input->post('occupation');
    $datas['company_name']          = $this->input->post('company_name');
    $datas['currency_value']        = $this->input->post('currency_value');
    $datas['work_location']         = $this->input->post('work_location');
    $datas['work_state']            = $this->input->post('work_state');
    $datas['work_city']             = $this->input->post('work_city');
    
    
    $res = $this->db->where('id',$id)->update('free_user',$datas);
    
    if($res) {
        $ress['result'] = 'Success';
    } else {
        $ress['result'] = 'Failed';
    }
    
    echo json_encode($ress);
    
}



public function insert_family_details()
{
    
    $id         = $this->input->post('id');
    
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
    
    
    
    $res = $this->db->where('id',$id)->update('free_user',$datas);
    
    if($res) {
        $ress['result'] = 'Success';
    } else {
        $ress['result'] = 'Failed';
    }
    
    echo json_encode($ress);
    
}


public function insert_horoscope_details()
{
    
    $id         = $this->input->post('id');
    
    $datas['raasi']         = $this->input->post('raasi');
    $datas['star']          = $this->input->post('star');
    $datas['laknam']        = $this->input->post('laknam');
    $datas['dhosam_type']   = $this->input->post('dhosam_type');
    $datas['dasa']          = $this->input->post('dasa');
    $datas['birth_year']    = $this->input->post('birth_year');
    $datas['birth_month']   = $this->input->post('birth_month');
    $datas['birth_date']    = $this->input->post('birth_date');
    $datas['expectation']    = $this->input->post('expectation');
    
    //print_r($datas); exit;
    $res = $this->db->where('id',$id)->update('free_user',$datas);
    
    if($res) {
        $ress['result'] = 'Success';
    } else {
        $ress['result'] = 'Failed';
    }
    
    echo json_encode($ress);
    
}


public function insert_properties_details()
{
    $id         = $this->input->post('id');
    
    $datas['assets']                = $this->input->post('assets');
    $datas['gold_details']          = $this->input->post('gold_details');
    $datas['address']               = $this->input->post('address');
    $datas['country']               = $this->input->post('country');
    $datas['state']                 = $this->input->post('state');
    $datas['city']                  = $this->input->post('city');
    $datas['village']               = $this->input->post('village');
    
    
    $res = $this->db->where('id',$id)->update('free_user',$datas);
    
    if($res) {
        $ress['result'] = 'Success';
    } else {
        $ress['result'] = 'Failed';
    }
    
    echo json_encode($ress);
    
}


public function insert_personal_details()
{
    $id         = $this->input->post('id');
    
    if($_FILES['profile_img']['name'] != '')
    {
            $config['upload_path']          = './uploads/';
            $config['allowed_types']        = 'gif|jpg|png';
            $config['max_size']             = '*';
            $config['max_width']            = '*';
            $config['max_height']           = '*';

            $this->load->library('upload', $config);

            if ( ! $this->upload->do_upload('profile_img'))
            {
                $error = array('error' => $this->upload->display_errors());
            }
            else
            {
                $img_data = array('upload_data' => $this->upload->data());
            }
              //  print_r($img_data); exit;
            foreach($img_data as $r) {
                @$uploadImgData['image_name'] =$r['file_name'];
                @$uploadImgData['userid'] = $id;
            }
                
            @$this->db->insert('profile_images',$uploadImgData);
        }
    
    $datas['height']                = $this->input->post('height');
    $datas['weight']                = $this->input->post('weight');
    $datas['body_type']             = $this->input->post('body_type');
    $datas['complexion']            = $this->input->post('complexion');
    $datas['disability']            = $this->input->post('disability');
    
    //print_r($datas); exit;
    $res = $this->db->where('id',$id)->update('free_user',$datas);
    
    if($res) {
        $ress['result'] = 'Success';
    } else {
        $ress['result'] = 'Failed';
    }
    
    echo json_encode($ress);
    
}


public function profile_register()
{
    $insert_id = $this->input->post('id');
    if($_FILES['profile_img']['name'] != '')
        {
                $config['upload_path']          = './uploads/';
                $config['allowed_types']        = 'gif|jpg|png';
                $config['max_size']             = '*';
                $config['max_width']            = '*';
                $config['max_height']           = '*';

                $this->load->library('upload', $config);

                if ( ! $this->upload->do_upload('profile_img'))
                {
                    $error = array('error' => $this->upload->display_errors());
                }
                else
                {
                    $img_data = array('upload_data' => $this->upload->data());
                }
              //  print_r($img_data); exit;
                foreach($img_data as $r) {
                    @$uploadImgData['image_name'] =$r['file_name'];
                    @$uploadImgData['userid'] = $insert_id;
                }
                
                @$this->db->insert('profile_images',$uploadImgData);
        }
        
       
    $dobs      = date('Y-m-d',strtotime($_POST['dob']));
    $age      = (date('Y') - date('Y',strtotime($dobs)));
    
    $subcastes       = $this->input->post('subcaste');

   
    $email = $this->input->post('email');
    $userid = $this->db->where('id',$insert_id)->get('free_user')->row()->userid;
    
    $datas['emailid']               = $this->input->post('email');
    $datas['name']                  = $this->input->post('name');
    $datas['gender']                = $this->input->post('gender'); 
    $datas['onbehalf']              = $this->input->post('onbehalf');
    $datas['birth_time']            = $this->input->post('birth_time');
    $datas['birth_city']            = $this->input->post('birth_city');
    $datas['date_of_birth']         = $dobs;
    $datas['age']                   = $age;
    $datas['maritalstatus']         = $this->input->post('maritalstatus');
    $datas['no_of_child']           = $this->input->post('no_of_child');
    $datas['mobileno2']             = $this->input->post('mobileno2');
    $datas['whatsapp_no']           = $this->input->post('whatsapp_no');
    $datas['education']             = $this->input->post('education');
    $datas['education_detail']      = $this->input->post('education_detail');
    $datas['employment']            = $this->input->post('employment');
    $datas['occupation']            = $this->input->post('occupation');
    $datas['company_name']          = $this->input->post('company_name');
    $datas['currency_value']        = $this->input->post('currency_value');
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
    $datas['assets']                = $this->input->post('assets');
    $datas['gold_details']          = $this->input->post('gold_details');
    $datas['address']               = $this->input->post('address');
    $datas['country']               = $this->input->post('country');
    $datas['state']                 = $this->input->post('state');
    $datas['city']                  = $this->input->post('city');
    $datas['village']               = $this->input->post('village');
   // $datas['from_age']              = $this->input->post('from_age');
  //  $datas['to_age']                = $this->input->post('to_age');
    $datas['language']              = $this->input->post('language');
    $datas['dasa']                  = $this->input->post('dasa');
    $datas['birth_year']              = $this->input->post('birth_year');
    $datas['birth_month']              = $this->input->post('birth_month');
    $datas['birth_date']              = $this->input->post('birth_date');
    $datas['raasi']                 = $this->input->post('raasi');
    $datas['star']                  = $this->input->post('star');
    $datas['laknam']                = $this->input->post('laknam');
    $datas['dhosam_type']           = @$this->input->post('dhosam_type');
    $datas['branch_id']             = $this->input->post('branch_id');
    $datas['branch_name']           = $this->input->post('branch_name');
    $datas['branch_address']        = $this->input->post('branch_address');
    $datas['branch_contactno']      = $this->input->post('branch_contactno');
    $datas['status']                = 1;
    $datas['date'] = date('Y-m-d');

        
//echo "<pre>"; print_r($data); exit;

      $result=$this->db->where('id',$insert_id)->update('free_user',$datas);
      
      if($result) {
          $res['result'] = 'Success';
          $res['id'] = $insert_id;
      } else {
          $res['result'] = 'Failed';
          $res['id'] = '';
      }
      
      echo json_encode($res);
    
}

public function update_profile_image()
{
    $insert_id = $this->input->post('id');
    if($_FILES['profile_img']['name'] != '')
        {
                $config['upload_path']          = './uploads/';
                $config['allowed_types']        = 'gif|jpg|png';
                $config['max_size']             = '*';
                $config['max_width']            = '*';
                $config['max_height']           = '*';

                $this->load->library('upload', $config);

                if ( ! $this->upload->do_upload('profile_img'))
                {
                    $error = array('error' => $this->upload->display_errors());
                }
                else
                {
                    $img_data = array('upload_data' => $this->upload->data());
                }
              //  print_r($img_data); exit;
              
              $count = $this->db->where('userid',$insert_id)->get('profile_images')->num_rows(); 
              if($count > 0) {
                foreach($img_data as $r) {
                    @$uploadImgData['image_name'] =$r['file_name'];
                 //   @$uploadImgData['userid'] = $insert_id;
                }
                
                $res = $this->db->where('userid',$insert_id)->update('profile_images',$uploadImgData);
              } else {
                  foreach($img_data as $r) {
                    @$uploadImgData['image_name'] =$r['file_name'];
                    @$uploadImgData['userid'] = $insert_id;
                }
                
                $res = $this->db->where('userid',$insert_id)->insert('profile_images',$uploadImgData);
              }
        }
        
        if($res) {
            $ress['result'] = 'Success';
        } else {
            $ress['result'] = 'Failed';
        }
        
        echo json_encode($ress);
}

public function update_jathagam_image()
{
    $insert_id = $this->input->post('id');
    if($_FILES['jathagam']['name'] != '')
        {
                $config['upload_path']          = './uploads/';
                $config['allowed_types']        = 'gif|jpg|png';
                $config['max_size']             = '*';
                $config['max_width']            = '*';
                $config['max_height']           = '*';

                $this->load->library('upload', $config);

                if ( ! $this->upload->do_upload('jathagam'))
                {
                    $error = array('error' => $this->upload->display_errors());
                }
                else
                {
                    $img_data = array('upload_data' => $this->upload->data());
                }
              //  print_r($img_data); exit;
                foreach($img_data as $r) {
                    @$uploadImgData['image_name'] =$r['file_name'];
                 //   @$uploadImgData['userid'] = $insert_id;
                }
                
                $res = $this->db->where('userid',$insert_id)->update('jathagam_images',$uploadImgData);
        }
        
        if($res) {
            $ress['result'] = 'Success';
        } else {
            $ress['result'] = 'Failed';
        }
        
        echo json_encode($ress);
}

public function assets_details()
{
    $user_id = $this->input->post('id');
    
    @$datas = $this->db->where('id',$user_id)->get('free_user')->row()->assets;
    
    
    if($datas) {
        $data = explode('||',$datas);
        $count = count($data);
        for($i=0;$i<$count;$i++) {
            $res['result'] = 'Success';
            $res['name'] = $data[$i];
            
            $ress[] = $res;
        }
    } else {
        $res['result'] = 'Failed';
        $res['name'] = '';
        
        $ress[] = $res;
    }
    
    echo json_encode($ress);
}

public function exp_details()
{
    $user_id = $this->input->post('id');
    
    @$datas = $this->db->where('id',$user_id)->get('free_user')->row()->expectation;
    
    
    if($datas) {
        $data = explode('||',$datas);
        $count = count($data);
        for($i=0;$i<$count;$i++) {
            $exp = $this->db->where('id',$data[$i])->get('expectation')->row()->name;
            $res['result'] = 'Success';
            $res['id'] = $data[$i];
            $res['name'] = $exp;
            
            $ress[] = $res;
        }
    } else {
        $res['result'] = 'Failed';
        $res['id'] = '';
        $res['name'] = '';
        
        $ress[] = $res;
    }
    
    echo json_encode($ress);
}

public function new_member()
{
    $user_id = $this->input->post('id');
    
    $genders = $this->db->where('id',$user_id)->get('free_user')->row()->gender;
   // echo $this->db->last_query();
    $dhosam_user = $this->db->where('id',$user_id)->get('free_user')->row()->dhosam_type;
    if($genders == 'Male') {
	   $gender = 'Female';
	} else {
	   $gender = 'Male';
	} 
	
	@$date_of_birth = $this->db->where('id',$user_id)->get('free_user')->row()->dob;
	
	@$dob      = date('Y-m-d',strtotime(@$date_of_birth));
	 $age      = (date('Y') - date('Y',strtotime($dob)));
    
    @$pref = $this->db->where('user_id',$user_id)->get('partner_pref')->result_array();
    
    if($pref) {
        foreach($pref as $pr) {
            $p_age_min          = $pr['p_age_min'];
            $p_age_max          = $pr['p_age_max'];
            $p_marital_status   = explode(',',$pr['p_marital_status']);
            $p_subcaste         = explode(',',$pr['p_subcaste']);
            $p_raasi        = explode(',',$pr['p_raasi']);
            $p_star     = explode(',',$pr['p_star']);
            $p_dhosam    = explode(',',$pr['p_dhosam']);
            //$p_expectation    = explode(',',$pr['p_expectation']);
            
        }
    } else {
             if($gender=='Male') {
                $min_age  = $age - 8;
	            $max_age  = $age - 1;
	        }
	        else {
	           $min_age  = $age + 8;
	           $max_age  = $age + 1;
	        }
	         
	         $p_marital_status1 = 'Any';
	         $p_subcaste1 = 'Any';
	         $p_raasi1 = 'Any';
	         $p_star1 = 'Any';
	         $p_dhosam1 = 'Any';
	         //$p_expectation1 = 'Any';
        
            $p_age_min          = $min_age;
            $p_age_max          = $max_age;
            $p_marital_status   = explode(',',$p_marital_status1);
            $p_subcaste         = explode(',',$p_subcaste1);
            $p_raasi            = explode(',',$p_raasi1);
            $p_star             = explode(',',$p_star1);
            $p_dhosam           = explode(',',$p_dhosam1);
            //$p_expectation      = explode(',',$p_expectation1);
        
    }
    
    $query = "SELECT * FROM `free_user` WHERE  `gender` = '$gender' AND `status` > 0 AND `verify_status` = 1 AND `age` >= '$p_age_min' AND `age` <= '$p_age_max'";
  
    
    $mcount = count($p_marital_status);
    
    if($p_marital_status[0] == 'Any') {
        
    }
    else {
        
        if($mcount==1)
        {
            $query .=" AND ";
            $query .=" `maritalstatus` = '$p_marital_status[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$mcount;$i++)
            {
                if ($i == 0) {
                    $query .=" `maritalstatus` = '$p_marital_status[$i]' ";
                } else {
                    $query .="OR `maritalstatus` = '$p_marital_status[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    // Caste loop
    
    $scount = count($p_subcaste);
    
    if($p_subcaste[0] == 'Any')
    {
        
    }
    else
    {
        
        if($scount==1)
        {
            $query .=" AND ";
            $query .=" `subcaste` = '$p_subcaste[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$scount;$i++)
            {
                if ($i == 0) {
                    $query .=" `subcaste` = '$p_subcaste[$i]' ";
                } else {
                    $query .="OR `subcaste` = '$p_subcaste[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    // Caste loop
    
    $rcount = count($p_raasi);
    
    if($p_raasi[0] == 'Any')
    {
        
    }
    else
    {
        
        if($rcount==1)
        {
            $query .=" AND ";
            $query .=" `raasi` = '$p_raasi[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$rcount;$i++)
            {
                if ($i == 0) {
                    $query .=" `raasi` = '$p_raasi[$i]' ";
                } else {
                    $query .="OR `raasi` = '$p_raasi[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    
    $stcount = count($p_star);
    
    if($p_star[0] == 'Any')
    {
        
    }
    else
    {
        
        if($stcount==1)
        {
            $query .=" AND ";
            $query .=" `star` = '$p_star[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$stcount;$i++)
            {
                if ($i == 0) {
                    $query .=" `star` = '$p_star[$i]' ";
                } else {
                    $query .="OR `star` = '$p_star[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    $dcount = count($p_dhosam);
    
    if($p_dhosam[0] =='Any')
    {
        
    }
    else
    {
        
        if($dcount>=1)
        {
            $query .=" AND ";
            $query .=" `dhosam_type` = '$p_dhosam[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$dcount;$i++)
            {
                if ($i == 0) {
                    $query .=" `dhosam_type` = '$p_dhosam[$i]' ";
                } else {
                    $query .="OR `dhosam_type` = '$p_dhosam[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
  //  $excount = count($p_expectation);
    
    // if($p_expectation[0] == 'Any') {
        
    // }
    // else {
        
    //     if($excount==1)
    //     {
    //         $query .=" AND ";
    //         $query .=" `expectation` = '$p_expectation[0]' ";
    //     } 
    //     else 
    //     {
    //         $query .=" AND ";
    //         $query .=" ( ";
    //         for($i=0;$i<$excount;$i++)
    //         {
    //             if ($i == 0) {
    //                 $query .=" `expectation` = '$p_expectation[$i]' ";
    //             } else {
    //                 $query .="OR `expectation` = '$p_expectation[$i]' ";
    //             }
            
    //         }
    //         $query .=" ) ";
    //     }
    // }
    
    $total_rows = $this->db->query($query)->num_rows();
    @$start_from1 = $this->input->post('start_from');
    $limit=40;
    
    if($start_from1 != '') {
        $start_from = $start_from1;
        $query .= " ORDER BY `id` DESC LIMIT $limit OFFSET $start_from " ;
    } else {
        $start_from = 0;
    }
    
     $total_count = $this->db->query($query)->num_rows();
    
    if($total_count == $limit) {
        
        $starts1 = number_format($start_from) + number_format($limit);
        if($total_rows > $starts1) {
            $starts = $starts1;
        } else {
        $starts = '';
    }
        
    } else {
        $starts = '';
    }
   

    $querys = $this->db->query($query)->result_array();
    //echo $this->db->last_query(); exit;
   
  if($querys) {
	    $k=1;
	    foreach($querys as $r) {
	        
	        $check_data = $this->db->where('userid',$user_id)->where('partnerid',$r['id'])->get('block_list')->num_rows();
	        
	        if($check_data > 0) {
	            
	        }
	        else {
	        @$raasi = $this->db->where('id',$r['raasi'])->get('raasi')->row()->name;
			@$star = $this->db->where('id',$r['star'])->get('star')->row()->name;
			@$country = $this->db->where('countryid',$r['country'])->get('country')->row()->country;
			@$state = $this->db->where('id',$r['state'])->get('state')->row()->statename;
			@$city = $this->db->where('id',$r['city'])->get('city')->row()->city;
			@$caste = $this->db->where('id',$r['caste'])->get('caste')->row()->caste;
			@$subcaste = $this->db->where('id',$r['subcaste'])->get('subcaste')->row()->subcaste;
            @$dosham = $this->db->where('id',$r['dhosam_type'])->get('dosham')->row()->dosham;
			@$image  = $this->db->where('status',1)->where('userid',$r['id'])->get('profile_images')->row()->image_name;
	        if($image){
	            $profile_image = "https://srisubamangalyammatrimony.com/uploads/".$image;
	        } else {
	            $profile_image = '';
	        }
			
			@$dob      = date('Y-m-d',strtotime(@$r['date_of_birth']));
	        $age      = (date('Y') - date('Y',strtotime($dob)));
	        
	        
	        $data['result'] = 'Success';
	        $data['id'] = $r['id'];
	        $data['name'] = $r['name'];
	        $data['user_id'] = $r['userid'];
	        $data['mid']= $r['mid'];
	        $data['age'] = $age;
	        $data['height'] = $r['height'];
	        $data['education'] = $r['education'];
	        $data['city'] = $city;
	        $data['state'] = $state;
	        $data['country'] = $country;
	        $data['raasi'] = $raasi;
	        $data['star'] = $star;
	        $data['caste'] = $caste;
	        $data['subcaste'] = $subcaste;
            $data['dosham'] = $dosham;
            $data['currency_value'] = $r['currency_value'];
	        $data['profile_image'] = $profile_image;
	        if($total_count == $k) {
	            $data['start_from'] = $starts;
	        } else {
	            $data['start_from'] = '';
	        }
	        
	        $new_data[] = $data;
	        $k++;
	        }
	    }
	} else {
	        
	        $data['result'] = 'Failed';
	        $data['id'] = '';
	        $data['name'] = '';
	        $data['user_id'] = '';
	        $data['mid']='';
	        $data['age'] = '';
	        $data['height'] = '';
	        $data['education'] = '';
	        $data['city'] = '';
	        $data['state'] = '';
	        $data['country'] = '';
	        $data['raasi'] = '';
	        $data['star'] = '';
	        $data['caste'] = '';
	        $data['subcaste'] = '';
            $data['dosham'] = '';
            $data['currency_value'] = '';
	        $data['profile_image'] = '';
	        $data['start_from'] = '';
	        
	        $new_data[] = $data;
	}
	
	echo json_encode($new_data);
     
}

public function new_member_limit()
{
    $user_id = $this->input->post('id');
    
    $genders = $this->db->where('id',$user_id)->get('free_user')->row()->gender;
    if($genders == 'Male') {
	   $gender = 'Female';
	} else {
	   $gender = 'Male';
	} 
	
	@$date_of_birth = $this->db->where('id',$user_id)->get('free_user')->row()->dob;
	
	@$dob      = date('Y-m-d',strtotime(@$date_of_birth));
	 $age      = (date('Y') - date('Y',strtotime($dob)));
    
    @$pref = $this->db->where('user_id',$user_id)->get('partner_pref')->result_array();
    
    if($pref) {
        foreach($pref as $pr) {
            $p_age_min          = $pr['p_age_min'];
            $p_age_max          = $pr['p_age_max'];
            $p_marital_status   = explode(',',$pr['p_marital_status']);
            $p_subcaste         = explode(',',$pr['p_subcaste']);
            $p_raasi        = explode(',',$pr['p_raasi']);
            $p_star     = explode(',',$pr['p_star']);
            $p_dhosam    = explode(',',$pr['p_dhosam']);
            //$p_expectation    = explode(',',$pr['p_expectation']);
            
        }
    } else {
             if($gender=='Male') {
                $min_age  = $age - 8;
	            $max_age  = $age - 1;
	        }
	        else {
	           $min_age  = $age + 8;
	           $max_age  = $age + 1;
	        }
	         
	         $p_marital_status1 = 'Any';
	         $p_subcaste1 = 'Any';
	         $p_raasi1 = 'Any';
	         $p_star1 = 'Any';
	         $p_dhosam1 = 'Any';
	         //$p_expectation1 = 'Any';
        
            $p_age_min          = $min_age;
            $p_age_max          = $max_age;
            $p_marital_status   = explode(',',$p_marital_status1);
            $p_subcaste         = explode(',',$p_subcaste1);
            $p_raasi            = explode(',',$p_raasi1);
            $p_star             = explode(',',$p_star1);
            $p_dhosam           = explode(',',$p_dhosam1);
            //$p_expectation      = explode(',',$p_expectation1);
        
    }
    
    $query = "SELECT * FROM `free_user` WHERE `gender` = '$gender' AND `status` > 0 AND `verify_status` = 1 AND `age` >= '$p_age_min' AND `age` <= '$p_age_max' ";
    
    $mcount = count($p_marital_status);
    
    if($p_marital_status[0] == 'Any') {
        
    }
    else {
        
        if($mcount==1)
        {
            $query .=" AND ";
            $query .=" `maritalstatus` = '$p_marital_status[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$mcount;$i++)
            {
                if ($i == 0) {
                    $query .=" `maritalstatus` = '$p_marital_status[$i]' ";
                } else {
                    $query .="OR `maritalstatus` = '$p_marital_status[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    // Caste loop
    
    $scount = count($p_subcaste);
    
    if($p_subcaste[0] == 'Any')
    {
        
    }
    else
    {
        
        if($scount==1)
        {
            $query .=" AND ";
            $query .=" `subcaste` = '$p_subcaste[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$scount;$i++)
            {
                if ($i == 0) {
                    $query .=" `subcaste` = '$p_subcaste[$i]' ";
                } else {
                    $query .="OR `subcaste` = '$p_subcaste[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    // Caste loop
    
    $rcount = count($p_raasi);
    
    if($p_raasi[0] == 'Any')
    {
        
    }
    else
    {
        
        if($rcount==1)
        {
            $query .=" AND ";
            $query .=" `raasi` = '$p_raasi[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$rcount;$i++)
            {
                if ($i == 0) {
                    $query .=" `raasi` = '$p_raasi[$i]' ";
                } else {
                    $query .="OR `raasi` = '$p_raasi[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    
    $stcount = count($p_star);
    
    if($p_star[0] == 'Any')
    {
        
    }
    else
    {
        
        if($stcount==1)
        {
            $query .=" AND ";
            $query .=" `star` = '$p_star[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$stcount;$i++)
            {
                if ($i == 0) {
                    $query .=" `star` = '$p_star[$i]' ";
                } else {
                    $query .="OR `star` = '$p_star[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    $dcount = count($p_dhosam);
    
    if($p_dhosam[0] == 'Any')
    {
        
    }
    else
    {
        
        if($dcount==1)
        {
            $query .=" AND ";
            $query .=" `dhosam_type` = '$p_dhosam[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$dcount;$i++)
            {
                if ($i == 0) {
                    $query .=" `dhosam_type` = '$p_dhosam[$i]' ";
                } else {
                    $query .="OR `dhosam_type` = '$p_dhosam[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
   //  $excount = count($p_expectation);
    
    // if($p_expectation[0] == 'Any') {
        
    // }
    // else {
        
    //     if($excount==1)
    //     {
    //         $query .=" AND ";
    //         $query .=" `expectation` = '$p_expectation[0]' ";
    //     } 
    //     else 
    //     {
    //         $query .=" AND ";
    //         $query .=" ( ";
    //         for($i=0;$i<$excount;$i++)
    //         {
    //             if ($i == 0) {
    //                 $query .=" `expectation` = '$p_expectation[$i]' ";
    //             } else {
    //                 $query .="OR `expectation` = '$p_expectation[$i]' ";
    //             }
            
    //         }
    //         $query .=" ) ";
    //     }
    // }
    
    $total_rows = $this->db->query($query)->num_rows();
    @$start_from1 = $this->input->post('start_from');
    $limit = 30;
    
    if($start_from1 != '') {
        $start_from = $start_from1;
        $query .= " ORDER BY `id` DESC LIMIT $limit OFFSET $start_from " ;
    } else {
        $start_from = 0;
    }
    
     $total_count = $this->db->query($query)->num_rows();
    
    if($total_count == $limit) {
        
        $starts1 = number_format($start_from) + number_format($limit);
        if($total_rows > $starts1) {
            $starts = $starts1;
        } else {
        $starts = '';
    }
        
    } else {
        $starts = '';
    }
   

    $querys = $this->db->query($query)->result_array();
  //  echo $this->db->last_query(); exit;
   
   if($querys) {
	    $k=1;
	    foreach($querys as $r) {
	        
	        $check_data = $this->db->where('userid',$user_id)->where('partnerid',$r['id'])->get('block_list')->num_rows();
	        
	        if($check_data > 0) {
	            
	        }
	        else {
	         @$raasi = $this->db->where('id',$r['raasi'])->get('raasi')->row()->name;
			@$star = $this->db->where('id',$r['star'])->get('star')->row()->name;
			@$country = $this->db->where('countryid',$r['country'])->get('country')->row()->country;
			@$state = $this->db->where('id',$r['state'])->get('state')->row()->statename;
			@$city = $this->db->where('id',$r['city'])->get('city')->row()->city;
			@$caste = $this->db->where('id',$r['caste'])->get('caste')->row()->caste;
			@$subcaste = $this->db->where('id',$r['subcaste'])->get('subcaste')->row()->subcaste;
            @$dosham = $this->db->where('id',$r['dhosam_type'])->get('dosham')->row()->dosham;
			@$image  = $this->db->where('status',1)->where('userid',$r['id'])->get('profile_images')->row()->image_name;
	        if($image){
	            $profile_image = "https://srisubamangalyammatrimony.com/uploads/".$image;
	        } else {
	            $profile_image = '';
	        }
			
			@$dob      = date('Y-m-d',strtotime(@$r['date_of_birth']));
	        $age      = (date('Y') - date('Y',strtotime($dob)));
	        
	        $data['result'] = 'Success';
	        $data['id'] = $r['id'];
	        $data['name'] = $r['name'];
	        $data['user_id'] = $r['userid'];
	        $data['age'] = $age;
	        $data['height'] = $r['height'];
	        $data['education'] = $r['education'];
	        $data['city'] = $city;
	        $data['state'] = $state;
	        $data['country'] = $country;
	        $data['raasi'] = $raasi;
	        $data['star'] = $star;
	        $data['caste'] = $caste;
	        $data['subcaste'] = $subcaste;
            $data['dosham'] = $dosham;
            $data['currency_value'] = $r['currency_value'];
	        $data['profile_image'] = $profile_image;
	        if($total_count == $k) {
	            $data['start_from'] = $starts;
	        } else {
	            $data['start_from'] = '';
	        }
	        
	        $new_data[] = $data;
	        $k++;
	        }
	    }
	} else {
	        
	        $data['result'] = 'Failed';
	        $data['id'] = '';
	        $data['name'] = '';
	        $data['user_id'] = '';
	        $data['age'] = '';
	        $data['height'] = '';
	        $data['education'] = '';
	        $data['city'] = '';
	        $data['state'] = '';
	        $data['country'] = '';
	        $data['raasi'] = '';
	        $data['star'] = '';
	        $data['caste'] = '';
	        $data['subcaste'] = '';
            $data['dosham'] = '';
            $data['currency_value'] = '';
	        $data['profile_image'] = '';
	        $data['start_from'] = '';
	        
	        $new_data[] = $data;
	}
	
	echo json_encode($new_data);
    
}

public function basic_search()
{
    $user_id = $this->input->post('id');
    $min_age = $this->input->post('min_age');
    $max_age = $this->input->post('max_age');
    $min_height = $this->input->post('min_height');
    $max_height = $this->input->post('max_height');
    $marital_status = $this->input->post('marital_status');
    $body_type = $this->input->post('body_type');
    $dosham = $this->input->post('dosham');
    $subcaste = $this->input->post('subcaste');
    $gold= $this->input->post('gold');
    $star= $this->input->post('star');
    $income= $this->input->post('income');
    
    
    $genders = $this->db->where('id',$user_id)->get('free_user')->row()->gender;
    if($genders == 'Male') {
	   $gender = 'Female';
	} else {
	   $gender = 'Male';
	} 
	
	
	$query = "SELECT * FROM `free_user` WHERE `gender` = '$gender' AND `status` > 0 AND `age` >= '$min_age' AND `age` <= '$max_age' AND `age` >= '$min_height' AND `height` <= '$max_height' ";
	if($marital_status == 'Any') {
        
    } else {
        $query .=" AND ";
        $query .=" `maritalstatus` = '$marital_status' ";
    }
    
    if($body_type == 'Any') {
        
    } else {
        $query .=" AND ";
        $query .=" `body_type` = '$body_type' ";
    }
    
    if($dosham == 'Any') {
        
    } else {
        $query .=" AND ";
        $query .=" `dhosam_type` = '$dosham' ";
    }
    
    if($subcaste == 'Any') {
        
    } else {
        $query .=" AND ";
        $query .=" `subcaste` = '$subcaste' ";
    }
    
    $total_rows = $this->db->query($query)->num_rows();
    @$start_from1 = $this->input->post('start_from');
    $limit = 10;
    
    if($start_from1 != '') {
        $start_from = $start_from1;
        $query .= " ORDER BY `id` ASC LIMIT $limit OFFSET $start_from " ;
    } else {
        $start_from = 0;
    }
    
     $total_count = $this->db->query($query)->num_rows();
    
    if($total_count == $limit) {
        
        $starts1 = number_format($start_from) + number_format($limit);
        if($total_rows > $starts1) {
            $starts = $starts1;
        } else {
        $starts = '';
    }
        
    } else {
        $starts = '';
    }
   
	
	$querys = $this->db->query($query)->result_array();
    //echo $this->db->last_query(); exit;
    
    
    if($querys) {
	    $k = 1;
	    foreach($querys as $r) {
	        
	        $check_data = $this->db->where('userid',$user_id)->where('partnerid',$r['id'])->get('block_list')->num_rows();
	        
	        if($check_data > 0) {
	            
	        }
	        else {
	        @$raasi = $this->db->where('id',$r['raasi'])->get('raasi')->row()->name;
			@$star = $this->db->where('id',$r['star'])->get('star')->row()->name;
			@$country = $this->db->where('countryid',$r['country'])->get('country')->row()->country;
			@$state = $this->db->where('id',$r['state'])->get('state')->row()->statename;
			@$city = $this->db->where('id',$r['city'])->get('city')->row()->city;
			@$caste = $this->db->where('id',$r['caste'])->get('caste')->row()->caste;
			@$subcaste = $this->db->where('id',$r['subcaste'])->get('subcaste')->row()->subcaste;
            @$dosham = $this->db->where('id',$r['dhosam_type'])->get('dosham')->row()->dosham;
			@$image  = $this->db->where('status',1)->where('userid',$r['id'])->get('profile_images')->row()->image_name;
	        if($image){
	            $profile_image = "https://srisubamangalyammatrimony.com/uploads/".$image;
	        } else {
	            $profile_image = '';
	        }
			
			@$dob      = date('Y-m-d',strtotime(@$r['date_of_birth']));
	        $age      = (date('Y') - date('Y',strtotime($dob)));
	        
	        $data['result'] = 'Success';
	        $data['id'] = $r['id'];
	        $data['name'] = $r['name'];
	        $data['user_id'] = $r['userid'];
	        $data['mid'] = $r['mid'];
	        $data['age'] = $age;
	        $data['height'] = $r['height'];
	        $data['education'] = $r['education'];
	        $data['city'] = $city;
	        $data['state'] = $state;
	        $data['country'] = $country;
	        $data['raasi'] = $raasi;
	        $data['star'] = $star;
	        $data['caste'] = $caste;
	        $data['subcaste'] = $subcaste;
            $data['dosham'] = $dosham;
            $data['currency_value'] = $r['currency_value'];
	        $data['profile_image'] = $profile_image;
	        if($total_count == $k) {
                $data['start_from'] = $starts;
            } else {
                $data['start_from'] = '';
            }
	        
	        $new_data[] = $data;
	        $k++;
	        }
	    }
	} else {
	        
	        $data['result'] = 'Failed';
	        $data['id'] = '';
	        $data['name'] = '';
	        $data['user_id'] = '';
	        $data['mid']='';
	        $data['age'] = '';
	        $data['height'] = '';
	        $data['education'] = '';
	        $data['city'] = '';
	        $data['state'] = '';
	        $data['country'] = '';
	        $data['raasi'] = '';
	        $data['star'] = '';
	        $data['caste'] = '';
	        $data['subcaste'] = '';
            $data['dosham'] = '';
            $data['currency_value'] = '';
	        $data['profile_image'] = '';
	        $data['start_from'] = '';
	        
	        $new_data[] = $data;
	}
	
	echo json_encode($new_data);
}

public function advanced_search()
{
    $user_id = $this->input->post('id');
    
    $genders = $this->db->where('id',$user_id)->get('free_user')->row()->gender;
    if($genders == 'Male') {
	   $gender = 'Female';
	} else {
	   $gender = 'Male';
	} 
	
	@$date_of_birth = $this->db->where('id',$user_id)->get('free_user')->row()->dob;
	
	@$dob      = date('Y-m-d',strtotime(@$date_of_birth));
	 $age      = (date('Y') - date('Y',strtotime($dob)));
	 
    $min_age       = $_POST['min_age'];
    $max_age         = $_POST['max_age'];
    // $min_height     = $_POST['min_height'];
    // $max_height     = $_POST['max_height'];
    $marital_status = explode(',',$_POST['marital_status']);
    $subcaste          = explode(',',$_POST['subcaste']);
    $raasi          = explode(',',$_POST['raasi']);
    $star          = explode(',',$_POST['star']);
    // $country      = explode(',',$_POST['country']);
    // $state          = explode(',',$_POST['state']);
    // $city           = explode(',',$_POST['city']);
    // $education      = explode(',',$_POST['education']);
    // $occupation     = explode(',',$_POST['occupation']);
    $income     = explode(',',$_POST['income']);
    $dosham     = explode(',',$_POST['dosham']);
     $gold     = explode(',',$_POST['gold']);
    // $physical_status     = explode(',',$_POST['physical_status']);
    // $complexion     = explode(',',$_POST['complexion']);
    // $body_type     = explode(',',$_POST['body_type']);
    // $family_type     = explode(',',$_POST['family_type']);
    
    
    $query = "SELECT * FROM `free_user` WHERE `gender` = '$gender' AND `status` > 0 AND `age` >= '$min_age' AND `age` <= '$max_age'";
    
    $mcount = count($marital_status);
    
    if($marital_status[0] == 'Any') {
        
    }
    else {
        
        if($mcount==1)
        {
            $query .=" AND ";
            $query .=" `maritalstatus` = '$marital_status[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$mcount;$i++)
            {
                if ($i == 0) {
                    $query .=" `maritalstatus` = '$marital_status[$i]' ";
                } else {
                    $query .="OR `maritalstatus` = '$marital_status[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    // Caste loop
    
    $scount = count($subcaste);
    
    if($subcaste[0] == 'Any')
    {
        
    }
    else
    {
        
        if($scount==1)
        {
            $query .=" AND ";
            $query .=" `subcaste` = '$subcaste[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$scount;$i++)
            {
                if ($i == 0) {
                    $query .=" `subcaste` = '$subcaste[$i]' ";
                } else {
                    $query .="OR `subcaste` = '$subcaste[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    // Caste loop
    
    $rcount = count($raasi);
    
    if($raasi[0] == 'Any')
    {
        
    }
    else
    {
        
        if($rcount==1)
        {
            $query .=" AND ";
            $query .=" `raasi` = '$raasi[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$rcount;$i++)
            {
                if ($i == 0) {
                    $query .=" `raasi` = '$raasi[$i]' ";
                } else {
                    $query .="OR `raasi` = '$raasi[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    
    $stcount = count($star);
    
    if($star[0] == 'Any')
    {
        
    }
    else
    {
        
        if($stcount==1)
        {
            $query .=" AND ";
            $query .=" `star` = '$star[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$stcount;$i++)
            {
                if ($i == 0) {
                    $query .=" `star` = '$star[$i]' ";
                } else {
                    $query .="OR `star` = '$star[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    $dcount = count($dosham);
    
    if($dosham[0] == 'Any')
    {
        
    }
    else
    {
        
        if($dcount==1)
        {
            $query .=" AND ";
            $query .=" `dhosam_type` = '$dosham[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$dcount;$i++)
            {
                if ($i == 0) {
                    $query .=" `dhosam_type` = '$dosham[$i]' ";
                } else {
                    $query .="OR `dhosam_type` = '$dosham[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    
    // $cocount = count($country);
    
    // if($country[0] == 'Any')
    // {
        
    // }
    // else if($country[0] == '')
    // {
        
    // }
    // else
    // {
        
    //     if($cocount==1)
    //     {
    //         $query .=" AND ";
    //         $query .=" `country` = '$country[0]' ";
    //     } 
    //     else 
    //     {
    //         $query .=" AND ";
    //         $query .=" ( ";
    //         for($i=0;$i<$cocount;$i++)
    //         {
    //             if ($i == 0) {
    //                 $query .=" `country` = '$country[$i]' ";
    //             } else {
    //                 $query .="OR `country` = '$country[$i]' ";
    //             }
            
    //         }
    //         $query .=" ) ";
    //     }
    // }
    
    // State loop
    
    // $statecount = count($state);
    
    // if($state[0] == 'Any')
    // {
        
    // }
    // else if($state[0] == '')
    // {
        
    // }
    // else
    // {
        
    //     if($statecount==1)
    //     {
    //         $query .=" AND ";
    //         $query .=" `state` = '$state[0]' ";
    //     } 
    //     else 
    //     {
    //         $query .=" AND ";
    //         $query .=" ( ";
    //         for($i=0;$i<$statecount;$i++)
    //         {
    //             if ($i == 0) {
    //                 $query .=" `state` = '$state[$i]' ";
    //             } else {
    //                 $query .="OR `state` = '$state[$i]' ";
    //             }
            
    //         }
    //         $query .=" ) ";
    //     }
    // }
    
    
     // City loop
    
    // $citycount = count($city);
    
    // if($city[0] == 'Any')
    // {
        
    // }
    // else if($city[0] == '')
    // {
        
    // }
    // else
    // {
        
    //     if($citycount==1)
    //     {
    //         $query .=" AND ";
    //         $query .=" `city` = '$city[0]' ";
    //     } 
    //     else 
    //     {
    //         $query .=" AND ";
    //         $query .=" ( ";
    //         for($i=0;$i<$citycount;$i++)
    //         {
    //             if ($i == 0) {
    //                 $query .=" `city` = '$city[$i]' ";
    //             } else {
    //                 $query .="OR `city` = '$city[$i]' ";
    //             }
            
    //         }
    //         $query .=" ) ";
    //     }
    // }
    
    
    // $ecount = count($education);
    
    // if($education[0] == 'Any')
    // {
        
    // }
    // else
    // {
        
    //     if($ecount==1)
    //     {
    //         $query .=" AND ";
    //         $query .=" `education` = '$education[0]' ";
    //     } 
    //     else 
    //     {
    //         $query .=" AND ";
    //         $query .=" ( ";
    //         for($i=0;$i<$ecount;$i++)
    //         {
    //             if ($i == 0) {
    //                 $query .=" `education` = '$education[$i]' ";
    //             } else {
    //                 $query .="OR `education` = '$education[$i]' ";
    //             }
            
    //         }
    //         $query .=" ) ";
    //     }
    // }
    
    // $ocount = count($occupation);
    
    // if($occupation[0] == 'Any')
    // {
        
    // }
    // else
    // {
        
    //     if($ocount==1)
    //     {
    //         $query .=" AND ";
    //         $query .=" `occupation` = '$occupation[0]' ";
    //     } 
    //     else 
    //     {
    //         $query .=" AND ";
    //         $query .=" ( ";
    //         for($i=0;$i<$ocount;$i++)
    //         {
    //             if ($i == 0) {
    //                 $query .=" `occupation` = '$occupation[$i]' ";
    //             } else {
    //                 $query .="OR `occupation` = '$occupation[$i]' ";
    //             }
            
    //         }
    //         $query .=" ) ";
    //     }
    // }
    
    $incount = count($income);
    
    if($income[0] == 'Any')
    {
        
    }
    else
    {
        
        if($incount==1)
        {
            $query .=" AND ";
            $query .=" `currency_value` = '$income[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$incount;$i++)
            {
                if ($i == 0) {
                    $query .=" `currency_value` = '$income[$i]' ";
                } else {
                    $query .="OR `currency_value` = '$income[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    
    
    $goldcount = count($gold);
    
    if($gold[0] =='')
    {
        
    }
    else
    {
        
        if($goldcount==1)
        {
            $query .=" AND ";
            $query .=" `gold_details` = '$gold[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$goldcount;$i++)
            {
                if ($i == 0) {
                    $query .=" 'gold_details' = '$gold[$i]' ";
                } else {
                    $query .="OR 'gold_details' = '$gold[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    // $phcount = count($physical_status);
    
    // if($physical_status[0] == 'Any')
    // {
        
    // }
    // else
    // {
        
    //     if($phcount==1)
    //     {
    //         $query .=" AND ";
    //         $query .=" `disability` = '$physical_status[0]' ";
    //     } 
    //     else 
    //     {
    //         $query .=" AND ";
    //         $query .=" ( ";
    //         for($i=0;$i<$phcount;$i++)
    //         {
    //             if ($i == 0) {
    //                 $query .=" `disability` = '$physical_status[$i]' ";
    //             } else {
    //                 $query .="OR `disability` = '$physical_status[$i]' ";
    //             }
            
    //         }
    //         $query .=" ) ";
    //     }
    // }
    
    // $cxcount = count($complexion);
    
    // if($complexion[0] == 'Any')
    // {
        
    // }
    // else
    // {
        
    //     if($cxcount==1)
    //     {
    //         $query .=" AND ";
    //         $query .=" `complexion` = '$complexion[0]' ";
    //     } 
    //     else 
    //     {
    //         $query .=" AND ";
    //         $query .=" ( ";
    //         for($i=0;$i<$cxcount;$i++)
    //         {
    //             if ($i == 0) {
    //                 $query .=" `complexion` = '$complexion[$i]' ";
    //             } else {
    //                 $query .="OR `complexion` = '$complexion[$i]' ";
    //             }
            
    //         }
    //         $query .=" ) ";
    //     }
    // }
    
    // $bdcount = count($body_type);
    
    // if($body_type[0] == 'Any')
    // {
        
    // }
    // else
    // {
        
    //     if($bdcount==1)
    //     {
    //         $query .=" AND ";
    //         $query .=" `body_type` = '$body_type[0]' ";
    //     } 
    //     else 
    //     {
    //         $query .=" AND ";
    //         $query .=" ( ";
    //         for($i=0;$i<$bdcount;$i++)
    //         {
    //             if ($i == 0) {
    //                 $query .=" `body_type` = '$body_type[$i]' ";
    //             } else {
    //                 $query .="OR `body_type` = '$body_type[$i]' ";
    //             }
            
    //         }
    //         $query .=" ) ";
    //     }
    // }
    
    // $fcount = count($family_type);
    
    // if($family_type[0] == 'Any')
    // {
        
    // }
    // else
    // {
        
    //     if($fcount==1)
    //     {
    //         $query .=" AND ";
    //         $query .=" `family_type` = '$family_type[0]' ";
    //     } 
    //     else 
    //     {
    //         $query .=" AND ";
    //         $query .=" ( ";
    //         for($i=0;$i<$fcount;$i++)
    //         {
    //             if ($i == 0) {
    //                 $query .=" `family_type` = '$family_type[$i]' ";
    //             } else {
    //                 $query .="OR `family_type` = '$family_type[$i]' ";
    //             }
            
    //         }
    //         $query .=" ) ";
    //     }
    // }
    
    $total_rows = $this->db->query($query)->num_rows();
    //echo $this->db->last_query();exit;
    @$start_from1 = $this->input->post('start_from');
    $limit = 10;
    
    if($start_from1 != '') {
        $start_from = $start_from1;
        $query .= " ORDER BY `id` ASC LIMIT $limit OFFSET $start_from " ;
    } else {
        $start_from = 0;
    }
    
     $total_count = $this->db->query($query)->num_rows();
    
    if($total_count == $limit) {
        
        $starts1 = number_format($start_from) + number_format($limit);
        if($total_rows > $starts1) {
            $starts = $starts1;
        } else {
        $starts = '';
    }
        
    } else {
        $starts = '';
    }
    
    $querys = $this->db->query($query)->result_array();
    
   // echo $this->db->last_query(); exit;
   
   if($querys) {
	    $k = 1;
	    foreach($querys as $r) {
	        
	   $check_data = $this->db->where('userid',$user_id)->where('partnerid',$r['id'])->get('block_list')->num_rows();
	        
	        if($check_data > 0) {
	            
	        }
	        else {     
	   @$raasi = $this->db->where('id',$r['raasi'])->get('raasi')->row()->name;
			@$star = $this->db->where('id',$r['star'])->get('star')->row()->name;
			@$country = $this->db->where('countryid',$r['country'])->get('country')->row()->country;
			@$state = $this->db->where('id',$r['state'])->get('state')->row()->statename;
			@$city = $this->db->where('id',$r['city'])->get('city')->row()->city;
			@$caste = $this->db->where('id',$r['caste'])->get('caste')->row()->caste;
			@$subcaste = $this->db->where('id',$r['subcaste'])->get('subcaste')->row()->subcaste;
            @$dosham = $this->db->where('id',$r['dhosam_type'])->get('dosham')->row()->dosham;
			@$image  = $this->db->where('status',1)->where('userid',$r['id'])->get('profile_images')->row()->image_name;
	        if($image){
	            $profile_image = "https://srisubamangalyammatrimony.com/uploads/".$image;
	        } else {
	            $profile_image = '';
	        }
			
			@$dob      = date('Y-m-d',strtotime(@$r['date_of_birth']));
	        $age      = (date('Y') - date('Y',strtotime($dob)));
	        
	        $data['result'] = 'Success';
	        $data['id'] = $r['id'];
	        $data['name'] = $r['name'];
	        $data['user_id'] = $r['userid'];
	        $data['mid'] = $r['mid'];
	        $data['age'] = $age;
	        $data['height'] = $r['height'];
	        $data['education'] = $r['education'];
	        $data['city'] =(string)$city;
	        $data['state'] = (string)$state;
	        $data['country'] =(string)$country;
	        $data['raasi'] = (string)$raasi;
	        $data['star'] = (string)$star;
	        $data['caste'] = (string)$caste;
	        $data['subcaste'] = (string)$subcaste;
            $data['dosham'] = (string)$dosham;
            $data['currency_value'] = (string)$r['currency_value'];
             $data['gold_details'] = (string)$r['gold_details'];
	        $data['profile_image'] = (string)$profile_image;
	        if($total_count == $k) {
                $data['start_from'] = $starts;
            } else {
                $data['start_from'] = '';
            }
            
	        $new_data[] = $data;
	        $k++;
	        }
	    }
	} else {
	        
	        $data['result'] = 'Failed';
	        $data['id'] = '';
	        $data['name'] = '';
	        $data['user_id'] = '';
	        $data['mid'] = '';
	        $data['age'] = '';
	        $data['height'] = '';
	        $data['education'] = '';
	        $data['city'] = '';
	        $data['state'] = '';
	        $data['country'] = '';
	        $data['raasi'] = '';
	        $data['star'] = '';
	        $data['caste'] = '';
	        $data['subcaste'] = '';
            $data['dosham'] = '';
            $data['currency_value'] = '';
             $data['gold_details'] = '';
	        $data['profile_image'] = '';
	        $data['start_from'] = '';
	        
	        
	        $new_data[] = $data;
	}
	
	echo json_encode($new_data);
    
}


public function dashboard()
{
   $user_id = $this->input->post('id');
    
    $genders = $this->db->where('id',$user_id)->get('free_user')->row()->gender;
    $dhosam_user = $this->db->where('id',$user_id)->get('free_user')->row()->dhosam_type;
    if($genders == 'Male') {
	   $gender = 'Female';
	} else {
	   $gender = 'Male';
	} 
	
	@$date_of_birth = $this->db->where('id',$user_id)->get('free_user')->row()->dob;
	
	@$dob      = date('Y-m-d',strtotime(@$date_of_birth));
	 $age      = (date('Y') - date('Y',strtotime($dob)));
    
    @$pref = $this->db->where('user_id',$user_id)->get('partner_pref')->result_array();
    
    if($pref) {
        foreach($pref as $pr) {
            $p_age_min          = $pr['p_age_min'];
            $p_age_max          = $pr['p_age_max'];
            $p_marital_status   = explode(',',$pr['p_marital_status']);
            $p_subcaste         = explode(',',$pr['p_subcaste']);
            $p_raasi        = explode(',',$pr['p_raasi']);
            $p_star     = explode(',',$pr['p_star']);
            $p_dhosam    = explode(',',$pr['p_dhosam']);
            //$p_expectation    = explode(',',$pr['p_expectation']);
            
        }
    } else {
             if($gender=='Male') {
                $min_age  = $age - 8;
	            $max_age  = $age - 1;
	        }
	        else {
	           $min_age  = $age + 8;
	           $max_age  = $age + 1;
	        }
	         
	         $p_marital_status1 = 'Any';
	         $p_subcaste1 = 'Any';
	         $p_raasi1 = 'Any';
	         $p_star1 = 'Any';
	         $p_dhosam1 = 'Any';
	         //$p_expectation1 = 'Any';
        
            $p_age_min          = $min_age;
            $p_age_max          = $max_age;
            $p_marital_status   = explode(',',$p_marital_status1);
            $p_subcaste         = explode(',',$p_subcaste1);
            $p_raasi            = explode(',',$p_raasi1);
            $p_star             = explode(',',$p_star1);
            $p_dhosam           = explode(',',$dhosam_user);
            //$p_expectation      = explode(',',$p_expectation1);
        
    }
    
    $query = "SELECT * FROM `free_user` WHERE  `gender` = '$gender' AND `status` <=1 AND `verify_status` = 1 AND `age` >= '$p_age_min' AND `age` <= '$p_age_max'";
  
    
    $mcount = count($p_marital_status);
    
    if($p_marital_status[0] == 'Any') {
        
    }
    else {
        
        if($mcount==1)
        {
            $query .=" AND ";
            $query .=" `maritalstatus` = '$p_marital_status[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$mcount;$i++)
            {
                if ($i == 0) {
                    $query .=" `maritalstatus` = '$p_marital_status[$i]' ";
                } else {
                    $query .="OR `maritalstatus` = '$p_marital_status[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    // Caste loop
    
    $scount = count($p_subcaste);
    
    if($p_subcaste[0] == 'Any')
    {
        
    }
    else
    {
        
        if($scount==1)
        {
            $query .=" AND ";
            $query .=" `subcaste` = '$p_subcaste[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$scount;$i++)
            {
                if ($i == 0) {
                    $query .=" `subcaste` = '$p_subcaste[$i]' ";
                } else {
                    $query .="OR `subcaste` = '$p_subcaste[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    // Caste loop
    
    $rcount = count($p_raasi);
    
    if($p_raasi[0] == 'Any')
    {
        
    }
    else
    {
        
        if($rcount==1)
        {
            $query .=" AND ";
            $query .=" `raasi` = '$p_raasi[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$rcount;$i++)
            {
                if ($i == 0) {
                    $query .=" `raasi` = '$p_raasi[$i]' ";
                } else {
                    $query .="OR `raasi` = '$p_raasi[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    
    $stcount = count($p_star);
    
    if($p_star[0] == 'Any')
    {
        
    }
    else
    {
        
        if($stcount==1)
        {
            $query .=" AND ";
            $query .=" `star` = '$p_star[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$stcount;$i++)
            {
                if ($i == 0) {
                    $query .=" `star` = '$p_star[$i]' ";
                } else {
                    $query .="OR `star` = '$p_star[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
   
  if($pref){
    $dcount = count($p_dhosam);
    
    if($p_dhosam[0] =='Any')
    {
        
    }
    else
    {
        
        if($dcount>=1)
        {
            $query .=" AND ";
            $query .=" `dhosam_type` = '$p_dhosam[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$dcount;$i++)
            {
                if ($i == 0) {
                    $query .=" `dhosam_type` = '$p_dhosam[$i]' ";
                } else {
                    $query .="OR `dhosam_type` = '$p_dhosam[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
  }else{
     
     $query .=" `dhosam_type` = '$dhosam_user' ";
  }
  
  //  $excount = count($p_expectation);
    
    // if($p_expectation[0] == 'Any') {
        
    // }
    // else {
        
    //     if($excount==1)
    //     {
    //         $query .=" AND ";
    //         $query .=" `expectation` = '$p_expectation[0]' ";
    //     } 
    //     else 
    //     {
    //         $query .=" AND ";
    //         $query .=" ( ";
    //         for($i=0;$i<$excount;$i++)
    //         {
    //             if ($i == 0) {
    //                 $query .=" `expectation` = '$p_expectation[$i]' ";
    //             } else {
    //                 $query .="OR `expectation` = '$p_expectation[$i]' ";
    //             }
            
    //         }
    //         $query .=" ) ";
    //     }
    // }
    
    $total_rows = $this->db->query($query)->num_rows();
 
    @$start_from1 = $this->input->post('start_from');
    $limit = 10;
    
    if($start_from1 != '') {
        $start_from = $start_from1;
        $query .= " ORDER BY `id` DESC LIMIT $limit OFFSET $start_from " ;
    } else {
        $start_from = 0;
    }
    
     $total_count = $this->db->query($query)->num_rows();
    
    if($total_count == $limit) {
        
        $starts1 = number_format($start_from) + number_format($limit);
        if($total_rows > $starts1) {
            $starts = $starts1;
        } else {
        $starts = '';
    }
        
    } else {
        $starts = '';
    }
   

    $querys = $this->db->query($query)->result_array();
 //echo $this->db->last_query(); exit;
   
  if($querys) {
	    $k=1;
	    foreach($querys as $r) {
	        
	        $check_data = $this->db->where('userid',$user_id)->where('partnerid',$r['id'])->get('block_list')->num_rows();
	        
	        if($check_data > 0) {
	            
	        }
	        else {
	         @$raasi = $this->db->where('id',$r['raasi'])->get('raasi')->row()->name;
			@$star = $this->db->where('id',$r['star'])->get('star')->row()->name;
			@$country = $this->db->where('countryid',$r['country'])->get('country')->row()->country;
			@$state = $this->db->where('id',$r['state'])->get('state')->row()->statename;
			@$city = $this->db->where('id',$r['city'])->get('city')->row()->city;
			@$caste = $this->db->where('id',$r['caste'])->get('caste')->row()->caste;
			@$subcaste = $this->db->where('id',$r['subcaste'])->get('subcaste')->row()->subcaste;
            @$dosham = $this->db->where('id',$r['dhosam_type'])->get('dosham')->row()->dosham;
			@$image  = $this->db->where('status',1)->where('userid',$r['id'])->get('profile_images')->row()->image_name;
	        if($image){
	            $profile_image = "https://srisubamangalyammatrimony.com/uploads/".$image;
	        } else {
	            $profile_image = '';
	        }
			
			@$dob      = date('Y-m-d',strtotime(@$r['date_of_birth']));
	        $age      = (date('Y') - date('Y',strtotime($dob)));
	        
	        $data['result'] = 'Success';
	        $data['id'] = $r['id'];
	        $data['name'] = $r['name'];
	        $data['user_id'] = $r['userid'];
	        $data['age'] = $age;
	        $data['height'] = $r['height'];
	        $data['education'] = $r['education'];
	        $data['city'] = $city;
	        $data['state'] = $state;
	        $data['country'] = $country;
	        $data['raasi'] = $raasi;
	        $data['star'] = $star;
	        $data['caste'] = $caste;
	        $data['subcaste'] = $subcaste;
            $data['dosham'] = $dosham;
            $data['currency_value'] = $r['currency_value'];
	        $data['profile_image'] = $profile_image;
	        if($total_count == $k) {
	            $data['start_from'] = $starts;
	        } else {
	            $data['start_from'] = '';
	        }
	        
	        $new_data['new_member'] = $data;
	        $k++;
	        }
	    }
	} else {
	        
	        $data['result'] = 'Failed';
	        $data['id'] = '';
	        $data['name'] = '';
	        $data['user_id'] = '';
	        $data['age'] = '';
	        $data['height'] = '';
	        $data['education'] = '';
	        $data['city'] = '';
	        $data['state'] = '';
	        $data['country'] = '';
	        $data['raasi'] = '';
	        $data['star'] = '';
	        $data['caste'] = '';
	        $data['subcaste'] = '';
            $data['dosham'] = '';
            $data['currency_value'] = '';
	        $data['profile_image'] = '';
	        $data['start_from'] = '';
	        
	        $new_data['new_member'] = $data;
	}
	
	echo json_encode($new_data);

}

public function new_member_old()
{
    $user_id = $this->input->post('id');
    
    $genders = $this->db->where('id',$user_id)->get('free_user')->row()->gender;
    if($genders == 'Male') {
	   $gender = 'Female';
	} else {
	   $gender = 'Male';
	} 
	$premium_match = $this->db->where('gender',$gender)->get('free_user')->result_array();
	//echo "<pre>"; print_r($premium_match); exit;
	if($premium_match) {
	    
	    foreach($premium_match as $r) {
	        //echo "<pre>"; print_r($row); exit;
	        
	         //   echo "<pre>"; print_r($r['id']); exit;
	        @$raasi = $this->db->where('id',$r['raasi'])->get('raasi')->row()->name;
			@$star = $this->db->where('id',$r['star'])->get('star')->row()->name;
			@$country = $this->db->where('countryid',$r['country'])->get('country')->row()->country;
			@$state = $this->db->where('id',$r['state'])->get('state')->row()->statename;
			@$city = $this->db->where('id',$r['city'])->get('city')->row()->city;
			@$caste = $this->db->where('id',$r['caste'])->get('caste')->row()->caste;
			@$subcaste = $this->db->where('id',$r['subcaste'])->get('subcaste')->row()->subcaste;
            @$dosham = $this->db->where('id',$r['dhosam_type'])->get('dosham')->row()->dosham;
			@$image  = $this->db->where('status',1)->where('userid',$r['id'])->get('profile_images')->row()->image_name;
	        if($image){
	            $profile_image = "https://srisubamangalyammatrimony.com/uploads/".$image;
	        } else {
	            $profile_image = '';
	        }
			
			@$dob      = date('Y-m-d',strtotime(@$r['date_of_birth']));
	        $age      = (date('Y') - date('Y',strtotime($dob)));
	        
	        $data['result'] = 'Success';
	        $data['id'] = $r['id'];
	        $data['name'] = $r['name'];
	        $data['user_id'] = $r['userid'];
	        $data['age'] = $age;
	        $data['height'] = $r['height'];
	        $data['education'] = $r['education'];
	        $data['city'] = $city;
	        $data['state'] = $state;
	        $data['country'] = $country;
	        $data['raasi'] = $raasi;
	        $data['star'] = $star;
	        $data['caste'] = $caste;
	        $data['subcaste'] = $subcaste;
            $data['dosham'] = $dosham;
            $data['currency_value'] = $r['currency_value'];
	        $data['profile_image'] = $profile_image;
	        
	        $res[] = $data;
	    }
	} else {
	        
	        $data['result'] = 'Failed';
	        $data['id'] = '';
	        $data['name'] = '';
	        $data['user_id'] = '';
	        $data['age'] = '';
	        $data['height'] = '';
	        $data['education'] = '';
	        $data['city'] = '';
	        $data['state'] = '';
	        $data['country'] = '';
	        $data['raasi'] = '';
	        $data['star'] = '';
	        $data['caste'] = '';
	        $data['subcaste'] = '';
            $data['dosham'] = '';
            $data['currency_value'] = '';
	        $data['profile_image'] = '';
	        
	        $res[] = $data;
	}
	
	echo json_encode($res);
}


public function awaiting_list()
{
    
    $user_id = $this->input->post('id');
    @$start_from1 = $this->input->post('start_from');
    $limit = 1;
    
    $total_rows = $this->db->where('userid',$user_id)->get('interest_list')->num_rows();
    if($start_from1 != '') {
        $start_from = $start_from1;
        $this->db->order_by('id','asc')->limit($limit,$start_from);
    } else {
        $start_from = 0;
    }

    $total_count = $this->db->where('userid',$user_id)->get('interest_list')->num_rows();
    
    if($total_count == $limit) {
        
        $starts1 = number_format($start_from) + number_format($limit);
        if($total_rows > $starts1) {
            $starts = $starts1;
        } else {
        $starts = '';
    }
        
    } else {
        $starts = '';
    }
    if($start_from1 != '') {
        $start_from = $start_from1;
        $this->db->order_by('id','asc')->limit($limit,$start_from);
    } else {
        $start_from = 0;
    }
    $interest_list = $this->db->where('userid',$user_id)->get('interest_list')->result_array();
	if($interest_list) {
	    $k=1;
	    foreach($interest_list as $r) {
	        $partnerid = $r['partnerid'];
	        $interest_data = $this->db->where('id',$partnerid)->get('free_user')->result_array();
	        
	        if($interest_data) {
	            foreach($interest_data as $r) {
	                
	                $check_data = $this->db->where('userid',$user_id)->where('partnerid',$r['id'])->get('block_list')->num_rows();
	        
	                if($check_data > 0) {
	            
	                }
	                else {
	                @$raasi = $this->db->where('id',$r['raasi'])->get('raasi')->row()->name;
			        @$star = $this->db->where('id',$r['star'])->get('star')->row()->name;
			        @$country = $this->db->where('countryid',$r['country'])->get('country')->row()->country;
			        @$state = $this->db->where('id',$r['state'])->get('state')->row()->statename;
			        @$city = $this->db->where('id',$r['city'])->get('city')->row()->city;
			        @$caste = $this->db->where('id',$r['caste'])->get('caste')->row()->caste;
			        @$subcaste = $this->db->where('id',$r['subcaste'])->get('subcaste')->row()->subcaste;
                    @$dosham = $this->db->where('id',$r['dhosam_type'])->get('dosham')->row()->dosham;
			        @$image  = $this->db->where('status',1)->where('userid',$r['id'])->get('profile_images')->row()->image_name;
	                if($image){
	                    $profile_image = "https://srisubamangalyammatrimony.com/uploads/".$image;
	                } else {
	                    $profile_image = '';
	                }
			
			        @$dob      = date('Y-m-d',strtotime(@$r['date_of_birth']));
	                $age      = (date('Y') - date('Y',strtotime($dob)));
	        
	                $in_data['result'] = 'Success';
	                $in_data['id'] = $r['id'];
	                $in_data['name'] = $r['name'];
	                $in_data['user_id'] = $r['userid'];
	                 $in_data['mid']   = $r['mid'];
	                $in_data['age'] = $age;
	                $in_data['height'] = $r['height'];
	                $in_data['education'] = $r['education'];
	                $in_data['city'] = $city;
	                $in_data['state'] = $state;
	                $in_data['country'] = $country;
	                $in_data['raasi'] = $raasi;
	                $in_data['star'] = $star;
	                $in_data['caste'] = $caste;
	                $in_data['subcaste'] = $subcaste;
                    $in_data['dosham'] = $dosham;
                    $in_data['currency_value'] = $r['currency_value'];
	                $in_data['profile_image'] = $profile_image;
	                if($total_count == $k) {
	                    $in_data['start_from'] = $starts;
	                } else {
	                    $in_data['start_from'] = '';
	                }
	        
	                $ins[] = $in_data;
	                $k++;
	                
	            }
	            }
	            
	        } else {
	            $in_data['result'] = 'Failed';
	            $in_data['id'] = '';
	            $in_data['name'] = '';
	            $in_data['user_id'] = '';
	            $in_data['age'] = '';
	            $in_data['height'] = '';
	            $in_data['education'] = '';
	            $in_data['city'] = '';
	            $in_data['state'] = '';
	            $in_data['country'] = '';
	            $in_data['raasi'] = '';
	            $in_data['star'] = '';
	            $in_data['caste'] = '';
	            $in_data['subcaste'] = '';
                $in_data['dosham'] = '';
                $in_data['currency_value'] = '';
	            $in_data['profile_image'] = '';
	            $in_data['start_from'] = '';
	        
	            $ins[] = $in_data;
	        }
	    }
	} else {
	            $in_data['result'] = 'Failed';
	            $in_data['id'] = '';
	            $in_data['name'] = '';
	            $in_data['user_id'] = '';
	            $in_data['age'] = '';
	            $in_data['height'] = '';
	            $in_data['education'] = '';
	            $in_data['city'] = '';
	            $in_data['state'] = '';
	            $in_data['country'] = '';
	            $in_data['raasi'] = '';
	            $in_data['star'] = '';
	            $in_data['caste'] = '';
	            $in_data['subcaste'] = '';
                $in_data['dosham'] = '';
                $in_data['currency_value'] = '';
	            $in_data['profile_image'] = '';
	            $in_data['start_from'] = '';
	        
	            $ins[] = $in_data;  
	}
	
	echo json_encode($ins);
}


public function shortlist_details()
{
    
    $user_id = $this->input->post('id');
    $start_from1 = $this->input->post('start_from');
    $limit = 10;
    
    $total_rows = $this->db->where('userid',$user_id)->get('shortlist_detail')->num_rows();
    if($start_from1 != '') {
        $start_from = $start_from1;
        $this->db->order_by('id','asc')->limit($limit,$start_from);
    } else {
        $start_from = 0;
    }
    
    $total_count = $this->db->where('userid',$user_id)->get('shortlist_detail')->num_rows();
    if($total_count == $limit) {
        
        $starts1 = number_format($start_from) + number_format($limit);
        if($total_rows > $starts1) {
            $starts = $starts1;
        } else {
        $starts = '';
    }
        
    } else {
        $starts = '';
    }
    
    $shortlist = $this->db->where('userid',$user_id)->get('shortlist_detail')->result_array();
	if($shortlist) {
	    foreach($shortlist as $r) {
	        $partnerid = $r['partnerid'];
	        $shortlist_data = $this->db->where('id',$partnerid)->get('free_user')->result_array();
	        
	        if($shortlist_data) {
	            $k=1;
	            foreach($shortlist_data as $r) {
	                
	                $check_data = $this->db->where('userid',$user_id)->where('partnerid',$r['id'])->get('block_list')->num_rows();
	        
	                if($check_data > 0) {
	            
	                }
	                else {
	                @$raasi = $this->db->where('id',$r['raasi'])->get('raasi')->row()->name;
			        @$star = $this->db->where('id',$r['star'])->get('star')->row()->name;
			        @$country = $this->db->where('countryid',$r['country'])->get('country')->row()->country;
			        @$state = $this->db->where('id',$r['state'])->get('state')->row()->statename;
			        @$city = $this->db->where('id',$r['city'])->get('city')->row()->city;
			        @$caste = $this->db->where('id',$r['caste'])->get('caste')->row()->caste;
			        @$subcaste = $this->db->where('id',$r['subcaste'])->get('subcaste')->row()->subcaste;
                    @$dosham = $this->db->where('id',$r['dhosam_type'])->get('dosham')->row()->dosham;
			        @$image  = $this->db->where('status',1)->where('userid',$r['id'])->get('profile_images')->row()->image_name;
	                if($image){
	                    $profile_image = "https://srisubamangalyammatrimony.com/uploads/".$image;
	                } else {
	                    $profile_image = '';
	                }
			
			        @$dob      = date('Y-m-d',strtotime(@$r['date_of_birth']));
	                $age      = (date('Y') - date('Y',strtotime($dob)));
	        
	                $sh_data['result'] = 'Success';
	                $sh_data['id'] = $r['id'];
	                $sh_data['name'] = $r['name'];
	                $sh_data['user_id'] = $r['userid'];
	                $sh_data['age'] = $age;
	                $sh_data['height'] = $r['height'];
	                $sh_data['education'] = $r['education'];
	                $sh_data['city'] = $city;
	                $sh_data['state'] = $state;
	                $sh_data['country'] = $country;
	                $sh_data['raasi'] = $raasi;
	                $sh_data['star'] = $star;
	                $sh_data['caste'] = $caste;
	                $sh_data['subcaste'] = $subcaste;
                    $sh_data['dosham'] = $dosham;
                    $sh_data['currency_value'] = $r['currency_value'];
	                $sh_data['profile_image'] = $profile_image;
	                if($total_count == $k) {
                        $sh_data['start_from'] = $starts;
                    } else {
                        $sh_data['start_from'] = '';
                    }
	        
	                $shortlists[] = $sh_data;
	                $k++;
	                }
	            }
	            
	             } else {
	            /*$sh_data['result'] = 'Failed';
	            $sh_data['id'] = '';
	            $sh_data['name'] = '';
	            $sh_data['user_id'] = '';
	            $sh_data['age'] = '';
	            $sh_data['height'] = '';
	            $sh_data['education'] = '';
	            $sh_data['city'] = '';
	            $sh_data['state'] = '';
	            $sh_data['country'] = '';
	            $sh_data['raasi'] = '';
	            $sh_data['star'] = '';
	            $sh_data['caste'] = '';
	            $sh_data['subcaste'] = '';
                $sh_data['dosham'] = '';
                $sh_data['currency_value'] = '';
	            $sh_data['profile_image'] = '';
	            $sh_data['start_from'] = '';*/
	        
	            $shortlists =array();
	        }
	    }
	} else {
	            /*$sh_data['result'] = 'Failed';
	            $sh_data['id'] = '';
	            $sh_data['name'] = '';
	            $sh_data['user_id'] = '';
	            $sh_data['age'] = '';
	            $sh_data['height'] = '';
	            $sh_data['education'] = '';
	            $sh_data['city'] = '';
	            $sh_data['state'] = '';
	            $sh_data['country'] = '';
	            $sh_data['raasi'] = '';
	            $sh_data['star'] = '';
	            $sh_data['caste'] = '';
	            $sh_data['subcaste'] = '';
                $sh_data['dosham'] = '';
                $sh_data['currency_value'] = '';
	            $sh_data['profile_image'] = '';
	            $sh_data['start_from'] = '';
	        
	            $shortlists[] = $sh_data;  */
	            $shortlists = array();
	}
	$jsondata = json_encode($shortlists);
	//var_dump(count($shortlists));
	//exit();
	if(count($shortlists)>0)
	{
	echo $jsondata;
	}
	else{
	 $sh_data['result'] = 'Failed';
	            $sh_data['id'] = '';
	            $sh_data['name'] = '';
	            $sh_data['user_id'] = '';
	            $sh_data['age'] = '';
	            $sh_data['height'] = '';
	            $sh_data['education'] = '';
	            $sh_data['city'] = '';
	            $sh_data['state'] = '';
	            $sh_data['country'] = '';
	            $sh_data['raasi'] = '';
	            $sh_data['star'] = '';
	            $sh_data['caste'] = '';
	            $sh_data['subcaste'] = '';
                $sh_data['dosham'] = '';
                $sh_data['currency_value'] = '';
	            $sh_data['profile_image'] = '';
	            $sh_data['start_from'] = '';
	        
	            $shortlists[] = $sh_data;   
	            $jsondata = json_encode($shortlists);
	            echo $jsondata;
	}
    
}

public function viewd_me()
{
    $user_id = $this->input->post('id');
    @$start_from1 = $this->input->post('start_from');
    $limit = 10;
    
    $total_rows = $this->db->where('partnerid',$user_id)->get('viewed_myprofile')->num_rows();
    if($start_from1 != '') {
        $start_from = $start_from1;
        $this->db->order_by('id','asc')->limit($limit,$start_from);
    } else {
        $start_from = 0;
    }
    $total_count = $this->db->where('partnerid',$user_id)->get('viewed_myprofile')->num_rows();
    if($start_from1 != '') {
        $start_from = $start_from1;
        $this->db->order_by('id','asc')->limit($limit,$start_from);
    } else {
        $start_from = 0;
    }
    $viewed_list = $this->db->where('partnerid',$user_id)->get('viewed_myprofile')->result_array();
    
    if($total_count == $limit) {
        
        $starts1 = number_format($start_from) + number_format($limit);
        if($total_rows > $starts1) {
            $starts = $starts1;
        } else {
        $starts = '';
    }
        
    } else {
        $starts = '';
    }
    
    
	if($viewed_list) {
	    $k=1;
	    foreach($viewed_list as $r) {
	        $view_userid = $r['userid'];
	        $viewed_data = $this->db->where('id',$view_userid)->get('free_user')->result_array();
	        
	        if($viewed_data) {
	            foreach($viewed_data as $r) {
	                
	                $check_data = $this->db->where('userid',$user_id)->where('partnerid',$r['id'])->get('block_list')->num_rows();
	                
	                if($check_data > 0) {
	            
	                }
	                else {
	                
	                @$raasi = $this->db->where('id',$r['raasi'])->get('raasi')->row()->name;
			        @$star = $this->db->where('id',$r['star'])->get('star')->row()->name;
			        @$country = $this->db->where('countryid',$r['country'])->get('country')->row()->country;
			        @$state = $this->db->where('id',$r['state'])->get('state')->row()->statename;
			        @$city = $this->db->where('id',$r['city'])->get('city')->row()->city;
			        @$caste = $this->db->where('id',$r['caste'])->get('caste')->row()->caste;
			        @$subcaste = $this->db->where('id',$r['subcaste'])->get('subcaste')->row()->subcaste;
                    @$dosham = $this->db->where('id',$r['dhosam_type'])->get('dosham')->row()->dosham;
			        @$image  = $this->db->where('status',1)->where('userid',$r['id'])->get('profile_images')->row()->image_name;
	                if($image){
	                    $profile_image = "https://srisubamangalyammatrimony.com/uploads/".$image;
	                } else {
	                    $profile_image = '';
	                }
			
			        @$dob      = date('Y-m-d',strtotime(@$r['date_of_birth']));
	                @$age      = (date('Y') - date('Y',strtotime($dob)));
	        
	                $vi_data['result'] = 'Success';
	                $vi_data['id'] = $r['id'];
	                $vi_data['name'] = $r['name'];
	                $vi_data['user_id'] = $r['userid'];
	                 $vi_data['mid'] = $r['mid'];
	                $vi_data['age'] = $age;
	                $vi_data['height'] = $r['height'];
	                $vi_data['education'] = $r['education'];
	                $vi_data['city'] = $city;
	                $vi_data['state'] = $state;
	                $vi_data['country'] = $country;
	                $vi_data['raasi'] = $raasi;
	                $vi_data['star'] = $star;
	                $vi_data['caste'] = $caste;
	                $vi_data['subcaste'] = $subcaste;
                    $vi_data['dosham'] = $dosham;
                    $vi_data['currency_value'] = $r['currency_value'];
	                $vi_data['profile_image'] = $profile_image;
	                if($total_count == $k) {
                        $vi_data['start_from'] = $starts;
                    } else {
                        $vi_data['start_from'] = '';
                    }
	        
	                $views[] = $vi_data;
	                
	                $k++;
	                }
	            }
	            
	        } else {
	            $vi_data['result'] = 'Failed';
	            $vi_data['id'] = '';
	            $vi_data['name'] = '';
	            $vi_data['user_id'] = '';
	            $vi_data['mid'] = '';
	            $vi_data['age'] = '';
	            $vi_data['height'] = '';
	            $vi_data['education'] = '';
	            $vi_data['city'] = '';
	            $vi_data['state'] = '';
	            $vi_data['country'] = '';
	            $vi_data['raasi'] = '';
	            $vi_data['star'] = '';
	            $vi_data['caste'] = '';
	            $vi_data['subcaste'] = '';
                $vi_data['dosham'] = '';
                $vi_data['currency_value'] = '';
	            $vi_data['profile_image'] = '';
	            $vi_data['start_from'] = '';
	        
	            $views[] = $vi_data;
	        }
	    }
	} else {
	            $vi_data['result'] = 'Failed';
	            $vi_data['id'] = '';
	            $vi_data['name'] = '';
	            $vi_data['user_id'] = '';
	            $vi_data['age'] = '';
	            $vi_data['height'] = '';
	            $vi_data['education'] = '';
	            $vi_data['city'] = '';
	            $in_data['state'] = '';
	            $vi_data['country'] = '';
	            $vi_data['raasi'] = '';
	            $vi_data['star'] = '';
	            $vi_data['caste'] = '';
                $vi_data['dosham'] = '';
                $vi_data['subcaste'] = '';
                $vi_data['currency_value'] = '';
	            $vi_data['profile_image'] = '';
	            $vi_data['start_from'] = '';
	        
	            $views[] = $vi_data;  
	}
	
	echo json_encode($views);
}

public function interest_accepted_list()
{
    $userid = $this->input->post('id');
    @$start_from1 = $this->input->post('start_from');
    $limit = 1;
    
    $total_rows = $this->db->where('userid',$userid)->where('interest_status',2)->get('interest_list')->num_rows();
    if($start_from1 != '') {
        $start_from = $start_from1;
        $this->db->order_by('id','asc')->limit($limit,$start_from);
    } else {
        $start_from = 0;
    }
    
    @$data = $this->db->where('userid',$userid)->where('interest_status',2)->get('interest_list')->result_array();
    @$datas = $this->db->where('partnerid',$userid)->where('interest_status',2)->get('interest_list')->result_array();
    if($data) {
        foreach($data as $r) {
            $ids[] = $r['partnerid'];
        }
    } else {
        $ids[] = '';
    }
    
    if($datas) {
        foreach($datas as $rd) {
            $ids[] = $rs['userid'];
        }
    } else {
        $ids[] = '';
    }
    $output = array_filter($ids);
    //$output = array_merge($ids, $ids1);
    //print_r($output); exit;

    if($output) {
        $count = count($output);
        for($i=0;$i<$count;$i++) {
            
            $result = $this->db->where('id',$ids[$i])->get('free_user')->result_array();
           // echo $this->db->last_query(); exit;
            $k=1;
        foreach($result as $r) {
            
                    $check_data = $this->db->where('userid',$user_id)->where('partnerid',$r['id'])->get('block_list')->num_rows();
	        
	                if($check_data > 0) {
	            
	                }
	                else {
	            
	                @$raasi = $this->db->where('id',$r['raasi'])->get('raasi')->row()->name;
			        @$star = $this->db->where('id',$r['star'])->get('star')->row()->name;
			        @$country = $this->db->where('countryid',$r['country'])->get('country')->row()->country;
			        @$state = $this->db->where('id',$r['state'])->get('state')->row()->statename;
			        @$city = $this->db->where('id',$r['city'])->get('city')->row()->city;
			        @$caste = $this->db->where('id',$r['caste'])->get('caste')->row()->caste;
			        @$subcaste = $this->db->where('id',$r['subcaste'])->get('subcaste')->row()->subcaste;
                    @$dosham = $this->db->where('id',$r['dhosam_type'])->get('dosham')->row()->dosham;
			        @$image  = $this->db->where('status',1)->where('userid',$r['id'])->get('profile_images')->row()->image_name;
	                if($image){
	                    $profile_image = "https://srisubamangalyammatrimony.com/uploads/".$image;
	                } else {
	                    $profile_image = '';
	                }
			
			        @$dob      = date('Y-m-d',strtotime(@$r['date_of_birth']));
	                @$age      = (date('Y') - date('Y',strtotime($dob)));
	        
	                $vi_data['result'] = 'Success';
	                $vi_data['id'] = $r['id'];
	                $vi_data['name'] = $r['name'];
	                $vi_data['user_id'] = $r['userid'];
	                $vi_data['mid'] = $r['mid'];
	                $vi_data['age'] = $age;
	                $vi_data['height'] = $r['height'];
	                $vi_data['education'] = $r['education'];
	                $vi_data['city'] = $city;
	                $vi_data['state'] = $state;
	                $vi_data['country'] = $country;
	                $vi_data['raasi'] = $raasi;
	                $vi_data['star'] = $star;
	                $vi_data['caste'] = $caste;
	                $vi_data['subcaste'] = $subcaste;
                    $vi_data['dosham'] = $dosham;
                    $vi_data['currency_value'] = $r['currency_value'];
	                $vi_data['profile_image'] = $profile_image;
	                if($count == $k) {
                        $vi_data['start_from'] = $starts;
                    } else {
                        $vi_data['start_from'] = '';
                    }
	        
	                $views[] = $vi_data;
	                $k++;
	                }
	            }
        }
        
    } else {
                $vi_data['result'] = 'Failed';
	            $vi_data['id'] = '';
	            $vi_data['name'] = '';
	            $vi_data['user_id'] = '';
	            $vi_data['mid'] = '';
	            $vi_data['age'] = '';
	            $vi_data['height'] = '';
	            $vi_data['education'] = '';
	            $vi_data['city'] = '';
	            $in_data['state'] = '';
	            $vi_data['country'] = '';
	            $vi_data['raasi'] = '';
	            $vi_data['star'] = '';
	            $vi_data['caste'] = '';
	            $vi_data['subcaste'] = '';
                $vi_data['dosham'] = '';
                $vi_data['currency_value'] = '';
	            $vi_data['profile_image'] = '';
	            $vi_data['start_from'] = '';
	        
	            $views[] = $vi_data;  
    }
    
    echo json_encode($views);
}

public function viewd_by_me()
{
    $user_id = $this->input->post('id');
    @$start_from1 = $this->input->post('start_from');
    $limit = 10;
    
    $total_rows = $this->db->where('userid',$user_id)->get('viewed_myprofile')->num_rows();
    if($start_from1 != '') {
        $start_from = $start_from1;
        $this->db->order_by('id','asc')->limit($limit,$start_from);
    } else {
        $start_from = 0;
    }
    
    $total_count = $this->db->where('userid',$user_id)->get('viewed_myprofile')->num_rows();
    if($total_count == $limit) {
        
        $starts1 = number_format($start_from) + number_format($limit);
        if($total_rows > $starts1) {
            $starts = $starts1;
        } else {
        $starts = '';
    }
        
    } else {
        $starts = '';
    }
    if($start_from1 != '') {
        $start_from = $start_from1;
        $this->db->order_by('id','asc')->limit($limit,$start_from);
    } else {
        $start_from = 0;
    }
    $viewed_list = $this->db->where('userid',$user_id)->get('viewed_myprofile')->result_array();
	if($viewed_list) {
	    $k=1;
	    foreach($viewed_list as $r) {
	        $view_userid = $r['partnerid'];
	        $viewed_data = $this->db->where('id',$view_userid)->get('free_user')->result_array();
	        
	        if($viewed_data) {
	            foreach($viewed_data as $r) {
	                
	                $check_data = $this->db->where('userid',$user_id)->where('partnerid',$r['id'])->get('block_list')->num_rows();
	        
	                if($check_data > 0) {
	            
	                }
	                else {
	                @$raasi = $this->db->where('id',$r['raasi'])->get('raasi')->row()->name;
			        @$star = $this->db->where('id',$r['star'])->get('star')->row()->name;
			        @$country = $this->db->where('countryid',$r['country'])->get('country')->row()->country;
			        @$state = $this->db->where('id',$r['state'])->get('state')->row()->statename;
			        @$city = $this->db->where('id',$r['city'])->get('city')->row()->city;
			        @$caste = $this->db->where('id',$r['caste'])->get('caste')->row()->caste;
			        @$subcaste = $this->db->where('id',$r['subcaste'])->get('subcaste')->row()->subcaste;
                    @$dosham = $this->db->where('id',$r['dhosam_type'])->get('dosham')->row()->dosham;
			        @$image  = $this->db->where('status',1)->where('userid',$r['id'])->get('profile_images')->row()->image_name;
	                if($image){
	                    $profile_image = "https://srisubamangalyammatrimony.com/uploads/".$image;
	                } else {
	                    $profile_image = '';
	                }
			
			        @$dob      = date('Y-m-d',strtotime(@$r['date_of_birth']));
	                @$age      = (date('Y') - date('Y',strtotime($dob)));
	        
	                $vi_data['result'] = 'Success';
	                $vi_data['id'] = $r['id'];
	                $vi_data['name'] = $r['name'];
	                $vi_data['user_id'] = $r['userid'];
	                 $vi_data['mid'] = $r['mid'];
	                $vi_data['age'] = $age;
	                $vi_data['height'] = $r['height'];
	                $vi_data['education'] = $r['education'];
	                $vi_data['city'] = $city;
	                $vi_data['state'] = $state;
	                $vi_data['country'] = $country;
	                $vi_data['raasi'] = $raasi;
	                $vi_data['star'] = $star;
	                $vi_data['caste'] = $caste;
	                $vi_data['subcaste'] = $subcaste;
                    $vi_data['dosham'] = $dosham;
                    $vi_data['currency_value'] = $r['currency_value'];
	                $vi_data['profile_image'] = $profile_image;
	                if($total_count == $k) {
                        $vi_data['start_from'] = $starts;
                    } else {
                        $vi_data['start_from'] = '';
                    }
	        
	                $views[] = $vi_data;
	                
	                $k++;
	                }
	            }
	            
	        } else {
	            $vi_data['result'] = 'Failed';
	            $vi_data['id'] = '';
	            $vi_data['name'] = '';
	            $vi_data['user_id'] = '';
	            $vi_data['mid'] = '';
	            $vi_data['age'] = '';
	            $vi_data['height'] = '';
	            $vi_data['education'] = '';
	            $vi_data['city'] = '';
	            $vi_data['state'] = '';
	            $vi_data['country'] = '';
	            $vi_data['raasi'] = '';
	            $vi_data['star'] = '';
	            $vi_data['caste'] = '';
	            $vi_data['subcaste'] = '';
                $vi_data['dosham'] = '';
                $vi_data['currency_value'] = '';
	            $vi_data['profile_image'] = '';
	            $vi_data['start_from'] = '';
	        
	            $views[] = $vi_data;
	        }
	    }
	} else {
	            $vi_data['result'] = 'Failed';
	            $vi_data['id'] = '';
	            $vi_data['name'] = '';
	            $vi_data['user_id'] = '';
	            $vi_data['age'] = '';
	            $vi_data['height'] = '';
	            $vi_data['education'] = '';
	            $vi_data['city'] = '';
	            $in_data['state'] = '';
	            $vi_data['country'] = '';
	            $vi_data['raasi'] = '';
	            $vi_data['star'] = '';
	            $vi_data['caste'] = '';
	            $vi_data['subcaste'] = '';
                $vi_data['dosham'] = '';
                $vi_data['currency_value'] = '';
	            $vi_data['profile_image'] = '';
	            $vi_data['start_from'] = '';
	        
	            $views[] = $vi_data;  
	}
	
	echo json_encode($views);
}

public function update_basic_details()
{
    $id         = $this->input->post('id');
    $dobs       = date('Y-m-d',strtotime($_POST['dob']));
    $age        = (date('Y') - date('Y',strtotime($dobs)));
    
    $datas['emailid']               = $this->input->post('email');
    $datas['name']                  = $this->input->post('name');
    $datas['gender']                = $this->input->post('gender'); 
    $datas['onbehalf']              = $this->input->post('onbehalf');
    $datas['birth_time']            = $this->input->post('birth_time');
    $datas['birth_city']            = $this->input->post('birth_city');
    $datas['date_of_birth']         = $dobs;
    $datas['age']                   = $age;
    $datas['maritalstatus']         = $this->input->post('maritalstatus');
    $datas['no_of_child']           = $this->input->post('no_of_child');
    $datas['mobileno2']             = $this->input->post('mobileno2');
    $datas['whatsapp_no']           = $this->input->post('whatsapp_no');
    $datas['language']              = $this->input->post('language');
    $datas['register_id']           = $this->input->post('register_id');
    
    
    $res = $this->db->where('id',$id)->update('free_user',$datas);
    
    if($res) {
        $ress['result'] = 'Success';
    } else {
        $ress['result'] = 'Failed';
    }
    
    echo json_encode($ress);
}


public function update_education_details()
{
    
    $id         = $this->input->post('id');
    
    $datas['education']             = $this->input->post('education');
    $datas['education_detail']      = $this->input->post('education_detail');
    $datas['employment']            = $this->input->post('employment');
    $datas['occupation']            = $this->input->post('occupation');
    $datas['company_name']          = $this->input->post('company_name');
    $datas['currency_value']        = $this->input->post('currency_value');
    $datas['work_location']         = $this->input->post('work_location');
    $datas['work_state']            = $this->input->post('work_state');
    $datas['work_city']             = $this->input->post('work_city');
    
    
    $res = $this->db->where('id',$id)->update('free_user',$datas);
    
    if($res) {
        $ress['result'] = 'Success';
    } else {
        $ress['result'] = 'Failed';
    }
    
    echo json_encode($ress);
    
}


public function update_family_details()
{
    
    $id         = $this->input->post('id');
    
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
    
    //echo "<pre>"; print_r($datas); exit;
    
    $res = $this->db->where('id',$id)->update('free_user',$datas);
    
    if($res) {
        $ress['result'] = 'Success';
    } else {
        $ress['result'] = 'Failed';
    }
    
    echo json_encode($ress);
    
}


public function update_properties_details()
{
    $id         = $this->input->post('id');
    
    $datas['assets']                = $this->input->post('assets');
    $datas['gold_details']          = $this->input->post('gold_details');
    $datas['address']               = $this->input->post('address');
    $datas['country']               = $this->input->post('country');
    $datas['state']                 = $this->input->post('state');
    $datas['city']                  = $this->input->post('city');
    $datas['village']               = $this->input->post('village');
    
    
    $res = $this->db->where('id',$id)->update('free_user',$datas);
    
    if($res) {
        $ress['result'] = 'Success';
    } else {
        $ress['result'] = 'Failed';
    }
    
    echo json_encode($ress);
    
}


public function update_personal_details()
{
    $id         = $this->input->post('id');
    
    $datas['height']                = $this->input->post('height');
    $datas['weight']                = $this->input->post('weight');
    $datas['body_type']             = $this->input->post('body_type');
    $datas['complexion']            = $this->input->post('complexion');
    $datas['disability']            = $this->input->post('disability');
    
    //print_r($datas); exit;
    $res = $this->db->where('id',$id)->update('free_user',$datas);
    
    if($res) {
        $ress['result'] = 'Success';
    } else {
        $ress['result'] = 'Failed';
    }
    
    echo json_encode($ress);
    
}

public function update_horoscope_details()
{
    
    $id         = $this->input->post('id');
    
    $datas['raasi']         = $this->input->post('raasi');
    $datas['star']          = $this->input->post('star');
    $datas['laknam']        = $this->input->post('laknam');
    $datas['dhosam_type']   = $this->input->post('dhosam_type');
    $datas['dasa']          = $this->input->post('dasa');
    $datas['birth_year']    = $this->input->post('birth_year');
    $datas['birth_month']   = $this->input->post('birth_month');
    $datas['birth_date']    = $this->input->post('birth_date');
    $datas['expectation']    = $this->input->post('expectation');
    
    //print_r($datas); exit;
    $res = $this->db->where('id',$id)->update('free_user',$datas);
    
    if($res) {
        $ress['result'] = 'Success';
    } else {
        $ress['result'] = 'Failed';
    }
    
    echo json_encode($ress);
    
}

public function add_raasi_kattam()
{
      $insert_id = $this->input->post('id');
      
      $data['rasi_1'] = $this->input->post('raasi_1');
	  $data['rasi_2'] = $this->input->post('raasi_2');
	  $data['rasi_3'] = $this->input->post('raasi_3');
	  $data['rasi_4'] = $this->input->post('raasi_4');
	  $data['rasi_5'] = $this->input->post('raasi_5');
	  $data['rasi_6'] = $this->input->post('raasi_6');
	  $data['rasi_7'] = $this->input->post('raasi_7');
	  $data['rasi_8'] = $this->input->post('raasi_8');
	  $data['rasi_9'] = $this->input->post('raasi_9');
	  $data['rasi_10'] = $this->input->post('raasi_10');
	  $data['rasi_11'] = $this->input->post('raasi_11');
	  $data['rasi_12'] = $this->input->post('raasi_12');
	  $data['amsam_1'] = $this->input->post('amsam_1');
	  $data['amsam_2'] = $this->input->post('amsam_2');
	  $data['amsam_3'] = $this->input->post('amsam_3');
	  $data['amsam_4'] = $this->input->post('amsam_4');
	  $data['amsam_5'] = $this->input->post('amsam_5');
	  $data['amsam_6'] = $this->input->post('amsam_6');
	  $data['amsam_7'] = $this->input->post('amsam_7');
	  $data['amsam_8'] = $this->input->post('amsam_8');
	  $data['amsam_9'] = $this->input->post('amsam_9');
	  $data['amsam_10'] = $this->input->post('amsam_10');
	  $data['amsam_11'] = $this->input->post('amsam_11');
	  $data['amsam_12'] = $this->input->post('amsam_12');
	  $data['member_id'] = $this->input->post('id');
	  
	    @$hr_data = $this->db->where('member_id',$insert_id)->get('member_horoscope')->result_array();
	    if(@$hr_data) {
	        $res = $this->db->where('member_id',$insert_id)->update('member_horoscope',$data);
	    } else {
	        $res = $this->db->insert('member_horoscope',$data);   
	    }
	    
    
    if($res) {
        $ress['result'] = 'Success';
    } else {
        $ress['result'] = 'Failed';
    }
    
	    echo json_encode($ress);
}


public function update_raasi_kattam()
{
      $insert_id = $this->input->post('id');
      
      $data['rasi_1'] = $this->input->post('raasi_1');
	  $data['rasi_2'] = $this->input->post('raasi_2');
	  $data['rasi_3'] = $this->input->post('raasi_3');
	  $data['rasi_4'] = $this->input->post('raasi_4');
	  $data['rasi_5'] = $this->input->post('raasi_5');
	  $data['rasi_6'] = $this->input->post('raasi_6');
	  $data['rasi_7'] = $this->input->post('raasi_7');
	  $data['rasi_8'] = $this->input->post('raasi_8');
	  $data['rasi_9'] = $this->input->post('raasi_9');
	  $data['rasi_10'] = $this->input->post('raasi_10');
	  $data['rasi_11'] = $this->input->post('raasi_11');
	  $data['rasi_12'] = $this->input->post('raasi_12');
	  $data['member_id'] = $this->input->post('id');
	  
	    @$hr_data = $this->db->where('member_id',$insert_id)->get('member_horoscope')->result_array();
	    if(@$hr_data) {
	        $res = $this->db->where('member_id',$insert_id)->update('member_horoscope',$data);
	    } else {
	        $res = $this->db->insert('member_horoscope',$data);   
	    }
	    
    
    if($res) {
        $ress['result'] = 'Success';
    } else {
        $ress['result'] = 'Failed';
    }
    
	    echo json_encode($ress);
}


public function update_amsam_kattam()
{
      $insert_id = $this->input->post('id');
      
      $data['amsam_1'] = $this->input->post('amsam_1');
	  $data['amsam_2'] = $this->input->post('amsam_2');
	  $data['amsam_3'] = $this->input->post('amsam_3');
	  $data['amsam_4'] = $this->input->post('amsam_4');
	  $data['amsam_5'] = $this->input->post('amsam_5');
	  $data['amsam_6'] = $this->input->post('amsam_6');
	  $data['amsam_7'] = $this->input->post('amsam_7');
	  $data['amsam_8'] = $this->input->post('amsam_8');
	  $data['amsam_9'] = $this->input->post('amsam_9');
	  $data['amsam_10'] = $this->input->post('amsam_10');
	  $data['amsam_11'] = $this->input->post('amsam_11');
	  $data['amsam_12'] = $this->input->post('amsam_12');
	  $data['member_id'] = $this->input->post('id');
	  
	    @$hr_data = $this->db->where('member_id',$insert_id)->get('member_horoscope')->result_array();
	    if(@$hr_data) {
	        $res = $this->db->where('member_id',$insert_id)->update('member_horoscope',$data);
	    } else {
	        $res = $this->db->insert('member_horoscope',$data);   
	    }
	    
    
    if($res) {
        $ress['result'] = 'Success';
    } else {
        $ress['result'] = 'Failed';
    }
    
	    echo json_encode($ress);
}

public function horoscope_details()
{
    $userid = $this->input->post('id');
    
    $result = $this->db->where('member_id',$userid)->get('member_horoscope')->result_array();
    
    if($result) {
        foreach($result as $r) {
            @$rasi_1 = explode('||',$r['rasi_1']);
            
            if($rasi_1) {
                $rcount1 = count($rasi_1);
                for($i=0;$i<$rcount1;$i++) {
                    $res1['result'] = 'Success';
                    $res1['name'] = $rasi_1[$i];
                    
                    $ress1[] = $res1;
                }
            } else {
                $res1['result'] = 'Failed';
                $res1['name'] = '';
                    
                $ress1[] = $res1;
            }
            @$rasi_2 = explode('||',$r['rasi_2']);
            
            if($rasi_2) {
                $rcount2 = count($rasi_2);
                for($i=0;$i<$rcount2;$i++) {
                    $res2['result'] = 'Success';
                    $res2['name'] = $rasi_2[$i];
                    
                    $ress2[] = $res2;
                }
            } else {
                $res2['result'] = 'Failed';
                $res2['name'] = '';
                    
                $ress2[] = $res2;
            }
            
            @$rasi_3 = explode('||',$r['rasi_3']);
            
            if($rasi_3) {
                $rcount3 = count($rasi_3);
                for($i=0;$i<$rcount3;$i++) {
                    $res3['result'] = 'Success';
                    $res3['name'] = $rasi_3[$i];
                    
                    $ress3[] = $res3;
                }
            } else {
                $res3['result'] = 'Failed';
                $res3['name'] = '';
                    
                $ress3[] = $res3;
            }
            
            @$rasi_4 = explode('||',$r['rasi_4']);
            
            if($rasi_4) {
                $rcount4 = count($rasi_4);
                for($i=0;$i<$rcount4;$i++) {
                    $res4['result'] = 'Success';
                    $res4['name'] = $rasi_4[$i];
                    
                    $ress4[] = $res4;
                }
            } else {
                $res4['result'] = 'Failed';
                $res4['name'] = '';
                    
                $ress4[] = $res4;
            }
            
            @$rasi_5 = explode('||',$r['rasi_5']);
            
            if($rasi_5) {
                $rcount5 = count($rasi_5);
                for($i=0;$i<$rcount5;$i++) {
                    $res5['result'] = 'Success';
                    $res5['name'] = $rasi_5[$i];
                    
                    $ress5[] = $res5;
                }
            } else {
                $res5['result'] = 'Failed';
                $res5['name'] = '';
                    
                $ress5[] = $res5;
            }
            
            @$rasi_6 = explode('||',$r['rasi_6']);
            
            if($rasi_6) {
                $rcount6 = count($rasi_6);
                for($i=0;$i<$rcount6;$i++) {
                    $res6['result'] = 'Success';
                    $res6['name'] = $rasi_6[$i];
                    
                    $ress6[] = $res6;
                }
            } else {
                $res6['result'] = 'Failed';
                $res6['name'] = '';
                    
                $ress6[] = $res6;
            }
            
            @$rasi_7 = explode('||',$r['rasi_7']);
            
            if($rasi_7) {
                $rcount7 = count($rasi_7);
                for($i=0;$i<$rcount7;$i++) {
                    $res7['result'] = 'Success';
                    $res7['name'] = $rasi_7[$i];
                    
                    $ress7[] = $res7;
                }
            } else {
                $res7['result'] = 'Failed';
                $res7['name'] = '';
                    
                $ress7[] = $res7;
            }
            
            @$rasi_8 = explode('||',$r['rasi_8']);
            
            if($rasi_8) {
                $rcount8 = count($rasi_8);
                for($i=0;$i<$rcount8;$i++) {
                    $res8['result'] = 'Success';
                    $res8['name'] = $rasi_8[$i];
                    
                    $ress8[] = $res8;
                }
            } else {
                $res8['result'] = 'Failed';
                $res8['name'] = '';
                    
                $ress8[] = $res8;
            }
            
            @$rasi_9 = explode('||',$r['rasi_9']);
            
            if($rasi_9) {
                $rcount9 = count($rasi_9);
                for($i=0;$i<$rcount9;$i++) {
                    $res9['result'] = 'Success';
                    $res9['name'] = $rasi_9[$i];
                    
                    $ress9[] = $res9;
                }
            } else {
                $res9['result'] = 'Failed';
                $res9['name'] = '';
                    
                $ress9[] = $res9;
            }
            
            @$rasi_10 = explode('||',$r['rasi_10']);
            
            if($rasi_10) {
                $rcount10 = count($rasi_10);
                for($i=0;$i<$rcount10;$i++) {
                    $res10['result'] = 'Success';
                    $res10['name'] = $rasi_10[$i];
                    
                    $ress10[] = $res10;
                }
            } else {
                $res10['result'] = 'Failed';
                $res10['name'] = '';
                    
                $ress10[] = $res10;
            }
            
            @$rasi_11 = explode('||',$r['rasi_11']);
            
            if($rasi_11) {
                $rcount11 = count($rasi_11);
                for($i=0;$i<$rcount11;$i++) {
                    $res11['result'] = 'Success';
                    $res11['name'] = $rasi_11[$i];
                    
                    $ress11[] = $res11;
                }
            } else {
                $res11['result'] = 'Failed';
                $res11['name'] = '';
                    
                $ress11[] = $res11;
            }
            
            @$rasi_12 = explode('||',$r['rasi_12']);
            
            if($rasi_12) {
                $rcount12 = count($rasi_12);
                for($i=0;$i<$rcount12;$i++) {
                    $res12['result'] = 'Success';
                    $res12['name'] = $rasi_12[$i];
                    
                    $ress12[] = $res12;
                }
            } else {
                $res12['result'] = 'Failed';
                $res12['name'] = '';
                    
                $ress12[] = $res12;
            }
            
            @$amsam_1 = explode('||',$r['amsam_1']);
            
            if($amsam_1) {
                $acount1 = count($amsam_1);
                for($i=0;$i<$acount1;$i++) {
                    $ams1['result'] = 'Success';
                    $ams1['name'] = $amsam_1[$i];
                    
                    $amss1[] = $ams1;
                }
            } else {
                $ams1['result'] = 'Failed';
                $ams1['name'] = '';
                    
                $amss1[] = $ams1;
            }
            
            @$amsam_2 = explode('||',$r['amsam_2']);
            
            if($amsam_2) {
                $acount2 = count($amsam_2);
                for($i=0;$i<$acount2;$i++) {
                    $ams2['result'] = 'Success';
                    $ams2['name'] = $amsam_2[$i];
                    
                    $amss2[] = $ams2;
                }
            } else {
                $ams2['result'] = 'Failed';
                $ams2['name'] = '';
                    
                $amss2[] = $ams2;
            }
            @$amsam_3 = explode('||',$r['amsam_3']);
            
            if($amsam_3) {
                $acount3 = count($amsam_3);
                for($i=0;$i<$acount3;$i++) {
                    $ams3['result'] = 'Success';
                    $ams3['name'] = $amsam_3[$i];
                    
                    $amss3[] = $ams3;
                }
            } else {
                $ams3['result'] = 'Failed';
                $ams3['name'] = '';
                    
                $amss3[] = $ams3;
            }
            @$amsam_4 = explode('||',$r['amsam_4']);
            
            if($amsam_4) {
                $acount4 = count($amsam_4);
                for($i=0;$i<$acount4;$i++) {
                    $ams4['result'] = 'Success';
                    $ams4['name'] = $amsam_4[$i];
                    
                    $amss4[] = $ams4;
                }
            } else {
                $ams4['result'] = 'Failed';
                $ams4['name'] = '';
                    
                $amss4[] = $ams4;
            }
            
            @$amsam_5 = explode('||',$r['amsam_5']);
            
            if($amsam_5) {
                $acount5 = count($amsam_5);
                for($i=0;$i<$acount5;$i++) {
                    $ams5['result'] = 'Success';
                    $ams5['name'] = $amsam_5[$i];
                    
                    $amss5[] = $ams5;
                }
            } else {
                $ams5['result'] = 'Failed';
                $ams5['name'] = '';
                    
                $amss5[] = $ams5;
            }
            
            @$amsam_6 = explode('||',$r['amsam_6']);
            
            if($amsam_6) {
                $acount6 = count($amsam_6);
                for($i=0;$i<$acount6;$i++) {
                    $ams6['result'] = 'Success';
                    $ams6['name'] = $amsam_6[$i];
                    
                    $amss6[] = $ams6;
                }
            } else {
                $ams6['result'] = 'Failed';
                $ams6['name'] = '';
                    
                $amss6[] = $ams6;
            }
            
            @$amsam_7 = explode('||',$r['amsam_7']);
            
            if($amsam_7) {
                $acount7 = count($amsam_7);
                for($i=0;$i<$acount7;$i++) {
                    $ams7['result'] = 'Success';
                    $ams7['name'] = $amsam_7[$i];
                    
                    $amss7[] = $ams7;
                }
            } else {
                $ams7['result'] = 'Failed';
                $ams7['name'] = '';
                    
                $amss7[] = $ams7;
            }
            
            @$amsam_8 = explode('||',$r['amsam_8']);
            
            if($amsam_8) {
                $acount8 = count($amsam_8);
                for($i=0;$i<$acount8;$i++) {
                    $ams8['result'] = 'Success';
                    $ams8['name'] = $amsam_8[$i];
                    
                    $amss8[] = $ams8;
                }
            } else {
                $ams8['result'] = 'Failed';
                $ams8['name'] = '';
                    
                $amss8[] = $ams8;
            }
            
            @$amsam_9 = explode('||',$r['amsam_9']);
            
            if($amsam_9) {
                $acount9 = count($amsam_9);
                for($i=0;$i<$acount9;$i++) {
                    $ams9['result'] = 'Success';
                    $ams9['name'] = $amsam_9[$i];
                    
                    $amss9[] = $ams9;
                }
            } else {
                $ams9['result'] = 'Failed';
                $ams9['name'] = '';
                    
                $amss9[] = $ams9;
            }
            
            @$amsam_10 = explode('||',$r['amsam_10']);
            
            if($amsam_10) {
                $acount10 = count($amsam_10);
                for($i=0;$i<$acount10;$i++) {
                    $ams10['result'] = 'Success';
                    $ams10['name'] = $amsam_10[$i];
                    
                    $amss10[] = $ams10;
                }
            } else {
                $ams10['result'] = 'Failed';
                $ams10['name'] = '';
                    
                $amss10[] = $ams10;
            }
            
            @$amsam_11 = explode('||',$r['amsam_11']);
            
            if($amsam_11) {
                $acount11 = count($amsam_11);
                for($i=0;$i<$acount11;$i++) {
                    $ams11['result'] = 'Success';
                    $ams11['name'] = $amsam_11[$i];
                    
                    $amss11[] = $ams11;
                }
            } else {
                $ams11['result'] = 'Failed';
                $ams11['name'] = '';
                    
                $amss11[] = $ams11;
            }
            
            @$amsam_12 = explode('||',$r['amsam_12']);
            
            if($amsam_12) {
                $acount12 = count($amsam_12);
                for($i=0;$i<$acount12;$i++) {
                    $ams12['result'] = 'Success';
                    $ams12['name'] = $amsam_12[$i];
                    
                    $amss12[] = $ams12;
                }
            } else {
                $ams12['result'] = 'Failed';
                $ams12['name'] = '';
                    
                $amss12[] = $ams12;
            }
            
            $data['rasi_1'] = $ress1;
            $data['rasi_2'] = $ress2;
            $data['rasi_3'] = $ress3;
            $data['rasi_4'] = $ress4;
            $data['rasi_5'] = $ress5;
            $data['rasi_6'] = $ress6;
            $data['rasi_7'] = $ress7;
            $data['rasi_8'] = $ress8;
            $data['rasi_9'] = $ress9;
            $data['rasi_10'] = $ress10;
            $data['rasi_11'] = $ress11;
            $data['rasi_12'] = $ress12;
            $data['amsam_1'] = $amss1;
            $data['amsam_2'] = $amss2;
            $data['amsam_3'] = $amss3;
            $data['amsam_4'] = $amss4;
            $data['amsam_5'] = $amss5;
            $data['amsam_6'] = $amss6;
            $data['amsam_7'] = $amss7;
            $data['amsam_8'] = $amss8;
            $data['amsam_9'] = $amss9;
            $data['amsam_10'] = $amss10;
            $data['amsam_11'] = $amss11;
            $data['amsam_12'] = $amss12;
        }
    } else {
            $res1['result'] = 'Failed';
            $res1['name'] = '';
            $ress1[] = $res1;
            $res2['result'] = 'Failed';
            $res2['name'] = '';
            $ress2[] = $res2;
            $res3['result'] = 'Failed';
            $res3['name'] = '';
            $ress3[] = $res3;
            $res4['result'] = 'Failed';
            $res4['name'] = '';
            $ress4[] = $res4;
            $res5['result'] = 'Failed';
            $res5['name'] = '';
            $ress5[] = $res5;
            $res6['result'] = 'Failed';
            $res6['name'] = '';
            $ress6[] = $res6;
            $res7['result'] = 'Failed';
            $res7['name'] = '';
            $ress7[] = $res7;
            $res8['result'] = 'Failed';
            $res8['name'] = '';
            $ress8[] = $res8;
            $res9['result'] = 'Failed';
            $res9['name'] = '';
            $ress9[] = $res9;
            $res10['result'] = 'Failed';
            $res10['name'] = '';
            $ress10[] = $res10;
            $res11['result'] = 'Failed';
            $res11['name'] = '';
            $ress11[] = $res11;
            $res12['result'] = 'Failed';
            $res12['name'] = '';
            $ress12[] = $res12;
            $ams1['result'] = 'Failed';
            $ams1['name'] = '';
            $amss1[] = $ams1;
            $ams2['result'] = 'Failed';
            $ams2['name'] = '';
            $amss2[] = $ams2;
            $ams3['result'] = 'Failed';
            $ams3['name'] = '';
            $amss3[] = $ams3;
            $ams4['result'] = 'Failed';
            $ams4['name'] = '';
            $amss4[] = $ams4;
            $ams5['result'] = 'Failed';
            $ams5['name'] = '';
            $amss5[] = $ams5;
            $ams6['result'] = 'Failed';
            $ams6['name'] = '';
            $amss6[] = $ams6;
            $ams7['result'] = 'Failed';
            $ams7['name'] = '';
            $amss7[] = $ams7;
            $ams8['result'] = 'Failed';
            $ams8['name'] = '';
            $amss8[] = $ams8;
            $ams9['result'] = 'Failed';
            $ams9['name'] = '';
            $amss9[] = $ams9;
            $ams10['result'] = 'Failed';
            $ams10['name'] = '';
            $amss10[] = $ams10;
            $ams11['result'] = 'Failed';
            $ams11['name'] = '';
            $amss11[] = $ams11;
            $ams12['result'] = 'Failed';
            $ams12['name'] = '';
            $amss12[] = $ams12;
            $data['rasi_1'] = $ress1;
            $data['rasi_2'] = $ress2;
            $data['rasi_3'] = $ress3;
            $data['rasi_4'] = $ress4;
            $data['rasi_5'] = $ress5;
            $data['rasi_6'] = $ress6;
            $data['rasi_7'] = $ress7;
            $data['rasi_8'] = $ress8;
            $data['rasi_9'] = $ress9;
            $data['rasi_10'] = $ress10;
            $data['rasi_11'] = $ress11;
            $data['rasi_12'] = $ress12;
            $data['amsam_1'] = $amss1;
            $data['amsam_2'] = $amss2;
            $data['amsam_3'] = $amss3;
            $data['amsam_4'] = $amss4;
            $data['amsam_5'] = $amss5;
            $data['amsam_6'] = $amss6;
            $data['amsam_7'] = $amss7;
            $data['amsam_8'] = $amss8;
            $data['amsam_9'] = $amss9;
            $data['amsam_10'] = $amss10;
            $data['amsam_11'] = $amss11;
            $data['amsam_12'] = $amss12;
    }
    
    echo json_encode($data);
}

public function print_members()
{
    $id = 2;
    $data['result'] = $this->db->where('id',$id)->get('free_user')->result_array();
     $filename = $id.'.pdf';
 	 $html = $this->load->view('print_view',$data,true);
 	 $mpdf = new \Mpdf\Mpdf();
      $mpdf->autoScriptToLang = true;
    $mpdf->baseScript = 1;
    $mpdf->autoVietnamese = true;
    $mpdf->autoArabic = true;

    $mpdf->autoLangToFont = true;

    $mpdf->WriteHTML($html);
    $mpdf->Output();
}

public function print_member($id)
	{
	    
 	     $userid = $this->db->where('id',$id)->get('free_user')->row()->mid;
 	     
 	    //var_dump($id);
         $data['result'] = $this->db->where('id',$id)->get('free_user')->result_array();
         //var_dump($data['result']);
	     //exit();
         $filename = $userid.'.pdf';
 	     $html = $this->load->view('print_view',$data,true);
	

        $mpdf = new \Mpdf\Mpdf();
      $mpdf->autoScriptToLang = true;
    $mpdf->baseScript = 1;
    $mpdf->autoVietnamese = true;
    $mpdf->autoArabic = true;

    $mpdf->autoLangToFont = true;

    $mpdf->WriteHTML($html);

   // $mpdf->Output('myoutput.pdf');
   // $mpdf->Output();
   $mpdf->Output("./pdf/".$filename, "F");
      return $filename;

	}
	
public function verify()
{
    $mobile   = $_POST['mobileno'];
    $emailid  = $_POST['emailid'];
    $code   = rand(1000,9999);
    
  $result  = $this->send_sms1($mobile,$code);
  $results = $this->send_mail($emailid,$code);
  
  
  if($results)
  {
      
      $res['result'] = 'Success';
      $res['otp']    = $code;
  }
  else
  {
      $res['result'] = 'Failed';
      $res['otp']    = '';
  }
  
  echo json_encode($res);
}

public function forgot_password()
{
    $emailid   = $_POST['email'];
    
    @$datas  = $this->db->where('emailid',$emailid)->get('free_user')->result_array();
    if(@$datas)
    {
   
        $code   = rand(1000,9999);
        $results = $this->mail_otp($emailid,$code);
  
  
        if($results)
        {
            $res['result'] = 'Success';
            $res['otp']    =  $code;
        }
        else
        {
            $res['result'] = 'Failed';
            $res['otp']    = '';
        }
    }
    else
    {
        $res['result'] = 'Invalid Mail';
        $res['otp']    = '';
    }
  
    echo json_encode($res);
}

public function update_password()
{
    $emailid = $_POST['email'];
    $data['password'] = $_POST['password'];
    $data['confirm_password'] = $_POST['confirm_password'];
    
    $getid=$this->db->where('emailid',$emailid)->get('free_user')->row()->id;

    $res = $this->db->where('emailid',$emailid)->where('id',$getid)->update('free_user',$data);
    
    if($res) {
        $datas['result'] = 'Success';
    } else {
        $datas['result'] = 'Failed';
    }
    
    echo json_encode($datas);
}

public function otp_verify()
{
    $userid   = $_POST['userid'];
    $mobileno = $_POST['mobileno'];
    $emailid  = $_POST['emailid'];
    $otp      = $_POST['otp'];
    
    $result = $this->db->where('mobileno',$mobileno)->where('securitycode',$otp)->get('sendsms')->result_array();
    
    if($result)
    {
        $this->db->where('userid',$userid)->update('free_user',array('mobile_verification_status'=>2));
        $res['result'] = 'Verified';
    }
    else
    {
        $res['result'] = 'Failed';
    }
    
    echo json_encode($res);
}



public function mail_otp($emailid,$code)
{
    $message='<div style="background:#F6F6F6; font-family:Verdana, Arial, Helvetica, sans-serif; font-size:12px; margin:0; padding:0;">
			  <table cellspacing="0" cellpadding="0" border="0" height="100%" width="100%">
				<tr>
				  <td align="center" valign="top" style="padding:20px 0 20px 0">
					<table bgcolor="FFFFFF" cellspacing="0" cellpadding="10" border="0" width="650" style="border:1px solid 20262F;">
					  <tr>
						<td valign="top" align="center" style="background-color:#e2e6e6;">
						  <a href="http://srisubamangalyammatrimony.com"><img  src="http://srisubamangalyammatrimony.com/assets/images/logo/logo.png" style="width: 25%;"></a></td>
						</tr>

						<tr>
						  <td valign="top" align="left">
						  <p></p>
							<p align="center"><b style="font-size:18px;"></b> </p>
							<p align="left" style="margin-left:120px;"><b>Otp Code : '.$code.'</b></p>                   
							  <br>
							</td>
						  </tr>
						</table >
						<table bgcolor="FFFFFF" cellspacing="0" cellpadding="10" border="0" width="650" style="border:1px solid #ccc;color:#FFFFF;">
						  <tr>
							<td bgcolor="#404040" align="left" style="background:#404040;text-align:left;color:#FFFFF;"><p style="font-size:12px; margin:0;"><span style="color: #fff;"><strong>Regards : <a href="http://srisubamangalyammatrimony.com" style="color:white;text-decoration:none;">Sri Subamangalyam Matrimony</a> </strong></span></p></td>
							<td bgcolor="#7eb347" align="right" style="background:#404040;text-align:right;color:#fff;font-size:12px;font-weight:bold;">

							  Team Copyright &copy; '.date('Y').' <a href="http://srisubamangalyammatrimony.com" style="color:white;text-decoration:none;">Sri Subamangalyam Matrimony</a>
							</td>
						  </tr>
						</table>
					  </td>
					</tr>
				  </table>
				</div>';
			$this->load->library('email');
	        $config['protocol'] = 'smtp';
	        $config['smtp_host'] = 'srisubamangalyammatrimony.com';
	        $config['smtp_user'] = 'info@srisubamangalyammatrimony.com';
	        $config['smtp_pass'] = 'info!@#$%^';
	        $config['smtp_port'] = 25;
	        $config['mailtype']='html';
	        $config['charset']='utf-8';
	        $config['mailpath']='/usr/sbin/sendmail';
            $this->email->initialize($config);
			$this->email->set_newline("\r\n");
			$this->email->set_mailtype("html");
			$this->email->from('info@srisubamangalyammatrimony.com','Sri Subamangalyam Matrimony');
			$this->email->to($emailid);
			$this->email->cc('');
			$this->email->bcc('');
			$this->email->subject('Sri Subamangalyam MatriMony : Verify OTP');
			$this->email->message($message);
		 return $this->email->send();
		
			
			
}

public function change_mobileno()
{
    $id             = $this->input->post('id');
    $mobileno       = $this->input->post('mobileno');
    $new_mobileno   = $this->input->post('new_mobileno');
    
    $data = $this->db->where('mobileno',$new_mobileno)->get('free_user')->result_array();
    
    $count = count($data); 
    if($count > 0) {
        $res['result'] = 'Already Exit';
        
    } else {
        $datas = $this->db->where('id',$id)->update('free_user',array('mobileno'=>$new_mobileno));
        $res['result'] = 'Success';
    }
    
    echo json_encode($res);
}



public function send_sms1($mobile,$code)
{
    
    $msg = 'OtpCode:'.$code.'';
    $url ="http://smsapi.efone.in/sms/1/text/query?username=indianmatrimony_cbe@efone.in&password=H9dt6k1pb&to=".'91'.$mobile."&text=".$msg."";
  
    
$curl = curl_init();

curl_setopt_array($curl, array(
CURLOPT_URL => $url,
CURLOPT_RETURNTRANSFER => true,
CURLOPT_ENCODING => "",
CURLOPT_MAXREDIRS => 10,
CURLOPT_TIMEOUT => 30,
CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
CURLOPT_CUSTOMREQUEST => "POST",
));
curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
$response = curl_exec($curl);
$err = curl_error($curl);

curl_close($curl);

if ($err) {
return "cURL Error #:" . $err;
} else {
    $data= array('date' =>date('Y-m-d'),
		    'time' =>date("H:i:s"),		    
		    'mobileno'=>$mobile,		    
		    'securitycode'=>$code,		
		    );
		    $this->db->insert('sendsms',$data);
return true;
}



}

public function send_otp()
{
    $mobile = $this->input->post('mobileno');
    $code = rand(1000,9999);
   $res = $this->send_sms($mobile,$code);
   if($res) {
       $ress['result'] = 'Success';
   } else {
       $ress['result'] = 'Failed';
   } 
   
   echo json_encode($ress);
}
public function send_sms($mobile,$code)
{
	 $mobileno = str_replace(' ', '', $mobile);
    
  $mes='Welcome To Sri Subamangalyam Matrimony, Your Security Code- '.$code;
   

//Your authentication key
    $authKey ="19059ARktWPLlgeE611dff01";

//Multiple mobiles numbers separated by comma
    $mobileNumber ="$mobileno";
//Sender ID,While using route4 sender id should be 6 characters long.
    $senderId ="SUBMAT";
 
//Your message to send, Add URL encoding here.
  $message = urlencode("$mes");
   
//Define route 
    $route ="4";
	
//Define country 
    $country ="+91";	
	
	//Define templateID 
$templateID = "1707162964618481403";

//Prepare you post parameters
    $postData = array(
       
      'authkey' =>$authKey,
      'mobiles' =>$mobileNumber,
      'message' =>$message,
      'sender' =>$senderId,
      'route' =>$route,
      'country'=>$country,
      'DLT_TE_ID'=>$templateID
      
      );
//API URL
$url="http://sms.maximaa.biz/api/sendhttp.php";

// init the resource
$ch = curl_init();
curl_setopt_array($ch, array(
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $postData
    //,CURLOPT_FOLLOWLOCATION => true
));


//Ignore SSL certificate verification
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);

// add priciple entity id (PE_ID) to header
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'PE_ID: 1701162920335902336',
));
	//get response
		$output = curl_exec($ch);

		//print_r($output);
	//Print error if any
		if(curl_errno($ch))
		{
			$messages="No";
			echo json_encode($messages);
		}else{
		//	$data= array('date' =>date('Y-m-d'),
		 //   'time' =>date("H:i:s"),		    
		 //   'mobileno'=>$mobileno,		    
		 //   'securitycode'=>$code,		
		 //   );
		   // $this->db->insert('sendsms',$data);
		}
		return true;
	}
	
	public function send_sms_otp($mobile,$code)
{
		$mobileno = str_replace(' ', '', $mobile);
		$mes='Welcome To Sri Subamangalyam Matrimony, Your Security Code- '.$code;
	//Your authentication key
		$authKey = "10636AQKc7c2YFiv5c39532a";
	//Multiple mobiles numbers separated by comma
		$mobileNumber = $mobileno;
	//Sender ID,While using route4 sender id should be 6 characters long.
		$senderId = "INDMAT";
	//Your message to send, Add URL encoding here.
		$message = urlencode($mes);
	//Define route 
		$route = 4;
	//Prepare you post parameters
		$postData = array(
		   'authkey' => $authKey,
		   'mobiles' => $mobileNumber,
		   'message' => $message,
		   'sender'  => $senderId,
		   'route'   => $route );
	//API URL
		$url="http://sms.maximaa.biz/api/sendhttp.php";
	// init the resource
		$ch = curl_init();
		curl_setopt_array($ch, array(
		   CURLOPT_URL => $url,
		   CURLOPT_RETURNTRANSFER => true,
		   CURLOPT_POST => true,
		   CURLOPT_POSTFIELDS => $postData
	   //,CURLOPT_FOLLOWLOCATION => true
	   ));
	//Ignore SSL certificate verification
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
	//get response
		$output = curl_exec($ch);
	//Print error if any
		if(curl_errno($ch))
		{
			$messages="No";
			echo json_encode($messages);
		}else{
			$data= array('date' =>date('Y-m-d'),
		    'time' =>date("H:i:s"),		    
		    'mobileno'=>$mobileno,		    
		    'securitycode'=>$code,		
		    );
		    $this->db->insert('sendsms',$data);
		}
		return true;
	}


public function send_mail($emailid,$code)
{
    $message='<div style="background:#F6F6F6; font-family:Verdana, Arial, Helvetica, sans-serif; font-size:12px; margin:0; padding:0;">
			  <table cellspacing="0" cellpadding="0" border="0" height="100%" width="100%">
				<tr>
				  <td align="center" valign="top" style="padding:20px 0 20px 0">
					<table bgcolor="FFFFFF" cellspacing="0" cellpadding="10" border="0" width="650" style="border:1px solid 20262F;">
					  <tr>
						<td valign="top" align="center" style="background-color:#e2e6e6;">
						  <a href="http://indianmatrimony.co"><img  src="http://indianmatrimony.co/assets/sales/images/logo.png" style="width: 25%;"></a></td>
						</tr>

						<tr>
						  <td valign="top" align="left">
						  <p></p>
							<p align="center"><b style="font-size:18px;"></b> </p>
							<p align="left" style="margin-left:120px;"><b>Otp Code : '.$code.'</b></p>                   
							  <br>
							</td>
						  </tr>
						</table >
						<table bgcolor="FFFFFF" cellspacing="0" cellpadding="10" border="0" width="650" style="border:1px solid #ccc;color:#FFFFF;">
						  <tr>
							<td bgcolor="#404040" align="left" style="background:#404040;text-align:left;color:#FFFFF;"><p style="font-size:12px; margin:0;"><span style="color: #fff;"><strong>Regards : <a href="http://indianmatrimony.co" style="color:white;text-decoration:none;">Indian MatriMony</a> </strong></span></p></td>
							<td bgcolor="#7eb347" align="right" style="background:#404040;text-align:right;color:#fff;font-size:12px;font-weight:bold;">

							  Team Copyright &copy; '.date('Y').' <a href="http://indianmatrimony.co" style="color:white;text-decoration:none;">Indian Matrimony</a>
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
	        $config['smtp_pass'] = 'info!@#$%^';
	        $config['smtp_port'] = 25;
	        $config['mailtype']='html';
	        $config['charset']='utf-8';
	        $config['mailpath']='/usr/sbin/sendmail';
            $this->email->initialize($config);
			$this->email->set_newline("\r\n");
			$this->email->set_mailtype("html");
			$this->email->from('info@indianmatrimony.co','Indian Matrimony');
			$this->email->to($emailid);
			$this->email->cc('');
			$this->email->bcc('');
			$this->email->subject('Indian MatriMony : Verify OTP');
			$this->email->message($message);
		 return $this->email->send();
		
			
			
}

public function accept_data()
{
    $userid     = $this->input->post('id');
    $partnerid  = $this->input->post('partnerid');
    
    @$interest_status = $this->db->where('userid',$userid)->where('partnerid',$partnerid)->get('interest_list')->row()->interest_status;
    if($interest_status) {
        if($interest_status == 1) {
            $res['interest_status'] = 'Waiting';
        } else if($interest_status == 0) {
            $res['interest_status'] = 'Rejected';
        }  else {
            $res['interest_status'] = 'Accepted';
        }
        
    } else {
        $res['interest_status'] = 'No';
    }
    
    @$datas = $this->db->where('userid',$userid)->where('partnerid',$partnerid)->get('shortlist_detail')->num_rows();
  //  echo $this->db->last_query(); exit;
    
    if($datas > 0) {
         $shs['shortlist_status'] = 'Yes';
    } else {
         $shs['shortlist_status'] = 'No';
    }
    
    $ress['interest'] = $res;
    $ress['shortlist'] = $shs;
    
    echo json_encode($ress);
    
}

public function age()
{
    $dob = date_create('1990-10-18');
    echo $age = date_diff($dob, date_create('today'))->y;
    exit;
}


public function profile()
{
    //print_r($this->input->post('id'));
    $id = $this->input->post('id');
    
    $filename = $this->print_member($id);
    $url = 'https://srisubamangalyammatrimony.com/pdf/';
    $result = $this->db->where('id',$id)->get('free_user')->result_array();
    
    if($result) 
    {
       foreach($result as $data) {
    
         $dob      = date('Y-m-d',strtotime($data['date_of_birth']));
	     $age      = (date('Y') - date('Y',strtotime($dob)));
         //$age = date_diff($dob, date_create('today'))->y;
	   
	     @$image  = $this->db->where('status',1)->where('userid',$data['id'])->get('profile_images')->row()->image_name;
	     if($image){
	         $profile_image = "https://srisubamangalyammatrimony.com/uploads/$image";
	     } else {
	         $profile_image = '';
	     }
	     
	     @$jathagam  = $this->db->where('userid',$data['id'])->get('jathagam_images')->row()->image_name;
	     if($jathagam){
	         $jathagam_image = "https://srisubamangalyammatrimony.com/uploads/".$jathagam;
	     } else {
	         $jathagam_image = '';
	     }


      @$caste = $this->db->where('id',$data['caste'])->get('caste')->row()->caste;
      @$subcaste = $this->db->where('id',$data['subcaste'])->get('subcaste')->row()->subcaste;
      @$raasi = $this->db->where('id',$data['raasi'])->get('raasi')->row()->name;
      @$star = $this->db->where('id',$data['star'])->get('star')->row()->name;
      @$country = $this->db->where('countryid',$data['country'])->get('country')->row()->country;
      @$work_country = $this->db->where('countryid',$data['work_location'])->get('country')->row()->country;
      @$work_state = $this->db->where('id',$data['work_state'])->get('state')->row()->statename;
      @$state = $this->db->where('id',$data['state'])->get('state')->row()->statename;
      @$city = $this->db->where('id',$data['city'])->get('city')->row()->city;
      @$work_city = $this->db->where('id',$data['work_city'])->get('city')->row()->city;
      //$dosham = $this->db->where('id',$data['dhosam_type'])->get('dosham')->row()->dosham;
      $onbehalf = $this->db->where('id',$data['onbehalf'])->get('onbehalf')->row()->onbehalf;
      @$father_gothram = $this->db->where('id',$data['father_gothram'])->get('gotharam')->row()->gotharam;
      @$mother_caste = $this->db->where('id',$data['mother_caste'])->get('caste')->row()->caste;
      @$mother_gothram = $this->db->where('id',$data['mother_gothram'])->get('gotharam')->row()->gotharam;
      @$mother_subcaste = $this->db->where('id',$data['mother_subcaste'])->get('subcaste')->row()->subcaste;
       if(is_numeric($data['expectation'])==1){
      $expectation2 = array();
      $expectation1 = explode('||',@$data['expectation']);
      @$exp_count = count($expectation1);
      if($exp_count > 0) {
          for($k=0;$k<$exp_count;$k++) {
            @$expectation[] = $this->db->where('id',$expectation1[$k])->get('expectation')->row()->name;
          }
      }
      $exp = implode(',',$expectation);
       }else{
           $exp=$data['expectation'];
       }
      $assets2 = array();
      $assets1 = explode('||',@$data['assets']);
      
      $assets = implode(',',$assets1);   
    //   $dhosam = $this->db->where('id',$dhosam_type[$i])->get('dosham')->row()->dosham;
        @$dhosam = $this->db->where('id',$data['dhosam_type'])->get('dosham')->row()->dosham;
        $onbehalfs['id'] = $data['onbehalf'];
        $onbehalfs['onbehalf'] = $onbehalf;
        $work_locations['id']   = $data['work_location'];
        $work_locations['country'] = $work_country;
        $work_states['id'] = $data['work_state'];
        $work_states['state'] = $work_state;
        $work_citys['id'] = $data['work_city'];
        $work_citys['city'] = $work_city;
        $castes['id'] = $data['caste'];
        $castes['caste'] = $caste;
        $subcastes['id'] = $data['subcaste'];
        $subcastes['subcaste'] = $subcaste;
        $father_gothrams['id'] = $data['father_gothram'];
        $father_gothrams['father_gothram'] = $father_gothram;
        $mother_castes['id'] = $data['mother_caste'];
        $mother_castes['caste'] = $mother_caste;
        $mother_subcastes['id'] = $data['mother_subcaste'];
        $mother_subcastes['subcaste'] = $mother_subcaste;
        $mother_gothrams['id'] = $data['mother_gothram'];
        $mother_gothrams['father_gothram'] = $mother_gothram;
        $countrys['id']   = $data['country'];
        $countrys['country'] = $country;
        $states['id'] = $data['state'];
        $states['state'] = $state;
        $citys['id'] = $data['city'];
        $citys['city'] = $city;
        $raasis['id']   = $data['raasi'];
        $raasis['raasi'] = $raasi;
        $stars['id'] = $data['star'];
        $stars['star'] = $star;
        $dhosams['id'] = $data['dhosam_type'];
        $dhosams['city'] = $dhosam;
        if($data['plan_validity'] != '') {
            if($data['plan_validity'] == '0000-00-00') {
                $plan_validity  = ''; 
            } else{
                $plan_validity  = date('d-m-Y',strtotime($data['plan_validity']));
            }
        } else {
            $plan_validity  = '';
        }
       
       $res['result']                     = 'Success';
       $res['id']                         = $data['id'];
       $res['reg_date']                   = date('d-m-Y',strtotime($data['date']));
       $res['userid']                     = $data['userid'];
        $res['mid']                     = $data['mid'];
       $res['emailid']                    = $data['emailid'];
       $res['mobileno']                   = $data['mobileno'];
       $res['password']                   = $data['password'];
       $res['confirm_password']           = $data['confirm_password'];
       $res['name']                       = $data['name'];
       $res['gender']                     = $data['gender'];
       $res['birth_time']                 = $data['birth_time'];
       $res['birth_city']                 = $data['birth_city'];
       $res['onbehalf']                   = $onbehalfs;
       $res['date_of_birth']              = $data['date_of_birth'];
       $res['age']                        = $age;
       $res['maritalstatus']              = $data['maritalstatus'];
       $res['no_of_child']                = $data['no_of_child'];
       $res['mobileno2']                  = $data['mobileno2'];
       $res['whatsapp_no']                = $data['whatsapp_no'];
       $res['education']                  = $data['education'];
       $res['education_detail']           = $data['education_detail'];
       $res['employment']                 = $data['employment'];
       $res['occupation']                 = $data['occupation'];
       $res['company_name']               = $data['company_name'];
       $res['currency_value']             = $data['currency_value'];
       $res['work_location']              = $work_locations;
       $res['work_state']                 = $work_states;
       $res['work_city']                  = $work_citys;
       $res['height']                     = $data['height'];
       $res['weight']                     = $data['weight'];
       $res['body_type']                  = $data['body_type'];
       $res['complexion']                 = $data['complexion'];
       $res['disability']                 = $data['disability'];
       $res['father_name']                = $data['father_name'];
       $res['father_status']              = $data['father_status'];
       $res['caste']                      = $castes;
       $res['subcaste']                   = @$subcastes;
       $res['father_gothram']             = @$father_gothrams;
       $res['father_occupation']          = $data['father_occupation'];
       $res['mother_name']                = $data['mother_name'];
       $res['mother_status']              = $data['mother_status'];
       $res['mother_caste']               = $mother_castes;
       $res['mother_subcaste']            = $mother_subcastes;
       $res['mother_occupation']          = $data['mother_occupation'];
       $res['mother_gothram']             = $mother_gothrams;
       $res['no_of_siblings']             = $data['no_of_siblings'];
       $res['no_of_siblings_married']     = $data['no_of_siblings_married'];
       $res['family_origin']              = $data['family_origin'];
       $res['family_type']                = $data['family_type'];
       $res['assets']                     = $assets;
       $res['gold_details']               = $data['gold_details'];
       $res['address']                    = $data['address'];
       $res['country']                    = $countrys;
       $res['state']                      = $states;
       $res['city']                       = $citys;
       $res['village']                    = $data['village'];
       $res['language']                   = $data['language'];
       $res['dasa']                       = $data['dasa'];
       $res['birth_year']                 = $data['birth_year'];
       $res['birth_month']                = $data['birth_month'];
       $res['birth_date']                 = $data['birth_date'];
       $res['raasi']                      = $raasis;
       $res['star']                       = $stars;
       $res['laknam']                     = $data['laknam'];
       $res['dhosam_type']                = $dhosams;
       $res['branch_id']                  = $data['branch_id'];
       $res['branch_name']                = $data['branch_name'];
       $res['branch_address']             = $data['branch_address'];
       $res['branch_contactno']           = $data['branch_contactno'];
       $res['url']                        = $url;
       $res['plan']                       = $data['plan'];
       $res['expectation']                = $exp;
       $res['plan_validity']              = $plan_validity;
       $res['filename']                   = $filename;
       $res['profile_image']              = $profile_image;
       $res['jathagam_image']             = $jathagam_image;
       $res['register_id']                =$data['register_id'];

       $ress['details']                   = $res;
        
       }
       
       @$horoscope = $this->db->where('member_id',$id)->get('member_horoscope')->result_array();
       if($horoscope) {
           foreach($horoscope as $row) {
               
                $rasi_1 = explode('||',$row['rasi_1']);
                $rasi_2 = explode('||',$row['rasi_2']);
                $rasi_3 = explode('||',$row['rasi_3']);
                $rasi_4 = explode('||',$row['rasi_4']);
                $rasi_5 = explode('||',$row['rasi_5']);
                $rasi_6 = explode('||',$row['rasi_6']);
                $rasi_7 = explode('||',$row['rasi_7']);
                $rasi_8 = explode('||',$row['rasi_8']);
                $rasi_9 = explode('||',$row['rasi_9']);
                $rasi_10 = explode('||',$row['rasi_10']);
                $rasi_11 = explode('||',$row['rasi_11']);
                $rasi_12 = explode('||',$row['rasi_12']);
                $amsam_1 = explode('||',$row['amsam_1']);
                $amsam_2 = explode('||',$row['amsam_2']);
                $amsam_3 = explode('||',$row['amsam_3']);
                $amsam_4 = explode('||',$row['amsam_4']);
                $amsam_5 = explode('||',$row['amsam_5']);
                $amsam_6 = explode('||',$row['amsam_6']);
                $amsam_7 = explode('||',$row['amsam_7']);
                $amsam_8 = explode('||',$row['amsam_8']);
                $amsam_9 = explode('||',$row['amsam_9']);
                $amsam_10 = explode('||',$row['amsam_10']);
                $amsam_11 = explode('||',$row['amsam_11']);
                $amsam_12 = explode('||',$row['amsam_12']);
                
                $hor['raasi_1'] = implode(',',$rasi_1);
                $hor['raasi_2'] = implode(',',$rasi_2);
                $hor['raasi_3'] = implode(',',$rasi_3);
                $hor['raasi_4'] = implode(',',$rasi_4);
                $hor['raasi_5'] = implode(',',$rasi_5);
                $hor['raasi_6'] = implode(',',$rasi_6);
                $hor['raasi_7'] = implode(',',$rasi_7);
                $hor['raasi_8'] = implode(',',$rasi_8);
                $hor['raasi_9'] = implode(',',$rasi_9);
                $hor['raasi_10'] = implode(',',$rasi_10);
                $hor['raasi_11'] = implode(',',$rasi_11);
                $hor['raasi_12'] = implode(',',$rasi_12);
                $hor['amsam_1'] = implode(',',$amsam_1);
                $hor['amsam_2'] = implode(',',$amsam_2);
                $hor['amsam_3'] = implode(',',$amsam_3);
                $hor['amsam_4'] = implode(',',$amsam_4);
                $hor['amsam_5'] = implode(',',$amsam_5);
                $hor['amsam_6'] = implode(',',$amsam_6);
                $hor['amsam_7'] = implode(',',$amsam_7);
                $hor['amsam_8'] = implode(',',$amsam_8);
                $hor['amsam_9'] = implode(',',$amsam_9);
                $hor['amsam_10'] = implode(',',$amsam_10);
                $hor['amsam_11'] = implode(',',$amsam_11);
                $hor['amsam_12'] = implode(',',$amsam_12);
                
                $ress['horoscope'] = $hor;
           
           }
       } else {
                $hor['raasi_1'] = '';
                $hor['raasi_2'] = '';
                $hor['raasi_3'] = '';
                $hor['raasi_4'] = '';
                $hor['raasi_5'] = '';
                $hor['raasi_6'] = '';
                $hor['raasi_7'] = '';
                $hor['raasi_8'] = '';
                $hor['raasi_9'] = '';
                $hor['raasi_10'] = '';
                $hor['raasi_11'] = '';
                $hor['raasi_12'] = '';
                $hor['amsam_1'] = '';
                $hor['amsam_2'] = '';
                $hor['amsam_3'] = '';
                $hor['amsam_4'] = '';
                $hor['amsam_5'] = '';
                $hor['amsam_6'] = '';
                $hor['amsam_7'] = '';
                $hor['amsam_8'] = '';
                $hor['amsam_9'] = '';
                $hor['amsam_10'] = '';
                $hor['amsam_11'] = '';
                $hor['amsam_12'] = '';
                
                $ress['horoscope'] = $hor;
       }
    }
    else
    {
        
       $res['result']                     = 'Failed';
       $res['id']                         = '';
       $res['userid']                     = '';
       $res['mid']                        = '';
       $res['emailid']                    = '';
       $res['password']                   = '';
       $res['confirm_password']           = '';
       $res['name']                       = '';
       $res['gender']                     = '';
       $res['birth_time']                 = '';
       $res['birth_city']                 = '';
       $res['onbehalf']                   = '';
       $res['date_of_birth']              = '';
       $res['age']                        = '';
       $res['maritalstatus']              = '';
       $res['no_of_child']                = '';
       $res['mobileno2']                  = '';
       $res['whatsapp_no']                = '';
       $res['education']                  = '';
       $res['education_detail']           = '';
       $res['employment']                 = '';
       $res['occupation']                 = '';
       $res['company_name']               = '';
       $res['currency_value']             = '';
       $res['work_location']              = '';
       $res['work_state']                 = '';
       $res['work_city']                  = '';
       $res['height']                     = '';
       $res['weight']                     = '';
       $res['body_type']                  = '';
       $res['complexion']                 = '';
       $res['disability']                 = '';
       $res['father_name']                = '';
       $res['father_status']              = '';
       $res['caste']                      = '';
       $res['subcaste']                   = '';
       $res['father_gothram']             = '';
       $res['father_occupation']          = '';
       $res['mother_name']                = '';
       $res['mother_status']              = '';
       $res['mother_caste']               = '';
       $res['mother_subcaste']            = '';
       $res['mother_occupation']          = '';
       $res['mother_gothram']             = '';
       $res['no_of_siblings']             = '';
       $res['no_of_siblings_married']     = '';
       $res['family_origin']              = '';
       $res['family_type']                = '';
       $res['assets']                     = '';
       $res['gold_details']               = '';
       $res['address']                    = '';
       $res['country']                    = '';
       $res['state']                      = '';
       $res['city']                       = '';
       $res['village']                    = '';
       $res['language']                   = '';
       $res['dasa']                       = '';
       $res['birth_year']                 = '';
       $res['birth_month']                = '';
       $res['birth_date']                 = '';
       $res['raasi']                      = '';
       $res['star']                       = '';
       $res['laknam']                     = '';
       $res['dhosam_type']                = '';
       $res['branch_id']                  = '';
       $res['branch_name']                = '';
       $res['branch_address']             = '';
       $res['branch_contactno']           = '';
       $res['plan']                       = '';
       $res['plan_validity']              = '';
       $res['expectation']                = '';
       $res['url']                        = '';
       $res['filename']                   = '';
       $res['profile_image']              = '';
       $res['jathagam_image']             = '';
       $res['register_id']                ='';
    }
    echo json_encode($ress);
}

public function profile_others()
{
    $id = $this->input->post('id');
    
    $filename = $this->print_member($id);
    $url = 'https://srisubamangalyammatrimony.com/pdf/';
    $result = $this->db->where('id',$id)->get('free_user')->result_array();
    
    if($result) 
    {
       foreach($result as $data) {
    
         $dob      = date('Y-m-d',strtotime($data['date_of_birth']));
	     $age      = (date('Y') - date('Y',strtotime($dob)));
         //$age = date_diff($dob, date_create('today'))->y;
	   
	     @$image  = $this->db->where('status',1)->where('userid',$data['id'])->get('profile_images')->row()->image_name;
	     if($image){
	         $profile_image = "https://srisubamangalyammatrimony.com/uploads/$image";
	     } else {
	         $profile_image = '';
	     }
	     
	     @$jathagam  = $this->db->where('status',1)->where('userid',$data['id'])->get('jathagam_images')->row()->image_name;
	     if($jathagam){
	         $jathagam_image = "https://srisubamangalyammatrimony.com/uploads/".$jathagam;
	     } else {
	         $jathagam_image = '';
	     }


      @$caste = $this->db->where('id',$data['caste'])->get('caste')->row()->caste;
      @$subcaste = $this->db->where('id',$data['subcaste'])->get('subcaste')->row()->subcaste;
      @$raasi = $this->db->where('id',$data['raasi'])->get('raasi')->row()->name;
      @$star = $this->db->where('id',$data['star'])->get('star')->row()->name;
      @$country = $this->db->where('countryid',$data['country'])->get('country')->row()->country;
      @$work_country = $this->db->where('countryid',$data['work_location'])->get('country')->row()->country;
      @$work_state = $this->db->where('id',$data['work_state'])->get('state')->row()->statename;
      @$state = $this->db->where('id',$data['state'])->get('state')->row()->statename;
      @$city = $this->db->where('id',$data['city'])->get('city')->row()->city;
      @$work_city = $this->db->where('id',$data['work_city'])->get('city')->row()->city;
      //$dosham = $this->db->where('id',$data['dhosam_type'])->get('dosham')->row()->dosham;
      $onbehalf = $this->db->where('id',$data['onbehalf'])->get('onbehalf')->row()->onbehalf;
      @$father_gothram = $this->db->where('id',$data['father_gothram'])->get('gotharam')->row()->gotharam;
      @$mother_caste = $this->db->where('id',$data['mother_caste'])->get('caste')->row()->caste;
      @$mother_gothram = $this->db->where('id',$data['mother_gothram'])->get('gotharam')->row()->gotharam;
      @$mother_subcaste = $this->db->where('id',$data['mother_subcaste'])->get('subcaste')->row()->subcaste;
       if(is_numeric($data['expectation'])==1){
      $expectation2 = array();
      $expectation1 = explode('||',@$data['expectation']);
      @$exp_count = count($expectation1);
      if($exp_count > 0) {
          for($k=0;$k<$exp_count;$k++) {
            @$expectation[] = $this->db->where('id',$expectation1[$k])->get('expectation')->row()->name;
          }
      }
      $exp = implode(',',$expectation);
       }else{
           $exp=$data['expectation'];
       }
      $assets2 = array();
      $assets1 = explode('||',@$data['assets']);
      
      $assets = implode(',',$assets1);   
    //   $dhosam = $this->db->where('id',$dhosam_type[$i])->get('dosham')->row()->dosham;
        @$dhosam = $this->db->where('id',$data['dhosam_type'])->get('dosham')->row()->dosham;
        $onbehalfs['id'] = $data['onbehalf'];
        $onbehalfs['onbehalf'] = $onbehalf;
        $work_locations['id']   = $data['work_location'];
        $work_locations['country'] = $work_country;
        $work_states['id'] = $data['work_state'];
        $work_states['state'] = $work_state;
        $work_citys['id'] = $data['work_city'];
        $work_citys['city'] = $work_city;
        $castes['id'] = $data['caste'];
        $castes['caste'] = $caste;
        $subcastes['id'] = $data['subcaste'];
        $subcastes['subcaste'] = $subcaste;
        $father_gothrams['id'] = $data['father_gothram'];
        $father_gothrams['father_gothram'] = $father_gothram;
        $mother_castes['id'] = $data['mother_caste'];
        $mother_castes['caste'] = $mother_caste;
        $mother_subcastes['id'] = $data['mother_subcaste'];
        $mother_subcastes['subcaste'] = $mother_subcaste;
        $mother_gothrams['id'] = $data['mother_gothram'];
        $mother_gothrams['father_gothram'] = $mother_gothram;
        $countrys['id']   = $data['country'];
        $countrys['country'] = $country;
        $states['id'] = $data['state'];
        $states['state'] = $state;
        $citys['id'] = $data['city'];
        $citys['city'] = $city;
        $raasis['id']   = $data['raasi'];
        $raasis['raasi'] = $raasi;
        $stars['id'] = $data['star'];
        $stars['star'] = $star;
        $dhosams['id'] = $data['dhosam_type'];
        $dhosams['city'] = $dhosam;
        
       
       $res['result']                     = 'Success';
       $res['id']                         = $data['id'];
       $res['reg_date']                   = date('d-m-Y',strtotime($data['date']));
       $res['userid']                     = $data['userid'];
        $res['mid']                     = $data['mid'];
       $res['emailid']                    = $data['emailid'];
       $res['mobileno']                   = $data['mobileno'];
       $res['password']                   = $data['password'];
       $res['confirm_password']           = $data['confirm_password'];
       $res['name']                       = $data['name'];
       $res['gender']                     = $data['gender'];
       $res['birth_time']                 = $data['birth_time'];
       $res['birth_city']                 = $data['birth_city'];
       $res['onbehalf']                   = $onbehalfs;
       $res['date_of_birth']              = $data['date_of_birth'];
       $res['age']                        = $age;
       $res['maritalstatus']              = $data['maritalstatus'];
       $res['no_of_child']                = $data['no_of_child'];
       $res['mobileno2']                  = $data['mobileno2'];
       $res['whatsapp_no']                = $data['whatsapp_no'];
       $res['education']                  = $data['education'];
       $res['education_detail']           = $data['education_detail'];
       $res['employment']                 = $data['employment'];
       $res['occupation']                 = $data['occupation'];
       $res['company_name']               = $data['company_name'];
       $res['currency_value']             = $data['currency_value'];
       $res['work_location']              = $work_locations;
       $res['work_state']                 = $work_states;
       $res['work_city']                  = $work_citys;
       $res['height']                     = $data['height'];
       $res['weight']                     = $data['weight'];
       $res['body_type']                  = $data['body_type'];
       $res['complexion']                 = $data['complexion'];
       $res['disability']                 = $data['disability'];
       $res['father_name']                = $data['father_name'];
       $res['father_status']              = $data['father_status'];
       $res['caste']                      = $castes;
       $res['subcaste']                   = @$subcastes;
       $res['father_gothram']             = @$father_gothrams;
       $res['father_occupation']          = $data['father_occupation'];
       $res['mother_name']                = $data['mother_name'];
       $res['mother_status']              = $data['mother_status'];
       $res['mother_caste']               = $mother_castes;
       $res['mother_subcaste']            = $mother_subcastes;
       $res['mother_occupation']          = $data['mother_occupation'];
       $res['mother_gothram']             = $mother_gothrams;
       $res['no_of_siblings']             = $data['no_of_siblings'];
       $res['no_of_siblings_married']     = $data['no_of_siblings_married'];
       $res['family_origin']              = $data['family_origin'];
       $res['family_type']                = $data['family_type'];
       $res['assets']                     = $assets;
       $res['gold_details']               = $data['gold_details'];
       $res['address']                    = $data['address'];
       $res['country']                    = $countrys;
       $res['state']                      = $states;
       $res['city']                       = $citys;
       $res['village']                    = $data['village'];
       $res['language']                   = $data['language'];
       $res['dasa']                       = $data['dasa'];
       $res['birth_year']                 = $data['birth_year'];
       $res['birth_month']                = $data['birth_month'];
       $res['birth_date']                 = $data['birth_date'];
       $res['raasi']                      = $raasis;
       $res['star']                       = $stars;
       $res['laknam']                     = $data['laknam'];
       $res['dhosam_type']                = $dhosams;
       $res['branch_id']                  = $data['branch_id'];
       $res['branch_name']                = $data['branch_name'];
       $res['branch_address']             = $data['branch_address'];
       $res['branch_contactno']           = $data['branch_contactno'];
       $res['url']                        = $url;
       $res['expectation']                = $exp;
       $res['filename']                   = $filename;
       $res['profile_image']              = $profile_image;
       $res['jathagam_image']             = $jathagam_image;
       $res['register_id']                =$data['register_id'];

       $ress['details']                   = $res;
        
       }
       
       @$horoscope = $this->db->where('member_id',$id)->get('member_horoscope')->result_array();
       if($horoscope) {
           foreach($horoscope as $row) {
               
                $rasi_1 = explode('||',$row['rasi_1']);
                $rasi_2 = explode('||',$row['rasi_2']);
                $rasi_3 = explode('||',$row['rasi_3']);
                $rasi_4 = explode('||',$row['rasi_4']);
                $rasi_5 = explode('||',$row['rasi_5']);
                $rasi_6 = explode('||',$row['rasi_6']);
                $rasi_7 = explode('||',$row['rasi_7']);
                $rasi_8 = explode('||',$row['rasi_8']);
                $rasi_9 = explode('||',$row['rasi_9']);
                $rasi_10 = explode('||',$row['rasi_10']);
                $rasi_11 = explode('||',$row['rasi_11']);
                $rasi_12 = explode('||',$row['rasi_12']);
                $amsam_1 = explode('||',$row['amsam_1']);
                $amsam_2 = explode('||',$row['amsam_2']);
                $amsam_3 = explode('||',$row['amsam_3']);
                $amsam_4 = explode('||',$row['amsam_4']);
                $amsam_5 = explode('||',$row['amsam_5']);
                $amsam_6 = explode('||',$row['amsam_6']);
                $amsam_7 = explode('||',$row['amsam_7']);
                $amsam_8 = explode('||',$row['amsam_8']);
                $amsam_9 = explode('||',$row['amsam_9']);
                $amsam_10 = explode('||',$row['amsam_10']);
                $amsam_11 = explode('||',$row['amsam_11']);
                $amsam_12 = explode('||',$row['amsam_12']);
                
                $hor['raasi_1'] = implode(',',$rasi_1);
                $hor['raasi_2'] = implode(',',$rasi_2);
                $hor['raasi_3'] = implode(',',$rasi_3);
                $hor['raasi_4'] = implode(',',$rasi_4);
                $hor['raasi_5'] = implode(',',$rasi_5);
                $hor['raasi_6'] = implode(',',$rasi_6);
                $hor['raasi_7'] = implode(',',$rasi_7);
                $hor['raasi_8'] = implode(',',$rasi_8);
                $hor['raasi_9'] = implode(',',$rasi_9);
                $hor['raasi_10'] = implode(',',$rasi_10);
                $hor['raasi_11'] = implode(',',$rasi_11);
                $hor['raasi_12'] = implode(',',$rasi_12);
                $hor['amsam_1'] = implode(',',$amsam_1);
                $hor['amsam_2'] = implode(',',$amsam_2);
                $hor['amsam_3'] = implode(',',$amsam_3);
                $hor['amsam_4'] = implode(',',$amsam_4);
                $hor['amsam_5'] = implode(',',$amsam_5);
                $hor['amsam_6'] = implode(',',$amsam_6);
                $hor['amsam_7'] = implode(',',$amsam_7);
                $hor['amsam_8'] = implode(',',$amsam_8);
                $hor['amsam_9'] = implode(',',$amsam_9);
                $hor['amsam_10'] = implode(',',$amsam_10);
                $hor['amsam_11'] = implode(',',$amsam_11);
                $hor['amsam_12'] = implode(',',$amsam_12);
                
                $ress['horoscope'] = $hor;
           
           }
       } else {
                $hor['raasi_1'] = '';
                $hor['raasi_2'] = '';
                $hor['raasi_3'] = '';
                $hor['raasi_4'] = '';
                $hor['raasi_5'] = '';
                $hor['raasi_6'] = '';
                $hor['raasi_7'] = '';
                $hor['raasi_8'] = '';
                $hor['raasi_9'] = '';
                $hor['raasi_10'] = '';
                $hor['raasi_11'] = '';
                $hor['raasi_12'] = '';
                $hor['amsam_1'] = '';
                $hor['amsam_2'] = '';
                $hor['amsam_3'] = '';
                $hor['amsam_4'] = '';
                $hor['amsam_5'] = '';
                $hor['amsam_6'] = '';
                $hor['amsam_7'] = '';
                $hor['amsam_8'] = '';
                $hor['amsam_9'] = '';
                $hor['amsam_10'] = '';
                $hor['amsam_11'] = '';
                $hor['amsam_12'] = '';
                
                $ress['horoscope'] = $hor;
       }
    }
    else
    {
        
       $res['result']                     = 'Failed';
       $res['id']                         = '';
       $res['userid']                     = '';
       $res['mid']                        = '';
       $res['emailid']                    = '';
       $res['password']                   = '';
       $res['confirm_password']           = '';
       $res['name']                       = '';
       $res['gender']                     = '';
       $res['birth_time']                 = '';
       $res['birth_city']                 = '';
       $res['onbehalf']                   = '';
       $res['date_of_birth']              = '';
       $res['age']                        = '';
       $res['maritalstatus']              = '';
       $res['no_of_child']                = '';
       $res['mobileno2']                  = '';
       $res['whatsapp_no']                = '';
       $res['education']                  = '';
       $res['education_detail']           = '';
       $res['employment']                 = '';
       $res['occupation']                 = '';
       $res['company_name']               = '';
       $res['currency_value']             = '';
       $res['work_location']              = '';
       $res['work_state']                 = '';
       $res['work_city']                  = '';
       $res['height']                     = '';
       $res['weight']                     = '';
       $res['body_type']                  = '';
       $res['complexion']                 = '';
       $res['disability']                 = '';
       $res['father_name']                = '';
       $res['father_status']              = '';
       $res['caste']                      = '';
       $res['subcaste']                   = '';
       $res['father_gothram']             = '';
       $res['father_occupation']          = '';
       $res['mother_name']                = '';
       $res['mother_status']              = '';
       $res['mother_caste']               = '';
       $res['mother_subcaste']            = '';
       $res['mother_occupation']          = '';
       $res['mother_gothram']             = '';
       $res['no_of_siblings']             = '';
       $res['no_of_siblings_married']     = '';
       $res['family_origin']              = '';
       $res['family_type']                = '';
       $res['assets']                     = '';
       $res['gold_details']               = '';
       $res['address']                    = '';
       $res['country']                    = '';
       $res['state']                      = '';
       $res['city']                       = '';
       $res['village']                    = '';
       $res['language']                   = '';
       $res['dasa']                       = '';
       $res['birth_year']                 = '';
       $res['birth_month']                = '';
       $res['birth_date']                 = '';
       $res['raasi']                      = '';
       $res['star']                       = '';
       $res['laknam']                     = '';
       $res['dhosam_type']                = '';
       $res['branch_id']                  = '';
       $res['branch_name']                = '';
       $res['branch_address']             = '';
       $res['branch_contactno']           = '';
       $res['url']                        = '';
       $res['expectation']                = '';
       $res['filename']                   = '';
       $res['profile_image']              = '';
       $res['jathagam_image']             = '';
       $res['register_id']                = '';
    }
    echo json_encode($ress);
}


public function partner_prefrence()
{
    $user_id                    = $this->input->post('id');
    
    $data['date']               = date('Y-m-d');
    $data['user_id']            = $this->input->post('id');
	$data['p_age_min']          = $this->input->post('p_age_min');
	$data['p_age_max']          = $this->input->post('p_age_max');
//	$data['p_height_min']       = $this->input->post('p_height_min');
//	$data['p_height_max']       = $this->input->post('p_height_max');
	$data['p_marital_status']   = $this->input->post('p_marital_status');
//	$data['p_children']         = $this->input->post('p_children');
//	$data['p_physical_status']  = $this->input->post('p_physical_status');
//	$p_religion         = $this->input->post('p_religion');
//	$data['p_mother_tounge']    = $this->input->post('p_mother_tounge');
//	$data['p_caste']            = $this->input->post('p_caste')
    $data['p_subcaste']            = $this->input->post('p_subcaste');
    $data['p_raasi']             = $this->input->post('p_raasi');;
	$data['p_star']             = $this->input->post('p_star');
	$data['p_country']          = $this->input->post('p_country');
	$data['p_state']            = $this->input->post('p_state');			
	$data['p_city']             = $this->input->post('p_city');
	$data['p_education']        = $this->input->post('p_education');
	$data['p_occupation']       = $this->input->post('p_occupation');
	$data['p_income']           = $this->input->post('p_income');
	$data['p_dhosam']           = $this->input->post('p_dhosam');
// 	$data['p_complexion']       = $this->input->post('p_complexion');
// 	$data['p_bodytype']         = $this->input->post('p_bodytype');
	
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
        $res['result']  = 'Success';
    }
    else
    {
        $res['result']  = 'Failed';
        
    }
    
    echo json_encode($res);
    
}


public function multiple_marital_status()
{
    $id = $this->input->post('id');
    @$get_data = $this->db->where('user_id',$id)->get('partner_pref')->row()->p_marital_status;
    $mari = $this->db->where('status',1)->get('marital_status')->result_array();
   // print_r($mari_data); exit;
    $get_datas = explode(',',$get_data);
    if($mari)
    {
        if($get_datas[0] == 'Any') {
            $mari1['result']   = 'Yes';
            $mari1['status']   = 'Yes';
            $mari1['id']       = 'Any';
            $mari1['marital_status'] = 'Any';
            $mari2[]          = $mari1;
        } else {
            $mari1['result']   = 'Yes';
            $mari1['status']   = 'No';
            $mari1['id']       = 'Any';
            $mari1['marital_status'] = 'Any';
            $mari2[]          = $mari1;
        }
        foreach($mari as $m)
        {
            if (in_array($m['id'], $get_datas)) {
                $status = 'Yes';
            } else {
                $status = 'No';
            }
            
            $mari1['result']   = 'Yes';
            $mari1['status']   = $status;
            $mari1['id']       = $m['id'];
            $mari1['marital_status'] = $m['marital_status'];
            $mari2[]          = $mari1;
        }
    }
    else
    {
        $mari1['result']   = 'No';
        $mari1['status']   = '';
        $mari1['id']       = '';
        $mari1['marital_status'] = '';
        $mari2[]           = $mari1;
    }
    
    // $basic['marital_status'] = $mari2;
    echo json_encode($mari2);
}


public function multiple_education()
{
    $id = $this->input->post('id');
    @$get_data = $this->db->where('user_id',$id)->get('partner_pref')->row()->p_education;
    $getedu = $this->db->order_by('education')->where('status',1)->get('education')->result_array();
   // print_r($mari_data); exit;
    $get_datas = explode(',',$get_data);
    if($getedu)
    {
        if($get_datas[0] == 'Any') {
            $mari1['result']   = 'Yes';
            $mari1['status']   = 'Yes';
            $mari1['id']       = 'Any';
            $mari1['education'] = 'Any';
            $mari2[]          = $mari1;
        } else {
            $mari1['result']   = 'Yes';
            $mari1['status']   = 'No';
            $mari1['id']       = 'Any';
            $mari1['education'] = 'Any';
            $mari2[]          = $mari1;
        }
        foreach($getedu as $m)
        {
            if (in_array($m['id'], $get_datas)) {
                $status = 'Yes';
            } else {
                $status = 'No';
            }

            $mari1['result']   = 'Yes';
            $mari1['status']   = $status;
            $mari1['id']       = $m['id'];
            $mari1['education'] = $m['education'];
            $mari2[]          = $mari1;
        }
    }
    else
    {
        $mari1['result']   = 'Yes';
        $mari1['status']   = '';
        $mari1['id']       = '';
        $mari1['education'] = '';
        $mari2[]           = $mari1;
    }
    
    // $basic['marital_status'] = $mari2;
    echo json_encode($mari2);
}

public function multiple_occupation()
{
    $id = $this->input->post('id');
    @$get_data = $this->db->where('user_id',$id)->get('partner_pref')->row()->p_occupation;
    $getoccu = $this->db->where('status',1)->get('occupation')->result_array();

    $get_datas = explode(',',$get_data);
    
    if($getoccu)
    {
        if($get_datas[0] == 'Any') {
            $mari1['result']   = 'Yes';
            $mari1['status']   = 'Yes';
            $mari1['id']       = 'Any';
            $mari1['occupation'] = 'Any';
            $mari2[]          = $mari1;
        } else {
            $mari1['result']   = 'Yes';
            $mari1['status']   = 'No';
            $mari1['id']       = 'Any';
            $mari1['occupation'] = 'Any';
            $mari2[]          = $mari1;
        }
        foreach($getoccu as $m)
        {
            if (in_array($m['id'], $get_datas)) {
                $status = 'Yes';
            } else {
                $status = 'No';
            }

            $mari1['result']   = 'Yes';
            $mari1['status']   = $status;
            $mari1['id']       = $m['id'];
            $mari1['occupation'] = $m['occupation'];
            $mari2[]          = $mari1;
        }
    }
    else
    {
        $mari1['result']   = 'No';
        $mari1['status']   = '';
        $mari1['id']       = '';
        $mari1['occupation'] = '';
        $mari2[]           = $mari1;
    }
    
    echo json_encode($mari2);
}

public function multiple_income()
{
    $id = $this->input->post('id');
    @$get_data = $this->db->where('user_id',$id)->get('partner_pref')->row()->p_income;
    $income = $this->db->where('status',1)->get('currency_value')->result_array();

    $get_datas = explode(',',$get_data);
    
    if($income)
    {
        if($get_datas[0] == 'Any') {
            $mari1['result']   = 'Yes';
            $mari1['status']   = 'Yes';
            $mari1['id']       = 'Any';
            $mari1['income'] = 'Any';
            $mari2[]          = $mari1;
        } else {
            $mari1['result']   = 'Yes';
            $mari1['status']   = 'No';
            $mari1['id']       = 'Any';
            $mari1['income'] = 'Any';
            $mari2[]          = $mari1;
        }
        foreach($income as $m)
        {
            if (in_array($m['id'], $get_datas)) {
                $status = 'Yes';
            } else {
                $status = 'No';
            }
            $mari1['result']   = 'Yes';
            $mari1['status']   = $status;
            $mari1['id']       = $m['id'];
            $mari1['income']    = $m['currency_value'];
            $mari2[]          = $mari1;
        }
    }
    else
    {
        $mari1['result']   = 'No';
        $mari1['status']   = '';
        $mari1['id']       = '';
        $mari1['income'] = '';
        $mari2[]           = $mari1;
    }
    
    echo json_encode($mari2);
}


public function multiple_subcaste()
{
    $id = $this->input->post('id');
    @$get_data = $this->db->where('user_id',$id)->get('partner_pref')->row()->p_subcaste;
    $subcaste = $this->db->where('status',1)->get('subcaste')->result_array();

    $get_datas = explode(',',$get_data);
    
    if($subcaste)
    {
        if($get_datas[0] == 'Any') {
            $mari1['result']   = 'Yes';
            $mari1['status']   = 'Yes';
            $mari1['id']       = 'Any';
            $mari1['subcaste'] = 'Any';
            $mari2[]          = $mari1;
        } else {
            $mari1['result']   = 'Yes';
            $mari1['status']   = 'No';
            $mari1['id']       = 'Any';
            $mari1['subcaste'] = 'Any';
            $mari2[]          = $mari1;
        }
        foreach($subcaste as $m)
        {
            if (in_array($m['id'], $get_datas)) {
                $status = 'Yes';
            } else {
                $status = 'No';
            }
            $mari1['result']   = 'Yes';
            $mari1['status']   = $status;
            $mari1['id']       = $m['id'];
            $mari1['subcaste'] = $m['subcaste'];
            $mari2[]          = $mari1;
        }
    }
    else
    {
        $mari1['result']   = 'No';
        $mari1['status']   = '';
        $mari1['id']       = '';
        $mari1['subcaste'] = '';
        $mari2[]           = $mari1;
    }
    
    echo json_encode($mari2);
}

public function multiple_dhosam()
{
    $id = $this->input->post('id');
    @$get_data = $this->db->where('user_id',$id)->get('partner_pref')->row()->p_dhosam;
    $dosham = $this->db->where('status',1)->get('dosham')->result_array();

    $get_datas = explode(',',$get_data);
    
    if($dosham)
    {
        if($get_datas[0] == 'Any') {
            $mari1['result']   = 'Yes';
            $mari1['status']   = 'Yes';
            $mari1['id']       = 'Any';
            $mari1['dosham'] = 'Any';
            $mari2[]          = $mari1;
        } else {
            $mari1['result']   = 'Yes';
            $mari1['status']   = 'No';
            $mari1['id']       = 'Any';
            $mari1['dosham'] = 'Any';
            $mari2[]          = $mari1;
        }
        foreach($dosham as $m)
        {
            if (in_array($m['id'], $get_datas)) {
                $status = 'Yes';
            } else {
                $status = 'No';
            }
            $mari1['result']   = 'Yes';
            $mari1['status']   = $status;
            $mari1['id']       = $m['id'];
            $mari1['dosham'] = $m['dosham'];
            $mari2[]          = $mari1;
        }
    }
    else
    {
        $mari1['result']   = 'No';
        $mari1['status']   = '';
        $mari1['id']       = '';
        $mari1['dosham'] = '';
        $mari2[]           = $mari1;
    }
    
    echo json_encode($mari2);
}


public function multiple_raasi()
{
    $id = $this->input->post('id');
    @$get_data = $this->db->where('user_id',$id)->get('partner_pref')->row()->p_raasi;
    $subcaste = $this->db->where('status',1)->get('raasi')->result_array();

    $get_datas = explode(',',$get_data);
    
    if($subcaste)
    {
        if($get_datas[0] == 'Any') {
            $mari1['result']   = 'Yes';
            $mari1['status']   = 'Yes';
            $mari1['id']       = 'Any';
            $mari1['subcaste'] = 'Any';
            $mari2[]          = $mari1;
        } else {
            $mari1['result']   = 'Yes';
            $mari1['status']   = 'No';
            $mari1['id']       = 'Any';
            $mari1['subcaste'] = 'Any';
            $mari2[]          = $mari1;
        }
        foreach($subcaste as $m)
        {
            if (in_array($m['id'], $get_datas)) {
                $status = 'Yes';
            } else {
                $status = 'No';
            }
            $mari1['result']   = 'Yes';
            $mari1['status']   = $status;
            $mari1['id']       = $m['id'];
            $mari1['subcaste'] = $m['name'];
            $mari2[]          = $mari1;
        }
    }
    else
    {
        $mari1['result']   = 'No';
        $mari1['status']   = '';
        $mari1['id']       = '';
        $mari1['subcaste'] = '';
        $mari2[]           = $mari1;
    }
    
    echo json_encode($mari2);
}


public function multiple_star()
{
    $id = $this->input->post('id');
    $p_raasi = $this->input->post('p_raasi');
    @$get_data = $this->db->where('user_id',$id)->get('partner_pref')->row()->p_star;
    $get_datas = explode(',',$get_data);
    if(!empty($p_raasi)) {
        $p_raasi1 = explode(',',$p_raasi);
        if($p_raasi1[0]=='Any') {
            
            $star = $this->db->where('status',1)->get('star')->result_array();
    
            if($star)
            {
                if($get_datas[0] == 'Any') {
                    $mari1['result']   = 'Yes';
                    $mari1['status']   = 'Yes';
                    $mari1['id']       = 'Any';
                    $mari1['star'] = 'Any';
                    $mari2[]          = $mari1;
                } else {
                    $mari1['result']   = 'Yes';
                    $mari1['status']   = 'No';
                    $mari1['id']       = 'Any';
                    $mari1['star'] = 'Any';
                    $mari2[]          = $mari1;
                }
                foreach($star as $m)
                {
                    if (in_array($m['id'], $get_datas)) {
                        $status = 'Yes';
                    } else {
                        $status = 'No';
                    }
                    $mari1['result']   = 'Yes';
                    $mari1['status']   = $status;
                    $mari1['id']       = $m['id'];
                    $mari1['star']     = $m['name'];
                    $mari2[]           = $mari1;
                }
            }
    
            else
            {
                $mari1['result']   = 'No';
                $mari1['status']   = '';
                $mari1['id']       = '';
                $mari1['star']     = '';
                $mari2[]           = $mari1;
            }
            
            } else {
                $count = count($p_raasi1);
                for($i=0;$i<$count;$i++) {
                    $this->db->where('rashi',$p_raasi1[$i]);
                    $star = $this->db->where('status',1)->get('star')->result_array();
            
                foreach($star as $m) {
                    if (in_array($m['id'], $get_datas)) {
                        $status = 'Yes';
                    } else {
                        $status = 'No';
                    }
                    $mari1['result']   = 'Yes';
                    $mari1['status']   = $status;
                    $mari1['id']       = $m['id'];
                    $mari1['star']     = $m['name'];
                    $mari2[]           = $mari1;
                }
            }
        }
        
    }    
        
    else {
        
        $star = $this->db->where('status',1)->get('star')->result_array();
    
        if($star)
        {
            if($get_datas[0] == 'Any') {
                $mari1['result']   = 'Yes';
                $mari1['status']   = 'Yes';
                $mari1['id']       = 'Any';
                $mari1['star'] = 'Any';
                $mari2[]          = $mari1;
            } else {
                $mari1['result']   = 'Yes';
                $mari1['status']   = 'No';
                $mari1['id']       = 'Any';
                $mari1['star'] = 'Any';
                $mari2[]          = $mari1;
            }
            foreach($star as $m)
            {
                if (in_array($m['id'], $get_datas)) {
                    $status = 'Yes';
                } else {
                    $status = 'No';
                }
                $mari1['result']   = 'Yes';
                $mari1['status']   = $status;
                $mari1['id']       = $m['id'];
                $mari1['star']     = $m['name'];
                $mari2[]           = $mari1;
            }
        }
    
        else
        {
            $mari1['result']   = 'No';
            $mari1['status']   = '';
            $mari1['id']       = '';
            $mari1['star']     = '';
            $mari2[]           = $mari1;
        }
    
    }
    
    echo json_encode($mari2);
}
public function multiple_country()
{
    $id = $this->input->post('id');
    @$get_data = $this->db->where('user_id',$id)->get('partner_pref')->row()->p_country;
    $country = $this->db->get('country')->result_array();

    $get_datas = explode(',',$get_data);
    
    if($country)
    {
        if($get_datas[0] == 'Any') {
            $mari1['result']   = 'Yes';
            $mari1['status']   = 'Yes';
            $mari1['id']       = 'Any';
            $mari1['country'] = 'Any';
            $mari2[]          = $mari1;
        } else {
            $mari1['result']   = 'Yes';
            $mari1['status']   = 'No';
            $mari1['id']       = 'Any';
            $mari1['country'] = 'Any';
            $mari2[]          = $mari1;
        }
        foreach($country as $m)
        {
            if (in_array($m['countryid'], $get_datas)) {
                $status = 'Yes';
            } else {
                $status = 'No';
            }
            $mari1['result']   = 'Yes';
            $mari1['status']   = $status;
            $mari1['id']       = $m['countryid'];
            $mari1['country'] = $m['country'];
            $mari2[]          = $mari1;
        }
    }
    else
    {
        $mari1['result']   = 'No';
        $mari1['status']   = '';
        $mari1['id']       = '';
        $mari1['country'] = '';
        $mari2[]           = $mari1;
    }
    
    echo json_encode($mari2);
    
}


public function multiple_states()
{
    $id = $this->input->post('id');
    @$p_country = $this->input->post('p_country');
    @$get_data = $this->db->where('user_id',$id)->get('partner_pref')->row()->p_star;
    $get_datas = explode(',',$get_data);
    if(!empty($p_country)) {
        $p_country1 = explode(',',$p_country);
        if($p_country1[0]=='Any') {
            
            $state = $this->db->get('state')->result_array();
    
            if($state)
            {
                if($get_datas[0] == 'Any') {
                    $mari1['result']   = 'Yes';
                    $mari1['status']   = 'Yes';
                    $mari1['id']       = 'Any';
                    $mari1['state'] = 'Any';
                    $mari2[]          = $mari1;
                } else {
                    $mari1['result']   = 'Yes';
                    $mari1['status']   = 'No';
                    $mari1['id']       = 'Any';
                    $mari1['state'] = 'Any';
                    $mari2[]          = $mari1;
                }
                foreach($star as $m)
                {
                    if (in_array($m['id'], $get_datas)) {
                        $status = 'Yes';
                    } else {
                        $status = 'No';
                    }
                    $mari1['result']   = 'Yes';
                    $mari1['status']   = $status;
                    $mari1['id']       = $m['id'];
                    $mari1['state']     = $m['name'];
                    $mari2[]           = $mari1;
                }
            }
    
            else
            {
                $mari1['result']   = 'No';
                $mari1['status']   = '';
                $mari1['id']       = '';
                $mari1['state']     = '';
                $mari2[]           = $mari1;
            }
            
            } else {
                $count = count($p_country1);
                for($i=0;$i<$count;$i++) {
                    $this->db->where('countryid',$p_country1[$i]);
                    $star = $this->db->get('state')->result_array();
            
                foreach($star as $m) {
                    if (in_array($m['id'], $get_datas)) {
                        $status = 'Yes';
                    } else {
                        $status = 'No';
                    }
                    $mari1['result']   = 'Yes';
                    $mari1['status']   = $status;
                    $mari1['id']       = $m['id'];
                    $mari1['state']     = $m['statename'];
                    $mari2[]           = $mari1;
                }
            }
        }
        
    }    
        
    else {
        
        $state = $this->db->get('state')->result_array();
    
        if($state)
        {
            if($get_datas[0] == 'Any') {
                $mari1['result']   = 'Yes';
                $mari1['status']   = 'Yes';
                $mari1['id']       = 'Any';
                $mari1['state'] = 'Any';
                $mari2[]          = $mari1;
            } else {
                $mari1['result']   = 'Yes';
                $mari1['status']   = 'No';
                $mari1['id']       = 'Any';
                $mari1['state'] = 'Any';
                $mari2[]          = $mari1;
            }
            foreach($state as $m)
            {
                if (in_array($m['id'], $get_datas)) {
                    $status = 'Yes';
                } else {
                    $status = 'No';
                }
                $mari1['result']   = 'Yes';
                $mari1['status']   = $status;
                $mari1['id']       = $m['id'];
                $mari1['state']     = $m['statename'];
                $mari2[]           = $mari1;
            }
        }
    
        else
        {
            $mari1['result']   = 'No';
            $mari1['status']   = '';
            $mari1['id']       = '';
            $mari1['state']     = '';
            $mari2[]           = $mari1;
        }
    
    }
    
    echo json_encode($mari2);
}


public function multiple_cities()
{
    $id = $this->input->post('id');
    @$p_state = $this->input->post('p_state');
    @$get_data = $this->db->where('user_id',$id)->get('partner_pref')->row()->p_city;
    $get_datas = explode(',',$get_data);
    if(!empty($p_state)) {
        $p_state1 = explode(',',$p_state);
        if($p_state1[0]=='Any') {
            
            $city = $this->db->get('city')->result_array();
    
            if($city)
            {
                if($get_datas[0] == 'Any') {
                    $mari1['result']    = 'Yes';
                    $mari1['status']    = 'Yes';
                    $mari1['id']        = 'Any';
                    $mari1['city']      = 'Any';
                    $mari2[]            = $mari1;
                } else {
                    $mari1['result']    = 'Yes';
                    $mari1['status']    = 'No';
                    $mari1['id']        = 'Any';
                    $mari1['city']      = 'Any';
                    $mari2[]            = $mari1;
                }
                foreach($city as $m)
                {
                    if (in_array($m['id'], $get_datas)) {
                        $status = 'Yes';
                    } else {
                        $status = 'No';
                    }
                    $mari1['result']   = 'Yes';
                    $mari1['status']   = $status;
                    $mari1['id']       = $m['id'];
                    $mari1['city']     = $m['city'];
                    $mari2[]           = $mari1;
                }
            }
    
            else
            {
                $mari1['result']   = 'No';
                $mari1['status']   = '';
                $mari1['id']       = '';
                $mari1['city']     = '';
                $mari2[]           = $mari1;
            }
            
            } else {
                $count = count($p_state1);
                for($i=0;$i<$count;$i++) {
                    $this->db->where('stateid',$p_state1[$i]);
                    $city = $this->db->get('city')->result_array();
            
                foreach($city as $m) {
                    if (in_array($m['id'], $get_datas)) {
                        $status = 'Yes';
                    } else {
                        $status = 'No';
                    }
                    $mari1['result']   = 'Yes';
                    $mari1['status']   = $status;
                    $mari1['id']       = $m['id'];
                    $mari1['city']     = $m['city'];
                    $mari2[]           = $mari1;
                }
            }
        }
        
    }    
        
    else {
        
        $city = $this->db->get('city')->result_array();
    
        if($city)
        {
            if($get_datas[0] == 'Any') {
                $mari1['result']    = 'Yes';
                $mari1['status']    = 'Yes';
                $mari1['id']        = 'Any';
                $mari1['city']      = 'Any';
                $mari2[]            = $mari1;
            } else {
                $mari1['result']    = 'Yes';
                $mari1['status']    = 'No';
                $mari1['id']        = 'Any';
                $mari1['city']      = 'Any';
                $mari2[]            = $mari1;
            }
            foreach($city as $m)
            {
                if (in_array($m['id'], $get_datas)) {
                    $status = 'Yes';
                } else {
                    $status = 'No';
                }
                $mari1['result']   = 'Yes';
                $mari1['status']   = $status;
                $mari1['id']       = $m['id'];
                $mari1['city']     = $m['city'];
                $mari2[]           = $mari1;
            }
        }
    
        else
        {
            $mari1['result']   = 'No';
            $mari1['status']   = '';
            $mari1['id']       = '';
            $mari1['state']     = '';
            $mari2[]           = $mari1;
        }
    
    }
    
    echo json_encode($mari2);
}


public function multiple_expectation()
{
    $id = $this->input->post('id');
    @$get_data = $this->db->where('user_id',$id)->get('partner_pref')->row()->p_expectation;
    $exp = $this->db->where('status',1)->get('expectation')->result_array();
   // print_r($mari_data); exit;
    $get_datas = explode(',',$get_data);
    if($exp)
    {
        if($get_datas[0] == 'Any') {
            $mari1['result']   = 'Yes';
            $mari1['status']   = 'Yes';
            $mari1['id']       = 'Any';
            $mari1['expectation'] = 'Any';
            $mari2[]          = $mari1;
        } else {
            $mari1['result']   = 'Yes';
            $mari1['status']   = 'No';
            $mari1['id']       = 'Any';
            $mari1['expectation'] = 'Any';
            $mari2[]          = $mari1;
        }
        foreach($exp as $m)
        {
            if (in_array($m['id'], $get_datas)) {
                $status = 'Yes';
            } else {
                $status = 'No';
            }
            
            $mari1['result']   = 'Yes';
            $mari1['status']   = $status;
            $mari1['id']       = $m['id'];
            $mari1['expectation'] = $m['name'];
            $mari2[]          = $mari1;
        }
    }
    else
    {
        $mari1['result']   = 'No';
        $mari1['status']   = '';
        $mari1['id']       = '';
        $mari1['marital_status'] = '';
        $mari2[]           = $mari1;
    }
    
    // $basic['marital_status'] = $mari2;
    echo json_encode($mari2);
}


public function partner_prefrence_view()
{
    $user_id = $this->input->post('id');
    
    $datas = $this->db->where('user_id',$user_id)->get('partner_pref')->result_array();
    
    if($datas) {
        foreach($datas as $r) {
            
            
            $martial_status = explode(',',$r['p_marital_status']);
            $subcaste = explode(',',$r['p_subcaste']);
            $raasi = explode(',',$r['p_raasi']);
            $star = explode(',',$r['p_star']);
            $dhosam = explode(',',$r['p_dhosam']);
            //@$expectation = explode(',',$r['p_expectation']);
            
            $mcount = count($martial_status);
            $scount = count($subcaste);
            $rcount = count($raasi);
            $starcount = count($star);
            $dcount = count($dhosam);
            //$excount = count($expectation);
            //print_r($expectation); exit;
            if($martial_status[0] == 'Any') {
                $new_data['id']             = 'Any';
                $new_data['martial_status'] = 'Any';
                
                $martial[] = $new_data;
            } else if($martial_status[0] == '') {
                $new_data['id']             = 'Any';
                $new_data['martial_status'] = 'Any';
                
                $martial[] = $new_data;
            } else {
                for($i=0;$i<$mcount;$i++) {
                    $get_data = $this->db->where('marital_status',$martial_status[$i])->get('marital_status')->result_array();
                
                    foreach($get_data as $s) {
                        $new_data['id']             = $s['id'];
                        $new_data['martial_status'] = $s['marital_status'];
                        
                        $martial[] = $new_data;
                    }
                }
            }
            
            
            if($subcaste[0] == 'Any') {
                $new_data1['id']             = 'Any';
                $new_data1['subcaste'] = 'Any';
                $subcaste1[] = $new_data1;
            } else if($subcaste[0] == '') {
                $new_data1['id']             = 'Any';
                $new_data1['subcaste'] = 'Any';
                $subcaste1[] = $new_data1;
            } else {
                for($i=0;$i<$scount;$i++) {
                    $get_data = $this->db->where('id',$subcaste[$i])->get('subcaste')->result_array();
                    foreach($get_data as $s) {
                        $new_data1['id']        = $s['id'];
                        $new_data1['subcaste']  = $s['subcaste'];
                        
                        $subcaste1[] = $new_data1;
                    }
                }
            }
            
            if($raasi[0] == 'Any') {
                $new_data2['id'] = 'Any';
                $new_data2['raasi'] = 'Any';
                $raasi1[] = $new_data2;
            } else if($raasi[0] == '') {
                $new_data2['id'] = 'Any';
                $new_data2['raasi'] = 'Any';
                $raasi1[] = $new_data2;
            } else {
                for($i=0;$i<$rcount;$i++) {
                    $get_data = $this->db->where('id',$raasi[$i])->get('raasi')->result_array();
                    foreach($get_data as $s) {
                        $new_data2['id']     = $s['id'];
                        $new_data2['raasi']  = $s['name'];
                        
                        $raasi1[] = $new_data2;
                    }
                }
            }
            
            if($star[0] == 'Any') {
                $new_data3['id']    = 'Any';
                $new_data3['star']  = 'Any';
                $star1[] = $new_data3;
            } else if($star[0] == '') {
                $new_data3['id']    = 'Any';
                $new_data3['star']  = 'Any';
                $star1[] = $new_data3;
            } else {
                for($i=0;$i<$starcount;$i++) {
                    $get_data = $this->db->where('id',$star[$i])->get('star')->result_array();
                    foreach($get_data as $s) {
                        $new_data3['id']     = $s['id'];
                        $new_data3['star']   = $s['name'];
                        
                        $star1[] = $new_data3;
                    }
                }
            }
          //  print_r($expectation); exit;
            
            // if($expectation[0] == 'Any') {
            //     $exp_data['id']             = 'Any';
            //     $exp_data['expectation'] = 'Any';
                
            //     $exp_datas[] = $exp_data;
            // } 
            // else if($excount > 0) {
            //     for($i=0;$i<$excount;$i++) {
            //         $get_exp = $this->db->where('id',$expectation[$i])->get('expectation')->result_array();
                
            //         foreach($get_exp as $s) {
            //             $exp_data['id']          = $s['id'];
            //             $exp_data['expectation'] = $s['name'];
                        
            //             $exp_datas[] = $exp_data;
            //         }
            //     }
            // } else {
            //     $exp_data['id']          = '';
            //     $exp_data['expectation'] = '';
                        
            //     $exp_datas[] = $exp_data;
            // }
            
            
            // if($country[0] == 'Any') {
            //     $new_data4['id']     = 'Any';
            //     $new_data4['country'] = 'Any';
            //     $country1[] = $new_data4;
            // } else {
            //     for($i=0;$i<$ccount;$i++) {
            //         $get_data = $this->db->where('countryid',$country[$i])->get('country')->result_array();
            //         foreach($get_data as $s) {
            //             $new_data4['id']     = $s['countryid'];
            //             $new_data4['country'] = $s['country'];
                        
            //             $country1[] = $new_data4;
            //         }
            //     }
            // }
            
            
            // if($state[0] == 'Any') {
            //     $new_data5['id']  = 'Any';
            //     $new_data5['state'] = 'Any';
            //     $state1[] = $new_data5;
            // } else {
            //     for($i=0;$i<$statecount;$i++) {
            //         $get_data = $this->db->where('id',$state[$i])->get('state')->result_array();
            //         foreach($get_data as $s) {
            //             $new_data5['id']     = $s['id'];
            //             $new_data5['state'] = $s['statename'];
                        
            //             $state1[] = $new_data5;
            //         }
            //     }
            // }
            
            // if($city[0] == 'Any') {
            //     $new_data6['id']   = 'Any';
            //     $new_data6['city'] = 'Any';
            //     $city1[] = $new_data6;
            // } else {
            //     for($i=0;$i<$citycount;$i++) {
            //         $get_data = $this->db->where('id',$city[$i])->get('city')->result_array();
            //         foreach($get_data as $s) {
            //             $new_data6['id']             = $s['id'];
            //             $new_data6['city'] = $s['city'];
                        
            //             $city1[] = $new_data6;
            //         }
            //     }
            // }
            
            
            // if($education[0] == 'Any') {
            //     $new_data7['id']         = 'Any';
            //     $new_data7['education']  = 'Any';
            //     $education1[] = $new_data7;
            // } else {
            //     for($i=0;$i<$educount;$i++) {
            //         $get_data = $this->db->where('education',$education[$i])->get('education')->result_array();
            //         foreach($get_data as $s) {
            //             $new_data7['id']             = $s['id'];
            //             $new_data7['education'] = $s['education'];
                        
            //             $education1[] = $new_data7;
            //         }
            //     }
            // }
            
            // if($occupation[0] == 'Any') {
            //     $new_data8['id']         = 'Any';
            //     $new_data8['occupation'] = 'Any';
            //     $occupation1[] = $new_data8;
            // } else {
            //     for($i=0;$i<$ocount;$i++) {
            //         $get_data = $this->db->where('occupation',$occupation[$i])->get('occupation')->result_array();
            //         foreach($get_data as $s) {
            //             $new_data8['id']         = $s['id'];
            //             $new_data8['occupation'] = $s['occupation'];
                        
            //             $occupation1[] = $new_data8;
            //         }
            //     }
            // }
            
            // if($income[0] == 'Any') {
            //     $new_data9['id']     = 'Any';
            //     $new_data9['income'] = 'Any';
            //     $income1[] = $new_data9;
            // } else {
            //     for($i=0;$i<$incount;$i++) {
            //         $get_data = $this->db->where('currency_value',$income[$i])->get('currency_value')->result_array();
            //         foreach($get_data as $s) {
            //             $new_data9['id']     = $s['id'];
            //             $new_data9['income'] = $s['currency_value'];
                        
            //             $income1[] = $new_data9;
            //         }
            //     }
            // }
            
            if($dhosam[0] == 'Any') {
                $new_data10['id']     = 'Any';
                $new_data10['dosham'] = 'Any';
                $dosham1[] = $new_data10;
            } else if($dhosam[0] == '') {
                $new_data10['id']     = 'Any';
                $new_data10['dosham'] = 'Any';
                $dosham1[] = $new_data10;
            } else {
                for($i=0;$i<$dcount;$i++) {
                    $get_data = $this->db->where('id',$dhosam[$i])->get('dosham')->result_array();
                    foreach($get_data as $s) {
                        $new_data10['id']             = $s['id'];
                        $new_data10['dosham'] = $s['dosham'];
                        
                        $dosham1[] = $new_data10;
                    }
                }
            }
            
           // $marital_status = $this->db->where('id',$r['p_marital_status'])->get('marital_status')->result_array();
            
            $res['p_age_min'] = $r['p_age_min'];
            $res['p_age_max'] = $r['p_age_max'];
            $res['p_marital_status'] = $martial;
            $res['p_subcaste'] = $subcaste1;
            $res['p_raasi'] = $raasi1;
            $res['p_star'] = $star1;
            $res['p_dhosam'] = $dosham1;
           // $res['p_expectation'] = $exp_datas;
            
            $ress[] = $res;
        }
    } else {
            $new_data['id']             = 'Any';
            $new_data['martial_status'] = 'Any';
            $martial[] = $new_data;
            
            $new_data1['id']        = 'Any';
            $new_data1['subcaste']  = 'Any';
            $subcaste1[] = $new_data1;
            
            $new_data2['id'] = 'Any';
            $new_data2['raasi'] = 'Any';
            $raasi1[] = $new_data2;
            
            $new_data3['id']    = 'Any';
            $new_data3['star']  = 'Any';
            $star1[] = $new_data3;
            
            // $new_data4['id']        = 'Any';
            // $new_data4['country']   = 'Any';
            // $country1[] = $new_data4;
            
            // $new_data5['id']    = 'Any';
            // $new_data5['state'] = 'Any';
            // $state1[] = $new_data5;
            
            // $new_data6['id']   = 'Any';
            // $new_data6['city'] = 'Any';
            // $city1[] = $new_data6;
                
            // $new_data7['id']         = 'Any';
            // $new_data7['education']  = 'Any';
            // $education1[] = $new_data7;
            
            // $new_data8['id']            = 'Any';
            // $new_data8['occupation']    = 'Any';
            // $occupation1[] = $new_data8;
            
            // $new_data9['id']        = 'Any';
            // $new_data9['income']    = 'Any';
            // $income1[] = $new_data9;
            
            $new_data10['id']       = 'Any';
            $new_data10['dosham']   = 'Any';
            $dosham1[] = $new_data10;
            
            $new_data11['id']       = 'Any';
            $new_data11['expectation']   = 'Any';
            $exp_datas[] = $new_data11;
            
            $res['p_age_min'] = '19';
            $res['p_age_max'] = '23';
            $res['p_marital_status'] = $martial;
            $res['p_subcaste'] = $subcaste1;
            $res['p_raasi'] = $raasi1;
            $res['p_star'] = $star1;
            $res['p_dhosam'] = $dosham1;
          //  $res['p_expectation'] = $exp_datas;
           
           $ress[] = $res;
            
    }
    
    echo json_encode($ress);
    
}

public function partner_prefrence_update()
{
    $user_id                    = $this->input->post('id');
    
    $data['date']               = date('Y-m-d');
    $data['user_id']            = $this->input->post('id');
	$data['p_age_min']          = $this->input->post('p_age_min');
	$data['p_age_max']          = $this->input->post('p_age_max');
	$data['p_marital_status']   = $this->input->post('p_marital_status');
    $data['p_subcaste']         = $this->input->post('p_subcaste');
    $data['p_raasi']            = $this->input->post('p_raasi');
	$data['p_star']             = $this->input->post('p_star');
	$data['p_dhosam']           = $this->input->post('p_dhosam');
	//$data['p_expectation']      = $this->input->post('p_expectation');
	
	$datas = $this->db->where('user_id',$user_id)->get('partner_pref')->num_rows();
	
	if($datas > 0)
	{
	    $result = $this->db->where('user_id',$user_id)->update('partner_pref',$data);
	}
	else
	{
        $result = $this->db->insert('partner_pref',$data);
	}

	
	//$result = $this->db->where('user_id',$user_id)->update('partner_pref',$data);
	
    if($result)
    {
        $res['result']  = 'Success';
    }
    else
    {
        $res['result']  = 'Failed';
        
    }
    
    echo json_encode($res);
    
}




public function add_shortlist()
{
    $userid     = $_POST['id'];
    $partnerid  = $_POST['partnerid'];
    
    $datas = $this->db->where('userid',$userid)->where('partnerid',$partnerid)->get('shortlist_detail')->num_rows();
	
	
	if($datas > 0)
	{
	    $data_ad = array('last_update' => date('Y-m-d H:i:s'));
	    $results = $this->db->where('userid',$userid)->where('partnerid',$partnerid)->update('shortlist_detail',$data_ad);
	    
	}
	else
	{
        
        $view_data = array('date'        =>date('Y-m-d'),
                           'userid'      => $userid,
                           'partnerid'   => $partnerid,
                           'last_update' => date('Y-m-d H:i:s'),
                           'status'      => 1
                          );
                          
        $results = $this->db->insert('shortlist_detail',$view_data);
        
	}
	
	if($results)
	{
	    $res['result']  = 'Success';
	}
	else
	{
	    $res['result']  = 'Failed';
	}
	
	echo json_encode($res);
    
}

public function viewed_byme()
{
    $userid     = $_POST['id'];
    $partnerid  = $_POST['partnerid'];
    
    $datas = $this->db->where('userid',$userid)->where('partnerid',$partnerid)->get('viewed_myprofile')->num_rows();
	
	
	if($datas > 0)
	{
	    $data_ad = array('last_update' => date('Y-m-d H:i:s'));
	    $results = $this->db->where('userid',$userid)->where('partnerid',$partnerid)->update('viewed_myprofile',$data_ad);
	    
	}
	else
	{
        
        $view_data = array('date'        =>date('Y-m-d'),
                           'userid'      => $userid,
                           'partnerid'   => $partnerid,
                           'last_update' => date('Y-m-d H:i:s'),
                           'status'      => 1
                          );
                          
        $results = $this->db->insert('viewed_myprofile',$view_data);
        
	}
	
	if($results)
	{
	    $res['result']  = 'Success';
	}
	else
	{
	    $res['result']  = 'Failed';
	}
	
	echo json_encode($res);
    
}


public function send_interest()
{
    $userid     = $_POST['id'];
    $partnerid  = $_POST['partnerid'];
    
    $datas = $this->db->where('userid',$userid)->where('partnerid',$partnerid)->get('interest_list')->num_rows();
	
	
	if($datas > 0)
	{
	    $data_ad = array('last_update' => date('Y-m-d H:i:s'));
	    $results = $this->db->where('userid',$userid)->where('partnerid',$partnerid)->update('interest_list',$data_ad);
	    
	}
	else
	{
        
        $view_data = array('request_date' =>date('Y-m-d'),
                           'userid'      => $userid,
                           'partnerid'   => $partnerid,
                           'last_update' => date('Y-m-d H:i:s'),
                           'interest_status' => 1,
                           'status'      => 1
                          );
                          
        $results = $this->db->insert('interest_list',$view_data);
        
	}
	
	if($results)
	{
	    $res['result']  = 'Success';
	}
	else
	{
	    $res['result']  = 'Failed';
	}
	
	echo json_encode($res);
    
}


public function interest_list_others()
{
    
    $user_id = $this->input->post('id');
    @$start_from1 = $this->input->post('start_from');
    $limit = 10;
    
    $total_rows = $this->db->where('partnerid',$user_id)->get('interest_list')->num_rows();
    if($start_from1 != '') {
        $start_from = $start_from1;
        $this->db->order_by('id','asc')->limit($limit,$start_from);
    } else {
        $start_from = 0;
    }
    $total_count = $this->db->where('partnerid',$user_id)->get('interest_list')->num_rows();
    if($start_from1 != '') {
        $start_from = $start_from1;
        $this->db->order_by('id','asc')->limit($limit,$start_from);
    } else {
        $start_from = 0;
    }
    $interest_list = $this->db->where('partnerid',$user_id)->get('interest_list')->result_array();
    if($total_count == $limit) {
        
        $starts1 = number_format($start_from) + number_format($limit);
        if($total_rows > $starts1) {
            $starts = $starts1;
        } else {
        $starts = '';
    }
        
    } else {
        $starts = '';
    }
	if($interest_list) {
	    $k = 1;
	    foreach($interest_list as $r) {
	        $partnerid = $r['userid'];
	        $interest_data = $this->db->where('id',$partnerid)->get('free_user')->result_array();
	        
	        if($interest_data) {
	            foreach($interest_data as $r) {
	                @$raasi = $this->db->where('id',$r['raasi'])->get('raasi')->row()->name;
			        @$star = $this->db->where('id',$r['star'])->get('star')->row()->name;
			        @$country = $this->db->where('countryid',$r['country'])->get('country')->row()->country;
			        @$state = $this->db->where('id',$r['state'])->get('state')->row()->statename;
			        @$city = $this->db->where('id',$r['city'])->get('city')->row()->city;
			        @$image  = $this->db->where('status',1)->where('userid',$r['id'])->get('profile_images')->row()->image_name;
	                if($image){
	                    $profile_image = "https://srisubamangalyammatrimony.com/uploads/".$image;
	                } else {
	                    $profile_image = '';
	                }
			
			        @$dob      = date('Y-m-d',strtotime(@$r['date_of_birth']));
	                $age      = (date('Y') - date('Y',strtotime($dob)));
	        
	                $in_data['result'] = 'Success';
	                $in_data['id'] = $r['id'];
	                $in_data['name'] = $r['name'];
	                $in_data['user_id'] = $r['userid'];
	                $in_data['mid'] = $r['mid'];
	                $in_data['age'] = $age;
	                $in_data['height'] = $r['height'];
	                $in_data['education'] = $r['education'];
	                $in_data['city'] = $city;
	                $in_data['state'] = $state;
	                $in_data['country'] = $country;
	                $in_data['raasi'] = $raasi;
	                $in_data['star'] = $star;
	                $in_data['profile_image'] = $profile_image;
	                if($total_count == $k) {
                        $in_data['start_from'] = $starts;
                    } else {
                        $in_data['start_from'] = '';
                    }
	        
	                $ins[] = $in_data;
	                $k++;
	            }
	            
	        } else {
	            $in_data['result'] = 'Failed';
	            $in_data['id'] = '';
	            $in_data['name'] = '';
	            $in_data['user_id'] = '';
	            $in_data['mid']='';
	            $in_data['age'] = '';
	            $in_data['height'] = '';
	            $in_data['education'] = '';
	            $in_data['city'] = '';
	            $in_data['state'] = '';
	            $in_data['country'] = '';
	            $in_data['raasi'] = '';
	            $in_data['star'] = '';
	            $in_data['profile_image'] = '';
	            $in_data['start_from'] = '';
	        
	            $ins[] = $in_data;
	        }
	    }
	} else {
	            $in_data['result'] = 'Failed';
	            $in_data['id'] = '';
	            $in_data['name'] = '';
	            $in_data['user_id'] = '';
	            $in_data['age'] = '';
	            $in_data['height'] = '';
	            $in_data['education'] = '';
	            $in_data['city'] = '';
	            $in_data['state'] = '';
	            $in_data['country'] = '';
	            $in_data['raasi'] = '';
	            $in_data['star'] = '';
	            $in_data['profile_image'] = '';
	            $in_data['start_from'] = '';
	        
	            $ins[] = $in_data;  
	}
	
	echo json_encode($ins);
}


public function interest_list_status()
{
    $userid     = $this->input->post('id');
    $partnerid  = $this->input->post('partnerid');
    
    @$interest_status = $this->db->where('partnerid',$userid)->where('userid',$partnerid)->get('interest_list')->row()->interest_status;
    if($interest_status) {
        if($interest_status == 1) {
            $res['interest_status'] = 'Waiting';
        } else if($interest_status == 0) {
            $res['interest_status'] = 'Rejected';
        }  else {
            $res['interest_status'] = 'Accepted';
        }
        
    } else {
        $res['interest_status'] = 'No';
    }
    
    
    echo json_encode($res);
    
}

public function interest_status_update()
{
    $userid     = $this->input->post('id');
    $partnerid  = $this->input->post('partnerid');
    $status     = $this->input->post('status');
    
    @$datas = $this->db->where('partnerid',$userid)->where('userid',$partnerid)->get('interest_list')->num_rows();
	
	
	if($datas > 0) {
	    $view_data = array('accept_date' =>date('Y-m-d'),
                           'last_update' => date('Y-m-d H:i:s'),
                           'interest_status' => $status
                          );
                          
        $results = $this->db->where('partnerid',$userid)->where('userid',$partnerid)->update('interest_list',$view_data);
        
        if($results) {
	        $res['result']  = 'Success';
	    }
	    else {
	        $res['result']  = 'Failed';
	    }
	    
	}
	else {
        $res['result']  = 'Failed';
	}
	
	
	echo json_encode($res);

    
}



public function profile_image()
{
    $json = json_decode(file_get_contents('php://input'),true);
    $userid       = $json["userid"];
   
    $imageName = time().'.png';
    
    $imageList = $json["image"];
    $date_time  = date("Y-m-d h:i:sa");
    if ($imageList) {
    
    	
	      		$decodedImage = base64_decode("$imageList");
	      		$return = file_put_contents("upload/".$imageName, $decodedImage);
	      		$data = array(
                'image_name'     => $imageName,
                'userid'         => $userid,
                'added_datetime' => $date_time
                );
    @$userids =  $this->db->order_by('id','desc')->where('userid', $userid)->get('user_profile_images')->row()->userid;	
    
    $profile_image = "http://indianmatrimony.co/upload/".$imageName;
    
		if(!empty($userids)){			
	    	$result = $this->db->where('userid', $userid)->update('user_profile_images', $data);
		
		} else {
		    $result = $this->db->insert('user_profile_images',$data);
		}
		
    	if($result)
    	{
    	   $res['result'] = 'Success';
    	   $res['image']  = $profile_image;
    	}
    	else
    	{
    	   $res['result'] = "Failed"; 
    	   $res['image']  = '';
    	}
    	
    } else{
    	$res['result'] = 'No Image';
    	$res['image']  = '';
        
    }
 
    
  
    echo json_encode($res);
}


public function user_profile()
{
    $gender = $this->input->post('gender');
    
    if($gender == 'male')
    {
        $genders = 'female';
        $g_image  = 'noimage-female.png';
    }
    else
    {
        $genders = 'male';
        $g_image  = 'noimage-male.png';
    }
    
    $checkdata = $this->db->where('gender',$genders)->where('usertype','free_user')->where('status >',0)->where('mobile_verification_status',2)->get('free_user')->result_array();
    
    
    if($checkdata) 
    {
       foreach($checkdata as $data) {
    
       $dob      = date('Y-m-d',strtotime($data['date_of_birth']));
	   $age      = (date('Y') - date('Y',strtotime($dob)));
	   
	   $religions = $this->db->select('id')->where('religion',$data['religionid'])->get('religion')->row()->id;
	   
	   @$image  = $this->db->select('image_name')->where('status',1)->where('userid',$data['userid'])->get('user_profile_images')->row()->image_name;
	   if($image){
	   
	        $profile_image = "http://indianmatrimony.co/upload/".$image;
	   
	   }
	   else {
	      $profile_image = "http://indianmatrimony.co/uploads/gallery/".$g_image; 
	   }
	   
	   $gall = $this->db->where('userid',$data['userid'])->where('status',1)->get('photos')->result_array();
	   
	   $test = array();
       $url = "http://indianmatrimony.co/photos/";
       foreach($gall as $k){
	        array_push($test, $url.$k['file_name']);
       }
       
       if($data['caste_nobar']=='Yes')
       {
            $caste_nobar = 'Caste Nobar' ;
       }
       else
       {
            $caste_nobar = '' ; 
       }
       
            
       $res['result']                     = 'Success';
       $res['id']                         = $data['id'];
       $res['userid']                     = $data['userid'];
       $res['emailid']                    = $data['emailid'];
       $res['password']                   = $data['password'];
       $res['name']                       = $data['name'];
       $res['last_name']                  = $data['last_name'];
       $res['gender']                     = $data['gender'];
       $res['onbehalf']                   = $data['onbehalf'];
       $res['date_of_birth']              = $data['date_of_birth'];
       $res['age']                        = $age;
       $res['maritalstatus']              = $data['maritalstatus'];
       $res['no_of_child']                = $data['no_of_child'];
       $res['religionid']                 = $religions;
       $res['religion']                   = $data['religionid'];
       $res['caste']                      = $data['caste'];
       $res['subcaste']                   = $data['subcaste'];
       $res['caste_nobar']                = $caste_nobar;
       $res['gothram']                    = $data['gothram'];
       $res['astro']                      = $data['astro'];
       $res['star']                       = $data['star'];
       $res['mother_tongue']              = $data['mother_tongue'];
       $res['dhosam']                     = $data['dhosam'];
       $res['dhosam_type']                = $data['dhosam_type'];
       $res['citizenship']                = $data['citizenship'];
       $res['work_location']              = $data['work_location'];
       $res['state']                      = $data['state'];
       $res['city']                       = $data['city'];
       $res['mobileno']                   = $data['mobileno'];
       $res['height']                     = $data['height'];
       $res['weight']                     = $data['weight'];
       $res['eating_habits']              = $data['eating_habits'];
       $res['drinking_habits']            = @$data['drinking_habits'];
       $res['smoking_habits']             = @$data['smoking_habits'];
       $res['father_occupation']          = $data['father_occupation'];
       $res['mother_occupation']          = $data['mother_occupation'];
       $res['no_of_brother']              = $data['no_of_brother'];
       $res['no_of_sister']               = $data['no_of_sister'];
       $res['noof_brother_married']       = $data['noof_brother_married'];
       $res['noof_sister_married']        = $data['noof_sister_married'];
       $res['body_type']                  = $data['body_type'];
       $res['complexion']                 = $data['complexion'];
       $res['family_values']              = $data['family_values'];
       $res['family_type']                = $data['family_type'];
       $res['family_status']              = $data['family_status'];
       $res['disability']                 = $data['disability'];
       $res['usertype']                   = $data['usertype'];
       $res['education']                  = $data['education'];
       $res['employed_in']                = $data['employed_in'];
       $res['occupation']                 = $data['occupation'];
       $res['currency']                   = $data['currency'];
       $res['currency_value']             = $data['currency_value'];
       $res['about_me']                   = $data['about_me'];
       $res['expectation']                = $data['expectation'];
       $res['profile_image']              = $profile_image;
       $res['gallery_image']              = $test;
       
       $ress[]                            = $res;
        
       }
    }
    else
    {
        $test = array();
       $res['result']                     = 'Failed';
       $res['id']                         = '';
       $res['userid']                     = '';
       $res['emailid']                    = '';
       $res['password']                   = '';
       $res['name']                       = '';
       $res['last_name']                  = '';
       $res['gender']                     = '';
       $res['onbehalf']                   = '';
       $res['date_of_birth']              = '';
       $res['age']                        = '';
       $res['maritalstatus']              = '';
       $res['no_of_child']                = '';
       $res['religionid']                 = '';
       $res['religion']                   = '';
       $res['caste']                      = '';
       $res['subcaste']                   = '';
       $res['caste_nobar']                = '';
       $res['gothram']                    = '';
       $res['astro']                      = '';
       $res['star']                       = '';
       $res['mother_tongue']              = '';
       $res['dhosam']                     = '';
       $res['dhosam_type']                = '';
       $res['citizenship']                = '';
       $res['work_location']              = '';
       $res['state']                      = '';
       $res['city']                       = '';
       $res['mobileno']                   = '';
       $res['height']                     = '';
       $res['weight']                     = '';
       $res['eating_habits']              = '';
       $res['drinking_habits']            = '';
       $res['smoking_habits']             = '';
       $res['father_occupation']          = '';
       $res['mother_occupation']          = '';
       $res['no_of_brother']              = '';
       $res['no_of_sister']               = '';
       $res['noof_brother_married']       = '';
       $res['noof_sister_married']        = '';
       $res['body_type']                  = '';
       $res['complexion']                 = '';
       $res['family_type']                = '';
       $res['family_values']              = '';
       $res['family_status']              = '';
       $res['disability']                 = '';
       $res['usertype']                   = '';
       $res['education']                  = '';
       $res['employed_in']                = '';
       $res['occupation']                 = '';
       $res['currency']                   = '';
       $res['currency_value']             = '';
       $res['about_me']                   = '';
       $res['expectation']                = '';
       $res['profile_image']              = '';
       $res['gallery_image']              = $test;
    }
    echo json_encode($ress);
}

public function payment_update()
{
    $data['date'] = date('Y-m-d');
    $data['member_id'] = $this->input->post('id');
    $data['amount'] = $this->input->post('amount');
    $data['plan_id'] = $this->input->post('plan_id');
    $data['payment_id'] = $this->input->post('payment_id');
    $data['created_at'] = date('Y-m-d H:i:s');
    
    
    $res = $this->db->insert('payment_details',$data);
    
    if($res) {
        $plan = $this->db->where('id',$this->input->post('plan_id'))->get('plans')->row()->name;
        $validity = $this->db->where('id',$this->input->post('plan_id'))->get('plans')->row()->validity;
        $newDate = Date('Y-m-d', strtotime(''.$validity.' days'));
        $this->db->where('id',$this->input->post('id'))->update('free_user',array('plan'=>$plan,'plan_validity'=>$newDate));
        $this->db->where('mem_id',$data['member_id'])->delete('view_mobile_details');
        $ress['result'] = 'Success';
    } else {
        $ress['result'] = 'Failed';
    }
    
    echo json_encode($ress);
}

public function view_mobile_details()
{
    $id = $this->input->post('id');
    $partner_id = $this->input->post('partner_id');
    $type = $this->input->post('type');
    $check_data = $this->db->where('id',$id)->get('free_user')->row();
    
    $plan = $check_data->plan;
    $validity = $check_data->plan_validity;
    
    if($validity > date('Y-m-d')) {
        
        $mob_total = $this->db->where('name',$plan)->get('plans')->row()->mobileno;
        $tot = $this->db->where('mem_id',$id)->group_by('partner_id')->get('view_mobile_details')->num_rows();
        
        if($tot < $mob_total) {
    
        $value = $this->db->where('id',$partner_id)->get('free_user')->row()->$type;
    
    // echo $value; exit;
    
    $data['mem_id'] = $id;
    $data['date'] = date('Y-m-d');
    $data['partner_id'] = $partner_id;
    $data['type'] = $type;
    
    $res = $this->db->insert('view_mobile_details',$data);
    
    if($res) {
        $ress['result'] = 'Success';
        $ress['value'] = $value;
    } else {
        $ress['result'] = 'Failed';
        $ress['value'] = '';
    }
    } else {
         $ress['result'] = 'Failed';
         $ress['value'] = 'View Limit Closed';
    }
    } else {
        $ress['result'] = 'Failed';
        $ress['value'] = 'Plan Validity Closed';
    }
    
    echo json_encode($ress);
    
}

public function get_mobile_data()
{
    $total=0;
    $id = $this->input->post('id');
    $plan = $this->db->where('id',$id)->get('free_user')->row()->plan;
    $total = $this->db->where('name',$plan)->get('plans')->row()->mobileno;
   // echo $this->db->last_query(); exit;
    $data = $this->db->where('mem_id',$id)->group_by('partner_id')->get('view_mobile_details')->num_rows();
    
    if($data) {
        $res['result'] = 'Success';
        $res['total'] = $total;
        $res['count'] = $data;
    } else {
        $res['result'] = 'Success';
        $res['total'] = $total;
        $res['count'] = 0;
    }
    
    echo json_encode($res);
}

public function view_mobilelist()
{
    $id = $this->input->post('id');
    @$start_from1 = $this->input->post('start_from');
    $limit = 10;
    
    $total_rows = $this->db->where('mem_id',$id)->group_by('partner_id')->get('view_mobile_details')->num_rows();
    if($start_from1 != '') {
        $start_from = $start_from1;
        $this->db->order_by('id','asc')->limit($limit,$start_from);
    } else {
        $start_from = 0;
    }
    $total_count = $this->db->where('mem_id',$id)->group_by('partner_id')->get('view_mobile_details')->num_rows();
    if($start_from1 != '') {
        $start_from = $start_from1;
        $this->db->order_by('id','asc')->limit($limit,$start_from);
    } else {
        $start_from = 0;
    }
    $data = $this->db->where('mem_id',$id)->group_by('partner_id')->get('view_mobile_details')->result_array();
    if($total_count == $limit) {
        
        $starts1 = number_format($start_from) + number_format($limit);
        if($total_rows > $starts1) {
            $starts = $starts1;
        } else {
        $starts = '';
    }
        
    } else {
        $starts = '';
    }
   // print_r($data); exit;
    if($data) {
        $k=1;
        foreach($data as $r) {
            $arr2 = str_split($r['partner_id'], 3); 
            //print_r($arr2); exit;
            if($arr2[0] == 'SSM'){
                $result = $this->db->where('userid',$r['partner_id'])->get('free_user')->result_array();
            } else {
                $result = $this->db->where('id',$r['partner_id'])->get('free_user')->result_array();    
            }
            
            
           // echo $this->db->last_query(); exit;
            
        foreach($result as $r) {
            
                    @$raasi = $this->db->where('id',$r['raasi'])->get('raasi')->row()->name;
                    @$star = $this->db->where('id',$r['star'])->get('star')->row()->name;
                    @$country = $this->db->where('countryid',$r['country'])->get('country')->row()->country;
                    @$state = $this->db->where('id',$r['state'])->get('state')->row()->statename;
                    @$city = $this->db->where('id',$r['city'])->get('city')->row()->city;
                    @$caste = $this->db->where('id',$r['caste'])->get('caste')->row()->caste;
                    @$subcaste = $this->db->where('id',$r['subcaste'])->get('subcaste')->row()->subcaste;
                    @$dosham = $this->db->where('id',$r['dhosam_type'])->get('dosham')->row()->dosham;
                    @$image  = $this->db->where('status',1)->where('userid',$r['id'])->get('profile_images')->row()->image_name;
                    if($image){
                        $profile_image = "https://srisubamangalyammatrimony.com/uploads/".$image;
                    } else {
                        $profile_image = '';
                    }
            
                    @$dob      = date('Y-m-d',strtotime(@$r['date_of_birth']));
                    @$age      = (date('Y') - date('Y',strtotime($dob)));
            
                    $vi_data['result'] = 'Success';
                    $vi_data['id'] = $r['id'];
                    $vi_data['mid'] = $r['mid'];
                    $vi_data['name'] = $r['name'];
                    $vi_data['user_id'] = $r['userid'];
                    $vi_data['age'] = $age;
                    $vi_data['height'] = $r['height'];
                    $vi_data['education'] = $r['education'];
                    $vi_data['city'] = $city;
                    $vi_data['state'] = $state;
                    $vi_data['country'] = $country;
                    $vi_data['raasi'] = $raasi;
                    $vi_data['star'] = $star;
                    $vi_data['caste'] = $caste;
                    $vi_data['subcaste'] = $subcaste;
                    $vi_data['dosham'] = $dosham;
                    $vi_data['currency_value'] = $r['currency_value'];
                    $vi_data['profile_image'] = $profile_image;
                    if($total_count == $k) {
                        $vi_data['start_from'] = $starts;
                    } else {
                        $vi_data['start_from'] = '';
                    }
            
                    $views[] = $vi_data;
                    $k++;
                }
        }
    } else {
        
                $vi_data['result'] = 'Failed';
                $vi_data['id'] = '';
                $vi_data['mid'] = '';
                $vi_data['name'] = '';
                $vi_data['user_id'] = '';
                $vi_data['age'] = '';
                $vi_data['height'] = '';
                $vi_data['education'] = '';
                $vi_data['city'] = '';
                $in_data['state'] = '';
                $vi_data['country'] = '';
                $vi_data['raasi'] = '';
                $vi_data['star'] = '';
                $vi_data['caste'] = '';
                $vi_data['subcaste'] = '';
                $vi_data['dosham'] = '';
                $vi_data['currency_value'] = '';
                $vi_data['profile_image'] = '';
                $vi_data['start_from'] = '';
            
                $views[] = $vi_data;  
    }
    
    echo json_encode($views);
    
    
}


public function get_expectation()
{
    $exe = $this->db->get('expectation')->result_array();
    if($exe) {
        foreach($exe as $r) {
            $res['result'] = 'Success';
            $res['id'] = $r['id'];
            $res['name'] = $r['name'];
            
            $ress[] = $res;
        }
    } else {
            $res['result'] = 'Failed';
            $res['id'] = '';
            $res['name'] = '';
            
            $ress[] = $res;
    }
    
    echo json_encode($ress);
}

public function get_contact_details()
{
    $id = $this->input->post('id');
    $partner_id = $this->input->post('partner_id');
    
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
        $this->db->where('mem_id',$id)->where('partner_id',$partner_id)->where('type','All')->update('view_mobile_details',$data); 
    } else {
        $this->db->insert('view_mobile_details',$data);   
    }
     
    
    if($data) {
        foreach($datas as $r) {
            $res['result'] = 'Success';
            $res['mobileno'] = $r['mobileno'];
            $res['mobileno2'] = $r['mobileno2'];
            $res['emailid'] = $r['emailid'];
            $res['whatsapp_no'] = $r['whatsapp_no'];
            $res['address'] = $r['address'];
        }
    } else {
            $res['result'] = 'Failed';
            $res['mobileno'] = '';
            $res['mobileno2'] = '';
            $res['emailid'] = '';
            $res['whatsapp_no'] = '';
            $res['address'] = '';
    }
    } else {
            $res['result'] = 'Failed';
            $res['mobileno'] = '';
            $res['mobileno2'] = '';
            $res['emailid'] = '';
            $res['whatsapp_no'] = '';
            $res['address'] = '';
    }
    echo json_encode($res);
    
}

public function search_by_userid()
{
    $user_id = $this->input->post('user_id');
   // var_dump($user_id);
   // exit();
    $id = $this->db->or_where('mid',$user_id)->or_where('userid',$user_id)->get('free_user')->row()->id;
  
    //$id = $this->db->or_where('mid',$user_id)->or_where('userid',$user_id)->get('free_user')->row()->id;
   
    $filename = $this->print_member($id);
    //var_dump($filename);
    //exit();
    $url = 'https://srisubamangalyammatrimony.com/pdf/';
    $result =$this->db->where('id',$id)->get('free_user')->result_array();
    //var_dump($result);
    //exit();
    if($result) 
    {
       foreach($result as $data) {
    
         $dob      = date('Y-m-d',strtotime($data['date_of_birth']));
	     $age      = (date('Y') - date('Y',strtotime($dob)));
         //$age = date_diff($dob, date_create('today'))->y;
	   
	     @$image  = $this->db->where('status',1)->where('userid',$data['id'])->get('profile_images')->row()->image_name;
	     if($image){
	         $profile_image = "https://srisubamangalyammatrimony.com/uploads/$image";
	     } else {
	         $profile_image = '';
	     }
	     
	     @$jathagam  = $this->db->where('status',1)->where('userid',$data['id'])->get('jathagam_images')->row()->image_name;
	     if($jathagam){
	         $jathagam_image = "https://srisubamangalyammatrimony.com/uploads/".$jathagam;
	     } else {
	         $jathagam_image = '';
	     }


      @$caste = $this->db->where('id',$data['caste'])->get('caste')->row()->caste;
      @$subcaste = $this->db->where('id',$data['subcaste'])->get('subcaste')->row()->subcaste;
      @$raasi = $this->db->where('id',$data['raasi'])->get('raasi')->row()->name;
      @$star = $this->db->where('id',$data['star'])->get('star')->row()->name;
      @$country = $this->db->where('countryid',$data['country'])->get('country')->row()->country;
      @$work_country = $this->db->where('countryid',$data['work_location'])->get('country')->row()->country;
      @$work_state = $this->db->where('id',$data['work_state'])->get('state')->row()->statename;
      @$state = $this->db->where('id',$data['state'])->get('state')->row()->statename;
      @$city = $this->db->where('id',$data['city'])->get('city')->row()->city;
      @$work_city = $this->db->where('id',$data['work_city'])->get('city')->row()->city;
      //$dosham = $this->db->where('id',$data['dhosam_type'])->get('dosham')->row()->dosham;
      $onbehalf = $this->db->where('id',$data['onbehalf'])->get('onbehalf')->row()->onbehalf;
      @$father_gothram = $this->db->where('id',$data['father_gothram'])->get('gotharam')->row()->gotharam;
      @$mother_caste = $this->db->where('id',$data['mother_caste'])->get('caste')->row()->caste;
      @$mother_gothram = $this->db->where('id',$data['mother_gothram'])->get('gotharam')->row()->gotharam;
      @$mother_subcaste = $this->db->where('id',$data['mother_subcaste'])->get('subcaste')->row()->subcaste;
      $expectation2 = array();
      $expectation1 = explode('||',@$data['expectation']);
      @$exp_count = count($expectation1);
      if($exp_count > 0) {
          for($k=0;$k<$exp_count;$k++) {
            @$expectation[] = $this->db->where('id',$expectation1[$k])->get('expectation')->row()->name;
          }
      }
      $exp = implode(',',$expectation);
      $assets2 = array();
      $assets1 = explode('||',@$data['assets']);
      
      $assets = implode(',',$assets1);   
    //   $dhosam = $this->db->where('id',$dhosam_type[$i])->get('dosham')->row()->dosham;
        @$dhosam = $this->db->where('id',$data['dhosam_type'])->get('dosham')->row()->dosham;
        $onbehalfs['id'] = $data['onbehalf'];
        $onbehalfs['onbehalf'] = $onbehalf;
        $work_locations['id']   = $data['work_location'];
        $work_locations['country'] = $work_country;
        $work_states['id'] = $data['work_state'];
        $work_states['state'] = $work_state;
        $work_citys['id'] = $data['work_city'];
        $work_citys['city'] = $work_city;
        $castes['id'] = $data['caste'];
        $castes['caste'] = $caste;
        $subcastes['id'] = $data['subcaste'];
        $subcastes['subcaste'] = $subcaste;
        $father_gothrams['id'] = $data['father_gothram'];
        $father_gothrams['father_gothram'] = $father_gothram;
        $mother_castes['id'] = $data['mother_caste'];
        $mother_castes['caste'] = $mother_caste;
        $mother_subcastes['id'] = $data['mother_subcaste'];
        $mother_subcastes['subcaste'] = $mother_subcaste;
        $mother_gothrams['id'] = $data['mother_gothram'];
        $mother_gothrams['father_gothram'] = $mother_gothram;
        $countrys['id']   = $data['country'];
        $countrys['country'] = $country;
        $states['id'] = $data['state'];
        $states['state'] = $state;
        $citys['id'] = $data['city'];
        $citys['city'] = $city;
        $raasis['id']   = $data['raasi'];
        $raasis['raasi'] = $raasi;
        $stars['id'] = $data['star'];
        $stars['star'] = $star;
        $dhosams['id'] = $data['dhosam_type'];
        $dhosams['city'] = $dhosam;
        
       
       $res['result']                     = 'Success';
       $res['id']                         = $data['id'];
       $res['reg_date']                   = date('d-m-Y',strtotime($data['date']));
       $res['userid']                     = $data['userid'];
        $res['mid']                     = $data['mid'];
       $res['emailid']                    = $data['emailid'];
       $res['mobileno']                   = $data['mobileno'];
       $res['password']                   = $data['password'];
       $res['confirm_password']           = $data['confirm_password'];
       $res['name']                       = $data['name'];
       $res['gender']                     = $data['gender'];
       $res['birth_time']                 = $data['birth_time'];
       $res['birth_city']                 = $data['birth_city'];
       $res['onbehalf']                   = $onbehalfs;
       $res['date_of_birth']              = $data['date_of_birth'];
       $res['age']                        = $age;
       $res['maritalstatus']              = $data['maritalstatus'];
       $res['no_of_child']                = $data['no_of_child'];
       $res['mobileno2']                  = $data['mobileno2'];
       $res['whatsapp_no']                = $data['whatsapp_no'];
       $res['education']                  = $data['education'];
       $res['education_detail']           = $data['education_detail'];
       $res['employment']                 = $data['employment'];
       $res['occupation']                 = $data['occupation'];
       $res['company_name']               = $data['company_name'];
       $res['currency_value']             = $data['currency_value'];
       $res['work_location']              = $work_locations;
       $res['work_state']                 = $work_states;
       $res['work_city']                  = $work_citys;
       $res['height']                     = $data['height'];
       $res['weight']                     = $data['weight'];
       $res['body_type']                  = $data['body_type'];
       $res['complexion']                 = $data['complexion'];
       $res['disability']                 = $data['disability'];
       $res['father_name']                = $data['father_name'];
       $res['father_status']              = $data['father_status'];
       $res['caste']                      = $castes;
       $res['subcaste']                   = @$subcastes;
       $res['father_gothram']             = @$father_gothrams;
       $res['father_occupation']          = $data['father_occupation'];
       $res['mother_name']                = $data['mother_name'];
       $res['mother_status']              = $data['mother_status'];
       $res['mother_caste']               = $mother_castes;
       $res['mother_subcaste']            = $mother_subcastes;
       $res['mother_occupation']          = $data['mother_occupation'];
       $res['mother_gothram']             = $mother_gothrams;
       $res['no_of_siblings']             = $data['no_of_siblings'];
       $res['no_of_siblings_married']     = $data['no_of_siblings_married'];
       $res['family_origin']              = $data['family_origin'];
       $res['family_type']                = $data['family_type'];
       $res['assets']                     = $assets;
       $res['gold_details']               = $data['gold_details'];
       $res['address']                    = $data['address'];
       $res['country']                    = $countrys;
       $res['state']                      = $states;
       $res['city']                       = $citys;
       $res['village']                    = $data['village'];
       $res['language']                   = $data['language'];
       $res['dasa']                       = $data['dasa'];
       $res['birth_year']                 = $data['birth_year'];
       $res['birth_month']                = $data['birth_month'];
       $res['birth_date']                 = $data['birth_date'];
       $res['raasi']                      = $raasis;
       $res['star']                       = $stars;
       $res['laknam']                     = $data['laknam'];
       $res['dhosam_type']                = $dhosams;
       $res['branch_id']                  = $data['branch_id'];
       $res['branch_name']                = $data['branch_name'];
       $res['branch_address']             = $data['branch_address'];
       $res['branch_contactno']           = $data['branch_contactno'];
       $res['url']                        = $url;
       $res['expectation']                = $exp;
       $res['filename']                   = $filename;
       $res['profile_image']              = $profile_image;
       $res['jathagam_image']             = $jathagam_image;

       $ress['details']                   = $res;
        
       }
       
       @$horoscope = $this->db->where('member_id',$id)->get('member_horoscope')->result_array();
       if($horoscope) {
           foreach($horoscope as $row) {
               
                $rasi_1 = explode('||',$row['rasi_1']);
                $rasi_2 = explode('||',$row['rasi_2']);
                $rasi_3 = explode('||',$row['rasi_3']);
                $rasi_4 = explode('||',$row['rasi_4']);
                $rasi_5 = explode('||',$row['rasi_5']);
                $rasi_6 = explode('||',$row['rasi_6']);
                $rasi_7 = explode('||',$row['rasi_7']);
                $rasi_8 = explode('||',$row['rasi_8']);
                $rasi_9 = explode('||',$row['rasi_9']);
                $rasi_10 = explode('||',$row['rasi_10']);
                $rasi_11 = explode('||',$row['rasi_11']);
                $rasi_12 = explode('||',$row['rasi_12']);
                $amsam_1 = explode('||',$row['amsam_1']);
                $amsam_2 = explode('||',$row['amsam_2']);
                $amsam_3 = explode('||',$row['amsam_3']);
                $amsam_4 = explode('||',$row['amsam_4']);
                $amsam_5 = explode('||',$row['amsam_5']);
                $amsam_6 = explode('||',$row['amsam_6']);
                $amsam_7 = explode('||',$row['amsam_7']);
                $amsam_8 = explode('||',$row['amsam_8']);
                $amsam_9 = explode('||',$row['amsam_9']);
                $amsam_10 = explode('||',$row['amsam_10']);
                $amsam_11 = explode('||',$row['amsam_11']);
                $amsam_12 = explode('||',$row['amsam_12']);
                
                $hor['raasi_1'] = implode(',',$rasi_1);
                $hor['raasi_2'] = implode(',',$rasi_2);
                $hor['raasi_3'] = implode(',',$rasi_3);
                $hor['raasi_4'] = implode(',',$rasi_4);
                $hor['raasi_5'] = implode(',',$rasi_5);
                $hor['raasi_6'] = implode(',',$rasi_6);
                $hor['raasi_7'] = implode(',',$rasi_7);
                $hor['raasi_8'] = implode(',',$rasi_8);
                $hor['raasi_9'] = implode(',',$rasi_9);
                $hor['raasi_10'] = implode(',',$rasi_10);
                $hor['raasi_11'] = implode(',',$rasi_11);
                $hor['raasi_12'] = implode(',',$rasi_12);
                $hor['amsam_1'] = implode(',',$amsam_1);
                $hor['amsam_2'] = implode(',',$amsam_2);
                $hor['amsam_3'] = implode(',',$amsam_3);
                $hor['amsam_4'] = implode(',',$amsam_4);
                $hor['amsam_5'] = implode(',',$amsam_5);
                $hor['amsam_6'] = implode(',',$amsam_6);
                $hor['amsam_7'] = implode(',',$amsam_7);
                $hor['amsam_8'] = implode(',',$amsam_8);
                $hor['amsam_9'] = implode(',',$amsam_9);
                $hor['amsam_10'] = implode(',',$amsam_10);
                $hor['amsam_11'] = implode(',',$amsam_11);
                $hor['amsam_12'] = implode(',',$amsam_12);
                
                $ress['horoscope'] = $hor;
           
           }
       } else {
                $hor['raasi_1'] = '';
                $hor['raasi_2'] = '';
                $hor['raasi_3'] = '';
                $hor['raasi_4'] = '';
                $hor['raasi_5'] = '';
                $hor['raasi_6'] = '';
                $hor['raasi_7'] = '';
                $hor['raasi_8'] = '';
                $hor['raasi_9'] = '';
                $hor['raasi_10'] = '';
                $hor['raasi_11'] = '';
                $hor['raasi_12'] = '';
                $hor['amsam_1'] = '';
                $hor['amsam_2'] = '';
                $hor['amsam_3'] = '';
                $hor['amsam_4'] = '';
                $hor['amsam_5'] = '';
                $hor['amsam_6'] = '';
                $hor['amsam_7'] = '';
                $hor['amsam_8'] = '';
                $hor['amsam_9'] = '';
                $hor['amsam_10'] = '';
                $hor['amsam_11'] = '';
                $hor['amsam_12'] = '';
                
                $ress['horoscope'] = $hor;
       }
    }
    else
    {
        
       $res['result']                     = 'Failed';
       $res['id']                         = '';
       $res['userid']                     = '';
        $res['mid']                       =''; 
       $res['emailid']                    = '';
       $res['password']                   = '';
       $res['confirm_password']           = '';
       $res['name']                       = '';
       $res['gender']                     = '';
       $res['birth_time']                 = '';
       $res['birth_city']                 = '';
       $res['onbehalf']                   = '';
       $res['date_of_birth']              = '';
       $res['age']                        = '';
       $res['maritalstatus']              = '';
       $res['no_of_child']                = '';
       $res['mobileno2']                  = '';
       $res['whatsapp_no']                = '';
       $res['education']                  = '';
       $res['education_detail']           = '';
       $res['employment']                 = '';
       $res['occupation']                 = '';
       $res['company_name']               = '';
       $res['currency_value']             = '';
       $res['work_location']              = '';
       $res['work_state']                 = '';
       $res['work_city']                  = '';
       $res['height']                     = '';
       $res['weight']                     = '';
       $res['body_type']                  = '';
       $res['complexion']                 = '';
       $res['disability']                 = '';
       $res['father_name']                = '';
       $res['father_status']              = '';
       $res['caste']                      = '';
       $res['subcaste']                   = '';
       $res['father_gothram']             = '';
       $res['father_occupation']          = '';
       $res['mother_name']                = '';
       $res['mother_status']              = '';
       $res['mother_caste']               = '';
       $res['mother_subcaste']            = '';
       $res['mother_occupation']          = '';
       $res['mother_gothram']             = '';
       $res['no_of_siblings']             = '';
       $res['no_of_siblings_married']     = '';
       $res['family_origin']              = '';
       $res['family_type']                = '';
       $res['assets']                     = '';
       $res['gold_details']               = '';
       $res['address']                    = '';
       $res['country']                    = '';
       $res['state']                      = '';
       $res['city']                       = '';
       $res['village']                    = '';
       $res['language']                   = '';
       $res['dasa']                       = '';
       $res['birth_year']                 = '';
       $res['birth_month']                = '';
       $res['birth_date']                 = '';
       $res['raasi']                      = '';
       $res['star']                       = '';
       $res['laknam']                     = '';
       $res['dhosam_type']                = '';
       $res['branch_id']                  = '';
       $res['branch_name']                = '';
       $res['branch_address']             = '';
       $res['branch_contactno']           = '';
       $res['url']                        = '';
       $res['expectation']                = '';
       $res['filename']                   = '';
       $res['profile_image']              = '';
       $res['jathagam_image']             = '';
    }
    echo json_encode($ress);
}

public function get_playerid()
{
    $id = $this->input->post('id');
    //var_dump($id);
    $this->db->where('id', $id);
    $query = $this->db->get('free_user');
    $get_all= $query->row();
    
    if(isset($get_all))
    {
    $get_playerid = $get_all->player_id;
    $ress['result'] = 'Success';
    $ress['player_id']=$get_playerid;
    } 
    else{
    $ress['result'] = 'Success';
    $ress['player_id']="";
    }
    
    echo json_encode($ress);
    
}

}