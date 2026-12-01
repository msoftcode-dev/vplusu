<?php
// ---- quick stats -------------------------------------------------------------
$rows     = ($table_data != "" && $table_data->num_rows() > 0) ? $table_data->result() : [];
$is_obj   = (strtolower($result_type) === 'objective');
$searched = ($table_data != "");
$has_name = false;
$sum = 0; $top = null; $with_pct = 0; $pct_sum = 0;
foreach ($rows as $r) {
    if (trim((string)$r->student_name) !== '') { $has_name = true; }
    $sum += (float)$r->score;
    if ($top === null || (float)$r->score > $top) { $top = (float)$r->score; }
    if ((float)$r->out_of > 0) { $with_pct++; $pct_sum += ((float)$r->score / (float)$r->out_of) * 100; }
}
$count = count($rows);
$avg   = $count ? round($sum / $count, 1) : 0;
$avgp  = $with_pct ? round($pct_sum / $with_pct, 1) : 0;
function mr_pct($score, $out_of) { return ((float)$out_of > 0) ? ((float)$score / (float)$out_of) * 100 : 0; }
function mr_color($p) { return $p >= 75 ? 'success' : ($p >= 40 ? 'primary' : 'danger'); }
function mr_stat($color, $label, $icon, $val) {
    $tone = ['primary' => 'indigo', 'success' => 'mint', 'info' => 'sky', 'warning' => 'amber'][$color];
    return '<div class="col-6 col-xl-3 mb-3"><div class="mr-stat ' . $tone . '"><span class="ic"><i class="fas ' . $icon . '"></i></span>'
         . '<div><div class="num mr-n" data-n="' . $val . '">' . $val . '</div><small>' . $label . '</small></div></div></div>';
}
?>
<?= Modules::run('breadcrumb/breadCrumb') ?>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    .mr-chip { display:inline-flex; align-items:center; border:1px solid #d1d3e2; background:#fff; border-radius:20px; padding:4px 12px; font-size:12px; color:#5a5c69; margin:0 6px 6px 0; transition:.15s; text-decoration:none !important; }
    .mr-chip:hover { border-color:#4e73df; color:#4e73df; background:#eef1fc; transform:translateY(-1px); }
    .mr-chip b { color:#4e73df; margin-left:6px; }
    #mrTable tbody tr { cursor:pointer; transition:background .12s; }
    #mrTable tbody tr:hover { background:#f1f4ff; }
    #mrTable tbody tr.sel { background:#e3e9fd; }
    #mrTable td { vertical-align:middle !important; }
    #mrTable thead th { white-space:nowrap; }
    .mr-score { min-width:110px; }
    .mr-score .progress { height:5px; margin-top:4px; }
    .mr-bulk { display:none; align-items:center; animation:mrIn .2s; }
    @keyframes mrIn { from { opacity:0; transform:translateY(-6px); } to { opacity:1; transform:none; } }
    .mr-toast { position:fixed; right:22px; bottom:22px; z-index:2100; min-width:240px; display:none; box-shadow:0 .15rem 1.75rem 0 rgba(58,59,69,.25); }
    /* ===== pastel result modals (Plus Jakarta Sans) ===== */
    #mrViewModal, #mrDelModal, .mr-toast { font-family:'Plus Jakarta Sans','Nunito',sans-serif; color:#4a4e72; }
    #mrViewModal .modal-dialog { max-width:720px; }
    #mrViewModal .modal-content, #mrDelModal .modal-content { border:0; border-radius:20px; overflow:hidden; box-shadow:0 24px 70px rgba(80,90,170,.28); }
    .mr-head { display:flex; align-items:center; padding:14px 22px; background:linear-gradient(135deg,#dfe6ff 0%,#ebe3fc 55%,#fde8f1 100%); color:#33375c; }
    .mr-head .av { width:44px; height:44px; border-radius:14px; background:rgba(255,255,255,.8); color:#6b7ce8; font-weight:800; display:flex; align-items:center; justify-content:center; margin-right:14px; flex:none; box-shadow:0 4px 12px rgba(107,124,232,.18); }
    .mr-head h5 { margin:0; font-weight:800; font-size:17px; color:#33375c; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
    .mr-head .sub { font-size:12px; color:#6a6f94; }
    .mr-head .rank { background:rgba(255,255,255,.8); border-radius:14px; padding:5px 14px; text-align:center; line-height:1.1; margin-left:12px; }
    .mr-head .rank small { display:block; font-size:9px; font-weight:800; letter-spacing:.8px; color:#8a8eab; }
    .mr-head .rank b { font-size:20px; font-weight:800; color:#4a5bd6; }
    .mr-head .close { color:#33375c; opacity:.5; text-shadow:none; }
    .mr-head .close:hover { opacity:1; }
    .mr-body { background:#f7f8fd; padding:14px 22px 10px; }
    .mr-body .row { margin-left:-5px; margin-right:-5px; }
    .mr-body .row > [class*="col"] { padding-left:5px; padding-right:5px; }
    .mr-ring { position:relative; width:92px; height:92px; margin-right:6px; }
    .mr-ring svg { transform:rotate(-90deg); }
    .mr-ring .t { position:absolute; inset:0; display:flex; align-items:center; justify-content:center; font-weight:800; font-size:21px; color:#33375c; }
    .mr-ring .t em { font-style:normal; font-size:11px; color:#8a8eab; margin-left:1px; margin-top:6px; }
    .mr-ring circle.v { transition:stroke-dashoffset .9s ease; }
    .mr-tile { display:flex; align-items:center; border-radius:14px; padding:10px 12px; height:100%; }
    .mr-tile .ic { width:34px; height:34px; border-radius:50%; background:rgba(255,255,255,.8); display:flex; align-items:center; justify-content:center; font-size:14px; margin-right:10px; flex:none; }
    .mr-tile .v { font-size:22px; font-weight:800; line-height:1.05; word-break:break-all; }
    .mr-tile .v .of { font-size:12px; font-weight:700; opacity:.6; margin-left:2px; }
    .mr-tile small { font-size:10px; font-weight:800; letter-spacing:.6px; text-transform:uppercase; opacity:.75; }
    .mr-tile.indigo { background:#e3e8ff; color:#4152c9; } .mr-tile.indigo .ic { color:#6b7ce8; }
    .mr-tile.mint   { background:#dcf5ea; color:#1f8a63; } .mr-tile.mint .ic   { color:#4cc596; }
    .mr-tile.rose   { background:#fde4e8; color:#c0485f; } .mr-tile.rose .ic   { color:#f08a9d; }
    .mr-tile.amber  { background:#fff1d6; color:#a2700f; } .mr-tile.amber .ic  { color:#f2b940; }
    .mr-tile.sky    { background:#dff3fb; color:#1d7fa3; } .mr-tile.sky .ic    { color:#52b8dd; }
    .mr-card { background:#fff; border:1px solid #e8eaf6; border-radius:14px; padding:6px 14px; }
    .mr-kv { display:flex; justify-content:space-between; padding:6px 0; border-bottom:1px solid #f0f1fa; font-size:13px; }
    .mr-kv span { color:#8a8eab; } .mr-kv b { color:#33375c; text-align:right; font-weight:700; }
    .mr-card .col-6 .mr-kv:last-child { border-bottom:0; }
    .mr-lbl { font-size:11px; font-weight:800; letter-spacing:.5px; text-transform:uppercase; color:#8a8eab; margin:6px 0 4px; display:block; }
    .mr-card .form-control { border-radius:10px 0 0 10px; border-color:#e0e3f3; height:34px; font-size:13px; }
    .mr-card .form-control:focus { border-color:#9aa8f5; box-shadow:0 0 0 .15rem rgba(140,155,245,.2); }
    .mr-card { padding-bottom:10px; }
    .mr-save { background:#dfe5ff; color:#3446c4; border:0; border-radius:0 10px 10px 0; font-weight:700; font-size:13px; }
    .mr-save:hover { background:#cdd6ff; }
    .mr-foot { display:flex; align-items:center; background:#fff; border-top:1px solid #eef0fa; padding:10px 22px; }
    .mr-foot #mrPos { font-size:12px; color:#8a8eab; font-weight:700; }
    .mr-nav { width:34px; height:34px; padding:0; border-radius:10px; background:#eef0fa; color:#6b7ce8; border:0; }
    .mr-nav:hover:not(:disabled) { background:#dfe5ff; }
    .mr-nav:disabled { opacity:.4; }
    .mr-close { background:#eef0fa; color:#6a6f94; border:0; border-radius:10px; font-weight:700; padding:7px 20px; }
    .mr-close:hover { background:#e2e5f5; }
    .mr-delbox { text-align:center; padding:28px 26px 24px; background:#fff; }
    .mr-delbox .bin { width:64px; height:64px; border-radius:50%; background:#fde4e8; color:#f08a9d; font-size:26px; display:inline-flex; align-items:center; justify-content:center; box-shadow:0 0 0 8px rgba(240,138,157,.15); }
    .mr-delbox h5 { margin:16px 0 4px; font-weight:800; color:#33375c; }
    .mr-delbox p { color:#8a8eab; margin-bottom:20px; font-size:14px; }
    .mr-del { background:#f9b4c0; color:#8f1f38; border:0; border-radius:10px; font-weight:700; padding:7px 20px; }
    .mr-del:hover { background:#f5a0b0; }

    /* ===== pastel page ===== */
    .mr-page { font-family:'Plus Jakarta Sans','Nunito',sans-serif; color:#4a4e72; }
    .mr-page .card { border-radius:16px; border:1px solid #e8eaf6; border-left:4px solid #9aa8f5; box-shadow:0 8px 30px rgba(107,124,232,.10) !important; }
    .mr-page .card-header { background:#fff; border-bottom:1px solid #eef0fa; border-radius:16px 16px 0 0; }
    .mr-page .card-header h4 { color:#33375c !important; font-weight:800; }
    .mr-page label.small { color:#8a8eab !important; letter-spacing:.4px; text-transform:uppercase; font-size:11px; font-weight:800; }
    .mr-page .form-control { border-radius:10px; border-color:#e0e3f3; height:40px; font-size:14px; color:#4a4e72; }
    .mr-page .form-control:focus { border-color:#9aa8f5; box-shadow:0 0 0 .2rem rgba(140,155,245,.2); }
    .mr-btn { background:#dfe5ff; color:#3446c4; border:0; border-radius:12px; font-weight:700; height:40px; display:inline-flex; align-items:center; justify-content:center; padding:0 18px; transition:.15s; }
    .mr-btn.btn-sm { height:34px; padding:0 14px; border-radius:10px; }
    .mr-btn:hover { background:#cdd6ff; color:#2b3bb3; transform:translateY(-1px); box-shadow:0 6px 16px rgba(107,124,232,.25); }
    .mr-btn i { margin-right:6px; }
    .mr-page .mr-chip { border-color:#e0e3f3; background:#fff; color:#6a6f94; font-weight:600; }
    .mr-page .mr-chip:hover { border-color:#9aa8f5; background:#f0f3ff; color:#3446c4; }
    .mr-page .mr-chip b { background:#e3e8ff; color:#4152c9; border-radius:10px; padding:0 7px; font-size:11px; }

    .mr-stat { display:flex; align-items:center; border-radius:16px; padding:14px 16px; height:100%; transition:.15s; }
    .mr-stat:hover { transform:translateY(-2px); box-shadow:0 10px 24px rgba(80,90,170,.12); }
    .mr-stat .ic { width:44px; height:44px; border-radius:50%; background:rgba(255,255,255,.8); display:flex; align-items:center; justify-content:center; font-size:18px; margin-right:14px; flex:none; }
    .mr-stat .num { font-size:28px; font-weight:800; line-height:1; }
    .mr-stat small { font-size:10.5px; font-weight:800; letter-spacing:.6px; text-transform:uppercase; opacity:.75; }
    .mr-stat.indigo { background:#e3e8ff; color:#4152c9; } .mr-stat.indigo .ic { color:#6b7ce8; }
    .mr-stat.mint   { background:#dcf5ea; color:#1f8a63; } .mr-stat.mint .ic   { color:#4cc596; }
    .mr-stat.sky    { background:#dff3fb; color:#1d7fa3; } .mr-stat.sky .ic    { color:#52b8dd; }
    .mr-stat.amber  { background:#fff1d6; color:#a2700f; } .mr-stat.amber .ic  { color:#f2b940; }

    .mr-bulk { background:#fde8ec; border:1px solid #f9cdd5; border-radius:12px; padding:8px 14px; color:#b53a52; }
    .mr-bulk .btn-link { color:#b53a52; font-weight:600; }

    .mr-page .mr-table { border:0; color:#4a4e72; }
    .mr-page .mr-table thead th { background:#f4f6ff; color:#7a7fa3; font-size:11px; text-transform:uppercase; letter-spacing:.5px; border:0 !important; padding:12px 10px; }
    .mr-page .mr-table thead th:first-child { border-radius:12px 0 0 12px; }
    .mr-page .mr-table thead th:last-child { border-radius:0 12px 12px 0; }
    .mr-page .mr-table td { border-top:0; border-bottom:1px solid #f0f1fa; padding:11px 10px; }
    #mrTable tbody tr:hover { background:#f6f8ff; }
    #mrTable tbody tr.sel { background:#eaeeff; }
    .mr-pill { background:#eef0fa; color:#6a6f94; font-size:11px; font-weight:700; padding:3px 10px; border-radius:10px; }
    .mr-page .text-success { color:#2f9c75 !important; } .mr-page .text-primary { color:#4a5bd6 !important; } .mr-page .text-danger { color:#d4627a !important; }
    .mr-page .progress { background:#eceef8; border-radius:8px; height:5px; }
    .mr-page .progress-bar.bg-success { background:#7ad9b3 !important; } .mr-page .progress-bar.bg-primary { background:#8c9bf5 !important; } .mr-page .progress-bar.bg-danger { background:#f4a3b2 !important; }
    .mr-act { width:32px; height:32px; padding:0; border:0; border-radius:10px; margin:0 2px; transition:.15s; }
    .mr-act.view { background:#e3e8ff; color:#4a5bd6; } .mr-act.view:hover { background:#cdd6ff; transform:translateY(-1px); }
    .mr-act.del { background:#fde4e8; color:#d4627a; }  .mr-act.del:hover { background:#f9cdd5; transform:translateY(-1px); }
    .mr-page .page-item.active .page-link { background:#8c9bf5; border-color:#8c9bf5; color:#fff; }
    .mr-page .page-link { color:#6a6f94; border-color:#eef0fa; border-radius:8px; margin:0 2px; }
    .mr-page .dataTables_filter input, .mr-page .dataTables_length select { border-radius:10px; border:1px solid #e0e3f3; padding:4px 10px; }
    .mr-page .dt-buttons .btn, .mr-page .dt-button { background:#eef0fa !important; color:#6a6f94 !important; border:0 !important; border-radius:10px !important; font-weight:600; font-size:12px; padding:6px 14px !important; box-shadow:none !important; }
    .mr-page .dt-buttons .btn:hover, .mr-page .dt-button:hover { background:#dfe5ff !important; color:#3446c4 !important; }
    .mr-toast { border:0; border-radius:12px; font-weight:600; }
    .mr-toast.alert-success { background:#dcf5ea; color:#1f8a63; } .mr-toast.alert-danger { background:#fde4e8; color:#b53a52; } .mr-toast.alert-warning { background:#fff1d6; color:#a2700f; }
</style>

<div class="container-fluid mr-page">
<?php if(isset($flash)){echo $flash;}?>

<div class="card border-left-success shadow mb-4">
    <div class="card-header py-3 d-flex flex-wrap align-items-center">
        <h4 class="m-0 font-weight-bold text-primary mr-auto"><?=html_escape($heading);?></h4>
        <a href="results/upload_result" class="btn mr-btn btn-sm"><i class="fas fa-upload fa-sm"></i> Upload Results</a>
    </div>
    <div class="card-body">
        <?=form_open('results/manage',['id'=>'showQuickresult','method'=>'GET']);?>
        <div class="row">
            <div class="col-md-3 mb-2">
                <label class="small font-weight-bold text-gray-600 mb-1">Test Date</label>
                <input type="text" name="test_date" class="form-control form-control-user" placeholder="dd-mm-yyyy" id="test_date" required autocomplete="off" value="<?=html_escape($test_date);?>">
            </div>
            <div class="col-md-3 mb-2">
                <label class="small font-weight-bold text-gray-600 mb-1">Choose Stream</label>
                <?=form_dropdown('stream', [""=>"All streams","Medical"=>"Medical","Non-Medical"=>"Non-Medical"], $stream, ['class'=>'form-control stream_selected form-control-select']);?>
            </div>
            <div class="col-md-3 mb-2">
                <label class="small font-weight-bold text-gray-600 mb-1">Result Type</label>
                <?=form_dropdown('result_type', [""=>"Result Type","objective"=>"Objective","subjective"=>"Subjective"], $result_type, ['class'=>'form-control type_selected form-control-select','required'=>'required']);?>
            </div>
            <div class="col-md-3 mb-2">
                <label class="d-block small mb-1">&nbsp;</label>
                <button type="submit" class="btn mr-btn btn-block"><i class="fas fa-search fa-sm"></i> Show Result</button>
            </div>
        </div>
        </form>
        <?php if(!empty($recent)){ ?>
        <div class="mt-2">
            <span class="small font-weight-bold text-gray-600 mr-2"><i class="fas fa-history"></i> Recent uploads:</span>
            <?php foreach($recent as $rc): ?>
            <a class="mr-chip" href="results/manage?test_date=<?=urlencode($rc->test_date);?>&stream=<?=urlencode($rc->stream);?>&result_type=<?=urlencode($rc->result_type);?>">
                <?=html_escape($rc->test_date);?> &middot; <?=ucfirst(html_escape($rc->result_type));?><?=($rc->result_type==='objective' && $rc->stream!=='') ? ' &middot; '.html_escape($rc->stream) : '';?><b><?=(int)$rc->total;?></b>
            </a>
            <?php endforeach; ?>
        </div>
        <?php } ?>
    </div>
</div>

<?php if(!$searched){ ?>
    <div class="card shadow mb-4"><div class="card-body text-center text-muted py-5">
        <i class="fas fa-hand-pointer fa-3x mb-3 text-gray-300"></i>
        <h5>Pick a test date and result type</h5>
        <p class="mb-0">Or choose one of the recent uploads above.</p>
    </div></div>
<?php } elseif($count === 0){ ?>
    <div class="card shadow mb-4"><div class="card-body text-center text-muted py-5">
        <i class="far fa-folder-open fa-3x mb-3 text-gray-300"></i>
        <h5>No results found</h5>
        <p class="mb-3">Nothing is uploaded for <?=html_escape($test_date);?> (<?=html_escape($result_type);?><?=$stream!=''?', '.html_escape($stream):'';?>).</p>
        <a href="results/upload_result" class="btn mr-btn btn-sm"><i class="fas fa-upload"></i> Upload results</a>
    </div></div>
<?php } else { ?>
    <div class="row">
        <?=mr_stat('primary','Students','fa-users',$count);?>
        <?=mr_stat('success','Highest score','fa-trophy',$top);?>
        <?=mr_stat('info','Average score','fa-chart-line',$avg);?>
        <?=mr_stat('warning','Average %','fa-percentage',$avgp);?>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="mr-bulk mb-3" id="mrBulk">
                <b><span id="mrSelCount">0</span> selected</b>
                <button type="button" class="btn btn-link btn-sm text-danger" id="mrClearSel">Clear</button>
                <button type="button" class="btn mr-del btn-sm ml-auto" id="mrBulkDel"><i class="fas fa-trash"></i> Delete selected</button>
            </div>

            <div class="table-responsive">
            <table class="table mr-table" id="mrTable" width="100%">
                <?php if($is_obj){ ?>
                <thead><tr>
                    <th class="no-export" style="width:30px"><input type="checkbox" id="mrAll"></th>
                    <th>Rank</th><th>Roll No</th><th>Stream</th><th>PHY</th><th>CHE</th><th>BIO / MATH</th>
                    <th>Total</th><th>Score</th><th>Test Date</th><th class="no-export text-center">Actions</th>
                </tr></thead>
                <tbody>
                <?php foreach($rows as $d):
                    $bm = ($d->stream == 'Medical') ? $d->bio.' (BIO)' : (($d->stream == 'Non-Medical') ? $d->math.' (MATH)' : '');
                    $p = mr_pct($d->score,$d->out_of); $c = mr_color($p);
                ?>
                <tr data-id="<?=(int)$d->id;?>">
                    <td><input type="checkbox" class="mr-check" value="<?=(int)$d->id;?>"></td>
                    <td data-order="<?=(int)$d->rank;?>"><?php if($d->rank==1){ ?><i class="fas fa-medal" style="color:#f6c23e"></i> <?php } elseif($d->rank==2){ ?><i class="fas fa-medal" style="color:#b7b9cc"></i> <?php } elseif($d->rank==3){ ?><i class="fas fa-medal" style="color:#c97b3a"></i> <?php } ?><b class="text-primary"><?=html_escape($d->rank);?></b></td>
                    <td class="font-weight-bold"><?=html_escape($d->roll_no);?></td>
                    <td><span class="mr-pill"><?=html_escape($d->stream);?></span></td>
                    <td><?=html_escape($d->phy);?></td>
                    <td><?=html_escape($d->che);?></td>
                    <td><?=html_escape($bm);?></td>
                    <td><?=html_escape($d->out_of);?></td>
                    <td class="mr-score" data-order="<?=(float)$d->score;?>"><b class="text-<?=$c;?>"><?=html_escape($d->score);?></b> <small class="text-muted"><?=round($p);?>%</small><div class="progress"><div class="progress-bar bg-<?=$c;?>" style="width:<?=max(0,min(100,$p));?>%"></div></div></td>
                    <td><?=html_escape($d->test_date);?></td>
                    <td class="text-center text-nowrap">
                        <button type="button" class="btn mr-act view mrView" data-id="<?=(int)$d->id;?>" title="View"><i class="fas fa-eye"></i></button>
                        <button type="button" class="btn mr-act del mrDel" data-id="<?=(int)$d->id;?>" data-roll="<?=html_escape($d->roll_no);?>" title="Delete"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
                <?php } else { ?>
                <thead><tr>
                    <th class="no-export" style="width:30px"><input type="checkbox" id="mrAll"></th>
                    <th>Rank</th><?php if($has_name){ ?><th>Name</th><?php } ?><th>Roll No</th><th>Class</th><th>Subject</th>
                    <th>Total</th><th>Obtained</th><th>Test Date</th><th class="no-export text-center">Actions</th>
                </tr></thead>
                <tbody>
                <?php foreach($rows as $d): $p = mr_pct($d->score,$d->out_of); $c = mr_color($p); ?>
                <tr data-id="<?=(int)$d->id;?>">
                    <td><input type="checkbox" class="mr-check" value="<?=(int)$d->id;?>"></td>
                    <td data-order="<?=(int)$d->rank;?>"><?php if($d->rank==1){ ?><i class="fas fa-medal" style="color:#f6c23e"></i> <?php } elseif($d->rank==2){ ?><i class="fas fa-medal" style="color:#b7b9cc"></i> <?php } elseif($d->rank==3){ ?><i class="fas fa-medal" style="color:#c97b3a"></i> <?php } ?><b class="text-primary"><?=html_escape($d->rank);?></b></td>
                    <?php if($has_name){ ?><td><?=html_escape($d->student_name);?></td><?php } ?>
                    <td class="font-weight-bold"><?=html_escape($d->roll_no);?></td>
                    <td><?=html_escape($d->class_name);?></td>
                    <td><?=html_escape($d->subject);?></td>
                    <td><?=html_escape($d->out_of);?></td>
                    <td class="mr-score" data-order="<?=(float)$d->score;?>"><b class="text-<?=$c;?>"><?=html_escape($d->score);?></b> <small class="text-muted"><?=round($p);?>%</small><div class="progress"><div class="progress-bar bg-<?=$c;?>" style="width:<?=max(0,min(100,$p));?>%"></div></div></td>
                    <td><?=html_escape($d->test_date);?></td>
                    <td class="text-center text-nowrap">
                        <button type="button" class="btn mr-act view mrView" data-id="<?=(int)$d->id;?>" title="View"><i class="fas fa-eye"></i></button>
                        <button type="button" class="btn mr-act del mrDel" data-id="<?=(int)$d->id;?>" data-roll="<?=html_escape($d->roll_no);?>" title="Delete"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
                <?php } ?>
            </table>
            </div>
        </div>
    </div>
<?php } ?>
</div>

<!-- view modal -->
<div class="modal fade" id="mrViewModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content" id="mrViewBody"></div>
  </div>
</div>

<!-- delete modal -->
<div class="modal fade" id="mrDelModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document" style="max-width:400px">
    <div class="modal-content">
      <div class="mr-delbox">
        <span class="bin"><i class="fas fa-trash-alt"></i></span>
        <h5 id="mrDelTitle">Delete result?</h5>
        <p id="mrDelText">This cannot be undone.</p>
        <button type="button" class="btn mr-close mr-2" data-dismiss="modal">Cancel</button>
        <button type="button" class="btn mr-del" id="mrDelConfirm"><i class="fas fa-trash"></i> Delete</button>
      </div>
    </div>
  </div>
</div>

<div class="alert mr-toast" id="mrToast"></div>
<input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" value="<?=$this->security->get_csrf_hash();?>">

<script>
$(document).ready(function(){
    function token(){ return $('input[name=csrf_token]').first().val(); }
    function setToken(t){ if(t){ $('input[name=csrf_token]').val(t); } }
    function toast(cls, msg){
        $("#mrToast").stop(true,true).attr('class','alert mr-toast alert-'+cls).text(msg).fadeIn(150).delay(2600).fadeOut(300);
    }
    function backUrl(){
        var td = $("#test_date").val(), ty = $(".type_selected").val(), st = $(".stream_selected").val();
        return (td && ty) ? "results/manage?test_date="+encodeURIComponent(td)+"&stream="+encodeURIComponent(st)+"&result_type="+encodeURIComponent(ty) : "results/manage";
    }
    if($.fn.datepicker){ $("#test_date").datepicker({dateFormat:"dd-mm-yy"}); }

    // count-up on stat cards
    $(".mr-n").each(function(){
        var $e = $(this), to = parseFloat($e.data('n')) || 0, dec = (String($e.data('n')).indexOf('.') > -1) ? 1 : 0;
        $({n:0}).animate({n:to}, {duration:700, step:function(v){ $e.text(v.toFixed(dec)); }, complete:function(){ $e.text(to.toFixed(dec)); }});
    });

    var table = null;
    if($("#mrTable").length){
        table = $('#mrTable').DataTable({
            pageLength: 50,
            lengthMenu: [[25, 50, 100, 250, -1], [25, 50, 100, 250, 'All']],
            order: [[1,'asc']],
            columnDefs: [{ orderable:false, targets:[0,-1] }],
            dom: "<'row mb-2'<'col-md-6'B><'col-md-6'f>>rt<'row mt-2'<'col-md-4'l><'col-md-4 text-center'i><'col-md-4'p>>",
            buttons: { buttons: ['copy','csv','excel','pdf','print'].map(function(t){
                return { extend:t, exportOptions:{ columns: ':not(.no-export)' } };
            }) }
        });
    }

    // ---- selection ----
    function selectedIds(){ var ids = []; if(table){ table.$('.mr-check:checked').each(function(){ ids.push($(this).val()); }); } return ids; }
    function refreshBulk(){ var n = selectedIds().length; $("#mrSelCount").text(n); $("#mrBulk").css('display', n ? 'flex' : 'none'); }
    $("#mrAll").on('change', function(){
        var on = this.checked;
        table.$('.mr-check').prop('checked', on).closest('tr').toggleClass('sel', on);
        refreshBulk();
    });
    $("#mrTable").on('click', '.mr-check', function(e){ e.stopPropagation(); });
    $("#mrTable").on('change', '.mr-check', function(){ $(this).closest('tr').toggleClass('sel', this.checked); refreshBulk(); });
    $("#mrClearSel").click(function(){ table.$('.mr-check').prop('checked', false).closest('tr').removeClass('sel'); $("#mrAll").prop('checked', false); refreshBulk(); });

    // ---- view (click row or eye), with prev / next ----
    function orderedIds(){
        var ids = [];
        table.rows({order:'applied', search:'applied'}).nodes().each(function(n){ ids.push(String($(n).data('id'))); });
        return ids;
    }
    function loadResult(id){
        $("#mrViewBody").html('<div class="p-5 text-center text-muted"><i class="fas fa-spinner fa-spin fa-2x"></i></div>');
        $.ajax({
            method:"POST", url:"results/viewStudentResult", dataType:'json',
            data:{id:id, csrf_token:token()},
            success:function(d){
                setToken(d.token); $("#mrViewBody").html(d.popup);
                var ids = orderedIds(), i = ids.indexOf(String(id));
                $("#mrPos").text(i > -1 ? (i+1)+' of '+ids.length : '');
                $("#mrPrev").prop('disabled', i <= 0).data('id', i > 0 ? ids[i-1] : '');
                $("#mrNext").prop('disabled', i < 0 || i >= ids.length-1).data('id', (i > -1 && i < ids.length-1) ? ids[i+1] : '');
                var ring = $("#mrViewBody .mr-ring circle.v");
                if(ring.length){ var off = ring.data('off'); setTimeout(function(){ ring.attr('stroke-dashoffset', off); }, 60); }
            },
            error:function(){ $("#mrViewBody").html('<div class="p-4 text-danger">Could not load the result.</div>'); }
        });
    }
    function openResult(id){ $("#mrViewModal").modal('show'); loadResult(id); }
    $("#mrTable").on('click', '.mrView', function(e){ e.stopPropagation(); openResult($(this).data('id')); });
    $("#mrTable tbody").on('click', 'tr', function(e){
        if($(e.target).closest('input,button,a').length){ return; }
        openResult($(this).data('id'));
    });
    $("#mrViewModal").on('click', '#mrPrev:not(:disabled), #mrNext:not(:disabled)', function(){ loadResult($(this).data('id')); });
    $(document).on('keydown', function(e){
        if(!$("#mrViewModal").hasClass('show') || $(e.target).is('input,textarea,select')){ return; }
        if(e.key === 'ArrowLeft'){ $("#mrPrev:not(:disabled)").click(); }
        if(e.key === 'ArrowRight'){ $("#mrNext:not(:disabled)").click(); }
    });

    // ---- edit roll no (inside view modal) ----
    $("#mrViewModal").on('click', '#mrSaveRoll', function(){
        var roll = $.trim($("#mrEditRoll").val()), id = $("#mrEditRoll").data('id');
        if(roll.length < 4){ toast('warning', 'Roll no must be at least 4 characters.'); return; }
        var $b = $(this).prop('disabled', true);
        $.ajax({
            method:"POST", url:"results/updateRollNo", dataType:'json',
            data:{id:id, roll_no:roll, csrf_token:token()},
            success:function(d){
                setToken(d.token); $b.prop('disabled', false);
                if(d.msg === "Roll No Updated Successfully"){
                    toast('success', d.msg);
                    $("#mrViewModal").one('hidden.bs.modal', function(){ location.replace(backUrl()); }).modal('hide');
                } else { toast('danger', d.msg || 'Could not update.'); }
            },
            error:function(){ $b.prop('disabled', false); toast('danger', 'Server error.'); }
        });
    });

    // ---- delete (single + bulk) ----
    var delIds = [];
    $("#mrTable").on('click', '.mrDel', function(e){
        e.stopPropagation();
        delIds = [String($(this).data('id'))];
        $("#mrDelTitle").text('Delete this result?');
        $("#mrDelText").text('Roll no ' + $(this).data('roll') + ' will be removed. This cannot be undone.');
        $("#mrDelModal").modal('show');
    });
    $("#mrBulkDel").on('click', function(){
        delIds = selectedIds();
        if(!delIds.length){ return; }
        $("#mrDelTitle").text('Delete ' + delIds.length + ' results?');
        $("#mrDelText").text('The selected results will be removed. This cannot be undone.');
        $("#mrDelModal").modal('show');
    });
    $("#mrDelConfirm").on('click', function(){
        if(!delIds.length){ return; }
        var $b = $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Deleting…');
        $.ajax({
            method:"POST", url:"results/delete_result_files", dataType:'json',
            data:{delete_all:delIds, csrf_token:token()},
            success:function(d){
                setToken(d.token);
                $b.prop('disabled', false).html('<i class="fas fa-trash"></i> Delete');
                if(d.msg === 'Done'){
                    $("#mrDelModal").modal('hide');
                    toast('success', 'Deleted successfully');
                    setTimeout(function(){ location.replace(backUrl()); }, 700);
                } else { toast('danger', d.msg || 'Could not delete.'); }
            },
            error:function(){ $b.prop('disabled', false).html('<i class="fas fa-trash"></i> Delete'); toast('danger', 'Server error.'); }
        });
    });
});
</script>
