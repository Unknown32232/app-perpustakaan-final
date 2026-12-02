@extends('layouts.app')

@section('title', 'Edit Peminjaman')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h1 style="margin: 0;">Edit Peminjaman</h1>
        <a href="{{ route('loans.index') }}" class="btn btn-secondary">&larr; Kembali ke Daftar</a>
    </div>

    <div style="background: #fff; padding: 32px; border-radius: 8px; border: 1px solid #e5e7eb; max-width: 700px;">
        
        <div style="margin-bottom: 16px;">
            <label>Anggota</label>
            <div style="background: #f1f5f9; padding: 10px; border-radius: 6px; border: 1px solid #e2e8f0; color: #334155; font-weight: 500;">
                {{ $loan['member']['nama'] }} ({{ $loan['member']['nim'] }})
            </div>
        </div>

        <div style="margin-bottom: 16px;">
            <label>Buku yang Dipinjam</label>
            <div style="background: #f1f5f9; padding: 10px; border-radius: 6px; border: 1px solid #e2e8f0; color: #334155; font-weight: 500;">
                @foreach ($loan['loanItems'] as $item)
                    <div style="margin-bottom: 4px;">- {{ $item['book']['judul'] }}</div>
                @endforeach
            </div>
        </div>

        <form action="{{ route('loans.update', $loan['id']) }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="tanggal_pinjam" value="{{ $loan['tanggal_pinjam'] }}">

            <div style="margin-bottom: 16px;">
                <label for="tanggal_kembali">Tanggal Kembali</label>
                <input type="date" name="tanggal_kembali" id="tanggal_kembali" value="{{ old('tanggal_kembali', $loan['tanggal_kembali']) }}">
                @error('tanggal_kembali') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div style="margin-bottom: 24px;">
                <label for="status">Status</label>
                <select name="status" id="status">
                    <option value="dipinjam" @selected(old('status', $loan['status']) == 'dipinjam')>Dipinjam</option>
                    <option value="dikembalikan" @selected(old('status', $loan['status']) == 'dikembalikan')>Dikembalikan</option>
                    <option value="terlambat" @selected(old('status', $loan['status']) == 'terlambat')>Terlambat</option>
                </select>
                @error('status') <div class="error">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn">Perbarui Peminjaman</button>
        </form>
    </div>
@endsection