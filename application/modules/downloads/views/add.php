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
   <?=form_open("downloads/create/{$id}",['id'=>'createStaff']);?>  
        <div class="card-body">              
   <fieldset>
<div class="row">
 <div class="col-lg-4 col-md-5">                         
                    <div class="text-center">
                        <p>Upload File</p>
                    <div class="text-center">
                        <div class="row">
                            <div class="col-md-12">
                            <?php
                                  if(is_numeric($id)){
                                      $image2 = $link;
                                      $img_val = $link;
                                  }else
                                  {
                                      $image2 = "No File Choosed";
                                       $img_val = "";
                                  }
                                  ?>    
                             <a id="callModalTab" >
                                 <span class="inner_val" id="prev_link">
                                    <?php if($link==NULL){echo "Please Select File";}else{ echo $image2;}?> 
                                 </span>
                                  </a>
                                   <a class="btn btn-danger sl hider" id="apagar">Remove File</a>
                            <input type="hidden" value="<?=$img_val;?>" class="form-control" id="file_link" name="link">
                            </div>
                        </div>
                    </div>
                    </div>  
 </div>
 <div class="col-lg-8 col-md-7">
  <div class="row">
   <div class="col-md-4">
          <div class="form-group">
              <label for="stafFilelds">Title</label>
              <input type="text" name="title" value="<?=$title;?>" class="form-control form-control-user" placeholder="File title" required>
          </div>
      </div>
      <div class="col-md-4">
          <div class="form-group">
              <label for="stafFilelds">Sort Order</label>
              <input type="text" name="sort" value="<?=$sort;?>" class="form-control form-control-user" placeholder="Sort Order" required>
          </div>
      </div>
      <div class="col-md-4">
        <div class="form-group">
             <label>Select Status</label>
            <?php
            $extra_data = ['class'=>'form-control form-control-select','required'=>'required'];
            $option = array(
            "1"=>"Active",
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
              <label for="">Description</label>
              <textarea name="text" id="text" cols="20" rows="10" class="form-control form-text"><?=$text;?></textarea>
          </div>
      </div>
  </div>
 <div class="row">
     <div class="col-md-12">
  <div class="form-group text-center">
  <button type="submit" class="btn btn-danger" name="submit" value="Submit"><?=$save_btn; ?></button>
  <a href="downloads/manage"><button type="button" class="btn btn-secondary">Cancel</button></a>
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
 