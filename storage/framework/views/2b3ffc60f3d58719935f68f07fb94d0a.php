<?php
    $noBast = 'BSI/BAST/' . now()->format('Ymd') . '/' . strtoupper(substr(md5($sample->nama_nasabah . $sample->pengajuan_id . now()->format('Ymd')), 0, 4));
    $ada = $allBast->where('status', 'Ada')->count();
    $proses = $allBast->where('status', 'Dalam Proses')->count();
    $tidak = $allBast->where('status', 'Tidak Ada')->count();
    $dibuatOleh = auth()->user()?->name ?? '-';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>BAST <?php echo e($sample->nama_nasabah); ?> - <?php echo e($sample->pengajuan?->no_pengajuan ?? 'Tanpa Formulir'); ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Helvetica, Arial, sans-serif; font-size: 9pt; color: #1f2a26; line-height: 1.5; }
        @page { size: A4 portrait; margin: 16mm 14mm 20mm 14mm; }

        .pg { position: fixed; left: 14mm; right: 14mm; bottom: 6mm; font-size: 7.5pt; color: #8a8f98; }
        .pg .rule { border-top: 1px solid #dfe3e8; margin-bottom: 4px; }
        .pg .wrap { display: table; width: 100%; }
        .pg .left { display: table-cell; text-align: left; }
        .pg .right { display: table-cell; text-align: right; }
        .num:before { content: counter(page); }
.tot:before { content: counter(pages); }

        .hdr { border-bottom: 3px solid #0d6e3a; padding-bottom: 10px; margin-bottom: 13px; page-break-inside: avoid; page-break-after: avoid; }
        .hdr table { width: 100%; border-collapse: collapse; }
        .hdr table td { vertical-align: middle; }
        .hdr .brand-cell { width: 27%; padding-right: 10px; }
        .mono { display: inline-block; background: #0d6e3a; color: #fff; font-weight: 800; padding: 7px 13px; border-radius: 5px; font-size: 16px; letter-spacing: .5px; vertical-align: middle; }
        .brand { display: inline-block; vertical-align: middle; margin-left: 9px; font-size: 7.5pt; font-weight: 800; color: #0d6e3a; text-transform: uppercase; line-height: 1.4; }
        .doc-title { font-size: 16pt; font-weight: 800; color: #0d6e3a; text-transform: uppercase; letter-spacing: .01em; }
        .doc-sub { font-size: 8.8pt; color: #4a5560; margin-top: 1px; }
        .doc-no { font-size: 8pt; color: #5d6670; text-align: right; }
        .doc-no strong { color: #1a2530; }

        .meta { width: 100%; border-collapse: collapse; margin-bottom: 13px; background: #f2f8f4; border: 1px solid #d9e5dd; }
        .meta td { padding: 6px 10px; vertical-align: top; }
        .meta td + td { border-left: 1px solid #d9e5dd; }
        .meta .lbl { font-size: 6.8pt; font-weight: 700; text-transform: uppercase; letter-spacing: .4px; color: #0d6e3a; margin-bottom: 1px; }
        .meta .val { font-size: 8.8pt; font-weight: 700; color: #1f2a26; }
        .meta .statval { font-size: 8.6pt; font-weight: 700; }

        table.data { width: 100%; border-collapse: collapse; margin: 8px 0; }
        table.data thead { display: table-header-group; }
        table.data th { background: #0d6e3a; color: #fff; padding: 7px 8px; font-size: 7.8pt; text-transform: uppercase; letter-spacing: .3px; text-align: left; }
        table.data td { border-bottom: 1px solid #dfe6ea; padding: 6px 8px; font-size: 8.6pt; vertical-align: middle; }
        table.data tr { page-break-inside: avoid; }
        table.data tr:nth-child(even) td { background: #f4f9f6; }
        .ctr { text-align: center; }
        .badge { display: inline-block; padding: 1px 9px; border-radius: 9px; font-size: 8pt; font-weight: 700; }
        .badge-s { background: #d1fae5; color: #065f46; }
        .badge-d { background: #fee2e2; color: #991b1b; }
        .badge-w { background: #fef3c7; color: #92400e; }

        .catatan { font-size: 7.9pt; color: #5d6670; margin: 6px 0 0; }

        .sign { width: 100%; border-collapse: collapse; margin-top: 22px; page-break-inside: avoid; }
        .sign td { vertical-align: top; padding: 0 12px; width: 33%; font-size: 8.5pt; text-align: center; }
        .sign .cap { font-weight: 700; margin-bottom: 30px; color: #1a2530; }
        .sign .tgl { font-size: 7.8pt; color: #5d6670; margin-top: 3px; }
        .sign .name { font-weight: 700; border-bottom: 1px solid #7c8894; padding-bottom: 2px; }
    </style>
</head>
<body>
    <div class="pg">
        <div class="rule"></div>
        <div class="wrap">
            <span class="left">PT. Bank Syariah Indonesia, Tbk &mdash; Berita Acara Serah Terima Dokumen</span>
            <span class="right">Halaman <span class="num"></span> dari <span class="tot"></span></span>
        </div>
    </div>

    <div class="hdr">
        <table>
            <tr>
                <td class="brand-cell">
                    <span class="mono">BSI</span><span class="brand">PT. Bank Syariah Indonesia, Tbk<br>Sistem Pendataan Pembiayaan Griya</span>
                </td>
                <td>
                    <div class="doc-title">Berita Acara Serah Terima Dokumen</div>
                    <div class="doc-sub">Data Kelengkapan Dokumen BAST Nasabah</div>
                </td>
                <td style="text-align:right;">
                    <div class="doc-no">No. BAST: <strong><?php echo e($noBast); ?></strong></div>
                </td>
            </tr>
        </table>
    </div>

    <table class="meta">
        <tr>
            <td style="width:27%;">
                <div class="lbl">Nama Nasabah</div>
                <div class="val"><?php echo e($sample->nama_nasabah ?? '-'); ?></div>
            </td>
            <td style="width:24%;">
                <div class="lbl">No. Formulir</div>
                <div class="val"><?php echo e($sample->pengajuan?->no_pengajuan ?? '-'); ?></div>
            </td>
            <td style="width:24%;">
                <div class="lbl">Cabang / Unit</div>
                <div class="val"><?php echo e($sample->pengajuan?->cabang_pembukuan ?? auth()->user()?->branch ?? '-'); ?></div>
            </td>
            <td style="width:25%;">
                <div class="lbl">Tanggal Cetak</div>
                <div class="val"><?php echo e(now()->format('d/m/Y H:i')); ?> WIB</div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="lbl">Jumlah Dokumen</div>
                <div class="val"><?php echo e($allBast->count()); ?></div>
            </td>
            <td>
                <div class="lbl">Status Ada</div>
                <div class="val" style="color:#065f46;"><?php echo e($ada); ?></div>
            </td>
            <td>
                <div class="lbl">Dalam Proses</div>
                <div class="val" style="color:#92400e;"><?php echo e($proses); ?></div>
            </td>
            <td>
                <div class="lbl">Tidak Ada</div>
                <div class="val" style="color:#991b1b;"><?php echo e($tidak); ?></div>
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th style="width:28px;">No</th>
                <th>Nama Dokumen</th>
                <th style="width:115px;" class="ctr">Status</th>
                <th style="width:112px;">Tanggal Penerimaan</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $allBast; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $bast): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="ctr"><?php echo e($index + 1); ?></td>
                    <td><strong><?php echo e($bast->nama_dokumen); ?></strong></td>
                    <td class="ctr">
                        <?php
                            $bdg = match($bast->status) {
                                'Ada' => 'badge-s',
                                'Tidak Ada' => 'badge-d',
                                default => 'badge-w',
                            };
                            $lbl = match($bast->status) {
                                'Ada' => 'Ada',
                                'Tidak Ada' => 'Tidak Ada',
                                default => $bast->status ?: '-',
                            };
                        ?>
                        <span class="badge <?php echo e($bdg); ?>"><?php echo e($lbl); ?></span>
                    </td>
                    <td><?php echo e($bast->tanggal_penerimaan?->format('d/m/Y') ?? '-'); ?></td>
                    <td><?php echo e($bast->keterangan ?? '-'); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="5" class="ctr">Tidak ada data dokumen BAST</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <p class="catatan">
        * Dokumen ini merupakan berita acara kelengkapan dokumen nasabah <?php echo e($sample->nama_nasabah); ?> berdasarkan formulir
        <?php echo e($sample->pengajuan?->no_pengajuan ?? '-'); ?> pada Sistem Pendataan BSI.
    </p>

    <table class="sign">
        <tr>
            <td>
                <div class="cap">Diterima Oleh (Nasabah)</div>
                <div class="name"><?php echo e($sample->nama_nasabah ?? '&nbsp;'); ?></div>
                <div class="tgl">Tanggal: <?php echo e(now()->format('d/m/Y')); ?></div>
            </td>
            <td>
                <div class="cap">Diserahkan Oleh (Staf BSI)</div>
                <div class="name"><?php echo e($dibuatOleh); ?></div>
                <div class="tgl"><?php echo e(auth()->user()?->role?->label ?? ''); ?></div>
            </td>
            <td>
                <div class="cap">Disetujui (Branch Manager)</div>
                <div class="name">&nbsp;</div>
                <div class="tgl">Nama &amp; tanda tangan</div>
            </td>
        </tr>
    </table>
</body>
</html><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views\branch-manager\reports\pdf-bast-item.blade.php ENDPATH**/ ?>