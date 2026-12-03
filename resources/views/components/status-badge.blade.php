@props(['status', 'size' => 'md'])

@php
    $statuses = [
        'diajukan' => ['label' => __('status.diajukan'), 'class' => 'badge-info'],
        'verifikasi_data' => ['label' => __('status.verifikasi_data'), 'class' => 'badge-warning'],
        'verifikasi_dokumen' => ['label' => __('status.verifikasi_dokumen'), 'class' => 'badge-warning'],
        'diproses' => ['label' => __('status.diproses'), 'class' => 'badge-primary'],
        'disetujui' => ['label' => __('status.disetujui'), 'class' => 'badge-success'],
        'ditolak' => ['label' => __('status.ditolak'), 'class' => 'badge-danger'],
    ];
    $info = $statuses[$status] ?? ['label' => ($status ? __($status) : ''), 'class' => 'badge-secondary'];
@endphp

<span class="badge {{ $info['class'] }} @if($size === 'sm') text-xs px-2 py-0.5 @endif" role="status">{{ $info['label'] }}</span>