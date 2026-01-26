<style>
.edit_horoscope .table-bordered td, .table-bordered th {
    height: auto;
    width: auto;
    padding: 0px;
    text-align: left;
    border-collapse: collapse;
    border: 0px solid #72035e;
    font-size: 14px;
    color: #000000;
    position: relative;
    top: 0px;
    line-height: 46px;
    left: 15px;
}    
</style>

<?php foreach($result as $r) {  ?>
<section class="viewprofile" style="background-image: url('<?php echo base_url()?>assets/images/logo/premium-services-bg.jpg');">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card-box">
                <div class="row">
                    <div class="col-md-4">
                        <img src="<?php echo base_url()?>/assets/images/profile/gents2.jpg" class="img-fluid">
                    </div>
                    <div class="col-md-8">
                        <div class="card-block">
                            <h2><?php echo $r['name'];?><span class="profile-id"><?php echo $r['userid'];?></span></h2>
                            <div class="profile-status"><img src="https://www.devangakulamatrimony.com/themes/custom/devanga_kula_matrimony/assets/images/verified.png" class="" alt="Verified" title="Verified"></div>
                            <div class="row">
                                <div class="col-md-4">
                                    <li><i class="fa fa-user"></i> <?php echo date('d-m-Y',strtotime($r['date_of_birth']));?> <span>(<?php echo $r['age'];?> years)</span></li>
                                </div>
                                <div class="col-md-4">
                                    <li><i class="fa fa-hand-pointer-o"></i>  <?php echo $r['maritalstatus'];?></li>
                                </div>
                                <div class="col-md-4">
                                    <li><i class="fa fa-graduation-cap"></i> B.E</li>
                                </div>
                                <div class="col-md-4">
                                    <li><i class="fa fa-user-secret"></i> Manager</li>
                                </div>
                                <div class="col-md-4">
                                    <li><i class="fa fa-map-marker"></i> Balithar</li>
                                </div>
                                <div class="col-md-4">
                                    <li><i class="fa fa-telegram"></i> Meenam (Pisces)</li>
                                </div>
                                <div class="col-md-4">
                                    <li><i class="fa fa-star"></i> Revathi</li>
                                </div>
                                <div class="col-md-4">
                                    <li><i class="fa fa-star"></i> Rahu Kethu</li>
                                </div>
                                <div class="col-md-4">
                                    <li><i class="fa fa-star"></i> India</li>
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
                                
                            </div>
                        </div>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!--  Contact Details code   -->

<section class="contact-prof" style="background-image: url('<?php echo base_url()?>assets/images/logo/premium-services-bg.jpg');">
    <div class="container">
        <div class="card-box2"> 
        <div class="row">
            <div class="col-md-12">
                <h3>Contact Details</h3>
            </div>
            <div class="col-md-3">
                <li><i class="fa fa-phone"></i> +91 ***** *****</li>
            </div>
            <div class="col-md-3">
                <li><i class="fa fa-phone"></i> +91 ***** *****</li>
            </div>
            <div class="col-md-3">
                <li><i class="fa fa-envelope-o"></i> De***********</li>
            </div>
            <div class="col-md-3">
                <div class="text-right">
                    <a href="#" class="btn btn-viewfull">View Profile</a>
                </div>
            </div>
        </div>
        </div>
        
        <div class="card-box2"> 
        <div class="row">
            <div class="col-md-12">
                <h3>About Myself</h3>
                <p>Not Specified</p>
            </div>
        </div>
        </div>
        
<div class="card-box2"> 
<div class="row">
<div class="col-md-12">
<h3>Basic Details</h3>
</div>
<div class="table-responsive col-md-12">
<table class="table table-bordered">
<thead>
<tr>
<td scope="col">Name</td>
<th scope="col">R.S.AMRITHA</th>
<td scope="col">Age</td>
<th scope="col">16-06-1993 (28 Years) Years</th>
</tr>
</thead>
<tbody>
<tr>
<td scope="row">Profile For</td>
<th>Daughter</th>
<td>Gender</td>
<th>Female</th>
</tr>
<tr>
<td scope="row">Height</td>
<th>5ft 1in / 154 Cms</th>
<td>Weight</td>
<th>60 Kg</th>
</tr>
<tr>
<td scope="row">Marital Status</td>
<th>Never Married</th>
<td>Physical Status</td>
<th> Normal</th>
</tr>
<tr>
<td scope="row">Body Type</td>
<th>Average</th>
<td>Complexion</td>
<th>Fair</th>
</tr>
<tr>
<td scope="row">Blood Group</td>
<td colspan="3"></td>
</tr>
</tbody>
</table>
</div>
</div>
</div>


<div class="card-box2"> 
<div class="row">
<div class="col-md-12">
<h3>Religion Details</h3>
</div>
<div class="table-responsive col-md-12">
<table class="table table-bordered">
<thead>
<tr>
<td scope="col">Religion</td>
<th scope="col">Hindu</th>
<td scope="col">Caste</td>
<th scope="col">Kannada Devanga Chettiar</th>
</tr>
</thead>
<tbody>
<tr>
<td scope="row">Kula</td>
<th>Lathekar</th>
<td>Gothram</td>
<th>Agasthiya Magarishi</th>
</tr>
 
<tr>
<td scope="row">Mother Tongue
</td>
<th colspan="3">Kannada
</th>
 
</tr>
 
</tbody>
</table>
</div>
</div>
</div>

        
    </div>
</section>
<?php } ?>
<!-- End Contact Details code   -->
