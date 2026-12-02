{{-- File: resources/views/books/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1 style="margin: 0;">Daftar Buku</h1>
        <a href="{{ route('books.create') }}" class="btn">+ Tambah Buku</a>
    </div>

    <div style="background: #fff; border-radius: 8px; overflow: hidden; border: 1px solid #e5e7eb;">
        <table style="margin-top: 0;">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th>Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($books as $book)
                    <tr>
                        <td>{{ $book['id'] }}</td>
                        <td>{{ $book['judul'] }}</td>
                        <td>{{ $book['penulis'] }}</td>
                        <td>{{ $book['penerbit'] }}</td>
                        <td>{{ $book['tahun_terbit'] }}</td>
                        <td>{{ $book['stok'] }}</td>
                        <td>{{ $book['category']['nama_kategori'] }}</td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('books.show', $book['id']) }}" class="btn-sm btn-detail">Detail</a>
                                <a href="{{ route('books.edit', $book['id']) }}" class="btn-sm btn-edit">Edit</a>
                                
                                <form class="inline" action="{{ route('books.destroy', $book['id']) }}" method="POST" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-sm btn-delete" onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; color: #6b7280; padding: 24px;">Belum ada data buku.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Wrapper untuk Pagination --}}
    <div class="custom-pagination">
        {{ $books->links() }}
    </div>

@endsection