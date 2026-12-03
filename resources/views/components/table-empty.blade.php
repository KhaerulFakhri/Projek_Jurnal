@props([
    'colspan' => null,
    'message' => 'Tidak ada data',
    'sub' => null,
    'icon' => 'bi-inbox',
    'action' => null,
])

<tr>
    <td @if($colspan) colspan="{{ $colspan }}" @endif>
        @include('components.empty-state', [
            'message' => $message,
            'sub' => $sub,
            'icon' => $icon,
            'action' => $action,
        ])
    </td>
</tr>
