      <?php if($table_data->num_rows()>0): ?>
          <div class="table-responsive">
           <table class="table table-bordered">
            <thead>
                <th>#</th>
                <th>Student Name</th>
                <th>Father Name</th>
                <th>Roll No</th>
                <th>Contact No</th>
                <th>Admission Date</th>
                <th>Status</th>
                <th>Action</th>
                <th>Promote Student</th>

            </thead>
            <tbody>
               <?php 
                     $count = 1; 
                foreach($table_data->result() as $key=>$value): ?>
                <tr>
                    <td><?=$count++;?></td>
                    <td><?=$value->student_name; ?></td>
                    <td><?="D/o. Sh. ".$value->father_name; ?></td>
                    <td><?=$value->roll_no; ?></td>
                    <td><?=$value->mobile_no; ?></td>
                    <td>
                        <?php $this->load->module('timedate'); ?>
                        <?php $date = strtotime($value->admission_date);?>
                        <?php  $date_admit = $this->timedate->get_nice_date($date,'mini');?>
                        <?=$date_admit;?>
                    </td>
                    <td><?php if($value->status==1){
                    echo '<button class="btn btn-success ">Enable</button>';
                    }else{
                    echo '<button class="btn btn-danger">Disable</button>';
                    } ?></td>
                    <td>
                    <a class="icon-containers" href="student/create/<?=$value->id;?>">
                        <i class="fas fa-fw fa-edit"></i>
                    </a>
                    </td>
                    <td>
                      <?php $id = $value->id; $r = $this->db->get_where('std_other_details',['std_id'=>$id]);
                        if($r->num_rows()>0){ ?>
                            <a class="icon-containers text-danger" href="student/promote_window/<?=$value->id;?>">
                        <i class="fas fa-fw fa-thumbs-up"></i> Promote <?=$value->student_name; ?>
                    </a>
                        <?php } else{ ?> 
                        <a class="icon-containers text-info" href="student/OtherDetails/<?=$value->id;?>">Add Academic Details</a>
                        
                        <?php } ?>
                        
                    </td>
                </tr>
        <?php endforeach;?>
           
            </tbody>
        </table>
</div>
        <?php else: ?>
           <h3 class="text-danger">No Data Found !</h3>
           <?php endif;?>