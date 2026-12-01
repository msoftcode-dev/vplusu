<?= Modules::run('breadcrumb/breadCrumb') ?>
        <div class="container-fluid">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800"><?php if(isset($heading)){ echo $heading; } else{ echo "ERP Management System";}?></h1>
          </div>
          <?php if(in_array('audit',$user_permission) || in_array('dashboard',$user_permission)){ ?>
          <div class="row">

            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Students</div>
                      <div class="row no-gutters align-items-center">
                        <div class="col-auto">
                          <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">
                              <?php
                            $query = $this->db->get_where('admission',['id !='=>1906]);
                            $num_row = $query->num_rows();
                            echo $num_row." Students";
                            ?>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-fw fa-user-graduate fa-2x text-gray-300"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- Earnings (Monthly) Card Example -->
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Att.</div>
                      <div class="h5 mb-0 font-weight-bold text-gray-800">
                          <?php
                            $query = $this->db->get('attendance');
                            $num_row = $query->num_rows();
                            echo $num_row." Attend.";
                            ?>
                      </div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-clipboard-check fa-2x text-gray-300"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Pending Requests Card Example -->
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-warning text-uppercase mb-1"> Subjects</div>
                      <div class="h5 mb-0 font-weight-bold text-gray-800">
                          <?php
                            $query = $this->db->get('subject');
                            $num_row = $query->num_rows();
                            echo $num_row. " Subjects";
                            ?>
                      </div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-list-ol fa-2x text-gray-300"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- Earnings (Monthly) Card Example -->
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-success text-uppercase mb-1">CMS Users</div>
                      <div class="h5 mb-0 font-weight-bold text-gray-800">
                          <?php
                            $query = $this->db->get('erp_admin');
                            $num_row = $query->num_rows();
                            echo $num_row. " Users";
                            ?>
                      </div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Earnings (Monthly) Card Example -->

          </div>
          <div class="row">

            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Teachers</div>
                      <div class="row no-gutters align-items-center">
                        <div class="col-auto">
                          <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">
                              <?php
                            $query = $this->db->get('erp_staff');
                            $num_row = $query->num_rows();
                            echo $num_row." Teachers";
                            ?>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-user-tie fa-2x text-gray-300"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- Earnings (Monthly) Card Example -->
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Total Classes</div>
                      <div class="h5 mb-0 font-weight-bold text-gray-800">
                          <?php
                            $query = $this->db->get('class_name');
                            $num_row = $query->num_rows();
                            echo $num_row." Classes.";
                            ?>
                      </div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-dungeon fa-2x text-gray-300"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Pending Requests Card Example -->
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-dark text-uppercase mb-1"> Total Batches</div>
                      <div class="h5 mb-0 font-weight-bold text-gray-800">
                          <?php
                            $query = $this->db->get('batch_name');
                            $num_row = $query->num_rows();
                            echo $num_row. " Batches";
                            ?>
                      </div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-equals fa-2x text-gray-300"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- Earnings (Monthly) Card Example -->
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">Total Fee Collected</div>
                      <div class="h5 mb-0 font-weight-bold text-gray-800">
                          <?php
                          ////////////////////////////////////////
                            $this->load->module('dashboard');
                            $this->db->select_sum('received');
                            $this->db->from('fee_received');
                            $this->db->where('fee_status','Confirm');
                            $amount_received = $this->db->get()->row()->received;
                            ///////////////////////////////////////////////
                            $this->db->select_sum('received_amount');
                            $this->db->from('pending_fee_collection');
                            $p_amount_received = $this->db->get()->row()->received_amount;
                            ?>
                          <?=$this->dashboard->thousandsFormat($amount_received+$p_amount_received);?> ₹
                      </div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-rupee-sign fa-2x text-gray-300"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Earnings (Monthly) Card Example -->

          </div>
          <div class="row">
              <div class="col-md-12">                  
              <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <p class="text-danger">Please enter student roll and click on filter button, and get student full student data, like personal details, communication details and academic details. You can print student profile direct here. </p>
                    </div>
                </div>
                 <form action="" id="getStudentDashboard" method="post">
                 <?php //echo form_open("",['id'=>'getStudentDashboard']);?>
                   <div class="row">
                        <div class="col-md-6">
                         <div class="form-group">
                         <label for="Roll No">Student's Roll No</label>
                         <input type="text" name="roll_no" placeholder="Student Roll No" class="form-control form-control-user" id="search-box" autocomplete="off">
                         <div class="row">
                             <div class="col-md-6">
                                  <div id="suggesstion-box" class="list-group"></div>
                             </div>
                         </div>
                     </div>
                    </div>
                     <div class="col-md-2">
                  <button class="btn btn-success mt-32" type="submit" ><i class="fas fa-fw fa-filter"></i></button>
             </div>
                   </div>
                 </form>
                 <div class="row">
                     <div class="col-md-12">
                         <div class="getDashResultHere">
                         <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" value="<?=$this->security->get_csrf_hash();?>">
                         </div>
                     </div>
                 </div>
                  </div>
                  </div>
              </div>
          </div>
          <?php }else{ ?> 
            <h3 class="text-center text-danger">Welcome to the VPLUSU ERP System</h3>
            <?php } ?>
        </div>
            <!--modal foer view student-->
<div id="costumModalDashboard" class="modal bs-example-modal-lg" data-easein="tada" tabindex="-1" role="dialog" aria-labelledby="costumModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header" style="background: #328afc;">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                            ×
                        </button>
                        <h4 class="modal-title studentTitle">
                        Student Profile 
                        </h4>
                    </div>
                    <div class="modal-body printStudentRecord">
                    </div>
                </div>
            </div>
        </div>
<!--modal foer view student-->
<script>
$(document).ready(function(){
   $("#start_date").datepicker({
       dateFormat:'dd-mm-yy',
   });
   $("#end_date").datepicker({
       dateFormat:'dd-mm-yy',
   });
});
</script>