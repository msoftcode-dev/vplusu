<div class="pends_data">
        <!-- <form action="" method="post" id="PendingFees"> -->
            <?php echo form_open('',['id'=>'PendingFees']);?>
            <div class="row">
                <div class="col-md-12">
                    <label for="">Roll No</label>
                    <input type="text" readonly class="form-control form-control-user" value="<?=$students->roll_no;?>">
                </div>
                <div class="col-md-12">
                    <label for="">Student Name</label>
                    <input type="text" readonly class="form-control form-control-user" value="<?=$students->student_name;?> D/o <?=$students->father_name;?>">
                </div>
                <div class="col-md-12">
                    <label for="">Ref. No</label>
                    <input type="text" readonly class="form-control form-control-user" value="<?=$fee_details->receipt_no;?>">
                </div>
                <div class="col-md-12">
                    <label for="">Pending Amount</label>
                    <input type="text" readonly class="form-control form-control-user" value="<?=$fee_details->pending;?>" id="NowPend">
                </div>
                <div class="col-md-6">
                    <label for="">Paid Amount</label>
                    <input type="hidden" name="main_fee_id" value="<?=$fee_details->id;?>">
                    <input type="hidden" name="student_id" value="<?=$fee_details->std_id;?>">
                    <input type="number" class="form-control form-control-user" value="" name="received_amount" id="NowGet">
                </div>
                <div class="col-md-6">
                <div class="form-group">
                    <label for="dateofFee">Paying Date</label>
                    <input type="text" class="form-control form-control-date" placeholder="Fee Paying Date" name="deposit_date_manual" id="dateofFee" required>
                </div>
                </div>
                <div class="col-md-6">
                    <label for="">Balance Amount</label>
                    <input type="number" readonly class="form-control form-control-user" value="" name="balance_amt" id="NowBal">
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                            <label>Select Session Year</label>
                                <?php
                                $extra_data = ['class'=>'form-control sess_year form-control-select','required'=>'required'];
                                echo form_dropdown('sess_year', $session_year, '', $extra_data);
                                ?>
                    </div>
                </div>
                <div class="col-md-12">
                    <span class="print_exxeccerr text-danger"></span>
                   <br>
                    <button type="submit" value="Submit" class="btn btn-primary printMsg">Pay Now</button>
                </div>
            </div>
        </form>
    </div>
    <script>
$(document).ready(function(){   
    $("#NowGet").keyup(function(){
        var ltg = $(this).val().length;
        if(ltg>0){
         var paid = $(this).val();
         var pending = $("#NowPend").val();
         if(parseInt(paid) > parseInt(pending)){
             $(".printMsg").attr('disabled',true);
             $(".print_exxeccerr").html('received amount is greater than pending amount');
             $("#NowBal").val(parseInt(pending));
         }else{
            $(".printMsg").removeAttr('disabled');
            $(".print_exxeccerr").html('');
            var marks = parseInt(pending) - parseInt(paid);
            if(!isNaN(marks)){
                $("#NowBal").val(marks);
            }
         }
        }else{
            $("#NowBal").val('');
        }
        
    });
    $("#PendingFees").submit(function(e){
        e.preventDefault();
        var form_data = $(this).serializeArray();
        console.log(form_data);
        $.ajax({
             method:"post",
             url:"account/pendingDeposit",
             data:form_data,
             dataType:'json',
             beforeSend:function(){
                 $(".spinner").fadeIn('slow');
             },
            success:function(data){
                $('input[name=csrf_token]').val(data.token);
                if(data.msg=="Pending Fee Received Successfully"){
                $(".spinner").fadeOut('slow');
                    $(".printMsg").text(data.msg);
                    setTimeout(function(){
                               location.reload(); 
                          }, 2000);                    
                }else if(data.msg=="Pending fee has been already taken."){
                     $(".printMsg").text(data.msg);
                    setTimeout(function(){
                               location.reload(); 
                          }, 2000);   
                }
            }
        });
    })
});
$("#dateofFee").datepicker({
   dateFormat:"dd-mm-yy", 
   changeMonth: true,
   changeYear: true
});
</script>