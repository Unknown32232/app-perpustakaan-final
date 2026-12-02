@extends('layouts.app')

@section('title', 'Detail Buku')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h1 style="margin: 0;">Detail Buku</h1>
        <a href="{{ route('books.index') }}" class="btn btn-secondary">&larr; Kembali ke Daftar</a>
    </div>

    <div style="background: #fff; padding: 32px; border-radius: 8px; border: 1px solid #e5e7eb; max-width: 800px;">
        
        <table style="margin-top: 0; border: none; box-shadow: none;">
            <tbody>
                <tr>
                    <td style="width: 30%; background: #f8fafc; font-weight: bold; border: none; border-bottom: 1px solid #e5e7eb;">Judul</td>
                    <td style="border: none; border-bottom: 1px solid #e5e7eb;">{{ $book['judul'] }}</td>
                </tr>
                <tr>
                    <td style="background: #f8fafc; font-weight: bold; border: none; border-bottom: 1px solid #e5e7eb;">Penulis</td>
                    <td style="border: none; border-bottom: 1px solid #e5e7eb;">{{ $book['penulis'] }}</td>
                </tr>
                <tr>
                    <td style="background: #f8fafc; font-weight: bold; border: none; border-bottom: 1px solid #e5e7eb;">Penerbit</td>
                    <td style="border: none; border-bottom: 1px solid #e5e7eb;">{{ $book['penerbit'] }}</td>
                </tr>
                <tr>
                    <td style="background: #f8fafc; font-weight: bold; border: none; border-bottom: 1px solid #e5e7eb;">Tahun Terbit</td>
                    <td style="border: none; border-bottom: 1px solid #e5e7eb;">{{ $book['tahun_terbit'] }}</td>
                </tr>
                <tr>
                    <td style="background: #f8fafc; font-weight: bold; border: none; border-bottom: 1px solid #e5e7eb;">ISBN</td>
                    <td style="border: none; border-bottom: 1px solid #e5e7eb;">{{ $book['isbn'] ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="background: #f8fafc; font-weight: bold; border: none; border-bottom: 1px solid #e5e7eb;">Stok</td>
                    <td style="border: none; border-bottom: 1px solid #e5e7eb;">{{ $book['stok'] }}</td>
                </tr>
                <tr>
                    <td style="background: #f8fafc; font-weight: bold; border: none;">Kategori</td>
                    <td style="border: none;">{{ $book['category']['nama_kategori'] }}</td>
                </tr>
            </tbody>
        </table>

    </div>
@endsection