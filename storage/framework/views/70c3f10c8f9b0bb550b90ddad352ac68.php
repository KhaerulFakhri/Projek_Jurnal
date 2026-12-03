<?php $__env->startSection('title', __('auth.login')); ?>
<?php $__env->startSection('subtitle', __('auth.loginSub')); ?>

<?php $__env->startSection('content'); ?>
<form method="POST" action="<?php echo e(route('login')); ?>" class="space-y-4">
    <?php echo csrf_field(); ?>
    <div>
        <label class="form-label"><?php echo e(__('auth.email')); ?></label>
        <div class="relative">
            <i class="bi bi-envelope pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-neutral-400"></i>
            <input type="email" name="email" value="<?php echo e(old('email')); ?>" class="form-input pl-10 <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required autofocus>
        </div>
    </div>
    <div>
        <div class="flex items-center justify-between">
            <label class="form-label mb-0"><?php echo e(__('auth.password')); ?></label>
        </div>
        <div class="relative mt-1.5">
            <i class="bi bi-shield-lock pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-neutral-400"></i>
            <input id="password" type="password" name="password" class="form-input pl-10 pr-11 <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
            <button type="button" onclick="bsiTogglePassword(this, 'password')" aria-label="Tampilkan kata sandi" class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded p-1.5 text-neutral-400 transition hover:text-neutral-600">
                <i class="bi bi-eye text-lg"></i>
            </button>
        </div>
    </div>
    <label class="flex items-center gap-2 text-sm text-neutral-600 dark:text-neutral-500">
        <input type="checkbox" name="remember" class="h-4 w-4 rounded border-neutral-300 dark:border-neutral-600 text-bsi-green-700 focus:ring-bsi-green-500/30">
        <?php echo e(__('auth.remember')); ?>

    </label>
    <button type="submit" class="btn-primary group w-full">
        <i class="bi bi-box-arrow-in-right transition group-hover:translate-x-0.5"></i> <?php echo e(__('auth.login')); ?>

    </button>
    <p class="text-center text-sm text-neutral-500 dark:text-white/35">
        <?php echo e(__('register.noAccount')); ?>

        <a href="<?php echo e(route('register')); ?>" class="font-semibold text-bsi-green-700 hover:underline dark:text-bsi-green-400"><?php echo e(__('register.title')); ?></a>
    </p>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views/auth/login.blade.php ENDPATH**/ ?>