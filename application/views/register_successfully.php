<style>
.btn-info {
    color: #fff !important;
    background: linear-gradient( 
135deg
, #e00c84 0%,#a90771 50%,#5d0156 100%);
    border-color: #a50670;
    padding: 10px 20px;
    margin-bottom: 30px;
}    
</style>



 <div class="form-card">
         <div class="row">
            <div class="col-lg-12 text-center" style="margin-bottom:20px;">
                <img src="<?php echo base_url()?>assets/images/bg-image/register-success.png" class="img-fluid" style="width: 500px;margin: 0 auto;text-align: center;">
               <h1 style="font-size: 32px;line-height: 40px;margin-top: 28px;margin-bottom: 0px;color: #c00979;">Your Account Register Successfully</h1>
        </div>
        <?php if($this->session->userdata('temp_userid') != '')
        { ?>
        <div class="col-lg-12" align="center">
            <span>Member ID : <?php echo $this->session->userdata('temp_userid'); ?></span>
        </div>
        <div class="col-lg-12" align="center">
            <span>Email ID : <?php echo $this->session->userdata('temp_email'); ?></span>
        </div>
     <?php   }
        ?>
        <div class="col-lg-12" align="center">
            <button class="btn btn-info"><a href="<?php echo base_url();?>login" style="color:#fff;">Click to Login</a></button>
            
        </div>
 
      </div>
        </div>