@extends('layouts.app')

@section('title', 'Dashboard - TechZone POS')
@section('page-title', 'Dashboard')

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <h3>Total Penjualan</h3>
        <div class="value">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</div>
        <div class="change">+12.5% dari bulan lalu</div>
    </div>
    <div class="stat-card">
        <h3>Total Pesanan</h3>
        <div class="value">{{ $totalPesanan }}</div>
        <div class="change">+8.2% dari bulan lalu</div>
    </div>
    <div class="stat-card">
        <h3>Total Produk</h3>
        <div class="value">{{ $totalProduk }}</div>
        <div class="change">+3 produk baru</div>
    </div>
    <div class="stat-card">
        <h3>Total Pelanggan</h3>
        <div class="value">{{ $totalPelanggan }}</div>
        <div class="change">+5 pelanggan baru</div>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <h2>Grafik Penjualan 7 Hari Terakhir</h2>
        </div>
        <div class="chart-container">
            <canvas id="salesChart"></canvas>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Kategori Terlaris</h2>
        </div>
        <div class="chart-container">
            <canvas id="categoryChart"></canvas>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Sales Chart
    const salesCtx = document.getElementById('salesChart').getContext('2d');
    new Chart(salesCtx, {
        type: 'line',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Penjualan (Rp)',
                data: @json($chartData),
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: '#9ca3af',
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    },
                    grid: {
                        color: '#2d3748'
                    }
                },
                x: {
                    ticks: {
                        color: '#9ca3af'
                    },
                    grid: {
                        color: '#2d3748'
                    }
                }
            }
        }
    });

    // Category Chart
    const categoryCtx = document.getElementById('categoryChart').getContext('2d');
    new Chart(categoryCtx, {
        type: 'doughnut',
        data: {
            labels: @json($kategoriTerlaris->pluck('nama')),
            datasets: [{
                data: @json($kategoriTerlaris->pluck('total_terjual')),
                backgroundColor: [
                    '#10b981',
                    '#3b82f6',
                    '#f59e0b',
                    '#ef4444',
                    '#8b5cf6'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: '#e5e7eb',
                        padding: 20
                    }
                }
            }
        }
    });
</script>
@endpush