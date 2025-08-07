<?php $__env->startSection('title'); ?>
    <?php echo e(__('Add New Employee')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('header'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <section class="row">
    <div class="col-12">
      <form method="POST" action="<?php echo e(Auth::user()->role->slug === 'super-admin' ? route('employee.store') : (Auth::user()->role->slug === 'administrator' ? route('admin.employee.store') : route('hr.employee.store') )); ?>">
        <?php echo csrf_field(); ?>
        <div class="row g-3">
          <div class="col-6">
            <div class="card flex-fill">
              <div class="card-header">
                <h5 class="card-title mb-0"><?php echo e(('Personal')); ?></h5>
              </div>
              <div class="card-body">
                <div class="row g-3">
                  <div class="col-6">
                    <label for="firstname"><?php echo e(__('First Name')); ?></label>
                    <input type="text" name="firstname" id="firstname" class="form-control" placeholder="John" />
                  </div>
                  <div class="col-6">
                    <label for="lastname"><?php echo e(__('Last Name')); ?></label>
                    <input type="text" name="lastname" id="lastname" class="form-control" placeholder="Doe" required />
                  </div>
                  <div class="col-12">
                    <label for="email"><?php echo e(__('Email Address')); ?></label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="john@example.com" required>
                  </div>
                  <div class="col-6">
                    <label for="phone"><?php echo e(__('Cell Phone')); ?></label>
                    <input type="tel" name="phone" class="form-control" id="phone" placeholder="<?php echo e(__('+88 (01X) XX-XXXXXX')); ?>" required oninput="formatPhoneNumber(this)" maxlength="19" />
                  </div>
                  <div class="col-6">
                    <label for="dob"><?php echo e(__('Date of Birth')); ?></label>
                    <input type="date" name="dob" class="form-control" id="dob" />
                  </div>
                  <div class="col-12">
                    <label for="address"><?php echo e(__('Address')); ?></label>
                    <textarea name="address" class="form-control" id="address" cols="30" rows="6" placeholder="Type address here"></textarea>
                  </div>
                  <div class="col-4">
                    <label for="gender"><?php echo e(__('Gender')); ?></label>
                    <select name="gender" class="form-control" id="gender">
                      <option value=""><?php echo e(__('-- Choose One --')); ?></option>
                      <option value="1"><?php echo e(__('Male')); ?></option>
                      <option value="2"><?php echo e(__('Female')); ?></option>
                      <option value="3"><?php echo e(__('Others')); ?></option>
                    </select>
                  </div>
                  <div class="col-4">
                    <label for="religion"><?php echo e(__('Religion')); ?></label>
                    <select name="religion" class="form-control" id="religion">
                      <option value=""><?php echo e(__('-- Choose One --')); ?></option>
                      <option value="1"><?php echo e(__('Islam')); ?></option>
                      <option value="2"><?php echo e(__('Christian')); ?></option>
                      <option value="3"><?php echo e(__('Hinduism')); ?></option>
                      <option value="4"><?php echo e(__('Buddhist')); ?></option>
                      <option value="5"><?php echo e(__('Others')); ?></option>
                    </select>
                  </div>
                  <div class="col-4">
                    <label for="marital"><?php echo e(__('Martial Status')); ?></label>
                    <select name="marital" class="form-control" id="marital">
                      <option value=""><?php echo e(__('-- Choose One --')); ?></option>
                      <option value="1"><?php echo e(__('Married')); ?></option>
                      <option value="2"><?php echo e(__('Unmarried')); ?></option>
                      <option value="3"><?php echo e(__('Divorced')); ?></option>
                      <option value="4"><?php echo e(__('Widowed')); ?></option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="card-footer">
                <div class="row">
                  <div class="col-6 d-grid">
                    <a href="<?php echo e(Auth::user()->role->slug === 'super-admin' ? route('employee.index') : (Auth::user()->role->slug === 'administrator' ? route('admin.employee.index') : route('hr.employee.index') )); ?>" class="btn btn-outline-secondary" >
                      <i class="align-middle me-1" data-feather="arrow-left"></i>
                      <span class="ps-1"><?php echo e(__('Discard')); ?></span>
                    </a>
                  </div>
                  <div class="col-6 d-grid">
                    <button type="submit" class="btn btn-outline-secondary" >
                      <i class="align-middle me-1" data-feather="plus"></i>
                      <span class="ps-1"><?php echo e(__('Create New')); ?></span>
                    </button>
                  </div>
                </div>
              </div>
            </div>
            <div class="card flex-fill">
              <div class="card-header">
                <h5 class="card-title mb-0"><?php echo e(__('Organizational')); ?></h5>
              </div>
              <div class="card-body">
                <div class="row g-3">
                  <div class="col-12">
                    <label for="department"><?php echo e(__('Department')); ?></label>
                    <select name="department_id" class="form-control" id="department">
                      <?php $__empty_1 = true; $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <option value="<?php echo e($department->id); ?>"><?php echo e($department->title); ?></option>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <option value=""><?php echo e(__('-- Choose One --')); ?></option>
                      <?php endif; ?>
                    </select>
                  </div>
                  <div class="col-12">
                    <label for="designation"><?php echo e(__('Designation')); ?></label>
                    <select name="designation_id" class="form-control" id="designation">
                      <?php $__empty_1 = true; $__currentLoopData = $designations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $designation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <option value="<?php echo e($designation->id); ?>"><?php echo e($designation->title); ?></option>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <option value=""><?php echo e(__('-- Choose One --')); ?></option>
                      <?php endif; ?>
                    </select>
                  </div>
                  <div class="col-6">
                    <label for="employeeId"><?php echo e(__('Employee ID')); ?></label>
                    <div class="input-group">
                      <button type="button" class="btn btn-secondary btn-sm" id="generate">
                        <i class="fas fa-arrows-rotate"></i>
                      </button>
                      <input type="text" name="unique_id" id="employeeId" class="form-control" />
                    </div>
                  </div>
                  <div class="col-6">
                    <label for="lastname"><?php echo e(__('Basic Salary')); ?></label>
                    <input type="number" name="basic" class="form-control" id="basic" step="0.01" required>
                  </div>
                  <div class="col-6">
                    <label for="schedule"><?php echo e(__('Working Schedule')); ?></label>
                    <select name="schedule_id" class="form-control" id="schedule">
                      <?php $__empty_1 = true; $__currentLoopData = $schedules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $schedule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <option value="<?php echo e($schedule->id); ?>"> <?php echo e($schedule->title); ?> </option>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                      <option value=""><?php echo e(__('--Choose Schedule--')); ?></option>
                      <?php endif; ?>
                    </select>
                  </div>
                  <div class="col-6">
                    <label for="status">Status</label>
                    <select name="status" class="form-control" id="status">
                      <option value=""><?php echo e(__('-- Choose One --')); ?></option>
                      <option value="1"><?php echo e(__('Currently Employed')); ?></option>
                      <option value="2"><?php echo e(__('Retired')); ?></option>
                      <option value="3"><?php echo e(__('Resigned')); ?></option>
                      <option value="4"><?php echo e(__('Terminated')); ?></option>
                      <option value="5"><?php echo e(__('On Leave')); ?></option>
                      <option value="6"><?php echo e(__('Contract Ended')); ?></option>
                      <option value="7"><?php echo e(__('Part-Time')); ?></option>
                      <option value="8"><?php echo e(__('Full-Time')); ?></option>
                      <option value="9"><?php echo e(__('Freelancer')); ?></option>
                      <option value="10"><?php echo e(__('Intern')); ?></option>
                      <option value="11"><?php echo e(__('Transferred')); ?></option>
                    </select>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- ... Previous content ... -->

          <div class="col-6">
            <div class="card flex-fill">
              <div class="card-header">
                <h5 class="card-title mb-0"><?php echo e(__('Allowance')); ?></h5>
              </div>
              <div class="card-body">
                <div class="row g-3">
                  <div class="col-6">
                    <label for="house_rent">House Rent</label>
                    <input type="number" name="house_rent" class="form-control" id="rent" step="0.01" value="0" readonly />
                  </div>
                  <div class="col-6">
                    <label for="medical">Medical</label>
                    <input type="number" name="medical" class="form-control" id="medical" step="0.01" value="" readonly />
                  </div>
                  <div class="col-6">
                    <label for="transport">Transport</label>
                    <input type="number" name="transport" class="form-control" id="transport" step="0.01" value="" readonly />
                  </div>
                  <div class="col-6">
                    <label for="special">Phone Bill</label>
                    <input type="number" name="phone_bill" class="form-control" id="special" step="0.01" value="0" />
                  </div>
                  <div class="col-6">
                    <label for="special">Internet Bill</label>
                    <input type="number" name="internet_bill" class="form-control" id="special" step="0.01" value="0" />
                  </div>
                  <div class="col-6">
                    <label for="special">Special</label>
                    <input type="number" name="special" class="form-control" id="special" step="0.01" value="" />
                  </div>
                </div>
                
              </div>
            </div>
            <div class="card flex-fill">
              <div class="card-header">
                <h5 class="card-title mb-0"><?php echo e(__('Deductions')); ?></h5>
              </div>
              <div class="card-body">
                <div class="row g-3">
                  <div class="col-6">
                    <label for="provident_fund"><?php echo e(__('Provident Fund')); ?></label>
                    <input type="number" name="provident_fund" class="form-control" id="providentFund" step="0.01" readonly />
                  </div>
                  <div class="col-6">
                    <label for="tax"><?php echo e(__('Income Tax')); ?></label>
                    <input type="number" name="income_tax" class="form-control" id="incomeTax" step="0.01" readonly />
                  </div>
                  <div class="col-6">
                    <label for="provident_fund"><?php echo e(__('Health Insurance')); ?></label>
                    <input type="number" name="health_insurance" class="form-control" id="healthInsrance" step="0.01" readonly />
                  </div>
                  <div class="col-6">
                    <label for="tax"><?php echo e(__('Life Insurance')); ?></label>
                    <input type="number" name="life_insurance" class="form-control" id="lifeInsurance" step="0.01" readonly />
                  </div>
                </div>
              </div>
            </div>
            <div class="card flex-fill">
              <div class="card-header">
                <h5 class="card-title mb-0"><?php echo e(__('Employee Photo')); ?></h5>
              </div>
              <div class="card-body">
                <div class="row g-3">
                  <div class="col-6">    
                    <label for="imageInput" class="d-flex flex-column align-items-center justify-content-center bg-light h-100" style="border: 3px solid lightgray; border-style: dashed;">
                      <div class="d-flex flex-column align-items-center justify-content-center py-1">
                        <h1 class="h1 mb-0"><i class="align-middle" data-feather="upload-cloud"></i></h1>
                        <h6 class="my-1 text-dark text-center"><strong><?php echo e(__('Click to upload')); ?></strong></h6>
                        <p class="mb-2 text-dark text-center" style="font-size: 0.75rem;">
                          <span><?php echo e(__('PNG, JPG or JPEG')); ?></span><br />
                          <span><?php echo e(__('(MAX. UPLOAD 2MB)')); ?></span><br/>
                          <span><?php echo e(__('(MIN. RES. 300X300)')); ?></span>
                        </p>
                      </div>
                      <input type="file" name="avatar" class="d-none" id="imageInput" accept="image/*;capture=camera" />
                    </label>
                  </div>
                  <div class="col-6">
                    <img id="dummy" src="https://via.placeholder.com/300x300" class="w-100" alt="" />
                  </div>
                </div>
              </div>
            </div>
          </div>
          
        </div>
      </form>
    </div>
  </section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
  <script>
    var imgInp = document.getElementById("imageInput");
    var dummy = document.getElementById("dummy");
    imgInp.onchange = evt => {
      const [file] = imgInp.files
      if (file) {
        dummy.src = URL.createObjectURL(file)
      }
    }
  </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH H:\backUp Payroll\LARSPS\employee-management-system\resources\views/admin/employee/create.blade.php ENDPATH**/ ?>