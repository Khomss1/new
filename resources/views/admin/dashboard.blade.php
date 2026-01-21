@extends('layouts.app')


@section('title', 'Dashboard Overview')

@section('page-title', 'Dashboard Overview')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <!-- Total BP -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm font-medium text-gray-500">Total Badan Publik</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-1">{{ $stats->total_bp ?? 0 }}</h3>
            </div>
            <div class="p-3 bg-blue-50 rounded-lg text-blue-900">
                <i class="ph ph-buildings text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Sudah Mengisi -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm font-medium text-gray-500">Sudah Mengisi</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-1">{{ $stats->filled ?? 0 }}</h3>
            </div>
            <div class="p-3 bg-green-50 rounded-lg text-green-600">
                <i class="ph ph-check-circle text-2xl"></i>
            </div>
        </div>
        
    </div>

    <!-- More cards... -->
</div>

<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white p-6 rounded-xl shadow-sm">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Statistik Tahunan</h3>
        <canvas id="kepatuhanChart"></canvas>
    </div>
</div>


@endsection

@push('scripts')
    <script>
        // Chart JS Logic
        const ctx = document.getElementById('kepatuhanChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['2024', '2025', '2026'],
                datasets: [{
                    label: 'Kepatuhan',
                    data: [80, 85, 91],
                    borderColor: '#1e3a8a',
                    backgroundColor: 'rgba(30, 58, 138, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            }
        });
    </script>
@endpush

    
