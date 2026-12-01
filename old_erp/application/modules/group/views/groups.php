<?= Modules::run('breadcrumb/breadCrumb') ?>
            <div class="container-fluid">
        <?php 
        if(isset($flash))
        {
        echo $flash;
        }
        ?>
<div class="card border-left-success shadow mb-4">
    <div class="card-header py-3">
        <h4 class="m-0 font-weight-bold text-primary">Group List </h4>
        <p class="category margin-0">All active/inactive group list</p>
    </div>
      <div class="card-body">
    <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
                <th>#</th>
                <th>Group Name</th>
                <th>Status</th>
                <th>Action</th>

            </thead>
            <tbody>
               <?php if($group->num_rows()): 
                     $count = 1; 
                foreach($group->result() as $groups): ?>
                <tr>
                    <td><?=$count++;?></td>
                    <td><?=$groups->group_n; ?></td>
                    <td><?php if($groups->status==1){
                    echo '<button class="btn btn-success ">Enable</button>';
                    }else{
                    echo '<button class="btn btn-danger">Disable</button>';
                    } ?></td>
                    <td colspan="2">
                    <a class="icon-containers" href="group/create/<?=$groups->id;?>">
                        <i class="fas fa-fw fa-edit"></i>
                    </a>
                                      <?php if($groups->id<4){ ?>
    <a class="icon-containers" href="group/manage">
                            <i class="fas fa-fw fa-lock"></i>
                        </a>
<?php }else{ ?>
            
                    <?php } ?>
                    </td>
                </tr>
        <?php endforeach;?>
           <?php else: ?>
           <tr>
               <td colspan="5">No group List avilable now</td>

           </tr>
           <?php endif;?>
            </tbody>
        </table>

    </div>
    </div>
</div>
</div>
<input type="hidden" id="uri_seg" value="<?=$uri = $this->uri->segment(1);?>">