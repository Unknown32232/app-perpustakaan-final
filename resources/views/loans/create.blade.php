@extends('layouts.app')

@section('title', 'Tambah Peminjaman')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h1 style="margin: 0;">Tambah Peminjaman</h1>
        <a href="{{ route('loans.index') }}" class="btn btn-secondary">&larr; Kembali ke Daftar</a>
    </div>

    <div style="background: #fff; padding: 32px; border-radius: 8px; border: 1px solid #e5e7eb; max-width: 700px;">
        <form action="{{ route('loans.store') }}" method="POST">
            @csrf

            <div style="margin-bottom: 16px;">
                <label for="member_id">Anggota</label>
                <select name="member_id" id="member_id">
                    <option value="">-- Pilih Anggota --</option>
                    @foreach ($members as $member)
                        <option value="{{ $member['id'] }}" @selected(old('member_id') == $member['id'])>
                            {{ $member['nama'] }} ({{ $member['nim'] }})
                        </option>
                    @endforeach
                </select>
                @error('member_id') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div style="background: #f8fafc; padding: 12px 16px; border-radius: 6px; border: 1px solid #e2e8f0; margin-bottom: 16px;">
                <p style="margin: 0; font-size: 14px; color: #475569;">
                    <strong>Petugas Pencatat:</strong> {{ auth()->user()->name }} (otomatis dari akun yang login).
                </p>
            </div>

            <div style="display: flex; gap: 16px; margin-bottom: 16px;">
                <div style="flex: 1;">
                    <label for="tanggal_pinjam">Tanggal Pinjam</label>
                    <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" value="{{ old('tanggal_pinjam') }}">
                    @error('tanggal_pinjam') <div class="error">{{ $message }}</div> @enderror
                </div>
                <div style="flex: 1;">
                    <label for="tanggal_kembali">Tanggal Kembali</label>
                    <input type="date" name="tanggal_kembali" id="tanggal_kembali" value="{{ old('tanggal_kembali') }}">
                    @error('tanggal_kembali') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div style="margin-bottom: 24px;">
                <label>Buku yang Dipinjam</label>
                <div style="border: 1px solid #cbd5e1; border-radius: 6px; padding: 12px; max-height: 200px; overflow-y: auto; background: #fff;">
                    @forelse ($books as $book)
                        <label style="display: flex; align-items: center; gap: 10px; font-weight: normal; margin-bottom: 8px; cursor: pointer; padding: 4px; border-radius: 4px; transition: background 0.2s;">
                            <input type="checkbox" name="book_ids[]" value="{{ $book['id'] }}" style="width: 16px; height: 16px; margin: 0;" @checked(in_array($book['id'], old('book_ids', [])))>
                            <span>{{ $book['judul'] }} <span style="color: #64748b; font-size: 13px;">(Stok: {{ $book['stok'] }})</span></span>
                        </label>
                    @empty
                        <p style="color: #6b7280; font-size: 14px;">Belum ada data buku.</p>
                    @endforelse
                </div>
                @error('book_ids') <div class="error">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn">Simpan Peminjaman</button>
        </form>
    </div>
@endsection