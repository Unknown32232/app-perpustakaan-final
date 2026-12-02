@extends('layouts.app')

@section('title', 'Daftar Anggota')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1 style="margin: 0;">Daftar Anggota</h1>
        <a href="{{ route('members.create') }}" class="btn">+ Tambah Anggota</a>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    {{-- FORM SEARCH (Dirapikan) --}}
    <form action="{{ route('members.index') }}" method="GET" style="display: flex; gap: 10px; margin-bottom: 20px; align-items: center; background: #fff; padding: 16px; border-radius: 8px; border: 1px solid #e5e7eb;">
        <input type="text" name="search" placeholder="Cari nama anggota..." value="{{ request('search') }}" style="margin: 0; flex: 1; max-width: 300px;">
        <button type="submit" class="btn" style="padding: 10px 16px;">Cari</button>
        @if(request('search'))
            <a href="{{ route('members.index') }}" class="btn btn-secondary" style="padding: 10px 16px; text-decoration: none;">Reset</a>
        @endif
    </form>

    <div style="background: #fff; border-radius: 8px; overflow: hidden; border: 1px solid #e5e7eb;">
        <table style="margin-top: 0;">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $i => $member)
                    <tr>
                        <td>{{ $members->firstItem() + $i }}</td>
                        <td>{{ $member->nama }}</td>
                        <td>{{ $member->nim }}</td>
                        <td>{{ $member->email }}</td>
                        <td>{{ $member->nomor_telepon }}</td>
                        <td>
                            {{-- Badge Status --}}
                            @if(strtolower($member->status) == 'aktif')
                                <span class="badge badge-dikembalikan">Aktif</span>
                            @else
                                <span class="badge badge-terlambat">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('members.show', $member->id) }}" class="btn-sm btn-detail">Lihat</a>
                                <a href="{{ route('members.edit', $member->id) }}" class="btn-sm btn-edit">Edit</a>
                                <form action="{{ route('members.destroy', $member->id) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Yakin hapus anggota ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-sm btn-delete">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align: center; color: #6b7280; padding: 24px;">Tidak ada data anggota.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="custom-pagination">
        {{ $members->appends(request()->query())->links() }}
    </div>
@endsection