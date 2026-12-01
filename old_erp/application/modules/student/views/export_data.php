<?= Modules::run('breadcrumb/breadCrumb');
            $this->db->order_by('id','DESC');
$sessions = $this->db->get_where('sessions');
// batch name select query
         $this->db->order_by('batch_name');   
$batch = $this->db->get_where('batch_name');  
// class select query
            $this->db->order_by('class_name');   
$classess = $this->db->get_where('class_name');  
?>
<div class="container-fluid">
        <?php if(isset($flash)){ echo $flash; }?>
<div class="row">
    <div class="col-md-12">
        <div class="card border-left-primary shadow mb-4 border-radius-0">
    <div class="card-header py-3">
        <h5 class="m-0 text-danger"><?=$heading;?></h5>
    </div>
    
      <div class="card-body">
       <form action="student/ExportStudentFiltteredData" method="post">
       <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" value="<?=$this->security->get_csrf_hash();?>">
      <div class="row">
          <div class="col-md-12">
              <button class="btn btn-danger pull-right" type="submit" ><i class="fas fa-fw fa-download"></i> Export</button>
          </div>
      </div>
      <div class="row">
          <div class="col-md-4">
          <div class="form-group">
                  <label for=""> Select Session Year</label>
                  <select name="session_id" class="form-control form-control-select drop-box" >
                   <option value="">Please Select Session</option>
                   <?php foreach($sessions->result() as $key => $session): ?>
                   <option value="<?=$session->id;?>" > <?=$session->sess_year;?></option>
                   <?php endforeach;?>
               </select>
              </div>
          </div>
          <div class="col-md-4">
              <div class="form-group">
                  <label for=""> Select Batch</label>
                  <select name="batch_id" class="form-control form-control-select drop-box" >
                   <option value="">Please Select Batch</option>
                   <?php foreach($batch->result() as $key => $batchs): ?>
                   <option value="<?=$batchs->id;?>" > <?=$batchs->batch_name;?></option>
                   <?php endforeach;?>
               </select>
              </div>
          </div>
          <div class="col-md-4">
              <div class="form-group">
                  <label for=""> Select Class</label>
                  <select name="class_id" class="form-control form-control-select drop-box" >
                   <option value="">Please Select Class</option>
                   <?php foreach($classess->result() as $key => $class_name): ?>
                   <option value="<?=$class_name->id;?>" > <?=$class_name->class_name;?></option>
                   <?php endforeach;?>
               </select>
              </div>
          </div>
      </div>
       </form>
       <div class="row">
           <div class="col-md-12">
               <div class="printStudentRecord">
                   
               </div>
           </div>
       </div>
    </div>
   
</div>
    </div>
</div>
</div>
<script>

</script>