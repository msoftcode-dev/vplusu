<?= Modules::run('breadcrumb/breadCrumb') ?>
<div class="container-fluid">
    <?php if(isset($flash)) { echo $flash; } ?>
    <div class="row">
<div class="col-md-12">
    <div class="card border-left-primary shadow h-100">
    <div class="card-header">
            <h4 class="m-0 text-danger"><?=$heading ?></h4>
            <p class="text-success margin-0">add periods/bells</p>
             <div class="clearfix"></div>
        </div>	
   <?=form_open("staff/create_bell/{$id}");?>  
        <div class="card-body">
        <div class="">                
   <fieldset>
 <p style="" class="text-danger">Please, fill all this form and  add a new period/bell.</p>
  <div class="row">
      <div class="col-md-4">
          <div class="form-group">
              <label for="stafFilelds">Period/Bell Name</label>
              <input type="text" name="bell_name" value="<?=$bell_name;?>" class="form-control form-control-user" placeholder="Write Period Name" required>
          </div>
      </div>
      
  </div>
  <div class="row">
      <div class="col-md-4">
       <div class="form-group">
              <label for="stafFilelds">Period/Bell Timings From:</label>
              <input type="time" min="9:00" max="18:00" name="bell_timing_from" value="<?=$bell_timing_from;?>" class="form-control form-control-user" placeholder="Write Period Timing" required>
          </div>
    </div>
  </div>
  <div class="row">
      <div class="col-md-4">
       <div class="form-group">
              <label for="stafFilelds">Period/Bell Timings To:</label>
              <input type="time" min="9:00" max="18:00" name="bell_timing_to" value="<?=$bell_timing_to;?>" class="form-control form-control-user" placeholder="Write Period Timing" required>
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
 