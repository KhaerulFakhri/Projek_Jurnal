@props(['status', 'size' => 'md'])

@php
    $statuses = [
        'Ada' => ['label' => __('bast.statusAda'), 'class' => 'badge-success'],
        'Tidak Ada' => ['label' => __('bast.statusTidakAda'), 'class' => 'badge-danger'],
        'Dalam Proses' => ['label' => __('bast.statusDalamProses'), 'class' => 'badge-warning'],
    ];
    $info = $statuses[$status] ?? ['label' => $status ?? '-', 'class' => 'badge-secondary'];
@endphp

<span class="badge {{ $info['class'] }} @if($size === 'sm') text-xs px-2 py-0.5 @endif" role="status">{{ $info['label'] }}</span>