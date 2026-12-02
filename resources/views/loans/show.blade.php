@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h1 style="margin: 0;">Detail Peminjaman</h1>
        <a href="{{ route('loans.index') }}" class="btn btn-secondary">&larr; Kembali ke Daftar</a>
    </div>

    <div style="background: #fff; padding: 32px; border-radius: 8px; border: 1px solid #e5e7eb; margin-bottom: 32px;">
        <table style="margin-top: 0; border: none; box-shadow: none;">
            <tbody>
                <tr>
                    <td style="width: 30%; background: #f8fafc; font-weight: bold; border: none; border-bottom: 1px solid #e5e7eb;">Anggota</td>
                    <td style="border: none; border-bottom: 1px solid #e5e7eb;">{{ $loan['member']['nama'] }} ({{ $loan['member']['nim'] }})</td>
                </tr>
                <tr>
                    <td style="background: #f8fafc; font-weight: bold; border: none; border-bottom: 1px solid #e5e7eb;">Petugas</td>
                    <td style="border: none; border-bottom: 1px solid #e5e7eb;">{{ $loan['user']['name'] }}</td>
                </tr>
                <tr>
                    <td style="background: #f8fafc; font-weight: bold; border: none; border-bottom: 1px solid #e5e7eb;">Tanggal Pinjam</td>
                    <td style="border: none; border-bottom: 1px solid #e5e7eb;">{{ $loan['tanggal_pinjam'] }}</td>
                </tr>
                <tr>
                    <td style="background: #f8fafc; font-weight: bold; border: none; border-bottom: 1px solid #e5e7eb;">Tanggal Kembali</td>
                    <td style="border: none; border-bottom: 1px solid #e5e7eb;">{{ $loan['tanggal_kembali'] }}</td>
                </tr>
                <tr>
                    <td style="background: #f8fafc; font-weight: bold; border: none; border-bottom: 1px solid #e5e7eb;">Tanggal Dikembalikan</td>
                    <td style="border: none; border-bottom: 1px solid #e5e7eb;">{{ $loan['tanggal_dikembalikan'] ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="background: #f8fafc; font-weight: bold; border: none;">Status</td>
                    <td style="border: none;">
                        @php
                            $badgeClass = match($loan['status']) {
                                'dikembalikan' => 'badge-dikembalikan',
                                'dipinjam' => 'badge-dipinjam',
                                'terlambat' => 'badge-terlambat',
                                default => 'badge-dipinjam',
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ ucfirst($loan['status']) }}</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <h2 style="font-size: 20px; margin-bottom: 12px;">Buku yang Dipinjam</h2>
    <div style="background: #fff; border-radius: 8px; overflow: hidden; border: 1px solid #e5e7eb;">
        <table style="margin-top: 0;">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Penulis</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($loan['loanItems'] as $item)
                    <tr>
                        <td>{{ $item['book']['judul'] }}</td>
                        <td>{{ $item['book']['penulis'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection