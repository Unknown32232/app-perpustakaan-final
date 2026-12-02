@extends('layouts.app')

@section('title', 'Laporan Peminjaman')

@section('content')
    <div style="margin-bottom: 24px;">
        <h1 style="margin: 0 0 8px 0;">Laporan Peminjaman</h1>
        <p style="color: #64748b; font-size: 14px; margin: 0;">Data diambil langsung dari <code>GET /api/loans</code>, bukan query database langsung.</p>
    </div>

    <div style="background: #fff; border-radius: 8px; overflow: hidden; border: 1px solid #e5e7eb;">
        <table style="margin-top: 0;">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Anggota</th>
                    <th>Petugas</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($loans as $loan)
                    <tr>
                        <td>{{ $loan['id'] }}</td>
                        <td>{{ $loan['member']['nama'] }}</td>
                        <td>{{ $loan['petugas']['name'] }}</td>
                        <td>
                            @foreach ($loan['books'] as $book)
                                {{ $book['judul'] }}@if (!$loop->last), @endif
                            @endforeach
                        </td>
                        <td>{{ $loan['tanggal_pinjam'] }}</td>
                        <td>{{ $loan['tanggal_kembali'] }}</td>
                        <td>
                            @php
                                $statusClass = match(strtolower($loan['status'])) {
                                    'dikembalikan' => 'badge-dikembalikan',
                                    'dipinjam' => 'badge-dipinjam',
                                    'terlambat' => 'badge-terlambat',
                                    default => 'badge-dipinjam',
                                };
                            @endphp
                            <span class="badge {{ $statusClass }}">{{ ucfirst($loan['status']) }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: #6b7280; padding: 24px;">Belum ada data peminjaman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($meta && $meta['last_page'] > 1)
        <div class="custom-pagination" style="margin-top: 24px;">
            <nav>
                <div>
                    @if ($meta['current_page'] > 1)
                        <a href="{{ route('loans.report', ['page' => $meta['current_page'] - 1]) }}">&laquo; Sebelumnya</a>
                    @endif
                </div>
                <span style="border: none; background: none; color: #64748b; font-weight: 500;">
                    Halaman {{ $meta['current_page'] }} dari {{ $meta['last_page'] }}
                </span>
                <div>
                    @if ($meta['current_page'] < $meta['last_page'])
                        <a href="{{ route('loans.report', ['page' => $meta['current_page'] + 1]) }}">Selanjutnya &raquo;</a>
                    @endif
                </div>
            </nav>
        </div>
    @endif
@endsection