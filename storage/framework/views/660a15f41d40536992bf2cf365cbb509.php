<?php $__env->startSection('title'); ?>
  <?php echo e(__('Manage payroll')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('header'); ?>
  <div class="d-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-3">Payroll</h1>
    <a href="<?php echo e(route('payroll.report')); ?>" class="btn btn-secondary">
      <i class="fas fa-arrow-left"></i>
      <span class="ps-1"><?php echo e(__('Back')); ?></span>
    </a>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<section class="row">
  <div class="col-12">
    <div class="card flex-fill">
      <div class="card-header">              
        <h5 class="card-title mb-0"><?php echo e(__('Employees Daily Attendance')); ?></h5>
      </div>
      <div class="card-body">
        <form action="<?php echo e(route('generate.payroll')); ?>" method="POST">
          <?php echo csrf_field(); ?>
          <div class="row g-3">
            <div class="col-3">
              
              <select name="year" class="form-select" id="year">
                <option value=""><?php echo e(__('Choose Year')); ?></option>
                <option value="2023"><?php echo e(__('2023')); ?></option>
              </select>
            </div>
            <div class="col-3">
              
              <select name="month" class="form-select" id="month">
                <option value=""><?php echo e(__('Choose Month')); ?></option>
                <option value="1"><?php echo e(__('January')); ?></option>
                <option value="2"><?php echo e(__('February')); ?></option>
                <option value="3"><?php echo e(__('March')); ?></option>
                <option value="4"><?php echo e(__('April')); ?></option>
                <option value="5"><?php echo e(__('May')); ?></option>
                <option value="6"><?php echo e(__('June')); ?></option>
                <option value="7"><?php echo e(__('July')); ?></option>
                <option value="8"><?php echo e(__('August')); ?></option>
                <option value="9"><?php echo e(__('September')); ?></option>
                <option value="10"><?php echo e(__('October')); ?></option>
                <option value="11"><?php echo e(__('November')); ?></option>
                <option value="12"><?php echo e(__('December')); ?></option>
              </select>
            </div>
            <div class="col-6">
              <button type="submit" class="btn btn-primary"><?php echo e(__('Generate')); ?></button>
            </div>
          </div>
      </form>
      </div>
      <div class="table-responsive">
        <?php if(isset($selectedYear, $selectedMonth)): ?>
          <h2>Salary Sheet for <?php echo e($selectedMonth); ?>/<?php echo e($selectedYear); ?></h2>
          <table class="table table-hover my-0 table-bordered">
            <thead>
              <tr>
                <th scope="col" width="200px"><?php echo e(__('Employee Name')); ?></th>
                <th scope="col"><?php echo e(__('Employee Position')); ?></th>
                <th scope="col">Basic Salary</th>
                <th scope="col">House rent</th>
                <th scope="col">Medical Allowance</th>
                <th scope="col">Transport Allowance</th>
                <th scope="col">special Allowance</th>
                <th scope="col">Bonus</th>
                <th scope="col">Present</th>
                <th scope="col">Absent</th>
                <th scope="col">Gross Salary</th>
                
                <th scope="col">Provident Fund</th>
                <th scope="col">Advanced</th>
                <th scope="col">Tax</th>
                <th scope="col">Life insurance </th>
                <th scope="col">Health insurance</th>
                <th scope="col">Deduction</th>
                <th scope="col">Net Salary</th>
              </tr>
            </thead>
                <tbody>
                  <?php $__currentLoopData = $salaryData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <tr>
                      <td><?php echo e($data->employee->firstname); ?></td>
                      <td><?php echo e($data->basic); ?></td>
                      <td><?php echo e($data->house_rent); ?></td>
                      <td><?php echo e($data->medical); ?></td>
                      <!-- Add more fields as needed -->
                  </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
          </table>
        <?php endif; ?>
      </div>
      
    </div>
  </div>
    
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
  $(document).ready(function() {
      $(".employee").each(function() {
          var $employee = $(this);
          var basic = parseFloat($employee.find(".basic").val());
          var rent = parseFloat($employee.find(".rent").val());
          var medical = parseFloat($employee.find(".medical").val());
          var transport = parseFloat($employee.find(".transport").val());
          var special = parseFloat($employee.find(".special").val());
          var bonus = parseFloat($employee.find(".bonus").val());
          // var present = $employee.find(".present").val();
          
          // if (present == 25 ) {
          //   bonus.val() + 500;
          // }

          var pf = parseFloat($employee.find(".pf").val());
          var advance = parseFloat($employee.find(".advance").val());
          var tax = parseFloat($employee.find(".tax").val());
          var life = parseFloat($employee.find(".life").val());
          var health = parseFloat($employee.find(".health").val());
          var absent = $employee.find(".absent").val();

          // if (absent > 0) {
          //   (basic.val() / 30) * absent;
          // }

          var grossSalary = basic + rent + medical + transport + special + bonus;
          var deductSalary = pf + advance + tax + life + health;
          var netSalary = grossSalary - deductSalary;
          
          $employee.find(".gross").val(grossSalary.toFixed(2));
          $employee.find(".deduct").val(deductSalary.toFixed(2));
          $employee.find(".net").val(netSalary.toFixed(2));

      });
  });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH H:\backUp Payroll\LARSPS\employee-management-system\resources\views/admin/payroll/report.blade.php ENDPATH**/ ?>