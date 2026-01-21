@extends('layouts.bp')

@section('title', 'Dashboard Badan Publik')

@section('content')
<div class="bg-white overflow-hidden shadow rounded-lg border border-gray-200">
    <div class="px-4 py-5 sm:p-6">
        <h3 class="text-lg leading-6 font-medium text-gray-900">Halo, {{ Auth::user()->name }}</h3>
        <div class="mt-2 max-w-xl text-sm text-gray-500">
            Silakan lengkapi data kuesioner Monitoring dan Evaluasi KI Sumbar.
        </div>
        
        <div class="mt-5 grid grid-cols-2 gap-4">
            <div class="bg-blue-50 p-4 rounded border border-blue-100">
                <span class="text-sm font-semibold text-blue-800">Status Pengisian</span>
                <div class="text-2xl font-bold text-blue-900 mt-2">
                    {{ $answeredCount }} / {{ $questionCount }}
                </div>
            </div>
        </div>

        <<!-- Bagian Status / Tombol -->
<!-- Ganti bagian Status / Tombol -->
<!-- Ganti bagian Status / Tombol -->
<div class="mt-8">
    @if(Auth::user()->status === 'Dikembalikan')
        <!-- STATUS DIKEMBALIKAN -->
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-4">
            <h4 class="font-bold text-red-800">Kuesioner Dikembalikan untuk Revisi</h4>
            <p class="text-sm text-gray-700">Catatan Admin: {{ Auth::user()->catatan_pengembalian ?? '-' }}</p>
        </div>

        <!-- TOMBOL EDIT / PERBAIKI -->
        <a href="{{ route('bp.kuesioner') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-orange-600 hover:bg-orange-700">
            <i class="ph ph-pencil-simple mr-2"></i> Edit / Perbaiki Kuesioner
        </a>
    
    @elseif(Auth::user()->status === 'Menunggu Verifikasi')
        <div class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-yellow-500 cursor-default">
            <i class="ph ph-hourglass mr-2 animate-spin"></i> Menunggu Verifikasi Admin
        </div>
    
    @elseif(Auth::user()->status === 'Masa Sanggah')
        <div class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 cursor-default">
            <i class="ph ph-check-circle mr-2"></i> Sudah Diverifikasi (Masa Sanggah)
        </div>
    
    @else
        <a href="{{ route('bp.kuesioner') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-900 hover:bg-blue-800">
            <i class="ph ph-pencil-simple mr-2"></i> Isi Kuesioner
        </a>
    @endif
</div>
    </div>
</div>
<!-- Bagian Status & Tombol Aksi -->
<div class="mt-8">
    @if(Auth::user()->status === 'Dikembalikan')
        <!-- STATUS: DIKEMBALIKAN (ORANGE - BISA DIKLIK) -->
        <div class="bg-orange-50 border-l-4 border-orange-500 p-4 mb-4 flex items-center">
            <i class="ph ph-arrow-u-up-left text-orange-500 text-2xl mr-3"></i>
            <div>
                <h4 class="font-bold text-orange-800">Dikembalikan untuk Revisi</h4>
                <p class="text-sm text-orange-700">Silakan perbaiki jawaban sesuai catatan admin.</p>
            </div>
        </div>
        <a href="{{ route('bp.kuesioner') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-orange-600 hover:bg-orange-700">
            <i class="ph ph-pencil-simple mr-2"></i> Revisi Kuesioner
        </a>

    @elseif(Auth::user()->status === 'Terverifikasi')
        <!-- STATUS: TERVERIFIKASI (HIJAU - SELESAI & TERKUNCI) -->
        <div class="bg-green-600 text-white p-6 rounded-lg shadow-md flex items-center">
            <i class="ph ph-check-circle text-4xl mr-4"></i>
            <div>
                <h4 class="font-bold text-xl">Kuesioner Terverifikasi</h4>
                <p class="text-sm opacity-90">Proses penilaian Anda telah selesai. Nilai akhir telah ditetapkan oleh Verifikator.</p>
            </div>
        </div>
        <!-- TOMBOL EDIT HILANG (Status Selesai) -->
        

    @elseif(in_array(Auth::user()->status, ['Menunggu Verifikasi', 'Telah Diperbaiki']))
        <!-- STATUS: MENUNGGU / DIKIRIM (KUNING - TERKUNCI) -->
        <div class="bg-yellow-500 text-white p-6 rounded-lg shadow-md flex items-center">
            <i class="ph ph-hourglass text-4xl mr-4 animate-spin"></i>
            <div>
                <h4 class="font-bold text-xl">Sedang Diproses</h4>
                <p class="text-sm opacity-90">Kuesioner sedang ditinjau oleh Verifikator. Form dikunci sementara.</p>
            </div>
        </div>
        <!-- TOMBOL EDIT HILANG -->
        <div class="mt-2 text-center text-sm text-yellow-800 font-semibold">
            Silakan tunggu hasil verifikasi.
        </div>

    @elseif(Auth::user()->status === 'Masa Sanggah')
        <!-- STATUS: MASA SANGGAH (BIRU - SELESAI & TERKUNCI) -->
        <div class="bg-blue-700 text-white p-6 rounded-lg shadow-md flex items-center">
            <i class="ph ph-files text-4xl mr-4"></i>
            <div>
                <h4 class="font-bold text-xl">Masa Sanggah Berakhir</h4>
                <p class="text-sm opacity-90">Kuesioner telah diverifikasi. Status Anda saat ini adalah Masa Sanggah.</p>
            </div>
        </div>
        <!-- TOMBOL EDIT HILANG -->
        <div class="mt-2 text-center text-sm text-blue-800 font-semibold">
            Kuesioner tidak dapat diubah.
        </div>

    @else
        <!-- STATUS DEFAULT (BELUM MENGISI) -->
        <a href="{{ route('bp.kuesioner') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-900 hover:bg-blue-800">
            <i class="ph ph-pencil-simple mr-2"></i> Isi Kuesioner
        </a>
    @endif
</div>
@endsection