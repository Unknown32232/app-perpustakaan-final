@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h1 style="margin: 0;">Edit Kategori</h1>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">&larr; Kembali ke Daftar</a>
    </div>

    <div style="background: #fff; padding: 32px; border-radius: 8px; border: 1px solid #e5e7eb; max-width: 600px;">
        <form action="{{ route('categories.update', $category['id']) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 16px;">
                <label for="nama_kategori">Nama Kategori</label>
                <input type="text" name="nama_kategori" id="nama_kategori" value="{{ old('nama_kategori', $category['nama_kategori']) }}">
                @error('nama_kategori') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div style="margin-bottom: 24px;">
                <label for="deskripsi">Deskripsi (Opsional)</label>
                <textarea name="deskripsi" id="deskripsi" rows="4" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; font-family: inherit; resize: vertical;">{{ old('deskripsi', $category['deskripsi']) }}</textarea>
                @error('deskripsi') <div class="error">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn">Perbarui Kategori</button>
        </form>
    </div>
@endsection