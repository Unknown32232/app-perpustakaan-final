@extends('layouts.app')

@section('title', 'Daftar Peminjaman')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1 style="margin: 0;">Daftar Peminjaman</h1>
        <a href="{{ route('loans.create') }}" class="btn">+ Tambah Peminjaman</a>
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
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($loans as $loan)
                    <tr>
                        <td>{{ $loan['id'] }}</td>
                        <td>{{ $loan['member']['nama'] }}</td>
                        <td>{{ $loan['user']['name'] }}</td>
                        <td>
                            @foreach ($loan['loanItems'] as $item)
                                {{ $item['book']['judul'] }}@if (!$loop->last), @endif
                            @endforeach
                        </td>
                        <td>{{ $loan['tanggal_pinjam'] }}</td>
                        <td>{{ $loan['tanggal_kembali'] }}</td>
                        <td>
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
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('loans.show', $loan['id']) }}" class="btn-sm btn-detail">Detail</a>
                                <a href="{{ route('loans.edit', $loan['id']) }}" class="btn-sm btn-edit">Edit</a>
                                
                                @if ($loan['status'] === 'dipinjam')
                                    <form class="inline" action="{{ route('loans.kembalikan', $loan['id']) }}" method="POST" style="margin: 0;">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn-sm" style="background: #10b981;" onclick="return confirm('Yakin kembalikan buku ini?')">Kembalikan</button>
                                    </form>
                                @endif

                                <form class="inline" action="{{ route('loans.destroy', $loan['id']) }}" method="POST" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-sm btn-delete" onclick="return confirm('Yakin hapus data ini?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; color: #6b7280; padding: 24px;">Belum ada data peminjaman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="custom-pagination">
        {{ $loans->links() }}
    </div>
@endsection