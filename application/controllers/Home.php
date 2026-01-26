<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {
	public function index()
	{
		$this->load->view('includes/header');
		$this->load->view('dashboard');
		$this->load->view('includes/footer');
		$this->load->view('includes/dashboard_footer');
	}
	
	public function horoscope()
	{
		$this->load->view('includes/header');
		$this->load->view('edit_horoscope');
		$this->load->view('includes/footer');
	}
	
	public function insert()
	{
	  //   echo '<pre>'; print_r($_POST); exit;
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
	    $data['member_id'] = 8;
	    
	    //print_r($data); exit;
	    $data['rasi_1'] = (@$raasi1 != '') ? (implode('||',@$raasi1)) : ($raasi1 = '') ;
	    $data['rasi_2'] = (@$raasi2 != '') ? (implode('||',@$raasi2)) : ($raasi2 = '') ;
	    $data['rasi_3'] = (@$raasi3 != '') ? (implode('||',@$raasi3)) : ($raasi3 = '') ;
	    $data['rasi_4'] = (@$raasi4 != '') ? (implode('||',@$raasi4)) : ($raasi4 = '') ;
	    $data['rasi_5'] = (@$raasi5 != '') ? (implode('||',@$raasi5)) : ($raasi5 = '') ;
	    $data['rasi_6'] = (@$raasi6 != '') ? (implode('||',@$raasi6)) : ($raasi6 = '') ;
	    $data['rasi_7'] = (@$raasi7 != '') ? (implode('||',@$raasi7)) : ($raasi7 = '') ;
	    $data['rasi_8'] = (@$raasi8 != '') ? (implode('||',@$raasi8)) : ($raasi8 = '') ;
	    $data['rasi_9'] = (@$raasi9 != '') ? (implode('||',@$raasi9)) : ($raasi9 = '') ;
	    $data['rasi_10'] = (@$raasi10 != '') ? (implode('||',@$raasi10)) : ($raasi10 = '') ;
	    $data['rasi_11'] = (@$raasi11 != '') ? (implode('||',@$raasi11)) : ($raasi11 = '') ;
	    $data['rasi_12'] = (@$raasi2 != '') ? (implode('||',@$raasi2)) : ($raasi12 = '') ;
	    $data['amsam_1'] = (@$amsam1 != '') ? (implode('||',@$amsam1)) : ($amsam1 = '') ;
	    $data['amsam_2'] = (@$amsam2 != '') ? (implode('||',@$amsam2)) : ($amsam2 = '') ;
	    $data['amsam_3'] = (@$amsam3 != '') ? (implode('||',@$amsam3)) : ($amsam3 = '') ;
	    $data['amsam_4'] = (@$amsam4 != '') ? (implode('||',@$amsam4)) : ($amsam4 = '') ;
	    $data['amsam_5'] = (@$amsam5 != '') ? (implode('||',@$amsam5)) : ($amsam5 = '') ;
	    $data['amsam_6'] = (@$amsam6 != '') ? (implode('||',@$amsam6)) : ($amsam6 = '') ;
	    $data['amsam_7'] = (@$amsam7 != '') ? (implode('||',@$amsam7)) : ($amsam7 = '') ;
	    $data['amsam_8'] = (@$amsam8 != '') ? (implode('||',@$amsam8)) : ($amsam8 = '') ;
	    $data['amsam_9'] = (@$amsam9 != '') ? (implode('||',@$amsam9)) : ($amsam9 = '') ;
	    $data['amsam_10'] = (@$amsam10 != '') ? (implode('||',@$amsam10)) : ($amsam10 = '') ;
	    $data['amsam_11'] = (@$amsam11 != '') ? (implode('||',@$amsam11)) : ($amsam11 = '') ;
	    $data['amsam_12'] = (@$amsam12 != '') ? (implode('||',@$amsam12)) : ($amsam12 = '') ;
	    
	    $res = $this->db->insert('member_horoscope',$data);
	    
	    if($res) {
	        redirect('home');
	    } else {
	        redirect('home');
	    }
	    
	}
	
	
	public function check_payment()
	{
	    //require_once __DIR__ . '/instamojo/vendor/autoload.php';

        $instaobj = Instamojo\Instamojo\Instamojo::init('app',[
        "client_id" =>  "c5b54ae4e1b4e8e423098fe4d721912e",
        "client_secret" => "6fca3be664b1baa4f8d8bcfe082f2424"],true);
        
        
        $payment_request = $instaobj->createPaymentRequest([
        'amount'=>1,
        'purpose'=>"Test script"
        ]);
        var_dump($payment_request['id']);
        try{
    $gateway_order = $instaobj->createGatewayOrderForPaymentRequest(
        "292e38e570794fa592ccf74cc84c8fda",
        [
        "name" => "Ramesh",
        "email" => "rameshtnp@idreamdevelopers.org",
        "phone" => "9942191373",
        // "amount" => 200,
        // "transaction_id" => $transaction_id,
        // "currency" => "INR"
    ]);
        
    var_dump(json_encode($gateway_order));
    }catch(Exception $e){
            print('Error: ' . $e->getMessage());
        }
        
	}
}
