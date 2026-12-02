@extends('layouts.app')

@section('title', 'Daftar Kategori')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1 style="margin: 0;">Daftar Kategori</h1>
        <a href="{{ route('categories.create') }}" class="btn">+ Tambah Kategori</a>
    </div>

    <div style="background: #fff; border-radius: 8px; overflow: hidden; border: 1px solid #e5e7eb;">
        <table style="margin-top: 0;">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $category['id'] }}</td>
                        <td>{{ $category['nama_kategori'] }}</td>
                        <td>{{ $category['deskripsi'] ?? '-' }}</td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('categories.edit', $category['id']) }}" class="btn-sm btn-edit">Edit</a>
                                
                                <form class="inline" action="{{ route('categories.destroy', $category['id']) }}" method="POST" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-sm btn-delete" onclick="return confirm('Yakin ingin menghapus kategori ini?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: #6b7280; padding: 24px;">Belum ada data kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="custom-pagination">
        {{ $categories->links() }}
    </div>
@endsection