<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Daftar Formulir BSI</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            color: #1F2A25;
            font-family: Helvetica, Arial, sans-serif;
            font-size: 9pt;
            line-height: 1.3;
        }
        @page { size: A4 portrait; margin: 12.7mm 12.7mm 17mm; }

        table.report { width: 523pt; table-layout: fixed; border-collapse: collapse; }
        .report thead { display: table-header-group; }
        .report .page-heading td { padding: 0; }
        .brand-header { width: 100%; border-collapse: collapse; }
        .brand-header td { vertical-align: middle; }
        .brand-header tr:first-child td { height: 20mm; }
        .brand-header .logo-cell { width: 25mm; padding-right: 4mm !important; }
        .logo { display: block; width: auto; height: 20mm; max-width: 25mm; }
        .brand-header .brand-copy { border-left: .7pt solid #D5DED9; padding-left: 4mm !important; }
        .brand-header .brand-name { color: #00693E; font-size: 12pt; font-weight: 700; }
        .brand-header .brand-subtitle { margin-top: 2pt; color: #6B7772; font-size: 8.5pt; }
        .brand-header .report-id { width: 27%; color: #6B7772; font-size: 8pt; text-align: right; vertical-align: top !important; padding-top: 3mm !important; }
        .brand-header .report-id strong { display: block; margin-top: 2pt; color: #1F2A25; font-size: 9.5pt; }
        .brand-header .brand-rules td { height: auto !important; padding: 0 !important; }
        .green-rule { border-top: 2.2pt solid #00693E; }
        .gold-rule { margin-top: 4pt; border-top: .8pt solid #C9962B; }
        .brand-header .document-title td { padding: 8pt 0 0 !important; color: #00693E; font-size: 15pt; font-weight: 700; text-align: center; }
        .brand-header .document-subtitle td { padding: 1pt 0 10pt !important; color: #6B7772; font-size: 9pt; text-align: center; }
        .report .section-title td { padding: 0 0 4pt !important; color: #00693E; font-size: 10pt; font-weight: 700; text-align: left; }

        .report th {
            padding: 8pt 4pt;
            background: #00693E;
            color: #fff;
            font-size: 8pt;
            font-weight: 700;
            text-align: left;
            text-transform: uppercase;
            vertical-align: middle;
        }
        .report td {
            padding: 7pt 4pt;
            border-bottom: .5pt solid #D5DED9;
            font-size: 9pt;
            vertical-align: middle;
            overflow-wrap: break-word;
            word-wrap: break-word;
        }
        .report tbody tr { page-break-inside: avoid; }
        .report tbody tr:nth-child(even) td { background: #F7FAF8; }
        .col-number { width: 26pt; text-align: center !important; }
        .col-form { width: 90pt; }
        .col-customer { width: 112pt; }
        .col-product { width: 74pt; }
        .col-amount { width: 100pt; text-align: right !important; }
        .col-status { width: 58pt; text-align: center !important; }
        .col-date { width: 63pt; text-align: center !important; }
        .customer-name { font-size: 9pt; }
        .customer-nik { display: block; margin-top: 2pt; color: #6B7772; font-size: 7.5pt; }
        .status-value { color: #00693E; font-weight: 700; }
        .empty-row td { padding: 16pt 4pt; color: #6B7772; text-align: center; }

        .total-table { width: 523pt; margin-top: -0.5pt; border-collapse: collapse; table-layout: fixed; page-break-inside: avoid; }
        .total-table td { padding: 7pt 4pt; background: #EEF5F1; border-top: 1.2pt solid #00693E; font-size: 9pt; font-weight: 700; vertical-align: middle; }
        .total-label { width: 302pt; text-align: right; }
        .total-value { width: 100pt; text-align: right; }
        .total-rest { width: 121pt; }

        .final-block { width: 523pt; page-break-inside: avoid; }
        .closing { display: table; width: 523pt; margin-top: 15pt; page-break-inside: avoid; }
        .closing-note, .approval { display: table-cell; vertical-align: top; }
        .closing-note { width: 333pt; padding-right: 16pt; }
        .closing-title { color: #00693E; font-size: 10pt; font-weight: 700; margin-bottom: 4pt; }
        .closing-copy { color: #6B7772; font-size: 7.5pt; line-height: 1.45; }
        .approval { width: 190pt; color: #1F2A25; font-size: 9pt; text-align: center; }
        .signature-space { height: 50pt; }
    </style>
</head>
<body>
    <table class="report">
        <colgroup>
            <col class="col-number">
            <col class="col-form">
            <col class="col-customer">
            <col class="col-product">
            <col class="col-amount">
            <col class="col-status">
            <col class="col-date">
        </colgroup>
        <thead>
            <tr class="page-heading">
                <td colspan="7">
                    <table class="brand-header">
                        <tr>
                            <td class="logo-cell"><img class="logo" src="<?php echo e($logoDataUri); ?>" alt="Logo BSI"></td>
                            <td class="brand-copy">
                                <div class="brand-name">PT. Bank Syariah Indonesia, Tbk</div>
                                <div class="brand-subtitle">Sistem Pendataan Pembiayaan Griya</div>
                            </td>
                            <td class="report-id">No. Laporan<strong><?php echo e($noLaporan); ?></strong></td>
                        </tr>
                        <tr class="brand-rules">
                            <td colspan="3">
                                <div class="green-rule"></div>
                                <div class="gold-rule"></div>
                            </td>
                        </tr>
                        <tr class="document-title"><td colspan="3">LAPORAN REKAPITULASI FORMULIR PEMBIAYAAN NASABAH</td></tr>
                        <tr class="document-subtitle"><td colspan="3">Data formulir pembiayaan nasabah</td></tr>
                    </table>
                </td>
            </tr>
            <tr class="section-title"><td colspan="7">Rincian Formulir</td></tr>
            <tr>
                <th class="col-number">No.</th>
                <th class="col-form">No. Formulir</th>
                <th class="col-customer">Nasabah</th>
                <th class="col-product">Produk</th>
                <th class="col-amount">Nilai Pembiayaan</th>
                <th class="col-status">Status</th>
                <th class="col-date">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $pengajuans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $pengajuan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="col-number"><?php echo e($index + 1); ?></td>
                    <td class="col-form"><?php echo e($pengajuan->no_pengajuan ?: '-'); ?></td>
                    <td class="col-customer">
                        <span class="customer-name"><?php echo e($pengajuan->user?->name ?: ($pengajuan->nama_pemohon ?: '-')); ?></span>
                        <span class="customer-nik">NIK: <?php echo e($pengajuan->no_ktp_pemohon ?: '-'); ?></span>
                    </td>
                    <td class="col-product"><?php echo e($pengajuan->tujuan_pembiayaan ?: '-'); ?></td>
                    <td class="col-amount">Rp <?php echo e(number_format((float) ($pengajuan->nilai_pembiayaan ?? 0), 0, ',', '.')); ?></td>
                    <td class="col-status"><span class="status-value"><?php echo e($pengajuan->statusLabel()); ?></span></td>
                    <td class="col-date"><?php echo e(($pengajuan->submitted_at ?? $pengajuan->created_at)?->format('d/m/Y') ?? '-'); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr class="empty-row"><td colspan="7">Tidak ada data formulir</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="final-block">
        <table class="total-table">
            <tr>
                <td class="total-label" colspan="4">TOTAL (<?php echo e(number_format($pengajuans->count(), 0, ',', '.')); ?> formulir)</td>
                <td class="total-value">Rp <?php echo e(number_format((float) $pengajuans->sum('nilai_pembiayaan'), 0, ',', '.')); ?></td>
                <td class="total-rest" colspan="2"></td>
            </tr>
        </table>

        <div class="closing">
            <div class="closing-note">
                <div class="closing-title">Catatan</div>
                <div class="closing-copy">
                    Laporan ini memuat seluruh formulir pembiayaan sesuai filter periode yang dipilih.
                    Status formulir mengacu pada kondisi data saat laporan dicetak.
                </div>
            </div>
            <div class="approval">
                Disetujui oleh,
                <div class="signature-space"></div>
                (<strong>Branch Manager</strong>)
            </div>
        </div>
    </div>
</body>
</html>
<?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views/admin/pengajuan/pdf-daftar.blade.php ENDPATH**/ ?>