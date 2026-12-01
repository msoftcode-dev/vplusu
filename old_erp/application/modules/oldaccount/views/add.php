<?= Modules::run('breadcrumb/breadCrumb') ?>
<div class="container-fluid">
<?php if(isset($flash)){echo $flash;}?>
  <?=form_open("",['id'=>'acceptFee']);?>
    <div class="row">
        <div class="col-lg-12 col-md-12">
            <div class="card border-left-warning shadow h-100">
                <div class="card-header">
                    <h4 class="title"><?=$heading;?></h4>
                </div>
                <div class="card-body">
                        <div class="row">
                        <div class="col-md-8">
                                <div class="form-group">
                                     <label>Select Session Year</label>
                                    <?php
                                    $extra_data = ['class'=>'form-control sess_year form-control-select','required'=>'required'];
                                    echo form_dropdown('session_year', $session_y, $session_year, $extra_data);
                                    ?>
                                </div>
                            </div>
                        <div class="col-md-4">
                                <div class="form-group">
                                     <label>Student's Roll No</label>
                                    <?php
                                    $extra_data = ['class'=>'form-control student form-control-select','required'=>'required'];
                                    echo form_dropdown('std_id', $student, $std_id, $extra_data);
                                    ?>
                                </div>
                            </div>
                        </div>
                        
                    <?=form_close();?>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="print_student_details">

                                </div>
                            </div>
                        </div>  
                </div>
            </div>
        </div>
    </div>
    </div>
    <script>
        $(document).ready(function () {
            $(".student").chosen({no_results_text: "Oops, nothing match!", max_shown_results:20});
            $(".student").change(function (e) { 
                e.preventDefault();
                var std_val = $(this).val();
                var session_val = $(".sess_year").val();
                if(session_val == ""){
                    $(".print_student_details").html("<h4 class='text-danger mb-3'>Please select session year</h4>");
                }else if(std_val == ""){
                    $(".print_student_details").html("<h4 class='text-danger mb-3'>Please select student's roll no</h4>");
                }else{
                    var data = $("#acceptFee").serializeArray();
                    $.ajax({
                        type: "POST",
                        url: "account/fetchFeeDeatils",
                        data: data,
                        dataType: "json",
                        success: function (data) {
                            $('input[name=csrf_token]').val(data.token);
                            if(data.msg=="done"){
                                $(".print_student_details").html(data.view);
                            }else{
                                $(".print_student_details").html(data.error);
                            }
                        }
                    });
                }
                
            });
        });
    </script>