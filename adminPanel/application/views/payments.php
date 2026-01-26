<!doctype html>
<html class="fixed">
<head>
</head>
<body>
<?php 
foreach ($payment as $k)
	?>
	<section class="body">		
		<?php $this->load->view('includes/header');?>
		<section role="main" class="content-body">
			<header class="page-header">
				<h2>Payment</h2>
			</header>
			
			<div class="panel">
				<div class="row">
					<div class="col-md-6">
						<div class="panel-heading panel-dark" style="background-color:#34495e;border-color:#34495e;">
							<h3 class="panel-title">Paypal Settings</h3>
						</div>
						<div class="panel-body">
						<form method="POST" action="<?php echo base_url();?>payment/update_paypal">
								<div class="form-group">
									<lable class="col-md-3 control-lable" for="paypal"> Activation</lable>
									<div class="col-md-9">
										<input type="checkbox" id="paypal" name="paypal_activation" <?php if( $k->paypal_activation==1){ ?> checked="checked"<?php } ?> value="1">
									</div>
								</div>

								<div class="form-group">
									<lable class="col-md-3 control-lable" for="paypal"> Paypal Email</lable>
									<div class="col-md-9">
										<input type="email" id="paypal" name="paypal_email" class="form-control" value="<?php echo $k->paypal_email; ?>" required>
									</div>
								</div>

								<div class="form-group">
									<lable class="col-md-3 control-lable" for="paypal">Account Type</lable>
									<div class="col-md-9">
										<select class="form-control" name="paypal_account_type">
										<option value="Sandbox"<?php if( $k->paypal_account_type=='Sandbox'){?> selected <?php } ?>>Sandbox</option>
											<option value="Original" <?php if( $k->paypal_account_type=='Original'){?> selected <?php } ?>>Original</option>
										</select>
									</div>
								</div>

								<div class="form-group">
									<div class="col-md-8">
										<input type="submit" class="btn btn-primary pull-right" value="save">
									</div>
								</div>
							</form>
						</div>
					</div>

					<div class="col-md-6">
						<div class="panel-heading panel-dark" style="background-color:#34495e;border-color:#34495e;">
							<h3 class="panel-title">Stripe Settings</h3>
						</div>
						<div class="panel-body">
							<form method="POST" action="<?php echo base_url();?>payment/update_stripe">
								<div class="form-group">
									<lable class="col-md-3 control-lable" for="paypal"> Activation</lable>
									<div class="col-md-9">
										<input type="checkbox" id="paypal" name="stripe_activation" <?php if( $k->stripe_activation==1){ ?> checked="checked"<?php } ?> value="1">
									</div>
								</div>

								<div class="form-group">
									<lable class="col-md-3 control-lable" for="paypal">Secret Key</lable>
									<div class="col-md-9">
										<input type="text" id="paypal" name="stripe_secret_key" class="form-control" value="<?php echo $k->stripe_secret_key; ?>" required>
									</div>
								</div>

								<div class="form-group">
									<lable class="col-md-3 control-lable" for="paypal">Publishable Key</lable>
									<div class="col-md-9">
										<input type="text" id="paypal" name="stripe_publishable_key"  value="<?php echo $k->stripe_publishable_key; ?>" class="form-control" required>
									</div>
								</div>

								<div class="form-group">
									<div class="col-md-8">
										<input type="submit" class="btn btn-primary pull-right" value="save">
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>

			<div class="panel">
				<div class="row">
					<div class="col-md-6">
						<div class="panel-heading panel-dark" style="background-color:#34495e;border-color:#34495e;">
							<h3 class="panel-title">PayUmoney Settings</h3>
						</div>
						<div class="panel-body">
							<form method="POST" action="<?php echo base_url();?>payment/update_payumoney">
								<div class="form-group">
									<lable class="col-md-3 control-lable" for="paypal"> Activation</lable>
									<div class="col-md-9 ">
										<input type="checkbox" id="paypal" name="payumoney_activation" <?php if( $k->payumoney_activation==1){ ?> checked="checked"<?php } ?> value="1">
									</div>
								</div>

								<div class="form-group">
									<lable class="col-md-3 control-lable" for="paypal">Merchant Key</lable>
									<div class="col-md-9">
										<input type="text" id="paypal" name="payumoney_merchant_key" value="<?php echo $k->payumoney_merchant_key; ?>" class="form-control" required>
									</div>
								</div>
								<div class="form-group">
									<lable class="col-md-3 control-lable" for="paypal">Merchant SALT</lable>
									<div class="col-md-9">
										<input type="text" id="paypal" name="payumoney_merchant_salt" class="form-control" value="<?php echo $k->payumoney_merchant_salt; ?>" required>
									</div>
								</div>

								<div class="form-group">
									<lable class="col-md-3 control-lable" for="paypal"> Account Type</lable>
									<div class="col-md-9">
										<select class="form-control" name="payumoney_account_type">
											<option value="Sandbox"<?php if( $k->payumoney_account_type=='Sandbox'){?> selected <?php } ?>>Sandbox</option>
											<option value="Original" <?php if( $k->payumoney_account_type=='Original'){?> selected <?php } ?>>Original</option>
										</select>
									</div>
								</div>

								<div class="form-group">
									<div class="col-md-8">
										<input type="submit" class="btn btn-primary pull-right" value="save">
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</section>
	</section>
</body>
</html>
<script type="text/javascript">
	$(document).ready(function(){
		$( "#config" ).addClass( "nav-expanded" );
        $('.payment').addClass("nav-active");
	});
</script>