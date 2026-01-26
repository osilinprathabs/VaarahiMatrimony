<?php
defined('BASEPATH') or exit('No direct script access allowed');
error_reporting(0);
class Register extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        date_default_timezone_set('Asia/Kolkata');
        // $this->load->model('common_model', 'common');
        // $this->load->model('loginmodel', 'model');
        //$this->load->library('email'); 
    }

    public function index()
    {
        $this->load->view('includes/header');
        $this->load->view('register');
        $this->load->view('includes/footer');
        $this->load->view('includes/register_footer');
    }

    public function insert_data()
    {
        //  print_r($_POST); exit;
        // echo "<pre>"; print_r($_POST); exit;
        $userid                 = $this->get_userid();
        $mobileno = $this->input->post('mobileno');

        @$get_mobile = $this->db->where('mobileno', $mobileno)->get('free_user')->row()->mobileno;

        $data['userid']             = $userid;
        $data['date']               = date('Y-m-d');
        $data['name']               = $this->input->post('name');
        $data['onbehalf']           = $this->input->post('onbehalf');
        $data['gender']             = $this->input->post('gender');
        $data['emailid']            = $this->input->post('email');
        $data['mobileno']           = $this->input->post('mobileno');
        $data['password']           = $this->input->post('password');
        $data['confirm_password']   = $this->input->post('confirm_password');
        if ($get_mobile) {
            $res = $this->db->where('mobileno', $mobileno)->update('free_user', $data);
            $insert_id = $this->db->where('mobileno', $mobileno)->get('free_user')->row()->id;
        } else {
            $res = $this->db->insert('free_user', $data);
            $insert_id = $this->db->insert_id();
        }


        $data['insert_id'] = $insert_id;

        if ($res) {
            $this->load->view('includes/header');
            $this->load->view('register', $data);
            $this->load->view('includes/footer');
            $this->load->view('includes/register_footer');
        } else {
            redirect('home');
        }
    }


    public function insert()
    {
        //echo "<pre>"; print_r($_POST); exit;
        $insert_id              = $this->input->post('insert_id');
        if ($_FILES['profile_img']['name'] != '') {
            $config['upload_path']          = './uploads/';
            $config['allowed_types']        = 'gif|jpg|png';
            $config['max_size']             = '*';
            $config['max_width']            = '*';
            $config['max_height']           = '*';

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('profile_img')) {
                $error = array('error' => $this->upload->display_errors());
            } else {
                $img_data = array('upload_data' => $this->upload->data());
            }
            //  print_r($img_data); exit;
            foreach ($img_data as $r) {
                @$uploadImgData['image_name'] = $r['file_name'];
                @$uploadImgData['userid'] = $insert_id;
            }

            @$this->db->insert('profile_images', $uploadImgData);
        }
        if ($_FILES['aadhaar']['name'] != '') {
            $config['upload_path']          = './uploads/';
            $config['allowed_types']        = 'gif|jpg|png';
            $config['max_size']             = '*';
            $config['max_width']            = '*';
            $config['max_height']           = '*';

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('aadhaar')) {
                $error = array('error' => $this->upload->display_errors());
            } else {
                $img_data = array('upload_data' => $this->upload->data());
            }
            //  print_r($img_data); exit;
            foreach ($img_data as $r) {
                @$uploadImgData['image_name'] = $r['file_name'];
                @$uploadImgData['userid'] = $insert_id;
            }

            @$this->db->insert('aadhaar_image', $uploadImgData);
        }
        if ($_FILES['passport']['name'] != '') {
            $config['upload_path']          = './uploads/';
            $config['allowed_types']        = 'gif|jpg|png';
            $config['max_size']             = '*';
            $config['max_width']            = '*';
            $config['max_height']           = '*';

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('passport')) {
                $error = array('error' => $this->upload->display_errors());
            } else {
                $img_data = array('upload_data' => $this->upload->data());
            }
            //  print_r($img_data); exit;
            foreach ($img_data as $r) {
                @$uploadImgData['image_name'] = $r['file_name'];
                @$uploadImgData['userid'] = $insert_id;
            }

            @$this->db->insert('aadhaar_image', $uploadImgData);
        }

        if ($_FILES['jathagam']['name'] != '') {
            $config['upload_path']          = './jathagam/';
            $config['allowed_types']        = 'gif|jpg|png';
            $config['max_size']             = '*';
            $config['max_width']            = '*';
            $config['max_height']           = '*';

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('jathagam')) {
                $error = array('error' => $this->upload->display_errors());
            } else {
                $img_data = array('upload_data' => $this->upload->data());
            }
            //  print_r($img_data); exit;
            foreach ($img_data as $r) {
                @$uploadImgData['image_name'] = $r['file_name'];
                @$uploadImgData['userid'] = $insert_id;
            }

            $this->db->insert('jathagam_images', $uploadImgData);
        }
        $raasi1 = $this->input->post('raasi_1');
        $raasi2 = $this->input->post('raasi_2');
        $raasi3 = $this->input->post('raasi_3');
        $raasi4 = $this->input->post('raasi_4');
        $raasi5 = $this->input->post('raasi_5');
        $raasi6 = $this->input->post('raasi_6');
        $raasi7 = $this->input->post('raasi_7');
        $raasi8 = $this->input->post('raasi_8');
        $raasi9 = $this->input->post('raasi_9');
        $raasi10 = $this->input->post('raasi_10');
        $raasi11 = $this->input->post('raasi_11');
        $raasi12 = $this->input->post('raasi_12');
        $amsam1 = $this->input->post('amsam_1');
        $amsam2 = $this->input->post('amsam_2');
        $amsam3 = $this->input->post('amsam_3');
        $amsam4 = $this->input->post('amsam_4');
        $amsam5 = $this->input->post('amsam_5');
        $amsam6 = $this->input->post('amsam_6');
        $amsam7 = $this->input->post('amsam_7');
        $amsam8 = $this->input->post('amsam_8');
        $amsam9 = $this->input->post('amsam_9');
        $amsam10 = $this->input->post('amsam_10');
        $amsam11 = $this->input->post('amsam_11');
        $amsam12 = $this->input->post('amsam_12');
        $data['member_id'] = $insert_id;

        //print_r($data); exit;
        $data['rasi_1'] = (@$raasi1 != '') ? (implode('||', @$raasi1)) : ($raasi1 = '');
        $data['rasi_2'] = (@$raasi2 != '') ? (implode('||', @$raasi2)) : ($raasi2 = '');
        $data['rasi_3'] = (@$raasi3 != '') ? (implode('||', @$raasi3)) : ($raasi3 = '');
        $data['rasi_4'] = (@$raasi4 != '') ? (implode('||', @$raasi4)) : ($raasi4 = '');
        $data['rasi_5'] = (@$raasi5 != '') ? (implode('||', @$raasi5)) : ($raasi5 = '');
        $data['rasi_6'] = (@$raasi6 != '') ? (implode('||', @$raasi6)) : ($raasi6 = '');
        $data['rasi_7'] = (@$raasi7 != '') ? (implode('||', @$raasi7)) : ($raasi7 = '');
        $data['rasi_8'] = (@$raasi8 != '') ? (implode('||', @$raasi8)) : ($raasi8 = '');
        $data['rasi_9'] = (@$raasi9 != '') ? (implode('||', @$raasi9)) : ($raasi9 = '');
        $data['rasi_10'] = (@$raasi10 != '') ? (implode('||', @$raasi10)) : ($raasi10 = '');
        $data['rasi_11'] = (@$raasi11 != '') ? (implode('||', @$raasi11)) : ($raasi11 = '');
        $data['rasi_12'] = (@$raasi2 != '') ? (implode('||', @$raasi2)) : ($raasi12 = '');
        $data['amsam_1'] = (@$amsam1 != '') ? (implode('||', @$amsam1)) : ($amsam1 = '');
        $data['amsam_2'] = (@$amsam2 != '') ? (implode('||', @$amsam2)) : ($amsam2 = '');
        $data['amsam_3'] = (@$amsam3 != '') ? (implode('||', @$amsam3)) : ($amsam3 = '');
        $data['amsam_4'] = (@$amsam4 != '') ? (implode('||', @$amsam4)) : ($amsam4 = '');
        $data['amsam_5'] = (@$amsam5 != '') ? (implode('||', @$amsam5)) : ($amsam5 = '');
        $data['amsam_6'] = (@$amsam6 != '') ? (implode('||', @$amsam6)) : ($amsam6 = '');
        $data['amsam_7'] = (@$amsam7 != '') ? (implode('||', @$amsam7)) : ($amsam7 = '');
        $data['amsam_8'] = (@$amsam8 != '') ? (implode('||', @$amsam8)) : ($amsam8 = '');
        $data['amsam_9'] = (@$amsam9 != '') ? (implode('||', @$amsam9)) : ($amsam9 = '');
        $data['amsam_10'] = (@$amsam10 != '') ? (implode('||', @$amsam10)) : ($amsam10 = '');
        $data['amsam_11'] = (@$amsam11 != '') ? (implode('||', @$amsam11)) : ($amsam11 = '');
        $data['amsam_12'] = (@$amsam12 != '') ? (implode('||', @$amsam12)) : ($amsam12 = '');

        $res1 = $this->db->insert('member_horoscope', $data);


        $dobs      = date('Y-m-d', strtotime($_POST['dob']));
        $age      = (date('Y') - date('Y', strtotime($dobs)));

        $subcastes       = $this->input->post('subcaste');
        //  @$sucaste_others = $this->input->post('sucaste_others');

        //  if($subcastes=='Others') {
        //      $subcaste = $subcastes.'-'.$sucaste_others;
        //  } else {
        //      $subcaste = $subcastes;
        //  }

        $email = $this->input->post('email');
        $userid = $this->db->where('id', $insert_id)->get('free_user')->row()->userid;

        $language = $this->input->post('language');

        //    $datas['emailid']               = $this->input->post('email');
        //  $datas['password']              = $this->input->post('password');
        $datas['name']                  = $this->input->post('name');
        $datas['gender']                = $this->input->post('gender');
        $datas['onbehalf']              = $this->input->post('onbehalf');
        $datas['birth_time']                = $this->input->post('birth_time');
        //    $datas['birth_state']            = $this->input->post('birth_state');
        $datas['birth_city']                = $this->input->post('birth_city');
        $datas['latitude']                = $this->input->post('latitude');
        $datas['longitude']               = $this->input->post('longitude');
       // $datas['languages_known']         = $this->input->post('languages_known');
       $datas = array(
        'languages_known' => $language,
    );
      
    
       

       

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
        $datas['no_of_siblings_married'] = $this->input->post('no_of_siblings_married');
        $datas['family_origin']         = $this->input->post('family_origin');
        $datas['family_type']           = $this->input->post('family_type');
        $datas['assets']                = implode('||', $this->input->post('assets'));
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


        //print_r($datas); exit;

        $result = $this->db->where('id', $insert_id)->update('free_user', $datas);

        if ($result == true) {
            $temp_data = array(
                'temp_email' => $email,
                'temp_userid' => $userid
            );
            $this->session->set_userdata($temp_data);
            // print_r($temp_data); exit;
            redirect('register/success');
        } else {
            redirect('home');
        }
    }

    public function success()
    {
        $this->load->view('includes/header');
        $this->load->view('register_successfully');
        $this->load->view('includes/footer');
    }

    public function get_userid()
    {

        $query_update1 = $this->db->order_by('id', 'desc')->limit(1)->get('free_user')->result_array();
        foreach ($query_update1 as $row) {
            $quotationnoss    = $row['userid'];
            $new_bond_prefix  = 'SSM';
            @$quotationnos    = str_replace($new_bond_prefix, '', $quotationnoss);
        }

        @$bond_no = $quotationnos;
        if (is_null($bond_no)) {
            $default_bond = 'SSM1001';
            $new_bond_noo = $default_bond;
        } else {
            $bondLen = strlen($bond_no);
            $bondOnlyNum = filter_var($quotationnos, FILTER_SANITIZE_NUMBER_INT);
            $new_bond_noo = $new_bond_prefix . sprintf('%0' . $bondLen . 'd', $bondOnlyNum + 1);
        }
        return $vid = $new_bond_noo;
    }


    public function getstate()
    {

        $country_id = $this->input->post('country_id');
        $states = $this->db->where('countryid', $country_id)->get('state')->result_array();
        if ($states) {
            foreach ($states as $row2) {
                $data['value'] = $row2['id'];
                $data['label'] = $row2['statename'];
                $json[] = $data;
            }
        } else {
            $json[] = '';
        }
        echo json_encode($json);
    }


    public function getcity()
    {
        $state_id = $this->input->post('state_id');
        $city = $this->db->where('stateid', $state_id)->get('city')->result_array();
        if ($city) {
            $html = '
            <div class="form-group">                        
            <select id="city" name="city" class="form-control" required>
            <option value="">Select City</option>';
            foreach ($city as $row2) {
                $data['value'] = $row2['id'];
                $data['label'] = $row2['city'];
                $json[] = $data;
            }
        } else {
            $json[] = '';
        }
        echo json_encode($json);
    }

    public function getcitys()
    {
        $state_id = $this->input->post('state_id');
        $city = $this->db->where('stateid', $state_id)->get('city')->result_array();
        if ($city) {
            $html = '
            <div class="form-group">                        
            <select id="city" name="city" class="form-control" required>
            <option value="">Select City</option>';
            foreach ($city as $row2) {
                $data['value'] = $row2['id'];
                $data['label'] = $row2['city'];
                $json[] = $data;
            }
        } else {
            $json[] = '';
        }
        echo json_encode($json);
    }

    public function getsubcaste()
    {
        $caste = $this->input->post('caste');
        $subcastes = $this->db->where('caste', $caste)->get('subcaste')->result_array();
        if ($subcastes) {
            $html = '
            <option value="">Select Subcaste</option>
            <option value="Others">Others</option>';
            foreach ($subcastes as $row2) {
                $html .= '<option value="' . $row2["id"] . '">' . $row2["subcaste"] . '</option>';
            }
        } else {
            $html = '
            <option value="">Select Caste</option>';
        }
        echo $html;
    }

    public function getgotharam()
    {
        $caste = $this->input->post('caste');
        $gotharam = $this->db->where('caste', $caste)->get('gotharam')->result_array();
        if ($gotharam) {

            foreach ($gotharam as $row2) {
                $data['value'] = $row2['id'];
                $data['label'] = $row2['gotharam'];
                $json[] = $data;
            }
        } else {
            $json[] = '';
        }
        echo json_encode($json);
    }

    public function getsubcastes()
    {
        $caste = $this->input->post('caste');
        $subcastes = $this->db->where_in('caste', $caste)->get('subcaste')->result_array();
        if ($subcastes) {
            $html = '
            <option value="">Select Subcaste</option>
            <option value="Others">Others</option>';
            foreach ($subcastes as $row2) {
                $html .= '<option value="' . $row2["id"] . '">' . $row2["subcaste"] . '</option>';
            }
        } else {
            $html = '
            <option value="">Select Caste</option>';
        }
        echo $html;
    }


    public function getstar()
    {
        $raasi = $this->input->post('raasi');
        $raasi = $this->db->where('rashi', $raasi)->get('star')->result_array();
        if ($raasi) {

            foreach ($raasi as $row2) {
                $data['value'] = $row2['id'];
                $data['label'] = $row2['name'];
                $json[] = $data;
            }
        } else {
            $json[] = '';
        }
        echo json_encode($json);
    }

    public function check_mobileno()
    {
        $mobileno = $this->input->post('mobileno');

        $res = $this->db->where('mobileno', $mobileno)->get('free_user')->result_array();
        if ($res) {
            $result = 'Yes';
        } else {
            $result = 'No';
        }

        echo $result;
    }
}
