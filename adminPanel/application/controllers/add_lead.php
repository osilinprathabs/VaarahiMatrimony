<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Add_lead extends CI_Controller {


	public function __construct()
	{

		parent::__construct();
		if($this->session->userdata('is_logged_in')=='')
		{
			 $this->session->set_flashdata('msg','Login To Continue');
			redirect('admin/login');
		}
		
		
		$this->load->model('admin/leadmodel');
		$this->load->model('admin/followupmodel');
		$this->load->model('admin/proformainvoicemodel');
		$this->load->library('gcharts');

	}

	
	public function index()
	{
			@$salespersonid='Admin';
		    @$marketingheadid='Admin';
			$data['lead']=$this->db->where('salespersonid',$salespersonid)->where('marketingheadid',$marketingheadid)->get('addlead')->result_array();
			$data['states'] = $this->leadmodel->getStateRows();
			$data['leadid']=$this->get_leadid();
			$this->load->view('admin/add_lead',$data);
	}
    
	public function getCities()
	{
		$state=$this->input->post('state');
		$city=$this->db->where('state',$state)->get('city')->result_array();
		if($city)
		{
			$html='
			<div class="form-group">
			<label class="col-sm-3 control-label">City<span class="required">*</span></label>
			<div class="col-sm-9">
			<select id="city" name="city" class="form-control" required="">
			<option value="">Select City</option>';
			foreach ($city as $row2) 
			{
				$html.='<option value="'.$row2["city_name"].'">'.$row2["city_name"].'</option>';
			}
			$html.='</select>
			<label class="error" for="city"></label>
											</div>
										</div>';																														
		}
		else
		{
			$html='
			<div class="form-group">
			<label class="col-sm-3 control-label">City</label>
			<div class="col-sm-9">
			<select id="needfor" name="needfor" class="form-control" required="">
			<option value="">Select city</option>
			</select>
			<label class="error" for="city"></label>
				</div>
			</div>';
		}
		echo $html;
	}

	public function searchcustomer()
  {

     $referred=$this->input->post('referred');

	$result=$this->db->where('status',1)->like('contactperson',$referred)->get('addlead')->result();

	

			$name       =  array();
			foreach ($result as $d) {
			$json_array             = array();
			$json_array['value']    = $d->contactperson;
			$json_array['label']    = $d->contactperson;
			$name[]             = $json_array;
			}
			echo json_encode($name);
					

   }

  /* public function searcholdcompany()
  {

     $companyname=$this->input->post('companyname');
     //$oldcustomer=$this->input->post('oldcustomer');

      //if($oldcustomer=="true")
      //{
     
     	$result=$this->db->like('companyname',$companyname)->get('addlead')->result();

	

			$name       =  array();
			foreach ($result as $d) {
			$json_array             = array();
			$json_array['value']    = $d->companyname;
			$json_array['label']    = $d->companyname;
			$name[]             = $json_array;
			}
			echo json_encode($name);    
		/*}
		else
		{
			echo 'ffff';
		}	*/
   //}
  public function searcholdcompany()
  {

     $companyname=$this->input->post('companyname');
     $oldcustomer=$this->input->post('oldcustomer');

      if($oldcustomer=="true")
      {
     
     	$result=$this->db->like('companyname',$companyname)->get('addlead')->result();

	

			$name       =  array();
			foreach ($result as $d) {
			$json_array             = array();
			$json_array['value']    = $d->companyname;
			$json_array['label']    = $d->companyname;
			$name[]             = $json_array;
			}
			echo json_encode($name);    
		}
		else
		{
			echo 'ffff';
		}	
   }

    public function searcholdperson()
  {

     $contactperson=$this->input->post('contactperson');
      $oldcustomer=$this->input->post('oldcustomer');

      if($oldcustomer=="true")
      {
     
     	$result=$this->db->where('status',1)->like('clientname',$contactperson)->get('addlead')->result();

	

			$name       =  array();
			foreach ($result as $d) {
			$json_array             = array();
			$json_array['value']    = $d->clientname;
			$json_array['label']    = $d->clientname;
			$name[]             = $json_array;
			}
			echo json_encode($name);
     

		}
		else
		{
			echo 'ffff';
		}	
	
					

   }

   public function getdetails()
	{

		
		$companyname=$this->input->post('companyname');

		
		$data=$this->db->where('companyname',$companyname)->where('status',1)->get('addcustomer')->result_array();
		if($data)
		{
		
				foreach ($data as $e) 
			{				
                    $data['customerid']=$e['id'];			
					$data['companyname']=$e['companyname'];
					$data['contactperson']=$e['contactperson'];					
					$data['referredby']=$e['referredby'];
					$data['category']=$e['category'];					
					$data['address1']=$e['address1'];
					$data['address2']=$e['address2'];
					$data['address3']=$e['address3'];
					$data['email']=$e['email'];
					$data['website']=$e['website'];
					$data['gstno']=$e['gstno'];
					$data['mobile_primary']=$e['mobile_primary'];										
				}           
		}

		else
		{
			$data['customerid']='';
			$data['companyname']='';
			$data['contactperson']='';			
			$data['referredby']='';
			$data['category']='';			
			$data['address1']='';
			$data['address2']='';
			$data['address3']='';
			$data['email']='';
			$data['website']='';
			$data['gstno']='';
			$data['mobile_primary']='';
			$data['mobileno2']='';			
		}	
       echo $output=json_encode($data);
	}

	 public function getdetailss()
	{

		
		$contactperson=$this->input->post('contactperson');

		
		$data=$this->db->where('contactperson',$contactperson)->where('status',1)->get('addcustomer')->result_array();
		if($data)
		{
		
				foreach ($data as $e) 
				{
					
					
					 $data['customerid']=$e['id'];			
					$data['companyname']=$e['companyname'];
					$data['contactperson']=$e['contactperson'];					
					$data['referredby']=$e['referredby'];
					$data['category']=$e['category'];					
					$data['address1']=$e['address1'];
					$data['address2']=$e['address2'];
					$data['address3']=$e['address3'];
					$data['email']=$e['email'];
					$data['website']=$e['website'];
					$data['gstno']=$e['gstno'];
					$data['mobile_primary']=$e['mobile_primary'];
					
					

				}

				
           
		}

		else
		{
			$data['customerid']='';
			$data['companyname']='';
			$data['contactperson']='';			
			$data['referredby']='';
			$data['category']='';			
			$data['address1']='';
			$data['address2']='';
			$data['address3']='';
			$data['email']='';
			$data['website']='';
			$data['gstno']='';
			$data['mobile_primary']='';
			$data['mobileno2']='';	

		}

		

       echo $output=json_encode($data);


	}

	/*public function addsubcategory()
	{
		$category=$this->input->post('category');
		$subcategory=$this->db->where('category',$category)->get('subcategory')->result_array();
		if($subcategory)
		{
			$html='
			<div class="form-group">
			<label class="col-sm-3 control-label">Need For <span class="required">*</span></label>
			<div class="col-sm-9">
			<select id="needfor" name="needfor" class="form-control" required="">
			<option value="">Select Need For</option>';
			foreach ($subcategory as $row2) 
			{
				$html.='<option value="'.$row2["subcategory"].'">'.$row2["subcategory"].'</option>';
			}

			$html.='</select>
			<label class="error" for="company"></label>
											</div>
										</div>


			<div class="form-group">
			<label class="col-sm-3 control-label">Need For</label>
			<div class="col-sm-9">
			<select id="needfor1" name="needfor1" class="form-control" >
			<option value="">Select Need For</option>';
			foreach ($subcategory as $row2) 
			{
				$html.='<option value="'.$row2["subcategory"].'">'.$row2["subcategory"].'</option>';
			}

			$html.='</select>
			<label class="error" for="company"></label>
				</div>
			</div>


			<div class="form-group">
			<label class="col-sm-3 control-label">Need For </label>
			<div class="col-sm-9">
			<select id="needfor2" name="needfor2" class="form-control" >
			<option value="">Select Need For</option>';
			foreach ($subcategory as $row2) 
			{
				$html.='<option value="'.$row2["subcategory"].'">'.$row2["subcategory"].'</option>';
			}

			$html.='</select>
			<label class="error" for="company"></label>
				</div>
			</div>';



											
												
												
		}
		else
		{
			$html='
			<div class="form-group">
			<label class="col-sm-3 control-label">Need For </label>
			<div class="col-sm-9">
			<select id="needfor" name="needfor" class="form-control" required="">
			<option value="">Select Need For</option>
			</select>
			<label class="error" for="company"></label>
				</div>
			</div>
			<div class="form-group">
			<label class="col-sm-3 control-label">Need For </label>
			<div class="col-sm-9">
			<select id="needfor1" name="needfor1" class="form-control" >
			<option value="">Select Need For</option>
			</select>
			<label class="error" for="company"></label>
				</div>
			</div>
			<div class="form-group">
			<label class="col-sm-3 control-label">Need For </label>
			<div class="col-sm-9">
			<select id="needfor2" name="needfor2" class="form-control" >
			<option value="">Select Need For</option>
			</select>
			<label class="error" for="company"></label>
				</div>
			</div>';
		}

		echo $html;
	}*/
	
	public function addsubcategory()
	{
		$category=$this->input->post('category');
		$subcategory=$this->db->where('category',$category)->get('subcategory')->result_array();
		if($subcategory)
		{
			$html='
			<div class="form-group">
			<label class="col-sm-3 control-label">Need For <span class="required">*</span></label>
			<div class="col-sm-9">
			<select id="needfor" name="needfor" class="form-control" required="">
			<option value="">Select Need For</option>';
			foreach ($subcategory as $row2) 
			{
				$html.='<option value="'.$row2["subcategory"].'">'.$row2["subcategory"].'</option>';
			}

			$html.='</select>
			<label class="error" for="company"></label>
											</div>
										</div>';																															
		}
		else
		{
			$html='
			<div class="form-group">
			<label class="col-sm-3 control-label">Need For </label>
			<div class="col-sm-9">
			<select id="needfor" name="needfor" class="form-control" required="">
			<option value="">Select Need For</option>
			</select>
			<label class="error" for="company"></label>
				</div>
			</div>';
		}
		echo $html;
	}

	Public function get_leadid()
   {
   			
		    @$leadid =  $this->db->order_by('id','desc')->where('status',1)->get('addlead')->row()->leadid;
		    if(!empty($leadid)){
		    $leadid++;  
		  }else{
		    $leadid = 'LD-0001';
		  }
		   
		    return $leadid;
   }

	public function leadadd()
	{	
	
		@$name='Admin';
		@$salespersonid='Admin';
		@$marketingheadid='Admin';	
		$clientname=$this->input->post('clientname');
        $clientid=$this->input->post('customerid');		
		$companyname=$this->input->post('companyname');
		$referredby=$this->input->post('referredby');		
		$category=$this->input->post('category');					
		$address1=$this->input->post('address1');
		$address2=$this->input->post('address2');
		$address3=$this->input->post('address3');
		$mobile_primary=$this->input->post('primarymobile');
		$mobile_secondary=$this->input->post('secondarymobile');
		$email=$this->input->post('email');
		$website=$this->input->post('website');	
        $landline=$this->input->post('landline');				
		$gstno=$this->input->post('gstno');
        $panno=$this->input->post('panno');
        $skypeid=$this->input->post('skypeid');
        $industrys=$this->input->post('industrys');
        $remarks=$this->input->post('remarks');
		$odcustomer=$this->input->post('odcustomer');
// Additional info
        $addname=$_POST['addname'];
        $adddesignation=$_POST['adddesignation'];
        $addmobile=$_POST['addmobile'];
        $addemail=$_POST['addemail'];
        $count = count($addname);
		for($i=0;$i<$count;$i++){
		$json[] = array('addname'=>$addname[$i], 'adddesignation'=>$adddesignation[$i], 'addmobile'=>$addmobile[$i], 'addemail'=>$addemail[$i]);
		}
		$js = json_encode($json); 		
// Additional info
		$followupdates=$this->input->post('followupdate');
		$date1=str_replace('/','-',$followupdates);
		$followupdate=date('Y-m-d',strtotime($date1));
		$action=$this->input->post('action');
		$purpose=$this->input->post('purpose');
		$time=$this->input->post('time');
		$reason=$this->input->post('reason');						
        $leadid= $this->input->post('labelid');
        $leadstatus= $this->input->post('leadstatus');			
		if($followupdates!=''){
			//$lead_status='1';
			$dataa=array('date'=>date('Y-m-d'),
					'leadid'=>$leadid,
					'username'=>$name,
					'marketingheadid'=>$marketingheadid,
					'salespersonid'=>$salespersonid,					
					'followupdate'=>$followupdate,
					'action'=>$action,
					'purpose'=>$purpose,
					'time'=>$time,
					'reason'=>$reason);
		  $this->db->insert('followupdetails',$dataa);
		}
if($odcustomer==0)
		{
			$dataas=array('date'=>date('Y-m-d'),
					'leadid'=>$leadid,
					'username'=>$name,
					'marketingheadid'=>$marketingheadid,
					'salespersonid'=>$salespersonid,					
					'contactperson'=>$clientname,
                    'companyname'=>$companyname,					
					'referredby'=>$referredby,					
					'category'=>$category,															
					'address1'=>$address1,
					'address2'=>$address2,
					'address3'=>$address3,
					'mobile_primary'=>$mobile_primary,
					'mobile_secondary'=>$mobile_secondary,
					'email'=>$email,
					'website'=>$website,                   				
					'gstno'=>$gstno,										
					'lead_status'=>$leadstatus,										
					'status'=>1
					);
			$this->db->insert('addcustomer',$dataas);
		}
        if($odcustomer==0){
			$customerid = $this->db->insert_id();
		}
		else{
			$customerid = $clientid;
		}
		$data=array('date'=>date('Y-m-d'),
					'leadid'=>$leadid,
					'username'=>$name,
					'marketingheadid'=>$marketingheadid,
					'salespersonid'=>$salespersonid,					
					'clientname'=>$clientname,
                    'companyname'=>$companyname,					
					'referredby'=>$referredby,					
					'category'=>$category,															
					'address1'=>$address1,
					'address2'=>$address2,
					'address3'=>$address3,
					'mobile_primary'=>$mobile_primary,
					'mobile_secondary'=>$mobile_secondary,
					'email'=>$email,
					'website'=>$website,
                    'landline'=>$landline,					
					'gstno'=>$gstno,					
					'panno'=>$panno,
					'skypeid'=>$skypeid,
					'industrys'=>$industrys,
					'remarks'=>$remarks,
					'lead_status'=>$leadstatus,
					'customerid'=>$customerid,
					'additional_info'=>$js,
					'status'=>1
					);		
		$result=$this->leadmodel->addlead($data);
		if($result==true)
		{
			$this->session->set_flashdata('msg','Lead added successfully');
			redirect('admin/add_lead');
		}
		else
		{
			$this->session->set_flashdata('msg1','Failed');
			redirect('admin/add_lead');
		}
	}


	public function uploadexcel()
	{
       $config['upload_path'] =  './customerupload/';
		//Only allow this type of extensions 
		$config['allowed_types'] = '*';		
        $this->load->library('upload'); //initialize
        $this->upload->initialize($config);		
		//echo $this->upload->do_upload('file');exit;
		// if any error occurs 
		if ( ! $this->upload->do_upload('file'))
		{
			//echo "failed";
			$error = array('error' => $this->upload->display_errors());
			$this->session->set_flashdata('msg1',$error);
			redirect('admin/add_lead/customer_list');
		}
		//if successfully uploaded the file 
		else
		{
			$upload_data = $this->upload->data();
			$file_name = $upload_data['file_name'];
			$fileextension=explode('.',$file_name);
			$counts=count($fileextension)-1;
			//echo $fileextension[$counts];exit;
			//load library phpExcel
			$this->load->library("Excel");
			//here i used microsoft excel 2007
			if($fileextension[$counts]=='xlsx' || $fileextension[$counts]=='Xlsx')
			{
				$objReader = PHPExcel_IOFactory::createReader('Excel2007');
			}
			else
			{
				$objReader = PHPExcel_IOFactory::createReader('Excel5');
			}	

			//$objReader = PHPExcel_IOFactory::createReader('Excel2007');
			//set to read only
			$objReader->setReadDataOnly(true);
			//load excel file
			$objPHPExcel = $objReader->load('uploads/'.$file_name);
			$sheetnumber = 0;
			foreach ($objPHPExcel->getWorksheetIterator() as $sheet)
			{

				$s = $sheet->getTitle();	// get the sheet name 
				$sheet= str_replace(' ', '', $s); // remove the spaces between sheet name 
				$sheet= strtolower($sheet); 
				$objWorksheet = $objPHPExcel->getSheetByName($s);
				$lastRow = $objPHPExcel->setActiveSheetIndex($sheetnumber)->getHighestRow(); 
				$sheetnumber++;
				for($j=2; $j<=$lastRow; $j++)
				{
					$contactperson = $objWorksheet->getCellByColumnAndRow(0,$j)->getValue();
					$mobileno1 = $objWorksheet->getCellByColumnAndRow(1,$j)->getValue();
					$add_ress = $objWorksheet->getCellByColumnAndRow(2,$j)->getValue();
					$state = $objWorksheet->getCellByColumnAndRow(3,$j)->getValue();
					$city = $objWorksheet->getCellByColumnAndRow(4,$j)->getValue();	
					$address=$add_ress.', '.$city.', '.$state;
					@$name='Admin';
					@$salespersonid='Admin';
					@$marketingheadid='Admin';
					$leadid=$leadid=$this->get_leadid();
					$lead_status='2';
				    $dataas=array('date'=>date('Y-m-d'),
								'leadid'=>$leadid,
								'username'=>$name,
								'marketingheadid'=>$marketingheadid,
								'salespersonid'=>$salespersonid,
								'oldsalespersonid'=>$salespersonid,
								'contactperson'=>$contactperson,
								'address'=>$address,
								'state'=>$state,
								'city'=>$city,
								'mobileno1'=>$mobileno1,
								'lead_status'=>$lead_status,
								'status'=>1
								);
					$this->db->insert('addcustomer',$dataas);
					$data=array('date'=>date('Y-m-d'),
								'leadid'=>$leadid,
								'username'=>$name,
								'marketingheadid'=>$marketingheadid,
								'salespersonid'=>$salespersonid,
								'oldsalespersonid'=>$salespersonid,
								'contactperson'=>$contactperson,
								'address'=>$address,
								'state'=>$state,
								'city'=>$city,
								'mobileno1'=>$mobileno1,
								'lead_status'=>$lead_status,
								'status'=>1
								);
					$result=$this->leadmodel->addlead($data);						
				}// loop ends 
				$result=$this->db->affected_rows()!=1 ? false:true;	
				if($result=true)
				{
					$this->session->set_flashdata('msg','Item Details Added Successfully !');
					redirect('admin/add_lead/customer_list');
				}
				else
				{
					$this->session->set_flashdata('msg1','Item Details Added UnSuccessfully !');
					redirect('admin/add_lead/customer_list');
				}

			}
		}
	}

	public function editlead()
	{

		$id=$this->uri->segment('4');
		$data['lead']=$this->db->where('id',$id)->get('addlead')->result_array();
		$this->load->view('admin/edit_lead',$data);
	}

    public function updatelead()
	{		
		$id=$this->input->post('id');
		$companyname=$this->input->post('companyname');
		$clientname=$this->input->post('clientname');
        $category=$this->input->post('category');		
		$referredby=$this->input->post('referredby');				
		$address1=$this->input->post('address1');
		$address2=$this->input->post('address2');
		$address3=$this->input->post('address3');
		$mobileno1=$this->input->post('primarymobile');
		$mobileno2=$this->input->post('secondarymobile');
		$email=$this->input->post('email');
		$website=$this->input->post('website');
        $landline=$this->input->post('landline');		
		$gstno=$this->input->post('gstno');
		$panno=$this->input->post('panno');
		$skypeid=$this->input->post('skypeid');
		$industrys=$this->input->post('industrys');
		$remarks=$this->input->post('remarks');
        $leadstatus=$this->input->post('leadstatus');		
		// Additional info
        $addname=$_POST['addname'];
        $adddesignation=$_POST['adddesignation'];
        $addmobile=$_POST['addmobile'];
        $addemail=$_POST['addemail'];
        $count = count($addname);
		for($i=0;$i<$count;$i++){
		$json[] = array('addname'=>$addname[$i], 'adddesignation'=>$adddesignation[$i], 'addmobile'=>$addmobile[$i], 'addemail'=>$addemail[$i]);
		}
		$js = json_encode($json); 		
        // Additional info
		$data=array(
					'companyname'=>$companyname,
					'clientname'=>$clientname,					
					'referredby'=>$referredby,					
					'category'=>$category,									
					'address1'=>$address1,
					'address2'=>$address2,
					'address3'=>$address3,
					'mobile_primary'=>$mobileno1,
					'mobile_secondary'=>$mobileno2,
					'email'=>$email,
					'website'=>$website,
                    'landline'=>$landline,  					
					'gstno'=>$gstno,										
					'panno'=>$panno,
					'skypeid'=>$skypeid,
					'industrys'=>$industrys,
					'remarks'=>$remarks,
					'lead_status'=>$leadstatus,
                    'additional_info'=>$js					
					);			
		$result=$this->leadmodel->leadupdate($data,$id);
	
		if($result==true)
		{
			$this->session->set_flashdata('msg','Lead update successfully');
			redirect('admin/reports');
		}
		else
		{
			$this->session->set_flashdata('msg1','Lead update failed');
			redirect('admin/reports');
		}
	}

	public function lead_reports()
	{
		    @$salespersonid='Admin';
		    @$marketingheadid='Admin';
			$data['lead']=$this->db->order_by('id','DESC')->get('addlead')->result_array();
			$this->load->view('admin/lead_reports',$data);
	}

	public function customer_reports()
	{
		    @$salespersonid='Admin';
		    @$marketingheadid='Admin';
			$data['lead']=$this->db->get('addlead')->result_array();
			
			$this->load->view('admin/customer_reports',$data);
	}
	public function customer_list()
	{
		$data['customer']=$this->db->where('status',1)->get('addcustomer')->result_array();
		$this->load->view('admin/customer_list',$data);
	}

	public function lead_report()
	{
		 $leadd=$this->input->post('leadd');
		

		if($leadd)
		{
			 $data['lead']=$this->leadmodel->search_leads();
			$this->load->view('admin/lead_report',$data);
				
				
		}
		else
		{
			 $data['lead']=$this->leadmodel->search_lead();
			$this->load->view('admin/lead_reports',$data);
		}

			
	}

	public function searchcustomers()
	{
		
			 $data['lead']=$this->leadmodel->customersearchs();
			$this->load->view('admin/customer_reports',$data);
		

			
	}

	public function lead_print()
	{
		
		
		$submit=$this->input->post('submit');

		if($submit=='Print')
		{	
	
			 $data['lead']=$this->leadmodel->search_lead();
			 //echo $this->db->last_query();exit;
			 $data['fromdate']=$this->input->post('fromdate');
			 $data['todate']=$this->input->post('todate');
			 $data['marketinghead']=$this->input->post('marketinghead');
			 $data['salesperson']=$this->input->post('salesperson');
			 $data['status']=$this->input->post('status');
			 $this->load->view('admin/lead_reportsprint',$data);
				
		}	
		elseif($submit=='Download')
		{
			$this->load->helper('download');
		    $this->load->library('mpdf');	
		     $lead=$this->leadmodel->search_lead();
			 $fromdate=$this->input->post('fromdate');
			 $todate=$this->input->post('todate');
			 $marketinghead=$this->input->post('marketinghead');
			 $salesperson=$this->input->post('salesperson');
			 $status=$this->input->post('status');


			$mpdf = new mPDF('L',  // mode - default ''
							'A4',    // format - A4, for example, default ''
							0,     // font size - default 0
							'',    // default font family
							10,    // margin_left
							10,    // margin right
							16,     // margin top
							16,    // margin bottom
							9,     // margin header
							9,     // margin footer
							'L'); 

			$html='
				<table width="1000" border="0" align="center" style="border-collapse:collapse; font-family: Arial, Helvetica, sans-serif;">
  <tr>
    <td height="117" align="center" style="border-bottom:1px solid black;"><p><img style="width: 400px; height: 50px;" src="'. base_url().'assets/images/usslogo2.png" alt="DDD"></p>
      <p style="margin-top: -12px; font-size: 12px;"><strong>No.34,First Floor,6th cross-Bharathi Park Road,</strong></p>
      <p style="margin-top: -10px; font-size: 12px;"><strong>Saibaba Colony. Coimbatore 641 011.</strong></p>
    <p style="margin-top: -10px; font-size: 12px;"><strong>Mobile :(+91)-95855 95832 </strong></p></td>
  </tr>
</table>

<table width="1000" border="0" align="center" style="border-collapse:collapse; font-family: Arial, Helvetica, sans-serif;">
  <tr style="font-size: 14px;">
    <td height="35" width="333" align="left" style="border-bottom:1px solid black;"><strong>Lead Report</strong></td>
    <td height="35" width="337" align="center" style="border-bottom:1px solid black;"><strong>';
				      if(@$fromdate)
				      {
				      	$html.='From Date :'. $fromdate.'';
				      } 
				       if(@$todate){

				       	$html.='To Date :'. $todate.''; 

				       } 

				    $html.='</strong></td>
    <td height="35" width="316" align="right" style="border-bottom:1px solid black;"><strong></strong></td>
  </tr>
</table>

<table width="1000" border="0" align="center" style="border-collapse:collapse; font-family: Arial, Helvetica, sans-serif; font-size: 10px;">
  <tr>
    <td width="43" height="29" align="left" style="border-bottom:1px solid black;"><strong>S.No</strong></td>
    <td width="116" align="left" style="border-bottom:1px solid black;"><strong>M-Head</strong></td>
    <td width="128" align="left" style="border-bottom:1px solid black;"><strong>S-Person</strong></td>
    <td width="131" align="left" style="border-bottom:1px solid black;"><strong>Lead Id</strong></td>
     <td width="168" align="left" style="border-bottom:1px solid black;"><strong>Branch</strong></td>
     <td width="112" align="left" style="border-bottom:1px solid black;"><strong>Date</strong></td>
     <td width="152" align="left" style="border-bottom:1px solid black;"><strong>Name </strong></td>
      <td width="152" align="left" style="border-bottom:1px solid black;"><strong>Company Name </strong></td>
    <td width="116" align="left" style="border-bottom:1px solid black;"><strong>Mobile No </strong></td>
    <td width="116" align="left" style="border-bottom:1px solid black;"><strong>Intrested In</strong></td>
    <td width="116" align="left" style="border-bottom:1px solid black;"><strong>Status </strong></td>
   
  </tr>';
  
 $i=1;
                  foreach ($lead as $rows) {

                    $marketi=$this->db->where('marketingheadid',$rows['marketingheadid'])->get('marketinghead')->result_array();
                    foreach ($marketi as $e) {
                      $marknames=$e['name'];
                    }

                    $salesi=$this->db->where('salespersonid',$rows['salespersonid'])->get('salesperson')->result_array();
                    foreach ($salesi as $f) {
                      $salesnames=$f['name'];
                    }

                    if($rows['marketingheadid']=='Admin')
                    {
                      $markname='Admin';
                    }
                    else
                    {
                      $markname=$marknames;
                    }

                    if($rows['salespersonid']=='Admin')
                    {
                      $salname='Admin';
                    }
                    elseif($rows['salespersonid']=='Marketing Head')
                    {
                      $salname='Marketing Head';
                    }
                    else
                    {
                      $salname=$salesnames;
                    }
                    
                  

  $html.='<tr>

    <td height="22" align="left" style="border-bottom:1px dotted black;"><strong>'. $i++.'</strong></td>
    <td align="left" style="border-bottom:1px dotted black;"><strong>'. $markname.'</strong></td>
    <td align="left" style="border-bottom:1px dotted black;"><strong>'. $salname.'</strong></td>
    <td align="left" style="border-bottom:1px dotted black;"><strong>'. $rows['leadid'].'</strong></td>
    <td align="left" style="border-bottom:1px dotted black;"><strong>'. $rows['branch'].'</strong></td>
    <td align="left" style="border-bottom:1px dotted black;"><strong>'. $rows['date'].'</strong></td>
     <td align="left" style="border-bottom:1px dotted black;"><strong>'. $rows['contactperson'].'</strong></td>
     <td align="left" style="border-bottom:1px dotted black;"><strong>'. $rows['companyname'].'</strong></td>
     <td align="left" style="border-bottom:1px dotted black;"><strong>'. $rows['mobileno1'].'</strong></td>
     <td align="left" style="border-bottom:1px dotted black;"><strong>'. $rows['needfor'].'</strong></td>
     <td align="left" style="border-bottom:1px dotted black;"><strong>'; 
                      if($rows['lead_status']==1)
                      {
                        $html.='<span class="mb-xs mt-xs mr-xs btn btn-primary" style="cursor: inherit; font-weight: bold;font-size: 11px;">Following</span>';
                      }
                      elseif($rows['lead_status']==2)
                      {
                        $html.='<span class="mb-xs mt-xs mr-xs btn btn-warning" style="cursor: inherit; font-weight: bold;font-size: 11px;">Pending</span>';
                      }
                      elseif($rows['lead_status']==3)
                      {
                        $html.='<span class="mb-xs mt-xs mr-xs btn btn-danger" style="cursor: inherit; font-weight: bold;font-size: 11px;">Cancelled</span>';
                      }
                      elseif($rows['lead_status']==4)
                      {
                        $html.='<span class="mb-xs mt-xs mr-xs btn btn-success" style="cursor: inherit; font-weight: bold;font-size: 11px;">Closed</span>';
                      }
                      
                     $html.='</strong></td>
    
  </tr>';
  }$html.='</table>
			';
						// $mpdf->WriteHTML($html);
      //       $mpdf->Output();

				  $mpdf->WriteHTML($html);	
					$filename=date('Y-m-d-').'Lead Report.pdf';
					$content = $mpdf->Output($filename, 'D');

					force_download($filename,$content);  
		
		}    
			
	}

	public function leads_print()
	{
		
		

		$submit=$this->input->post('submit');

		if($submit=='Print')
		{	
			 $data['lead']=$this->leadmodel->search_leads();
			 $data['fromdate']=$this->input->post('fromdate');
			 $data['todate']=$this->input->post('todate');
			 $data['marketinghead']=$this->input->post('marketinghead');
			 $data['salesperson']=$this->input->post('salesperson');
			 $data['status']=$this->input->post('status');
			 $this->load->view('admin/leads_reportsprint',$data);
				
		}	
		elseif($submit=='Download')
		{
			$this->load->helper('download');
		    $this->load->library('mpdf');
		     $lead=$this->leadmodel->search_leads();
			 $fromdate=$this->input->post('fromdate');
			 $todate=$this->input->post('todate');
			 $marketinghead=$this->input->post('marketinghead');
			 $salesperson=$this->input->post('salesperson');
			 $status=$this->input->post('status');
			 $mpdf = new mPDF('L',  // mode - default ''
							'A4',    // format - A4, for example, default ''
							0,     // font size - default 0
							'',    // default font family
							10,    // margin_left
							10,    // margin right
							16,     // margin top
							16,    // margin bottom
							9,     // margin header
							9,     // margin footer
							'L'); 

			$html='

					<table width="1000" border="0" align="center" style="border-collapse:collapse; font-family: Arial, Helvetica, sans-serif;">
  <tr>
    <td height="117" align="center" style="border-bottom:1px solid black;"><p><img style="width: 400px; height: 50px;" src="'. base_url().'assets/images/usslogo2.png" alt="DDD"></p>
      <p style="margin-top: -12px; font-size: 12px;"><strong>No.34,First Floor,6th cross-Bharathi Park Road,</strong></p>
      <p style="margin-top: -10px; font-size: 12px;"><strong>Saibaba Colony. Coimbatore 641 011.</strong></p>
    <p style="margin-top: -10px; font-size: 12px;"><strong>Mobile :(+91)-95855 95832 </strong></p></td>
  </tr>
</table>

<table width="1000" border="0" align="center" style="border-collapse:collapse; font-family: Arial, Helvetica, sans-serif;">
  <tr style="font-size: 14px;">
    <td height="35" width="333" align="left" style="border-bottom:1px solid black;"><strong>Lead Report</strong></td>
    <td height="35" width="337" align="center" style="border-bottom:1px solid black;"><strong>';
				      if(@$fromdate)
				      {
				      	$html.='From Date :'. $fromdate.'';
				      } 
				       if(@$todate){

				       	$html.='To Date :'. $todate.''; 

				       } 

				    $html.='</strong></td>
    <td height="35" width="316" align="right" style="border-bottom:1px solid black;"><strong></strong></td>
  </tr>
</table>

<table width="1000" border="0" align="center" style="border-collapse:collapse; font-family: Arial, Helvetica, sans-serif; font-size: 10px;">
  <tr>
    <td width="43" height="29" align="left" style="border-bottom:1px solid black;"><strong>S.No</strong></td>
    <td width="116" align="left" style="border-bottom:1px solid black;"><strong>M-Head</strong></td>
    <td width="128" align="left" style="border-bottom:1px solid black;"><strong>S-Person</strong></td>
    <td width="131" align="left" style="border-bottom:1px solid black;"><strong>Lead Id</strong></td>
     <td width="168" align="left" style="border-bottom:1px solid black;"><strong>Branch</strong></td>
     <td width="112" align="left" style="border-bottom:1px solid black;"><strong>Date</strong></td>
     <td width="152" align="left" style="border-bottom:1px solid black;"><strong>Name </strong></td>
      <td width="152" align="left" style="border-bottom:1px solid black;"><strong>Company Name </strong></td>
    <td width="116" align="left" style="border-bottom:1px solid black;"><strong>Mobile No </strong></td>
    <td width="116" align="left" style="border-bottom:1px solid black;"><strong>Intrested In</strong></td>
    <td width="116" align="left" style="border-bottom:1px solid black;"><strong>Status </strong></td>
   
  </tr>';  
 $i=1;
                  foreach ($lead as $rows) {

                    $marketi=$this->db->where('marketingheadid',$rows['marketingheadid'])->get('marketinghead')->result_array();
                    foreach ($marketi as $e) {
                      $marknames=$e['name'];
                    }

                    $salesi=$this->db->where('salespersonid',$rows['salespersonid'])->get('salesperson')->result_array();
                    foreach ($salesi as $f) {
                      $salesnames=$f['name'];
                    }

                    if($rows['marketingheadid']=='Admin')
                    {
                      $markname='Admin';
                    }
                    else
                    {
                      $markname=$marknames;
                    }

                    if($rows['salespersonid']=='Admin')
                    {
                      $salname='Admin';
                    }
                    elseif($rows['salespersonid']=='Marketing Head')
                    {
                      $salname='Marketing Head';
                    }
                    else
                    {
                      $salname=$salesnames;
                    }
                    
                  

  $html.='<tr>

    <td height="22" align="left" style="border-bottom:1px dotted black;"><strong>'. $i++.'</strong></td>
    <td align="left" style="border-bottom:1px dotted black;"><strong>'. $markname.'</strong></td>
    <td align="left" style="border-bottom:1px dotted black;"><strong>'. $salname.'</strong></td>
    <td align="left" style="border-bottom:1px dotted black;"><strong>'. $rows['leadid'].'</strong></td>
    <td align="left" style="border-bottom:1px dotted black;"><strong>'. $rows['branch'].'</strong></td>
    <td align="left" style="border-bottom:1px dotted black;"><strong>'. $rows['date'].'</strong></td>
     <td align="left" style="border-bottom:1px dotted black;"><strong>'. $rows['contactperson'].'</strong></td>
     <td align="left" style="border-bottom:1px dotted black;"><strong>'. $rows['companyname'].'</strong></td>
     <td align="left" style="border-bottom:1px dotted black;"><strong>'. $rows['mobileno1'].'</strong></td>
     <td align="left" style="border-bottom:1px dotted black;"><strong>'. $rows['needfor'].'</strong></td>
     <td align="left" style="border-bottom:1px dotted black;"><strong>';
                      if($rows['lead_status']==1)
                      {
                        $html.='<span class="mb-xs mt-xs mr-xs btn btn-primary" style="cursor: inherit; font-weight: bold;font-size: 11px;">Following</span>';
                      }
                      elseif($rows['lead_status']==2)
                      {
                        $html.='<span class="mb-xs mt-xs mr-xs btn btn-warning" style="cursor: inherit; font-weight: bold;font-size: 11px;">Pending</span>';
                      }
                      elseif($rows['lead_status']==3)
                      {
                        $html.='<span class="mb-xs mt-xs mr-xs btn btn-danger" style="cursor: inherit; font-weight: bold;font-size: 11px;">Cancelled</span>';
                      }
                      elseif($rows['lead_status']==4)
                      {
                        $html.='<span class="mb-xs mt-xs mr-xs btn btn-success" style="cursor: inherit; font-weight: bold;font-size: 11px;">Closed</span>';
                      }
                      
                      $html.='</strong></td>
    
  </tr>';
           }
  $html.='</table>
			';

			        // $mpdf->WriteHTML($html);
	          //       $mpdf->Output();

				  $mpdf->WriteHTML($html);	
					$filename=date('Y-m-d-').'Lead Report.pdf';
					$content = $mpdf->Output($filename, 'D');

					force_download($filename,$content);  
		
		}   
			
	}

	public function printcustomers()
	{
		$submit=$this->input->post('submit');

			if($submit=='Print')
			{
			
				 $data['lead']=$this->leadmodel->customersearchs();
				  $data['fromdate']=$this->input->post('fromdate');
				 $data['todate']=$this->input->post('todate');
				$this->load->view('admin/customer_reportsprint',$data);
			
			}	
			elseif($submit=='Download')
			{
				$this->load->helper('download');
			    $this->load->library('mpdf');
			    $lead=$this->leadmodel->customersearchs();
				$fromdate=$this->input->post('fromdate');
				$todate=$this->input->post('todate');
				
				$mpdf = new mPDF('L',  // mode - default ''
							'A4',    // format - A4, for example, default ''
							0,     // font size - default 0
							'',    // default font family
							10,    // margin_left
							10,    // margin right
							16,     // margin top
							16,    // margin bottom
							9,     // margin header
							9,     // margin footer
							'L'); 

				$html='
						<table width="1000" border="0" align="center" style="border-collapse:collapse; font-family: Arial, Helvetica, sans-serif;">
  <tr>
    <td height="117" align="center" style="border-bottom:1px solid black;"><p><img style="width: 400px; height: 50px;" src="'. base_url().'assets/images/usslogo2.png" alt="DDD"></p>
      <p style="margin-top: -12px; font-size: 12px;"><strong>No.34,First Floor,6th cross-Bharathi Park Road,</strong></p>
      <p style="margin-top: -10px; font-size: 12px;"><strong>Saibaba Colony. Coimbatore 641 011.</strong></p>
    <p style="margin-top: -10px; font-size: 12px;"><strong>Mobile :(+91)-95855 95832 </strong></p></td>
  </tr>
</table>

<table width="1000" border="0" align="center" style="border-collapse:collapse; font-family: Arial, Helvetica, sans-serif;">
  <tr style="font-size: 14px;">
    <td height="35" width="333" align="left" style="border-bottom:1px solid black;"><strong>Customer Report</strong></td>
    <td height="35" width="337" align="center" style="border-bottom:1px solid black;"><strong>';
				      if(@$fromdate)
				      {
				      	$html.='From Date :'. $fromdate.'';
				      } 
				       if(@$todate){

				       	$html.='To Date :'. $todate.''; 

				       } 

				    $html.='</strong></td>
    <td height="35" width="316" align="right" style="border-bottom:1px solid black;"><strong></strong></td>
  </tr>
</table>

<table width="1000" border="0" align="center" style="border-collapse:collapse; font-family: Arial, Helvetica, sans-serif; font-size: 10px;">
  <tr>
    <td width="43" height="29" align="left" style="border-bottom:1px solid black;"><strong>S.No</strong></td>
    <td width="116" align="left" style="border-bottom:1px solid black;"><strong>M-Head</strong></td>
    <td width="128" align="left" style="border-bottom:1px solid black;"><strong>S-Person</strong></td>
    <td width="131" align="left" style="border-bottom:1px solid black;"><strong>Lead Id</strong></td>
     <td width="168" align="left" style="border-bottom:1px solid black;"><strong>Branch</strong></td>
     <td width="112" align="left" style="border-bottom:1px solid black;"><strong>Date</strong></td>
     <td width="152" align="left" style="border-bottom:1px solid black;"><strong>Name </strong></td>
      <td width="152" align="left" style="border-bottom:1px solid black;"><strong>Company Name </strong></td>
    <td width="116" align="left" style="border-bottom:1px solid black;"><strong>Mobile No </strong></td>
    <td width="116" align="left" style="border-bottom:1px solid black;"><strong>Intrested In</strong></td>
  
   
  </tr>';
 
 $i=1;
                  foreach ($lead as $rows) {

                    $marketi=$this->db->where('marketingheadid',$rows['marketingheadid'])->get('marketinghead')->result_array();
                    foreach ($marketi as $e) {
                      $marknames=$e['name'];
                    }

                    $salesi=$this->db->where('salespersonid',$rows['salespersonid'])->get('salesperson')->result_array();
                    foreach ($salesi as $f) {
                      $salesnames=$f['name'];
                    }

                    if($rows['marketingheadid']=='Admin')
                    {
                      $markname='Admin';
                    }
                    else
                    {
                      $markname=$marknames;
                    }

                    if($rows['salespersonid']=='Admin')
                    {
                      $salname='Admin';
                    }
                    elseif($rows['salespersonid']=='Marketing Head')
                    {
                      $salname='Marketing Head';
                    }
                    else
                    {
                      $salname=$salesnames;
                    }
                    
                  $html.='<tr>

    <td height="22" align="left" style="border-bottom:1px dotted black;"><strong>'. $i++.'</strong></td>
    <td align="left" style="border-bottom:1px dotted black;"><strong>'. $markname.'</strong></td>
    <td align="left" style="border-bottom:1px dotted black;"><strong>'. $salname.'</strong></td>
    <td align="left" style="border-bottom:1px dotted black;"><strong>'. $rows['leadid'].'</strong></td>
    <td align="left" style="border-bottom:1px dotted black;"><strong>'. $rows['branch'].'</strong></td>
    <td align="left" style="border-bottom:1px dotted black;"><strong>'. $rows['date'].'</strong></td>
     <td align="left" style="border-bottom:1px dotted black;"><strong>'. $rows['contactperson'].'</strong></td>
     <td align="left" style="border-bottom:1px dotted black;"><strong>'. $rows['companyname'].'</strong></td>
     <td align="left" style="border-bottom:1px dotted black;"><strong>'. $rows['mobileno1'].'</strong></td>
     <td align="left" style="border-bottom:1px dotted black;"><strong>'. $rows['needfor'].'</strong></td>
 
    
  </tr>';
  }
  $html.='</table>';

  	 // $mpdf->WriteHTML($html);
	                //$mpdf->Output();

				  $mpdf->WriteHTML($html);	
					$filename=date('Y-m-d-').'Customer Report.pdf';
					$content = $mpdf->Output($filename, 'D');

					force_download($filename,$content);
			    
			}   	
			
	}
	/*Lead Transfer Page */
	public function transfer()
	{		
		$data['lead']=$this->leadmodel->search_data2('','','','','');
		$data['title']='Transfer Lead';
		$data['user_name'] = $this->session->userdata['username'];			
		$this->load->view('admin/transfer_old', $data);       
	}
	public function transfers()
	{
		$datefrom = str_replace('/', '-', trim($_POST['fromdate']));		
	    $dateto	= str_replace('/', '-', trim($_POST['todate']));		
		$id = $this->session->userdata('usertype');        
        $fromname =	trim($_POST['salesperson']);		
	    $status = trim($_POST['status']);        				
		$data['lead']=$this->leadmodel->search_data2($status,$id,$fromname, $datefrom, $dateto);
        //echo $this->db->last_query();exit;		
		$data['user_name'] = $this->session->userdata['username'];
        //$data['admin_id'] = $this->session->userdata['admin_id'];		
		$this->load->view('admin/transfer_old', $data);        
	}
	public function analysis()
	{
		//$id=$this->session->userdata['admin_id'];
		$this->gcharts->load('PieChart');		
		$getmemberid=$this->db->get('salesperson')->result();
		$count=count($getmemberid);
		if($count>0)
		{ 
			$db=$this->gcharts->DataTable('Foods');
			$db->addColumn('string', 'Foods', 'food');
			$db->addColumn('string', 'Amount', 'amount');
			foreach($getmemberid as $g)
			{
				$userlead=$this->db->where('salespersonid',$g->salespersonid)->get('addlead')->num_rows();
				$db->addRow(array($g->username, $userlead));
			}
		}
		$config = array(
			'title' => 'Total Lead Analysis',
			'is3D' => TRUE
			);

		$this->gcharts->PieChart('Foods')->setConfig($config);
		$this->gcharts->load('DonutChart');
        if($count>0)
		{ 
        $another=$this->gcharts->DataTable('Anbu');
                      $another->addColumn('string', 'Anbu', 'anb');
                      $another->addColumn('string', 'Amount', 'amount');
                      foreach($getmemberid as $g)
			{
				$month=date('m');
				$userlead=$this->db->where('salespersonid',$g->salespersonid)->where('month(date)',$month)->get('addlead')->num_rows();
				$another->addRow(array($g->username, $userlead));
			}
		}
        $config = array(
            'title' => 'Current Month Lead',
            'pieHole' => .4
        );
        $this->gcharts->DonutChart('Anbu')->setConfig($config);
		$data['user_name'] = $this->session->userdata['username'];
		$data['title']="Analysis";
		$months=date('m');

	    $data['currentlead']=$this->db->where('salespersonid',$g->salespersonid)->where('month(date)',$months)->get('addlead')->num_rows();
		$data['currentwarm']=$this->db->where('salespersonid',$g->salespersonid)->where('lead_status',2)->where('month(date)',$months)->get('addlead')->num_rows();
		$data['currentintromail']=$this->db->where('salespersonid',$g->salespersonid)->where('lead_status',3)->where('month(date)',$months)->get('addlead')->num_rows();
		$data['currenthot']=$this->db->where('salespersonid',$g->salespersonid)->where('lead_status',4)->where('month(date)',$months)->get('addlead')->num_rows();
		$data['currentpending']=$this->db->where('salespersonid',$g->salespersonid)->where('lead_status',5)->where('month(date)',$months)->get('addlead')->num_rows();
		$data['currentorderconfirmed']=$this->db->where('salespersonid',$g->salespersonid)->where('lead_status',6)->where('month(date)',$months)->get('addlead')->num_rows();
		$data['currentcanceled']=$this->db->where('salespersonid',$g->salespersonid)->where('lead_status',7)->where('month(date)',$months)->get('addlead')->num_rows();
		$data['currentpaymentpending']=$this->db->where('salespersonid',$g->salespersonid)->where('lead_status',8)->where('month(date)',$months)->get('addlead')->num_rows();

		$data['totallead']=$this->db->where('salespersonid',$g->salespersonid)->get('addlead')->num_rows();
		$data['totalwarm']=$this->db->where('salespersonid',$g->salespersonid)->where('lead_status',2)->get('addlead')->num_rows();
		$data['totalintromail']=$this->db->where('salespersonid',$g->salespersonid)->where('lead_status',3)->get('addlead')->num_rows();
		$data['totalhot']=$this->db->where('salespersonid',$g->salespersonid)->where('lead_status',4)->get('addlead')->num_rows();
		$data['totalpending']=$this->db->where('salespersonid',$g->salespersonid)->where('lead_status',5)->get('addlead')->num_rows();
		$data['totalorderconfirmed']=$this->db->where('salespersonid',$g->salespersonid)->where('lead_status',6)->get('addlead')->num_rows();
		$data['totalcanceled']=$this->db->where('salespersonid',$g->salespersonid)->where('lead_status',7)->get('addlead')->num_rows();
		$data['totalpaymentpending']=$this->db->where('salespersonid',$g->salespersonid)->where('lead_status',8)->get('addlead')->num_rows();
		//$this->load->view('admin/includes/header',$data);
		$this->load->view('admin/gcharts/pie_chart_basic',$data);
	}
	Public function transferhistory()
    {		
		$id = 1;	
		$data['transfer']=$this->db->order_by('id','desc')->get('transferhistory')->result();
		$data['title'] = 'Transfer History';
		$data['user_name'] = $this->session->userdata['username'];
		$this->load->view('admin/transferhistory',$data);
    }
	public function search_transferhistory()
    {
      $data['transfer']=$this->leadmodel->search_transferhistory();
	  echo $this->db->last_query();exit;      
      $this->load->view('admin/tranferhistory1',$data);     
    }
    public function transfer_lead()
    {
		$fromname=$this->input->post('fromname');
		$leadid=$this->input->post('leadid');
		$toname=$this->input->post('toname');	
		$adminname=$this->input->post('adminname');
        $admin_id=$this->input->post('adminid');		
		$get=$this->db->where('leadid',$leadid)->where('status',1)->get('addlead')->result();		
		foreach($get as $lk)		
		//$admin_id=$this->session->userdata['admin_id'];
		$updata=array(
			'date'=>date('Y-m-d'),
			'status'=>1,
			'transferfrom'=>$fromname,
			'leadid'=>$leadid,
			'transferto'=>$toname,	
			'transfername'=>$adminname,	
			'clientname'=>$lk->clientname,					
			'lead_status'=>$lk->lead_status,	
			'admin_id'=>$admin_id
			);
		$this->db->insert('transferhistory',$updata);
		$salespersonid=$this->leadmodel->update_transfer($toname);				
		$this->leadmodel->transfer_lead($toname,$salespersonid,$leadid);
        //echo $this->db->last_query();		
		$result=$this->leadmodel->update_transfer_id($toname,$salespersonid,$fromname,$leadid);
		if($result == true)
		{
			$this->session->set_flashdata('msg', 'Lead Transfered Successfully');
			redirect('admin/add_lead/transfer');
		}
		else {
			$this->session->set_flashdata('msg', 'Lead Transfer Failed');
			redirect('admin/add_lead/transfer');
		}	
	}
	public function editcustomer()
	{

		$id=$this->uri->segment('4');
		$data['customer']=$this->db->where('id',$id)->get('addcustomer')->result_array();
		$this->load->view('admin/edit_customer',$data);
	}

	public function updatecustomer()
	{		
		$id=$this->input->post('id');
		$companyname=$this->input->post('companyname');
		$contactperson=$this->input->post('contactperson');		
		$state=$this->input->post('state');		
		$city=$this->input->post('city');			
		$address=$this->input->post('address');
		$email=$this->input->post('email');
		$website=$this->input->post('website');		
		$cstno=$this->input->post('cstno');
		$mobileno1=$this->input->post('mobileno1');
		$mobileno2=$this->input->post('mobileno2');
		$phoneno1=$this->input->post('phoneno1');
		$phoneno2=$this->input->post('phoneno2');
		$data=array(
					'companyname'=>$companyname,
					'contactperson'=>$contactperson,
					'state'=>$state,
					'city'=>$city,									
					'address'=>$address,
					'email'=>$email,
					'website'=>$website,					
					'cstno'=>$cstno,
					'mobileno1'=>$mobileno1,
					'mobileno2'=>$mobileno2,
					'phoneno1'=>$phoneno1,
					'phoneno2'=>$phoneno2,					
					);        
		$result=$this->leadmodel->customerupdate($data,$id);
		//echo $this->db->last_query();exit;
		if($result==true)
		{
			$this->db->where('customerid', $id)->update('addlead', $data);					 
			$this->session->set_flashdata('msg','Lead updated successfully');
			redirect('admin/add_lead/customer_list');
		}
		else
		{
			$this->session->set_flashdata('msg1','Lead update failed');
			redirect('admin/add_lead/customer_list');
		}
	}
	public function customer_delete($id)	
	{
		$data = array(
				'status' =>0,
			);
		$this->leadmodel->update(array('id' => $id), $data);
		echo json_encode(array("status" => TRUE));
	}
    public function quotation()
    {
		$leadid=$this->input->post('leadid');
		$quoteno=$this->input->post('quoteno');	
		$amount=$this->input->post('amount');
        $status=$this->input->post('status');		
		$user=$this->session->userdata['username'];		
		$updata=array(
		    'user'=>$user,
			'date'=>date('Y-m-d'),
			'quoteno'=>$quoteno,
			'amount'=>$amount,
			'status'=>$status,			
			'leadid'=>$leadid			
			);		
		$result=$this->leadmodel->addquotation($updata);
		if($result == true)
		{
			$this->session->set_flashdata('msg', 'Quotation Added Successfully');
			redirect('admin/reports/followupreports');
		}
		else {
			$this->session->set_flashdata('msg', 'Failed');
			redirect('admin/reports/followupreports');
		}	
	}
	public function quotation_update()
    {
		$leadid=$this->input->post('leadid');
		$quoteno=$this->input->post('editquoteno');	
		$amount=$this->input->post('editquoteamount');
        $status=$this->input->post('editquotestatus');		
		$user=$this->session->userdata['username'];
        $id = $this->input->post('editquoteid');		
		$updata=array(
		    'user'=>$user,
			'date'=>date('Y-m-d'),
			'quoteno'=>$quoteno,
			'amount'=>$amount,
			'status'=>$status,			
			'leadid'=>$leadid,
            'id'=>$id			
			);		
		$result=$this->leadmodel->updatequotation($updata, $id);
		if($result == true)
		{
			$this->session->set_flashdata('msg', 'Quotation Updated Successfully');
			redirect('admin/reports/followupreports');
		}
		else {
			$this->session->set_flashdata('msg', 'Failed');
			redirect('admin/reports/followupreports');
		}	
	}
	public function quotation_delete($id)
    {
	  $this->leadmodel->quotationdelete($id);
	  echo json_encode(array("status" => TRUE));
	}
	public function getquotation()
    {
		$id = $_POST['id'];
		$result = $this->db->select('*')->get_where('quotation_details', array('id' => $id))->row();
		$quoteno = $result->quoteno;
		$amount = $result->amount;
		$status = $result->status;
        echo json_encode(array("id" => $id, "quoteno" => $quoteno, "amount" => $amount, "status" => $status));
	}
	public function performa_invoice()
    {
		$leadid=$this->input->post('leadid');
		$performano=$this->input->post('performano');	
		$amount=$this->input->post('amount');
        $status=$this->input->post('status');		
		$user=$this->session->userdata['username'];		
		$updata=array(
		    'user'=>$user,
			'date'=>date('Y-m-d'),
			'performano'=>$performano,
			'amount'=>$amount,
			'status'=>$status,			
			'leadid'=>$leadid			
			);		
		$result=$this->leadmodel->addperforma($updata);
		if($result == true)
		{
			$this->session->set_flashdata('msg', 'Performa Invoice Added Successfully');
			redirect('admin/reports/followupreports');
		}
		else {
			$this->session->set_flashdata('msg', 'Failed');
			redirect('admin/reports/followupreports');
		}	
	}
	public function performa_invoice_update()
    {
		$leadid=$this->input->post('leadid');
		$performano=$this->input->post('editperformano');	
		$amount=$this->input->post('editperformaamount');
        $status=$this->input->post('editperformastatus');		
		$user=$this->session->userdata['username'];
        $id = $this->input->post('editperformaid');  		
		$updata=array(
		    'user'=>$user,
			'date'=>date('Y-m-d'),
			'performano'=>$performano,
			'amount'=>$amount,
			'status'=>$status,			
			'leadid'=>$leadid,
            'id'=>$id			
			);		
		$result=$this->leadmodel->updateperforma($updata, $id);
		if($result == true)
		{
			$this->session->set_flashdata('msg', 'Performa Invoice Updated Successfully');
			redirect('admin/reports/followupreports');
		}
		else {
			$this->session->set_flashdata('msg', 'Failed');
			redirect('admin/reports/followupreports');
		}	
	}
	public function getperformainvoice()
    {
		$id = $_POST['id'];
		$result = $this->db->select('*')->get_where('performa_invoice', array('id' => $id))->row();
		$performano = $result->performano;
		$amount = $result->amount;
		$status = $result->status;
        echo json_encode(array("id" => $id, "performano" => $performano, "amount" => $amount, "status" => $status));
	}
	public function performa_delete($id)
    {
	  $this->proformainvoicemodel->delete($id);
	  echo json_encode(array("status" => TRUE));
	}
	public function service_history()
    {
		$leadid=$this->input->post('leadid');
		$servicebill=$this->input->post('servicebill');				
		$user=$this->session->userdata['username'];		
		$updata=array(
		    'user'=>$user,
			'date'=>date('Y-m-d'),
			'servicebill'=>$servicebill,					
			'leadid'=>$leadid			
			);		
		$result=$this->leadmodel->addservicehistory($updata);
		if($result == true)
		{
			$this->session->set_flashdata('msg', 'Service History Added Successfully');
			redirect('admin/reports/followupreports');
		}
		else {
			$this->session->set_flashdata('msg', 'Failed');
			redirect('admin/reports/followupreports');
		}	
	}
		public function service_history_update()
    {
		$leadid=$this->input->post('leadid');
		$servicebill=$this->input->post('editservicebill');				
		$user=$this->session->userdata['username'];
        $id=$this->input->post('editservicehistoryid');		
		$updata=array(
		    'user'=>$user,
			'date'=>date('Y-m-d'),
			'servicebill'=>$servicebill,					
			'leadid'=>$leadid,
            'id'=>$id			
			);		
		$result=$this->leadmodel->updateservicehistory($updata, $id);
		if($result == true)
		{
			$this->session->set_flashdata('msg', 'Service History Updated Successfully');
			redirect('admin/reports/followupreports');
		}
		else {
			$this->session->set_flashdata('msg', 'Failed');
			redirect('admin/reports/followupreports');
		}	
	}
	public function getservicehistory()
    {
		$id = $_POST['id'];
		$result = $this->db->select('servicebill')->get_where('service_history', array('id' => $id))->row();
		$servicebill = $result->servicebill;		
        echo json_encode(array("id" => $id, "servicebill" => $servicebill));
	}
	public function service_history_delete($id)
    {
	  $this->leadmodel->servicehistory_delete($id);
	  echo json_encode(array("status" => TRUE));
	}
	public function payments()
    {
		$leadid=$this->input->post('leadid');
		$voucherno=$this->input->post('voucherno');
        $amount=$this->input->post('amount');		
		$user=$this->session->userdata['username'];		
		$updata=array(
		    'user'=>$user,
			'date'=>date('Y-m-d'),
			'voucherno'=>$voucherno,
            'amount'=>$amount,			
			'leadid'=>$leadid			
			);		
		$result=$this->leadmodel->addpayments($updata);
		if($result == true)
		{
			$this->session->set_flashdata('msg', 'Payments Added Successfully');
			redirect('admin/reports/followupreports');
		}
		else {
			$this->session->set_flashdata('msg', 'Failed');
			redirect('admin/reports/followupreports');
		}	
	}
	public function payments_update()
    {
		$leadid=$this->input->post('leadid');
		$voucherno=$this->input->post('editvoucherno');
        $amount=$this->input->post('editvoucheramount');		
		$user=$this->session->userdata['username'];
        $id=$this->input->post('editpaymentid');		
		$updata=array(
		    'user'=>$user,
			'date'=>date('Y-m-d'),
			'voucherno'=>$voucherno,
            'amount'=>$amount,			
			'leadid'=>$leadid,
            'id'=>$id			
			);		
		$result=$this->leadmodel->updatepayments($updata, $id);
		if($result == true)
		{
			$this->session->set_flashdata('msg', 'Payments Updated Successfully');
			redirect('admin/reports/followupreports');
		}
		else {
			$this->session->set_flashdata('msg', 'Failed');
			redirect('admin/reports/followupreports');
		}	
	}
	public function getpayments()
    {
		$id = $_POST['id'];
		$result = $this->db->select('*')->get_where('payments', array('id' => $id))->row();
		$voucherno = $result->voucherno;
        $amount = $result->amount;		
        echo json_encode(array("id" => $id, "voucherno" => $voucherno, "amount" => $amount));
	}
	public function payments_delete($id)
    {
	  $this->leadmodel->deletepayments($id);
	  echo json_encode(array("status" => TRUE));
	}
	public function followup_delete($id)
    {
	  $data = array(
			'status' =>1,
		);
		$this->followupmodel->update(array('id' => $id), $data);
		echo json_encode(array("status" => TRUE));
	}
    public function delete_lead($id)
    {
	  $this->leadmodel->deletelead($id);
	  echo json_encode(array("status" => TRUE));
	} 
}	