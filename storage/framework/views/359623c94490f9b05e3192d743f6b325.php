<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title><?php echo e($judul); ?> - BSI</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; color: #1f2a25; font-family: "DejaVu Sans", sans-serif; font-size: 8pt; line-height: 1.35; }
        @page { size: A4 portrait; margin: 13mm 13mm 17mm; }

        .brand-header { width: 100%; border-collapse: collapse; margin-bottom: 11pt; }
        .brand-header td { vertical-align: middle; }
        .logo-cell { width: 22mm; padding-right: 4mm; }
        .logo { display: block; width: auto; height: 16mm; max-width: 22mm; }
        .brand-copy { border-left: .7pt solid #d5ded9; padding-left: 4mm; }
        .brand-name { color: #00693e; font-size: 11pt; font-weight: 700; }
        .brand-subtitle { margin-top: 2pt; color: #6b7772; font-size: 7pt; }
        .report-id { width: 28%; color: #6b7772; font-size: 6.5pt; text-align: right; vertical-align: top !important; padding-top: 2mm; }
        .report-id strong { display: block; margin-top: 2pt; color: #1f2a25; font-size: 7pt; }
        .rule-row td { padding: 0; }
        .green-rule { border-top: 2pt solid #00693e; }
        .gold-rule { margin-top: 2pt; border-top: .7pt solid #c9962b; }
        .document-title td { padding: 8pt 0 1pt; color: #00693e; font-size: 15pt; font-weight: 800; text-align: center; text-transform: uppercase; }
        .document-subtitle td { padding: 0 0 8pt; color: #6b7772; font-size: 7.5pt; text-align: center; }

        .section-title { margin: 0 0 5pt; padding: 5pt 7pt; border-left: 3pt solid #006b3f; background: #f0f7f3; color: #006b3f; font-size: 8pt; font-weight: 800; text-transform: uppercase; letter-spacing: .3pt; }
        table.data { width: 100%; border-collapse: collapse; table-layout: fixed; }
        .data thead { display: table-header-group; }
        .data th { padding: 5pt 4pt; border: .5pt solid #005a35; background: #006b3f; color: #fff; font-size: 6.5pt; font-weight: 700; text-align: left; text-transform: uppercase; }
        .data td { padding: 4pt; border: .5pt solid #d5ded9; font-size: 6.7pt; vertical-align: top; overflow-wrap: anywhere; word-wrap: break-word; }
        .data tbody tr { page-break-inside: avoid; }
        .data tbody tr:nth-child(even) td { background: #f7faf8; }
        .data .center { text-align: center; }
        .data .right { text-align: right; }
        .empty { padding: 18pt !important; color: #6b7772; font-style: italic; text-align: center; }
    </style>
</head>
<body>
    <table class="brand-header">
        <tr>
            <td class="logo-cell"><img class="logo" src="<?php echo e($logoDataUri); ?>" alt="Logo BSI"></td>
            <td class="brand-copy">
                <div class="brand-name">PT. Bank Syariah Indonesia, Tbk</div>
                <div class="brand-subtitle">Sistem Pendataan Pembiayaan Griya</div>
            </td>
            <td class="report-id">No. Laporan<strong><?php echo e($noLaporan); ?></strong></td>
        </tr>
        <tr class="rule-row">
            <td colspan="3"><div class="green-rule"></div><div class="gold-rule"></div></td>
        </tr>
        <tr class="document-title"><td colspan="3"><?php echo e($judul); ?></td></tr>
        <tr class="document-subtitle"><td colspan="3"><?php echo e($deskripsi); ?></td></tr>
    </table>

    <div class="section-title">Rincian <?php echo e($judul); ?></div>
    <table class="data">
        <thead>
            <tr>
                <?php $__currentLoopData = $columns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $column): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <th class="<?php echo e($column['align'] ?? ''); ?>"><?php echo e($column['label']); ?></th>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <?php $__currentLoopData = $columns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $column): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <td class="<?php echo e($column['align'] ?? ''); ?>"><?php echo e($row[$column['key']] ?? '-'); ?></td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td class="empty" colspan="<?php echo e(count($columns)); ?>">Tidak ada data yang sesuai dengan filter.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php echo $__env->make('reports.pdf-approval', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</body>
</html>
<?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views/admin/reports/pdf-daftar.blade.php ENDPATH**/ ?>