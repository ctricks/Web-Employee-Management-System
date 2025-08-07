<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
  <head>
	<meta charset="utf-8" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
	<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>" />
	<meta name="description" content="Responsive Admin &amp; Dashboard Template based on Bootstrap 5" />
	<meta name="author" content="Mohona Akter Nabila & Shorifa Akter" />
	<meta name="keywords" content="adminkit, bootstrap, bootstrap 5, admin, dashboard, template, responsive, css, sass, html, theme, front-end, ui kit, web" />
	<title><?php echo $__env->yieldContent('title'); ?> | <?php echo e(config('app.name')); ?></title>
	<link rel="preconnect" href="https://fonts.gstatic.com" />
	<link rel="shortcut icon" href="img/icons/icon-48x48.png" />
	<link rel="canonical" href="https://demo-basic.adminkit.io/pages-blank.html" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
	<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.css" />
	<link href="<?php echo e(asset('css/app.css')); ?>" rel="stylesheet" />
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet" />
	<style>
    /* In order to place the tracking correctly */
    canvas.drawing,
    canvas.drawingBuffer {
      position: absolute;
      left: 0;
      top: 0;
    }
  </style>
  </head>
  <body>
	<div class="wrapper">
	  
	  <?php echo $__env->make('partials.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
	  
	  <div class="main">
		
		<?php echo $__env->make('partials.navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
		
        <main class="content">
          <div class="container-fluid p-0">
		  	
		  	<?php echo $__env->yieldContent('header'); ?>
			
			<?php echo $__env->make('partials.flash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
			
			<?php echo $__env->yieldContent('content'); ?>
          </div>
        </main>

            
		
		<?php echo $__env->make('partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
	  </div>
	</div>
	<script src="<?php echo e(asset('libs/jquery/jquery-3.7.0.min.js')); ?>"></script>
	<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.js"></script>
	<script src="<?php echo e(asset('js/app.js')); ?>"></script>
	<script src="<?php echo e(asset('js/scripts.js')); ?>"></script>
	<script src="<?php echo e(asset('js/salary.js')); ?>"></script>
	<script>
	  $(document).ready( function () {
    	$('.data-table').DataTable();
	  } );
	</script>
	<?php echo $__env->yieldContent('script'); ?>
  </body>
</html><?php /**PATH H:\backUp Payroll\LARSPS\employee-management-system\resources\views/layouts/admin.blade.php ENDPATH**/ ?>