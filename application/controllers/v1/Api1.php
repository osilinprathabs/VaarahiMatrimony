<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
ob_start();
class api1 extends CI_Controller {


public function upload_horoscope()
{
    $json = json_decode(file_get_contents('php://input'),true);
    $userid       = $json["userid"];
   
    $imageName = time().'.png';
    
    $imageList = $json["image"];
    $date_time  = date("Y-m-d h:i:sa");
    if ($imageList) {
    
    	
	      		$decodedImage = base64_decode("$imageList");
	      		$return = file_put_contents("horoscope/".$imageName, $decodedImage);
	      		$data=array('userid' =>$userid,
	                        'file_name' =>$imageName,
	                        'date'=>date('Y-m-d'),
	                        'status' => 1
	                        );
    
    @$id = $this->db->select('id')->where('userid',$userid)->get('horoscope')->row()->id;
    
    
    $horoscope = "http://indianmatrimony.co/upload/".$imageName;
    
		if(!empty($id)){			
	    	$result = $this->db->where('userid', $userid)->update('horoscope', $data);
		
		} else {
		    $result=$this->db->insert('horoscope',$data);
		}
		
    	if($result)
    	{
    	   $res['result'] = 'Success';
    	   $res['image']  = $horoscope;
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

public function view_horoscope()
{
    $userid     = $this->input->post('userid');
    
    @$horoscope = $this->db->select('file_name')->where('userid',$userid)->get('horoscope')->row()->file_name;
       
    if(@$horoscope)
    {
       $horoscope_url = "http://indianmatrimony.co/horoscope/".$horoscope;
       
       $res['horoscope'] = $horoscope_url;
    }
    else
    {
       $horoscope_url = '';
       
       $res['horoscope'] = $horoscope_url;
    }
    
    echo json_encode($res);

}



public function profile_view_detail()
{
    $userid     = $this->input->post('userid');
    $partnerid  = $this->input->post('partnerid');
    
    
    $userdata = $this->db->where('userid',$userid)->get('free_user')->result_array();
    
    $view_data = $this->db->where('userid',$partnerid)->get('free_user')->result_array();
        
        foreach($userdata as $row)
        {
           $dob      = date('Y-m-d',strtotime($row['date_of_birth']));
	       $ages      = (date('Y') - date('Y',strtotime($dob)));
            
           $age               = $ages;
           $marital_status    = $row['maritalstatus'];
           $height            = $row['height'];
           $mother_tounge     = $row['mother_tongue'];
           $physical_status   = $row['disability'];
           $bodytype          = $row['body_type'];
           $eating_habits     = $row['eating_habits'];
           $smoking_habits    = $row['smoking_habits'];
           $drinking_habits   = $row['drinking_habits'];
           $religion          = $row['religionid'];
           $caste             = $row['caste'];
           $star              = $row['star'];
           $chevvai_dosham    = $row['dhosam'];
           $education         = $row['education'];
           $occupation        = $row['occupation'];
           $annual_income     = $row['currency_value'];
           $livingin          = $row['work_location'];
           $citizenship       = $row['citizenship'];
           
           
        }
    
    
     @$pdata = $this->db->where('profile_id',$partnerid)->get('partner_pref')->result_array();
     
    
    if($pdata)
    {
        foreach($pdata as $r)
        {
        
           $p_age_min           = $r['p_age_min'];
           $p_age_max           = $r['p_age_max'];
           $p_marital_status    = $r['p_marital_status'];
           $p_height_min        = $r['p_height_min'];
           $p_height_max        = $r['p_height_max'];
           $p_mother_tounge     = $r['p_mother_tounge'];
           $p_mother_tounges    = explode(',',$r['p_mother_tounge']);
           $p_physical_status   = $r['p_physical_status'];
           $p_bodytype          = $r['p_bodytype'];
           $p_eating_habits     = $r['p_diet'];
           $p_smoking_habits    = $r['p_smoke'];
           $p_drinking_habits   = $r['p_drink'];
           $p_religion          = $r['p_religion'];
           $p_religions         = explode(',',$r['p_religion']);
           $p_caste             = $r['p_caste'];
           $p_castes            = explode(',',$r['p_caste']);
           $p_subcaste          = $r['p_subcaste'];
           $p_subcastes         = explode(',',$r['p_subcaste']);
           $p_star              = $r['p_star'];
           $p_stars             = explode(',',$r['p_star']);
           $p_livingin          = $r['p_livingin'];
           $p_livingins         = explode(',',$r['p_livingin']);
           $p_citizenship       = $r['p_citizenship'];
           $p_citizenships      = explode(',',$r['p_citizenship']);
           $p_occupation        = $r['p_occupation'];
           $p_occupations       = explode(',',$r['p_occupation']);
           $p_high_degree       = $r['p_high_degree'] ;
           $p_high_degrees      = explode(',',$r['p_high_degree']);
        }
        
    }
    else
    {
        $sdata = $this->db->where('userid',$partnerid)->get('free_user')->result_array();
        
        foreach($sdata as $k)
        {
           $dob      = date('Y-m-d',strtotime($k['date_of_birth']));
	       $age      = (date('Y') - date('Y',strtotime($dob)));
	     
	       
	       $gender   = $k['gender'];
	       if($gender=='male')
	       {
	         $min_age  = $age - 7;
	         $max_age  = $age;
	       }
	       else
	       {
	         $min_age  = $age;
	         $max_age  = $age + 7;
	       }
            
           $p_age_min           = $min_age;
           $p_age_max           = $max_age;
           $p_marital_status    = $k['maritalstatus'];
           $p_height_min        = $k['height'];
           $p_height_max        = $k['height'];
           $p_eating_habits     = $k['eating_habits'];
           $p_smoking_habits    = $k['smoking_habits'];
           $p_drinking_habits   = $k['drinking_habits'];
           $p_bodytype          = $k['body_type'];
           $p_physical_status   = $k['disability'];
           $p_religion          = $k['religionid'];
           $p_religions         = explode(',',$k['religionid']);
           $p_caste             = $k['caste'];
           $p_castes            = explode(',',$k['caste']);
           $p_subcaste          = $k['subcaste'];
           $p_subcastes         = explode(',',$k['subcaste']);
           $p_mother_tounge     = $k['mother_tongue'];
           $p_mother_tounges    = explode(',',$k['mother_tongue']);
           $p_star              = 'Any';
           $p_stars             = 'Any';
           $p_livingin          = 'Any';
           $p_livingins         = 'Any';
           $p_citizenship       = 'Any';
           $p_citizenships      = 'Any';
           $p_occupation        = 'Any';
           $p_occupations       = 'Any';
           $p_high_degree       = 'Any';
           $p_high_degrees      = 'Any';
        }
        
    }
    
    foreach($view_data as $data) {
        
       $dob      = date('Y-m-d',strtotime($data['date_of_birth']));
	      $age      = (date('Y') - date('Y',strtotime($dob)));
	      
	      if($data['gender'] == 'male')
          {
              $genders  = 'female';
              $g_image  = 'noimage-female.png';
          }
          else
          {
              $genders = 'male';
              $g_image  = 'noimage-male.png';
          }
	   
	   $religions = $this->db->select('id')->where('religion',$data['religionid'])->get('religion')->row()->id;
	   
	   @$image  = $this->db->select('image_name')->where('userid',$data['userid'])->get('user_profile_images')->row()->image_name;
	   if($image){
	   
	        $profile_image = "http://indianmatrimony.co/upload/".$image;
	   
	   }
	   else {
	      $profile_image = "http://indianmatrimony.co/uploads/gallery/".$g_image; 
	   }
	   
	   $gall = $this->db->where('userid',$data['userid'])->get('photos')->result_array();
	   
	   $test = array();
       $url = "http://indianmatrimony.co/photos/";
       foreach($gall as $k){
           if($k['status']==0)
           {
               $images['status'] = 'No';
           }
           else
           {
               $images['status'] = 'Yes';
           }
           $images['url'] = $url.$k['file_name'];
	        array_push($test, $images);
       }
       
       if($data['caste_nobar']=='Yes')
       {
            $caste_nobar = 'Caste Nobar' ;
       }
       else
       {
            $caste_nobar = '' ; 
       }
       
       @$horoscope = $this->db->select('file_name')->where('userid',$data['userid'])->get('horoscope')->row()->file_name;
       
       if($horoscope)
       {
           $horoscope_url = "http://indianmatrimony.co/horoscope/".$horoscope;
       }
       else
       {
           $horoscope_url = '';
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
       $res['horoscope']                  = $horoscope_url;
        
    }
    
    $pdatas['profile'] = $res;
    
    $match_datas = array();
    //print_r($p_star); exit;
    if(@$p_age_min <= $age && $age <= @$p_age_max)
    {
        $adatas['name'] = 'Age';
        $adatas['status'] = 'Yes';
        $adatas['detail'] = $p_age_min.' - '.$p_age_max.' '.'Yrs';
    }
    
    else
    {
        $adatas['name'] = 'Age';
        $adatas['status'] = 'No';
        $adatas['detail'] = $p_age_min.' - '.$p_age_max.' '.'Yrs';
    }
    
    
    array_push($match_datas, $adatas);
    
    if(@$p_religion=='Any')
    {
        $rdatas['name'] = 'Religion';
        $rdatas['status'] = 'Yes';
        $rdatas['detail'] = $p_religion;
    }
    else if($p_religion == $religion){
        $rdatas['name'] = 'Religion';
        $rdatas['status'] = 'Yes';
        $rdatas['detail'] = $p_religion;
    }
    else
    {
        $rdatas['name'] = 'Religion';
        $rdatas['status'] = 'No';
        $rdatas['detail'] = $p_religion;
    }
    
    array_push($match_datas, $rdatas);
    
    if(@$p_caste=='Any')
    {
        $cdatas['name'] = 'Caste';
        $cdatas['status'] = 'Yes';
        $cdatas['detail'] = $p_caste;
    }
    else if(@$p_caste == $caste){
        $cdatas['name'] = 'Caste';
        $cdatas['status'] = 'Yes';
        $cdatas['detail'] = $p_caste;
    }
    else
    {
        $cdatas['name'] = 'Caste';
        $cdatas['status'] = 'No';
        $cdatas['detail'] = $p_caste;
    }
   
    array_push($match_datas, $cdatas);
    
    if(@$p_star=='Any')
    {
        $sdatas['name'] = 'Star';
        $sdatas['status'] = 'Yes';
        $sdatas['detail'] = $p_star;
    }
    elseif(@$p_star==$star)
    {
        $sdatas['name'] = 'Star';
        $sdatas['status'] = 'Yes';
        $sdatas['detail'] = $p_star;
    }
    else
    {
        $sdatas['name'] = 'Star';
        $sdatas['status'] = 'No';
        $sdatas['detail'] = $p_star;
    }
    
    
    array_push($match_datas, $sdatas);
    
    if(@$p_physical_status=='Any')
    {
        $phdatas['name'] = 'Physical status';
        $phdatas['status'] = 'Yes';
        $phdatas['detail'] = $p_physical_status;
    }
    elseif(@$p_physical_status==$physical_status)
    {
        $phdatas['name'] = 'Physical status';
        $phdatas['status'] = 'Yes';
        $phdatas['detail'] = $p_physical_status;
    }
    else
    {
        $phdatas['name'] = 'Physical status';
        $phdatas['status'] = 'No';
        $phdatas['detail'] = $p_physical_status;
    }
    
    array_push($match_datas, $phdatas);
    
    if($p_eating_habits == 'Any')
    {
        $edatas['name'] = 'Eating Habits';
        $edatas['status'] = 'Yes';
        $edatas['detail'] = $p_eating_habits;
    }
    elseif($eating_habits == $p_eating_habits)
    {
        $edatas['name'] = 'Eating Habits';
        $edatas['status'] = 'Yes'; 
        $edatas['detail'] = $p_eating_habits;
    }
    else
    {
        $edatas['name'] = 'Eating Habits';
         $edatas['status'] = 'No';
         $edatas['detail'] = $p_eating_habits;
    }
    
   
    array_push($match_datas, $edatas);
    
    if($p_drinking_habits == 'Any')
    {
        $ddatas['name'] = 'Drinking Habits';
        $ddatas['status'] = 'Yes';
        $ddatas['detail'] = $p_drinking_habits;
    }
    elseif($p_drinking_habits == $drinking_habits)
    {
        $ddatas['name'] = 'Drinking Habits';
        $ddatas['status'] = 'Yes'; 
        $ddatas['detail'] = $p_drinking_habits;
    }
    else
    {
         $ddatas['name'] = 'Drinking Habits';
         $ddatas['status'] = 'No';
         $ddatas['detail'] = $p_drinking_habits;
    }
    
   
    array_push($match_datas, $ddatas);
    
    if($p_smoking_habits == 'Any')
    {
        $smdatas['name'] = 'Smoking Habits';
        $smdatas['status'] = 'Yes';
        $smdatas['detail'] = $p_smoking_habits; 
    }
    elseif($p_smoking_habits == $smoking_habits)
    {
        $smdatas['name'] = 'Smoking Habits';
        $smdatas['status'] = 'Yes'; 
        $smdatas['detail'] = $p_smoking_habits;
    }
    else
    {
         $smdatas['name'] = 'Smoking Habits';
         $smdatas['status'] = 'No';
         $smdatas['detail'] = $p_smoking_habits;
    }
    
    
    array_push($match_datas, $smdatas);
    
    if($p_occupations == 'Any')
    {
        $odatas['name'] = 'Occupation';
        $odatas['status'] = 'Yes';
        $odatas['detail'] = $p_occupation;
    }
    elseif(in_array($occupation, $p_occupations))
    {
        $odatas['name'] = 'Occupation';
        $odatas['status'] = 'Yes'; 
        $odatas['detail'] = $p_occupation;
    }
    else
    {
         $odatas['name'] = 'Occupation';
         $odatas['status'] = 'No';
         $odatas['detail'] = $p_occupation;
    }
    
    array_push($match_datas, $odatas);
    
    if($p_livingins == 'Any')
    {
        $ldatas['name'] = 'Livingin';
        $ldatas['status'] = 'Yes';
        $ldatas['detail'] = $p_livingin;
    }
    elseif(in_array($livingin, $p_livingins))
    {
        $ldatas['name'] = 'Livingin';
        $ldatas['status'] = 'Yes'; 
        $ldatas['detail'] = $p_livingin;
    }
    else
    {
         $ldatas['name'] = 'Livingin';
         $ldatas['status'] = 'No';
         $ldatas['detail'] = $p_livingin;
    }
    
    array_push($match_datas, $ldatas);
    
    $list_data = array();
    $ins_data = $this->db->where('list_userid',$userid)->where('partnerid',$partnerid)->get('interest_list')->result_array();
    
    if($ins_data)
    {
        foreach($ins_data as $ins)
        {
            if($ins['interest_status']==1)
            {
                $status = 'Sent';
            }
            else if($ins['interest_status']==2)
            {
                $status = 'Accepted';
            }
            else
            {
                $status = 'Declined';
            }
        }
        $ins_datas['Interest_sent']   = 'Yes';
        $ins_datas['Interest_status'] = $status;
        
    }
    else
    {
        $ins_datas['Interest_sent']   = 'No';
        $ins_datas['Interest_status'] = '';
    }
    
    array_push($list_data, $ins_datas);
    
    $list_receive = array();
    $rev_data = $this->db->where('list_userid',$partnerid)->where('partnerid',$userid)->get('interest_list')->result_array();
    
    if($rev_data)
    {
        foreach($rev_data as $irev)
        {
            if($irev['interest_status']==1)
            {
                $status = 'Receive';
            }
            else if($irev['interest_status']==2)
            {
                $status = 'Accepted';
            }
            else
            {
                $status = 'Declined';
            }
        }
        $list_receive['Interest_receive']   = 'Yes';
        $list_receive['Interest_status'] = $status;
        
    }
    else
    {
        $list_receive['Interest_receive']   = 'No';
        $list_receive['Interest_status'] = '';
    }
    
    array_push($list_data, $list_receive);
    
    $shortlist_data = array();
    $short_data = $this->db->where('userid',$userid)->where('partnerid',$partnerid)->get('shortlist_detail')->result_array();
    
    if($short_data)
    {
        $short_datas['shortlist']   = 'Yes';
        
    }
    else
    {
        $short_datas['shortlist']   = 'No';
    }
    
    array_push($shortlist_data, $short_datas);
    
    $pdatas['preference_match'] = $match_datas;
    $pdatas['Interest']         = $list_data;
    $pdatas['short_list']       = $short_datas;
    
    echo json_encode($pdatas);
    
    
}

public function awaiting_list_limit()
{
  
   $userid = $_POST['userid'];
    
    $gender = $this->db->select('gender')->where('userid',$userid)->get('free_user')->row()->gender;
   
    
     $this->db->where('partnerid',$userid);
     $this->db->where('interest_status',1);
     $querys = $this->db->order_by('rand()')->limit(5)->get('interest_list')->result_array();
     
     if($querys)
     {
         
         foreach($querys as $r)
         {
             
          $userids = $r['list_userid'];
          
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

public function awaiting_list()
{
  
   $userid = $_POST['userid'];
    
    $gender = $this->db->select('gender')->where('userid',$userid)->get('free_user')->row()->gender;
   
    
     $this->db->where('partnerid',$userid);
     $this->db->where('interest_status',1);
     $querys = $this->db->get('interest_list')->result_array();
     
     if($querys)
     {
         
         foreach($querys as $r)
         {
             
          $userids = $r['list_userid'];
          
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


public function profile_viewedbyme()
{
    
    $userid = $_POST['userid'];
    
    $gender = $this->db->select('gender')->where('userid',$userid)->get('free_user')->row()->gender;
   
    
     $this->db->where('userid',$userid);
     $querys = $this->db->get('viewed_myprofile')->result_array();
     
     if($querys)
     {
         
         foreach($querys as $r)
         {
             
          $userids = $r['partnerid'];
          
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
	   
	   @$religions = $this->db->select('id')->where('religion',$data['religionid'])->get('religion')->row()->id;
	   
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

public function add_shortlist()
{
    $userid     = $_POST['userid'];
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

public function shortlisted_byme()
{
    
    $userid = $_POST['userid'];
    
    $gender = $this->db->select('gender')->where('userid',$userid)->get('free_user')->row()->gender;
   
    
     $this->db->where('userid',$userid);
     $querys = $this->db->get('shortlist_detail')->result_array();
     
     if($querys)
     {
         
         foreach($querys as $r)
         {
             
          $userids = $r['partnerid'];
          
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


    public function view_contact()
{
    $userid     = $_POST['userid'];
    $partnerid  = $_POST['partnerid'];
    
    $usertype = $this->db->select('usertype')->where('userid',$partnerid)->get('free_user')->row()->usertype;
    
    if($usertype=='free_user')
    {
        $status = 2;
    }
    else
    {
        $status = 1;
    }
    
    $datas = $this->db->where('userid',$userid)->where('partnerid',$partnerid)->get('contact_view')->num_rows();
	
	
	if($datas > 0)
	{
	    $data_ad = array('last_update' => date('Y-m-d H:i:s'));
	    $results = $this->db->where('userid',$userid)->where('partnerid',$partnerid)->update('contact_view',$data_ad);
	    
	}
	else
	{
        
        $view_data = array('date'        =>date('Y-m-d'),
                           'userid'      => $userid,
                           'partnerid'   => $partnerid,
                           'last_update' => date('Y-m-d H:i:s'),
                           'status'      => $status
                          );
                          
        $results = $this->db->insert('contact_view',$view_data);
        
	}
	
	if($results)
	{
	    if($usertype=='free_user')
        {
            $mobileno = $this->db->select('mobileno')->where('userid',$partnerid)->where('status >',0)->get('free_user')->row()->mobileno;
            
    	    $res['result']   = 'Success';
    	    $res['mobileno'] =  $mobileno;
        }
        else
        {
            $res['result']  = 'Waiting For Approval';
            $res['mobileno'] = '';
        }
	}
	else
	{
	    $res['result']  = 'Failed';
	    $res['mobileno'] = '';
	}
	
	echo json_encode($res);
    
}

public function contact_viewed_byme()
{
    
    $userid = $_POST['userid'];
    
    $gender = $this->db->select('gender')->where('userid',$userid)->get('free_user')->row()->gender;
   
    
     $this->db->where('userid',$userid);
     $this->db->where('status',2);
     $querys = $this->db->get('contact_view')->result_array();
     
     if($querys)
     {
         
         foreach($querys as $r)
         {
             
          $userids = $r['partnerid'];
          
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


public function viewed_mycontact()
{
    
    $userid = $_POST['userid'];
    
    $gender = $this->db->select('gender')->where('userid',$userid)->get('free_user')->row()->gender;
   
    
     $this->db->where('partnerid',$userid);
     $this->db->where('status',2);
     $querys = $this->db->get('contact_view')->result_array();
     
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

public function interest_sent_list()
{
  
   $userid = $_POST['userid'];
    
    $gender = $this->db->select('gender')->where('userid',$userid)->get('free_user')->row()->gender;
   
    
     $this->db->where('list_userid',$userid);
     $this->db->where('interest_status',1);
     $querys = $this->db->get('interest_list')->result_array();
     
     if($querys)
     {
         
         foreach($querys as $r)
         {
             
          $userids = $r['partnerid'];
          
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
	   
	   @$religions = $this->db->select('id')->where('religion',$data['religionid'])->get('religion')->row()->id;
	   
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

public function interest_accept_list()
{
  
   $userid = $_POST['userid'];
    
    $gender = $this->db->select('gender')->where('userid',$userid)->get('free_user')->row()->gender;
   
    
     $this->db->where('list_userid',$userid);
     $this->db->where('interest_status',2);
     $querys = $this->db->get('interest_list')->result_array();
     
     if($querys)
     {
         
         foreach($querys as $r)
         {
             
          $userids = $r['partnerid'];
          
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
	   
	   @$religions = $this->db->select('id')->where('religion',$data['religionid'])->get('religion')->row()->id;
	   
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




public function products()
{       
    $this->load->library('upload');
    $dataInfo = array();
    $files = $_FILES;
  
    $cpt = count($_FILES['userfile']['name']);
    
    for($i=0; $i<$cpt; $i++)
    {           
        $_FILES['userfile']['name']= $files['userfile']['name'][$i];
        $_FILES['userfile']['type']= $files['userfile']['type'][$i];
        $_FILES['userfile']['tmp_name']= $files['userfile']['tmp_name'][$i];
        $_FILES['userfile']['error']= $files['userfile']['error'][$i];
        $_FILES['userfile']['size']= $files['userfile']['size'][$i];    

        $this->upload->initialize($this->set_upload_options());
        $this->upload->do_upload();
        $dataInfo[] = $this->upload->data();
    }

    $data = array(
        'name' => $this->input->post('pd_name'),
        'prod_image' => $dataInfo[0]['file_name'],
        'prod_image1' => $dataInfo[1]['file_name'],
        'prod_image2' => $dataInfo[2]['file_name'],
        'created_time' => date('Y-m-d H:i:s')
     );
     $result_set = $this->db->insert('products',$data);
}

private function set_upload_options()
{   
    //upload an image options
    $config = array();
    $config['upload_path'] = './products/';
    $config['allowed_types'] = 'gif|jpg|png';
    $config['max_size']      = '0';
    $config['overwrite']     = FALSE;

    return $config;
}

public function favourite_searchescount()
{
    $userid = $this->input->post('userid');
    
    $professions = $this->db->where('profile_id',$userid)->get('partner_pref')->result_array();
    
   // print_r($professions); exit;
    if($professions)
    {
        foreach($professions as $r)
        {
            $profession     = explode(',',$r['p_occupation']);
            $education      = explode(',',$r['p_high_degree']);
            $caste          = explode(',',$r['p_caste']);
            $city           = explode(',',$r['p_city']);
        }
        
    }
    else
    {
        $profession = '';
        $education  = '';
        $caste      = '';
        $city       = '';
    }
    
    $gender = $this->db->select('gender')->where('userid',$userid)->get('free_user')->row()->gender;
    
    if($gender=='male')
    {
        $genders = 'female';
    }
    else
    {
        $genders = 'male';
    }
    
    // Profession Count
    
    $count = count($profession);
    
    $query = "SELECT * FROM `free_user` WHERE `mobile_verification_status` = 2 AND `gender` = '$genders' ";
    
    if($profession[0] == 'Any')
    {
        
    }
    else
    {
        
        if($count==1)
        {
            $query .=" AND ";
            $query .=" `occupation` = '$profession[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$count;$i++)
            {
                if ($i == 0) {
                    $query .=" `occupation` = '$profession[$i]' ";
                } else {
                    $query .="OR `occupation` = '$profession[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
   //$res = $this->db->query($query)->result_array();
   //print_r($res); exit;
   
    $profession_count = $this->db->query($query)->num_rows();
    
    // Education Count
    
    $ecount = count($education);
    
    $equery = "SELECT * FROM `free_user` WHERE `mobile_verification_status` = 2 AND `gender` = '$genders' ";
    
    
    if($education[0] == 'Any')
    {
        
    }
    
    else
    {
        
        if($ecount==1)
        {
            $equery .=" AND ";
            $equery .=" `education` = '$education[0]' ";
        } 
        else 
        {
            $equery .=" AND ";
            $equery .=" ( ";
            for($i=0;$i<$ecount;$i++)
            {
                if ($i == 0) {
                    $equery .=" `education` = '$education[$i]' ";
                } else {
                    $equery .="OR `education` = '$education[$i]' ";
                }
            
            }
            $equery .=" ) ";
        }
    }
    
   
    $education_count = $this->db->query($equery)->num_rows();
  
    
    
    // Caste Count
    
   
    $caste_count = $this->db->where('gender',$genders)->where('mobile_verification_status',2)->where('caste_nobar','yes')->get('free_user')->num_rows();
   
    
    
    // City Count
    
    $cicount = count($city);
    
    $ciquery = "SELECT * FROM `free_user` WHERE `mobile_verification_status` = 2 AND `gender` = '$genders' ";
    
    if($city[0] == 'Any')
    {
        
    }
    else
    {
        
        if($cicount==1)
        {
            $ciquery .=" AND ";
            $ciquery .=" `city` = '$city[0]' ";
        } 
        else 
        {
            $ciquery .=" AND ";
            $ciquery .=" ( ";
            for($i=0;$i<$cicount;$i++)
            {
                if ($i == 0) {
                    $ciquery .=" `city` = '$city[$i]' ";
                } else {
                    $ciquery .="OR `city` = '$city[$i]' ";
                }
            
            }
            $ciquery .=" ) ";
        }
    }
   
    $city_count = $this->db->query($ciquery)->num_rows();
    
    
    $res['profession_count'] = $profession_count;
    $res['education_count']  = $education_count;
    $res['caste_count']      = $caste_count;
    $res['city_count']       = $city_count;
    
    
  echo json_encode($res);
    
}


public function profession_list()
{
    $userid = $this->input->post('userid');
    
    $professions = $this->db->select('p_occupation')->where('profile_id',$userid)->get('partner_pref')->row()->p_occupation;
    
   
    $profession = explode(',',$professions);
    
    $gender = $this->db->select('gender')->where('userid',$userid)->get('free_user')->row()->gender;
    
    if($gender=='male')
    {
        $genders = 'female';
    }
    else
    {
        $genders = 'male';
    }
    
    $count = count($profession);
    
    $query = "SELECT * FROM `free_user` WHERE `mobile_verification_status` = 2 AND `gender` = '$genders' ";
    
    if($profession[0] == 'Any')
    {
        
    }
    else
    {
        
        if($count==1)
        {
            $query .=" AND ";
            $query .=" `occupation` = '$profession[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$count;$i++)
            {
                if ($i == 0) {
                    $query .=" `occupation` = '$profession[$i]' ";
                } else {
                    $query .="OR `occupation` = '$profession[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
   $querys = $this->db->query($query)->result_array();
   //print_r($query); exit;
   
   if($querys)
     {
         
         foreach($querys as $data)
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


public function education_list()
{
    $userid = $this->input->post('userid');
    
    $educations = $this->db->select('p_high_degree')->where('profile_id',$userid)->get('partner_pref')->row()->p_high_degree;
    
   
    $education = explode(',',$educations);
    
    $gender = $this->db->select('gender')->where('userid',$userid)->get('free_user')->row()->gender;
    
    if($gender=='male')
    {
        $genders = 'female';
    }
    else
    {
        $genders = 'male';
    }
    
    $count = count($education);
    
    $query = "SELECT * FROM `free_user` WHERE `mobile_verification_status` = 2 AND `gender` = '$genders' ";
    
    if($education[0] == 'Any')
    {
        
    }
    else
    {
        
        if($count==1)
        {
            $query .=" AND ";
            $query .=" `education` = '$education[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$count;$i++)
            {
                if ($i == 0) {
                    $query .=" `education` = '$education[$i]' ";
                } else {
                    $query .="OR `education` = '$education[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
   $querys = $this->db->query($query)->result_array();
   //print_r($query); exit;
   
   if($querys)
     {
         
         foreach($querys as $data)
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

public function caste_nobar()
{
    $userid = $this->input->post('userid');
    
    
    $gender = $this->db->select('gender')->where('userid',$userid)->get('free_user')->row()->gender;
    
    if($gender=='male')
    {
        $genders = 'female';
    }
    else
    {
        $genders = 'male';
    }
    
    
   $querys = $this->db->where('gender',$genders)->where('mobile_verification_status',2)->where('caste_nobar','yes')->where('status >',0)->get('free_user')->result_array();
    
   
   if($querys)
     {
         
         foreach($querys as $data)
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
       $res['caste_nobar']                = '';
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

public function fav_location_list()
{
    $userid = $this->input->post('userid');
    
    $citys = $this->db->select('p_city')->where('profile_id',$userid)->get('partner_pref')->row()->p_city;
    
   
    $city = explode(',',$citys);
    
    $gender = $this->db->select('gender')->where('userid',$userid)->get('free_user')->row()->gender;
    
    if($gender=='male')
    {
        $genders = 'female';
    }
    else
    {
        $genders = 'male';
    }
    
    $count = count($city);
    
    $query = "SELECT * FROM `free_user` WHERE `mobile_verification_status` = 2 AND `gender` = '$genders' ";
    
    if($city[0] == 'Any')
    {
        
    }
    else
    {
        
        if($count==1)
        {
            $query .=" AND ";
            $query .=" `city` = '$city[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$count;$i++)
            {
                if ($i == 0) {
                    $query .=" `city` = '$city[$i]' ";
                } else {
                    $query .="OR `city` = '$city[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
   $querys = $this->db->query($query)->result_array();
   //print_r($query); exit;
   
   if($querys)
     {
         
         foreach($querys as $data)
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



public function basic_search()
{
    
    $userid         = $_POST['userid'];
    $from_age       = $_POST['fromage'];
    $to_age         = $_POST['toage'];
    $from_height    = $_POST['from_height'];
    $to_height      = $_POST['to_height'];
    $marital_status = explode(',',$_POST['marital_status']);
    $religion       = explode(',',$_POST['religion']);
    $caste          = explode(',',$_POST['caste']);
    $mother_tongue  = explode(',',$_POST['mother_tongue']);
    $work_location  = explode(',',$_POST['work_location']);
    $state          = explode(',',$_POST['state']);
    $city           = explode(',',$_POST['city']);
   
    $gender = $this->db->select('gender')->where('userid',$userid)->get('free_user')->row()->gender;
    
    if($gender=='male')
    {
        $genders = 'female';
    }
    else
    {
        $genders = 'male';
    }
    
    $query = "SELECT * FROM `free_user` WHERE `mobile_verification_status` = 2 AND `gender` = '$genders' AND `status` > 0 AND `age` >= '$from_age' AND `age` <= '$to_age' ";
    
    // Marital Status loop
    
    $mcount = count($marital_status);
    
    if($marital_status[0] == 'Any')
    {
        
    }
    else if($marital_status[0] == '')
    {
        
    }
    else
    {
        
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
    
    // Religion loop
    
    $rcount = count($religion);
    
    if($religion[0] == 'Any')
    {
        
    }
    else if($religion[0] == '')
    {
        
    }
    else
    {
        
        if($rcount==1)
        {
            $query .=" AND ";
            $query .=" `religionid` = '$religion[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$rcount;$i++)
            {
                if ($i == 0) {
                    $query .=" `religionid` = '$religion[$i]' ";
                } else {
                    $query .="OR `religionid` = '$religion[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    // Caste loop
    
    $ccount = count($caste);
    
    if($caste[0] == 'Any')
    {
        
    }
    else
    {
        
        if($ccount==1)
        {
            $query .=" AND ";
            $query .=" `caste` = '$caste[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$ccount;$i++)
            {
                if ($i == 0) {
                    $query .=" `caste` = '$caste[$i]' ";
                } else {
                    $query .="OR `caste` = '$caste[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    // Mothertongue loop
    
    $mtcount = count($mother_tongue);
    
    if($mother_tongue[0] == 'Any')
    {
        
    }
    else if($mother_tongue[0] == '')
    {
        
    }
    else
    {
        
        if($mtcount==1)
        {
            $query .=" AND ";
            $query .=" `mother_tongue` = '$mother_tongue[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$mtcount;$i++)
            {
                if ($i == 0) {
                    $query .=" `mother_tongue` = '$mother_tongue[$i]' ";
                } else {
                    $query .="OR `mother_tongue` = '$mother_tongue[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    // Work Location loop
    
    $wcount = count($work_location);
    
    if($work_location[0] == 'Any')
    {
        
    }
    else if($work_location[0] == '')
    {
        
    }
    else
    {
        
        if($wcount==1)
        {
            @$works = $this->db->select('country')->where('countryid',$work_location[0])->get('country')->row()->country;
            $query .=" AND ";
            $query .=" `work_location` = '$works' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$wcount;$i++)
            {
                if ($i == 0) {
                    $works = $this->db->select('country')->where('countryid',$work_location[$i])->get('country')->row()->country;
                    $query .=" `work_location` = '$works' ";
                } else {
                    $works = $this->db->select('country')->where('countryid',$work_location[$i])->get('country')->row()->country;
                    $query .="OR `work_location` = '$works' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    // State loop
    
    $scount = count($state);
    
    if($state[0] == 'Any')
    {
        
    }
    else if($state[0] == '')
    {
        
    }
    else
    {
        
        if($scount==1)
        {
            @$states = $this->db->select('statename')->where('id',$state[0])->get('state')->row()->statename;
            $query .=" AND ";
            $query .=" `state` = '$states' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$scount;$i++)
            {
                $states = $this->db->select('statename')->where('id',$state[$i])->get('state')->row()->statename;
                if ($i == 0) {
                    $query .=" `state` = '$states' ";
                } else {
                    $query .="OR `state` = '$states' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    
     // City loop
    
    $citycount = count($city);
    
    if($city[0] == 'Any')
    {
        
    }
    else if($city[0] == '')
    {
        
    }
    else
    {
        
        if($citycount==1)
        {
            @$citys = $this->db->select('city')->where('id',$city[0])->get('city')->row()->city;
            $query .=" AND ";
            $query .=" `city` = '$citys' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$citycount;$i++)
            {
                $citys = $this->db->select('city')->where('id',$city[$i])->get('city')->row()->city;
                if ($i == 0) {
                    $query .=" `city` = '$citys' ";
                } else {
                    $query .="OR `city` = '$citys' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    
        $querys = $this->db->query($query)->result_array();
        
        
        
    if($querys)
    {
         
         foreach($querys as $r)
         {
             
          $userids = $r['userid'];
          
          $view_data = $this->db->where('userid',$userids)->get('free_user')->result_array();
          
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


public function advance_search()
{
    
    $userid         = $_POST['userid'];
    $from_age       = $_POST['fromage'];
    $to_age         = $_POST['toage'];
    $from_height    = $_POST['from_height'];
    $to_height      = $_POST['to_height'];
    $marital_status = explode(',',$_POST['marital_status']);
    $religion       = explode(',',$_POST['religion']);
    $caste          = explode(',',$_POST['caste']);
    $mother_tongue  = explode(',',$_POST['mother_tongue']);
    $work_location  = explode(',',$_POST['work_location']);
    $state          = explode(',',$_POST['state']);
    $city           = explode(',',$_POST['city']);
    $education      = explode(',',$_POST['education']);
    $occupation     = explode(',',$_POST['occupation']);
   
    $gender = $this->db->select('gender')->where('userid',$userid)->get('free_user')->row()->gender;
    
    if($gender=='male')
    {
        $genders = 'female';
    }
    else
    {
        $genders = 'male';
    }
    
    $query = "SELECT * FROM `free_user` WHERE `mobile_verification_status` = 2 AND `gender` = '$genders' AND `status` > 0  AND `age` >= '$from_age' AND `age` <= '$to_age' ";
    
    // Marital Status loop
    
    $mcount = count($marital_status);
    
    if($marital_status[0] == 'Any')
    {
        
    }
    else if($marital_status[0] == '')
    {
        
    }
    else
    {
        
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
    
    // Religion loop
    
    $rcount = count($religion);
    
    if($religion[0] == 'Any')
    {
        
    }
    else if($religion[0] == '')
    {
        
    }
    else
    {
        
        if($rcount==1)
        {
            $query .=" AND ";
            $query .=" `religionid` = '$religion[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$rcount;$i++)
            {
                if ($i == 0) {
                    $query .=" `religionid` = '$religion[$i]' ";
                } else {
                    $query .="OR `religionid` = '$religion[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    // Caste loop
    
    $ccount = count($caste);
    
    if($caste[0] == 'Any')
    {
        
    }
    else
    {
        
        if($ccount==1)
        {
            $query .=" AND ";
            $query .=" `caste` = '$caste[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$ccount;$i++)
            {
                if ($i == 0) {
                    $query .=" `caste` = '$caste[$i]' ";
                } else {
                    $query .="OR `caste` = '$caste[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    // Mothertongue loop
    
    $mtcount = count($mother_tongue);
    
    if($mother_tongue[0] == 'Any')
    {
        
    }
    else if($mother_tongue[0] == '')
    {
        
    }
    else
    {
        
        if($mtcount==1)
        {
            $query .=" AND ";
            $query .=" `mother_tongue` = '$mother_tongue[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$mtcount;$i++)
            {
                if ($i == 0) {
                    $query .=" `mother_tongue` = '$mother_tongue[$i]' ";
                } else {
                    $query .="OR `mother_tongue` = '$mother_tongue[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    // Work Location loop
    
    $wcount = count($work_location);
    
    if($work_location[0] == 'Any')
    {
        
    }
    else if($work_location[0] == '')
    {
        
    }
    else
    {
        
        if($wcount==1)
        {
            @$works = $this->db->select('country')->where('countryid',$work_location[0])->get('country')->row()->country;
            $query .=" AND ";
            $query .=" `work_location` = '$works' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$wcount;$i++)
            {
                if ($i == 0) {
                    $works = $this->db->select('country')->where('countryid',$work_location[$i])->get('country')->row()->country;
                    $query .=" `work_location` = '$works' ";
                } else {
                    $works = $this->db->select('country')->where('countryid',$work_location[$i])->get('country')->row()->country;
                    $query .="OR `work_location` = '$works' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    // State loop
    
    $scount = count($state);
    
    if($state[0] == 'Any')
    {
        
    }
    else if($state[0] == '')
    {
        
    }
    else
    {
        
        if($scount==1)
        {
            @$states = $this->db->select('statename')->where('id',$state[0])->get('state')->row()->statename;
            $query .=" AND ";
            $query .=" `state` = '$states' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$scount;$i++)
            {
                $states = $this->db->select('statename')->where('id',$state[$i])->get('state')->row()->statename;
                if ($i == 0) {
                    $query .=" `state` = '$states' ";
                } else {
                    $query .="OR `state` = '$states' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    
     // City loop
    
    $citycount = count($city);
    
    if($city[0] == 'Any')
    {
        
    }
    else if($city[0] == '')
    {
        
    }
    else
    {
        
        if($citycount==1)
        {
            @$citys = $this->db->select('city')->where('id',$city[0])->get('city')->row()->city;
            $query .=" AND ";
            $query .=" `city` = '$citys' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$citycount;$i++)
            {
                $citys = $this->db->select('city')->where('id',$city[$i])->get('city')->row()->city;
                if ($i == 0) {
                    $query .=" `city` = '$citys' ";
                } else {
                    $query .="OR `city` = '$citys' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    // Education loop
    
    $edcount = count($education);
    
    if($education[0] == 'Any')
    {
        
    }
    else if($education[0] == '')
    {
        
    }
    else
    {
        
        if($edcount==1)
        {
            $query .=" AND ";
            $query .=" `education` = '$education[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$edcount;$i++)
            {
                if ($i == 0) {
                    $query .=" `education` = '$education[$i]' ";
                } else {
                    $query .="OR `education` = '$education[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    // Occupation loop
    
    $occount = count($occupation);
    
    if($occupation[0] == 'Any')
    {
        
    }
    else if($occupation[0] == '')
    {
        
    }
    else
    {
        
        if($occount==1)
        {
            $query .=" AND ";
            $query .=" `occupation` = '$occupation[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$occount;$i++)
            {
                if ($i == 0) {
                    $query .=" `occupation` = '$occupation[$i]' ";
                } else {
                    $query .="OR `occupation` = '$occupation[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    
        $querys = $this->db->query($query)->result_array();
        
        
        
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

public function message()
{
    $userid     = $this->input->post('userid');
    $partnerid  = $this->input->post('partnerid');
    $message    = $this->input->post('message');
    
    @$partnername = $this->db->select('name')->where('userid',$partnerid)->get('free_user')->row()->name;
    
    //echo $this->db->last_query(); exit;
    
    $data = array('date'        => date('Y-m-d'),
                  'userid'      => $userid,
                  'partnerid'   => $partnerid,
                  'partnername' => $partnername,
                  'message'     => $message,
                  'type'        => 'Message',
                  'date_time'   => date('Y-m-d H:i:s'),
                  'status'      => 1,
                  'view_status' => 1
                 );
                 
    $result = $this->db->insert('message',$data);
    
    if($result)
    {
       $res['results'] = 'Success';
    }
    else
    {
        $res['results'] = 'Failed';
    }
    
    echo json_encode($res);
}

public function message_list()
{
    $ress =array();
    $userid = $this->input->post('userid');
    
    $msg = $this->db->select('partnerid')->group_by('partnerid')->where('userid',$userid)->get('message')->result_array();
    
    if($userid !='') {
    
    if($msg) {
        
        
        
        foreach($msg as $r)
        {
            $user_data = $this->db->where('userid',$r['partnerid'])->get('free_user')->result_array();
            
            foreach($user_data as $row) {
                
                if($row['gender'] == 'male')
                {
                    $g_image  = 'noimage-male.png';
                }
                else
                {
                    $g_image  = 'noimage-female.png';
                }
	   
	            @$image  = $this->db->select('image_name')->where('userid',$row['userid'])->get('user_profile_images')->row()->image_name;
	            if($image){
	                $profile_image = "http://indianmatrimony.co/upload/".$image;
	            }
	            else {
	                $profile_image = "http://indianmatrimony.co/uploads/gallery/".$g_image; 
	            }
	            $res['result']          = 'Success';
	            $res['userid']          = $row['userid'];
                $res['name']            = $row['name'];
                $res['profile_image']   = $profile_image;
                
                $ress[]                 = $res;
            }
        }
        
        
    } 
    else {
        
        $res['result']          = 'No Data';
        $res['userid']          = '';
        $res['name']            = '';
        $res['profile_image']   = '';
        
        $ress[]                 = $res;
    }
    
    }
    else {
        
        $res['result']          = 'No Data';
        $res['userid']          = '';
        $res['name']            = '';
        $res['profile_image']   = '';
        
        $ress[]                 = $res;
    }
    
    echo json_encode($ress);
}

public function message_details()
{
    $ress = array();
    $userid     = $this->input->post('userid');
    $partnerid  = $this->input->post('partnerid');
    
    $data = $this->db->where('userid',$userid)->where('partnerid',$partnerid)->get('message')->result_array();
    
    
    if($data) {
    $msg = array();
    
    foreach($data as $r) {
        $id   = $r['id'];
        array_push($msg,$id);
    }
    
    $datas = $this->db->where('userid',$partnerid)->where('partnerid',$userid)->get('message')->result_array();
    
    foreach($datas as $rs) {
        $id   = $rs['id'];
        
        array_push($msg,$id);
    }
    
    rsort($msg);
    
    foreach($msg as $row)
    {
        $msg_data = $this->db->where('id',$row)->get('message')->result_array();
        foreach($msg_data as $rd)
        {
            if($userid==$rd['userid']) {
                $type = 'Sent';
            } else {
                $type = 'Received';
            }
            if($rd['view_status']==1) {
                $status = 'Pending';
            } else {
                $status = 'Seen';
            }
            $res['result']      = 'Success';
            $res['message']     = $rd['message'];
            $res['date']        = date('d-m-Y',strtotime($rd['date_time']));
            $res['time']        = date('H:i:s',strtotime($rd['date_time']));
            $res['type']        = $type;
            $res['status']      = $status;
            
            $ress[] = $res;
        }
    }
    }
    else {
        $res['result']      = 'No Data';
        $res['message']     = '';
        $res['date_time']   = '';
        $res['type']        = '';
        $res['status']      = '';
            
        $ress[] = $res;
    }
    
    echo json_encode($ress);
   
    
}

public function message_viewstatus()
{
    
    $userid     = $this->input->post('userid');
    $partnerid  = $this->input->post('partnerid');
    
    $status = array('view_Status' => 2);
    
    $data = $this->db->where('userid',$partnerid)->where('partnerid',$userid)->where('type','Message')->get('message')->result_array();
    
    
    if($data) 
    {
        foreach($data as $r) {
            
            $datas = $this->db->where('id',$r['id'])->update('message',$status);
        }
    
        $res['result'] = 'Success';
    }
    else
    {
        $res['result'] = 'Failed';
    }
    
    echo json_encode($res);
    
    
    
}

public function photo_request()
{
    $userid     = $this->input->post('userid');
    $partnerid  = $this->input->post('partnerid');
    
    $datas = $this->db->where('userid',$userid)->where('partnerid',$partnerid)->get('message')->result_array();
    
    if($datas) {
    
    $gender = $this->db->select('gender')->where('userid',$userid)->get('free_user')->row()->gender;
    
    if($gender == 'male') {
        $message    = 'He has Request Add Your Profile photo';
    } else {
        $message    = 'She has Request Add Your Profile photo';
    }
    
    $partnername = $this->db->select('name')->where('userid',$partnerid)->get('free_user')->row()->name;
    
    $data = array('date'                => date('Y-m-d'),
                  'userid'              => $userid,
                  'partnerid'           => $partnerid,
                  'partnername'         => $partnername,
                  'message'             => $message,
                  'type'                => 'Photo Request',
                  'date_time'           => date('Y-m-d H:i:s'),
                  'status'              => 1,
                  'view_status'         => 1,
                  'nofification_status' => 1
                 );
                 
    $result = $this->db->insert('message',$data);
    
    if($result)
    {
       $res['results'] = 'Success';
    }
    else
    {
        $res['results'] = 'Failed';
    }
    } else {
        $res['results'] = 'Already Exits';
    }
    
    echo json_encode($res);
    
    
    
    
}

public function transaction()
{
    
    $data = array('date'                => date('Y-m-d'),
                  'userid'              => $_POST['userid'],
                  'name'                => $_POST['name'],
                  'plan'                => $_POST['plan'],
                  'amount'              => $_POST['amount'],
                  'transactionid'       => $_POST['transactionid'],
                  'validity'            => $_POST['validity'],
                  'date_time'           => date('Y-m-d H:i:s'),
                  'status'              => 1
                 );
                 
    $result = $this->db->insert('transaction_history',$data);
    
    if($result)
    {
       $res['results'] = 'Success';
    }
    else
    {
        $res['results'] = 'Failed';
    }
    
    
    echo json_encode($res);
    
}

public function transaction_history()
{
    $userid = $_POST['userid'];
    
    $trans = $this->db->where('userid',$userid)->get('transaction_history')->result_array();
    
    if($trans) {
        foreach($trans as $r) {
        
        $res['result']          = 'Success';
        $res['date']            = date('d-m-Y',strtotime($r['date']));
        $res['plan']            = $r['plan'];
        $res['amount']          = $r['amount'];
        $res['validity']        = $r['validity'];
        $res['transactionid']   = $r['transactionid'];
        
        $ress[]                 = $res;
    }   
    } else {
        
        $res['result']          = 'Nodata';
        $res['date']            = '';
        $res['plan']            = '';
        $res['amount']          = '';
        $res['validity']        = '';
        $res['transactionid']   = '';
        
        $ress[]                 = $res;
    }
    
    echo json_encode($ress);
    
}




}
ob_flush();
?>