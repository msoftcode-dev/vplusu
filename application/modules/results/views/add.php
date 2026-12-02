<?= Modules::run('breadcrumb/breadCrumb') ?>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    /* ===== font ===== */
    .ri-page, #riModal { font-family:'Plus Jakarta Sans','Nunito',sans-serif; color:#4a4e72; }
    .ri-page h4, .ri-page h5, .ri-page h6, #riModal h4, #riModal h5, #riModal h6 { font-family:'Plus Jakarta Sans','Nunito',sans-serif; }

    /* ===== pastel tokens =====
       ink #33375c  muted #8a8eab  line #e8eaf6  bg #f7f8fd
       indigo #e3e8ff/#6b7ce8  mint #dcf5ea/#5fd0a3  rose #fde4e8/#f08a9d  amber #fff3dc/#f6c453 */

    /* ===== page ===== */
    .ri-page .card { border-radius:16px; border:1px solid #e8eaf6; border-left:4px solid #9aa8f5; box-shadow:0 8px 30px rgba(107,124,232,.10) !important; }
    .ri-page .card-header { background:#fff; border-bottom:1px solid #eef0fa; border-radius:16px 16px 0 0; }
    .ri-page .card-header h4 { color:#33375c !important; font-weight:800; }
    .ri-btn { background:#dfe5ff; color:#3446c4; border:0; border-radius:12px; font-weight:700; padding:10px 20px; transition:.15s; }
    .ri-btn:hover { background:#cdd6ff; color:#2b3bb3; transform:translateY(-1px); box-shadow:0 6px 16px rgba(107,124,232,.25); }
    .ri-btn:disabled { background:#eceef8; color:#a6a9c4; transform:none; box-shadow:none; }
    .ri-btn-out { background:#fff; color:#6b7ce8; border:1px solid #d6dcfb; border-radius:10px; font-weight:600; }
    .ri-btn-out:hover { background:#f0f2ff; color:#3446c4; }

    .ri-steps { display:flex; align-items:center; }
    .ri-steps .st { display:flex; align-items:center; color:#a6a9c4; font-weight:700; font-size:.85rem; }
    .ri-steps .st .dot { width:30px; height:30px; border-radius:50%; background:#eef0fa; color:#8a8eab; display:flex; align-items:center; justify-content:center; margin-right:9px; transition:.25s; }
    .ri-steps .st.active { color:#4a5bd6; }
    .ri-steps .st.active .dot { background:#8c9bf5; color:#fff; box-shadow:0 0 0 5px rgba(140,155,245,.22); }
    .ri-steps .st.done { color:#2f9c75; }
    .ri-steps .st.done .dot { background:#7ad9b3; color:#fff; }
    .ri-steps .bar { flex:1; height:3px; border-radius:3px; background:#eef0fa; margin:0 12px; min-width:24px; }
    .ri-steps .bar.done { background:#a9e8cf; }

    .ri-drop { border:2px dashed #c9d1fa; border-radius:16px; background:#f7f8ff; padding:40px 20px; text-align:center; cursor:pointer; display:block; margin:0; transition:.2s; }
    .ri-drop:hover, .ri-drop.drag { border-color:#8c9bf5; background:#eef1ff; transform:translateY(-1px); }
    .ri-drop .ico { font-size:46px; color:#8c9bf5; transition:.2s; }
    .ri-drop.drag .ico { transform:scale(1.15); }
    .ri-drop h5 { color:#33375c; font-weight:800; }
    .ri-drop input[type=file] { display:none; }
    .ri-chipfile { display:none; align-items:center; border:1px solid #c9d1fa; background:#f0f3ff; border-radius:14px; padding:13px 16px; animation:riIn .25s; }
    .ri-chipfile .ico { font-size:28px; color:#5fd0a3; margin-right:12px; }
    .ri-chipfile .x { margin-left:auto; border:0; background:transparent; color:#8a8eab; font-size:18px; }
    .ri-chipfile .x:hover { color:#f08a9d; }
    .ri-sample { display:flex; align-items:center; padding:12px 14px; border:1px solid #e8eaf6; border-radius:14px; margin-bottom:10px; color:#4a4e72; transition:.15s; text-decoration:none !important; background:#fff; }
    .ri-sample:hover { border-color:#b9c4fb; box-shadow:0 8px 22px rgba(107,124,232,.15); color:#3446c4; transform:translateY(-1px); }
    .ri-sample .i { width:40px; height:40px; border-radius:12px; background:#dcf5ea; color:#2f9c75; display:flex; align-items:center; justify-content:center; margin-right:12px; flex:none; }
    .ri-sample:nth-of-type(2) .i { background:#fde4e8; color:#d4627a; }
    .ri-sample:nth-of-type(3) .i { background:#fff3dc; color:#b8800f; }
    .ri-sample .dl { margin-left:auto; color:#c1c4dc; }

    /* ===== modal ===== */
    #riModal .modal-dialog { width:calc(100% - 2rem); max-width:1240px; margin:1rem auto; }
    #riModal .modal-content { border:0; border-radius:20px; overflow:hidden; box-shadow:0 24px 70px rgba(80,90,170,.28); }
    #riModal .ri-head { background:linear-gradient(135deg,#dfe6ff 0%,#ebe3fc 55%,#fde8f1 100%); color:#33375c; padding:20px 28px 16px; position:relative; overflow:hidden; }
    #riModal .ri-head:after { content:""; position:absolute; right:-50px; top:-70px; width:220px; height:220px; border-radius:50%; background:rgba(255,255,255,.45); }
    #riModal .ri-head .ico { width:48px; height:48px; border-radius:14px; background:rgba(255,255,255,.75); color:#6b7ce8; display:flex; align-items:center; justify-content:center; font-size:21px; margin-right:14px; flex:none; box-shadow:0 4px 12px rgba(107,124,232,.18); }
    #riModal .ri-head h5 { margin:0; font-weight:800; color:#33375c; }
    #riModal .ri-head .sub { color:#6a6f94; font-size:13px; margin-top:2px; word-break:break-all; }
    #riModal .ri-head .close { color:#33375c; opacity:.55; text-shadow:none; position:relative; z-index:1; }
    #riModal .ri-head .close:hover { opacity:1; }
    #riModal .ri-prog { display:flex; align-items:center; margin-top:16px; position:relative; z-index:1; }
    #riModal .ri-prog .p { display:flex; align-items:center; font-size:12px; font-weight:700; color:#8a8eab; }
    #riModal .ri-prog .p span { width:24px; height:24px; border-radius:50%; border:2px solid #c3c8e6; display:flex; align-items:center; justify-content:center; margin-right:7px; font-size:11px; background:rgba(255,255,255,.5); }
    #riModal .ri-prog .p.on { color:#33375c; }
    #riModal .ri-prog .p.on span { background:#8c9bf5; color:#fff; border-color:#8c9bf5; }
    #riModal .ri-prog .p.ok { color:#2f9c75; }
    #riModal .ri-prog .p.ok span { background:#7ad9b3; border-color:#7ad9b3; color:#fff; }
    #riModal .ri-prog .ln { flex:1; height:2px; background:#c9cdea; margin:0 10px; max-width:70px; }
    #riModal .modal-body { max-height:calc(100vh - 190px); overflow-y:auto; overflow-x:hidden; background:#f7f8fd; padding:18px 26px 8px; }
    #riModal .modal-body .row { margin-left:-8px; margin-right:-8px; }
    #riModal .modal-body .row > [class*="col-"] { padding-left:8px; padding-right:8px; min-width:0; }
    #riModal .modal-footer { background:#fff; border-top:1px solid #eef0fa; padding:14px 26px; }
    #riModal .modal-footer .note { margin-right:auto; color:#8a8eab; font-size:13px; }
    #riModal .modal-footer .note b { color:#2f9c75; }
    #riModal .modal-footer .btn { border-radius:12px; padding:10px 22px; font-weight:700; border:0; }
    #riModal .btn-cancel { background:#eef0fa; color:#6a6f94; }
    #riModal .btn-cancel:hover { background:#e2e5f5; }
    #riModal .btn-go { background:linear-gradient(135deg,#b9f0d9,#8fe0bd); color:#146a4c; box-shadow:0 8px 20px rgba(95,208,163,.35); }
    #riModal .btn-go:hover:not(:disabled) { transform:translateY(-1px); box-shadow:0 10px 24px rgba(95,208,163,.45); }
    #riModal .btn-go:disabled { background:#eceef8; color:#a6a9c4; box-shadow:none; }

    .ri-sec { background:#fff; border:1px solid #e8eaf6; border-radius:16px; padding:18px 20px; margin-bottom:12px; animation:riIn .25s; box-shadow:0 2px 10px rgba(107,124,232,.05); }
    .ri-sec .tt { display:flex; align-items:center; margin-bottom:14px; }
    .ri-sec .tt .n { width:28px; height:28px; border-radius:50%; background:#e3e8ff; color:#5566dc; font-weight:800; font-size:13px; display:flex; align-items:center; justify-content:center; margin-right:10px; flex:none; }
    .ri-sec .tt h6 { margin:0; font-weight:800; color:#33375c; font-size:15px; }
    .ri-sec .tt .hint { margin-left:auto; font-size:12px; }
    .ri-link { font-weight:700; font-size:13px; color:#6b7ce8; }
    .ri-link:hover { color:#3446c4; text-decoration:none; }

    .ri-opt { border:2px solid #eceef8; border-radius:14px; padding:14px 16px; cursor:pointer; position:relative; transition:.18s; background:#fff; display:flex; align-items:center; }
    .ri-opt:hover { border-color:#c3cbf9; transform:translateY(-2px); box-shadow:0 10px 24px rgba(107,124,232,.14); }
    .ri-opt .i { width:46px; height:46px; border-radius:14px; background:#f1f2f9; color:#a6a9c4; display:flex; align-items:center; justify-content:center; font-size:19px; margin-right:14px; flex:none; transition:.18s; }
    .ri-opt b { color:#33375c; }
    .ri-opt.on { border-color:#9aa8f5; background:#f4f6ff; }
    .ri-opt.on .i { background:#8c9bf5; color:#fff; box-shadow:0 6px 16px rgba(140,155,245,.45); }
    .ri-opt .tick { position:absolute; top:12px; right:14px; color:#8c9bf5; display:none; }
    .ri-opt.on .tick { display:block; }
    .ri-opt .det { position:absolute; top:12px; right:14px; font-size:10px; font-weight:700; background:#dcf5ea; color:#1f8a63; padding:2px 9px; border-radius:10px; display:none; }
    .ri-opt.on .det { display:none !important; }

    .ri-warn { background:#fff8ea; border-color:#fde7b3; }
    .ri-warn .tt .n { background:#fdebbd; color:#a2700f; }
    .ri-chips { display:flex; flex-wrap:wrap; gap:7px; }
    .ri-c { font-size:12px; padding:5px 12px; border-radius:20px; cursor:pointer; border:1px solid transparent; transition:.15s; font-weight:600; max-width:100%; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
    .ri-c:hover { transform:translateY(-1px); box-shadow:0 5px 12px rgba(80,90,170,.14); }
    .ri-c.ok { background:#dcf5ea; color:#1f8a63; border-color:#c2ecd9; }
    .ri-c.def { background:#e3e8ff; color:#4152c9; border-color:#cdd6fb; }
    .ri-c.miss { background:#fde4e8; color:#c0485f; border-color:#f9cdd5; }
    .ri-c.opt { background:#f1f2f9; color:#8a8eab; border-color:#e8eaf6; font-weight:500; }

    .ri-tile { border-radius:16px; padding:16px 18px; display:flex; align-items:center; height:100%; }
    .ri-tile .ic { width:46px; height:46px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:18px; margin-right:14px; flex:none; background:rgba(255,255,255,.75); }
    .ri-tile .num { font-size:30px; font-weight:800; line-height:1; }
    .ri-tile small { font-size:11px; font-weight:700; letter-spacing:.5px; text-transform:uppercase; opacity:.8; }
    .ri-tile.t1 { background:#e3e8ff; color:#4152c9; } .ri-tile.t1 .ic { color:#6b7ce8; }
    .ri-tile.t2 { background:#dcf5ea; color:#1f8a63; } .ri-tile.t2 .ic { color:#4cc596; }
    .ri-tile.t3 { background:#fde4e8; color:#c0485f; } .ri-tile.t3 .ic { color:#f08a9d; }
    .ri-tile.t0 { background:#f1f2f9; color:#8a8eab; } .ri-tile.t0 .ic { color:#b6b9d2; }
    .ri-meter { height:10px; border-radius:10px; background:#eceef8; overflow:hidden; }
    .ri-meter div { height:100%; width:0; background:linear-gradient(90deg,#8fe0bd,#b9f0d9); border-radius:10px; transition:width .8s ease; }
    .ri-reason { display:flex; align-items:center; flex-wrap:wrap; gap:10px; padding:11px 0; border-bottom:1px solid #f0f1fa; }
    .ri-reason:last-child { border:0; padding-bottom:0; }
    .ri-reason .ic { width:30px; height:30px; border-radius:50%; background:#fde4e8; color:#e0647c; display:flex; align-items:center; justify-content:center; font-size:12px; flex:none; }
    .ri-reason .nm { font-weight:700; color:#33375c; }
    .ri-reason .cnt { background:#fbd3da; color:#b53a52; font-size:11px; font-weight:800; padding:3px 10px; border-radius:10px; }
    .ri-reason .fix { margin-left:auto; display:flex; align-items:center; background:#f6f7fd; border-radius:12px; padding:6px 8px 6px 12px; max-width:100%; }
    .ri-fixbtn { background:#dfe5ff; color:#3446c4; border:0; border-radius:8px; font-weight:700; font-size:12px; padding:5px 12px; }
    .ri-fixbtn:hover { background:#cdd6ff; }
    .ri-rows { max-height:260px; overflow:auto; border:1px solid #e8eaf6; border-radius:12px; }
    .ri-rows thead th { background:#f6f7fd; position:sticky; top:0; font-size:11px; text-transform:uppercase; letter-spacing:.4px; color:#8a8eab; border-top:0; }
    #riModal .form-control { border-radius:10px; border-color:#e0e3f3; font-size:13px; }
    #riModal .form-control:focus { border-color:#9aa8f5; box-shadow:0 0 0 .2rem rgba(140,155,245,.2); }
    #riModal .table { color:#4a4e72; }

    .ri-done { text-align:center; padding:30px 10px 14px; }
    .ri-done .ck { width:100px; height:100px; border-radius:50%; background:linear-gradient(135deg,#b9f0d9,#8fe0bd); color:#146a4c; font-size:44px; display:inline-flex; align-items:center; justify-content:center; box-shadow:0 0 0 12px rgba(143,224,189,.25); animation:riPop .5s cubic-bezier(.2,1.4,.4,1); }
    .ri-done h4 { color:#33375c; }
    @keyframes riPop { from { transform:scale(0); opacity:0; } to { transform:scale(1); opacity:1; } }
    @keyframes riIn { from { opacity:0; transform:translateY(6px); } to { opacity:1; transform:none; } }
    @media (max-width:767px){ .ri-steps .lbl, #riModal .ri-prog .p em{ display:none; } .ri-reason .fix{ margin-left:0; width:100%; } }

    /* ===== roomy modal (one size up from compact) ===== */
    #riModal .modal-dialog { max-width:1400px; width:calc(100% - 3rem); margin:1.5rem auto; }
    @media (max-width:767px){ #riModal .ri-head, #riModal .modal-body, #riModal .modal-footer { padding-left:18px; padding-right:18px; } }
    #riModal .ri-head { padding:22px 44px; }
    #riModal .ri-head:after { display:none; }
    #riModal .ri-head .ico { width:46px; height:46px; border-radius:13px; font-size:20px; margin-right:14px; }
    #riModal .ri-head h5 { font-size:18px; }
    #riModal .ri-head .sub { font-size:13px; margin-top:2px; }
    #riModal .ri-prog { margin-top:0; }
    #riModal .ri-prog .p span { width:26px; height:26px; font-size:11px; }
    #riModal .ri-prog .ln { max-width:56px; margin:0 10px; }
    #riModal .modal-body { max-height:calc(100vh - 190px); padding:28px 44px 16px; }
    #riModal #riMain, #riModal #riDone { padding-left:8px; padding-right:8px; }
    #riModal .modal-footer { padding:18px 44px; }
    #riModal .modal-footer .btn { padding:10px 26px; }
    #riModal .ri-sec { padding:20px 22px; margin-bottom:16px; border-radius:16px; }
    #riModal .ri-sec .tt { margin-bottom:14px; }
    #riModal .ri-sec .tt .n { width:28px; height:28px; font-size:13px; }
    #riModal .ri-sec .tt h6 { font-size:15px; }
    #riModal .ri-opt { padding:14px 16px; border-radius:14px; }
    #riModal .ri-opt .i { width:44px; height:44px; border-radius:12px; font-size:18px; margin-right:14px; }
    #riModal .ri-opt .tick, #riModal .ri-opt .det { top:10px; right:14px; }
    #riModal .ri-opt .small { font-size:12px; line-height:1.35; }
    #riModal .ri-c { font-size:12.5px; padding:5px 13px; }
    #riModal .ri-chips { gap:8px; }
    #riModal .ri-tile { padding:16px 18px; border-radius:16px; }
    #riModal .ri-tile .ic { width:44px; height:44px; font-size:17px; margin-right:14px; }
    #riModal .ri-tile .num { font-size:28px; }
    #riModal .ri-tile small { font-size:11px; }
    #riModal .ri-meterbox { margin:0 0 16px; }
    #riModal .ri-meterbox .lbl { display:flex; font-size:13px; font-weight:700; color:#33375c; margin-bottom:6px; }
    #riModal .ri-meter { height:9px; }
    #riModal .ri-reason { padding:11px 0; gap:10px; }
    #riModal .ri-reason .ic { width:28px; height:28px; font-size:11px; }
    #riModal .ri-reason .nm { font-size:14px; }
    #riModal .ri-reason .fix { padding:6px 8px 6px 12px; }
    #riModal .ri-rows { max-height:240px; }
    #riModal .modal-body .row { margin-left:-12px; margin-right:-12px; }
    #riModal .modal-body .row > [class*="col-"] { padding-left:12px; padding-right:12px; }
    #riModal .ri-sec { margin-left:2px; margin-right:2px; }
    #riModal .form-control-sm { height:34px; padding:4px 10px; }
    #riModal .alert { padding:.7rem 1rem; margin-bottom:.6rem; }
</style>

<div class="container-fluid ri-page">
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-wrap align-items-center">
        <h4 class="m-0 mr-auto"><?=$heading;?></h4>
        <a href="results/manage" class="btn btn-sm ri-btn-out"><i class="fas fa-list fa-sm"></i> Manage Results</a>
    </div>
    <div class="card-body">
        <div class="ri-steps mb-4" id="riSteps">
            <div class="st active" id="s1"><span class="dot"><i class="fas fa-file-upload fa-xs"></i></span><span class="lbl">Upload file</span></div>
            <div class="bar" id="b1"></div>
            <div class="st" id="s2"><span class="dot"><i class="fas fa-search fa-xs"></i></span><span class="lbl">Review</span></div>
            <div class="bar" id="b2"></div>
            <div class="st" id="s3"><span class="dot"><i class="fas fa-check fa-xs"></i></span><span class="lbl">Done</span></div>
        </div>

        <div class="row">
            <div class="col-lg-7 mb-3">
                <?=form_open('', ['id'=>'ImportCsvFIlesForResult','enctype'=>'multipart/form-data']); ?>
                <label class="ri-drop" id="riDrop" for="import_csv">
                    <i class="fas fa-cloud-upload-alt ico"></i>
                    <h5 class="mt-2 mb-1">Drop your CSV file here</h5>
                    <div class="small" style="color:#8a8eab">or click to browse &middot; .csv only &middot; max 10 MB</div>
                    <input type="file" name="import_csv" id="import_csv" accept=".csv" required>
                </label>
                <div class="ri-chipfile" id="riChip">
                    <i class="far fa-file-alt ico"></i>
                    <div><div class="font-weight-bold" style="color:#33375c" id="riFname"></div><div class="small" style="color:#8a8eab" id="riFsize"></div></div>
                    <button type="button" class="x" id="riRemove" title="Remove file"><i class="fas fa-times"></i></button>
                </div>
                <div class="progress mt-3" id="riProg" style="display:none;height:8px;border-radius:8px"><div class="progress-bar" style="width:0;background:#8c9bf5"></div></div>
                <button type="submit" class="btn ri-btn btn-block mt-3" id="csvBtn" disabled>Continue <i class="fas fa-arrow-right fa-sm ml-1"></i></button>
                </form>
                <div id="import_result" class="mt-3" style="display:none;"></div>
            </div>
            <div class="col-lg-5">
                <h6 class="font-weight-bold mb-3" style="color:#33375c">Sample files</h6>
                <a class="ri-sample" href="docs/sample_file_for_result_upload.csv" download="objective_result_sample.csv"><span class="i"><i class="fas fa-bullseye"></i></span><div><b>Objective result</b><div class="small" style="color:#8a8eab">Medical + Non-Medical in one file &middot; CSV with sample data</div></div><i class="fas fa-download dl"></i></a>
                <a class="ri-sample" href="docs/sample_subjective.csv" download="subjective_result_sample.csv"><span class="i"><i class="fas fa-pen"></i></span><div><b>Subjective result</b><div class="small" style="color:#8a8eab">Class &amp; subject wise &middot; CSV with sample data</div></div><i class="fas fa-download dl"></i></a>
                <a class="ri-sample" href="docs/result_fields_formats_sample.xlsx" download="result_field_formats_guide.xlsx"><span class="i"><i class="far fa-file-excel"></i></span><div><b>Field formats guide</b><div class="small" style="color:#8a8eab">Excel</div></div><i class="fas fa-download dl"></i></a>
                <p class="small mb-0" style="color:#8a8eab"><i class="fas fa-magic"></i> Your column names don't need to match &mdash; we match them for you and only ask when something is missing.</p>
            </div>
        </div>
    </div>
</div>
</div>

<!-- ================= Import modal ================= -->
<div class="modal fade" id="riModal" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="ri-head">
        <div class="d-flex align-items-start">
            <span class="ico"><i class="fas fa-file-csv"></i></span>
            <div class="mr-auto" style="position:relative;z-index:1">
                <h5>Review &amp; Import</h5>
                <div class="sub" id="riFileInfo"></div>
            </div>
            <div class="ri-prog mr-3 d-none d-md-flex" id="riProgress" style="align-self:center">
                <div class="p on" id="mp1"><span>1</span><em style="font-style:normal">Type</em></div><div class="ln"></div>
                <div class="p" id="mp2"><span>2</span><em style="font-style:normal">Check</em></div><div class="ln"></div>
                <div class="p" id="mp3"><span>3</span><em style="font-style:normal">Import</em></div>
            </div>
            <button type="button" class="close" id="riClose" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
      </div>

      <div class="modal-body">
        <div id="riMain">
            <div class="row">
            <div class="col-lg-5">
            <div class="ri-sec">
                <div class="tt"><span class="n">1</span><h6>What kind of results are in this file?</h6></div>
                <div class="row" id="riType">
                    <div class="col-6"><div class="ri-opt" data-type="objective">
                        <span class="i"><i class="fas fa-bullseye"></i></span><div><b>Objective</b><div class="small" style="color:#8a8eab">Medical &amp; Non-Medical</div></div>
                        <i class="fas fa-check-circle tick"></i><span class="det">Detected</span></div></div>
                    <div class="col-6"><div class="ri-opt" data-type="subjective">
                        <span class="i"><i class="fas fa-pen"></i></span><div><b>Subjective</b><div class="small" style="color:#8a8eab">Class &amp; subject</div></div>
                        <i class="fas fa-check-circle tick"></i><span class="det">Detected</span></div></div>
                </div>
            </div>

            <div id="riMissing" style="display:none" class="ri-sec ri-warn"></div>

            <div class="ri-sec" id="riMatchSec" style="display:none">
                <div class="tt"><span class="n"><i class="fas fa-columns" style="font-size:11px"></i></span><h6>Column matching</h6>
                    <a href="javascript:void(0);" id="riAdvLink" class="hint ri-link"><i class="fas fa-sliders-h"></i> Edit</a></div>
                <div class="ri-chips" id="riChips"></div>
                <div id="riAdv" style="display:none" class="mt-3">
                    <p class="small mb-2" style="color:#8a8eab">Pick the column from your file for each field. A <b>default value</b> fills empty cells (or every row if no column is chosen).</p>
                    <div class="table-responsive">
                    <table class="table table-bordered table-sm mb-0 bg-white" id="mapTable">
                        <thead class="thead-light"><tr><th>Field</th><th>Column in your file</th><th>Default value</th></tr></thead>
                        <tbody></tbody>
                    </table>
                    </div>
                </div>
            </div>
            </div><!-- /left col -->
            <div class="col-lg-7"><div id="riScan"></div></div>
            </div><!-- /row -->
        </div>

        <div id="riDone" style="display:none" class="ri-done">
            <span class="ck"><i class="fas fa-check"></i></span>
            <h4 class="mt-4 font-weight-bold">Import complete</h4>
            <p class="mb-4" style="color:#8a8eab" id="doneMsg"></p>
            <a href="results/manage" class="btn ri-btn px-4">View results</a>
            <a href="results/upload_result" class="btn ri-btn-out ml-1 px-4" style="padding-top:10px;padding-bottom:10px">Upload another file</a>
        </div>
        <div id="riAlert" class="mt-2" style="display:none"></div>
      </div>

      <div class="modal-footer" id="riFooter">
        <div class="note" id="riNote">Choose the result type to continue.</div>
        <button type="button" class="btn btn-cancel" id="riCancel">Cancel</button>
        <button type="button" class="btn btn-go" id="importBtn" disabled><i class="fas fa-check"></i> Import</button>
      </div>
    </div>
  </div>
</div>

<script>
$(document).ready(function(){
    var state = {key:'', headers:[], samples:[], fields:{}, type:'', reqId:0, timer:null, invalid:0, valid:0, detected:''};

    function esc(s){ return $('<div>').text(s == null ? '' : String(s)).html(); }
    function setToken(t){ if(t){ $('input[name=csrf_token]').val(t); } }
    function token(){ return $('input[name=csrf_token]').first().val(); }
    function pageMsg(cls, text){ $("#import_result").html('<div class="alert alert-'+cls+' mb-0">'+esc(text)+'</div>').show(); }
    function modalMsg(cls, text){ $("#riAlert").html('<div class="alert alert-'+cls+' mb-0">'+esc(text)+'</div>').show(); }
    function ajaxError(xhr, inModal){
        $("#riProg").hide();
        var t = 'Server error (' + xhr.status + '). ' + (xhr.status === 403
            ? 'Security token expired. Please reload the page and try again.'
            : 'Please check the server error log or contact the developer.');
        inModal ? modalMsg('danger', t) : pageMsg('danger', t);
    }
    function countUp($el, to){
        $({n:0}).animate({n:to}, {duration:600, step:function(v){ $el.text(Math.round(v)); }, complete:function(){ $el.text(to); }});
    }
    function setStep(n){
        $("#s1,#s2,#s3").removeClass('active done');
        for(var i=1;i<=3;i++){ $("#s"+i).addClass(i<n ? 'done' : (i===n ? 'active' : '')); }
        $("#b1").toggleClass('done', n>1); $("#b2").toggleClass('done', n>2);
        if(n===3){ $("#s3").removeClass('active').addClass('done'); }
    }
    function setMStep(n){
        $("#mp1,#mp2,#mp3").removeClass('on ok');
        for(var i=1;i<=3;i++){
            var $p = $("#mp"+i);
            if(i < n){ $p.addClass('ok').find('span').html('<i class="fas fa-check"></i>'); }
            else { $p.find('span').text(i); if(i === n){ $p.addClass('on'); } }
        }
    }

    // ---------- file chooser ----------
    var $file = $("#import_csv");
    function fileChosen(){
        var f = $file[0].files[0];
        if(f){
            $("#riFname").text(f.name);
            $("#riFsize").text((f.size/1024 < 1024) ? Math.round(f.size/1024)+' KB' : (f.size/1048576).toFixed(1)+' MB');
            $("#riDrop").hide(); $("#riChip").css('display','flex');
        } else { $("#riChip").hide(); $("#riDrop").show(); }
        $("#csvBtn").prop('disabled', !f);
    }
    $file.on('change', fileChosen);
    $("#riRemove").click(function(){ $file.val(''); fileChosen(); });
    $("#riDrop").on('dragover dragenter', function(e){ e.preventDefault(); $(this).addClass('drag'); })
                .on('dragleave drop', function(e){ e.preventDefault(); $(this).removeClass('drag'); })
                .on('drop', function(e){
                    var files = e.originalEvent.dataTransfer.files;
                    if(files.length){ $file[0].files = files; fileChosen(); }
                });

    // ---------- upload ----------
    $("#ImportCsvFIlesForResult").submit(function(e){
        e.preventDefault();
        $("#import_result").hide().empty();
        var $btn = $("#csvBtn").prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Reading file…');
        $("#riProg").show().find('.progress-bar').css('width','0');
        $.ajax({
            method:"POST", url:"results/uploadCsv",
            data:new FormData(this), contentType:false, cache:false, processData:false, dataType:'json',
            xhr:function(){
                var x = $.ajaxSettings.xhr();
                if(x.upload){ x.upload.addEventListener('progress', function(ev){
                    if(ev.lengthComputable){ $("#riProg .progress-bar").css('width', Math.round(ev.loaded/ev.total*100)+'%'); }
                }); }
                return x;
            },
            success:function(d){
                setToken(d.token);
                $("#riProg").hide();
                $btn.prop('disabled', false).html('Continue <i class="fas fa-arrow-right fa-sm ml-1"></i>');
                if(!d.status){ pageMsg('danger', d.msg); return; }
                state.key = d.file_key; state.headers = d.headers; state.samples = d.samples; state.fields = d.fields;
                state.detected = d.detected_type;
                $("#riFileInfo").html('<i class="far fa-file-alt"></i> ' + esc(d.file_name) + ' &nbsp;·&nbsp; <b>' + d.total_rows + '</b> rows');
                $("#riMain, #riFooter").show(); $("#riDone").hide(); $("#riAlert").hide().empty();
                $("#riAdv").hide(); $("#riMissing").hide().empty(); $("#riScan").empty();
                $("#riType .det").hide(); if(d.detected_type){ $("#riType .ri-opt[data-type='"+d.detected_type+"'] .det").show(); }
                setStep(2); setMStep(1);
                setType(d.detected_type);
                $("#riModal").modal('show');
            },
            error:function(xhr){ ajaxError(xhr, false); $btn.prop('disabled', false).html('Continue <i class="fas fa-arrow-right fa-sm ml-1"></i>'); }
        });
    });

    $("#riClose, #riCancel").click(function(){ $("#riModal").modal('hide'); setStep(1); });
    $("#riAdvLink").click(function(){ $("#riAdv").slideToggle(150); });

    // ---------- result type ----------
    function setType(t){
        state.type = t || '';
        $("#riType .ri-opt").removeClass('on').filter('[data-type="'+state.type+'"]').addClass('on');
        buildMapping();
        $("#riMissing").hide().empty();
        if(state.type){ $("#riMatchSec").show(); setMStep(2); scanNow(); }
        else {
            $("#riMatchSec").hide(); setMStep(1);
            $("#riScan").html('<div class="ri-sec text-center" style="color:#8a8eab"><i class="fas fa-hand-pointer"></i> Choose the result type to continue.</div>');
            $("#importBtn").prop('disabled', true).html('<i class="fas fa-check"></i> Import');
            $("#riNote").text('Choose the result type to continue.');
        }
    }
    $("#riType").on('click', '.ri-opt', function(){ setType($(this).data('type')); });

    // ---------- mapping table (source of truth) ----------
    function buildMapping(){
        var $tb = $("#mapTable tbody").empty();
        $.each(state.fields[state.type] || [], function(i, f){
            var opts = '<option value="">— none —</option>';
            $.each(state.headers, function(idx, h){
                opts += '<option value="'+idx+'"'+(String(idx)===f.suggest?' selected':'')+'>'+esc(h || ('(column '+(idx+1)+')'))+'</option>';
            });
            $tb.append('<tr data-field="'+f.key+'"><td>'+esc(f.label)+(f.required?' <span class="text-danger">*</span>':'')+'</td>'+
                '<td><select class="form-control form-control-sm map-col" data-field="'+f.key+'">'+opts+'</select></td>'+
                '<td>'+defInput(f, 'def-input')+'</td></tr>');
        });
        initDates($tb); renderChips();
    }
    function defInput(f, cls){
        if(f.type === 'stream'){
            return '<select class="form-control form-control-sm '+cls+'" data-field="'+f.key+'"><option value="">—</option><option>Medical</option><option>Non-Medical</option></select>';
        }
        if(f.type === 'date'){
            return '<input type="text" class="form-control form-control-sm '+cls+' ri-date" data-field="'+f.key+'" placeholder="dd-mm-yyyy" autocomplete="off">';
        }
        return '<input type="text" class="form-control form-control-sm '+cls+'" data-field="'+f.key+'">';
    }
    function initDates($ctx){
        if($.fn.datepicker){
            $ctx.find('.ri-date').datepicker({dateFormat:"dd-mm-yy", beforeShow:function(){ setTimeout(function(){ $('#ui-datepicker-div').css('z-index', 2000); },0); },
                onSelect:function(){ $(this).trigger('change'); }});
        }
    }
    function renderChips(){
        var h = '';
        $.each(state.fields[state.type] || [], function(i, f){
            var idx = $("#mapTable .map-col[data-field='"+f.key+"']").val();
            var def = $.trim($("#mapTable .def-input[data-field='"+f.key+"']").val());
            var cls, txt;
            if(idx !== '' && idx != null){ cls='ok'; txt = f.label+' ← '+esc(state.headers[parseInt(idx,10)] || ''); if(def){ txt += ' <i class="fas fa-plus-circle"></i>'; } }
            else if(def){ cls='def'; txt = f.label+' = '+esc(def); }
            else if(f.required){ cls='miss'; txt = f.label+' — missing'; }
            else { cls='opt'; txt = f.label+' (0)'; }
            h += '<span class="ri-c '+cls+'" data-field="'+f.key+'">'+(cls==='ok'?'<i class="fas fa-check"></i> ':'')+txt+'</span>';
        });
        $("#riChips").html(h);
    }
    $("#riChips").on('click', '.ri-c', function(){
        $("#riAdv").slideDown(150);
        var $r = $("#mapTable tr[data-field='"+$(this).data('field')+"']").addClass('table-warning');
        setTimeout(function(){ $r.removeClass('table-warning'); }, 1200);
    });
    $("#mapTable").on('change input', '.map-col, .def-input', function(){ renderChips(); scheduleScan(); });

    function collect(){
        var mapping = {}, defaults = {};
        $("#mapTable .map-col").each(function(){ mapping[$(this).data('field')] = $(this).val(); });
        $("#mapTable .def-input").each(function(){
            var v = $.trim($(this).val());
            if(v !== ''){ defaults[$(this).data('field')] = v; }
        });
        return {csrf_token: token(), file_key: state.key, result_type: state.type, mapping: mapping, defaults: defaults};
    }

    // ---------- scan (automatic) ----------
    function scheduleScan(){ clearTimeout(state.timer); state.timer = setTimeout(scanNow, 450); }
    function scanNow(){
        if(!state.type){ return; }
        var id = ++state.reqId;
        $("#riAlert").hide().empty();
        $("#riScan").html('<div class="ri-sec text-center py-4" style="color:#8a8eab"><i class="fas fa-spinner fa-spin fa-lg" style="color:#8c9bf5"></i><div class="mt-2">Checking every row…</div></div>');
        $("#importBtn").prop('disabled', true);
        $("#riNote").text('Checking your file…');
        $.ajax({
            method:"POST", url:"results/scanImport", data:collect(), dataType:'json',
            success:function(d){
                setToken(d.token);
                if(id !== state.reqId){ return; }
                if(!d.status){ $("#riScan").empty(); modalMsg('danger', d.msg); return; }
                renderScan(d);
            },
            error:function(xhr){ if(id === state.reqId){ $("#riScan").empty(); ajaxError(xhr, true); } }
        });
    }

    function tile(cls, label, icon, n){
        return '<div class="col-4 mb-3"><div class="ri-tile '+cls+'"><span class="ic"><i class="fas '+icon+'"></i></span>'+
               '<div><div class="num ri-n" data-n="'+n+'">0</div><small>'+label+'</small></div></div></div>';
    }

    function renderScan(d){
        state.valid = d.valid; state.invalid = d.invalid;
        renderChips();

        var $m = $("#riMissing");
        if(d.missing && d.missing.length){
            var h = '<div class="tt"><span class="n"><i class="fas fa-exclamation" style="font-size:11px"></i></span><h6>We need a little more information</h6></div>';
            $.each(d.missing, function(i, f){
                var cols = '<option value="">pick a column…</option>';
                $.each(state.headers, function(idx, name){ cols += '<option value="'+idx+'">'+esc(name || ('(column '+(idx+1)+')'))+'</option>'; });
                h += '<div class="mb-3"><div class="font-weight-bold" style="color:#33375c">'+esc(f.label)+' <span class="small font-weight-normal" style="color:#8a8eab">— not found in your file</span></div>'+
                     '<div class="form-row align-items-center mt-1">'+
                     '<div class="col-6">'+defInput({key:f.key,type:f.type}, 'ri-quick-def')+'</div>'+
                     '<div class="col-auto small" style="color:#8a8eab">or</div>'+
                     '<div class="col"><select class="form-control form-control-sm ri-quick-col" data-field="'+f.key+'">'+cols+'</select></div></div></div>';
            });
            $m.html(h).show(); initDates($m);
        } else { $m.hide().empty(); }

        var pct = d.total ? Math.round(d.valid / d.total * 100) : 0;
        var s = '<div class="row">'+
            tile('t1','Rows in file','fa-table', d.total)+
            tile('t2','Ready','fa-check', d.valid)+
            tile(d.invalid ? 't3' : 't0','Problems','fa-exclamation-triangle', d.invalid)+'</div>'+
            '<div class="ri-meterbox"><div class="lbl"><span>'+pct+'% ready to import</span>'+
            (d.invalid === 0 && d.valid > 0 ? '<span class="ml-auto" style="color:#2f9c75"><i class="fas fa-check-circle"></i> All good</span>' : '')+'</div>'+
            '<div class="ri-meter"><div id="riMeter"></div></div></div>';

        // mixed Medical + Non-Medical file: show the split
        var sk = d.streams ? Object.keys(d.streams) : [];
        if(sk.length){
            s += '<div class="ri-sec" style="padding:9px 14px"><div class="d-flex align-items-center flex-wrap" style="gap:8px"><span class="small font-weight-bold" style="color:#8a8eab">STREAMS IN THIS FILE</span>';
            $.each(sk, function(i, k){
                var med = (k === 'Medical');
                s += '<span class="ri-c '+(med ? 'ok' : 'def')+'" style="cursor:default"><i class="fas '+(med ? 'fa-dna' : 'fa-square-root-alt')+'"></i> '+esc(k)+' <b>'+d.streams[k]+'</b></span>';
            });
            if(sk.length > 1){ s += '<span class="small ml-auto" style="color:#2f9c75"><i class="fas fa-check-circle"></i> Mixed file — each student is saved under their own stream</span>'; }
            s += '</div></div>';
        }

        if(d.reasons.length){
            s += '<div class="ri-sec"><div class="tt"><span class="n"><i class="fas fa-wrench" style="font-size:10px"></i></span><h6>What needs attention</h6></div>';
            $.each(d.reasons, function(i, x){
                if(i === 3){ s += '<div id="riMoreReasons" style="display:none">'; }
                var fix = '';
                if(x.field && /is empty$/.test(x.reason)){
                    fix = '<div class="fix"><span class="small mr-2" style="color:#8a8eab">Fill all with</span><span style="min-width:130px">'+defInput({key:x.field,type:x.ftype}, 'ri-fix-input')+'</span>'+
                          '<button type="button" class="btn ri-fixbtn ml-2 ri-fix-apply" data-field="'+x.field+'">Apply</button></div>';
                }
                s += '<div class="ri-reason"><span class="ic"><i class="fas fa-times"></i></span><div class="nm">'+esc(x.reason)+'</div><span class="cnt">'+x.count+' rows</span>'+fix+'</div>';
            });
            if(d.reasons.length > 3){
                s += '</div><a href="javascript:void(0);" class="ri-link d-inline-block mt-1" id="riShowMore">Show '+(d.reasons.length-3)+' more</a> &nbsp; ';
            }
            if(d.details.length){
                s += '<a href="javascript:void(0);" class="ri-link d-inline-block mt-1" id="riShowRows"><i class="fas fa-list"></i> View incorrect rows ('+d.invalid+')</a>';
            }
            s += '</div>';
        }

        if(d.details.length){
            s += '<div class="ri-sec" id="riRowsBox" style="display:none">'+
                 '<div id="riRowsWrap"><input type="text" class="form-control form-control-sm mb-2" id="riRowSearch" placeholder="Search rows or problems…">'+
                 '<div class="ri-rows"><table class="table table-sm table-striped mb-0" id="riRowsTbl"><thead><tr><th style="width:70px">Row</th><th>Problem</th></tr></thead><tbody>';
            $.each(d.details, function(i, x){ s += '<tr><td>'+x.row+'</td><td>'+$.map(x.problems, esc).join('<br>')+'</td></tr>'; });
            s += '</tbody></table></div>'+(d.details_cut ? '<div class="small mt-1" style="color:#8a8eab">Showing the first 300 only.</div>' : '')+'</div></div>';
        }
        $("#riScan").html(s);
        initDates($("#riScan"));
        $("#riScan .ri-n").each(function(){ countUp($(this), parseInt($(this).data('n'),10)); });
        setTimeout(function(){ $("#riMeter").css('width', pct+'%'); }, 40);

        var $b = $("#importBtn"), canImport = d.valid > 0 && !(d.missing && d.missing.length);
        if(canImport){
            $b.prop('disabled', false).html('<i class="fas fa-check"></i> Import '+d.valid+' row'+(d.valid>1?'s':''));
            $("#riNote").html('<b>'+d.valid+'</b> rows will be imported' + (d.invalid ? ', <span style="color:#c0485f;font-weight:700">'+d.invalid+'</span> skipped.' : '.'));
        } else {
            $b.prop('disabled', true).html('<i class="fas fa-check"></i> Import');
            $("#riNote").text(d.missing && d.missing.length ? 'Fill in the missing information on the left.' : 'No valid rows to import yet.');
        }
    }
    $("#riScan").on('click', '#riShowRows', function(){ $("#riRowsBox").slideToggle(150); });
    $("#riScan").on('click', '#riShowMore', function(){ $("#riMoreReasons").slideDown(150); $(this).remove(); });
    $("#riScan").on('input', '#riRowSearch', function(){
        var q = $(this).val().toLowerCase();
        $("#riRowsTbl tbody tr").each(function(){ $(this).toggle($(this).text().toLowerCase().indexOf(q) > -1); });
    });

    $("#riMissing").on('change', '.ri-quick-def', function(){
        $("#mapTable .def-input[data-field='"+$(this).data('field')+"']").val($(this).val()); renderChips(); scheduleScan();
    });
    $("#riMissing").on('change', '.ri-quick-col', function(){
        $("#mapTable .map-col[data-field='"+$(this).data('field')+"']").val($(this).val()); renderChips(); scheduleScan();
    });
    $("#riScan").on('click', '.ri-fix-apply', function(){
        var f = $(this).data('field');
        var v = $.trim($(this).closest('.fix').find('.ri-fix-input').val());
        if(v === ''){ modalMsg('warning', 'Please type a value first.'); return; }
        $("#mapTable .def-input[data-field='"+f+"']").val(v); renderChips(); scanNow();
    });

    // ---------- import ----------
    $("#importBtn").click(function(){
        var data = collect(); data.skip_invalid = state.invalid > 0 ? '1' : '0';
        var $b = $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Importing…');
        setMStep(3);
        $.ajax({
            method:"POST", url:"results/importMapped", data:data, dataType:'json',
            success:function(d){
                setToken(d.token);
                if(d.status){
                    $("#riMain, #riFooter, #riAlert").hide();
                    $("#mp3").removeClass('on').addClass('ok').find('span').html('<i class="fas fa-check"></i>');
                    $("#doneMsg").text(d.msg); $("#riDone").show();
                    setStep(3);
                } else {
                    setMStep(2);
                    $b.prop('disabled', false).html('<i class="fas fa-check"></i> Import');
                    modalMsg('danger', d.msg);
                }
            },
            error:function(xhr){ setMStep(2); $b.prop('disabled', false).html('<i class="fas fa-check"></i> Import'); ajaxError(xhr, true); }
        });
    });
});
</script>
