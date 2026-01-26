 <!--footer start-->
 <footer class="footer widget-footer clearfix">
 
  <div class="second-footer">
   <div class="container">
    <div class="row">
     <div class="col-xs-12 col-sm-6 col-md-6 col-lg-4 widget-area">
      <div class="widget widget_text  clearfix">
       <h3 class="widget-title">About Dakshinakamma Matrimony</h3>
       <div class="textwidget widget-text">We’ve delivered fabulous wedding event experiences over the last two decades and are now poised to chart out a whole new growth story. We hosted for reputed company<br><br>
       </div>
       <div class="social-icons circle social-hover">
        <ul class="list-inline">
         <li class="social-facebook">
          <a class="tooltip-top" target="_blank" href="#" data-tooltip="Facebook">
           <i class="fa fa-facebook" aria-hidden="true"></i>
          </a>
         </li>
         <li class="social-twitter">
          <a class="tooltip-top" target="_blank" href="#" data-tooltip="Twitter">
           <i class="fa fa-twitter" aria-hidden="true"></i>
          </a>
         </li>
         <li class="social-flickr">
          <a class=" tooltip-top" target="_blank" href="#" data-tooltip="Flickr">
           <i class="fa fa-flickr" aria-hidden="true"></i>
          </a>
         </li>
         <li class="social-linkedin">
          <a class=" tooltip-top" target="_blank" href="#" data-tooltip="LinkedIn">
           <i class="fa fa-linkedin" aria-hidden="true"></i>
          </a>
         </li>
        </ul>
       </div>
      </div>
     </div>
     <div class="col-xs-12 col-sm-6 col-md-6 col-lg-4 widget-area">
      <div class="widget widget_nav_menu clearfix">
       <h3 class="widget-title">Our Services</h3>
       <ul class="menu-footer-services">
        <li><a href="<?php echo base_url()?>termsandconditions">Terms & Conditions</a></li>
        <li><a href="<?php echo base_url()?>privacy_policy">Privacy Policy</a></li>
        <li><a href="#">FAQ</a></li>
       </ul>
      </div>
     </div>
     <div class="col-xs-12 col-sm-6 col-md-6 col-lg-4 widget-area">
      <div class="widget widget_nav_menu clearfix">
       <h3 class="widget-title">Quick Links</h3>
       <ul class="menu-footer-services">
        <li><a href="<?php echo base_url()?>register">Free Registration</a></li>
        <li><a href="<?php echo base_url()?>login">Login</a></li>
         <li><a href="<?php echo base_url()?>aboutus">About Us</a></li>
        <li><a href="<?php echo base_url()?>contactus">Contact Us</a></li>
       
       </ul>
      </div>
     </div>

    </div>
   </div>
  </div>
  <div class="bottom-footer-text">
   <div class="container">
    <div class="row copyright">
     <div class="col-md-12">
      <div class="text-center">
       <span>Copyright © <?php echo date('Y');?>.&nbsp;All rights reserved by &nbsp;<a href="#" target="_blank">Dakshinakamma Matrimony - </a> Designed By : Digital Cloudies</span>
      </div>
     </div>
    </div>
   </div>
  </div>
 </footer>
 <!--footer end-->

 <!--<a id="quick-cart-pay" class="hidden-md hidden-lg hidden-sm" href="https://play.google.com/store/apps/details?id=com.idream.subamangalyam" class="wow tada animated animated" data-wow-delay="300ms" data-wow-iteration="infinite" data-wow-duration="2s" style="visibility: visible; animation-duration: 2s; animation-delay: 300ms; animation-iteration-count: infinite; animation-name: tada;text-align: center;" target="_blank">-->
 <!-- <img src="<?php echo base_url();?>assets/images/logo/app-and.png" alt="Mobile App">-->
 <!-- <h6>Download App</h6>-->
 <!--</a> -->
 <!--back-to-top start-->
 <a id="totop" href="#top">
  <i class="fa fa-angle-up"></i>
 </a>
 <!--back-to-top end-->

</div><!-- page end -->


<!-- Javascript -->

<script src="<?php echo base_url();?>assets/js/jquery.min.js"></script>
<script src="<?php echo base_url();?>assets/js/tether.min.js"></script>
<script src="<?php echo base_url();?>assets/js/bootstrap.min.js"></script> 
<script src="<?php echo base_url();?>assets/js/jquery.easing.js"></script>    
<script src="<?php echo base_url();?>assets/js/jquery-waypoints.js"></script>    
<script src="<?php echo base_url();?>assets/js/jquery-validate.js"></script> 
<script src="<?php echo base_url();?>assets/js/jquery.prettyPhoto.js"></script>
<script src="<?php echo base_url();?>assets/js/slick.min.js"></script>
<script src="<?php echo base_url();?>assets/js/numinate.min.js"></script>
<script src="<?php echo base_url();?>assets/js/imagesloaded.min.js"></script>
<script src="<?php echo base_url();?>assets/js/jquery-isotope.js"></script>
<script src="<?php echo base_url();?>assets/js/price_range_script.js"></script>
<script src="<?php echo base_url();?>assets/js/main.js"></script>



<!-- Revolution Slider -->

<script src="<?php echo base_url();?>assets/revolution/js/slider.js"></script>

<script src="<?php echo base_url();?>assets/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
<!--<script src="<?php echo base_url();?>assets/js/bootstrap-multiselect.js"></script>-->
<!--<script src="<?php echo base_url();?>assets/multiselect/js/select2.full.min.js"></script>-->
<!--<script src="<?php echo base_url();?>assets/multiselect/js/select2.min.js"></script>-->
<!--<script src="<?php echo base_url();?>assets/multiselect/js/select2.js"></script>-->
<!--<script src="<?php echo base_url();?>assets/multi_select/js/jquery.multi-select.js"></script>-->

<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script>

<!-- SLIDER REVOLUTION 6.0 EXTENSIONS  (Load Extensions only on Local File Systems !  The following part can be removed on Server for On Demand Loading) -->    

<script  src='<?php echo base_url();?>assets/revolution/js/revolution.tools.min.js'></script>
<script  src='<?php echo base_url();?>assets/revolution/js/rs6.min.js'></script>

<!-- Javascript end-->
<script>
    $(document).ready(function() {
        
    jQuery('#datepicker').datepicker();
    jQuery('.datepicker').datepicker({ autoclose: true, todayHighlight: true,format: 'dd/mm/yyyy', });
    
    $("#work_location").select2();
	$("#state").select2();
	$("#city").select2();
	$("#country1").select2();
	$("#state1").select2();
	$("#city1").select2();
	$('#partner_maritalstatus').select2();
	$('#partner_education').select2();
	$('#partner_occupation').select2();
	$('#partner_caste').select2();
	$('#partner_subcaste').select2();
	$('#partner_raasi').select2();
	$('#partner_star').select2();
	$('#partner_dhosam_type').select2();
	$('#partner_city').select2();
	$('#assets').select2();
	$('.horoscopes').select2();
  
        
    $("#show_hide_password a").on('click', function(event) {
        event.preventDefault();
        if($('#show_hide_password input').attr("type") == "text"){
            $('#show_hide_password input').attr('type', 'password');
            $('#show_hide_password i').addClass( "fa-eye-slash" );
            $('#show_hide_password i').removeClass( "fa-eye" );
        }else if($('#show_hide_password input').attr("type") == "password"){
            $('#show_hide_password input').attr('type', 'text');
            $('#show_hide_password i').removeClass( "fa-eye-slash" );
            $('#show_hide_password i').addClass( "fa-eye" );
        }
    });
});


</script>

<script>
    $(document).ready(function() {
    $("#show_hide_password1 a").on('click', function(event) {
        event.preventDefault();
        if($('#show_hide_password1 input').attr("type") == "text"){
            $('#show_hide_password1 input').attr('type', 'password');
            $('#show_hide_password1 i').addClass( "fa-eye-slash" );
            $('#show_hide_password1 i').removeClass( "fa-eye" );
        }else if($('#show_hide_password1 input').attr("type") == "password"){
            $('#show_hide_password1 input').attr('type', 'text');
            $('#show_hide_password1 i').removeClass( "fa-eye-slash" );
            $('#show_hide_password1 i').addClass( "fa-eye" );
        }
    });
    
    
    
});
</script>

<script>
    function randString(id){
  var dataSet = $(id).attr('data-character-set').split(',');  
  var possible = '';
  if($.inArray('a-z', dataSet) >= 0){
    possible += 'abcdefghijklmnopqrstuvwxyz';
  }
  if($.inArray('A-Z', dataSet) >= 0){
    possible += 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
  }
  if($.inArray('0-9', dataSet) >= 0){
    possible += '0123456789';
  }
  if($.inArray('#', dataSet) >= 0){
    possible += '![]{}()%&*$#^<>~@|';
  }
  var text = '';
  for(var i=0; i < $(id).attr('data-size'); i++) {
    text += possible.charAt(Math.floor(Math.random() * possible.length));
  }
  return text;
}

// Create a new password on page load
$('input[rel="gp"]').each(function(){
  $(this).val(randString($(this)));
});

// Create a new password
$(".getNewPass").click(function(){
  var field = $(this).closest('div').find('input[rel="gp"]');
  field.val(randString(field));
});

// Auto Select Pass On Focus
$('input[rel="gp"]').on("click", function () {
   $(this).select();
});

</script>

</body>
</html>
