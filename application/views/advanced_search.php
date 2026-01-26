
<style>
.form-basic
{
    padding:20px;
}
.form-basic h3
{
        font-size: 31px;
    color: #c10979;
    line-height: 30px;
    margin-bottom: 25px;
    margin-top: 15px;
    border-bottom: 1px solid #f2f2f0;
    padding-bottom: 9px;
}
</style>

<!--   Basic Search Code    -->

<section class="viewprofile" style="background-image: url('<?php echo base_url()?>assets/images/logo/premium-services-bg.jpg');">
    <div class="container">
        <div class="row">
           <?php $this->load->view('member_sidebar'); ?>
            <div class="col-md-9">
                <div class="basic_search">
                    <div class="base-heading">
                        <h3>Advanced Search</h3>
                        <p>Fill all form field to go to next step</p>
                    </div>
                    <form method="post" action="<?php echo base_url()?>mydashboard/search">
                        
                    <div class="row form-basic">
                       
                       <div class="col-md-6 form-group">
                        <label> Age </label> 
                         <div class="row">
                             <div class="col-md-6">
                                <span class="text-input select-text">
                                  <select name="min_age" id="min_age">
                                   <option value="">-- Select --</option>
                                    <?php for($i=18;$i<60;$i++) { ?>
                <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                <?php } ?>
                                  </select>
                                </span>
                             </div>
                             <div class="col-md-1">
                                 <span>TO</span>
                             </div>
                             <div class="col-md-5">
                                <span class="text-input select-text">
                                  <select name="max_age" id="max_age">
                                   <option value="">-- Select --</option>
                                     <?php for($is=18;$is<60;$is++) { ?>
                <option value="<?php echo $is; ?>"><?php echo $is; ?></option>
                <?php } ?>
                                  </select>
                                </span> 
                             </div>
                         </div>
                       </div>
                 <div class="col-lg-6" >
        <label>Location</label>
          <span class="text-input select-text">
           <?php $city=$this->db->where('stateid',35)->get('city')->result_array();?>
                 <select class="form-control" name="location" id="location" >
                     <option value="">Select</option>
                   
					<?php 
					foreach ($city as $ro) {
					?>
					<option value="<?php echo $ro['id'];?>"><?php echo $ro['city'];?></option>
					<?php } ?>  
                 </select>
                 
                 
          </span>
        </div>
        <div class="col-lg-6" >
        <label>Star / நட்சத்திரம்</label>
          <span class="text-input select-text">
           <?php $star=$this->db->where('status',1)->get('star')->result_array();?>
                 <select class="form-control" name="star" id="star" >
                     <option value="">Select</option>
                 <option value="Any">Any</option>												
					<?php 
					foreach ($star as $r) {
					?>
					<option value="<?php echo $r['id'];?>"><?php echo $r['name'];?></option>
					<?php } ?>  
                 </select>
                 
                 
          </span>
        </div>
          <div class="col-lg-6" >
        <label>Dhosam Type/  தோஷம்</label>
          <span class="text-input select-text">
           <select class="form-control" name="dhosam" id="dhosam" >
               <option value="">Select</option>
                  <option value="Any">Any</option>
               <?php $dhosam = $this->db->where('status',1)->get('dosham')->result_array();
               foreach($dhosam as $r) {
               ?>
                 <option value="<?php echo $r['id'];?>"><?php echo $r['dosham'];?></option>
                 <?php } ?>
            </select>
              
          </span>
        </div>
        </div>
                     
                    
                    
                     
                     <div class="col-md-12 form-group">
                         <button class="submit ttm-btn ttm-btn-size-md ttm-btn-shape-rounded ttm-btn-style-fill ttm-btn-color-skincolor w-100" type="submit">SEARCH</button>
                      </div>
                     
                    </div>
                    
                    
                      
                  </form>
                </div>
            </div>
            
        </div>
    </div>
</section>

<!-- End  Basic Search Code    -->