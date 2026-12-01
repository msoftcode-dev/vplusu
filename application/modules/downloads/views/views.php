<?= Modules::run('breadcrumb/breadCrumb') ?>
            <div class="container-fluid">
<?php if(isset($flash)){echo $flash; }?>
<div class="card border-left-success shadow mb-4">
    <div class="card-header py-3">
        <h4 class="m-0 font-weight-bold text-primary">Downloads</h4>
    </div>
      <div class="card-body">
    <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
                <th>#</th>
                <th>File Link</th>
                <th>Sort</th>
                <th>Status</th>
                <th>Action</th>

            </thead>
            <tbody>
               <?php if($table_data->num_rows()>0): 
                     $count = 1; 
                foreach($table_data->result() as $key=>$value): ?>
                <tr>
                    <td><?=$count++;?></td>
                    <td><a href="../images/<?=$value->link; ?>" target="_blank"><?=$value->title;?></a></td>
                    <td><?=$value->sort; ?></td>
                    <td><?php if($value->status==1){
                    echo '<button class="btn btn-success ">Active</button>';
                    }else{
                    echo '<button class="btn btn-danger">Disable</button>';
                    } ?></td>
                    <td colspan="2">
                    <a class="icon-containers" href="downloads/create/<?=$value->id;?>">
                        <i class="fas fa-fw fa-edit"></i>
                    </a>
                    <a class="icon-containers" href="downloads/delete_row/<?=$value->id; ?>">
                        <i class="fas fa-trash text-danger"></i>
                    </a>            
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
