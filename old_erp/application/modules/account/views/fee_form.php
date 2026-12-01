<?php $data = $fee_student->row(); 
// $fee_last_date = date('Y-m-d',strtotime($data->fee_last_date));
$current_date = date('Y-m-d');
    $bottom_hint = "Basic Fee: ".$data->annual_fee;
    $total_fee = $data->annual_fee;
// if($current_date > $fee_last_date){
//     $total_fee = $data->fee_amount+$data->fine_amount;
//     $bottom_hint = "Basic Fee: ".$data->fee_amount.", Late Fee Fine: ".$data->fine_amount;
//     $late_fee = $data->fine_amount;
// }else{
//     $total_fee = $data->fee_amount;
//     $bottom_hint = "";
//     $late_fee = 0;
// }

?>
<?=form_open("account/create",['id'=>'storeFee']);?>
<div class="row">
    <div class="col-md-12"><h5><?=$data->batch_name;?></h5></div>
    <input type="hidden" name="std_id" value="<?=$data->id;?>">
    <input type="hidden" name="session_year" value="<?=$sess_year;?>">
    <input type="hidden" name="total_fee" value="<?=$data->annual_fee;?>">
</div>
<div class="row">
    <div class="col-md-1">
        <div class="student-img">
            <img src="images/<?=$data->img;?>" alt="" class="img-fluid">
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-3">
        <div class="form-group">
            <label>Student Name</label>
            <input type="text" class="form-control form-control-user form-control-date" readonly value="<?=$data->student_name;?>">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>Father Name</label>
            <input type="text" class="form-control form-control-user form-control-date" readonly  value="<?=$data->father_name;?>">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>Batch/Program</label>
            <input type="text" class="form-control form-control-user form-control-date" readonly  value="<?=$data->batch_name;?>">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>Course</label>
            <input type="text" class="form-control form-control-user form-control-date" readonly  value="<?=$data->course_name;?>">
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label>Student Address</label>
            <input type="text" class="form-control form-control-user form-control-date" readonly  value="<?=$data->address.','.$data->city;?>">
        </div>
    </div>
</div>
<div class="row">
<div class="col-md-6">
        <div class="form-group">
            <label for="">
                <input type="checkbox"  id="discount_status"> Have any discount <span class="discount_error text-danger"></span>
                <input type="hidden" name="discount_status" id="hiddenDiscoutStatus" value="No">
            </label>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-3">
        <div class="form-group">
            <label>Total Fee</label>
            <input type="text" class="form-control form-control-user form-control-date" disabled  value="<?=$total_fee;?>">
            <span class="text-gray-400"><?=$bottom_hint;?></span>
        </div>
    </div>
    <div class="col-md-3 discount_fields" style="display:none">
        <div class="form-group">
            <label>Discounted Fee</label>
            <input type="text" class="form-control total_fee_val form-control-user form-control-date" readonly  value="<?=$total_fee;?>">
            <span class="bottom_hint text-gray-400"><?=$bottom_hint;?></span>
        </div>
    </div>
    <div class="col-md-3 discount_fields" style="display:none">
        <div class="form-group">
            <label>Discount Type</label>
            <?php
            $extra_data = ['class'=>'form-control dis_type_attr form-control-select'];
            echo form_dropdown('discount_type', $discount, "", $extra_data);
            ?>
        </div>
    </div>
    <div class="col-md-3 discount_fields" style="display:none">
        <div class="form-group">
            <label>Enter Discount Amount</label>
            <input type="number" class="form-control discount_value form-control-user form-control-date" name="discount" placeholder="Discount Value" value="0" min="0">
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-3">
        <div class="form-group">
            <label for="">
                <input type="radio" name="received_type" class="pay_type" value="Full" checked> Full Fee Deposit
            </label>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="">
                <input type="radio" name="received_type" class="pay_type" value="Instalment"> Instalment
            </label>
        </div>
    </div>
    <div class="col md-3">
        <div class="form-group">
            <label for="" class="text-danger installFeeErr"></label>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label for="">Fee Received </label>
            <input type="number" class="form-control received_fee_val form-control-user form-control-date" readonly  value="<?=$total_fee;?>" min="0"> 
        </div>
        <input type="hidden" id="receivedFeeVal" name="received" value="<?=$total_fee;?>">
    </div>
    <div class="col-md-8 pending_fee_col" style="display:none">
        <div class="form-group">
            <label for="">Balance Fee</label>
            <input type="number" class="form-control pendingfeeval form-control-user form-control-date" readonly  value="0"> 
        </div>
        <input type="hidden" id="pendingFee" name="pending" value="0">
    </div>
    
</div>
<div class="row">
    <div class="col-md-3">
    <div class="form-group">
        <label for="dateofFee">Instalment Date</label>
        <input type="text" class="form-control form-control-date" placeholder="Fee Paying Date" name="deposit_date_manual" id="dateofFee" required>
    </div>
    </div>
<div class="col-md-3">
        <div class="form-group">
            <label for="">Payment Method</label>
                <?php
                    $extra_data = ['class'=>'form-control form-control-select','required'=>'required'];
                    $option = array(
                    "Cash"=>"Cash",
                    "Online"=>"Online"
                    );
                    echo form_dropdown('payment_type', $option, "", $extra_data);
                ?>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="">Paid By</label>
                <?php
                    $extra_data = ['class'=>'form-control form-control-select','required'=>'required'];
                    $option = array(
                        "Student"=>"Student",
                        "Father"=>"Father",
                        "Mother"=>"Mother",
                        "Sister"=>"Sister",
                        "Brother"=>"Brother",
                        "Friend"=>"Friend",
                        "Other"=>"Other"
                        );
                    echo form_dropdown('deposit_by', $option, "", $extra_data);
                ?>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="">Any Remark </label>
            <input type="text" name="remarks" class="form-control form-control-user form-control-date" placeholder="remarks like -transaction id if paid online, or any other"> 
        </div>
    </div>
</div>
<div class="text-left">
    <button type="submit" name="submit" value="Submit" class="btn btn-success btn-fill btn-wd accept_fee_btn"><?="Accept Fees";?></button>
</div>
<div class="clearfix"></div>
<?=form_close();?>
<script>
    $(document).ready(function () {
        //fee acceptance feature
$(".pay_type").change(function (e) { 
    e.preventDefault();
    var totalFee = $('.total_fee_val ').val();
    if($(this).is(':checked') && $(this).val() == "Full"){
        $("#receivedFeeVal").val(totalFee);
        $(".received_fee_val").attr('readonly',true).val(totalFee);
        $("#pendingFee").val(0);
        $(".pendingfeeval").val(0);
        $(".pending_fee_col").fadeOut('slow');
        $('.installFeeErr').html(' ');
        $(".accept_fee_btn").removeAttr('disabled');
    }else if($(this).is(':checked') && $(this).val() == "Instalment"){
        $(".received_fee_val").removeAttr('readonly');        
        $(".pending_fee_col").fadeIn('slow');
        $(".received_fee_val").blur(function (e) { 
            e.preventDefault();            
            payTypeFullOrInstalment();
        });
        if(parseInt($(".pendingfeeval").val()) == 0){
            $('.installFeeErr').html(' - if you choose Instalment, please make it partial.');
            $(".accept_fee_btn").attr('disabled',true);
        }else{
            $('.installFeeErr').html(' ');
            $(".accept_fee_btn").removeAttr('disabled');
        }
    }else{
    }
});
function payTypeFullOrInstalment(){
    var totalFee = parseInt($('.total_fee_val').val());
    var received_val_part = parseInt($(".received_fee_val").val());
    if(received_val_part >= totalFee || received_val_part == 0){
        $('.installFeeErr').html(' - received fee value can not be greater than total fee or equal to 0');
        $(".accept_fee_btn").attr('disabled',true);
    }else{
        $('.installFeeErr').html('');
        $(".accept_fee_btn").removeAttr('disabled');
    }
    var receivedFeeVal = $("#receivedFeeVal").val();
    var pending_fee = $("#pendingFee").val();
    var get_fee = eval(totalFee-received_val_part);
    $("#receivedFeeVal").val(received_val_part)
    $("#pendingFee").val(get_fee)
    $(".pendingfeeval").val(get_fee);
}

$("#discount_status").change(function (e) { 
    e.preventDefault();
    var totalFee = $('input[name=total_fee]').val();
    if($(this).is(':checked')){
        $(".discount_fields").fadeIn('slow');
        $(".dis_type_attr").attr('required',true);
        $(".received_fee_val").val(totalFee);
        $("#pendingFee").val(0)
        $(".pendingfeeval").val(0);
        $(".pending_fee_col").fadeOut('slow');
        $("[name=received_type]").filter("[value='Full']").prop("checked",true);
        $(".received_fee_val").attr('readonly',true);
        $(".discount_value").blur(function () { 
            subtractDiscountintoTotalfee();
        });
        $("#hiddenDiscoutStatus").val('Yes');
    }else{
        $("#hiddenDiscoutStatus").val('No');
        $(".received_fee_val").val(totalFee);
        $(".discount_fields").fadeOut('slow');
        $(".dis_type_attr").removeAttr('required');
        $(".bottom_hint").html('');
        $(".discount_value").val(0);
        $(".dis_type_attr").val('');
        $('.discount_error').html('');
        $(".total_fee_val").val(totalFee);
        $("#receivedFeeVal").val(totalFee);
        $("#pendingFee").val(0)
        $(".pendingfeeval").val(0);
        $(".pending_fee_col").fadeOut('slow');
        $("[name=received_type]").filter("[value='Full']").prop("checked",true);
        $(".received_fee_val").attr('readonly',true);
    }
});
$(".dis_type_attr").change(function (e) { 
    e.preventDefault();
    if($(this).val() == ""){
        $('.discount_error').html(' - please select discount type');
    }else{
        $('.discount_error').html('');
    }
});
function subtractDiscountintoTotalfee() {
        var totalFee = parseInt($('input[name=total_fee]').val());
        var discount = parseInt($(".discount_value").val());
        var late_fee = parseInt($('input[name=late_fee]').val());
        if($(".dis_type_attr").val() == ""){
            $('.discount_error').html(' - please select discount type');
            $(".discount_value").val(0);
        }
        if(discount > totalFee || discount == 0){
            $('.discount_error').html(' - discount value can not be greater than total fee.');
            $(".accept_fee_btn").attr('disabled',true);
        }else{
            $('.discount_error').html('');
            $(".accept_fee_btn").removeAttr('disabled');
        }
        
        if(late_fee > 0){
            var bottom_hint= "Basic Fee: "+totalFee+", Late Fee Fine: "+late_fee+" - Discount: "+discount;
        }else if(discount == 0 || discount == ""){
            var bottom_hint= "";
        }
        else{
            var bottom_hint= "Basic Fee: "+totalFee+" - Discount: "+discount;
        }

        $(".bottom_hint").html(bottom_hint);
        var rec = totalFee - discount;
        $(".total_fee_val").val(eval(rec));
        $(".received_fee_val").val(eval(rec));
        $("#receivedFeeVal").val(eval(rec));
        //some other logic
        $("#pendingFee").val(0)
        $(".pendingfeeval").val(0);
        $(".pending_fee_col").fadeOut('slow');
        $("[name=received_type]").filter("[value='Full']").prop("checked",true);
        $(".received_fee_val").attr('readonly',true);
 }
//  $("#storeFee").submit(function (e) { 
//      e.preventDefault();
//      var data = $(this).serializeArray();
//      console.log(data);
//  });
    });
    $("#dateofFee").datepicker({
   dateFormat:"dd-mm-yy", 
   changeMonth: true,
   changeYear: true
});
</script>