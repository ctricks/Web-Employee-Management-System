<?php $__env->startSection('title'); ?>
  <?php echo e(__('Dashboard')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('header'); ?>
  <h1 class="h3 mb-3"><strong>Analytics</strong> Dashboard</h1>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <section class="row">
	<div class="col-sm-6">
	  <div class="row">
		<div class="col-sm-6">
		  <div class="card">
			<div class="card-body">
			  <div class="row">
				<div class="col mt-0">
				  <a href="<?php echo e(route('schedule.index')); ?>">
					<h5 class="card-title"><?php echo e(__('Schedules')); ?></h5>
				  </a>
				</div>
				<div class="col-auto">
				  <div class="stat text-primary">
				    <i class="fa-solid fa-clock"></i>
				  </div>
				</div>
			  </div>
			  <h1 class="mt-3 mb-3">
				<?php echo e(App\Models\Schedule::count()); ?>

			  </h1>
			</div>
		  </div>
		</div>
		<div class="col-sm-6">
		  <div class="card">
			<div class="card-body">
			  <div class="row">
				<div class="col mt-0">
				  <a href="<?php echo e(route('department.index')); ?>">
					<h5 class="card-title"><?php echo e(__('Departments')); ?></h5>
				  </a>
				</div>
				<div class="col-auto">
				  <div class="stat text-primary">
					<i class="fa-solid fa-users-gear"></i>
				  </div>
				</div>
			  </div>
			  <h1 class="mt-3 mb-3">
				<?php echo e(App\Models\Department::where('status', 1)->count()); ?>

			  </h1>
			</div>
		  </div>
		</div>
		<div class="col-sm-6">
		  <div class="card">
			<div class="card-body">
			  <div class="row">
				<div class="col mt-0">
				  <a href="<?php echo e(route('employee.index')); ?>">
					<h5 class="card-title"><?php echo e(__('Employees')); ?></h5>
				  </a>
				</div>
				<div class="col-auto">
				  <div class="stat text-primary">
					<i class="fa-solid fa-users-viewfinder"></i>
				  </div>
				</div>
			  </div>
			  <h1 class="mt-3 mb-3">
				<?php echo e(App\Models\Employee::where('status', 1)->count()); ?>

			  </h1>
			</div>
		  </div>
		</div>
		<div class="col-sm-6">
		  <div class="card">
			<div class="card-body">
			  <div class="row">
				<div class="col mt-0">
				  <a href="<?php echo e(route('user.index')); ?>">
					<h5 class="card-title"><?php echo e(__('Users & Members')); ?></h5>
				  </a>
				</div>
				<div class="col-auto">
				  <div class="stat text-primary">
					<i class="fas fa-user align-middle"></i>
				  </div>
				</div>
			  </div>
			  <h1 class="mt-3 mb-3">
				<?php echo e(App\Models\User::where('status', 1)->count()); ?>

			  </h1>
			</div>
		  </div>
		</div>
	  </div>
	</div>
	<div class="col-sm-6">
	  <div class="card flex-fill">
		<div class="card-header">
		  <div class="d-flex align-items-center justify-content-between my- py-0">
			<h5 class="card-title mb-0"><?php echo e(__('Users & Members')); ?></h5>
			<a href="<?php echo e(route('user.index')); ?>" class="btn btn-secondary btn-sm my-0">
			  <i class="fas fa-eye"></i>
			  <span class="ps-1"><?php echo e(__('View')); ?></span>
			</a>
		  </div>
		</div>
		<div class="card-body pt-0 mt-0">
		  <table class="table table-hover my-0">
			<thead>
			  <tr>
				<th><?php echo e(__('SL')); ?></th>
				<th><?php echo e(__('Name of User')); ?></th>
				<th><?php echo e(__('User Role')); ?></th>
				<th><?php echo e(__('Date Joined')); ?></th>
			  </tr>
			</thead>
			<tbody>
			  <?php
				$users = App\Models\User::paginate(4);
			  ?>
			  <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
				<tr>
				  <td><?php echo e($loop->iteration); ?></td>
				  <td>
					<a href="<?php echo e(route('user.edit', $user->id)); ?>">
					  <strong><?php echo e($user->name); ?></strong>
					</a>
				  </td>
				  <td><span class="badge bg-info"><?php echo e($user->role->title); ?></span></td>
				  <td><?php echo e($user->created_at->diffforhumans()); ?></td>
				</tr>
			  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
			</tbody>
		  </table>
		</div>
	  </div>
	</div>
  </section>
  <section class="row">
	<div class="col-sm-12">
	  <div class="card flex-fill w-100">
		<div class="card-header">
		  <div class="d-flex align-items-center justify-content-between my- py-0">
			<h5 class="card-title mb-0"><?php echo e(__('Employee DataTable')); ?></h5>
			<a href="<?php echo e(route('employee.index')); ?>" class="btn btn-secondary btn-sm my-0">
			  <i class="fas fa-eye"></i>
			  <span class="ps-1"><?php echo e(__('View')); ?></span>
			</a>
		  </div>
		</div>
		<div class="card-body pt-0 mt-0">
		  <table class="table table-hover my-0">
			<thead>
				<tr>
				  <th><?php echo e(__('SL')); ?></th>
				  <th><?php echo e(__('Name of Employee')); ?></th>
				  <th><?php echo e(__('Department')); ?></th>
				  <th><?php echo e(__('Designation')); ?></th>
				  <th><?php echo e(__('Appointed')); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php
				  $employees = App\Models\Employee::paginate(4);
				?>
				<?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
				  <tr>
					<td><?php echo e($loop->iteration); ?></td>
					<td>
					  <a href="<?php echo e(route('employee.edit', $employee->id)); ?>">
						<strong><?php echo e($employee->firstname . ' ' . $employee->lastname); ?></strong>
					  </a>
					</td>
					<td><?php echo e($employee->department->title); ?></td>
					<td><?php echo e($employee->designation->title); ?></td>
					<td><?php echo e($employee->created_at->diffforhumans()); ?></td>
				  </tr>
				<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
			  </tbody>
		  </table>
		</div>
	  </div>
	</div>
  </section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH H:\backUp Payroll\LARSPS\employee-management-system\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>