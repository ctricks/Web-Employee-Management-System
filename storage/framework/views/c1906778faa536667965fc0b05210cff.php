<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>" />
	<meta name="description" content="Responsive Admin &amp; Dashboard Template based on Bootstrap 5">
	<meta name="author" content="Mohona Akter Nabila & Shorifa Akter" />
	<meta name="keywords" content="adminkit, bootstrap, bootstrap 5, admin, dashboard, template, responsive, css, sass, html, theme, front-end, ui kit, web">
	<title><?php echo $__env->yieldContent('title'); ?> | <?php echo e(config('app.name')); ?></title>

	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link rel="shortcut icon" href="<?php echo e(asset('img/icons/icon-48x48.png')); ?>" />

	<link rel="canonical" href="https://demo-basic.adminkit.io/pages-sign-in.html" />


	<link href="<?php echo e(asset('css/app.css')); ?>" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
</head>

<body>
	<main class="d-flex w-100">
		<div class="container d-flex flex-column">
			<div class="row vh-100">
				<div class="col-sm-10 col-md-8 col-lg-6 mx-auto d-table h-100">
					<div class="d-table-cell align-middle">

						<?php echo $__env->yieldContent('header'); ?>

						<?php echo $__env->yieldContent('content'); ?>

					</div>
				</div>
			</div>
		</div>
	</main>

	<script src="<?php echo e(asset('js/app.js')); ?>"></script>

</body>

</html><?php /**PATH H:\backUp Payroll\LARSPS\employee-management-system\resources\views/layouts/auth.blade.php ENDPATH**/ ?>