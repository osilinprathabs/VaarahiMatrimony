
<div class="rightpanel">
      <ul class="breadcrumbs">
        <li><a href="<?php echo base_url();?>dashboard"><i class="iconfa-home"></i></a>       <span class="separator"></span></li>
        <li><a href="<?php echo base_url();?>lead">Analysis</a> <span class="separator"></span></li>
        
      </ul>   
  <div class="maincontent">
        <div class="maincontentinner">
          <div class="widget">
            <div class="widgetcontent">
              <div class="row-fluid">
                <div class="span6">

<?php
    echo $this->gcharts->PieChart('Foods')->outputInto('food_div');
    echo $this->gcharts->div(600,500);

    if($this->gcharts->hasErrors())
    {
        echo $this->gcharts->getErrors();
    }?>
</div>
  <div class="span6">
<?php
    echo $this->gcharts->ColumnChart('Inventory')->outputInto('inventory_div');
    echo $this->gcharts->div(500,400);

    if($this->gcharts->hasErrors())
    {
        echo $this->gcharts->getErrors();
    }?>



</div> 



