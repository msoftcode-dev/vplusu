<?= Modules::run('breadcrumb/breadCrumb') ?>
<div class="container-fluid">
    <?php if(isset($flash)) { echo $flash; } ?>
    <div class="row">
<div class="col-md-12">
    <div class="card border-left-danger shadow h-100">
    <div class="card-header">
            <h4 class="m-0 font-weight-bold text-success"><?=$heading ?></h4>
            <p class="text-success margin-0">add new teacher</p>
             <div class="clearfix"></div>
        </div>	
   <?=form_open("staff/create/{$id}",['id'=>'createStaff']);?>  
        <div class="card-body">
        <div class="">                
   <fieldset>
 <p style="" class="text-danger">Please, fill all this form and  add a new teacher.</p>
  <div class="row">
      <div class="col-md-3">
          <div class="form-group">
              <label for="stafFilelds">Teacher Name</label>
              <input type="text" name="staff_name" value="<?=$staff_name;?>" class="form-control form-control-user" placeholder="Write Teacher Full Name" required>
          </div>
      </div>
      <div class="col-md-3">
          <div class="form-group">
              <label for="stafFilelds">Designation</label>
              <input type="text" name="designation" value="<?=$designation;?>" class="form-control form-control-user" placeholder="Type Teacher's Designation" required>
          </div>
      </div>
      <div class="col-md-3">
          <div class="form-group">
              <label for="stafFilelds">Qualification</label>
              <input type="text" name="qualification" value="<?=$qualification;?>" class="form-control form-control-user" placeholder="Type Teacher's Qualification" required>
          </div>
      </div>
      <div class="col-md-3">
        <div class="form-group">
             <label>Select Staff Status</label>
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
     <div class="col-md-6 multi">
          <div class="form-group MultiSelectForm">
              <label for="">Choose Subjects</label>
              <select name="subjects[]" id="MultiSelct" multiple data-placeholder="Select Teacher's Subjects" class="form-control form-control-select">
                 
                  <?php $subject = $this->db->get('subject'); ?>
                  <?php if($subject->num_rows()>0){ ?>
                  <?php foreach($subject->result() as $key => $subjected): ?>
                  <?php if(is_numeric($id) and $subjects != NULL){ ?>
                      <option value="<?=$subjected->id;?>" <?php if(in_array($subjected->id, $subjects)){ echo 'selected="selected"';} ?> ><?=$subjected->subject_name;?></option>
                  <?php }else{ ?>
                      <option value="<?=$subjected->id;?>"  ><?=$subjected->subject_name;?></option>
                  <?php } ?>
                  
                  <?php endforeach;?>
                  <?php } ?>
              </select>
          </div>
      </div>
      <div class="col-md-6">
          <div class="form-group MultiSelectForm">
              <label for="">Choose Periods</label>
              <select name="periods[]" id="MultiSelctPeriod" multiple data-placeholder="Select Teacher's Bells" class="form-control form-control-select">
                  <?php $bells = $this->db->get('erp_bells'); ?>
                  <?php if($bells->num_rows()>0){ ?>
                  <?php foreach($bells->result() as $key => $bell): ?>
                  <?php $arr = explode(",",$bell->bell_timing);?>
                  <?php if(is_numeric($id) and $periods != NULL){ ?>
                   <option value="<?=$bell->id;?>" <?php if(in_array($bell->id,$periods)){ echo 'selected="selected"';} ?> ><?=$bell->bell_name;?> (<?=$arr[0]." To ". $arr[1];?>)</option>
                  <?php }else{ ?> 
                   <option value="<?=$bell->id;?>" ><?=$bell->bell_name;?> (<?=$arr[0]." To ". $arr[1];?>)</option>
                  <?php }?>
                 
                  <?php endforeach;?>
                  <?php } ?>
              </select>
          </div>
      </div>
  </div>
  <div class="row">
     <div class="col-md-6 multi">
          <div class="form-group MultiSelectForm">
              <label for="">Choose Classes</label>
              <select name="classes[]" id="MultiClass" multiple data-placeholder="Select Classes" class="form-control form-control-select">
                 
                  <?php $class_name = $this->db->get('class_name'); ?>
                  <?php if($class_name->num_rows()>0){ ?>
                  <?php foreach($class_name->result() as $key => $class_val): ?>
                  <?php if(is_numeric($id) and $classes != NULL){ ?>
                      <option value="<?=$class_val->id;?>" <?php if(in_array($class_val->id, $classes)){ echo 'selected="selected"';} ?> ><?=$class_val->class_name;?></option>
                  <?php }else{ ?>
                      <option value="<?=$class_val->id;?>"  ><?=$class_val->class_name;?></option>
                  <?php } ?>
                  
                  <?php endforeach;?>
                  <?php } ?>
              </select>
          </div>
      </div>
      <div class="col-md-6">
          <div class="form-group MultiSelectForm">
              <label for="">Choose Batches</label>
              <select name="batch_names[]" id="MultiBatch" multiple data-placeholder="Select Batches" class="form-control form-control-select">
                  <?php $batch = $this->db->get('batch_name'); ?>
                  <?php if($batch->num_rows()>0){ ?>
                  <?php foreach($batch->result() as $key => $batches): ?>
                  <?php if(is_numeric($id) and $batch_names != NULL){ ?>
                   <option value="<?=$batches->id;?>" <?php if(in_array($batches->id,$batch_names)){ echo 'selected="selected"';} ?> ><?=$batches->batch_name;?></option>
                  <?php }else{ ?> 
                   <option value="<?=$batches->id;?>" ><?=$batches->batch_name;?></option>
                  <?php }?>
                 
                  <?php endforeach;?>
                  <?php } ?>
              </select>
          </div>
      </div>
  </div>
 <div class="row">
     <div class="col-md-12">
  <div class="form-group text-center">
  <button type="submit" class="btn btn-danger" name="submit" value="Submit"><?=$save_btn; ?></button>
  <a href="staff/manage"><button type="button" class="btn btn-secondary">Cancel</button></a>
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
<script>
$(document).ready(function(){
    
    $("#MultiSelct").chosen({no_results_text: "Oops, nothing match!", max_shown_results:10});
    $("#MultiClass").chosen({no_results_text: "Oops, nothing match!", max_shown_results:10});
    $("#MultiBatch").chosen({no_results_text: "Oops, nothing match!", max_shown_results:10});
    $("#MultiSelctPeriod").chosen({no_results_text: "Oops, nothing match!", max_shown_results:9});
})
</script>
<style>
    .MultiSelectForm .chosen-container-multi .chosen-choices {
    height: auto !important;
}
.chosen-container-multi .chosen-choices li.search-choice {
    position: relative;
    margin: 3px 5px 3px 0;
    padding: 7px 15px;
    border: 1px solid #ffc107;
    max-width: 100%;
    border-radius: 25px;
    background: #ffc107;
    background-clip: unset;
    box-shadow: none;
    color: #010101;
    line-height: 13px;
    cursor: default;
}
.chosen-container-multi .chosen-choices li.search-choice .search-choice-close {
    top: 8px;
}
</style>
 