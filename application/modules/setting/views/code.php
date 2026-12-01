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
   <?=form_open("setting/googleAnalytics/{$id}",['id'=>'createStaff']);?>  
        <div class="card-body">              
   <fieldset>
<div class="row">
 <div class="col-lg-12 col-md-12">
   <div class="row">
      <div class="col-md-12">
          <div class="form-group">
              <label for="">Code - Google Analytics</label>
              <textarea name="code" cols="30" rows="10" class="form-control form-text"><?=$code->code;?></textarea>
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
 