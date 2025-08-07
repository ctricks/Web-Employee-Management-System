<?php $__env->startSection('title'); ?>
    <?php echo e(__('Manage attendance')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('header'); ?>
  <div class="d-flex align-items-center justify-content-between mb-4">
    <h1 class="h3"><?php echo e(__('Daily attendance')); ?></h1>
    
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<section class="row">
  <div class="col-12">
    <div class="card flex-fill">
      <div class="card-header">              
        <h5 class="card-title mb-0"><?php echo e(__('Attendace of the Month August')); ?></h5>
      </div>
      <div class="table-responsive">
        <table class="table table-hover my-0 table-bordered">
       
          <thead>
            <tr>
  
                <th scope="col" width="10%">Employee Name</th>
                
                <th scope="col">Employee Position</th>
                <th scope="col">Employee ID</th>
                <?php
                    $today = today();
                    $dates = [];
                    
                    for ($i = 1; $i < $today->daysInMonth + 1; ++$i) {
                        // $dates[] = \Carbon\Carbon::createFromDate($today->year, $today->month, $i)->format('Y-m-d');
                        $dates[] = $i;
                    }
                    
                ?>
                <?php $__currentLoopData = $dates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <th scope="col">
                        <?php echo e($date); ?>

                    </th>
  
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                
  
            </tr>
        </thead>
  
        <tbody>
  
  
            <form action="<?php echo e(Auth::user()->role->slug === 'super-admin' ? route('check.store') : (Auth::user()->role->slug === 'administrator' ? route('admin.check.store') : route('moderator.check.store') )); ?>" method="post">
               
                <button type="submit" class="btn btn-success" style="display: flex; margin:10px">submit</button>
                <?php echo csrf_field(); ?>
                <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  
                    <input type="hidden" name="employee_id" value="<?php echo e($employee->id); ?>">
  
                    <tr>
                        <td class="py-0"><?php echo e($employee->firstname); ?> <?php echo e($employee->lastname); ?></td>
                        <td><?php echo e($employee->designation->title); ?></td>
                        <td><?php echo e($employee->id); ?></td>
  
  
  
  
  
  
                        <?php for($i = 1; $i < $today->daysInMonth + 1; ++$i): ?>
  
  
                            <?php
                                
                                $date_picker = \Carbon\Carbon::createFromDate($today->year, $today->month, $i)->format('Y-m-d');

                                $isFriday = \Carbon\Carbon::createFromDate($today->year, $today->month, $i)->isFriday();
                                
                                $check_attd = \App\Models\Attendance::query()
                                    ->where('employee_id', $employee->id)
                                    ->where('attendance_date', $date_picker)
                                    // ->where('status', $date_picker)
                                    ->first();
                                
                                $check_depart = \App\Models\Depart::query()
                                    ->where('employee_id', $employee->id)
                                    ->where('depart_date', $date_picker)
                                    // ->where('status', $date_picker)
                                    ->first();
                                
                            ?>
                            <td class="<?php if($isFriday): ?> bg-light <?php endif; ?>">
  
                                

                                

                                <div class="form-check form-check-inline">
                                    <input class="form-check-input checkbox" id="check_box_attd_<?php echo e($i); ?>"
                                        name="attd[<?php echo e($date_picker); ?>][<?php echo e($employee->id); ?>]" type="checkbox"
                                        <?php if(isset($check_attd)): ?> checked <?php endif; ?> >
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input checkbox" id="check_box_depart_<?php echo e($i); ?>"
                                        name="depart[<?php echo e($date_picker); ?>][<?php echo e($employee->id); ?>]" type="checkbox"
                                        <?php if(isset($check_depart)): ?> checked <?php endif; ?> >
                                </div>
  
                            </td>
  
                        <?php endfor; ?>
                        
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  
            </form>
  
  
        </tbody>
  
        </table>
      </div>
      
    </div>
  </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>


<script>
document.addEventListener("DOMContentLoaded", function() {
    // const checkbox = document.getElementById("statusCheckbox");
    const checkbox = document.querySelector(".checkbox");
    checkbox.addEventListener("change", function() {
        if (checkbox.checked) {
            checkbox.value = "1"; // Checked, value is 1
        } else {
            checkbox.value = "0"; // Unchecked, value is 0
        }
    });
});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH H:\backUp Payroll\LARSPS\employee-management-system\resources\views/admin/attendance/index.blade.php ENDPATH**/ ?>