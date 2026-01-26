<?php error_reporting(0); ?>

<?php
/*$profilesgetdata=$this->db->get('admin')->result_array();
        foreach ($profilesgetdata as $key => $profilesgetdatas) {
            $companyname=$profilesgetdatas['companyname'];
            $companylogo=$profilesgetdatas['companylogo'];
        }*/
?>
<!doctype html>
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/bootstrap-datepicker/css/datepicker3.css" />
<html class="fixed">

<head>
</head>
<style>
  .table {
    width: 100%;
    font-size: 12px;
    border: 1px solid #f2f2f2;
  }

  .horoscope .table>thead>tr>th,
  .table>tbody>tr>th,
  .table>tfoot>tr>th,
  .table>thead>tr>td,
  .table>tbody>tr>td,
  .table>tfoot>tr>td {
    padding: 8px;
    line-height: 1.42857143;
    vertical-align: top;
    border: 1px solid #000000 !important;
    width: 25%;
  }

  body .btn-warning {
    color: #ffffff;
    text-shadow: 0 -1px 0 rgba(0, 0, 0, 0.25);
    background-color: #ed9c28;
    border-color: #ed9c28;
    float: right;
  }

  .table tr:nth-of-type(2n+1) {
    background-color:
      #f5f5f5 !important;
  }

  .table>tbody>tr>td,
  .table>tbody>tr>th,
  .table>tfoot>tr>td,
  .table>tfoot>tr>th,
  .table>thead>tr>td,
  .table>thead>tr>th {
    border: 1px solid #f2f2f2;
  }

  .table>thead>tr>th,
  .table>tbody>tr>th,
  .table>tfoot>tr>th,
  .table>thead>tr>td,
  .table>tbody>tr>td,
  .table>tfoot>tr>td {
    padding: 9px !important;
    font-size: 14px;
    line-height: 1.42857143;
    vertical-align: top;
    border-top: 1px solid #dddddd;
  }

  aside {
    margin: 0;
    padding: 0;
    white-space: nowrap;
    width: 100%;
    height: auto;
    overflow-y: hidden;
  }

  aside ul {
    margin-left: 0px;
    margin-top: 13px;
    background: #fff;
    padding: 5px;
    border: 1px solid #d9d9d9;
    border-radius: 5px;
  }

  aside ul li {
    display: inline-block;
    margin-right: 20px;
  }

  .panel h3 {
    background: linear-gradient(135deg, #e00c84 0%, #a90771 50%, #5d0156 100%);
    margin-bottom: 0px;
    margin-top: 0px;
    padding: 12px 10px 15px;
    color: #fff;
    border-top-left-radius: 3px;
    border-top-right-radius: 3px;
    font-size: 21px;
  }

  /*   modal popup css*/

  .fade-scale {
    transform: scale(0);
    opacity: 0;
    -webkit-transition: all .25s linear;
    -o-transition: all .25s linear;
    transition: all .25s linear;
  }

  .fade-scale.in {
    opacity: 1;
    transform: scale(1);
  }

  .fade-scale .modal-dialog {
    position: absolute;
    left: 0;
    right: 0;
    top: 50%;
    transform: translateY(-50%) !important;
  }

  .modal-footer {
    padding: 18px !important;
    text-align: center !important;
    border-top: 1px solid #e5e5e5;
  }

  .modal-title {
    margin: 0;
    line-height: 1.42857143;
    text-align: left !important;
    font-size: 23px;
  }

  .modal-header {
    padding: 15px;
    border-bottom: 1px solid #e5e5e5;
    min-height: 16.42857143px;
    background: linear-gradient(135deg, #e00c84 0%, #a90771 50%, #5d0156 100%);
    margin-bottom: 0px;
    margin-top: 0px;
    padding: 12px 10px 15px;
    color: #fff;
    border-top-left-radius: 3px;
    border-top-right-radius: 2px;
    font-size: 21px;
    text-align: left;
  }

  .modal-header {
    padding: 17px !important;
    border-bottom: 1px solid #e5e5e5;
    min-height: 16.42857143px;
  }

  .edit-one {
    background: #d2322d;
    color: #fff;
    padding: 4px;
    text-align: center;
    border-radius: 5px;
  }

  .edit-one i {
    padding-right: 6px;
  }

  .close {
    float: right;
    font-size: 29px !important;
    font-weight: bold;
    line-height: 1;
    color: #fff !important;
    text-shadow: 0 1px 0 #ffffff;
    opacity: 0.9 !important;
    filter: alpha(opacity=20);
  }

  .modal-body {
    position: relative;
    padding: 20px 25px !important;
  }

  .print-one {
    background: #167915;
    color: #fff;
    padding: 4px;
    text-align: center;
    border-radius: 5px;
  }

  .print-one i {
    padding-right: 6px;
  }

  .btn-primary {
    float: right;
    position: relative;
    top: -5px;
    padding: 5px 18px;
    background: #fff;
    border: 1px solid #fff;
    font-size: 16px;
    color: #71035d;
    font-weight: 600;
  }

  input {
    display: block;
    width: 100%;
    height: 40px !important;
    padding: 6px 12px;
    margin-bottom: 10px !important;
    font-size: 14px;
    line-height: 1.42857143;
    color: #555555;
    background-color: #ffffff;
    background-image: none;
    border: 1px solid #777;
    border-radius: 4px;
    -webkit-box-shadow: inset 0 1px 1px rgb(0 0 0 / 8%);
    box-shadow: inset 0 1px 1px rgb(0 0 0 / 8%);
    -webkit-transition: border-color ease-in-out .15s, -webkit-box-shadow ease-in-out .15s;
    -o-transition: border-color ease-in-out .15s, box-shadow ease-in-out .15s;
    transition: border-color ease-in-out .15s, box-shadow ease-in-out .15s;
  }

  select {
    border: 1px solid #E5E7E9;
    border-radius: 6px;
    height: 40px !important;
    padding: 4px;
    outline: none;
    margin-bottom: 10px !important;
  }
</style>

<body>
  <section class="body">
    <?php $this->load->view('includes/header'); ?>



    <section role="main" class="content-body">
      <header class="page-header">
        <h2>Profile View</h2>
      </header>
      <!-- start: page -->
      <section class="panel">
        <?php foreach ($profile as $r) {
          1636 ?>


          <?php $caste = $this->db->where('id', $r['caste'])->get('caste')->row()->caste;
          $subcaste = $this->db->where('id', $r['subcaste'])->get('subcaste')->row()->subcaste;
          $raasi = $this->db->where('id', $r['raasi'])->get('raasi')->row()->name;
          $star = $this->db->where('id', $r['star'])->get('star')->row()->name;
          $country = $this->db->where('countryid', $r['country'])->get('country')->row()->country;
          $work_country = $this->db->where('countryid', $r['work_location'])->get('country')->row()->country;
          $state = $this->db->where('id', $r['state'])->get('state')->row()->statename;
          $city = $this->db->where('id', $r['city'])->get('city')->row()->city;
          $work_city = $this->db->where('id', $r['work_city'])->get('city')->row()->city;
          $dosham = $this->db->where('id', $r['dhosam_type'])->get('dosham')->row()->dosham;
          $onbehalf = $this->db->where('id', $r['onbehalf'])->get('onbehalf')->row()->onbehalf;
          $gotharam = $this->db->where('id', $r['father_gothram'])->get('gotharam')->row()->gotharam;
          $mother_gothram = $this->db->where('id', $r['mother_gothram'])->get('gotharam')->row()->gotharam;
          $mother_subcaste = $this->db->where('id', $r['mother_subcaste'])->get('subcaste')->row()->subcaste;
          ?>

          <div class="panel-body table-responsive">
            <div class="profile-section">
              <div class="row">
                <div class="col-md-9">
                  <!-- <h3>Basic Details  <button type="button" class="btn btn-primary"  onclick="basic_details(<?php echo $r['id']; ?>)"><i class="fa fa-pencil"></i> Edit </button> </h3> -->
                  <h3>Basic Details</h3>
                </div>

                <div class="col-md-1">
                  <p class="print-one"><i class="fa fa-print"></i><a href="<?php echo base_url(); ?>members_list/print_member/<?php echo base64_encode($r['id']); ?>" style="color:#fff;" target="_blank"> Print</a></p>
                </div>
                <div class="col-md-2">
                  <p class="edit-one"><i class="fa fa-pencil"></i>Profile Edit</p>
                </div>
              </div>

              <div class="row">
                <div class="col-md-9">
                  <table class="table table-bordered">
                    <tbody>
                      <tr>
                        <td class="font-strong">MID No</td>
                        <td class="id-strong"><b><?php echo $r['mid']; ?></b></td>
                        <td class="font-strong">Date of Joining</td>
                        <td class="id-strong"><b><?php echo date('d-m-Y', strtotime($r['date'])); ?></b></td>
                      </tr>
                      <tr>
                        <td class="font-strong">Name</td>
                        <td class="id-strong"><b><?php echo $r['name']; ?></b></td>
                        <td class="font-strong">Gender</td>
                        <td><b><?php echo $r['gender']; ?></b></td>
                      </tr>



                      <tr>
                        <td class="font-strong">Marital Status</td>
                        <td><b><?php echo $r['maritalstatus']; ?></b></td>
                        <td class="font-strong">Body Type</td>
                        <td><b><?php echo $r['body_type']; ?></b></td>
                      </tr>

                      <tr>
                        <td class="font-strong">Complexion</td>
                        <td><b><?php echo $r['complexion']; ?></b></td>
                        <td class="font-strong">Height/ Weight</td>
                        <td><b><?php echo $r['height']; ?> / <?php echo $r['weight']; ?> Kg</b></td>
                      </tr>
                      <tr>
                        <td class="font-strong">Created For</td>
                        <td><b><?php echo $onbehalf; ?></b></td>
                        <td class="font-strong">Date Of Birth</td>
                        <td><b><?php echo date('d-m-Y', strtotime($r['date_of_birth'])); ?> / <?php echo $r['age']; ?> Yrs</b></td>
                      </tr>

                      <tr>
                        <td class="font-strong">Birth Time</td>
                        <td><b><?php echo date('h:i A', strtotime($r['birth_time'])); ?></b></td>
                        <td class="font-strong">Birth City</td>
                        <td><b><?php echo $r['birth_city']; ?></b></td>
                      </tr>

                      <tr>
                        <td class="font-strong">Mobile No</td>
                        <td><b><?php echo $r['mobileno']; ?></b></td>
                        <td class="font-strong">Email ID</td>
                        <td><b><?php echo $r['emailid']; ?></b></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <?php @$profile_images = $this->db->select('image_name')->where('userid', $r['id'])->where('status', 1)->get('profile_images')->row()->image_name;

                if (!empty($profile_images)) {
                ?>

                  <div class="col-md-3">
                    <img src="http://localhost/matrimony/uploads/<?php echo $profile_images; ?>" class="img-responsive" style="width:100%; height:220px;margin-bottom: 12px;">
                  </div>
                <?php } else { ?>

                  <div class="col-md-3">
                    <img src="<?php echo base_url(); ?>assets/images/not-approved.png" class="img-responsive" style="width:100%; height:220px;margin-bottom: 12px;">
                  </div>

                <?php } ?>

                <div class="text-center">
                  <?php if ($r['verify_status'] == 0) { ?>
                    <div class="btn btn-danger" onclick="approve(<?php echo $r['id']; ?>)"">Waiting for Admin Approval</div>
						     <?php } else { ?>
						     <span class=" btn btn-danger">Approved</span>
                    <?php } ?>
                    <br><br>
                    <div class="btn btn-primary" onclick="upgrade(<?php echo $r['id']; ?>)"">Upgrade</div>
						    </div>
						    </div>
						    <br>
						    
						    
						    
<h3>Location Details  </h3>

    						    
                          	                        
                           <table class=" table table-bordered">
                      <tbody>
                        <tr>
                          <td class="font-strong">Country</td>
                          <td class="id-strong"><b><?php echo $country; ?></b></td>
                          <td class="font-strong">District</td>
                          <td><b><?php echo $city; ?></b></td>
                        </tr>
                        <tr>
                          <td class="font-strong">State</td>
                          <td><b><?php echo $state; ?></b></td>
                          <td class="font-strong">City</td>
                          <td><b><?php echo $r['village']; ?></b></td>
                        </tr>

                        <tr>
                          <td class="font-strong">Latitude</td>
                          <td><b><?php echo $r['address']; ?></b></td>
                          <td class="font-strong">Longitude</td>
                          <td><b><?php echo $r['address']; ?></b></td>
                        </tr>

                        <tr>
                          <td class="font-strong">Address</td>
                          <td><b><?php echo $r['address']; ?></b></td>
                          <td class="font-strong">Languages Known</td>
                          <td><b><?php echo $r['address']; ?></b></td>
                        </tr>


                      </tbody>
                      </table>

                      <h3>Religion Details </h3>

                      <table class="table table-bordered">
                        <tbody>
                          <!--<tr>						        -->
                          <!--  <td class="font-strong">Religion</td>-->
                          <!--  <td colspan="3" class="id-strong"><b><?php echo $r['religion']; ?></b></td>						        -->
                          <!--</tr>-->

                          <tr>
                            <td class="font-strong">Caste</td>
                            <td><b><?php echo $caste; ?></b></td>
                            <td class="font-strong">Sub-Caste</td>
                            <td><b><?php echo $subcaste; ?></b></td>
                          </tr>
                          <tr>
                            <td class="font-strong">Mother Tongue</td>
                            <td><b><?php echo $r['language']; ?></b></td>
                            <td class="font-strong">Gothram</td>
                            <td><b><?php echo $gotharam; ?></b></td>
                          </tr>
                          <tr>
                            <td class="font-strong">Raasi</td>
                            <td><b><?php echo $raasi; ?></b></td>
                            <td class="font-strong">Star</td>
                            <td><b><?php echo $star; ?></b></td>
                          </tr>
                          <tr>
                            <td class="font-strong">Dosham</td>
                            <td><b><?php echo $dosham; ?></b></td>
                            <td class="font-strong">Laknam</td>
                            <td><b><?php echo $r['laknam']; ?></b></td>
                          </tr>
                        </tbody>
                      </table>


                      <h3>Professional Information </h3>

                      <table class="table table-bordered">
                        <tbody>
                          <tr>
                            <td class="font-strong">Education</td>
                            <td class="id-strong"><b><?php echo $r['education']; ?></b></td>
                            <td class="font-strong">Occupation</td>
                            <td><b><?php echo $r['occupation']; ?></b></td>
                          </tr>

                          <tr>
                            <td class="font-strong">Employed IN</td>
                            <td><b><?php echo $r['employment']; ?></b></td>
                            <td class="font-strong">Income</td>
                            <td><b><?php echo $r['currency_value']; ?> / Per Month</b></td>
                          </tr>

                          <tr>
                            <td class="font-strong">Company Name</td>
                            <td><b><?php echo $r['company_name']; ?></b></td>
                            <!--<td class="font-strong">Income</td>-->
                            <!--<td><b><?php echo $r['currency_value']; ?> / Per Month</b></td>-->
                          </tr>

                          <tr>
                            <td class="font-strong">Country</td>
                            <td><b><?php echo $work_country; ?></b></td>
                            <td class="font-strong">City</td>
                            <td><b><?php echo $work_city; ?></b></td>
                          </tr>
                        </tbody>
                      </table>
                      <h3>Profile Verification </h3>

                      <table class="table table-bordered">
                        <tbody>

                          <tr>
                            <?php foreach ($aadhaar_image as $row) {  ?>
                              <td class="font-strong">Aadhaar Card</td>
                              <td><b><a href="\matrimony\uploads\<?php echo $row['image_name']; ?>" target="_blank">View Aadhaar</a></b></td>
                              <td><button data-toggle="modal" class="btn btn-success" onclick="verify_aadhaar(this) ">Verify</button></td>
                            <?php } ?>
                          </tr>

                          <tr>
                            <?php foreach ($passport_image as $row) {  ?>
                              <td class="font-strong">Passport Front</td>
                              <td><b><a href="\matrimony\uploads\<?php echo $row['image_name']; ?>" target="_blank">View Passport Front</a></b></td>
                              <td><button data-toggle="modal" class="btn btn-success" onclick="approve_posts(this) ">Verify</button></td>
                            <?php } ?>
                          </tr>

                          <tr>
                            <?php foreach ($passport_image as $row) {  ?>
                              <td class="font-strong">Passport Back</td>
                              <td><b><a href="\matrimony\uploads\<?php echo $row['image_name']; ?>" target="_blank">View Passport Back</a></b></td>
                              <td><button data-toggle="modal" class="btn btn-success" onclick="approve_posts(this) ">Verify</button></td>
                            <?php } ?>
                          </tr>


                        </tbody>
                      </table>

                      <h3>Family Details </h3>

                      <table class="table table-bordered">
                        <tbody>

                          <tr>
                            <td class="font-strong">Father Name</td>
                            <td class="id-strong"><b><?php echo $r['father_name']; ?></b></td>
                            <td class="font-strong">Mother Name</td>
                            <td><b><?php echo $r['mother_name']; ?></b></td>
                          </tr>

                          <tr>
                            <td class="font-strong">Fathers Subcaste</td>
                            <td><b><?php echo $subcaste; ?></b></td>
                            <td class="font-strong">Mothers Subcaste</td>
                            <td><b><?php echo $mother_subcaste; ?></b></td>
                          </tr>

                          <tr>
                            <td class="font-strong">Fathers Gotharam</td>
                            <td><b><?php echo $gotharam; ?></b></td>
                            <td class="font-strong">Mothers Gotharam</td>
                            <td><b><?php echo $mother_gothram; ?></b></td>
                          </tr>
                          <?php $assets = explode('||', $r['assets']);
                          $count_assets = count($assets);
                          //print_r($assets);
                          ?>
                          <tr>
                            <td class="font-strong">Assets Details</td>
                            <td><b>
                                <?php for ($k = 0; $k < $count_assets; $k++) { ?>
                                  <?php echo $assets[$k]; ?> <br>
                                <?php } ?>
                              </b></td>
                            <td class="font-strong">Gold Details</td>
                            <td class="id-strong"><b><?php echo $r['gold_details']; ?></b>
                            </td>
                          </tr>
                          <tr>

                            <!--<td class="font-strong">Family Status</td>-->
                            <!--<td><b><?php echo $r['family_status']; ?></b></td>-->
                          </tr>
                          <tr>
                            <td class="font-strong">Fathers Occupation</td>
                            <td><b><?php echo $r['father_occupation']; ?></b></td>
                            <td class="font-strong">Mothers Occupation</td>
                            <td><b><?php echo $r['mother_occupation']; ?></b></td>
                          </tr>
                          <tr>
                            <td class="font-strong">No of Siblings</td>
                            <td><b><?php echo $r['no_of_siblings']; ?></b></td>
                            <td class="font-strong">No of Siblings Married</td>
                            <td><b><?php echo $r['no_of_siblings_married']; ?></b></td>
                          </tr>

                        </tbody>


                      </table>

                      <h3>Birth Balance Dasa </h3>

                      <table class="table table-bordered">
                        <tbody>
                          <tr>
                            <td class="font-strong">Dasa</td>
                            <td class="id-strong"><b><?php echo $r['dasa']; ?></b></td>
                          </tr>
                          <tr>
                            <td class="font-strong">Birth Balance Dasa</td>
                            <td class="id-strong"><b><?php echo $r['birth_year']; ?> Year <?php echo $r['birth_month']; ?> Month <?php echo $r['birth_date']; ?> Date</b></td>
                          </tr>


                        </tbody>
                      </table>

                    </div>

                    <?php @$profile_image = $this->db->select('image_name')->where('userid', $r['id'])->get('profile_images')->row()->image_name;

                    if (@$profile_image == '') {
                      if ($r['gender'] == 'female') {
                        $image_list = 'noimage-female.png';
                        $profile_images = "https://srisubamangalyammatrimony.com/uploads/" . $image_list;
                      } else {
                        $image_list = 'noimage-male.png';
                        $profile_images = "https://srisubamangalyammatrimony.com/uploads/" . $image_list;
                      }
                    } else {
                      $image_list = $profile_image;
                      $profile_images = "https://srisubamangalyammatrimony.com/uploads/" . $profile_image;
                    }
                    ?>


                  <?php

                  $horoscope = $this->db->where('member_id', $r['id'])->get('member_horoscope')->result_array();
                } ?>

                  <?php
                  if ($horoscope) {
                    foreach ($horoscope as $row) {
                      $rasi_1 = explode('||', $row['rasi_1']);
                      $rasi_2 = explode('||', $row['rasi_2']);
                      $rasi_3 = explode('||', $row['rasi_3']);
                      $rasi_4 = explode('||', $row['rasi_4']);
                      $rasi_5 = explode('||', $row['rasi_5']);
                      $rasi_6 = explode('||', $row['rasi_6']);
                      $rasi_7 = explode('||', $row['rasi_7']);
                      $rasi_8 = explode('||', $row['rasi_8']);
                      $rasi_9 = explode('||', $row['rasi_9']);
                      $rasi_10 = explode('||', $row['rasi_10']);
                      $rasi_11 = explode('||', $row['rasi_11']);
                      $rasi_12 = explode('||', $row['rasi_12']);
                      $amsam_1 = explode('||', $row['amsam_1']);
                      $amsam_2 = explode('||', $row['amsam_2']);
                      $amsam_3 = explode('||', $row['amsam_3']);
                      $amsam_4 = explode('||', $row['amsam_4']);
                      $amsam_5 = explode('||', $row['amsam_5']);
                      $amsam_6 = explode('||', $row['amsam_6']);
                      $amsam_7 = explode('||', $row['amsam_7']);
                      $amsam_8 = explode('||', $row['amsam_8']);
                      $amsam_9 = explode('||', $row['amsam_9']);
                      $amsam_10 = explode('||', $row['amsam_10']);
                      $amsam_11 = explode('||', $row['amsam_11']);
                      $amsam_12 = explode('||', $row['amsam_12']);
                    }
                  }

                  ?>

                  <h3>Horoscope </h3>
                  <div class="row horoscope" style="background: #fff;text-align: center;padding-top: 10px;">
                    <div class="col-md-6">
                      <table class="table table-bordered">
                        <tbody>
                          <tr>
                            <td style="height: 125px;line-height: 25px;"><?php if ($rasi_12) {
                                                                            $count12 = count($rasi_12);
                                                                            if ($count12 > 0) {
                                                                              for ($i = 0; $i < $count12; $i++) {
                                                                                echo $rasi_12[$i];
                                                                                echo '<br>';
                                                                              }
                                                                            }
                                                                          } ?>
                            </td>
                            <td style="height: 125px;line-height: 25px;">
                              <?php if ($rasi_1) {
                                $count1 = count($rasi_1);
                                if ($count1 > 0) {
                                  for ($i = 0; $i < $count1; $i++) {
                                    echo $rasi_1[$i];
                                    echo '<br>';
                                  }
                                }
                              } ?>
                            </td>
                            <td style="height: 125px;line-height: 25px;"><?php if ($rasi_2) {
                                                                            $count2 = count($rasi_2);
                                                                            if ($count2 > 0) {
                                                                              for ($i = 0; $i < $count2; $i++) {
                                                                                echo $rasi_2[$i];
                                                                                echo '<br>';
                                                                              }
                                                                            }
                                                                          } ?>
                            </td>
                            <td style="height: 125px;line-height: 25px;"><?php if ($rasi_3) {
                                                                            $count3 = count($rasi_3);
                                                                            if ($count3 > 0) {
                                                                              for ($i = 0; $i < $count3; $i++) {
                                                                                echo $rasi_3[$i];
                                                                                echo '<br>';
                                                                              }
                                                                            }
                                                                          } ?>
                            </td>
                          </tr>
                          <tr>
                            <td style="height: 125px;line-height: 25px;"><?php if ($rasi_11) {
                                                                            $count11 = count($rasi_11);
                                                                            if ($count11 > 0) {
                                                                              for ($i = 0; $i < $count11; $i++) {
                                                                                echo $rasi_11[$i];
                                                                                echo '<br>';
                                                                              }
                                                                            }
                                                                          } ?>
                            </td>
                            <td rowspan="2" colspan="2">
                              <img src="<?php echo base_url(); ?>/assets/images/horoscope-icon.png" style="margin-top: 60px;">
                              <h2>ராசி</h2>
                            </td>
                            <td style="height: 125px;line-height: 25px;"><?php if ($rasi_4) {
                                                                            $count4 = count($rasi_4);
                                                                            if ($count4 > 0) {
                                                                              for ($i = 0; $i < $count4; $i++) {
                                                                                echo $rasi_4[$i];
                                                                                echo '<br>';
                                                                              }
                                                                            }
                                                                          } ?>
                            </td>
                          </tr>
                          <tr>
                            <td style="height: 125px;line-height: 25px;"><?php if ($rasi_10) {
                                                                            $count10 = count($rasi_10);
                                                                            if ($count10 > 0) {
                                                                              for ($i = 0; $i < $count10; $i++) {
                                                                                echo $rasi_10[$i];
                                                                                echo '<br>';
                                                                              }
                                                                            }
                                                                          } ?>
                            </td>

                            <td style="height: 125px;line-height: 25px;"><?php if ($rasi_5) {
                                                                            $count5 = count($rasi_5);
                                                                            if ($count5 > 0) {
                                                                              for ($i = 0; $i < $count5; $i++) {
                                                                                echo $rasi_5[$i];
                                                                                echo '<br>';
                                                                              }
                                                                            }
                                                                          } ?>
                            </td>
                          </tr>
                          <tr>
                            <td style="height: 125px;line-height: 25px;"><?php if ($rasi_9) {
                                                                            $count9 = count($rasi_9);
                                                                            if ($count9 > 0) {
                                                                              for ($i = 0; $i < $count9; $i++) {
                                                                                echo $rasi_9[$i];
                                                                                echo '<br>';
                                                                              }
                                                                            }
                                                                          } ?>
                            </td>

                            <td style="height: 125px;line-height: 25px;"><?php if ($rasi_8) {
                                                                            $count8 = count($rasi_8);
                                                                            if ($count8 > 0) {
                                                                              for ($i = 0; $i < $count8; $i++) {
                                                                                echo $rasi_8[$i];
                                                                                echo '<br>';
                                                                              }
                                                                            }
                                                                          } ?>
                            </td>
                            <td style="height: 125px;line-height: 25px;"><?php if ($rasi_7) {
                                                                            $count7 = count($rasi_7);
                                                                            if ($count7 > 0) {
                                                                              for ($i = 0; $i < $count7; $i++) {
                                                                                echo $rasi_7[$i];
                                                                                echo '<br>';
                                                                              }
                                                                            }
                                                                          } ?>
                            </td>

                            <td style="height: 125px;line-height: 25px;"><?php if ($rasi_6) {
                                                                            $count6 = count($rasi_6);
                                                                            if ($count6 > 0) {
                                                                              for ($i = 0; $i < $count6; $i++) {
                                                                                echo $rasi_6[$i];
                                                                                echo '<br>';
                                                                              }
                                                                            }
                                                                          } ?>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>

                    <div class="col-md-6">
                      <table class="table table-bordered">
                        <tbody>
                          <tr>
                            <td style="height: 125px;line-height: 25px;"><?php if ($amsam_12) {
                                                                            $count12 = count($amsam_12);
                                                                            if ($count12 > 0) {
                                                                              for ($i = 0; $i < $count12; $i++) {
                                                                                echo $amsam_12[$i];
                                                                                echo '<br>';
                                                                              }
                                                                            }
                                                                          } ?>
                            </td>
                            <td style="height: 125px;line-height: 25px;"><?php if ($amsam_1) {
                                                                            $count1 = count($amsam_1);
                                                                            if ($count1 > 0) {
                                                                              for ($i = 0; $i < $count1; $i++) {
                                                                                echo $amsam_1[$i];
                                                                                echo '<br>';
                                                                              }
                                                                            }
                                                                          } ?>
                            </td>
                            <td style="height: 125px;line-height: 25px;"><?php if ($amsam_2) {
                                                                            $count2 = count($amsam_2);
                                                                            if ($count2 > 0) {
                                                                              for ($i = 0; $i < $count2; $i++) {
                                                                                echo $amsam_2[$i];
                                                                                echo '<br>';
                                                                              }
                                                                            }
                                                                          } ?>
                            </td>
                            <td style="height: 125px;line-height: 25px;"><?php if ($amsam_3) {
                                                                            $count3 = count($amsam_3);
                                                                            if ($count3 > 0) {
                                                                              for ($i = 0; $i < $count3; $i++) {
                                                                                echo $amsam_3[$i];
                                                                                echo '<br>';
                                                                              }
                                                                            }
                                                                          } ?>
                            </td>
                          </tr>
                          <tr>
                            <td style="height: 125px;line-height: 25px;"><?php if ($amsam_11) {
                                                                            $count11 = count($amsam_11);
                                                                            if ($count11 > 0) {
                                                                              for ($i = 0; $i < $count11; $i++) {
                                                                                echo $amsam_11[$i];
                                                                                echo '<br>';
                                                                              }
                                                                            }
                                                                          } ?>
                            </td>
                            <td rowspan="2" colspan="2">
                              <img src="<?php echo base_url(); ?>/assets/images/horoscope-icon.png" style="margin-top: 60px;">
                              <h2>அம்சம்</h2>
                            </td>
                            <td style="height: 125px;line-height: 25px;"><?php if ($amsam_4) {
                                                                            $count4 = count($amsam_4);
                                                                            if ($count4 > 0) {
                                                                              for ($i = 0; $i < $count4; $i++) {
                                                                                echo $amsam_4[$i];
                                                                                echo '<br>';
                                                                              }
                                                                            }
                                                                          } ?>
                            </td>
                          </tr>
                          <tr>
                            <td style="height: 125px;line-height: 25px;"><?php if ($amsam_10) {
                                                                            $count10 = count($amsam_10);
                                                                            if ($count10 > 0) {
                                                                              for ($i = 0; $i < $count10; $i++) {
                                                                                echo $amsam_10[$i];
                                                                                echo '<br>';
                                                                              }
                                                                            }
                                                                          } ?>
                            </td>

                            <td style="height: 125px;line-height: 25px;"><?php if ($amsam_5) {
                                                                            $count5 = count($amsam_5);
                                                                            if ($count5 > 0) {
                                                                              for ($i = 0; $i < $count5; $i++) {
                                                                                echo $amsam_5[$i];
                                                                                echo '<br>';
                                                                              }
                                                                            }
                                                                          } ?>
                            </td>
                          </tr>
                          <tr>
                            <td style="height: 125px;line-height: 25px;"><?php if ($amsam_9) {
                                                                            $count9 = count($amsam_9);
                                                                            if ($count9 > 0) {
                                                                              for ($i = 0; $i < $count9; $i++) {
                                                                                echo $amsam_9[$i];
                                                                                echo '<br>';
                                                                              }
                                                                            }
                                                                          } ?>
                            </td>

                            <td style="height: 125px;line-height: 25px;"><?php if ($amsam_8) {
                                                                            $count8 = count($amsam_8);
                                                                            if ($count8 > 0) {
                                                                              for ($i = 0; $i < $count8; $i++) {
                                                                                echo $amsam_8[$i];
                                                                                echo '<br>';
                                                                              }
                                                                            }
                                                                          } ?>
                            </td>
                            <td style="height: 125px;line-height: 25px;"><?php if ($amsam_7) {
                                                                            $count7 = count($amsam_7);
                                                                            if ($count7 > 0) {
                                                                              for ($i = 0; $i < $count7; $i++) {
                                                                                echo $amsam_7[$i];
                                                                                echo '<br>';
                                                                              }
                                                                            }
                                                                          } ?>
                            </td>

                            <td style="height: 125px;line-height: 25px;"><?php if ($amsam_6) {
                                                                            $count6 = count($amsam_6);
                                                                            if ($count6 > 0) {
                                                                              for ($i = 0; $i < $count6; $i++) {
                                                                                echo $amsam_6[$i];
                                                                                echo '<br>';
                                                                              }
                                                                            }
                                                                          } ?>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-3">

                      <div class="profile-detail1">
                        <h3>Profile Image </h3>
                        <li style="list-style:none;border: 1px solid #b00874;padding: 5px;"><a class="fancybox" href="<?php echo $profile_images; ?>" alt="" data-fancybox-group="gallery"><img src="<?php echo $profile_images; ?>" alt="" style="width:100%;height: 210px;" class="img-responsive"></a>
                          <div class="row" style="margin-top:10px;">
                            <div class="col-md-6">
                              <button data-toggle="modal" class="btn btn-success" onclick="approve_posts(this)"" data-id=" <?php echo $r['userid']; ?>" ids="<?php echo $r['id']; ?>" ">Approve</button>
						</div>
							<div class=" col-md-6">
                                <button class="btn btn-warning" onclick="reject_post(this)"" data-id=" <?php echo $r['userid']; ?>" ids="<?php echo $r['id']; ?>" ">Reject</button>
                               </div>
                              </div>
                              </li>
                              
                           </div>
                           
                              
                             </div>
                          </div>
                         
                         
							</div>
					<!-- end: page -->
			
				</section>
			</div>
		</section>
		
		
		<!-- Modal -->
<div class=" modal fade" id="basicModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                                  <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                      <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        <h4 class="modal-title" id="myModalLabel">Basic Details</h4>
                                      </div>
                                      <div class="modal-body">
                                        <form method="post" action="<?php echo base_url(); ?>members_list/insert_basic" enctype="multipart/form-data">
                                          <input class="form-control" type="hidden" name="baisc_id" id="basic_id">
                                          <div class="row">

                                            <div class="col-md-6">
                                              <div class="form-group">
                                                <label for="usr">Name</label>
                                                <input type="text" class="form-control" id="name" name="name">
                                              </div>
                                            </div>

                                            <div class="col-md-6">
                                              <div class="form-group">
                                                <label for="usr">Gender</label>
                                                <div class="form-group">
                                                  <select class="form-control" id="genders" name="gender">
                                                    <option value="Male">Male</option>
                                                    <option value="Female">Female</option>
                                                  </select>
                                                </div>
                                              </div>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-md-6">
                                              <div class="form-group">
                                                <label for="usr">Date of Join</label>
                                                <div class="form-group">
                                                  <input type="text" class="form-control datepicker-autoclose" id="date1" name="date">

                                                </div>
                                              </div>
                                            </div>

                                            <!--<div class="col-md-6">-->
                                            <!-- <div class="form-group">-->
                                            <!--   <label for="usr">Profile For</label>-->
                                            <!--   <div class="form-group">-->
                                            <?php //$onbehalf=$this->db->where('status',1)->get('onbehalf')->result_array();

                                            ?>
                                            <!--<select class="form-control" id="onbehalf" name="onbehalf">-->
                                            <?php // foreach ($onbehalf as $row) {    
                                            ?>
                                            <option value="<?php // echo $row['onbehalf'];
                                                            ?>"><?php // echo $row['onbehalf'];
                                                                ?></option>
                                            <?php // } 
                                            ?>
                                            <!--    </select>-->
                                            <!--  </div>-->
                                            <!-- </div>-->
                                            <!--</div>-->

                                            <!--<div class="col-md-6">-->
                                            <!-- <div class="form-group">-->
                                            <!--   <label for="usr">Body Type</label>-->
                                            <!--   <div class="form-group">-->
                                            <!--    <select class="form-control" id="body_type" name="body_type">-->
                                            <!--      <option value="Slim">Slim</option>-->
                                            <!--      <option value="Athletic">Athletic</option>-->
                                            <!--      <option value="Average">Average</option>-->
                                            <!--      <option value="Heavy">Heavy</option>-->
                                            <!--    </select>-->
                                            <!--  </div>-->
                                            <!-- </div>-->
                                            <!--</div>-->

                                            <!--<div class="col-md-6">-->
                                            <!-- <div class="form-group">-->
                                            <!--   <label for="usr">Complexion</label>-->
                                            <!--   <div class="form-group">-->
                                            <!--    <select class="form-control" id="complexion" name="complexion">-->
                                            <!--      <option value="Very Fair">Very Fair</option>-->
                                            <!--      <option value="Fair">Fair</option>-->
                                            <!--      <option value="Wheatish Brown">Wheatish Brown</option>-->
                                            <!--      <option value="Dark">Dark</option>-->
                                            <!--    </select>-->
                                            <!--  </div>-->
                                            <!-- </div>-->
                                            <!--</div>-->

                                            <!--<div class="col-md-6">-->
                                            <!-- <div class="form-group">-->
                                            <!--   <label for="usr">Height</label>-->
                                            <!--   <div class="form-group">-->
                                            <!--    <select class="form-control" id="height" name="height">-->
                                            <?php
                                            //$height=$this->db->get('height')->result_array();
                                            // foreach ($height as $row) {
                                            ?>
                                            <!--<option value="<?php // echo $row['height'];
                                                                ?>"><?php //echo $row['height'];
                                                                    ?></option>-->
                                            <?php //} 
                                            ?>
                                            <!--    </select>-->
                                            <!--  </div>-->
                                            <!-- </div>-->
                                            <!--</div>-->

                                            <!--<div class="col-md-6">-->
                                            <!-- <div class="form-group">-->
                                            <!--   <label for="usr">Weight</label>-->
                                            <!--   <input type="text" class="form-control" id="Weight" name="Weight">-->
                                            <!-- </div>-->
                                            <!--</div>-->

                                            <!--<div class="col-md-6">-->
                                            <!-- <div class="form-group">-->
                                            <!--   <label for="usr">Created For	</label>-->
                                            <!--   <div class="form-group">-->
                                            <!--    <select class="form-control" id="onbehalf" name="onbehalf">-->
                                            <!--      <option value="Male">Male</option>-->
                                            <!--      <option value="Female">Female</option>-->
                                            <!--    </select>-->
                                            <!--  </div>-->
                                            <!-- </div>-->
                                            <!--</div>-->

                                            <!--<div class="col-md-6">-->
                                            <!-- <div class="form-group">-->
                                            <!--   <label for="usr">Date Of Birth</label>-->
                                            <!--   <input type="text" class="form-control" id="dob" name="dob">-->
                                            <!-- </div>-->
                                            <!--</div>-->

                                            <!--<div class="col-md-6">-->
                                            <!-- <div class="form-group">-->
                                            <!--   <label for="usr">Birth Time</label>-->
                                            <!--   <input type="text" class="form-control" id="birth_time" name=birth_time>-->
                                            <!-- </div>-->
                                            <!--</div>-->
                                            <!--<div class="col-md-6">-->
                                            <!-- <div class="form-group">-->
                                            <!--   <label for="usr">Birth City</label>-->
                                            <!--   <input type="text" class="form-control" id="birth_city" name="birth_city">-->
                                            <!-- </div>-->
                                            <!--</div>-->

                                          </div>

                                      </div>
                                      <div class="modal-footer">
                                        <button type="submit" class="btn btn-success">UPDATE</button>
                                      </div>
                                      </form>
                                    </div>
                                  </div>
                            </div>


                            <!-- Modal -->
                            <div class="modal fade" id="location_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                              <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    <h4 class="modal-title" id="myModalLabel">Location Details</h4>
                                  </div>
                                  <div class="modal-body">
                                    <form>
                                      <div class="row">
                                        <div class="col-md-6">
                                          <div class="form-group">
                                            <label for="usr">Country</label>
                                            <div class="form-group">
                                              <select class="form-control" id="sel1">
                                                <option>Select Country</option>
                                                <option>India</option>
                                                <option>Pakistan</option>
                                                <option>Australia</option>
                                              </select>
                                            </div>
                                          </div>
                                        </div>
                                        <div class="col-md-6">
                                          <div class="form-group">
                                            <label for="usr">District</label>
                                            <input type="text" class="form-control" id="usr">
                                          </div>
                                        </div>
                                        <div class="col-md-6">
                                          <div class="form-group">
                                            <label for="usr">State</label>
                                            <input type="text" class="form-control" id="usr">
                                          </div>
                                        </div>
                                        <div class="col-md-6">
                                          <div class="form-group">
                                            <label for="usr">City</label>
                                            <input type="text" class="form-control" id="usr">
                                          </div>
                                        </div>
                                        <div class="col-md-12">
                                          <div class="form-group">
                                            <label for="usr">Address</label>
                                            <textarea class="form-control" rows="3" id="comment"></textarea>
                                          </div>
                                        </div>
                                      </div>
                                    </form>
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-success" data-dismiss="modal">UPDATE</button>
                                  </div>
                                </div>
                              </div>
                            </div>


                            <script src="<?php echo base_url(); ?>assets/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>


                            <!--  fancy box jas -->

                            <script type="text/javascript">
                              function basic_details(id) {

                                $.ajax({
                                  url: "<?php echo site_url('members_list/get_basic_details/') ?>/" + id,
                                  type: "GET",
                                  dataType: "JSON",
                                  success: function(data) {
                                    $('#name').val(data.name);
                                    $('#genders').val(data.gender);
                                    $('#date1').val(data.date);
                                    // $('#modal_form').modal('show'); // show bootstrap modal when complete loaded
                                    //  $('.modal-title').text('Edit Caste'); // Set title to Bootstrap modal title

                                  },
                                  error: function(jqXHR, textStatus, errorThrown) {
                                    alert('Error get data from ajax');
                                  }
                                });
                                $('#basic_id').val(id);

                                $('#basicModal').modal('show');

                              }
                              $(document).ready(function() {
                                $("#plan_date").datepicker();
                                $("#date1").datepicker();

                                /*
                                 *  Simple image gallery. Uses default settings
                                 */

                                $('.fancybox').fancybox();

                                /*
                                 *  Different effects
                                 */

                                // Change title type, overlay closing speed
                                $(".fancybox-effects-a").fancybox({
                                  helpers: {
                                    title: {
                                      type: 'outside'
                                    },
                                    overlay: {
                                      speedOut: 0
                                    }
                                  }
                                });

                                // Disable opening and closing animations, change title type
                                $(".fancybox-effects-b").fancybox({
                                  openEffect: 'none',
                                  closeEffect: 'none',

                                  helpers: {
                                    title: {
                                      type: 'over'
                                    }
                                  }
                                });

                                // Set custom style, close if clicked, change title type and overlay color
                                $(".fancybox-effects-c").fancybox({
                                  wrapCSS: 'fancybox-custom',
                                  closeClick: true,

                                  openEffect: 'none',

                                  helpers: {
                                    title: {
                                      type: 'inside'
                                    },
                                    overlay: {
                                      css: {
                                        'background': 'rgba(238,238,238,0.85)'
                                      }
                                    }
                                  }
                                });

                                // Remove padding, set opening and closing animations, close if clicked and disable overlay
                                $(".fancybox-effects-d").fancybox({
                                  padding: 0,

                                  openEffect: 'elastic',
                                  openSpeed: 150,

                                  closeEffect: 'elastic',
                                  closeSpeed: 150,

                                  closeClick: true,

                                  helpers: {
                                    overlay: null
                                  }
                                });

                                /*
                                 *  Button helper. Disable animations, hide close button, change title type and content
                                 */

                                $('.fancybox-buttons').fancybox({
                                  openEffect: 'none',
                                  closeEffect: 'none',

                                  prevEffect: 'none',
                                  nextEffect: 'none',

                                  closeBtn: false,

                                  helpers: {
                                    title: {
                                      type: 'inside'
                                    },
                                    buttons: {}
                                  },

                                  afterLoad: function() {
                                    this.title = 'Image ' + (this.index + 1) + ' of ' + this.group.length + (this.title ? ' - ' + this.title : '');
                                  }
                                });


                                /*
                                 *  Thumbnail helper. Disable animations, hide close button, arrows and slide to next gallery item if clicked
                                 */

                                $('.fancybox-thumbs').fancybox({
                                  prevEffect: 'none',
                                  nextEffect: 'none',

                                  closeBtn: false,
                                  arrows: false,
                                  nextClick: true,

                                  helpers: {
                                    thumbs: {
                                      width: 50,
                                      height: 50
                                    }
                                  }
                                });

                                /*
                                 *  Media helper. Group items, disable animations, hide arrows, enable media and button helpers.
                                 */
                                $('.fancybox-media')
                                  .attr('rel', 'media-gallery')
                                  .fancybox({
                                    openEffect: 'none',
                                    closeEffect: 'none',
                                    prevEffect: 'none',
                                    nextEffect: 'none',

                                    arrows: false,
                                    helpers: {
                                      media: {},
                                      buttons: {}
                                    }
                                  });

                                /*
                                 *  Open manually
                                 */

                                $("#fancybox-manual-a").click(function() {
                                  $.fancybox.open('1_b.jpg');
                                });

                                $("#fancybox-manual-b").click(function() {
                                  $.fancybox.open({
                                    href: 'iframe.html',
                                    type: 'iframe',
                                    padding: 5
                                  });
                                });

                                $("#fancybox-manual-c").click(function() {
                                  $.fancybox.open([{
                                    href: '1_b.jpg',
                                    title: 'My title'
                                  }, {
                                    href: '2_b.jpg',
                                    title: '2nd title'
                                  }, {
                                    href: '3_b.jpg'
                                  }], {
                                    helpers: {
                                      thumbs: {
                                        width: 75,
                                        height: 50
                                      }
                                    }
                                  });
                                });


                              });
                            </script>
                            <!--fancybox Page Scripts Ends -->

                            <script type="text/javascript">
                              $(document).ready(function() {
                                $("#profiles").addClass("nav-expanded");
                                $('#premium_members').addClass("nav-active");
                              });

                              function approve_posts(element) {
                                var userid = element.getAttribute('data-id');
                                var ids = element.getAttribute('ids');

                                $('#userid').val(userid);
                                $('#id').val(ids);

                                $('#scaleModal').modal('show');
                              }

                              function reject_post(element) {
                                var userids = element.getAttribute('data-id');
                                var idss = element.getAttribute('ids');
                                $('#ruserid').val(userids);
                                $('#rid').val(idss);

                                $('#reject_modal').modal('show');
                              }

                              function gallery_approve(element) {
                                var userids = element.getAttribute('data-id');
                                var idss = element.getAttribute('ids');
                                $('#gauserid').val(userids);
                                $('#gaid').val(idss);

                                $('#galleryapprove_modal').modal('show');
                              }

                              function gallery_reject(element) {
                                var userids = element.getAttribute('data-id');
                                var idss = element.getAttribute('ids');
                                $('#gruserid').val(userids);
                                $('#grid').val(idss);

                                $('#galleryreject_modal').modal('show');
                              }
                            </script>

                            <script type="text/javascript">
                              var save_method; //for save method string
                              var table;

                              $(document).ready(function() {

                                //datatables
                                table = $('#table').DataTable({

                                  "processing": true, //Feature control the processing indicator.
                                  "serverSide": true, //Feature control DataTables' server-side processing mode.
                                  "order": [], //Initial no order.
                                  "pageLength": 50,
                                  // Load data for the table's content from an Ajax source
                                  "ajax": {
                                    "url": "<?php echo site_url('members_list/ajax_list1') ?>",
                                    "type": "POST"
                                  },

                                  //Set column definition initialisation properties.
                                  "columnDefs": [{
                                    "targets": [-1], //last column
                                    "orderable": false, //set not orderable
                                  }, ],

                                });


                                //set input/textarea/select event when change value, remove class error and remove text help block 
                                $("input").change(function() {
                                  $(this).parent().parent().removeClass('has-error');
                                  $(this).next().empty();
                                });
                                $("textarea").change(function() {
                                  $(this).parent().parent().removeClass('has-error');
                                  $(this).next().empty();
                                });
                                $("select").change(function() {
                                  $(this).parent().parent().removeClass('has-error');
                                  $(this).next().empty();
                                });

                              });

                              function lettersOnly(evt) {
                                evt = (evt) ? evt : event;
                                var charCode = (evt.charCode) ? evt.charCode : ((evt.keyCode) ? evt.keyCode :
                                  ((evt.which) ? evt.which : 0));
                                if (charCode > 31 && (charCode < 65 || charCode > 90) &&
                                  (charCode < 97 || charCode > 122)) {
                                  //alert("Enter letters only.");
                                  return false;
                                }
                                return true;
                              }

                              function edit_person(id) {
                                save_method = 'update';
                                $('#form')[0].reset(); // reset form on modals
                                $('.form-group').removeClass('has-error'); // clear error class
                                $('.help-block').empty(); // clear error string

                                //Ajax Load data from ajax
                                $.ajax({
                                  url: "<?php echo site_url('members_list/ajax_edit/') ?>/" + id,
                                  type: "GET",
                                  dataType: "JSON",
                                  success: function(data) {

                                    $('[name="id"]').val(data.id);
                                    $('[name="religion"]').val(data.religion);
                                    $('[name="caste"]').val(data.caste);
                                    $('#modal_form').modal('show'); // show bootstrap modal when complete loaded
                                    $('.modal-title').text('Edit Caste'); // Set title to Bootstrap modal title

                                  },
                                  error: function(jqXHR, textStatus, errorThrown) {
                                    alert('Error get data from ajax');
                                  }
                                });
                              }

                              function reload_table() {
                                table.ajax.reload(null, false); //reload datatable ajax 
                              }

                              function delete_person(id) {
                                if (confirm('Are you sure delete this data?')) {
                                  // ajax delete data to database
                                  $.ajax({
                                    url: "<?php echo site_url('members_list/ajax_delete') ?>/" + id,
                                    type: "POST",
                                    dataType: "JSON",
                                    success: function(data) {
                                      //if success reload ajax table
                                      $('#modal_form').modal('hide');
                                      reload_table();
                                    },
                                    error: function(jqXHR, textStatus, errorThrown) {
                                      alert('Error deleting data');
                                    }
                                  });
                                }
                              }
                            </script>
                            <script type="text/javascript">
                              $(document).ready(function(e) {
                                $("#form").on('submit', (function(e) {
                                  e.preventDefault();
                                  //           var caste=$('#caste').val();    
                                  //           $.post('<?php echo base_url(); ?>admin/add_caste/checkcaste',{'caste':caste},function (data){            
                                  // if(data)
                                  //    {
                                  //           $('.valid').html('<div style="color:red;"><i class="fa fa-times-circle-o"></i> Already exists</div>');
                                  //           $('#caste').val('');
                                  //          }
                                  //          else
                                  //          { 
                                  if (save_method == 'update') {
                                    var urls = '<?php echo base_url(); ?>members_list/ajax_update';

                                  }
                                  // else
                                  // {
                                  //   var urls='<?php echo base_url(); ?>admin/add_caste/ajax_add';
                                  // }
                                  $.ajax({
                                    url: urls,
                                    type: "POST",
                                    data: $('#form').serialize(),
                                    success: function(data) {
                                      $('#btnsave').text('save');
                                      $('#btnsave').attr('disabled', false);
                                      var obj = jQuery.parseJSON(data);
                                      if (obj.status == 'true') {
                                        $.toast({
                                          heading: 'Success',
                                          text: obj.status,
                                          position: 'top-right',
                                          loaderBg: '#ff6849',
                                          icon: 'success',
                                          hideAfter: 3000,
                                          stack: 1
                                        });
                                        $('#modal_form').modal('hide');
                                        $('#form')[0].reset();
                                        table.ajax.reload(null, false);
                                      } else if (obj.status == 'false') {
                                        $.toast({
                                          heading: 'Oops',
                                          text: obj.status,
                                          position: 'top-right',
                                          loaderBg: '#ff6849',
                                          icon: 'error',
                                          hideAfter: 3000,
                                          stack: 1
                                        });
                                      } else {
                                        window.location.reload();
                                      }
                                    },
                                    error: function() {
                                      //window.location.href='<?php echo base_url(); ?>dashboard';
                                    }
                                  });
                                }));
                              });
                            </script>


                            <!-- Bootstrap modal -->
                            <div class="modal fade" id="modal_form" role="dialog">
                              <div class="modal-dialog">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    <h3 class="modal-title">Person Form</h3>
                                  </div>
                                  <form method="post" id="form" class="form-horizontal">
                                    <div class="modal-body form">
                                      <input type="hidden" value="" name="id" />
                                      <div class="form-body">

                                        <?php
                                        $religion = $this->db->where('status', 1)->get('religion')->result_array();
                                        ?>

                                        <div class="form-group">
                                          <label class="control-label col-md-3">Religion</label>
                                          <div class="col-md-9">

                                            <span class="help-block"></span>
                                            <select name="religion" placeholder="" class="form-control populate" id="religion">
                                              <option value="">Select Religion</option>
                                              <?php
                                              foreach ($religion as $row) {
                                              ?>
                                                <option value="<?php echo $row['religion']; ?>"><?php echo $row['religion']; ?></option>
                                              <?php

                                              }
                                              ?>


                                            </select>
                                          </div>
                                        </div>


                                        <div class="form-group">
                                          <label class="control-label col-md-3">Caste</label>
                                          <div class="col-md-9">
                                            <input name="caste" id="caste" placeholder="caste" class="form-control" type="text">
                                            <span class="help-block"></span>
                                            <div class="valid"></div>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                    <div class="modal-footer">
                                      <button type="submit" id="btnSave" class="btn btn-primary">Save</button>
                                      <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                                    </div>
                                  </form>
                                </div><!-- /.modal-content -->
                              </div><!-- /.modal-dialog -->
                            </div><!-- /.modal -->
                            <!-- End Bootstrap modal -->



                            <!-- approve popup modal-->

                            <!-- Modal -->
                            <div class="modal fade-scale" id="scaleModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                              <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                  <form method="post" action="<?php echo base_url(); ?>members_list/approve_posts">
                                    <div class="modal-header">
                                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                      <h4 class="modal-title" id="myModalLabel">Profile image Approve</h4>
                                      <input type="hidden" name="userid" id="userid">
                                      <input type="hidden" name="id" id="id">
                                    </div>
                                    <!--<div class="modal-body">-->
                                    <!--  ...-->
                                    <!--</div>-->
                                    <div class="modal-footer">
                                      <button type="submit" class="btn btn-primary">Approve</button>
                                      <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                  </form>
                                </div>

                              </div>
                            </div>
                          </div>

                          <div class="modal fade-scale" id="reject_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                            <div class="modal-dialog" role="document">
                              <div class="modal-content">
                                <form method="post" action="<?php echo base_url(); ?>members_list/reject_posts">
                                  <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    <h4 class="modal-title" id="myModalLabel">Profile image Reject</h4>
                                    <input type="hidden" name="userid" id="ruserid">
                                    <input type="hidden" name="id" id="rid">
                                  </div>
                                  <!--<div class="modal-body">-->
                                  <!--  ...-->
                                  <!--</div>-->
                                  <div class="modal-footer">
                                    <button type="submit" class="btn btn-danger">Confirm Reject</button>
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                </form>
                              </div>

                            </div>
                          </div>
                      </div>

                      <div class="modal fade-scale" id="galleryapprove_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                        <div class="modal-dialog" role="document">
                          <div class="modal-content">
                            <form method="post" action="<?php echo base_url(); ?>members_list/gallery_approval">
                              <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                <h4 class="modal-title" id="myModalLabel">Profile image Reject</h4>
                                <input type="hidden" name="userid" id="gauserid">
                                <input type="hidden" name="id" id="gaid">
                              </div>
                              <!--<div class="modal-body">-->
                              <!--  ...-->
                              <!--</div>-->
                              <div class="modal-footer">
                                <button type="submit" class="btn btn-danger">Confirm Reject</button>
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            </form>
                          </div>

                        </div>
                      </div>
                    </div>

                    <div class="modal fade-scale" id="galleryreject_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                      <div class="modal-dialog" role="document">
                        <div class="modal-content">
                          <form method="post" action="<?php echo base_url(); ?>members_list/gallery_reject">
                            <div class="modal-header">
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                              <h4 class="modal-title" id="myModalLabel">Profile image Reject</h4>
                              <input type="hidden" name="userid" id="gruserid">
                              <input type="hidden" name="id" id="grid">
                            </div>
                            <!--<div class="modal-body">-->
                            <!--  ...-->
                            <!--</div>-->
                            <div class="modal-footer">
                              <button type="submit" class="btn btn-danger">Confirm Reject</button>
                              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                          </form>
                        </div>

                      </div>
                    </div>
                  </div>


                  <div class="modal" tabindex="-1" id="upgrade_modal" role="dialog">
                    <div class="modal-dialog" role="document">
                      <div class="modal-content">
                        <form method="post" action="<?php echo base_url(); ?>members_list/upgrade_plan">
                          <div class="modal-header">
                            <h5 class="modal-title">Plan Upgrade</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body">
                            <?php $plans = $this->db->where('amount >', 0)->get('plans')->result_array(); ?>
                            <div>
                              <label>Date</label>
                              <input class="form-control" type="date" name="plan_date" id="plan_dates" value="">
                            </div>
                            <br>
                            <div>
                              <input type="hidden" name="mem_id" id="mem_id">
                              <select class="form-control" name="plan" id="plan">
                                <option>Select</option>
                                <?php foreach ($plans as $r) { ?>
                                  <option value="<?php echo $r['id']; ?>"><?php echo $r['name']; ?></option>
                                <?php } ?>
                              </select>
                            </div>
                          </div>
                          <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                          </div>
                        </form>
                      </div>
                    </div>
                  </div>


</body>

</html>

<script>
  function upgrade(id) {
    $('#mem_id').val(id);
    $('#upgrade_modal').modal('show');
  }

  function approve(id) {
    if (confirm('Are you sure Aprrove this data?')) {
      // ajax delete data to database
      $.ajax({
        url: "<?php echo site_url('members_list/approve_person') ?>/" + id,
        type: "POST",
        dataType: "JSON",
        success: function(data) {
          //if success reload ajax table
          //  $('#modal_form').modal('hide');
          window.location.reload();
        },
        error: function(jqXHR, textStatus, errorThrown) {
          alert('Error Approve data');
        }
      });
    }
  }
</script>