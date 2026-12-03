
<form method="POST" action="<?php echo e(route('nasabah.permintaan.jawab', $p)); ?>" class="space-y-5">
    <?php echo csrf_field(); ?>

    <?php if($p->punyaAngket()): ?>
        <?php $__errorArgs = ['jawaban_data'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-sm text-danger-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <?php
            $kelompok = [];
            $dataProfil = $p->user?->dataPribadiOtomatis() ?? [];
            foreach ($p->fieldDiminta() as $i => $field) {
                $nama = trim((string) ($field['grup'] ?? '')) ?: __('permintaan.otherData');
                $kelompok[$nama][] = ['i' => $i, 'field' => $field];
            }
        ?>

        <?php $__currentLoopData = $kelompok; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nama => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <fieldset class="rounded-xl border border-border-subtle">
                <legend class="ml-2 flex items-center gap-2 px-1 text-sm font-bold text-bsi-green-700">
                    <i class="bi bi-folder2-open" aria-hidden="true"></i> <?php echo e($nama); ?>

                </legend>
                <div class="grid gap-4 px-4 pt-2 pb-4 md:grid-cols-2">
                    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php echo $__env->make('nasabah.permintaan-formulir._field', [
                            'field' => $item['field'],
                            'i' => $item['i'],
                            'p' => $p,
                            'nilaiLama' => trim((string) data_get($p->jawaban_data, $item['i'].'.jawaban', '')) !== ''
                                ? data_get($p->jawaban_data, $item['i'].'.jawaban')
                                : ($dataProfil[$item['field']['key']] ?? ''),
                        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </fieldset>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <div>
            <label for="catatan-nasabah-<?php echo e($p->id); ?>" class="mb-1.5 block text-sm font-semibold text-text-secondary"><?php echo e(__('permintaan.catatanTambahan')); ?></label>
            <textarea id="catatan-nasabah-<?php echo e($p->id); ?>" name="jawaban_nasabah" rows="2" maxlength="2000"
                      class="form-input w-full"
                      placeholder="<?php echo e(__('permintaan.catatanTambahanPlaceholder')); ?>"><?php echo e(old('jawaban_nasabah', $p->jawaban_nasabah)); ?></textarea>
        </div>
    <?php else: ?>
        <textarea name="jawaban_nasabah" rows="4" maxlength="2000"
                  class="form-input w-full <?php $__errorArgs = ['jawaban_nasabah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                  placeholder="<?php echo e(__('permintaan.jawabPlaceholder')); ?>"><?php echo e(old('jawaban_nasabah', $p->jawaban_nasabah)); ?></textarea>
        <?php $__errorArgs = ['jawaban_nasabah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-danger-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    <?php endif; ?>

    <div class="flex flex-wrap items-center gap-2 border-t border-border-subtle pt-4">
        <button name="aksi" value="kirim" class="btn-primary"><i class="bi bi-send"></i> <?php echo e(__('permintaan.kirimJawaban')); ?></button>
        <button name="aksi" value="simpan" class="btn-outline" formnovalidate><i class="bi bi-save"></i> <?php echo e(__('permintaan.simpanDraf')); ?></button>
        <span class="text-xs text-text-muted"><?php echo e(__('permintaan.simpanNantiHint')); ?></span>
    </div>
</form>
<?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views/nasabah/permintaan-formulir/_jawab.blade.php ENDPATH**/ ?>