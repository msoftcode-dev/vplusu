<?= Modules::run('breadcrumb/breadCrumb') ?>
<div class="container-fluid">
<style>
    #Filter {
	border: none;
	border-bottom: 2px solid #1cc88a;
	border-radius: 0 0 6px 6px;
	background: transparent;
	width: 25%;
	margin-left: 21%;
	padding: 5px 15px;
	text-align: center;
}
    </style>
 <?php if(isset($flash)){ echo $flash;}?>
<div class="card border-left-success shadow mb-4 border-radius-0">
    <div class="card-header py-3">
        <h4 class="m-0 font-weight-bold text-success"><?=$heading;?></h4>
        <br>
<!--        <a href="javascript:void(0);" class="btn btn-sm btn-danger " id="ImportCsv"><i class="fas fa-fw fa-upload"></i> Import Student Data</a>-->
<!--        <input type="text" name="filter" id="Filter" placeholder="Filter Students">-->
        <a href="student/exportStudentData" class="btn btn-sm btn-success"><i class="fas fa-fw fa-download"></i> Export Student Data</a> <span id="printFeeMsg"></span>
        <div class="clear-fix"></div>
    </div>
      <div class="card-body">
      <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" value="<?=$this->security->get_csrf_hash();?>">
      <div id="ShowWhenDataRetrive"></div>
    <div class="table-responsive" id="actionOnFilter">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
                <th>#</th>
                <th>Student Name</th>
                <th>Father Name</th>
                <th>Roll No</th>
                <th>Course</th>
                <th>Contact No</th>
                <th>Admission Date</th>
                <th>Status</th>
                <th>Attendance</th>
                <?php  if(in_array('audit', $user_permission)){ ?>
                <th>Course Fee</th>
                <?php } ?>
                <th>Action</th>

            </thead>
            <tbody>
               <?php if($table_data->num_rows()>0): 
                     $count = 1; 
                foreach($table_data->result() as $key=>$value):
                    $front_user = "";
                if($value->password != ""){
                    $front_user = '<i class="fas fa-user-check text-success" title="Parent Login User"></i>';
                }
                ?>
                <tr>
                    <td><?=$count++;?></td>                    
                    <td><?=$value->student_name; ?> &nbsp; <?=$front_user;?></td>
                    <?php if($value->gender=="male"){ $prf = "S/O Sh.";}else{ $prf = "D/O Sh."; } ?>
                    <td><?=$prf." ".$value->father_name; ?></td>
                    <td><?=$value->roll_no; ?></td>
                    <td><?php echo $course = $this->db->get_where('courses',['id'=>$value->course])->row()->course_name; ?></td>
                    <td><?=$value->parents_mobile; ?></td>
                    <td>
                        <?php $date = strtotime($value->admission_date);?>
                        <?php  $date_admit = date('jS M Y',$date);?>
                        <?=$date_admit;?>
                    </td>
                    <td><?php if($value->status==1){
                    echo '<button class="btn btn-success ">Enable</button>';
                    }else{
                    echo '<button class="btn btn-danger">Disable</button>';
                    } ?></td>
                    <td>
                       <?php $this->load->module('student'); ?>
                        <?php  $id = $value->id; $P = "1"; $A = "0"; $status = "?";?>
                        <?php $att_p = $this->student->getAttViaRllNo($id,$P);?>
                        <?php $att_a = $this->student->getAttViaRllNo($id,$A);?>
                        <?php $att_t = $this->student->getAttViaRllNo($id,$status);?>
                        <?php 
                        if($att_p->num_rows() or $att_a->num_rows()){
                           echo  "<span class='text-success'>P:</span>".$att_p->num_rows().", <span class='text-danger'>A:</span>".$att_a->num_rows();
                        }else{
                            echo "NA";
                        }
                        ?>
                    </td>
                    <?php  if(in_array('audit', $user_permission)){ ?>
                    <td contenteditable="true" id="annualFeeUpdate" data-id="<?=$value->id;?>" ><?=$value->annual_fee; ?>
                    </td>
                    <?php } ?>
                    <td colspan="2">
                    <a class="icon-containers" href="student/create/<?=$value->id;?>">
                        <i class="fas fa-fw fa-edit"></i>
                    </a>
                    
                    <a class="icon-containers viewStudent" href="javascript:void(0);" data-id="<?=$value->id;?>" data-course="<?=$value->course;?>">
                        <i class="fas fa-fw fa-eye"></i>
                    </a>
                    </td>
                </tr>
        <?php endforeach;?>
           <?php else: ?>
           <tr>
               <td colspan="9">No data avilable now</td>

           </tr>
           <?php endif;?>
            </tbody>
        </table>

    </div>
    </div>
</div>
</div>
<div id="importData" title="Insert Student's Data Batch">
    <div class="ImportCsvSet">
        <form  id="ImportCsvFIles" enctype="multipart/form-data">
       <div class="form-group" id="csvPos">
           <label for="Csv"> Import Student Data Via CSV File</label>
            <input type="file" name="import_csv" id="import_csv" accept=".csv" required>
            <div class="layerCsv">
                <img src="img/csv.png" alt="">
            </div>
       </div>
       <div class="form-froup">
           <button type="submit" value="Submit" class="btn btn-info" id="csvBtn">Import Data</button>
       </div>
    </form>
    </div>
</div>
<!--modal foer view student-->
<div id="costumModalStudent" class="modal bs-example-modal-lg" data-easein="tada" tabindex="-1" role="dialog" aria-labelledby="costumModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                            ×
                        </button>
                        <h4 class="modal-title studentTitle">
                        Student Profile 
                        </h4>
                    </div>
                    <div class="modal-body printStudentRecord">
                    </div>
                </div>
            </div>
        </div>
<!--modal foer view student-->
<input type="hidden" id="uri_seg" value="<?=$uri = $this->uri->segment(1);?>">
<script type="text/javascript">
    $(document).ready(function(){
       $("#Filter").on('keyup',function(){
           var filter_val = $(this).val();
           var filter_ltg = filter_val.length;
           var data = {'key':filter_val};
           if(filter_ltg > 4){
               $.ajax({
                   method:"POST",
                   url:"student/FilterViaAjax",
                   data:data,
                   success:function(data){
                       $("#actionOnFilter").fadeOut('slow');
                       $("#ShowWhenDataRetrive").html(data);
                   }
               })
           }else{
               $("#actionOnFilter").fadeIn('slow');
               $("#ShowWhenDataRetrive").html('');
           }
       }) 
    });
    $(document).ready(function(){
        $("#importData").dialog({
            autoOpen:false,
            width:500,
            show: { effect: "puff", duration: 800 },
             hide: { effect: "explode", duration: 1000 }
        });
        $("#ImportCsv").click(function(){
            $("#importData").dialog("open");
        });
        $("#ImportCsvFIles").submit(function(e){
           e.preventDefault();
            $.ajax({
               method:"POST",
                url:"student/ImportCsvData",
                data:new FormData(this),
                contentType:false,
                cache:false,
                processData:false,
                beforeSend:function(){
                  $(".spinner").fadeIn('slow'); 
                },
                success:function(data){
                    $(".spinner").fadeOut('slow'); 
                    if(data=="Bulk Data Exported Successfully"){
                        alert(data);
                         setTimeout(function(){
                               location.reload(); 
                          }, 1000); 
                    }
                }
            });
        });
    });
$(document).ready(function(){
    $('#dataTable').DataTable({
        "aLengthMenu": [50],
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ]
    });
});
</script>