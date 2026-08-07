@extends('layouts.app')

@section('title', 'Dashboard - TechZone POS')
@section('page-title', 'Dashboard')

@section('content')
<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(16, 185, 129, 0.15); color: var(--success);">
            <i class="fas fa-dollar-sign"></i>
        </div>
        <div class="stat-content">
            <h3>Total Penjualan</h3>
            <div class="value">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</div>
            <div class="change positive">
                <i class="fas fa-arrow-up"></i> +12.5% dari bulan lalu
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(59, 130, 246, 0.15); color: var(--primary);">
            <i class="fas fa-shopping-bag"></i>
        </div>
        <div class="stat-content">
            <h3>Total Pesanan</h3>
            <div class="value">{{ $totalPesanan }}</div>
            <div class="change positive">
                <i class="fas fa-arrow-up"></i> +8.2% dari bulan lalu
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(245, 158, 11, 0.15); color: var(--warning);">
            <i class="fas fa-box"></i>
        </div>
        <div class="stat-content">
            <h3>Total Produk</h3>
            <div class="value">{{ $totalProduk }}</div>
            <div class="change positive">
                <i class="fas fa-plus"></i> +3 produk baru
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(139, 92, 246, 0.15); color: #8b5cf6;">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-content">
            <h3>Total Pelanggan</h3>
            <div class="value">{{ $totalPelanggan }}</div>
            <div class="change positive">
                <i class="fas fa-plus"></i> +5 pelanggan baru
            </div>
        </div>
    </div>
</div>

<!-- Stock Alert -->
@if(isset($produkStokHabis) && ($produkStokHabis->count() > 0 || $produkStokMenipis->count() > 0))
<div class="card-custom" style="border-left: 4px solid var(--danger);">
    <h3 style="color: var(--danger); margin-bottom: 20px; font-size: 1.1rem; font-weight: 700;">
        <i class="fas fa-exclamation-triangle"></i> Peringatan Stok
    </h3>
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 12px;">
        @if($produkStokHabis->count() > 0)
            @foreach($produkStokHabis as $produk)
            <div style="background: rgba(239, 68, 68, 0.1); padding: 14px; border-radius: 10px; border: 1px solid rgba(239, 68, 68, 0.3);">
                <div style="font-weight: 600; color: white; margin-bottom: 6px; font-size: 0.9rem;">{{ $produk->nama }}</div>
                <div style="color: var(--danger); font-size: 0.82rem; font-weight: 600;">
                    <i class="fas fa-times-circle"></i> Stok: 0
                </div>
            </div>
            @endforeach
        @endif
        @if($produkStokMenipis->count() > 0)
            @foreach($produkStokMenipis as $produk)
            <div style="background: rgba(245, 158, 11, 0.1); padding: 14px; border-radius: 10px; border: 1px solid rgba(245, 158, 11, 0.3);">
                <div style="font-weight: 600; color: white; margin-bottom: 6px; font-size: 0.9rem;">{{ $produk->nama }}</div>
                <div style="color: var(--warning); font-size: 0.82rem; font-weight: 600;">
                    <i class="fas fa-exclamation-circle"></i> Stok: {{ $produk->stok }}
                </div>
            </div>
            @endforeach
        @endif
    </div>
</div>
@endif

<!-- Charts -->
<div class="grid-2">
    <div class="card-custom">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
            <h3 style="color: white; margin: 0; font-size: 1.2rem; font-weight: 700;">
                <i class="fas fa-chart-line" style="color: var(--primary); margin-right: 10px;"></i>
                Grafik Penjualan 7 Hari Terakhir
            </h3>
            <span style="color: var(--text-muted); font-size: 0.85rem;">
                <i class="fas fa-calendar"></i> {{ now()->format('d M Y') }}
            </span>
        </div>
        <div class="chart-container">
            <canvas id="salesChart"></canvas>
        </div>
    </div>

    <div class="card-custom">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
            <h3 style="color: white; margin: 0; font-size: 1.2rem; font-weight: 700;">
                <i class="fas fa-chart-pie" style="color: var(--success); margin-right: 10px;"></i>
                Kategori Terlaris
            </h3>
            <span style="color: var(--text-muted); font-size: 0.85rem;">
                <i class="fas fa-boxes"></i> {{ $kategoriTerlaris->count() }} kategori
            </span>
        </div>
        <div class="chart-container">
            <canvas id="categoryChart"></canvas>
        </div>
    </div>
</div>

<style>
    /* Stats Card dengan Icon */
    .stat-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 24px;
        display: flex;
        gap: 20px;
        align-items: flex-start;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        border-color: var(--border-light);
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);
    }

    .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .stat-content {
        flex: 1;
    }

    .stat-content h3 {
        color: var(--text-muted);
        font-size: 0.82rem;
        font-weight: 600;
        margin-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stat-content .value {
        font-size: 1.9rem;
        font-weight: 800;
        color: white;
        margin-bottom: 8px;
        letter-spacing: -0.5px;
        line-height: 1;
    }

    .stat-content .change {
        font-size: 0.78rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .change.positive {
        color: var(--success);
    }

    .change.negative {
        color: var(--danger);
    }

    /* Chart Header */
    .card-custom h3 {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .stat-card {
            flex-direction: column;
        }
        
        .stat-icon {
            width: 48px;
            height: 48px;
            font-size: 1.2rem;
        }
        
        .stat-content .value {
            font-size: 1.5rem;
        }
    }
</style>
@endsection

@push('scripts')
<script>
    // Grafik Penjualan 7 Hari
    const salesCtx = document.getElementById('salesChart').getContext('2d');
    
    // Gradient untuk line chart
    const gradientSales = salesCtx.createLinearGradient(0, 0, 0, 400);
    gradientSales.addColorStop(0, 'rgba(16, 185, 129, 0.3)');
    gradientSales.addColorStop(1, 'rgba(16, 185, 129, 0)');
    
    new Chart(salesCtx, {
        type: 'line',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Penjualan (Rp)',
                data: @json($chartData),
                borderColor: '#10b981',
                backgroundColor: gradientSales,
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#10b981',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 6,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(13, 13, 20, 0.95)',
                    titleColor: '#fff',
                    bodyColor: '#94a3b8',
                    borderColor: '#1a1a24',
                    borderWidth: 1,
                    padding: 12,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: '#475569',
                        font: {
                            size: 11
                        },
                        callback: function(value) {
                            return 'Rp ' + (value / 1000000).toFixed(0) + 'jt';
                        }
                    },
                    grid: {
                        color: 'rgba(26, 26, 36, 0.5)',
                        drawBorder: false
                    },
                    border: {
                        display: false
                    }
                },
                x: {
                    ticks: {
                        color: '#475569',
                        font: {
                            size: 11
                        }
                    },
                    grid: {
                        display: false
                    },
                    border: {
                        display: false
                    }
                }
            }
        }
    });

    // Grafik Kategori Terlaris - WARNA BERBEDA UNTUK SETIAP KATEGORI
    const categoryCtx = document.getElementById('categoryChart').getContext('2d');
    
    // Array warna berbeda untuk setiap kategori (15 warna unik)
    const categoryColors = [
        '#3b82f6', // Biru - Laptop
        '#10b981', // Hijau - Mouse
        '#f59e0b', // Kuning - Keyboard
        '#ef4444', // Merah - Monitor
        '#8b5cf6', // Ungu - Storage
        '#06b6d4', // Cyan - RAM
        '#ec4899', // Pink - Headset
        '#84cc16', // Lime - Webcam
        '#f97316', // Orange - Printer
        '#14b8a6', // Teal - Network
        '#6366f1', // Indigo - Processor
        '#eab308', // Yellow - VGA/GPU
        '#a855f7', // Purple - Motherboard
        '#0ea5e9', // Sky - PSU
        '#d946ef'  // Fuchsia - Casing
    ];
    
    new Chart(categoryCtx, {
        type: 'doughnut',
        data: {
            labels: @json($kategoriTerlaris->pluck('nama')),
            datasets: [{
                data: @json($kategoriTerlaris->pluck('total_terjual')),
                backgroundColor: categoryColors.slice(0, @json($kategoriTerlaris->count())),
                borderColor: '#0d0d14',
                borderWidth: 3,
                hoverOffset: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: '#94a3b8',
                        padding: 15,
                        font: {
                            size: 11,
                            weight: '600'
                        },
                        usePointStyle: true,
                        pointStyle: 'circle',
                        boxWidth: 8,
                        boxHeight: 8
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(13, 13, 20, 0.95)',
                    titleColor: '#fff',
                    bodyColor: '#94a3b8',
                    borderColor: '#1a1a24',
                    borderWidth: 1,
                    padding: 12,
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ' + context.parsed + ' unit';
                        }
                    }
                }
            }
        }
    });
</script>
@endpush