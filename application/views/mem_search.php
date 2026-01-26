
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
                        <h3>ID Search</h3>
                        <p>Fill all form field to go to next step</p>
                    </div>
                    <form method="post" action="<?php echo base_url()?>mydashboard/midsearch">
                        
                    <div class="row form-basic">
           
                      <div class="col-lg-6" >
                    <label>Enter MID<label>
                      <span class="text-input select-text">
                       <input class="form-control" name="mid" id="mid" placeholder="Enter MID">
                       
                      </span>
                    </div>
                    </div>      
                     <div class="col-md-12 form-group">
                         <button class="submit ttm-btn ttm-btn-size-md ttm-btn-shape-rounded ttm-btn-style-fill ttm-btn-color-skincolor w-100" type="submit">SEARCH</button>
                      </div>
                     </form>
                    </div>
                    
                    
                      
                  
                </div>
            </div>
            
        </div>
    
</section>

<!-- End  Basic Search Code    -->