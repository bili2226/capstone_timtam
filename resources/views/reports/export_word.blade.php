@extends('layouts.app')
<!-- This file is intended to be used for Word export, but we won't extend the main layout to avoid extra styles -->
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Inventaris</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 30px; }
        .section-title { font-size: 16px; font-weight: bold; margin-top: 20px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Inventaris</h1>
        <p>Dibuat Pada : {{ date('d F Y') }}</p>
    </div>

    <!-- Ringkasan Inventaris -->
    <div class="section-title">Ringkasan Inventaris</div>
    <table>
        <thead>
            <tr>
                <th>Metrik</th>
                <th>Nilai</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Total Item Sparepart</td>
                <td>{{ $totalSpareparts }}</td>
            </tr>
            <tr>
                <td>Total Stok</td>
                <td>{{ $totalStock }}</td>
            </tr>
            <tr>
                <td>Nilai Inventaris</td>
                <td>Rp {{ number_format($totalValue, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Kategori Sparepart -->
    <div class="section-title">Grafik Kategori</div>
    
    @if($chartImage)
    <div style="text-align: center; margin-bottom: 20px;">
        <!-- Debug Info -->
        <p style="font-size: 10px; color: #888;">Debug Path: {{ $chartImage }}</p>
        
        <!-- Variation 1: Standard URL Encoded (Current) -->
        <p>1. Encoded:</p>
        <img src="{{ $chartImage }}" width="400" height="300" /><br>

        <!-- Variation 2: Raw Path (No encoding, just slashes) -->
        @php
            $rawPath = str_replace('file:///', '', urldecode($chartImage));
        @endphp
        <p>2. Raw Path:</p>
        <img src="{{ $rawPath }}" width="400" height="300" /><br>

        <!-- Variation 3: Windows Backslashes -->
        @php
            $winPath = str_replace('/', '\\', $rawPath);
        @endphp
        <p>3. Windows Path:</p>
        <img src="{{ $winPath }}" width="400" height="300" />
    </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Kategori</th>
                <th>Jumlah Item</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $category)
            <tr>
                <td>{{ $category->category }}</td>
                <td>{{ $category->count }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
