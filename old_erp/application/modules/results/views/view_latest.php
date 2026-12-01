<?= Modules::run('breadcrumb/breadCrumb') ?>
<div class="container-fluid">
<?php if(isset($flash)){echo $flash;}?>
<style>
    #myResultModal .modal-header {
	padding: 5px 15px 0 !important;
	border-bottom: none !important;
}
    #myResultModal .modal-content {
	border-radius: 0;
}
    #myResultModal .modal-body {
	padding: 0 20px !important;
}
     #myResultModal .table thead th {
	border-bottom: 1px solid #6d6d6d !important;
	border-top: none !important;
}
    </style>
<div class="card border-left-success shadow mb-4">
    <div class="card-header py-3">
        <h4 class="m-0 text-primary"><?=$heading;?></h4>
        <span id="printFeeMsg"></span>
        <div class="clear-fix"></div>
    </div>
      <div class="card-body">
        <!-- <form id="staticsAttendance"> -->
        <?=form_open('results/manage',['id'=>'showQuickresult','method'=>'GET']);?>
                  <div class="row">
                       <div class="col-md-3">
                       <label for="">Test Date</label>
                       <input type="text" name="test_date" class="form-control form-control-user" placeholder="Test date" id="test_date" required value="<?=$test_date;?>">
                   </div>
                   <div class="col-md-3">
                      <label for="">Choose Stream</label>
                       <?php
                            $extra_data = ['class'=>'form-control stream_selected form-control-select'];
                            $option = array(
                            ""=>"Choose Stream",
                            "Medical"=>"Medical",
                            "Non-Medical"=>"Non-Medical"
                            );
                            echo form_dropdown('stream', $option, $stream, $extra_data);
                        ?>
                   </div>
                   <div class="col-md-3">
                      <label for="">Result Type</label>
                       <?php
                            $extra_data = ['class'=>'form-control type_selected form-control-select','required'=>'required'];
                            $option = array(
                            ""=>"Result Type",
                            "objective"=>"Objective",
                            "subjective"=>"Subjective"
                            );
                            echo form_dropdown('result_type', $option, $result_type, $extra_data);
                        ?>
                   </div>
                      <div class="col-md-3">
                          <div class="form-group">
                              <label for="">Show Result</label>
                              <button type="submit" value="Submit" class="btn btn-danger" style="display:block"> Show Result</button>
                          </div>
                      </div>
                  </div>
               </form>
        <div class="print_quick_result mt-3">
        <div class="table-responsive">
       <?php if($table_data != ""){ 
        if($table_data->num_rows()>0){
        ?>
        <?=form_open('',['id'=>'deleteResultFile']);?>
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <?php if($result_type == "objective" || $result_type == "Objective"){ ?>
         <thead>
             <tr>
                 <th>#</th>             
                 <th>Roll No</th>
                 <th>STREAM</th>
                 <th>PHY</th>
                 <th>CHE</th>
                 <th>BIO/MATH</th>
                 <th>Total Marks</th>
                 <th>Rank</th>
                 <th>Test Date</th>
                 <th>Test Type</th>
                 <th>Action 
                 <?php if($test_date != "" && $result_type != ""){ ?> 
                    &nbsp; &nbsp;  
                 <label for="" style="margin:0"><input type="checkbox" name="select_all" id="checkAllDelete"></label>&nbsp; &nbsp;<button type="submit" class="btn btn-sm btn-danger">Delete File</button>
                <?php } ?>
                </th>
             </tr>
         </thead>
         <tbody>
            <?php $count = 1; ?>
             <?php foreach($table_data->result() as $key => $data): ?>
             <tr>
                 <td><?=$count++;?></td>              
                 <td contenteditable="true" id="rollNumberWise" data-id="<?=$data->id;?>"><?=$data->roll_no;?></td>
                 <td><?=ucfirst($data->stream);?></td>
                 <td><?=$data->phy;?></td>
                 <td><?=$data->che;?></td>
                 <?php if($data->stream == 'Medical'){ $math_bio = $data->bio." (BIO)";}elseif($data->stream=='Non-Medical'){ $math_bio = $data->math." (MATH)";}else{ $math_bio = "";} ?>
                 <td><?=$math_bio;?></td>
                 <td><?=$data->score;?></td>
                 <td class="text-primary"><?=$data->rank;?></td>
                 <td><?=$data->test_date;?></td>
                 <td><?=ucfirst($data->result_type);?></td>
                 <td colspan="3"><a href="javascript:void(0);" class="deleteResult" id="<?=$data->id;?>"><i class="fa fa-trash text-danger"></i></a> &nbsp; &nbsp; 
                 <a class="viewResult" id="<?=$data->id;?>" href="javascript:void(0);" ><i class="fa fa-eye text-primary"></i></a>
                 <?php if($test_date != "" && $result_type != ""){ ?> 
                 &nbsp; &nbsp
                 <label for="DeleteAll" style="margin:0"><input type="checkbox" name="delete_all[]" value="<?=$data->id;?>" class="delete_all"> Delete</label>
                 <?php } ?>
                 </td>
             </tr>
             <?php endforeach;?>
         </tbody>
         <?php }else if($result_type == "subjective" || $result_type == "Subjective"){ ?> 
            <thead>
             <tr>
                 <th>#</th>                
                 <th>Name</th>
                 <th>Rank</th>
                 <th>Roll No</th>
                 <th>Class</th>
                 <th>Subject</th>
                 <th>Total Marks</th>
                 <th>Obtain Marks</th>
                 <th>Test Date</th>
                 <th>Test Type</th>
                 <th>Action 
                 <?php if($test_date != "" && $result_type != ""){ ?> 
                    &nbsp; &nbsp;  
                 <label for="" style="margin:0"><input type="checkbox" name="select_all" id="checkAllDelete"></label>&nbsp; &nbsp;<button type="submit" class="btn btn-sm btn-danger">Delete File</button>
                <?php } ?>
                </th>
             </tr>
         </thead>
         <tbody>
            <?php $count = 1; ?>
             <?php foreach($table_data->result() as $key => $data): ?>
             <tr>
                 <td><?=$count++;?></td>      
                 <td><?=$data->student_name;?></td>
                 <td class="text-primary"><?=$data->rank;?></td>           
                 <td contenteditable="true" id="rollNumberWise" data-id="<?=$data->id;?>" ><?=$data->roll_no;?></td>
                 <td><?=$data->class_name;?></td>
                 <td><?=$data->subject;?></td>
                 <td><?=$data->out_of;?></td>
                 <td contenteditable="true" ><?=$data->score;?></td>
                 <td><?=$data->test_date;?></td>
                 <td><?=ucfirst($data->result_type);?></td>
                 <td colspan="3"><a href="javascript:void(0);" class="deleteResult" id="<?=$data->id;?>"><i class="fa fa-trash text-danger"></i></a> &nbsp; &nbsp; 
                 <a class="viewResult" id="<?=$data->id;?>" href="javascript:void(0);" ><i class="fa fa-eye text-primary"></i></a>
                 <?php if($test_date != "" && $result_type != ""){ ?> 
                 &nbsp; &nbsp
                 <label for="DeleteAll" style="margin:0"><input type="checkbox" name="delete_all[]" value="<?=$data->id;?>" class="delete_all"> Delete</label>
                 <?php } ?>
                 </td>
             </tr>
             <?php endforeach;?>
         </tbody>
            <?php } ?>
        </table>
          <?= form_close(); ?>
          <?php }else{ ?> 
            <h5 class="text-danger oswald">no data found.</h5>
            <?php }?>
          <?php }else{ ?> 
          <h6 class="text-danger oswald">please select givien option and fetch student's uploaded result data.</h6>
          <?php } ?>
      </div>
      </div>
    </div>
</div>
</div>
<!--modal for result-->
<div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" id="myResultModal">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body" id="printResult">
        
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<!--modal for result-->
<input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" value="<?=$this->security->get_csrf_hash();?>">
<script>
$(document).ready(function(){
      $("#test_date").datepicker({
          dateFormat:"dd-mm-yy"
      });
      $('#checkAllDelete').change(function () {
        if($(this).prop('checked')){
            $('tbody > tr').addClass('removeRow');
        $(':checkbox').each(function () {
            $(".delete_all").prop('checked', true);
           
        })
            }else{
                $(".delete_all").prop('checked', false);
                $('tbody > tr').removeClass('removeRow');
            }
    });
});
$("#deleteResultFile").submit(function(e){
     
    e.preventDefault();
    var data = $(this).serializeArray();
    var test_date = $("#test_date").val();
    var stream = $(".stream_selected").val();
    var type_selected = $(".type_selected").val();
    if(data.length >1){
        if (confirm("Are you sure, want to delete this row ?")) {
        if(test_date != "" && type_selected != ""){
            var url_replace = "results/manage?test_date="+test_date+"&stream="+stream+"&result_type="+type_selected;
        }else{
            var url_replace = "results/manage";
        }
       $.ajax({
        type: "POST",
        url: "results/delete_result_files",
        data: data,
        dataType: "json",
        success: function (response) {
            $('input[name=csrf_token]').val(response.token);
            if(response.msg == "Done"){
                // $('.removeRow').fadeOut(1500);
                location.replace(url_replace);
                alert('Selected rows deleted successfully');
            }else{
                alert('Contact service provider');
            }
        }
       });
    }
return false;
    }else{
        alert("Please select atleast one row");
    }

});
jQuery(document).on("click",".delete_all",function(){
    if($(this).is(':checked')){
        $(this).closest('tr').addClass('removeRow');
    }else{
        $(this).closest('tr').removeClass('removeRow');
    }
});
   $(document).ready(function(){
    $('#dataTable').DataTable({
        "aLengthMenu": [250],
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ]
    });
});
jQuery(document).on("click",".viewResult",function(e){
    var id = $(this).attr('id');        
               var data = {'id':id,csrf_token:$('input[name=csrf_token]').val()};
               $.ajax({
                   method:"POST",
                   url:"results/viewStudentResult",
                   data:data,
                   dataType:'json',
                   success:function(data){
                    $('input[name=csrf_token]').val(data.token);
                     $("#myResultModal").modal('show');
                     $("#printResult").html(data.popup);
                   }
               });
});
jQuery(document).on("click",".deleteResult",function(e){
        var id = $(this).attr('id');
        var test_date = $("#test_date").val();
        var stream = $(".stream_selected").val();
        var type_selected = $(".type_selected").val();
           if (confirm("Are you sure, want to delete this row ?")) {  
            if(test_date != "" && type_selected != ""){
                var url_replace = "results/manage?test_date="+test_date+"&stream="+stream+"&result_type="+type_selected;
            }else{
                var url_replace = "results/manage";
            }      
            var data = {'id':id,csrf_token:$('input[name=csrf_token]').val()};
               $.ajax({
                   method:"POST",
                   url:"results/deleteResult",
                   data:data,
                   dataType:'json',
                   success:function(data){
                     $('input[name=csrf_token]').val(data.token);
                       if(data.msg=="success"){
                           setTimeout(function(){
                               location.replace(url_replace);
                          }, 100);
                       }else if(data.msg=="Failed"){
                           alert('Opps ! Something went wrong');
                           setTimeout(function(){
                               location.replace("results/manage");
                          }, 200);
                       }
                   }
               })
         }
         return false;
    });
    //  $(document).ready(function(){
    //    $(".deleteResult").click(function(){
    //        var id = $(this).data('result');
    //        if (confirm("Are you sure, want to delete this row ?")) {           
    //            var data = {'id':id};
    //            $.ajax({
    //                method:"POST",
    //                url:"results/deleteResult",
    //                data:data,
    //                success:function(data){
    //                    if(data=="success"){
    //                        setTimeout(function(){
    //                            location.replace("results/manage");
    //                       }, 100);
    //                    }else if(data=="Failed"){
    //                        alert('Opps ! Something went wrong');
    //                        setTimeout(function(){
    //                            location.replace("results/manage");
    //                       }, 500);
    //                    }
    //                }
    //            })
    //      }
    //      return false;
    //    }); 
    // });
</script>