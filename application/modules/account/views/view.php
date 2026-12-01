<?= Modules::run('breadcrumb/breadCrumb'); $this->load->library('encrypt'); ?>
<div class="container-fluid">
<?php if(isset($flash)) { echo $flash; }?>
<div class="row">
<div class="col-md-12">
    <div class="card border-left-success shadow mb-4">
        <div class="card-header py-3">
            <h4 class="title"><?=$heading;?></h4>
        </div>
        <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <th>#</th>
                    <th>Receipt</th>
                    <th>Student/Father</th>
                    <th>Roll No</th>
                    <th>Mobile</th>
                    <th>Course Fee</th>
                    <th>Received</th>
                    <th>Pay Status</th>
                    <th>Pending</th>
                    <th>Session</th>
                    <th>Paid Date</th>
                    <th>Accepted By</th>
                    <th>Print/Cancel</th>

                </thead>
                <tbody>
                   <?php if($account->num_rows()): 
                         $count = 1;
                         $this->load->module('account'); 
                    foreach($account->result() as $accounts): ?>
                    <?php if($accounts->fee_status=="Confirm"){
                        $tr_class = 'style="background-color:#f1fff1;color:#000"';
                        }else{
                        $tr_class = 'style="background-color:#fee9e9;color:#555"';
                        } 
                        if($accounts->pending !=0){
                            if($accounts->fee_status == "Confirm"){
                            $pending = '<a href="javascript:void(0);" onclick="acceptPendingFee('.$accounts->id.')">'.$accounts->pending.'</a>';
                            }else{
                                $pending = "Cancelled";
                            }
                        }else{
                            $pending = "No Due";
                        }
                        $pending_received = $this->account->getPendingTablevalue($accounts->id,$accounts->std_id);
                        $received = $accounts->received+$pending_received;
                        if($accounts->discount != 0 and $accounts->fee_status == "Confirm"){
                            $discount = "(<span class='disc_ount'>Disc: ".$accounts->discount."</span>)";
                        }else{
                            $discount = "";
                        }
                        $pending_table = $this->account->getPendingAcceptVal($accounts->id,$accounts->std_id);
                        if($pending_table->num_rows()>0 and $accounts->fee_status == "Confirm"){
                            $dates = "";
                            foreach($pending_table->result() as $key => $val){
                            $encrp_id = $this->encrypt->encode($val->id.','.SUPPORT_ENCRYPT_VALS);
                            $dates .= "<br><a target='_blank' href='account/print_pending_receipt/{$encrp_id}'>".date('d-m-Y',strtotime($val->deposit_date))." <i class='fas fa-print'></i></a>";
                            }
                        }else{
                            $dates = "";
                        }
                        ?>
                    <tr <?=$tr_class;?>>
                        <td><?=$count++;?></td>
                        <td><?=$accounts->receipt_no; ?></td>
                        <td><?=$accounts->student_name.'/'.$accounts->father_name; ?></td>
                        <td><?=$accounts->roll_no; ?></td>
                        <td><?=$accounts->parents_mobile; ?></td>
                        <td><?=$accounts->total_fee; ?></td>
                        <td><?=$received; ?> <br> <?=$discount;?></td>
                        <td><?=$accounts->received_type; ?></td>
                        <td><?=$pending; ?></td>
                        <td><?=$accounts->session_year; ?></td>
                        <td><?=date('d/m/Y',strtotime($accounts->deposit_date_manual)); ?><?=$dates;?></td>
                        <td><?=substr(($accounts->first_name.' '.$accounts->last_name),0,10); ?>..</td>
                        <?php $encrypt_id = $this->encrypt->encode($accounts->id.','.SUPPORT_ENCRYPT_VALS); ?>
                        <td colspan="2">
                        <?php if($accounts->fee_status=="Confirm"){ ?>
                            <a target="_blank" class="icon-containers text-dark" href="account/print_receipt/<?=$encrypt_id;?>">
                            <i class="fas fa-print"></i>
                            </a> &nbsp;
                            <a class="icon-containers text-danger" onclick="return confirm('Are you sure you want Cancel this ?')" href="account/cancel/<?=$encrypt_id;?>">
                            <i class="fas fa-window-close"></i> cancel
                            </a>
                        <?php }else{ ?>
                            <a class="icon-containers text-danger" href="javascript:void(0);">
                            <i class="fas fa-window-close"></i> cancelled
                            </a>
                        <?php } ?>
                        
                        </td>
                    </tr>
            <?php endforeach;?>
               <?php else: ?>
               <tr>
                   <td colspan="13">No data avilable now</td>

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
<div id="dialog_pending" title="Accept Pending Fees">
<input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" value="<?=$this->security->get_csrf_hash();?>">
</div>
<script>
    $(document).ready(function () {
        $("#dialog_pending").dialog({
            autoOpen:false,
            width:600,
            show: {effect: "puff",duration: 1000},
            hide: {effect: "explode",duration: 1000},
            position: { my: "center top", at: "center top", of: window }
   });
    });
    function acceptPendingFee(val){
        var fee_id = val;
        var data = {'fee_id':fee_id,csrf_token:$('input[name=csrf_token]').val()};
        $.ajax({
           method:"POST",
            url:"account/GetPendingFeeDetails",
            data:data,
            dataType:'json',
            beforeSend:function(){
                $(".spinner").fadeIn('slow');
            },
            success:function(data){
                $('input[name=csrf_token]').val(data.token);
                $(".spinner").fadeOut('slow');
                 $("#dialog_pending").dialog('open');
                 $("#dialog_pending").html(data.popup);
            }
        });
    }
</script>