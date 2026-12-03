<?php $__env->startSection('title', __('menu.changePassword')); ?>

<?php $breadcrumbs = [['label' => __('menu.changePassword')]]; ?>

<?php $__env->startSection('content'); ?>
<div class="mx-auto max-w-lg">
    <div class="card reveal in-view overflow-hidden p-0">
        <div class="card-header border-0 bg-linear-to-r from-bsi-green-900 to-bsi-green-700 px-6 py-5 text-white">
            <div>
                <p class="text-lg font-bold"><?php echo e(__('menu.changePassword')); ?></p>
                <p class="text-sm text-white/70"><?php echo e(__('auth.changePasswordDesc')); ?></p>
            </div>
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white/15 ring-1 ring-white/25">
                <i class="bi bi-shield-lock text-xl"></i>
            </span>
        </div>

        <form method="POST" action="<?php echo e(route('password.change.update')); ?>" class="space-y-5 p-6">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>

            <div>
                <label class="form-label"><?php echo e(__('auth.currentPassword')); ?></label>
                <div class="relative">
                    <i class="bi bi-lock pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-text-faint"></i>
                    <input id="current_password" type="password" name="current_password" class="form-input pl-10 pr-11 <?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required autofocus>
                    <button type="button" onclick="bsiTogglePassword(this, 'current_password')" aria-label="Tampilkan kata sandi" class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded p-1.5 text-text-faint transition hover:text-text-secondary">
                        <i class="bi bi-eye text-lg"></i>
                    </button>
                </div>
            </div>

            <div>
                <label class="form-label"><?php echo e(__('auth.newPassword')); ?></label>
                <div class="relative">
                    <i class="bi bi-key pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-text-faint"></i>
                    <input id="password" type="password" name="password" class="form-input pl-10 pr-11 <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required minlength="8">
                    <button type="button" onclick="bsiTogglePassword(this, 'password')" aria-label="Tampilkan kata sandi" class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded p-1.5 text-text-faint transition hover:text-text-secondary">
                        <i class="bi bi-eye text-lg"></i>
                    </button>
                </div>
                <p class="form-hint"><?php echo e(__('auth.newPasswordHint')); ?></p>
            </div>

            <div>
                <label class="form-label"><?php echo e(__('auth.confirmNewPassword')); ?></label>
                <div class="relative">
                    <i class="bi bi-check2-circle pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-text-faint"></i>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-input pl-10 pr-11" required>
                    <button type="button" onclick="bsiTogglePassword(this, 'password_confirmation')" aria-label="Tampilkan kata sandi" class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded p-1.5 text-text-faint transition hover:text-text-secondary">
                        <i class="bi bi-eye text-lg"></i>
                    </button>
                </div>
            </div>

            <div class="flex items-center gap-3 rounded-xl bg-bsi-green-50 p-3.5 text-xs text-bsi-green-800 dark:bg-bsi-green-900/30 dark:text-bsi-green-200">
                <i class="bi bi-info-circle-fill shrink-0 text-base"></i>
                <span><?php echo e(__('auth.strongPassword')); ?></span>
            </div>

            <button type="submit" class="btn-primary group w-full">
                <i class="bi bi-check2-circle transition-transform group-hover:scale-110"></i> <?php echo e(__('auth.savePassword')); ?>

            </button>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views/auth/change-password.blade.php ENDPATH**/ ?>