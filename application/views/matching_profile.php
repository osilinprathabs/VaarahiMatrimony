<?php foreach($result as $r) { 

$name = $r['name'];
$age  = $r['age'];
$gender  = $r['gender'];
 @$user_img = $this->db->select('image_name')->where('userid',$r['id'])->where('status',1)->get('profile_images')->row()->image_name;
}
?>



<section class="profile-back" style="background-image: url('assets/images/logo/premium-services-bg.jpg');">
    <div class="container">
        <div class="row">
            
 <?php $this->load->view('member_sidebar'); ?>
            
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-6">
                        <div class="media">
                         <h3>0</h3>
                         <div class="media-body">
                           <h5 class="mt-0">Views</h5>
                           <p>Visited your profile</p>
                         </div>
                         <li><i class="fa fa-long-arrow-right"></i></li>
                       </div>
                    </div>
                    <div class="col-md-6">
                        <div class="media" style="background: linear-gradient(135deg, #68025a 0%,#a90771 50%,#d70b81 100%) !important">
                         <h3>0</h3>
                         <div class="media-body">
                           <h5 class="mt-0">Accepts</h5>
                           <p>Interested by you</p>
                         </div>
                         <li><i class="fa fa-long-arrow-right"></i></li>
                       </div>
                    </div>
                </div>
                <h2 class="all">All Profiles</h2>
                <?php if($matching) {
                foreach($matching as $row) {
                    $work_city = $this->db->where('id',$row['work_city'])->get('city')->row()->city;
                    $raasi = $this->db->where('id',$row['raasi'])->get('raasi')->row()->name;
			        $star = $this->db->where('id',$row['star'])->get('star')->row()->name;
			        $dosham = $this->db->where('id',$row['dhosam_type'])->get('dosham')->row()->dosham;
			        $country = $this->db->where('countryid',$row['country'])->get('country')->row()->country;
			        @$profile_images = $this->db->select('image_name')->where('userid',$row['id'])->where('status',1)->get('profile_images')->row()->image_name; 
                ?>
                <div class="card-box">
                <div class="row">
                    
                    <div class="col-md-4">
                        
                        
                        
                        <?php if(!empty($profile_images)) {
						    ?>
						    <img src="https://srisubamangalyammatrimony.com/uploads/<?php echo $profile_images; ?>" class="img-fluid">
                            <?php } else { ?>
                            <img src="https://srisubamangalyammatrimony.com/adminPanel/assets/images/not-approved.png" class="img-fluid">
                            <?php } ?>
                    </div>
                    <div class="col-md-8">
                        <div class="card-block">
                            <h2><?php echo $row['name'];?><span class="profile-id"><?php echo $row['userid'];?></span></h2>
                            <div class="profile-status"><img src="https://www.devangakulamatrimony.com/themes/custom/devanga_kula_matrimony/assets/images/verified.png" class="" alt="Verified" title="Verified"></div>
                            <div class="row">
                                <div class="col-md-4">
                                    <li><i class="fa fa-user"></i> <?php echo date('d-m-Y',strtotime($row['date_of_birth']));?> <span>(<?php echo $row['age'];?> years)</span></li>
                                </div>
                                <div class="col-md-4">
                                    <li><i class="fa fa-hand-pointer-o"></i>  <?php echo $row['maritalstatus'];?></li>
                                </div>
                                <div class="col-md-4">
                                    <li><i class="fa fa-graduation-cap"></i> <?php echo $row['education'];?></li>
                                </div>
                                <div class="col-md-4">
                                    <li><i class="fa fa-user-secret"></i> <?php echo $row['occupation'];?></li>
                                </div>
                                <div class="col-md-4">
                                    <li><i class="fa fa-map-marker"></i> <?php echo $work_city;?></li>
                                </div>
                                <div class="col-md-4">
                                    <li><i class="fa fa-telegram"></i> <?php echo $raasi;?></li>
                                </div>
                                <div class="col-md-4">
                                    <li><i class="fa fa-star"></i> <?php echo $star;?></li>
                                </div>
                                <div class="col-md-4">
                                    <li><i class="fa fa-star"></i> <?php echo $dosham;?></li>
                                </div>
                                <div class="col-md-4">
                                    <li><i class="fa fa-star"></i> <?php echo $country;?></li>
                                </div>
                                <div class="col-md-12">
                                <hr style="border-top: 1px dotted rgba(0,0,0,.1);">
                                </div>
                                <div class="col-md-4">
                                    <li style="font-weight: 600;color: #222;
                                     font-size: 17px;position: relative;top: 6px;"><i class="fa fa-heart"></i> Shortlist</li>
                                </div>
                                <div class="col-md-4">
                                    <li style="font-weight: 600;color: #222;
                                     font-size: 17px;position: relative;top: 6px;"><i class="fa fa-handshake-o"></i> Send Interest</li>
                                </div>
                                <div class="col-md-4">
                                     <div class='text-center'>
                                        <a href="#" style="color:#fff;" class="btn btn-viewprofile">View Profile</a> 
                                     </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
                <?php } } ?>
                
                
                
                <!--<div class="card-box">-->
                <!--<div class="row">-->
                <!--    <div class="col-md-4">-->
                <!--        <img src="<?php echo base_url()?>/assets/images/profile/gents2.jpg" class="img-fluid">-->
                <!--    </div>-->
                <!--    <div class="col-md-8">-->
                <!--        <div class="card-block">-->
                <!--            <h2>Sindhuja.<span class="profile-id">BDKM68798</span></h2>-->
                <!--            <div class="profile-status"><img src="https://www.devangakulamatrimony.com/themes/custom/devanga_kula_matrimony/assets/images/verified.png" class="" alt="Verified" title="Verified"></div>-->
                <!--            <div class="row">-->
                <!--                <div class="col-md-4">-->
                <!--                    <li><i class="fa fa-user"></i> 19-09-1997 <span>(23 years)</span></li>-->
                <!--                </div>-->
                <!--                <div class="col-md-4">-->
                <!--                    <li><i class="fa fa-hand-pointer-o"></i>  Never-Married</li>-->
                <!--                </div>-->
                <!--                <div class="col-md-4">-->
                <!--                    <li><i class="fa fa-graduation-cap"></i> B.E</li>-->
                <!--                </div>-->
                <!--                <div class="col-md-4">-->
                <!--                    <li><i class="fa fa-user-secret"></i> Manager</li>-->
                <!--                </div>-->
                <!--                <div class="col-md-4">-->
                <!--                    <li><i class="fa fa-map-marker"></i> Balithar</li>-->
                <!--                </div>-->
                <!--                <div class="col-md-4">-->
                <!--                    <li><i class="fa fa-telegram"></i> Meenam (Pisces)</li>-->
                <!--                </div>-->
                <!--                <div class="col-md-4">-->
                <!--                    <li><i class="fa fa-star"></i> Revathi</li>-->
                <!--                </div>-->
                <!--                <div class="col-md-4">-->
                <!--                    <li><i class="fa fa-star"></i> Rahu Kethu</li>-->
                <!--                </div>-->
                <!--                <div class="col-md-4">-->
                <!--                    <li><i class="fa fa-star"></i> India</li>-->
                <!--                </div>-->
                <!--                <div class="col-md-12">-->
                <!--                <hr style="border-top: 1px dotted rgba(0,0,0,.1);">-->
                <!--                </div>-->
                <!--                <div class="col-md-4">-->
                <!--                    <li style="font-weight: 600;color: #222;-->
                <!--                     font-size: 17px;position: relative;top: 6px;"><i class="fa fa-heart"></i> Shortlist</li>-->
                <!--                </div>-->
                <!--                <div class="col-md-4">-->
                <!--                    <li style="font-weight: 600;color: #222;-->
                <!--                     font-size: 17px;position: relative;top: 6px;"><i class="fa fa-handshake-o"></i> Send Interest</li>-->
                <!--                </div>-->
                <!--                <div class="col-md-4">-->
                <!--                     <div class='text-center'>-->
                <!--                        <a href="#" style="color:#fff;" class="btn btn-viewprofile">View Profile</a> -->
                <!--                     </div>-->
                <!--                </div>-->
                <!--            </div>-->
                <!--        </div>-->
                <!--    </div>-->
                <!--</div>-->
                <!--</div>-->
                
                
            </div>
        </div>
    </div>
</section>