<?= Modules::run('breadcrumb/breadCrumb') ?>
            <div class="container-fluid">
                <?php 
                if(isset($flash))
                {
                echo $flash;
                }
                ?>
  <?=form_open("group/create/{$id}");?>
    <div class="row">
        <div class="col-lg-4 col-md-5">
            <div class="card border-left-info shadow h-100">
                <div class="card-body">
                 <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Group Name</label>
                                    <input type="text" class="form-control form-control-user" name="group_n" placeholder="Group Name" value="<?=$group_n;?>" required>
                                </div>
                            </div>
                           
                        </div>
                        <div class="row">
                             <div class="col-md-12">
                                <div class="form-group">
                                     <label>Select Status</label>
                                    <?php
                                    $extra_data = ['class'=>'form-control form-control-select','required'=>'required'];
                                    $option = array(
                                    "Null"=>"Select Group Status",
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
                </div>
            </div>
        </div>
        <div class="col-lg-8 col-md-7">
            <div class="card border-left-warning shadow h-100">
                <div class="card-header">
                    <h4 class="title"><?=$heading;?></h4>
                    <p class="category margin-0">Give Permission according group.</p>
                </div>
                <div class="card-body">
        <div class="row">
           <div class="col-md-12">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <th>#</th>
                        <th>Access Modules</th>
                        <th>Permission</th>
                    </thead>
                    <tbody>
                     <tr>
                          <td>1</td>
                          <td>Academic</td>
                          <td>
                         <div class="form-group">
                           <div class="custom-control custom-checkbox small">
                            <input id="customCheckReg" type="checkbox" class="custom-control-input" name="permission[]" id="permission" value="academic" 
                            <?php if(is_numeric($id)){
                                if(in_array('academic', $permission)){ echo "checked"; }}?> 
                                >
                                <label class="custom-control-label" for="customCheckReg"></label>
                             </div>
                        </div>
                          </td>
                      </tr>
                      <tr>
                          <td>2</td>
                          <td>Admission</td>
                          <td>
                         <div class="form-group">
                           <div class="custom-control custom-checkbox small">
                            <input id="customCheckAdm" type="checkbox" class="custom-control-input" name="permission[]" id="permission" value="admission" 
                            <?php if(is_numeric($id)){
                                if(in_array('admission', $permission)){ echo "checked"; }}?> 
                                >
                                <label class="custom-control-label" for="customCheckAdm"></label>
                             </div>
                        </div>
                          </td>
                      </tr>
<!--                      attandence module permissions-->
                        <tr>
                          <td>3</td>
                          <td>Attendance</td>
                          <td>
                         <div class="form-group">
                           <div class="custom-control custom-checkbox small">
                            <input id="customCheckattendance" type="checkbox" class="custom-control-input" name="permission[]" id="permission" value="attendance" 
                            <?php if(is_numeric($id)){
                                if(in_array('attendance', $permission)){ echo "checked"; }}?> 
                                >
                                <label class="custom-control-label" for="customCheckattendance"></label>
                             </div>
                        </div>
                          </td>
                      </tr>
<!--                      attandence module permissions-->
<!--                      account module permissions-->
                        <tr>
                          <td>4</td>
                          <td>Account</td>
                          <td>
                         <div class="form-group">
                           <div class="custom-control custom-checkbox small">
                            <input id="customCheckaccount" type="checkbox" class="custom-control-input" name="permission[]" id="permission" value="account" 
                            <?php if(is_numeric($id)){
                                if(in_array('account', $permission)){ echo "checked"; }}?> 
                                >
                                <label class="custom-control-label" for="customCheckaccount"></label>
                             </div>
                        </div>
                          </td>
                      </tr>
<!--                      account module permissions-->
                      <tr>
                          <td>5</td>
                          <td>Groups</td>
                          <td>
                         <div class="form-group">
                            <div class="custom-control custom-checkbox small">
                            <input id="customCheckGroup" class="custom-control-input" type="checkbox" name="permission[]" id="permission" value="group"
                            <?php if(is_numeric($id)){
                                if(in_array('group', $permission)){ echo "checked"; }}?>
                            >
                            <label class="custom-control-label" for="customCheckGroup"></label>
                             </div>
                        </div>
                          </td>
                      </tr>
                      <tr>
                          <td>6</td>
                          <td>Users</td>
                          <td>
                         <div class="form-group">
                            <div class="custom-control custom-checkbox small">
                            <input id="customCheckUser" class="custom-control-input" type="checkbox" name="permission[]" id="permission" value="users"
                            <?php if(is_numeric($id)){
                                if(in_array('users', $permission)){ echo "checked"; }}?>
                            >
                            <label class="custom-control-label" for="customCheckUser"></label>
                             </div>
                        </div>
                          </td>
                      </tr>
                    <!-------Staff----------->
                      <tr>
                          <td>7</td>
                          <td>Settings</td>
                          <td>
                         <div class="form-group">
                            <div class="custom-control custom-checkbox small">
                            <input id="customCheckSet" class="custom-control-input" type="checkbox" name="permission[]" id="permission" value="settings"
                            <?php if(is_numeric($id)){
                                if(in_array('settings', $permission)){ echo "checked"; }}?>
                            >
                            <label class="custom-control-label" for="customCheckSet"></label>
                             </div>
                        </div>
                          </td>
                      </tr>
                    <!-------Delete Authority----------->
                      <tr>
                          <td>8</td>
                          <td>Staff</td>
                          <td>
                         <div class="form-group">
                            <div class="custom-control custom-checkbox small">
                            <input id="customCheckStaff" class="custom-control-input" type="checkbox" name="permission[]" id="permission" value="teacher"
                            <?php if(is_numeric($id)){
                                if(in_array('teacher', $permission)){ echo "checked"; }}?>
                            >
                            <label class="custom-control-label" for="customCheckStaff"></label>
                             </div>
                        </div>
                          </td>
                      </tr>
                    <!-------Delete Authority----------->
                    <!-------Delete Authority----------->
                      <tr>
                          <td>9</td>
                          <td>Delete Access</td>
                          <td>
                         <div class="form-group">
                            <div class="custom-control custom-checkbox small">
                            <input id="customCheckDelAcc" class="custom-control-input" type="checkbox" name="permission[]" id="permission" value="delete_access"
                            <?php if(is_numeric($id)){
                                if(in_array('delete_access', $permission)){ echo "checked"; }}?>
                            >
                            <label class="custom-control-label" for="customCheckDelAcc"></label>
                             </div>
                        </div>
                          </td>
                      </tr>
                    <!-------Delete Authority----------->
                      <tr>
                          <td>10</td>
                          <td>Update Access</td>
                          <td>
                         <div class="form-group">
                            <div class="custom-control custom-checkbox small">
                            <input id="customCheckUpdateAccess" class="custom-control-input" type="checkbox" name="permission[]" id="permission" value="update_access"
                            <?php if(is_numeric($id)){
                                if(in_array('update_access', $permission)){ echo "checked"; }}?>
                            >
                            <label class="custom-control-label" for="customCheckUpdateAccess"></label>
                             </div>
                        </div>
                          </td>
                      </tr>
                    <!-------Delete Authority----------->
                      <tr>
                          <td>11</td>
                          <td>Reports</td>
                          <td>
                         <div class="form-group">
                            <div class="custom-control custom-checkbox small">
                            <input id="customCheckUpdateReports" class="custom-control-input" type="checkbox" name="permission[]" id="permission" value="reports"
                            <?php if(is_numeric($id)){
                                if(in_array('reports', $permission)){ echo "checked"; }}?>
                            >
                            <label class="custom-control-label" for="customCheckUpdateReports"></label>
                             </div>
                        </div>
                          </td>
                      </tr>
                      <tr>
                          <td>12</td>
                          <td>Results</td>
                          <td>
                         <div class="form-group">
                            <div class="custom-control custom-checkbox small">
                            <input id="customCheckUpdateResults" class="custom-control-input" type="checkbox" name="permission[]" id="permission" value="results"
                            <?php if(is_numeric($id)){
                                if(in_array('results', $permission)){ echo "checked"; }}?>
                            >
                            <label class="custom-control-label" for="customCheckUpdateResults"></label>
                             </div>
                        </div>
                          </td>
                      </tr>
                      <tr>
                          <td>13</td>
                          <td>Audit</td>
                          <td>
                         <div class="form-group">
                            <div class="custom-control custom-checkbox small">
                            <input id="customCheckUpdateAudit" class="custom-control-input" type="checkbox" name="permission[]" id="permission" value="audit"
                            <?php if(is_numeric($id)){
                                if(in_array('audit', $permission)){ echo "checked"; }}?>
                            >
                            <label class="custom-control-label" for="customCheckUpdateAudit"></label>
                             </div>
                        </div>
                          </td>
                      </tr>
                      <tr>
                          <td>14</td>
                          <td>Dashboard</td>
                          <td>
                         <div class="form-group">
                            <div class="custom-control custom-checkbox small">
                            <input id="customCheckUpdateDashboard" class="custom-control-input" type="checkbox" name="permission[]" id="permission" value="dashboard"
                            <?php if(is_numeric($id)){
                                if(in_array('dashboard', $permission)){ echo "checked"; }}?>
                            >
                            <label class="custom-control-label" for="customCheckUpdateDashboard"></label>
                             </div>
                        </div>
                          </td>
                      </tr>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
                        </div>
                       
                </div>
            </div>
        </div>
  <?=form_close();?>
    </div>
  
    