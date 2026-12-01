<?= Modules::run('breadcrumb/breadCrumb') ?>
<div class="container-fluid">
<?php if(isset($flash)){echo $flash;}?>
  <?=form_open("account/create_fee_structure/{$id}");?>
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
                                    <label>Fee Structure Name</label>
                                    <input type="text" class="form-control form-control-user" name="structure_name" placeholder="Fee Structure Name" value="<?=$structure_name;?>" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Fee Amount</label>
                                    <input type="number" class="form-control form-control-user" name="fee_amount" placeholder="Fee Structure Name" value="<?=$fee_amount;?>" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                     <label>Select Batch/Program</label>
                                    <?php
                                    $extra_data = ['class'=>'form-control form-control-select','required'=>'required'];
                                    echo form_dropdown('batch_id', $batch, $batch_id, $extra_data);
                                    ?>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                     <label>Select Course</label>
                                    <?php
                                    $extra_data = ['class'=>'form-control form-control-select','required'=>'required'];
                                    echo form_dropdown('course_id', $course, $course_id, $extra_data);
                                    ?>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                     <label>Select Session Year</label>
                                    <?php
                                    $extra_data = ['class'=>'form-control form-control-select','required'=>'required'];
                                    echo form_dropdown('fee_session', $session_year, $fee_session, $extra_data);
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="feeLastDate">Fee Last Date</label>
                                    <input type="text" class="form-control form-control-user form-control-date" name="fee_last_date" placeholder="Last Fee Date" id="feeLastDate" value="<?=$fee_last_date;?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Late Fee Fine</label>
                                    <input type="number" class="form-control form-control-user" name="fine_amount" placeholder="Late Fee Fine" value="<?=$fine_amount;?>">
                                </div>
                            </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                     <label>Select Status</label>
                                    <?php
                                    $extra_data = ['class'=>'form-control form-control-select','required'=>'required'];
                                    $option = array(
                                    "1"=>"Enable",
                                    "0"=>"Disable"
                                    );
                                    echo form_dropdown('status', $option, $status, $extra_data);
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="text-center">
                            <button type="submit" name="submit" value="Submit" class="btn btn-info btn-fill btn-wd"><?=$save_btn;?></button>
                        </div>
                        <div class="clearfix"></div>
                          <?=form_close();?>
                          
                </div>
            </div>
        </div>
    </div>
    </div>
    <script>
        $(document).ready(function () {
            $("#feeLastDate").datepicker({
                dateFormat:"dd-mm-yy", 
                changeMonth: false,
                changeYear: false
            });
        });
    </script>
    