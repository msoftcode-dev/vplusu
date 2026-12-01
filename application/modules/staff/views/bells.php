<?= Modules::run('breadcrumb/breadCrumb') ?>
 <div class="container-fluid">
<?php if(isset($flash)){echo $flash;}?>
<div class="card border-left-success shadow mb-4">
    <div class="card-header py-3">
        <h5 class="m-0 text-primary"><?=$heading;?> <a href="staff/create_bell" class="pull-right small text-danger"> <i class="fas fa-fw fa-plus"></i> Add New Periods/Bell</a>
        <div class="clearfix"></div></h5>
    </div>
      <div class="card-body">
    <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
                <th>#</th>
                <th>Period/Bell Name</th>
                <th>Period/Bell Timing</th>
                <th>Action</th>

            </thead>
            <tbody>
               <?php if($table_data->num_rows()>0): 
                     $count = 1; 
                foreach($table_data->result() as $key=>$value): ?>
                <tr>
                    <td><?=$count++;?></td>
                    <td><?=$value->bell_name; ?></td>
                    <?php $arr = explode(",",$value->bell_timing); ?>
                    <td><?=$arr[0]." To ". $arr[1]; ?></td>
                    <td colspan="2">
                    <a class="icon-containers" href="staff/create_bell/<?=$value->id;?>">
                        <i class="fas fa-fw fa-edit"></i>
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
<input type="hidden" id="uri_seg" value="<?=$uri = $this->uri->segment(1);?>">