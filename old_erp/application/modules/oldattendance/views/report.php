<div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
<thead>
<tr>
    <th>#</th>
    <th>Student Name</th>
    <th>Roll No</th>
    <th>Class</th>
    <th>Batch</th>
    <th>Subject</th>
    <th>Att. Date</th>
    <th>Attendance</th>
</tr>
        </thead>         
        <tbody >
            <?php
             $x = 1;?>
            <?php foreach($report->result() as $key => $std_data) : ?>
            <?php
            $batch_name = $this->db->get_where('batch_name',['id'=>$std_data->batch_id])->row()->batch_name;
            $class_name = $this->db->get_where('class_name',['id'=>$std_data->class_id])->row()->class_name;
            $subject = $this->db->get_where('subject',['id'=>$std_data->subject_id])->row()->subject_name;
            $this->db->where('id',$std_data->std_id);
            $students = $this->db->get('admission');
            ?>
            <tr>
                <td><?=$x++;?></td>
                <td><?=$students->row()->student_name;?></td>
                <td><?=$students->row()->roll_no;?></td>
                <td><?=$class_name;?></td>
                <td><?=$batch_name;?></td>
                <td><?=$subject;?></td>
                <?php $timing = strtotime($std_data->att_date); $date = date('d-m-Y',$timing); ?>
                <td><?=$date;?></td>
                <td>
                    <?php if($std_data->att_mark==1){ ?>
                       <button class="btn btn-sm btn-success">P</button>
                       <?php }elseif($std_data->att_mark==0){ ?> 
                        <button class="btn btn-sm btn-danger">A</button>
                       <?php } ?>
                </td>
            </tr>
            <?php endforeach; ?>           
        </tbody>
         </table>
           </div>
           <script>
 $(document).ready(function() {
    $('#dataTable').DataTable( {
        "aLengthMenu": [50],
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ]
    } );
} );
</script>