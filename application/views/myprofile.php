<?php error_reporting(0);?>
<section class="profile-back" style="background-image: url('assets/images/logo/premium-services-bg.jpg');">
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <div class="profile-box">
                    <?php 
            @$profile_image = $this->db->select('image_name')->where('userid',$result->id)->where('status',1)->get('profile_images')->row()->image_name; 
            
               
                $gender = $result->gender;
                
              if($profile_image=='') {
                if($gender == 'female' || $gender == 'Female' || $gender == 'FEMALE' )
                {
                  $image_list = 'female.png';
                }
                else
                {
                  $image_list = 'men.png';
                }
            
            ?>


				   <img src="<?php echo base_url()?>adminPanel/assets/images/<?php echo $image_list?>" class="img-fluid">
				   <?php }else{?>
				    <a class="fancybox" target="_blank" href="<?php echo base_url();?>uploads/<?php echo @$profile_image ?>" alt="" width="200px;" data-fancybox-group="gallery"><img src="<?php echo base_url();?>uploads/<?php echo @$profile_image ?>" alt="" width="200px;" class="img-responsive"></a>
				   
				   <?php }?>
                    <h4><b><?php echo $result->name?></b></h4>
                     <li style="text-align: center;font-weight: 700;"><i class="fa fa-arrow-down"></i><a href="<?php echo base_url()?>mydashboard/get_contact_details/<?php echo base64_encode($result->id)?>/<?php echo base64_encode($this->session->userdata('id'));?>" style="color:#008000"><b>Request Contact</b></a></li>
                    <p style="text-align: center;">
                     
                   </p>
                    <div class="text-center">
                   
                    </div>
                    
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-12">
             
                    </div>
                
                <div class="clearfix"></div>
                <div class="col-md-12">
                     <?php $msg = $this->session->flashdata('msg'); if((isset($msg)) && (!empty($msg))) { ?>
<div class="alert btn-primary alert-micro btn-rounded pastel light dark" >
<a href="#" class="close" data-dismiss="alert">&times;</a>
<?php print_r($msg); ?>
</div>
<?php } ?>

<?php $msg = $this->session->flashdata('msg1'); if((isset($msg)) && (!empty($msg))) { ?>
<div class="alert alert-micro btn-rounded alert-danger">
<a href="#" class="close" data-dismiss="alert">&times;</a>
<?php print_r($msg); ?>
</div>
<?php } ?>
                <div class="myprof-details">
                    <!-- <a target="_blank" href="<?php echo base_url()?>Viewprofile/print/<?php echo base64_encode($result->id)?>"><button class="btn btn-success" style="width: 69px;height: 34px;float:right">Print</button></a> -->
                    <h6>BASIC INFORMATION</h6>
                    <hr>
                    
                    <?php $id = $this->session->userdata('id');
                    if($id==$result->id){?>
                    <div class="pull-right edit">
                            <button class="btn btn-success"><a href="<?php echo base_url();?>Viewprofile/editprofile/<?php echo base64_encode($result->id); ?>"><i class="fa fa-pencil"></i>Edit</a></button>
                          </div> 
                          <?php }?>
                         
                    <?php 
                    
                    $onbehalf=$this->db->where('id',$result->onbehalf)->get('onbehalf')->row()->onbehalf;
                     $city=$this->db->where('id',$result->city)->get('city')->row()->city;
                     $state=$this->db->where('id',$result->state)->get('state')->row()->statename;
                      $country=$this->db->where('countryid',$result->country)->get('country')->row()->country;
                     @$caste = $this->db->where('id',$result->caste)->get('caste')->row()->caste;
                     @$subcaste = $this->db->where('id',$result->subcaste)->get('subcaste')->row()->subcaste;
                      @$raasi = $this->db->where('id',$result->raasi)->get('raasi')->row()->name;
                      @$star = $this->db->where('id',$result->star)->get('star')->row()->name;
                      @$work_city = $this->db->where('id',$result->work_city)->get('city')->row()->city;
                      @$work_state = $this->db->where('id',$result->work_state)->get('state')->row()->statename;
                      
                    ?>
                    <div class="table-responsive">
                        <table class="table table-bordered" id="datatable-editable">	 	
						    <tbody>
						      <tr>						        
						      
						        <td class="font-strong">MID</td>
						        <td><?php echo $result->mid?></td>
						      </tr>
						      
						       <tr>
						        <td class="font-strong">NAME</td>
						        <td><?php echo $result->name?></td>
						        <td class="font-strong">Register For</td>
						        <td><?php echo $onbehalf?></td>
						       </tr>
						       <tr>
						        <td class="font-strong">GENDER</td>
						        <td><?php echo $result->gender?></td>
						        <td class="font-strong">AGE</td>
						        <td><?php echo $result->age?></td>
						       </tr>
						       <tr>
						        <td class="font-strong">MARITAL STATUS</td>
						        <td><?php echo $result->maritalstatus?></td>
						        <td class="font-strong">Date Of Birth</td>
						        <td><?php echo date('d-m-Y',strtotime($result->date_of_birth))?></td>
						       </tr>
						      <tr>
						             <td class="font-strong">LOCATION</td>
						        <td><?php echo $city?></td>
						        <td class="font-strong">Body Type</td>
						        <td><?php echo $result->body_type;?></td>
						       </tr>
						       <tr>
						         <td class="font-strong">Complexion</td>
						        <td><?php echo $result->complexion;?></td>
						        <td class="font-strong">Any disability</td>
						        <td><?php echo $result->disability;?></td>
						       </tr>
						       <tr>
						        <td class="font-strong">Height</td>
						        <td><?php echo $result->height;?></td>
						        <td class="font-strong">Weight</td>
						        <td><?php echo $result->weight;?></td>
						       </tr>
						       
						    </tbody>
						    </table>
                    </div>
                    
                    </div>
                    </div>
                     <div class="clearfix"></div>
                     <?php  @$check = $this->db->where('mem_id',$this->session->userdata('id'))->where('partner_id',$result->id)->where('type','All')->get('view_mobile_details')->num_rows();
                     //print_r($check);exit;
                     if($check>0){?>
                <div class="col-md-12">
                <div class="myprof-details" style="background:#8fdf8f;">
                    <h6>ADDRESS INFORMATION</h6>
                    <hr>
                    <div class="table-responsive">
                       <table class="table table-bordered">						 	
						    <tbody>
						        <tr>						        
						        <td class="font-strong">Email</td>
						        <td class="id-strong"><?php echo $result->emailid?></td>	 
						        <td class="font-strong">Mobileno</td>
						        <td><?php echo $result->mobileno?></td>	
						      </tr>
						      <tr>						        
						        <td class="font-strong">Mobileno 2</td>
						        <td class="id-strong"><?php echo $result->mobileno2?></td>	 
						        <td class="font-strong">Whatsapp Number</td>
						        <td><?php echo $result->whatsapp_no?></td>	
						      </tr>
						      <tr>						        
						        <td class="font-strong">Address</td>
						        <td class="id-strong"><?php echo $result->address?></td>	 
						        <td class="font-strong">Village</td>
						        <td><?php echo $result->village?></td>	
						      </tr>
						       <tr>
						        <td class="font-strong">City</td>
						         <td><?php echo $city ?></td>
						          <td class="font-strong">State</td>
						        <td><?php echo $state ?></td>
						       </tr>
						       <tr>
						         <td class="font-strong">Country</td>
						        <td><?php echo $country ?></td>
						       
						       </tr>
						       
						    </tbody>
						    </table>
                    </div>
                    
                    </div>
                    </div>
                    <?php }?>
                <div class="clearfix"></div>
                <div class="col-md-12">
                <div class="myprof-details">
                    <h6>RELIGION INFORMATION</h6>
                    <hr>
                    <div class="table-responsive">
                       <table class="table table-bordered">						 	<?php @$dosham = $this->db->where('id',$result->dhosam_type)->get('dosham')->row()->dosham;?>
						    <tbody>
						      <tr>						        
						        <td class="font-strong">Religion</td>
						        <td class="id-strong">Hindu</td>	 <td class="font-strong">Caste</td>
						        <td><?php echo $caste ?></td>	
						      </tr>
						       <tr>
						        <td class="font-strong">Sub-Caste</td>
						         <td><?php echo $subcaste ?></td>
						          <td class="font-strong">Mother Tongue</td>
						        <td><?php echo $result->language ?></td>
						       </tr>
						       <tr>
						         <td class="font-strong">Astro</td>
						        <td><?php echo $raasi ?></td>
						        <td class="font-strong">Star</td>
						      <td><?php echo $star;?></td>
						       </tr>
						        <tr>
						         <td class="font-strong">Dosham</td>
						        <td><?php echo $dosham ?></td>
						        <td class="font-strong"></td>
						      <td></td>
						       </tr>
						       
						    </tbody>
						    </table>
                    </div>
                    
                    </div>
                    </div>
                    
                <div class="clearfix"></div>
                <div class="col-md-12">
                <div class="myprof-details">
                    <h6>FAMILY INFORMATION</h6>
                    <hr>
                    <div class="table-responsive">
                       <table class="table table-bordered"> 	
						    <tbody>
						       <tr>
						        <td class="font-strong">Family Type</td>
						        <td><?php echo $result->family_type?></td>
						       </tr>
						        <tr>
						        <td class="font-strong">Father Name</td>
						        <td><?php echo $result->father_name?></td>
						         <td class="font-strong">Mother Name</td>
						        <td><?php echo $result->mother_name?></td>
						       </tr>
						       <tr>
						       <td class="font-strong">Father's Occupation</td>
						        <td><?php echo $result->father_occupation?></td>
						        <td class="font-strong">Mother's Occupation</td>
						        <td><?php echo $result->mother_occupation?></td>
						       </tr>
						       <tr>
						        <td class="font-strong">No of Brother(s)</td>
						        <td><?php echo $result->no_of_siblings?></td>
						        <td class="font-strong">No of Siblings Married</td>
						        <td><?php echo $result->no_of_siblings_married?></td>
						       </tr>
						        <tr>
						        <td class="font-strong">Assets Details</td>
						        <td><?php echo $result->assets?></td>
						        <td class="font-strong">Gold Details</td>
						        <td><?php echo $result->gold_details?></td>
						       </tr>
						       
						    </tbody>
						    </table>
                    </div>
                    
                    </div>
                    </div>
                    
            <div class="clearfix"></div>
                <div class="col-md-12">
                <div class="myprof-details">
                    <h6>PROFESSIONAL INFORMATION</h6>
                    <hr>
                    <div class="table-responsive">
                        <table class="table table-bordered">						 	
						    <tbody>
						      <tr>						        
						        <td class="font-strong">Education</td>
						        <td class="id-strong"><?php echo $result->education?></td>	
						        <td class="font-strong">Employed IN</td>
						        <td><?php echo $result->employment?></td>
						      </tr>
						       <tr>
						        
						        <td class="font-strong">Occupation</td>
						        <td><?php echo $result->occupation?></td>
						        <td class="font-strong">Monthly Income</td>
						        <td><?php echo $result->currency_value?></td>
						       </tr>						       
						    </tbody>
						    </table>
                    </div>
                    
                    </div>
                    </div>
                
                <div class="clearfix"></div>
                <div class="col-md-12">
                <div class="myprof-details">
                    <h6>WORK LOCATION</h6>
                    <hr>
                    <div class="table-responsive">
                        <table class="table table-bordered">						 	
						    <tbody>
						      <tr>						        
						        <td class="font-strong">Country</td>
						        <td class="id-strong">India</td>	
						        <td class="font-strong">State</td>
						        <td><?php echo $work_state;?></td>
						      </tr>
						       <tr>
						        
						        <td class="font-strong">City</td>
						        <td><?php echo $work_city;?></td>
						        <td class="font-strong">Citizenship</td>
						        <td>India</td>
						       </tr>						       
						    </tbody>
						    </table>
                    </div>
                    
                    </div>
                    </div>    
                    
                <div class="clearfix"></div>
                <div class="col-md-12">
                <div class="myprof-details">
                    <h6>Expectation</h6>
                    <hr>
                     <div class="table-responsive">
                        <table class="table table-bordered">						 	
						    <tbody>
						      <tr>						        
						        <?php if($result->expectation==NULL){?>
						           <td class="id-strong">No expectation</td>
						       <?php }else{?>
						            
						            <td class="id-strong"><?php echo $result->expectation?></td>
						          <?php  }?>
						      </tr>
						      						       
						    </tbody>
						    </table>
                    </div>
                    </div>
                    </div>     
                    
                </div> 
            </div>
        </div>
    </div>
</section>    
<?php $this->load->view('includes/footer');?>
