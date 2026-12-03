@extends('layouts.app')

@section('title', __('menu.kelolaBast'))


@php $breadcrumbs = [['label' => __('menu.dashboard'), 'url' => route('admin.dashboard')], ['label' => __('bast.title')]]; @endphp

@section('content')
<x-page-header :title="__('bast.title')" :subtitle="__('bast.manageDesc')" icon="bi-clipboard-check" color="amber"
               :count="__('bast.totalCount') . ': ' . $bastGroups->total()">
    <a href="{{ route('admin.bast.pdf', request()->query()) }}" class="btn-outline btn-sm">
        <i class="bi bi-file-earmark-pdf"></i> PDF
    </a>
    <a href="{{ route('admin.bast.create') }}" class="btn-warning btn-sm">
        <i class="bi bi-plus-circle"></i> {{ __('menu.inputBast') }}
    </a>
</x-page-header>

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
                    <th><span class="sr-only">{{ __('pengajuan.actions') }}</span></th>
                </tr>
            </thead>
            <tbody>
            @forelse($bastGroups as $idx => $group)
                @php
                    $total = $group->total;
                    $complete = $group->complete ?? 0;
                    $percentage = $total > 0 ? round(($complete / $total) * 100) : 0;
                    $isDraft = (int) $group->is_draft === 1;

                    if ($isDraft) {
                        $bastStatus = ['label' => __('bast.statusDraft'), 'class' => 'badge-secondary', 'color' => 'text-text-muted', 'bar' => 'bg-text-faint'];
                    } elseif ($complete == $total && $total > 0) {
                        $bastStatus = ['label' => __('bast.statusComplete'), 'class' => 'badge-success', 'color' => 'text-success-text', 'bar' => 'bg-success-text'];
                    } elseif ($complete > 0) {
                        $bastStatus = ['label' => __('bast.statusPartial'), 'class' => 'badge-warning', 'color' => 'text-warning-text', 'bar' => 'bg-warning-text'];
                    } else {
                        $bastStatus = ['label' => __('bast.statusEmpty'), 'class' => 'badge-danger', 'color' => 'text-danger-text', 'bar' => 'bg-text-faint'];
                    }
                @endphp
                <tr>
                    <td data-label="{{ __('common.no') }}" class="font-medium text-text-primary">{{ ($bastGroups->currentPage() - 1) * $bastGroups->perPage() + $idx + 1 }}</td>
                    <td data-label="{{ __('bast.customerName') }}" class="font-medium text-text-primary">{{ $group->nama_nasabah ?? '-' }}</td>
                    <td data-label="{{ __('table.noFormulir') }}">
                        @if($group->pengajuan_id && isset($noFormulir[$group->pengajuan_id]))
                            <a href="{{ route('admin.pengajuan.show', $group->pengajuan_id) }}" class="font-semibold text-text-primary hover:underline">{{ $noFormulir[$group->pengajuan_id] }}</a>
                        @else
                            <span class="text-text-faint">-</span>
                        @endif
                    </td>
                    <td data-label="{{ __('bast.progress') }}" data-span>
                        <div class="flex w-full items-center gap-2.5">
                            <div class="h-2 flex-1 overflow-hidden rounded-full bg-border-subtle">
                                <div class="h-full rounded-full {{ $bastStatus['bar'] }} transition-all duration-500" style="width: {{ $percentage }}%"></div>
                            </div>
                            <span class="text-xs font-semibold tabular-nums {{ $bastStatus['color'] }}">{{ $complete }}/{{ $total }}</span>
                        </div>
                    </td>
                    <td data-label="{{ __('table.status') }}" class="text-left md:text-center"><span class="badge {{ $bastStatus['class'] }}">{{ $bastStatus['label'] }}</span></td>
                    <td class="actions">
                        @if($group->first_id)
                            <div class="flex items-center gap-1.5">
                                <a href="{{ route('admin.bast.edit', $group->first_id) }}" class="btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i> {{ __('common.manage') }}
                                </a>
                                <form method="POST" action="{{ route('admin.bast.destroy', $group->first_id) }}" onsubmit="return confirm('{{ __('bast.confirmDelete') }}')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-danger btn-sm" title="{{ __('common.delete') }}"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        @endif
                    </td>
                </tr>
            @empty
                <x-table-empty :colspan="6" :message="__('bast.empty')" :sub="strip_tags(__('bast.emptyHint'))" icon="bi-clipboard-x" />
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-border-subtle px-4 py-3.5">{{ $bastGroups->links() }}</div>
</div>
@endsection