@extends('layouts.app')

@section('title', 'Data Badan Publik')

@section('page-title', 'Manajemen Data Badan Publik')

@section('content')
<!-- BAGIAN ATAS (SUB-LAYOUT: Filter & Pencarian) -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
    <div class="p-4">
        <form action="{{ route('admin.bp.index') }}" method="GET" class="flex flex-wrap items-end gap-4">
            
            <!-- 1. Pencarian -->
            <div class="flex-1 min-w-[300px]">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Cari BP</label>
                <input type="text" name="search" value="{{ request()->query('search') }}" 
                       class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 placeholder-gray-400" 
                       placeholder="Cari Nama atau NIPD...">
            </div>

            <!-- 2. Filter Kategori -->
            <div class="w-64">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Kategori</label>
                <select name="kelas" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Kategori</option>
                    @foreach($kelasList as $k)
                    <option value="{{ $k->id_kelas }}" {{ request()->kelas == $k->id_kelas ? 'selected' : '' }}>
                        {{ $k->nama_kelas }}
                    </option>
                    @endforeach
                </select>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex gap-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium shadow-sm flex items-center">
                    <i class="ph ph-magnifying-glass mr-2"></i> Cari
                </button>
                <a href="{{ route('admin.bp.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-md text-sm font-medium flex items-center">
                    <i class="ph ph-arrow-counter-clockwise mr-2"></i> Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- BAGIAN BAWAH (TABEL DATA) -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama BP</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status Kuesioner</th>
                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Nilai Akhir</th>
                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @foreach($bps as $bp)
            <tr class="hover:bg-gray-50 transition">
                <!-- Kolom Nama & Email -->
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-900">{{ $bp->name }}</div>
                    <div class="text-sm text-gray-500 text-xs">{{ $bp->email }}</div>
                </td>
                
                <!-- Kolom Kategori -->
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                        {{ $bp->kelas->nama_kelas ?? 'Belum ada kelas' }}
                    </span>
                </td>

                <!-- Kolom Status (Dengan Badge Warna) -->
                <td class="px-6 py-4 whitespace-nowrap text-center">
                    @if($bp->status === 'Belum Mengisi')
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-600 border border-gray-300">
                            <i class="ph ph-file-text mr-1"></i> Belum Mengisi
                        </span>
                    @elseif($bp->status === 'Sudah Mengisi' || $bp->status === 'Menunggu Verifikasi')
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 border border-yellow-200">
                            <i class="ph ph-clock mr-1 animate-spin"></i> {{ $bp->status }}
                        </span>
                    @elseif($bp->status === 'Dikembalikan' || $bp->status === 'Telah Diperbaiki')
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800 border border-red-200">
                            <i class="ph ph-arrow-u-up-left mr-1"></i> {{ $bp->status }}
                        </span>
                    @elseif($br->status === 'Terverifikasi')
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 border border-green-200">
                            <i class="ph ph-check-circle mr-1"></i> Terverifikasi
                        </span>
                    @else
                        <span class="text-gray-400 text-xs">{{ $bp->status }}</span>
                    @endif
                </td>

                <!-- Kolom Nilai Akhir -->
                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-bold text-gray-800">
                    @if($bp->status === 'Terverifikasi')
                        {{ round($bp->total_score, 2) }}
                    @else
                        -
                    @endif
                </td>

                <!-- Kolom Aksi -->
                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                    <a href="{{ route('admin.bp.detail', $bp->id) }}" 
                       class="text-blue-600 hover:text-blue-900 font-bold border-b-2 border-transparent hover:border-blue-500 pb-0.5 transition-all">
                        Lihat Detail
                    </a>
                    <a href="#" 
                       class="text-red-600 hover:text-red-800 ml-3 border-l-2 border-transparent hover:border-red-500 pl-3">
                        Hapus
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-10 text-center">
                    <div class="flex flex-col items-center justify-center">
                        <i class="ph ph-folder-open text-4xl text-gray-300 mb-2"></i>
                        <p class="text-gray-500 text-sm">Belum ada data Badan Publik.</p>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
    
    <!-- Pagination -->
    @if($bps->hasPages())
    <div class="mt-6 flex justify-center">
        {{ $bps->appends() }}
    </div>
    @endif
</div>
@endsection