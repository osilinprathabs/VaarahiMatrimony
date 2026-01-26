<section class="mydashboard-list" style="background-image: url('assets/images/logo/premium-services-bg.jpg');">
    <div class="container">
        <div class="row">
            
           
            <div class="col-md-9">
                 <!--team-member-section-->
        <div style="background: #fff;border-top-left-radius: 10px;border-top-right-radius: 10px;">

   </div><!-- row end -->    
   <div class="row">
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
<br>
</div>
</div>
<fieldset style="width: 1100px;">
    <?php $perference=$this->db->where('user_id',$this->session->userdata('id'))->get('partner_pref')->row();?>
    <form method="post" action="<?php echo base_url()?>mydashboard/partner_prefrence" id="pform" name="pform">
       <div class="form-card">
         <div class="row">
             <input type="hidden" name="id" id="id" value="<?php echo $this->session->userdata('id');?>">
             <div class="col-md-12">
                    <h3 class="reg-head">Preference Details / எதிர்பார்ப்பு விவரங்கள்</h3>
                </div>
                
         <div class="col-lg-6">
             <div class="row">
             <div class="col-md-12">
               <label> Age / வயது </label>
             </div>
          
          <div class="col-md-6">
          <span class="text-input ">
            <select class="form-control" name="p_age_min" id="p_age_min">
                <option value="">Select</option>
                <?php for($i=18;$i<60;$i++) { ?>
                <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                <?php } ?>
            </select>
            <script>document.pform.p_age_min.value="<?php echo $perference->p_age_min;?>"</script>
            
          </span>
          </div>
          <div class="col-md-1" style="padding: 0px;text-align: center;padding-top: 13px;">
              <span>To</span>
          </div>
          <div class="col-md-5">
          <span class="text-input">    
            <select class="form-control" name="p_age_max" id="p_age_max"> 
                <option value="">Select</option>
                <?php for($i=18;$i<60;$i++) { ?>
                <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                <?php } ?>
            </select>
              <script>document.pform.p_age_max.value="<?php echo $perference->p_age_max;?>"</script>
          </span>
          </div>
          </div>
        </div>
        <div class="col-lg-6">
         <label> Maritial Status / திருமண நிலை  </label>
          <span class="text-input">
              <select class="js-states form-control" name="p_marital_status" id="p_marital_status" >
                  <option value="">Select</option>
                 <option value="Any">Any</option>
                 <?php $maritalstatus = $this->db->get('marital_status')->result_array();
                 foreach($maritalstatus as $mar) { ?>
                 <option value="<?php echo $mar['marital_status'];?>"><?php echo $mar['marital_status'];?></option>
                 <?php } ?>
             </select>
              <script>document.pform.p_marital_status.value="<?php echo $perference->p_marital_status;?>"</script>
          </span>
        </div>
        
        <div class="col-lg-6" hidden>
         <label> Education / கல்வி  தகுதி</label>
          <span class="text-input">
          <select class="form-control" name="p_education" id="p_education" >
              <option value="">Select</option>
        <option value="Any">Any</option>
	    <?php 
      $education=$this->db->get('education')->result_array();
	     foreach ($education as $row) {
	    ?>
	    <option value="<?php echo $row['education'];?>"><?php echo $row['education'];?></option>
	    <?php } ?>
       </select>
        <script>document.pform.p_education.value="<?php echo $perference->p_education;?>"</script>
          </span>
        </div> 
        
        <?php $occupation=$this->db->get('occupation')->result_array();?>            
        <div class="col-lg-6" hidden>
         <label> Occupation / தொழில்  </label>
          <span class="text-input">
              <select class="form-control" name="p_occupation" id="p_occupation" >
                <option value="">Select</option>
                <option value="Any">Any</option>					
	            <?php foreach ($occupation as $row) { ?>
	                <option value="<?php echo $row['occupation'];?>"><?php echo $row['occupation'];?></option>
	            <?php } ?>
              </select>
               <script>document.pform.p_occupation.value="<?php echo $perference->p_occupation;?>"</script>
          </span>
        </div>
     
             <div class="col-lg-6" hidden style="margin-top: 10px;">
        <div class="row">
            <div class="col-md-12">
              <label> Monthly Income /  மாத வருமானம் </</label> 
            </div>
            
          
           <div class="col-md-5">
          <span class="text-input">
              <?php $currency_value=$this->db->get('currency_value')->result_array();?>
	   <select name="p_income" id="p_income">
	       <option value="">Select</option>
        <option value="Any">Any</option>												
	    <?php 
	     foreach ($currency_value as $row) {
	    ?>
	    <option value="<?php echo $row['currency_value'];?>"><?php echo $row['currency_value'];?></option>
	    <?php } ?>
       </select>
         <script>document.pform.p_income.value="<?php echo $perference->p_income;?>"</script>
          </span>
          </div>
          </div>
        </div>
        
        
      <div class="col-md-6" style="margin-top: 10px;" hidden>
           <label> Caste / இனம்</label>
          <span class="text-input select-text">
           <select name="partner_caste" id="partner_caste" >
               <option value="">Select</option>
            <option value="Any">Any</option>
            <?php $caste = $this->db->where('status',1)->get('caste')->result_array(); 
            foreach($caste as $cas) { ?>
            <option value="<?php echo $cas['id'];?>"><?php echo $cas['caste'];?></option>
            <?php } ?>
           </select>
           <script>document.pform.partner_caste.value="<?php echo $perference->partner_caste;?>"</script>
          </span>
        </div>
        
        <div class="col-md-6">
           <label> Subcaste / குலம்</label>
          <span class="text-input select-text">
           <select name="p_subcaste" id="p_subcaste">
               <option value="">Select</option>
            <option value="Any">Any</option>
             <?php $scaste = $this->db->where('status',1)->get('subcaste')->result_array(); 
            foreach($scaste as $scas) { ?>
            <option value="<?php echo $scas['id'];?>"><?php echo $scas['subcaste'];?></option>
            <?php } ?>
           </select>
            <script>document.pform.p_subcaste.value="<?php echo $perference->p_subcaste;?>"</script>
          </span>
        </div>
      
     <div class="col-lg-6">
        <label>Raasi / ராசி</label>
          <span class="text-input select-text">
           <?php $raasi=$this->db->where('status',1)->get('raasi')->result_array();?>
                 <select class="form-control" name="p_raasi" id="p_raasi" >
                     <option value="">Select</option>
                 <option value="Any">Any</option>												
					<?php 
					foreach ($raasi as $row) {
					?>
					<option value="<?php echo $row['id'];?>"><?php echo $row['name'];?></option>
					<?php } ?>  
                 </select>
                   <script>document.pform.p_raasi.value="<?php echo $perference->p_raasi;?>"</script>
          </span>
        </div>
        
        <div class="col-lg-6" style="margin-top: 10px;">
        <label>Star / நட்சத்திரம்</label>
          <span class="text-input select-text">
           <?php $star=$this->db->where('status',1)->get('star')->result_array();?>
                 <select class="form-control" name="p_star" id="p_star" >
                     <option value="">Select</option>
                 <option value="Any">Any</option>												
					<?php 
					foreach ($star as $row) {
					?>
					<option value="<?php echo $row['id'];?>"><?php echo $row['name'];?></option>
					<?php } ?>  
                 </select>
                  <script>document.pform.p_star.value="<?php echo $perference->p_star;?>"</script>
                 
          </span>
        </div>
    
    <!--<div class="col-lg-6">-->
    <!--    <label>Dhosam /  தோஷம்</label>-->
    <!--      <span class="text-input select-text">-->
    <!--       <select class="form-control" name="partner_dhosam" id="partner_dhosam">-->
    <!--             <option>No</option>-->
    <!--             <option>Yes</option>    -->
    <!--        </select>-->
    <!--      </span>-->
    <!--    </div>-->
        
        
        <div class="col-lg-6" style="margin-top: 10px;">
        <label>Dhosam Type/  தோஷம்</label>
          <span class="text-input select-text">
           <select class="form-control" name="p_dhosam" id="p_dhosam" >
               <option value="">Select</option>
                  <option value="Any">Any</option>
               <?php $dhosam = $this->db->where('status',1)->get('dosham')->result_array();
               foreach($dhosam as $r) {
               ?>
                 <option value="<?php echo $r['id'];?>"><?php echo $r['dosham'];?></option>
                 <?php } ?>
            </select>
              <script>document.pform.p_dhosam.value="<?php echo $perference->p_dhosam;?>"</script>
          </span>
        </div>
        
 
      
    
         
     </div>
        </div><br>
        <div class="row" style="text-align: end;">
            <div class="col-md-6">
                 <button type="submit" class="btn btn-success"/>Update</button>
            </div>
             
        </div><br>
      
        </form>
    </fieldset>       
   <!-- row -->

   
   

   
   
   </div>
 
 <!--team-member-section end-->
            </div>
            
        </div>
    </div>    
</section>    