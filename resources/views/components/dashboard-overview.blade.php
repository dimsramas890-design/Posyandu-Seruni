@php
    $userName = Auth::user()->nama_user ?? 'Petugas';

    $allChartVals = array_merge($chartData['balita'], $chartData['ibuHamil'], $chartData['lansia'], [4]);
    $maxVal = max($allChartVals);
    $yMax = max(4, (int) (ceil($maxVal / 4) * 4));

    $countLabels = max(count($chartData['labels']), 2);
    $xStart = 45;
    $xEnd = 515;
    $xStep = ($xEnd - $xStart) / ($countLabels - 1);
    $xPositions = [];
    for ($idx = 0; $idx < $countLabels; $idx++) {
        $xPositions[] = round($xStart + ($idx * $xStep), 1);
    }

    $toPoints = function (array $series) use ($xPositions, $yMax) {
        $pts = [];
        foreach ($series as $idx => $val) {
            $x = $xPositions[$idx] ?? 45;
            $y = 155 - (($val / $yMax) * 130);
            $pts[] = ['x' => $x, 'y' => round($y, 1), 'val' => $val];
        }
        return $pts;
    };

    $ptsBalita = $toPoints($chartData['balita']);
    $ptsIbu = $toPoints($chartData['ibuHamil']);
    $ptsLansia = $toPoints($chartData['lansia']);

    $polylineStr = fn (array $pts) => implode(' ', array_map(fn ($p) => "{$p['x']},{$p['y']}", $pts));
    $areaStr = function (array $pts) {
        if (empty($pts)) return '';
        $first = $pts[0];
        $last = $pts[count($pts) - 1];
        $line = implode(' ', array_map(fn ($p) => "{$p['x']},{$p['y']}", $pts));
        return "{$first['x']},155 {$line} {$last['x']},155";
    };

    $circ = 251.33;
    $lenBalita = ($distribution['balita'] / 100) * $circ;
    $lenIbu = ($distribution['ibuHamil'] / 100) * $circ;
    $lenLansia = ($distribution['lansia'] / 100) * $circ;

    $offBalita = 0;
    $offIbu = -$lenBalita;
    $offLansia = -($lenBalita + $lenIbu);
@endphp

<div class="space-y-4">
    {{-- Greeting & Date Pill --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-[26px] font-extrabold text-[#0B2B5C] tracking-tight">
                Selamat Datang, {{ $userName }}!
            </h1>
            <p class="text-sm text-slate-600 mt-1 leading-relaxed">
                {{ $subtitle }}
            </p>
        </div>
        <div class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-[#0B2B5C] bg-sky-50 border border-sky-200/80 px-4 py-2 rounded-full shadow-xs self-start sm:self-auto">
            <i data-lucide="calendar" class="w-4 h-4 text-sky-500"></i>
            <span>{{ \Carbon\Carbon::parse($today)->translatedFormat('l, d F Y') }}</span>
        </div>
    </div>

    {{-- Top 4 Summary Cards (Clean SaaS Blue/Coral/Indigo Style) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-sky-50 text-sky-600 flex items-center justify-center shrink-0 border border-sky-100">
                <i data-lucide="users" class="w-5 h-5"></i>
            </div>
            <div>
                <span class="block text-xs sm:text-sm font-medium text-slate-500">{{ $primaryCardLabel ?? 'Total Kunjungan' }}</span>
                <span class="block text-2xl font-extrabold text-[#0B2B5C] leading-tight mt-0.5">{{ $primaryCardValue ?? $stats['totalKunjungan'] }}</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-100">
                <i data-lucide="baby" class="w-5 h-5"></i>
            </div>
            <div>
                <span class="block text-xs sm:text-sm font-medium text-slate-500">Balita</span>
                <span class="block text-2xl font-extrabold text-[#0B2B5C] leading-tight mt-0.5">{{ $stats['balita'] }}</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-rose-50 text-rose-500 flex items-center justify-center shrink-0 border border-rose-100">
                <i data-lucide="heart-handshake" class="w-5 h-5"></i>
            </div>
            <div>
                <span class="block text-xs sm:text-sm font-medium text-slate-500">Ibu Hamil</span>
                <span class="block text-2xl font-extrabold text-[#0B2B5C] leading-tight mt-0.5">{{ $stats['ibuHamil'] }}</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0 border border-indigo-100">
                <i data-lucide="user-check" class="w-5 h-5"></i>
            </div>
            <div>
                <span class="block text-xs sm:text-sm font-medium text-slate-500">Lansia</span>
                <span class="block text-2xl font-extrabold text-[#0B2B5C] leading-tight mt-0.5">{{ $stats['lansia'] }}</span>
            </div>
        </div>
    </div>

    {{-- Middle Row: Area/Line Chart + Donut Chart (Matching Reference Proportions) --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-7 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col justify-between">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <div class="flex items-center gap-2">
                    <span class="p-1.5 rounded-lg bg-sky-50 text-sky-600">
                        <i data-lucide="trending-up" class="w-4 h-4"></i>
                    </span>
                    <h2 class="text-base font-bold text-[#0B2B5C]">Grafik Kunjungan</h2>
                </div>
                <span class="text-xs font-medium text-slate-600 bg-slate-50 border border-slate-200 px-3 py-1 rounded-lg">
                    Tahun {{ date('Y') }}
                </span>
            </div>

            <div class="flex items-center justify-center gap-5 text-xs font-medium text-slate-600 mb-2">
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-sky-500"></span>
                    <span>Balita</span>
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-400"></span>
                    <span>Ibu Hamil</span>
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-indigo-500"></span>
                    <span>Lansia</span>
                </span>
            </div>

            <div class="w-full overflow-x-auto">
                <svg viewBox="0 0 540 185" class="w-full h-40 min-w-[420px]">
                    <defs>
                        <linearGradient id="skyAreaGrad" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#0EA5E9" stop-opacity="0.28"/>
                            <stop offset="100%" stop-color="#0EA5E9" stop-opacity="0.02"/>
                        </linearGradient>
                    </defs>

                    @for ($step = 0; $step <= 4; $step++)
                        @php
                            $yPos = 155 - ($step * 32.5);
                            $labelVal = (int) round(($yMax / 4) * $step);
                        @endphp
                        <line x1="35" y1="{{ $yPos }}" x2="525" y2="{{ $yPos }}" stroke="#e2e8f0" stroke-width="1" />
                        <text x="26" y="{{ $yPos + 4 }}" text-anchor="end" class="fill-slate-400 text-[10px]">{{ $labelVal }}</text>
                    @endfor

                    @foreach ($chartData['labels'] as $idx => $lbl)
                        @php $xPos = $xPositions[$idx] ?? 45; @endphp
                        <line x1="{{ $xPos }}" y1="25" x2="{{ $xPos }}" y2="155" stroke="#f1f5f9" stroke-width="1" />
                        <text x="{{ $xPos }}" y="175" text-anchor="middle" class="fill-slate-500 text-[10px] font-medium">{{ $lbl }}</text>
                    @endforeach

                    {{-- Soft Area Fill under Primary Series --}}
                    <polygon fill="url(#skyAreaGrad)" points="{{ $areaStr($ptsBalita) }}" />

                    <polyline fill="none" stroke="#0EA5E9" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" points="{{ $polylineStr($ptsBalita) }}" />
                    <polyline fill="none" stroke="#FB7185" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" points="{{ $polylineStr($ptsIbu) }}" />
                    <polyline fill="none" stroke="#6366F1" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" points="{{ $polylineStr($ptsLansia) }}" />

                    @foreach ($ptsBalita as $pt)
                        <circle cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}" r="4" fill="#0EA5E9" stroke="#ffffff" stroke-width="1.5">
                            <title>Balita: {{ $pt['val'] }}</title>
                        </circle>
                    @endforeach
                    @foreach ($ptsIbu as $pt)
                        <circle cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}" r="4" fill="#FB7185" stroke="#ffffff" stroke-width="1.5">
                            <title>Ibu Hamil: {{ $pt['val'] }}</title>
                        </circle>
                    @endforeach
                    @foreach ($ptsLansia as $pt)
                        <circle cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}" r="4" fill="#6366F1" stroke="#ffffff" stroke-width="1.5">
                            <title>Lansia: {{ $pt['val'] }}</title>
                        </circle>
                    @endforeach
                </svg>
            </div>
        </div>

        {{-- Distribusi Peserta (Donut Chart) --}}
        <div class="lg:col-span-5 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col justify-between">
            <div class="flex items-center gap-2 mb-4">
                <span class="p-1.5 rounded-lg bg-indigo-50 text-indigo-600">
                    <i data-lucide="pie-chart" class="w-4 h-4"></i>
                </span>
                <h2 class="text-base font-bold text-[#0B2B5C]">Distribusi Peserta</h2>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-6 my-auto py-2">
                <div class="relative w-36 h-36 shrink-0">
                    <svg viewBox="0 0 110 110" class="w-full h-full -rotate-90">
                        <circle cx="55" cy="55" r="40" fill="none" stroke="#f1f5f9" stroke-width="18" />
                        @if ($stats['totalKunjungan'] > 0)
                            <circle cx="55" cy="55" r="40" fill="none" stroke="#0EA5E9" stroke-width="18"
                                stroke-dasharray="{{ $lenBalita }} {{ $circ }}" stroke-dashoffset="{{ $offBalita }}" />
                            <circle cx="55" cy="55" r="40" fill="none" stroke="#FB7185" stroke-width="18"
                                stroke-dasharray="{{ $lenIbu }} {{ $circ }}" stroke-dashoffset="{{ $offIbu }}" />
                            <circle cx="55" cy="55" r="40" fill="none" stroke="#6366F1" stroke-width="18"
                                stroke-dasharray="{{ $lenLansia }} {{ $circ }}" stroke-dashoffset="{{ $offLansia }}" />
                        @endif
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-xl font-extrabold text-[#0B2B5C] leading-none">{{ $stats['totalKunjungan'] }}</span>
                        <span class="text-xs text-slate-500 font-medium mt-0.5">Total</span>
                    </div>
                </div>

                <div class="w-full max-w-[210px] space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-2 text-slate-600 font-medium">
                            <span class="w-2.5 h-2.5 rounded-full bg-sky-500"></span>
                            <span>Balita</span>
                        </span>
                        <span class="font-bold text-[#0B2B5C]">{{ $distribution['balita'] }}%</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-2 text-slate-600 font-medium">
                            <span class="w-2.5 h-2.5 rounded-full bg-rose-400"></span>
                            <span>Ibu Hamil</span>
                        </span>
                        <span class="font-bold text-[#0B2B5C]">{{ $distribution['ibuHamil'] }}%</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-2 text-slate-600 font-medium">
                            <span class="w-2.5 h-2.5 rounded-full bg-indigo-500"></span>
                            <span>Lansia</span>
                        </span>
                        <span class="font-bold text-[#0B2B5C]">{{ $distribution['lansia'] }}%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom Row: Aktivitas Terbaru + Status Meja --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-7 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <span class="p-1.5 rounded-lg bg-slate-100 text-[#0B2B5C]">
                        <i data-lucide="history" class="w-4 h-4"></i>
                    </span>
                    <h2 class="text-base font-bold text-[#0B2B5C]">Aktivitas Terbaru</h2>
                </div>
                <a href="{{ $activityLink }}" class="text-xs sm:text-sm font-semibold text-blue-600 hover:text-blue-800 inline-flex items-center gap-1">
                    <span>Lihat Semua</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($recentActivities as $item)
                    @php
                        $iconColor = match ($item->poli) {
                            'Balita' => 'bg-sky-50 text-sky-600',
                            'Ibu Hamil' => 'bg-rose-50 text-rose-500',
                            default => 'bg-indigo-50 text-indigo-600',
                        };
                        $iconName = match ($item->status) {
                            'Selesai' => 'check-circle-2',
                            'Sedang Diukur' => 'scale',
                            'Menunggu Bidan', 'Sedang Ditinjau' => 'stethoscope',
                            default => 'clock',
                        };
                    @endphp
                    <div class="py-3.5 first:pt-0 last:pb-0 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-9 h-9 rounded-full {{ $iconColor }} flex items-center justify-center shrink-0">
                                <i data-lucide="{{ $iconName }}" class="w-4 h-4"></i>
                            </span>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-slate-800 truncate leading-snug">
                                    {{ $item->status }}: {{ $item->pasien?->nama_pasien ?? '-' }}
                                    {{-- <span class="font-normal text-slate-500">({{ $item->poli }})</span> --}}
                                </p>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    No. Antrean {{ $item->no_antrian }}
                                </p>
                            </div>
                        </div>
                        <span class="text-xs font-medium text-slate-500 shrink-0">
                            {{ $item->tgl_kunjungan ? \Carbon\Carbon::parse($item->tgl_kunjungan)->translatedFormat('d M Y') : '-' }}
                        </span>
                    </div>
                @empty
                    <div class="py-6 text-center text-sm text-slate-400">
                        Belum ada aktivitas kunjungan tercatat.
                    </div>
                @endforelse
            </div>
        </div>

        <div class="lg:col-span-5 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <span class="p-1.5 rounded-lg bg-sky-50 text-sky-600">
                            <i data-lucide="bell" class="w-4 h-4"></i>
                        </span>
                        <h2 class="text-base font-bold text-[#0B2B5C]">{{ $statusPanelTitle }}</h2>
                    </div>
                    <a href="{{ $statusPanelLink }}" class="text-xs sm:text-sm font-semibold text-blue-600 hover:text-blue-800 inline-flex items-center gap-1">
                        <span>{{ $statusPanelLinkText }}</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>

                <div class="divide-y divide-slate-100">
                    @foreach ($statusItems as $stItem)
                        <div class="py-3.5 first:pt-0 last:pb-0 flex items-start justify-between gap-3">
                            <div class="flex items-start gap-2.5">
                                <span class="w-2.5 h-2.5 rounded-full {{ $stItem['dotClass'] }} mt-1.5 shrink-0"></span>
                                <div>
                                    <p class="text-sm font-semibold text-slate-800 leading-snug">{{ $stItem['title'] }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">{{ $stItem['desc'] }}</p>
                                </div>
                            </div>
                            <span class="text-xs sm:text-sm font-bold {{ $stItem['valueClass'] }} shrink-0">{{ $stItem['value'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
