
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
   <h1><?=$heading ?></h1>
    <hr>
    	
                       <?=form_open("profile/update/{$id}",['class'=>'form-horizontal']);?>
         
                            <fieldset>
<!-----------------------------------Image Section---------------------------------------->
                            <div class="control-group">
							  <label class="control-label" for="Image">Profile Image </label>
							  <div class="controls">
							  <?php
                                  if(is_numeric($id)){
                                      $image2 = "../images/".$admin->image;
                                      $img_val = $admin->image;
                                  }else
                                  {
                                      $image2 = "../img/no-image.png";
                                       $img_val = "";
                                  }
                                  ?>    
                             <a id="ModalTab" ><img src="<?php if($img_val==NULL){echo "../img/no-image.png";}else{ echo $image2;}?>" alt="" id="prev_img" class="placeholder"></a>
                                   <br>
                                   <a class="btn btn-danger sl hider-tab" id="apagar">Remove Picture</a>
                            <input type="hidden" value="<?= $img_val;?>" class="form-control" id="img_name" name="image">
							  </div>
							</div>
<!-----------------------------------Image Section---------------------------------------->
							<div class="control-group">
							  <label class="control-label" for="First">First Name </label>
							   <?=form_error('f_name','<div class="text-danger pull-right">','</div>');?>
							  <div class="controls">
								<input type="text" class="span6" id="First" name="f_name" value="<?=$admin->f_name;?>" placeholder="User First Name">
							  </div>
							</div> 
                             <div class="control-group">
							  <label class="control-label" for="Last">Last Name </label>
							   <?=form_error('l_name','<div class="text-danger pull-right">','</div>');?>
							  <div class="controls">
								<input type="text" class="span6" id="Last" name="l_name" value="<?=$admin->l_name;?>" placeholder="Last Name">
							  </div>
							</div>
                            <div class="control-group hidden-phone">
							  <label class="control-label" for="user">Username</label>
							   <?=form_error('username','<div class="text-danger pull-right">','</div>');?>
							  <div class="controls">
									<input type="text" class="span6" id="user" name="username" value="<?=$admin->username;?>" placeholder="Last Name">
							  </div>
							</div>
                            <div class="control-group hidden-phone">
							  <label class="control-label" for="pass">Password</label>
							   <?=form_error('password','<div class="text-danger pull-right">','</div>');?>
							  <div class="controls">
				             <input type="password" class="span6" id="pass" name="password" value="" placeholder="Password">
							  </div>
							</div>
                               <div class="control-group hidden-phone">
							  <label class="control-label" for="Cpass">Confirm Password</label>
							   <?=form_error('c_password','<div class="text-danger pull-right">','</div>');?>
							  <div class="controls">
									<input type="password" class="span6" id="Cpass" name="c_password" value="" placeholder="Confirm Password">
							  </div>
							</div>
                               <div class="control-group hidden-phone">
							  <label class="control-label" for="email">Email Address</label>
							  <?=form_error('email','<div class="text-danger pull-right">','</div>');?>
							  <div class="controls">
									<input type="text" class="span6" id="email" name="email" value="<?=$admin->email;?>" placeholder="Email Address">
							  </div>
							</div>
                            	<div class="form-actions">
							  <button type="submit" class="btn btn-warning-sl" name="submit" value="Submit"><?=$save_btn; ?></button>
							  <a href="end_user"><button type="button" class="btn">Cancel</button></a>
							</div>
                       				  </fieldset>
                    <?=form_close();?>  
     