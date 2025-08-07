<?php $__env->startSection('title'); ?>
  <?php echo e(__('Manage Designations')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('header'); ?>
  <div class="d-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-3">Manage Designations</h1>
    <a href="<?php echo e(Auth::user()->role->slug === 'super-admin' ? route('designation.create') : (Auth::user()->role->slug === 'administrator' ? route('admin.designation.create') : route('hr.designation.create') )); ?>" class="btn btn-primary">
      <i class="fas fa-plus"></i>
      <span class="ps-1"><?php echo e(__('Add New')); ?></span>
    </a>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<section class="row">
  <div class="col-12">
    <div class="card flex-fill">
      <table class="table data-table">
        <thead>
          <tr>
            <th scope="col">SL</th>
            <th scope="col">Designation Title</th>
            <th scope="col">Status</th>
            <th scope="col">Date Created</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php $__empty_1 = true; $__currentLoopData = $designations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $designation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
              <th scope="row"><?php echo e($loop->iteration); ?></th>
              <td><?php echo e($designation->title); ?></td>
              <td>
                <?php if($designation->status === 1): ?>
                  <span class="badge bg-success">Enable</span>
                <?php elseif($designation->status === 0): ?>
                  <span class="badge bg-danger">Disable</span>
                <?php else: ?>
                  <span class="badge bg-secondary">Pending</span>
                <?php endif; ?>
              </td>
              <td>
                <?php echo e($designation->created_at->diffforhumans()); ?>

              </td>
              <td class="d-flex justify-content-center ">
                <a href="<?php echo e(Auth::user()->role->slug === 'super-admin' ? route('designation.edit', $designation->id) : (Auth::user()->role->slug === 'administrator' ? route('admin.designation.edit', $designation->id) : route('hr.designation.edit', $designation->id) )); ?>" class="btn btn-outline-success btn-sm mx-2">
                  <i class="fas fa-edit"></i>
                </a>
                <form action="<?php echo e(Auth::user()->role->slug === 'super-admin' ? route('designation.destroy', $designation->id) : (Auth::user()->role->slug === 'administrator' ? route('admin.designation.destroy', $designation->id) : route('hr.designation.destroy', $designation->id) )); ?>" method="post">
                  <?php echo csrf_field(); ?>
                  <?php echo method_field('delete'); ?>
                  <button type="submit" class="btn btn-outline-danger btn-sm" onclick="del(event, this)">
                    <i class="fas fa-trash-alt"></i>
                  </button>
                </form>
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
              <td colspan="6" class="text-center"><?php echo e(__('No Data Found')); ?></td>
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

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH H:\backUp Payroll\LARSPS\employee-management-system\resources\views/admin/designation/index.blade.php ENDPATH**/ ?>