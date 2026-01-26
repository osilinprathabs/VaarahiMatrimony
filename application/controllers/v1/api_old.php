<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Api extends CI_Controller {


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

        $basic['marital_status'] = $mari2;
    }

    $getlang = $this->db->where('status',1)->get('language')->result_array();
    
    if($getlang)
    {
        foreach($getlang as $gl)
        {
            $lang1['result']   = 'Yes';
            $lang1['id']       = $gl['id'];
            $lang1['language'] = $gl['language'];
            $lang2[]          = $lang1;
        }
    }
    else
    {
        $lang1['result']   = 'No';
        $lang1['id']       = '';
        $lang1['language'] = '';
        $lang2[]          = $lang1;
    }

    $basic['language'] = $lang2;
    
    echo json_encode($basic);
    
    
    
}




public function resgister_for()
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
    
    echo json_encode($ress);
}

public function get_religion()
{
    
    $gets = $this->db->where('status',1)->get('religion')->result_array();
    
    if($gets)
    {
        foreach($gets as $row)
        {
            $res['result']   = 'Yes';
            $res['id']       = $row['id'];
            $res['religion'] = $row['religion'];
            $ress[]          = $res;
        }
    }
    else
    {
        $res['result']   = 'No';
        $res['id']       = '';
        $res['religion'] = '';
        $ress[]          = $res;
    }
    
    echo json_encode($ress);
}

public function get_caste()
{
    $religion = $this->input->post('religion');
    
    $gets = $this->db->where('status',1)->where('religion',$religion)->get('caste')->result_array();
    
    if($gets)
    {
        foreach($gets as $row)
        {
            $res['result']   = 'Yes';
            $res['id']       = $row['id'];
            $res['religion'] = $row['religion'];
            $res['caste']    = $row['caste'];
            $ress[]          = $res;
        }
    }
    else
    {
        $res['result']   = 'No';
        $res['id']       = '';
        $res['religion'] = '';
        $res['caste']    = '';
        $ress[]          = $res;
    }
    
    echo json_encode($ress);
}

public function get_multiplecaste()
{
    $religion = explode(',',$this->input->post('religion'));
    
    if($religion[0]=='Any')
		{
		   $query = "SELECT * FROM `caste` ";
		}
		else {
		
		$count = count($religion);
		if($count==1)
		{
		    $query = "SELECT * FROM `caste` WHERE `religion` = '$religion[0]' ";
		}
		else
		{
		    $query = "SELECT * FROM `caste` WHERE ";
		   // $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$count;$i++)
            {
                if ($i == 0) {
                    $query .=" `religion` = '$religion[$i]' ";
                } else {
                    $query .="OR `religion` = '$religion[$i]' ";
                }
            
            }
            $query .=" ) ";
		}
		
		}
	$gets =	$this->db->query($query)->result_array();
    
    if($gets)
    {
        foreach($gets as $row)
        {
            $res['result']   = 'Yes';
            $res['id']       = $row['id'];
            $res['religion'] = $row['religion'];
            $res['caste']    = $row['caste'];
            $ress[]          = $res;
        }
    }
    else
    {
        $res['result']   = 'No';
        $res['id']       = '';
        $res['religion'] = '';
        $res['caste']    = '';
        $ress[]          = $res;
    }
    
    
    

    echo json_encode($ress);
}

public function get_subcaste()
{
    $caste = $this->input->post('caste');
    
    $gets = $this->db->where('status',1)->where('caste',$caste)->get('subcaste')->result_array();
    
   
    
    if($gets)
    {
        foreach($gets as $row)
        {
            $res['result']   = 'Yes';
            $res['id']       = $row['id'];
            $res['religion'] = $row['religion'];
            $res['caste']    = $row['caste'];
            $res['subcaste'] = $row['subcaste'];
            $ress[]          = $res;
        }
    }
    else
    {
        $res['result']   = 'No';
        $res['id']       = '';
        $res['religion'] = '';
        $res['caste']    = '';
        $res['subcaste'] = '';
        $ress[]          = $res;
    }
    
    echo json_encode($ress);
}

public function get_language()
{
    $getlang = $this->db->where('status',1)->get('language')->result_array();
    
    if($getlang)
    {
        foreach($getlang as $row)
        {
            $res['result']   = 'Yes';
            $res['id']       = $row['id'];
            $res['language'] = $row['language'];
            $ress[]          = $res;
        }
    }
    else
    {
        $res['result']   = 'No';
        $res['id']       = '';
        $res['language'] = '';
        $ress[]          = $res;
    }
    
    echo json_encode($ress);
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
    $getstar = $this->db->where('status',1)->get('star')->result_array();
    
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

public function get_education()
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
    
    echo json_encode($ress);
}

public function get_occupation()
{
    $getoccu = $this->db->where('status',1)->get('occupation')->result_array();
    
    if($getoccu)
    {
        foreach($getoccu as $row)
        {
            $res['result']      = 'Yes';
            $res['id']          = $row['id'];
            $res['occupation']  = $row['occupation'];
            $ress[]             = $res;
        }
    }
    else
    {
        $res['result']      = 'No';
        $res['id']          = '';
        $res['occupation']  = '';
        $ress[]             = $res;
    }
    
    echo json_encode($ress);
}

public function get_currency()
{
    $getcurr = $this->db->where('status',1)->get('currency')->result_array();
    
    if($getcurr)
    {
        foreach($getcurr as $row)
        {
            $res['result']   = 'Yes';
            $res['id']       = $row['id'];
            $res['currency'] = $row['currency'];
            $ress[]          = $res;
        }
    }
    else
    {
        $res['result']   = 'No';
        $res['id']       = '';
        $res['currency'] = '';
        $ress[]          = $res;
    }
    
    echo json_encode($ress);
}

public function get_currency_value()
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

public function get_multiplecity()
{
    $stateid = explode(',',$this->input->post('stateid'));
    
        if($stateid[0]=='Any')
		{
		   $query = "SELECT * FROM `city` ";
		}
		else {
		
		$count = count($stateid);
		if($count==1)
		{
		    $query = "SELECT * FROM `city` WHERE `stateid` = '$stateid[0]' ";
		}
		else
		{
		    $query = "SELECT * FROM `city` WHERE ";
		   // $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$count;$i++)
            {
                if ($i == 0) {
                    $query .=" `stateid` = '$stateid[$i]' ";
                } else {
                    $query .="OR `stateid` = '$stateid[$i]' ";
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
            $res['name']     = $row['city'];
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

public function login()
{
    $email      = $this->input->post('email');
    $password   = $this->input->post('password');
    
    $checkdata = $this->db->where('emailid',$email)->where('password',$password)->where('status',1)->get('free_user')->result_array();
    $checkdatas = $this->db->where('mobileno',$email)->where('password',$password)->where('status',1)->get('free_user')->result_array();
    
    if($checkdata) {
        $check_validate = $checkdata;
    } else {
        $check_validate = $checkdatas;
    }
    
    
    if($checkdata || $checkdatas) 
    {
       foreach($check_validate as $data) {
       $dob      = date('Y-m-d',strtotime($data['date_of_birth']));
	   $age      = (date('Y') - date('Y',strtotime($dob)));
	   
	   $religions = $this->db->select('id')->where('religion',$data['religionid'])->get('religion')->row()->id;
	   
	   
	 if($data['gender'] == 'male')
    {
        $g_image  = 'noimage-male.png';
    }
    else
    {
        $g_image  = 'noimage-female.png';
    }
	   
	   @$image  = $this->db->select('image_name')->where('userid',$data['userid'])->get('user_profile_images')->row()->image_name;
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
       
       if($data['mobile_verification_status']==2)
       {
         $status ='Verified';  
       }
       else
       {
         $status ='Pending';
       }
       
       $horoscope = $this->db->where('userid',$data['userid'])->get('horoscope')->result_array();
       
       if($horoscope)
       {
          $horoscope_status = 'Verified';
       }
       else
       {
          $horoscope_status = 'Pending';
       }
       
       $profile_images = $this->db->where('status',1)->where('userid',$data['userid'])->get('user_profile_images')->result_array();
       
       if($profile_images)
       {
          $profile_image_status = 'Verified';
       }
       else
       {
          $profile_image_status = 'Pending';
       }
       
       $preference = $this->db->where('profile_id',$data['userid'])->get('partner_pref')->result_array();
       
       if($preference)
       {
          $preference_status = 'Verified';
       }
       else
       {
          $preference_status = 'Pending';
       }
       
       $gallery = $this->db->where('userid',$data['userid'])->get('photos')->result_array();
       
       if($gallery)
       {
          $gallery_status = 'Verified';
       }
       else
       {
          $gallery_status = 'Pending';
       }
       
       if($data['status']==1)
       {
           $profile_status = 'Active';
       }
       else
       {
           $profile_status = 'Closed';
       }
       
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
       
       
       $res['result']                     = 'Login Sucess';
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
       $res['profile_status']             = $profile_status;
       $res['gallery_image']              = $test;
       $res['mobileverification_status']  = $status;
       $res['horoscope_status']           = $horoscope_status;
       $res['profile_image_status']       = $profile_image_status;
       $res['preference_status']          = $preference_status;
       $res['gallery_status']             = $gallery_status;
        
       }
    }
    else
    {
       $res['result']                     = 'Invalid Login';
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
       $res['gallery_image']              = '';
       $res['profile_status']             = '';
       $res['mobileverification_status']  = '';
       $res['horoscope_status']           = '';
       $res['profile_image_status']       = '';
       $res['preference_status']          = '';
       $res['gallery_status']             = '';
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

public function check_mobileno()
{
    $mobileno    = $_POST['mobileno'];
    
    $checkmob = $this->db->where('mobileno',$mobileno)->get('free_user')->result_array();
    
    if($checkmob)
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




public function profile_register()
{
    @$id      = $_POST['id'];
    $email    = $_POST['emailid'];
    $mobileno = $_POST['mobileno'];
    $height   = $_POST['height'];
    $otp 	  = random_string('numeric', 4); 
    $dob      = date('Y-m-d',strtotime($_POST['date_of_birth']));
	$age      = (date('Y') - date('Y',strtotime($dob)));
	
	if($id=='')
	{
	    $userid   = $this->get_userid();
	    $usertype = 'free_user';
	    $veify_status = 1;
	}
	else
	{
	    $userid   = $this->db->select('userid')->where('id',$id)->get('free_user')->row()->userid;
	    $usertype = $_POST['usertype'];
	    $veify_status = 2;
	}
	

	$heightid = $this->db->select('id')->where('height',$height)->get('height')->row()->id;
	
	$religion = $this->db->select('religion')->where('id',$_POST['religionid'])->get('religion')->row()->religion;
	
	@$work_locationid = $this->db->select('countryid')->where('country',$_POST['work_location'])->get('country')->row()->countryid;
	@$stateid = $this->db->select('id')->where('statename',$_POST['state'])->get('state')->row()->id;
    @$cityid = $this->db->select('id')->where('city',$_POST['city'])->get('city')->row()->id;
	
    
$data = array(
		'date'						 => date('Y-m-d'),
        'userid'					 => $userid, 		 
        'emailid'					 => $_POST['emailid'],
        'password'				 	 => $_POST['password'],		 
		'name'						 => $_POST['name'],
		'last_name'					 => $_POST['last_name'],
		'gender'					 => strtolower($_POST['gender']),
        'onbehalf'				 	 => $_POST['onbehalf'],		 
        'date_of_birth'	   			 => $dob,	
        'age'	   				     => $age,
        'maritalstatus'	   			 => $_POST['maritalstatus'],
        'no_of_child'		   		 => $_POST['no_of_child'], 		 
        'religion'		   			 => $_POST['religionid'], 
        'religionid'		   		 => $religion,
		'caste'					   	 => $_POST['caste'],          
        'subcaste'			   		 => $_POST['subcaste'],
        'caste_nobar'			   	 => $_POST['caste_nobar'],
        'gothram'				   	 => $_POST['gothram'],
        'astro'					   	 => $_POST['astro'],		 
		'star'					   	 => $_POST['star'],
		'mother_tongue' 			 => $_POST['mother_tongue'],
		'dhosam'					 => $_POST['dhosam'],
		'dhosam_type'			 	 => $_POST['dhosam_type'],
		'citizenship'			 	 => $_POST['citizenship'],
		'work_location'		 		 => $_POST['work_location'],
		'work_locationid'            => $work_locationid,
        'state'						 => $_POST['state'],
        'state_id'					 => $stateid,
        'city'						 => $_POST['city'],
        'city_id'					 => $cityid,
        'mobileno'				 	 => $_POST['mobileno'],
        'heightid'					 => $heightid,
        'height'					 => $_POST['height'],
        'weight'					 => $_POST['weight'],
        'eating_habits'              => htmlentities($_POST['eating_habits']),
        'drinking_habits'            => htmlentities($_POST['drinking_habits']),
        'smoking_habits'             => htmlentities($_POST['smoking_habits']),
        'father_occupation'          => $_POST['father_occupation'],
        'mother_occupation'          => $_POST['mother_occupation'],
        'no_of_brother'              => $_POST['no_of_brother'],
        'no_of_sister'               => $_POST['no_of_sister'],
        'noof_brother_married'       => $_POST['noof_brother_married'],
        'noof_sister_married'        => $_POST['noof_sister_married'],
        'body_type'                  => $_POST['body_type'],
        'complexion'                 => $_POST['complexion'],
		'family_status'    			 => $_POST['family_status'],
		'family_type'			 	 => $_POST['family_type'],
		'family_values'		 		 => $_POST['family_values'],
		'disability'			 	 => $_POST['disability'],
		'usertype'					 => $usertype,
		'education'					 => $_POST['education'],
		'employed_in'				 => $_POST['employed_in'],
		'occupation'				 => $_POST['occupation'],
		'currency'					 => $_POST['currency'],
		'currency_value'			 => $_POST['currency_value'],
		'about_me'				     => $_POST['about_me'],
		'expectation'				 => $_POST['expectation'],
		'install_type'				 => 'Mobile',
		'status'					 => 1,
		'mobile_verification_status' => $veify_status,
		'email_verification_status'	 => 2
	  	);
	
        
    $datas = $this->db->where('mobileno',$mobileno)->get('free_user')->num_rows();
	
	if($mobileno != '') {
    	if($datas>0)
    	{
    	    $result = $this->db->where('mobileno',$mobileno)->update('free_user',$data);
    	    $insertid = $id;
    	}
    	else
    	{
            $result = $this->db->insert('free_user',$data);
            $insertid = $this->db->insert_id();
    	}
	}
	
    if($result)
    {
       $dobs      = date('d-m-Y',strtotime($data['date_of_birth']));
	   $ages      = (date('Y') - date('Y',strtotime($dobs)));
	   
	   if($data['mobile_verification_status']==2)
       {
         $status ='Verified';  
       }
       else
       {
         $status ='Pending';
       }
       
       if($data['email_verification_status']==2)
       {
         $email_status ='Verified';  
       }
       else
       {
         $email_status ='Pending';
       }
       
       if($data['status']==1)
       {
         $profile_status ='Active';  
       }
       else
       {
         $profile_status ='Closed';
       }
       
      $horoscope = $this->db->where('userid',$data['userid'])->get('horoscope')->result_array();
       
       if($horoscope)
       {
          $horoscope_status = 'Verified';
       }
       else
       {
          $horoscope_status = 'Pending';
       }
       
       $profile_image = $this->db->where('status',1)->where('userid',$data['userid'])->get('user_profile_images')->result_array();
       
       if($profile_image)
       {
          $profile_image_status = 'Verified';
       }
       else
       {
          $profile_image_status = 'Pending';
       }
       
       $preference = $this->db->where('profile_id',$data['userid'])->get('partner_pref')->result_array();
       
       if($preference)
       {
          $preference_status = 'Verified';
       }
       else
       {
          $preference_status = 'Pending';
       }
       
       $gallery = $this->db->where('userid',$data['userid'])->get('photos')->result_array();
       
       if($gallery)
       {
          $gallery_status = 'Verified';
       }
       else
       {
          $gallery_status = 'Pending';
       }
       
       if($data['gender'] == 'male')
    {
        $g_image  = 'noimage-male.png';
    }
    else
    {
        $g_image  = 'noimage-female.png';
    }
	   
	   @$image  = $this->db->select('image_name')->where('userid',$data['userid'])->get('user_profile_images')->row()->image_name;
	   if($image){
	   
	        $profile_image = "http://indianmatrimony.co/upload/".$image;
	   
	   }
	   else {
	      $profile_image = "http://indianmatrimony.co/uploads/gallery/".$g_image; 
	   }
	   
	   @$gall = $this->db->where('userid',$data['userid'])->where('status',1)->get('photos')->result_array();
    	   
	   $test = array();
       $url = "http://indianmatrimony.co/photos/";
       foreach($gall as $k){
	        array_push($test, $url.$k['file_name']);
       }
       
       
       $res['results']                    = 'Success';
       $res['id']                         = $insertid;
       $res['userid']                     = $data['userid'];
       $res['emailid']                    = $data['emailid'];
       $res['password']                   = $data['password'];
       $res['name']                       = $data['name'];
       $res['last_name']                  = $data['last_name'];
       $res['gender']                     = $data['gender'];
       $res['onbehalf']                   = $data['onbehalf'];
       $res['date_of_birth']              = $dobs;
       $res['age']                        = $ages;
       $res['maritalstatus']              = $data['maritalstatus'];
       $res['no_of_child']                = $data['no_of_child'];
       $res['religion']                   = $data['religionid'];
       $res['religionid']                 = $data['religion'];
       $res['caste']                      = $data['caste'];
       $res['subcaste']                   = $data['subcaste'];
       $res['caste_nobar']                = $data['caste_nobar'];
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
       $res['gallery']                    = $test;
       $res['mobileverification_status']  = $status;
       $res['email_verification_status']  = $email_status;
       $res['profile_status']             = $profile_status;
       $res['horoscope_status']           = $horoscope_status;
       $res['profile_image_status']       = $profile_image_status;
       $res['preference_status']          = $preference_status;
       $res['gallery_status']             = $gallery_status;
       
    }
    else
    {
       $res['results']                    = 'Failed';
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
       $res['religion']                   = '';
       $res['religionid']                 = '';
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
       $res['gallery']                    = '';
       $res['mobileverification_status']  = '';
       $res['email_verification_status']  = '';
       $res['profile_status']             = '';
       $res['horoscope_status']           = '';
       $res['profile_image_status']       = '';
       $res['preference_status']          = '';
       $res['gallery_status']             = '';
      
    }
    
    echo json_encode($res);
    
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

public function forgot_verify()
{
    $mobile   = $_POST['mobileno'];
    
    @$datas  = $this->db->where('mobileno',$mobile)->get('free_user')->result_array();
    if(@$datas)
    {
    $emailid  = $this->db->select('emailid')->where('mobileno',$mobile)->get('free_user')->row()->emailid; 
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
    }
    else
    {
        $res['result'] = 'Invalid Number';
        $res['otp']    = '';
    }
  
    echo json_encode($res);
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

public function forgot_password_verify()
{
    $mobileno = $_POST['mobileno'];
    $otp      = $_POST['otp'];
    
    $result = $this->db->where('mobileno',$mobileno)->where('securitycode',$otp)->get('sendsms')->result_array();
    
    if($result)
    {
        $this->db->where('mobileno',$mobileno)->update('free_user',array('mobile_verification_status'=>2));
        $res['result'] = 'Verified';
    }
    else
    {
        $res['result'] = 'Failed';
    }
    
    echo json_encode($res);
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

public function send_sms($mobile,$code)
{
		$mobileno = str_replace(' ', '', $mobile);
		$mes='Welcome To Indian Matrimony, Your Security Code- '.$code;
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


public function partner_prefrence()
{
    
    $profile_id         = $this->input->post('profile_id');
	$p_age_min          = $this->input->post('p_age_min');
	$p_age_max          = $this->input->post('p_age_max');
	$p_height_min       = $this->input->post('p_height_min');
	$p_height_max       = $this->input->post('p_height_max');
	$p_marital_status   = $this->input->post('p_marital_status');
	$p_children         = $this->input->post('p_children');
	$p_physical_status  = $this->input->post('p_physical_status');
	$p_religion         = $this->input->post('p_religion');
	$p_mother_tounge    = $this->input->post('p_mother_tounge');
	$p_caste            = $this->input->post('p_caste');
	$p_star             = $this->input->post('p_star');
	$p_livingin         = $this->input->post('p_livingin');			
	$p_citizenship      = $this->input->post('p_citizenship');
	$p_high_degree      = $this->input->post('p_high_degree');
	$p_occupation       = $this->input->post('p_occupation');
	$p_complexion       = $this->input->post('p_complexion');
	$p_bodytype         = $this->input->post('p_bodytype');
	
	$p_height_min_id = $this->db->select('id')->where('height',$p_height_min)->get('height')->row()->id;
	$p_height_max_id = $this->db->select('id')->where('height',$p_height_max)->get('height')->row()->id;
	
	
	$data=array(
	'date'              => date('Y-m-d'),
	'profile_id'        => $profile_id,
	'p_age_min'         => $p_age_min,
	'p_age_max'         => $p_age_max,
	'p_height_min_id'   => $p_height_min_id,
	'p_height_min'      => $p_height_min,
	'p_height_max_id'   => $p_height_max_id,
	'p_height_max'      => $p_height_max,
	'p_marital_status'  => $p_marital_status,
	'p_children'        => $p_children,
	'p_physical_status' => $p_physical_status,
	'p_religion'        => $p_religion,
	'p_mother_tounge'   => $p_mother_tounge,
	'p_caste'           => $p_caste,
	'p_star'            => $p_star,
	'p_livingin'        => $p_livingin,
	'p_citizenship'     => $p_citizenship,
    'p_high_degree'     => $p_high_degree,
    'p_occupation'      => $p_occupation,  
    'p_complexion'      => $p_complexion,
    'p_bodytype'        => $p_bodytype,
	);
	
// 	$datas = $this->db->where('profile_id',$profile_id)->get('partner_pref')->result_array();
	
	/**** changed query****/
	
	$datas = $this->db->where('profile_id',$profile_id)->get('partner_pref')->num_rows();
	
	/**** changed query****/
	
	if($datas>0)
	{
	    $result = $this->db->where('profile_id',$profile_id)->update('partner_pref',$data);
	}
	else
	{
        $result = $this->db->insert('partner_pref',$data);
	}
    if($result)
    {
        $res['result']              = 'Success';
        $res['p_age_min']           = $p_age_min;
        $res['p_age_max']           = $p_age_max;
        $res['p_height_min']        = $p_height_min;
        $res['p_height_max']        = $p_height_max;
        $res['p_marital_status']    = $p_marital_status;
        $res['p_children']          = $p_children;
        $res['p_physical_status']   = $p_physical_status;
        $res['p_religion']          = $p_religion;
        $res['p_mother_tounge']     = $p_mother_tounge;
        $res['p_caste']             = $p_caste;
        $res['p_star']              = $p_star;
        $res['p_livingin']          = $p_livingin;
        $res['p_citizenship']       = $p_citizenship;
        $res['p_occupation']        = $p_occupation;
        $res['p_complexion']        = $p_complexion;
        $res['p_bodytype']          = $p_bodytype;
    }
    else
    {
        $res['result']              = 'Failed';
        $res['p_age_min']           = '';
        $res['p_age_max']           = '';
        $res['p_height_min']        = '';
        $res['p_height_max']        = '';
        $res['p_marital_status']    = '';
        $res['p_children']          = '';
        $res['p_physical_status']   = '';
        $res['p_religion']          = '';
        $res['p_mother_tongue']     = '';
        $res['p_caste']             = '';
        $res['p_star']              = '';
        $res['p_livingin']          = '';
        $res['p_citizenship']       = '';
        $res['p_occupation']        = '';
        $res['p_complexion']        = '';
        $res['p_bodytype']          = '';
        
    }
    
    echo json_encode($res);
    
}


public function user_list()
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
    
    $checkdata = $this->db->where('gender',$genders)->where('usertype','free_user')->where('mobile_verification_status',2)->get('free_user')->result_array();
    
    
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
       
       $ress[]  = $res;
    }
    echo json_encode($ress);
}


public function user_preference()
{
    $userid = $this->input->post('userid');
    @$p_data = $this->db->where('profile_id',$userid)->get('partner_pref')->result_array();
    
    if($p_data) 
    {
       
       foreach($p_data as $rows) {
           $res['p_country']           = $rows['p_country'];
           $res['p_age_min']           = $rows['p_age_min'];
           $res['p_age_max']           = $rows['p_age_max'];
           $res['p_marital_status']    = $rows['p_marital_status'];
           $res['p_children']          = $rows['p_children'];
           $res['p_height_min']        = $rows['p_height_min'];
           $res['p_height_max']        = $rows['p_height_max'];
           $res['p_complexion']        = $rows['p_complexion'];
           $res['p_bodytype']          = $rows['p_bodytype'];
           $res['p_physical_status']   = $rows['p_physical_status'];
           $res['p_religion']          = $rows['p_religion'];
           $res['p_caste']             = $rows['p_caste'];
           $res['p_mother_tounge']     = $rows['p_mother_tounge'];
           $res['p_star']              = $rows['p_star'];
           $res['p_livingin']          = $rows['p_livingin'];
           $res['p_citizenship']       = $rows['p_citizenship'];
           $res['p_occupation']        = $rows['p_occupation'];
           $res['p_family_values']     = $rows['p_family_values'];
       }
    }
    else
    {
        $res['p_country']           = '';
        $res['p_age_min']           = '';
        $res['p_age_max']           = '';
        $res['p_marital_status']    = '';
        $res['p_children']          = '';
        $res['p_height_min']        = '';
        $res['p_height_max']        = '';
        $res['p_complexion']        = '';
        $res['p_bodytype']          = '';
        $res['p_physical_status']   = '';
        $res['p_religion']          = '';
        $res['p_caste']             = '';
        $res['p_mother_tounge']     = '';
        $res['p_star']              = '';
        $res['p_livingin']          = '';
        $res['p_citizenship']       = '';
        $res['p_occupation']        = '';
        $res['p_family_values']     = '';
        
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

public function gallery()
{
    $json = json_decode(file_get_contents('php://input'),true);
    $userid       = $json["userid"];
    
    $min = 100000;
    $max = 999999;
    $token       = mt_rand ($min*10, $max*10) / 1000000;
    $tokenvalue  = mt_rand();
   
    $imageName = time().'.png';
    
    $imageList = $json["image"];
    if ($imageList) {
    
    	
	      		$decodedImage = base64_decode("$imageList");
	      		$return = file_put_contents("photos/".$imageName, $decodedImage);
	      		$data = array(
                'file_name'      => $imageName,
                'userid'         => $userid,
                'token'          => $token,
                'tokenvalue'     => $tokenvalue,
                );
   	
    
    $profile_image = "http://indianmatrimony.co/photos/".$imageName;
    
		
		    $result = $this->db->insert('photos',$data);
		
		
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



public function gallery1()
{  
    $json = json_decode(file_get_contents('php://input'),true);
   
 
    $userid       = $json["userid"];
    
    
    $min = 100000;
    $max = 999999;
    $token       = mt_rand ($min*10, $max*10) / 1000000;
    $tokenvalue  = mt_rand();
    
    $imageList = $json["userfile"];
   
    $i = 0;
 
    $response = array();
 
    if (isset($imageList)) {
    	if (is_array($imageList)) {
    		foreach($imageList as $image) {
	      		$decodedImage = base64_decode("$image");
	      		$return = file_put_contents("photos/".$tokenvalue."_".$i.".png", $decodedImage);
	      		$data = array(
                'file_name'    => $tokenvalue."_".$i.".png",
                'token'        => $token,
                'tokenvalue'   => $tokenvalue,
                'userid'       => $userid
                );
     $result_set = $this->db->insert("photos",$data);
	      		if($return !== false){
	      		   
			   $response['success'] = 1;
			   $response['message'] = "Image Uploaded Successfully";
			}else{
			   $response['success'] = 0;
			   $response['message'] = "Image Uploaded Failed";
			}
			$i++;
	        }
    	}
    } else{
    	$response['success'] = 0;
        $response['message'] = "List is empty.";
    }
 
    echo json_encode($response);
    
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

public function user_profile_limit()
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
    
    
                $this->db->where('gender',$genders);
                $this->db->where('status >',0);
                $this->db->where('mobile_verification_status',2);
                $this->db->where('usertype','free_user');
                $this->db->order_by('rand()');
                $this->db->limit(5);
   $checkdata = $this->db->get_where('free_user')->result_array(); 
    
    //$checkdata = $this->db->where('gender',$genders)->where('usertype','free_user')->where('mobile_verification_status',2)->get('free_user')->result_array();
    
    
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
  
       
       $ress[]  = $res;
       
       }
    
    echo json_encode($ress);
}


public function plans()
{
    
    $data = $this->db->where('status',1)->get('plans')->result_array();
    $res_list  = array();
    $res_list1 = array();
    $res_list2 = array();
    if($data)
    {
        foreach($data as $r)
        {
            $threemonth_dis = $r['threemonth_discount'];
            $threemonth_amt = $r['three_month'];
            $threemonth_disamt = round($threemonth_amt * $threemonth_dis / 100);
            $threemonth_amount = $threemonth_amt - $threemonth_disamt;
            
            $sixmonth_dis    = $r['sixmonth_discount'];
            $sixmonth_amt    = $r['six_month'];
            $sixmonth_disamt = round($sixmonth_amt * $sixmonth_dis / 100);
            $sixmonth_amount = $sixmonth_amt - $sixmonth_disamt;
            
            $oneyear_dis    = $r['oneyear_discount'];
            $oneyear_amt    = $r['one_year'];
            $oneyear_disamt = round($oneyear_amt * $oneyear_dis / 100);
            $oneyear_amount = $oneyear_amt - $oneyear_disamt;
            
            $res['name']             = $r['name'];
            $res['amount']           = $r['three_month'];
            $res['discount']         = $r['threemonth_discount'];
            $res['dis_amount']       = $threemonth_disamt;
            $res['total_amount']     = $threemonth_amount;
            $res['mobileno']         = $r['mobileno'];
            $res['interest']         = $r['interest'];
            $res['messages']         = $r['messages'];
            $res['star_matching']    = $r['star_matching'];
            $res['platinum_listing'] = $r['platinum_listing'];
            $res1['name']            = $r['name'];
            $res1['amount']          = $r['six_month'];
            $res1['discount']        = $r['sixmonth_discount'];
            $res1['dis_amount']      = $sixmonth_disamt;
            $res1['total_amount']    = $sixmonth_amount;
            $res1['mobileno']        = $r['mobileno'];
            $res1['interest']        = $r['interest'];
            $res1['messages']        = $r['messages'];
            $res1['star_matching']   = $r['star_matching'];
            $res1['platinum_listing']= $r['platinum_listing'];
            $res2['name']            = $r['name'];
            $res2['amount']          = $r['one_year'];
            $res2['discount']        = $r['oneyear_discount'];
            $res2['dis_amount']      = $oneyear_disamt;
            $res2['total_amount']    = $oneyear_amount;
            $res2['mobileno']        = $r['mobileno'];
            $res2['interest']        = $r['interest'];
            $res2['messages']        = $r['messages'];
            $res2['star_matching']   = $r['star_matching'];
            $res2['platinum_listing']= $r['platinum_listing'];
            
            array_push($res_list,$res);
            array_push($res_list1,$res1);
            array_push($res_list2,$res2);
            
                               
        }
        
            
        $ress['result']      = 'Success';
        $ress['three_month'] = $res_list;
        $ress['six_month']   = $res_list1;
        $ress['one_year']    = $res_list2;
    }
    else
    {
            $ress['result']           = 'Failed';
            $ress['three_month']      = '';
            $ress['six_month']        = '';
            $ress['one_year']         = '';
    }
    
    echo json_encode($ress);
    
}


public function image_gallery()
{
    $userid = $_POST['userid'];
    $gender = $_POST['gender'];
    
    if($gender == 'male')
    {
        $g_image  = 'noimage-male.png';
    }
    else
    {
        $g_image  = 'noimage-female.png';
    }
	   
	   @$image  = $this->db->select('image_name')->where('status',1)->where('userid',$userid)->get('user_profile_images')->row()->image_name;
	  
	   if($image){
	   
	        $profile_image = "http://indianmatrimony.co/upload/".$image;
	   
	   }
	   else {
	      $profile_image = "http://indianmatrimony.co/uploads/gallery/".$g_image; 
	   }
	   
	   $gall = $this->db->where('userid',$userid)->get('photos')->result_array();
	   
	   $test = array();
       $url = "http://indianmatrimony.co/photos/";
       foreach($gall as $k){
           if($k['status']==0)
           {
                $img['status'] = 'Yes';
           }
           else
           {
               $img['status'] = 'No';
           }
             $img['url'] = $url.$k['file_name'];
           
	        array_push($test,$img);
       }
       
       $res['profile_image']              = $profile_image;
       $res['gallery_image']              = $test;
       
       echo json_encode($res);
    
}

public function gallery_delete()
{
    $userid   = $_POST['userid'];
    $filename = $_POST['filename'];
    
    $datas = $this->db->where('userid',$userid)->where('file_name',$filename)->delete('photos');
    
    if($datas)
    {
        $res['result'] = 'Success';
    }
    else
    {
        $res['result'] = 'Failed';
    }
    
    echo json_encode($res);
}

public function matches()
{
    
    $userid = $_POST['userid'];
    
    $gender = $this->db->select('gender')->where('userid',$userid)->get('free_user')->row()->gender;
   
    
    @$pdata = $this->db->where('profile_id',$userid)->get('partner_pref')->result_array();
    
    if($pdata)
    {
        foreach($pdata as $r)
        {
        
           $p_age_min           = $r['p_age_min'];
           $p_age_max           = $r['p_age_max'];
           $p_marital_status    = $r['p_marital_status'];
           $p_children          = $r['p_children'];
           $p_height_min        = $r['p_height_min'];
           $p_height_max        = $r['p_height_max'];
           $p_complexion        = $r['p_complexion'];
           $p_bodytype          = $r['p_bodytype'];
           $p_physical_status   = $r['p_physical_status'];
           $p_religion          = $r['p_religion'];
           $p_caste             = $r['p_caste'];
           $p_mother_tounge     = $r['p_mother_tounge'];
           $p_star              = $r['p_star'];
           $p_livingin          = $r['p_livingin'];
           $p_citizenship       = $r['p_citizenship'];
           $p_occupation        = $r['p_occupation'];
           $p_family_values     = $r['p_family_values'];
           $p_language_known    = $r['p_language_known'];
           $p_high_degree       = $r['p_high_degree'] ;
        }
        
    }
    else
    {
        $sdata = $this->db->where('userid',$userid)->get('free_user')->result_array();
        
        foreach($sdata as $k)
        {
           $dob      = date('Y-m-d',strtotime($k['date_of_birth']));
	       $age      = (date('Y') - date('Y',strtotime($dob)));
            
           $p_age_min           = $age - 7;
           $p_age_max           = $age;
           $p_marital_status    = $k['maritalstatus'];
           $p_children          = $k['no_of_child'];
           $p_height_min        = $k['height'];
           $p_height_max        = $k['height'];
           $p_complexion        = $k['complexion'];
           $p_bodytype          = $k['body_type'];
           $p_physical_status   = $k['disability'];
           $p_religion          = $k['religionid'];
           $p_caste             = $k['caste'];
           $p_mother_tounge     = $k['mother_tongue'];
           $p_star              = 'Any';
           $p_livingin          = 'Any';
           $p_citizenship       = 'Any';
           $p_occupation        = 'Any';
           $p_family_values     = 'Any';
           $p_language_known    = 'Any';
           $p_high_degree       = 'Any';
        }
        
    }
    
    if(@$p_religion=='Any')
    {
        
    }
    else{
        $this->db->where('religionid',@$p_religion);
    }
    
    if(@$p_caste=='Any')
    {
        
    }
    else
    {
        $this->db->where('caste',@$p_caste);
    }
    
    if(@$p_star=='Any')
    {
        
    }
    else
    {
        $this->db->where('star',@$p_star);
    }
    
    if(@$p_physical_status=='Any')
    {
        
    }
    else
    {
        $this->db->where('disability',@$p_physical_status);
    }
    
    if($gender=='male')
    {
        $genders = 'female';
    }
    else
    {
        $genders = 'male';
    }
    
     
     $this->db->where('gender',$genders);
     $this->db->where('status >',0);
     $this->db->where('mobile_verification_status',2);
     $this->db->order_by('rand()');
     $this->db->limit(10);
     $query = $this->db->get('free_user')->result_array();
     
     
     if($query)
     {
         
         foreach($query as $data)
         {
             
          $dob      = date('Y-m-d',strtotime($data['date_of_birth']));
	      $age      = (date('Y') - date('Y',strtotime($dob)));
	      
	      if($data['gender'] == 'male')
          {
              $g_image  = 'noimage-male.png';
          }
          else
          {
              $g_image  = 'noimage-female.png';
          }
	   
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
       $res['password']                   = '';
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
       
       $ress[]                            = $res;
       
    }
    
    echo json_encode($ress);
}


public function new_matches()
{
    
    $userid = $_POST['userid'];
    $date   = date('Y-m-d', strtotime("-7 days"));
    
    $gender = $this->db->select('gender')->where('userid',$userid)->get('free_user')->row()->gender;
   
    
    @$pdata = $this->db->where('profile_id',$userid)->get('partner_pref')->result_array();
    
    if($pdata)
    {
        foreach($pdata as $r)
        {
           $p_age_min           = $r['p_age_min'];
           $p_age_max           = $r['p_age_max'];
           $p_marital_status    = $r['p_marital_status'];
           $p_children          = $r['p_children'];
           $p_height_min        = $r['p_height_min'];
           $p_height_max        = $r['p_height_max'];
           $p_complexion        = $r['p_complexion'];
           $p_bodytype          = $r['p_bodytype'];
           $p_physical_status   = $r['p_physical_status'];
           $p_religion          = $r['p_religion'];
           $p_caste             = $r['p_caste'];
           $p_mother_tounge     = $r['p_mother_tounge'];
           $p_star              = $r['p_star'];
           $p_livingin          = $r['p_livingin'];
           $p_citizenship       = $r['p_citizenship'];
           $p_occupation        = $r['p_occupation'];
           $p_family_values     = $r['p_family_values'];
           $p_language_known    = $r['p_language_known'];
           $p_high_degree       = $r['p_high_degree'] ;
        }
        
    }
    else
    {
        $sdata = $this->db->where('userid',$userid)->get('free_user')->result_array();
        
        foreach($sdata as $k)
        {
           $dob      = date('Y-m-d',strtotime($k['date_of_birth']));
	       $age      = (date('Y') - date('Y',strtotime($dob)));
            
           $p_age_min           = $age - 7;
           $p_age_max           = $age;
           $p_marital_status    = $k['maritalstatus'];
           $p_children          = $k['no_of_child'];
           $p_height_min        = $k['height'];
           $p_height_max        = $k['height'];
           $p_complexion        = $k['complexion'];
           $p_bodytype          = $k['body_type'];
           $p_physical_status   = $k['disability'];
           $p_religion          = $k['religionid'];
           $p_caste             = $k['caste'];
           $p_mother_tounge     = $k['mother_tongue'];
           $p_star              = 'Any';
           $p_livingin          = 'Any';
           $p_citizenship       = 'Any';
           $p_occupation        = 'Any';
           $p_family_values     = 'Any';
           $p_language_known    = 'Any';
           $p_high_degree       = 'Any';
        }
        
    }
    
    if($p_religion=='Any')
    {
        
    }
    else{
        $this->db->where('religionid',$p_religion);
    }
    
    if($p_caste=='Any')
    {
        
    }
    else
    {
        $this->db->where('caste',$p_caste);
    }
    
    if($p_star=='Any')
    {
        
    }
    else
    {
        $this->db->where('star',$p_star);
    }
    
    if($p_physical_status=='Any')
    {
        
    }
    else
    {
        $this->db->where('disability',$p_physical_status);
    }
    
    if($gender=='male')
    {
        $genders = 'female';
    }
    else
    {
        $genders = 'male';
    }
     
     $this->db->where('gender',$genders);
     $this->db->where('status >',0);
     $this->db->where('mobile_verification_status',2);
     $this->db->where('date >=',$date);
     $query = $this->db->get('free_user')->result_array();
     
     if($query)
     {
         
         foreach($query as $data)
         {
             
          $dob      = date('Y-m-d',strtotime($data['date_of_birth']));
	      $age      = (date('Y') - date('Y',strtotime($dob)));
	      
	      if($data['gender'] == 'male')
          {
              $g_image  = 'noimage-male.png';
          }
          else
          {
              $g_image  = 'noimage-female.png';
          }
	   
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
       $res['password']                   = '';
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
       $res['caste_nobar']                = $data['caste_nobar'];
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
       
       $ress[]                            = $res;
       
    }
    
    echo json_encode($ress);
}

public function new_matches_limit()
{
    
    $userid = $_POST['userid'];
    $date   = date('Y-m-d', strtotime("-7 days"));
    
    $gender = $this->db->select('gender')->where('userid',$userid)->get('free_user')->row()->gender;
   
    
    @$pdata = $this->db->where('profile_id',$userid)->get('partner_pref')->result_array();
    
    if($pdata)
    {
        foreach($pdata as $r)
        {
           $p_age_min           = $r['p_age_min'];
           $p_age_max           = $r['p_age_max'];
           $p_marital_status    = $r['p_marital_status'];
           $p_children          = $r['p_children'];
           $p_height_min        = $r['p_height_min'];
           $p_height_max        = $r['p_height_max'];
           $p_complexion        = $r['p_complexion'];
           $p_bodytype          = $r['p_bodytype'];
           $p_physical_status   = $r['p_physical_status'];
           $p_religion          = $r['p_religion'];
           $p_caste             = $r['p_caste'];
           $p_mother_tounge     = $r['p_mother_tounge'];
           $p_star              = $r['p_star'];
           $p_livingin          = $r['p_livingin'];
           $p_citizenship       = $r['p_citizenship'];
           $p_occupation        = $r['p_occupation'];
           $p_family_values     = $r['p_family_values'];
           $p_language_known    = $r['p_language_known'];
           $p_high_degree       = $r['p_high_degree'] ;
        }
        
    }
    else
    {
        $sdata = $this->db->where('userid',$userid)->get('free_user')->result_array();
        
        foreach($sdata as $k)
        {
           $dob      = date('Y-m-d',strtotime($k['date_of_birth']));
	       $age      = (date('Y') - date('Y',strtotime($dob)));
            
           $p_age_min           = $age - 7;
           $p_age_max           = $age;
           $p_marital_status    = $k['maritalstatus'];
           $p_children          = $k['no_of_child'];
           $p_height_min        = $k['height'];
           $p_height_max        = $k['height'];
           $p_complexion        = $k['complexion'];
           $p_bodytype          = $k['body_type'];
           $p_physical_status   = $k['disability'];
           $p_religion          = $k['religionid'];
           $p_caste             = $k['caste'];
           $p_mother_tounge     = $k['mother_tongue'];
           $p_star              = 'Any';
           $p_livingin          = 'Any';
           $p_citizenship       = 'Any';
           $p_occupation        = 'Any';
           $p_family_values     = 'Any';
           $p_language_known    = 'Any';
           $p_high_degree       = 'Any';
        }
        
    }
    
    if($p_religion=='Any')
    {
        
    }
    else{
        $this->db->where('religionid',$p_religion);
    }
    
    if($p_caste=='Any')
    {
        
    }
    else
    {
        $this->db->where('caste',$p_caste);
    }
    
    if($p_star=='Any')
    {
        
    }
    else
    {
        $this->db->where('star',$p_star);
    }
    
    if($p_physical_status=='Any')
    {
        
    }
    else
    {
        $this->db->where('disability',$p_physical_status);
    }
    
    if($gender=='male')
    {
        $genders = 'female';
    }
    else
    {
        $genders = 'male';
    }
     
     $this->db->where('gender',$genders);
     $this->db->where('status >',0);
     $this->db->where('mobile_verification_status',2);
     $this->db->where('date >=',$date);
     $this->db->order_by('rand()');
     $this->db->limit(5);
     $query = $this->db->get('free_user')->result_array();
     
     if($query)
     {
         
         foreach($query as $data)
         {
             
          $dob      = date('Y-m-d',strtotime($data['date_of_birth']));
	      $age      = (date('Y') - date('Y',strtotime($dob)));
	      
	      if($data['gender'] == 'male')
          {
              $g_image  = 'noimage-male.png';
          }
          else
          {
              $g_image  = 'noimage-female.png';
          }
	   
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
       $res['password']                   = '';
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
       $res['caste_nobar']                = $data['caste_nobar'];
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
       
       $ress[]                            = $res;
       
    }
    
    echo json_encode($ress);
}

public function premium_members()
{
    
    $userid = $_POST['userid'];
    
    $gender = $this->db->select('gender')->where('userid',$userid)->get('free_user')->row()->gender;
   
    
    @$pdata = $this->db->where('profile_id',$userid)->get('partner_pref')->result_array();
    
   
    
    if($pdata)
    {
        foreach($pdata as $r)
        {
           $p_age_min           = $r['p_age_min'];
           $p_age_max           = $r['p_age_max'];
           $p_marital_status    = $r['p_marital_status'];
           $p_children          = $r['p_children'];
           $p_height_min        = $r['p_height_min'];
           $p_height_max        = $r['p_height_max'];
           $p_complexion        = $r['p_complexion'];
           $p_bodytype          = $r['p_bodytype'];
           $p_physical_status   = $r['p_physical_status'];
           $p_religion          = $r['p_religion'];
           $p_caste             = $r['p_caste'];
           $p_mother_tounge     = $r['p_mother_tounge'];
           $p_star              = $r['p_star'];
           $p_livingin          = $r['p_livingin'];
           $p_citizenship       = $r['p_citizenship'];
           $p_occupation        = $r['p_occupation'];
           $p_family_values     = $r['p_family_values'];
           $p_language_known    = $r['p_language_known'];
           $p_high_degree       = $r['p_high_degree'] ;
        }
        
    }
    else
    {
        $sdata = $this->db->where('userid',$userid)->get('free_user')->result_array();
        
        foreach($sdata as $k)
        {
           $dob      = date('Y-m-d',strtotime($k['date_of_birth']));
	       $age      = (date('Y') - date('Y',strtotime($dob)));
            
           $p_age_min           = $age - 7;
           $p_age_max           = $age;
           $p_marital_status    = $k['maritalstatus'];
           $p_children          = $k['no_of_child'];
           $p_height_min        = $k['height'];
           $p_height_max        = $k['height'];
           $p_complexion        = $k['complexion'];
           $p_bodytype          = $k['body_type'];
           $p_physical_status   = $k['disability'];
           $p_religion          = $k['religionid'];
           $p_caste             = $k['caste'];
           $p_mother_tounge     = $k['mother_tongue'];
           $p_star              = 'Any';
           $p_livingin          = 'Any';
           $p_citizenship       = 'Any';
           $p_occupation        = 'Any';
           $p_family_values     = 'Any';
           $p_language_known    = 'Any';
           $p_high_degree       = 'Any';
        }
        
    }
    
    // if($p_religion=='Any')
    // {
        
    // }
    // else{
    //     $this->db->where('religionid',$p_religion);
    // }
    
    // if($p_caste=='Any')
    // {
        
    // }
    // else
    // {
    //     $this->db->where('caste',$p_caste);
    // }
    
    // if($p_star=='Any')
    // {
        
    // }
    // else
    // {
    //     $this->db->where('star',$p_star);
    // }
    
    // if($p_physical_status=='Any')
    // {
        
    // }
    // else
    // {
    //     $this->db->where('disability',$p_physical_status);
    // }
    
    if($gender=='male')
    {
        $genders = 'female';
    }
    else
    {
        $genders = 'male';
    }
     
     $this->db->where('gender',$genders);
     $this->db->where('mobile_verification_status',2);
     $this->db->where('status >',0);
     $this->db->where('usertype','free_user');
     $query = $this->db->get('free_user')->result_array();
     
     if($query)
     {
         
         foreach($query as $data)
         {
             
          $dob      = date('Y-m-d',strtotime($data['date_of_birth']));
	      $age      = (date('Y') - date('Y',strtotime($dob)));
	      
	      if($data['gender'] == 'male')
          {
              $g_image  = 'noimage-male.png';
          }
          else
          {
              $g_image  = 'noimage-female.png';
          }
	   
	   @$religions = $this->db->select('id')->where('religion',$data['religionid'])->get('religion')->row()->id;
	   
	   @$image  = $this->db->select('image_name')->where('status',1)->where('status',1)->where('userid',$data['userid'])->get('user_profile_images')->row()->image_name;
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
       $res['password']                   = '';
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
       
       $ress[]                            = $res;
      
    }
    
    echo json_encode($ress);
}


public function premium_members_limit()
{
    
    $userid = $_POST['userid'];
    
    $gender = $this->db->select('gender')->where('userid',$userid)->get('free_user')->row()->gender;
   
    
    @$pdata = $this->db->where('profile_id',$userid)->get('partner_pref')->result_array();
    
   
    if($pdata)
    {
        foreach($pdata as $r)
        {
           $p_age_min           = $r['p_age_min'];
           $p_age_max           = $r['p_age_max'];
           $p_marital_status    = $r['p_marital_status'];
           $p_children          = $r['p_children'];
           $p_height_min        = $r['p_height_min'];
           $p_height_max        = $r['p_height_max'];
           $p_complexion        = $r['p_complexion'];
           $p_bodytype          = $r['p_bodytype'];
           $p_physical_status   = $r['p_physical_status'];
           $p_religion          = $r['p_religion'];
           $p_caste             = $r['p_caste'];
           $p_mother_tounge     = $r['p_mother_tounge'];
           $p_star              = $r['p_star'];
           $p_livingin          = $r['p_livingin'];
           $p_citizenship       = $r['p_citizenship'];
           $p_occupation        = $r['p_occupation'];
           $p_family_values     = $r['p_family_values'];
           $p_language_known    = $r['p_language_known'];
           $p_high_degree       = $r['p_high_degree'] ;
        }
        
    }
    else
    {
        $sdata = $this->db->where('userid',$userid)->get('free_user')->result_array();
        
        foreach($sdata as $k)
        {
           $dob      = date('Y-m-d',strtotime($k['date_of_birth']));
	       $age      = (date('Y') - date('Y',strtotime($dob)));
            
           $p_age_min           = $age - 7;
           $p_age_max           = $age;
           $p_marital_status    = $k['maritalstatus'];
           $p_children          = $k['no_of_child'];
           $p_height_min        = $k['height'];
           $p_height_max        = $k['height'];
           $p_complexion        = $k['complexion'];
           $p_bodytype          = $k['body_type'];
           $p_physical_status   = $k['disability'];
           $p_religion          = $k['religionid'];
           $p_caste             = $k['caste'];
           $p_mother_tounge     = $k['mother_tongue'];
           $p_star              = 'Any';
           $p_livingin          = 'Any';
           $p_citizenship       = 'Any';
           $p_occupation        = 'Any';
           $p_family_values     = 'Any';
           $p_language_known    = 'Any';
           $p_high_degree       = 'Any';
        }
        
    }
    
    // if($p_religion=='Any')
    // {
        
    // }
    // else{
    //     $this->db->where('religionid',$p_religion);
    // }
    
    // if($p_caste=='Any')
    // {
        
    // }
    // else
    // {
    //     $this->db->where('caste',$p_caste);
    // }
    
    // if($p_star=='Any')
    // {
        
    // }
    // else
    // {
    //     $this->db->where('star',$p_star);
    // }
    
    // if($p_physical_status=='Any')
    // {
        
    // }
    // else
    // {
    //     $this->db->where('disability',$p_physical_status);
    // }
    
    if($gender=='male')
    {
        $genders = 'female';
    }
    else
    {
        $genders = 'male';
    }
     
     $this->db->where('gender',$genders);
     $this->db->where('mobile_verification_status',2);
     $this->db->where('status >',0);
     $this->db->where('usertype','free_user');
     $this->db->order_by('rand()');
     $this->db->limit(5);
     $query = $this->db->get('free_user')->result_array();
     
     
     if($query)
     {
         
         foreach($query as $data)
         {
             
          $dob      = date('Y-m-d',strtotime($data['date_of_birth']));
	      $age      = (date('Y') - date('Y',strtotime($dob)));
	      
	      if($data['gender'] == 'male')
          {
              $g_image  = 'noimage-male.png';
          }
          else
          {
              $g_image  = 'noimage-female.png';
          }
	   
	   @$religions = $this->db->select('id')->where('religion',$data['religionid'])->get('religion')->row()->id;
	   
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
       $res['password']                   = '';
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
   
       
       $ress[]                            = $res;
      
    }
    
    echo json_encode($ress);
}

public function view_profile()
{
    $userid     = $_POST['userid'];
    $partnerid  = $_POST['partnerid'];
    
    $datas = $this->db->where('userid',$userid)->where('partnerid',$partnerid)->get('viewed_myprofile')->num_rows();
	
	
	if($datas > 0)
	{
	    $data_ad = array('view_time' => date('Y-m-d H:i:s'));
	    $results = $this->db->where('userid',$userid)->where('partnerid',$partnerid)->update('viewed_myprofile',$data_ad);
	    
	}
	else
	{
        
        $view_data = array('date'      =>date('Y-m-d'),
                           'userid'    => $userid,
                           'partnerid' => $partnerid,
                           'view_time' => date('Y-m-d H:i:s'),
                           'status'    => 1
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


public function whoviewed_myprofile()
{
    
    $userid = $_POST['userid'];
    
    $gender = $this->db->select('gender')->where('userid',$userid)->get('free_user')->row()->gender;
   
    
     $this->db->where('partnerid',$userid);
     $querys = $this->db->get('viewed_myprofile')->result_array();
     
     if($querys)
     {
         
         foreach($querys as $r)
         {
             
          $userids = $r['userid'];
          
          $view_data = $this->db->where('userid',$userids)->where('status >',0)->get('free_user')->result_array();
          
          foreach($view_data as $data) {
             
          $dob      = date('Y-m-d',strtotime($data['date_of_birth']));
	      $age      = (date('Y') - date('Y',strtotime($dob)));
	      
	      if($data['gender'] == 'male')
          {
              $g_image  = 'noimage-male.png';
          }
          else
          {
              $g_image  = 'noimage-female.png';
          }
	   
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
       $res['password']                   = '';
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
       
       $ress[]                            = $res;

    }
    
    echo json_encode($ress);
}

public function whoviewed_myprofile_limit()
{
    
    $userid = $_POST['userid'];
    
    $gender = $this->db->select('gender')->where('userid',$userid)->get('free_user')->row()->gender;
   
    
     $this->db->where('partnerid',$userid);
     $querys = $this->db->order_by('rand()')->limit(5)->get('viewed_myprofile')->result_array();
     
     if($querys)
     {
         
         foreach($querys as $r)
         {
             
          $userids = $r['userid'];
          
          $view_data = $this->db->where('userid',$userids)->where('status >',0)->get('free_user')->result_array();
          
          foreach($view_data as $data) {
             
          $dob      = date('Y-m-d',strtotime($data['date_of_birth']));
	      $age      = (date('Y') - date('Y',strtotime($dob)));
	      
	      if($data['gender'] == 'male')
          {
              $g_image  = 'noimage-male.png';
          }
          else
          {
              $g_image  = 'noimage-female.png';
          }
	   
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
       $res['password']                   = '';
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
       $res['drinking_habits']            = '';
       $res['smoking_habits']             = '';
       $res['employed_in']                = '';
       $res['occupation']                 = '';
       $res['currency']                   = '';
       $res['currency_value']             = '';
       $res['about_me']                   = '';
       $res['expectation']                = '';
       $res['profile_image']              = '';
       $res['gallery_image']              = $test;
     
       
       $ress[]                            = $res;

    }
    
    echo json_encode($ress);
}

/* Interest Send */

public function interest_send()
{
    $userid     =  $this->input->post('userid');
    $partnerid  =  $this->input->post('partnerid');
    
    $already = $this->db->where('list_userid',$userid)->where('partnerid',$partnerid)->get('interest_list')->result_array();
    
    if($already)
    {
       $data = array('last_update' => date('Y-m-d H:i:s'));
        
        $ress = $this->db->where('list_userid',$userid)->where('partnerid',$partnerid)->update('interest_list',$data);
            
    }
    else
    {
        
        $data = array('request_date'    => date('Y-m-d'),
                      'list_userid'     => $userid,
                      'partnerid'       => $partnerid,
                      'last_update'     => date('Y-m-d H:i:s'),
                      'interest_status' => 1,
                      'status'          => 1
                     );
                     
                     
        $ress = $this->db->insert('interest_list',$data);
    }
    
    if($ress)
    {
        $res['result'] = 'Success';
    }
    else
    {
        $res['result'] = 'Failed';
    }
    
    echo json_encode($res);
    
}

public function interest_accept()
{
        
    $partnerid = $this->input->post('partnerid');
    $userid    = $this->input->post('userid');
      
        
    $check = $this->db->where('list_userid',$partnerid)->where('partnerid',$userid)->get('interest_list')->result_array();
        
    if($check)
    {
        
        $data = array('accept_date'=>date('Y-m-d'),'last_update'=>date('Y-m-d H:i:s'),'interest_status' => 2);
                     
        $result = $this->db->where('list_userid',$partnerid)->where('partnerid',$userid)->update('interest_list',$data);
            
    }
    
    if($result)
    {
        $res['result'] = 'Success';
    }
    else
    {
        $res['result'] = 'Failed';
    }
    
    echo json_encode($res);
        
}

    public function interest_decline()
{
        
    $partnerid = $this->input->post('partnerid');
    $userid    = $this->input->post('userid');
      
        
    $check = $this->db->where('list_userid',$partnerid)->where('partnerid',$userid)->get('interest_list')->result_array();
        
    if($check)
    {
        
        $data = array('last_update'=>date('Y-m-d H:i:s'),'interest_status' => 3);
                     
        $result = $this->db->where('list_userid',$partnerid)->where('partnerid',$userid)->update('interest_list',$data);
            
    }
    
    if($result)
    {
        $res['result'] = 'Success';
    }
    else
    {
        $res['result'] = 'Failed';
    }
    
    echo json_encode($res);
        
}


    
}
