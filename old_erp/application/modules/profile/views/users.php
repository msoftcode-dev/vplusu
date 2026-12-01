<?= Modules::run('breadcrumb/breadCrumb') ?>
<div class="container-fluid">
<?php 
        if(isset($flash))
        {
        echo $flash;
        }
        ?>
<div class="row">
<div class="col-md-12">
    <div class="card border-left-success shadow mb-4">
        <div class="card-header py-3">
            <h4 class="title">User List </h4>
            <p class="category margin-0">All active/inactive user list</p>
        </div>
        <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <th>#</th>
                    <th>Name</th>
                    <th>Contact Info.</th>
                    <th>Group</th>
                    <th>Designation</th>
                    <th>Status</th>
                    <th>Action</th>

                </thead>
                <tbody>
                   <?php if($user->num_rows()): 
                         $count = 1; 
                    foreach($user->result() as $users): ?>
                    <tr>
                        <td><?=$count++;?></td>
                        <td><?=$users->first_name ." ". $users->last_name; ?></td>
                        <td><?=$users->mobile_no; ?></td>
                        <?php
                        $g_id = $users->group_id;
                         $q = $this->db->query("select * from erp_group_name where id='$g_id'");
                         $power = $q->row()->group_n;
                        ?>
                        <td><?=$power; ?></td>
                        <td><?=$users->designation; ?></td>
                        <td><?php if($users->status==1){
                        echo '<button class="btn btn-success ">Enable</button>';
                        }else{
                        echo '<button class="btn btn-danger">Disable</button>';
                        } ?></td>
                        <td colspan="2">
                        <a class="icon-containers" href="profile/create/<?=$users->id;?>">
                            <i class="fas fa-fw fa-edit"></i>
                        </a>
                        <?php if($users->id<4){ ?>
    <a class="icon-containers" href="profile/manage">
                            <i class="fas fa-fw fa-lock"></i>
                        </a>
<?php }else{ ?>
<!--
                        <a class="icon-containers" onclick="delConf(<?=$users->id;?>)">
                            <i class="fas fa-fw fa-trash"></i>
                        </a>
-->
<?php } ?>
                        </td>
                    </tr>
            <?php endforeach;?>
               <?php else: ?>
               <tr>
                   <td colspan="5">No user List avilable now</td>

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