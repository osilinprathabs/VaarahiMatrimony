<?php $this->load->view('includes/header');?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<section class="basic-search">
  <div class="container">
    <div class="row">
    <div class="col-md-8 basic-form">
     <form class="form-horizontal" method="post" action="<?php echo base_url();?>basic_search/reports">
      <div class="form-group">
        <label class="control-label col-sm-2" for="Age">Age:</label>
        <div class="col-sm-10">
          <div class="row">
              <div class="col-md-2">
                  <select class="form-control" id="min_age" name="min_age">
                      <?php for($i=18;$i<=65;$i++) { ?>
                    <option value="<?php echo $i; ?>"><?php echo $i;?></option>
                    <?php } ?>
                  </select>
              </div>
              <div class="col-md-1" style="maargin-top:6px;">
                  <span >to</span>
              </div>
              <div class="col-md-2">
                  <select class="form-control" id="max_age" name="max_age">
                    <?php for($i=18;$i<=65;$i++) { ?>
                    <option value="<?php echo $i; ?>"><?php echo $i;?></option>
                    <?php } ?>
                  </select>
              </div>
              
          </div>
        </div>
        <div id="age_check"></div>
      </div>
      
      <div class="form-group">
        <label class="control-label col-sm-2" for="height">Height:</label>
        <div class="col-sm-10">
          <div class="row">
              <div class="col-md-4">
                  <?php $height=$this->db->get('height')->result_array();?>
				 <select class="form-control" name="min_height" id="min_height" required>
				 <?php 
				  foreach ($height as $row) {
				 ?>
				 <option value="<?php echo $row['height'];?>"><?php echo $row['height'];?></option>
				 <?php } ?>
				 </select>
              </div>
              <div class="col-md-1">
                  <span>to</span>
              </div>
              <div class="col-md-4">
                  <select class="form-control" name="max_height" id="max_height" required>
				 <?php 
				  foreach ($height as $row) {
				 ?>
				 <option value="<?php echo $row['height'];?>"><?php echo $row['height'];?></option>
				 <?php } ?>
				 </select>
              </div>
          </div>
        </div>
      </div>
      
      <div class="form-group">
        <label class="control-label col-sm-2" for="email">Marital Status:</label>
        <div class="col-sm-10">
          <div class="row">
              <div class="col-md-12">
                <select multiple="multiple" name="marital_status[]" id="marital_status" style="width:100%;">
                    <option value="Any">Any</option>
                    <option value="Never Married">Never Married</option>
                    <option value="Windowed">Windowed</option>
                    <option value="Awaiting Divorce">Awaiting Divorce</option>
                    <option value="Divorced">Divorced</option>
                    <option value="Annuled">Annuled</option>
                  </select>
              </div>
          </div>
        </div>
      </div>
      
      <div class="form-group">
        <label class="control-label col-sm-2" for="email">Subcaste:</label>
        <div class="col-sm-10">
          <div class="row">
              <div class="col-md-12">
                  <?php $subcaste=$this->db->where('status',1)->get('subcaste')->result_array();?>
                <select multiple="multiple" name="subcaste[]" id="subcaste" required style="width:100%;">
                    <option value="Any">Any</option>
                    <?php 
                    foreach ($subcaste as $row) {
                    ?>
                    <option value="<?php echo $row['id'];?>"><?php echo $row['subcaste'];?></option>
                    <?php } ?>
                  </select>
              </div>
          </div>
        </div>
      </div>
      
      <div class="form-group">
        <label class="control-label col-sm-2" for="email">Dosham:</label>
        <div class="col-sm-10">
          <div class="row">
              <div class="col-md-12">
                  <?php $religion=$this->db->where('status',1)->get('dosham')->result_array();?>
                <select multiple="multiple" name="dosham[]" id="dosham" required style="width:100%;">
                    <option value="Any">Any</option>
                    <?php 
                    foreach ($religion as $row) {
                    ?>
                    <option value="<?php echo $row['id'];?>"><?php echo $row['dosham'];?></option>
                    <?php } ?>
                  </select>
              </div>
          </div>
        </div>
      </div>
      
      
      <div class="form-group">
        <label class="control-label col-sm-2" for="email">Raasi:</label>
        <div class="col-sm-10">
          <div class="row">
              <div class="col-md-12">
                  <?php $raasi=$this->db->where('status',1)->get('raasi')->result_array();?>
                <select multiple="multiple" name="raasi[]" id="raasi" required style="width:100%;">
                    <option value="Any">Any</option>
                    <?php 
                    foreach ($raasi as $row) {
                    ?>
                    <option value="<?php echo $row['id'];?>"><?php echo $row['name'];?></option>
                    <?php } ?>
                  </select>
              </div>
          </div>
        </div>
      </div>
      
      
      <div class="form-group">
        <label class="control-label col-sm-2" for="email">Star:</label>
        <div class="col-sm-10">
          <div class="row">
              <div class="col-md-12">
                  <?php $star=$this->db->where('status',1)->get('star')->result_array();?>
                <select multiple="multiple" name="star[]" id="star" required style="width:100%;">
                    <option value="Any">Any</option>
                    <?php 
                    foreach ($star as $row) {
                    ?>
                    <option value="<?php echo $row['id'];?>"><?php echo $row['name'];?></option>
                    <?php } ?>
                  </select>
              </div>
          </div>
        </div>
      </div>
      
       
            
      
      <div class="text-center form-group">
          <button type="submit" class="btn btn-danger"> Search</button>
      </div>
     
    </form>
   </div>
  </div>
</div>
</section>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    
   $(document).ready(function() {
    $('#marital_status').select2();
    $('#dosham').select2();
    $('#raasi').select2();
    $('#star').select2();
    $('#subcaste').select2();
}); 
</script>