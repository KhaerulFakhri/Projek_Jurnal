<?php
    $noLaporan = 'BSI/BAST/' . now()->format('Ymd') . '/' . strtoupper(substr(md5($bastItems->pluck('id')->implode('-') . now()), 0, 4));
    $periode = '';
    if (!empty($filters['date_from']) || !empty($filters['date_to'])) {
        $periode = ($filters['date_from'] ?? 'Semua') . ' s/d ' . ($filters['date_to'] ?? 'Semua');
    }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Data BAST BSI Pendataan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Helvetica, Arial, sans-serif; font-size: 9.5px; color: #212529; line-height: 1.45; }
        @page { size: A4 landscape; margin: 16mm 14mm 20mm 14mm; }

        .page-footer { position: fixed; left: 14mm; right: 14mm; bottom: 7mm; font-size: 8px; color: #8a8f98; }
        .page-footer .rule { border-top: 1px solid #dfe3e8; margin-bottom: 4px; }
        .page-footer .wrap { display: table; width: 100%; }
        .page-footer .left { display: table-cell; text-align: left; }
        .page-footer .right { display: table-cell; text-align: right; }
        .num:before { content: counter(page); }
.tot:before { content: counter(pages); }

        .topbar { border-bottom: 3px solid #0d6e3a; padding-bottom: 10px; margin-bottom: 14px; }
        .topbar table { width: 100%; border-collapse: collapse; }
        .topbar .brand-cell { width: 30%; }
        .topbar .title-cell { width: 46%; text-align: center; vertical-align: middle; }
        .topbar .meta-cell { width: 24%; text-align: right; vertical-align: middle; }
.monogram { white-space: nowrap; }
.mono { display: inline-block; background: #0d6e3a; color: #fff; font-weight: 800; padding: 8px 14px; border-radius: 6px; font-size: 17px; letter-spacing: .5px; }
.brand-info { display: inline-block; vertical-align: middle; margin-left: 10px; }
.company { font-size: 13px; font-weight: 700; color: #0d6e3a; }
.companysub { font-size: 8.5px; color: #6c757d; }
        .doc-title { font-size: 20px; font-weight: 800; color: #0d6e3a; }
        .doc-sub { font-size: 10px; color: #495057; margin-top: 2px; }
        .doc-no { font-size: 8.5px; color: #6c757d; text-align: right; }
        .doc-no strong { color: #343a40; }

        .meta { width: 100%; border-collapse: collapse; margin-bottom: 14px; background: #f2f8fa; border: 1px solid #d8e8ec; border-radius: 4px; }
        .meta td { padding: 7px 10px; vertical-align: top; }
        .meta .lbl { font-size: 7.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; color: #0d6e3a; margin-bottom: 2px; }
        .meta .val { font-size: 9.5px; font-weight: 600; color: #212529; }
        .meta .sep { border-left: 1px solid #d8e8ec; }

        .card { border: 1px solid #e3e7eb; border-radius: 5px; margin-bottom: 14px; overflow: hidden; }
        .card .gutter { background: #0d6e3a; color: #fff; padding: 8px 12px; font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; }

        .summary { width: 100%; border-collapse: separate; border-spacing: 8px 0; margin: 8px 0 12px; }
        .summary td { width: 25%; text-align: center; padding: 10px 8px 12px; border: 1px solid #e3e7eb; border-radius: 5px; border-top: 3px solid #b8c4bd; }
        .summary td.teal  { border-top-color: #0d6e3a; } .summary td.teal  .val { color: #0d6e3a; }
        .summary td.green { border-top-color: #0d6e3a; } .summary td.green .val { color: #0d6e3a; }
        .summary td.amber { border-top-color: #d97706; } .summary td.amber .val { color: #d97706; }
        .summary td.red   { border-top-color: #dc3545; } .summary td.red   .val { color: #dc3545; }
        .summary .lbl { font-size: 7.5px; text-transform: uppercase; letter-spacing: .4px; color: #8a8f98; margin-bottom: 4px; }
        .summary .val { font-size: 15px; font-weight: 800; }

        table.data { width: 100%; border-collapse: collapse; }
        table.data thead { display: table-header-group; }
        table.data th { background: #0d6e3a; color: #fff; padding: 8px 8px; font-size: 8px; text-transform: uppercase; letter-spacing: .4px; text-align: left; }
        table.data th.bull { text-align: center; }
        table.data td { border-bottom: 1px solid #eef0f2; padding: 7px 8px; font-size: 9px; vertical-align: middle; }
        table.data tr { page-break-inside: avoid; }
        table.data tr:nth-child(even) td { background: #f8faf9; }
        table.data tr.total td { background: #eef6f1; font-weight: 700; border-top: 2px solid #0d6e3a; }
        .num-cell { text-align: right; }
        .ctr { text-align: center; }
        .nowrap { white-space: nowrap; }

        .badge { display: inline-block; padding: 2px 9px; border-radius: 9px; font-size: 8px; font-weight: 700; }
        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-danger  { background: #fee2e2; color: #991b1b; }
        .badge-warning { background: #fef3c7; color: #92400e; }

        .empty { padding: 24px; text-align: center; color: #9aa1aa; font-style: italic; }
        .fsmall { font-size: 8px; color: #6c757d; }
    </style>
</head>
<body>
    <div class="page-footer">
        <div class="rule"></div>
        <div class="wrap">
            <span class="left">PT. Bank Syariah Indonesia, Tbk &mdash; Sistem Pendataan Pembiayaan</span>
            <span class="right">Halaman <span class="num"></span> dari <span class="tot"></span></span>
        </div>
    </div>

    <div class="topbar">
        <table>
            <tr>
                <td class="brand-cell">
                    <div class="monogram">
                        <span class="mono">BSI</span>
                        <span class="brand-info">
                            <div class="company">PT. Bank Syariah Indonesia, Tbk</div>
                            <div class="companysub">Sistem Pendataan Pembiayaan Griya</div>
                        </span>
                    </div>
                </td>
                <td class="title-cell">
                    <div class="doc-title">LAPORAN DATA BAST</div>
                    <div class="doc-sub">Berita Acara Serah Terima Dokumen Nasabah</div>
                </td>
                <td class="meta-cell">
                    <div class="doc-no">No. Laporan: <strong><?php echo e($noLaporan); ?></strong></div>
                </td>
            </tr>
        </table>
    </div>

    <table class="meta">
        <tr>
            <td style="width:20%">
                <div class="lbl">Cabang / Unit</div>
                <div class="val"><?php echo e(auth()->user()?->branch ?? '-'); ?></div>
            </td>
            <td class="sep" style="width:25%">
                <div class="lbl">Periode Laporan</div>
                <div class="val"><?php echo e($periode ?: 'Semua Periode'); ?></div>
            </td>
            <td class="sep" style="width:22%">
                <div class="lbl">Tanggal Cetak</div>
                <div class="val"><?php echo e(now()->format('d F Y, H:i')); ?> WIB</div>
            </td>
            <td class="sep" style="width:19%">
                <div class="lbl">Dicetak Oleh</div>
                <div class="val"><?php echo e(auth()->user()?->name ?? '-'); ?></div>
            </td>
            <td class="sep" style="width:14%">
                <div class="lbl">Total Dokumen</div>
                <div class="val"><?php echo e($bastSummary['total_dokumen']); ?> dokumen</div>
            </td>
        </tr>
    </table>

    <table class="summary">
        <tr>
            <td class="teal">
                <div class="lbl">Total Dokumen</div>
                <div class="val"><?php echo e(number_format($bastSummary['total_dokumen'], 0, ',', '.')); ?></div>
            </td>
            <td class="green">
                <div class="lbl">Status Ada</div>
                <div class="val"><?php echo e(number_format($bastSummary['ada'], 0, ',', '.')); ?></div>
            </td>
            <td class="amber">
                <div class="lbl">Dalam Proses</div>
                <div class="val"><?php echo e(number_format($bastSummary['dalam_proses'], 0, ',', '.')); ?></div>
            </td>
            <td class="red">
                <div class="lbl">Tidak Ada</div>
                <div class="val"><?php echo e(number_format($bastSummary['tidak_ada'], 0, ',', '.')); ?></div>
            </td>
        </tr>
    </table>

    <div class="card">
        <div class="gutter">Rincian Dokumen BAST</div>
        <table class="data">
            <thead>
                <tr>
                    <th style="width:26px;">No</th>
                    <th style="width:150px;">Nama Nasabah</th>
                    <th style="width:115px;">No. Formulir</th>
                    <th>Nama Dokumen</th>
                    <th style="width:90px;">Status</th>
                    <th style="width:110px;">Tanggal Penerimaan</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $bastItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="ctr"><?php echo e($index + 1); ?></td>
                        <td><strong><?php echo e($item->nama_nasabah); ?></strong></td>
                        <td><?php echo e($item->pengajuan?->no_pengajuan ?? '-'); ?></td>
                        <td><?php echo e($item->nama_dokumen); ?></td>
                        <td class="ctr">
                            <?php
                                $badgeClass = match($item->status) {
                                    'Ada' => 'badge-success',
                                    'Tidak Ada' => 'badge-danger',
                                    default => 'badge-warning',
                                };
                                $statusLabel = match($item->status) {
                                    'Ada' => 'Ada',
                                    'Tidak Ada' => 'Tidak Ada',
                                    'Dalam Proses' => 'Dalam Proses',
                                    default => $item->status,
                                };
                            ?>
                            <span class="badge <?php echo e($badgeClass); ?>"><?php echo e($statusLabel); ?></span>
                        </td>
                        <td><?php echo e($item->tanggal_penerimaan?->format('d/m/Y') ?? '-'); ?></td>
                        <td><?php echo e($item->keterangan ?? '-'); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="7" class="empty">Tidak ada data BAST untuk ditampilkan</td></tr>
                <?php endif; ?>
            </tbody>
            <?php if($bastSummary['total_dokumen'] > 0): ?>
                <tfoot>
                    <tr class="total">
                        <td colspan="2">TOTAL DOKUMEN</td>
                        <td></td>
                        <td><?php echo e(number_format($bastSummary['ada'] + $bastSummary['dalam_proses'], 0, ',', '.')); ?> tersedia / diproses</td>
                        <td class="ctr"><?php echo e($bastSummary['tidak_ada']); ?> tidak ada</td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            <?php endif; ?>
        </table>
    </div>

    <p class="fsmall">* Laporan dicetak berdasarkan filter aktif (pencarian nama nasabah dan periode tanggal). Dokumen ini digenerate otomatis oleh Sistem Pendataan BSI.</p>

    <?php echo $__env->make('reports.pdf-approval', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</body>
</html><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\branch-manager\reports\pdf-bast.blade.php ENDPATH**/ ?>