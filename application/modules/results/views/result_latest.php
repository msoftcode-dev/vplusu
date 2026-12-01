<?php
$r = $result->row();
if (!$r) { echo '<div class="modal-body text-danger">Result not found.</div>'; return; }
$is_obj = ($r->result_type === 'objective');
$pct    = ((float)$r->out_of > 0) ? round(((float)$r->score / (float)$r->out_of) * 100, 1) : 0;
$tone   = $pct >= 75 ? 'mint' : ($pct >= 40 ? 'indigo' : 'rose');
$hex    = ['mint' => '#5fd0a3', 'indigo' => '#8c9bf5', 'rose' => '#f08a9d'][$tone];
$name   = trim((string)$r->student_name) !== '' ? $r->student_name : 'Roll No ' . $r->roll_no;
$init   = strtoupper(mb_substr(preg_replace('/[^A-Za-z0-9]/', '', $name) ?: 'R', 0, 2));
$circ   = 2 * M_PI * 38;
$off    = $circ * (1 - max(0, min(100, $pct)) / 100);
$num    = function ($v) { return html_escape(rtrim(rtrim(number_format((float)$v, 2, '.', ''), '0'), '.')); };
if (!function_exists('mr_tile')) {
    function mr_tile($tone, $label, $icon, $html) {
        return '<div class="col-4 mb-2"><div class="mr-tile ' . $tone . '"><span class="ic"><i class="fas ' . $icon . '"></i></span>'
             . '<div><div class="v">' . $html . '</div><small>' . $label . '</small></div></div></div>';
    }
}
?>
<div class="mr-head">
    <span class="av"><?=html_escape($init);?></span>
    <div class="mr-auto" style="min-width:0">
        <h5><?=html_escape($name);?></h5>
        <div class="sub"><?= $is_obj ? 'Objective · ' . html_escape($r->stream) : 'Subjective · ' . html_escape($r->class_name) . ' · ' . html_escape($r->subject); ?> &nbsp;·&nbsp; <i class="far fa-calendar-alt"></i> <?=html_escape($r->test_date);?></div>
    </div>
    <span class="rank"><small>RANK</small><b><?=$num($r->rank);?></b></span>
    <button type="button" class="close ml-3" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
</div>

<div class="mr-body">
    <div class="row align-items-center">
        <div class="col-auto pr-0">
            <div class="mr-ring">
                <svg width="92" height="92" viewBox="0 0 92 92">
                    <circle cx="46" cy="46" r="38" fill="none" stroke="#eceef8" stroke-width="9"/>
                    <circle class="v" cx="46" cy="46" r="38" fill="none" stroke="<?=$hex;?>" stroke-width="9" stroke-linecap="round"
                            stroke-dasharray="<?=round($circ,2);?>" stroke-dashoffset="<?=round($circ,2);?>" data-off="<?=round($off,2);?>"/>
                </svg>
                <div class="t"><span><?=$pct;?><em>%</em></span></div>
            </div>
        </div>
        <div class="col">
            <div class="row no-gutters-x">
                <?=mr_tile($tone, 'Score', 'fa-clipboard-check', $num($r->score) . '<span class="of">/' . $num($r->out_of) . '</span>');?>
                <?php if ($is_obj) { ?>
                <?=mr_tile('mint', 'Right', 'fa-check', $num($r->total_right));?>
                <?=mr_tile('rose', 'Wrong', 'fa-times', $num($r->total_wrong));?>
                <?php } else { ?>
                <?=mr_tile('indigo', 'Rank', 'fa-medal', $num($r->rank));?>
                <?=mr_tile('amber', 'Roll No', 'fa-id-badge', html_escape($r->roll_no));?>
                <?php } ?>
            </div>
        </div>
    </div>

    <?php if ($is_obj) { ?>
    <div class="row mt-1">
        <?=mr_tile('indigo', 'Physics', 'fa-atom', $num($r->phy));?>
        <?=mr_tile('sky', 'Chemistry', 'fa-flask', $num($r->che));?>
        <?php if ($r->stream === 'Medical') { echo mr_tile('mint', 'Biology', 'fa-dna', $num($r->bio)); }
              else { echo mr_tile('amber', 'Maths', 'fa-square-root-alt', $num($r->math)); } ?>
    </div>
    <?php } ?>

    <div class="mr-card mt-2">
        <div class="row">
            <div class="col-6">
                <div class="mr-kv"><span>Roll No</span><b><?=html_escape($r->roll_no);?></b></div>
                <?php if (trim((string)$r->student_name) !== '') { ?><div class="mr-kv"><span>Student</span><b><?=html_escape($r->student_name);?></b></div><?php } ?>
                <?php if (trim((string)$r->mobile_no) !== '') { ?><div class="mr-kv"><span>Mobile</span><b><?=html_escape($r->mobile_no);?></b></div><?php } ?>
                <div class="mr-kv"><span>Test date</span><b><?=html_escape($r->test_date);?></b></div>
            </div>
            <div class="col-6">
                <?php if ($is_obj) { ?>
                <div class="mr-kv"><span>Stream</span><b><?=html_escape($r->stream);?></b></div>
                <div class="mr-kv"><span>Blank</span><b><?=$num($r->total_blank);?></b></div>
                <?php } else { ?>
                <div class="mr-kv"><span>Class</span><b><?=html_escape($r->class_name);?></b></div>
                <div class="mr-kv"><span>Subject</span><b><?=html_escape($r->subject);?></b></div>
                <?php } ?>
                <div class="mr-kv"><span>Uploaded</span><b><?=html_escape(date('d-m-Y', strtotime($r->date_upload)));?></b></div>
            </div>
        </div>
    </div>

    <div class="mr-card mt-2">
        <label class="mr-lbl">Correct roll number</label>
        <div class="input-group">
            <input type="text" class="form-control" id="mrEditRoll" data-id="<?=(int)$r->id;?>" value="<?=html_escape($r->roll_no);?>">
            <div class="input-group-append"><button type="button" class="btn mr-save" id="mrSaveRoll"><i class="fas fa-save"></i> Save</button></div>
        </div>
    </div>
</div>

<div class="mr-foot">
    <div class="mr-auto">
        <button type="button" class="btn mr-nav" id="mrPrev" title="Previous (←)"><i class="fas fa-chevron-left"></i></button>
        <span class="mx-2" id="mrPos"></span>
        <button type="button" class="btn mr-nav" id="mrNext" title="Next (→)"><i class="fas fa-chevron-right"></i></button>
    </div>
    <button type="button" class="btn mr-close" data-dismiss="modal">Close</button>
</div>
