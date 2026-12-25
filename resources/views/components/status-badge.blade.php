@props(['status', 'size' => 'md'])

@php
    $sizeClasses = $size === 'sm' ? 'px-2.5 py-1 text-xs font-semibold' : 'px-3 py-1 text-xs font-semibold';
@endphp

@switch($status)
    @case('Menunggu Pengukuran')
        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200/80 {{ $sizeClasses }}">
            <i data-lucide="clock" class="w-3.5 h-3.5 text-amber-600"></i>
            <span>Menunggu Pengukuran</span>
        </span>
        @break

    @case('Sedang Diukur')
        <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 text-blue-800 border border-blue-200/80 {{ $sizeClasses }}">
            <i data-lucide="activity" class="w-3.5 h-3.5 text-blue-600 animate-pulse"></i>
            <span>Sedang Diukur</span>
        </span>
        @break

    @case('Menunggu Bidan')
        <span class="inline-flex items-center gap-1.5 rounded-full bg-purple-50 text-purple-800 border border-purple-200/80 {{ $sizeClasses }}">
            <i data-lucide="stethoscope" class="w-3.5 h-3.5 text-purple-600"></i>
            <span>Menunggu Bidan</span>
        </span>
        @break

    @case('Sedang Ditinjau')
        <span class="inline-flex items-center gap-1.5 rounded-full bg-teal-50 text-teal-800 border border-teal-200/80 {{ $sizeClasses }}">
            <i data-lucide="eye" class="w-3.5 h-3.5 text-teal-600 animate-pulse"></i>
            <span>Sedang Ditinjau</span>
        </span>
        @break

    @case('Selesai')
        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200/80 {{ $sizeClasses }}">
            <i data-lucide="circle-check" class="w-3.5 h-3.5 text-emerald-600"></i>
            <span>Selesai</span>
        </span>
        @break

    @case('Batal')
        <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 text-rose-800 border border-rose-200/80 {{ $sizeClasses }}">
            <i data-lucide="circle-x" class="w-3.5 h-3.5 text-rose-600"></i>
            <span>Batal</span>
        </span>
        @break

    @default
        <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 text-slate-700 {{ $sizeClasses }}">
            {{ $status }}
        </span>
@endswitch
