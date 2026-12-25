@props(['poli', 'showIcon' => true])

@if ($poli === 'Balita')
    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-xs font-semibold whitespace-nowrap bg-emerald-100/70 text-emerald-800 border border-emerald-200">
        @if ($showIcon)
            <i data-lucide="baby" class="w-3.5 h-3.5 text-emerald-700 shrink-0"></i>
        @endif
        <span>Poli Balita</span>
    </span>
@elseif ($poli === 'Ibu Hamil')
    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-xs font-semibold whitespace-nowrap bg-pink-100/70 text-pink-800 border border-pink-200">
        @if ($showIcon)
            <i data-lucide="heart-handshake" class="w-3.5 h-3.5 text-pink-700 shrink-0"></i>
        @endif
        <span>Poli Ibu Hamil</span>
    </span>
@else
    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-xs font-semibold whitespace-nowrap bg-indigo-100/70 text-indigo-800 border border-indigo-200">
        @if ($showIcon)
            <i data-lucide="user-check" class="w-3.5 h-3.5 text-indigo-700 shrink-0"></i>
        @endif
        <span>Poli Lansia</span>
    </span>
@endif
