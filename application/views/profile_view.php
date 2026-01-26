<style>
.w {
  width:100%;
  height:500px;
  border:1px solid #de165c;
}

.ts {
  width:100%; height:100%;
  position:relative;
  --barH:10%;/*active zone height = 100% - barH*/
}

.t {
  --w:20%;
  display:block; width:var(--w); height:var(--barH);
  position:absolute; bottom:0; left:var(--l);
  transform-origin:top left;
}
.premium {
    position: absolute !important;
    font-weight: bold !important;
    right: 12px !important;
    top: 0px !important;
    padding: 5px !important;
    color: #222 !important;
    border-radius: 0px !important;
}
.t img {
  dislay:block; width:100%; height:100%;
  object-fit:cover;
  transform:scale(0.8);
}

[type="radio"] { 
  display:none; 
}

:checked + label.t {
  left:0; bottom:var(--barH);
  height:calc(100% - var(--barH));
}

:checked + label.t img {
  object-fit:contain;
}
.table>tbody>tr>td, .table>tbody>tr>th, .table>tfoot>tr>td, .table>tfoot>tr>th, .table>thead>tr>td, .table>thead>tr>th {
    padding: 10px !important;
    line-height: 1.42857143;
    vertical-align: top;
    border-top: 1px solid #ddd;
}
.profile-section p
{
        color: #302a2a;
    line-height: 22px;
    letter-spacing: .5px;
}
/* 
optional
*/

.ts {/*thumbnails bar*/
  perspective:100px;
  perspective-origin:center center;
  transform-style:preserve-3d;
  pointer-events:none;
}

/*.ts:after {
  content:"";
  display:block; width:100%; height:15px;
  position:absolute; bottom:0;
  background:linear-gradient(transparent 20%, rgba(0,0,0,0.1));
  transform:rotateX(90deg)scaleX(1.2);
  transform-origin:bottom center;
}*/

:not(:checked) + .t {/*inactive labels*/
  transform:translate3d(0, 0, -5px);
  pointer-events:auto;
}

:not(:checked) + .t:hover {
  transform:translate3d(0, -7px, -5px);
  box-shadow:0 30px 30px -25px rgba(0,0,0,0.3);
  cursor:pointer;
}

:not(:checked) + .t img {
  transform:scale(0.9);/*create gaps*/
}

:checked + .t {/*active label*/
  box-shadow:0 0 0 transparent;
  animation:anim 2s 1;
} @keyframes anim {
  from { transform:rotateY(6deg)rotateX(3deg) }
}

/* 
transitions
*/
.t {/*active->inactive & hover->rest*/
  transition:transform 0.5s, bottom 0.6s, left 0.6s, width 0.3s, box-shadow 1s;
}
.t:hover, :checked + .t {
  transition:transform 0.5s, bottom 0.6s, left 0.6s, width 0.3s, box-shadow 0s;
}
 
 
 

 #quote-carousel img {
    width: auto !important;
    height: auto !important;
}
#quote-carousel {
    padding: 0 10px 30px 10px;
    margin-top: 30px;
    /* Control buttons  */
    /* Previous button  */
    /* Next button  */
    /* Changes the position of the indicators */
    /* Changes the color of the indicators */
}
#quote-carousel .carousel-control {
    background: none;
    color: #CACACA;
    font-size: 2.3em;
    text-shadow: none;
    margin-top: 30px;
}
#quote-carousel .carousel-control.left {
    left: -60px;
}
#quote-carousel .carousel-control.right {
    right: -60px;
}
#quote-carousel .carousel-indicators {

    display: inline-flex;
}
#quote-carousel .carousel-indicators li {
    width: 50px;
    height: 50px;
    margin: 5px;
    cursor: pointer;
    border: 4px solid #CCC;
    border-radius: 50px;
    opacity: 0.4;
    overflow: hidden;
    transition: all 0.4s;
}
#quote-carousel .carousel-indicators .active {
    background: #333333;
    width: 128px;
    border-radius: 100px;
    opacity: 1;
    overflow: hidden;
}

.carousel-inner>.active {
    left: 0;
    padding: 10px;
}
.carousel-inner>.item {
    position: relative;
    display: none;
    padding: 10px;
    -webkit-transition: .6s ease-in-out left;
    -o-transition: .6s ease-in-out left;
    transition: .6s ease-in-out left;
}
/* carousel */
#quote-carousel 
{
  padding: 0 10px 30px 10px;
  margin-top: 5px;
}
blockquote {
    padding: 0px 0px;
    margin: 0 0 20px;
    font-size: 14.5px;
    border-left: 5px solid #eee;
}
/* Control buttons  */
#quote-carousel .carousel-control
{
    background: none;
    color: #0a2342;
    font-size: 30px;
    text-shadow: none;
    margin-top: 0px;
    opacity: .9;
}
/* Previous button  */
#quote-carousel .carousel-control.left 
{
  left: -64px;
}
/* Next button  */
#quote-carousel .carousel-control.right 
{
  right: -64px !important;
}
@media only screen and (max-width: 500px){ 
#quote-carousel .carousel-control.right 
{
  right: -14px !important;
}
}
@media only screen and (max-width: 500px){ 
.table>tbody>tr>td, .table>tbody>tr>th, .table>tfoot>tr>td, .table>tfoot>tr>th, .table>thead>tr>td, .table>thead>tr>th {
    padding: 6px !important;
    line-height: 1.42857143 !important;
    font-size: 10px !important;
    vertical-align: top !important;
    border-top: 1px solid #ddd !important;
}
}
/* Changes the position of the indicators */
#quote-carousel .carousel-indicators 
{
  right: 50%;
  top: auto;
  bottom: 0px;
  margin-right: -19px;
}
/* Changes the color of the indicators */
#quote-carousel .carousel-indicators li 
{
  background: #c0c0c0;
      width: 250px;
    height: auto;
    margin: 7px;
}
#quote-carousel .carousel-indicators .active 
{
  background: #333333;
  width: 250px;
  border-radius: 100px;
  opacity: 1;
  overflow: hidden;
}
#quote-carousel img
{
  width: 250px;
  height: 100px
}
/* End carousel */


.carousel-control.right {
    right: -50px;
    left: auto;
    top: 19px;
    color: #222;
    background-image: transparent;
    background-image: -o-linear-gradient(left,rgba(0,0,0,.0001) 0,rgba(0,0,0,.5) 100%);
    background-image: transparent;
    background-image: transparent;
    filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#00000000', endColorstr='#80000000', GradientType=1);
    background-repeat: repeat-x;
}
.carousel-control.left {
    background-image: transparent;
    background-image: -o-linear-gradient(left,rgba(0,0,0,.5) 0,rgba(0,0,0,.0001) 100%);
    background-image: transparent;
    background-image: transparent;
    filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#80000000', endColorstr='#00000000', GradientType=1);
    background-repeat: repeat-x;
    left: -50px;
    color: #222;
    top: 20px;
}




.carousel-inner {
    min-height: 300px;
}
.item blockquote {
    border-left: none;
    margin: 0;
}
.item blockquote p:before {
    content: "\f10d";
    font-family: 'Fontawesome';
    float: left;
    margin-right: 10px;
}
.white
{
        background: #fff;
    padding: 9px;
    border-radius: 10px;

}
.close {
    float: right  !important;
    font-size: 34px  !important;
    font-weight: 700  !important;
    line-height: 1  !important;
    color: #000  !important;
    text-shadow: 0 1px 0 #fff  !important;
    filter: alpha(opacity=20)  !important;
    opacity: .7  !important;
}
.modal-header .close {
    margin-top: -9px !important;
}


/*chat css*/

.open-button {
    margin-top: 16px;
    background: #eeeeee;
    color: #349622;
}

/* The popup chat - hidden by default */
.chat-popup {
  display: none;
  position: fixed;
  bottom: 0;
  right: 15px;
  border: 3px solid #f1f1f1;
  z-index: 9;
}

/* Add styles to the form container */
.form-container {
  max-width: 300px;
  padding: 10px;
  background-color: white;
}

/* Full-width textarea */
.form-container textarea {
  width: 100%;
  padding: 15px;
  margin: 5px 0 22px 0;
  border: none;
  background: #f1f1f1;
  resize: none;
  min-height: 200px;
}
.user-txt
{
        font-size: 15px;
    color: #fb641b;
    border-bottom: 1px solid #f5f3f3;
    padding-bottom: 11px;
}
/* When the textarea gets focus, do something */
.form-container textarea:focus {
  background-color: #ddd;
  outline: none;
}

/* Set a style for the submit/send button */
.form-container .btn {
  background-color: #4CAF50;
  color: white;
  padding: 16px 20px;
  border: none;
  cursor: pointer;
  width: 100%;
  margin-bottom:10px;
}

/* Add a red background color to the cancel button */
.form-container .cancel {
  background-color: red;
}

/* Add some hover effects to buttons */
.form-container .btn:hover, .open-button:hover {
  opacity: 1;
}
</style>

<?php $this->load->view('includes/header');?>

<div class="container-fluid h-banner parallax header-1">
  	<div class="container">
    <div class="row">
    	<div class="col-md-12 text-center"><h2>Profile view</h2></div>
    </div>
    </div>  
  </div>
  
  <section style="background-color: #e6e6e6;    padding-top: 12px;">
      <div class="container">
         <ul class="pager">
    <li><a href="#">Next >></a></li>
  </ul>
      </div>
  </section>
  
  <section class="content-page">
  <div class="container"> 
    <div class="row">    


<?php $this->load->view('member_profile_navigation'); ?>
                
<div class="col-md-9">              	
                	   
<div class="row">     
<?php $msg = $this->session->flashdata('msg'); if((isset($msg)) && (!empty($msg))) { ?>
				<div class="alert btn-info alert-micro btn-rounded pastel light dark" >
					<a href="#" class="close" data-dismiss="alert">&times;</a>
					<?php print_r($msg); ?>
				</div>
				<?php } ?>

				<?php $msg = $this->session->flashdata('msg1'); if((isset($msg)) && (!empty($msg))) { ?>
				<div class="alert btn-info btn-rounded alert-danger">
					<a href="#" class="close" data-dismiss="alert">&times;</a>
					<?php print_r($msg); ?>
				</div>
				<?php } ?>                    
</div>

            <?php
            
                $userid = $this->session->userdata('user_id');
				$originalDate = @$result->date_of_birth;
				$newDate = date("Y-m-d", strtotime(@$originalDate));
				$diff = (date('Y') - date('Y',strtotime(@$newDate)));
                @$religion =  $this->db->where('id',@$result->religionid)->get('religion')->row()->religion;
				@$occupation =  $this->db->where('id',@$result->occupation)->get('occupation')->row()->occupation;
                @$mother_tongue =  $this->db->where('id',$result->mother_tongue_id)->get('language')->row()->language;
				@$education =  $this->db->where('id',$result->education)->get('education')->row()->education;
				@$country =  $this->db->where('country',$result->work_location)->get('country')->row()->country;
				@$citizenship =  $this->db->where('country',$result->citizenship)->get('country')->row()->country;
				@$state =  $this->db->where('id',$result->state)->get('states')->row()->name;
				?>                    
                      <form name="profile_view" id="profile_view">  
                          <div class="profile-section">
                           <h3><td class="font-strong">Personal Details</td></h3>
                           <div class="premium">
                                 <ul>
                                    <li><i class="fa fa-phone"></i></li>
                                    <li><i class="fa fa-envelope-o"></i></li>
                                    <li><i class="fa fa-asterisk"></i></li>
                                
                                   
                                        <div class="ribbon-featured"><div class="ribbon-start"></div><div class="ribbon-content">Premium</div><div class="ribbon-end"><figure class="ribbon-shadow"></figure></div></div>
                                    
                               
                                <li></li>
                                 </ul>
                            </div>
                          	<hr>                        
                           <table class="table">						 	
						    <tbody>
						      
							  <tr>						        						        
						        <td colspan="3" class="id-strong"><p><?php echo $result->about_me;?></p></td>						        
						      </tr>
						    </tbody>
						    </table>
							 
					  </div>
					  
					  
					  
					        
							
                          <div class="profile-section">
                          	<h3>Basic Details</h3>
                          	<hr>                           
                           <table class="table">						 	
						    <tbody>
						      <tr>						        
						        <td class="font-strong">Name</td>
						        <td colspan="3" class="id-strong"><?php echo @$result->name; ?></td>						        
						      </tr>
						       <tr>
						        <td class="font-strong">Gender</td>
						        <td><?php echo $result->gender; ?></td>
						        <td class="font-strong">Marital Status</td>
						        <td><?php echo $result->maritalstatus; ?></td>
						       </tr>
						       <tr>
						        <td class="font-strong">Physical Status</td>
						        <td><?php echo $result->disability; ?></td>
						        <td class="font-strong">Body Type</td>
						        <td><?php echo $result->body_type; ?></td>
						       </tr>
						       <tr>
						        <td class="font-strong">Complexion</td>
						        <td><?php echo $result->complexion; ?></td>
						        <td class="font-strong">Eating Habits</td>
						        <td><?php echo $result->eating_habits; ?></td>
						       </tr>
							   <tr>
						        <td class="font-strong">Created By</td>
						        <td><?php echo $result->onbehalf; ?></td>
						        <td class="font-strong"></td>
						        <td></td>
						       </tr>
						    </tbody>
						    </table>
							<h3>Religion Details</h3>
                          	<hr>                        
                           <table class="table">						 	
						    <tbody>
						      <tr>						        
						        <td class="font-strong">Religion</td>
						        <td colspan="3" class="id-strong"><?php echo $result->religionid; ?></td>						        
						      </tr>
						       <tr>
						        <td class="font-strong">Caste</td>
						        <td><?php echo $result->caste; ?></td>
						        <td class="font-strong">Sub-Caste</td>
						        <td><?php echo $result->subcaste; ?></td>
						       </tr>
						       <tr>
						        <td class="font-strong">Mother Tongue</td>
						        <td><?php echo $result->mother_tongue; ?></td>
						        <td class="font-strong">Gothram</td>
						        <td><?php echo $result->gothram; ?></td>
						       </tr>
						       <tr>
						        <td class="font-strong">Astro</td>
						        <td><?php echo $result->astro; ?></td>
						        <td class="font-strong">Star</td>
						        <td><?php echo $result->star; ?></td>
						       </tr>							   
							   <tr>
						        <td class="font-strong">Dosham</td>
						        <td><?php echo $result->dhosam; ?></td>
								<?php if($result->dhosam=='Yes'){?>
						        <td class="font-strong">Dosham Type</td>
						        <td><?php echo $result->dhosam_type;?></td>
								<?php }else{ ?>
								<td class="font-strong"></td>
						        <td></td>
								<?php }?>
								</tr>
						    </tbody>
						    </table>							
							<h3>Professional Information</h3>
                          	<hr>                        
                           <table class="table">						 	
						    <tbody>
						      <tr>						        
						        <td class="font-strong">Education</td>
						        <td colspan="3" class="id-strong"><?php echo $result->education; ?></td>									
						      </tr>
						       <tr>
							    <td class="font-strong">Occupation</td>
						        <td><?php echo $result->occupation; ?></td>
						        <td class="font-strong">Employed IN</td>
						        <td><?php echo $result->employed_in; ?></td>						        						        
						       </tr>
							   <tr>
						        <td class="font-strong">Annual Income</td>
						        <td><?php echo $result->currency_value; ?></td>
						        <td class="font-strong"></td>
						        <td></td>
						       </tr>
						    </tbody>
						    </table>
							<h3>Location Details</h3>
                          	<hr>                        
                           <table class="table">						 	
						    <tbody>
						      <tr>						        
						        <td class="font-strong">Country</td>
						        <td  class="id-strong"><?php echo $result->work_location; ?></td>	
						        <td class="font-strong">City</td>
						        <td><?php echo $result->city; ?></td>
						      </tr>
						       <tr>
						        <td class="font-strong">State</td>
						        <td><?php echo $result->state; ?></td>
						        <td class="font-strong">Citizenship</td>
						        <td><?php echo $result->citizenship; ?></td>
						         
						       </tr>
						       					       
						    </tbody>
						    </table>
							<h3>Family Details</h3>
                          	<hr>                        
                           <table class="table">						 	
						    <tbody>
						      <tr>						        
						        <td class="font-strong">Family Values</td>
						        <td colspan="3" class="id-strong"><?php echo $result->family_values; ?></td>						        
						      </tr>
						       <tr>
						        <td class="font-strong">Family Type</td>
						        <td><?php echo $result->family_type; ?></td>
						        <td class="font-strong">Family Status</td>
						        <td><?php echo $result->family_status; ?></td>
						       </tr>
						       	<tr>
						        <td class="font-strong">Fathers Occupation</td>
						        <td><?php echo $result->father_occupation; ?></td>
						        <td class="font-strong">Mothers Occupation</td>
						        <td><?php echo $result->mother_occupation; ?></td>
						       </tr>
							   <tr>
						        <td class="font-strong">Sister(s)</td>
						        <td><?php echo $result->no_of_sister; ?></td>
						        <td class="font-strong">Sister(s) Married</td>
						        <td><?php echo $result->noof_sister_married; ?></td>
						       </tr>
							   <tr>
						        <td class="font-strong">Brother(s)</td>
						        <td><?php echo $result->no_of_brother; ?></td>
						        <td class="font-strong">Brother(s) Married</td>
						        <td><?php echo $result->noof_brother_married; ?></td>
						       </tr>
						    </tbody>
						    </table>
                          </div>
                          
                          
                          <div class="profile-section">
                           <h3><td class="font-strong">Exceptation Details</td></h3>
                          	<hr>                        
                           <table class="table">						 	
						    <tbody>
						      
							  <tr>						        						        
						        <td colspan="3" class="id-strong"><p><?php echo $result->expectation;?></p></td>						        
						      </tr>
						    </tbody>
						    </table>
							 
					  </div>
					  
					  
					  
					  
					  <!--contact details--> 
					  <div class="profile-section">
                           <h3><td class="font-strong">Contact Details</td></h3>
                           <hr>
							<div clas="col-md-6">
							    <table class="table">						 	
						    <tbody>
						      <tr>						        
						      </tr>
						       <tr>
						        <td class="font-strong">Contact Number</td>
						        <td><span style="filter: blur(4px);margin-right: 15px;">+91 99999 99999</span> |  <i class="fa fa-lock lock"></i></td>
						        <td class="font-strong">Send Mail</td>
						        <td><span style="filter: blur(4px);margin-right: 15px;">info@indianmatrimony.co</span> |  <i class="fa fa-lock lock"></i></td>
						       </tr>
						    </tbody>
						    </table>
						    
						    <?php @$interest_status = $this->db->where('list_userid',$userid)->where('partnerid',$result->userid)->where('status',2)->get('interest_list')->result_array();
						    
					  if(!empty($interest_status)) {
					   $ins_data = $this->db->where('userid',$result->userid)->get('free_user')->result_array();
					      foreach($ins_data as $ins) {
					          $mobilenos = $ins['mobileno'];
					          $emailid = $ins['emailid'];
					      }
					      
					  ?>
						    
						    <div class="text-center">
						      <button class="btn btn-primary btn-lg" data-toggle="modal" type="button"  onclick="view_contact(this)""
                          mobile="<?php echo $mobilenos; ?>"  email="<?php echo $emailid;?>"> view</button>
						   </div>
						    
					<?php } else { ?>
						   
						   <div class="text-center">
						      <button class="btn btn-primary btn-lg" data-toggle="modal" type="button"  data-target="#flipModal1"> View Contact Details</button>
						   </div>
					<?php } ?>
						      
						    <div class="modal fade-flip" id="flipModal1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                              <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                  <div class="modal-header" style="padding: 10px;border-bottom: 0px solid #e5e5e5;">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    <!--<h4 class="modal-title" id="myModalLabel" style="text-align: center;color: #222;font-size: 24px;"> Please Send interest</h4>-->
                                  </div>
                                  <div class="modal-body" style="padding: 32px;font-size: 16px;text-align: center;">
                                     Please <b>Send interest</b>. Once your interest is accepted, you can view Contact details.
                                     <div class="text-center" style="margin-top:32px;">
                                     <a href="#"  class="view-btn-contact" onclick="send_interest(this)"" data-id="<?php echo $result->userid; ?>"> Send Interest</a>
                                     </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                            
                            
                            
						      
						    <div class="modal fade-flip" id="flipModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                              <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                  <div class="modal-header" style="padding: 10px;border-bottom: 0px solid #e5e5e5;">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    <!--<h4 class="modal-title" id="myModalLabel" style="text-align: center;color: #222;font-size: 24px;"> Please Send interest</h4>-->
                                  </div>
                                  <div class="modal-body" style="padding: 29px;font-size: 16px;text-align: center;padding-bottom: 100px;">
                                      
                                   <div class="col-md-12">
                                       
                                       <div class="col-md-3">
                                           <p style="color: #fb641b;font-weight: 600;">Contact : </p>
                                       </div>
                                       <div class="col-md-9" style="padding:0px;">
                                           <p class="mobile-txt" style="text-align: left;"></p>
                                       </div>
                                       
                                   <br>
                                   <br>
                                    
                                       
                                       <div class="col-md-3">
                                           <p style="color: #fb641b;font-weight: 600;">E-mail : </p>
                                       </div>
                                       <div class="col-md-9" style="padding:0px;">
                                           <p class="email-txt"  style="text-align: left;"></p>
                                       </div>
                                      </div>
                                   
                                  
                                </div>
                              </div>
                              </div>
                            </div>
                            
							</div>
					  </div>
					  
                          </form>
                         
                </div>
     </div>	 
	 
	 
   </div>
</section>
<script>
const els = document.querySelectorAll("[type='radio']");
for (const el of els)
  el.addEventListener("input", e => reorder(e.target, els));
reorder(els[0], els);

function reorder(targetEl, els) {
  const nItems = els.length;
  let processedUncheck = 0;
  for (const el of els) {
    const containerEl = el.nextElementSibling;
    if (el === targetEl) {//checked radio
      containerEl.style.setProperty("--w", "100%");
      containerEl.style.setProperty("--l", "0");
    }
    else {//unchecked radios
      containerEl.style.setProperty("--w", `${100/(nItems-1)}%`);
      containerEl.style.setProperty("--l", `${processedUncheck * 100/(nItems-1)}%`);
      processedUncheck += 1;
    }
  }
}
</script>

<!-- image gallery carousel script-->
<script>
    // Stop carousel
$('.carousel').carousel({
  interval: false
});
</script>
<?php $this->load->view('includes/footer');?>
<?php $this->load->view('includes/extra_footer');?>