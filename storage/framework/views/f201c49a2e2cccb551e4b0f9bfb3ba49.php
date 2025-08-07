<?php $__env->startSection('title'); ?>
  <?php echo e(__('Login')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('header'); ?>
  <div class="text-center mt-4">
    <h1 class="h2"><?php echo e(__('Welcome back')); ?></h1>
    <p class="lead">
      <?php echo e(__('Sign in to your account to continue')); ?>

    </p>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <?php if (isset($component)) { $__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth-session-status','data' => ['class' => 'mb-4','status' => session('status')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('auth-session-status'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'mb-4','status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(session('status'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5)): ?>
<?php $attributes = $__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5; ?>
<?php unset($__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5)): ?>
<?php $component = $__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5; ?>
<?php unset($__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5); ?>
<?php endif; ?>
  <section class="card">
    <div class="card-body">
      <div class="m-sm-4">
        <div class="text-center">
          <img src="<?php echo e(asset('img/avatars/dummy.png')); ?>" alt="Charles Hall" class="img-fluid rounded-circle" width="132" height="132" />
        </div>
        <form method="POST" action="<?php echo e(route('login')); ?>">
          <?php echo csrf_field(); ?>
          <div class="mb-3">
            <label class="form-label"><?php echo e(__('Email')); ?></label>
            <input class="form-control form-control-lg" type="email" name="email" placeholder="Enter your email" />
          </div>
          <div class="mb-3">
            <label class="form-label"><?php echo e(__('Password')); ?></label>
            <input class="form-control form-control-lg" type="password" name="password" placeholder="Enter your password" />
          </div>
          <div class="row g-3">
            <div class="col">
              <label class="form-check">
                <input class="form-check-input" type="checkbox" value="remember-me" name="remember-me" checked>
                <span class="form-check-label"><?php echo e(__('Remember me')); ?></span>
              </label>
            </div>
            <div class="col">
              <?php if(Route::has('password.request')): ?>
                <a href="<?php echo e(route('password.request')); ?>"><?php echo e(__('Forgot password?')); ?></a>
              <?php endif; ?>
            </div>
          </div>
          <div class="text-center mt-3">
            <button type="submit" class="btn btn-lg btn-primary"><?php echo e(__('Sign in')); ?></button>
          </div>
        </form>
      </div>
    </div>
  </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH H:\backUp Payroll\LARSPS\employee-management-system\resources\views/auth/login.blade.php ENDPATH**/ ?>