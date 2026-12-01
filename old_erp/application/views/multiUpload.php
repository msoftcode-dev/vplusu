<!DOCTYPE html>
<html lang="en">
<head>
	
	<!-- start: Meta -->
	<meta charset="utf-8">
	<meta name="author" content="Dennis Ji">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="icon" type="image/png" href="../img/ico.png">
	<title>HIS | Control Panel</title>
    <base href="<?=base_url();?>">
	<link id="bootstrap-style" href="asset/css/bootstrap.min.css" rel="stylesheet">
	<link href="asset/css/bootstrap-responsive.min.css" rel="stylesheet">
	<link id="base-style" href="asset/css/style.css" rel="stylesheet">
	<link id="base-style" href="asset/css/main.css" rel="stylesheet">
	<link id="base-style" href="asset/css/featherlight.min.css" rel="stylesheet">
	<link id="base-style-responsive" href="asset/css/style-responsive.css" rel="stylesheet">
	<link href='http://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800&subset=latin,cyrillic-ext,latin-ext' rel='stylesheet' type='text/css'>
	<link href="../datepicker/css/bootstrap-datetimepicker.css" rel="stylesheet">
	<!-- end: CSS -->
	   <script src="texteditor/ckeditor.js"></script>
	<link rel="shortcut icon" href="img/favicon.ico">
	<!-- end: Favicon -->
	
		
		
	<style>
        html,body {
            height: 100%;
            padding: 0;
            margin: 0;
            background: transparent;
        }
        .min-height{
            height: 94%;
        }
        .center{
            width: 70%;
            margin: 20px auto;
            border: 1px solid #eee;
            padding: 10px 50px;
        }
        a.home_batch{
            text-decoration: none;
            text-align: center;
        }
        .home_batch .icon-home{
            
            font-size: 30px;
            margin-bottom: 20px;
        }
    </style>	
</head>

<body>
<div class="min-height">
    <div class="center">
   <?php 
if(isset($flash))
{
    echo $flash;
}
?> 
   <h1><?=$heading ?></h1>
    <hr>
    <a href="end_user" class="home_batch"><span class="icon-home"></span></a>
                     <?=form_open_multipart("batch/batchUpload");?>
                <fieldset>
<!-----------------------------------Image Section---------------------------------------->
                            <div class="control-group">
							  <label class="control-label" for="Image">Gallery Image </label>
							  <div class="controls">
							 <input type="file" class=" " name="userFiles[]" multiple/>
							  </div>
							</div>
<!-----------------------------------Image Section---------------------------------------->
							<div class="control-group">
							  <label class="control-label" for="title">Image Title </label>
							  <div class="controls">
								<input type="text" class="form-control" id="title" name="title"  placeholder="Image Title">
							  </div>
							</div>
                                <div class="control-group">
							  <label class="control-label" for="SP">Add Album </label>
							  <div class="controls">
								<select name="pr_title" id="SP" class="span3" id="selectError3">
								    <option value="Null">Select Ablum For Images</option>
								    <?php foreach($album_name as $album): ?>
								    <option value="<?=$album->title;?>"><?=$album->title;?></option>
								    <?php endforeach;?>
								</select>
							  </div>
							</div>
                            	<div class="form-actions" style="background: none;border: none;margin-left: 2px;">
							   <input class="btn btn-warning-sl" type="submit" name="fileSubmit" value="<?=$save_btn; ?>"/>
							 
							  <a href="gallery/manage"><button type="button" class="btn">Cancel</button></a>
							</div>
                       				  </fieldset>
            <?=form_close(); ?>
    </div>
</div>
	
	<footer>

		<p>
			<span style="text-align:left;float:right">&copy; 2014 <a href="http://smartlec.com/" alt="Smartlec pvt Ltd">Smartlec Pvt Ltd.</a></span>
			
		</p>

	</footer>
	
	<!-- start: JavaScript-->
     
		<script src="asset/js/jquery.min.js"></script>
	    <script src="asset/js/jquery-migrate-1.0.0.min.js"></script>
	
		<script src="asset/js/jquery-ui-1.10.0.custom.min.js"></script>
	
		<script src="asset/js/jquery.ui.touch-punch.js"></script>
	
		<script src="asset/js/modernizr.js"></script>
	
		<script src="asset/js/bootstrap.min.js"></script>
	
		<script src="asset/js/jquery.cookie.js"></script>
	
		<script src='asset/js/fullcalendar.min.js'></script>
	
		<script src='asset/js/jquery.dataTables.min.js'></script>

		<script src="asset/js/excanvas.js"></script>
	<script src="asset/js/jquery.flot.js"></script>
	<script src="asset/js/jquery.flot.pie.js"></script>
	<script src="asset/js/jquery.flot.stack.js"></script>
	<script src="asset/js/jquery.flot.resize.min.js"></script>
	
		<script src="asset/js/jquery.chosen.min.js"></script>
	
		<script src="asset/js/jquery.uniform.min.js"></script>
		
		<script src="asset/js/jquery.cleditor.min.js"></script>
	
		<script src="asset/js/jquery.noty.js"></script>
	
		<script src="asset/js/jquery.elfinder.min.js"></script>
	
		<script src="asset/js/jquery.raty.min.js"></script>
	
		<script src="asset/js/jquery.iphone.toggle.js"></script>
	
		<script src="asset/js/jquery.uploadify-3.1.min.js"></script>
	
		<script src="asset/js/jquery.gritter.min.js"></script>
	
		<script src="asset/js/jquery.imagesloaded.js"></script>
	
		<script src="asset/js/jquery.masonry.min.js"></script>
	
		<script src="asset/js/jquery.knob.modified.js"></script>
	
		<script src="asset/js/jquery.sparkline.min.js"></script>
	
		<script src="asset/js/counter.js"></script>
		<script src="asset/js/featherlight.min.js"></script>
	
		<script src="asset/js/retina.js"></script>

		<script src="asset/js/custom.js"></script>
		<script src="asset/js/script.js"></script>
		<script src="asset/js/lity.min.js"></script>
		<script src="asset/js/observe.js"></script>
		<script src="../datepicker/js/bootstrap-datetimepicker.js"></script>
	<!-- end: JavaScript-->

</body>
</html>
