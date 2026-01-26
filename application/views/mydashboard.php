<?php error_reporting(0);?>


<style>
.profile-box li a:hover
{
    color:#2a981b;
}
.featured-imagebox, .featured-imagebox .featured-thumbnail {
    position: relative;
    overflow: hidden;
    border-radius: 5px 5px 0px 0px;
}
.featured-content p
{
    margin-bottom:0px;
}
.ttm-box-view-overlay, .ttm-box-view-content-inner {
    position: relative;
    overflow: hidden;
    height: auto;
}
.featured-imagebox-team.style1 .featured-title h5 {
    font-size: 18px;
    line-height: 24px;
    margin-bottom: 0;
    padding-right: 2px;
    font-weight: 400;
}
.featured-imagebox .featured-thumbnail img {
    width: 100%;
    transform: scale(1.01);
    transition: all 700ms ease;
    height: 200px;
}
.mydashboard-list
{
    padding-top:50px;
    padding-bottom:50px;
}
.featured-imagebox-team.style1 .featured-content {
    position: relative;
    text-align: left;
    padding: 6px 13px 10px;
    background-color: #fff;
    -webkit-transition: all .35s;
    transition: all .35s;
}
.section-title {
    position: relative;
    margin-bottom: 7px;
}
.favourite-search h4
{
    font-weight: 600;
    text-transform: capitalize;
    font-size: 25px;
    line-height: 27px;
    margin-bottom: 19px;
    position: relative;
    margin-top: 10px;
    color: #ac0772;
}
.section-title h2.title {
    font-weight: 500;
    text-transform: capitalize;
    font-size: 22px;
    line-height: 27px;
    margin-bottom: 8px;
    position: relative;
    margin-top: 8px;
    color: #fff;
    font-family: 'Nunito Sans', sans-serif;
}
.section-title.style2 .title-header:after {
    left: auto;
    content: "";
    right: 55px;
    height: 100%;
    position: absolute;
    top: 2%;
    width: 0px;
    background-color: #e1e8ed;
}
.slick_slider.slick-arrows-style1 .slick-prev, .slick_slider.slick-arrows-style1 .slick-next {
    top: -20px;
    padding: 0;
    margin: 0 3px;
    z-index: 1;
    background: transparent;
    width: 37px;
    height: 37px;
    border: 1px solid #d5dae2;
    text-align: center;
    border-radius: 3px;
    box-shadow: none;
}
.slick_slider.slick-arrows-style1 .slick-prev, .slick_slider.slick-arrows-style1 .slick-next {
    top: -20px;
    padding: 0;
    margin: 0 3px;
    z-index: 1;
    background: transparent;
    width: 37px;
    height: 37px;
    border: 1px solid #d5dae2;
    text-align: center;
    border-radius: 3px;
    box-shadow: none;
    color: #fff;
}
.carousel-back {
    background-color: #fff;
    border-bottom-left-radius: 10px;
    border-bottom-right-radius: 10px;
    margin-bottom: 20px;
    padding: 0px 20px;
    margin-top: -7px;
}
.slick-initialized .slick-slide {
    display: block;
    width: 220px !important;
}
.list-item {
    background: linear-gradient(135deg, #e00c84 0%,#a90771 50%,#5d0156 100%) !important;
    padding: 0px 10px 13px;
    border-radius: 5px;
    border: 0px solid #be0978;
    margin-bottom: 5px;
}
.list-item h5 {
    float: right;
    position: absolute;
    color: #fff;
    padding: 7px;
    right: 15px;
    margin: 0px;
    border-radius: 2px;
    cursor: pointer;
    font-size: 14px;
    line-height: 17px;
    letter-spacing: 1px;
}
.list-item i {
    padding-right: 5px;
}
.list-item img {
    width: 75px;
    margin-top: 24px;
    margin-bottom: 7px;
}
.list-item h4 {
    font-size: 14px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #fff;
    line-height: 23px;
    margin-bottom: 0px;
    margin-top:0px;
}
.list-item p {
    font-size: 13px;
    color: #fff;
    font-weight: 600;
    margin-bottom: 5px;
}
.favourite-search
{
    background: #fff;
    padding: 15px 20px;
    border-radius: 10px;
}
.section-title.style2 .title-header {
    width: 100%;
    text-align: left;
    padding-right: 80px;
    position: relative;
    padding-bottom: 0;
}
.head-back
{
    background: linear-gradient(135deg, #ab0772 0%,#a90771 50%,#5d0156 100%);
    border-top-left-radius: 5px;
    border-top-right-radius: 5px;
}
</style>

<section class="mydashboard-list" style="background-image: url('assets/images/logo/premium-services-bg.jpg');">
    <div class="container">
        <div class="row">
            
            <?php $this->load->view('member_sidebar'); ?>
            
            <div class="col-md-9">
                 <!--team-member-section-->
        <div style="background: #fff;border-top-left-radius: 10px;border-top-right-radius: 10px;">
    <div class="col-lg-12 col-md-12 head-back" hidden>
     <!--section-title-->
     <div class="section-title style2">
      <div class="title-header">
       <h2 class="title">Premium Profiles</h2>
      </div>

     </div><!--section-title end-->
    </div>
   </div><!-- row end -->         
                 
   <!-- row -->
   <div class="carousel-back" hidden>
   <div class="row slick_slider slick-arrows-style1" data-slick='{"slidesToShow": 3, "slidesToScroll": 3, "arrows":true, "autoplay":false, "infinite":true, "responsive": [{"breakpoint":1100,"settings":{"slidesToShow": 3}} , {"breakpoint":777,"settings":{"slidesToShow": 2}}, {"breakpoint":575,"settings":{"slidesToShow": 1}}]}'>
       
    <?php if($premium_match) {?>
              <?php
        foreach($premium_match as $row) {
                    @$work_city = $this->db->where('id',$row['work_city'])->get('city')->row()->city;
                    @$raasi = $this->db->where('id',$row['raasi'])->get('raasi')->row()->name;
			        @$star = $this->db->where('id',$row['star'])->get('star')->row()->name;
			        @$dosham = $this->db->where('id',$row['dhosam_type'])->get('dosham')->row()->dosham;
			        @$country = $this->db->where('countryid',$row['country'])->get('country')->row()->country;
			        @$profile_images = $this->db->select('image_name')->where('userid',$row['id'])->where('status',1)->get('profile_images')->row()->image_name; 
                ?> 
    <div class="col-lg-3">
     <!--featured-imagebox-team-->
     <div class="featured-imagebox featured-imagebox-team style1 box-shadow">
      <div class="ttm-box-view-overlay">
       <!--featured-thumbnail-->
       <div class="featured-thumbnail">
        <?php if(!empty($profile_images)) { ?>
	    <a href="<?php echo base_url();?>Viewprofile/profile_view/<?php echo base64_encode($row['id']); ?>"><img src="<?php echo base_url();?>/uploads/<?php echo $profile_images; ?>" class="img-fluid"></a>
        <?php } else { ?>
        <a href="<?php echo base_url();?>Viewprofile/profile_view/<?php echo base64_encode($row['id']); ?>"><img class="img-fluid" src="<?php echo base_url();?>assets/images/profile/ladies1.jpeg" alt="image"></a>
        <?php } ?>
       </div><!--featured-thumbnail end-->
      </div>
      <div class="featured-content box-shadow">
       <p class="category"><?php echo $row['mid'];?></p>
       <div class="featured-title">
        <h6 style="font-size: 14px;"><a href="#"><?php echo $row['name'];?></a></h6>
       </div>
       <p style="color: #499d0b;">Age :<?php echo $row['age'];?></p>
       <a href="#" style="color: #ac0772;"> Send Interest <i class="fa fa-heart-o"></i></a>
      </div>
     </div><!--featured-imagebox-team end-->
    </div>
    
     <?php $lastid=$row['id']; }?>
    <?php } ?>
    
   
   
 
   </div><!--row end-->
   
   <div class="col-md-12 text-center" style="padding-bottom: 11px;padding-top: 10px;">
    <a href="<?php echo base_url()?>mydashboard/readmore/<?php echo base64_encode($lastid)?>" style="color:#cb0a7d;">Read More<i class="fa fa-angle-double-right"></i></a>
   </div>
   </div>
   
   
   
   <div style="background: #fff;border-top-left-radius: 10px;border-top-right-radius: 10px;">
    <div class="col-lg-12 col-md-12 head-back">
     <!--section-title-->
     <div class="section-title style2">
      <div class="title-header">
       <h2 class="title">New Matches</h2>
      </div>

     </div><!--section-title end-->
    </div>
   </div><!-- row end -->         
                 
   <!-- row -->
   <div class="carousel-back" style=>
       
   <!--<div class="row slick_slider slick-arrows-style1" data-slick='{"slidesToShow": 3, "slidesToScroll": 3, "arrows":true, "autoplay":false, "infinite":true, "responsive": [{"breakpoint":1100,"settings":{"slidesToShow": 3}} , {"breakpoint":777,"settings":{"slidesToShow": 2}}, {"breakpoint":575,"settings":{"slidesToShow": 1}}]}'>-->

     <div class="row">
         
        <?php  if($new_match) {
           
                foreach($new_match as $rows) {
                    @$work_city = $this->db->where('id',$rows['work_city'])->get('city')->row()->city;
                    @$raasi = $this->db->where('id',$rows['raasi'])->get('raasi')->row()->name;
			        @$star = $this->db->where('id',$rows['star'])->get('star')->row()->name;
			        @$dosham = $this->db->where('id',$rows['dhosam_type'])->get('dosham')->row()->dosham;
			        @$country = $this->db->where('countryid',$rows['country'])->get('country')->row()->country;
			        @$profile_images = $this->db->select('image_name')->where('userid',$rows['id'])->where('status',1)->get('profile_images')->row()->image_name; 
                ?>

    <div class="col-lg-4">
        
       
                
     <!--featured-imagebox-team-->
     <div class="featured-imagebox featured-imagebox-team style1 box-shadow">
      <div class="ttm-box-view-overlay">
       <!--featured-thumbnail-->
       <div class="featured-thumbnail">
        <?php if(!empty($profile_images)) { ?>
        <a href="<?php echo base_url();?>Viewprofile/profile_view/<?php echo base64_encode($rows['id']); ?>">
	    <img src="<?php echo base_url();?>/uploads/<?php echo $profile_images; ?>" class="img-fluid"></a>
        <?php } else { ?>
        <img class="img-fluid" src="<?php echo base_url();?>assets/images/profile/ladies1.jpeg" alt="image">
        <?php } ?>
       </div><!--featured-thumbnail end-->
      </div>
      <div class="featured-content box-shadow">
          <div class="row">
              <div class="col-md-6">
                  <p class="category"><a href="<?php echo base_url();?>Viewprofile/profile_view/<?php echo base64_encode($rows['id']); ?>">MID <?php echo $rows['mid'];?></a> </p>
              </div>
              <div class="col-md-6">
                   <p style="color: #499d0b;float:right;">Age : <?php echo $rows['age'];?></p>
              </div>
          </div>
       
       <div class="featured-title">
        <h5><a href="<?php echo base_url();?>Viewprofile/profile_view/<?php echo base64_encode($rows['id']); ?>"><?php echo $rows['name'];?></a></h5>
       </div>
        <?php 
         @$caste = $this->db->where('id',$rows['caste'])->get('caste')->row()->caste;
                     @$subcaste = $this->db->where('id',$rows['subcaste'])->get('subcaste')->row()->subcaste;
                      @$raasi = $this->db->where('id',$rows['raasi'])->get('raasi')->row()->name;
                      @$star = $this->db->where('id',$rows['star'])->get('star')->row()->name;
                       @$dosham = $this->db->where('id',$rows['dhosam_type'])->get('dosham')->row()->dosham;
                      ?>
       
        <p>Marital Status : <?php echo $rows['maritalstatus'];?></p>
         <p>Caste : <?php echo $caste;?></p>
          <p>Rasi : <?php echo $raasi;?></p>
           <p>Star : <?php echo $star;?></p>
            <p>Dosham Type : <?php echo $dosham;?></p>
         
       <a href="#" style="color: #ac0772;"> Send Interest <i class="fa fa-heart-o"></i></a>
      </div>
      
       
  
   
     </div><!--featured-imagebox-team end-->
    </div>
    
     <?php $lastids=$rows['id'];} } ?>
    </div>
    
   <!--</div><!--row end--> 
  
   <div class="col-md-12 text-center" style="padding-bottom: 11px;padding-top: 10px;">
       <a href="<?php echo base_url()?>mydashboard/readmore_matches/<?php echo base64_encode($lastids)?>" style="color:#cb0a7d;">View All <i class="fa fa-angle-double-right"></i></a>
   </div>
   </div>
   
   
  
   
   
   </div>
 
 <!--team-member-section end-->
            </div>
            
        </div>
    </div>    
</section>    
