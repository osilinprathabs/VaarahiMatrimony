<?php error_reporting(0);

?>
<html lang="en">
<head>
  <title>Print Screen</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">-->
  <!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>-->
  <!--<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>-->
  <!--<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>-->
</head>

<style>
.table-bordered {
    border: 2px solid #000000;
}
  .heading
  {
    text-align: left;
    font-weight: 600;
  }
  .table thead th {
    vertical-align: bottom;
    border-bottom: 0px solid #dee2e6;
  }
  .table td, .table th {
    padding: 4px;
    vertical-align: top;
    border-top: 0px solid #dee2e6;
    width: 210px;
  }  
  .table td span
  {
   float: right;
 }
 .print-full
 {
  width: 950px;
  margin: 0 auto;
}
.rasi .table td, .table th {
    padding: 4px;
    vertical-align: top;
    border: 2px solid #080909;
    width: 210px;
    height: 95px;
    text-align: center;
    line-height: 22px;
    font-weight: 900;
    font-size: 17px;
}
.amsam .table td, .table th {
    padding: 4px;
    vertical-align: top;
    border: 2px solid #080909;
    width: 210px;
    height: 95px;
    text-align: center;
    line-height: 22px;
    font-weight: 900;
    font-size: 17px;
}
</style>

<body>

 <section>
   <div class="print-full">
    <div class="row" style="border: 2px solid #b7b7b7;">
       
      
      <table class="table" style="text-align:center;">
        <tbody>
            <tr>
              <th style="width:100%;text-align:center;border:0px solid #222;"><img src="https://srisubamangalyammatrimony.com/adminPanel/assets/images/logo_profile.png" class="img-fluid" style="width:40%;margin-top:1%;margin-bottom:1%;"> <br>  
           <p style="margin-left:5%;font-size:16px;">1F, ஜெகதீசன் காடு,  (பிரபாத் சிக்னல் - பேங்க் ஆப் மகாராஷ்டிரா அருகில்), குகை, சேலம் - 636006.  <br>
           Ph: 95979 51551, 95972 32374, 04274 051141.</p>
            </th>
        </tbody>
      </table>    
      
      <div class="col-md-12">
        <hr>
      </div>
      <?php foreach($result as $r) { 
            $subcaste = $this->db->where('id',$r['subcaste'])->get('subcaste')->row()->subcaste;
			$raasi = $this->db->where('id',$r['raasi'])->get('raasi')->row()->name;
			$star = $this->db->where('id',$r['star'])->get('star')->row()->name;
			$city = $this->db->where('id',$r['city'])->get('city')->row()->city;			    
			$work_city = $this->db->where('id',$r['work_city'])->get('city')->row()->city;
						      
			$dosham = $this->db->where('id',$r['dhosam_type'])->get('dosham')->row()->dosham;
			$mother_subcaste = $this->db->where('id',$r['mother_subcaste'])->get('subcaste')->row()->subcaste;
			$assets1 = explode('||',$r['assets']);
			$assets  = implode(',',$assets1);
			
// 			$expectation = explode('||',$r['expectation']);
// 			$exp_count = count($expectation);
// 			for($i=0;$i<$exp_count;$i++) {
// 			    $expectation1[] = $this->db->where('id',$expectation[$i])->get('expectation')->row()->name;
// 			}
// 			$exceptation2  = implode(',',$expectation1);
			@$profile_images = $this->db->select('image_name')->where('userid',$r['id'])->get('profile_images')->row()->image_name;
      
      ?>
      <div class="row">
      <div class="col-md-6">
        <table class="table">
          <tbody>
            <tr>
              <td scope="row" style="font-size:20px;">Profile ID   </td>
              <td style="font-size:20px;"> <?php echo $r['mid'];?> </td>
              <td rowspan="3">
                  <?php if(@$profile_images) { ?>
                  <img src="https://srisubamangalyammatrimony.com/uploads/<?php echo $profile_images; ?>" class="img-fluid" style="width:150px;border: 2px solid #d4cdcd;padding: 2px;border-radius: 5px;">
                  <?php } else { ?>
                  
                  <img src="https://i.pinimg.com/736x/8b/16/7a/8b167af653c2399dd93b952a48740620.jpg" class="img-fluid" style="width:150px;border: 2px solid #d4cdcd;padding: 2px;border-radius: 5px;">
                  <?php } ?>
                  
                  </td>
            </tr>
            <tr>
              <td scope="row" style="font-size:20px;">பெயர் </td>
              <td style="font-size:20px;"><?php echo $r['name'];?> </td>
            </tr>
            <tr>
              <td scope="row" style="font-size:20px;">பாலினம்   </td>    
              <td style="font-size:20px;"><?php echo $r['gender'];?></td>
            </tr>
            <tr>
              <td scope="row" style="font-size:20px;">பிறந்த தேதி/வயது</td>
              <td style="font-size:20px;"><?php echo date('d-m-Y',strtotime($r['date_of_birth']));?>/<?php echo $r['age'];?></td>
              <td scope="row" style="font-size:20px;">நிறம்  </td>
             <td style="font-size:20px;"> <?php echo $r['complexion'];?> </td>
            </tr>
            <tr>
              <td scope="row" style="font-size:20px;">பிறந்த நேரம் </td>
              <td style="font-size:20px;"><?php echo date('h:i A',strtotime($r['birth_time']));?></td>
              <td  scope="row" style="font-size:20px;">உயரம்   </td>
        <td style="font-size:20px;"> <?php echo $r['height'];?></td>
            </tr>
            <tr>
              <td scope="row" style="font-size:20px;">பிறந்த இடம் </td>
              <td style="font-size:20px;"><?php echo $r['birth_city'];?></td>
              <td scope="row" style="font-size:20px;">தொழில் </td>
              <td style="font-size:20px;"><?php echo $r['occupation'];?></td>
            </tr>
            <tr>
            <td scope="row" style="font-size:20px;">திருமண நிலை </td>
            <td style="font-size:20px;"><?php echo $r['maritalstatus'];?></td> 
            <td style="font-size:20px;"> வேலை செய்யும் நிறுவனத்தின்  பெயர்    </td>
            <td style="font-size:20px;"><?php echo $r['company_name'];?></td>
            </tr>
            <tr>
              <td scope="row" style="font-size:20px;">கல்வி விவரம்  </td>
              <td style="font-size:20px;"><?php echo $r['education'];?></td>
              <td style="font-size:20px;"> வேலை  செய்யும்  ஊர்</td>
                <td style="font-size:20px;"><?php echo $work_city;?></td>
            </tr>
         <tr>
          <td scope="row" style="font-size:20px;">தந்தை பெயர் </td>
          <td style="font-size:20px;"><?php echo $r['father_name'];?></td>
          <td  style="font-size:20px;" scope="row">மாத வருமானம் </td>
              <td style="font-size:20px;"><?php echo $r['currency_value'];?></td>
        </tr>
        <tr>
          <td scope="row" style="font-size:20px;">தாய் பெயர் </td>
          <td style="font-size:20px;"><?php echo $r['mother_name'];?></td>
          <td style="font-size:20px;" scope="row">மாவட்டம் , ஊர்</td>
          <td style="font-size:20px;"><?php echo $city;?>, <?php echo $r['village'];?></td>
        </tr>
        <tr>
          <td style="font-size:20px;">உடன் பிறந்தவர்கள் </td>
          <td style="font-size:20px;"><?php echo $r['no_of_siblings'];?></td>
          <td style="font-size:20px;" scope="row">Gold விவரங்கள் </td>
          <td style="font-size:20px;"><?php echo $r['gold_details'];?></td>
        </tr>
        <tr>
          <td style="font-size:20px;">உடன் பிறந்தவர்கள் திருமண நிலை </td>
          <td style="font-size:20px;"><?php echo $r['no_of_siblings_married'];?></td>
          <td style="font-size:20px;" >எதிர்பார்ப்பு விவரங்கள் </td>
          <?php if(is_numeric($r['expectation'])==1){
              $expectation1= explode('||',$r['expectation']);
                $expec=count($expectation1);
           for($i=0;$i<$expec;$i++) {
             $expectation= $this->db->where('id',$expectation1[$i])->where('status',1)->get('expectation')->row()->name;?>
              
         
          <td style="font-size:20px;"><b><?php echo $expectation;?></b></td>
          <?php }}else{?>
           <td style="font-size:20px;"><b><?php echo $r['expectation'];?></b></td>
          <?php }?>
         
        </tr>
         <tr>
          <td style="font-size:20px;">தந்தை குலம்      </td>
          <td style="font-size:20px;"> <?php echo $subcaste;?> </td>
        </tr>
        <tr>
          <td style="font-size:20px;">தாய் குலம்  </td>
          <td style="font-size:20px;"> <?php echo $mother_subcaste;?> </td>
        </tr>
        <tr>
          <td style="font-size:20px;">சொத்து விவரம் <span>:</span></td>
          <td style="font-size:20px;"><?php echo $assets;?></td>
        </tr>
        
         <tr>
        <td style="font-size:20px;">ராசி </td>
        <td style="font-size:20px;"><?php echo $raasi;?></td>
      </tr>
      
      
      <tr>
       <td style="font-size:20px;" scope="row">லக்னம் <span> : </span></td>
      <td style="font-size:20px;"><?php echo $r['laknam'];?></td> 
        <td style="font-size:20px;">நட்சத்திரம் <span> : </span></td>
      <td style="font-size:20px;"><?php echo $star;?></td>
      </tr>
      <tr>
           <td style="font-size:20px;" scope="row">தோஷம் <span> : </span></td>
         <td style="font-size:20px;" ><?php echo $dosham;?></td>
         <td  style="font-size:20px;" scope="row"> Dasa இருப்பு<span> : </span></td>
        <td style="font-size:20px;"><?php echo $r['dasa'];?></td>
      </tr>
      
      <tr>
        <td  style="font-size:20px;" scope="row">வருடம் <span> : </span></td>
        <td style="font-size:20px;"><?php echo $r['birth_year'];?></td>
      </tr>
      <tr>
        <td  style="font-size:20px;" scope="row">மாதம் <span> : </span></td>
        <td style="font-size:20px;"><?php echo $r['birth_month'];?></td>
         <td  style="font-size:20px;" scope="row">நாள் <span> : </span></td>
        <td style="font-size:20px;"><?php echo $r['birth_date'];?></td>
          </tr>
      
          </tbody>
        </table>
      </div>
       
   
   </div>
   <br><br>  
   </div>
   
   <br><br> <br> <br><br> <br><br> <br>
 
<!-- <br><br> <br> -->
<!--<table class="table" style="position: fixed;">-->
<!--          <tbody>-->
<!--            <tr>-->
<!--              <td scope="row" style="font-size:20px;position: fixed;">Profile ID   </td>-->
<!--              <td style="font-size:20px;position: fixed;"> <?php echo $r['userid'];?> </td>-->
<!--            </tr>-->
<!--            <tr>-->
<!--              <td scope="row" style="font-size:20px;position: fixed;">பெயர் </td>-->
<!--              <td style="font-size:20px;position: fixed;"><?php echo $r['name'];?> </td>-->
<!--            </tr>-->
<!--            </tbody>-->
<!--</table>-->
<br>
<?php
$horoscope = $this->db->where('member_id',$r['id'])->get('member_horoscope')->result_array();
if($horoscope) {
    foreach($horoscope as $row) {
        $rasi_1 = explode('||',$row['rasi_1']);
        $rasi_2 = explode('||',$row['rasi_2']);
        $rasi_3 = explode('||',$row['rasi_3']);
        $rasi_4 = explode('||',$row['rasi_4']);
        $rasi_5 = explode('||',$row['rasi_5']);
        $rasi_6 = explode('||',$row['rasi_6']);
        $rasi_7 = explode('||',$row['rasi_7']);
        $rasi_8 = explode('||',$row['rasi_8']);
        $rasi_9 = explode('||',$row['rasi_9']);
        $rasi_10 = explode('||',$row['rasi_10']);
        $rasi_11 = explode('||',$row['rasi_11']);
        $rasi_12 = explode('||',$row['rasi_12']);
        $amsam_1 = explode('||',$row['amsam_1']);
        $amsam_2 = explode('||',$row['amsam_2']);
        $amsam_3 = explode('||',$row['amsam_3']);
        $amsam_4 = explode('||',$row['amsam_4']);
        $amsam_5 = explode('||',$row['amsam_5']);
        $amsam_6 = explode('||',$row['amsam_6']);
        $amsam_7 = explode('||',$row['amsam_7']);
        $amsam_8 = explode('||',$row['amsam_8']);
        $amsam_9 = explode('||',$row['amsam_9']);
        $amsam_10 = explode('||',$row['amsam_10']);
        $amsam_11 = explode('||',$row['amsam_11']);
        $amsam_12 = explode('||',$row['amsam_12']);
    }
}

?>

<div class="col-md-6 rasi">

 

  <table class="table table-bordered" cellpadding="0" cellspacing="0" border="0" align="center" width="100%">
    <tbody>
        <tr>
              <td scope="row" style="font-size:20px;border:none;text-align:left;height:5px;">Profile ID   </td>
              <td style="font-size:20px;border:none;text-align:left;height:5px;"> <?php echo $r['mid'];?> </td>
          </tr>
          <tr>
             <td scope="row" style="font-size:20px;border:none;text-align:left;height:5px;">பெயர் </td>
             <td style="font-size:20px;border:none;text-align:left;height:5px;"><?php echo $r['name'];?> </td>
          </tr>
        <tr>
      <td id="rTD1" width="25%" class="tblLight">
         <?php if($rasi_12){
       $count12 = count($rasi_12);
      if($count12 > 0) {
          for($i=0;$i<$count12;$i++) {
              echo $rasi_12[$i]; echo '<br>';
          }
      }
      } ?> 
     <div id="rBox12"></div></td>
      <td width="25%" id="rTD2" class="tblLight">
    <?php if($rasi_1){
       $count1 = count($rasi_1);
      if($count1 > 0) {
          for($i=0;$i<$count1;$i++) {
              echo $rasi_1[$i]; echo '<br>';
          }
      }
      } ?>      
    <div id="rBox1"></div></td>
      <td width="25%" id="rTD3" class="tblLight">
          <?php if($rasi_2){
       $count2 = count($rasi_2);
      if($count2 > 0) {
          for($i=0;$i<$count2;$i++) {
              echo $rasi_2[$i]; echo '<br>';
          }
      }
      } ?>
          <div id="rBox2"></div></td>
      <td width="25%" id="rTD4" class="tblLight">
          <?php if($rasi_3){
       $count3 = count($rasi_3);
      if($count3 > 0) {
          for($i=0;$i<$count3;$i++) {
              echo $rasi_3[$i]; echo '<br>';
          }
      }
      } ?>
          <div id="rBox3"></div></td>
    </tr>
    <tr>
      <td id="rTD12" class="tblLight"><?php if($rasi_11){
       $count11 = count($rasi_11);
      if($count11 > 0) {
          for($i=0;$i<$count11;$i++) {
              echo $rasi_11[$i]; echo '<br>';
          }
      }
      } ?><div id="rBox11"> </div></td>
      <td colspan="2" rowspan="2" align="center" style="vertical-align:middle;"><h3 class="nomargin" style="font-weight: 800;">ராசி</h3></td>
      <td id="rTD5" class="tblLight">
          <?php if($rasi_4){
       $count4 = count($rasi_4);
      if($count4 > 0) {
          for($i=0;$i<$count4;$i++) {
              echo $rasi_4[$i]; echo '<br>';
          }
      }
      } ?>
          <div id="rBox4"></div></td>
    </tr>
    <tr>
      <td id="rTD11" class="tblLight">
          <?php if($rasi_10){
       $count10 = count($rasi_10);
      if($count10 > 0) {
          for($i=0;$i<$count10;$i++) {
              echo $rasi_10[$i]; echo '<br>';
          }
      }
      } ?>
          <div id="rBox10"></div></td>
      <td id="rTD6" class="tblLight">
          <?php if($rasi_5){
       $count5 = count($rasi_5);
      if($count5 > 0) {
          for($i=0;$i<$count5;$i++) {
              echo $rasi_5[$i]; echo '<br>';
          }
      }
      } ?>
          <div id="rBox5"></div></td>
    </tr>
    <tr>
      <td id="rTD10" class="tblLight">
          <?php if($rasi_9){
       $count9 = count($rasi_9);
      if($count9 > 0) {
          for($i=0;$i<$count9;$i++) {
              echo $rasi_9[$i]; echo '<br>';
          }
      }
      } ?>
          <div id="rBox9"></div></td>
      <td id="rTD9" class="tblLight">
          <?php if($rasi_8){
       $count8 = count($rasi_8);
      if($count8 > 0) {
          for($i=0;$i<$count8;$i++) {
              echo $rasi_8[$i]; echo '<br>';
          }
      }
      } ?>
          <div id="rBox8"></div></td>
      <td id="rTD8" class="tblLight">
          <?php if($rasi_7){
       $count7 = count($rasi_7);
      if($count7 > 0) {
          for($i=0;$i<$count7;$i++) {
              echo $rasi_7[$i]; echo '<br>';
          }
      }
      } ?>
          <div id="rBox7"></div></td>
      <td id="rTD7" class="tblLight">
          <?php if($rasi_6){
       $count6 = count($rasi_6);
      if($count6 > 0) {
          for($i=0;$i<$count6;$i++) {
              echo $rasi_6[$i]; echo '<br>';
          }
      }
      } ?>
          <div id="rBox6"></div></td>
    </tr>
  </tbody>
</table>

</div>

<br><br>
<div class="col-md-6 amsam">
  <!--Amsam-->
  <!--Rassi-->
  <table class="table table-bordered" cellpadding="0" cellspacing="0" border="0" align="center" width="100%">
    <tbody><tr>

      <td width="25%" id="aTD1">
          <?php if($amsam_12){
       $count12 = count($amsam_12);
      if($count12 > 0) {
          for($i=0;$i<$count12;$i++) {
              echo $amsam_12[$i]; echo '<br>';
          }
      }
      } ?>
          <div id="aBox12"></div></td>
      <td width="25%" id="aTD2">
          <?php if($amsam_1){
       $count1 = count($amsam_1);
      if($count1 > 0) {
          for($i=0;$i<$count1;$i++) {
              echo $amsam_1[$i]; echo '<br>';
          }
      }
      } ?>
          <div id="aBox1"></div></td>
      <td width="25%" id="aTD3">
          <?php if($amsam_2){
       $count2 = count($amsam_2);
      if($count2 > 0) {
          for($i=0;$i<$count2;$i++) {
              echo $amsam_2[$i]; echo '<br>';
          }
      }
      } ?>
          <div id="aBox2"></div></td>
      <td width="25%" id="aTD4">
          <?php if($amsam_3){
       $count3 = count($amsam_3);
      if($count3 > 0) {
          for($i=0;$i<$count3;$i++) {
              echo $amsam_3[$i]; echo '<br>';
          }
      }
      } ?>
          <div id="aBox3"></div></td>
    </tr>
    <tr>
      <td id="aTD12">
          <?php if($amsam_11){
       $count11 = count($amsam_11);
      if($count11 > 0) {
          for($i=0;$i<$count11;$i++) {
              echo $amsam_11[$i]; echo '<br>';
          }
      }
      } ?>
          <div id="aBox11"></div></td>
      <td colspan="2" rowspan="2" align="center" style="vertical-align:middle;"><h3 class="nomargin" style="font-weight: 800;">அம்சம்</h3></td>
      <td id="aTD5">
          <?php if($amsam_4){
       $count4 = count($amsam_4);
      if($count4 > 0) {
          for($i=0;$i<$count4;$i++) {
              echo $amsam_4[$i]; echo '<br>';
          }
      }
      } ?>
          <div id="aBox4"></div></td>
    </tr>
    <tr>
      <td id="aTD11">
          <?php if($amsam_10){
       $count10 = count($amsam_10);
      if($count10 > 0) {
          for($i=0;$i<$count10;$i++) {
              echo $amsam_10[$i]; echo '<br>';
          }
      }
      } ?>
          <div id="aBox10"></div></td>
      <td id="aTD6">
          <?php if($amsam_5){
       $count5 = count($amsam_5);
      if($count5 > 0) {
          for($i=0;$i<$count5;$i++) {
              echo $amsam_5[$i]; echo '<br>';
          }
      }
      } ?>
          <div id="aBox5"></div></td>
    </tr>
    <tr>
      <td id="aTD10">
          <?php if($amsam_9){
       $count9 = count($amsam_9);
      if($count9 > 0) {
          for($i=0;$i<$count9;$i++) {
              echo $amsam_9[$i]; echo '<br>';
          }
      }
      } ?>
          <div id="aBox9"></div></td>
      <td id="aTD9">
          <?php if($amsam_8){
       $count8 = count($amsam_8);
      if($count8 > 0) {
          for($i=0;$i<$count8;$i++) {
              echo $amsam_8[$i]; echo '<br>';
          }
      }
      } ?>
          <div id="aBox8"></div></td>
      <td id="aTD8">
          <?php if($amsam_7){
       $count7 = count($amsam_7);
      if($count7 > 0) {
          for($i=0;$i<$count7;$i++) {
              echo $amsam_7[$i]; echo '<br>';
          }
      }
      } ?>
          <div id="aBox7"></div></td>
      <td id="aTD7">
          <?php if($amsam_6){
       $count6 = count($amsam_6);
      if($count6 > 0) {
          for($i=0;$i<$count6;$i++) {
              echo $amsam_6[$i]; echo '<br>';
          }
      }
      } ?>
          <div id="aBox6"></div></td>
    </tr>
  </tbody></table>

</div>
<?php } ?>
</div>
</div>
</div>
</section>
</body>
</html>
