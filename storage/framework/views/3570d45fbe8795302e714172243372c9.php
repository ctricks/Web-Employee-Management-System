<?php $__env->startSection('title'); ?>
  <?php echo e(__('Manage payroll')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('header'); ?>
  <div class="d-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-3">Payroll</h1>
    
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <section class="row">
    <div class="col-12">
      <div class="card flex-fill">
        <div class="card-header">              
          <h5 class="card-title mb-0"><?php echo e(__('Payroll of the month August')); ?></h5>
        </div>
        <div class="table-responsive">
          <table class="table table-hover my-0 table-bordered table-sm">
            <thead>
              <tr>
                <th scope="col" width="200px"><?php echo e(__('Employee Name')); ?></th>
                <th scope="col"><?php echo e(__('Designation')); ?></th>
                <th scope="col"><?php echo e(__('Basic Salary')); ?></th>
                <th scope="col"><?php echo e(__('House Rent')); ?></th>
                <th scope="col"><?php echo e(__('Medical')); ?></th>
                <th scope="col"><?php echo e(__('Transport')); ?></th>
                <th scope="col"><?php echo e(__('Phone Bill')); ?></th>
                <th scope="col"><?php echo e(__('Internet')); ?></th>
                <th scope="col"><?php echo e(__('Special')); ?></th>
                <th scope="col"><?php echo e(__('Bonus')); ?></th>
                <th scope="col"><?php echo e(__('Present')); ?></th>
                <th scope="col"><?php echo e(__('Absent')); ?></th>
                <th scope="col"><?php echo e(__('Gross Salary')); ?></th>
                
                <th scope="col"><?php echo e(__('Provident Fund')); ?></th>
                <th scope="col"><?php echo e(__('Advanced')); ?></th>
                <th scope="col"><?php echo e(__('Tax')); ?></th>
                <th scope="col"><?php echo e(__('Life insurance')); ?> </th>
                <th scope="col"><?php echo e(__('Health insurance')); ?></th>
                <th scope="col"><?php echo e(__('Deduction')); ?></th>
                <th scope="col"><?php echo e(__('Net Salary')); ?></th>
              </tr>
            </thead>
      
            <tbody>    
              <form action="<?php echo e(Auth::user()->role->slug === 'super-admin' ? route('calculate.payroll') : (Auth::user()->role->slug === 'administrator' ? route('admin.calculate.payroll') : route('manager.calculate.payroll') )); ?>" method="post">   
                <button type="submit" class="btn btn-success" style="display: flex; margin:10px">submit</button>
                <?php echo csrf_field(); ?>
                <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <input type="hidden" name="employee_id" value="<?php echo e($employee->id); ?>">
                  <?php
                    $year = date('Y');
                    $month = date('m');
                  ?>
                  <tr class="employee">
                    <td width="200px" class="py-0" >
                      <span style="width: 200px;"><?php echo e($employee->firstname); ?> <?php echo e($employee->lastname); ?></span>
                    </td>
                    <td><?php echo e($employee->designation->title); ?></td>  
                    <td width="">
                      <input type="number" name="payroll[<?php echo e($employee->id); ?>][basic]" class="form-control basic" id="" value="<?php echo e(isset($employee->salary->basic) ? $employee->salary->basic : 0); ?>" style="width: 100px" >
                    </td>
                    <td width="">
                      <input type="number" name="payroll[<?php echo e($employee->id); ?>][house_rent]" class="form-control rent"  id="" value="<?php echo e(isset($employee->salary->house_rent) ? $employee->salary->house_rent : 0); ?>" style="width: 100px" >
                    </td>
                    <td width="">
                      <input type="number" name="payroll[<?php echo e($employee->id); ?>][medical]" class="form-control medical" id="" value="<?php echo e(isset($employee->salary->medical) ? $employee->salary->medical : 0); ?>" style="width: 100px" >
                    </td>
                    <td width="">
                      <input type="number" name="payroll[<?php echo e($employee->id); ?>][transport]" class="form-control transport" id="" value="<?php echo e(isset($employee->salary->transport) ? $employee->salary->transport : 0); ?>" style="width: 100px" >
                    </td>  
                    <td width="">
                      <input type="number" name="payroll[<?php echo e($employee->id); ?>][phone_bill]" class="form-control mobile" id="" value="<?php echo e(isset($employee->salary->phone_bill) ? $employee->salary->phone_bill : 0); ?>" style="width: 100px" >
                    </td>  
                    <td width="">
                      <input type="number" name="payroll[<?php echo e($employee->id); ?>][internet_bill]" class="form-control internet" id="" value="<?php echo e(isset($employee->salary->internet_bill) ? $employee->salary->internet_bill : 0); ?>" style="width: 100px" >
                    </td>  
                    <td width="">
                      <input type="number" name="payroll[<?php echo e($employee->id); ?>][special]" class="form-control special" id="" value="<?php echo e(isset($employee->salary->special) ? $employee->salary->special : 0); ?>" style="width: 100px" >
                    </td>
                    <td width="">
                        <input type="number" name="payroll[<?php echo e($employee->id); ?>][bonus]" class="form-control bonus" id="" value="<?php echo e(isset($employee->salary->bonus) ? $employee->salary->bonus : 0); ?>" style="width: 100px" >
                    </td>
                    <td width="">
                      <?php
                        $present = App\Models\Attendance::where('employee_id', $employee->id)->where('status', 1)->count()
                      ?>
                      <input type="number" name="payroll[<?php echo e($employee->id); ?>][days_present]" class="form-control present" id="" value="<?php echo e(isset($present) ? $present : 0); ?>" readonly style="width: 100px" >
                    </td>
                    <td width="">
                      <?php
                        $today = today();
                        $absent = $today->daysInMonth - $present
                      ?>
                      <input type="number" name="payroll[<?php echo e($employee->id); ?>][days_absent]" class="form-control absent" id="" value="<?php echo e(isset($absent) ? $absent : 0); ?>" readonly style="width: 100px" >
                    </td>
                    <td width="">
                      <input type="number" name="payroll[<?php echo e($employee->id); ?>][gross_salary]" class="form-control gross" id="" value="" readonly style="width: 100px">
                    </td>  
                    
                    <td width="">
                        <input type="number" name="payroll[<?php echo e($employee->id); ?>][provident_fund]" class="form-control pf" id="" value="<?php echo e(isset($employee->salary->provident_fund) ? $employee->salary->provident_fund : 0); ?>" style="width: 100px">
                    </td>
                    <td width="">
                      <input type="number" name="payroll[<?php echo e($employee->id); ?>][advanced]" class="form-control advance" id="" value="0" style="width: 100px" >
                    </td>
                    <td width="">
                      <input type="number" name="payroll[<?php echo e($employee->id); ?>][income_tax]" class="form-control tax" id="" value="<?php echo e(isset($employee->salary->income_tax) ? $employee->salary->income_tax : 0); ?>" style="width: 100px" >
                    </td>
                    <td width="">
                      <input type="number" name="payroll[<?php echo e($employee->id); ?>][life_insurance]" class="form-control life" id="lifeInsurance" value="<?php echo e(isset($employee->salary->life_insurance) ? $employee->salary->life_insurance : 0); ?>" style="width: 100px" >
                    </td> 
                    <td width="">
                      <input type="number" name="payroll[<?php echo e($employee->id); ?>][health_insurance]" class="form-control health" id="healthInsrance" value="<?php echo e(isset($employee->salary->health_insurance) ? $employee->salary->health_insurance : 0); ?>" style="width: 100px">
                    </td> 
                    <td width="">
                      <input type="number" name="payroll[<?php echo e($employee->id); ?>][deduction]" class="form-control deduct" id="" readonly style="width: 100px" >
                    </td>
                    <td width="200px">
                      <input type="number" name="payroll[<?php echo e($employee->id); ?>][net_salary]" class="form-control net" id="" readonly style="width: 100px" >
                    </td>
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
  $(document).ready(function() {
      $(".employee").each(function() {
          var $employee = $(this);
          var basic = parseFloat($employee.find(".basic").val());
          var rent = parseFloat($employee.find(".rent").val());
          var medical = parseFloat($employee.find(".medical").val());
          var transport = parseFloat($employee.find(".transport").val());
          var mobile = parseFloat($employee.find(".mobile").val());
          var internet = parseFloat($employee.find(".internet").val());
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

          var grossSalary = basic + rent + medical + transport + mobile + internet + special + bonus;
          var deductSalary = pf + advance + tax + life + health;
          var netSalary = grossSalary - deductSalary;
          
          $employee.find(".gross").val(grossSalary.toFixed(2));
          $employee.find(".deduct").val(deductSalary.toFixed(2));
          $employee.find(".net").val(netSalary.toFixed(2));

      });
  });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH H:\backUp Payroll\LARSPS\employee-management-system\resources\views/admin/payroll/index.blade.php ENDPATH**/ ?>