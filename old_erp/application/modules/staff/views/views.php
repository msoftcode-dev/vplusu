<?= Modules::run('breadcrumb/breadCrumb') ?>
            <div class="container-fluid">
        <?php 
        if(isset($flash))
        {
        echo $flash;
        }
        ?>
<input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" value="<?=$this->security->get_csrf_hash();?>">
<div class="card border-left-success shadow mb-4">
    <div class="card-header py-3">
        <h4 class="m-0 text-primary"><?=$heading;?></h4>
    </div>
      <div class="card-body">
    <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
                <th>#</th>
                <th>Staff Name</th>
                <th>Designation</th>
                <th>Classes</th>
                <th>Batches</th>
                <th>Status</th>
                <th>Action</th>

            </thead>
            <tbody>
               <?php if($table_data->num_rows()>0): 
                     $count = 1; 
                foreach($table_data->result() as $key=>$value): ?>
                <tr>
                    <td><?=$count++;?></td>
                    <td><?=$value->staff_name; ?></td>
                    <td><?=$value->designation; ?></td>
                    <td>
                    <?php $class_name = $this->db->get('class_name'); ?>
                    <?php if($class_name->num_rows()>0){ ?>
                    <?php foreach($class_name->result() as $key => $class_val): ?>
                    <?php if($value->classes != "N;"){ ?>
                        <?php if(in_array($class_val->id, unserialize($value->classes))){ echo "<span class='badge badge-danger'>".$class_val->class_name."</span>";} ?>
                    <?php }?>
                    
                    <?php endforeach;?>
                    <?php } ?>
                    </td>
                    <td>
                    <?php $batch_name = $this->db->get('batch_name'); ?>
                    <?php if($batch_name->num_rows()>0){ ?>
                    <?php foreach($batch_name->result() as $key => $batch_val): ?>
                    <?php if($value->batch_names != "N;"){ ?>
                        <?php if(in_array($batch_val->id, unserialize($value->batch_names))){ echo "<span class='badge badge-warning text-black-50'>".$batch_val->batch_name."</span>";} ?>
                    <?php }?>
                    
                    <?php endforeach;?>
                    <?php } ?>
                    </td>
                    <td><?php if($value->status==1){
                    echo '<button class="btn btn-success ">Active</button>';
                    }else{
                    echo '<button class="btn btn-danger">Disable</button>';
                    } ?></td>
                    <td colspan="2">
                    <a class="icon-containers" href="staff/create/<?=$value->id;?>">
                        <i class="fas fa-fw fa-edit"></i>
                    </a>
                     <?php if($value->classes != "N;"){ ?>
                     <?php if($value->status != "0"){ ?>
                    <a class="icon-containers text-success getStaffId" href="javascript:void(0)" id="<?=$value->id;?>">
                        <i class="fas fa-fw fa-eye"></i>
                    </a> 
                    <?php } } ?>
                    </td>
                </tr>
        <?php endforeach;?>
           <?php else: ?>
           <tr>
               <td colspan="6">No data avilable now</td>

           </tr>
           <?php endif;?>
            </tbody>
        </table>

    </div>
    </div>
</div>
</div>
<input type="hidden" id="uri_seg" value="<?=$uri = $this->uri->segment(1);?>">
<div class="modal fade bs-example-modal-lg animated flipInX" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" id="staffModal">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" style="position: absolute;top: 7px;">Staff Detail</h4>
      </div>
      <div class="modal-body" id="printStaff">
        
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<script>
$(document).ready(function(){
    $(".getStaffId").click(function(){
    var StaffId = $(this).attr("id");
    var data = {csrf_token:$('input[name=csrf_token]').val(),'staff_id':StaffId};
    $.ajax({
        method:"POST",
        url:"staff/getStaffViaAjax",
        data:data,
        dataType:'json',
        beforeSend:function(){
             $(".spinner").fadeIn('slow');
        },
        success:function(data){
            $('input[name=csrf_token]').val(data.token);
             $(".spinner").fadeOut('slow');
             $("#staffModal").modal("show");
             $("#printStaff").html(data.popup);
             
        }
    });
});
    });
</script>