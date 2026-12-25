@extends('layouts.app')

@section('title', 'Dashboard Kader 1 — PosyanduCare')

@section('content')
@include('components.dashboard-overview', [
    'roleTitle' => 'Dashboard Kader 1',
    'heroButtonText' => 'Lihat Antrean Hari Ini',
    'subtitle' => '',
    'primaryCardValue' => $totalPasien,
    'primaryCardLabel' => 'Total Pasien Terdaftar',
    'statusPanelTitle' => 'Status Meja Pendaftaran',
    'statusPanelLink' => route('kader1.antrean'),
    'statusPanelLinkText' => 'Kelola Antrean',
    'activityLink' => route('kader1.antrean'),
    'statusItems' => [
        [
            'dotClass' => 'bg-amber-500',
            'title' => 'Menunggu Pengukuran',
            'desc' => 'Pasien baru terdaftar, menunggu dipanggil ke Meja 2.',
            'value' => $stats['menungguPengukuran'] . ' Pasien',
            'valueClass' => 'text-amber-600',
        ],
        [
            'dotClass' => 'bg-blue-500',
            'title' => 'Sedang Diproses',
            'desc' => 'Pasien sedang dalam tahap pengukuran atau konsultasi.',
            'value' => $stats['sedangDiproses'] . ' Pasien',
            'valueClass' => 'text-blue-600',
        ],
        [
            'dotClass' => 'bg-emerald-600',
            'title' => 'Kunjungan Selesai',
            'desc' => 'Seluruh rangkaian layanan posyandu telah selesai.',
            'value' => $stats['selesai'] . ' Pasien',
            'valueClass' => 'text-emerald-700',
        ],
        [
            'dotClass' => 'bg-rose-500',
            'title' => 'Kunjungan Dibatalkan',
            'desc' => 'Antrean yang dibatalkan pada sesi layanan.',
            'value' => $stats['batal'] . ' Pasien',
            'valueClass' => 'text-rose-600',
        ],
    ],
])
@endsection
