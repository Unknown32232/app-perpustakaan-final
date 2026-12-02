{{-- File: resources/views/fines/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Denda')

@section('content')
    <h1>Denda Keterlambatan</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Anggota</th>
                <th>Buku</th>
                <th>Terlambat</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($fines as $fine)
                <tr>
                    <td>{{ $fine->id }}</td>
                    <td>{{ $fine->loan->member->nama }}</td>
                    <td>{{ $fine->loan->loanItems->map(fn ($i) => $i->book->judul)->implode(', ') }}</td>
                    <td>{{ $fine->jumlah_hari }} hari</td>
                    <td>Rp {{ number_format($fine->total, 0, ',', '.') }}</td>
                    <td>
                        @if ($fine->status === 'lunas')
                            <span class="badge badge-dikembalikan">Lunas</span>
                        @else
                            <span class="badge badge-terlambat">Belum dibayar</span>
                        @endif
                    </td>
                    <td>
                        @if ($fine->status === 'belum_dibayar')
                            <form class="inline" action="{{ route('fines.bayar', $fine->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button type="submit" onclick="return confirm('Konfirmasi pembayaran denda?')">Bayar</button>
                            </form>
                        @else
                            {{ $fine->tanggal_bayar }} oleh {{ $fine->penerima?->name }}
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">Belum ada denda.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $fines->links() }}
@endsection