<?php foreach($result as $r) { 

$name = $r['name'];
$age  = $r['age'];
$gender  = $r['gender'];
 @$user_img = $this->db->select('image_name')->where('userid',$r['id'])->where('status',1)->get('profile_images')->row()->image_name;
}
?>
<div class="col-md-3">
                <div class="profile-box">
                    <?php if(!empty($user_img)) {
						    ?>
						    <img src="<?php echo base_url();?>uploads/<?php echo $user_img; ?>" class="img-fluid">
                            <?php } else { 
                            
                if($gender == 'female')
                {
                  $image_list = 'female.png';
                }
                else
                {
                  $image_list = 'men.png';
                }
                            ?>
                            
                            <img src="<?php echo base_url();?>/adminPanel/assets/images/<?php echo $image_list?>" class="img-fluid">
                            <?php } ?>
                    
                    <h4><b><?php echo $name; ?></b></h4>
                    <div class="text-center">
                    <a href="#" class="btn btn-freeplan" style="color:#fff;"><?php echo $r['plan']?>&nbsp;PLAN</a>
                    </div>
                    <!--<h6>Upgarde to Premium</h6>-->
                    <li><i class="fa fa-pencil"></i><a href="<?php echo base_url();?>Viewprofile/profile_view/<?php echo base64_encode($r['id']); ?>">Profile</a></li>
                    <li><i class="fa fa-user-circle-o"></i><a href="<?php echo base_url()?>mydashboard/preference">Set Preference</a></li>
                 <li><i class="fa fa-user-circle-o"></i><a href="<?php echo base_url()?>mydashboard/viewContacts">Viewed Contacts</a></li>
                     <p style="font-size: 14px;font-weight: 600;">Your Balance Count&nbsp;<span style="color:red;"><?php echo $total-$count?></span>&nbsp;Out of <span style="color:#001fff;">&nbsp;<?php echo $total?></span></p>
                    <!--<li><i class="fa fa-user-circle-o"></i> Edit Partner Preference</li>-->
                    <!--<li><i class="fa fa-user-o"></i> Featured Profile</li>-->
                </div>
            </div>
