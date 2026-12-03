<?php
    $tipe = $field['tipe'] ?? 'text';
    $opsi = $field['opsi'] ?? [];
    $labelOpsi = $field['label_opsi'] ?? $opsi;
    $errorKey = "jawaban_data.{$i}.jawaban";
    $name = "jawaban_data[{$i}][jawaban]";
    $nilai = old($errorKey, $nilaiLama ?? '');
    $id = "jawaban-{$p->id}-{$i}";
    $lebar = in_array($tipe, ['textarea', 'checkbox', 'radio'], true) ? 'md:col-span-2' : '';
    $wajib = (bool) ($field['wajib'] ?? false);
?>

<div class="<?php echo e($lebar); ?>">
    <?php if($tipe === 'checkbox'): ?>
        <label for="<?php echo e($id); ?>" class="flex cursor-pointer items-start gap-2.5 rounded-lg border border-border-subtle bg-surface-muted/40 px-3.5 py-2.5 text-sm text-text-secondary">
            <input type="checkbox" id="<?php echo e($id); ?>" name="<?php echo e($name); ?>" value="1" <?php if($nilai): echo 'checked'; endif; ?> <?php if($wajib): echo 'required'; endif; ?>
                   class="mt-0.5 h-4 w-4 shrink-0 rounded border-border-subtle text-bsi-green-700 focus:ring-bsi-green-600">
            <span>
                <?php echo e($field['label']); ?>

                <?php if($wajib): ?>
                    <span class="text-xs font-semibold text-danger-text">(<?php echo e(__('permintaan.fieldWajib')); ?>)</span>
                <?php else: ?>
                    <span class="text-xs text-text-muted">(<?php echo e(__('permintaan.opsional')); ?>)</span>
                <?php endif; ?>
            </span>
        </label>
    <?php else: ?>
        <label for="<?php echo e($id); ?>" class="mb-1.5 block text-sm font-semibold text-text-secondary">
            <?php echo e($field['label']); ?>

            <?php if($wajib): ?>
                <span class="text-xs font-semibold text-danger-text">(<?php echo e(__('permintaan.fieldWajib')); ?>)</span>
            <?php else: ?>
                <span class="text-xs text-text-muted">(<?php echo e(__('permintaan.opsional')); ?>)</span>
            <?php endif; ?>
        </label>

        <?php if($tipe === 'textarea'): ?>
            <textarea id="<?php echo e($id); ?>" name="<?php echo e($name); ?>" rows="2" maxlength="2000" <?php if($wajib): echo 'required'; endif; ?>
                      class="form-input w-full <?php $__errorArgs = [$errorKey];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                      placeholder="<?php echo e(__('permintaan.jawabanFieldPlaceholder')); ?>"><?php echo e($nilai); ?></textarea>
        <?php elseif($tipe === 'select'): ?>
            <select id="<?php echo e($id); ?>" name="<?php echo e($name); ?>" <?php if($wajib): echo 'required'; endif; ?>
                    class="form-select w-full <?php $__errorArgs = [$errorKey];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <option value=""><?php echo e(__('form.select')); ?></option>
                <?php $__currentLoopData = $opsi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $oi => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($value); ?>" <?php if((string) $nilai === (string) $value): echo 'selected'; endif; ?>><?php echo e($labelOpsi[$oi] ?? $value); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        <?php elseif($tipe === 'radio'): ?>
            <div class="flex flex-wrap gap-x-4 gap-y-2 pt-0.5">
                <?php $__currentLoopData = $opsi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $oi => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label class="flex cursor-pointer items-center gap-2 text-sm text-text-secondary">
                        <input type="radio" name="<?php echo e($name); ?>" value="<?php echo e($value); ?>" <?php if((string) $nilai === (string) $value): echo 'checked'; endif; ?> <?php if($wajib): echo 'required'; endif; ?>
                               class="h-4 w-4 border-border-subtle text-bsi-green-700 focus:ring-bsi-green-600">
                        <?php echo e($labelOpsi[$oi] ?? $value); ?>

                    </label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php else: ?>
            <input type="<?php echo e(in_array($tipe, ['email', 'date', 'number'], true) ? $tipe : 'text'); ?>"
                   id="<?php echo e($id); ?>" name="<?php echo e($name); ?>" value="<?php echo e($nilai); ?>" maxlength="2000" <?php if($wajib): echo 'required'; endif; ?>
                   class="form-input w-full <?php $__errorArgs = [$errorKey];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                   placeholder="<?php echo e(__('permintaan.jawabanFieldPlaceholder')); ?>">
        <?php endif; ?>
    <?php endif; ?>

    <?php $__errorArgs = [$errorKey];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-danger-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>
<?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\nasabah\permintaan-formulir\_field.blade.php ENDPATH**/ ?>