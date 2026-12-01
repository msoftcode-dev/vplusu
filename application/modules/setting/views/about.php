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
   <?=form_open("setting/about/{$id}",['id'=>'createStaff']);?>  
        <div class="card-body">              
   <fieldset>
<div class="row">
 <div class="col-lg-12 col-md-12">
  <div class="row">
   <div class="col-md-6">
          <div class="form-group">
              <label for="stafFilelds">Title</label>
              <input type="text" name="title" value="<?=$about->title;?>" class="form-control form-control-user" placeholder="About Us Title" required>
          </div>
      </div>
      <div class="col-md-6">
          <div class="form-group">
             <label>Select Product Status</label>
            <?php
            $extra_data = ['class'=>'form-control form-control-select','required'=>'required'];
            $option = array(
            "1"=>"Active",
            "0"=>"Disable"
            );
            echo form_dropdown('status', $option, $about->status, $extra_data);
            ?>
        </div>
      </div> 
  </div>
   <div class="row">
      <div class="col-md-12">
          <div class="form-group">
              <label for="">About us Content</label>
              <textarea name="text" id="text" cols="30" rows="10" class="form-control form-text"><?=$about->text;?></textarea>
          </div>
      </div>
  </div>
 <div class="row">
     <div class="col-md-12">
  <div class="form-group text-center">
  <button type="submit" class="btn btn-danger" name="submit" value="Submit"><?=$save_btn; ?></button>
  <a href="setting/manage"><button type="button" class="btn btn-secondary">Cancel</button></a>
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
 