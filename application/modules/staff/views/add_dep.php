<?= Modules::run('breadcrumb/breadCrumb') ?>
<div class="container-fluid">
    <?php if(isset($flash)) { echo $flash; } ?>
    <div class="row">
<div class="col-md-12">
    <div class="card border-left-primary shadow h-100">
    <div class="card-header">
            <h4 class="m-0 font-weight-bold text-danger"><?=$heading ?></h4>
            <p class="text-success margin-0">add department</p>
             <div class="clearfix"></div>
        </div>	
   <?=form_open("staff/create_dep/{$id}");?>  
        <div class="card-body">
        <div class="">                
   <fieldset>
 <p style="" class="text-danger">Please, fill all this form and  add a new department.</p>
  <div class="row">
      <div class="col-md-4">
          <div class="form-group">
              <label for="stafFilelds">Department Name</label>
              <input type="text" name="dep_name" value="<?=$dep_name;?>" class="form-control form-control-user" placeholder="Write Department" required>
          </div>
      </div>
      
  </div>
  <div class="row">
      <div class="col-md-4">
        <div class="form-group">
             <label>Select Department Status</label>
            <?php
            $extra_data = ['class'=>'form-control form-control-select','required'=>'required'];
            $option = array(
            "1"=>"Enable",
            "0"=>"Disable"
            );
            echo form_dropdown('status', $option, $status, $extra_data);
            ?>
        </div>
    </div>
  </div>
 <div class="row">
     <div class="col-md-12">
  <div class="form-group">
  <button type="submit" class="btn btn-danger" name="submit" value="Submit"><?=$save_btn; ?></button>
  <a href="course/manage"><button type="button" class="btn btn-secondary">Cancel</button></a>
</div>
 </div>
 </div>
  </fieldset>
  </div>
</div><!-- Info Tab End---->
<?=form_close();?>
  </div>
</div>
</div>
</div>
 