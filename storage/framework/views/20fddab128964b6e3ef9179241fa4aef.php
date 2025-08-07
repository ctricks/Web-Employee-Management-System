<?php $__env->startSection('title'); ?>
    <?php echo e(__('Edit user')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('header'); ?>
  <h1 class="h3 mb-3">Update Schedule</h1>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <section class="row">
    <div class="col-12 d-flex align-items-center justify-content-center">
      <div class="col-6">
        <form action="<?php echo e(Auth::user()->role->slug === 'super-admin' ? route('schedule.update', $schedul->id) : ( Auth::user()->role->slug === 'administrator' ? route('admin.schedule.update', $schedule->id) : route('moderator.schedule.update', $schedule->id) )); ?>" method="post">
          <?php echo csrf_field(); ?>
          <?php echo method_field('put'); ?>
          <div class="card flex-fill">
            <div class="card-header">
              <h5 class="card-title mb-0"><?php echo e(__('Update Schedule')); ?></h5>
            </div>
            <div class="card-body py-0">
              <div class="row g-3">
                <div class="col-12">
                  <input type="text" name="title" class="form-control" id="title" placeholder="<?php echo e(__('title')); ?>" value="<?php echo e($schedule->title); ?>" required />
                </div>
                <div class="col-12">
                    <input type="time" name="time_in" class="form-control" id="title" placeholder="<?php echo e(__('time_in')); ?>" value="<?php echo e($schedule->time_in); ?>" required />
                </div>
                <div class="col-12">
                    <input type="time" name="time_out" class="form-control" id="title" placeholder="<?php echo e(__('time_out')); ?>" value="<?php echo e($schedule->time_out); ?>" required />
                </div>
                  
              </div>
            </div>
            <div class="card-footer">
              <div class="row">
                <div class="col-6 d-grid">
                  <a href="<?php echo e(Auth::user()->role->slug === 'super-admin' ? route('schedule.index', $schedule->id) : (Auth::user()->role->slug === 'administrator' ? route('admin.schedule.index', $schedule->id) : route('moderator.schedule.index', $schedule->id) )); ?>" class="btn btn-outline-secondary" >
                    <i class="align-middle me-1" data-feather="arrow-left"></i>
                    <span class="ps-1"><?php echo e(__('Discard')); ?></span>
                  </a>
                </div>
                <div class="col-6 d-grid">
                  <button type="submit" class="btn btn-outline-secondary" >
                    <i class="align-middle me-1" data-feather="check"></i>
                    <span class="ps-1"><?php echo e(__('Update')); ?></span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
      
    </div>
  </section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
    
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH H:\backUp Payroll\LARSPS\employee-management-system\resources\views/admin/schedule/edit.blade.php ENDPATH**/ ?>