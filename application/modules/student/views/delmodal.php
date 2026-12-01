<?php ob_start(); ?>
<div class="back-wall">
    <div class="alert-width alert-danger animated fadeInDown">
        <p class="text-center notif-a-setting">Are You Sure ? wnat to Delete this Product
        <br>
        </p>
        <?php $control = $_SERVER['REQUEST_URI']; ?>
        <p class="notif-a-setting"> <a href='<?=$uri;?>/delete_row/<?=$id;?>'>Yes</a><a href='<?=$uri;?>/manage' class='float-right'>No</a></p>
       
    </div>
</div>
<?php echo ob_get_clean(); ?>