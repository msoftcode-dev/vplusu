<?= Modules::run('breadcrumb/breadCrumb') ?>
<div class="container-fluid">
    <?php if(isset($flash)) { echo $flash; } ?>
    <div class="row">
<div class="col-md-12">
    <div class="card border-left-danger shadow h-100">
    <div class="card-header">
            <h4 class="m-0 font-weight-bold text-success"><?=$heading ?></h4>
             <div class="clearfix"></div>
        </div>	
   <?=form_open("subjects/create/{$id}",['id'=>'createStaff']);?>  
        <div class="card-body">              
   <fieldset>
<div class="row">
 <div class="col-lg-6 col-md-5">
  <div class="row">
   <div class="col-md-12">
          <div class="form-group">
              <label for="stafFilelds">Subject Name</label>
              <input type="text" name="subject_name" value="<?=$subject_name;?>" class="form-control form-control-user" placeholder="Enter Subject Name" required>
          </div>
      </div>
  </div>
  <div class="row">
        <div class="col-md-12">
        <div class="form-group">
             <label>Select Status</label>
            <?php
            $extra_data = ['class'=>'form-control form-control-select','required'=>'required'];
            $option = array(
            "1"=>"Active",
            "0"=>"Deactive"
            );
            echo form_dropdown('status', $option, $status, $extra_data);
            ?>
        </div>
    </div>
  </div>
 <div class="row">
     <div class="col-md-12">
     
  <div class="form-group text-center">
  <button type="submit" class="btn btn-danger" name="submit" value="Submit"><?=$save_btn; ?></button>
  <a href="subjects/manage"><button type="button" class="btn btn-secondary">Cancel</button></a>
</div>
 </div>
 </div>
    </div>
       </div>
  </fieldset>
</div><!-- Info Tab End---->
<?=form_close();?>
  </div>
</div>
</div>
</div>
 