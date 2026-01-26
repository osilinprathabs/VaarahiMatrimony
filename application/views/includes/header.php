
<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="utf-8">
 <meta http-equiv="X-UA-Compatible" content="IE=edge">
 <meta name="keywords" content="HTML5 Template" />
 <meta http-equiv=Content-Type content="text/html; charset=utf-8">
 <meta name="description" content="Dakshinakamma Matrimony" />
 <meta name="author" content="https://www.dakshinakannamatrimony.com/" />
 <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
 <title>Dakshinakamma Matrimony</title>

 <!-- favicon icon -->
 <link rel="shortcut icon" href="<?php echo base_url();?>assets/images/logo/logo.png" />

 <!-- bootstrap -->
 <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/bootstrap.min.css"/>

 <!-- animate -->
 <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/animate.css"/>
 <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/animate.min.css"/>

 <!-- flaticon -->
 <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/flaticon.css"/>

 <!-- fontawesome -->
 <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/font-awesome.css"/>

 <!-- themify -->
 <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/themify-icons.css"/>
 <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans&display=swap" rel="stylesheet">

 <!-- slick -->
 <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/slick.css">

 <!-- prettyphoto -->
 <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/prettyPhoto.css">

 <!-- shortcodes -->
 <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/shortcodes.css"/>

 <!-- main -->
 <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/main.css"/>
 <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/mystyle.css">
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
 <link rel="stylesheet" href="https://unpkg.com/@icon/themify-icons/themify-icons.css">


 <!-- main -->
 <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/megamenu.css"/>

 <!-- responsive -->
 <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/responsive.css"/>

 <!-- REVOLUTION LAYERS STYLES -->
 <link rel='stylesheet' id='rs-plugin-settings-css' href="<?php echo base_url();?>assets/css/rs6.css"> 

 <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/flaticon.css">

 <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
 
 <link rel="stylesheet" href="<?php echo base_url();?>assets/autocomplete/jquery-ui.css">
	<link rel="stylesheet" href="<?php echo base_url();?>assets/bootstrap-datepicker/css/datepicker3.css" />
<!--<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/multiselect/css/select2.min.css">   -->
<!--  <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/multiselect/css/select2.css">-->
<!--  	<link rel="stylesheet" href="<?php echo base_url();?>assets/multi_select/css/select2.css" />-->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" />

</head>
<body>

 <!--page start-->
 <div class="page">
  <!--header start-->
  <header id="masthead" class="header ttm-header-style-04">
   <!--top_bar-->
   <div class="top_bar ttm-bgcolor-grey ttm-textcolor-darkgrey clearfix">
    <div class="container">
     <div class="row">
      <div class="col-xl-12">
       <div class="top_bar_contact_item"> 
       <?php  if($this->session->userdata('is_logged_in')!='')
      {?>
       <a href="#" style="float: left;color:white;">Welcome!&nbsp;&nbsp;<?php echo $this->session->userdata('name');?></a>
       <?php }?>
       &nbsp;ஸ்ரீ ரேணுகாதேவி  அம்மன் துணை
<?php  if($this->session->userdata('is_logged_in')!='')
      {?>
 
<i class="fa fa-user-circle-o" style="float:right;color:white;margin-top: 16px;">&nbsp;<a href="<?php echo base_url();?>login/logout" style="float: right;color:white;">Logout</a></i>
<?php }else{?>
       <i class="fa fa-user-circle-o" style="float:right;color:white;margin-top: 16px;">&nbsp;<a href="<?php echo base_url();?>login" style="float: right;color:white;">Login</a></i>
<?php }?>
  
</div>
      </div>
     </div>
    </div>
   </div>
   <!--top_bar end-->
   <!--ttm-widget_header-->
   <!--<div class="ttm-widget_header" style="background-image: url(https://subamangalyammatrimony.com/images/header_bg.jpg););">-->
       <div class="ttm-widget_header" style="background-color: #fffee4;    padding: 0px 0;">
    <!--<div class="thronam" style="background: url(https://subamangalyammatrimony.com/images/thronam.png)repeat-x;width: 100%;height: 40px;"></div>-->
    <div class="container">
     <div class="row">
      <div class="col-lg-12">
       <div>
        <!-- site-branding -->
        <div class="site-branding">
         <a class="home-link" href="#" title="wedco" rel="home">
          <img id="logo-dark" class="img-center img-fluid" src="<?php echo base_url();?>assets/images/logo/matrimony.png" alt="logo-img">
         </a>
        </div><!-- site-branding end -->
        <!-- widget-info -->
        <!--<div class="widget_info d-flex flex-row align-items-center justify-content-end m-auto">-->
        <!-- <div class="widget_content">-->
        <!--  <img src="images/logo/sowdeshwari-index.jpg">-->
        <!-- </div>-->
        <!--</div> -->
        <!-- widget-info -->
        <!--<div class="widget_info d-flex flex-row align-items-center justify-content-end">-->
        <!-- <div class="widget_content">-->
        <!--  <img src="images/logo/logo-txt.png">-->
        <!-- </div>-->
        <!--</div>  -->
        <!-- widget-info -->

       </div>
      </div>
     </div>
    </div>
   </div>
   <!--ttm-widget_header end-->
   <!-- site-header-menu -->
   <div id="site-header-menu" class="site-header-menu ttm-bgcolor-darkgrey">
    <div class="site-header-menu-inner ttm-stickable-header">
     <div class="container">
      <div class="row">
       <div class="col">
        <!--site-navigation -->
        <div class="site-navigation">
         <div class="btn-show-menu-mobile menubar menubar--squeeze">
          <span class="menubar-box">
           <span class="menubar-inner"></span>
          </span>
         </div>
         <!-- menu -->
         <nav class="main-menu menu-mobile ml-auto" id="menu">
          <ul class="menu">
               <?php 
      if($this->session->userdata('is_logged_in')!='')
      {?>
                <li class="mega-menu-item active">
                    <a href="<?php echo base_url();?>mydashboard" class="mega-menu-link" style="color:white;">Dashboard<br>டாஷ்போர்டு</a>
                    </li>
                    <?php }else{?>
                 <li class="mega-menu-item active">
            <a href="<?php echo base_url();?>Home" class="mega-menu-link">Home <br> முகப்பு</a>
            <?php }?>
            <!-- <ul class="mega-submenu">
             <li><a href="index.php">Home Wedding</a></li>
             <li><a href="home-photography.php">Home Photography</a></li>
             <li><a href="home-invitation.php">Home Invitation</a></li>
             <li><a href="wedding-planner.php">Wedding Planner</a></li>
             <li><a href="home-catering.php">Home Catering</a></li>
             <li class="mega-menu-item active">
              <a href="#" class="mega-menu-link">Header Styles</a>
              <ul class="mega-submenu">
               <li><a href="header-classic.php">Header Classic</a></li>
               <li><a href="index.php">Header Overlay</a></li>
               <li><a href="header-center-logo.php">Header Center Logo</a></li>
               <li class="active"><a href="header-infostack.php">Header Infostack</a></li>
              </ul>
             </li>
            </ul> -->
           </li>
           <li class="mega-menu-item">
            <a href="<?php echo base_url();?>Aboutus" class="mega-menu-link">About Us <br> எங்களை பற்றி</a>
           </li>
            <?php if($this->session->userdata('is_logged_in')!='')
      {?>
           <li class="mega-menu-item" >
            <a href="#" class="mega-menu-link">Search <br> தேடல்</a>
            <ul class="mega-submenu">
             <!--<li><a href="#">Smart Search</a></li>-->
             <li><a href="<?php echo base_url()?>Mydashboard/advanced_search">Advanced Search</a></li>
             <!--<li><a href="#">Locational Search</a></li>-->
             <li><a href="<?php echo base_url()?>Mydashboard/membersearch">ID Search</a></li>
             <!--<li><a href="#">Star Search</a></li>-->
            </ul>
           </li>
           <?php }?>
           <li hidden><a href="#">Member Search <br> உறுப்பினர்</a></li>
           <li><a href="<?php echo base_url();?>Contactus">Contact Us <br> தொடர்புக்கு</a></li>
           <!--<li><a href="<?php echo base_url();?>register">Register <br> பதிவு</a></li>-->
           <?php 
      if($this->session->userdata('is_logged_in')=='')
      {
          
           ?>
           <li><a href="<?php echo base_url();?>Login">Login <br> நுழைக</a></li>
 <?php } else { ?>
          
        <li><a href="<?php echo base_url();?>Login/logout">Logout <br> வெளியேறு
</a></li>  
    <?php  } ?>
          </ul>
         </nav>
         <!--<div class="header_extra d-flex flex-row align-items-center ml-auto">-->
         <!-- <div class="header_btn">-->
         <!--  <a class="ttm-btn ttm-btn-size-sm ttm-btn-shape-rounded ttm-btn-style-fill ttm-btn-color-skincolor" href="#"><i class="fa fa-android"></i> DOWNLOAD THE APP</a>-->
         <!-- </div>-->
         <!--</div>-->
        </div><!-- site-navigation end-->
       </div>
      </div>
     </div>
    </div>
   </div>
   <!-- site-header-menu end-->
  </header><!--header end-->
