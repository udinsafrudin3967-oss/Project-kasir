@extends('layouts.app')

@section('title', 'Laporan Penjualan - TechZone POS')
@section('page-title', 'Laporan Penjualan')

@section('content')
<div class="card" style="max-width: 600px;">
    <div class="card-header">
        <h2>Export Laporan Penjualan</h2>
    </div>
    <div style="padding: 30px;">
        <form action="{{ route('laporan.export.excel') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="start_date">Tanggal Mulai</label>
                <input type="date" 
                       name="start_date" 
                       id="start_date" 
                       class="form-control" 
                       value="{{ old('start_date', date('Y-m-01')) }}" 
                       required>
                @error('start_date')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="end_date">Tanggal Akhir</label>
                <input type="date" 
                       name="end_date" 
                       id="end_date" 
                       class="form-control" 
                       value="{{ old('end_date', date('Y-m-d')) }}" 
                       required>
                @error('end_date')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                <i class="fas fa-file-excel"></i> Download Excel
            </button>
        </form>

        <div style="margin-top: 30px; padding: 20px; background: rgba(16, 185, 129, 0.1); border-radius: 10px; border-left: 4px solid #10b981;">
            <p style="color: #10b981; margin: 0;">
                <i class="fas fa-info-circle"></i> 
                <strong>Info:</strong> Laporan akan di-export dalam format Excel (.xlsx) dengan data transaksi sesuai rentang tanggal yang dipilih.
            </p>
        </div>
    </div>
</div>
@endsection