<?php if(isset($breadcrumb)&& is_array($breadcrumb) && count($breadcrumb) > 0): ?> 
   
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <?php foreach ($breadcrumb as $key=>$value) {
                     if($value!=''){ ?>
                    <li class="breadcrumb-item"><a href="<?php echo $value; ?>"><?php echo $key; ?></a></li>
                    <?php }else{?>
                    <li class="breadcrumb-item active"><?php echo $key; ?></li>
    <?php }} ?> 
  </ol>
</nav>
 <?php endif; ?> 