<?php
        /*$profilesgetdata=$this->db->get('admin')->result_array();
        foreach ($profilesgetdata as $key => $profilesgetdatas) {
            $companyname=$profilesgetdatas['companyname'];
            $companylogo=$profilesgetdatas['companylogo'];
        } */  ?> 
<!doctype html>
<html class="fixed">
	<head>
	</head>
	<body>
		<section class="body">
			<?php $this->load->view('includes/header');?>

				<section role="main" class="content-body">
					<header class="page-header">
						<h2>Add Member</h2>										
					</header>
					<!-- start: page -->
						<section class="panel">
							<header class="panel-heading">
								<div class="panel-actions">
									<a href="#" class="panel-action panel-action-toggle" data-panel-toggle></a>
									<a href="#" class="panel-action panel-action-dismiss" data-panel-dismiss></a>
								</div>
						
								
							</header>
							<form method="post" action="<?php echo base_url();?>members_list/freeregister">
							<div class="panel-body table-responsive">
							    
							     <div class="col-md-6">
							         
							         <div class="form-group">
									<label class="control-label col-md-3">Registered For</label>
									<div class="col-md-9">
                  <?php $onbehalf=$this->db->where('status',1)->get('onbehalf')->result_array();?>
                    <select class="form-control" name="onbehalf" id="onbehalf" required>
                    <option value="">Select</option>                    
                    <?php foreach ($onbehalf as $row) {    ?>
                        <option value="<?php echo $row['onbehalf'];?>"><?php echo $row['onbehalf'];?></option>
                    <?php } ?>
                    </select>
                 </div>
								</div>
								
								
								<div class="form-group">
									<label class="control-label col-md-3">Name</label>
									<div class="col-md-9">                               
										<input type="text" name="name" id="name" placeholder="Package Name" class="form-control">
										<span class="help-block"></span>
										<div class="valid"></div>     
									</div>
								</div>
								
								
								<div class="col-md-3">
                 <div class="form-group">
                 <label>Gender</label>
                 </div>
                 </div>

                 <div class="col-md-9">
                 <div class="form-group" style="padding-left: 20px;">
                 <label class="radio-inline">
                        <input type="radio" name="gender" id="gender" value="male" required> Male
                    </label>
                    <label class="radio-inline">
                      <input type="radio" name="gender" id="gender" value="female"> Female
                  </label>
                 </div>
                 </div>
                 
                 <div class="col-md-3">
                 <div class="form-group">
                 <label>Date of Birth</label>
                 </div>
                 </div>
                  
                 <div class="col-md-9 row">
                 <div class="col-sm-4">
                           <select class="form-control" name="day" id="day" required>
                             <option>DD</option>
                             <?php for ($i=1; $i <= 31; $i++) { ?>
                             <option value="<?php echo $i;?>"><?php echo $i;?></option>
                            <?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <select class="form-control" id="month" name="month" required>
                                <option value="">MM</option>
                                <?php
            $monthArray = range(1, 12);
            foreach ($monthArray as $month) {
              $monthPadding = str_pad($month, 2, "0", STR_PAD_LEFT);
              $fdate = date("F", strtotime("2015-$monthPadding-01"));
                echo '<option value="'.$monthPadding.'">'.$fdate.'</option>';
            }?>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <select class="form-control" id="year" name="year" required>
                                <option value="">YEAR</option>
              <?php for($i=date('Y')-18;$i>date('Y')-78;$i--) { ?>
               <option value="<?php echo $i;?>"><?php echo $i;?></option>
              <?php } ?>
                            </select>
                        </div>
                 </div>
                 <div class="clearfix"></div>
                 <br>
                 <div class="col-md-3">
                 <div class="form-group">
                 <label>Mobile Number</label>
                 </div>
                 </div>

                 <div class="col-md-9">
                 <div class="form-group">
                 <input type="tel" class="form-control" onkeypress="return isNumber(event)" autocomplete="off" id="mobileno" name="mobileno" required>
                 </div>
                 <div id="mobileno_valid"></div>
                 </div>
                 
                 <div class="clearfix"></div>
                 <div class="col-md-3">
                 <div class="form-group">
                 <label>Religion</label>
                 </div>
                 </div>

                 <div class="col-md-9">
                 <div class="form-group custom-select">                        
                 <?php $religion=$this->db->where('status',1)->get('religion')->result_array();?>
                 <select class="form-control custom-select" name="religion" id="religion" required>
                   <option value="">Select</option>                                             
                    <?php 
                    foreach ($religion as $row) {
                    ?>
                    <option value="<?php echo $row['religion'];?>"><?php echo $row['religion'];?></option>
                    <?php } ?>
                 </select>
                 </div>
                 </div>

                 <div class="col-md-3">
                 <div class="form-group">
                 <label>Caste</label>
                 </div>
                 </div>
                 <div class="col-md-9 custom-select">
                 <div class="form-group">
                 <?php $caste=$this->db->order_by('caste')->where('status',1)->get('caste')->result_array();?>
                            <select class="form-control" name="caste" id="caste" required>
                             <option value="">Select</option>                                               
                             <?php 
                             foreach ($caste as $row) {
                             ?>
                             <option value="<?php echo $row['caste'];?>"><?php echo $row['caste'];?></option>
                             <?php } ?>
                            </select>
                 </div>
                 </div>


                 <div class="col-md-3">
                 <div class="form-group">
                 <label>E-mail ID</label>
                 </div>
                 </div>

                 <div class="col-md-9">
                 <div class="form-group">
                 <input type="email" autocomplete="off" class="form-control" id="email" name="email" required>
                 </div>
                 <div id="email_valid"></div>
                 </div>

                 <div class="col-md-3">
                 <div class="form-group">
                 <label>Password</label>
                 </div>
                 </div>

                 <div class="col-md-9">
                 <div class="form-group">
                 <input type="password" autocomplete="off" class="form-control" id="password" name="password" required>
                 </div>
                 </div>
                 
                 
            
                 <div class="col-md-3 custom-select">
                 <div class="form-group">
                 <label>Mother Tongue</label>
                 </div>
                 </div>

                 <div class="col-md-9">
                 <div class="form-group">                 
                 <?php $language=$this->db->where('status',1)->get('language')->result_array();?>
                 <select class="form-control custom-select" name="mother_tongue" id="mother_tongue">
                   <option value="">Select</option>												
					<?php 
					foreach ($language as $row) {
					?>
					<option value="<?php echo $row['language'];?>"><?php echo $row['language'];?></option>
					<?php } ?>  
                 </select>
                 </div>
                 </div>
                  <div class="clearfix"></div>
                 <div class="col-md-3">
                 <div class="form-group">
                 <label>Sub-caste</label>
                 </div>
                 </div>

                 <div class="col-md-9">
                 <div class="form-group">
                 <!--<input type="text" class="form-control" name="subcaste" id="subcaste">-->
                 <?php $subcastes=$this->db->where('status',1)->get('subcaste')->result_array();?>
                 <select class="form-control" name="subcaste" id="subcaste">
                 </select>
                 </div>
                 </div>
                 
				 <div class="clearfix"></div>
				 
				 <div class="col-md-3 sucaste_otherss">
                 <div class="form-group">
                 <label>Enter Sub-caste</label>
                 </div>
                 </div>
                 <div class="col-md-9 sucaste_otherss">
                 <div class="form-group">
                 <input type="text" class="form-control" name="sucaste_others" id="sucaste_others" />
                 </div>
                 </div>
                  <div class="clearfix"></div>
                 
                 
				 <div class="col-md-3">
                 <div class="form-group">
                 <label>Gotharam</label>
                 </div>
                 </div>
                 <div class="col-md-9">
                 <div class="form-group">
                 <input type="text" class="form-control" name="gothram" id="gothram" />
                 </div>
                 </div>
                 
				 <div class="clearfix"></div>
				 <div class="col-md-3">
                 <div class="form-group">
                 <label>Rashi / Astro Sign</label>
                 </div>
                 </div>
                  
                 <div class="col-md-9">
                 <div class="form-group">
                 <?php $raasi=$this->db->where('status',1)->get('raasi')->result_array();?>
                 <select class="form-control custom-select" name="raasi" id="raasi">
                 <option value="">Select</option>												
					<?php 
					foreach ($raasi as $row) {
					?>
					<option value="<?php echo $row['name'];?>"><?php echo $row['name'];?></option>
					<?php } ?>  
                 </select>
                 </div>
                 </div>
				 <div class="clearfix"></div>
				 <div class="col-md-3">
                 <div class="form-group">
                 <label>Star</label>
                 </div>
                 </div>

                 <div class="col-md-9">
                 <div class="form-group">
                 <?php $star=$this->db->where('status',1)->get('star')->result_array();?>
                 <select class="form-control" name="star" id="star">
                 <option value="">Select</option>												
					<?php 
					foreach ($star as $row) {
					?>
					<option value="<?php echo $row['name'];?>"><?php echo $row['name'];?></option>
					<?php } ?>  
                 </select>
                 </div>
                 </div>
                 <div class="clearfix"></div>
                 <div class="col-md-3">
                 <div class="form-group">
                 <label>Dhosham</label>
                 </div>
                 </div>

                 <div class="col-md-9">
                 <div class="form-group">                		 
				 <select class="form-control" name="dhosam" id="dhosam">
                 <option>No</option>
                 <option>Yes</option>    
                 </select>
				 </div>
                 </div>

                 <div class="col-md-3" id="dosham_type_lable" style="display:none;">
                 <div class="form-group">
                 <label>Dhosham Type</label>
                 </div>
                 </div>
                 <div class="col-md-9" id="dosham_type_value" style="display:none;">
                 <div class="form-group"> 
                  <?php $dosham=$this->db->where('status',1)->get('dosham')->result_array();
				  //print_r($dosham);
                  foreach ($dosham as $row) {				  
				  ?>
				  <div class="col-md-6" style="padding: 0;line-height: 30px;">
				    <input type="checkbox" style="margin-right: 7px;" name="dhosam_type[]" id="dhosam_type" value="<?php echo $row['dosham']; ?>"><?php echo $row['dosham']; ?>	
				    </div>
				  <?php } ?>	
                 </div>
                 

                 </div>
								
							     </div>
							     
							     
							     
							     <div class="col-md-6">
							         
							         <div class="col-md-3">
                 <div class="form-group">
                 <label>Marital Status</label>
                 </div>
                 </div>

                 <div class="col-md-9">
                 <div class="form-group">
                   <div class="row" style="line-height: 37px;">
                    <div class="col-md-6">
                      <input type="radio" style="margin-right:5px;" name="marital_status" id="marital_status" value="Never Married">Never Married
                   </div>
                   <div class="col-md-6">
				   <input type="radio" style="margin-right:5px;" name="marital_status" id="marital_status" value="Widowed">Widowed
				   </div>
				   <div class="col-md-6">
				   <input type="radio" style="margin-right:5px;" name="marital_status" id="marital_status" value="Divorced">Divorced
				   </div>
				   <div class="col-md-6">
				   <input type="radio" style="margin-right:5px;" name="marital_status" id="marital_status" value="Awaiting Divorce">Awaiting Divorce
				   </div>
                 </div>
                 </div>
                 </div>

                 <div class="col-md-3" id="children_label_div" style="display:none">
				 <div class="form-group">
				 <label>No.of.children</label>
				 </div>
				 </div>

				 <div class="col-md-9" id="children_value_div" style="display:none">
				 <div class="form-group">
				 <select class="form-control" name="no_of_children" id="no_of_children">
							 <option value="">Select</option>
							 <option value="0">0</option>
							 <option value="1">1</option>
							 <option value="2">2</option>
							 <option value="3">3</option>
							 <option value="4">4</option>
							 <option value="Above 4">Above 4</option>
							 </select>
				 </div>
				 </div>

                 <div class="col-md-3">
                 <div class="form-group">
                 <label>Height</label>
                 </div>
                 </div>

                 <div class="col-md-9">
                 <div class="form-group">
                 <?php $height=$this->db->get('height')->result_array();?>
				 <select class="form-control" name="height" id="height" required>
				 <option value="">Feet/Inches</option>												
				 <?php 
				  foreach ($height as $row) {
				 ?>
				 <option value="<?php echo $row['height'];?>"><?php echo $row['height'];?></option>
				 <?php } ?>
				 </select>
                 </div>
                 </div>

                 <div class="col-md-3">
                 <div class="form-group">
                 <label>Weight</label>
                 </div>
                 </div>

                 <div class="col-md-9">
                 <div class="form-group">
                 <select class="form-control" id="weight" name="weight" required>
                     <option value="">Select</option>
                     <?php for($i=35;$i<=150;$i++) { ?>
                     <option value="<?php echo $i; ?>"><?php echo $i; ?> Kgs</option>
                     <?php } ?>
                 </select>
                 </div>
                 </div>
                 
                 <div class="col-md-3">
                 <div class="form-group">
                 <label>Body Type</label>
                 </div>
                 </div>

                 <div class="col-md-9">
                 <div class="form-group">
                 <div class="row" style="line-height:35px;">
                 <div class="col-md-4">     
                 <input type="radio" style="margin-right:5px;" name="body_type" id="body_type" value="Slim">Slim
                 </div>
                 <div class="col-md-4">
                 <input type="radio" style="margin-right:5px;" name="body_type" id="body_type1" value="Athletic">Athletic
                 </div>
                 <div class="col-md-4">
                 <input type="radio" style="margin-right:5px;" name="body_type" id="body_type2" value="Average">Average
                 </div>
                 <div class="col-md-4">
	             <input type="radio" style="margin-right:5px;" name="body_type" id="body_type3" value="Heavy">Heavy
	             </div>
	             </div>
                 </div>
                 </div>
                 
                 <div class="col-md-3">
                 <div class="form-group">
                 <label>Complexion</label>
                 </div>
                 </div>

                 <div class="col-md-9">
                 <div class="form-group">
                 <div class="row" style="line-height: 37px;">
                 <div class="col-md-4">
                 <input type="radio" style="margin-right:5px;" name="complexion" id="complexion" value="Very Fair">Very Fair 
                 </div>
                 <div class="col-md-4">
	             <input type="radio" style="margin-right:5px;" name="complexion" id="complexion" value="Fair">Fair
	             </div>
	             <div class="col-md-4">
	             <input type="radio" style="margin-right:5px;" name="complexion" id="complexion" value="Wheatish">Wheatish
	             </div>
	             <div class="col-md-4">
	             <input type="radio" style="margin-right:5px;" name="complexion" id="complexion" value="Dark">Dark
	             </div>
	             <div class="col-md-6">
	             <input type="radio" style="margin-right:5px;" name="complexion" id="complexion" value="Wheatish Brown">Wheatish Brown
	             </div>
	             </div>
                 </div>
                 </div>
                 
                 <div class="col-md-3">
                 <div class="form-group">
                 <label>Eating Habits</label>
                 </div>
                 </div>

                 <div class="col-md-9">
                 <div class="form-group">
                 <div class="row" style="line-height: 37px;">
                 <div class="col-md-6">
                 <input type="checkbox" style="margin-right:5px;" name="eating_habits" id="eating_habits" value="Vegetarian">Vegetarian
                 </div>
                 <div class="col-md-6">
                 <input type="checkbox" style="margin-right:5px;" name="eating_habits" id="eating_habits" value="Non Vegetarian">Non Vegetarian
                 </div>
                 <div class="col-md-6">
                 <input type="checkbox" style="margin-right:5px;" name="eating_habits" id="eating_habits" value="Eggetarian">Eggetarian
                 </div>
                 </div>
                 </div>
                 </div>
                 <div class="clearfix"></div>

                <div class="col-md-3">
                 <div class="form-group">
                 <label>Any Disability</label>
                 </div>
                 </div>

                 <div class="col-md-9">
                 <div class="form-group">
                 <div class="row" style="line-height: 37px;">
                 <div class="col-md-6">
                 <input type="radio" name="disability" id="disability" value="Normal">Normal
                 </div>
                 <div class="col-md-6">
	             <input type="radio" name="disability" id="disability" value="Physically Challenged">Physically Challenged
                 </div>
                 </div>
                 </div>               
        </div>
        
        
        <div class="col-md-4">
                 <div class="form-group">
                 <label>Father's occupation</label>
                 </div>
                 </div>

                 <div class="col-md-8">
                 <div class="form-group ">
                 <select class="form-control" name="father_occupation" id="father_occupation">
                     <option value="">Select</option>
                     <option value="Employed">Employed</option>
                     <option value="Business Man">Business Man</option>
                     <option value="Professional">Professional</option>
                     <option value="Retired">Retired</option>
                     <option value="Not Employed">Not Employed</option>
                     <option value="Passed Away">Passed Away</option>
                 </select>
                 </div>
                 </div>
                 <div class="clearfix"></div>
                 <div class="col-md-4">
                 <div class="form-group">
                 <label>Mother's occupation</label>
                 </div>
                 </div>

                 <div class="col-md-8">
                 <div class="form-group">
                <select class="form-control" name="mother_occupation" id="mother_occupation">
                     <option value="">Select</option>
                     <option value="Home Maker">Home Maker</option>
                     <option value="Employed">Employed</option>
                     <option value="Business Woman">Business Woman</option>
                     <option value="Professional">Professional</option>
                     <option value="Not Employed">Not Employed</option>
                     <option value="Retired">Retired</option>
                     <option value="Passed Away">Passed Away</option>
                 </select>
                 </div>
                 </div>
                 <div class="clearfix"></div>
                 <div class="col-md-4">
                 <div class="form-group">
                 <label>No. of Brother(s)</label>
                 </div>
                 </div>

                 <div class="col-md-8">
                 <div class="form-group">
                 <select class="form-control" name="no_of_brother" id="no_of_brother">
                     <option value="">Select</option>
                     <option value="0">0</option>
                     <option value="1">1</option>
                     <option value="2">2</option>
                     <option value="3">3</option>
                     <option value="4">4</option>
                     <option value="5">5</option>
                     <option value="5+">5+</option>
                 </select>
                 </div>
                 </div>
                 <div class="clearfix"></div>
                 <div class="col-md-4">
                 <div class="form-group">
                 <label>No. of Brother(s) Married</label>
                 </div>
                 </div>

                 <div class="col-md-8">
                 <div class="form-group">
                 <select class="form-control" name="noof_brother_married" id="noof_brother_married">
                     <option value="">Select</option>
                     <option value="0">0</option>
                     <option value="1">1</option>
                     <option value="2">2</option>
                     <option value="3">3</option>
                     <option value="4">4</option>
                     <option value="5">5</option>
                     <option value="5+">5+</option>
                 </select>
                 </div>
                 </div>
                 <div class="clearfix"></div>
                 <div class="col-md-4">
                 <div class="form-group">
                 <label>No. of Sister(s)</label>
                 </div>
                 </div>

                 <div class="col-md-8">
                 <div class="form-group">
                 <select class="form-control" name="no_of_sister" id="no_of_sister">
                     <option value="">Select</option>
                     <option value="0">0</option>
                     <option value="1">1</option>
                     <option value="2">2</option>
                     <option value="3">3</option>
                     <option value="4">4</option>
                     <option value="5">5</option>
                     <option value="5+">5+</option>
                 </select>
                 </div>
                 </div>
                 <div class="clearfix"></div>
                 <div class="col-md-4">
                 <div class="form-group">
                 <label>No. of Sister(s) Married</label>
                 </div>
                 </div>

                 <div class="col-md-8">
                 <div class="form-group">
                 <select class="form-control" name="noof_sister_married" id="noof_sister_married">
                     <option value="">Select</option>
                     <option value="0">0</option>
                     <option value="1">1</option>
                     <option value="2">2</option>
                     <option value="3">3</option>
                     <option value="4">4</option>
                     <option value="5">5</option>
                     <option value="5+">5+</option>
                 </select>
                 </div>
                 </div>
             <div class="clearfix"></div>
                 <div class="col-md-4">
                 <div class="form-group">
                 <label>Family status</label>
                 </div>
                 </div>

                 <div class="col-md-8">
                 <div class="form-group">
                 <div class="row" style="line-height:37px;">
                     <div class="col-md-6">
                  <input type="radio" style="margin-right:5px;" name="family_status" id="family_status" value="Middle class">Middle class
                  </div>
                  <div class="col-md-6" style="padding-right: 0px;">
				  <input type="radio" style="margin-right:5px;" name="family_status" id="family_status" value="Upper middle class">Upper middle class
				  </div>
				  <div class="col-md-6">
				  <input type="radio" style="margin-right:5px;" name="family_status" id="family_status" value="Rich">Rich
				  </div>
				  <div class="col-md-6">
				  <input type="radio" style="margin-right:5px;" name="family_status" id="family_status" value="Affluent">Affluent
				  </div>
                 </div>
                 </div>
                 </div>
                  <div class="clearfix"></div>
                 <div class="col-md-4">
                 <div class="form-group">
                 <label>Family Type</label>
                 </div>
                 </div>

                 <div class="col-md-8">
                 <div class="form-group">
                 <div class="row" style="line-height:37px;">
                 <div class="col-md-6">
                 <input type="radio" style="margin-right:5px;" name="family_type" id="family_type" value="Joint">Joint
                 </div>
                 <div class="col-md-6">
	             <input type="radio" style="margin-right:5px;" name="family_type" id="family_type" value="Nuclear">Nuclear
	             </div>
                 </div>
                 </div>
                  </div>
                  
                  <div class="clearfix"></div>
                  
                 <div class="col-md-4">
                 <div class="form-group">
                 <label>Family Values</label>
                 </div>
                 </div>

                 <div class="col-md-8">
                 <div class="form-group">
                  <div class="row" style="line-height:37px;">
                  <div class="col-md-6">
                  <input type="radio" style="margin-right:5px;" name="family_values" id="family_values" value="Orthodox">Orthodox
                  </div>
                  <div class="col-md-6">
				  <input type="radio" style="margin-right:5px;" name="family_values" id="family_values" value="Traditional">Traditional
				  </div>
				  <div class="col-md-6">
				  <input type="radio" style="margin-right:5px;" name="family_values" id="family_values" value="Moderate">Moderate
				  </div>
				  <div class="col-md-6">
				  <input type="radio" style="margin-right:5px;" name="family_values" id="family_values" value="Liberate">Liberate
				  </div>
				  
				  
                 </div>
                 </div>
                 </div>
                 <div class="clearfix"></div>
							         
							     </div>
							     
							     
							     <div align="center"><button class="btn btn-info" type="submit">Submit</button></div>
							     
							</div>
							</form>
						</section><!-- end: page -->
				</section>
			</div>
		</section>

<script type="text/javascript">
	$(document).ready(function(){
		$('#master').addClass( "nav-expanded" );
        $('.religion').addClass("nav-active");
	});
</script>

<script type="text/javascript">
var save_method; //for save method string
var table;
$(document).ready(function() {
    //datatables
    
    //datepicker
    $('.datepicker').datepicker({
        autoclose: true,
        format: "yyyy-mm-dd",
        todayHighlight: true,
        orientation: "top auto",
        todayBtn: true,
        todayHighlight: true,  
    });
    //set input/textarea/select event when change value, remove class error and remove text help block 
    $("input").change(function(){
        $(this).parent().parent().removeClass('has-error');
        $(this).next().empty();
    });
    $("textarea").change(function(){
        $(this).parent().parent().removeClass('has-error');
        $(this).next().empty();
    });
    $("select").change(function(){
        $(this).parent().parent().removeClass('has-error');
        $(this).next().empty();
    });
});



</script>

	</body>
</html>