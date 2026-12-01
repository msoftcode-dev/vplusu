<?= Modules::run('breadcrumb/breadCrumb'); $this->load->library('encrypt'); ?>
<div class="container-fluid">
<?php if(isset($flash)) { echo $flash; }?>
<div class="row">
<div class="col-md-12">
    <div class="card border-left-success shadow mb-4">
        <div class="card-header py-3">
            <h4 class="title"><?=$heading;?></h4>
        </div>
        <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <th>#</th>
                    <th>Structure Name</th>
                    <th>Batch/Program</th>
                    <th>Course</th>
                    <th>Fees</th>
                    <th>Last Date</th>
                    <th>Fine</th>
                    <th>Session Year</th>
                    <th>Status</th>
                    <th>Action</th>

                </thead>
                <tbody>
                   <?php if($account->num_rows()): 
                         $count = 1; 
                    foreach($account->result() as $accounts): ?>
                    <tr>
                        <td><?=$count++;?></td>
                        <td><?=$accounts->structure_name; ?></td>
                        <td><?=$accounts->batch_name; ?></td>
                        <td><?=$accounts->course_name; ?></td>
                        <td><?=$accounts->fee_amount; ?></td>
                        <td><?=date('d/m/Y',strtotime($accounts->fee_last_date)); ?></td>
                        <td><?=$accounts->fine_amount; ?></td>
                        <td><?=$accounts->fee_session; ?></td>
                        <?php $encrypt_id = $this->encrypt->encode($accounts->id.','.SUPPORT_ENCRYPT_VALS); ?>
                        <td><?php if($accounts->status==1){
                        echo '<button class="btn btn-success ">Active</button>';
                        }else{
                        echo '<button class="btn btn-danger">Disable</button>';
                        } ?></td>
                        <td colspan="2">
                        <a class="icon-containers" href="account/create_fee_structure/<?=$encrypt_id;?>">
                            <i class="fas fa-fw fa-edit"></i>
                        </a>
                        </td>
                    </tr>
            <?php endforeach;?>
               <?php else: ?>
               <tr>
                   <td colspan="10">No data avilable now</td>

               </tr>
               <?php endif;?>
                </tbody>
            </table>

        </div>
        </div>
    </div>
</div>
</div>
</div>
<input type="hidden" id="uri_seg" value="<?=$uri = $this->uri->segment(1);?>">