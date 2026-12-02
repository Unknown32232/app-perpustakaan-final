@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h1 style="margin: 0;">Tambah Buku</h1>
        <a href="{{ route('books.index') }}" class="btn btn-secondary">&larr; Kembali ke Daftar</a>
    </div>

    <div style="background: #fff; padding: 32px; border-radius: 8px; border: 1px solid #e5e7eb; max-width: 600px;">
        <form action="{{ route('books.store') }}" method="POST">
            @csrf

            <div style="margin-bottom: 16px;">
                <label for="judul">Judul</label>
                <input type="text" name="judul" id="judul" value="{{ old('judul') }}" placeholder="Masukkan judul buku">
                @error('judul') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div style="margin-bottom: 16px;">
                <label for="penulis">Penulis</label>
                <input type="text" name="penulis" id="penulis" value="{{ old('penulis') }}" placeholder="Nama penulis">
                @error('penulis') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div style="margin-bottom: 16px;">
                <label for="penerbit">Penerbit</label>
                <input type="text" name="penerbit" id="penerbit" value="{{ old('penerbit') }}" placeholder="Nama penerbit">
                @error('penerbit') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div style="display: flex; gap: 16px; margin-bottom: 16px;">
                <div style="flex: 1;">
                    <label for="tahun_terbit">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" id="tahun_terbit" value="{{ old('tahun_terbit') }}" placeholder="Contoh: 2024">
                    @error('tahun_terbit') <div class="error">{{ $message }}</div> @enderror
                </div>
                <div style="flex: 1;">
                    <label for="stok">Stok</label>
                    <input type="number" name="stok" id="stok" value="{{ old('stok', 1) }}">
                    @error('stok') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div style="margin-bottom: 16px;">
                <label for="isbn">ISBN (Opsional)</label>
                <input type="text" name="isbn" id="isbn" value="{{ old('isbn') }}" placeholder="Nomor ISBN">
                @error('isbn') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div style="margin-bottom: 24px;">
                <label for="category_id">Kategori</label>
                <select name="category_id" id="category_id">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category['id'] }}" @selected(old('category_id') == $category['id'])>
                            {{ $category['nama_kategori'] }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <div class="error">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn">Simpan Buku</button>
        </form>
    </div>
@endsection