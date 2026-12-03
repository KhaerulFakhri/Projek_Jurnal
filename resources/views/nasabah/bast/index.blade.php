@extends('layouts.app')

@section('title', __('menu.dataBast'))


@php $breadcrumbs = [['label' => __('menu.dashboard'), 'url' => route('nasabah.dashboard')], ['label' => __('menu.dataBast')]]; @endphp

@section('content')
<x-page-header :title="__('bast.title')" :subtitle="__('nasabah.bastDesc')" icon="bi-clipboard-check" color="amber"
               :count="$groups->total() . ' ' . __('common.nasabah')" />

<div class="card overflow-hidden reveal">
    <div class="table-responsive">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>{{ __('common.no') }}</th>
                    <th>{{ __('bast.customerName') }}</th>
                    <th>{{ __('table.noFormulir') }}</th>
                    <th class="text-center">{{ __('bast.progress') }}</th>
                    <th class="text-center">{{ __('table.status') }}</th>
                    <th><span class="sr-only">{{ __('nasabah.actions') }}</span></th>
                </tr>
            </thead>
            <tbody>
            @forelse($groups as $idx => $group)
                @php
                    $total = $group->total;
                    $complete = $group->complete ?? 0;
                    $percentage = $total > 0 ? round(($complete / $total) * 100) : 0;
                    $isDraft = (int) $group->is_draft === 1;

                    if ($isDraft) {
                        $bastStatus = ['label' => __('bast.statusDraft'), 'class' => 'badge-secondary'];
                    } elseif ($complete == $total && $total > 0) {
                        $bastStatus = ['label' => __('bast.statusComplete'), 'class' => 'badge-success'];
                    } elseif ($complete > 0) {
                        $bastStatus = ['label' => __('bast.statusPartial'), 'class' => 'badge-warning'];
                    } else {
                        $bastStatus = ['label' => __('bast.statusEmpty'), 'class' => 'badge-danger'];
                    }
                @endphp
                <tr>
                    <td data-label="{{ __('common.no') }}" class="font-medium text-text-primary">{{ ($groups->currentPage() - 1) * $groups->perPage() + $idx + 1 }}</td>
                    <td data-label="{{ __('bast.customerName') }}" class="font-medium text-text-primary">{{ $group->nama_nasabah ?? '-' }}</td>
                    <td data-label="{{ __('table.noFormulir') }}">
                        @php
                            $firstBast = $group->first_id ? \App\Models\BastDokumen::find($group->first_id) : null;
                            $noBast = $firstBast?->pengajuan?->no_pengajuan;
                        @endphp
                        @if($noBast)
                            {{ $noBast }}
                        @else
                            <span class="text-text-faint">-</span>
                        @endif
                    </td>
                    <td data-label="{{ __('bast.progress') }}" data-span>
                        <div class="flex w-full items-center gap-2.5">
                            <div class="h-2 flex-1 overflow-hidden rounded-full bg-border-subtle">
                                <div class="h-full rounded-full {{ $complete == $total && $total > 0 ? 'bg-success-text' : ($complete > 0 ? 'bg-warning-text' : 'bg-text-faint') }} transition-all duration-500" style="width: {{ $percentage }}%"></div>
                            </div>
                            <span class="text-xs font-semibold tabular-nums text-text-muted">{{ $complete }}/{{ $total }}</span>
                        </div>
                    </td>
                    <td data-label="{{ __('table.status') }}" class="text-left md:text-center"><span class="badge {{ $bastStatus['class'] }}">{{ $bastStatus['label'] }}</span></td>
                    <td class="actions">
                        <div class="flex items-center gap-1.5">
                            <a href="{{ route('nasabah.bast.show', $group->first_id) }}" class="btn-outline btn-sm">
                                <i class="bi bi-eye"></i> {{ __('common.preview') }}
                            </a>
                        </div>
                    </td>
                </tr>
            @empty
                <x-table-empty :colspan="6" :message="__('bast.empty')" :sub="__('nasabah.bastEmptySub')" icon="bi-clipboard-x" />
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-border-subtle px-4 py-3.5">{{ $groups->links() }}</div>
</div>
@endsection