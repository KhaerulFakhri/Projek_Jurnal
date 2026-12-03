<?php $__env->startSection('title', __('register.title')); ?>
<?php $__env->startSection('subtitle', __('register.subtitle')); ?>

<?php $__env->startSection('content'); ?>
<form method="POST" action="<?php echo e(route('register')); ?>" class="space-y-4">
    <?php echo csrf_field(); ?>
    <div>
        <label class="form-label"><?php echo e(__('register.fullName')); ?></label>
        <div class="relative">
            <i class="bi bi-person pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-neutral-400"></i>
            <input type="text" name="name" value="<?php echo e(old('name')); ?>" class="form-input pl-10 <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required autofocus>
        </div>
        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <p class="mt-1 text-sm text-red-500 dark:text-red-400"><?php echo e($message); ?></p>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div>
        <label class="form-label"><?php echo e(__('register.nik')); ?></label>
        <div class="relative">
            <i class="bi bi-credit-card-2-front pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-neutral-400"></i>
            <input type="text" name="nik" value="<?php echo e(old('nik')); ?>" maxlength="16" inputmode="numeric" class="form-input pl-10 <?php $__errorArgs = ['nik'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
        </div>
        <?php $__errorArgs = ['nik'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <p class="mt-1 text-sm text-red-500 dark:text-red-400"><?php echo e($message); ?></p>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div>
        <label class="form-label"><?php echo e(__('register.phone')); ?></label>
        <div class="relative">
            <i class="bi bi-telephone pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-neutral-400"></i>
            <input type="text" name="no_hp" value="<?php echo e(old('no_hp')); ?>" class="form-input pl-10 <?php $__errorArgs = ['no_hp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
        </div>
        <?php $__errorArgs = ['no_hp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <p class="mt-1 text-sm text-red-500 dark:text-red-400"><?php echo e($message); ?></p>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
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
unset($__errorArgs, $__bag); ?>" required>
        </div>
        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <p class="mt-1 text-sm text-red-500 dark:text-red-400"><?php echo e($message); ?></p>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div>
        <label class="form-label"><?php echo e(__('auth.password')); ?></label>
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
        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <p class="mt-1 text-sm text-red-500 dark:text-red-400"><?php echo e($message); ?></p>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        <p class="mt-1 text-xs text-neutral-400"><?php echo e(__('auth.newPasswordHint')); ?></p>
    </div>
    <div>
        <label class="form-label"><?php echo e(__('register.confirmPassword')); ?></label>
        <div class="relative mt-1.5">
            <i class="bi bi-shield-lock pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-neutral-400"></i>
            <input id="password-confirm" type="password" name="password_confirmation" class="form-input pl-10 pr-11 <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
            <button type="button" onclick="bsiTogglePassword(this, 'password-confirm')" aria-label="Tampilkan kata sandi" class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded p-1.5 text-neutral-400 transition hover:text-neutral-600">
                <i class="bi bi-eye text-lg"></i>
            </button>
        </div>
    </div>
    <button type="submit" class="btn-primary group w-full">
        <i class="bi bi-person-plus transition group-hover:translate-x-0.5"></i> <?php echo e(__('register.submit')); ?>

    </button>
    <p class="text-center text-sm text-neutral-500 dark:text-white/35">
        <?php echo e(__('register.haveAccount')); ?>

        <a href="<?php echo e(route('login')); ?>" class="font-semibold text-bsi-green-700 hover:underline dark:text-bsi-green-400"><?php echo e(__('auth.login')); ?></a>
    </p>
</form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views/auth/register.blade.php ENDPATH**/ ?>