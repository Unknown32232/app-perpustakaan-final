@extends('layouts.app')

@section('title', 'Edit Anggota')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h1 style="margin: 0;">Edit Anggota</h1>
        <a href="{{ route('members.index') }}" class="btn btn-secondary">&larr; Kembali ke Daftar</a>
    </div>

    <div style="background: #fff; padding: 32px; border-radius: 8px; border: 1px solid #e5e7eb; max-width: 600px;">
        <form action="{{ route('members.update', $member['id']) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 16px;">
                <label for="nama">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" value="{{ old('nama', $member['nama']) }}">
                @error('nama') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div style="display: flex; gap: 16px; margin-bottom: 16px;">
                <div style="flex: 1;">
                    <label for="nim">NIM</label>
                    <input type="text" name="nim" id="nim" value="{{ old('nim', $member['nim']) }}">
                    @error('nim') <div class="error">{{ $message }}</div> @enderror
                </div>
                <div style="flex: 1;">
                    <label for="nomor_telepon">Nomor Telepon</label>
                    <input type="text" name="nomor_telepon" id="nomor_telepon" value="{{ old('nomor_telepon', $member['nomor_telepon']) }}">
                    @error('nomor_telepon') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div style="margin-bottom: 16px;">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $member['email']) }}">
                @error('email') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div style="margin-bottom: 16px;">
                <label for="alamat">Alamat</label>
                <textarea name="alamat" id="alamat" rows="3" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; font-family: inherit; resize: vertical;">{{ old('alamat', $member['alamat']) }}</textarea>
                @error('alamat') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div style="margin-bottom: 24px;">
                <label for="status">Status</label>
                <select name="status" id="status">
                    <option value="aktif" @selected(old('status', $member['status']) == 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(old('status', $member['status']) == 'nonaktif')>Nonaktif</option>
                </select>
                @error('status') <div class="error">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn">Perbarui Anggota</button>
        </form>
    </div>
@endsection