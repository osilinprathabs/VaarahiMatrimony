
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
            <div class="col-md-3">
                <div class="profile-box">
                    <img src="<?php echo base_url()?>/assets/images/profile/gents2.jpg" class="img-fluid">
                    <h4><b>Kanagaraj Sundaram</b></h4>
                    <div class="text-center">
                    <a href="#" class="btn btn-freeplan" style="color:#fff;">Free Plan</a>
                    </div>
                    <h6>Upgarde to Premium</h6>
                    <li><i class="fa fa-pencil"></i> Edit Profile</li>
                    <li><i class="fa fa-user-circle-o"></i> Edit Partner Preference</li>
                    <li><i class="fa fa-user-o"></i> Featured Profile</li>
                </div>
            </div>
            
            <div class="col-md-9">
                <div class="basic_search">
                    <div class="base-heading">
                        <h3>Basic Search</h3>
                        <p>Fill all form field to go to next step</p>
                    </div>
                    <form>
                        
                    <div class="row form-basic">
                       
                       <div class="col-md-6 form-group">
                        <label> Age </label> 
                         <div class="row">
                             <div class="col-md-6">
                                <span class="text-input select-text">
                                  <select name="gender" id="gender">
                                   <option value="">-- Select --</option>
                                   <option value="male">18</option>
                                   <option value="female">19</option>
                                  </select>
                                </span>
                             </div>
                             <div class="col-md-1">
                                 <span>TO</span>
                             </div>
                             <div class="col-md-5">
                                <span class="text-input select-text">
                                  <select name="gender" id="gender">
                                   <option value="">-- Select --</option>
                                   <option value="male">30</option>
                                   <option value="female">31</option>
                                  </select>
                                </span> 
                             </div>
                         </div>
                       </div>
        
                         <div class="col-md-6 form-group">
                        <label> Height </label> 
                         <div class="row">
                             <div class="col-md-6">
                                <span class="text-input select-text">
                                  <select name="gender" id="gender">
                                   <option value="">-- Select --</option>
                                   <option value="male">4 Ft - 122 CMS</option>
                                   <option value="female">5 Ft - 122 CMS</option>
                                  </select>
                                </span>
                             </div>
                             <div class="col-md-1">
                                 <span>TO</span>
                             </div>
                             <div class="col-md-5">
                                <span class="text-input select-text">
                                  <select name="gender" id="gender">
                                   <option value="">-- Select --</option>
                                   <option value="male">6 Ft - 122 CMS</option>
                                   <option value="female">7 Ft - 122 CMS</option>
                                  </select>
                                </span> 
                             </div>
                         </div>
                       </div>
                       
                     <div class="col-md-6 form-group">
                        <label> Marital Status </label> 
                        <span class="text-input"><input name="name" type="text" value="" required="required"></span> 
                     </div>   
                     
                     <div class="col-md-6 form-group">
                        <label> Religion </label> 
                        <span class="text-input"><input name="name" type="text" value="" required="required"></span> 
                     </div>  
                     
                     <div class="col-md-6 form-group">
                        <label> Mother Tongue </label> 
                        <span class="text-input"><input name="name" type="text" value="" required="required"></span> 
                     </div>
                     
                     <div class="col-md-6 form-group">
                        <label> Caste </label> 
                        <span class="text-input"><input name="name" type="text" value="" required="required"></span> 
                     </div>
                     
                     <div class="col-md-12">
                     <h3>Location Details</h3>
                     </div>
                     
                     <div class="col-md-6 form-group">
                        <label> Country Living In </label> 
                        <span class="text-input"><input name="name" type="text" value="" required="required"></span> 
                     </div>
                     
                     <div class="col-md-6 form-group">
                        <label> State Living In </label> 
                        <span class="text-input"><input name="name" type="text" value="" required="required"></span> 
                     </div>
                     
                     <div class="col-md-6 form-group">
                        <label> District / City </label> 
                        <span class="text-input"><input name="name" type="text" value="" required="required"></span> 
                     </div>
                     
                     <div class="col-md-6 form-group">
                        <label> Show Profile </label> <br>
                        <div class="form-check form-check-inline">
                          <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1" value="option1">
                          <label class="form-check-label" for="inlineRadio1"> With Photo</label>
                        </div>
                        <div class="form-check form-check-inline">
                          <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2" value="option2">
                          <label class="form-check-label" for="inlineRadio2"> With Horoscope</label>
                        </div>
                        
                        <div class="form-check form-check-inline">
                          <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2" value="option2">
                          <label class="form-check-label" for="inlineRadio2"> Online Right Now</label>
                        </div>
                        
                        <div class="form-check form-check-inline">
                          <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2" value="option2">
                          <label class="form-check-label" for="inlineRadio2"> Premium Members</label>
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