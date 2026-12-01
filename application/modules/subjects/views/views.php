<?= Modules::run('breadcrumb/breadCrumb') ?>
            <div class="container-fluid">
<?php if(isset($flash)){echo $flash; }?>
<div class="card border-left-warning shadow mb-4">
    <div class="card-header py-3">
        <h4 class="m-0 font-weight-bold text-primary"><?=$heading;?> <a href="javascript:void(0);" class="pull-right addSubject" data-toggle="modal"><i class="fas fa-fw fa-plus fa-lg"></i></a></h4>
    </div>
      <div class="card-body">
    <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
                <th>#</th>
                <th>Subject Name</th>
                <th>Status</th>
                <th>Action</th>

            </thead>
            <tbody>
               <?php if($table_data->num_rows()>0): 
                     $count = 1; 
                foreach($table_data->result() as $key=>$value): ?>
                <tr>
                    <td><?=$count++;?></td>
                    <td><?=$value->subject_name;?></td>
                    <td><?php if($value->status==1){
                    echo '<button class="btn btn-success ">Active</button>';
                    }else{
                    echo '<button class="btn btn-danger">Disable</button>';
                    } ?></td>
                    <td colspan="2">
                    <a class="icon-containers" href="subjects/create/<?=$value->id;?>">
                        <i class="fas fa-fw fa-edit"></i>
                    </a>
                    <a class="icon-containers" onclick="return confirm('Are you sure you want Delete this ?')" href="subjects/delete_row/<?=$value->id; ?>">
                        <i class="fas fa-trash text-danger"></i>
                    </a>            
                    </td> 
                </tr>
        <?php endforeach;?>
           <?php else: ?>
           <tr>
               <td colspan="4">No data avilable now</td>

           </tr>
           <?php endif;?>
            </tbody>
        </table>

    </div>
    </div>
</div>
</div>
<!--add batch modal-->
  <div id="costumModal21" class="modal" data-easein="perspectiveUpIn" tabindex="-1" role="dialog" aria-labelledby="costumModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                            ×
                        </button>
                        <h4 class="modal-title">
                            Add New Subject
                        </h4>
                    </div>
                    <div class="modal-body">
                        <form action="" id="addSubject" class="my-form">
                        <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" value="<?=$this->security->get_csrf_hash();?>">
                            <div class="row">
                                <div class=" offset-1 col-md-10">
                                    <div class="form-group">
                                    <label for="" id="subject_label">Subject Name</label>
                                    <input type="text" name="subject_name" id="subject_name" class="form-control" placeholder="Enter Subject Name">
                                </div>
                                </div>
                                <div class=" offset-1 col-md-10">
                                    <div class="form-group">
                                    <label for="" id="status_label">Status</label>
                                    <select name="status" id="status" class="form-control-select form-control">
                                        <option value="">Select Status</option>
                                        <option value="1">Active</option>
                                        <option value="2">Deactive</option>
                                    </select>
                                </div>
                                </div>
                                <div class=" offset-4 col-md-4 text-center">
                                    <button type="submit" class="btn btn-danger save_btn">Save</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

<!--add batch modal-->
<input type="hidden" id="uri_seg" value="<?=$uri = $this->uri->segment(1);?>">
