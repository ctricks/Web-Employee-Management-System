<?php $__env->startSection('title'); ?>
    <?php echo e(__('Manage Schedule')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('header'); ?>
  <div class="d-flex align-items-center justify-content-between mb-4">
    <h1 class="h3"><?php echo e(__('Manage Schedule')); ?></h1>
    <a href="<?php echo e(Auth::user()->role->slug === 'super-admin' ? route('schedule.create') : (Auth::user()->role->slug === 'administrator' ? route('admin.schedule.create') : route('moderator.schedule.create') )); ?>" class="btn btn-primary">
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
        <h5 class="card-title mb-0"><?php echo e(__('Working Schedule')); ?></h5>
      </div>
        <table class="table table-hover my-0 data-table">
                  
            <thead>
                <tr>
                  <th scope="col" >SL</th>
                  <th scope="col">Title</th>
                  <th scope="col">Time In</th>
                  <th scope="col">Time Out</th>
                  <th scope="col" width="90">Action</th>
                </tr>
            </thead>
            <tbody>
               <?php $__currentLoopData = $schedules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $schedule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                  <td scope="row"> <?php echo e($loop->iteration); ?> </td>
                  <td> <?php echo e($schedule->title); ?> </td>
                  <td> <?php echo e($schedule->time_in); ?> </td>
                  <td> <?php echo e($schedule->time_out); ?> </td>
                  

                  <td class="d-flex justify-contetn-start">
                    <a href="<?php echo e(Auth::user()->role->slug === 'super-admin' ? route('schedule.edit', $schedule->id) : (Auth::user()->role->slug === 'administrator' ? route('admin.schedule.edit', $schedule->id) : route('moderator.schedule.edit', $schedule->id) )); ?>" class="btn btn-outline-success btn-sm mx-2">
                      <i class="fas fa-edit"></i>
                    </a>
                    <form action="<?php echo e(Auth::user()->role->slug === 'super-admin' ? route('schedule.destroy', $schedule->id) : (Auth::user()->role->slug === 'administrator' ? route('admin.schedule.destroy', $schedule->id) : route('moderator.schedule.destroy', $schedule->id) )); ?>" method="post">
                      <?php echo csrf_field(); ?>
                      <?php echo method_field('delete'); ?>
                      <button type="submit" class="btn btn-outline-danger btn-sm" onclick="del(event, this)">
                        <i class="fas fa-trash-alt"></i>
                      </button>
                    </form>
                  </td>
                </tr>
               <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
  </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
  function deleteUser(e, t) {
    e.preventDefault();
    let c = confirm("Are you sure?");
    if (!c) return;
    t.closest('form').submit();
  }
</script>  
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH H:\backUp Payroll\LARSPS\employee-management-system\resources\views/admin/schedule/index.blade.php ENDPATH**/ ?>