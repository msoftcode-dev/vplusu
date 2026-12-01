<?= Modules::run('breadcrumb/breadCrumb') ?>
            <div class="container-fluid">
<?php if(isset($flash)){echo $flash; }?>
<div class="card border-left-success shadow mb-4">
    <div class="card-header py-3">
        <h4 class="m-0 font-weight-bold text-primary">User Queries</h4>
    </div>
      <div class="card-body">
    <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
                <th>#</th>
                <th>User Name</th>
                <th>Mobile No</th>
                <th>Email</th>
                <th>Subject</th>
                <th>Msg.</th>
                <th>Date</th>

            </thead>
            <tbody>
               <?php if($table_data->num_rows()>0): 
                     $count = 1; 
                foreach($table_data->result() as $key=>$value): ?>
                <tr>
                    <td><?=$count++;?></td>
                    <td><?=$value->name; ?></td>
                    <td><?=$value->mob; ?></td>
                    <td><?=$value->email;?></td>
                    <td><?=$value->subject;?></td>
                    <td><?=$value->text;?></td>
                    <td><?=date('d/m/Y',$value->date_query);?></td>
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
<div class="modal fade bs-example-modal-lg animated flipInY" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" id="staffModal">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content" style="background: transparent;border: none;">
      <div class="modal-header" style="border: none !important;text-align: center !important;color: #fff !important;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" style="">Product Picture</h4>
      </div>
      <div class="modal-body text-center" id="printStaff">
        <img src="" alt="" style="width:80%;box-shadow: 0 0 30px #6f6f6f;" id="showPSpic">
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<script>
$(document).ready(function(){
    $(".getStaffId").click(function(){
    var StaffId = $(this).attr("id");
   var img = "../images/"+StaffId;
        $("#showPSpic").attr('src',img);
        $("#staffModal").modal('show');
});
    });
</script>