<?php $__env->startSection('title'); ?>
    <?php echo e(__('Manage user')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('header'); ?>
  <div class="d-flex align-items-center justify-content-between mb-4">
    <h1 class="h3"><?php echo e(__('Manage user')); ?></h1>
    <a href="<?php echo e(Auth::user()->role->slug === 'super-admin' ? route('user.create') : route('admin.users.create')); ?>" class="btn btn-primary">
      <i class="fas fa-plus"></i>
      <span class="ps-1"><?php echo e(__('Add new')); ?></span>
    </a>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <section class="row">
    <div class="col-12">
      <div class="card flex-fill">
        <div class="card-header">              
          <h5 class="card-title mb-0"><?php echo e(__('User DataTable')); ?></h5>
        </div>
        <table class="table table-hover my-0 data-table">
          <thead>
            <tr>
              <th class="d-none d-xl-table-cell"><?php echo e(__('SL')); ?></th>
              <th><?php echo e(__('Name')); ?></th>
              <th class="d-none d-xl-table-cell" ><?php echo e(__('Email')); ?></th>
              <th class="d-none d-xl-table-cell"><?php echo e(__('Phone')); ?></th>
              <th><?php echo e(__('User Role')); ?></th>
              <th><?php echo e(__('Status')); ?></th>
              <th><?php echo e(__('Action')); ?></th>
            </tr>
          </thead>
          <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $user; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
              <tr>
                <td class="d-none d-xl-table-cell"><?php echo e($k + 1); ?></td>
                <td>
                  <strong><?php echo e($user->name); ?></strong>
                </td>
                <td class="d-none d-xl-table-cell">
                  <strong><?php echo e($user->email); ?></strong>
                </td>
                <td class="d-none d-xl-table-cell"><?php echo e($user->phone); ?></td>
                <td>
                  <span class="badge bg-info"><?php echo e($user->role->title); ?></span>
                </td>
                <td>
                  <?php if($user->status === 1): ?>
                    <span class="badge bg-success">Enable</span>
                  <?php elseif($user->status === 0): ?>
                    <span class="badge bg-danger">Disable</span>
                  <?php else: ?>
                    <span class="badge bg-secondary">Pending</span>
                  <?php endif; ?>
                </td>
                
                <td width="90px" class="d-flex">
                  <a href="<?php echo e(Auth::user()->role->slug === 'super-admin' ? route('user.edit', $user->id) : route('admin.users.edit', $user->id)); ?>" class="btn btn-outline-primary btn-sm me-1">
                    <i class="fas fa-edit"></i>
                  </a>
                  <form action="<?php echo e(Auth::user()->role->slug === 'super-admin' ? route('user.destroy', $user->id) : route('admin.users.destroy', $user->id)); ?>" method="post">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field("delete"); ?>
                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="del(event, this)">
                      <i class="fas fa-trash-alt"></i>
                    </button>
                  </form>
                </td>
              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
              <td colspan="6" class="text-center"><?php echo e(__('No data found')); ?></td>
            </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH H:\backUp Payroll\LARSPS\employee-management-system\resources\views/admin/user/index.blade.php ENDPATH**/ ?>