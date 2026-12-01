<?php defined('BASEPATH') OR exit('No direct script access allowed');
	class Results extends MX_Controller 
	{
		function __construct()
		{
			parent::__construct();
            $this->load->model('results_mdl');
            $this->load->module("group");
            $this->load->module("check");
            $this->load->module('timedate');
            $this->load->library('smssend');
            $this->load->library('pdf');
             if(! $this->session->userdata('id'))
             return redirect('dashboard','refresh');
        }
        public function updateRollNo(){
            if(isset($_POST['id']) && isset($_POST['roll_no'])){
                $req['token'] = $this->security->get_csrf_hash();
                $id = $_POST['id'];
                $roll_no = $_POST['roll_no'];
                $data = ['roll_no'=>$roll_no];
                $this->db->where('id',$id);
                $q = $this->db->update("result_upload",$data);
                if($q == TRUE){
                    $req['msg'] = "Roll No Updated Successfully";
                }else{
                    $req['msg'] = "Server Error 403";
                }
                echo json_encode($req);
            }
        }
       public function viewStudentResult(){
            $user_permission = $this->group->permissions();
            if(!in_array('results', $user_permission))
            return redirect('dashboard','refresh');
            if(!empty($_POST['id'])){
               $id = $_POST['id'];
               $data['result'] = $this->db->get_where('result_upload',['id'=>$id]);
               $view['popup'] = $this->load->view('result_latest',$data,TRUE);
               $view['token'] = $this->security->get_csrf_hash();
               echo json_encode($view);
           }
       }
        public function manage()
        {
            $user_permission = $this->group->permissions();
            if(!in_array('results', $user_permission))
            return redirect('dashboard','refresh');
            $data['heading']= "Manage Results";
            if(isset($_GET['test_date']) && isset($_GET['result_type'])){
                $test_date = $this->input->get('test_date');
                $stream = $this->input->get('stream');
                $result_type = $this->input->get('result_type');
                $data['test_date'] = $test_date;
                $data['stream'] = $stream;
                $data['result_type'] = $result_type;
                                    if($stream != ""){
                                        $this->db->where('stream',$stream);
                                    }
                $data['table_data'] = $this->db->get_where('result_upload',['test_date'=>$test_date,'result_type'=>$result_type]);
            }else{
                $data['test_date'] = "";
                $data['stream'] = "";
                $data['result_type'] = "";
                $data['table_data'] = "";
            }           
            // recent uploads, shown as quick-pick chips
            $data['recent'] = $this->db->query(
                "SELECT test_date, result_type, stream, COUNT(*) AS total, MAX(date_upload) AS uploaded
                 FROM result_upload GROUP BY test_date, result_type, stream
                 ORDER BY uploaded DESC, test_date DESC LIMIT 8"
            )->result();
            $data['breadcrumb'] = array('Home' => 'erp','Manage Results'=>'','Upload Results'=>'results/upload_result');
             $data['flash'] = $this->session->flashdata('item');
            $data['view_module'] = "results";
            $data['view_area'] = "view_latest";
            $this->load->module('dashboard');
            $this->dashboard->dashboard($data);
        }
        
        function upload_result()
        {
            $user_permission = $this->group->permissions();
            if(!in_array('results', $user_permission))
            return redirect('dashboard','refresh');
            $data['heading']= "Upload All Classes Result here !";
            $data['breadcrumb'] = array('Home' => 'erp','Manage Results'=>'results/manage','Upload Result'=>'');
            $data['flash'] = $this->session->flashdata('item');
            $data['view_module'] = "results";
            $data['view_area'] = "add";
            $this->load->module('dashboard');
            $this->dashboard->dashboard($data);
        }
        
        
        // legacy upload code
    //         // ===================================================================
       // Bulk import with column mapping
       //   1. uploadCsv   : store file, return headers + suggested mapping
       //   2. scanImport  : validate every row with mapping/defaults, report problems
       //   3. importMapped: insert valid rows (optionally skipping incorrect ones)
       // ===================================================================

       private function _importFields($type)
       {
           if ($type === 'objective') {
               return [
                   'stream'      => ['label' => 'Stream',        'required' => true,  'type' => 'stream', 'aliases' => ['stream']],
                   'roll_no'     => ['label' => 'Roll No',       'required' => true,  'type' => 'text',   'aliases' => ['roll', 'roll no', 'roll_no', 'rollno']],
                   'out_of'      => ['label' => 'Total Marks',   'required' => true,  'type' => 'num',    'aliases' => ['total', 'total marks', 'out of', 'out_of']],
                   'score'       => ['label' => 'Score',         'required' => true,  'type' => 'num',    'aliases' => ['score', 'marks obtained', 'obtained marks']],
                   'total_right' => ['label' => 'Right',         'required' => false, 'type' => 'num',    'aliases' => ['right', 'total right', 'total_right']],
                   'total_wrong' => ['label' => 'Wrong',         'required' => false, 'type' => 'num',    'aliases' => ['wrong', 'total wrong', 'total_wrong']],
                   'total_blank' => ['label' => 'Blank',         'required' => false, 'type' => 'num',    'aliases' => ['blank', 'total blank', 'total_blank']],
                   'rank'        => ['label' => 'Rank',          'required' => false, 'type' => 'num',    'aliases' => ['rank']],
                   'che'         => ['label' => 'Chemistry (C)', 'required' => false, 'type' => 'num',    'aliases' => ['c', 'che', 'chem', 'chemistry']],
                   'phy'         => ['label' => 'Physics (P)',   'required' => false, 'type' => 'num',    'aliases' => ['p', 'phy', 'physics']],
                   'bio'         => ['label' => 'Biology (B)',   'required' => false, 'type' => 'num',    'aliases' => ['b', 'bio', 'biology']],
                   'math'        => ['label' => 'Maths (M)',     'required' => false, 'type' => 'num',    'aliases' => ['m', 'math', 'maths']],
                   'bio_math'    => ['label' => 'Bio / Math (one column)', 'required' => false, 'type' => 'num', 'aliases' => ['bio/math', 'bio / math', 'bio math', 'bio-math', 'bio_math', 'b/m', 'bm', 'biology/maths', 'bio/maths']],
                   'test_date'   => ['label' => 'Test Date',     'required' => true,  'type' => 'date',   'aliases' => ['doe', 'date', 'test date', 'test_date', 'date of exam']],
               ];
           }
           if ($type === 'subjective') {
               return [
                   'roll_no'    => ['label' => 'Roll No',        'required' => true,  'type' => 'text', 'aliases' => ['roll', 'roll no', 'roll_no', 'rollno']],
                   'out_of'     => ['label' => 'Total Marks',    'required' => true,  'type' => 'num',  'aliases' => ['total marks', 'total', 'out of', 'out_of']],
                   'score'      => ['label' => 'Obtained Marks', 'required' => true,  'type' => 'num',  'aliases' => ['obtained marks', 'marks obtained', 'score']],
                   'class_name' => ['label' => 'Class',          'required' => true,  'type' => 'text', 'aliases' => ['class', 'class name', 'class_name']],
                   'rank'       => ['label' => 'Rank',           'required' => false, 'type' => 'num',  'aliases' => ['rank']],
                   'subject'    => ['label' => 'Subject',        'required' => true,  'type' => 'text', 'aliases' => ['subject']],
                   'test_date'  => ['label' => 'Test Date',      'required' => true,  'type' => 'date', 'aliases' => ['doe', 'date', 'test date', 'test_date', 'date of exam']],
               ];
           }
           return [];
       }

       private function _canImport()
       {
           $perm = $this->group->permissions();
           return is_array($perm) && in_array('results', $perm);
       }

       private function _importPath($key)
       {
           return rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'resimp_' . $key . '.csv';
       }

       private function _validKey($key)
       {
           return is_string($key) && preg_match('/^[a-f0-9]{32}$/', $key)
               && $key === $this->session->userdata('result_import_key')
               && file_exists($this->_importPath($key));
       }

       // Returns ['headers'=>[...], 'rows'=>[['line'=>n,'data'=>[idx=>value]]]] or ['error'=>msg]
       private function _readCsv($path)
       {
           $content = file_get_contents($path);
           if ($content === false || trim($content) === '') {
               return ['error' => 'File is empty or could not be read.'];
           }
           $content = preg_replace('/^\xEF\xBB\xBF/', '', $content);
           if (!mb_check_encoding($content, 'UTF-8')) {
               $content = mb_convert_encoding($content, 'UTF-8', 'Windows-1252');
           }
           $h = fopen('php://temp', 'r+');
           fwrite($h, $content);
           rewind($h);

           $headers = null;
           $rows    = [];
           $line    = 0;
           while (($rec = fgetcsv($h, 0, ',')) !== false) {
               $line++;
               $rec = array_map(function ($v) { return trim((string)$v); }, $rec);
               if (implode('', $rec) === '') {
                   continue; // blank line
               }
               if ($headers === null) {
                   $headers = $rec;
                   continue;
               }
               $rows[] = ['line' => $line, 'data' => $rec];
           }
           fclose($h);

           if ($headers === null) {
               return ['error' => 'No header row found in the file.'];
           }
           if (empty($rows)) {
               return ['error' => 'The file has a header but no data rows.'];
           }
           return ['headers' => $headers, 'rows' => $rows];
       }

       private function _parseTestDate($raw)
       {
           $raw = trim($raw);
           foreach (['d-m-Y','d/m/Y','d.m.Y','d-m-y','d/m/y','Y-m-d','Y/m/d','d-M-Y','d-M-y','j-n-Y','j/n/Y'] as $fmt) {
               $dt  = DateTime::createFromFormat('!' . $fmt, $raw);
               $err = DateTime::getLastErrors();
               if ($dt && (!$err || ($err['warning_count'] == 0 && $err['error_count'] == 0))) {
                   return $dt->format('d-m-Y');
               }
           }
           return false;
       }

       private function _normalizeStream($v)
       {
           $k = strtolower(preg_replace('/[\s_.\/-]+/', '', $v));
           if (in_array($k, ['medical', 'med', 'neet', 'pcb', 'bio', 'biology'], true))                   return 'Medical';
           if (in_array($k, ['nonmedical', 'nonmed', 'nm', 'jee', 'pcm', 'math', 'maths', 'engineering'], true)) return 'Non-Medical';
           return false;
       }

       private function _jsonOut($view)
       {
           $view['token'] = $this->security->get_csrf_hash();
           $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($view));
       }

       // ---- Step 1: upload & read headers --------------------------------
       public function uploadCsv()
       {
           if (!$this->_canImport()) {
               return $this->_jsonOut(['status' => false, 'msg' => 'You do not have permission to upload results.']);
           }
           if (!isset($_FILES['import_csv']) || $_FILES['import_csv']['error'] !== UPLOAD_ERR_OK) {
               return $this->_jsonOut(['status' => false, 'msg' => 'File upload failed. Please select a CSV file and try again.']);
           }
           $ext = strtolower(pathinfo($_FILES['import_csv']['name'], PATHINFO_EXTENSION));
           if ($ext !== 'csv') {
               return $this->_jsonOut(['status' => false, 'msg' => "Invalid file type '.$ext'. Please upload a .csv file."]);
           }
           if ($_FILES['import_csv']['size'] > 10 * 1024 * 1024) {
               return $this->_jsonOut(['status' => false, 'msg' => 'File is larger than 10 MB.']);
           }

           // clean up stale temp files (older than 1 day)
           foreach (glob(rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'resimp_*.csv') ?: [] as $old) {
               if (filemtime($old) < time() - 86400) { @unlink($old); }
           }

           $key  = bin2hex(random_bytes(16));
           $path = $this->_importPath($key);
           if (!move_uploaded_file($_FILES['import_csv']['tmp_name'], $path)) {
               return $this->_jsonOut(['status' => false, 'msg' => 'Could not store the uploaded file.']);
           }
           $parsed = $this->_readCsv($path);
           if (isset($parsed['error'])) {
               @unlink($path);
               return $this->_jsonOut(['status' => false, 'msg' => $parsed['error']]);
           }
           $this->session->set_userdata('result_import_key', $key);

           $headers = $parsed['headers'];
           $lower   = array_map('strtolower', $headers);
           $first   = $parsed['rows'][0]['data'];

           // detect result type
           $detected = '';
           $tt = array_search('test type', $lower, true);
           if ($tt !== false) {
               $types = [];
               foreach ($parsed['rows'] as $r) {
                   $types[strtolower($r['data'][$tt] ?? '')] = true;
               }
               if (count($types) === 1 && isset($types['objective']))  $detected = 'objective';
               if (count($types) === 1 && isset($types['subjective'])) $detected = 'subjective';
           }
           if ($detected === '') {
               if (in_array('stream', $lower, true)) $detected = 'objective';
               elseif (in_array('subject', $lower, true) || in_array('class', $lower, true)) $detected = 'subjective';
           }

           // field list + suggested column per type
           $fields = [];
           foreach (['objective', 'subjective'] as $type) {
               foreach ($this->_importFields($type) as $f => $def) {
                   $suggest = '';
                   foreach ($lower as $idx => $h) {
                       if (in_array($h, $def['aliases'], true)) { $suggest = (string)$idx; break; }
                   }
                   $fields[$type][] = [
                       'key' => $f, 'label' => $def['label'], 'required' => $def['required'],
                       'type' => $def['type'], 'suggest' => $suggest,
                   ];
               }
           }

           return $this->_jsonOut([
               'status'        => true,
               'file_key'      => $key,
               'file_name'     => $_FILES['import_csv']['name'],
               'headers'       => $headers,
               'samples'       => $first,
               'total_rows'    => count($parsed['rows']),
               'detected_type' => $detected,
               'fields'        => $fields,
           ]);
       }

       // ---- shared validation used by scan + import -----------------------
       private function _processImport($key, $type, $mapping, $defaults)
       {
           if (!$this->_validKey($key)) {
               return ['error' => 'Upload session expired. Please upload the file again.'];
           }
           $defs = $this->_importFields($type);
           if (!$defs) {
               return ['error' => 'Please choose a Result Type (Objective / Subjective).'];
           }
           $parsed = $this->_readCsv($this->_importPath($key));
           if (isset($parsed['error'])) {
               return ['error' => $parsed['error']];
           }
           $ncols    = count($parsed['headers']);
           $mapping  = is_array($mapping)  ? $mapping  : [];
           $defaults = is_array($defaults) ? $defaults : [];

           $warnings = [];
           $missing  = [];
           foreach ($defs as $f => $def) {
               $m = $mapping[$f] ?? '';
               $mapped = ($m !== '' && ctype_digit((string)$m) && (int)$m < $ncols);
               $d = trim((string)($defaults[$f] ?? ''));
               if ($def['required'] && !$mapped && $d === '') {
                   $warnings[] = $def['label'] . " is required but not mapped to any column and has no default value.";
                   $missing[]  = ['key' => $f, 'label' => $def['label'], 'type' => $def['type']];
               }
           }

           $user_id     = $this->session->userdata('id');
           $create_date = date('Y-m-d');
           $valid  = [];   // line => row
           $errors = [];   // line => [[generic, detail], ...]
           $seen   = [];

           foreach ($parsed['rows'] as $r) {
               $line = $r['line'];
               $out  = [];
               $bad  = [];
               $bm_given = false;
               foreach ($defs as $f => $def) {
                   $m   = $mapping[$f] ?? '';
                   $val = '';
                   if ($m !== '' && ctype_digit((string)$m) && (int)$m < $ncols) {
                       $val = trim((string)($r['data'][(int)$m] ?? ''));
                   }
                   if ($val === '') {
                       $val = trim((string)($defaults[$f] ?? ''));
                   }
                   $label = $def['label'];
                   if ($f === 'bio_math' && $val !== '') { $bm_given = true; }

                   if ($val === '') {
                       if ($def['required']) {
                           $bad[] = ["$label is empty", "$label is empty", $f];
                       }
                       $out[$f] = ($def['type'] === 'num') ? 0 : '';
                       continue;
                   }
                   switch ($def['type']) {
                       case 'num':
                           if (!is_numeric($val)) {
                               $bad[] = ["$label is not a number", "$label must be a number (found '$val')"];
                           }
                           $out[$f] = $val;
                           break;
                       case 'date':
                           $d = $this->_parseTestDate($val);
                           if ($d === false) {
                               $bad[] = ["$label is not a valid date", "$label '$val' is not a valid date (use dd-mm-yyyy)"];
                           }
                           $out[$f] = $d;
                           break;
                       case 'stream':
                           $s = $this->_normalizeStream($val);
                           if ($s === false) {
                               $bad[] = ["$label must be Medical or Non-Medical", "$label must be Medical or Non-Medical (found '$val')"];
                           }
                           $out[$f] = $s;
                           break;
                       default:
                           $out[$f] = $val;
                   }
               }

               // one combined "Bio / Math" column: goes to Bio for Medical rows, Maths for Non-Medical rows
               if (array_key_exists('bio_math', $out)) {
                   if ($bm_given && is_numeric($out['bio_math'])) {
                       if (($out['stream'] ?? '') === 'Medical' && !(float)$out['bio'])          { $out['bio']  = $out['bio_math']; }
                       elseif (($out['stream'] ?? '') === 'Non-Medical' && !(float)$out['math']) { $out['math'] = $out['bio_math']; }
                   }
                   unset($out['bio_math']);
               }

               if (!$bad) {
                   $dk = ($type === 'objective')
                       ? implode('|', [$out['test_date'], $out['stream'], $out['roll_no']])
                       : implode('|', [$out['test_date'], strtolower($out['class_name']), strtolower($out['subject']), $out['roll_no']]);
                   if (isset($seen[$dk])) {
                       $bad[] = ['Duplicate row inside the file', "Duplicate of row {$seen[$dk]} in this file (same roll / date" . ($type === 'objective' ? ' / stream' : ' / class / subject') . ")"];
                   } else {
                       $seen[$dk] = $line;
                   }
               }

               if ($bad) {
                   $errors[$line] = $bad;
               } else {
                   $out['_key'] = $dk;
                   $valid[$line] = $out;
               }
           }

           // rows already in the database
           if ($valid) {
               $groups = [];
               foreach ($valid as $v) { $groups[$v['test_date']] = true; }
               $existing = [];
               foreach (array_keys($groups) as $td) {
                   $q = $this->db->select('result_type,test_date,stream,roll_no,class_name,subject')
                                 ->get_where('result_upload', ['result_type' => $type, 'test_date' => $td]);
                   foreach ($q->result() as $e) {
                       $existing[($type === 'objective')
                           ? implode('|', [$e->test_date, $e->stream, trim($e->roll_no)])
                           : implode('|', [$e->test_date, strtolower(trim($e->class_name)), strtolower(trim($e->subject)), trim($e->roll_no)])] = true;
                   }
               }
               foreach ($valid as $line => $v) {
                   if (isset($existing[$v['_key']])) {
                       $errors[$line] = [['Already uploaded in the system', 'Result for this roll / date already exists (delete the old one to re-upload)']];
                       unset($valid[$line]);
                   }
               }
           }

           $rows = [];
           foreach ($valid as $v) {
               unset($v['_key']);
               $v['result_type'] = $type;
               $v['user_id']     = $user_id;
               $v['date_upload'] = $create_date;
               $rows[] = $v;
           }
           ksort($errors);
           return ['total' => count($parsed['rows']), 'rows' => $rows, 'errors' => $errors, 'warnings' => $warnings, 'missing' => $missing];
       }

       // ---- Step 2: scan --------------------------------------------------
       public function scanImport()
       {
           if (!$this->_canImport()) {
               return $this->_jsonOut(['status' => false, 'msg' => 'You do not have permission to upload results.']);
           }
           $res = $this->_processImport(
               $this->input->post('file_key'), $this->input->post('result_type'),
               $this->input->post('mapping'),  $this->input->post('defaults')
           );
           if (isset($res['error'])) {
               return $this->_jsonOut(['status' => false, 'msg' => $res['error']]);
           }

           $defs    = $this->_importFields($this->input->post('result_type'));
           $summary = [];
           $fieldOf = [];
           foreach ($res['errors'] as $list) {
               foreach ($list as $e) {
                   $summary[$e[0]] = ($summary[$e[0]] ?? 0) + 1;
                   if (isset($e[2])) { $fieldOf[$e[0]] = $e[2]; }
               }
           }
           arsort($summary);
           $reasons = [];
           foreach ($summary as $k => $c) {
               $f = $fieldOf[$k] ?? null;
               $reasons[] = ['reason' => $k, 'count' => $c, 'field' => $f, 'ftype' => $f ? $defs[$f]['type'] : null];
           }

           $details = [];
           foreach ($res['errors'] as $line => $list) {
               if (count($details) >= 300) break;
               $details[] = ['row' => $line, 'problems' => array_column($list, 1)];
           }

           return $this->_jsonOut([
               'status'      => true,
               'total'       => $res['total'],
               'valid'       => count($res['rows']),
               'invalid'     => count($res['errors']),
               'warnings'    => $res['warnings'],
               'missing'     => $res['missing'],
               'reasons'     => $reasons,
               'details'     => $details,
               'details_cut' => count($res['errors']) > 300,
               'streams'     => $this->_streamCounts($res['rows']),
           ]);
       }

       // ['Medical' => n, 'Non-Medical' => m] for the valid rows (objective files only)
       private function _streamCounts($rows)
       {
           $c = [];
           foreach ($rows as $r) {
               if (!empty($r['stream'])) { $c[$r['stream']] = ($c[$r['stream']] ?? 0) + 1; }
           }
           ksort($c);
           return $c;
       }

       // ---- Step 3: import ------------------------------------------------
       public function importMapped()
       {
           if (!$this->_canImport()) {
               return $this->_jsonOut(['status' => false, 'msg' => 'You do not have permission to upload results.']);
           }
           $key  = $this->input->post('file_key');
           $res  = $this->_processImport($key, $this->input->post('result_type'),
                                         $this->input->post('mapping'), $this->input->post('defaults'));
           if (isset($res['error'])) {
               return $this->_jsonOut(['status' => false, 'msg' => $res['error']]);
           }
           $skip    = $this->input->post('skip_invalid') === '1';
           $invalid = count($res['errors']);
           if ($invalid > 0 && !$skip) {
               return $this->_jsonOut(['status' => false, 'msg' => "$invalid row(s) are incorrect. Fix the mapping / default values and scan again, or choose to skip the incorrect rows."]);
           }
           if (empty($res['rows'])) {
               return $this->_jsonOut(['status' => false, 'msg' => 'There are no valid rows to import.']);
           }

           $this->db->trans_start();
           $this->db->insert_batch('result_upload', $res['rows']);
           $this->db->trans_complete();
           if ($this->db->trans_status() === false) {
               $e = $this->db->error();
               return $this->_jsonOut(['status' => false, 'msg' => 'Database error while saving data: ' . ($e['message'] ?? 'unknown error')]);
           }

           @unlink($this->_importPath($key));
           $this->session->unset_userdata('result_import_key');
           return $this->_jsonOut([
               'status' => true,
               'msg'    => count($res['rows']) . " student result(s) imported successfully"
                         . (count($this->_streamCounts($res['rows'])) > 1
                             ? ' (' . implode(', ', array_map(function ($k, $v) { return "$k: $v"; }, array_keys($this->_streamCounts($res['rows'])), $this->_streamCounts($res['rows']))) . ')'
                             : '')
                         . ($invalid ? " — $invalid incorrect row(s) skipped." : "."),
           ]);
       }

    //         public function ImportCsvDataResult(){
    //         $this->load->library('csvimport');
    //         $file_data = $this->csvimport->get_array($_FILES["import_csv"]["tmp_name"]);
    //         $user_id = $this->session->userdata('id');            
    //         $create_date = date('Y-m-d');
    //         foreach($file_data as $row){
    //             $stream = $row['stream'];
    //             if($stream=='medical'){
    //             $data[] =  array(
    //             'student_name' => $row["student_name"],
    //             'test_date' => $row["test_date"],
    //             'batch_name' => $row["batch_name"],
    //             'class_name' => $row["class_name"],
    //             'mobile_no' => $row["mobile_no"],
    //             'stream' => $row["stream"],
    //             'roll_no' => $row["roll_no"],
    //             'phy' => $row["phy"],
    //             'phy_right' => $row["phy_right"],
    //             'phy_wrong' => $row["phy_wrong"],
    //             'phy_blank' => $row["phy_blank"],
    //             'che' => $row["che"],
    //             'che_right' => $row["che_right"],
    //             'che_wrong' => $row["che_wrong"],
    //             'che_blank' => $row["che_blank"],
    //             'bio' => $row["bio"],
    //             'bio_right' => $row["bio_right"],
    //             'bio_wrong' => $row["bio_wrong"],
    //             'bio_blank' => $row["bio_blank"],
    //             'out_of' => $row["out_of"],
    //             'score' => $row["score"],
    //             'total_right' => $row["total_right"],
    //             'total_wrong' => $row["total_wrong"],
    //             'total_blank' => $row["total_blank"],
    //             'rank' => $row["rank"],
    //             'user_id' => $user_id,
    //             'date_upload' => $create_date
    //             );
    //             //blank verification 
    //                 if($row['phy'] != ""){
    //                     $phy = "Phy ".$row['phy'].",";
    //                 }else{
    //                     $phy = "";
    //                 }if($row['che'] != ""){
    //                     $che =  "Che ".$row['che'].",";
    //                 }else{
    //                     $che = "";
    //                 }if($row['bio'] !=""){
    //                     $bio = "Bio ".$row['bio'].",";
    //                 }else{
    //                     $bio = "";
    //                 }
    //             //blank verification 
    //             $msg = "Dear Parent, ".$row['student_name']."'s, ".$row['stream']." Test Result - ". $phy . $che . $bio." Total Score-".$row['score'].", Rank ".$row['rank'].". for Detailed Visit: http://bit.ly/2TUIn6C";
    //             }
    //             elseif($stream=='non-medical'){
    //             $data[] =  array(
    //             'student_name' => $row["student_name"],
    //             'test_date' => $row["test_date"],
    //             'batch_name' => $row["batch_name"],
    //             'class_name' => $row["class_name"],
    //             'mobile_no' => $row["mobile_no"],
    //             'stream' => $row["stream"],
    //             'roll_no' => $row["roll_no"],
    //             'phy' => $row["phy"],
    //             'phy_right' => $row["phy_right"],
    //             'phy_wrong' => $row["phy_wrong"],
    //             'phy_blank' => $row["phy_blank"],
    //             'che' => $row["che"],
    //             'che_right' => $row["che_right"],
    //             'che_wrong' => $row["che_wrong"],
    //             'che_blank' => $row["che_blank"],
    //             'math' => $row["math"],
    //             'math_right' => $row["math_right"],
    //             'math_wrong' => $row["math_wrong"],
    //             'math_blank' => $row["math_blank"],
    //             'out_of' => $row["out_of"],
    //             'score' => $row["score"],
    //             'total_right' => $row["total_right"],
    //             'total_wrong' => $row["total_wrong"],
    //             'total_blank' => $row["total_blank"],
    //             'rank' => $row["rank"],
    //             'user_id' => $user_id,
    //             'date_upload' => $create_date
    //             );
    //              //blank verification 
    //                 if($row['phy'] != ""){
    //                     $phy = "Phy ".$row['phy'].",";
    //                 }else{
    //                     $phy = "";
    //                 }if($row['che'] != ""){
    //                     $che =  "Che ".$row['che'].",";
    //                 }else{
    //                     $che = "";
    //                 }if($row['math'] !=""){
    //                     $math = "Math ".$row['math'].",";
    //                 }else{
    //                     $math = "";
    //                 }
    //             //blank verification 
    //             $msg = "Dear Parent, ".$row['student_name']."'s, ".$row['stream']." Test Result - ".$phy . $che . $math." Total Score-".$row['score'].", Rank ".$row['rank'].". for Detailed Visit: http://bit.ly/2TUIn6C";
    //             }else{
    //                 echo "Fields are not matched";
    //             }
                
    //            $to = $row['mobile_no'];
    //            $this->smssend->send_sms($to,$msg);
    //         }
           
    //         $success = $this->db->insert_batch('result',$data);
    //         if($success==TRUE){
    //             echo "Bulk Data of Student Result's Imported Successfully";
    //         }
    //    }
        public function deleteResult(){
            if(isset($_POST['id'])){
                $view['token'] = $this->security->get_csrf_hash();
                $id = $_POST['id'];
                        $this->db->where('id',$id);
                $sql = $this->db->delete('result_upload');
                if($sql==TRUE){
                    $view['msg'] = "success";
                }else{
                    $view['msg'] = "Failed";
                }
                echo json_encode($view);
            }
        }
        public function delete_result_files(){
            if(isset($_POST['delete_all'])){
                $view['token'] = $this->security->get_csrf_hash();
                $count_row = count($_POST['delete_all']);
                $i =0;
                for($i=0;$i<$count_row; $i++){
                    $ids[] = $_POST['delete_all'][$i];
                }
                $delete_multi =  $this->delete_multiple($ids);
                $deleted_rows = $this->db->affected_rows();
                if($deleted_rows > 0){
                    $view['msg'] = "Done";
                }else{
                    $view['msg'] = "Nothing was deleted.";
                }
                echo json_encode($view);
            }
        }
            function delete_multiple($id)
            {
            $this->db->where_in('id', $id);
            $this->db->delete('result_upload');
            }
       public function get($order_by)
       {
           $query = $this->results_mdl->get($order_by); 
           return $query;
       }
       
        public function get_with_limit($limit,$offset,$order_by)
        {
            $query = $this->results_mdl->get_with_limit($limit,$offset,$order_by);
            return $query;
        }
        
        public function get_where($id)
        {
            $query = $this->results_mdl->get_where($id);
            return $query;
        }
        
        public function get_where_custom($col,$value)
        {
            $query = $this->results_mdl->get_where_custom($col,$value);
            return $query;
        }
        public function _insert($data)
        {
            $query = $this->results_mdl->_insert($data);
        }
        public function _update($id,$data)
        {
            $query = $this->results_mdl->_update($id,$data);;
        }
        public function delete($id)
        {
            $query = $this->results_mdl->delete($id);
        }
        public function count_where($column, $value)
        {
            $count = $this->results_mdl->count_where($column, $value);
            return $count;
        }
        public function get_max()
        {
            $max_id = $this->results_mdl->get_max();
            return $max_id;
        }
        public function details_get_max()
        {
            $max_id = $this->results_mdl->details_get_max();
            return $max_id;
        }
        public function _custom_query($mysql_query)
        {
            $query = $this->results_mdl->_custom_query($mysql_query);
            return $query;
        }
        function findage($dob)
        {
            date_default_timezone_set('Asia/Calcutta');
            $localtime = getdate();
            $today = $localtime['mday']."/".$localtime['mon']."/".$localtime['year'];
            $dob_a = explode("/", $dob);
            $today_a = explode("/", $today);
            $dob_d = $dob_a[0];$dob_m = $dob_a[1];$dob_y = $dob_a[2];
            $today_d = $today_a[0];$today_m = $today_a[1];$today_y = $today_a[2];
            $years = $today_y - $dob_y;
            $months = $today_m - $dob_m;
            if ($today_m.$today_d < $dob_m.$dob_d) 
            {
                $years--;
                $months = 12 + $today_m - $dob_m;
            }

            if ($today_d < $dob_d) 
            {
                $months--;
            }

            $firstMonths=array(1,3,5,7,8,10,12);
            $secondMonths=array(4,6,9,11);
            $thirdMonths=array(2);

            if($today_m - $dob_m == 1) 
            {
                if(in_array($dob_m, $firstMonths)) 
                {
                    array_push($firstMonths, 0);
                }
                elseif(in_array($dob_m, $secondMonths)) 
                {
                    array_push($secondMonths, 0);
                }elseif(in_array($dob_m, $thirdMonths)) 
                {
                    array_push($thirdMonths, 0);
                }
            }
            echo "$years years $months months";
        }
       function convert_number($number) {
        if (($number < 0) || ($number > 999999999)) {
            throw new Exception("Number is out of range");
        }
        $giga = floor($number / 1000000);
        // Millions (giga)
        $number -= $giga * 1000000;
        $kilo = floor($number / 1000);
        // Thousands (kilo)
        $number -= $kilo * 1000;
        $hecto = floor($number / 100);
        // Hundreds (hecto)
        $number -= $hecto * 100;
        $deca = floor($number / 10);
        // Tens (deca)
        $n = $number % 10;
        // Ones
        $result = "";
        if ($giga) {
            $result .= $this->convert_number($giga) .  "Million";
        }
        if ($kilo) {
            $result .= (empty($result) ? "" : " ") .$this->convert_number($kilo) . " Thousand";
        }
        if ($hecto) {
            $result .= (empty($result) ? "" : " ") .$this->convert_number($hecto) . " Hundred";
        }
        $ones = array("", "One", "Two", "Three", "Four", "Five", "Six", "Seven", "Eight", "Nine", "Ten", "Eleven", "Twelve", "Thirteen", "Fourteen", "Fifteen", "Sixteen", "Seventeen", "Eightteen", "Nineteen");
        $tens = array("", "", "Twenty", "Thirty", "Fourty", "Fifty", "Sixty", "Seventy", "Eigthy", "Ninety");
        if ($deca || $n) {
            if (!empty($result)) {
                $result .= " and ";
            }
            if ($deca < 2) {
                $result .= $ones[$deca * 10 + $n];
            } else {
                $result .= $tens[$deca];
                if ($n) {
                    $result .= "-" . $ones[$n];
                }
            }
        }
        if (empty($result)) {
            $result = "zero";
        }
        return $result;
    }
        public function getNum(){
            echo $this->convert_number(21252);
        }
	}












