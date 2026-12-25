@extends('layouts.app')

@section('title', 'Dashboard Bidan — PosyanduCare')

@section('content')
@include('components.dashboard-overview', [
    'roleTitle' => 'Dashboard Bidan',
    'heroButtonText' => 'Buka Daftar Pemeriksaan',
    'subtitle' => '',
    'primaryCardValue' => $stats['totalKunjungan'],
    'primaryCardLabel' => 'Total Kunjungan',
    'statusPanelTitle' => 'Status Meja Pemeriksaan Bidan',
    'statusPanelLink' => route('bidan.pemeriksaan'),
    'statusPanelLinkText' => 'Lihat Pemeriksaan',
    'activityLink' => route('bidan.riwayat'),
    'statusItems' => [
        [
            'dotClass' => 'bg-purple-500',
            'title' => 'Menunggu Bidan',
            'desc' => 'Pasien selesai diukur Kader 2, siap diperiksa.',
            'value' => $stats['menungguBidan'] . ' Pasien',
            'valueClass' => 'text-purple-600',
        ],
        [
            'dotClass' => 'bg-blue-500',
            'title' => 'Sedang Ditinjau',
            'desc' => 'Pasien sedang dalam konsultasi & pencatatan SOAP.',
            'value' => $stats['sedangDitinjau'] . ' Pasien',
            'valueClass' => 'text-blue-600',
        ],
        [
            'dotClass' => 'bg-emerald-600',
            'title' => 'Selesai Hari Ini',
            'desc' => 'Pasien yang telah tuntas diperiksa hari ini.',
            'value' => $stats['selesaiHariIni'] . ' Pasien',
            'valueClass' => 'text-emerald-700',
        ],
        [
            'dotClass' => 'bg-slate-500',
            'title' => 'Total Riwayat Rekam',
            'desc' => 'Keseluruhan catatan pemeriksaan tersimpan.',
            'value' => $stats['totalSelesai'] . ' Catatan',
            'valueClass' => 'text-slate-700',
        ],
    ],
])
@endsection
