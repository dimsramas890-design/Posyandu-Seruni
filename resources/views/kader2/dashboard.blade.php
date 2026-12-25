@extends('layouts.app')

@section('title', 'Dashboard Kader 2 — PosyanduCare')

@section('content')
@include('components.dashboard-overview', [
    'roleTitle' => 'Dashboard Kader 2',
    'heroButtonText' => 'Buka Antrean Pengukuran',
    'subtitle' => '',
    'primaryCardValue' => $stats['totalKunjungan'],
    'primaryCardLabel' => 'Total Kunjungan',
    'statusPanelTitle' => 'Status Meja Pengukuran',
    'statusPanelLink' => route('kader2.antrean'),
    'statusPanelLinkText' => 'Lihat Antrean',
    'activityLink' => route('kader2.antrean'),
    'statusItems' => [
        [
            'dotClass' => 'bg-amber-500',
            'title' => 'Menunggu Pengukuran',
            'desc' => 'Pasien dalam antrean menuju Meja 2.',
            'value' => $stats['menungguPengukuran'] . ' Pasien',
            'valueClass' => 'text-amber-600',
        ],
        [
            'dotClass' => 'bg-blue-500',
            'title' => 'Sedang Diukur',
            'desc' => 'Proses penimbangan & vital sign aktif.',
            'value' => $stats['sedangDiukur'] . ' Pasien',
            'valueClass' => 'text-blue-600',
        ],
        [
            'dotClass' => 'bg-emerald-600',
            'title' => 'Diteruskan ke Bidan',
            'desc' => 'Pengukuran selesai, menunggu pemeriksaan bidan.',
            'value' => $stats['menungguBidan'] . ' Pasien',
            'valueClass' => 'text-emerald-700',
        ],
        [
            'dotClass' => 'bg-purple-500',
            'title' => 'Pemeriksaan Selesai',
            'desc' => 'Seluruh tahapan posyandu telah tuntas.',
            'value' => $stats['selesai'] . ' Pasien',
            'valueClass' => 'text-purple-600',
        ],
    ],
])
@endsection
