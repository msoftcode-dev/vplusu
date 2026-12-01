<?=Modules::run('breadcrumb/breadCrumb'); ?>
<div class="container-fluid">
<?php if(isset($flash)){echo $flash; }?>
<div class="settingpage">    
        <div class="row">
                <div class="col-md-12 ">
                  <nav>
                    <div class="nav nav-tabs nav-fill" id="nav-tab" role="tablist">
                      <a class="nav-item nav-link active" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home" aria-selected="true">Main Settings</a>
                      <a class="nav-item nav-link" id="nav-profile-tab" data-toggle="tab" href="#nav-profile" role="tab" aria-controls="nav-profile" aria-selected="false">Print Settings</a>
<!--
                      <a class="nav-item nav-link" id="nav-contact-tab" data-toggle="tab" href="#nav-contact" role="tab" aria-controls="nav-contact" aria-selected="false">Contact</a>
                      <a class="nav-item nav-link" id="nav-about-tab" data-toggle="tab" href="#nav-about" role="tab" aria-controls="nav-about" aria-selected="false">About</a>
-->
                    </div>
                  </nav>
                  <div class="tab-content py-3 px-3 px-sm-0 border-left-primary shadow h-100" id="nav-tabContent">
                    <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                     <form action="" id="mainSetting">
                     <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" value="<?=$this->security->get_csrf_hash();?>">
                         <div class="row">
                             <div class="col-md-4">
                                 <div class="ShowHideElement" >
                                    <label for="" style="display:block" class="error_logo animated">Logo</label>
                                    <a id="ModalTab" ><img src="<?php if($main_logo==NULL){echo "img/placeholder.png";}else{ echo "images/".$main_logo;}?>" alt="" id="prev_img" class="placeholder"></a>
                                    <br>
                                    <a class="btn btn-danger text-white sl hider-tab" id="apagar">Remove Picture</a>
                                    <input type="hidden" value="<?=$main_logo;?>" class="form-control main_logo" id="img_name" name="main_logo">
                                </div>
                             </div>
                         </div>
                         <br>
                         <div class="row">
                             <div class="col-md-3">
                                 <div class="form-group">
                                     <label>Title </label>
                                    <input type="text" class="form-control form-control-user" name="main_title" placeholder="Enter Software Main Title" value="<?=$main_title;?>" required>
                                 </div>
                             </div>
                             <div class="col-md-3">
                                 <div class="form-group">
                                     <label>Sub Titile</label>
                                    <input type="text" class="form-control form-control-user" name="main_sub_title" placeholder="Enter Sub Title" value="<?=$main_sub_title;?>" required>
                                 </div>
                             </div>
                             <div class="col-md-3">
                                 <div class="form-group">
                                     <label for="">Navbar BG Color</label>
                                     <?php
                                        $extra_data = ['class'=>'form-control sideBgColor form-control-select','required'=>'required'];
                                        $option = array(
                                        "bg-gradient-primary"=>"Royal Blue",
                                        "bg-gradient-success"=>"Light Green",
                                        "bg-gradient-info"=>"Light Blue",
                                        "bg-gradient-warning"=>"Dark Yellow",
                                        "bg-gradient-danger"=>"Dark Red",
                                        "bg-gradient-dark"=>"Dark Grey",
                                        "bg-gradient-light"=>"Light"
                                        );
                                        echo form_dropdown('side_nav_bg', $option, $side_nav_bg, $extra_data);
                                        ?>
                                 </div>
                             </div>
                             <div class="col-md-3">
                                 <div class="form-group">
                                     <label for="">Navbar BG Color</label>
                                     <?php
                                        $extra_data = ['class'=>'form-control sideFontColor form-control-select','required'=>'required'];
                                        $option = array(
                                        "light-white"=>"White",
                                        "creame-color"=>"Creame",
                                        "light-yellow"=>"Yellow",
                                        "light-green"=>"Green",
                                        "black"=>"Dark",
                                        "dark-gray"=>"Grey"
                                        );
                                        echo form_dropdown('side_nav_color', $option, $side_nav_color, $extra_data);
                                        ?>
                                 </div>
                             </div>
                         </div>
                         <div class="row">
                             <div class="col-md-12">
                                <div class="form-group">
                                    <label for="" style="display:block">ERP Font Style</label>

<label class="radio-inline Oswald">
<input type="radio" name="font_full" value="Oswald" <?php if($font_full=="Oswald"){ echo "checked";} ?> > Oswald
</label>
<label class="radio-inline Open-Sans">
<input <?php if($font_full=="Open-Sans"){ echo "checked";} ?> type="radio" name="font_full" value="Open-Sans"> Open Sans
</label>
<label class="radio-inline Noto-Serif">
<input <?php if($font_full=="Noto-Serif"){ echo "checked";} ?> type="radio" name="font_full" value="Noto-Serif"> Noto Serif
</label>
<label class="radio-inline Roboto">
<input <?php if($font_full=="Roboto"){ echo "checked";} ?> type="radio" name="font_full" value="Roboto"> Roboto
</label>
<label class="radio-inline theme">
<input <?php if($font_full=="theme"){ echo "checked";} ?> type="radio" name="font_full" value="theme"> Theme
</label>
<label class="radio-inline Nunito">
<input <?php if($font_full=="Nunito"){ echo "checked";} ?> type="radio" name="font_full" value="Nunito"> Nunito
</label>
        </div>
    </div>
</div>                         
<div class="row">
    <div class="col-md-12">
    <div class="form-group">
        <label for="" style="display:block">Title Font Style</label>

<label class="radio-inline Oswald">
<input type="radio" name="font_title" value="Oswald" <?php if($font_title=="Oswald"){ echo "checked";} ?> > Oswald
</label>
<label class="radio-inline Open-Sans">
<input <?php if($font_title=="Open-Sans"){ echo "checked";} ?> type="radio" name="font_title" value="Open-Sans"> Open Sans
</label>
<label class="radio-inline Noto-Serif">
<input <?php if($font_title=="Noto-Serif"){ echo "checked";} ?> type="radio" name="font_title" value="Noto-Serif"> Noto Serif
</label>
<label class="radio-inline Roboto">
<input <?php if($font_title=="Roboto"){ echo "checked";} ?> type="radio" name="font_title" value="Roboto"> Roboto
</label>
<label class="radio-inline theme">
<input <?php if($font_title=="theme"){ echo "checked";} ?> type="radio" name="font_title" value="theme"> Theme
</label>
<label class="radio-inline Nunito">
<input <?php if($font_title=="Nunito"){ echo "checked";} ?> type="radio" name="font_title" value="Nunito"> Nunito
</label>
    </div>
</div>
</div>
<div class="row">
<div class="col-md-4">
    <div class="form-group">
        <label for="">GST No.</label>
        <input type="text" name="gst_no" value="<?=$gst_no;?>" class="form-control" placeholder="GST No">
    </div>
</div>
<div class="col-md-2">
    <div class="form-group">
        <label for=""><i class="fab fa-whatsapp whatsapp_text_color fa-lg"></i> Whatsapp Notification</label> <br>
        <label for="Yes"><input type="radio" name="sms_notification" value="Yes" <?php if($sms_notification=="Yes"){echo "checked";}?>> Enable</label> &nbsp;
        <label for="No"><input type="radio" name="sms_notification" value="No" <?php if($sms_notification=="No"){echo "checked";}?>> Disable</label>
    </div>
</div>
<div class="col-md-2">
    <div class="form-group">
        <label for="">Context Menu</label> <br>
        <label for="Yes"><input type="radio" name="context_menu" value="1" <?php if($context_menu=="1"){echo "checked";}?>> Enable</label> &nbsp;
        <label for="No"><input type="radio" name="context_menu" value="0" <?php if($context_menu=="0"){echo "checked";}?>> Disable</label>
    </div>
</div>
</div>
                         <div class="row">
                             <div class="col-md-12">
                                 <button type="submit" class="pull-right btn btn-success" id="mainSets"><i class="fas fa-save fa-lg"></i></button>
                             </div>
                         </div>
                     </form>
                    </div>
                    <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
                     
                     <!-- <form action="" id="printSetting"> -->
                         <?=form_open('',['id'=>'printSetting'])?>
                         <div class="row">
                             <div class="col-md-4">
                                 <div class="ShowHideElement" >
                                    <label for="" style="display:block" class="print_error_logo animated">Form Logo</label>
                                    <a id="ModalTabPrintSet" ><img src="<?php if($print_logo==NULL){echo "img/placeholder.png";}else{ echo "images/".$print_logo;}?>" alt="" id="print_img" class="placeholder"></a>
                                    <br>
                                    <a class="btn btn-danger text-white sl hider-tab print-tab" id="apagar">Remove Picture</a>
                                    <input type="hidden" value="<?=$print_logo;?>" class="form-control print_logo" id="print_logo" name="print_logo">
                                </div>
                             </div>
                         </div>
                         <br>
                         <div class="row">
                             <div class="col-md-3">
                                 <div class="form-group">
                                     <label>Logo Size</label>
                                    <input type="number" class="form-control logo-size" name="print_logo_width" placeholder="Enter Logo Size" value="<?=$print_logo_width;?>" required  min="100" max="160">
                                 </div>
                             </div>
                             <div class="col-md-3">
                                 <div class="form-group">
                                     <label class="checkbox-label" style="margin-top: 35px;">
                            <input class="showPicElements" id="indeterminate-checkbox" type="checkbox" >
                            <span>For Preview Log Size <i class="fas fa-fw fa-check text-danger"></i> here !</span>
                            </label>
                                 </div>
                             </div>
                         </div>
                         <div class="row ShowHideElements" style="display:none">
                             <div class="col-md-4">
                                 <img src="images/<?=$print_logo;?>" alt="" class="appearLogo" style="width:<?=$print_logo_width;?>px">
                             </div>
                         </div>
                         <div class="row">
                             <div class="col-md-4">
                                 <div class="form-group">
                                     <label>Print Title </label>
                                    <input type="text" class="form-control form-control-user" name="print_title" placeholder="Enter Print Title" value="<?=$print_title;?>" required>
                                 </div>
                             </div>
                             <div class="col-md-4">
                                 <div class="form-group">
                                     <label>Print Sub Titile</label>
                                    <input type="text" class="form-control form-control-user" name="print_sub_title" placeholder="Enter Print Sub Title" value="<?=$print_sub_title;?>" required>
                                 </div>
                             </div>
                             <div class="col-md-4">
                                 <div class="form-group">
                                     <label>Appliaction Address</label>
                                    <input type="text" class="form-control form-control-user" name="print_subject" placeholder="Enter Appliaction Address" value="<?=$print_subject ;?>" required>
                                 </div>
                             </div>
                         </div>
                         <div class="row">
                             <div class="col-md-12">
                                 <div class="form-group">
                                    <label for="Address">Text Content</label>
                                    <textarea name="print_text" id="Address" class="form-control form-control-textarea" placeholder="Type Text Content"><?=$print_text;?></textarea>
                                    </div>
                             </div>
                         </div>
                         <div class="row">
                             <div class="col-md-12">
                                 <button type="submit" class="pull-right btn btn-warning" id="printSets"><i class="fas fa-save fa-lg"></i></button>
                             </div>
                         </div>
                     </form>
                    </div>
<!--
                    <div class="tab-pane fade" id="nav-contact" role="tabpanel" aria-labelledby="nav-contact-tab">
                      Part3
                    </div>
                    <div class="tab-pane fade" id="nav-about" role="tabpanel" aria-labelledby="nav-about-tab">
                      Part4
                    </div>
-->
                  </div>
                
                </div>
              </div>
</div>
</div>
<script>
    $(document).ready(function(){
        $(".showPicElements").change(function(){
       if($(this).prop("checked")){
           $(".ShowHideElements").show('slow');
       }else{
           $(".ShowHideElements").hide('slow');
       }
   }); 
        $(".logo-size").change(function(){
            var size = $(this).val();
            $(".appearLogo").css({'width':size+'px'});
        });
    });
</script>
<style>
    .whatsapp_text_color{
    color: #25d366;
    }
</style>