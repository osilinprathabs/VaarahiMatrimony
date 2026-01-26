<?php
/*$profilesgetdata=$this->db->get('login')->result_array();
foreach ($profilesgetdata as $key => $profilesgetdatas) {
  $companyname=$profilesgetdatas['companyname'];
  $companylogo=$profilesgetdatas['companylogo'];
}*/
?>
<!doctype html>
<html class="fixed">
	<head>

		<!-- Basic -->
		<meta charset="UTF-8">

		<meta name="keywords" content="HTML5 Admin Template" />
		<meta name="description" content="Porto Admin - Responsive HTML5 Template">
		<meta name="author" content="okler.net">

		<!-- Mobile Metas -->
		<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />

		<!-- Web Fonts  -->
		<link href="http://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800|Shadows+Into+Light" rel="stylesheet" type="text/css">

		<!-- Vendor CSS -->
		<link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/bootstrap/css/bootstrap.css" />

		<link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/font-awesome/css/font-awesome.css" />
		<link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/magnific-popup/magnific-popup.css" />
		<link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/bootstrap-datepicker/css/datepicker3.css" />

		<!-- Theme CSS -->
		<link rel="stylesheet" href="<?php echo base_url();?>assets/stylesheets/theme.css" />

		<!-- Skin CSS -->
		<link rel="stylesheet" href="<?php echo base_url();?>assets/stylesheets/skins/default.css" />

		<!-- Theme Custom CSS -->
		<link rel="stylesheet" href="<?php echo base_url();?>assets/stylesheets/theme-custom.css">

		<!-- Head Libs -->
		<script src="<?php echo base_url();?>assets/vendor/modernizr/modernizr.js"></script>
		
	<style>
	body .btn-primary
	{
	background-color: #c1097a !important;
    border-color: #c1097a !important; 
	} 
	.a-link
	{
	   color:#ef1717 !important;
	}
	   .body-sign .panel-sign .panel-body
	   {
	    background: #000000;
	    width: 85%;
        margin: 0 auto;
        border-radius: 0px;
	   }
	   .body-sign .panel-sign .panel-body
	   {
	      box-shadow: 0 1px 1px 10px rgba(23, 22, 22, 0.1) !important; 
	   }
	   .body-sign .panel-sign .panel-body
	   {
	       border-top-color: transparent;
	       border-radius: 20px;
	   }
	   .copy
	   {
	           color: #fff;
    background-color: #c1097a;
    padding: 10px;
    width: 55%;
    margin: 0 auto;
    border-radius: 24px;
	   }
	    .body-sign .center-sign .logo img {
    width: 80%;
    text-align: center;
    margin-bottom: 39px;
}
	</style>
		
	</head>
	<title>Matrimony<?php //echo $companyname;?></title>
	<body class="login" style="background-image: url(<?php echo base_url()?>assets/images/login-back.jpg);background-attachment: fixed; background-size: cover; background-repeat: no-repeat;background-position:center;">	
		<!-- start: page -->
		<section class="body-sign">

			<div class="center-sign">
            <div class="logo text-center">
             <img src="<?php echo base_url();?>assets/images/dreammatrimony.png" style="">
            </div>
				<div class="panel panel-sign">							
					<div class="panel-body">
						<form action="<?php echo base_url();?>login/validate" method="post">
						<div class="form-group mb-lg">
								<label style="color:white;"><b>Username</b></label>
								<div class="input-group input-group-icon">
									<input name="username" type="text" class="form-control input-lg" />
									<span class="input-group-addon">
										<span class="icon icon-lg">
											<i class="fa fa-user"></i>
										</span>
									</span>
								</div>
							</div>

							<div class="form-group mb-lg">
								<div class="clearfix">
									<label class="pull-left" style="color:white;"><b>Password</b></label>
									
								</div>
								<div class="input-group input-group-icon">
									<input name="password" type="password" class="form-control input-lg" />
									<span class="input-group-addon">
										<span class="icon icon-lg">
											<i class="fa fa-lock"></i>
										</span>
									</span>
								</div>
							</div>

							<div class="row">
								<div class="col-sm-8">
								<p style="color: #fff">Forget Password ? <span><a href="javascript:" class="a-link" onclick="modal()">Click Here</a></span></p>	
								</div>
								<div class="col-sm-4 text-right">
									<button type="submit" class="btn btn-primary hidden-xs">Sign In</button>
									<button type="submit" class="btn btn-primary btn-block btn-lg visible-xs mt-lg">Sign In</button>
								</div>
							</div>

							
                            
							

							

						</form>
					</div>
				</div>
				

				

				<p class="text-center mt-md mb-md copy" style="color:#fff;">&copy; Copyright <?php echo date('Y');?>. All Rights Reserved.</p>
			</div>
			
			
		</section>
		<!--<div>
                                <img src="../demo/assets/img/tab.png">
                            </div>-->
		<!-- end: page -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Reset your password</h4>
      </div>
      <div class="modal-body">         
          <form id="resetPassword" name="resetPassword" method="post" action="<?php echo base_url();?>login/ForgotPassword" onsubmit ='return validate()'>
         <table class="table table-bordered table-hover table-striped">                                      
                    <tbody>
                    <tr>
                    <td>Enter Email: </td>
                    <td>
                <input type="email" name="forgotemail" id="forgotemail" style="width:250px" required>
                 </td>
                    <td><input type = "submit" value="submit" class="button"></td>
                    </tr>
                   
                    </tbody>               </table></form> 
                                     <div id="fade" class="black_overlay"></div>       
                      
        </div>  
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
    
      </div>
    </div>
  </div>
</div>
		<!-- Vendor -->
		<script src="<?php echo base_url();?>assets/vendor/jquery/jquery.js"></script>
		<script src="<?php echo base_url();?>assets/vendor/jquery-browser-mobile/jquery.browser.mobile.js"></script>
		<script src="<?php echo base_url();?>assets/vendor/bootstrap/js/bootstrap.js"></script>
		<script src="<?php echo base_url();?>assets/vendor/nanoscroller/nanoscroller.js"></script>
		<script src="<?php echo base_url();?>assets/vendor/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
		<script src="<?php echo base_url();?>assets/vendor/magnific-popup/magnific-popup.js"></script>
		<script src="<?php echo base_url();?>assets/vendor/jquery-placeholder/jquery.placeholder.js"></script>
		
		<!-- Theme Base, Components and Settings -->
		<script src="<?php echo base_url();?>assets/javascripts/theme.js"></script>
		
		<!-- Theme Custom -->
		<script src="<?php echo base_url();?>assets/javascripts/theme.custom.js"></script>
		
		<!-- Theme Initialization Files -->
		<script src="<?php echo base_url();?>assets/javascripts/theme.init.js"></script>
<script>
function modal()
{
   $('#myModal').modal('show'); // show bootstrap modal
   //$('.modal-title').text('Create UOM');        
}
</script>
	</body>
</html>
