<?php $__env->startSection('title'); ?>
  <?php echo e(__('Attendance Report')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('header'); ?>
  <h1 class="h3 mb-3"><?php echo e(__('Attendance Report')); ?></h1>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <section class="row">
    <div class="col-12">
      <div class="card flex-fill">
        <div class="card-header">
          <h5 class="card-title mb-0"><?php echo e(__('Monthly Attendance Report of August')); ?></h5>
        </div>
        <div class="card-body">
          <div class="mb-4">
            
          </div>
          <div class="mt-5 table-responsive">
            <table class="table table-bordered table-striped data-table">
              <thead>
                <tr>
                  <th><?php echo e(__('Employee Name')); ?></th>
                  <th><?php echo e(__('Employee Position')); ?></th>
                  <th><?php echo e(__('Employee ID')); ?></th>
                  <?php 
                    $today = today();
                    $dates = [];
                    for ($i = 1; $i < $today->daysInMonth + 1; ++$i) {
                      // $dates[] = \Carbon\Carbon::createFromDate($today->year, $today->month, $i)->format('Y-m-d');
                      $dates[] = $i;
                    }
                  ?>

                  <?php $__currentLoopData = $dates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <th><?php echo e($date); ?></th>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  <th><?php echo e(__('Total Presents')); ?>t</th>
                  <th><?php echo e(__('Total Absents')); ?></th>
                </tr>
              </thead>
              <tbody>
                <?php
                  $totalPresents = []; $totalAbsents = [];
                ?>

                <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <input type="hidden" name="employee_id" value="<?php echo e($employee->id); ?>">
                    <tr>
                      <td><?php echo e($employee->firstname); ?> <?php echo e($employee->lastname); ?></td>
                      <td><?php echo e($employee->designation->title); ?></td>
                      <td><?php echo e($employee->id); ?></td>
                      <?php for($i = 1; $i < $today->daysInMonth + 1; ++$i): ?>
                        <?php
                          $date_picker = \Carbon\Carbon::createFromDate($today->year, $today->month, $i)->format('Y-m-d');
                          $check_attd = \App\Models\Attendance::query()
                                        ->where('employee_id', $employee->id)
                                        ->where('attendance_date', $date_picker)
                                        ->first();
                                
                          $check_depart = \App\Models\Depart::query()
                                        ->where('employee_id', $employee->id)
                                        ->where('depart_date', $date_picker)
                                        ->first();
                        ?>
                        <td>
                          <div class="form-check form-check-inline ">
                            
                              <?php if(isset($check_attd) && $check_attd->status==1): ?>
                                <i class="fa fa-check text-success present"></i>
                                <?php elseif(isset($check_attd) && $check_attd->status==NULL): ?>
                                <i class="far fa-circle text-secondary"></i>
                                <?php else: ?>
                                <i class="fas fa-times text-danger"></i>
                              <?php endif; ?>       
                            
                              
                            
                            
                          </div>
                          <div class="form-check form-check-inline">
                            <?php if(isset($check_depart)): ?>
                              <?php if($check_depart->status==1): ?>
                                <i class="fa fa-check text-success present"></i>
                              <?php else: ?>
                                <i class="fa fa-check text-danger"></i>
                              <?php endif; ?>    
                            <?php else: ?>
                              <i class="fas fa-times text-danger"></i>
                            <?php endif; ?>
                          </div>
                        </td>
                      <?php endfor; ?>
                      <td>
                        <?php echo e($present = App\Models\Attendance::where('employee_id', $employee->id)->where('status', 1)->count()); ?>

                        <?php if($present > 0): ?>
                          <?php
                            $totalPresents[$employee->id] = $present;
                          ?>
                        <?php endif; ?>
                      </td>
                      <td><?php echo e($absent = $today->daysInMonth - $present); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH H:\backUp Payroll\LARSPS\employee-management-system\resources\views/admin/attendance/report.blade.php ENDPATH**/ ?>