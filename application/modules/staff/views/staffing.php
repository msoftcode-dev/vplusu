<div class="table-responsive" style="padding:0 25px;">
    <table class="table table-bordered table-striped table-light shadow-sm">
        <tbody>
            <tr>
                <th>Staff Name</th>
                <td><?=$staff->staff_name;?></td>
            </tr>
            <tr>
                <th>Designation</th>
                <td><?=$staff->designation;?></td>
            </tr>
            <tr>
                <th>Qualification</th>
                <td><?=$staff->qualification;?></td>
            </tr>
               <tr>
                <th>Classes</th>
                <td>
                <?php $class_name = $this->db->get('class_name'); ?>
                <?php if($class_name->num_rows()>0){ ?>
                <?php foreach($class_name->result() as $key => $class_val): ?>
                <?php if($staff->classes != "N;"){ ?>
                    <?php if(in_array($class_val->id, unserialize($staff->classes))){ echo "<span class='badge badge-danger'>".$class_val->class_name."</span>";} ?>
                <?php }?>
                
                <?php endforeach;?>
                <?php } ?>
                </td>
            </tr>
            <tr>
                <th>Batches</th>
                <td>
                <?php $batch_name = $this->db->get('batch_name'); ?>
                <?php if($batch_name->num_rows()>0){ ?>
                <?php foreach($batch_name->result() as $key => $batch_val): ?>
                <?php if($staff->batch_names != "N;"){ ?>
                    <?php if(in_array($batch_val->id, unserialize($staff->batch_names))){ echo "<span class='badge badge-warning text-black-50'>".$batch_val->batch_name."</span>";} ?>
                <?php }?>
                
                <?php endforeach;?>
                <?php } ?>
                </td>
            </tr>
            <tr>
              <th>Subjects</th>
              <td>
                  <?php $sub = $this->db->get('subject'); ?>
                  <?php if($sub->num_rows()>0){ ?> 
                  <?php $subject = unserialize($staff->subjects); ?>
                   <?php if($subject != "N;"){ ?>
                  <?php foreach($sub->result() as $key => $subs): ?> 
                  <?php if(in_array($subs->id,$subject)){ echo $subs->subject_name."<br>";} ?>
                  <?php endforeach;?> 
                  <?php }} ?> 
              </td>
            </tr>
            <tr>
                <th>Lecture/Periods</th>
                 <td>
                  <?php $bell = $this->db->get('erp_bells'); ?>
                  <?php if($bell->num_rows()>0){ ?> 
                  <?php $period = unserialize($staff->periods); ?>
                  <?php if($period != "N;"){ ?>
                  <?php foreach($bell->result() as $key => $bells): ?> 
                  <?php if(in_array($bells->id,$period)){ 
                     $bell_name = $bells->bell_name;
                     $bell_time = explode(",",$bells->bell_timing);
                     echo $bell_name."(".$bell_time[0]." To ".$bell_time[1].") <br>";
                    } ?>
                  <?php endforeach;?> 
                  <?php } } ?> 
              </td>
            </tr>
        </tbody>
    </table>
</div>