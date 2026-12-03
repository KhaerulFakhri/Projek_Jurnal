<?php
    $radioOptions = [
        'tujuan_pembiayaan' => ['BSI Griya'],
        'jenis_kelamin_pemohon' => ['Laki-laki', 'Perempuan'],
        'status_pernikahan' => ['Lajang', 'Menikah', 'Cerai Hidup', 'Cerai Mati'],
        'objek_pembiayaan' => ['Rumah', 'Apartement', 'Ruko', 'Rukan'],
        'is_join_income' => ['1' => 'Ya', '0' => 'Tidak'],
        'alamat_korespondensi' => ['Kantor', 'Tempat Tinggal/Domisili', 'Sesuai KTP', 'Agunan'],
        'kondisi_sertifikat' => ['Dikuasai Penjual', 'Diagunkan di bank lain'],
        'hub_pemilik_sertifikat_dgn_nasabah' => ['Milik Sendiri', 'Pasangan', 'Orangtua', 'Mertua'],
        'status_rumah_tinggal' => ['Milik Sendiri', 'Milik Keluarga', 'Rumah Dinas', 'Kost', 'Angsuran KPR', 'Sewa/Kontrak'],
        'rumah_tinggal_dijaminkan' => ['Ya', 'Tidak'],
        'hubungan_dgn_nasabah' => ['Orang Tua', 'Saudara Orang Tua', 'Kakak / Adik', 'Sepupu', 'Anak'],
        'alamat_penagihan' => ['Rumah', 'Kantor', 'Agunan'],
        'status_hubungan_pihak_terkait' => [
            '0' => __('form.noRelatedParty'),
            '1' => __('form.hasRelatedParty'),
        ],
    ];

    $pekerjaanRows = [
        'jenis_pekerjaan' => [
            'label' => 'Jenis Pekerjaan',
            'type' => 'radio',
            'options' => ['ASN - PNS/CPNS', 'ASN - PPPK', 'ASN - Non PNS', 'Peg. BUMN/BUMD', 'Peg. Lembaga Negara', 'Peg. Swasta', 'Tenaga Kesehatan', 'Tenaga Pendidik', 'Dokter', 'Bidan', 'Peg. BSI', 'Peg. Yayasan', 'TNI/Polri', 'Wiraswasta', 'Notaris', 'Akuntan'],
        ],
        'nama_perusahaan' => ['label' => 'Nama Perusahaan', 'type' => 'text'],
        'perusahaan_induk' => ['label' => 'Perusahaan Induk', 'type' => 'text'],
        'sektor_ekonomi_industri' => ['label' => 'Sektor Ekonomi', 'type' => 'text'],
        'usia_pensiun' => ['label' => 'Usia Pensiun', 'type' => 'text'],
        'status_pekerjaan' => ['label' => 'Status Pekerjaan', 'type' => 'text'],
        'jabatan' => ['label' => 'Jabatan', 'type' => 'text'],
        'level_jabatan' => ['label' => 'Level Jabatan', 'type' => 'text'],
        'bidang_usaha' => ['label' => 'Bidang Usaha', 'type' => 'text'],
        'alamat_perusahaan' => ['label' => 'Alamat Perusahaan', 'type' => 'textarea'],
        'no_telp_perusahaan' => ['label' => 'No. Telp Perusahaan', 'type' => 'text'],
        'email_perusahaan' => ['label' => 'Email Perusahaan', 'type' => 'text'],
        'nama_atasan_langsung' => ['label' => 'Nama Atasan Langsung', 'type' => 'text'],
        'no_hp_atasan_langsung' => ['label' => 'No. HP Atasan', 'type' => 'text'],
        'tgl_mulai_bekerja' => ['label' => 'Tgl Mulai Bekerja', 'type' => 'date'],
        'jumlah_pegawai' => ['label' => 'Jumlah Pegawai', 'type' => 'text'],
        'tahun_berdiri_perusahaan' => ['label' => 'Tahun Berdiri', 'type' => 'text'],
        'penghasilan_per_bulan' => ['label' => 'Penghasilan/Bulan', 'type' => 'money'],
        'penghasilan_lainnya' => ['label' => 'Penghasilan Lainnya', 'type' => 'money'],
        'pengalaman_kerja_tempat_lain' => ['label' => 'Pengalaman Kerja', 'type' => 'text'],
    ];

    $fmt = fn ($v) => filled($v) ? 'Rp ' . number_format((float) $v, 0, ',', '.') : '';

    // Grid opsi radio — kotak bulat; kolom mengikuti lebar sel.
    $optGrid = function (string $field, array $options, int $cols = 2) use ($pengajuan): string {
        $current = trim((string) ($pengajuan->{$field} ?? ''));
        $isList = array_values($options) === $options;
        $w = rtrim(rtrim(number_format(100 / $cols, 2), '0'), '.');
        $cells = [];
        foreach ($options as $key => $label) {
            $value = $isList ? (string) $label : (string) $key;
            $checked = strcasecmp($current, $value) === 0;
            $cells[] = '<td style="width:' . $w . '%"><span class="opt' . ($checked ? ' sel' : '') . '"><span class="box"></span>' . e($label) . '</span></td>';
        }
        $html = '<table class="opts rad">';
        foreach (array_chunk($cells, $cols) as $chunk) {
            $html .= '<tr>';
            foreach ($chunk as $cell) {
                $html .= $cell;
            }
            for ($i = count($chunk); $i < $cols; $i++) {
                $html .= '<td style="width:' . $w . '%">&nbsp;</td>';
            }
            $html .= '</tr>';
        }
        $html .= '</table>';
        return $html;
    };

    // Grid ceklis — kotak persegi.
    $chkGrid = function (array $items, int $cols = 3, bool $radio = false): string {
        $w = rtrim(rtrim(number_format(100 / $cols, 2), '0'), '.');
        $html = '<table class="opts' . ($radio ? ' rad' : '') . '">';
        foreach (array_chunk($items, $cols) as $chunk) {
            $html .= '<tr>';
            foreach ($chunk as $cell) {
                $html .= '<td style="width:' . $w . '%">' . $cell . '</td>';
            }
            for ($i = count($chunk); $i < $cols; $i++) {
                $html .= '<td style="width:' . $w . '%">&nbsp;</td>';
            }
            $html .= '</tr>';
        }
        $html .= '</table>';
        return $html;
    };

    // Blok alamat RT/RW/Kel/Kec/Kota/Kab/Prov — 6 kolom sejajar.
    $addrGrid = function (array $parts): string {
        $html = '<table class="addr"><tr>';
        foreach ($parts as $label => $value) {
            $html .= '<td><div class="al">' . e($label) . '</div><div class="av">' . e((string) ($value ?: '')) . '</div></td>';
        }
        $html .= '</tr></table>';
        return $html;
    };

    // Baris penuh: label | nilai.
    $F = function (string $label, string $html, bool $textarea = false): string {
        $value = str_contains($html, 'class="opts') || str_contains($html, 'class="opt')
            ? '<div class="field-choice">' . $html . '</div>'
            : '<div class="field-box' . ($textarea ? ' address-box' : '') . '">' . $html . '</div>';

        if ($label === '') {
            return '<tr class="full-field"><td class="lbl"></td><td class="val">' . $value . '</td></tr>';
        }

        return '<tr><td class="lbl">' . $label . '<span class="cln">:</span></td><td class="val">' . $value . '</td></tr>';
    };

    $P = function (array $left, array $right): string {
        $row = function (array $field): string {
            $isChoice = str_contains($field[1], 'class="opts') || str_contains($field[1], 'class="opt');
            $value = $isChoice
                ? '<div class="field-choice">' . $field[1] . '</div>'
                : '<div class="field-box">' . $field[1] . '</div>';

            return '<tr><td class="lbl">' . $field[0] . '<span class="cln">:</span></td><td class="val">' . $value . '</td></tr>';
        };

        return $row($left) . $row($right);
    };

    $kop = function (string $sub) use ($logoDataUri): string {
        return '<table class="topbar"><tr><td></td><td></td><td></td></tr></table>' .
            '<table class="hdr"><tr>' .
            '<td class="tleft"><table class="title-row"><tr><td class="gold-vert"></td><td><div class="doc-title">Formulir Pembiayaan Griya</div><div class="doc-sub">' . $sub . '</div></td></tr></table></td>' .
            '<td class="tright"><span class="bank-name"><img class="brand-logo" src="' . e($logoDataUri) . '" alt="BSI"><span class="bt">PT. BANK SYARIAH<br>INDONESIA, Tbk</span></span></td>' .
            '</tr></table>';
    };
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Formulir <?php echo e($pengajuan->no_pengajuan); ?> - <?php echo e($pengajuan->nama_pemohon); ?></title>
    <style>
        * { margin: 0; padding: 0; }
        body { font-family: "DejaVu Sans", sans-serif; font-size: 7pt; color: #173126; line-height: 1.25; }
        @page { size: A4 portrait; margin: 14mm 16mm 19mm; }

        .topbar { width: 210mm; height: 3pt; border-collapse: collapse; margin-top: -14mm; margin-left: -16mm; margin-bottom: 6pt; }
        .topbar td:nth-child(1) { width: 38%; background: #043a2b; }
        .topbar td:nth-child(2) { width: 42%; background: #006b3f; }
        .topbar td:nth-child(3) { width: 20%; background: #c99935; }

        /* ——— Kop ——— */
        .hdr { width: 100%; border-collapse: collapse; border-bottom: 1px solid #dfe9e2; padding: 0 0 6px; margin: 0 0 7px; page-break-inside: avoid; page-break-after: avoid; }
        .hdr td { vertical-align: middle; }
        .title-row { border-collapse: collapse; }
        .title-row td { vertical-align: middle; }
        .gold-vert { width: 3pt; height: 25pt; background: #c9962b; }
        .doc-title { font-size: 13pt; font-weight: 800; color: #005f38; text-transform: uppercase; letter-spacing: .01em; line-height: 1.1; padding-left: 8px; }
        .doc-sub { font-size: 6.2pt; color: #6b7772; margin: 2px 0 0 8px; }
        .tright { text-align: right; }
        .bank-name { display: inline-block; width: 122pt; height: 27pt; vertical-align: middle; border: 1px solid #cfe6da; border-left: 3px solid #006b3f; border-radius: 5px; background: #f7fbf8; padding: 2px 6px; }
        .brand-logo { height: 21px; width: auto; max-width: 31px; object-fit: contain; vertical-align: middle; background: transparent; }
        .bank-name .mono { display: inline-block; vertical-align: middle; }
        .bank-name .bt { display: inline-block; vertical-align: middle; margin-left: 4px; font-size: 5.2pt; font-weight: 800; color: #00693e; text-transform: uppercase; letter-spacing: .05em; line-height: 1.2; }
        .mono { display: inline-block; background: #006b3f; color: #fff; font-weight: 800; padding: 4px 8px; border-radius: 5px; font-size: 10.5px; letter-spacing: .5px; }

        /* ——— Petunjuk ——— */
        .instr { border: 1px solid #cfe6da; border-left: 3px solid #006b3f; border-radius: 5px; background: #f4fbf7; padding: 5px 8px; font-size: 6.2pt; color: #3f4a54; margin: 0 0 5px; line-height: 1.25; page-break-inside: avoid; }
        .instr strong { color: #00693e; font-weight: 800; text-transform: uppercase; letter-spacing: .04em; }
        .note { font-size: 6.5pt; color: #6b7772; font-style: italic; margin: 0 0 5px; }

        /* ——— Judul seksi ——— */
        .sec { display: inline-block; font-size: 7pt; font-weight: 800; color: #006b3f; text-transform: uppercase; letter-spacing: .04em; border-left: 3px solid #006b3f; border-radius: 0 4px 4px 0; background: #f4f8f5; padding: 3px 8px; margin: 5px 0 2px; page-break-inside: avoid; page-break-after: avoid; }
        .sec .dot { display: inline-block; width: 4px; height: 4px; background: #0a8f56; border-radius: 50%; margin-right: 5px; }

        /* ——— Baris isian ——— */
        .sec-t { width: 100%; border-collapse: separate; border-spacing: 0 1px; margin: 0 0 2px; }
        .sec-t tr { page-break-inside: avoid; }
        .sec-t td { padding: 0; vertical-align: middle; font-size: 6.5pt; color: #173126; border: 0; }
        .sec-t td.lbl { width: 25%; padding-right: 8px; font-weight: 600; color: #374151; font-size: 6.2pt; }
        .sec-t td.val { width: 75%; }
        .sec-t tr.full-field td { width: 100%; }
        .sec-t tr.full-field td.lbl { width: 25%; }
        .sec-t tr.full-field td.val { width: 75%; }
        .sec-t td.lbl.h { width: 25%; }
        .sec-t td.val.h { width: 75%; }
        .compact-fields td { padding-top: 0; padding-bottom: 0; }
        .compact-fields .field-box { min-height: 14pt; padding-top: 2px; padding-bottom: 2px; }
        .compact-fields td.lbl { font-size: 6.2pt; }
        .sheet-one-fields .field-box { min-height: 14pt; }
        .sec-t td.lblfill { width: 32%; background: #eef5f1; font-weight: 700; color: #2c3b33; }
        .cln { color: #006b3f; font-weight: 800; }
        .field-box { min-height: 14pt; box-sizing: border-box; padding: 2px 5px; border: 1px solid #d9e5dc; border-bottom: 1px solid #b8cec0; border-radius: 4px; background: #fbfefc; font-size: 6.5pt; word-wrap: break-word; overflow-wrap: anywhere; }
        .field-box.address-box { min-height: 19pt; }
        .hint { margin-top: 1px; color: #6b7772; font-size: 5.5pt; line-height: 1.15; }
        .field-choice { min-height: 13pt; padding: 1px 0; }

        /* ——— Grid opsi ——— */
        .opts { width: 100%; border-collapse: collapse; }
        .opts tr { page-break-inside: avoid; }
        .opts td { border: none !important; padding: 0 5px 0 0; vertical-align: middle; }
        .opt { display: inline-block; font-size: 6.1pt; white-space: normal; }
        .box { display: inline-block; width: 7px; height: 7px; border: 1px solid #aebbb3; margin-right: 2px; vertical-align: -1px; background: #fff; }
        .rad .box { border-radius: 50%; }
        .opt.sel .box { background: #00693e; border-color: #00693e; }
        .rad .opt.sel .box { box-shadow: inset 0 0 0 2px #fff; }
        .opts:not(.rad) .opt.sel .box:after { content: '✓'; display: block; color: #fff; font-size: 7px; line-height: 6px; text-align: center; }

        /* ——— Blok alamat 6 kolom ——— */
        .addr { width: 100%; border-collapse: collapse; }
        .addr td { border: none !important; width: 16.66%; padding: 0 5px 1px 0; vertical-align: bottom; }
        .addr .al { font-size: 5.8pt; font-weight: 700; color: #6b7772; text-transform: uppercase; letter-spacing: .3px; }
        .addr .av { border-bottom: 1px dotted #a9bfb2; min-height: 8px; padding: 0 2px 1px; font-size: 5.8pt; color: #1f2a25; word-wrap: break-word; overflow-wrap: anywhere; }

        /* ——— Teks hukum ——— */
        .legal { font-size: 6.1pt; color: #374151; line-height: 1.2; text-align: justify; border: 1px solid #e9eef2; border-radius: 4px; background: #fbfcfd; padding: 4px 6px; margin: 1px 0 3px; page-break-inside: avoid; }
        .legal ol { margin: 2px 0; padding-left: 14px; }
        .legal li { margin-bottom: 1px; }
        .legal p { margin-bottom: 2px; }

        /* ——— Tabel data (pekerjaan) ——— */
        table.data { width: 100%; border-collapse: separate; border-spacing: 0; margin: 1px 0 0; font-size: 6pt; border: 1px solid #d5ded9; border-radius: 4px; }
        table.data thead { display: table-header-group; }
        table.data th { background: #006b3f; color: #fff; border: 1px solid #005a35; padding: 3px 4px; font-size: 5.8pt; text-transform: uppercase; letter-spacing: .02em; text-align: left; }
        table.data td { border: 1px solid #d5ded9; padding: 1px 3px; font-size: 5.8pt; vertical-align: top; line-height: 1.05; }
        table.data tr { page-break-inside: avoid; }
        table.data td.lblcol { background: #eaf3ee; font-weight: 700; color: #2c3b33; width: 22%; }
        table.data td > div:not(.opt) { min-height: 12pt; padding: 1px 3px; border: 1px solid #d3e0d8; border-bottom: 1px solid #a9bfb2; border-radius: 2px; background: #f3f8f5; word-wrap: break-word; overflow-wrap: anywhere; }
        table.data div.opt { white-space: normal; }
        .company-area { margin-top: 2px; color: #5b6470; font-size: 5.8pt; }

        /* ——— Penutup ——— */
        .bankonly { text-align: right; font-size: 7.5pt; font-weight: 800; color: #c8102e; text-transform: uppercase; letter-spacing: .06em; margin-top: 8px; }
        .bank-fields-title { margin: 3px 0 1px; border-top: 1px solid #d5ded9; padding-top: 3px; font-size: 7.5pt; font-weight: 700; }
        .lembar { width: 100%; border-collapse: collapse; margin-top: 3px; page-break-inside: avoid; }
        .lembar td { border: none; }
        .lembar .tag { text-align: right; font-size: 7pt; font-weight: 600; color: #6b7772; font-style: italic; background: #f1f4f3; padding: 2px 8px; border-radius: 8px; letter-spacing: .04em; }

        .pb { page-break-after: always; }
    </style>
</head>
<body>
    
    
    
    <?php echo $kop('Lembar 1 &mdash; Data Pemohon &amp; Pasangan'); ?>

    <div class="instr"><strong><?php echo e(__('form.howToFill')); ?>:</strong> <?php echo e(__('form.howToFillDesc')); ?></div>

    <div class="sec"><span class="dot"></span>Tujuan Pembiayaan</div>
    <table class="sec-t compact-fields sheet-one-fields">
        <?php echo $F('Tujuan Pembiayaan', $optGrid('tujuan_pembiayaan', ['BSI Griya'])); ?>

    </table>

    <div class="sec"><span class="dot"></span>Data Pemohon</div>
    <table class="sec-t compact-fields sheet-one-fields">
        <?php echo $F('Nomor Rekening', e($pengajuan->no_rekening ?: ($pengajuan->user?->no_rekening ?? '')) . '<div class="hint">' . e(__('form.noRekeningHint')) . '</div>'); ?>

        <?php echo $F('Nomor E-KTP', e($pengajuan->no_ktp_pemohon ?? '')); ?>

        <?php echo $P(['Nama Sesuai E-KTP', e($pengajuan->nama_pemohon ?? '')], ['Email', e($pengajuan->email_pemohon ?? '')]); ?>

        <?php echo $P(['Jenis Kelamin', $optGrid('jenis_kelamin_pemohon', $radioOptions['jenis_kelamin_pemohon'], 2)], ['No. HP', e($pengajuan->no_hp_pemohon ?? '')]); ?>

        <?php echo $P(['Status Pernikahan', $optGrid('status_pernikahan', $radioOptions['status_pernikahan'], 2)], ['Pendidikan Terakhir', e($pengajuan->pendidikan_pemohon ?? '')]); ?>

        <?php echo $P(['Jumlah Tanggungan', e($pengajuan->jumlah_tanggungan ?? '')], ['Penghasilan/Bulan', $fmt($pengajuan->penghasilan_bulanan_pemohon)]); ?>

        <?php echo $F('Alamat Sesuai KTP', e($pengajuan->alamat_ktp_pemohon ?? ''), true); ?>

        <?php echo $F('RT/RW &amp; Wilayah', $addrGrid([
            'RT' => $pengajuan->rt_ktp,
            'RW' => $pengajuan->rw_ktp,
            'Kelurahan' => $pengajuan->kelurahan_ktp,
            'Kecamatan' => $pengajuan->kecamatan_ktp,
            'Kota/Kab' => $pengajuan->kota_kab_ktp,
            'Provinsi' => $pengajuan->provinsi_ktp,
        ])); ?>

    </table>

    <div class="sec"><span class="dot"></span>Data Pasangan</div>
    <table class="sec-t compact-fields sheet-one-fields">
        <?php echo $P(['Nomor E-KTP', e($pengajuan->no_ktp_pasangan ?? '')], ['Nama Sesuai E-KTP', e($pengajuan->nama_pasangan ?? '')]); ?>

        <?php echo $P(['Email', e($pengajuan->email_pasangan ?? '')], ['No. HP', e($pengajuan->no_hp_pasangan ?? '')]); ?>

    </table>

    <div class="sec"><span class="dot"></span>Pernyataan Nasabah</div>
    <div class="legal">
        <p>Saya yang bertanda tangan di bawah ini :</p>
        <ol>
            <li>Bersedia memenuhi syarat dan ketentuan pembiayaan Griya BSI.</li>
            <li>Memberikan kuasa kepada BSI untuk melakukan pengecekan data dan/atau verifikasi kepada pihak manapun yang dianggap perlu.</li>
            <li>Menyatakan bahwa data yang saya berikan dalam formulir ini adalah benar dan lengkap.</li>
        </ol>
    </div>

    <div class="bank-fields">
        <table class="sec-t compact-fields sheet-one-fields">
            <?php echo $P(['Nama/Kode Marketing Int', e($pengajuan->kode_marketing_int ?? '')], ['Nama/Kode Marketing Referral', e($pengajuan->kode_marketing_ref ?? '')]); ?>

            <?php echo $P(['Cabang Pembukuan', e($pengajuan->cabang_pembukuan ?? '')], ['Tanggal', e($pengajuan->tgl_form_permohonan?->format('d/m/Y') ?? '')]); ?>

        </table>
    </div>
    <div class="bankonly">Diisi oleh Bank</div>
    <table class="lembar"><tr><td class="tag">Lembar 1</td></tr></table>
    <div class="pb"></div>

    
    
    
    <?php echo $kop('Lembar 2 &mdash; Data Pembiayaan, Agunan &amp; Domisili'); ?>

    <div class="note">Dokumen ini merupakan satu kesatuan dengan dokumen yang telah diisi oleh nasabah.</div>

    <div class="sec"><span class="dot"></span>Data Pembiayaan</div>
    <table class="sec-t compact-fields">
        <?php echo $P(['Nilai Pembiayaan', $fmt($pengajuan->nilai_pembiayaan)], ['Jangka Waktu (bulan)', e($pengajuan->jangka_waktu_bulan ?? '')]); ?>

        <?php echo $F('Objek Pembiayaan', $optGrid('objek_pembiayaan', $radioOptions['objek_pembiayaan'], 4)); ?>

        <?php echo $F('Join Income', $optGrid('is_join_income', $radioOptions['is_join_income'], 2)); ?>

    </table>

    <div class="sec"><span class="dot"></span>Data Agunan</div>
    <table class="sec-t compact-fields">
        <?php echo $P(['Nama Proyek (Developer)', e($pengajuan->nama_proyek_developer ?? '')], ['No. HP Dev/Pemasok', e($pengajuan->no_hp_dev_pemasok ?? '')]); ?>

        <?php echo $F('Alamat Agunan', e($pengajuan->alamat_agunan ?? ''), true); ?>

        <?php echo $F('RT/RW &amp; Wilayah', $addrGrid([
            'RT' => $pengajuan->alamat_agunan_rt,
            'RW' => $pengajuan->alamat_agunan_rw,
            'Kelurahan' => $pengajuan->alamat_agunan_kel,
            'Kecamatan' => $pengajuan->alamat_agunan_kec,
            'Kota/Kab' => $pengajuan->alamat_agunan_kota_kab,
            'Provinsi' => $pengajuan->alamat_agunan_prov,
        ])); ?>

        <?php echo $P(['Kondisi Sertifikat', $optGrid('kondisi_sertifikat', $radioOptions['kondisi_sertifikat'], 2)], ['NPWP Developer', e($pengajuan->npwp_developer ?? '')]); ?>

        <?php echo $F('Hub. Pemilik Sertifikat', $optGrid('hub_pemilik_sertifikat_dgn_nasabah', $radioOptions['hub_pemilik_sertifikat_dgn_nasabah'])); ?>

    </table>

    <div class="sec"><span class="dot"></span>Data Domisili &amp; Rumah Tinggal</div>
    <table class="sec-t compact-fields">
        <?php echo $F('Pendidikan Pasangan', e($pengajuan->pendidikan_pasangan ?? '')); ?>

        <?php echo $F('Alamat Domisili Pemohon', '<span class="opt' . (($pengajuan->alamat_domisili_pemohon_mode ?? false) ? ' sel' : '') . '"><span class="box"></span>Sama dengan KTP</span>'); ?>

        <?php echo $F('', e($pengajuan->alamat_domisili_pemohon ?? ''), true); ?>

        <?php echo $F('RT/RW &amp; Wilayah', $addrGrid([
            'RT' => $pengajuan->alamat_domisili_pemohon_rt,
            'RW' => $pengajuan->alamat_domisili_pemohon_rw,
            'Kelurahan' => $pengajuan->alamat_domisili_pemohon_kel,
            'Kecamatan' => $pengajuan->alamat_domisili_pemohon_kec,
            'Kota/Kab' => $pengajuan->alamat_domisili_pemohon_kota_kab,
            'Provinsi' => $pengajuan->alamat_domisili_pemohon_prov,
        ])); ?>

        <?php echo $F('Alamat Domisili Pasangan', $optGrid('alamat_domisili_pasangan_mode', [
            'sama dengan KTP' => 'Sama dengan KTP',
            'sama dengan Pemohon' => 'Sama dengan Pemohon',
            'Lainnya' => 'Lainnya',
        ], 3)); ?>

        <?php echo $F('', e($pengajuan->alamat_domisili_pasangan ?? ''), true); ?>

        <?php echo $F('RT/RW &amp; Wilayah', $addrGrid([
            'RT' => $pengajuan->alamat_domisili_pasangan_rt,
            'RW' => $pengajuan->alamat_domisili_pasangan_rw,
            'Kelurahan' => $pengajuan->alamat_domisili_pasangan_kel,
            'Kecamatan' => $pengajuan->alamat_domisili_pasangan_kec,
            'Kota/Kab' => $pengajuan->alamat_domisili_pasangan_kota_kab,
            'Provinsi' => $pengajuan->alamat_domisili_pasangan_prov,
        ])); ?>

        <?php echo $P(['Alamat Penagihan', $optGrid('alamat_penagihan', $radioOptions['alamat_penagihan'], 3)], ['Notifikasi Proses', $chkGrid([
            '<span class="opt' . (($pengajuan->notif_whatsapp ?? false) ? ' sel' : '') . '"><span class="box"></span>WhatsApp</span>',
            '<span class="opt' . (($pengajuan->notif_sms ?? false) ? ' sel' : '') . '"><span class="box"></span>SMS</span>',
            '<span class="opt' . (($pengajuan->notif_email ?? false) ? ' sel' : '') . '"><span class="box"></span>Email</span>',
        ], 3)]); ?>

        <?php echo $F('Alamat Korespondensi', $optGrid('alamat_korespondensi', $radioOptions['alamat_korespondensi'], 2)); ?>

        <?php echo $P(['Status Rumah Tinggal', $optGrid('status_rumah_tinggal', $radioOptions['status_rumah_tinggal'], 2)], ['Lama Tinggal (tahun)', e($pengajuan->lama_tinggal_tahun ?? '')]); ?>

        <?php echo $F('Rumah Tinggal Dijaminkan', $optGrid('rumah_tinggal_dijaminkan', $radioOptions['rumah_tinggal_dijaminkan'], 2)); ?>

    </table>

    <div class="sec"><span class="dot"></span>Data Keluarga Tidak Serumah</div>
    <table class="sec-t compact-fields">
        <?php echo $P(['Nama', e($pengajuan->nama_keluarga_darurat ?? '')], ['Email', e($pengajuan->email_keluarga_darurat ?? '')]); ?>

        <?php echo $P(['Hub. dgn Nasabah', $optGrid('hubungan_dgn_nasabah', $radioOptions['hubungan_dgn_nasabah'], 2)], ['No. HP/Telp', e($pengajuan->no_hp_keluarga_darurat ?? '')]); ?>

        <?php echo $F('Alamat Lengkap', e($pengajuan->alamat_keluarga_darurat ?? ''), true); ?>

        <?php echo $F('RT/RW &amp; Wilayah', $addrGrid([
            'RT' => $pengajuan->alamat_keluarga_darurat_rt,
            'RW' => $pengajuan->alamat_keluarga_darurat_rw,
            'Kelurahan' => $pengajuan->alamat_keluarga_darurat_kel,
            'Kecamatan' => $pengajuan->alamat_keluarga_darurat_kec,
            'Kota/Kab' => $pengajuan->alamat_keluarga_darurat_kota_kab,
            'Provinsi' => $pengajuan->alamat_keluarga_darurat_prov,
        ])); ?>

    </table>

    <table class="lembar" style="margin-top:6px;">
        <tr>
            <td style="font-size:7.5pt;"><strong>Paraf:</strong> ( ______________ )</td>
            <td class="tag">Lembar 2</td>
        </tr>
    </table>
    <div class="pb"></div>

    
    
    
    <?php echo $kop('Lembar 3 &mdash; Data Pekerjaan'); ?>

    <div class="sec"><span class="dot"></span>Data Pekerjaan</div>
    <table class="data">
        <thead>
            <tr>
                <th style="width:22%;">Parameter Pekerjaan</th>
                <th style="width:39%;">Data Pekerjaan Pemohon</th>
                <th style="width:39%;">Data Pekerjaan Pasangan (Khusus Join Income)</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $pekerjaanRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $colsP = $colsN = '';
                    if ($row['type'] === 'radio') {
                        $optsP = $optsN = [];
                        foreach ($row['options'] as $opt) {
                            $optsP[] = '<div class="opt' . (strcasecmp(trim($pengajuan->{$key.'_pemohon'} ?? ''), $opt) === 0 ? ' sel' : '') . '"><span class="box"></span>' . e($opt) . '</div>';
                            $optsN[] = '<div class="opt' . (strcasecmp(trim($pengajuan->{$key.'_pasangan'} ?? ''), $opt) === 0 ? ' sel' : '') . '"><span class="box"></span>' . e($opt) . '</div>';
                        }
                        $colsP = $chkGrid($optsP, 2, true);
                        $colsN = $chkGrid($optsN, 2, true);
                    } elseif ($row['type'] === 'money') {
                        $colsP = $fmt($pengajuan->{$key.'_pemohon'});
                        $colsN = $fmt($pengajuan->{$key.'_pasangan'});
                    } elseif ($row['type'] === 'date') {
                        $colsP = $pengajuan->{$key.'_pemohon'}?->format('d/m/Y') ?? '';
                        $colsN = $pengajuan->{$key.'_pasangan'}?->format('d/m/Y') ?? '';
                    } elseif ($key === 'alamat_perusahaan') {
                        foreach (['pemohon', 'pasangan'] as $orang) {
                            $alamat = trim((string) ($pengajuan->{$key.'_'.$orang} ?? ''));
                            $wilayah = array_filter([
                                'Kel' => $pengajuan->{'alamat_perusahaan_kel_'.$orang},
                                'Kec' => $pengajuan->{'alamat_perusahaan_kec_'.$orang},
                                'Kota/Kab' => $pengajuan->{'alamat_perusahaan_kota_kab_'.$orang},
                                'Provinsi' => $pengajuan->{'alamat_perusahaan_prov_'.$orang},
                            ], fn ($nilai): bool => trim((string) $nilai) !== '');
                            $nilaiAlamat = e($alamat);
                            if ($wilayah !== []) {
                                $nilaiAlamat .= '<div class="company-area">'.e(implode(' · ', array_map(
                                    fn (string $label, mixed $nilai): string => $label.': '.(string) $nilai,
                                    array_keys($wilayah),
                                    array_values($wilayah)
                                ))).'</div>';
                            }
                            if ($orang === 'pemohon') {
                                $colsP = $nilaiAlamat;
                            } else {
                                $colsN = $nilaiAlamat;
                            }
                        }
                    } else {
                        $colsP = e($pengajuan->{$key.'_pemohon'} ?? '');
                        $colsN = e($pengajuan->{$key.'_pasangan'} ?? '');
                    }
                ?>
                <tr>
                    <td class="lblcol"><?php echo e($row['label']); ?></td>
                    <td>
                        <?php if($row['type'] === 'radio'): ?>
                            <?php echo $colsP; ?>

                        <?php else: ?>
                            <div class="field-box"><?php echo $colsP; ?></div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($row['type'] === 'radio'): ?>
                            <?php echo $colsN; ?>

                        <?php else: ?>
                            <div class="field-box"><?php echo $colsN; ?></div>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <table class="lembar" style="margin-top:6px;">
        <tr>
            <td style="font-size:7.5pt;"><strong>Paraf:</strong> ( ______________ )</td>
            <td class="tag">Lembar 3</td>
        </tr>
    </table>
    <div class="pb"></div>

    
    
    
    <?php echo $kop('Lembar 4 &mdash; Pernyataan, Kuasa dan Persetujuan'); ?>

    <div class="sec"><span class="dot"></span>Hubungan dengan Pihak Terkait Bank</div>
    <table class="sec-t compact-fields">
        <?php echo $F('Status', $optGrid('status_hubungan_pihak_terkait', $radioOptions['status_hubungan_pihak_terkait'], 1)); ?>

        <?php echo $P(['Nama', e($pengajuan->nama_pihak_terkait_bsi ?? '')], ['Jabatan', e($pengajuan->jabatan_pihak_terkait_bsi ?? '')]); ?>

        <?php echo $F('Hubungan Keluarga', e($pengajuan->hubungan_keluarga_pihak_terkait ?? '')); ?>

    </table>

    <div class="sec"><span class="dot"></span>Persetujuan Pemrosesan Data Pribadi</div>
    <table class="sec-t compact-fields">
        <?php echo $F('1. Pemberian akses layanan', $optGrid('consent_poin_1_akses_layanan', ['Setuju', 'Tidak setuju'], 2)); ?>

        <?php echo $F('2. Informasi rutin', $optGrid('consent_poin_2_info_rutin', ['Setuju', 'Tidak setuju'], 2)); ?>

        <?php echo $F('3. Personalisasi', $optGrid('consent_poin_3_personalisasi', ['Setuju', 'Tidak setuju'], 2)); ?>

        <?php echo $F('4. Bagikan pihak ketiga', $optGrid('consent_poin_4_bagikan_pihak_ketiga', ['Setuju', 'Tidak setuju'], 2)); ?>

        <?php echo $F('5. Data biometrik', $optGrid('consent_poin_5_data_biometrik', ['Setuju', 'Tidak setuju'], 2)); ?>

        <?php echo $F('Setuju Pemrosesan Data Pribadi', '<span class="opt' . (($pengajuan->consent_proses_data_pribadi ?? false) ? ' sel' : '') . '"><span class="box"></span>Ya, saya setuju data pribadi saya diproses sesuai ketentuan yang berlaku.</span>'); ?>

    </table>

    <div class="sec"><span class="dot"></span>Penggunaan Informasi &amp; Data Nasabah</div>
    <div class="legal">
        <ol>
            <li>Nasabah memberikan persetujuan kepada BSI untuk mengakses, mengumpulkan, memproses, dan menggunakan data pribadi Nasabah sehubungan dengan layanan perbankan BSI.</li>
            <li>BSI dapat menggunakan data pribadi Nasabah untuk keperluan analisis kredit, identifikasi, verifikasi, dan pemrosesan transaksi perbankan.</li>
            <li>Data pribadi Nasabah dapat dikomunikasikan oleh BSI kepada pihak ketiga yang bekerja sama dengan BSI, sesuai dengan peraturan perundang-undangan yang berlaku.</li>
            <li>Nasabah berhak meminta akses, koreksi, atau penghapusan data pribadi Nasabah sesuai dengan ketentuan peraturan perundang-undangan.</li>
            <li>BSI menjamin kerahasiaan data pribadi Nasabah dan akan melindunginya sesuai dengan peraturan perundang-undangan yang berlaku.</li>
            <li>Nasabah menyatakan telah membaca, memahami, dan menyetujui seluruh ketentuan penggunaan informasi dan data sebagaimana tercantum dalam dokumen ini.</li>
        </ol>
    </div>

    <div class="bank-fields">
        <div class="bank-fields-title">Petugas Bank Mengetahui:</div>
        <table class="sec-t compact-fields">
            <?php echo $F('Nama/Kode Marketing Int', e($pengajuan->kode_marketing_int ?? '')); ?>

            <?php echo $F('Nama/Kode Marketing Referral', e($pengajuan->kode_marketing_ref ?? '')); ?>

            <?php echo $F('Cabang Pembukuan', e($pengajuan->cabang_pembukuan ?? '')); ?>

            <?php echo $F('Petugas Bank Mengetahui', e($pengajuan->petugas_bank_mengetahui ?? '')); ?>

        </table>
    </div>
    <div class="bankonly">Diisi oleh Bank</div>
    <table class="lembar"><tr><td class="tag">Lembar 4</td></tr></table>
</body>
</html><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views/branch-manager/reports/pdf-formulir-item.blade.php ENDPATH**/ ?>