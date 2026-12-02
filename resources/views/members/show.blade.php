@extends('layouts.app')

@section('title', 'Detail Anggota')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h1 style="margin: 0;">Detail Anggota</h1>
        <a href="{{ route('members.index') }}" class="btn btn-secondary">&larr; Kembali ke Daftar</a>
    </div>

    {{-- Kotak Info Anggota --}}
    <div style="background: #fff; padding: 32px; border-radius: 8px; border: 1px solid #e5e7eb; margin-bottom: 32px;">
        <table style="margin-top: 0; border: none; box-shadow: none;">
            <tbody>
                <tr>
                    <td style="width: 30%; background: #f8fafc; font-weight: bold; border: none; border-bottom: 1px solid #e5e7eb;">Nama</td>
                    <td style="border: none; border-bottom: 1px solid #e5e7eb;">{{ $member['nama'] }}</td>
                </tr>
                <tr>
                    <td style="background: #f8fafc; font-weight: bold; border: none; border-bottom: 1px solid #e5e7eb;">NIM</td>
                    <td style="border: none; border-bottom: 1px solid #e5e7eb;">{{ $member['nim'] }}</td>
                </tr>
                <tr>
                    <td style="background: #f8fafc; font-weight: bold; border: none; border-bottom: 1px solid #e5e7eb;">Email</td>
                    <td style="border: none; border-bottom: 1px solid #e5e7eb;">{{ $member['email'] }}</td>
                </tr>
                <tr>
                    <td style="background: #f8fafc; font-weight: bold; border: none; border-bottom: 1px solid #e5e7eb;">Nomor Telepon</td>
                    <td style="border: none; border-bottom: 1px solid #e5e7eb;">{{ $member['nomor_telepon'] }}</td>
                </tr>
                <tr>
                    <td style="background: #f8fafc; font-weight: bold; border: none; border-bottom: 1px solid #e5e7eb;">Alamat</td>
                    <td style="border: none; border-bottom: 1px solid #e5e7eb;">{{ $member['alamat'] }}</td>
                </tr>
                <tr>
                    <td style="background: #f8fafc; font-weight: bold; border: none;">Status</td>
                    <td style="border: none;">
                        @if(strtolower($member['status']) == 'aktif')
                            <span class="badge badge-dikembalikan">Aktif</span>
                        @else
                            <span class="badge badge-terlambat">Nonaktif</span>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- Riwayat Peminjaman --}}
    <h2 style="font-size: 20px; margin-bottom: 12px;">Riwayat Peminjaman</h2>
    <p style="color: #6b7280; font-size: 14px; margin-bottom: 16px;">Daftar transaksi peminjaman yang dilakukan oleh anggota ini.</p>

    <div style="background: #fff; border-radius: 8px; overflow: hidden; border: 1px solid #e5e7eb;">
        <table style="margin-top: 0;">
            <thead>
                <tr>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Petugas</th>
                    <th>Buku</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($member['loans'] as $loan)
                    <tr>
                        <td>{{ $loan['tanggal_pinjam'] }}</td>
                        <td>{{ $loan['tanggal_kembali'] ?? '-' }}</td>
                        <td>{{ $loan['user']['name'] }}</td>
                        <td>
                            @foreach ($loan['loanItems'] as $item)
                                {{ $item['book']['judul'] }}@if (!$loop->last), @endif
                            @endforeach
                        </td>
                        <td>{{ ucfirst($loan['status']) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #6b7280; padding: 24px;">Anggota ini belum pernah meminjam buku.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection