{{-- File: resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Perpustakaan Digital Kampus')</title>
    <style>
        /* Base & Reset */
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; color: #1f2937; background-color: #f8fafc; display: flex; flex-direction: column; min-height: 100vh; }
        
        /* Navbar */
        nav { background: #1e3a8a; padding: 14px 40px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        nav .brand { color: #fff; font-weight: bold; font-size: 18px; text-decoration: none; display: flex; align-items: center; gap: 8px; }
        nav ul { list-style: none; display: flex; gap: 20px; margin: 0; padding: 0; flex-wrap: wrap; }
        nav ul li a { color: #cbd5e1; text-decoration: none; padding: 6px 4px; font-size: 15px; transition: color 0.2s; }
        nav ul li a:hover { color: #fff; }
        nav ul li a.active { color: #fff; font-weight: bold; border-bottom: 2px solid #fff; }
        
        nav .navbar-user { display: flex; align-items: center; gap: 16px; color: #cbd5e1; font-size: 14px; }
        nav .btn-logout { background: none; border: 1px solid #cbd5e1; color: #cbd5e1; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-size: 13px; transition: all 0.2s; text-decoration: none; }
        nav .btn-logout:hover { background: #fff; color: #1e3a8a; border-color: #fff; }

        /* Layout Utama */
        main { max-width: 1000px; margin: 0 auto; padding: 40px; width: 100%; flex: 1; }
        h1, h2, h3 { color: #1e293b; margin-top: 0; }
        
        /* Alert */
        .alert-success { background: #d1fae5; color: #065f46; padding: 12px 16px; border-radius: 6px; margin-bottom: 24px; font-size: 15px; border: 1px solid #a7f3d0; }

        /* Tombol Global (Disatukan) */
        .btn { display: inline-block; padding: 10px 18px; background: #2563eb; color: #fff; text-decoration: none; border-radius: 6px; border: none; cursor: pointer; font-size: 14px; font-weight: 500; transition: background 0.2s; }
        .btn:hover { background: #1d4ed8; }
        form.inline { display: inline; margin: 0; }

        /* Tabel */
        table { border-collapse: collapse; width: 100%; margin-top: 20px; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        th, td { border-bottom: 1px solid #e5e7eb; padding: 12px 16px; text-align: left; font-size: 14px; }
        th { background: #f8fafc; font-weight: 600; color: #475569; border-top: 1px solid #e5e7eb; }
        tr:hover { background: #f8fafc; }

        /* Form (Diselaraskan dengan Halaman Login) */
        label { display: block; margin-top: 16px; margin-bottom: 6px; font-weight: 600; font-size: 14px; color: #334155; }
        input, select { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; font-size: 14px; transition: border-color 0.2s; }
        input:focus, select:focus { border-color: #2563eb; outline: none; }
        .error { color: #b91c1c; font-size: 13px; margin-top: 6px; }

        /* Badge Status */
        .badge { display: inline-block; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .badge-dikembalikan { background: #d1fae5; color: #065f46; }
        .badge-dipinjam { background: #fef3c7; color: #92400e; }
        .badge-terlambat { background: #fee2e2; color: #991b1b; }

        /* Statistik Card */
        .stats-grid { display: flex; gap: 24px; flex-wrap: wrap; margin-top: 24px; margin-bottom: 32px; }
        .stat-card { flex: 1; min-width: 200px; background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 24px; text-align: center; box-shadow: 0 1px 3px rgba(0,0,0,0.05); transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .stat-card .value { font-size: 36px; font-weight: bold; color: #1e3a8a; margin-bottom: 8px; }
        .stat-card .label { color: #64748b; font-size: 14px; font-weight: 500; }

        /* Pagination */
        .pagination { margin-top: 24px; display: flex; gap: 16px; align-items: center; flex-wrap: wrap; font-size: 14px; }
        .pagination a { color: #2563eb; text-decoration: none; font-weight: 500; }
        .pagination a:hover { text-decoration: underline; }
        .pagination .pagination-current { font-weight: bold; color: #1e3a8a; }
        .pagination .pagination-disabled { color: #9ca3af; }

        /* Tombol Aksi Kecil di Tabel */
        .btn-sm {
            display: inline-block;
            padding: 6px 12px;
            font-size: 13px;
            border-radius: 4px;
            text-decoration: none;
            color: #fff;
            border: none;
            cursor: pointer;
            font-weight: 500;
            transition: opacity 0.2s;
        }
        .btn-sm:hover { opacity: 0.8; }
        .btn-detail { background: #0ea5e9; } /* Biru */
        .btn-edit { background: #f59e0b; } /* Kuning */
        .btn-delete { background: #ef4444; } /* Merah */
        
        /* Container Flex untuk tombol aksi agar sejajar */
        .action-buttons {
            display: flex;
            gap: 6px;
            align-items: center;
        }
        
        /* Pagination Modern (Menggantikan bawaan Laravel) */
        .custom-pagination {
            margin-top: 24px;
        }
        .custom-pagination nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #fff;
            padding: 12px 20px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }
        .custom-pagination a, 
        .custom-pagination span {
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 14px;
            text-decoration: none;
            color: #2563eb;
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            transition: all 0.2s;
        }
        .custom-pagination a:hover {
            background: #2563eb;
            color: #fff;
            border-color: #2563eb;
        }
        .custom-pagination .disabled {
            color: #9ca3af;
            background: #f1f5f9;
            cursor: not-allowed;
        }
        
        /* Tombol Sekunder (Kembali) */
        .btn-secondary { background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }
        .btn-secondary:hover { background: #e2e8f0; color: #1e293b; }
        
        /* Footer */
        footer { text-align: center; padding: 24px; color: #64748b; font-size: 14px; border-top: 1px solid #e5e7eb; background: #fff; margin-top: auto; }
    </style>
</head>
<body>
    @include('partials.navbar')

    <main>
        @include('partials.alert')

        @yield('content')
    </main>

    <footer>
        &copy; {{ date('Y') }} Sistem Perpustakaan Digital Kampus
    </footer>
</body>
</html>