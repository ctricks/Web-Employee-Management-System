<?php $__env->startSection('title'); ?>
  <?php echo e(__('Manage Roles')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('header'); ?>
  <div class="d-flex align-items-center justify-content-between mb-4">
    <h1 class="h3"><?php echo e(__('Manage Roles')); ?></h1>
    <a href="<?php echo e(Auth::user()->role->slug === 'super-admin' ? route('roles.create')); ?>" class="btn btn-primary">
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
          <h5 class="card-title mb-0"><?php echo e(__('Roles DataTable')); ?></h5>
        </div>
        <table class="table table-hover my-0 data-table">
          <thead>
            <tr>
              <th class="d-none d-xl-table-cell"><?php echo e(__('SL')); ?></th>
              <th><?php echo e(__('Role Title')); ?></th>
              <th class="d-none d-xl-table-cell"><?php echo e(__('Role Slug')); ?></th>
              <th><?php echo e(__('Status')); ?></th>
              <th class="d-none d-md-table-cell"><?php echo e(__('Date Created')); ?></th>
              <th><?php echo e(__('Action')); ?></th>
            </tr>
          </thead>
          <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
              <tr>
                <td class="d-none d-xl-table-cell"><?php echo e($k + 1); ?></td>
                <td>
                  <strong><?php echo e($role->title); ?></strong>
                </td>
                <td class="d-none d-xl-table-cell"><?php echo e($role->slug); ?></td>
                <td>
                  <?php if($role->status === 1): ?>
                    <span class="badge bg-success">Enable</span>
                  <?php elseif($role->status === 0): ?>
                    <span class="badge bg-danger">Disable</span>
                  <?php else: ?>
                    <span class="badge bg-secondary">Pending</span>
                  <?php endif; ?>
                </td>
                <td class="d-none d-md-table-cell"><?php echo e($role->created_at->diffforhumans()); ?></td>
                <td width="90px">
                  <form action="<?php echo e(Auth::user()->role->slug === 'super-admin' ? route('roles.edit', $role->id)); ?>" method="post">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field("delete"); ?>
                    <a href="<?php echo e(Auth::user()->role->slug === 'super-admin' ? route('roles.destroy', $role->id)); ?>" class="btn btn-outline-primary btn-sm">
                      <i class="fas fa-edit"></i>
                    </a>
                    <a href="#" class="btn btn-outline-danger btn-sm" onclick="del(event, this)" >
                      <i class="fas fa-trash-alt"></i>
                    </a>
                  </form>
                </td>
              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
              <td colspan="6" class="text-center">
                <?php echo e(__('No data found')); ?>

              </td>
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
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH H:\backUp Payroll\LARSPS\employee-management-system\resources\views/admin/roles/index.blade.php ENDPATH**/ ?>