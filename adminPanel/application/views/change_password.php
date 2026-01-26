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
						<h2>Change Profile</h2>										
					</header>
					<!-- start: page -->
						<section class="panel">
						    <?php $msg = $this->session->flashdata('alert'); if((isset($msg)) && (!empty($msg))) { ?>
<div class="alert btn-primary alert-micro btn-rounded pastel light dark" >
<a href="#" class="close" data-dismiss="alert">&times;</a>
<?php print_r($msg); ?>
</div>
<?php } ?>

<?php $msg = $this->session->flashdata('alert1'); if((isset($msg)) && (!empty($msg))) { ?>
<div class="alert alert-micro btn-rounded alert-danger">
<a href="#" class="close" data-dismiss="alert">&times;</a>
<?php print_r($msg); ?>
</div>
<?php } ?>
							<header class="panel-heading">
								
							</header>
							<div class="panel-body ">
							      <form  method="post" action="<?php echo base_url()?>login/updatepass" class="form-horizontal">
            <div class="modal-body form">
                    <input type="hidden" value="52" name="id"/> 
                    <div class="form-body">
                         <div class="row">
                            <?php $users=$this->db->where('admin_id',52)->get('admin')->row();?>
                            <div class="col-md-4">
                                <label>Username</label>
                                <input name="username" required id="username"   placeholder="username" value="<?php echo $users->user_id	?>" class="form-control" type="text">
                                <span class="help-block"></span>
                                <div class="valid"></div>
                            </div>
                            <div class="col-md-4">
                                <label>Password</label>
                                <input name="password" required id="password"   placeholder="password" value="<?php echo $users->password;?>" class="form-control" type="text">
                                <span class="help-block"></span>
                                <div class="valid"></div>
                            </div>
                        </div>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="submit" id="btnSave" class="btn btn-primary">Save</button>
            </div>
             </form>
							</div>
						</section><!-- end: page -->
				</section>
			</div>
		</section>

<script type="text/javascript">
	$(document).ready(function(){
	
        $('.changepass').addClass("nav-active");
	});
</script>


	</body>
</html>